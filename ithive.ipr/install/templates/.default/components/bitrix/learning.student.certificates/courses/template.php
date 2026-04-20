<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\UI\Extension;
use Bitrix\Main;
use Bitrix\Main\Grid\Options;

\Bitrix\Main\UI\Extension::load("ui.counter");
\Bitrix\Main\UI\Extension::load("ui.buttons");


if (defined('SITE_TEMPLATE_ID'))
{
    $isBitrix24Template = SITE_TEMPLATE_ID === 'bitrix24';
}

// title
$bodyClass = $APPLICATION->GetPageProperty('BodyClass');
$APPLICATION->SetPageProperty('BodyClass', ($bodyClass ? $bodyClass.' ' : '') . 'pagetitle-toolbar-field-view');
CJSCore::Init(array("popup"));
?>

<?php
if ($isBitrix24Template)
{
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

if (CLearnAccessMacroses::CanUserAddLessonWithoutParentLesson()) {
    CJSCore::RegisterExt('popup_menu', array('js' => array('/bitrix/js/main/popup_menu.js')));

    \Bitrix\Main\UI\Extension::load("ui.buttons");
    \Bitrix\Main\UI\Extension::load("ui.buttons.icons");

    $arButtons[] = array(
        'TEXT' => Loc::getMessage("ADD_COURSE"),
        'ONCLICK' => "javascript:(new BX.CAdminDialog({'content_url':'/bitrix/admin/learn_course_edit.php?lang=ru&bxpublic=Y&COURSE_SORT=Y&return_url=/university/learning/?COURSE_REDIRECT=Y','width':'700','height':'400'})).Show()",
    );
    $arButtons[] = array(
        'TEXT' => Loc::getMessage("COURSE_MANAGEMENT"),
        'HREF' => "/bitrix/admin/learn_unilesson_admin.php",
    );

    $buttonId = "ithive_learning_toolbar_settings";
    ?><div id="ithive_learning_toolbar" class="pagetitle-container pagetitle-align-right-container">
    <button id="<?=htmlspecialcharsbx($buttonId)?>" class="ui-btn ui-btn-light-border ui-btn-themes ui-btn-icon-setting"></button>
    </div><?

}
$this->EndViewTarget();

$this->setFrameMode(true);
global $curPageCnt;
?>
<div class="grid-tile-wrap" id="ithive_learning">
    <div class="grid-tile-inner ithive_grid" id="grid-tile-inner">
        <?if (!empty($arResult["COURSES"])){?>
            <?foreach($arResult["COURSES"] as $arCourse){?>
                <div class="ithive_ipr_card">
                    <div class="ithive_ipr_card_inner">
                        <div class="ithive_ipr_image_container">
                            <? if ( !empty($arCourse['PREVIEW_PICTURE'])) { ?>
                                <img class="ithive_ipr_img" src="<?=CFile::GetPath($arCourse['PREVIEW_PICTURE']);?>">
                            <? } else { ?>
                                <img class="nophoto" src="/bitrix/templates/.default/components/bitrix/learning.student.certificates/courses/images/course.png">
                            <? } ?>
                        </div>
                        <div class="ithive_ipr_badge badge-course"><?=GetMessage("MY_EDUCATION_ACTION_course");?></div>
                        <? if ($arCourse['NEW']) { ?><div class="ithive_ipr_badge badge-new"><?=GetMessage("MY_EDUCATION_ACTION_NEW");?></div><? } ?>
                        <div class="ithive_ipr_info">
                            <? $APPLICATION->IncludeComponent(
                                "ithive:ipr.courses.rating",
                                "",
                                array(
                                    'COURSE_ID'=>$arCourse['ID'],
                                )
                            ); ?>
                            <h3 class="ithive_ipr_title"><?=$arCourse["NAME"]?></h3>
                            <div class="ithive_ipr_description"><?=$arCourse['PREVIEW_TEXT']?></div>
                            <? if (!empty($arCourse["UF_CATEGORY"])) { ?>
                                <div class="categories">
                                    <div class="ithive_ipr_description categories-list">
                                        <?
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
                                        }?>
                                    </div>
                                    <?if (!empty($arHiddenCategories)) {?>
                                        <div class="ui-counter ui-counter-light" onclick="showCategoriesList(this, <?=CUtil::PhpToJSObject($arHiddenCategories)?>);"
                                             style="height: 21px;width: 31px; cursor: pointer; border-radius: 50px; margin-left: auto;">
                                            <div class="ui-counter-inner" style="font-size: 13px">+<?=$countHiddenCategories;?></div>
                                        </div>
                                    <?}?>
                                </div>
                            <? } ?>


                            <div class="ithive_ipr_footer">
                                <a href="<?=$arCourse["COURSE_DETAIL_URL"]?>" class="ithive_ipr_button"><?=GetMessage("MY_EDUCATION_ACTION_BUTTON_course");?></a>

                                <? if (!in_array($arCourse['ID'], $arResult['IPR_ACTIONS_IDS'])) { ?>
                                    <span onclick="add2IprClick('course','<?=$arCourse['ID'];?>');" class="ithive_ipr_add2ipr" id="course-<?=$arCourse['ID'];?>"><?=GetMessage("MY_EDUCATION_ACTION_ADD_TO_IPR");?></span>
                                <? }?>

                            </div></div></div></div>
            <?}?>
        <?}?>
    </div>
