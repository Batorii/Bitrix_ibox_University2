<?php

use Bitrix\Main\Localization\Loc;

if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();

$arTemplateParameters = [
	'DISPLAY_PICTURE' => [
		'NAME' => Loc::getMessage('T_IBLOCK_DESC_NEWS_PICTURE'),
		'TYPE' => 'CHECKBOX',
		'DEFAULT' => 'Y',
	],
	'DISPLAY_NAME' => [
		'NAME' => Loc::getMessage('T_IBLOCK_DESC_NEWS_NAME'),
		'TYPE' => 'CHECKBOX',
		'DEFAULT' => 'Y',
	],
	'DISPLAY_PREVIEW_TEXT' => [
		'NAME' => Loc::getMessage('T_IBLOCK_DESC_NEWS_TEXT'),
		'TYPE' => 'CHECKBOX',
		'DEFAULT' => 'Y',
	],
	'DISPLAY_DATE' => [
		'NAME' => Loc::getMessage('T_IBLOCK_DESC_NEWS_DATE'),
		'TYPE' => 'CHECKBOX',
		'DEFAULT' => 'Y',
	],
];

?>
