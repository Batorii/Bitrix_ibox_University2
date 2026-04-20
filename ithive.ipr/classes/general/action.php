<?php

namespace IPR;

use Bitrix\Main\ArgumentException;
use Bitrix\Main\ArgumentNullException;
use Bitrix\Main\Loader;
use Bitrix\Main\LoaderException;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Config\Option;
use Bitrix\Main\ObjectPropertyException;
use Bitrix\Main\SystemException;
use Bitrix\Iblock\Iblock;
use Bitrix\Iblock\PropertyTable;
use Bitrix\Iblock\PropertyEnumerationTable;
use Bitrix\Main\UI\PageNavigation;
use Bitrix\Main\UserTable;
use Bitrix\Pull\Push;

require_once __DIR__ . '/ranges.php';
require_once __DIR__ . '/normalizer.php';

Loc::loadMessages(__FILE__);

/**
 * Class Action
 *
 * @package IPR
 */
class Action
{
    const MODULE_ID = "ithive.ipr";

    /**
     * get data about action
     *
     * @todo refactor method to UserTable
     *
     * @param $arAction
     *
     * @return array|void
     *
     * format:
        [
            'ID' => 1,
            'ACTIVE' => 'Y',
            'NAME' => 'Name',
            'PROPERTIES' => []
            ...
        ]
     */
    public static function getActionInfo($arAction) {
        if (
            !Loader::includeModule("iblock")
            || !Loader::includeModule("learning")
            || !Loader::includeModule("tasks")
            || !Loader::includeModule("socialnetwork")
            || empty($arAction)
        )
            return;

        global $USER;

        // Types of actions not stored in information security
        $notIBActions = ["course", "test", "task", "project", "others"];
        // Action Information
        if (!in_array($arAction["PROPERTIES"]["TYPE"]["VALUE_XML_ID"], $notIBActions)) {
            $iblockCode = $arAction["PROPERTIES"]["TYPE"]["VALUE_XML_ID"];
            if (!substr_count($iblockCode, "ipr"))
                $iblockCode = ($arAction["PROPERTIES"]["TYPE"]["VALUE_XML_ID"] == "library") ? "ithive_" . $iblockCode : "ipr_" . $iblockCode;
            $dbActInfos = \CIBlockElement::GetList([], ["IBLOCK_CODE" => $iblockCode, "ID" => $arAction["PROPERTIES"]["ACT_ID"]["VALUE"]]);
            while ($dbActInfo = $dbActInfos->GetNextElement()) {
                $arActInfo = $dbActInfo->GetFields();
                $arActInfo["PREVIEW_TEXT"] = \IPR\Element::blankUrl($arActInfo["PREVIEW_TEXT"]);
                $arActInfo['URL'] = $arActInfo['DETAIL_PAGE_URL'];
                $arActInfo["PROPERTIES"] = $dbActInfo->GetProperties();
            }
        } elseif ($arAction["PROPERTIES"]["TYPE"]["VALUE_XML_ID"] == "course") {
            // If action is course
            $res = \CCourse::GetList([], ["ACTIVE" => "Y", "ID" => $arAction["PROPERTIES"]["ACT_ID"]["VALUE"]]);
            while ($arCourse = $res->GetNext()) {
                $arActInfo = $arCourse;
                $arActInfo['URL'] = "/university/learning/course.php?COURSE_ID=" . $arAction["PROPERTIES"]["ACT_ID"]["VALUE"];
            }
        } elseif ($arAction["PROPERTIES"]["TYPE"]["VALUE_XML_ID"] == "test") {
            $resTest = \CTest::GetByID($arAction["PROPERTIES"]["ACT_ID"]["VALUE"])->fetch();
            $resTestCourse = \CCourse::GetList([], ["ACTIVE" => "Y", "ID" =>$resTest["COURSE_ID"]])->fetch();

            $arActInfo["TEST"] = $resTest;
            $arActInfo = $resTest;
            $arActInfo["PREVIEW_PICTURE"] = $resTestCourse["PREVIEW_PICTURE"];
            $arActInfo['URL'] = "/university/learning/course.php?COURSE_ID=" . $resTest["COURSE_ID"] . "&TEST_ID=" . $arAction["PROPERTIES"]["ACT_ID"]["VALUE"];

        } elseif ($arAction["PROPERTIES"]["TYPE"]["VALUE_XML_ID"] == "task") {
            // If the action is a Task;
            $task = new \Bitrix\Tasks\Item\Task($arAction["PROPERTIES"]["ACT_ID"]["VALUE"]);
            $arTask = $task->getData(["ID", "TITLE", "DEADLINE", "CLOSED_DATE"]);
            $arActInfo["ID"] = $arTask["ID"];
            $arActInfo["TITLE"] = $arTask["TITLE"];
            $arActInfo["DEADLINE"]["FULL_DATE"] = (is_object($arTask["DEADLINE"]) ? $arTask["DEADLINE"]->toString() : "");
            $arActInfo["DEADLINE"]["TIMESTAMP"] = (is_object($arTask["DEADLINE"]) ? $arTask["DEADLINE"]->getTimestamp() : "");
            $arActInfo["CLOSED_DATE"]["FULL_DATE"] = (is_object($arTask["CLOSED_DATE"]) ? $arTask["CLOSED_DATE"]->toString() : "");
            $arActInfo["CLOSED_DATE"]["TIMESTAMP"] = (is_object($arTask["CLOSED_DATE"]) ? $arTask["CLOSED_DATE"]->getTimestamp() : "");
            $arActInfo['URL'] = "/company/personal/user/".$USER->GetID()."/tasks/task/view/".$arTask["ID"]."/";
            // If it is overdue, we will count the days of overdue
            if (empty($arActInfo["CLOSED_DATE"]["FULL_DATE"]) && !empty($arActInfo["DEADLINE"]["FULL_DATE"])) {
                $tooday = new \DateTime("now");
                $deadline = new \DateTime($arActInfo["DEADLINE"]["FULL_DATE"]);
                $interval = ($tooday > $deadline ? date_diff($tooday, $deadline) : "");
                $arActInfo["INTERVAL"] = $interval;
            }
        } elseif ($arAction["PROPERTIES"]["TYPE"]["VALUE_XML_ID"] == "project") {
            // If the action is a project
            $arActInfo = \CSocNetGroup::GetByID($arAction["PROPERTIES"]["ACT_ID"]["VALUE"]);
            $arActInfo['DETAIL_PHOTO']['SRC'] = ( !empty($arActInfo['IMAGE_ID']) ? \CFile::GetPath($arActInfo['IMAGE_ID']) : "" );
            $arActInfo['URL'] = "/workgroups/group/".$arAction["PROPERTIES"]["ACT_ID"]["VALUE"]."/";
        } elseif ($arAction["PROPERTIES"]["TYPE"]["VALUE_XML_ID"] == "others") {
            // If the action is Learning from the experiences of others
            $arActInfo = \CUser::GetList($by, $order, ["ID" => $arAction["PROPERTIES"]["ACT_ID"]["VALUE"]], ["SELECT" => []])->Fetch();
            $arActInfo['URL'] = "/company/personal/user/".$arAction["PROPERTIES"]["ACT_ID"]["VALUE"]."/";
        }

        if (!empty($arActInfo['PREVIEW_PICTURE'])) {
            $arActInfo['DETAIL_PHOTO']['SRC'] = \CFile::GetPath($arActInfo['PREVIEW_PICTURE']);
        }

        return $arActInfo;
    }

