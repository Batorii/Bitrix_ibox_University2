<?php

use Bitrix\Main\Config\Option;
use Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;

class PersonalCabinetProgramInfoCompetencies extends CBitrixComponent
{
    private int $iblockIprCompetence;
    private int $iblockCompetencies;
    private int $iblockActionsInProgram;
    private int $iblockEvalCompetence;
    private int $countCompletedAndEvaluatedCompetencies;
    private array $propertyCompetenceColorEnums;
    private array $arProgramCompetenciesIds;
    private array $arEnumsActionProgramTypes;
    private array $arEnumsEvalManagerTypes;

    /*    private array $*/

    public function __construct($component = null)
    {
        parent::__construct($component);

        $this->countCompletedAndEvaluatedCompetencies = 0;
        $this->iblockIprCompetence = Option::get("ithive.ipr", "ipr_iblock_competenties_in_ipr");
        $this->iblockCompetencies = Option::get("ithive.ipr", "ipr_iblock_competenties");
        $this->iblockActionsInProgram = Option::get("ithive.ipr", "ipr_iblock_actions_in_ipr");
        $this->iblockEvalCompetence = Option::get("ithive.ipr", "ipr_iblock_evals_in_ipr");
        $this->propertyCompetenceColorEnums = $this->getPropertyCompetenceColorEnums();
        $this->arEnumsActionProgramTypes = $this->getEnumsActionProgramTypes();
        $this->arEnumsEvalManagerTypes = $this->getEnumsEvalManagerTypes();
    }

    private function prepareParams(): bool
    {
        if (!isset($this->arParams["PROGRAM_ID"]) || (int)$this->arParams["PROGRAM_ID"] <= 0) {
            return false;
        }

        if (!isset($this->arParams["USER_ID"]) || (int)$this->arParams["USER_ID"] <= 0) {
            return false;
        }

        $this->arParams["HEADER_SHOW"] = isset($this->arParams["HEADER_SHOW"]) ? $this->arParams["HEADER_SHOW"] : "Y";

        return true;
    }

    private function getProgramCompetence(): array
    {
        $arIprCompetencies = [];
        $arCompetencies = [];
        if ($this->iblockIprCompetence > 0) {
            $arCompetenciesId = [];
            $resIprCompetencies = CIBlockElement::GetList(
                [],
                ["IBLOCK_ID" => $this->iblockIprCompetence, "PROPERTY_IPR" => $this->arParams["PROGRAM_ID"]],
                false,
                false,
                ["IBLOCK_ID", "ID", "PROPERTY_COMPETENCY"]
            );
            while ($competence = $resIprCompetencies->fetch()) {
                $this->arProgramCompetenciesIds[] = $competence["ID"];
                $arIprCompetencies[$competence["ID"]] = $competence;
                $arCompetenciesId[] = $competence["PROPERTY_COMPETENCY_VALUE"];
            }

            if (!empty($arCompetenciesId)) {
                $resCompetencies = CIBlockElement::GetList(
                    [],
                    ["IBLOCK_ID" => $this->iblockCompetencies, "ID" => $arCompetenciesId],
                    false,
                    false,
                    ["IBLOCK_ID", "ID", "NAME", "PROPERTY_ICON_CODE", "PROPERTY_ICON_COLOR"]
                );
                while ($competence = $resCompetencies->fetch()) {
                    $arCompetencies[$competence["ID"]] = $competence;
                }

                foreach ($arIprCompetencies as &$iprCompetence) {
                    $iconId = $arCompetencies[$iprCompetence["PROPERTY_COMPETENCY_VALUE"]]["PROPERTY_ICON_COLOR_ENUM_ID"];
                    $iprCompetence["NAME"] = $arCompetencies[$iprCompetence["PROPERTY_COMPETENCY_VALUE"]]["NAME"];
                    $colors = explode('-', $this->propertyCompetenceColorEnums[$iconId]["XML_ID"]);
                    $iprCompetence["ICON_COLOR_1"] = $colors[0];
                    $iprCompetence["ICON_COLOR_2"] = $colors[1];
                    $iprCompetence["STATUS"] = "NOT_COMPLETED";
                    $iprCompetence["SHORT_NAME"] = "";
                    $iprCompetence["ICON_CODE"] = $arCompetencies[$iprCompetence["PROPERTY_COMPETENCY_VALUE"]]["PROPERTY_ICON_CODE_VALUE"];
                    if (empty($iprCompetence["ICON_CODE"])) {
                        $iprCompetence["SHORT_NAME"] = $this->initShortCompetenceName($iprCompetence["NAME"]);
                    }
                }
            }
        }

        return $arIprCompetencies;
    }

