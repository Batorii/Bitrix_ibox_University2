<?php

if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Main\ArgumentException;
use Bitrix\Main\Config\Option;
use Bitrix\Main\LoaderException;
use Bitrix\Main\ObjectPropertyException;
use Bitrix\Main\SystemException;
use Bitrix\Iblock\SectionElementTable;
use Bitrix\Main\UserTable;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Loader;
use Bitrix\Main\Engine\CurrentUser;

use IPR\Element;
use IPR\Common;
use IPR\Competency;

use \ITHive\Assessment360\Action as Action360;

/** @var CBitrixComponent $this */
/** @var array $this - >arParams */
/** @var array $this - >arResult */
/** @var string $componentPath */
/** @var string $componentName */
/** @var string $componentTemplate */
/** @global CDatabase $DB */
/** @global CUser $USER */

/** @global CMain $APPLICATION */
class CompetenceListComponent extends CBitrixComponent
{
    # region Properties
    private string $templateId = '';
    private array $errorParameterIdTemplateList = [];
    private array $competenceIdList = [];
    private array $dependedModuleList = [
        'calendar',
        'ithive.assessment360',
        'ithive.ipr',
    ];
    private string $weekHolidays;
    private string $yearHolidays;
    private string $yearWorkdays;
    # endregion

    # region Common
    /**
     * Execute component
     *
     * @return void
     * @throws ArgumentException
     * @throws ObjectPropertyException
     * @throws SystemException
     * @throws LoaderException
     */
    public function executeComponent(): void
    {
        $this->templateId = $this->getTemplateName();
        $this->checkRequiredParametersForTemplate();
        if (count($this->errorParameterIdTemplateList) > 0) {
            $this->showErrors();
        } else {
            $this->arResult['COMMON_NODE_ID'] = Common::getCommonNodeId($this);
            $this->arResult['COMPETENCE_LIST'] = $this->getCompetenceList();
            $this->arResult['ASSESSMENT_360_ENABLED'] = Loader::includeModule('ithive.assessment360');
            if ($this->templateId !== '.default') {
                $this->addAdditionalDataForCompetenceListByTemplate();
            }
            $this->includeComponentTemplate();
        }
    }
    # endregion

    # region Logic
    /**
     * Check required parameters for current component template
     * @return void
     * @throws ArgumentException
     * @throws LoaderException
     */
    private function checkRequiredParametersForTemplate(): void
    {
        if (!array_key_exists('MODULE_LIST_STATUS', $this->arParams)) {
            $this->arParams['MODULE_LIST_STATUS'] = Common::getModuleStatusList($this->dependedModuleList);
        }

        if (!array_key_exists('MODULE_LIST_OPTION', $this->arParams)) {
            $this->arParams['MODULE_LIST_OPTION'] = Common::getForModuleListOptionData($this->dependedModuleList);
        }

        $this->arResult['MODULE_LIST_OPTION'] = $this->arParams['MODULE_LIST_OPTION'];

        $this->arResult["USER_ID"] = array_key_exists(
            "USER_ID",
            $this->arParams
        ) ? (int)$this->arParams["USER_ID"] : CurrentUser::get()->getId();
        switch ($this->templateId) {
            case '.default':
                break;
            case 'position':
                if (!array_key_exists('POSITION', $this->arParams)) {
                    $this->errorParameterIdTemplateList[] = 'POSITION';
                }
                break;
            case 'ipr':
                $this->arResult["COMPETENCIES_IPR"] = $this->arParams["COMPETENCIES_IPR"];
                $this->arResult["TYPE_IPR"] = $this->arParams["TYPE_IPR"];
                break;
        }
    }

    /**
     * Show errors
     *
     * @return void
     */
    private function showErrors(): void
    {
        ShowError(
            Loc::getMessage(
                'ERROR_REQUIRED_PARAMETERS_FOR_TEMPLATE',
                [
                    '#TEMPLATE_ID#' => $this->templateId
                ]
            )
        );
        foreach ($this->errorParameterIdTemplateList as $parameterId) {
            ShowError(Loc::getMessage('ERROR_NOT_SET_PARAMETER_FOR_TEMPLATE', ['#PARAMETER_ID#' => $parameterId]));
        }
    }

