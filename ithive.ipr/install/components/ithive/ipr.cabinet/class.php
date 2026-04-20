<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Main\ArgumentException;
use Bitrix\Main\LoaderException;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\ObjectPropertyException;
use Bitrix\Main\SystemException;
use Bitrix\Main\UserTable;
use Bitrix\Main\Config\Option;
use Bitrix\Main\Loader;
use IPR\Action;
use IPR\Competency;
use IPR\Element;
use IPR\History;
use IPR\Position;
use Bitrix\Main\Text;
use Ipr\API\Ipr\Ipr;
use Bitrix\Iblock\Component\ElementList;
use Bitrix\Iblock\ElementTable;
use Bitrix\Main\Engine\Contract\Controllerable;

/**
 * @global CUser $USER
 * @global CMain $APPLICATION
 * @global CIntranetToolbar $INTRANET_TOOLBAR
 */

Loc::loadMessages(__FILE__);

if (!Loader::includeModule('ithive.ipr')) {
    ShowError(Loc::getMessage('IPR_MODULE_NOT_INSTALLED'));
    return;
}

/**
 *
 */
class IprCabinetComponent extends ElementList implements Controllerable
{
    /**
     * @var array
     */
    protected $arFilter = [];

    /**
     * @return array
     */
    public function configureActions()
    {
        return [
            'addActioninIpr' => [
                'prefilters' => [],
            ],
        ];
    }

    /**
     * Execute component
     *
     * @return void
     */
    public function executeComponent()
    {
        Loader::IncludeModule('intranet');
        Loader::IncludeModule('learning');
        CPageOption::SetOptionString("main", "nav_page_in_session", "N");
        global $USER;
        $this->arResult["USER_ID"] = $USER->GetID();
        $this->arResult["FILTER"] = $this->request->getValues()["filter"];
        $this->prepareUserPrograms();
        $this->getUserIfo();
        $this->prepareFilters();

        $this->arResult['DONE'] = Action::getUserLastMonthClosed($this->arResult["USER_ID"]);
        $this->arResult['CHECK_RECOMENDS'] = $this->getRecomends();

        if ($this->arResult["FILTER"]["recommend"] == "Y" || (!empty($this->arResult['CHECK_RECOMENDS']) && empty(
                $this->getActionsList()
                ))) {
            $this->arResult["FILTER"]["recommend"] = "Y";
            $this->arResult['ACTIONS'] = $this->getRecomends("Y");
        } else {
            $this->getActionsList();
        }
        $this->IncludeComponentTemplate();
    }

    /**
     * @return string[]
     */
    protected function getCacheKeys()
    {
        return array(
            'NAV_CACHED_DATA',
            'NAV_STRING',
        );
    }

    /**
     * @param $arFilter
     * @return void
     * @throws ArgumentException
     * @throws ObjectPropertyException
     * @throws SystemException
     */
    protected function getUserIfo($arFilter = array())
    {
        if (empty($arFilter)) {
            $arFilter = ["ID" => $this->arResult["USER_ID"]];
        }

        $this->arResult['IPR']["USER"] = UserTable::getList([
            "select" => [
                "ID",
                "WORK_POSITION",
                "UF_POSITION",
                "UF_COMPETENTIES",
                "UF_COMP_SUPPORT",
                "ID",
                "ID",
                "ACTIVE",
                "NAME",
                "LOGIN",
                "LAST_NAME",
                "SECOND_NAME",
                "WORK_POSITION",
                "PERSONAL_PHOTO"
            ],
            "filter" => $arFilter
        ])->Fetch();

        if (!empty($this->arResult['IPR']["USER"]["UF_POSITION"])) {
            $this->arResult['IPR']["USER"]['WORK_POSITION'] = Position::GetByID(
                $this->arResult['IPR']["USER"]["UF_POSITION"]
            );
        }
        if (!empty($this->arResult['IPR']["USER"]["PERSONAL_PHOTO"])) {
            $this->arResult['IPR']["USER"]["PERSONAL_PHOTO"] = $this->makeAvatar(
                $this->arResult['IPR']["USER"]["PERSONAL_PHOTO"]
            );
        }
    }

    /**
     * @param $photoID
     * @return string|null
     */
    protected function makeAvatar($photoID): ?string
    {
        if (empty($photoID)) {
            return null;
        }

        $avatar = CFile::resizeImageGet(
            $photoID,
            ['width' => 100, 'height' => 100],
            BX_RESIZE_IMAGE_EXACT,
            false
        );

        return !empty($avatar['src']) ? $avatar['src'] : null;
    }


