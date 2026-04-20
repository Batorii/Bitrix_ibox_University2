<?php
include $_SERVER['DOCUMENT_ROOT'] . '/bitrix/header.php';
/** @var CMain $APPLICATION */
?>

<?php
$APPLICATION->IncludeComponent(
    "bitrix:ui.sidepanel.wrapper",
    "",
    [
        "POPUP_COMPONENT_NAME" => "ithive:ipr.course.review.add",
        "POPUP_COMPONENT_TEMPLATE_NAME" => "",
        "POPUP_COMPONENT_PARAMS" => [

        ],
        "USE_UI_TOOLBAR" => "N",
        "PAGE_MODE" => false,
        "BUTTONS" => [
            'save',
            'close'
        ]
    ],
);
?>