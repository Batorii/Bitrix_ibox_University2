<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();

use \Bitrix\Main\Config\Option;
use \Bitrix\Main\Loader;
use \Bitrix\Main\Localization\Loc;
use \Bitrix\Main\Page\Asset;
use IPR\Common;

Loc::loadMessages(__FILE__);
Loader::includeModule("socialnetwork");
Loader::includeModule("ithive.ipr");
CJSCore::init("sidepanel");
CUtil::InitJSCore(array('popup', 'tooltip', 'date'));
CJSCore::Init(array("jquery"));
CJSCore::Init(['ui.fontawesome4', 'ui.hint']);
\Bitrix\Main\UI\Extension::load(['ui.entity-selector', '"ui.buttons']);
Asset::getInstance()->addCss("/bitrix/assets/ithive.ipr/fontawesome6/css/all.css");


global $USER;
$arCurrentUserGroups = $USER->GetUserGroupArray();

$APPLICATION->SetTitle($arResult['NAME']);

$this->addExternalCss("/bitrix/js/intranet/intranet-common.css");
$this->addExternalCss("/bitrix/js/main/core/css/core_popup.css");
$this->addExternalCss("/bitrix/js/tasks/css/tasks.css");
$this->addExternalCss("/bitrix/components/bitrix/tasks.task/templates/.default/style.css");
$this->addExternalCss("/bitrix/components/bitrix/tasks.task/templates/view/style.css");
$this->addExternalCss("/bitrix/css/main/bootstrap.css");

$iprPoints = \IPR\API\IprCompetence\IprCompetence::getNewPointsCounters($arResult['ID']);
$iprCountPoints = 0;
if ($iprPoints['highlight']['employee']) {
    $iprCountPoints = $iprPoints['total']['employee'];
} elseif ($iprPoints['highlight']['head']) {
    $iprCountPoints = $iprPoints['total']['head'];
}
$isHighlightPoints = $iprPoints['highlight']['employee'] || $iprPoints['highlight']['head'];
$iprPercent = \IPR\Action::getIprActionsPercent($arResult['ID']);
if(is_array($arResult['USER']) && !empty($arResult['USER']['ID'])) {
    $iprRanges = \IPR\Action::getUserLastActivity($arResult['USER']['ID'], $arResult['ID']);
}

$ajaxPath = $this->GetFolder() . "/ajax.php";
$eventPath = $this->GetFolder() . "/event.php";

function getElementStatus($dateTo, $dateClosed) {

    $checkActionElementStatus = '';
    if (!empty($dateClosed)) {
        $checkActionElementStatus = "completed";
    } else{

        if (!empty($dateTo)) {

            $dateToTimestamp = new DateTime($dateTo);
            $dateToTimestamp = $dateToTimestamp->getTimestamp();
            if (time() > $dateToTimestamp) $checkActionElementStatus = "not-completed";
        }
    }
    return $checkActionElementStatus;
}

