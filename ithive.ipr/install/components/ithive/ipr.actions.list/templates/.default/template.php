<?
use Bitrix\Main\Localization\Loc;
if ($arParams['RECOMEND'] && empty($arResult["ACTIONS"])) return;
CJSCore::Init(array("popup"));
\Bitrix\Main\UI\Extension::load("ui.buttons");

/**
 * счетчик действий
 */
$countAction = 0;

?>
<div class="ipr-cabinet-block-title">
    <?=Loc::getMessage('IPR_CABINET_ACTIONS_LIST_TITLE'.( $arParams['RECOMEND'] ? "_RECOMEND" : "_REQ" ))?>
    <div class="ipr-actions-counters">
        <? if ($arResult['COUNTERS']['ALL'] > 0 && $arResult['SHOW_ALL_BUTTON']) { ?>
            <div class="ipr-action-counter" title="<?=Loc::getMessage('IPR_CABINET_ACTIONS_FILTER_ALL')?>" onclick="setActionsFilter('<?=$arParams['FILTER']?>','ALL');">
                <span class="counter-val"><?=$arResult['COUNTERS']['ALL'];?></span><span class="counter-name"><?=Loc::getMessage('IPR_CABINET_ACTIONS_FILTER_ALL')?></span>
            </div>
        <?}?>
        <? if ($arResult['COUNTERS']['deadline'] > 0 && !$arResult['SHOW_DEADLINE']) { ?>
            <div class="ipr-action-counter" title="<?=Loc::getMessage('IPR_CABINET_ACTIONS_COUNTER_DEADLINE')?>" onclick="setActionsFilter('<?=$arParams['FILTER']?>','deadline');">
                <span class="counter-val deadline"><?=$arResult['COUNTERS']['deadline'];?></span><span class="counter-name"><?=Loc::getMessage('IPR_CABINET_ACTIONS_COUNTER_DEADLINE')?></span>
            </div>
        <? } ?>
        <? if ($arResult['COUNTERS']['tooday'] > 0 && !$arResult['SHOW_TOODAY']) { ?>
            <div class="ipr-action-counter" title="<?=Loc::getMessage('IPR_CABINET_ACTIONS_COUNTER_TOODAY')?>" onclick="setActionsFilter('<?=$arParams['FILTER']?>','tooday');">
                <span class="counter-val today"><?=$arResult['COUNTERS']['tooday'];?></span><span class="counter-name"><?=Loc::getMessage('IPR_CABINET_ACTIONS_COUNTER_TOODAY')?></span>
            </div>
        <? } ?>
        <? if ($arResult['COUNTERS']['7days'] > 0 && !$arResult['SHOW_7DAYS']) { ?>
            <div class="ipr-action-counter" title="<?=Loc::getMessage('IPR_CABINET_ACTIONS_COUNTER_7_DAYS')?>" onclick="setActionsFilter('<?=$arParams['FILTER']?>','7days');">
                <span class="counter-val  next-week"><?=$arResult['COUNTERS']['7days'];?></span><span class="counter-name"><?=Loc::getMessage('IPR_CABINET_ACTIONS_COUNTER_7_DAYS')?></span>
            </div>
        <? } ?>
    </div>
</div>
<div class="ipr-actions-filter" id="ipr-actions-filter1">
    <?
    if (!isset($arResult['FILTER_ITEMS'])) $arResult['FILTER_ITEMS'] = array();
    $APPLICATION->IncludeComponent(
        "bitrix:main.interface.buttons",
        "",
        array(
            "ID" => ($arParams['RECOMEND'] ? "ithive_ku_actions_recomend_filter" : "ithive_ku_actions_filter"),
            "ITEMS" => $arResult['FILTER_ITEMS'],
            "DISABLE_SETTINGS" => true
        )
    );
    ?>
