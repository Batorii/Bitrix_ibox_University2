<?php

namespace IPR;

use Bitrix\Main\ArgumentException;
use Bitrix\Main\Config\Option;
use Bitrix\Main\Loader;
use Bitrix\Main\LoaderException;
use Bitrix\Main\ObjectPropertyException;
use Bitrix\Main\SystemException;
use Bitrix\Iblock\ElementTable;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\UserTable;


/**
 * Class Competency
 *
 * @package IPR
 */
class Competency
{
    /**
     * get data of element by id
     *
     * @param $competencyId
     * @param bool $iprId
     *
     * @return array
     *
     * format:
     * [
     * 'ID' => 1,
     * 'ACTIVE' => 'Y',
     * 'NAME' => 'Name',
     * 'PROPERTIES' => []
     * ...
     * ]
     */
    public static function GetByID($competencyId, $iprId = false)
    {
        if (!Loader::includeModule("iblock") || (!intval($competencyId)))
            return [];

        $dbComp = \CIBlockElement::GetList(['SORT' => 'ASC', 'NAME' => 'ASC'], ["ID" => $competencyId])->GetNextElement();
        $arComp = $dbComp->GetFields();
        $arComp["PROPERTIES"] = $dbComp->GetProperties();

        return $arComp;
    }

    /**
     * get data of element by code
     *
     * @param $code
     *
     * @return array
     *
     * format:
     * [
     * 'ID' => 1,
     * 'ACTIVE' => 'Y',
     * 'NAME' => 'Name',
     * 'PROPERTIES' => []
     * ...
     * ]
     */
    public static function GetByCode($code)
    {
        if (!Loader::includeModule("iblock"))
            return [];

        $arComp = [];

        $dbComps = \CIBlockElement::GetList([], ["CODE" => $code]);
        while ($dbComp = $dbComps->GetNextElement()) {
            $arComp = $dbComp->GetFields();
            $arComp["PROPERTIES"] = $dbComp->GetProperties();
        }

        return $arComp;
    }

    /**
     * get list of competencies by name and section id
     *
     * @param $text
     * @param $categoryID
     * @param bool $iprID
     * @param bool $userId
     *
     * @return array
     *
     * format:
     * [
     * 13248 =>
     * [
     * 'ID' => 1,
     * 'NAME => 'Name'
     * ]
     * ]
     * @todo refactor method to UserTable
     *
     */
    public static function Search($text, $categoryID, $iprID = false, $userId = false)
    {
        if (!Loader::includeModule("iblock"))
            return [];

        $arUser["UF_COMPETENTIES"] = [];
        $ipcCompIDList = [];

        if ($userId)
            $arUser = \CUser::GetList($by, $order, ["ID" => $userId], ["SELECT" => ["UF_*"]])->Fetch();

        if ($iprID)
            $ipcCompIDList = \IPR\Element::GetCompIDList($iprID);

        $iblockEventsId = \CIBlock::GetList([], ["ID" => \Bitrix\Main\Config\Option::get("ithive.ipr", "ipr_iblock_competenties")])->Fetch()["ID"];

        $arFilter = ($_REQUEST["category"] != "none" && $_REQUEST["category"] != "recom")
            ? ["IBLOCK_ID" => $iblockEventsId, "ACTIVE_DATE" => "Y", "ACTIVE" => "Y", "NAME" => "%" . $text . "%", "SECTION_ID" => $categoryID]
            : ["IBLOCK_ID" => $iblockEventsId, "ACTIVE_DATE" => "Y", "ACTIVE" => "Y", "NAME" => "%" . $text . "%"];

        $dbComps = \CIBlockElement::GetList(['SORT' => 'ASC', 'NAME' => 'ASC'], $arFilter);
        while ($res = $dbComps->GetNextElement()) {
            $arComp = $res->GetFields();
            $arComp["PROPERTIES"] = $res->GetProperties();

            //We do not write down competencies that the user already has
            if (in_array($arComp["ID"], $arUser["UF_COMPETENTIES"]))
                continue;

            //We do not write down competencies that are already in the IPR
            if (in_array($arComp["ID"], $ipcCompIDList))
                continue;

            $arComps[$arComp["ID"]] = [
                "ID" => $arComp["ID"],
                "NAME" => $arComp["NAME"],
            ];
        }

        return $arComps;
    }

