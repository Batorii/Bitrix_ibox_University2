<?php

require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php");
use Bitrix\Main\Localization\Loc;

\Bitrix\Main\Loader::includeModule('ithive.ipr');

$userId = $_POST["user_id"];

$isActiveIpr = \IPR\Element::GetUserList($userId);

if (!empty($isActiveIpr) && $isActiveIpr > 0){
    echo \Bitrix\Main\Web\Json::encode(["result" => $isActiveIpr["ID"]]);
} else {
    echo \Bitrix\Main\Web\Json::encode(["result" => ""]);
}



