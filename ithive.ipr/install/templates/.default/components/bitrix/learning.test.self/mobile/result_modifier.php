<?php
if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) {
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
use IPR\QuestionTable;
use IPR\AnswerTable;

if (Loader::includeModule('ithive.ipr')) {

    $questionListId = [];
    foreach ($arResult['QUESTIONS'] as $question)
    {
        $questionListId[] = $question['ID'];
    }

    $questionCustomTypeList = [];
    $res = QuestionTable::getList([
        'filter' => [
            'QUESTION_ID' => $questionListId
        ]
    ]);
    while ($row = $res->fetch())
    {
        $questionCustomTypeList[$row['QUESTION_ID']] = $row['QUESTION_TYPE'];
    }

    $ipr = new IthiveiprInclude;
    $arResult['CUSTOM_TYPE_LIST'] = [
        'IMAGE' => $ipr::$QUESTION_TYPE_IMAGE,
        'MATCH_TEXT' => $ipr::$QUESTION_TYPE_MATCH_TEXT,
        'MATCH_IMAGE' => $ipr::$QUESTION_TYPE_MATCH_IMAGE
    ];
    foreach ($arResult['QUESTIONS'] as $index => &$question)
    {
        if (array_key_exists($question['ID'], $questionCustomTypeList)) {
            $arResult['QUESTIONS'][$index]['CUSTOM_TYPE'] = $questionCustomTypeList[$question['ID']];

            $answerListId = [];
            foreach ($question['ANSWERS'] as $answer)
            {
                $answerListId[] = $answer['ID'];
            }

            $additionalAnswerDataList = [];
            $res = AnswerTable::getList([
                'filter' => [
                    'ANSWER_ID' => $answerListId
                ]
            ]);
            while ($row = $res->fetch())
            {
                $additionalAnswerDataList[$row['ANSWER_ID']] = $row;
            }

            foreach ($question['ANSWERS'] as &$answer)
            {
                switch ($arResult['QUESTIONS'][$index]['CUSTOM_TYPE'])
                {
                    case $ipr::$QUESTION_TYPE_IMAGE:
                        $answer['IMAGE'] = CFile::GetFileArray($additionalAnswerDataList[$answer['ID']]['FILE_ONE_ID'])['SRC'];
                        break;
                    case $ipr::$QUESTION_TYPE_MATCH_TEXT:
                        $answer['ANSWER_ORIGINAL'] = $answer['ANSWER'];
                        $answer['ANSWER'] = $additionalAnswerDataList[$answer['ID']]['DESC_INPUT'];
                        break;
                    case $ipr::$QUESTION_TYPE_MATCH_IMAGE:
                        $answer['IMAGE'] = CFile::GetFileArray($additionalAnswerDataList[$answer['ID']]['FILE_TWO_ID'])['SRC'];
                        break;
                }
            }
            unset($answer);
        }

        // Randomize answers in layout (except questions with type $ipr::$QUESTION_TYPE_MATCH_TEXT)
        if ($question['CUSTOM_TYPE'] !== $ipr::$QUESTION_TYPE_MATCH_TEXT) {
            shuffle($question['ANSWERS']);
        } else {
            usort($question['ANSWERS'], static function ($a, $b){
                return $a['SORT'] <=> $b['SORT'];
            });
        }

    }
}
