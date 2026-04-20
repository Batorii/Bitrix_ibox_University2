<?php

if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
    die();
}

use \Bitrix\Main\Localization\Loc;
use \Bitrix\Main\Page\Asset;

/** @var TYPE_NAME $arResult */
\Bitrix\Main\Loader::includeModule("iblock");
\Bitrix\Main\Loader::includeModule("highloadblock");
if (!CModule::IncludeModule('ithive.ipr')) {
    return;
}

global $APPLICATION;
$APPLICATION->SetTitle(Loc::getMessage("PAGE_TITLE"));
\Bitrix\UI\Toolbar\Facade\Toolbar::addFilter($arResult['FILTER_PARAMS']);
\CJSCore::Init(["jquery", 'ui.fontawesome4', "sidepanel", 'ui.fontawesome6']);
Asset::getInstance()->addCss("/bitrix/assets/ithive.ipr/fontawesome6/css/all.css");
if (isset($_REQUEST["IFRAME"]) && $_REQUEST["IFRAME"] === "Y") {
    $isInFrame = true;
}

$request = \Bitrix\Main\Application::getInstance()->getContext()->getRequest();
$selected_icon = $request->get("selected");
?>
<div id="icons_grid" style="display: grid; grid-template-columns: 1fr 1fr 1fr 1fr; gap: 10px;">
    <?php
    if (is_array($arResult['ICONS'])) {
        foreach ($arResult['ICONS'] as $key => $icon) {
            ?>
            <div class="icon_col <?= ($selected_icon == $icon) ? "selected" : "" ?>" style="cursor: pointer;"
                 onclick="BX.Ithive.CompetenceEditIcons.changeIcon(this);" data-id="<?= $icon ?>"
                 id="icon_col_<?= $icon ?>">

                <?
                $patterns = [
                    '/^fa\s+/',
                    '/^fa fa-solid\s+/',
                    '/^fa fa-brands\s+/',
                    '/^fa fa-regular\s+/'
                ];
                foreach ($patterns as $pattern) {
                    if (preg_match($pattern, $icon)) {
                        $iconTtile = preg_replace($pattern, '', $icon);
                    }
                }
                ?>
                <div class="wrapper">
                    <span style="width:16px; height:16px; margin-right:10px;" class="icon <?= $key ?>"></span>
                    <span class="title"><?= $iconTtile ?></span>
                </div>
            </div>
            <?php
        }
    }
    ?>
</div>
<script>
    <?php
    if($selected_icon != "")
    {
    ?>
    BX.addClass("icon_col_<?=$selected_icon?>", "selected");
    BX.Ithive.CompetenceEditIcons.selectedIcon = '<?=$selected_icon?>';
    <?php
    }
    ?>

</script>
<div class="ipr-footer <?= ($isInFrame) ? "ipr-footer-fixed" : "" ?>">
    <div class="tasks-form-footer-container">
        <button class="ui-btn ui-btn-primary"
                onclick="event.preventDefault(); BX.Ithive.CompetenceEditIcons.submitSlider();">
            <?= Loc::getMessage("GRID_BUTTON_APPLY") ?>
        </button>
        <button class="ui-btn ui-btn-light-border"
                onclick="event.preventDefault(); BX.Ithive.CompetenceEditIcons.closeSlider();">
            <?= Loc::getMessage("GRID_BUTTON_CANCEL") ?>
        </button>
    </div>
</div>


