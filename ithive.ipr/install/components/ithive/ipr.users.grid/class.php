<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) {
    die();
}
/** @var CBitrixComponent $this */
/** @var array $this->arParams */
/** @var array $this->arResult */
/** @var string $componentPath */
/** @var string $componentName */
/** @var string $componentTemplate */
/** @global CDatabase $DB */
/** @global CUser $USER */
/** @global CMain $APPLICATION */

use Bitrix\Main\ArgumentException;
use Bitrix\Main\Config\Option;
use Bitrix\Main\Context;
use Bitrix\Main\Localization\Loc;
use Bitrix\Iblock\SectionTable;
use Bitrix\Main\ObjectPropertyException;
use Bitrix\Main\SystemException;
use Bitrix\Main\Grid\Options as GridOptions;
use \Bitrix\Main\UI\Filter\Options as FilterOptions;
use Bitrix\Main\UI\PageNavigation;

use Bitrix\Main\UserTable;
use IPR\Competency;

class IprUsersGridComponent extends CBitrixComponent
{
    // region Common

    /**
     * Execute component
     *
     * @return void
     * @throws ArgumentException
     * @throws ObjectPropertyException
     * @throws SystemException
     */
    public function executeComponent()
    {
        $request = self::getParameters();
        $this->arResult['LOGIC'] = $request['LOGIC'];
        $this->arResult['COMPETENCE_TITLE'] = Competency::GetByID($this->arParams['COMPETENCE_ID'])['NAME'];

        if ($this->arParams['IS_MOBILE'] === 'Y') {
            $this->arResult['GRID_ROWS'] = self::getGridRows($request['COMPETENCE_ID'], $request['LOGIC']);
        } else {
            $this->arResult['GRID_ID'] = 'grid_user_list_' . $this->arResult['LOGIC'];
            $this->arResult['GRID_COLUMNS'] = self::getGridColumns();

            $this->arResult['FILTER'] = [
                'FILTER_ID' => $this->arResult['GRID_ID'],
                'GRID_ID' => $this->arResult['GRID_ID'],
                'ENABLE_LABEL' => true,
                'FILTER' => [
                    'USER_ID' => [
                        'id' => 'USER_ID',
                        'name' => Loc::getMessage('USER'),
                        'type' => 'entity_selector',
                        'params' => [
                            'multiple' => 'Y',
                            'dialogOptions' => [
                                'height' => 240,
                                'context' => 'filter',
                                'entities' => [
                                    [
                                        'id' => 'user',
                                        'options' => [
                                            'inviteEmployeeLink' => false,
                                        ],
                                    ],
                                    [
                                        'id' => 'department',
                                    ],
                                ]
                            ],
                        ],
                        'default' => true,
                    ],
                    'DEPARTMENT_ID' => [
                        'id' => 'DEPARTMENT_ID',
                        'name' => Loc::getMessage('DEPARTMENT'),
                        'type' => 'dest_selector',
                        'params' => [
                            'apiVersion' => 3,
                            'context' => 'USER_LIST_FILTER_DEPARTMENT',
                            'multiple' => 'Y',
                            'contextCode' => '',
                            'enableDepartments' => 'Y',
                            'departmentFlatEnable' => 'N',
                            'enableAll' => 'N',
                            'enableUsers' => 'N',
                            'enableSonetgroups' => 'N',
                            'allowEmailInvitation' => 'N',
                            'allowSearchEmailUsers' => 'N',
                            'departmentSelectDisable' => 'N',
                            'isNumeric' => 'N',
                        ],
                        'default' => true,
                    ],
                    'POSITION' => [
                        'id' => 'POSITION',
                        'name' => Loc::getMessage('POSITION'),
                        "filterable" => "%",
                        'default' => true,
                    ],
                ],
            ];
            $this->arResult['GRID_ROWS'] = self::getGridRows($request['COMPETENCE_ID'], $request['LOGIC'], $this->getFilter());

            // Pagination process
            $nav = new PageNavigation($this->arResult['GRID_ID']);
            $nav->allowAllRecords(true)
                ->setPageSize(50)
                ->initFromUri();
            $nav->setRecordCount(count($this->arResult['GRID_ROWS']));
            $this->arResult['NAV_OBJECT'] = $nav;
            if (!$nav->allRecordsShown()) {
                $nav->getCurrentPage();
            }
            $currentPage = $nav->getCurrentPage();
            $pageSize = $nav->getPageSize();
            $offset = ($currentPage - 1) * $pageSize;
            $myDataArray = array_slice($this->arResult['GRID_ROWS'], $offset, $pageSize);
            $this->arResult['GRID_ROWS'] = $myDataArray;
            $this->arResult['ROWS_COUNT'] = count($this->arResult['GRID_ROWS']);
        }

        $this->includeComponentTemplate();
    }

