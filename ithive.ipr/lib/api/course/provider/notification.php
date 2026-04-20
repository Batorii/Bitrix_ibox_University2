<?php

namespace IPR\API\Course\Provider;

use Bitrix\Main\Application;
use Bitrix\Main\Config\Option;
use Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Mail\Event;
use Bitrix\Main\UserTable;

/**
 * Class Notification
 *
 * @package IPR\API\Course\Provider
 */
class Notification
{
    /**
     * send notifications after added course to program
     *
     * @param $userData
     * @param $courseData
     * @param $testDataList
     * @param $addedTests
     * @param $iprID
     * @param $curUserId
     * @param bool $newIpr
     *
     * @return void
     */
    public static function sendNotificationAfterAddedCourseToProgram($userData, $courseData, $testDataList, $addedTests, $iprID, $curUserId, $newIpr = false): void
    {
        Loader::includeModule("im");
        $siteHost = Application::getInstance()->getContext()->getRequest()->getHttpHost();

        $iprData = \CIBlockElement::GetList(
            [],
            ["IBLOCK_ID" => Option::get("ithive.ipr", "ipr_iblock_ipr"), "ID" => $iprID],
            false,
            false,
            ["IBLOCK_ID", "ID", "NAME", "PROPERTY_TYPE", "PROPERTY_SOTRUDNIK", "PROPERTY_CUR_MANAGER"]
        )->fetch();

        $arIprUsers = [];
        $resIprUsers = UserTable::getList([
            "select" => ["ID", "NAME", "LAST_NAME", "EMAIL"],
            "filter" => ["ID" => [$iprData["PROPERTY_SOTRUDNIK_VALUE"], $iprData["PROPERTY_CUR_MANAGER_VALUE"]]]
        ]);
        while ($iprUser = $resIprUsers->fetch()) {
            $arIprUsers[$iprUser["ID"]] = $iprUser;
        }
        if (empty($arIprUsers)) return;

        $textTags = [
            "#COURSE_NAME#" => $courseData["NAME"],
            "#USER#" => "<a href='{$siteHost}/company/personal/user/{$userData["ID"]}/'>{$userData["NAME"]} {$userData["LAST_NAME"]}</a>",
            "#LINK_IPR#" => "<a href='{$siteHost}/company/personal/user/{$iprData["PROPERTY_SOTRUDNIK_VALUE"]}/ipr/show/{$iprData["ID"]}/'>{$iprData["PROPERTY_TYPE_VALUE"]}</a>",
        ];

        if ($newIpr) {
            $textMessage = Loc::getMessage("TEXT_NOTIFICATION_AFTER_ADDED_COURSE_TO_NEW_PROGRAM");
            foreach ($textTags as $tag => $value) {
                $textMessage = str_replace($tag, $value, $textMessage);
            }
        } else {
            $textMessage = Loc::getMessage("TEXT_NOTIFICATION_AFTER_ADDED_COURSE_TO_PROGRAM");
            foreach ($textTags as $tag => $value) {
                $textMessage = str_replace($tag, $value, $textMessage);
            }
        }

        foreach ($addedTests as $testId => $testDeadLine) {
            $textMessage .= Loc::getMessage("TEXT_NOTIFICATION_AFTER_ADDED_COURSE_PASS_THE") . "<a href='{$siteHost}/university/learning/course.php?COURSE_ID={$courseData["ID"]}&TEST_ID={$testId}'>{$testDataList[$testId]["NAME"]}&nbsp;</a>(" . Loc::getMessage("TEXT_NOTIFICATION_AFTER_ADDED_COURSE_DEADLINE") . "{$testDeadLine}) <br>";
        }

        $toUsersNotify = [];
        if ($curUserId == $iprData["PROPERTY_SOTRUDNIK_VALUE"]){
            $toUsersNotify[] = $iprData["PROPERTY_CUR_MANAGER_VALUE"];
        } elseif ($curUserId == $iprData["PROPERTY_CUR_MANAGER_VALUE"]){
            $toUsersNotify[] = $iprData["PROPERTY_SOTRUDNIK_VALUE"];
        } else {
            $toUsersNotify[] = $iprData["PROPERTY_CUR_MANAGER_VALUE"];
            $toUsersNotify[] = $iprData["PROPERTY_SOTRUDNIK_VALUE"];
        }

        foreach ($toUsersNotify as $toUserId) {

            \CIMNotify::Add([
                "FROM_USER_ID" => $curUserId,
                "TO_USER_ID" => $toUserId,
                "NOTIFY_TYPE" => IM_NOTIFY_SYSTEM,
                "NOTIFY_MESSAGE" => $textMessage,
                "NOTIFY_MODULE" => "ithive.ipr",
                "NOTIFY_EVENT" => "ipr"
            ]);

            Event::send(
                [
                    "EVENT_NAME" => "ITHIVE_IPR_MESSAGE",
                    "LID" => "s1",
                    "C_FIELDS" => array(
                        "EMAIL_TO" => $arIprUsers[$toUserId]["EMAIL"],
                        "MESSAGE_TEXT" => $textMessage
                    ),
                ]
            );
        }

    }
}
