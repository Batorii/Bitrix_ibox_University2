<?php

namespace IPR;

use Bitrix\Main\ArgumentException;
use Bitrix\Main\DB\SqlQueryException;
use Bitrix\Main\Loader;
use Bitrix\Main\Config\Option;
use Bitrix\Main\LoaderException;
use Bitrix\Main\Localization\Loc;
use Bitrix\Iblock\IblockTable;
use Bitrix\Iblock\PropertyTable;
use Bitrix\Iblock\PropertyEnumerationTable;
use Bitrix\Main\NotImplementedException;
use Bitrix\Main\ObjectPropertyException;
use Bitrix\Main\SystemException;
use CTaskAssertException;
use Ipr\API\Ipr\Ipr;
use Bitrix\Iblock\Iblock;
use Bitrix\Main;
use Bitrix\Tasks;
use Bitrix\Tasks\Template\DependencyTable;
use Bitrix\Tasks\Internals\Task\TemplateTable;
use Bitrix\Tasks\Internals\Task\Template\TemplateMemberTable;
use Bitrix\Tasks\TaskTable;
use Bitrix\Tasks\Internals\Task\ParameterTable;
use Bitrix\Tasks\Manager\Task\Parameter;
use Bitrix\Iblock\ElementTable;
use Bitrix\Main\Engine\CurrentUser;

Loc::loadMessages(__FILE__);

/**
 * Class Element
 *
 * @package IPR
 */
class Element
{
    /**
     * @var string
     */
    private static $moduleId = "ithive.ipr";

    /**
     * replace links
     *
     * @param $text
     * @return string
     */
    public static function blankUrl($text)
    {
        $pattern = "/(href=('|\")(.*)('|\"))/";
        $replace = "$0 target='_blank'";
        $text = preg_replace($pattern, $replace, $text);

        return $text;
    }

    /**
     * add managers for user data
     *
     * @param $user
     * @return void
     */
    public static function prepareSubordination(&$user)
    {
        //managers
        $user['MANAGERS'] = array();
        $managers = \CIntranetUtils::GetDepartmentManager($user["UF_DEPARTMENT"], $user["ID"], true);
        foreach ($managers as $key => $manager) {
            $user['MANAGERS'][$key] = $manager;
        }
    }

    /**
     * get data of ipr by id
     *
     * @param $iprId
     * @return array|void
     *
     * format:
     * [
     * 'ID' => 1,
     * 'ACTIVE' => 'Y',
     * 'NAME' => 'Name',
     * 'PROPERTIES' => []
     * ...
     * ]
     * @throws \Bitrix\Main\LoaderException
     * @todo refactor method to UserTable
     *
     */
    public static function GetByID($iprId)
    {
        if (
            !Loader::includeModule("iblock")
            || !Loader::includeModule("learning")
            || !Loader::includeModule("tasks")
            || !Loader::includeModule("socialnetwork")
            || (!intval($iprId))
        ) {
            return;
        }

        global $USER;

        $arIpr = [];

        if ($dbIpr = \CIBlockElement::GetList(
                ['SORT' => 'ASC', 'NAME' => 'ASC'],
                ["IBLOCK_ID" => Option::get('ithive.ipr', 'ipr_iblock_ipr'), "ID" => $iprId]
        )->GetNextElement()) {
            $arIpr = $dbIpr->GetFields();
            $arIpr["PROPERTIES"] = $dbIpr->GetProperties();
            $arIpr['NEW_ACTIONS'] = [];

            $iprDateStart = new \DateTime($arIpr['PROPERTIES']['START_FACT']['VALUE']);

            // Let's collect information about the owner of the IPR
            $userParams = array(
                "SELECT" => array("UF_POSITION", 'UF_DEPARTMENT'),
                "FIELDS" => array(
                    "ID",
                    "ACTIVE",
                    "NAME",
                    "LOGIN",
                    "LAST_NAME",
                    "SECOND_NAME",
                    "WORK_POSITION",
                    "DETAIL_URL",
                    "PERSONAL_PHOTO"
                ),
                "NAV_PARAMS" => $nav_params,
                "ONLINE_INTERVAL" => $onlineInterval
            );

            $userBy = "id";
            $userOrder = "desc";

            $rsUser = \CUser::GetList(
                $userBy,
                $userOrder,
                array("ID" => $arIpr["PROPERTIES"]["SOTRUDNIK"]["VALUE"]),
                $userParams
            );
            $arIpr["USER"] = $arUser = $rsUser->Fetch();

            $rsUser = \CUser::GetList(
                $userBy,
                $userOrder,
                array(
                    "ID" => (!empty($arIpr["PROPERTIES"]["CUR_MANAGER"]["VALUE"])) ? $arIpr["PROPERTIES"]["CUR_MANAGER"]["VALUE"] : self::getUserManager(
                        $arIpr["PROPERTIES"]["SOTRUDNIK"]["VALUE"]
                    )
                ),
                $userParams
            );
            $arIpr["CUR_MANAGER"] = $arManager = $rsUser->Fetch();

            // get the leader
            self::prepareSubordination($arIpr["USER"]);

            // Get access rights
            $userId = CurrentUser::get()->getId();
            if (\CIBlockElementRights::UserHasRightTo($arIpr["IBLOCK_ID"], $arIpr["ID"], "element_read")
                || array_key_exists($userId, $arIpr['USER']['MANAGERS'])
                || self::checkUserInGroupSetCourse($userId)
            ) {
                $ob = new \CIBlockElementRights($arIpr["IBLOCK_ID"], $arIpr["ID"]);
                $arIpr["PERMISSIONS"] = $ob->GetRights();
                $arIpr["CAN_EDIT"] = \CIBlockElementRights::UserHasRightTo($arIpr["IBLOCK_ID"], $arIpr["ID"], "element_edit");
                $arIpr["CAN_DELETE"] = \CIBlockElementRights::UserHasRightTo($arIpr["IBLOCK_ID"], $arIpr["ID"], "element_delete");
                $arIpr["EDITABLE"] = (($arIpr["PROPERTIES"]["STATUS"]["XML_ID_VALUE"] == "NEW" || $arIpr["PROPERTIES"]["STATUS"]["XML_ID_VALUE"] == "SOGL") ? true : false);

                if ($arIpr['PROPERTIES']['SOTRUDNIK']['VALUE'] == $userId && $arIpr["PROPERTIES"]["STATUS"]["VALUE_XML_ID"] === "SOGL") {
                    $arIpr["CAN_EDIT"] = false;
                }

                if ($arIpr['PROPERTIES']['SOTRUDNIK']['VALUE'] == $userId) {
                    $arIpr["CAN_DELETE"] = false;
                }

                if ($USER->IsAdmin() && $arIpr["PROPERTIES"]["STATUS"]["VALUE_XML_ID"] === "FINISHED") {
                    $arIpr["CAN_DELETE"] = true;
                }

                $monthAgo = new \DateTime("NOW");
                $monthAgo->modify('-1 month');

                // Name of the target position
                $targetPosition = \IPR\Position::GetByID($arIpr["PROPERTIES"]["TARGET_POSITION"]["VALUE"]);
                $arIpr["PROPERTIES"]["TARGET_POSITION"]["DESCRIPTION"] = $targetPosition["NAME"];
                $arIpr["USER"]["WORK_POSITION_TEXT"] = $arUser["WORK_POSITION"];

                if (intval($arUser["UF_POSITION"])) {
                    \CModule::IncludeModule("iblock");
                    $resPosition = \CIBlockElement::GetByID($arUser["UF_POSITION"])->Fetch();
                    $arIpr["USER"]["WORK_POSITION"] = $resPosition["NAME"];
                }
                $arIpr["USER"]["USER_LINK"] = $GLOBALS["APPLICATION"]->IncludeComponent(
                    "bitrix:main.user.link",
                    "ithive_ipr",
                    array(
                        "ID" => $arUser["ID"],
                        "HTML_ID" => "structure_list_" . $arUser["ID"],
                        "NAME" => $arUser["NAME"],
                        "LAST_NAME" => $arUser["LAST_NAME"],
                        "SECOND_NAME" => $arUser["SECOND_NAME"],
                        "LOGIN" => $arUser["LOGIN"],
                        "WORK_POSITION" => $arUser["WORK_POSITION"],
                        "PROFILE_URL" => $arUser["DETAIL_URL"],
                        "PATH_TO_SONET_MESSAGES_CHAT" => "",
                        "PATH_TO_CONPANY_DEPARTMENT" => "",
                        "PATH_TO_VIDEO_CALL" => "",
                        "USE_THUMBNAIL_LIST" => "Y",
                        "THUMBNAIL_LIST_SIZE" => "52",
                        "DATE_TIME_FORMAT" => "",
                        "SHOW_LOGIN" => false,
                        "DO_RETURN" => "Y",
                    ),
                    false
                    , array("HIDE_ICONS" => "Y")
                );

                $arIpr["CUR_MANAGER"]["USER_LINK"] = $GLOBALS["APPLICATION"]->IncludeComponent(
                    "bitrix:main.user.link",
                    "ithive_ipr",
                    array(
                        "ID" => $arManager["ID"],
                        "HTML_ID" => "structure_list_" . $arManager["ID"],
                        "NAME" => $arManager["NAME"],
                        "LAST_NAME" => $arManager["LAST_NAME"],
                        "SECOND_NAME" => $arManager["SECOND_NAME"],
                        "LOGIN" => $arManager["LOGIN"],
                        "WORK_POSITION" => $arManager["WORK_POSITION"],
                        "PROFILE_URL" => $arManager["DETAIL_URL"],
                        "PATH_TO_SONET_MESSAGES_CHAT" => "",
                        "PATH_TO_CONPANY_DEPARTMENT" => "",
                        "PATH_TO_VIDEO_CALL" => "",
                        "USE_THUMBNAIL_LIST" => "Y",
                        "THUMBNAIL_LIST_SIZE" => "52",
                        "DATE_TIME_FORMAT" => "",
                        "SHOW_LOGIN" => false,
                        "DO_RETURN" => "Y",
                    ),
                    false
                    , array("HIDE_ICONS" => "Y")
                );

                $arIpr["COMPETENTIES"] = [];
                $dbCompIprs = \CIBlockElement::GetList(['SORT' => 'ASC', 'NAME' => 'ASC'],
                    ["IBLOCK_ID" => Option::get('ithive.ipr', 'ipr_iblock_competenties_in_ipr'), "PROPERTY_IPR" => $iprId]);
                while ($dbCompIpr = $dbCompIprs->GetNextElement()) {
                    $arCompIpr = $dbCompIpr->GetFields();
                    $arCompIpr["PROPERTIES"] = $dbCompIpr->GetProperties();
                    // Name of competency
                    $compName = \IPR\Position::GetByID($arCompIpr["PROPERTIES"]["COMPETENCY"]["VALUE"]);
                    $arCompIpr["PROPERTIES"]["COMPETENCY"]["DESCRIPTION"] = $compName["NAME"];

                    $arCompIpr["ACTIONS"] = [];

                    $arIpr["COMPETENTIES"][$arCompIpr["ID"]] = $arCompIpr;
                }

                if (!empty($arIpr["COMPETENTIES"])) {
                    // Collect information about the action (name, links, etc.)
                    $dbActIprs = \CIBlockElement::GetList(['SORT' => 'ASC', 'NAME' => 'ASC'],
                        ["IBLOCK_ID" => Option::get('ithive.ipr', 'ipr_iblock_actions_in_ipr'), "PROPERTY_COMP" => array_keys($arIpr["COMPETENTIES"])]);
                    while ($dbActIpr = $dbActIprs->GetNextElement()) {
                        $arActIpr = $dbActIpr->GetFields();
                        $arActIpr["PROPERTIES"] = $dbActIpr->GetProperties();
                        $arActIpr["INFO"] = \IPR\Action::getActionInfo($arActIpr);

                        if ($arActIpr["PROPERTIES"]["ADDED_AFTER_START"]["VALUE_XML_ID"] == "Y") {
                            $arIpr['NEW_ACTIONS'][$arActIpr['ID']] = $arActIpr;
                        }

                        if (!empty($arActIpr['DATE_CLOSED'])) {
                            $actionDateClosed = new \DateTime($arActIpr['DATE_CLOSED']);
                            if ($actionDateClosed >= $monthAgo) {
                                $arIpr['MONTH_CLOSED_ACTIONS'][$arActIpr['ID']] = $arActIpr;
                            }
                        }

                        $compId = $arActIpr["PROPERTIES"]["COMP"]["VALUE"];
                        if ($arActIpr["PROPERTIES"]["TYPE"]["VALUE_XML_ID"] == "others") {
                            $arIpr["COMPETENTIES"][$compId]["ACTIONS"][$arActIpr["PROPERTIES"]["TYPE"]["VALUE_XML_ID"]][$arActIpr["INFO"]["ID"]]["USER"] = $arActIpr["INFO"];
                            $arIpr["COMPETENTIES"][$compId]["ACTIONS"][$arActIpr["PROPERTIES"]["TYPE"]["VALUE_XML_ID"]][$arActIpr["INFO"]["ID"]]["ACTIONS"][$arActIpr["ID"]] = $arActIpr;
                            $arIpr["COMPETENTIES"][$compId]["ACTIONS"][$arActIpr["PROPERTIES"]["TYPE"]["VALUE_XML_ID"]][$arActIpr["INFO"]["ID"]]["LINK"] = $GLOBALS["APPLICATION"]->IncludeComponent(
                                "bitrix:main.user.link",
                                "",
                                array(
                                    "ID" => $arActIpr["INFO"]["ID"],
                                    "HTML_ID" => "structure_list_" . $arActIpr["INFO"]["ID"],
                                    "NAME" => $arActIpr["INFO"]["NAME"],
                                    "LAST_NAME" => $arActIpr["INFO"]["LAST_NAME"],
                                    "SECOND_NAME" => $arActIpr["INFO"]["SECOND_NAME"],
                                    "LOGIN" => $arActIpr["INFO"]["LOGIN"],
                                    "PROFILE_URL" => $arActIpr["INFO"]["DETAIL_URL"],
                                    "PATH_TO_SONET_MESSAGES_CHAT" => "",
                                    "PATH_TO_CONPANY_DEPARTMENT" => "",
                                    "PATH_TO_VIDEO_CALL" => "",
                                    "USE_THUMBNAIL_LIST" => "N",
                                    "DATE_TIME_FORMAT" => "",
                                    "SHOW_LOGIN" => false,
                                    "DO_RETURN" => "Y",
                                ),
                                false
                                , array("HIDE_ICONS" => "Y")
                            );
                        } else {
                            $arIpr["COMPETENTIES"][$compId]["ACTIONS"][$arActIpr["PROPERTIES"]["TYPE"]["VALUE_XML_ID"]][$arActIpr["ID"]] = $arActIpr;
                        }
                    }
                }

                // Story
                $arIpr["HISTORY"] = \IPR\History::GetList([], ["ID_IPR" => $iprId]);
            } else {
                return [];
            }
        }

        self::checkIsEvents($arIpr["COMPETENTIES"]);
        return $arIpr;
    }

