<?php

require_once($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_admin_before.php");

use \Bitrix\Main\Loader;
use \Bitrix\Main\Entity;
use \Bitrix\Main\UserTable;
use \Bitrix\Main\Config\Option;
use \Bitrix\Main\ORM\Query\Join;
use \Bitrix\Iblock\SectionTable;
use \Bitrix\Main\Localization\Loc;
use \Bitrix\Main\ORM\Fields\Relations\Reference;

use \IPR\CourseTable;
use \IPR\LearnTestTable;
use \IPR\TestResultTable;
use \IPR\LearnLessonTable;
use \IPR\AnalyticsCourseTable;

Loc::loadMessages(__FILE__);

global $USER_FIELD_MANAGER;
$arrUF = $USER_FIELD_MANAGER->GetUserFields("USER", 0, LANGUAGE_ID);

if (!Loader::includeModule('learning'))
{
    require($_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_admin_after.php'); // second system's prolog

    if (IsModuleInstalled('learning') && defined('LEARNING_FAILED_TO_LOAD_REASON'))
        echo LEARNING_FAILED_TO_LOAD_REASON;
    else
        CAdminMessage::ShowMessage(Loc::getMessage('LEARNING_MODULE_NOT_FOUND'));

    require($_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/epilog_admin.php');	// system's epilog
    exit();
}
Loader::includeModule("iblock");

require_once($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/learning/prolog.php");
IncludeModuleLangFile(__FILE__);

ClearVars();

$sTableID = "t_analytics_course";
$oSort = new CAdminSorting($sTableID, "ID", "desc");// sort initialization
$lAdmin = new CAdminList($sTableID, $oSort);// list initialization

/**
 * Метод переводит время в секундах в формат h:mm:ss
 * @param $countSeconds
 * @return string
 */
function convertToTime($countSeconds)
{

    $hours = floor($countSeconds / 3600);
    if ($hours < 10) $hours = '0' . $hours;

    $minutes = floor(($countSeconds - $hours * 3600) / 60);
    if ($minutes < 10) $minutes = '0' . $minutes;

    $seconds = $countSeconds - $hours * 3600 - $minutes * 60;
    if ($seconds < 10) $seconds = '0' . $seconds;

    $time = "$hours:$minutes:$seconds";

    return $time;
}

function getBitrixUserManager($user_id = false){

    if(!$user_id) $user_id = $GLOBALS["USER"]->GetID();
    return CIntranetUtils::GetDepartmentManager(CIntranetUtils::GetUserDepartments($user_id), $user_id, true);
}

function getCountAttempts($testId, $studentId){

    $rsData = AnalyticsCourseTable::getList([
        'filter' => ["TEST_ID" => $testId, "STUDENT_ID" => $studentId],
        'select' => ["ID"],
    ]);

    return $rsData->getSelectedRowsCount();
}

$arStatus = [
    "B" => Loc::getMessage('LEARNING_ATTEMPT_STATUS_B'),
    "D" => Loc::getMessage('LEARNING_ATTEMPT_STATUS_D'),
    "F" => Loc::getMessage('LEARNING_ATTEMPT_STATUS_F'),
    "N" => Loc::getMessage('LEARNING_ATTEMPT_STATUS_N'),
];

$attemptsUserfieldsOptions = unserialize(Option::get("ithive.ipr", "ipr_attempts_userfields")) ;

if (!$attemptsUserfieldsOptions) {
    $attemptsUserfieldsOptions = [];
}

$atttemptsUserFields = [];

if (count($attemptsUserfieldsOptions) > 0) {
    foreach ($arrUF as $value) {
        foreach ($attemptsUserfieldsOptions as $userFieldID) {
            if ($userFieldID == $value['ID']) {
                $arr = [
                    'ID' => $value['ID'],
                    'NAME' => $value['EDIT_FORM_LABEL'],
                    'TYPE' => $value['USER_TYPE_ID'],
                    'FIELD_NAME' => $value['FIELD_NAME']
                ];

                if ($arr['TYPE'] === 'iblock_section') {
                    $res = SectionTable::getList(
                        [
                            'order' => ['NAME' => 'ASC'],
                            'filter' => ['IBLOCK_ID' => $value['SETTINGS']['IBLOCK_ID']],
                            'select' => ['ID', 'NAME']
                        ]
                    );
                    while ($arRes = $res->fetch()) {
                        $arr['VALUES'][$arRes['ID']] = $arRes['NAME'];
                    }
                } elseif ($arr['TYPE'] === 'enumeration') {
                    $res = \CUserFieldEnum::GetList(['SORT' => 'ASC'], ['USER_FIELD_ID' => $arr['ID']]);
                    while($arRes = $res->fetch()) {
                        $arr['VALUES'][$arRes['ID']] = $arRes['VALUE'];
                    }
                }

                $atttemptsUserFields[] = $arr;
            }
        }
    }

    foreach ($attemptsUserfieldsOptions as $userFieldID) {
        if ($userFieldID === 'WORK_POSITION') {
            $arr = [
                'ID' => $userFieldID,
                'NAME' => Loc::getMessage("ITHIVE_IPR_ATTEMPTS_WORK_POSITION"),
                'TYPE' => 'string',
                'FIELD_NAME' => $userFieldID
            ];

            $atttemptsUserFields[] = $arr;
        }
    }
}

$filterFields = [
    Loc::getMessage("ITHIVE_IPR_ATTEMPTS_STAT_STUDENT"),
    Loc::getMessage("ITHIVE_IPR_ATTEMPTS_STAT_ID"),
    Loc::getMessage("ITHIVE_IPR_ATTEMPTS_STAT_TEST"),
    Loc::getMessage("ITHIVE_IPR_ATTEMPTS_STAT_DATE_START"),
    Loc::getMessage("ITHIVE_IPR_ATTEMPTS_STAT_DATE_END"),
    Loc::getMessage("ITHIVE_IPR_ATTEMPTS_STAT_TEST_COMPLETE"),
    Loc::getMessage("ITHIVE_IPR_ATTEMPTS_STAT_STATUS"),
    Loc::getMessage("ITHIVE_IPR_ATTEMPTS_STAT_TEST_SCORE"),
    Loc::getMessage("ITHIVE_IPR_ATTEMPTS_STAT_TEST_SPEED"),
    Loc::getMessage("ITHIVE_IPR_ATTEMPTS_STAT_COURSE"),
    Loc::getMessage("ITHIVE_IPR_ATTEMPTS_STAT_MANAGER"),
    Loc::getMessage("ITHIVE_IPR_ATTEMPTS_STAT_TEST_MAX_SCORE"),
    Loc::getMessage("ITHIVE_IPR_ATTEMPTS_STAT_TEST_TIME2"),
    Loc::getMessage("ITHIVE_IPR_ATTEMPTS_STAT_TEST_PERCENT"),
    Loc::getMessage("ITHIVE_IPR_ATTEMPTS_STAT_DEPARTMENT")
];

if (count($atttemptsUserFields) > 0) {
    foreach ($atttemptsUserFields as $value) {
        $filterFields[] = $value['NAME'];
    }
}

$filter = new CAdminFilter($sTableID . "_filter", $filterFields);

$arFilterFields = [
    "filter_user",
    "filter_user_type",
    "filter_id",
    "filter_test_id",
    "filter_test_name",
    "filter_date_start_from",
    "filter_date_start_to",
    "filter_date_end_from",
    "filter_date_end_to",
    "filter_completed",
    "filter_status",
    "filter_score_from",
    "filter_score_to",
    "filter_speed_from",
    "filter_speed_to",
    "filter_course_id",
    "filter_course_name",
    "filter_manager",
    "filter_manager_type",
    "filter_max_score_from",
    "filter_max_score_to",
    "filter_test_time_from",
    "filter_test_time_to",
    "filter_percentage_result_from",
    "filter_percentage_result_to",
    "filter_structure_level1_id",
    "filter_structure_level2_id",
    "filter_structure_level3_id",
    "filter_structure_level4_id",
    "filter_structure_level5_id",
    "filter_structure_level6_id",
];

if (count($atttemptsUserFields) > 0) {
    foreach ($atttemptsUserFields as $value) {
        $val = 'filter_attempts_userfields_'.$value['ID'];
        $arFilterFields[] = $val;
    }
}

$lAdmin->InitFilter($arFilterFields);// filter initialization

//Массив для запроса данных с данными из фильтра
$arFilter = [];

if ($filter_structure_level6_id > 0) {

    $resEmployees = CIntranetUtils::getDepartmentEmployees($filter_structure_level6_id, true);
    if ($resEmployees->SelectedRowsCount() == 0){
        $arFilter["STUDENT_ID"] = [];
    } else{
        while ($arUser = $resEmployees->GetNext()) {
            $arFilter["STUDENT_ID"][] = $arUser['ID'];
        }
    }

} else {
    if ($filter_structure_level5_id > 0) {

        $resEmployees = CIntranetUtils::getDepartmentEmployees($filter_structure_level5_id, true);
        if ($resEmployees->SelectedRowsCount() == 0){
            $arFilter["STUDENT_ID"] = [];
        } else{
            while ($arUser = $resEmployees->GetNext()) {
                $arFilter["STUDENT_ID"][] = $arUser['ID'];
            }
        }

    } else {
        if ($filter_structure_level5_id > 0) {

            $resEmployees = CIntranetUtils::getDepartmentEmployees($filter_structure_level5_id, true);
            if ($resEmployees->SelectedRowsCount() == 0){
                $arFilter["STUDENT_ID"] = [];
            } else{
                while ($arUser = $resEmployees->GetNext()) {
                    $arFilter["STUDENT_ID"][] = $arUser['ID'];
                }
            }

        } else {
            if ($filter_structure_level4_id > 0) {

                $resEmployees = CIntranetUtils::getDepartmentEmployees($filter_structure_level4_id, true);
                if ($resEmployees->SelectedRowsCount() == 0){
                    $arFilter["STUDENT_ID"] = [];
                } else{
                    while ($arUser = $resEmployees->GetNext()) {
                        $arFilter["STUDENT_ID"][] = $arUser['ID'];
                    }
                }

            } else {

                if ($filter_structure_level3_id > 0) {

                    $resEmployees = CIntranetUtils::getDepartmentEmployees($filter_structure_level3_id, true);
                    if ($resEmployees->SelectedRowsCount() == 0){
                        $arFilter["STUDENT_ID"] = [];
                    } else{
                        while ($arUser = $resEmployees->GetNext()) {
                            $arFilter["STUDENT_ID"][] = $arUser['ID'];
                        }
                    }

                } else {

                    if ($filter_structure_level2_id > 0) {

                        $resEmployees = CIntranetUtils::getDepartmentEmployees($filter_structure_level2_id, true);
                        if ($resEmployees->SelectedRowsCount() == 0){
                            $arFilter["STUDENT_ID"] = [];
                        } else{
                            while ($arUser = $resEmployees->GetNext()) {
                                $arFilter["STUDENT_ID"][] = $arUser['ID'];
                            }
                        }

                    } else {

                        if ($filter_structure_level1_id > 0) {

                            $resEmployees = CIntranetUtils::getDepartmentEmployees($filter_structure_level1_id, true);
                            if ($resEmployees->SelectedRowsCount() == 0){
                                $arFilter["STUDENT_ID"] = [];
                            } else{

                                while ($arUser = $resEmployees->GetNext()) {
                                    $arFilter["STUDENT_ID"][] = $arUser['ID'];
                                }
                            }

                        }
                    }
                }
            }
        }
    }
}


if(!empty($filter_id))
    $arFilter["ID"] = $filter_id;

if (!empty($filter_test_type)){

    if ($filter_test_type == "TEST_LIST" && !empty($filter_test_id)){
        $arFilter["TEST_ID"] = [$filter_test_id];
    }
    if ($filter_test_type == "TEST_NAME" && !empty($filter_test_name)){
        $resTests = CTest::GetList([], ["ACTIVE" => "Y", "%NAME" => "%" . $filter_test_name . "%"]);
        if ($resTests->SelectedRowsCount() > 0){
            while ($arTest = $resTests->GetNext())
            {
                $arFilter["TEST_ID"][] = $arTest["ID"];
            }
        } else{
            $arFilter["TEST_ID"] = [];
        }
    }
}

if (!empty($filter_course_type) &&
    !(isset($arFilter["TEST_ID"]) && empty($arFilter["TEST_ID"]))) {

    $testId = [];

    if ($filter_course_type == "COURSE_NAME" && !empty($filter_course_name)) {
        $arCourseId = [];
        $resCourses = CourseTable::getList([
            'filter' => ["%=LESSON.NAME" => "%" . $filter_course_name . "%"],
            'select' => ["*"],
            "runtime" => [new Reference('LESSON', LearnLessonTable::class, Join::on('this.LINKED_LESSON_ID', 'ref.ID'))]]);

        if ($resCourses->getSelectedRowsCount() > 0){
            while ($arCourse = $resCourses->fetch()) {
                $arCourseId[] = $arCourse["ID"];
            }
        } else {
            $arFilter["TEST_ID"] = [];
        }
    }

    if ($filter_course_type == "COURSE_LIST" && !empty($filter_course_id)) {
        $arCourseId = $filter_course_id;
    }

    if (!empty($arCourseId)) {
        $testsOfCourse = CTest::GetList([], ["COURSE_ID" => $arCourseId]);

        if ($testsOfCourse->SelectedRowsCount() > 0){
            while ($testRes = $testsOfCourse->fetch()) {
                $testId[] = $testRes['ID'];
            }
            if (isset($arFilter["TEST_ID"])) {
                $arFilter["TEST_ID"] = array_intersect($arFilter["TEST_ID"], $testId);
            } else {
                $arFilter["TEST_ID"] = $testId;
            }
        } else{
            $arFilter["TEST_ID"] = [];
        }
    }
}

if(!empty($filter_status))
    $arFilter["STATUS"] = $filter_status;

if(!empty($filter_student_id))
    $arFilter["STUDENT_ID"][] = $filter_student_id;

if(!empty($filter_score))
    $arFilter["SCORE"] = $filter_score;

if(!empty($filter_completed))
    $arFilter["COMPLETED"] = $filter_completed;

if(!empty($filter_date_start_from))
    $arFilter[">=DATE_START"] = $filter_date_start_from;
if(!empty($filter_date_start_to))
    $arFilter["<=DATE_START"] = $filter_date_start_to;

if(!empty($filter_date_end_from))
    $arFilter[">=DATE_END"] = $filter_date_end_from;
if(!empty($filter_date_end_to))
    $arFilter["<=DATE_END"] = $filter_date_end_to;

if(!empty($filter_score_from))
    $arFilter[">=SCORE"] = $filter_score_from;
if(!empty($filter_score_to))
    $arFilter["<=SCORE"] = $filter_score_to;

if(!empty($filter_speed_from))
    $arFilter[">=SPEED"] = $filter_speed_from;
if(!empty($filter_speed_to))
    $arFilter["<=SPEED"] = $filter_speed_to;

if (!empty($filter_user_type) && !empty($filter_user))
    $arFilter[$filter_user_type] = $filter_user;

if (!empty($filter_department))
    $arFilter["USER.UF_DEPARTMENT"] = $filter_department;

if (count($atttemptsUserFields) > 0) {
    foreach ($atttemptsUserFields as $value) {
        $var = 'filter_attempts_userfields_'.$value['ID'];

        if (${'filter_attempts_userfields_'.$value['ID'].'_from'}) {
            $arFilter[">=USER.".$value['FIELD_NAME']] = ${'filter_attempts_userfields_'.$value['ID'].'_from'}.' 00:00:00';
        }

        if (${'filter_attempts_userfields_'.$value['ID'].'_to'}) {
            $arFilter["<=USER.".$value['FIELD_NAME']] = ${'filter_attempts_userfields_'.$value['ID'].'_to'}.' 23:59:59';
        }

        if ($$var) {
            $arFilter['USER.'.$value['FIELD_NAME']] = $$var;
        }
    }
}

if (!empty($filter_manager_type) && !empty($filter_manager)){

    if ($filter_manager_type == "USER_ID"){

        $arSubordinate = CIntranetUtils::GetSubordinateEmployees($filter_manager, true);
        if ($arSubordinate->SelectedRowsCount() > 0) {
            while ($subordinate = $arSubordinate->GetNext()) {
                $arFilter["USER_ID"][] = $subordinate['ID'];
            }
        }else{
            $arFilter["USER_ID"] = "0";
        }
    }

    if ($filter_manager_type == "USER_LOGIN"){

        $checkLogin = CUser::GetByLogin($filter_manager);
        if ($checkLogin->SelectedRowsCount() > 0){
            $checkLogin = $checkLogin->fetch();
            $arSubordinate = CIntranetUtils::GetSubordinateEmployees($checkLogin['ID'], true);
            while($subordinate = $arSubordinate->GetNext()){
                $arFilter["USER_ID"][] = $subordinate['ID'];
            }
        }else{
            $arFilter["USER_ID"] = "0";
        }
    }

    if ($filter_manager_type == "USER_NAME"){

        $rsUsers = CUser::GetList($order, $tmp, ["NAME" => $filter_manager]);
        if ($rsUsers->SelectedRowsCount() > 0) {
            while ($resManager = $rsUsers->fetch()) {

                $arSubordinate = CIntranetUtils::GetSubordinateEmployees($resManager['ID'], true);
                while ($subordinate = $arSubordinate->GetNext()) {
                    $arFilter["USER_ID"][] = $subordinate['ID'];
                }
            }
        }else{
            $arFilter["USER_ID"] = "0";
        }
    }

    if ($filter_manager_type == "USER_LAST_NAME"){

        $rsUsers = CUser::GetList($order, $tmp, ["LAST_NAME" => $filter_manager]);
        if ($rsUsers->SelectedRowsCount() > 0) {
            while ($resManager = $rsUsers->fetch()) {

                $arSubordinate = CIntranetUtils::GetSubordinateEmployees($resManager['ID'], true);
                while ($subordinate = $arSubordinate->GetNext()) {
                    $arFilter["USER_ID"][] = $subordinate['ID'];
                }
            }
        }else{
            $arFilter["USER_ID"] = "0";
        }
    }
}

if(!empty($filter_max_score_from))
    $arFilter[">=MAX_SCORE"] = $filter_max_score_from;
if(!empty($filter_max_score_to))
    $arFilter["<=MAX_SCORE"] = $filter_max_score_to;

if(!empty($filter_test_time_from))
    $arFilter[">=TEST_TIME"] = $filter_test_time_from;
if(!empty($filter_test_time_to))
    $arFilter["<=TEST_TIME"] = $filter_test_time_to;

if(!empty($filter_percentage_result_from))
    $arFilter[">=PERCENTAGE_RESULT"] = $filter_percentage_result_from;
if(!empty($filter_percentage_result_to))
    $arFilter["<=PERCENTAGE_RESULT"] = $filter_percentage_result_to;

//Запрос на получение списка Id последних попыток
$rsLastTry = AnalyticsCourseTable::getList([
    'select' => ['STUDENT_ID', 'TEST_ID', new Entity\ExpressionField('MAX_ID', 'max(DATE_START)'), new Entity\ExpressionField('ID', 'max(ID)')],
    'group' => ['STUDENT_ID', 'TEST_ID'],
]);

$arLastTryId = [];
while ($res = $rsLastTry->fetch()){
    $arLastTryId[] = $res['ID'];
}

//Если значение id уже введено в фильтр
if (!empty($arFilter['ID'])){
    $arFilter['ID'] = array_intersect($arLastTryId, [$arFilter['ID']]);
} else {
    $arFilter['ID'] = $arLastTryId;
}

//Запрос на получение данных для отображения
$select = [
    "*",
    'USER_ID' => 'USER.ID',
    'USER_LAST_NAME' => 'USER.LAST_NAME',
    'USER_SECOND_NAME' => 'USER.SECOND_NAME',
    'USER_NAME' => 'USER.NAME',
    'USER_LOGIN' => 'USER.LOGIN',
    'USER_EMAIL' => 'USER.EMAIL',
    'TEST_NAME' => 'TEST.NAME',
    'COURSE_NAME' => 'TEST.LESSON.NAME',
    'PERCENTAGE_RESULT',
    'TEST_TIME',
    'SPEED',
    'UF_DEPARTMENT' => 'USER.UF_DEPARTMENT',
    'WORK_POSITION' => 'USER.WORK_POSITION',
];

if (count($atttemptsUserFields) > 0) {
    foreach ($atttemptsUserFields as $value) {
        $select[$value['FIELD_NAME']] = 'USER.'.$value['FIELD_NAME'];
    }
}

$rsData = AnalyticsCourseTable::getList([
        'filter' => $arFilter,
        'order' => [$by => $order],
        'runtime' => [
            new Reference('USER', UserTable::class, Join::on('this.STUDENT_ID', 'ref.ID')),
            new Reference('TEST', LearnTestTable::class, Join::on('this.TEST_ID', 'ref.ID')),
            new Entity\ExpressionField('PERCENTAGE_RESULT',
                'ROUND(%s/%s*100, 1)', ['SCORE', 'MAX_SCORE']
            ),
            new Entity\ExpressionField('TEST_TIME',
                'UNIX_TIMESTAMP(%s)-UNIX_TIMESTAMP(%s)', ['DATE_END', 'DATE_START']
            ),
            new Entity\ExpressionField('SPEED',
                'round((unix_timestamp(IFNULL(%s, %s))-unix_timestamp(%s)) / %s)', ['DATE_END', 'DATE_START', 'DATE_START', 'QUESTIONS']
            ),

        ],
        'select' => $select,
]);

$rsData = new CAdminResult($rsData, $sTableID);

//region навигация
$rsData->NavStart();
$lAdmin->NavText($rsData->GetNavPrint(''));

$headers = [
    ["id"=>"ID", "content"=> Loc::getMessage("ITHIVE_IPR_ATTEMPTS_STAT_ID"), "sort"=>"ID", "default"=>true],
    ["id"=>"COURSE_NAME", "content"=> Loc::getMessage("ITHIVE_IPR_ATTEMPTS_STAT_COURSE"), "sort"=>"", "default"=>true],
    ["id"=>"TEST_NAME", "content"=> Loc::getMessage("ITHIVE_IPR_ATTEMPTS_STAT_TEST"), "sort"=>"TEST_NAME", "default"=>true],
    ["id"=>"USER_LAST_NAME", "content"=> Loc::getMessage("ITHIVE_IPR_ATTEMPTS_STAT_STUDENT"), "sort" =>"USER_LAST_NAME", "default"=>true],
    ["id"=>"USER_WORK_POSITION", "content"=> Loc::getMessage("ITHIVE_IPR_ATTEMPTS_WORK_POSITION2"), "default"=>true],
    ["id"=>"STRUCTURE_LEVEL1", "content"=> Loc::getMessage("NAME_STRUCTURE_LEVEL1"), "sort" =>"", "default"=>true],
    ["id"=>"STRUCTURE_LEVEL2", "content"=> Loc::getMessage("NAME_STRUCTURE_LEVEL2"), "sort" =>"", "default"=>true],
    ["id"=>"STRUCTURE_LEVEL3", "content"=> Loc::getMessage("NAME_STRUCTURE_LEVEL3"), "sort" =>"", "default"=>true],
    ["id"=>"STRUCTURE_LEVEL4", "content"=> Loc::getMessage("NAME_STRUCTURE_LEVEL4"), "sort" =>"", "default"=>true],
    ["id"=>"STRUCTURE_LEVEL5", "content"=> Loc::getMessage("NAME_STRUCTURE_LEVEL5"), "sort" =>"", "default"=>true],
    ["id"=>"STRUCTURE_LEVEL6", "content"=> Loc::getMessage("NAME_STRUCTURE_LEVEL6"), "sort" =>"", "default"=>true],
    ["id"=>"MANAGER", "content"=> Loc::getMessage("ITHIVE_IPR_ATTEMPTS_STAT_MANAGER"), "sort" =>"", "default"=>true],
    ["id"=>"MANAGER_EMAIL", "content"=> Loc::getMessage("ITHIVE_IPR_ATTEMPTS_STAT_MANAGER_EMAIL"), "sort" =>"", "default"=>true],
    ["id"=>"USER_EMAIL", "content"=> Loc::getMessage("ITHIVE_IPR_ATTEMPTS_STAT_USER_EMAIL"), "sort" =>"", "default"=>true],
    ["id"=>"DATE_START", "content"=> Loc::getMessage("ITHIVE_IPR_ATTEMPTS_STAT_DATE_START2"),"sort"=>"DATE_START", "default"=>true],
    ["id"=>"DATE_END", "content"=> Loc::getMessage("ITHIVE_IPR_ATTEMPTS_STAT_DATE_END2"), "sort"=>"DATE_END", "default"=>true],
    ["id"=>"STATUS", "content"=> Loc::getMessage("ITHIVE_IPR_ATTEMPTS_STAT_STATUS"),"sort"=>"STATUS", "default"=>true],
    ["id"=>"QUESTIONS", "content"=> Loc::getMessage("ITHIVE_IPR_ATTEMPTS_STAT_QUESTION"), "sort"=>"QUESTIONS", "default"=>true,"align"=>"center"],
    ["id"=>"COMPLETED", "content"=> Loc::getMessage("ITHIVE_IPR_ATTEMPTS_STAT_SUC"),"sort"=>"COMPLETED", "default"=>true],
    ["id"=>"SCORE", "content"=> Loc::getMessage("ITHIVE_IPR_ATTEMPTS_STAT_TEST_SCORE2"), "sort"=>"SCORE", "default"=>true],
    ["id"=>"MAX_SCORE", "content"=> Loc::getMessage("ITHIVE_IPR_ATTEMPTS_STAT_TEST_MAX_SCORE"), "sort"=>"SCORE", "default"=>true],
    ["id"=>"PERCENTAGE_RESULT", "content"=> Loc::getMessage("ITHIVE_IPR_ATTEMPTS_STAT_TEST_PERCENT"), "sort"=>"PERCENTAGE_RESULT", "default"=>true],
    ["id"=>"TEST_TIME", "content"=> Loc::getMessage("ITHIVE_IPR_ATTEMPTS_STAT_TEST_TIME"), "sort"=>"TEST_TIME", "default"=>true],
    ["id"=>"COUNT_ATTEMPTS", "content"=> Loc::getMessage("ITHIVE_IPR_ATTEMPTS_STAT_COUNT_ATTEMPTS"), "sort"=>"COUNT_ATTEMPTS", "default"=>true],
    ["id"=>"COUNT_FALSE_ANSWERS", "content"=> Loc::getMessage("ITHIVE_IPR_ATTEMPTS_STAT_COUNT_QUESTION"), "sort"=>"", "default"=>true],
    ["id"=>"SPEED", "content"=> Loc::getMessage("ITHIVE_IPR_ATTEMPTS_STAT_TEST_SPEED"),"sort"=>"SPEED", "default" => false]
];

if (count($atttemptsUserFields) > 0) {
    foreach ($atttemptsUserFields as $value) {
        $headers[] = [
            "id" => "filter_attempts_userfields_".$value['ID'],
            "content" => $value['NAME'],
            "sort" => '',
            "default" => false
        ];
    }
}

// list header
$lAdmin->AddHeaders($headers);

// prepare additional data
$testResultList = [];
$res = TestResultTable::getList([
    'select' => [
        'CORRECT',
        'ATTEMPT_ID'
    ]
]);
while ($row = $res->fetch())
{
    if ($row['CORRECT'] === 'Y') {
        $testResultList[$row['ATTEMPT_ID']]['CORRECT_ANSWER']++;
    }
}

// building list
while($arRes = $rsData->fetch()) {
    /**
     * Получение структуры подразделений пользователя
     */
    $listParentSections = CIBlockSection::GetNavChain(false, $arRes['UF_DEPARTMENT'][0], ['ID', 'NAME', 'DEPTH_LEVEL'], true);
    foreach ($listParentSections as $arSectionPath){
        if ($arSectionPath['DEPTH_LEVEL'] == 2) $level1 = $arSectionPath['NAME'];
        if ($arSectionPath['DEPTH_LEVEL'] == 3) $level2 = $arSectionPath['NAME'];
        if ($arSectionPath['DEPTH_LEVEL'] == 4) $level3 = $arSectionPath['NAME'];
        if ($arSectionPath['DEPTH_LEVEL'] == 5) $level4 = $arSectionPath['NAME'];
        if ($arSectionPath['DEPTH_LEVEL'] == 6) $level5 = $arSectionPath['NAME'];
        if ($arSectionPath['DEPTH_LEVEL'] == 7) $level6 = $arSectionPath['NAME'];
    }

    //Получаем данные о руководителе сотрудника
    $manager = getBitrixUserManager($arRes['STUDENT_ID']);
    foreach ($manager as $managerData){
        $managerName = $managerData['LAST_NAME'] . ' ' . $managerData['NAME'];
        $managerEmail = $managerData['EMAIL'];
        $managerId = $managerData['ID'];
        break;
    }

    //Получаем подробные данные о тесте, попытке и курсе
    $resTestAttempt = CTestAttempt::GetByID((int)$arRes['ID'])->fetch();
    $resLesson = CLearnLesson::GetByID($resTestAttempt['LINKED_LESSON_ID'])->fetch();
    $resTest = CTest::GetByID($arRes['TEST_ID'])->fetch();

    $row =& $lAdmin->AddRow("ID", $arRes);

    $row->AddViewField('USER_LAST_NAME', "<a href=\"/bitrix/admin/user_edit.php?ID=" .$arRes["USER_ID"] . "\">" . implode(' ', [$arRes["USER_LAST_NAME"], $arRes["USER_NAME"], $arRes["USER_SECOND_NAME"]]) ."</a>");
    $row->AddViewField('USER_WORK_POSITION', $arRes["WORK_POSITION"]);
    $row->AddViewField('TEST_NAME',"<a href=\"/bitrix/admin/learn_test_edit.php?lang=".LANGUAGE_ID."&COURSE_ID=".$resTestAttempt['COURSE_ID']."&PARENT_LESSON_ID=".$resTestAttempt['LINKED_LESSON_ID']."&LESSON_PATH=".$resTestAttempt['LINKED_LESSON_ID']."&ID=".$resTestAttempt['ID']."&filter=Y&set_filter=Y\">".$arRes['TEST_NAME']."</a>");
    $row->AddViewField('COURSE_NAME', "<a href=\"/bitrix/admin/learn_unilesson_admin.php?lang=".LANGUAGE_ID."&PARENT_LESSON_ID=".$resLesson['LESSON_ID']."&LESSON_PATH=".$resLesson['LESSON_ID']."&filter=Y&set_filter=Y\">".$resLesson['NAME']."</a>");
    $row->AddViewField('SCORE', $arRes["SCORE"] . '/' . $arRes["MAX_SCORE"]);
    $row->AddViewField('PERCENTAGE_RESULT', str_replace('.', ',', $arRes["PERCENTAGE_RESULT"]) . '%');
    $row->AddViewField('TEST_TIME', convertToTime($arRes["TEST_TIME"]) );

    $row->AddViewField('STRUCTURE_LEVEL1', $level1);
    $row->AddViewField('STRUCTURE_LEVEL2', $level2);
    $row->AddViewField('STRUCTURE_LEVEL3', $level3);
    $row->AddViewField('STRUCTURE_LEVEL4', $level4);
    $row->AddViewField('STRUCTURE_LEVEL5', $level5);
    $row->AddViewField('STRUCTURE_LEVEL6', $level6);

    $row->AddViewField('MANAGER', "<a href=\"/bitrix/admin/user_edit.php?ID=" . $managerId . "\">" . $managerName . "</a>");
    $row->AddViewField('MANAGER_EMAIL', $managerEmail);
    $row->AddViewField('USER_EMAIL', $arRes['USER_EMAIL']);
    $row->AddViewField('COUNT_ATTEMPTS', getCountAttempts($arRes['TEST_ID'], $arRes['STUDENT_ID']) . "/" . $resTest['ATTEMPT_LIMIT']);

    $row->AddCalendarField("DATE_START");
    $row->AddCalendarField("DATE_END");
    $row->AddSelectField("STATUS",$arStatus);
    $row->AddCheckField("COMPLETED");
    $row->AddInputField("SCORE", ["size"=>"3"]);
    $row->AddInputField("MAX_SCORE", ["size"=>"3"]);
    $row->AddViewField('COUNT_FALSE_ANSWERS',  '<a href=/bitrix/admin/ithive_test_result.php?ATTEMPT_ID='.$arRes['ID'].'>'.($arRes['QUESTIONS'] - $testResultList[$arRes['ID']]['CORRECT_ANSWER']).'</a>');

    if (count($atttemptsUserFields) > 0) {
        foreach ($atttemptsUserFields as $value) {
            if (isset($arRes[$value['FIELD_NAME']])) {
                if (isset($value["VALUES"])) {
                    $val = [];

                    if (is_array($arRes[$value['FIELD_NAME']])) {
                        if (count($arRes[$value['FIELD_NAME']]) > 0) {
                            foreach ($arRes[$value['FIELD_NAME']] as $rowValue) {
                                $val[] = $value['VALUES'][$rowValue];
                            }
                        }
                    } else {
                        $val[] = $value['VALUES'][$arRes[$value['FIELD_NAME']]];
                    }

                    $val = implode(', ', $val);

                    $row->AddViewField("filter_attempts_userfields_".$value['ID'], $val);
                } else {
                    $val = $arRes[$value['FIELD_NAME']];
                    if ($value['TYPE'] === 'date') {
                        if ($val) {
                            $val = trim(explode(' ', $val)[0]);
                        }
                    } elseif ($value['TYPE'] === 'employee') {
                        if ($val) {
                            $user = UserTable::getList(
                                [
                                    'filter' => ['=ID' => $val],
                                    'select' => ['ID', 'NAME', 'LAST_NAME', 'SECOND_NAME']
                                ]
                            )->fetch();

                            $val = implode(' ', [$user['LAST_NAME'], $user['NAME']]);
                        }
                    }

                    $row->AddViewField("filter_attempts_userfields_".$value['ID'], $val);
                }
            }
        }
    }

    $arActions = [];

    $arActions[] = [
        "ICON"=>"view",
        "DEFAULT" => "Y",
        "TEXT"=> Loc::getMessage("ITHIVE_IPR_ATTEMPTS_STAT_TEST_SCORE3"),
        "ACTION"=>$lAdmin->ActionRedirect("ithive_test_result.php?lang=".LANG."&ATTEMPT_ID=".$arRes["ID"])
    ];

    $row->AddActions($arActions);
}

// list footer
$lAdmin->AddFooter(
    [
        ["title"=>Loc::getMessage("MAIN_ADMIN_LIST_SELECTED"), "value"=>$rsData->SelectedRowsCount()],
        ["counter"=>true, "title"=>GetMessage("MAIN_ADMIN_LIST_CHECKED"), "value"=>"0"],
    ]
);

$lAdmin->AddAdminContextMenu([]);

$lAdmin->CheckListMode();


$APPLICATION->SetTitle(Loc::getMessage("ITHIVE_IPR_ATTEMPTS_STAT_TITLE"));
require($_SERVER["DOCUMENT_ROOT"].BX_ROOT."/modules/main/include/prolog_admin_after.php");

$arUserGroups = $USER->GetUserGroupArray();
if (!empty(Option::get("ithive.ipr", "ipr_group_ithive_training_reports")) &&
    in_array(Option::get("ithive.ipr", "ipr_group_ithive_training_reports"), $arUserGroups)) {

} elseif (defined("LEARNING_ADMIN_ACCESS_DENIED")) {
    $APPLICATION->AuthForm(Loc::getMessage("ACCESS_DENIED"), false);
}

?>
    <form name="form1" method="GET" action="<?echo $APPLICATION->GetCurPage()?>" onsubmit="return this.set_filter.onclick();">
        <?$filter->Begin();?>


        <tr>
            <td><b><?=Loc::getMessage("ITHIVE_IPR_ATTEMPTS_STAT_STUDENT")?>:</b></td>
            <td>
                <input type="text" name="filter_user" value="<?echo htmlspecialcharsbx($filter_user)?>" size="25">

                <?=SelectBoxFromArray(
                    "filter_user_type",
                    [
                        "reference" => [
                            Loc::getMessage("ITHIVE_IPR_ATTEMPTS_STAT_USER_LOGIN"),
                            Loc::getMessage("ITHIVE_IPR_ATTEMPTS_STAT_USER_LAST_NAME"),
                            Loc::getMessage("ITHIVE_IPR_ATTEMPTS_STAT_ID"),
                            Loc::getMessage("ITHIVE_IPR_ATTEMPTS_STAT_USER_NAME")
                        ],
                        "reference_id" => [
                            "USER_LOGIN",
                            "USER_LAST_NAME",
                            "USER_ID",
                            "USER_NAME",
                        ]
                    ],
                    $filter_user_type,
                    "",
                    ""
                );?>

            </td>
        </tr>

        <tr>
            <td><?=Loc::getMessage("ITHIVE_IPR_ATTEMPTS_STAT_ID")?>:</td>
            <td><input type="text" name="filter_id" value="<?echo htmlspecialcharsbx($filter_id)?>" size="47"></td>
        </tr>

        <tr>
            <td><?=Loc::getMessage("ITHIVE_IPR_ATTEMPTS_STAT_TEST")?>:</td>

            <td>
                <select name="filter_test_id" id="filter_test_id">
                    <option value=""><?echo Loc::getMessage("LEARNING_ALL")?></option>
                    <?
                    $l = CTest::GetList([], []);
                    while($l->ExtractFields("l_")):
                        ?><option value="<?echo $l_ID?>"<?if($filter_test_id==$l_ID)echo " selected"?>><?echo $l_NAME?></option><?
                    endwhile;
                    ?>
                </select>
                <input type="text" name="filter_test_name" id="filter_test_name" value="<?echo htmlspecialcharsbx($filter_test_name)?>"  size="25">
                <?
                ?>
                <?=SelectBoxFromArray(
                    "filter_test_type",
                    [
                        "reference" => [
                            Loc::getMessage("ITHIVE_IPR_ATTEMPTS_STAT_TEST_NAME"),
                            Loc::getMessage("ITHIVE_IPR_ATTEMPTS_STAT_TEST_LIST"),
                        ],
                        "reference_id" => [
                            "TEST_NAME",
                            "TEST_LIST",
                        ]
                    ],
                    $filter_test_type,
                );?>

            </td>
        </tr>


        <tr>
            <td><?=Loc::getMessage("ITHIVE_IPR_ATTEMPTS_STAT_DATE_START")?>:</td>
            <td><?echo CalendarPeriod("filter_date_start_from", htmlspecialcharsex($filter_date_start_from), "filter_date_start_to", htmlspecialcharsex($filter_date_start_to), "form1")?></td>
        </tr>


        <tr>
            <td><?=Loc::getMessage("ITHIVE_IPR_ATTEMPTS_STAT_DATE_END")?>:</td>
            <td><?echo CalendarPeriod("filter_date_end_from", htmlspecialcharsex($filter_date_end_from), "filter_date_end_to", htmlspecialcharsex($filter_date_end_to), "form1")?></td>
        </tr>

        <tr>
            <td><?=Loc::getMessage("ITHIVE_IPR_ATTEMPTS_STAT_TEST_COMPLETE")?>:</td>
            <td>
                <?
                $arr = ["reference"=>[Loc::getMessage("LEARNING_YES"), Loc::getMessage("LEARNING_NO")], "reference_id"=>["Y","N"]];
                echo SelectBoxFromArray("filter_completed", $arr, htmlspecialcharsex($filter_completed), Loc::getMessage('LEARNING_ALL'));
                ?>
            </td>
        </tr>

        <tr valign="top">
            <td><?=Loc::getMessage("ITHIVE_IPR_ATTEMPTS_STAT_STATUS")?>:</b></td>
            <td>
                <?
                $arr = [
                    "reference" =>array_values($arStatus),
                    "reference_id" => array_keys($arStatus),
                ];
                echo SelectBoxMFromArray("filter_status[]", $arr, $filter_status, "", false, "3");
                ?>
            </td>
        </tr>

        <tr>
            <td><?=Loc::getMessage("ITHIVE_IPR_ATTEMPTS_STAT_TEST_SCORE")?>:</td>
            <td nowrap>
                <input type="text" name="filter_score_from" size="10" value="<?echo htmlspecialcharsex($filter_score_from)?>">
                ...
                <input type="text" name="filter_score_to" size="10" value="<?echo htmlspecialcharsex($filter_score_to)?>">
            </td>
        </tr>

        <tr>
            <td><?=Loc::getMessage("ITHIVE_IPR_ATTEMPTS_STAT_TEST_SPEED")?>:</td>
            <td nowrap>
                <input type="text" name="filter_speed_from" size="10" value="<?echo htmlspecialcharsex($filter_speed_from)?>">
                ...
                <input type="text" name="filter_speed_to" size="10" value="<?echo htmlspecialcharsex($filter_speed_to)?>">
            </td>
        </tr>

        <tr>
            <td><?=Loc::getMessage("ITHIVE_IPR_ATTEMPTS_STAT_COURSE")?>:</td>


            <td>
                <select name="filter_course_id" id="filter_course_id">
                    <option value=""><?echo Loc::getMessage("LEARNING_ALL")?></option>
                    <?
                    $courses = CCourse::GetList([], []);
                    while($courses->ExtractFields("l_")):
                        ?><option value="<?echo $l_ID?>"<?if($filter_course_id==$l_ID)echo " selected"?>><?echo $l_NAME?></option><?
                    endwhile;
                    ?>
                </select>
                <input type="text" name="filter_course_name" id="filter_course_name" value="<?echo htmlspecialcharsbx($filter_course_name)?>"  size="25">
                <?
                ?>
                <?=SelectBoxFromArray(
                    "filter_course_type",
                    [
                        "reference" => [
                           Loc::getMessage("ITHIVE_IPR_ATTEMPTS_STAT_COURSE_NAME"),
                           Loc::getMessage("ITHIVE_IPR_ATTEMPTS_STAT_COURSE_LIST"),
                        ],
                        "reference_id" => [
                            "COURSE_NAME",
                            "COURSE_LIST"
                        ]
                    ],
                    $filter_course_type,
                    "",
                    ""
                );?>

            </td>
        </tr>

        <tr>
            <td><b><?=Loc::getMessage("ITHIVE_IPR_ATTEMPTS_STAT_MANAGER")?>:</b></td>
            <td>
                <input type="text" name="filter_manager" value="<?echo htmlspecialcharsbx($filter_manager)?>" size="25">
                <?
                ?>
                <?=SelectBoxFromArray(
                    "filter_manager_type",
                    [
                        "reference" => [
                            Loc::getMessage("ITHIVE_IPR_ATTEMPTS_STAT_USER_LOGIN"),
                            Loc::getMessage("ITHIVE_IPR_ATTEMPTS_STAT_USER_LAST_NAME"),
                            Loc::getMessage("ITHIVE_IPR_ATTEMPTS_STAT_ID"),
                            Loc::getMessage("ITHIVE_IPR_ATTEMPTS_STAT_USER_NAME")
                        ],
                        "reference_id" => [
                            "USER_LOGIN",
                            "USER_LAST_NAME",
                            "USER_ID",
                            "USER_NAME",
                        ]
                    ],
                    $filter_manager_type,
                    "",
                    ""
                );?>

            </td>
        </tr>

        <tr>
            <td><?=Loc::getMessage("ITHIVE_IPR_ATTEMPTS_STAT_TEST_MAX_SCORE")?>:</td>
            <td nowrap>
                <input type="text" name="filter_max_score_from" size="10" value="<?echo htmlspecialcharsex($filter_max_score_from)?>">
                ...
                <input type="text" name="filter_max_score_to" size="10" value="<?echo htmlspecialcharsex($filter_max_score_to)?>">
            </td>
        </tr>

        <tr>
            <td><?=Loc::getMessage("ITHIVE_IPR_ATTEMPTS_STAT_TEST_TIME2")?>:</td>
            <td nowrap>
                <input type="text" name="filter_test_time_from" size="10" value="<?echo htmlspecialcharsex($filter_test_time_from)?>">
                ...
                <input type="text" name="filter_test_time_to" size="10" value="<?echo htmlspecialcharsex($filter_test_time_to)?>">
            </td>
        </tr>

        <tr>
            <td><?=Loc::getMessage("ITHIVE_IPR_ATTEMPTS_STAT_TEST_PERCENT")?>:</td>
            <td nowrap>
                <input type="text" name="filter_percentage_result_from" size="10" value="<?echo htmlspecialcharsex($filter_percentage_result_from)?>">
                ...
                <input type="text" name="filter_percentage_result_to" size="10" value="<?echo htmlspecialcharsex($filter_percentage_result_to)?>">
            </td>
        </tr>

        <tr>
            <td><?=Loc::getMessage("ITHIVE_IPR_ATTEMPTS_STAT_DEPARTMENT")?>:</td>
            <td>
                <?=Loc::getMessage("ITHIVE_IPR_ATTEMPTS_STRUCTURE_LEVEL1")?>
                <select onchange="checkNextLevel(this.value, 2)" name="filter_structure_level1_id" id="filter_structure_level1_id">
                    <option value=""><?echo Loc::getMessage("ITHIVE_IPR_ATTEMPTS_ANY_STRUCTURE")?></option>
                    <?
                    $departmentStructure = CIntranetUtils::GetStructure();
                    foreach ($departmentStructure['DATA'] as $departmentData){
                        if ($departmentData['DEPTH_LEVEL'] == 2){
                            ?><option value="<?echo $departmentData['ID']?>"<?if($filter_structure_level1_id==$departmentData['ID'])echo " selected"?>><?echo $departmentData['NAME']?></option><?
                        }
                    }
                    ?>
                </select>

                <?=Loc::getMessage("ITHIVE_IPR_ATTEMPTS_STRUCTURE_LEVEL2")?>
                <select disabled name="filter_structure_level2_id" id="filter_structure_level2_id" onchange="checkNextLevel(this.value, 3)">
                    <option value=""><?echo Loc::getMessage("ITHIVE_IPR_ATTEMPTS_ANY_STRUCTURE")?></option>
                </select>

                <?=Loc::getMessage("ITHIVE_IPR_ATTEMPTS_STRUCTURE_LEVEL3")?>
                <select disabled name="filter_structure_level3_id" id="filter_structure_level3_id" onchange="checkNextLevel(this.value, 4)">
                    <option value=""><?echo Loc::getMessage("ITHIVE_IPR_ATTEMPTS_ANY_STRUCTURE")?></option>
                </select>

                <?=Loc::getMessage("ITHIVE_IPR_ATTEMPTS_STRUCTURE_LEVEL4")?>
                <select disabled name="filter_structure_level4_id" id="filter_structure_level4_id" onchange="checkNextLevel(this.value, 5)">
                    <option value=""><?echo Loc::getMessage("ITHIVE_IPR_ATTEMPTS_ANY_STRUCTURE")?></option>
                </select>

                <?=Loc::getMessage("ITHIVE_IPR_ATTEMPTS_STRUCTURE_LEVEL5")?>
                <select disabled name="filter_structure_level5_id" id="filter_structure_level5_id" onchange="checkNextLevel(this.value, 6)">
                    <option value=""><?echo Loc::getMessage("ITHIVE_IPR_ATTEMPTS_ANY_STRUCTURE")?></option>
                </select>

                <?=Loc::getMessage("ITHIVE_IPR_ATTEMPTS_STRUCTURE_LEVEL6")?>
                <select disabled name="filter_structure_level6_id" id="filter_structure_level6_id">
                    <option value=""><?echo Loc::getMessage("ITHIVE_IPR_ATTEMPTS_ANY_STRUCTURE")?></option>
                </select>
            </td>
        </tr>

        <? if (count($atttemptsUserFields) > 0): ?>
            <? foreach ($atttemptsUserFields as $value): ?>
                <tr valign="top">
                    <td><?=$value['NAME']?>:</td>
                    <td>
                    <? if ($value['TYPE'] === 'iblock_section'): ?>
                        <?
                        $arr = [
                            "reference" => array_values($value['VALUES']),
                            "reference_id" => array_keys($value['VALUES'])
                        ];

                        echo SelectBoxMFromArray("filter_attempts_userfields_".$value['ID']."[]", $arr, ${'filter_attempts_userfields_'.$value['ID']}, "", false, "5");
                        ?>
                    <? elseif (
                        $value['TYPE'] === 'date'
                        || $value['TYPE'] === 'datetime'
                    ):
                        ?>
                        <?= CalendarPeriod(
                            "filter_attempts_userfields_".$value['ID']."_from",
                            ${'filter_attempts_userfields_'.$value['ID'].'_from'},
                            "filter_attempts_userfields_".$value['ID']."_to",
                            ${'filter_attempts_userfields_'.$value['ID'].'_to'},
                            "form1"
                        );?>
                    <? elseif (
                        $value['TYPE'] === 'string'
                        || $value['TYPE'] === 'double'
                        || $value['TYPE'] === 'employee'
                    ): ?>
                        <input type="text" name="filter_attempts_userfields_<?=$value['ID']?>" value="<?echo htmlspecialcharsbx(${'filter_attempts_userfields_'.$value['ID']})?>" size="47">
                    <? elseif ($value['TYPE'] === 'enumeration'):
                        $arr = [
                            "reference" => array_values($value['VALUES']),
                            "reference_id" => array_keys($value['VALUES'])
                        ];

                        echo SelectBoxMFromArray("filter_attempts_userfields_".$value['ID']."[]", $arr, ${'filter_attempts_userfields_'.$value['ID']}, "", false, "5"); ?>
                    <? endif; ?>
                    </td>
                </tr>
            <? endforeach; ?>
        <? endif; ?>

        <?$filter->Buttons(["table_id"=>$sTableID, "url"=>$APPLICATION->GetCurPage(), "form"=>"form1"]);$filter->End();?>
    </form>


    <?$messages = Loc::loadLanguageFile(__FILE__);?>

    <script>
        BX.message(<?=CUtil::PhpToJSObject($messages)?>);

        function checkNextLevel(departmentId, nextLevel){
            if (departmentId > 0) {
                for (let i = nextLevel; i <= 6; i++) {
                    let strNextLevel = 'filter_structure_level' + i + '_id';
                    BX(strNextLevel).options.length = 0;
                }

                let post = {};
                post['id'] = departmentId;

                BX.ajax.post(
                    '/bitrix/tools/ithive.ipr/attempts_stat_ajax.php',
                    post,
                    function (data) {
                        data = JSON.parse(data);
                        let strNextLevel = 'filter_structure_level' + nextLevel + '_id';
                        BX(strNextLevel).options[0] = new Option(BX.message('ITHIVE_IPR_ATTEMPTS_ANY_STRUCTURE'), ' ');
                        for (let key in data){
                            BX(strNextLevel).options[BX(strNextLevel).options.length] = new Option(data[key], key);
                        }
                        BX(strNextLevel).removeAttribute('disabled');
                    });
            } else {
                for (let i = nextLevel; i <= 6; i++) {
                    let strNextLevel = 'filter_structure_level' + i + '_id';

                    BX(strNextLevel).options.length = 0;
                    BX(strNextLevel).options[0] = new Option(BX.message('ITHIVE_IPR_ATTEMPTS_ANY_STRUCTURE'), ' ');
                    BX(strNextLevel).setAttribute('disabled', 'disabled');
                }
            }
        }



        BX.ready(function(){

            //Init tag select for tests
            let testType = '<?=$filter_test_type?>';
            if (testType === ''){
                testType = document.getElementById("filter_test_type").value;
            }
            if (testType === "TEST_LIST"){
                let inputTestName = document.getElementById('filter_test_name');
                inputTestName.parentElement.style.display = "none";
            }
            if (testType === "TEST_NAME"){
                let inputTestId = document.getElementById('filter_test_id');
                inputTestId.parentElement.style.display = "none";
            }

            BX.bind(
                BX('filter_test_type'), 'change',
                function(){
                    let inputTestName = document.getElementById('filter_test_name');
                    let inputTestId = document.getElementById('filter_test_id');

                    if (this.value === "TEST_LIST"){
                        inputTestName.parentElement.style.display = "none";
                        inputTestId.parentElement.style.display = "block";
                    }
                    if (this.value === "TEST_NAME"){
                        inputTestName.parentElement.style.display = "block";
                        inputTestId.parentElement.style.display = "none";
                    }
                }
            );

            //Init tag select for course
            let courseType = '<?=$filter_course_type?>';
            if (courseType === ''){
                courseType = document.getElementById("filter_course_type").value;
            }
            if (courseType === "COURSE_LIST"){
                let inputCourseName = document.getElementById('filter_course_name');
                inputCourseName.parentElement.style.display = "none";
            }
            if (courseType === "COURSE_NAME"){
                let inputCourseId = document.getElementById('filter_course_id');
                inputCourseId.parentElement.style.display = "none";
            }

            BX.bind(
                BX('filter_course_type'), 'change',
                function(){
                    let inputCourseName = document.getElementById('filter_course_name');
                    let inputCourseId = document.getElementById('filter_course_id');

                    if (this.value === "COURSE_LIST"){
                        inputCourseName.parentElement.style.display = "none";
                        inputCourseId.parentElement.style.display = "block";
                    }
                    if (this.value === "COURSE_NAME"){
                        inputCourseName.parentElement.style.display = "block";
                        inputCourseId.parentElement.style.display = "none";
                    }
                }
            );

        });
    </script>

<?$lAdmin->DisplayList();?>

<?require($_SERVER["DOCUMENT_ROOT"].BX_ROOT."/modules/main/include/epilog_admin.php");?>