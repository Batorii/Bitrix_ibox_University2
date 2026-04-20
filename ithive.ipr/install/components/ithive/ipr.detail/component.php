<?php

use \Bitrix\Main\UserTable;
use \Bitrix\Main\Config\Option;
use \Bitrix\Main\Localization\Loc;
use \Bitrix\Iblock\ElementTable;
use IPR\API\IprTemplate\IprTemplate;
use \Bitrix\Main\Loader;
use \IPR\Book;
use IPR\Element;

Loc::loadMessages(__FILE__);

if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();
if (!Loader::includeModule("ithive.ipr")) return;

if (!CModule::IncludeModule('bizproc')) return;
if (!CModule::IncludeModule('lists')) return;

global $USER;
$curUserId = $USER->GetID();

if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["action_button_".$arParams['ELEMENT_ID']])) {
    $arFilter = array(
        "IBLOCK_ID" => $arParams["IBLOCK_ID"],
        "ID" => $arParams['ELEMENT_ID'],
    );

    $rsElements = CIBlockElement::GetList(array(), $arFilter, false, false, array("ID","CREATED_BY"));
    while($arElement = $rsElements->Fetch()) {
        if($arElement["CREATED_BY"] == $curUserId)
        {
            $arCurrentUserGroups[] = "author";
        }

        $documentType = array ("iblock", "CIBlockDocument", "iblock_".$arIBlock["ID"]);

        $arDocumentStates = CBPDocument::GetDocumentStates(
            $documentType,
            ($arElement['ID'] > 0) ? BizProcDocument::getDocumentComplexId(
                $arIBlock["ID"], $arElement['ID']) : null,
            "Y"
        );

        $bpId = trim($_POST["bizprocId"][0]);
        $bpTemplateId = intval($_POST["bizprocTemplate"][0]);
        $bpEvent = trim($_POST["actionName"][0]);

        if(strlen($bpEvent) > 0)
        {

            $arErrorTmp = array();
            CBPDocument::SendExternalEvent(
                $bpId,
                $bpEvent,
                array("Groups" => $arCurrentUserGroups, "User" => $GLOBALS["USER"]->GetID()),
                $arErrorTmp
            );

            if (is_array($arErrorsTmp)) {
                foreach ($arErrorsTmp as $e) {
                    $strWarning .= $e["message"] . "<br />";
                }
            }
        }
    }
}

class ComponentHelper
{
    public static function renderObservers($arResult)
    {
        if (!empty($arResult['PROPERTIES']['OBSERVERS']['VALUE'])) {
            $query = UserTable ::query()
                -> setSelect([
                    'ID',
                    'NAME',
                    'LAST_NAME'
                ])
                -> whereIn('ID', $arResult['PROPERTIES']['OBSERVERS']['VALUE']);
            $observers = $query -> fetchAll();
            foreach ($observers as &$observer) {
                $observer['NAME'] = mb_convert_encoding($observer['NAME'], 'UTF-8');
                $observer['LAST_NAME'] = mb_convert_encoding($observer['LAST_NAME'], 'UTF-8');
            }
            $encode = json_encode($observers);
            $arResult['OBSERVERS_LIST_JS'] = $encode;
            foreach ($arResult['PROPERTIES']['OBSERVERS']['VALUE'] as $observer) {
                $observersJs[] = ['user', $observer];
            }
            $arResult['SELECTED_OBSERVERS_JS'] = json_encode($observersJs);
            return $arResult;
        }
        $arResult['OBSERVERS_LIST_JS'] = null;
        $arResult['SELECTED_OBSERVERS_JS'] = null;
        return $arResult;
    }

    public static function userCanDelete($arResult, $USER): bool
    {
        if (($arResult['CAN_DELETE'] && $arResult['STATUS'] == 'NEW') ||
            ($arResult['CAN_EDIT'] && $arResult['PROPERTIES']['STATUS']['VALUE_XML_ID'] !== 'FINISHED') ||
            ($USER -> IsAdmin() && $arResult["PROPERTIES"]["STATUS"]["VALUE_XML_ID"] === "FINISHED")) {
            return true;
        }
        return false;
    }

