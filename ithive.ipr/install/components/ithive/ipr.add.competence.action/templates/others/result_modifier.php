<?php

use Bitrix\Iblock\IblockTable;
use Bitrix\Main\Application;
use Bitrix\Main\Config\Option;
use Bitrix\Main\Localization\Loc;

$componentObj = $this->getComponent();
$arDepartments = [];
$arResult['GRID_ROWS'] = [];
$arResult['CUR_USER'] = \Bitrix\Main\Engine\CurrentUser::get()->getId();

$requestData = Application::getInstance()->getContext()->getRequest();
$arPostParams = $requestData->getPostList()->toArray();

//region get departments list
$departmentsData = CIntranetUtils::getSubStructure(0, false)['DATA'];
foreach ($departmentsData as $department) {
    $arDepartments[$department['ID']] = [
        'ID' => $department['ID'],
        'NAME' => $department['NAME'],
    ];
}
//end region

//region init grid options
$arResult['GRID_ID'] = "program_choose_consultant_{$arParams['PROGRAM_ID']}_{$arParams['COMPETENCE_ID']}_{$arResult['CUR_USER']}";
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
    ['id' => 'EMPLOYEE', 'name' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_OTHERS_COLUMN_EMPLOYEE'), 'default' => true],
    ['id' => 'POSITION', 'name' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_OTHERS_COLUMN_POSITION'), 'default' => true],
    ['id' => 'DEPARTMENT', 'name' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_OTHERS_COLUMN_DEPARTMENT'), 'default' => true],
];
//end region

//region init table data
$compId = $arPostParams['competenceId'];
$mentors = $arResult['OTHERS_MENTORS'][$compId] ? $arResult['OTHERS_MENTORS'][$compId]['ACT_ID_VALUE'] : [];

if (isset($arPostParams['usedResourcesId']) && !empty($arPostParams['usedResourcesId'])) {
    $mentors = array_merge($mentors, $arPostParams['usedResourcesId']);
}

$filter = ['!ID' => $mentors, 'ACTIVE' => 'Y', '=UF_COMP_SUPPORT' => $compId];

$usersEntity = \Bitrix\Main\UserTable::getEntity();
$query = $usersEntity->getDataClass()::query()
    ->setSelect([
        'ID', 'NAME', 'LAST_NAME', 'WORK_POSITION', 'UF_DEPARTMENT', 'PERSONAL_PHOTO'
    ])
    ->setFilter($filter)
    ->setOffset($nav->getOffset())
    ->setLimit($nav->getLimit());

$consultantsCollection = Bitrix\Main\ORM\Query\QueryHelper::decompose($query, true, true);

foreach ($consultantsCollection as $consultant) {

    $consultantFullName = $consultant['NAME'] . ' ' . $consultant['LAST_NAME'];
    $consultantLink = "<a href='/company/personal/user/{$consultant['ID']}/'>{$consultantFullName}</a>";

    $strUserDepartments = '';
    foreach ($consultant['UF_DEPARTMENT'] as $depId) {
        if ($strUserDepartments === '') {
            $strUserDepartments .= $arDepartments[$depId]['NAME'];
        } else {
            $strUserDepartments .= ' / ' . $arDepartments[$depId]['NAME'];
        }
    }

    $avatarLink = \CFile::GetPath($consultant->getPersonalPhoto());

    $arRow = [
        'data' => [
            'ID' => $consultant->getId(),
            'EMPLOYEE' => $consultantLink,
            'POSITION' => $consultant->getWorkPosition(),
            'DEPARTMENT' => $strUserDepartments,
        ],
        'default_action' => [
            'title' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_OTHERS_GRID_ACTIONS_CHOOSE'),
            'onclick' => "BX.Ithive.IPR.IprAddCompetenceAction.Others.addConsultant({$consultant->getId()}, '{$consultantFullName}', '{$avatarLink}')"
        ],
        'actions' => [
            [
                'text' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_OTHERS_GRID_ACTIONS_CHOOSE'),
                'onclick' => "BX.Ithive.IPR.IprAddCompetenceAction.Others.addConsultant({$consultant->getId()}, '{$consultantFullName}', '{$avatarLink}')"
            ]
        ],
    ];

    $arResult['GRID_ROWS'][] = $arRow;
}
//end region
$queryTotalCount = $componentObj->getQueryTotalCount($usersEntity, $filter);
$nav->setRecordCount($queryTotalCount);
$arResult['NAV'] = $nav;
