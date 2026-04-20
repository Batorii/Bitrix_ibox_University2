<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/bitrix/header.php';

use Bitrix\Main\Context;
use Bitrix\Main\Loader;
use IPR\Helpers\Url;

$request = Context::getCurrent()->getRequest();
Loader::includeModule('ithive.ipr');
?>
<?php
$APPLICATION->IncludeComponent(
    'bitrix:ui.sidepanel.wrapper',
    '',
    [
        'POPUP_COMPONENT_NAME' => 'ithive:ipr.ontheplace.remove',
        'POPUP_COMPONENT_TEMPLATE_NAME' => '',
        'POPUP_COMPONENT_PARAMS' => [
            'ID' => $request['ID'],
        ],
        'USE_PADDING' => false,
        'PAGE_MODE' => false,
        'PAGE_MODE_OFF_BACK_URL' => Url::ontheplaceList(),
    ]
);
?>
<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/bitrix/footer.php'; ?>