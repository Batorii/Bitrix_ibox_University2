<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Main\Localization\Loc;
use Bitrix\Main\UI\Extension;
use Bitrix\Main\Page;

Extension::load("ui.progressbar");
$this->addExternalCss("/bitrix/assets/ithive.ipr/fontawesome6/css/all.css");
?>
<h1 class="course-selector"><?= Loc::getMessage("COURSE_TITLE_FROM") ?></h1>
<?php
$APPLICATION->IncludeComponent(
    'bitrix:main.ui.filter',
    '',
    [
        'FILTER_ID' => $arResult['FILTER']['ID'],
        'GRID_ID' => $arResult['GRID']['ID'],
        'FILTER' => $arResult['FILTER']['COLUMNS'],
        'FILTER_PRESETS' => $arResult['FILTER']['PRESETS'],
        'ENABLE_LIVE_SEARCH' => false,
        'ENABLE_LABEL' => true
    ]
);
$APPLICATION->IncludeComponent(
    'bitrix:main.ui.grid',
    $arResult['GRID']['TEMPLATE'],
    [
        'GRID_ID' => $arResult['GRID']['ID'],
        'COLUMNS' => $arResult['GRID']['COLUMNS'],
        'ROWS' => $arResult['GRID']['ROWS'],
        'NAV_OBJECT' => $arResult['GRID']['NAV_OBJECT'],
        'ENABLE_NEXT_PAGE' => true,
        'NAV_PARAM_NAME' => 'page',
        'CURRENT_PAGE' => $arResult['GRID']['CURRENT_PAGE'],
        'ENABLE_COLLAPSIBLE_ROWS' => true,
        'AJAX_MODE' => 'Y',
        'AJAX_ID' => \CAjax::getComponentID('bitrix:main.ui.grid', '.default', ''),
        'AJAX_OPTION_JUMP' => 'N',
        'SHOW_ROW_CHECKBOXES' => true,
        'SHOW_CHECK_ALL_CHECKBOXES' => true,
        'SHOW_ROW_ACTIONS_MENU' => true,
        'SHOW_GRID_SETTINGS_MENU' => true,
        'SHOW_SELECTED_COUNTER' => true,
        'SHOW_ACTION_PANEL' => true,
        'SHOW_NAVIGATION_PANEL' => true,
        'SHOW_PAGINATION' => false,
        'SHOW_TOTAL_COUNTER' => true,
        'SHOW_MORE_BUTTON' => $arResult['GRID']['SHOW_MORE_BUTTON'],
        'TOTAL_ROWS_COUNT' => $arResult['GRID']['TOTAL_ROWS_COUNT'],
        'SHOW_PAGESIZE' => true,
        'ALLOW_COLUMNS_SORT' => true,
        'ALLOW_COLUMNS_RESIZE' => true,
        'ALLOW_SORT' => true,
        'ALLOW_PIN_HEADER' => true,
        'AJAX_OPTION_HISTORY' => 'N',
        'ENABLE_ROW_COUNT_LOADER' => true,
        'PAGE_SIZES' => [
            ['NAME' => '5', 'VALUE' => '5'],
            ['NAME' => '10', 'VALUE' => '10'],
            ['NAME' => '20', 'VALUE' => '20'],
            ['NAME' => '50', 'VALUE' => '50'],
        ],
        "DEFAULT_PAGE_SIZE" => 10
    ],
);
$messages = Loc::loadLanguageFile(__FILE__);
?>
<script>
    BX.ready(function () {
        BX.message(<?=CUtil::PhpToJSObject($messages)?>);
        BX.IPR.TestsDashboard.list.init({
            component: {
                id: '<?=$this->getComponent()->getName()?>'
            },
            grid: {
                id: '<?=$arResult['GRID']['ID']?>'
            }
        });
    });
</script>
