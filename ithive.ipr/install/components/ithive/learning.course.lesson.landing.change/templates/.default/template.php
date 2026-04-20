<?php
/**
 * Bitrix vars
 *
 * @var array $arParams
 * @var array $arResult
 * @var CBitrixComponent $component
 * @var CBitrixComponentTemplate $this
 * @global CMain $APPLICATION
 * @global CUser $USER
 */
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true)
{
    die();
}

use Bitrix\Main\Application;
use Bitrix\Main\Loader;
use Bitrix\Main\UI;
use Bitrix\Main\UI\Extension;
use Bitrix\Main\Web\Uri;
use Bitrix\Main\Localization\Loc;

/** @var array $arParams */
/** @var array $arResult */
/** @var string $templateFolder */
/** @var \LandingSiteTileComponent $component */

Extension::load(['translit','sidepanel', 'main.qrcode', 'ui.dialogs.messagebox', 'marketplace', 'applayout', 'ui.fonts.opensans']);
if (Loader::includeModule('ui'))
{
    Ui\Extension::load('ui.buttons');
    Ui\Extension::load('ui.layout-form');
    Ui\Extension::load('ui.forms');
    Ui\Extension::load('ui.hint');
    Ui\Extension::load('landing.settingsform.designpreview');
    Ui\Extension::load('landing.settingsform.colorpickertheme');
}

$isAjax = $component->isAjax();
$context = Application::getInstance()->getContext();
$request = $context->getRequest();

if(Loader::includeModule('ui'))
{
    UI\Extension::load('ui.buttons');
    UI\Extension::load('main.loader');
}

// some url
$uriSave = new Uri(htmlspecialcharsback(POST_FORM_ACTION_URI));
$uriSave->addParams(array(
    'action' => 'save'
));
$uriDomain = new Uri(
    str_replace('#site_edit#', $row['ID']['CURRENT'], $arParams['PAGE_URL_SITE_DOMAIN'])
);
$uriDomain->addParams(array(
    'tab' => '__tab__',
    'IFRAME' => 'Y'
));
$uriCookies = new Uri(
    str_replace('#site_edit#', $row['ID']['CURRENT'], $arParams['PAGE_URL_SITE_COOKIES'])
);
$uriCookies->addParams([
    'IFRAME' => 'Y'
]);

$lessonId = ($arParams["ACTION"] === "add") ? $arParams["LESSON_ID"] : $arResult["LESSON"]["LESSON_ID"];
$classForm = ($arParams["ACTION"] === "add") ? "add" : "edit";
$name = ($arParams["ACTION"] === "add") ? "" : $arResult["LESSON"]["NAME"];
$landingCode = ($arParams["ACTION"] === "add") ? $arParams["LANDING_ID"] : $arResult["LANDING"]["ID"];

?>
<form
        action="<?=htmlspecialcharsbx($uriSave->getUri())?>"
        method="post"
        class="landing-form landing-form-gray-padding landing-form-collapsed landing-form-<?= $classForm ?>"
        id="landing-site-set-form"
>
    <?= bitrix_sessid_post() ?>
    <input type="hidden" name="fields[LESSON_ID]" value="<?=$lessonId?>" />
    <input type="hidden" name="fields[LANDING_ID]" value="<?=$landingCode?>" />
    <input type="hidden" name="fields[SITE_ID]" value="<?=$arParams["SITE_ID"]?>" />
    <div class="landing-settings" id="landing-settings">
        <div id="landing-settings-content" class="landing-settings-content">
            <div class="ui-form">
                <?php
                if ($arResult['ERRORS'])
                {
                    foreach ($arResult['ERRORS'] as $errorCode => $errorMessage)
                    {
                        $errorMessage .= $component->getSettingLinkByError(
                            $errorCode
                        );
                        if ($arResult['FATAL'])
                        {
                            ?>
                            <div class="landing-error-page">
                                <div class="landing-error-page-inner">
                                    <div class="landing-error-page-title"><?= $errorMessage ?></div>
                                    <div class="landing-error-page-img">
                                        <div class="landing-error-page-img-inner"></div>
                                    </div>
                                </div>
                            </div>
                            <?php
                        }
                    }
                }
                ?>
                <div class="ui-form-content">
                    <div class="ui-form-row">
                        <div class="ui-form-label">
                            <label class="ui-ctl-label-text" for="field-name"><?=Loc::getMessage('FIELD_NAME')?></label>
                        </div>
                        <div class="ui-ctl ui-ctl-textbox ui-ctl-w100 ui-ctl-ext-after-icon">
                            <input type="text" id="field-name" class="ui-ctl-element" name="fields[NAME]" value="<?=\htmlspecialcharsbx($name)?>" placeholder="<?= Loc::getMessage("PLACEHOLDER_NAME") ?>">
                            <div class="ui-ctl-after ui-ctl-icon-clear ui-ctl-icon-link setLinked" onclick="BX.Ithive.Course.Lesson.Landing.Change.setLinked(event)"></div>
                        </div>
                    </div>
                    <div class="ui-form-row">
                        <div class="ui-form-label">
                            <label class="ui-ctl-label-text" for="field-code"><?=Loc::getMessage('FIELD_CODE')?><span data-hint="<?=Loc::getMessage('CODE_HINT')?>"></span></label>
                        </div>
                        <div class="ui-ctl ui-ctl-textbox ui-ctl-w100 ui-ctl-ext-after-icon">
                            <input type="text" id="field-code" class="ui-ctl-element" name="fields[CODE]" value="<?=$arResult["LANDING"]["CODE"]?>">
                            <div class="ui-ctl-after ui-ctl-icon-clear ui-ctl-icon-link setLinked" onclick="BX.Ithive.Course.Lesson.Landing.Change.setLinked(event)"></div>
                        </div>
                    </div>
                </div>
                <div class="danger" id="danger"><?=Loc::getMessage("DANGER")?></div>
                <div class="notify" id="notify"><?=Loc::getMessage("NOTIFY")?></div>
            </div>

        </div>

        <?php
        $buttonSave = [
            'TYPE' => 'save',
            'ID' => 'landing-settings-save-btn',
            'NAME' => 'submit',
        ];

        if ($arParams["ACTION"] === "add") {
            $buttonSave["CAPTION"] = Loc::getMessage("BTN_ADD");
        }

        $buttonCancel = [
            'TYPE' => 'cancel',
        ];

        $APPLICATION->IncludeComponent(
            'bitrix:ui.button.panel',
            '',
            ['BUTTONS' => [$buttonSave, $buttonCancel]]
        );

        ?>
        <?php
        $messages = Loc::loadLanguageFile(__FILE__);
        ?>
        <script>
            BX.ready(function() {
                BX.message(<?=CUtil::PhpToJSObject($messages)?>);
                BX.UI.Hint.init(document.querySelector('.landing-settings-content'));
                BX.Ithive.Course.Lesson.Landing.Change.init(
                    <?= CUtil::PhpToJSObject([
                        'siteId' => $arParams['SITE_ID'],
                        'landingId' => $arParams['LANDING_ID'],
                        'codeField' => 'field-code',
                        'nameField' => 'field-name',
                        'containerDanger' => 'danger',
                        'containerId' => 'landing-settings-content',
                        'saveButtonId' => 'landing-settings-save-btn',
                        'action' => $arParams["ACTION"],
                    ]) ?>,
                );
            });
        </script>

        <!-- fonts proxy-->
        <?= $component->getFontProxyUrlScript() ?>
    </div>
</form>