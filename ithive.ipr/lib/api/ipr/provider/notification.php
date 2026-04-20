<?php

namespace IPR\API\Ipr\Provider;

use Bitrix\Main\Config\Option;
use Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\UserTable;


/**
 * Class Notification
 *
 * @package IPR\API\Ipr\Provider
 */
class Notification
{
    /**
     * sent notifications to manager after finished program
     *
     * @param int $programId
     * @return void
     * @throws \Bitrix\Main\ArgumentException
     * @throws \Bitrix\Main\LoaderException
     * @throws \Bitrix\Main\ObjectPropertyException
     * @throws \Bitrix\Main\SystemException
     */
    public static function sendNotificationToManagerAfterFinished(int $programId): void
    {
        Loader::includeModule("main");
        Loader::includeModule("iblock");

        $arProgramData = \Ipr\API\Ipr\Ipr::getList(
            [],
            ['ID' => $programId],
            [
                "ID",
                "IBLOCK_ID",
                "NAME",
                "PROPERTY_CUR_MANAGER",
                "PROPERTY_SOTRUDNIK",
                "PROPERTY_FINISH_FACT",
                "PROPERTY_FINISH_DATE",
                "PROPERTY_TARGET_POSITION",
                "PROPERTY_TARGET_FUNCTION",
            ]
        )->fetch();

        $arUser = UserTable::getList(array(
            'select' => ["ID", "NAME", "LAST_NAME"],
            'filter' => ["ID" => $arProgramData["PROPERTY_SOTRUDNIK_VALUE"]]
        ))->fetch();
        $arUser['USER_NAME'] = \CUser::FormatName(\CSite::GetNameFormat(), $arUser, true, false);

        $linkToProgram = Loc::getMessage(
            'DETAILED_LINK',
            ['#USER_ID#' => $arUser['ID'], '#PROGRAM_ID#' => $programId]
        );

        $positionText = '';

        if (!empty($arProgramData["PROPERTY_TARGET_POSITION_VALUE"])) {
            $arTargetPosition = \CIBlockElement::GetList(
                [],
                [
                    'IBLOCK_ID' => Option::get("ithive.ipr", "ipr_iblock_positions"),
                    'ID' => $arProgramData["PROPERTY_TARGET_POSITION_VALUE"],
                ],
                false,
                false,
                ["NAME"]
            )->fetch();

            if (!empty($arTargetPosition)) {
                $positionText .= Loc::getMessage(
                    'TARGET_POSITION',
                    ['#TARGET_POSITION#' => $arTargetPosition["NAME"]]
                );
            }
        }

        if (!empty($arProgramData["PROPERTY_TARGET_FUNCTION_VALUE"])) {
            $positionText .= Loc::getMessage(
                'TARGET_FUNCTION',
                ['#TARGET_FUNCTION#' => $arProgramData["PROPERTY_TARGET_FUNCTION_VALUE"]]
            );
        }

        $resProgramCompetencies = \CIBlockElement::GetList(
            [],
            [
                "IBLOCK_ID" => Option::get("ithive.ipr", "ipr_iblock_competenties_in_ipr"),
                "PROPERTY_IPR" => $programId
            ],
            false,
            false,
            ["ID"]
        );

        $arProgramCompetenciesId = [];
        while ($competence = $resProgramCompetencies->fetch()) {
            $arProgramCompetenciesId[] = $competence["ID"];
        }

        $countActions = 0;
        $countClosedActions = 0;
        if (!empty($arProgramCompetenciesId)) {
            $resProgramActions = \CIBlockElement::GetList(
                [],
                [
                    "IBLOCK_ID" => Option::get("ithive.ipr", "ipr_iblock_actions_in_ipr"),
                    "PROPERTY_COMP" => $arProgramCompetenciesId
                ],
                false,
                false,
                ["PROPERTY_DATE_CLOSED"]
            );

            while ($action = $resProgramActions->fetch()) {
                $countActions++;
                if (!empty($action["PROPERTY_DATE_CLOSED_VALUE"])) {
                    $countClosedActions++;
                }
            }
        }

        $notificationText = Loc::getMessage(
            'NOTIFICATION_TEXT',
            [
                '#USER_NAME#' => $arUser['USER_NAME'],
                '#CARD_NAME#' => $arProgramData["NAME"],
                '#ACTIONS_DONE#' => $countClosedActions,
                '#ACTIONS_TOTAL#' => $countActions,
                '#COMPETENTIES_DONE#' => count($arProgramCompetenciesId),
                '#COMPETENTIES_TOTAL#' => count($arProgramCompetenciesId),
                '#FINISH_DATE#' => $arProgramData["PROPERTY_FINISH_DATE_VALUE"],
                '#FINISH_FACT#' => $arProgramData["PROPERTY_FINISH_FACT_VALUE"],
                '#LINK_TO_CARD#' => $linkToProgram,
                '#POSITIONS_TEXT#' => $positionText,
            ]
        );

        $arMessageFields = [
            "TO_USER_ID" => $arProgramData["PROPERTY_CUR_MANAGER_VALUE"],
            "FROM_USER_ID" => 0,
            "NOTIFY_TYPE" => IM_NOTIFY_CONFIRM,
            "NOTIFY_MODULE" => "ithive.ipr",
            "NOTIFY_TAG" => "FINISHED_PROGRAM|{$programId}|{$arProgramData["NAME"]}|{$arProgramData["PROPERTY_CUR_MANAGER_VALUE"]}|{$arProgramData["PROPERTY_SOTRUDNIK_VALUE"]}|$positionText|{$arProgramData["PROPERTY_TARGET_POSITION_VALUE"]}|{$arProgramData["PROPERTY_TARGET_FUNCTION_VALUE"]}",
            "NOTIFY_MESSAGE" => $notificationText,
            "NOTIFY_BUTTONS" => [
                ['TITLE' => Loc::getMessage("ACCEPT"), 'VALUE' => 'Y', 'TYPE' => 'accept'],
                ['TITLE' => Loc::getMessage("CANCEL"), 'VALUE' => 'N', 'TYPE' => 'cancel'],
            ],

        ];

        \CIMNotify::Add($arMessageFields);

    }