    protected function getFilter()
    {
        $arFilter = [];
        $filterOption = new FilterOptions($this->arResult['FILTER']['FILTER_ID']);
        $filterData = $filterOption->getFilter([]);

        if ($filterData['DEPARTMENT_ID']) {
            $depIds = [];
            foreach ($filterData['DEPARTMENT_ID'] as $strDep) {
                $depIds[] = str_replace('DR', '', $strDep);
            }
            $dbMargins = SectionTable::getList([
                'select' => [
                    'LEFT_MARGIN',
                    'RIGHT_MARGIN',
                ],
                'filter' => [
                    '=ID' => $depIds,
                ],
            ]);
            $arMarginsFilter = [];
            while ($item = $dbMargins->fetch()) {
                $arMarginsFilter[] = [
                    '>=LEFT_MARGIN' => $item['LEFT_MARGIN'],
                    '<=RIGHT_MARGIN' => $item['RIGHT_MARGIN'],
                ];
            }
            if ($arMarginsFilter) {
                $arMarginsFilter['LOGIC'] = 'OR';
                $arMarginsFilter = [
                    '=IBLOCK_ID' => Option::get('intranet', 'iblock_structure', 0),
                    $arMarginsFilter,
                ];
            } else {
                $arMarginsFilter['=ID'] = -1;
            }

            $dbDeps = SectionTable::getList([
                'select' => [
                    'ID',
                ],
                'filter' => $arMarginsFilter,
            ]);
            $depIds = [];
            while ($item = $dbDeps->fetch()) {
                $depIds[] = $item['ID'];
            }

            if (!$depIds) {
                $depIds[] = -1;
            }
            $arFilter['=UF_DEPARTMENT'] = $depIds;
        }
        if ($filterData['USER_ID']) {
            $arFilter['=ID'] = $filterData['USER_ID'];
        }
        if ($filterData['POSITION']) {
            $arFilter['%WORK_POSITION'] = $filterData['POSITION'];
        }

        if ($filterData['FIND']) {
            $fio = explode(' ', $filterData['FIND']);

            if (isset($fio[0])) {
                $arFilter['=LAST_NAME'] = $fio[0];
            }

            if (isset($fio[1])) {
                $arFilter['=NAME'] = $fio[1];
            }

            if (isset($fio[2])) {
                $arFilter['=SECOND_NAME'] = $fio[2];
            }
        }

        return $arFilter;
    }

    // endregion

    // region Logic
    /**
     * Get parameters from request
     *
     * @return array
     */
    private static function getParameters(): array
    {
        return Context::getCurrent()->getRequest()->toArray();
    }

    /**
     * Get users list
     *
     * @param $competenceId
     * @param $logic - [OWNER OR EXPERT OR PROGRESS]
     * @param $additionalFilter
     * @return array
     */
    private static function getUsersList($competenceId, $logic, $additionalFilter = []): array
    {
        $usersList = [];
        switch ($logic)
        {
            case 'OWNER':
                $usersList = Competency::getOwnersList($competenceId, $additionalFilter);
                break;
            case 'EXPERT':
                $usersList = Competency::GetConsultUsersList($competenceId, '', $additionalFilter);
                break;
            case 'PROGRESS':
                $usersList = Competency::GetTargetUsersList($competenceId, $additionalFilter);
                break;
        }
        return $usersList;
    }