function getActionsStatistic(&$arCompetenty){

    $countUnmarkedActions = 0;
    $countWeekActions = 0;
    $countMonthActions = 0;
    $countWithoutDateTo = 0;
    $arResultStatistic = array();

    $monday = strtotime('monday this week');
    $saturday = strtotime('saturday this week');

    $firstDayOfNextWeek = strtotime('monday this week + 1 week');
    $firstDayOfFourthWeek = strtotime('monday this week + 5 week');


    if (!empty($arCompetenty['ACTIONS']['events']) && is_array($arCompetenty['ACTIONS']['events'])) {

        foreach ($arCompetenty['ACTIONS']['events'] as &$arAction) {

            if ($arAction['PROPERTIES']['DATE_TO']['VALUE']) {
                $arAction['PROPERTIES']['DATE_TO']['VALUE'] = (new DateTime($arAction['PROPERTIES']['DATE_TO']['VALUE']))->format('d.m.Y H:i');
            }

            if ($arAction['PROPERTIES']['DATE_CLOSED']['VALUE']) {
                $arAction['PROPERTIES']['DATE_CLOSED']['VALUE'] = (new DateTime($arAction['PROPERTIES']['DATE_CLOSED']['VALUE']))->format('d.m.Y H:i');
            }

            if (empty($arAction['PROPERTIES']['DATE_TO']['VALUE'])) {
                $arAction["WITHOUT_DATE_TO"] = "Y";
                $countWithoutDateTo++;
            }
            if (empty($arAction['PROPERTIES']['DATE_CLOSED']['VALUE'])) {
                $arAction["NOT_MARKED"] = "Y";
            }
            if ((empty($arAction['PROPERTIES']['DATE_CLOSED']['VALUE'])) && (!empty($arAction['PROPERTIES']['DATE_TO']['VALUE']))) {
                $dateToTimestamp = new DateTime($arAction['PROPERTIES']['DATE_TO']['VALUE']);
                $dateToTimestamp = $dateToTimestamp->getTimestamp();

                if (time() > $dateToTimestamp) {

                    $arAction["OVERDUE"] = "Y";
                    $arResultStatistic['OVERDUE'][] = array(
                        "NAME" => $arAction['INFO']['NAME'],
                        "DATE" => $arAction['PROPERTIES']['DATE_TO']['VALUE']
                    );

                    $countUnmarkedActions++;
                }

                if (($dateToTimestamp > time()) && ($dateToTimestamp >= $monday) && ($dateToTimestamp < $saturday)) {

                    $arAction["ON_WEEK"] = "Y";
                    $arResultStatistic['ON_WEEK'][] = array(
                        "NAME" => $arAction['INFO']['NAME'],
                        "DATE" => $arAction['PROPERTIES']['DATE_TO']['VALUE']
                    );

                    $countWeekActions++;
                }


                if (($dateToTimestamp > time()) && ($dateToTimestamp >= $firstDayOfNextWeek) && ($dateToTimestamp < $firstDayOfFourthWeek)) {

                    $arAction["NEXT_FOUR_WEEKS"] = "Y";
                    $arResultStatistic['NEXT_FOUR_WEEKS'][] = array(
                        "NAME" => $arAction['INFO']['NAME'],
                        "DATE" => $arAction['PROPERTIES']['DATE_TO']['VALUE']
                    );

                    $countMonthActions++;
                }
            }
        }
    }

    if (!empty($arCompetenty['ACTIONS']['library']) && is_array($arCompetenty['ACTIONS']['library'])) {

        foreach ($arCompetenty['ACTIONS']['library'] as &$arAction) {

            if ($arAction['PROPERTIES']['DATE_TO']['VALUE']) {
                $arAction['PROPERTIES']['DATE_TO']['VALUE'] = (new DateTime($arAction['PROPERTIES']['DATE_TO']['VALUE']))->format('d.m.Y H:i');
            }

            if ($arAction['PROPERTIES']['DATE_CLOSED']['VALUE']) {
                $arAction['PROPERTIES']['DATE_CLOSED']['VALUE'] = (new DateTime($arAction['PROPERTIES']['DATE_CLOSED']['VALUE']))->format('d.m.Y H:i');
            }

            if (empty($arAction['PROPERTIES']['DATE_TO']['VALUE'])) {
                $arAction["WITHOUT_DATE_TO"] = "Y";
                $countWithoutDateTo++;
            }

            if (empty($arAction['PROPERTIES']['DATE_CLOSED']['VALUE'])) {
                $arAction["NOT_MARKED"] = "Y";
            }

            if ((empty($arAction['PROPERTIES']['DATE_CLOSED']['VALUE'])) && (!empty($arAction['PROPERTIES']['DATE_TO']['VALUE']))) {

                $dateToTimestamp = new DateTime($arAction['PROPERTIES']['DATE_TO']['VALUE']);
                $dateToTimestamp = $dateToTimestamp->getTimestamp();

                if (time() > $dateToTimestamp) {
                    $arAction["OVERDUE"] = "Y";
                    $arResultStatistic['OVERDUE'][] = array(
                        "NAME" => $arAction['INFO']['NAME'],
                        "DATE" => $arAction['PROPERTIES']['DATE_TO']['VALUE']
                    );

                    $countUnmarkedActions++;
                }

                if (($dateToTimestamp > time()) && ($dateToTimestamp >= $monday) && ($dateToTimestamp < $saturday)) {
                    $arAction["ON_WEEK"] = "Y";
                    $arResultStatistic['ON_WEEK'][] = array(
                        "NAME" => $arAction['INFO']['NAME'],
                        "DATE" => $arAction['PROPERTIES']['DATE_TO']['VALUE']
                    );

                    $countWeekActions++;
                }

                if (($dateToTimestamp > time()) && ($dateToTimestamp >= $firstDayOfNextWeek) && ($dateToTimestamp < $firstDayOfFourthWeek)) {
                    $arAction["NEXT_FOUR_WEEKS"] = "Y";
                    $arResultStatistic['NEXT_FOUR_WEEKS'][] = array(
                        "NAME" => $arAction['INFO']['NAME'],
                        "DATE" => $arAction['PROPERTIES']['DATE_TO']['VALUE']
                    );

                    $countMonthActions++;
                }
            }
        }
    }

    if (!empty($arCompetenty['ACTIONS']['task']) && is_array($arCompetenty['ACTIONS']['task'])) {

        foreach ($arCompetenty['ACTIONS']['task'] as &$arAction) {

            if ($arAction['INFO']['DEADLINE']['FULL_DATE']) {
                $arAction['INFO']['DEADLINE']['FULL_DATE'] = (new DateTime($arAction['INFO']['DEADLINE']['FULL_DATE']))->format('d.m.Y H:i');
            }

            if ($arAction['INFO']['CLOSED_DATE']['FULL_DATE']) {
                $arAction['INFO']['CLOSED_DATE']['FULL_DATE'] = (new DateTime($arAction['INFO']['CLOSED_DATE']['FULL_DATE']))->format('d.m.Y H:i');
            }

            if (empty($arAction['INFO']['DEADLINE']['FULL_DATE'])) {
                $arAction["WITHOUT_DATE_TO"] = "Y";
                $countWithoutDateTo++;
            }

            if (empty($arAction['INFO']['CLOSED_DATE']['FULL_DATE'])) {
                $arAction["NOT_MARKED"] = "Y";
            }

            if ((empty($arAction['INFO']['CLOSED_DATE']['FULL_DATE'])) && (!empty($arAction['INFO']['DEADLINE']['FULL_DATE']))) {
                $dateToTimestamp = new DateTime($arAction['INFO']['DEADLINE']['FULL_DATE']);
                $dateToTimestamp = $dateToTimestamp->getTimestamp();

                if (time() > $dateToTimestamp) {
                    $arAction["OVERDUE"] = "Y";
                    $arResultStatistic['OVERDUE'][] = array(
                        "NAME" => $arAction['INFO']['TITLE'],
                        "DATE" => $arAction['INFO']['DEADLINE']['FULL_DATE']
                    );

                    $countUnmarkedActions++;
                }

                if (($dateToTimestamp > time()) && ($dateToTimestamp >= $monday) && ($dateToTimestamp < $saturday)) {
                    $arAction["ON_WEEK"] = "Y";
                    $arResultStatistic['ON_WEEK'][] = array(
                        "NAME" => $arAction['INFO']['TITLE'],
                        "DATE" => $arAction['INFO']['DEADLINE']['FULL_DATE']
                    );

                    $countWeekActions++;
                }

                if (($dateToTimestamp > time()) && ($dateToTimestamp >= $firstDayOfNextWeek) && ($dateToTimestamp < $firstDayOfFourthWeek)) {
                    $arAction["NEXT_FOUR_WEEKS"] = "Y";
                    $arResultStatistic['NEXT_FOUR_WEEKS'][] = array(
                        "NAME" => $arAction['INFO']['TITLE'],
                        "DATE" => $arAction['INFO']['DEADLINE']['FULL_DATE']
                    );

                    $countMonthActions++;
                }
            }
        }
    }

    if (!empty($arCompetenty['ACTIONS']['course']) && is_array($arCompetenty['ACTIONS']['course'])) {

        foreach ($arCompetenty['ACTIONS']['course'] as &$arAction) {

            if ($arAction['PROPERTIES']['DATE_TO']['VALUE']) {
                $arAction['PROPERTIES']['DATE_TO']['VALUE'] = (new DateTime($arAction['PROPERTIES']['DATE_TO']['VALUE']))->format('d.m.Y H:i');
            }

            if ($arAction['PROPERTIES']['DATE_CLOSED']['VALUE']) {
                $arAction['PROPERTIES']['DATE_CLOSED']['VALUE'] = (new DateTime($arAction['PROPERTIES']['DATE_CLOSED']['VALUE']))->format('d.m.Y H:i');
            }

            if (empty($arAction['PROPERTIES']['DATE_TO']['VALUE'])) {
                $arAction["WITHOUT_DATE_TO"] = "Y";
                $countWithoutDateTo++;
            }
            if (empty($arAction['PROPERTIES']['DATE_CLOSED']['VALUE'])) {
                $arAction["NOT_MARKED"] = "Y";
            }
            if ((empty($arAction['PROPERTIES']['DATE_CLOSED']['VALUE'])) && (!empty($arAction['PROPERTIES']['DATE_TO']['VALUE']))) {
                $dateToTimestamp = new DateTime($arAction['PROPERTIES']['DATE_TO']['VALUE']);
                $dateToTimestamp = $dateToTimestamp->getTimestamp();

                $time = time() - 86400;

                if ($time > $dateToTimestamp) {
                    $arAction["OVERDUE"] = "Y";
                    $arResultStatistic['OVERDUE'][] = array(
                        "NAME" => $arAction['INFO']['NAME'],
                        "DATE" => $arAction['PROPERTIES']['DATE_TO']['VALUE']
                    );

                    $countUnmarkedActions++;
                }

                if (($dateToTimestamp > $time) && ($dateToTimestamp >= $monday) && ($dateToTimestamp < $saturday)) {
                    $arAction["ON_WEEK"] = "Y";
                    $arResultStatistic['ON_WEEK'][] = array(
                        "NAME" => $arAction['INFO']['NAME'],
                        "DATE" => $arAction['PROPERTIES']['DATE_TO']['VALUE']
                    );

                    $countWeekActions++;
                }

                if (($dateToTimestamp > $time) && ($dateToTimestamp >= $firstDayOfNextWeek) && ($dateToTimestamp < $firstDayOfFourthWeek)) {
                    $arAction["NEXT_FOUR_WEEKS"] = "Y";
                    $arResultStatistic['NEXT_FOUR_WEEKS'][] = array(
                        "NAME" => $arAction['INFO']['NAME'],
                        "DATE" => $arAction['PROPERTIES']['DATE_TO']['VALUE']
                    );

                    $countMonthActions++;
                }
            }
        }
    }

    if (!empty($arCompetenty['ACTIONS']['rmactions']) && is_array($arCompetenty['ACTIONS']['rmactions'])) {

        foreach ($arCompetenty['ACTIONS']['rmactions'] as &$arAction) {

            if ($arAction['PROPERTIES']['DATE_TO']['VALUE']) {
                $arAction['PROPERTIES']['DATE_TO']['VALUE'] = (new DateTime($arAction['PROPERTIES']['DATE_TO']['VALUE']))->format('d.m.Y H:i');
            }

            if ($arAction['PROPERTIES']['DATE_CLOSED']['VALUE']) {
                $arAction['PROPERTIES']['DATE_CLOSED']['VALUE'] = (new DateTime($arAction['PROPERTIES']['DATE_CLOSED']['VALUE']))->format('d.m.Y H:i');
            }

            if (empty($arAction['PROPERTIES']['DATE_TO']['VALUE'])) {
                $arAction["WITHOUT_DATE_TO"] = "Y";
                $countWithoutDateTo++;
            }
            if (empty($arAction['PROPERTIES']['DATE_CLOSED']['VALUE'])) {
                $arAction["NOT_MARKED"] = "Y";
            }
            if ((empty($arAction['PROPERTIES']['DATE_CLOSED']['VALUE'])) && (!empty($arAction['PROPERTIES']['DATE_TO']['VALUE']))) {
                $dateToTimestamp = new DateTime($arAction['PROPERTIES']['DATE_TO']['VALUE']);
                $dateToTimestamp = $dateToTimestamp->getTimestamp();

                if (time() > $dateToTimestamp) {
                    $arAction["OVERDUE"] = "Y";
                    $arResultStatistic['OVERDUE'][] = array(
                        "NAME" => $arAction['INFO']['NAME'],
                        "DATE" => $arAction['PROPERTIES']['DATE_TO']['VALUE']
                    );

                    $countUnmarkedActions++;
                }

                if (($dateToTimestamp > time()) && ($dateToTimestamp >= $monday) && ($dateToTimestamp < $saturday)) {
                    $arAction["ON_WEEK"] = "Y";
                    $arResultStatistic['ON_WEEK'][] = array(
                        "NAME" => $arAction['INFO']['NAME'],
                        "DATE" => $arAction['PROPERTIES']['DATE_TO']['VALUE']
                    );

                    $countWeekActions++;
                }

                if (($dateToTimestamp > time()) && ($dateToTimestamp >= $firstDayOfNextWeek) && ($dateToTimestamp < $firstDayOfFourthWeek)) {
                    $arAction["NEXT_FOUR_WEEKS"] = "Y";
                    $arResultStatistic['NEXT_FOUR_WEEKS'][] = array(
                        "NAME" => $arAction['INFO']['NAME'],
                        "DATE" => $arAction['PROPERTIES']['DATE_TO']['VALUE']
                    );

                    $countMonthActions++;
                }
            }
        }
    }

    if (!empty($arCompetenty['ACTIONS']['others']) && is_array($arCompetenty['ACTIONS']['others'])) {

        foreach ($arCompetenty['ACTIONS']['others'] as &$arAction) {

            $flagOverdueMeetings = false;
            $flagNotMarkedMeetings = false;
            $flagWithoutDateToMeetings = false;
            $flagOnWeekMeetings = false;
            $flagFourWeekMeetings = false;

            if ($arAction['PROPERTIES']['DATE_TO']['VALUE']) {
                $arAction['PROPERTIES']['DATE_TO']['VALUE'] = (new DateTime($arAction['PROPERTIES']['DATE_TO']['VALUE']))->format('d.m.Y H:i');
            }

            if ($arAction['PROPERTIES']['DATE_CLOSED']['VALUE']) {
                $arAction['PROPERTIES']['DATE_CLOSED']['VALUE'] = (new DateTime($arAction['PROPERTIES']['DATE_CLOSED']['VALUE']))->format('d.m.Y H:i');
            }

            foreach ($arAction['ACTIONS'] as &$arOtherAction) {
                if ($arOtherAction['PROPERTIES']['DATE_TO']['VALUE']) {
                    $arOtherAction['PROPERTIES']['DATE_TO']['VALUE'] = (new DateTime($arOtherAction['PROPERTIES']['DATE_TO']['VALUE']))->format('d.m.Y H:i');
                }

                if ($arOtherAction['PROPERTIES']['DATE_CLOSED']['VALUE']) {
                    $arOtherAction['PROPERTIES']['DATE_CLOSED']['VALUE'] = (new DateTime($arOtherAction['PROPERTIES']['DATE_CLOSED']['VALUE']))->format('d.m.Y H:i');
                }

                if (empty($arOtherAction['PROPERTIES']['DATE_CLOSED']['VALUE'])) {
                    $flagNotMarkedMeetings = true;
                }
                if (empty($arOtherAction['PROPERTIES']['DATE_TO']['VALUE'])) {
                    $arOtherAction["WITHOUT_DATE_TO"] = "Y";
                    $flagWithoutDateToMeetings = true;
                }
                if ((empty($arOtherAction['PROPERTIES']['DATE_CLOSED']['VALUE'])) && (!empty($arOtherAction['PROPERTIES']['DATE_TO']['VALUE']))) {
                    $dateToTimestamp = new DateTime($arOtherAction['PROPERTIES']['DATE_TO']['VALUE']);
                    $dateToTimestamp = $dateToTimestamp->getTimestamp();

                    if (time() > $dateToTimestamp) {
                        $flagOverdueMeetings = true;
                        $arResultStatistic['OVERDUE'][] = array(
                            "NAME" => $arOtherAction['INFO']['NAME'],
                            "DATE" => $arOtherAction['PROPERTIES']['DATE_TO']['VALUE']
                        );

                        $countUnmarkedActions++;
                    }

                    if (($dateToTimestamp > time()) && ($dateToTimestamp >= $monday) && ($dateToTimestamp < $saturday)) {
                        $flagOnWeekMeetings = true;
                        $arResultStatistic['ON_WEEK'][] = array(
                            "NAME" => $arOtherAction['INFO']['NAME'],
                            "DATE" => $arOtherAction['PROPERTIES']['DATE_TO']['VALUE']
                        );

                        $countWeekActions++;
                    }

                    if (($dateToTimestamp > time()) && ($dateToTimestamp >= $firstDayOfNextWeek) && ($dateToTimestamp < $firstDayOfFourthWeek)) {
                        $flagFourWeekMeetings = true;
                        $arResultStatistic['NEXT_FOUR_WEEKS'][] = array(
                            "NAME" => $arOtherAction['INFO']['NAME'],
                            "DATE" => $arOtherAction['PROPERTIES']['DATE_TO']['VALUE']
                        );

                        $countMonthActions++;
                    }
                }
            }

            if ($flagOverdueMeetings) {
                $arAction["OVERDUE"] = "Y";
            }

            if ($flagNotMarkedMeetings) {
                $arAction["NOT_MARKED"] = "Y";
            }

            if ($flagWithoutDateToMeetings) {
                $arAction["WITHOUT_DATE_TO"] = "Y";
            }

            if ($flagOnWeekMeetings) {
                $arAction["ON_WEEK"] = "Y";
            }
            if ($flagFourWeekMeetings) {
                $arAction["NEXT_FOUR_WEEKS"] = "Y";
            }
        }
    }

    if (!empty($arCompetenty['ACTIONS']['test']) && is_array($arCompetenty['ACTIONS']['test'])) {

        foreach ($arCompetenty['ACTIONS']['test'] as &$arAction) {

            if ($arAction['PROPERTIES']['DATE_TO']['VALUE']) {
                $arAction['PROPERTIES']['DATE_TO']['VALUE'] = (new DateTime($arAction['PROPERTIES']['DATE_TO']['VALUE']))->format('d.m.Y H:i');
            }

            if ($arAction['PROPERTIES']['DATE_CLOSED']['VALUE']) {
                $arAction['PROPERTIES']['DATE_CLOSED']['VALUE'] = (new DateTime($arAction['PROPERTIES']['DATE_CLOSED']['VALUE']))->format('d.m.Y H:i');
            }

            if (empty($arAction['PROPERTIES']['DATE_TO']['VALUE'])) {
                $arAction["WITHOUT_DATE_TO"] = "Y";
                $countWithoutDateTo++;
            }
            if (empty($arAction['PROPERTIES']['DATE_CLOSED']['VALUE'])) {
                $arAction["NOT_MARKED"] = "Y";
            }
            if ((empty($arAction['PROPERTIES']['DATE_CLOSED']['VALUE'])) && (!empty($arAction['PROPERTIES']['DATE_TO']['VALUE']))) {
                $dateToTimestamp = new DateTime($arAction['PROPERTIES']['DATE_TO']['VALUE']);
                $dateToTimestamp = $dateToTimestamp->getTimestamp();

                $time = time();

                if ($time > $dateToTimestamp) {
                    $arAction["OVERDUE"] = "Y";
                    $arResultStatistic['OVERDUE'][] = array(
                        "NAME" => $arAction['INFO']['NAME'],
                        "DATE" => $arAction['PROPERTIES']['DATE_TO']['VALUE']
                    );

                    $countUnmarkedActions++;
                }

                if (($dateToTimestamp > $time) && ($dateToTimestamp >= $monday) && ($dateToTimestamp < $saturday)) {
                    $arAction["ON_WEEK"] = "Y";
                    $arResultStatistic['ON_WEEK'][] = array(
                        "NAME" => $arAction['INFO']['NAME'],
                        "DATE" => $arAction['PROPERTIES']['DATE_TO']['VALUE']
                    );

                    $countWeekActions++;
                }

                if (($dateToTimestamp > $time) && ($dateToTimestamp >= $firstDayOfNextWeek) && ($dateToTimestamp < $firstDayOfFourthWeek)) {
                    $arAction["NEXT_FOUR_WEEKS"] = "Y";
                    $arResultStatistic['NEXT_FOUR_WEEKS'][] = array(
                        "NAME" => $arAction['INFO']['NAME'],
                        "DATE" => $arAction['PROPERTIES']['DATE_TO']['VALUE']
                    );

                    $countMonthActions++;
                }
            }
        }
    }

    $arResultStatistic['COUNT_WEEK_ACTIONS'] = $countWeekActions;
    $arResultStatistic['COUNT_FOR_NEXT_FOUR_WEEKS_ACTIONS'] = $countMonthActions;
    $arResultStatistic['COUNT_UNMARKED_ACTIONS'] = $countUnmarkedActions;
    $arResultStatistic['COUNT_WITHOUT_DATE_TO'] = $countWithoutDateTo;

    return $arResultStatistic;

}