    /**
     * @return false|void
     */
    protected function prepareFilters()
    {
        //region get recomented and requered
        $this->arResult['FILTER_ITEMS'] = array(
            'REQUERED' => array(
                'ATTRIBUTE' => 'filterRequered',
                'ACTIVE' => false,
                'NAME' => Loc::getMessage('IPR_CABINET_ACTIONS_FILTER_REQUERED'),
            ),
            'RECOMEND' => array(
                'ID' => 'Y',
                'ATTRIBUTE' => 'filterRecomend',
                'ACTIVE' => false,
                'NAME' => Loc::getMessage('IPR_CABINET_ACTIONS_FILTER_RECOMEND')
            )
        );
        //endregion

        //region geilter Types
        $this->arResult['FILTER_ITEMS_TYPES'][] = [
            'ID' => "ALL",
            'TEXT' => Loc::getMessage('IPR_CABINET_ACTIONS_FILTER_ALL'),
            'ON_CLICK' => "BX.IPR.User.Manager.prototype.prepeaRequest('', 'ALL', 'ALL', '" . $this->arResult["FILTER"]["recommend"] . "', event);",
            'IS_ACTIVE' => ((empty($this->arResult["FILTER"]['type']) || $this->arResult["FILTER"]['type'] == "ALL") ? true : false)
        ];

        $this->arResult["arActionTypes"] = [];
        $property_enums = CIBlockPropertyEnum::GetList([],
            ["IBLOCK_ID" => Option::get("ithive.ipr", "ipr_iblock_actions_in_ipr"), "CODE" => "TYPE"]);
        $selectedForReccomend = ['course', 'library', 'rmactions'];
        while ($enum_fields = $property_enums->GetNext()) {
            if (!in_array($enum_fields['XML_ID'], $selectedForReccomend)) {
                continue;
            }
            $this->arResult["arActionTypes"][$enum_fields['ID']] = $enum_fields['XML_ID'];
            $this->arResult['FILTER_ITEMS_TYPES'][] = [
                'ID' => $enum_fields['XML_ID'],
                'IS_ACTIVE' => (($this->arResult["FILTER"]['type'] == $enum_fields['ID']) || ((empty($this->arResult["FILTER"]['type']) && $enum_fields['ID'] == "ALL")) || (($this->arResult["FILTER"]["recommend"] == "Y" && $enum_fields['ID'] == "ALL")) ? true : false),
                'TEXT' => Loc::getMessage('MY_EDUCATION_ACTION_' . $enum_fields['XML_ID']),
                'ON_CLICK' => 'BX.IPR.User.Manager.prototype.prepeaRequest("",' . $enum_fields["ID"] . ',"' . $enum_fields["XML_ID"] . '", "' . $this->arResult["FILTER"]["recommend"] . '", event);',
            ];
        }
        //endregion
        if (empty($this->arResult["COMPETENTIES"])) {
            return false;
        }
        //region filter dates
        $this->arResult['FILTER_DATE'] = array(
            "ALL" => [
                "COUNTER" => 0,
                "NAME" => Loc::getMessage('IPR_CABINET_ACTIONS_FILTER_ALL'),
            ],
            "DEADLINE" => [
                "COUNTER" => 0,
                "NAME" => Loc::getMessage('IPR_CABINET_ACTIONS_COUNTER_DEADLINE'),
            ],
            "WEEK" => [
                "COUNTER" => 0,
                "NAME" => Loc::getMessage('IPR_CABINET_ACTIONS_COUNTER_TOODAY'),
            ],
            "MONTH" => [
                "COUNTER" => 0,
                "NAME" => Loc::getMessage('IPR_CABINET_ACTIONS_COUNTER_7_DAYS'),
            ],
        );
        //endregion

        $date = new DateTime();
        $firsDateThisWeek = date("Y-m-d", strtotime('monday this week'));
        $lastDateThisWeek = date("Y-m-d", strtotime('sunday this week'));
        $dateThisMonthFirstDay = date("Y-m-d", strtotime('first day of this month'));
        $dateThisMonthLastDay = date("Y-m-d", strtotime('last day of this month'));
        $arActiveTypes = [];

        $this->arFilter = [
            "IBLOCK_ID" => Option::get("ithive.ipr", "ipr_iblock_actions_in_ipr"),
            "PROPERTY_COMP" => array_keys($this->arResult["COMPETENTIES"]),
            "PROPERTY_DATE_CLOSED" => false
        ];

        //region DATE filtern
        $dbActIprs = CIBlockElement::GetList(["PROPERTY_DATE_TO" => "ASC"],
            $this->arFilter,
            false,
            false,
            array("ID", "NAME", "PROPERTY_DATE_TO", "PROPERTY_TYPE", "PROPERTY_ACT_ID"));
        while ($dbActIpr = $dbActIprs->Fetch()) {
            if (!empty($dbActIpr["PROPERTY_DATE_TO_VALUE"])) {
                if ((strtotime($dbActIpr["PROPERTY_DATE_TO_VALUE"]) < strtotime($date->format("Y-m-d")))) {
                    $this->arResult['FILTER_DATE']['DEADLINE']['COUNTER']++;
                }

                if (strtotime($dbActIpr["PROPERTY_DATE_TO_VALUE"]) >= strtotime($firsDateThisWeek) && strtotime(
                        $dbActIpr["PROPERTY_DATE_TO_VALUE"]
                    ) <= strtotime($lastDateThisWeek)) {
                    $this->arResult['FILTER_DATE']['WEEK']['COUNTER']++;
                }

                if ((strtotime($dbActIpr["PROPERTY_DATE_TO_VALUE"]) >= strtotime($dateThisMonthFirstDay)) && strtotime(
                        $dbActIpr["PROPERTY_DATE_TO_VALUE"]
                    ) <= strtotime($dateThisMonthLastDay)) {
                    $this->arResult['FILTER_DATE']['MONTH']['COUNTER']++;
                }
            }

            $this->arResult["TEMP_ACTIONS"][$this->arResult["arActionTypes"][$dbActIpr["PROPERTY_TYPE_ENUM_ID"]]][] = $dbActIpr["PROPERTY_ACT_ID_VALUE"];
        }
        //endregion


        //region TYPE filter
        if (!empty($this->arResult["FILTER"]['date']) && $this->arResult["FILTER"]['date'] == "DEADLINE") {
            $this->arFilter["<PROPERTY_DATE_TO"] = $date->format("Y-m-d");
        }
        if (!empty($this->arResult["FILTER"]['date']) && $this->arResult["FILTER"]['date'] == "WEEK") {
            $this->arFilter[">=PROPERTY_DATE_TO"] = $firsDateThisWeek;
            $this->arFilter["<=PROPERTY_DATE_TO"] = $lastDateThisWeek;
        }

        if (!empty($this->arResult["FILTER"]['date']) && $this->arResult["FILTER"]['date'] == "MONTH") {
            $this->arFilter[">=PROPERTY_DATE_TO"] = $dateThisMonthFirstDay;
            $this->arFilter["<=PROPERTY_DATE_TO"] = $dateThisMonthLastDay;
        }
        // if (!empty($this->arResult["FILTER"]['requered']))
        //     $this->arFilter["PROPERTY_NEC"] = $this->arResult["FILTER"]['requered'];

        $dbActIprs = CIBlockElement::GetList(["PROPERTY_DATE_TO" => "ASC"],
            $this->arFilter,
            false,
            false,
            array("ID", "PROPERTY_TYPE", "PROPERTY_NEC", "DATE_CREATE"));
        while ($dbActIpr = $dbActIprs->Fetch()) {
            //region activate filter requered
            /* if ($dbActIpr["PROPERTY_NEC_ENUM_ID"] && !$this->arResult['FILTER_ITEMS']['REQUERED']['ACTIVE']) {
                 $this->arResult['FILTER_ITEMS']['REQUERED']["ID"] = $dbActIpr["PROPERTY_NEC_ENUM_ID"];
                 $this->arResult['FILTER_ITEMS']['REQUERED']['ACTIVE'] = true;
             }*/
            //endregion

            $arActiveTypes[$this->arResult["arActionTypes"][$dbActIpr["PROPERTY_TYPE_ENUM_ID"]]] = $dbActIpr["PROPERTY_TYPE_ENUM_ID"];
        }
        //endregion

        //region activate filter types
        if (!empty($arActiveTypes)) {
            foreach ($this->arResult['FILTER_ITEMS_TYPES'] as $key => $arFilter) {
                if (!$arActiveTypes[$arFilter["ID"]] && $arFilter["ID"] != 'ALL' && $this->arResult["FILTER"]["recommend"] != "Y") {
                    unset($this->arResult['FILTER_ITEMS_TYPES'][$key]);
                }
            }
        }
        //region remove all filter

        if (!empty($this->arResult['FILTER_ITEMS_TYPES']) && count($this->arResult['FILTER_ITEMS_TYPES']) == 1) {
            unset($this->arResult['FILTER_ITEMS_TYPES']);
        } else {
            if (!empty($arActiveTypes)) {
                $this->arResult['FILTER_ITEMS']['REQUERED']['ACTIVE'] = true;
            }
        }
        //endregion

        if (!empty($this->arResult["FILTER"]['type']) && ((!empty($this->arResult["FILTER"]['type'])) && $this->arResult["FILTER"]['type'] != "ALL")) {
            $this->arFilter["PROPERTY_TYPE"] = $this->arResult["FILTER"]['type'];
        }
        //endregion


    }

