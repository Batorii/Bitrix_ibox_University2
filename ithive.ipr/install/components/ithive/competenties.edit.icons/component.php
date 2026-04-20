<?php

if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
    die();
}

use \Bitrix\Main\Localization\Loc;

$arResult = [];
$arResult = CompetenceEditIconsComponentHelper::getIcons();
$arResult['FILTER_PARAMS'] = CompetenceEditIconsComponentHelper::getFilterParams();
$this->IncludeComponentTemplate();

/**
 *
 */
class CompetenceEditIconsComponentHelper
{
    /**
     * @return array
     * @throws \Bitrix\Main\IO\FileNotFoundException
     */
    public static function getIcons(): array
    {
        $icons = [];
        $icons = Ipr\Helpers\FontAwesome::getBrandsIconList();
        foreach ($icons as $icon) {
            $arResult['ICONS'][$icon] = $icon;
        }
        return $arResult;
    }

    /**
     * @return array
     */
    public static function getFilterParams(): array
    {
        $result = [
            'GRID_ID' => 'competence_edit_icons',
            'FILTER_ID' => 'competence_edit_icons_filter',
            'FILTER' => [
                ['id' => 'NAME', 'name' => Loc::getMessage('NAME_FILTER_TITLE')],
            ],
            'FILTER_PRESETS' => [],
            'ENABLE_LIVE_SEARCH' => true,
            'ENABLE_LABEL' => true,
            'RESET_TO_DEFAULT_MODE' => false,
        ];
        return $result;
    }
}