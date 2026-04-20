<?php

namespace IPR;

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Iblock\ORM\CommonElementTable;
use Bitrix\Main\ArgumentException;
use Bitrix\Main\Loader;
use Bitrix\Main\LoaderException;
use Bitrix\Main\ObjectPropertyException;
use Bitrix\Main\SystemException;
use Bitrix\Main\UserTable;
use Bitrix\Main\Config\Option;
use Bitrix\Iblock\Iblock;
use IPR\Common;

/**
 * Class Position
 *
 * @package IPR
 */
class Position
{
    /**
     * get data of position by ID
     *
     * @param $positionId
     *
     * @return array|mixed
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
    public static function GetByID($positionId)
    {
        if (!intval($positionId)) return [];

        $arPos = self::GetList(["ID" => $positionId]);

        return current($arPos);
    }

    /**
     * get list of colors of root sections
     *
     * @param $iblockId
     *
     * @return array
     *
     * format:
        [
            902 =>
            [
                'COLOR' => '#FC8507'
                'SECTION_NAME' => '1. Soft skills'
            ]
        ]
     */
    public static function getSectionsColor($iblockId){

        if (!Loader::includeModule("iblock")){
            return [];
        }

        $sectionsColorList = [];
        $rsSections = \CIBlockSection::GetList(
            [],
            ['IBLOCK_ID' => $iblockId, "DEPTH_LEVEL" => 1],
            false,
            ["UF_COLOR"]
        );
        while ($arSection = $rsSections->Fetch())
        {
            $sectionsColorList[$arSection["ID"]]["COLOR"] = $arSection["UF_COLOR"];
            $sectionsColorList[$arSection["ID"]]["SECTION_NAME"] = $arSection["NAME"];
        }

        return $sectionsColorList;
    }

    /**
     * get root section of element ID
     *
     * @param $elementSectionId
     *
     * @return int
     */
    public static function getElementMainSectionId($elementSectionId){

        if (!Loader::includeModule("iblock")){
            return 0;
        }

        $sectionId = 0;
        $sections = \CIBlockSection::GetNavChain(false, $elementSectionId, array(), true);
        foreach ($sections as $section){
            if ($section["DEPTH_LEVEL"] == 1){
                $sectionId = $section["ID"];
                break;
            }
        }

        return $sectionId;
    }

    /**
     * get list of positions
     *
     * @param array $arFilter
     *
     * @return array
     *
     * format:
        [
            13624 =>
            [
                'ID' => 1,
                'ACTIVE' => 'Y',
                'NAME' => 'Name',
                'PROPERTIES' => []
                ...
            ]
        ]
     */
    public static function GetList($arFilter = [])
    {
        if (!Loader::includeModule("iblock"))
            return [];

        $arPositions = [];
        $dbPositions = \CIBlockElement::GetList([], $arFilter);
        while ($res = $dbPositions->GetNextElement()) {
            $arPosition = $res->GetFields();
            $arPosition["PROPERTIES"] = $res->GetProperties();
            $arPositions[$arPosition["ID"]] = $arPosition;
        }

        return $arPositions;
    }

