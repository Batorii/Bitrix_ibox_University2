<?php

namespace IPR\API\IprTemplate;

use Bitrix\Iblock\Elements\ElementProgramTemplatesTable;
use Bitrix\Main\Config\Option;
use Bitrix\Main\Loader;
use Bitrix\Main\UserGroupTable;
use Bitrix\Main\UserTable;
use IPR\Helpers\Section;

/**
 * Class IprTemplate
 *
 * @package IPR\API\IprTemplate
 */
class IprTemplate
{
    /**
     * get list of program tempates
     *
     * @param array $filter
     * @param array $select
     * @return array
     *
     * format:
        [
            14010 =>
            [
                'ID' => 14010,
                'NAME' => 'Name',
                'ACTIVE' => 'Y',
                ...
            ]
        ]
     *
     * @throws \Bitrix\Main\LoaderException
     */
    public static function getList(array $filter = [], array $select = []): array
    {
        Loader::includeModule("iblock");
        $arIprTemplate = [];

        (int)$iblockIprTemplateId = Option::get("ithive.ipr", "ipr_program_templates");
        if (!($iblockIprTemplateId > 0)) {
            return $arIprTemplate;
        }
        $filter["IBLOCK_ID"] = $iblockIprTemplateId;
        if (!empty($select)) {
            $select[] = "IBLOCK_ID";
            $select[] = "ID";
            $select = array_unique($select);
        }

        $resIprTemplates = \CIBlockElement::GetList([], $filter, false, false, $select);
        while ($iprTemplate = $resIprTemplates->fetch()) {
            $arIprTemplate[$iprTemplate["ID"]] = $iprTemplate;
        }

        return $arIprTemplate;
    }

    /**
     * Gets templates list (with "AUTO_START" property value equal "AUTO_START_Y")
     * of specified user.
     *
     * @param int $userId
     * @return array
     */
    public static function getAutostartTemplates(int $userId): array
    {
        $arResult = [];

        Loader::includeModule('iblock');

        $dbTemplates = ElementProgramTemplatesTable::getList([
            'select' => [
                'ID',
                'STR_DEPARTMENT_IDS' => 'AUTO_START_DEPT.VALUE',
            ],
            'filter' => [
                '=AUTO_START.ITEM.XML_ID' => 'AUTO_START_Y',
            ],
        ]);
        $arTemplates = [];

        $arDirectIds = [];
        $arNestedIds = [];
        while ($item = $dbTemplates->fetch()) {
            $depIds = $item['STR_DEPARTMENT_IDS'] ? explode(',', $item['STR_DEPARTMENT_IDS']) : [];
            $res = array_reduce($depIds, function ($arResult, $strDep) use (&$arDirectIds, &$arNestedIds){
                preg_match('/D(\d*)/', $strDep, $matches1);
                preg_match('/DR(\d*)/', $strDep, $matches2);

                if ($matches1[1]) {
                    $arResult['direct'][] = $matches1[1];
                    if (!in_array($matches1[1], $arDirectIds)) {
                        $arDirectIds[] = $matches1[1];
                    }
                }
                if ($matches2[1]) {
                    $arResult['direct'][] = $matches2[1];
                    $arResult['nested'][] = $matches2[1];
                    if (!in_array($matches2[1], $arDirectIds)) {
                        $arDirectIds[] = $matches2[1];
                    }
                    if (!in_array($matches2[1], $arNestedIds)) {
                        $arNestedIds[] = $matches2[1];
                    }
                }

                return $arResult;
            }, [
                'direct' => [],
                'nested' => [],
            ]);

            $arTemplates[] = [
                'id' => $item['ID'],
                'directDepartmentIds' => $res['direct'],
                'nestedDepartmentIds' => $res['nested'],
                'allNestedDepartmentIds' => [],
            ];
        }

        $iblockId = Option::get('intranet', 'iblock_structure', 0, SITE_ID);

        $obSection = new Section();
        $arSectionsNested = $obSection->getNested($iblockId, $arNestedIds);
        $arSections = $obSection->getSections($iblockId, $arDirectIds);

        foreach ($arTemplates as &$template) {
            $template['directDepartments'] = array_reduce($template['directDepartmentIds'], function ($res, $itemId) use($arSections) {
                if ($item = $arSections[$itemId]) {
                    unset($item['children']);
                    $res[$itemId] = $item;
                }

                return $res;
            }, []);
            $template['nestedDepartments'] =  array_reduce($template['nestedDepartmentIds'], function ($res, $itemId) use($arSectionsNested) {
                if ($item = $arSectionsNested[$itemId]) {
                    foreach ($item['children'] as $child) {
                        if (!$res[$child['id']]) {
                            $res[$child['id']] = $child;
                        }
                    }
                }

                return $res;
            }, []);
            $template['allNestedDepartmentIds'] = array_keys($template['nestedDepartments']);
        }

        if ($arTemplates) {
            $departmentIds = UserTable::getRow([
                'select' => ['UF_DEPARTMENT'],
                'filter' => [
                    '=ID' => $userId,
                ],
            ])['UF_DEPARTMENT'];

            $getDepartment = function($sectionIds, $arSections) use ($iblockId, $obSection) {
                $depId = reset($sectionIds);
                $section = $arSections[$depId];
                if (!$section['head']) {
                    foreach ($sectionIds as $depId) {
                        $section = $arSections[$depId];
                        if ($section['head']) {
                            break;
                        }
                    }
                }

                if (!$section['head']) {
                    $arSelect = [
                        'ID',
                    ];
                    $arParent = \CIBlockSection::GetNavChain($iblockId, $depId, $arSelect, true);
                    $ids = array_column($arParent, 'ID');
                    $arParent = $obSection->getSections($iblockId, $ids);
                    $arSections = [];
                    foreach ($ids as $id) {
                        if ($arParent[$id]) {
                            $arSections[] = $arParent[$id];
                        }
                    }
                    $arSections = array_reverse($arSections);

                    foreach ($arSections as $section) {
                        if ($section['head']) {
                            break;
                        }
                    }
                }

                if (!$section['head']) {
                    $adminUserId = UserGroupTable::getRow([
                        'select' => [
                            'USER_ID',
                        ],
                        'filter' => [
                            '=GROUP_ID' => 1,
                        ],
                        'order' => [
                            'USER_ID' => 'asc',
                        ],
                    ])['USER_ID'];

                    $section = [
                        'id' => 0,
                        'head' => $adminUserId,
                    ];
                }

                return $section;
            };

            if ($departmentIds) {
                $arSectionsNested = array_reduce($arSectionsNested, function ($arSections, $item) {
                    foreach ($item['children'] as $section) {
                        $arSections[$section['id']] = $section;
                    }
                    if (!isset($arSections[$item['id']])) {
                        unset($item['children']);
                        $arSections[$item['id']] = $item;
                    }

                    return $arSections;
                }, []);

                $arResult = array_reduce($arTemplates, function ($arResult, $template) use($departmentIds, $arSectionsNested, $arSections, $getDepartment) {
                    $intersect = array_intersect($template['directDepartmentIds'], $departmentIds);
                    $nestedIntersect = array_intersect($template['allNestedDepartmentIds'], $departmentIds);

                    if ($intersect) {
                        $section = $getDepartment($intersect, $arSections);
                    } elseif ($nestedIntersect) {
                        $section = $getDepartment($nestedIntersect, $arSectionsNested);
                    }

                    if (isset($section)) {
                        $arResult[$template['id']] = [
                            'id' => $template['id'],
                            'head' => $section['head'],
                        ];
                    }

                    return $arResult;
                }, []);
            }
        }

        return $arResult;
    }
}
