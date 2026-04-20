<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) {
    die();
}
/** @var array $arParams */
/** @var array $arResult */
/** @global CMain $APPLICATION */
/** @global CUser $USER */
/** @global CDatabase $DB */
/** @var CBitrixComponentTemplate $this */
/** @var string $templateName */
/** @var string $templateFile */
/** @var string $templateFolder */
/** @var string $componentPath */
/** @var CBitrixComponent $component */

use Bitrix\Main\Engine\CurrentUser;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Loader;
use Bitrix\Main\Context;
use Bitrix\Main\Config\Option;
use IPR\API\Course\Course;
use \IPR\Controller\LearningLanding;
use IPR\TestAttemptTable;

$request = Context::getCurrent()->getRequest()->toArray();

if (Loader::includeModule('ithive.ipr')) {
    $arResult['ITEMS'] = Course::getCourseTree(
        $arParams['COURSE_ID'],
        $arResult['ITEMS'],
        $arParams['TEST_DETAIL_TEMPLATE']
    );

}

//region check is Landing or not
if($siteID = LearningLanding::isLandingCourse($arResult["COURSE"]["ID"])){
    LearningLanding::getLandingsPath($arResult['ITEMS'], $arResult["COURSE"]["ID"], $siteID);
}
//endregion

for ($i = 0; $i < count($arResult['ITEMS'])-1; $i++) {
    for ($j = 0; $j < count($arResult['ITEMS']) - $i - 1; $j++) {
        if ($arResult['ITEMS'][$j]['TYPE'] === 'TE') {
            if ($arResult['ITEMS'][$j]['DEPTH_LEVEL'] < $arResult['ITEMS'][$j+1]['DEPTH_LEVEL']) {
                $tmp = $arResult['ITEMS'][$j+1];
                $arResult['ITEMS'][$j+1] = $arResult['ITEMS'][$j];
                $arResult['ITEMS'][$j] = $tmp;
            }
        }
    }
}

# Add review
$arResult['ITEMS'][] = [
    'NAME' => Loc::getMessage("LABEL_RATING"),
    'URL' => ($siteID)?'/university/learning/course/' . $arParams['COURSE_ID'] . '/?RATING=Y':'/university/learning/course.php?COURSE_ID=' . $arParams['COURSE_ID'] . '&RATING=Y',
    'DEPTH_LEVEL' => 1,
    'TYPE' => "RA",
    'SELECTED' => $request['RATING'] === 'Y'
];

# icons color
$testsIds = [];
foreach ($arResult['ITEMS'] as $arItem) {
    if ($arItem['TYPE'] === 'TE') {
        $testsIds[] = $arItem['ID'];
    }
}
$userId = CurrentUser::get()->getId();
$res = TestAttemptTable::getList([
    'select' => [
        'TEST_ID', 'COMPLETED', 'SCORE', 'MAX_SCORE'
    ],
    'filter' => [
        'TEST_ID' => $testsIds,
        'STUDENT_ID' => $userId
    ]
]);
$completed = [];
$count = [];
while ($row = $res->fetch())
{
    $count[$row['TEST_ID']]++;
    if ($row['COMPLETED'] === 'Y') {
        $completed[$row['TEST_ID']] = 'Y';
    }
    if ($row['COMPLETED'] === 'N' && $completed[$row['TEST_ID']] === 'Y') {
        continue;
    }
    if ($row['COMPLETED'] === 'N' && $completed[$row['TEST_ID']] !== 'Y') {
        $completed[$row['TEST_ID']] = 'N';
    }
}

foreach ($arResult['ITEMS'] as $key => $arItem) {
    if ($arItem['TYPE'] === 'TE') {
        if ($count[$arItem['ID']] && $completed[$arItem['ID']]==='N') {
            $arResult['ITEMS'][$key]['INCOMPLETED'] = 'Y';
        }
    }
}