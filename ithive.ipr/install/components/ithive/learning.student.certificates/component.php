<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();

use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Web\Json;
use IPR\CourcesRatingTable;
use IPR\Controller\LearningLanding;

\Bitrix\Main\Loader::includeModule("intranet");
global $USER;

//Authorized?
if (!$USER->IsAuthorized())
{
    $APPLICATION->AuthForm(GetMessage("LEARNING_NO_AUTHORIZE"), false, false, "N", false);
    return;
}

//Module
if (!CModule::IncludeModule("learning"))
{
    ShowError(GetMessage("LEARNING_MODULE_NOT_FOUND"));
    return;
}

$date = new \DateTime();
$date->modify('-1 month');

//Params
$arParams["TESTS_LIST_TEMPLATE"] =
    (
    strlen($arParams["TESTS_LIST_TEMPLATE"]) > 0 ?
        htmlspecialcharsbx($arParams["TESTS_LIST_TEMPLATE"]) :
        "course/test_list.php?COURSE_ID=#COURSE_ID#"
    );

$arParams["COURSE_DETAIL_TEMPLATE"] =
    (
    strlen($arParams["COURSE_DETAIL_TEMPLATE"]) > 0 ?
        htmlspecialcharsbx($arParams["COURSE_DETAIL_TEMPLATE"]):
        "course/index.php?COURSE_ID=#COURSE_ID#"
    );


$arResult = [
    "COURSES" => [],
    "CERTIFICATES" => [],
];


//Certificates
$rsCertificate = CCertification::GetList(
    ["ID"=>"DESC"],
    [
        "STUDENT_ID"=>intval($USER->GetID()),
        "ACTIVE" => "Y"
    ]
);

$arResult['USER_ID'] = $USER->GetID();

while ($arCertificate = $rsCertificate->GetNext())
    $arResult["CERTIFICATES"][$arCertificate["COURSE_ID"]] = $arCertificate;

$arFilter = [
    "ACTIVE" => "Y",
    "ACTIVE_DATE" => "Y",
    "SITE_ID" => LANG
];

global $itemsFilter;
$itemsFilter = [];
$filterOption = new Bitrix\Main\UI\Filter\Options("ithive_learning");
$itemsFilter = $filterOption->getFilter();

