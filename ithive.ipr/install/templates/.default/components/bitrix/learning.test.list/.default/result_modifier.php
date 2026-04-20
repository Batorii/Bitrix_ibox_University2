<?php

if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) {
    die();
}

use \IPR\IthiveTestTable;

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

$arResult['TESTS_TITLE'] = '';

if (\Bitrix\Main\Loader::includeModule('ithive.ipr')) {
    global $USER;

    $lessonTests = [];
    $lessonIds = [];

    $res = IthiveTestTable::getList(['filter' => ['!LEARNING_ID' => false], 'select' => ['TEST_ID', 'LEARNING_ID']]);
    while ($arRes = $res->fetch()) {
        $lessonTests[] = [
            'TEST_ID' => $arRes['TEST_ID'],
            'LESSON_ID' => $arRes['LEARNING_ID']
        ];
    }

    if (isset($_REQUEST['LESSON_ID'])) {
        $lessonIds[] = (int)$_REQUEST['LESSON_ID'];
    }

    if (isset($_REQUEST['CHAPTER_ID'])) {
        $courseId = (int)$_REQUEST['COURSE_ID'];
        $chapterId = (int)$_REQUEST['CHAPTER_ID'];

        $lessonIds[] =  $chapterId = (int)$_REQUEST['CHAPTER_ID'];

    }

    foreach ($lessonIds as $lessonId) {
        foreach ($arResult['TESTS'] as $key => $test) {
            if (isset($_REQUEST['CUSTOM_TESTS_LIST']) && $_REQUEST['CUSTOM_TESTS_LIST'] === 'Y') {
                $delete = true;

                foreach ($lessonTests as $testData) {
                    if (in_array($testData['LESSON_ID'], $lessonIds)) {
                        if ($test['ID'] == $testData['TEST_ID']) {
                            $delete = false;
                        }
                    }
                }

                if ($delete) {
                    unset($arResult['TESTS'][$key]);
                } else {
                    $rsAttempt = \CTestAttempt::GetList(
                        [],
                        [
                            "TEST_ID" => $arResult['TESTS'][$key]['ID'],
                            "COMPLETED" => "Y",
                            "STUDENT_ID" => $USER->GetID()
                        ],
                        ['*']
                    );
                    if ($attempt = $rsAttempt->fetch()) {
                        $arResult['TESTS'][$key]['COMPLETED'] = true;
                    } else {
                        $arResult['TESTS'][$key]['COMPLETED'] = false;
                    }
                }
            } else {
                foreach ($lessonTests as $testData) {
                    if ($test['ID'] == $testData['TEST_ID']) {
                        unset($arResult['TESTS'][$key]);
                    }
                }
            }
        }

        if (!$arResult['TESTS_TITLE']) {
            $lessonRes = \CLearnLesson::GetList([], ['LESSON_ID' => $lessonId], ['NAME']);
            if ($arRes = $lessonRes->fetch()) {
                $arResult['TESTS_TITLE'] = $arRes['NAME']. ' - '.GetMessage('TESTS_CAPTION');
            }
        }
    }

    if (isset($_REQUEST['TEST_LIST']) && $_REQUEST['TEST_LIST'] === 'Y') {
        foreach ($arResult['TESTS'] as $key => $test) {
            foreach ($lessonTests as $testData) {
                if ($test['ID'] == $testData['TEST_ID'] && (int)$testData['LESSON_ID'] != (int)$arParams['COURSE_ID']) {
                    unset($arResult['TESTS'][$key]);
                }
            }
        }
    }
}