    /**
     * check if user in group of set courses
     *
     * @param $userId
     * @return bool
     */
    public static function checkUserInGroupSetCourse($userId)
    {
        $arUserGroups = \CUser::GetUserGroup($userId);
        if (!empty(Option::get("ithive.ipr", "ipr_group_ithive_set_course")) &&
            in_array(Option::get("ithive.ipr", "ipr_group_ithive_set_course"), $arUserGroups)) {
            return true;
        } else {
            return false;
        }
    }

    /**
     * get list IDs of competencies added in IPR
     *
     * @param $iprId
     *
     * @return array
     *
     * format:
     * [
     * 22000,
     * 21999,
     * 21998
     * ...
     * ]
     */
    public static function GetCompIDList($iprId)
    {
        if (!Loader::includeModule("iblock")) {
            return [];
        }

        $arCompIDList = [];

        $dbCompIprs = \CIBlockElement::GetList(['SORT' => 'ASC', 'NAME' => 'ASC'],
            ["IBLOCK_ID" => Option::get('ithive.ipr', 'ipr_iblock_competenties_in_ipr'), "PROPERTY_IPR" => $iprId],
            false,
            false,
            ["ID", "IBLOCK_ID"]);
        while ($dbCompIpr = $dbCompIprs->GetNextElement()) {
            $arCompIpr = $dbCompIpr->GetFields();
            $arCompIDList[] = $arCompIpr["ID"];
        }

        return $arCompIDList;
    }

    /**
     * get list real IDs of competencies added in IPR
     *
     * @param $iprId
     *
     * @return array
     *
     * format:
     * [
     * 22000,
     * 21999,
     * 21998
     * ...
     * ]
     */
    public static function GetCompRealIDList($iprId)
    {
        if (!Loader::includeModule("iblock")) {
            return [];
        }

        $arCompIDList = [];

        $dbCompIprs = \CIBlockElement::GetList(['SORT' => 'ASC', 'NAME' => 'ASC'],
            ["IBLOCK_ID" => Option::get('ithive.ipr', 'ipr_iblock_competenties_in_ipr'), "PROPERTY_IPR" => $iprId],
            false,
            false,
            ["ID", "IBLOCK_ID", "PROPERTY_COMPETENCY"]);
        while ($dbCompIpr = $dbCompIprs->GetNextElement()) {
            $arCompIpr = $dbCompIpr->GetFields();
            $arCompIpr["PROPERTIES"] = $dbCompIpr->GetProperties();
            $arCompIDList[] = $arCompIpr["PROPERTIES"]["COMPETENCY"]["VALUE"];
        }

        return $arCompIDList;
    }

    /**
     * get list real IDs of actions added in IPR
     *
     * @param $iprId
     *
     * @return array
     *
     * format:
     * [
     * 'rmactions' =>
     * [
     * 13796,
     * 13792,
     * 13729
     * ],
     * 'course' =>
     * [
     * 59,
     * 2,
     * 66
     * ],
     * 'library' =>
     * [
     * 16762,
     * 16754
     * ],
     * 'events' =>
     * [
     * 13808
     * ]
     * ]
     */
    public static function GetActionsRealIDList($iprId)
    {
        if (!Loader::includeModule("iblock")) {
            return [];
        }

        $arResult = [];

        $dbCompIprs = \CIBlockElement::GetList(['SORT' => 'ASC', 'NAME' => 'ASC'],
            ["IBLOCK_ID" => Option::get('ithive.ipr', 'ipr_iblock_competenties_in_ipr'), "PROPERTY_IPR" => $iprId],
            false,
            false,
            ["ID", "IBLOCK_ID", "PROPERTY_COMPETENCY"]);
        while ($dbCompIpr = $dbCompIprs->GetNextElement()) {
            $arCompIpr = $dbCompIpr->GetFields();
            $dbActionsIprs = \CIBlockElement::GetList(["ID", "IBLOCK_ID", "PROPERTY_*"],
                ["IBLOCK_ID" => Option::get('ithive.ipr', 'ipr_iblock_actions_in_ipr'), "PROPERTY_COMP" => $arCompIpr['ID']]);
            while ($dbActionIpr = $dbActionsIprs->GetNextElement()) {
                $arActionIpr = $dbActionIpr->GetFields();
                $arActionIpr["PROPERTIES"] = $dbActionIpr->GetProperties();
                $arResult[$arActionIpr["PROPERTIES"]['TYPE']['VALUE_XML_ID']][] = $arActionIpr["PROPERTIES"]['ACT_ID']['VALUE'];
            }
        }

        return $arResult;
    }

    /**
     * get not finished IPR of user
     *
     * @param $userId
     * @return array|false
     *
     * format:
     * [
     * [
     * 'ID' => 1,
     * 'ACTIVE' => 'Y',
     * 'NAME' => 'Name'
     * ...
     * ]
     * ]
     * @throws \Bitrix\Main\LoaderException
     * @deprecated - Attention, at the moment a user can have more than one IPR card
     *
     */
    public static function GetUserList($userId)
    {
        if (!Loader::includeModule("iblock") || !self::CanView()) {
            return false;
        }

        $permission = "Y";
        if (self::checkUserInGroupSetCourse($userId)) {
            $permission = "N";
        }
        $iblockIprId = Option::get('ithive.ipr', 'ipr_iblock_ipr');
        $finishedId = \CIBlockPropertyEnum::GetList([],
            ["IBLOCK_ID" => $iblockIprId, "CODE" => "STATUS", "XML_ID" => 'FINISHED'])->Fetch()["ID"];
        $arResult = \CIBlockElement::GetList(['ID' => 'DESC'],
            [
                "IBLOCK_ID" => $iblockIprId,
                "PROPERTY_SOTRUDNIK" => $userId,
                "!PROPERTY_STATUS" => $finishedId,
                "CHECK_PERMISSIONS" => $permission
            ])->Fetch();

        return $arResult;
    }

