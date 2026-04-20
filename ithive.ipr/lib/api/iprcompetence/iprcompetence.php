<?php

namespace IPR\API\IprCompetence;

use Bitrix\Main\Config\Option;
use Bitrix\Main\Engine\CurrentUser;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\ORM\Fields\Relations\Reference;
use Bitrix\Main\ORM\Query\Join;

/**
 * Class IprCompetence
 *
 * @package IPR\API\IprCompetence
 */
class IprCompetence
{
    /**
     * @var string
     */
    public static string $COMPETENCE_STATUS_NOT_RECEIVED = "NOT_RECEIVED";

    /**
     * @var string
     */
    public static string $COMPETENCE_STATUS_RECEIVED = "RECEIVED";

    /**
     * @var string
     */
    public static string $COMPETENCE_STATUS_AWAITING_EVALUATION = "AWAITING_EVALUATION";

    /**
     * set status of competence
     *
     * @throws \Bitrix\Main\SystemException
     * @throws \Bitrix\Main\ArgumentException
     *
     * @return void
     */
    public static function setStatus(int $competenceId, string $statusCode): void
    {
        $iblockCompetenceInIprId = Option::get("ithive.ipr", "ipr_iblock_competenties_in_ipr");

        if ($statusCode == self::$COMPETENCE_STATUS_NOT_RECEIVED) {
            $propertyStatusId = 0;
        } else {
            $propertyStatusId = \CIBlockPropertyEnum::GetList(
                [],
                [
                    "IBLOCK_ID" => $iblockCompetenceInIprId,
                    "XML_ID" => $statusCode
                ]
            )->fetch()["ID"];
        }

        \CIBlockElement::SetPropertyValuesEx(
            $competenceId,
            $iblockCompetenceInIprId,
            ["STATUS" => $propertyStatusId]
        );

        if ($statusCode !== self::$COMPETENCE_STATUS_NOT_RECEIVED) {

            $arCompetence = \Bitrix\Iblock\Elements\ElementIthiveIprCompetenceInIprTable::getByPrimary($competenceId, [
                'select' => ["ID", "IPR_" => "IPR", "COMPETENCY_" => "COMPETENCY", "ORIGIN_COMPETENCE_NAME" => "ORIGIN_COMPETENCE.NAME"],
                'filter' => ["ID" => $competenceId],
                'runtime' => [
                    new Reference(
                        'ORIGIN_COMPETENCE',
                        \Bitrix\Iblock\Elements\ElementIthiveCompetentiesTable::class,
                        Join::on('this.COMPETENCY_VALUE', 'ref.ID'),
                        ['join_type' => 'LEFT']
                    ),
                ],
            ])->fetch();

            if (!empty($arCompetence)) {
                if ($statusCode == self::$COMPETENCE_STATUS_AWAITING_EVALUATION) {
                    $note = Loc::getMessage("IPR_COMPETENCE_NOTE_AWAITING_EVALUATION", ["#COMPETENCE_NAME#" => $arCompetence["ORIGIN_COMPETENCE_NAME"]]);
                } else {
                    $note = Loc::getMessage("IPR_COMPETENCE_NOTE_RECEIVED", ["#COMPETENCE_NAME#" => $arCompetence["ORIGIN_COMPETENCE_NAME"]]);
                }

                \IPR\HistoryTable::Add([
                    "ID_ELEMENT" => $arCompetence["IPR_VALUE"],
                    "ID_USER" => CurrentUser::get()->getId(),
                    "ID_IPR" => $arCompetence["IPR_VALUE"],
                    "TYPE_ELEMENT" => 'ipr_competence',
                    "EVENT" => 'added',
                    "NOTE" => $note,
                    "CREATED" => new \Bitrix\Main\Type\DateTime()
                ]);
            }
        }
    }

