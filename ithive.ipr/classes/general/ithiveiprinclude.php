<?php

use Bitrix\Main\ArgumentException;
use Bitrix\Main\Config\Option;
use Bitrix\Main\Context;
use Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\ObjectPropertyException;
use Bitrix\Main\Page\Asset;
use Bitrix\Main\SystemException;
use IPR\AnswerTable;
use IPR\IthiveTestTable;
use IPR\LearnLessonTable;
use IPR\LearnTestTable;
use IPR\QuestionTable;

Loc::loadMessages(__FILE__);

/**
 * Class IthiveiprInclude
 */
class IthiveiprInclude
{
    /**
     * @var string
     */
    public static $QUESTION_TYPE_IMAGE = 'I';
    /**
     * @var string
     */
    public static $QUESTION_TYPE_MATCH_TEXT = 'C';
    /**
     * @var string
     */
    public static $QUESTION_TYPE_MATCH_IMAGE = 'D';

    /**
     * get list of user IDs by group code
     *
     * @param $code
     * @return array|bool
     *
     * format:
     * [
     * [1]
     * ]
     */
    public static function extractUsersFromExtendedGroup($code)
    {
        if (strpos($code, 'G') === 0) {
            $group = (int)substr($code, 1);
            if ($group <= 0) {
                return [];
            }
            $result = [];

            $iterator = \CUser::GetList(($b = "ID"), ($o = "ASC"), array("GROUPS_ID" => $group, "ACTIVE" => "Y"));
            while ($user = $iterator->fetch()) {
                $result[] = $user['ID'];
            }

            return $result;
        }

        if (preg_match('/^(U|IU|SU)([0-9]+)$/i', $code, $match)) {
            return array($match[2]);
        }

        if ($code == 'UA' && \CModule::IncludeModule('intranet')) {
            $result = [];
            $iterator = \CUser::GetList(
                ($by = "id"), ($order = "asc"),
                array('ACTIVE' => 'Y', '>UF_DEPARTMENT' => 0),
                array('FIELDS' => array('ID'))
            );
            while ($user = $iterator->fetch()) {
                $result[] = $user['ID'];
            }
            return $result;
        }

        if (preg_match('/^(D|DR)([0-9]+)$/', $code, $match) && \CModule::IncludeModule('intranet')) {
            $recursive = $match[1] == 'DR';
            $id = $match[2];
            $iblockId = \COption::GetOptionInt('intranet', 'iblock_structure');
            $departmentIds = array($id);

            if ($recursive) {
                //TODO: replace with \CIntranetUtils::getSubStructure($id)
                $iterator = \CIBlockSection::GetList(
                    array('ID' => 'ASC'),
                    array('=IBLOCK_ID' => $iblockId, 'ID' => $id),
                    false,
                    array('ID', 'LEFT_MARGIN', 'RIGHT_MARGIN', 'DEPTH_LEVEL')
                );
                $section = $iterator->fetch();
                $filter = array(
                    '=IBLOCK_ID' => $iblockId,
                    ">LEFT_MARGIN" => $section["LEFT_MARGIN"],
                    "<RIGHT_MARGIN" => $section["RIGHT_MARGIN"],
                    ">DEPTH_LEVEL" => $section['DEPTH_LEVEL'],
                );
                $iterator = \CIBlockSection::GetList(array("left_margin" => "asc"), $filter, false, array('ID'));
                while ($section = $iterator->fetch()) {
                    $departmentIds[] = $section['ID'];
                }
                unset($iterator, $section, $filter);
            }
            $result = array();
            $iterator = \CUser::GetList(
                ($by = "id"), ($order = "asc"),
                array('ACTIVE' => 'Y', 'UF_DEPARTMENT' => $departmentIds),
                array('FIELDS' => array('ID'))
            );
            while ($user = $iterator->fetch()) {
                $result[] = $user['ID'];
            }
            return $result;
        }
        if ($code == 'Dextranet' && CModule::IncludeModule('extranet')) {
            $result = array();
            $iterator = \CUser::GetList(
                ($by = "id"), ($order = "asc"),
                array(
                    \COption::GetOptionString("extranet", "extranet_public_uf_code", "UF_PUBLIC") => "1",
                    "!UF_DEPARTMENT" => false,
                    "GROUPS_ID" => array(CExtranet::GetExtranetUserGroupID())
                ),
                array('FIELDS' => array('ID'))
            );
            while ($user = $iterator->fetch()) {
                $result[] = $user['ID'];
            }
            return $result;
        }
        if (preg_match('/^SG([0-9]+)_?([AEK])?$/', $code, $match) && \CModule::IncludeModule('socialnetwork')) {
            $groupId = (int)$match[1];
            $role = isset($match[2]) ? $match[2] : 'K';

            $iterator = \CSocNetUserToGroup::GetList(
                array("USER_ID" => "ASC"),
                array(
                    "=GROUP_ID" => $groupId,
                    "<=ROLE" => $role,
                    "USER_ACTIVE" => "Y"
                ),
                false,
                false,
                array("USER_ID")
            );
            $result = array();
            while ($user = $iterator->fetch()) {
                $result[] = $user['USER_ID'];
            }
            return $result;
        }

        return false;
    }

    /**
     * onBeforeProlog handler
     *
     * @return void
     */
    public static function OnBeforeProlog()
    {
        global $APPLICATION;

        $request = Context::getCurrent()->getRequest()->toArray();

        $curUrl = $APPLICATION->GetCurUri();
        if (strpos($curUrl, "/learn_unilesson_admin.php") !== false) {
            $customUrl = str_replace("learn_unilesson_admin.php", "ithive_learn_unilesson_admin.php", $curUrl);
            LocalRedirect($customUrl, true);
        }

        if (isset($request['ACTION']) && $request['ACTION'] === 'COURSE_COPY') {
            $APPLICATION->RestartBuffer();
            if (CModule::IncludeModule("learning")) {
                if (isset($request['IDS']) && count($request['IDS']) > 0) {
                    $ids = $request['IDS'];

                    foreach ($ids as $id) {
                        $res = CTest::GetByID($id);
                        if ($arRes = $res->fetch()) {
                            $arRes['COURSE_ID'] = $request['COURSE_ID'];
                            $test = new CTest;
                            $test->Add($arRes);
                        }
                    }
                }
            }
            die();
        }

        // Redirect from standard page for custom
        $curUrl = $APPLICATION->getCurUri();
        if (strpos($curUrl, 'learn_test_result_admin.php') !== false) {
            $customUrl = str_replace('learn_test_result_admin.php', 'ithive_test_result.php', $curUrl);
            LocalRedirect($customUrl, true);
        }

        // Property "link to event"
        include dirname(__DIR__, 2) . '/props/link_event/class.php';
        AddEventHandler("iblock", "OnIBlockPropertyBuildList", ["LinkEvent", "GetUserTypeDescription"]);
        Asset::getInstance()->addCss("/bitrix/css/ithive.ipr/style.css");
    }

