<?php

namespace IPR\API\Ipr;

use Bitrix\Iblock\Iblock;
use Bitrix\Main\Config\Option;
use Bitrix\Main\Loader;

/**
 * Class Ipr
 *
 * @package IPR\API\Ipr
 */
class Ipr
{
    /**
     * get last created program ID by user ID
     *
     * @param int $userId
     * @return int
     * @throws \Bitrix\Main\LoaderException
     */
    public static function getLastCreatedProgramId(int $userId): int
    {
        $lastIprId = 0;
        if (!Loader::includeModule("iblock")) return $lastIprId;

        $iblockIprId = Option::get("ithive.ipr", "ipr_iblock_ipr");
        if (!((int)$iblockIprId > 0)) return $lastIprId;

        $statusFinishedId = self::getIblockIprPropertyStatusId("FINISHED");
        if ($statusFinishedId == 0) return $lastIprId;

        $resLastIpr = \CIBlockElement::GetList(
            ["DATE_CREATE" => "DESC"],
            [
                "IBLOCK_ID" => $iblockIprId,
                "PROPERTY_SOTRUDNIK" => $userId,
                "!PROPERTY_STATUS" => $statusFinishedId
            ],
            false,
            false,
            ["IBLOCK_ID", "ID"]
        );

        if ($arLastIpr = $resLastIpr->fetch()) {
            $lastIprId = (int)$arLastIpr["ID"];
        }

        return $lastIprId;
    }

    /**
     * get list of user programs
     *
     * @param int $userId
     * @param array $programsStatusFilter
     * @return array
     *
     * format:
        [
            24648 =>
            [
                'IBLOCK_ID' => 245,
                'ID' => '24648',
                'NAME' => 'Name',
                ...
            ]
        ]
     *
     * @throws \Bitrix\Main\LoaderException
     */
    public static function getUserPrograms(int $userId, array $programsStatusFilter = []): array
    {
        $arPrograms = [];

        if (!Loader::includeModule("iblock")) return $arPrograms;

        $iblockIprId = Option::get("ithive.ipr", "ipr_iblock_ipr");
        if (!((int)$iblockIprId > 0)) return $arPrograms;

        $arFilterIprs = [
            "IBLOCK_ID" => $iblockIprId,
            "PROPERTY_SOTRUDNIK" => $userId,
        ];

        if (!empty($programsStatusFilter)) {
            foreach ($programsStatusFilter as $statusName) {
                $arFilterIprs["PROPERTY_STATUS"][] = self::getIblockIprPropertyStatusId($statusName);
            }
        }
        $resActivePrograms = \CIBlockElement::GetList(
            ["DATE_CREATE" => "DESC"],
            $arFilterIprs,
            false,
            false,
            ["IBLOCK_ID", "ID", "NAME", "PROPERTY_STATUS", "PROPERTY_FINISH_DATE"]
        );
        while ($program = $resActivePrograms->fetch()) {
            $arPrograms[$program["ID"]] = $program;
        }

        return $arPrograms;
    }

    /**
     * get ID of property status
     *
     * @param string $statusName
     * @return int
     * @throws \Bitrix\Main\LoaderException
     */
    public static function getIblockIprPropertyStatusId(string $statusName): int
    {
        $statusId = 0;
        if (!Loader::includeModule("iblock")) return $statusId;

        $iblockIprId = Option::get("ithive.ipr", "ipr_iblock_ipr");
        if (!((int)$iblockIprId > 0)) return $statusId;

        $resStatusData = \CIBlockPropertyEnum::GetList(
            [],
            ["IBLOCK_ID" => $iblockIprId, "CODE" => "STATUS", "XML_ID" => $statusName]
        );
        if ($arStatusData = $resStatusData->fetch()) {
            $statusId = (int)$arStatusData["ID"];
        }

        return $statusId;
    }

