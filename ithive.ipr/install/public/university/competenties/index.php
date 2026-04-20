<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
use Bitrix\Main\Localization\Loc;
Loc::loadMessages($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/ithive.ipr/public/university/competenties/index.php");

$APPLICATION->SetTitle(Loc::getMessage('TITLE'));
?>
<?$APPLICATION->IncludeComponent(
    "ithive:competenties",
    "",
    Array(
        "SEF_FOLDER" => "/university/competenties/",
        "SEF_MODE" => "Y",
        "SEF_URL_TEMPLATES" => Array(
            "competenties_edit"=>"edit/#ELEMENT_ID#/",
            "competenties_detail"=>"#ELEMENT_ID#/",
            "competenties_list"=>""
        )
    )
);?><?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>