    /**
     * get list of required courses by competency
     *
     * @param $competencyId
     *
     * @return array
     *
     * format:
     * [
     * 59 =>
     * [
     * 'ID' => 1,
     * 'ACTIVE' => 'Y',
     * 'NAME' => 'Name',
     * 'PROPERTIES' => []
     * ...
     * ]
     * ]
     */
    public static function GetReqCourseList($competencyId)
    {
        if (!Loader::includeModule("learning"))
            return [];

        $arComp = self::GetByID($competencyId);
        $arCourses = [];

        if ($arComp["PROPERTIES"]["REQ_COUR"]["VALUE"]) {
            $res = \CCourse::GetList([], ["ACTIVE" => "Y", "ID" => $arComp["PROPERTIES"]["REQ_COUR"]["VALUE"]]);
            while ($arCourse = $res->GetNext()) {
                $arCourses[$arCourse["ID"]] = $arCourse;
                $arCourses[$arCourse["ID"]]['PROPERTIES']['TYPE']['VALUE_XML_ID'] = "course";
                $arCourses[$arCourse["ID"]]['PROPERTIES']['ACT_ID']['VALUE'] = $arCourse["ID"];
            }
        }

        return $arCourses;
    }

    /**
     * get list of required evolution actions by competency
     *
     * @param $competencyId
     *
     * @return array
     *
     * format:
     * [
     * 13645 =>
     * [
     * 'ID' => 1,
     * 'ACTIVE' => 'Y',
     * 'NAME' => 'Name',
     * 'PROPERTIES' => []
     * ...
     * ]
     * ]
     */
    public static function GetReqSelfEdList($competencyId)
    {
        if (!Loader::includeModule("iblock"))
            return [];

        $arActions = [];
        $dbActions = \CIBlockElement::GetList([], ["IBLOCK_CODE" => "ipr_rmactions", "PROPERTY_REQUIRED" => $competencyId]);
        while ($res = $dbActions->GetNextElement()) {
            $arAction = $res->GetFields();
            $arAction["PROPERTIES"] = $res->GetProperties();

            $arActions[$arAction["ID"]] = $arAction;
            $arActions[$arAction["ID"]]['PROPERTIES']['TYPE']['VALUE_XML_ID'] = "rmactions";
            $arActions[$arAction["ID"]]['PROPERTIES']['ACT_ID']['VALUE'] = $arAction["ID"];
        }

        return $arActions;
    }

    /**
     * get list of required events actions by competency
     *
     * @param $competencyId
     *
     * @return array
     *
     * format:
     * [
     * 13645 =>
     * [
     * 'ID' => 1,
     * 'ACTIVE' => 'Y',
     * 'NAME' => 'Name',
     * 'PROPERTIES' => []
     * ...
     * ]
     * ]
     */
    public static function GetReqEventList($competencyId)
    {
        if (!Loader::includeModule("iblock"))
            return [];

        $arEvents = [];
        $dbEvents = \CIBlockElement::GetList([], ["IBLOCK_CODE" => "ipr_events", "PROPERTY_REQUIRED" => $competencyId]);
        while ($res = $dbEvents->GetNextElement()) {
            $arEvent = $res->GetFields();
            $arEvent["PROPERTIES"] = $res->GetProperties();
            $arEvents[$arEvent["ID"]] = $arEvent;
            $arEvents[$arEvent["ID"]]['PROPERTIES']['TYPE']['VALUE_XML_ID'] = "events";
            $arEvents[$arEvent["ID"]]['PROPERTIES']['ACT_ID']['VALUE'] = $arEvent["ID"];
        }

        return $arEvents;
    }

    /**
     * get list of required books actions by competency
     *
     * @param $competencyId
     *
     * @return array
     *
     * format:
     * [
     * 13645 =>
     * [
     * 'ID' => 1,
     * 'ACTIVE' => 'Y',
     * 'NAME' => 'Name',
     * 'PROPERTIES' => []
     * ...
     * ]
     * ]
     */
    public static function GetReqBookList($competencyId)
    {
        if (!Loader::includeModule("iblock"))
            return [];

        $arBooks = [];

        $dbBooks = \CIBlockElement::GetList([], ["IBLOCK_CODE" => "ithive_library", "PROPERTY_REQUIRED" => $competencyId]);
        while ($res = $dbBooks->GetNextElement()) {
            $arBook = $res->GetFields();
            $arBook["PROPERTIES"] = $res->GetProperties();
            $arBooks[$arBook["ID"]] = $arBook;
            $arBooks[$arBook["ID"]]['PROPERTIES']['TYPE']['VALUE_XML_ID'] = "library";
            $arBooks[$arBook["ID"]]['PROPERTIES']['ACT_ID']['VALUE'] = $arBook["ID"];
        }

        return $arBooks;
    }

