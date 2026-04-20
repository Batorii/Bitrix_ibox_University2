<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Main\Localization\Loc;
use Bitrix\Main\UI\Extension;
use Bitrix\Main\Web\Json;

/**
 * @var array $arResult
 * @var array $arParams
 * @global CMain $APPLICATION
 */

$item = $arResult['ITEM'];

Extension::load([
    'popup',
    'ui.buttons',
    'ui.buttons.icons',
    'ui.notification',
]);

$menuItems = [];
$angleMinTop = 0;
$offsetLeft = 2;
if ($arResult['CAN_READ']) {
    if ($arResult['CAN_EDIT']) {
        $menuItems[] = [
            'text' => Loc::getMessage('IOD_EDIT_TITLE'),
            'onclick' => "BX.Ipr.Ontheplace.Detail.edit()",
        ];
        $angleMinTop = 84;
        $offsetLeft = -40;
    }
    if ($arResult['CAN_DELETE']) {
        $angleMinTop = max($angleMinTop, 44);
        $offsetLeft = min($offsetLeft, 2);
        $menuItems[] = [
            'text' => Loc::getMessage('IOD_DELETE_TITLE'),
            'onclick' => "BX.Ipr.Ontheplace.Detail.remove()",
        ];
    }
}

$jsParams = [
    'menuItems' => $menuItems,
    'angleMinTop' => $angleMinTop,
    'offsetLeft' => $offsetLeft,
    'editUrl' => $item['EDIT_URL'],
    'removeUrl' => $item['REMOVE_URL'],
];

$APPLICATION->SetTitle($item['NAME']);
if ($arResult['CAN_READ'] && ($arResult['CAN_EDIT'] || $arResult['CAN_DELETE'])) {
    ob_start();
    ?>
    <button id="settings-button" class="ui-btn ui-btn-light-border ui-btn-themes ui-btn-icon-setting"></button>
    <?php
    $content = ob_get_contents();
    ob_end_clean();
    $APPLICATION->AddViewContent('pagetitle', $content);
}
?>
<div class="workarea-container">
    <?php if ($arResult['IS_ITEM_FOUND']) : ?>

        <?php if ($arResult['CAN_READ']) : ?>

            <?php if ($item['REQUIRED_VALUE']) : ?>
                <div class="workarea-row competency-row">
                    <div class="row-title"><?= Loc::getMessage('IOD_REQUIRED_FOR')?></div>
                    <div class="row-data">
                        <?php
                        $APPLICATION->IncludeComponent('ithive:ipr.competencies.view', '', [
                            'COMPETENCY_IDS' => $item['REQUIRED_VALUE'],
                        ]);
                        ?>
                    </div>
                </div>
            <?php endif; ?>
            <?php if ($item['RECOMMENDED_VALUE']) : ?>
                <div class="workarea-row competency-row">
                    <div class="row-title"><?= Loc::getMessage('IOD_RECOMMENDED_FOR')?></div>
                    <div class="row-data">
                        <?php
                        $APPLICATION->IncludeComponent('ithive:ipr.competencies.view', '', [
                            'COMPETENCY_IDS' => $item['RECOMMENDED_VALUE'],
                        ]);
                        ?>
                    </div>
                </div>
            <?php endif; ?>
            <?php if ($item['PREVIEW_TEXT']) : ?>
                <div class="workarea-row">
                    <div class="row-title"><?= Loc::getMessage('IOD_DESCRIPTION')?></div>
                    <div class="row-data"><?=nl2br($item['PREVIEW_TEXT_HTML'])?></div>
                </div>
            <?php endif; ?>
            <?php if ($item['PRIVATE_VALUE_HTML']) : ?>
                <div class="workarea-row">
                    <div class="row-title"><?= Loc::getMessage('IOD_PRIVATE_VALUE')?></div>
                    <div class="row-data"><?=$item['PRIVATE_VALUE_HTML']?></div>
                </div>
            <?php endif; ?>

        <?php else : ?>
            <div class="workarea-row">
                <?php ShowError(Loc::getMessage('IOD_ACCESS_DENIED'));?>
            </div>
        <?php endif; ?>
    <?php else: ?>
        <div class="workarea-row">
            <?php ShowError(Loc::getMessage('IOD_NOT_FOUND'));?>
        </div>
    <?php endif ;?>
</div>
<div class="ui-bottom-panel">
    <span id="close-button" class="ui-btn ui-btn-link"><?=Loc::getMessage('IOD_CLOSE_TITLE')?></span>
</div>
<script>
    BX.Ipr.Ontheplace.Detail.init(<?=Json::encode($jsParams)?>);
</script>