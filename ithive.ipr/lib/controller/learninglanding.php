<?php

namespace IPR\Controller;

use Bitrix\Landing\Manager;
use Bitrix\Landing\Domain;
use Bitrix\Main\ArgumentException;
use Bitrix\Main\Loader;
use Bitrix\Main\LoaderException;
use Bitrix\Main\ObjectPropertyException;
use Bitrix\Main\SystemException;
use IPR\TestAttemptTable;
use IPR\TestTable;
use LearnException;
use Bitrix\Main\Engine\Controller;
use Bitrix\Landing\Site;
use Bitrix\Landing\Landing;
use Bitrix\Main\Context;
use Bitrix\Main\Engine\CurrentUser;

/**
 * Class LearningLanding
 *
 * @package IPR
 */
class LearningLanding extends Controller
{
    const SCOPE_CODE_COURSE = 'COURSE';

    /**
     * @return array|\array[][]
     */
    public function configureActions()
    {
        return [
            'checkChildrenLessons' => [
                'prefilters' => []
            ],
            'createLandingLesson' => [
                'prefilters' => []
            ],
            'deleteLandingLesson' => [
                'prefilters' => []
            ],
            'getCurrentCourseDataByUrl' => [
                'prefilters' => []
            ],
            'updateLesson' => [
                'prefilters' => []
            ],
            'updateRelationLesson' => [
                'prefilters' => []
            ],
        ];
    }

    /**
     * check if course is Laning course
     *
     * @param $courseId
     * @return string
     * @throws LearnException
     * @throws LoaderException
     */
    public static function isLandingCourse($courseId, $type = "COURSE_ID")
    {
        Loader::includeModule("learning");

        switch ($type){
            case "LESSON":
            case "LESSON_ID":
                $resCourse = \CLearnLesson::GetList([], [$type => $courseId], ["UF_IPR_ID_ENTITY_KB"])->fetch();
                break;
            default:
                if($resCourse = \CCourse::GetList([], [$type => $courseId])->fetch()){
                    $resCourse = \CLearnLesson::GetList([], [$type => $resCourse["ID"]], ["UF_IPR_ID_ENTITY_KB"])->fetch();
                }
                break;
        }

        if (!empty($resCourse)) {
            if (!empty($resCourse["UF_IPR_ID_ENTITY_KB"]) && $resCourse["UF_IPR_ID_ENTITY_KB"] > 0) {
                return $resCourse["UF_IPR_ID_ENTITY_KB"];
            }
        } else {
            return '';
        }
    }

    /**
     * get course and Learning for url
     *
     * @param $courseId
     * @return array
     * @throws LearnException
     * @throws LoaderException
     */
    public static function getCurrentCourseDataByUrlAction($requestedPage)
    {
        $res = [];
        if(!$requestedPage || !Loader::includeModule("learning") || !Loader::includeModule("landing"))
            return $res;

        \Bitrix\Landing\Site\Type::setScope(
            self::SCOPE_CODE_COURSE
        );

        $requestedPageTrim = trim($requestedPage, '/');
        $requestedPageParts = explode('/', $requestedPageTrim);

        $landingCode = array_pop($requestedPageParts);

        if ($isLanding = Landing::getList(['filter' => ["CODE" => $landingCode]])->fetch()){
            if($resLesson = \CLearnLesson::GetList([], ["UF_IPR_ID_ENTITY_KB" => $isLanding["ID"]])->fetch()){
                $res = [
                    "LESSON_ID" => $resLesson["LESSON_ID"],
                    "SITE_ID" => $isLanding["SITE_ID"],
                    "LANDING_ID" => $isLanding["ID"],
                    "REQUEST_URL" => $requestedPage
                ];
            }
        }
        return $res;
    }