    /**
     * create company competencies for user
     *
     * @param int $positionId - position for corporate competencies
     * @param int $competenceSectionId - section of corporate competencies
     * @param array $arCompetenceIds - array of selected corporate competencies
     * @param bool|int $userId - User ID
     * @param array $arLang - language meanings for names
     * @param string $newElementName - Name of the future information block element
     * @return bool
     * @throws LoaderException
     * @throws \Bitrix\Main\LoaderException
     * @todo refactor method to UserTable
     *
     */
    public static function CreateCompanyCompetence(
        $positionId = 0,
        $competenceSectionId,
        $arCompetenceIds,
        $userId = false,
        array $arLang = [],
        $period = 12,
        $managerId = '',
        string $newElementName = '',
        $additionalProperties = []
    ) {
        if (!Loader::includeModule("iblock")) {
            return false;
        }

        if (!$userId) {
            $userId = $GLOBALS["USER"]->GetID();
        }

        //If the User has exceeded the limit on the number of active programs
        $userActiveIprs = Ipr::getUserPrograms($userId, ["NEW", "SOGL", "WORK"]);
        if (!$additionalProperties['SKIP_COUNT_PROGRAMS_CHECK'] && count($userActiveIprs) >= Option::get(
                "ithive.ipr",
                "count_of_possible_programs"
            )) {
            return false;
        }

        $arUser = \CUser::GetList($by, $order, ["ID" => $userId], ["SELECT" => ["UF_*"], "FIELDS" => ["NAME", "LAST_NAME",]]
        )->Fetch();

        $iblockIprId = \CIBlock::GetList([], ["CODE" => "ipr"])->Fetch()["ID"];

        $typeId = \CIBlockPropertyEnum::GetList([], ["IBLOCK_ID" => $iblockIprId, "CODE" => "TYPE", "XML_ID" => 'ipr']
        )->Fetch()["ID"];

        $userName = $arUser["LAST_NAME"] . " " . $arUser["NAME"];

        $statusName = "WORK";
        if (isset($additionalProperties["AGREE_WITH_MANAGER"]) && $additionalProperties["AGREE_WITH_MANAGER"] === "true") {
            $statusName = "NEW";
        }
        $statusId = \CIBlockPropertyEnum::GetList([],
            ["IBLOCK_ID" => $iblockIprId, "CODE" => "STATUS", "XML_ID" => $statusName])->Fetch()["ID"];

        if (isset($additionalProperties["TARGET_POSITION"]) && $additionalProperties["TARGET_POSITION"] > 0) {
            $positionId = $additionalProperties["TARGET_POSITION"];
        }

        //IPR
        $el = new \CIBlockElement;

        $arProps = [];
        $arProps["SOTRUDNIK"] = $userId;
        $arProps["STATUS"] = $statusId;
        $arProps["TARGET_POSITION"] = (int)$positionId;
        $arProps["TYPE"] = $typeId;
        $arProps['IPR_PROGRAM_TEMPLATES'] = $additionalProperties['IPR_PROGRAM_TEMPLATES'];
        $arProps['PERIOD'] = \CIBlockPropertyEnum::GetList([],
            ["IBLOCK_ID" => $iblockIprId, "CODE" => "PERIOD", "XML_ID" => $period])->Fetch()["ID"];
        $arProps['FINISH_DATE'] = date("d.m.Y", strtotime("+" . $period . "month"));
        if (isset($additionalProperties["TARGET_FUNCTION"])) {
            $arProps['TARGET_FUNCTION'] = $additionalProperties["TARGET_FUNCTION"];
        }
        if (isset($additionalProperties["NEXT_PROGRAM"]) && (int)$additionalProperties["NEXT_PROGRAM"] > 0) {
            $arProps['NEXT_TEMPLATE_DEVELOPMENT'] = $additionalProperties["NEXT_PROGRAM"];
        }
        if (isset($additionalProperties["AGREE_WITH_MANAGER"]) && $additionalProperties["AGREE_WITH_MANAGER"] === "true") {
            $enumAgreeWithManagerId = \CIBlockPropertyEnum::GetList([],
                ["IBLOCK_ID" => $iblockIprId, "CODE" => "AGREE_WITH_MANAGER", "XML_ID" => "Y"])->Fetch()["ID"];
            $arProps['AGREE_WITH_MANAGER'] = $enumAgreeWithManagerId;
        }

        if (empty($managerId)) {
            $managerId = \IPR\Element::getUserManager($userId);
        }
        $arProps['CUR_MANAGER'] = $managerId;

        self::setDefaultPropertyValues($iblockIprId, $arProps);

        if ($newElementName === '') {
            $iprName = Loc::getMessage("IPR_TYPE_COMPETENCE_DEVELOPMENT");
        } else {
            $iprName = $newElementName;
        }

        $obRights = new \CIBlockRights($iblockIprId);
        $rightEditId = $obRights->LetterToTask('W');

        $arFields = [
            "MODIFIED_BY" => $GLOBALS["USER"]->GetID(),
            "IBLOCK_ID" => $iblockIprId,
            "NAME" => $iprName,
            "ACTIVE" => "Y",
            "PROPERTY_VALUES" => $arProps,
        ];

        $arFields["RIGHTS"] = [
            "n0" => ["GROUP_CODE" => "U" . $userId, "DO_CLEAN" => "N", "TASK_ID" => $rightEditId],
            "n1" => ["GROUP_CODE" => "U" . $managerId, "DO_CLEAN" => "N", "TASK_ID" => $rightEditId]
        ];

        $iprId = $el->Add($arFields);

        if ($iprId > 0) {
            \IPR\History::Save($iprId, "ipr", "create", $arProps);
        }

        if (!isset($additionalProperties['COMPETENCE_DEADLINE'])) {
            $datetime = new \DateTime();
            $datetime->add(new \DateInterval("P30D"));
            foreach ($arCompetenceIds as $val) {
                $additionalProperties['COMPETENCE_DEADLINE'][$val] = $datetime->format('d.m.Y');
            }
        }


        $newTaskDataList = self::createTasksFromTemplateTasks([
            'USER_ID' => (int)$userId,
            'BOSS_ID' => (int)$managerId,
            'COMPETENCE_DEADLINE_RELATION_LIST' => $additionalProperties['COMPETENCE_DEADLINE']
        ]);

        if (!$arUser['UF_COMPETENTIES']) {
            $arUser['UF_COMPETENTIES'] = [];
        }
        //Let's collect competency IDs into one array
        foreach ($arCompetenceIds as $val) {
            //We do not write down competencies that the user already has
            //            if (in_array($val, $arUser["UF_COMPETENTIES"]))
            //                continue;

            $arProps = [];
            $arProps["IPR"] = $iprId;
            $arProps["COMPETENCY"] = $val;

            self::CreateCompetency(
                $iprId,
                $val,
                $arProps,
                $userId,
                $additionalProperties["COMPETENCE_DEADLINE"][$val],
                $newTaskDataList
            );
        }

        if (Loader::IncludeModule("bizproc")) {
            $arWorkflowTemplates = \CBPDocument::GetWorkflowTemplatesForDocumentType(
                array("iblock", "CIBlockDocument", "iblock_" . $iblockIprId)
            );
            foreach ($arWorkflowTemplates as $arTemplate) {
                /**
                 * AUTO_EXECUTE = 1 - run on creation
                 * AUTO_EXECUTE = 2 - run on change
                 */
                if ($arTemplate["AUTO_EXECUTE"] == 1) {
                    \CBPDocument::StartWorkflow
                    (
                        $arTemplate["ID"],
                        array("iblock", "CIBlockDocument", $iprId),
                        $arWorkflowParameters,
                        $arErrorsTmp
                    );
                }
                // arErrorsTmp will contain errors if there were any during creation
            }
        }

        return $iprId;
    }

