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

Extension::load(["date", "ui.icons", "ui.forms", "ui.alerts", "ui.select", "ui.entity-selector", "calendar_planner"]);
Loc::loadMessages(__FILE__);

$title = ((int) $arResult["STEP"] === 1) ? Loc::getMessage("IPR_EVENTS_CALENDAR_TITLE_CATEGORY") : Loc::getMessage("IPR_EVENTS_CALENDAR_TITLE_EVENT", ["#NAME#" => $arResult["DATA"]["NAME"]]);

$APPLICATION->SetTitle($title);

$jsParams = Json::encode($arResult["DATA"]);
$host = [["id" => $arResult["DATA"]["HOST"]["ID"], "entityId" => "user", "title" => $arResult["DATA"]["HOST"]["NAME"]]];
$placeId = ($arResult["DATA"]["PLACE"]["ID"] > 0) ? $arResult["DATA"]["PLACE"]["ID"] : "";
$placeName = $arResult["DATA"]["PLACE"]["NAME"] ?: "";

$bSaveText = ((int) $arResult["STEP"] === 1) ? Loc::getMessage("IPR_EVENTS_CALENDAR_CHOOSE") : Loc::getMessage("IPR_EVENTS_CALENDAR_SAVE");
$buttonSave =  '<button class="ui-btn ui-btn-success" id="ipr-events-calendar-save" type="submit" form="form-calendar">' . $bSaveText . '</button>';
$buttonClose =  '<button class="ui-btn ui-btn-link" onclick="BX.SidePanel.Instance.getTopSlider().close();">' . Loc::getMessage("IPR_EVENTS_CALENDAR_CLOSE") . '</button>';
?>
<div class="ipr-events-calendar">
    <form class="ipr-events-calendar__form" id="form-calendar" name="form-calendar" action="<?= $arResult["CALENDAR_URL"] ?>?IFRAME=Y&IFRAME_TYPE=SIDE_SLIDER" method="post">
        <?if ((int) $arResult["STEP"] === 1) {?>
            <input type="hidden" name="DATE" value="<?= $arResult["DATA"]["DATE"] ?>">
            <input type="hidden" name="TIME_START" value="<?= $arResult["DATA"]["TIME_START"] ?>">
            <input type="hidden" name="TIME_END" value="<?= $arResult["DATA"]["TIME_END"] ?>">
            <div class="ui-ctl">
                <span class="ui-ctl-label-text"><?= Loc::getMessage("IPR_EVENTS_CALENDAR_SECTION") ?></span>
                <input type="hidden" name="SECTION">
                <div class="ui-ctl ui-ctl-textbox ui-ctl-block ui-ctl-w100 ui-ctl-md">
                    <div class="ipr-events-calendar__tag-selector" id="SECTION"></div>
                </div>
            </div>
            <div class="ui-ctl">
                <span class="ui-ctl-label-text"><?= Loc::getMessage("IPR_EVENTS_CALENDAR_ELEM") ?></span>
                <input type="hidden" name="EVENT_ID">
                <div class="ui-ctl ui-ctl-textbox ui-ctl-block ui-ctl-w100 ui-ctl-md">
                    <div class="ipr-events-calendar__tag-selector" id="EVENT_ID"></div>
                </div>
            </div>
        <?} else {?>
            <input id="ID" name="ID" type="hidden" value="<?= $arResult["EVENT_ID"] ?>">
            <input id="SECTION_ID" name="SECTION_ID" type="hidden" value="<?= $arResult["SECTION_ID"] ?>">
            <input id="NAME" name="NAME" type="hidden" value="<?= $arResult["DATA"]["NAME"] ?>">
            <?if (!empty($arResult["DATA"]["DESCRIPTION"])) {?>
                <div class="ui-ctl">
                    <span class="ui-ctl-label-text"><?= Loc::getMessage("IPR_EVENTS_CALENDAR_DESCRIPTION") ?></span>
                    <p class="ipr-events-calendar__description"><?= $arResult["DATA"]["DESCRIPTION"] ?></p>
                </div>
            <?}?>
            <div class="ui-ctl">
                <span class="ui-ctl-label-text"><?= Loc::getMessage("IPR_EVENTS_CALENDAR_HOST") ?></span>
                <div class="ui-ctl ui-ctl-textbox ui-ctl-block ui-ctl-w100 ui-ctl-md">
                    <input name="HOST" type="hidden" value="">
                    <div class="ipr-events-calendar__tag-selector" id="HOST"></div>
                </div>
            </div>
            <div class="ui-ctl">
                <span class="ui-ctl-label-text"><?= Loc::getMessage("IPR_EVENTS_CALENDAR_PLACE") ?></span>
                <div class="ui-select ui-ctl ui-ctl-after-icon ui-ctl-dropdown">
                    <div class="ui-ctl-after ui-ctl-icon-angle"></div>
                    <input class="ipr-events-calendar__place ui-ctl-element" name="PLACE" type="text" value="<?= $placeName ?>" data-room="<?= $placeId ?>">
                </div>
            </div>
            <div class="ipr-events-calendar__alert ipr-events-calendar__alert_danger ipr-events-calendar__alert_hidden ui-alert ui-alert-danger ui-alert-icon-danger">
                <span class="ui-alert-message"><?= Loc::getMessage("IPR_EVENTS_CALENDAR_ERROR"); ?></span>
            </div>
            <div class="ui-ctl">
                <span class="ui-ctl-label-text"><?= Loc::getMessage("IPR_EVENTS_CALENDAR_REMIND") ?></span>
                <div class="ui-ctl ui-ctl-textbox ui-ctl-block ui-ctl-w100 ui-ctl-md">
                    <input name="REMIND" type="hidden" value="">
                    <div class="ipr-events-calendar__tag-selector" id="REMIND"></div>
                </div>
            </div>
            <div class="ipr-events-calendar__datetime ui-ctl">
                <div class="ui-ctl">
                    <span class="ui-ctl-label-text"><?= Loc::getMessage("IPR_EVENTS_CALENDAR_DATETIME_START") ?></span>
                    <div class="ipr-events-calendar__fields">
                        <input class="ipr-events-calendar__date ui-ctl-element" id="DATE" name="DATE" type="text" value="<?= $arResult["DATA"]["DATE"] ?>" onclick="BX.calendar({ node: this, field: this, bTime: false});">
                        <div class="ui-select ui-ctl ui-ctl-after-icon ui-ctl-dropdown">
                            <div class="ui-ctl-after ui-ctl-icon-angle"></div>
                            <input class="ipr-events-calendar__time ui-ctl-element" id="TIME_START" name="TIME_START" type="text" value="<?= $arResult["DATA"]["TIME_START"] ?>">
                        </div>
                    </div>
                </div>
                <div class="ui-ctl">
                    <span class="ui-ctl-label-text"><?= Loc::getMessage("IPR_EVENTS_CALENDAR_DATETIME_END") ?></span>
                    <div class="ui-select ui-ctl ui-ctl-after-icon ui-ctl-dropdown">
                        <div class="ui-ctl-after ui-ctl-icon-angle"></div>
                        <input class="ipr-events-calendar__time ui-ctl-element" id="TIME_END" name="TIME_END" type="text" value="<?= $arResult["DATA"]["TIME_END"] ?>">
                    </div>
                </div>
            </div>
            <div class="ipr-events-calendar__planner">
                <div class="calendar-planner-wrapper" id="ipr-planner"></div>
            </div>
            <?if (!empty($arResult["DATA"]["DESCRIPTION"])) {?>
                <div class="ipr-events-calendar__alert ipr-events-calendar__alert_warning ui-alert ui-alert-warning ui-alert-icon-info">
                    <span class="ui-alert-message"><?= Loc::getMessage("IPR_EVENTS_CALENDAR_WARNING"); ?></span>
                </div>
            <?}?>
        <?}?>
    </form>
    <?if ((int) $arResult["STEP"] !== 1) {?>
        <dialog class="ipr-events-place__rooms ipr-events-rooms ithive-dialog">
            <?if ($arResult["ROOMS"]) {?>
                <?foreach ($arResult["ROOMS"] as $room) {
                    $class = ((int) $room["ID"] === (int) $placeId) ? "ipr-events-rooms__btn_selected" : "";
                ?>
                    <button class="ipr-events-rooms__btn <?= $class ?>" style="--rColor: <?= $room["COLOR"] ?>" data-id="<?= $room["ID"] ?>">
                        <?= $room["NAME"] ?>
                    </button>
                <?}?>
            <?}?>
        </dialog>
        <dialog class="ipr-events-place__times ipr-events-times ithive-dialog"></dialog>
        <template id="ipr-events-calendar-template-times">
            <button class="ipr-events-times__btn"></button>
        </template>
    <?}?>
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
        
        new IprEventsCalendar({
            data: <?= $jsParams ?>,
            calendarUrl: '<?= $arResult["CALENDAR_URL"] ?>',
            iblockId: <?= $arResult["IBLOCK_ID"] ?>,
            step: <?= $arResult["STEP"] ?>,
            <?if ((int) $arResult["STEP"] === 1) {?>
                sections: <?= Json::encode($arResult["SECTIONS"]) ?>,
                elements: <?= Json::encode($arResult["ELEMENTS"]) ?>,
            <?} else {?>
                eventId: <?= $arResult["EVENT_ID"] ?>,
                hostSelected: <?= Json::encode($host) ?>,
                locationList: <?= Json::encode($arResult["ROOMS"]) ?>,
                plannerData: <?= Json::encode($arResult["PLANNER"]) ?>,
                remindList: <?= Json::encode($arResult["REMIND_LIST"]) ?>,
                remindSelected: <?= Json::encode($arResult["REMIND_SELECTED"]) ?>,
            <?}?>            
        });
    });
</script>