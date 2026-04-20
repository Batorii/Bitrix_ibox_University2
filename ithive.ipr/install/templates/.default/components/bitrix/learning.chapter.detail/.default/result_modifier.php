<?php

if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) {
    die();
}

use Bitrix\Main\Loader;

use IPR\API\Course\Course;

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

$arResult['CONTENTS'][] = [
    'ID' => $arParams['CHAPTER_ID'],
    'LESSON_ID' => $arParams['CHAPTER_ID'],
    'TYPE' => 'CH',
    '#LESSON_PATH' => $arParams['LESSON_PATH']
];

if (Loader::includeModule('ithive.ipr')) {
    $arResult['CONTENTS'] = Course::getCourseTree(
        $arParams['COURSE_ID'],
        $arResult['CONTENTS'],
        $arParams['DETAIL_TEST_TEMPLATE']
    );
}

foreach ($arResult['CONTENTS'] as $i => $item) {
    if (!$item['NAME']) {
        unset($arResult['CONTENTS'][$i]);
    }
}

