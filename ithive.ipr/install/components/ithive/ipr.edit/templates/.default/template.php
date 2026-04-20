<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Loader;
use Bitrix\Main\Config\Option;
use Bitrix\Main\Page\Asset;
use Bitrix\Main\Type\DateTime;
use Bitrix\Main\UI\Extension;

Loc::loadMessages(__FILE__);


Loader::includeModule("ithive.ipr");
Loader::includeModule("socialnetwork");
CJSCore::Init([
    'sidepanel',
    'popup',
    'tooltip',
    'date',
    'jquery',
    'ui.fontawesome4',
    'ui.hint',
    'CJSTask',
    'autosize',
]);
Extension::load([
    'ui.entity-selector',
    'ui.buttons',
]);
Asset::getInstance()->addCss("/bitrix/assets/ithive.ipr/fontawesome6/css/all.css");

global $USER;
$arCurrentUserGroups = $USER->GetUserGroupArray();

$APPLICATION->SetTitle(Loc::getMessage('IPR_EDIT_TITLE_PREFIX') . ' ' . $arResult['NAME']);

$this->addExternalCss("/bitrix/js/intranet/intranet-common.css");
$this->addExternalCss("/bitrix/js/main/core/css/core_popup.css");
$this->addExternalCss("/bitrix/js/tasks/css/tasks.css");
$this->addExternalCss("/bitrix/components/bitrix/tasks.task/templates/.default/style.css");
$this->addExternalCss("/bitrix/css/main/bootstrap.css");
$this->addExternalCss("/bitrix/components/bitrix/tasks.task/templates/view/style.css");
$this->addExternalCss("/bitrix/js/main/core/css/core_finder.css");

$ComponentPath = $this->GetFolder();

$iprPoints = \IPR\Element::getPointsCounter($arResult['ID']);
$iprPercent = \IPR\Action::getIprActionsPercent($arResult['ID']);
$iprRanges = \IPR\Action::getUserLastActivity($arResult['USER']['ID'], $arResult['ID']);

