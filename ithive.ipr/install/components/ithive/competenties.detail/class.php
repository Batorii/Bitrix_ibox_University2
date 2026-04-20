<?php

if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
    die();
}

/** @var CBitrixComponent $this */
/** @var array $this ->arParams */
/** @var array $this ->arResult */
/** @var string $componentPath */
/** @var string $componentName */
/** @var string $componentTemplate */
/** @global CDatabase $DB */
/** @global CUser $USER */
/** @global CMain $APPLICATION */

use Bitrix\Main\ArgumentException;
use Bitrix\Main\ArgumentNullException;
use Bitrix\Main\ArgumentOutOfRangeException;
use Bitrix\Main\LoaderException;
use Bitrix\Main\ObjectPropertyException;
use Bitrix\Main\SystemException;
use Bitrix\UI\Buttons\Button;
use Bitrix\UI\Buttons\Color;
use Bitrix\UI\Buttons\Icon;
use Bitrix\UI\Buttons\JsCode;
use Bitrix\UI\Toolbar\Facade\Toolbar;
use Bitrix\Main\Engine\Contract\Controllerable;
use Bitrix\Main\Config\Option;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Loader;
use Bitrix\Highloadblock\HighloadBlockTable;
use Bitrix\Highloadblock\HighloadBlock;

use IPR\Common;
use IPR\Competency;
use IPR\Position;

use ITHive\Assessment360\Action as Action360;

class CompetenceDetailComponent extends CBitrixComponent implements Controllerable
{
    // region Properties

    /**
     * Required modules for component
     *
     * @var array|string[]
     */
    private array $requiredModuleList = [
        'iblock',
        'ithive.ipr'
    ];

    /**
     * Additional modules for component
     *
     * @var array|string[]
     */
    private array $additionalModulesList = [
        'ithive.assessment360'
    ];

    // endregion

    // region Common

    /**
     * Component actions parameters
     *
     * @return array[]
     */
    public function configureActions(): array
    {
        return [
            'getDataByFilter' => []
        ];
    }

    /**
     * Check component parameters
     *
     * @param $arParams
     * @return void
     */
    public function onPrepareComponentParams($arParams): array
    {
        return $arParams;
    }

    /**
     * Execute component
     *
     * @return void
     * @throws ArgumentException
     * @throws LoaderException
     * @throws ObjectPropertyException
     * @throws SystemException
     */
    public function executeComponent(): void
    {
        $allRequiredModulesInstalled = $this->checkRequiredModules();
        if ($allRequiredModulesInstalled) {

            // Get modules data
            $this->arResult['ADDITIONAL_MODULES'] = $this->getAdditionalModulesStatusList();
            $this->arResult['MODULES_OPTIONS'] = $this->getModulesOptionsList();

            // Add toolbar
            try {
                $this->addToolbar();
            } catch (ArgumentNullException|ArgumentOutOfRangeException $e) {
                ShowError($e->getMessage());
            }

            // Get additional data
            $this->arResult['USER'] = self::getCurrentUserData($this->arParams['ID']);
            $this->arResult['COMPETENCE'] = self::getCompetenceData($this->arParams['ID']);
            $this->arResult['INDICATOR_LIST'] = self::getTidyIndicatorsData($this->arResult['COMPETENCE']['PROPERTIES']);
            $this->arResult['COMPETENCE_OWNER_USER_LIST'] = Competency::getOwnersList($this->arParams['ID']);
            $this->arResult['COMPETENCE_EXPERT_USER_LIST'] = Competency::GetConsultUsersList($this->arParams['ID']);
            $this->arResult['COMPETENCE_PROGRESS_USER_LIST'] = Competency::GetTargetUsersList($this->arParams['ID']);

            if ($this->arResult['ADDITIONAL_MODULES']['ithive.assessment360']) {
                $this->arResult['COMPETENCE_AVERAGE_POINT_DATA'] = $this->getAverageCompetencePointForCurrentUser($this->arParams['ID']);
            }

            $this->arResult['POSITION_LIST'] = Position::GetList(['IBLOCK_CODE' => 'ipr_positions', 'PROPERTY_COMP_REQ' => $this->arParams['ID']]);

            $GLOBALS['APPLICATION']->SetTitle($this->arResult['COMPETENCE']['NAME']);
            $this->includeComponentTemplate();
        } else {
            ShowError(Loc::getMessage('REQUIRED_MODULE_NOT_INSTALLED'));
        }
    }

    /**
     * Check required modules
     *
     * @return bool
     * @throws LoaderException
     */
    private function checkRequiredModules(): bool
    {
        foreach ($this->requiredModuleList as $moduleId) {
            if (!Loader::includeModule($moduleId)) {
                return false;
            }
        }
        return true;
    }