    /**
     * check children lessons
     *
     * @param $courseId
     * @param $courseId
     * @return bool
     * @throws LearnException
     * @throws LoaderException
     */
    public static function checkChildrenLessonsAction(int $lessonId, int $courseId)
    {
        Loader::includeModule("learning");

        $arCourse = \CLearnLesson::GetList([], ['COURSE_ID' => $courseId], [])->fetch();

        if(empty($arCourse))
            return false;

        $arLessonsIds = [];

        $arLessons = \CLearnCacheOfLessonTreeComponent::GetData($courseId);

        $arLessonsIds[$arCourse['LESSON_ID']] = $arCourse['LESSON_ID'];

        foreach ($arLessons as $lesson) {
            $arLessonsIds[$lesson["LESSON_ID"]] = $lesson["LESSON_ID"];
        }

        $ListImmediateParents = \CLearnLesson::ListImmediateChilds($lessonId);

        if(!empty($ListImmediateParents)){
            foreach ($ListImmediateParents as $immediateParents){
                if($arLessonsIds[$immediateParents["TARGET_NODE"]]){
                    return true;
                    break;
                }
            }
        }

        return false;
    }

    /**
     * get landing path
     *
     * @param $arLessons
     * @param $siteID
     * @param $courseId
     *
     * @return string
     */
    public static function getLandingsPath(&$arLessons, $courseId, $siteID)
    {
        Loader::includeModule("landing");

        $arLessonsIds = [];
        $arLessonsLandingUrls = [];

        foreach ($arLessons as $arLesson) {
            $arLessonsIds[] = $arLesson["ID"];
        }

        //region get UF field and generate detail URL
        $lessonOfCourse = \CLearnLesson::GetList([], ["LESSON_ID" => $arLessonsIds, "CHECK_PERMISSIONS" => "N"], ["UF_IPR_ID_ENTITY_KB", "LESSON_ID"]);
        while ($lesson = $lessonOfCourse->fetch()) {
            if($lesson["UF_IPR_ID_ENTITY_KB"]){
                $landingUrl = self::getPublicUrl($lesson["UF_IPR_ID_ENTITY_KB"], false);
                $arLessonsLandingUrls[$lesson["LESSON_ID"]] = $landingUrl;
            }
        }
        //endregion

        foreach ($arLessons as &$arLesson) {
            if($arLessonsLandingUrls[$arLesson["ID"]]){
                $arLesson["URL"] = $arLessonsLandingUrls[$arLesson["ID"]];
                $arLesson["IS_LANDING_LESSON"] = true;
            }
        }

    }