    public static function userCanEdit($arResult, $USER): bool
    {
        $arCurrentUserGroups = $USER -> GetUserGroupArray();
        if (($arResult['CAN_DELETE'] && $arResult['STATUS'] == "NEW") ||
            ($arResult['CAN_DELETE'] && $arResult['STATUS'] == "SOGL") ||
            ($USER -> IsAdmin()) ||
            ($arResult['STATUS'] == "WORK" && Option ::get(
                    "ithive.ipr",
                    "can_hr_send_ipr_to_manager"
                ) === "Y") && in_array(
                Option ::get("ithive.ipr", "ipr_group"),
                $arCurrentUserGroups
            )) {
            return true;
        }
        return false;
    }
}

$arResult = Element::GetByID($arParams['ELEMENT_ID']);
$arResult = ComponentHelper::renderObservers($arResult);


if (!isset($arResult['ID'])) {
    LocalRedirect('/university/dashboard/');
    exit;
}

if (empty($arResult)){
    echo "<p style='color: red;'>" . Loc::getMessage("IPR_ERROR") . "</p>";
    return;
}
$arResult["IS_IFRAME"] = (isset($_GET["IFRAME"]) && $_GET["IFRAME"] == "Y");
$arResult['STATUS'] = $arResult['PROPERTIES']['STATUS']['VALUE_XML_ID'];
$arResult['USER_POSITION'] = \IPR\Position::GetUserPosition($arResult['PROPERTIES']['SOTRUDNIK']['VALUE']);

$arResult['CODE_DEADLINE_PERIOD_PROPERTY'] = 'PERIOD';
if ($arResult['PROPERTIES']['TYPE']['VALUE_XML_ID'] === 'PIS') {
    $arResult['CODE_DEADLINE_PERIOD_PROPERTY'] = 'PERIOD_PIS';
}
$dbPeriods = CIBlockPropertyEnum::GetList(["SORT" => "ASC"], ["IBLOCK_ID" => $arResult['IBLOCK_ID'], "CODE" => $arResult['CODE_DEADLINE_PERIOD_PROPERTY']]);
while ($arPeriod = $dbPeriods->GetNext()) {
    $arResult['PERIODS'][] = $arPeriod;
}

$managers = array();
$sections = CIntranetUtils::GetUserDepartments($arResult['PROPERTIES']['SOTRUDNIK']['VALUE']);
foreach ($sections as $section) {
    $manager = CIntranetUtils::GetDepartmentManagerID($section);
    while (empty($manager)) {
        $res = CIBlockSection::GetByID($section);
        if ($sectionInfo = $res->GetNext()) {
            $manager = CIntranetUtils::GetDepartmentManagerID($section);
            $section = $sectionInfo['IBLOCK_SECTION_ID'];
            if ($section < 1) break;
        } else break;
    }
    If ($manager > 0) $managers[] = $manager;
}
$arResult['MANAGER'] = $managers;
$iblockIprPointsId = \CIBlock::GetList([], ["CODE" => 'ipr_points'])->Fetch()['ID'];
$dbPoints = CIBlockPropertyEnum::GetList(Array("SORT"=>"ASC"), Array("IBLOCK_ID" => $iblockIprPointsId, "CODE"=>"SOTR_POINT"));
while ($arPoints = $dbPoints->GetNext()) {
    $arResult['POINTS'][] = $arPoints;
}
$dbPoints = CIBlockPropertyEnum::GetList(Array("SORT"=>"ASC"), Array("IBLOCK_ID" => $iblockIprPointsId, "CODE"=>"RUK_POINT"));
while ($arPoints = $dbPoints->GetNext()) {
    $arResult['RUKPOINTS'][] = $arPoints;
}

$arUser = \CUser::GetList($by, $order, ["ID" => $curUserId], ["SELECT" => ["UF_*"]])->Fetch();
$arResult['USER_COMP_LIST_SHOW'] = $arUser['UF_COMP_LIST_SHOW'] ? unserialize($arUser['UF_COMP_LIST_SHOW']) : [];
$arResult['COMP_LIST_SHOW_ALL'] = true;

