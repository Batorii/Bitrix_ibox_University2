<?php

namespace IPR;

use Bitrix\Iblock\IblockTable;
use Bitrix\Iblock\PropertyEnumerationTable;
use Bitrix\Main\Config\Option;
use Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;
use Bitrix\Iblock\Iblock;
use Bitrix\Main\Context;

/**
 * Class EventHandler
 *
 * @package IPR
 */
class EventHandler
{
    /**
    * @var string
    */
    protected static $MODULE_ID = "ithive.ipr";

    /**
     * OnBeforeProlog handler
     * init js
     *
     * @return void
     */
    public static function includeJS()
    {
        /**
         * We get the URI and make a check for connecting scripts and styles
         */
        $currentUrl = $_SERVER['REQUEST_URI'];
        $currentUrl = explode('?', $currentUrl);
        $currentUrl = $currentUrl[0];

        if (preg_match("/\/company\/personal\/user\/\d+\/$/", $currentUrl)) {

            if (Option::get("ithive.ipr", "display_tab_ipr_in_sidepanel") == "Y"){
                \CJSCore::RegisterExt('ithive.ipr.tab.profile.sidepanel', array(
                    'js' => [
                        '/bitrix/js/ithive.ipr/tabIprSidepanel.js'
                    ],
                    'lang' => '/bitrix/modules/ithive.ipr/lang/' . LANGUAGE_ID . '/js/tabiprsidepanel.php',
                ));
                \CUtil::InitJSCore(array('ithive.ipr.tab.profile.sidepanel'));
            } else {
                \CJSCore::RegisterExt('ithive.ipr', array(
                    'js' => [
                        '/bitrix/js/ithive.ipr/include.js'
                    ],
                    'css' => [
                        '/bitrix/assets/ithive.ipr/fontawesome6/css/all.css',
                        '/bitrix/css/main/bootstrap.css',
                        '/bitrix/css/ithive.ipr/style_for_ipr_list.css',
                        '/bitrix/css/ithive.ipr/style_competenties.css'
                    ],
                    'lang' => '/bitrix/modules/ithive.ipr/lang/' . LANGUAGE_ID . '/classes/general/ithiveiprinclude.php',

                ));
                \CUtil::InitJSCore(array('jquery', 'ithive.ipr', 'ui.fontawesome4'));
            }
        }
        \CJSCore::RegisterExt('ithive.ipr.snippets', array(
            'js' => [
                '/bitrix/js/ithive.ipr/slider.js'
            ],
            'css' => [
                '/bitrix/css/ithive.ipr/snippets.css',
            ]
        ));
        \CUtil::InitJSCore(array('ithive.ipr.snippets'));

        if (strpos($currentUrl, '/university') === 0 || strpos($currentUrl, '/library') === 0) {
            \CJSCore::RegisterExt('ithive.ipr.clickMenu', array(
                'js' => [
                    '/bitrix/js/ithive.ipr/clickMenu.js'
                ],
                'lang' => [
                    '/bitrix/modules/ithive.ipr/lang/ru/install/js/ithive.ipr/clickMenu.php'
                ]
            ));
            \CUtil::InitJSCore(array('ithive.ipr.clickMenu'));
        }
    }