    /**
     * create IPR
     * uses for: IPR, Free choice of competencies, Based on current work postion
     *
     * @param $positionId
     * @param $userId
     * @param $type
     * @param $iprFromCompetence
     * @param $competenceId
     * @param $pisParams
     * @param string $newElementName
     * @return false|mixed
     * @throws \Bitrix\Main\LoaderException
     * @todo refactor method to UserTable
     *
     */
    public static function Create(
        $positionId,
        $userId = false,
        $type = "ipr",
        $iprFromCompetence = false,
        $competenceId = false,
        $pisParams = [],
        string $newElementName = ''
    ) {
        if (!$userId) {
            $userId = $GLOBALS["USER"]->GetID();
        }

        //If the User has exceeded the limit on the number of active programs
        $userActiveIprs = Ipr::getUserPrograms($userId, ["NEW", "SOGL", "WORK"]);
        if (!$pisParams['SKIP_COUNT_PROGRAMS_CHECK'] && count($userActiveIprs) >= Option::get(
                "ithive.ipr",
                "count_of_possible_programs"
            )) {
            return false;
        }

        if ($type != "pis") {
            //Can the User hold this position?
            if (!$iprFromCompetence) {
                $userPosition = \IPR\Position::GetUserPosition($userId);

                if (!in_array(
                        $positionId,
                        $userPosition["PROPERTIES"]["LEVELUP"]["VALUE"]
                    ) && $userPosition["ID"] !== $positionId) {
                    return false;
                }
            }
        }

        $arUser = \CUser::GetList($by, $order, ["ID" => $userId], ["SELECT" => ["UF_*"], "FIELDS" => ["NAME", "LAST_NAME",]]
        )->Fetch();

        $iblockIprId = \CIBlock::GetList([], ["CODE" => "ipr"])->Fetch()["ID"];
        $iblockCompId = \CIBlock::GetList([], ["CODE" => "ipr_comp"])->Fetch()["ID"];

        if (empty($positionId)) {
            $arPosition["NAME"] = "";
        } else {
            $arPosition = \IPR\Position::GetByID($positionId);
        }

        if ($type == "pis") {
            $statusName = "WORK";
            if ($pisParams["AGREE_WITH_MANAGER"] === "true") {
                $statusName = "NEW";
            }
            $statusId = \CIBlockPropertyEnum::GetList([],
                ["IBLOCK_ID" => $iblockIprId, "CODE" => "STATUS", "XML_ID" => $statusName])->Fetch()["ID"];
        } else {
            $statusId = \CIBlockPropertyEnum::GetList([],
                ["IBLOCK_ID" => $iblockIprId, "CODE" => "STATUS", "XML_ID" => "NEW"])->Fetch()["ID"];
        }
        $typeId = \CIBlockPropertyEnum::GetList([], ["IBLOCK_ID" => $iblockIprId, "CODE" => "TYPE", "XML_ID" => $type]
        )->Fetch()["ID"];
        $reqCompId = \CIBlockPropertyEnum::GetList([], ["IBLOCK_ID" => $iblockCompId, "CODE" => "NEC", "XML_ID" => "Y"]
        )->Fetch()["ID"];

        //IPR
        $el = new \CIBlockElement;

        $arProps = [];
        $arProps["SOTRUDNIK"] = $userId;
        $arProps["STATUS"] = $statusId;
        $arProps["TYPE"] = $typeId;
        if (!empty($positionId)) {
            $arProps["TARGET_POSITION"] = $positionId;
        } else {
            $arProps["TARGET_POSITION"] = 0;
        }
        $arProps['CUR_MANAGER'] = \IPR\Element::getUserManager($userId);
        if ($type == "pis") {
            $arProps['TARGET'] = \CIBlockPropertyEnum::GetList([],
                ["IBLOCK_ID" => $iblockIprId, "CODE" => "TARGET", "XML_ID" => "IS"])->Fetch()["ID"];
            $arProps['FINISH_DATE'] = $pisParams["DATE_CLOSE"];
            $arProps['PERIOD_PIS'] = \CIBlockPropertyEnum::GetList([],
                ["IBLOCK_ID" => $iblockIprId, "CODE" => "PERIOD_PIS", "XML_ID" => $pisParams["TERM"]])->Fetch()["ID"];
            $arProps['CUR_MANAGER'] = $pisParams["MANAGER_ID"];
            $arProps['TARGET_FUNCTION'] = $pisParams["TARGET_FUNCTION"];
            $arProps['NEXT_TEMPLATE_DEVELOPMENT'] = $pisParams["NEXT_PROGRAM"];
            $arProps['TARGET_POSITION'] = $pisParams["TARGET_POSITION"];
            if ($pisParams["AGREE_WITH_MANAGER"] === "true") {
                $enumAgreeWithManagerId = \CIBlockPropertyEnum::GetList([],
                    ["IBLOCK_ID" => $iblockIprId, "CODE" => "AGREE_WITH_MANAGER", "XML_ID" => "Y"])->Fetch()["ID"];
                $arProps['AGREE_WITH_MANAGER'] = $enumAgreeWithManagerId;
            }
        }

        self::setDefaultPropertyValues($iblockIprId, $arProps);

        // When we create IPR evolution for position - we can't select plan date finish
        if (!$arProps['FINISH_DATE']) {
            $periodList = self::getPropertyEnumerationList($iblockIprId, 'PERIOD');
            $defaultPeriodMonthCount = 0;
            foreach ($periodList['PERIOD'] as $periodItem) {
                if ($periodItem['DEF'] === 'Y') {
                    $defaultPeriodMonthCount = $periodItem['XML_ID'];
                }
            }
            $addTime = AddToTimeStamp(["MM" => $defaultPeriodMonthCount]);
            $arProps['FINISH_DATE'] = ConvertTimeStamp($addTime, "SHORT", "ru");
        }

        // For IPR evolution for position - set boss agreement true - BP will set status - NEW
        if ($type == "ipr") {
            $enumAgreeWithManagerId = \CIBlockPropertyEnum::GetList([],
                ["IBLOCK_ID" => $iblockIprId, "CODE" => "AGREE_WITH_MANAGER", "XML_ID" => "Y"])->Fetch()["ID"];
            $arProps['AGREE_WITH_MANAGER'] = $enumAgreeWithManagerId;
        }

        $obRights = new \CIBlockRights($iblockIprId);
        $rightEditId = $obRights->LetterToTask('W');

        if ($newElementName === '') {
            $name = Loc::getMessage('EVOLUTION_FOR') . $arPosition["NAME"];
        } else {
            $name = $newElementName;
        }

        $arFields = [
            "MODIFIED_BY" => $GLOBALS["USER"]->GetID(),
            "IBLOCK_ID" => $iblockIprId,
            "NAME" => $name,
            "ACTIVE" => "Y",
            "PREVIEW_TEXT" => $arPosition['NAME'],
            "PROPERTY_VALUES" => $arProps,
        ];

        $arFields["RIGHTS"] = [
            "n0" => ["GROUP_CODE" => "U" . $userId, "DO_CLEAN" => "N", "TASK_ID" => $rightEditId],
            "n1" => [
                "GROUP_CODE" => (!empty($pisParams["MANAGER_ID"])) ? "U" . $pisParams["MANAGER_ID"] : "U" . self::getUserManager(
                        $userId
                    ),
                "DO_CLEAN" => "N",
                "TASK_ID" => $rightEditId
            ]
        ];

        $iprId = $el->Add($arFields);
        if ($iprId > 0) {
            \IPR\History::Save($iprId, "ipr", "create", $arProps);
        }

        $newTaskDataList = self::createTasksFromTemplateTasks([
            'USER_ID' => (int)$userId,
            'BOSS_ID' => (int)$pisParams['MANAGER_ID'],
            'COMPETENCE_DEADLINE_RELATION_LIST' => $pisParams['COMPETENCE_DEADLINE']
        ]);

        //Competencies in IPR
        $arComps = [];

        //Checking whether the IPR is created from a competency
        if ($iprFromCompetence) {
            $arProps = [];
            $arProps["IPR"] = $iprId;
            $arProps["COMPETENCY"] = $competenceId;
            $arProps["NEC"] = $reqCompId;

            self::CreateCompetency($iprId, $competenceId, $arProps, $userId, '', $newTaskDataList);
        } else {
            if ($pisParams["COMPETENTIES"] && $type == "pis") {
                foreach ($pisParams["COMPETENTIES"] as $val) {
                    //We do not write down competencies that the user already has
                    //                    if (in_array($val, $arUser["UF_COMPETENTIES"]))
                    //                        continue;

                    $arProps = [];
                    $arProps["IPR"] = $iprId;
                    $arProps["COMPETENCY"] = $val;
                    $arProps["NEC"] = $reqCompId;

                    self::CreateCompetency(
                        $iprId,
                        $val,
                        $arProps,
                        $userId,
                        $pisParams["COMPETENCE_DEADLINE"][$val],
                        $newTaskDataList
                    );
                }
            } else {
                if (!empty($arPosition["PROPERTIES"]["COMP_REQ"]["VALUE"])) {
                    foreach ($arPosition["PROPERTIES"]["COMP_REQ"]["VALUE"] as $val) {
                        //We do not write down competencies that the user already has
                        //                        if (in_array($val, $arUser["UF_COMPETENTIES"]))
                        //                            continue;

                        $arProps = [];
                        $arProps["IPR"] = $iprId;
                        $arProps["COMPETENCY"] = $val;
                        $arProps["NEC"] = $reqCompId;

                        self::CreateCompetency($iprId, $val, $arProps, $userId, '', $newTaskDataList);
                    }
                }
            }
        }


        if (Loader::IncludeModule("bizproc")) {
            $arWorkflowTemplates = \CBPDocument::GetWorkflowTemplatesForDocumentType(
                array("iblock", "CIBlockDocument", "iblock_" . $iblockIprId)
            );
            foreach ($arWorkflowTemplates as $arTemplate) {
                /**
                 * AUTO_EXECUTE = 1 - run on creation
                 * AUTO_EXECUTE = 2 - run on change
                 */
                if ($arTemplate["AUTO_EXECUTE"] == 1) {
                    \CBPDocument::StartWorkflow
                    (
                        $arTemplate["ID"],
                        array("iblock", "CIBlockDocument", $iprId),
                        $arWorkflowParameters,
                        $arErrorsTmp
                    );
                }
            }
        }

        return $iprId;
    }

    /**
     * update IPR
     *
     * @param $iprId
     * @param array $arFields
     * @param array $arProps
     *
     * @return void
     */
    public static function Update($iprId, $arFields = [], $arProps = [])
    {
        if (!Loader::includeModule("iblock")) {
            return;
        }

        $iblockIprId = \CIBlock::GetList([], ["CODE" => "ipr"])->Fetch()["ID"];

        $el = new \CIBlockElement;

        $arFields["MODIFIED_BY"] = $GLOBALS["USER"]->GetID();
        $el->Update($iprId, $arFields);

        //Properties-lists
        self::GetPropListId($iblockIprId, $arProps, "RESRV");
        //self::GetPropListId($iblockIprId, $arProps, "PERIOD");
        self::GetPropListId($iblockIprId, $arProps, "TARGET");
        self::GetPropListId($iblockIprId, $arProps, "STATUS");

        if ($iprId > 0) {
            \IPR\History::Save($iprId, "ipr", "update", $arProps);
        }

        foreach ($arProps as $key => $val) {
            \CIBlockElement::SetPropertyValues($iprId, $iblockIprId, $val, $key);
        }

        if (Loader::IncludeModule("bizproc")) {
            $arWorkflowTemplates = \CBPDocument::GetWorkflowTemplatesForDocumentType(
                array("iblock", "CIBlockDocument", "iblock_" . $iblockIprId)
            );
            foreach ($arWorkflowTemplates as $arTemplate) {
                /**
                 * AUTO_EXECUTE = 1 - run on creation
                 * AUTO_EXECUTE = 2 - run on change
                 */
                if ($arTemplate["AUTO_EXECUTE"] == 2) {
                    \CBPDocument::StartWorkflow
                    (
                        $arTemplate["ID"],
                        array("iblock", "CIBlockDocument", $iprId),
                        $arWorkflowParameters,
                        $arErrorsTmp
                    );
                }
                // arErrorsTmp will contain errors if there were any during creation
            }
        }
    }

    /**
     * update competency in IPR
     *
     * @param $compId
     * @param array $arFields
     * @param array $arProps
     *
     * @return bool|void
     */
    public static function UpdateCompetency($compId, $arFields = [], $arProps = [])
    {
        if (!Loader::includeModule("iblock")) {
            return;
        }

        $iblockCompId = \CIBlock::GetList([], ["CODE" => "ipr_comp"])->Fetch()["ID"];

        $el = new \CIBlockElement;

    $arFields["MODIFIED_BY"] = $GLOBALS["USER"]->GetID();
    $el->Update($compId, $arFields);
    foreach ($arProps as $key => &$val) {
        if ($key === 'COMP_TARGET') {
            \CIBlockElement::SetPropertyValueCode($compId, $key, $val);
            $val = $val['VALUE']['TEXT'];
        } else {
            \CIBlockElement::SetPropertyValues($compId, $iblockCompId, $val, $key);
        }
    }
    if ($compId > 0) {
        \IPR\History::Save($compId, "ipr_comp", "update", $arProps);
    }

        return true;
    }

    /**
     * update action in IPR
     *
     * @param $actId
     * @param array $arFields
     * @param array $arProps
     * @param int $compId
     *
     * @return bool
     */
    public static function UpdateAction($actId, $arFields = [], $arProps = [], $compId = 0)
    {
        $iblockActionId = \CIBlock::GetList([], ["CODE" => "ipr_actions"])->Fetch()["ID"];

        $el = new \CIBlockElement;

        $arFields["MODIFIED_BY"] = $GLOBALS["USER"]->GetID();
        if ($compId > 0) {
            $arProps["USER"] = self::GetIPROwnerByCompId($compId);
        }
        $el->Update($actId, $arFields);

        if ($actId > 0) {
            \IPR\History::Save($actId, "ipr_actions", "update", $arProps);
        }

        foreach ($arProps as $key => $val) {
            \CIBlockElement::SetPropertyValues($actId, $iblockActionId, $val, $key);
        }

        return true;
    }

