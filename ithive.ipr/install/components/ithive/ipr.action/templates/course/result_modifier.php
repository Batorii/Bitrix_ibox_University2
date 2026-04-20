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

use IPR\TestTable;

// Get courses list id
$coursesListId = [];
foreach ($arParams['COMPETENCY']['ACTIONS']['course'] as $course) {
    $coursesListId[$course['PROPERTIES']['ACT_ID']['VALUE']] = [];
}

// Get tests and courses relations
$res = TestTable::getList([
    'select' => [
        'ID',
        'COURSE_ID'
    ],
    'filter' => [
        'COURSE_ID' => array_keys($coursesListId),
        'ACTIVE' => 'Y'
    ],
]);

while ($row = $res->fetch())
{
    $coursesListId[$row['COURSE_ID']][$row['ID']] = (int)$row['ID'];
}

// Get tests action for IPR
$iprActionsTestsListId = [];
foreach ($arParams['COMPETENCY']['ACTIONS']['test'] as $test) {
    $iprActionsTestsListId[] = (int)$test['PROPERTIES']['ACT_ID']['VALUE'];
}


// Set course can manually be completed or not
$courseManuallyCompletedBlockList = [];
foreach ($coursesListId as $courseId => $testListId) {
    foreach ($testListId as $testId) {
        if (in_array($testId, $iprActionsTestsListId, true)) {
            $courseManuallyCompletedBlockList[$courseId] = true;
        }
        $arResult['COURSE_COUNT_TESTS_TOTAL'][$courseId]++;
    }
}
$arResult['COURSE_HAVE_TEST_LIST'] = $courseManuallyCompletedBlockList;
