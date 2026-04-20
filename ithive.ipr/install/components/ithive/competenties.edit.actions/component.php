<?php if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Grid\Options as GridOptions;
use Bitrix\Tasks\Internals\Task\TemplateTable;
use Bitrix\Socialnetwork\WorkgroupTable;
use Bitrix\Main\UserTable;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Loader;

use IPR\Element;

/** @var array $arParams */
$action_type = $arParams['action_type'];
$selector = $arParams['selector'];
$arResult = [];
$arResult['ACTION_TYPE'] = $action_type;
$arResult['SELECTOR'] = $selector;
$arResult['PAGE_TITLE'] = CompetenceEditActionsComponentHelper::getPageTitle($action_type);
$arResult['GRID_PARAMS'] = CompetenceEditActionsComponentHelper::getGridData($action_type, $selector);
$arResult['FILTER_PARAMS'] = CompetenceEditActionsComponentHelper::getFilterParams($action_type);

$this->IncludeComponentTemplate();

class CompetenceEditActionsComponentHelper
{
    public static function getPageTitle($action_type)
    {
        switch ($action_type) {
            case 'event':
                return Loc::getMessage("PAGE_TITLE_EVENTS");
            case 'library':
                return Loc::getMessage("PAGE_TITLE_LIBRARY");
            case 'course':
                return Loc::getMessage("PAGE_TITLE_COURSE");
            case 'action':
                return Loc::getMessage("PAGE_TITLE_ACTIONS");
            case 'task_template':
                return Loc::getMessage("PAGE_TITLE_TASK_TEMPLATES");
        }
        return '';
    }

    public static function getGridData($action_type, $selector)
    {
        $grid_options = new GridOptions('competence_edit_actions_' . $action_type);
        $nav_params = $grid_options->GetNavParams();
        $navObject = new Bitrix\Main\UI\PageNavigation('competence_edit_actions_' . $action_type);
        $navObject->allowAllRecords(true)->setPageSize($nav_params['nPageSize'])->initFromUri();
        $columns = self::getColumns($action_type);
        $rows = self::getRows($action_type, $selector, $navObject);
        return self::getGridParams($navObject, $columns, $rows, $selector, $action_type);
    }

    private static function getColumns($action_type)
    {
        $result = [];
        switch ($action_type) {
            case 'event':
                $result = [
                    ['id' => 'ID', 'name' => 'ID', 'sort' => 'ID', 'default' => true],
                    ['id' => 'SECTION', 'name' => Loc::getMessage('GRID_COLUMN_SECTION'), 'sort' => 'SECTION', 'default' => true],
                    ['id' => 'NAME', 'name' => Loc::getMessage('GRID_COLUMN_NAME_EVENTS'), 'sort' => 'NAME', 'default' => true],
                ];
                break;
            case 'library':
                $result = [
                    ['id' => 'ID', 'name' => 'ID', 'sort' => 'ID', 'default' => true],
                    ['id' => 'SECTION', 'name' => Loc::getMessage('GRID_COLUMN_SECTION'), 'sort' => 'SECTION', 'default' => true],
                    ['id' => 'NAME', 'name' => Loc::getMessage('GRID_COLUMN_NAME_LIBRARY'), 'sort' => 'NAME', 'default' => true],
                ];
                break;
            case 'course':
                $result = [
                    ['id' => 'ID', 'name' => 'ID', 'sort' => 'LESSON_ID', 'default' => true],
                    ['id' => 'SECTION', 'name' => Loc::getMessage('GRID_COLUMN_SECTION'), 'sort' => 'UF_CATEGORY', 'default' => true],
                    ['id' => 'NAME', 'name' => Loc::getMessage('GRID_COLUMN_NAME_COURSE'), 'sort' => 'NAME', 'default' => true],
                    ['id' => 'TEST_COUNT', 'name' => Loc::getMessage('GRID_COLUMN_TEST_COUNT'), 'default' => true],
                ];
                break;
            case 'action':
                $result = [
                    ['id' => 'ID', 'name' => 'ID', 'sort' => 'ID', 'default' => true],
                    ['id' => 'NAME', 'name' => Loc::getMessage('GRID_COLUMN_NAME_ACTION'), 'sort' => 'NAME', 'default' => true],
                    ['id' => 'COMPETENCES', 'name' => Loc::getMessage('GRID_COLUMN_COMPETENCES'), 'sort' => 'COMPETENCES', 'default' => true],
                ];
                break;
            case 'task_template':
                $result = [
                    [
                        'id' => 'NAME',
                        'name' => Loc::getMessage('GRID_COLUMN_NAME_ACTION'),
                        'sort' => 'NAME',
                        'default' => true
                    ],
                    [
                        'id' => 'GROUP',
                        'name' => Loc::getMessage('GRID_COLUMN_GROUP'),
                        'sort' => 'GROUP',
                        'default' => true
                    ],
                    [
                        'id' => 'CREATED_BY',
                        'name' => Loc::getMessage('GRID_COLUMN_DIRECTOR'),
                        'sort' => 'CREATED_BY',
                        'default' => true
                    ]
                ];
                break;
        }
        return $result;
    }