    /**
     * get list of recommend courses by competency
     *
     * @param $competencyId
     * @param string $find
     *
     * @return array
     *
     * format:
     * [
     * 13645 =>
     * [
     * 'ID' => 1,
     * 'ACTIVE' => 'Y',
     * 'NAME' => 'Name',
     * 'PROPERTIES' => []
     * ...
     * ]
     * ]
     */
    public static function GetRecomCourseList($competencyId, $find = "")
    {
        if (!Loader::includeModule("learning"))
            return [];

        $arComp = self::GetByID($competencyId);

        $arCourses = [];
        if ($arComp["PROPERTIES"]["RECOM_COUR"]["VALUE"]) {
            $res = \CCourse::GetList([], ["ACTIVE" => "Y", "ID" => $arComp["PROPERTIES"]["RECOM_COUR"]["VALUE"], "NAME" => "%" . $find . "%"]);
            while ($arCourse = $res->GetNext()) {
                $arCourses[$arCourse["ID"]] = $arCourse;
                $arCourses[$arCourse["ID"]]['PROPERTIES']['TYPE']['VALUE_XML_ID'] = "course";
                $arCourses[$arCourse["ID"]]['PROPERTIES']['ACT_ID']['VALUE'] = $arCourse["ID"];
            }
        }

        return $arCourses;
    }

    /**
     * get list of recommend evolution actions by competency
     *
     * @param $competencyId
     * @param string $find
     *
     * @return array
     *
     * format:
     * [
     * 13645 =>
     * [
     * 'ID' => 1,
     * 'ACTIVE' => 'Y',
     * 'NAME' => 'Name',
     * 'PROPERTIES' => []
     * ...
     * ]
     * ]
     */
    public static function GetRecomSelfEdList($competencyId, $find = "")
    {
        if (!Loader::includeModule("iblock"))
            return [];

        $arActions = [];
        $dbActions = \CIBlockElement::GetList([], ["IBLOCK_CODE" => "ipr_rmactions", "PROPERTY_RECOMMENDED" => $competencyId, "NAME" => "%" . $find . "%"]);
        while ($res = $dbActions->GetNextElement()) {
            $arAction = $res->GetFields();
            $arAction["PROPERTIES"] = $res->GetProperties();
            $arActions[$arAction["ID"]] = $arAction;
            $arActions[$arAction["ID"]]['PROPERTIES']['TYPE']['VALUE_XML_ID'] = "rmactions";
            $arActions[$arAction["ID"]]['PROPERTIES']['ACT_ID']['VALUE'] = $arAction["ID"];
        }

        return $arActions;
    }

    /**
     * get list of recommend events by competency
     *
     * @param $competencyId
     * @param string $find
     *
     * @return array
     *
     * format:
     * [
     * 13645 =>
     * [
     * 'ID' => 1,
     * 'ACTIVE' => 'Y',
     * 'NAME' => 'Name',
     * 'PROPERTIES' => []
     * ...
     * ]
     * ]
     */
    public static function GetRecomEventList($competencyId, $find = "")
    {
        if (!Loader::includeModule("iblock"))
            return [];

        $arEvents = [];
        $arEventsFilter = ["IBLOCK_CODE" => "ipr_events", "PROPERTY_RECOMMENDED" => $competencyId, "NAME" => "%" . $find . "%"];
        $dbEvents = \CIBlockElement::GetList([], $arEventsFilter);
        while ($res = $dbEvents->GetNextElement()) {
            $arEvent = $res->GetFields();
            $arEvent["PROPERTIES"] = $res->GetProperties();
            $arEvents[$arEvent["ID"]] = $arEvent;
            $arEvents[$arEvent["ID"]]['PROPERTIES']['TYPE']['VALUE_XML_ID'] = "events";
            $arEvents[$arEvent["ID"]]['PROPERTIES']['ACT_ID']['VALUE'] = $arEvent["ID"];
        }

        return $arEvents;
    }

    /**
     * get list of recommend books by competency
     *
     * @param $competencyId
     * @param string $find
     *
     * @return array
     *
     * format:
     * [
     * 13645 =>
     * [
     * 'ID' => 1,
     * 'ACTIVE' => 'Y',
     * 'NAME' => 'Name',
     * 'PROPERTIES' => []
     * ...
     * ]
     * ]
     */
    public static function GetRecomBookList($competencyId, $find = "")
    {
        if (!Loader::includeModule("iblock"))
            return [];

        $arBooks = [];
        $dbBooks = \CIBlockElement::GetList([], ["IBLOCK_CODE" => "ithive_library", "PROPERTY_RECOMMENDED" => $competencyId, "NAME" => "%" . $find . "%"]);
        while ($res = $dbBooks->GetNextElement()) {
            $arBook = $res->GetFields();
            $arBook["PROPERTIES"] = $res->GetProperties();
            $arBooks[$arBook["ID"]] = $arBook;
            $arBooks[$arBook["ID"]]['PROPERTIES']['TYPE']['VALUE_XML_ID'] = "library";
            $arBooks[$arBook["ID"]]['PROPERTIES']['ACT_ID']['VALUE'] = $arBook["ID"];
        }

        return $arBooks;
    }