    /**
     * create landing and lesson
     *
     * @param $siteId
     * @param $courseId
     * @param $parentLessonId
     * @param $code
     * @param $title
     * @return array
     * @throws LearnException
     * @throws LoaderException
     */
    public static function createLandingLessonAction($siteId, $courseId, $parentLessonId = true, $code = "", $title = "")
    {
        $urls = [];

        Loader::includeModule("landing");
        Loader::includeModule("learning");

        \Bitrix\Landing\Site\Type::clearScope();

        \Bitrix\Landing\Site\Type::setScope(
            self::SCOPE_CODE_COURSE
        );

        $dbSite = Site::getList([
            'select' => [
                'CODE'
            ],
            'filter' => [
                'ID' => $siteId,
                'CHECK_PERMISSIONS' => 'N'
            ]
        ]);

        if ($site = $dbSite->fetch()) {
            //region create page
            $componentName = 'bitrix:landing.demo';
            $className = \CBitrixComponent::includeComponentClass($componentName);
            /** @var \LandingSiteDemoComponent $demoCmp */
            $demoCmp = new $className;
            $demoCmp->initComponent($componentName);
            $demoCmp->arParams = [
                'TYPE' => 'KNOWLEDGE',
                'SITE_ID' => $siteId,
                'ACTIVE' => "Y",
                'DISABLE_REDIRECT' => 'Y'
            ];

            if ($demoCmp->actionSelect('empty')) {

                \Bitrix\Landing\Landing\View::inc($siteId);

                //region generate sef url
                $dbPage = Landing::getList([
                    'order' => ['ID' => 'DESC'],
                    'select' => [
                        'ID', 'TITLE', 'CODE'
                    ],
                    'filter' => [
                        'SITE_ID' => $siteId
                    ]
                ]);

                if ($page = $dbPage->fetch()) {
                    $pageTitle = (!empty($title)) ? $title : $page["TITLE"];

                    if (self::createLesson(self::htmlspecialcharsback($pageTitle), $page['ID'], $parentLessonId, $courseId)) {

                        $landing = Landing::createInstance($page['ID']);

                        $replaceParamUrl = function($sefCode) use($landing)
                        {
                            static $sefUrls = ["landing_edit"=>"/university/learning/lesson/#site_edit#/view/#landing_edit#/"];
                            if (!isset($sefUrls[$sefCode]))
                            {
                                return '';
                            }
                            $urlReplace = [
                                '#site_show#' => $landing->getSiteId(),
                                '#site_edit#' => $landing->getSiteId(),
                                '#landing_edit#' => $landing->getId()
                            ];
                            return str_replace(
                                array_keys($urlReplace),
                                array_values($urlReplace),
                                $sefUrls[$sefCode]
                            );
                        };

                        Landing::disableCheckUniqueAddress();

                        $pageCode = (!empty($code)) ? $code : $page['CODE'];

                        if (Landing::getList(['filter' => ['CODE' => $pageCode]])->fetch()) {
                            $pageCode .= '_' . Manager::getRandomString(4);
                        }

                        $reUpdate = [
                            'TITLE' => $pageTitle,
                            'CODE' => $pageCode,
                            'XML_ID' => $pageTitle . "|empty"
                        ];

                        $res = Landing::update($page["ID"], $reUpdate);

                        $urls['landingView'] = self::getPublicUrl($page['ID'], false);
                        $urls['landingEdit'] = new \Bitrix\Main\Web\Uri(
                            $replaceParamUrl('landing_edit')
                        );
                        $res = Site::update($siteId, ["LANDING_ID_INDEX"=>'']);
                        Landing::enableCheckUniqueAddress();
                    }
                }
                //endregion
            }
            //endregion
        }

        return $urls;
    }

    /**
     * delete landing and lesson
     *
     * @param $lessonId
     * @return bool
     * @throws LearnException
     * @throws LoaderException
     */
    public static function deleteLandingLessonAction($lessonId)
    {
        Loader::includeModule("learning");
        $res = \CLearnLesson::Delete($lessonId);
        return true;
    }

    /**
     * delete course
     *
     * @param $courseId
     * @return bool
     * @throws LearnException
     * @throws LoaderException
     */
    public function deleteCourseAction($courseId)
    {
        Loader::includeModule('learning');
        global $DB;
        if(\Bitrix\Main\Engine\CurrentUser::get()->isAdmin())
        {
            @set_time_limit(0);
            $DB->StartTransaction();

            $course = new \CCourse();
            if(!$course->Delete($courseId))
                $DB->Rollback();
            else
                $DB->Commit();
        }
        return true;
    }

    /**
     * update landing and lesson
     *
     * @param $lessonId
     * @param $landingId
     * @throws LearnException
     * @throws LoaderException
     */
    public static function updateLessonAction($lessonId, $landingId, array $arData)
    {
        if(!Loader::includeModule("learning") && !Loader::includeModule("landing") && !isset($lessonId))
            return false;

        $arData["NAME"] = self::htmlspecialcharsback($arData["NAME"]);

        \CLearnLesson::update((int)$lessonId, $arData);

        $arData["TITLE"] = self::htmlspecialcharsback($arData["NAME"]);

        Landing::update((int)$landingId, $arData);
    }

