<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

use \Bitrix\Main\Page\Asset;
use \Bitrix\Main\Loader;
use \Bitrix\Main\Config\Option;
use \Bitrix\Main\UserTable;
use \Bitrix\Main\Entity\Query;
use \Bitrix\Iblock\Model\Section;
use \Bitrix\Main\UserFieldTable;

Asset::getInstance()->addJs('https://code.jquery.com/jquery-1.12.4.js');
Asset::getInstance()->addJs($this->GetPath() . '/js/chosen.jquery.min.js');
Asset::getInstance()->addJs($this->GetPath() . '/js/datatables.min.js');
Asset::getInstance()->addCss($this->GetPath() . '/css/datatables.css');
Asset::getInstance()->addCss($this->GetPath() . '/js/chosen.css');

$requiredModules = array('learning', 'main');

foreach ($requiredModules as $requiredModule) {
    if (!Loader::includeModule($requiredModule)) {
        ShowError(GetMessage("F_NO_MODULE"));
        return 0;
    }
}

global $USER, $APPLICATION;

$arTestAttemptFilter = ['STATUS' => 'F'];
$arCourseFilter = ['=UF_IS_TP' => 0, '=UF_HIDE_LL_TBL' => 0];
$arDepFilter = ['IBLOCK_ID' => Option::get('intranet', 'iblock_structure'), 'UF_ACT_LL_TBL' => 1];
$arUsersFilter = ['!UF_DEPARTMENT' => false, 'ACTIVE' => 'Y'];
$arUserHeadDeps = [];
$userId = $USER->GetID();

$arStructure = CIntranetUtils::GetStructure();

foreach ($arStructure['DATA'] as $arDep) {
    if (count($arDep['EMPLOYEES']) > 0 && in_array($userId, $arDep['EMPLOYEES'])) {
        $arDeps[] = $arDep['ID'];
    }
}

if (!$USER->IsAdmin() && !in_array($arParams['HEAD_DEP_ID'], $arDeps) && !in_array($arParams['USER_GROUP_ID'], $USER->GetUserGroupArray())) {
    //определяем подразделения пользователя и устанавливаем фильтр подразделений по id подразделения пользователя
    $arDepFilter['ID'] = $arDeps;

    $arSubDeps = CIntranetUtils::GetSubordinateDepartments($userId, true);

    if (count($arSubDeps) > 0) {
        foreach ($arSubDeps as $arSubDepId) {
            if (in_array($arSubDepId, $arDeps)) {
                $arUserHeadDeps[] = $arSubDepId;
            }
        }
        $arDepFilter['ID'] = $arSubDeps;
    }

    if (empty($arUserHeadDeps)) {
        $arUsersFilter['ID'] = $userId;
    }

}
//set filter
if (!empty($_GET['filter_submit']) && $_GET['filter_submit'] === 'y') {
    if (!empty($_GET['department']))
        $arDepFilter['ID'] = intval($_GET['department']);
    if (!empty($_GET['user']))
        $arUsersFilter['ID'] = intval($_GET['user']);
    if (!empty($_GET['work_position']))
        $arUsersFilter['WORK_POSITION'] = $_GET['work_position'];
    if (!empty($_GET['date'])) {
        if (!empty($_GET['date']['from']) && empty($_GET['date']['to']))
            $arTestAttemptFilter['>=DATE_END'] = $_GET['date']['from'];
        if (empty($_GET['date']['from']) && !empty($_GET['date']['to']))
            $arTestAttemptFilter['<=DATE_END'] = $_GET['date']['to'];
        if (!empty($_GET['date']['from']) && !empty($_GET['date']['to'])) {
            $arTestAttemptFilter['>=DATE_END'] = $_GET['date']['from'];
            $arTestAttemptFilter['<=DATE_END'] = $_GET['date']['to'];
        }

    }
}

$template = '';
$ajaxParams = '';

if (isset($_REQUEST['ACTION']) && $_REQUEST['ACTION'] === 'GET_USERS') {
    $APPLICATION->RestartBuffer();
    $template = 'ajax';
    $ajaxParams = [$_REQUEST['DEP'], $_REQUEST['PAGE']];
}
$usersForSelector = [];
$users = [];
$deps = [];

