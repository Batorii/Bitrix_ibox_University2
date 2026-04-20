<?php

namespace IPR\Handlers;


use Bitrix\Main\Loader;
use Bitrix\Main\LoaderException;
use LearnException;
use Bitrix\Landing\Site;
use Bitrix\Landing\Landing;
use Bitrix\Main\Localization\Loc;



/**
 * Class LearningLanding
 *
 * @package IPR
 */
class Learning
{
    const SCOPE_CODE_COURSE = 'COURSE';

    /**
     * OnAfterLessonAdd handler
     * set date of userfield if empty
     *
     * @param $learningEntityData
     * @return void
     */
    public static function OnAfterLessonAdd(&$learningEntityData)
    {
        $request = \Bitrix\Main\Context::getCurrent()->getRequest();

        if($request->isAdminSection()) {
            $ListImmediateParents = \CLearnLesson::ListImmediateParents($learningEntityData["LESSON_ID"]);

            if (!empty($ListImmediateParents)) {
                foreach ($ListImmediateParents as $ImmediateParents) {
                    if ($ImmediateParents["TARGET_NODE"] == $learningEntityData["LESSON_ID"] && \IPR\Controller\LearningLanding::isLandingCourse($ImmediateParents["SOURCE_NODE"], "LESSON_ID")) {
                        \CLearnLesson::Delete($learningEntityData["LESSON_ID"]);
                        throw new LearnException (Loc::GetMessage('LEARNING_ADD_ERROR'));
                        return false;
                    }
                }
            }
        }
    }

    /**
     * OnBeforeLessonUpdate handler
     * set date of userfield if empty
     *
     * @param $learningEntityData
     * @return void
     */
    public static function OnBeforeLessonUpdate(&$learningEntityData)
    {
        $request = \Bitrix\Main\Context::getCurrent()->getRequest();

        if($request->isAdminSection() && $learningEntityData["UF_IPR_ID_ENTITY_KB"]){
            throw new LearnException (Loc::GetMessage('LEARNING_ADD_ERROR'));
            return false;
        }
    }



    /**
     * onBeforeDeleteLearnEntity handler
     * delete learning entity
     *
     * @param $lessonId
     * @return void
     * @throws LearnException
     * @throws LoaderException
     */
    public static function onBeforeDeleteLearnEntity($lessonId)
    {
        $lessonKbData = \IPR\Controller\LearningLanding::isLandingCourse($lessonId, "LESSON_ID");

        if ($lessonKbData) {

            Loader::includeModule("landing");
            \Bitrix\Landing\Site\Type::setScope(self::SCOPE_CODE_COURSE);
            $isSite = Site::getList(['filter' => ["ID" => $lessonKbData]])->fetch();
            if (!empty($isSite)){
                Site::delete($lessonKbData, true);
                $isLanding = Landing::getList(['filter' => ["SITE_ID" => $isSite["ID"]]]);
                while ($row = $isLanding->fetch())
                {
                    Landing::delete($row["ID"], true);
                }
            }else{
                $isLanding = Landing::getList(['filter' => ["ID" => $lessonKbData]])->fetch();
                if (!empty($isLanding)){
                    Landing::delete($lessonKbData, true);
                }
            }
        }
    }
}
