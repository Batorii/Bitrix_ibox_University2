<?php

namespace IPR;

use \Bitrix\Main\Entity;

/**
 * Class TestResultTable
 *
 * @package IPR
 */
class TestResultTable extends Entity\DataManager
{
    /**
     * get table name of learn test results
     *
     * @return string
     */
    public static function getTableName()
    {
        return "b_learn_test_result";
    }

    /**
     * get map of learn test results table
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
            "ATTEMPT_ID" => [
                "data_type" => "integer",
                "required" => true,
            ],
            "QUESTION_ID" => [
                "data_type" => "integer",
                "required" => true,
            ],
            "RESPONSE" => [
                "data_type" => "integer",
                "required" => true,
            ],
            "POINT" => [
                "data_type" => "integer",
                "required" => true,
            ],
            "CORRECT" => [
                "data_type" => "string",
                "required" => true,
            ],
            "ANSWERED" => [
                "data_type" => "string",
                "required" => true,
            ],
        ];
    }
}
