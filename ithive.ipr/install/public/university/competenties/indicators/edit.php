<?php
require_once $_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php";
?>
<?php
$APPLICATION->IncludeComponent('bitrix:ui.sidepanel.wrapper', '', [
    'POPUP_COMPONENT_NAME' => 'ithive:ipr.indicator.edit',
    'POPUP_COMPONENT_TEMPLATE_NAME' => '.default',
    'POPUP_COMPONENT_PARAMS' => [
        'ID' => $_REQUEST['INDICATOR_ID'] ?? 0,
        'COMPETENCE_ID' => $_REQUEST['COMPETENCE_ID'] ?? [],
    ],
    'PAGE_MODE' => false,
    'PAGE_MODE_OFF_BACK_URL' => '/university/',
]);
?>
<?php
require_once $_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php";
?>