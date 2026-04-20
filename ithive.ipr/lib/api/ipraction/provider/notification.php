<?php

namespace IPR\API\IprAction\Provider;

use Bitrix\Main\Application;
use Bitrix\Main\Config\Option;
use Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\UserTable;
use IPR\API\IprAction\IprAction;
use Bitrix\Main\Mail\Event;

/**
 * Class Notification
 *
 * @package IPR\API\IprAction\Provider
 */
class Notification
{

    /**
     * sends notifications and emails of new actions after saving development card in edit mode
     *
     * @param $iprData
     * @param array $newActions
     * @param array $newActionsDeadline
     * @return void
     * @throws \Bitrix\Main\LoaderException
     * @throws \LearnException
     */
    public static function sendNotifyAfterAddActionsToIpr($iprData, array $newActions, array $newActionsDeadline): void
    {
        global $USER;
        $curUserId = $USER->GetID();
        if (!Loader::includeModule("im")) return;

        $siteHost = Application::getInstance()->getContext()->getRequest()->getHttpHost();

        $arIprUsers = [];
        $resIprUsers = UserTable::getList([
            "select" => ["ID", "NAME", "LAST_NAME", "EMAIL"],
            "filter" => ["ID" => [$iprData["USER"], $iprData["MANAGER"]]]
        ]);
        while ($iprUser = $resIprUsers->fetch()) {
            $arIprUsers[$iprUser["ID"]] = $iprUser;
        }
        if (empty($arIprUsers)) return;

        $typesEnumList = IprAction::getActionsEnumsTypes();

        $actionsResource = [];
        foreach ($typesEnumList as $typeEnum) {
            if (array_key_exists($typeEnum["XML_ID"], $newActions)) {
                $actionsResource[$typeEnum["ID"]] = $newActions[$typeEnum["XML_ID"]];
            }
        }
        $actionsDetailData = IprAction::getActionsData($actionsResource, $typesEnumList);
        if (empty($actionsDetailData)) return;

        $generalItemTemplate = Option::get("ithive.ipr", "im_on_add_developmental_action");
        $textMessageHeader = str_replace(
            [
                "#USER#",
                "#PROGRAM_LINK#"
            ],
            [
                "<a href='{$siteHost}/company/personal/user/{$arIprUsers[$iprData["USER"]]["ID"]}/'>{$arIprUsers[$iprData["USER"]]["NAME"]} {$arIprUsers[$iprData["USER"]]["LAST_NAME"]}</a>",
                "<a href='{$siteHost}/company/personal/user/{$arIprUsers[$iprData["USER"]]["ID"]}/ipr/show/{$iprData["ID"]}/'>{$iprData["TYPE_IPR"]}</a>"
            ],
            Loc::getMessage("NOTIFICATION_TEXT_AFTER_ADD_ACTIONS_TO_IPR_TITLE")
        );

        $textMessageItems = '';
        foreach ($actionsDetailData as $typeActionId => $actions) {
            $typeEnumXml = $typesEnumList[$typeActionId]["XML_ID"];

            foreach ($actions as $actionData) {
                $arTagValues = [
                    "#name#" => $typesEnumList[$typeActionId]["VALUE"] . ': ' . $actionData["NAME"],
                    "#deadline#" => (is_array($newActionsDeadline[$typeEnumXml]) && array_key_exists($actionData["ID"], $newActionsDeadline[$typeEnumXml]) && !empty($newActionsDeadline[$typeEnumXml][$actionData["ID"]])) ? $newActionsDeadline[$typeEnumXml][$actionData["ID"]] : Loc::getMessage("DEADLINE_DATE_NOT_INIT"),
                    "#typeipr#" => $iprData["TYPE_IPR"],
                    "#link#" => "<a href='{$siteHost}/company/personal/user/{$iprData["USER"]}/ipr/show/{$iprData["ID"]}/'></a>",
                ];
                $textMessageItems .= self::generateTextForNotification($arTagValues, $generalItemTemplate) . "<br>";
            }
        }

        $textMessage = $textMessageHeader . $textMessageItems;
        $toUsersNotify = [];
        if ($curUserId == $iprData["USER"]) {
            $toUsersNotify[] = $iprData["MANAGER"];
        } elseif ($curUserId == $iprData["MANAGER"]) {
            $toUsersNotify[] = $iprData["USER"];
        } else {
            $toUsersNotify[] = $iprData["MANAGER"];
            $toUsersNotify[] = $iprData["USER"];
        }

        foreach ($toUsersNotify as $userId) {
            \CIMNotify::Add([
                "FROM_USER_ID" => $curUserId,
                "TO_USER_ID" => $userId,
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
                        "EMAIL_TO" => $arIprUsers[$userId]["EMAIL"],
                        "MESSAGE_TEXT" => $textMessage
                    ),
                ]
            );
        }

    }

    /**
     * generate text for notification
     *
     * @param $arTagValues [#tag_name# => text_for_replace]
     * @param $templateMessage
     * @return array|mixed|string|string[]
     */
    public static function generateTextForNotification($arTagValues, $templateMessage)
    {
        foreach ($arTagValues as $tag => $value) {
            $templateMessage = str_replace($tag, $value, $templateMessage);
        }

        return $templateMessage;
    }

    /**
     * send notifications of the approaching deadline for actions in the development card
     *
     * @param $iprActionData
     * @param $textMessage
     * @return void
     * @throws \Bitrix\Main\LoaderException
     */
    public static function sendDeadlineApproachNotification($arToUsers, $textMessage): void
    {
        Loader::includeModule("im");

        foreach ($arToUsers as $toUser) {
            \CIMNotify::Add([
                "FROM_USER_ID" => 0,
                "TO_USER_ID" => $toUser["ID"],
                "NOTIFY_TYPE" => IM_NOTIFY_SYSTEM,
                "NOTIFY_MESSAGE" => $textMessage,
                "NOTIFY_MODULE" => "ithive.ipr",
                "NOTIFY_EVENT" => "ipr"
            ]);
        }
    }

    /**
     * send emails of the approaching deadline
     *
     * @param array $arToUsers
     * @param string $textMessage
     * @return void
     */
    public static function sendDeadlineApproachEmailNotification(array $arToUsers, string $textMessage): void
    {
        foreach ($arToUsers as $toUser) {
            Event::send(
                [
                    "EVENT_NAME" => "ITHIVE_IPR_MESSAGE",
                    "LID" => "s1",
                    "C_FIELDS" => array(
                        "EMAIL_TO" => $toUser["EMAIL"],
                        "MESSAGE_TEXT" => $textMessage
                    ),
                ]
            );
        }
    }
}