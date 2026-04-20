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

$APPLICATION->SetTitle(
    $arResult['IS_NEW']
        ? Loc::getMessage('IOE_TITLE_ADD')
        : Loc::getMessage('IOE_TITLE_EDIT')
);

Extension::load([
    'ajax',
    'ui.hint',
    'ui.notification',
    'ui.buttons',
    'ui.buttons.icons',
    'ui.entity-selector',
]);

$item = $arResult['ITEM'];
$userData = [];
if ($user = $item['PRIVATE_VALUE_USER']) {
    $userData[] = [
        'id' => $user['ID'],
        'name' => $user['FULL_NAME'],
        'icon' => $user['PERSONAL_PHOTO_SRC'],
    ];
}

$jsParams = Json::encode([
    'id' => intval($item['ID']),
    'removeUrl' => \IPR\Helpers\Url::ontheplaceRemove($item['ID']),
]);

if (($arResult['ITEM_FOUND'] || $arResult['IS_NEW']) && $arResult['CAN_EDIT'] && $arResult['CAN_DELETE'] && !$arResult['IS_NEW']) {
    ob_start();
    ?>
    <button id="settings-button" class="ui-btn ui-btn-light-border ui-btn-themes ui-btn-icon-setting"></button>
    <?php
    $content = ob_get_contents();
    ob_end_clean();
    $APPLICATION->AddViewContent('pagetitle', $content);
}

include_once 'functions.php';
?>
<?php if (!$arResult['ITEM_FOUND'] && !$arResult['IS_NEW']) : ?>
    <?php ShowError(Loc::getMessage('IOE_NOT_FOUND')); ?>
<?php elseif (!$arResult['CAN_EDIT']) : ?>
    <?php ShowError(Loc::getMessage('IOE_ACCESS_DENIED')); ?>
<?php else : ?>
    <div class="workarea-container">
        <div class="workarea-column">
            <?php render_input('name', Loc::getMessage('IOE_NAME'), $item['NAME']); ?>
            <?php render_text('description', Loc::getMessage('IOE_DESC'), $item['PREVIEW_TEXT']); ?>
            <?php render_user_entity_selector([
                'ID' => 'private_value',
                'HINT' => Loc::getMessage('IOE_ADDED_BY_EMPLOYEE_HINT'),
                'PLACEHOLDER' => Loc::getMessage('IOE_ADDED_BY_EMPLOYEE'),
                'DATA' => $userData,
            ]); ?>
        </div>
        <div class="workarea-column">
            <?php
            $APPLICATION->IncludeComponent('ithive:competence.list', 'ontheplace', [
                'REQUIRED_IDS' => $item['REQUIRED_VALUE'] ?? [],
                'RECOMMENDED_IDS' => $item['RECOMMENDED_VALUE'] ?? [],
            ]);
            ?>
        </div>
    </div>
<?php endif; ?>
<div class="ui-bottom-panel">
    <?php if (($arResult['ITEM_FOUND'] || $arResult['IS_NEW']) && $arResult['CAN_EDIT']) : ?>
        <span id="save-button" class="ui-btn ui-btn-success"><?=Loc::getMessage('IOE_SAVE_TITLE')?></span>
    <?php endif; ?>
    <span id="close-button" class="ui-btn ui-btn-link"><?=Loc::getMessage('IOE_CLOSE_TITLE')?></span>
</div>
<script>
    BX.message(<?=Json::encode([
        'IOE_DELETE_TITLE' => Loc::getMessage('IOE_DELETE_TITLE'),
    ])?>);
    BX.UI.Hint.init(document);
    BX.Ipr.Ontheplace.Form.init(<?=$jsParams?>);
</script>