    /**
     * get list of active IPR programs
     * that indicate the "Target position" field
     *
     * @param int $userId
     * @return array
     *
     * format:
        [
            24648 =>
            [
                'IBLOCK_ID' => 245,
                'ID' => '24648',
                'NAME' => 'Name',
                ...
            ]
        ]
     * @throws \Bitrix\Main\LoaderException
     */
    public static function getActiveIprsToPosition(int $userId): array
    {
        $arPrograms = [];

        if (!Loader::includeModule("iblock")) return $arPrograms;

        $iblockIprId = Option::get("ithive.ipr", "ipr_iblock_ipr");
        if (!((int)$iblockIprId > 0)) return $arPrograms;

        $statusFinishedId = self::getIblockIprPropertyStatusId("FINISHED");
        if ($statusFinishedId == 0) return $arPrograms;

        $resActivePrograms = \CIBlockElement::GetList(
            ["DATE_CREATE" => "DESC"],
            [
                "IBLOCK_ID" => $iblockIprId,
                "PROPERTY_SOTRUDNIK" => $userId,
                "!PROPERTY_STATUS" => $statusFinishedId,
                "!PROPERTY_TARGET_POSITION" => 0
            ],
            false,
            false,
            ["IBLOCK_ID", "ID", "NAME", "PROPERTY_STATUS", "PROPERTY_FINISH_DATE", "PROPERTY_TARGET_POSITION"]
        );
        while ($program = $resActivePrograms->fetch()) {
            $arPrograms[$program["ID"]] = $program;
        }

        return $arPrograms;
    }

    /**
     *
     * get list of IPR
     *
     * the format of the arguments must be the same as
     * when passing through CIBlockElement::GetList
     *
     * @param array $order
     * @param array $filter
     * @param array $select
     * @return \CDBResult
     */
    public static function getList(array $order = [], array $filter = [], array $select = []): \CDBResult
    {
        (int)$iblockIprId = Option::get("ithive.ipr", "ipr_iblock_ipr");
        if ($iblockIprId == 0) {
            return new \CDBResult();
        }

        $filter["IBLOCK_ID"] = $iblockIprId;

        return \CIBlockElement::GetList($order, $filter, false, false, $select);
    }

