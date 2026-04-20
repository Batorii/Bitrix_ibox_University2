<?php

use Bitrix\Main\ArgumentException;
use Bitrix\Main\ArgumentNullException;
use Bitrix\Main\ArgumentOutOfRangeException;
use Bitrix\Main\Loader;
use Bitrix\Main\Config\Option;
use Bitrix\Main\LoaderException;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Grid\Options as GridOptions;
use Bitrix\Main\ObjectPropertyException;
use Bitrix\Main\SystemException;
use Bitrix\Main\UI\PageNavigation;
use Bitrix\Iblock\IblockTable;
use Bitrix\Iblock\PropertyTable;
use Bitrix\Iblock\ElementTable;
use Bitrix\UI\Toolbar\Facade\Toolbar;
use Bitrix\UI\Buttons\Button;
use Bitrix\UI\Buttons\Color;
use Bitrix\Iblock\Elements\ElementProgramTemplatesTable;
use Bitrix\Main\UserTable;
use Bitrix\Iblock\Elements\ElementIthiveCompetentiesTable;

use IPR\ExtendedFields;

/**
 * @global CMain $APPLICATION
 */

Loc::loadMessages(__FILE__);

class IprProgramTemplates extends \CBitrixComponent
{
    #region Properties
    public $sort;
    public $filter;
    public $gridOptions;
    public $columns;
    public $iblockTemplatesId;
    public $userId;
    public $propComp;
    protected $nav;
    protected $filterData;
    protected $navParams;
    protected $exFields;
    #endregion

    #region Common
    /**
     * Execute component
     *
     * @return void
     * @throws ArgumentException
     * @throws ObjectPropertyException
     * @throws SystemException
     * @throws LoaderException
     */
    public function executeComponent()
    {
        $this->init();
        $this->getFieldsEx();
        $this->getGridFilter();
        $this->checkGridFilterData();
        $this->getGridColumns();
        $this->arResult["NAV_OBJECT"] = $this->nav;
        $this->arResult["COLUMNS"] = $this->columns;
        $this->arResult["GRID_ROWS"] = $this->processingQueryResults();

        $this->includeComponentTemplate();
    }

    /**
     * Prepare common data
     *
     * @throws LoaderException
     */
    public function init()
    {
        Loader::includeModule("iblock");
        global $USER;
        $this->userId = $USER->GetID();
        $this->gridOptions = new GridOptions("list_templates");
        $this->sort = $this->gridOptions->GetSorting(['sort' => ['ID' => 'DESC'], 'vars' => ['by' => 'by', 'order' => 'order']]);
        $this->navParams = $this->gridOptions->GetNavParams();
        $this->nav = new PageNavigation("list_templates");
        $this->nav->allowAllRecords(true)->setPageSize($this->navParams['nPageSize'])->initFromUri();
        $this->filter = [

        ];
        $this->columns = [];
        $iblockTemplatesId = null;
        $programInfo =  IblockTable::getList(
            [
                'select' => ['ID'],
                'filter' => [ "CODE" => "ipr_program_templates"],
            ]
        );
        if ($res = $programInfo->fetch()) {
            $iblockTemplatesId = $res['ID'];
        }
        $this->iblockTemplatesId = $iblockTemplatesId;
        $this->propComp = CIBlockProperty::GetList([], ["IBLOCK_ID" => $this->iblockTemplatesId, "CODE" => "COMPETENCIES"])->fetch()["ID"];
    }

