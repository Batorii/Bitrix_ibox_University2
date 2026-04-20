<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Main\LoaderException;
use Bitrix\Main\SystemException;
use Bitrix\Main\ArgumentException;
use Bitrix\Main\ObjectPropertyException;
use \Bitrix\Main\Config\Option;
use Bitrix\Iblock\SectionTable;
use Bitrix\Main\Error;
use Bitrix\Main\Loader;
use Bitrix\Main\UserTable;
use Bitrix\Main\Grid\Options as GridOptions;
use Bitrix\Main\UI\Filter\Options as FilterOptions;
use Bitrix\Main\ErrorCollection;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\UI\PageNavigation;
use Bitrix\Main\Engine\Contract\Controllerable;
use \Bitrix\Iblock\Elements\ElementIthiveIprTable;
use \IPR\Helpers\PublicUI;
use \IPR\Position;
use \Bitrix\Main\Engine\CurrentUser;


/**
 * class view filter and grid dashboard
 */
class TestDashboardListComponent extends \CBitrixComponent
{
# region Properties
    /**
     * @var
     */
    private $errors;

    /**
     * @var string
     */
    private static $componentId = 'ipr_tests_dashboard';
    /**
     * @var string
     */
    private static $componentTemplate = '.default';
    /**
     * @var string
     */
    private static $MODULE_ID = 'ithive.ipr';

    /**
     * @var
     */
    private static $gridOptions;
    /**
     * @var
     */
    private static $arFilter;
    /**
     * @var
     */
    private static $arSort;
    /**
     * @var
     */
    private static $navObject;
    /**
     * @var
     */
    private static $navParams;

# endregion

    /**
     * @param $component
     */
    public function __construct($component = null)
    {
        parent::__construct($component);
    }




# region Filter

