<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Main\Grid\Options;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\UI\PageNavigation;

class IprIndicatorListGrid
{
    public const GRID_ID = 'ipr_indicators_list';

    protected Options $options;

    protected PageNavigation $pageNavigation;

    public function __construct()
    {
        $this->options = new Options(self::GRID_ID);
    }

    /**
     * @return array[]
     */
    public function getColumns(): array
    {
        return [
            [
                'id' => 'ID',
                'name' => 'ID',
                'sort' => 'ID',
                'default' => false,
            ],
            [
                'id' => 'UF_NAME',
                'name' => Loc::getMessage('UF_NAME'),
                'sort' => 'UF_NAME',
                'default' => true,
            ],
            [
                'id' => 'UF_FULL_DESCRIPTION',
                'name' => Loc::getMessage('UF_FULL_DESCRIPTION'),
                'sort' => 'UF_FULL_DESCRIPTION',
                'default' => true,
            ],
            [
                'id' => 'BINDING',
                'name' => Loc::getMessage('BINDING'),
                'default' => true,
            ],
        ];
    }

    /**
     * @return array
     */
    public function getOrder(): array
    {
        return $this->options->GetSorting([
            'sort' => ['ID' => 'asc'],
        ])['sort'];
    }

    /**
     * @return \Bitrix\Main\UI\PageNavigation
     */
    public function getNavObject(): PageNavigation
    {
        if (!isset($this->pageNavigation)) {
            $navParams = $this->options->GetNavParams();
            $pageNavigation = new PageNavigation(self::GRID_ID);
            $pageNavigation->allowAllRecords(true)
                ->setPageSize($navParams['nPageSize'])
                ->initFromUri();

            $this->pageNavigation = $pageNavigation;
        }

        return $this->pageNavigation;
    }

    /**
     * @param $rows
     * @param $competenceId
     * @return array
     */
    public function prepareRows($rows, $competenceId): array
    {
        $competenceId = intval($competenceId);

        return array_map(function ($row) use($competenceId) {
            ob_start();
            global $APPLICATION;
            $APPLICATION->IncludeComponent('ithive:ipr.competencies.view', '', [
                'COMPETENCIES' => $row['BINDING'],
            ]);
            $competenciesHtml = ob_get_contents();
            ob_end_clean();

            return [
                'data' => $row,
                'columns' => [
                    'BINDING' => $competenciesHtml,
                ],
                'actions' => [
                    [
                        'text' => Loc::getMessage('EDIT'),
                        'onclick' => "window.openIndicatorEditSlider({$row['ID']}, {$competenceId})",
                    ],
                ],
            ];
        }, $rows);
    }
}