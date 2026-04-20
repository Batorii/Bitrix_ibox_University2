<?php

require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php");

\Bitrix\Main\Loader::includeModule('ithive.ipr');
CModule::IncludeModule('ithive.ipr');
CModule::IncludeModule('learning');

use Bitrix\Main\Config\Option;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\UserTable;

?>

<?php
$request = \Bitrix\Main\Context::getCurrent()->getRequest();

if (!isset($request['courseId'])) {
    return;
}

$result = [];
$courseId = $request['courseId'];
$onlyCourse = $request['onlyCourse'] === 'true';
$arUsers = [];
$arAllTests = [];
$arNewTestsDate = [];
$newCourseDate = '';
$arNewTests = [];
foreach ($request['formData'] as $arParam) {
    switch ($arParam['name']) {
        case "tests[]":
            $arNewTests[] = $arParam['value'];
            break;
        case "testdate[]":
            $arNewTestsDate[] = $arParam['value'];
            break;
        case "coursedate":
            $newCourseDate = $arParam['value'];
            break;
        case "users":
            $arUsers[] = $arParam['value'];
            break;
        case "alltests[]":
            $arAllTests[] = $arParam['value'];
            break;
    }
}

/** region get tests and information about them */
function getTestsByCourseId($courseId)
{
    $arFilter = [
        'COURSE_ID' => $courseId,
        'ACTIVE' => 'Y',
        'CHECK_PERMISSIONS' => "Y"
    ];
    $tests = [];
    $rsTest = CTest::GetList(["SORT" => "ASC"], $arFilter, []);
    while ($arTest = $rsTest->GetNext()) {
        $tests[$arTest['ID']] = $arTest;
    }
    return $tests;
}

/** endregion */

/** we get users using IDs from the request */
function getUsers($arUsers)
{
    $users = [];
    $usersFilter = ['ACTIVE' => 'Y', 'ID' => $arUsers];
    $resUsers = UserTable::getList([
        'filter' => $usersFilter,
        'select' => [
            'ID',
            'NAME',
            'LAST_NAME',
            'SECOND_NAME',
            'LOGIN',
            'WORK_POSITION',
            'INDEX.SEARCH_USER_CONTENT',
        ],
    ]);
    while ($user = $resUsers->fetch()) {
        $users[$user['ID']] = $user;
    }
    return $users;
}

/** endregion */

function getCompetenciesId($iblockIprCompetenciesId, $selfComp, $iprID)
{
    $dbComp = \CIBlockElement::GetList([],
        [
            "IBLOCK_ID" => $iblockIprCompetenciesId,
            "PROPERTY_COMPETENCY" => $selfComp,
            "PROPERTY_IPR" => $iprID
        ]
    )->GetNextElement();
    $arComp = $dbComp->GetFields();
    $compID = $arComp['ID'];
    return $compID;
}

function getPropertyEnum($iblockActionId, $xmlId)
{
    $typeOfCourse = \CIBlockPropertyEnum::GetList([],
        ["IBLOCK_ID" => $iblockActionId, "XML_ID" => $xmlId]
    )->GetNext();
    return $typeOfCourse;
}

function getCourseAction($iblockActionId, $compID, $typeOfCourse)
{
    $checkCourseAction = \CIBlockElement::GetList([],
        [
            "IBLOCK_ID" => $iblockActionId,
            "PROPERTY_COMPETENCY" => $compID,
            "PROPERTY_TYPE_VALUE" => $typeOfCourse["ID"]
        ])->GetNextElement();
    return $checkCourseAction;
}

function addCourse($compID, $courseId, $typeOfCourse, $userId, $biggestDate, $iblockActionId)
{
    $el = new \CIBlockElement;
    $arProps = [];
    $arProps["COMP"] = $compID;
    $arProps["ACT_ID"] = $courseId;
    $arProps["TYPE"] = $typeOfCourse['ID'];
    $arProps['USER'] = $userId;
    $arProps['DATE_TO'] = $biggestDate;

    $arFields = [
        "MODIFIED_BY" => $GLOBALS["USER"]->GetID(),
        "IBLOCK_ID" => $iblockActionId,
        "NAME" => "course - ({$courseId})",
        "ACTIVE" => "Y",
        "PREVIEW_TEXT" => "",
        "PREVIEW_TEXT_TYPE" => "html",
        "PROPERTY_VALUES" => $arProps,
    ];
    $iprActId = $el->Add($arFields);
    return $iprActId;
}