    /**
     * Get filter fields
     *
     * @return array|null
     */
    private function getFilterColumnList(): ?array
    {
        return [
            [
                'id' => "UF_DEPARTMENT",
                'name' => Loc::getMessage("IPR_DASHBOARD_FILTER_DEPT"),
                'type' => 'entity_selector',
                "default" => true,
                'params' => [
                    'multiple' => 'Y',
                    'dialogOptions' => [
                        'showAddButton' => true,
                        'showTextBox' => false,
                        'recentTabOptions' => ['visible' => false], //hide recent tab by default...
                        'context' => 'ithive-competences',
                        'entities' => [
                            [
                                'id' => 'department',
                                'options' => [
                                    'selectMode' => 'usersAndDepartments'
                                ]
                            ],
                        ],
                    ],
                ],
            ],
            [
                "id" => "PERSONAL_GENDER",
                "name" => Loc::getmessage("IPR_DASHBOARD_FILTER_PERSONAL_GENDER"),
                "type" => "list",
                "params" => ["multiple" => "N"],
                "default" => false,
                "items" => [
                    'M' => Loc::getMessage("MALE"),
                    'F' => Loc::getMessage("FEMALE"),
                ],
                "sort" => 900,

            ],
            [
                "id" => "PERSONAL_CITY",
                "name" => Loc::getmessage("IPR_DASHBOARD_FILTER_PERSONAL_CITY"),
                "type" => "string",
                "default" => false,
                "sort" => 1000
            ],
            [
                "id" => "EMAIL",
                "name" => Loc::getmessage("IPR_DASHBOARD_FILTER_PERSONAL_EMAIL"),
                "type" => "string",
                "default" => false,
                "sort" => 600
            ],
            [
                "id" => "PERSONAL_BIRTHDAY",
                "name" => Loc::getmessage("IPR_DASHBOARD_FILTER_PERSONAL_PERSONAL_BIRTHDAY"),
                "type" => "date",
                "default" => false,
                "sort" => 800,
                "exclude" => [
                    \Bitrix\Main\UI\Filter\DateType::LAST_7_DAYS,
                    \Bitrix\Main\UI\Filter\DateType::LAST_30_DAYS,
                    \Bitrix\Main\UI\Filter\DateType::LAST_60_DAYS,
                    \Bitrix\Main\UI\Filter\DateType::LAST_90_DAYS,
                    \Bitrix\Main\UI\Filter\DateType::CURRENT_DAY,
                    \Bitrix\Main\UI\Filter\DateType::YESTERDAY,
                    \Bitrix\Main\UI\Filter\DateType::TOMORROW,
                    \Bitrix\Main\UI\Filter\DateType::NEXT_WEEK,
                    \Bitrix\Main\UI\Filter\DateType::NEXT_MONTH,
                    \Bitrix\Main\UI\Filter\DateType::QUARTER,
                    \Bitrix\Main\UI\Filter\DateType::CURRENT_QUARTER,
                    \Bitrix\Main\UI\Filter\DateType::CURRENT_WEEK,
                    \Bitrix\Main\UI\Filter\DateType::CURRENT_MONTH,
                    \Bitrix\Main\UI\Filter\DateType::CURRENT_MONTH,
                    \Bitrix\Main\UI\Filter\DateType::MONTH,
                    \Bitrix\Main\UI\Filter\DateType::LAST_WEEK,
                    \Bitrix\Main\UI\Filter\DateType::LAST_MONTH,
                    \Bitrix\Main\UI\Filter\DateType::PREV_DAYS,
                    \Bitrix\Main\UI\Filter\DateType::NEXT_DAYS,
                    \Bitrix\Main\UI\Filter\DateType::QUARTER,
                    \Bitrix\Main\UI\Filter\DateType::YEAR,
                ]
            ],
            [
                "id" => "DATE_REGISTER",
                "name" => Loc::getmessage("IPR_DASHBOARD_FILTER_PERSONAL_DATE_REGISTER"),
                "type" => "date",
                "default" => false,
                "sort" => 800,
                "exclude" => [
                    \Bitrix\Main\UI\Filter\DateType::EXACT,
                    \Bitrix\Main\UI\Filter\DateType::LAST_7_DAYS,
                    \Bitrix\Main\UI\Filter\DateType::LAST_30_DAYS,
                    \Bitrix\Main\UI\Filter\DateType::LAST_60_DAYS,
                    \Bitrix\Main\UI\Filter\DateType::LAST_90_DAYS,
                    \Bitrix\Main\UI\Filter\DateType::CURRENT_DAY,
                    \Bitrix\Main\UI\Filter\DateType::YESTERDAY,
                    \Bitrix\Main\UI\Filter\DateType::TOMORROW,
                    \Bitrix\Main\UI\Filter\DateType::NEXT_WEEK,
                    \Bitrix\Main\UI\Filter\DateType::NEXT_MONTH,
                    \Bitrix\Main\UI\Filter\DateType::QUARTER,
                    \Bitrix\Main\UI\Filter\DateType::CURRENT_QUARTER,
                    \Bitrix\Main\UI\Filter\DateType::CURRENT_WEEK,
                    \Bitrix\Main\UI\Filter\DateType::CURRENT_MONTH,
                    \Bitrix\Main\UI\Filter\DateType::CURRENT_MONTH,
                    \Bitrix\Main\UI\Filter\DateType::MONTH,
                    \Bitrix\Main\UI\Filter\DateType::LAST_WEEK,
                    \Bitrix\Main\UI\Filter\DateType::LAST_MONTH,
                    \Bitrix\Main\UI\Filter\DateType::PREV_DAYS,
                    \Bitrix\Main\UI\Filter\DateType::NEXT_DAYS,
                    \Bitrix\Main\UI\Filter\DateType::QUARTER,
                    \Bitrix\Main\UI\Filter\DateType::YEAR,
                ]
            ],
            [
                "id" => "WORK_POSITION",
                "name" => Loc::getmessage("IPR_DASHBOARD_FILTER_PERSONAL_WORK_POSITION"),
                "type" => "string",
                "default" => true,
                "sort" => 1100
            ],
            [
                "id" => "NAME",
                "name" => Loc::getmessage("IPR_DASHBOARD_FILTER_PERSONAL_NAME"),
                "type" => "string",
                "default" => false,
                "sort" => 200
            ],
            [
                "id" => "SECOND_NAME",
                "name" => Loc::getmessage("IPR_DASHBOARD_FILTER_PERSONAL_SECOND_NAME"),
                "type" => "string",
                "default" => false,
                "sort" => 300
            ],
            [
                "id" => "LAST_NAME",
                "name" => Loc::getmessage("IPR_DASHBOARD_FILTER_PERSONAL_LAST_NAME"),
                "type" => "string",
                "default" => false,
                "sort" => 400
            ],
        ];
    }

