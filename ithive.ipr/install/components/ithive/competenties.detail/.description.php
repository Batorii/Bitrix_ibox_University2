<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED!==true) {
    die();
}
use Bitrix\Main\Localization\Loc;
$arComponentDescription = [
	'NAME' => Loc::getMessage('IBLOCK_IPR_NAME'),
	'DESCRIPTION' => Loc::getMessage('IBLOCK_IPR_DESCRIPTION'),
	'ICON' => '/images/ipr_all.gif',
	'COMPLEX' => 'Y',
	'PATH' => [
		'D' => 'service',
		'CHILD' => [
			'ID' => 'ipr',
			'NAME' => Loc::getMessage('T_IBLOCK_DESC_IPR'),
			'SORT' => 10,
			'CHILD' => [
				'ID' => 'ipr_cmpx',
			],
		],
	],
];
