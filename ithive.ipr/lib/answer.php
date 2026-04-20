<?php

namespace IPR;

use \Bitrix\Main\Entity;
use \Bitrix\Main\Application;

/**
 * Class AnswerTable
 *
 * @package IPR
 */
class AnswerTable extends Entity\DataManager
{
    /**
     * get table name of ithive learn answers
     *
     * @return string
     */
    public static function getTableName()
    {
        return "ithive_learn_answer";
    }

    /**
     * get map of ithive learn answers table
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
            ...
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
            "ANSWER_ID" => [
                "data_type" => "integer",
                "required" => true,
            ],
            "FILE_ONE_ID" => [
                "data_type" => "integer"
            ],
            "FILE_TWO_ID" => [
                "data_type" => "integer"
            ],
            "DESC_INPUT" => [
                "data_type" => "text"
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
                    'ithive_learn_answer',
                    [
                        'ID' => new Entity\IntegerField(
                            'ID',
                            [
                                'primary' => true,
                                'autocomplete' => true
                            ]
                        ),
                        'ANSWER_ID' => new Entity\IntegerField(
                            'ANSWER_ID',
                            [
                                "required" => true,
                            ]
                        ),
                        'FILE_ONE_ID' => new Entity\IntegerField(
                            'FILE_ONE_ID',
                            [
                                "nullable" => true,
                            ]
                        ),
                        'FILE_TWO_ID' => new Entity\IntegerField(
                            'FILE_TWO_ID',
                            [
                                "nullable" => true,
                            ]
                        ),
                        'DESC_INPUT' => new Entity\TextField(
                            'DESC_INPUT',
                            [
                                "nullable" => true,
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
