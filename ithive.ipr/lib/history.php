<?php

namespace IPR;

use Bitrix\Main\Entity;
use \Bitrix\Main\Application;

/**
 * Class HistoryTable
 *
 * @package IPR
 */
class HistoryTable extends Entity\DataManager
{
    /**
     * get table name of IPR history
     *
     * @return string
     */
    public static function getTableName()
    {
        return "ipr_history";
    }

    /**
     * get map of IPR history table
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
            "ID_USER" => [
                "data_type" => "integer",
                "required" => true,
            ],
            "ID_IPR" => [
                "data_type" => "integer",
                "required" => true,
            ],
            "ID_ELEMENT" => [
                "data_type" => "integer",
                "required" => true,
            ],
            "TYPE_ELEMENT" => [
                "data_type" => "string",
                "required" => true,
            ],
            "EVENT" => [
                "data_type" => "string",
                "required" => true,
            ],
            "PROP" => [
                "data_type" => "text",
                "required" => false
            ],
            "BEFORE" => [
                "data_type" => "text",
                "required" => false
            ],
            "AFTER" => [
                "data_type" => "text",
                "required" => false
            ],
            "NOTE" => [
                "data_type" => "text",
                "required" => false
            ],
            "CREATED" => [
                "data_type" => "datetime",
                "required" => false
            ],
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
                    'ipr_history',
                    [
                        'ID' => new Entity\IntegerField(
                            'ID',
                            [
                                'primary' => true,
                                'autocomplete' => true
                            ]
                        ),
                        'ID_USER' => new Entity\IntegerField(
                            'ID_USER',
                            [
                                "nullable" => true,
                            ]
                        ),
                        'ID_IPR' => new Entity\IntegerField(
                            'ID_IPR',
                            [
                                "nullable" => true,
                            ]
                        ),
                        'ID_ELEMENT' => new Entity\IntegerField(
                            'ID_ELEMENT',
                            [
                                "nullable" => true,
                            ]
                        ),
                        'TYPE_ELEMENT' => new Entity\StringField(
                            'TYPE_ELEMENT',
                            [
                                "nullable" => true,
                            ]
                        ),
                        'EVENT' => new Entity\StringField(
                            'EVENT',
                            [
                                "nullable" => true,
                            ]
                        ),
                        'PROP' => new Entity\TextField(
                            'PROP',
                            [
                                "nullable" => true,
                            ]
                        ),
                        'CODE_PROP' => new Entity\StringField(
                            'CODE_PROP',
                            [
                                "nullable" => true,
                            ]
                        ),
                        'BEFORE' => new Entity\TextField(
                            'BEFORE',
                            [
                                "nullable" => true,
                            ]
                        ),
                        'AFTER' => new Entity\TextField(
                            'AFTER',
                            [
                                "nullable" => true,
                            ]
                        ),
                        'NOTE' => new Entity\TextField(
                            'NOTE',
                            [
                                "nullable" => true,
                            ]
                        ),
                        'CREATED' => new Entity\DatetimeField(
                            'CREATED',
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
