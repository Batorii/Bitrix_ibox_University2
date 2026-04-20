<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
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

use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Page;
use \Bitrix\Main\Loader;
use Bitrix\Main\Application;

\CJSCore::Init(['ui.fontawesome4', 'ui.fontawesome6']);
$this->addExternalCss("/bitrix/assets/ithive.ipr/fontawesome6/css/all.css");
$APPLICATION->SetAdditionalCSS("https://fonts.googleapis.com/css2?family=PT+Sans&display=swap");

if (!empty($arResult['NAV_RESULT'])) {
    $navParams = array(
        'NavPageCount' => $arResult['NAV_RESULT']->NavPageCount,
        'NavPageNomer' => $arResult['NAV_RESULT']->NavPageNomer,
        'NavNum' => $arResult['NAV_RESULT']->NavNum
    );
} else {
    $navParams = array(
        'NavPageCount' => 1,
        'NavPageNomer' => 1,
        'NavNum' => $this->randString()
    );
}

$containerName = 'container-' . $navParams['NavNum'];
$request = Application::getInstance()->getContext()->getRequest()->get('filter');
?>
<div class="ipr-cabinet-wrapper" data-entity="<?= $containerName ?>">
    <div class="left-colum">
        <div class="ipr-user-profile">
            <div class="ui-icon ui-icon-common-user feed-user-avatar">
                <i <?= ($arResult['IPR']["USER"]['PERSONAL_PHOTO']) ? 'style="background: url(' . $arResult['IPR']["USER"]['PERSONAL_PHOTO'] . '); background-size: cover;"' : '' ?>></i>
            </div>
            <div class="feed-user-name-wrap">
                <a href="/company/personal/user/<?= $arResult['IPR']["USER"]['ID'] ?>/"
                   class="feed-workday-user-name"><?= CUser::FormatName(\CSite::GetNameFormat(), $arResult['IPR']["USER"], true, false) ?></a>
                <?php
                $userPositionName = "";
                if(is_array($arResult['IPR']["USER"]['WORK_POSITION']))
                {
                    if(!empty($arResult['IPR']["USER"]['WORK_POSITION']['NAME']))
                    {
                        $userPositionName = $arResult['IPR']["USER"]['WORK_POSITION']['NAME'];
                    }
                }
                else
                {
                    if($arResult['IPR']["USER"]['WORK_POSITION']!="")
                    {
                        $userPositionName = $arResult['IPR']["USER"]['WORK_POSITION'];
                    }
                }
                ?>
                <div class="feed-workday-user-position"><?=$userPositionName ?></div>
            </div>
        </div>

        <div class="ipr-cabinet-block">
            <div class="ipr-cabinet-block-title">
                <?= Loc::getMessage('IPR_CABINET_ACTIONS_DONE_TITLE'); ?>
            </div>
            <? if (!empty($arResult['DONE'])) {
                foreach ($arResult['DONE'] as $arAction) {
                    $name = (empty($arAction['INFO']['NAME']) ? ((!empty($arAction['INFO']['TITLE'])) ? $arAction['INFO']['TITLE'] : $arAction['NAME']) : $arAction['INFO']['NAME']);
                    ?>
                    <div class="ithive_actions_done_item">

                        <div class="done-item-name">
                            <?
                            switch ($arAction['PROPERTIES']['TYPE']['VALUE_XML_ID']):
                                case "events":
                                case "course":
                                case "project":
                                case "task":
                                case "library":
                                case "rmactions":
                                case "others":
                                    echo Loc::getMessage("DONE_".$arAction['PROPERTIES']['TYPE']['VALUE_XML_ID'], array("#NAME#" => $name));
                                    break;
                                case "test":
                                    echo Loc::getMessage("DONE_".$arAction['PROPERTIES']['TYPE']['VALUE_XML_ID'], array("#TEST#" => $arAction["INFO"]["TEST"]["NAME"], "#NAME#" => $name));
                                    break;
                            endswitch;
                            ?>
                        </div>
                        <div class="ithive-item-closed-date"><?= explode(" ", $arAction['PROPERTIES']['DATE_CLOSED']['VALUE'])[0]; ?></div>
                    </div>
                    <?
                }
            } else {
                ?>
                <div class="ithive-no-ipr margin-t-20">
                    <span class=""><?= Loc::getMessage('IPR_CABINET_NO_DATA'); ?></span>
                </div>
                <?
            } ?>
        </div>
    </div>
    <div class="right-colum">
        <?
        if (Loader::includeModule('ithive.gamification')) {
            require_once($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/ithive.gamification/parts/core/bonus_panel_cu.php");
        }
        ?>
        <div class="ipr-cabinet-block-title program-cards">
            <div><?= Loc::getMessage('IPR_CABINET_ACTIONS_INFO_TITLE') ?></div>
            <div class="ipr-programs-counters">
                <? if ($arResult["COUNT_ACTIVE_PROGRAMS"] > 0) { ?>
                    <div class="ipr-finished-counter active" title="<?= Loc::getMessage('IPR_CABINET_IPR_NEW') ?>"
                         data-filterStatus="newPrograms">
                        <span class="counter-val"><?= $arResult["COUNT_ACTIVE_PROGRAMS"]; ?></span>
                        <span class="counter-name"><?= Loc::getMessage('IPR_CABINET_IPR_NEW') ?></span>
                    </div>
                <? } ?>
                <? if ($arResult['COUNT_FINISH_PROGRAMS'] > 0) { ?>
                    <div class="ipr-finished-counter"
                         title="<?= Loc::getMessage('IPR_CABINET_IPR_FINISHED') ?>"
                         data-filterStatus="finishedPrograms">
                        <span class="counter-val"><?= $arResult["COUNT_FINISH_PROGRAMS"]; ?></span><span
                                class="counter-name"><?= Loc::getMessage('IPR_CABINET_IPR_FINISHED') ?></span>
                    </div>
                <? } ?>
            </div>
        </div>
        <div class="program-cards">
            <div class="ipr-cabinet-block-inner">
                <?
                if (empty($arResult['USER_PROGRAMS'])) { ?>
                    <div class="ithive-no-ipr-wrapper ipr-cabinet-block">
                        <div class="ithive-no-ipr">
                            <span class="font-31 dark-color weight-300"><?= Loc::getMessage('IPR_CABINET_NO_DATA'); ?></span>
                            <p><?= Loc::getMessage('IPR_CABINET_NO_DATA_DESC'); ?></p>
                        </div>
                    </div>
                <? } else {
                    ?>
                    <div id="newPrograms" class="active program-item">
                        <?
                        $APPLICATION->IncludeComponent(
                            "ithive:personal.cabinet.program.info",
                            "",
                            [
                                "USER_ID" => $arResult['IPR']["USER"]["ID"],
                                "FILTER_PROGRAMS_ONLY_STATUSES" => ["NEW", "SOGL", "WORK", 'SOGL_RES'],
                                "SHOW_LAUNCH_PROGRAMS" => true
                            ]
                        );
                        ?>
                    </div>
                    <div id="finishedPrograms" class="program-item">
                        <?
                        $APPLICATION->IncludeComponent(
                            "ithive:personal.cabinet.program.info",
                            "",
                            [
                                "USER_ID" => $arResult['IPR']["USER"]["ID"],
                                "FILTER_PROGRAMS_ONLY_STATUSES" => ["FINISHED"],
                                "SHOW_LAUNCH_PROGRAMS" => true
                            ]
                        );
                        ?>
                    </div>
                <? } ?>
            </div>
        </div>
        <div class="actions-wrap" id="actions-wrap">
            <div class="ipr-cabinet-block-title actions-cards">
                <div><?= Loc::getMessage('IPR_CABINET_ACTIONS_LIST_TITLE') ?></div>
                <div class="ipr-actions-date-filter">
                    <!-- filters-date-container -->
                    <?
                    if ($arResult['FILTER_DATE']) {
                        foreach ($arResult['FILTER_DATE'] as $ID => $FILTER_ITEM) {
                            if ($FILTER_ITEM["COUNTER"] > 0 || $ID == "ALL") {
                                $isActive = ($request['date'] == $ID || ((empty($request['date']) && $ID == "ALL")) ? true : false);
                                ?>
                                <div class="ipr-action-counter <?= ($isActive) ? 'active' : "" ?>"
                                     data-filterDate="<?= $ID ?>">
                                    <? if ($FILTER_ITEM["COUNTER"] > 0) { ?>
                                        <span class="counter-val <?= strtolower($ID) ?>"><?= $FILTER_ITEM["COUNTER"]; ?></span>
                                        <?
                                    } ?>
                                    <span class="counter-name"><?= $FILTER_ITEM["NAME"] ?></span>
                                </div>
                                <?
                            }
                        }
                    }
                    ?>
                    <!-- filters-date-container -->
                </div>
            </div>
            <div id="ipr-actions-list-wrap">
                <div class="ipr-actions-filter" id="ipr-actions-filter">
                    <!-- filters-container -->
                    <?
                    if (!empty($arResult['FILTER_ITEMS'])) {
                        $isActive = false;

                        global $USER;

                        foreach ($arResult['FILTER_ITEMS'] as $ID => $FILTER_ITEM) {
                            if (!$FILTER_ITEM["ACTIVE"])
                                continue;

                            $isActive = ((($arResult["FILTER"]["recommend"] == "Y" && $FILTER_ITEM["ID"] == "Y" && $ID == "RECOMEND") || ($arResult["FILTER"]["recommend"] != "Y" && $ID == "REQUERED") || count($arResult['FILTER_ITEMS']) == 1) ? true : false)

                            ?>
                            <div class="ipr-action-filter-item <?= ($isActive) ? 'active' : "" ?>"
                                 data-<?= $FILTER_ITEM["ATTRIBUTE"] ?>="<?= $FILTER_ITEM["ID"] ?>">
                                <span class="counter-name"><?= $FILTER_ITEM["NAME"] ?></span>
                            </div>
                            <?
                        }
                        if($isActive || (empty($arResult["FILTER"]["recommend"] && empty($request["requered"])))){?>
                            <div class="sepatator"></div><?
                        }
                    }
                    if($arResult['FILTER_ITEMS_TYPES'] && !empty($arResult["ACTIONS"])) {
                        $APPLICATION->IncludeComponent(
                            "bitrix:main.interface.buttons",
                            "",
                            array(
                                "ID" => "ithive_ku_actions_filter",
                                "ITEMS" => $arResult['FILTER_ITEMS_TYPES'],
                                "DISABLE_SETTINGS" => true
                            )
                        );
                    }
                    ?>
                    <!-- filters-container -->
                </div>
                <div class="ipr-actions-list">
                    <!-- items-container -->
                    <?
                    if (!empty($arResult["ACTIONS"])) { ?>
                        <? foreach ($arResult["ACTIONS"] as $arAction):
                            ?>
                            <div class="ithive_ipr_card <?= (isset($arAction["PROPERTIES"]['DATE_TO']['VALUE']) && strtotime($arAction["PROPERTIES"]['DATE_TO']['VALUE']) < time() && empty($arAction["PROPERTIES"]['DATE_CLOSED']['VALUE']) ? " card-deadline" : ""); ?>"
                                 data-type-code="action-<?= $arAction["PROPERTIES"]['TYPE']['VALUE_XML_ID'] ?>">
                                <div class="ithive_ipr_card_inner">
                                    <div class="ithive_ipr_info">
                                        <h3 class="ithive_ipr_title"
                                            title="<?= (!empty($arAction["INFO"]['NAME']) ? $arAction["INFO"]['NAME'] : $arAction["INFO"]['TITLE']); ?>"><?= (!empty($arAction["INFO"]['NAME']) ? $arAction["INFO"]['NAME'] : $arAction["INFO"]['TITLE']); ?></h3>
                                        <div class="ithive_ipr_description"><?= (!empty($arAction["INFO"]['DESCRIPTION']) ? $arAction["INFO"]['DESCRIPTION'] : (($arAction["INFO"]['PREVIEW_TEXT']) ? $arAction["INFO"]['PREVIEW_TEXT'] : $arAction['PREVIEW_TEXT'])) ?></div>
                                    </div>
                                    <div class="ithive_ipr_image_container">
                                        <div class="ithive_ipr_badge badge-<?= $arAction["PROPERTIES"]['TYPE']['VALUE_XML_ID']; ?>"><?= Loc::GetMessage("MY_EDUCATION_ACTION_" . $arAction["PROPERTIES"]['TYPE']['VALUE_XML_ID']); ?></div>
                                        <? if (!empty($arAction["INFO"]['DETAIL_PHOTO']['SRC'])) { ?>
                                            <img class="ithive_ipr_img"
                                                 src="<?= $arAction["INFO"]['DETAIL_PHOTO']['SRC']; ?>" height="90">
                                        <? } ?>
                                    </div>
                                </div>
                                <div class="ithive_ipr_footer ui-btn-primary">
                                    <? if ((!empty($arAction["URL"]) || !empty($arAction["INFO"]["URL"]))) { ?>
                                        <a href="<? if (!empty($arAction["URL"])) {
                                            echo $arAction["URL"];
                                        } else {
                                            echo $arAction["INFO"]["URL"];
                                        } ?>"
                                           class="ithive_ipr_button ui-btn-main"><?= ($arResult["FILTER"]["recommend"] == "Y") ? Loc::GetMessage("MY_EDUCATION_ACTION_BUTTON_task") : Loc::GetMessage("MY_EDUCATION_ACTION_BUTTON_" . $arAction["PROPERTIES"]['TYPE']['VALUE_XML_ID']); ?></a>
                                    <? } ?>
                                    <? if (isset($arAction["PROPERTIES"]['EVENT_ID']['VALUE']) && !empty($arAction["PROPERTIES"]['EVENT_ID']['VALUE']) && $arAction['PROPERTIES']['EVENT_ID']['CANCELED'] == "Y") { ?>
                                        <span class="ithive_ipr_deadline">
                                            <span class="ithive_ipr_deadline_date"><?= Loc::getMessage("IPR_CABINET_ACTIONS_LIST_EVENT_CANCELED"); ?></span>
                                        </span>
                                    <? } else { ?>
                                        <? if (!empty($arAction["PROPERTIES"]['DATE_TO']['VALUE']) && $arAction["PROPERTIES"]['DATE_TO']['VALUE'] != "01.01.2010") {
                                            $deadline = explode(' ', $arAction["PROPERTIES"]['DATE_TO']['VALUE'])[0];
                                            ?>
                                            <div class="ithive_ipr_deadline">
                                                <span><?= GetMessage("MY_EDUCATION_ACTION_DEADLINE"); ?></span> <span
                                                        class="ithive_ipr_deadline_date weight-600"><?= $deadline; ?></span>
                                            </div>
                                        <? }else{
                                            ?>
                                            <div class="ithive_ipr_deadline">
                                                <span><?= GetMessage("MY_EDUCATION_ACTION_DEADLINE"); ?></span> <span
                                                        class="ithive_ipr_deadline_date weight-600"><?= GetMessage("MY_EDUCATION_ACTION_DEADLINE_EMPTY"); ?></span>
                                            </div>
                                            <?
                                        }?>
                                    <? } ?>
                                    <? if ($arResult["FILTER"]["recommend"] == "Y") { ?>
                                        <span
                                                data-type-xml="<?= $arAction["PROPERTIES"]['TYPE']['VALUE_XML_ID']; ?>"
                                                data-id="<?= $arAction["ID"]; ?>"
                                                class="ithive_ipr_add2ipr ithive_ipr_button ui-btn-main btn-light"
                                                id="<?= $arAction["PROPERTIES"]['TYPE']['VALUE_XML_ID'] . '-' . $arAction["ID"]; ?>"><?= Loc::GetMessage("MY_EDUCATION_ACTION_BUTTON_RECOMEND_" . $arAction["PROPERTIES"]['TYPE']['VALUE_XML_ID']); ?></span>
                                    <? } ?>
                                </div>
                            </div>
                        <? endforeach ?>
                    <? } else { ?>
                        <div class="ithive-no-ipr-wrapper ipr-cabinet-block">
                            <div class="ithive-no-ipr">
                                <span class="font-31 dark-color weight-300"><?= Loc::getMessage('IPR_CABINET_NO_DATA'); ?></span>
                                <p><?= Loc::getMessage('IPR_CABINET_NO_DATA_DESC2'); ?></p>
                            </div>
                        </div>
                    <? } ?>
                    <!-- items-container -->
                </div>


                <div data-pagination-num="<?= $navParams['NavNum'] ?>">
                    <!-- pagination-container -->
                    <?= $arResult["NAV_STRING"] ?>
                    <!-- pagination-container -->
                </div>
            </div>
        </div>
    </div>