    /**
     * get list of consult users by competency
     *
     * @todo refactor method to UserTable
     *
     * @param $competencyId
     * @param string $find
     * @param array $additionalFilter
     *
     * @return array
     *
     * format:
     * [
     * 1 =>
     * [
     * 'ID' => 1,
     * 'ACTIVE' => 'Y',
     * 'NAME' => 'Name'
     * ...
     * ]
     * ]
     * @todo refactor method to UserTable
     *
     */
    public static function GetConsultUsersList($competencyId, $find = "", $additionalFilter = [])
    {
        $arUsersList = [];

        $getListParams = [
            'select' => [
                'ID',
                'NAME',
                'LAST_NAME',
                'PERSONAL_PHOTO',
                'UF_DEPARTMENT',
            ],
            'filter' => [
                '=UF_COMP_SUPPORT' => $competencyId,
                '=ACTIVE' => 'Y',
            ],
        ];
        if ($find) {
            $getListParams['filter']['NAME'] = "%{$find}%";
        }
        if ($additionalFilter) {
            $getListParams['filter'][] = $additionalFilter;
        }
        $arUsers = UserTable::getList($getListParams);

        while ($arUser = $arUsers->Fetch()) {
            $arUsersList[$arUser["ID"]] = $arUser;
        }

        return $arUsersList;
    }

    /**
     * get list of target competency users by competency
     *
     * @todo refactor method to UserTable
     *
     * @param $competencyId
     * @param $additionalFilter
     *
     * @return array
     *
     * format:
     * [
     * 1 =>
     * [
     * 'ID' => 1,
     * 'ACTIVE' => 'Y',
     * 'NAME' => 'Name'
     * ...
     * ]
     * ]
     * @todo refactor method to UserTable
     *
     */
    public static function GetTargetUsersList($competencyId, $additionalFilter = [])
    {
        if (!Loader::includeModule("iblock"))
            return [];

        $arUsersList = [];
        // List of IPRs with this competency
        $iprList = [];
        $dbComps = \CIBlockElement::GetList(['SORT' => 'ASC', 'NAME' => 'ASC'], ["IBLOCK_CODE" => "ipr_comp", "PROPERTY_COMPETENCY" => $competencyId]);
        while ($res = $dbComps->GetNextElement()) {
            $arComp = $res->GetFields();
            $arComp["PROPERTIES"] = $res->GetProperties();
            $iprList[$arComp["PROPERTIES"]["IPR"]["VALUE"]] = $arComp["PROPERTIES"]["IPR"]["VALUE"];
        }

        $workStatusId = \CIBlockPropertyEnum::GetList([], ["IBLOCK_CODE" => "ipr", "CODE" => "STATUS", "XML_ID" => 'WORK'])->Fetch()["ID"];
        // List of users in IPRs
        if (!empty($iprList)) {
            foreach ($iprList as $iprId) {
                if ($dbIpr = \CIBlockElement::GetList(['SORT' => 'ASC', 'NAME' => 'ASC'], ["IBLOCK_CODE" => "ipr", "ID" => $iprId, "PROPERTY_STATUS" => $workStatusId])->GetNextElement()) {
                    $arIpr = $dbIpr->GetFields();
                    $arIpr["PROPERTIES"] = $dbIpr->GetProperties();
                    $arIprUsersList[] = $arIpr["PROPERTIES"]["SOTRUDNIK"]["VALUE"];
                }
            }
            if (!empty($arIprUsersList)) {
                $getListParams = [
                    'select' => [
                        '*',
                        'UF_DEPARTMENT',
                    ],
                    'filter' => [
                        '=ID' => $arIprUsersList,
                        '=ACTIVE' => 'Y',
                    ],
                ];
                if ($additionalFilter) {
                    $getListParams['filter'][] = $additionalFilter;
                }
                $arUsers = UserTable::getList($getListParams);
                while ($arUser = $arUsers->Fetch()) {
                    $arUsersList[$arUser["ID"]] = $arUser;
                }
            }
        }

        return $arUsersList;
    }