    /**
     * get list of ranges of user activities by ipr
     *
     * @param int $userID
     * @param int $programId
     * @return array|void
     *
     * format:
        [
            '12' =>
            [
                '48' =>
                [
                    'STATUS' => 0,
                    'ACTIVITIES' => [],
                    'FROM' => 28.11.2022,
                    'TO' => 04.12.2022,
                    'DATE' => 2022-12-04
                ]
            ]
        ]
     *
     * @throws LoaderException
     */
    public static function getUserLastActivity(int $userID, int $programId) {
        $arIPR = \IPR\Element::GetByID($programId);

        if (empty($arIPR)) return;

        $arActionComp = [];

        foreach ($arIPR["COMPETENTIES"] as $competence){
            $arActionComp[] = $competence["ID"];
        }

        $IPRstart = new \DateTime($arIPR['PROPERTIES']['START_FACT']['VALUE']);
        $IPRstop = new \DateTime(( empty($arIPR['PROPERTIES']['FINISH_FACT']['VALUE']) ? $arIPR['PROPERTIES']['FINISH_DATE']['VALUE'] : $arIPR['PROPERTIES']['FINISH_FACT']['VALUE'] ));

        $date = new \DateTime(date("Y-m-d",  time()));
        $arDates = \IPR\Ranges::getHalfYearRange($date);

        $start = new \DateTime(reset($arDates)->format("d.m.Y").' 00:00:00');
        $end = new \DateTime(end($arDates)->format("d.m.Y").' 23:59:59');

        $interval = new \DateInterval('P1D');
        $dateRange = new \DatePeriod($start, $interval, $end);

        foreach ($dateRange as $date) {
            $arRanges[$date->format('n')][$date->format('W')] = [
                "STATUS" => ( $date<$IPRstart || $date>$IPRstop || $date>new \DateTime() ? 0 : 1 ),
                "ACTIVITIES" => [],
                "FROM" => reset(\IPR\Ranges::getWeekRange($date))->format("d.m.Y"),
                "TO" => end(\IPR\Ranges::getWeekRange($date))->format("d.m.Y"),
                "DATE" => $date->format('Y-m-d')
            ];
        }

        $arFilter = [
            "IBLOCK_CODE" => "ipr_actions",
            "PROPERTY_USER" => $userID,
            ">=DATE_CREATE" => reset($arDates)->format("d.m.Y").' 00:00:00',
            "<=DATE_CREATE" => end($arDates)->format("d.m.Y").' 23:59:59',
            "PROPERTY_COMP" => $arActionComp
        ];

        $dbActInfos = \CIBlockElement::GetList(['created_date' => 'desc'], $arFilter);
        while ($dbActInfo = $dbActInfos->GetNextElement()) {
            $arActIpr = $dbActInfo->GetFields();
            $arActIpr["PROPERTIES"] = $dbActInfo->GetProperties();
            $arActIpr["INFO"] = self::getActionInfo($arActIpr);

            $dateCreate = new \DateTime($arActIpr['DATE_CREATE']);

            $arRanges[$dateCreate->format('n')][$dateCreate->format('W')]['STATUS'] = 2;
            $arRanges[$dateCreate->format('n')][$dateCreate->format('W')]['ACTIVITIES'][$dateCreate->format('d.m')][$arActIpr['ID']] = $arActIpr;
            $arRanges[$dateCreate->format('n')][$dateCreate->format('W')]['ACTIVITIES'][$dateCreate->format('d.m')][$arActIpr['ID']]['ACTION_TYPE'] = "CREATED";
            $arRanges[$dateCreate->format('n')][$dateCreate->format('W')]['ACTIVITIES'][$dateCreate->format('d.m')][$arActIpr['ID']]['ACTION_STATUS'] = 2;
        }

        $arFilter = [
            "IBLOCK_CODE" => "ipr_points",
            "PROPERTY_USER" => $userID,
            ">=DATE_CREATE" => reset($arDates)->format("d.m.Y").' 00:00:00',
            "<=DATE_CREATE" => end($arDates)->format("d.m.Y").' 23:59:59',
            "PROPERTY_COMP" => $arActionComp
        ];

        $dbPoints = \CIBlockElement::GetList(['created_date' => 'desc'], $arFilter);
        while ($dbPoint = $dbPoints->GetNextElement()) {
            $arPoint = $dbPoint->GetFields();
            $arPoint["PROPERTIES"] = $dbPoint->GetProperties();

            $dateCreate = new \DateTime($arPoint['DATE_CREATE']);

            $arRanges[$dateCreate->format('n')][$dateCreate->format('W')]['STATUS'] = 2;
            $arRanges[$dateCreate->format('n')][$dateCreate->format('W')]['ACTIVITIES'][$dateCreate->format('d.m')]['point'.$arPoint['ID']] = $arPoint;
            $arRanges[$dateCreate->format('n')][$dateCreate->format('W')]['ACTIVITIES'][$dateCreate->format('d.m')]['point'.$arPoint['ID']]['ACTION_TYPE'] = "REPORT";
            $arRanges[$dateCreate->format('n')][$dateCreate->format('W')]['ACTIVITIES'][$dateCreate->format('d.m')]['point'.$arPoint['ID']]['ACTION_STATUS'] = 2;
        }

        $arComments = self::getComments($arIPR['ID'], [">=POST_DATE" => reset($arDates)->format("d.m.Y").' 00:00:00', "<=POST_DATE" => end($arDates)->format("d.m.Y").' 23:59:59',]);
        foreach ($arComments as $arComment) {
            if ($arComment['AUTHOR_ID'] == $arIPR['USER']['ID']) {
                $dateCreate = new \DateTime($arComment['POST_DATE']);

                $arRanges[$dateCreate->format('n')][$dateCreate->format('W')]['STATUS'] = 2;
                $arRanges[$dateCreate->format('n')][$dateCreate->format('W')]['ACTIVITIES'][$dateCreate->format('d.m')]['comment'.$arComment['ID']] = $arComment;
                $arRanges[$dateCreate->format('n')][$dateCreate->format('W')]['ACTIVITIES'][$dateCreate->format('d.m')]['comment'.$arComment['ID']]['ACTION_TYPE'] = "COMMENT";
                $arRanges[$dateCreate->format('n')][$dateCreate->format('W')]['ACTIVITIES'][$dateCreate->format('d.m')]['comment'.$arComment['ID']]['ACTION_STATUS'] = 2;
            }
        }

        $arFilter = [
            "IBLOCK_CODE" => "ipr_actions",
            "PROPERTY_USER" => $userID,
            ">=PROPERTY_DATE_CLOSED" => reset($arDates)->format("Y-m-d").' 00:00:00',
            "<=PROPERTY_DATE_CLOSED" => end($arDates)->format("Y-m-d").' 23:59:59',
            "PROPERTY_COMP" => $arActionComp
        ];

        $dbActInfos = \CIBlockElement::GetList(['PROPERTY_DATE_CLOSED' => 'asc'], $arFilter);
        while ($dbActInfo = $dbActInfos->GetNextElement()) {
            $arActIpr = $dbActInfo->GetFields();
            $arActIpr["PROPERTIES"] = $dbActInfo->GetProperties();
            $arActIpr["INFO"] = self::getActionInfo($arActIpr);

            $dateCreate = new \DateTime($arActIpr['DATE_CREATE']);
            $dateClosed = new \DateTime($arActIpr['PROPERTIES']['DATE_CLOSED']['VALUE']);

            $arRanges[$dateClosed->format('n')][$dateClosed->format('W')]['STATUS'] = 3;
            $arRanges[$dateClosed->format('n')][$dateClosed->format('W')]['ACTIVITIES'][$dateCreate->format('d.m')][$arActIpr['ID']] = $arActIpr;
            $arRanges[$dateClosed->format('n')][$dateClosed->format('W')]['ACTIVITIES'][$dateCreate->format('d.m')][$arActIpr['ID']]['ACTION_TYPE'] = "CLOSED";
            $arRanges[$dateClosed->format('n')][$dateClosed->format('W')]['ACTIVITIES'][$dateCreate->format('d.m')][$arActIpr['ID']]['ACTION_STATUS'] = 3;
        }

        return $arRanges;
    }