    /**
     * OnAfterUserAdd handler
     *
     * Creation ipr cards templates with "AUTO_START" property value equal "AUTO_START_Y".
     *
     * @param $arFields
     * @return void
     * @throws \Bitrix\Main\ArgumentException
     * @throws \Bitrix\Main\LoaderException
     * @throws \Bitrix\Main\ObjectException
     * @throws \Bitrix\Main\ObjectPropertyException
     * @throws \Bitrix\Main\SystemException
     */
    public static function onAfterUserAdd(&$arFields)
    {
        $userId = $arFields['ID'];
        if (!$userId) {
            return;
        }

        $arTemplates = \IPR\API\IprTemplate\IprTemplate::getAutostartTemplates($userId);

        if ($arTemplates) {
            $templates1 = self::getDevelopmentPrograms('ipr');
            $templates2 = self::getDevelopmentPrograms('pis');

            $userPositionId = \IPR\Position::GetUserPosition($userId)['ID'];

            $deadlinePeriod = Element::getPropertyEnumerationList(
                Element::getIblockIdByCode('ipr'),
                [
                    'PERIOD',
                    'PERIOD_PIS'
                ]
            );
            foreach ($deadlinePeriod as &$periodType) {
                sortByColumn($periodType, 'XML_ID');
            }
            $deadlinePeriod['PERIOD'] = array_column($deadlinePeriod['PERIOD'], 'XML_ID', 'ID');
            $deadlinePeriod['PERIOD_PIS'] = array_column($deadlinePeriod['PERIOD_PIS'], 'XML_ID', 'ID');

            $terms = $deadlinePeriod['PERIOD'];
            foreach ($deadlinePeriod['PERIOD_PIS'] as $id => $months) {
                $terms[$id] = $months;
            }

            $resultTemplates = [];
            foreach ($templates1 as $templateId => $template) {
                if ($arTemplates[$templateId]) {
                    $template['ID'] = $templateId;
                    $template['HEAD'] = $arTemplates[$templateId]['head'];
                    if (!$template['COMPETENCIES_DEADLINE']) {
                        $template['COMPETENCIES_DEADLINE'] = [];
                    }
                    $deadlineMonths = $deadlinePeriod['PERIOD'][$template['DEADLINE']];
                    $deadline = date('d.m.Y', strtotime("{$deadlineMonths}month"));
                    foreach ($template['COMPETENCIES'] as $competencyId) {
                        if (!$template['COMPETENCIES_DEADLINE'][$competencyId]) {
                            $template['COMPETENCIES_DEADLINE'][$competencyId] = $deadline;
                        }
                    }
                    $template['PROGRAM_TYPE'] = 'IPR';
                    $resultTemplates[$templateId] = $template;
                }
            }
            foreach ($templates2 as $templateId => $template) {
                if ($arTemplates[$templateId]) {
                    $template['ID'] = $templateId;
                    $template['HEAD'] = $arTemplates[$templateId]['head'];
                    if (!$template['COMPETENCIES_DEADLINE']) {
                        $template['COMPETENCIES_DEADLINE'] = [];
                    }
                    $deadlineMonths = $deadlinePeriod['PERIOD_PIS'][$template['DEADLINE']];
                    $deadline = date('d.m.Y', strtotime("{$deadlineMonths}month"));
                    foreach ($template['COMPETENCIES'] as $competencyId) {
                        if (!$template['COMPETENCIES_DEADLINE'][$competencyId]) {
                            $template['COMPETENCIES_DEADLINE'][$competencyId] = $deadline;
                        }
                    }
                    $template['PROGRAM_TYPE'] = 'PIS';
                    $resultTemplates[$templateId] = $template;
                }
            }

            if ($resultTemplates) {
                foreach ($resultTemplates as $template) {
                    $termId = $template['DEADLINE'];
                    $term = $terms[$termId];
                    $dateClose = ConvertTimeStamp(strtotime("{$term}month"), "SHORT", "ru");

                    $template['TARGET_FUNCTION'] = strval($template['TARGET_FUNCTION']);
                    $template['TARGET_POSITION'] = intval($template['TARGET_POSITION']);
                    $template['NEXT_PROGRAM'] = strval($template['NEXT_PROGRAM']);

                    if  ($template['PROGRAM_TYPE'] == 'IPR') {
                        \IPR\Element::CreateCompanyCompetence(
                            $userPositionId,
                            0,
                            $template['COMPETENCIES'],
                            $userId,
                            [],
                            $term,
                            $template['HEAD'],
                            $template['NAME'],
                            [
                                'TARGET_FUNCTION' => $template['TARGET_FUNCTION'],
                                'TARGET_POSITION' => $template['TARGET_POSITION'],
                                'NEXT_PROGRAM' => $template['NEXT_PROGRAM'],
                                'IPR_PROGRAM_TEMPLATES' => $template['ID'],
                                'AGREE_WITH_MANAGER' => $template['SEND_BOSS_AGREEMENT'] ? 'true' : 'false',
                                'COMPETENCE_DEADLINE' => $template['COMPETENCIES_DEADLINE'] ?: [],
                                'SKIP_COUNT_PROGRAMS_CHECK' => true,
                            ]
                        );
                    } else {
                        $res = \IPR\Element::Create(
                            $userPositionId,
                            $userId,
                            'pis',
                            false,
                            false,
                            [
                                'COMPETENTIES' => $template['COMPETENCIES'],
                                'COMPETENCE_DEADLINE' => $template['COMPETENCIES_DEADLINE'] ?: [],
                                'TARGET_FUNCTION' => $template['TARGET_FUNCTION'],
                                'TARGET_POSITION' => $template['TARGET_POSITION'],
                                'NEXT_PROGRAM' => $template['NEXT_PROGRAM'],
                                'IPR_PROGRAM_TEMPLATES' => $template['ID'],
                                'AGREE_WITH_MANAGER' => $template['SEND_BOSS_AGREEMENT'] ? 'true' : 'false',
                                'TERM' => $term,
                                'MANAGER_ID' => $template['HEAD'],
                                'DATE_CLOSE' => $dateClose,
                                'SKIP_COUNT_PROGRAMS_CHECK' => true,
                            ],
                            $template['NAME']
                        );
                    }
                }
            }
        }
    }

