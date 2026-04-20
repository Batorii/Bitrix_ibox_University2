<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

/** @var CBitrixComponent $this */
/** @var array $this- >arParams */
/** @var array $this- >arResult */
/** @var string $componentPath */
/** @var string $componentName */
/** @var string $componentTemplate */
/** @global CMain $APPLICATION */
/** @global CDatabase $DB */
/** @global CUser $USER */

use Bitrix\Main\ArgumentException;
use Bitrix\Main\Engine\Contract\Controllerable;
use Bitrix\Main\UI\FileInput;
use Bitrix\Main\LoaderException;
use Bitrix\Main\ObjectPropertyException;
use Bitrix\Main\SystemException;
use Bitrix\Main\Loader;
use Bitrix\Main\Config\Option;

use IPR\Common;
use IPR\Position;

use ITHive\Assessment360\Action as Action360;

class PositionDetailEditComponent extends CBitrixComponent implements Controllerable
{
    # region Common #
    /**
     * Inherited by Controllerable interface
     *
     * @return array
     */
    public function configureActions(): array
    {
        return [
            'savePosition' => [
                'prefilters' => [],
            ],
        ];
    }

    /**
     * Execute component
     *
     * @return void
     * @throws LoaderException
     * @throws ArgumentException
     * @throws ObjectPropertyException
     * @throws SystemException
     */
    public function executeComponent(): void
    {
        $this->arResult['COMMON_NODE_ID'] = Common::getCommonNodeId($this);
        $this->arResult['ADDITIONAL_MODULES'] = Common::getModuleStatusList(['ithive.assessment360']);
        $this->arResult['INDICATOR_MAX_POINT'] = self::getMaxPointForIndicator();
        $this->arResult['POSITION'] = Position::GetByID($this->arParams['ID']);
        $this->arResult['POSITION_SECTIONS_SELECTED_JS'] = self::prepareDataForEntitySelectorJS(
            Common::getIblockElementSectionList($this->arParams['ID'])
        );
        $positionsGrow = [];
        if ($this->arResult['POSITION']['PROPERTIES']['LEVELUP']['VALUE']) {
            $positionsGrow = Position::getListD7([
                'select' => [
                    'ID',
                    'NAME'
                ],
                'filter' => [
                    '=ID' => array_values($this->arResult['POSITION']['PROPERTIES']['LEVELUP']['VALUE'])
                ]
            ], 'NAME');
        }

        $positionsHorGrow = [];
        if ($this->arResult['POSITION']['PROPERTIES']['LEVELUP_HOR']['VALUE']) {
            $positionsHorGrow = Position::getListD7([
                'select' => [
                    'ID',
                    'NAME'
                ],
                'filter' => [
                    '=ID' => array_values($this->arResult['POSITION']['PROPERTIES']['LEVELUP_HOR']['VALUE'])
                ]
            ], 'NAME');
        }

        $positionsAllLevels = [];
        $property_enums = \CIBlockPropertyEnum::GetList([], ["IBLOCK_ID"=>Option::get('ithive.ipr', 'ipr_iblock_positions'), "CODE"=>"LEVEL"]);
        while($enum_fields = $property_enums->fetch())
        {
            $positionsAllLevels[] =
            [
                'id' => $enum_fields["ID"],
                'entityId' => 'custom-prop',
                'tabs' => ['custom-prop'],
                'title' => (int)$enum_fields["VALUE"]
            ];
        }
        $positionsSelectedLevel = [];
        if ($this->arResult['POSITION']['PROPERTIES']['LEVEL']['VALUE'] && $this->arResult['POSITION']['PROPERTIES']['LEVEL']['VALUE_ENUM_ID']) {
            $positionsSelectedLevel[] =
                [
                    'id' => $this->arResult['POSITION']['PROPERTIES']['LEVEL']['VALUE_ENUM_ID'],
                    'entityId' => 'custom-prop',
                    'tabs' => ['custom-prop'],
                    'title' => (int)$this->arResult['POSITION']['PROPERTIES']['LEVEL']['VALUE']
                ];
        }

        $this->arResult['POSITION_LEVELS_ALL_JS'] = $positionsAllLevels;
        $this->arResult['POSITION_LEVELS_SELECTED_JS'] = $positionsSelectedLevel;
        $this->arResult['POSITION_ELEMENTS_SELECTED_JS'] = self::prepareDataForEntitySelectorJS($positionsGrow);
        $this->arResult['POSITION_ELEMENTS_HOR_SELECTED_JS'] = self::prepareDataForEntitySelectorJS($positionsHorGrow);
        $this->includeComponentTemplate();
    }
    # endregion #

