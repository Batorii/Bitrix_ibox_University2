<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
    die();
}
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

use Bitrix\Main\Localization\Loc;

?>

<div class="ithive_mobile_navigation_container" id="ithive_mobile_navigation_container">
    <div class="content">

        <?php
        $found = false;
        ?>

        <?php foreach ($arResult['ITEMS'] as $key => $arItem): ?>

            <?php if ($arItem['SELECTED']): ?>

                <a href="<?= $arResult['ITEMS'][$key + 1]['URL']; ?>">
                    <div class="navigation">

                        <?php if (isset($arResult['ITEMS'][$key + 1])): ?>
                            <?php
                            $iconClass = '';
                            switch ($arResult['ITEMS'][$key + 1]['TYPE']) {
                                case 'CH':
                                    $iconClass = ' chapter';
                                    break;
                                case 'LE':
                                    $iconClass = ' lesson';
                                    break;
                                case 'TE':
                                case 'TL':
                                    $iconClass = ' test-list';
                                    break;
                                case 'RE':
                                    $iconClass = ' rating-page';
                                    break;
                                default:
                                    break;
                            }
                            ?>
                            <div class="next <?=$arResult['ITEMS'][$key + 1]['TYPE'] !== 'RE' ? : 'align_items_end'?>">
                                <div class="icon <?= $iconClass ?>"></div>
                                <div class="description">
                                    <?php if ($arResult['ITEMS'][$key + 1]['TYPE'] !== 'RE'): ?>
                                    <div class="label">
                                        <?= Loc::getMessage('NEXT') ?>
                                    </div>
                                    <?php endif; ?>
                                    <div class="name">
                                        <?= $arResult['ITEMS'][$key + 1]['NAME'] ?>
                                    </div>
                                </div>
                                <div class="arrow"></div>
                            </div>
                        <?php endif;?>

                    </div>
                </a>

                <?php
                $found = true;
                break;
                ?>

            <?php endif; ?>

        <?php endforeach; ?>

    </div>
</div>