    /**
     * create competency in IPR
     *
     * @param $iprId
     * @param $compId
     * @param array $arProps
     * @param bool $userId
     * @param string $dateTo
     * @param array $newTasksDataByTemplate - new tasks data created by task templates
     *
     * @return mixed
     * @throws LoaderException
     *
     * @todo refactor method to UserTable
     *
     */
    public static function CreateCompetency(
        $iprId,
        $compId,
        array $arProps = [],
        bool $userId = false,
        string $dateTo = "",
        array $newTasksDataByTemplate = []
    ) {
        if (!Loader::includeModule("iblock")) {
            return;
        }

        if (!$userId) {
            $userId = $GLOBALS["USER"]->GetID();
        }

        $arUser = \CUser::GetList($by, $order, ["ID" => $userId], ["SELECT" => ["UF_*"], "FIELDS" => ["NAME", "LAST_NAME",]]
        )->Fetch();

        $userName = $arUser["LAST_NAME"] . " " . $arUser['NAME'];
        if (empty($userName)) {
            $userName = $GLOBALS["USER"]->GetLogin();
        }

        $arComp = \IPR\Competency::GetByID($compId);

        $userName = $GLOBALS["USER"]->GetFullName() ? $GLOBALS["USER"]->GetFullName() : $GLOBALS["USER"]->GetLogin();

        $iblockCompId = \CIBlock::GetList([], ["CODE" => "ipr_comp"])->Fetch()["ID"];
        $iblockActionId = \CIBlock::GetList([], ["CODE" => "ipr_actions"])->Fetch()["ID"];

        $reqActId = \CIBlockPropertyEnum::GetList([], ["IBLOCK_ID" => $iblockActionId, "CODE" => "NEC", "XML_ID" => "Y"]
        )->Fetch()["ID"];

        $arActTypes = [];
        $dbTypes = \CIBlockPropertyEnum::GetList([], ["IBLOCK_ID" => $iblockActionId, "CODE" => "TYPE"]);
        while ($arType = $dbTypes->Fetch()) {
            $arActTypes[$arType["XML_ID"]] = $arType["ID"];
        }

        $el = new \CIBlockElement;

        $arProps["IPR"] = $iprId;
        $arProps["COMPETENCY"] = $compId;

        self::setDefaultPropertyValues($iblockCompId, $arProps);
        $arProps["COMP_TARGET"] = HTMLToTxt($arComp["PREVIEW_TEXT"], "", array("'<img[^>]*?>'si", "'<a[^>]*?>'si"));

        $arFields = [
            "MODIFIED_BY" => $GLOBALS["USER"]->GetID(),
            "IBLOCK_ID" => $iblockCompId,
            "NAME" => "{$userName} - {$arComp["NAME"]}",
            "ACTIVE" => "Y",
            "PROPERTY_VALUES" => $arProps,
        ];

        $iprCompId = $el->Add($arFields);
        if ($iprCompId > 0) {
            \IPR\History::Save($iprCompId, "ipr_comp", "create", $arProps);
        }

        //Actions in IPR
        $arActions = [];

        //Books
        $arActions["library"] = \IPR\Competency::GetReqBookList($compId);

        //Courses
        $arActions["course"] = \IPR\Competency::GetReqCourseList($compId);

        //Events
        $arActions["events"] = \IPR\Competency::GetReqEventList($compId);

        //Workplace development
        $arActions["rmactions"] = \IPR\Competency::GetReqSelfEdList($compId);

        foreach ($arActions as $key => $arGroup) {
            foreach ($arGroup as $arAction) {
                $el = new \CIBlockElement;

                $arProps = [];
                $arProps["COMP"] = $iprCompId;
                $arProps["ACT_ID"] = $arAction["ID"];
                $arProps["TYPE"] = $arActTypes[$key];
                $arProps["NEC"] = $reqActId;
                $arProps["USER"] = $userId;
                if (!empty($dateTo)) {
                    $arProps["DATE_TO"] = $dateTo;
                }


                $arActionInfo = \CIBlockElement::GetByID($arAction["ID"])->Fetch();

                self::setDefaultPropertyValues($iblockActionId, $arProps);

            $arFields = [
                "MODIFIED_BY" => $GLOBALS["USER"]->GetID(),
                "IBLOCK_ID" => $iblockActionId,
                "NAME" => "{$userName} - {$arAction["NAME"]}",
                "ACTIVE" => "Y",
                "PREVIEW_TEXT" => $arActionInfo["PREVIEW_TEXT"],
                "PREVIEW_TEXT_TYPE" => "text",
                "PROPERTY_VALUES" => $arProps,
            ];

                $iprActId = $el->Add($arFields);
                if ($iprActId > 0) {
                    \IPR\History::Save($iprActId, "ipr_actions", "create", $arProps);
                }
            }
        }

        if ($newTasksDataByTemplate) {
            Loader::IncludeModule('tasks');
            $endDate = self::getEndWorkTime();
            foreach ($newTasksDataByTemplate as $competenceId => $taskList) {
                foreach ($taskList as $taskId => $taskData) {
                    if ((int)$compId === (int)$competenceId) {
                        $el = new \CIBlockElement;
                        $arProps = [];
                        $arProps["COMP"] = $iprCompId;
                        $arProps["ACT_ID"] = $taskId;
                        $arProps["TYPE"] = $arActTypes['task'];
                        $arProps["NEC"] = $reqActId;
                        $arProps["USER"] = $userId;
                        if (!empty($dateTo)) {
                            $arProps["DATE_TO"] = $dateTo . ' ' . $endDate;
                        }
                        self::setDefaultPropertyValues($iblockActionId, $arProps);
                        $arFields = [
                            "MODIFIED_BY" => $GLOBALS["USER"]->GetID(),
                            "IBLOCK_ID" => $iblockActionId,
                            "NAME" => "{$userName} - {$taskData["TITLE"]}",
                            "ACTIVE" => "Y",
                            "PREVIEW_TEXT_TYPE" => "html",
                            "PROPERTY_VALUES" => $arProps,
                        ];

                        $iprActId = $el->Add($arFields);
                        if ($iprActId > 0) {
                            \IPR\History::Save($iprActId, "ipr_actions", "create", $arProps);
                        }
                    }
                }
            }
        }

        return $iprCompId;
    }

    /**
     * create action in IPR
     *
     * @param $compId
     * @param array $arEventFields
     * @param array $arProps
     * @param bool $checkDuplicate
     * @return void|mixed
     * @throws LoaderException
     */
    public static function CreateAction(
        $compId,
        array $arEventFields = [],
        array $arProps = [],
        bool $checkDuplicate = true
    ) {
        if (!Loader::includeModule("iblock")) {
            return;
        }

        $iblockActionId = \CIBlock::GetList([], ["CODE" => "ipr_actions"])->Fetch()["ID"];

        unset($arProps["NEC"]);
        $type = $arProps["TYPE"];
        self::GetPropListId($iblockActionId, $arProps, "TYPE");
        $arProps["COMP"] = $compId;

        //$userName = $GLOBALS["USER"]->GetFullName() ? $GLOBALS["USER"]->GetFullName() : $GLOBALS["USER"]->GetLogin();

        //If the IPR is not a draft, then check the required fields
        $iprStatus = self::GetIPRStatusByCompId($compId);
        if ($iprStatus != "NEW") {
            $arReqs = [];

            $dbProperties = \CIBlockProperty::GetList([], ["IBLOCK_ID" => $iblockActionId]);
            while ($arProp = $dbProperties->Fetch()) {
                if ($arProp["IS_REQUIRED"] == "Y") {
                    if (!$arProps[$arProp["CODE"]]) {
                        $arReqs[] = $arProp["CODE"];
                    }
                }
            }
            //if (count($arReqs) > 0)
            //    return $arReqs;
        }

        if ($iprStatus == "WORK") {
            $arProps["ADDED_AFTER_START"] = "Y";
            self::GetPropListId($iblockActionId, $arProps, "ADDED_AFTER_START");
        }

        $arProps["NEC"] = false;
        $arProps["USER"] = self::GetIPROwnerByCompId($compId);

        $actName = "{$type} ({$arProps["ACT_ID"]})";

        if ($type === 'others') {
            $arComp = \IPR\Competency::GetByID($compId);
            $actName = $arComp["NAME"];
        }

        $checkEl = \Bitrix\Iblock\Elements\ElementIthiveIprActionsTable::GetList([
            'filter' => [
                'TYPE.VALUE' => $arProps['TYPE'],
                'ACT_ID.VALUE' => $arProps['ACT_ID'],
                'COMP.VALUE' => $arProps['COMP'],
            ],
            'select' => ['ID']
        ]);

        if ($checkDuplicate === true && $check = $checkEl->fetch()) {
            return;
        }

        $el = new \CIBlockElement;

        $arFields = [
            "MODIFIED_BY" => $GLOBALS["USER"]->GetID(),
            "IBLOCK_ID" => $iblockActionId,
            "NAME" => "{$actName}",
            "ACTIVE" => "Y",
            "PROPERTY_VALUES" => $arProps
        ];

        if (!empty($arEventFields) && is_array($arEventFields)) {
            $arFields = array_merge($arFields, $arEventFields);
        }

        self::setDefaultPropertyValues($iblockActionId, $arProps);

        $actId = $el->Add($arFields);
        if ($actId > 0) {
            \IPR\History::Save($actId, "ipr_actions", "create", $arProps);
        }

        return $actId;
    }

    /**
     * delete action in IPR
     *
     * @param $actId
     * @param bool $actDel
     *
     * @return bool
     */
    public static function DeleteAction($actId, $actDel = false)
    {
        if (!Loader::includeModule("iblock")) {
            return false;
        }

        $dbIprAction = \CIBlockElement::GetList(['SORT'=>'ASC', 'NAME'=>'ASC'], ["IBLOCK_ID" => Option::get('ithive.ipr', 'ipr_iblock_actions_in_ipr'), "ID" => $actId])->GetNextElement();
        if (!empty($dbIprAction)) {
            $arIprAction = $dbIprAction->GetFields();
            $arIprAction["PROPERTIES"] = $dbIprAction->GetProperties();

            //If required, then do not delete
            if (!$actDel) {
                if ($arIprAction["PROPERTIES"]["NEC"]["VALUE"]) {
                    return false;
                }
            }

            if ($actId > 0) {
                \IPR\History::Save($actId, "ipr_actions", "delete");
            }
            \CIBlockElement::Delete($arIprAction["ID"]);
        }
        return true;
    }

    /**
     * delete competency in IPR
     *
     * @param $compId
     * @param bool $compDel
     *
     * @return bool
     */
    public static function DeleteCompetency($compId, $compDel = false)
    {
        if (!Loader::includeModule("iblock")) {
            return false;
        }

        $dbIprComp = \CIBlockElement::GetList(['SORT'=>'ASC', 'NAME'=>'ASC'], ["IBLOCK_ID" => Option::get('ithive.ipr', 'ipr_iblock_competenties_in_ipr'), "ID" => $compId])->GetNextElement();
        $arIprComp = $dbIprComp->GetFields();
        $arIprComp["PROPERTIES"] = $dbIprComp->GetProperties();

        //If required, then do not delete
        if (!$compDel) {
            if ($arIprComp["PROPERTIES"]["NEC"]["VALUE"]) {
                return false;
            }
        }

        $dbActions = \CIBlockElement::GetList([], ["IBLOCK_ID" => Option::get('ithive.ipr', 'ipr_iblock_actions_in_ipr'), "PROPERTY_COMP" => $compId]);
        while ($arAction = $dbActions->Fetch()) {
            self::DeleteAction($arAction["ID"], true);
        }

        if ($compId > 0) {
            \IPR\History::Save($compId, "ipr_comp", "delete");
        }
        \CIBlockElement::Delete($arIprComp["ID"]);

        return true;
    }