    /**
     * @return false|void
     * @throws LoaderException
     */
    protected function prepareUserPrograms()
    {
       $this->arResult["USER_PROGRAMS"] = Ipr::getUserPrograms($this->arResult["USER_ID"], ["NEW", "SOGL", "WORK", "FINISHED", 'SOGL_RES']);
        if (empty($this->arResult["USER_PROGRAMS"]) ) {
            $this->arResult["FILTER"]["recommend"] = "Y";
            return false;
        }

        $this->arResult["COUNT_ACTIVE_PROGRAMS"] = 0;
        $this->arResult["COUNT_FINISH_PROGRAMS"] = 0;
        $statusFinishedId = Ipr::getIblockIprPropertyStatusId("FINISHED");

        foreach ($this->arResult["USER_PROGRAMS"] as $key => &$program) {
            if ($program["PROPERTY_STATUS_ENUM_ID"] == $statusFinishedId) {
                $program["IS_FINISHED"] = "Y";
                $this->arResult["COUNT_FINISH_PROGRAMS"]++;
            } else {
                $programFinishDate = new DateTime($program["PROPERTY_FINISH_DATE_VALUE"]);
                $programFinishDate = $programFinishDate->getTimestamp();

                $currentDate = new DateTime(date("d.m.Y"));
                $currentDate = $currentDate->getTimestamp();

                if ($programFinishDate < $currentDate) {
                    $program["PROGRAM_OVERDUE"] = "Y";
                }

                $this->arResult["COUNT_ACTIVE_PROGRAMS"]++;
            }
        }

        $programsInProgress = [];
        foreach ($this->arResult["USER_PROGRAMS"] as $key => $userProgram) {
            if ($userProgram['IS_FINISHED'] !== 'Y') {
                $programsInProgress[$key] = $userProgram;
            }
        }
        if (!empty($programsInProgress)) {
            $dbCompIprs = CIBlockElement::GetList([],
                ["IBLOCK_CODE" => "ipr_comp", "PROPERTY_IPR" => array_keys($programsInProgress)],
                false,
                false,
                ["ID"]);
            while ($dbCompIpr = $dbCompIprs->Fetch()) {
                $this->arResult["COMPETENTIES"][$dbCompIpr["ID"]] = $dbCompIpr["ID"];
            }
        } else {
            $this->arResult["FILTER"]["recommend"] = "Y";
        }
    }