    /**
     * get status of competence
     * checks the readiness of actions from the competence and forms the status of the competence
     *
     * @param int $competenceId
     * @return string
     */
    public static function getStatusState(int $competenceId): string
    {
        $statusCode = self::$COMPETENCE_STATUS_NOT_RECEIVED;
        $countActions = 0;
        $countClosedActions = 0;

        $arCompetenceActions = \Bitrix\Iblock\Elements\ElementIthiveIprActionsTable::getList([
            'select' => ["ID", "DATE_CLOSED_" => "DATE_CLOSED", "ACT_ID_" => "ACT_ID", "ACTION_TYPE_" => "TYPE.ITEM"],
            'filter' => ["COMP.VALUE" => $competenceId]
        ])->fetchAll();

        foreach ($arCompetenceActions as $action) {
            if ($action["ACTION_TYPE_XML_ID"] !== "test" &&
                $action["ACTION_TYPE_XML_ID"] !== "project" &&
                $action["ACTION_TYPE_XML_ID"] !== "task"
            ) {
                if (!empty($action["DATE_CLOSED_VALUE"])) {
                    $countClosedActions++;
                }
                $countActions++;
            } elseif ($action["ACTION_TYPE_XML_ID"] === "task") {
                if (empty($action["DATE_CLOSED_VALUE"])) {
                    $isTaskCompleted = \Bitrix\Tasks\Internals\TaskTable::getList([
                        'select' => ['ID'],
                        'filter' => ['STATUS' => \CTasks::STATE_COMPLETED, 'ID' => (int)$action["ACT_ID_VALUE"]]
                    ])->fetch();

                    if (!empty($isTaskCompleted)) {
                        $countClosedActions++;
                    }
                }
                $countActions++;
            }
        }

        $arCompetencePoint = \Bitrix\Iblock\Elements\ElementIthiveIprPointsTable::getList([
            'select' => ["ID", "RUK_POINT_" => "RUK_POINT.ITEM"],
            'filter' => ["COMP_ID.VALUE" => $competenceId]
        ])->fetch();

        if ($countActions > 0 && $countActions == $countClosedActions) {

            if ($arCompetencePoint["RUK_POINT_XML_ID"] == "p2" || $arCompetencePoint["RUK_POINT_XML_ID"] == "p3") {
                $statusCode = self::$COMPETENCE_STATUS_RECEIVED;
            } else {
                $statusCode = self::$COMPETENCE_STATUS_AWAITING_EVALUATION;
            }
        } elseif ($countActions == 0) {
            if ($arCompetencePoint["RUK_POINT_XML_ID"] == "p2" || $arCompetencePoint["RUK_POINT_XML_ID"] == "p3") {
                $statusCode = self::$COMPETENCE_STATUS_RECEIVED;
            }
        }

        return $statusCode;
    }

    /**
     * Getting a list of competencies
     *
     * @param array $competencyIds
     * @return array
     */
    public static function getCompetencies($competencyIds): array
    {
        $arComps = [];
        if ($competencyIds) {
            $dbComps = \Bitrix\Iblock\Elements\ElementIthiveCompetentiesTable::getList([
                'order' => ['SORT' => 'ASC', 'NAME' => 'ASC'],
                'select' => [
                    'ID',
                    'NAME',
                    'ICON_COLOR_VALUE_XML_ID' => 'ICON_COLOR.ITEM.XML_ID',
                    'ICON_CODE_VALUE' => 'ICON_CODE.VALUE',
                ],
                'filter' => [
                    '=ID' => $competencyIds,
                ],
                'order' => [
                    'SORT' => 'asc',
                    'NAME' => 'asc',
                ],
            ]);
            while ($item = $dbComps->fetch()) {
                $arComps[$item['ID']] = $item;
            }
        }

        return $arComps;
    }

