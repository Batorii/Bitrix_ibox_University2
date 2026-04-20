<?php

use Bitrix\Main\Context;

/** @global CMain $APPLICATION */

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");

$request = Context::getCurrent()->getRequest()->toArray();

CJSCore::Init("sidepanel");

$APPLICATION->IncludeComponent(
    'bitrix:ui.sidepanel.wrapper',
    '',
    [
        'POPUP_COMPONENT_NAME' => 'ithive:ipr.add',
        'POPUP_COMPONENT_TEMPLATE_NAME' => '',
        'POPUP_COMPONENT_PARAMS' => is_array($request) ? $request : [$request],
        'USE_UI_TOOLBAR' => 'N',
        'PAGE_MODE' => false,
        'PAGE_MODE_OFF_BACK_URL' => $_SERVER['HTTP_REFERER']
    ],
);
