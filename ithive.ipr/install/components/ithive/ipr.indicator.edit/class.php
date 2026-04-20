<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Highloadblock\HighloadBlockTable;
use Bitrix\Main\Engine\Contract\Controllerable;
use Bitrix\Main\Errorable;
use Bitrix\Main\ErrorableImplementation;
use Bitrix\Main\ErrorCollection;
use Bitrix\Main\Result;
use Bitrix\Main\Loader;
use Bitrix\Main\Error;
use Bitrix\Main\Localization\Loc;

include_once 'classes/grid.php';

class IprIndicatorEdit extends CBitrixComponent implements Controllerable, Errorable
{
    use ErrorableImplementation;

    protected IprIndicatorEditGrid $grid;

    public function __construct($component = null)
    {
        parent::__construct($component);

        $this->errorCollection = new ErrorCollection([]);
        $this->grid = new IprIndicatorEditGrid();
    }

    /**
     * @return \array[][]
     */
    public function configureActions()
    {
        return [
            'saveIndicator' => [
                'prefilters' => [],
                'postfilters' => [],
            ],
        ];
    }

    /**
     * @return \Bitrix\Main\ORM\Data\DataManager|string
     * @throws \Bitrix\Main\ArgumentException
     * @throws \Bitrix\Main\ObjectPropertyException
     * @throws \Bitrix\Main\SystemException
     */
    protected function getDataClass()
    {
        $hlblock = HighloadBlockTable::getList([
            'select' => [
                'ID',
                'NAME',
                'TABLE_NAME',
            ],
            'filter' => ['=NAME' => 'IthiveAssessmentIndicators'],
        ])->fetch();

        $hlblockEntity = HighloadBlockTable::compileEntity($hlblock);

        return $hlblockEntity->getDataClass();
    }

    /**
     * @param array $params
     * @return int
     * @throws \Bitrix\Main\ArgumentException
     * @throws \Bitrix\Main\ObjectPropertyException
     * @throws \Bitrix\Main\SystemException
     */
    public function saveIndicatorAction($params = []): int
    {
        $result = $this->includeRequiredModules();

        if ($result->isSuccess() && !$params['name']) {
            $result->addError(new Error(Loc::getMessage('IIE_SPECIFY_NAME'), 'name'));
        }

        if (!$result->isSuccess()) {
            $this->addErrors($result->getErrors());
            return 0;
        }

        $arFields = [
            'UF_NAME' => $params['name'],
            'UF_FULL_DESCRIPTION' => $params['description'],
        ];
        $hlBlockDataClass = $this->getDataClass();

        if ($params['id']) {
            $saveResult = $hlBlockDataClass::update($params['id'], $arFields);
        } else {
            $saveResult = $hlBlockDataClass::add($arFields);
        }

        if (!$saveResult->isSuccess()) {
            $this->addErrors($saveResult->getErrors());
        }

        return $saveResult->getId();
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
        if ($this->arParams['ID']) {
            $APPLICATION->SetTitle(Loc::getMessage('INDICATOR_EDIT_PAGE_TITLE'));
        } else {
            $APPLICATION->SetTitle(Loc::getMessage('INDICATOR_ADD_PAGE_TITLE'));
        }

        $result = $this->includeRequiredModules();
        if (!$result->isSuccess()) {
            ShowError(
                implode(', ', $result->getErrorMessages())
            );
            return;
        }

        $this->prepareResult();
        $this->includeComponentTemplate();
    }