    /**
     * Get development programs by specified program type: pis or ipr
     *
     * @param string $programType
     * @return array
     */
    private static function getDevelopmentPrograms(string $programType): array
    {
        Loader::includeModule("iblock");

        $arItems = [];

        $iblockProgramId = IblockTable::getRow([
            'select' => [
                'ID',
            ],
            'filter' => [
                '=ACTIVE' => 'Y',
                '=CODE' => 'ipr_program_templates',
            ],
        ]);

        if (!empty($iblockProgramId)) {
            if ($programType == "pis") {
                $propertyProgramTypeId = PropertyEnumerationTable::getRow([
                    'select' => ['ID'],
                    'filter' => [
                        '=PROPERTY.IBLOCK_ID' => $iblockProgramId,
                        '=XML_ID' => 'PROGRAM_PIS',
                    ],
                ])['ID'];
            } elseif ($programType == "ipr") {
                $propertyProgramTypeId = PropertyEnumerationTable::getRow([
                    'select' => ['ID'],
                    'filter' => [
                        '=PROPERTY.IBLOCK_ID' => $iblockProgramId,
                        '=XML_ID' => 'PROGRAM_IPR',
                    ],
                ])['ID'];
            }

            if (!empty($propertyProgramTypeId)) {
                \CModule::IncludeModule('iblock');
                $dbItems = \Bitrix\Iblock\Elements\ElementProgramTemplatesTable::getList([
                    'select' => [
                        'ID',
                        'IBLOCK_ID',
                        'NAME',
                        'COMPETENCIES_VALUE' => 'COMPETENCIES.VALUE',
                        'SEND_BOSS_AGREEMENT_VALUE' => 'SEND_BOSS_AGREEMENT.ITEM.ID',
                        'DEADLINE_VALUE' => 'DEADLINE.VALUE',
                        'TARGET_FUNCTION_VALUE' => 'TARGET_FUNCTION.VALUE',
                        'TARGET_POSITION_VALUE' => 'TARGET_POSITION.VALUE',
                        'NEXT_PROGRAM_VALUE' => 'NEXT_PROGRAM.VALUE',
                        'COMPETENCE_DEADLINE_VALUE' => 'COMPETENCE_DEADLINE.VALUE',
                    ],
                    'filter' => [
                        '=ACTIVE' => 'Y',
                        '=PROGRAM_TYPE.VALUE' => $propertyProgramTypeId,
                    ],
                ]);
                while ($item = $dbItems->fetch()) {
                    if (!$arItems[$item['ID']]) {
                        $arItems[$item['ID']] = [
                            'NAME' => $item['NAME'],
                            'COMPETENCIES' => [],
                            'COMPETENCIES_DEADLINE' => [],
                            'SEND_BOSS_AGREEMENT' => $item['SEND_BOSS_AGREEMENT_VALUE'],
                            'DEADLINE' => (int)$item['DEADLINE_VALUE'],
                            'TARGET_FUNCTION' => $item['TARGET_FUNCTION_VALUE'],
                            'TARGET_POSITION' => $item['TARGET_POSITION_VALUE'],
                            'NEXT_PROGRAM' => $item['NEXT_PROGRAM_VALUE'],
                        ];

                        if ($item['COMPETENCE_DEADLINE_VALUE']) {
                            $arDeadline = unserialize($item["COMPETENCE_DEADLINE_VALUE"]);
                            foreach ($arDeadline as $compId => $competenceDeadlineDays) {
                                $arItems[$item["ID"]]["COMPETENCIES_DEADLINE"][$compId] =  Common::getDeadlineDate($competenceDeadlineDays);
                            }
                        }
                    }

                    if ($item['COMPETENCIES_VALUE']) {
                        $arItems[$item['ID']]['COMPETENCIES'][] = $item['COMPETENCIES_VALUE'];
                    }
                }
            }
        }

        return $arItems;
    }

