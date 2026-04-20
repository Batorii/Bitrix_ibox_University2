<?php

namespace IPR;

use \Bitrix\Main\Entity;
use Bitrix\Main\ORM;
use Bitrix\Main\ORM\Fields\Relations\Reference;
use Bitrix\Main\ORM\Query\Join;

/**
 * Class LearnTestTable
 *
 * @package IPR
 */
class LearnTestTable extends Entity\DataManager
{
    /**
     * get table name of learn tests
     *
     * @return string
     */
    public static function getTableName()
    {
        return "b_learn_test";
    }

    /**
     * get map of learn tests table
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
            new Entity\IntegerField('COURSE_ID'),
            new Entity\DatetimeField('TIMESTAMP_X', [
                'default_value' => new \Bitrix\Main\Type\Datetime
            ]),
            new Entity\IntegerField('SORT', [
                'default_value' => 500
            ]),
            new Entity\BooleanField('ACTIVE', [
                'values' => ['Y', 'N'],
                'default_value' => 'Y'
            ]),
            new Entity\StringField('NAME'),
            new Entity\TextField('DESCRIPTION'),
            new Entity\BooleanField('DESCRIPTION_TYPE', [
                'values' => ['text', 'html'],
                'default_value' => 'text'
            ]),
            new Entity\IntegerField('ATTEMPT_LIMIT', [
                'default_value' => 0
            ]),
            new Entity\IntegerField('TIME_LIMIT', [
                'default_value' => 0
            ]),
            new Entity\IntegerField('COMPLETED_SCORE'),
            new Entity\BooleanField('QUESTIONS_FROM', [
                'values' => ['A', 'R', 'S', 'A2', 'C', 'L'],
                'default_value' => 'A'
            ]),
            new Entity\IntegerField('QUESTIONS_FROM_ID', [
                'default_value' => 0
            ]),
            new Entity\IntegerField('QUESTIONS_AMOUNT', [
                'default_value' => 0
            ]),
            new Entity\BooleanField('RANDOM_QUESTIONS', [
                'values' => ['Y', 'N'],
                'default_value' => 'Y'
            ]),
            new Entity\BooleanField('RANDOM_ANSWERS', [
                'values' => ['Y', 'N'],
                'default_value' => 'Y'
            ]),
            new Entity\BooleanField('APPROVED', [
                'values' => ['Y', 'N'],
                'default_value' => 'Y'
            ]),
            new Entity\BooleanField('INCLUDE_SELF_TEST', [
                'values' => ['Y', 'N'],
                'default_value' => 'N'
            ]),
            new Entity\BooleanField('PASSAGE_TYPE', [
                'values' => [0, 1, 2],
                'default_value' => 0
            ]),
            new Entity\IntegerField('PREVIOUS_TEST_ID'),
            new Entity\IntegerField('PREVIOUS_TEST_SCORE', [
                'default_value' => 0
            ]),
            new Entity\BooleanField('INCORRECT_CONTROL', [
                'values' => ['Y', 'N'],
                'default_value' => 'N'
            ]),
            new Entity\IntegerField('CURRENT_INDICATION', [
                'default_value' => 0
            ]),
            new Entity\IntegerField('FINAL_INDICATION', [
                'default_value' => 0
            ]),
            new Entity\IntegerField('MIN_TIME_BETWEEN_ATTEMPTS', [
                'default_value' => 0
            ]),
            new Entity\BooleanField('SHOW_ERRORS', [
                'values' => ['Y', 'N'],
                'default_value' => 'N'
            ]),
            new Entity\BooleanField('NEXT_QUESTION_ON_ERROR', [
                'values' => ['Y', 'N'],
                'default_value' => 'Y'
            ]),
            new Reference('LESSON', \IPR\LearnLessonTable::class, Join::on('this.COURSE_ID', 'ref.ID')),
            new Reference('LEARN_TEST', \IPR\IthiveTestTable::class, Join::on('this.ID', 'ref.ID')),
            new Reference('LEARNING', \IPR\CourseTable::class, Join::on('this.COURSE_ID', 'ref.ID')),
        );

    }
}

