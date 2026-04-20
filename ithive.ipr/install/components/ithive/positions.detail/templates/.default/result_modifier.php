<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Localization\Loc;

/**
 * @global array $arResult
 * @global array $arParams
 */
$arResult['POSITION']['DO_NOT_SHOW'] = 'N';
$count = true;
if ($arResult['USERS']['WORKING']['COUNT'] == 0 &&
	$arResult['USERS']['DEVELOPING']['COUNT'] == 0 &&
	$arResult['USERS']['RESERVED']['COUNT'] == 0){
	$count = false;
}

$position = $arResult['POSITION'];

$position['DETAIL_TEXT'] = ($position['DETAIL_TEXT'] == '') ? null : $position['DETAIL_TEXT'];
$position['PREVIEW_TEXT'] = ($position['PREVIEW_TEXT'] == '') ? null : $position['PREVIEW_TEXT'];

if (!$position['PREVIEW_TEXT'] &&
	!$position['PREVIEW_PICTURE'] &&
	!$position['DETAIL_TEXT'] &&
	!$position['DETAIL_PICTURE'] &&
	!$count
) {
	$arResult['POSITION']['DO_NOT_SHOW'] = 'Y';
}