<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
/*start set cover img*/
$arResult["COVER_IMG"] = ($arResult["DETAIL_PICTURE"]["SRC"]) ? $arResult["DETAIL_PICTURE"] : array("SRC" => $this->getfolder() . "/images/no_img.jpg");
/*end set cover img*/

/*start ebook find*/
if (is_array($arResult["PROPERTIES"]["EBOOK_FILES"]["VALUE"]))
{
    foreach ($arResult["PROPERTIES"]["EBOOK_FILES"]["VALUE"] as $fileId)
    {
        $arFile = CFile::GetFileArray($fileId);
        $arFileUrl = explode(".", $arFile["SRC"]);
        $ext = strtoupper($arFileUrl[count($arFileUrl) - 1]);

        $arResult["PROPERTIES"]["EBOOK_FILES"]["BOOKS_BY_FORMAT"][$ext][] = array(
            "URL" => $arFile["SRC"],
            "NAME" => $arFile["ORIGINAL_NAME"]
        );
    }
}
if (is_array($arResult["PROPERTIES"]["AUDIO_BOOK"]["VALUE"]))
{
    foreach ($arResult["PROPERTIES"]["AUDIO_BOOK"]["VALUE"] as $fileId)
    {
        $arFile = CFile::GetFileArray($fileId);
        $arFileUrl = explode(".", $arFile["SRC"]);
        $ext = strtoupper($arFileUrl[count($arFileUrl) - 1]);
        $arResult["PROPERTIES"]["AUDIO_BOOK"]["BOOKS_BY_FORMAT"][$ext][] = array(
            "URL" => $arFile["SRC"],
            "NAME" => $arFile["ORIGINAL_NAME"]
        );
    }
}
/*end ebook find*/

/*start paper book log*/
if (is_array($arResult["PROPERTIES"]["PAPER_VERSION_LOG"]["VALUE"]) || $arResult["PROPERTIES"]["PAPER_VERSION_LOG"]["VALUE"] == "")
{
    if($arResult["PROPERTIES"]["PAPER_VERSION_LOG"]["VALUE"]) {
        foreach ($arResult["PROPERTIES"]["PAPER_VERSION_LOG"]["VALUE"] as $key => $paperLogUser) {
            if (intval($paperLogUser) <= 0)
                unset($arResult["PROPERTIES"]["PAPER_VERSION_LOG"]["VALUE"][$key]);
        }
        $curUser = $GLOBALS["USER"]->GetID();
        $arResult["SHOW_PAPER_BOOK_BTN"] = (!empty($arResult["PROPERTIES"]["PAPER_VERSION"]["VALUE"] && $arResult["PROPERTIES"]["PAPER_VERSION_LOG"]["VALUE"][0] == $curUser) ? false : true);
        if (is_array($arResult["PROPERTIES"]["PAPER_VERSION_LOG"]["VALUE"])) {
            $filter = array("ID" => implode("|", $arResult["PROPERTIES"]["PAPER_VERSION_LOG"]["VALUE"]));
            $rsUsers = CUser::GetList(($by = "id"), ($order = "desc"), $filter);
            while ($arUser = $rsUsers->GetNext()) {
                $arResult["PAPER_VERSION_USERS"][$arUser["ID"]] = array(
                    "LAST_NAME" => $arUser["LAST_NAME"],
                    "NAME" => $arUser["NAME"],
                );
            }
        }
    } else{
        $curUser = $GLOBALS["USER"]->GetID();
        $arResult["SHOW_PAPER_BOOK_BTN"] = (!empty($arResult["PROPERTIES"]["PAPER_VERSION"]["VALUE"]) && $arResult["PROPERTIES"]["PAPER_VERSION_LOG"]["VALUE"][0] == $curUser) ? false : true;
    }
}
/*end paper book log*/


/*start check expire date*/
if (!empty($arResult["PROPERTIES"]["EBOOK_EXPIRE"]["VALUE"]))
    $arResult["EBOOK_EXPIRE"] = (time() >= MakeTimeStamp($arResult["PROPERTIES"]["EBOOK_EXPIRE"]["VALUE"], "YYYY-MM-DD HH:MI:SS")) ? true : false;
if (!empty($arResult["PROPERTIES"]["AUDIO_EXPIRE"]["VALUE"]))
    $arResult["AUDIO_EXPIRE"] = (time() >= MakeTimeStamp($arResult["PROPERTIES"]["AUDIO_EXPIRE"]["VALUE"], "YYYY-MM-DD HH:MI:SS")) ? true : false;
/*end check expire date*/

/*start get similar books*/

/*end get similar books*/
