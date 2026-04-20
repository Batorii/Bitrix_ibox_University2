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

use IPR\TestAttemptTable;
use IPR\IthiveTestTable;

$userAttemptsWithTestInfo = TestAttemptTable::getUserAttemptsWithTestInfo($arParams['COURSE_ID']);
$testIdList = [];
/**
 * Start: Get message button for test
 */
foreach ($arResult['TESTS'] as $index => &$testData)
{
    $testIdList[] = $testData['ID'];
    $testData['BUTTON_MESSAGE_TYPE'] = '';
    if (count($userAttemptsWithTestInfo[$testData['ID']]['ATTEMPTS']) && $testData['ATTEMPT'] === false) {
        $testData['BUTTON_MESSAGE_TYPE'] = 'LEARNING_BTN_REPLY';
    }
    if ($testData['ATTEMPT']) {
        $testData['BUTTON_MESSAGE_TYPE'] = 'LEARNING_BTN_CONTINUE';
    }
    if ($testData['BUTTON_MESSAGE_TYPE'] === '') {
        $testData['BUTTON_MESSAGE_TYPE'] = 'LEARNING_BTN_START';
    }
}
unset($testData);
/**
 * End: Get message button for test
 */

/**
 * Start: remove test which have lesson relation
 */
$testInLessonIdList = [];
$courseTestListId = [];
$res = IthiveTestTable::getList([
    'select' => [
        'TEST_ID',
        'LEARNING_ID'
    ],
    'filter' => [
        'TEST_ID' => $testIdList,
        '!=LEARNING_ID' => false
    ]
]);
while ($row = $res->fetch())
{
    $testInLessonIdList[] = $row['TEST_ID'];
    if ((int)$row['LEARNING_ID'] === (int)$arParams['COURSE_ID']) {
        $courseTestListId[] = $row['TEST_ID'];
    }
}
foreach ($arResult['TESTS'] as $index => $testData)
{
    if (in_array($testData['ID'], $testInLessonIdList, true) && !in_array($testData['ID'], $courseTestListId, true)) {
        unset($arResult['TESTS'][$index]);
    }
}
/**
 * End: remove test which have lesson relation
 */
