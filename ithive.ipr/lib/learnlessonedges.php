<?php

namespace IPR;

use \Bitrix\Main\Entity;
use Bitrix\Main\ORM;
use Bitrix\Main\ORM\Fields\Relations\Reference;
use Bitrix\Main\ORM\Query\Join;

/**
 * Class LearnLessonEdgesTable
 *
 * @package IPR
 */
class LearnLessonEdgesTable extends Entity\DataManager
{
    /**
     * get table name of learn lesson edges
     *
     * @return string
     */
    public static function getTableName()
    {
        return "b_learn_lesson_edges";
    }

    /**
     * get map of learn lesson edges table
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

            new Entity\IntegerField('SOURCE_NODE', array(
                'primary' => true,
                'autocomplete' => true
            )),
            new Entity\IntegerField('TARGET_NODE', array(
                'primary' => true,
                'autocomplete' => true
            )),
            new Entity\IntegerField('SORT', [
                'default_value' => 500
            ])
        );

    }
}
