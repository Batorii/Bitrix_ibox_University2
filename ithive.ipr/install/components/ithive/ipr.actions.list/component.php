<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
use Bitrix\Main\Localization\Loc;
CModule::IncludeModule('ithive.ipr');
global $USER;

$arResult['USER_ID'] = ( $arParams['USER_ID']>0 ? $arParams['USER_ID'] : $USER->GetID());
$arActionsFiltered2 = [];
$date = new \DateTime();
$date->modify('-1 month');
$arResult['FILTER_ITEMS_TEMP'] = [];
if ($arParams['RECOMEND']) {
    $arResult['ACTIONS'] = [];
    $arResult['ACTIONS'] = \IPR\Action::getRecomends($arParams['USER_ID']);
    $arResult['FILTER_ITEMS_TEMP']['ALL'] = array(
        'ID' => 'ALL',
        'MENU_ID' => 'ku_recomends_filter_ALL',
        'NAME' => Loc::getMessage('IPR_CABINET_ACTIONS_FILTER_ALL'),
        'TITLE' => Loc::getMessage('IPR_CABINET_ACTIONS_FILTER_ALL'),
        'TEXT' => Loc::getMessage('IPR_CABINET_ACTIONS_FILTER_ALL'),
        'ON_CLICK' => 'setActionsRecomendsFilter("ALL", "' . $arParams['FILTER2'] . '");',
        'IS_ACTIVE' => (empty($arParams['FILTER']) || $arParams['FILTER'] == "ALL" ? true : false),
    );

    foreach ($arResult['ACTIONS'] as $key => $arActIpr) {
        $arActIpr['INFO'] = \IPR\Action::getActionInfo($arActIpr);
        $arResult['ACTIONS'][$key] = $arActIpr;
        $dateCreate = new DateTime($arActIpr['INFO']['DATE_CREATE']);
        if ($dateCreate >= $date) {
            $arResult['ACTIONS'][$key]['NEW'] = "Y";
        }
        $arResult['FILTER_ITEMS_TEMP'][$arActIpr["PROPERTIES"]['TYPE']['VALUE_XML_ID']] = array(
            'ID' => $arActIpr["PROPERTIES"]['TYPE']['VALUE_XML_ID'],
            'MENU_ID' => 'ku_recomends_filter_' . $arActIpr["PROPERTIES"]['TYPE']['VALUE_XML_ID'],
            'NAME' => Loc::getMessage('MY_EDUCATION_ACTION_' . $arActIpr["PROPERTIES"]['TYPE']['VALUE_XML_ID']),
            'TITLE' => Loc::getMessage('MY_EDUCATION_ACTION_' . $arActIpr["PROPERTIES"]['TYPE']['VALUE_XML_ID']),
            'TEXT' => Loc::getMessage('MY_EDUCATION_ACTION_' . $arActIpr["PROPERTIES"]['TYPE']['VALUE_XML_ID']),
            'ON_CLICK' => 'setActionsRecomendsFilter("' . $arActIpr["PROPERTIES"]['TYPE']['VALUE_XML_ID'] . '", "' . $arParams['FILTER2'] . '");',
            'IS_ACTIVE' => ($arParams['FILTER'] == $arActIpr["PROPERTIES"]['TYPE']['VALUE_XML_ID'] ? true : false),
        );
        

        if (!empty($arParams['FILTER']) && $arParams['FILTER'] != "ALL") {
            if ($arActIpr["PROPERTIES"]['TYPE']['VALUE_XML_ID'] != $arParams['FILTER']) {
                unset($arResult['ACTIONS'][$key]);
            }
        }
    }
} else {
    if (empty($arParams['USER_ID']))
        $arParams['USER_ID'] = $USER->GetID();

    $irpList = \IPR\Element::GetUserList($USER->GetID());
    $arIpr = \IPR\Element::GetByID($irpList['ID']);


    if (!empty($arIpr)) {
        $arResult['ACTIONS'] = [];
        $arResult['ACTIONS'] = \IPR\Action::getIprActionsList($arIpr['ID']);

        foreach ($arResult["ACTIONS"] as $arAction){
            if (isset($arAction['ACTIONS']) && is_array($arAction['ACTIONS'])){
                foreach ($arAction['ACTIONS'] as $otherAction){
                    $arResult["ACTIONS"][] = $otherAction;
                }
            }
        }
        foreach ($arResult["ACTIONS"] as $key => $arAction) {
            if (isset($arAction['ACTIONS']) && is_array($arAction['ACTIONS'])) {
                unset($arResult["ACTIONS"][$key]);
            }
        }

        $dateTooday = date("d.m.Y", time());
        $date7days = date("d.m.Y", strtotime('+7 days'));

        // Счётчики и фильтры
        $arResult['FILTER_ITEMS_TEMP']['ALL'] = array(
            'ID' => 'ALL',
            'MENU_ID' => 'ku_filter_ALL',
            'NAME' => Loc::getMessage('IPR_CABINET_ACTIONS_FILTER_ALL'),
            'TITLE' => Loc::getMessage('IPR_CABINET_ACTIONS_FILTER_ALL'),
            'TEXT' => Loc::getMessage('IPR_CABINET_ACTIONS_FILTER_ALL'),
            'ON_CLICK' => 'setActionsFilter("ALL", "' . $arParams['FILTER2'] . '");',
            'IS_ACTIVE' => empty($arParams['FILTER']) || $arParams['FILTER'] == "ALL" ? true : false,
        );

        foreach ($arResult['ACTIONS'] as $key => $arActIpr) {

            $arResult['FILTER_ITEMS_TEMP'][$arActIpr["PROPERTIES"]['TYPE']['VALUE_XML_ID']] = array(
                'ID' => $arActIpr["PROPERTIES"]['TYPE']['VALUE_XML_ID'],
                'MENU_ID' => 'ku_filter_' . $arActIpr["PROPERTIES"]['TYPE']['VALUE_XML_ID'],
                'NAME' => Loc::getMessage('MY_EDUCATION_ACTION_' . $arActIpr["PROPERTIES"]['TYPE']['VALUE_XML_ID']),
                'TITLE' => Loc::getMessage('MY_EDUCATION_ACTION_' . $arActIpr["PROPERTIES"]['TYPE']['VALUE_XML_ID']),
                'TEXT' => Loc::getMessage('MY_EDUCATION_ACTION_' . $arActIpr["PROPERTIES"]['TYPE']['VALUE_XML_ID']),
                'ON_CLICK' => 'setActionsFilter("' . $arActIpr["PROPERTIES"]['TYPE']['VALUE_XML_ID'] . '", "' . $arParams['FILTER2'] . '");',
                'IS_ACTIVE' => $arParams['FILTER'] == $arActIpr["PROPERTIES"]['TYPE']['VALUE_XML_ID'],
            );

            $dateCreate = new DateTime($arActIpr['INFO']['DATE_CREATE']);
            if ($dateCreate >= $date) {
                $arResult['ACTIONS'][$key]['NEW'] = "Y";
            }

            $arResult['COUNTERS']['ALL']++;

            if ( (strtotime($arActIpr["PROPERTIES"]['DATE_TO']['VALUE']) < time()) && !empty($arActIpr["PROPERTIES"]['DATE_TO']['VALUE'])) {
                $arResult['COUNTERS']['deadline']++;
                if ($arParams['FILTER2'] == "deadline" && (empty($arParams['FILTER']) || $arParams['FILTER'] == "ALL" || $arParams['FILTER'] == $arActIpr["PROPERTIES"]['TYPE']['VALUE_XML_ID'])) {
                    $arActionsFiltered2[] = $arActIpr;
                    $arResult['ACTIONS'][$key]["status_".$arParams['FILTER2']] = 1;
                }
            }

            if (strtotime($arActIpr["PROPERTIES"]['DATE_TO']['VALUE']) == strtotime($dateTooday) && !empty($arActIpr["PROPERTIES"]['DATE_TO']['VALUE'])) {
                $arResult['COUNTERS']['tooday']++;
                if ($arParams['FILTER2'] == "tooday" && (empty($arParams['FILTER']) || $arParams['FILTER'] == "ALL" || $arParams['FILTER'] == $arActIpr["PROPERTIES"]['TYPE']['VALUE_XML_ID'])) {
                    $arActionsFiltered2[] = $arActIpr;
                }
            }
            if ( (strtotime($arActIpr["PROPERTIES"]['DATE_TO']['VALUE']) >= strtotime($dateTooday)) && (strtotime($arActIpr["PROPERTIES"]['DATE_TO']['VALUE']) <= strtotime($date7days)) && !empty($arActIpr["PROPERTIES"]['DATE_TO']['VALUE']) ) {
                $arResult['COUNTERS']['7days']++;
                if ($arParams['FILTER2'] == "7days" && (empty($arParams['FILTER']) || $arParams['FILTER'] == "ALL" || $arParams['FILTER'] == $arActIpr["PROPERTIES"]['TYPE']['VALUE_XML_ID'])) {
                    $arActionsFiltered2[] = $arActIpr;
                }
            }

            if (!empty($arParams['FILTER']) && $arParams['FILTER'] != "ALL") {
                if ($arActIpr["PROPERTIES"]['TYPE']['VALUE_XML_ID'] != $arParams['FILTER']) {
                    unset($arResult['ACTIONS'][$key]);
                }
            }
        }

        /**
         * callback функция для сравнения элементов
         * @param $a
         * @param $b
         * @return int
         */
        function cmp($a, $b) {
            if ($a["PROPERTIES"]["DATE_TO"]["VALUE"] == $b["PROPERTIES"]["DATE_TO"]["VALUE"]) {
                return 0;
            }

            return (strtotime($a["PROPERTIES"]["DATE_TO"]["VALUE"]) < strtotime($b["PROPERTIES"]["DATE_TO"]["VALUE"])) ? -1 : 1;
        }

        //Сортировка списка действий ИПР по планируемой дате завершения
        usort($arResult['ACTIONS'], "cmp");
    }

    if (!empty($arParams['FILTER2']) && $arParams['FILTER2'] != "ALL") {
        $arResult['SHOW_ALL_BUTTON'] = true;
    }

    if (!empty($arParams['FILTER2']) && $arParams['FILTER2'] == "deadline") {
        $arResult['SHOW_DEADLINE'] = true;
    }

    if (!empty($arParams['FILTER2']) && $arParams['FILTER2'] == "tooday") {
        $arResult['SHOW_TOODAY'] = true;
    }

    if (!empty($arParams['FILTER2']) && $arParams['FILTER2'] == "7days") {
        $arResult['SHOW_7DAYS'] = true;
    }

    $filterCompList = array();
    foreach ($arActionsFiltered2 as $item){
        $filterCompList[] = $item["ID"];
    }

    if (!empty($filterCompList)){
        foreach ($arResult["ACTIONS"] as $key => $item){
            if (!in_array($item["ID"], $filterCompList)) {
                unset($arResult["ACTIONS"][$key]);
            }
        }
    }

    if (empty($filterCompList) && !empty($arParams['FILTER2'])){
        if ($arParams['FILTER2'] != "ALL"){
            foreach ($arResult["ACTIONS"] as $key => $item){
                unset($arResult["ACTIONS"][$key]);
            }
        }
    }
}

foreach ($arResult['FILTER_ITEMS_TEMP'] as $arFltr) {
    $arResult['FILTER_ITEMS'][] = $arFltr;
}

$this->IncludeComponentTemplate();