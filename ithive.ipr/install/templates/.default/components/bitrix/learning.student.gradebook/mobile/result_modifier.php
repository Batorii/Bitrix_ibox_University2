<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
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
use Bitrix\Main\Context;

// Get current COURSE_ID
$request = Context::getCurrent()->getRequest()->toArray();
if ((int)$request['COURSE_ID'] > 0) {
    $arResult['COURSE_ID'] = (int)$request['COURSE_ID'];
} else {
    $arResult['COURSE_ID'] = 0;
}

// Get component mode and get test id
if (array_key_exists('FOR_TEST_ID', $request)) {
    $arResult['MODE'] = 'TEST_ATTEMPTS';
    $arResult['ATTEMPTS_TEST_ID'] = $request['FOR_TEST_ID'];
} else {
    $arResult['MODE'] = 'TESTS_RESULTS';
}

// Remove records where record COURSE_ID not equal current COURSE_ID
foreach ($arResult['RECORDS'] as $index => $record)
{
    if ($arResult['COURSE_ID'] !== (int)$record['COURSE_ID']) {
        unset($arResult['RECORDS'][$index]);
    }
}
