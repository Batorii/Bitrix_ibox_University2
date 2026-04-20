<?php

/** @var array $arParams */

use Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;
use Bitrix\Forum\TopicTable;
use Bitrix\Forum\MessageTable;
use IPR\CourcesRatingTable;

Loader::includeModule("learning");
Loader::includeModule("iblock");
Loader::includeModule("forum");

if (empty($arResult["COURSE"])) return;

// region Entities counting

$arResult["CHAPTER_COUNT"] = 0;
$arResult["LESSONS_COUNT"] = 0;
$arResult["TESTS_COUNT"] = 0;

$lessons = CLearnLesson::GetTree($arResult["COURSE"]["LESSON_ID"])->GetTreeAsList();
foreach ($lessons as $lesson) {
    if ($lesson["CHILDS_CNT"] > 0) {
        $arResult["CHAPTER_COUNT"]++;
    } else {
        $arResult["LESSONS_COUNT"]++;
    }
}

$courseTests = CTest::GetList([], ["COURSE_ID" => $arResult["COURSE"]["COURSE_ID"]]);
$arResult["TESTS_COUNT"] = $courseTests->SelectedRowsCount();

// endregion

// region Get course properties

$arResult["COURSE_PROPERTY"] = CLearnLesson::GetList([], ["LESSON_ID" => $arResult["COURSE"]["LESSON_ID"]], ["LESSON_ID", "UF_*"])->fetch();
$arResult["COURSE_TIME"] = \IPR\API\Course\Course::convertMinutesToHoursAndMinutes($arResult["COURSE_PROPERTY"]["UF_ITHIVE_IPR_COURSE_TIME"] * 60);

if (!empty($arResult["COURSE_PROPERTY"]["UF_CATEGORY"])) {
    $userFieldCategoryId = \Bitrix\Main\UserFieldTable::getList([
        "select" => ["ID"],
        "filter" => ["ENTITY_ID" => "LEARNING_LESSONS", "FIELD_NAME" => "UF_CATEGORY"]
    ])->fetch()["ID"];
    $categories = CUserFieldEnum::GetList([], ["USER_FIELD_ID" => $userFieldCategoryId]);
    while ($category = $categories->fetch()) {
        $arResult["CATEGORIES"][$category["ID"]] = $category;
    }
}

// endregion

// region Get course required for competencies
$competenciesForCourse = CIBlockElement::GetList(
    [],
    [
        "IBLOCK_ID" => \Bitrix\Main\Config\Option::get("ithive.ipr", "ipr_iblock_competenties"),
        "PROPERTY_REQ_COUR" => $arResult["COURSE"]["COURSE_ID"]
    ],
    false,
    false,
    ["ID", "IBLOCK_ID", "NAME"]
);
while ($competency = $competenciesForCourse->fetch()) {
    $competency["LINK"] = "<a target='_blank' href='/university/competenties/{$competency["ID"]}/'>{$competency["NAME"]}</a>";
    $arResult["COMPETENCIES"][$competency["ID"]] = $competency;
}

if ($arResult["COMPETENCIES"]) {
    $competenciesForCourse = CIBlockElement::GetList(
        [],
        [
            "IBLOCK_ID" => \Bitrix\Main\Config\Option::get("ithive.ipr", "ipr_program_templates"),
            "PROPERTY_COMPETENCIES" => array_keys($arResult["COMPETENCIES"])
        ],
        false,
        false,
        ["ID", "IBLOCK_ID", "NAME"]
    );
    while ($competency = $competenciesForCourse->fetch()) {
        $arResult["PROGRAM_TEMPLATES"][] = $competency;
    }
}
// endregion

// region Get ratting data
$arResult['RATTING']['COUNT'] = 0;
$arResult['RATTING']['AVERAGE'] = 0;
$arResult['RATTING']['RATTING_COUNT_WORD'] = '';
$res = CourcesRatingTable::getList([
    'filter' => [
        'COURSE_ID' => $arParams['COURSE_ID']
    ],
    'select' => [
        'ID',
        'SCORE'
    ]
]);
while ($row = $res->fetch())
{
    $arResult['RATTING']['COUNT']++;
    $arResult['RATTING']['AVERAGE'] += $row['SCORE'];
}
if ($arResult['RATTING']['COUNT']) {
    $arResult['RATTING']['AVERAGE'] = round($arResult['RATTING']['AVERAGE']/$arResult['RATTING']['COUNT'], 2);
}
$n = $arResult['RATTING']['COUNT'] % 100;
$n1 = $n % 10;
if ($n > 10 && $n < 20) {
    $arResult['RATTING']['RATTING_COUNT_WORD'] = Loc::getMessage('RATTING_COUNT_3');
}
if ($n1 > 1 && $n1 < 5) {
     $arResult['RATTING']['RATTING_COUNT_WORD'] = Loc::getMessage('RATTING_COUNT_2');
}
if ($n1 == 1) {
     $arResult['RATTING']['RATTING_COUNT_WORD'] = Loc::getMessage('RATTING_COUNT_1');
}
if ($arResult['RATTING']['RATTING_COUNT_WORD'] === '') {
    $arResult['RATTING']['RATTING_COUNT_WORD'] = Loc::getMessage('RATTING_COUNT_3');
}
// endregion

// region Get review data
$topicId = TopicTable::getList(['filter' => ['XML_ID' => 'COURSE_'.$arResult['COURSE']['ID']],'select' => ['ID']])->fetch()['ID'];
$arResult['REVIEWS_COUNT'] = MessageTable::getList(['filter' => ['TOPIC_ID' => $topicId]])->getSelectedRowsCount();
// endregion

if (isset($arResult["COURSE"]["~DETAIL_TEXT"]) && $arResult["COURSE"]["DETAIL_TEXT_TYPE"] === 'text') {
    $arResult["COURSE"]["~DETAIL_TEXT"] = (new \CTextParser())->convertText($arResult["COURSE"]["~DETAIL_TEXT"]);
}