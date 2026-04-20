<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
use Bitrix\Main\Localization\Loc;
Loc::loadMessages($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/ithive.ipr/public/mobile/university/positions/index.php");

$APPLICATION->SetTitle(Loc::getMessage('TITLE'));
?>
<?$APPLICATION->IncludeComponent(
    "ithive:positions",
    "mobile",
    Array(
        "JS_OPT_SCALE" => "0.5",
        "SEF_FOLDER" => "/mobile/university/positions/",
        "SEF_MODE" => "Y",
        "SEF_URL_TEMPLATES" => Array("positions_detail"=>"#ELEMENT_ID#/","positions_list"=>"")
    )
);?><?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>