    /**
     * get list of owner competency users by competency
     *
     * @todo refactor method to UserTable
     *
     * @param $competencyId
     * @param $additionalFilter
     *
     * @return array
     *
     * format:
     * [
     * [
     * 'ID' => 1,
     * 'ACTIVE' => 'Y',
     * 'NAME' => 'Name'
     * ...
     * ]
     * ]
     * @todo refactor method to UserTable
     *
     */
    public static function getOwnersList($competencyId, $additionalFilter = [])
    {
        $ownersList = [];
        $getListParams = [
            'select' => [
                'ID',
                'NAME',
                'LAST_NAME',
                'PERSONAL_PHOTO',
                'UF_DEPARTMENT',
            ],
            'filter' => [
                '=UF_COMPETENTIES' => $competencyId,
                '=ACTIVE' => 'Y',
            ],
        ];
        if ($additionalFilter) {
            $getListParams['filter'][] = $additionalFilter;
        }
        $rsUsers = UserTable::getList($getListParams);

        while ($user = $rsUsers->fetch()) {
            $ownersList[$user['ID']] = $user;
        }

        return $ownersList;
    }

    /**
     * Get available indicator list from HB
     *
     * @return array
     * @throws ArgumentException
     * @throws ObjectPropertyException
     * @throws SystemException
     * @throws LoaderException
     */
    public static function getAvailableIndicatorList(): array
    {
        $indicatorAvailableList = [];

        if (!Loader::includeModule('ithive.assessment360'))
            return $indicatorAvailableList;

        $query = Common::getEntityDataClassHB('IthiveAssessmentIndicators')::getList([
            'select' => [
                'ID',
                'UF_XML_ID',
                'UF_NAME',
                'UF_FULL_DESCRIPTION'
            ]
        ]);
        while ($item = $query->fetch()) {
            $indicatorAvailableList[$item['UF_XML_ID']] = $item;
        }
        return $indicatorAvailableList;
    }

    /**
     * Get competence indicators
     *
     * @param array $competenceIdList
     * @return array
     */
    public static function getIndicatorsDataForCompetence(array $competenceIdList = []): array
    {
        $competenceIndicatorRelation = [];
        $filter = [];
        $filter['IBLOCK_ID'] = Option::get('ithive.ipr', 'ipr_iblock_competenties');
        if ($competenceIdList) {
            $filter['ID'] = $competenceIdList;
        }
        $query = \CIBlockElement::GetList(
            ['SORT' => 'ASC', 'NAME' => 'ASC'],
            $filter,
            false,
            false,
            [
                'ID',
                'IBLOCK_ID',
                'PROPERTY_INDICATORS',
                'PROPERTY_INDICATORS_ENABLE_POINTS'
            ]
        );
        while ($item = $query->Fetch()) {
            $competenceIndicatorRelation[$item['ID']] = $item;
        }
        return $competenceIndicatorRelation;
    }

    /**
     * Get sanitized and prepared indicators for competences
     *
     * @param array $competenceIndicatorRelation
     * @return array
     * @throws ArgumentException
     * @throws LoaderException
     * @throws ObjectPropertyException
     * @throws SystemException
     *
     * format: [
     *     13210 => [
     *         0 => [
     *             ID => 1,
     *             UF_NAME => Benevolence,
     *             UF_FULL_DESCRIPTION => Some info text
     *             VALUE => 5.22
     *         ], ...
     *     ], ...
     * ]
     */
    public static function getPreparedCompetenceIndicatorsData(array $competenceIndicatorRelation = []): array
    {
        if (!$competenceIndicatorRelation) {
            $competenceIndicatorRelation = self::getIndicatorsDataForCompetence();
        }
        $indicatorAvailableList = self::getAvailableIndicatorList();


        $preparedCompetenceIndicatorsData = [];
        foreach ($competenceIndicatorRelation as $competenceId => $data) {
            $indicatorItems = [];
            if (!$data['PROPERTY_INDICATORS_ENABLE_POINTS_VALUE']) {
                # WEIGHT MODE
                if ($data['PROPERTY_INDICATORS_DESCRIPTION']) {
                    $totalPoint = $pointPercent = 0;
                    $isEqual = true;
                    foreach ($data['PROPERTY_INDICATORS_VALUE'] as $key => $value) {
                        if (!$indicatorAvailableList[$value])
                            continue;
                        $indicatorValue = (float)$data['PROPERTY_INDICATORS_DESCRIPTION'][$key];
                        if ($indicatorValue > 0) {
                            $totalPoint += $indicatorValue;
                            $isEqual = false;
                        }
                    }

                    if (!$isEqual) {
                        $pointPercent = 100 / $totalPoint;
                    } else {
                        $pointPercent = 100 / count($data['PROPERTY_INDICATORS_VALUE']);
                    }

                    foreach ($data['PROPERTY_INDICATORS_VALUE'] as $key => $value) {
                        if (!$indicatorAvailableList[$value])
                            continue;

                        $indicatorValue = (float)$data['PROPERTY_INDICATORS_DESCRIPTION'][$key];
                        $indicatorItems[$key] = $indicatorAvailableList[$value];
                        if (!$isEqual) {
                            $indicatorItems[$key]['VALUE'] = $indicatorValue;
                            $indicatorItems[$key]['WEIGHT_AVERAGE_VALUE'] = round($indicatorValue * $pointPercent, 1);
                        } else {
                            $indicatorItems[$key]['VALUE'] = 1;
                            $indicatorItems[$key]['WEIGHT_AVERAGE_VALUE'] = round($pointPercent, 1);
                        }
                    }
                }
            } else {
                # POINTS MODE
                foreach ($data['PROPERTY_INDICATORS_VALUE'] as $key => $value) {
                    if (!$indicatorAvailableList[$value])
                        continue;
                    $indicatorValue = (float)$data['PROPERTY_INDICATORS_DESCRIPTION'][$key];
                    $indicatorItems[$key] = $indicatorAvailableList[$value];
                    $indicatorItems[$key]['VALUE'] = $indicatorValue;
                }
            }
            $preparedCompetenceIndicatorsData[$competenceId] = $indicatorItems;
        }
        return $preparedCompetenceIndicatorsData;
    }