    /**
     * get list of comments by ipr
     *
     * @param $iprID
     * @param array $arFilter
     *
     * @return array
     * format:
        [
            [
                'ID' => 43,
                'FORUM_ID' => 64,
                'TOPIC_ID' => 12
                ...
            ]
        ]
     */
    public static function getComments($iprID, $arFilter = []) {
        Loader::includeModule("forum");
        $arComments = [];
        $forumID = \COption::GetOptionString("ithive.ipr", "ipr_forum");

        if (!empty($forumID)) {

            $feed = new \Bitrix\Forum\Comments\Feed(
                $forumID,
                array(
                    "type" => "PR",
                    "id" => $iprID,
                    "xml_id" => "VG_".$iprID
                ),
                null);

            $arFilter = array_merge($arFilter,['TOPIC_ID' => $feed->getTopic()['ID'], '!NEW_TOPIC' => "Y"]);

            $res = \CForumMessage::GetListEx(array("POST_DATE"=>"ASC"), $arFilter);
            while($arMessage = $res->Fetch()) {
                $arComments[] = $arMessage;
            }
        }

        return $arComments;
    }

    /**
     * get list of actions by ipr
     *
     * @param $iprID
     * @param bool $getClosed
     *
     * @return array
     *
     * format:
        [
            168487920021867 =>
            [
                'ID' => 21867,
                'ACTIVE' => 'Y',
                'PROPERTIES' => []
                ...
            ]
        ]
     */
    public static function getIprActionsList($iprID, $getClosed = false) {
        global $USER;
        $arActions = [];
        $arIPR = \IPR\Element::GetByID($iprID);
        foreach ($arIPR['COMPETENTIES'] as $arCompetency) {
            foreach ($arCompetency['ACTIONS'] as $arType) {
                foreach ($arType as $arAction) {
                    if (!empty($arAction["PROPERTIES"]['DATE_CLOSED']['VALUE']) && !$getClosed) continue;

                    switch($arAction["PROPERTIES"]['TYPE']['VALUE_XML_ID']) {
                        case "course":
                            $url = "/university/learning/course.php?COURSE_ID=".$arAction["PROPERTIES"]["ACT_ID"]["VALUE"];
                            break;
                        case "test":
                            $resTest = \CTest::GetByID($arAction["PROPERTIES"]["ACT_ID"]["VALUE"])->fetch();
                            $url = "/university/learning/course.php?COURSE_ID=".$resTest["COURSE_ID"] . "&TEST_ID=" . $resTest["ID"];
                            break;
                        case "task":
                            $url = "/company/personal/user/".$arIPR['USER']['ID']."/tasks/task/view/".$arAction["PROPERTIES"]["ACT_ID"]["VALUE"]."/";
                            break;
                        case "library":
                            $url = "/library/".$arAction["PROPERTIES"]["ACT_ID"]["VALUE"]."/";
                            break;
                        case "project":
                            $url = "/workgroups/group/".$arAction["PROPERTIES"]["ACT_ID"]["VALUE"]."/";
                            break;
                        case "events":
                            $url = "/company/personal/user/" . $USER->GetID() . "/calendar/?EVENT_ID=".$arAction["PROPERTIES"]["EVENT_ID"]["VALUE"];
                            break;
                        case "others":
                            $url = "/company/personal/user/" . $USER->GetID() . "/calendar/?EVENT_ID=".$arAction["PROPERTIES"]["EVENT_ID"]["VALUE"];
                            break;
                        case "rmactions":
                            $url = "";
                            break;
                    }
                    $arAction['URL'] = $url;
                    $arAction['INFO'] = self::getActionInfo($arAction);
                    $arActions[strtotime($arAction['PROPERTIES']['DATE_TO']['VALUE']) . $arAction['ID']] = $arAction;
                }
            }
        }
        asort($arActions);

        return $arActions;
    }

