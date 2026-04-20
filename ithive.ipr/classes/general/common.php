<?php

namespace IPR;

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Iblock\ORM\CommonElementTable;
use Bitrix\Main\ArgumentException;
use Bitrix\Main\ArgumentNullException;
use Bitrix\Main\Loader;
use Bitrix\Main\LoaderException;
use Bitrix\Iblock\Iblock;
use Bitrix\Highloadblock\HighloadBlockTable;
use Bitrix\Main\ObjectPropertyException;
use Bitrix\Main\ORM\Data\DataManager;
use Bitrix\Main\SystemException;
use Bitrix\Main\Config\Option;

/**
 * Common useful class
 */
final class Common
{
    public const MODULE_ID = 'ipr';

    /**
     * Get common node id for component template
     *
     * @param $component
     * @return string
     */
    public static function getCommonNodeId($component): string
    {
        return
            str_replace(
            ['.', ':'],
            ['_', '__'.self::MODULE_ID.'__'], $component->getName())
            .'__'.
            str_replace(
            ['.'],
            [''],
            $component->getTemplateName());
    }

    /**
     * Get iblock element section list
     *
     * @param $iblockElementId
     * @return array
     * @throws LoaderException
     *
     *
     format:
     [
         [
            '1' => 'SECTION_NAME'
         ], ...
     ]
     */
    public static function getIblockElementSectionList($iblockElementId): array
    {
        $sectionList = [];
        Loader::includeModule('iblock');
        $rows = \CIBlockElement::GetElementGroups($iblockElementId, true);
        while ($row = $rows->Fetch()) {
            $sectionList[$row['ID']] = $row['NAME'];
        }
        return $sectionList;
    }

    /**
     * Get entity data class for IB
     *
     * @param $iblockId
     * @return CommonElementTable|string
     */
    public static function getEntityDataClassIB($iblockId)
    {
        return Iblock::wakeUp($iblockId)->getEntityDataClass();
    }

    /**
     * Get entity data class for HB
     *
     * @param $nameHB
     * @return DataManager|string|void
     * @throws ArgumentException
     * @throws ObjectPropertyException
     * @throws SystemException
     * @throws LoaderException
     */
    public static function getEntityDataClassHB($nameHB)
    {
        if (!empty($nameHB) && Loader::includeModule('highloadblock')) {
            $db = HighloadBlockTable::getList([
                'filter' => [
                    'NAME' => $nameHB
                ]
            ]);
            $HB = $db->fetch();
            if (!empty($HB)) {
                $entity = HighloadBlockTable::compileEntity($HB);
                return $entity->getDataClass();
            }
        }
    }

    /**
     * Get module status list
     *
     * @param $moduleList
     * @return array
     format:
     [
         [
            'ithive.ipr' => true
         ], ...
     ]
     * @throws LoaderException
     */
    public static function getModuleStatusList(array $moduleList): array
    {
        $statusModuleList = [];
        if (is_array($moduleList)) {
            foreach ($moduleList as $moduleId) {
                $statusModuleList[$moduleId] = Loader::includeModule($moduleId);
            }
        }
        return $statusModuleList;
    }

    /**
     * Get iblock property id
     *
     * @param $propertyCode
     * @param $iblockId
     * @return mixed
     */
    public static function getPropertyId($propertyCode, $iblockId): mixed
    {
        return \CIBlockProperty::GetList(
            [],
            [
                'CODE' => $propertyCode,
                'IBLOCK_ID' => $iblockId
            ]
        )->Fetch()['ID'];
    }

    /**
     * Get iblock property enum values
     *
     * @param $propertyCode
     * @param $iblockId
     * @return array
     */
    public static function getPropertyEnumValues($propertyCode, $iblockId): array
    {
        $propertyId = self::getPropertyId($propertyCode, $iblockId);
        $propertyEnumValues = [];
        $CDBResult = \CIBlockPropertyEnum::GetList(
            [],
            [
                'PROPERTY_ID' => $propertyId
            ]
        );
        while ($propertyEnumValue = $CDBResult->Fetch())
        {
            $propertyEnumValues[$propertyEnumValue['XML_ID']] = $propertyEnumValue;
        }
        return $propertyEnumValues;
    }