    /**
     * Get filter presets
     *
     * @return array[]
     */
    private function getFilterPresetlist(): array
    {
        return [];
    }
# endregion

# region Grid
    /**
     * Get grid column list
     *
     * @return array[]
     */
    private function getGridColumnList(): array
    {
        return [
            'EMPLOYEE' => [
                'id' => 'EMPLOYEE',
                'name' => Loc::getMessage('EMPLOYEE'),
                'default' => true
            ],
            'DEVELOPMENT' => [
                'id' => 'DEVELOPMENT',
                'name' => Loc::getMessage('DEVELOPMENT'),
                'default' => true
            ],
            "UF_DEPARTMENT" => [
                'id' => 'UF_DEPARTMENT',
                'name' => Loc::getMessage('DEPARTMENT'),
                'default' => false
            ],
            "EMAIL" => [
                'id' => 'EMAIL',
                'name' => Loc::getMessage('EMAIL'),
                'default' => false
            ],
            "DATE_REGISTER" => [
                'id' => 'DATE_REGISTER',
                'name' => Loc::getMessage('DATE_REGISTER'),
                'default' => false
            ],
            "PERSONAL_BIRTHDAY" => [
                'id' => 'PERSONAL_BIRTHDAY',
                'name' => Loc::getMessage('DATE_BIRTH'),
                'default' => false
            ],
            "PERSONAL_GENDER" => [
                'id' => 'PERSONAL_GENDER',
                'name' => Loc::getMessage('GENDER'),
                'default' => false
            ],
            "PERSONAL_CITY" => [
                'id' => 'PERSONAL_CITY',
                'name' => Loc::getMessage('CITY'),
                'default' => false
            ],
            "WORK_POSITION" => [
                'id' => 'WORK_POSITION',
                'name' => Loc::getMessage('WORK_POSITION'),
                'default' => false
            ],

        ];
    }

    /**
     * Execute component
     *
     * @return void
     */
    public function executeComponent()
    {
        $this->errors = new ErrorCollection();
        $this->arResult = [
            'FILTER' => [
                'ID' => self::$componentId . '___filter',
                'TEMPLATE' => self::$componentTemplate,
                'COLUMNS' => self::getFilterColumnList(),
                'PRESETS' => self::getFilterPresetlist()
            ],
            'GRID' => [
                'ID' => self::$componentId . '___grid',
                'TEMPLATE' => self::$componentTemplate,
                'COLUMNS' => self::getGridColumnList(),
            ]
        ];

        $dataList = $this->getGridRowList();

        $this->arResult['GRID']['ROWS'] = $dataList['DATA'];
        $this->arResult['GRID']['TOTAL_ROWS_COUNT'] = $dataList['TOTAL_ROWS_COUNT'];
        $this->arResult['GRID']['NAV_OBJECT'] = self::$navObject;

        $this->arResult['GRID']['CURRENT_PAGE'] = self::$navObject->getCurrentPage();
        $this->includeComponentTemplate();
    }