    /**
     * Get competence abbreviation
     *
     * @param $competenceId
     * @return string
     * @throws ArgumentException
     * @throws ObjectPropertyException
     * @throws SystemException
     */
    public static function getCompetenceAbbreviation($competenceId): string
    {
        $competenceTitle = \Bitrix\Iblock\ElementTable::getList([
            'order' => ['SORT' => 'ASC', 'NAME' => 'ASC'],
            'select' => [
                'NAME'
            ],
            'filter' => [
                'ID' => $competenceId
            ]
        ])->fetch()['NAME'];

        $shortName = '';
        $pattern = '#[' . Loc::getMessage('WORD_REGEX') . ']+#' . BX_UTF_PCRE_MODIFIER;
        if (preg_match_all($pattern, $competenceTitle, $m)) {
            foreach ($m[0] as $word) {
                $shortName .= mb_strtoupper(mb_substr($word, 0, 1));
            }
        }
        return mb_substr($shortName, 0, 2);
    }

    /**
     * Get competence info for user
     *
     * @param array $items
     * @param int $userId
     * @return array
     */
    public static function applyAssessmentInfo(array &$items, int $userId): array
    {
        $assessments = [];
        $weights = [];

        $info = [];
        $hasAssessmentCards = false;
        $hasCompleteStatus = false;
        $assessmentCardComps = [];

        $competencies = array_column(array_merge(...$items), 'ID');

        if (Loader::includeModule('ithive.assessment360')) {
            $options = \ITHive\Assessment360\Action::getOptionModules();

            $assessmentCards = \CIBlockElement::GetList(
                [],
                [
                    'IBLOCK_ID' => $options['assessment_360'],
                    'PROPERTY_ASSESSMENT_USER' => $userId,
                    'PROPERTY_COMPETENTIONS_LIST' => $competencies,
                    'PROPERTY_FINAL_ASSESSMENT_VALUE_ID' => $competencies,
                ]
            );

            while ($assessmentCard = $assessmentCards->GetNextElement()) {
                $compsCount = 0;
                $hasAssessmentCards = true;
                $fields = $assessmentCard->getFields();
                $properties = $assessmentCard->getProperties();
                if($properties['FINAL_ASSESSMENT']['VALUE']) {
                    $assessments += array_combine($properties['FINAL_ASSESSMENT']['DESCRIPTION'], $properties['FINAL_ASSESSMENT']['VALUE']);
                }
                if($properties['INDICATORS_WEIGHT']['VALUE']) {
                    $weights += array_combine($properties['INDICATORS_WEIGHT']['DESCRIPTION'], $properties['INDICATORS_WEIGHT']['VALUE']);
                }
                if ($properties['STATUS']['VALUE_XML_ID'] === 'assessment_completed' && $properties['COMPETENTIONS_LIST']) {
                    $hasCompleteStatus = true;
                    if ($fields['DATE_ACTIVE_TO']) {
                        $compsCount = count($properties['COMPETENTIONS_LIST']['VALUE']);
                        $assessmentCardComps[] = [
                            'COMPETENCIES_COUNT' => $compsCount,
                            'DATE' => explode(' ', $fields['DATE_ACTIVE_TO'])[0],
                            'LINK' => '/assessment-360/list/view/' . $fields['ID'] . '/'
                        ];
                    }
                }
            }
        }

        foreach ($items as $section => &$competencies){
            foreach ($competencies as &$competency){
                $scores = [];
                $weightsArr = [];
                if (isset($assessments[$competency['ID']])) {
                    $scores = unserialize(htmlspecialchars_decode($assessments[$competency['ID']]));
                    $weightsArr = unserialize(htmlspecialchars_decode($weights[$competency['ID']]));
                }
                if (is_array($scores) && count($scores)) {
                    $totalScore = 0;
                    $totalWeight = 0;
                    foreach ($scores as $i => $score) {
                        $curScore = $score * $weightsArr[$i];
                        $totalScore += $curScore;
                        $totalWeight += $weightsArr[$i];
                    }
                    $competency['ASSESSMENT'] = (int) $totalWeight !== 0 ? round($totalScore/$totalWeight, 1) : 0;
                } else {
                    $competency['ASSESSMENT'] = (float)$assessments[$competency['ID']] != 0 ? round((float)$assessments[$competency['ID']], 1) : NULL;
                }
            }
        }

        $info['COMPETENTIES'] = $items;
        $info['HAS_ASSESSMENT_CARDS'] = $hasAssessmentCards;
        $info['HAS_COMPLETE_STATUS'] = $hasCompleteStatus;
        usort($assessmentCardComps, function ($a, $b) {
            return strtotime($b['DATE']) - strtotime($a['DATE']);
        });
        $info['COMPLETE_SCORES'] = $assessmentCardComps;

        return $info;
    }