</div>
<div class="ipr-actions-list">
    <?if (!empty($arResult["ACTIONS"])) {?>
        <?foreach($arResult["ACTIONS"] as $arAction):?>
            <div class="ithive_ipr_card" <?if($countAction >= 10) echo "style='display:none;'";?>>
                <div class="ithive_ipr_card_inner<?=(isset($arAction["PROPERTIES"]['DATE_TO']['VALUE']) && strtotime($arAction["PROPERTIES"]['DATE_TO']['VALUE']) < time() && empty($arAction["PROPERTIES"]['DATE_CLOSED']['VALUE']) ? " card-deadline" : "");?>">
                    <div class="ithive_ipr_image_container">
                        <? if ( !empty($arAction["INFO"]['DETAIL_PHOTO']['SRC'])) { ?>
                            <img class="ithive_ipr_img" src="<?=$arAction["INFO"]['DETAIL_PHOTO']['SRC'];?>">
                        <? } else { ?>
                            <img class="nophoto" src="<?=$this->GetFolder().'/images/'.$arAction["PROPERTIES"]['TYPE']['VALUE_XML_ID'].'.png';?>">
                        <? } ?>
                    </div>
                    <div class="ithive_ipr_badge badge-<?=$arAction["PROPERTIES"]['TYPE']['VALUE_XML_ID'];?>"><?=GetMessage("MY_EDUCATION_ACTION_".$arAction["PROPERTIES"]['TYPE']['VALUE_XML_ID']);?></div>
                    <? if ($arAction['NEW']) { ?><div class="ithive_ipr_badge badge-new"><?=GetMessage("MY_EDUCATION_ACTION_NEW");?></div><? } ?>
                    <div class="ithive_ipr_info">
                        <h3 class="ithive_ipr_title"><?=( !empty($arAction["INFO"]['NAME']) ? $arAction["INFO"]['NAME'] : $arAction["INFO"]['TITLE'] );?></h3>
                        <? if (!empty($arActIpr["INFO"]['DESCRIPTION']) || !empty($arActIpr["INFO"]['PREVIEW_TEXT'])) { ?>
                            <div class="ithive_ipr_description"><?=(!empty($arAction["INFO"]['DESCRIPTION']) ? $arAction["INFO"]['DESCRIPTION'] : $arAction["INFO"]['PREVIEW_TEXT'])?></div>
                        <? } ?>

                    </div>
                    <div class="ithive_ipr_footer ui-btn-primary">
                        <? if (!empty($arAction["URL"]) || !empty($arAction["INFO"]["URL"])) { ?>
                            <a href="<?if (!empty($arAction["URL"])) {echo $arAction["URL"];} else {echo $arAction["INFO"]["URL"];}?>" class="ithive_ipr_button ui-btn-main"><?=GetMessage("MY_EDUCATION_ACTION_BUTTON_" . $arAction["PROPERTIES"]['TYPE']['VALUE_XML_ID']);?></a>
                        <? } ?>
                        <?if(isset($arAction["PROPERTIES"]['EVENT_ID']['VALUE']) && !empty($arAction["PROPERTIES"]['EVENT_ID']['VALUE']) && $arAction['PROPERTIES']['EVENT_ID']['CANCELED'] == "Y"){?>
                            <span class="ithive_ipr_deadline">
                                <span class="ithive_ipr_deadline_date" style="color: red;"><?= Loc::getMessage("IPR_CABINET_ACTIONS_LIST_EVENT_CANCELED"); ?></span>
                            </span>
                        <?} else{?>
                            <? if (!empty($arAction["PROPERTIES"]['DATE_TO']['VALUE']) && $arAction["PROPERTIES"]['DATE_TO']['VALUE'] != "01.01.2010") {
                                $deadline = explode(' ',$arAction["PROPERTIES"]['DATE_TO']['VALUE'])[0];
                                ?>
                                <span class="ithive_ipr_deadline"><?=GetMessage("MY_EDUCATION_ACTION_DEADLINE");?><br>
                                                <span class="ithive_ipr_deadline_date"><?=$deadline;?></span>
                                            </span>
                            <? } ?>
                        <?}?>
                        <? if ($arParams['RECOMEND']) { ?>
                            <span onclick="add2IprClick('<?=$arAction["PROPERTIES"]['TYPE']['VALUE_XML_ID'];?>','<?=$arAction["ID"];?>');" class="ithive_ipr_add2ipr" id="<?=$arAction["PROPERTIES"]['TYPE']['VALUE_XML_ID'].'-'.$arAction["ID"];?>"><?=GetMessage("MY_EDUCATION_ACTION_ADD_TO_IPR");?></span>
                        <? }?>

                    </div>
                </div>
            </div>
            <?$countAction++;?>
        <?endforeach?>
        <?if ($countAction > 10) {?>
            <button type="button" onclick="showMoreActions(this)" class="ui-btn ui-btn-light-border ui-btn-sm" id="show-more"><?=Loc::getMessage('IPR_CABINET_ACTIONS_LIST_SHOW_MORE');?></button>
        <?}?>
    <?} else {?>
        <div class="ithive-no-ipr-wrapper">
            <div class="ithive-exclamation">
                <i class="fa fa-exclamation"></i>
            </div>
            <div class="ithive-no-ipr">
                <?=Loc::getMessage('IPR_CABINET_NO_IPR_ACTIONS');?>
            </div>
        </div>
    <? } ?>
