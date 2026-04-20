<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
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
?>
<div class="ipr_alert" style="border-color: <?=$arParams['BORDER_COLOR']?>">
    <div class="ipr_alert_icon">
        <svg width="23" height="23" viewBox="0 0 23 23" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M11.5 20.5C13.8869 20.5 16.1761 19.5518 17.864 17.864C19.5518 16.1761 20.5 13.8869 20.5 11.5C20.5 9.11305 19.5518 6.82387 17.864 5.13604C16.1761 3.44821 13.8869 2.5 11.5 2.5C9.11305 2.5 6.82387 3.44821 5.13604 5.13604C3.44821 6.82387 2.5 9.11305 2.5 11.5C2.5 13.8869 3.44821 16.1761 5.13604 17.864C6.82387 19.5518 9.11305 20.5 11.5 20.5ZM11.5 22.75C5.28663 22.75 0.25 17.7134 0.25 11.5C0.25 5.28663 5.28663 0.25 11.5 0.25C17.7134 0.25 22.75 5.28663 22.75 11.5C22.75 17.7134 17.7134 22.75 11.5 22.75ZM10.375 16H12.625V18.25H10.375V16ZM10.375 4.75H12.625V13.75H10.375V4.75Z" fill="#FFB23E"/>
        </svg>
    </div>
    <div class="ipr_alert_content">
        <?php if($arParams['TITLE']):?>
        <span class="ipr_alert_content_title">
            <?=$arParams['TITLE']?>
        </span>
        <?php endif;?>
        <?php if($arParams['DESCRIPTION']):?>
        <span class="ipr_alert_content_description">
            <?=($arParams['IN_HTML'] == 'Y' ? $arParams['~DESCRIPTION'] : $arParams['DESCRIPTION'])?>
        </span>
        <?php endif;?>
    </div>
</div>