    /**
     * get percent value of ipr actions
     *
     * @param $iprID
     *
     * @return bool|float|int
     */
    public static function getIprActionsPercent($iprID) {
        $arActions = [];
        $arIpr = [];
        $competentiesIds = Element::GetCompIDList($iprID);

        $monthAgo = new \DateTime("NOW");
        $monthAgo->modify('-1 month');

        $moduleOptions = Option::getForModule('ithive.ipr');
        $iprActionsDC = Iblock::wakeUp($moduleOptions['ipr_iblock_actions_in_ipr'])->getEntityDataClass();
        $filter = ["COMP_VALUE" => $competentiesIds];
        $select = [
            '*',
            'COMP_' => 'COMP',
            'TYPE_' => 'TYPE',
            'ACT_ID_' => 'ACT_ID',
            'DATE_TO_' => 'DATE_TO',
            'NEC_' => 'NEC',
            'EVENT_ID_' => 'EVENT_ID',
            'USER_' => 'USER',
            'DATE_CLOSED_' => 'DATE_CLOSED',
            'ADDED_AFTER_START_' => 'ADDED_AFTER_START'
        ];

        $dbActIprs = $iprActionsDC::getList([
            'select' => $select,
            'filter' => $filter
        ]);
        while ($arActIpr = $dbActIprs->fetch())
        {
            if (!empty($arActIpr['DATE_CLOSED_VALUE'])) {
                $actionDateClosed = new \DateTime($arActIpr['DATE_CLOSED_VALUE']);
                if ($actionDateClosed >= $monthAgo)
                    $arIpr['MONTH_CLOSED_ACTIONS'][$arActIpr['ID']] = $arActIpr;
            }

            $compId = $arActIpr["COMP_VALUE"];
            $arIpr["COMPETENTIES"][$compId]["ACTIONS"][$arActIpr["ID"]] = $arActIpr;
        }

        foreach ($arIpr['COMPETENTIES'] as $arCompetency) {
            foreach ($arCompetency['ACTIONS'] as $arAction) {
                $arActions[strtotime($arAction['DATE_TO_VALUE']) . $arAction['ID']] = $arAction;
            }
        }

        if (count($arActions) > 0) {
            $closed = 0;
            foreach ($arActions as $arAction) {
                if (!empty($arAction['DATE_CLOSED_VALUE']))
                    $closed++;
            }
            $percent = $closed * 100 / count($arActions);
            return $percent;
        }

        return false;
    }

