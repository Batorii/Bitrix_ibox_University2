<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();

require_once __DIR__ . '/ranges.php';
require_once __DIR__ . '/normalizer.php';

use \Bitrix\Timeman;

CModule::IncludeModule('intranet');
CModule::IncludeModule('iblock');

function getReports($userID, $dateFrom, $dateTo, $arParams) {
    global $arParams;
    $dateFrom = date("Y-m-d", strtotime($dateFrom));
    $dateTo = date("Y-m-d", strtotime($dateTo));
    $arSelect = Array("ID", "IBLOCK_ID" ,"PROPERTY_*");
    $arFilter = Array("IBLOCK_ID"=>$arParams['REPORTS_IBLOCK'], "PROPERTY_OTCHITYVAYUSHCHIYSYA_SOTRUDNIK" => $userID,
        ">=PROPERTY_DATA_NACHALA_DIAPAZONA_SOGLASOVANIYA" => $dateFrom,
        "<=PROPERTY_DATA_NACHALA_DIAPAZONA_SOGLASOVANIYA" => $dateTo,
    );

    $res = CIBlockElement::GetList(Array(), $arFilter, false, Array(), $arSelect);
    while($ob = $res->GetNextElement()) {
        $arItem = $ob->GetFields();
        $arItem['PROPS'] = $ob->GetProperties();
        $date = new DateTime($arItem['PROPS']['DATA_NACHALA_DIAPAZONA_SOGLASOVANIYA']['VALUE']);

        $arResult[$arItem['PROPS']['ID_PROEKTA']['VALUE']][$date->format('n').'-'.$date->format('W')] = $arItem['PROPS']['STATUS']['VALUE'];
    }

    return $arResult;
}

function getAbsence($userID, $dateFrom, $dateTo, $arParams) {
    $dateFrom = date("d.m.Y H:i:s", strtotime($dateFrom));
    $dateTo = date("d.m.Y H:i:s", strtotime($dateTo));
    $arSelect = Array("ID", "IBLOCK_ID", "NAME", "DATE_ACTIVE_FROM", "DATE_ACTIVE_TO","PROPERTY_*");
    $arFilter = Array("IBLOCK_ID"=>$arParams['ABSENCE_IBLOCK'], "PROPERTY_USER" => $userID,
        ["LOGIC" => "OR",
            [
                ["LOGIC" => "AND",
                    [">=DATE_ACTIVE_FROM" => $dateFrom],
                    ["<=DATE_ACTIVE_FROM" => $dateTo]],
                ["LOGIC" => "AND",
                    [">=DATE_ACTIVE_TO" => $dateFrom],
                    ["<=DATE_ACTIVE_TO" => $dateTo]
                ]
            ]
        ]);
    $res = CIBlockElement::GetList(Array(), $arFilter, false, Array(), $arSelect);
    while($ob = $res->GetNextElement()){
        $arItem = $ob->GetFields();
        $arItem['PROPS'] = $ob->GetProperties();

        // Данные для таблицы
        $interval = new DateInterval('P1D');
        $dateRange = new DatePeriod(new DateTime($arItem['DATE_ACTIVE_FROM']), $interval, new DateTime($arItem['DATE_ACTIVE_TO']));

        foreach ($dateRange as $date) {
            if (empty($arResult[$date->format('n').'-'.$date->format('W')])) {
                $arResult[$date->format('n').'-'.$date->format('W')] = ["1" => "", "2" => "", "3" => "", "4" => "", "5" => "", "6" => "", "7" => ""];
            }

            $arResult[$date->format('n').'-'.$date->format('W')][$date->format('N')] = $arItem['NAME'];
        }
    }

    return $arResult;
}

function addChildsToGrid($groupID, $taskID, $level, $user_id, $arParents, &$arResult, $arUsersData, $lastKey) {
    $arChilds = $arParents[$taskID];
    if (!empty($arChilds)) $arResult['ROWS'][$lastKey]["has_child"] = true;
    if ($_REQUEST['action'] == "getChildRows" || in_array("u" . $user_id . "g" . $groupID."t".$taskID, $_SESSION["main.ui.grid"]['TM_REPORT_STATS_GRID']["expanded_rows"])) {
        $level++;
        foreach ($arChilds as $tID => $arTask) {
            foreach ($arResult['HEADERS'] as $key => $arHeader) {
                $padding = $level * 25;
                if ($key == "USER_NAME") {
                    $arRow['columns']['USER_NAME'] = '<span class="tm-task-name" style="padding-left: ' . $padding . 'px;"><a href="/company/personal/user/' . $user_id . '/tasks/task/view/' . $tID . '/">' . $arResult['TASKS'][$tID]['TITLE'] . '</a></span>';
                } else {
                    $arKey = explode("-", $key);
                    if ($arKey[1] == 'itog') {
                        $arRow['columns'][$key] = '<span class="tm-itog">' . (round($arUsersData[$user_id]['ITOG'][$groupID][$tID][$arKey[0]] / 60) > 0 ? round($arUsersData[$user_id]['ITOG'][$groupID][$tID][$arKey[0]] / 60) : "") . '</span>';
                    } else {
                        $arRow['columns'][$key] = '<span class="tm-tasktime">' . (round($arUsersData[$user_id]['ELAPSED'][$groupID][$tID][$key] / 60) ? round($arUsersData[$user_id]['ELAPSED'][$groupID][$tID][$key] / 60) : "") . '</span>';
                    }
                }
            }
            $arRow['id'] = "u" . $user_id . "g" . $groupID . "t" . $tID;
            $arRow["group_id"] = "u" . $user_id . "g" . $groupID . "t" . $tID;
            $arRow["depth"] = 3 + $level;
            $arRow["parent_group_id"] = "u" . $user_id . "g" . $groupID . "t" . $taskID;
            $arRow["parent_id"] = "u" . $user_id . "g" . $groupID . "t" . $taskID;
            $arResult['ROWS'][] = $arRow;
            addChildsToGrid($groupID, $tID, $level, $user_id, $arParents, $arResult, $arUsersData, array_key_last($arResult['ROWS']));
            $arRow = [];
        }
    }
}

