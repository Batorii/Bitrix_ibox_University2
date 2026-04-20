<?php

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

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

$APPLICATION->SetTitle($arResult['ACTION_DATA']['NAME']);

?>

<div id="ipr_action_detail">

    <?php if ($arParams['IS_MOBILE']) : ?>
    <?php # MOBILE ------------------------------------------------------------------------------------------------- ?>

    <?php if ($arResult['ACTION_DATA']['PROPS']['REQUIRED']['VALUE']) : ?>
    <div class="ipr_action_detail__item mobile">
        <div class="title mobile"><?=Loc::getMessage('REQUIRED_FOR')?>:</div>
        <div class="competence_list">
        <?php
        $APPLICATION->IncludeComponent(
            'ithive:ipr.competencies.view',
            '',
            [
                    'COMPETENCY_IDS' => $arResult['ACTION_DATA']['PROPS']['REQUIRED']['VALUE']
            ]
        )
        ?>
        </div>
    </div>
    <?php endif; ?>

    <?php if ($arResult['ACTION_DATA']['PROPS']['RECOMMENDED']['VALUE']) : ?>
    <div class="ipr_action_detail__item mobile">
        <div class="title mobile"><?=Loc::getMessage('RECOMMENDED_FOR')?>:</div>
        <?php
        $APPLICATION->IncludeComponent(
            'ithive:ipr.competencies.view',
            '',
            [
                    'COMPETENCY_IDS' => $arResult['ACTION_DATA']['PROPS']['RECOMMENDED']['VALUE']
            ]
        )
        ?>
        </div>
    </div>
    <?php endif; ?>

    <?php if ($arResult['ACTION_DATA']['PREVIEW_TEXT']) : ?>
    <div class="ipr_action_detail__item mobile">
        <div class="title mobile"><?=Loc::getMessage('DESCRIPTION')?>:</div>
        <div class="description">
            <?=$arResult['ACTION_DATA']['PREVIEW_TEXT']?>
        </div>
    </div>
    <?php
    endif; ?>
<?php
if (!empty($arResult['ACTION_DATA']['PROPS']['PRIVATE']['USER_NAME'])): ?>
    <div class="ipr_action_detail__item mobile">
        <div class="title mobile"><?= Loc::getMessage('ADDED_EMPLOYEE') ?>:</div>
        <div class="employee">
            <a href="/company/personal/user/<?= $arResult['ACTION_DATA']['PROPS']['PRIVATE']['VALUE'] ?>/">
                <?= $arResult['ACTION_DATA']['PROPS']['PRIVATE']['USER_NAME'] ?>
            </a>
        </div>
    </div>
<?php
endif; ?>
    <script>
        BXMobileApp.UI.Page.TopBar.title.setText('<?=$arResult['ACTION_DATA']['NAME']?>');
        BXMobileApp.UI.Page.TopBar.title.setDetailText('<?=$arResult['COMPETENCE_TITLE']?>');
        BXMobileApp.UI.Page.TopBar.title.show();
    </script>

    <?php else : ?>
    <?php # DESKTOP ------------------------------------------------------------------------------------------------ ?>

        <?php if ($arResult['ACTION_DATA']['PROPS']['REQUIRED']['VALUE']) : ?>
        <div class="ipr_action_detail__item">
            <div class="title"><?=Loc::getMessage('REQUIRED_FOR')?>:</div>
            <div class="competence_list">
            <?php
            $APPLICATION->IncludeComponent(
                'ithive:ipr.competencies.view',
                '',
                [
                        'COMPETENCY_IDS' => $arResult['ACTION_DATA']['PROPS']['REQUIRED']['VALUE']
                ]
            )
            ?>
            </div>
        </div>
        <?php endif; ?>

        <?php if ($arResult['ACTION_DATA']['PROPS']['RECOMMENDED']['VALUE']) : ?>
        <div class="ipr_action_detail__item">
            <div class="title"><?=Loc::getMessage('RECOMMENDED_FOR')?>:</div>
            <?php
            $APPLICATION->IncludeComponent(
                'ithive:ipr.competencies.view',
                '',
                [
                        'COMPETENCY_IDS' => $arResult['ACTION_DATA']['PROPS']['RECOMMENDED']['VALUE']
                ]
            )
            ?>
            </div>
        </div>
        <?php endif; ?>

        <?php if ($arResult['ACTION_DATA']['PREVIEW_TEXT']) : ?>
        <div class="ipr_action_detail__item">
            <div class="title"><?=Loc::getMessage('DESCRIPTION')?>:</div>
            <div class="description">
                <?=$arResult['ACTION_DATA']['PREVIEW_TEXT']?>
            </div>
        </div>
        <?php endif; ?>
        <?php if(!empty($arResult['ACTION_DATA']['PROPS']['PRIVATE']['USER_NAME'])):?>
        <div class="ipr_action_detail__item">
            <div class="title"><?=Loc::getMessage('ADDED_EMPLOYEE')?>:</div>
            <div class="employee">
                <a href="/company/personal/user/<?=$arResult['ACTION_DATA']['PROPS']['PRIVATE']['VALUE']?>/">
                    <?=$arResult['ACTION_DATA']['PROPS']['PRIVATE']['USER_NAME']?>
                </a>
            </div>
        </div>
        <?php endif;  ?>
    <?php endif;  ?>

</div>