    /**
     * onEpilog handler
     *
     * @return void
     * @throws ArgumentException
     * @throws ObjectPropertyException
     * @throws SystemException
     * @throws LearnException
     */
    public static function OnEpilog()
    {
        global $APPLICATION, $USER;

        $request = Context::getCurrent()->getRequest()->toArray();

        $curPage = $APPLICATION->getCurPage(false);

        Loader::includeModule('learning');

        \CJSCore::RegisterExt('ithive_ipr_include_class', array(
            'js' => ['/bitrix/js/ithive.ipr/classIthiveIprInclude.js'],
            'lang' => '/bitrix/modules/ithive.ipr/lang/' . LANGUAGE_ID . '/classes/general/ithiveiprinclude.php',
        ));
        \CUtil::InitJSCore(array('ithive_ipr_include_class'));

        if (isset($request['COURSE_SORT']) && $request['COURSE_SORT'] === 'Y') {
            $lastSort = 500;

            $res = CCourse::GetList(['SORT' => 'DESC']);

            if ($arRes = $res->fetch()) {
                $lastSort = ((int)(($arRes['SORT'] + 100) / 100)) * 100;
            }
            ?>
            <script>
                BX.ready(function () {
                    setValueToSelecrorSort(<?=$lastSort?>);
                });
            </script>
            <?php
        }

        // Show popup when need pass required test in course
        if ($request['NEED_ATTEMPT'] === 'Y') {
            if ($request['LAST_AVAILABLE_ID'] && $request['LAST_AVAILABLE_TYPE']) {
                if ($request['LAST_AVAILABLE_TYPE'] === 'TE') {
                    $learningEntityName = LearnTestTable::getList([
                        'filter' => [
                            'ID' => $request['LAST_AVAILABLE_ID']
                        ],
                        'select' => [
                            'NAME'
                        ]
                    ])->fetch()['NAME'];
                } else {
                    $learningEntityName = LearnLessonTable::getList([
                        'filter' => [
                            'ID' => $request['LAST_AVAILABLE_ID']
                        ],
                        'select' => [
                            'NAME'
                        ]
                    ])->fetch()['NAME'];
                }

                ?>
                <script>
                    BX.ready(function () {
                        needAttemptPopup(
                            `<?=$learningEntityName ?: ''?>`,
                            <?=$request['IS_MOBILE'] ? 'true' : 'false'?>
                        );
                    });
                </script>
                <?php
            }
        }

        if (strpos($curPage, '/university/learning/') !== false && Loader::includeModule('learning')) {
            if (isset($request['COURSE_REDIRECT'])) {
                $res = CCourse::GetList(['ID' => 'DESC']);
                if ($arRes = $res->fetch()) {
                    LocalRedirect('/university/learning/course.php?COURSE_ID=' . $arRes['COURSE_ID'] . '&INDEX=Y');
                }
            }

            (new CComponentEngine)->guessComponentPath(
                '/university/learning/',
                array('course/#COURSE_ID#/'),
                $request,
                false
            );

            // Do not allow you to go to the lessons if the required test is not passed
            if (isset($request['COURSE_ID']) && (int)$request['COURSE_ID'] > 0) {
                $courseId = (int)$request['COURSE_ID'];
                $isLandingCourse = \IPR\Controller\LearningLanding::isLandingCourse($courseId);
                $learningTypeEntity = '';
                $learningEntityId = 0;
                $isFinalTest = 0;

                // Determinate entity type and id
                if ($request['LESSON_ID']) {
                    $learningTypeEntity = 'LE';
                    $learningEntityId = (int)$request['LESSON_ID'];
                }
                if ($request['CHAPTER_ID']) {
                    $learningTypeEntity = 'CH';
                    $learningEntityId = (int)$request['CHAPTER_ID'];
                }
                if ($request['TEST_ID']) {
                    $learningTypeEntity = 'TE';
                    $learningEntityId = (int)$request['TEST_ID'];
                }
                if ($request['TEST_LIST'] === 'Y') {
                    $isFinalTest = 1;
                }
                if ($learningTypeEntity && $learningEntityId || $isFinalTest) {
                    // Get customized course tree item list
                    $courseTreeList = CLearnCacheOfLessonTreeComponent::GetData($courseId);
                    $courseTreeList = IPR\API\Course\Course::getCourseTree($courseId, $courseTreeList);

                    // Determinate need redirect or not
                    $lastAvailableIndex = -1;
                    $lastAvailableType = '';
                    $notPassingTestIndex = -1;
                    foreach ($courseTreeList as $index => $learningEntity) {
                        if (
                            $learningEntity['TYPE'] === 'TE' &&
                            $learningEntity['REQUIRED'] === 'Y' &&
                            $learningEntity['COMPLETED'] !== 'Y'
                        ) {
                            $notPassingTestIndex = $index;
                            break;
                        }
                    }
                    $lessonPath = explode('.', $courseTreeList[$notPassingTestIndex]['#LESSON_PATH']);
                    unset($lessonPath[count($lessonPath) - 1]);
                    $lessonPath = implode('.', $lessonPath);
                    foreach ($courseTreeList as $i => $course) {
                        if ($course['#LESSON_PATH'] === $lessonPath) {
                            $lastAvailableIndex = $i;
                        }
                    }

                    $currentLearningEntityIndex = 0;
                    foreach ($courseTreeList as $index => $learningEntity) {
                        if ((int)$learningEntity['ID'] === $learningEntityId) {
                            $currentLearningEntityIndex = $index;
                            break;
                        }
                    }

                    $isMobile = 'false';
                    if (strpos($curPage, 'mobile') !== false) {
                        $isMobile = 'true';
                    }

                    if ($learningTypeEntity === 'LE' || $learningTypeEntity === 'CH') {
                        CJSCore::Init('adaptiveContent');
                        Asset::getInstance()->addString('
                        <script>
                            BX.ready(() => {
                                BX.Ithive.IPR.AdaptiveContent.init({
                                    isMobile: ' . $isMobile . '
                                })
                            });
                        </script>
                        ');
                    }
                    // Do redirect if its need
                    if (($notPassingTestIndex != -1 && ($isFinalTest || $notPassingTestIndex < $currentLearningEntityIndex))
                        || ($lastAvailableIndex != -1 && $currentLearningEntityIndex > $lastAvailableIndex)
                        && $request['LAST_AVAILABLE_ID'] && $request['LAST_AVAILABLE_ID'] != $courseTreeList[$lastAvailableIndex]['ID']
                    ) {
                        if ($isMobile === 'true') {
                            $redirectURL = '/mobile/university/learning/course.php?';
                        } else {
                            $redirectURL = '/university/learning/course.php?';
                        }

                        $redirectURL .=
                            'COURSE_ID=' . $courseId .
                            '&TEST_ID=' . $courseTreeList[$notPassingTestIndex]['ID'] .
                            '&LAST_AVAILABLE_ID=' . $courseTreeList[$lastAvailableIndex]['ID'] .
                            '&LAST_AVAILABLE_TYPE=' . $courseTreeList[$lastAvailableIndex]['TYPE'] .
                            '&NEED_ATTEMPT=Y';

                        if ($isMobile === 'true') {
                            $redirectURL .= '&IS_MOBILE=Y';
                        }

                        LocalRedirect($redirectURL);
                    }
                }

                $linkedLessonId = CCourse::CourseGetLinkedLesson($courseId);
                $bCanEdit = ($linkedLessonId !== false) && (CLearnAccessMacroses::CanUserEditLesson(['lesson_id' => $linkedLessonId]) || $USER->IsAdmin());

                if ($bCanEdit) {
                    $course_add = 'BX.SidePanel.Instance.open(\"/university/learning/add/course/0/\")';
                    if ($isLandingCourse) {
                        $lesson_add = 'BX.Controll.Learning.createLesson(\"' . $isLandingCourse . '\", \"' . $linkedLessonId . '\", \"0\", \"' . $curPage . '\")';
                    } else {
                        $lesson_add = 'javascript:' . $APPLICATION->GetPopupLink(
                                [
                                    "URL" => "/bitrix/admin/learn_unilesson_edit.php?lang=" . LANGUAGE_ID . "&PARENT_LESSON_ID=" . $linkedLessonId . "&bxpublic=Y&from_module=learning",
                                    "PARAMS" => ["width" => 700, 'height' => 500, 'resize' => false]
                                ]) . ';BX(\'bx-admin-prefix\').click();';
                    }
                    $menuItems = [
                        [
                            'text' => Loc::getMessage("LEARNING_COURSES_TEST_ADD"),
                            'onclick' => 'javascript:' . $APPLICATION->GetPopupLink(
                                    [
                                        "URL" => "/bitrix/admin/learn_test_edit.php?lang=" . LANGUAGE_ID . "&COURSE_ID=" . $courseId . "&bxpublic=Y&from_module=learning",
                                        "PARAMS" => ["width" => 700, 'height' => 500, 'resize' => false]
                                    ]) . ';BX(\'bx-admin-prefix\').click();'
                        ],
                        [
                            'text' => Loc::getMessage("IPR_LEARNING_DETAIL_GROUP_BTN"),
                            'items' => [
                                [
                                    'text' => Loc::getMessage("LEARNING_COURSES_QUEST_S_ADD"),
                                    'onclick' => 'javascript:' . $APPLICATION->GetPopupLink(
                                            [
                                                "URL" => "/bitrix/admin/learn_question_edit.php?lang=" . LANGUAGE_ID . "&COURSE_ID=" . $courseId . "&LESSON_PATH=" . $linkedLessonId . "&QUESTION_TYPE=S&bxpublic=Y&from_module=learning",
                                                "PARAMS" => ["width" => 700, 'height' => 500, 'resize' => false]
                                            ]) . ';BX(\'bx-admin-prefix\').click();'
                                ],
                                [
                                    'text' => Loc::getMessage("LEARNING_COURSES_QUEST_M_ADD"),
                                    'onclick' => 'javascript:' . $APPLICATION->GetPopupLink(
                                            [
                                                "URL" => "/bitrix/admin/learn_question_edit.php?lang=" . LANGUAGE_ID . "&COURSE_ID=" . $courseId . "&LESSON_PATH=" . $linkedLessonId . "&QUESTION_TYPE=M&bxpublic=Y&from_module=learning",
                                                "PARAMS" => ["width" => 700, 'height' => 500, 'resize' => false]
                                            ]) . ';BX(\'bx-admin-prefix\').click();'
                                ],
                                [
                                    'text' => Loc::getMessage("LEARNING_COURSES_QUEST_R_ADD"),
                                    'onclick' => 'javascript:' . $APPLICATION->GetPopupLink(
                                            [
                                                "URL" => "/bitrix/admin/learn_question_edit.php?lang=" . LANGUAGE_ID . "&COURSE_ID=" . $courseId . "&LESSON_PATH=" . $linkedLessonId . "&QUESTION_TYPE=R&bxpublic=Y&from_module=learning",
                                                "PARAMS" => ["width" => 700, 'height' => 500, 'resize' => false]
                                            ]) . ';BX(\'bx-admin-prefix\').click();'
                                ],
                                [
                                    'text' => Loc::getMessage("LEARNING_COURSES_QUEST_T_ADD"),
                                    'onclick' => 'javascript:' . $APPLICATION->GetPopupLink(
                                            [
                                                "URL" => "/bitrix/admin/learn_question_edit.php?lang=" . LANGUAGE_ID . "&COURSE_ID=" . $courseId . "&LESSON_PATH=" . $linkedLessonId . "&QUESTION_TYPE=T&bxpublic=Y&from_module=learning",
                                                "PARAMS" => ["width" => 700, 'height' => 500, 'resize' => false]
                                            ]) . ';BX(\'bx-admin-prefix\').click();'
                                ], [
                                    'text' => Loc::getMessage("LEARNING_COURSES_QUEST_PIC_ADD"),
                                    'onclick' => 'javascript:' . $APPLICATION->GetPopupLink(
                                            [
                                                "URL" => "/bitrix/admin/learn_question_edit.php?lang=" . LANGUAGE_ID . "&COURSE_ID=" . $courseId . "&LESSON_PATH=" . $linkedLessonId . "&CUSTOM_QUESTION_TYPE=I&QUESTION_TYPE=M&bxpublic=Y&from_module=learning",
                                                "PARAMS" => ["width" => 700, 'height' => 500, 'resize' => false]
                                            ]) . ';'
                                ],
                                [
                                    'text' => Loc::getMessage("LEARNING_COURSES_QUEST_MAP_ADD"),
                                    'onclick' => 'javascript:' . $APPLICATION->GetPopupLink(
                                            [
                                                "URL" => "/bitrix/admin/learn_question_edit.php?lang=" . LANGUAGE_ID . "&COURSE_ID=" . $courseId . "&LESSON_PATH=" . $linkedLessonId . "&CUSTOM_QUESTION_TYPE=C&QUESTION_TYPE=R&bxpublic=Y&from_module=learning",
                                                "PARAMS" => ["width" => 700, 'height' => 500, 'resize' => false]
                                            ]) . ';'
                                ],
                            ]
                        ],
                    ];
                    array_unshift($menuItems,
                        [
                            'text' => Loc::getMessage("LEARNING_COURSES_LESSON_ADD"),
                            'onclick' => $lesson_add,
                        ]
                    );
                    array_unshift($menuItems,
                        [
                            'text' => Loc::getMessage("LEARNING_COURSES_COURSE_ADD"),
                            'onclick' => $course_add,
                        ]
                    );

                    if (isset($request['LESSON_ID']) && (int)$request['LESSON_ID'] > 0) {

                        $lesson_edit = 'javascript:' . $APPLICATION->GetPopupLink(
                                [
                                    "URL" => "/bitrix/admin/learn_unilesson_edit.php?LESSON_ID=" . $request['LESSON_ID'] . "&lang=" . LANGUAGE_ID . "&COURSE_ID=" . $request['COURSE_ID'] . "&bxpublic=Y&from_module=learning",
                                    "PARAMS" => ["width" => 700, 'height' => 500, 'resize' => false]
                                ]) . ';BX(\'bx-admin-prefix\').click();';

                        array_unshift($menuItems,
                            [
                                'text' => Loc::getMessage("LEARNING_COURSES_LESSON_EDIT"),
                                'onclick' => $lesson_edit
                            ]
                        );
                    }

                    $menuItems[] = [
                        'text' => Loc::getMessage("LEARNING_COURSES_COURSE_EDIT"),
                        'onclick' => 'BX.SidePanel.Instance.open(\"/university/learning/edit/course/' . $courseId . '/\");',
                        'className' => 'ithive-delimiter-top menu-popup-no-icon',
                    ];

                    $menuItems[] = [
                        'text' => Loc::getMessage("LEARNING_COURSES_COURSE_EXPORT"),
                        'onclick' => 'BX.SidePanel.Instance.open(\"/university/learning/course/' . $courseId . '/export/\", {width: 700, cacheable: false, allowChangeHistory: false, allowChangeTitle: false});',
                    ];

                    if (isset($request['CHAPTER_ID']) && (int)$request['CHAPTER_ID'] > 0) {
                        $menuItems[] = [
                            'text' => Loc::getMessage("LEARNING_COURSES_CHAPTER_EDIT"),
                            'onclick' => 'javascript:' . $APPLICATION->GetPopupLink(
                                [
                                    "URL" => "/bitrix/admin/learn_unilesson_edit.php?LESSON_ID=" . $request['CHAPTER_ID'] . "&lang=" . LANGUAGE_ID . "&COURSE_ID=" . $request['COURSE_ID'] . "&bxpublic=Y&from_module=learning",
                                    "PARAMS" => ["width" => 700, 'height' => 500, 'resize' => false]
                                ]
                            ) . ';BX(\'bx-admin-prefix\').click();'
                        ];
                    }

                    $menuItems[] = [
                        'text' => Loc::getMessage("LEARNING_COURSES_COURSE_DELETE"),
                        'onclick' => "deleteLesson($courseId);",
                        'className' => 'ithive-delimiter-top menu-popup-no-icon',
                    ];

                    $courseTests = \IPR\Helpers\CourseTest::isCourseTestEmpty($courseId);

                    $GLOBALS['INTRANET_TOOLBAR']->AddButton(
                        [
                            "TEXT" => Loc::getMessage("SET_COURSES"),
                            "TITLE" => Loc::getMessage("SET_COURSES"),
                            "ONCLICK" => "BX.SidePanel.Instance.open('/university/learning/setcourse.php?COURSE_ID=" . $courseId . "', { width: " . ($courseTests ? "676" : "1778") . ", cacheable: false, allowChangeHistory: false, events: {onClose: function(event) {event.getSlider().destroy()}} });",
                            "ICON" => "bx-context-toolbar-edit-icon",
                            "ID" => "bx-context-toolbar-edit-course"
                        ]
                    ); ?>
                    <script>
                        BX.ready(function () {

                            var menuItemsOptions = [];

                            <?foreach ($menuItems as $menuItem):

                            ?>
                            menuItemsOptions.push({
                                tabId: "<?= isset($menuItem['tabId']) ? $menuItem['tabId'] : ''?>",
                                text: "<?= isset($menuItem['text']) ? $menuItem['text'] : ''?>",
                                href: "<?= isset($menuItem['href']) ? $menuItem['href'] : ''?>",
                                className: "<?= isset($menuItem['className']) ? $menuItem['className'] : ''?>",
                                onclick: "<?= isset($menuItem['onclick']) ? $menuItem['onclick'] : ''?>",
                                items: '<?= isset($menuItem['items']) ? \Bitrix\Main\Web\Json::encode($menuItem['items']) : ''?>',
                                params: <?= isset($menuItem['params']) ? $menuItem['params'] : '{}'?>
                            });
                            <?endforeach;?>
                            <?if (strpos($curPage, '/mobile') === false) {?>
                            createMenuItemsOptions(menuItemsOptions);
                            <?}?>

                        });
                        function deleteLesson(courseId)
                        {
                            BX.UI.Dialogs.MessageBox.show(
                                {
                                    message: BX.message('ITHIVE_LEARNING_LANDING_CONFIRM_DELETE_COURSE'),
                                    title: BX.message("ITHIVE_LEARNING_LANDING_CONFIRM_TITLE_MENU_ITEM_1"),
                                    modal: true,
                                    buttons: BX.UI.Dialogs.MessageBoxButtons.OK_CANCEL,
                                    onOk: function(messageBox)
                                    {
                                        messageBox.close();
                                        BX.ajax.runAction(
                                            'ithive:ipr.LearningLanding.deleteCourse',
                                            {
                                                data: {
                                                    'courseId': courseId
                                                }
                                            },
                                        ).then(function (response) {
                                            window.location.replace('/university/learning');
                                        });
                                        BX.Controll.Learning.closeSlider();
                                    },
                                    onCancel: function(messageBox)
                                    {
                                        messageBox.close();
                                    },
                                }
                            );
                        }
                    </script>
                    <?
                } else {
                    $courseTests = \IPR\Helpers\CourseTest::isCourseTestEmpty($courseId);
                    $arUserGroups = $USER->GetUserGroupArray();
                    if (!empty(Option::get("ithive.ipr", "ipr_group_ithive_set_course")) &&
                        in_array(Option::get("ithive.ipr", "ipr_group_ithive_set_course"), $arUserGroups)) {
                        $GLOBALS['INTRANET_TOOLBAR']->AddButton(
                            [
                                "TEXT" => Loc::getMessage("SET_COURSES"),
                                "TITLE" => Loc::getMessage("SET_COURSES"),
                                "ONCLICK" => "BX.SidePanel.Instance.open('/university/learning/setcourse.php?COURSE_ID=" . $courseId . "', { width: " . ($courseTests ? "676" : "1778") . ", cacheable: false, allowChangeHistory: false, events: {onClose: function(event) {event.getSlider().destroy()}} });",
                                "ICON" => "bx-context-toolbar-edit-icon",
                                "ID" => "bx-context-toolbar-edit-course"
                            ]
                        );
                    }
                }
            } else {
                if (CLearnAccessMacroses::CanUserAddLessonWithoutParentLesson()) {
                    $GLOBALS['INTRANET_TOOLBAR']->AddButton(array("TEXT" => Loc::getMessage("ADD_COURSE"), "ICON" => "add", "ONCLICK" => "BX.SidePanel.Instance.open('/university/learning/add/course/0/')"));
                    $GLOBALS['INTRANET_TOOLBAR']->AddButton(array("TEXT" => Loc::getMessage("MANAGE_COURSES"), "HREF" => "/bitrix/admin/learn_unilesson_admin.php?lang=ru&PARENT_LESSON_ID=-1"));
                }
            }
        }

        if (strpos($curPage, '/bitrix/admin/learn_test_admin.php') !== false) {
            $APPLICATION->ShowHead();

            $options = '';

            $res = \CCourse::GetList(
                ['SORT' => 'ASC', 'NAME' => 'ASC'],
                [
                    "ACTIVE" => "Y",
                    "ACTIVE_DATE" => "Y"
                ]
            );
            while ($arRes = $res->fetch()) {
                $options .= '<option value="' . $arRes['ID'] . '">' . $arRes['NAME'] . '</option>';
            }

            $script = '';

            ?>
            <script>
                BX.ready(function () {
                    <? ob_start(); ?>
                    changeTTestAdminAction(`<?=$options?>`);

                    <? $script = ob_get_clean();
                    echo $script;
                    ?>

                    BX.addCustomEvent("onAjaxSuccess", BX.delegate(function (e) {
                        <?= $script ?>
                    }));
                });
            </script>
            <?
        }
    }

    /**
     * change admin menu links of learning
     *
     * @param $itemsList
     * @return void
     */
    public static function changeLearningMenuLinks(&$itemsList)
    {
        foreach ($itemsList as &$item) {
            if (isset($item["more_url"]) && !empty($item["more_url"])) {
                foreach ($item["more_url"] as &$moreItem) {
                    if (strpos($moreItem, "learn_unilesson_admin.php") !== false) {
                        $moreItem = str_replace("learn_unilesson_admin.php", "ithive_learn_unilesson_admin.php", $moreItem);
                    }
                    if (strpos($moreItem, "learn_test_result_admin.php") !== false) {
                        $moreItem = str_replace("learn_test_result_admin.php", "ithive_test_result.php", $moreItem);
                    }
                }
            }
            if (strpos($item["url"], "learn_unilesson_admin.php") !== false) {
                $item["url"] = str_replace("learn_unilesson_admin.php", "ithive_learn_unilesson_admin.php", $item["url"]);
            }
            if (isset($item["items"]) && !empty($item["items"])) {
                self::changeLearningMenuLinks($item["items"]);
            }
        }
    }

    /**
     * onBuildGlobalMenu handler
     *
     * @param $arGlobalMenu
     * @param $arModuleMenu
     * @return void
     */
    public static function OnBuildGlobalMenu(&$arGlobalMenu, &$arModuleMenu)
    {
        if (!\Bitrix\Main\Loader::includeModule("learning")) {
            return;
        }
        global $APPLICATION, $USER;
        $POST_RIGHT = CLearnAccessMacroses::CanViewAdminMenu();

        $arUserGroups = $USER->GetUserGroupArray();

        foreach ($arModuleMenu as &$menu) {
            if ($menu['items_id'] === "menu_learning") {
                self::changeLearningMenuLinks($menu["items"]);
            }
        }

        if ($POST_RIGHT) {
            foreach ($arModuleMenu as &$menu) {
                if ($menu['items_id'] === "menu_learning") {
                    $menu['items'][] = [
                        'text' => Loc::getMessage("TITLE_COURSES_RATING"),
                        'url' => 'courses_rating.php'
                    ];
                    $menu['items'][] = [
                        'text' => Loc::getMessage("TITLE_COURSE_ANALITICS"),
                        'url' => 'ithive_attempts_stat.php'
                    ];

                    $coursesMenuId = array_search("menu_learning_courses_new", array_column($menu['items'], 'items_id'));
                    foreach ($menu['items'][$coursesMenuId]['items'] as $key => $item) {
                        if (is_array($item['items']) && count($item['items']) > 0) {
                            $lesson = preg_replace('/[^0-9]/', '', $item['items_id']);
                            $course = CCourse::GetList([], ['LESSON_ID' => $lesson])->Fetch()['ID'];
                            $menu['items'][$coursesMenuId]['items'][$key]['items'][] = [
                                'text' => Loc::getMessage("TITLE_COURSE_RATING"),
                                'url' => 'course_rating.php?COURSE_ID=' . $course . '&LESSON_PATH=' . $lesson,
                            ];
                        }
                    }
                }
            }
        } elseif (!empty(Option::get("ithive.ipr", "ipr_group_ithive_training_reports")) &&
            in_array(Option::get("ithive.ipr", "ipr_group_ithive_training_reports"), $arUserGroups)) {
            $arModuleMenu[] = [
                "items_id" => "menu_learning",
                "parent_menu" => "global_menu_services",
                "section" => "learning",
                "sort" => 600,
                "text" => Loc::getMessage("LEARNING"),
                "icon" => "learning_menu_icon",
                "page_icon" => "learning_page_icon",
                "items" => [
                    [
                        'text' => Loc::getMessage("TITLE_COURSE_ANALITICS"),
                        'url' => 'ithive_attempts_stat.php',
                    ]
                ]

            ];
        }
        if ($GLOBALS['APPLICATION']->GetGroupRight("main") < "R") {
            return;
        }
    }

    /**
     * replace university link if mobile
     *
     * @param $match
     * @return array|mixed|string|string[]
     */
    private static function mobile_callback($match)
    {
        if (strpos($match[0], "mobile") === false) {
            $match[0] = str_replace("university", "mobile/university", $match[0]);
        }
        return $match[0];
    }

    /**
     * replace links if mobile university
     *
     * @param $content
     *
     * @return void
     */
    public static function replacemobileurl(&$content)
    {
        if (CSite::InDir('/mobile/university/')) {
            $pattern = '/href=["\'][^"\']*(university)[^"\']*["\']/';
            $content = preg_replace_callback($pattern, "self::mobile_callback", $content);
        }
    }

    /**
     * check rights to module of IPR
     *
     * @return bool
     * @throws \Bitrix\Main\ArgumentNullException
     * @throws \Bitrix\Main\ArgumentOutOfRangeException
     */
    public static function checkIprModuleRights()
    {
        global $USER;

        $result = false;

        $userRights = \CUser::GetUserGroup($USER->GetID());
        $groupRights = unserialize(Option::get("ithive.ipr", "ipr_rights", serialize([])));

        if ($USER->IsAdmin() || count(array_intersect($userRights, $groupRights)) > 0) {
            $result = true;
        }

        return $result;
    }

    /**
     * delete event in calendar
     *
     * @param $elementId
     *
     * @return void
     */
    public static function DeleteEvent($elementId)
    {
        CModule::IncludeModule("calendar");

        $res = CIBlockElement::GetList([], ['ID' => $elementId])->GetNextElement();
        if (!empty($res)) {
            $arElement = $res->GetFields();
            $arElement['PROPERTIES'] = $res->GetProperties();

            if ($arElement['IBLOCK_CODE'] == 'ipr_events') {
                foreach ($arElement['PROPERTIES']['LINK_EVENT']['VALUE'] as $val) {
                    if ($val) {
                        CCalendar::DeleteEvent($val);
                    }
                }
            }
        }
    }


    /**
     * onMobileMenuStructureBuilt handler
     *
     * @param $menu
     * @return mixed
     *
     * format:
     * [
     * 'items' =>
     * [
     * 'title' => 'Title',
     * 'color' => '#9494D8',
     * 'imageUrl' => '/images/mobile/folded-newspaper_n.png',
     * 'attrs' =>
     * [
     * 'url' => '/mobile/university/news/',
     * 'unselectable' => true,
     * 'id' => 'company_university',
     * ]
     * ]
     * ]
     */
    public static function onMobileMenuStructureBuilt($menu)
    {
        $ipr_section_menu = [
            'title' => Loc::getMessage("MOBILE_PT_UNIVERCITY_TITLE"),
            'min_api_version' => 25,
            'hidden' => false,
            'sort' => 25,
            'items' => []
        ];

        if (Option::get("ithive.ipr", "show_news") === 'Y') {
            $ipr_section_menu['items'][] = [
                'title' => Loc::getMessage("MOBILE_PT_NEWS_TITLE"),
                'color' => '#9494D8',
                'imageUrl' => '/images/mobile/folded-newspaper_n.png',
                'attrs' =>
                    [
                        'url' => '/mobile/university/news/',
                        'unselectable' => true,
                        'id' => 'company_university',
                    ],
            ];
        }

        $ipr_section_menu['items'][] = [
            'title' => Loc::getMessage("MOBILE_PT_MY"),
            'color' => '#7CC623',
            'unselectable' => true,
            'imageUrl' => '/images/mobile/my_education.png',
            'attrs' =>
                [
                    'url' => '/mobile/university/my/',
                    'id' => 'company_university_my',
                ],
        ];

        $ipr_section_menu['items'][] = [
            'title' => Loc::getMessage("MOBILE_PT_COURSES_TITLE"),
            'color' => '#96C9F2',
            'unselectable' => true,
            'imageUrl' => '/images/mobile/circle_icon_online_education_n.png',
            'attrs' =>
                [
                    'url' => '/mobile/university/learning/',
                    'id' => 'company_university_learning',
                ],
        ];

        $ipr_section_menu['items'][] = [
            'title' => Loc::getMessage("MOBILE_PT_POSITIONS_TITLE"),
            'color' => '#A6DE81',
            'unselectable' => true,
            'imageUrl' => '/images/mobile/circle_icon_position_n.png',
            'attrs' =>
                [
                    'url' => '/mobile/university/positions/',
                    'id' => 'company_university_positions',
                ],
        ];

        $ipr_section_menu['items'][] = [
            'title' => Loc::getMessage("MOBILE_PT_COMPETENTIES_TITLE"),
            'color' => '#FCABBF',
            'unselectable' => true,
            'imageUrl' => '/images/mobile/circle_icon_competencies_n.png',
            'attrs' =>
                [
                    'url' => '/mobile/university/competenties/',
                    'id' => 'company_university_competenties',
                ],
        ];

        $menu[] = $ipr_section_menu;
        return $menu;
    }

    /**
     * onAdminListDisplay handler
     *
     * @param $list
     * @return void
     */
    public static function onAdminListDisplay(&$list): void
    {
        $request = Context::getCurrent()->getRequest()->toArray();

        if ($list->table_id === 't_question_admin') {
            $list->context->items[0]['MENU'][] = [
                'TEXT' => Loc::getMessage("PICTURE_RESPONSE"),
                'LINK' => '/bitrix/admin/learn_question_edit.php?lang=' . LANG . '&LESSON_PATH=' . $request['LESSON_PATH'] . '&QUESTION_TYPE=M&CUSTOM_QUESTION_TYPE=' . self::$QUESTION_TYPE_IMAGE
            ];
            $list->context->items[0]['MENU'][] = [
                'TEXT' => Loc::getMessage("COMPARISON"),
                'LINK' => '/bitrix/admin/learn_question_edit.php?lang=' . LANG . '&LESSON_PATH=' . $request['LESSON_PATH'] . '&QUESTION_TYPE=R&CUSTOM_QUESTION_TYPE=' . self::$QUESTION_TYPE_MATCH_TEXT
            ];

            \CJSCore::RegisterExt('ithive.ipr.learning.icon', array(
                'css' => [
                    '/bitrix/css/ithive.ipr/style_for_class_ithiveiprinclude.css',
                ]
            ));
            \CJSCore::Init(["ithive.ipr.learning.icon"]);

            foreach ($list->aRows as $k => $v) {
                $res = QuestionTable::getList(['filter' => ['=QUESTION_ID' => $v->id]]);
                if ($arRes = $res->fetch()) {
                    $classNameFrom = $classNameTo = $blockTitleFrom = $blockTitleTo = '';
                    switch ($arRes['QUESTION_TYPE']) {
                        case self::$QUESTION_TYPE_MATCH_IMAGE:
                            $classNameFrom = 'learning-question-r';
                            $classNameTo = 'ithive-learning-question-ma';
                            $blockTitleFrom = Loc::getMessage('LEARNING_COURSES_QUEST_R_ADD');
                            $blockTitleTo = Loc::getMessage('COMPARISON_WITH_PICTURE');
                            break;
                        case self::$QUESTION_TYPE_MATCH_TEXT:
                            $classNameFrom = 'learning-question-r';
                            $classNameTo = 'ithive-learning-question-ma';
                            $blockTitleFrom = Loc::getMessage('LEARNING_COURSES_QUEST_R_ADD');
                            $blockTitleTo = Loc::getMessage('LEARNING_COURSES_QUEST_MAP_ADD');
                            break;
                        case self::$QUESTION_TYPE_IMAGE:
                            $classNameFrom = 'learning-question-m';
                            $classNameTo = 'ithive-learning-question-i';
                            $blockTitleFrom = Loc::getMessage('LEARNING_COURSES_QUEST_M_ADD');
                            $blockTitleTo = Loc::getMessage('LEARNING_COURSES_QUEST_PIC_ADD');
                            break;
                    }

                    $v->aFields['QUESTION_TYPE']['view']['value'] = str_replace($classNameFrom, $classNameTo, $v->aFields['QUESTION_TYPE']['view']['value']);
                    $list->aRows[$k]->aFields['QUESTION_TYPE']['view']['value'] = str_replace($blockTitleFrom, $blockTitleTo, $v->aFields['QUESTION_TYPE']['view']['value']);
                } else {
                    $list->aRows[$k]->aFields['QUESTION_TYPE']['view']['value'] = str_replace('learning-question', 'ithive-learning-question', $v->aFields['QUESTION_TYPE']['view']['value']);
                }
            }
        } elseif ($list->table_id === 't_test_admin') {
            $list->arActions['copy'] = Loc::getMessage("COPY_TO");
        }
    }

    /**
     * onAdminTabControlBegin handler
     *
     * @param $form
     * @return void
     * @throws ArgumentException
     * @throws ObjectPropertyException
     * @throws SystemException
     * @throws LearnException
     */
    public static function onAdminTabControlBegin(&$form)
    {
        global $APPLICATION;

        $request = Context::getCurrent()->getRequest()->toArray();

        $curPage = $APPLICATION->GetCurPage();

        \CJSCore::RegisterExt('ithive_ipr_include_class', array(
            'js' => ['/bitrix/js/ithive.ipr/classIthiveIprInclude.js'],
            'css' => ['/bitrix/css/ithive.ipr/style_for_class_ithiveiprinclude.css'],
            'lang' => '/bitrix/modules/ithive.ipr/lang/' . LANGUAGE_ID . '/classes/general/ithiveiprinclude.php',
        ));
        \CUtil::InitJSCore(array('ithive_ipr_include_class'));

        if ($curPage === "/bitrix/admin/learn_test_edit.php") {
            $testData = [];
            $testData['REQUIRED_TEST'] = 'N';

            if (isset($request['ID']) && (int)$request['ID'] > 0) {
                $id = $request['ID'];

                $res = IthiveTestTable::getList(['filter' => ['=TEST_ID' => $id]]);

                if ($arRes = $res->fetch()) {
                    $testData['ID'] = $arRes['ID'];
                    $testData['TEST_ID'] = $arRes['TEST_ID'];
                    $testData['REQUIRED_TEST'] = $arRes['REQUIRED_TEST'];

                    $lessonRes = CLearnLesson::GetList([],
                        ['LESSON_ID' => $arRes['LEARNING_ID']],
                        ['LESSON_ID', 'NAME']);

                    if ($arLessonRes = $lessonRes->fetch()) {
                        $testData['NAME'] = $arLessonRes['NAME'];
                        $testData['LEARNING_ID'] = $arLessonRes['LESSON_ID'];
                    }
                }
            }

            $arFields = $form->tabs[0]['FIELDS'];

            unset($form->tabs[0]['FIELDS']);

            foreach ($arFields as $arField) {
                $form->tabs[0]['FIELDS'][$arField['id']] = $arField;
                if ($arField['id'] === 'ACTIVE') {
                    $form->tabs[0]['FIELDS']['REQUIRED_TEST'] = [
                        'id' => 'REQUIRED_TEST',
                        'content' => Loc::getMessage("MANDATORY_TEST"),
                        'custom_html' => Loc::getMessage("MANDATORY_TEST_HTML1") . ($testData['REQUIRED_TEST'] === 'Y' ? 'checked' : '') . Loc::getMessage("MANDATORY_TEST_HTML2"),
                        'hidden' => ''
                    ];
                }
            }

            $form->arFields['REQUIRED_TEST'] = [
                'id' => 'REQUIRED_TEST',
                'content' => Loc::getMessage("MANDATORY_TEST"),
                'custom_html' => Loc::getMessage("MANDATORY_TEST_HTML1") . ($testData['REQUIRED_TEST'] === 'Y' ? 'checked' : '') . Loc::getMessage("MANDATORY_TEST_HTML2"),
                'hidden' => ''
            ];


            $content = '';

            ob_start();

            ?>
            <tr>
                <td>
                    <script type="text/javascript">
                        <? if (isset($testData['LEARNING_ID']) && $testData['LEARNING_ID']): ?>
                        BX.ready(function () {
                            module_learning_js_admin_function_add_child_or_parent('LEARNING_LIST_OF_PARENTS', 'LEARNING_ID', '<?=$testData['LEARNING_ID']?>', '<?=$testData['NAME']?>');
                        });
                        <? endif; ?>
                        function module_learning_js_admin_function_add_parent(lesson_id, name) {
                            module_learning_js_admin_function_add_child_or_parent('LEARNING_LIST_OF_PARENTS', 'LEARNING_ID', lesson_id, name);
                        }

                        function module_learning_js_admin_function_add_child_or_parent(targetNode, fieldName, lesson_id, name) {
                            var elemId = 'LEARNING_ID_LID_' + lesson_id;

                            var oDIV = BX.create('DIV', {'props': {'id': elemId, 'className': 'rel-parent'}});
                            var oA = BX.create(
                                'SPAN',
                                {
                                    'props': {'className': 'access-delete'},
                                    'style': {position: 'relative', top: '3px', marginRight: '1px'},
                                    'events':
                                        {
                                            'click': function () {
                                                document.getElementById(elemId).parentNode.removeChild(document.getElementById(elemId));
                                            }
                                        }
                                }
                            );
                            var oINPUT = BX.create('INPUT', {
                                'props': {
                                    'type': 'hidden',
                                    'name': fieldName,
                                    'value': lesson_id
                                }
                            });
                            var oSPAN = BX.create('SPAN', {'text': '[' + lesson_id + '] ' + name});
                            var oSPAN_space = BX.create('SPAN', {'text': ' '});

                            var relations = document.querySelectorAll('.rel-parent');

                            for (var i = 0; i < relations.length; i++) {
                                BX.remove(relations[i]);
                            }

                            oDIV.appendChild(oA);
                            oDIV.appendChild(oSPAN_space);
                            oDIV.appendChild(oINPUT);
                            oDIV.appendChild(oSPAN);
                            BX(targetNode).appendChild(oDIV);
                        }
                    </script>
                    <div style="padding:10px;">
                        <div id="LEARNING_LIST_OF_PARENTS" style="padding:10px 0;">
                            <h3><?= Loc::getMessage("TEST_IS_CONTAINED_IN"); ?></h3>
                        </div>
                        <div style="padding:0px;">
                            <a href="javascript:void(0);" class="bx-action-href" onclick="window.open('/bitrix/admin/learn_unilesson_admin.php?lang=ru&amp;search_retpoint=module_learning_js_admin_function_add_parent&amp;search_mode_type=parents_candidates',
							'module_learning_js_admin_window_select_lessons_for_relations',
							'scrollbars=yes,resizable=yes,width=960,height=500,top='+Math.floor((screen.height - 560)/2-14)+',left='+Math.floor((screen.width - 960)/2-5));"><?= Loc::getMessage("ADD_ELEMENT"); ?></a>
                        </div>
                    </div>
                </td>
            </tr>

            <?
            $content = ob_get_clean();

            $form->tabs[] = [
                "DIV" => "test_links",
                "TAB" => Loc::getMessage("CONNECTIONS"),
                "ICON" => "main_user_edit",
                "TITLE" => Loc::getMessage("TEST_RELATIONSHIPS"),
                "CONTENT" => $content
            ];
        } elseif ($curPage === '/bitrix/admin/learn_question_edit.php') {
            if (isset($request['ID']) && (int)$request['ID'] > 0) {
                $arFilter = ['QUESTION_ID' => $request['ID']];

                $res = \CLAnswer::GetList([], $arFilter);

                $answers = [];
                $answersFiles = [];
                $answersTexts = [];

                while ($arRes = $res->fetch()) {
                    $answers[] = $arRes['ID'];
                }

                $answersRes = AnswerTable::getList(['filter' => ['=ANSWER_ID' => $answers]]);

                while ($arRes = $answersRes->fetch()) {
                    if ($request['CUSTOM_QUESTION_TYPE'] === self::$QUESTION_TYPE_IMAGE) {
                        $fileRes = \CFile::GetByID($arRes['FILE_ONE_ID']);
                    } else {
                        $fileRes = \CFile::GetByID($arRes['FILE_TWO_ID']);
                    }
                    if ($arFileRes = $fileRes->fetch()) {
                        $answersFiles[$arRes['ANSWER_ID']] = $arFileRes;
                    }

                    if ($arRes['DESC_INPUT']) {
                        $answersTexts[$arRes['ANSWER_ID']] = $arRes['DESC_INPUT'];
                    }
                }
            }

            $id = (int)$request['ID'];
            $courseId = (int)$request['COURSE_ID'];
            $lessonPath = (int)$request['LESSON_PATH'];
            ?>
            <script>
                BX.ready(function () {
                    addContentToAdminTabControl(<?=$id?>, "<?=LANG?>", "<?=$request['LESSON_PATH'];?>", "<?=self::$QUESTION_TYPE_IMAGE?>", "<?=$request['CUSTOM_QUESTION_TYPE']?>", "<?=self::$QUESTION_TYPE_MATCH_TEXT?>", "<?=self::$QUESTION_TYPE_MATCH_IMAGE?>");
                });
            </script>
            <?

            if (isset($request['CUSTOM_QUESTION_TYPE'])) {
                if (
                    (
                        $request['CUSTOM_QUESTION_TYPE'] === self::$QUESTION_TYPE_IMAGE
                        || $request['CUSTOM_QUESTION_TYPE'] === self::$QUESTION_TYPE_MATCH_TEXT
                        || $request['CUSTOM_QUESTION_TYPE'] === self::$QUESTION_TYPE_MATCH_IMAGE
                    )
                    &&
                    (
                        $request['QUESTION_TYPE'] !== 'T'
                        && $request['QUESTION_TYPE'] !== 'S'
                    )
                ) {
                    ?>
                    <script>
                        BX.ready(function () {

                            createAnswersWithPictures("<?=self::$QUESTION_TYPE_IMAGE?>", "<?=$request['CUSTOM_QUESTION_TYPE']?>", "<?=self::$QUESTION_TYPE_MATCH_TEXT?>", "<?=self::$QUESTION_TYPE_MATCH_IMAGE?>", "<?=$courseId?>", "<?=$lessonPath?>");

                        });

                        function checkAnswers() {
                            var answersTable = BX('answers-table');
                            var answers = answersTable.querySelectorAll('textarea[name^="ANSWER"]');

                            for (var i = 0; i < answers.length; i++) {
                                var td = BX.findParent(answers[i], {'tag': 'td'});
                                var num = answers[i].name.split("_")[1];

                                <? if ($request['CUSTOM_QUESTION_TYPE'] === self::$QUESTION_TYPE_MATCH_IMAGE
                                        || $request['CUSTOM_QUESTION_TYPE'] === self::$QUESTION_TYPE_IMAGE):?>
                                    if(answers[i].value == '') {
                                      answers[i].value = '-';
                                    }
                                <? endif; ?>

                                <? if ($request['CUSTOM_QUESTION_TYPE'] === self::$QUESTION_TYPE_MATCH_TEXT):?>
                                if (td.parentNode.querySelector('.text-cell') === null) {
                                    var textTd = BX.create('td', {attrs: {class: 'text-cell', style: 'width: 100px'}});

                                    BX.insertAfter(textTd, td);

                                    textTd.appendChild(BX.create("TEXTAREA", {attrs: {name: 'textImage_' + num}}));
                                }
                                <? else: ?>
                                if (td.parentNode.querySelector('.file-cell') === null) {
                                    var fileTd = BX.create('td', {attrs: {class: 'file-cell', style: 'width: 100px'}});

                                    BX.insertAfter(fileTd, td);

                                    var pUploadCont = fileTd.appendChild(BX.create("SPAN", {props: {className: "adm-input-file"}})),
                                        pUploadLabel = pUploadCont.appendChild(BX.create("SPAN", {text: '<?=Loc::getMessage("ADD_FILE")?>'})),
                                        pUploadInput = pUploadCont.appendChild(BX.create("INPUT",
                                            {
                                                attrs: {
                                                    onchange: 'newFileName(this)',
                                                    name: 'fileImage_' + num,
                                                    accept: '.png, .jpg, .jpeg'
                                                },
                                                props: {type: 'file', className: 'adm-designed-file'}
                                            })
                                        );
                                }
                                <? endif; ?>

                            }

                            <? if (
                            $request['CUSTOM_QUESTION_TYPE'] === self::$QUESTION_TYPE_IMAGE
                            || $request['CUSTOM_QUESTION_TYPE'] === self::$QUESTION_TYPE_MATCH_IMAGE
                            ): ?>
                            <?if (is_array($answersFiles)):?>
                            <? foreach ($answersFiles as $answerId => $file): ?>
                            var spanText = BX.findChild(document.querySelector('[name=fileImage_<?=$answerId?>]').parentNode, {'tag': 'span'});
                            spanText.innerText = '<?=$file['ORIGINAL_NAME']?>';
                            <? endforeach; ?>
                            <? endif; ?>
                            <? endif; ?>

                            <? if ($request['CUSTOM_QUESTION_TYPE'] === self::$QUESTION_TYPE_MATCH_TEXT): ?>
                            <?if (is_array($answersTexts)):?>
                            <? foreach ($answersTexts as $answerId => $text): ?>
                            document.querySelector('[name=textImage_<?=$answerId?>]').innerText = '<?=$text?>';
                            <? endforeach; ?>
                            <? endif; ?>
                            <? endif; ?>

                        }

                        function newFileName(ob) {
                            var
                                str_filename,
                                filename,
                                str_file = ob.value,
                                num = ob.name;

                            num = num.substr(num.lastIndexOf("_") + 1);
                            str_file = str_file.replace(/\\/g, '/');
                            filename = str_file.substr(str_file.lastIndexOf("/") + 1);

                            var spanText = BX.findChild(ob.parentNode, {'tag': 'span'});

                            spanText.innerText = filename;
                        }
                    </script>
                    <?
                }
            } else {
                $res = QuestionTable::getList(['filter' => ['=QUESTION_ID' => $request['ID']]]);

                if ($arRes = $res->fetch()) {
                    LocalRedirect($APPLICATION->GetCurUri('CUSTOM_QUESTION_TYPE=' . $arRes['QUESTION_TYPE']));
                }
            }
        }
    }

