<?
global $itemsFilter;
$itemsFilter = array();
$filterOption = new Bitrix\Main\UI\Filter\Options("library_list");
$itemsFilter = $filterOption->getFilter();
foreach ($itemsFilter as $key => $arFilterVal) {
    switch ($key) {
        case "FIND":
            $itemsFilter["%NAME"] = $arFilterVal;
            unset($itemsFilter[$key]);
            break;
        case "PRESET_ID":
        case "FILTER_ID":
        case "FILTER_APPLIED":
            unset($itemsFilter[$key]);
            break;
    }
}

$arLessonsId = [];
foreach ($arResult["COURSES"] as $key => $arCourse) {
    $arLessonsId[] = $arCourse["COURSE_ID"];
}

if (!empty($arLessonsId)) {

    $userFieldCategoryId = CUserTypeEntity::GetList([], ["ENTITY_ID" => "LEARNING_LESSONS", "FIELD_NAME" => "UF_CATEGORY"])->fetch()["ID"];
    $categories = CUserFieldEnum::GetList([], ["USER_FIELD_ID" => $userFieldCategoryId]);
    $arCategories = [];
    while ($category = $categories->Fetch()) {
        $arCategories[$category["ID"]] = $category["VALUE"];
    }
    $arResult["CATEGORIES"] = $arCategories;

    $resLessonsCategory = CLearnLesson::GetList([], ["COURSE_ID" => $arLessonsId], ["COURSE_ID", "UF_CATEGORY"]);
    $arLessonsCategory = [];
    while ($lesson = $resLessonsCategory->fetch()) {
        $arLessonsCategory[$lesson["COURSE_ID"]] = $lesson["UF_CATEGORY"];
    }

    foreach ($arResult["COURSES"] as $key => $arCourse) {
        if (isset($arLessonsCategory[$arResult["COURSES"][$key]["COURSE_ID"]])){
            $arResult["COURSES"][$key]["UF_CATEGORY"] = $arLessonsCategory[$arResult["COURSES"][$key]["COURSE_ID"]];
        }
    }
}

