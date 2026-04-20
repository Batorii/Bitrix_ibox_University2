<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

/**
 * @var array $arResult
 * @var array $arParam
 * @var CBitrixComponentTemplate $this
 * @var PageNavigationComponent $component
 */

use Bitrix\Main\Localization\Loc;

$component = $this->getComponent();
$this->setFrameMode(true);
?>
<?php
/**
 * Note:
 * All "a" tags in template are replaced by "span"
 * This need for to avoid JS error when we work with pagination on this implementation on mobile APP bitrix
 */
?>

<div class="ithive_mobile_pagination navigation">

    <?php
    /* PREVIOUS PAGE */
    if ($arResult["CURRENT_PAGE"] > 1):
        if ($arResult["CURRENT_PAGE"] > 2):?>
            <span
                    class="nav nav_previous"
                    data-link="<?= htmlspecialcharsbx($component->replaceUrlTemplate($arResult["CURRENT_PAGE"] - 1)) ?>"
            ><?= Loc::getMessage("grid_nav_prev") ?></span>
        <?php
        else:?>
            <span
                    class="nav nav_previous"
                    data-link="<?= htmlspecialcharsbx($arResult["URL"]) ?>"
            ><?= Loc::getMessage("grid_nav_prev") ?></span>
        <?php
        endif;
    endif;
    ?>

    <?php
    /* PAGES */
    $page = $arResult["START_PAGE"];
    do {
        if ($page == $arResult["CURRENT_PAGE"]):?>
            <span
                    class="nav nav_current"
            ><?= $page ?></span>
        <?php
        elseif ($page == 1):?>
            <span
                    class="nav"
                    data-link="<?= htmlspecialcharsbx($arResult["URL"]) ?>"
            >1</span>
        <?php
        else:?>
            <span
                    class="nav"
                    data-link="<?= htmlspecialcharsbx($component->replaceUrlTemplate($page)) ?>"
            ><?= $page ?></span>
        <?php
        endif;
        $page++;
    } while ($page <= $arResult["END_PAGE"]);
    ?>

    <?php
    /* NEXT PAGE */
    if ($arResult["CURRENT_PAGE"] < $arResult["PAGE_COUNT"]):?>
        <span
                class="nav nav_next"
                data-link="<?= htmlspecialcharsbx($component->replaceUrlTemplate($arResult["CURRENT_PAGE"] + 1)) ?>"
        ><?= Loc::getMessage("grid_nav_next") ?></span>
    <?php
    endif;
    ?>


</div>
