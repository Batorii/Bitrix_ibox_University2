<?php



$APPLICATION->IncludeComponent(
    'bitrix:ui.sidepanel.wrapper',
    '',
    [
        'POPUP_COMPONENT_NAME' => 'ithive:ipr.add.competence.action',
        'POPUP_COMPONENT_TEMPLATE_NAME' => $arResult["VARIABLES"]["ACTION_CODE"],
        "USE_UI_TOOLBAR" => "Y",
        'POPUP_COMPONENT_PARAMS' => [
            "PROGRAM_ID" => $arResult["VARIABLES"]["ELEMENT_ID"],
            "USER_ID" => $arResult["VARIABLES"]["USER_ID"],
            "ACTION_CODE" => $arResult["VARIABLES"]["ACTION_CODE"],
            "COMPETENCE_ID" => $arResult["VARIABLES"]["COMPETENCE_ID"],
        ]
    ]
);
