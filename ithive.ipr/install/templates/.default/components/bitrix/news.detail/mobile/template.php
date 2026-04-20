<?php
if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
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
?>

<div class="news_content">

    <?php if ($arParams['DISPLAY_PICTURE'] === 'Y' && $arResult['DETAIL_PICTURE']): ?>

    <div class="picture_container">
        <img class="picture" src="<?=$arResult['DETAIL_PICTURE']['SRC']?>">
    </div>

    <?php endif; ?>

    <?php if($arParams['DISPLAY_PREVIEW_TEXT'] === 'Y' && $arResult["PREVIEW_TEXT"]): ?>
    <div class="news_content__text">
        <?=$arResult["PREVIEW_TEXT"]?>
    </div>
    <?php endif;?>

    <?php if($arResult["DETAIL_TEXT"]): ?>
    <div class="news_content__text">
        <?=$arResult["DETAIL_TEXT"]?>
    </div>
    <?php endif; ?>

    <?php if($arParams['DISPLAY_DATE'] === 'Y' && $arResult["DISPLAY_ACTIVE_FROM"]): ?>
    <div class="news_content__date">
        <?=$arResult["DISPLAY_ACTIVE_FROM"]?>
    </div>
    <?php endif; ?>

    <?php
    if (array_key_exists("USE_SHARE", $arParams) && $arParams["USE_SHARE"] == "Y") {
        ?>
        <div class="news-detail-share">
            <noindex>
                <?php
            $APPLICATION->IncludeComponent("bitrix:main.share", "", array(
                    "HANDLERS" => $arParams["SHARE_HANDLERS"],
                    "PAGE_URL" => $arResult["~DETAIL_PAGE_URL"],
                    "PAGE_TITLE" => $arResult["~NAME"],
                    "SHORTEN_URL_LOGIN" => $arParams["SHARE_SHORTEN_URL_LOGIN"],
                    "SHORTEN_URL_KEY" => $arParams["SHARE_SHORTEN_URL_KEY"],
                    "HIDE" => $arParams["SHARE_HIDE"],
                ),
                $component,
                array("HIDE_ICONS" => "Y")
            );
            ?>
            </noindex>
        </div>
        <?php
    }
    ?>
</div>

<script type="text/javascript">
    BXMobileApp.UI.Page.TopBar.title.setText('<?=$arResult["NAME"]?>');
    BXMobileApp.UI.Page.TopBar.title.setDetailText('<?=Loc::getmessage("NEWS")?>');
    BXMobileApp.UI.Page.TopBar.title.show();
</script>
