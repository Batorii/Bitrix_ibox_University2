<?php

namespace IPR;

use \Bitrix\Main\Entity;

/**
 * Class TestAttemptTable
 *
 * @package IPR
 */
class TestAttemptTable extends Entity\DataManager
{
    /**
     * get table name of learn attempts
     *
     * @return string
     */
    public static function getTableName()
    {
        return 'b_learn_attempt';
    }

    /**
     * get map of learn attempts table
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
            "STUDENT_ID" => [
                "data_type" => "integer",
                "required" => true,
            ],
            "DATE_START" => [
                "data_type" => "datetime",
                "required" => true,
            ],
            "DATE_END" => [
                "data_type" => "datetime",
                "required" => true,
            ],
            "STATUS" => [
                "data_type" => "string",
                "required" => true,
            ],
            'COMPLETED'=>[
                "data_type" => "string",
                "required" => true,
            ],
            'SCORE'=>[
                "data_type" => "integer",
                "required" => true,
            ],
            'MAX_SCORE'=>[
                "data_type" => "integer",
                "required" => true,
            ],
            'QUESTIONS'=>[
                "data_type" => "integer",
                "required" => true,
            ]
        ];
    }

    /**
     * get list of tests and attempts
     *
     * @param $courseId
     * @param int $userId
     *
     * @return array
     *
     * format:
        [
            17 =>
            [
                'ID' => 17,
                'COURSE_ID' => 60,
                'NAME' => 'Name',
                'ACTIVE' => 'Y',
                'APPROVED' => 'Y',
                'COMPLETED_SCORE' => 100,
                'ATTEMPT_LIMIT' => 0,
                'TIME_LIMIT' => 0,
                'COMPLETED' => '',
                'ATTEMPTS' => []
            ]
        ]
     */
    public static function getUserAttemptsWithTestInfo($courseId, int $userId = 0)
    {
        if ($userId === 0) {
            $userId = $GLOBALS['USER']->GetId();
        }

        $tests = [];
        $res = TestTable::getList([
            'select' => [
                '*'
            ],
            'filter' => [
                'COURSE_ID' => $courseId
            ]
        ]);
        while ($row = $res->fetch())
        {
            $row['COMPLETED'] = false;
            $row['ATTEMPTS'] = [];
            $tests[$row['ID']] = $row;
        }

        $attempts = [];
        $res = TestAttemptTable::getList([
            'select' => [
                '*'
            ],
            'filter' => [
                'STUDENT_ID' => $userId,
                'TEST_ID' => array_keys($tests)
            ],
            'order' => [
                'DATE_END' => 'DESC'
            ]
        ]);
        while ($row = $res->fetch())
        {
            $attempts[$row['ID']] = $row;
        }

        foreach ($tests as $testId => $testData)
        {
            foreach ($attempts as $attemptId => $attemptData)
            {
                if ((int)$attemptData['TEST_ID'] === (int)$testId) {
                    $tests[$testId]['ATTEMPTS'][$attemptId] = $attemptData;
                }
            }
        }

        return $tests;
    }
}
