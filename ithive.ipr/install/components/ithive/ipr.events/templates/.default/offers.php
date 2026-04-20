<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Main\Context;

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
$request = Context::getCurrent()->getRequest();
$APPLICATION->IncludeComponent('ithive:ipr.events.menu', '', []);
?>
<?php
ob_start();
?>
<div class="ipr-events-navbar">
    <?php include "offersFilter.php"; ?>
</div>
<?php include "toolbar.php"; ?>
<?php
$customHtml = ob_get_clean();
$APPLICATION->AddViewContent("inside_pagetitle", $customHtml, 20000);
?>
<div class="ipr-events-wrapper">
    <?php
    $APPLICATION->IncludeComponent("ithive:ipr.events.offers", "", [
        "IBLOCK_ID" => $arParams['IBLOCK_ID'],
    ],);
    ?>
</div>
