<?php

if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Main\Config\Option;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\UserTable;

CModule::IncludeModule('ithive.ipr');
CModule::IncludeModule('learning');

function getSections($arFilter = [])
{
    CModule::IncludeModule("iblock");

    $structureID = Option::get('intranet', 'iblock_structure');
    if (empty($structureID)) {
        return;
    }
    $arFilter['IBLOCK_ID'] = $structureID;

    $dbSection = \CIBlockSection::GetList(
        [
            'LEFT_MARGIN' => 'ASC',
        ],
        array_merge(
            [
                'ACTIVE' => 'Y',
                'GLOBAL_ACTIVE' => 'Y'
            ],
            is_array($arFilter) ? $arFilter : []
        ),
        false,
        ["ID", "IBLOCK_SECTION_ID", "NAME", "CODE", "LEFT_MARGIN", "DEPTH_LEVEL"]
    );

    $arSections = [];
    while ($arSection = $dbSection->GetNext(true, false)) {
        $SID = $arSection['ID'];
        $PSID = (int)$arSection['IBLOCK_SECTION_ID'];
        $arLincs[$PSID]['CHILDS'][$SID] = $arSection;
        $arLincs[$SID] = &$arLincs[$PSID]['CHILDS'][$SID];
    }

    return array_shift($arLincs);
}

if (!isset($_REQUEST['COURSE_ID'])) {
    return;
}

$courseID = $_REQUEST['COURSE_ID'];
$arResult['TESTS'] = [];

$rsCourse = CCourse::GetById($courseID);
if ($course = $rsCourse->Fetch()) {
    $arResult['COURSE_NAME'] = $course['NAME'];
}

