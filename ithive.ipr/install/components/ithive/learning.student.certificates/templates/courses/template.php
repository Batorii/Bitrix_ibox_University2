<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Localization\Loc;
use Bitrix\Main\UI\Extension;
use Bitrix\Main;
use Bitrix\Main\Grid\Options;
use Bitrix\Main\Config\Option;
use Bitrix\Main\Type\DateTime;

\Bitrix\Main\UI\Extension::load("ui.counter");
\Bitrix\Main\UI\Extension::load("ui.buttons");


if (defined('SITE_TEMPLATE_ID')) {
    $isBitrix24Template = SITE_TEMPLATE_ID === 'bitrix24';
}

// title
$bodyClass = $APPLICATION->GetPageProperty('BodyClass');
$APPLICATION->SetPageProperty('BodyClass', ($bodyClass ? $bodyClass . ' ' : '') . 'pagetitle-toolbar-field-view');
CJSCore::Init(["popup"]);
?>

<?php
if ($isBitrix24Template) {
    $this->SetViewTarget('inside_pagetitle');
}

$APPLICATION->IncludeComponent(
    'bitrix:main.ui.filter',
    '',
    array(
        'FILTER_ID' => "ithive_learning",
        'GRID_ID' => "ithive_learning",
        'FILTER' => $arResult['FILTER_DATA'],
        'FILTER_PRESETS' => $arResult['FILTER_PRESETS'],
        'ENABLE_LABEL' => true,
        'ENABLE_LIVE_SEARCH' => true,
        'RESET_TO_DEFAULT_MODE' => true,
        "AJAX_MODE" => "N",
    ),
    $this->__component,
    array('HIDE_ICONS' => true)
);


CJSCore::RegisterExt('popup_menu', ['js' => ['/bitrix/js/main/popup_menu.js']]);

\Bitrix\Main\UI\Extension::load("ui.buttons");
\Bitrix\Main\UI\Extension::load("ui.buttons.icons");

if (CLearnAccessMacroses::CanUserAddLessonWithoutParentLesson()) {

    $arButtons['ADD_COURSE'] = [
        'TEXT' => Loc::getMessage("ADD_COURSE"),
        'ONCLICK' => "BX.SidePanel.Instance.open('/university/learning/add/course/0/')",
    ];

    $arButtons['COURSE_MANAGEMENT'] = [
        'TEXT' => Loc::getMessage("COURSE_MANAGEMENT"),
        'HREF' => "/bitrix/admin/learn_unilesson_admin.php",
    ];
}

$arButtons['SORT_COURSE'] = [
    'TEXT' => Loc::getMessage("SORT_COURSE"),
    'HREF' => "javascript:",
];

if (CLearnAccessMacroses::CanUserAddLessonWithoutParentLesson()) {
    $arButtons['COURSE_IMPORT'] = [
        'TEXT' => Loc::getMessage("COURSE_IMPORT"),
        'ONCLICK' => "BX.SidePanel.Instance.open('{$arParams["SEF_FOLDER"]}{$arParams["SEF_URL_TEMPLATES"]["import"]}', {width: 700, cacheable: false, allowChangeHistory: false, allowChangeTitle: false})",
    ];
}

$buttonId = "ithive_learning_toolbar_settings";
?>
<div id="ithive_learning_toolbar" class="pagetitle-container pagetitle-align-right-container">
    <button id="<?= htmlspecialcharsbx($buttonId) ?>"
            class="ui-btn ui-btn-light-border ui-btn-themes ui-btn-icon-setting"></button>
</div><?


$this->EndViewTarget();

$this->setFrameMode(true);
global $curPageCnt, $APPLICATION;
?>
<? if (isset($_REQUEST['FILTER']) && $_REQUEST['FILTER'] === 'APPLY'): ?>
    <? $APPLICATION->RestartBuffer(); ?>