    /**
     * @throws \Bitrix\Main\ArgumentException
     * @throws \Bitrix\Main\ObjectPropertyException
     * @throws \Bitrix\Main\SystemException
     */
    protected function prepareResult()
    {
        $rows = $this->grid->prepareRows(
            $this->getGridItems(),
            $this->arParams['COMPETENCE_ID']
        );

        $this->arResult = [
            'item' => [],
            'grid' => [
                'GRID_ID' => $this->grid::GRID_ID,
                'COLUMNS' => $this->grid->getColumns(),
                'ROWS' => $rows,
                'SHOW_ROW_CHECKBOXES' => false,
                'AJAX_MODE' => 'Y',
                'AJAX_ID' => \CAjax::getComponentID('bitrix:main.ui.grid', '.default', ''),
                'AJAX_OPTION_JUMP' => 'N',
                'SHOW_CHECK_ALL_CHECKBOXES' => false,
                'SHOW_ROW_ACTIONS_MENU' => false,
                'SHOW_GRID_SETTINGS_MENU' => false,
                'SHOW_NAVIGATION_PANEL' => true,
                'SHOW_PAGINATION' => false,
                'SHOW_SELECTED_COUNTER' => false,
                'SHOW_TOTAL_COUNTER' => true,
                'SHOW_PAGESIZE' => false,
                'SHOW_ACTION_PANEL' => false,
                'ALLOW_COLUMNS_SORT' => false,
                'ALLOW_COLUMNS_RESIZE' => false,
                'ALLOW_HORIZONTAL_SCROLL' => true,
                'ALLOW_SORT' => false,
                'ALLOW_PIN_HEADER' => true,
                'AJAX_OPTION_HISTORY' => 'N',
                'TOTAL_ROWS_COUNT_HTML' => Loc::getMessage('IIE_TOTAL') . ': ' . count($rows),
            ],
        ];

        if ($this->arParams['ID']) {
            $row = $this->getDataClass()::getRow([
                'select' => [
                    'ID',
                    'UF_NAME',
                    'UF_FULL_DESCRIPTION',
                ],
                'filter' => [
                    '=ID' => $this->arParams['ID'],
                ],
            ]);
            if ($row) {
                $this->arResult['item'] = [
                    'id' => $row['ID'],
                    'name' => $row['UF_NAME'],
                    'description' => $row['UF_FULL_DESCRIPTION'],
                ];
            }
        }
    }

    /**
     * @return array
     */
    protected function getGridItems(): array
    {
        // d7 РІС‹Р±РёРІР°РµС‚ РѕС€РёР±РєРё, С‡С‚Рѕ РґР»СЏ СЃРІРѕР№СЃС‚РІР° INDICATORS РЅРµС‚ РїРѕР»СЏ description, РїРѕСЌС‚РѕРјСѓ РІС‹Р±РѕСЂРєР° РЅР° СЃС‚Р°СЂРѕРј СЏРґСЂРµ
        $filter = [
            'IBLOCK_ID' => \Bitrix\Iblock\Elements\ElementIthiveCompetentiesTable::getEntity()->getIblock()->getId(),
        ];
        if ($this->arParams['ID']) {
            $filter['=PROPERTY_INDICATORS'] = $this->arParams['ID'];
        } else {
            $filter['=ID'] = $this->arParams['COMPETENCE_ID'];
        }
        $select = [
            'ID',
            'NAME',
            'PROPERTY_INDICATORS',
            'PROPERTY_INDICATORS_ENABLE_POINTS',
            'PROPERTY_INDICATORS_MULTIPLE_SELECT',
            'PROPERTY_INDICATORS_SCALE_SCORE',
        ];
        $dbItems = CIBlockElement::GetList([], $filter, false, false, $select);
        $arItems = [];

        while ($row = $dbItems->fetch()) {
            $points = 0;
            $totalPoints = 0;
            foreach ($row['PROPERTY_INDICATORS_DESCRIPTION'] as $index => $descr) {
                $indicatorId = $row['PROPERTY_INDICATORS_VALUE'][$index];
                $descr = (int)$descr;
                if ($indicatorId == $this->arParams['ID']) {
                    $points = $descr;
                }

                $totalPoints += $descr;
            }

            $item = [
                'ID' => $row['ID'],
                'NAME' => $row['NAME'],
                'POINTS' => $points,
                'PERCENT' => $totalPoints > 0 ? round(100 * ($points / $totalPoints)) : 0,
                'SETTINGS' => [
                    'enablePoints' => !!$row['PROPERTY_INDICATORS_ENABLE_POINTS_VALUE'],
                    'multipleSelectValue' => !!$row['PROPERTY_INDICATORS_MULTIPLE_SELECT_VALUE'],
                    'scaleScoreValue' => !!$row['PROPERTY_INDICATORS_SCALE_SCORE_VALUE'],
                ],
            ];

            $arItems[] = $item;
        }

        return $arItems;
    }

    /**
     * @param \Bitrix\Main\Error $error
     */
    protected function addError(Error $error)
    {
        $this->errorCollection->setError($error);
    }

    /**
     * @param array $errors
     */
    protected function addErrors(array $errors)
    {
        foreach ($errors as $error) {
            $this->addError($error);
        }
    }
}