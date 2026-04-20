<?php
if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();
/** @var CBitrixComponent $this */
/** @var array $this->arParams */
/** @var array $this->arResult */
/** @var string $componentPath */
/** @var string $componentName */
/** @var string $componentTemplate */
/** @global CDatabase $DB */
/** @global CUser $USER */
/** @global CMain $APPLICATION */
use Bitrix\Main\ArgumentException;
use Bitrix\Main\ArgumentNullException;
use Bitrix\Main\ObjectPropertyException;
use Bitrix\Main\SystemException;
use IPR\Action;
class MobileIthiveMyEducation extends CBitrixComponent
{
    private static int $userId = 0;

    # region Common methods #
    /**
     * Component execution
     *
     * @return void
     * @throws ArgumentException
     * @throws ArgumentNullException
     * @throws ObjectPropertyException
     * @throws SystemException
     */
    public function executeComponent()
    {
        self::$userId = $GLOBALS['USER']->GetId();
        $userActionsAndPageNavigation = Action::getUserActionList(
            '!FINISHED',
            self::$userId,
            false,
            [
                'PAGE_SIZE' => $this->arParams['PAGE_SIZE'] ? : 20
            ]
        );
        $this->arResult['ACTIONS'] = self::addAdditionalDataToActions($userActionsAndPageNavigation['ACTIONS']);
        $this->arResult['NAV'] = $userActionsAndPageNavigation['NAV'];
        $this->includeComponentTemplate();
    }
    # endregion #

    # region Additional methods
    /**
     * Get processed user actions data
     *
     * @param $actions - user actions on programs card
     * @return mixed
     */
    private static function addAdditionalDataToActions(&$actions)
    {
        foreach ($actions as $index => $action)
        {
            self::addNormalizedDeadline($actions[$index]);
            self::addOverdueInfo($actions[$index]);
            self::addActionInfo($actions[$index]);
            if ($action['TYPE'] === 'events' OR $action['TYPE'] === 'library') {
                self::changeLinkToAction($actions[$index]);
            }
        }
        if ($actions) {
            self::sortByField($actions, 'TYPE');
        }
        return $actions;
    }

    /**
     * Add normalized deadline date from 'DATE_TO_VALUE' for component template
     *
     * @param $action - user action on program card
     * @return void
     */
    private static function addNormalizedDeadline(&$action)
    {
        $action['DEADLINE'] = '';
        if ($action['DATE_TO_VALUE']) {
            $action['DEADLINE'] = date('d.m.Y', strtotime($action['DATE_TO_VALUE']));
        }
    }

    /**
     * Add info about overdue for action
     *
     * @param $action - user action on program card
     * @return void
     */
    private static function addOverdueInfo(&$action)
    {
        $action['OVERDUE'] = 'Y';
        if ($action['DATE_TO_VALUE'] && strtotime($action['DATE_TO_VALUE']) > time()) {
            $action['OVERDUE'] = 'N';
        }
    }

    /**
     * Get additional info about user action
     *
     * @param $action - user action on program card
     * @return void
     */
    private static function addActionInfo(&$action)
    {
        $action['PROPERTIES']['TYPE']['VALUE_XML_ID'] = $action['TYPE'];
        $action['PROPERTIES']['ACT_ID']['VALUE'] = $action['ACT_ID'];
        $action['ADDITIONAL_DATA'] = Action::getActionInfo($action);
    }

    /**
     * Change link to action
     * this need for some actions type for mobile APP
     *
     * @param $action - user action on program card
     * @return void
     */
    private static function changeLinkToAction(&$action): void
    {
        switch ($action['TYPE'])
        {
            case 'events':
                $action['ADDITIONAL_DATA']['URL'] = '/mobile/calendar/view_event.php?event_id='.$action['ACT_ID'].'&date_from='.substr($action['DATE_TO_VALUE'], 0, 10);
                break;
            case 'library':
                $action['ADDITIONAL_DATA']['URL'] = '/mobile/library/'.$action['ACT_ID'].'/';
                break;
        }
    }

    /**
     * Sort array items by item field
     *
     * @param $array - array of items
     * @param $fieldName - item field name
     * @return void
     */
    private static function sortByField(&$array, $fieldName): void
    {
        usort($array, static function ($a, $b) use ($fieldName){
            return ($a[$fieldName] <=> $b[$fieldName]);
        });
    }
    # endregion
}