    private static function getRows($action_type, $selector, &$navObject)
    {
        $grid_options = new GridOptions('competence_edit_actions_' . $action_type);
        $sort = $grid_options->GetSorting(['sort' => [], 'vars' => ['by' => 'by', 'order' => 'order']]);
        $filterOption = new Bitrix\Main\UI\Filter\Options('competence_edit_actions_filter_' . $action_type);
        $filterData = $filterOption->getFilter([]);
        $result = [];
        switch ($action_type) {
            case 'event':
                Loader::includeModule("iblock");
                $iblockID = intval(\Bitrix\Main\Config\Option::get("ithive.ipr", "ipr_iblock_activity", 0));
                if ($iblockID > 0) {
                    $arSelect = ["ID", "IBLOCK_ID", "NAME", "IBLOCK_SECTION_ID"];
                    $arFilter = ["IBLOCK_ID" => $iblockID, "ACTIVE" => "Y"];
                    if ($filterData['FIND'] != "") $arFilter['%NAME'] = $filterData['FIND'];
                    if ($filterData['NAME'] != "") $arFilter['%NAME'] = $filterData['NAME'];
                    if ($filterData['SECTION'] != "" && $filterData['SECTION'] != "undefined") $arFilter['SECTION_ID'] = $filterData['SECTION'];

                    $arNavigation = [];
                    if (!$navObject->allRecordsShown()) {
                        $arNavigation = ["nPageSize" => $navObject->getLimit(), "iNumPage" => $navObject->getCurrentPage()];
                    }

                    $rows = \CIBlockElement::GetList($sort['sort'], $arFilter, false, $arNavigation, $arSelect);
                    $iCount = \CIBlockElement::GetList($sort['sort'], $arFilter, array());
                    $navObject->setRecordCount($iCount);
                    while ($row = $rows->fetch()) {
                        $section_string = [];
                        $db_groups = \CIBlockElement::GetElementGroups($row['ID'], true);
                        while ($ar_group = $db_groups->fetch()) {
                            $section_string[] = $ar_group["NAME"];
                        }
                        $section_string = implode(", ", $section_string);

                        $result[] = [
                            'data' => [
                                'ID' => $row['ID'],
                                'NAME' => $row['NAME'],
                                'SECTION' => $section_string
                            ],
                            'actions' => [[
                                'text' => Loc::getMessage("PAGE_ACTION_SELECT"),
                                'onclick' => 'BX.Ithive.CompetenceEditActions.selectElement("' . $selector . '", "' . $row['ID'] . '", "' . $row['NAME'] . '");'
                            ]]];
                    }
                }
                break;
            case 'library':
                Loader::includeModule("iblock");
                $iblockID = intval(\Bitrix\Main\Config\Option::get("ithive.library", "library_iblock_library", 0));
                if ($iblockID > 0) {
                    $arSelect = ["ID", "IBLOCK_ID", "NAME", "IBLOCK_SECTION_ID", "PROPERTY_AUTHOR"];
                    $arFilter = ["IBLOCK_ID" => $iblockID, "ACTIVE" => "Y"];
                    if ($filterData['FIND'] != "") $arFilter['%NAME'] = $filterData['FIND'];
                    if ($filterData['NAME'] != "") $arFilter['%NAME'] = $filterData['NAME'];
                    if ($filterData['SECTION'] != "" && $filterData['SECTION'] != "undefined") $arFilter['SECTION_ID'] = $filterData['SECTION'];
                    if ($filterData['AUTHOR'] != "" && $filterData['AUTHOR'] != "undefined") $arFilter['PROPERTY_AUTHOR'] = $filterData['AUTHOR'];

                    $arNavigation = [];
                    if (!$navObject->allRecordsShown()) {
                        $arNavigation = ["nPageSize" => $navObject->getLimit(), "iNumPage" => $navObject->getCurrentPage()];
                    }
                    $rows = \CIBlockElement::GetList($sort['sort'], $arFilter, false, $arNavigation, $arSelect);
                    $iCount = \CIBlockElement::GetList($sort['sort'], $arFilter, array());
                    $navObject->setRecordCount($iCount);
                    while ($row = $rows->fetch()) {
                        $section_string = [];
                        $db_groups = \CIBlockElement::GetElementGroups($row['ID'], true);
                        while ($ar_group = $db_groups->fetch()) {
                            $section_string[] = $ar_group["NAME"];
                        }
                        $section_string = implode(", ", $section_string);

                        $author_string = [];
                        if (is_array($row['PROPERTY_AUTHOR_VALUE'])) {
                            foreach ($row['PROPERTY_AUTHOR_VALUE'] as $author) {
                                $author_string[] = $author;
                            }
                        }
                        $author_string = implode(", ", $author_string);
                        if ($author_string != "") $author_string .= ": ";
                        $result[] = ['data' => ['ID' => $row['ID'], 'NAME' => $author_string . $row['NAME'], 'SECTION' => $section_string], 'actions' => [[
                            'text' => Loc::getMessage("PAGE_ACTION_SELECT"),
                            'onclick' => 'BX.Ithive.CompetenceEditActions.selectElement("' . $selector . '", "' . $row['ID'] . '", "' . $row['NAME'] . '");'
                        ]]];
                    }
                }
                break;
            case 'course':
                Loader::includeModule("learning");

                $arSections = [];
                $userFields = \Bitrix\Main\UserFieldTable::getList([
                    'order' => array('ENTITY_ID' => 'ASC', 'SORT' => 'ASC'),
                    'filter' => ['FIELD_NAME' => 'UF_CATEGORY', 'ENTITY_ID' => 'LEARNING_LESSONS']
                ]);
                if ($userField = $userFields->fetch()) {
                    $sections = \CUserFieldEnum::GetList([], ['USER_FIELD_ID' => $userField['ID']]);
                    while ($section = $sections->fetch()) {
                        $arSections[intval($section['ID'])] = $section['VALUE'];
                    }
                }

                $arFilter = ["ACTIVE" => "Y", "CHECK_PERMISSIONS" => "N"];

                if ($filterData['FIND'] != "") $arFilter['NAME'] = "%" . $filterData['FIND'] . "%";
                if ($filterData['NAME'] != "") $arFilter['NAME'] = "%" . $filterData['NAME'] . "%";
                if ($filterData['SECTION'] != "" && $filterData['SECTION'] != "undefined") $arFilter['UF_CATEGORY'] = $filterData['SECTION'];
                $arNavigation = [];
                if (!$navObject->allRecordsShown()) {
                    $arNavigation = ["nPageSize" => $navObject->getLimit(), "iNumPage" => $navObject->getCurrentPage()];
                }

                $resCourseIds = \CCourse::GetList([], []);
                while ($course = $resCourseIds->fetch()) {
                    $arFilter['COURSE_ID'][] = $course['ID'];
                }
                $rows = \CLearnLesson::GetList($sort['sort'], $arFilter, ['LESSON_ID', 'NAME', "UF_CATEGORY", "COURSE_ID"], $arNavigation);
                $iCount = \CLearnLesson::GetList($sort['sort'], $arFilter, ['LESSON_ID']);
                $navObject->setRecordCount($iCount->SelectedRowsCount());

                while ($row = $rows->fetch()) {
                    if (is_string($row['UF_CATEGORY'])) $row['UF_CATEGORY'] = unserialize($row['UF_CATEGORY']);
                    $cnt = CTest::GetCount(["ACTIVE" => "Y", "COURSE_ID" => $row['COURSE_ID'], 'CHECK_PERMISSIONS' => 'N']);
                    $section_string = [];
                    if (is_array($row['UF_CATEGORY'])) {
                        foreach ($row['UF_CATEGORY'] as $section) {
                            $section_string[] = $arSections[$section];
                        }
                    } else $section_string[] = $arSections[$row['UF_CATEGORY']];
                    $section_string = implode(", ", $section_string);
                    $result[] = [
                        'data' => [
                            'ID' => $row['COURSE_ID'],
                            'NAME' => $row['NAME'],
                            'SECTION' => $section_string,
                            'TEST_COUNT' => $cnt
                        ],
                        'actions' => [[
                            'text' => Loc::getMessage("PAGE_ACTION_SELECT"),
                            'onclick' => 'BX.Ithive.CompetenceEditActions.selectElement("' . $selector . '", "' . $row['COURSE_ID'] . '", "' . $row['NAME'] . '");'
                        ]]];
                }
                break;
            case 'action':
                Loader::includeModule("iblock");
                $iblockID = intval(\Bitrix\Main\Config\Option::get("ithive.ipr", "ipr_iblock_works_development", 0));
                if ($iblockID > 0) {
                    $arSelect = ["ID", "IBLOCK_ID", "NAME", "IBLOCK_SECTION_ID", "PROPERTY_RECOMMENDED"];
                    $arFilter = ["IBLOCK_ID" => $iblockID, "ACTIVE" => "Y"];
                    if ($filterData['FIND'] != "") $arFilter['%NAME'] = $filterData['FIND'];
                    if ($filterData['NAME'] != "") $arFilter['%NAME'] = $filterData['NAME'];

                    $arRecommended = [];
                    $iblockRecommendedID = intval(\Bitrix\Main\Config\Option::get("ithive.ipr", "ipr_iblock_competenties", 0));
                    if ($iblockRecommendedID > 0) {
                        $rows = \CIBlockElement::GetList([], ['IBLOCK_ID' => $iblockRecommendedID], false, [], ['ID', 'NAME']);
                        while ($row = $rows->fetch()) {
                            $arRecommended[$row['ID']] = $row['NAME'];
                        }
                    }

                    $arNavigation = [];
                    if (!$navObject->allRecordsShown()) {
                        $arNavigation = ["nPageSize" => $navObject->getLimit(), "iNumPage" => $navObject->getCurrentPage()];
                    }
                    $rows = \CIBlockElement::GetList($sort['sort'], $arFilter, false, $arNavigation, $arSelect);

                    $iCount = \CIBlockElement::GetList($sort['sort'], $arFilter, array());
                    $navObject->setRecordCount($iCount);
                    while ($row = $rows->fetch()) {
                        $recommended_string = [];
                        if (is_array($row['PROPERTY_RECOMMENDED_VALUE'])) {
                            foreach ($row['PROPERTY_RECOMMENDED_VALUE'] as $section) {
                                $recommended_string[] = $arRecommended[$section];
                            }
                        } else $recommended_string[] = $arRecommended[$row['PROPERTY_RECOMMENDED_VALUE']];
                        $recommended_string = implode(", ", $recommended_string);

                        $result[] = ['data' => ['ID' => $row['ID'], 'NAME' => $row['NAME'], 'COMPETENCES' => $recommended_string], 'selected' => true, 'actions' => [[
                            'text' => Loc::getMessage("PAGE_ACTION_SELECT"),
                            'onclick' => 'BX.Ithive.CompetenceEditActions.selectElement("' . $selector . '", "' . $row['ID'] . '", "' . $row['NAME'] . '");'
                        ]]];
                    }
                }
                break;
            case 'task_template':

                Loader::includeModule('socialnetwork');
                Loader::includeModule('tasks');

                $arFilter = [];

                if (array_key_exists('FIND', $filterData) && $filterData['FIND'] !== '') {
                    $arFilter['%TITLE'] = $filterData['FIND'];
                }
                if (array_key_exists('NAME', $filterData) && $filterData['NAME'] !== '') {
                    $arFilter['%TITLE'] = $filterData['NAME'];
                }

                $data = [];
                $groupIdList = [];
                $userIdList = [];
                $res = TemplateTable::getList([
                    'select' => [
                        'ID',
                        'TITLE',
                        'GROUP_ID',
                        'CREATED_BY'
                    ],
                    'filter' => $arFilter
                ]);
                while ($row = $res->fetch()) {
                    $data[] = $row;
                    if ($row['GROUP_ID']) {
                        if (!in_array($row['GROUP_ID'], $groupIdList)) {
                            $groupIdList[] = $row['GROUP_ID'];
                        }
                    }
                    if ($row['CREATED_BY']) {
                        if (!in_array($row['CREATED_BY'], $groupIdList)) {
                            $userIdList[] = $row['CREATED_BY'];
                        }
                    }
                }

                $taskTemplateListWithParent = Element::getTaskTemplateListIdWithParent();
                foreach ($data as $index => $item) {
                    if (in_array($item['ID'], $taskTemplateListWithParent)) {
                        unset($data[$index]);
                    }
                }

                $groupIdNameRelationList = [];
                $res = WorkgroupTable::getList([
                    'select' => [
                        'ID',
                        'NAME',
                        'IMAGE_ID',
                        'AVATAR_TYPE'
                    ],
                    'filter' => [
                        'ID' => $groupIdList
                    ]
                ]);
                while ($row = $res->fetch()) {
                    $groupIdNameRelationList[$row['ID']] = $row;
                }

                $userList = [];
                $res = UserTable::getList([
                    'select' => [
                        'ID',
                        'NAME',
                        'LAST_NAME',
                        'PERSONAL_PHOTO'
                    ],
                    'filter' => [
                        'ID' => $userIdList
                    ]
                ]);
                while ($row = $res->fetch()) {
                    $userList[$row['ID']] = $row;
                }

                foreach ($data as $taskTemplateData) {
                    $result[] = [
                        'data' => [
                            'ID' => $taskTemplateData['ID'],
                            'NAME' => $taskTemplateData['TITLE'],
                            'GROUP_ID' => $taskTemplateData['GROUP_ID'],
                            'GROUP' => $taskTemplateData['GROUP_ID'] ? $groupIdNameRelationList[$taskTemplateData['GROUP_ID']]['NAME'] : '',
                            'CREATED_BY_ID' => $taskTemplateData['CREATED_BY'],
                            'CREATED_BY' => $taskTemplateData['CREATED_BY'] ? $userList[$taskTemplateData['CREATED_BY']]['LAST_NAME'] . ' ' . $userList[$taskTemplateData['CREATED_BY']]['NAME'] : '',
                        ],
                        'actions' => [
                            [
                                'text' => Loc::getMessage("PAGE_ACTION_SELECT"),
                                'onclick' => 'BX.Ithive.CompetenceEditActions.selectElement("' . $selector . '", "' . $taskTemplateData['ID'] . '", "' . $taskTemplateData['TITLE'] . '");'
                            ]
                        ]
                    ];
                }

                // Sort
                if ($sort['sort']) {
                    $sortField = array_key_first($sort['sort']);
                    $sortDirection = $sort['sort'][$sortField];
                    $compare = function ($a, $b) use ($sortField, $sortDirection) {
                        if ($sortDirection === 'asc') {
                            return strcmp($a['data'][$sortField], $b['data'][$sortField]);
                        } else {
                            return strcmp($b['data'][$sortField], $a['data'][$sortField]);
                        }
                    };
                    usort($result, $compare);
                }

                // Filter - GROUP
                if (array_key_exists('GROUP', $filterData) && $filterData['GROUP'] !== '') {
                    foreach ($result as $index => $row) {
                        if ($row['data']['GROUP'] !== $filterData['GROUP']) {
                            unset($result[$index]);
                        }
                    }
                }

                // Filter - CREATED_BY
                if (array_key_exists('DIRECTOR', $filterData) && $filterData['DIRECTOR'] !== '') {
                    foreach ($result as $index => $row) {
                        if ('U' . $row['data']['CREATED_BY_ID'] !== $filterData['DIRECTOR']) {
                            unset($result[$index]);
                        }
                    }
                }

                // Customize row - GROUP
                foreach ($result as $index => $row) {

                    if ((int)$row['data']['GROUP_ID']) {

                        $src = '';
                        if ($groupIdNameRelationList[$row['data']['GROUP_ID']]['IMAGE_ID']) {
                            $src = CFile::GetFileArray($groupIdNameRelationList[$row['data']['GROUP_ID']]['IMAGE_ID'])['SRC'];
                        }

                        $innerHTML = '
                        <div class="avatar_grid__row">
                            <div class="avatar_container">
                        ';

                        if ($src) {
                            $innerHTML = $innerHTML . '
                                <div class="avatar_picture" style="background-image: url(' . $src . ')"></div>
                            ';
                        } else {
                            $icon = 'folder';
                            switch ($groupIdNameRelationList[$row['data']['GROUP_ID']]['AVATAR_TYPE']) {
                                case 'checks':
                                    $icon = 'tasks';
                                    break;
                                case 'pie':
                                    $icon = 'chart';
                                    break;
                                case 'bag':
                                    $icon = 'briefcase';
                                    break;
                                case 'members':
                                    $icon = 'group';
                                    break;
                            }
                            $innerHTML = $innerHTML . '
                                <div class="sonet-ui-grid-group-avatar ui-icon-common-user-group sonet-common-workgroup-avatar --' . $icon . '"></div>
                            ';
                        }

                        $innerHTML = $innerHTML . '
                            </div>
                            ' . $row['data']['GROUP'] . '
                        </div>
                        ';

                        $result[$index]['data']['GROUP'] = $innerHTML;

                    }

                    if ((int)$row['data']['CREATED_BY_ID']) {

                        $src = '';
                        if ($userList[$row['data']['CREATED_BY_ID']]['PERSONAL_PHOTO']) {
                            $src = CFile::GetFileArray($userList[$row['data']['CREATED_BY_ID']]['PERSONAL_PHOTO'])['SRC'];
                        }

                        $innerHTML = '
                        <div class="avatar_grid__row">
                            <div class="avatar_container">
                        ';

                        if ($src) {
                            $innerHTML = $innerHTML . '
                                <div class="avatar_picture" style="background: url(' . $src . '); no-repeat center; background-size: cover;"></div>
                            ';
                        } else {
                            $innerHTML = $innerHTML . '
                                <div class="avatar_picture no_photo"></div>
                            ';
                        }

                        $innerHTML = $innerHTML . '
                            </div>
                            ' . $row['data']['CREATED_BY'] . '
                        </div>
                        ';

                        $result[$index]['data']['CREATED_BY'] = $innerHTML;

                    }

                }

                break;
        }

        return $result;
    }

