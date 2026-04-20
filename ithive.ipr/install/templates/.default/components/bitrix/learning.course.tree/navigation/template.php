<?php

if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
    die();
}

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
\CUtil::InitJSCore(array('jquery'))

?>

<div class="course-nav__container">
    <div class="course-nav">
        <?php
        $found = false;
        foreach ($arResult["ITEMS"] as $key => $arItem):

        if ($arItem["SELECTED"]): ?>

        <?php if ($arItem["TYPE"] == "CD"): ?>

        <?php if ($arResult['LAST_LESSON_LINK']): ?>
            <script type="text/javascript">
                BX.ready(function () {
                    var popup = new BX.PopupWindow("lesson-notice-popup", null, {
                        content: '<?=GetMessage("LEARNING_LAST_LESSON")?>',
                        closeIcon: false,
                        titleBar: {content: BX.create("span", {html: '<b><?=GetMessage("COURSE_INFO")?></b>',
                                'props': {
                                    'className': 'lesson-notice-title',
                                    'style': 'display: block; line-height: 50px; text-align: center;'
                                }
                            })
                        },
                        zIndex: 0,
                        offsetLeft: 0,
                        offsetTop: 0,
                        overlay: true,
                        draggable: {restrict: true},
                        buttons: [
                            new BX.PopupWindowButton({
                                text: "<?=GetMessage("YES")?>",
                                className: "popup-window-button-accept",
                                events: {
                                    click: function () {
                                        location.href = '<?=htmlspecialchars_decode($arResult['LAST_LESSON_LINK'])?>';
                                    }
                                }
                            }),
                            new BX.PopupWindowButton({
                                text: "<?=GetMessage("NO")?>",
                                className: "webform-button-link-cancel",
                                events: {
                                    click: function () {
                                        location.href = '<?=htmlspecialchars_decode($arResult["ITEMS"][1]["URL"])?>';
                                    }
                                }
                            })
                        ]
                    });
                    popup.show();
                });
            </script>
        <?php endif; ?>

    </div>
</div>
<?php
return;
endif
?>

<?php if (isset($arResult["ITEMS"][$key + 1])) { ?>
    <div class="course-nav__item course-nav__item-next">
        <?=Loc::getMessage("NEXT") ?>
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
                $iconClass = ' test-list';
                if ($arResult['ITEMS'][$key + 1]['COMPLETED'] === 'Y') {
                    $iconClass = ' test-list complete';
                }
                if ($arResult['ITEMS'][$key + 1]['COMPLETED'] === 'N' && $arResult['ITEMS'][$key + 1]['INCOMPLETED'] === 'Y') {
                    $iconClass = ' test-list incomplete';
                }
                break;
            case 'TL':
                $iconClass = ' test-list';
                break;
            case 'RE':
                $iconClass = ' rating-page';
                break;
            case 'RA':
                $iconClass = ' rating-page';
                break;
            default:
                break;
        }
        ?>

        <a href="<?= $arResult['ITEMS'][$key + 1]['URL']; ?>" class="next <?=$arResult['ITEMS'][$key + 1]['TYPE'] !== 'RE' ? : 'align_items_end'?>" title="<?= $arResult['ITEMS'][$key + 1]['NAME'] ?>">
            <div class="icon <?= $iconClass ?>"></div>
            <div class="name">
                <?= $arResult['ITEMS'][$key + 1]['NAME'] ?>
            </div>
            <div class="arrow-next"></div>
        </a>
    </div>
<?}?>

<?php if (isset($arResult["ITEMS"][$key - 1])) { ?>
    <div class="course-nav__item course-nav__item-prev">
        <?php
        $iconClass = '';
        switch ($arResult['ITEMS'][$key - 1]['TYPE']) {
            case 'CD':
                $iconClass = ' course-detail';
            break;
            case 'CH':
                $iconClass = ' chapter';
                break;
            case 'LE':
                $iconClass = ' lesson';
                break;
            case 'TE':
                $iconClass = ' test-list';
                if ($arResult['ITEMS'][$key - 1]['COMPLETED'] === 'Y') {
                    $iconClass = ' test-list complete';
                }
                if ($arResult['ITEMS'][$key - 1]['COMPLETED'] === 'N' && $arResult['ITEMS'][$key - 1]['INCOMPLETED'] === 'Y') {
                    $iconClass = ' test-list incomplete';
                }
                break;
            case 'TL':
                $iconClass = ' test-list';
                $ignore = 'data-slider-ignore-autobinding="true"';
                break;
            case 'RE':
                $iconClass = ' rating-page';
                $ignore = 'data-slider-ignore-autobinding="true"';
                break;
            case 'RA':
                $iconClass = ' rating-page';
                break;
            default:
                break;
        }
        ?>
        <?=Loc::getMessage("BACK") ?>
        <a href="<?= $arResult["ITEMS"][$key - 1]["URL"] ?>" class="prev" title="<?= $arResult['ITEMS'][$key - 1]['NAME'] ?>">
            <div class="arrow-back"></div>
            <div class="icon <?= $iconClass ?>"></div>
            <div class="name">
                <?= $arResult['ITEMS'][$key - 1]['NAME'] ?>
            </div>
        </a>
    </div>
    <?php
} ?>

<?php
$found = true;
break;
endif;
endforeach;
?>

</div>
</div>
