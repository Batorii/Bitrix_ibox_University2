<?php
require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php");
use Bitrix\Main\Application;

CModule::IncludeModule('ithive.ipr');
global $APPLICATION;
$request = Application::getInstance()->getContext()->getRequest();
$userId = $request->getPost("user_id");

$APPLICATION->IncludeComponent(
    "ithive:personal.cabinet.competencies",
    "left_block",
    array(
        "USER_ID" => $userId,
        "ALL_AVAILABLE_COMPETENCIES" => "Y"
    )
);
die();