    /**
     * Get grid columns
     *
     * @return array[]
     */
    private static function getGridColumns(): array
    {
        return [
            [
                'id' => 'USER',
                'name' => Loc::getMessage('USER'),
                'sort' => false,
                'default' => true
            ],
            [
                'id' => 'DEPARTMENT',
                'name' => Loc::getMessage('DEPARTMENT'),
                'sort' => false,
                'default' => true
            ]
        ];
    }

    /**
     * Get grid rows
     *
     * @param $competenceId
     * @param $logic
     * @param $additionalFilter
     * @return array
     * @throws ArgumentException
     * @throws ObjectPropertyException
     * @throws SystemException
     */
    private function getGridRows($competenceId, $logic, $additionalFilter = []): array
    {
        $usersList = self::getUsersList($competenceId, $logic, $additionalFilter);
        $departmentsListId = self::getDepartmentsListIdFromUsersList($usersList);
        $departmentList = self::getDepartmentsList($departmentsListId);
        self::addDepartmentsNameToUsersList($usersList, $departmentList);
        $data = [];
        foreach ($usersList as $userData) {
            if ($this->arParams['IS_MOBILE']) {

                $data[] = [
                    'AVATAR' => CFile::GetFileArray($userData['PERSONAL_PHOTO'])['SRC'] ? : '',
                    'FULL_NAME' => $userData['LAST_NAME'].' '.$userData['NAME'],
                    'POSITION' => $userData['WORK_POSITION'] ? : ''
                ];

            } else {

                $userHTML = '';

                $userHTML = $userHTML . '
                <div class="users_grid__row">
                    <div class="avatar_container">
                ';

                $src = '';
                if ($userData['PERSONAL_PHOTO']) {
                    $src = "'".CFile::GetFileArray($userData['PERSONAL_PHOTO'])['SRC']."'";
                }

                if ($src) {
                    $userHTML = $userHTML . '
                    <div class="avatar_user" style="background-image: url('.$src.')"></div>
                    ';
                } else {
                    $userHTML = $userHTML . '
                    <div class="avatar_empty"></div>
                    ';
                }

                $userHTML = $userHTML . '
                    </div>    
                ';

                $userHTML = $userHTML . '
                <a class="link" href="/company/personal/user/' .$userData['ID'].'/">'.$userData['LAST_NAME'].' '.$userData['NAME'].'</a>
                ';

                $userHTML = $userHTML . '
                </div>    
                ';

                $data[] = [
                    'id' => $userData['ID'],
                    'data' => [
                        'USER' => $userHTML,
                        'DEPARTMENT' => $userData['DEPARTMENT_NAME'] ? : '',
                        'POSITION' => $userData['WORK_POSITION'] ? : ''
                    ]
                ];

            }
        }
        return $data;
    }

    /**
     * Get departments list id from users list
     *
     * @param $usersList
     * @return void
     */
    private static function getDepartmentsListIdFromUsersList($usersList): array
    {
        $departmentsListId = [];
        foreach ($usersList as $userData) {
            if (count($userData['UF_DEPARTMENT'])) {
                $departmentsListId[] = current($userData['UF_DEPARTMENT']);
            }
        }
        return $departmentsListId;
    }

    /**
     * Get departments [NAME, ID]
     *
     * @param $departmentsListId
     * @return array
     * @throws ArgumentException
     * @throws ObjectPropertyException
     * @throws SystemException
     */
    private static function getDepartmentsList($departmentsListId): array
    {
        $departmentsList = [];
        $res = SectionTable::getList([
            'select' => [
                'NAME',
                'ID'
            ],
            'filter' => [
                'ID' => $departmentsListId
            ]
        ]);
        while ($row = $res->fetch())
        {
            $departmentsList[$row['ID']] = $row['NAME'];
        }
        return $departmentsList;

    }

    /**
     * Add departments names for user data
     *
     * @param $usersList
     * @param $departmentList
     * @return void
     */
    private static function addDepartmentsNameToUsersList(&$usersList, $departmentList)
    {
        foreach ($usersList as &$userData) {
            if (count($userData['UF_DEPARTMENT'])) {
                $userData['DEPARTMENT_NAME'] = $departmentList[current($userData['UF_DEPARTMENT'])];
            }
        }
    }

    // endregion
}