</div>
<script type="text/javascript">
    BX.message({
        KU_ACTIONS_AJAX: '<?=$templateFolder."/ajax.php"?>',
        KU_ACTIONS_FILTER: '<?=$arParams['FILTER']?>',
        KU_ACTIONS_FILTER2: '<?=$arParams['FILTER2']?>',
    });
    function showCategoriesList(node, categoriesList){
        let content = '';
        categoriesList.forEach(function(item, i, categoriesList) {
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
                onPopupClose: function() {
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
    function add2Ipr(type,id) {
        var post = {
            action: 'ku_actions_add2ipr',
            type: type,
            id: id
        };
        BX.ajax.post(
            BX.message('KU_ACTIONS_AJAX'),
            post,
            function (data) {
                let node = BX(type+"-"+id);
                node.textContent = '<?=Loc::getMessage('MY_EDUCATION_ACTION_ADD_TO_IPR_ADDED');?>';
                node.classList.add("action_added");
                node.setAttribute("onclick","");
                BX.SidePanel.Instance.open('/company/personal/user/<?=$arResult['USER_ID'];?>/ipr/edit/'+data+'/', { width: 1600 });
            }
        );
    }
    function add2IprClick(type,id) {
        if (BX.PopupWindowManager.isPopupExists('ipr_add') ) {
            iprAdd.destroy();
        }

        var iprAdd = new BX.PopupWindow("add_ipr-confirm", null, {
            content: '<div id="mainshadow"></div>'+'<?=( $arParams['IPR_ID'] > 0 ? Loc::getMessage('MY_EDUCATION_ACTION_ADD_TO_IPR_IS_IPR') : Loc::getMessage('MY_EDUCATION_ACTION_ADD_TO_IPR_NO_IPR') );?>',
            closeIcon: {right: "20px", top: "10px"},
            zIndex: 0,
            titleBar: {content: BX.create("span", {html: '<?=Loc::getMessage('MY_EDUCATION_ACTION_ADD_TO_IPR_TITLE');?>', 'props': {'className': 'access-title-bar'}})},
            offsetLeft: 0,
            offsetTop: 0,
            draggable: {restrict: false},
            overlay: {backgroundColor: 'black', opacity: '80' },  /* затемнение фона */
            buttons: [
                new BX.PopupWindowButton({
                    text: "<?=Loc::getMessage('MY_EDUCATION_ACTION_ADD_TO_IPR_ADD_BUTTON');?>",
                    className: "popup-window-button-accept",
                    events: {click: function(){
                            add2Ipr(type,id);
                            this.popupWindow.close();
                        }}
                }),
                new BX.PopupWindowButton({
                    text: "<?=Loc::getMessage('MY_EDUCATION_ACTION_ADD_TO_IPR_ADD_CANCEL');?>",
                    className: "webform-button-link-cancel",
                    events: {click: function(){
                            this.popupWindow.close(); // закрытие окна
                        }}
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
            processData: false,
            onsuccess: function (data) {
                let nodeData = document.createElement('div');
                nodeData.innerHTML = data;
                workarea.innerHTML = nodeData.querySelector("#" + command).innerHTML;
            }
        });
    }));

    <? if (CLearnAccessMacroses::CanUserAddLessonWithoutParentLesson()) { ?>
    BX.ready(function() {

        var menuItemsOptions = [];

        <?foreach ($arButtons as $menuItem):?>
        menuItemsOptions.push({
            text: "<?= isset($menuItem['TEXT']) ? $menuItem['TEXT'] : ''?>",
            href: "<?= isset($menuItem['HREF']) ? $menuItem['HREF'] : ''?>",
            onclick: "<?= isset($menuItem['ONCLICK']) ? $menuItem['ONCLICK'] : ''?>"
        });
        <?endforeach;?>
        var buttonRect = BX("<?=htmlspecialcharsbx($buttonId)?>").getBoundingClientRect();
        var menu = BX.PopupMenu.create(
            "popupMenuOptions",
            BX("<?=htmlspecialcharsbx($buttonId)?>"),
            menuItemsOptions,
            {
                closeByEsc: true,
                offsetLeft: -120,
                angle: false
            }
        );

        BX.bind(BX("<?=htmlspecialcharsbx($buttonId)?>"), "click", BX.delegate(function()
        {
            if (BX.data(BX("<?=htmlspecialcharsbx($buttonId)?>"), "disabled") !== true)
            {
                menu.popupWindow.show();
            }
        }, this));
    });
    <? } ?>
</script>