    /**
     * onAfterTestAdd handler
     *
     * @param $arFields
     * @return void
     * @throws Exception
     */
    public static function onAfterTestAdd($arFields)
    {
        $request = Context::getCurrent()->getRequest()->toArray();

        $requiredTest = 'N';
        $learningId = 0;

        if (isset($request['REQUIRED_TEST']) && $request['REQUIRED_TEST'] === 'Y') {
            $requiredTest = 'Y';
        }
        if (isset($request['LEARNING_ID']) && (int)$request['LEARNING_ID'] > 0) {
            $learningId = $request['LEARNING_ID'];
        }

        $fields = [
            'TEST_ID' => $arFields['ID'],
            'REQUIRED_TEST' => $requiredTest,
            'LEARNING_ID' => $learningId
        ];

        IthiveTestTable::add($fields);
    }

    /**
     * onAfterTestUpdate handler
     *
     * @param $arFields
     * @param $ID
     * @return void
     * @throws ObjectPropertyException
     * @throws SystemException
     * @throws ArgumentException
     */
    public static function onAfterTestUpdate($arFields, $ID)
    {
        $request = Context::getCurrent()->getRequest()->toArray();

        if (array_key_exists('mode', $request) && $request['mode'] === 'frame') {
            $mode = 'list';
        } else {
            $mode = 'detail';
        }

        $requiredTest = 'N';
        if (isset($request['REQUIRED_TEST']) && $request['REQUIRED_TEST'] === 'Y') {
            $requiredTest = 'Y';
        }

        $currentTestData = IthiveTestTable::getList(['filter' => ['=TEST_ID' => $ID]])->fetch();
        if ($currentTestData) {
            if ($mode === 'list') {
                $fields = [
                    'TEST_ID' => $ID,
                    'REQUIRED_TEST' => $requiredTest,
                    'LEARNING_ID' => $currentTestData['LEARNING_ID']
                ];
            }

            if ($mode === 'detail') {
                $fields = [
                    'TEST_ID' => $ID,
                    'REQUIRED_TEST' => $requiredTest
                ];
                if (array_key_exists('LEARNING_ID', $request)) {
                    $fields['LEARNING_ID'] = $request['LEARNING_ID'];
                } else {
                    $fields['LEARNING_ID'] = 0;
                }
            }

            IthiveTestTable::update($currentTestData['ID'], $fields);
        }
    }