<? endif; ?>
<div class="grid-tile-wrap" id="ithive_learning">
    <div class="grid-tile-inner ithive_grid" id="grid-tile-inner">
        <? if (!empty($arResult["COURSES"])) { ?>
            <? foreach ($arResult["COURSES"] as $arCourse) { ?>
                <div class="ithive_ipr_card <?if ($arCourse['OVERDUE'] === 'Y') {?>deadline<?}?>">
                    <div class="ithive_ipr_card_inner">
                        <a href="<?=$arCourse["COURSE_DETAIL_URL"]?>">
                            <div class="ithive_ipr_image_container">
                                <? if (!empty($arCourse['PREVIEW_PICTURE'])) { ?>
                                    <img class="ithive_ipr_img" src="<?= CFile::GetPath($arCourse['PREVIEW_PICTURE']); ?>">
                                <? } else { ?>
                                    <img class="nophoto"
                                         src="<?=$this->GetFolder()?>/images/course-nophoto.png">
                                <? } ?>
                            </div>
                        </a>
                        <? if ($arCourse['NEW']) { ?>
                            <div class="ithive_ipr_badge badge-new"><?= GetMessage("MY_EDUCATION_ACTION_NEW"); ?></div><? } ?>
                        <div class="ithive_ipr_info">
                            <div class="ithive_ipr_info_top_wrapper">
                                <? $APPLICATION->IncludeComponent(
                                    "ithive:ipr.courses.rating",
                                    "course_list",
                                    array(
                                        'COURSE_ID' => $arCourse['COURSE_ID']
                                    )
                                ); ?>
                                <?if ($arCourse['COURSE_TIME']) {
                                    ?>
                                    <div class="ithive_ipr_info_time" title="<?= GetMessage('LEARNING_TIME_TITLE') ?>">
                                        <span class="ithive_ipr_info_time_img"></span>
                                        <span class="ithive_ipr_info_time_val"><?=$arCourse['COURSE_TIME']?></span>
                                    </div>
                                <?}?>
                            </div>
                            <h3 title="<?= $arCourse["NAME"] ?>" class="ithive_ipr_title"><?= $arCourse["NAME"] ?></h3>
                            <div class="ithive_ipr_description"><?= TruncateText(htmlspecialchars_decode(strip_tags($arCourse['PREVIEW_TEXT'])), 160) ?></div>

                            <div class="categories">
                                <div class="ithive_ipr_description categories-list">
                                    <? if (!empty($arCourse["UF_CATEGORY"])) {
                                        $countCategory = 0;
                                        $countChars = 0;
                                        $countHiddenCategories = 0;
                                        $arHiddenCategories = [];
                                        foreach ($arCourse["UF_CATEGORY"] as $categoryId) {
                                            $countCharsCategory = strlen($arResult["CATEGORIES"][$categoryId]);
                                            if ($countCategory == 0) {
                                                echo "<span>" . $arResult["CATEGORIES"][$categoryId] . "</span>"; ?> &ensp;<?
                                            } elseif (($countChars + $countCharsCategory) > 45) {
                                                $arHiddenCategories[] = $arResult["CATEGORIES"][$categoryId];
                                                $countHiddenCategories++;
                                            } elseif (($countChars + $countCharsCategory) <= 45) {
                                                echo "<span>" . $arResult["CATEGORIES"][$categoryId] . "</span>" . "&ensp;";
                                            }
                                            $countCategory++;
                                            $countChars += $countCharsCategory;
                                        }
                                    } ?>
                                </div>
                                <? if (!empty($arHiddenCategories)) { ?>
                                    <div class="ui-counter ui-counter-light"
                                         onclick="showCategoriesList(this, <?= CUtil::PhpToJSObject($arHiddenCategories) ?>);"
                                         style="height: 21px;width: 31px; cursor: pointer; border-radius: 50px; margin-left: auto;">
                                        <div class="ui-counter-inner" style="font-size: 13px">
                                            +<?= $countHiddenCategories; ?></div>
                                    </div>
                                <? } ?>
                            </div>


                            <div class="ithive_ipr_footer">
                                <div class="ithive_ipr_footer_info_wrapper">
                                    <div class="ithive_ipr_footer_info_item ithive_ipr_footer_info_item_chapter"><span class="ithive_ipr_footer_info_item_img"></span><span class="ithive_ipr_footer_info_item_caption"><?= GetMessage('LEARNING_CHAPTERS') ?></span><span class="ithive_ipr_footer_info_item_count"><?= $arCourse['CHAPTER_COUNT'] ?></span></div>
                                    <div class="ithive_ipr_footer_info_item ithive_ipr_footer_info_item_lesson"><span class="ithive_ipr_footer_info_item_img"></span><span class="ithive_ipr_footer_info_item_caption"><?= GetMessage('LEARNING_LESSONS') ?></span><span class="ithive_ipr_footer_info_item_count"><?= $arCourse['LESSON_COUNT'] ?></span></div>
                                    <div class="ithive_ipr_footer_info_item ithive_ipr_footer_info_item_test"><span class="ithive_ipr_footer_info_item_img"></span><span class="ithive_ipr_footer_info_item_caption"><?= GetMessage('LEARNING_TESTS') ?></span><span class="ithive_ipr_footer_info_item_count"><?= $arCourse['TEST_COUNT'] ?></span></div>
                                </div>
                                <div class="ithive_ipr_footer_buttons">
                                    <a href="<?= $arCourse["COURSE_DETAIL_URL"] ?>"
                                       class="ithive_ipr_button ui-btn-main ui-btn-primary"><?= (!$arCourse['DEADLINE'] && $arCourse['OVERDUE'] !== 'Y' ? GetMessage("MY_EDUCATION_ACTION_BUTTON_course_open") : GetMessage("MY_EDUCATION_ACTION_BUTTON_course")) ?></a>

                                    <? if (!$arCourse['DEADLINE'] && $arCourse['OVERDUE'] !== 'Y') { ?>
                                        <span onclick="BX.SidePanel.Instance.open(`<?=$this->GetFolder()?>/addcoursetocard.php?type=course&id=<?= $arCourse['COURSE_ID']; ?>`, { width: 800 });"
                                              class="ithive_ipr_add2ipr ui-btn ui-btn-light-border"
                                              id="course-<?= $arCourse['COURSE_ID']; ?>"><?= GetMessage("MY_EDUCATION_ACTION_ADD_TO_IPR"); ?></span>
                                    <? } else {?>
                                        <div class="ithive_ipr_footer_date">
                                            <span class="ithive_ipr_footer_date_img"></span>
                                            <span class="ithive_ipr_footer_date_val"><?= ($arCourse['DEADLINE'] ? DateTime::createFromTimestamp($arCourse['DEADLINE'])->format('d.m.Y') : GetMessage('LEARNING_MYCOURSES_NO_DATE')) ?></span>
                                        </div>
                                    <? } ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <? } ?>
        <? } ?>
    </div>
    <?$APPLICATION->IncludeComponent(
        "bitrix:main.pagenavigation",
        "courses_grid",
        array(
            "NAV_OBJECT" => $arResult["NAV"],
            "SEF_MODE" => "N",
            "SHOW_ALWAYS" => "Y"
        ),
        false
    );?>
