<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Iblock\ElementTable;
use Bitrix\Main\Config\Option;
use Bitrix\Main\Grid\Options as GridOptions;
use Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\UI\Filter\Options as FilterOptions;
use Bitrix\Main\UI\PageNavigation;
use Bitrix\Main\UserTable;
use IPR\API\IprRmAction\IprRmAction;
use IPR\Helpers\Url;

class IprOntherplace extends CBitrixComponent
{
    protected $gridId = 'ipr_ontherplace';

    protected $iblockId;

    protected $competentiesList = [];

    /**
     * @var FilterOptions $filterOptions
     */
    protected $filterOptions;

    /**
     * @var GridOptions $gridOptions
     */
    protected $gridOptions;

    public function __construct($component = null)
    {
        parent::__construct($component);

        Loader::includeModule('iblock');
        Loader::includeModule('ithive.ipr');

        $this->filterOptions = new FilterOptions($this->gridId);
        $this->gridOptions = new GridOptions($this->gridId);
    }

    protected function getCompetencies()
    {
        if (!$this->competentiesList) {
            $dbItems = ElementTable::getList([
                'select' => [
                    'ID',
                    'NAME',
                ],
                'filter' => [
                    '=IBLOCK_ID' => Option::get('ithive.ipr', 'ipr_iblock_competenties'),
                ],
            ]);
            while ($item = $dbItems->fetch()) {
                $this->competentiesList[$item['ID']] = $item['NAME'];
            }
        }

        return $this->competentiesList;
    }

    public function executeComponent()
    {
        $this->prepareResult();

        $this->includeComponentTemplate();
    }

    protected function prepareResult()
    {
        $data = $this->getData();

        $this->arResult = [
            'GRID' => [
                'GRID_ID' => $this->gridId,
                'COLUMNS' => $this->getGridColumns(),
                'ROWS' => $data['items'],
                'NAV_OBJECT' => $data['nav'],
                'AJAX_MODE' => 'Y',
                'SHOW_ROW_CHECKBOXES' => false,
                'PAGE_SIZES' => [
                    ['NAME' => '10', 'VALUE' => '10'],
                    ['NAME' => '20', 'VALUE' => '20'],
                ],
                'AJAX_OPTION_JUMP' => 'N',
                'SHOW_CHECK_ALL_CHECKBOXES' => false,
                'SHOW_ROW_ACTIONS_MENU' => true,
                'SHOW_GRID_SETTINGS_MENU' => true,
                'SHOW_NAVIGATION_PANEL' => true,
                'SHOW_PAGINATION' => true,
                'SHOW_SELECTED_COUNTER' => false,
                'SHOW_TOTAL_COUNTER' => true,
                'SHOW_PAGESIZE' => true,
                'SHOW_ACTION_PANEL' => true,
                'ALLOW_COLUMNS_SORT' => true,
                'ALLOW_COLUMNS_RESIZE' => true,
                'ALLOW_HORIZONTAL_SCROLL' => true,
                'ALLOW_SORT' => true,
                'ALLOW_PIN_HEADER' => true,
                'AJAX_OPTION_HISTORY' => 'N',
                'TOTAL_ROWS_COUNT' => $data['nav']->getRecordCount(),
            ],
            'FILTER' => [
                'FILTER_ID' => $this->gridId,
                'GRID_ID' => $this->gridId,
                'FILTER' => $this->getFilterColumns(),
                'ENABLE_LIVE_SEARCH' => false,
                'ENABLE_LABEL' => true,
                'AJAX_MODE' => 'N',
            ],
        ];
    }