    /**
     * onAfterTestDelete handler
     *
     * @param $ID
     * @return void
     * @throws ObjectPropertyException
     * @throws SystemException
     * @throws ArgumentException
     */
    public static function onAfterTestDelete($ID)
    {
        $res = IthiveTestTable::getList(['filter' => ['=TEST_ID' => $ID]]);
        if ($arRes = $res->fetch()) {
            IthiveTestTable::delete($arRes['ID']);
        }
    }

    /**
     * onAfterQuestionAdd handler
     *
     * @param $ID
     * @param $arFields
     * @return void
     */
    public static function onAfterQuestionAdd($ID, $arFields)
    {
        $requestObject = Context::getCurrent()->getRequest();
        $requestData = $requestObject->toArray();
        if (isset($requestData['CUSTOM_QUESTION_TYPE'])) {
            $_POST['QUESTION_ID'] = $ID;
        }
        $questionObject = new CLQuestion();
        $questionObject->Update(
            $ID,
            [
                'LESSON_ID' => $requestData['LESSON_ID']
            ]
        );
    }

    /**
     * onAfterQuestionUpdate handler
     *
     * @param $ID
     * @param $arFields
     * @return void
     */
    public static function onAfterQuestionUpdate($ID, $arFields)
    {
        $requestObject = Context::getCurrent()->getRequest();
        $requestData = $requestObject->toArray();
        if (isset($requestData['CUSTOM_QUESTION_TYPE'])) {
            $_POST['QUESTION_ID'] = $ID;
        }
    }

