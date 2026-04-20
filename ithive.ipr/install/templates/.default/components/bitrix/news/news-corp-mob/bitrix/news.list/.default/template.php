<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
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
$this->setFrameMode(true);
?>

<div class="news-list">

    <?php if ($arParams['DISPLAY_TOP_PAGER']): ?>
        <?= $arResult['NAV_STRING'] ?><br/>
    <?php endif; ?>

    <?php foreach ($arResult['ITEMS'] as $arItem): ?>

        <div class="news_container">

            <?php if($arParams['DISPLAY_PICTURE'] === 'Y' && $arItem['PREVIEW_PICTURE']):?>

            <?php if($arResult['USER_HAVE_ACCESS']):?>
            <a href="<?=$arItem['DETAIL_PAGE_URL']?>">
            <?php endif;?>

                <?php if($arItem['PREVIEW_PICTURE']): ?>
                <div class="picture_container">
                    <img class="picture" src="<?=$arItem['PREVIEW_PICTURE']['SRC']?>">
                </div>
                <?php endif; ?>

            <?php if($arResult["USER_HAVE_ACCESS"]):?>
            </a>
            <?php endif;?>

            <?php endif;?>

            <?php if($arParams['DISPLAY_NAME'] === 'Y'):?>
            <div class="news_container__title">
                <?=$arItem['NAME']?>
            </div>
            <?php endif;?>

            <?php if($arParams['DISPLAY_PREVIEW_TEXT'] === 'Y' && $arItem["PREVIEW_TEXT"]):?>
            <div class="news_container__description">
                <?=$arItem['PREVIEW_TEXT']?>
            </div>
            <?php endif;?>

            <?php if($arParams['DISPLAY_DATE'] === 'Y' && $arItem['DISPLAY_ACTIVE_FROM']):?>
            <div class="news_container__date">
                <?=$arItem['DISPLAY_ACTIVE_FROM']?>
            </div>
            <?php endif;?>

            <?php if($arResult['USER_HAVE_ACCESS']):?>
            <div class="news_container__buttons">
                <a href="<?=($arItem['PROPERTIES']['LINK']['VALUE'] ?: $arItem['DETAIL_PAGE_URL'])?>" <?if ($arItem['PROPERTIES']['LINK']['VALUE']) {?>target="_blank" <?}?> class="news_container__buttons_open"><?=Loc::getMessage('CT_BNL_ELEMENT_MORE')?></a>
            </div>
            <?php endif;?>

        </div>

    <?php endforeach; ?>

    <?php if ($arParams['DISPLAY_BOTTOM_PAGER']): ?>
        <br/><?= $arResult['NAV_STRING'] ?>
    <?php endif; ?>

</div>
