<?php
require_once $_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php";
?>
<?php
$APPLICATION->IncludeComponent('bitrix:ui.sidepanel.wrapper', '', [
    'POPUP_COMPONENT_NAME' => 'ithive:ipr.indicators.list',
    'POPUP_COMPONENT_TEMPLATE_NAME' => '.default',
    'POPUP_COMPONENT_PARAMS' => [
        'COMPETENCE_ID' => $_REQUEST['COMPETENCE_ID'] ?: 0,
        'SELECTED_INDICATOR_IDS' => $_REQUEST['SELECTED_INDICATOR_IDS'] ?: [],
    ],
    'PAGE_MODE' => false,
    'PAGE_MODE_OFF_BACK_URL' => '/university/',
]);
?>
<?php
require_once $_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php";
?>