// Поля фильтра
$arResult["FILTER"]['FIELDS'] = [
    //['id' => 'DATE', 'name' => GetMessage('FILTER_DATE'), 'type'=>'date', 'default' => true],
    /*
    [
        'id' => "DATE",
        'name' => "Отчетный период графика",
        'type' => "date",
        'required' => 1,
        'default' => 1,
        'exclude' => ["LAST_WEEK", "LAST_MONTH", "MONTH", "LAST_30_DAYS", "LAST_60_DAYS", "LAST_90_DAYS", "LAST_7_DAYS", "PREV_DAYS", "YEAR", "NONE", "YESTERDAY", "CURRENT_DAY", "TOMORROW", "NEXT_DAYS", "EXACT", "NEXT_WEEK", "NEXT_MONTH", "CURRENT_MONTH", "CURRENT_YEAR", "CURRENT_WEEK", ],
    ],*/
    ['id' => 'ASSIGNED_BY', 'name' => GetMessage('FILTER_ASSIGNED_BY'), 'type'=>'dest_selector', 'default' => true, 'params' =>
        [
            'multiple' => "Y",
            'contextCode' => "U",
            'enableAll' => "N",
            'enableSonetgroups' => "N",
            'allowEmailInvitation' => "N",
            'allowSearchEmailUsers' => "Y",
            'departmentSelectDisable' => "Y",
            'isNumeric' => "Y",
            'prefix' => "U"
        ]
    ],
    ['id' => 'PROJECT', 'name' => GetMessage('FILTER_PROJECT'), 'type'=>'dest_selector', 'default' => true, 'params' => [
        'multiple' => "Y",
        'contextCode' => "SG",
        'enableUsers' => "N",
        'enableSonetgroups' => "Y",
        'enableDepartments' => "N",
        'departmentSelectDisable' => "Y",
        'allowAddSocNetGroup' => "N",
        'isNumeric' => "Y",
        'prefix' => "SG"
    ]
    ],
];

$arResult['FILTER']['ID'] = "TM_WORKTIME_GRID_FILTER_TM_REPORT_STATS_GRID";
$arResult['GRID_ID'] = "TM_REPORT_STATS_GRID";
//$_SESSION["main.ui.grid"]['TM_REPORT_STATS_GRID']["expanded_rows"] = [];

$filterOption = new Bitrix\Main\UI\Filter\Options($arResult['FILTER']['ID']);
$filterData = $filterOption->getFilter($arResult["FILTER"]);

$timeHelper = $arResult['timeHelper'] = Timeman\Helper\TimeHelper::getInstance();

// Кварталы
$date = new DateTime(date("Y-m-d", empty($_REQUEST['DATE_from']) ? time() : strtotime($_REQUEST['DATE_from'])));
$arResult['QUARTER'] = intval(((int)$date->format('n') + 2) / 3);

$arResult['HEADERS']['USER_NAME'] = [
    "id" => "USER_NAME",
    "name" => $arResult['QUARTER']." квартал",
    "default" => 1,
    "sticked" => 1,
    'sticked_default' => true,
    "class" => "js-tm-fixed-columns",
    "width" => 250,
    "shift" => true
];

$arResult['DATES'] = \Bitrix\Timeman\Component\WorktimeGrid\Ranges::getQuarterRange($date);

// Периоды и недели
$arMonthes = ['','Янв','Фев','Мар','Апр','Май','Июн','Июл','Авг','Сен','Окт','Ноя','Дек'];

$prevRange = \Bitrix\Timeman\Component\WorktimeGrid\Ranges::getQuarterRange(new DateTime(date("Y-m-d", strtotime(empty($_REQUEST['DATE_from']) ? '-3 month' : $_REQUEST['DATE_from'].' -3 month'))));
$nextRange = \Bitrix\Timeman\Component\WorktimeGrid\Ranges::getQuarterRange(new DateTime(date("Y-m-d", strtotime(empty($_REQUEST['DATE_from']) ? '+3 month' : $_REQUEST['DATE_from'].' +3 month'))));

