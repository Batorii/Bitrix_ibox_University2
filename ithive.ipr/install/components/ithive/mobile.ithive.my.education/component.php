<?php
// DEPRECATED! use tasks.task.lists
if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

global $APPLICATION;
global $USER;

use \Bitrix\Main\Loader;
use \Bitrix\Main\Config\Option;

CModule::IncludeModule("iblock");

if (!CModule::IncludeModule("socialnetwork"))
{
    ShowError(GetMessage("SOCNET_MODULE_NOT_INSTALLED"));
    return;
}

if (!CModule::IncludeModule("ithive.ipr"))
{
    ShowError(GetMessage("IPR_MODULE_NOT_INSTALLED"));
    return;
}

if ( ! ($USER->GetID() >= 1) )
{
    ShowError(GetMessage('MY_EDUCATION_ACCESS_DENIED'));
    return;
}

$arIpr = $arResult['IPR'] = \IPR\Element::GetUserList($USER->GetID());
if (empty($arIpr))
{
    ShowError(GetMessage("IPR_NOT_CREATED"));
    return;
}

if ($arIpr['PROPERTIES']['TYPE'] == "PIS") {
    $arResult['TITLE'] = GetMessage("MY_EDUCATION_TYPE_PIS");
} else {
    $arResult['TITLE'] = GetMessage("MY_EDUCATION_TYPE_IPR");
}

$arIpr["COMPETENTIES"] = [];
$dbCompIprs = \CIBlockElement::GetList([], ["IBLOCK_CODE" => "ipr_comp", "PROPERTY_IPR" => $arIpr['ID']]);
while ($dbCompIpr = $dbCompIprs->GetNextElement()) {
    $arCompIpr = $dbCompIpr->GetFields();
    $arIpr["COMPETENTIES"][$arCompIpr["ID"]] = $arCompIpr;
}

if (isset($_GET['myfilter'])) {
    if ($_GET['myfilter'] == "tooday") {
        $arFilter['>=DEADLINE'] = date("d.m.Y", time()).' 00:00:00';
        $arFilter['<=DEADLINE'] = date("d.m.Y", time()).' 23:59:59';
    }
    if ($_GET['myfilter'] == "overdue") {
        $arFilter["STATUS"] = -1;
    }
    if ($_GET['myfilter'] == "fire") {
        $arFilter["PRIORITY"] = 1;
    }
    if ($_GET['myfilter'] == "coord") {
        $arFilter["CREATED_BY"] = $loggedInUserId;
    }
    if ($_GET['myfilter'] == "my") {
        $arFilter["RESPONSIBLE_ID"] = $loggedInUserId;
    }
    if ($_GET['myfilter'] == "chernovik") {
        $arFilter["RESPONSIBLE_ID"] = $loggedInUserId;
        $arFilter["CREATED_BY"] = $loggedInUserId;
    }
    if ($_GET['myfilter'] == "closed") {
        $arFilter["STATUS"] = array(4, 5);
    }


}

//if (!empty($arIpr['COMPETENTIES'])) {
$dateTooday = date("Y.m.d", time());
$date7days = date("Y.m.d", strtotime('+7 days'));
$arFilter = [
    "IBLOCK_CODE" => "ipr_actions", "PROPERTY_COMP" => array_keys($arIpr["COMPETENTIES"])
];

// Счётчики
$dbActIprs = \CIBlockElement::GetList([], $arFilter, false, []);
while ($dbActIpr = $dbActIprs->GetNextElement()) {
    $arActIpr = $dbActIpr->GetFields();
    $arActIpr["PROPERTIES"] = $dbActIpr->GetProperties();
    if ( (strtotime($arActIpr["PROPERTIES"]['DATE_TO']['VALUE']) < time()) && !empty($arActIpr["PROPERTIES"]['DATE_TO']['VALUE'])) {
        $arResult['COUNTERS']['deadline']++;
    }
    if ( (explode(" ",$arActIpr["PROPERTIES"]['DATE_TO']['VALUE'])[0] == $dateTooday) && !empty($arActIpr["PROPERTIES"]['DATE_TO']['VALUE'])) {
        $arResult['COUNTERS']['tooday']++;
    }
    if ( (strtotime($arActIpr["PROPERTIES"]['DATE_TO']['VALUE']) >= strtotime($dateTooday)) && (strtotime($arActIpr["PROPERTIES"]['DATE_TO']['VALUE']) <= strtotime($date7days)) && !empty($arActIpr["PROPERTIES"]['DATE_TO']['VALUE'])) {
        $arResult['COUNTERS']['7days']++;
    }
}

$dateTooday = date("Y-m-d H:i:s", time());
$date7days = date("Y-m-d H:i:s", strtotime('+7 days'));

// Поиск и фильтры
if (!empty($_REQUEST['search'])) {
    $arFilter['%NAME'] = $_REQUEST['search'];
}
if (!empty($_REQUEST['myfilter2'])) {
    if ($_REQUEST['myfilter2'] == "deadline") {
        $arFilter['<PROPERTY_DATE_TO'] = $dateTooday;
    }
}
if (!empty($_REQUEST['myfilter2'])) {
    if ($_REQUEST['myfilter2'] == "tooday") {
        $arFilter['<PROPERTY_DATE_TO'] = $dateTooday;
        $arFilter['>=PROPERTY_DATE_TO'] = date("Y-m-d 00:00:00", time());
    }
}
if (!empty($_REQUEST['myfilter2'])) {
    if ($_REQUEST['myfilter2'] == "7days") {
        $arFilter['<=PROPERTY_DATE_TO'] = $date7days;
        $arFilter['>=PROPERTY_DATE_TO'] = $dateTooday;
    }
}

