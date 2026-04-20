<?php

namespace IPR\API\Course;

use Bitrix\Main\ArgumentException;
use Bitrix\Main\Config\Option;
use Bitrix\Main\Context;
use Bitrix\Main\Grid\Declension;
use Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\ObjectPropertyException;
use Bitrix\Main\SystemException;
use Bitrix\Main\ORM\Fields\Relations\Reference;
use Bitrix\Main\ORM\Query\Join;
use IPR\IthiveTestTable;
use IPR\LearnTestTable;
use IPR\TestAttemptTable;
use IPR\TestTable;
use IPR\CourseTable;
use IPR\LearnLessonTable;
use IPR\LearnLessonEdgesTable;
use IPR\Controller\LearningLanding;
use IPR\Internals\SiteTable;
/**
 * Class Course
 *
 * @package IPR\API\Course
 */
class Course
{
    /**
     * convert minutes to hours and minutes
     *
     * @param $minutes
     * @param $short
     * @return string
     */
    public static function convertMinutesToHoursAndMinutes($minutes, $short = false): string
    {
        $resultString = '';

        if (!empty($minutes) && $minutes > 0) {
            $countHours = floor($minutes / 60);
            $countMinutes = ($minutes % 60);

            if ($countHours > 0) {
                if ($short) {
                    $resultString .= $countHours . " " . Loc::getMessage("API_COURSE_COURSE_HOUR_SHORT") . " ";
                } else {
                    $resultString .= $countHours . " " . (new Declension(Loc::getMessage("API_COURSE_COURSE_HOUR1"), Loc::getMessage("API_COURSE_COURSE_HOUR2"), Loc::getMessage("API_COURSE_COURSE_HOUR3")))->get($countHours) . " ";
                }
            }

            if ($countMinutes > 0) {
                if ($short) {
                    $resultString .= $countMinutes . " " . Loc::getMessage("API_COURSE_COURSE_MINUTE_SHORT");
                } else {
                    $resultString .= $countMinutes . " " . (new Declension(Loc::getMessage("API_COURSE_COURSE_MINUTE1"), Loc::getMessage("API_COURSE_COURSE_MINUTE2"), Loc::getMessage("API_COURSE_COURSE_MINUTE3")))->get($countMinutes);
                }
            }
        }

        return $resultString;
    }

    /**
     * get data of course
     *
     * @param $courseId
     *
     * @return array
     *
     * format:
        [
            'LESSON_ID' => 78,
            'ACTIVE' => 'Y',
            'NAME' => 'Name',
            ...
        ]
     */
    public static function getCourse($courseId)
    {
        $courseData = [];
        if (Loader::includeModule('learning')) {
            $course = \CLearnLesson::GetByID($courseId);
            if ($course) {
                $courseData = $course->Fetch();
            }
        }
        return $courseData;
    }