    /**
     * Get user competence status
     *
     * @param int $userId
     * @param int $competenceId
     * @return array
     */
    public static function getStatusUserCompetence(int $userId, int $competenceId = 0): array
    {
        $result = [];

        $user = UserTable::getList([
            "select" => ["ID", "UF_COMPETENTIES", "UF_COMP_SUPPORT"],
            "filter" => ["ID" => $userId],
            "limit" => 1
        ])->fetch();

        if (!empty($user)) {
            if ($competenceId !== 0) {
                $competencies = [$competenceId];
            } else if (!empty($user["UF_COMP_SUPPORT"])) {
                $competencies = (!empty($user["UF_COMPETENTIES"])) ? array_unique(array_merge($user["UF_COMPETENTIES"], $user["UF_COMP_SUPPORT"])) : $user["UF_COMP_SUPPORT"];
            } else {
                $competencies = $user["UF_COMPETENTIES"];
            }

            if (!empty($competencies)) {
                foreach ($competencies as $comp) {
                    if (is_array($user["UF_COMPETENTIES"]) && is_array($user["UF_COMP_SUPPORT"])) {
                        if (in_array($comp, $user["UF_COMP_SUPPORT"])) {
                            $result[$comp] = "provides_support";
                        } else if (in_array($comp, $user["UF_COMPETENTIES"])) {
                            $result[$comp] = "received";
                        } else {
                            $result[$comp] = "not_received";
                        }
                    } else {
                        $result[$comp] = "not_received";
                    }
                }
            }
        }

        return $result;
    }