    /**
     * Get default competence list
     *
     * @return array
     * @throws ArgumentException
     * @throws ObjectPropertyException
     * @throws SystemException
     */
    private function getCompetenceList(): array
    {
        $arSections = [];
        $iblock = $this->arResult["MODULE_LIST_OPTION"]["ithive.ipr"]["ipr_iblock_competenties"];
        $rsSection = \CIBlockSection::GetTreeList(
            [
                'IBLOCK_ID' => $iblock,
                '=ACTIVE' => 'Y'
            ],
            ['ID', 'CODE', 'NAME', 'DEPTH_LEVEL', 'UF_COLOR', 'IBLOCK_SECTION_ID']
        );
        while ($arSection = $rsSection->fetch()) {
            if(!$arSection['UF_COLOR']){
                $arSection['UF_COLOR'] =  $arSections[$arSection["IBLOCK_SECTION_ID"]]['UF_COLOR'];
            }
            $arSections[$arSection["ID"]] = $arSection;
        }

        //check parent section active
        foreach ($arSections as $k => $item) {
            if (
                $item['IBLOCK_SECTION_ID']
                && empty($arSections[$item['IBLOCK_SECTION_ID']])
            ) {
                unset($arSections[$k]);
            }
        }

        $arBinds = [];
        $rsBinds = SectionElementTable::getList(['filter' => ['IBLOCK_SECTION_ID' => array_keys($arSections)]]);
        while ($bind = $rsBinds->fetch()) {
            $arBinds[$bind['IBLOCK_ELEMENT_ID']][] = $bind['IBLOCK_SECTION_ID'];
        }
        $arItems = [];
        $select = [
            'ID',
            'NAME',
            'PREVIEW_TEXT',
            'SORT'
        ];
        if ($this->arResult['ASSESSMENT_360_ENABLED']) {
            $select['INDICATORS_ENABLE_POINTS_'] = 'INDICATORS_ENABLE_POINTS';
        }
        $query = Common::getEntityDataClassIB($iblock)::getList([
            'order' => ['SORT' => 'ASC', 'NAME'=>'ASC'],
            'select' => $select,
            'filter' => ['=ACTIVE' => 'Y']
        ]);
        while ($arItem = $query->fetch()) {
            $number = 1;
            foreach ($arBinds[$arItem['ID']] as $sectionId) {
                $arItem['NUMBER'] = $number;
                $arItems[$sectionId][$arItem['ID']] = $arItem;
                $number++;
                $this->competenceIdList[] = $arItem['ID'];
            }
        }
        foreach ($arSections as &$arSection) {
            if ($arItems[$arSection["ID"]]) {
                $arSection["ITEMS"] = $arItems[$arSection["ID"]];
            }
            if ($arSection['IBLOCK_SECTION_ID'] > 0) {
                $arSections[$arSection['IBLOCK_SECTION_ID']]['CHILDREN'][] = $arSection["ID"];
            }
        }

        $this->deleteSection($arSections);

        unset($arSection, $arItems);
        return $arSections;
    }

    /**
     * Add additional data if component template !== .default
     *
     * @return void
     * @throws ArgumentException
     * @throws LoaderException
     * @throws ObjectPropertyException
     * @throws SystemException
     */
    private function addAdditionalDataForCompetenceListByTemplate(): void
    {
        switch ($this->templateId) {
            case 'position':
                $this->addDataPositionCompetenceNeedReceive();
                if ($this->arResult['ASSESSMENT_360_ENABLED']) {
                    $this->addIndicatorsDataForCompetenceList();
                }
                $this->addCompetenceLevelsNormalData();
                break;
            case 'ipr':
                if ($this->arResult['ASSESSMENT_360_ENABLED']) {
                    $this->arResult['MODULE_LIST_OPTION']['ithive.assessment360'] = Action360::getOptionModules();
                    $this->arResult['ASSESSMENT_360_MINIMUM_SCORE_ADD'] =
                        $this->arResult['MODULE_LIST_OPTION']['ithive.assessment360']['assessment_360_minimum_score_add'];
                }

                $this->arResult["COMPETENCIES_USER"] = Competency::getStatusUserCompetence($this->arResult['USER_ID']);
                $this->arResult["COMPETENCIES_LIST"] = $this->getCompitentionsList();
                $this->getHolidaysAndWorkDays();
                $this->arResult['DEFAULT_DEADLINE_DATE'] = Common::getDeadlineDate();
                $this->checkCompetencies();
                break;
        }
    }
    # endregion