    public static function getNewPointsCounters(int $iprId): array
    {
        global $USER;

        $arCounters = [
            'highlight' => [
                'employee' => false,
                'head' => false,
            ],
            'total' => [
                'employee' => 0,
                'head' => 0,
            ],
            'items' => [],
        ];

        $ipr = \Bitrix\Iblock\Elements\ElementIthiveIprTable::getRow([
            'select' => [
                'EMPLOYEE_ID' => 'SOTRUDNIK.VALUE',
                'HEAD_ID' => 'CUR_MANAGER.VALUE',
                'STATUS_XML_ID' => 'STATUS.ITEM.XML_ID',
                'DATE_CREATE' => 'DATE_CREATE',
            ],
            'filter' => [
                '=ID' => $iprId,
            ],
        ]);

        $userId = $USER->GetID();
        $employeeId = $ipr['EMPLOYEE_ID'] ?? 0;
        $headId = $ipr['HEAD_ID'] ?? 0;

        $iprDateCreate = $ipr['DATE_CREATE']->format('Y-m-d H:i:s');

        $dbCompetencyIds = \Bitrix\Iblock\Elements\ElementIthiveIprCompetenceInIprTable::getList([
            'select' => ['ID'],
            'filter' => [
                '=IPR.VALUE' => $iprId,
            ],
        ]);
        $arCompetencyIds = [];
        while ($item = $dbCompetencyIds->fetch()) {
            $arCompetencyIds[] = $item['ID'];
        }

        $arCompetencyStatuses = self::getIprCompetencyStatuses($arCompetencyIds);

        $employeePoints = [];
        $headPoints = [];
        $dbPoints = \Bitrix\Iblock\Elements\ElementIthiveIprPointsTable::getList([
            'select' => [
                'EMPLOYEE_POINT_XML_ID' => 'SOTR_POINT.ITEM.XML_ID',
                'EMPLOYEE_DATE' => 'DATE_CREATE',
                'HEAD_POINT_XML_ID' => 'RUK_POINT.ITEM.XML_ID',
                'HEAD_DATE' => 'RUK_DATE.VALUE',
                'COMPETENCY_ID' => 'COMP_ID.VALUE',
            ],
            'filter' => [
                '=COMP_ID.VALUE' => $arCompetencyIds,
            ],
        ]);
        $competencyIdsWithPoints = [];
        while ($item = $dbPoints->fetch()) {
            $competencyId = $item['COMPETENCY_ID'];
            if ($item['EMPLOYEE_POINT_XML_ID']) {
                $employeePoints[$competencyId][] = [
                    'points' => $item['EMPLOYEE_POINT_XML_ID'],
                    'date' => $item['EMPLOYEE_DATE']->format('Y-m-d H:i:s'),
                ];

                if (!in_array($competencyId, $competencyIdsWithPoints)) {
                    $competencyIdsWithPoints[] = $competencyId;
                }
            }

            if ($item['HEAD_POINT_XML_ID']) {
                $headPoints[$item['COMPETENCY_ID']][] = [
                    'points' => $item['HEAD_POINT_XML_ID'],
                    'date' => $item['HEAD_DATE'] ?: $item['EMPLOYEE_DATE']->format('Y-m-d H:i:s'),
                ];

                if (!in_array($competencyId, $competencyIdsWithPoints)) {
                    $competencyIdsWithPoints[] = $competencyId;
                }
            }
        }

        /**
         * ���������� ������� � ������� ����������� ���
         *
         * @param array $a1
         * @param array $a2
         * @return int
         */
        $cmpFunction = function (array $a1, array $a2) {
            $a = $a1['date'];
            $b = $a2['date'];

            if ($a == $b) {
                return 0;
            }
            return ($a < $b) ? -1 : 1;
        };

        $daysAgo30 = date('Y-m-d H:i:s', strtotime('-30 days'));
        foreach ($arCompetencyIds as $competencyId) {
            $status = $arCompetencyStatuses[$competencyId];

            if (in_array($competencyId, $competencyIdsWithPoints)) {
                $arEmpPoints = $employeePoints[$competencyId] ?: [];
                $arHeadPoints = $headPoints[$competencyId] ?: [];

                usort($arEmpPoints, $cmpFunction);
                usort($arHeadPoints, $cmpFunction);

                $employeeLastPoint = end($arEmpPoints);
                $headLastPoint = end($arHeadPoints);

                $employeeLastPointDate = $employeeLastPoint ? $employeeLastPoint['date'] : $iprDateCreate;
                $headLastPointDate = $headLastPoint ? $headLastPoint['date'] : $iprDateCreate;
            } else {
                // ���� ��� ������, �� ����� ��������� ������ ������ ���� �������� ����� ��������
                $employeeLastPointDate = $iprDateCreate;
                $headLastPointDate = $iprDateCreate;
            }

            $isHeadRatedLast30Days = $headLastPointDate && $headLastPointDate > $daysAgo30;

            $isHighlightForEmployee = $ipr['STATUS_XML_ID'] == 'WORK'
                && $status !== 'COMPLETED'
                && (!$employeeLastPointDate || $employeeLastPointDate < $daysAgo30)
                && !$isHeadRatedLast30Days;

            $isHighlightForHead = in_array($ipr['STATUS_XML_ID'], ['WORK', 'FINISH_SOGL'])
                && $status !== 'COMPLETED'
                && !$isHeadRatedLast30Days;

            if ($isHighlightForEmployee) {
                $arCounters['total']['employee']++;
            }
            if ($isHighlightForHead) {
                $arCounters['total']['head']++;
            }

            $isHighlightForEmployee = $isHighlightForEmployee && $userId == $employeeId;
            $isHighlightForHead = $isHighlightForHead && $userId == $headId;

            $arCounters['items'][$competencyId] = [
                'employee' => $isHighlightForEmployee,
                'head' => $isHighlightForHead,
            ];

            $arCounters['highlight']['employee'] = $arCounters['highlight']['employee'] || $isHighlightForEmployee;
            $arCounters['highlight']['head'] = $arCounters['highlight']['head'] || $isHighlightForHead;
        }

        return $arCounters;
    }