    /**
     * Get additional modules status list
     *
     * @return array
     * @throws LoaderException
     */
    private function getAdditionalModulesStatusList(): array
    {
        $additionalModulesStatusList = [];
        foreach ($this->additionalModulesList as $moduleId) {
            if (Loader::includeModule($moduleId)) {
                $additionalModulesStatusList[$moduleId] = true;
            } else {
                $additionalModulesStatusList[$moduleId] = false;
            }
        }
        return $additionalModulesStatusList;
    }

    /**
     * Get modules options
     *
     * @return array
     * @throws ArgumentException
     */
    private function getModulesOptionsList(): array
    {
        $modulesOptions = [
            'ithive.ipr' => Option::getForModule('ithive.ipr')
        ];
        if ($this->arResult['ADDITIONAL_MODULES']['ithive.assessment360'] === true) {
            $modulesOptions['ithive.assessment360'] = Action360::getOptionModules();
        }
        return $modulesOptions;
    }

    /**
     * Get current user data
     *
     * @param $competenceId
     * @return array
     */
    private static function getCurrentUserData($competenceId): array
    {
        $userData = [];
        $dbResult = CUser::GetByID($GLOBALS['USER']->GetId());
        if ($dbResult) {
            $userData = $dbResult->Fetch();
            if (is_array($userData)) {
                $userData['CURRENT_COMPETENCE_USER_LEVEL'] = self::getCurrentUserCompetenceStatus($competenceId, $userData);
            }
        }
        return $userData;
    }

    /**
     * Determinate competence status for current user
     *
     * @param $competenceId
     * @param $userData
     * @return string
     */
    private static function getCurrentUserCompetenceStatus($competenceId, $userData): string
    {
        $currentCompetenceLevel = 'user_competence_not';
        if (is_array($userData['UF_COMPETENTIES']) && in_array((int)$competenceId, $userData['UF_COMPETENTIES'], true)) {
            $currentCompetenceLevel = 'user_competence_have';
        }
        if (is_array($userData['UF_COMP_SUPPORT']) && in_array((int)$competenceId, $userData['UF_COMP_SUPPORT'], true)) {
            $currentCompetenceLevel = 'user_competence_expert';
        }
        return $currentCompetenceLevel;
    }

    /**
     * Get competence data
     *
     * @param $competenceId
     * @return array
     * @throws ArgumentException
     * @throws ObjectPropertyException
     * @throws SystemException
     */
    private static function getCompetenceData($competenceId): array
    {
        $competenceData = Competency::GetByID($competenceId);

        // Get competence colors
        if ($competenceData['PROPERTIES']['ICON_COLOR']['VALUE_XML_ID']) {
            $colorList = explode('-', $competenceData['PROPERTIES']['ICON_COLOR']['VALUE_XML_ID']);
            $competenceData['PROCESSED_DATA']['ICON_COLOR_1'] = $colorList[0];
            $competenceData['PROCESSED_DATA']['ICON_COLOR_2'] = $colorList[1];
        }

        // Get competence abbreviation
        if (!$competenceData['PROPERTIES']['ICON_CODE']['VALUE']) {
            $competenceData['PROCESSED_DATA']['SHORT_NAME'] = Competency::getCompetenceAbbreviation($competenceId);
        }

        return $competenceData;
    }

    // endregion

    // region Toolbar

    /**
     * Add button on toolbar - to list
     *
     * @return void
     */
    private function addToolbarButtonBack(): void
    {
        $button = new Button([
            'color' => Color::LIGHT_BORDER,
            'text' => Loc::getMessage('TO_LIST'),
            'link' => $this->arParams['COMP_LIST_URL']
        ]);
        Toolbar::addButton($button);
    }

    /**
     * Add button on toolbar - settings
     *
     * @return void
     */
    private function addToolbarButtonSettings(): void
    {
        $competenceEditLink = self::getCompetenceEditLink();

        $button = new Button([
            'color' => Color::LIGHT_BORDER,
            'icon' => Icon::SETTINGS,
            'menu' => [
                'items' => [
                    [
                        'text' => Loc::getMessage('EDIT'),
                        'onclick' => new JsCode(
                            'BX.SidePanel.Instance.open(' . $competenceEditLink . ')'
                        ),
                        'className' => ''
                    ],
                ],
            ],
        ]);
        Toolbar::addButton($button);
    }

    /**
     * Add toolbar
     *
     * @return void
     * @throws ArgumentNullException
     * @throws ArgumentOutOfRangeException
     */
    private function addToolbar(): void
    {
        $this->addToolbarButtonBack();
        if ($this->canEditCompetence()) {
            $this->addToolbarButtonSettings();
        }
    }

