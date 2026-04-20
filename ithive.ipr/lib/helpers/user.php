<?php

namespace IPR\Helpers;

use Bitrix\Iblock\IblockTable;
use Bitrix\Main\Config\Option;
use Bitrix\Main\UserGroupTable;
use Bitrix\Main\UserTable;
use CIBlock;
use CIBlockElementRights;
use CIBlockRights;
use IPR\Api\IprRmAction\IprRmAction;

class User
{
    protected static $userIdToGroupIdsMap = [];

    /**
     * Gets all groups for specified/current user.
     *
     * @param int $userId
     * @return array
     */
    protected static function getGroups(int $userId = 0): array
    {
        $userId = self::resolveUserId($userId);
        if (!self::$userIdToGroupIdsMap[$userId]) {
            $dbGroups = UserGroupTable::getList([
                'select' => ['GROUP_ID'],
                'filter' => [
                    '=USER_ID' => $userId,
                ],
            ]);
            while ($item = $dbGroups->fetch()) {
                self::$userIdToGroupIdsMap[$userId][] = $item['GROUP_ID'];
            }
        }

        return self::$userIdToGroupIdsMap[$userId] ?: [];
    }

    /**
     * Determine if specified/current user is admin.
     *
     * @param int $userId
     *
     * @return bool
     */
    public static function isAdmin(int $userId = 0): bool
    {
        return in_array(
            1,
            self::getGroups($userId)
        );
    }

    /**
     * Determine if specified/current user is in hr department.
     *
     * @param int $userId
     * @return bool
     */
    public static function isInHrDepartmentGroup(int $userId = 0): bool
    {
        return in_array(
            Option::get('ithive.ipr', 'ipr_group'),
            self::getGroups($userId)
        );
    }

    /**
     * @param int $iblockId
     * @param string $accessRight
     * @param int $elementId
     * @param int $userId
     * @return array|bool
     */
    private static function hasAccessToIblockElement(int $iblockId, string $accessRight, int $elementId = 0, int $userId = 0)
    {
        if (static::isAdmin($userId)) {
            return true;
        }

        $arOperations = self::getIblockElementOperations($iblockId, $elementId, $userId);

        return isset($arOperations[$accessRight]);
    }

    public static function getIblockElementOperations(int $iblockId, int $elementId = 0, int $userId = 0): array
    {
        $userId = self::resolveUserId($userId);

        $rightsMode = CIBlock::GetArrayByID($iblockId, 'RIGHTS_MODE');
        if ($rightsMode === IblockTable::RIGHTS_EXTENDED) {
            if ($elementId) {
                $obRights = new CIBlockElementRights($iblockId, $elementId);
                $arOperations = $obRights->GetUserOperations($elementId, $userId);
            } else {
                $obRights = new CIBlockRights($iblockId);
                $arOperations = $obRights->GetUserOperations($iblockId, $userId);
            }
        } else {
            $letter = CIBlock::GetPermission($iblockId, $userId);
            $arOperations = CIBlockRights::_mk_result(
                $iblockId,
                CIBlockRights::LetterToOperations($letter),
                CIBlockRights::LetterToOperations($letter),
                0
            );
        }

        return $arOperations;
    }

    /**
     * Determine if specified/current user can read ipr rm action item.
     *
     * @param int $elementId
     * @param int $userId
     * @return bool
     */
    public static function canReadIprRmAction(int $elementId, int $userId = 0): bool
    {
        $isPrivileged = self::isAdmin($userId) ||
            self::isInHrDepartmentGroup($userId) ||
            self::hasAccessToIblockElement(
                IprRmAction::getIblockId(),
                'element_edit',
                0,
                $userId
            );

        if ($isPrivileged) {
            return true;
        }

        $iprRmActionItem = IprRmAction::getById($elementId);

        return in_array($iprRmActionItem['PRIVATE_VALUE'], [
            self::resolveUserId($userId),
            false,
        ]);
    }