$arResult['URLS']['PERIOD_PREV_PARTS']['REPORT_PERIOD_to'] = $timeHelper->formatDateTime(end($prevRange), 'Y-m-d');
$arResult['URLS']['PERIOD_PREV_PARTS']['REPORT_PERIOD_from'] = $timeHelper->formatDateTime(reset($prevRange), 'Y-m-d');
$arResult['URLS']['PERIOD_PREV'] =  $_SERVER['SCRIPT_URL']."?DATE_to=".$timeHelper->formatDateTime(end($prevRange), 'Y-m-d')."&DATE_from=".$timeHelper->formatDateTime(reset($prevRange), 'Y-m-d');
$arResult['URLS']['PERIOD_NEXT'] =  $_SERVER['SCRIPT_URL']."?DATE_to=".$timeHelper->formatDateTime(end($nextRange), 'Y-m-d')."&DATE_from=".$timeHelper->formatDateTime(reset($nextRange), 'Y-m-d');

$start = new DateTime($timeHelper->formatDateTime(reset($arResult['DATES']), 'Y-m-d'));
$end = new DateTime($timeHelper->formatDateTime(end($arResult['DATES']), 'Y-m-d').' 23:59:59');

// Соберём фильтр
$arWhere = [];
if (!empty($filterData['ASSIGNED_BY'])) {
    $arTemp = [];
    foreach ($filterData['ASSIGNED_BY'] as $uID) {
        $arTemp[] = "t1.USER_ID = '".$uID."'";
    }
    $arWhere[] = "(".implode(" OR ", $arTemp).")";
}

if (!empty($filterData['DATE_from'])) {
    $arWhere[] = "t1.CREATED_DATE >= '".$filterData['DATE_from']."'";
    $dateFromDB = $filterData['DATE_from'];
} else {
    $arWhere[] = "t1.CREATED_DATE >= '".$timeHelper->formatDateTime(reset($arResult['DATES']), 'Y-m-d')." 00:00:00'";
    $dateFromDB = $timeHelper->formatDateTime(reset($arResult['DATES']), 'Y-m-d')." 00:00:00";
}
if (!empty($filterData['DATE_to'])) {
    $arWhere[] = "t1.CREATED_DATE <= '".$filterData['DATE_to']."'";
    $dateToDB = $filterData['DATE_to'];
} else {
    $arWhere[] = "t1.CREATED_DATE <= '".$timeHelper->formatDateTime(end($arResult['DATES']), 'Y-m-d')." 23:59:59'";
    $dateToDB = $timeHelper->formatDateTime(end($arResult['DATES']), 'Y-m-d')." 23:59:59";
}

if (!empty($filterData['PROJECT'])) {
    $arTemp = [];
    foreach ($filterData['PROJECT'] as $pID) {
        $arTemp[] = "t3.GROUP_ID = '".$pID."'";
    }
    $arWhere[] = "(".implode(" OR ", $arTemp).")";
}
$where = implode(" AND ",$arWhere);

if (!CSite::InGroup (array($arParams['TMTASKS_GROUP']))) {
    global $USER;
    $where .= " AND (t1.USER_ID = '".$USER->GetID()."' OR t4.OWNER_ID = '".$USER->GetID()."')";
}

$query = "SELECT t1.CREATED_DATE, t1.TASK_ID as TASK_ID, t1.MINUTES, t1.USER_ID, t2.*, t3.TITLE as TASK_TITLE, t3.GROUP_ID, t3.PARENT_ID, t4.OWNER_ID, t4.IMAGE_ID, t4.NAME as GROUP_TITLE, t5.TITLE as PARENT_TITLE, t5.GROUP_ID as PARENT_GROUP FROM `b_tasks_elapsed_time` AS t1 JOIN `b_user` as t2 ON t2.ID = t1.USER_ID JOIN `b_tasks` AS t3 ON t3.ID = t1.TASK_ID LEFT JOIN `b_sonet_group` as t4 ON t4.ID = t3.GROUP_ID LEFT JOIN `b_tasks` as t5 ON t5.ID = t3.PARENT_ID WHERE ".$where;

// Сбор данных по задачам
global $DB;
$results = $DB->Query($query);