    /**
     * OnBeforeUserUpdate handler
     *
     * The method is called on the OnBeforeUserUpdate event
     * When adding new competencies to the user in the 'Available competencies' and 'Provides support for competencies' fields,
     * it adds more competencies at a lower level, if any.
     * @param $arFields - Array of actual values of user fields
     *
     * @return void
     */
    public static  function checkCompetenciesAddedToUser(&$arFields)
    {
        /**
         * Array of user field values before changes
         */
        $fieldsBeforeUserUpdate = \CUser::GetList(($by = "ID"), ($order = "asc"), array("ID" => $arFields["ID"]), array("SELECT" => array("UF_*")))->fetch();
        $arCompPrevLevelList = array();
        $arCompSupportPrevLevelList = array();

        if (is_array($arFields["UF_COMPETENTIES"])) {
            foreach ($arFields["UF_COMPETENTIES"] as $idComp) {

                if (is_array($fieldsBeforeUserUpdate["UF_COMPETENTIES"]) && !in_array($idComp, $fieldsBeforeUserUpdate["UF_COMPETENTIES"])) {
                    self::getPrevLevelList($idComp, $arCompPrevLevelList);
                    $arCompPrevLevelList[] = $idComp;
                }
            }
        }

        if (is_array($arFields["UF_COMP_SUPPORT"])) {
            foreach ($arFields["UF_COMP_SUPPORT"] as $idCompSupport) {

                if (is_array($fieldsBeforeUserUpdate["UF_COMP_SUPPORT"]) && !in_array($idCompSupport, $fieldsBeforeUserUpdate["UF_COMP_SUPPORT"])) {
                    self::getPrevLevelList($idCompSupport, $arCompSupportPrevLevelList);
                    $arCompSupportPrevLevelList[] = $idCompSupport;
                }
            }
        }


        /**
         * Removing empty elements
         */
        $arCompPrevLevelList = array_diff($arCompPrevLevelList, array(''));
        $arCompSupportPrevLevelList = array_diff($arCompSupportPrevLevelList, array(''));

        /**
         * Removing duplicate items
         */
        $arCompPrevLevelList = array_unique($arCompPrevLevelList, SORT_NUMERIC);
        $arCompSupportPrevLevelList = array_unique($arCompSupportPrevLevelList, SORT_NUMERIC);

        foreach ($arCompPrevLevelList as $compId) {
            if (!in_array($compId, $arFields["UF_COMPETENTIES"])) {
                $arFields["UF_COMPETENTIES"][] = $compId;
            }
        }

        foreach ($arCompSupportPrevLevelList as $compId) {

            if (!in_array($compId, $arFields["UF_COMP_SUPPORT"])) {
                $arFields["UF_COMP_SUPPORT"][] = $compId;
            }

            if (!in_array($compId, $arFields["UF_COMPETENTIES"])) {
                $arFields["UF_COMPETENTIES"][] = $compId;
            }
        }
    }

    /**
     * searches for the competency of the previous level
     *
     * @param $compId
     * @param $arCompPrevLevelList
     * @return mixed
     *
     * format:
        [ 81411, 81613 ]
     *
     * @throws \Bitrix\Main\ArgumentNullException
     * @throws \Bitrix\Main\ArgumentOutOfRangeException
     */
    private static function getPrevLevelList($compId, &$arCompPrevLevelList)
    {
        $prevLevel = \CIBlockElement::GetProperty(\Bitrix\Main\Config\Option::get('ithive.ipr', 'ipr_iblock_competenties'), $compId, array(), array("CODE" => "PREV_LEVEL"))->fetch();

        if (!empty($prevLevel['VALUE'])) {
            $arCompPrevLevelList[] = $prevLevel['VALUE'];
            self::getPrevLevelList($prevLevel['VALUE'], $arCompPrevLevelList);

            return $arCompPrevLevelList;
        }
    }

    /**
     * set property of date of IPR actions
     *
     * When the event is updated, updates the data of this event in the IPR
     * @param $arFields
     *
     * @return void
     */
    public static function updateEventsDate(&$arFields)
    {
        \CModule::IncludeModule('iblock');

        $iblockId = \CIBlock::GetList(["SORT" => "ASC"], ['CODE' => "ipr_actions"])->fetch()["ID"];
        $propertyEventsId = \CIBlockPropertyEnum::GetList(array(), array("IBLOCK_ID" => $iblockId, "CODE" => "TYPE", "XML_ID" => "events"))->fetch()["ID"];
        $iprActionsEvents = \CIBlockElement::GetList(array(), array("IBLOCK_ID" => $iblockId, "PROPERTY_TYPE" => $propertyEventsId, "PROPERTY_EVENT_ID" => $arFields["ID"]));

        while ($iprEvent = $iprActionsEvents->GetNext()) {
            \CIBlockElement::SetPropertyValues($iprEvent["ID"], $iblockId, $arFields["DATE_FROM"], "DATE_TO");
        }
    }

