<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

$strNavQueryString = ($arResult["NavQueryString"] != "" ? $arResult["NavQueryString"] . "&amp;" : "");
$strNavQueryStringFull = ($arResult["NavQueryString"] != "" ? "?" . $arResult["NavQueryString"] : "");

?>

<?php if ($arResult["NavPageCount"] > 1): ?>
<div class="blog-page-navigation">
    <?php if ($arResult["bDescPageNumbering"] !== true): ?>
        <?php $bFirst = true; ?>

        <?php /* PREVIOUS PAGE >>> */ ?>
        <?php if($arResult["NavPageNomer"] > 1): ?>
            <?php if ($arResult["bSavePage"]): ?>
                <a class="blog-page-previous" href="<?= $arResult["sUrlPath"] ?>?<?= $strNavQueryString ?>PAGEN_<?= $arResult["NavNum"] ?>=<?= ($arResult["NavPageNomer"] - 1) ?>"><</a>
            <?php else: ?>
                <?php if($arResult["NavPageNomer"] > 2): ?>
                    <a class="blog-page-previous" href="<?= $arResult["sUrlPath"] ?>?<?= $strNavQueryString ?>PAGEN_<?= $arResult["NavNum"] ?>=<?= ($arResult["NavPageNomer"] - 1) ?>"><</a>
                <?php else: ?>
                    <a class="blog-page-previous" href="<?= $arResult["sUrlPath"] ?><?= $strNavQueryStringFull ?>"><</a>
                <?php endif; ?>
            <?php endif; ?>
        <?php endif;?>
        <?php /* <<< PREVIOUS PAGE */ ?>

        <?php
        /* PAGE LIST >>> */
        do {
            if ($arResult["nStartPage"] == $arResult["NavPageNomer"]) {
                echo '
                <span class="'.($bFirst ? "blog-page-first " : "").'blog-page-current">'.$arResult["nStartPage"].'</span>
                ';
            } elseif ($arResult["nStartPage"] == 1 && !$arResult["bSavePage"]) {
                echo '
                <a href="'.$arResult["sUrlPath"].$strNavQueryStringFull.'" class="'.($bFirst ? "blog-page-first" : "").'">'.$arResult["nStartPage"].'</a>
                ';
            } else {
                echo '
                <a href="'.$arResult["sUrlPath"].'?PAGEN_'.$arResult["NavNum"].'='.$arResult["nStartPage"].'" class="'.($bFirst ? "blog-page-first" : "").'">'.$arResult["nStartPage"].'</a>
                ';
            }
            $arResult["nStartPage"]++;
            $bFirst = false;
        } while ($arResult["nStartPage"] + 1 <= $arResult["nEndPage"] + 1);
        /* <<< PAGE LIST */

        /* NEXT PAGE >>> */
        if ($arResult["NavPageNomer"] < $arResult["NavPageCount"]) {
            echo '
            <a class="blog-page-next" href="'.$arResult["sUrlPath"].'?'.$strNavQueryString.'PAGEN_'.$arResult["NavNum"].'='.($arResult["NavPageNomer"] + 1).'">></a>
            ';
        }
        /* <<< NEXT PAGE */

        /* SHOW ALL >>> */
        if ($arResult["bShowAll"]) {
            if ($arResult["NavShowAll"]) {
                echo '
                <a class="blog-page-pagen" href="'.$arResult["sUrlPath"].'?'.$strNavQueryString.'SHOWALL_'.$arResult["NavNum"].'=0>'.GetMessage("nav_paged").'</a>
                ';
            } else {
                echo '
                <a class="blog-page-all" href="'.$arResult["sUrlPath"].'?'.$strNavQueryString.'SHOWALL_'.$arResult["NavNum"].'=1>'.GetMessage("nav_all").'</a>
                ';
            }
        }
        /* <<< SHOW ALL*/

        ?>
    <?php endif;?>
</div>
<?php endif; ?>
