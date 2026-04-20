<?php

namespace IPR\API\IprAction;

use Bitrix\Main\Application;
use Bitrix\Main\Config\Option;
use Bitrix\Main\Loader;
use Bitrix\Main\UserTable;
use IPR\API\IprAction\Provider\Notification;
use \IPR\Book;

/**
 * class for entities infoblock "ipr_type_actions"
 */
class IprAction
{
    /**
     * send notifications and emails agent
     *
     * @return string
     * @throws \Bitrix\Main\LoaderException
     */
    public static function warningNotices(): string
    {
        $typesEnumList = IprAction::getActionsEnumsTypes();
        $arUsersForNotify = [];
        $arUsersForNotifyIds = [];
        $siteHost = Application::getInstance()->getContext()->getRequest()->getHttpHost();

        if (Option::get('ithive.ipr', 'im_use_general_template_for_all_types') === 'Y') {

            $generalTimeInterval = Option::get('ithive.ipr', 'count_days_before_deadline_date_notify');
            $generalTemplate = Option::get('ithive.ipr', 'im_before_deadline');
            $actionsDataList = self::getActionsDataForTypeByInterval("all_types", $generalTimeInterval);

            if (!empty($actionsDataList)) {
                foreach ($actionsDataList as $actionData) {
                    $arUsersForNotifyIds[] = $actionData["IPR_DATA"]["PROPERTY_SOTRUDNIK_VALUE"];
                    $arUsersForNotifyIds[] = $actionData["IPR_DATA"]["PROPERTY_CUR_MANAGER_VALUE"];
                }
                if (empty($arUsersForNotifyIds)) return "\IPR\API\IprAction\IprAction::warningNotices();";

                $arUsersForNotifyIds = array_unique($arUsersForNotifyIds);
                $resUsersForNotify = UserTable::getList([
                    "select" => ["ID", "NAME", "LAST_NAME", "EMAIL"],
                    "filter" => ["ID" => $arUsersForNotifyIds]
                ]);
                while ($user = $resUsersForNotify->fetch()) {
                    $arUsersForNotify[$user["ID"]] = $user;
                }

                foreach ($actionsDataList as $actionData) {
                    $arTagValues = [
                        "#name#" => $typesEnumList[$actionData["PROPERTY_TYPE_ENUM_ID"]]["VALUE"] . ": " . $actionData["DETAIL_ACTION_INFO"]["NAME"],
                        "#deadline#" => $actionData["PROPERTY_DATE_TO_VALUE"],
                        "#daysdeadline#" => $generalTimeInterval,
                        "#typeipr#" => $actionData["IPR_DATA"]["PROPERTY_TYPE_VALUE"],
                        "#link#" => "<a href='{$siteHost}/company/personal/user/{$actionData["IPR_DATA"]["PROPERTY_SOTRUDNIK_VALUE"]}/ipr/show/{$actionData["IPR_DATA"]["ID"]}/'></a>",
                    ];

                    $textMessage = Notification::generateTextForNotification($arTagValues, $generalTemplate);

                    Notification::sendDeadlineApproachNotification(
                        [
                            $arUsersForNotify[$actionData["IPR_DATA"]["PROPERTY_SOTRUDNIK_VALUE"]],
                            $arUsersForNotify[$actionData["IPR_DATA"]["PROPERTY_CUR_MANAGER_VALUE"]],
                        ],
                        $textMessage
                    );
                    Notification::sendDeadlineApproachEmailNotification(
                        [
                            $arUsersForNotify[$actionData["IPR_DATA"]["PROPERTY_SOTRUDNIK_VALUE"]],
                            $arUsersForNotify[$actionData["IPR_DATA"]["PROPERTY_CUR_MANAGER_VALUE"]],
                        ],
                        $textMessage
                    );
                }
            }
        } else {
            $actionsTypes = self::getActionsTypesElements();
            $resUsersForNotify = UserTable::getList([
                "select" => ["ID", "NAME", "LAST_NAME", "EMAIL"],
                "filter" => ["ACTIVE" => "Y"]
            ]);
            while ($user = $resUsersForNotify->fetch()) {
                $arUsersForNotify[$user["ID"]] = $user;
            }

            foreach ($actionsTypes as $actionsType) {
                if (!empty($actionsType["PROPERTY_SEND_VALUE"])) {
                    $actionsDataList = self::getActionsDataForTypeByInterval(
                        $actionsType["PROPERTY_TEMPLATE_CODE_VALUE"],
                        $actionsType["PROPERTY_DAYS_VALUE"]
                    );

                    foreach ($actionsDataList as $actionData) {
                        $arTagValues = [
                            "#name#" => $typesEnumList[$actionData["PROPERTY_TYPE_ENUM_ID"]]["VALUE"] . ": " . $actionData["DETAIL_ACTION_INFO"]["NAME"],
                            "#deadline#" => $actionData["PROPERTY_DATE_TO_VALUE"],
                            "#daysdeadline#" => $actionsType["PROPERTY_DAYS_VALUE"],
                            "#typeipr#" => $actionData["IPR_DATA"]["PROPERTY_TYPE_VALUE"],
                            "#link#" => "<a href='{$siteHost}/company/personal/user/{$actionData["IPR_DATA"]["PROPERTY_SOTRUDNIK_VALUE"]}/ipr/show/{$actionData["IPR_DATA"]["ID"]}/'></a>",
                        ];

                        $textMessage = Notification::generateTextForNotification($arTagValues, $actionsType["PROPERTY_TMP_VALUE"]);
                        Notification::sendDeadlineApproachNotification(
                            [
                                $arUsersForNotify[$actionData["IPR_DATA"]["PROPERTY_SOTRUDNIK_VALUE"]],
                                $arUsersForNotify[$actionData["IPR_DATA"]["PROPERTY_CUR_MANAGER_VALUE"]],
                            ],
                            $textMessage
                        );
                        Notification::sendDeadlineApproachEmailNotification(
                            [
                                $arUsersForNotify[$actionData["IPR_DATA"]["PROPERTY_SOTRUDNIK_VALUE"]],
                                $arUsersForNotify[$actionData["IPR_DATA"]["PROPERTY_CUR_MANAGER_VALUE"]],
                            ],
                            $textMessage
                        );
                    }
                }
            }
        }

        return "\IPR\API\IprAction\IprAction::warningNotices();";
    }