    /**
     * blocking delete of the "Development of corporate competencies" element of IPR positions
     *
     * @param $ID
     * @return false|void
     * @throws \Bitrix\Main\ArgumentNullException
     * @throws \Bitrix\Main\ArgumentOutOfRangeException
     */
    public static function blockingDeletionOfElementCorpComp($ID)
    {
        if ($ID == \Bitrix\Main\Config\Option::get("ithive.ipr", "ipr_element_corp_competenties")) {
            global $APPLICATION;
            $APPLICATION->throwException(Loc::getMessage("DELETE_WARNING"));
            return false;
        }
    }

    /**
     * blocking delete of the selfeducation element
     *
     * @param $ID
     * @return false|void
     * @throws \Bitrix\Main\LoaderException
     */
    public static function blockingDeletionOfElementSelfeducation($ID)
    {
        Loader::includeModule("iblock");
        $checkElSelfeducation = \CIBlockElement::GetList([], ["ID" => $ID], false, false, ["ID", "CODE"])->fetch();
        if (!empty($checkElSelfeducation) && $checkElSelfeducation["CODE"] === "selfeducation"){
            global $APPLICATION;
            $APPLICATION->throwException(Loc::getMessage("DELETE_WARNING_SELFEDUCATION"));
            return false;
        }
    }

    /**
     * blocking update of the selfeducation element
     *
     * @param $arFields
     * @return false|void
     * @throws \Bitrix\Main\LoaderException
     */
    public static function blockingUpdateOfElementSelfeducation($arFields)
    {
        Loader::includeModule("iblock");
        $checkElSelfeducation = \CIBlockElement::GetList([], ["ID" => $arFields["ID"]], false, false, ["ID", "CODE"])->fetch();
        if (!empty($checkElSelfeducation) && $checkElSelfeducation["CODE"] === "selfeducation"){
            global $APPLICATION;
            $APPLICATION->throwException(Loc::getMessage("UPDATE_WARNING_SELFEDUCATION"));
            return false;
        }
    }