/** get data about course and selected tests */
function getCourseData($courseId, $arNewTests)
{
    $courseData = CCourse::GetByID($courseId)->fetch();
    $testDataList = [];
    $resTestsData = CTest::GetList([], ["ID" => $arNewTests]);
    while ($testData = $resTestsData->fetch()) {
        $testDataList[$testData["ID"]] = $testData;
    }
    return $testDataList;
}


/** go through the array of users and see if it has such tests */
$courseInIPR = false;
$courseTo = '';
$testsInIPR = false;

$responseData = [];
$users = getUsers($arUsers);

foreach ($users as $userId => $user) {
    $courseData = CCourse::GetByID($courseId)->fetch();
    $arTestsInIPR = [];
    $selfComp = \IPR\Competency::GetByCode("selfeducation")['ID'];
    global $USER;
    $curUserId = $USER->GetID();

    if ($onlyCourse) { // if course doesn't have any tests
        $iblockActionId = Option::get("ithive.ipr", "ipr_iblock_actions_in_ipr");
        $iblockIprCompetenciesId = Option::get("ithive.ipr", "ipr_iblock_competenties_in_ipr");
        $iblockCompetenciesId = Option::get("ithive.ipr", "ipr_iblock_competenties");

        $iprID = \Ipr\API\Ipr\Ipr::getLastCreatedProgramId($userId);
        $arIprList = \IPR\Element::GetUserList($userId);

        if (!empty($arIprList)) {
            $arIPR = \IPR\Element::GetByID($arIprList['ID']);
            foreach ($arIPR['COMPETENTIES'] as $arCompetency) {
                if (is_array($arCompetency['ACTIONS']['course'])) {
                    foreach ($arCompetency['ACTIONS']['course'] as $arAction) {
                        if ($arAction['PROPERTIES']['ACT_ID']['VALUE'] == $courseId) {
                            $courseInIPR = true;
                            $courseTo = $arAction['PROPERTIES']['DATE_TO']['VALUE'];
                        }
                    }
                }
            }

            if ($courseInIPR) {
                $responseData['users'][$userId]['already_exist_course'] = $courseInIPR;
                $responseData['users'][$userId]['add_success'] = false;
            } else {
                $responseData['users'][$userId]['already_exist_course'] = $courseInIPR;
                $responseData['users'][$userId]['add_success'] = true;

                /** region add a test to the employees IPR card */
                /** if there is already an open development program */
                if ($iprID > 0) {
                    $arIprComps = \IPR\Element::GetCompRealIDList($iprID);
                    if (!in_array($selfComp, $arIprComps)) {
                        $arProps = [];
                        $arProps["IPR"] = $iprID;
                        $arProps["COMPETENCY"] = $selfComp;
                        $compID = \IPR\Element::CreateCompetency($iprID, $selfComp, $arProps);
                    } else {
                        $compID = getCompetenciesId($iblockIprCompetenciesId, $selfComp, $iprID);
                    }

                    if ($compID > 0) {
                        $el = new \CIBlockElement;
                        $biggestDate = $newCourseDate;

                        //Add course
                        $typeOfCourse = \CIBlockPropertyEnum::GetList([], ["IBLOCK_ID" => $iblockActionId, "XML_ID" => "course"])->GetNext();
                        $checkCourseAction = \CIBlockElement::GetList([], ["IBLOCK_ID" => $iblockActionId, "PROPERTY_COMPETENCY" => $compID, "PROPERTY_TYPE_VALUE" => $typeOfCourse["ID"]])->GetNextElement();
                        if (empty($checkCourseAction)){
                            $arProps = [];
                            $arProps["COMP"] = $compID;
                            $arProps["ACT_ID"] = $courseId;
                            $arProps["TYPE"] = $typeOfCourse['ID'];
                            $arProps['USER'] = $userId;
                            $arProps['DATE_TO'] = $biggestDate;

                            $arFields = [
                                "MODIFIED_BY" => $GLOBALS["USER"]->GetID(),
                                "IBLOCK_ID" => $iblockActionId,
                                "NAME" => "course - ({$courseId})",
                                "ACTIVE" => "Y",
                                "PREVIEW_TEXT" => "",
                                "PREVIEW_TEXT_TYPE" => "html",
                                "PROPERTY_VALUES" => $arProps,
                            ];
                            $iprActId = $el->Add($arFields);
                            if ($iprActId > 0) {
                                \IPR\API\Course\Provider\Notification::sendNotificationAfterAddedCourseToProgram($users[$userId], $courseData, [], [], $iprID, $curUserId);
                            }
                        }
                    }
                }
            }
            /** if there is no development card, then there are no tests as a result
             * you can assign tests and create a development card */
        } else {
            /** if there is already an open development program */
            if ($iprID > 0) {
                $arIprComps = \IPR\Element::GetCompRealIDList($iprID);
                if (!in_array($selfComp, $arIprComps)) {
                    $arProps = [];
                    $arProps["IPR"] = $iprID;
                    $arProps["COMPETENCY"] = $selfComp;
                    $compID = \IPR\Element::CreateCompetency($iprID, $selfComp, $arProps);
                } else {
                    $compID = getCompetenciesId($iblockIprCompetenciesId, $selfComp, $iprID);
                }
                if ($compID > 0) {
                    $el = new \CIBlockElement;
                    $biggestDate = $newCourseDate;
                    //Add course
                    if (!empty($arNewTests)) {
                        $typeOfCourse = getPropertyEnum($iblockActionId, 'course');
                        $checkCourseAction = getCourseAction($iblockActionId, $compID, $typeOfCourse);
                        $iprActId = addCourse(
                            $compID,
                            $courseId,
                            $typeOfCourse,
                            $userId,
                            $biggestDate,
                            $iblockActionId
                        );
                        if ($iprActId > 0) {
                            \IPR\API\Course\Provider\Notification::sendNotificationAfterAddedCourseToProgram(
                                $users[$userId],
                                $courseData,
                                [],
                                [],
                                $iprID,
                                $curUserId
                            );
                        }
                    }
                }
            } else {
                $positionId = '';
                $arFilter = ['CODE' => 'COMPANY_COMPETENCY'];
                $arPositions = \IPR\Position::GetList($arFilter);
                if (!empty($arPositions) && count($arPositions)) {
                    $positionId = array_values($arPositions)[0]["ID"];
                }
                $arLang = [];
                $arLang["COMPANY_COMPETENCY"] = Loc::getMessage("CORP_COMP_EVOLUTION");
                $additional = ['COMPETENCE_DEADLINE' => [$selfComp => end($arNewTestsDate)]];
                $iprID = \IPR\Element::CreateCompanyCompetence(
                    $positionId,
                    3820,
                    [$selfComp],
                    $userId,
                    $arLang,
                    12,
                    '',
                    '',
                    $additional
                );
                $compID = getCompetenciesId($iblockIprCompetenciesId, $selfComp, $iprID);

                if ($compID > 0) {
                    $el = new \CIBlockElement;
                    $biggestDate = $newCourseDate;

                    //Add course
                    $typeOfCourse = getPropertyEnum($iblockActionId, 'course');
                    $checkCourseAction = getCourseAction($iblockActionId, $compID, $typeOfCourse);

                    if (empty($checkCourseAction)) {
                        $iprActId = addCourse(
                            $compID,
                            $courseId,
                            $typeOfCourse,
                            $userId,
                            $biggestDate,
                            $iblockActionId
                        );
                        if ($iprActId > 0) {
                            \IPR\API\Course\Provider\Notification::sendNotificationAfterAddedCourseToProgram(
                                $users[$userId],
                                $courseData,
                                [],
                                [],
                                $iprID,
                                $curUserId,
                                true
                            );
                        }

                        $responseData['users'][$userId]['already_exist_course'] = false;
                        $responseData['users'][$userId]['add_success'] = true;
                    }
                }
            }
        }
    } else { // add tests to user
        /** get data about course and selected tests */
        $testDataList = getCourseData($courseId, $arNewTests);

        $iblockActionId = Option::get("ithive.ipr", "ipr_iblock_actions_in_ipr");
        $iblockIprCompetenciesId = Option::get("ithive.ipr", "ipr_iblock_competenties_in_ipr");
        $iblockCompetenciesId = Option::get("ithive.ipr", "ipr_iblock_competenties");

        $iprID = \Ipr\API\Ipr\Ipr::getLastCreatedProgramId($userId);
        $arIprList = \IPR\Element::GetUserList($userId);
        $tests = getTestsByCourseId($courseId);
        $testIds = array_keys($tests);

        if (!empty($arIprList)) {
            $arIPR = \IPR\Element::GetByID($arIprList['ID']);
            foreach ($arIPR['COMPETENTIES'] as $arCompetency) {
                if (is_array($arCompetency['ACTIONS']['course'])) {
                    foreach ($arCompetency['ACTIONS']['course'] as $arAction) {
                        if ($arAction['PROPERTIES']['ACT_ID']['VALUE'] == $courseId) {
                            $courseInIPR = true;
                            $courseTo = $arAction['PROPERTIES']['DATE_TO']['VALUE'];
                        }
                    }
                    if (is_array($arCompetency['ACTIONS']['test'])) {
                        foreach ($arCompetency['ACTIONS']['test'] as $arAction) {
                            if (in_array($arAction['PROPERTIES']['ACT_ID']['VALUE'], $testIds)) {
                                $arTestsInIPR[$arAction['PROPERTIES']['ACT_ID']['VALUE']] = $arAction['PROPERTIES']['DATE_TO']['VALUE'];
                            }
                        }
                    }
                }
            }

            // collect the IDs of the tests we have chosen
            foreach ($arNewTests as $newTest) {
                if (in_array((int)$newTest, array_keys($arTestsInIPR))) {
                    //such a test is already in this employees IPR card
                    $alreadyExistTest = 'Y';
                    $testsInIPR = true;
                } else {
                    //such a test is not in this employees IPR card
                    $alreadyExistTest = 'N';
                    $testsInIPR = false;
                }
            }

            if ($alreadyExistTest === 'Y') {
                $responseData['users'][$userId]['already_exist_test'] = $testsInIPR;
                $responseData['users'][$userId]['add_success'] = false;
            } else {
                $responseData['users'][$userId]['already_exist_test'] = $testsInIPR;
                $responseData['users'][$userId]['add_success'] = true;

                /** region add a test to the employees IPR card */
                /** if there is already an open development program */
                if ($iprID > 0) {
                    $arIprComps = \IPR\Element::GetCompRealIDList($iprID);
                    if (!in_array($selfComp, $arIprComps)) {
                        $arProps = [];
                        $arProps["IPR"] = $iprID;
                        $arProps["COMPETENCY"] = $selfComp;
                        $compID = \IPR\Element::CreateCompetency($iprID, $selfComp, $arProps);
                    } else {
                        $compID = getCompetenciesId($iblockIprCompetenciesId, $selfComp, $iprID);
                    }

                    if ($compID > 0) {
                        $el = new \CIBlockElement;
                        //Add selected tests for course
                        $biggestDate = '';
                        foreach ($arNewTests as $key => $testID) {
                            $type = getPropertyEnum($iblockActionId, 'test');
                            $arProps = [];
                            $arProps["COMP"] = $compID;
                            $arProps["ACT_ID"] = $testID;
                            $arProps["TYPE"] = $type['ID'];
                            $arProps['USER'] = $userId;
                            $testDate = date("d.m.Y", strtotime($arNewTestsDate[array_search($testID, $arAllTests)]));
                            $arProps['DATE_TO'] = $testDate;
                            if ($testDate > $biggestDate) {
                                $biggestDate = $testDate;
                            }

                            $arAction["PROPERTIES"]["TYPE"]["VALUE_XML_ID"] = 'test';
                            $arAction["PROPERTIES"]["ACT_ID"]["VALUE"] = $testID;
                            $arActionInfo = \IPR\Action::getActionInfo($arAction);

                            \IPR\Element::setDefaultPropertyValues($iblockActionId, $arProps);

                            $arFields = [
                                "MODIFIED_BY" => $GLOBALS["USER"]->GetID(),
                                "IBLOCK_ID" => $iblockActionId,
                                "NAME" => "test - ({$testID})",
                                "ACTIVE" => "Y",
                                "PREVIEW_TEXT" => "asd",
                                "PREVIEW_TEXT_TYPE" => "html",
                                "PROPERTY_VALUES" => $arProps,
                            ];

                            $iprActId = $el->Add($arFields);
                            if ($iprActId) {
                                $addedTests[$testID] = $testDate;
                                \IPR\History::Save($iprActId, "ipr_actions", "create", $arProps);
                            } else {
                                echo "Error: " . $el->LAST_ERROR;
                            }
                        }

                        //Add course
                        if (!empty($arNewTests) && $courseInIPR === false){
                            $typeOfCourse = \CIBlockPropertyEnum::GetList([], ["IBLOCK_ID" => $iblockActionId, "XML_ID" => "course"])->GetNext();
                            $checkCourseAction = \CIBlockElement::GetList([], ["IBLOCK_ID" => $iblockActionId, "PROPERTY_COMPETENCY" => $compID, "PROPERTY_TYPE_VALUE" => $typeOfCourse["ID"]])->GetNextElement();
                            if (empty($checkCourseAction)){
                                $arProps = [];
                                $arProps["COMP"] = $compID;
                                $arProps["ACT_ID"] = $courseId;
                                $arProps["TYPE"] = $typeOfCourse['ID'];
                                $arProps['USER'] = $userId;
                                $arProps['DATE_TO'] = $biggestDate;

                                $arFields = [
                                    "MODIFIED_BY" => $GLOBALS["USER"]->GetID(),
                                    "IBLOCK_ID" => $iblockActionId,
                                    "NAME" => "course - ({$courseId})",
                                    "ACTIVE" => "Y",
                                    "PREVIEW_TEXT" => "",
                                    "PREVIEW_TEXT_TYPE" => "html",
                                    "PROPERTY_VALUES" => $arProps,
                                ];
                                $iprActId = $el->Add($arFields);
                                if ($iprActId > 0) {
                                    \IPR\API\Course\Provider\Notification::sendNotificationAfterAddedCourseToProgram($users[$userId], $courseData, $testDataList, $addedTests, $iprID, $curUserId);
                                }
                            }
                        }

                    }
                }
            }
            /** if there is no development card, then there are no tests as a result
             * you can assign tests and create a development card */
        } else {
            /** if there is already an open development program */
            if ($iprID > 0) {
                $arIprComps = \IPR\Element::GetCompRealIDList($iprID);
                if (!in_array($selfComp, $arIprComps)) {
                    $arProps = [];
                    $arProps["IPR"] = $iprID;
                    $arProps["COMPETENCY"] = $selfComp;
                    $compID = \IPR\Element::CreateCompetency($iprID, $selfComp, $arProps);
                } else {
                    $compID = getCompetenciesId($iblockIprCompetenciesId, $selfComp, $iprID);
                }
                if ($compID > 0) {
                    $el = new \CIBlockElement;
                    //Add selected tests for course
                    $biggestDate = '';
                    foreach ($arNewTests as $key => $testID) {
                        $type = getPropertyEnum($iblockActionId, 'test');
                        $arProps = [];
                        $arProps["COMP"] = $compID;
                        $arProps["ACT_ID"] = $testID;
                        $arProps["TYPE"] = $type['ID'];
                        $arProps['USER'] = $userId;
                        $testDate = date("d.m.Y", strtotime($arNewTestsDate[array_search($testID, $arAllTests)]));
                        $arProps['DATE_TO'] = $testDate;
                        if ($testDate > $biggestDate) {
                            $biggestDate = $testDate;
                        }

                        $arAction["PROPERTIES"]["TYPE"]["VALUE_XML_ID"] = 'test';
                        $arAction["PROPERTIES"]["ACT_ID"]["VALUE"] = $testID;
                        $arActionInfo = \IPR\Action::getActionInfo($arAction);

                        \IPR\Element::setDefaultPropertyValues($iblockActionId, $arProps);

                        $arFields = [
                            "MODIFIED_BY" => $GLOBALS["USER"]->GetID(),
                            "IBLOCK_ID" => $iblockActionId,
                            "NAME" => "test - ({$testID})",
                            "ACTIVE" => "Y",
                            "PREVIEW_TEXT" => "asd",
                            "PREVIEW_TEXT_TYPE" => "html",
                            "PROPERTY_VALUES" => $arProps,
                        ];

                        $iprActId = $el->Add($arFields);
                        if ($iprActId) {
                            $addedTests[$testID] = $testDate;
                            \IPR\History::Save($iprActId, "ipr_actions", "create", $arProps);
                        } else {
                            echo "Error: " . $el->LAST_ERROR;
                        }
                    }
                    //Add course
                    if (!empty($arNewTests)) {
                        $typeOfCourse = getPropertyEnum($iblockActionId, 'course');
                        $checkCourseAction = getCourseAction($iblockActionId, $compID, $typeOfCourse);
                        if (empty($checkCourseAction)) {
                            $iprActId = addCourse(
                                $compID,
                                $courseId,
                                $typeOfCourse,
                                $userId,
                                $biggestDate,
                                $iblockActionId
                            );
                            if ($iprActId > 0) {
                                \IPR\API\Course\Provider\Notification::sendNotificationAfterAddedCourseToProgram(
                                    $users[$userId],
                                    $courseData,
                                    $testDataList,
                                    $addedTests,
                                    $iprID,
                                    $curUserId
                                );
                            }
                        }
                    }
                }
            } else {
                $positionId = '';
                $arFilter = ['CODE' => 'COMPANY_COMPETENCY'];
                $arPositions = \IPR\Position::GetList($arFilter);
                if (!empty($arPositions) && count($arPositions)) {
                    $positionId = array_values($arPositions)[0]["ID"];
                }
                $arLang = [];
                $arLang["COMPANY_COMPETENCY"] = Loc::getMessage("CORP_COMP_EVOLUTION");
                $additional = ['COMPETENCE_DEADLINE' => [$selfComp => end($arNewTestsDate)]];
                $iprID = \IPR\Element::CreateCompanyCompetence(
                    $positionId,
                    3820,
                    [$selfComp],
                    $userId,
                    $arLang,
                    12,
                    '',
                    '',
                    $additional
                );
                $compID = getCompetenciesId($iblockIprCompetenciesId, $selfComp, $iprID);

                if ($compID > 0) {
                    $el = new \CIBlockElement;
                    $biggestDate = '';
                    //Add selected tests for course
                    $addedTests = [];
                    foreach ($arNewTests as $key => $testID) {
                        $type = getPropertyEnum($iblockActionId, 'test');
                        $arProps = [];
                        $arProps["COMP"] = $compID;
                        $arProps["ACT_ID"] = $testID;
                        $arProps["TYPE"] = $type['ID'];
                        $arProps['USER'] = $userId;
                        $testDate = date("d.m.Y", strtotime($arNewTestsDate[array_search($testID, $arAllTests)]));
                        $arProps['DATE_TO'] = $testDate;
                        if ($testDate > $biggestDate) {
                            $biggestDate = $testDate;
                        }

                        $userName = $users[$userId]['NAME'] . " " . $users[$userId]['LAST_NAME'];
                        $arAction["PROPERTIES"]["TYPE"]["VALUE_XML_ID"] = 'test';
                        $arAction["PROPERTIES"]["ACT_ID"]["VALUE"] = $testID;
                        $arActionInfo = \IPR\Action::getActionInfo($arAction);

                        \IPR\Element::setDefaultPropertyValues($iblockActionId, $arProps);

                        $arFields = [
                            "MODIFIED_BY" => $GLOBALS["USER"]->GetID(),
                            "IBLOCK_ID" => $iblockActionId,
                            "NAME" => "{$userName} - {$arActionInfo["NAME"]}",
                            "ACTIVE" => "Y",
                            "PREVIEW_TEXT" => $arActionInfo["PREVIEW_TEXT"],
                            "PREVIEW_TEXT_TYPE" => "html",
                            "PROPERTY_VALUES" => $arProps,
                        ];

                        $iprActId = $el->Add($arFields);
                        if ($iprActId) {
                            $addedTests[$testID] = $testDate;
                            \IPR\History::Save($iprActId, "ipr_actions", "create", $arProps);
                        } else {
                            echo "Error: " . $el->LAST_ERROR;
                        }
                    }

                    //Add course
                    if (!empty($arNewTests)) {
                        $typeOfCourse = getPropertyEnum($iblockActionId, 'course');
                        $checkCourseAction = getCourseAction($iblockActionId, $compID, $typeOfCourse);

                        if (empty($checkCourseAction)) {
                            $iprActId = addCourse(
                                $compID,
                                $courseId,
                                $typeOfCourse,
                                $userId,
                                $biggestDate,
                                $iblockActionId
                            );
                            if ($iprActId > 0) {
                                \IPR\API\Course\Provider\Notification::sendNotificationAfterAddedCourseToProgram(
                                    $users[$userId],
                                    $courseData,
                                    $testDataList,
                                    $addedTests,
                                    $iprID,
                                    $curUserId,
                                    true
                                );
                            }

                            $responseData['users'][$userId]['already_exist_test'] = false;
                            $responseData['users'][$userId]['add_success'] = true;
                        }
                    }
                }
            }
        }
    }
}

?>

<?php
$responseData['COURSE_ID'] = $courseId;
$response = new \Bitrix\Main\Engine\Response\Json($responseData);
$response->send();
?>

<?php
require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php"); ?>
