<?
require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php");
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Application;

Loc::loadMessages($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/ithive.ipr/tools/ithive.ipr/include_component_ithive_ipr.php");

CModule::IncludeModule('ithive.ipr');

$request = Application::getInstance()->getContext()->getRequest();
$userId = $request->getPost("user_id");

$APPLICATION->IncludeComponent(
    "ithive:personal.cabinet.program.info",
    "",
    [
        "USER_ID" => $userId,
    ]
);