    /**
     * onAfterQuestionDelete handler
     *
     * @param $ID
     * @param $arFields
     * @return void
     */
    public static function onAfterQuestionDelete($ID, $arFields)
    {
    }

    /**
     * onBeforeLocalRedirect handler
     *
     * @return void
     * @throws ObjectPropertyException
     * @throws SystemException
     * @throws ArgumentException
     */
    public static function onBeforeLocalRedirect()
    {
        $request = Context::getCurrent()->getRequest()->toArray();

        if (isset($request['CUSTOM_TEST_RESULT']) && CModule::IncludeModule("learning")) {
            $testResultId = (int)$request['CUSTOM_TEST_RESULT'];

            $testResultRes = CTestResult::GetByID($testResultId);

            if ($testResult = $testResultRes->fetch()) {
                $tr = new \CTestResult;

                if ($request['CUSTOM_ANSWERS'] === implode(',', $request['answer'])) {
                    $arFields = [
                        'CORRECT' => 'Y',
                        'POINT' => $testResult['QUESTION_POINT']
                    ];
                } else {
                    $arFields = [
                        'CORRECT' => 'N',
                        'POINT' => 0
                    ];
                }

                $tr->Update($testResultId, $arFields);
            }
        }

        if (isset($_POST['QUESTION_ID']) && CModule::IncludeModule("learning")) {
            $request['QUESTION_ID'] = $_POST['QUESTION_ID'];

            $arOrder = ["ID" => "ASC"];
            $arFilter = ['QUESTION_ID' => $request['QUESTION_ID']];
            $res = \CLAnswer::GetList($arOrder, $arFilter);

            $answers = [];

            $i = 0;
            $indexes = [];
            foreach (array_keys($request) as $key) {
                if (strpos($key, 'ANSWER_n') !== false && strpos($key, '_ANSWER') !== false) {
                    $indexes[] = explode('_', $key)[1];
                }
            }
            while ($arRes = $res->fetch()) {
                if (is_array($request['ANSWER_HIDDEN_ID']) && in_array($arRes['ID'], $request['ANSWER_HIDDEN_ID'])) {
                    continue;
                }
                $answers[$indexes[$i]] = $arRes['ID'];
                $i++;
            }

            foreach ($request as $key => $value) {
                if (strpos($key, 'textImage') !== false) {
                    list($type, $num) = explode('_', $key);

                    if (isset($request['ANSWER_' . $num . '_ANSWER']) && $request['ANSWER_' . $num . '_ANSWER']) {
                        if (isset($answers[$num])) {
                            $answerFields = [
                                'ANSWER_ID' => $answers[$num],
                                'DESC_INPUT' => $value,
                                'FILE_ONE_ID' => '',
                                'FILE_TWO_ID' => ''
                            ];
                            AnswerTable::add($answerFields);
                        } else {
                            $res = AnswerTable::getList(['filter' => ['=ANSWER_ID' => $num]]);
                            if ($arRes = $res->fetch()) {
                                $answerFields = [
                                    'DESC_INPUT' => $value,
                                    'FILE_ONE_ID' => '',
                                    'FILE_TWO_ID' => ''
                                ];
                                AnswerTable::update($arRes['ID'], $answerFields);
                            } else {
                                $answerFields = [
                                    'ANSWER_ID' => $num,
                                    'DESC_INPUT' => $value,
                                    'FILE_ONE_ID' => '',
                                    'FILE_TWO_ID' => ''
                                ];
                                AnswerTable::add($answerFields);
                            }
                        }
                    }
                }
            }

            foreach ($_FILES as $fileInput => $fileData) {
                if (
                    strpos($fileInput, 'fileImage') !== false
                    && in_array($fileData['type'], ['image/jpeg', 'image/jpg', 'image/png'])
                ) {
                    if ($fileData['tmp_name']) {
                        list($type, $num) = explode('_', $fileInput);

                        if (isset($request['ANSWER_' . $num . '_ANSWER']) && $request['ANSWER_' . $num . '_ANSWER']) {
                            $fileId = \CFile::SaveFile($fileData, "ithive_learn");

                            if (isset($answers[$num])) {
                                $answerFields = [
                                    'ANSWER_ID' => $answers[$num],
                                    'DESC_INPUT' => ''
                                ];
                                if ($request['CUSTOM_QUESTION_TYPE'] === self::$QUESTION_TYPE_IMAGE) {
                                    $answerFields['FILE_ONE_ID'] = $fileId;
                                    $answerFields['FILE_TWO_ID'] = '';
                                } else {
                                    $answerFields['FILE_ONE_ID'] = '';
                                    $answerFields['FILE_TWO_ID'] = $fileId;
                                }
                                AnswerTable::add($answerFields);
                            } else {
                                $res = AnswerTable::getList(['filter' => ['=ANSWER_ID' => $num]]);
                                if ($arRes = $res->fetch()) {
                                    $answerFields = [
                                        'DESC_INPUT' => ''
                                    ];
                                    if ($request['CUSTOM_QUESTION_TYPE'] === self::$QUESTION_TYPE_IMAGE) {
                                        $answerFields['FILE_ONE_ID'] = $fileId;
                                        $answerFields['FILE_TWO_ID'] = '';
                                    } else {
                                        $answerFields['FILE_ONE_ID'] = '';
                                        $answerFields['FILE_TWO_ID'] = $fileId;
                                    }
                                    AnswerTable::update($arRes['ID'], $answerFields);
                                } else {
                                    $answerFields = [
                                        'ANSWER_ID' => $num,
                                        'DESC_INPUT' => ''
                                    ];
                                    if ($request['CUSTOM_QUESTION_TYPE'] === self::$QUESTION_TYPE_IMAGE) {
                                        $answerFields['FILE_ONE_ID'] = $fileId;
                                        $answerFields['FILE_TWO_ID'] = '';
                                    } else {
                                        $answerFields['FILE_ONE_ID'] = '';
                                        $answerFields['FILE_TWO_ID'] = $fileId;
                                    }
                                    AnswerTable::add($answerFields);
                                }
                            }
                        }
                    }
                }
            }

            $questionFields = [
                'QUESTION_ID' => $request['QUESTION_ID'],
                'QUESTION_TYPE' => $request['CUSTOM_QUESTION_TYPE']
            ];

            $res = QuestionTable::getList(['filter' => ['=QUESTION_ID' => $request['QUESTION_ID']]]);

            if ($arRes = $res->fetch()) {
                QuestionTable::update($arRes['ID'], $questionFields);
            } else {
                QuestionTable::add($questionFields);
            }

            $_POST['QUESTION_ID'] = '';
        }
    }

