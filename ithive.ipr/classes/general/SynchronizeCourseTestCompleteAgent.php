<?php

namespace IPR;

use Bitrix\Main\SystemException;
use Bitrix\Main\ArgumentException;
use Bitrix\Main\ArgumentNullException;
use Bitrix\Main\ObjectPropertyException;
use Bitrix\Main\ArgumentOutOfRangeException;

use Bitrix\Iblock\Iblock;
use Bitrix\Main\Config\Option;

/**
 * Class SynchronizeCourseTestCompleteAgent
 *
 * @package IPR
 *
 * We automatically complete actions in IPR for tests and courses type action if its need
 */
class SynchronizeCourseTestCompleteAgent
{
    /**
     * get list of test and course ID and XML_ID from property TYPE for actions in IPR iblock
     *
     * @return array
     *
     * format:
        [
            'course' => 13409,
            'test' => 13416
        ]
     */
    private static function getTestAndCourseActionTypeIdList(): array
    {
        $typeListId = [];
        $res = \CIBlockPropertyEnum::GetList(
            [],
            [
                'PROPERTY_CODE' => 'TYPE',
                'XML_ID' => [
                    'test',
                    'course'
                ]
            ]
        );
        while ($row = $res->Fetch())
        {
            $typeListId[$row['XML_ID']] = $row['ID'];
        }
        return $typeListId;
    }

    /**
     * get list of entities ID and actions
     *
     * @return array
     *
     * format:
        [
            'ENTITIES_ID_LIST' =>
            [
                'USER_ID_LIST' =>
                [ 1, 4, 5 ],
                'COURSE_ID_LIST =>
                [ 2, 6, 3 ],
                'TEST_ID_LIST' =>
                [ 1, 7, 8 ]
            ]
            'ACTION_LIST' =>
            [
                '13841_1' =>
                [
                    'test' =>
                    [
                        [
                            'ID' => 13844,
                            'DATE_CREATE' => '03.11.2022 19:14:09',
                            'ACTION_TYPE' => 'test',
                            ...
                        ]
                    ],
                    'course' =>
                    [
                        [
                            'ID' => 13848,
                            'DATE_CREATE' => '03.11.2022 19:14:09',
                            'ACTION_TYPE' => 'course',
                            ...
                        ]
                    ]
                ]
            ]
        ]
     *
     * @throws ArgumentException
     * @throws ArgumentNullException
     * @throws ArgumentOutOfRangeException
     * @throws ObjectPropertyException
     * @throws SystemException
     */
    private static function getCourseTestActions(): array
    {
        $typeListId = self::getTestAndCourseActionTypeIdList();
        $entitiesIdList = [
            'USER_ID_LIST' => [],
            'COURSE_ID_LIST' => [],
            'TEST_ID_LIST' => [],
        ];
        $dataList = [];
        $DC = Iblock::wakeUp(Option::get('ithive.ipr', 'ipr_iblock_actions_in_ipr'))->getEntityDataClass();
        $res = $DC::getList([
            'select' => [
                'ID',
                'DATE_CREATE',
                'USER_' => 'USER',
                'DATE_CLOSED_' => 'DATE_CLOSED',
                'TYPE_' => 'TYPE',
                'ACT_ID_' => 'ACT_ID',
                'COMP_' => 'COMP'
            ],
            'filter' => [
                '=TYPE_VALUE' => $typeListId
            ]
        ]);
        while ($row = $res->fetch())
        {
            $row['ACT_ID_VALUE'] = (int)$row['ACT_ID_VALUE'];
            $row['DATE_CREATE'] = $row['DATE_CREATE']->toString();

            if ($row['TYPE_VALUE'] === $typeListId['course']) {
                $row['ACTION_TYPE'] = 'course';
            } else {
                $row['ACTION_TYPE'] = 'test';
            }

            if (!in_array($row['USER_VALUE'], $entitiesIdList['USER_ID_LIST'], true)) {
                $entitiesIdList['USER_ID_LIST'][] = $row['USER_VALUE'];
            }

            if ($row['ACTION_TYPE'] === 'course' && !in_array($row['ACT_ID_VALUE'], $entitiesIdList['COURSE_ID_LIST'], true)) {
                $entitiesIdList['COURSE_ID_LIST'][] = $row['ACT_ID_VALUE'];
            }

            if ($row['ACTION_TYPE'] === 'test' && !in_array($row['ACT_ID_VALUE'], $entitiesIdList['TEST_ID_LIST'], true)) {
                $entitiesIdList['TEST_ID_LIST'][] = $row['ACT_ID_VALUE'];
            }

            $dataList[$row['COMP_VALUE'].'_'.$row['USER_VALUE']][$row['ACTION_TYPE']][] = $row;
        }

        return [
            'ENTITIES_ID_LIST' => $entitiesIdList,
            'ACTION_LIST' => $dataList
        ];
    }

