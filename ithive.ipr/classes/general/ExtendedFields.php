<?php

namespace IPR;

use Bitrix\Main\ArgumentException;
use Bitrix\Main\ObjectPropertyException;
use Bitrix\Main\SystemException;
use Bitrix\Iblock\ElementTable;
use Bitrix\Iblock\PropertyTable;

/**
 * Class ExtendedFields
 *
 * @package IPR
 */
class ExtendedFields
{
    /**
     * get list of extended fields
     *
     * @return array
     *
     * format:
        [
            'EX_TEST' =>
            [
                'ID' => 1708,
                'CODE' => 'EX_TEST'
                'NAME' => 'Name',
                ...
            ]
        ]
     *
     * @throws ArgumentException
     * @throws ObjectPropertyException
     * @throws SystemException
     */
    public static function getExtendedFields(): array
    {
        $iblock = Element::getIblockIdByCode('ipr_program_templates');
        $fieldList = [];
        $res = PropertyTable::getList([
            'select' => [
                'ID',
                'NAME',
                'LINK_IBLOCK_ID',
                'XML_ID',
                'CODE'
            ],
            'filter' => [
                '?CODE' => 'EX_',
                'IBLOCK_ID' => $iblock,
                'USER_TYPE' => 'EList',
                'ACTIVE' => 'Y'
            ]
        ]);
        while ($field = $res->fetch()) {
            if (mb_substr($field['CODE'], 0, 3) === 'EX_') {
                $fieldList[$field['LINK_IBLOCK_ID']] = $field;
            }
        }
        $res = ElementTable::getList([
            'select' => [
                'ID',
                'NAME',
                'IBLOCK_ID'
            ],
            'filter' => [
                'IBLOCK_ID' => array_keys($fieldList)
            ]
        ]);
        while ($element = $res->fetch()) {
            $fieldList[$element['IBLOCK_ID']]['VALUES'][$element['ID']] = $element['NAME'];
        }
        foreach ($fieldList as $iblockId => $fieldData) {
            $fieldList[$fieldData['CODE']] = $fieldData;
            unset($fieldList[$iblockId]);
        }
        return $fieldList ?: [];
    }
}