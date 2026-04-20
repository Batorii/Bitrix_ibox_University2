<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

/** @var \LandingPubComponent $component */
/** @var array $arResult */

/** @var array $arParams */

use \Bitrix\Landing\Config;
use \Bitrix\Landing\Hook;
use \Bitrix\Landing\Landing\View;
use \Bitrix\Landing\Manager;
use \Bitrix\Landing\Rights;
use \Bitrix\Main\Localization\Loc;
use \Bitrix\Landing\Assets;
use \Bitrix\Main\UI\Extension;

Loc::loadMessages(__FILE__);

$this->setFrameMode(true);
$landing = $arResult['LANDING'];
/** @var \Bitrix\Landing\Landing $landing */
$b24Installed = \Bitrix\Main\ModuleManager::isModuleInstalled('bitrix24');
$formEditor = $arResult['SPECIAL_TYPE'] == \Bitrix\Landing\Site\Type::PSEUDO_SCOPE_CODE_FORMS;
$masterFrame = $component->request('master') == 'Y' && Rights::hasAccessForSite(
        $landing->getSiteId(), Rights::ACCESS_TYPES['edit']
    );

Manager::setPageTitle(
    Loc::getMessage('LANDING_TPL_TITLE')
);

if ($arResult['ERRORS']) {
    include 'error.php';
    return;
}

// load extensions
$extensions = ['ui.fonts.opensans'];

$extensions[] = 'ui.entity-selector';

if (
    $arParams['SHOW_EDIT_PANEL'] == 'Y' ||
    !$landing->getDomainId()// wiki mode
) {
    $extensions[] = 'landing.wiki.public';
    $extensions[] = 'ui.viewer';
}
if ($b24Installed) {
    $extensions[] = 'landing.metrika';
}
$extensions[] = 'sidepanel';

Extension::load($extensions);

// check frame parameter outside the frame
if ($component->request('IFRAME')) {
    ?>
    <script>
        (function () {
            if (top.window.location.href === window.location.href) {
                top.window.location.href = BX.Uri.removeParam(
                    top.window.location.href,
                    'IFRAME'
                );
            } else if (window.location.hash.indexOf('#landingId') === 0) {
                window.location.hash = '';
            }
        })();
    </script>
    <?php
}
?>

