<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
use Bitrix\Main\Localization\Loc;
Loc::loadMessages($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/ithive.ipr/public/mobile/university/learning/sum/settings.php");

$APPLICATION->SetTitle(Loc::getMessage('TITLE'));?>

<?$APPLICATION->IncludeComponent(
	"ithive:ll_sum_table_settings", 
	".default", 
	array(
		"COMPONENT_TEMPLATE" => ".default",
		"USER_GROUP_ID" => "10",
		"CACHE_TYPE" => "A",
		"CACHE_TIME" => "3600"
	),
	false
);?><br><?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>