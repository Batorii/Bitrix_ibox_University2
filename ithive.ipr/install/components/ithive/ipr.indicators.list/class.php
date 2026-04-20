<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Highloadblock\HighloadBlockTable;
use Bitrix\Iblock\Elements\ElementIthiveCompetentiesTable;
use Bitrix\Main\Error;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\ORM\Data\DataManager;
use Bitrix\Main\Result;
use Bitrix\Main\Loader;
use IPR\API\IprCompetence\IprCompetence;

include_once 'classes/filter.php';
include_once 'classes/grid.php';

class IprIndicatorsList extends CBitrixComponent
{
    protected ?string $hlBlockDataClass;

    public IprIndicatorListFilter $filter;

    public IprIndicatorListGrid $grid;

    protected array $indicators = [];

    /**
     * IprIndicatorsList constructor.
     * @param null $component
     */
    public function __construct($component = null)
    {
        parent::__construct($component);

        $this->filter = new IprIndicatorListFilter();
        $this->grid = new IprIndicatorListGrid();
    }

    /**
     * @return \Bitrix\Main\Result
     * @throws \Bitrix\Main\LoaderException
     */
    protected function includeRequiredModules()
    {
        $result = new Result();

        if (!Loader::includeModule('ithive.ipr')) {
            $result->addError(new Error(Loc::getMessage('IPR_MODULE_INCLUDE_ERROR')));
        }
        if (!Loader::includeModule('ithive.assessment360')) {
            $result->addError(new Error(Loc::getMessage('ASSESSMENT360_MODULE_INCLUDE_ERROR')));
        }
        if (!Loader::includeModule('highloadblock')) {
            $result->addError(new Error(Loc::getMessage('HIGHLOADBLOCK_MODULE_INCLUDE_ERROR')));
        }
        if (!Loader::includeModule('iblock')) {
            $result->addError(new Error(Loc::getMessage('IBLOCK_MODULE_INCLUDE_ERROR')));
        }

        return $result;
    }

    /**
     * @return mixed|void|null
     * @throws \Bitrix\Main\LoaderException
     */
    public function executeComponent()
    {
        global $APPLICATION;
        $APPLICATION->SetTitle(Loc::getMessage('IPR_PAGE_TITLE'));

        $result = $this->includeRequiredModules();
        if (!$result->isSuccess()) {
            ShowError(
                implode(', ', $result->getErrorMessages())
            );
            return;
        }

        $this->filter->renderFiler();

        $this->prepareResult();

        $this->includeComponentTemplate();
    }

    /**
     *
     */
    private function prepareResult()
    {
        $this->arResult = [
            'grid' => [
                'GRID_ID' => $this->grid::GRID_ID,
                'NAV_OBJECT' => $this->grid->getNavObject(),
                'COLUMNS' => $this->grid->getColumns(),
                'ROWS' => $this->grid->prepareRows(
                    $this->getData(),
                    $this->arParams['COMPETENCE_ID']
                ),
                'SHOW_ROW_CHECKBOXES' => true,
                'AJAX_MODE' => 'Y',
                'AJAX_ID' => \CAjax::getComponentID('bitrix:main.ui.grid', '.default', ''),
                'AJAX_OPTION_JUMP' => 'N',
                'SHOW_CHECK_ALL_CHECKBOXES' => true,
                'SHOW_ROW_ACTIONS_MENU' => true,
                'SHOW_GRID_SETTINGS_MENU' => true,
                'SHOW_NAVIGATION_PANEL' => true,
                'SHOW_PAGINATION' => true,
                'SHOW_SELECTED_COUNTER' => true,
                'SHOW_TOTAL_COUNTER' => true,
                'SHOW_PAGESIZE' => false,
                'SHOW_ACTION_PANEL' => false,
                'ALLOW_COLUMNS_SORT' => true,
                'ALLOW_COLUMNS_RESIZE' => true,
                'ALLOW_HORIZONTAL_SCROLL' => true,
                'ALLOW_SORT' => true,
                'ALLOW_PIN_HEADER' => true,
                'AJAX_OPTION_HISTORY' => 'N',
                'TOTAL_ROWS_COUNT' => $this->grid->getNavObject()->getRecordCount()
            ],
            'indicators' => $this->getIndicators(),
            'selected' => $this->getSelectedIndicators(),
        ];
    }

