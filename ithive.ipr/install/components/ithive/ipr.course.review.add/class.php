<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Forum\MessageTable;
use Bitrix\Forum\TopicTable;
use Bitrix\Main\ArgumentException;
use Bitrix\Main\ArgumentNullException;
use Bitrix\Main\ArgumentOutOfRangeException;
use Bitrix\Main\Config\Option;
use Bitrix\Main\Context;
use Bitrix\Main\Engine\Contract\Controllerable;
use Bitrix\Main\Loader;
use Bitrix\Main\LoaderException;
use Bitrix\Main\ObjectPropertyException;
use Bitrix\Main\Service\GeoIp\Manager;
use Bitrix\Main\SystemException;
use Bitrix\Main\Type\DateTime;
use IPR\Controller\LearningLanding;
use IPR\CourcesRatingTable;
use \Bitrix\Main\Localization\Loc;

class IPRCourseReviewAdd extends CBitrixComponent implements Controllerable
{
    # region Common
    /**
     * Required method from interface
     *
     * @return array
     */
    public function configureActions(): array
    {
        return [
            'addReview' => [],
        ];
    }

    /**
     * Process component parameters
     *
     * @param $arParams
     * @return void
     */
    public function onPrepareComponentParams($arParams)
    {
        $request = Context::getCurrent()->getRequest()->toArray();
        $arParams['IS_LANDING'] = false;

        if (!$arParams['COURSE_ID']) {
            $arParams['COURSE_ID'] = $request['COURSE_ID'];
        }
        else{
            $arParams['IS_LANDING'] = ((LearningLanding::isLandingCourse($arParams['COURSE_ID']))?true:false);
        }
        if ($request['IFRAME'] === 'Y' && $request['IFRAME_TYPE'] === 'SIDE_SLIDER') {
            $arParams['IFRAME'] = 'Y';
        }
        return $arParams;
    }

    /**
     * Execute component
     *
     * @return void
     * @throws ArgumentException
     * @throws ObjectPropertyException
     * @throws SystemException
     * @throws ArgumentNullException
     * @throws ArgumentOutOfRangeException
     * @throws LoaderException
     */
    public function executeComponent()
    {
        Loader::includeModule('forum');
        Loader::includeModule('learning');
        $this->arResult['USER_COURSE_RESULT'] = $this->getPreparedUserCourseResultData();
        $this->arResult['FORUM_ID'] = Option::get('ithive.ipr', 'ipr_forum_for_courses_reviews');
        $this->arResult['TOPIC_ID'] = $this->getTopicId($this->arParams['COURSE_ID']);
        $this->arResult['HASH'] = $this->getMessageHash($this->arParams['COURSE_ID'], $this->arResult['FORUM_ID'], $this->arResult['TOPIC_ID'], $GLOBALS['USER']->GetId());
        $this->arResult['REVIEW_DATA'] = $this->getReview($this->arResult['HASH']);
        $this->includeComponentTemplate();
    }
    # endregion

    # region Additional
    /**
     * Get topic id for course reviews
     *
     * @param $courseId
     * @return int
     * @throws ArgumentException
     * @throws ObjectPropertyException
     * @throws SystemException
     */
    private function getTopicId($courseId): int
    {
        $result = (int)TopicTable::getList(['filter' => ['XML_ID' => 'COURSE_' . $courseId], 'select' => ['ID']])->fetch()['ID'];
        if(!$result && $courseId) {
            Loader::includeModule('learning');
            $courseData = \CLearnLesson::GetList([],['COURSE_ID' => $courseId],['LINKED_LESSON_ID', 'NAME', 'COURSE_ID' ])->Fetch();
            $courseTitle = $courseData['NAME'];

            Loader::includeModule('forum');
            $newTopicData = [
                'FORUM_ID' => Option::get('ithive.ipr', 'ipr_forum_for_courses_reviews'),
                'TITLE' => Loc::getMessage('COURSE_REVIEW').$courseTitle,
                'TITLE_SEO' => Loc::getMessage('COURSE_REVIEW').$courseTitle,
                'XML_ID' => 'COURSE_'.$courseData['COURSE_ID'],
                'STATE' => 'Y',
                'APPROVED' => 'Y',
                'POSTS' => 0,
                'POSTS_SERVICE' => 0,
                'POSTS_UNAPPROVED' => 0,
                'USER_START_NAME' => 'Ithive',
                'LAST_POSTER_NAME' => 'Ithive',
                'USER_START_ID' => 0,
                'LAST_POSTER_ID' => 0,
                'LAST_MESSAGE_ID' => 0,
                'ABS_LAST_POSTER_ID' => 0,
                'ABS_LAST_POSTER_NAME' => 'Ithive',
                'ABS_LAST_MESSAGE_ID' => 0
            ];
            $result = (int)TopicTable::add($newTopicData)->getId();
        }
        return $result;
    }