foreach ($itemsFilter as $key => $arFilterVal) {
    switch ($key) {
        case "FIND":
            CModule::IncludeModule('search');
            $obSearch = new \CSearch;
            $obSearch->SetOptions([
                'ERROR_ON_EMPTY_STEM' => false,
            ]);
            $arSearch = [
                'QUERY' => $arFilterVal,
                'SITE_ID' => SITE_ID,
                'MODULE_ID' => "learning",
                'PARAM2' => ''
            ];

            $obSearch->Search($arSearch);

            if (!$obSearch->selectedRowsCount()) {
                $obSearch->Search($arSearch, [], ['STEMMING' => false]);
            }

            $pattern = '~\[[^]]+]~';
            $replace = '';

            $count = 0;
            while ($row = $obSearch->fetch()) {
                $arFilter["LESSON_ID"][] = explode("_",$row['ITEM_ID'])[1];
            }

            unset($itemsFilter[$key]);
            break;
        case "STATUS":
            $iblockActionId = \CIBlock::GetList([], ["CODE" => "ipr_actions"])->Fetch()["ID"];
            $property_enums = \CIBlockPropertyEnum::GetList([], ["IBLOCK_ID" => $iblockActionId, "CODE" => "TYPE"]);
            while($enum_fields = $property_enums->GetNext())
            {
                $arProp[$enum_fields['XML_ID']] = $enum_fields['ID'];
            }
            if ($arFilterVal == "started") {
                $dbActIprs = \CIBlockElement::GetList([], ["IBLOCK_CODE" => "ipr_actions", "PROPERTY_TYPE" => $arProp["course"], "PROPERTY_USER" => $USER->GetId(), "PROPERTY_DATE_CLOSED" => false]);
                while ($dbActIpr = $dbActIprs->GetNextElement()) {
                    $arActIpr = $dbActIpr->GetFields();
                    $arActIpr["PROPERTIES"] = $dbActIpr->GetProperties();
                    $arFilter["LESSON_ID"][] = $arActIpr["PROPERTIES"]['ACT_ID']['VALUE'];
                }
                if (empty($arFilter["LESSON_ID"])) $arFilter["LESSON_ID"] = false;
            } elseif ($arFilterVal == "closed") {
                $arFilter["LESSON_ID"] = array_keys($arResult["CERTIFICATES"]);
                if (empty($arFilter["LESSON_ID"])) $arFilter["LESSON_ID"] = false;
            }
            break;
        case "OB":
            $arFilter["LESSON_ID"] = array_keys(\IPR\Competency::GetReqCourseList($arFilterVal));
            if (empty($arFilter["LESSON_ID"])) $arFilter["LESSON_ID"] = false;
            break;
        case "NAME":
            $arFilter["?NAME"] = $arFilterVal;
            break;
        case "TAGS":
            $arFilter["%UF_ITHIVE_IPR_COURSE_TAGS"] = $arFilterVal;
            break;
        case "REK":
            $arFilter["LESSON_ID"] = array_keys(\IPR\Competency::GetRecomCourseList($arFilterVal));
            if (empty($arFilter["LESSON_ID"])) $arFilter["LESSON_ID"] = false;
            break;
        case "CATEGORY":
            $resLessonsCategory = CLearnLesson::GetList([], ["UF_CATEGORY" => $arFilterVal], ["LESSON_ID", "UF_CATEGORY"]);
            $arLessonsId = [];
            while ($lesson = $resLessonsCategory->fetch()) {
                $arLessonsId[] = $lesson["LESSON_ID"];
            }
            if ($arFilter["LESSON_ID"] !== false){
                array_unique($arLessonsId);
                if (empty($arFilter["LESSON_ID"])){
                    $arFilter["LESSON_ID"] = $arLessonsId;
                } else {
                    $arFilter["LESSON_ID"] = array_intersect($arFilter["LESSON_ID"], $arLessonsId);
                }
            }
            if (empty($arFilter["LESSON_ID"])) $arFilter["LESSON_ID"] = false;
            break;
        case "DIVISION":
            $resLessonsCategory = CLearnLesson::GetList([], ["UF_IPR_DIVISION_EXT" => $arFilterVal], ["LESSON_ID", "UF_IPR_DIVISION_EXT"]);
            $arLessonsId = [];
            while ($lesson = $resLessonsCategory->fetch()) {
                $arLessonsId[] = $lesson["LESSON_ID"];
            }
            if ($arFilter["LESSON_ID"] !== false){
                array_unique($arLessonsId);
                if (empty($arFilter["LESSON_ID"])){
                    $arFilter["LESSON_ID"] = $arLessonsId;
                } else {
                    $arFilter["LESSON_ID"] = array_intersect($arFilter["LESSON_ID"], $arLessonsId);
                }
            }
            if (empty($arFilter["LESSON_ID"])) $arFilter["LESSON_ID"] = false;
            break;
        case "POSITIONS_GROUPS":
            $resLessonsCategory = CLearnLesson::GetList([], ["UF_ITHIVE_POSITIONS_GROUPS_EXT" => $arFilterVal], ["LESSON_ID", "UF_ITHIVE_POSITIONS_GROUPS_EXT"]);
            $arLessonsId = [];
            while ($lesson = $resLessonsCategory->fetch()) {
                $arLessonsId[] = $lesson["LESSON_ID"];
            }
            if ($arFilter["LESSON_ID"] !== false){
                array_unique($arLessonsId);
                if (empty($arFilter["LESSON_ID"])){
                    $arFilter["LESSON_ID"] = $arLessonsId;
                } else {
                    $arFilter["LESSON_ID"] = array_intersect($arFilter["LESSON_ID"], $arLessonsId);
                }
            }
            if (empty($arFilter["LESSON_ID"])) $arFilter["LESSON_ID"] = false;
            break;
        case "PRESET_ID":
        case "FILTER_ID":
        case "FILTER_APPLIED":
            unset($itemsFilter[$key]);
            break;
    }
}

