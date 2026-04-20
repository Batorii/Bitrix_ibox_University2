<?
use \Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;
define('STOP_STATISTICS', true);
define('NO_AGENT_CHECK', true);
define('DisableEventsCheck', true);

require_once($_SERVER["DOCUMENT_ROOT"] . '/bitrix/modules/main/include/prolog_before.php');

if ($_REQUEST['action'] == "ku_actions_filter") {
        $APPLICATION->IncludeComponent(
            "ithive:ipr.actions.list",
            "",
            array("RECOMEND" => ( $_REQUEST['recom'] ? true : false ), "FILTER" => $_REQUEST['kufilter'], "FILTER2" => $_REQUEST['kufilter2']),
            false
        );
}
if ($_REQUEST['action'] == "ku_actions_add2ipr") {
    CModule::IncludeModule('ithive.ipr');
    global $USER;
    $iprList = \IPR\Element::GetUserList($USER->GetID());
    $iprID = $iprList['ID'];

    $selfComp = \IPR\Competency::GetByCode("selfeducation")['ID'];

    if ($iprID>0) {
        $arIprComps = \IPR\Element::GetCompRealIDList($iprID);
        if (!in_array($selfComp, $arIprComps)) {
            $arProps = [];
            $arProps["IPR"] = $iprID;
            $arProps["COMPETENCY"] = $selfComp;
            $compID = \IPR\Element::CreateCompetency($iprID, $selfComp, $arProps);
        } else {
            $dbComp = \CIBlockElement::GetList([], ["IBLOCK_CODE" => "ipr_comp", "PROPERTY_COMPETENCY" => $selfComp, "PROPERTY_IPR" => $iprID])->GetNextElement();
            $arComp = $dbComp->GetFields();
            $compID = $arComp['ID'];
        }
        if ($compID > 0) {
            $el = new \CIBlockElement;
            $iblockActionId = \CIBlock::GetList([], ["CODE" => "ipr_actions"])->Fetch()["ID"];

            $arProps = [];
            $arProps["COMP"] = $compID;
            $arProps["ACT_ID"] = $_REQUEST['id'];
            $type = \CIBlockPropertyEnum::GetList([], ["IBLOCK_ID" => $iblockActionId, "XML_ID" => $_REQUEST['type']])->GetNext();
            $arProps["TYPE"] = $type['ID'];
            $arProps['USER'] = $USER->GetID();

            $userName = $GLOBALS["USER"]->GetFullName() ? $GLOBALS["USER"]->GetFullName() : $GLOBALS["USER"]->GetLogin();
            $arAction["PROPERTIES"]["TYPE"]["VALUE_XML_ID"] = $_REQUEST['type'];
            $arAction["PROPERTIES"]["ACT_ID"]["VALUE"] = $_REQUEST['id'];
            $arActionInfo = \IPR\Action::getActionInfo($arAction);

            \IPR\Element::setDefaultPropertyValues($iblockActionId, $arProps);

            $arFields = [
                "MODIFIED_BY" => $GLOBALS["USER"]->GetID(),
                "IBLOCK_ID" => $iblockActionId,
                "NAME" => "{$userName} - {$arActionInfo["NAME"]}",
                "ACTIVE" => "Y",
                "PREVIEW_TEXT" => $arActionInfo["PREVIEW_TEXT"],
                "PREVIEW_TEXT_TYPE" => "html",
                "PROPERTY_VALUES" => $arProps,
            ];

            $iprActId = $el->Add($arFields);
            \IPR\History::Save($iprActId, "ipr_actions", "create", $arProps);

            echo $iprID;
        }
    } else {
        $positionId = '';
        $arFilter = [
            'CODE' => 'COMPANY_COMPETENCY',
        ];
        $arPositions = \IPR\Position::GetList($arFilter);
        if(!empty($arPositions) && count($arPositions)){
            $positionId = array_values($arPositions)[0]["ID"];
        }

        $arLang = [];
        $arLang["COMPANY_COMPETENCY"] = Loc::getMessage("CORP_COMP_EVOLUTION");
        $iprID = \IPR\Element::CreateCompanyCompetence($positionId, 3820, [$selfComp], $USER->GetID(), $arLang);

        $dbComp = \CIBlockElement::GetList([], ["IBLOCK_CODE" => "ipr_comp", "PROPERTY_COMPETENCY" => $selfComp, "PROPERTY_IPR" => $iprID])->GetNextElement();
        $arComp = $dbComp->GetFields();
        $compID = $arComp['ID'];

        if ($compID > 0) {
            $el = new \CIBlockElement;
            $iblockActionId = \CIBlock::GetList([], ["CODE" => "ipr_actions"])->Fetch()["ID"];

            $arProps = [];
            $arProps["COMP"] = $compID;
            $arProps["ACT_ID"] = $_REQUEST['id'];
            $type = \CIBlockPropertyEnum::GetList([], ["IBLOCK_ID" => $iblockActionId, "XML_ID" => $_REQUEST['type']])->GetNext();
            $arProps["TYPE"] = $type['ID'];
            $arProps['USER'] = $USER->GetID();

            $userName = $GLOBALS["USER"]->GetFullName() ? $GLOBALS["USER"]->GetFullName() : $GLOBALS["USER"]->GetLogin();
            $arAction["PROPERTIES"]["TYPE"]["VALUE_XML_ID"] = $_REQUEST['type'];
            $arAction["PROPERTIES"]["ACT_ID"]["VALUE"] = $_REQUEST['id'];
            $arActionInfo = \IPR\Action::getActionInfo($arAction);

            \IPR\Element::setDefaultPropertyValues($iblockActionId, $arProps);

            $arFields = [
                "MODIFIED_BY" => $GLOBALS["USER"]->GetID(),
                "IBLOCK_ID" => $iblockActionId,
                "NAME" => "{$userName} - {$arActionInfo["NAME"]}",
                "ACTIVE" => "Y",
                "PREVIEW_TEXT" => $arActionInfo["PREVIEW_TEXT"],
                "PREVIEW_TEXT_TYPE" => "html",
                "PROPERTY_VALUES" => $arProps,
            ];

            $iprActId = $el->Add($arFields);
            \IPR\History::Save($iprActId, "ipr_actions", "create", $arProps);
        }

        echo $iprID;
    }
}
?>