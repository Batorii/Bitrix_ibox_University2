<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>
<?php
use Bitrix\Main\Localization\Loc;

$APPLICATION->SetPageProperty('BodyClass',  'pagetitle-toolbar-field-view');

if (!empty(["RECORDS"])){

    $strQuickInfoPrefix = $strQuickInfoPrefix = '';
    $listTestResults = [];
    foreach ($arResult["RECORDS"] as $arGradebook) {
        if (($arGradebook['APPROVED'] === 'N') && ($arGradebook["COMPLETED"] != "Y")) {
            $strQuickInfoPrefix = ' <span href="javascript:void(0);" 
			style="text-decoration:none; border-bottom:1px dashed blue;"
			title="'
                . Loc::getMessage('LEARNING_TEST_CHECKED_MANUALLY_SO_NOT_ALL_RESULTS_CAN_BE_ACTUAL')
                . '">';

            $strQuickInfoPostfix = '</span>';
        }

        $profileCourse = '<a target="_blank" href="' . $arGradebook["COURSE_DETAIL_URL"] . '">' . $arGradebook["COURSE_NAME"] . '</a>';
        $profileTest = $arGradebook["TEST_NAME"];
        $profileLastScore = $strQuickInfoPrefix . $arResult['LAST_TEST_INFO'][$arGradebook['TEST_ID']]['LAST_SCORE'] . $strQuickInfoPostfix;
        if ($arResult['LAST_TEST_INFO'][$arGradebook['TEST_ID']]['LAST_COMPLETED'] === 'Y') {
            $profileLastResult = Loc::getMessage("LEARNING_PROFILE_YES");
        } else {
            $profileLastResult = $strQuickInfoPrefix . Loc::getMessage("LEARNING_PROFILE_NO") . $strQuickInfoPostfix;
        }
        $profileBestScore = $arGradebook["RESULT"] . (intval($arGradebook["MAX_RESULT"]) > 0 ? " / " . intval($arGradebook["MAX_RESULT"]) : "");
        if ($arGradebook["COMPLETED"] == "Y") {
            $profileResult = Loc::getMessage("LEARNING_PROFILE_YES");
        } else {
            $profileResult = $strQuickInfoPrefix . Loc::getMessage("LEARNING_PROFILE_NO") . $strQuickInfoPostfix;
        }

        $profileAttempts = '<a target="_blank" title="' . Loc::getMessage("LEARNING_PROFILE_TEST_DETAIL") . '" href="' . $arGradebook["ATTEMPT_DETAIL_URL"] . '">' . $arGradebook["ATTEMPTS"] . '</a>';
        if ($arGradebook["ATTEMPT_LIMIT"] > 0) {
            $profileAttempts .= "&nbsp;/&nbsp;" . $arGradebook["ATTEMPT_LIMIT"];
        }

        $profileAction = '<a target="_blank" href="' . $arGradebook["TEST_DETAIL_URL"] . '">' . Loc::getMessage("LEARNING_PROFILE_TRY") . '</a>';
        $listTestResults[] = [
            'data' => [
                "PROFILE_COURSE" => $profileCourse,
                "PROFILE_TEST" => $profileTest,
                "PROFILE_LAST_SCORE" => $profileLastScore,
                "PROFILE_LAST_RESULT" => $profileLastResult,
                "PROFILE_BEST_SCORE" => $profileBestScore,
                "PROFILE_RESULT" => $profileResult,
                "PROFILE_ATTEMPTS" => $profileAttempts,
                "PROFILE_ACTION" => $profileAction
            ],
        ];

     }

    $APPLICATION->IncludeComponent('bitrix:main.ui.grid', '', [
        'GRID_ID' => 'report_list_test',
        'COLUMNS' => [
            ['id' => 'PROFILE_COURSE', 'name' => Loc::getMessage("LEARNING_PROFILE_COURSE"), 'default' => true],
            ['id' => 'PROFILE_TEST', 'name' => Loc::getMessage("LEARNING_PROFILE_TEST"), 'default' => true],
            ['id' => 'PROFILE_LAST_SCORE', 'name' => Loc::getMessage("LEARNING_PROFILE_LAST_SCORE"), 'default' => true],
            ['id' => 'PROFILE_LAST_RESULT', 'name' => Loc::getMessage("LEARNING_PROFILE_LAST_RESULT"), 'default' => true],
            ['id' => 'PROFILE_BEST_SCORE', 'name' => Loc::getMessage("LEARNING_PROFILE_BEST_SCORE"), 'default' => true],
            ['id' => 'PROFILE_RESULT', 'name' => Loc::getMessage("LEARNING_PROFILE_RESULT"), 'default' => true],
            ['id' => 'PROFILE_ATTEMPTS', 'name' => Loc::getMessage("LEARNING_PROFILE_ATTEMPTS"), 'default' => true],
            ['id' => 'PROFILE_ACTION', 'name' => Loc::getMessage("LEARNING_PROFILE_ACTION"), 'default' => true],
        ],
        'ROWS' => $listTestResults,
        'SHOW_ROW_CHECKBOXES' => false,
        'AJAX_OPTION_JUMP' => 'N',
        'SHOW_CHECK_ALL_CHECKBOXES' => true,
        'SHOW_ROW_ACTIONS_MENU' => true,
        'SHOW_GRID_SETTINGS_MENU' => false,
        'SHOW_NAVIGATION_PANEL' => true,
        'SHOW_PAGINATION' => true,
        'SHOW_SELECTED_COUNTER' => false,
        'SHOW_TOTAL_COUNTER' => false,
        'SHOW_PAGESIZE' => true,
        'SHOW_ACTION_PANEL' => true,
        'ALLOW_COLUMNS_SORT' => true,
        'ALLOW_COLUMNS_RESIZE' => true,
        'ALLOW_HORIZONTAL_SCROLL' => true,
        'ALLOW_SORT' => true,
        'ALLOW_PIN_HEADER' => true,
        'AJAX_OPTION_HISTORY' => 'N'

    ]);
}

