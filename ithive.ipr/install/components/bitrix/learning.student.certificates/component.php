<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();

use \Bitrix\Main\Localization\Loc;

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

global $USER;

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


$arResult = Array(
	"COURSES" => Array(),
	"CERTIFICATES" => Array(),
);


//Certificates
$rsCertificate = CCertification::GetList(
	Array("ID"=>"DESC"),
	Array(
		"STUDENT_ID"=>intval($USER->GetID()),
		"ACTIVE" => "Y"
	)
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
$itemsFilter = array();
$filterOption = new Bitrix\Main\UI\Filter\Options("ithive_learning");
$itemsFilter = $filterOption->getFilter();

foreach ($itemsFilter as $key => $arFilterVal) {
    switch ($key) {
        case "FIND":
            CModule::IncludeModule('search');
            $obSearch = new \CSearch;
            $obSearch->SetOptions(array(
                'ERROR_ON_EMPTY_STEM' => false,
            ));
            $arSearch = array(
                'QUERY' => $arFilterVal,
                'SITE_ID' => SITE_ID,
                'MODULE_ID' => "learning",
                'PARAM2' => ''
            );

            $obSearch->Search($arSearch);

            if (!$obSearch->selectedRowsCount()) {
                $obSearch->Search($arSearch, array(), array('STEMMING' => false));
            }

            $pattern = '~\[[^]]+]~';
            $replace = '';

            $count = 0;
            while ($row = $obSearch->fetch()) {
                $arFilter["ID"][] = explode("_",$row['ITEM_ID'])[1];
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
                    $arFilter["ID"][] = $arActIpr["PROPERTIES"]['ACT_ID']['VALUE'];
                }
                if (empty($arFilter["ID"])) $arFilter["ID"] = false;
            } elseif ($arFilterVal == "closed") {
                $arFilter["ID"] = array_keys($arResult["CERTIFICATES"]);
                if (empty($arFilter["ID"])) $arFilter["ID"] = false;
            }
            break;
        case "OB":
            $arFilter["ID"] = array_keys(\IPR\Competency::GetReqCourseList($arFilterVal));
            if (empty($arFilter["ID"])) $arFilter["ID"] = false;
            break;
        case "NAME":
            $arFilter["?NAME"] = $arFilterVal;
            break;
        case "REK":
            $arFilter["ID"] = array_keys(\IPR\Competency::GetRecomCourseList($arFilterVal));
            if (empty($arFilter["ID"])) $arFilter["ID"] = false;
            break;
        case "CATEGORY":
            $resLessonsCategory = CLearnLesson::GetList([], ["UF_CATEGORY" => $arFilterVal], ["LESSON_ID", "UF_CATEGORY"]);
            $arLessonsId = [];
            while ($lesson = $resLessonsCategory->fetch()) {
                $arLessonsId[] = $lesson["LESSON_ID"];
            }
            if (!empty($arLessonsId)){
                array_unique($arLessonsId);
                if (empty($arFilter["ID"])){
                    $arFilter["ID"] = $arLessonsId;
                } else {
                    $arFilter["ID"] = array_intersect($arFilter["ID"], $arLessonsId);
                }
            }
            if (empty($arFilter["ID"])) $arFilter["ID"] = false;
            break;
        case "PRESET_ID":
        case "FILTER_ID":
        case "FILTER_APPLIED":
            unset($itemsFilter[$key]);
            break;
    }
}

//Courses
$rsCourse = CCourse::GetList(
	Array("SORT" => "ASC"),
    $arFilter
);

while ($arCourse = $rsCourse->GetNext())
{
	//Test list Url
	$arCourse["TESTS_LIST_URL"] = CComponentEngine::MakePathFromTemplate($arParams["TESTS_LIST_TEMPLATE"],Array("COURSE_ID" => $arCourse["ID"]));
	//Course Url
	$arCourse["COURSE_DETAIL_URL"] = CComponentEngine::MakePathFromTemplate($arParams["COURSE_DETAIL_TEMPLATE"], Array("COURSE_ID" => $arCourse["ID"]));

	$arCourse["COMPLETED"] = (array_key_exists($arCourse["ID"], $arResult["CERTIFICATES"]));
	
	if (!$arCourse["COMPLETED"])
	{
		$testsCount = CTest::GetCount(array("COURSE_ID"=>$arCourse["ID"], "ACTIVE" => "Y", 'CHECK_PERMISSIONS' => 'N'));
		$arCourse["NO_TESTS"] = ($testsCount == 0);
	}

	// Resolve links "?COURSE_ID={SELF}". Don't relay on it, this behaviour 
	// can be changed in future without any notifications.
	if (isset($arCourse['DETAIL_TEXT']))
	{
		$arCourse['DETAIL_TEXT'] = CLearnHelper::PatchLessonContentLinks(
			$arCourse['DETAIL_TEXT'],
			$arCourse['ID']
		);
	}

	if (isset($arCourse['PREVIEW_TEXT']))
	{
		$arCourse['PREVIEW_TEXT'] = CLearnHelper::PatchLessonContentLinks(
			$arCourse['PREVIEW_TEXT'],
			$arCourse['ID']
		);
	}

    $dateCreate = new DateTime($arCourse['TIMESTAMP_X']);
    if ($dateCreate >= $date) {
        $arCourse['NEW'] = "Y";
    }

	$arResult["COURSES"][] = $arCourse;
}

