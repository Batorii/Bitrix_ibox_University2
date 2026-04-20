<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Main\Localization\Loc;
use Bitrix\Main\UI\Extension;
use Bitrix\Main\Web\Json;
use Bitrix\UI\Buttons\Button;

/**
 * @global CMain $APPLICATION
 * @var array $arResult
 * @var array $arParams
 */

Extension::load([
    'ui.buttons',
]);

$content = (new Button([
    'text' => Loc::getMessage('ADD_INDICATOR'),
    'className' => 'ui-btn-primary',
    'dataset' => [
        'id' => 'add-indicator-button',
    ],
    'styles' => [
        'margin-top' => '32px',
    ],
]))->render();

$APPLICATION->AddViewContent('pagetitle', $content);
?>
<div class="ipr-table-title"><?=Loc::getMessage('ALL_INDICATORS')?></div>
<?php
$APPLICATION->IncludeComponent('bitrix:main.ui.grid', '', $arResult['grid']);
?>
<div class="ipr-actions-panel">
    <?=(new Button([
        'text' => Loc::getMessage('SAVE'),
        'className' => 'ui-btn-success',
        'dataset' => [
            'id' => 'save-button',
        ],
    ]))->render()?>
    <?=(new Button([
        'text' => Loc::getMessage('CANCEL'),
        'className' => 'ui-btn-link',
        'dataset' => [
            'id' => 'cancel-button',
        ],
    ]))->render()?>
</div>
<?php
$jsParams = Json::encode([
    'chosenContainerSelector' => '.ui-side-panel-wrap-sidebar',
    'indicators' => $arResult['indicators'],
    'gridId' => $arResult['grid']['GRID_ID'],
    'chosenItems' => $arResult['selected'],
    'competenceId' => $arParams['COMPETENCE_ID'],
]);
?>
<script>
    BX.message(<?=Json::encode(Loc::loadLanguageFile(__FILE__))?>);
    BX.ready(function () {
        window.obIndicatorList = new BX.Ithive.Ipr.Indicator.List(<?=$jsParams?>);
    });
</script>