if (!empty($arResult["ATTEMPTS"])){ ?>

    <br /><b class="attempts-title"><?=Loc::getMessage("LEARNING_ATTEMPTS_TITLE")?></b><br /><br />

    <?php
    $columns = [
        ['id' => 'PROFILE_DATE_END', 'name' => Loc::getMessage("LEARNING_PROFILE_DATE_END"), 'default' => true],
        ['id' => 'PROFILE_TIME_DURATION', 'name' => Loc::getMessage("LEARNING_PROFILE_TIME_DURATION"), 'default' => true],
        ['id' => 'PROFILE_QUESTIONS', 'name' => Loc::getMessage("LEARNING_PROFILE_QUESTIONS"), 'default' => true],
        ['id' => 'PROFILE_SCORE', 'name' => Loc::getMessage("LEARNING_PROFILE_SCORE"), 'default' => true],
        ['id' => 'PROFILE_RESULT', 'name' => Loc::getMessage("LEARNING_PROFILE_RESULT"), 'default' => true],
        ['id' => 'PROFILE_MARK', 'name' => Loc::getMessage("LEARNING_PROFILE_MARK"), 'default' => true]
    ];

    $listTestAttempts = [];
    foreach ($arResult["ATTEMPTS"] as $arAttempt){

        if ($arAttempt["DATE_END"] <> '') {
            $profileDateEnd = $arAttempt["DATE_END"];
            $profileTimeDuration = CCourse::TimeToStr((MakeTimeStamp($arAttempt["DATE_END"]) - MakeTimeStamp($arAttempt["DATE_START"])));
        } else {
            $profileDateEnd = $arAttempt["DATE_START"];
            $profileTimeDuration = Loc::getMessage("LEARNING_ATTEMPT_NOT_FINISHED");
        }

        $profileQuestions = $arAttempt["QUESTIONS"];
        $profileScore = $arAttempt["SCORE"] . (intval($arAttempt["MAX_SCORE"]) > 0 ? " / ".intval($arAttempt["MAX_SCORE"]) : "");
        $profileResult = $arAttempt["COMPLETED"]=="Y" ? Loc::getMessage("LEARNING_PROFILE_YES") : Loc::getMessage("LEARNING_PROFILE_NO");
        $profileMark = $arAttempt["MARK"];

        $listTestAttempts[] = [
            'data' => [
                "PROFILE_DATE_END" => $profileDateEnd,
                "PROFILE_TIME_DURATION" => $profileTimeDuration,
                "PROFILE_QUESTIONS" => $profileQuestions,
                "PROFILE_SCORE" => $profileScore,
                "PROFILE_RESULT" => $profileResult,
                "PROFILE_MARK" => $profileMark,
            ],
        ];
    }

    $APPLICATION->IncludeComponent('bitrix:main.ui.grid', '', [
        'GRID_ID' => 'report_list_attempts',
        'COLUMNS' => $columns,
        'ROWS' => $listTestAttempts,
        'SHOW_ROW_CHECKBOXES' => false,
        'AJAX_OPTION_JUMP' => 'N',
        'SHOW_CHECK_ALL_CHECKBOXES' => true,
        'SHOW_ROW_ACTIONS_MENU' => true,
        'SHOW_GRID_SETTINGS_MENU' => false,
        'SHOW_NAVIGATION_PANEL' => true,
        'SHOW_PAGINATION' => true,
        'SHOW_SELECTED_COUNTER' => false,
        'SHOW_TOTAL_COUNTER' => false,
        'SHOW_PAGESIZE' => true,
        'SHOW_ACTION_PANEL' => true,
        'ALLOW_COLUMNS_SORT' => true,
        'ALLOW_COLUMNS_RESIZE' => true,
        'ALLOW_HORIZONTAL_SCROLL' => true,
        'ALLOW_SORT' => true,
        'ALLOW_PIN_HEADER' => true,
        'AJAX_OPTION_HISTORY' => 'N'
    ]);
    ?>

<br />
<a class="ui-btn ui-btn-light-border btn-to-tests-list" href="<?=$arResult["CURRENT_PAGE"]?>">
    <?=Loc::getMessage("LEARNING_BACK_TO_GRADEBOOK")?>
</a>
<?}?>