    /**
     * @return array
     * @throws \Bitrix\Main\ArgumentException
     * @throws \Bitrix\Main\ObjectPropertyException
     * @throws \Bitrix\Main\SystemException
     */
    private function getData(): array
    {
        /**
         * @var DataManager $dataManagerClass
         */
        $dataManagerClass = $this->getHlBlockDataClass();

        $dbData = $dataManagerClass::getList([
            'select' => [
                'ID',
                'UF_NAME',
                'UF_FULL_DESCRIPTION',
            ],
            'filter' => $this->filter->getFilter(),
            'order' => $this->grid->getOrder(),
            'limit' => $this->grid->getNavObject()->getLimit(),
            'offset' => $this->grid->getNavObject()->getOffset(),
            'count_total' => true,
        ]);
        $this->grid->getNavObject()->setRecordCount($dbData->getCount());
        $this->grid->getNavObject()->allowAllRecords(false);

        $arData = [];
        while ($item = $dbData->fetch()) {
            $item['BINDING'] = [];
            $arData[$item['ID']] = $item;
        }

        if ($indicatorIds = array_column($arData, 'ID')) {
            $dbCompetencies = ElementIthiveCompetentiesTable::getList([
                'select' => [
                    'ID',
                    'INDICATORS_VALUE' => 'INDICATORS.VALUE',
                ],
                'filter' => [
                    '=INDICATORS.VALUE' => $indicatorIds,
                ],
            ]);
            $competencyIds = [];
            $arCompetencyToIndicatorsMap = [];
            while ($item = $dbCompetencies->fetch()) {
                if (!in_array($item['ID'], $competencyIds)) {
                    $competencyIds[] = $item['ID'];
                }
                $arCompetencyToIndicatorsMap[$item['ID']][] = $item['INDICATORS_VALUE'];
            }
            if ($competencyIds) {
                $arComps = IprCompetence::getCompetencies($competencyIds);
                foreach ($arComps as $item) {
                    $iconColor = $item['ICON_COLOR_VALUE_XML_ID'];
                    $colors = explode('-', $iconColor);

                    $competency = [
                        'ID' => $item['ID'],
                        'NAME' => $item['NAME'],
                        'ICON_COLOR_1' => $colors[0],
                        'ICON_COLOR_2' => $colors[1],
                        'SHORT_NAME' => '',
                        'ICON_CODE' => $item['ICON_CODE_VALUE'],
                    ];
                    foreach ($arCompetencyToIndicatorsMap[$item['ID']] as $indicatorId) {
                        $arData[$indicatorId]['BINDING'][] = $competency;
                    }
                }
            }
        }

        return $arData;
    }

    /**
     * @return array
     * @throws \Bitrix\Main\ArgumentException
     * @throws \Bitrix\Main\ObjectPropertyException
     * @throws \Bitrix\Main\SystemException
     */
    private function getIndicators(): array
    {
        // During ajax requests we don't need this data
        if ($this->request->isAjaxRequest()) {
            return [];
        }

        if ($this->indicators) {
            return $this->indicators;
        }

        /**
         * @var DataManager $dataManagerClass
         */
        $dataManagerClass = $this->getHlBlockDataClass();

        $dbData = $dataManagerClass::getList([
            'select' => [
                'ID',
                'UF_NAME',
            ],
        ]);
        while ($item = $dbData->fetch()) {
            $this->indicators[$item['ID']] = $item['UF_NAME'];
        }

        return $this->indicators;
    }

    /**
     * @return array
     */
    private function getSelectedIndicators(): array
    {
        // During ajax requests we don't need this data
        if ($this->request->isAjaxRequest()) {
            return [];
        }

        $arData = [];
        if ($this->arParams['SELECTED_INDICATOR_IDS']) {
            $dbIndicators = $this->getHlBlockDataClass()::getList([
                'select' => [
                    'ID',
                    'UF_NAME',
                ],
                'filter' => [
                    '=ID' => $this->arParams['SELECTED_INDICATOR_IDS'],
                ],
            ]);

            while ($item = $dbIndicators->fetch()) {
                $arData[] = [
                    'id' => $item['ID'],
                    'name' => $item['UF_NAME'],
                ];
            }
        }

        return $arData;
    }


    /**
     * @return string|null
     * @throws \Bitrix\Main\ArgumentException
     * @throws \Bitrix\Main\ObjectPropertyException
     * @throws \Bitrix\Main\SystemException
     */
    private function getHlBlockDataClass(): ?string
    {
        if (!isset($this->hlBlockDataClass)) {
            $hlblock = HighloadBlockTable::getList([
                'select' => [
                    'ID',
                    'NAME',
                    'TABLE_NAME',
                ],
                'filter' => ['=NAME' => 'IthiveAssessmentIndicators'],
            ])->fetch();

            $hlblockEntity = HighloadBlockTable::compileEntity($hlblock);

            $this->hlBlockDataClass = $hlblockEntity->getDataClass();
        }


        return $this->hlBlockDataClass;
    }
}