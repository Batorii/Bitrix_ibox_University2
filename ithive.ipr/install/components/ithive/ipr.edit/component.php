<?php
/** @var array $arParams */
use \Bitrix\Main\UserTable;
use \Bitrix\Main\Config\Option;
use \Bitrix\Main\Localization\Loc;
use \Bitrix\Iblock\ElementTable;
use IPR\API\IprTemplate\IprTemplate;
use \Bitrix\Main\Loader;
use \IPR\Book;

if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
if (!Loader::includeModule("ithive.ipr")) return;

\Bitrix\Main\Loader::includeModule('tasks');
global $USER;

class EditComponentHelper
{
    public static function renderObservers($arResult)
    {
        if (!empty($arResult['PROPERTIES']['OBSERVERS']['VALUE'])) {
            $query = UserTable ::query()
                -> setSelect([
                    'ID',
                    'NAME',
                    'LAST_NAME'
                ])
                -> whereIn('ID', $arResult['PROPERTIES']['OBSERVERS']['VALUE']);
            $observers = $query -> fetchAll();
            foreach ($observers as &$observer) {
                $observer['NAME'] = mb_convert_encoding($observer['NAME'], 'UTF-8');
                $observer['LAST_NAME'] = mb_convert_encoding($observer['LAST_NAME'], 'UTF-8');
            }
            $encode = json_encode($observers);
            $arResult['OBSERVERS_LIST_JS'] = $encode;
            foreach ($arResult['PROPERTIES']['OBSERVERS']['VALUE'] as $observer) {
                $observersJs[] = ['user', $observer];
            }
            $arResult['SELECTED_OBSERVERS_JS'] = json_encode($observersJs);
            return $arResult;
        }
        $arResult['OBSERVERS_LIST_JS'] = null;
        $arResult['SELECTED_OBSERVERS_JS'] = null;
        return $arResult;
    }
}

$curUserId = $USER->GetID();
$arCurrentUserGroups = $USER->GetUserGroupArray();

$arResult = $arIpr = \IPR\Element::GetByID($arParams['ELEMENT_ID']);
$arResult = EditComponentHelper::renderObservers($arResult);

if (!$arIpr['ID']) {
    ShowError(Loc::getMessage('ELEMENT_NOT_FOUND'));
    return;
}

if (isset($arParams['SHOW_NEW_COMP']) && !empty($arParams['SHOW_NEW_COMP'])) {
    $arResult['COMPETENTIES'] = [];
    $iblockId = CIBlock::GetList([],['CODE'=>'ipr_competenties'])->fetch()['ID'];

    $newComps = CIBlockElement::GetList([], ['IBLOCK_ID' => $iblockId, 'ID' => $arParams['SHOW_NEW_COMP']]);

    while ($newComp = $newComps->fetch()) {
        $arResult['COMPETENTIES'][] = $newComp;
    }
}

$arResult['USER'] = [];
$arResult['USER'] = [];
$arUsers = UserTable::getList(['filter' => ['ID' => [$curUserId, $arResult['PROPERTIES']['SOTRUDNIK']['VALUE']]], 'select' => ['*', 'UF_*']]);

while ($resUsers = $arUsers->fetch()) {
    if ((int)$curUserId === (int)$resUsers['ID']) {
        $arResult['USER'] = $resUsers;
    }
    if ((int)$arResult['PROPERTIES']['SOTRUDNIK']['VALUE'] === (int)$resUsers['ID']) {
        $arResult['USER_CARD_OWNER'] = $resUsers;
    }
}


$arResult['CODE_DEADLINE_PERIOD_PROPERTY'] = 'PERIOD';
if ($arResult['PROPERTIES']['TYPE']['VALUE_XML_ID'] === 'PIS') {
    $arResult['CODE_DEADLINE_PERIOD_PROPERTY'] = 'PERIOD_PIS';
}
$dbPeriods = CIBlockPropertyEnum::GetList(["SORT" => "ASC"], ["IBLOCK_ID" => $arResult['IBLOCK_ID'], "CODE" => $arResult['CODE_DEADLINE_PERIOD_PROPERTY']]);
while ($arPeriod = $dbPeriods->GetNext()) {
    $arResult['PERIODS'][] = $arPeriod;
}

$arResult['STATUS'] = $arResult['PROPERTIES']['STATUS']['VALUE_XML_ID'];
$arResult['USER_POSITION'] = \IPR\Position::GetUserPosition($arResult['PROPERTIES']['SOTRUDNIK']['VALUE']);
$arResult['COMP_COUNT'] = 0;
if(is_array($arResult['COMPETENTIES'])) $arResult['COMP_COUNT'] = count($arResult['COMPETENTIES']);

$arGroups = CUser::GetUserGroup($curUserId);
$groupHrId = \Bitrix\Main\Config\Option::get("ithive.ipr", "ipr_group");

if (!empty($groupHrId) && !empty($arGroups) && in_array($groupHrId, $arGroups)) {
    $arResult["USER_HR"] = true;
} else {
    $arResult["USER_HR"] = false;
}

