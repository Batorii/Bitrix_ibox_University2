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

	$APPLICATION->IncludeComponent(
	"ithive:ipr.edit",
	"",
	Array(
		"ELEMENT_ID" => $arResult["VARIABLES"]["ELEMENT_ID"],
		"USER_ID" => $arResult["VARIABLES"]["USER_ID"],
		"IBLOCK_ID" => IPR_IBLOCK_ID,
		"IBLOCK_TYPE_ID" => IPR_IBLOCK_TYPE,
		"IPR_ELEMENT_URL" => strtolower ($arResult["FOLDER"].$arResult["URL_TEMPLATES"]["ipr_detail"]),
		"IPR_LIST_URL" => $arResult["FOLDER"].$arResult["URL_TEMPLATES"]["ipr_list"],
	)
);

?>