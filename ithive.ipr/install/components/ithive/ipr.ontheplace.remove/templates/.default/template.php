<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Main\Localization\Loc;
use Bitrix\Main\UI\Extension;
use Bitrix\Main\Web\Json;

/**
 * @global CMain $APPLICATION
 * @var array $arResult
 * @var array $arParams
 */

Extension::load([
    'ajax',
    'ui.buttons',
    'ui.icons',
    'ui.notification',
]);

$item = $arResult['ITEM'];

$name = $arResult['CAN_REMOVE'] ? $item['name'] : '';

$APPLICATION->SetTitle(
    Loc::getMessage('IOR_T_PAGE_TITLE', [
    '#NAME#' => $name,
]));

$hasCompetencies = $item['requiredIds'] || $item['recommendedIds'];
$hasIprs = count($item['iprs']) > 0;

$jsParams = Json::encode([
    'id' => $item['id'],
]);
$buttons = [];
if ($arResult['CAN_REMOVE'] && $arResult['IS_ITEM_FOUND']) {
    $class = ($hasCompetencies || $hasIprs) ? 'ui-btn-danger' : 'ui-btn-success';
    $buttons[] = [
        "TYPE" => "custom",
        "LAYOUT" => '<button id="remove-button"  class="ui-btn ' . $class . '">'  . Loc::getMessage('IOR_T_REMOVE_BUTTON') . '</button>',
    ];
}

$buttons[] = [
    "TYPE" => "custom",
    "LAYOUT" => '<button id="close-button" class="ui-btn ui-btn-link">' . Loc::getMessage('IOR_T_CLOSE_BUTTON') . '</button>',
];

if (!$arResult['IS_ITEM_FOUND']) :
    ?><div class="ui-err-block"><?=Loc::getMessage('IOR_T_NOT_FOUND')?></div><?php
elseif (!$arResult['CAN_REMOVE']) :
    ?><div class="ui-err-block"><?=Loc::getMessage('IOR_T_ACCESS_DENIED')?></div><?php
else : ?>

    <?php if ($hasCompetencies) : ?>
        <div class="ui-err-block"><?=Loc::getMessage('IOR_T_COMPETENCIES_WARN_TEXT')?></div>
        <div class="ui-table-title"><?=Loc::getMessage('IOR_T_REFERENCES_WITH_COMPETENCIES')?></div>
        <div class="ui-table">
            <div class="ui-table-head">
                <div class="ui-table-row">
                    <div class="ui-table-cell"><?=Loc::getMessage('IOR_T_REQUIRED_FOR')?></div>
                    <div class="ui-table-cell"><?=Loc::getMessage('IOR_T_RECOMMENDED_FOR')?></div>
                </div>
            </div>
            <div class="ui-table-body">
                <div class="ui-table-row">
                    <div class="ui-table-cell">
                        <?php $APPLICATION->IncludeComponent('ithive:ipr.competencies.view', '', [
                            'COMPETENCY_IDS' => $item['requiredIds'],
                        ]); ?>
                    </div>
                    <div class="ui-table-cell">
                        <?php $APPLICATION->IncludeComponent('ithive:ipr.competencies.view', '', [
                            'COMPETENCY_IDS' => $item['recommendedIds'],
                        ]); ?>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <?php if ($hasIprs) : ?>
        <div class="ui-warn-block"><?=Loc::getMessage('IOR_T_IPRACTION_WARN_TEXT')?></div>
        <div class="ui-table-title"><?=Loc::getMessage('IOR_T_REFERENCES_WITH_IPRS')?></div>
        <div class="ui-table">
            <div class="ui-table-head">
                <div class="ui-table-row">
                    <div class="ui-table-cell"><?=Loc::getMessage('IOR_T_NAME')?></div>
                    <div class="ui-table-cell"><?=Loc::getMessage('IOR_T_SOTRUDNIK')?></div>
                    <div class="ui-table-cell"><?=Loc::getMessage('IOR_T_STATUS')?></div>
                </div>
            </div>
            <div class="ui-table-body">
                <?php foreach ($item['iprs'] as $item) :
                    $photo = !empty($item['user']['icon']) ? "style='--ui-icon-service-bg-image: url({$item['user']['icon']});'" : "";
                ?>
                    <div class="ui-table-row">
                        <div class="ui-table-cell">
                            <a
                                href="<?=$item['detailUrl']?>"
                                class="js-sidepanel-item"
                                data-slider-ignore-autobinding="true"
                            ><?=$item['name']?></a>
                        </div>
                        <div class="ui-table-cell">
                            <div class="ui-user-item ui-icon-common-user" <?= $photo ?>>
                                <div class="ui-user-info">
                                    <a href="<?=$item['user']['detailUrl']?>" class="ui-user-name js-sidepanel-item" data-slider-ignore-autobinding="true"><?=$item['user']['name']?></a>
                                    <div class="ui-user-position"><?=$item['user']['position']?></div>
                                </div>
                            </div>
                        </div>
                        <div class="ui-table-cell ipr-item-status ipr-item-status-<?=strtolower($item['status']['xmlId'])?>"><?=$item['status']['name']?></div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php else: ?>
        <div class="ui-succ-block"><?=Loc::getMessage('IOR_T_IPRACTION_SUCC_TEXT')?></div>
        <?php if (!$hasCompetencies) : ?>
            <div class="ui-table-title"><?=Loc::getMessage('IOR_T_REFERENCES_WITH_COMP')?></div>
            <div class="ui-table">
                <div class="ui-table-head">
                    <div class="ui-table-row">
                        <div class="ui-table-cell"><?=Loc::getMessage('IOR_T_REQUIRED_FOR')?></div>
                        <div class="ui-table-cell"><?=Loc::getMessage('IOR_T_RECOMMENDED_FOR')?></div>
                    </div>
                </div>
                <div class="ui-table-body">
                    <div class="ui-table-row">
                        <div class="ui-table-cell">0</div>
                        <div class="ui-table-cell">0</div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    <?php endif; ?>
<?php
endif; ?>
<?php
$APPLICATION->IncludeComponent("bitrix:ui.button.panel", "", [
    "ALIGN" => "left",
    "BUTTONS" => $buttons
]);
?>
<script>BX.Ipr.Ontheplace.Remove.init(<?=$jsParams?>);</script>