    /**
     * get list of tests attempts
     *
     * @param $testListId array
     * @param $userIdList array
     * @return array
     *
     * format:
        [
            38 =>
            [
                28 => '21.04.2023 19:28:45'
            ]
        ]
     *
     * @throws ArgumentException
     * @throws ObjectPropertyException
     * @throws SystemException
     */
    private static function getSuccessTestsAttempts(array $testListId, array $userIdList): array
    {
        $attemptList = [];
        $res = TestAttemptTable::getList([
            'select' => [
                'ID',
                'TEST_ID',
                'STUDENT_ID',
                'DATE_END',
                'STATUS',
                'COMPLETED'
            ],
            'filter' => [
                'LOGIC' => 'AND',
                [
                    'TEST_ID' => $testListId,
                    'STUDENT_ID' => $userIdList
                ],
                'STATUS' => 'F',
                'COMPLETED' => 'Y'
            ]
        ]);
        while ($row = $res->fetch())
        {
            $attemptList[$row['STUDENT_ID']][$row['TEST_ID']] = $row['DATE_END']->toString();
        }
        return $attemptList;
    }

    /**
     * get list of course test relation
     *
     * @param $courseIdList array
     * @param $testIdList array
     * @return array
     *
     * format:
        [
            38 =>
            [ 28, 39, 30 ]
        ]
     *
     * @throws ArgumentException
     * @throws ObjectPropertyException
     * @throws SystemException
     */
    private static function getCourseTestRelationList(array $courseIdList, array $testIdList): array
    {
        $courseTestRelationList = [];
        $res = TestTable::getList([
            'select' => [
                'ID',
                'COURSE_ID'
            ],
            'filter' => [
                'LOGIC' => 'AND',
                [
                    'ID' => $testIdList ?: [],
                    'COURSE_ID' => $courseIdList ?: []
                ]
            ]
        ]);
        while ($row = $res->fetch())
        {
            $courseTestRelationList[$row['COURSE_ID']][] = (int)$row['ID'];
        }
        return $courseTestRelationList;
    }

    /**
     * remove course action from actionList which don't have a tests
     *
     * @param $actionList array
     * @param $relationCourseTestList array
     * @return void
     */
    private static function removeNotContainTestsCoursesFromActions(array &$actionList, array $relationCourseTestList): void
    {
        foreach ($actionList as &$competenceActionList) {
            foreach ($competenceActionList['course'] as $index =>  $courseAction) {
                if (!array_key_exists($courseAction['ACT_ID_VALUE'], $relationCourseTestList)) {
                    unset($competenceActionList['course'][$index]);
                }
            }
        }
    }

    /**
     * get list of tidy data from action
     *
     * @param $actionList array
     * @param $relationCourseTestList array
     * @return array
     *
     * format:
        [
            31 =>
            [
                20974 =>
                [
                    'COURSE_LIST' =>
                    [
                        79 =>
                        [
                            'ID' => 20975,
                            'ACT_ID' => 79,
                            'COMPLETED' => 'N',
                            'DATE_CREATE' => '10.05.2023 23:30:07',
                            'DATE_COMPLETE' => '',
                            'TEST_LIST' => []
                        ]
                    ]
                ]
            ]
        ]
     */
    private static function getTidyActionsData(array $actionList, array $relationCourseTestList): array
    {
        $tidyData = [];
        foreach ($actionList as $complexId => $competenceActionList) {
            $explodedComplexId = explode('_', $complexId);
            [$compId, $userId] = $explodedComplexId;
            foreach ($competenceActionList['course'] as $action) {
                $tidyData[$userId][$compId]['COURSE_LIST'][$action['ACT_ID_VALUE']] = [
                    'ID' => $action['ID'],
                    'ACT_ID' => $action['ACT_ID_VALUE'],
                    'COMPLETED' => $action['DATE_CLOSED_VALUE'] ? 'Y' : 'N',
                    'DATE_CREATE' => $action['DATE_CREATE'],
                    'DATE_COMPLETE' => $action['DATE_CLOSED_VALUE'] ? str_replace('-', '.', $action['DATE_CLOSED_VALUE']) : '',
                    'TEST_LIST' => []
                ];
            }
            foreach ($competenceActionList['test'] as $action) {
                foreach ($relationCourseTestList as $courseId => $testList) {
                    if (in_array($action['ACT_ID_VALUE'], $testList, true)) {
                        $tidyData[$userId][$compId]['COURSE_LIST'][$courseId]['TEST_LIST'][$action['ACT_ID_VALUE']] = [
                            'ID' => $action['ID'],
                            'ACT_ID' => $action['ACT_ID_VALUE'],
                            'COMPLETED' => $action['DATE_CLOSED_VALUE'] ? 'Y' : 'N',
                            'DATE_CREATE' => $action['DATE_CREATE'],
                            'DATE_COMPLETE' => $action['DATE_CLOSED_VALUE'] ? str_replace('-', '.', $action['DATE_CLOSED_VALUE']) : ''
                        ];
                    }
                }
            }
        }
        return $tidyData;
    }

