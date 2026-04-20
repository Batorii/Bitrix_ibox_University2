<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Main\Localization\Loc;
use Bitrix\Main\UI\Extension;
use Bitrix\Main\Web\Json;

/**
 * @var CMain $APPLICATION
 * @var string $templateFolder
 */

Extension::load(["ui.hint", "ui.forms", "ui.select", "ui.entity-selector", "ipr_calendar_event"]);
Loc::loadMessages(__FILE__);

if ((int) $arResult["EVENT_ID"] > 0) {
    $APPLICATION->SetTitle(Loc::getMessage("IPR_EVENTS_EDIT_TITLE"));
} else {
    $APPLICATION->SetTitle(Loc::getMessage("IPR_EVENTS_EDIT_TITLE_ADD"));
}

$info = $arResult["ELEMENT"];
$offer = array_key_exists("OFFER", $arParams) ? ($arParams["OFFER"] ? 1 : 0) : 0;
$checked = (($info && $info["ACTIVE"] === "Y") || (!$info && !$offer)) ? "checked" : "";
$name = $info ? $info["NAME"] : "";
$detailtext = $info ? preg_replace("/<br\W*?\/?>/", PHP_EOL, $info["DETAIL_TEXT"]) : "";
$duration = ($info && (int) $info["DURATION"] > 0) ? $info["DURATION"] : "";
$host = ($info && (int) $info["HOST"]["ID"] > 0) ? [["id" => $info["HOST"]["ID"], "entityId" => "user", "title" => $info["HOST"]["NAME"]]] : [];
$firstKey = $arResult["SECTIONS"] ? array_key_first($arResult["SECTIONS"]) : "";
$sectionSelected = ($info && $info["SECTION_ID"]) ? $info["SECTION_ID"] : (($firstKey !== "") ? $arResult["SECTIONS"][$firstKey]["ID"] : 0);
$link = $info ? $info["LINK"] : "";
$price = ($info && (int) $info["PRICE"] > 0) ? $info["PRICE"] : "";
$linkEvents = $info ? $info["LINK_EVENT"] : [];
$placeId = ($info && (int) $info["PLACE"]["ID"] > 0) ? $info["PLACE"]["ID"] : "";
$placeName = $info ? $info["PLACE"]["NAME"] : "";

