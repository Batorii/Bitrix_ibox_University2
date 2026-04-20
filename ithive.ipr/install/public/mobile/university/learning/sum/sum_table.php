<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
use Bitrix\Main\Localization\Loc;
Loc::loadMessages($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/ithive.ipr/public/mobile/university/learning/sum/sum_table.php");

$APPLICATION->SetTitle(Loc::getMessage('TITLE'));?>

<?$APPLICATION->IncludeComponent(
	"ithive:ll_sum_table", 
	".default", 
	array(
		"COMPONENT_TEMPLATE" => ".default",
		"HEAD_DEP_ID" => "88",
		"CACHE_TYPE" => "N",
		"CACHE_TIME" => "3600",
		"USER_GROUP_ID" => "10"
	),
	false
);?><?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>