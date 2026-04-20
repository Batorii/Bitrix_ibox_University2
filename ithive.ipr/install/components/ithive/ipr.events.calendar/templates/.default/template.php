<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

/** @var array $arParams */
/** @var array $arResult */
/** @global CMain $APPLICATION */
/** @global CUser $USER */
/** @global CDatabase $DB */
/** @var CBitrixComponentTemplate $this */
/** @var string $templateName */
/** @var string $templateFile */
/** @var string $templateFolder */
/** @var string $componentPath */
/** @var CBitrixComponent $component */

CJSCore::Init(["sidepanel"]);
?>

<div id="ithive-calendar-preloader">
    <div class="main-ui-loader main-ui-show" data-is-shown="false">
        <svg class="main-ui-loader-svg" viewBox="25 25 50 50">
            <circle class="main-ui-loader-svg-circle" cx="50" cy="50" r="20" fill="none"
        stroke-miterlimit="10"></circle>
        </svg>
    </div>
</div>

<?$APPLICATION->IncludeComponent(
    "bitrix:calendar.grid",
    "",
    array(
        "CALENDAR_TYPE" => "company_calendar",
        "OWNER_ID" => 0,
        "ALLOW_SUPERPOSE" => "N",
        "ALLOW_RES_MEETING" => "Y"
    )
);?>

<script>
    new IprCalendarCustom({
        dates: <?= \CUtil::PhpToJSObject($arResult["DATES"]) ?>,
        eventIds: <?= \CUtil::PhpToJSObject($arResult["EVENT_IDS"]) ?>,
        isEdit: <?= $arResult["IS_EDIT"] ?>,
        sectionIds: <?= \CUtil::PhpToJSObject(array_keys($arResult["SECTIONS"])) ?>,
        calendarUrl: '<?= $arResult["CALENDAR_URL"] ?>',
    });
</script>