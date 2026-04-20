<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Main\Grid\Declension;
use Bitrix\Main\Grid\Options;
use Bitrix\Main\Localization\Loc;

class IprIndicatorEditGrid
{
    public const GRID_ID = 'ipr_indicator_edit';

    protected Options $options;

    protected Declension $declension;

    public function __construct()
    {
        $this->options = new Options(self::GRID_ID);

        $this->declension = new Declension(
            Loc::getMessage('POINTS_1'),
            Loc::getMessage('POINTS_2'),
            Loc::getMessage('POINTS_5')
        );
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
                'id' => 'NAME',
                'name' => Loc::getMessage('IIE_NAME'),
                'sort' => 'NAME',
                'default' => true,
                'width' => 225,
            ],
            [
                'id' => 'POINTS',
                'name' => Loc::getMessage('IIE_POINTS'),
                'default' => true,
                'width' => 91,
            ],
            [
                'id' => 'SETTINGS',
                'name' => Loc::getMessage('IIE_SETTINGS'),
                'default' => true,
                'width' => 348,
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
     * @param $rows
     * @param int $editableCompetencyId
     * @return array
     */
    public function prepareRows($rows, $editableCompetencyId = 0): array
    {
        return array_map(function ($row) use ($editableCompetencyId) {
            ob_start();
            global $APPLICATION;
            $APPLICATION->IncludeComponent('ithive:ipr.competencies.view', '', [
                'COMPETENCY_IDS' => [$row['ID']],
            ]);
            $competenciesHtml = ob_get_contents();
            ob_end_clean();

            $arHtml = [];
            $arHtml[] = Loc::getMessage('IIE_SETTINGS_ROW', [
                '#LABEL#' => Loc::getMessage('IIE_ENABLE_POINTS'),
                '#CHECKBOX_ATTRS#' => $row['SETTINGS']['enablePoints'] ? 'checked="checked"' : '',
            ]);
            if ($row['SETTINGS']['enablePoints']) {
                $arHtml[] = Loc::getMessage('IIE_SETTINGS_ROW', [
                    '#LABEL#' => Loc::getMessage('IIE_MULTIPLE_SELECT_VALUE'),
                    '#CHECKBOX_ATTRS#' => $row['SETTINGS']['multipleSelectValue'] ? 'checked="checked"' : '',
                ]);
            } else {
                $arHtml[] = Loc::getMessage('IIE_SETTINGS_ROW', [
                    '#LABEL#' => Loc::getMessage('IIE_SCALE_SCORE_VALUE'),
                    '#CHECKBOX_ATTRS#' => $row['SETTINGS']['scaleScoreValue'] ? 'checked="checked"' : '',
                ]);
            }

            $key = $editableCompetencyId == $row['ID'] ? 'IIE_COMPETENCY_EDITABLE_ROW' : 'IIE_COMPETENCY_ROW';

            return [
                'data' => $row,
                'columns' => [
                    'NAME' => Loc::getMessage($key, [
                        '#COMPETENCY_HTML#' => $competenciesHtml,
                        '#ID#' => $row['ID'],
                        '#NAME#' => $row['NAME'],
                    ]),
                    'POINTS' => $row['SETTINGS']['scaleScoreValue']
                        ? "{$row['POINTS']} ({$row['PERCENT']}%)"
                        : "{$row['POINTS']} {$this->declension->get($row['POINTS'])}",
                    'SETTINGS' => implode('', $arHtml),
                ],
            ];
        }, $rows);
    }
}