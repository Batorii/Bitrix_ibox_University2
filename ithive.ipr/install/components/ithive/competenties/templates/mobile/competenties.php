<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
GLOBAL $USER;
CJSCore::init("sidepanel");

$this->setFrameMode(true);
$iblock = \CIBlock::GetList([], ["ID" => \Bitrix\Main\Config\Option::get("ithive.ipr", "ipr_iblock_competenties")])->Fetch();

$APPLICATION->IncludeComponent(
	"ithive:competenties.list",
	"mobile",
	Array(
		"IBLOCK_ID" =>$iblock['ID'],
		"IBLOCK_TYPE_ID" => $iblock['IBLOCK_TYPE_ID'],
		"POSITIONS_ELEMENT_URL" => strtolower ($arResult["FOLDER"].$arResult["URL_TEMPLATES"]["competenties_detail"]),
		"POSITIONS_LIST_URL" => $arResult["FOLDER"].$arResult["URL_TEMPLATES"]["competenties_list"],
	)
);