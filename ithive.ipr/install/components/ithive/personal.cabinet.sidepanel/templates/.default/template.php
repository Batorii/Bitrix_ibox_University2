<? if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Config\Option;
use Bitrix\Main\Localization\Loc;

\Bitrix\Main\Loader::includeModule("ui");
\Bitrix\Main\Loader::includeModule("iblock");
\Bitrix\Main\UI\Extension::load("ui.buttons");

$APPLICATION->SetTitle(Loc::getMessage("TITLE"));

$linkButton = new \Bitrix\UI\Buttons\Button(
    [
        "text" => Loc::getMessage("LINK_TO_UNIVERSITY"),
        "click" => new \Bitrix\UI\Buttons\JsCode("
                       let currentSlider = BX.SidePanel.Instance.getTopSlider()
                       if(currentSlider) {
                           currentSlider.close()
                           window.location.href = '/university/'
                       } else {window.location.href = '/university/'}
        "),
    ]
);
$linkButton->addClass("ui-btn-light-border link-to-university");

\Bitrix\UI\Toolbar\Facade\Toolbar::addButton($linkButton);

$APPLICATION->IncludeComponent(
    "ithive:personal.cabinet.competencies",
    "",
    [
        "USER_ID" => $arParams["USER_ID"],
    ]
);
?>

<?php
$APPLICATION->IncludeComponent(
    "ithive:personal.cabinet.program.info",
    "",
    [
        "USER_ID" => $arParams["USER_ID"],
        "FILTER_PROGRAMS_ONLY_STATUSES" => ["NEW", "SOGL", "WORK"]
    ]
);
?>
