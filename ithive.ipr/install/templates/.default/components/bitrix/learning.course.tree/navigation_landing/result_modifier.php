<?

use Bitrix\Main\Engine\CurrentUser;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Loader;
use Bitrix\Main\Context;
use Bitrix\Main\Config\Option;
use IPR\API\Course\Course;
use \IPR\Controller\LearningLanding;
use \Bitrix\Landing\Landing;
use IPR\TestAttemptTable;

if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();

$request = Context::getCurrent()->getRequest();
$arRequest = Context::getCurrent()->getRequest()->toArray();
$uriPage = $request->getRequestedPage();

$arResult['CERTIFICATE_SUCCESS'] = false;
$arResult['LAST_LESSON_LINK'] = false;
$arResult['CERT_FILE'] = array();

Landing::setPreviewMode(false);

//region check is Landing or not
if($siteID = LearningLanding::isLandingCourse($arResult["COURSE"]["ID"])){
    LearningLanding::getLandingsPath($arResult['ITEMS'], $arResult["COURSE"]["ID"], $siteID);
}
//endregion

$rsCertificate = CCertification::GetList(
    array('ID' => 'DESC'),
    array(
        'STUDENT_ID'=> $USER->GetID(),
        'ACTIVE' => 'Y',
        'COURSE_ID' => $arResult['COURSE']['COURSE_ID']
    )
);

if ($arCertificate = $rsCertificate->GetNext()) {
    $arResult['CERTIFICATE_SUCCESS'] = true;
}

if (!$arResult['CERTIFICATE_SUCCESS']) {
    $rsUser = CUser::GetList($by, $order,
        array(
            'ID' => $USER->GetID(),
        ),
        array(
            'SELECT' => array(
                'UF_LAST_LESSONS',
            )
        )
    );

    if ($arUser = $rsUser->Fetch()) {
        $lastLessons = unserialize($arUser['UF_LAST_LESSONS']);

        if (isset($lastLessons[$arResult['COURSE']['COURSE_ID']])) {
            $arResult['LAST_LESSON_LINK'] = '/university/learning/course.php?COURSE_ID='.$arResult['COURSE']['COURSE_ID'].'&LESSON_ID='.$lastLessons[$arResult['COURSE']['COURSE_ID']];
        }
    }
}

if (isset($_REQUEST["SELF_TEST_ID"]) && intval($_REQUEST["SELF_TEST_ID"]) > 0) {
    foreach ($arResult["ITEMS"] as &$arItem) {
        if ($_REQUEST["SELF_TEST_ID"] == $arItem["LESSON_ID"])
            $arItem["SELECTED"] = 1;
    }
}

if (isset($_REQUEST['LESSON_ID'])) {
    $lessonId = (int)$_REQUEST['LESSON_ID'];

    $lessonTests = [];

    $res = \IPR\IthiveTestTable::getList(['filter' => ['LEARNING_ID' => $lessonId], 'select' => ['TEST_ID']]);
    while ($arRes = $res->fetch()) {
        $lessonTests[] = $arRes['TEST_ID'];
    }

    foreach ($arResult["ITEMS"] as $key => $item) {
        if (
            $item['TYPE'] === 'LE'
            && $item['SELECTED']
            && count($lessonTests) > 0
            && !isset($_REQUEST['CUSTOM_TESTS_LIST'])
        ) {
            $arResult["ITEMS"][$key + 1]['URL'] = $arResult["ITEMS"][$key]['URL'].'&CUSTOM_TESTS_LIST=Y';
            $arResult["ITEMS"][$key + 1]['NAME'] = GetMessage('TESTS').' ('.count($lessonTests).')';
        }

    }
}


$request = Context::getCurrent()->getRequest()->toArray();

if (Loader::includeModule('ithive.ipr')) {
    $arResult['ITEMS'] = Course::getCourseTree(
        $arParams['COURSE_ID'],
        $arResult['ITEMS'],
        $arParams['TEST_DETAIL_TEMPLATE']
    );
}

# Add review
$arResult['ITEMS'][] = [
    'NAME' => Loc::getMessage("LABEL_RATING"),
    'URL' => '/university/learning/course/' . $arParams['COURSE_ID'] . '/?RATING=Y',
    'DEPTH_LEVEL' => 1,
    'TYPE' => "RE",
    'SELECTED' => $request['RATING'] === 'Y'
];