    /**
     * Get user data list
     *
     * @return array
     * @throws ArgumentException
     * @throws ObjectPropertyException
     * @throws SystemException
     */
    private function getUserList(): array
    {
        $userList = [];
        $offset = self::$navParams['nPageSize'] * (self::$navParams['iNumPage'] - 1);
        $res = UserTable::getList([
            'select' => [
                'ID',
                'NAME',
                'SECOND_NAME',
                'LAST_NAME',
                'LOGIN',
                'PERSONAL_PHOTO',
                'PERSONAL_GENDER',
                'WORK_POSITION',
                'DATE_REGISTER',
                'PERSONAL_BIRTHDAY',
                'PERSONAL_CITY',
                'EMAIL',
                'UF_DEPARTMENT'
            ],
            'count_total' => true,
            'filter' => self::$arFilter,
            'limit' => self::$navParams['nPageSize'],
            'offset' => $offset
        ]);
        while ($row = $res->fetch()) {
            if (empty($row["PERSONAL_PHOTO"])) {
                switch ($row["PERSONAL_GENDER"]) {
                    case "M":
                        $suffix = "male";
                        break;
                    case "F":
                        $suffix = "female";
                        break;
                    default:
                        $suffix = "unknown";
                }
                $defaultUserPic = CFile::GetPath(
                    Option::get("socialnetwork", "default_user_picture_" . $suffix, false, SITE_ID)
                );
                if (file_exists($defaultUserPic)) {
                    $row["PERSONAL_PHOTO"] = $defaultUserPic;
                } else {
                    $row["PERSONAL_PHOTO"] = '/bitrix/js/ui/icons/b24/images/ui-user.svg';
                }
            } else {
                $row["PERSONAL_PHOTO"] = CFile::GetPath($row['PERSONAL_PHOTO']);
            }
            switch ($row["PERSONAL_GENDER"]) {
                case "M":
                    $gender = Loc::getMessage('MALE');
                    break;
                case "F":
                    $gender = Loc::getMessage('FEMALE');
                    break;
                default:
                    $gender = Loc::getMessage('UNKNOWN');
            }

            $userList['DATA'][$row['ID']] = [
                'ID' => $row['ID'],
                'NAME' => \CUser::FormatName(CSite::GetNameFormat(false), [
                    "NAME" => $row["NAME"],
                    "LAST_NAME" => $row["LAST_NAME"],
                    "SECOND_NAME" => $row["SECOND_NAME"],
                ]),
                "LAST_NAME" => $row["LAST_NAME"],
                "SECOND_NAME" => $row["SECOND_NAME"],
                "LOGIN" => $row["LOGIN"],
                "PERSONAL_PHOTO" => $row["PERSONAL_PHOTO"],
                'WORK_POSITION' => $row['WORK_POSITION'],
                'DATE_REGISTER' => $row['DATE_REGISTER'],
                'PERSONAL_GENDER' => $gender,
                'PERSONAL_BIRTHDAY' => $row['PERSONAL_BIRTHDAY'],
                'PERSONAL_CITY' => $row['PERSONAL_CITY'],
                'EMAIL' => $row['EMAIL'],
                'UF_DEPARTMENT' => $row['UF_DEPARTMENT']
            ];
        }

        self::$navObject->setRecordCount($res->getCount());
        $userList['TOTAL_ROWS_COUNT'] = $res->getCount();
        $userList['VISIBLE_GRID_COLUMNS'] = self::$gridOptions->GetVisibleColumns();

        if (count($userList['VISIBLE_GRID_COLUMNS']) === 0) {
            $userList['VISIBLE_GRID_COLUMNS'] = array_keys($this->getGridColumnList());
        }

        $this->arResult['GRID']['SHOW_MORE_BUTTON'] = false;
        if (self::$navParams['iNumPage'] * self::$navParams['nPageSize'] < $userList['TOTAL_ROWS_COUNT']) {
            $this->arResult['GRID']['SHOW_MORE_BUTTON'] = true;
        }

        return $userList;
    }