if (count($arResult['USER_COMP_LIST_SHOW']) > 0) {
    if (!empty($arResult['COMPETENTIES']) && is_array($arResult['COMPETENTIES'])) {
        foreach ($arResult['COMPETENTIES'] as &$arCompetenty) {
            if (isset($arResult['USER_COMP_LIST_SHOW'][$arCompetenty['PROPERTIES']['COMPETENCY']['VALUE']])) {
                if ($arResult['USER_COMP_LIST_SHOW'][$arCompetenty['PROPERTIES']['COMPETENCY']['VALUE']] === true) {
                    $arResult['COMP_LIST_SHOW_ALL'] = false;
                } else {
                    $arResult['COMP_LIST_SHOW_ALL'] = true;
                    break;
                }
            }
        }
    }
}

$aActions = array();
$arIBlock = CIBlock::GetArrayByID(intval($arParams["IBLOCK_ID"]));
$arResult["~IBLOCK"] = $arIBlock;
$arResult["IBLOCK"] = $arIBlock;
$arCurrentUserGroups = $USER->GetUserGroupArray();
$arDocumentStates = array();
define("MODULE_ID", "iblock");
define("ENTITY", "CIBlockDocument");
define("DOCUMENT_TYPE", "iblock_".$arResult["IBLOCK_ID"]);

$arDocumentStates = CBPDocument::GetDocumentStates(
    array(MODULE_ID, ENTITY, DOCUMENT_TYPE),
    ($arResult["ID"] > 0) ? array(MODULE_ID, ENTITY, $arResult["ID"]) : null
);

if ($arResult["ID"] > 0 && is_array($arResult))
{
    if ($curUserId == $arResult["CREATED_BY"])
        $arCurrentUserGroups[] = "Author";
}
else
{
    $arCurrentUserGroups[] = "Author";
}

if ($arResult["ID"] > 0)
{
    $canWrite = CBPDocument::CanUserOperateDocument(
        CBPCanUserOperateOperation::WriteDocument,
        $curUserId,
        array(MODULE_ID, ENTITY, $arResult["ID"]),
        array("AllUserGroups" => $arCurrentUserGroups, "DocumentStates" => $arDocumentStates)
    );
    $canRead = CBPDocument::CanUserOperateDocument(
        CBPCanUserOperateOperation::ReadDocument,
        $curUserId,
        array(MODULE_ID, ENTITY, $arResult["ID"]),
        array("AllUserGroups" => $arCurrentUserGroups, "DocumentStates" => $arDocumentStates)
    );
}
else
{
    $canWrite = CBPDocument::CanUserOperateDocumentType(
        CBPCanUserOperateOperation::WriteDocument,
        $curUserId,
        array(MODULE_ID, ENTITY, DOCUMENT_TYPE),
        array("AllUserGroups" => $arCurrentUserGroups, "DocumentStates" => $arDocumentStates, 'sectionId' => $MENU_SECTION_ID)
    );
    $canRead = false;
}