    /**
     * @return array|mixed|void
     * @throws LoaderException
     */
    protected function getActionsList()
    {
        if (empty($this->arResult['IPR'])) {
            return [];
        }

        $uri = new Bitrix\Main\Web\Uri($this->arParams['CURRENT_BASE_PAGE']);

        //region get Actions list
        if ($this->arResult["COMPETENTIES"]) {
            $dbActIprs = CIBlockElement::GetList(["PROPERTY_DATE_TO" => "ASC"], $this->arFilter, false, array(
                "nPageSize" => 10,
                "bShowAll" => false,
            ));

            while ($dbActIpr = $dbActIprs->GetNextElement()) {
                $arActIpr = $dbActIpr->GetFields();
                $arActIpr["PROPERTIES"] = $dbActIpr->GetProperties();
                $arActIpr["INFO"] = Action::getActionInfo($arActIpr);
                $arActIpr['URL'] = $this->getActionUrl($arActIpr["PROPERTIES"]['TYPE']['VALUE_XML_ID'], $arActIpr);
                if ($arActIpr["PROPERTIES"]["ADDED_AFTER_START"]["VALUE_XML_ID"] == "Y") {
                    $this->arResult['IPR']['NEW_ACTIONS'][$arActIpr['ID']] = $arActIpr;
                }
                $this->arResult["ACTIONS"][$arActIpr['ID']] = $arActIpr;
            }

            $uri->addParams(array("filter" => $this->arResult["FILTER"]));
            if ($dbActIprs) {
                $this->initNavStrings($dbActIprs, $uri);
            }
            Element::checkIsEvents($this->arResult["ACTIONS"]);
            return $this->arResult["ACTIONS"];
        }
        //endregion
    }

