<?php

use Bitrix\Iblock\IblockTable;
use Bitrix\Main\Application;
use Bitrix\Main\Config\Option;
use Bitrix\Main\Localization\Loc;

$componentObj = $this->getComponent();
$arUsersInfo = [];
$arNeededUsersId = [];
$arCategoriesName = [];
$arCompetenciesName = [];
$arFilterCategories = [];
$arFilterCompetencies = [];
$arResult['GRID_ROWS'] = [];
$arResult['CUR_USER'] = \Bitrix\Main\Engine\CurrentUser::get()->getId();

$requestData = Application::getInstance()->getContext()->getRequest();
$arPostParams = $requestData->getPostList()->toArray();
$arGetParams = $requestData->getQueryList()->toArray();

//region init filter fields
if (isset($arPostParams['usedResourcesId']) && !empty($arPostParams['usedResourcesId'])) {
    $arResult['PROGRAM_USED_ACTIONS'] = array_merge($arResult['PROGRAM_USED_ACTIONS'], $arPostParams['usedResourcesId']);
}

$filter = ['!ID' => $arResult['PROGRAM_USED_ACTIONS'], 'ACTIVE' => 'Y'];
$arResult['FILTER_ID'] = "filter_program_choose_events_{$arParams['PROGRAM_ID']}_{$arParams['COMPETENCE_ID']}_{$arResult['CUR_USER']}";

$resCategories = \Bitrix\Iblock\SectionTable::getList([
    'select' => ['ID', 'NAME'],
    'filter' => ['IBLOCK_ID' => Option::get('ithive.ipr', 'ipr_iblock_activity')]
]);
while ($category = $resCategories->fetch()) {
    $arFilterCategories[] = [
        'id' => $category['ID'],
        'title' => $category['NAME'],
        'entityId' => 'my-entity',
        'tabs' => 'filter-categories'
    ];
    $arCategoriesName[$category['ID']] = $category['NAME'];
}

$resCompList = \Bitrix\Iblock\Elements\ElementIthiveCompetentiesTable::getList([
    'order' => ['SORT' => 'ASC', 'NAME' => 'ASC'],
    'select' => ['ID', 'NAME'],
    'filter' => ['ACTIVE' => 'Y'],
]);
while ($comp = $resCompList->fetch()) {
    $arFilterCompetencies[] = [
        'id' => $comp['ID'],
        'title' => $comp['NAME'],
        'entityId' => 'my-entity',
        'tabs' => 'filter-competencies'
    ];
    $arCompetenciesName[$comp['ID']] = $comp['NAME'];
}