    /**
     * Get grid row list
     *
     * @param string $export - export file type
     * @return array
     * @throws ArgumentException
     * @throws ObjectPropertyException
     * @throws SystemException
     */
    private function getGridRowList(string $export = ''): array
    {
        $this->getGridOptions();
        $dataList = [];
        $arDashboardList = [];
        $percent = 0;

        $userList = $this->getUserList();

        $rows = ElementIthiveIprTable::getList(
            [
                'select' => [
                    '*',
                    'CUR_MANAGER_VALUE' => 'CUR_MANAGER.VALUE',
                    'SOTRUDNIK_VALUE' => 'SOTRUDNIK.VALUE',
                    'STATUS_' => 'STATUS.ITEM',
                    'TYPE_VALUE' => 'TYPE.VALUE',
                    'TARGET_POSITION_VALUE' => 'TARGET_POSITION.VALUE'
                ],
                'order' => self::$arSort['sort'],
                'count_total' => 1,
            ]
        );

        while ($row = $rows->fetch()) {
            $arDashboardList[$row['SOTRUDNIK_VALUE']][$row['ID']] = [
                'PROGRESS' => round(\IPR\Action::getIprActionsPercent($row['ID'])),
                'CARD_NAME' => $row['NAME'],
                'CARD_NAME_TRUNCATE' => TruncateText($row['NAME'], 38),
                'STATUS_XML' => $row['STATUS_XML_ID'],
                'STATUS_VALUE' => $row['STATUS_VALUE'],
                'SOTRUDNIK_VALUE' => $row['SOTRUDNIK_VALUE'],
            ];
        }
        foreach ($userList['DATA'] as $userId => &$data) {
            $employee = PublicUI::renderUserInfoBlock(
                $data['PERSONAL_PHOTO'],
                $userId,
                $data['NAME'],
                $data['WORK_POSITION']
            );
            $currentUserID = CurrentUser::get()->getId();
            $userDepartments = [];
            foreach ($data['UF_DEPARTMENT'] as $value) {
                $rowsDep = \CIBlockSection::GetByID($value);
                while ($rowDep = $rowsDep->fetch()) {
                    $userDepartments[$rowDep['ID']] = $rowDep['NAME'];
                }
            }
            $development = "";

            foreach ($arDashboardList as $key => $value) {
                if ($key == $userId) {
                    $development = PublicUI::renderDevelopmentInfoBlock($value);
                }
            }
            $dataList['DATA'][] = [
                'id' => 'ipr_' . $data['ID'],
                'data' => [
                    'EMPLOYEE' => $employee,
                    'DEVELOPMENT' => $development,
                    'UF_DEPARTMENT' => implode(", ", $userDepartments),
                    'EMAIL' => $data['EMAIL'],
                    'DATE_REGISTER' => $data['DATE_REGISTER'],
                    'PERSONAL_BIRTHDAY' => $data['PERSONAL_BIRTHDAY'],
                    'PERSONAL_GENDER' => $data['PERSONAL_GENDER'],
                    'PERSONAL_CITY' => $data['PERSONAL_CITY'],
                    'WORK_POSITION' => $data['WORK_POSITION'],
                ],
                'actions' => [
                    [
                        'html' => '<span>' . Loc::getMessage('OPEN') . '</span>',
                        'onclick' => 'BX.SidePanel.Instance.open("/company/personal/user/' . $currentUserID . '/ipr/show/' . $data['ID'] . '/");',
                        'default' => true,
                        'text' => Loc::getMessage("OPEN_HOVER_TEXT")
                    ]
                ],
                'editable' => [
                    'Y'
                ],
            ];
        }

        $dataList['TOTAL_ROWS_COUNT'] = $userList['TOTAL_ROWS_COUNT'];
        return $dataList;
    }