    private static function getGridParams($navObject, $columns, $rows, $selector, $action_type)
    {
        $result = [
            'GRID_ID' => 'competence_edit_actions_' . $action_type,
            'NAV_OBJECT' => $navObject,
            'COLUMNS' => $columns,
            'ROWS' => $rows,
            'SHOW_ROW_CHECKBOXES' => true,
            'AJAX_MODE' => 'Y',
            'AJAX_ID' => \CAjax::getComponentID('bitrix:main.ui.grid', '.default', ''),
            'AJAX_OPTION_JUMP' => 'N',
            'SHOW_CHECK_ALL_CHECKBOXES' => true,
            'SHOW_ROW_ACTIONS_MENU' => true,
            'SHOW_GRID_SETTINGS_MENU' => true,
            'SHOW_NAVIGATION_PANEL' => true,
            'SHOW_PAGINATION' => true,
            'SHOW_SELECTED_COUNTER' => true,
            'SHOW_TOTAL_COUNTER' => true,
            'SHOW_PAGESIZE' => false,
            'SHOW_ACTION_PANEL' => false,
            'ALLOW_COLUMNS_SORT' => true,
            'ALLOW_COLUMNS_RESIZE' => true,
            'ALLOW_HORIZONTAL_SCROLL' => true,
            'ALLOW_SORT' => true,
            'ALLOW_PIN_HEADER' => true,
            'AJAX_OPTION_HISTORY' => 'N',

        ];

        return $result;
    }

