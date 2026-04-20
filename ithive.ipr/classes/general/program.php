<?php

namespace IPR;

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Iblock\ORM\CommonElementTable;
use Bitrix\Main\ArgumentException;
use Bitrix\Main\Loader;
use Bitrix\Main\LoaderException;
use Bitrix\Main\ObjectPropertyException;
use Bitrix\Main\SystemException;
use Bitrix\Main\UserTable;
use Bitrix\Main\Config\Option;
use Bitrix\Iblock\Iblock;
use IPR\Common;

/**
 * Class Program
 *
 * @package IPR
 */
class Program
{
    /**
     * We get an ID iblock program
     *
     * @return int
     **/
    public static function getProgramIblockId(): int
    {
        $iblockId = 0;
        $options = Common::getForModuleListOptionData(["ithive.ipr"]);

        if (!empty($options) && array_key_exists("ipr_program_templates", $options["ithive.ipr"])) {
            $iblockId = $options["ithive.ipr"]["ipr_program_templates"];
        }

        return $iblockId;
    }

    /**
     * Get programs
     *
     * @param array $arFilter
     * @return array
     */
    public static function getProgramList($arFilter = []): array
    {
        $arResult = [];
        $iblockId = self::getProgramIblockId();
        $arFilter["ACTIVE"] = "Y";
        $arSelect = [
            "ID",
            "NAME",
            "PROGRAM_TYPE_" => "PROGRAM_TYPE.ITEM",
            "TARGET_FUNCTION_" => "TARGET_FUNCTION",
            "TARGET_POSITION_" => "TARGET_POSITION.ELEMENT",
            "NEXT_PROGRAM_" => "NEXT_PROGRAM.ELEMENT",
            "COMPETENCIES_" => "COMPETENCIES",
			"DEADLINE_COMPETENCE" => "COMPETENCE_DEADLINE.VALUE",
            "DEADLINE_PROGRAM" => "DEADLINE.VALUE",
            "SEND_BOSS" => "SEND_BOSS_AGREEMENT.VALUE"
        ];

        if ($iblockId !== 0) {
            $ibClass = Iblock::wakeUp($iblockId)->getEntityDataClass();

            $res = $ibClass::getList([
                "select" => $arSelect,
                "filter" => $arFilter
            ])->fetchAll();

            if (!empty($res)) {
                foreach ($res as $row) {
                    $arResult[$row["ID"]]["ID"] = $row["ID"];
                    $arResult[$row["ID"]]["NAME"] = $row["NAME"];
                    $arResult[$row["ID"]]["PROGRAM_TYPE"]["ID"] = $row["PROGRAM_TYPE_PROPERTY_ID"];
                    $arResult[$row["ID"]]["PROGRAM_TYPE"]["XML_ID"] = $row["PROGRAM_TYPE_XML_ID"];
                    $arResult[$row["ID"]]["TARGET_FUNCTION"] = $row["TARGET_FUNCTION_VALUE"];
                    $arResult[$row["ID"]]["TARGET_POSITION"]["ID"] = $row["TARGET_POSITION_ID"];
                    $arResult[$row["ID"]]["TARGET_POSITION"]["ACTIVE"] = $row["TARGET_POSITION_ACTIVE"];
                    $arResult[$row["ID"]]["TARGET_POSITION"]["NAME"] = $row["TARGET_POSITION_NAME"];
                    $arResult[$row["ID"]]["NEXT_PROGRAM"]["ID"] = $row["NEXT_PROGRAM_ID"];
                    $arResult[$row["ID"]]["NEXT_PROGRAM"]["ACTIVE"] = $row["NEXT_PROGRAM_ACTIVE"];
                    $arResult[$row["ID"]]["NEXT_PROGRAM"]["NAME"] = $row["NEXT_PROGRAM_NAME"];
                    $arResult[$row["ID"]]["COMPETENCIES"] = (!empty($row["DEADLINE_COMPETENCE"])) ? unserialize($row["DEADLINE_COMPETENCE"]) : [];

                    if (!empty($arResult[$row["ID"]]["COMPETENCIES"])) {
                        foreach ($arResult[$row["ID"]]["COMPETENCIES"] as $key => $value) {
                            $arResult[$row["ID"]]["COMPETENCIES"][$key] = Common::getDeadlineDate((int) $value);
                        }
                    }

                    $arResult[$row["ID"]]["DEADLINE_PROGRAM"] = (int) $row["DEADLINE_PROGRAM"];
                    $arResult[$row["ID"]]["SEND_BOSS"] = $row["SEND_BOSS"];
                }
            }
        }

        return $arResult;
    }

    /**
     * Programs of a certain type
     *
     * @param string $type
     * @return array
     */
    public static function getProgramType(string $type = "ipr"): array
    {
        $arResult = [];
        $allProgram = self::getProgramList();
        $programType = ($type === "pis") ? "PROGRAM_PIS" : "PROGRAM_IPR";

        if (!empty($allProgram)) {
            foreach ($allProgram as $key => $program) {
                if ($program["PROGRAM_TYPE"]["XML_ID"] === $programType) {
                    $arResult[$key] = $program;
                }
            }
        }

        return $arResult;
    }
}