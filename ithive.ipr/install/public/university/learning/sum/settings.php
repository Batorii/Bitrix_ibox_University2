<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
use Bitrix\Main\Localization\Loc;

Loc::loadMessages($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/ithive.ipr/public/university/learning/sum/settings.php");

$APPLICATION->SetTitle(Loc::getMessage('TITLE'));?>

<?$APPLICATION->IncludeComponent(
    "ithive:ll_sum_table_settings",
    ".default",
    array(
        "COMPONENT_TEMPLATE" => ".default",
        "USER_GROUP_ID" => \Bitrix\Main\Config\Option::get("ithive.ipr", "ipr_group"),
        "CACHE_TYPE" => "A",
        "CACHE_TIME" => "3600",
        "DEPS_COUNT" => "70"
    ),
    false
);?><br>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>