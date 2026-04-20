<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\LoaderException;
use Bitrix\Main\SystemException;
use Bitrix\Main\ArgumentException;
use Bitrix\Main\ObjectPropertyException;
use \Bitrix\Main\Config\Option;

use Bitrix\Main\Error;
use Bitrix\Main\Loader;
use Bitrix\Main\UserTable;
use Bitrix\Main\Grid\Options as GridOptions;
use Bitrix\Main\UI\Filter\Options as FilterOptions;
use Bitrix\Main\ErrorCollection;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\UI\PageNavigation;
use Bitrix\Main\Engine\Contract\Controllerable;

use Bitrix\UI\Buttons\Icon;
use Bitrix\UI\Buttons\Color;
use Bitrix\UI\Toolbar\Facade\Toolbar;


/**
 * class view filter and grid dashboard
 */
class DashboardListComponent extends \CBitrixComponent implements Controllerable
{
    # region Properties
    /**
     * @var
     */
    private $errors;
    /**
     * @var string
     */
    private $iblockID;
    /**
     * @var string
     */
    private $iblockIDCompetenties;
    /**
     * @var string
     */
    private $iblockPositions;

    /**
     * @var string
     */
    private static $componentId = 'ipr_dashboard';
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
    private static $arFilterPermissions;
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
    /**
     * @var
     */
    private static $nav;

    # endregion

    /**
     * @param $component
     */
    public function __construct($component = null)
    {
        parent::__construct($component);
        $this->iblockID = Option::get(self::$MODULE_ID, "ipr_iblock_ipr");
        $this->iblockIDCompetenties = Option::get(self::$MODULE_ID, "ipr_iblock_competenties");
        $this->iblockPositions = Option::get(self::$MODULE_ID, "ipr_iblock_positions");
    }
    # region General

