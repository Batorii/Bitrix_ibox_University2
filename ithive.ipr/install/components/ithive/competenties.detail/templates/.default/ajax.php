<?php
require_once($_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/prolog_before.php');
use Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Application;
Loc::loadMessages(__FILE__);

if (!Loader::includeModule('ithive.ipr')) return;
if (!Loader::includeModule('iblock')) return;

$request = Application::getInstance()->getContext()->getRequest();
$addToComp = $request->getPost("addToComp");
$createIpr = $request->getPost("createIpr");

//Добавление компетенции в уже существующий ИПР
if (!empty($addToComp) && $addToComp > 0) {

    $arNewElement = Array(
        "MODIFIED_BY" => $request->getPost("userId"),
        "IBLOCK_ID" => \Bitrix\Main\Config\Option::get("ithive.ipr", "ipr_iblock_competenties_in_ipr"),
        "PROPERTY_VALUES"=> array("IPR" => $request->getPost("iprId"), "COMPETENCY" => $request->getPost("compId")),
        "NAME" => \Bitrix\Main\Text\Encoding::convertEncoding($request->getPost("name"), "utf-8", LANG_CHARSET),
        "ACTIVE" => "Y",
        "NEC" => "Да",
    );
    $el = new CIBlockElement;
    $el->Add($arNewElement);
}

//Создание ИПР из компеенции
if (!empty($createIpr) && $createIpr > 0) {

    $positionId = $request->getPost("positionId");
    $userId = $request->getPost("userId");
    $compId = $request->getPost("compId");

    $newIpr = \IPR\Element::Create($positionId, $userId, "ipr", true, $compId);
    echo $newIpr;
}


require_once($_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/prolog_before.php');