    /**
     * @param $iprID
     * @return string
     */
    public static function getIprActionsTitle($iprID) {
        $title = "";
        $arActions = self::getIprActionsList($iprID, true);
            $closed = 0;
            foreach ($arActions as $arAction) {
                if (!empty($arAction['PROPERTIES']['DATE_CLOSED']['VALUE']))
                    $closed++;
            }
            $title = Loc::getMessage("PROGRESS_TITLE", ['#X#' => $closed, "#N#" => count($arActions)]);

        return $title;
    }
    /**
     * get list of recommends actions for user
     *
     * @todo refactor method to UserTable
     *
     * @param int $userId
     *
     * @return array
     *
     * format:
        [
            [
                'ID' => 21867,
                'ACTIVE' => 'Y',
                'PROPERTIES' => []
                ...
            ]
        ]
     */
    public static function getRecomends($userId = 0) {
        global $USER;
        if ($userId == 0) {
            $userId = $USER->GetID();
        }

        $arPositions = \IPR\Position::GetUserProspectPositions($userId);

        $irpList = \IPR\Element::GetUserList($userId);
        $arReq = [];
        $arRec = [];
        $arActions = [];
        $arComps = [];
        $arIprActions = [];

        if ($irpList['ID'] > 0) {
            $arIprActions = \IPR\Element::GetActionsRealIDList($irpList['ID']);
        }
        if (!empty($arPositions)) {
            foreach ($arPositions as $key => $arPosition) {
                $arReq = \IPR\Position::GetCompList($key, $userId, $irpList['ID']);
                $arRec = \IPR\Position::GetCompRecomendedList($key, $irpList['ID'], $userId);
                $arTemp = array_merge($arReq,$arRec);
                $arComps = array_merge($arComps,$arTemp);
            }

            if (!empty($arComps)) {
                foreach ($arComps as $arComp) {
                    $arActions = array_merge($arActions, \IPR\Competency::GetReqBookList($arComp['ID']));
                    $arActions = array_merge($arActions, \IPR\Competency::GetReqCourseList($arComp['ID']));
                    $arActions = array_merge($arActions, \IPR\Competency::GetReqEventList($arComp['ID']));
                    $arActions = array_merge($arActions, \IPR\Competency::GetReqSelfEdList($arComp['ID']));
                    $arActions = array_merge($arActions, \IPR\Competency::GetRecomBookList($arComp['ID']));
                    $arActions = array_merge($arActions, \IPR\Competency::GetRecomCourseList($arComp['ID']));
                    $arActions = array_merge($arActions, \IPR\Competency::GetRecomEventList($arComp['ID']));
                    $arActions = array_merge($arActions, \IPR\Competency::GetRecomSelfEdList($arComp['ID']));
                }
                foreach ($arActions as $key=>$arAction) {
                    if (!empty($arIprActions[$arAction['PROPERTIES']['TYPE']['VALUE_XML_ID']]) && in_array($arAction['PROPERTIES']['ACT_ID']['VALUE'], $arIprActions[$arAction['PROPERTIES']['TYPE']['VALUE_XML_ID']])) {
                        unset ($arActions[$key]);
                        continue;
                    }
                    switch($arAction["PROPERTIES"]['TYPE']['VALUE_XML_ID']) {
                        case "course":
                            $url = "/university/learning/course.php?COURSE_ID=".$arAction["PROPERTIES"]["ACT_ID"]["VALUE"];
                            break;
                        case "test":
                            $resTest = \CTest::GetByID($arAction["PROPERTIES"]["ACT_ID"]["VALUE"])->fetch();
                            $url = "/university/learning/course.php?COURSE_ID=".$resTest["COURSE_ID"] . "&TEST_ID=" . $resTest["ID"];
                            break;
                        case "task":
                            $url = "/company/personal/user/".$userId."/tasks/task/view/".$arAction["PROPERTIES"]["ACT_ID"]["VALUE"]."/";
                            break;
                        case "library":
                            $url = "/library/".$arAction["PROPERTIES"]["ACT_ID"]["VALUE"]."/";
                            break;
                        case "project":
                            $url = "/workgroups/group/".$arAction["PROPERTIES"]["ACT_ID"]["VALUE"]."/";
                            break;
                        case "events":
                            $url = "/company/personal/user/" . $USER->GetID() . "/calendar/?EVENT_ID=".$arAction["PROPERTIES"]["EVENT_ID"]["VALUE"];
                            break;
                        case "others":
                            $url = "/company/personal/user/" . $USER->GetID() . "/calendar/?EVENT_ID=".$arAction["PROPERTIES"]["EVENT_ID"]["VALUE"];
                            break;
                        case "rmactions":
                            $url = "";
                            break;
                    }
                    $arActions[$key]['URL'] = $url;
                }

                //Removing duplicates
                $arActions =  array_unique($arActions, SORT_REGULAR);

                if (!empty($arActions)) return $arActions;
            }
        }

        $arUser = \CUser::GetList($by, $order, ["ID" => $userId], ["SELECT" => ["UF_*"]])->Fetch();
        $dbComps = \CIBlockElement::GetList([], ["IBLOCK_ID" => Option::get("ithive.ipr", "ipr_iblock_competenties"), "!ID" => $arUser['UF_COMPETENTIES'], "ACTIVE" => "Y"], false, Array("nPageSize"=>5));
        while ($res = $dbComps->GetNextElement()) {
            $arComp = $res->GetFields();
            $arActions = array_merge($arActions, \IPR\Competency::GetReqBookList($arComp['ID']));
            $arActions = array_merge($arActions, \IPR\Competency::GetReqCourseList($arComp['ID']));
            $arActions = array_merge($arActions, \IPR\Competency::GetReqEventList($arComp['ID']));
            $arActions = array_merge($arActions, \IPR\Competency::GetReqSelfEdList($arComp['ID']));
            $arActions = array_merge($arActions, \IPR\Competency::GetRecomBookList($arComp['ID']));
            $arActions = array_merge($arActions, \IPR\Competency::GetRecomCourseList($arComp['ID']));
            $arActions = array_merge($arActions, \IPR\Competency::GetRecomEventList($arComp['ID']));
            $arActions = array_merge($arActions, \IPR\Competency::GetRecomSelfEdList($arComp['ID']));
        }

        foreach ($arActions as $arAction) {
            switch($arAction["PROPERTIES"]['TYPE']['VALUE_XML_ID']) {
                case "course":
                    $url = "/university/learning/course.php?COURSE_ID=".$arAction["PROPERTIES"]["ACT_ID"]["VALUE"];
                    break;
                case "test":
                    $resTest = \CTest::GetByID($arAction["PROPERTIES"]["ACT_ID"]["VALUE"])->fetch();
                    $url = "/university/learning/course.php?COURSE_ID=".$resTest["COURSE_ID"] . "&TEST_ID=" . $resTest["ID"];
                    break;
                case "task":
                    $url = "/company/personal/user/".$userId."/tasks/task/view/".$arAction["PROPERTIES"]["ACT_ID"]["VALUE"]."/";
                    break;
                case "library":
                    $url = "/library/".$arAction["PROPERTIES"]["ACT_ID"]["VALUE"]."/";
                    break;
                case "project":
                    $url = "/workgroups/group/".$arAction["PROPERTIES"]["ACT_ID"]["VALUE"]."/";
                    break;
                case "events":
                    $url = "/company/personal/user/" . $USER->GetID() . "/calendar/?EVENT_ID=".$arAction["PROPERTIES"]["EVENT_ID"]["VALUE"];
                    break;
                case "others":
                    $url = "/company/personal/user/" . $USER->GetID() . "/calendar/?EVENT_ID=".$arAction["PROPERTIES"]["EVENT_ID"]["VALUE"];
                    break;
                case "rmactions":
                    $url = "";
                    break;
            }
            $arAction['URL'] = $url;
        }

        //Removing duplicates
        $arActions =  array_unique($arActions, SORT_REGULAR);

        return $arActions;
    }

