<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
use Bitrix\Main\Localization\Loc;
Loc::loadMessages($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/ithive.ipr/public/mobile/university/competenties/index.php");

$APPLICATION->SetTitle(Loc::getMessage('TITLE'));
?><?$APPLICATION->IncludeComponent(
	"ithive:competenties", 
	"mobile", 
	array(
		"SEF_FOLDER" => "/mobile/university/competenties/",
		"SEF_MODE" => "Y",
		"COMPONENT_TEMPLATE" => "mobile",
        "SEF_URL_TEMPLATES" => Array("competenties_detail"=>"#ELEMENT_ID#/","competenties_list"=>"")
	),
	false
);?><?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>