<?php
// shop master frame
if ($masterFrame) {
    \Bitrix\Landing\Manager::setPageView(
        'BodyTag',
        'style="pointer-events: none; user-select: none;"'
    );
    echo '<style>.b24-widget-button-wrapper, .catalog-cart-block {display: none;}</style>';
}
// edit menu
if ($arParams['SHOW_EDIT_PANEL'] === 'Y') {
    Extension::load([
        'ui.dialogs.messagebox',
        'ui.buttons',
        'ui.buttons.icons',
        'ui.hint'
    ]);
    ob_start(function ($content) {
        Manager::setPageView('AfterBodyOpen', $content);
    });
    $allMess = Loc::loadLanguageFile(__FILE__);
    $setMessForJS = [];
    $setMessForJS['LANDING_TPL_PUB_COPIED_LINK'] = $allMess['LANDING_TPL_PUB_COPIED_LINK'];
    ?>
    <div class="landing-pub-top-panel-wrapper">
        <div class="landing-pub-top-panel">
            <div class="landing-pub-top-panel-left">
                <div class="menu-items-header"><div class="menu-switcher"><span class="menu-switcher-lines"></span></div></div>
                <div class="landing-pub-top-panel-nav-buttons">
                    <button class="landing-pub-top-panel-back ui-btn ui-btn-xs ui-btn-icon-back ui-btn-link ui-btn-light"></button>
                    <button class="landing-pub-top-panel-forward ui-btn ui-btn-xs ui-btn-icon-back ui-btn-link ui-btn-light"></button>
                </div>
                <div class="landing-pub-top-panel-separator"></div>
                <div class="landing-pub-top-panel-chain">
                    <span class="ui-btn ui-btn-xs ui-btn-light ui-btn-round landing-pub-top-panel-chain-link"
                          title="<?= \htmlspecialcharsbx($arResult["COURSE"]["NAME"]) ?>">
						<?= \htmlspecialcharsbx($arResult["COURSE"]["NAME"]) ?>
					</span>
                    <strong class="landing-pub-top-panel-chain-separator"><span></span></strong>
                    <span title="<?=\htmlspecialcharsbx($arResult["LESSON"]["NAME"]) ?>" class="ui-btn ui-btn-xs ui-btn-light ui-btn-round landing-pub-top-panel-chain-link landing-pub-top-panel-chain-link-page">
                    <?= \htmlspecialcharsbx($arResult["LESSON"]["NAME"]) ?>
                    </span>
                    <span class="landing-pub-top-panel-page-link">
                        <span class="landing-page-link-btn"></span>
                    </span>
                </div>

            </div>
            <div class="landing-pub-top-panel-right">
                <div class="landing-pub-top-panel-unique-view">
                    <div class="ui-btn ui-btn-xs ui-btn-icon-eye-opened ui-btn-link ui-btn-light">
                        <?= View::getNumberUniqueViews($landing->getId()) ?>
                    </div>
                    <div class="landing-pub-top-panel-unique-view-popup hide">
                        <div class="landing-pub-top-panel-unique-view-popup-header">
                            <?= $component->getMessageType('LANDING_TPL_VIEWS') ?>
                        </div>
                        <div class="landing-pub-top-panel-unique-view-popup-item-container"></div>
                    </div>
                </div>
                <?php if ($arResult['CAN_EDIT'] === 'Y'): ?>
                    <div class="landing-pub-top-panel-actions">
                        <a href="<?= $arParams['PAGE_URL_LANDING_VIEW']; ?>" data-landingId="<?= $landing->getId(); ?>"
                           class="ui-btn ui-btn-primary ui-btn-icon-edit landing-pub-top-panel-edit-button">
                            <?= $component->getMessageType('LANDING_TPL_EDIT_PAGE'); ?>
                        </a>
                    </div>
                    <a data-fancybox="" data-slider-ignore-autobinding="true" class="ui-btn ui-btn-light-border ui-btn-themes ui-btn-icon-setting" id="landing-menu-settings" href="#" data-courseId="<?=$arResult["COURSE"]["COURSE_ID"]?>"></a>
                <?php endif; ?>
            </div>
        </div>
        <script>
            BX.message(<?= \CUtil::PhpToJSObject($setMessForJS)?>);
            var userData = <?= \CUtil::PhpToJSObject(View::getUniqueUserData($landing->getId()))?>;
            var data = [];
            data.userData = userData;
            BX.ready(function () {
                void new BX.Landing.Pub.TopPanel(data);
            });
        </script>
    </div>
    <div class="landing-pub-bottom-panel-wrapper">
        <div class="landing-pub-bottom-panel">
            <?$APPLICATION->IncludeComponent("bitrix:learning.course.tree", "navigation_landing", Array(
                "COURSE_ID"	=> $arResult["COURSE"]["COURSE_ID"],
                "COURSE_DETAIL_TEMPLATE" => $arParams["PAGE_URL_SITE_SHOW"].$arParams["COURSE_DETAIL_TEMPLATE"],
                "CHAPTER_DETAIL_TEMPLATE"	=> $arParams["PAGE_URL_SITE_SHOW"].$arResult["URL_TEMPLATES"]["chapter.detail"],
                "LESSON_DETAIL_TEMPLATE" => $arParams["PAGE_URL_SITE_SHOW"].$arResult["URL_TEMPLATES"]["lesson.detail"],
                "SELF_TEST_TEMPLATE"	=> $arParams["PAGE_URL_SITE_SHOW"].$arResult["URL_TEMPLATES"]["test.self"],
                "TESTS_LIST_TEMPLATE" => $arParams["PAGE_URL_SITE_SHOW"].$arParams["TESTS_LIST_TEMPLATE"],
                "TEST_DETAIL_TEMPLATE"	=> $arParams["PAGE_URL_SITE_SHOW"].$arResult["URL_TEMPLATES"]["test"],
                "CHECK_PERMISSIONS"	=> $arParams["CHECK_PERMISSIONS"],
                'LEARNING_GROUP_ACTIVE_FROM'          => $arResult['LEARNING_GROUP_ACTIVE_FROM'],
                'LEARNING_GROUP_ACTIVE_TO'            => $arResult['LEARNING_GROUP_ACTIVE_TO'],
                'LEARNING_GROUP_CHAPTERS_ACTIVE_FROM' => $arResult['LEARNING_GROUP_CHAPTERS_ACTIVE_FROM'],
                "SET_TITLE" => "N",
            ),
                $component
            );?>
        </div>
    </div>
    <?php
    ob_end_flush();
}

