<?php
define('STOP_STATISTICS', true);
define('NO_AGENT_STATISTIC','Y');
define('BX_SECURITY_SHOW_MESSAGE', true);

require_once($_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/prolog_before.php');
use \Bitrix\Main\Loader;
use \Bitrix\Main\Localization\Loc;
use Bitrix\Main\Config\Option;

Loc::loadMessages(__FILE__);

global $USER;
if (!Loader::includeModule("ithive.ipr")) return;
if (!Loader::includeModule("calendar")) return;
if (!Loader::includeModule("bizproc")) return;

$request = \Bitrix\Main\Application::getInstance()->getContext()->getRequest();
$requestData = $request->getPostList()->toArray();

$reqCompDateTo =  isset($requestData['competence_deadline']) ? $requestData['competence_deadline'] : "";
$req_action = ( isset($_REQUEST['action']) ? htmlspecialchars(strip_tags($_REQUEST['action'])) : "" );
$req_event_id = ( isset($requestData['event_id']) ? $requestData['event_id'] : "" );
$req_element_id = ( isset($requestData['element_id']) ? htmlspecialchars(strip_tags($requestData['element_id'])) : "" );
$req_selected = ( isset($_REQUEST['selected']) ? $_REQUEST['selected'] : [] );
$req_comp_id =  isset($requestData['comp_id']) ? $requestData['comp_id'] : "";
$req_category = ( isset($_REQUEST['category']) ? htmlspecialchars(strip_tags($_REQUEST['category'])) : "" );
$req_find = ( isset($_REQUEST['find']) ? \Bitrix\Main\Text\Encoding::convertEncoding($_REQUEST['find'], "utf-8", LANG_CHARSET) : "" );
$req_user_id = ( isset($_REQUEST['user_id']) ? htmlspecialchars(strip_tags($_REQUEST['user_id'])) : $USER->GetID() );
$req_position_id = ( isset($_REQUEST['position_id']) ? htmlspecialchars(strip_tags($_REQUEST['position_id'])) : "" );
$req_ipr_id = ( isset($_REQUEST['ipr_id']) ? htmlspecialchars(strip_tags($_REQUEST['ipr_id'])) : "" );
$req_search = ( isset($_REQUEST['search']) ? \Bitrix\Main\Text\Encoding::convertEncoding($_REQUEST['search'], "utf-8", LANG_CHARSET) : "" );
$req_type = ( isset($_REQUEST['type']) ? htmlspecialchars(strip_tags($_REQUEST['type'])) : "" );
$req_data = ( isset($_REQUEST['data']) ? $_REQUEST['data'] : "");


//Отметка чек бокса о готовности действия
if (isset($_REQUEST['action'])) {
    if ($_REQUEST['action'] == "action_done" && $_REQUEST['action_id']) {

        $dataResult = array();
        $iblockId = \CIBlock::GetList([], ["CODE" => "ipr_actions"])->Fetch()["ID"];
        if ($_REQUEST['value'] == "Y") {
            $val = new \Bitrix\Main\Type\DateTime();
            \CIBlockElement::SetPropertyValues($_REQUEST['action_id'], $iblockId, $val, "DATE_CLOSED");
            $dataResult['status'] = 'completed';
            $dataResult['complited-date'] = (string) $val->toString();
        } else {
            $val = "";
            \CIBlockElement::SetPropertyValues($_REQUEST['action_id'], $iblockId, $val, "DATE_CLOSED");
            if (isset($_REQUEST['date_to'])) {

                $dateToTimestamp = new \Bitrix\Main\Type\DateTime($_REQUEST['date_to']);
                $dateToTimestamp = $dateToTimestamp->getTimestamp();
                if (time() > $dateToTimestamp) $dataResult['status'] = "not-completed";
            }
        }
        echo json_encode($dataResult);
    }

    if ($requestData['action'] == "selectObserver") {
        (int)$iblockIprId = Option ::get("ithive.ipr", "ipr_iblock_ipr");
        CIBlockElement ::SetPropertyValuesEx(
            $requestData['programId'],
            $iblockIprId,
            ["OBSERVERS" => $requestData['observersId']]
        );

        $object = new \CIBlockElementRights($iblockIprId, $requestData['programId']);
        $rights = $object -> GetRights();
        foreach ($rights as $key => $right) {
            if (str_contains($right['XML_ID'], 'observer')) {
                unset($rights[$key]);
            }
        }
        foreach ($requestData['observersId'] as $key => $item) {
            $rights['n' . $key] = [
                'GROUP_CODE' => 'U' . $item,
                'XML_ID' => 'observer' . $item,
                'TASK_ID' => CIBlockRights ::LetterToTask('R'),
            ];
        }
        $object -> SetRights($rights);
    }
}

if (!empty($req_action)) {
    if ($req_action == 'event_dates' && !empty($req_event_id)) {
        $APPLICATION->IncludeComponent(
            'bitrix:ui.sidepanel.wrapper',
            '',
            [
                'POPUP_COMPONENT_NAME' => 'ithive:ipr.add.competence.action',
                'POPUP_COMPONENT_TEMPLATE_NAME' => 'eventdata',
                'USE_UI_TOOLBAR' => 'Y',
                'POPUP_COMPONENT_PARAMS' => [
                    'PROGRAM_ID' => $requestData['programId'],
                    'ACTION_CODE' => 'eventdata',
                    'EVENT_ID' => $req_event_id,
                ]
            ]
        );
    }

    // Поиск развития на рабочем месте
    if ($req_action == 'find_rmactions' && !empty($req_comp_id)) {
        $arSections = [];
        if (empty($req_category) || $req_category == 'recom') {
            // Вывод рекомендованных и категорий
            $arEvents = \IPR\Competency::GetRecomSelfEdList($req_comp_id, $req_find);

            $arSection = [];
            $iblockEventsId = \CIBlock::GetList([], ["CODE" => 'ipr_rmactions'])->Fetch()['ID'];
            $dbSections = CIBlockSection::GetList([], ['IBLOCK_ID' => $iblockEventsId, false, ['*']]);
            while ($arSection = $dbSections->GetNext()) {
                $arSections[] = $arSection;
            }
        } else {
            // Вывод по поиску
            $arEvents = [];

            $iblockEventsId = \CIBlock::GetList([], ["CODE" => 'ipr_rmactions'])->Fetch()['ID'];
            $arFilter = ( $req_category != 'none' && $req_category != 'recom' ? ['IBLOCK_ID' => $iblockEventsId, 'ACTIVE' => "Y", 'ACTIVE_DATE' => "Y", 'SECTION_ID' => $req_category, 'NAME' => '%'.$req_find.'%', ['LOGIC' => 'OR', ['PROPERTY_PRIVATE' => $req_user_id], ['PROPERTY_PRIVATE' => false]]] : ['IBLOCK_ID' => $iblockEventsId, 'ACTIVE' => "Y", 'ACTIVE_DATE' => "Y", 'NAME' => '%'.$req_find.'%',  ['LOGIC' => 'OR', ['PROPERTY_PRIVATE' => $req_user_id], ['PROPERTY_PRIVATE' => false]]] );
            $dbElements = CIBlockElement::GetList([], $arFilter);
            while($dbElement = $dbElements->GetNextElement()) {
                $arElement = $dbElement->GetFields();
                $arElement['PROPERTIES'] = $dbElement->GetProperties();
                $arEvents[] = $arElement;
            }
        }
        ?>
        <?php
    if (empty($req_find) && empty($req_category)) { ?>
        <script>
            var selected_cat = "";

            BX.ready(function() {
                $('#events-search').keyup(function() {
                    search($('#events-search').val(),selected_cat);
                });
            });

            function rmactionSelect(rmaction_id, rmaction_name) {
                $('.event-selector').removeClass('bx-finder-box-item-t7-hover');
                $('#event-selector-' + rmaction_id).addClass('bx-finder-box-item-t7-hover');
                $('#selected-rmaction-id').val(rmaction_id);
                $('#selected-rmaction-name').val(rmaction_name);
            }

            function search(find,category) {
                var post = {};
                var ajaxURL = BX.message("IPR_AJAX_URL");

                post['action'] = 'find_rmactions';
                post['comp_id'] = <?=$req_comp_id;?>;
                post['user_id'] = <?=$req_user_id;?>;
                post['selected'] = [<?=implode(",",$req_selected);?>];
                post['find'] = find;
                post['category'] = category;

                BX.ajax.post(
                    ajaxURL,
                    post,
                    function (data) {
                        $("#events-list-content").html(data);
                    }
                );
            }

            function switchTab(cat_id) {
                $(".bx-finder-box-tab").removeClass("bx-finder-box-tab-selected");
                $("#cat-"+cat_id).addClass("bx-finder-box-tab-selected");
                selected_cat = cat_id;
                search($('#events-search').val(),cat_id);
            }
        </script>
        <div class="bx-finder-box bx-finder-box-vertical bx-lm-box bx-lm-socnet-log-destination" style="min-width: 300px; padding-bottom: 8px; display: block;">
            <div class="bx-finder-box-tabs">
                <a hidefocus="true" id="cat-recom" href="#switchTab" onclick="switchTab('recom')" class="bx-finder-box-tab bx-lm-tab-las bx-finder-box-tab-selected"><?=Loc::getMessage("IPR_RECOMMENDED")?></a>
                <?php
                foreach ($arSections as $arSection) { ?>
                    <a hidefocus="true" id="cat-<?=$arSection['ID'];?>" href="#switchTab" onclick="switchTab(<?=$arSection['ID'];?>)" class="bx-finder-box-tab bx-lm-tab-last<?php
                    echo ( $arSection['ID'] == $req_category ? "bx-finder-box-tab-selected" : "" );?>"><?=$arSection['NAME'];?></a>
                <?php
                } ?>
                <a hidefocus="true" id="cat-none" href="#switchTab" onclick="switchTab('none')" class="bx-finder-box-tab bx-lm-tab-last<?php
                echo ( 'none' == $req_category ? "bx-finder-box-tab-selected" : "" );?>"><?=Loc::getMessage("IPR_ALL")?></a>
                <div class="popup-window-hr popup-window-buttons-hr"><i></i></div>
            </div>
            <div id="bx-lm-box-last-content" class="bx-finder-box-tabs-content bx-finder-box-tabs-content-window">
                <div class="finder-box-search">
                    <input name="" id="events-search" class="finder-box-search-textbox"></div>
                <div id="events-list-content">
                    <?php
                    }
                    foreach ($arEvents as $arEvent) { ?>
                        <?php
                        if (!in_array($arEvent['ID'],$req_selected)) { ?>
                            <?php
                            $count++; ?>
                            <div id="event-selector-<?=$arEvent['ID'];?>" class="col-lg-12 col-md-12 col-sm-12 col-xs-12 bx-finder-box-item-t7 bx-finder-element bx-lm-element-sonetgroup event-selector" onclick="rmactionSelect(<?=$arEvent['ID'];?>, '<?=$arEvent['NAME'];?>')">
                                <div class="finder-info">
                                    <?=$arEvent['NAME'];?>
                                </div>
                            </div>
                        <?php
                        }
                    }
                    if ($count <= 0 ) { echo Loc::getMessage("IPR_NOTHING"); }
                    if (empty($req_find) && empty($req_category)) { ?>
                </div>
            </div>
        </div>
    <input type="hidden" id="selected-rmaction-id" value="">
    <input type="hidden" id="selected-rmaction-name" value="">
    <?php
    }
    }


    // Добавление компетенции
    if ($req_action == 'show_comp' && !empty($req_ipr_id)) {

        $ipcCompIDList = \IPR\Element::GetCompRealIDList($req_ipr_id);
        $iblock = \CIBlock::GetList([], ["CODE" => 'ipr'])->fetch();

        $APPLICATION->IncludeComponent(
            "ithive:ipr.edit",
            "",
            array(
                "ELEMENT_ID" => $req_ipr_id,
                "USER_ID" => $req_user_id,
                "IBLOCK_ID" => $iblock['ID'],
                "IBLOCK_TYPE_ID" => $iblock['IBLOCK_TYPE_ID'],
                "SHOW_NEW_COMP" => $req_comp_id,
                "COMP_DATE_TO" => $reqCompDateTo
            )
        );
    }

    // Поиск курсов
    if ($req_action == 'find_courses' && !empty($req_comp_id)) {
        \Bitrix\Main\Loader::includeModule('learning');
        if (empty($req_category) || $req_category == 'recom') {
            // Вывод рекомендованных и категорий
            $arExperts = \IPR\Competency::GetRecomCourseList($req_comp_id, $req_find);
        } else {
            // Вывод по поиску
            $dbExpertsRes = CCourse::GetList(Array("SORT" => "DESC"), Array("ACTIVE" => "Y", "ACTIVE_DATE" => "Y", "NAME" => '%'.$req_find.'%'));

            while ($arExpertsRes = $dbExpertsRes->GetNext()) {
                $arExperts[] = $arExpertsRes;
            }
        }
        ?>
        <?php
    if (empty($req_find) && $req_search != "Y") { ?>
        <script>
            BX.ready(function() {
                $('#expert-search').keyup(function() {
                    search($('#expert-search').val());
                });
            });

            function expertSelect(course_id, course_name, course_url) {
                $('.expert-selector').removeClass('bx-finder-box-item-t7-hover');
                $('#expert-selector-' + course_id).addClass('bx-finder-box-item-t7-hover');
                $('#selected-course-id').val(course_id);
                $('#selected-course-name').val(course_name);
                $('#selected-course-url').val(course_url);
            }

            function search(find,cat_id) {
                var post = {};
                var ajaxURL = BX.message("IPR_AJAX_URL");

                post['action'] = 'find_courses';
                post['comp_id'] = <?=$req_comp_id;?>;
                post['selected'] = [<?=implode(",",$req_selected);?>];
                post['find'] = find;
                post['search'] = "Y";
                post['category'] = cat_id;

                BX.ajax.post(
                    ajaxURL,
                    post,
                    function (data) {
                        $("#expert-list-content").html(data);
                    }
                );
            }
            function switchTab(cat_id) {
                $(".bx-finder-box-tab").removeClass("bx-finder-box-tab-selected");
                $("#cat-"+cat_id).addClass("bx-finder-box-tab-selected");
                selected_cat = cat_id;
                search($('#expert-search').val(),cat_id);
            }
        </script>
        <div class="bx-finder-box bx-finder-box-vertical bx-lm-box bx-lm-socnet-log-destination" style="min-width: 300px; padding-bottom: 8px; display: block;">
            <div class="bx-finder-box-tabs">
                <a hidefocus="true" id="cat-recom" href="#switchTab" onclick="switchTab('recom')" class="bx-finder-box-tab bx-lm-tab-las bx-finder-box-tab-selected"><?=Loc::getMessage("IPR_RECOMMENDED")?></a>
                <a hidefocus="true" id="cat-none" href="#switchTab" onclick="switchTab('none')" class="bx-finder-box-tab bx-lm-tab-last<?php
                echo ( 'none' == $req_category ? "bx-finder-box-tab-selected" : "" );?>"><?=Loc::getMessage("IPR_ALL")?></a>
                <div class="popup-window-hr popup-window-buttons-hr"><i></i></div>
            </div>
            <div id="bx-lm-box-last-content" class="bx-finder-box-tabs-content bx-finder-box-tabs-content-window">
                <div class="finder-box-search">
                    <input name="" id="expert-search" class="finder-box-search-textbox"></div>
                <div id="expert-list-content">
                    <?php
                    } ?>
                    <?php
                    foreach ($arExperts as $arExpert) { ?>
                        <?php
                        if (!in_array($arExpert['ID'],$req_selected)) { ?>
                            <?php
                            $count++; ?>
                            <div id="expert-selector-<?=$arExpert['ID'];?>" class="col-lg-12 col-md-12 col-sm-12 col-xs-12 bx-finder-box-item-t7 bx-finder-element bx-lm-element-sonetgroup expert-selector" onclick="expertSelect(<?=$arExpert['ID'];?>, '<?=$arExpert['NAME'];?>', '/university/learning/course.php?COURSE_ID=<?=$arExpert['ID'];?>')">
                                <div class="finder-info">
                                    <?=$arExpert['NAME'];?>
                                </div>
                            </div>
                        <?php
                        }
                    }
                    if ($count <= 0 ) { echo Loc::getMessage("IPR_NOTHING"); }
                    if (empty($req_find) && $req_search != "Y" && empty($req_category)) { ?>
                </div>
            </div>
        </div>
    <input type="hidden" id="selected-course-id" value="">
    <input type="hidden" id="selected-course-name" value="">
    <input type="hidden" id="selected-course-url" value="">
    <?php
    }
    }

    if ($req_action == 'propose_event') {
        $APPLICATION->IncludeComponent(
            'bitrix:ui.sidepanel.wrapper',
            '',
            [
                'POPUP_COMPONENT_NAME' => 'ithive:ipr.propose.event',
                'POPUP_COMPONENT_TEMPLATE_NAME' => '',
                'USE_UI_TOOLBAR' => 'Y',
                'POPUP_COMPONENT_PARAMS' => []
            ]
        );
    }

    if ($req_action == 'propose_book') {
        $APPLICATION->IncludeComponent(
            'bitrix:ui.sidepanel.wrapper',
            '',
            [
                'POPUP_COMPONENT_NAME' => 'ithive:ipr.propose.book',
                'POPUP_COMPONENT_TEMPLATE_NAME' => '',
                'USE_UI_TOOLBAR' => 'Y',
                'POPUP_COMPONENT_PARAMS' => []
            ]
        );
    }

    // Свой варианта
    if ($req_action == 'propose_rmaction') {
        $APPLICATION->IncludeComponent(
            'bitrix:ui.sidepanel.wrapper',
            '',
            [
                'POPUP_COMPONENT_NAME' => 'ithive:ipr.propose.rmaction',
                'POPUP_COMPONENT_TEMPLATE_NAME' => '',
                'USE_UI_TOOLBAR' => 'Y',
                'POPUP_COMPONENT_PARAMS' => []
            ]
        );
    }

    // получение анонса для действия ИПР
    if ($req_action == 'get_action_data' && !empty($req_comp_id) && !empty($req_type)) {
        $iblockActionTypeId = \CIBlock::GetList([], ["CODE" => $req_type])->Fetch()['ID'];
        $arFilter = ['IBLOCK_ID' => $iblockActionTypeId, 'ACTIVE' => "Y", "ID" => $req_comp_id];
        $dbElements = CIBlockElement::GetList([], $arFilter);
        if ($arElement = $dbElements->Fetch())
            echo $arElement["PREVIEW_TEXT"];
    }

}

require_once($_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/prolog_before.php');
