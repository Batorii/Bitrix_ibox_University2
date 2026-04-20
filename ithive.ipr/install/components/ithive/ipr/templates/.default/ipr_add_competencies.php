<?php

$APPLICATION->IncludeComponent(
    'bitrix:ui.sidepanel.wrapper',
    '',
    [
        'POPUP_COMPONENT_NAME' => 'ithive:ipr.add.competencies',
        'POPUP_COMPONENT_TEMPLATE_NAME' => '',
        "USE_UI_TOOLBAR" => "Y",
        'POPUP_COMPONENT_PARAMS' => [
            "PROGRAM_ID" => $arResult["VARIABLES"]["ELEMENT_ID"],
            "USER_ID" => $arResult["VARIABLES"]["USER_ID"],
        ]
    ]
);