    /**
     * Get competence info for user
     *
     * @param bool $mobile
     * @param array $arCategories
     * @param array $arCompetenties
     * @param bool $is360Enabled
     * @param bool $allowEdit
     * @param bool $elementChild
     * @param string $competenciesColor
     * @return void
     */
    public static function showCategoriesList($mobile = false, array $arCategories, array $arCompetenties, $is360Enabled = false, $allowEdit = false, $elementChild = false, $competenciesColor = "#bcbcbc"): void
    {
        if (is_array($arCategories["CHILDS"])) {
            foreach ($arCategories["CHILDS"] as $categoryId => $category) {
                $currentCompetenciesColor = $competenciesColor;
                if (!$elementChild && !empty($category['UF_COLOR'])) $currentCompetenciesColor = $category['UF_COLOR'];
                ?>
                <div class="competencies-block">
                    <div class="competencies-section" <? if ($elementChild) echo "style='margin-left: 30px;'"; ?>>
                        <div class="competencies-section-header  <? if ($elementChild) echo "child"; ?>"
                             style="border-left: 4px solid <?= $currentCompetenciesColor; ?>">
                            <span class="icon-for-competencies-header <? if ($elementChild) echo "subsection-icon"; ?>"></span>

                            <div class="competencies-section-name">
                                <?= $category['NAME']; ?>
                            </div>
                        </div>

                        <div class="subsection" style="display: none;">
                            <?
                            if (isset($category["CHILDS"])) {
                                self::showCategoriesList($mobile, $category, $arCompetenties, $is360Enabled, $allowEdit, true, $currentCompetenciesColor);
                            }
                            ?>
                            <div class="subsection-competencies-block">
                                <?
                                if (is_array($arCompetenties[$categoryId])) {
                                    foreach ($arCompetenties[$categoryId] as $arComp) {
                                        ?>
                                        <div class="subsection-competencies-element"
                                             style="border-left: 4px solid <?= $currentCompetenciesColor; ?>">
                                            <div>
                                                <? if (!$mobile): ?>
                                                    <span class="competence-menu">
                                                        <span class="competence-actions">
                                                            <? if ($allowEdit): ?>
                                                                <a class="competence-action" href="#"
                                                                   onclick="BX.SidePanel.Instance.open('/university/competenties/edit/<?= $arComp['ID'] ?>/?FROM_LIST=1');BX.PopupWindowManager._popups[0].close();"><?= Loc::getMessage('T_IBLOCK_COMPETENTIES_LIST_COMPETENCIES_EDIT') ?></a>
                                                            <?endif; ?>
                                                            <a class="competence-action"
                                                               href="/university/competenties/<?= $arComp['ID'] ?>/"
                                                               target="_blank"><?= Loc::getMessage('T_IBLOCK_COMPETENTIES_LIST_COMPETENCIES_SHOW') ?></a>
                                                        </span>
                                                    </span>
                                                    <span class="ipr-competencies__name <? if (!empty($arComp['ICON_CODE'])) echo 'fa'; ?> <?= $arComp['ICON_CODE']; ?>"
                                                          style="color: #FFF; border: solid 1px <?= $arComp["ICON_COLOR_1"] ?>; background: conic-gradient(from 180deg at 50% 50%, <?= $arComp["ICON_COLOR_1"] ?> 0deg, <?= $arComp["ICON_COLOR_2"] ?> 360deg);"
                                                          data-num=""
                                                    >
                                                                 <?= empty($arComp['ICON_CODE']) ? $arComp["SHORT_NAME"] : '' ?>
                                                            </span>
                                                <?endif; ?>
                                                <a target="_blank"
                                                   href="<?= $arComp['DETAIL_PAGE_URL']; ?>"><?= $arComp['NAME']; ?></a>
                                                <?php if ($is360Enabled):
                                                    $options = \ITHive\Assessment360\Action::getOptionModules();
                                                    $scoreLimit = $options['assessment_360_minimum_score_add'];
                                                    ?>
                                                    <div class="competence-indicators">
                                                        <div class="ithive_360__competence_ratting">
                                                                <span class="<?= $arComp['ASSESSMENT'] >= $scoreLimit ? 'complete' : '' ?>">
                                                                    <?= $arComp['ASSESSMENT'] ?? '' ?>
                                                                </span>
                                                        </div>
                                                    </div>
                                                <?php endif; ?>
                                                <div class="icon-user-competence-state <?= mb_strtolower($arComp["ITEM_USER_STATUS"]) ?>"></div>
                                            </div>
                                        </div>
                                        <?
                                    }
                                } ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?
            }
        }
    }

    /**
     * Get user competence status and icon
     *
     * @param array $competence
     * @param array $propertyCompetenceColorEnums
     * @param array $res
     * @return array
     */
    public static function getCompetenceStatusAndIcon($competence, $propertyCompetenceColorEnums) {
        global $USER;
        $iconId = $competence["PROPERTY_ICON_COLOR_ENUM_ID"];
        $colors = explode('-', $propertyCompetenceColorEnums[$iconId]["XML_ID"]);
        $competence["ICON_COLOR_1"] = $colors[0];
        $competence["ICON_COLOR_2"] = $colors[1];
        $competence["ICON_CODE"] = $competence['PROPERTY_ICON_CODE_VALUE'];
        $shortName = '';
        $pattern = '#[' . Loc::getMessage("WORD_REGEX") . ']+#'.BX_UTF_PCRE_MODIFIER;
        if (preg_match_all($pattern, $competence["NAME"], $m)) {
            foreach ($m[0] as $word) {
                $shortName .= mb_strtoupper(mb_substr($word, 0, 1));
            }
        }
        $competence["SHORT_NAME"] = mb_substr($shortName, 0, 2);
        $userStatus = self::getStatusUserCompetence($USER->GetID(), $competence['ID']);
        $competence['ITEM_USER_STATUS'] = !empty($userStatus) ? array_shift($userStatus) : '';
        return $competence;
    }

}