    /**
     * get list of requried competencies for position
     *
     * @todo refactor method to UserTable
     *
     * @param $positionId
     * @param bool $userId
     * @param bool $iprID
     *
     * @return array
     *
     * format:
        [
            13210 =>
            [
                'ID' => 13210,
                'NAME' => 'Name',
                'DETAIL_PAGE_URL' => '/university/competenties/13210/',
                'IBLOCK_SECTION_ID' => 902,
                'IBLOCK_MAIN_SECTION_ID' => 902
            ]
        ]
     */
    public static function GetCompList($positionId, $userId = false, $iprID = false)
    {
        $ipcCompIDList = [];
        if (!Loader::includeModule("iblock"))
            return [];

        $arPosition = self::GetByID($positionId);
        if ($userId)
            $arUser = \CUser::GetList($by, $order, ["ID" => $userId], ["SELECT" => ["UF_*"]])->Fetch();

        if ($iprID)
            $ipcCompIDList = \IPR\Element::GetCompIDList($iprID);

        //��������� �����������
        $arComps = [];
        if (is_array($arPosition["PROPERTIES"]["COMP_REQ"]["VALUE"])) {
            if (count($arPosition["PROPERTIES"]["COMP_REQ"]["VALUE"])) {

                $dbComps = \CIBlockElement::GetList([], ["ID" => $arPosition["PROPERTIES"]["COMP_REQ"]["VALUE"]]);

                while ($res = $dbComps->GetNextElement()) {
                    $arComp = $res->GetFields();
                    $arComp["PROPERTIES"] = $res->GetProperties();

                    //�� ���������� �����������, ������� ��� ���� � �����
                    if (is_array($arUser["UF_COMPETENTIES"])){
                        if (in_array($arComp["ID"], $arUser["UF_COMPETENTIES"]))
                            continue;
                    }

                    //�� ���������� �����������, ������� ��� ���� � ����
                    if (is_array($ipcCompIDList)){
                        if (in_array($arComp["ID"], $ipcCompIDList))
                            continue;
                    }

                    $arComps[$arComp["ID"]] = [
                        "ID" => $arComp["ID"],
                        "NAME" => $arComp["NAME"],
                        "DETAIL_PAGE_URL" => $arComp["DETAIL_PAGE_URL"],
                        "IBLOCK_SECTION_ID" => $arComp["IBLOCK_SECTION_ID"],
                        "IBLOCK_MAIN_SECTION_ID" => \CIBlockSection::GetNavChain(false, $arComp["IBLOCK_SECTION_ID"], ["ID"], false)->fetch()["ID"]
                    ];
                }
            }
        }

        return $arComps;
    }

    /**
     * get list of recommend competencies for position
     *
     * @todo refactor method to UserTable
     *
     * @param $positionId
     * @param bool $iprID
     * @param bool $userId
     * @param string $find
     *
     * @return array
     *
     * format:
        [
            13210 =>
            [
                'ID' => 13210,
                'NAME' => 'Name',
                'DETAIL_PAGE_URL' => '/university/competenties/13210/',
                'IBLOCK_SECTION_ID' => 902,
                'IBLOCK_MAIN_SECTION_ID' => 902
            ]
        ]
     */
    public static function GetCompRecomendedList($positionId, $iprID = false, $userId = false, $find = "")
    {
        if (!Loader::includeModule("iblock"))
            return [];

        $arPosition = self::GetByID($positionId);

        if ($userId)
            $arUser = \CUser::GetList($by, $order, ["ID" => $userId], ["SELECT" => ["UF_*"]])->Fetch();

        if ($iprID)
            $ipcCompIDList = \IPR\Element::GetCompIDList($iprID);

        $arComps = [];
        if (is_array($arPosition["PROPERTIES"]["COMP_REQ"]["VALUE"])) {
            if (count($arPosition["PROPERTIES"]["COMP_REQ"]["VALUE"])) {
                $dbComps = \CIBlockElement::GetList([], ["ID" => $arPosition["PROPERTIES"]["COMP_RECOM"]["VALUE"], "NAME" => "%" . $find . "%"]);
                while ($res = $dbComps->GetNextElement()) {
                    $arComp = $res->GetFields();
                    $arComp["PROPERTIES"] = $res->GetProperties();

                    if (is_array($arUser["UF_COMPETENTIES"])){
                        //�� ���������� �����������, ������� ��� ���� � �����
                        if (in_array($arComp["ID"], $arUser["UF_COMPETENTIES"]))
                            continue;
                    }

                    if (is_array($ipcCompIDList)){
                        //�� ���������� �����������, ������� ��� ���� � ����
                        if (in_array($arComp["ID"], $ipcCompIDList))
                            continue;
                    }

                    $arComps[$arComp["ID"]] = [
                        "ID" => $arComp["ID"],
                        "NAME" => $arComp["NAME"],
                        "DETAIL_PAGE_URL" => $arComp["DETAIL_PAGE_URL"],
                        "IBLOCK_SECTION_ID" => $arComp["IBLOCK_SECTION_ID"],
                        "IBLOCK_MAIN_SECTION_ID" => \CIBlockSection::GetNavChain(false, $arComp["IBLOCK_SECTION_ID"], ["ID"], false)->fetch()["ID"]
                    ];
                }
            }
        }

        return $arComps;
    }

