<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();

use \Bitrix\Main\Config\Option;
use \Bitrix\Main\Loader;

global $USER;
// get date in 5 work days
$calendarOptions = Option::getForModule('calendar');

$weekHolidays = explode('|',$calendarOptions['week_holidays']);
$weekArr = [
    'MO' => '1',
    'TU' => '2',
    'WE' => '3',
    'TH' => '4',
    'FR' => '5',
    'SA' => '6',
    'SU' => '0'
];
$yearHolidays = explode(',', $calendarOptions['year_holidays']);
foreach ($yearHolidays as $i => $holiday) {
    $holidayArr = explode('.', $holiday);
    $day = $holidayArr[0];
    $month = $holidayArr[1];
    if (strlen($day) < 2) {
        $day = '0' . $day;
    }
    if (strlen($month) < 2) {
        $month = '0' . $month;
    }
    $yearHolidays[$i] = implode('.', [$day, $month]);
}
$daysOff = [];
foreach ($weekHolidays as $weekend) {
    $daysOff[] = $weekArr[$weekend];
}

$curDate = date('d.m.Y');
$counter = 5;
while ($counter) {
    $newDate = date('d.m.Y', strtotime("+1 day", strtotime($curDate)));
    $curDate = $newDate;
    $curDay = date('w', strtotime($curDate));
    if (!in_array($curDay, $daysOff) && !in_array(date('d.m', strtotime($curDate)), $yearHolidays)) {
        $counter--;
    }
}

if (!Loader::IncludeModule("learning"))
    return;

$arResult['NAME'] = '';
$rsCourse = CCourse::GetById($arParams['ID']);
if ($course = $rsCourse->Fetch()) {
    $arResult['NAME'] = $course['NAME'];
}

$arResult['NEW_DATE'] = $curDate;
$arResult['NEW_DATE_TIMESTAMP'] = strtotime($curDate) * 1000;
$arResult['HOLIDAY'] = $yearHolidays;
$arResult['WEEKEND'] = $weekHolidays;
$arResult['WEEKEND_NUM'] = $daysOff;
$arResult['USER_ID'] = $USER->GetID();
$this->IncludeComponentTemplate();