    /**
     * Get grid and filter options
     *
     * @return void
     * @throws Exception
     */
    private function getGridOptions()
    {
        $gridOptions = new GridOptions(self::$componentId . '___grid');
        self::$gridOptions = $gridOptions;
        self::$arSort = self::$gridOptions->GetSorting(
            ['sort' => ['DATE_CREATE' => 'desc'], 'vars' => ['by' => 'by', 'order' => 'order']]
        );

        self::$navParams = self::$gridOptions->GetNavParams();
        self::$navObject = new PageNavigation(self::$componentId . '___grid');
        self::$navObject->allowAllRecords(true)
            ->setPageSize(self::$navParams['nPageSize'])
            ->initFromUri();

        if (self::$navObject->allRecordsShown()) {
            self::$navParams = false;
        } else {
            self::$navParams['iNumPage'] = self::$navObject->getCurrentPage();
        }
        $request = Bitrix\Main\Context::getCurrent()->getRequest()->toArray();

        if (isset($request['page'])) {
            self::$navParams['iNumPage'] = $request['page'];
        }
        self::$navObject->setCurrentPage(self::$navParams['iNumPage']);

        self::$arFilter = self::getFilter();
    }

# endregion

    /**
     * @param $fieldId
     * @param $fieldValue
     * @return array
     */
    public static function getUsers($fieldId, $fieldValue)
    {
        $arUserIDs = [];
        $arUserFilter = [
            'ACTIVE' => "Y",
            $fieldId => $fieldValue,
        ];
        $elementsResult = UserTable::getList(
            [
                'select' => ['ID', $fieldId],
                'filter' => $arUserFilter,
            ]
        );

        while ($rsUser = $elementsResult->Fetch()) {
            $arUserIDs[] = $rsUser['ID'];
        }
        return $arUserIDs;
    }