$arWhere = [];
while ($row = $results->Fetch()) {
    if (empty($arUsersData[$row['USER_ID']])) $arUsersData[$row['USER_ID']]['ELAPSED'] = ['PERSONAL' => [], 87 => []]; // При получении нового пользователя занимаем первую строчку персональными задачами
    if ($row['GROUP_ID'] > 0) {
        // Общий справочник проектов для таблицы
        $arProjects[$row['GROUP_ID']] =
            [
                "ID" => $row['GROUP_ID'],
                "TITLE" => $row['GROUP_TITLE'],
                "IMAGE_ID" => $row['IMAGE_ID'],
                // другие свойства проекта
            ];
    }
    /*
    $arTasks[$row['TASK_ID']] = [
        // Общий справочник задач для таблицы
        "ID" => $row['TASK_ID'],
        "TITLE" => $row['TASK_TITLE'],
        "PARENT_ID" => $row['PARENT_ID']
        // другие свойства задачи
    ];
    */
    $arWhere[$row['GROUP_ID']] = " GROUP_ID = ".$row['GROUP_ID'];

    $group_id = ( !empty($row['GROUP_ID']) ? $row['GROUP_ID'] : "PERSONAL" );
    //$parent_id = ( !empty($row['PARENT_ID']) ? $row['PARENT_ID'] : 0 );
    $parent_id = 0;
    $elapsedDate = new DateTime($row['CREATED_DATE']);

    // Данные по пользователю
    $arUsersData[$row['USER_ID']]['ELAPSED'][$group_id][$row['TASK_ID']][$elapsedDate->format('n').'-'.$elapsedDate->format('W')] += $row['MINUTES'];
    $arUsersData[$row['USER_ID']]['ITOG'][$group_id]['SUM'][$elapsedDate->format('n')] += $row['MINUTES'];
    $arUsersData[$row['USER_ID']]['ITOG'][$group_id]['WEEK_SUM'][$elapsedDate->format('n').'-'.$elapsedDate->format('W')] += $row['MINUTES'];
    $arUsersData[$row['USER_ID']]['ITOG'][$group_id][$row['TASK_ID']][$elapsedDate->format('n')] += $row['MINUTES'];
    $arUsersData[$row['USER_ID']]['TOTAL_WEEKS'][$elapsedDate->format('n').'-'.$elapsedDate->format('W')] += $row['MINUTES'];
    $arUsersData[$row['USER_ID']]['TOTAL'][$elapsedDate->format('n')] += $row['MINUTES'];

    $arUsersIDs[$row['USER_ID']] = $row['USER_ID'];
}

// Добавим все родительские задачи
if (!empty($arWhere)) {
    $where = implode(" OR ", $arWhere);

    $query = "SELECT ID, TITLE, GROUP_ID, PARENT_ID FROM `b_tasks` WHERE (" . $where . ") AND ZOMBIE != 'Y' AND (
    (
        DATE_START <= '" . $dateFromDB . "' AND (
            CLOSED_DATE >= '" . $dateFromDB . "' OR CLOSED_DATE IS NULL)
    ) OR (
        DATE_START IS NULL AND (
            CLOSED_DATE >= '" . $dateFromDB . "' OR CLOSED_DATE IS NULL
        )
    )
)";

// Сбор данных по задачам
    $results = $DB->Query($query);
    while ($row = $results->Fetch()) {
        // Корневые задачи группы
        if (empty($row['PARENT_ID'])) {
            $arFirstLevelTasks[$row['GROUP_ID']][$row['ID']] = [
                // Общий справочник задач для таблицы
                "ID" => $row['ID'],
                "TITLE" => $row['TITLE'],
                "PARENT_ID" => $row['PARENT_ID'],
                "GROUP_ID" => $row['GROUP_ID'],
            ];
        } else {
            $arParents[$row['PARENT_ID']][$row['ID']] = [
                // Общий справочник задач для таблицы
                "ID" => $row['ID'],
                "TITLE" => $row['TITLE'],
                "PARENT_ID" => $row['PARENT_ID'],
                "GROUP_ID" => $row['GROUP_ID'],
            ];
        }

        $arTasks[$row['ID']] = [
            // Общий справочник задач для таблицы
            "ID" => $row['ID'],
            "TITLE" => $row['TITLE'],
            "PARENT_ID" => $row['PARENT_ID'],
            "GROUP_ID" => $row['GROUP_ID'],
        ];
    }

// Суммируем время подзадач в родительскую задачу
    foreach ($arUsersData as $user_id => $arUserTimes) {
        foreach ($arUserTimes['ELAPSED'] as $group_id => $arGroupTimes) {
            foreach ($arUsersData[$user_id]['ELAPSED'][$group_id] as $taskID => $arTaskTimes) {
                if (!empty($arTasks[$taskID]['PARENT_ID'])) {
                    foreach ($arTaskTimes as $key => $taskTime) {
                        $parentID = $arTasks[$taskID]['PARENT_ID'];
                        while (!empty($parentID)) {
                            $arUsersData[$user_id]['ELAPSED'][$group_id][$parentID][$key] += $taskTime;
                            $parentID = $arTasks[$parentID]['PARENT_ID'];
                        }
                    }
                }
            }
        }

        foreach ($arUserTimes['ITOG'] as $group_id => $arGroupTimes) {
            foreach ($arUsersData[$user_id]['ITOG'][$group_id] as $taskID => $arTaskTimes) {
                if (!empty($arTasks[$taskID]['PARENT_ID'])) {
                    foreach ($arTaskTimes as $key => $taskTime) {
                        $parentID = $arTasks[$taskID]['PARENT_ID'];
                        while (!empty($parentID)) {
                            $arUsersData[$user_id]['ITOG'][$group_id][$parentID][$key] += $taskTime;
                            $parentID = $arTasks[$parentID]['PARENT_ID'];
                        }
                    }
                }
            }
        }
    }
}
// Соберём данные пользователей для таблицы
$dbRes = CUser::GetList(
    $by = 'last_name', $order = 'asc',
    array('ACTIVE' => 'Y', 'ID' => implode('|', $arUsersIDs))
);
while ($arRes = $dbRes->Fetch())
{
    $arResult['USERS'][$arRes['ID']] = array(
        'ID' => $arRes['ID'],
        'LOGIN' => $arRes['LOGIN'],
        'NAME' => $arRes['NAME'],
        'LAST_NAME' => $arRes['LAST_NAME'],
        'SECOND_NAME' => $arRes['SECOND_NAME'],
        'PROFILE_URL' => $arRes['PROFILE_URL'],
        'PERSONAL_PHOTO' => $arRes['PERSONAL_PHOTO'],
        'WORK_POSITION' => $arRes['WORK_POSITION'],
        'UF_DEPARTMENT' => $arRes['UF_DEPARTMENT'],
        'LINK' => $GLOBALS["APPLICATION"]->IncludeComponent("bitrix:main.user.link",
            '',
            array(
                "ID" => $arRes['ID'],
                "HTML_ID" => "structure_list_".$arRes['ID'],
                "NAME" => $arRes['NAME'],
                "LAST_NAME" => $arRes['LAST_NAME'],
                "SECOND_NAME" => $arRes['SECOND_NAME'],
                "LOGIN" => $arRes['LOGIN'],
                "PROFILE_URL" => $arRes['DETAIL_URL'],
                "USE_THUMBNAIL_LIST" => "Y",
                "THUMBNAIL_LIST_SIZE" => "50",
                "SHOW_LOGIN" => false,
                "DO_RETURN" => "Y",
            ),
            false
            , array("HIDE_ICONS" => "Y")
        ),
    );
}

