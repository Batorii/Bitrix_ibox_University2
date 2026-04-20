<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
use Bitrix\Main\Localization\Loc;
Loc::loadMessages($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/ithive.ipr/public/university/index.php");

$APPLICATION->SetTitle(Loc::getMessage('TITLE'));?>

<?$APPLICATION->IncludeComponent(
    "ithive:ipr.cabinet",
    "",
    array(
        'AJAX_MODE' => 'Y',
        'AJAX_OPTION_JUMP' => "N",
        'AJAX_OPTION_STYLE' => "N",
        'AJAX_OPTION_HISTORY' => "N",
    ),
    false
);?><?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>