//Update index of array $arFilter["LESSON_ID"] (from 0)
if (isset($arFilter["LESSON_ID"]) && !empty($arFilter["LESSON_ID"])){
    $arLesson = [];
    foreach ($arFilter["LESSON_ID"] as $lessonId){
        $arLesson[] = $lessonId;
    }
    $arFilter["LESSON_ID"] = $arLesson;
}

#region User options
$categoryName = 'ithive.ipr';
$optionName = 'public_courses_list_sort_'.$arResult['USER_ID'];
$currentOption = CUserOptions::GetOption(
    $categoryName,
    $optionName
);
$sortFrom = '';
if ($currentOption)
{
    $currentOption = Json::decode($currentOption);
}
if($currentOption['SORT_BY'])
{
    if(isset($_GET['SORT_BY']))
    {
        if ($_GET['SORT_BY'] !== $currentOption['SORT_BY'])
        {
            CUserOptions::SetOption(
                $categoryName,
                $optionName,
                Json::encode(['SORT_BY' => $_GET['SORT_BY']]),
                false,
                $arResult['USER_ID']
            );
            $sortFrom = $_GET['SORT_BY'];
        } else {
            $sortFrom = $currentOption['SORT_BY'];
        }
    } else {
        $sortFrom = $currentOption['SORT_BY'];
    }
} else {
    $sortFrom = $_GET['SORT_BY'] ?? 'DEFAULT';
    CUserOptions::SetOption(
        $categoryName,
        $optionName,
        Json::encode(['SORT_BY' => $sortFrom]),
        false,
        $arResult['USER_ID']
    );
}
#endregion

#region Get ratting for courses
$rattingList = [];
if ($sortFrom !== 'DEFAULT')
{
    $res = CourcesRatingTable::getList([
        'select' => [
            'COURSE_ID',
            'SCORE',
        ],
        'order' => [
            'COURSE_ID' => 'ASC'
        ]
    ]);
    while ($row = $res->fetch())
    {
        $rattingList[$row['COURSE_ID']]['USERS'][] = $row['SCORE'];
    }
    foreach ($rattingList as $courseId => $rattingCourseData)
    {
        $rattingList[$courseId]['RATING_COUNT'] = count($rattingCourseData['USERS']);
        $rattingList[$courseId]['RATING_AVERAGE'] = round((array_sum($rattingCourseData['USERS'])/$rattingList[$courseId]['RATING_COUNT']),2);
        unset($rattingList[$courseId]['USERS']);
    }
}
$arResult['SORT_BY'] = $sortFrom;
#endregion

//Courses
$arSelect = [
    'LESSON_ID',
    'SITE_ID',
    'WAS_CHAPTER_ID',
    'KEYWORDS',
    'CHILDS_CNT',
    'IS_CHILDS',
    'SORT',
    'TIMESTAMP_X',
    'DATE_CREATE',
    'CREATED_USER_NAME',
    'CREATED_BY',
    'ACTIVE',
    'NAME',
    'PREVIEW_PICTURE',
    'PREVIEW_TEXT',
    'PREVIEW_TEXT_TYPE',
    'DETAIL_TEXT',
    'DETAIL_PICTURE',
    'DETAIL_TEXT_TYPE',
    'LAUNCH',
    'CODE',
    'ACTIVE_FROM',
    'ACTIVE_TO',
    'RATING',
    'RATING_TYPE',
    'SCORM',
    'LINKED_LESSON_ID',
    'COURSE_ID',
    'COURSE_SORT',
    'UF_IPR_DATE_CREATE'
];
$rsCourse = CLearnLesson::GetList(
    ['SORT' => 'ASC'],
    $arFilter,
    $arSelect
);