    /**
     * get list of last month closed actions for user
     *
     * @param bool $userId
     *
     * @return array
     *
     * format:
        [
            [
                'ID' => 20594,
                'ACTIVE' => 'Y',
                'PROPERTIES' => []
                ...
            ]
        ]
     */
    public static function getUserLastMonthClosed($userId = false) {
        if (!$userId) {
            global $USER;
            $userId = $USER->GetID();
        }

        $date = new \DateTime();
        $date->modify('-1 month');

        $arFilter = [
            "IBLOCK_CODE" => "ipr_actions",
            "PROPERTY_USER" => $userId,
            ">=PROPERTY_DATE_CLOSED" => $date->format("Y-m-d").' 00:00:00',
        ];

        $arClosed = [];
        $dbActInfos = \CIBlockElement::GetList(['PROPERTY_DATE_CLOSED' => 'desc'], $arFilter);
        while ($dbActInfo = $dbActInfos->GetNextElement()) {
            $arActIpr = $dbActInfo->GetFields();
            $arActIpr["PROPERTIES"] = $dbActInfo->GetProperties();
            $arActIpr["INFO"] = self::getActionInfo($arActIpr);
            $arClosed[] = $arActIpr;
        }

        return $arClosed;
    }

    /**
     * check if user in ipr group
     *
     * @return bool
     */
    public static function checkUserIPRGroup(){
        global $USER;
        $iprGroup = \COption::GetOptionString("ithive.ipr", "ipr_group");
        $userGroups = $USER->GetUserGroupArray();
        return (in_array($iprGroup, $userGroups));
    }