function getColorOfCompetency($arCompetenty) {
    $resCompElement = CIBlockElement::GetByID($arCompetenty['PROPERTIES']['COMPETENCY']['VALUE'])->fetch();
    $mainSectionIdOfComp = CIBlockSection::GetNavChain($resCompElement['IBLOCK_ID'], $resCompElement['IBLOCK_SECTION_ID'], array("ID"))->fetch();
    $resMainSectionOfComp = CIBlockSection::GetList(array("SORT"=>"ASC"), array('IBLOCK_ID' => $resCompElement['IBLOCK_ID'], 'ID' => $mainSectionIdOfComp['ID']), false, array("UF_*"))->fetch();
    $colorOfComp = $resMainSectionOfComp["UF_COLOR"];
    if (empty($colorOfComp)) $colorOfComp = '#BCBCBC';

    return $colorOfComp;
}

function convertToTime($countSeconds) {

    $hours = floor($countSeconds / 3600);
    if ($hours < 10) $hours = '0' . $hours;

    $minutes = floor(($countSeconds - $hours * 3600) / 60);
    if ($minutes < 10) $minutes = '0' . $minutes;

    $seconds = $countSeconds - $hours * 3600 - $minutes * 60;
    if ($seconds < 10) $seconds = '0' . $seconds;

    $time = "$hours:$minutes:$seconds";

    return $time;
}

function ratingReminder($arResult, $ruk = false) {

    if ($arResult["PROPERTIES"]["STATUS"]["VALUE_XML_ID"] != "WORK")
        return '';

    if ((time() - strtotime($arResult["DATE_CREATE"])) > 2592000) {

        foreach ($arResult['COMPETENTIES'] as $arCompetenty) {
            $resPoint = \CIBlockElement::GetList(array("DATE_CREATE" => "DESC"), ['IBLOCK_CODE' => 'ipr_points', 'PROPERTY_COMP_ID' => $arCompetenty['ID']]);
            if ($resPoint->SelectedRowsCount() > 0) {

                if ($ruk) {
                    $resPoint = $resPoint->GetNextElement()->GetProperties();
                    if ((time() - strtotime($resPoint["RUK_DATE"]["VALUE"])) > 2592000) {
                        return 'unchecked';
                    } else {
                        return '';
                    }
                } else {
                    $resPoint = $resPoint->fetch();
                    if ((time() - strtotime($resPoint["DATE_CREATE"])) > 2592000) {
                        return 'unchecked';
                    } else {
                        return '';
                    }
                }

            } else {
                return '';
            }
        }
    } else {
        return '';
    }
}
?>
<style>
    .page-header {
        padding-bottom: 0;
        margin: 0;
        border-bottom: none;
    }
</style>
<?php
$hasFatals = false; ?>
<?php
if (!empty($arResult['ERROR'])):?>
    <?php
    foreach($arResult['ERROR'] as $error):?>
        <?php
        if ($error['TYPE'] == 'FATAL'):?>
            <div class="task-message-label error"><?=htmlspecialcharsbx($error['MESSAGE']) ?></div>
            <?php
            $hasFatals = true; ?>
        <?php
        endif?>
    <?php
    endforeach?>
<?php
endif?>