    /**
     * Get data of course
     *
     * @param int $courseId
     * @return array
     *
     * format:
        [
            'ID' => 10,
            'LESSON_ID' => 9,
            'NAME' => 'Name',
            'COURSE_ID' => 2,
            'CHAPTERS' => 2,
            'LESSONS' => 3,
            'QUESTIONS' => 10,
            'TESTS' => 4,
            'LANDING_SITE_ID' => 2,
            'SITE24' => true/false,
            'CODE_SITE24' => tselepolaganiye-bazovyy-uroven, # if SITE24 = true
            ...
        ]
     * @throws ArgumentException
     * @throws ObjectPropertyException
     * @throws SystemException
     */
    public static function getCourseCheck(int $courseId)
    {
        $courseData = [];

        if (Loader::includeModule("learning")) {
            $db = CourseTable::getRow([
                "select" => ["ID", "LINKED_LESSON_ID", "NAME_C" => "COURSE.NAME", "LESSON_ID" => "COURSE.ID"],
                "filter" => ["ID" => $courseId],
                "runtime" => [
                    new Reference(
                        "COURSE",
                        LearnLessonTable::class,
                        Join::on("this.LINKED_LESSON_ID", "ref.ID")
                    )
                ],
            ]);
            $realId = 0;

            if ($db) {
                $db["NAME"] = $db["NAME_C"];
                $db["COURSE_ID"] = $db["ID"];
                unset($db["NAME_C"]);
                unset($db["ID"]);

                $courseData = $db;
                $realId = $courseData["LESSON_ID"];
            }

            if ($courseData) {
                $courseData["CHAPTERS"] = 0;
                $courseData["LESSONS"] = 0;
                $courseData["QUESTIONS"] = 0;
                $courseData["TESTS"] = 0;
                $courseData["LANDING_SITE_ID"] = LearningLanding::isLandingCourse($courseId) ?: 0;
                $courseData["SITE24"] = $courseData["LANDING_SITE_ID"] ? true : false;
                $courseData["CODE_SITE24"] = "";
                $courseChilds = self::getChaptersCount($realId);
                $allLessons = [];

                if ($courseChilds) {
                    $allLessons = $courseChilds["IDS"];
                    $courseData["CHAPTERS"] = $courseChilds["CHAPTERS"];
                    $courseData["LESSONS"] = $courseChilds["LESSONS"];
                }

                $courseTests = self::getCourseTestRelationList([$courseId]);

                if (array_key_exists($courseId, $courseTests) && $courseTests[$courseId]) {
                    $courseData["TESTS"] = count($courseTests[$courseId]);
                }

                if ($courseData["LANDING_SITE_ID"]) {
                    $db = SiteTable::getRow([
                        "select" => ["ID", "CODE"],
                        "filter" => ["ID" => $courseData["LANDING_SITE_ID"]]
                    ]);

                    $courseData["CODE_SITE24"] = $db["CODE"] ? trim($db["CODE"], "/\\"): "";
                }

                if ($allLessons) {
                    $questions = self::getQuestions($allLessons);
                    $courseData["QUESTIONS"] = count($questions);
                }
            }
        }

        return $courseData;
    }

    /**
     * We get the number of chapters and lessons
     * 
     * @param int $parentId # Course LESSON_ID
     * @return array
     *
     */
    public static function getChaptersCount(int $parentId)
    {
        $arResult = [
            "CHAPTERS" => 0,
            "LESSONS" => 0,
            "IDS" => []
        ];
        $result = [];
        $arChild = [];

        $children = function () use (&$arResult, &$result, &$arChild) {
            $parents = $arChild;
            $arChild = [];
            $db = LearnLessonEdgesTable::getList([
                "select" => ["SOURCE_NODE", "TARGET_NODE"],
                "filter" => ["SOURCE_NODE" => $parents]
            ])->fetchAll();

            foreach ($parents as $parent) {
                $result[$parent] = false;
                $arResult["IDS"][] = $parent;
            }

            if ($db) {
                foreach ($db as $node) {
                    $result[$node["SOURCE_NODE"]] = true;

                    if (!in_array($node["TARGET_NODE"], $parents)) {
                        $arChild[] = $node["TARGET_NODE"];
                    }
                }
            }
        };

        if ($parentId) {
            $arChild = [$parentId];

            do {
                $children();
            } while ($arChild);
        }

        if ($result) {
            foreach ($result as $id => $les) {
                if ($les) {
                    if ((int) $id !== $parentId) {
                        $arResult["CHAPTERS"]++;
                    }
                } else {
                    $arResult["LESSONS"]++;
                }
            }
        }

        if ($arResult["IDS"]) {
            $arResult["IDS"] = array_unique($arResult["IDS"]);
        }

        return $arResult;
    }


    /**
     * We get all the questions of the lesson
     * 
     * @param array $lessons
     * @return array
     *
     * @throws ArgumentException
     * @throws ObjectPropertyException
     * @throws SystemException
     */

     public static function getQuestions($lessons): array
     {
        $questions = [];

        if (Loader::includeModule("learning")) {
            $res = \CLQuestion::GetList([], ["LESSON_ID" => $lessons], false, [], ["*"]);

            while ($rs = $res->Fetch()) {
                $questions[] = $rs;
            }
        }

        return $questions;
     }
    
