<?php

namespace IPR;

use \Bitrix\Main\Entity;
use Bitrix\Main\ORM;
use Bitrix\Main\ORM\Fields\Relations\Reference;
use Bitrix\Main\ORM\Query\Join;

/**
 * Class LearnLessonTable
 *
 * @package IPR
 */
class LearnLessonTable extends Entity\DataManager
{
    /**
     * get table name of learn lessons
     *
     * @return string
     */
    public static function getTableName()
    {
        return "b_learn_lesson";
    }

    /**
     * get map of learn lessons table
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
            new Entity\DatetimeField('TIMESTAMP_X', [
                'default_value' => new \Bitrix\Main\Type\Datetime
            ]),
            new Entity\DatetimeField('DATE_CREATE'),
            new Entity\IntegerField('CREATED_BY'),
            new Entity\BooleanField('ACTIVE', [
                'values' => ['Y', 'N'],
                'default_value' => 'Y'
            ]),
            new Entity\IntegerField('COURSE_ID', [
                'default_value' => 0
            ]),
            new Entity\IntegerField('CHAPTER_ID'),
            new Entity\StringField('NAME'),
            new Entity\IntegerField('SORT', [
                'default_value' => 500
            ]),
            new Entity\IntegerField('PREVIEW_PICTURE'),
            new Entity\TextField('KEYWORDS'),
            new Entity\TextField('PREVIEW_TEXT'),
            new Entity\BooleanField('PREVIEW_TEXT_TYPE', [
                'values' => ['text', 'html'],
                'default_value' => 'text'
            ]),
            new Entity\IntegerField('DETAIL_PICTURE'),
            new Entity\TextField('DETAIL_TEXT'),
            new Entity\BooleanField('DETAIL_TEXT_TYPE', [
                'values' => ['text', 'html', 'file'],
                'default_value' => 'text'
            ]),
            new Entity\TextField('LAUNCH'),
            new Entity\StringField('CODE', [
                'size' => 50
            ]),
            new Entity\IntegerField('WAS_CHAPTER_ID'),
            new Entity\IntegerField('WAS_PARENT_CHAPTER_ID')
        );
    }
}
