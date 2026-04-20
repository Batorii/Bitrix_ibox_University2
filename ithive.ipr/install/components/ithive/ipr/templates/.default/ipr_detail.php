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
$iblock = \CIBlock::GetList([], ["CODE" => 'ipr'])->Fetch();

	$APPLICATION->IncludeComponent(
	"ithive:ipr.detail",
	"",
	Array(
		"ELEMENT_ID" => $arResult["VARIABLES"]["ELEMENT_ID"],
		"USER_ID" => $arResult["VARIABLES"]["USER_ID"],
		"IBLOCK_ID" => $iblock['ID'],
		"IBLOCK_TYPE_ID" => $iblock['IBLOCK_TYPE_ID'],
		"IPR_ELEMENT_URL" => strtolower ($arResult["FOLDER"].$arResult["URL_TEMPLATES"]["ipr_detail"]),
        "IPR_ELEMENT_EDIT_URL" => strtolower ($arResult["FOLDER"].$arResult["URL_TEMPLATES"]["ipr_edit"]),
		"IPR_LIST_URL" => $arResult["FOLDER"].$arResult["URL_TEMPLATES"]["ipr_list"],
	)
);

?>