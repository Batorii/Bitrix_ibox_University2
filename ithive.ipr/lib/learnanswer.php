<?php

namespace IPR;

use \Bitrix\Main\Entity;
use Bitrix\Main\ORM\Fields\Relations\Reference;
use Bitrix\Main\ORM\Query\Join;

/**
 * Class LearnAnswerTable
 *
 * @package IPR
 */
class LearnAnswerTable extends Entity\DataManager
{
    /**
     * get table name of learn answer
     *
     * @return string
     */
    public static function getTableName()
    {
        return "b_learn_answer";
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
            new Entity\IntegerField('QUESTION_ID'),
            new Entity\IntegerField('SORT', [
                'default_value' => 10
            ]),
            new Entity\TextField('ANSWER'),
            new Entity\BooleanField('CORRECT', [
                'values' => ['Y', 'N']
            ]),
            new Reference('LEARN_ANSWER', \IPR\AnswerTable::class, Join::on('this.ID', 'ref.ANSWER_ID')),
        ];
    }
}