    /**
     * get tree course items
     *
     * This need in learning.course.tree component
     * Use in template result_modifier.php
     *
     * @param $courseId
     * @param $courseItems
     * @param string $testTemplateDetail
     * @return mixed
     *
     *  format:
        [
            [
                'NAME' => 'Name',
                'URL' => '/university/learning/course.php?COURSE_ID=60&INDEX=Y',
                'TYPE' => 'CD',
                'SELECTED' => 1,
                'DEPTH_LEVEL' => 1
            ],
            [
                'LESSON_ID' => 83,
                'NAME' => 'Name',
                'EDGE_SORT' => 500,
                'SORT' => 500,
                'ID' => 83,
                'CHAPTER_ID' => '',
                'TYPE' => 'TE',
                'DEPTH_LEVEL' => 2,
                'URL' => '/university/learning/course.php?COURSE_ID=60&LESSON_ID=83&LESSON_PATH=82.83',
                'IS_CHILDS' => 0,
                'DELAYED' => '',
                'SELECTED' => '',
                '#LESSON_PATH' => '82.83'
            ],
            [
                'NAME' => 'Name',
                'URL' => '/university/learning/course.php?COURSE_ID=60&TEST_LIST=Y',
                'TYPE' => 'TL',
                'SELECTED' => '',
                'DEPTH_LEVEL' => 1
            ]
        ]
     *
     * @throws ArgumentException
     * @throws ObjectPropertyException
     * @throws SystemException
     */
    public static function getCourseTree($courseId, $courseItems, string $testTemplateDetail = '')
    {
        $requestData = Context::getCurrent()->getRequest()->toArray();
        # Get ID list of lessons and chapters
        $lessonIdList = [];
        foreach ($courseItems as $item)
        {
            if ($item['TYPE'] === 'CH' || $item['TYPE'] === 'LE') {
                $lessonIdList[] = $item['ID'];
            }
        }

        # Get relation of ( lessons / chapters ) and tests
        $lessonTestRelationList = [];
        $lessonTestIdList = [];
        $requiredTestListId = [];
        $res = IthiveTestTable::getList([
            'select' => [
                '*'
            ],
            'filter' => [
                'LEARNING_ID' => $lessonIdList
            ]
        ]);
        while ($row = $res->fetch())
        {
            $lessonTestIdList[] = $row['TEST_ID'];
            $lessonTestRelationList[$row['LEARNING_ID']][] = $row['TEST_ID'];
            if ($row['REQUIRED_TEST'] === 'Y') {
                $requiredTestListId[] = (int)$row['TEST_ID'];
            }
        }

        # Get tests data
        $testList = [];
        $res = TestTable::getList([
            'select' => [
                '*'
            ],
            'filter' => [
                'ACTIVE' => 'Y',
                'ID' => $lessonTestIdList
            ]
        ]);
        while ($row = $res->fetch())
        {
            $testList[$row['ID']] = $row;
        }

        # Get successfully attempts test passing for user
        $testSuccessfullyAttemptIdList = [];
        $res = TestAttemptTable::getList([
            'select' => [
                'TEST_ID'
            ],
            'filter' => [
                'TEST_ID' => $lessonTestIdList,
                'COMPLETED' => 'Y',
                'STUDENT_ID' => $GLOBALS['USER']->GetID()
            ]
        ]);
        while ($row = $res->fetch())
        {
            $testSuccessfullyAttemptIdList[] = (int)$row['TEST_ID'];
        }

        # Prepare tests data
        $tests = [];
        foreach ($lessonTestRelationList as $lessonId => $testIdList)
        {
            foreach ($testIdList as $testId)
            {
                if ($testList[$testId]) {
                    $tests[$lessonId][$testId] = [
                        'TEST_ID' => $testId,
                        'NAME' => $testList[$testId]['NAME'],
                        'REQUIRED_TEST' => in_array((int)$testId, $requiredTestListId, true) ? 'Y' : 'N',
                        'COMPLETED' => in_array((int)$testId, $testSuccessfullyAttemptIdList, true) ? 'Y' : 'N',
                        'LEARNING_ID' => $lessonId,
                        'SORT' => $testList[$testId]['SORT'],
                        'URL' => str_replace(['#COURSE_ID#', '#TEST_ID#'], [$courseId, $testId], $testTemplateDetail ? : ''),
                    ];
                }
            }
        }

        # Collect test items like item tree
        $lessonsTestList = [];
        $chaptersTestList = [];
        foreach ($courseItems as $i => &$item) {
            if (isset($item['LESSON_ID'], $tests[$item['LESSON_ID']])) {
                foreach ($tests[$item['LESSON_ID']] as $testData) {
                     $test = [
                        'LESSON_ID' => $testData['TEST_ID'],
                        'NAME' => $testData['NAME'],
                        'EDGE_SORT' => 500,
                        'SORT' => $testData['SORT'],
                        'ID' => $testData['TEST_ID'],
                        'CHAPTER_ID' => $item['LESSON_ID'],
                        'TYPE' => 'TE',
                        'DEPTH_LEVEL' => $item['DEPTH_LEVEL'] + 1,
                        'URL' => $testData['URL'],
                        'COMPLETED' => $testData['COMPLETED'],
                        'REQUIRED' => $testData['REQUIRED_TEST'],
                        '#LESSON_PATH' => $item['#LESSON_PATH']. '.' .$testData['TEST_ID'],
                        'SELECTED' => $requestData['TEST_ID'] === $testData['TEST_ID']
                    ];
                    if ($item['TYPE'] !== 'CH') {
                        $item['TYPE'] = 'CH';
                        $item['CHAPTER_OPEN'] = false;
                    }
                    if ($item['IS_CHILDS'] !== '1') {
                        $item['IS_CHILDS'] = '1';
                    }
                    if ($item['~TYPE'] === 'CH') {
                        $chaptersTestList[] = $test;
                    } else {
                        $lessonsTestList[] = $test;
                    }
                }
            }
        }
        unset($item);

        # Resort chapters tests
        $chaptersTestListSorted = [];
        usort($chaptersTestList, function ($a, $b) {
            return strcmp($a['SORT'], $b['SORT']);
        });
        foreach ($chaptersTestList as $test) {
            $chaptersTestListSorted[$test['CHAPTER_ID']][] = $test;
        }
        unset($chaptersTestList);

        # Resort lessons tests
        $lessonsTestListSorted = [];
        usort($lessonsTestList, function ($a, $b) {
            return strcmp($a['SORT'], $b['SORT']);
        });
        foreach ($lessonsTestList as $test) {
            $lessonsTestListSorted[$test['CHAPTER_ID']][] = $test;
        }
        unset($lessonsTestList);

        # Collect chapters and last lesson in them
        $lastLessonChapters = [];
        foreach ($courseItems as $i) {
            if ($i['CHAPTER_ID']) {
                $lastLessonChapters[$i['CHAPTER_ID']] = $i['LESSON_ID'];
            }
        }

        # Add chapter tests to course tree
        $customizedCourseTree = [];
        foreach ($courseItems as $item) {
            $customizedCourseTree[] = $item;
            if (in_array($item['LESSON_ID'], $lastLessonChapters)) {
                foreach ($chaptersTestListSorted[$item['CHAPTER_ID']] as $test) {
                    $customizedCourseTree[] = $test;
                }
            }
        }
        $courseItems = $customizedCourseTree;

        # Add lessons tests to course tree
        $customizedCourseTree = [];
        foreach ($courseItems as $item) {
            $customizedCourseTree[] = $item;
            if ($item['TYPE'] !== $item['~TYPE']) {
                foreach ($lessonsTestListSorted[$item['LESSON_ID']] as $test) {
                    $customizedCourseTree[] = $test;
                }
            }
        }
        $courseItems = $customizedCourseTree;

        # Open test parent chapters
        if ($requestData['TEST_ID']) {
            $courseItems = self::setOpenTestParentChapters($courseItems, $requestData['TEST_ID']);
        }

        # Add test list tree item if its need
        $allTestsCount = TestTable::getList([
            'select' => [
                'ID'
            ],
            'filter' => [
                'COURSE_ID' => $courseId,
                'ACTIVE' => 'Y'
            ]
        ])->getSelectedRowsCount();
        $innerTestsCount = 0;
        $testListTreeItem = [];
        foreach ($courseItems as $index => $itemTree) {
            if ($itemTree['TYPE'] === 'TE') {
                $innerTestsCount++;
            }
            if ($itemTree['TYPE'] === 'TL') {
                $testListTreeItem = $itemTree;
                $testListTreeItem['NAME'] = Loc::getMessage(
                    'API_COURSE_TOTAL_TESTS',
                    [
                        '#COUNT#' => ($allTestsCount - $innerTestsCount)
                    ]
                );
                unset($courseItems[$index]);
            }
        }
        if ($innerTestsCount !== $allTestsCount) {
            $courseItems[] = $testListTreeItem;
        }

        return $courseItems;
    }

