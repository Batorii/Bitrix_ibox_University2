<?php
/** @global CMain $APPLICATION */
use Bitrix\Main\Context;
require_once($_SERVER['DOCUMENT_ROOT'] . "/bitrix/modules/main/include/prolog_before.php");
$requestData = Context::getCurrent()->getRequest()->toArray();
if ($requestData['IS_MOBILE']) {
    require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
    $APPLICATION->IncludeComponent(
        'ithive:ipr.action.detail',
        $requestData['TEMPLATE_ID'],
        $requestData
    );
    require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");
} else {
    $GLOBALS['APPLICATION']->IncludeComponent(
        'bitrix:ui.sidepanel.wrapper',
        '',
        [
            'POPUP_COMPONENT_NAME' => 'ithive:ipr.action.detail',
            'POPUP_COMPONENT_TEMPLATE_NAME' => $requestData['TEMPLATE_ID'],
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
