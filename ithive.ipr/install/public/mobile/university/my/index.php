<?php
/**
 * S.N.M. router
 * @global CMain $APPLICATION
 */

require($_SERVER['DOCUMENT_ROOT'] . '/mobile/headers.php');
require($_SERVER['DOCUMENT_ROOT'] . '/bitrix/header.php');

$APPLICATION->IncludeComponent(
    'ithive:mobile.ithive.my.education',
    '',
    [
        'PAGE_SIZE' => 20
    ],
    false
);

require($_SERVER['DOCUMENT_ROOT'] . '/bitrix/footer.php');
