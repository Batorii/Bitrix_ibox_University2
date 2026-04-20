<?php
define('STOP_STATISTICS', true);
define('NO_AGENT_STATISTIC','Y');
define('BX_SECURITY_SHOW_MESSAGE', true);

require_once($_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/prolog_before.php');
use \Bitrix\Main\Localization\Loc;
use Bitrix\Main\Page\Asset;
use Bitrix\Main\Config\Option;
\Bitrix\Main\UI\Extension::load("ui.buttons");
Loc::loadMessages(__FILE__);
CJSCore::Init(array('jquery2','sidepanel'));
Asset::getInstance()->addCss("/bitrix/components/ithive/ipr.list/templates/positions/ajax.css");

global $USER;

if (!CModule::IncludeModule('ithive.ipr')) return;

if (isset($_REQUEST['ajax']) && $_REQUEST['ajax'] == "y") {
    if ($_REQUEST['position']) {
        if (!CModule::IncludeModule('ithive.ipr')) return;
        global $USER;

        if ($_REQUEST['position'] == "COMPANY_COMPETENCY"){
            CJSCore::Init("sidepanel");

            $APPLICATION->IncludeComponent(
                "bitrix:ui.sidepanel.wrapper",
                "",
                [
                    "POPUP_COMPONENT_NAME" => "ithive:ipr.add",
                    "POPUP_COMPONENT_TEMPLATE_NAME" => "create_company_competency",
                    "POPUP_COMPONENT_PARAMS" => [
                        "USER_ID" => $USER->GetID(),
                        "PROGRAM_TYPE" => "ipr"
                    ],
                    "USE_UI_TOOLBAR" => "N",
                    "PAGE_MODE" => false,
                    'PAGE_MODE_OFF_BACK_URL' => $_SERVER['HTTP_REFERER']
                ],
            );
        } else {
            $pos = new \IPR\Position();
            $arResult["USER_PROSPECT_POSITIONS"] = $pos->GetUserProspectPositions($USER->GetID());

            $arResult["COMPANY_COMPETENCY"] = [];
            $arCompetency = \IPR\Competency::Search('', \COption::GetOptionString("ithive.ipr", "ipr_section_corp_competenties"));
            $arUser = \CUser::GetList($by, $order, ['ID' => $USER->GetID()], ["SELECT" => ["UF_*"], "FIELDS" => ["NAME","LAST_NAME",]])->Fetch();
            $arCompetencyUser = [];
            if (!$arUser['UF_COMPETENTIES']) $arUser['UF_COMPETENTIES'] = [];
            if (!is_array($arCompetency)){
                echo "<span style='color: red'>" . Loc::getMessage('NOT_FOUND_CORP_COMP') . "</span>";
                return;
            } else {
                foreach ($arCompetency as $item) {
                    if(in_array($item["ID"], $arUser['UF_COMPETENTIES']))
                        continue;
                    $arCompetencyUser[$item["ID"]] = $item;
                }
            }
            $arResult["COMPANY_COMPETENCY"] = $arCompetencyUser;
            $arResult["USER_PROSPECT_POSITIONS"]["COMPANY_COMPETENCY"] = [
                "ID" => 'COMPANY_COMPETENCY',
                "NAME" => Loc::getMessage('IPR_LIST_SELECT_FREE_OPTION'),
                "REQ_COMPETENCIES" => array_merge([],$arResult["COMPANY_COMPETENCY"]),

            ];
            $APPLICATION->ShowHead();
            $arParams = [
                "USER_ID" => $USER->GetID(),
                "COMPANY_COMPETENCY_SECTION_ID" => "88",
                "COMPANY_COMPETENCY_POSITION_CODE" => "COMPANY_COMPETENCY",
            ];

            ?>
            <h1><?=$arResult["USER_PROSPECT_POSITIONS"][$_REQUEST['position']]['NAME'];?></h1>
            <div style="position: absolute;">
                <div class="ithive-block">
                    <? if (empty($arResult["USER_PROSPECT_POSITIONS"][$_REQUEST['position']]['REQ_COMPETENCIES']) && $_REQUEST['position'] !== 'COMPANY_COMPETENCY'){
                        echo Loc::getMessage('ALL_COMP_OBTAINED');
                    }else{?>
                        <?=( $_REQUEST['position'] == "COMPANY_COMPETENCY" ? '' : Loc::getMessage('IPR_LIST_NEED_COMP') ); ?>
                        <div class="comps_list">
                            <? foreach ($arResult["USER_PROSPECT_POSITIONS"][$_REQUEST['position']]['REQ_COMPETENCIES'] as $arComp) {
                                ?><span class="comps_list_item"><input class="ithive-ipr-list-checkbox" id="comp<?=$arComp['ID'];?>" type="checkbox" value="<?=$arComp['ID'];?>"<?=($_REQUEST['position'] == "COMPANY_COMPETENCY" ? "" : " disabled checked" ); ?>><label for="comp<?=$arComp['ID'];?>"><?=$arComp['NAME'];?></label></span><?
                            }?>
                        </div>
                        <div id="ipr-company_competency-error">

                        </div>
                    <?}?>
                </div>
                <div class="ithive-footer">
                    <button id="createIPR" class="ui-btn ui-btn-primary test-button<?=( $_REQUEST['position'] == "COMPANY_COMPETENCY" || empty($arResult["USER_PROSPECT_POSITIONS"][$_REQUEST['position']]['REQ_COMPETENCIES']) ? " ui-btn-disabled" : "" );?> submit-button"><?=Loc::getMessage('IPR_LIST_CREATE_IPR');?></button>
                    <button class="ui-btn ui-btn-light-border" onclick="BX.SidePanel.Instance.close();"><?=Loc::getMessage('IPR_LIST_CREATE_IPR_CANCEL');?></button>
                </div>
            </div>

            <?
            $messages = Loc::loadLanguageFile(__FILE__);
            ?>
            <script>
                BX.message(<?=CUtil::PhpToJSObject($messages)?>);

                var ajaxURL = '/bitrix/components/ithive/ipr.list/templates/positions/ajax.php';

                BX.ready(function() {
                    BX.bindDelegate(
                        document.body,
                        'change',
                        {
                            class: 'ithive-ipr-list-checkbox',
                            tag: 'input'
                        },
                        function(){
                            // проверим количество и зажгем и потушим сообщение об ошибке и кнопки
                            var inputs = BX.findChildren(document.body, {
                                class: 'ithive-ipr-list-checkbox',

                            }, true, true);
                            var countChecked = 0;
                            inputs.forEach(function(element){
                                if(element.checked)
                                    countChecked++;
                            });
                            BX.adjust(BX('ipr-company_competency-error'), {html:''});
                            BX.removeClass(BX('createIPR'), 'ui-btn-disabled');
                        }
                    );

                    BX.bindDelegate(
                        document.body,
                        'click',
                        {
                            class: 'test-button',
                            tag: 'button'
                        },
                        function(){
                            if(BX.hasClass(BX('createIPR'),'ui-btn-disabled')) return;
                            <? if ($_REQUEST['position'] == "COMPANY_COMPETENCY") { ?>
                            var inputs = BX.findChildren(document.body, {
                                class: 'ithive-ipr-list-checkbox',

                            }, true, true);
                            var countChecked = 0;
                            var position = 'COMPANY_COMPETENCY';
                            var items = [];

                            inputs.forEach(function(element){
                                if(element.checked){
                                    countChecked++;
                                    items[items.length] = element.getAttribute('value');
                                }
                            });
                            if(countChecked < 1) return;

                            var post = {};
                            post['id'] = position;
                            post['userid'] = <?=$USER->GetID();?>;
                            post['items'] = items;
                            post['params'] = <?=\CUtil::PhpToJSObject($arParams)?>;
                            post['ajax'] = "y";
                            BX.ajax.post(
                                ajaxURL,
                                post,
                                function (data) {
                                    if (data !== "false") {
                                        BX.SidePanel.Instance.open('/company/personal/user/<?=$USER->GetID();?>/ipr/edit/' + data + '/', {width: 1600})
                                    } else {
                                        warningPopup = new BX.PopupWindow('ipr_create_warning', '', {
                                            width: 500,
                                            autoHide: true,
                                            titleBar: BX.message('WARNING'),
                                            offsetTop: 1,
                                            lightShadow: true,
                                            closeIcon: false,
                                            closeByEsc: true,
                                            overlay: true,
                                            content: BX.message('IPR_PIS_CREATE_WARNING'),
                                            buttons: [
                                                new BX.PopupWindowButton({
                                                    text: BX.message('CLOSE'),
                                                    className: "webform-button-link-cancel",
                                                    events: {
                                                        click: function () {
                                                            this.popupWindow.destroy();
                                                        }
                                                    }
                                                })
                                            ]
                                        });
                                        warningPopup.show();
                                    }
                                }
                            );
                            <? } else { ?>
                            var post = {};
                            post['id'] = '<?=$_REQUEST['position'];?>';
                            post['userid'] = <?=$USER->GetID();?>;
                            post['ajax'] = "y";

                            BX.ajax.post(
                                ajaxURL,
                                post,
                                function (data) {
                                    if (data !== "false") {
                                        BX.SidePanel.Instance.open('/company/personal/user/<?=$USER->GetID();?>/ipr/edit/' + data + '/', {width: 1600})
                                    } else {
                                        warningPopup = new BX.PopupWindow('ipr_create_warning', '', {
                                            width: 500,
                                            autoHide: true,
                                            titleBar: BX.message('WARNING'),
                                            offsetTop: 1,
                                            lightShadow: true,
                                            closeIcon: false,
                                            closeByEsc: true,
                                            overlay: true,
                                            content: BX.message('IPR_PIS_CREATE_WARNING'),
                                            buttons: [
                                                new BX.PopupWindowButton({
                                                    text: BX.message('CLOSE'),
                                                    className: "webform-button-link-cancel",
                                                    events: {
                                                        click: function () {
                                                            this.popupWindow.destroy();
                                                        }
                                                    }
                                                })
                                            ]
                                        });
                                        warningPopup.show();
                                    }
                                }
                            );
                            <? } ?>
                        }
                    );
                });
            </script><?php
        }


    } elseif (isset($_REQUEST['id']) && intval($_REQUEST['id']) > 0) {
        if (!isset($_REQUEST['userid'])) { $userID = $USER->GetID(); } else { $userID = $_REQUEST['userid']; }
        if (isset($_REQUEST['type'])) { $type = $_REQUEST['type']; } else { $type = "ipr"; }

        $arResult = \IPR\Element::Create($_REQUEST['id'],$userID,$type);
        echo json_encode($arResult);
        die;
    }
    elseif(!empty($_REQUEST['id'])
        && is_string($_REQUEST['id'])
        && !empty($_REQUEST["params"]["COMPANY_COMPETENCY_POSITION_CODE"])
        && $_REQUEST['id'] == $_REQUEST["params"]["COMPANY_COMPETENCY_POSITION_CODE"]
    ){
        //$arParams = $_REQUEST["params"];
        if(!empty($_REQUEST["params"]["USER_ID"]))
            $userID = $_REQUEST["params"]["USER_ID"];
        elseif(!empty($_REQUEST["userid"]))
            $userID = $_REQUEST["userid"];
        if (empty($userID))
            $userID = $USER->GetID();

        $positionId = '';
        $arFilter = [
            'CODE' => $_REQUEST["params"]["COMPANY_COMPETENCY_POSITION_CODE"],
        ];
        $arPositions = IPR\Position::GetList($arFilter);
        if(!empty($arPositions) && count($arPositions)){
            $positionId = array_values($arPositions)[0]["ID"];
        }
        $arItems = $_REQUEST["items"];

        $arLang = [];
        $arLang["COMPANY_COMPETENCY"] = Loc::getMessage("CORP_COMP_EVOLUTION");
        $arResult = \IPR\Element::CreateCompanyCompetence($positionId, $_REQUEST["params"]["COMPANY_COMPETENCY_SECTION_ID"], $arItems,$userID, $arLang);
        echo json_encode($arResult);
        die;
    }
}