    /**
     * OnAfterAttemptFinished handler
     * set date closed of IPR actions
     *
     * @param $ATTEMPT_ID
     * @throws \Bitrix\Main\LoaderException
     *
     * @return void
     */
    public static function updatingCourseDataAfterPassingTest($ATTEMPT_ID)
    {
        Loader::includeModule("learning");
        Loader::includeModule("iblock");

        \CTestAttempt::OnAttemptChange($ATTEMPT_ID);
        $resAttempt = \CTestAttempt::GetByID($ATTEMPT_ID);

        if ($arAttempt = $resAttempt->GetNext()) {

            if ($arAttempt["COMPLETED"] == "Y") {
                //Checking active IPR for user
                $checkActiveIpr = \CIBlockElement::GetList(array(), array("IBLOCK_CODE" => "ipr", "ACTIVE" => "Y", "PROPERTY_SOTRUDNIK" => $arAttempt["USER_ID"], "PROPERTY_STATUS_VALUE" => Loc::getMessage("IN_WORK")), false, array(), array("ID"))->fetch()["ID"];
                if (!empty($checkActiveIpr)) {

                    //obtaining all IPR competencies
                    $arCompIpr = array();
                    $resCompIpr = \CIBlockElement::GetList(array(), array("IBLOCK_CODE" => "ipr_comp", "ACTIVE" => "Y", "PROPERTY_IPR" => $checkActiveIpr), false, array(), array("ID"));
                    if ($resCompIpr->SelectedRowsCount() > 0) {
                        while ($comp = $resCompIpr->fetch()) {
                            $arCompIpr[] = $comp["ID"];
                        }
                    }

                    if (!empty($arCompIpr)) {

                        // Get tests id list in course
                        $arTestsOfCourse = [];
                        $res = TestTable::getList([
                            'select' => [
                                'ID'
                            ],
                            'filter' => [
                                'ACTIVE' => 'Y',
                                'COURSE_ID' => $arAttempt['COURSE_ID']
                            ]
                        ]);
                        while ($row = $res->fetch())
                        {
                            $arTestsOfCourse[] = $row['ID'];
                        }

                        // Get actions IPR with type 'test'
                        $IprActionsIblockId = Option::get('ithive.ipr', 'ipr_iblock_actions_in_ipr');
                        $IprActionsDC = Iblock::wakeUp($IprActionsIblockId)->getEntityDataClass();

                        $testTypeID = \CIBlockPropertyEnum::GetList(
                            [],
                            [
                                'PROPERTY_CODE' => 'TYPE',
                                'XML_ID' => 'test'
                            ]
                        )->Fetch()['ID'];

                        $arForCheckFinishedCourse = [];
                        $res = $IprActionsDC::getList([
                            'select' => [
                                'ID',
                                'ACT_ID_' => 'ACT_ID',
                                'COMP_' => 'COMP',
                                'DATE_CLOSED_' => 'DATE_CLOSED',
                                'TYPE_' => 'TYPE',
                            ],
                            'filter' => [
                                'ACTIVE' => 'Y',
                                'COMP_VALUE' => $arCompIpr,
                                'ACT_ID_VALUE' => $arTestsOfCourse,
                                'TYPE_VALUE' => $testTypeID
                            ]
                        ]);
                        while ($row = $res->fetch())
                        {
                            $row['ACT_ID_VALUE'] = (int)$row['ACT_ID_VALUE'];
                            if ($row['ACT_ID_VALUE'] === (int)$arAttempt['TEST_ID']) {
                                \CIBlockElement::SetPropertyValuesEx(
                                    $row['ID'],
                                    '',
                                    [
                                        'DATE_CLOSED' => $arAttempt['DATE_END']
                                    ]
                                );
                                $row['DATE_CLOSED_VALUE'] = $arAttempt['DATE_END'];
                            }
                            $arForCheckFinishedCourse[(int)$row['COMP_VALUE']][$row['ACT_ID_VALUE']] = $row;
                            // Set if is need 'DATE_CLOSED' for ipr action with type 'course'
                        }
                        if (count($arForCheckFinishedCourse)) {
                             self::checkingIfCourseIsOver(
                                 $arForCheckFinishedCourse,
                                 $arAttempt['DATE_END'], $arAttempt['COURSE_ID']
                             );
                        }
                    }
                }
            }
        }
    }

    /**
     * check if course is over
     *
     * @param $arForCheckFinishedCourse
     * @param $dateClosed
     * @param $courseId
     *
     * @return void
     */
    protected static function checkingIfCourseIsOver($arForCheckFinishedCourse, $dateClosed, $courseId)
    {
        $totalTestCount = 0;
        $completedTestCount = 0;

        if (is_array($arForCheckFinishedCourse)) {

            $compId = (int)array_key_first($arForCheckFinishedCourse);
            $totalTestCount = count($arForCheckFinishedCourse[$compId]);

            foreach ($arForCheckFinishedCourse[$compId] as $testAction) {
                if ($testAction['DATE_CLOSED_VALUE']) {
                    $completedTestCount++;
                }
            }

            if ($totalTestCount === $completedTestCount) {
                // Update 'DATE_CLOSED' for ipr action with type 'course'
                $IprActionsIblockId = Option::get('ithive.ipr', 'ipr_iblock_actions_in_ipr');
                $IprActionsDC = Iblock::wakeUp($IprActionsIblockId)->getEntityDataClass();
                $courseTypeID = \CIBlockPropertyEnum::GetList(
                    [],
                    [
                        'PROPERTY_CODE' => 'TYPE',
                        'XML_ID' => 'course'
                    ]
                )->Fetch()['ID'];
                $arForCheckFinishedCourse = [];
                $actionCourseId = $IprActionsDC::getList([
                    'select' => [
                        'ID',
                        'ACT_ID_' => 'ACT_ID',
                        'COMP_' => 'COMP',
                        'DATE_CLOSED_' => 'DATE_CLOSED',
                        'TYPE_' => 'TYPE',
                    ],
                    'filter' => [
                        'ACTIVE' => 'Y',
                        'COMP_VALUE' => $compId,
                        'ACT_ID_VALUE' => $courseId,
                        'TYPE_VALUE' => $courseTypeID
                    ]
                ])->fetch()['ID'];
                \CIBlockElement::SetPropertyValues(
                    $actionCourseId,
                    Option::get("ithive.ipr", "ipr_iblock_actions_in_ipr"),
                    $dateClosed,
                    "DATE_CLOSED"
                );
            }
        }
    }