    /**
     * check if is work day
     *
     * @return bool
     * @throws \Bitrix\Main\LoaderException
     * @throws \Bitrix\Main\ObjectException
     */
    public static function isWorkDay(): bool
    {
        Loader::includeModule("intranet");

        $curDateTime = new \Bitrix\Main\Type\DateTime();

        //region check today is week holidays
        $curDay = strtoupper(substr($curDateTime->format("D"), 0, 2));
        $daysOff = Option::get('calendar', 'week_holidays');
        if (!empty($daysOff)) {
            $daysOff = explode('|', $daysOff);
            foreach ($daysOff as $dayCode) {
                if ($dayCode === $curDay) {
                    return false;
                }
            }
        }
        //endregion

        //region check today is holidays
        $holidays = explode(',', Option::get('calendar', 'year_holidays'));
        $dateToday = $curDateTime->format("d.m");

        foreach ($holidays as $holiday) {
            $holiday = new \Bitrix\Main\Type\DateTime($holiday, "d.m");
            $holiday = $holiday->format("d.m");

            if ($holiday === $dateToday) {
                return false;
            }
        }
        //endregion

        return true;
    }

    /**
     * get list of type actions
     *
     * @return array
     *
     * format:
        [
            13831 =>
            [
                'ID' => 13831,
                'IBLOCK_ID' => 249,
                'PROPERTY_TEMPLATE_CODE_VALUE' => 'events',
                'PROPERTY_TEMPLATE_CODE_VALUE_ID' => '13831:1675',
                ...
            ]
        ]
     *
     * @throws \Bitrix\Main\LoaderException
     */
    public static function getActionsTypesElements(): array
    {
        Loader::includeModule("iblock");

        $actionsTypesList = [];

        $resActionsTypes = \CIBlockElement::GetList(
            [],
            ["IBLOCK_CODE" => "ipr_type_actions"],
            false,
            false,
            ["ID", "IBLOCK_ID", "PROPERTY_SEND", "PROPERTY_DAYS", "PROPERTY_TMP", "PROPERTY_TEMPLATE_CODE"]
        );
        while ($actionType = $resActionsTypes->fetch()) {
            $actionsTypesList[$actionType["ID"]] = $actionType;
        }

        return $actionsTypesList;
    }