    /**
     * create new program after finished
     *
     * @param int $finishedProgramId
     * @return void
     * @throws \Bitrix\Main\LoaderException
     */
    public static function createNewProgramAfterFinished(int $finishedProgramId): void
    {
        $arFinishedProgram = self::getList(
            [],
            ["ID" => $finishedProgramId],
            ["IBLOCK_ID", "ID", "PROPERTY_SOTRUDNIK", "PROPERTY_NEXT_TEMPLATE_DEVELOPMENT", "PROPERTY_NEXT_PROGRAM_DATE"]
        )->fetch();

        if (empty($arFinishedProgram["PROPERTY_NEXT_TEMPLATE_DEVELOPMENT_VALUE"])) {
            return;
        }
        $nextProgramTemplateId = $arFinishedProgram["PROPERTY_NEXT_TEMPLATE_DEVELOPMENT_VALUE"];

        $arNextTemplate = \IPR\API\IprTemplate\IprTemplate::getList(
            ["ID" => $nextProgramTemplateId],
            [
                "NAME",
                "PROPERTY_COMPETENCIES",
                "PROPERTY_PROGRAM_TYPE",
                "PROPERTY_DEADLINE",
                "PROPERTY_SEND_BOSS_AGREEMENT",
                "PROPERTY_TARGET_FUNCTION",
                "PROPERTY_TARGET_POSITION",
                "PROPERTY_NEXT_PROGRAM",
                "PROPERTY_COMPETENCE_DEADLINE",
            ]
        );

        $nextProgramTerm = 0;
        if ((int)$arFinishedProgram["PROPERTY_NEXT_PROGRAM_DATE_VALUE"] > 0) {
            $nextProgramTerm = $arFinishedProgram["PROPERTY_NEXT_PROGRAM_DATE_VALUE"];
        }

        $nextProgramType = \CIBlockPropertyEnum::GetList([], ["IBLOCK_ID" => $arNextTemplate[$nextProgramTemplateId]["IBLOCK_ID"], "CODE" => "PROGRAM_TYPE", "ID" => $arNextTemplate[$nextProgramTemplateId]["PROPERTY_PROGRAM_TYPE_ENUM_ID"]])->fetch()["XML_ID"];

        $additionalProperties = [];
        $additionalProperties["COMPETENTIES"] = $arNextTemplate[$nextProgramTemplateId]["PROPERTY_COMPETENCIES_VALUE"];
        $additionalProperties["TARGET_FUNCTION"] = $arNextTemplate[$nextProgramTemplateId]["PROPERTY_TARGET_FUNCTION_VALUE"];
        $additionalProperties["TARGET_POSITION"] = $arNextTemplate[$nextProgramTemplateId]["PROPERTY_TARGET_POSITION_VALUE"];
        if (empty($additionalProperties["TARGET_POSITION"])) {
            $additionalProperties["TARGET_POSITION"] = 0;
        }
        $additionalProperties["NEXT_PROGRAM"] = $arNextTemplate[$nextProgramTemplateId]["PROPERTY_NEXT_PROGRAM_VALUE"];
        if (!empty($arNextTemplate[$nextProgramTemplateId]["PROPERTY_SEND_BOSS_AGREEMENT_VALUE"])) {
            $additionalProperties["AGREE_WITH_MANAGER"] = "true";
        }
        $additionalProperties["COMPETENCE_DEADLINE"] = unserialize($arNextTemplate[$nextProgramTemplateId]["PROPERTY_COMPETENCE_DEADLINE_VALUE"]);
        foreach ($additionalProperties["COMPETENCE_DEADLINE"] as &$value) {
            $value = self::getDeadlineDate($value);
        }

        if ($nextProgramType === "PROGRAM_IPR") {

            if ($nextProgramTerm == 0 && !empty($arNextTemplate[$nextProgramTemplateId]["PROPERTY_DEADLINE_VALUE"])) {
                $nextProgramTerm = \CIBlockPropertyEnum::GetList([], ["IBLOCK_ID" => $arFinishedProgram["IBLOCK_ID"], "CODE" => "PERIOD", "ID" => $arNextTemplate["PROPERTY_DEADLINE_VALUE"]])->Fetch()["XML_ID"];
            } elseif ($nextProgramTerm == 0) {
                $nextProgramTerm = 24;
            }

            $arResult = \IPR\Element::CreateCompanyCompetence(
                0,
                0,
                $arNextTemplate[$nextProgramTemplateId]["PROPERTY_COMPETENCIES_VALUE"],
                $arFinishedProgram["PROPERTY_SOTRUDNIK_VALUE"],
                [],
                $nextProgramTerm,
                '',
                $arNextTemplate[$nextProgramTemplateId]["NAME"],
                $additionalProperties
            );

        } elseif ($nextProgramType === "PROGRAM_PIS") {

            if (!isset($nextProgramTerm) && !empty($arNextTemplate[$nextProgramTemplateId]["PROPERTY_DEADLINE_VALUE"])) {
                $nextProgramTerm = \CIBlockPropertyEnum::GetList([], ["IBLOCK_ID" => $arFinishedProgram["IBLOCK_ID"], "CODE" => "PERIOD_PIS", "ID" => $arNextTemplate["PROPERTY_DEADLINE_VALUE"]])->Fetch()["XML_ID"];
            } else {
                $nextProgramTerm = 1;
            }

            $additionalProperties["DATE_CLOSE"] = date('d.m.Y', strtotime("+" . $nextProgramTerm . " month"));
            $additionalProperties["MANAGER_ID"] = \IPR\Element::getUserManager($arFinishedProgram["PROPERTY_SOTRUDNIK_VALUE"]);;
            $additionalProperties["TERM"] = $nextProgramTerm;

            $arResult = \IPR\Element::Create(
                0,
                $arFinishedProgram["PROPERTY_SOTRUDNIK_VALUE"],
                "pis",
                false,
                false,
                $additionalProperties,
                $arNextTemplate[$nextProgramTemplateId]["NAME"],
            );
        }
    }

