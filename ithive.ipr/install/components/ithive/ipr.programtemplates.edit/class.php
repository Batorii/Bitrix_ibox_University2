<?php

use Bitrix\Main\LoaderException;
use Bitrix\Main\SystemException;
use Bitrix\Main\ArgumentException;
use Bitrix\Main\ArgumentNullException;
use Bitrix\Main\ObjectPropertyException;
use Bitrix\Main\ArgumentOutOfRangeException;

use Bitrix\Main\Error;
use Bitrix\Main\Loader;
use Bitrix\Main\Config\Option;
use Bitrix\Iblock\ElementTable;
use Bitrix\Main\ErrorCollection;
use Bitrix\Main\Localization\Loc;
use Bitrix\Iblock\Elements\ElementProgramTemplatesTable;

use IPR\Element;
use IPR\ExtendedFields;

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

/**
 * @global CMain $APPLICATION
 */

Loc::loadMessages(__FILE__);

class IPRProgramsEdit extends CBitrixComponent
{
    private ErrorCollection $errors;
    private $requiredModuleList = [
        'ithive.ipr',
        'iblock',
        'lists'
    ];
    private $requiredOptionList = [
        'ithive.ipr' => [
            'ipr_iblock_positions'
        ]
    ];

    private $exFields = [];

    # region Common
    /**
     * Execute component
     *
     * @return void
     * @throws ArgumentException
     * @throws ArgumentNullException
     * @throws ArgumentOutOfRangeException
     * @throws LoaderException
     * @throws ObjectPropertyException
     * @throws SystemException
     */
    public function executeComponent()
    {
        if ($this->processErrors()) {
            $this->arResult['COMPETENCE_LIST'] = $this->getCompetenciesList();
            $this->arResult['DEADLINE_PERIOD_LIST'] = $this->getDeadlinePeriod();
            $this->arResult['POSITION_LIST'] = $this->getPositionList();
            $this->exFields = ExtendedFields::getExtendedFields();
            $this->arResult['EX_FIELDS'] = $this->exFields;
            $this->arResult['ACTION'] = $this->arParams["ACTION"];
            if ($this->arParams['ACTION'] == 'edit') {
                $this->getEditableProgram($this->arParams['TEMPLATE_ID']);
                $this->arResult['PROGRAM_ID'] = $this->arParams['TEMPLATE_ID'];
            }
            $this->arResult['PROGRAM_LIST'] = $this->getProgramList();
            $this->includeComponentTemplate();
        }
    }

    /**
     * Check and process errors before component execution
     *
     * @return bool
     * @throws ArgumentNullException
     * @throws LoaderException
     */
    private function processErrors(): bool
    {
        $this->errors = new ErrorCollection();
        // Check modules
        foreach ($this->requiredModuleList as $moduleId)
        {
            if (!Loader::includeModule($moduleId)) {
                $this->errors->setError(new Error(Loc::getMessage('REQUIRED_MODULE_NOT_INSTALLED', ['#MODULE_TITLE#' => $moduleId])));
            }
        }
        // Check options
        foreach ($this->requiredOptionList as $moduleId => $requiredModuleOptionList)
        {
            $moduleOptionList = Option::getForModule($moduleId);
            foreach ($moduleOptionList as $optionTitle => $optionValue) {
                if (in_array($optionTitle, $this->requiredOptionList[$moduleId])) {
                    if (empty($optionValue)) {
                        $this->errors->setError(
                            new Error(
                                Loc::getMessage(
                                    'REQUIRED_OPTION_NOT_SET',
                                    [
                                        '#OPTION_TITLE#' => $optionTitle,
                                        '#MODULE_TITLE#' => $moduleId
                                    ]
                                )
                            )
                        );
                    }
                }
            }
        }
        // Check errors
        if (!$this->errors->isEmpty()) {
            foreach ($this->errors as $error)
            {
                ShowError($error->getMessage());
            }
            return false;
        } else {
            return true;
        }

    }
    # endregion

