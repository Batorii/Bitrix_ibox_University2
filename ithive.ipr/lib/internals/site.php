<?php

namespace IPR\Internals;

use Bitrix\Main\Entity;

/**
 * Class SiteTable
 *
 * @package IPR\Internals
 */
class SiteTable extends Entity\DataManager
{
    /**
     * get table name of landings
     *
     * @return string
     */
    public static function getTableName()
    {
        return "b_landing_site";
    }

    /**
     * get map of landings table
     *
     * @throws \Bitrix\Main\SystemException
     * @return array
     *
     * format:
        [
            'ID' =>
            [
                'primary' => true,
                'autocomplete' => true,
                'title' => 'ID'
            ]
            ...
        ]
     */
    public static function getMap()
    {
        return array(
            'ID' => new Entity\IntegerField('ID', array(
                'primary' => true,
                'autocomplete' => true,
                'title' => 'ID'
            )),
            'CODE' => new Entity\StringField('CODE', array()),
            'ACTIVE' => new Entity\StringField('ACTIVE', array()),
            'DELETED' => new Entity\StringField('DELETED', array()),
            'TITLE' => new Entity\StringField('TITLE', array()),
            'XML_ID' => new Entity\StringField('XML_ID', array()),
            'DESCRIPTION' => new Entity\StringField('DESCRIPTION', array()),
            'TYPE' => new Entity\StringField('TYPE', array()),
            'TPL_ID' => new Entity\IntegerField('TPL_ID', array('default_value' => 0)),
            'TPL_CODE' => new Entity\StringField('TPL_CODE', array()),
            'SPECIAL' => new Entity\StringField('SPECIAL', array(
                'default_value' => 'N'
            )),
        );
    }
}