    private function getPropertyCompetenceColorEnums(): array
    {
        $arPropertyEnums = [];
        $resPropertyEnums = CIBlockPropertyEnum::GetList(
            [],
            ["IBLOCK_ID" => $this->iblockCompetencies, "CODE" => "ICON_COLOR"]
        );
        while ($enum = $resPropertyEnums->fetch()) {
            $arPropertyEnums[$enum["ID"]] = $enum;
        }
        return $arPropertyEnums;
    }

    private function getEnumsActionProgramTypes(): array
    {
        $arEnumsActionProgramTypes = [];
        $resEnumsActionProgramTypes = CIBlockPropertyEnum::GetList(
            [],
            ["IBLOCK_ID" => $this->iblockActionsInProgram, "CODE" => "TYPE"]
        );
        while ($enum = $resEnumsActionProgramTypes->fetch()) {
            $arEnumsActionProgramTypes[$enum["XML_ID"]] = $enum["ID"];
        }

        return $arEnumsActionProgramTypes;
    }

    private function initProgramCompetenciesStatuses($arProgramCompetenciesIds)
    {
        $resActionsForCompetencies = CIBlockElement::GetList(
            ["PROPERTY_COMP" => "ASC"],
            ["IBLOCK_ID" => $this->iblockActionsInProgram, "PROPERTY_COMP" => $arProgramCompetenciesIds],
            false,
            false,
            ["IBLOCK_ID", "ID", "NAME", "PROPERTY_DATE_CLOSED", "PROPERTY_TYPE", "PROPERTY_COMP", "PROPERTY_ACT_ID"]
        );

        $arCompetenciesActionsStat = [];
        $onlyTests = true;
        while ($action = $resActionsForCompetencies->fetch()) {

            if ($action["PROPERTY_TYPE_ENUM_ID"] != $this->arEnumsActionProgramTypes["project"]
                && $action["PROPERTY_TYPE_ENUM_ID"] != $this->arEnumsActionProgramTypes["test"]
                && $action["PROPERTY_TYPE_ENUM_ID"] != $this->arEnumsActionProgramTypes["task"]) {
                $arCompetenciesActionsStat[$action["PROPERTY_COMP_VALUE"]][$action["ID"]] = $action["PROPERTY_DATE_CLOSED_VALUE"];
            } elseif ($action["PROPERTY_TYPE_ENUM_ID"] == $this->arEnumsActionProgramTypes["task"] && Loader::includeModule('tasks')) {
                $resTask = CTasks::GetList(
                    [],
                    ["ID" => $action["PROPERTY_ACT_ID_VALUE"]],
                    ["ID", "TITLE", "CLOSED_DATE"]
                );

                if (!empty($task = $resTask->fetch())) {
                    $arCompetenciesActionsStat[$action["PROPERTY_COMP_VALUE"]][$action["ID"]] = $task["CLOSED_DATE"];
                }
            }

            if ($onlyTests
                && $action["PROPERTY_TYPE_ENUM_ID"] != $this->arEnumsActionProgramTypes["test"]
                && $action["PROPERTY_TYPE_ENUM_ID"] != $this->arEnumsActionProgramTypes["course"]) {
                $onlyTests = false;
            }
        }

        foreach ($arCompetenciesActionsStat as $compId => $arStat) {
            $countActions = 0;
            $countCompletedActions = 0;
            foreach ($arStat as $actId => $dateClosed) {
                $countActions++;
                if (!empty($dateClosed)) {
                    $countCompletedActions++;
                }
            }

            if ($onlyTests && $countActions == $countCompletedActions) {
                $this->arResult["PROGRAM_COMPETENCIES"][$compId]["STATUS"] = "COMPLETED_AND_EVALUATED";
                $this->countCompletedAndEvaluatedCompetencies++;
            } elseif ($countActions == $countCompletedActions && $this->isManagerAssessment($compId)) {
                $this->arResult["PROGRAM_COMPETENCIES"][$compId]["STATUS"] = "COMPLETED_AND_EVALUATED";
                $this->countCompletedAndEvaluatedCompetencies++;
            } elseif ($countActions == $countCompletedActions) {

                $this->arResult["PROGRAM_COMPETENCIES"][$compId]["STATUS"] = "COMPLETED";
            }
        }
    }