foreach ($arDocumentStates as $arDocumentState)
{
    $bizProcIndex++;
    if (strlen($arDocumentState["ID"]) > 0)
    {
        $canViewWorkflow = CBPDocument::CanUserOperateDocument(
            CBPCanUserOperateOperation::ViewWorkflow,
            $curUserId,
            array(MODULE_ID, ENTITY, $arResult["ID"]),
            array("AllUserGroups" => $arCurrentUserGroups, "DocumentStates" => $arDocumentStates, "WorkflowId" => $arDocumentState["ID"] > 0 ? $arDocumentState["ID"] : $arDocumentState["TEMPLATE_ID"])
        );
    }
    else
    {
        $canViewWorkflow = CBPDocument::CanUserOperateDocumentType(
            CBPCanUserOperateOperation::ViewWorkflow,
            $curUserId,
            array(MODULE_ID, ENTITY, DOCUMENT_TYPE),
            array("AllUserGroups" => $arCurrentUserGroups, "DocumentStates" => $arDocumentStates, "WorkflowId" => $arDocumentState["ID"] > 0 ? $arDocumentState["ID"] : $arDocumentState["TEMPLATE_ID"])
        );
    }

    if (strlen($arDocumentState["ID"]) <= 0)
    {
        CBPDocument::StartWorkflowParametersShow(
            $arDocumentState["TEMPLATE_ID"],
            $arDocumentState["TEMPLATE_PARAMETERS"],
            ($bCustomForm ? "tabControl" : "form_element_".$IBLOCK_ID)."_form",
            $bVarsFromForm
        );
        if (is_array($arDocumentState["TEMPLATE_PARAMETERS"]))
        {
            foreach ($arDocumentState["TEMPLATE_PARAMETERS"] as $arParameter)
            {
                if ($arParameter["Required"])
                    $required = true;
            }
        }
    }

    $arEvents = CBPDocument::GetAllowableEvents($curUserId, $arCurrentUserGroups, $arDocumentState, $arIBlock["RIGHTS_MODE"] === "E");
    if (!empty($arEvents))
    {
        foreach ($arEvents as $e) {
            $e_action = explode("#", $e['TITLE']);
            $e_name = $e_action[0];
            $action = ( !empty($e_action[1]) ? $e_action[1] : "confirmaction" );
            $reload = ( !empty($e_action[2]) ? $e_action[2] : "true" );

            $whom = "";
            if (!empty($arResult['PROPERTIES']['CUR_MANAGER']['VALUE'])){
                $managerId = $arResult['PROPERTIES']['CUR_MANAGER']['VALUE'];
            } else {
                $managerId = \IPR\Element::getUserManager($arResult['PROPERTIES']['SOTRUDNIK']['VALUE']);
            }
            if ($managerId && $action == "confirmaction") {
                $filter = array("ID" => $managerId);
                $rsUsers = CUser::GetList(($by="id"), ($order="desc"), $filter);
                if ($arUser = $rsUsers->GetNext())
                    $whom = Loc::getMessage("ITH_RECIPIENT", array("#NAME#" => $arUser["LAST_NAME"] . " " . $arUser["NAME"]));
            }

            $jsFunc = ($action === "finish") ? "completeaction()" : ("confirmaction('" . htmlspecialcharsbx($e_name . $whom) . "?" . "', '" . htmlspecialcharsbx($e['NAME']) . "')");

            $aActions[] = array(
                "CLASS" => $action,
                "TEXT" => htmlspecialcharsbx($e_name . $whom),
                "ACTION_NAME" => htmlspecialcharsbx($e['NAME']),
                "DOCUMENT_STATE_ID" => $arDocumentState['ID'],
                "BP_TEMPLATE" => $arDocumentState['TEMPLATE_ID'],
                "ONCLICK" => $jsFunc,
            );
        }
    }
}

$arResult['ACTIONS'] = $aActions;

$arResult["DEVELOPMENT_TEMPLATES"] = IprTemplate::getList([], ["NAME", "PROPERTY_DEADLINE"]);

//check actions
if (!empty($arResult['ACTIONS'])) {
    $arResult["ACTIONS_REQS"] = [];
    $arResult["ACTIONS_WARNING"] = '';
}
$arResult['HISTORY'] = \IPR\History::GetList(["ID" => "DESC"],["ID_IPR" => $arResult['ID']]);


//region get competencies icons
$arEnumsEvalManagerTypes = [];
$resPropertyEnums = CIBlockPropertyEnum::GetList(
    [],
    ["IBLOCK_ID" => $this->iblockEvalCompetence, "CODE" => "RUK_POINT"]
);
while ($enum = $resPropertyEnums->fetch()) {
    $arEnumsEvalManagerTypes[$enum["XML_ID"]] = $enum["ID"];
}