    /**
     * onBeforeMessageNotifyAdd handler
     *
     * @param $arFields
     * @return void
     */
    public static function onBeforeMessageNotifyAdd(&$arFields)
    {
        if ($arFields["NOTIFY_MODULE"] == "calendar" && $arFields["NOTIFY_EVENT"] == "reminder") {
            $ipos1 = stripos($arFields["MESSAGE"], "[url=");
            $ipos2 = stripos($arFields["MESSAGE"], "?EVENT_ID=");
            if ($ipos1 !== false && $ipos2 !== false) {
                $arFields["MESSAGE"] = substr($arFields["MESSAGE"], 0, $ipos1) . "[URL=" . ((!empty($_SERVER['HTTPS'])) ? 'https' : 'http') . '://' . \COption::GetOptionString("main", "server_name", "") . "/calendar/" . substr($arFields["MESSAGE"], $ipos2);
            }
        }
    }

    /**
     * replace links in mobile calendar
     *
     * @param $content
     * @return void
     */
    public static function replaceCalendarLinkMobile(&$content)
    {
        if (\CSite::InDir('/mobile/')) {
            $content = str_ireplace(\COption::GetOptionString("main", "server_name", "") . "/calendar/?", \COption::GetOptionString("main", "server_name", "") . "/mobile/calendar/view_event.php/?", $content);
            $content = str_ireplace(["EVENT_ID=", "EVENT_DATE="], ["event_id=", "date_from="], $content);
        }
    }

