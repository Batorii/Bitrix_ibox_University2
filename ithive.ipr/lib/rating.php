<?php

namespace IPR;

use Bitrix\Main\Entity;
use \Bitrix\Main\Application;

/**
 * Class CourcesRatingTable
 *
 * @package IPR
 */
class CourcesRatingTable extends Entity\DataManager
{
    /**
     * get table name of IPR courses ratings
     *
     * @return string
     */
    public static function getTableName()
    {
        return "ipr_courses_rating";
    }

    /**
     * get map of IPR courses ratings table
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
            "USER_ID" => [
                "data_type" => "integer",
                "required" => true,
            ],
            "COURSE_ID" => [
                "data_type" => "integer",
                "required" => true,
            ],
            "SCORE" => [
                "data_type" => "integer",
                "required" => true,
            ],
			'VOTING_DATE'=>[
				"data_type" => "datetime",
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
                    'ipr_courses_rating',
                    [
                        'ID' => new Entity\IntegerField(
                            'ID',
                            [
                                'primary' => true,
                                'autocomplete' => true
                            ]
                        ),
                        'USER_ID' => new Entity\IntegerField(
                            'USER_ID',
                            [
                                "required" => true,
                            ]
                        ),
                        'COURSE_ID' => new Entity\IntegerField(
                            'COURSE_ID',
                            [
                                "required" => true,
                            ]
                        ),
                        'SCORE' => new Entity\IntegerField(
                            'SCORE',
                            [
                                "required" => true,
                            ]
                        ),
                        'VOTING_DATE' => new Entity\DatetimeField(
                            'VOTING_DATE',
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