    # region Template - ipr
    /**
     * Competencies check default
     *
     * @return void
     * @throws ArgumentException
     * @throws LoaderException
     * @throws ObjectPropertyException
     * @throws SystemException
     */
    private function checkCompetencies(): void
    {
        $this->arResult["COMPETENCIES_CHECKED"] = [];
        $this->arResult["COMPETENCIES_DISABLED"] = [];
        $this->arResult["COMPETENCIES_TERM"] = [];

        if (!empty($this->arResult["COMPETENCIES_IPR"]["PARAMS"])) {
            foreach ($this->arResult["COMPETENCIES_IPR"]["PARAMS"] as $compId => $values) {
                if (in_array("CHECKED", $values)) {
                    $this->arResult["COMPETENCIES_CHECKED"][] = $compId;
                }

                if (in_array("DISABLED", $values)) {
                    $this->arResult["COMPETENCIES_DISABLED"][] = $compId;
                }

                if (array_key_exists("TERM", $values)) {
                    $this->arResult["COMPETENCIES_TERM"][$compId] = !empty($values["TERM"]) ? Common::getDeadlineDate(
                        $values["TERM"]
                    ) : $this->arResult['DEFAULT_DEADLINE_DATE'];
                    $this->arResult["COMPETENCIES_IPR"]["PARAMS"][$compId]["TERM"] = $this->arResult["COMPETENCIES_TERM"][$compId];
                }
            }
        }

        if ($this->arResult["TYPE_IPR"] === "position") {
            if (!empty($this->arResult["COMPETENCIES_IPR"]["POSITION"])) {
                foreach ($this->arResult["COMPETENCIES_IPR"]["POSITION"] as $compId) {
                    if (!array_key_exists($compId, $this->arResult["COMPETENCIES_USER"])) {
                        $this->arResult["COMPETENCIES_CHECKED"][] = $compId;
                        $this->arResult["COMPETENCIES_DISABLED"][] = $compId;
                    } else {
                        if ($this->arResult["COMPETENCIES_USER"][$compId] === "received") {
                            $this->arResult["COMPETENCIES_CHECKED"][] = $compId;
                        }
                    }
                }
            }
        } else {
            if ($this->arResult["TYPE_IPR"] !== "free") {
                if (!empty($this->arResult["COMPETENCIES_IPR"]["TEMPLATE"])) {
                    foreach ($this->arResult["COMPETENCIES_IPR"]["TEMPLATE"] as $compId => $term) {
                        if (!array_key_exists($compId, $this->arResult["COMPETENCIES_USER"])) {
                            $this->arResult["COMPETENCIES_CHECKED"][] = $compId;
                            $this->arResult["COMPETENCIES_DISABLED"][] = $compId;
                            $this->arResult["COMPETENCIES_TERM"][$compId] = $term;
                        }
                    }
                }
            }
        }

        if (!empty($this->arResult["COMPETENCIES_CHECKED"])) {
            $this->arResult["COMPETENCIES_CHECKED"] = array_unique($this->arResult["COMPETENCIES_CHECKED"]);
        }

        if (!empty($this->arResult["COMPETENCIES_DISABLED"])) {
            $this->arResult["COMPETENCIES_DISABLED"] = array_unique($this->arResult["COMPETENCIES_DISABLED"]);
        }
    }
    # endregion