    /**
     * @param $arTypePropVal
     * @param $arAction
     * @return string
     */
    protected function getActionUrl($arTypePropVal, $arAction)
    {
        if ($arTypePropVal == "test") {
        }
        $url = '';
        switch ($arTypePropVal) {
            case "course":
                $url = "/university/learning/course.php?COURSE_ID=" . $arAction["PROPERTIES"]["ACT_ID"]["VALUE"];
                break;
            case "test":
                $resTest = CTest::GetByID($arAction["PROPERTIES"]["ACT_ID"]["VALUE"])->fetch();
                $url = "/university/learning/course.php?COURSE_ID=" . $resTest["COURSE_ID"] . "&TEST_ID=" . $arAction["PROPERTIES"]["ACT_ID"]["VALUE"];
                break;
            case "task":
                $url = "/company/personal/user/" . $this->arResult["USER_ID"] . "/tasks/task/view/" . $arAction["PROPERTIES"]["ACT_ID"]["VALUE"] . "/";
                break;
            case "library":
                $url = "/library/" . $arAction["PROPERTIES"]["ACT_ID"]["VALUE"] . "/";
                break;
            case "project":
                $url = "/workgroups/group/" . $arAction["PROPERTIES"]["ACT_ID"]["VALUE"] . "/";
                break;
            case "events":
                $url = "/company/personal/user/" . $this->arResult["USER_ID"] . "/calendar/?EVENT_ID=" . $arAction["PROPERTIES"]["EVENT_ID"]["VALUE"];
                break;
            case "others":
                $url = "/company/personal/user/" . $this->arResult["USER_ID"] . "/calendar/?EVENT_ID=" . $arAction["PROPERTIES"]["EVENT_ID"]["VALUE"];
                break;
            case "rmactions":
                $url = "";
                break;
        }

        return $url;
    }

