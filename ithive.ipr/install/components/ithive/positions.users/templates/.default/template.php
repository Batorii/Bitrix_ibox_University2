<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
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


use \Bitrix\Main\Localization\Loc;

global $APPLICATION;
$APPLICATION->SetTitle(Loc::getMessage('PAGE_TITLE'));
?>
<div>
    <?php
    $APPLICATION->IncludeComponent(
        'bitrix:main.ui.grid',
        '',
        [
            'GRID_ID' => 'ithive_ipr_position_users',
            'COLUMNS' => $arResult['columns'],
            'ROWS' => $arResult['rows'],
            'SHOW_CHECK_ALL_CHECKBOXES'=>false,
            'SHOW_ROW_CHECKBOXES'=>false,
            'SHOW_ROW_ACTIONS_MENU'=>false,
            'SHOW_GRID_SETTINGS_MENU'=>false,
            'SHOW_MORE_BUTTON'=>false,
            'SHOW_NAVIGATION_PANEL'=>false,
            'SHOW_PAGINATION'=>false,
            'SHOW_SELECTED_COUNTER'=>false,
            'SHOW_TOTAL_COUNTER'=>false,
            'SHOW_PAGESIZE'=>false,
            'SHOW_ACTION_PANEL'=>false,
            'SHOW_GROUP_EDIT_BUTTON'=>false,
            'SHOW_GROUP_DELETE_BUTTON'=>false,
            'SHOW_SELECT_ALL_RECORDS_CHECKBOX'=>false,
            'ALLOW_COLUMNS_SORT'=>false,
            'ALLOW_ROWS_SORT'=>false,
            'ALLOW_ROWS_SORT_IN_EDIT_MODE'=>false,
            'ALLOW_EDIT_SELECTION'=>false,
            'ALLOW_ROWS_SORT_INSTANT_SAVE'=>false,
            'ALLOW_STICKED_COLUMNS'=>false,
            'ALLOW_COLUMNS_RESIZE'=>false,
            'ALLOW_SORT'=>false,
            'ALLOW_PIN_HEADER'=>false,
            'ALLOW_INLINE_EDIT'=>false,
            'ALLOW_CONTEXT_MENU'=>false,
        ]
    );
    ?>
</div>