<?php
use Bitrix\Main\Config\Option;

$MESS['IOD_USER_URL_TEMPLATE'] = Option::get('intranet', 'path_user', '/company/personal/user/#USER_ID#/', SITE_ID);
$MESS['IOD_PRIVATE_VALUE_TEMPLATE'] = '<a href="#URL#">#FULL_NAME#</a>';