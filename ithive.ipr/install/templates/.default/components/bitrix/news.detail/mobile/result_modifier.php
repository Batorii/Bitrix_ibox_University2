<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();

if(is_array($arResult["DETAIL_PICTURE"])) {
    $file = CFile::ResizeImageGet($arResult["DETAIL_PICTURE"]["ID"], array("width" => 260, "height" => 240), BX_RESIZE_IMAGE_EXACT, true);
    $arResult["DETAIL_PICTURE"]["THUMB_SRC"] = $file["src"];
}

if (!empty($arResult["PROPERTIES"]["MORE_PHOTO"]["VALUE"]) && is_array($arResult["PROPERTIES"]["MORE_PHOTO"]["VALUE"])) {
    foreach ($arResult["PROPERTIES"]["MORE_PHOTO"]["VALUE"] as $key => &$val) {
        $addPicUrl = CFile::GetPath($val);
        $file = CFile::ResizeImageGet($val, array("width" => 125, "height" => 125), BX_RESIZE_IMAGE_EXACT, true);
        $val = array(
            "thumb" => $file["src"],
            "original" => $addPicUrl
        );
    }
}