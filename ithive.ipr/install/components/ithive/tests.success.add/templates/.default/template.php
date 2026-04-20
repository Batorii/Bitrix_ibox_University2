<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Main\Loader;
use Bitrix\Main\UI\Extension;
use Bitrix\Main\Localization\Loc;

/** @var array $arParams */
/** @var array $arResult */
/** @global CMain $APPLICATION */
/** @global CUser $USER */
/** @global CDatabase $DB */
/** @var CBitrixComponentTemplate $this */
/** @var string $templateName */
/** @var string $templateFile */
/** @var string $templateFolder */
/** @var string $componentPath */
/** @var CBitrixComponent $component */
$APPLICATION->ShowHead();

$APPLICATION->SetTitle(Loc::getMessage('PROGRAM_TITLE'.($arResult['HAS_NO_TESTS'] ? '_NO_TESTS' : ''), ['#TITLE#' => $arResult['COURSE_NAME']]));
Loader::includeModule('ithive.ipr');
Extension::load(["ui", "ui.buttons"]);

$usersCount = 0;
if (is_array($arResult['SUCCESS_USERS'])) {
    $usersCount = count($arResult['SUCCESS_USERS']);
}

?>
<div data-entity="ipr-view-container" class="ipr-view-container" id="ipr-view-container">
    <div class="ipr_block">
        <p class="ipr_block_info_title"><?= Loc::getMessage('MAIN_INFO'.($arResult['HAS_NO_TESTS'] ? '_NO_TESTS' : '')) ?>
            <span><?= $usersCount ?></span></p>
        <?php
        if (!empty($arResult['DATA']['USERS'])) { ?>
            <div class="ipr_block_info">
                <span></span>
                <p><?= Loc::getMessage('WARNING_INFO'.($arResult['HAS_NO_TESTS'] ? '_NO_TESTS' : '')) ?></p>
            </div>
            <div class="ipr_block_table">
                <div class="table_header">
                    <p><?= Loc::getMessage('EMPLOYEE') ?></p>
                    <p><?= Loc::getMessage('DEPARTMENT') ?></p>
                </div>
                <div class="table_rows">
                    <?php
                    foreach ($arResult['DATA']['USERS'] as $userId => $user) { ?>
                        <div class="row">
                            <div class="row_first_column">
                                <?= \IPR\Helpers\PublicUI::renderUserInfoBlock(
                                    $user['PERSONAL_PHOTO'],
                                    $userId,
                                    $user['NAME'],
                                    $user['WORK_POSITION']
                                ) ?></div>
                            <div class="row_second_column">
                                <?
                                if (isset($arResult['DATA']['DEPARTMENTS'][$userId])) {
                                    echo implode(
                                        ", ",
                                        $arResult['DATA']['DEPARTMENTS'][$userId]
                                    );
                                } else {
                                    echo "";
                                }
                                ?>

                            </div>
                        </div>
                        <?
                    }; ?>
                </div>
            </div>
            <?php
        }; ?>
    </div>

    <div class="ipr-footer-fixed">
        <div class="tasks-form-footer-container">
            <button class="ui-btn ui-btn-link" href="javascript:void(0)"
                    onclick="BX.SidePanel.Instance.close();"
                    id="ipr-cancel"><?= Loc::getMessage('CLOSE_BTN') ?>
            </button>
        </div>
    </div>
</div>
<?php
$messages = Loc::loadLanguageFile(__FILE__);
?>
<script>
    BX.message(<?=CUtil::PhpToJSObject($messages)?>);
</script>