    /**
     * get date of deadline
     *
     * @param int $dayCounter
     * @return string
     * @throws \Bitrix\Main\LoaderException
     */
    public static function getDeadlineDate(int $dayCounter = 5): string
    {
        Loader::includeModule("intranet");

        $workDaysCount = 0;
        $curDateTime = new \DateTime();
        $curTimestamp = $curDateTime->getTimestamp();
        $nextTimestamp = false;
        $daysOff = [];
        $holidays = [];
        $todayWorkDays = [];

        $weekHolidays = Option::get('calendar', 'week_holidays');
        if (!$weekHolidays || strlen($weekHolidays) === 0) {
            $weekHolidays = '';
        }
        $yearHolidays = Option::get('calendar', 'year_holidays');
        if (!$yearHolidays || strlen($yearHolidays) === 0) {
            $yearHolidays = '';
        }
        $yearWorkdays = Option::get('calendar', 'year_workdays');
        if (!$yearWorkdays || strlen($yearWorkdays) === 0) {
            $yearWorkdays = '';
        }
        if ($weekHolidays) {
            $daysOff = explode('|', $weekHolidays);
        }
        if ($yearHolidays) {
            $holidays = explode(',',  $yearHolidays);
        }
        if ($yearWorkdays) {
            $todayWorkDays = explode(',', $yearWorkdays);
        }

        while ($workDaysCount < $dayCounter)
        {
            $isWeekHolidays = false;
            $isYearHolidays = false;
            $isWorkDay = false;
            $nextTimestamp = strtotime('+1 day', $curTimestamp);
            $date_DD = strtoupper(substr(date('D', $nextTimestamp), 0, 2));
            $date_d_m = date('j.m', $nextTimestamp);
            $curTimestamp = $nextTimestamp;
            if (in_array($date_DD, $daysOff)) {
                $isWeekHolidays = true;
            }
            if (in_array($date_d_m, $holidays)) {
                $isYearHolidays = true;
            }
            if (in_array($date_d_m, $todayWorkDays)) {
                $isWorkDay = true;
            }
            if ($isWeekHolidays || $isYearHolidays) {
                if ($isWorkDay) {
                    $workDaysCount++;
                }
            } else {
                $workDaysCount++;
            }
        }
        return date('d.m.Y', $nextTimestamp);
    }


    /**
     * delete IPR-related entities
     *
     * @param $elId
     * @return void
     * @throws \Bitrix\Main\ArgumentException
     * @throws \Bitrix\Main\LoaderException
     * @throws \Bitrix\Main\ObjectPropertyException
     * @throws \Bitrix\Main\SystemException
     */
    public static function onProgramDelete($elId): void
    {
        Loader::includeModule('iblock');

        $iblockIprId = (int)Option::get('ithive.ipr', 'ipr_iblock_ipr');
        $iblockCompIprId = Option::get('ithive.ipr', 'ipr_iblock_competenties_in_ipr');

        if ((int)\CIBlockElement::GetIBlockByID($elId) === (int)$iblockIprId) {
            $idsToDelete = [];
            $arCompId = [];

            $iblockActIprId = Option::get('ithive.ipr', 'ipr_iblock_actions_in_ipr');

            $compIprEntity = Iblock::wakeUp($iblockCompIprId)->getEntityDataClass();
            $compCollection = $compIprEntity::getList([
                'select' => ['ID'],
                'filter' => ['IPR.ELEMENT.ID' => $elId]
            ])->fetchCollection();

            foreach ($compCollection as $comp) {
                $id = $comp->getId();
                $arCompId[] = $id;
                $idsToDelete[] = $id;
            }

            if (!empty($arCompId)) {
                $actIprEntity = Iblock::wakeUp($iblockActIprId)->getEntityDataClass();
                $actCollection = $actIprEntity::getList([
                    'select' => ['ID'],
                    'filter' => ['COMP.ELEMENT.ID' => $arCompId]
                ])->fetchCollection();

                foreach ($actCollection as $act) {
                    $idsToDelete[] = $act->getId();
                }
            }

            if (count($idsToDelete) > 0) {
                foreach ($idsToDelete as $id) {
                    \CIBlockElement::Delete($id);
                }
            }
        }

        if ((int)\CIBlockElement::GetIBlockByID($elId) === (int)$iblockCompIprId) {
            $iblockEvalsIprId = Option::get('ithive.ipr', 'ipr_iblock_evals_in_ipr');

            $idsToDelete = [];
            $evalsIprEntity = Iblock::wakeUp($iblockEvalsIprId)->getEntityDataClass();
            $evalsCollection = $evalsIprEntity::getList([
                'select' => ['ID'],
                'filter' => ['COMP_ID.ELEMENT.ID' => $elId]
            ])->fetchCollection();

            foreach ($evalsCollection as $eval) {
                $idsToDelete[] = $eval->getId();
            }

            if (count($idsToDelete) > 0) {
                foreach ($idsToDelete as $id) {
                    \CIBlockElement::Delete($id);
                }
            }
        }
    }
}
