<? if (file_exists($_SERVER["DOCUMENT_ROOT"]."/local/modules/ithive.ipr/admin/settings.php")) {
    require($_SERVER["DOCUMENT_ROOT"]."/local/modules/ithive.ipr/admin/settings.php");
} elseif (file_exists($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/ithive.ipr/admin/settings.php")) {
    require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/ithive.ipr/admin/settings.php");
}?>