    /**
     * Get competence edit link
     *
     * @return string
     */
    private static function getCompetenceEditLink(): string
    {
        $editUrl = $GLOBALS['APPLICATION']->GetCurPage();
        $editUrl = explode('/', $editUrl);
        $editUrl[4] = $editUrl[3];
        $editUrl[3] = 'edit';
        return '"' . implode('/', $editUrl) . '/' . '"';
    }

    // endregion

    // region Permissions

    /**
     * Check - can edit competence or not
     *
     * @return bool
     * @throws ArgumentNullException
     * @throws ArgumentOutOfRangeException
     */
    private function canEditCompetence(): bool
    {
        if ($GLOBALS['USER']->IsAdmin()) {
            return true;
        }
        $currentUserGroupList = $GLOBALS['USER']->GetUserGroupArray();
        $iprGroupId = $this->arResult['MODULES_OPTIONS']['ithive.ipr']['ipr_group'];
        return $iprGroupId && in_array($iprGroupId, $currentUserGroupList, true);
    }

    // endregion

    // region Indicators

    /**
     * Get tidy indicators data
     *
     * @param $competencePropertiesData
     * @return array
     * @throws ArgumentException
     * @throws LoaderException
     * @throws ObjectPropertyException
     * @throws SystemException
     */
    private static function getTidyIndicatorsData($competencePropertiesData): array
    {
        $indicatorDataList = [];
        if (self::indicatorIsSet($competencePropertiesData['INDICATORS'])) {
            $indicatorList = self::getIndicatorIdWeightRelation($competencePropertiesData['INDICATORS']);
            $indicatorHBDataList = self::getIndicatorListHL(array_keys($indicatorList));
            $indicatorDataList = self::getResultIndicatorList($indicatorList, $indicatorHBDataList, $competencePropertiesData['INDICATORS_ENABLE_POINTS']);
        }
        return $indicatorDataList;
    }

    /**
     * Check if indicators is existed for this competence
     *
     * @param $competencePropertyIndicatorsData
     * @return bool
     */
    private static function indicatorIsSet($competencePropertyIndicatorsData): bool
    {
        return gettype($competencePropertyIndicatorsData['VALUE']) === 'array';
    }

    /**
     * Get indicators relation ( ID => VALUE ) - need for getting data from HB
     *
     * @param $competencePropertyIndicatorsData
     * @return array
     */
    private static function getIndicatorIdWeightRelation($competencePropertyIndicatorsData): array
    {
        $indicatorList = [];
        foreach ($competencePropertyIndicatorsData as $key => $data) {
            if ($key === 'VALUE') {
                foreach ($data as $index => $value) {
                    $indicatorList[$value] = $competencePropertyIndicatorsData['DESCRIPTION'][$index];
                }
            }
        }
        return $indicatorList;
    }

    /**
     * Get indicators data from HB
     *
     * @param $indicatorListId
     * @return array|void
     * @throws ArgumentException
     * @throws LoaderException
     * @throws ObjectPropertyException
     * @throws SystemException
     */
    private static function getIndicatorListHL($indicatorListId): array
    {
        if (!Loader::includeModule('ithive.assessment360') && !Loader::includeModule('highloadblock'))
            return false;

        $indicatorList = [];

        $HB = HighloadBlockTable::getList([
            'select' => [
                'ID'
            ],
            'filter' => [
                'NAME' => 'IthiveAssessmentIndicators'
            ]
        ])->fetch();
        if ($HB['ID']) {
            $DC = HighloadBlock::wakeUp($HB)->getEntityDataClass();

            $res = $DC::getList([
                'select' => [
                    '*'
                ],
                'filter' => [
                    'ID' => $indicatorListId
                ]
            ]);
            while ($row = $res->fetch()) {
                $indicatorList[$row['ID']] = $row;
            }
            return $indicatorList;
        }
    }