//TOTO fix selected tree
foreach ($arResult['ITEMS'] as $key => $arItem) {
    if ($arItem['TYPE'] == 'TE') {
        $arResult['ITEMS'][$key]['URL'] .= 'course/'.$arParams['COURSE_ID'].'/?COURSE_ID='.$arParams['COURSE_ID'].'&TEST_ID='.$arItem['ID'];
    }
    if (stripos($uriPage, $arItem["URL"]) !== false){
        $arResult['ITEMS'][$key]["SELECTED"] = true;
        if($arItem["CHAPTER_ID"]){
            foreach ($arResult['ITEMS'] as $l1 => $arIteml1) {
                if($arIteml1["LESSON_ID"] == $arItem["CHAPTER_ID"]){
                    $arResult['ITEMS'][$l1]["CHAPTER_OPEN"] = true;
                    $arResult['ITEMS'][$key]["CHAPTER_OPEN"] = true;
                    if($arIteml1["CHAPTER_ID"]) {
                        foreach ($arResult['ITEMS'] as $l2 => $arItemL2) {
                            if ($arItemL2["LESSON_ID"] == $arIteml1["CHAPTER_ID"]) {
                                $arResult['ITEMS'][$l2]["CHAPTER_OPEN"] = true;
                                if($arItemL2["CHAPTER_ID"]) {
                                    foreach ($arResult['ITEMS'] as $l3 => $arItemL3) {
                                        if ($arItemL3["LESSON_ID"] == $arItemL2["CHAPTER_ID"]) {
                                            $arResult['ITEMS'][$l3]["CHAPTER_OPEN"] = true;
                                        }
                                    }
                                }
                            }
                        }
                    }
                }
            }
        }else{
            foreach ($arResult['ITEMS'] as $l1 => $arIteml1) {
                if($arIteml1["CHAPTER_ID"] && $arIteml1["CHAPTER_ID"] == $arItem["LESSON_ID"]){
                    $arResult['ITEMS'][$key]["CHAPTER_OPEN"] = true;
                }
            }
        }
    }
}

$arResult['ITEMS'] = array_values($arResult['ITEMS']);

for ($i = 0; $i < count($arResult['ITEMS'])-1; $i++) {
    for ($j = 0; $j < count($arResult['ITEMS']) - $i - 1; $j++) {
        if ($arResult['ITEMS'][$j]['TYPE'] === 'TE') {
            if ($arResult['ITEMS'][$j]['DEPTH_LEVEL'] < $arResult['ITEMS'][$j+1]['DEPTH_LEVEL']) {
                $tmp = $arResult['ITEMS'][$j+1];
                $arResult['ITEMS'][$j+1] = $arResult['ITEMS'][$j];
                $arResult['ITEMS'][$j] = $tmp;
            }
        }
    }
}

# icons color
$testsIds = [];
foreach ($arResult['ITEMS'] as $arItem) {
    if ($arItem['TYPE'] === 'TE') {
        $testsIds[] = $arItem['ID'];
    }
}
$userId = CurrentUser::get()->getId();
$res = TestAttemptTable::getList([
    'select' => [
        'TEST_ID', 'COMPLETED', 'SCORE', 'MAX_SCORE'
    ],
    'filter' => [
        'TEST_ID' => $testsIds,
        'STUDENT_ID' => $userId
    ]
]);
$completed = [];
$count = [];
while ($row = $res->fetch())
{
    $count[$row['TEST_ID']]++;
    if ($row['COMPLETED'] === 'Y') {
        $completed[$row['TEST_ID']] = 'Y';
    }
    if ($row['COMPLETED'] === 'N' && $completed[$row['TEST_ID']] === 'Y') {
        continue;
    }
    if ($row['COMPLETED'] === 'N' && $completed[$row['TEST_ID']] !== 'Y') {
        $completed[$row['TEST_ID']] = 'N';
    }
}

foreach ($arResult['ITEMS'] as $key => $arItem) {
    if ($arItem['TYPE'] === 'TE') {
        if ($count[$arItem['ID']] && $completed[$arItem['ID']]==='N') {
            $arResult['ITEMS'][$key]['INCOMPLETED'] = 'Y';
        }
    }
}

?>