<?php if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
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
use \Bitrix\Main\Localization\Loc;
$this->setFrameMode(true);
CJSCore::Init(Array("viewer"));
$pictureExist = $arResult['DETAIL_PICTURE'];
?>

<div class="ithive_container">

    <?php if ($pictureExist): ?>

    <div
        class="ithive_container__picture"
        style="background-image: url('<?=$arResult['DETAIL_PICTURE']['SRC']?>')"
        >
    </div>

    <?php endif; ?>

    <div class="ithive_container__content <?=$pictureExist ? "ithive_container__content_left_margin" : ""?>">
        <?php if($arResult['DISPLAY_ACTIVE_FROM']): ?>
        <div class="ithive_container__content_date">
            <?=$arResult['DISPLAY_ACTIVE_FROM']?>
        </div>
        <?php endif; ?>
        <?php if($arResult['DETAIL_TEXT']): ?>
        <div class="ithive_container__content_detail">
            <?=$arResult['DETAIL_TEXT']?>
        </div>
        <?php endif; ?>
    </div>

</div>
