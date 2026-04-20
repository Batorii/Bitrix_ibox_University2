<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
/** @var array $arParams */
/** @var array $arResult */
/** @global CMain $APPLICATION */
/** @global CUser $USER */
/** @global CDatabase $DB */
/** @var CBitrixComponentTemplate $this */
/** @var string $templateName */
/** @var string $templateFile */
/** @var string $templateFolder */
/** @var string $componentPath */
/** @var CBitrixComponent $component */
$this->setFrameMode(true);
$iblock = \CIBlock::GetList([], ["CODE" => 'ipr_positions'])->Fetch();

$APPLICATION->IncludeComponent(
	"bitrix:ui.sidepanel.wrapper",
	"",
	[
		"POPUP_COMPONENT_NAME" => "ithive:positions.detail.copy",
		"POPUP_COMPONENT_TEMPLATE_NAME" => ".default",
		"POPUP_COMPONENT_PARAMS" => [
			"ID" => $arResult['VARIABLES']['ELEMENT_ID'],
			"IBLOCK_ID" =>$iblock['ID'],
			"IBLOCK_TYPE_ID" => $iblock['IBLOCK_TYPE_ID'],
		],
		"USE_UI_TOOLBAR" => "N",
		"PAGE_MODE" => false,
		'PAGE_MODE_OFF_BACK_URL' => $_SERVER['HTTP_REFERER']
	]
);
?>