$arCompetenciesIds = [];
foreach ($arResult["COMPETENTIES"] as $arCompetency) {
    $arCompetenciesIds[] = $arCompetency["PROPERTIES"]["COMPETENCY"]["VALUE"];
}
if (!empty($arCompetenciesIds)) {

    $arEnumsActionProgramTypes = [];
    $resEnumsActionProgramTypes = CIBlockPropertyEnum::GetList(
        [],
        ["IBLOCK_ID" => Option::get("ithive.ipr", "ipr_iblock_actions_in_ipr"), "CODE" => "TYPE"]
    );
    while ($enum = $resEnumsActionProgramTypes->fetch()) {
        $arEnumsActionProgramTypes[$enum["XML_ID"]] = $enum["ID"];
    }

    $propertyCompetenceColorEnums = [];
    $resPropertyEnums = CIBlockPropertyEnum::GetList(
        [],
        ["IBLOCK_ID" => Option::get("ithive.ipr", "ipr_iblock_competenties"), "CODE" => "ICON_COLOR"]
    );
    while ($enum = $resPropertyEnums->fetch()) {
        $propertyCompetenceColorEnums[$enum["ID"]] = $enum;
    }

    $books = [];
    $resBooks = ElementTable::getList(
        [
            'select' => ['ID', 'NAME'],
            'filter' => ['=IBLOCK_ID' => Book::getIblockId()]
        ]
    );
    while ($arRes = $resBooks->fetch()) {
        $books[$arRes['ID']] = $arRes['NAME'];
    }

    $arCompetencies = [];
    $resCompetencies = CIBlockElement::GetList(
        [],
        ["IBLOCK_ID" => Option::get("ithive.ipr", "ipr_iblock_competenties"), "ID" => $arCompetenciesIds],
        false,
        false,
        ["IBLOCK_ID", "ID", "NAME", "PROPERTY_ICON_CODE", "PROPERTY_ICON_COLOR"]
    );
    while ($competence = $resCompetencies->fetch()) {
        $arCompetencies[$competence["ID"]] = $competence;
    }

    $arProgramCompetenciesIds = [];
    foreach ($arResult["COMPETENTIES"] as $key => &$arCompetency) {
        $arProgramCompetenciesIds[] = $key;
        $iconId = $arCompetencies[$arCompetency["PROPERTIES"]["COMPETENCY"]["VALUE"]]["PROPERTY_ICON_COLOR_ENUM_ID"];
        $colors = explode('-', $propertyCompetenceColorEnums[$iconId]["XML_ID"]);
        $arCompetency["ICON_COLOR_1"] = $colors[0];
        $arCompetency["ICON_COLOR_2"] = $colors[1];
        $arCompetency["STATUS"] = "NOT_COMPLETED";
        $arCompetency["ICON_CODE"] = $arCompetencies[$arCompetency["PROPERTIES"]["COMPETENCY"]["VALUE"]]["PROPERTY_ICON_CODE_VALUE"];

        $shortName = '';
        $pattern = '#[' . Loc::getMessage("INFO_COMPETENCIES_REG") . ']+#'.BX_UTF_PCRE_MODIFIER;
        if (preg_match_all($pattern, $arCompetencies[$arCompetency["PROPERTIES"]["COMPETENCY"]["VALUE"]]["NAME"], $m)) {
            foreach ($m[0] as $word) {
                $shortName .= mb_strtoupper(mb_substr($word, 0, 1));
            }
        }
        $arCompetency["SHORT_NAME"] = mb_substr($shortName, 0, 2);

        if (
            isset($arCompetency['ACTIONS']['library'])
            && is_array($arCompetency['ACTIONS']['library'])
            && count($arCompetency['ACTIONS']['library']) > 0
        ) {
            foreach ($arCompetency['ACTIONS']['library'] as $key2 => $library) {
                if (isset($library['PROPERTIES']['ACT_ID']['VALUE']) && $library['PROPERTIES']['ACT_ID']['VALUE']) {
                    $arCompetency['ACTIONS']['library'][$key2]['PROPERTIES']['ACT_ID']['BOOK_NAME'] = $books[$library['PROPERTIES']['ACT_ID']['VALUE']];
                } else {
                    $arCompetency['ACTIONS']['library'][$key2]['PROPERTIES']['ACT_ID']['BOOK_NAME'] = '';
                }
            }
        }

    }

    //region init status competencies
    $resActionsForCompetencies = \CIBlockElement::GetList(
        ["PROPERTY_COMP" => "ASC"],
        ["IBLOCK_ID" => Option::get("ithive.ipr", "ipr_iblock_actions_in_ipr"), "PROPERTY_COMP" => $arProgramCompetenciesIds],
        false,
        false,
        ["IBLOCK_ID", "ID", "NAME", "PROPERTY_DATE_CLOSED", "PROPERTY_TYPE", "PROPERTY_COMP", "PROPERTY_ACT_ID"]
    );

    $arCompetenciesActionsStat = [];
    $onlyTests = true;
    while ($action = $resActionsForCompetencies->fetch()) {

        if ($action["PROPERTY_TYPE_ENUM_ID"] != $arEnumsActionProgramTypes["project"]
            && $action["PROPERTY_TYPE_ENUM_ID"] != $arEnumsActionProgramTypes["test"]
            && $action["PROPERTY_TYPE_ENUM_ID"] != $arEnumsActionProgramTypes["task"]) {
            $arCompetenciesActionsStat[$action["PROPERTY_COMP_VALUE"]][$action["ID"]] = $action["PROPERTY_DATE_CLOSED_VALUE"];
        } elseif ($action["PROPERTY_TYPE_ENUM_ID"] == $arEnumsActionProgramTypes["task"]) {
            $resTask = CTasks::GetList(
                [],
                ["ID" => $action["PROPERTY_ACT_ID_VALUE"]],
                ["ID", "TITLE", "CLOSED_DATE"]
            );

            if (!empty($task = $resTask->fetch())) {
                $arCompetenciesActionsStat[$action["PROPERTY_COMP_VALUE"]][$action["ID"]] = $task["CLOSED_DATE"];
            }
        }

        if ($onlyTests
            && $action["PROPERTY_TYPE_ENUM_ID"] != $arEnumsActionProgramTypes["test"]
            && $action["PROPERTY_TYPE_ENUM_ID"] != $arEnumsActionProgramTypes["course"]) {
            $onlyTests = false;
        }
    }

    $checkCompIds = [];

    foreach ($arCompetenciesActionsStat as $compId => $arStat) {
        $countActions = 0;
        $countCompletedActions = 0;
        foreach ($arStat as $actId => $dateClosed) {
            $countActions++;
            if (!empty($dateClosed)) {
                $countCompletedActions++;
            }
        }

        if ($onlyTests && $countActions == $countCompletedActions) {
            $arResult["COMPETENTIES"][$compId]["STATUS"] = "COMPLETED_AND_EVALUATED";
            if (!in_array($arResult["COMPETENTIES"][$compId]["PROPERTIES"]["COMPETENCY"]["VALUE"], $checkCompIds)) {
                $checkCompIds[] = $arResult["COMPETENTIES"][$compId]["PROPERTIES"]["COMPETENCY"]["VALUE"];
            }
        } elseif ($countActions == $countCompletedActions && \IPR\Element::isManagerAssessment($compId, $arEnumsEvalManagerTypes)) {
            $arResult["COMPETENTIES"][$compId]["STATUS"] = "COMPLETED_AND_EVALUATED";
            if (!in_array($arResult["COMPETENTIES"][$compId]["PROPERTIES"]["COMPETENCY"]["VALUE"], $checkCompIds)) {
                $checkCompIds[] = $arResult["COMPETENTIES"][$compId]["PROPERTIES"]["COMPETENCY"]["VALUE"];
            }
        } elseif ($countActions == $countCompletedActions) {
            $arResult["COMPETENTIES"][$compId]["STATUS"] = "COMPLETED";
        }
    }

    if (count($checkCompIds) > 0) {
        $compUpdate = false;
        $userRes = UserTable::getList([
            'select' => ['ID', 'UF_COMPETENTIES'],
            'filter' => ['ID' => $arResult['PROPERTIES']['SOTRUDNIK']['VALUE']]
        ]);
        if ($user = $userRes->fetch()) {
            foreach ($checkCompIds as $value) {
                if (empty($user['UF_COMPETENTIES']) || (is_array($user['UF_COMPETENTIES']) && !in_array($value, $user['UF_COMPETENTIES']))) {
                    $compUpdate = true;
                    $user['UF_COMPETENTIES'][] = $value;
                }
            }

            if ($compUpdate) {
                $userObj = new \CUser;
                $userObj->Update($user['ID'], ['UF_COMPETENTIES' => $user['UF_COMPETENTIES']]);
            }
        }
    }
    //end region
}
//end region

