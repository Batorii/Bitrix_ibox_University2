<?php

use Bitrix\Main\Localization\Loc;
use IPR\Element;

require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php");
Loc::loadMessages($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/ithive.ipr/public/university/index.php");

$APPLICATION->SetTitle(Loc::getMessage("MENU_BOARD_EVENTS"));
$APPLICATION->IncludeComponent(
	"ithive:ipr.events",
	"",
	[
		"CACHE_FILTER" => "N",
		"CACHE_GROUPS" => "Y",
		"CACHE_TIME" => "36000000",
		"CACHE_TYPE" => "N",
		"IBLOCK_ID" => Element::getIblockIdByCode("ipr_events"),
		"IBLOCK_TYPE" => "ku",
		"SEF_FOLDER" => "/university/events/",
		"SEF_URL_TEMPLATES" => [
            "list" => "/",
            "show" => "#ID#/#TYPE#/",
            "calendar" => "calendar/",
            "calendarAdd" => "calendar/add/",
            "offers" => "offers/",
            "showOffers" => "offers/#ID#/#TYPE#/",
		],
	],
	false
); ?>

<?php
require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php");