<?

use Bitrix\Main\Context;
use Bitrix\Main\Engine\CurrentUser;
use Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;
use IPR\API\Course\Course;
use IPR\TestAttemptTable;

if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();

$arResult['CERTIFICATE_SUCCESS'] = false;
$arResult['LAST_LESSON_LINK'] = false;
$arResult['CERT_FILE'] = array();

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

# Add review
$arResult['ITEMS'][] = [
    'NAME' => Loc::getMessage("LABEL_RATING"),
    'URL' => '/university/learning/course.php?COURSE_ID=' . $arParams['COURSE_ID'] . '&RATING=Y',
    'DEPTH_LEVEL' => 1,
    'TYPE' => "RA",
    'SELECTED' => $request['RATING'] === 'Y'
];

$arResult['ITEMS'] = array_values($arResult['ITEMS']);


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