<?
use Bitrix\Main\Application,
    Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;
Loc::loadMessages(__FILE__);

class LinkEvent
{
    //Продолжительность мероприятия в минутах по умолчанию
    static $defaultDuration = 60;

    public static function GetUserTypeDescription()
    {
        return [
            "PROPERTY_TYPE" => "S",
            "USER_TYPE" => "LinkEvent",
            "DESCRIPTION" => Loc::getMessage("IPR_EVENT_PROP_EVENT_LINK_TITLE"),
            "GetPropertyFieldHtml" => array("LinkEvent","GetPropertyFieldHtml"),
            "ConvertToDB" => array("LinkEvent","ConvertToDB"),
            "ConvertFromDB" => array("LinkEvent","ConvertFromDB")
        ];
    }

    public static function GetPropertyFieldHtml($arProperty, $value, $strHTMLControlName)
    {
        if (!Loader::includeModule("iblock") || !Loader::includeModule("calendar"))
            return [];

        $createdEvent = self::isAjaxCreateEvent();
        self::isAjaxDeleteEvent();

        $arResult = [];
        $request = Application::getInstance()->getContext()->getRequest();

        $arResult["IS_NEW"] = "Y";

        //Элемент существует
        if ($request->get("ID") > 0) {
            $arResult["IS_NEW"] = "N";

            if ($arElement = self::getElement($request->get("ID"), $request->get("IBLOCK_ID"))) {
                if (!$createdEvent) {
                    $arResult["CREATED_ERROR"] = "Y";
                }

                if (0) {
                    $arResult["CALENDAR_ERROR"] = "Y";
                } else {
                    $arResult["VALUE_STR"]="";
                    if(is_array($arElement["PROPERTIES"]["LINK_EVENT"]["VALUE"]))  $arResult["VALUE_STR"] = implode("|", $arElement["PROPERTIES"]["LINK_EVENT"]["VALUE"]);
                    $arResult["CONTROL_NAME"] = $strHTMLControlName["VALUE"];

                    $arEvents = CCalendarEvent::GetList(array(
                        "arFilter" => ["ID" => $arElement["PROPERTIES"]["LINK_EVENT"]["VALUE"]]
                    ));

                    foreach ($arEvents as $arEvent) {
                        if ($arEvent["ACTIVE"] === "N" || $arEvent["DELETED"] === "Y")
                            continue;

                        $arResult["EVENTS"][] = [
                            "ID" => $arEvent["ID"],
                            "DATE_FROM" => date("d.m.Y", strtotime($arEvent["DATE_FROM"])),
                            "DATETIME_FROM" => date("d.m.Y H:i", strtotime($arEvent["DATE_FROM"])),
                        ];
                    }
                }
            }
        }


        return self::getTemplate($arResult);

    }

    /**
     * Создание события через AJAX
     */
    public static function isAjaxCreateEvent()
    {
        if (!Loader::includeModule("calendar") || !Loader::includeModule("iblock"))
            return false;

        $request = Application::getInstance()->getContext()->getRequest();

        if ($request->get("ajaxCreateEvent") === "Y") {
            if ($arElement = self::getElement($request->get("ID"))) {
                //Продолжительность
                $duration = $arElement["PROPERTIES"]["DURATION"]["VALUE"];
                $duration = $duration > 0 ? $duration : self::$defaultDuration;
                $duration *= 60;

                //Свойства календаря
                $arSection = CIBlockSection::GetList([], ["ID" => $arElement["IBLOCK_SECTION_ID"], "IBLOCK_ID" => $arElement["IBLOCK_ID"]], false, ["*", "UF_CALENDAR_ID", "UF_CALENDAR_TYPE"])->Fetch();

                $rsCalType = CUserFieldEnum::GetList(array(), array("USER_FIELD_NAME"=>"UF_CALENDAR_TYPE", "ID" =>$arSection["UF_CALENDAR_TYPE"]));
                $arCalType = $rsCalType->GetNext();
                $arSection["UF_CALENDAR_TYPE"] = $arCalType["XML_ID"];

                $arElement["SECTION_DATA"] = $arSection;

                // Соберём информацию о напоминаниях
                $arRemindes = [];
                if (is_array($arElement["PROPERTIES"]["REMIND"]["VALUE_XML_ID"]) && !empty($arElement["PROPERTIES"]["REMIND"]["VALUE_XML_ID"])) {
                    foreach ($arElement["PROPERTIES"]["REMIND"]["VALUE_XML_ID"] as $remind) {
                        $arRemindes[] = [
                            "type" => "min",
                            "count" => $remind,
                        ];
                    }
                }

                //Создаём событие в календаре
                $arFields = [
                    "CAL_TYPE" => $arElement["SECTION_DATA"]["UF_CALENDAR_TYPE"],
                    "NAME" => htmlspecialchars_decode($arElement["NAME"]),
                    "OWNER_ID" => ($arElement["SECTION_DATA"]["UF_CALENDAR_TYPE"] === "group" ? $arElement["SECTION_DATA"]["UF_CALENDAR_ID"] : 0),
                    "LOCATION" => $arElement["PROPERTIES"]["PLACE"]["VALUE"],
                    "MEETING_HOST" => $arElement["PROPERTIES"]["HOST"]["VALUE"],
                    "CREATED_BY" => $arElement["PROPERTIES"]["HOST"]["VALUE"],
                    "DESCRIPTION" => strip_tags (htmlspecialchars_decode($arElement["DETAIL_TEXT"])),
                    "SECTIONS" => ($arElement["SECTION_DATA"]["UF_CALENDAR_TYPE"] === "group" ? "" : $arElement["SECTION_DATA"]["UF_CALENDAR_ID"]),
                    "DATE_FROM" => date("d.m.Y H:i:s", $request->get("datetime")),
                    "DATE_TO" => date("d.m.Y H:i:s", $request->get("datetime") + $duration),
                    "REMIND" => $arRemindes,
                ];

                $eventId = CCalendar::SaveEvent(
                    [
                        "arFields" => $arFields
                    ]
                );

                if ($eventId > 0) {
                    $arElement["PROPERTIES"]["LINK_EVENT"]["VALUE"][] = $eventId;
                    CIBlockElement::SetPropertyValues(
                        $request->get("ID"),
                        $request->get("IBLOCK_ID"),
                        implode("|", $arElement["PROPERTIES"]["LINK_EVENT"]["VALUE"]),
                        "LINK_EVENT"
                    );

                    return true;
                } else {
                    return false;
                }
            }
        }

        return true;
    }