if (empty($_REQUEST['action'])) {

    $arFilter['COURSE_ID'] = $courseID;
    $arFilter['ACTIVE'] = 'Y';
    $arFilter['CHECK_PERMISSIONS'] = "Y";

    $rsTest = CTest::GetList(
        ["SORT" => "ASC"],
        $arFilter,
        []
    );

    while ($arTest = $rsTest->GetNext()) {
        $arResult['TESTS'][] = $arTest;
    }

    $arResult['STRUCTURE'] = getSections();
} elseif ($_REQUEST['action'] == "get_users") {
    CUtil::JSPostUnescape();

    if (isset($_REQUEST['DEPT_ID']) && $_REQUEST['DEPT_ID'] > 0) {
        $arFilter['COURSE_ID'] = $courseID;
        $arFilter['ACTIVE'] = 'Y';
        $arFilter['CHECK_PERMISSIONS'] = "Y";

        $rsTest = CTest::GetList(
            ["SORT" => "ASC"],
            $arFilter,
            []
        );

        while ($arTest = $rsTest->GetNext()) {
            $arResult['TESTS'][$arTest['ID']] = $arTest;
            $arResult['TEST_IDS'][$arTest['ID']] = $arTest['ID'];
        }

        $usersFilter = ['ACTIVE' => 'Y'];
        $usersFilter['UF_DEPARTMENT'][] = $_REQUEST['DEPT_ID'];

        if (isset($_REQUEST['subdevision']) && $_REQUEST['subdevision'] == "Y") {
            $subdevisions = CIntranetUtils::getSubStructure($_REQUEST['DEPT_ID']);
            if (!empty($subdevisions["DATA"])) {
                foreach ($subdevisions["DATA"] as $subdevision) {
                    $usersFilter['UF_DEPARTMENT'][] = $subdevision["ID"];
                }
            }
        }
        if (isset($_REQUEST['position']) && !empty($_REQUEST['position'])) {
            $usersFilter['%=WORK_POSITION'] = "%" . urldecode($_REQUEST['position']) . "%";
        }
        if (isset($_POST['user_name']) && !empty($_POST['user_name'])) {
            $usersFilter['%=FI'] = "%" . urldecode($_REQUEST['user_name']) . "%";
        }

        $resUsers = UserTable::getList([
            'filter' => $usersFilter,
            'select' => [
                'ID',
                'NAME',
                'LAST_NAME',
                'SECOND_NAME',
                'LOGIN',
                'WORK_POSITION',
                'INDEX.SEARCH_USER_CONTENT',
                'FI'
            ],
            'runtime' => [
                new \Bitrix\Main\Entity\ExpressionField('FI', 'CONCAT(" ", %s, " ", %s, " ")', ['LAST_NAME', 'NAME'])
            ]
        ]);

        if ($resUsers->getSelectedRowsCount() > 0) {
            ?>
            <div class="ithive-user-item">

                <input type="checkbox" onchange="BX.IPR.Courses.Selector.selectAllUsers(this);" id="select-all-users"
                       class="form-check-input">
                <label
                        style="font-family:'Open Sans';font-size: 13px;color:#000!important;margin-left:10px;margin-top:0px!important;margin-bottom:0px!important;"
                        class="label-indent"
                        for="select-all-users">
                    <?= Loc::getMessage("COURSES_SELECTOR_ALL") . " (" . $resUsers->getSelectedRowsCount() . ")"; ?>
                </label>

            </div>

            <?
            while ($arUser = $resUsers->fetch()) {
                $courseInIPR = false;
                $courseTo = '';
                $testsInIPR = false;
                $arTestsInIPR = [];

                $arIprList = \IPR\Element::GetUserList($arUser["ID"]);
                if (!empty($arIprList)) {
                    $arIPR = \IPR\Element::GetByID($arIprList['ID']);
                    foreach ($arIPR['COMPETENTIES'] as $arCompetency) {
                        if (is_array($arCompetency['ACTIONS']['course'])) {
                            foreach ($arCompetency['ACTIONS']['course'] as $arAction) {
                                if ($arAction['PROPERTIES']['ACT_ID']['VALUE'] == $courseID) {
                                    $courseInIPR = true;
                                    $courseTo = $arAction['PROPERTIES']['DATE_TO']['VALUE'];
                                }
                            }
                            if (is_array($arCompetency['ACTIONS']['test'])) {
                                foreach ($arCompetency['ACTIONS']['test'] as $arAction) {
                                    if (in_array($arAction['PROPERTIES']['ACT_ID']['VALUE'], $arResult['TEST_IDS'])) {
                                        $arTestsInIPR[$arAction['PROPERTIES']['ACT_ID']['VALUE']] = $arAction['PROPERTIES']['DATE_TO']['VALUE'];
                                    }
                                }
                            }
                        }
                    }
                    if (count($arResult['TEST_IDS']) == count($arTestsInIPR)) {
                        $testsInIPR = true;
                    }
                }

                ?>
                <div class="ithive-user-item">
                    <table class="ithive-user-table">
                        <tr>
                            <td width="29">
                                <input<?= ($courseInIPR || $testsInIPR ? " disabled" : ""); ?>
                                        type="checkbox" class="form-check-input tests-users" name="users[]" value="<?= $arUser["ID"]; ?>">
                            </td>
                            <td style="width: 280px;"><?php
                                $GLOBALS["APPLICATION"]->IncludeComponent(
                                    "bitrix:main.user.link",
                                    "ithive_ipr",
                                    [
                                        "ID" => $arUser["ID"],
                                        "HTML_ID" => "structure_list_" . $arUser["ID"],
                                        "NAME" => $arUser["NAME"],
                                        "LAST_NAME" => $arUser["LAST_NAME"],
                                        "SECOND_NAME" => $arUser["SECOND_NAME"],
                                        "LOGIN" => $arUser["LOGIN"],
                                        "WORK_POSITION" => $arUser["WORK_POSITION"],
                                        "PROFILE_URL" => $arUser["DETAIL_URL"],
                                        "PATH_TO_SONET_MESSAGES_CHAT" => "",
                                        "PATH_TO_CONPANY_DEPARTMENT" => "",
                                        "PATH_TO_VIDEO_CALL" => "",
                                        "USE_THUMBNAIL_LIST" => "Y",
                                        "THUMBNAIL_LIST_SIZE" => "52",
                                        "DATE_TIME_FORMAT" => "",
                                        "SHOW_LOGIN" => false,
                                        "DO_RETURN" => "N",
                                    ],
                                    false,
                                    ["HIDE_ICONS" => "Y"]
                                );
                                ?></td>
                            <td class="ithive-user-info">
                                <?php
                                if ($courseInIPR) {
                                    echo Loc::getMessage('COURSES_SELECTOR_COURSE_SETED') . "<br>" . Loc::getMessage(
                                            'COURSES_SELECTOR_DEADLINE_2'
                                        ) . ": " . $courseTo;
                                } elseif ($testsInIPR) {
                                    echo Loc::getMessage('COURSES_SELECTOR_TESTS_SETED') . ":<ul>";
                                    foreach ($arTestsInIPR as $testID => $dateTo) {
                                        ?>
                                        <li><?= $arResult['TESTS'][$testID]['NAME']; ?> - <?= Loc::getMessage(
                                            'COURSES_SELECTOR_DEADLINE_2'
                                        ); ?>: <?= $dateTo; ?></li><?
                                    }
                                    echo "</ul>";
                                } elseif (!empty($arTestsInIPR)) {
                                    echo Loc::getMessage('COURSES_SELECTOR_TESTS_SETED_2') . ":<ul>";
                                    foreach ($arTestsInIPR as $testID => $dateTo) {
                                        ?>
                                        <li><?= $arResult['TESTS'][$testID]['NAME']; ?> - <?= Loc::getMessage(
                                            'COURSES_SELECTOR_DEADLINE_2'
                                        ); ?>: <?= $dateTo; ?></li><?
                                    }
                                    echo "</ul>";
                                }
                                ?>
                            </td>
                        </tr>
                    </table>
                </div>
                <?
            }
        } else { ?>
            <div class="ithive-user-item"
                 style="font-family: 'Open Sans';font-style: normal;font-weight: 400;font-size: 13px;line-height: 18px;">
                <?= Loc::getMessage("COURSES_SELECTOR_NO_USERS") ?>
            </div>
            <?
        }
    }
}


if ($_REQUEST["IFRAME"] && empty($_REQUEST['action'])) {
    \IPR\Element::ShowIPRInFrame($this);
} elseif (empty($_REQUEST['action'])) {
    $this->IncludeComponentTemplate();
}