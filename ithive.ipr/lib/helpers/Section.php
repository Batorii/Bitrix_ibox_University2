<?php

namespace IPR\Helpers;

use Bitrix\Iblock\Model\Section as SectionModel;
use Bitrix\Main\Loader;

class Section
{
    public function __construct()
    {
        Loader::includeModule('iblock');
    }

    /**
     * Gets specified sections list with nested sections, if they exists.
     *
     * @param int $iblockId
     * @param array $sectionIds
     * @return array
     *
     * @throws \Bitrix\Main\ArgumentException
     * @throws \Bitrix\Main\ObjectPropertyException
     * @throws \Bitrix\Main\SystemException
     */
    public function getNested(int $iblockId, array $sectionIds)
    {
        if (!$sectionIds) {
            return [];
        }

        $arSections = $this->getSections($iblockId, $sectionIds);
        $arFilter = [
            'LOGIC' => 'OR',
            ['=ID' => -1],
        ];
        foreach ($arSections as $section) {
            $arFilter[] = [
                '>=LEFT_MARGIN' => $section['left'],
                '<=RIGHT_MARGIN' => $section['right'],
            ];
        }
        $arFilter = [
            '=IBLOCK_ID' => $iblockId,
            $arFilter,
        ];

        $entity = SectionModel::compileEntityByIblock($iblockId);
        $dbSections = $entity::getList([
            'select' => [
                'ID',
                'LEFT_MARGIN',
                'RIGHT_MARGIN',
                'UF_HEAD',
            ],
            'filter' => $arFilter,
        ]);
        while ($item = $dbSections->fetch()) {
            foreach($arSections as $section) {
                if ($section['left'] <= $item['LEFT_MARGIN'] && $section['right'] >= $item['RIGHT_MARGIN']) {
                    $arSections[$section['id']]['children'][$item['ID']] = [
                        'id' => $item['ID'],
                        'left' => $item['LEFT_MARGIN'],
                        'right' => $item['RIGHT_MARGIN'],
                        'head' => $item['UF_HEAD'],
                    ];
                }
            }
        }

        return $arSections;
    }

    /**
     * Gets specified sections list
     *
     * @param int $iblockId
     * @param array $sectionIds
     * @return array
     *
     * @throws \Bitrix\Main\ArgumentException
     * @throws \Bitrix\Main\ObjectPropertyException
     * @throws \Bitrix\Main\SystemException
     */
    public function getSections(int $iblockId, array $sectionIds)
    {
        $entity = SectionModel::compileEntityByIblock($iblockId);
        $dbSections = $entity::getList([
            'select' => [
                'ID',
                'LEFT_MARGIN',
                'RIGHT_MARGIN',
                'UF_HEAD',
            ],
            'filter' => [
                '=ID' => $sectionIds,
                '=IBLOCK_ID' => $iblockId,
            ],
        ]);
        $arSections = [];
        while ($item = $dbSections->fetch()) {
            $arSections[$item['ID']] = [
                'id' => $item['ID'],
                'left' => $item['LEFT_MARGIN'],
                'right' => $item['RIGHT_MARGIN'],
                'head' => $item['UF_HEAD'],
                'children' => [],
            ];
        }

        return $arSections;
    }

    /**
     * Gets a list of sections of the information block with the specified parameters
     * 
     * @param int $iblockId
     * @param int $sectionId
     * @param array $arOrder
     * @param array $arFilter
     * @param array $arSelect
     * @param $limit
     * @param $runtime
     * @return array
     * @throws \Bitrix\Main\ArgumentException
     * @throws \Bitrix\Main\ObjectPropertyException
     * @throws \Bitrix\Main\SystemException
     */
    public static function getSectionList(
        int $iblockId,
        int $sectionId = 0,
        array $arOrder = [],
        array $arFilter = [],
        array $arSelect = [],
        $limit = null,
        $runtime = null,
    ): array
    {
        if (!Loader::includeModule("iblock") || !$iblockId) {
            return [];
        }

        $entity = SectionModel::compileEntityByIblock($iblockId);

        if (!$entity) {
            return [];
        }

        if (empty($arSelect)) {
            $arSelect = ["*"];
        } else {
            $arSelect[] = "ID";
            $arSelect[] = "NAME";
        }

        $arSelect = array_unique($arSelect);

        if ($sectionId) {
            $arFilter["ID"] = $sectionId;

            $arList = $entity::getRow([
                "order" => $arOrder,
                "filter" => $arFilter,
                "select" => $arSelect,
                "limit" => $limit,
                "runtime" => $runtime
            ]);
        } else {
            $arList = $entity::getList([
                "order" => $arOrder,
                "filter" => $arFilter,
                "select" => $arSelect,
                "limit" => $limit,
                "runtime" => $runtime
            ])->fetchAll();
        }

        return $arList ?: [];
    }
}