if (!$arResult['CAN_EDIT']) {
    $arResult['ERROR'][] = array('MESSAGE' => GetMessage('CANT_EDIT'), 'TYPE' => 'FATAL');
}
$newActionsList = [];
$newActionsDeadline = [];
if ($_POST['action'] == "save" && $arResult['CAN_EDIT']) {
    global $CACHE_MANAGER;
    if (!CModule::IncludeModule('calendar')) return;
    $arReesult['REQUIREDS'] = [];
    $arFields['STATUS'][$arResult["PROPERTIES"]["STATUS"]["ID"]]["VALUE"] = $arResult["PROPERTIES"]["STATUS"]["VALUE_ENUM_ID"];
    if (isset($_POST['ipr']['PERIOD'])) {
        $arProperties[$arResult['CODE_DEADLINE_PERIOD_PROPERTY']] = $_POST['ipr']['PERIOD'];
    }
    if (isset($_POST['ipr']['FINISH_DATE'])) {
        $arProperties['FINISH_DATE'] = $_POST['ipr']['FINISH_DATE'];
    }
    if (isset($_POST['ipr']['manager']) && !empty($_POST['ipr']['manager'])) {

        $arProperties['CUR_MANAGER'] = $_POST['ipr']['manager'];
        $objectElementRights = new \CIBlockElementRights($arResult["IBLOCK_ID"], $arResult['ID']);
        $arRights = $objectElementRights->GetRights();
        $arRights['n0'] = ["GROUP_CODE" => "U" . $_POST['ipr']['manager'], "TASK_ID" => $objectElementRights->LetterToTask('W')];
        $objectElementRights->SetRights($arRights);
    }

    \IPR\Element::Update($arResult['ID'], $arFields, $arProperties);

    foreach ($_POST['comp'] as $comp_id => $arComp) {
        $arCompProperties = [];

        if (isset($arComp['COMP_TARGET'])) {
            $arCompProperties['COMP_TARGET']['VALUE'] = [
                'TYPE' => 'TEXT',
                'TEXT' => $arComp['COMP_TARGET']
            ];
        }
        if (strpos($comp_id, 'new-') !== false) {
            $newCompId = str_replace('new-', '', $comp_id);
            $newCompDateTo = (array_key_exists($newCompId, $_POST['compDateTo'])) ? $_POST['compDateTo'][$newCompId] : "";

            if (!empty($newCompId) && (int) $newCompId > 0) {
                $comp_id = \IPR\Element::CreateCompetency($arResult['ID'], $newCompId, $arCompProperties, false, $newCompDateTo);
            }
        } else {
            \IPR\Element::UpdateCompetency($comp_id, [], $arCompProperties);
        }

        $iprStatus = \IPR\Element::GetIPRStatusByCompId($comp_id);
        $iprOwner = \IPR\Element::GetIPROwnerByCompId($comp_id);

        // Events
        if (!empty($arComp['events']['selected']['n0'])) {
            foreach ($arComp['events']['selected']['n0'] as $arNewEvent) {
                $arNewEventProps = [];
                $arNewEventFields = [];

                $newEventId = $arNewEvent["EVENT_ID"];
                $arNewEventProps['ACT_ID'] = $newEventId;
                $arNewEventProps['TYPE'] = 'events';

                $arCalEvent = '';
                if (isset($arComp['event']['n0'][$newEventId]) && !empty($arComp['event']['n0'][$newEventId])) {
                    $arCalEvent = [];
                    $arNewEventProps['EVENT_ID'] = $arComp['event']['n0'][$newEventId];
                    $arCalEvent = CCalendarEvent::GetList(array(
                        'arFilter' => ['ID' => $arComp['event']['n0'][$newEventId]]
                    ));
                    $arNewEventProps['DATE_TO'] = $arCalEvent[0]['DATE_FROM'];
                }

                if ($arNewEvent["COMMENT"])
                    $arNewEventFields["PREVIEW_TEXT"] = $arNewEvent["COMMENT"];

                $eventResult = \IPR\Element::CreateAction($comp_id, $arNewEventFields, $arNewEventProps, false);
                $newActionsList["events"][] = $arNewEvent["EVENT_ID"];
                $newActionsDeadline["events"][$arNewEvent["EVENT_ID"]] = $arNewEventProps['DATE_TO'];

                if (!empty($eventResult) && (is_array($eventResult) || $eventResult > 0) && !empty($arComp['event']['n0'][$newEventId])) {
                    if ($iprStatus == "WORK" && \Bitrix\Main\Config\Option::get("ithive.ipr", "add_students_for_events") == "Y") {
                        $eventAttendeeList = \CCalendarEvent::GetById($arComp['event']['n0'][$newEventId]);
                        $isattendeesEntityList = false;
                        $arEventUsers = [];
                        foreach ($eventAttendeeList["attendeesEntityList"] as $attendeesEntityList) {
                            if ((int)$attendeesEntityList["id"] == (int)$iprOwner) {
                                $isattendeesEntityList = true;
                                break;
                            }
                            $arEventUsers['USERS'][] = $attendeesEntityList["id"];
                            $arEventUsers['USERS_CODE'][] = "U" . $attendeesEntityList["id"];
                        }
                        if (!$isattendeesEntityList) {
                            $arEventUsers['USERS'][] = $iprOwner;
                            $arEventUsers['USERS_CODE'][] = "U" . $iprOwner;

                            $params = [
                                "arFields" => [
                                    "ID" => $arComp['event']['n0'][$newEventId],
                                    "IS_MEETING" => 1,
                                    "SECTION_CAL_TYPE" => "user",
                                    "MEETING_STATUS" => "Y",
                                    "ATTENDEES_CODES" => $arEventUsers['USERS_CODE'],
                                    "ATTENDEES" => $arEventUsers['USERS'],
                                    "MEETING" => ["NOTIFY" => 1, "MEETING_CREATOR" => $arCalEvent[0]['OWNER_ID'], "HIDE_GUESTS" => 1]

                                ],
                                'sendInvitations' => false,
                            ];
                            $resEvent = \CCalendar::SaveEventEx($params);
                            if (isset($resEvent["id"]) && !empty($resEvent["id"])){
                                $resNewEventId = \CCalendarEvent::GetList(['arFilter' => ["OWNER_ID" => $arCalEvent[0]['OWNER_ID'], "PARENT_ID" => $resEvent["id"]]])[0]['ID'];

                                if (!empty($resNewEventId)){
                                    \CCalendarEvent::SetMeetingStatus([
                                        'userId' => $iprOwner,
                                        'eventId' => (int)$resNewEventId,
                                        'status' => "Y",
                                        'personalNotification' => true
                                    ]);
                                }
                            }
                        }
                    }
                }

                if (is_array($eventResult) && !empty($eventResult)) {
                    array_merge($arResult['REQUIREDS'], $eventResult);
                } elseif ($eventResult <= 0) {
                    $arResult['ERRORS'][]['MESSAGE'] = "Event was not created.";
                }
            }

            unset ($arComp['events']['selected']['n0']);
        }


        if (!empty($arComp['events']['selected'])) {
            foreach ($arComp['events']['selected'] as $event_id => $Event) {
                $arEventProps = [];
                $arEventFields = [];

                if (isset($arComp['event'][$event_id]) && !empty($arComp['event'][$event_id])) {
                    $arEventProps['EVENT_ID'] = $arComp['event'][$event_id];
                    $arCalEvent = CCalendarEvent::GetList([
                        'arFilter' => ['ID' => $arComp['event'][$event_id]],
                    ]);
                    $arEventProps['DATE_TO'] = $arCalEvent[0]['DATE_FROM'];
                }
                $arEventFields["PREVIEW_TEXT"] = ($Event["COMMENT"]) ? $Event["COMMENT"] : "";

                $eventResult = \IPR\Element::UpdateAction($event_id, $arEventFields, $arEventProps, $comp_id);

                if (is_array($eventResult) && !empty($eventResult)) {
                    array_merge($arResult['REQUIREDS'], $eventResult);
                }
            }

            foreach ($arComp['event'] as $event_id => $Event){

                if ($iprStatus == "WORK" && \Bitrix\Main\Config\Option::get("ithive.ipr", "add_students_for_events") == "Y" && $Event) {
                    $eventAttendeeList = \CCalendarEvent::GetById($Event);
                    $isattendeesEntityList = false;
                    $arEventUsers = [];
                    foreach ($eventAttendeeList["attendeesEntityList"] as $attendeesEntityList) {
                        if ((int)$attendeesEntityList["id"] == (int)$iprOwner) {
                            $isattendeesEntityList = true;
                            break;
                        }
                        $arEventUsers['USERS'][] = $attendeesEntityList["id"];
                        $arEventUsers['USERS_CODE'][] = "U" . $attendeesEntityList["id"];
                    }
                    if (!$isattendeesEntityList) {
                        $arEventUsers['USERS'][] = $iprOwner;
                        $arEventUsers['USERS_CODE'][] = "U" . $iprOwner;

                        if (isset($arCalEvent[0]['OWNER_ID']) && !empty($arCalEvent[0]['OWNER_ID'])) {
                            $params = [
                                "arFields" => [
                                    "ID" => $Event,
                                    "IS_MEETING" => 1,
                                    "SECTION_CAL_TYPE" => "user",
                                    "ATTENDEES_CODES" => $arEventUsers['USERS_CODE'],
                                    "ATTENDEES" => $arEventUsers['USERS'],
                                    "MEETING" => ["NOTIFY" => 1, "MEETING_CREATOR" => $arCalEvent[0]['OWNER_ID'], "HIDE_GUESTS" => 1]
                                ],
                                'sendInvitations' => false,
                            ];

                            $resEvent = \CCalendar::SaveEventEx($params);

                            if (isset($resEvent["id"]) && !empty($resEvent["id"])){
                                $resNewEventId = \CCalendarEvent::GetList(['arFilter' => ["OWNER_ID" => $arCalEvent[0]['OWNER_ID'], "PARENT_ID" => $resEvent["id"]]])[0]['ID'];

                                if (!empty($resNewEventId)){
                                    \CCalendarEvent::SetMeetingStatus([
                                        'userId' => $iprOwner,
                                        'eventId' => (int)$resNewEventId,
                                        'status' => "Y",
                                        'personalNotification' => true
                                    ]);
                                }
                            }
                        }
                    }
                }
            }
        }

        // Consultations
        if (!empty($arComp['expert']['selected']['n0'])) {
            foreach ($arComp['expert']['selected']['n0'] as $newExpert) {
                $arNewExpertProps = [];
                $arNewExpertFields = [];

                $arNewExpertProps['ACT_ID'] = $newExpert;
                $arNewExpertProps['TYPE'] = 'others';

                if (isset($arComp['consult'][$newExpert]['n0']) && !empty($arComp['consult'][$newExpert]['n0'])) {
                    foreach ($arComp['consult'][$newExpert]['n0'] as $consultKey => $newMeeting) {
                        $arNewExpertProps['DATE_TO'] = $newMeeting;
                        $arNewExpertFields["PREVIEW_TEXT"] = ($arComp['consult']['COMMENT']['n0'][$newExpert]) ? $arComp['consult']['COMMENT']['n0'][$newExpert] : "";

                        if ($iprStatus !== 'NEW' && $iprStatus !== 'SOGL') {
                            $params = [
                                'arFields' => [
                                    'CAL_TYPE' => 'user',
                                    'OWNER_ID' => $arResult['PROPERTIES']['SOTRUDNIK']['VALUE'],
                                    'NAME' => GetMessage('CALENDAR_EVENT_LANG_1') . $arResult['COMPETENTIES'][$comp_id]['PROPERTIES']['COMPETENCY']['DESCRIPTION'],
                                    'DATE_FROM' => $newMeeting,
                                    'DATE_TO' => $newMeeting,
                                    'IS_MEETING' => true,
                                    'MEETING_STATUS' => 'H',
                                    'MEETING_HOST' => $arResult['PROPERTIES']['SOTRUDNIK']['VALUE'],
                                    'ATTENDEES_CODES' => ['U' . $arResult['PROPERTIES']['SOTRUDNIK']['VALUE'], 'U' . $newExpert]
                                ],
                                'userId' => $arResult['PROPERTIES']['SOTRUDNIK']['VALUE']
                            ];

                            $params['arFields']['MEETING'] = array(
                                'HOST_NAME' => CCalendar::GetUserName($arResult['PROPERTIES']['SOTRUDNIK']['VALUE']),
                                'NOTIFY' => true,
                                'MEETING_CREATOR' => $arResult['PROPERTIES']['SOTRUDNIK']['VALUE']
                            );

                            $eventId = \CCalendarEvent::Edit($params);

                            $arNewExpertProps['EVENT_ID'] = $eventId;
                        }

                        $expertResult = \IPR\Element::CreateAction($comp_id, $arNewExpertFields, $arNewExpertProps);
                        $newActionsList["others"][] = $newExpert;
                        $newActionsDeadline["others"][$newExpert] =  $arNewExpertProps['DATE_TO'];

                        if (is_array($expertResult) && !empty($expertResult)) {
                            array_merge($arResult['REQUIREDS'], $expertResult);
                        } elseif ($expertResult <= 0) {
                            $arResult['ERRORS'][]['MESSAGE'] = "Meeting was not created.";
                        }
                    }
                } else {
                    if (isset($arComp['consult']['COMMENT']['n0'][$newExpert]) && !empty($arComp['consult']['COMMENT']['n0'][$newExpert])) {
                        $arNewExpertFields["PREVIEW_TEXT"] = $arComp['consult']['COMMENT']['n0'][$newExpert];
                    }
                    $expertResult = \IPR\Element::CreateAction($comp_id, $arNewExpertFields, $arNewExpertProps);
                    $newActionsList["others"][] = $newExpert;
                    $newActionsDeadline["others"][$newExpert] = $arNewExpertProps['DATE_TO'];

                    if (is_array($expertResult) && !empty($expertResult)) {
                        array_merge($arResult['REQUIREDS'], $expertResult);
                    } elseif ($expertResult <= 0) {
                        $arResult['ERRORS'][]['MESSAGE'] = "Meeting was not created.";
                    }
                }

                unset ($arComp['consult'][$newExpert]['n0']);

            }

            unset ($arComp['expert']['selected']['n0']);
            unset ($arComp['consult']['COMMENT']['n0']);
        }

        if (!empty($arComp['expert']['selected'])) {
            foreach ($arComp['expert']['selected'] as $expert_id) {
                $arNewExpertProps = [];
                $arNewExpertFields = [];

                $arNewExpertProps['ACT_ID'] = $expert_id;
                $arNewExpertProps['TYPE'] = 'others';

                if (isset($arComp['consult'][$expert_id]['n0']) && !empty($arComp['consult'][$expert_id]['n0'])) {
                    foreach ($arComp['consult'][$expert_id]['n0'] as $consultKey => $newMeeting) {
                        $arNewExpertProps['DATE_TO'] = $newMeeting;
                        $arNewExpertFields["PREVIEW_TEXT"] = ($arComp['consult']['COMMENT'][$expert_id]['n0'][$consultKey]) ? $arComp['consult']['COMMENT'][$expert_id]['n0'][$consultKey] : "";

                        if ($iprStatus !== 'NEW' && $iprStatus !== 'SOGL') {
                            $params = [
                                'arFields' => [
                                    'CAL_TYPE' => 'user',
                                    'OWNER_ID' => $arResult['PROPERTIES']['SOTRUDNIK']['VALUE'],
                                    'NAME' => GetMessage('CALENDAR_EVENT_LANG_1') . $arResult['COMPETENTIES'][$comp_id]['PROPERTIES']['COMPETENCY']['DESCRIPTION'],
                                    'DATE_FROM' => $newMeeting,
                                    'DATE_TO' => $newMeeting,
                                    'IS_MEETING' => true,
                                    'MEETING_STATUS' => 'H',
                                    'MEETING_HOST' => $arResult['PROPERTIES']['SOTRUDNIK']['VALUE'],
                                    'ATTENDEES_CODES' => ['U' . $arResult['PROPERTIES']['SOTRUDNIK']['VALUE'], 'U' . $expert_id]
                                ],
                                'userId' => $arResult['PROPERTIES']['SOTRUDNIK']['VALUE']
                            ];

//                            if (isset($_REQUEST['meeting_notify']) && $_REQUEST['meeting_notify'] === 'Y') {
                            $params['arFields']['MEETING'] = array(
                                'HOST_NAME' => CCalendar::GetUserName($arResult['PROPERTIES']['SOTRUDNIK']['VALUE']),
                                'NOTIFY' => true,
                                'MEETING_CREATOR' => $arResult['PROPERTIES']['SOTRUDNIK']['VALUE']
                            );
//                            }

                            $eventId = \CCalendarEvent::Edit($params);

                            $arNewExpertProps['EVENT_ID'] = $eventId;
                        }

                        $expertResult = \IPR\Element::CreateAction($comp_id, $arNewExpertFields, $arNewExpertProps, false);
                        if (is_array($expertResult) && !empty($expertResult)) {
                            array_merge($arResult['REQUIREDS'], $expertResult);
                        } elseif ($expertResult <= 0) {
                            $arResult['ERRORS'][]['MESSAGE'] = "Meeting was not created.";
                        }
                    }
                }

                unset ($arComp['consult'][$expert_id]['n0']);

                if (isset($arComp['consult'][$expert_id]) && !empty($arComp['consult'][$expert_id])) {
                    foreach ($arComp['consult'][$expert_id] as $meeting_id => $meeting_date) {
                        $arExpertProps = [];
                        $arExpertFields = [];

                        $arExpertProps['DATE_TO'] = $meeting_date;
                        $arExpertFields["PREVIEW_TEXT"] = ($arComp['consult']['COMMENT'][$meeting_id]) ? $arComp['consult']['COMMENT'][$meeting_id] : "";

                        $eventResult = \IPR\Element::UpdateAction($meeting_id, $arExpertFields, $arExpertProps, $comp_id);

                        if (is_array($eventResult) && !empty($eventResult))
                            array_merge($arReesult['REQUIREDS'], $eventResult);
                    }
                }

                if (isset($arComp['consult']['COMMENT']) && !empty($arComp['consult']['COMMENT'])) {
                    foreach ($arComp['consult']['COMMENT'] as $meeting_id => $comment) {
                        $arExpertFields = [];
                        $arExpertProps = [];

                        $arExpertFields["PREVIEW_TEXT"] = $comment;

                        $eventResult = \IPR\Element::UpdateAction($meeting_id, $arExpertFields, $arExpertProps, $comp_id);
                    }
                }
            }
        }

        if (isset($_REQUEST['meetingdel']) && count($_REQUEST['meetingdel']) > 0) {
            foreach ($_REQUEST['meetingdel'] as $meetingId) {
                \IPR\Element::DeleteAction($meetingId);
            }
        }

        // Books
        if (!empty($arComp['books']['selected']['n0'])) {
            foreach ($arComp['books']['selected']['n0'] as $keyBook => $newBook) {
                $arNewBookProps = [];
                $arNewBookFields = [];

                $arNewBookProps['ACT_ID'] = $newBook;
                $arNewBookProps['TYPE'] = 'library';

                if (isset($arComp['book']['n0'][$newBook]) && !empty($arComp['book']['n0'][$newBook]))
                    $arNewBookProps['DATE_TO'] = $arComp['book']['n0'][$newBook];
                $arNewBookFields["PREVIEW_TEXT"] = ($arComp['books']['COMMENT']['n0'][$keyBook]) ? $arComp['books']['COMMENT']['n0'][$keyBook] : "";

                $bookResult = \IPR\Element::CreateAction($comp_id, $arNewBookFields, $arNewBookProps);
                $newActionsList["library"][] = $newBook;
                $newActionsDeadline["library"][$newBook] = $arNewBookProps['DATE_TO'];

                if (is_array($bookResult) && !empty($bookResult)){
                    array_merge($arResult['REQUIREDS'], $bookResult);
                }
                elseif ($bookResult <= 0) {
                    $arResult['ERRORS'][]['MESSAGE'] = "Book was not created.";
                }

                unset ($arComp['book'][$newBook]['n0']);
            }

            unset ($arComp['books']['selected']['n0']);
            unset($arComp['books']['COMMENT']['n0']);
        }

        if (!empty($arComp['books']['selected'])) {
            foreach ($arComp['books']['selected'] as $book_id) {
                $arBookProps = [];
                $arBookFields = [];

                if (isset($arComp['book'][$book_id]) && !empty($arComp['book'][$book_id]))
                    $arBookProps['DATE_TO'] = $arComp['book'][$book_id];
                $arBookFields["PREVIEW_TEXT"] = ($arComp['books']['COMMENT'][$book_id]) ? $arComp['books']['COMMENT'][$book_id] : "";

                $eventResult = \IPR\Element::UpdateAction($book_id, $arBookFields, $arBookProps, $comp_id);

                if (is_array($eventResult) && !empty($eventResult))
                    array_merge($arReesult['REQUIREDS'], $eventResult);
            }
        }

        // Courses
        //get added test list from request
        if (is_array($arComp['test']) && is_array($arComp['tests']['selected'])) {
            $testsFromRequest = array_intersect_key($arComp['test'], $arComp['tests']['selected']);
            $biggestTestDate = "";

            if (!empty($testsFromRequest)) {
                foreach ($testsFromRequest as $testId => $dateTo) {
                    if (!empty($dateTo) && $dateTo > $biggestTestDate) $biggestTestDate = $dateTo;
                }
            }
        }

        if (!empty($arComp['courses']['selected']['n0'])) {
            foreach ($arComp['courses']['selected']['n0'] as $keyCourse => $newCourse) {
                $arNewCourseProps = [];
                $arNewCourseFields = [];

                $arNewCourseProps['ACT_ID'] = $newCourse;
                $arNewCourseProps['TYPE'] = 'course';

                if (!empty($biggestTestDate)) {
                    $arNewCourseProps['DATE_TO'] = $biggestTestDate;

                } elseif (isset($arComp['course']['n0'][$newCourse]) && !empty($arComp['course']['n0'][$newCourse])) {
                    $arNewCourseProps['DATE_TO'] = $arComp['course']['n0'][$newCourse];
                }

                $arNewCourseFields["PREVIEW_TEXT"] = ($arComp['courses']['COMMENT']['n0'][$keyCourse]) ? $arComp['courses']['COMMENT']['n0'][$keyCourse] : "";

                $courseResult = \IPR\Element::CreateAction($comp_id, $arNewCourseFields, $arNewCourseProps);
                $newActionsList["course"][] = $newCourse;
                $newActionsDeadline["course"][$newCourse] = $arNewCourseProps['DATE_TO'];

                if (is_array($courseResult) && !empty($courseResult)){
                    array_merge($arResult['REQUIREDS'], $courseResult);
                }
                elseif ($courseResult <= 0) {
                    $arResult['ERRORS'][]['MESSAGE'] = "course was not created.";
                }

                unset ($arComp['course'][$newCourse]['n0']);
            }

            unset ($arComp['courses']['selected']['n0']);
        }

        if (!empty($arComp['courses']['selected'])) {
            foreach ($arComp['courses']['selected'] as $courseId => $courseInIprId) {

                $arCoursesProps = [];
                $arCoursesFields = [];

                if (!empty($biggestTestDate)) {
                    $arCoursesProps['DATE_TO'] = $biggestTestDate;

                } elseif (isset($arComp['course'][$courseInIprId]) && !empty($arComp['course'][$courseInIprId])) {
                    $arCoursesProps['DATE_TO'] = $arComp['course'][$courseInIprId];
                }

                $arCoursesFields["PREVIEW_TEXT"] = ($arComp['courses']['COMMENT'][$courseInIprId]) ? $arComp['courses']['COMMENT'][$courseInIprId] : "";

                $courseResult = \IPR\Element::UpdateAction($courseInIprId, $arCoursesFields, $arCoursesProps, $comp_id);

                if (is_array($courseResult) && !empty($courseResult))
                    array_merge($arReesult['REQUIREDS'], $courseResult);
            }
        }

        // Tests
        $existingTests = array();
        $resCompTests = CIBlockElement::GetList(array(), array("IBLOCK_CODE" => "ipr_actions", "ACTIVE" => "Y", "PROPERTY_COMP" => $comp_id, "PROPERTY_TYPE_VALUE" => GetMessage('TYPE_TEST')), false, array(), array("ID", "PROPERTY_ACT_ID"));
        while ($actionTest = $resCompTests->fetch()) {
            $existingTests[$actionTest["PROPERTY_ACT_ID_VALUE"]] = $actionTest["ID"];
        }

        if (!empty($arComp['tests']['selected'])) {
            $testsFromRequest = array();
            foreach ($arComp['tests']['selected'] as $testId => $value) {
                if (array_key_exists($testId, $existingTests)) {
                    $arTestsProps['DATE_TO'] = $arComp['test'][$testId];
                    $testUpdate = \IPR\Element::UpdateAction($existingTests[$testId], array(), $arTestsProps, $comp_id);

                } else {
                    $arNewTestProps = [];

                    $arNewTestProps['ACT_ID'] = $testId;
                    $arNewTestProps['TYPE'] = 'test';
                    if (isset($arComp['test'][$testId]) && !empty($arComp['test'][$testId]))
                        $arNewTestProps['DATE_TO'] = $arComp['test'][$testId];

                    $testCreate = \IPR\Element::CreateAction($comp_id, array(), $arNewTestProps);
                }
                $testsFromRequest[] = $testId;
            }

            if (!empty($existingTests)) {
                foreach ($existingTests as $testId => $actionTestId) {
                    if (!in_array($testId, $testsFromRequest)) CIBlockElement::Delete($actionTestId);
                }
            }

        } else {
            foreach ($existingTests as $testId => $actionTestId) {
                CIBlockElement::Delete($actionTestId);
            }
        }

        // Development
        if (!empty($arComp['rmactions']['selected']['n0'])) {
            foreach ($arComp['rmactions']['selected']['n0'] as $keyRmAction => $newRmAction) {
                $arNewRmActionsProps = [];
                $arNewRmActionsFields = [];

                $arNewRmActionsProps['ACT_ID'] = $newRmAction;
                $arNewRmActionsProps['TYPE'] = 'rmactions';

                if (isset($arComp['rmaction']['n0'][$newRmAction]) && !empty($arComp['rmaction']['n0'][$newRmAction]))
                    $arNewRmActionsProps['DATE_TO'] = $arComp['rmaction']['n0'][$newRmAction];
                $arNewRmActionsFields["PREVIEW_TEXT"] = ($arComp['rmactions']['COMMENT']['n0'][$keyRmAction]) ? $arComp['rmactions']['COMMENT']['n0'][$keyRmAction] : "";

                $rmActionResult = \IPR\Element::CreateAction($comp_id, $arNewRmActionsFields, $arNewRmActionsProps);
                $newActionsList["rmactions"][] = $newRmAction;
                $newActionsDeadline["rmactions"][$newRmAction] = $arNewRmActionsProps['DATE_TO'];

                if (is_array($rmActionResult) && !empty($rmActionResult)){
                    array_merge($arResult['REQUIREDS'], $rmActionResult);
                }
                elseif ($rmActionResult <= 0)
                    $arResult['ERRORS'][]['MESSAGE'] = "course was not created.";

                unset ($arComp['rmaction'][$newRmAction]['n0']);
            }

            unset ($arComp['rmactions']['selected']['n0']);
        }

        if (!empty($arComp['rmactions']['selected'])) {
            foreach ($arComp['rmactions']['selected'] as $rmaction_id) {
                $arNewRmActionsProps = [];
                $arRmActionsFields = [];

                if (isset($arComp['rmaction'][$rmaction_id]) && !empty($arComp['rmaction'][$rmaction_id]))
                    $arNewRmActionsProps['DATE_TO'] = $arComp['rmaction'][$rmaction_id];
                $arRmActionsFields["PREVIEW_TEXT"] = ($arComp['rmactions']['COMMENT'][$rmaction_id]) ? $arComp['rmactions']['COMMENT'][$rmaction_id] : "";

                $rmActionResult = \IPR\Element::UpdateAction($rmaction_id, $arRmActionsFields, $arNewRmActionsProps, $comp_id);

                if (is_array($rmActionResult) && !empty($rmActionResult))
                    array_merge($arReesult['REQUIREDS'], $rmActionResult);
            }
        }

        // Tasks
        if (!empty($arComp['tasks']['selected']['n0'])) {
            foreach ($arComp['tasks']['selected']['n0'] as $keyTask => $newTask) {
                $arNewTaskProps = [];
                $arNewTaskFields = [];
                $task = new \Bitrix\Tasks\Item\Task($newTask);
                $task = $task->getData(["ID", "TITLE", "DEADLINE"]);
                $arNewTaskProps['ACT_ID'] = $newTask;
                $arNewTaskProps['TYPE'] = 'task';
                $arNewTaskProps['DATE_TO'] = $task["DEADLINE"];
                $arNewTaskFields["PREVIEW_TEXT"] = ($arComp['tasks']['COMMENT']['n0'][$keyTask]) ? $arComp['tasks']['COMMENT']['n0'][$keyTask] : "";

                $taskResult = \IPR\Element::CreateAction($comp_id, $arNewTaskFields, $arNewTaskProps);
                $newActionsList["task"][] = $newTask;
                $newActionsDeadline["task"][$newTask] = $arNewTaskProps['DATE_TO'];

                if (is_array($taskResult) && !empty($taskResult)) {
                    array_merge($arResult['REQUIREDS'], $taskResult);
                } elseif ($taskResult <= 0) {
                    $arResult['ERRORS'][]['MESSAGE'] = "Task was not created.";
                    if (!$task["DEADLINE"]) {
                        $arResult['ERROR'][] = [
                            'TYPE' => 'FATAL',
                            'MESSAGE' => GetMessage('TASK_DEADLINE_ERROR', ['#TASK_NAME#' => $task['TITLE'], '#TASK_ID#' => $task['ID']]),
                        ];
                    }
                }

                unset ($arComp['task'][$newTask]['n0']);
            }

            unset ($arComp['tasks']['selected']['n0']);
        }

        if (!empty($arComp['tasks']['selected'])) {
            foreach ($arComp['tasks']['selected'] as $task_id) {
                $task = new \Bitrix\Tasks\Item\Task($task_id);
                $task = $task->getData(["ID", "TITLE", "DEADLINE"]);

                $arTasksFields = [];
                $arTasksFields['DATE_TO'] = $task["DEADLINE"];

                $arTasksFields["PREVIEW_TEXT"] = ($arComp['tasks']['COMMENT'][$task_id]) ? $arComp['tasks']['COMMENT'][$task_id] : "";

                $taskResult = \IPR\Element::UpdateAction($task_id, $arTasksFields, [], $comp_id);

                if (is_array($taskResult) && !empty($taskResult))
                    array_merge($arReesult['REQUIREDS'], $taskResult);
            }
        }

        // Projects
        if (!empty($arComp['SE_PROJECT1']['ID'])) {
            $iblockActionsId = \CIBlock::GetList([], ["CODE" => 'ipr_actions'])->Fetch()['ID'];
            $typeId = \CIBlockPropertyEnum::GetList([], ['IBLOCK_ID' => $iblockActionsId, 'CODE' => 'TYPE', 'XML_ID' => "project"])->Fetch()['ID'];
            $dbProjects = \CIBlockElement::GetList([], ['IBLOCK_CODE' => 'ipr_actions', 'PROPERTY_TYPE' => $typeId, 'PROPERTY_COMP' => $comp_id]);
            while ($dbProject = $dbProjects->GetNextElement()) {
                $tempProject = $dbProject->GetFields();
                $tempProject['PROPERTIES'] = $dbProject->GetProperties();
                $haveProjectsID[$tempProject['ID']] = $tempProject['PROPERTIES']['ACT_ID']['VALUE'];
            }

            $newProjectsID = [];
            foreach ($arComp['SE_PROJECT1']['ID'] as $key => $newProject) {
                if (is_array($newProject)){
                    $haveProjectsID = [];
                    $newProjectsID[] = $newProject['ID'];
                    if (!in_array($newProject['ID'], $haveProjectsID)) {
                        $arNewProjectProps = [];
                        $arNewProjectFields = [];

                        $arNewProjectProps['ACT_ID'] = $newProject['ID'];
                        $arNewProjectProps['TYPE'] = 'project';
                        $arNewProjectProps['DATE_TO'] = '01.01.2010';
                        $arNewProjectFields["PREVIEW_TEXT"] = ($arComp['projects']['COMMENT']['n0'][$newProject['ID']]) ?: "";

                        $projectResult = \IPR\Element::CreateAction($comp_id, $arNewProjectFields, $arNewProjectProps);
                        if (!empty($projectResult)) {
                            $newActionsList["project"][] = $newProject['ID'];
                        }

                        if (is_array($projectResult) && !empty($projectResult)) {
                            array_merge($arResult['REQUIREDS'], $projectResult);
                        } elseif ($projectResult <= 0) {
                            $arResult['ERRORS'][]['MESSAGE'] = "Project was not created.";
                        }
                    }
                }
            }

            unset($arComp['projects']['COMMENT']['n0']);

            if (isset($arComp['projects']['COMMENT']) && !empty($arComp['projects']['COMMENT'])) {
                foreach ($arComp['projects']['COMMENT'] as $project_id => $projectComment) {
                    $arProjectFields = [];
                    $arProjectFields["PREVIEW_TEXT"] = ($projectComment) ?: "";

                    $projectResult = \IPR\Element::UpdateAction($project_id, $arProjectFields, [], $comp_id);
                }
            }

            foreach ($haveProjectsID as $key => $prID) {
                if (!in_array($prID, $newProjectsID)) {
                    \IPR\Element::DeleteAction($key);
                }
            }
        }
    }

    foreach ($_POST['COMP_DEL'] as $compId) {
        \IPR\Element::DeleteCompetency($compId);
    }

    foreach ($_POST['ACTIONDEL'] as $actionId) {
        echo $actionId . "-";
        \IPR\Element::DeleteAction($actionId);
    }

    if (!empty($newActionsList)) {
        $iprData = [
            "ID" => $arResult["ID"],
            "USER" => $arResult["PROPERTIES"]["SOTRUDNIK"]["VALUE"],
            "MANAGER" => $_POST['ipr']['manager'],
            "TYPE_IPR" => $arResult["PROPERTIES"]["TYPE"]["VALUE"]
        ];

        \IPR\API\IprAction\Provider\Notification::sendNotifyAfterAddActionsToIpr($iprData, $newActionsList, $newActionsDeadline);
    }
}

