<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();
if (!CModule::IncludeModule('ithive.ipr')) return;
use Bitrix\Main\Config\Option;

$arUserIPR = \IPR\Element::GetUserList($arParams['USER_ID']);

if (empty($arUserIPR['ID']) && \IPR\Position::CanView($arParams['USER_ID'])) {
    global $USER;

    $pos = new \IPR\Position();
    $arResult['USER_CURRENT_POSITION'] = $pos->GetUserPosition($arParams['USER_ID']);
    $arResult['USER_MANAGER'] = \IPR\Element::getUserManager($arParams['USER_ID']);
    $valGroup = Option::get("ithive.ipr", "ipr_group");

    $groupsCanCreatePis = unserialize(Option::get("ithive.ipr", "access_to_pis"));
    $groupsCanCreateIpr = unserialize(Option::get("ithive.ipr", "access_to_ipr"));
    $arUserGroups = CUser::GetUserGroup($USER->GetID());
   
    if (empty($groupsCanCreatePis)) {
        $groupsCanCreatePis = [];
    }

    if (empty($groupsCanCreateIpr)) {
        $groupsCanCreateIpr = [];
    }

    if ($USER->isAdmin()
        || CSite::InGroup([$valGroup])
        || $USER->GetID() == $arResult['USER_MANAGER']
        || !empty(array_intersect($arUserGroups, $groupsCanCreatePis))) {
        $arResult['CAN_PIS'] = true;
    }

    if (!empty($arResult['USER_CURRENT_POSITION'])
        && ($USER->isAdmin()
            || CSite::InGroup ([$valGroup])
            || $USER->GetID() == $arResult['USER_MANAGER']
            || !empty(array_intersect($arUserGroups, $groupsCanCreateIpr)))) {
        $arResult['CAN_IPR'] = true;
        $arResult["USER_PROSPECT_POSITIONS"] = $pos->GetUserProspectPositions($arParams['USER_ID']);
    }

    $arResult["COMPANY_COMPETENCY"] = [];
    if(!empty(\COption::GetOptionString("ithive.ipr", "ipr_section_corp_competenties")) && intval(\COption::GetOptionString("ithive.ipr", "ipr_section_corp_competenties"))){
        // все корпоративные компетенции
        $arCompetency = IPR\Competency::Search('', intval(\COption::GetOptionString("ithive.ipr", "ipr_section_corp_competenties")));
        // уберем из списка уже изученные пользователем компетенции
        $arUser = \CUser::GetList($by, $order, ['ID' => $USER->GetID()], ["SELECT" => ["UF_*"], "FIELDS" => ["NAME","LAST_NAME",]])->Fetch();
        if (!$arUser['UF_COMPETENTIES']) $arUser['UF_COMPETENTIES'] = [];
        $arCompetencyUser = [];
        if (is_array($arCompetency)){
            foreach ($arCompetency as $item) {
                if(in_array($item["ID"], $arUser['UF_COMPETENTIES']))
                    continue;
                $arCompetencyUser[$item["ID"]] = $item;
            }
        }
        $arResult["COMPANY_COMPETENCY"] = $arCompetencyUser;
        $arResult["USER_PROSPECT_POSITIONS"]["COMPANY_COMPETENCY"] = [
            "ID" => 'COMPANY_COMPETENCY',
            "NAME" => GetMessage('IPR_LIST_SELECT_FREE_OPTION'),
            "REQ_COMPETENCIES" => array_merge([],$arResult["COMPANY_COMPETENCY"]),

        ];
    }

    $this->IncludeComponentTemplate();
}
?>