</div>
<?php
$signer = new \Bitrix\Main\Security\Sign\Signer;
$signedTemplate = $signer->sign($templateName, 'ipr.cabinet');
$signedParams = $signer->sign(base64_encode(serialize($arParams)), 'ipr.cabinet');
$messages = Loc::loadLanguageFile(__FILE__);
?>

<script>
    BX.message(<?=CUtil::PhpToJSObject($messages)?>);
    BX.ready(function () {
        window.jsIPRUserManager = new BX.IPR.User.Manager({
            AJAX_URL: '<?=CUtil::JSEscape($componentPath) . '/ajax.php'?>',
            actionsListPageSize: 10,
            userId: <?=intval($arResult['IPR']['USER']['ID'])?>,
            languageId: '<?=LANGUAGE_ID?>',
            navParams: <?=CUtil::PhpToJSObject($navParams)?>,
            parameters: '<?=CUtil::JSEscape($signedParams)?>',
            template: '<?=CUtil::JSEscape($signedTemplate)?>',
            siteId: '<?=CUtil::JSEscape($component->getSiteId())?>',
            ajaxId: '<?=CUtil::JSEscape($arParams['AJAX_ID'] ?? '')?>',
            signedParameters: '<?=CUtil::JSEscape($this->getComponent()->getSignedParameters())?>',
            container: '<?=$containerName?>'
        });
    });
</script>
<!-- component-end -->