<?php

namespace IPR\Helpers;

use Bitrix\Main\Loader;

/**
 *
 */
class CourseTest
{

    /**
     * @param $courseID
     * @return array
     * @throws \Bitrix\Main\LoaderException
     */
    public static function getCourseTest($courseID)
    {
        Loader::IncludeModule('learning');
        $courseTests = [];
        $courseData = \CCourse::GetByID($courseID)->fetch();

        $rows = \CTest::GetList(
            ["SORT" => "ASC"],
            [
                'COURSE_ID' => $courseID,
                'ACTIVE' => 'Y',
                'CHECK_PERMISSIONS' => 'Y'
            ],
            []
        );

        while ($row = $rows->GetNext()) {
            $courseTests[] = $row;
        }

        return $courseTests;
    }

    /**
     * @param $courseID
     * @return bool
     * @throws \Bitrix\Main\LoaderException
     */
    public static function isCourseTestEmpty($courseID)
    {
        $emptyCourseTest = true;
        $courseTests = self::getCourseTest($courseID);
        if (!empty($courseTests)) {
            $emptyCourseTest = false;
        }
        return $emptyCourseTest;
    }
}