$pageSizes = [20, 50,100];
if (isset($_REQUEST['PAGE_SIZE']) && (int) $_REQUEST['PAGE_SIZE'] > 0) {
    $pageSize = (int) $_REQUEST['PAGE_SIZE'];
    CUserOptions::SetOption('crm.navigation', 'onlinecourses', $pageSize, false, $arResult['USER_ID']);
} else {
    $pageSize = CUserOptions::GetOption('crm.navigation', 'onlinecourses', $pageSizes[0], $arResult['USER_ID']);
}

if ($pageSize < $pageSizes[0]) {
    $pageSize = $pageSizes[0];
}

$nav = new \Bitrix\Main\UI\PageNavigation('onlinecourses');
$nav->allowAllRecords(false)
    ->setPageSize($pageSize)
    ->setPageSizes($pageSizes)
    ->initFromUri();

$nav->setRecordCount($rsCourse->SelectedRowsCount());

$pageNum = $_REQUEST['PAGE_NUM'] ?: 1;

$nav->setCurrentPage($pageNum);

$arResult['NAV'] = $nav;
$arResult['PAGE_SIZE'] = $nav->getPageSize();



while ($arCourse = $rsCourse->fetch())
{
    $isLandingCourse = LearningLanding::isLandingCourse($arCourse["COURSE_ID"]);

    //Test list Url
    $arCourse["TESTS_LIST_URL"] = CComponentEngine::MakePathFromTemplate($arParams["TESTS_LIST_TEMPLATE"],["COURSE_ID" => $arCourse["COURSE_ID"]]);
    //Course Url
    $arCourse["COURSE_DETAIL_URL"] = CComponentEngine::MakePathFromTemplate((($arParams['SEF_MODE'] == 'Y' && $isLandingCourse)?$arParams["SEF_URL_TEMPLATES"]["course"]:$arParams["COURSE_DETAIL_TEMPLATE"]), ["COURSE_ID" => $arCourse["COURSE_ID"]]);

    $arCourse["COMPLETED"] = (array_key_exists($arCourse["COURSE_ID"], $arResult["CERTIFICATES"]));

    if (!$arCourse["COMPLETED"])
    {
        $testsCount = CTest::GetCount(["COURSE_ID"=>$arCourse["COURSE_ID"], "ACTIVE" => "Y", 'CHECK_PERMISSIONS' => 'N']);
        $arCourse["TEST_COUNT"] = $testsCount;
        $arCourse["NO_TESTS"] = ($testsCount == 0);

        // count lessons
        $lessons = CLearnLesson::GetTree($arCourse['LESSON_ID'])->GetTreeAsList();
        $chapterCount = 0;
        $lessonsCount = 0;

        if (!empty($lessons)) {
            foreach ($lessons as $lesson) {
                if ($lesson['CHILDS_CNT']) {
                    ++$chapterCount;
                } else {
                    ++$lessonsCount;
                }
            }
        }

        $arCourse["CHAPTER_COUNT"] = $chapterCount;
        $arCourse["LESSON_COUNT"] = $lessonsCount;
    }

    // Resolve links "?COURSE_ID={SELF}". Don't relay on it, this behaviour
    // can be changed in future without any notifications.
    if (isset($arCourse['DETAIL_TEXT']))
    {
        $arCourse['DETAIL_TEXT'] = CLearnHelper::PatchLessonContentLinks(
            $arCourse['DETAIL_TEXT'],
            $arCourse['COURSE_ID']
        );
    }

    if (isset($arCourse['PREVIEW_TEXT']))
    {
        $arCourse['PREVIEW_TEXT'] = CLearnHelper::PatchLessonContentLinks(
            $arCourse['PREVIEW_TEXT'],
            $arCourse['COURSE_ID']
        );
    }

    $dateCreate = new DateTime($arCourse['UF_IPR_DATE_CREATE']);
    if ($dateCreate >= $date) {
        $arCourse['NEW'] = "Y";
    }

    if (array_key_exists($arCourse['COURSE_ID'], $rattingList))
    {
        $arCourse['RATING_COUNT'] = $rattingList[$arCourse['COURSE_ID']]['RATING_COUNT'];
        $arCourse['RATING_AVERAGE'] = $rattingList[$arCourse['COURSE_ID']]['RATING_AVERAGE'];
    } else {
        $arCourse['RATING_COUNT'] = 0;
        $arCourse['RATING_AVERAGE'] = 0;
    }

    $arResult["COURSES"][] = $arCourse;
}

