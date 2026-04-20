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

use Bitrix\Main\Context;
use Bitrix\Main\Localization\Loc;
use \Bitrix\Main\Application;
?>

<?php if (!empty($arResult['ITEMS'])): ?>
    <div class="learn-course-tree no-bootstrap">
        <ul>

            <?php
            $bracketLevel = 0;
            $chapterTests = '';
            ?>

            <?php foreach ($arResult['ITEMS'] as $index => $arItem): ?>

            <?php
            if ($arItem['DEPTH_LEVEL'] <= $bracketLevel) {
                $deltaLevel = $bracketLevel - $arItem['DEPTH_LEVEL'] + 1;
                echo str_repeat("</ul></li>", $deltaLevel);
                $bracketLevel -= $deltaLevel;
            }
            ?>

            <?php // CHAPTER ?>
            <?php if ($arItem['TYPE'] === 'CH'): ?>

            <?php
            $bracketLevel++;

            ?>

            <li
                <?php if ($arItem["CHAPTER_OPEN"] === false): ?>
                    class="close-chapter"
                <?php elseif ($arItem["SELECTED"] === true || in_array($arItem["ID"], $arResult['CHAPTER_IDS_SELECTED'])): ?>
                    class="selected"
                <?php endif ?>
            >
                <div class="tree-item" onClick="JMenu.OpenChapter(this,'<?= $arItem['ID'] ?>')">
                    <div class="chapter"></div>
                    <div class="item-text"
                        <?php if ($arItem["IS_LANDING_LESSON"]): ?>
                            style="cursor: pointer;"
                        <?php endif; ?>
                    >
                        <a title="<?= $arItem['NAME'] ?>"
                            <?php if (!$arItem["IS_LANDING_LESSON"] && $arItem['DELAYED']): ?>
                                style="color:gray;"
                            <?php endif; ?>
                            <?php if (!$arItem["IS_LANDING_LESSON"]): ?>
                                <?php if (!$arItem['DELAYED']): ?>
                                    href="/<?= $arItem['URL'] ?>"
                                <?php else: ?>
                                    href="<?= 'javascript:void(0);' ?>"
                                <?php endif; ?>
                            <? else: ?>
                                href="<?= $arItem['URL'] ?>"

                            <?php endif; ?>
                        >
                            <?= $arItem['NAME'] ?>
                            <?php if ($arItem['DELAYED']): ?>
                                (
                                <?php
                                str_replace(
                                    '#DATE#',
                                    $arItem['DELAYED'],
                                    Loc::getMessage('LEARNING_AVAILABLE_SINCE')
                                )
                                ?>
                                )
                            <?php endif; ?>
                        </a>
                    </div>
                    <div class="chapter-icon <?=(($arItem["SELECTED"] === true || in_array($arItem["ID"], $arResult['CHAPTER_IDS_SELECTED']))?"open":"")?>"></div>
                </div>

                <ul>

                    <?php // LESSON ?>
                    <?php elseif ($arItem["TYPE"] === 'LE'): ?>

                        <li <?php if ($arItem["SELECTED"]): ?> class="selected"<?php endif ?>>
                            <div class="tree-item">
                                <div class="lesson"></div>
                                <div class="item-text">
                                    <a title="<?= $arItem['NAME'] ?>"
                                        <?php if (!$arItem["IS_LANDING_LESSON"] && $arItem['DELAYED']): ?>
                                            style="color:gray;"
                                        <?php endif; ?>
                                        <?php if (!$arItem["IS_LANDING_LESSON"]): ?>
                                            <?php if (!$arItem['DELAYED']): ?>
                                                href="/<?= $arItem['URL'] ?>"
                                            <?php else: ?>
                                                href="<?= 'javascript:void(0);' ?>"
                                            <?php endif; ?>
                                        <? else: ?>
                                            href="<?= $arItem['URL'] ?>"

                                        <?php endif; ?>
                                    >
                                        <?= $arItem['NAME'] ?>
                                        <?php if ($arItem['DELAYED']): ?>
                                            (
                                            <?php
                                            str_replace(
                                                '#DATE#',
                                                $arItem['DELAYED'],
                                                Loc::getMessage('LEARNING_AVAILABLE_SINCE')
                                            )
                                            ?>
                                            )
                                        <?php endif; ?>
                                    </a>
                                </div>
                            </div>

                        </li>

                        <?php // COURSE DESCRIPTION ?>
                    <?php elseif ($arItem['TYPE'] === 'CD'): ?>

                        <li <?php if ($arItem['SELECTED']): ?> class="selected"<?php endif ?>>
                            <div class="tree-item">
                                <div class="course-detail"></div>
                                <div class="item-text">
                                    <a  title="<?= $arItem['NAME'] ?>" href="#"
                                        data-fancybox="" data-slider-ignore-autobinding="true"
                                        onclick="BX.Controll.Learning.closeSlider('/university/learning/<?=$arItem['URL']?>',event);"><?= $arItem['NAME'] ?></a>
                                </div>
                            </div>
                        </li>

                        <?php // TEST ?>
                    <?php elseif ($arItem['TYPE'] === 'TE'): ?>
                    <?
                        $url = $arParams["PAGE_URL_SITES"].$arItem['URL'];
                        $url = str_replace('test.php', $arParams['COURSE_ID'].'/', $url);
                    ?>

                        <li <?php if ($arItem['SELECTED']): ?> class="selected"<?php endif ?>>
                            <div class="tree-item">
                                <div class="test-list <?php if ($arItem['COMPLETED'] === 'Y'): ?>complete<?php elseif ($arItem['COMPLETED'] === 'N' && $arItem['INCOMPLETED'] === 'Y'):?>incomplete<?php endif ?>"></div>
                                <div class="item-text">
                                    <a title="<?= $arItem['NAME'] ?>"
                                        <?php if ($arItem['COMPLETED'] === 'Y'): ?> class="completed"<?php elseif ($arItem['COMPLETED'] === 'N' && $arItem['INCOMPLETED'] === 'Y'):?> class="incompleted"<?php endif ?>
                                            data-fancybox="" data-slider-ignore-autobinding="true"
                                            onclick="BX.Controll.Learning.closeSlider('<?=$url?>',event);"
                                            href="#"><?= $arItem['NAME'] ?>
                                    </a>
                                </div>
                            </div>
                        </li>

                        <?php // TEST LIST ?>
                    <?php elseif ($arItem['TYPE'] === 'TL'): ?>
                        <?
                        $url = $arParams["PAGE_URL_SITES"].$arItem['URL'];
                        $url = str_replace('test.php', $arParams['COURSE_ID'].'/', $url);
                        ?>

                        <li <?php if ($arItem['SELECTED']): ?> class="selected"<?php endif ?>>
                            <div class="tree-item">
                                <div class="test-list"></div>
                                <div class="item-text">
                                    <a title="<?= $arItem['NAME'] ?>"
                                            data-fancybox="" data-slider-ignore-autobinding="true"
                                            onclick="BX.Controll.Learning.closeSlider('<?=$url?>',event);"
                                            href="#"><?= Loc::getMessage('TOTAL_TESTS') ?></a>
                                </div>
                            </div>
                        </li>

                        <?php // RATTING ?>
                    <?php elseif ($arItem['TYPE'] === 'RA'): ?>

                        <li <?php if ($arItem['SELECTED']): ?> class="selected"<?php endif ?>>
                            <div class="tree-item">
                                <div class="rating-page"></div>
                                <div class="item-text">
                                    <a title="<?= $arItem['NAME'] ?>" href="#"
                                       data-fancybox="" data-slider-ignore-autobinding="true"
                                       onclick="BX.Controll.Learning.closeSlider('<?=$arParams["PAGE_URL_SITES"].$arItem['URL']?>',event);"
                                    ><?= $arItem['NAME'] ?></a>
                                </div>
                            </div>
                        </li>

                    <?php endif ?>

                    <?php endforeach ?>

                </ul>
    </div>

    <script type="text/javascript">
        let JMenu = new JCMenu('<?=(array_key_exists('LEARN_MENU_' . $arParams['COURSE_ID'], $_COOKIE) ? CUtil::JSEscape($_COOKIE['LEARN_MENU_' . $arParams['COURSE_ID']]) : '')?>', '<?=$arParams['COURSE_ID']?>');
    </script>

<?php endif ?>