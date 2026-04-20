<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Main\Localization\Loc;
use Bitrix\Main\UI\Filter\Options;
use Bitrix\UI\Toolbar\Facade\Toolbar;

class IprIndicatorListFilter
{
    public const FILTER_ID = 'ipr_indicators_list';

    protected Options $options;

    public function __construct()
    {
        $this->options = new Options(self::FILTER_ID);
    }

    /**
     * @return array[]
     */
    public function getColumns(): array
    {
        return [
            [
                'id' => 'UF_NAME',
                'name' => Loc::getMessage('UF_NAME'),
                'default' => true,
            ],
            [
                'id' => 'UF_FULL_DESCRIPTION',
                'name' => Loc::getMessage('UF_FULL_DESCRIPTION'),
                'default' => true,
            ],
        ];
    }

    /**
     * @return array
     */
    public function getFilter(): array
    {
        $filterData = $this->options->getFilter($this->getColumns());

        $arFilter = [];
        if ($this->hasValue($filterData, 'UF_NAME')) {
            $arFilter['%UF_NAME'] = $filterData['UF_NAME'];
        }
        if ($this->hasValue($filterData, 'UF_FULL_DESCRIPTION')) {
            $arFilter['%UF_FULL_DESCRIPTION'] = $filterData['UF_FULL_DESCRIPTION'];
        }
        if ($this->hasValue($filterData, 'FIND')) {
            $findFilter = [
                'LOGIC' => 'OR',
                '%UF_NAME' => $filterData['FIND'],
                '%UF_FULL_DESCRIPTION' => $filterData['FIND'],
            ];

            if ($arFilter) {
                $arFilter = [
                    'LOGIC' => 'OR',
                    $arFilter,
                    $findFilter,
                ];
            } else {
                $arFilter = $findFilter;
            }
        }

        return $arFilter;
    }

    /**
     *
     */
    public function renderFiler()
    {
        Toolbar::addFilter([
            'FILTER_ID' => self::FILTER_ID,
            'GRID_ID' => self::FILTER_ID,
            'FILTER' => $this->getColumns(),
            'ENABLE_LIVE_SEARCH' => false,
            'ENABLE_LABEL' => true,
        ]);

        if ($_REQUEST['IFRAME'] === 'Y') {
            global $APPLICATION;
            $APPLICATION->AddViewContent('inside_pagetitle_below', Toolbar::getFilter());
        }
    }

    /**
     * @param $arr
     * @param $key
     * @return bool
     */
    private function hasValue($arr, $key): bool
    {
        return isset($arr[$key]) && $arr[$key];
    }


}