//Выборка пользователей
$resFUser = UserTable::getList([
    "select" => ['ID', 'NAME', 'LAST_NAME', 'WORK_POSITION', 'UF_DEPARTMENT'],
    "filter" => ['!UF_DEPARTMENT' => false, 'ACTIVE' => 'Y'],
]);

while ($arUser = $resFUser->Fetch()) {
    $users[] = $arUser;
    $arResult['FILTER']['USERS'][$arUser['ID']] = $arUser;
    if (empty($arResult['FILTER']['WORK_POSITION'])) $arResult['FILTER']['WORK_POSITION'] = array();
    if ($arUser['WORK_POSITION'] && !in_array($arUser['WORK_POSITION'], $arResult['FILTER']['WORK_POSITION']))
        $arResult['FILTER']['WORK_POSITION'][] = $arUser['WORK_POSITION'];
}

//выборка структуры
$query = new Query(Section::compileEntityByIblock((int)$arDepFilter['IBLOCK_ID']));
$query
    ->setOrder(["left_margin" => "asc"])
    ->setFilter(['IBLOCK_ID' => $arDepFilter['IBLOCK_ID'], 'UF_ACT_LL_TBL' => 1])
    ->setSelect(['ID', 'NAME', 'DEPTH_LEVEL', 'UF_HEAD', 'UF_POS_LL_TBL']);

$resDep = $query->exec();

while ($arDep = $resDep->Fetch()) {
    $deps[] = $arDep;
    $arResult['FILTER']['DEPARTMENT'][$arDep['ID']]['NAME'] = $arDep['NAME'];
    $arResult['FILTER']['DEPARTMENT'][$arDep['ID']]['ID'] = $arDep['ID'];
}

foreach ($deps as $arDep) {
    if (isset($arDepFilter['ID'])) {
        if (is_array($arDepFilter['ID'])) {
            if (!in_array($arDep['ID'], $arDepFilter['ID'])) {
                continue;
            }
        } else {
            if ($arDepFilter['ID'] != $arDep['ID']) {
                continue;
            }
        }
    }

    $arResult['DEPARTMENT'][$arDep['ID']]['NAME'] = $arDep['NAME'];
    $arResult['DEPARTMENT'][$arDep['ID']]['ID'] = $arDep['ID'];
    $arResult['DEPARTMENT'][$arDep['ID']]['DEPTH_LEVEL'] = --$arDep['DEPTH_LEVEL'];
    $arResult['DEPARTMENT'][$arDep['ID']]['UF_HEAD'] = $arDep['UF_HEAD'];
    if(is_array(unserialize($arDep['UF_POS_LL_TBL']))){
        $arResult['DEPARTMENT'][$arDep['ID']]['POSITIONS'] = array_filter(unserialize($arDep['UF_POS_LL_TBL']));
    }
}

foreach ($users as $arUser) {
    if (isset($arUsersFilter['ID'])) {
        if ($arUser['ID'] != $arUsersFilter['ID']) {
            continue;
        }
    }

    if (isset($arUsersFilter['WORK_POSITION'])) {
        if ($arUser['WORK_POSITION'] !== $arUsersFilter['WORK_POSITION']) {
            continue;
        }
    }

    $arResult['USERS'][$arUser['ID']]['NAME'] = $arUser['NAME'];
    $arResult['USERS'][$arUser['ID']]['LAST_NAME'] = $arUser['LAST_NAME'];
    $arResult['USERS'][$arUser['ID']]['WORK_POSITION'] = $arUser['WORK_POSITION'];

    if (!empty($arUser['UF_DEPARTMENT'])) {

        foreach ($arUser['UF_DEPARTMENT'] as $depId) {

            if (!empty($arResult['DEPARTMENT'][$depId])) {
                /**
                 * добавляем в подразделение пользователей у которых должность совпадает с должностями указанными как разрешённые в подразделении
                 * или
                 * если в подразделении не указаны должности, то добавляем всех пользователей в это подразделение
                 */
                if (isset($arUser['WORK_POSITION']) && isset($arResult['DEPARTMENT'][$depId]['POSITIONS']) && in_array(strtolower($arUser['WORK_POSITION']), $arResult['DEPARTMENT'][$depId]['POSITIONS']) || empty($arResult['DEPARTMENT'][$depId]['POSITIONS'])) {
                    $arResult['DEPARTMENT'][$depId]['USERS'][] = $arUser['ID'];
                    $usersForSelector[] = $arUser['ID'];
                }
            }

        }

    }
}

