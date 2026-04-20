<?php
/** @global CMain $APPLICATION */

use Bitrix\Main\Context;

require_once($_SERVER['DOCUMENT_ROOT'] . "/bitrix/modules/main/include/prolog_before.php");
$requestData = Context::getCurrent()->getRequest()->toArray();

$GLOBALS['APPLICATION']->IncludeComponent(
    'bitrix:ui.sidepanel.wrapper',
    '',
    [
        'POPUP_COMPONENT_NAME' => 'ithive:tests.success.add',
        'POPUP_COMPONENT_TEMPLATE_NAME' => '',
        'POPUP_COMPONENT_PARAMS' => $requestData,
        'USE_UI_TOOLBAR' => 'N',
        'EDITABLE_TITLE_DEFAULT' => 'Y',
    ]
);

