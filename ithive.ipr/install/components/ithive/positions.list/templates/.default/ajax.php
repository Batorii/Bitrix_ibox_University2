<?php
define('STOP_STATISTICS', true);
define('NO_AGENT_STATISTIC','Y');
define('BX_SECURITY_SHOW_MESSAGE', true);

require_once($_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/prolog_before.php');
use \Bitrix\Main\Loader;
use \Bitrix\Main\Localization\Loc;

Loc::loadMessages(__FILE__);

global $USER;

if (!Loader::includeModule("iblock")) return;

$request = \Bitrix\Main\Application::getInstance()->getContext()->getRequest()->toArray();;
$iblock = \CIBlock::GetList([], ["CODE" => 'ipr_positions'])->Fetch();

if($request["action"]) {
    switch ($request["action"]){
        case "Insert":
            if($request["data"]["to"] && $request["data"]["from"]) {
                $arUpdateIds = array();
                $res = CIBlockElement::GetProperty($iblock['ID'], $request["data"]["from"], "sort", "asc", array("CODE" => "LEVELUP"));

                while ($ob = $res->GetNext()) {
                    $arUpdateIds[] = $ob['VALUE'];
                }

                if (!in_array($request["data"]["to"], $arUpdateIds)) {
                    $arUpdateIds[] = $request["data"]["to"];
                }

                CIBlockElement::SetPropertyValuesEx($request["data"]["from"], $iblock['ID'], array("LEVELUP" => ($arUpdateIds) ? $arUpdateIds : ''));
            }

            break;

        case "Remove":

            if($request["data"]["to"] && $request["data"]["from"]) {
                $arUpdateIds = array();
                $res = CIBlockElement::GetProperty($iblock['ID'], $request["data"]["from"], "sort", "asc", array("CODE" => "LEVELUP"));
                while ($ob = $res->GetNext()) {
                    if ($request["data"]["to"] != $ob['VALUE'])
                        $arUpdateIds[] = $ob['VALUE'];

                }

                CIBlockElement::SetPropertyValuesEx($request["data"]["from"], $iblock['ID'], array("LEVELUP" => ($arUpdateIds)?$arUpdateIds:''));
                echo "Y";
            }
        break;
    }

    global $APPLICATION;

    /*$APPLICATION->IncludeComponent(
        "ithive:positions.list",
        "",
        Array(
            "JS_OPTION" => $request["params"],
            "IBLOCK_ID" =>$iblock['ID'],
            "IBLOCK_TYPE_ID" => $iblock['IBLOCK_TYPE_ID'],
            "POSITIONS_ELEMENT_URL" => strtolower ($arResult["FOLDER"].$arResult["URL_TEMPLATES"]["positions_detail"]),
            "POSITIONS_LIST_URL" => $arResult["FOLDER"].$arResult["URL_TEMPLATES"]["positions_list"],
        )
    );*/
}

