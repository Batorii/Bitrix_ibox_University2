<?php

namespace IPR;

use \Bitrix\Main\Entity;
use \Bitrix\Main\Application;

/**
 * Class QuestionTable
 *
 * @package IPR
 */
class QuestionTable extends Entity\DataManager
{
    /**
     * get table name of ithive learn questions
     *
     * @return string
     */
    public static function getTableName()
    {
        return "ithive_learn_question";
    }

    /**
     * get map of ithive learn questions table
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
            "ID" => [
                "data_type" => "integer",
                "primary" => true,
                "autocomplete" => true,
            ],
            "QUESTION_ID" => [
                "data_type" => "integer",
                "required" => true,
            ],
            "QUESTION_TYPE" => [
                "data_type" => "string",
                "required" => true,
            ]
        ];
    }

    /**
     * creates table if not exist
     */
    public static function createTable(): void
    {
        $connection = Application::getConnection();

        if (!$connection->isTableExists(static::getTableName())) {
            try {
                $connection->createTable(
                    'ithive_learn_question',
                    [
                        'ID' => new Entity\IntegerField(
                            'ID',
                            [
                                'primary' => true,
                                'autocomplete' => true
                            ]
                        ),
                        'QUESTION_ID' => new Entity\IntegerField(
                            'QUESTION_ID',
                            [
                                "required" => true,
                            ]
                        ),
                        'QUESTION_TYPE' => new Entity\StringField(
                            'QUESTION_TYPE',
                            [
                                "required" => true,
                            ]
                        ),
                    ],
                    ['ID'],
                    ['ID']
                );
            } catch (\Exception $exception) {
                echo $exception->getMessage();
            }
        }
    }
}
