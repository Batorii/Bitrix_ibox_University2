<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
GLOBAL $USER;
CJSCore::init("sidepanel");

$this->setFrameMode(true);
$iblock = \CIBlock::GetList([], ["CODE" => 'ipr_positions'])->Fetch();

foreach ($arParams as $pCode => $pval) {
    if (substr_count($pCode, "JS_OPT_"))
        $arJsParams[strtolower(str_replace("JS_OPT_", "", $pCode))] = $pval;
}

$APPLICATION->IncludeComponent(
	"ithive:positions.list",
	"",
	Array(
	    "JS_OPTION" => $arJsParams,
        "IBLOCK_ID" =>$iblock['ID'],
        "IBLOCK_TYPE_ID" => $iblock['IBLOCK_TYPE_ID'],
		"POSITIONS_ELEMENT_URL" => strtolower ($arResult["FOLDER"].$arResult["URL_TEMPLATES"]["positions_detail"]),
		"POSITIONS_LIST_URL" => $arResult["FOLDER"].$arResult["URL_TEMPLATES"]["positions_list"],
		"FOLDER" => $arResult["FOLDER"],
		"URL_TEMPLATES" => $arResult["URL_TEMPLATES"],
	)
);