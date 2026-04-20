<?php

use Bitrix\Iblock\IblockTable;
use Bitrix\Main\Application;
use Bitrix\Main\Config\Option;
use Bitrix\Main\Localization\Loc;
use IPR\TestTable;

\Bitrix\Main\Loader::includeModule('learning');

$iblockPropertyIdAuthor = 0;
$arFilterCategories = [];
$arCourseCategories = [];
$arCompetenciesName = [];
$arFilterCompetencies = [];
$arCourseComp = [];

$componentObj = $this->getComponent();
$arResult['GRID_ROWS'] = [];
$arResult['CUR_USER'] = \Bitrix\Main\Engine\CurrentUser::get()->getId();

$requestData = Application::getInstance()->getContext()->getRequest();
$arPostParams = $requestData->getPostList()->toArray();
$arGetParams = $requestData->getQueryList()->toArray();

//region get id of all courses
if (isset($arPostParams['usedResourcesId']) && !empty($arPostParams['usedResourcesId'])) {
    $arResult['PROGRAM_USED_ACTIONS'] = array_merge($arResult['PROGRAM_USED_ACTIONS'], $arPostParams['usedResourcesId']);
}

$arCourseId = [];
$resCourses = \IPR\CourseTable::getList([
    'select' => ['ID', 'LINKED_LESSON_ID'],
    'filter' => ['!ID' => $arResult['PROGRAM_USED_ACTIONS'], 'ACTIVE' => 'Y']
]);
while($course = $resCourses->fetch()) {
    $arCourseId[] = $course['LINKED_LESSON_ID'];
}
//end region

//region init filter fields
$arResult['FILTER_ID'] = "filter_program_choose_course_{$arParams['PROGRAM_ID']}_{$arParams['COMPETENCE_ID']}_{$arResult['CUR_USER']}";

$userFieldCategoryId = \CUserTypeEntity::GetList([], ["ENTITY_ID" => "LEARNING_LESSONS", "FIELD_NAME" => "UF_CATEGORY"])->fetch()["ID"];
$resCategories = \CUserFieldEnum::GetList([], ["USER_FIELD_ID" => $userFieldCategoryId]);
while ($category = $resCategories->fetch()) {
    $arFilterCategories[] = [
        'id' => $category["ID"],
        'title' => $category["VALUE"],
        'entityId' => 'my-entity',
        'tabs' => 'filter-categories'
    ];
    $arCourseCategories[$category["ID"]] = $category["VALUE"];
}

$iblockCompetenciesEntity = IblockTable::compileEntity('IthiveCompetenties');
$queryComp = $iblockCompetenciesEntity->getDataClass()::query()
    ->setSelect(['ID', 'NAME', 'REQ_COUR', 'RECOM_COUR'])
    ->setFilter(['ACTIVE' => 'Y']);

$compCollection = Bitrix\Main\ORM\Query\QueryHelper::decompose($queryComp, true, true);
foreach ($compCollection as $comp) {
    $arFilterCompetencies[] = [
        'id' => $comp->getId(),
        'title' => $comp->getName(),
        'entityId' => 'my-entity',
        'tabs' => 'filter-competencies'
    ];

    $arCompetenciesName[$comp->getId()] = $comp->getName();

    foreach ($comp->getReqCour()->getAll() as $prop) {
        $arCourseComp['REQUIRED'][$prop->getValue()][] = $comp->getId();
    }
    foreach ($comp->getRecomCour()->getAll() as $prop) {
        $arCourseComp['RECOMMENDED'][$prop->getValue()][] = $comp->getId();
    }
}

