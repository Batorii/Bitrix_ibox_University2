<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true)
{
    die();
}

/** @var \LandingViewComponent $component */
/** @var \CMain $APPLICATION */
/** @var array $arResult */
/** @var array $arParams */

use Bitrix\Landing\Assets;
use Bitrix\Landing\Config;
use Bitrix\Landing\Manager;
use Bitrix\Landing\Site;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Page\Asset;
use Bitrix\Main\UI\Extension;

Loc::loadMessages(__FILE__);
Loc::loadMessages(Manager::getDocRoot() . '/bitrix/modules/landing/lib/mutator.php');

$isKnowledge = $arParams['TYPE'] === 'KNOWLEDGE' || $arParams['TYPE'] === 'GROUP' || $arParams['TYPE'] === 'COURSE';
// assets, extensions
Extension::load([
    'ui.design-tokens',
    'ui.fonts.opensans',
    'ui.buttons',
    'ui.buttons.icons',
    'ui.alerts',
    'ui.icons',
    'ui.info-helper',
    'ui.notification',
    'sidepanel',
    'popup_menu',
    'marketplace',
    'applayout',
    'landing_master',
    'helper',
    'landing.metrika',
    'main.qrcode',
    'ui.hint',
    'bitrix24.phoneverify',
]);

$assets = Assets\Manager::getInstance();
$assets->addAsset(
    'landing_master',
    Assets\Location::LOCATION_KERNEL
);
$assets->addAsset(
    Config::get('js_core_edit'),
    Assets\Location::LOCATION_KERNEL
);

$context = \Bitrix\Main\Application::getInstance()->getContext();
$request = $context->getRequest();

if ($arParams["DESIGNBLOCK"]) {?>
    <?$APPLICATION->includeComponent(
        'bitrix:landing.landing_designblock',
        '.default',
        array(
            'TYPE' => $arParams['TYPE'],
            'SITE_ID' => $arParams['SITE_ID'],
            'LANDING_ID' => $arParams['LANDING_ID'],
            'BLOCK_ID' => $arParams["DESIGNBLOCK"]
        ),
        $component
    );?>

    <script>
        BX.ready(() => {
            BX.Ithive.Landing.DesignBlock.init({
                siteId: <?= $arParams['SITE_ID'] ?>,
                landingId: <?= $arParams['LANDING_ID'] ?>,
                blockId: <?= $arParams['DESIGNBLOCK'] ?>,
            });
        });
    </script>
<?}

if ($request->get('close') == 'Y')
{
    ?>
    <script type="text/javascript">
        if (top.window !== window)
        {
            top.window.location.reload();
        }
    </script>
    <div class="landing-view-loader-container">
        <div class="main-ui-loader main-ui-show" data-is-shown="true">
            <svg class="main-ui-loader-svg" viewBox="25 25 50 50">
                <circle class="main-ui-loader-svg-circle" cx="50" cy="50" r="20" fill="none" stroke-miterlimit="10"></circle>
            </svg>
        </div>
    </div>
    <?
    return;
}
