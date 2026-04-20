<?php
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");

use Bitrix\Main\Config\Option;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Page\Asset;

CJSCore::Init("sidepanel");
$templateId = '';
if ($_POST['action'] == "edit"){
    $templateId = $_POST["template_id"];
}
$APPLICATION->IncludeComponent(
    "bitrix:ui.sidepanel.wrapper",
    "",
    [
        "POPUP_COMPONENT_NAME" => "ithive:ipr.programtemplates.edit",
        "POPUP_COMPONENT_TEMPLATE_NAME" => "",
        "POPUP_COMPONENT_PARAMS" => [
            "ACTION" => $_POST['action'],
            "TEMPLATE_ID" => $templateId
        ],
        "USE_UI_TOOLBAR" => "N",
        "PAGE_MODE" => false,
        'PAGE_MODE_OFF_BACK_URL' => $_SERVER['HTTP_REFERER']
    ],
);

?>