$arResult['PROJECTS'] = $arProjects;
$arResult['TASKS'] = $arTasks;
$arResult['USERS_DATA'] = $arUsersData;


// Данные для таблицы
$interval = new DateInterval('P1D');
$dateRange = new DatePeriod($start, $interval, $end);

foreach ($dateRange as $date) {
    if (empty($month_num)) $month_num = $date->format('n');
    if ($month_num != $date->format('n')) {
        $arResult['HEADERS'][$month_num."-itog"] = [
            "id" => $month_num."-itog",
            "name" => "Итог",
            "default" => 1,
        ];

        $month_num = $date->format('n');
    }

    if (empty($weekNumber) || $weekNumber != $date->format('W')) {
        $weekNumber = $date->format('W');
        $arWeek = Timeman\Component\WorktimeGrid\Ranges::getWeekRange($date);
        $arResult['HEADERS'][$month_num.'-'.$weekNumber] = [
            "id" => $month_num."-".$weekNumber,
            "name" => (reset($arWeek) < $start ? $start->format('d') : reset($arWeek)->format('d')) . "-" . (end($arWeek) > $end ? $end->format('d') : end($arWeek)->format('d')) . " " . $arMonthes[$month_num],
            "default" => 1,
        ];
    }
}
$arResult['HEADERS'][$month_num."-itog"] = [
    "id" => $month_num."-itog",
    "name" => "Итог",
    "default" => 1,
];

$cYear = $timeHelper->formatDateTime(reset($arResult['DATES']), 'Y');

if (empty($_SESSION["main.ui.grid"]['TM_REPORT_STATS_GRID']["expanded_rows"])) {
    foreach ($arResult['USERS'] as $arUser) {
        $_SESSION["main.ui.grid"]['TM_REPORT_STATS_GRID']["expanded_rows"][] = "u" . $arUser['ID'];
    }
}