    protected function getFilterColumns()
    {
        $columns = [
            'NAME' => [
                'id' => 'NAME',
                'name' => Loc::getMessage('IO_NAME'),
            ],
            'REQUIRED.VALUE' => [
                'id' => 'REQUIRED.VALUE',
                'name' => Loc::getMessage('IO_REQUIRED'),
                'type' => 'list',
                'items' => $this->getCompetencies(),
                'params' => [
                    'multiple' => 'Y',
                ],
            ],
            'RECOMMENDED.VALUE' => [
                'id' => 'RECOMMENDED.VALUE',
                'name' => Loc::getMessage('IO_RECOMMENDED'),
                'type' => 'list',
                'items' => $this->getCompetencies(),
                'params' => [
                    'multiple' => 'Y',
                ],
            ],
            'PREVIEW_TEXT' => [
                'id' => 'PREVIEW_TEXT',
                'name' => Loc::getMessage('IO_DESCRIPTION'),
            ],
            'PRIVATE.VALUE' => [
                'id' => 'PRIVATE.VALUE',
                'name' => Loc::getMessage('IO_PRIVATE'),
                'type' => 'dest_selector',
                'params' => [
                    'apiVersion' => '3',
                    'context' => 'IPR_FILTER_PRIVATE_VALUE',
                    'multiple' => 'Y',
                    'contextCode' => 'U',
                    'enableAll' => 'N',
                    'enableSonetgroups' => 'N',
                    'allowEmailInvitation' => 'N',
                    'allowSearchEmailUsers' => 'Y',
                    'departmentSelectDisable' => 'Y',
                    'isNumeric' => 'Y',
                    'prefix' => 'U',
                ],
            ],
            'DATE_CREATE' => [
                'id' => 'DATE_CREATE',
                'name' => Loc::getMessage('IO_DATE_CREATE'),
                'type' => 'date',
            ],
            'CREATED_BY' => [
                'id' => 'CREATED_BY',
                'name' => Loc::getMessage('IO_CREATED_BY'),
                'type' => 'dest_selector',
                'params' => [
                    'apiVersion' => '3',
                    'context' => 'IPR_FILTER_CREATED_BY',
                    'multiple' => 'Y',
                    'contextCode' => 'U',
                    'enableAll' => 'N',
                    'enableSonetgroups' => 'N',
                    'allowEmailInvitation' => 'N',
                    'allowSearchEmailUsers' => 'Y',
                    'departmentSelectDisable' => 'Y',
                    'isNumeric' => 'Y',
                    'prefix' => 'U',
                ],
            ],
            'TIMESTAMP_X' => [
                'id' => 'TIMESTAMP_X',
                'name' => Loc::getMessage('IO_TIMESTAMP_X'),
                'type' => 'date',
            ],
            'MODIFIED_BY' => [
                'id' => 'MODIFIED_BY',
                'name' => Loc::getMessage('IO_MODIFIED_BY'),
                'type' => 'dest_selector',
                'params' => [
                    'apiVersion' => '3',
                    'context' => 'LIBRARY_FILTER_CREATED_BY',
                    'multiple' => 'Y',
                    'contextCode' => 'U',
                    'enableAll' => 'N',
                    'enableSonetgroups' => 'N',
                    'allowEmailInvitation' => 'N',
                    'allowSearchEmailUsers' => 'Y',
                    'departmentSelectDisable' => 'Y',
                    'isNumeric' => 'Y',
                    'prefix' => 'U',
                ],
            ],
        ];

        // Remove filter column PRIVATE for users without access to all records
        if (!\IPR\Helpers\User::canReadAllIprRmActions()) {
            unset($columns['PRIVATE.VALUE']);
        }

        return $columns;
    }

    protected function getGridColumns()
    {
        return [
            [
                'id' => 'NAME',
                'name' => Loc::getMessage('IO_NAME'),
                'sort' => 'NAME',
                'default' => true,
            ],
            [
                'id' => 'REQUIRED_VALUE',
                'name' => Loc::getMessage('IO_REQUIRED'),
                'sort' => 'NAME',
                'default' => true,
            ],
            [
                'id' => 'RECOMMENDED_VALUE',
                'name' => Loc::getMessage('IO_RECOMMENDED'),
                'sort' => 'NAME',
                'default' => true,
            ],
            [
                'id' => 'PREVIEW_TEXT',
                'name' => Loc::getMessage('IO_DESCRIPTION'),
                'sort' => 'PREVIEW_TEXT',
                'default' => true,
            ],
            [
                'id' => 'PRIVATE_VALUE',
                'name' => Loc::getMessage('IO_PRIVATE'),
                'sort' => 'PRIVATE.VALUE',
                'default' => true,
            ],
            [
                'id' => 'DATE_CREATE',
                'name' => Loc::getMessage('IO_DATE_CREATE'),
                'sort' => 'DATE_CREATE',
            ],
            [
                'id' => 'CREATED_BY',
                'name' => Loc::getMessage('IO_CREATED_BY'),
                'sort' => 'CREATED_BY',
            ],
            [
                'id' => 'TIMESTAMP_X',
                'name' => Loc::getMessage('IO_TIMESTAMP_X'),
                'sort' => 'TIMESTAMP_X',
            ],
            [
                'id' => 'MODIFIED_BY',
                'name' => Loc::getMessage('IO_MODIFIED_BY'),
                'sort' => 'MODIFIED_BY',
            ],
        ];
    }