    /**
     * delete IPR
     *
     * @param $iprId
     *
     * @return bool
     */
    public static function Delete($iprId)
    {
        if (!Loader::includeModule("iblock")) {
            return false;
        }

        $arIpr = self::GetByID($iprId);

        foreach ($arIpr["COMPETENTIES"] as $arComp) {
            self::DeleteCompetency($arComp["ID"], true);
        }

        if ($iprId > 0) {
            \IPR\History::Save($iprId, "ipr", "delete");
        }

        \CIBlockElement::Delete($arIpr["ID"]);

        return true;
    }

    /**
     * get status of IPR by competency ID
     *
     * @param $compId
     *
     * @return false|string
     */
    public static function GetIPRStatusByCompId($compId)
    {
        $result = false;

        if (!Loader::includeModule('iblock')) {
            return $result;
        }

        $res = \CIBlockElement::GetList(
            [],
            [
                'IBLOCK_ID' => Option::get('ithive.ipr', 'ipr_iblock_competenties_in_ipr'),
                'ID' => $compId
            ],
            false,
            false,
            ['PROPERTY_IPR']
        );

        if ($arIprComp = $res->fetch()) {
            $res2 = \CIBlockElement::GetProperty(
                Option::get('ithive.ipr', 'ipr_iblock_ipr'),
                $arIprComp['PROPERTY_IPR_VALUE'],
                [],
                ['CODE' => 'STATUS']
            );
            if ($arRes = $res2->fetch()) {
                $result = $arRes['VALUE_XML_ID'];
            }
        }

        return $result;
    }

    /**
     * get user ID of IPR by competency ID
     *
     * @param $compId
     *
     * @return false|string
     */
    public static function GetIPROwnerByCompId($compId)
    {
        $result = false;

        if (!Loader::includeModule('iblock')) {
            return $result;
        }

        $res = \CIBlockElement::GetList(
            [],
            [
                'IBLOCK_ID' => Option::get('ithive.ipr', 'ipr_iblock_competenties_in_ipr'),
                'ID' => $compId
            ],
            false,
            false,
            ['PROPERTY_IPR']
        );

        if ($arIprComp = $res->fetch()) {
            $res2 = \CIBlockElement::GetList(
                [],
                [
                    'IBLOCK_ID' => Option::get('ithive.ipr', 'ipr_iblock_ipr'),
                    'ID' => $arIprComp['PROPERTY_IPR_VALUE']
                ],
                false,
                false,
                ['PROPERTY_SOTRUDNIK']
            );
            if ($arRes = $res2->fetch()) {
                $result = $arRes['PROPERTY_SOTRUDNIK_VALUE'];
            }
        }

        return $result;
    }

    /**
     * get data of IPR by competency ID
     *
     * @param $compId
     *
     * @return array|void
     */
    public static function GetIPRByCompId($compId)
    {
        if (!Loader::includeModule("iblock")) {
            return;
        }

        $arIprComp = \CIBlockElement::GetList(['SORT'=>'ASC', 'NAME'=>'ASC'],
            ["IBLOCK_ID" => Option::get('ithive.ipr', 'ipr_iblock_competenties_in_ipr'), "ID" => $compId],
            false,
            false,
            ["PROPERTY_IPR"])->Fetch();
        $arIpr = self::GetByID($arIprComp["PROPERTY_IPR_VALUE"]);

        return $arIpr;
    }

    /**
     * check required fields of IPR and actions
     *
     * @param $iprId
     *
     * @return array
     *
     * format:
     * [
     * 'ELEMENT' =>
     * [
     * 'TARGET_POSITION'
     * ],
     * 16390 =>
     * [
     * 'ACTIONS' => []
     * ]
     * ]
     */
    public static function CheckIPRFields($iprId)
    {
        $arIpr = self::GetByID($iprId);

        $arReqs = [];

        //Required fields in the IPR
        foreach ($arIpr["PROPERTIES"] as $key => $arProp) {
            if ($arProp["IS_REQUIRED"] == "Y") {
                if (!$arProp["VALUE"]) {
                    $arReqs["ELEMENT"][] = $key;
                }
            }
        }

        //Required fields in actions
        foreach ($arIpr["COMPETENTIES"] as $arComp) {
            foreach ($arComp["ACTIONS"] as $arGroup) {
                if (is_array($arGroup)) {
                    foreach ($arGroup as $arAction) {
                        if (is_array($arAction["PROPERTIES"])) {
                            foreach ($arAction["PROPERTIES"] as $key => $arProp) {
                                if ($arProp["IS_REQUIRED"] == "Y") {
                                    if (!$arProp["VALUE"]) {
                                        $arReqs[$arComp["ID"]]["ACTIONS"][$arAction["ID"]]["FIELDS"][] = $key;
                                        $arReqs[$arComp["ID"]]["ACTIONS"][$arAction["ID"]]["INFO"]["COMP"] = $arComp;
                                        $arReqs[$arComp["ID"]]["ACTIONS"][$arAction["ID"]]["INFO"]["ACTION"] = $arAction;
                                    }
                                }
                            }
                        }
                    }
                }
            }
        }

        return $arReqs;
    }

    /**
     * set default values of properties
     *
     * @param $iblockId
     * @param $arProps
     *
     * @return void
     */
    public static function setDefaultPropertyValues($iblockId, &$arProps)
    {
        if (!Loader::includeModule("iblock")) {
            return;
        }

        $arDefaultProps = [];

        $dbProps = \CIBlockProperty::GetList([], ["ACTIVE" => "Y", "IBLOCK_ID" => $iblockId]);
        while ($arProp = $dbProps->GetNext()) {
            //If it's a list, get the options
            if ($arProp["PROPERTY_TYPE"] == "L") {
                $arVar = \CIBlockPropertyEnum::GetList([], ["CODE" => $arProp["CODE"], "DEF" => "Y"])->GetNext();
                $arProp["DEFAULT_VALUE"] = $arVar["ID"];
            }

            if ($arProp["DEFAULT_VALUE"]) {
                $arDefaultProps[$arProp["CODE"]] = $arProp["DEFAULT_VALUE"];
            }
        }

        foreach ($arDefaultProps as $key => $val) {
            if (!isset($arProps[$key])) {
                $arProps[$key] = $val;
            }
        }
    }

    /**
     * check special rights to view
     *
     * @return bool
     * @todo check method in module
     *
     */
    public static function CanView()
    {
        return true;
    }

