<?php
$APPLICATION->IncludeComponent(
    'bitrix:ui.sidepanel.wrapper',
    '',
    [
        'POPUP_COMPONENT_NAME' => 'ithive:personal.cabinet.sidepanel',
        'POPUP_COMPONENT_TEMPLATE_NAME' => '',
        "USE_UI_TOOLBAR" => "Y",
        'POPUP_COMPONENT_PARAMS' => [
            "USER_ID" => $arResult["VARIABLES"]["USER_ID"],
        ]
    ]
);