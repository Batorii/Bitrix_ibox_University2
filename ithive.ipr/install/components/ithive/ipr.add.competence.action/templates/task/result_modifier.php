<?php

use Bitrix\Main\Application;
use Bitrix\Main\Localization\Loc;

\Bitrix\Main\Loader::includeModule('socialnetwork');
\Bitrix\Main\Loader::includeModule('tasks');

$componentObj = $this->getComponent();
$neededUsersId = [];
$arUsersData = [];
$arProjectsData = [];
$arResult['GRID_ROWS'] = [];
$arResult['CUR_USER'] = \Bitrix\Main\Engine\CurrentUser::get()->getId();

$requestData = Application::getInstance()->getContext()->getRequest();
$arPostParams = $requestData->getPostList()->toArray();
$arGetParams = $requestData->getQueryList()->toArray();

$resProjects = \Bitrix\Socialnetwork\WorkgroupTable::getList([
    'select' => ['ID', 'NAME']
]);
while($project = $resProjects->fetch()) {
    $arProjectsData[$project['ID']] = [
        'ID' => $project['ID'],
        'NAME' => $project['NAME']
    ];
}

//region init filter fields
$arResult['FILTER_ID'] = "filter_program_choose_task_{$arParams['PROGRAM_ID']}_{$arParams['COMPETENCE_ID']}_{$arResult['CUR_USER']}";

