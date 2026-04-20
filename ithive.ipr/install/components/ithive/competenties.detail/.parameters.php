<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}
use Bitrix\Main\Localization\Loc;
$arComponentParameters = [
    'GROUPS' => [],
    'PARAMETERS' => [
        'SEF_MODE' => [
            'ipr_list' => [
                'NAME' => Loc::getMessage('T_IBLOCK_SEF_PAGE_HR_CANDIDATES'),
                'DEFAULT' => 'company/personal/user/#USER_ID#/',
                'VARIABLES' => []
            ],
            'ipr_detail' => [
                'NAME' => Loc::getMessage('T_IBLOCK_IPR_DETAIL'),
                'DEFAULT' => '/company/personal/user/#USER_ID#/ipr/show/#ELEMENT_ID#/',
                'VARIABLES' => []
            ],
            'ipr_edit' => [
                'NAME' => Loc::getMessage('T_IBLOCK_IPR_EDIT'),
                'DEFAULT' => '/company/personal/user/#USER_ID#/ipr/edit/#ELEMENT_ID#/',
                'VARIABLES' => []
            ],
        ],
    ],
];
