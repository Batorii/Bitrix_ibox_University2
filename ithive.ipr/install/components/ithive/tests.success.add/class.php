<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

use \Bitrix\Main\Config\Option;
use Bitrix\Main\UserTable;
use Bitrix\Main\Localization\Loc;

CModule::IncludeModule('ithive.ipr');
CModule::IncludeModule('learning');

class TestsSuccessAddComponent extends \CBitrixComponent
{

    public function __construct($component = null)
    {
        parent::__construct($component);
    }

    /**
     * Execute component
     *
     * @return void
     */
    public function executeComponent()
    {
        $hasNoTests = false;
        foreach ($this->arParams['data']['users'] as $key => $item) {
            if (!$hasNoTests && isset($item['already_exist_course'])) {
                $hasNoTests = true;
            }
            if ($item['add_success'] === 'false') {
                $userIds[] = $key;
            } else {
                $successUsers[] = $key;
            }
        }
        $this->arResult['USERS'] = $userIds;
        $this->arResult['SUCCESS_USERS'] = $successUsers;
        $this->arResult['HAS_NO_TESTS'] = $hasNoTests;

        if (!empty($this->arResult['USERS'])) {
            self::getData($this->arResult['USERS']);
        }

        $rsCourse = CCourse::GetById($this->arParams['data']['COURSE_ID']);
        if ($course = $rsCourse->Fetch()) {
            $this->arResult['COURSE_NAME'] = $course['NAME'];
        }

        $this->includeComponentTemplate();
    }

    private function getData($filter)
    {
        $userList = self::getUserList(['ID' => array_values($filter)]);
        foreach ($userList as $key => $user) {
            if (!empty($user['UF_DEPARTMENT'])) {
                foreach ($user['UF_DEPARTMENT'] as $value) {
                    $rowsDep = \CIBlockSection::GetByID($value);
                    while ($rowDep = $rowsDep->fetch()) {
                        $userDepartments[$key][] = $rowDep['NAME'];
                    }
                }
            }
        }

        $this->arResult['DATA'] = [
            'USERS' => $userList,
            'DEPARTMENTS' => $userDepartments
        ];
    }

    /**
     * Get user data list
     *
     * @return array
     * @throws ArgumentException
     * @throws ObjectPropertyException
     * @throws SystemException
     */
    private function getUserList($filter): array
    {
        $userList = [];
        $res = UserTable::getList([
            'select' => [
                'ID',
                'NAME',
                'SECOND_NAME',
                'LAST_NAME',
                'LOGIN',
                'PERSONAL_PHOTO',
                'PERSONAL_GENDER',
                'WORK_POSITION',
                'DATE_REGISTER',
                'PERSONAL_BIRTHDAY',
                'PERSONAL_CITY',
                'EMAIL',
                'UF_INTERESTS',
                'UF_DEPARTMENT'
            ],
            'filter' => $filter
        ]);
        while ($row = $res->fetch()) {
            if (empty($row["PERSONAL_PHOTO"])) {
                switch ($row["PERSONAL_GENDER"]) {
                    case "M":
                        $suffix = "male";
                        break;
                    case "F":
                        $suffix = "female";
                        break;
                    default:
                        $suffix = "unknown";
                }
                $row["PERSONAL_PHOTO"] = CFile::GetPath(
                    Option::get("socialnetwork", "default_user_picture_" . $suffix, false, SITE_ID)
                );
            } else {
                $row["PERSONAL_PHOTO"] = CFile::GetPath($row['PERSONAL_PHOTO']);
            }
            switch ($row["PERSONAL_GENDER"]) {
                case "M":
                    $gender = Loc::getMessage('MALE');
                    break;
                case "F":
                    $gender = Loc::getMessage('FEMALE');
                    break;
                default:
                    $gender = Loc::getMessage('UNKNOWN');
            }

            $userList[$row['ID']] = [
                'ID' => $row['ID'],
                'NAME' => \CUser::FormatName(CSite::GetNameFormat(false), [
                    "NAME" => $row["NAME"],
                    "LAST_NAME" => $row["LAST_NAME"],
                ]),
                "PERSONAL_PHOTO" => $row["PERSONAL_PHOTO"],
                'WORK_POSITION' => $row['WORK_POSITION'],
                'UF_DEPARTMENT' => $row['UF_DEPARTMENT']
            ];
        }
        return $userList;
    }

}