$arResult["DEVELOPMENT_TEMPLATES"] = IprTemplate::getList([], ["NAME"]);

$arResult["IS_IFRAME"] = (isset($_GET["IFRAME"]) && $_GET["IFRAME"] == "Y");

//region ger competencies icons
$arEnumsEvalManagerTypes = [];
$resPropertyEnums = CIBlockPropertyEnum::GetList(
    [],
    ["IBLOCK_ID" => $this->iblockEvalCompetence, "CODE" => "RUK_POINT"]
);
while ($enum = $resPropertyEnums->fetch()) {
    $arEnumsEvalManagerTypes[$enum["XML_ID"]] = $enum["ID"];
}


$arCompetenciesIds = [];
foreach ($arResult["COMPETENTIES"] as $arCompetency) {
    $arCompetenciesIds[] = $arCompetency["PROPERTIES"]["COMPETENCY"]["VALUE"];
}
if (!empty($arCompetenciesIds)) {

    $arEnumsActionProgramTypes = [];
    $resEnumsActionProgramTypes = CIBlockPropertyEnum::GetList(
        [],
        ["IBLOCK_ID" => Option::get("ithive.ipr", "ipr_iblock_actions_in_ipr"), "CODE" => "TYPE"]
    );
    while ($enum = $resEnumsActionProgramTypes->fetch()) {
        $arEnumsActionProgramTypes[$enum["XML_ID"]] = $enum["ID"];
    }

    $propertyCompetenceColorEnums = [];
    $resPropertyEnums = CIBlockPropertyEnum::GetList(
        [],
        ["IBLOCK_ID" => Option::get("ithive.ipr", "ipr_iblock_competenties"), "CODE" => "ICON_COLOR"]
    );
    while ($enum = $resPropertyEnums->fetch()) {
        $propertyCompetenceColorEnums[$enum["ID"]] = $enum;
    }

    $books = [];
    $resBooks = ElementTable::getList(
        [
            'select' => ['ID', 'NAME'],
            'filter' => ['=IBLOCK_ID' => Book::getIblockId()]
        ]
    );
    while ($arRes = $resBooks->fetch()) {
        $books[$arRes['ID']] = $arRes['NAME'];
    }

    $arCompetencies = [];
    $resCompetencies = CIBlockElement::GetList(
        [],
        ["IBLOCK_ID" => Option::get("ithive.ipr", "ipr_iblock_competenties"), "ID" => $arCompetenciesIds],
        false,
        false,
        ["IBLOCK_ID", "ID", "NAME", "PROPERTY_ICON_CODE", "PROPERTY_ICON_COLOR"]
    );
    while ($competence = $resCompetencies->fetch()) {
        $arCompetencies[$competence["ID"]] = $competence;
    }

    $arProgramCompetenciesIds = [];
    foreach ($arResult["COMPETENTIES"] as $key => &$arCompetency) {
        $arProgramCompetenciesIds[] = $key;
        $iconId = $arCompetencies[$arCompetency["PROPERTIES"]["COMPETENCY"]["VALUE"]]["PROPERTY_ICON_COLOR_ENUM_ID"];
        $colors = explode('-', $propertyCompetenceColorEnums[$iconId]["XML_ID"]);
        $arCompetency["ICON_COLOR_1"] = $colors[0];
        $arCompetency["ICON_COLOR_2"] = $colors[1];
        $arCompetency["STATUS"] = "NOT_COMPLETED";
        $arCompetency["ICON_CODE"] = $arCompetencies[$arCompetency["PROPERTIES"]["COMPETENCY"]["VALUE"]]["PROPERTY_ICON_CODE_VALUE"];

        $shortName = '';
        $pattern = '#[' . Loc::getMessage("INFO_COMPETENCIES_REG") . ']+#'.BX_UTF_PCRE_MODIFIER;
        if (preg_match_all($pattern, $arCompetencies[$arCompetency["PROPERTIES"]["COMPETENCY"]["VALUE"]]["NAME"] ?: $arCompetency['NAME'], $m)) {
            foreach ($m[0] as $word) {
                $shortName .= mb_strtoupper(mb_substr($word, 0, 1));
            }
        }
        $arCompetency["SHORT_NAME"] = mb_substr($shortName, 0, 2);

        if (
            isset($arCompetency['ACTIONS']['library'])
            && is_array($arCompetency['ACTIONS']['library'])
            && count($arCompetency['ACTIONS']['library']) > 0
        ) {
            foreach ($arCompetency['ACTIONS']['library'] as $key2 => $library) {
                if (isset($library['PROPERTIES']['ACT_ID']['VALUE']) && $library['PROPERTIES']['ACT_ID']['VALUE']) {
                    $arCompetency['ACTIONS']['library'][$key2]['PROPERTIES']['ACT_ID']['BOOK_NAME'] = $books[$library['PROPERTIES']['ACT_ID']['VALUE']];
                } else {
                    $arCompetency['ACTIONS']['library'][$key2]['PROPERTIES']['ACT_ID']['BOOK_NAME'] = '';
                }
            }
        }

    }

    //region init status competencies
    $resActionsForCompetencies = \CIBlockElement::GetList(
        ["PROPERTY_COMP" => "ASC"],
        ["IBLOCK_ID" => Option::get("ithive.ipr", "ipr_iblock_actions_in_ipr"), "PROPERTY_COMP" => $arProgramCompetenciesIds],
        false,
        false,
        ["IBLOCK_ID", "ID", "NAME", "PROPERTY_DATE_CLOSED", "PROPERTY_TYPE", "PROPERTY_COMP", "PROPERTY_ACT_ID"]
    );

    $arCompetenciesActionsStat = [];
    $onlyTests = true;
    while ($action = $resActionsForCompetencies->fetch()) {

        if ($action["PROPERTY_TYPE_ENUM_ID"] != $arEnumsActionProgramTypes["project"]
            && $action["PROPERTY_TYPE_ENUM_ID"] != $arEnumsActionProgramTypes["test"]
            && $action["PROPERTY_TYPE_ENUM_ID"] != $arEnumsActionProgramTypes["task"]) {
            $arCompetenciesActionsStat[$action["PROPERTY_COMP_VALUE"]][$action["ID"]] = $action["PROPERTY_DATE_CLOSED_VALUE"];
        } elseif ($action["PROPERTY_TYPE_ENUM_ID"] == $arEnumsActionProgramTypes["task"]) {
            $resTask = CTasks::GetList(
                [],
                ["ID" => $action["PROPERTY_ACT_ID_VALUE"]],
                ["ID", "TITLE", "CLOSED_DATE"]
            );

            if (!empty($task = $resTask->fetch())) {
                $arCompetenciesActionsStat[$action["PROPERTY_COMP_VALUE"]][$action["ID"]] = $task["CLOSED_DATE"];
            }
        }

        if ($onlyTests
            && $action["PROPERTY_TYPE_ENUM_ID"] != $arEnumsActionProgramTypes["test"]
            && $action["PROPERTY_TYPE_ENUM_ID"] != $arEnumsActionProgramTypes["course"]) {
            $onlyTests = false;
        }
    }

    $checkCompIds = [];

    foreach ($arCompetenciesActionsStat as $compId => $arStat) {
        $countActions = 0;
        $countCompletedActions = 0;
        foreach ($arStat as $actId => $dateClosed) {
            $countActions++;
            if (!empty($dateClosed)) {
                $countCompletedActions++;
            }
        }

        if ($onlyTests && $countActions == $countCompletedActions) {
            $arResult["COMPETENTIES"][$compId]["STATUS"] = "COMPLETED_AND_EVALUATED";
            if (!in_array($arResult["COMPETENTIES"][$compId]["PROPERTIES"]["COMPETENCY"]["VALUE"], $checkCompIds)) {
                $checkCompIds[] = $arResult["COMPETENTIES"][$compId]["PROPERTIES"]["COMPETENCY"]["VALUE"];
            }
        } elseif ($countActions == $countCompletedActions && \IPR\Element::isManagerAssessment($compId, $arEnumsEvalManagerTypes)) {
            if (!in_array($arResult["COMPETENTIES"][$compId]["PROPERTIES"]["COMPETENCY"]["VALUE"], $checkCompIds)) {
                $checkCompIds[] = $arResult["COMPETENTIES"][$compId]["PROPERTIES"]["COMPETENCY"]["VALUE"];
            }
            $arResult["COMPETENTIES"][$compId]["STATUS"] = "COMPLETED_AND_EVALUATED";
        } elseif ($countActions == $countCompletedActions) {
            $arResult["COMPETENTIES"][$compId]["STATUS"] = "COMPLETED";
        }
    }

    if (count($checkCompIds) > 0) {
        $compUpdate = false;
        $userRes = UserTable::getList([
            'select' => ['ID', 'UF_COMPETENTIES'],
            'filter' => ['ID' => $arResult['PROPERTIES']['SOTRUDNIK']['VALUE']]
        ]);
        if ($user = $userRes->fetch()) {
            foreach ($checkCompIds as $value) {
                if (!in_array($value, $user['UF_COMPETENTIES'])) {
                    $compUpdate = true;
                    $user['UF_COMPETENTIES'][] = $value;
                }
            }

            if ($compUpdate) {
                $userObj = new \CUser;
                $userObj->Update($user['ID'], ['UF_COMPETENTIES' => $user['UF_COMPETENTIES']]);
            }
        }
    }
    //end region
}
//end region