    /**
     * Get message hash
     *
     * @param $courseId
     * @param $forumId
     * @param $topicId
     * @param $userId
     * @return string
     */
    private function getMessageHash($courseId, $forumId, $topicId, $userId): string
    {
        return md5('course_'.$courseId.'_forum_'.$forumId.'_topic_'.$topicId.'_user_'.$userId);
    }

    /**
     * Add review for course
     *
     * @param $formData
     * @return void
     * @throws ArgumentException
     * @throws ArgumentNullException
     * @throws ArgumentOutOfRangeException
     * @throws ObjectPropertyException
     * @throws SystemException
     */
    private function addReview($formData)
    {
        $existedReviewId = MessageTable::getList([
            'filter' => [
                'XML_ID' => $formData['hash']
            ],
            'select' => [
                'ID'
            ]
        ])->fetch()['ID'];
        if (!$formData['review'] && !$formData['quoteMessage']) {
            $message = null;
        } else {
            $message = $formData['review'].$formData['quoteMessage'];
        }
        $messageData = [
            'FORUM_ID' => $formData['forum'],
            'TOPIC_ID' => $formData['topic'],
            'USE_SMILES' => 'N',
            'NEW_TOPIC' => 'N',
            'APPROVED' => 'Y',
            'SOURCE_ID' => 'WEB',
            'POST_DATE' => new DateTime(),
            'POST_MESSAGE' => $message,
            'POST_MESSAGE_CHECK' => $formData['hash'],
            'AUTHOR_ID' => $GLOBALS['USER']->GetId(),
            'AUTHOR_NAME' => $GLOBALS['USER']->GetFormattedName(),
            'XML_ID' => $formData['hash']
        ];
        if ($realIp = Manager::getRealIp())
        {
            $messageData['AUTHOR_IP'] = $realIp;
            $messageData['AUTHOR_REAL_IP'] = $realIp;
            if (Option::get('forum', 'FORUM_GETHOSTBYADDR', 'N') === "Y")
            {
                $messageData['AUTHOR_REAL_IP'] = @gethostbyaddr($realIp);
            }
        }
        if ($existedReviewId) {
            MessageTable::update($existedReviewId, $messageData);
        } else {
            MessageTable::add($messageData);
        }
    }

    /**
     * Add rating
     *
     * @param $formData
     * @return void
     * @throws ArgumentException
     * @throws ObjectPropertyException
     * @throws SystemException
     */
    private function addRating($formData)
    {
        $existedRatingId = CourcesRatingTable::getList([
            'filter' => [
                'COURSE_ID' => $formData['course'],
                'USER_ID' => $GLOBALS['USER']->GetId()
            ],
            'select' => [
                'ID'
            ]
        ])->fetch()['ID'];
        $ratingData = [
            'USER_ID' => $GLOBALS['USER']->GetId(),
            'COURSE_ID' => $formData['course'],
            'SCORE' => $formData['rating'],
            'VOTING_DATE' => new DateTime()
        ];
        if ($existedRatingId) {
            CourcesRatingTable::update($existedRatingId, $ratingData);
        } else {
            CourcesRatingTable::add($ratingData);
        }
    }

