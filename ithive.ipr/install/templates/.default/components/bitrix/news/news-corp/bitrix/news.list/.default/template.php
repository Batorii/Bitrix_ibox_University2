<?php if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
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

<?php if ($arParams["DISPLAY_TOP_PAGER"]): ?>
    <?=$arResult["NAV_STRING"]?><br/>
<?php endif; ?>

<div class="news-list">

    <?php foreach($arResult["ITEMS"] as $arItem):?>

    <?php
    $detailLink = ($arItem['PROPERTIES']['LINK']['VALUE']) ? $arItem['PROPERTIES']['LINK']['VALUE'] : $arItem["DETAIL_PAGE_URL"];
    $this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
    $this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
    ?>

        <div class="ithive_container" id="<?=$this->GetEditAreaId($arItem['ID']);?>">

            <a href="<?=$arItem['DETAIL_PAGE_URL']?>">

                <div
                    class="ithive_container__picture"
                    <?php if($arItem['PREVIEW_PICTURE']): ?>
                    style="background-image: url('<?=$arItem['PREVIEW_PICTURE']['SRC']?>')"
                    <?php endif; ?>
                    >
                </div>

            </a>

            <div class="ithive_container__content">
                <div class="ithive_container__content_title">
                    <?=$arItem['NAME']?>
                </div>
                <?php if($arItem['PREVIEW_TEXT']): ?>
                <div class="ithive_container__content_preview">
                    <?=$arItem['PREVIEW_TEXT']?>
                </div>
                <?php endif; ?>
            </div>

            <div class="ithive_container__bottom">
                <div class="ithive_container__bottom_date">
                <?php if($arItem['DISPLAY_ACTIVE_FROM']): ?>
                    <?=$arItem['DISPLAY_ACTIVE_FROM']?>
                <?php endif; ?>
                </div>
                <a class="ithive_container__bottom_button" href="<?=($arItem['PROPERTIES']['LINK']['VALUE'] ?: $arItem['DETAIL_PAGE_URL'])?>" <?if ($arItem['PROPERTIES']['LINK']['VALUE']) {?>target="_blank" <?}?>>
                <?=Loc::getMessage('CT_BNL_ELEMENT_MORE')?>
                </a>
            </div>

        </div>

    <?php endforeach;?>

</div>

<?php if($arParams["DISPLAY_BOTTOM_PAGER"]): ?>
    <br/><?=$arResult["NAV_STRING"]?>
<?php endif; ?>