    # region Template - Position
    /**
     * Add position competence the need to receive
     *
     * @return void
     */
    private function addDataPositionCompetenceNeedReceive(): void
    {
        foreach ($this->arResult['COMPETENCE_LIST'] as &$arSections) {
            foreach ($arSections['ITEMS'] as &$competenceData) {
                $competenceData['POSITION_LEVEL'] = 'NO_NEED';
                if (!empty($this->arParams['POSITION']['PROPERTIES']['COMP_REQ']['VALUE']) && in_array(
                        $competenceData['ID'],
                        $this->arParams['POSITION']['PROPERTIES']['COMP_REQ']['VALUE']
                    )) {
                    $competenceData['POSITION_LEVEL'] = 'REQUIRED';
                } elseif (!empty($this->arParams['POSITION']['PROPERTIES']['COMP_RECOM']['VALUE']) && in_array(
                        $competenceData['ID'],
                        $this->arParams['POSITION']['PROPERTIES']['COMP_RECOM']['VALUE']
                    )) {
                    $competenceData['POSITION_LEVEL'] = 'RECOMMENDED';
                }
            }
        }
    }

    /**
     * Add indicators data for competences
     *
     * @return void
     * @throws ArgumentException
     * @throws LoaderException
     * @throws ObjectPropertyException
     * @throws SystemException
     */
    private function addIndicatorsDataForCompetenceList(): void
    {
        $competenceIndicatorRelation = Competency::getIndicatorsDataForCompetence($this->competenceIdList);
        $preparedCompetenceIndicatorsData = Competency::getPreparedCompetenceIndicatorsData(
            $competenceIndicatorRelation
        );
        foreach ($this->arResult['COMPETENCE_LIST'] as &$arSections) {
            foreach ($arSections['ITEMS'] as &$competenceData) {
                $competenceData['INDICATORS'] = $preparedCompetenceIndicatorsData[$competenceData['ID']];
            }
        }
    }

    /**
     * Get position competence levels
     *
     * @return void
     */
    private function addCompetenceLevelsNormalData(): void
    {
        $this->arResult['COMPETENCE_LEVELS'] =
            unserialize(
                $this->arParams['POSITION']['PROPERTIES']['COMPETENCE_LEVELS']['~VALUE'],
                ["allowed_classes" => true]
            );
    }
    # endregion

    /**
     * Get section compitention
     *
     * @return array
     * @throws \Bitrix\Main\ArgumentNullException
     * @throws \Bitrix\Main\ArgumentOutOfRangeException
     */
    function getCompitentionsList()
    {
        $arSections = [];
        $iblock = $this->arResult["MODULE_LIST_OPTION"]["ithive.ipr"]["ipr_iblock_competenties"];
        $rsSection = \CIBlockSection::GetTreeList(
            [
                'IBLOCK_ID' => $iblock,
                '=ACTIVE' => 'Y'
            ],
            ['ID', 'CODE', 'NAME', 'DEPTH_LEVEL', 'UF_COLOR', 'IBLOCK_SECTION_ID']
        );

        while ($arSection = $rsSection->fetch()) {
            if(!$arSection['UF_COLOR']){
                $arSection['UF_COLOR'] =  $arSections[$arSection["IBLOCK_SECTION_ID"]]['UF_COLOR'];
            }
            $arSections[$arSection["ID"]] = $arSection;
        }

        foreach ($arSections as $key => $value) {
            if ($value["IBLOCK_SECTION_ID"] && !$arSections[$value["IBLOCK_SECTION_ID"]]) {
                unset($arSections[$key]);
            }
        }
        //endregion

        $arBinds = [];
        $rsBinds = SectionElementTable::getList(['filter' => ['IBLOCK_SECTION_ID' => array_keys($arSections)]]);
        while ($bind = $rsBinds->fetch()) {
            $arBinds[$bind['IBLOCK_ELEMENT_ID']][] = $bind['IBLOCK_SECTION_ID'];
        }
        //region get elements compitention

        $arItems = [];
        $productIterator = Common::getEntityDataClassIB($iblock)::getList([
            'order' => ['SORT' => 'ASC', 'NAME'=>'ASC'],
            'select' => ['ID', 'NAME', 'PREVIEW_TEXT'],
            'filter' => ['=ACTIVE' => 'Y']
        ]);
        while ($arItem = $productIterator->fetch()) {
            $number = 1;
            foreach ($arBinds[$arItem['ID']] as $sectionId) {
                $arItem['NUMBER'] = $number;
                $arItems[$sectionId][$arItem['ID']] = $arItem;
                $arItems[$sectionId][$arItem['ID']]["ITEM_USER_STATUS"] = array_key_exists(
                    $arItem['ID'],
                    $this->arResult["COMPETENCIES_USER"]
                ) ? $this->arResult["COMPETENCIES_USER"][$arItem['ID']] : "not_received";
                $number++;
            }
        }
        //endregion

        if ($this->arResult["ASSESSMENT_360_ENABLED"]) {
            $info = Competency::applyAssessmentInfo($arItems, $this->arResult["USER_ID"]);
            $arItems = $info['COMPETENTIES'];
        }

        foreach ($arSections as &$arSection) {
            if ($arItems[$arSection["ID"]]) {
                $arSection["ITEMS"] = $arItems[$arSection["ID"]];
            }
            if ($arSection['IBLOCK_SECTION_ID'] > 0) {
                $arSections[$arSection['IBLOCK_SECTION_ID']]['CHILDREN'][] = $arSection["ID"];
            }
        }

        $this->deleteSection($arSections);

        unset($arSection);
        unset($arItems);
        return $arSections;
    }

