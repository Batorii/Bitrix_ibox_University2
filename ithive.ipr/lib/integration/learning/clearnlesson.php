<?php

#todo ticket number (3417730). When Bitrix releases the edit, this file must be deleted
/**
 * Inside the class we replace the kernel method CLearnLesson::Delete
 * Inside the Delete method, we removed check rights for the binding/unbinding on:
 * parents to a lesson
 * descendants for a lesson
 * parents for descendants
 * descendants to parents
 */
kernelClass(
    'CLearnLesson',
    '/bitrix/modules/learning/classes/general/clearnlesson.php',
    "interface",
    'KernelCLearnLesson',
);

/**
 *
 */
class CLearnLesson extends KernelCLearnLesson
{
    /**
     * @param $lesson_id
     * @return void
     * @throws LearnException
     * @throws \Bitrix\Main\LoaderException
     */
    final public static function Delete($lesson_id)
    {
        \Bitrix\Main\Loader::includeModule("learning");
        global $USER_FIELD_MANAGER;

        list ($lesson_id, $simulate, $check_permissions, $user_id) =
            self::_funcDelete_ParseOptions($lesson_id);

        // check if the current lesson is connected to Sites24
        $lessonKbData = \IPR\Controller\LearningLanding::isLandingCourse($lesson_id, "LESSON_ID");

        if ($check_permissions) {

            $userCanRemoveLesson = false;

            // if the current lesson is connected to Sites24 checking the rights to the course
            if (!empty($lessonKbData)) {
                //get parents and childs of the lesson (empty array if there is no parents)
                $ListImmediateParents = \CLearnLesson::ListImmediateParents($lesson_id);

                foreach ($ListImmediateParents as $ImmediateParents) {
                    $oAccess = CLearnAccess::GetInstance($user_id);
                    // checking the rights to the course
                    $userCanRemoveLesson = $oAccess->IsLessonAccessible($ImmediateParents['PARENT_LESSON'], CLearnAccess::OP_LESSON_REMOVE);
                }
            } else {
                $oAccess = CLearnAccess::GetInstance($user_id);
                //checking the rights to the lesson
                $userCanRemoveLesson = $oAccess->IsLessonAccessible($lesson_id, CLearnAccess::OP_LESSON_REMOVE);
            }
            if (!$userCanRemoveLesson) {
                throw new LearnException(
                    'EA_ACCESS_DENIED',
                    LearnException::EXC_ERR_ALL_ACCESS_DENIED);
            }

        }

        // Parents and childs of the lesson
        $arNeighboursEdges = self::ListImmediateNeighbours($lesson_id);

        foreach (GetModuleEvents('learning', 'OnBeforeLessonDelete', true) as $arEvent)
            ExecuteModuleEventEx($arEvent, array($lesson_id));

        foreach ($arNeighboursEdges as $arEdge) {
            $child_lesson_id = (int)$arEdge['CHILD_LESSON'];
            $parent_lesson_id = (int)$arEdge['PARENT_LESSON'];
            if ($simulate === false && $userCanRemoveLesson)
                self::RelationRemove($parent_lesson_id, $child_lesson_id);
        }

        $linkedCourseId = self::GetLinkedCourse($lesson_id);
        // If lesson is course, remove course
        if ($linkedCourseId !== false) {
            global $DB;

            if ($simulate === false) {
                if (!$DB->Query("DELETE FROM b_learn_course_site WHERE COURSE_ID = " . (int)$linkedCourseId, true))
                    throw new LearnException ('EA_SQLERROR', LearnException::EXC_ERR_ALL_GIVEUP);

                $rc = self::CourseBecomeLesson($linkedCourseId);

                // if course cannot be converted to lesson - don't remove lesson
                if ($rc === false) {
                    throw new LearnException (
                        'EA_OTHER: lesson is unremovable because linked course is in use.',
                        LearnException::EXC_ERR_LL_UNREMOVABLE_CL);
                }

                // reload cache of LINKED_LESSON_ID -> COURSE_ID
                self::GetCourseToLessonMap_ReloadCache();
            }
        }
        // And remove lesson
        if ($simulate === false) {
            global $DB;

            $r = $DB->Query(
                "SELECT PREVIEW_PICTURE, DETAIL_PICTURE 
				FROM b_learn_lesson 
				WHERE ID = " . (int)$lesson_id,
                true);

            if ($r === false) {
                throw new LearnException(
                    'EA_SQLERROR',
                    LearnException::EXC_ERR_ALL_GIVEUP);
            }

            $arRes = $r->Fetch();
            if (!$arRes) {
                throw new LearnException(
                    'EA_SQLERROR',
                    LearnException::EXC_ERR_ALL_GIVEUP);
            }

            CFile::Delete($arRes['PREVIEW_PICTURE']);
            CFile::Delete($arRes['DETAIL_PICTURE']);

            // Remove questions
            $q = CLQuestion::GetList(
                array(),
                array('LESSON_ID' => $lesson_id)
            );
            while ($arQ = $q->Fetch()) {
                if (!CLQuestion::Delete($arQ['ID'])) {
                    throw new LearnException(
                        'EA_QUESTION_NOT_REMOVED',
                        LearnException::EXC_ERR_ALL_GIVEUP);
                }
            }
            CLearnGraphNode::Remove($lesson_id);
            $USER_FIELD_MANAGER->delete('LEARNING_LESSONS', $lesson_id);
            CLearnCacheOfLessonTreeComponent::MarkAsDirty();
            CEventLog::add(array(
                'AUDIT_TYPE_ID' => 'LEARNING_REMOVE_ITEM',
                'MODULE_ID' => 'learning',
                'ITEM_ID' => 'L #' . $lesson_id,
                'DESCRIPTION' => 'lesson removed'
            ));
            if (CModule::IncludeModule('search')) {
                CSearch::deleteIndex("learning", "U\\_%", "L" . $lesson_id, null);
            }
        }
        if ($simulate === false) {
            foreach (GetModuleEvents('learning', 'OnAfterLessonDelete', true) as $arEvent)
                ExecuteModuleEventEx($arEvent, array($lesson_id));
        }
    }
}