    protected function getData()
    {
        $navParams = $this->gridOptions->GetNavParams();
        $nav = new PageNavigation($this->gridId);
        $nav->allowAllRecords(true)
            ->setPageSize($navParams['nPageSize'])
            ->initFromUri();

        $arIds = [-1];
        $runtime = [
            'REQUIRED_VALUE' => [
                'data_type' => 'string',
                'expression' => [
                    '%s',
                    'REQUIRED.VALUE',
                ],
            ],
            'RECOMMENDED_VALUE' => [
                'data_type' => 'string',
                'expression' => [
                    '%s',
                    'RECOMMENDED.VALUE',
                ],
            ],
            'PRIVATE_VALUE' => [
                'data_type' => 'string',
                'expression' => [
                    '%s',
                    'PRIVATE.VALUE',
                ],
            ],
        ];

        $dbIds = IprRmAction::getList([
//            'runtime' => $runtime,
            'select' => ['ID'],
            'filter' => $this->getFilter(),
            'limit' => $nav->getLimit(),
            'offset' => $nav->getOffset(),
            'order' => $this->getOrderBy(),
            'count_total' => true,
        ]);
        while ($item = $dbIds->fetch()) {
            $arIds[] = $item['ID'];
        }
        $nav->setRecordCount($dbIds->getCount());

        $userIds = [-1];
        $dbItems = IprRmAction::getList([
            'runtime' => $runtime,
            'select' => [
                'ID',
                'NAME',
                'REQUIRED_VALUE',
                'RECOMMENDED_VALUE',
                'PREVIEW_TEXT',
                'PRIVATE_VALUE',
                'DATE_CREATE',
                'CREATED_BY',
                'TIMESTAMP_X',
                'MODIFIED_BY',
            ],
            'filter' => [
                '=ID' => $arIds,
            ],
            'order' => $this->getOrderBy(),
        ]);
        $arItems = [];
        while ($item = $dbItems->fetch()) {
            if (!isset($arItems[$item['ID']])) {
                $arItems[$item['ID']] = [
                    'ID' => $item['ID'],
                    'NAME' => $item['NAME'],
                    'REQUIRED_VALUE' => [],
                    'RECOMMENDED_VALUE' => [],
                    'PREVIEW_TEXT' => (string)$item['PREVIEW_TEXT'],
                    'PRIVATE_VALUE' => $item['PRIVATE_VALUE'],
                    'DATE_CREATE' => $item['DATE_CREATE'],
                    'CREATED_BY' => $item['CREATED_BY'],
                    'TIMESTAMP_X' => $item['TIMESTAMP_X'],
                    'MODIFIED_BY' => $item['MODIFIED_BY'],
                ];

                $userIds[] = $item['PRIVATE_VALUE'];
                $userIds[] = $item['MODIFIED_BY'];
            }

            $requiredId = intval($item['REQUIRED_VALUE']);
            if ($requiredId && !in_array($requiredId, $arItems[$item['ID']]['REQUIRED_VALUE'])) {
                $arItems[$item['ID']]['REQUIRED_VALUE'][] = $requiredId;
            }

            $recommendedId = intval($item['RECOMMENDED_VALUE']);
            if ($recommendedId && !in_array($recommendedId, $arItems[$item['ID']]['RECOMMENDED_VALUE'])) {
                $arItems[$item['ID']]['RECOMMENDED_VALUE'][] = $recommendedId;
            }
        }

        $dbUsers = UserTable::getList([
            'select' => [
                'ID',
                'NAME',
                'LAST_NAME',
                'SECOND_NAME',
                'LOGIN',
                'WORK_POSITION',
                'PERSONAL_GENDER',
            ],
            'filter' => [
                '=ID' => $userIds,
            ],
        ]);
        $arUsers = [];
        while ($user = $dbUsers->fetch()) {
            $user['FULL_NAME'] = CUser::FormatName(CSite::GetNameFormat(), $user, true, false);
            $arUsers[$user['ID']] = $user;
        }

        global $USER;
        $isInHrDepartmentGroup = \IPR\Helpers\User::isInHrDepartmentGroup($USER->GetID());

        $arData = [];
        foreach ($arItems as $item) {
            $actions = [];

            $detailUrl = Url::ontheplaceDetail($item['ID']);
            $actions[] = [
                'text' => Loc::getMessage('IO_ACTION_OPEN_TITLE'),
                'onclick' => "BX.Ipr.Ontheplace.openSlider('{$detailUrl}', 721)",
            ];

            if (\IPR\Helpers\User::canEditIprRmAction($item['ID'])) {
                $editUrl = Url::ontheplaceEdit($item['ID']);
                $actions[] = [
                    'text' => Loc::getMessage('IO_ACTION_EDIT_TITLE'),
                    'onclick' => "BX.Ipr.Ontheplace.openSlider('{$editUrl}')",
                ];
            }
            if (\IPR\Helpers\User::canDeleteIprRmAction($item['ID'])) {
                $removeUrl = Url::ontheplaceRemove($item['ID']);
                $actions[] = [
                    'text' => Loc::getMessage('IO_ACTION_REMOVE_TITLE'),
                    'onclick' => "BX.Ipr.Ontheplace.openSlider('{$removeUrl}', 721)",
                ];
            }

            $columns = [
                'REQUIRED_VALUE' => $this->makeCompetencyColumns($item['REQUIRED_VALUE']),
                'RECOMMENDED_VALUE' => $this->makeCompetencyColumns($item['RECOMMENDED_VALUE']),
                'PREVIEW_TEXT' => \IPR\Helpers\Text::replaceLinksToHtml($item['PREVIEW_TEXT']),
                'PRIVATE_VALUE' => $this->makeUserColumn($item['PRIVATE_VALUE'], $arUsers[$item['PRIVATE_VALUE']]),
                'CREATED_BY' => $this->makeUserColumn($item['CREATED_BY'], $arUsers[$item['CREATED_BY']]),
                'MODIFIED_BY' => $this->makeUserColumn($item['MODIFIED_BY'], $arUsers[$item['MODIFIED_BY']]),
            ];

            if ($isInHrDepartmentGroup || $USER->IsAdmin()) {
                $columns['NAME'] = $this->makeNameColumn($item['NAME'], $detailUrl);
            }

            $arData[] = [
                'data' => $item,
                'actions' => $actions,
                'columns' => $columns,
            ];
        }

        return [
            'items' => $arData,
            'nav' => $nav,
        ];
    }