$arResult['FILTER_FIELDS'] = [
    [
        'id' => 'NAME',
        'name' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_EVENTS_FILTER_NAME'),
        'type' => 'text',
        'default' => true
    ],
    [
        'id' => 'IBLOCK_SECTION_ID',
        'name' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_EVENTS_FILTER_CATEGORY'),
        'type' => 'entity_selector',
        'params' => [
            'multiple' => 'Y',
            'dialogOptions' => [
                'items' => $arFilterCategories,
                'tabs' => [
                    ['id' => 'filter-categories', 'title' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_EVENTS_FILTER_CATEGORIES')]
                ],
                'showAvatars' => false,
                'dropdownMode' => true,
                'height' => 250,
            ]
        ],
    ],
    [
        'id' => 'REQUIRED',
        'name' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_EVENTS_COLUMN_FILTER_REQUIRED'),
        'type' => 'entity_selector',
        'default' => true,
        'params' => [
            'multiple' => 'Y',
            'dialogOptions' => [
                'items' => $arFilterCompetencies,
                'tabs' => [
                    ['id' => 'filter-competencies', 'title' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_EVENTS_COLUMN_FILTER_COMPETENCIES')]
                ],
                'showAvatars' => false,
                'dropdownMode' => true,
                'height' => 250,
            ]
        ],
    ],
    [
        'id' => 'RECOMMENDED',
        'name' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_EVENTS_COLUMN_FILTER_RECOMMENDED'),
        'type' => 'entity_selector',
        'default' => true,
        'params' => [
            'multiple' => 'Y',
            'dialogOptions' => [
                'items' => $arFilterCompetencies,
                'tabs' => [
                    ['id' => 'filter-competencies', 'title' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_EVENTS_COLUMN_FILTER_COMPETENCIES')]
                ],
                'showAvatars' => false,
                'dropdownMode' => true,
                'height' => 250,
            ]
        ],
    ],
    [
        'id' => 'HOST',
        'name' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_EVENTS_COLUMN_FILTER_HOST'),
        'type' => 'dest_selector',
        'default' => true,
        'params' => [
            'multiple' => 'Y',
            'contextCode' => 'U',
            'departmentSelectDisable' => 'Y'
        ]
    ],
    [
        'id' => 'PLACE',
        'name' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_EVENTS_COLUMN_FILTER_PLACE'),
        'type' => 'text',
    ]
];
$arResult['FILTER_PRESETS'] = [
    "defaultPreset" => [
        "name" => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_EVENTS_COLUMN_FILTER_RECOMMENDED'),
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

foreach ($filterData as $key => $value) {
    if ($key === 'IBLOCK_SECTION_ID') {
        $filter['IBLOCK_SECTION_ID'] = $value;
    }
    if ($key === 'REQUIRED') {
        $filter['REQUIRED.VALUE'] = $value;
    }
    if ($key === 'RECOMMENDED') {
        $filter['RECOMMENDED.VALUE'] = $value;
    }
    if ($key === 'HOST') {
        foreach ($value as $userId) {
            $filter['HOST.VALUE'][] = substr($userId, 1);
        }
    }
    if ($key === 'PLACE') {
        $filter['%=PLACE.VALUE'] = '%' . $value . '%';
    }
}
if (isset($filterData['NAME']) && !empty($filterData['NAME'])) {
    $filter['%=NAME'] = '%' . $filterData['NAME'] . '%';
} elseif (!isset($filterData['NAME']) && isset($filterData['FIND'])) {
    $filter['%=NAME'] = '%' . $filterData['FIND'] . '%';
}
//end region

//region init grid options
$arResult['GRID_ID'] = "program_choose_events_{$arParams['PROGRAM_ID']}_{$arParams['COMPETENCE_ID']}_{$arResult['CUR_USER']}";
$gridOptions = new Bitrix\Main\Grid\Options($arResult['GRID_ID']);
$sort = $gridOptions->GetSorting(['sort' => ['ID' => 'DESC'], 'vars' => ['by' => 'by', 'order' => 'order']]);
$navParams = $gridOptions->GetNavParams();

$nav = new Bitrix\Main\UI\PageNavigation('program_choose_events_' . $arResult['CUR_USER']);
$nav->allowAllRecords(true)
    ->setPageSize($navParams['nPageSize'])
    ->initFromUri();
//end region

//region init columns of table
$arResult['COLUMNS'] = [
    ['id' => 'NAME', 'name' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_EVENTS_COLUMN_NAME'), 'sort' => 'NAME', 'default' => true],
    ['id' => 'IBLOCK_SECTION_ID', 'name' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_EVENTS_COLUMN_CATEGORY'), 'sort' => 'IBLOCK_SECTION_ID', 'default' => true],
    ['id' => 'REQUIRED', 'name' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_EVENTS_COLUMN_REQUIRED')],
    ['id' => 'RECOMMENDED', 'name' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_EVENTS_COLUMN_RECOMMENDED')],
    ['id' => 'HOST', 'name' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_EVENTS_COLUMN_HOST'), 'default' => true],
    ['id' => 'PLACE', 'name' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_EVENTS_COLUMN_PLACE')],
];
//end region

//region init table data
$iblockEventsEntity = IblockTable::compileEntity('IthiveIprEvents');
$query = $iblockEventsEntity->getDataClass()::query()
    ->setSelect([
        'ID', 'NAME', 'IBLOCK_SECTION_ID', 'REQUIRED.ELEMENT', 'RECOMMENDED.ELEMENT', 'HOST', 'PLACE'
    ])
    ->setFilter($filter)
    ->setOffset($nav->getOffset())
    ->setLimit($nav->getLimit());

$eventsCollection = Bitrix\Main\ORM\Query\QueryHelper::decompose($query, true, true)->getAll();
$componentObj->sortCollection($eventsCollection, $sort['sort']);

foreach ($eventsCollection as $event) {
    $arNeededUsersId[] = $event->getHost()->getValue();

    $arRow = [
        'data' => [
            'ID' => $event->getId(),
            'NAME' => $event->getName(),
            'IBLOCK_SECTION_ID' => $arCategoriesName[$event->getIblockSectionId()],
            'PLACE' => $event->getPlace()->getValue(),
            'HOST' => $event->getHost()->getValue(),
        ],
        'default_action' => [
            'title' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_EVENTS_GRID_ACTIONS_CHOOSE'),
            'onclick' => "BX.Ithive.IPR.IprAddCompetenceAction.Events.showEventList({$event->getId()}, {$arParams['PROGRAM_ID']}, {$arParams['COMPETENCE_ID']}, '{$event->getName()}')"
        ],
        'actions' => [
            [
                'text' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_EVENTS_GRID_ACTIONS_CHOOSE'),
                'onclick' => "BX.Ithive.IPR.IprAddCompetenceAction.Events.showEventList({$event->getId()}, {$arParams['PROGRAM_ID']}, {$arParams['COMPETENCE_ID']}, '{$event->getName()}')"
            ]
        ],
    ];

    foreach ($event->getRequired()->getAll() as $prop) {
        $element = $prop->getElement();

        if (isset($element)) {
            $arRow['data']['REQUIRED'] .= $element->getName() . ';<br>';
        }
    }
    foreach ($event->getRecommended()->getAll() as $prop) {
        $element = $prop->getElement();

        if (isset($element)) {
            $arRow['data']['RECOMMENDED'] .= $element->getName() . ';<br>';
        }
    }

    $arResult['GRID_ROWS'][] = $arRow;
}

if (!empty($arNeededUsersId)) {
    $arUsers = \Bitrix\Main\UserTable::getList([
        'select' => ['ID', 'NAME', 'LAST_NAME'],
        'filter' => ['ID' => $arNeededUsersId]
    ]);

    while ($user = $arUsers->fetch()) {
        $arUsersInfo[$user['ID']] = $user;
    }

    foreach ($arResult['GRID_ROWS'] as &$row) {
        if (!empty($row['data']['HOST'])) {
            $userId = $arUsersInfo[$row['data']['HOST']]['ID'];
            $userFullName = CUser::FormatName(\CSite::GetNameFormat(), $arUsersInfo[$row['data']['HOST']], true, false);
            $row['data']['HOST'] = "<a href='/company/personal/user/{$userId}/'>$userFullName</a>";
        }
    }
}
//end region
$queryTotalCount = $componentObj->getQueryTotalCount($iblockEventsEntity, $filter);
$nav->setRecordCount($queryTotalCount);
$arResult['NAV'] = $nav;
