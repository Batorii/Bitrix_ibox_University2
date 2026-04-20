<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
use Bitrix\Main\Localization\Loc;
Loc::loadMessages($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/ithive.ipr/public/university/programs/index.php");

$APPLICATION->SetTitle(Loc::getMessage('TITLE'));?>


<?php $APPLICATION->IncludeComponent("ithive:ipr.programtemplates.list", ""); ?>


<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>