<?php

namespace IPR;

use \Bitrix\Main\Localization\Loc;

Loc::loadMessages(__FILE__);

/**
 * Class History
 *
 * @package IPR
 */
class History
{
    /**
     * add history data
     *
     * @param array $arFields
     *
     * @return void
     */
    public static function Add($arFields = [])
    {
        $arFields["CREATED"] = $arFields["CREATED"] ? $arFields["CREATED"] : new \Bitrix\Main\Type\DateTime();

        \IPR\HistoryTable::Add($arFields);
    }

    /**
     * get list of history
     *
     * @param array $arSort
     * @param array $arFilter
     *
     * @return array
     *
     * format:
        [
            [
                'ID' => 1,
                'ID_USER' => 1,
                'ID_IPR' => 13837,
                'EVENT' => 'create'
                ...
            ]
        ]
     */
    public static function GetList($arSort = [], $arFilter = [])
    {
        $arElements = [];

        $dbElements = \IPR\HistoryTable::GetList(["order" => $arSort, "filter" => $arFilter]);
        while ($arElement = $dbElements->Fetch()) {
            $arElements[] = $arElement;
        }

        return $arElements;
    }

    /**
     * save history data
     *
     * @todo refactor method to UserTable
     *
     * @param $elementId
     * @param $typeElement
     * @param $event
     * @param array $arProps
     *
     * @return void
     */
    public static function Save($elementId, $typeElement, $event, $arProps = [])
    {
        $userId = $GLOBALS["USER"]->GetID();

        $id_ipr = 0;
        $arComp = [];
        $arAct = [];
        switch ($typeElement) {
            case "ipr":
                $id_ipr = $elementId;
                break;

            case "ipr_comp":
                $arComp = \CIBlockElement::GetList([], ["ID" => $elementId], false, false, ["NAME", "PROPERTY_IPR"])->Fetch();
                $id_ipr = $arComp["PROPERTY_IPR_VALUE"];
                break;

            case "ipr_actions":
                $arAction = \CIBlockElement::GetList([], ["ID" => $elementId])->GetNextElement();
                $arActIpr = $arAction->GetFields();
                $arActIpr["PROPERTIES"] = $arAction->GetProperties();

                $arAct = Action::getActionInfo($arActIpr);

                $arIprComp = \CIBlockElement::GetList(
                    [],
                    ["ID" => $arActIpr["PROPERTIES"]["COMP"]["VALUE"]],
                    false,
                    false,
                    ["NAME", "PROPERTY_IPR", "PROPERTY_COMPETENCY"]
                )->fetch();

                $arComp = \CIBlockElement::GetByID($arIprComp["PROPERTY_COMPETENCY_VALUE"])->fetch();

                $id_ipr = $arIprComp["PROPERTY_IPR_VALUE"];

                break;
        }


        switch ($event) {
            case "delete":
                $note = "";

                if ($typeElement == "ipr")
                    $note = Loc::getMessage("HISTORY_RECORD_IPR_DELETED");

                if ($typeElement == "ipr_comp")
                    $note = Loc::getMessage("HISTORY_RECORD_IPR_COMP_DELETED", array("#COMP_NAME#" => $arComp["NAME"]));

                if ($typeElement == "ipr_actions")
                    $note = Loc::getMessage("HISTORY_RECORD_IPR_ACTION_DELETED", array("#ACTION_NAME#" => $arAct["NAME"], "#COMP_NAME#" => $arComp["NAME"]));

                self::Add([
                    "ID_ELEMENT" => $elementId,
                    "ID_USER" => $userId,
                    "ID_IPR" => $id_ipr,
                    "TYPE_ELEMENT" => $typeElement,
                    "EVENT" => $event,
                    "NOTE" => $note
                ]);

                break;

            case "create":
                $note = "";

                if ($typeElement == "ipr")
                    $note = Loc::getMessage("HISTORY_RECORD_IPR_CREATED");

                if ($typeElement == "ipr_comp")
                    $note = Loc::getMessage("HISTORY_RECORD_IPR_COMP_CREATED", array("#COMP_NAME#" => $arComp["NAME"]));

                if ($typeElement == "ipr_actions"){
                    $note = Loc::getMessage("HISTORY_RECORD_IPR_ACTION_CREATED", array("#ACTION_NAME#" => $arAct["NAME"], "#COMP_NAME#" => $arComp["NAME"]));
                }

                self::Add([
                    "ID_ELEMENT" => $elementId,
                    "ID_USER" => $userId,
                    "ID_IPR" => $id_ipr,
                    "TYPE_ELEMENT" => $typeElement,
                    "EVENT" => $event,
                    "NOTE" => $note
                ]);

                break;

            case "update":
                $arElementProps = [];

                if ($dbElement = \CIBlockElement::GetList([], ["ID" => $elementId])->GetNextElement()) {
                    $arElement["PROPERTIES"] = $dbElement->GetProperties();

                    foreach ($arElement["PROPERTIES"] as $arProp) {
                        $arElementProps[$arProp["CODE"]] = $arProp;
                    }
                }

                $arDBProps = [];

                if (!substr_count($typeElement, "ipr"))
                    $typeElement = "ipr_" . $typeElement;
                $dbProps = \CIBlockProperty::GetList([], ["ACTIVE" => "Y", "IBLOCK_CODE" => $typeElement]);
                while ($arDBProp = $dbProps->Fetch()) {
                    $arDBProps[$arDBProp["CODE"]] = $arDBProp;
                }

                foreach ($arProps as $key => $prop) {
                    $currentProp = $arElementProps[$key];
                    //$currentProp = $currentProp["VALUE_ENUM_ID"] ? $currentProp["VALUE_ENUM_ID"] : $currentProp["VALUE"];
                    $currentProp = $currentProp["VALUE"];
                    if (is_array($currentProp) && $currentProp["TEXT"])
                        $currentProp = $currentProp["TEXT"];

                    $nameProp = $arDBProps[$key]["NAME"];

                    if ($typeElement == "ipr_comp")
                        $nameProp = Loc::getMessage("HISTORY_RECORD_PROP_IN_COMP", array("#NAME_PROP#" => $nameProp, "#COMP_NAME#" => $arComp["NAME"]));

                    if ($typeElement == "ipr_actions")
                        $nameProp = Loc::getMessage("HISTORY_RECORD_PROP_IN_ACTION_IN_COMP", array("#NAME_PROP#" => $nameProp, "#ACTION_NAME#" => $arAct["NAME"], "#COMP_NAME#" => $arComp["NAME"]));

                    if ($arDBProps[$key]["PROPERTY_TYPE"] == "L")
                        $prop = \CIBlockPropertyEnum::GetList([], ["ID" => $prop])->Fetch()["VALUE"];

                    if ($prop != $currentProp) {

                        if ((string)$key === "CUR_MANAGER"){

                            $rsCurrentManager = \CUser::GetByID($currentProp)->fetch();
                            $currentProp = "<a href='/company/personal/user/$currentProp/'>" . $rsCurrentManager["LAST_NAME"] . " " . $rsCurrentManager["NAME"] . "</a>";

                            $rsNewManager = \CUser::GetByID($prop)->fetch();
                            $prop = "<a href='/company/personal/user/$prop/'>" . $rsNewManager["LAST_NAME"] . " " . $rsNewManager["NAME"] . "</a>";
                        }

                        self::Add([
                            "ID_ELEMENT" => $elementId,
                            "ID_USER" => $userId,
                            "ID_IPR" => $id_ipr,
                            "TYPE_ELEMENT" => $typeElement,
                            "EVENT" => $event,
                            "PROP" => $nameProp,
                            "BEFORE" => $currentProp,
                            "AFTER" => $prop
                        ]);
                    }

                }

                break;
        }
    }
}
