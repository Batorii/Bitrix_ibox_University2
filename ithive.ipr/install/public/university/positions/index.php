<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
use Bitrix\Main\Localization\Loc;
Loc::loadMessages($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/ithive.ipr/public/university/positions/index.php");

$APPLICATION->SetTitle(Loc::getMessage('TITLE'));?>
<?$APPLICATION->IncludeComponent(
	"ithive:positions", 
	".default", 
	array(
		"SEF_FOLDER" => "/university/positions/",
		"SEF_MODE" => "Y",
		"COMPONENT_TEMPLATE" => ".default",
		"COMPOSITE_FRAME_MODE" => "A",
		"COMPOSITE_FRAME_TYPE" => "AUTO",
		"JS_OPT_SCALE" => "1",
		"SEF_URL_TEMPLATES" => array(
			"positions_list" => "",
			"positions_detail" => "#ELEMENT_ID#/",
		)
	),
	false
);?><?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>