    /**
     * get list of property enum values of actions in IPR
     * @return array
     *
     * format:
        [
            13409 =>
            [
                'ID' => 13409,
                'PROPERTY_ID' => 1657,
                'PROPERTY_CODE' => 'TYPE'
                ...
            ]
        ]
     */
    public static function getActionsEnumsTypes(): array
    {
        $typesEnumList = [];

        $iblockActionIprId = Option::get("ithive.ipr", "ipr_iblock_actions_in_ipr");
        $typesEnum = \CIBlockPropertyEnum::GetList([], ["IBLOCK_ID" => $iblockActionIprId]);

        while ($typeEnum = $typesEnum->fetch()) {
            $typesEnumList[$typeEnum["ID"]] = $typeEnum;
        }

        return $typesEnumList;
    }

    /**
     * get list of actions in IPR by interval
     *
     * @param $typeCode
     * @param $timeInterval
     * @return array
     *
     * format:
        [
            20542 =>
            [
                'ID' => 20542,
                'NAME' => 'Name',
                'IPR_DATA' => [],
                'DETAIL_ACTION_INFO' => []
                ...
            ]
        ]
     *
     * @throws \Bitrix\Main\LoaderException
     * @throws \LearnException
     */
    public static function getActionsDataForTypeByInterval($typeCode, $timeInterval): array
    {
        $actionsDataList = [];

        if (!Loader::includeModule("iblock") ||
            !Loader::includeModule("learning") ||
            !Loader::includeModule("tasks") ||
            !Loader::includeModule("socialnetwork")
        ) {
            return $actionsDataList;
        }

        $iblockActionIprId = Option::get("ithive.ipr", "ipr_iblock_actions_in_ipr");

        $neededDateTime = new \Bitrix\Main\Type\DateTime();
        $neededDateTime = $neededDateTime->add("+ " . $timeInterval . " days");

        $iblockActionsIpr = Option::get("ithive.ipr", "ipr_iblock_actions_in_ipr");

        $iprIdList = [];
        $iprList = [];
        $actionsResource = [];

        $arFilterActions = [
            "IBLOCK_ID" => $iblockActionsIpr,
            ">=PROPERTY_DATE_TO" => $neededDateTime->format('Y-m-d 00:00:00'),
            "<=PROPERTY_DATE_TO" => $neededDateTime->format('Y-m-d 23:59:59'),
            "PROPERTY_DATE_CLOSED" => false,
        ];

        $typesEnum = \CIBlockPropertyEnum::GetList([], ["IBLOCK_ID" => $iblockActionIprId]);
        $typeEventsEnumId = \CIBlockPropertyEnum::GetList([], ["IBLOCK_ID" => $iblockActionIprId, "XML_ID" => "events"])->fetch()["ID"];

        $typesEnumList = [];
        while ($typeEnum = $typesEnum->fetch()) {
            $typesEnumList[$typeEnum["ID"]] = $typeEnum;
        }

        if ($typeCode !== "all_types") {
            foreach ($typesEnumList as $type) {
                if ($type["XML_ID"] === $typeCode) {
                    $arFilterActions["PROPERTY_TYPE"] = $type["ID"];
                }
            }
        }

        $resActions = \CIBlockElement::GetList(
            [],
            $arFilterActions,
            false,
            false,
            ["ID", "NAME", "PROPERTY_DATE_TO", "PROPERTY_COMP", "PROPERTY_TYPE", "PROPERTY_ACT_ID", "PROPERTY_EVENT_ID"]
        );

        $iprCompetenciesIdList = [];
        while ($action = $resActions->fetch()) {
            $actionsDataList[$action["ID"]] = $action;
            $iprCompetenciesIdList[$action["ID"]] = $action["PROPERTY_COMP_VALUE"];
            if (!empty($action["PROPERTY_EVENT_ID_VALUE"])) {
                $actionsResource[$action["PROPERTY_TYPE_ENUM_ID"]][] = $action["PROPERTY_EVENT_ID_VALUE"];
            } else {
                $actionsResource[$action["PROPERTY_TYPE_ENUM_ID"]][] = $action["PROPERTY_ACT_ID_VALUE"];
            }

        }

        if (!empty($iprCompetenciesIdList)) {
            $resIprCompetencies = \CIBlockElement::GetList(
                [],
                [
                    "IBLOCK_ID" => Option::get("ithive.ipr", "ipr_iblock_competenties_in_ipr"),
                    "ID" => $iprCompetenciesIdList
                ],
                false,
                false,
                ["ID", "PROPERTY_IPR"]
            );

            while ($iprCompetence = $resIprCompetencies->fetch()) {
                $iprIdList[$iprCompetence["ID"]] = $iprCompetence["PROPERTY_IPR_VALUE"];
            }

            if (!empty($iprIdList)) {
                $resIprData = \CIBlockElement::GetList(
                    [],
                    [
                        "IBLOCK_ID" => Option::get("ithive.ipr", "ipr_iblock_ipr"),
                        "ID" => $iprIdList
                    ],
                    false,
                    false,
                    ["ID", "PROPERTY_TYPE", "PROPERTY_SOTRUDNIK", "PROPERTY_CUR_MANAGER"]
                );

                while ($ipr = $resIprData->fetch()) {
                    $iprList[$ipr["ID"]] = $ipr;
                }

                $actionsDetailData = self::getActionsData($actionsResource, $typesEnumList);

                foreach ($actionsDataList as $actionId => $actionData) {
                    $actionsDataList[$actionId]["IPR_DATA"] = $iprList[$iprIdList[$actionData["PROPERTY_COMP_VALUE"]]];
                    if ($actionData["PROPERTY_TYPE_ENUM_ID"] === $typeEventsEnumId) {
                        $actionsDataList[$actionId]["DETAIL_ACTION_INFO"] = $actionsDetailData[$actionData["PROPERTY_TYPE_ENUM_ID"]][$actionData["PROPERTY_EVENT_ID_VALUE"]];
                    } else {
                        $actionsDataList[$actionId]["DETAIL_ACTION_INFO"] = $actionsDetailData[$actionData["PROPERTY_TYPE_ENUM_ID"]][$actionData["PROPERTY_ACT_ID_VALUE"]];
                    }
                }

            }
        }

        return $actionsDataList;
    }

