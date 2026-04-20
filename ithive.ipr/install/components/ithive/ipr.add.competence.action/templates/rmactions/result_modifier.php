<?php

use Bitrix\Iblock\IblockTable;
use Bitrix\Main\Application;
use Bitrix\Main\Config\Option;
use Bitrix\Main\Localization\Loc;

$componentObj = $this->getComponent();
$arUsersInfo = [];
$arNeededUsersId = [];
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
if (! ($USER->IsAdmin() || CSite::InGroup([Option::get('ithive.ipr', 'ipr_group')])) ) {
    $filter[] = [
        'LOGIC' => 'OR',
        ['=PRIVATE.VALUE' => $arResult['CUR_USER']],
        ['=PRIVATE.VALUE' => false],
    ];
}

$arResult['FILTER_ID'] = "filter_program_choose_rmaction_{$arParams['PROGRAM_ID']}_{$arParams['COMPETENCE_ID']}_{$arResult['CUR_USER']}";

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
}

$arResult['FILTER_FIELDS'] = [
    [
        'id' => 'NAME',
        'name' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_RMACTIONS_FILTER_NAME'),
        'type' => 'text',
        'default' => true
    ],
    [
        'id' => 'DETAIL',
        'name' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_RMACTIONS_FILTER_DETAIL'),
        'type' => 'text',
        'default' => true
    ],
    [
        'id' => 'REQUIRED',
        'name' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_RMACTIONS_COLUMN_FILTER_REQUIRED'),
        'type' => 'entity_selector',
        'default' => true,
        'params' => [
            'multiple' => 'Y',
            'dialogOptions' => [
                'items' => $arFilterCompetencies,
                'tabs' => [
                    ['id' => 'filter-competencies', 'title' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_RMACTIONS_COLUMN_FILTER_COMPETENCIES')]
                ],
                'showAvatars' => false,
                'dropdownMode' => true,
                'height' => 250,
            ]
        ],
    ],
    [
        'id' => 'RECOMMENDED',
        'name' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_RMACTIONS_COLUMN_FILTER_RECOMMENDED'),
        'type' => 'entity_selector',
        'default' => true,
        'params' => [
            'multiple' => 'Y',
            'dialogOptions' => [
                'items' => $arFilterCompetencies,
                'tabs' => [
                    ['id' => 'filter-competencies', 'title' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_RMACTIONS_COLUMN_FILTER_COMPETENCIES')]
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
        "name" => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_RMACTIONS_COLUMN_FILTER_RECOMMENDED'),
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
    if ($key === 'DETAIL') {
        $filter['DETAIL_TEXT'] = '%' . $value . '%';
    }
    if ($key === 'REQUIRED') {
        $filter['REQUIRED.VALUE'] = $value;
    }
    if ($key === 'RECOMMENDED') {
        $filter['RECOMMENDED.VALUE'] = $value;
    }
}
if (isset($filterData['NAME']) && !empty($filterData['NAME'])) {
    $filter['%=NAME'] = '%' . $filterData['NAME'] . '%';
} elseif (!isset($filterData['NAME']) && isset($filterData['FIND'])) {
    $filter['%=NAME'] = '%' . $filterData['FIND'] . '%';
}
//end region

//region init grid options
$arResult['GRID_ID'] = "program_choose_rmaction_{$arParams['PROGRAM_ID']}_{$arParams['COMPETENCE_ID']}_{$arResult['CUR_USER']}";
$gridOptions = new Bitrix\Main\Grid\Options($arResult['GRID_ID']);
$sort = $gridOptions->GetSorting(['sort' => ['ID' => 'DESC'], 'vars' => ['by' => 'by', 'order' => 'order']]);
$navParams = $gridOptions->GetNavParams();

$nav = new Bitrix\Main\UI\PageNavigation('program_choose_rmaction_' . $arResult['CUR_USER']);
$nav->allowAllRecords(true)
    ->setPageSize($navParams['nPageSize'])
    ->initFromUri();
//end region

//region init columns of table
$arResult['COLUMNS'] = [
    ['id' => 'NAME', 'name' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_RMACTIONS_COLUMN_NAME'), 'sort' => 'NAME', 'default' => true],
    ['id' => 'DETAIL', 'name' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_RMACTIONS_COLUMN_DETAIL'), 'sort' => 'DETAIL_TEXT'],
    ['id' => 'REQUIRED', 'name' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_RMACTIONS_COLUMN_FILTER_PRESET_REQUIRED'), 'default' => true],
    ['id' => 'RECOMMENDED', 'name' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_RMACTIONS_COLUMN_FILTER_PRESET_RECOMMENDED'), 'default' => true],
];
//end regionQueryHelper::decompose

//region init table data
$iblockRmactionsEntity = IblockTable::compileEntity('IthiveIprRmactions');

$query = $iblockRmactionsEntity->getDataClass()::query()
    ->setSelect([
        'ID', 'NAME', 'DETAIL_TEXT', 'REQUIRED.ELEMENT', 'RECOMMENDED.ELEMENT'
    ])
    ->setFilter($filter)
    ->setOffset($nav->getOffset())
    ->setLimit($nav->getLimit());

$rmsCollection = Bitrix\Main\ORM\Query\QueryHelper::decompose($query, true, true)->getAll();
$componentObj->sortCollection($rmsCollection, $sort['sort']);

foreach ($rmsCollection as $rmaction) {
    $arRow = [
        'data' => [
            'ID' => $rmaction->getId(),
            'NAME' => $rmaction->getName(),
            'DETAIL' => $rmaction->getDetailText(),
        ],
        'default_action' => [
            'title' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_RMACTIONS_GRID_ACTIONS_CHOOSE'),
            'onclick' => "BX.Ithive.IPR.IprAddCompetenceAction.Rmaction.selectRmaction({$rmaction->getId()}, '{$rmaction->getName()}', {$arResult['CUR_USER']})"
        ],
        'actions' => [
            [
                'text' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_RMACTIONS_GRID_ACTIONS_CHOOSE'),
                'onclick' => "BX.Ithive.IPR.IprAddCompetenceAction.Rmaction.selectRmaction({$rmaction->getId()}, '{$rmaction->getName()}', {$arResult['CUR_USER']})"
            ]
        ],
    ];

    foreach ($rmaction->getRequired()->getAll() as $prop) {
        $arRow['data']['REQUIRED'] .= $prop->getElement()->getName() . ';<br>';
    }
    foreach ($rmaction->getRecommended()->getAll() as $prop) {
        $arRow['data']['RECOMMENDED'] .= $prop->getElement()->getName() . ';<br>';
    }

    $arResult['GRID_ROWS'][] = $arRow;
}
//end region

$queryTotalCount = $componentObj->getQueryTotalCount($iblockRmactionsEntity, $filter);
$nav->setRecordCount($queryTotalCount);
$arResult['NAV'] = $nav;