    /**
     * show IPR in frame
     *
     * @param $component
     * @param bool $bShowError
     * @param string $errText
     *
     * @return void
     */
    public static function ShowIPRInFrame(&$component, $bShowError = false, $errText = "")
    {
    global $APPLICATION;

    $APPLICATION->RestartBuffer();
    ?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
            "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
    <html xmlns="http://www.w3.org/1999/xhtml" xml:lang="<?= LANGUAGE_ID ?>" lang="<?= LANGUAGE_ID ?>">
    <head><?php
        $APPLICATION->ShowHead();
        $APPLICATION->AddHeadString(
            "
                                                    <style>
                                                    body {text-align: left !important; color: #000 !important;}
                                                    div.bx-core-dialog-overlay {opacity: 0 !important; -moz-opacity: 0 !important; -khtml-opacity: 0 !important; filter:progid:DXImageTransform.Microsoft.Alpha(opacity=0) !important;}
                                                    div#tasks-content-outer {padding: 15px;}
                                                    .task-comment-content{ font-family:Verdana, sans-serif; padding-top:6px; word-wrap: break-word; width: 620px; overflow: hidden;}
                                                    .task-detail-description { font-size:13px; color:#222; padding: 0 0 5px; word-wrap: break-word; width: 585px; overflow: hidden;}
                                                    </style>
                                                ",
            false,
            true
        );
        ?></head>
    <body class="<?
    $APPLICATION->ShowProperty("BodyClass"); ?>">
    <div id="tasks-content-outer">
        <table cellpadding="0" cellspading="0" width="100%">
            <tr>
                <td valign="top"><?php
                    if ($bShowError) {
                        ?>
                        <div id="task-reminder-link"><?php
                        ShowError($errText);
                        ?></div><?php
                    } else {
                        $component->IncludeComponentTemplate();
                    }
                    ?></td>
                <?php
                if (strlen($APPLICATION->GetViewContent("sidebar_tools_1"))): ?>
                    <td width="10"></td>
                    <td valign="top" width="230"><?php
                        $APPLICATION->ShowViewContent("sidebar_tools_1") ?></td>
                <?php
                endif ?>
            </tr>
        </table>
    </div>
    </body>
    </html><?
    require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/epilog_after.php");
    die();
    }

    /**
     * get property ID of list type
     *
     * @param $iblockId
     * @param $arProps
     * @param $code
     *
     * @return void
     */
    private static function GetPropListId($iblockId, &$arProps, $code)
    {
        if (!Loader::includeModule("iblock")) {
            return;
        }

        if (isset($arProps[$code]) && !$arProps[$code]) {
            $arProps[$code] = false;
        } else {
            if (isset($arProps[$code]) && !empty($arProps[$code])) {
                if (!$arProps[$code] = \CIBlockPropertyEnum::GetList([],
                    ["IBLOCK_ID" => $iblockId, "CODE" => $code, "XML_ID" => $arProps[$code]])->Fetch()["ID"]) {
                    unset($arProps[$code]);
                }
            }
        }
    }

    /**
     * reminder agent
     *
     * @return string|void
     * @todo refactor method to use notify constants
     *
     */
    public static function AgentReminder()
    {
        if (!Loader::includeModule("iblock") || !Loader::includeModule("im")) {
            return;
        }

        $dbIPRs = \CIBlockElement::GetList([], ["IBLOCK_ID" => Option::get('ithive.ipr', 'ipr_iblock_ipr')]);
        while ($res = $dbIPRs->GetNextElement()) {
            $arIPR = $res->GetFields();
            $arIPR["PROPERTIES"] = $res->GetProperties();

            //Only for IPRs "In progress"
            if ($arIPR["PROPERTIES"]["STATUS"]["VALUE_XML_ID"] != "WORK") {
                continue;
            }

            $now = time();

            //Planned end date in UT
            $ut = strtotime($arIPR["PROPERTIES"]["FINISH_DATE"]["VALUE"]);
            $dt = date("d.m.Y", $ut);
            $ut = strtotime($dt);

            //Number from end date
            $fDay = date("d", $ut);

            //Current date in UT
            $nd = date("d.m.Y", $now);
            $nt = strtotime($nd);

            //Current number
            $nDay = date("d", $now);

            //Number of days in the current month
            $cnDays = date("t", $now);

            //If the planned number is greater than the days in the current month (and today is the last day of the month), then call
            if ($cnDays == $nDay && $cnDays < $fDay) {
                $fDay = $nDay;
            }

            //Monthly notifications
            if ($ut > $nt && $fDay == $nDay) {
                $im = \COption::GetOptionString("ithive.ipr", "ipr_im") .
                    PHP_EOL .
                    "<a href=\"/company/personal/user/{$arIPR["PROPERTIES"]["SOTRUDNIK"]["VALUE"]}/ipr/show/{$arIPR["ID"]}/\">" . Loc::getMessage(
                        "ELEMENT_IPR_OPEN"
                    ) . "</a>";

                $im_push = \COption::GetOptionString("ithive.ipr", "ipr_im_push");

                $arMessageFields = [
                    "FROM_USER_ID" => 0,
                    "TO_USER_ID" => $arIPR["PROPERTIES"]["SOTRUDNIK"]["VALUE"],
                    "NOTIFY_TYPE" => 4,
                    "NOTIFY_MESSAGE" => $im,
                    "NOTIFY_MESSAGE_OUT" => $im_push,
                    "NOTIFY_MODULE" => "ithive.ipr",
                    "NOTIFY_EVENT" => "ipr"
                ];

                \CIMNotify::Add($arMessageFields);
            } //Final notice
            elseif ($ut == $nt) {
                $im_final = \COption::GetOptionString("ithive.ipr", "ipr_im_final") .
                    PHP_EOL .
                    "<a href=\"/company/personal/user/{$arIPR["PROPERTIES"]["SOTRUDNIK"]["VALUE"]}/ipr/{$arIPR["ID"]}/\">" . Loc::getMessage(
                        "ELEMENT_IPR_OPEN"
                    ) . "</a>";

                $im_final_push = \COption::GetOptionString("ithive.ipr", "ipr_im_final_push");

                $arMessageFields = [
                    "FROM_USER_ID" => 0,
                    "TO_USER_ID" => $arIPR["PROPERTIES"]["SOTRUDNIK"]["VALUE"],
                    "NOTIFY_TYPE" => 4,
                    "NOTIFY_MESSAGE" => $im_final,
                    "NOTIFY_MESSAGE_OUT" => $im_final_push,
                    "NOTIFY_MODULE" => "ithive.ipr",
                    "NOTIFY_EVENT" => "ipr"
                ];

                \CIMNotify::Add($arMessageFields);
            }
        }

        return "\IPR\Element::AgentReminder();";
    }

    /**
     * activity agent
     *
     * @return string|void
     */
    public static function AgentActivity()
    {
        if (!Loader::includeModule("iblock")) {
            return;
        }

        $iblockIprId = \CIBlock::GetList([], ["CODE" => "ipr"])->Fetch()["ID"];
        if (empty($iblockIprId)) {
            return;
        }

        $res = ElementTable::getlist([
            'select' => ['ID'],
            'filter' => [
                'IBLOCK_ID' => $iblockIprId
            ]
        ]);
        while ($result = $res->fetch()) {
            static::Update($result['ID'], ['SORT' => 500]);
        }

        $statusId = \CIBlockPropertyEnum::GetList([], ["IBLOCK_ID" => $iblockIprId, "CODE" => "STATUS", "XML_ID" => "WORK"]
        )->Fetch()["ID"];

        $dbIPRs = \CIBlockElement::GetList([], ["IBLOCK_ID" => $iblockIprId, "PROPERTY_STATUS" => $statusId]);
        while ($res = $dbIPRs->GetNextElement()) {
            $arIPR = $res->GetFields();
            $arIPR["PROPERTIES"] = $res->GetProperties();

            $arClosed = \IPR\Action::getUserLastMonthClosed($arIPR['PROPERTIES']['SOTRUDNIK']['VALUE']);

            $sort = 500 + count($arClosed);

            $el = new \CIBlockElement();
            $arFields["SORT"] = $sort;
            $el->Update($arIPR['ID'], $arFields);
        }

        return "\IPR\Element::AgentActivity();";
    }

    /**
     * get manager ID of user by user ID and level
     *
     * @param $userId - User ID
     * @param $num - boss level
     * @return bool
     * @throws \Bitrix\Main\LoaderException
     * @todo refactor method to UserTable
     *
     */
    private static function getUserManagerByNum($userId, $num)
    {
        if (Loader::includeModule("intranet")) {
            if ($userId > 0) {
                $dbUser = \CUser::GetList(
                    ($by = "id"),
                    ($order = "asc"),
                    array("ID_EQUAL_EXACT" => $userId),
                    array("SELECT" => array("UF_*"))
                );
                $arUser = $dbUser->GetNext();
                $i = 0;
                while ($i < $num) {
                    $i++;
                    $arManagers = \CIntranetUtils::GetDepartmentManager($arUser["UF_DEPARTMENT"], $arUser["ID"], true);
                    foreach ($arManagers as $key => $value) {
                        $arUser = $value;
                        break;
                    }
                }

                return $arUser["ID"];
            }
        }

        return false;
    }

    /*
     * get manager of user by user ID
     * @param $userId
     * @return bool|int|mixed
     * @throws \Bitrix\Main\LoaderException
     */
    public static function getUserManager($userId)
    {
        $classPath = Option::get(self::$moduleId, "custom_class_path");
        $managerFuncName = Option::get(self::$moduleId, "custom_manager_func");
        if (file_exists($_SERVER["DOCUMENT_ROOT"] . $classPath)) {
            require_once $_SERVER["DOCUMENT_ROOT"] . $classPath;
            if (function_exists($managerFuncName)) {
                $managerId = call_user_func($managerFuncName, $userId);
            } else {
                $managerId = self::getUserManagerByNum($userId, 1);
            }
        } else {
            $managerId = self::getUserManagerByNum($userId, 1);
        }

        if (!$managerId) {
            $managerId = 1;
        }

        return $managerId;
    }

    /**
     * get counter of points by IPR ID
     *
     * @param $iprID
     * @return array
     *
     * format:
     * [
     * 'SOTR' => 0,
     * 'RUK' => 0
     * ]
     */
    public static function getPointsCounter($iprID)
    {
        $arCounter = [
            "SOTR" => 0,
            "RUK" => 0
        ];

        $dbCompIprs = \CIBlockElement::GetList(["SORT"=>"ASC", "NAME"=>"ASC"], ["IBLOCK_ID" => Option::get('ithive.ipr', 'ipr_iblock_competenties_in_ipr'), "PROPERTY_IPR" => $iprID], false, false, ["ID", "IBLOCK_ID"]);
        while ($dbCompIpr = $dbCompIprs->GetNextElement()) {
            $arCompIpr = $dbCompIpr->GetFields();
            $arComps[] = $arCompIpr['ID'];
        }

        if (!empty($arComps)) {
            $dbCompIprs = \CIBlockElement::GetList(["ID", "IBLOCK_ID, PROPERTY_*"],
                ["IBLOCK_ID" => Option::get('ithive.ipr', 'ipr_iblock_evals_in_ipr'), "PROPERTY_COMP_ID" => $arComps]);
            while ($dbCompIpr = $dbCompIprs->GetNextElement()) {
                $arPoint = $dbCompIpr->GetFields();
                $arPoint["PROPERTIES"] = $dbCompIpr->GetProperties();

                $arCounter['SOTR']++;
                if (!empty($arPoint["PROPERTIES"]['RUK_POINT']['VALUE'])) {
                    $arCounter['RUK']++;
                }
            }
        }

        return $arCounter;
    }

    /**
     * empty getlist
     *
     * @param $arFilter
     * @param $arOrder
     * @return void
     * @todo check method in module
     *
     */
    public static function getList($arFilter, $arOrder = ["ID" => "ASC"])
    {
    }

    /**
     * check events in actions
     *
     * @param $arActions
     * @return void
     * @throws \Bitrix\Main\LoaderException
     */
    public static function checkIsEvents(&$arActions)
    {
        Loader::includeModule("calendar");

        if (is_array($arActions)) {
            $arNeedCompId = [];

            foreach ($arActions as $arActIpr) {
                if (!empty($arActIpr["PROPERTIES"]['EVENT_ID']['VALUE'])) {
                    $arNeedCompId[] = $arActIpr["PROPERTIES"]["EVENT_ID"]["VALUE"];
                }
            }

            if (empty($arNeedCompId)) {
                return;
            }
            $resEvents = \CCalendarEvent::GetList(array('arFilter' => ["ID" => $arNeedCompId]));

            $arExistingEvents = [];
            if (!empty($resEvents)) {
                foreach ($resEvents as $event) {
                    $arExistingEvents[] = $event["ID"];
                }
            }

            foreach ($arActions as $idComp => $arActIpr) {
                if (!empty($arActIpr["PROPERTIES"]['EVENT_ID']['VALUE'])) {
                    if (in_array($arActIpr["PROPERTIES"]["EVENT_ID"]["VALUE"], $arExistingEvents)) {
                        $arActions[$idComp]["PROPERTIES"]["EVENT_ID"]["CANCELED"] = "N";
                    } elseif (!empty($arActions[$idComp]["PROPERTIES"]["DATE_TO"]["VALUE"])) {
                        $arActions[$idComp]["PROPERTIES"]["EVENT_ID"]["CANCELED"] = "Y";
                    }
                }
            }
        }
    }

    /**
     * get iblock ID by code
     *
     * @param string $code - iblock code
     * @return int|mixed
     * @throws ArgumentException
     * @throws ObjectPropertyException
     * @throws SystemException
     */
    public static function getIblockIdByCode(string $code)
    {
        $iblockId = 0;
        $res = IblockTable::getList([
            'select' => [
                'ID'
            ],
            'filter' => [
                'CODE' => $code
            ]
        ]);
        while ($row = $res->fetch()) {
            $iblockId = $row['ID'];
        }
        return $iblockId;
    }

    /**
     * get list of enumeration property values by iblock ID and property CODE
     *
     * @param $iblockId - iblock id
     * @param string | array $propertyCode - property code
     * @return array
     *
     * format:
     * [
     * 'STATUS' =>
     * [
     * 'ID' => 13399,
     * 'PROPERTY_ID' => 1647,
     * 'XML_ID' => 'FINISHED'
     * ...
     * ]
     * ]
     *
     * @throws ArgumentException
     * @throws ObjectPropertyException
     * @throws SystemException
     */
    public static function getPropertyEnumerationList($iblockId, $propertyCode): array
    {
        $propertyIdList = [];
        $res = PropertyTable::getList([
            'select' => [
                'ID',
                'CODE'
            ],
            'filter' => [
                'IBLOCK_ID' => $iblockId,
                'CODE' => $propertyCode
            ]
        ]);
        while ($row = $res->fetch()) {
            $propertyIdList[$row['ID']] = $row['CODE'];
        }
        $propertyEnumerationList = [];
        $res = PropertyEnumerationTable::getList([
            'select' => [
                '*'
            ],
            'filter' => [
                'PROPERTY_ID' => array_keys($propertyIdList)
            ],
            'order' => [
                'SORT' => 'ASC'
            ]
        ]);
        while ($row = $res->fetch()) {
            $propertyEnumerationList[$propertyIdList[$row['PROPERTY_ID']]][] = $row;
        }
        return $propertyEnumerationList;
    }

    /**
     * check if point of manager by competency ID and manager TYPES
     *
     * @param $compId
     * @param $arEnumsEvalManagerTypes
     *
     * @return bool
     */
    public static function isManagerAssessment($compId, $arEnumsEvalManagerTypes): bool
    {
        Loader::includeModule("iblock");
        $result = false;

        $competenceManagerEval = \CIBlockElement::GetList(
            [],
            [
                "IBLOCK_ID" => Option::get("ithive.ipr", "ipr_iblock_evals_in_ipr"),
                "PROPERTY_COMP_ID" => $compId,
                "PROPERTY_RUK_POINT" => [$arEnumsEvalManagerTypes["p2"], $arEnumsEvalManagerTypes["p3"]]
            ],
            false,
            false,
            ["IBLOCK_ID", "ID", "PROPERTY_RUK_POINT"]
        )->fetch();

        if (!empty($competenceManagerEval)) {
            $result = true;
        }

        return $result;
    }

    /**
     * Create tasks from task templates for every competence which have them
     *
     * @param array $params - such like that
     * [
     *     'USER_ID' => 2,
     *     'BOSS_ID' => 4,
     *     'COMPETENCE_DEADLINE_RELATION_LIST' => [
     *          '101' => '02.02.2024',
     *          '102' => '02.02.2024',
     *          '103' => '02.02.2024'
     *      ]
     * ]
     * @return array
     * @throws ArgumentException
     * @throws CTaskAssertException
     * @throws Main\LoaderException
     * @throws NotImplementedException
     * @throws ObjectPropertyException
     * @throws SqlQueryException
     * @throws SystemException
     */
    public static function createTasksFromTemplateTasks(array $params): array
    {
        if (!$params['USER_ID'] || !$params['BOSS_ID'] || !$params['COMPETENCE_DEADLINE_RELATION_LIST']) {
            throw new \Error('some parameter not set, see method signature');
        }

        $newTaskIds = [];

        // Get competence and task template relation list
        try {
            $competenceIdRelationListTaskTemplateId = self::getCompetenceIdRelationListTaskTemplateId(
                array_keys($params['COMPETENCE_DEADLINE_RELATION_LIST'])
            );
        } catch (ObjectPropertyException|ArgumentException|SystemException $e) {
            throw new \Error($e->getMessage());
        }

        if (!count($competenceIdRelationListTaskTemplateId)) {
            return [];
        }

        // Get task templates member data relation list
        $templateIdList = [];
        foreach ($competenceIdRelationListTaskTemplateId as $competenceId => $taskTemplateIdList) {
            $templateIdList = array_merge($templateIdList, $taskTemplateIdList);
        }
        $taskTemplateMemberListRelation = self::getMemberListForTaskTemplateList($templateIdList);

        // Get task templates data
        try {
            $taskTemplateDataList = self::getTaskTemplatesList($templateIdList);
        } catch (ObjectPropertyException|ArgumentException|SystemException $e) {
            throw new \Error($e->getMessage());
        }

        // Add tasks by task templates
        Loader::IncludeModule('tasks');
        $endDate = self::getEndWorkTime();
        $competenceTaskIDRelationList = [];
        foreach ($competenceIdRelationListTaskTemplateId as $competenceId => $taskTemplateListId) {
            foreach ($taskTemplateListId as $taskTemplateId) {
                $replicator = new Tasks\Util\Replicator\Task\FromTemplate();
                $replicator->setConfig('DISABLE_SOURCE_ACCESS_CONTROLLER', true);
                $produceResult = $replicator->produce(
                    $taskTemplateId,
                    $taskTemplateDataList[$taskTemplateId]['CREATED_BY'],
                    [
                        'OVERRIDE_DATA' => [
                            'RESPONSIBLE_ID' => $params['USER_ID'],
                            'START_DATE_PLAN' => date('d.m.Y H:i:s'),
                            'END_DATE_PLAN' => $params['COMPETENCE_DEADLINE_RELATION_LIST'][$competenceId] . ' ' . $endDate,
                            'DEADLINE' => $params['COMPETENCE_DEADLINE_RELATION_LIST'][$competenceId] . ' ' . $endDate,
                        ]
                    ]
                );
                // Add boss to task observer if its need
                $needAddObserver = false;
                if ((int)$params['BOSS_ID'] !== (int)$taskTemplateDataList[$taskTemplateId]['CREATED_BY']) {
                    if (array_key_exists('U', $taskTemplateMemberListRelation[$taskTemplateId])) {
                        if (!in_array($params['BOSS_ID'], $taskTemplateMemberListRelation[$taskTemplateId]['U'])) {
                            $needAddObserver = true;
                        }
                    } else {
                        $needAddObserver = true;
                    }
                }
                $taskId = $produceResult->getInstance()->getId();
                $newTaskIds[] = $taskId;
                $competenceTaskIDRelationList[$competenceId][] = $taskId;
                if ($needAddObserver === true) {
                    self::addObserverToTask(
                        $taskId,
                        $taskTemplateDataList[$taskTemplateId]['CREATED_BY'],
                        $params['BOSS_ID']
                    );
                }
            }
        }

        $taskList = [];
        $query = TaskTable::getList([
            'select' => [
                'ID',
                'TITLE',
                'DEADLINE'
            ],
            'filter' => [
                'ID' => $newTaskIds
            ]
        ]);
        while ($item = $query->fetch()) {
            $taskList[$item['ID']] = $item;
        }

        if ($taskList) {
            self::setResultRequiredForTasks(array_keys($taskList));
        }

        $competenceTaskRelationResult = [];
        foreach ($competenceTaskIDRelationList as $competenceId => $taskIdList) {
            foreach ($taskList as $taskId => $taskData) {
                if (in_array($taskId, $taskIdList)) {
                    $competenceTaskRelationResult[$competenceId][$taskId] = $taskData;
                }
            }
        }

        return $competenceTaskRelationResult;
    }

    /**
     * Get relation list (competenceId => taskTemplateIdList)
     *
     * @param array $competenceIdList
     * @return array
     * @throws ArgumentException
     * @throws ObjectPropertyException
     * @throws SystemException
     *
     * format:
     * [
     * '1' => [
     * 1,
     * 2,
     * 3
     * ],
     * '2' => [
     * 4,
     * 5,
     * 6
     * ],
     * ]
     *
     */
    public static function getCompetenceIdRelationListTaskTemplateId(array $competenceIdList): array
    {
        $competenceIdRelationListTaskTemplateID = [];
        $DC = Iblock::wakeUp(Option::get('ithive.ipr', 'ipr_iblock_competenties'))->getEntityDataClass();
        $res = $DC::getList([
            'select' => [
                'ID',
                'TASK_TEMPLATES_' => 'TASK_TEMPLATES'
            ],
            'filter' => [
                '=ID' => $competenceIdList,
                '!=TASK_TEMPLATES_VALUE' => false
            ]
        ]);
        while ($row = $res->fetch()) {
            $competenceIdRelationListTaskTemplateID[$row['ID']][] = (int)$row['TASK_TEMPLATES_VALUE'];
        }
        return $competenceIdRelationListTaskTemplateID;
    }

    /**
     * Get member list relation for task template
     *
     * @param array $taskTemplateList
     * @return array
     * @throws SqlQueryException|LoaderException
     *
     * format:
     * [
     * '1' => [
     * 'R' => [
     * '1',
     * '2'
     * ],
     * 'O' => [
     * '3',
     * '4'
     * ],
     * ],
     * ]
     *
     */
    public static function getMemberListForTaskTemplateList(array $taskTemplateList): array
    {
        $result = [];
        if (Loader::includeModule('tasks')) {
            $query = TemplateMemberTable::getList([
                'select' => [
                    '*'
                ],
                'filter' => [
                    'TEMPLATE_ID' => $taskTemplateList
                ]
            ]);
            while ($item = $query->fetch()) {
                $result[$item['TEMPLATE_ID']][$item['TYPE']][] = $item['USER_ID'];
            }
        }
        return $result;
    }

    /**
     * Get task template data list
     *
     * @param array $taskTemplateList
     * @return array
     * @throws ArgumentException
     * @throws ObjectPropertyException
     * @throws SystemException
     *
     * format:
     * [
     * '1' =>
     * [
     * 'ID' => 1,
     * ...
     * ],
     * '2' =>
     * [
     * 'ID' => 2,
     * ...
     * ],
     * ]
     *
     */
    public static function getTaskTemplatesList(array $taskTemplateList): array
    {
        $result = [];
        $query = TemplateTable::getList([
            'select' => [
                'ID',
                'CREATED_BY'
            ],
            'filter' => [
                'ID' => $taskTemplateList
            ]
        ]);
        while ($item = $query->fetch()) {
            $result[$item['ID']] = $item;
        }
        return $result;
    }

    /**
     * Add observer to task
     *
     * @param $taskId
     * @param $executorUserId - user, which have CREATED_BY permissions for task
     * @param $observerUserId
     * @return void
     * @throws Main\LoaderException
     * @throws CTaskAssertException
     */
    public static function addObserverToTask($taskId, $executorUserId, $observerUserId)
    {
        Loader::includeModule('tasks');
        $taskObject = new \CTaskItem($taskId, $executorUserId);
        $auditorList = $taskObject->getData()['AUDITORS'];
        $auditorList[] = $observerUserId;
        $taskObject->update([
            'AUDITORS' => $auditorList
        ]);
    }

    /**
     * Get task templates id which have parent template
     *
     * @return array
     * @throws ArgumentException
     * @throws Main\LoaderException
     * @throws ObjectPropertyException
     * @throws SystemException
     *
     * format:
     * [
     * 1,
     * 2,
     * 3
     * ]
     *
     */
    public static function getTaskTemplateListIdWithParent(): array
    {
        Loader::includeModule('tasks');
        $taskTemplateListWithParent = [];
        $query = DependencyTable::getList([
            'select' => [
                'TEMPLATE_ID',
                'PARENT_TEMPLATE_ID'
            ]
        ]);
        while ($item = $query->fetch()) {
            if ($item['TEMPLATE_ID'] !== $item['PARENT_TEMPLATE_ID']) {
                $taskTemplateListWithParent[] = (int)$item['TEMPLATE_ID'];
            }
        }
        return $taskTemplateListWithParent;
    }

    /**
     * Get end work time
     *
     * @return array|string|string[]
     * @throws LoaderException
     */
    public static function getEndWorkTime()
    {
        Loader::IncludeModule('tasks');
        $endDate = Option::get('calendar', 'work_time_end', '00.00');
        if (mb_strpos($endDate, '.') === false) {
            return $endDate . ':00:00';
        } else {
            return str_replace('.', ':', $endDate) . ':00';
        }
    }

    /**
     * Set required result for task
     *
     * @param $taskIdList
     * @return void
     * @throws ArgumentException
     * @throws LoaderException
     * @throws ObjectPropertyException
     * @throws SystemException
     */
    public static function setResultRequiredForTasks($taskIdList)
    {
        Loader::includeModule('tasks');
        foreach ($taskIdList as $taskId) {
            Parameter::manageSet(
                $GLOBALS['USER']->GetId(),
                $taskId,
                [
                    [
                        'CODE' => ParameterTable::PARAM_RESULT_REQUIRED,
                        'VALUE' => 'Y'
                    ]
                ]
            );
        }
    }
}
