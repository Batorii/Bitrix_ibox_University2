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
	"ithive:positions.detail",
	"mobile",
	Array(
	    "ID" => $arResult['VARIABLES']['ELEMENT_ID'],
        "IBLOCK_ID" =>$iblock['ID'],
        "IBLOCK_TYPE_ID" => $iblock['IBLOCK_TYPE_ID'],
		"POSITIONS_ELEMENT_URL" => strtolower ($arResult["FOLDER"].$arResult["URL_TEMPLATES"]["positions_detail"]),
		"POSITIONS_LIST_URL" => $arResult["FOLDER"].$arResult["URL_TEMPLATES"]["positions_list"],
        "CACHE_GROUPS" => "N",
        "CACHE_TIME" => "36000000",
        "CACHE_TYPE" => "A",
    )
);

?>