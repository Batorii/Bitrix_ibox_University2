<?php
require_once($_SERVER['DOCUMENT_ROOT'] . "/bitrix/modules/main/include/prolog_before.php");
global $APPLICATION;
$APPLICATION->IncludeComponent(
    'bitrix:ui.sidepanel.wrapper',
    '',
    [
        'POPUP_COMPONENT_NAME' => 'ithive:competenties.edit.actions',
        'POPUP_COMPONENT_TEMPLATE_NAME' => '',
        'POPUP_COMPONENT_PARAMS' => [
            'action_type'=>$_REQUEST['action_type'],
            'selector'=>$_REQUEST['selector']
        ],
        "USE_UI_TOOLBAR" => "Y"
    ]
);
?>