#region Sort
switch ($sortFrom)
{
    case 'ASSESSMENT_DESC':
        usort($arResult["COURSES"], function ($a, $b){
            return ($a['RATING_COUNT'] <=> $b['RATING_COUNT']);
        });
        $arResult["COURSES"] = array_reverse($arResult["COURSES"]);
        break;
    case 'ASSESSMENT_ASC':
        usort($arResult["COURSES"], function ($a, $b){
            return ($a['RATING_COUNT'] <=> $b['RATING_COUNT']);
        });
        break;
    case 'RATTING_DESC':
        usort($arResult["COURSES"], function ($a, $b){
            return ($a['RATING_AVERAGE'] <=> $b['RATING_AVERAGE']);
        });
        $arResult["COURSES"] = array_reverse($arResult["COURSES"]);
        break;
    case 'RATTING_ASC':
        usort($arResult["COURSES"], function ($a, $b){
            return ($a['RATING_AVERAGE'] <=> $b['RATING_AVERAGE']);
        });
        break;
}

$arResult["COURSES"] = array_slice($arResult["COURSES"], $nav->getLimit() * ($pageNum - 1), $nav->getLimit());
#endregion

unset($arCertificate);
unset($arCourse);

$arResult['FILTER_DATA']["NAME"] = [
    "id" => "NAME",
    "name" => Loc::getmessage("LEARNING_CERTIFICATES_FILTER_NAME"),
    "type" => "string",
    "default" => true,
];

$iblockComp = \CIBlock::GetList([], ["ID" => \Bitrix\Main\Config\Option::get("ithive.ipr", "ipr_iblock_competenties")])->Fetch();
$arSort = ["SORT" => "ASC"];
$arFilter = [
    "IBLOCK_ID" => $iblockComp['ID'],
    "ACTIVE_DATE" => "Y",
    "ACTIVE" => "Y",
];
$arSelect = ['ID', 'NAME'];

$arCompetenties = [];
$elementRes = CIBlockElement::GetList($arSort, $arFilter, false, false, $arSelect);
while ($arRes = $elementRes->GetNext()) {
    $arCompetenties[$arRes['ID']] =  $arRes['NAME'];
}

$arResult['FILTER_DATA']["OB"] = [
    "id" => "OB",
    "name" => Loc::getmessage("LEARNING_CERTIFICATES_FILTER_OB"),
    "type" => "list",
    "params" => ["multiple" => "Y"],
    "default" => true,
    "items" => $arCompetenties
];

$arResult['FILTER_DATA']["REK"] = [
    "id" => "REK",
    "name" => Loc::getmessage("LEARNING_CERTIFICATES_FILTER_REK"),
    "type" => "list",
    "params" => ["multiple" => "Y"],
    "default" => true,
    "items" => $arCompetenties
];

$userFieldCategoryId = CUserTypeEntity::GetList([], ["ENTITY_ID" => "LEARNING_LESSONS", "FIELD_NAME" => "UF_CATEGORY"])->fetch()["ID"];
$categories = CUserFieldEnum::GetList([], ["USER_FIELD_ID" => $userFieldCategoryId]);
$arCategories = [];