//region init brands icon fontawesome 6
//$arResult['FONTAWESOME_BRAND_ICONS'] = Ipr\Helpers\FontAwesome::getBrandsIconList();
//end region

//region init permission for edit deadline dates for actions
$arResult["CAN_EDIT_ACTION_DEADLINE_DATE"] = "N";
if (ComponentHelper::userCanEdit($arResult, $USER)){
    if ($arResult["STATUS"] === "NEW" || $arResult["STATUS"] === "WORK") {
        $arResult["CAN_EDIT_ACTION_DEADLINE_DATE"] = "Y";
    } elseif ($arResult["STATUS"] === "SOGL") {
        if (
            $curUserId === $arResult['PROPERTIES']['CUR_MANAGER']['VALUE'] ||
            $USER -> IsAdmin() ||
            in_array(Option ::get("ithive.ipr", "ipr_group"), $arCurrentUserGroups)
        ) {
            $arResult["CAN_EDIT_ACTION_DEADLINE_DATE"] = "Y";
        }
    }
}
//end region

//region initialization next development template
$arResult["NEXT_DEVELOPMENT_TEMPLATE_TEXT"] = '';
if(!empty($arResult["PROPERTIES"]["NEXT_TEMPLATE_DEVELOPMENT"]["VALUE"])){
    $arCurNextTemplate = $arResult["DEVELOPMENT_TEMPLATES"][$arResult["PROPERTIES"]["NEXT_TEMPLATE_DEVELOPMENT"]["VALUE"]];
    $arResult["NEXT_DEVELOPMENT_TEMPLATE_TEXT"] = $arCurNextTemplate["NAME"];

    $valuesPeriodsResult = [];
    $propertyIprDeadline = CIBlockPropertyEnum::GetList(
        ["ID" => "ASC"],
        [
            "IBLOCK_ID" => Option::get("ithive.ipr", "ipr_iblock_ipr"),
            "CODE" => ["PERIOD", "PERIOD_PIS"]
        ]
    );
    while ($value = $propertyIprDeadline->fetch()) {
        $valuesPeriodsResult[$value["ID"]] = $value;
    }

    if (!empty($arResult["PROPERTIES"]["NEXT_PROGRAM_DATE"]["VALUE"])) {
        $arResult["NEXT_DEVELOPMENT_TEMPLATE_TEXT"] .= "<br> (" . $valuesPeriodsResult[$arResult["PROPERTIES"]["NEXT_PROGRAM_DATE"]["VALUE"]]["VALUE"] . ")";
    } else {
        $arResult["NEXT_DEVELOPMENT_TEMPLATE_TEXT"] .= "<br> (" . $valuesPeriodsResult[$arCurNextTemplate["PROPERTY_DEADLINE_VALUE"]]["VALUE"] . ")";
    }
}
//end region