    protected function getFilter()
    {
        $filter = [
            '=ACTIVE' => 'Y',
        ];
        $itemsFilter = $this->filterOptions->getFilter();
        foreach ($itemsFilter as $key => $arFilterVal) {
            switch ($key) {
                case 'FIND':
                case 'NAME':
                    if ($arFilterVal) {
                        $filter['%NAME'] = $arFilterVal;
                    }
                    break;
                case 'DATE_CREATE_from':
                case 'TIMESTAMP_X_from':
                    $key = str_replace('_from', '', $key);
                    $filter[">={$key}"] = $arFilterVal;
                    break;
                case 'DATE_CREATE_to':
                case 'TIMESTAMP_X_to':
                    $key = str_replace('_to', '', $key);
                    $filter["<={$key}"] = $arFilterVal;
                    break;
                case 'REQUIRED.VALUE':
                case 'RECOMMENDED.VALUE':
                case 'PRIVATE.VALUE':
                case 'CREATED_BY':
                case 'MODIFIED_BY':
                    $filter["={$key}"] = $arFilterVal;
                    break;
                case 'PREVIEW_TEXT':
                    $filter["%{$key}"] = $arFilterVal;
                    break;
            }
        }

        if (!\IPR\Helpers\User::canReadAllIprRmActions()) {
            global $USER;
            $filter[] = [
                'LOGIC' => 'OR',
                ['=PRIVATE.VALUE' => $USER->GetID()],
                ['=PRIVATE.VALUE' => false],
            ];
            unset($filter['=PRIVATE.VALUE']);
        }

        return $filter;
    }

    protected function makeNameColumn($name, $url)
    {
        return Loc::getMessage('IO_NAME_COL_HTML', [
            '#URL#' => $url,
            '#NAME#' => $name,
        ]);
    }

    protected function makeUserColumn($userId, $user)
    {
        if (!$userId) {
            return '-';
        }

        if (!$user) {
            return $userId;
        }

        $userUrl = Option::get(
            'intranet',
            'path_user',
            '/company/personal/user/#USER_ID#/',
            $this->getSiteId()
        );
        $userUrl = str_replace('#USER_ID#', $userId, $userUrl);

        return "<a href='{$userUrl}'>{$user['FULL_NAME']}</a>";
    }

    protected function makeCompetencyColumns($competencyIds)
    {
        if (!$competencyIds) {
            return '-';
        }

        ob_start();
        global $APPLICATION;
        $APPLICATION->IncludeComponent('ithive:ipr.competencies.view', '', [
            'COMPETENCY_IDS' => $competencyIds,
        ]);
        $content = ob_get_contents();
        ob_end_clean();

        return $content;
    }

    protected function getOrderBy()
    {
        return $this->gridOptions->GetSorting([
            'sort' => [
                'ID' => 'DESC',
            ],
        ])['sort'];
    }
}