unset($arCertificate);
unset($arCourse);

$arResult['FILTER_DATA']["NAME"] = array(
    "id" => "NAME",
    "name" => Loc::getmessage("LEARNING_CERTIFICATES_FILTER_NAME"),
    "type" => "string",
    "default" => true,
);

$iblockComp = \CIBlock::GetList([], ["ID" => \Bitrix\Main\Config\Option::get("ithive.ipr", "ipr_iblock_competenties")])->Fetch();
$arSort = ["SORT" => "ASC"];
$arFilter = [
    "IBLOCK_ID" => $iblockComp['ID'],
    "ACTIVE_DATE" => "Y",
    "ACTIVE" => "Y",
];
$arSelect = ['ID', 'NAME'];

$elementRes = CIBlockElement::GetList($arSort, $arFilter, false, false, $arSelect);
while ($arRes = $elementRes->GetNext()) {
    $arCompetenties[$arRes['ID']] =  $arRes['NAME'];
}

$arResult['FILTER_DATA']["OB"] = array(
    "id" => "OB",
    "name" => Loc::getmessage("LEARNING_CERTIFICATES_FILTER_OB"),
    "type" => "list",
    "params" => ["multiple" => "Y"],
    "default" => true,
    "items" => $arCompetenties
);

$arResult['FILTER_DATA']["REK"] = array(
    "id" => "REK",
    "name" => Loc::getmessage("LEARNING_CERTIFICATES_FILTER_REK"),
    "type" => "list",
    "params" => ["multiple" => "Y"],
    "default" => true,
    "items" => $arCompetenties
);

$userFieldCategoryId = CUserTypeEntity::GetList([], ["ENTITY_ID" => "LEARNING_LESSONS", "FIELD_NAME" => "UF_CATEGORY"])->fetch()["ID"];
$categories = CUserFieldEnum::GetList([], ["USER_FIELD_ID" => $userFieldCategoryId]);
$arCategories = [];

while ($category = $categories->Fetch()) {
    $arCategories[$category["ID"]] = $category["VALUE"];
}

$arResult['FILTER_DATA']["CATEGORY"] = array(
    "id" => "CATEGORY",
    "name" => Loc::getmessage("LEARNING_CERTIFICATES_FILTER_CATEGORY"),
    "type" => "list",
    "params" => ["multiple" => "Y"],
    "default" => true,
    "items" => $arCategories
);

$arResult['FILTER_DATA']["STATUS"] = array(
    "id" => "STATUS",
    "name" => Loc::getmessage("LEARNING_CERTIFICATES_FILTER_STATUS"),
    "type" => "list",
    "params" => ["multiple" => "N"],
    "default" => true,
    "items" => [
        "started" => Loc::getmessage("LEARNING_CERTIFICATES_FILTER_STATUS_STARTED"),
        "closed" => Loc::getmessage("LEARNING_CERTIFICATES_FILTER_STATUS_CLOSED"),
    ]
);

//Set Title
$arParams["SET_TITLE"] = ($arParams["SET_TITLE"] == "N" ? "N" : "Y" );
if ($arParams["SET_TITLE"] == "Y")
	$APPLICATION->SetTitle(GetMessage("LEARNING_CERTIFICATES_TITLE"));

$irpList = \IPR\Element::GetUserList($userId);
$arResult['IPR_ACTIONS_IDS'] = [];
if ($irpList['ID'] > 0) {
	$arResult['IPR_ACTIONS_IDS'] = \IPR\Element::GetActionsRealIDList($irpList['ID']);
}

$this->IncludeComponentTemplate();
?>