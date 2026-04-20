<? use Bitrix\Main\Localization\Loc;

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
$this->setFrameMode(true);
?>
<div class="bx_item_detail_rating">
    <div class="bx_item_rating" id="rating">
        <?if(!empty($arParams['LABEL'])):?>
        <span class="rating-label"><?=$arParams['LABEL']?></span>
        <?endif?>
        <div class="bx_stars_container">
            <div class="bx_stars_bg"></div>
            <div class="bx_stars_progress" style="width: <?=$arResult['PERCENT']?>%;"></div>
        </div>
        <span class="bx_stars_rating_votes"><?=$arResult['COUNT']?></span>
    </div>
</div>