    /**
     * onBeforeConfirmManagerNotify handler
     *
     * @param string $moduleName
     * @param string $tag
     * @param string $value
     * @return void
     */
    public static function OnBeforeConfirmManagerNotify(string $moduleName, string $tag, string $value): void
    {
        $arTag = explode("|", $tag);

        if ($moduleName === "ithive.ipr" && $arTag[0] === "FINISHED_PROGRAM") {
            if ($value === "Y") {

                $user = new \CUser();
                if (!empty($arTag[6])) {
                    $user->Update($arTag[4], ["UF_POSITION" => $arTag[6]]);
                }

                if (!empty($arTag[7])) {
                    $user->Update((int)$arTag[4], ["WORK_POSITION" => $arTag[7]]);
                }

                $notificationText = Loc::getMessage(
                    'NOTIFICATION_MANAGER_ACCEPTED',
                    [
                        '#CARD_NAME#' => $arTag[2],
                        '#POSITION_TEXT#' => $arTag[5]
                    ]
                );
            } else {
                $notificationText = Loc::getMessage(
                    'NOTIFICATION_MANAGER_CANCELED',
                    ['#CARD_NAME#' => $arTag[2]]
                );
            }

            $arMessageFields = [
                "TO_USER_ID" => $arTag[4],
                "FROM_USER_ID" => $arTag[3],
                "NOTIFY_TYPE" => IM_NOTIFY_SYSTEM,
                "NOTIFY_MODULE" => "ithive.ipr",
                "NOTIFY_MESSAGE" => $notificationText
            ];

            \CIMNotify::Add($arMessageFields);
        }
    }
}