    /**
     * OnBeforeIBlockElementDelete handler
     * blocking delete type of actions
     *
     * @param $elementId
     *
     * @return bool
     */
    public static function deleteActionTypeEvent($elementId)
    {
        $res = \CIBlockElement::GetList([], ['ID' => $elementId])->GetNextElement();
        if (!empty($res)) {
            $arElement = $res->GetFields();
            $request = Context::getCurrent()->getRequest();

            if (
                ($arElement['IBLOCK_CODE'] === 'ipr_type_actions' || $arElement['IBLOCK_CODE'] === 'ipr_events') &&
                $request->isAdminSection()
            ) {
                global $APPLICATION;
                $APPLICATION->ThrowException(Loc::getMessage('ERROR_ACTION_TYPE'));
                return false;
            }
        }
    }

    /**
     * OnBeforeIBlockElementAdd hanler
     * blocking add new type of actions
     *
     * @param $arFields
     *
     * @return bool
     */
    public static function addActionTypeEvent($arFields)
    {
        $dbIblock = IblockTable::getList([
            'select' => ['ID'],
            'filter' => ['CODE' => ['ipr_type_actions', 'ipr_events']]
        ])->fetchAll();
        $iblocks = array_column($dbIblock, 'ID');
        $request = Context::getCurrent()->getRequest();

        if (in_array($arFields['IBLOCK_ID'], $iblocks) && $request->isAdminSection()) {
            global $APPLICATION;
            $APPLICATION->ThrowException(Loc::getMessage('ERROR_ACTION_TYPE'));
            return false;
        }
    }


    /**
     * OnBeforeIBlockElementUpdate handler
     * set active element if is course
     * check update code of template
     *
     * @param $arFields
     *
     * @return bool
     */
    public static function updateActionTypeEvent(&$arFields)
    {
        $dbIblock = IblockTable::getList([
            'select' => ['ID', 'CODE'],
            'filter' => ['CODE' => ['ipr_type_actions', 'ipr_events']]
        ])->fetchAll();

        $iblockId = 0;
        $iblockIdEvents = 0;

        foreach ($dbIblock as $arIb) {
            if ($arIb['CODE'] === 'ipr_type_actions') {
                $iblockId = (int) $arIb['ID'];
            } elseif ($arIb['CODE'] === 'ipr_events') {
                $iblockIdEvents = (int) $arIb['ID'];
            }
        }

        if ((int) $arFields['IBLOCK_ID'] === $iblockId) {

            $getElementTemplateCode = \CIBlockElement::GetList(
                [],
                ["IBLOCK_ID" => $arFields["IBLOCK_ID"], "ID" => $arFields["ID"], "ACTIVE" => "Y"],
                false,
                [],
                ["ID", "IBLOCK_ID", "PROPERTY_TEMPLATE_CODE"]
            )->fetch()["PROPERTY_TEMPLATE_CODE_VALUE"];

            if ($getElementTemplateCode == "course") {
                $arFields["ACTIVE"] = "Y";
            }

            $templateProperty = \CIBlockProperty::GetList([], ["IBLOCK_ID" => $iblockId, "CODE" => "TEMPLATE_CODE"])->fetch()["ID"];

            if (!empty($templateProperty) && !empty($arFields["PROPERTY_VALUES"][$templateProperty])) {
                foreach ($arFields["PROPERTY_VALUES"][$templateProperty] as $value) {
                    if (!empty($value["VALUE"])) {
                        $isElement = \CIBlockElement::GetList([], ["ID" => $arFields["ID"], "PROPERTY_TEMPLATE_CODE" => $value["VALUE"]])->fetch()["ID"];
                        if (empty($isElement)) {
                            global $APPLICATION;
                            $APPLICATION->ThrowException(Loc::getMessage('ERROR_EDIT_ACTION_TYPE'));
                            return false;
                        }
                    } else {
                        global $APPLICATION;
                        $APPLICATION->ThrowException(Loc::getMessage('ERROR_EDIT_ACTION_TYPE'));
                        return false;
                    }
                }
            }
        } elseif ((int) $arFields['IBLOCK_ID'] == $iblockIdEvents) {
            $request = Context::getCurrent()->getRequest();

            if ($request->isAdminSection()) {
                global $APPLICATION;
                $APPLICATION->ThrowException(Loc::getMessage('ERROR_ACTION_TYPE'));
                return false;
            }
        }
    }