//region init brands icon fontawesome 6
$arResult['FONTAWESOME_BRAND_ICONS'] = Ipr\Helpers\FontAwesome::getBrandsIconList();
//end region

//region init permission for edit deadline dates for actions
$arResult["CAN_EDIT_ACTION_DEADLINE_DATE"] = "N";
if ($arResult["STATUS"] === "NEW" || $arResult["STATUS"] === "WORK") {
    $arResult["CAN_EDIT_ACTION_DEADLINE_DATE"] = "Y";
} elseif ($arResult["STATUS"] === "SOGL") {
    if (
        $curUserId === $arResult['PROPERTIES']['CUR_MANAGER']['VALUE'] ||
        $USER->IsAdmin() ||
        in_array(Option::get("ithive.ipr", "ipr_group"), $arCurrentUserGroups)
    ) {
        $arResult["CAN_EDIT_ACTION_DEADLINE_DATE"] = "Y";
    }
}
//end region

//region initialization next development template
$arResult["NEXT_DEVELOPMENT_TEMPLATE_TEXT"] = '';
if(!empty($arResult["PROPERTIES"]["NEXT_TEMPLATE_DEVELOPMENT"]["VALUE"])){
    $arCurNextTemplate = $arResult["DEVELOPMENT_TEMPLATES"][$arResult["PROPERTIES"]["NEXT_TEMPLATE_DEVELOPMENT"]["VALUE"]];
    $arResult["NEXT_DEVELOPMENT_TEMPLATE_TEXT"] = $arCurNextTemplate["NAME"];

    $valuesPeriodsResult = [];
    $propertyIprDeadline = CIBlockPropertyEnum::GetList(
        ["ID" => "ASC"],
        [
            "IBLOCK_ID" => Option::get("ithive.ipr", "ipr_iblock_ipr"),
            "CODE" => ["PERIOD", "PERIOD_PIS"]
        ]
    );
    while ($value = $propertyIprDeadline->fetch()) {
        $valuesPeriodsResult[$value["ID"]] = $value;
    }

    if (!empty($arResult["PROPERTIES"]["NEXT_PROGRAM_DATE"]["VALUE"])) {
        $arResult["NEXT_DEVELOPMENT_TEMPLATE_TEXT"] .= "<br> (" . $valuesPeriodsResult[$arResult["PROPERTIES"]["NEXT_PROGRAM_DATE"]["VALUE"]]["VALUE"] . ")";
    } else {
        $arResult["NEXT_DEVELOPMENT_TEMPLATE_TEXT"] .= "<br> (" . $valuesPeriodsResult[$arCurNextTemplate["PROPERTY_DEADLINE_VALUE"]]["VALUE"] . ")";
    }
}
//end region

$this->setFrameMode(false);

if ($arResult["IS_IFRAME"]) {
    \IPR\Element::ShowIPRInFrame($this);
} elseif ($_POST['action'] == "save") {
    header('Location: ' . (isset($_SERVER['HTTPS']) ? 'https://' : 'http://') . $_SERVER['HTTP_HOST'] . '/company/personal/user/' . $arResult['PROPERTIES']['SOTRUDNIK']['VALUE'] . '/ipr/show/' . $arResult['ID'] . '/');
} else {
    $this->IncludeComponentTemplate();
}

?>