    /**
     * Determine if specified/current user can read all ipr rm action items.
     *
     * @param int $userId
     * @return bool
     */
    public static function canReadAllIprRmActions(int $userId = 0): bool
    {
        return self::canAddIprRmAction($userId);
    }

    /**
     * Determine if specified/current user can add new ipr rm action item.
     *
     * @param int $userId
     * @return bool
     */
    public static function canAddIprRmAction(int $userId = 0): bool
    {
        // Minimal accessRight to add iblock element is 'section_element_bind'.
        // But with task condition we are using 'element_edit' access right.

        return self::isAdmin($userId)
            || self::isInHrDepartmentGroup($userId)
            || self::hasAccessToIblockElement(
                IprRmAction::getIblockId(),
                'element_edit',
                0,
                $userId
            );
    }

    /**
     * Determine if specified/current user can edit ipr rm action item.
     *
     * @param int $elementId
     * @param int $userId
     * @return bool
     */
    public static function canEditIprRmAction(int $elementId, int $userId = 0): bool
    {
        return self::isAdmin($userId)
            || self::isInHrDepartmentGroup($userId)
            || self::hasAccessToIblockElement(
                IprRmAction::getIblockId(),
                'element_edit',
                $elementId,
                $userId
            );
    }

    /**
     * Determine if specified/current user can delete ipr rm action item.
     *
     * @param int $elementId
     * @param int $userId
     * @return bool
     */
    public static function canDeleteIprRmAction(int $elementId = 0, int $userId = 0): bool
    {
        return self::isAdmin($userId) ||
            self::isInHrDepartmentGroup($userId) || self::hasAccessToIblockElement(
                    IprRmAction::getIblockId(),
                    'element_edit_any_wf_status',
                    $elementId,
                    $userId
                );
    }

    /**
     * @param int $userId
     * @return int
     */
    private static function resolveUserId(int $userId = 0): int
    {
        if (!$userId) {
            global $USER;
            $userId = $USER->GetID();
        }

        return $userId;
    }


    /**
     * Determine if specified/current user can add new ipr_events item.
     *
     * @param int $userId
     * @return bool
     */
    public static function canAddEventsElements(int $userId = 0): bool
    {
        return true;
    }

    /**
     * Determine if specified/current user can edit ipr_events item.
     *
     * @param int $userId
     * @return bool
     */
    public static function canEditEventsElements(int $userId = 0): bool
    {
        return self::isAdmin($userId)
            || self::isInHrDepartmentGroup($userId)
            || self::hasAccessToIblockElement(
                Option::get("ithive.ipr", "ipr_iblock_activity"),
                "element_edit",
                0,
                $userId
            );
    }

    /**
     * Determine if specified/current user can delete ipr_events item.
     *
     * @param int $userId
     * @return bool
     */
    public static function canDeleteEventsElements(int $userId = 0): bool
    {
        return self::isAdmin($userId) ||
            self::isInHrDepartmentGroup($userId)
            || self::hasAccessToIblockElement(
                Option::get("ithive.ipr", "ipr_iblock_activity"),
                "section_delete",
                0,
                $userId
            );
    }

    /**
     * We get users and format the name according to the site settings
     *
     * @param array $arUsers
     * @return array
     **/
    public static function getUserFormated($arUsers): array
    {
        $arResult = [];
        $formatName = \CSite::GetNameFormat();
        $formatName = str_replace("#", "", $formatName);
        $formated = explode(" ", $formatName);
        $userField = array_merge(['ID'], $formated);
        $arUsers = array_unique($arUsers);
        $dbUsers = UserTable::getList(
            [
                'select' => $userField,
                'filter' => ['ID' => $arUsers]
            ]
        )->fetchAll();

        foreach ($dbUsers as $user) {
            $name = "";

            foreach ($formated as $value) {
                $name .= " " . $user[$value];
            }

            $arResult[$user["ID"]] = trim($name);
        }

        return $arResult;
    }
}