while ($category = $categories->Fetch()) {
    $arCategories[$category["ID"]] = $category["VALUE"];
}

$arResult['FILTER_DATA']["CATEGORY"] = [
    "id" => "CATEGORY",
    "name" => Loc::getmessage("LEARNING_CERTIFICATES_FILTER_CATEGORY"),
    "type" => "list",
    "params" => ["multiple" => "Y"],
    "default" => true,
    "items" => $arCategories
];


$arDivisions = [];
$iblockDivisions = \CIBlock::GetList([], ["TYPE" => "lists", "CODE" => "ipr_divisions"])->Fetch();
$resDivisions = CIBlockElement::GetList($arSort, ["IBLOCK_ID" => $iblockDivisions['ID'], "ACTIVE" => "Y"], false, false, ["ID", "NAME"]);

while($division = $resDivisions->fetch()){
    $arDivisions[$division["ID"]] = $division["NAME"];
}

$arResult['FILTER_DATA']["DIVISION"] = [
    "id" => "DIVISION",
    "name" => Loc::getmessage("LEARNING_CERTIFICATES_FILTER_DIVISION"),
    "type" => "list",
    "params" => ["multiple" => "Y"],
    "default" => true,
    "items" => $arDivisions
];

$arPositionsGroups = [];
$iblockPositionsGroups = \CIBlock::GetList([], ["TYPE" => "lists", "CODE" => "ithive_positions_groups"])->Fetch();
$resPositionsGroups = CIBlockElement::GetList($arSort, ["IBLOCK_ID" => $iblockPositionsGroups['ID'], "ACTIVE" => "Y"], false, false, ["ID", "NAME"]);

while($positionGroup = $resPositionsGroups->fetch()){
    $arPositionsGroups[$positionGroup["ID"]] = $positionGroup["NAME"];
}

$arResult['FILTER_DATA']["POSITIONS_GROUPS"] = array(
    "id" => "POSITIONS_GROUPS",
    "name" => Loc::getmessage("LEARNING_CERTIFICATES_FILTER_POSITIONS_GROUPS"),
    "type" => "list",
    "params" => ["multiple" => "Y"],
    "default" => true,
    "items" => $arPositionsGroups
);

$arResult['FILTER_DATA']["STATUS"] = [
    "id" => "STATUS",
    "name" => Loc::getmessage("LEARNING_CERTIFICATES_FILTER_STATUS"),
    "type" => "list",
    "params" => ["multiple" => "N"],
    "default" => true,
    "items" => [
        "started" => Loc::getmessage("LEARNING_CERTIFICATES_FILTER_STATUS_STARTED"),
        "closed" => Loc::getmessage("LEARNING_CERTIFICATES_FILTER_STATUS_CLOSED"),
    ]
];

$arResult['FILTER_DATA']["TAGS"] = [
    "id" => "TAGS",
    "name" => Loc::getmessage("LEARNING_CERTIFICATES_FILTER_TAGS"),
    "type" => "string",
    "params" => ["multiple" => "N"],
    "default" => false,
];

//Set Title
$arParams["SET_TITLE"] = ($arParams["SET_TITLE"] == "N" ? "N" : "Y" );
if ($arParams["SET_TITLE"] == "Y")
    $APPLICATION->SetTitle(GetMessage("LEARNING_CERTIFICATES_TITLE"));

$irpList = \IPR\Element::GetUserList($arResult['USER_ID']);
$arResult['IPR_ACTIONS_IDS'] = [];
$arResult['IPR_ID'] = 0;
if ($irpList['ID'] > 0) {
    $arResult['IPR_ID'] = $irpList['ID'];
    $arResult['IPR_ACTIONS_IDS'] = \IPR\Element::GetActionsRealIDList($irpList['ID']);
}

$this->IncludeComponentTemplate();