    /**
     * Удаление привязки к событию через AJAX
     */
    public static function isAjaxDeleteEvent()
    {
        if (!Loader::includeModule("calendar") || !Loader::includeModule("iblock"))
            return [];

        $request = Application::getInstance()->getContext()->getRequest();

        if ($request->get("ajaxDeleteEventLink") === "Y") {
            if ($arElement = self::getElement($request->get("ID"))) {

                foreach ($arElement["PROPERTIES"]["LINK_EVENT"]["VALUE"] as $key => $val) {
                    if ($val == $request->get("eventLinkId") || !$val)
                        unset($arElement["PROPERTIES"]["LINK_EVENT"]["VALUE"][$key]);
                }

                CIBlockElement::SetPropertyValues(
                    $request->get("ID"),
                    $request->get("IBLOCK_ID"),
                    implode("|", $arElement["PROPERTIES"]["LINK_EVENT"]["VALUE"]),
                    "LINK_EVENT"
                );

                CCalendar::DeleteEvent($request->get("eventLinkId"));
            }
        }
    }

    /**
     * Получение элемента инфоблока
     */
    public static function getElement($id, $iblockId = 0)
    {
        if (!Loader::includeModule("iblock"))
            return [];

        $dbElement = CIBlockElement::GetList(
            [],
            ["ID" => $id]
        );

        if ($resElement = $dbElement->GetNextElement()) {
            $arElement = $resElement->GetFields();
            $arElement["PROPERTIES"] = $resElement->GetProperties();

            $arSection = CIBlockSection::GetList([], ["ID" => $arElement["IBLOCK_SECTION_ID"], "IBLOCK_ID" => $iblockId], false, ["*", "UF_CALENDAR_ID", "UF_CALENDAR_TYPE"])->Fetch();

            $rsCalType = CUserFieldEnum::GetList(array(), array("USER_FIELD_NAME"=>"UF_CALENDAR_TYPE", "ID" =>$arSection["UF_CALENDAR_TYPE"]));
            $arCalType = $rsCalType->GetNext();
            $arSection["UF_CALENDAR_TYPE"] = $arCalType["XML_ID"];

            $arElement["SECTION_DATA"] = $arSection;

            return $arElement;
        }
        else
            return false;
    }

    public static function ConvertToDB($arProperty, $value)
    {
        if(is_array($value['VALUE'])) $value['VALUE'] = implode("|", $value['VALUE']);
        return $value;
    }

    public static function ConvertFromDB($arProperty, $value)
    {
        $value["VALUE"] = explode("|", $value["VALUE"]);
        return $value;
    }

    /**
     * Подключение шаблона свойства
     */
    public static function getTemplate($arResult = [])
    {
        $template = "";

        ob_start();
        include __DIR__ . "/template.php";
        $template = ob_get_contents();
        ob_end_clean();

        return $template;
    }

}