    private function sortCompetenciesByStatus()
    {
        $valuesForSort = ["COMPLETED_AND_EVALUATED", "COMPLETED", "NOT_COMPLETED"];
        $tmpArray = [];
        foreach ($valuesForSort as $value) {
            foreach ($this->arResult["PROGRAM_COMPETENCIES"] as $competence) {
                if ($competence["STATUS"] == $value) {
                    $tmpArray[] = $competence;
                }
            }
        }

        $this->arResult["PROGRAM_COMPETENCIES"] = $tmpArray;
    }

    private function getEnumsEvalManagerTypes(): array
    {
        $arPropertyEnums = [];
        $resPropertyEnums = CIBlockPropertyEnum::GetList(
            [],
            ["IBLOCK_ID" => $this->iblockEvalCompetence, "CODE" => "RUK_POINT"]
        );
        while ($enum = $resPropertyEnums->fetch()) {
            $arPropertyEnums[$enum["XML_ID"]] = $enum["ID"];
        }

        return $arPropertyEnums;
    }

    private function isManagerAssessment($compId): bool
    {
        $result = false;

        $competenceManagerEval = CIBlockElement::GetList(
            [],
            ["IBLOCK_ID" => $this->iblockEvalCompetence, "PROPERTY_COMP_ID" => $compId, "PROPERTY_RUK_POINT" => [$this->arEnumsEvalManagerTypes["p2"], $this->arEnumsEvalManagerTypes["p3"]]],
            false,
            false,
            ["IBLOCK_ID", "ID", "PROPERTY_RUK_POINT"]
        )->fetch();

        if (!empty($competenceManagerEval)) {
            $result = true;
        }

        return $result;
    }

    private function initShortCompetenceName($fullName): string
    {
        $shortName = '';
        $pattern = '#[' . Loc::getMessage("PERSONAL_CABINET_PROGRAM_INFO_COMPETENCIES_REG") . ']+#'.BX_UTF_PCRE_MODIFIER;
        if (preg_match_all($pattern, $fullName, $m)) {
            foreach ($m[0] as $word) {
                $shortName .= mb_strtoupper(mb_substr($word, 0, 1));
            }
        }

        return mb_substr($shortName, 0, 2);
    }

    /**
     * @throws \Bitrix\Main\IO\FileNotFoundException
     */
    public function executeComponent(): void
    {
        if ($this->prepareParams()) {
            $this->arResult["PROGRAM_COMPETENCIES"] = $this->getProgramCompetence();
            if (count($this->arResult["PROGRAM_COMPETENCIES"]) > 0 && count($this->arProgramCompetenciesIds) > 0) {
                $this->initProgramCompetenciesStatuses($this->arProgramCompetenciesIds);
                $this->arResult["COUNT_COMPLETED_AND_EVALUATED_COMPETENCE"] = $this->countCompletedAndEvaluatedCompetencies;
                $this->sortCompetenciesByStatus();
                $this->arResult['FONTAWESOME_BRAND_ICONS'] = \IPR\Helpers\FontAwesome::getBrandsIconList();
            }

            $this->includeComponentTemplate();
        }
    }
}