$arResult['FILTER_FIELDS'] = [
    [
        'id' => 'TITLE',
        'name' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_TASK_COLUMN_NAME'),
        'type' => 'text',
        'default' => true
    ],
    [
        'id' => 'PROJECT',
        'name' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_TASK_FILTER_PROJECT'),
        'type' => 'dest_selector',
        'params' => array (
            'context' => 'TASKS_FILTER_GROUP_ID',
            'multiple' => 'Y',
            'contextCode' => 'SG',
            'enableUsers' => 'N',
            'enableSonetgroups' => 'Y',
            'enableDepartments' => 'N',
            'departmentSelectDisable' => 'Y',
            'allowAddSocNetGroup' => 'N',
            'isNumeric' => 'Y',
            'prefix' => 'SG',
        )
    ],
    [
        'id' => 'RESPONSIBLE',
        'name' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_TASK_COLUMN_RESPONSIBLE'),
        'type' => 'dest_selector',
        'default' => true,
        'params' => [
            'multiple' => 'Y',
            'contextCode' => 'U',
            'departmentSelectDisable' => 'Y'
        ]
    ],
    [
        'id' => 'USER_CREATED',
        'name' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_TASK_COLUMN_USER_CREATED'),
        'type' => 'dest_selector',
        'default' => true,
        'params' => [
            'multiple' => 'Y',
            'contextCode' => 'U',
            'departmentSelectDisable' => 'Y'
        ]
    ],
    [
        'id' => 'DEADLINE',
        'name' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_TASK_COLUMN_DEADLINE'),
        'type' => 'date',
        'default' => true
    ],
    [
        'id' => 'STATUS',
        'name' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_TASK_COLUMN_FILTER_STATUS'),
        'type' => 'entity_selector',
        'default' => true,
        'params' => [
            'multiple' => 'Y',
            'dialogOptions' => [
                'items' => [
                    [
                        'id' => \CTasks::STATE_NEW,
                        'title' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_TASK_FILTER_VALUE_STATUS_NEW'),
                        'entityId' => 'my-entity',
                        'tabs' => 'filter-statuses'
                    ],
                    [
                        'id' => \CTasks::STATE_PENDING,
                        'title' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_TASK_FILTER_VALUE_STATUS_PENDING'),
                        'entityId' => 'my-entity',
                        'tabs' => 'filter-statuses'
                    ],
                    [
                        'id' => \CTasks::STATE_IN_PROGRESS,
                        'title' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_TASK_FILTER_VALUE_STATUS_IN_PROGRESS'),
                        'entityId' => 'my-entity',
                        'tabs' => 'filter-statuses'
                    ]

                ],
                'tabs' => [
                    ['id' => 'filter-statuses', 'title' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_TASK_COLUMN_FILTER_STATUS')]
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
        "name" => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_TASK_PRESET_FILTER_WORK'),
        "default" => true,
        "fields" => [
            'STATUS'=> [
                \CTasks::STATE_NEW,
                \CTasks::STATE_PENDING,
                \CTasks::STATE_IN_PROGRESS
            ],
            "STATUS_name" => [
                Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_TASK_FILTER_VALUE_STATUS_NEW'),
                Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_TASK_FILTER_VALUE_STATUS_PENDING'),
                Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_TASK_FILTER_VALUE_STATUS_IN_PROGRESS')
            ]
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

if (isset($arPostParams['usedResourcesId']) && !empty($arPostParams['usedResourcesId'])) {
    $arResult['PROGRAM_USED_ACTIONS'] = array_merge($arResult['PROGRAM_USED_ACTIONS'], $arPostParams['usedResourcesId']);
}
$filter = [
    '!ID' => $arResult['PROGRAM_USED_ACTIONS'],
    'MEMBERS.USER_ID' => [$arResult['CUR_USER']],
    '=STATUS' => [\CTasks::STATE_NEW, \CTasks::STATE_PENDING, \CTasks::STATE_IN_PROGRESS]
];

foreach ($filterData as $key => $value) {

    if ($key === 'RESPONSIBLE') {
        foreach ($value as $userId) {
            $filter['RESPONSIBLE_ID'][] = substr($userId, 1);
        }
    }

    if ($key === 'USER_CREATED') {
        foreach ($value as $userId) {
            $filter['CREATED_BY'][] = substr($userId, 1);
        }
    }

    if ($key === 'PROJECT') {
        foreach ($value as $groupId) {
            $filter['GROUP_ID'][] = $groupId;
        }
    }

    if ($key === 'DEADLINE_from') {
        $filter['>=DEADLINE'] = $value;
    }

    if ($key === 'DEADLINE_to') {
        $filter['<=DEADLINE'] = $value;
    }

    if ($key === 'STATUS') {
        $filter['=STATUS'] = $value;
    }
}
if (isset($filterData['TITLE']) && !empty($filterData['TITLE'])) {
    $filter['%=TITLE'] = '%' . $filterData['TITLE'] . '%';
} elseif (!isset($filterData['TITLE']) && isset($filterData['FIND'])) {
    $filter['%=TITLE'] = '%' . $filterData['FIND'] . '%';
}
//end region

//region init grid options
$arResult['GRID_ID'] = "program_choose_task_{$arParams['PROGRAM_ID']}_{$arParams['COMPETENCE_ID']}_{$arResult['CUR_USER']}";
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
    ['id' => 'TITLE', 'name' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_TASK_COLUMN_NAME'), 'sort' => 'TITLE', 'default' => true],
    ['id' => 'PROJECT', 'name' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_TASK_COLUMN_PROJECT'), 'default' => true],
    ['id' => 'RESPONSIBLE', 'name' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_TASK_COLUMN_RESPONSIBLE'), 'default' => true],
    ['id' => 'CREATED_BY', 'name' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_TASK_COLUMN_USER_CREATED'), 'default' => true],
    ['id' => 'DEADLINE', 'name' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_TASK_COLUMN_DEADLINE'), 'default' => true],
    ['id' => 'ACTIVITY_DATE', 'name' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_TASK_COLUMN_ACTIVITY_DATE'), 'sort' => 'ACTIVITY_DATE', 'default' => true],
];
//end region

//region init table data
$taskEntity = \Bitrix\Tasks\Internals\TaskTable::getEntity();

$query = $taskEntity->getDataClass()::query()
    ->setSelect([
        'ID',
        'TITLE',
        'GROUP_ID',
        'DEADLINE',
        'RESPONSIBLE_ID',
        'CREATED_BY',
        'ACTIVITY_DATE'
    ])
    ->setFilter($filter)
    ->setOffset($nav->getOffset())
    ->setLimit($nav->getLimit());

$tasksCollection = Bitrix\Main\ORM\Query\QueryHelper::decompose($query, true, true)->getAll();
$componentObj->sortCollection($tasksCollection, $sort['sort']);

foreach ($tasksCollection as $task) {

    $neededUsersId[] = $task->getResponsibleId();
    $neededUsersId[] = $task->getCreatedBy();
    $projectId = $task->getGroupId();
    $taskName = "<a href='/company/personal/user/{$arResult['CUR_USER']}/tasks/task/view/{$task->getId()}/'>{$task->getTitle()}</a>";

    $arRow = [
        'data' => [
            'ID' => $task->getId(),
            'TITLE' => $taskName,
            'PROJECT' => $arProjectsData[$projectId]['NAME'],
            'DEADLINE' => $task->getDeadline(),
            'RESPONSIBLE' => $task->getResponsibleId(),
            'CREATED_BY' => $task->getCreatedBy(),
            'ACTIVITY_DATE' => $task->getActivityDate()
        ],
        'default_action' => [
            'title' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_TASK_GRID_ACTIONS_CHOOSE'),
            'onclick' => "BX.Ithive.IPR.IprAddCompetenceAction.Task.selectTask({$task->getId()}, '{$task->getTitle()}', '{$task->getDeadline()}', {$arResult['CUR_USER']})"
        ],
        'actions' => [
            [
                'text' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_TASK_GRID_ACTIONS_CHOOSE'),
                'onclick' => "BX.Ithive.IPR.IprAddCompetenceAction.Task.selectTask({$task->getId()}, '{$task->getTitle()}', '{$task->getDeadline()}', {$arResult['CUR_USER']})"
            ]
        ],
    ];

    $arResult['GRID_ROWS'][] = $arRow;
}
//end region

//region get users data
$resUsers = \Bitrix\Main\UserTable::getList([
    'select' => ['ID', 'NAME', 'LAST_NAME'],
    'filter' => ['ID' => $neededUsersId]
]);
while ($user = $resUsers->fetch()) {
    $arUsersData[$user['ID']] = [
        'ID' => $user['ID'],
        'NAME' => $user['NAME'],
        'LAST_NAME' => $user['LAST_NAME'],
    ];
}
//end region

//region init users name
foreach ($arResult['GRID_ROWS'] as &$row) {
    if (!empty($row['data']['RESPONSIBLE'])) {
        $userId = $arUsersData[$row['data']['RESPONSIBLE']]['ID'];
        $userFullName = "{$arUsersData[$row['data']['RESPONSIBLE']]['NAME']} {$arUsersData[$row['data']['RESPONSIBLE']]['LAST_NAME']}";
        $row['data']['RESPONSIBLE'] = "<a href='/company/personal/user/{$userId}/'>$userFullName</a>";
    }
    if (!empty($row['data']['CREATED_BY'])) {
        $userId = $arUsersData[$row['data']['CREATED_BY']]['ID'];
        $userFullName = "{$arUsersData[$row['data']['CREATED_BY']]['NAME']} {$arUsersData[$row['data']['CREATED_BY']]['LAST_NAME']}";
        $row['data']['CREATED_BY'] = "<a href='/company/personal/user/{$userId}/'>$userFullName</a>";
    }
}
//end region
$queryTotalCount = $componentObj->getQueryTotalCount($taskEntity, $filter);
$nav->setRecordCount($queryTotalCount);

$arResult['NAV'] = $nav;