</div>
<? if (isset($_REQUEST['FILTER']) && $_REQUEST['FILTER'] === 'APPLY'): ?>
    <? die(); ?>
<? endif; ?>
<script type="text/javascript">
    BX.message({
        KU_ACTIONS_AJAX: '<?=$templateFolder . "/ajax.php"?>',
        KU_ACTIONS_FILTER: '<?=$arParams['FILTER']?>',
        KU_ACTIONS_FILTER2: '<?=$arParams['FILTER2']?>',
    });

    function showCategoriesList(node, categoriesList) {
        let content = '';
        categoriesList.forEach(function (item, i, categoriesList) {
            content = content + '<div class="category-hidden"><span>' + item + '</span</div>';
        });
        let popup = BX.PopupWindowManager.create("popup-category", node, {
            content: content,
            width: 290,
            zIndex: 100,
            closeByEsc: true,
            darkMode: false,
            autoHide: true,
            draggable: false,
            resizable: false,
            min_height: 50,
            min_width: 150,
            lightShadow: true,
            angle: true,
            borderRadius: 5,
            events: {
                onPopupClose: function () {
                    popup.destroy();
                }
            }
        });

        popup.show();
    }

    function setActionsRecomendsFilter(filter, filter2) {
        var post = {
            action: 'ku_actions_filter',
            recom: true,
            kufilter: filter,
        };
        BX.ajax.post(
            BX.message('KU_ACTIONS_AJAX'),
            post,
            function (data) {
                document.querySelector(".ipr-cabinet-recom").innerHTML = data;
            }
        );
    }

    function add2Ipr(type, id) {
        var post = {
            action: 'ku_actions_add2ipr',
            type: type,
            id: id
        };
        BX.ajax.post(
            BX.message('KU_ACTIONS_AJAX'),
            post,
            function (data) {
                let node = BX(type + "-" + id);
                node.textContent = '<?=Loc::getMessage('MY_EDUCATION_ACTION_ADD_TO_IPR_ADDED');?>';
                node.classList.add("action_added");
                node.setAttribute("onclick", "");
                BX.SidePanel.Instance.open('/company/personal/user/<?=$arResult['USER_ID'];?>/ipr/edit/' + data + '/', {width: 1600});
            }
        );
    }

    function add2IprClick(type, id) {
        if (BX.PopupWindowManager.isPopupExists('ipr_add')) {
            iprAdd.destroy();
        }

        var iprAdd = new BX.PopupWindow("add_ipr-confirm", null, {
            content: '<div id="mainshadow"></div>' + '<?=($arParams['IPR_ID'] > 0 ? Loc::getMessage('MY_EDUCATION_ACTION_ADD_TO_IPR_IS_IPR') : Loc::getMessage('MY_EDUCATION_ACTION_ADD_TO_IPR_NO_IPR'));?>',
            closeIcon: {right: "20px", top: "10px"},
            zIndex: 0,
            titleBar: {
                content: BX.create("span", {
                    html: '<?=Loc::getMessage('MY_EDUCATION_ACTION_ADD_TO_IPR_TITLE');?>',
                    'props': {'className': 'access-title-bar'}
                })
            },
            offsetLeft: 0,
            offsetTop: 0,
            draggable: {restrict: false},
            overlay: {backgroundColor: 'black', opacity: '80'},  /* пїЅпїЅпїЅпїЅпїЅпїЅпїЅпїЅпїЅпїЅ пїЅпїЅпїЅпїЅ */
            buttons: [
                new BX.PopupWindowButton({
                    text: "<?=Loc::getMessage('MY_EDUCATION_ACTION_ADD_TO_IPR_ADD_BUTTON');?>",
                    className: "popup-window-button-accept",
                    events: {
                        click: function () {
                            add2Ipr(type, id);
                            this.popupWindow.close();
                        }
                    }
                }),
                new BX.PopupWindowButton({
                    text: "<?=Loc::getMessage('MY_EDUCATION_ACTION_ADD_TO_IPR_ADD_CANCEL');?>",
                    className: "webform-button-link-cancel",
                    events: {
                        click: function () {
                            this.popupWindow.close(); // пїЅпїЅпїЅпїЅпїЅпїЅпїЅпїЅ пїЅпїЅпїЅпїЅ
                        }
                    }
                })
            ]
        });

        iprAdd.show();
    }

    BX.addCustomEvent("BX.Main.Filter:apply", BX.delegate(function (command, params) {
        let workarea = BX(command); /*filter GRID_ID*/
        BX.ajax({
            url: window.location.href,
            method: 'POST',
            dataType: 'html',
            processData: true,
            data: {
                'FILTER': 'APPLY'
            },
            onsuccess: function (data) {
                let nodeData = document.createElement('div');
                nodeData.innerHTML = data;
                workarea.innerHTML = nodeData.querySelector("#" + command).innerHTML;
            }
        });
    }));

    BX.ready(function() {
        BX.bind(document, 'click', function(e) {
            if(e.target.closest('.main-ui-pagination') !== null && e.target.hasAttribute('href')) {
                e.preventDefault();
                e.stopPropagation();
                const link = e.target.href;
                const pageNum = link.split('onlinecourses=page-')[1]?.split('-')[0] ? link.split('onlinecourses=page-')[1]?.split('-')[0] : link.split('onlinecourses/page-')[1]?.split('/')[0] ? link.split('onlinecourses/page-')[1]?.split('/')[0] : 1;
                const pageSize = link.split('onlinecourses=page-')[1]?.split('-size-')[1] ? link.split('onlinecourses=page-')[1]?.split('-size-')[1] : link.split('onlinecourses/page-')[1]?.split('/size-')[1].split('/')[0] ? link.split('onlinecourses/page-')[1]?.split('/size-')[1].split('/')[0] : 0;
                BX.ajax({
                    url: window.location.href,
                    method: 'POST',
                    dataType: 'html',
                    processData: false,
                    data: {
                        'PAGE_NUM': pageNum ? pageNum : 1,
                        'PAGE_SIZE': pageSize ? pageSize : 0
                    },
                    onsuccess: function (data) {
                        const command = 'ithive_learning';
                        const workarea = BX(command);
                        let nodeData = document.createElement('div');
                        nodeData.innerHTML = data;
                        workarea.innerHTML = nodeData.querySelector("#" + command).innerHTML;
                    }
                });
            }
        });

        BX.bind(document, 'change', function(e) {
            if(e.target.classList.contains('trb-page-size-select')) {
                const pageSize = e.target.value;
                BX.ajax({
                    url: window.location.href,
                    method: 'POST',
                    dataType: 'html',
                    processData: false,
                    data: {
                        'PAGE_NUM': 1,
                        'PAGE_SIZE': pageSize
                    },
                    onsuccess: function (data) {
                        const command = 'ithive_learning';
                        const workarea = BX(command);
                        let nodeData = document.createElement('div');
                        nodeData.innerHTML = data;
                        workarea.innerHTML = nodeData.querySelector("#" + command).innerHTML;
                    }
                });
            }
        });

        var menuItemsOptions = [];

        let curPage = window.location.href;
        if (curPage.includes('?'))
        {
            curPage = curPage.split('?')[0];
        }
        <?php
        $offsetXSubMenuAssessment = -304;
        $offsetXSubMenuRatting = -304;
        switch ($arResult['SORT_BY'])
        {
            case 'ASSESSMENT_ASC':
                $offsetXSubMenuAssessment = -360;
                $offsetXSubMenuRatting = -332;
                break;
            case 'ASSESSMENT_DESC':
                $offsetXSubMenuAssessment = -343;
                $offsetXSubMenuRatting = -332;
                break;
            case 'RATTING_ASC':
                $offsetXSubMenuRatting = -332;
                break;
            case 'RATTING_DESC':
                $offsetXSubMenuRatting = -315;
                break;
        }
        ?>
        <?php foreach ($arButtons as $itemCode => $itemData):?>
        <?php if($itemCode !== 'SORT_COURSE'):?>
        menuItemsOptions.push({
            text: "<?= isset($itemData['TEXT']) ? $itemData['TEXT'] : ''?>",
            href: "<?= isset($itemData['HREF']) ? $itemData['HREF'] : ''?>",
            onclick: "<?= isset($itemData['ONCLICK']) ? $itemData['ONCLICK'] : ''?>",
        });
        <?php else:?>
        menuItemsOptions.push({
            text: "<?= isset($itemData['TEXT']) ? $itemData['TEXT'] : ''?>",
            href: "<?= isset($itemData['HREF']) ? $itemData['HREF'] : ''?>",
            onclick: "<?= isset($itemData['ONCLICK']) ? $itemData['ONCLICK'] : ''?>",
            subMenuOffsetX: -0.5,
            items: [
                {
                    text: "<?=Loc::getMessage('SORT_DEFAULT')?>",
                    href: `javascript:window.location.href = '${curPage + "?SORT_BY=DEFAULT"}'`,
                    className: "<?=$arResult['SORT_BY'] === 'DEFAULT' ? 'menu-popup-item menu-popup-item-accept' : ''?>",
                },
                {
                    text: "<?=Loc::getMessage('SORT_BY_ASSESSMENT')?>",
                    href: 'javascript:',
                    className: "<?=$arResult['SORT_BY'] === 'ASSESSMENT_DESC' || $arResult['SORT_BY'] === 'ASSESSMENT_ASC' ? 'menu-popup-item menu-popup-item-accept' : ''?>",
                    subMenuOffsetX: <?=$offsetXSubMenuAssessment?>,
                    items: [
                        {
                            text: "<?=Loc::getMessage('SORT_DESC')?>",
                            href: `javascript:window.location.href = '${curPage + "?SORT_BY=ASSESSMENT_DESC"}'`,
                            className: "<?=$arResult['SORT_BY'] === 'ASSESSMENT_DESC' ? 'menu-popup-item menu-popup-item-accept' : ''?>"
                        },
                        {
                            text: "<?=Loc::getMessage('SORT_ASC')?>",
                            href: `javascript:window.location.href = '${curPage + "?SORT_BY=ASSESSMENT_ASC"}'`,
                            className: "<?=$arResult['SORT_BY'] === 'ASSESSMENT_ASC' ? 'menu-popup-item menu-popup-item-accept' : ''?>"
                        },
                    ]
                },
                {
                    text: "<?=Loc::getMessage('SORT_BY_RATTING')?>",
                    href: 'javascript:',
                    className: "<?=$arResult['SORT_BY'] === 'RATTING_DESC' || $arResult['SORT_BY'] === 'RATTING_ASC' ? 'menu-popup-item menu-popup-item-accept' : ''?>",
                    subMenuOffsetX: <?=$offsetXSubMenuRatting?>,
                    items: [
                        {
                            text: "<?=Loc::getMessage('SORT_DESC')?>",
                            href: `javascript:window.location.href = '${curPage + "?SORT_BY=RATTING_DESC"}'`,
                            className: "<?=$arResult['SORT_BY'] === 'RATTING_DESC' ? 'menu-popup-item menu-popup-item-accept' : ''?>"
                        },
                        {
                            text: "<?=Loc::getMessage('SORT_ASC')?>",
                            href: `javascript:window.location.href = '${curPage + "?SORT_BY=RATTING_ASC"}'`,
                            className: "<?=$arResult['SORT_BY'] === 'RATTING_ASC' ? 'menu-popup-item menu-popup-item-accept' : ''?>"
                        },
                    ]
                },
            ],
        });
        <?php endif;?>
        <?php endforeach;?>
        var buttonRect = BX("<?=htmlspecialcharsbx($buttonId)?>").getBoundingClientRect();
        var menu = BX.PopupMenu.create(
            "courseListMenu",
            BX("<?=htmlspecialcharsbx($buttonId)?>"),
            menuItemsOptions,
            {
                closeByEsc: true,
                offsetLeft: -120,
                angle: null
            }
        );

        BX.bind(BX("<?=htmlspecialcharsbx($buttonId)?>"), "click", BX.delegate(function () {
            if (BX.data(BX("<?=htmlspecialcharsbx($buttonId)?>"), "disabled") !== true) {
                menu.popupWindow.show();
            }
        }, this));
    });
</script>