    public function addFilterNew(array $filterData, array &$arFilter, $dateFormat = 'd.m.Y')
    {

        foreach ($filterData as $fieldId => $fieldValue) {

            if ((is_array($fieldValue) && empty($fieldValue)) || (is_string($fieldValue) && strlen($fieldValue) <= 0)) {
                continue;
            }

            if (substr($fieldId, -5) == "_from") {

                $realFieldId = substr($fieldId, 0, strlen($fieldId) - 5);

                if (substr($realFieldId, -2) == "_1") {
                    $arFilter[$realFieldId] = $fieldValue;
                }
                else {
                    if (!empty($filterData[$realFieldId . "_numsel"]) && $filterData[$realFieldId . "_numsel"] == "more") {
                        $filterPrefix = ">";
                    }
                    else {
                        $filterPrefix = ">=";
                    }

                    if(!empty($filterData[$realFieldId . "_datesel"])) {
                        if($realFieldId === 'DATE_CREATE') {
                            $fieldValue = substr($fieldValue, 0, 10);
                            $fieldValue = date($dateFormat, strtotime($fieldValue));
                        } else {
                            $fieldValue = substr($fieldValue, 0, 10);
                            $fieldValue = date($dateFormat, strtotime($fieldValue));
                        }
                    }
                    $arFilter[$filterPrefix . $realFieldId] = trim($fieldValue);
                }
            }
            else if (substr($fieldId, -3) == "_to") {
                $realFieldId = substr($fieldId, 0, strlen($fieldId) - 3);

                if (substr($realFieldId, -2) == "_1") {
                    $realFieldId = substr($realFieldId, 0, strlen($realFieldId) - 2);
                    $arFilter[$realFieldId . "_2"] = $fieldValue;
                }
                else {
                    if (!empty($filterData[$realFieldId . "_numsel"]) && $filterData[$realFieldId . "_numsel"] == "less") {
                        $filterPrefix = "<";
                    }
                    else {
                        $filterPrefix = "<=";
                    }
                    if(!empty($filterData[$realFieldId . "_datesel"])) {
                        if($realFieldId === 'DATE_CREATE') {
                            $fieldValue = substr($fieldValue, 0, 10);
                            $fieldValue = date($dateFormat, strtotime($fieldValue));
                        } else {
                            $fieldValue = substr($fieldValue, 0, 10);
                            $fieldValue = date($dateFormat, strtotime($fieldValue));
                        }
                    }
                    $arFilter[$filterPrefix . $realFieldId] = trim($fieldValue);
                }
            }
            else if (substr($fieldId, -7) == "_numsel"
                || substr($fieldId, -8) == "_datesel"
                || substr($fieldId, -5) == "_year"
                || substr($fieldId, -8) == "_quarter"
                || substr($fieldId, -6) == "_month"
                || substr($fieldId, -6) == "_label"
            ) {
                continue;
            }
            else if(substr($fieldId, 0, 9) == "PROPERTY_" && is_array($fieldValue) && !empty($fieldValue)) {
                $arFilter[$fieldId] = $fieldValue;
            }
            else if(substr($fieldId, 0, 9) == "PROPERTY_" && substr($fieldId, -7) !== "_numsel") {
                $arFilter[$fieldId] = trim($fieldValue);
            }

        }
    }