    /**
     * Local htmlspecialcharsback funciton.
     * @param string $code Code for decoding.
     * @return string
     */
    public static function htmlspecialcharsback($code)
    {
        $code =  htmlspecialcharsback(htmlspecialcharsbx($code));
        $code = str_replace("&quot;", "\"", $code);
        $code = str_replace("&#092;", "\\", $code);
        $code = str_replace("&#036;", "\$", $code);
        $code = str_replace("&#33;", "!", $code);
        $code = str_replace("&#39;", "'", $code);
        $code = str_replace("&lt;", "<", $code);
        $code = str_replace("&gt;", ">", $code);
        $code = str_replace("&nbsp;", " ", $code);
        $code = str_replace("&#124;", '|', $code);
        $code = str_replace("&amp;", "&", $code);
        $search=array("<",">","\"","'","%",")","(","+","#","&","!");
        $replace=array("","","","","","","","","","","");
        $code = str_replace($search, $replace, $code);

        return $code;
    }

    /**
     * delete landing and lesson
     *
     * @param $current_lesson_id
     * @param $checked_lesson_id
     * @return bool
     * @throws LearnException
     * @throws LoaderException
     * @throws \Exception
     */
    public static function updateRelationLessonAction(int $checked_lesson_id, int $current_lesson_id, int $courseId):bool
    {
        Loader::includeModule("learning");

        if(!$courseId)
            return false;

        $arLessonsIds = [];
        $addRelation = false;

        $arCourse = \CLearnLesson::GetList([], ['COURSE_ID' => $courseId], [])->fetch();
        if(empty($arCourse))
            return false;

        $arLessons = \CLearnCacheOfLessonTreeComponent::GetData($courseId);
        $arLessonsIds[$arCourse['LESSON_ID']] = $arCourse['LESSON_ID'];

        //root link to curse
        if($checked_lesson_id === 0){
            $checked_lesson_id = $arCourse['LESSON_ID'];
        }

        foreach ($arLessons as $lesson) {
            $arLessonsIds[$lesson["LESSON_ID"]] = $lesson["LESSON_ID"];
        }

        $ListImmediateParents = \CLearnLesson::ListImmediateParents($current_lesson_id);

        if($ListImmediateParents){
            foreach ($ListImmediateParents as $listImmediateParent) {
                //check lesson in current course
                if($arLessonsIds[$listImmediateParent["SOURCE_NODE"]] && $checked_lesson_id !== $listImmediateParent["SOURCE_NODE"]){
                    \CLearnLesson::RelationRemove($listImmediateParent['SOURCE_NODE'], $listImmediateParent["TARGET_NODE"]);
                    $addRelation = true;
                }
                if ($arLessonsIds[$listImmediateParent["SOURCE_NODE"]] && $checked_lesson_id === $listImmediateParent["SOURCE_NODE"]){
                    $addRelation = false;
                }
            }
        }else{
            $addRelation = true;
        }

        if($addRelation) {
            \CLearnLesson::RelationAdd($checked_lesson_id, $current_lesson_id, array('SORT' => 500));
        }

        return true;
    }