    /**
     * check if user has rights to IPR
     *
     * @param $iprUserID
     *
     * @return bool
     */
    public static function CanView($iprUserID)
    {
        if (!Loader::includeModule("iblock") || !Loader::includeModule("intranet"))
            return false;

        global $USER;
        $userId = $USER->GetID();
        $iprHRGroup[] = \COption::GetOptionString("ithive.ipr", "ipr_group");

        $managers = array();
        $sections = \CIntranetUtils::GetUserDepartments($iprUserID);
        foreach ($sections as $section) {
            $manager = \CIntranetUtils::GetDepartmentManagerID($section);

            while (empty($manager)) {
                $res = \CIBlockSection::GetByID($section);
                if ($sectionInfo = $res->GetNext()) {
                    $manager = \CIntranetUtils::GetDepartmentManagerID($section);
                    $section = $sectionInfo["IBLOCK_SECTION_ID"];
                    if ($section < 1) break;
                } else break;
            }
            if ($manager > 0) $managers[] = $manager;
        }

        if (in_array($userId, $managers) || \CSite::InGroup($iprHRGroup) || $iprUserID == $userId) {
            return true;
        } else {
            return false;
        }
    }

    /**
     * get list of prospect positions of user
     *
     * @param $userId
     *
     * @return array|bool
     *
     * format:
        [
            13210 =>
            [
                'ID' => 13210,
                'NAME' => 'Name',
                'DETAIL_PAGE_URL' => '/university/competenties/13210/',
                'IBLOCK_SECTION_ID' => 902,
                'IBLOCK_MAIN_SECTION_ID' => 902
            ]
        ]
     */
    public static function GetUserProspectPositions($userId)
    {
        if (!self::CanView($userId))
            return false;

        $arResult = [];

        // Current position
        $arPosition = self::GetUserPosition($userId);

        if (empty($arPosition) || !is_array($arPosition)) return [];

        // Possible positions
        $arLikelyPositions = [];

        $positions = ["LEVELUP", "LEVELUP_HOR"];
        foreach ($positions as $pos) {
            $arPosition["LEVELUP_ALL"] = !empty($arPosition['PROPERTIES'][$pos]['VALUE']) ? $arPosition['PROPERTIES'][$pos]['VALUE'] : [];

            if (count($arPosition["LEVELUP_ALL"])) {
                $arLikelyPositions = self::GetList(['ID' => $arPosition['PROPERTIES'][$pos]['VALUE']]);

                if (count($arLikelyPositions)) {
                    foreach ($arLikelyPositions as $arPos) {
                        $arResult[$arPos['ID']] = [
                            'ID' => $arPos['ID'],
                            'NAME' => $arPos['NAME'],
                            'REQ_COMPETENCIES' => self::GetCompList($arPos['ID'], $userId)
                        ];
                    }
                }
            }
        }

        return $arResult;
    }

    /**
     * get data of current user position
     *
     * @param $userId
     *
     * @return array|mixed
     *
     * format:
        [
            'ID' => 1,
            'ACTIVE' => 'Y',
            'NAME' => 'Name',
            'PROPERTIES' => [],
            ...
        ]
     */
    public static function GetUserPosition($userId)
    {
        $arPosition = [];
        $arUser = UserTable::getList([
            "select" => ['ID', 'WORK_POSITION', 'UF_POSITION'],
            "filter" => ['ID' => $userId]
        ])->fetch();
        if (!empty($arUser['UF_POSITION'])) {
            $arPosition = self::GetByID($arUser['UF_POSITION']);
        }
        return $arPosition;
    }