$this->setFrameMode(false);

// Check current user permission - can complete card or not
$arResult['CURRENT_USER_CAN_COMPLETE_CARD'] = false;
$arResult['CAN_COMPLETE_CARD_GROUP_LIST'] = unserialize(Option::get('ithive.ipr', 'can_complete_card'));
$userGroups = CUser::GetUserGroup($curUserId);
foreach ($arResult['CAN_COMPLETE_CARD_GROUP_LIST'] as $optionGroupId) {
    if (in_array($optionGroupId, $userGroups)) {
        $arResult['CURRENT_USER_CAN_COMPLETE_CARD'] = true;
        break;
    }
}

if ($_POST['action'] == "delete") {
    \IPR\Element::Delete($arResult['ID']);

    if ($arResult["IS_IFRAME"]){
        header('Location: '.  'https://' .$_SERVER['HTTP_HOST'].'/company/personal/user/' . $arResult['PROPERTIES']['SOTRUDNIK']['VALUE'].'/');
    } else {
        header('Location: '.( isset($_SERVER['HTTPS']) ? 'https://' : 'http://' ).$_SERVER['HTTP_HOST'].'/university/dashboard/');

    }
}
elseif ($arResult["IS_IFRAME"])
{
    \IPR\Element::ShowIPRInFrame($this);
}
else
{
    $this->IncludeComponentTemplate();
}

?>