    /**
     * Replace all links (http and https contains)
     * Examples:
     * http://ya.ru - yes
     * www.yandex.ru - no
     * yandex.ru - no
     * sdf-sdf.ru - no
     * http://localhost -yes
     * https://test.test -yes
     *
     *
     * @param string $currentString
     * @return string
     */
    public static function replaceAllLinksWithHtmlHref(string $currentString): string
    {
        $pattern = '/(http[s]?:\/\/[^\s]+)/';
        $replacement = '<a href="$1">$1</a>';
        return preg_replace($pattern, $replacement,  $currentString);
    }

    /**
     * Get for module list option data
     *
     * @param array $moduleList
     * @return array
     * @throws ArgumentNullException
     */
    public static function getForModuleListOptionData(array $moduleList): array
    {
        $moduleListOptionData = [];
        foreach ($moduleList as $moduleId) {
            $moduleListOptionData[$moduleId] = Loader::includeModule($moduleId) ? Option::getForModule($moduleId) : [];
        }
        return $moduleListOptionData;
    }

    /**
     * Get deadline date
     *
     * @param int $dayCounter
     * @return string
     * @throws Main
     * @throws LoaderException
     */
    public static function getDeadlineDate(int $dayCounter = 5): string
    {
        Loader::includeModule('intranet');
        $options = self::getForModuleListOptionData(["calendar"]);

        if (!array_key_exists("week_holidays", $options["calendar"])) {
            $weekHolidays = "SA|SU";
        } else {
            $weekHolidays = $options["calendar"]["week_holidays"];
        }
        if (!array_key_exists("year_holidays", $options["calendar"])) {
            $yearHolidays = "1.01,2.01,7.01,23.02,8.03,1.05,9.05,12.06,4.11";
        } else {
            $yearHolidays = $options["calendar"]["year_holidays"];
        }
        if (!array_key_exists("year_workdays", $options["calendar"])) {
            $yearWorkdays = "31.12";
        } else {
            $yearWorkdays = $options["calendar"]["year_workdays"];
        }

        $workDaysCount = 0;
        $curDateTime = new \DateTime();
        $curTimestamp = $curDateTime->getTimestamp();
        $nextTimestamp = false;
        $daysOff = [];
        $holidays = [];
        $todayWorkDays = [];
        if ($weekHolidays) {
            $daysOff = explode('|', $weekHolidays);
        }
        if ($yearHolidays) {
            $holidays = explode(',',  $yearHolidays);
        }
        if ($yearWorkdays) {
            $todayWorkDays = explode(',', $yearWorkdays);
        }
        while ($workDaysCount < $dayCounter)
        {
            $isWeekHolidays = false;
            $isYearHolidays = false;
            $isWorkDay = false;
            $nextTimestamp = strtotime('+1 day', $curTimestamp);
            $date_DD = strtoupper(substr(date('D', $nextTimestamp), 0, 2));
            $date_d_m = date('j.m', $nextTimestamp);
            $curTimestamp = $nextTimestamp;
            if (in_array($date_DD, $daysOff)) {
                $isWeekHolidays = true;
            }
            if (in_array($date_d_m, $holidays)) {
                $isYearHolidays = true;
            }
            if (in_array($date_d_m, $todayWorkDays)) {
                $isWorkDay = true;
            }
            if ($isWeekHolidays || $isYearHolidays) {
                if ($isWorkDay) {
                    $workDaysCount++;
                }
            } else {
                $workDaysCount++;
            }
        }
        return date('d.m.Y', $nextTimestamp);
    }
}