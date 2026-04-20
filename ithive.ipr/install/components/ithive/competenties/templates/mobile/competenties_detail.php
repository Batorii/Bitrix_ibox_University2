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
$iblock = \CIBlock::GetList([], ["CODE" => 'competenties'])->Fetch();

	$APPLICATION->IncludeComponent(
	"ithive:competenties.detail",
	"",
	Array(
        "IS_MOBILE" => true,
	    "ID" => $arResult['VARIABLES']['ELEMENT_ID'],
        "IBLOCK_ID" =>$iblock['ID'],
        "IBLOCK_TYPE_ID" => $iblock['IBLOCK_TYPE_ID'],
		"COMP_ELEMENT_URL" => strtolower ($arResult["FOLDER"].$arResult["URL_TEMPLATES"]["competenties_detail"]),
		"COMP_LIST_URL" => $arResult["FOLDER"].$arResult["URL_TEMPLATES"]["competenties_list"],
	)
);

?>