    /**
     * Prepare and add filter
     *
     * @return void
     * @throws ArgumentException
     */
    public function getGridFilter()
    {
        if ($this->checkRights($this->iblockTemplatesId, $this->userId)) {
            $linkButton = new Button([
                "color" => Color::LIGHT_BORDER,
                "text" => Loc::getMessage("PROGRAM_LIST_TEMPLATE_CREATE"),
            ]);
            $linkButton->addAttribute("id", "create-template");
            Toolbar::addButton($linkButton);
        }

        $arFilterCompetencies = [];
        $resCompList = ElementIthiveCompetentiesTable::getList([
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

        $arFilterPos = [];
        $resPosList = \Bitrix\Iblock\Elements\ElementIthiveIprPositionsTable::getList([
            'select' => ['ID', 'NAME'],
            'filter' => ['ACTIVE' => 'Y'],
        ]);
        while ($pos = $resPosList->fetch()) {
            $arFilterPos[] = [
                'id' => $pos['ID'],
                'title' => $pos['NAME'],
                'entityId' => 'my-entity-pos',
                'tabs' => 'filter-pos'
            ];
        }

        $arFilterTemp = [];
        $resTempList = ElementProgramTemplatesTable::getList(
            [
                'select' => ['ID', 'NAME'],
                //'filter' => ['ACTIVE' => 'Y'],
            ]
        );

        while ($pos = $resTempList->fetch()) {
            $arFilterTemp[] = [
                'id' => $pos['ID'],
                'title' => $pos['NAME'],
                'entityId' => 'my-entity-temp',
                'tabs' => 'filter-temp'
            ];
        }

        $filterFieldList = [
            [
                'id' => 'TYPE',
                'name' => Loc::getMessage("PROGRAM_LIST_TEMPLATE_TYPE"),
                'type' => 'list',
                'items' => ['IPR' => Loc::getMessage("PROGRAM_LIST_TEMPLATE_TYPE1"), 'PIS' => Loc::getMessage("PROGRAM_LIST_TEMPLATE_TYPE2")],
                'default' => true
            ],
            [
                'id' => 'ACTIVE',
                'name' => GetMessage('ACTIVE'),
                'type' => 'list',
                'items' => ['Y' => Loc::getMessage("FILTER_YES"), 'N' => Loc::getMessage("FILTER_NO")],
                'default' => true
            ],
            [
                'id' => 'NAME',
                'name' => GetMessage('PROGRAM_LIST_TEMPLATE_COLUMN_NAME'),
                'type' => 'string',
            ],
            [
                'id' => 'TARGET_FUNCTION',
                'name' => GetMessage('PROGRAM_LIST_TEMPLATE_COLUMN_TARGET_FUNCTION'),
                'type' => 'string',
                'default' => true
            ],
            ['id' => 'CREATED_BY', 'name' => GetMessage('PROGRAM_LIST_TEMPLATE_COLUMN_CREATED_BY'), 'type' => 'dest_selector', 'params' => [
                'apiVersion' => '3',
                'context' => 'EMPLOYEE',
                'multiple' => 'Y',
                'contextCode' => '',
                'enableAll' => 'N',
                'enableEmpty' => 'N',
                'enableUserManager' => 'N',
                'enableUsers' => 'Y',
                'enableSonetgroups' => 'N',
                'enableDepartments' => 'N',
                'departmentSelectDisable' => 'N',
                'enableCrm' => 'N',
            ]],
            ['id' => 'MODIFIED_BY', 'name' => GetMessage('PROGRAM_LIST_TEMPLATE_COLUMN_MODIFIED_BY'), 'type' => 'dest_selector', 'params' => [
                'apiVersion' => '3',
                'context' => 'EMPLOYEE',
                'multiple' => 'Y',
                'contextCode' => '',
                'enableAll' => 'N',
                'enableEmpty' => 'N',
                'enableUserManager' => 'N',
                'enableUsers' => 'Y',
                'enableSonetgroups' => 'N',
                'enableDepartments' => 'N',
                'departmentSelectDisable' => 'N',
                'enableCrm' => 'N',
            ]],
            [
                'id' => 'COMPETENCIES',
                'name' => Loc::getMessage('PROGRAM_LIST_TEMPLATE_COLUMN_COMP'),
                'type' => 'entity_selector',
                'default' => true,
                'params' => [
                    'multiple' => 'Y',
                    'dialogOptions' => [
                        'items' => $arFilterCompetencies,
                        'tabs' => [
                            ['id' => 'filter-competencies', 'title' => Loc::getMessage('PROGRAM_LIST_TEMPLATE_COLUMN_COMP')]
                        ],
                        'showAvatars' => false,
                        'dropdownMode' => true,
                        'height' => 250,
                    ]
                ],
            ],
            [
                'id' => 'TARGET_POSITION',
                'name' => Loc::getMessage('PROGRAM_LIST_TEMPLATE_COLUMN_TARGET_POSITION'),
                'type' => 'entity_selector',
                'default' => true,
                'params' => [
                    'multiple' => 'Y',
                    'dialogOptions' => [
                        'items' => $arFilterPos,
                        'tabs' => [
                            ['id' => 'filter-pos', 'title' => Loc::getMessage('PROGRAM_LIST_TEMPLATE_COLUMN_TARGET_POSITION')]
                        ],
                        'showAvatars' => false,
                        'dropdownMode' => true,
                        'height' => 250,
                    ]
                ],
            ],
            [
                'id' => 'NEXT_PROGRAM',
                'name' => Loc::getMessage('PROGRAM_LIST_TEMPLATE_COLUMN_NEXT_PROGRAM'),
                'type' => 'entity_selector',
                'default' => false,
                'params' => [
                    'multiple' => 'Y',
                    'dialogOptions' => [
                        'items' => $arFilterTemp,
                        'tabs' => [
                            ['id' => 'filter-temp', 'title' => Loc::getMessage('PROGRAM_LIST_TEMPLATE_COLUMN_NEXT_PROGRAM')]
                        ],
                        'showAvatars' => false,
                        'dropdownMode' => true,
                        'height' => 250,
                    ]
                ],
            ],
            [
                'id' => 'TIMESTAMP_X',
                'name' => GetMessage('PROGRAM_LIST_TEMPLATE_COLUMN_TIMESTAMP_X'),
                'type' => 'date',
            ],
            [
                'id' => 'DATE_CREATE',
                'name' => GetMessage('PROGRAM_LIST_TEMPLATE_COLUMN_DATE_CREATE'),
                'type' => 'date',
            ],
        ];
        foreach ($this->exFields as $fieldData) {
            $filterFieldList[] = [
                'id' => $fieldData['CODE'],
                'name' => $fieldData['NAME'],
                'type' => 'list',
                'items' => $fieldData['VALUES'],
                'params' => [
                    'multiple' => 'Y'
                ]
            ];
        }
        Toolbar::addFilter([
            'FILTER_ID' => 'filter_templates',
            'GRID_ID' => 'list_templates',
            'FILTER' => $filterFieldList,
            'ENABLE_LIVE_SEARCH' => false,
            'ENABLE_LABEL' => true,
        ]);
        $filterOption = new \Bitrix\Main\UI\Filter\Options('filter_templates');
        $arOpt = $filterOption->fetchOptions('filter_templates');
        $arOpt['filters']['active_preset'] = [
            'fields'    => [
                'ACTIVE' => 'Y'
            ],
            'name' => GetMessage('ACTIVE_PRESET'),
            'filter_rows' => 'ACTIVE',
            'default' => true
        ];
        $arOpt['default'] = 'active_preset';
        $arOpt['filter'] = "active_preset";
        \CUserOptions::setOption("main.ui.filter", 'filter_templates', $arOpt);
        $this->filterData = $filterOption->getFilter($filterFieldList);
    }

    /**
     * Process filter
     *
     * @return void
     */
    public function checkGridFilterData()
    {
        foreach ($this->filterData as $key => $value) {
            if ($key == 'TYPE') {
                $propertyPisId = CIBlockPropertyEnum::GetList([], ["IBLOCK_ID" => $this->iblockTemplatesId, "XML_ID" => "PROGRAM_PIS"])->fetch()["ID"];
                $propertyIprId = CIBlockPropertyEnum::GetList([], ["IBLOCK_ID" => $this->iblockTemplatesId, "XML_ID" => "PROGRAM_IPR"])->fetch()["ID"];
                if ($value == "IPR") {
                    $this->filter['PROGRAM_TYPE.VALUE'] = $propertyIprId;
                }
                if ($value == "PIS") {
                    $this->filter['PROGRAM_TYPE.VALUE'] = $propertyPisId;
                }
            }

            if ($key == 'ACTIVE') {
                $this->filter['ACTIVE'] = $value;
            }

            if ($key == 'COMPETENCIES') {
                $this->filter['COMPETENCIES.VALUE'] = $this->filterData['COMPETENCIES'];
            }

            if ($key == 'NEXT_PROGRAM') {
                $this->filter['NEXT_PROGRAM.VALUE'] = $this->filterData['NEXT_PROGRAM'];
            }

            if($key =='TARGET_FUNCTION') {
                $this->filter['%TARGET_FUNCTION.VALUE'] = $this->filterData['TARGET_FUNCTION'];
            }

            if ($key == 'TARGET_POSITION') {
                $this->filter['TARGET_POSITION.VALUE'] = $this->filterData['TARGET_POSITION'];
            }

            foreach ($this->exFields as $fieldData) {
                if ($key === $fieldData['CODE']) {
                    foreach ($value as $v) {
                        $this->filter[$fieldData['CODE'].'.VALUE'][] = $v;
                    }
                }
            }

            if($this->filterData['NAME']) {
                $this->filter['%NAME'] = $this->filterData['NAME'];
            } else {
                $this->filter['%=NAME'] = "%" . $this->filterData['FIND'] . "%";
            }

        }

        $dateTimeFormat = \Bitrix\Main\Type\DateTime::getFormat();
        $this -> addFilterNew($this->filterData, $this->filter,   $dateTimeFormat);

        if (isset($this->filter["<=TIMESTAMP_X"])) {
            $beginOfDay = strtotime("today", strtotime($this->filter["<=TIMESTAMP_X"]));
            $endOfDay   = strtotime("tomorrow", $beginOfDay) - 1;
            $this->filter["<=TIMESTAMP_X"] = date($dateTimeFormat, $endOfDay) ;
        }

        if (isset($this->filter["<=DATE_CREATE"])) {
            $beginOfDay = strtotime("today", strtotime($this->filter["<=DATE_CREATE"]));
            $endOfDay   = strtotime("tomorrow", $beginOfDay) - 1;
            $this->filter["<=DATE_CREATE"] = date($dateTimeFormat, $endOfDay) ;
        }

        if ($this->filterData['CREATED_BY']) {
            if(is_array($this->filterData['CREATED_BY'])) {
                $this->filter['CREATED_BY'] = array_map(function ($id) {
                    return str_replace(['U'], '', $id);
                }, $this->filterData['CREATED_BY']);
            } else {
                $this->filter['CREATED_BY'] = str_replace('U', '',$this->filterData['CREATED_BY']);
            }
        }

        if ($this->filterData['MODIFIED_BY']) {
            if(is_array($this->filterData['MODIFIED_BY'])) {
                $this->filter['MODIFIED_BY'] = array_map(function ($id) {
                    return str_replace(['U'], '', $id);
                }, $this->filterData['MODIFIED_BY']);
            } else {
                $this->filter['MODIFIED_BY'] = str_replace('U', '',$this->filterData['MODIFIED_BY']);
            }
        }
    }

    /**
     * Get template list (data for grid)
     *
     * @return mixed
     */
    public function getProgramTemplates()
    {
        $select = [
            "IBLOCK_ID",
            "ID",
            'ACTIVE',
            "NAME",
            "CREATED_BY" => "CREATED_BY",
            "DATE_CREATE",
            "TIMESTAMP_X",
            "MODIFIED_BY",
            "PROGRAM_TYPE_" => "PROGRAM_TYPE.ITEM",
            'TARGET_FUNCTION',
            'TARGET_POSITION',
            'NEXT_PROGRAM',
        ];
        foreach ($this->exFields as $fieldData) {
            $select[$fieldData['CODE'] . '_'] = $fieldData['CODE'] . '.ELEMENT';
        }
        $res = ElementProgramTemplatesTable::getList(
            [
                'select' => $select,
                'filter' => $this->filter,
                "count_total" => true,
                'offset' => $this->nav->getOffset(),
                'limit' => $this->nav->getLimit(),
                'order' => $this->sort['sort']
            ]
        );
        $this->nav->setRecordCount($res->getCount());
        return $res;
    }

    /**
     * Get grid columns
     *
     * @return void
     */
    public function getGridColumns()
    {
        $this->columns[] = ['id' => 'ID', 'name' => "ID", 'sort' => "ID", 'default' => true];
        $this->columns[] = ['id' => 'ACTIVE', 'name' => Loc::getMessage("ACTIVE"), 'sort' => "ACTIVE", 'default' => false];
        $this->columns[] = ['id' => 'NAME', 'sort' => 'NAME', 'name' => Loc::getMessage("PROGRAM_LIST_TEMPLATE_COLUMN_NAME"), 'default' => true];
        $this->columns[] = ['id' => 'TYPE', 'name' => Loc::getMessage("PROGRAM_LIST_TEMPLATE_COLUMN_TYPE"), 'sort' => 'PROGRAM_TYPE_VALUE', 'default' => true];
        $this->columns[] = ['id' => 'COMPETENCIES', 'name' => Loc::getMessage("PROGRAM_LIST_TEMPLATE_COLUMN_COMP"), 'default' => true];
        foreach ($this->exFields as $fieldData) {
            $this->columns[] = [
                'id' => $fieldData['CODE'],
                'name' => $fieldData['NAME'],
                'default' => false
            ];
        }
        $this->columns[] = ['id' => 'CREATED_BY', 'name' => Loc::getMessage("PROGRAM_LIST_TEMPLATE_COLUMN_CREATED_BY"), 'default' => true];
        $this->columns[] = ['id' => 'DATE_CREATE', 'name' => Loc::getMessage("PROGRAM_LIST_TEMPLATE_COLUMN_DATE_CREATE"), 'sort' => "DATE_CREATE", 'default' => true];
        $this->columns[] = ['id' => 'TIMESTAMP_X', 'name' => Loc::getMessage("PROGRAM_LIST_TEMPLATE_COLUMN_TIMESTAMP_X"), 'sort' => "TIMESTAMP_X", 'default' => true];
        $this->columns[] = ['id' => 'MODIFIED_BY', 'name' => Loc::getMessage("PROGRAM_LIST_TEMPLATE_COLUMN_MODIFIED_BY"), 'default' => true];
        $this->columns[] = ['id' => 'TARGET_FUNCTION', 'name' => Loc::getMessage("PROGRAM_LIST_TEMPLATE_COLUMN_TARGET_FUNCTION"), 'default' => true];
        $this->columns[] = ['id' => 'TARGET_POSITION', 'name' => Loc::getMessage("PROGRAM_LIST_TEMPLATE_COLUMN_TARGET_POSITION"), 'default' => true];
        $this->columns[] = ['id' => 'NEXT_PROGRAM', 'name' => Loc::getMessage("PROGRAM_LIST_TEMPLATE_COLUMN_NEXT_PROGRAM"), 'default' => true];
    }

    private function getAllPositions()
    {
        $result = \IPR\Position::getList(['IBLOCK_ID' => Option::get("ithive.ipr", "ipr_iblock_positions")]);
        return $result;
    }

    private function getAllProgramms()
    {
        $result = [];

        $res = ElementProgramTemplatesTable::getList(['select' => ['ID', 'NAME']]);

        while ($arRes = $res->fetch()) {
            $result[$arRes['ID']] = $arRes;
        }

        return $result;
    }

    /**
     * Process data before send to grid
     *
     * @return array
     * @throws ArgumentException
     * @throws ObjectPropertyException
     * @throws SystemException
     */
    public function processingQueryResults(): array
    {
        $result = $this->getProgramTemplates();
        $list = [];

        if (gettype($result) == "object") {

            $arUsersId = [];
            $arUsersData = [];

            $checkRights = $this->checkRights($this->iblockTemplatesId, $this->userId);

            $allPositions = $this->getAllPositions();
            $allProgramms = $this->getAllProgramms();

            while ($row = $result->fetchObject()) {

                $actions = '';

                if ($checkRights) {
                    $actions = [
                        [
                            'text' => Loc::getMessage("PROGRAM_LIST_TEMPLATE_EDIT"),
                            'onclick' => 'BX.IPRProgramTemplates.editTemplate(' . $row->Get('ID') . ')'
                        ],
                        [
                            'text' => Loc::getMessage("PROGRAM_LIST_TEMPLATE_DELETE"),
                            'onclick' => 'BX.IPRProgramTemplates.deleteTemplate(' . $row->Get('ID') . ')'
                        ],
                    ];
                }

                $resCompValues = CIBlockElement::GetProperty($row->Get('IBLOCK_ID'), $row->Get('ID'), [], ["ID" => $this->propComp]);

                $competentyIds = [];
                while ($value = $resCompValues->fetch()) {
                    $competentyIds[] = $value['VALUE'];
                }
                ob_start();
                global $APPLICATION;
                $APPLICATION->IncludeComponent('ithive:ipr.competencies.view', '', [
                    'COMPETENCY_IDS'  => $competentyIds,
                ]);
                $html = ob_get_contents();
                ob_end_clean();

                $arUsersId[] = $row->Get('CREATED_BY');
                $arUsersId[] = $row->Get('MODIFIED_BY');

                $dateFormat = \Bitrix\Main\Type\DateTime::getFormat();
                $ob = new DateTime($row->Get('TIMESTAMP_X'));
                $TIMESTAMPX = $ob ->format($dateFormat);
                $ob = new DateTime($row->Get('DATE_CREATE'));
                $DATECREATE = $ob ->format($dateFormat);

                $rowData = [
                    'data' => [
                        "ID" => $row->Get('ID'),
                        "ACTIVE" => $row->Get('ACTIVE') ? Loc::getMessage("FILTER_YES") : Loc::getMessage("FILTER_NO") ,
                        "NAME" => $row->Get('NAME'),
                        "TYPE" => $row->getProgramType()->getItem()->getValue(),
                        "COMPETENCIES" => $competentyIds,
                        "CREATED_BY" => $row->Get('CREATED_BY'),
                        "DATE_CREATE" => $DATECREATE,
                        "TIMESTAMP_X" => $TIMESTAMPX,
                        "MODIFIED_BY" => $row->Get('MODIFIED_BY'),
                        "TARGET_FUNCTION" => $row->Get('TARGET_FUNCTION')->getValue(),
                        "TARGET_POSITION" => $allPositions[$row->Get('TARGET_POSITION')->getValue()]['NAME'],
                        "NEXT_PROGRAM" => $allProgramms[$row->Get('NEXT_PROGRAM')->getValue()]['NAME'],
                    ],
                    'columns' => [
                        'COMPETENCIES' => $html,
                    ],
                    'actions' => $actions,
                    'default_action' => [
                        'title' => Loc::getMessage("PROGRAM_LIST_TEMPLATE_EDIT"),
                        'onclick' => 'BX.IPRProgramTemplates.editTemplate(' . $row->Get('ID') . ')'
                    ],
                ];

                foreach ($this->exFields as $fieldData) {
                    if ($row->get($fieldData['CODE'])->getElement()) {
                        $rowData['data'][$fieldData['CODE']] = $this->exFields[$fieldData['CODE']]['VALUES'][$row->get($fieldData['CODE'])->getElement()->getId()];
                    } else {
                        $rowData['data'][$fieldData['CODE']] = '';
                    }
                }
                $list[] = $rowData;
            }

            if (!empty($arUsersId)) {
                $arUsersId = array_unique($arUsersId);

                $dbUsers = UserTable::getList(
                    [
                        'select' => ['ID', 'NAME', 'LAST_NAME'],
                        'filter' => ['ID' => $arUsersId]
                    ]
                );
                while ($user = $dbUsers->fetch()) {
                    $arUsersData[$user["ID"]] = "<a href='/company/personal/user/{$user["ID"]}/'>" . $user["NAME"] . ' ' . $user["LAST_NAME"] . "</a>";
                }
            }

            foreach ($list as $key => $data) {
                foreach ($data as $dataKey => $row) {
                    if ($dataKey == "data") {
                        $list[$key]['data']["CREATED_BY"] = $arUsersData[$row["CREATED_BY"]];
                        $list[$key]['data']["MODIFIED_BY"] = $arUsersData[$row["MODIFIED_BY"]];
                    }
                }
            }
        }

        return $list;
    }

    /**
     * Check rights
     *
     * @param $iblockId
     * @param $userId
     * @return array|bool
     */
    public function checkRights($iblockId, $userId)
    {
        $rightId = 0;
        if (\CIBlock::GetArrayByID($iblockId, "RIGHTS_MODE") === IblockTable::RIGHTS_EXTENDED) {
            $rightId = $iblockId;
        } else {
            $rightId = $userId;
        }
        return CIBlockRights::UserHasRightTo($iblockId, $rightId, "element_edit");
    }

    /**
     * Get competence list
     *
     * @return array
     * @throws ArgumentException
     * @throws ArgumentNullException
     * @throws ArgumentOutOfRangeException
     * @throws ObjectPropertyException
     * @throws SystemException
     */
    function getCompitentionsList(): array
    {
        //region get section compitention
        $arSections = [];
        $iblock = Option::get("ithive.ipr", "ipr_iblock_competenties");
        $rsSection = \CIBlockSection::GetTreeList(
            ['IBLOCK_ID' => $iblock,
                '=ACTIVE' => 'Y'],
            ['ID', 'CODE', 'NAME', 'DEPTH_LEVEL', 'UF_COLOR', 'IBLOCK_SECTION_ID']
        );

        while ($arSection = $rsSection->fetch()) {
            $arSections[$arSection["ID"]] = $arSection;
        }
        //endregion
        $arBinds = [];
        $rsBinds = \Bitrix\Iblock\SectionElementTable::getList(['filter' => ['IBLOCK_SECTION_ID' => array_keys($arSections)]]);
        while ($bind = $rsBinds->fetch()) {
            $arBinds[$bind['IBLOCK_ELEMENT_ID']][] = $bind['IBLOCK_SECTION_ID'];
        }
        //region get elements compitention
        $arItems = [];
        $productIterator = ElementIthiveCompetentiesTable::getList(
            [
                'order' => ['SORT' => 'ASC', 'NAME' => 'ASC'],
                'select' => ['ID', 'NAME', 'PREVIEW_TEXT'],
                'filter' => ['=ACTIVE' => 'Y']
            ]
        );

        while ($arItem = $productIterator->fetch()) {
            $number = 1;
            foreach ($arBinds[$arItem['ID']] as $sectionId) {
                $arItem['NUMBER'] = $number;
                $arItems[$sectionId][$arItem['ID']] = $arItem;
                $number++;
            }
        }
        //endregion

        foreach ($arSections as &$arSection) {
            if ($arItems[$arSection["ID"]]) {
                $arSection["ITEMS"] = $arItems[$arSection["ID"]];
            }
            if ($arSection['IBLOCK_SECTION_ID'] > 0) {
                $arSections[$arSection['IBLOCK_SECTION_ID']]['CHILDREN'][] = $arSection["ID"];
            }
        }

        unset($arSection);
        unset($arItems);
        return $arSections;
    }
    #endregion

    #region Extended fields
    /**
     * Get extended fields
     *
     * @return void
     * @throws ArgumentException
     * @throws ObjectPropertyException
     * @throws SystemException
     */
    private function getFieldsEx()
    {
        $this->exFields = ExtendedFields::getExtendedFields() ?: [];
    }
    #endregion
}
