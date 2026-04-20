<?php

use Bitrix\Main\Localization\Loc;

include_once $_SERVER['DOCUMENT_ROOT'] . '/bitrix/header.php';

Loc::loadMessages($_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/ithive.ipr/public/university/ontheplace/index.php');
$APPLICATION->SetTitle(Loc::getMessage('TITLE'));
?>
<?php
$APPLICATION->IncludeComponent(
    'ithive:ipr.ontheplace',
    '',
    [],
    false
);?>
<?php include_once $_SERVER['DOCUMENT_ROOT'] . '/bitrix/footer.php'; ?>