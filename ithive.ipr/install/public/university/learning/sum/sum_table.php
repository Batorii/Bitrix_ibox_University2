<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
use Bitrix\Main\Localization\Loc;
Loc::loadMessages($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/ithive.ipr/public/university/learning/sum/sum_table.php");

$APPLICATION->SetTitle(Loc::getMessage('TITLE'));?>

<?$APPLICATION->IncludeComponent(
    "ithive:ll_sum_table",
    ".default",
    array(
        "CACHE_TIME" => "3600",
        "CACHE_TYPE" => "Y",
        "HEAD_DEP_ID" => "88",
        "USER_COUNT" => "3",
        "USER_GROUP_ID" => \Bitrix\Main\Config\Option::get("ithive.ipr", "ipr_group"),
        "COMPONENT_TEMPLATE" => ".default"
    ),
    false
);?><?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>