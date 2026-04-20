<?php
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
/**
 * @global CMain $APPLICATION
 */
$request = \Bitrix\Main\Application::getInstance()->getContext()->getRequest();

$APPLICATION->IncludeComponent(
	'ithive:positions.users',
	'',
	[
		'POSITION_ID' => $request->getQuery('position_id'),
		'TYPE' => $request->getQuery('type')
	]
);

/*$APPLICATION->IncludeComponent(
	'bitrix:ui.sidepanel.wrapper',
	'',
	[
		'POPUP_COMPONENT_USE_BITRIX24_THEME' => 'Y',
		'DEFAULT_THEME_ID' => '.default',
		'POPUP_COMPONENT_NAME' => 'ithive:positions.users',
		'POPUP_COMPONENT_TEMPLATE_NAME' => '',
		'POPUP_COMPONENT_PARAMS' => [
			'POSITION_ID' => $request->getQuery('position_id'),
			'TYPE' => $request->getQuery('type')
		],
		'USE_UI_TOOLBAR' => 'Y',
		'USE_PADDING' => false,
		'PLAIN_VIEW' => false,
		'PAGE_MODE' => false,
		'BUTTONS'=>['close'],
		//'PAGE_MODE_OFF_BACK_URL' => "/stream/",
	]
);*/
?>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>