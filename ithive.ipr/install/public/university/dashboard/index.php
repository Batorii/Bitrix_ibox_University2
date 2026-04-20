<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
use Bitrix\Main\Localization\Loc;
Loc::loadMessages($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/ithive.ipr/public/university/dashboard/index.php");

$APPLICATION->SetTitle(Loc::getMessage('TITLE'));?>

<?$APPLICATION->IncludeComponent(
	"ithive:ipr.dashboard",
	"",
	array(),
	false
);?><?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>