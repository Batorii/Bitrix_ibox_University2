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

use Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;

use IPR\API\Course\Course;

$arResult['CERTIFICATE_SUCCESS'] = false;
$arResult['LAST_LESSON_LINK'] = false;
$arResult['CERT_FILE'] = array();

$rsCertificate = CCertification::GetList(
    array('ID' => 'DESC'),
    array(
        'STUDENT_ID'=> $USER->GetID(),
        'ACTIVE' => 'Y',
        'COURSE_ID' => $arResult['COURSE']['COURSE_ID']
    )
);

if ($arCertificate = $rsCertificate->GetNext()) {
    $arResult['CERTIFICATE_SUCCESS'] = true;
}

if (!$arResult['CERTIFICATE_SUCCESS']) {
    $rsUser = CUser::GetList($by, $order,
        array(
            'ID' => $USER->GetID(),
        ),
        array(
            'SELECT' => array(
                'UF_LAST_LESSONS',
            )
        )
    );

    if ($arUser = $rsUser->Fetch()) {
        $lastLessons = unserialize($arUser['UF_LAST_LESSONS']);

        if (isset($lastLessons[$arResult['COURSE']['COURSE_ID']])) {
            $arResult['LAST_LESSON_LINK'] = '/university/learning/course.php?COURSE_ID='.$arResult['COURSE']['COURSE_ID'].'&LESSON_ID='.$lastLessons[$arResult['COURSE']['COURSE_ID']];
        }
    }
}

foreach ($arResult["ITEMS"] as &$arItem) {
    if (isset($_REQUEST["SELF_TEST_ID"]) && (int)$_REQUEST["SELF_TEST_ID"] > 0) {
        if ($_REQUEST["SELF_TEST_ID"] == $arItem["LESSON_ID"]) {
            $arItem["SELECTED"] = 1;
        }
    }
}
unset($arItem);

if (Loader::includeModule('ithive.ipr')) {
    $arResult['ITEMS'] = Course::getCourseTree(
        $arParams['COURSE_ID'],
        $arResult['ITEMS'],
        $arParams['TEST_DETAIL_TEMPLATE']
    );
}

$arResult["ITEMS"][] = [
    'NAME' => Loc::getMessage('REVIEW'),
    'URL' => '/mobile/university/learning/course_review_add.php?COURSE_ID='.$arResult['COURSE']['ID'],
    'TYPE' => 'RE',
    'SELECTED' => 0,
    'DEPTH_LEVEL' => 1
];


$arResult["ITEMS"] = array_values($arResult["ITEMS"]);