$buttonSave =  '<button class="ui-btn ui-btn-success" id="ipr-events-edit-save" type="submit" form="form-events">' . Loc::getMessage("IPR_EVENTS_EDIT_SAVE") . '</button>';
$buttonClose =  '<button class="ui-btn ui-btn-link" onclick="BX.SidePanel.Instance.getTopSlider().close();">' . Loc::getMessage("IPR_EVENTS_EDIT_CANCEL") . '</button>';
?>
<div class="ipr-events-edit">
    <form class="ipr-events-edit__form" id="form-events" name="form-events" action="" method="post">
        <input type="hidden" name="ID" value="<?= $arResult["EVENT_ID"] ?>">
        <div class="ipr-events-edit__left">
            <?if (!$offer || ($offer && $arResult["EVENT_ID"])) {?>
                <label class="ipr-events-edit__label ui-ctl ui-ctl-checkbox">
                    <input class="ipr-events-edit__checkbox ui-ctl-element" name="ACTIVE" type="checkbox" <?= $checked ?>>
                    <div class="ui-ctl-label-text"><?= Loc::getMessage("IPR_EVENTS_EDIT_ACTIVE") ?></div>
                    <span data-hint="<?= Loc::getMessage("IPR_EVENTS_EDIT_ACTIVE_HINT") ?>"></span>
                </label>
            <?}?>
            <label class="ui-ctl">
                <span class="ui-ctl-label-text"><?= Loc::getMessage("IPR_EVENTS_EDIT_NAME") ?></span>
                <div class="ui-ctl ui-ctl-textbox ui-ctl-block ui-ctl-w100 ui-ctl-md">
                    <input class="ui-ctl-element" name="NAME" type="text" value="<?= $name ?>">
                </div>
            </label>
            <label class="ui-ctl">
                <span class="ui-ctl-label-text"><?= Loc::getMessage("IPR_EVENTS_EDIT_DESCRIPTION") ?></span>
                <div class="ui-ctl ui-ctl-textbox ui-ctl-textarea ui-ctl-no-resize">
                    <textarea class="ui-ctl-element" name="DETAIL_TEXT"><?= $detailtext ?></textarea>
                </div>
            </label>
            <label class="ui-ctl">
                <span class="ui-ctl-label-text">
                    <?= Loc::getMessage("IPR_EVENTS_EDIT_DATE") ?>
                    <span data-hint="<?= Loc::getMessage("IPR_EVENTS_EDIT_DATE_HINT") ?>"></span>
                </span>
                <div class="ipr-events-edit__tag-selector">
                    <div class="ui-tag-selector-outer-container">
                        <div class="ui-tag-selector-container">
                            <div class="ui-tag-selector-items" id="LINK_EVENT">
                                <span class="ui-tag-selector-item ui-tag-selector-add-button">
                                    <span class="ui-tag-selector-add-button-caption ipr-events-edit__event-add"><?= Loc::getMessage("IPR_EVENTS_EDIT_DATE_ADD") ?></span>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </label>
            <label class="ui-ctl">
                <span class="ui-ctl-label-text"><?= Loc::getMessage("IPR_EVENTS_EDIT_DURATION") ?></span>
                <div class="ui-ctl ui-ctl-textbox ui-ctl-block ui-ctl-w100 ui-ctl-md">
                    <input class="ui-ctl-element ithive-events-edit-num" name="DURATION" type="number" min="0" step="1" pattern="\d+" value="<?= $duration ?>">
                </div>
            </label>
            <div class="ui-ctl">
                <span class="ui-ctl-label-text"><?= Loc::getMessage("IPR_EVENTS_EDIT_REMIND") ?></span>
                <div class="ui-ctl ui-ctl-textbox ui-ctl-block ui-ctl-w100 ui-ctl-md">
                    <div class="ipr-events-edit__tag-selector" id="REMIND"></div>
                </div>
            </div>
            <div class="ui-ctl">
                <span class="ui-ctl-label-text"><?= Loc::getMessage("IPR_EVENTS_EDIT_HOST") ?></span>
                <div class="ui-ctl ui-ctl-textbox ui-ctl-block ui-ctl-w100 ui-ctl-md">
                    <div class="ipr-events-edit__tag-selector" id="HOST"></div>
                </div>
            </div>
            <div class="ui-ctl">
                <span class="ui-ctl-label-text"><?= Loc::getMessage("IPR_EVENTS_EDIT_PLACE") ?></span>
                <div class="ui-select ui-ctl ui-ctl-after-icon ui-ctl-dropdown">
                    <div class="ui-ctl-after ui-ctl-icon-angle"></div>
                    <input class="ipr-events-edit__place ui-ctl-element" name="PLACE" type="text" value="<?= $placeName ?>" data-room="<?= $placeId ?>">
                </div>
            </div>
            <div class="ui-ctl">
                <span class="ui-ctl-label-text"><?= Loc::getMessage("IPR_EVENTS_EDIT_SECTION") ?></span>
                <div class="ui-ctl ui-ctl-textbox ui-ctl-block ui-ctl-w100 ui-ctl-md">
                    <div class="ipr-events-edit__tag-selector" id="SECTION_ID"></div>
                </div>
            </div>
            <?if (
                ($offer && (int) $arResult["EVENT_ID"] === 0) ||
                ((int) $arResult["EVENT_ID"] > 0 && $link)
            ) {
                $disabled = $link ? "disabled" : "";
            ?>
                <label class="ui-ctl">
                    <span class="ui-ctl-label-text"><?= Loc::getMessage("IPR_EVENTS_EDIT_LINK") ?></span>
                    <div class="ui-ctl ui-ctl-textbox ui-ctl-block ui-ctl-w100 ui-ctl-md">
                        <input class="ui-ctl-element" name="LINK" type="text" value="<?= $link ?>" <?= $disabled ?>>
                    </div>
                </label>
            <?}?>
            <?if (
                ($offer && (int) $arResult["EVENT_ID"] === 0) ||
                ((int) $arResult["EVENT_ID"] > 0 && $price)
            ) {
                $disabled = $price ? "disabled" : "";
            ?>
                <label class="ui-ctl">
                    <span class="ui-ctl-label-text"><?= Loc::getMessage("IPR_EVENTS_EDIT_PRICE") ?></span>
                    <div class="ui-ctl ui-ctl-textbox ui-ctl-block ui-ctl-w100 ui-ctl-md">
                        <input class="ui-ctl-element ithive-events-edit-num" name="PRICE" type="number" min="0" step="1" pattern="\d+" value="<?= $price ?>" <?= $disabled ?>>
                    </div>
                </label>
            <?}?>
            <?if ($offer && (int) $arResult["EVENT_ID"] > 0) {?>
                <label class="ui-ctl">
                    <span class="ui-ctl-label-text"><?= Loc::getMessage("IPR_EVENTS_EDIT_CREATED") ?></span>
                    <a href="/company/personal/user/<?= $info["CREATED_BY"]["ID"] ?>/"><?= $info["CREATED_BY"]["NAME"] ?></a>
                </label>
            <?}?>
        </div>
        <div class="ipr-events-edit__right">
            <?php
            $APPLICATION->IncludeComponent("ithive:competence.list", "ontheplace", [
                "REQUIRED_IDS" => $info["REQUIRED"] ?? [],
                "RECOMMENDED_IDS" => $info["RECOMMENDED"] ?? [],
            ]);
            ?>
        </div>
    </form>
    <dialog class="ipr-events-edit__rooms ipr-events-edit-rooms ithive-dialog">
        <?if ($arResult["ROOMS"]) {?>
            <?foreach ($arResult["ROOMS"] as $room) {
                $class = ((int) $room["ID"] === (int) $placeId) ? "ipr-events-edit-rooms__btn_selected" : "";
            ?>
                <button class="ipr-events-edit-rooms__btn <?= $class ?>" style="--rColor: <?= $room["COLOR"] ?>" data-id="<?= $room["ID"] ?>">
                    <?= $room["NAME"] ?>
                </button>
            <?}?>
        <?}?>
    </dialog>
    <dialog class="ipr-events-edit__remove ipr-events-edit-remove ithive-dialog">
        <div class="ipr-events-edit-remove__container ithive-dialog-container ithive-dialog-container_min">
            <p class="ithive-dialog-text"><?= Loc::getMessage("IPR_EVENTS_EDIT_DATE_REMOVE"); ?></p>
            <div class="ithive-dialog-buttons">
                <button class="ipr-events-edit-remove__confirm ui-btn ui-btn-success"><?= Loc::getMessage("IPR_EVENTS_EDIT_DATE_REMOVE_OK"); ?></button>
                <button class="ipr-events-edit-remove__close ui-btn ui-btn-light-border"><?= Loc::getMessage("IPR_EVENTS_EDIT_DATE_REMOVE_CANCEL"); ?></button>
            </div>
        </div>
    </dialog>
    <template id="ipr-events-edit-template">
        <div class="ui-tag-selector-item ui-tag-selector-tag">
            <div class="ui-tag-selector-tag-content">
                <a class="ui-tag-selector-tag-title" href=""></a>
            </div>
            <div class="ui-tag-selector-tag-remove"></div>
        </div>
    </template>
</div>
<?php
$APPLICATION->IncludeComponent("bitrix:ui.button.panel", "", [
    "ALIGN" => "left",
    "BUTTONS" => [
        [
            "TYPE" => "custom",
            "LAYOUT" => $buttonSave,
        ],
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
        
        new IprEventsEdit({
            calendarUrl: '<?= $arResult["CALENDAR_URL"] ?>',
            eventId: <?= $arParams["ID"] ?>,
            events: <?= Json::encode($linkEvents) ?>,
            hostSelected: <?= Json::encode($host) ?>,
            iblockId: <?= $arResult["IBLOCK_ID"] ?>,
            locationList: <?= Json::encode($arResult["ROOMS"]) ?>,
            offer: <?= $offer ?>,
            remindList: <?= Json::encode($arResult["REMIND_LIST"]) ?>,
            remindSelected: <?= Json::encode($arResult["REMIND_SELECTED"]) ?>,
            sections: <?= Json::encode($arResult["SECTIONS"]) ?>,
            sectionSelected: <?= $sectionSelected ?>,
        });

        BX.UI.Hint.init(document.querySelector(".ipr-events-edit"));
    });
</script>