function getElementStatus($dateTo, $dateClosed)
{

    $checkActionElementStatus = '';
    if (!empty($dateClosed)) {
        $checkActionElementStatus = "completed";
    } else {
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
                $arAction['PROPERTIES']['DATE_TO']['VALUE'] = (new DateTime($arAction['PROPERTIES']['DATE_TO']['VALUE']))->format('d.m.Y');
            }

            if ($arAction['PROPERTIES']['DATE_CLOSED']['VALUE']) {
                $arAction['PROPERTIES']['DATE_CLOSED']['VALUE'] = (new DateTime($arAction['PROPERTIES']['DATE_CLOSED']['VALUE']))->format('d.m.Y');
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
                $arAction['PROPERTIES']['DATE_TO']['VALUE'] = (new DateTime($arAction['PROPERTIES']['DATE_TO']['VALUE']))->format('d.m.Y');
            }

            if ($arAction['PROPERTIES']['DATE_CLOSED']['VALUE']) {
                $arAction['PROPERTIES']['DATE_CLOSED']['VALUE'] = (new DateTime($arAction['PROPERTIES']['DATE_CLOSED']['VALUE']))->format('d.m.Y');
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

                if (empty($arAction['PROPERTIES']['DATE_CLOSED']['VALUE'])) {
                    $flagNotMarkedMeetings = true;
                }
                if (empty($arAction['PROPERTIES']['DATE_TO']['VALUE'])) {
                    $arAction["WITHOUT_DATE_TO"] = "Y";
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

    $arResultStatistic['COUNT_WEEK_ACTIONS'] = $countWeekActions;
    $arResultStatistic['COUNT_FOR_NEXT_FOUR_WEEKS_ACTIONS'] = $countMonthActions;
    $arResultStatistic['COUNT_UNMARKED_ACTIONS'] = $countUnmarkedActions;
    $arResultStatistic['COUNT_WITHOUT_DATE_TO'] = $countWithoutDateTo;

    return $arResultStatistic;

}

function getColorOfCompetency($arCompetenty)
{
    $compId = $arCompetenty['PROPERTIES']['COMPETENCY']['VALUE'] ?: $arCompetenty['ID'];
    $resCompElement = CIBlockElement::GetByID($compId)->fetch();
    $mainSectionIdOfComp = CIBlockSection::GetNavChain($resCompElement['IBLOCK_ID'], $resCompElement['IBLOCK_SECTION_ID'], array("ID"))->fetch();
    $resMainSectionOfComp = CIBlockSection::GetList(array("SORT" => "ASC"), array('IBLOCK_ID' => $resCompElement['IBLOCK_ID'], 'ID' => $mainSectionIdOfComp['ID']), false, array("UF_*"))->fetch();
    $colorOfComp = $resMainSectionOfComp["UF_COLOR"];
    if (empty($colorOfComp)) $colorOfComp = '#BCBCBC';

    return $colorOfComp;
}

function convertToTime($countSeconds)
{

    $hours = floor($countSeconds / 3600);
    if ($hours < 10) $hours = '0' . $hours;

    $minutes = floor(($countSeconds - $hours * 3600) / 60);
    if ($minutes < 10) $minutes = '0' . $minutes;

    $seconds = $countSeconds - $hours * 3600 - $minutes * 60;
    if ($seconds < 10) $seconds = '0' . $seconds;

    $time = "$hours:$minutes:$seconds";

    return $time;
}

function ratingReminder($arResult, $ruk = false)
{

    if ($arResult["PROPERTIES"]["STATUS"]["VALUE_XML_ID"] != "WORK")
        return 'counter-val gray-counter';

    if ((time() - strtotime($arResult["DATE_CREATE"])) > 2592000) {

        foreach ($arResult['COMPETENTIES'] as $arCompetenty) {
            if (!isset($arCompetenty['PROPERTIES']['COMPETENCY'])) {
                return 'counter-val gray-counter';
            }
            $resPoint = \CIBlockElement::GetList(array("DATE_CREATE" => "DESC"), ['IBLOCK_CODE' => 'ipr_points', 'PROPERTY_COMP_ID' => $arCompetenty['ID']]);
            if ($resPoint->SelectedRowsCount() > 0) {

                if ($ruk) {
                    $resPoint = $resPoint->GetNextElement()->GetProperties();
                    if ((time() - strtotime($resPoint["RUK_DATE"]["VALUE"])) > 2592000) {
                        return 'counter-val';
                    } else {
                        return 'counter-val gray-counter';
                    }
                } else {
                    $resPoint = $resPoint->fetch();
                    if ((time() - strtotime($resPoint["DATE_CREATE"])) > 2592000) {
                        return 'counter-val';
                    } else {
                        return 'counter-val gray-counter';
                    }
                }

            } else {
                return 'counter-val gray-counter';
            }
        }
    } else {
        return 'counter-val gray-counter';
    }
}

?>
<?php
$hasFatals = false; ?>
<?php
if (!empty($arResult['ERROR'])): ?>
    <?php
    foreach ($arResult['ERROR'] as $error): ?>
        <?php
        if ($error['TYPE'] == 'FATAL'): ?>
            <div class="task-message-label error"><?= htmlspecialcharsbx($error['MESSAGE']) ?></div>
            <?php
            $hasFatals = true; ?>
        <?php
        endif ?>
    <?php
    endforeach ?>
<?php
endif ?>

<?php
if (!$hasFatals): ?>
    <?php
if (!isset($arParams['SHOW_NEW_COMP']) && empty($arParams['SHOW_NEW_COMP'])) { ?>
    <?php
if ($arResult["IS_IFRAME"]) { ?>
    <div class="tasks-iframe-header">
        <div class="pagetitle-wrap">
            <div class="pagetitle-inner-container ipr-iframe__header grid">
                <div class="pagetitle">
                    <span id="pagetitle" class="pagetitle-item"><?= Loc::getMessage('IPR_EDIT_TITLE_PREFIX') . " " . $arResult['NAME']; ?></span>
                </div>
                <div class="pagetitle-container pagetitle-align-right-container ipr__right <?= $pagetitleAlignRightContainer?>">
                    <button class="webform-small-button webform-small-button-transparent add_comp"><?= Loc::getMessage('ADD_COMP'); ?></button>
                </div>
            </div>
        </div>
    </div>
    <div class="task-iframe-workarea task-iframe-workarea-own-padding" id="<?=!$arResult["IS_IFRAME"] ? 'tasks-content-outer' : ''?>">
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

                <div class="pagetitle-container pagetitle-align-right-container ipr__right <?= $pagetitleAlignRightContainer?>">
                    <button class="webform-small-button webform-small-button-transparent add_comp"><?= Loc::getMessage('ADD_COMP'); ?></button>
                </div>
                <?php
                if ($isBitrix24Template) {
                    $this->EndViewTarget();
                }
            } ?>
            <div id="bx-component-scope-<?= $arResult['ID'] ?>" class="task-form tasks">
                <div class="ipr-filter grid">
                    <div class="ipr-filter__counters">
                        <div class="ipr-filter__block">
                            <p class="ipr-filter__name ipr-filter__text"><?=Loc::getMessage("ACTIONS")?>:</p>
                            <ul class="ipr-filter__list list">
                                <li class="ipr-filter__item">
                                    <button class="ipr-filter__btn" data-filter-type="not-marked">
                                        <span class="ipr-filter__num ipr-filter__num-not">0</span>
                                        <p class="ipr-filter__text"><?=Loc::getMessage("ACTIONS_NOT_RECEIVED")?></p>
                                        <span class="ipr-filter__remove"></span>
                                    </button>
                                </li>
                                <li class="ipr-filter__item">
                                    <button class="ipr-filter__btn" data-filter-type="overdue">
                                        <span class="ipr-filter__num ipr-filter__num-overdue">0</span>
                                        <p class="ipr-filter__text"><?= Loc::getMessage('OVERDUE_FILTER'); ?></p>
                                        <span class="ipr-filter__remove"></span>
                                    </button>
                                </li>
                                <li class="ipr-filter__item">
                                    <button class="ipr-filter__btn"  data-filter-type="without-date-to">
                                        <span class="ipr-filter__num ipr-filter__num-undated">0</span>
                                        <p class="ipr-filter__text"><?= Loc::getMessage('NO_DATE'); ?></p>
                                        <span class="ipr-filter__remove"></span>
                                    </button>
                                </li>
                                <li class="ipr-filter__item">
                                    <button class="ipr-filter__btn" data-filter-type="on-week">
                                        <span class="ipr-filter__num ipr-filter__num-week">0</span>
                                        <p class="ipr-filter__text"><?= Loc::getMessage('ON_WEEK'); ?></p>
                                        <span class="ipr-filter__remove"></span>
                                    </button>
                                </li>
                                <li class="ipr-filter__item">
                                    <button class="ipr-filter__btn"  data-filter-type="next-four-weeks">
                                        <span class="ipr-filter__num ipr-filter__num-month">0</span>
                                        <p class="ipr-filter__text"><?= Loc::getMessage('ON_MONTH') ?></p>
                                        <span class="ipr-filter__remove"></span>
                                    </button>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="ipr-filter__buttons">
                        <button class="webform-small-button webform-small-button-transparent add_comp"><?= Loc::getMessage('ADD_COMP'); ?></button>
                    </div>
                </div>
                <div class="ipr-content">
                    <div class="ipr-content__header">
                        <div class="ipr-slider">
                            <button class="ipr-slider__prev"></button>
                            <ul class="ipr-slider__list list" id="ipr-slider__list">
                                <?php
                                }
                                foreach ($arResult['COMPETENTIES'] as $arCompetenty) {
                                    $showComp = isset($arResult['USER_COMP_LIST_SHOW'][$arCompetenty['PROPERTIES']['COMPETENCY']['VALUE']]) && $arResult['USER_COMP_LIST_SHOW'][$arCompetenty['PROPERTIES']['COMPETENCY']['VALUE']] === true ? true : false;

                                    ?>
                                    <?php
                                    $colorOfComp = getColorOfCompetency($arCompetenty);
                                    $statisticOfCompetency = getActionsStatistic($arCompetenty);
                                    ?>
                                    <li class="ipr-slider__item" data-comp="<?= $arCompetenty['PROPERTIES']['COMPETENCY']['VALUE'] ?: $arCompetenty['ID']; ?>">
                                        <button class="ipr-slider__btn <?=($statisticOfCompetency['COUNT_UNMARKED_ACTIONS'] > 0 || $statisticOfCompetency['COUNT_WITHOUT_DATE_TO'] > 0) ? 'unchecked' : ''; ?>" title="<?= $arCompetenty['PROPERTIES']['COMPETENCY']['DESCRIPTION'] ?: $arCompetenty['NAME']; ?>" style="--icon-color: <?= $colorOfComp; ?>">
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
                                            <span class="ipr-slider__title"><?= $arCompetenty['PROPERTIES']['COMPETENCY']['DESCRIPTION'] ?: $arCompetenty['NAME']; ?></span>
                                        </button>
                                    </li>

                                    <?php
                                }
                                if (!isset($arParams['SHOW_NEW_COMP']) && empty($arParams['SHOW_NEW_COMP'])) { ?>
                            </ul>
                            <button class="ipr-slider__next"></button>
                        </div>
                    </div>
                    <form id="ipr_edit_form" method="post" action="<?=$_SERVER['REQUEST_URI'];?>">
                        <div class="ipr-content__middle grid">
                            <div class="ipr-competencies">
                                <ul class="ipr-competencies__list list" id="ipr-competencies__list">
                                    <?php
                                    }?>
                                    <?php
                                    foreach ($arResult['COMPETENTIES'] as $arCompetenty) {
                                        $showComp = isset($arResult['USER_COMP_LIST_SHOW'][$arCompetenty['PROPERTIES']['COMPETENCY']['VALUE']]) && $arResult['USER_COMP_LIST_SHOW'][$arCompetenty['PROPERTIES']['COMPETENCY']['VALUE']] === true ? true : false;
                                        ?>

                                        <?php
                                        $colorOfComp = getColorOfCompetency($arCompetenty);
                                        $statisticOfCompetency = getActionsStatistic($arCompetenty);
                                        ?>
                                        <li class="ipr-competencies__item" data-comp-id="<?= $arCompetenty['PROPERTIES']['COMPETENCY']['VALUE'] ?: $arCompetenty['ID']; ?>">
                                            <div class="ipr-competencies__block" style="--border-color: <?= $colorOfComp; ?>">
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
                                                    <p class="ipr-competencies__title"><?= $arCompetenty['PROPERTIES']['COMPETENCY']['DESCRIPTION'] ?: $arCompetenty['NAME']; ?></p>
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
                                                        <?php
                                                        if (isset($arParams['SHOW_NEW_COMP']) && !empty($arParams['SHOW_NEW_COMP'])) {?>
                                                            <input name="compDateTo[<?=$arCompetenty['ID']?>]"
                                                                   value="<?=$arParams['COMP_DATE_TO'][$arCompetenty['ID']]?>"
                                                                   style="display: none;"
                                                            >
                                                            <?php
                                                        }?>
                                                        <?php
                                                        $compTarget = '';

                                                        if (
                                                            isset($arCompetenty['PROPERTIES']['COMP_TARGET']['VALUE'])
                                                            && is_array($arCompetenty['PROPERTIES']['COMP_TARGET']['VALUE'])
                                                        ) {
                                                            $compTarget = $arCompetenty['PROPERTIES']['COMP_TARGET']['VALUE']['TEXT'];
                                                        } else {
                                                            $compTarget = $arCompetenty['PREVIEW_TEXT'];
                                                        }
                                                        ?>
                                                        <textarea class="ipr-competencies__textarea required"
                                                                  name="comp[<?= isset($arCompetenty['PROPERTIES']['COMPETENCY']) ? $arCompetenty['ID'] : 'new-'.$arCompetenty['ID'];?>][COMP_TARGET]"
                                                                  rows="2"
                                                                  readonly
                                                        ><?=$compTarget?></textarea>
                                                        <?php
                                                        if (!isset($arCompetenty['PROPERTIES']['COMPETENCY']) || ($arResult['STATUS'] == "NEW" || $arResult['STATUS'] == "SOGL" || $arResult["STATUS"] === "WORK")) {
                                                            ?>
                                                            <a class="ipr-competencies__edit-target js-edit-target"
                                                               <?php
                                                               if (!$compTarget) {
                                                               ?>style="display: none;"<?php
                                                            } ?>><?= Loc::getMessage('EDIT_COMP_TARGET'); ?></a>
                                                            <a class="ipr-competencies__edit-target js-add-target"
                                                               <?php
                                                               if ($compTarget) {
                                                               ?>style="display: none;"<?php
                                                            } ?>><?= Loc::getMessage('ADD_COMP_TARGET'); ?></a>
                                                            <button style="display: none;" type="button" class="ipr-competencies__save-target js-save-target ui-btn ui-btn-primary"><?= Loc::getMessage('SAVE_COMP_TARGET'); ?></button>
                                                            <?php
                                                        } ?>
                                                    </div>
                                                    <div class="ipr-competencies__inner ipr-competencies__actions">
                                                        <p class="ipr-competencies__title ipr-competencies__actions-title"><?= Loc::getMessage('ACTIONS'); ?></p>
                                                        <?php
                                                        $iblockId = CIBlock::GetList([],['CODE'=>'ipr_type_actions'])->Fetch()['ID'];
                                                        $actionTypes = \CIBlockElement::GetList([], [
                                                            "IBLOCK_ID" => $iblockId,
                                                            "ACTIVE" => 'Y'
                                                        ], false,false,[
                                                            'ID',
                                                            'NAME',
                                                            'PROPERTY_PROMPT',
                                                            'PROPERTY_HEADER_PROMO',
                                                            'PROPERTY_BUTTON_TEXT',
                                                            'PROPERTY_TEMPLATE_CODE',
                                                        ]);
                                                        while ($actionTypeInfo = $actionTypes->Fetch()) {
                                                            $APPLICATION->IncludeComponent(
                                                                "ithive:ipr.action",
                                                                $actionTypeInfo['PROPERTY_TEMPLATE_CODE_VALUE'],
                                                                Array(
                                                                    "COMPETENCY" => $arCompetenty,
                                                                    "ACTION_TYPE_INFO" => $actionTypeInfo,
                                                                    "CAN_EDIT" => $arResult['CAN_EDIT'],
                                                                    "VIEW" =>'edit',
                                                                    "STATUS" => $arResult['STATUS'],
                                                                    "USER_IPR" => $arResult["PROPERTIES"]["SOTRUDNIK"]["VALUE"],
                                                                    "CUR_MANAGER" => $arResult["PROPERTIES"]["CUR_MANAGER"]["VALUE"],
                                                                    "CAN_EDIT_ACTION_DEADLINE_DATE" => $arResult["CAN_EDIT_ACTION_DEADLINE_DATE"]
                                                                )
                                                            );
                                                        }
                                                        ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                        <?php
                                    } ?>
                                    <?php
                                    if (!isset($arParams['SHOW_NEW_COMP']) && empty($arParams['SHOW_NEW_COMP'])) { ?>
                                </ul>
                            </div>
                            <div class="ipr-sidebar">
                                <table class="ipr-sidebar__table">
                                    <tbody class="ipr-sidebar__body">
                                    <tr class="ipr-sidebar__row">

                                        <?php
                                        if ( $arResult['STATUS'] == 'WORK') { ?>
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
                                            <a href="/company/personal/user/<?= $arResult['USER_CARD_OWNER']['ID']; ?>/"><?= $arResult['USER_CARD_OWNER']['NAME'] . ' ' . $arResult['USER_CARD_OWNER']['LAST_NAME']; ?></a>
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
                                    <tr class="ipr-sidebar__row">
                                        <td class="ipr-sidebar__col"><span class="ipr-sidebar__col-txt"><?= Loc::getMessage('IPR_RUK'); ?>:</span></td>
                                        <td class="ipr-sidebar__col ipr-sidebar__head">
                                            <?php
                                            if ((in_array(Option::get("ithive.ipr", "ipr_group"), $arCurrentUserGroups) || $USER->IsAdmin() || $arResult['CUR_MANAGER']['ID'] === $USER->GetId()) &&
                                                $arResult['PROPERTIES']['STATUS']['VALUE_XML_ID'] !== "FINISHED") { ?>
                                                <input id="selector-manager" value="<?= $arResult['CUR_MANAGER']['ID']; ?>" name="ipr[manager]" hidden>
                                                <a href="/company/personal/user/<?=$arResult['CUR_MANAGER']['ID']?>/" id="label-selector-manager" for="selector-manager"><?=$arResult['CUR_MANAGER']['NAME'] . ' ' . $arResult['CUR_MANAGER']['LAST_NAME']; ?></a>
                                                <button type="button" onclick="BX.IPR.selectManager(this, <?=$arResult['USER']['ID']?>);" id="button-select-manager"><?= Loc::getMessage("CHANGE_MANAGER"); ?></button>
                                                <?php
                                            } else { ?>
                                                <a href="/company/personal/user/<?= $arResult['CUR_MANAGER']['ID']; ?>/"><?= $arResult['CUR_MANAGER']['NAME'] . ' ' . $arResult['CUR_MANAGER']['LAST_NAME']; ?></a>
                                                <?php
                                            } ?>
                                        </td>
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
                                            <?php if ($arResult['CAN_EDIT'] && (int)$USER->GetID() !== $arResult['PROPERTIES']['SOTRUDNIK']['VALUE']) { ?>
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
                                            <input type="hidden" name="program_date_created" id="program_date_created" value="<?=substr($arResult['DATE_CREATE'], 0, 10)?>">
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
                                        <td class="ipr-sidebar__col">
                                            <span class="ipr-sidebar__col-txt"><?= Loc::getMessage('PERIOD'); ?>:</span>
                                        </td>
                                        <td class="ipr-sidebar__col ipr-sidebar__period">
                                            <?php
                                            if ((in_array(Option::get("ithive.ipr", "ipr_group"), $arCurrentUserGroups) || $USER->IsAdmin() || $arResult['CUR_MANAGER']['ID'] === $USER->GetId()) && $arResult['PROPERTIES']['STATUS']['VALUE_XML_ID'] !== "FINISHED") { ?>
                                                <select name="ipr[PERIOD]" id="ipr-period" class="form-control">
                                                    <?php
                                                    foreach ($arResult['PERIODS'] as $arPeriod) { ?>
                                                        <option value="<?= $arPeriod['ID']; ?>"
                                                                data-period="<?= $arPeriod['XML_ID']; ?>"<?php
                                                        echo($arPeriod['ID'] == $arResult['PROPERTIES'][$arResult['CODE_DEADLINE_PERIOD_PROPERTY']]['VALUE_ENUM_ID'] ? " selected" : ""); ?>><?= $arPeriod['VALUE']; ?></option>
                                                        <?php
                                                    }
                                                    ?>
                                                </select>
                                                <?php
                                            } else { ?>
                                                <?= $period; ?>
                                                <?php
                                            } ?>
                                        </td>
                                    </tr>
                                    <tr class="ipr-sidebar__row">
                                        <td class="ipr-sidebar__col">
                                            <span class="ipr-sidebar__col-txt"><?= Loc::getMessage('FINISH_DATE'); ?>:</span>
                                        </td>
                                        <td class="ipr-sidebar__col ipr-sidebar__plan">
                                            <span id="finish_date"> <?= $arResult['PROPERTIES']['FINISH_DATE']['VALUE']; ?></span>
                                            <?php
                                            if ($arResult['STATUS'] == "NEW" || $arResult['STATUS'] == "SOGL") { ?>
                                                <input type="hidden" name="ipr[FINISH_DATE]" id="ipr_finish_date" value="<?= $arResult['PROPERTIES']['FINISH_DATE']['VALUE']; ?>">
                                                <?php
                                            } ?>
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
                                                <span class="ipr-sidebar__num ipr-sidebar__num-employee <?= ratingReminder($arResult); ?> <?php
                                                if ($iprPoints['SOTR'] > 0) echo 'unchecked'; ?>"><?= $iprPoints['SOTR']; ?></span>
                                                <?= Loc::getMessage('IPR_POINTS_SOTR'); ?>
                                            </p>
                                            <p class="ipr-sidebar__text" data-user="<?= $arResult['USER']['ID']; ?>" data-ipr="<?= $arResult['ID']; ?>">
                                                <span class="ipr-sidebar__num ipr-sidebar__num-head <?= ratingReminder($arResult); ?> <?php
                                                if ($iprPoints['RUK'] > 0) echo 'unchecked'; ?>"><?= $iprPoints['RUK']; ?></span>
                                                <?= Loc::getMessage('IPR_POINTS_RUK'); ?>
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
                                                                        <td class="ipr-sidebar__part ipr-sidebar__part-<?=$arWeek['STATUS'];?>">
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
                                                <span class="ipr-sidebar__col-txt">
                                                    <?= Loc::getMessage('NEXT_PROG'); ?>:
                                                </span>
                                        </td>
                                        <td class="ipr-sidebar__col ipr-sidebar__program">
                                                <span id="next-development-template-text" class="ipr-sidebar__col-txt">
                                                     <?=$arResult["NEXT_DEVELOPMENT_TEMPLATE_TEXT"]?>
                                                </span>
                                            <?php
                                            if ((in_array(Option::get("ithive.ipr", "ipr_group"), $arCurrentUserGroups)  || $USER->IsAdmin() || $arResult['CUR_MANAGER']['ID'] === $USER->GetId()) &&
                                                $arResult['PROPERTIES']['STATUS']['VALUE_XML_ID'] !== "FINISHED") { ?>
                                                <div class="ipr-sidebar__program-btn">
                                                    <a id="change-next-program-template">
                                                        <?= Loc::getMessage("CHANGE_PROG"); ?>
                                                    </a>
                                                </div>
                                                <?php
                                            } ?>
                                        </td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <input type="hidden" name="action" value="save">
                        <div class="ipr-content__bottom">
                            <div class="ipr-content__bottom-container">
                                <button class="ui-btn ui-btn-primary ipr-content__bottom-save ipr-save" id="ipr-save"><?= Loc::getMessage('SAVE'); ?></button>
                                <a <?php
                                echo($arResult["IS_IFRAME"] ? 'href="#" class="closePanel webform-button-link ipr-content__bottom-cancel"' : 'class="webform-button-link ipr-content__bottom-cancel" href="/company/personal/user/' . $arResult['PROPERTIES']['SOTRUDNIK']['VALUE'] . '/ipr/show/' . $arResult['ID'] . '/"'); ?> > <?= Loc::getMessage('CANCEL'); ?></a>
                            </div>
                        </div>
                        <input type="hidden" id="compcount" value="<?= $arResult['COMP_COUNT']; ?>">
                    </form>
                </div>
            </div>

            <?php
            if ($arResult["IS_IFRAME"]) { ?>
        </div>
    </div>
    <?php
}
    ?>
    <?php
    $messages = Loc::loadLanguageFile(__FILE__);
    ?>
    <script>
        var iprFinder;

        BX.ready(function() {
            <?php if (isset($_POST['action']) && $_POST['action'] == "save") { ?>
            <?php if ($arResult["IS_IFRAME"]) { ?>BX.SidePanel.Instance.close(); <?php } ?>
            <?php if ($arResult["IS_IFRAME"]) { ?>BX.SidePanel.Instance.open("/company/personal/user/<?=$arResult['PROPERTIES']['SOTRUDNIK']['VALUE'];?>/ipr/show/<?=$arResult['ID'];?>/"); <?php } ?>
            <?php } ?>

            BX.message(<?=CUtil::PhpToJSObject($messages)?>)

            BX.message({
                IPR_AJAX_URL: '<?=$this->GetFolder();?>/ajax.php',
                IPR_SHOW_TESTS_URL: '<?=$this->GetFolder();?>/showtests.php',
                IPR_EVENT_URL: '<?=$this->GetFolder();?>/event.php',
                IPR_TASK_CREATE_URL: '/company/personal/user/<?=$USER->GetID();?>/tasks/task/edit/0/'
            });

            BX.IPR.init(<?=$USER->GetID()?>, <?=$arResult["ID"]?>)

            $('.percent-line').each(function () {
                $(this).animate({num: parseInt($(this).attr('percent')) - 3}, {
                    duration: 2500,
                    step: function (num) {
                        $(this).parent(".percent-container").find('.percent-span').text((num + 3).toFixed(0));
                        $(this).css({
                            width: (num + 3).toFixed(0) + '%'
                        });
                    }
                });
            });

            BX.IPR.selectObservers();
            <?php if ($arResult['OBSERVERS_LIST_JS'] !== null && $arResult['SELECTED_OBSERVERS_JS'] !== null){ ?>
            BX.IPR.renderPreselectedObservers(<?=$arResult["OBSERVERS_LIST_JS"]?>)
            <?php } ?>

            function setColorForOnmouseover(){
                let comBlockMapElements = document.querySelectorAll('.comp-block-map-element');
                for (var i = 0; i < comBlockMapElements.length; i++) {
                    let color = comBlockMapElements[i].getAttribute('data-color')
                    comBlockMapElements[i].onmouseover = function(event) {
                        this.querySelector('.comp-block-map-element-arrow').style.background = `${color}`;
                    }
                    comBlockMapElements[i].onmouseout = function(event) {
                        this.querySelector('.comp-block-map-element-arrow').style.background = '#FFFFFF';
                    }
                }
            }

            setColorForOnmouseover();

            BX.SidePanel.Instance.bindAnchors({
                rules:
                    [
                        {
                            condition: [
                                /\/company\/personal\/user\/(\d+)\/calendar\//,
                            ],
                            loader: "tasks:view-loader",

                            options: {
                                width: 980,
                            }
                        }
                    ]
            });

            BX.bindDelegate(
                document.body, 'click', {className: 'add-note' },
                function() {

                    let blockNote = BX.findParent(this, {"class" : "ipr-action-element-note"});
                    let blockNoteTextarea = BX.findChild(blockNote, {"class" : "textarea-note"});
                    let buttonSaveNote = BX.findChild(blockNote, {"class" : "save-note"});

                    BX.show(blockNoteTextarea);
                    blockNoteTextarea.focus();
                    BX.show(buttonSaveNote);
                    BX.hide(this);

                    BX.onCustomEvent('onShowNote', {
                        target: blockNoteTextarea,
                    });
                });

            BX.bindDelegate(
                document.body, 'click', {className: 'save-note'},
                function() {

                    let blockNote = BX.findParent(this, {"class" : "ipr-action-element-note"});
                    let blockNoteTextarea = BX.findChild(blockNote, {"class" : "textarea-note"});
                    let buttonAddNote = BX.findChild(blockNote, {"class" : "add-note"});
                    let buttonEditNote = BX.findChild(blockNote, {"class" : "edit-note"});

                    if (blockNoteTextarea.value){
                        blockNoteTextarea.setAttribute('readonly', 'readonly');
                        BX.addClass(blockNoteTextarea, 'textarea-note-show-text');
                        BX.hide(this);
                        BX.show(buttonEditNote);
                    } else {
                        BX.hide(blockNoteTextarea);
                        BX.hide(this);
                        BX.show(buttonAddNote);
                    }

                    BX.onCustomEvent('onSaveNote', {
                        target: blockNoteTextarea,
                    });
                });

            BX.bindDelegate(
                document.body, 'click', {className: 'js-save-target'},
                function() {
                    let block = BX.findParent(this, {"class" : "ipr-competencies__goals"});
                    let blockTextarea = BX.findChild(block, {"class" : "ipr-competencies__textarea"});
                    let buttonAdd = BX.findChild(block, {"class" : "js-add-target"});
                    let buttonEdit = BX.findChild(block, {"class" : "js-edit-target"});
                    blockTextarea.setAttribute('readonly', 'true');

                    if (blockTextarea.value){
                        blockTextarea.style.height = (blockTextarea.scrollHeight) + 'px';
                        BX.hide(this);
                        BX.show(buttonEdit);
                    } else {
                        BX.hide(this);
                        BX.show(buttonAdd);
                    }
                });

            BX.bindDelegate(
                document.body, 'click', {className: 'edit-note'},
                function() {

                    let blockNote = BX.findParent(this, {"class" : "ipr-action-element-note"});
                    let blockNoteTextarea = BX.findChild(blockNote, {"class" : "textarea-note"});
                    let buttonSaveNote = BX.findChild(blockNote, {"class" : "save-note"});

                    blockNoteTextarea.removeAttribute('readonly');
                    blockNoteTextarea.focus();
                    BX.removeClass(blockNoteTextarea, 'textarea-note-show-text');
                    BX.hide(this);
                    BX.show(buttonSaveNote);

                    BX.onCustomEvent('onShowNote', {
                        target: blockNoteTextarea,
                    });
                });

            BX.bindDelegate(
                document.body, 'click', {className: 'js-edit-target'},
                function() {
                    let block = BX.findParent(this, {"class" : "ipr-competencies__goals"});
                    let blockTextarea = BX.findChild(block, {"class" : "ipr-competencies__textarea"});
                    let buttonSave = BX.findChild(block, {"class" : "js-save-target"});

                    blockTextarea.removeAttribute('readonly');
                    BX.hide(this);
                    BX.show(buttonSave);
                });

            BX.bindDelegate(
                document.body, 'click', {className: 'js-add-target'},
                function() {
                    let block = BX.findParent(this, {"class" : "ipr-competencies__goals"});
                    let blockTextarea = BX.findChild(block, {"class" : "ipr-competencies__textarea"});
                    let buttonSave = BX.findChild(block, {"class" : "js-save-target"});

                    blockTextarea.removeAttribute('readonly');
                    BX.hide(this);
                    BX.show(buttonSave);
                });

            BX.bindDelegate(
                document.body, 'click', {className: 'action-done' },
                function()
                {
                    var nodeInput = this;
                    var value;
                    if ($(this).is(':checked')) {
                        value = "Y";
                    } else {
                        value = "N";
                    }
                    var post = {};
                    var ajaxURL = "<?=$this->GetFolder();?>/ajax.php";
                    post['userid'] = <?=$arParams['USER_ID'];?>;
                    post['ajax'] = "y";
                    post['action'] = "action_done";
                    post['action_id'] = $(this).data("id");
                    post['value'] = value;
                    post['date_to'] = this.getAttribute('action-date-to');

                    BX.ajax.post(ajaxURL, post, data => {
                        data = JSON.parse(data);
                        let actionBlock = BX.findParent(nodeInput, {className: 'ipr-action-element'});
                        let notMarkedText = BX.findChild(actionBlock, {
                                "class" : "not-marked-text"
                            },
                            true
                        );
                        let markedText = BX.findChild(actionBlock, {
                                "class": "marked-text"
                            },
                            true
                        );
                        let statusDetail = this.parentElement.parentElement.querySelector('.action-status-detailed')

                        if ("status" in data) {
                            BX.remove(notMarkedText);
                            BX.remove(markedText);
                            BX.removeClass(actionBlock, 'completed');
                            BX.removeClass(actionBlock, 'not-completed');
                            BX.addClass(actionBlock, data.status);
                            if (data.status == 'completed'){
                                let content = '<div class=\'marked-text\'>' + data['complited-date'].substring(0, 16) +  '</div>';
                                statusDetail.insertAdjacentHTML('beforeend', content)
                            }
                        } else {
                            BX.removeClass(actionBlock, 'completed');
                            BX.removeClass(actionBlock, 'not-completed');
                            BX.remove(markedText);
                        }
                    });
                }
            );

            BX.bindDelegate(
                document.body, 'click', {className: 'undo' },
                function()
                {
                    var comp_id = $(this).data("comp");

                    var cur_comp_count = $("#compcount").val();
                    cur_comp_count++;

                    $("#compcount").val(cur_comp_count);

                    $("#ipr-comp-"+comp_id).find('.task-options').slideDown("fast");
                    $("#ipr-comp-"+comp_id).removeClass("removed");
                    $("#ipr-comp-"+comp_id).find(".comp-remove").addClass("task-table-remove").show();
                    $("#ipr-comp-"+comp_id).find(".undo").remove();
                    $("#ipr_comp_del-"+comp_id).remove();
                });

            BX.bindDelegate(
                document.body, 'click', {className: 'addmeeting' },
                function()
                {
                    let comp_id = $(this).data("element")
                    let expert_id = $(this).data("expert")

                    $('#comp-' + comp_id + '-expert-'+expert_id).find('.ipr-action-element-check.ipr-action-element-check-expert:last').before(
                        '<div style="max-width: none; margin-bottom: 10px" class="ipr-action-element-check consultation">' +
                        '<span style="vertical-align: text-top;" class="ipr-icon-mini icon-mini-date-check"></span>' +
                        '<label class="action-label-date"><div><?=Loc::getMessage('CHOOSE_EVENT_DATE');?></div>' +
                        '<input class="choose-date short-date" type="text" onclick="BX.calendar({node: this.parentElement, field: this, callback_after: date => {BX.IPR.chooseDate(this)}, bTime: true, bHideTime: false})"  name="comp['+comp_id+'][consult]['+expert_id+'][n0][]" value="" hidden>' +
                        '</label>' +
                        '<span class="task-table-remove expert-meeting-remove del-meeting-icon"></span>' +
                        '</div>'
                    );
                });

            function addProjectHtml(project)
            {
                projectCompBlock = $(project.input.closest(".task-edit-project-block"));
                if (!projectCompBlock.find("." + project.type + project.id + "_ITEM").length) {
                    projectAddBlock = $(project.input.closest(".project-add-block"));
                    compId = projectAddBlock.data("compid");
                    if (compId) {
                        projectHtml =
                            '<div class="task-options-item SG' + project.id + '_ITEM">' +
                            '<div class="task-options-item-open-inner">' +
                            '<div class="col-lg-10 col-md-10 col-sm-10"><?php
                                echo Loc::getMessage('PROJECT');
                                ?>: <a target="_blank" href="/workgroups/group/' + project.id + '/">' + project.name + '</a>' +
                            '</div>' +
                            '<div class="col-lg-2 col-md-2 col-sm-2">' +
                            '<div class="task-item-comment-title"><?php
                                echo Loc::getMessage("IPR_ACTION_COMMENT")
                                ?></div>' +
                            '<textarea class="form-control" rows="2" name="comp[' + compId + '][projects][COMMENT][n0][' + project.id + ']"></textarea>' +
                            '</div>' +
                            '</div>' +
                            '</div>';

                        projectAddBlock.before(projectHtml);
                    }
                }
            }

            function removeProjectHtml(project)
            {
                projectCompBlock = $(project.block.closest(".task-edit-project-block"));
                if (projectCompBlock.find("." + project.id + "_ITEM").length)
                    projectCompBlock.find("." + project.id + "_ITEM").remove();
            }

            BX.addCustomEvent("item-selected", BX.delegate(function(data){
                if (data.ENTITY_TYPE_CODE == "GROUP" && parseInt(data.id)) {
                    activeElement = $(event.target.ownerDocument.activeElement);
                    projectEntity = {
                        input: activeElement,
                        id: parseInt(data.id),
                        type: data.entityType,
                        name: data.DISPLAY,
                    };
                    addProjectHtml(projectEntity);
                }
            }, this));

            $(document).on("click", ".task-form-field-item", function(data){
                deletedEl= this;
                projectId = $(deletedEl).data("item-value");
                projectBlock = $(deletedEl).closest(".project-add-block");
                if (projectId.length) {
                    projectEntity = {
                        block: projectBlock,
                        id: projectId
                    };
                    removeProjectHtml(projectEntity);
                }
            });


            BX.bindDelegate(
                document.body, 'click', {className: 'task-additional-alt' },
                function()
                {
                    $(this).toggleClass('opened');
                    $(this).parent('.task-additional-block').find('.task-options').slideToggle("fast");
                    $(this).parent('.task-additional-block').parent('.task-options-item-open-inner').find('.task-options').slideToggle("fast");

                    if ($(this).data("comp-id") !== undefined) {
                        var comps = $('.comp-block .comp-title');

                        var textShow = '<?=Loc::getMessage("IPR_ALL_SHOW")?>';
                        var textHide = '<?=Loc::getMessage("IPR_ALL_HIDE")?>';

                        var showFlag = false;

                        for (var i = 0; i < comps.length; i++) {
                            if (!$(comps[i]).hasClass('opened')) {
                                showFlag = true;
                                break;
                            }
                        }
                        if (showFlag) {
                            $('.show-hide-link').text(textShow);
                        } else {
                            $('.show-hide-link').text(textHide);
                        }
                    }
                });

            BX.bindDelegate(
                document.body, 'click', {className: 'show-hide-link' },
                function() {
                    var comps = $('.comp-block .comp-title');

                    var textShow = '<?=Loc::getMessage("IPR_ALL_SHOW")?>';
                    var textHide = '<?=Loc::getMessage("IPR_ALL_HIDE")?>';

                    if ($(this).text() === textShow) {
                        $('.show-hide-link').text(textHide);
                        comps.addClass('opened');
                        $('.comp-block .task-openable-block').css('overflow', 'hidden').css('display', 'block');
                    } else {
                        $('.show-hide-link').text(textShow);
                        comps.removeClass('opened');
                        $('.comp-block .task-openable-block').css('overflow', 'hidden').css('display', 'none');
                    }
                }
            );

            BX.bindDelegate(
                document.body, 'click', {className: 'comp-remove' },
                function()
                {
                    var id = $(this).data("comp_del");
                    BX.IPR.comp_remove(id);
                });
            BX.bindDelegate(
                document.body, 'click', {className: 'event-remove' },
                function()
                {
                    var id = $(this).data("event_del");
                    BX.IPR.event_remove(id);
                });
            BX.bindDelegate(
                document.body, 'click', {className: 'expert-remove' },
                function()
                {
                    var id = $(this).data("consult_del");
                    var comp_id = $(this).data("consult_del_comp");

                    BX.IPR.expert_remove(id, comp_id);
                });
            BX.bindDelegate(
                document.body, 'click', {className: 'book-remove' },
                function()
                {
                    var id = $(this).data("book_del");
                    var comp_id = $(this).data("book_del_comp");

                    BX.IPR.book_remove(id, comp_id);
                });

            BX.bindDelegate(
                document.body, 'click', {className: 'course-remove' },
                function()
                {
                    let id = this.dataset.course_del
                    let comp_id = this.dataset.course_del_comp;

                    BX.IPR.course_remove(id, comp_id);
                });
            BX.bindDelegate(
                document.body, 'click', {className: 'rmaction-remove' },
                function()
                {
                    var id = $(this).data("rmaction_del");
                    var comp_id = $(this).data("rmaction_del_comp");

                    BX.IPR.rmaction_remove(id, comp_id);
                });
            BX.bindDelegate(
                document.body, 'click', {className: 'task-remove' },
                function()
                {
                    var id = $(this).data("task_del");
                    var comp_id = $(this).data("task_del_comp");

                    $("#ipr_edit_form").append('<input type="hidden" name="ACTIONDEL[]" id="ipr_task_del-'+id+'" value="'+id+'">');
                    $("#comp-"+comp_id+"-task-"+id).slideToggle("fast").delay('500').remove();
                });
            BX.bindDelegate(
                document.body, 'click', {className: 'task-create' },
                function(e)
                {
                    BX.SidePanel.Instance.open(BX.message("IPR_TASK_CREATE_URL"), {'comp_task_node': e.target.parentNode.querySelector('.addtask')} );
                });
            BX.bindDelegate(
                document.body, 'click', {className: 'expert-meeting-remove' },
                function()
                {
                    if ($(this).data("meeting_del")>0) {
                        $("#ipr_edit_form").append('<input type="hidden" name="meetingdel[]" id="ipr_expert_meeting_del-'+$(this).data("meeting_del")+'" value="'+$(this).data("meeting_del")+'">');
                    }

                    this.parentNode.remove();

                });
            <?php if ($arResult["IS_IFRAME"]) { ?>
            BX.bindDelegate(
                document.body, 'click', {className: 'closePanel' },
                function()
                {

                    BX.SidePanel.Instance.getTopSlider().destroy()
                });
            <?php } ?>
            BX.bindDelegate(
                document.body, 'click', {className: 'ipr-save' },
                function()
                {
                    $(".removed").remove();
                    $("#ipr_edit_form").delay(500).submit();
                });
        });
    </script>
    <?php
} ?>
<?php
endif; ?>