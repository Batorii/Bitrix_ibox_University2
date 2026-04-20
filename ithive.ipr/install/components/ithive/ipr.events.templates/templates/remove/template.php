<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Main\Localization\Loc;
use Bitrix\Main\UI\Extension;

/**
 * @var CMain $APPLICATION
 * @var string $templateFolder
 */

Extension::load(["ui.alerts", "ui.icons", "ipr_calendar_event"]);
Loc::loadMessages(__FILE__);

if ($arResult["ELEMENT"]["NAME"]) {
    $APPLICATION->SetTitle(Loc::getMessage("IPR_EVENTS_DELETE_TITLE", ["#NAME#" => $arResult["ELEMENT"]["NAME"]]));
}

$info = $arResult["ELEMENT"];
$arIpr = $arResult["IPR"];
$btnClass = ($info["REQUIRED"] || $info["RECOMMENDED"]) ? "ui-btn-danger" : "ui-btn-success";
$buttonDelete = '<button class="ui-btn ' . $btnClass . '" id="ipr-events-delete-confirm">' . Loc::getMessage("IPR_EVENTS_DELETE_APPRUVED") . '</button>';
$buttonClose =  '<button class="ui-btn ui-btn-link" onclick="BX.SidePanel.Instance.getTopSlider().close();">' . Loc::getMessage("IPR_EVENTS_DELETE_CLOSE") . '</button>';
?>
<div class="ipr-events-delete">
    <div class="ipr-events-delete__container">
        <div class="ipr-events-delete__item">
            <?if ($info["REQUIRED"] || $info["RECOMMENDED"]) {?>
                <div class="ui-alert ui-alert-danger ui-alert-icon-danger">
                    <span class="ui-alert-message"><?= Loc::getMessage("IPR_EVENTS_DETELE_ERROR") ?></span>
                </div>
            <?} else {?>
                <div class="ui-alert ui-alert-success">
                    <span class="ui-alert-message"><?= Loc::getMessage("IPR_EVENTS_DETELE_ALERT") ?></span>
                </div>
            <?}?>
        </div>
        <div class="ipr-events-delete__item">
            <h2 class="ipr-events-delete__title"><?= Loc::getMessage("IPR_EVENTS_DETELE_TITLE_COMP") ?></h2>
            <table class="ipr-events-delete__table">
                <thead class="ipr-events-delete__thead">
                    <tr class="ipr-events-delete__row">
                        <td class="ipr-events-delete__col"><?= Loc::getMessage("IPR_EVENTS_DETELE_REQUIRED_COMP") ?></td>
                        <td class="ipr-events-delete__col"><?= Loc::getMessage("IPR_EVENTS_DETELE_RECOMMENDED_COMP") ?></td>
                    </tr>
                </thead>
                <tbody class="ipr-events-delete__tbody">
                    <tr class="ipr-events-delete__row">
                        <td class="ipr-events-delete__col">
                            <?if ($info["REQUIRED"]) {?>
                                <?$APPLICATION->IncludeComponent("ithive:ipr.competencies.view", "", [
                                    "COMPETENCY_IDS" => $info["REQUIRED"],
                                ]);?>
                            <?} else {?>
                                0
                            <?}?>
                        </td>
                        <td class="ipr-events-delete__col">
                            <?if ($info["RECOMMENDED"]) {?>
                                <?$APPLICATION->IncludeComponent("ithive:ipr.competencies.view", "", [
                                    "COMPETENCY_IDS" => $info["RECOMMENDED"],
                                ]);?>
                            <?} else {?>
                                0
                            <?}?>
                        </td>
                    </tr>
                </tbody>
            </table>
            <?if ($info["LINK_EVENT"]) {?>
                <div class="ui-alert ui-alert-warning ui-alert-icon-info">
                    <span class="ui-alert-message"><?= Loc::getMessage("IPR_EVENTS_DETELE_WARNINIG_DATES") ?></span>
                </div>
            <?}?>
        </div>
        <?if ($info["LINK_EVENT"]) {?>
            <div class="ipr-events-delete__item">
                <h2 class="ipr-events-delete__title"><?= Loc::getMessage("IPR_EVENTS_DETELE_TITLE_DATES") ?></h2>
                <div class="ipr-events-delete__events">
                    <?foreach ($info["LINK_EVENT"] as $k => $arEvents) {
                        $cl = ($k > 0) ? " ipr-events-delete__links_hidden" : "";
                        $first = array_key_first($arEvents);
                        $cl .= str_contains($arEvents[$first]["DATE_FROM"], "/") ? " ipr-events-delete__links_large" : "";
                    ?>
                        <div class="ipr-events-delete__links<?= $cl ?>">
                            <?foreach ($arEvents as $id => $event) {
                                $evCl = !$event["FUTURE"] ? "ipr-events-delete__date_gray" : "";
                            ?>
                                <a class="ipr-events-delete__date <?= $evCl ?>" data-ev-id="<?= $id ?>" data-ev-from="<?= $event["DATE_FROM_LINK"] ?>" href="<?= $event["URL"] ?>"><?= $event["DATE_FROM"] ?></a>
                                <?$index = ($index === 4) ? 0 : $index+1;?>
                            <?}?>
                        </div>
                    <?}?>
                    <?if (count($info["LINK_EVENT"]) > 1) {?>
                        <a class="ipr-events-delete__more" href="javascript:void(0);"><?= Loc::getMessage("IPR_EVENTS_DELETE_LINK_MORE") ?></a>
                    <?}?>
                </div>
                <?if ($arIpr) {?>
                    <div class="ui-alert ui-alert-warning ui-alert-icon-info">
                        <span class="ui-alert-message"><?= Loc::getMessage("IPR_EVENTS_DETELE_WARNINIG_CARDS") ?></span>
                    </div>
                <?}?>
            </div>
        <?}?>
        <?if ($arIpr) {?>
            <div class="ipr-events-delete__item">
                <h2 class="ipr-events-delete__title"><?= Loc::getMessage("IPR_EVENTS_DETELE_TITLE_CARDS") ?></h2>
                <table class="ipr-events-delete__table ipr-events-delete__iprs">
                    <thead class="ipr-events-delete__thead">
                        <tr class="ipr-events-delete__row">
                            <td class="ipr-events-delete__col"><?= Loc::getMessage("IPR_EVENTS_DELETE_CARDS_TITLE") ?></td>
                            <td class="ipr-events-delete__col"><?= Loc::getMessage("IPR_EVENTS_DELETE_CARDS_NAME") ?></td>
                            <td class="ipr-events-delete__col"><?= Loc::getMessage("IPR_EVENTS_DELETE_CARDS_STATUS") ?></td>
                        </tr>
                    </thead>
                    <tbody class="ipr-events-delete__tbody">
                        <?foreach ($arIpr as $ipr) {
                            $photo = !empty($ipr["USER"]["PHOTO"]) ? "style='--ui-icon-service-bg-image: url({$ipr["USER"]["PHOTO"]});'" : "";
                        ?>
                            <tr class="ipr-events-delete__row">
                                <td class="ipr-events-delete__col">
                                    <a class="ipr-events-delete__ipr" href="<?= $ipr["DETAIL_URL"] ?>"><?= $ipr["NAME"] ?></a>
                                </td>
                                <td class="ipr-events-delete__col">
                                    <div class="ipr-events-delete__user ipr-events-user ui-icon-common-user" <?= $photo ?>>
                                        <div class="ipr-events-user__info">
                                            <a class="ipr-events-user__link" href="<?= $ipr["USER"]["URL"] ?>"><?= $ipr["USER"]["NAME"] ?></a>
                                            <?if (!empty($ipr["USER"]["POSITION"])) {?>
                                                <p class="ipr-events-user__position"><?= $ipr["USER"]["POSITION"] ?></p>
                                            <?}?>
                                        </div>
                                    </div>
                                </td>
                                <td class="ipr-events-delete__col">
                                    <p class="ipr-events-delete__status ipr-events-delete__status_<?= mb_strtolower($ipr["STATUS"]["XML"]) ?>"><?= $ipr["STATUS"]["NAME"] ?></p>
                                </td>
                            </tr>
                        <?}?>
                    </tbody>
                </table>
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
            "LAYOUT" => $buttonDelete,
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

        new IprEventsRemove({
            eventId: <?= $arResult["ELEMENT"]["ID"] ?>,
            iblockId: <?= $arResult["IBLOCK_ID"] ?>
        });
        
        new IprCalendarEvents({
            selector: "[data-ev-id]",
            dataId: "ev-id",
            dataFrom: "ev-from",
            classHidden: "ipr-events-delete__links_hidden",
            selectorMore: ".ipr-events-delete__more",
        });
    });
</script>