    public static function getIprCompetencyStatuses($arProgramCompetenciesIds, $arEnumsEvalManagerTypes = [])
    {
        if (!$arEnumsEvalManagerTypes) {
            $dbEnums = \Bitrix\Iblock\PropertyEnumerationTable::getList([
                'select' => [
                    'ID',
                    'XML_ID',
                ],
                'filter' => [
                    '=PROPERTY.IBLOCK_ID' => \Bitrix\Iblock\Elements\ElementIthiveIprPointsTable::getEntity()->getIblock()->getId(),
                    '=PROPERTY.CODE' => 'RUK_POINT',
                ],
            ]);
            while ($item = $dbEnums->fetch()) {
                $arEnumsEvalManagerTypes[$item['XML_ID']] = $item['ID'];
            }
        }

        $dbActions = \Bitrix\Iblock\Elements\ElementIthiveIprActionsTable::getList([
            'select' => [
                'ID',
                'IBLOCK_ID',
                'DATE_CLOSED_VALUE' => 'DATE_CLOSED.VALUE',
                'TYPE_XML_ID' => 'TYPE.ITEM.XML_ID',
                'COMP_VALUE' => 'COMP.VALUE',
                'ACT_ID_VALUE' => 'ACT_ID.VALUE',
            ],
            'filter' => [
                '=COMP.VALUE' => $arProgramCompetenciesIds,
            ],
            'order' => [
                'COMP.VALUE' => 'asc',
            ],
        ]);
        $arCompetenciesActionsStat = [];
        $onlyTests = true;
        $taskToActionMap = [];
        while ($action = $dbActions->fetch()) {
            $actionType = $action['TYPE_XML_ID'];
            $competencyId = $action['COMP_VALUE'];
            if (!in_array($actionType, ['project', 'test', 'task'])) {
                $arCompetenciesActionsStat[$competencyId][$action['ID']] = $action['DATE_CLOSED_VALUE'];
            } elseif ($actionType == 'task') {
                $taskId = $action['ACT_ID_VALUE'];
                if (!isset($taskToActionMap[$taskId])) {
                    $taskToActionMap[$taskId] = [];
                }
                $taskToActionMap[$taskId][] = [
                    'competencyId' => $competencyId,
                    'id' => $action['ID'],
                ];
            }

            $onlyTests = $onlyTests && in_array($actionType, ['test', 'course']);
        }
        if ($taskToActionMap) {
            $dbTasks = \CTasks::GetList(
                [],
                ['ID' => array_keys($taskToActionMap)],
                ['ID', 'CLOSED_DATE']
            );
            while ($task = $dbTasks->fetch()) {
                foreach ($taskToActionMap[$task['ID']] as $action) {
                    $arCompetenciesActionsStat[$action['competencyId']][$action['id']] = $task['CLOSED_DATE'];
                }
            }
        }

        $arCompetenciesStatuses = [];
        foreach ($arProgramCompetenciesIds as $compId) {
            $arStat = $arCompetenciesActionsStat[$compId];
            $countActions = 0;
            $countCompletedActions = 0;
            foreach ($arStat as $dateClosed) {
                $countActions++;
                if (!empty($dateClosed)) {
                    $countCompletedActions++;
                }
            }

            if (!$countActions) {
                $arCompetenciesStatuses[$compId] = 'NOT_COMPLETED';
            } elseif ($onlyTests && $countActions == $countCompletedActions) {
                $arCompetenciesStatuses[$compId] = 'COMPLETED_AND_EVALUATED';
            } elseif ($countActions == $countCompletedActions && \IPR\Element::isManagerAssessment($compId, $arEnumsEvalManagerTypes)) {
                $arCompetenciesStatuses[$compId] = 'COMPLETED_AND_EVALUATED';
            } elseif ($countActions == $countCompletedActions) {
                $arCompetenciesStatuses[$compId] = 'COMPLETED';
            } else {
                $arCompetenciesStatuses[$compId] = 'NOT_COMPLETED';
            }
        }

        return $arCompetenciesStatuses;
    }
}

