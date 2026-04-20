<?php

if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) {
    die();
}

use Bitrix\Main\Localization\Loc;
use Bitrix\UI\Toolbar\Facade\Toolbar;
use Bitrix\Main\Loader;

/** @var array $arResult */
/** @var CBitrixComponentTemplate $this */

Loader::includeModule("iblock");
Loader::includeModule("highloadblock");
Loader::includeModule('ui');
if (!CModule::IncludeModule('ithive.ipr')) return;

\CJSCore::Init(["jquery", 'ui.fontawesome4', "sidepanel"]);

global $APPLICATION;
$APPLICATION->SetTitle($arResult['PAGE_TITLE']);
Toolbar::addFilter($arResult['FILTER_PARAMS']);

$this->addExternalCss('/bitrix/js/socialnetwork/ui/grid/dist/grid.bundle.css');
$this->addExternalCss('/bitrix/js/socialnetwork/common/socialnetwork.common.css');

if (isset($_REQUEST["IFRAME"]) && $_REQUEST["IFRAME"] === "Y")
{
    $isInFrame = true;
}
$APPLICATION->IncludeComponent(
    'bitrix:main.ui.grid',
    '',
    $arResult['GRID_PARAMS']
);
?>

<div class="ipr-footer <?=($isInFrame)?"ipr-footer-fixed":""?>">
    <div class="tasks-form-footer-container">
        <button class="ui-btn ui-btn-primary ui-btn-disabled" disabled  id="apply_button" onclick="event.preventDefault(); BX.Ithive.CompetenceEditActions.saveAllActionGrid('<?=$arResult['SELECTOR']?>', '<?=$arResult['ACTION_TYPE']?>');">
            <?=Loc::getMessage("GRID_BUTTON_APPLY")?>
        </button>
        <button class="ui-btn ui-btn-light-border" onclick="event.preventDefault(); BX.Ithive.CompetenceEditActions.cancelActionGrid('<?=$arResult['ACTION_TYPE']?>');">
            <?=Loc::getMessage("GRID_BUTTON_CANCEL")?>
        </button>
    </div>
</div>
<script>
    BX.ready(function(){
        BX.bindDelegate(
            document.body, 'click', {className: 'main-grid' },
            function(e){
                if(!e) {
                    e = window.event;
                }

                setTimeout(() =>
                {
                    var gridObject = BX.Main.gridManager.getInstanceById('competence_edit_actions_<?=$arResult['ACTION_TYPE']?>');
                    var items = gridObject.getRows().getSelected();
                    var button = BX('apply_button');
                    if(items.length==0)
                    {
                        BX.addClass(button, "ui-btn-disabled");
                        button.disabled=true;
                    }
                    else
                    {
                        BX.removeClass(button, "ui-btn-disabled");
                        button.disabled=false;
                    }
                }, 100);
                return BX.PreventDefault(e);
            }
        );
    });
</script>