if ($arResult['SEARCH_RESULT_QUERY']) {
    if (!$component->isAjax()) {
        ?>
        <script>
            BX.ready(function () {
                void new BX.Landing.Pub.SearchResult();
            });
        </script>
        <?php
    }
}

if ($component->request('ts')) {
    ?>
    <script>
        BX.ready(function () {
            void new BX.Landing.Pub.TimeStamp();
        });
    </script>
    <?php
}


if ($arParams['TYPE'] === 'COURSE') {
    ?>
    <script>
        BX.ready(function () {
            void new BX.Landing.Pub.DiskFile();
        });
    </script>
    <?php

}

?>
<div class="row">
    <div class="learn-left-data col-lg-2" id="layout-left-column">
        <? $APPLICATION->IncludeComponent("bitrix:learning.course.tree", "landing", array(
            "COURSE_ID" => $arResult["COURSE"]["COURSE_ID"],
            "CHECK_PERMISSIONS" => "Y",
            "COURSE_DETAIL_TEMPLATE" => $arParams["COURSE_DETAIL_TEMPLATE"],
            "TESTS_LIST_TEMPLATE" => $arParams["TESTS_LIST_TEMPLATE"],
            "PAGE_URL_SITES" => $arParams["PAGE_URL_SITES"]
        ),
            $component
        ); ?>
    </div>
    <div class="learn-right-data col-lg-10" id="layout-right-column">
        <?php
        // landing view
        $landing->view([
            'check_permissions' => false
        ]);
        ?>
    </div>

</div>
<?


// available view
$check = \Bitrix\Landing\Restriction\Manager::isAllowed(
    'limit_knowledge_base_number_page_view',
    ['ID' => $landing->getSiteId()]
);
if (!$check) {
    ?>
    <script>
        BX.ready(function () {
            document.body.style.opacity = 0.1;
            document.addEventListener('click', function handler(e) {
                e.stopPropagation();
                e.preventDefault();
            }, true);
            top.BX.UI.InfoHelper.show('limit_knowledge_base_number_page_view');
        });
    </script>
    <?php
}

// assets
$assets = Assets\Manager::getInstance();
$assets->addAsset(
    'landing_public',
    Assets\Location::LOCATION_AFTER_TEMPLATE
);
$viewMode = $component->isPreviewMode() ? 'preview' : 'view';
$publicModeInit = '
	BX.namespace("BX.Landing");
	BX.Landing.getMode = () => "' . $viewMode . '";
';
$assets->addString(
    "<script>{$publicModeInit}</script>",
);
$assets->addAsset(
    Config::get('js_core_public'),
    Assets\Location::LOCATION_KERNEL
);
$assets->addAsset('landing_critical_grid', Assets\Location::LOCATION_BEFORE_ALL);
?>
<?php if ($viewMode === 'preview' && $component->request('scrollTo')): ?>
    <script>
        const scrollToElementId = '<?= CUtil::JSEscape(htmlspecialcharsbx($component->request('scrollTo')))?>';
        const scrollToElement = document.getElementById(scrollToElementId);

        if (scrollToElement) {
            scrollToElement.scrollIntoView();
        }
    </script>
<?php elseif ($viewMode === 'preview'): ?>
    <style>
        [data-b24-crm-hello-cont] {
            display: none;
        }
    </style>
<?php endif; ?>

<?php if ($b24Installed): ?>
    <script>
        (function () {
            new BX.Landing.Metrika();
        })();
    </script>
<?php endif; ?>

<script>
    BX.ready(function () {
        void new BX.Landing.Pub.PageTransition();
        BX.Controll.Learning.init();
    });
</script>

<?php
$hooksSite = Hook::getForSite($landing->getSiteId());
if (!$masterFrame && !$formEditor && isset($hooksSite['COPYRIGHT'])) {
    $lang = $landing->getMeta()['SITE_LANG'];
    $hooksSite['COPYRIGHT']->setLang($lang);
    $hooksSite['COPYRIGHT']->setSiteId($landing->getSiteId());
    Manager::setPageView('BeforeBodyClose', $hooksSite['COPYRIGHT']->view());
}
?>
