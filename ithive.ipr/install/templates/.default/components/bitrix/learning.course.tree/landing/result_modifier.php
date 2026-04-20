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
use \Bitrix\Landing\Landing;
use IPR\TestAttemptTable;

$request = Context::getCurrent()->getRequest();
$arRequest = Context::getCurrent()->getRequest()->toArray();
$uriPage = $request->getRequestedPage();

Landing::setPreviewMode(false);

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

# Add review
$arResult['ITEMS'][] = [
    'NAME' => Loc::getMessage("LABEL_RATING"),
    'URL' => 'course/' . $arParams['COURSE_ID'] . '/?RATING=Y',
    'DEPTH_LEVEL' => 1,
    'TYPE' => "RA",
    'SELECTED' => $arRequest['RATING'] === 'Y'
];

//TOTO fix selected tree
foreach ($arResult['ITEMS'] as $key => $arItem) {
    if (stripos($uriPage, $arItem["URL"]) !== false){
        $arResult['ITEMS'][$key]["SELECTED"] = true;
        if($arItem["CHAPTER_ID"]){
            foreach ($arResult['ITEMS'] as $l1 => $arIteml1) {
                if($arIteml1["LESSON_ID"] == $arItem["CHAPTER_ID"]){
                    $arResult['ITEMS'][$l1]["CHAPTER_OPEN"] = true;
                    $arResult['ITEMS'][$key]["CHAPTER_OPEN"] = true;
                    if($arIteml1["CHAPTER_ID"]) {
                        foreach ($arResult['ITEMS'] as $l2 => $arItemL2) {
                            if ($arItemL2["LESSON_ID"] == $arIteml1["CHAPTER_ID"]) {
                                $arResult['ITEMS'][$l2]["CHAPTER_OPEN"] = true;
                                if($arItemL2["CHAPTER_ID"]) {
                                    foreach ($arResult['ITEMS'] as $l3 => $arItemL3) {
                                        if ($arItemL3["LESSON_ID"] == $arItemL2["CHAPTER_ID"]) {
                                            $arResult['ITEMS'][$l3]["CHAPTER_OPEN"] = true;
                                        }
                                    }
                                }
                            }
                        }
                    }
                }
            }
        }else{
            foreach ($arResult['ITEMS'] as $l1 => $arIteml1) {
                if($arIteml1["CHAPTER_ID"] && $arIteml1["CHAPTER_ID"] == $arItem["LESSON_ID"]){
                    $arResult['ITEMS'][$key]["CHAPTER_OPEN"] = true;
                }
            }
        }
    }
}
$arResult['CHAPTER_IDS_SELECTED'] = [];
//region get CHAPTER_ID
foreach ($arResult['ITEMS'] as $index => $arItem){
    if($arItem["TYPE"] === 'LE' && $arItem["SELECTED"] === true && $arItem["CHAPTER_ID"]){
        $arResult['CHAPTER_IDS_SELECTED'][] = $arItem["CHAPTER_ID"];
    }
}
if(!empty($arResult['CHAPTER_IDS_SELECTED'])){
    foreach ($arResult['ITEMS'] as $index => $arItem){
        if($arItem["TYPE"] === 'CH' && in_array($arItem["ID"], $arResult['CHAPTER_IDS_SELECTED']) && $arItem["CHAPTER_ID"]){
            $arResult['CHAPTER_IDS_SELECTED'][] = $arItem["CHAPTER_ID"];
        }
    }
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