    /**
     * Action access
     *
     * @return array[][]
     */
    public function configureActions(): array
    {
        return [
            'exportList' => ['exportList' => []],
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

        if ($this->checkPermissions()) {
            $dataList = $this->getGridRowList();

            $this->arResult['GRID']['ROWS'] = $dataList['DATA'];
            $this->arResult['GRID']['TOTAL_ROWS_COUNT'] = $dataList['TOTAL_ROWS_COUNT'];
            $this->arResult['GRID']['NAV_OBJECT'] = self::$navObject;
            $this->addToolbar();
            $this->includeComponentTemplate();
        } else {
            $this->printErrors();
        }
    }

    /**
     * Get user data list
     *
     * @param array $arUsersIds
     * @return array
     * @throws ArgumentException
     * @throws ObjectPropertyException
     * @throws SystemException
     */
    private function getUserList(array $arUsersIds): array
    {
        $userList = [];
        $res = UserTable::getList([
            'select' => [
                'ID',
                'NAME',
                'SECOND_NAME',
                'LAST_NAME',
                'LOGIN'
            ],
            'filter' => ['ID' => $arUsersIds]
        ]);
        while ($row = $res->fetch()) {
            $userList[$row['ID']] = \CUser::FormatName(CSite::GetNameFormat(false), [
                "NAME" => $row["NAME"],
                "LAST_NAME" => $row["LAST_NAME"],
                "SECOND_NAME" => $row["SECOND_NAME"],
                "LOGIN" => $row["LOGIN"]
            ]);
        }

        foreach ($arUsersIds as $k => $v) {
            if(!isset($userList[$k])) {
                $userList[$k] = Loc::getMessage('NOT_USER');
            }
        }

        return $userList;
    }

    /**
     * Check permissions
     *
     * @return bool|void
     */
    private function checkPermissions()
    {
        if (!$this->iblockID) {
            $this->errors->setError(new Error(Loc::getMessage('EMPTY_ASSESSMENT_IB_ID')));
            return false;
        }

        return true;
    }

    /**
     * Show errors on page
     *
     * @return void
     */
    private function printErrors()
    {
        foreach ($this->errors as $error) {
            ShowError($error->getMessage());
        }
    }
    # endregion

    # region Filter
    /**
     * Get filter fields
     *
     * @return array|null
     */
    private function getFilterColumnList(): ?array
    {
        $arPositions = [];
        $arSelect = array("ID", "IBLOCK_ID", "NAME");
        $arFilter = array("IBLOCK_ID" => $this->iblockPositions, "ACTIVE_DATE" => "Y", "ACTIVE" => "Y");
        $res = CIBlockElement::GetList(array("NAME" => "ASC"), $arFilter, false, array(), $arSelect);

        while ($ob = $res->GetNextElement()) {
            $arItem = $ob->GetFields();
            $arPositions[$arItem['ID']] = $arItem['NAME'];
        }
        $arFilterTemp = [];
        $resTempList = \Bitrix\Iblock\Elements\ElementProgramTemplatesTable::getList([
            'select' => ['ID', 'NAME'],
            'filter' => ['ACTIVE' => 'Y'],
        ]);
        while ($temp = $resTempList->fetch()) {
            $arFilterTemp[] = [
                'id' => $temp['ID'],
                'title' => $temp['NAME'],
                'entityId' => 'my-entity-temp',
                'tabs' => 'filter-temp'
            ];
        }

        return [
            [
                "id" => "NAME",
                "name" => Loc::getmessage("IPR_DASHBOARD_FILTER_NAME"),
                "type" => "text",
                "params" => ["multiple" => "N"],
                "default" => true,
            ],
            [
                'id' => 'IPR_PROGRAM_TEMPLATES',
                'name' => Loc::getMessage('IPR_PROGRAM_TEMPLATES_FILTER'),
                'type' => 'entity_selector',
                'default' => true,
                'params' => [
                    'multiple' => 'Y',
                    'dialogOptions' => [
                        'items' => $arFilterTemp,
                        'tabs' => [
                            ['id' => 'filter-temp', 'title' => Loc::getMessage('IPR_PROGRAM_TEMPLATES_FILTER')]
                        ],
                        'showAvatars' => false,
                        'dropdownMode' => true,
                        'height' => 250,
                    ]
                ],
            ],
            [
                "id" => "DEPT",
                "name" => Loc::getmessage("IPR_DASHBOARD_FILTER_DEPT"),
                'type' => 'dest_selector', 'default' => false, 'params' =>
                [
                    'multiple' => "Y",
                    'contextCode' => "D",
                    'enableAll' => "N",
                    'enableSonetgroups' => "N",
                    'allowEmailInvitation' => "N",
                    'allowSearchEmailUsers' => "N",
                    'departmentSelectDisable' => "N",
                    'isNumeric' => "Y",
                    'prefix' => "DEPT"
                ],
            ],
            [
                "id" => "MANAGER",
                "name" => Loc::getmessage("MANAGER"),
                'type' => 'dest_selector', 'default' => false, 'params' =>
                [
                    'apiVersion' => '3',
                    'context' => 'D',
                    'multiple' => 'N',
                    'contextCode' => 'U',
                    'enableAll' => 'N',
                    'enableSonetgroups' => 'N',
                    'allowEmailInvitation' => 'N',
                    'allowSearchEmailUsers' => 'N',
                    'departmentSelectDisable' => 'N',
                    'isNumeric' => 'Y',
                    'prefix' => 'DEPT',
                ]
            ],
            [
                "id" => "CUR_POSITION_LINK",
                "name" => Loc::getmessage("CUR_POSITION_LINK"),
                "type" => "list",
                "params" => ["multiple" => "Y"],
                "default" => false,
                "items" => $arPositions
            ],
            [
                "id" => "CUR_POSITION_TEXT",
                "name" => Loc::getmessage("CUR_POSITION_TEXT"),
                "type" => "text",
                "params" => ["multiple" => "N"],
                "default" => false,
            ],
            [
                "id" => "TAR_POSITION",
                "name" => Loc::getmessage("TAR_POSITION"),
                "type" => "list",
                "params" => ["multiple" => "Y"],
                "default" => false,
                "items" => $arPositions
            ],
            [
                "id" => "TYPE",
                "name" => Loc::getmessage("TYPE"),
                "type" => "list",
                "params" => ["multiple" => "N"],
                "default" => true,
                "items" => ['IPR' => Loc::getmessage("IPR_DASHBOARD_FILTER_TYPE_IPR"), 'PIS' => Loc::getmessage("IPR_DASHBOARD_FILTER_TYPE_PIS")]
            ],
            [
                "id" => "TARGET",
                "name" => Loc::getmessage("TARGET_TYPE"),
                "type" => "list",
                "params" => ["multiple" => "N"],
                "default" => false,
                "items" => ['KR' => Loc::getmessage("IPR_DASHBOARD_FILTER_TARGET_TYPE_RESERV"), 'RK' => Loc::getmessage("IPR_DASHBOARD_FILTER_TARGET_TYPE_RAZV")]
            ],
            [
                "id" => "STATUS",
                "name" => Loc::getmessage("STATUS"),
                "type" => "list",
                "params" => ["multiple" => "N"],
                "default" => true,
                "items" => [
                    "NEW" => Loc::getmessage("IPR_DASHBOARD_FILTER_STATUS_NEW"),
                    "SOGL" => Loc::getmessage("IPR_DASHBOARD_FILTER_STATUS_SOGL"),
                    "WORK" => Loc::getmessage("IPR_DASHBOARD_FILTER_STATUS_WORK"),
                    "FINISHED" => Loc::getmessage("IPR_DASHBOARD_FILTER_STATUS_FINISHED"),
                ]
            ],
            [
                "id" => "START_FACT",
                "name" => Loc::getmessage("START_FACT"),
                "type" => "date",
                "params" => ["multiple" => "N"],
                "default" => true
            ],
            [
                "id" => "DATE_CREATE",
                "name" => Loc::getmessage("DATE_CREATE"),
                "type" => "date",
                "params" => ["multiple" => "N"],
                "default" => true
            ],
            [
                "id" => "FINISH_FACT",
                "name" => Loc::getmessage("FINISH_FACT"),
                "type" => "date",
                "params" => ["multiple" => "N"],
                "default" => false
            ],
            [
                "id" => "FINISH_DATE",
                "name" => Loc::getmessage("FINISH_DATE"),
                "type" => "date",
                "params" => ["multiple" => "N"],
                "default" => false
            ],
            [
                "id" => "OBSERVERS",
                "name" => Loc::getmessage("OBSERVERS"),
                'type' => 'dest_selector',
                'default' => false,
                'params' =>
                    [
                        'apiVersion' => '3',
                        'context' => 'D',
                        'multiple' => 'Y',
                        'contextCode' => 'U',
                        'enableAll' => 'N',
                        'enableSonetgroups' => 'N',
                        'allowEmailInvitation' => 'N',
                        'allowSearchEmailUsers' => 'N',
                        'departmentSelectDisable' => 'Y',
                        'isNumeric' => 'Y',
                        'prefix' => 'USER',
                    ]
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
            'IPR_PROGRAM_TEMPLATES' => [
                'id' => 'IPR_PROGRAM_TEMPLATES',
                'name' => Loc::getMessage('IPR_PROGRAM_TEMPLATES'),
                'default' => false,
                'sort' => 'IPR_PROGRAM_TEMPLATES'
            ],
            'EMPLOYEE' => [
                'id' => 'EMPLOYEE',
                'name' => Loc::getMessage('EMPLOYEE'),
                'default' => true
            ],
            'MANAGER' => [
                'id' => 'MANAGER',
                'name' => Loc::getMessage('MANAGER'),
                'default' => true
            ],
            'CUR_POSITION_LINK' => [
                'id' => 'CUR_POSITION_LINK',
                'name' => Loc::getMessage('CUR_POSITION_LINK'),
                'default' => true
            ],
            'CUR_POSITION_TEXT' => [
                'id' => 'CUR_POSITION_TEXT',
                'name' => Loc::getMessage('CUR_POSITION_TEXT'),
                'default' => true
            ],
            'TAR_POSITION' => [
                'id' => 'TAR_POSITION',
                'name' => Loc::getMessage('TAR_POSITION'),
                'default' => true
            ],
            'COMPETENCIES' => [
                'id' => 'COMPETENCIES',
                'name' => Loc::getMessage('COMPETENCIES'),
                'default' => true,
            ],
            'PROGRESS' => [
                'id' => 'PROGRESS',
                'name' => Loc::getMessage('PROGRESS'),
                'default' => true
            ],
            'ACTIVITY' => [
                'id' => 'ACTIVITY',
                'name' => Loc::getMessage('ACTIVITY'),
                'default' => true
            ],
            'STATUS' => [
                'id' => 'STATUS',
                'name' => Loc::getMessage('STATUS'),
                'default' => true
            ],
            'TYPE' => [
                'id' => 'TYPE',
                'name' => Loc::getMessage('TYPE'),
                'default' => false
            ],
            'TARGET_TYPE' => [
                'id' => 'TARGET_TYPE',
                'name' => Loc::getMessage('TARGET_TYPE'),
                'default' => false
            ],
            'DATE_CREATE' => [
                'id' => 'DATE_CREATE',
                'name' => Loc::getMessage('DATE_CREATE'),
                'default' => false,
                'sort' => 'DATE_CREATE'
            ],
            'START_FACT' => [
                'id' => 'START_FACT',
                'name' => Loc::getMessage('START_FACT'),
                'default' => false,
                'sort' => 'START_FACT'
            ],
            'FINISH_DATE' => [
                'id' => 'FINISH_DATE',
                'name' => Loc::getMessage('FINISH_DATE'),
                'default' => true
            ],
            'LEAD_TIME' => [
                'id' => 'LEAD_TIME',
                'name' => Loc::getMessage('LEAD_TIME'),
                'default' => true
            ],
            'FINISH_FACT' => [
                'id' => 'FINISH_FACT',
                'name' => Loc::getMessage('FINISH_FACT'),
                'default' => true,
                'sort' => 'FINISH_FACT'
            ]
        ];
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
        global $USER;
        $dataList = [];
        $arDashboardList = [];
        $arUsersIds = [];
        $percent = 0;

        $res = \CIBlockElement::GetList(
            self::$arSort['sort'],
            self::$arFilter,
            false,
            ($export === '') ? self::$navParams : []
        );
        while ($row = $res->GetNextElement()) {
            $arFields = $row->GetFields();
            $arFields['PROPERTIES'] = $row->GetProperties();

            $arUsersIds[$arFields['PROPERTIES']["CUR_MANAGER"]["VALUE"]] = $arFields['PROPERTIES']["CUR_MANAGER"]["VALUE"];
            $arUsersIds[$arFields['PROPERTIES']["SOTRUDNIK"]["VALUE"]] = $arFields['PROPERTIES']["SOTRUDNIK"]["VALUE"];
            $arDashboardList[$arFields['ID']] = $arFields;
        }
        $userList = $this->getUserList($arUsersIds);

        foreach ($arDashboardList as $id => $data) {

            if (!$arIpr = \IPR\Element::GetByID($data['ID']))
                continue;

            $CUR_POSITION_LINK = '';

            $arIpr["PERCENT"] = round(\IPR\Action::getIprActionsPercent($arIpr['ID']));
            if(is_array($arIpr['USER']) && !empty($arIpr['USER']['ID'])) {
                $arIpr['RANGES'] = \IPR\Action::getUserLastActivity($arIpr['USER']['ID'], $arIpr['ID']);
            }
            if(is_array($arIpr['RANGES'])) {
                $arIpr['RANGES'] = array_slice($arIpr['RANGES'], -3, 3, true);
            }

            if (!empty($arIpr['USER']['UF_POSITION'])) {
                $CUR_POSITION_LINK = \IPR\Position::GetByID($arIpr['USER']['UF_POSITION'])["NAME"];
            }

            if ($export === 'csv') {
                if (is_array($arIpr['COMPETENTIES'])) {
                    $COMPETENCIES = '';
                    $total = count($arIpr['COMPETENTIES']);
                    $counter = 0;
                    foreach ($arIpr['COMPETENTIES'] as $competence) {
                        $counter++;

                        $COMPETENCIES .= $competence['PROPERTIES']['COMPETENCY']['DESCRIPTION'];
                        if($counter !== $total){
                            $COMPETENCIES .= ', ';
                        }
                    }
                }
                $EMPLOYEE = $userList[$data['PROPERTIES']['SOTRUDNIK']['VALUE']];
                $PROGRESS = $arIpr["PERCENT"] . '%';
                $STATUS = $arIpr['PROPERTIES']['STATUS']['VALUE'];

                if ($data['PROPERTIES']['STATUS']['VALUE_XML_ID'] == "NEW") {
                    $ACTIVITY = Loc::getMessage('IPR_CABINET_IPR_NEW');
                } else {
                    $counter = 0;
                    if (is_array($arIpr['RANGES'])) {
                        $ACTIVITY = '';
                        foreach ($arIpr['RANGES'] as $key => $arMonth) {
                            $counter++;
                            if ($counter > 3)
                                break;
                            $closed = 0;
                            $create = 0;
                            foreach ($arMonth as $week => $arWeek) {
                                if (!empty($arWeek['ACTIVITIES'])) {
                                    foreach ($arWeek['ACTIVITIES'] as $day => $arDay) {
                                        foreach ($arDay as $arActivity) {
                                            if($arActivity['ACTION_TYPE'] == "CREATED")
                                                $create++;
                                            if($arActivity['ACTION_TYPE'] == "CLOSED")
                                                $closed++;
                                        }
                                    }
                                }
                            }
                            $ACTIVITY .= Loc::getMessage('IPR_CABINET_MONTH_' . $key). ' - ' . Loc::getMessage("IPR_CABINET_ACTIONS_ADD_CLOSED", array("#ADD#"=> $create, "#CLOSED#"=>$closed));
                        }
                    }
                }
            } else {

                $STATUS = '<span class="status-text-' . $arIpr['PROPERTIES']['STATUS']['VALUE_XML_ID'] . '">' . $data['PROPERTIES']['STATUS']['VALUE'] . '</span>';
                $EMPLOYEE = Loc::getMessage("EMPLOYEE_URL", array("#USER_ID#" => $USER->GetID(), "#ID#" => $data['ID'], "#FIO#" => $userList[$data['PROPERTIES']['SOTRUDNIK']['VALUE']]));
                $PROGRESS = Loc::getMessage("PERCENT_HTML", array("#PERCENT#" => $arIpr["PERCENT"]));

                ob_start();
                if ($data['PROPERTIES']['STATUS']['VALUE_XML_ID'] == "NEW") { ?>
                    <span style="color: #e6e6e6;"><?= Loc::getMessage('IPR_CABINET_IPR_NEW'); ?></span>
                <? } else { ?>
                    <div class="ipr-graph">
                        <?
                        $counter = 0;
                        if (is_array($arIpr['RANGES'])) {
                            foreach ($arIpr['RANGES'] as $key => $arMonth) {
                                $counter++;
                                if ($counter > 3)
                                    break;
                                ?>
                                <div class="item-graf">
                                    <div class="month-title"><?= Loc::getMessage('IPR_CABINET_MONTH_' . $key); ?></div>
                                    <div class="days-wrapper">
                                        <? foreach ($arMonth as $week => $arWeek) { ?>

                                            <div <? if ($arWeek['STATUS'] > 1) { ?> onclick="BX.IPR.Dashboard.list.showActions('<?= $key; ?>-<?= $week; ?>-<?= $arIpr['ID']; ?>');"<? } ?>
                                                    class="ipr-week week-status-<?= $arWeek['STATUS']; ?>">
                                                <div id="week-center-<?= $key; ?>-<?= $week; ?>-<?= $arIpr['ID']; ?>"
                                                     class="week-center"></div>
                                                <? if (!empty($arWeek['ACTIVITIES'])) { ?>
                                                    <div id="week-<?= $key; ?>-<?= $week; ?>-<?= $arIpr['ID']; ?>"
                                                         style="display: none;">
                                                        <div class="act-list-title"><?= $arWeek['FROM']; ?>
                                                            - <?= $arWeek['TO']; ?></div>
                                                        <?php
                                                        ksort($arWeek['ACTIVITIES']);
                                                        foreach ($arWeek['ACTIVITIES'] as $day => $arDay) {
                                                            foreach ($arDay as $arActivity) {
                                                                ?>
                                                                <div class="act-list-row">
                                                                    <span class="act-list-marker week-status-<?= $arActivity['ACTION_STATUS']; ?>"></span><span
                                                                            class="act-list-date"><?= $day; ?></span><?= Loc::getMessage('IPR_CABINET_ACTIONS_' . $arActivity['ACTION_TYPE']); ?><?= ($arActivity['ACTION_TYPE'] == "CREATED" || $arActivity['ACTION_TYPE'] == "CLOSED" ? ": " . (!empty($arActivity['INFO']['NAME']) ? '<a target="_blank" href="' . $arActivity['INFO']['URL'] . '">' . $arActivity['INFO']['NAME'] . '</a>' : '<a target="_blank" href="' . $arActivity['INFO']['URL'] . '">' . $arActivity['INFO']['TITLE'] . '</a>') : ""); ?>
                                                                </div>
                                                                <?
                                                            }
                                                        }
                                                        ?>
                                                    </div>
                                                <? } ?>
                                            </div>
                                            <?
                                        } ?>
                                    </div>
                                </div>
                                <?
                            }
                        } ?>
                    </div>
                <?php }

                $ACTIVITY = ob_get_contents();
                ob_end_clean();
            }

            if ($data['PROPERTIES']['TYPE']['VALUE_XML_ID'] == "PIS") {
                $LEAD_TIME = $data['PROPERTIES']['PERIOD_PIS']['VALUE'];
                $TYPE = Loc::getmessage("IPR_DASHBOARD_FILTER_TYPE_PIS");
            } else {
                $LEAD_TIME = $data['PROPERTIES']['PERIOD']['VALUE'];
                $TYPE = Loc::getmessage("IPR_DASHBOARD_FILTER_TYPE_IPR");
            }

            $competencyIds = array_reduce($arIpr['COMPETENTIES'], function ($competencyIds, $item) {
                $competencyId = $item['PROPERTIES']['COMPETENCY']['VALUE'];
                if ($competencyId) {
                    $competencyIds[] = $competencyId;
                }

                return $competencyIds;
            }, []);

            ob_start();
            global $APPLICATION;
            $APPLICATION->IncludeComponent(
                "ithive:personal.cabinet.program.info.competencies",
                "",
                [
                    "PROGRAM_ID" => $data["ID"],
                    "USER_ID" => $data['PROPERTIES']['CUR_MANAGER']['VALUE'],
                    "HEADER_SHOW" => "N"
                ]
            );
            $html = ob_get_contents();
            ob_end_clean();

            $elementTemplateName = $data['NAME'];

            if ($data['PROPERTIES']['IPR_PROGRAM_TEMPLATES']['VALUE']) {
                $arElementTemplate = \Bitrix\Iblock\Elements\ElementProgramTemplatesTable::getList([
                    'filter' => ['ID' => $data['PROPERTIES']['IPR_PROGRAM_TEMPLATES']['VALUE']],
                    'select' => ['ID', 'NAME',],
                ]);

                if($arElement = $arElementTemplate->fetch()) {
                    $elementTemplateName = $arElement['NAME'];
                }
            }


            $dataList['DATA'][] = [
                'id' => 'ipr_' . $data['ID'],
                'data' => [
                    'EMPLOYEE' => $EMPLOYEE,
                    'MANAGER' => $userList[$data['PROPERTIES']['CUR_MANAGER']['VALUE']],
                    'CUR_POSITION_TEXT' => $arIpr['USER']['WORK_POSITION_TEXT'],
                    'CUR_POSITION_LINK' => $CUR_POSITION_LINK,
                    'TAR_POSITION' => $arIpr['PROPERTIES']['TARGET_POSITION']['DESCRIPTION'],
                    'PROGRESS' => $PROGRESS,
                    'ACTIVITY' => $ACTIVITY,
                    'STATUS' => $STATUS,
                    'TYPE' => $TYPE,
                    'TARGET_TYPE' => $arIpr['PROPERTIES']['TARGET']['VALUE'],
                    'DATE_CREATE' => $data['DATE_CREATE'],
                    'START_FACT' => $arIpr['PROPERTIES']['START_FACT']['VALUE'],
                    'FINISH_DATE' => $data['PROPERTIES']['FINISH_DATE']['VALUE'],
                    'OBSERVERS' => $data['PROPERTIES']['OBSERVERS']['VALUE'],
                    'LEAD_TIME' => $LEAD_TIME,
                    'FINISH_FACT' => $data['PROPERTIES']['FINISH_FACT']['VALUE'],
                    'IPR_PROGRAM_TEMPLATES' => $elementTemplateName,
                    'COMPETENCIES' => $COMPETENCIES,
                ],
                'actions' => [
                    [
                        'html' => '<span>' . Loc::getMessage('OPEN') . '</span>',
                        'onclick' => 'BX.SidePanel.Instance.open("/company/personal/user/' . $USER->GetID() . '/ipr/show/' . $data['ID'] . '/");',
                        'default' => true,
                        'text' => Loc::getMessage("OPEN_HOVER_TEXT")
                    ]
                ],
                'editable' => [
                    'Y'
                ],
                'columns' => [
                    'COMPETENCIES' => $html,
                ],
            ];
        }

        self::$navObject->setRecordCount($res->selectedRowsCount());
        $dataList['TOTAL_ROWS_COUNT'] = $res->selectedRowsCount();
        $dataList['VISIBLE_GRID_COLUMNS'] = self::$gridOptions->GetVisibleColumns();
        if (count($dataList['VISIBLE_GRID_COLUMNS']) === 0) {
            $dataList['VISIBLE_GRID_COLUMNS'] = array_keys($this->getGridColumnList());
        }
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
        self::$arSort = self::$gridOptions->GetSorting(['sort' => ['DATE_CREATE' => 'desc'], 'vars' => ['by' => 'by', 'order' => 'order']]);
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
        $filterOption = new FilterOptions(self::$componentId . '___filter');
        $filterData = $filterOption->getFilter([]);

        foreach ($filterData as $key => &$value) {
            switch ($key) {
                case "FIND":
                case "NAME":
                    if ($value) {
                        $arUserIDs = [];
                        $arUserFilter = [
                            'ACTIVE' => "Y",
                            'NAME' => $value,
                        ];
                        $elementsResult = CUser::GetList(($by = "ID"), ($order = "ASC"), $arUserFilter);
                        while ($rsUser = $elementsResult->Fetch()) {
                            $arUserIDs[] = $rsUser['ID'];
                        }
                        $filterData["PROPERTY_SOTRUDNIK"] = $arUserIDs;
                        unset($filterData[$key]);
                    }
                    break;
                case "DEPT":
                    $arUserIDs = [];
                    foreach ($value as $code) {
                        $arUserIDs = array_merge($arUserIDs, \IthiveiprInclude::extractUsersFromExtendedGroup($code));
                    }
                    if (!empty($arUserIDs)) {
                        $filterData['PROPERTY_SOTRUDNIK'] = $arUserIDs;
                    } else {
                        $filterData['PROPERTY_SOTRUDNIK'] = false;
                    }
                    break;
                case "STATUS":
                case "PERIOD":
                case "TARGET":
                case "TYPE":
                    $statusId = \CIBlockPropertyEnum::GetList([], ["IBLOCK_ID" => $this->iblockID, "CODE" => $key, "XML_ID" => $value])->Fetch()["ID"];
                    $filterData['PROPERTY_' . $key] = $statusId;
                    unset($filterData[$key]);
                    break;
                case "MANAGER":
                    $filterData['PROPERTY_CUR_MANAGER'] = mb_substr($value, 1);
                    break;
                case "CUR_POSITION_LINK":
                    $arUserIDs = [];
                    $arUserFilter = [
                        'ACTIVE' => "Y",
                        'UF_POSITION' => $value,
                    ];
                    $elementsResult = CUser::GetList(($by = "ID"), ($order = "ASC"), $arUserFilter);
                    while ($rsUser = $elementsResult->Fetch()) {
                        $arUserIDs[] = $rsUser['ID'];
                    }
                    if (!empty($arUserIDs)) {
                        $filterData['PROPERTY_SOTRUDNIK'] = $arUserIDs;
                    } else {
                        $filterData['PROPERTY_SOTRUDNIK'] = false;
                    }
                    break;
                case "CUR_POSITION_TEXT":
                    $arUserIDs = [];
                    $arUserFilter = [
                        'ACTIVE' => "Y",
                        'WORK_POSITION' => $value,
                    ];
                    $elementsResult = CUser::GetList(($by = "ID"), ($order = "ASC"), $arUserFilter);
                    while ($rsUser = $elementsResult->Fetch()) {
                        $arUserIDs[] = $rsUser['ID'];
                    }
                    if (!empty($arUserIDs)) {
                        $filterData['PROPERTY_SOTRUDNIK'] = $arUserIDs;
                    } else {
                        $filterData['PROPERTY_SOTRUDNIK'] = false;
                    }
                    break;
                case "OBSERVERS":
                    foreach ($value as $observer) {
                        $filterData['PROPERTY_OBSERVERS'][] = mb_substr($observer, 1);
                    }
                    break;
                case "TAR_POSITION":
                    $filterData['PROPERTY_' . $key] = $value;
                    break;
                case "IPR_PROGRAM_TEMPLATES":
                    $filterData['PROPERTY_' . $key] = $value;
                    break;
                case "DATE_CREATE_from":
                    $filterData['>=DATE_CREATE'] = $value;
                    $filterData['!DATE_CREATE'] = false;
                    unset($filterData[$key]);
                    break;
                case "DATE_CREATE_to":
                    $filterData['<=DATE_CREATE'] = $value;
                    $filterData['!DATE_CREATE'] = false;
                    unset($filterData[$key]);
                    break;
                case "FINISH_DATE_from":
                case "START_FACT_from":
                case "FINISH_FACT_from":
                    $format = "Y-m-d H:i:s";
                    if ($key == "FINISH_DATE_from")
                        $format = "Y-m-d";
                    $filterData['>=PROPERTY_' . str_replace('_from', "", $key)] = date($format, strtotime($value));
                    $filterData['!PROPERTY_' . str_replace('_from', "", $key)] = false;
                    break;
                case "START_FACT_to":
                case "FINISH_DATE_to":
                case "FINISH_FACT_to":
                    $format = "Y-m-d H:i:s";
                    if ($key == "FINISH_DATE_to")
                        $format = "Y-m-d";
                    $filterData['<=PROPERTY_' . str_replace('_to', "", $key)] = date($format, strtotime($value));
                    $filterData['!PROPERTY_' . str_replace('_to', "", $key)] = false;

                    break;
                case "PRESET_ID":
                case "FILTER_ID":
                case "FILTER_APPLIED":
                    unset($filterData[$key]);
                    break;
            }
        }

        $filterData['ACTIVE'] = 'Y';
        $filterData['IBLOCK_ID'] = $this->iblockID;
        self::$arFilter = $filterData;
    }
    # endregion

    # region Toolbar
    /**
     * Add toolbar on page
     *
     * @return void
     */
    private function addToolbar()
    {
        foreach ($this->getToolbarButtons() as $button) {
            Toolbar::addButton($button);
        }
        Toolbar::addFilter($this->getToolbarFilter());
    }

    /**
     * Get button list for toolbar
     *
     * @return array
     */
    private function getToolbarButtons(): array
    {
        $buttonList = [];
        $buttonList[] = [
            'color' => Color::LIGHT_BORDER,
            'icon' => Icon::SETTINGS,
            'dataset' => [
                'id' => $this->arResult['GRID']['ID'] . '___settings',
            ]
        ];
        return $buttonList;
    }

    /**
     * get filter for toolbar
     *
     * @return array
     */
    private function getToolbarFilter(): array
    {
        return [
            'FILTER_ID' => $this->arResult['FILTER']['ID'],
            'GRID_ID' => $this->arResult['GRID']['ID'],
            'FILTER' => $this->arResult['FILTER']['COLUMNS'],
            'FILTER_PRESETS' => $this->arResult['FILTER']['PRESETS'],
            'ENABLE_LIVE_SEARCH' => false,
            'ENABLE_LABEL' => true,
        ];
    }
    # endregion

    # region Export
    /**
     * Get exported file
     *
     * @param $fileType - file type
     * @return array|false|mixed|void
     * @throws ArgumentException
     * @throws ObjectPropertyException
     * @throws SystemException
     * @throws LoaderException
     */
    public function exportListAction($fileType)
    {
        Loader::includeModule(self::$MODULE_ID);
        if ($fileType === 'csv') {

            $data = $this->getGridRowList('csv');
            ob_start();
            Header('Content-Type: text/csv');
            // region Construct CSV
            foreach ($data['VISIBLE_GRID_COLUMNS'] as $fieldName) {
                if($fieldName == "ACTIVITY")
                    $fieldName = "ACTIVITY_XML";
                echo Loc::getMessage($fieldName) . ';';
            }
            echo PHP_EOL;

            foreach ($data['DATA'] as $index => $row) {
                foreach ($data['VISIBLE_GRID_COLUMNS'] as $fieldName) {
                    echo $data['DATA'][$index]['data'][$fieldName] . ';';
                }
                echo PHP_EOL;
            }
            // endregion
            $content = ob_get_contents();
            ob_end_clean();

            $oldFileId = 0;
            $res = CFile::GetList(
                [],
                [
                    'ORIGINAL_NAME' => 'ipr_dashboard_list.csv'
                ]
            );
            while ($row = $res->Fetch()) {
                $oldFileId = $row['ID'];
            }

            $fileId = CFile::SaveFile(
                [
                    'name' => 'ipr_dashboard_list.csv',
                    'content' => $content,
                    'module_id' => self::$MODULE_ID,
                    'old_file' => $oldFileId,
                    'tmp_name' => 'csv/'
                ],
                '/ipr.dashboard.list/csv/'
            );

            return CFile::GetFileArray($fileId);

        }
    }

    # endregion
}