    # region Logic #
    /**
     * Prepare data for selected items in BX.UI.entitySelector JS
     *
     * @param $data
     * @return array
     */
    private static function prepareDataForEntitySelectorJS($data): array
    {
        $dataListJs = [];
        foreach ($data as $id => $title) {
            $dataListJs[] = [
                'id' => $id,
                'title' => $title,
                'entityId' => 'ithive_iblock_tree',
                'entityType' => 'ithive_iblock_tree'
            ];
        }
        return $dataListJs;
    }

    /**
     * Get detail picture for update position
     *
     * @param $fileInfo
     * @return array|bool|null
     */
    private static function getDetailPictureForUpdate($fileInfo)
    {
        $picture = [];
        $fileInfo = FileInput::prepareFile($fileInfo);
        $fileInfo['MODULE_ID'] = 'ithive.ipr';
        if (isset($fileInfo['tpm_name']) && !file_exists($fileInfo['tpm_name'])) {
            $tmpFilesDir = \CTempFile::GetAbsoluteRoot();
            $fileInfo['tmp_name'] = $tmpFilesDir . $fileInfo['tpm_name'];
        }
        $pictureID = \CFile::SaveFile($fileInfo, 'ithive.ipr', true);
        if ($pictureID) {
            $picture = \CFile::MakeFileArray($pictureID);
        }
        return $picture;
    }

    /**
     * Get max available point from ithive.assessment360
     *
     * @return int
     * @throws ArgumentException
     * @throws LoaderException
     * @throws ObjectPropertyException
     * @throws SystemException
     */
    private static function getMaxPointForIndicator(): int
    {
        $indicatorMaxPoint = 0;
        if (Loader::includeModule('ithive.assessment360')) {
            $assessmentList = Action360::getListAssessment(['TYPE' => 'positive']);
            foreach ($assessmentList as $assessment) {
                if ((int)$assessment['ASSESSMENT_VALUE'] > $indicatorMaxPoint) {
                    $indicatorMaxPoint = (int)$assessment['ASSESSMENT_VALUE'];
                }
            }
        }
        return $indicatorMaxPoint;
    }

    # endregion #

    # region Actions #
    /**
     * Save position
     *
     * @param $formData
     */
    public static function savePositionAction($formData)
    {
        // Process fields
        $detailPicture = false;
        if ($formData['DETAIL_PICTURE_del']) {
            $detailPicture = ['del' => 'Y'];
        } else if (is_array($formData['DETAIL_PICTURE'])) {
            $detailPicture = self::getDetailPictureForUpdate($formData['DETAIL_PICTURE']);
        }
        $fieldsToUpdate = [
            'NAME' => $formData['NAME'] ?: '',
            'DETAIL_TEXT' => $formData['DETAIL_TEXT'] ?: '',
            'DETAIL_PICTURE' => $detailPicture,
            'IBLOCK_SECTION' => $formData['IBLOCK_SECTION'] ?: false,
        ];
        // Process properties
        $propertiesToUpdate = [
            'LEVELUP' => $formData['PROPERTY_LEVELUP'] ?: false,
            'LEVEL' => $formData['PROPERTY_LEVEL'] ?: false,
            'LEVELUP_HOR' => $formData['PROPERTY_LEVELUP_HOR'] ?: false,
            'COMP_REQ' => $formData['PROPERTY_COMP_REQ'] ?: false,
            'COMP_RECOM' => $formData['PROPERTY_COMP_RECOM'] ?: false,
            'COMPETENCE_LEVELS' => serialize($formData['PROPERTY_COMPETENCE_LEVELS']) ?: ''
        ];
        // Update OR Create element
        $elementObject = new CIBlockElement();
        if ($formData['ID']) {
            $elementObject->Update($formData['ID'], $fieldsToUpdate);
            \CIBlockElement::SetPropertyValuesEx($formData['ID'], false, $propertiesToUpdate);
        } else {
            $fieldsToUpdate['IBLOCK_ID'] = $formData['IBLOCK_ID'];
            $fieldsToUpdate['PROPERTY_VALUES'] = $propertiesToUpdate;
            $formData['ID'] = $elementObject->Add($fieldsToUpdate);
        }
    }
    # endregion #
}

