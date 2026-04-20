<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Main\Localization\Loc;
use Bitrix\Main\UI\Extension;
use Bitrix\Main\Web\Json;
use Bitrix\UI\Toolbar\Facade\Toolbar;
use IPR\Helpers\User;

/**
 * @global CMain $APPLICATION
 * @var array $arResult
 * @var array $arParams
 */

Extension::load([
    'ui.sidepanel',
    'popup',
]);

$menuItems = [];

Toolbar::addFilter($arResult['FILTER']);
if (User::canAddIprRmAction()) {
    Toolbar::addRightCustomHtml('<div id="ontheplace_toolbar_settings" class="ui-settings ui-btn ui-btn-light-border ui-btn-themes ui-btn-icon-setting"></div>');
    $menuItems[] = [
        'text' => Loc::getMessage('IO_ADD_TEXT'),
        'href' => 'javascript:',
        'onclick' => "BX.Ipr.Ontheplace.openAddSlider();",
    ];
}
$APPLICATION->IncludeComponent('bitrix:main.ui.grid', '', $arResult['GRID']);
?>
<script>
    BX.ready(function () {
        var menuItems = <?=Json::encode($menuItems)?>;
        if (menuItems) {
            var button = BX('ontheplace_toolbar_settings');
            BX.Ipr.Ontheplace.menu = BX.PopupMenu.create(
                'ontheplace_toolbar',
                button,
                menuItems,
                {
                    closeByEsc: true,
                    angle: null,
                },
            );
            BX.bind(button, 'click', function () {
                if (BX.data(button, "disabled") !== true) {
                    BX.Ipr.Ontheplace.menu.popupWindow.show();
                }
            });
        }
    });
</script>