    /**
     * Get full pubic URL for this landing.
     * @param int|array $id Landing id (id array), optional.
     * @param boolean $absolute Full url.
     * @param bool $createPubPath Create pub path (checking and create).
     * @param array &$fullUrl Returns full url of landings.
     * @return string|array
     */
    public static function getPublicUrl($id = false, $absolute = true, $createPubPath = false, &$fullUrl = [])
    {
        if (!Loader::includeModule("landing")) {
            return false;
        }

        \Bitrix\Landing\Site\Type::setScope(
            self::SCOPE_CODE_COURSE
        );

        $siteKeyCode = Site\Type::getKeyCode();
        $siteId = Manager::getMainSiteId();
        $bitrix24 = Manager::isB24();
        $bitrix24originalVar = $bitrix24;
        $disableCloud = Manager::isCloudDisable();
        $domainDefault = null;
        $data = array();
        $res = Landing::getList(array(
            'select' => array(
                'ID',
                'CODE',
                'RULE',
                'SITE_ID',
                'FOLDER_ID',
                'SITE_ID_INDEX' => 'SITE.LANDING_ID_INDEX',
                'SITE_PROTOCOL' => 'SITE.DOMAIN.PROTOCOL',
                'SITE_DOMAIN' => 'SITE.DOMAIN.DOMAIN',
                'SITE_CODE' => 'SITE.CODE',
                'SITE_TYPE' => 'SITE.TYPE',
                'SITE_SMN_ID' => 'SITE.SMN_SITE_ID'
            ),
            'filter' => array(
                'ID' => $id,
                '=DELETED' => ['Y', 'N'],
                'CHECK_PERMISSIONS' => 'N'
            )
        ));

        while ($row = $res->fetch())
        {
            if ($row['SITE_TYPE'] == 'SMN')
            {
                $bitrix24 = false;
            }
            else
            {
                $bitrix24 = $bitrix24originalVar;
            }
            $domainReplace = false;
            // build site domain by default
            if (!$row['SITE_DOMAIN'])
            {
                if (!$domainDefault)
                {
                    $domainDefault =  Domain::getList(array(
                        'filter' => array(
                            'ID' => Domain::getCurrentId()
                        )
                    ))->fetch();
                }
                $domainReplace = true;
            }

            if ($domainReplace || !$bitrix24 || $disableCloud)
            {
                $pubPath = Manager::getPublicationPath(
                    null,
                    $row['SITE_SMN_ID'] ? $row['SITE_SMN_ID'] : $siteId,
                    $createPubPath
                );
                $pubPath = rtrim($pubPath, '/');

            }


            if (isset($row['SITE_ID']))
            {
                if ($siteKeyCode == 'CODE')
                {
                    $row['SITE_ID'] = $row['SITE_CODE'];
                }
                else
                {
                    $row['SITE_ID'] = '/' . $row['SITE_ID'] . '/';
                }
            }

            if ($row['CODE'])
            {
                $row['CODE'] .= '/';
            }

            $fullUrl[$row['ID']] =
                (($domainReplace || !$bitrix24) ? $pubPath : '') .
                (($domainReplace && $bitrix24) ? $row['SITE_ID'] : '/');
            $data[$row['ID']] = $fullUrl[$row['ID']] . $row['CODE'];
        }

        if (is_array($id))
        {
            return $data;
        }
        elseif (!empty($data))
        {
            return array_pop($data);
        }

        return false;
    }

    /**
     * create lesson
     *
     * @param $name
     * @param $newPageId
     * @param $parentLessonId
     * @return false|int|void|null
     * @throws LearnException
     * @throws LoaderException
     */
    public static function createLesson($name, $newPageId, $parentLessonId, $courseId)
    {
        $arFields = [
            "ACTIVE" => "Y",
            "NAME" => $name,
            "UF_IPR_ID_ENTITY_KB" => $newPageId,
            'UF_IPR_DATE_CREATE' => new \Bitrix\Main\Type\DateTime(),
        ];

        $newLessonId = \CLearnLesson::Add(
            $arFields,
            $isCourse = false,
            (((int)$parentLessonId === 0)?$courseId:$parentLessonId),
            ['SORT' => 500],
            false
        );

        return $newLessonId;
    }

