<?php
define('STOP_STATISTICS', true);
define('NO_AGENT_STATISTIC','Y');
define('BX_SECURITY_SHOW_MESSAGE', true);

use \Bitrix\Main\Localization\Loc;

$_GET["IFRAME"] = "";
?>
<style>
    #header, #layout-left-column, .bx-layout-inner-inner-top-row {
        display: none;
    }
    .bx-layout-inner-inner-cont {
        padding-right: 0px;
    }
    .calendar-planner-wrapper, .calendar-planner-wrapper, .calendar-planner-main-container {
        width: 100% !important;
    }

    .calendar-page-link-btn, .calendar-slider-view-buttonset {
        display: none !important;
    }
</style>
<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
Loc::loadMessages(__FILE__);
IncludeModuleLangFile($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/intranet/public/about/calendar.php");
$APPLICATION->SetAdditionalCss("/bitrix/components/bitrix/calendar.grid/templates/.default/style.css");
$APPLICATION->SetAdditionalCss("/bitrix/js/calendar/new/calendar.css");
CJSCore::Init(array("jquery"));

if (!CModule::IncludeModule("calendar"))
    return ShowError("EC_CALENDAR_MODULE_NOT_INSTALLED");

$arEvent = CCalendarEvent::GetById($_REQUEST['EVENT_ID']);


$APPLICATION->IncludeComponent(
    "bitrix:calendar.view.slider",
    "",
    Array(
        "id" => $_REQUEST['EVENT_ID'],
        "event" => $arEvent,
    )
);?>
<script>
    $('.ui-alert-message').text('<?=Loc::getMessage("IPR_EVENT_NOT_AVAILABLE")?>');
    BX.ready(function() {
        $(".calendar-slider-detail-timeline").removeClass("hidden");
    });
</script>
