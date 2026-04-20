<?php

namespace IPR;

use \Bitrix\Main\Entity;
use \Bitrix\Main\Application;

/**
 * Class IthiveTestTable
 *
 * @package IPR
 */
class IthiveTestTable extends Entity\DataManager
{
    /**
     * get table name of ithive learn tests
     *
     * @return string
     */
    public static function getTableName()
    {
        return "ithive_learn_test";
    }

    /**
     * get map of ithive learn tests table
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
            "TEST_ID" => [
                "data_type" => "integer",
                "required" => true,
            ],
            "REQUIRED_TEST" => [
                "data_type" => "string",
                "required" => true,
            ],
            "LEARNING_ID" => [
                "data_type" => "integer",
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
                    'ithive_learn_test',
                    [
                        'ID' => new Entity\IntegerField(
                            'ID',
                            [
                                'primary' => true,
                                'autocomplete' => true
                            ]
                        ),
                        'TEST_ID' => new Entity\IntegerField(
                            'TEST_ID',
                            [
                                "required" => true,
                            ]
                        ),
                        'REQUIRED_TEST' => new Entity\StringField(
                            'REQUIRED_TEST',
                            [
                                "required" => true,
                            ]
                        ),
                        'LEARNING_ID' => new Entity\IntegerField(
                            'LEARNING_ID',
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
