<?php

namespace IPR;

use \Bitrix\Main\Entity;

/**
 * Class CourseTable
 *
 * @package IPR
 */
class CourseTable extends Entity\DataManager
{
    /**
     * get table name of learn courses
     *
     * @return string
     */
    public static function getTableName()
    {
        return "b_learn_course";
    }

    /**
     * get map of learn courses table
     *
     * @return array
     *
     * format:
        [
            'ID' =>
            [
                "primary" => true,
                "autocomplete" => true
            ]
            ...
        ]
     */
    public static function getMap()
    {
        return [
            new Entity\IntegerField('ID', [
                'primary' => true,
                'autocomplete' => true
            ]),
            new Entity\DatetimeField('TIMESTAMP_X', [
                'default_value' => new \Bitrix\Main\Type\Datetime
            ]),
            new Entity\BooleanField('ACTIVE', [
                'values' => ['Y', 'N'],
                'default_value' => 'Y'
            ]),
            new Entity\StringField('NAME'),
            new Entity\IntegerField('SORT', [
                'default_value' => 500
            ]),
            new Entity\DatetimeField('ACTIVE_FROM'),
            new Entity\DatetimeField('ACTIVE_TO'),
            new Entity\BooleanField('RATING', [
                'values' => ['Y', 'N']
            ]),
            new Entity\StringField('RATING_TYPE', [
                'size' => 50
            ]),
            new Entity\BooleanField('SCORM', [
                'values' => ['Y', 'N'],
                'default_value' => 'N'
            ]),
            new Entity\IntegerField('LINKED_LESSON_ID'),
            new Entity\IntegerField('JOURNAL_STATUS', [
                'default_value' => 0
            ])
        ];
    }
}