    /**
     * @param $flag
     * @return array
     */
    protected function getRecomends($flag = "N")
    {
        $arPositions = Position::GetUserProspectPositions($this->arResult["USER_ID"]);

        $arActions = [];
        $arComps = [];

        if (!empty($arPositions) && !empty($this->arResult["USER_PROGRAMS"])) {
            foreach ($this->arResult["USER_PROGRAMS"] as $ID => $USER_PROGRAM) {
                foreach ($arPositions as $key => $arPosition) {
                    $arReq = Position::GetCompList($key, $this->arResult["USER_ID"], $ID);
                    $arRec = Position::GetCompRecomendedList($key, $ID, $this->arResult["USER_ID"]);
                    $arTemp = array_merge($arReq, $arRec);
                    $arComps = array_merge($arComps, $arTemp);
                }
            }

            if (!empty($arComps)) {
                foreach ($arComps as $arComp) {
                    $arActions = array_merge($arActions, Competency::GetReqBookList($arComp['ID']));
                    $arActions = array_merge($arActions, Competency::GetReqCourseList($arComp['ID']));
                    $arActions = array_merge($arActions, Competency::GetReqEventList($arComp['ID']));
                    $arActions = array_merge($arActions, Competency::GetReqSelfEdList($arComp['ID']));
                    $arActions = array_merge($arActions, Competency::GetRecomBookList($arComp['ID']));
                    $arActions = array_merge($arActions, Competency::GetRecomCourseList($arComp['ID']));
                    $arActions = array_merge($arActions, Competency::GetRecomEventList($arComp['ID']));
                    $arActions = array_merge($arActions, Competency::GetRecomSelfEdList($arComp['ID']));

                    if (!empty($arActions) && $flag != "Y") {
                        break;
                    }
                }
            }
        } elseif (!empty($this->arResult['IPR']["USER"]["UF_POSITION"])) {
            $arReq = $this->arResult['IPR']["USER"]['WORK_POSITION']['PROPERTIES']['COMP_REQ']['VALUE'];
            $arRec = $this->arResult['IPR']["USER"]['WORK_POSITION']['PROPERTIES']['COMP_RECOM']['VALUE'];
            $comps = is_array(
                $this->arResult['IPR']["USER"]['UF_COMPETENTIES']
            ) ? $this->arResult['IPR']["USER"]['UF_COMPETENTIES'] : [];
            $compsSupport = is_array(
                $this->arResult['IPR']["USER"]['UF_COMP_SUPPORT']
            ) ? $this->arResult['IPR']["USER"]['UF_COMP_SUPPORT'] : [];
            $arComps = array_diff(array_merge(($arReq) ? $arReq : [], ($arRec) ? $arRec : []), $comps, $compsSupport);

            if ($arComps) {
                $dbComps = CIBlockElement::GetList([],
                    [
                        "IBLOCK_ID" => Option::get("ithive.ipr", "ipr_iblock_competenties"),
                        "ID" => $arComps,
                        "ACTIVE" => "Y"
                    ],
                    false,
                    false);
                while ($res = $dbComps->GetNextElement()) {
                    $arComp = $res->GetFields();
                    $arActions = array_merge($arActions, Competency::GetReqBookList($arComp['ID']));
                    $arActions = array_merge($arActions, Competency::GetReqCourseList($arComp['ID']));
                    $arActions = array_merge($arActions, Competency::GetReqEventList($arComp['ID']));
                    $arActions = array_merge($arActions, Competency::GetReqSelfEdList($arComp['ID']));
                    $arActions = array_merge($arActions, Competency::GetRecomBookList($arComp['ID']));
                    $arActions = array_merge($arActions, Competency::GetRecomCourseList($arComp['ID']));
                    $arActions = array_merge($arActions, Competency::GetRecomEventList($arComp['ID']));
                    $arActions = array_merge($arActions, Competency::GetRecomSelfEdList($arComp['ID']));

                    if (!empty($arActions) && $flag != "Y") {
                        break;
                    }
                }
            }
        }

        if ($flag == "Y" && !empty($arActions)) {
            foreach ($arActions as $key => $arAction) {
                if (!empty($this->arResult["TEMP_ACTIONS"][$arAction['PROPERTIES']['TYPE']['VALUE_XML_ID']]) && in_array(
                        $arAction['PROPERTIES']['ACT_ID']['VALUE'],
                        $this->arResult["TEMP_ACTIONS"][$arAction['PROPERTIES']['TYPE']['VALUE_XML_ID']]
                    )) {
                    unset ($arActions[$key]);
                    continue;
                }
                $arActions[$key]["INFO"] = $arAction;
                $arActions[$key]['URL'] = $this->getActionUrl(
                    $arAction["PROPERTIES"]['TYPE']['VALUE_XML_ID'],
                    $arAction
                );
            }

            //delete duble
            $arActions = array_unique($arActions, SORT_REGULAR);
        }

        if (!empty($arActions)) {
            $this->arResult['FILTER_ITEMS']['RECOMEND']['ACTIVE'] = true;
        }

        return $arActions;
    }

    /**
     * @param CIBlockResult $elementIterator
     * @param $uri
     * @return void
     */
    protected function initNavStrings(CIBlockResult $elementIterator, $uri)
    {
        $navComponentParameters = array();

        $uri->deleteParams(array(
            'PAGEN_' . $elementIterator->NavNum,
            'SIZEN_' . $elementIterator->NavNum,
            'SHOWALL_' . $elementIterator->NavNum,
            'PHPSESSID',
            'clear_cache',
            'bitrix_include_areas'
        ));
        $navComponentParameters['BASE_LINK'] = $uri->getUri();

        $this->arResult['NAV_STRING'] = $elementIterator->GetPageNavStringEx(
            $navComponentObject,
            $this->arParams['PAGER_TITLE'],
            'round',
            false,
            $this,
            $navComponentParameters
        );
        $this->arResult['NAV_CACHED_DATA'] = $navComponentObject->GetTemplateCachedData();
        $this->arResult['NAV_RESULT'] = $elementIterator;
        $this->arResult['NAV_PARAM'] = $navComponentParameters;
    }

