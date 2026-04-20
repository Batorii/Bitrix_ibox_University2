<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Main\Config\Option;
use Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;

class IprCompetenciesView extends \CBitrixComponent
{
    public function __construct($component = null)
    {
        parent::__construct($component);

        Loader::includeModule('iblock');
        Loader::includeModule('ithive.ipr');
    }

    /**
     * Following values are available:
     *
     *      ['ITEMS_TO_SHOW'] - Maximum number of competencies displayed
     *
     *      ['PROGRAM_ID'] - Irp card ID
     *
     *      ['COMPETENCY_IDS'] - Competency IDs from the competency reference
     *
     *      ['COMPETENCIES'] - The generated list of competencies from the competency directory
     *          ['NAME']
     *          ['ICON_COLOR_1']
     *          ['ICON_COLOR_2']
     *          ['SHORT_NAME']
     *          ['ICON_CODE']
     *          ['SORT']
     *
     * @param array $arParams
     * @return array
     */
    public function onPrepareComponentParams($arParams)
    {
        $arParams['ITEMS_TO_SHOW'] = $arParams['ITEMS_TO_SHOW'] ? : 5;

        return parent::onPrepareComponentParams($arParams);
    }

    public function executeComponent()
    {
        $items = $this->extractCompetenciesList($this->arParams);
        $hiddenItemsCount = count($items) - $this->arParams['ITEMS_TO_SHOW'];

        $this->arResult = [
            'ITEMS' => $items,
            'ITEMS_TO_SHOW' => min($this->arParams['ITEMS_TO_SHOW'], count($items)),
            'HIDDEN_ITEMS_COUNT' => $hiddenItemsCount > -1 ? $hiddenItemsCount : 0,
        ];

        $this->includeComponentTemplate();
    }

    /**
     * Following values are available:
     *
     *      ['PROGRAM_ID'] - Irp card ID
     *
     *      ['COMPETENCY_IDS'] - Competency IDs from the competency reference
     *
     *      ['COMPETENCIES'] - The generated list of competencies from the competency directory
     *          ['NAME']
     *          ['ICON_COLOR_1']
     *          ['ICON_COLOR_2']
     *          ['SHORT_NAME']
     *          ['ICON_CODE']
     *          ['SORT']
     *
     * @param array $params
     *
     * @return array
     */
    public function extractCompetenciesList($params)
    {
        $arCompetencies = [];

        if ($params['PROGRAM_ID']) {
            $arCompetencies = $this->extractForProgramId($params['PROGRAM_ID']);
        } else if ($params['COMPETENCY_IDS']) {
            $arCompetencies = $this->extractForCompetencyIds($params['COMPETENCY_IDS']);
        } else if ($params['COMPETENCIES']) {
            $arCompetencies = $params['COMPETENCIES'];

            usort($arCompetencies, function ($a1, $a2) {
                if ($a1['SORT'] == $a2['SORT']) {
                    if ($a1['NAME'] == $a2['NAME']) {
                        return 0;
                    }
                    if ($a1['NAME'] < $a2['NAME']) {
                        return -1;
                    } else {
                        return 1;
                    }
                }

                if ($a1['SORT'] < $a2['SORT']) {
                    return -1;
                } else {
                    return 1;
                }
            });
        }

        return $this->prepareCompetencies($arCompetencies);
    }

    /**
     * Obtaining a list of competencies with the transferred Ipr ID
     *
     * @param int $programId
     * @return array
     */
    private function extractForProgramId($programId)
    {
        $iblockId = Option::get('ithive.ipr', 'ipr_iblock_competenties_in_ipr');

        $arCompetencyIds = [];
        $dbCompetencyIds = \CIBlockElement::GetList(
            [],
            [
                '=IBLOCK_ID' => $iblockId,
                '=PROPERTY_IPR' => $programId,
            ],
            false,
            false,
            [
                'PROPERTY_COMPETENCY',
            ]
        );
        while ($item = $dbCompetencyIds->fetch()) {
            $arCompetencyIds[] = $item['PROPERTY_IPR_VALUE'];
        }

        return $this->extractForCompetencyIds($arCompetencyIds);
    }

    /**
     * Getting a list of competencies with passed competency IDs
     *
     * @param array $competencyIds
     * @return array
     */
    private function extractForCompetencyIds($competencyIds)
    {
        $arComps = \IPR\API\IprCompetence\IprCompetence::getCompetencies($competencyIds);

        $arCompetencies = [];
        foreach ($arComps as $item) {
            $iconColor = $item['ICON_COLOR_VALUE_XML_ID'];
            $colors = explode('-', $iconColor);

            $arCompetencies[] = [
                'ID' => $item['ID'],
                'NAME' => $item['NAME'],
                'ICON_COLOR_1' => $colors[0],
                'ICON_COLOR_2' => $colors[1],
                'SHORT_NAME' => '',
                'ICON_CODE' => $item['ICON_CODE_VALUE'],
            ];
        }

        return $arCompetencies;
    }

    private function prepareCompetencies($arCompetencies)
    {
        foreach ($arCompetencies as $index => $competency) {
            if (empty($competency["ICON_CODE"])) {
                $competency["SHORT_NAME"] = $this->initShortCompetenceName($competency["NAME"]);
            } else {
                $competency["ICON_CODE"] .= ' fa-lg';
            }

            $arCompetencies[$index] = $competency;
        }

        return array_values($arCompetencies);
    }

    /**
     * Retrieving the first two characters of a passed competency name
     *
     * @param string $fullName
     * @return string
     */
    private function initShortCompetenceName($fullName): string
    {
        $shortName = '';
        $pattern = '#[' . Loc::getMessage("PERSONAL_CABINET_PROGRAM_INFO_COMPETENCIES_REG") . ']+#'.BX_UTF_PCRE_MODIFIER;
        if (preg_match_all($pattern, $fullName, $m)) {
            foreach ($m[0] as $word) {
                $shortName .= mb_strtoupper(mb_substr($word, 0, 1));
            }
        }

        return mb_substr($shortName, 0, 2);
    }
}