// Список
$dbActIprs = \CIBlockElement::GetList([], $arFilter, false, ["nPageSize"=>10]);
while ($dbActIpr = $dbActIprs->GetNextElement()) {
    $arActIpr = $dbActIpr->GetFields();
    $arActIpr["PROPERTIES"] = $dbActIpr->GetProperties();
    $arActIpr["INFO"] = \IPR\Action::getActionInfo($arActIpr);

    $html = '<div class="ithive_ipr_card'.(strtotime($arActIpr["PROPERTIES"]['DATE_TO']['VALUE']) < time() ? " deadline" : "").'">
            '.( !empty($arActIpr["INFO"]['DETAIL_PHOTO']['SCR']) ? '<img class="ithive_ipr_img" src="'.$arActIpr["INFO"]['DETAIL_PHOTO']['SCR'].'">' : '<img class="nophoto" src="'.$this->GetPath().'/templates/.default/images/'.$arActIpr["PROPERTIES"]['TYPE']['VALUE_XML_ID'].'.png">' ).'
            <div class="ithive_ipr_badge badge-'.$arActIpr["PROPERTIES"]['TYPE']['VALUE_XML_ID'].'">'.GetMessage("MY_EDUCATION_ACTION_".$arActIpr["PROPERTIES"]['TYPE']['VALUE_XML_ID']).'</div>
            <div class="ithive_ipr_info">
                <h3>'.( !empty($arActIpr["INFO"]['NAME']) ? $arActIpr["INFO"]['NAME'] : $arActIpr["INFO"]['TITLE'] ).'</h3>';

    if (!empty($arActIpr["INFO"]['DESCRIPTION']) || !empty($arActIpr["INFO"]['PREVIEW_TEXT'])) {
        $html .= '<div class="ithive_ipr_description">' . (!empty($arActIpr["INFO"]['DESCRIPTION']) ? $arActIpr["INFO"]['DESCRIPTION'] : $arActIpr["INFO"]['PREVIEW_TEXT']) . '</div>';
    }

    switch($arActIpr["PROPERTIES"]['TYPE']['VALUE_XML_ID']) {
        case "course":
            $url = "/mobile/university/learning/course.php?COURSE_ID=".$arActIpr["PROPERTIES"]["ACT_ID"]["VALUE"];
            break;
        case "test":
            $url = "/mobile/university/learning/course.php?COURSE_ID=".$arActIpr["PROPERTIES"]["ACT_ID"]["VALUE"];
            break;
        case "task":
            $url = "/company/personal/user/".$USER->GetID()."/tasks/task/view/".$arActIpr["PROPERTIES"]["ACT_ID"]["VALUE"]."/";
            break;
        case "library":
            $url = "/mobile/library/".$arActIpr["PROPERTIES"]["ACT_ID"]["VALUE"]."/";
            break;
        case "events":
            $url = "/mobile/calendar/view_event.php?event_id=".$arActIpr["PROPERTIES"]["EVENT_ID"]["VALUE"] . "&date_from=" . substr($arActIpr["PROPERTIES"]["DATE_TO"]["VALUE"], 0, 10);
            break;
        case "others":
            $url =  "/mobile/calendar/view_event.php?event_id=".$arActIpr["PROPERTIES"]["EVENT_ID"]["VALUE"] . "&date_from=" . substr($arActIpr["PROPERTIES"]["DATE_TO"]["VALUE"], 0, 10);
            break;
        case "rmactions":
            $url = "";
            break;
    }

    $html .='<div class="ithive_ipr_footer">';

    if (!empty($url)) {
        $html .= '<a href="' . $url . '" class="ithive_ipr_button">' . GetMessage("MY_EDUCATION_ACTION_BUTTON_" . $arActIpr["PROPERTIES"]['TYPE']['VALUE_XML_ID']) . '</a>';
    }

    if (!empty($arActIpr["PROPERTIES"]['DATE_TO']['VALUE'])) {
        $deadline = explode(' ',$arActIpr["PROPERTIES"]['DATE_TO']['VALUE'])[0];
        $html .= '<span class="ithive_ipr_deadline">'.GetMessage("MY_EDUCATION_ACTION_DEADLINE").':<br>
                        <span class="ithive_ipr_deadline_date">'.$deadline.'</span>
                    </span>';
    }

    $html .= '</div></div></div>';

    $arResult["ITEMS"][$arActIpr['ID']] = array(
        "FIELDS" => ["ITEM_HTML" => $html],
        "ONCLICK" => "",
        "DATA_ID" => "mobile-grid-item-".$arActIpr['ID']
    );
}
$arResult["NAV_PARAMS"] = $dbActIprs->getNavParams();
$arResult["FETCH_LIST_PARAMS"]["NAV_PARAMS"]["iNumPage"] = $dbActIprs->NavPageNomer;
$arResult["FETCH_LIST_PARAMS"]["NAV_PARAMS"]["NavPageCount"] = $dbActIprs->NavPageCount;
//}

$arResult["FIELDS"] = array("ITEM_HTML" => ["id" => "ITEM_HTML", "type" =>"HTML"]);


$arResult['FILTER_PRESETS'] = [
    'all' => GetMessage("MY_EDUCATION_FILTER_ALL"),
    'deadline' => GetMessage("MY_EDUCATION_FILTER_DEADLINE"),
    'tooday' => GetMessage("MY_EDUCATION_FILTER_TOODAY"),
    '7days' => GetMessage("MY_EDUCATION_FILTER_7DAYS"),
];


$this->IncludeComponentTemplate();