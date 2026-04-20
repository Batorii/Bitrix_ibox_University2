<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Main\Context,
    Bitrix\Main\Engine\CurrentUser,
    Bitrix\Main\Localization\Loc,
    Bitrix\Main\UI\Extension;

/** @var array $arParams */
/** @var array $arResult */
/** @var CBitrixComponentTemplate $this */
/** @var string $templateName */
/** @var string $templateFile */
/** @var string $templateFolder */
/** @var string $componentPath */
/** @var CBitrixComponent $component */

Extension::load(["ui", "ui.alerts", "ui.buttons", "ui.progressbar", "ui.forms", "ui.hint", "translit"]);
Loc::loadMessages(__FILE__);
$server = Context::getCurrent()->getServer();
$isHttps = Context::getCurrent()->getRequest()->isHttps();
$url = ($isHttps ? 'https' : 'http') . "://" . $server->get("SERVER_NAME") . $componentPath . "/ajax.php";
$userId = CurrentUser::get()->getId();
$action = $arParams["SEF_FOLDER"] . $arParams["SEF_URL_TEMPLATES"]["import"] . "?IFRAME=Y&IFRAME_TYPE=SIDE_SLIDER";
$textBefore = ((int) $arResult["STEP"] !== 2) ? Loc::getMessage("ITHIVE_IMPORT_PROCESS") : Loc::getMessage("ITHIVE_IMPORT_READ");
$errorText = $arResult["ERROR"] ? Loc::getMessage("ITHIVE_IMPORT_ERROR_TYPE") : ($arResult["ERROR_SITE"] ? Loc::getMessage("ITHIVE_IMPORT_ERROR_SITE24") : ($arResult["ERROR_REST"] ? Loc::getMessage("ITHIVE_IMPORT_ERROR_REST") : ""));
if (!empty($arResult["CUSTOM_ERROR"])) {
    $errorText = $arResult["CUSTOM_ERROR"];
}
$buttonImport = ($arResult["STEP"] === 3) ? (($arResult["ERROR"] || $arResult["ERROR_SITE"] || $arResult["ERROR_REST"]) ? '<button class="ui-btn ui-btn-disabled">' . Loc::getMessage("ITHIVE_IMPORT_BTN_SUB") . '</button>' : '<button id="ithive-course-import-btn" type="submit" class="ui-btn ui-btn-success">' . Loc::getMessage("ITHIVE_IMPORT_BTN_SUB") . '</button>') : false;
$buttonClose = ($arResult["STEP"] !== 1) ? '<button id="ithive-course-import-close" class="ui-btn ui-btn-link ithive-course-export-dnone">' . Loc::getMessage("ITHIVE_IMPORT_BTN_CLOSE") . '</button>' : false;
$buttons = [];
if ($buttonImport) {
    $buttons[] = ["TYPE" => "custom", "LAYOUT" => $buttonImport];
}