    /**
     * get list of actions
     *
     * @param array $actionsResource
     * @param $typesAction
     * @return array
     *
     * format:
        [
            190376 =>
            [
                19 =>
                [
                    'ID' => 19,
                    'TITLE' => 'Title',
                    'NAME' => 'Name',
                    ...
                ]
            ]
        ]
     *
     * @throws \LearnException
     */
    public static function getActionsData(array $actionsResource, $typesAction)
    {
        $actionsDetailData = [];

        foreach ($actionsResource as $actionTypeId => $actionResourceId) {
            if ($typesAction[$actionTypeId]["XML_ID"] === "course") {
                $resCourses = \CLearnLesson::GetList(
                    [],
                    ["COURSE_ID" => $actionResourceId],
                    ["LESSON_ID", "COURSE_ID", "NAME"]
                );
                while ($course = $resCourses->fetch()) {
                    $course["ID"] = $course["COURSE_ID"];
                    $actionsDetailData[$actionTypeId][$course["COURSE_ID"]] = $course;
                }
            }

            if ($typesAction[$actionTypeId]["XML_ID"] === "test") {
                $resTests = \CTest::GetList([], ["ID" => $actionResourceId]);
                while ($test = $resTests->fetch()) {
                    $actionsDetailData[$actionTypeId][$test["ID"]] = $test;
                }
            }

            if ($typesAction[$actionTypeId]["XML_ID"] === "task") {
                $resTasks = \CTasks::GetList([], ["ID" => $actionResourceId]);
                while ($task = $resTasks->fetch()) {
                    $task["NAME"] = $task["TITLE"];
                    $actionsDetailData[$actionTypeId][$task["ID"]] = $task;
                }
            }

            if ($typesAction[$actionTypeId]["XML_ID"] === "project") {
                $resProjects = \CSocNetGroup::GetList([], ["ID" => $actionResourceId]);
                while ($project = $resProjects->fetch()) {
                    $actionsDetailData[$actionTypeId][$project["ID"]] = $project;
                }
            }

            if ($typesAction[$actionTypeId]["XML_ID"] === "rmactions") {
                if ((int)Option::get("ithive.ipr", "ipr_iblock_works_development") > 0) {
                    $resRmactions = \CIBlockElement::GetList(
                        [],
                        [
                            "IBLOCK_ID" => Option::get("ithive.ipr", "ipr_iblock_works_development"),
                            "ID" => $actionResourceId
                        ],
                        false,
                        false,
                        ["IBLOCK_ID", "IBLOCK_CODE", "ID", "NAME"]
                    );
                    while ($rmaction = $resRmactions->fetch()) {
                        $actionsDetailData[$actionTypeId][$rmaction["ID"]] = $rmaction;
                    }
                }
            }

            if ($typesAction[$actionTypeId]["XML_ID"] === "library") {
                if (Book::getIblockId() > 0) {
                    $resBooks = \CIBlockElement::GetList(
                        [],
                        [
                            "IBLOCK_ID" => Book::getIblockId(),
                            "ID" => $actionResourceId
                        ],
                        false,
                        false,
                        ["IBLOCK_ID", "IBLOCK_CODE", "ID", "NAME"]
                    );
                    while ($book = $resBooks->fetch()) {
                        $actionsDetailData[$actionTypeId][$book["ID"]] = $book;
                    }
                }
            }

            if ($typesAction[$actionTypeId]["XML_ID"] === "events") {
                $resEvents = \CIBlockElement::GetList(
                    [],
                    [
                        "IBLOCK_ID" => Option::get("ithive.ipr", "ipr_iblock_activity"),
                        "ID" => $actionResourceId
                    ],
                    false,
                    false,
                    ["IBLOCK_ID", "IBLOCK_CODE", "ID", "NAME"]
                );
                while ($event = $resEvents->fetch()) {
                    $actionsDetailData[$actionTypeId][$event["ID"]] = $event;
                }
            }

            if ($typesAction[$actionTypeId]["XML_ID"] === "others") {
                $resUsers = UserTable::getList([
                    "select" => ["ID", "NAME", "LAST_NAME"],
                    "filter" => ["ID" => $actionResourceId]
                ]);
                while ($user = $resUsers->fetch()) {
                    $user["NAME"] = $user["NAME"] . " " . $user["LAST_NAME"];
                    $actionsDetailData[$actionTypeId][$user["ID"]] = $user;
                }
            }
        }

        return $actionsDetailData;
    }

}