    /**
     * @param $DATA
     * @return mixed
     * @throws LoaderException
     */
    public function addActioninIprAction($DATA)
    {
        global $USER;
        $this->arResult["USER_ID"] = $USER->GetID();
        $this->prepareUserPrograms();

        $ActionIbID = Option::get("ithive.ipr", "ipr_iblock_actions_in_ipr");
        $userName = $GLOBALS["USER"]->GetFullName() ? $GLOBALS["USER"]->GetFullName() : $GLOBALS["USER"]->GetLogin();
        $el = new CIBlockElement();
        $typeID = CIBlockPropertyEnum::GetList([], ["IBLOCK_ID" => $ActionIbID, "XML_ID" => $DATA["typeXml"]]
        )->GetNext()['ID'];
        $arProps = [
            "ACT_ID" => $DATA["id"],
            "TYPE" => $typeID,
            "USER" => $this->arResult["USER_ID"]
        ];
        $arAction["PROPERTIES"]["TYPE"]["VALUE_XML_ID"] = $DATA["typeXml"];
        $arAction["PROPERTIES"]["ACT_ID"]["VALUE"] = $DATA["id"];
        $arActionInfo = Action::getActionInfo($arAction);
        $arFields = [
            "MODIFIED_BY" => $this->arResult["USER_ID"],
            "IBLOCK_ID" => $ActionIbID,
            "NAME" => "{$userName} - {$arActionInfo["NAME"]}",
            "ACTIVE" => "Y",
            "PREVIEW_TEXT" => $arActionInfo["PREVIEW_TEXT"],
            "PREVIEW_TEXT_TYPE" => "html",
            "PROPERTY_VALUES" => $arProps,
        ];

        $selfComp = Competency::GetByCode("selfeducation")['ID'];


        if (!empty($this->arResult["USER_PROGRAMS"])) {
            $this->arResult["USER_PROGRAMS"] = array_shift($this->arResult["USER_PROGRAMS"]);
            $arIprComps = Element::GetCompRealIDList($this->arResult["USER_PROGRAMS"]["ID"]);
            if (!in_array($selfComp, $arIprComps)) {
                $arProps["IPR"] = $this->arResult["USER_PROGRAMS"]["ID"];
                $compID = $arProps["COMP"] = Element::CreateCompetency(
                    $this->arResult["USER_PROGRAMS"]["ID"],
                    $selfComp,
                    $arProps
                );
            } else {
                $compID = $arProps["COMP"] = CIBlockElement::GetList([],
                    [
                        "IBLOCK_CODE" => "ipr_comp",
                        "PROPERTY_COMPETENCY" => $selfComp,
                        "PROPERTY_IPR" => $this->arResult["USER_PROGRAMS"]["ID"]
                    ],
                    false,
                    false,
                    array("ID"))->Fetch()['ID'];
            }

            if ($compID > 0) {
                Element::setDefaultPropertyValues($ActionIbID, $arProps);
                $arFields["PROPERTY_VALUES"] = $arProps;
                $iprActId = $el->Add($arFields);
                History::Save($iprActId, "ipr_actions", "create", $arProps);
            }
        } else { // create programs
            $positionId = '';
            $arPositions = Position::GetList([
                'CODE' => 'COMPANY_COMPETENCY',
            ]);
            if (!empty($arPositions) && count($arPositions)) {
                $positionId = array_values($arPositions)[0]["ID"];
            }
            $iprID = Element::CreateCompanyCompetence(
                $positionId,
                COption::GetOptionString("ithive.ipr", "ipr_section_corp_competenties"),
                [$selfComp],
                $this->arResult["USER_ID"],
                array("COMPANY_COMPETENCY" => Loc::getMessage("CORP_COMP_EVOLUTION"))
            );

            $this->arResult["USER_PROGRAMS"]["ID"] = $iprID;
            $compID = $arProps["COMP"] = CIBlockElement::GetList([],
                ["IBLOCK_CODE" => "ipr_comp", "PROPERTY_COMPETENCY" => $selfComp, "PROPERTY_IPR" => $iprID],
                false,
                false,
                array("ID"))->Fetch()['ID'];

            if ($compID > 0) {
                Element::setDefaultPropertyValues($ActionIbID, $arProps);
                $arFields["PROPERTY_VALUES"] = $arProps;
                $iprActId = $el->Add($arFields);
                History::Save($iprActId, "ipr_actions", "create", $arProps);
            }
        }

        return $this->arResult["USER_PROGRAMS"]["ID"];
    }
}