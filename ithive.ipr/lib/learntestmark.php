<?php

namespace IPR;

use \Bitrix\Main\Entity;
use Bitrix\Main\ORM;
use Bitrix\Main\ORM\Fields\Relations\Reference;
use Bitrix\Main\ORM\Query\Join;

/**
 * Class LearnTestMarkTable
 *
 * @package IPR
 */
class LearnTestMarkTable extends Entity\DataManager
{
    /**
     * get table name of learn test mark
     *
     * @return string
     */
    public static function getTableName()
    {
        return "b_learn_test_mark";
    }

    /**
     * get map of learn test mark table
     *
     * @return array
     *
     * format:
        [
            'ID' =>
            [
                "primary" => true,
                "autocomplete" => true,
            ]
            ...
        ]
     */
    public static function getMap()
    {
        return array(
            new Entity\IntegerField('ID', array(
                'primary' => true,
                'autocomplete' => true
            )),
            new Entity\IntegerField('TEST_ID'),
            new Entity\IntegerField('SCORE'),
            new Entity\StringField('MARK', [
                'size' => 50
            ]),
            new Entity\TextField('DESCRIPTION'),
        );

    }
}

