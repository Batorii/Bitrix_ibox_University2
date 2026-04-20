<?php

use Bitrix\Main\HttpContext;

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED!==true)
{
	die();
}

/** @var array $arResult */
/** @var array $arParams */
/** @var CBitrixComponent $component */
/** @var CMain $APPLICATION */

$request = HttpContext::getCurrent()->getRequest();

$arParams['PAGE_URL_LANDING_SETTINGS'] = str_replace(
	array('#site_show#', '#landing_edit#'),
	array($arResult['VARS']['site_edit'], $arResult['VARS']['landing_edit']),
	$arParams['PAGE_URL_LANDING_SETTINGS']
);

$arParams['PAGE_URL_SITE_SHOW'] = str_replace(
	'#site_show#',
	$arResult['VARS']['site_show'],
	$arParams['PAGE_URL_SITE_SHOW']
);

$params = array(
	'sef_url' => array()
);

$template = $request->get('design_block') ? "design" : ".default";


foreach ($arParams['SEF_URL_TEMPLATES'] as $code => $url)
{
	if ($url)
	{
		$params['sef_url'][$code] = $arParams['SEF_FOLDER'] . $url;
	}
}

//fix task_60747
$params['sef_url']['landing_view'] = str_replace('#site_edit#', '#site_show#', $params['sef_url']['landing_view']);
?>

<?$APPLICATION->includeComponent(
    'ithive:learning.course.lesson.landing.view',
    $template,
    array(
        'TYPE' => $arParams['TYPE'],
        'SITE_ID' => $arResult['VARS']['site_show'],
        'LANDING_ID' => $arResult['VARS']['landing_edit'],
        'FULL_PUBLICATION' => $arParams['EDIT_FULL_PUBLICATION'],
        'DONT_LEAVE_AFTER_PUBLICATION' => $arParams['EDIT_DONT_LEAVE_FRAME'],
        'PANEL_LIGHT_MODE' => $arParams['EDIT_PANEL_LIGHT_MODE'],
        'PAGE_URL_URL_SITES' => $arParams['PAGE_URL_SITES'],
        'PAGE_URL_LANDINGS' => $arParams['PAGE_URL_SITE_SHOW'],
        'PAGE_URL_LANDING_EDIT' => $arParams['PAGE_URL_LANDING_EDIT'],
        'PAGE_URL_LANDING_DESIGN' => $arParams['PAGE_URL_LANDING_DESIGN'],
        'PAGE_URL_LANDING_SETTINGS' => $arParams['PAGE_URL_LANDING_SETTINGS'],
        'PAGE_URL_SITE_EDIT' => $arParams['PAGE_URL_SITE_EDIT'],
        'PAGE_URL_SITE_DESIGN' => $arParams['PAGE_URL_SITE_DESIGN'],
        'DRAFT_MODE' => $arParams['DRAFT_MODE'],
        'PARAMS' => $params,
        'SEF' => $params['sef_url'],
        'AGREEMENT' => $arResult['AGREEMENT'],
        'DESIGNBLOCK' => $request->get('design_block')
    ),
    $component
);?>