<?php
if (!$hasFatals) { ?>
    <?php
if ($arResult["IS_IFRAME"]) { ?>
    <div class="tasks-iframe-header ipr-iframe">
        <div class="pagetitle-wrap">
            <div class="pagetitle-inner-container ipr-iframe__header grid">
                <div class="pagetitle">
                    <span id="pagetitle" class="pagetitle-item"><?= $arResult['NAME']; ?></span>
                </div>
                <div class="pagetitle-container pagetitle-align-right-container ipr__right <?= $pagetitleAlignRightContainer?>">
                    <?php
                    if (!empty($arResult['ACTIONS'])) { ?>
                        <?php
                        foreach ($arResult['ACTIONS'] as $action) { ?>
                            <?php
                            if (empty($arResult['ACTIONS_REQS']) || $action['CLASS'] == 'decline') { ?>
                                <form class="ipr-right__form" method="post" action="<?= $_SERVER['REQUEST_URI']; ?>" id="bp-action-<?= $action['ACTION_NAME']; ?>">
                                <input type="hidden" name="action_button_<?= $arResult['ID']; ?>"
                                       value="<?= $arResult['ID']; ?>">
                                <input type="hidden" name="bizprocId[]"
                                       value="<?= $action['DOCUMENT_STATE_ID']; ?>">
                                <input type="hidden" name="bizprocTemplate[]"
                                       value="<?= $action['BP_TEMPLATE']; ?>">
                                <input type="hidden" name="actionName[]" value="<?= $action['ACTION_NAME']; ?>">
                                <?php
                            } ?>
                            <?php
                            if ($action['CLASS'] == 'confirmaction') { ?>
                                <button class="ui-btn ui-btn-primary ipr-right__btn ipr-right__btn-success ipr-right__confirmaction <?= $action['CLASS']; ?>" type="button" onclick="<?="BX.IPR.Detail." . $action['ONCLICK']?>"><?= Loc::getMessage('SEND_APPROVE'); ?></button>
                                <?php
                            } ?>
                            <?php
                            if ($action['CLASS'] == 'approve') { ?>
                                <button class="ui-btn ui-btn-primary ipr-right__btn ipr-right__btn-success ipr-right__approve <?= $action['CLASS']; ?>" type="button" onclick="<?php
                                echo(empty($arResult['ACTIONS_REQS']) || $action['CLASS'] == 'decline' ? "BX.IPR.Detail." . $action['ONCLICK'] : "BX.IPR.Detail.noreqs()"); ?>"><?= Loc::getMessage('APPROVE'); ?></button>
                                <?php
                            } ?>
                            <?php
                            if ($action['CLASS'] == 'finish' && $arResult['CURRENT_USER_CAN_COMPLETE_CARD']) { ?>
                                <button class="ui-btn ui-btn-primary ipr-right__btn ipr-right__btn-success ipr-right__complete <?= $action['CLASS']; ?>" type="button" onclick="<?php
                                echo(empty($arResult['ACTIONS_REQS']) || $action['CLASS'] == 'decline' ? "BX.IPR.Detail." . $action['ONCLICK'] : "BX.IPR.Detail.noreqs()"); ?>"><?= Loc::getMessage('FINISH'); ?></button>
                                <?php
                            } ?>
                            <?php
                            if ($action['CLASS'] == 'decline') { ?>
                                <button class="ui-btn ui-btn-light-border ipr-right__btn ipr-right__btn-light ipr-right__finalize <?= $action['CLASS']; ?>" type="button" onclick="<?php
                                echo(empty($arResult['ACTIONS_REQS']) || $action['CLASS'] == 'decline' ? "BX.IPR.Detail." . $action['ONCLICK'] : "BX.IPR.Detail.noreqs()"); ?>"><?= Loc::getMessage('FINALIZE'); ?></button>
                                <?php
                            } ?>
                            <?php
                            if (empty($arResult['ACTIONS_REQS']) || $action['CLASS'] == 'decline') { ?>
                                </form>
                                <?php
                            } ?>
                            <?php
                        } ?>
                        <?php
                    } ?>
                    <button type="button" onclick="BX.IPR.Detail.redirectToProgramList()" class="ui-btn ui-btn-light-border ipr-right__btn ipr-right__btn-light back"><?= Loc::getMessage('TO_LIST'); ?></button>
                    <?php
                    if (ComponentHelper::userCanDelete($arResult, $USER)) { ?>
                        <div class="ui-btn ui-btn-light-border ipr-right__btn ipr-right__btn-light ipr-right__btn-bg settings">
                            <div class="ipr-right__settings-block settings-block">
                                <?php
                                if ($arResult['CAN_EDIT']) { ?>
                                    <button class="ipr-right__delete ipr_delete" type="button"><?= Loc ::getMessage(
                                            'DELETE'
                                        ); ?></button>
                                    <?php
                                } ?>
                                <?php ;
                                if ($arResult['CAN_EDIT'] && $arResult['PROPERTIES']['STATUS']['VALUE_XML_ID'] !== "FINISHED") { ?>
                                    <a class="ipr-right__edit edit" onclick="BX.IPR.Detail.checkOpenSliders(); BX.SidePanel.Instance.open('/company/personal/user/<?= $arResult['PROPERTIES']['SOTRUDNIK']['VALUE']; ?>/ipr/edit/<?= $arResult['ID']; ?>/', {width: 1600, cacheable: false})" ><?= Loc::getMessage('EDIT'); ?></a>
                                    <?php
                                } ?>
                            </div>
                        </div>
                        <?php
                    } ?>
                </div>
            </div>
        </div>
    </div>
    <div class="task-iframe-workarea task-iframe-workarea-own-padding ipr-iframe__content" id="tasks-content-outer">
        <div class="task-iframe-content">
            <?php
            } else {
                $isBitrix24Template = (SITE_TEMPLATE_ID == "bitrix24");
                $pagetitleFlexibleSpace = "lists-pagetitle-flexible-space";
                $pagetitleAlignRightContainer = "lists-align-right-container";
                if ($isBitrix24Template) {
                    $bodyClass = $APPLICATION->GetPageProperty("BodyClass");
                    $APPLICATION->SetPageProperty("BodyClass", "pagetitle-toolbar-field-view");
                    $this->SetViewTarget("inside_pagetitle");
                    $pagetitleFlexibleSpace = "";
                    $pagetitleAlignRightContainer = "";
                }
                elseif (!IsModuleInstalled("intranet")) {
                    $APPLICATION->SetAdditionalCSS("/bitrix/js/lists/css/intranet-common.css");
                } ?>
                <div class="pagetitle-container pagetitle-flexible-space <?= $pagetitleFlexibleSpace?>">

                </div>
                <div class="pagetitle-container pagetitle-align-right-container ipr__right <?= $pagetitleAlignRightContainer?>">
                    <?php
                    if (!empty($arResult['ACTIONS'])) { ?>
                        <?php
                        foreach ($arResult['ACTIONS'] as $action) { ?>
                            <?php
                            if (empty($arResult['ACTIONS_REQS']) || $action['CLASS'] == 'decline') { ?>
                                <form class="ipr-right__form" method="post" action="<?= $_SERVER['REQUEST_URI']; ?>" id="bp-action-<?= $action['ACTION_NAME']; ?>">
                                <input type="hidden" name="action_button_<?= $arResult['ID']; ?>"
                                       value="<?= $arResult['ID']; ?>">
                                <input type="hidden" name="bizprocId[]"
                                       value="<?= $action['DOCUMENT_STATE_ID']; ?>">
                                <input type="hidden" name="bizprocTemplate[]"
                                       value="<?= $action['BP_TEMPLATE']; ?>">
                                <input type="hidden" name="actionName[]" value="<?= $action['ACTION_NAME']; ?>">
                                <?php
                            } ?>
                            <?php
                            if ($action['CLASS'] == 'confirmaction') { ?>
                                <button class="ui-btn ui-btn-primary ipr-right__btn ipr-right__btn-success ipr-right__confirmaction <?= $action['CLASS']; ?>" type="button" onclick="<?= "BX.IPR.Detail." . $action['ONCLICK']?>"><?= Loc::getMessage('SEND_APPROVE'); ?></button>
                                <?php
                            } ?>
                            <?php
                            if ($action['CLASS'] == 'approve') { ?>
                                <button class="ui-btn ui-btn-primary ipr-right__btn ipr-right__btn-success ipr-right__approve <?= $action['CLASS']; ?>" type="button" onclick="<?php
                                echo(empty($arResult['ACTIONS_REQS']) || $action['CLASS'] == 'decline' ? "BX.IPR.Detail." . $action['ONCLICK'] : "BX.IPR.Detail.noreqs()"); ?>"><?= Loc::getMessage('APPROVE'); ?></button>
                                <?php
                            } ?>
                            <?php
                            if ($action['CLASS'] == 'finish' && $arResult['CURRENT_USER_CAN_COMPLETE_CARD']) { ?>
                                <button class="ui-btn ui-btn-primary ipr-right__btn ipr-right__btn-success ipr-right__complete <?= $action['CLASS']; ?>" type="button" onclick="<?php
                                echo(empty($arResult['ACTIONS_REQS']) || $action['CLASS'] == 'decline' ? "BX.IPR.Detail." . $action['ONCLICK'] : "BX.IPR.Detail.noreqs()"); ?>"><?= Loc::getMessage('FINISH'); ?></button>
                                <?php
                            } ?>
                            <?php
                            if ($action['CLASS'] == 'decline') { ?>
                                <button class="ui-btn ui-btn-light-border ipr-right__btn ipr-right__btn-light ipr-right__finalize <?= $action['CLASS']; ?>" type="button" onclick="<?php
                                echo(empty($arResult['ACTIONS_REQS']) || $action['CLASS'] == 'decline' ? "BX.IPR.Detail." . $action['ONCLICK'] : "BX.IPR.Detail.noreqs()"); ?>"><?= Loc::getMessage('FINALIZE'); ?></button>
                                <?php
                            } ?>
                            <?php
                            if (empty($arResult['ACTIONS_REQS']) || $action['CLASS'] == 'decline') { ?>
                                </form>
                                <?php
                            } ?>
                            <?php
                        } ?>
                        <?php
                    } ?>
                    <a href="/university/dashboard/" class="ui-btn ui-btn-light-border ipr-right__btn ipr-right__btn-light back"><?= Loc::getMessage('TO_LIST'); ?></a>
                    <?php
                    if (ComponentHelper::userCanDelete($arResult, $USER)) { ?>
                        <div class="ui-btn ui-btn-light-border ipr-right__btn ipr-right__btn-light ipr-right__btn-bg settings">
                            <div class="ipr-right__settings-block settings-block">
                                <?php
                                if ($arResult['CAN_EDIT']) { ?>
                                    <button class="ipr-right__delete delete ipr_delete" type="button"><?= Loc::getMessage('DELETE'); ?></button>
                                    <?php
                                } ?>
                                <?php
                                if ($arResult['CAN_EDIT'] && $arResult['PROPERTIES']['STATUS']['VALUE_XML_ID'] !== "FINISHED") { ?>
                                    <a class="ipr-right__edit edit" href="/company/personal/user/<?= $arResult['PROPERTIES']['SOTRUDNIK']['VALUE']; ?>/ipr/edit/<?= $arResult['ID']; ?>/<?php
                                    echo ($arResult["IS_IFRAME"] ? '?IFRAME=Y&IFRAME_TYPE=SLIDER' : "" ); ?>"><?= Loc::getMessage('EDIT'); ?></a>
                                    <?php
                                } ?>
                            </div>
                        </div>
                        <?php
                    } ?>
                </div>
                <?php
                if ($isBitrix24Template) {
                    $this->EndViewTarget();
                }
            }
            ?>
            <div id="bx-component-scope-<?= $arResult['ID']?>" class="task-form tasks">
                <?php
                if (!empty($arResult['COMPETENTIES']) && is_array($arResult['COMPETENTIES'])) { ?>
                    <div class="ipr-filter grid">
                        <div class="ipr-filter__counters">
                            <div class="ipr-filter__block">
                                <p class="ipr-filter__name ipr-filter__text"><?=Loc::getMessage("IPR_CABINET_ACTIONS_NAME")?>:</p>
                                <ul class="ipr-filter__list list">
                                    <li class="ipr-filter__item" title="<?=Loc::getMessage('HINT_NOT_RECEIVED')?>">
                                        <button class="ipr-filter__btn" data-filter-type="not-marked">
                                            <span class="ipr-filter__num ipr-filter__num-not">0</span>
                                            <p class="ipr-filter__text"><?=Loc::getMessage("ACTIONS_NOT_RECEIVED")?></p>
                                            <span class="ipr-filter__remove"></span>
                                        </button>
                                    </li>
                                    <li class="ipr-filter__item" title="<?=Loc::getMessage('HINT_OVERDUE')?>">
                                        <button class="ipr-filter__btn" data-filter-type="overdue">
                                            <span class="ipr-filter__num ipr-filter__num-overdue">0</span>
                                            <p class="ipr-filter__text"><?= Loc::getMessage('OVERDUE_FILTER'); ?></p>
                                            <span class="ipr-filter__remove"></span>
                                        </button>
                                    </li>
                                    <li class="ipr-filter__item" title="<?=Loc::getMessage('HINT_NO_COMPLETION_DATE')?>">
                                        <button class="ipr-filter__btn"  data-filter-type="without-date-to">
                                            <span class="ipr-filter__num ipr-filter__num-undated">0</span>
                                            <p class="ipr-filter__text"><?= Loc::getMessage('NO_DATE'); ?></p>
                                            <span class="ipr-filter__remove"></span>
                                        </button>
                                    </li>
                                    <li class="ipr-filter__item" title="<?=Loc::getMessage('HINT_THIS_WEEK')?>">
                                        <button class="ipr-filter__btn" data-filter-type="on-week">
                                            <span class="ipr-filter__num ipr-filter__num-week">0</span>
                                            <p class="ipr-filter__text"><?= Loc::getMessage('ON_WEEK'); ?></p>
                                            <span class="ipr-filter__remove"></span>
                                        </button>
                                    </li>
                                    <li class="ipr-filter__item" title="<?=Loc::getMessage('HINT_THIS_MONTH')?>">
                                        <button class="ipr-filter__btn"  data-filter-type="next-four-weeks">
                                            <span class="ipr-filter__num ipr-filter__num-month">0</span>
                                            <p class="ipr-filter__text"><?= Loc::getMessage('ON_MONTH') ?></p>
                                            <span class="ipr-filter__remove"></span>
                                        </button>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="ipr-filter__buttons <?= $pagetitleAlignRightContainer?>">
                            <?php
                            if (!empty($arResult['ACTIONS'])) { ?>
                                <?php
                                foreach ($arResult['ACTIONS'] as $action) { ?>
                                    <?php
                                    if (empty($arResult['ACTIONS_REQS']) || $action['CLASS'] == 'decline') { ?>
                                        <form class="ipr-right__form" method="post" action="<?= $_SERVER['REQUEST_URI']; ?>" id="bp-action-<?= $action['ACTION_NAME']; ?>">
                                        <input type="hidden" name="action_button_<?= $arResult['ID']; ?>"
                                               value="<?= $arResult['ID']; ?>">
                                        <input type="hidden" name="bizprocId[]"
                                               value="<?= $action['DOCUMENT_STATE_ID']; ?>">
                                        <input type="hidden" name="bizprocTemplate[]"
                                               value="<?= $action['BP_TEMPLATE']; ?>">
                                        <input type="hidden" name="actionName[]" value="<?= $action['ACTION_NAME']; ?>">
                                        <?php
                                    } ?>
                                    <?php
                                    if ($action['CLASS'] == 'confirmaction') { ?>
                                        <button class="ui-btn ui-btn-primary ipr-right__btn ipr-right__btn-success ipr-right__confirmaction <?= $action['CLASS']; ?>" type="button" onclick="<?="BX.IPR.Detail." . $action['ONCLICK']?>"><?= Loc::getMessage('SEND_APPROVE'); ?></button>
                                        <?php
                                    } ?>
                                    <?php
                                    if ($action['CLASS'] == 'approve') { ?>
                                        <button class="ui-btn ui-btn-primary ipr-right__btn ipr-right__btn-success ipr-right__approve <?= $action['CLASS']; ?>" type="button" onclick="<?php
                                        echo(empty($arResult['ACTIONS_REQS']) || $action['CLASS'] == 'decline' ? "BX.IPR.Detail." . $action['ONCLICK'] : "BX.IPR.Detail.noreqs()"); ?>"><?= Loc::getMessage('APPROVE'); ?></button>
                                        <?php
                                    } ?>
                                    <?php
                                    if ($action['CLASS'] == 'finish' && $arResult['CURRENT_USER_CAN_COMPLETE_CARD']) { ?>
                                        <button class="ui-btn ui-btn-primary ipr-right__btn ipr-right__btn-success ipr-right__complete <?= $action['CLASS']; ?>" type="button" onclick="<?php
                                        echo(empty($arResult['ACTIONS_REQS']) || $action['CLASS'] == 'decline' ? "BX.IPR.Detail." . $action['ONCLICK'] : "BX.IPR.Detail.noreqs()"); ?>"><?= Loc::getMessage('FINISH'); ?></button>
                                        <?php
                                    } ?>
                                    <?php
                                    if ($action['CLASS'] == 'decline') { ?>
                                        <button class="ui-btn ui-btn-light-border ipr-right__btn ipr-right__btn-light ipr-right__finalize <?= $action['CLASS']; ?>" type="button" onclick="<?php
                                        echo(empty($arResult['ACTIONS_REQS']) || $action['CLASS'] == 'decline' ? "BX.IPR.Detail." . $action['ONCLICK'] : "BX.IPR.Detail.noreqs()"); ?>"><?= Loc::getMessage('FINALIZE'); ?></button>
                                        <?php
                                    } ?>
                                    <?php
                                    if (empty($arResult['ACTIONS_REQS']) || $action['CLASS'] == 'decline') { ?>
                                        </form>
                                        <?php
                                    } ?>
                                    <?php
                                } ?>
                                <?php
                            } ?>
                            <a href="/university/dashboard/" class="ui-btn ui-btn-light-border ipr-right__btn ipr-right__btn-light back"><?= Loc::getMessage('TO_LIST'); ?></a>
                            <?php
                            if (ComponentHelper::userCanDelete($arResult, $USER)) { ?>
                                <div class="ui-btn ui-btn-light-border ipr-right__btn ipr-right__btn-light ipr-right__btn-bg settings">
                                    <div class="ipr-right__settings-block settings-block">
                                        <?php
                                        if ($arResult['CAN_EDIT']) { ?>
                                            <button class="ipr-right__delete delete ipr_delete" type="button"><?= Loc::getMessage('DELETE'); ?></button>
                                            <?php
                                        } ?>
                                        <?php
                                        if ($arResult['CAN_EDIT'] && $arResult['PROPERTIES']['STATUS']['VALUE_XML_ID'] !== "FINISHED") { ?>
                                            <a class="ipr-right__edit edit" href="/company/personal/user/<?= $arResult['PROPERTIES']['SOTRUDNIK']['VALUE']; ?>/ipr/edit/<?= $arResult['ID']; ?>/<?php
                                            echo ($arResult["IS_IFRAME"] ? '?IFRAME=Y&IFRAME_TYPE=SLIDER' : "" ); ?>"><?= Loc::getMessage('EDIT'); ?></a>
                                            <?php
                                        } ?>
                                    </div>
                                </div>
                                <?php
                            } ?>
                        </div>
                    </div>
                    <div class="ipr-content">
                        <div class="ipr-content__header">
                            <div class="ipr-slider">
                                <button class="ipr-slider__prev"></button>
                                <ul class="ipr-slider__list list">
                                    <?php
                                    foreach ($arResult['COMPETENTIES'] as $arCompetenty) {
                                        $showComp = isset($arResult['USER_COMP_LIST_SHOW'][$arCompetenty['PROPERTIES']['COMPETENCY']['VALUE']]) && $arResult['USER_COMP_LIST_SHOW'][$arCompetenty['PROPERTIES']['COMPETENCY']['VALUE']] === true ? true : false;
                                        ?>
                                        <?php
                                        $colorOfComp = getColorOfCompetency($arCompetenty);
                                        $statisticOfCompetency = getActionsStatistic($arCompetenty);
                                        ?>
                                        <li class="ipr-slider__item" data-comp="<?= $arCompetenty['PROPERTIES']['COMPETENCY']['VALUE']; ?>">
                                            <button class="ipr-slider__btn <?=($statisticOfCompetency['COUNT_UNMARKED_ACTIONS'] > 0 || $statisticOfCompetency['COUNT_WITHOUT_DATE_TO'] > 0) ? 'unchecked' : ''; ?>" title="<?= $arCompetenty['PROPERTIES']['COMPETENCY']['DESCRIPTION']; ?>" style="--icon-color: <?= $colorOfComp; ?>">
                                                <?php
                                                if($arCompetenty["STATUS"] == "COMPLETED") {?>
                                                    <span class="ipr-slider__name <?php
                                                    if (!empty($arCompetenty['ICON_CODE'])) echo 'fa'; ?> <?= $arCompetenty['ICON_CODE']; ?>"
                                                          style="border-color: <?=$arCompetenty['ICON_COLOR_1']?>"
                                                          data-num="<?= (int)$statisticOfCompetency['COUNT_UNMARKED_ACTIONS'] + (int)$statisticOfCompetency['COUNT_WITHOUT_DATE_TO'] ?>"
                                                    >
                                                             <?=empty($arCompetenty['ICON_CODE']) ? $arCompetenty["SHORT_NAME"] : ''?>
                                                        </span>
                                                    <?php
                                                } elseif ($arCompetenty["STATUS"] == "COMPLETED_AND_EVALUATED") {?>
                                                    <span class="ipr-slider__name <?php
                                                    if (!empty($arCompetenty['ICON_CODE'])) echo 'fa'; ?> <?= $arCompetenty['ICON_CODE']; ?>"
                                                          style="color: #FFF; border: solid 1px <?=$arCompetenty["ICON_COLOR_1"]?>; background: conic-gradient(from 180deg at 50% 50%, <?=$arCompetenty["ICON_COLOR_1"]?> 0deg, <?=$arCompetenty["ICON_COLOR_2"]?> 360deg);"
                                                          data-num="<?= (int)$statisticOfCompetency['COUNT_UNMARKED_ACTIONS'] + (int)$statisticOfCompetency['COUNT_WITHOUT_DATE_TO'] ?>"
                                                    >
                                                             <?=empty($arCompetenty['ICON_CODE']) ? $arCompetenty["SHORT_NAME"] : ''?>
                                                        </span>
                                                    <?php
                                                } else {?>
                                                    <span class="ipr-slider__name <?php
                                                    if (!empty($arCompetenty['ICON_CODE'])) echo 'fa'; ?> <?= $arCompetenty['ICON_CODE']; ?>"
                                                          data-num="<?= (int)$statisticOfCompetency['COUNT_UNMARKED_ACTIONS'] + (int)$statisticOfCompetency['COUNT_WITHOUT_DATE_TO'] ?>"
                                                    >
                                                             <?=empty($arCompetenty['ICON_CODE']) ? $arCompetenty["SHORT_NAME"] : ''?>
                                                        </span>
                                                    <?php
                                                }?>

                                                <span class="ipr-slider__title"><?= $arCompetenty['PROPERTIES']['COMPETENCY']['DESCRIPTION']; ?></span>
                                            </button>
                                        </li>

                                        <?php
                                    } ?>
                                </ul>
                                <button class="ipr-slider__next"></button>
                            </div>
                        </div>
                        <div class="ipr-content__middle grid">
                            <div class="ipr-competencies">
                                <ul class="ipr-competencies__list list">
                                    <?php
                                    foreach ($arResult['COMPETENTIES'] as $arCompetenty) {
                                        $showComp = isset($arResult['USER_COMP_LIST_SHOW'][$arCompetenty['PROPERTIES']['COMPETENCY']['VALUE']]) && $arResult['USER_COMP_LIST_SHOW'][$arCompetenty['PROPERTIES']['COMPETENCY']['VALUE']] === true ? true : false;
                                        $colorOfComp = getColorOfCompetency($arCompetenty);

                                        $statisticOfCompetency = getActionsStatistic($arCompetenty);

                                        ?>
                                        <li class="ipr-competencies__item" data-comp-id="<?= $arCompetenty['PROPERTIES']['COMPETENCY']['VALUE']; ?>">
                                            <div class="ipr-competencies__block" style="--icon-color: <?= $colorOfComp; ?>">
                                                <div class="ipr-competencies__block-left">
                                                    <?php
                                                    if ($arCompetenty["STATUS"] == "COMPLETED") { ?>
                                                        <span class="ipr-competencies__name icon <?php
                                                        if (!empty($arCompetenty['ICON_CODE'])) echo 'fa'; ?> <?= $arCompetenty['ICON_CODE']; ?>"
                                                              style="border-color: <?=$arCompetenty['ICON_COLOR_1']?>"
                                                        >
                                                              <?=empty($arCompetenty['ICON_CODE']) ? $arCompetenty["SHORT_NAME"] : ''?>
                                                        </span>
                                                        <?php
                                                    } elseif ($arCompetenty["STATUS"] == "COMPLETED_AND_EVALUATED") {?>
                                                        <span class="ipr-competencies__name icon <?php
                                                        if (!empty($arCompetenty['ICON_CODE'])) echo 'fa'; ?> <?= $arCompetenty['ICON_CODE']; ?>"
                                                              style="color: #FFF; border: solid 1px <?=$arCompetenty["ICON_COLOR_1"]?>; background: conic-gradient(from 180deg at 50% 50%, <?=$arCompetenty["ICON_COLOR_1"]?> 0deg, <?=$arCompetenty["ICON_COLOR_2"]?> 360deg);"
                                                        >
                                                             <?=empty($arCompetenty['ICON_CODE']) ? $arCompetenty["SHORT_NAME"] : ''?>
                                                        </span>
                                                        <?php
                                                    } else {?>
                                                        <span class="ipr-competencies__name icon <?php
                                                        if (!empty($arCompetenty['ICON_CODE'])) echo 'fa'; ?> <?= $arCompetenty['ICON_CODE']; ?>"
                                                        >
                                                             <?=empty($arCompetenty['ICON_CODE']) ? $arCompetenty["SHORT_NAME"] : ''?>
                                                        </span>
                                                        <?php
                                                    }?>
                                                    <p class="ipr-competencies__title"><?= $arCompetenty['PROPERTIES']['COMPETENCY']['DESCRIPTION']; ?></p>
                                                    <?php
                                                    if ($arCompetenty['PROPERTIES']['NEC']['VALUE_XML_ID'] == 'Y') { ?>
                                                        <p class="ipr-competencies__req">
                                                            <?= Loc::getMessage('REQ'); ?>
                                                        </p>
                                                        <?php
                                                    } ?>
                                                </div>
                                                <div class="ipr-competencies__block-right">
                                                    <?php
                                                    if ($statisticOfCompetency['COUNT_UNMARKED_ACTIONS'] > 0) { ?>
                                                        <div class="ipr-competencies__numblock">
                                                            <span class="ipr-competencies__num ipr-competencies__num-overdue unchecked"><?= $statisticOfCompetency['COUNT_UNMARKED_ACTIONS']; ?></span>
                                                            <p class="ipr__counters-text"><?= Loc::getMessage('OVERDUE'); ?></p>
                                                        </div>
                                                        <?php
                                                    } ?>
                                                    <?php
                                                    if($statisticOfCompetency["COUNT_WITHOUT_DATE_TO"] > 0){?>
                                                        <div class="ipr-competencies__numblock">
                                                            <span class="ipr-competencies__num ipr-competencies__num-undated unchecked"><?=$statisticOfCompetency["COUNT_WITHOUT_DATE_TO"]?></span>
                                                            <p class="ipr__counters-text"><?= Loc::getMessage('NO_DATE'); ?></p>
                                                        </div>
                                                        <?php
                                                    }?>
                                                </div>
                                            </div>
                                            <div class="ipr-competencies__wrap">
                                                <div class="ipr-competencies__container">
                                                    <div class="ipr-competencies__inner ipr-competencies__goals">
                                                        <p class="ipr-competencies__title ipr-competencies__goals-title"><?= Loc::getMessage("COMP_TARGET"); ?></p>
                                                        <div class="ipr-competencies__textarea"><?= (is_array($arCompetenty['PROPERTIES']['COMP_TARGET']['VALUE']) ? nl2br(Common::replaceAllLinksWithHtmlHref($arCompetenty['PROPERTIES']['COMP_TARGET']['VALUE']['TEXT'])) : "" ); ?></div>
                                                    </div>
                                                    <?php
                                                    $iblockId = CIBlock::GetList([],['CODE'=>'ipr_type_actions'])->Fetch()['ID'];
                                                    $actionTypes = \CIBlockElement::GetList([], [
                                                        'IBLOCK_ID' => $iblockId,
                                                        'ACTIVE' => 'Y'
                                                    ], false,false,[
                                                        'ID',
                                                        'NAME',
                                                        'PROPERTY_PROMPT',
                                                        'PROPERTY_HEADER_PROMO',
                                                        'PROPERTY_BUTTON_TEXT',
                                                        'PROPERTY_TEMPLATE_CODE',
                                                    ]);
                                                    $actionTypesInfo=[];
                                                    while ($actionTypeInfo = $actionTypes->Fetch()) {
                                                        $actionTypesInfo[] = $actionTypeInfo;
                                                    }
                                                    $actionTypesInfo = array_column($actionTypesInfo,null,'PROPERTY_TEMPLATE_CODE_VALUE');
                                                    $actionsKeys = array_keys($arCompetenty['ACTIONS']);
                                                    if (!empty($actionsKeys)) {
                                                        ?>
                                                        <div class="ipr-competencies__inner ipr-competencies__actions">
                                                            <p class="ipr-competencies__title ipr-competencies__actions-title"><?= Loc::getMessage('ACTIONS'); ?></p>
                                                            <?php
                                                            foreach ($actionTypesInfo as $typeName => $typeInfo) {
                                                                if (in_array($typeName, $actionsKeys) && !empty($arCompetenty['ACTIONS'][$typeName]) && !empty($arCompetenty['ACTIONS'][$typeName]) && is_array($arCompetenty['ACTIONS'][$typeName])) {
                                                                    $APPLICATION->IncludeComponent(
                                                                        "ithive:ipr.action",
                                                                        $typeInfo['PROPERTY_TEMPLATE_CODE_VALUE'],
                                                                        Array(
                                                                            "COMPETENCY" => $arCompetenty,
                                                                            "ACTION_TYPE_INFO" => $typeInfo,
                                                                            "CAN_EDIT" => $arResult['CAN_EDIT'],
                                                                            "VIEW" => 'detail',
                                                                            "STATUS" => $arResult['STATUS'],
                                                                            "USER_IPR" => $arResult["PROPERTIES"]["SOTRUDNIK"]["VALUE"],
                                                                            "CAN_EDIT_ACTION_DEADLINE_DATE" => $arResult["CAN_EDIT_ACTION_DEADLINE_DATE"]
                                                                        )
                                                                    );
                                                                }
                                                                if ($typeName =='task' && !in_array('task', $actionsKeys) && !empty($arCompetenty['ACTIONS']['project']) && is_array($arCompetenty['ACTIONS']['project'])) {
                                                                    $APPLICATION->IncludeComponent(
                                                                        "ithive:ipr.action",
                                                                        $typeInfo['PROPERTY_TEMPLATE_CODE_VALUE'],
                                                                        Array(
                                                                            "COMPETENCY" => $arCompetenty,
                                                                            "ACTION_TYPE_INFO" => $typeInfo,
                                                                            "CAN_EDIT" => $arResult['CAN_EDIT'],
                                                                            "VIEW" => 'detail',
                                                                            "STATUS" => $arResult['STATUS'],
                                                                        )
                                                                    );
                                                                }
                                                            } ?>
                                                        </div>
                                                        <?php
                                                    } ?>
                                                </div>
                                            </div>
                                        </li>
                                        <?php
                                    } ?>

                                </ul>
                            </div>
                            <div class="ipr-sidebar">
                                <table class="ipr-sidebar__table">
                                    <tbody class="ipr-sidebar__body">
                                    <tr class="ipr-sidebar__row">

                                        <?php
                                        if ($arResult['STATUS'] == 'WORK') { ?>
                                            <td class="ipr-sidebar__col ipr-sidebar__status_date" colspan="2"><?= Loc::getMessage('WORK'); ?> <?=$arResult['PROPERTIES']['START_FACT']['VALUE']; ?></td>
                                            <?php
                                        }  else { ?>
                                            <td class="ipr-sidebar__col ipr-sidebar__status_date" colspan="2"><?= $arResult['PROPERTIES']['STATUS']['VALUE']; ?></td>
                                            <?php
                                        } ?>
                                    </tr>
                                    <tr class="ipr-sidebar__row">
                                        <td class="ipr-sidebar__col">
                                            <span class="ipr-sidebar__col-txt"><?= Loc::getMessage('SOTRUDNIK'); ?>:</span>
                                        </td>
                                        <td class="ipr-sidebar__col ipr-sidebar__employee">
                                            <?php
                                            if(is_array($arResult['USER']) && !isset($arResult['USER']['ID'])) {?>
                                                <a href="#">
                                                    <?=Loc::getMessage('NOT_USER')?>
                                                </a>
                                            <?} else {
                                                ?>
                                                <a href="/company/personal/user/<?= $arResult['USER']['ID']; ?>/">
                                                    <?= $arResult['USER']['NAME'] . ' ' . $arResult['USER']['LAST_NAME']; ?>
                                                </a>
                                            <?php }?>
                                        </td>
                                    </tr>
                                    <tr class="ipr-sidebar__row">
                                        <td class="ipr-sidebar__col">
                                            <span class="ipr-sidebar__col-txt"><?= Loc::getMessage('POSITION'); ?>:</span>
                                        </td>
                                        <td class="ipr-sidebar__col ipr-sidebar__position">
                                            <span class="ipr-sidebar__col-txt"><?= $arResult['USER']['WORK_POSITION']; ?></span>
                                        </td>
                                    </tr>
                                    <?php
                                    if ($arResult['PROPERTIES']['TARGET_FUNCTION']['VALUE']): ?>
                                        <tr class="ipr-sidebar__row">
                                            <td class="ipr-sidebar__col">
                                                <span class="ipr-sidebar__col-txt"><?= Loc::getMessage('TARGET_FUNCTION'); ?>:</span>
                                            </td>
                                            <td class="ipr-sidebar__col ipr-sidebar__position">
                                                <span class="ipr-sidebar__col-txt"><?= $arResult['PROPERTIES']['TARGET_FUNCTION']['VALUE']; ?></span>
                                            </td>
                                        </tr>
                                    <?php
                                    endif; ?>
                                    <?php
                                    if (!empty($arResult['PROPERTIES']['TARGET_POSITION']['DESCRIPTION'])) { ?>
                                        <tr class="ipr-sidebar__row">
                                            <td class="ipr-sidebar__col">
                                                <span class="ipr-sidebar__col-txt"><?= Loc::getMessage('TARGET_POSITION'); ?>:</span>
                                            </td>
                                            <td class="ipr-sidebar__col ipr-sidebar__goal">
                                                <span class="ipr-sidebar__col-txt"><?= $arResult['PROPERTIES']['TARGET_POSITION']['DESCRIPTION']; ?></span>
                                            </td>
                                        </tr>
                                        <?php
                                    } ?>
                                    <input id="input_target_position" name="target_position" style="display: none" value="<?=$arResult['PROPERTIES']['TARGET_POSITION']["VALUE"]?>">
                                    <input id="input_target_function" name="target_function" style="display: none" value="<?=$arResult['PROPERTIES']['TARGET_FUNCTION']["VALUE"]?>">
                                    <tr class="ipr-sidebar__row">
                                        <td class="ipr-sidebar__col"><span class="ipr-sidebar__col-txt"><?= Loc::getMessage('IPR_RUK'); ?>:</span></td>
                                        <td class="ipr-sidebar__col ipr-sidebar__head">
                                            <?php
                                            if(is_array($arResult['CUR_MANAGER']) && !isset($arResult['CUR_MANAGER']['ID'])) {
                                                $curManager = '<a href="#" id="label-selector-manager" for="selector-manager">'.Loc::getMessage('NOT_USER').'</a>';
                                            } else {
                                                $curManager = '<a href="/company/personal/user/'.$arResult['CUR_MANAGER']['ID'].'/" id="label-selector-manager" for="selector-manager">'.$arResult['CUR_MANAGER']['NAME'] . ' ' . $arResult['CUR_MANAGER']['LAST_NAME'].'</a>';
                                            }
                                            ?>
                                            <? if ((in_array(Option::get("ithive.ipr", "ipr_group"), $arCurrentUserGroups) || $USER->IsAdmin() || $arResult['CUR_MANAGER']['ID'] === $USER->GetId()) &&
                                                $arResult['PROPERTIES']['STATUS']['VALUE_XML_ID'] !== "FINISHED") { ?>
                                                <input id="selector-manager" value="<?= $arResult['CUR_MANAGER']['ID']; ?>" name="ipr[manager]" hidden>
                                                <?=$curManager?>
                                                <button type="button" onclick="BX.IPR.Detail.selectManager(this, <?=$arResult['USER']['ID']?>);" id="button-select-manager"><?= Loc::getMessage("CHANGE_MANAGER"); ?></button>
                                            <? } else {
                                                echo $curManager;
                                            } ?>
                                    </tr>
                                    <tr class="ipr-sidebar__row">
                                        <td class="ipr-sidebar__col"><span
                                                    class="ipr-sidebar__col-txt"><?= Loc ::getMessage(
                                                    'IPR_OBSERVERS'
                                                ); ?>:</span></td>
                                        <td class="ipr-sidebar__col ipr-sidebar__head">
                                            <?php
                                            ?>
                                            <input id="selector-observers"
                                                   value='<?= $arResult["SELECTED_OBSERVERS_JS"] ?>'
                                                   name="ipr[observer]" hidden>
                                            <a
                                                    id="label-selector-observers"
                                                    for="selector-observers"></a>
                                            <?php
                                            if (($arResult['CAN_EDIT']) && ((int)$USER->GetID() !== $arResult['PROPERTIES']['SOTRUDNIK']['VALUE'])) { ?>
                                                <button type="button"
                                                        id="button-select-observers"><?= Loc ::getMessage(
                                                        "CHANGE_OBSERVERS"
                                                    ); ?></button>
                                                <?php
                                            } ?>
                                        </td>
                                    </tr>
                                    <tr class="ipr-sidebar__row">
                                        <td class="ipr-sidebar__col">
                                            <span class="ipr-sidebr__col-txt"><?= Loc::getMessage('STATUS'); ?>:</span>
                                        </td>
                                        <td class="ipr-sidebar__col ipr-sidebar__status <?= $arResult['PROPERTIES']['STATUS']['VALUE_XML_ID']; ?>">
                                            <span class="ipr-sidebar__col-txt"><?= $arResult['PROPERTIES']['STATUS']['VALUE']; ?></span>
                                        </td>
                                    </tr>
                                    <tr class="ipr-sidebar__row">
                                        <td class="ipr-sidebar__col">
                                            <span class="ipr-sidebar__col-txt"><?= Loc::getMessage('DATE_CREATE'); ?>:</span>
                                        </td>
                                        <td class="ipr-sidebar__col ipr-sidebar__created">
                                            <span class="ipr-sidebar__col-txt"><?=mb_substr($arResult['DATE_CREATE'], 0, 16)?></span>
                                            <input type="hidden" name="program_date_created" id="program_date_created" value="<?=mb_substr($arResult['DATE_CREATE'], 0, 10)?>">
                                        </td>
                                    </tr>
                                    <?php
                                    if ($arResult['PROPERTIES']['TYPE']['VALUE_XML_ID'] == "PIS") {
                                        $period = $arResult['PROPERTIES']['PERIOD_PIS']['VALUE'];
                                    } else {
                                        $period = $arResult['PROPERTIES']['PERIOD']['VALUE'];
                                    }
                                    ?>
                                    <tr class="ipr-sidebar__row">
                                        <td class="ipr-sidebar__col"><span class="ipr-sidebar__col-txt"><?= Loc::getMessage('PERIOD'); ?>:</span></td>
                                        <td class="ipr-sidebar__col ipr-sidebar__period">
                                            <?php
                                            if ((in_array(Option::get("ithive.ipr", "ipr_group"), $arCurrentUserGroups) || $USER->IsAdmin() || $arResult['CUR_MANAGER']['ID'] === $USER->GetId()) &&
                                                $arResult['STATUS'] !== "FINISHED") { ?>
                                                <select name="ipr[PERIOD]" id="ipr-period" class="form-control">
                                                    <?php
                                                    foreach ($arResult['PERIODS'] as $arPeriod) {?>
                                                        <option value="<?= $arPeriod['ID'];?>"
                                                                data-period="<?= $arPeriod['XML_ID'];?>"<?=($arPeriod['ID'] == $arResult['PROPERTIES'][$arResult['CODE_DEADLINE_PERIOD_PROPERTY']]['VALUE_ENUM_ID'] ? " selected" : "");?>>
                                                            <?= $arPeriod['VALUE'];?>
                                                        </option>
                                                        <?php
                                                    }
                                                    ?>
                                                </select>
                                                <?php
                                            } else { ?>
                                                <?= $period;?>
                                                <?php
                                            }?>
                                        </td>
                                    </tr>
                                    <tr class="ipr-sidebar__row">
                                        <td class="ipr-sidebar__col"><span class="ipr-sidebar__col-txt"><?= Loc::getMessage('FINISH_DATE'); ?>:</span></td>
                                        <td class="ipr-sidebar__col ipr-sidebar__plan">
                                            <span id="finish_date"><?= $arResult['PROPERTIES']['FINISH_DATE']['VALUE'];?></span>
                                            <input type="hidden" name="ipr[FINISH_DATE]" id="ipr_finish_date" value="<?= $arResult['PROPERTIES']['FINISH_DATE']['VALUE']; ?>">
                                        </td>
                                    </tr>
                                    <?php
                                    if ($arResult['STATUS'] == "FINISHED") {?>
                                        <tr class="ipr-sidebar__row">
                                            <td class="ipr-sidebar__col"><span class="ipr-sidebar__col-txt"><?= Loc::getMessage('FACT_FINISH_DATE'); ?>:</span></td>
                                            <td class="ipr-sidebar__col ipr-sidebar__plan">
                                                <span><?= mb_substr($arResult['PROPERTIES']['FINISH_FACT']['VALUE'], 0, 16);?></span>
                                            </td>
                                        </tr>
                                        <?php
                                    }?>
                                    <tr class="ipr-sidebar__row">
                                        <td class="ipr-sidebar__col">
                                            <span class="ipr-sidebar__col-txt"><?= Loc::getMessage('NUMBER_OF_RATINGS'); ?>:</span>
                                        </td>
                                        <td class="ipr-sidebar__col ipr-sidebar__evaluations">
                                            <p class="ipr-sidebar__text" data-user="<?= $arResult['USER']['ID']; ?>" data-ipr="<?= $arResult['ID']; ?>">
                                                    <span class="ipr-sidebar__num ipr-sidebar__num-employee <?=($iprPoints['highlight']['employee'] ? 'unchecked' : '')?>">
                                                        <?=$iprPoints['total']['employee'];?>
                                                    </span>
                                                <?= Loc::getMessage('SOTRUDNIK'); ?>
                                            </p>
                                            <p class="ipr-sidebar__text" data-user="<?= $arResult['USER']['ID']; ?>" data-ipr="<?= $arResult['ID']; ?>">
                                                <span class="ipr-sidebar__num ipr-sidebar__num-head <?=($iprPoints['highlight']['head'] ? 'unchecked' : '')?>"><?=$iprPoints['total']['head'];?></span>
                                                <?= Loc::getMessage('IPR_RUK'); ?>
                                            </p>
                                        </td>
                                    </tr>
                                    <tr class="ipr-sidebar__row">
                                        <td class="ipr-sidebar__col">
                                            <span class="ipr-sidebar__col-txt"><?= Loc::getMessage('ACTIONS'); ?>:</span>
                                        </td>
                                        <td class="ipr-sidebar__col">
                                            <div class="ipr-sidebar__actions">
                                                <div class="ipr-sidebar__progress" style="--precent: <?= ($iprPercent > 0 ? round($iprPercent, 1, PHP_ROUND_HALF_UP) : "0"); ?>%" data-precent="<?= ($iprPercent > 0 ? round($iprPercent, 1, PHP_ROUND_HALF_UP) : "0"); ?>"></div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="ipr-sidebar__row">
                                        <td class="ipr-sidebar__col">
                                            <span class="ipr-sidebar__col-txt"><?= Loc::getMessage('IPR_CABINET_ACTIONS_6_MONTH'); ?></span>
                                        </td>
                                        <td class="ipr-sidebar__col ipr-sidebar__activity">
                                            <?php
                                            if ($arResult['PROPERTIES']['STATUS']['VALUE_XML_ID'] == "NEW") { ?>
                                                <br><span style="color: #e6e6e6;"><?=Loc::getMessage('IPR_CABINET_IPR_NEW');?></span>
                                                <?php
                                            } else { ?>
                                            <table class="ipr-sidebar__stage">
                                                <tbody>
                                                <?php
                                                $counter = 0;
                                                if (is_array($iprRanges)) {
                                                foreach ($iprRanges as $key => $arMonth) {
                                                $counter++;
                                                if ($counter > 6) {
                                                    break;
                                                }?>
                                                <tr>
                                                    <td class="ipr-sidebar__month"><?=Loc::getMessage('IPR_CABINET_MONTH_'.$key);?></td>
                                                    <td>
                                                        <table>
                                                            <tbody>
                                                            <tr>
                                                                <?php
                                                                foreach ($arMonth as $week => $arWeek) {?>
                                                                    <td class="ipr-sidebar__part ipr-sidebar__part-<?=$arWeek['STATUS'];?>" <?php
                                                                    if ($arWeek['STATUS'] > 1) { ?> onclick="BX.IPR.Detail.showActions('<?=$key;?>-<?=$week;?>-<?=$arResult['ID'];?>');"<?php
                                                                    } ?>>
                                                                        <div class="week-shadow"><div id="week-center-<?=$key;?>-<?=$week;?>-<?=$arResult['ID'];?>" class="week-center"></div></div>
                                                                        <?php
                                                                        if (!empty($arWeek['ACTIVITIES'])) { ?>
                                                                            <div id="week-<?=$key;?>-<?=$week;?>-<?=$arResult['ID'];?>" style="display: none;">
                                                                                <div class="act-list-title"><?=$arWeek['FROM'];?> - <?=$arWeek['TO'];?></div>
                                                                                <?php
                                                                                ksort($arWeek['ACTIVITIES']);
                                                                                foreach ($arWeek['ACTIVITIES'] as $day => $arDay) {
                                                                                    foreach ($arDay as $arActivity) {
                                                                                        ?>
                                                                                        <div class="act-list-row">
                                                                                            <span class="act-list-marker week-status-<?=$arActivity['ACTION_STATUS'];?>"></span>
                                                                                            <span class="act-list-date"><?=$day;?></span>
                                                                                            <?=Loc::getMessage('IPR_CABINET_ACTIONS_' . $arActivity['ACTION_TYPE']);?>
                                                                                            <?php
                                                                                            if ($arActivity['ACTION_TYPE'] == "CREATED" || $arActivity['ACTION_TYPE'] == "CLOSED") {
                                                                                                if ($arActivity['PROPERTIES']['TYPE']['VALUE_XML_ID'] == 'events') {
                                                                                                    $href = "/calendar/?EVENT_ID=" . $arActivity['PROPERTIES']['EVENT_ID']['VALUE'];
                                                                                                } else {
                                                                                                    $href = $arActivity['INFO']['URL'];
                                                                                                }
                                                                                                if (!empty($arActivity['INFO']['NAME'])) {
                                                                                                    echo ': ' . '<a target="_blank" href="' . $href . '">' . $arActivity['INFO']['NAME'] . '</a>';
                                                                                                } else {
                                                                                                    echo ': ' . '<a target="_blank" href="' . $href . '">' . $arActivity['INFO']['TITLE'] . '</a>';
                                                                                                }
                                                                                            }
                                                                                            ?>
                                                                                        </div>
                                                                                        <?php
                                                                                    }
                                                                                }
                                                                                ?>
                                                                            </div>
                                                                            <?php
                                                                        } ?>
                                                                    </td>
                                                                    <?php
                                                                }?>
                                                            </tr>
                                                </tr>
                                                </tbody>
                                            </table>
                                        </td>
                                        <?php
                                        } ?>
                                        <?php
                                        }?>
                                    </tbody>
                                </table>
                                <?php
                                }?>
                                </td>
                                </tr>
                                <tr class="ipr-sidebar__row">
                                    <td class="ipr-sidebar__col">
                                        <span class="ipr-sidebar__col-txt"><?= Loc::getMessage('NEXT_PROG'); ?>:</span>
                                    </td>
                                    <td class="ipr-sidebar__col ipr-sidebar__program">
                                                <span class="ipr-sidebar__col-txt" id="next-development-template-text">
                                                    <?=$arResult["NEXT_DEVELOPMENT_TEMPLATE_TEXT"]?>
                                                </span>
                                        <?php
                                        if ((in_array(Option::get("ithive.ipr", "ipr_group"), $arCurrentUserGroups)  || $USER->IsAdmin() || $arResult['CUR_MANAGER']['ID'] === $USER->GetId()) &&
                                            $arResult['STATUS'] !== "FINISHED") { ?>
                                            <div class="ipr-sidebar__program-btn">
                                                <a id="change-next-program-template">
                                                    <?= Loc::getMessage("CHANGE_PROG"); ?>
                                                </a>
                                            </div>
                                            <?php
                                        } ?>
                                    </td>
                                    <input id="input_next_template_development" name="next_template_development" style="display: none" value="<?=$arResult["PROPERTIES"]["NEXT_TEMPLATE_DEVELOPMENT"]["VALUE"]?>">
                                </tr>
                                </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="ipr-content__bottom">
                            <div class="ipr-content__tabs">
                                <button class="ipr-content__btn opened" id="task-switcher" data-id="comments-block"><?= Loc::getMessage('IPR_COMMENTS'); ?></button>
                                <button class="ipr-content__btn" id="log-switcher" data-id="log-block"><?= Loc::getMessage('IPR_HIST'); ?></button>
                                <?php
                                if ($arResult['STATUS'] == "WORK" || $arResult['STATUS'] == "SOGL_RES" || $arResult['STATUS'] == "FINISHED") { ?>
                                    <button class="ipr-content__btn <?=($isHighlightPoints ? 'check' : '')?>" id="grade-switcher" data-id="grade-block" data-count="<?=$iprCountPoints ?>"><?= Loc::getMessage('IPR_POINTS'); ?></button>
                                    <?php
                                } ?>
                            </div>
                            <div class="ipr-content__block ipr-content__comments fadeIn" id="comments-block">
                                <?php
                                $APPLICATION->IncludeComponent(
                                    "bitrix:forum.comments",
                                    "bitrix24",
                                    array(
                                        "FORUM_ID" => \COption::GetOptionString("ithive.ipr", "ipr_forum"),
                                        "ENTITY_TYPE" => "PR",
                                        "ENTITY_ID" => $arParams['ELEMENT_ID'],
                                        "ENTITY_XML_ID" => "VG_".$arParams['ELEMENT_ID'],
                                        "URL_TEMPLATES_PROFILE_VIEW" => "/company/personal/user/#USER_ID#/",
                                        "CACHE_TYPE" => 'auto',
                                        "CACHE_TIME" => 3600,
                                        "IMAGE_HTML_SIZE" => 400,
                                        "MESSAGES_PER_PAGE" => 10,
                                        "PAGE_NAVIGATION_TEMPLATE" => "arrows",
                                        "EDITOR_CODE_DEFAULT" => "N",
                                        "SHOW_MODERATION" => "N",
                                        "SHOW_AVATAR" => "Y",
                                        "SHOW_RATING" => "Y",
                                        "SHOW_MINIMIZED" => "Y",
                                        "USE_CAPTCHA" => "N",
                                        "PREORDER" => "N",
                                        "SHOW_LINK_TO_FORUM" => "N",
                                        "SHOW_SUBSCRIBE" => "N",
                                        "FILES_COUNT" => 10,
                                        "SHOW_WYSIWYG_EDITOR" => "Y",
                                        "BIND_VIEWER" => "N",
                                        "AUTOSAVE" => true,
                                        "PERMISSION" => "U",
                                        "NAME_TEMPLATE" => "#NAME# #LAST_NAME#",
                                        "MESSAGE_COUNT" => 3,
                                        "PUBLIC_MODE" => "",
                                        "ALLOW_MENTION" => "Y",
                                        "USER_FIELDS_SETTINGS" => array()
                                    ),
                                    false,
                                    array("HIDE_ICONS" => "Y")
                                ); ?>
                            </div>
                            <div class="ipr-content__block ipr-content__log fadeOut" id="log-block">
                                <table id="ipr-content__log-table" class="ipr-content__log-table">
                                    <colgroup>
                                        <col class="ipr-content__log-date">
                                        <col class="ipr-content__log-author">
                                        <col class="ipr-content__log-where">
                                        <col class="ipr-content__log-what">
                                    </colgroup>
                                    <tbody>
                                    <tr>
                                        <th class="ipr-content__log-date"><?= Loc::getMessage('IPR_HIST_DATE'); ?></th>
                                        <th class="ipr-content__log-author"><?= Loc::getMessage('IPR_HIST_AUTHOR'); ?></th>
                                        <th class="ipr-content__log-where"><?= Loc::getMessage('IPR_HIST_WHAT'); ?></th>
                                        <th class="ipr-content__log-what"><?= Loc::getMessage('IPR_HIST_CHANGES'); ?></th>
                                    </tr>
                                    <?php
                                    foreach ($arResult['HISTORY'] as $arEvent) { ?>
                                        <tr>
                                            <td class="ipr-content__log-date">
                                                <span class="ipr-content__log-date"><?php
                                                    echo ( is_object($arEvent['CREATED']) ? $arEvent['CREATED']->toString() : "" ); ?></span>
                                            </td>
                                            <td class="ipr-content__log-author">
                                                <a class="ipr-content__log-author" target="_top" target="_blank" href="/company/personal/user/<?=$arEvent['ID_USER']; ?>/">
                                                    <?php
                                                    if (empty($arAuthor[$arEvent['ID_USER']])) {
                                                        $arAuthor[$arEvent['ID_USER']] = CUser::GetByID($arEvent['ID_USER'])->Fetch();
                                                    }
                                                    echo $arAuthor[$arEvent['ID_USER']]['NAME']." ".$arAuthor[$arEvent['ID_USER']]['LAST_NAME']; ?></a>
                                            </td>
                                            <td class="ipr-content__log-where">
                                                <span class="ipr-content__log-where">
                                                    <?php
                                                    echo (!empty($arEvent['NOTE']) ? $arEvent['NOTE'] : $arEvent['PROP']);
                                                    ?>
                                                </span>
                                            </td>
                                            <td class="ipr-content__log-what">
                                                <span class="ipr-content__log-what"><?php
                                                    echo ( !empty($arEvent['BEFORE']) ? $arEvent['BEFORE']." -> " : "" ).( !empty($arEvent['AFTER']) ? $arEvent['AFTER'] : "" ); ?></span>
                                            </td>
                                        </tr>
                                        <?php
                                    } ?>
                                    </tbody>
                                </table>
                            </div>
                            <?php
                            if ($arResult['STATUS'] == "WORK" || $arResult['STATUS'] == "SOGL_RES" || $arResult['STATUS'] == "FINISHED") { ?>
                                <div class="ipr-content__block ipr-content__grade fadeOut" id="grade-block">
                                    <ul class="ipr-grades__list list">
                                        <?php
                                        foreach ($arResult['COMPETENTIES'] as $arCompetenty) {
                                            $colorOfComp = getColorOfCompetency($arCompetenty);
                                            $statisticOfCompetency = getActionsStatistic($arCompetenty);

                                            $arCompetencePoints = [];
                                            $countUserPoints = $iprPoints['items'][$arCompetenty['ID']]['employee'] ? 1 : 0;
                                            $countManagerPoints = $iprPoints['items'][$arCompetenty['ID']]['head'] ? 1 : 0;;
                                            $dbPoints = \CIBlockElement::GetList([], ['IBLOCK_CODE' => 'ipr_points', 'PROPERTY_COMP_ID' => $arCompetenty['ID']]);
                                            while ($dbPoint = $dbPoints->GetNextElement()) {
                                                $arPoints = $dbPoint->GetFields();
                                                $arPoints['PROPERTIES'] = $dbPoint->GetProperties();
                                                $arCompetencePoints[] = $arPoints;
                                            }
                                            ?>
                                            <li class="ipr-grades__item" data-grade-id="<?= $arCompetenty['PROPERTIES']['COMPETENCY']['VALUE']; ?>">
                                                <div class="ipr-grades__block" style="--icon-color: <?= $colorOfComp; ?>">
                                                    <div class="ipr-grades__block-left">
                                                        <?php
                                                        if($arCompetenty["STATUS"] == "COMPLETED") {?>
                                                            <span class="ipr-grades__name icon <?php
                                                            if (!empty($arCompetenty['ICON_CODE'])) echo 'fa'; ?> <?= $arCompetenty['ICON_CODE']; ?>"
                                                                  style="border-color: <?=$arCompetenty['ICON_COLOR_1']?>"
                                                                  data-num="<?= $statisticOfCompetency['COUNT_UNMARKED_ACTIONS']; ?>"
                                                            >
                                                             <?=empty($arCompetenty['ICON_CODE']) ? $arCompetenty["SHORT_NAME"] : ''?>
                                                        </span>
                                                            <?php
                                                        } elseif ($arCompetenty["STATUS"] == "COMPLETED_AND_EVALUATED") {?>
                                                            <span class="ipr-grades__name icon <?php
                                                            if (!empty($arCompetenty['ICON_CODE'])) echo 'fa'; ?> <?= $arCompetenty['ICON_CODE']; ?>"
                                                                  style="color: #FFF; border: solid 1px <?=$arCompetenty["ICON_COLOR_1"]?>; background: conic-gradient(from 180deg at 50% 50%, <?=$arCompetenty["ICON_COLOR_1"]?> 0deg, <?=$arCompetenty["ICON_COLOR_2"]?> 360deg);"
                                                                  data-num="<?= $statisticOfCompetency['COUNT_UNMARKED_ACTIONS']; ?>"
                                                            >
                                                             <?=empty($arCompetenty['ICON_CODE']) ? $arCompetenty["SHORT_NAME"] : ''?>
                                                        </span>
                                                            <?php
                                                        } else {?>
                                                            <span class="ipr-grades__name icon <?php
                                                            if (!empty($arCompetenty['ICON_CODE'])) echo 'fa'; ?> <?= $arCompetenty['ICON_CODE']; ?>"
                                                                  data-num="<?= $statisticOfCompetency['COUNT_UNMARKED_ACTIONS']; ?>"
                                                            >
                                                             <?=empty($arCompetenty['ICON_CODE']) ? $arCompetenty["SHORT_NAME"] : ''?>
                                                        </span>
                                                            <?php
                                                        }?>

                                                        <p class="ipr-grades__title"><?= $arCompetenty['PROPERTIES']['COMPETENCY']['DESCRIPTION']; ?></p>
                                                        <?php
                                                        if ($arCompetenty['PROPERTIES']['NEC']['VALUE_XML_ID'] == 'Y') { ?>
                                                            <p class="ipr-grades__req">
                                                                <?= Loc::getMessage('REQ'); ?>
                                                            </p>
                                                            <?php
                                                        } ?>
                                                    </div>
                                                    <div class="ipr-grades__block-right">
                                                        <?php
                                                        if($countUserPoints > 0) {?>
                                                            <div class="ipr-grades__numblock">
                                                                <span class="ipr-grades__num unchecked"><?=$countUserPoints?></span>
                                                                <p class="ipr__counters-text"><?= Loc::getMessage('SOTRUDNIK'); ?></p>
                                                            </div>
                                                            <?php
                                                        }?>
                                                        <?php
                                                        if($countManagerPoints > 0) {?>
                                                            <div class="ipr-grades__numblock">
                                                                <span class="ipr-grades__num unchecked"><?=$countManagerPoints?></span>
                                                                <p class="ipr__counters-text"><?= Loc::getMessage('IPR_RUK'); ?></p>
                                                            </div>
                                                            <?php
                                                        }?>
                                                    </div>
                                                </div>
                                                <div class="ipr-grades__wrap">
                                                    <div class="ipr-grades__inner grid">
                                                        <div class="ipr-grades__inner-block ipr-grades__inner-employee">
                                                            <p class="ipr-grades__inner-text"><?= Loc::getMessage('SOTRUDNIK'); ?></p>
                                                            <table class="ipr-grades__table">
                                                                <thead>
                                                                <tr>
                                                                    <th class="ipr-grades__log ipr-grades__log-date"><?= Loc::getMessage('IPR_POINTS_DATE'); ?></th>
                                                                    <th class="ipr-grades__log ipr-grades__log-level"><?= Loc::getMessage('IPR_POINTS_POINT'); ?></th>
                                                                    <th class="ipr-grades__log ipr-grades__log-com"><?= Loc::getMessage('IPR_POINTS_COMMENT'); ?></th>
                                                                </tr>
                                                                </thead>
                                                                <tbody id="points-list-user-<?=$arCompetenty['ID'];?>-table">
                                                                <?php

                                                                if(count($arCompetencePoints) == 0) {?>
                                                                    <tr class="empty-tr-grades">
                                                                        <td class="ipr-grades__log ipr-grades__log-date ipr-grades__log-empty"></td>
                                                                        <td class="ipr-grades__log ipr-grades__log-level ipr-grades__log-empty"></td>
                                                                        <td class="ipr-grades__log ipr-grades__log-com ipr-grades__log-empty"></td>
                                                                    </tr>
                                                                    <?php
                                                                }
                                                                foreach ($arCompetencePoints as $arPoint) {
                                                                    ?>
                                                                    <?php if (!empty($arPoint['PROPERTIES']['SOTR_POINT']['VALUE'])) : ?>
                                                                        <tr class="ipr-grades__row" id="iprpoint-<?= $arPoint['ID']; ?>">
                                                                            <td class="ipr-grades__log ipr-grades__log-date"><?= $arPoint['DATE_CREATE']; ?></td>
                                                                            <td class="ipr-grades__log ipr-grades__log-level"><span><?= $arPoint['PROPERTIES']['SOTR_POINT']['VALUE']; ?></span></td>
                                                                            <td class="ipr-grades__log ipr-grades__log-com"><span><?= $arPoint['PROPERTIES']['SOTR_COMMENT']['VALUE']; ?></span></td>
                                                                        </tr>
                                                                    <?php else : ?>
                                                                        <tr class="empty-tr-grades manager">
                                                                            <td class="ipr-grades__log ipr-grades__log-date ipr-grades__log-empty"></td>
                                                                            <td class="ipr-grades__log ipr-grades__log-level ipr-grades__log-empty"></td>
                                                                            <td class="ipr-grades__log ipr-grades__log-com ipr-grades__log-empty"></td>
                                                                        </tr>
                                                                    <?php endif; ?>
                                                                    <?php
                                                                } ?>
                                                                </tbody>
                                                            </table>
                                                            <?php
                                                            if ( $arResult['STATUS'] == "WORK" && $arResult['PROPERTIES']['SOTRUDNIK']['VALUE'] == $USER->GetID()) { ?>
                                                                <button class="ui-btn ui-btn-primary ipr-grades__btn" data-point="<?= $arCompetenty['ID']; ?>" onclick="BX.IPR.Detail.setPoint(<?= $arCompetenty['ID']; ?>, 0, '<?= $arCompetenty['NAME']; ?>', '<?= $ajaxPath?>', <?=CUtil::PhpToJSObject($arResult['POINTS'])?>)">
                                                                    <?= Loc::getMessage('IPR_POINTS_SAM_POINT'); ?>
                                                                </button>
                                                                <?php
                                                            } ?>
                                                        </div>
                                                        <div class="ipr-grades__inner-block ipr-grades__inner-head">
                                                            <p class="ipr-grades__inner-text"><?= Loc::getMessage('IPR_RUK'); ?></p>
                                                            <table id="points-list-head-<?=$arCompetenty['ID'];?>-table" class="ipr-grades__table">
                                                                <thead>
                                                                <tr>
                                                                    <th class="ipr-grades__log ipr-grades__log-date"><?= Loc::getMessage('IPR_POINTS_DATE'); ?></th>
                                                                    <th class="ipr-grades__log ipr-grades__log-level"><?= Loc::getMessage('IPR_POINTS_POINT'); ?></th>
                                                                    <th class="ipr-grades__log ipr-grades__log-com"><?= Loc::getMessage('IPR_POINTS_COMMENT'); ?></th>
                                                                </tr>
                                                                </thead>
                                                                <tbody>
                                                                <?php
                                                                if(count($arCompetencePoints) == 0) {?>
                                                                    <tr class="empty-tr-grades manager">
                                                                        <td class="ipr-grades__log ipr-grades__log-date ipr-grades__log-empty"></td>
                                                                        <td class="ipr-grades__log ipr-grades__log-level ipr-grades__log-empty"></td>
                                                                        <td class="ipr-grades__log ipr-grades__log-com ipr-grades__log-empty"></td>
                                                                    </tr>
                                                                    <?php
                                                                }
                                                                foreach ($arCompetencePoints as $arPoint) {
                                                                    if(!empty($arPoint['PROPERTIES']['RUK_POINT']['VALUE'])) {?>
                                                                        <tr class="ipr-grades__row" id="rukpoint-<?= $arPoint['ID']; ?>">
                                                                            <td class="ipr-grades__log ipr-grades__log-date"><?= $arPoint['PROPERTIES']['RUK_DATE']['VALUE']; ?></td>
                                                                            <td class="ipr-grades__log ipr-grades__log-level"><span><?= $arPoint['PROPERTIES']['RUK_POINT']['VALUE']; ?></span></td>
                                                                            <td class="ipr-grades__log ipr-grades__log-com"><span><?= $arPoint['PROPERTIES']['RUK_COMMENT']['VALUE']; ?></span></td>
                                                                        </tr>
                                                                        <?php
                                                                    } elseif (empty($arPoint['PROPERTIES']['RUK_POINT']['VALUE'])) {?>
                                                                        <tr class="empty-tr-grades manager">
                                                                            <td class="ipr-grades__log ipr-grades__log-date ipr-grades__log-empty"></td>
                                                                            <td class="ipr-grades__log ipr-grades__log-level ipr-grades__log-empty"></td>
                                                                            <td class="ipr-grades__log ipr-grades__log-com ipr-grades__log-empty"></td>
                                                                        </tr>
                                                                        <?php
                                                                    }?>
                                                                    <?php
                                                                } ?>
                                                                </tbody>
                                                            </table>
                                                            <?php
                                                            if ( $arResult['STATUS'] == "WORK" && $arResult['PROPERTIES']['CUR_MANAGER']['VALUE'] == $USER->GetID()) { ?>
                                                                <button class="ui-btn ui-btn-primary ipr-grades__btn" data-point="<?= $arCompetenty['ID']; ?>" onclick="BX.IPR.Detail.setRukPoint(<?= $arCompetenty['ID']; ?>, 0, '<?= $arCompetenty['NAME']; ?>', '<?= $ajaxPath?>', <?=CUtil::PhpToJSObject($arResult['RUKPOINTS'])?>)">
                                                                    <?= Loc::getMessage('IPR_POINTS_ADD_POINT'); ?>
                                                                </button>
                                                                <?php
                                                            } ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </li>
                                            <?php
                                        } ?>
                                    </ul>
                                </div>
                                <?php
                            } ?>
                        </div>
                    </div>

                    <?php
                } else {
                    echo Loc::getMessage('NO_COMPETITIES');
                } ?>
            </div>
            <?php
            if ($arResult['CAN_DELETE'] || $USER->IsAdmin()) { ?>
                <form method="post" action="<?= $_SERVER['REQUEST_URI'];?>" id="ipr_delete_form">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="ipr_id" value="<?=$arResult['ID'];?>">
                </form>
                <?php
            } ?>
            <?php
            if ($arResult["IS_IFRAME"]) { ?>
        </div>
    </div>
    <?php
} ?>


    <?php

    $messages = Loc::loadLanguageFile(__FILE__);
    $messages['REQ_FIELDS'] = $arResult["ACTIONS_WARNING"];
    $eventDateFrom = str_replace("+", "%20", urlencode($arAction['PROPERTIES']['DATE_TO']['VALUE']));

    ?>
    <script>

        let pointsTab = 0;
        let historyTab = 0;

        <?php if ($_REQUEST['pointsTab'] == "Y") { ?>
        pointsTab = 1;
        <?php } ?>

        <?php if ($_REQUEST['historyTab'] == "Y") { ?>
        historyTab = 1;
        <?php } ?>

        BX.message(<?=CUtil::PhpToJSObject($messages)?>);
        BX.IPR.Detail.init(<?=$arParams['USER_ID'];?>, '<?=$ajaxPath;?>', '<?=$eventPath;?>', '<?=$eventDateFrom?>', pointsTab, historyTab, <?=$USER->GetID()?>, <?=$arResult['ID']?>);
        BX.IPR.Detail.selectObservers();
        <?php if ($arResult['OBSERVERS_LIST_JS'] !== null && $arResult['SELECTED_OBSERVERS_JS'] !== null){ ?>
        BX.IPR.Detail.renderPreselectedObservers(<?=$arResult["OBSERVERS_LIST_JS"]?>)
        <?php }
        ?>
    </script>
    <?php
} ?>