    /**
     * check if user in ipr group or admin
     *
     * @return bool
     */
    public static function checkUserIPRGroupOrAdmin(){
        global $USER;
        return (self::checkUserIPRGroup()||$USER->IsAdmin());
    }

    /**
     * get list of user actions by programs (with page navigation if is need)
     *
     * @param mixed $programStatusXMLId - status xml id like string (example: NEW, SOGL, WORK, FINISHED) or array
     * @param string|int $userId - user id (by default: current user)
     * @param bool $getCompletedUserActions - get completed user actions or not
     * @param array $pageNavigationSettings - page navigation settings if need PageNavigation object
     * @return array
     *
     * format:
        [
            [
                'ID' => 15696,
                'ACTIVE' => 'Y',
                'ACT_ID' => 13792
                ...
            ]
        ]
     *
     * @throws ArgumentException
     * @throws ArgumentNullException
     * @throws ObjectPropertyException
     * @throws SystemException
     */
    public static function getUserActionList($programStatusXMLId = '', $userId = 0, bool $getCompletedUserActions = false, array $pageNavigationSettings = [])
    {
        $moduleOptions = Option::getForModule('ithive.ipr');
        $iprDC = Iblock::wakeUp($moduleOptions['ipr_iblock_ipr'])->getEntityDataClass();
        $iprCompDC = Iblock::wakeUp($moduleOptions['ipr_iblock_competenties_in_ipr'])->getEntityDataClass();
        $iprActionsDC = Iblock::wakeUp($moduleOptions['ipr_iblock_actions_in_ipr'])->getEntityDataClass();

        // Get user program id list
        $programIdList = [];
        $select = [
            'ID',
            'SOTRUDNIK_' => 'SOTRUDNIK',
            'STATUS_' => 'STATUS'
        ];
        $filter = [
            'SOTRUDNIK_VALUE' => (int)$userId > 0 ? (int)$userId : $GLOBALS['USER']->GetId()
        ];
        if (is_string($programStatusXMLId) && $programStatusXMLId !== '') {
            $filter['STATUS_VALUE'] = self::getPropertyEnumValues(
                $moduleOptions['ipr_iblock_ipr'],
                'STATUS',
                'XML_ID'
            )['WORK']['ID'];
        } else if (is_array($programStatusXMLId)) {
            $statusList = self::getPropertyEnumValues(
                $moduleOptions['ipr_iblock_ipr'],
                'STATUS',
                'XML_ID'
            );
            foreach ($statusList as $status) {
                if (in_array($status['XML_ID'], $programStatusXMLId, true)) {
                    $filter['STATUS_VALUE'][] = $status['ID'];
                }
            }
        }

        $res = $iprDC::getList([
            'select' => $select,
            'filter' => $filter
        ]);
        while ($row = $res->fetch())
        {
            $programIdList[] = $row['ID'];
        }

        // Get user program competence
        $programCompetenceIdList = [];
        $select = [
            'ID',
            'IPR_' => 'IPR'
        ];
        $filter = [
            'IPR_VALUE' => $programIdList
        ];
        $res = $iprCompDC::getList([
            'select' => $select,
            'filter' => $filter
        ]);
        while ($row = $res->fetch())
        {
            $programCompetenceIdList[] = $row['ID'];
        }

        // Get user actions by program competence
        $resultData = [];
        $typeList = self::getPropertyEnumValues(
            $moduleOptions['ipr_iblock_actions_in_ipr'],
            'TYPE',
            'ID'
        );
        $select = [
            '*',
            'COMP_' => 'COMP',
            'TYPE_' => 'TYPE',
            'ACT_ID_' => 'ACT_ID',
            'DATE_TO_' => 'DATE_TO',
            'NEC_' => 'NEC',
            'EVENT_ID_' => 'EVENT_ID',
            'USER_' => 'USER',
            'DATE_CLOSED_' => 'DATE_CLOSED',
            'ADDED_AFTER_START_' => 'ADDED_AFTER_START'
        ];
        $filter = [
            'COMP_VALUE' => $programCompetenceIdList
        ];
        if ($getCompletedUserActions === false) {
            $filter['DATE_CLOSED_VALUE'] = false;
        }
        if (empty($pageNavigationSettings)) {
            $res = $iprActionsDC::getList([
                'select' => $select,
                'filter' => $filter
            ]);
            while ($row = $res->fetch())
            {
                $row['ACT_ID'] = (int)$row['ACT_ID_VALUE'];
                $row['TYPE'] = $typeList[$row['TYPE_VALUE']]['XML_ID'];
                $resultData[] = $row;
            }
        } else {
            $nav = new PageNavigation("my_education");
            $nav->allowAllRecords(true)
                ->setPageSize($pageNavigationSettings['PAGE_SIZE'] ? : 20)
                ->initFromUri();
            $pageNum = $_REQUEST['PAGE_NUM'] ? : 1;
            $nav->setCurrentPage($pageNum);
            $res = $iprActionsDC::getList([
                'select' => $select,
                'filter' => $filter,
                'count_total' => true,
                'offset' => $nav->getOffset(),
                'limit' => $nav->getLimit()
            ]);
            $nav->setRecordCount($res->getCount());
            while ($row = $res->fetch())
            {
                $row['ACT_ID'] = (int)$row['ACT_ID_VALUE'];
                $row['TYPE'] = $typeList[$row['TYPE_VALUE']]['XML_ID'];
                $resultData['ACTIONS'][] = $row;
            }
            $resultData['NAV'] = $nav;
        }
        return $resultData;

    }