if ($buttonClose) {
    $buttons[] = ["TYPE" => "custom", "LAYOUT" => $buttonClose];
}
?>
<div class="ithive-course-import">
    <?if ($arResult["STEP"] <= 5) {?>
        <form class="ithive-course-import-form ithive-course-import-form--<?= $arResult["STEP"]?>" id="ithive-import" method="POST" action="<?= $action ?>" enctype="multipart/form-data">
            <input name="STEP" type="hidden" value="<?= ($arResult["STEP"] + 1); ?>">
            <input name="FILE_ID" type="hidden" value="<?= $arResult["FILE_ID"]; ?>">
            <input name="FILE_PATH" type="hidden" value="<?= $arResult["FILE_PATH"]; ?>">
            <input name="CUSTOM_ERROR" type="hidden" value="<?= $arResult["CUSTOM_ERROR"] ? 1 : 0; ?>">
            <input name="COURSE" type="hidden" value='<?= $arResult["COURSE"]; ?>'>
            <?if ($arResult["STEP"] === 4) {?>
                <input name="NAME" type="hidden" value="<?= $arResult["NAME"]; ?>">
                <input name="COURSE_CODE" type="hidden" value="<?= $arResult["COURSE_CODE"]; ?>">
                <input name="SCORM" type="hidden" value="<?= $arResult["SCORM"]; ?>">
            <?}?>
            <?if ($arResult["STEP"] === 3) {?>
                <input name="NAME" type="hidden" value="<?= $arResult["NAME"]; ?>">
                <input name="COURSE_CODE" type="hidden" value="<?= $arResult["COURSE_INFO"]["CODE"]; ?>">
            <?}?>

            <?if (!empty($errorText)) {?>
                <div class="ui-alert ui-alert-danger ui-alert-icon-info">
                    <span class="ui-alert-message"><?= $errorText; ?></span>
                </div>
            <?} else if ($arResult["WARNING"]) {?>
                <div class="ui-alert ui-alert-warning ui-alert-icon-info">
                    <span class="ui-alert-message"><?= Loc::getMessage("ITHIVE_IMPORT_WARNING"); ?></span>
                </div>
            <?}?>

            <?switch ((int) $arResult["STEP"]) {
                case 1:?>
                    <div class="ithive-course-import-block">
                        <p class="ithive-course-import-block-title"><?= Loc::getMessage("ITHIVE_IMPORT_TITLE"); ?></p>
                    </div>
                    <label class="ithive-course-import-label ui-btn ui-btn-success">
                        <input class="ithive-course-import-file" name="FILE" type="file" value="<?= ((int) $arResult["STEP"] + 1)?>" accept=".tar.gz, .zip">
                        <?= Loc::getMessage("ITHIVE_IMPORT_ADD_FILE"); ?>
                    </label>
                    <?break;
                case 2:
                case 4:?>
                    <div class="ithive-course-import-process"></div>
                    <?break;
                case 3:
                    if (!empty($arResult["COURSE_INFO"])) {?>
                        <div class="ui-form-content">
                            <div class="ithive-course-import-form-row ui-form-row">
                                <div class="ui-form-label">
                                    <label class="ithive-course-import-form-label ui-ctl-label-text" for="field-name"><?=Loc::getMessage("ITHIVE_IMPORT_NAME_COURSE")?></label>
                                </div>
                                <?if (!empty($arResult["COURSE_INFO"]["CODE"])) {
                                    $dis = ($arResult["ERROR_SITE"] || $arResult["ERROR_REST"]) ? "disabled" : "";
                                    $class = ($arResult["ERROR_SITE"] || $arResult["ERROR_REST"]) ? "" : " setLinked active";
                                ?>
                                    <div class="ithive-course-import-form-textbox ui-ctl ui-ctl-textbox ui-ctl-w100">
                                        <input type="text" id="field-name" class="ithive-course-import-form-input ui-ctl-element" name="NAME" value="<?= \htmlspecialcharsbx($arResult["COURSE_INFO"]["TITLE"]); ?>" placeholder="<?= Loc::getMessage("ITHIVE_IMPORT_NAME_COURSE_PLACEHOLDER") ?>" <?= $dis ?>>
                                        <div class="ithive-course-import-form-setLinked<?= $class ?>"></div>
                                    </div>
                                <?} else {?>
                                    <div class="ui-ctl ui-ctl-textbox ui-ctl-w100">
                                        <input type="text" id="field-name" class="ithive-course-import-form-input ui-ctl-element" name="NAME" value="<?= \htmlspecialcharsbx($arResult["COURSE_INFO"]["TITLE"]); ?>" placeholder="<?= Loc::getMessage("ITHIVE_IMPORT_NAME_COURSE_PLACEHOLDER") ?>">
                                    </div>
                                <?}?>
                            </div>
                            <?if (!empty($arResult["COURSE_INFO"]["CODE"])) {?>
                                <div class="ithive-course-import-form-row ui-form-row">
                                    <div class="ui-form-label">
                                        <label class="ithive-course-import-form-label ui-ctl-label-text" for="field-code">
                                            <?=Loc::getMessage("ITHIVE_IMPORT_CODE_COURSE")?>
                                            <span class="ithive-course-import-form-hint" data-hint="<?=Loc::getMessage("ITHIVE_IMPORT_CODE_COURSE_HINT")?>"></span>
                                        </label>
                                    </div>
                                    <div class="ithive-course-import-form-textbox ui-ctl ui-ctl-textbox ui-ctl-w100">
                                        <input type="text" id="field-code" class="ithive-course-import-form-input ui-ctl-element" name="CODE" value="<?= $arResult["COURSE_INFO"]["CODE"]; ?>" <?= $dis ?>>
                                        <div class="ithive-course-import-form-setLinked<?= $class ?>"></div>
                                    </div>
                                </div>
                            <?}?>
                        </div>
                        <table class="ithive-course-import-table">
                            <tbody class="ithive-course-import-body">
                                <tr class="ithive-course-import-row">
                                    <td class="ithive-course-import-column ithive-course-import-column-name"><?= Loc::getMessage("ITHIVE_IMPORT_SITE24_COURSE"); ?></td>
                                    <td class="ithive-course-import-column">
                                        <?if ($arResult["COURSE_INFO"]["CODE"]) {?>
                                            <?= Loc::getMessage("ITHIVE_IMPORT_SITE24_YES_COURSE"); ?>
                                        <?} else {?>
                                            <?= Loc::getMessage("ITHIVE_IMPORT_SITE24_NO_COURSE"); ?>
                                        <?}?>
                                    </td>
                                </tr>
                                <tr class="ithive-course-import-row">
                                    <td class="ithive-course-import-column ithive-course-import-column-name"><?= Loc::getMessage("ITHIVE_IMPORT_CHAPTERS_COURSE"); ?></td>
                                    <td class="ithive-course-import-column"><?= $arResult["COURSE_INFO"]["CHA"]; ?></td>
                                </tr>
                                <tr class="ithive-course-import-row">
                                    <td class="ithive-course-import-column ithive-course-import-column-name"><?= Loc::getMessage("ITHIVE_IMPORT_LESSONS_COURSE"); ?></td>
                                    <td class="ithive-course-import-column"><?= $arResult["COURSE_INFO"]["LES"]; ?></td>
                                </tr>
                                <tr class="ithive-course-import-row">
                                    <td class="ithive-course-import-column ithive-course-import-column-name"><?= Loc::getMessage("ITHIVE_IMPORT_TESTS_COURSE"); ?></td>
                                    <td class="ithive-course-import-column"><?= $arResult["COURSE_INFO"]["TES"]; ?></td>
                                </tr>
                                <tr class="ithive-course-import-row">
                                    <td class="ithive-course-import-column ithive-course-import-column-name"><?= Loc::getMessage("ITHIVE_IMPORT_QUESTIONS_COURSE"); ?></td>
                                    <td class="ithive-course-import-column"><?= $arResult["COURSE_INFO"]["QUE"]; ?></td>
                                </tr>
                            </tbody>
                        </table>
                        <?if (empty($arResult["COURSE_INFO"]["CODE"])) {
                            $check = $arResult["COURSE_INFO"]["SCORM"] ? "checked" : "";
                        ?>
                            <label class="ithive-course-import-form-checkbox ui-ctl ui-ctl-checkbox">
                                <input name="SCORM" type="checkbox" class="ui-ctl-element" <?= $check ?>>
                                <div class="ithive-course-import-form-text ui-ctl-label-text">
                                    <?= Loc::getMessage("ITHIVE_IMPORT_SCORM"); ?>
                                    <span class="ithive-course-import-form-hint" data-hint="<?=Loc::getMessage("ITHIVE_IMPORT_SCORM_HINT")?>"></span>
                                </div>
                            </label>
                        <?}?>
                    <?}
                    break;
                default:
                    break;
            }?>
        </form>
    <?}?>
    <?if ($arResult["STEP"] === 4) {?>
        <dialog class="ithive-dialog ithive-course-import-dialog">
            <div class="ithive-dialog-container">
                <p class="ithive-dialog-title"><?= Loc::getMessage("ITHIVE_IMPORT_POPUP_TILE"); ?></p>
                <p class="ithive-dialog-text"><?= Loc::getMessage("ITHIVE_IMPORT_POPUP_TEXT"); ?></p>
                <div class="ithive-dialog-buttons">
                    <button id="ithive-course-import-dialog-close" class="ui-btn ui-btn-success"><?= Loc::getMessage("ITHIVE_IMPORT_POPUP_BTN"); ?></button>
                    <button id="ithive-course-import-dialog-finish" class="ui-btn ui-btn-light-border"><?= Loc::getMessage("ITHIVE_IMPORT_POPUP_BTN_CLOSE"); ?></button>
                </div>
            </div>
        </dialog>
    <?}?>
</div>
<?if (!empty($buttons)) {?>
    <?$APPLICATION->IncludeComponent("bitrix:ui.button.panel", "", [
        "BUTTONS" => $buttons
    ]);?>
<?}?>
<script>
    document.addEventListener("DOMContentLoaded", () => {
        "use strict";
        
        new IthiveCourseImport({
            step: <?= $arResult["STEP"]; ?>,
            userId: '<?= $userId; ?>',
            url: '<?= $url ?>',
            textBefore: '<?= $textBefore; ?>',
        });
    });
</script>
