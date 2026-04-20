<?php
/** @global CMain $APPLICATION */
use Bitrix\Main\Context;
require_once($_SERVER['DOCUMENT_ROOT'] . "/bitrix/modules/main/include/prolog_before.php");
$requestData = Context::getCurrent()->getRequest()->toArray();
if ($requestData['IS_MOBILE']) {
    require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
    $APPLICATION->IncludeComponent(
        'ithive:ipr.users.grid',
        '',
        $requestData
    );
    require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");
} else {
    $GLOBALS['APPLICATION']->IncludeComponent(
        'bitrix:ui.sidepanel.wrapper',
        '',
        [
            'POPUP_COMPONENT_NAME' => 'ithive:ipr.users.grid',
            'POPUP_COMPONENT_TEMPLATE_NAME' => '',
            'POPUP_COMPONENT_PARAMS' => $requestData,
            'USE_UI_TOOLBAR' => 'N',
            'EDITABLE_TITLE_DEFAULT' => 'Y',
            'BUTTONS' => [
                'close' => [
                    'LINK' => '#',
                    'TYPE' => 'close',
                ]
            ]
        ]
    );
}