    /**
     * Get result data indicators
     *
     * @param $indicatorList
     * @param $indicatorHBDataList
     * @param $competenceIndicatorModeProperty
     * @return array
     */
    private static function getResultIndicatorList($indicatorList, $indicatorHBDataList, $competenceIndicatorModeProperty): array
    {
        $indicatorResultDataList = [];
        $indicatorModeIsPercent = self::indicatorModeIsPercent($competenceIndicatorModeProperty);
        if ($indicatorModeIsPercent) {
            $totalSum = 0;
            $emptyVal = false;
            foreach ($indicatorList as $elementIdHB => $value) {
                if ($indicatorHBDataList[$elementIdHB]['UF_NAME']) {
                    $totalSum = $value ? ($totalSum + (float) $value) : $totalSum;

                    if (empty($value)) {
                        $emptyVal = true;
                    }
                }
            }

            $totalSum = ((int) $totalSum !== 0) ? $totalSum : count($indicatorList);

            foreach ($indicatorList as $elementIdHB => $value) {
                if ($indicatorHBDataList[$elementIdHB]['UF_NAME']) {
                    $value = !$emptyVal ? $value : 1;

                    $indicatorResultDataList[$elementIdHB] = [
                        'ID' => $indicatorHBDataList[$elementIdHB]['ID'],
                        'TITLE' => $indicatorHBDataList[$elementIdHB]['UF_NAME'],
                        'DESCRIPTION' => $indicatorHBDataList[$elementIdHB]['UF_FULL_DESCRIPTION'],
                        'VALUE' => round(($value / $totalSum) * 100), // weighted average
                        'MODE' => 'weight'
                    ];
                }
            }
        } else {
            foreach ($indicatorList as $elementIdHB => $value) {
                if ($indicatorHBDataList[$elementIdHB]['UF_NAME']) {
                    $indicatorResultDataList[$elementIdHB] = [
                        'ID' => $indicatorHBDataList[$elementIdHB]['ID'],
                        'TITLE' => $indicatorHBDataList[$elementIdHB]['UF_NAME'],
                        'DESCRIPTION' => $indicatorHBDataList[$elementIdHB]['UF_FULL_DESCRIPTION'],
                        'VALUE' => $value,
                        'MODE' => 'point'
                    ];
                }
            }
        }
        return $indicatorResultDataList;
    }

    /**
     * Check competence indicator mode is percent
     *
     * @param $competenceIndicatorModeProperty
     * @return bool
     */
    private static function indicatorModeIsPercent($competenceIndicatorModeProperty): bool
    {
        return $competenceIndicatorModeProperty['VALUE_XML_ID'] !== 'indicators_enable_balls';
    }

    /**
     * @param $competenceId
     * @return array
     * @throws ArgumentException
     * @throws ObjectPropertyException
     * @throws SystemException
     *
     * format: [
     *     'AVERAGE_COMPETENCE_POINT' => 10,
     *     'AVERAGE_INDICATOR_LIST_POINT' => [
     *          '1' => 10,
     *          '2' => 10
     *      ]
     * ]
     */
    private function getAverageCompetencePointForCurrentUser($competenceId): array
    {
        $averageIndicatorPointData = [
            'AVERAGE_COMPETENCE_POINT' => 0,
            'AVERAGE_INDICATOR_LIST_POINT' => []
        ];

        $assessment360IblockId = $this->arResult['MODULES_OPTIONS']['ithive.assessment360']['assessment_360'];
        $enumValues = Common::getPropertyEnumValues('STATUS', $assessment360IblockId);

        $db = CIBlockElement::GetList(
            [],
            [
                'IBLOCK_ID' => $assessment360IblockId,
                'PROPERTY_ASSESSMENT_USER' => $GLOBALS['USER']->GetId(),
                'PROPERTY_STATUS' => $enumValues['assessment_completed']['ID'],
                'PROPERTY_COMPETENTIONS_LIST' => $competenceId
            ],
            false,
            [
                'nTopCount' => 1
            ],
            [
                'ID',
                'IBLOCK_ID'
            ]
        );
        while ($element = $db->GetNextElement()) {
            $properties = $element->GetProperties();
            foreach ($properties['FINAL_ASSESSMENT']['DESCRIPTION'] as $key => $value) {
                if ($competenceId === $value) {
                    if (unserialize($properties['FINAL_ASSESSMENT']['VALUE'][$key], ['allowed_classes' => false])) {
                        $averageIndicatorPointData['AVERAGE_INDICATOR_LIST_POINT'] =
                            unserialize($properties['FINAL_ASSESSMENT']['VALUE'][$key], ['allowed_classes' => false]);
                        $averageIndicatorPointData['AVERAGE_COMPETENCE_POINT'] =
                            self::getAverageIndicatorValueByIndicatorList($averageIndicatorPointData['AVERAGE_INDICATOR_LIST_POINT']);
                    } else {
                        $averageIndicatorPointData['AVERAGE_INDICATOR_LIST_POINT'] = false;
                        $averageIndicatorPointData['AVERAGE_COMPETENCE_POINT'] = self::round($properties['FINAL_ASSESSMENT']['VALUE'][$key]);
                    }
                }
            }
        }

        return $averageIndicatorPointData;

    }

    /**
     * Get average competence point by indicators average values
     *
     * @param $indicatorAveragePointList
     * @return float|int
     */
    private static function getAverageIndicatorValueByIndicatorList($indicatorAveragePointList): float|int
    {
        $total = 0;
        foreach ($indicatorAveragePointList as $value) {
            $total += $value;
        }
        return self::round($total / count($indicatorAveragePointList));
    }

    /**
     * Round value
     *
     * @param $floatValue
     * @return float
     */
    private static function round($floatValue): float
    {
        return round($floatValue, 1);
    }

    // endregion
}