    /**
     * Get info about user course result
     *
     * @return array
     * @throws ArgumentException
     * @throws LoaderException
     * @throws ObjectPropertyException
     * @throws SystemException
     */
    private function getPreparedUserCourseResultData()
    {
        $preparedData = [];
        $courseResultData = LearningLanding::getCourseUserResult($this->arParams['COURSE_ID'], $GLOBALS['USER']->GetId());

        if (isset($courseResultData['COURSE_COMPLETED'])) {
            $preparedData['COURSE_COMPLETED'] = $courseResultData['COURSE_COMPLETED'];
        }
        if (isset($courseResultData['COURSE_DATE_COMPLETED'])) {
            $preparedData['COURSE_DATE_COMPLETED'] = $courseResultData['COURSE_DATE_COMPLETED'];
        }
        if (isset($courseResultData['COURSE_DATE_COMPLETED'])) {
            $preparedData['COURSE_DATE_COMPLETED'] = $courseResultData['COURSE_DATE_COMPLETED'];
        }

        if (isset($courseResultData['RESULT_TEST_LIST'])) {
            foreach ($courseResultData['RESULT_TEST_LIST'] as $testId => $attemptData) {
                $preparedData['RESULT_TEST_LIST'][$testId] = $attemptData;
                if ($attemptData['WAS_ATTEMPT'] === 'Y') {
                    if ($attemptData['LAST_SCORE'] !== 0 && $attemptData['MAX_SCORE'] !== 0) {
                        $preparedData['RESULT_TEST_LIST'][$testId]['CURRENT_PERCENT'] = round($attemptData['LAST_SCORE'] / $attemptData['MAX_SCORE'] * 100);
                    } else {
                        $preparedData['RESULT_TEST_LIST'][$testId]['CURRENT_PERCENT'] = 0;
                    }
                    if ($attemptData['REQUIRED_COMPLETED'] !== 'Y') {
                        $preparedData['RESULT_TEST_LIST'][$testId]['PERCENT_LABEL'] = Loc::getMessage(
                            'NOT_APPROVED_LABEL'
                        );
                    }
                }

            }
        }
        return $preparedData;
    }

    /**
     * Get review data
     *
     * @param $hash
     * @return array
     * @throws ArgumentException
     * @throws ObjectPropertyException
     * @throws SystemException
     */
    private function getReview($hash): array
    {
        $reviewData = [
            'SHOW_INFO' => 'N',
            'SHOW_RESULT' => 'N',
            'REVIEW_EXIST' => 'N'
        ];
        $existedReview = MessageTable::getList([
            'filter' => [
                'XML_ID' => $hash
            ],
            'select' => [
                'POST_MESSAGE',
                'XML_ID'
            ]
        ])->fetch();
        if ($existedReview) {
            $quotePositionStart = mb_strpos($existedReview['POST_MESSAGE'], '[QUOTE]');
            $quotePositionEnd = mb_strpos($existedReview['POST_MESSAGE'], '[/QUOTE]');
            // Check - show info
            if ($quotePositionStart !== false) {
                $reviewData['SHOW_INFO'] = 'Y';
            }
            // Check - show result
            if (($quotePositionEnd - $quotePositionStart) > 40) {
                $reviewData['SHOW_RESULT'] = 'Y';
            }
            // Get - user review
            if ($quotePositionStart > 0) {
                $reviewData['USER_REVIEW'] = mb_substr($existedReview['POST_MESSAGE'], 0, $quotePositionStart);
            } else {
                $reviewData['USER_REVIEW'] = $existedReview['POST_MESSAGE'];
            }
            // Set exist review
            if ($existedReview['XML_ID']) {
                $reviewData['EXIST_REVIEW'] = 'Y';
            }
        }

        return $reviewData;
    }
    # endregion

    # region Actions
    /**
     *
     *
     * @param $formData
     * @throws ArgumentNullException
     * @throws ArgumentOutOfRangeException
     * @throws LoaderException
     */
    public function addReviewAction($formData)
    {
        Loader::includeModule('forum');
        $this->addReview($formData);
        $this->addRating($formData);
    }
    # endregion
}