    /**
     * get list of property enum values
     *
     * @param $iblockId - iblock id
     * @param $propertyCode - property code (see iblock settings)
     * @param string $arrayItemKey - return array where items will have this key
     * @return array
     *
     * format:
        [
            13399 =>
            [
                'ID' => 13399,
                'PROPERTY_ID' => 1647,
                'XML_ID' => 'FINISHED'
                ...
            ]
        ]
     *
     * @throws ArgumentException
     * @throws ObjectPropertyException
     * @throws SystemException
     */
    public static function getPropertyEnumValues($iblockId, $propertyCode, string $arrayItemKey = ''): array
    {
        $propertyId = PropertyTable::getList([
            'select' => [
                'ID'
            ],
            'filter' => [
                'IBLOCK_ID' => $iblockId,
                'CODE' => $propertyCode
            ]
        ])->fetch()['ID'];
        $propertyEnumValues = [];
        $res = PropertyEnumerationTable::getList([
            'filter' => [
                'PROPERTY_ID' => $propertyId
            ]
        ]);
        while ($row = $res->fetch())
        {
            $propertyEnumValues[$row[$arrayItemKey ? : 'ID']] = $row;
        }
        return $propertyEnumValues;
    }

    /**
     * Get info about action overdue
     *
     * @param $action
     * @return string
     */
    public static function getOverdueInfo($action): string
    {
        $overdue = 'Y';
        if (
            empty($action['DATE_CLOSED'])
            &&
            strtotime($action['DATE_TO_VALUE']) > time()
        ) {
            $overdue = 'N';
        }
        return $overdue;
    }


    /**
     * return formatted user name by id
     * @param int $userId
     * @return array|string|string[]
     * @throws \Bitrix\Main\ArgumentException
     * @throws \Bitrix\Main\ObjectPropertyException
     * @throws \Bitrix\Main\SystemException
     */
    public static function getFormattedUserName(int $userId){
        $arUser = UserTable::getRowById($userId);
        return \CUser::FormatName(\CSite::GetNameFormat(), $arUser, true);
    }

    /**
     * Sending a notification
     *
     * @param array $users
     * @param string $message
     * @param int $author
     *
     * @throws ArgumentException
     * @throws LoaderException
     * @throws ObjectPropertyException
     * @throws SystemException
     * @return void
     */

    public static function sendMessage(array $users, string $message, int $author = 0): void
    {
        $arMessageFields = [
            "NOTIFY_MODULE" => self::MODULE_ID,
            "NOTIFY_MESSAGE" => $message,
        ];

        if ($author !== 0) {
            $arMessageFields["FROM_USER_ID"] = $author;
        }

        if (Loader::includeModule("im")) {
            foreach ($users as $user) {
                $arMessageFields["TO_USER_ID"] = $user;

                \CIMNotify::Add($arMessageFields);

                if (Loader::includeModule("pull")) {
                    if (\CPullOptions::GetPushStatus()) {
                        Push::add([$user], [
                            "module_id" => self::MODULE_ID,
                            "push" => ["message" => $message]
                        ]);
                    }   
                }                   
            }
        }
    }
}