    /**
     * get list of users in current position
     *
     * @param $positionId
     *
     * @return array
     *
     * format:
        [
            12 =>
            [
                'ID' => 12,
                'NAME' => 'Name',
                'LAST_NAME' => 'Lastname',
                'SECOND_NAME' => '',
                'LOGIN' => 'login',
                'PERSONAL_PHOTO' => 438
            ]
        ]
     */
    public static function GetUsersInPosition($positionId): array
    {
        $arUsersList = [];
        $arUsers = UserTable::getList([
            'select' => ['ID', 'NAME', 'LAST_NAME', 'SECOND_NAME', 'LOGIN', 'PERSONAL_PHOTO'],
            'filter' => ['UF_POSITION' => $positionId, 'ACTIVE' => 'Y'],
            'cache' => ['ttl' => 3600]
        ]);
        while ($arUser = $arUsers->fetch()) {
            $arUsersList[$arUser['ID']] = $arUser;
        }
        return $arUsersList;
    }

    /**
     * get users list to improve in current position
     *
     * @param $positionId
     * @return array
     *
     * format:
        [
            12 =>
            [
                'ID' => 12,
                'ACTIVE' => 'Y',
                'NAME' => 'Name',
                'LAST_NAME' => 'Lastname',
                'SECOND_NAME' => '',
                'WORK_POSITION' => 'Work position',
                'PERSONAL_PHOTO' => 438
            ]
        ]
     *
     * @throws ArgumentException
     * @throws ObjectPropertyException
     * @throws SystemException
     */
    public static function GetUsersDevelopForPosition($positionId): array
    {
        $arUsersList = [];

        $finishedId = \CIBlockPropertyEnum::GetList([], ['IBLOCK_ID' => Option::get('ithive.ipr', 'ipr_iblock_ipr'), 'CODE' => 'STATUS', 'XML_ID' => 'FINISHED'])->Fetch()['ID'];
        $dbIprs = \CIBlockElement::GetList(
            [],
            [
                'IBLOCK_CODE' => 'ipr',
                '!PROPERTY_STATUS' => $finishedId,
                'PROPERTY_TARGET_POSITION' => $positionId,
                'CHECK_PERMISSIONS' => 'Y'
            ],
            false,
            false,
            ['IBLOCK_ID', 'ID', 'PROPERTY_SOTRUDNIK']
        );

        $developForPositionIds = [];
        while ($dbIpr = $dbIprs->fetch()) {
            if (!empty($dbIpr['PROPERTY_SOTRUDNIK_VALUE'])) {
                $developForPositionIds[] = $dbIpr['PROPERTY_SOTRUDNIK_VALUE'];
            }
        }
        $developForPositionUsers = UserTable::getList([
            'select' => ['ID', 'ACTIVE', 'NAME', 'LAST_NAME', 'SECOND_NAME', 'WORK_POSITION', 'PERSONAL_PHOTO'],
            'filter' => ['ID' => $developForPositionIds, 'ACTIVE' => 'Y'],
            'order' => ['ID' => 'DESC'],
            'cache' => ['ttl' => 3600]
        ]);

        while ($developForPositionUser = $developForPositionUsers->fetch()) {
            $arUsersList[] = $developForPositionUser;
        }
        return $arUsersList;
    }

    /**
     * Get list D7 for position iblock
     *
     * @param array $params
     * @param string $fieldCode
     * @return array
     * @throws ArgumentException
     * @throws ObjectPropertyException
     * @throws SystemException
     */
    public static function getListD7($params = [], string $fieldCode = ''): array
    {
        $result = [];
        if (empty($params)) {
            $params = [
                "select" => ["ID", "NAME"],
                "filter" => ["ACTIVE" => "Y"]
            ];
        }

        $DC = Common::getEntityDataClassIB(Option::get('ithive.ipr', 'ipr_iblock_positions'));
        $query = $DC::getList($params);
        while ($item = $query->fetch()) {
            if ($fieldCode) {
                $result[$item['ID']] = $item[$fieldCode];
            } else {
                foreach ($item as $key => $val) {
                    if (strpos($key, "_D7") !== false) {
                        if ($val) {
                            $result[$item['ID']][$key][] = (int) $val;
                        } else {
                            $result[$item['ID']][$key] = [];
                        }
                    } else {
                        $result[$item['ID']][$key] = $val;
                    }
                }
            }
        }
        return $result;
    }
}