    public static function getFilterParams($action_type)
    {
        $result = [
            'GRID_ID' => 'competence_edit_actions_' . $action_type,
            'FILTER_ID' => 'competence_edit_actions_filter_' . $action_type,
            'FILTER' => [
                ['id' => 'NAME', 'name' => Loc::getMessage('FILTER_FIELD_NAME')],
            ],
            'FILTER_PRESETS' => [],
            'ENABLE_LIVE_SEARCH' => true,
            'ENABLE_LABEL' => true,
            'RESET_TO_DEFAULT_MODE' => false,
        ];

        switch ($action_type) {
            case 'event':
                $iblockID = intval(\Bitrix\Main\Config\Option::get("ithive.ipr", "ipr_iblock_activity", 0));
                $arSections = [];
                $sections = \Bitrix\Iblock\SectionTable::getList(array(
                    'order' => array('LEFT_MARGIN' => 'ASC'),
                    'filter' => array('IBLOCK_ID' => $iblockID),
                    'select' => array('ID', 'NAME',),
                ));
                while ($section = $sections->fetch()) {
                    $arSections[$section['ID']] = $section['NAME'];
                }
                $result['FILTER'][] = ['id' => 'SECTION', 'type' => 'list', 'items' => $arSections, 'name' => Loc::getMessage('FILTER_FIELD_SECTION')];
                break;
            case 'library':
                $iblockID = intval(\Bitrix\Main\Config\Option::get("ithive.library", "library_iblock_library", 0));
                $arSections = [];
                $sections = \Bitrix\Iblock\SectionTable::getList(array(
                    'order' => array('LEFT_MARGIN' => 'ASC'),
                    'filter' => array('IBLOCK_ID' => $iblockID),
                    'select' => array('ID', 'NAME',),
                ));
                while ($section = $sections->fetch()) {
                    $arSections[$section['ID']] = $section['NAME'];
                }
                $result['FILTER'][] = ['id' => 'SECTION', 'type' => 'list', 'items' => $arSections, 'name' => Loc::getMessage('FILTER_FIELD_SECTION')];

                $arAuthors = [];
                $authors = \CIBlockPropertyEnum::GetList(['value' => 'asc'], [
                    "IBLOCK_ID" => $iblockID, "CODE" => "AUTHOR"
                ]);
                while ($author = $authors->fetch()) {
                    $arAuthors[$author['ID']] = $author['VALUE'];
                }
                $result['FILTER'][] = ['id' => 'AUTHOR', 'type' => 'list', 'items' => $arAuthors, 'name' => Loc::getMessage('FILTER_FIELD_AUTHOR')];

                break;
            case 'course':
                $arSections = [];
                $userFields = \Bitrix\Main\UserFieldTable::getList([
                    'order' => array('ENTITY_ID' => 'ASC', 'SORT' => 'ASC'),
                    'filter' => ['FIELD_NAME' => 'UF_CATEGORY', 'ENTITY_ID' => 'LEARNING_LESSONS']
                ]);
                if ($userField = $userFields->fetch()) {
                    $sections = \CUserFieldEnum::GetList([], ['USER_FIELD_ID' => $userField['ID']]);
                    while ($section = $sections->fetch()) {
                        $arSections[intval($section['ID'])] = $section['VALUE'];
                    }
                }
                $result['FILTER'][] = ['id' => 'SECTION', 'type' => 'list', 'items' => $arSections, 'name' => Loc::getMessage('FILTER_FIELD_SECTION')];
                break;
            case 'action':
                break;
            case 'task_template':
                $result['FILTER'][] = [
                    'id' => 'GROUP',
                    'name' => Loc::getMessage('GRID_COLUMN_GROUP')
                ];
                $result['FILTER'][] = [
                    'id' => 'DIRECTOR',
                    'name' => Loc::getMessage('GRID_COLUMN_DIRECTOR'),
                    'type' => 'dest_selector',
                    'params' => [
                        'apiVersion' => 3,
                        'useClientDatabase' => 'N',
                        'enableAll' => 'N',
                        'enableDepartments' => 'Y',
                        'enableUsers' => 'Y',
                        'departmentSelectDisable' => 'Y',
                        'convertJson' => 'N',
                        'multiple' => 'N'
                    ],
                    'default' => true,
                ];

                break;
        }
        return $result;
    }
}