    /**
     * Open chapters which have selected test
     *
     * @param $treeCourseItems
     * @param $testId
     * @return mixed
     *
     *  format:
        [
            [
                'NAME' => 'Name',
                'URL' => '/university/learning/course.php?COURSE_ID=60&INDEX=Y',
                'TYPE' => 'CD',
                'SELECTED' => 1,
                'DEPTH_LEVEL' => 1
            ],
            [
                'LESSON_ID' => 83,
                'NAME' => 'Name',
                'EDGE_SORT' => 500,
                'SORT' => 500,
                'ID' => 83,
                'CHAPTER_ID' => '',
                'TYPE' => 'TE',
                'DEPTH_LEVEL' => 2,
                'URL' => '/university/learning/course.php?COURSE_ID=60&LESSON_ID=83&LESSON_PATH=82.83',
                'IS_CHILDS' => 0,
                'DELAYED' => '',
                'SELECTED' => '',
                '#LESSON_PATH' => '82.83'
            ],
            [
                'NAME' => 'Name',
                'URL' => '/university/learning/course.php?COURSE_ID=60&TEST_LIST=Y',
                'TYPE' => 'TL',
                'SELECTED' => '',
                'DEPTH_LEVEL' => 1
            ]
        ]
     *
     */
    private static function setOpenTestParentChapters(&$treeCourseItems, $testId)
    {
        $chapterNeedOpenListId = [];
        foreach ($treeCourseItems as $treeCourseItem) {
            if ($treeCourseItem['ID'] == $testId) {
                if (mb_strpos($treeCourseItem['#LESSON_PATH'], '.') !== false) {
                    $chapterNeedOpenListId = explode('.', $treeCourseItem['#LESSON_PATH']);
                    unset($chapterNeedOpenListId[array_key_last($chapterNeedOpenListId)]);
                }
            }
        }
        foreach ($treeCourseItems as &$treeCourseItem) {
            if (in_array($treeCourseItem['ID'], $chapterNeedOpenListId)) {
                $treeCourseItem['CHAPTER_OPEN'] = true;
            }
        }
        return $treeCourseItems;
    }

    /**
     * Get course test relation
     *
     * @param $courseIdList
     * @return array
     * @throws ArgumentException
     * @throws ObjectPropertyException
     * @throws SystemException
     */
    public static function getCourseTestRelationList($courseIdList): array
    {
        $courseTestRelationList = [];
        $res = LearnTestTable::getList([
            'select' => [
                'ID',
                'NAME',
                'COURSE_ID'
            ],
            'filter' => [
                'COURSE_ID' => $courseIdList
            ]
        ]);
        while ($row = $res->fetch())
        {
            $courseTestRelationList[$row['COURSE_ID']][$row['ID']] = $row;
        }
        return $courseTestRelationList;
    }
}