    # region Competence
    /**
     * Get competencies list
     *
     * @return array
     * @throws ArgumentNullException
     * @throws ArgumentException
     * @throws ArgumentOutOfRangeException
     * @throws ObjectPropertyException
     * @throws SystemException
     */
    private function getCompetenciesList(): array
    {
        //region get section compitention
        $arSections = [];
        $iblock = Option::get("ithive.ipr", "ipr_iblock_competenties");
        $rsSection = \CIBlockSection::GetTreeList(
            ['IBLOCK_ID' => $iblock,
                '=ACTIVE' => 'Y'],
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
        $rsBinds = \Bitrix\Iblock\SectionElementTable::getList(['filter' => ['IBLOCK_SECTION_ID' => array_keys($arSections)]]);
        while ($bind = $rsBinds->fetch()) {
            $arBinds[$bind['IBLOCK_ELEMENT_ID']][] = $bind['IBLOCK_SECTION_ID'];
        }
        //region get elements compitention
        $arItems = [];
        $productIterator = \Bitrix\Iblock\Elements\ElementIthiveCompetentiesTable::getList(array(
            'order' => ['SORT' => 'ASC', 'NAME' => 'ASC'],
            'select' => array('ID', 'NAME', 'PREVIEW_TEXT'),
            'filter' => array('=ACTIVE' => 'Y')
        ));
        while ($arItem = $productIterator->fetch()) {
            $number = 1;
            foreach ($arBinds[$arItem['ID']] as $sectionId) {
                $arItem['NUMBER'] = $number;
                $arItems[$sectionId][$arItem['ID']] = $arItem;
                $number++;
            }
        }
        //endregion

        foreach ($arSections as &$arSection) {
            if ($arItems[$arSection["ID"]]) {
                $arSection["ITEMS"] = $arItems[$arSection["ID"]];
            }
            if ($arSection['IBLOCK_SECTION_ID'] > 0) {
                $arSections[$arSection['IBLOCK_SECTION_ID']]['CHILDREN'][] = $arSection["ID"];
            }
        }

        unset($arSection);
        unset($arItems);
        return $arSections;
    }

    /**
     * Get editable program
     *
     * @param $templateId
     * @return void
     */
    private function getEditableProgram($templateId)
    {
        $resComps = CIBlockElement::GetList(
            [],
            ["IBLOCK_CODE" => "ipr_program_templates", "ID" => $templateId, "ACTIVE" => "Y"],
            false,
            [],
            ["ID", "NAME", "IBLOCK_ID", "PROPERTY_COMPETENCIES"]
        );
        while ($ob = $resComps->GetNextElement()) {
            $arFields = $ob->GetFields();
            $arProp = $ob->GetProperties();
            $this->arResult['PROGRAM_COMPETENCIES'] = $arFields['PROPERTY_COMPETENCIES_VALUE'];
            $this->arResult['PROGRAM_NAME'] = $arFields['NAME'];
            $this->arResult['PROGRAM_TYPE'] = $arProp['PROGRAM_TYPE']['VALUE_XML_ID'];
            foreach ($this->exFields as $fieldCode => $fieldData)
            {
                $this->arResult[$fieldCode] = $arProp[$fieldCode]['VALUE'];
            }
            $this->arResult['DEADLINE'] = $arProp['DEADLINE']['VALUE'];
            $this->arResult['SEND_BOSS_AGREEMENT'] = $arProp['SEND_BOSS_AGREEMENT']['VALUE'];
            $this->arResult['TARGET_FUNCTION'] = $arProp['TARGET_FUNCTION']['VALUE'];
            $this->arResult['TARGET_POSITION'] = $arProp['TARGET_POSITION']['VALUE'];
            $this->arResult['NEXT_PROGRAM'] = $arProp['NEXT_PROGRAM']['VALUE'];
            $this->arResult['COMPETENCE_DEADLINE'] = $arProp['COMPETENCE_DEADLINE']['~VALUE'];
            $this->arResult['AUTO_START'] = $arProp['AUTO_START']['VALUE_XML_ID'] == 'AUTO_START_Y';
            $startDept = $arProp['AUTO_START_DEPT']['VALUE'];
            $this->arResult['AUTO_START_DEPT'] = $startDept ? explode(',', $startDept) : [];
        }
    }
    # endregion

    # region Select fields
    /**
     * Get options list deadline periods
     *
     * @return array
     * @throws ArgumentException
     * @throws ObjectPropertyException
     * @throws SystemException
     */
    private function getDeadlinePeriod(): array
    {
        $deadlinePeriod = Element::getPropertyEnumerationList(
            Element::getIblockIdByCode('ipr'),
            [
                'PERIOD',
                'PERIOD_PIS'
            ]
        );
        foreach ($deadlinePeriod as &$periodType)
        {
            sortByColumn($periodType, 'XML_ID');
        }
        return $deadlinePeriod;
    }

    /**
     * Get positions list
     *
     * @return array
     * @throws ArgumentException
     * @throws ObjectPropertyException
     * @throws SystemException
     */
    private function getPositionList(): array
    {
        $data = [];
        $res = ElementTable::getList([
            'select' => [
                'ID',
                'NAME'
            ],
            'filter' => [
                'IBLOCK_ID' => Option::get('ithive.ipr', 'ipr_iblock_positions')
            ]
        ]);
        while ($row = $res->fetch())
        {
            $data[$row['ID']] = $row['NAME'];
        }
        return $data ? : [];
    }

    /**
     * Get program list
     *
     * @return array
     */
    private function getProgramList(): array
    {
        $resultData = [];
        $select = [
            'ID',
            'NAME'
        ];
        foreach ($this->exFields as $fieldData) {
            $select[$fieldData['CODE'] . '_'] = $fieldData['CODE'] . '.ELEMENT';
        }
        $filter = [
            'ACTIVE' => 'Y'
        ];
        if ($this->arResult['PROGRAM_ID']) {
            $filter['!=ID'] = $this->arResult['PROGRAM_ID'];
        }
        $res = ElementProgramTemplatesTable::getList([
            'select' => $select,
            'filter' => $filter
        ]);
        while ($row = $res->fetch())
        {
            $title = $row['NAME'];
            foreach ($this->exFields as $fieldData) {
                if ($row[$fieldData['CODE'].'_NAME']) {
                    $title = $title.' / '.$row[$fieldData['CODE'].'_NAME'];
                }
            }
            $resultData[$row['ID']] = $title;
        }
        return $resultData ? : [];
    }
    # endregion
}