    /**
     * get data about course walktrough for user
     *
     * @param $courseId
     * @param int|string $userId
     * @return array
     *
     * format:
     * [
     * 'COURSE_COMPLETED' => 'Y',
     * 'ACTIVE' => '18.05.2023'
     * ]
     *
     * @throws ArgumentException
     * @throws LoaderException
     * @throws ObjectPropertyException
     * @throws SystemException
     */
    public static function getCourseUserResult($courseId, $userId = 0): array
    {
        Loader::includeModule('learning');

        // Remember: agent don't have $USER object
        if ($userId === 0) {
            $userId = CurrentUser::get()->getId();
        }

        $testList = [];
        $res = TestTable::getList([
            'filter' => [
                'COURSE_ID' => $courseId
            ]
        ]);
        while ($row = $res->fetch()) {
            $testList[$row['ID']] = $row;
        }

        if (count($testList) > 0) {
            $attemptTestList = [];
            $res = TestAttemptTable::getList([
                'order' => [
                    'DATE_END' => 'DESC'
                ],
                'filter' => [
                    'TEST_ID' => array_keys($testList),
                    'STUDENT_ID' => $userId
                ]
            ]);
            while ($row = $res->fetch()) {
                if (!array_key_exists($row['TEST_ID'], $attemptTestList)) {
                    $attemptTestList[$row['TEST_ID']] = $row;
                }
            }

            $courseResultData = [];
            foreach ($attemptTestList as $testId => $attemptData) {
                foreach ($testList as $testData) {
                    if (((int)($testData['ID']) === (int)($testId)) && $attemptData['DATE_END']) {
                        $courseResultData['RESULT_TEST_LIST'][$testId] = [
                            'TEST_TITLE' => $testData['NAME'],
                            'REQUIRED_COMPLETED' => $testData['APPROVED'],
                            'REQUIRED_COMPLETED_PERCENT' => $testData['COMPLETED_SCORE'],
                            'LAST_SCORE' => $attemptData['SCORE'],
                            'MAX_SCORE' => $attemptData['MAX_SCORE'],
                            'WAS_ATTEMPT' => 'Y',
                            'DATE_ATTEMPT' => explode(' ', $attemptData['DATE_END']->toString(null))[0]
                        ];
                    }
                }
            }
            if ($courseResultData['RESULT_TEST_LIST']) {
                foreach ($testList as $testId => $testData) {
                    if (!array_key_exists($testId, $courseResultData['RESULT_TEST_LIST'])) {
                        $courseResultData['RESULT_TEST_LIST'][$testId] = [
                            'TEST_TITLE' => $testData['NAME'],
                            'REQUIRED_COMPLETED' => $testData['APPROVED'],
                            'REQUIRED_COMPLETED_PERCENT' => $testData['COMPLETED_SCORE'],
                            'LAST_SCORE' => 0,
                            'MAX_SCORE' => 0,
                            'WAS_ATTEMPT' => 'N',
                            'DATE_ATTEMPT' => ''
                        ];
                    }
                }
            }

            $courseComplete = true;
            foreach ($courseResultData['RESULT_TEST_LIST'] as $resultTestData) {
                if ($resultTestData['REQUIRED_COMPLETED'] === 'Y') {
                    if ((int)$resultTestData['MAX_SCORE'] === 0 || $resultTestData['REQUIRED_COMPLETED_PERCENT'] > ($resultTestData['LAST_SCORE'] / $resultTestData['MAX_SCORE']) * 100) {
                        $courseComplete = false;
                    }
                } else {
                    $courseComplete = false;
                }
            }
            $courseResultData['COURSE_COMPLETED'] = $courseComplete;

            $time = 0;
            foreach ($courseResultData['RESULT_TEST_LIST'] as $testResultData) {
                if ($testResultData['DATE_ATTEMPT']) {
                    if ($time < strtotime($testResultData['DATE_ATTEMPT'])) {
                        $time = strtotime($testResultData['DATE_ATTEMPT']);
                    }
                }
            }

            if ($courseResultData['COURSE_COMPLETED']) {
                $courseResultData['COURSE_DATE_COMPLETED'] = date('d.m.Y', $time);
            } else {
                $courseResultData['COURSE_DATE_COMPLETED'] = '';
            }
        } else {
            $courseResultData['COURSE_COMPLETED'] = 'Y';
            $courseResultData['COURSE_DATE_COMPLETED'] = date('d.m.Y');
        }

        return $courseResultData;
    }

    /**
     * We get the character code of the landing page
     *
     * @param $landingId
     * @return string
     *
     * @throws ArgumentException
     * @throws LoaderException
     * @throws ObjectPropertyException
     * @throws SystemException
     */
    public static function getCodeLanding($landingId): string
    {
        $code = "";

        if (Loader::includeModule("learning") && Loader::includeModule("landing")) {
            $res = Landing::getList([
                "select" => ["ID", "CODE"],
                "filter" => ["ID" => $landingId]
            ]);

            if ($arLand = $res->fetch()) {
                $code = $arLand["CODE"];
            }
        }

        return $code;
    }
}
