<?php

namespace IPR;

use \Bitrix\Main\Entity;
use Bitrix\Main\ORM\Fields\Relations\Reference;
use Bitrix\Main\ORM\Query\Join;

/**
 * Class LearnQuestionTable
 *
 * @package IPR
 */
class LearnQuestionTable extends Entity\DataManager
{
    /**
     * get table name of learn question
     *
     * @return string
     */
    public static function getTableName()
    {
        return "b_learn_question";
    }

    /**
     * get map of learn question table
     *
     * @return array
     *
     * format:
        [
            'ID' =>
            [
                "data_type" => "integer",
                "primary" => true,
                "autocomplete" => true,
            ]
        ]
     */
    public static function getMap()
    {
        return [
            new Entity\IntegerField('ID', array(
                'primary' => true,
                'autocomplete' => true
            )),
            new Entity\BooleanField('ACTIVE', [
                'values' => ['Y', 'N'],
                'default_value' => 'Y'
            ]),
            new Entity\DatetimeField('TIMESTAMP_X', [
                'default_value' => new \Bitrix\Main\Type\Datetime
            ]),
            new Entity\IntegerField('LESSON_ID'),
            new Entity\BooleanField('QUESTION_TYPE', [
                'values' => ['S', 'M', 'R', 'T'],
                'default_value' => 'S'
            ]),
            new Entity\StringField('NAME'),
            new Entity\IntegerField('SORT', [
                'default_value' => 500
            ]),
            new Entity\TextField('DESCRIPTION'),
            new Entity\BooleanField('DESCRIPTION_TYPE', [
                'values' => ['text', 'html'],
                'default_value' => 'text'
            ]),
            new Entity\TextField('COMMENT_TEXT'),
            new Entity\IntegerField('FILE_ID'),
            new Entity\BooleanField('SELF', [
                'values' => ['Y', 'N'],
                'default_value' => 'N'
            ]),
            new Entity\IntegerField('POINT', [
                'default_value' => 10
            ]),
            new Entity\BooleanField('CORRECT_REQUIRED', [
                'values' => ['Y', 'N'],
                'default_value' => 'N'
            ]),
            new Entity\BooleanField('EMAIL_ANSWER', [
                'values' => ['Y', 'N'],
                'default_value' => 'N'
            ]),
            new Entity\TextField('INCORRECT_MESSAGE'),
            new Reference('CUSTOM_QUESTION', \IPR\QuestionTable::class, Join::on('this.ID', 'ref.QUESTION_ID')),
        ];
    }
}
