<?php

namespace IPR;

use Bitrix\Main\Entity;

/**
 * Class TestTable
 *
 * @package IPR
 */
class TestTable extends Entity\DataManager
{
    /**
     * get table name of learn tests
     *
     * @return string
     */
    public static function getTableName()
    {
        return 'b_learn_test';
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
            "COURSE_ID" => [
                "data_type" => "integer",
                "required" => true,
            ],
            "NAME" => [
                "data_type" => "string",
                "required" => true,
            ],
            "ACTIVE" => [
                "data_type" => "string",
                "required" => true,
            ],
            "SORT" => [
                "data_type" => "string",
                "required" => true,
            ],
            "APPROVED" => [
                "data_type" => "string",
                "required" => true,
            ],
            "COMPLETED_SCORE" => [
                "data_type" => "string",
                "required" => true,
            ],
            "ATTEMPT_LIMIT" => [
                "data_type" => "string",
                "required" => true,
            ],
            "TIME_LIMIT" => [
                "data_type" => "string",
                "required" => true,
            ]
        ];
    }
}
