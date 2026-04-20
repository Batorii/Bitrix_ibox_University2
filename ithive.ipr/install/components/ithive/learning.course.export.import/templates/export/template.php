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

Extension::load(["ui", "ui.alerts", "ui.buttons", "ui.progressbar"]);
Loc::loadMessages(__FILE__);
$server = Context::getCurrent()->getServer();
$isHttps = Context::getCurrent()->getRequest()->isHttps();
$url = ($isHttps ? 'https' : 'http') . "://" . $server->get("SERVER_NAME") . $componentPath . "/ajax.php";
$userId = CurrentUser::get()->getId();
$error = $arResult["ERROR"] || $arResult["ERROR_REST"];
$errorText = $arResult["ERROR"] ? Loc::getMessage("ITHIVE_EXPORT_ERROR") : ($arResult["ERROR_REST"] ? Loc::getMessage("ITHIVE_EXPORT_ERROR_REST") : "");
$count = (int) $arResult["COURSE_INFO"]["CHAPTERS"] + (int) $arResult["COURSE_INFO"]["LESSONS"];
?>
<div class="ithive-course-export">
    <div class="ithive-course-export-container">
        <?if ($error) {?>
            <div class="ui-alert ui-alert-danger ui-alert-icon-info">
                <span class="ui-alert-message"><?= $errorText; ?></span>
            </div>
        <?}?>
        <table class="ithive-course-export-table">
            <tbody class="ithive-course-export-body">
                <tr class="ithive-course-export-row">
                    <td class="ithive-course-export-column ithive-course-export-column-name"><?= Loc::getMessage("ITHIVE_EXPORT_NAME_COURSE"); ?></td>
                    <td class="ithive-course-export-column"><?= $arResult["COURSE_INFO"]["NAME"]; ?></td>
                </tr>
                <tr class="ithive-course-export-row">
                    <td class="ithive-course-export-column ithive-course-export-column-name"><?= Loc::getMessage("ITHIVE_EXPORT_CODE_COURSE"); ?></td>
                    <td class="ithive-course-export-column"><?= $arResult["COURSE_INFO"]["CODE_SITE24"]; ?></td>
                </tr>
                <tr class="ithive-course-export-row">
                    <td class="ithive-course-export-column ithive-course-export-column-name"><?= Loc::getMessage("ITHIVE_EXPORT_SITE24_COURSE"); ?></td>
                    <td class="ithive-course-export-column">
                        <?if ($arResult["COURSE_INFO"]["SITE24"]) {?>
                            <?= Loc::getMessage("ITHIVE_EXPORT_SITE24_YES_COURSE"); ?>
                        <?} else {?>
                            <?= Loc::getMessage("ITHIVE_EXPORT_SITE24_NO_COURSE"); ?>
                        <?}?>
                    </td>
                </tr>
                <tr class="ithive-course-export-row">
                    <td class="ithive-course-export-column ithive-course-export-column-name"><?= Loc::getMessage("ITHIVE_EXPORT_CHAPTERS_COURSE"); ?></td>
                    <td class="ithive-course-export-column"><?= $arResult["COURSE_INFO"]["CHAPTERS"]; ?></td>
                </tr>
                <tr class="ithive-course-export-row">
                    <td class="ithive-course-export-column ithive-course-export-column-name"><?= Loc::getMessage("ITHIVE_EXPORT_LESSONS_COURSE"); ?></td>
                    <td class="ithive-course-export-column"><?= $arResult["COURSE_INFO"]["LESSONS"]; ?></td>
                </tr>
                <tr class="ithive-course-export-row">
                    <td class="ithive-course-export-column ithive-course-export-column-name"><?= Loc::getMessage("ITHIVE_EXPORT_TESTS_COURSE"); ?></td>
                    <td class="ithive-course-export-column"><?= $arResult["COURSE_INFO"]["TESTS"]; ?></td>
                </tr>
                <tr class="ithive-course-export-row">
                    <td class="ithive-course-export-column ithive-course-export-column-name"><?= Loc::getMessage("ITHIVE_EXPORT_QUESTIONS_COURSE"); ?></td>
                    <td class="ithive-course-export-column"><?= $arResult["COURSE_INFO"]["QUESTIONS"]; ?></td>
                </tr>
            </tbody>
        </table>
    </div>
    <div class="ithive-course-export-process ithive-course-export-dnone"></div>
    <?if (!$arResult["ERROR"]) {?>
        <dialog class="ithive-dialog ithive-course-export-dialog">
            <div class="ithive-dialog-container">
                <p class="ithive-dialog-title"><?= Loc::getMessage("ITHIVE_EXPORT_POPUP_TILE"); ?></p>
                <p class="ithive-dialog-text"><?= Loc::getMessage("ITHIVE_EXPORT_POPUP_TEXT"); ?></p>
                <div class="ithive-dialog-buttons">
                    <button id="ithive-course-export-dialog-close" class="ui-btn ui-btn-success"><?= Loc::getMessage("ITHIVE_EXPORT_POPUP_BTN"); ?></button>
                    <button id="ithive-course-export-dialog-finish" class="ui-btn ui-btn-light-border"><?= Loc::getMessage("ITHIVE_EXPORT_POPUP_BTN_CLOSE"); ?></button>
                </div>
            </div>
        </dialog>
    <?}?>
</div>
<?
    $buttonExport = $error ? '<button class="ui-btn ui-btn-disabled">' . Loc::getMessage("ITHIVE_EXPORT_BTN") . '</button>' : '<button id="ithive-course-export-btn" type="submit" class="ui-btn ui-btn-success">' . Loc::getMessage("ITHIVE_EXPORT_BTN") . '</button>';
    $buttonClose =  '<button id="ithive-course-export-close" class="ui-btn ui-btn-link ithive-course-export-dnone">' . Loc::getMessage("ITHIVE_EXPORT_BTN_CLOSE") . '</button>';
?>
<?$APPLICATION->IncludeComponent("bitrix:ui.button.panel", "", [
    "BUTTONS" => [
        [
            "TYPE" => "custom",
            "LAYOUT" => $buttonExport,
        ],
        [
            "TYPE" => "custom",
            "LAYOUT" => $buttonClose,
        ]	
    ]
]);?>
<?if (!$arResult["ERROR"]) {?>
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            "use strict";
            
            new IthiveCourseExport({
                courseId: <?= $arResult["COURSE_ID"]; ?>,
                lessonId: <?= $arResult["COURSE_INFO"]["LESSON_ID"]; ?>,
                landingId: <?= $arResult["COURSE_INFO"]["LANDING_SITE_ID"]; ?>,
                code: '<?= $arResult["COURSE_INFO"]["CODE_SITE24"]; ?>',
                count: <?= $count ?>,
                userId: <?= $userId ?>,
                url: '<?= $url ?>',
                textBefore: '<?= Loc::getMessage("ITHIVE_EXPORT_PROCESS"); ?>',
            });
        });
    </script>
<?}?>