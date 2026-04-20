<?

namespace IPR\Install;
use \Bitrix\Main\Loader;
use \Bitrix\Main\Config\Option;
use \Bitrix\Main\Application;
use \Bitrix\Main\Localization\Loc;

/**
 * Class for creating agents
 */
class EventCalendar
    implements InstallInterface
{
    /**
     * constants
     */

    const MODULE_ID = 'ithive.ipr';
    public static $params=[];

    /**
     * Adding our options
     */
    public static function install()
    {
        Loader::includeModule('iblock');
        Loader::IncludeModule('calendar');

        $iblock = \CIBlock::GetList(array(), Array("CODE"=>'ipr_events'))->fetch();

        $resIblockSectionInterior = \CIBlockSection::GetList(
            array(),
            array(
                "IBLOCK_ID" => $iblock["ID"],
                "IBLOCK_CODE" => "ipr_events",
                "NAME" => Loc::getMessage("ITHIVE_IPR_INSTALL_SECTION_INTERIOR")),
            '',
            array("ID"))->fetch();

        $resIblockSectionExternal = \CIBlockSection::GetList(
            array(),
            array(
                "IBLOCK_ID" => $iblock["ID"],
                "IBLOCK_CODE" => "ipr_events",
                "NAME" => Loc::getMessage("ITHIVE_IPR_INSTALL_SECTION_EXTERNAL")),
            '',
            array("ID"))->fetch();



        if (self::$params["section_interior_new"] === 'Y'){

            $newSecCalendar = \CCalendarSect::Edit(array(
                  'arFields' =>
                      array(
                          "CAL_TYPE" => "company_calendar",
                          "NAME" => self::$params["input_interior_new"],
                          "OWNER_ID" => 0,
                          "CREATED_BY" => 0,
                          "DESCRIPTION" => "",
                          "COLOR" => "",
                      )
              ));

            // remember the id of the new calendar
            Option::set(self::MODULE_ID, "new_calendar_for_section_interior", $newSecCalendar);

            $section = new \CIBlockSection;
            $section->Update($resIblockSectionInterior["ID"], array("UF_CALENDAR_ID" => $newSecCalendar));

        } else{

            $calendarId = self::$params["section_interior"];

            $section = new \CIBlockSection;
            $section->Update($resIblockSectionInterior["ID"], array("UF_CALENDAR_ID" => $calendarId));
        }

        if (self::$params["section_external_new"] === 'Y'){

            $newSecCalendar = \CCalendarSect::Edit(array(
                  'arFields' =>
                      array(
                          "CAL_TYPE" => "company_calendar",
                          "NAME" => self::$params["input_external_new"],
                          "OWNER_ID" => 0,
                          "CREATED_BY" => 0,
                          "DESCRIPTION" => "",
                          "COLOR" => "",
                      )
              ));

            // remember the id of the new calendar
            Option::set(self::MODULE_ID, "new_calendar_for_section_external", $newSecCalendar);

            $section = new \CIBlockSection;
            $section->Update($resIblockSectionExternal["ID"], array("UF_CALENDAR_ID" => $newSecCalendar));

        } else{
            $calendarId = self::$params["section_external"];

            $section = new \CIBlockSection;
            $section->Update($resIblockSectionExternal["ID"], array("UF_CALENDAR_ID" => $calendarId));
        }
    }

    /**
     * Removing our options
     */
    public static function uninstall()
    {
        Loader::IncludeModule('calendar');

        $new_calendar_for_section_interior  = Option::get(self::MODULE_ID, "new_calendar_for_section_interior");
        $new_calendar_for_section_external = Option::get(self::MODULE_ID, "new_calendar_for_section_external");

        if (!empty($new_calendar_for_section_interior))  \CCalendarSect::Delete($new_calendar_for_section_interior);
        if (!empty($new_calendar_for_section_interior))  \CCalendarSect::Delete($new_calendar_for_section_external);

    }

    public static function SetParams($requestValues)
    {
        self::$params = $requestValues;
    }

    /**
     * Enriches requestValues array with calendar section data for silent installation
     * @param array $requestValues Context->getRequest()->getQueryList()->toArray() array
     */
    public static function addDefaultCalendarSections(array &$requestValues)
    {
        \Bitrix\Main\Loader::IncludeModule('calendar');

        $sectionInteriorId=0;
        $sectionExternalId=0;
        //ищем календаря компании с названием "Внутренние тренинги и воркшопы" и назначаем его секуии "Внутренние тренинги и воркшопы"
        $calendarSections = \CCalendarSect::GetList(array("arFilter" => array("CAL_TYPE" => "company_calendar", 'NAME'=>"Внутренние тренинги и воркшопы")));
        if(is_array($calendarSections) && count($calendarSections)>0)
        {
            $sectionInteriorId = $calendarSections[0]['ID'];
        }
        //ищем календаря компании с названием "Внешние выставки и конференции" и назначаем его секуии "Внешние мероприятия"
        $calendarSections = \CCalendarSect::GetList(array("arFilter" => array("CAL_TYPE" => "company_calendar", 'NAME'=>"Внешние выставки и конференции")));
        if(is_array($calendarSections) && count($calendarSections)>0)
        {
            $sectionExternalId = $calendarSections[0]['ID'];
        }
        if($sectionInteriorId>0) $requestValues['section_interior'] = $sectionInteriorId;
        else $requestValues['section_interior_new'] = "Y";
        if($sectionExternalId>0) $requestValues['section_external'] = $sectionExternalId;
        else $requestValues['section_external_new'] = "Y";
    }
}