foreach ($arResult['USERS'] as $arUser) {
    $arAbsence = [];
    $arAbsence = getAbsence($arUser['ID'], $timeHelper->formatDateTime(reset($arResult['DATES']), 'Y-m-d')." 00:00:00", $timeHelper->formatDateTime(end($arResult['DATES']), 'Y-m-d')." 23:59:59" , $arParams);
    $arReports = getReports($arUser['ID'], $timeHelper->formatDateTime(reset($arResult['DATES']), 'Y-m-d')." 00:00:00", $timeHelper->formatDateTime(end($arResult['DATES']), 'Y-m-d')." 23:59:59" , $arParams);
    $arRow = [];

    foreach($arUsersData[$arUser['ID']]['ELAPSED'] as $groupID => $arGroup ) {
        if ($groupID == "PERSONAL") {
            $arRow['id'] = "u".$arUser['ID'];
            $arRow['group_id'] = "u".$arUser['ID'];
            $arRow["parent_id"] = 0;
            $arRow["depth"] = 1;
            $arRow["expand"] = false;
            $arRow["has_child"] = true;
            $arRow['columns']['USER_NAME'] = '<span class="tm-department-name">'.$arUser['LINK'].'<div class="workposition">'.$arUser['WORK_POSITION'].'</div></span>';

            foreach ($arResult['HEADERS'] as $key=>$arHeader) {
                if ($key == "USER_NAME") continue;
                $arKey = explode("-",$key);
                if ($arKey[1] == 'itog' && $groupID == "PERSONAL") {
                    $arRow['columns'][$key] = '<span class="tm-itog">'.round($arUsersData[$arUser['ID']]['TOTAL'][$arKey[0]]/60).'</span>';
                } elseif ($arKey[1] == 'itog' && $groupID != "PERSONAL") {
                    $arRow['columns'][$key] = '<span class="tm-itog">'.round($arUsersData[$arUser['ID']]['ITOG'][$groupID]['SUM'][$arKey[0]]/60).'</span>';
                } elseif ($groupID == "PERSONAL") {
                    $arRow['columns'][$key] = '<span class="tm-itog2">'.( round($arUsersData[$arUser['ID']]['TOTAL_WEEKS'][$key]/60) > 0 ? round($arUsersData[$arUser['ID']]['TOTAL_WEEKS'][$key]/60) : "" ).'</span>';
                } else {
                    $arMW = explode("-",$key);
                    $weekNumber = $arMW[1];
                    $firstdateF1 = date('m/d/Y', $weekNumber * 7 * 86400 + strtotime('1.1.' . $cYear) - date('w', strtotime('1.1.' . $cYear)) * 86400);
                    $firstdateF2 = date('d.m.Y', $weekNumber * 7 * 86400 + strtotime('1.1.' . $cYear) - date('w', strtotime('1.1.' . $cYear)) * 86400);

                    $arRow['columns'][$key] = '<span class="tm-itog2">'.( round($arUsersData[$arUser['ID']]['ITOG'][$groupID]['WEEK_SUM'][$key]/60) > 0 ? "<a href='/about/timesheet/?date=".$firstdateF1."&dateStart=".$firstdateF2."&user_id=".$arUser['ID']."&prid=".$groupID."'>".round($arUsersData[$arUser['ID']]['ITOG'][$groupID]['WEEK_SUM'][$key]/60)."</a>" : "" ).'</span>'.( !empty($arReports[$groupID][$key]) ? '<span class="report-icon"><i title="'.$arReports[$groupID][$key].'" class="fa '.( $arReports[$groupID][$key] == "На согласовании" ? " fa-circle report-waiting" : "" ).( $arReports[$groupID][$key] == "Не согласован" ? " fa-ban report-bad" : "" ).( $arReports[$groupID][$key] == "Согласован" ? " fa-check-circle report-good" : "" ).'"></i></span>' : '' );
                }
            }
            $arResult['ROWS'][] = $arRow;
            $arRow = [];
        } else {
            if ($_REQUEST['action'] == "getChildRows" || in_array("u" . $arUser['ID'], $_SESSION["main.ui.grid"]['TM_REPORT_STATS_GRID']["expanded_rows"])) {
                $arRow['id'] = "u" . $arUser['ID'] . "g" . $groupID;
                $arRow['group_id'] = "u" . $arUser['ID'] . "g" . $groupID;
                $arRow["depth"] = 2;
                $arRow["parent_group_id"] = "u" . $arUser['ID'];
                $arRow["parent_id"] = "u" . $arUser['ID'];
                $arRow["has_child"] = true;
                $arRow['columns']['USER_NAME'] = '<span class="tm-gray-name"><table><tr><td><a href="/workgroups/group/' . $groupID . '/" tagret="_blank">' . CFile::ShowImage($arResult['PROJECTS'][$groupID]['IMAGE_ID'], 40, 40, "border=0", "", false) . '</a></td><td><div class="grop_name_label"><a href="/workgroups/group/' . $groupID . '/" tagret="_blank">' . $arResult['PROJECTS'][$groupID]['TITLE'] . '</a></div></td></tr></table></span>';

                foreach ($arResult['HEADERS'] as $key=>$arHeader) {
                    if ($key == "USER_NAME") continue;
                    $arKey = explode("-",$key);
                    if ($arKey[1] == 'itog' && $groupID == "PERSONAL") {
                        $arRow['columns'][$key] = '<span class="tm-itog">'.round($arUsersData[$arUser['ID']]['TOTAL'][$arKey[0]]/60).'</span>';
                    } elseif ($arKey[1] == 'itog' && $groupID != "PERSONAL") {
                        $arRow['columns'][$key] = '<span class="tm-itog">'.round($arUsersData[$arUser['ID']]['ITOG'][$groupID]['SUM'][$arKey[0]]/60).'</span>';
                    } elseif ($groupID == "PERSONAL") {
                        $arRow['columns'][$key] = '<span class="tm-itog2">'.( round($arUsersData[$arUser['ID']]['TOTAL_WEEKS'][$key]/60) > 0 ? round($arUsersData[$arUser['ID']]['TOTAL_WEEKS'][$key]/60) : "" ).'</span>';
                    } else {
                        $arMW = explode("-",$key);
                        $weekNumber = $arMW[1];
                        $firstdateF1 = date('m/d/Y', $weekNumber * 7 * 86400 + strtotime('1.1.' . $cYear) - date('w', strtotime('1.1.' . $cYear)) * 86400);
                        $firstdateF2 = date('d.m.Y', $weekNumber * 7 * 86400 + strtotime('1.1.' . $cYear) - date('w', strtotime('1.1.' . $cYear)) * 86400);

                        $arRow['columns'][$key] = '<span class="tm-itog2">'.( round($arUsersData[$arUser['ID']]['ITOG'][$groupID]['WEEK_SUM'][$key]/60) > 0 ? "<a href='/about/timesheet/?date=".$firstdateF1."&dateStart=".$firstdateF2."&user_id=".$arUser['ID']."&prid=".$groupID."'>".round($arUsersData[$arUser['ID']]['ITOG'][$groupID]['WEEK_SUM'][$key]/60)."</a>" : "" ).'</span>'.( !empty($arReports[$groupID][$key]) ? '<span class="report-icon"><i title="'.$arReports[$groupID][$key].'" class="fa '.( $arReports[$groupID][$key] == "На согласовании" ? " fa-circle report-waiting" : "" ).( $arReports[$groupID][$key] == "Не согласован" ? " fa-ban report-bad" : "" ).( $arReports[$groupID][$key] == "Согласован" ? " fa-check-circle report-good" : "" ).'"></i></span>' : '' );

                        // $arRow['columns'][$key] = '<span class="tm-itog2">'.( round($arUsersData[$arUser['ID']]['ITOG'][$groupID]['WEEK_SUM'][$key]/60) > 0 ? round($arUsersData[$arUser['ID']]['ITOG'][$groupID]['WEEK_SUM'][$key]/60) : "" ).'</span>'.( !empty($arReports[$groupID][$key]) ? '<span class="report-icon"><i title="'.$arReports[$groupID][$key].'" class="fa '.( $arReports[$groupID][$key] == "На согласовании" ? " fa-circle report-waiting" : "" ).( $arReports[$groupID][$key] == "Не согласован" ? " fa-ban report-bad" : "" ).( $arReports[$groupID][$key] == "Согласован" ? " fa-check-circle report-good" : "" ).'"></i></span>' : '' );
                    }
                }
                $arResult['ROWS'][] = $arRow;
                $arRow = [];
            }
        }

        $arResult['ROWS'][] = $arRow;
        $arRow = [];

        /*if ($groupID == "PERSONAL") {
            $arRow['columns']['USER_NAME'] = '<span class="tm-gray-name">Без группы</span>';
            foreach ($arResult['HEADERS'] as $key=>$arHeader) {
                if ($key == "USER_NAME") continue;
                $arKey = explode("-",$key);
                if ($arKey[1] == 'itog') {
                    $arRow['columns'][$key] = '<span class="tm-itog">'.( round($arUsersData[$arUser['ID']]['ITOG'][$groupID]['SUM'][$arKey[0]]/60) > 0 ? round($arUsersData[$arUser['ID']]['ITOG'][$groupID]['SUM'][$arKey[0]]/60) : "" ).'</span>';
                } else {
                    $arRow['columns'][$key] = '<span class="tm-tasktime">'.( round($arUsersData[$arUser['ID']]['ITOG'][$groupID]['WEEK_SUM'][$key]/60) > 0 ? round($arUsersData[$arUser['ID']]['ITOG'][$groupID]['WEEK_SUM'][$key]/60) : "" ). '</span>';
                }
            }
            $arResult['ROWS'][] = $arRow;
            $arRow = [];
        }*/

        if ($_REQUEST['action'] == "getChildRows" || in_array("u" . $arUser['ID'] . "g" . $groupID, $_SESSION["main.ui.grid"]['TM_REPORT_STATS_GRID']["expanded_rows"])) {
            foreach ($arFirstLevelTasks[$groupID] as $taskID => $arTask) {
                foreach ($arResult['HEADERS'] as $key => $arHeader) {

                    if ($key == "USER_NAME") {
                        $arRow['columns']['USER_NAME'] = '<span class="tm-task-name"><a href="/company/personal/user/' . $arUser['ID'] . '/tasks/task/view/' . $taskID . '/">' . $arResult['TASKS'][$taskID]['TITLE'] . '</a></span>';
                    } else {
                        $arKey = explode("-", $key);
                        if ($arKey[1] == 'itog') {
                            $arRow['columns'][$key] = '<span class="tm-itog">' . (round($arUsersData[$arUser['ID']]['ITOG'][$groupID][$taskID][$arKey[0]] / 60) > 0 ? round($arUsersData[$arUser['ID']]['ITOG'][$groupID][$taskID][$arKey[0]] / 60) : "") . '</span>';
                        } else {
                            $arRow['columns'][$key] = '<span class="tm-tasktime">' . (round($arUsersData[$arUser['ID']]['ELAPSED'][$groupID][$taskID][$key] / 60) ? round($arUsersData[$arUser['ID']]['ELAPSED'][$groupID][$taskID][$key] / 60) : "") . '</span>';
                        }
                    }
                }
                $arRow['id'] = "u" . $arUser['ID'] . "g" . $groupID . "t" . $taskID;
                $arRow['group_id'] = "u" . $arUser['ID'] . "g" . $groupID . "t" . $taskID;
                $arRow["depth"] = 3;
                $arRow["parent_group_id"] = "u" . $arUser['ID'] . "g" . $groupID;
                $arRow["parent_id"] = "u" . $arUser['ID'] . "g" . $groupID;
                $arResult['ROWS'][] = $arRow;
                if (!empty($arParents[$taskID])) {
                    addChildsToGrid($groupID, $taskID, 0, $arUser['ID'], $arParents, $arResult, $arUsersData, array_key_last($arResult['ROWS']));
                }

                $arRow = [];
            }
        }
        /*
        foreach($arUsersData[$arUser['ID']]['ELAPSED'][$groupID] as $taskID => $arTask) {
            foreach ($arResult['HEADERS'] as $key=>$arHeader) {

                if ($key == "USER_NAME") {
                    $arRow['columns']['USER_NAME'] = '<span class="tm-task-name"><a href="/company/personal/user/'.$arUser['ID'].'/tasks/task/view/'.$taskID.'/">'.$arResult['TASKS'][$taskID]['TITLE'].'</a></span>';
                } else {
                    $arKey = explode("-", $key);
                    if ($arKey[1] == 'itog') {
                        $arRow['columns'][$key] = '<span class="tm-itog">'.( round($arUsersData[$arUser['ID']]['ITOG'][$groupID][$taskID][$arKey[0]]/60) > 0 ? round($arUsersData[$arUser['ID']]['ITOG'][$groupID][$taskID][$arKey[0]]/60) : "" ).'</span>';
                    } else {
                        $arRow['columns'][$key] = '<span class="tm-tasktime">'.( round($arUsersData[$arUser['ID']]['ELAPSED'][$groupID][$taskID][$key]/60) ? round($arUsersData[$arUser['ID']]['ELAPSED'][$groupID][$taskID][$key]/60) : "" ). '</span>';
                    }
                }
            }
            $arResult['ROWS'][] = $arRow;
            $arRow = [];
            if (!empty($arUsersData[$arUser['ID']]['CHILDS'][$groupID][$taskID])) {
                foreach($arUsersData[$arUser['ID']]['CHILDS'][$groupID][$taskID] as $taskID2 => $arTask2) {
                    foreach ($arResult['HEADERS'] as $key => $arHeader) {

                        if ($key == "USER_NAME") {
                            $arRow['columns']['USER_NAME'] = '<span class="tm-task-name subtask"><a href="/company/personal/user/' . $arUser['ID'] . '/tasks/task/view/' . $taskID2 . '/">' . $arResult['TASKS'][$taskID2]['TITLE'] . '</a></span>';
                        } else {
                            $arKey = explode("-", $key);
                            if ($arKey[1] == 'itog') {
                                $arRow['columns'][$key] = '<span class="tm-itog">' . ( round($arUsersData[$arUser['ID']]['ITOG'][$groupID][$taskID2][$arKey[0]] / 60) > 0 ? round($arUsersData[$arUser['ID']]['ITOG'][$groupID][$taskID2][$arKey[0]] / 60) : "" ) . '</span>';
                            } else {
                                $arRow['columns'][$key] = '<span class="tm-tasktime">'.( round($arUsersData[$arUser['ID']]['CHILDS'][$groupID][$taskID][$taskID2][$key] / 60) > 0 ? round($arUsersData[$arUser['ID']]['CHILDS'][$groupID][$taskID][$taskID2][$key] / 60) : "" ). '</span>';
                            }
                        }
                    }
                    $arResult['ROWS'][] = $arRow;
                    $arRow = [];
                }
            }
            unset ($arUsersData[$arUser['ID']]['CHILDS'][$groupID][$taskID]);
        }
        */
        if ($_REQUEST['action'] == "getChildRows" || in_array("u" . $arUser['ID'], $_SESSION["main.ui.grid"]['TM_REPORT_STATS_GRID']["expanded_rows"])) {
            if ($groupID == "PERSONAL") {
                foreach ($arResult['HEADERS'] as $key=>$arHeader) {

                    if ($key == "USER_NAME") {
                        $arRow['columns']['USER_NAME'] = '<span class="tm-gray-name">График отсутствия</span>';
                    } else {
                        $arKey = explode("-", $key);
                        if ($arKey[1] == 'itog') {
                            $arRow['columns'][$key] = '<span class="tm-itog"></span>';
                        } else {
                            if (!empty($arAbsence[$key])) {
                                $absence = '<table style="width: 96%;"><tr>';
                                foreach ($arAbsence[$key] as $day) {
                                    $absence .= '<td'.( !empty($day) ? ' class="absence" title="'.$day.'"' : '' ). '></td>';
                                }
                                $absence .= '</tr></table>';

                                $arRow['columns'][$key] = $absence;
                            }
                        }
                    }
                }
                $arRow['id'] = "u" . $arUser['ID'] . "personal";
                $arRow['group_id'] = "u" . $arUser['ID'] . "personal";
                $arRow["depth"] = 2;
                $arRow["parent_group_id"] = "u" . $arUser['ID'];
                $arRow["parent_id"] = "u" . $arUser['ID'];
                $arResult['ROWS'][] = $arRow;
                $arRow = [];
            }
        }
    }
}


$arResult['gridConfigOptions']['schedules'] = [];


$this->IncludeComponentTemplate();
?>