    /**
     * OnBeforeIBlockElementUpdate handler
     * add user to calendar event
     *
     * @param $arFields
     *
     * @return void
     */
    public static function addUserToIprEvent(&$arFields)
    {
        if (Option::get("ithive.ipr", "add_students_for_events") == "Y" &&
            Option::get("ithive.ipr", "ipr_iblock_ipr") == $arFields["IBLOCK_ID"]) {

            Loader::includeModule("calendar");

            $arOldIprData = \IPR\Element::GetByID($arFields["ID"]);
            $workStatusId = \CIBlockPropertyEnum::GetList([], ["IBLOCK_ID" => $arFields["IBLOCK_ID"], "CODE" => "STATUS", "XML_ID" => "WORK"])->Fetch()["ID"];

            if (
                !empty($arOldIprData["PROPERTIES"]["STATUS"]) &&
                $arOldIprData["PROPERTIES"]["STATUS"]["VALUE_XML_ID"] !== "FINISHED" &&
                (!empty($arFields["PROPERTY_VALUES"]) && ($arFields["PROPERTY_VALUES"][$arOldIprData["PROPERTIES"]["STATUS"]["ID"]][0]["VALUE"] == $workStatusId ||
                    $arFields["STATUS"][$arOldIprData["PROPERTIES"]["STATUS"]["ID"]]["VALUE"] == $workStatusId)
                )
            ) {
                $iprCompActionList = \IPR\Action::getIprActionsList($arFields["ID"]);

                foreach ($iprCompActionList as $comp) {
                    if ($comp["PROPERTIES"]["TYPE"]["VALUE_XML_ID"] == "events" && !empty($comp["PROPERTIES"]["EVENT_ID"]["VALUE"])) {

                        $eventAttendeeList = \CCalendarEvent::GetById($comp["PROPERTIES"]["EVENT_ID"]["VALUE"], false);
                        $arEventUsers = [];
                        $isattendeesEntityList = false;
                        foreach ($eventAttendeeList["attendeesEntityList"] as $attendeesEntityList) {
                            if ((int)$attendeesEntityList["id"] == (int)$arOldIprData["PROPERTIES"]["SOTRUDNIK"]["VALUE"]) {
                                $isattendeesEntityList = true;
                                break;
                            }
                            $arEventUsers['USERS'][] = $attendeesEntityList["id"];
                            $arEventUsers['USERS_CODE'][] = "U" . $attendeesEntityList["id"];
                        }

                        if (!$isattendeesEntityList) {
                            $arEventUsers['USERS'][] = $arOldIprData["PROPERTIES"]["SOTRUDNIK"]["VALUE"];
                            $arEventUsers['USERS_CODE'][] = "U" . $arOldIprData["PROPERTIES"]["SOTRUDNIK"]["VALUE"];

                            $params = [
                                "arFields" => [
                                    "ID" => $comp["PROPERTIES"]["EVENT_ID"]["VALUE"],
                                    "IS_MEETING" => 1,
                                    "SECTION_CAL_TYPE" => "user",
                                    "ATTENDEES_CODES" => $arEventUsers['USERS_CODE'],
                                    "ATTENDEES" => $arEventUsers['USERS'],
                                    "MEETING" => ["NOTIFY" => 1, "MEETING_CREATOR" => 0, "HIDE_GUESTS" => 1]
                                ],
                                'sendInvitations' => false,
                            ];

                            $resEvent = \CCalendar::SaveEventEx($params);

                            if (isset($resEvent["id"]) && !empty($resEvent["id"])){
                                $resNewEventId = \CCalendarEvent::GetList(['arFilter' => ["OWNER_ID" => $arOldIprData["PROPERTIES"]["SOTRUDNIK"]["VALUE"], "PARENT_ID" => $resEvent["id"]]])[0]['ID'];

                                if (!empty($resNewEventId)){
                                    \CCalendarEvent::SetMeetingStatus([
                                        'userId' => $arOldIprData["PROPERTIES"]["SOTRUDNIK"]["VALUE"],
                                        'eventId' => (int)$resNewEventId,
                                        'status' => "Y",
                                        'personalNotification' => true
                                    ]);
                                }
                            }
                        }
                    }
                }
            }
        }
    }


    /**
     * OnGetDependentModule handler
     * Registers the module in the push and pull module
     *
     * @return array
     */
    public static function onGetDependentModule()
    {
        return Array(
            "MODULE_ID" => static::$MODULE_ID,
            "USE" => ["PUBLIC_SECTION"]
        );
    }
}