    /**
     * Adding extension, which is working with new visual editor
     * @return void
     */
    public static function onBeforeHTMLEditorScriptRuns()
    {
        $requestedPage = Context::getCurrent()->getRequest()->getRequestedPage();
        $allowedURL = [
            '/university/',
            '/bitrix/admin/learn_course_edit.php',
            '/bitrix/admin/learn_unilesson_edit.php',
            '/bitrix/admin/learn_test_edit.php',
            '/bitrix/admin/learn_question_edit.php',
        ];
        $bannedUrls = [
            '/university/learning/add/',
        ];
        foreach ($allowedURL as $url) {
            $isbanned = false;
            foreach ($bannedUrls as $bannedUrl) {
                if (strpos($requestedPage, $bannedUrl) !== false) {
                    $isbanned = true;
                }
            }

            if (strpos($requestedPage, $url) !== false && !$isbanned) {
                CJSCore::RegisterExt('ithive_html_editor', [
                    'js' => '/bitrix/js/ithive.ipr/html_editor.js',
                    'lang' => '/bitrix/modules/ithive.ipr/lang/ru/js/html_editor.php'
                ]);
                CJSCore::Init('ithive_html_editor');
            }
        }
    }

    /**
     * OnAfterIblockELementUpdate handler, changing element access on property update
     * @param array $fields
     * @return void
     */
    public static function syncObserversRights(array &$fields): void
    {
        $iblocks = CIBlock::GetByID($fields['IBLOCK_ID']);
        $iblock = $iblocks->Fetch();
        if ($iblock['CODE'] === 'ipr') {
            $readAccessId = CIBlockElementRights::LetterToTask('R');
            $properties = CIBlockElement::GetProperty(
                $fields['IBLOCK_ID'],
                $fields['ID'],
                ['SORT' => 'ASC'],
                ['CODE' => 'OBSERVERS']
            );
            $iblockId = $fields['IBLOCK_ID'];
            if ($property = $properties->Fetch()) {
                $propertyId = $property['ID'];
                $usersIds = [];
                foreach ($fields['PROPERTY_VALUES'][$propertyId] as $value) {
                    if ($value['VALUE'] !== '') {
                        $usersIds[] = 'U' . $value['VALUE'];
                    }
                }
                $ob = new CIBlockElementRights($iblockId, $fields['ID']);
                $rights = $ob->GetRights();
                $newRights = $fields['RIGHTS'];
                foreach ($newRights as &$newRight){
                    unset($newRight['DO_CLEAN']);
                }
                $oldRights = [];
                foreach ($rights as $key => $right) {
                    $oldRights[$key]['GROUP_CODE'] = $right['GROUP_CODE'];
                    $oldRights[$key]['TASK_ID'] = $right['TASK_ID'];
                }
                if (isset($fields['RIGHTS']) && $newRights !== $oldRights) {
                    $observers = [];
                    $key = 0;
                    foreach ($fields['RIGHTS'] as $right) {
                        if (str_contains($right['GROUP_CODE'], 'U') && $right['TASK_ID'] === $readAccessId) {
                            $observerId = str_replace('U', '', $right['GROUP_CODE']);
                            $observers['n' . $key] = $observerId;
                            $key++;
                        }
                    }
                    $fields['PROPERTY_VALUES'][$propertyId] = $observers;
                } else {
                    foreach ($fields['RIGHTS'] as $key => $right) {
                        if ($right['TASK_ID'] === $readAccessId) {
                            unset($rights[$key]);
                        }
                    }

                    foreach ($usersIds as $key => $id) {
                        $fields['RIGHTS']['n' . $key] = [
                            'GROUP_CODE' => $id,
                            'TASK_ID' => $readAccessId,
                        ];
                    }
                }
            }
        }
    }
}