    /**
     * @param $filter
     * @return array
     */
    public static function getChildDepartments($filter): array
    {
        $depIds = [];
        foreach ($filter as $strDep) {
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
        return $depIds;
    }

    /**
     * @return array
     */
    public static function getFilter(): array
    {
        $filterOption = new FilterOptions(self::$componentId . '___filter');
        $filterData = $filterOption->getFilter([]);
        foreach ($filterData as $fieldId => $fieldValue) {
            if ((is_array($fieldValue) && empty($fieldValue)) || (is_string($fieldValue) && strlen($fieldValue) <= 0)) {
                continue;
            }
            if ($fieldId == "NAME" && !empty($fieldValue)) {
                $arUserIDs = self::getUsers("NAME", $fieldValue);
                $filterData["ID"] = $arUserIDs;
            };
            if (isset($filterData['DATE_REGISTER_datesel'])) {
                switch ($filterData['DATE_REGISTER_datesel']) {
                    case 'EXACT':
                        unset($filterData["DATE_REGISTER_datesel"]);
                        break;
                    case 'RANGE':
                        if (isset($filterData['DATE_REGISTER_from'])) {
                            $dateString = $filterData['DATE_REGISTER_from'];
                            $date = DateTime::createFromFormat('d.m.Y H:i:s', $dateString);

                            if ($date) {
                                $dateStart = clone $date;
                                $dateStart->setTime(0, 0, 0); // ?????? ???

                                $filterData['>=DATE_REGISTER'] = \Bitrix\Main\Type\Date::createFromPhp($dateStart);
                            }
                        }
                        if (isset($filterData['DATE_REGISTER_to'])) {
                            if (!empty($filterData['DATE_REGISTER_to'])) {
                                $dateString = $filterData['DATE_REGISTER_to'];
                                $date = DateTime::createFromFormat('d.m.Y H:i:s', $dateString);
                            } else {
                                $date = new DateTime();
                            }
                            if ($date) {
                                $dateEnd = clone $date;
                                $dateEnd->setTime(23, 59, 59); // ????? ???

                                $filterData['<=DATE_REGISTER'] = \Bitrix\Main\Type\Date::createFromPhp($dateEnd);
                            }
                        }
                        break;
                }
                unset($filterData["DATE_REGISTER_datesel"]);
            }
            if ($fieldId == "PERSONAL_BIRTHDAY_to") {
                $format = "d.m.Y";
                $filterData['<=PERSONAL_BIRTHDAY'] = date($format, strtotime($fieldValue));
                $filterData['!PERSONAL_BIRTHDAY'] = false;
                unset($filterData[$fieldId]);
            } else {
                if ($fieldId == "PERSONAL_BIRTHDAY_from") {
                    $format = "d.m.Y";
                    $filterData['>=PERSONAL_BIRTHDAY'] = date($format, strtotime($fieldValue));
                    $filterData['!PERSONAL_BIRTHDAY'] = false;
                    unset($filterData[$fieldId]);
                } else {
                    if ($fieldId == "PERSONAL_BIRTHDAY_datesel") {
                        switch ($filterData['PERSONAL_BIRTHDAY_datesel']) {
                            case 'EXACT':
                                if (isset($filterData['PERSONAL_BIRTHDAY_from'])) {
                                    $filterData['=PERSONAL_BIRTHDAY'] = new \Bitrix\Main\Type\Date(
                                        $filterData['PERSONAL_BIRTHDAY_from']
                                    );
                                }
                                break;
                        };
                        unset($filterData[$fieldId]);
                    } else {
                        if ($fieldId == "SECOND_NAME" && !empty($fieldValue)) {
                            $arUserIDs = self::getUsers("SECOND_NAME", $fieldValue);
                            $filterData["ID"] = $arUserIDs;
                        } else {
                            if (substr($fieldId, 0, 9) == "LAST_NAME" && substr($fieldId, -7) !== "_numsel") {
                                $arUserIDs = self::getUsers("LAST_NAME", $fieldValue);
                                $filterData["ID"] = $arUserIDs;
                            } else {
                                if ($fieldId == "FIND" && strlen($fieldValue)) {
                                    $filterData[] = [
                                        'LOGIC' => 'OR',
                                        '*INDEX.SEARCH_ADMIN_CONTENT' => $fieldValue
                                    ];
                                    unset($filterData[$fieldId]);
                                } else {
                                    if ($fieldId == "UF_DEPARTMENT") {
                                        $depIds = self::getChildDepartments($filterData['UF_DEPARTMENT']);
                                        if (!$depIds) {
                                            $depIds[] = -1;
                                        }
                                        $filterData['UF_DEPARTMENT'] = $depIds;
                                        $arUserIDs = self::getUsers("UF_DEPARTMENT", $filterData['UF_DEPARTMENT']);
                                        $filterData["ID"] = $arUserIDs;
                                    } else {
                                        if ($fieldId == "PERSONAL_GENDER" && !empty($fieldValue)) {
                                            $arUserIDs = self::getUsers("PERSONAL_GENDER", $fieldValue);
                                            $filterData["ID"] = $arUserIDs;
                                        } else {
                                            if ($fieldId == "PERSONAL_CITY" && !empty($fieldValue)) {
                                                $arUserIDs = self::getUsers("PERSONAL_CITY", $fieldValue);
                                                $filterData["ID"] = $arUserIDs;
                                            } else {
                                                if ($fieldId == "WORK_POSITION" && !empty($fieldValue)) {
                                                    $arUserIDs = self::getUsers("WORK_POSITION", $fieldValue);
                                                    $filterData["ID"] = $arUserIDs;
                                                } else {
                                                    if ($fieldId == "EMAIL" && !empty($fieldValue)) {
                                                        $arUserIDs = self::getUsers("EMAIL", $fieldValue);
                                                        $filterData["ID"] = $arUserIDs;
                                                    } else {
                                                        $filterData[$fieldId] = $fieldValue;
                                                    }
                                                }
                                            }
                                        }
                                    }
                                }
                            }
                        }
                    }
                }
            }
        }
        $filterData['ACTIVE'] = 'Y';

        unset($filterData['PRESET_ID']);
        unset($filterData['FILTER_ID']);
        unset($filterData['FILTER_APPLIED']);
        unset($filterData['FIND']);
        unset($filterData["UF_DEPARTMENT_label"]);
        unset($filterData["DATE_REGISTER_from"]);
        unset($filterData["DATE_REGISTER_to"]);

        return $filterData;
    }
}