    /**
     * Add to result data holidays and work days from calendar options
     *
     * @return void
     */
    private function getHolidaysAndWorkDays(): void
    {
        if (!array_key_exists('week_holidays', $this->arResult['MODULE_LIST_OPTION']['calendar'])) {
            $this->weekHolidays = 'SA|SU';
        } else {
            $this->weekHolidays = $this->arResult['MODULE_LIST_OPTION']['calendar']['week_holidays'];
        }
        if (!array_key_exists('year_holidays', $this->arResult['MODULE_LIST_OPTION']['calendar'])) {
            $this->yearHolidays = '1.01,2.01,7.01,23.02,8.03,1.05,9.05,12.06,4.11';
        } else {
            $this->yearHolidays = $this->arResult['MODULE_LIST_OPTION']['calendar']['year_holidays'];
        }
        if (!array_key_exists('year_workdays', $this->arResult['MODULE_LIST_OPTION']['calendar'])) {
            $this->yearWorkdays = '31.12';
        } else {
            $this->yearWorkdays = $this->arResult['MODULE_LIST_OPTION']['calendar']['year_workdays'];
        }
    }
    # endregion

    /**
     * Deletes empty and inactive partitions
     *
     * @param array $arSections
     * 
     * @return array
     */
    private function deleteSection(array &$arSections = []): array
    {
        if ($arSections) {
            $deleteFunction = function($id) use($arSections) {
                if (
                    !array_key_exists($id, $arSections) ||
                    !array_key_exists("NAME", $arSections[$id]) ||
                    (
                        (!array_key_exists("CHILDREN", $arSections[$id]) || !$arSections[$id]["CHILDREN"]) &&
                        (!array_key_exists("ITEMS", $arSections[$id]) || !$arSections[$id]["ITEMS"])
                    )
                ) {
                    return true;
                }

                return false;
            };

            foreach ($arSections as $id => $section) {
                $del = $deleteFunction($id);

                if ($del) {
                    unset($arSections[$id]);
                } else if (array_key_exists("CHILDREN", $section) && $section["CHILDREN"]) {
                    foreach ($section["CHILDREN"] as $key => $child) {
                        $del = $deleteFunction($child);

                        if ($del) {
                            unset($section["CHILDREN"][$key]);
                            unset($arSections[$child]);
                        }
                    }

                    if (empty($section["CHILDREN"]) && (!array_key_exists("ITEMS", $arSections[$id]) || !$arSections[$id]["ITEMS"])) {
                        unset($arSections[$id]);
                    }
                }
            }
        }

        return $arSections;
    }
}