$arResult['FILTER_FIELDS'] = [
    [
        'id' => 'NAME',
        'name' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_COURSE_COLUMN_NAME'),
        'type' => 'text',
        'default' => true
    ],
    [
        'id' => 'CATEGORY',
        'name' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_COURSE_COLUMN_CATEGORY'),
        'type' => 'entity_selector',
        'params' => [
            'multiple' => 'Y',
            'dialogOptions' => [
                'items' => $arFilterCategories,
                'tabs' => [
                    ['id' => 'filter-categories', 'title' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_COURSE_COLUMN_CATEGORY')]
                ],
                'showAvatars' => false,
                'dropdownMode' => true,
                'height' => 250,
            ]
        ],
    ],
    [
        'id' => 'REQUIRED',
        'name' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_COURSE_COLUMN_REQUIRED'),
        'type' => 'entity_selector',
        'default' => true,
        'params' => [
            'multiple' => 'Y',
            'dialogOptions' => [
                'items' => $arFilterCompetencies,
                'tabs' => [
                    ['id' => 'filter-competencies', 'title' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_COURSE_COLUMN_REQUIRED')]
                ],
                'showAvatars' => false,
                'dropdownMode' => true,
                'height' => 250,
            ]
        ],
    ],
    [
        'id' => 'RECOMMENDED',
        'name' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_COURSE_COLUMN_RECOMMENDED'),
        'type' => 'entity_selector',
        'default' => true,
        'params' => [
            'multiple' => 'Y',
            'dialogOptions' => [
                'items' => $arFilterCompetencies,
                'tabs' => [
                    ['id' => 'filter-competencies', 'title' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_COURSE_COLUMN_RECOMMENDED')]
                ],
                'showAvatars' => false,
                'dropdownMode' => true,
                'height' => 250,
            ]
        ],
    ]
];
$arResult['FILTER_PRESETS'] = [
    "defaultPreset" => [
        "name" => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_COURSE_COLUMN_FILTER_PRESET_RECOMMENDED'),
        "default" => true,
        "fields" => [
            "RECOMMENDED" => ["{$arParams['COMPETENCE_ID']}"]
        ]
    ],
];
//end region

//region prepare filter data
$filterOption = new Bitrix\Main\UI\Filter\Options($arResult['FILTER_ID'], $arResult['FILTER_PRESETS']);
$filterData = $filterOption->getFilter([]);

if (
    is_array($filterData) && count($filterData) <= 0
    && !isset($arPostParams['clear_nav'])
    && !isset($arGetParams['grid_action'])
) {
    $filterOption->restore($arResult['FILTER_PRESETS']);
    $filterOption->save();

    $filterOption = new Bitrix\Main\UI\Filter\Options($arResult['FILTER_ID'], $arResult['FILTER_PRESETS']);
    $filterData = $filterOption->getFilter([]);
}

$filter = [
    'ACTIVE' => 'Y',
    '=LESSON_ID' => $arCourseId
];

foreach ($filterData as $key => $value) {
    if ($key === 'REQUIRED' && !empty($value)) {
        $arCoursesId = [];
        if (array_key_exists("REQUIRED", $arCourseComp) && !empty($arCourseComp["REQUIRED"])) {
            foreach ($value as $compId) {
                foreach ($arCourseComp['REQUIRED'] as $courseId => $arCompId) {
                    if (in_array($compId, $arCompId)) {
                        $arCoursesId[] = $courseId;
                    }
                }
            }
        }
        $filter['=LESSON_ID'] = array_intersect($arCoursesId, $filter['=LESSON_ID']);
    }

    if ($key === 'RECOMMENDED' && !empty($value)) {
        $arCoursesId = [];
        if (array_key_exists("RECOMMENDED", $arCourseComp) && !empty($arCourseComp["RECOMMENDED"])) {
            foreach ($value as $compId) {
                foreach ($arCourseComp['RECOMMENDED'] as $courseId => $arCompId) {
                    if (in_array($compId, $arCompId)) {
                        $arCoursesId[] = $courseId;
                    }
                }
            }
        }
        $filter['=LESSON_ID'] = array_intersect($arCoursesId, $filter['=LESSON_ID']);
    }

    if ($key === 'CATEGORY' && !empty($value)) {
        $filter['UF_CATEGORY'] = $value;
    }
}
if (isset($filterData['NAME']) && !empty($filterData['NAME'])) {
    $filter['%NAME'] = '%' . $filterData['NAME'] . '%';
} elseif (!isset($filterData['NAME']) && isset($filterData['FIND'])) {
    $filter['%NAME'] = '%' . $filterData['FIND'] . '%';
}
//end region

//region init grid options
$arResult['GRID_ID'] = "program_choose_course_{$arParams['PROGRAM_ID']}_{$arParams['COMPETENCE_ID']}_{$arResult['CUR_USER']}";
$gridOptions = new Bitrix\Main\Grid\Options($arResult['GRID_ID']);
$sort = $gridOptions->GetSorting(['sort' => ['LESSON_ID' => 'DESC'], 'vars' => ['by' => 'by', 'order' => 'order']]);

$navParams = $gridOptions->GetNavParams();
$nav = new Bitrix\Main\UI\PageNavigation('program_choose_courses_' . $arResult['CUR_USER']);
$nav->allowAllRecords(true)
    ->setPageSize($navParams['nPageSize'])
    ->initFromUri();

if ($nav->allRecordsShown()) {
    unset($navParams['nPageSize']);
} elseif ($nav->getCurrentPage()) {
    $navParams['iNumPage'] = $nav->getCurrentPage();
}
//end region

//region init columns of table
$arResult['COLUMNS'] = [
    ['id' => 'NAME', 'name' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_COURSE_COLUMN_NAME'), 'sort' => 'NAME', 'default' => true],
    ['id' => 'TEST_COUNT', 'name' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_COURSE_COLUMN_TEST_COUNT'), 'default' => true],
    ['id' => 'CATEGORY', 'name' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_COURSE_COLUMN_CATEGORY'), 'default' => true],
    ['id' => 'REQUIRED', 'name' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_COURSE_COLUMN_REQUIRED')],
    ['id' => 'RECOMMENDED', 'name' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_COURSE_COLUMN_RECOMMENDED')],
];
//end region

//region init table data
$courseIds = [];
if (empty($filter['=LESSON_ID'])) $filter['=LESSON_ID'] = 0;
$resLessons = CLearnLesson::GetList($sort['sort'], $filter, ['LESSON_ID', 'NAME', 'UF_CATEGORY', 'COURSE_ID'], $navParams);
$countLessons = $resLessons->SelectedRowsCount();

while($lesson = $resLessons->fetch()) {
    $arRow = [
        'data' => [
            'ID' => $lesson['COURSE_ID'],
            'NAME' => $lesson['NAME'],
            'TEST_COUNT' => 0
        ],

        'default_action' => [
            'title' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_COURSE_GRID_ACTIONS_CHOOSE'),
            'onclick' => "BX.Ithive.IPR.IprAddCompetenceAction.Courses.selectCourse({$lesson['COURSE_ID']}, '{$lesson['NAME']}')"
        ],
        'actions' => [
            [
                'text' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_COURSE_GRID_ACTIONS_CHOOSE'),
                'onclick' => "BX.Ithive.IPR.IprAddCompetenceAction.Courses.selectCourse({$lesson['COURSE_ID']}, '{$lesson['NAME']}')"
            ]
        ]
    ];

    if (isset($arCourseComp['REQUIRED'][$lesson['LESSON_ID']])) {
        foreach ($arCourseComp['REQUIRED'][$lesson['LESSON_ID']] as $compId) {
            $arRow['data']['REQUIRED'] .= $arCompetenciesName[$compId] . ';<br>';
        }
    }

    if (isset($arCourseComp['RECOMMENDED'][$lesson['LESSON_ID']])) {
        foreach ($arCourseComp['RECOMMENDED'][$lesson['LESSON_ID']] as $compId) {
            $arRow['data']['RECOMMENDED'] .= $arCompetenciesName[$compId] . ';<br>';
        }
    }

    if (isset($lesson['UF_CATEGORY'])) {
        if (!is_array($lesson['UF_CATEGORY'])) {
            $lesson['UF_CATEGORY'] = unserialize($lesson['UF_CATEGORY']);
        }

        foreach ($lesson['UF_CATEGORY'] as $categoryId) {
            $arRow['data']['CATEGORY'] .= $arCourseCategories[$categoryId] . ';<br>';
        }
    }

    $courseIds[] = $arRow['data']['ID'];
    $arResult['GRID_ROWS'][$arRow['data']['ID']] = $arRow;
}

$testRes = TestTable::getList([
    'select' => [
        'ID',
        'COURSE_ID'
    ],
    'filter' => [
        'COURSE_ID' => $courseIds,
        'ACTIVE' => 'Y'
    ],
]);

while ($test = $testRes->fetch())
{
    $arResult['GRID_ROWS'][$test['COURSE_ID']]['data']['TEST_COUNT']++;
}

//end region
$nav->setRecordCount($countLessons);
$arResult['NAV'] = $nav;