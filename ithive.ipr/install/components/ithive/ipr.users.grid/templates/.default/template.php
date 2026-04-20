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

use Bitrix\Main\Localization\Loc;
?>

<?php if ($arParams['IS_MOBILE']) : ?>
<?php # MOBILE --------------------------------------------------------------------------------------------------- > ?>

    <div class="mobile">
    <?php foreach ($arResult['GRID_ROWS'] as $key => $employee) : ?>
        <div class="users_grid__row <?= $key === (count($arResult['GRID_ROWS']) - 1) ? ' last_row' : '' ?>">
            <div class="avatar_container">
                <?php if ($employee['AVATAR']) : ?>
                <div class="avatar_user" style="background-image: url('<?=$employee['AVATAR']?>')"></div>
                <?php else : ?>
                <div class="avatar_empty"></div>
                <?php endif; ?>
            </div>
            <div class="employee_info">
                <div class="full_name">
                    <?=$employee['FULL_NAME']?>
                </div>
                <div class="position">
                    <?=$employee['POSITION']?>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
    </div>

    <script>
        BXMobileApp.UI.Page.TopBar.title.setText('<?=Loc::getMessage($arParams['LOGIC'])?>');
        BXMobileApp.UI.Page.TopBar.title.setDetailText('<?=$arResult['COMPETENCE_TITLE']?>');
        BXMobileApp.UI.Page.TopBar.title.show();
    </script>

<?php else : ?>
<?php # DESKTOP -------------------------------------------------------------------------------------------------- > ?>
    <?php
    $this->SetViewTarget('below_pagetitle');
    $APPLICATION->IncludeComponent('bitrix:main.ui.filter', '', $arResult['FILTER']);
    $this->EndViewTarget();

    $APPLICATION->includeComponent(
        'bitrix:main.ui.grid',
        '',
        [
            'GRID_ID' => $arResult['GRID_ID'],
            'HEADERS' => $arResult['GRID_COLUMNS'],
            'ROWS' => $arResult['GRID_ROWS'],
            'NAV_OBJECT' => $arResult['NAV_OBJECT'],
            'SHOW_SELECTED_COUNTER' => false,
            'SHOW_CHECK_ALL_CHECKBOXES' => false,
            'SHOW_ROW_CHECKBOXES' => false,
            'SHOW_ROW_ACTIONS_MENU' => false,
            'SHOW_GRID_SETTINGS_MENU' => false,
            'SHOW_PAGESIZE' => false,
            "SHOW_TOTAL_COUNTER" => false,
            'SHOW_ACTION_PANEL' => false,
            'ALLOW_STICKED_COLUMNS' => false,
            'DISABLE_HEADERS_TRANSFORM' => true,
            'AJAX_MODE' => 'Y',
            'AJAX_OPTION_JUMP' => "N",
            'AJAX_OPTION_STYLE' => "N",
            'AJAX_OPTION_HISTORY' => "N",
            'ALLOW_COLUMNS_SORT' => false,
            'ALLOW_ROWS_SORT' => false,
            'ALLOW_COLUMN_RESIZE' => false,
            'ALLOW_HORIZONTAL_SCROLL' => true,
            'ALLOW_SORT' => false,
            'ALLOW_PIN_HEADER' => false,
            'ENABLE_COLLAPSIBLE_ROWS' => false,
            'ACTION_PANEL' => [],
            'MESSAGES' => false,
            'FLEXIBLE_LAYOUT' => true,
        ],
        $component,
        [
            'HIDE_ICONS' => 'Y'
        ]
    );
    $APPLICATION->SetTitle(Loc::getMessage($arResult['LOGIC']));
    ?>

<?php endif; ?>