    /**
     * set completed date for tests in IPR action if its need
     *
     * @param $tidyActionList array
     * @param $successTestAttemptsList array
     * @return void
     */
    private static function completeTestsActionsIfNeed(array &$tidyActionList, array $successTestAttemptsList): void
    {
        if (count($successTestAttemptsList) > 0) {
            foreach ($tidyActionList as $userId => &$compData) {
                foreach ($compData as $compId => &$courseList) {
                    foreach ($courseList['COURSE_LIST'] as $courseId => &$courseData) {
                        foreach ($courseData['TEST_LIST'] as $testId => &$testData) {
                            if ($successTestAttemptsList[$userId] !== NULL && array_key_exists($testId, $successTestAttemptsList[$userId])) {
                                if ($testData['COMPLETED'] === 'N') {
                                    $dateCompare = $GLOBALS['DB']->CompareDates(
                                        $successTestAttemptsList[$userId][$testId],
                                        $testData['DATE_CREATE']
                                    );
                                    if ((int)$dateCompare > -1) {
                                        \CIBlockElement::SetPropertyValuesEx(
                                            $testData['ID'],
                                            '',
                                            [
                                                'DATE_CLOSED' => $successTestAttemptsList[$userId][$testId]
                                            ]
                                        );
                                        $testData['DATE_COMPLETE'] = $successTestAttemptsList[$userId][$testId];
                                        $testData['COMPLETED'] = 'Y';
                                    }
                                }
                            }
                        }
                    }
                }
            }
        }
    }

    /**
     * set completed date for courses in IPR action if its need
     *
     * @param $tidyActionList array
     * @return void
     */
    private static function completeCoursesActionsIfNeed(array &$tidyActionList): void
    {
        foreach ($tidyActionList as $userId => &$compData) {
            foreach ($compData as $compId => &$courseList) {
                foreach ($courseList['COURSE_LIST'] as $courseId => &$courseData) {
                    if ($courseData['COMPLETED'] === 'N') {
                        $allTestsCount = count($courseData['TEST_LIST']);
                        $completedTestsCount = 0;
                        $lastDate = '';
                        foreach ($courseData['TEST_LIST'] as $testId => &$testData) {
                            if ($testData['COMPLETED'] === 'Y') {
                                $completedTestsCount++;
                                $dateCompare = $GLOBALS['DB']->CompareDates(
                                    $testData['DATE_COMPLETE'],
                                    $lastDate
                                );
                                if ((int)$dateCompare === 1) {
                                    $lastDate = $testData['DATE_COMPLETE'];
                                }
                            }
                        }
                        if ($allTestsCount === $completedTestsCount) {
                            \CIBlockElement::SetPropertyValuesEx(
                                $courseData['ID'],
                                '',
                                [
                                    'DATE_CLOSED' => $lastDate
                                ]
                            );
                            $courseData['DATE_COMPLETE'] = $lastDate;
                            $courseData['COMPLETED'] = 'Y';
                        }
                    }
                }
            }
        }
    }

    /**
     * complete tests and courses agent
     *
     * We update property 'DATE_CLOSED' for elements in iblock with 'API_CODE' === 'IthiveIprActions'
     * with property 'TYPE.XML_ID' === 'test' OR 'TYPE.XML_ID' === 'course' if its need
     *
     * @return string
     * @throws ArgumentException
     * @throws ArgumentNullException
     * @throws ArgumentOutOfRangeException
     * @throws ObjectPropertyException
     * @throws SystemException
     */
    public static function run(): string
    {
        // Prepare data
        $data = self::getCourseTestActions();
        $successTestAttemptsList = self::getSuccessTestsAttempts(
            $data['ENTITIES_ID_LIST']['TEST_ID_LIST'],
            $data['ENTITIES_ID_LIST']['USER_ID_LIST']
        );
        $relationCourseTestList = self::getCourseTestRelationList(
            $data['ENTITIES_ID_LIST']['COURSE_ID_LIST'],
            $data['ENTITIES_ID_LIST']['TEST_ID_LIST']
        );

        // Remove unnecessary actions
        self::removeNotContainTestsCoursesFromActions($data['ACTION_LIST'], $relationCourseTestList);

        // Get tidy data from action list
        $tidyActionList = self::getTidyActionsData($data['ACTION_LIST'], $relationCourseTestList);

        // Complete tests and courses if its need
        self::completeTestsActionsIfNeed($tidyActionList, $successTestAttemptsList);
        self::completeCoursesActionsIfNeed($tidyActionList);

        // Return for agent execution
        return '\IPR\SynchronizeCourseTestCompleteAgent::run();';
    }
}
