<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Main\Localization\Loc;

/**
 * @var CMain $APPLICATION
 * @var string $templateFolder
 */

\CJSCore::Init(["ipr_calendar_event"]);

Loc::loadMessages(__FILE__);

if ($arResult["ELEMENT"]["NAME"]) {
    $APPLICATION->SetTitle($arResult["ELEMENT"]["NAME"]);
}

$info = $arResult["ELEMENT"];
$buttonClose =  '<button class="ui-btn ui-btn-link" onclick="BX.SidePanel.Instance.getTopSlider().close();">' . Loc::getMessage("IPR_EVENTS_VIEW_CLOSE") . '</button>';
?>
<div class="ipr-events-view">
    <div class="ipr-events-view__container">
        <?if ($info["DETAIL_TEXT"]) {?>
            <div class="ipr-events-view__row">
                <p class="ipr-events-view__col"><?= Loc::getMessage("IPR_EVENTS_VIEW_DESCRIPTION") ?></p>
                <p class="ipr-events-view__col"><?= $info["DETAIL_TEXT"] ?></p>
            </div>
        <?}?>
        <?if ($info["LINK_EVENT"]) {?>
            <div class="ipr-events-view__row">
                <p class="ipr-events-view__col"><?= Loc::getMessage("IPR_EVENTS_VIEW_LINK_EVENT") ?></p>
                <div class="ipr-events-view__col">
                    <?foreach ($info["LINK_EVENT"] as $k => $arEvents) {
                        $cl = ($k > 0) ? " ipr-events-view__links_hidden" : "";
                        $first = array_key_first($arEvents);
                        $cl .= str_contains($arEvents[$first]["DATE_FROM"], "/") ? " ipr-events-view__links_large" : "";
                    ?>
                        <div class="ipr-events-view__links<?= $cl ?>">
                            <?foreach ($arEvents as $id => $event) {
                                $evCl = !$event["FUTURE"] ? "ipr-events-view__date_gray" : "";
                            ?>
                                <a class="ipr-events-view__date <?= $evCl ?>" data-ev-id="<?= $id ?>" data-ev-from="<?= $event["DATE_FROM_LINK"] ?>" href="<?= $event["URL"] ?>"><?= $event["DATE_FROM"] ?></a>
                                <?$index = ($index === 4) ? 0 : $index+1;?>
                            <?}?>
                        </div>
                    <?}?>
                    <?if (count($info["LINK_EVENT"]) > 1) {?>
                        <a class="ipr-events-view__more" href="javascript:void(0);"><?= Loc::getMessage("IPR_EVENTS_VIEW_LINK_EVENT_MORE") ?></a>
                    <?}?>
                </div>
            </div>
        <?}?>
        <?if ((int) $info["DURATION"] > 0) {?>
            <div class="ipr-events-view__row">
                <p class="ipr-events-view__col"><?= Loc::getMessage("IPR_EVENTS_VIEW_DURATION") ?></p>
                <div class="ipr-events-view__col"><?= Loc::getMessage("IPR_EVENTS_VIEW_DURATION_TEXT", ["#TIME#" => $info["DURATION"]]) ?></div>
            </div>
        <?}?>
        <?if ($info["REQUIRED"]) {?>
            <div class="ipr-events-view__row">
                <p class="ipr-events-view__col ipr-events-view__col_middle"><?= Loc::getMessage("IPR_EVENTS_VIEW_REQUIRED") ?></p>
                <div class="ipr-events-view__col ipr-events-view__col_middle">
                    <?$APPLICATION->IncludeComponent("ithive:ipr.competencies.view", "", [
                        "COMPETENCY_IDS" => $info["REQUIRED"],
                    ]);?>
                </div>
            </div>
        <?}?>
        <?if ($info["RECOMMENDED"]) {?>
            <div class="ipr-events-view__row">
                <p class="ipr-events-view__col ipr-events-view__col_middle"><?= Loc::getMessage("IPR_EVENTS_VIEW_RECOMMENDED") ?></p>
                <div class="ipr-events-view__col ipr-events-view__col_middle">
                    <?$APPLICATION->IncludeComponent("ithive:ipr.competencies.view", "", [
                        "COMPETENCY_IDS" => $info["RECOMMENDED"],
                    ]);?>
                </div>
            </div>
        <?}?>
        <?if ($info["HOST"]["NAME"]) {?>
            <div class="ipr-events-view__row">
                <p class="ipr-events-view__col"><?= Loc::getMessage("IPR_EVENTS_VIEW_HOST") ?></p>
                <div class="ipr-events-view__col">
                    <a href="/company/personal/user/<?= $info["HOST"]["ID"] ?>/"><?= $info["HOST"]["NAME"] ?></a>
                </div>
            </div>
        <?}?>
        <?if ($info["PLACE"] && $info["PLACE"]["NAME"]) {?>
            <div class="ipr-events-view__row">
                <p class="ipr-events-view__col"><?= Loc::getMessage("IPR_EVENTS_VIEW_PLACE") ?></p>
                <p class="ipr-events-view__col"><?= $info["PLACE"]["NAME"] ?></p>
            </div>
        <?}?>
        <?if ($info["ACTIVE"] === "N") {?>
            <div class="ipr-events-view__row">
                <p class="ipr-events-view__col"><?= Loc::getMessage("IPR_EVENTS_VIEW_CREATED") ?></p>
                <div class="ipr-events-view__col">
                    <a href="/company/personal/user/<?= $info["CREATED_BY"]["ID"] ?>/"><?= $info["CREATED_BY"]["NAME"] ?></a>
                </div>
            </div>
        <?}?>    
    </div>
</div>
<?php
$APPLICATION->IncludeComponent("bitrix:ui.button.panel", "", [
    "ALIGN" => "left",
    "BUTTONS" => [
        [
            "TYPE" => "custom",
            "LAYOUT" => $buttonClose,
        ]	
    ]
]);
?>
<script>
    document.addEventListener("DOMContentLoaded", () => {
        "use strict";
        
        new IprCalendarEvents({
            selector: "[data-ev-id]",
            dataId: "ev-id",
            dataFrom: "ev-from",
            classHidden: "ipr-events-view__links_hidden",
            selectorMore: ".ipr-events-view__more",
        });
    });
</script>