if (is_array($arResult['DEPARTMENT'])) {
    foreach ($arResult['DEPARTMENT'] as $depId => $arDep) {
        if (empty($arDep['USERS']))
            unset($arResult['DEPARTMENT'][$depId]);
    }
}
//выборка тестов
$resTest = CTest::GetList(array("ID" => "ASC"));
while ($arTest = $resTest->Fetch()) {
    $arResult['TESTS'][$arTest['COURSE_ID']][] = $arTest;
}

//выборка результатов тестов
if (!empty($usersForSelector)){
    $arTestAttemptFilter["STUDENT_ID"] = $usersForSelector;
    $resGradeBook = CTestAttempt::GetList(array('DATE_END' => 'desc'), $arTestAttemptFilter);
    while ($arGradeBook = $resGradeBook->Fetch()) {
        $arGradeBook['DATE_END'] = (new DateTime($arGradeBook['DATE_END']))->format('d.m.Y');
        if (!empty($arResult['GRADE_BOOK'][$arGradeBook['STUDENT_ID']][$arGradeBook['TEST_ID']])) {
            if ($arGradeBook['DATE_END'] > $arResult['GRADE_BOOK'][$arGradeBook['STUDENT_ID']][$arGradeBook['TEST_ID']]['DATE_END']) {
                $arResult['GRADE_BOOK'][$arGradeBook['STUDENT_ID']][$arGradeBook['TEST_ID']]['DATE_END'] = $arGradeBook['DATE_END'];
            } else {
                continue;
            }
        } else {
            $arResult['GRADE_BOOK'][$arGradeBook['STUDENT_ID']][$arGradeBook['TEST_ID']] = $arGradeBook;
        }

    }
}

//выборка курсов
$resLC = CCourse::GetList(array("ID" => "ASC"), $arCourseFilter, false);
while ($arCourse = $resLC->Fetch()) {
    //собираем курсы с наличием тестов
    if (!empty($arResult['TESTS'][$arCourse['COURSE_ID']])) {
        $arCourse['TESTS'] = $arResult['TESTS'][$arCourse['COURSE_ID']];
        $arResult['COURSES'][] = $arCourse;
    }
}
//собираем информацию по кол-ву сданных тестов
if (is_array($arResult['DEPARTMENT'])) {
    foreach ($arResult['DEPARTMENT'] as $depId => $arDep) {
        foreach ($arResult['COURSES'] as $arCourse) {
            foreach ($arCourse['TESTS'] as $arTest) {
                $arResult['DEPARTMENT'][$depId]['TEST_RESULT'][$arTest['ID']]['TEST_COMPLETED'] = 0;
                $arResult['DEPARTMENT'][$depId]['TEST_RESULT'][$arTest['ID']]['TEST_PASSED'] = 0;
                foreach ($arDep['USERS'] as $userId) {
                    if (!empty($arResult['GRADE_BOOK'][$userId][$arTest['ID']])) {
                        $arResult['SUM_INFO'][$arTest['ID']]['USERS']++;
                        $arResult['DEPARTMENT'][$depId]['TEST_RESULT'][$arTest['ID']]['TEST_PASSED']++;
                        if ($arResult['GRADE_BOOK'][$userId][$arTest['ID']]['COMPLETED'] === 'Y') {
                            $arResult['DEPARTMENT'][$depId]['TEST_RESULT'][$arTest['ID']]['TEST_COMPLETED']++;
                            $arResult['SUM_INFO'][$arTest['ID']]['TEST_COMPLETED']++;
                        }
                    }
                }
            }
        }
    }
}
if (is_array($arResult['SUM_INFO'])) {
    foreach ($arResult['SUM_INFO'] as $testId => $arTest) {
        if (empty($arTest['TEST_COMPLETED']))
            $arResult['SUM_INFO'][$testId]['TEST_COMPLETED'] = 0;
    }
}

$this->IncludeComponentTemplate($template);

if (isset($_REQUEST['ACTION']) && $_REQUEST['ACTION'] === 'GET_USERS') {
    die();
}