</div>
<script>
    BX.message({
        KU_ACTIONS_AJAX: '<?=$templateFolder."/ajax.php"?>',
        KU_ACTIONS_FILTER: '<?=$arParams['FILTER']?>',
        KU_ACTIONS_FILTER2: '<?=$arParams['FILTER2']?>',
    });

    function showMoreActions(buttonShowMore){
        let iprActionsList = BX.findParent(buttonShowMore);
        iprActionsList = iprActionsList.querySelectorAll('.ithive_ipr_card');

        let blockHide = false;
        let numberOfBlocksShown = 0;
        let counter = 0;

        for (let i = 0; i<iprActionsList.length; i++){

            if (!blockHide) counter++;

            if (!blockHide && getComputedStyle(iprActionsList[i]).display == 'none'){
                blockHide = true;
                numberOfBlocksShown++;
            }

            if (numberOfBlocksShown > 0 && numberOfBlocksShown <= 10){
                BX.show(iprActionsList[i])
                numberOfBlocksShown++;
            }
        }
        numberOfBlocksShown--;
        counter--;

        if (numberOfBlocksShown + counter == iprActionsList.length){
            BX.hide(buttonShowMore);
        }
    }

    //Скрытие надписи "Элементы не найдены" из Компонента bitrix:main.interface.buttons
    notElementMessage = BX.findChild(BX("ipr-actions-filter1"), {
            "class" : "errortext"
        },
        true
    );
    if (notElementMessage){
        BX.hide(notElementMessage);
    }

    <? if (!$arParams['RECOMEND']) { ?>
    function setActionsFilter(filter,filter2) {
        var post = {
            action: 'ku_actions_filter',
            kufilter: filter,
            kufilter2: filter2,
        };

        BX.ajax.post(
            BX.message('KU_ACTIONS_AJAX'),
            post,
            function (data) {
                BX.PopupMenu.destroy('main_buttons_popup_ithive_ku_actions_filter')

                let contentBlock = BX.findChild(document, {
                        "class" : "ipr-cabinet-actions"
                    },
                    true
                );
                let receivedData = BX.processHTML(data);
                BX(contentBlock).innerHTML = receivedData.HTML;
                BX.ajax.processScripts(receivedData.SCRIPT);
            }
        );
    }
    <? } ?>
    <? if ($arParams['RECOMEND']) { ?>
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
                $(".ipr-cabinet-recom").html(data);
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
                $("#"+type+"-"+id).text('<?=Loc::getMessage('MY_EDUCATION_ACTION_ADD_TO_IPR_ADDED');?>').addClass("action_added").attr("onclick","");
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
    <? } ?>
</script>
