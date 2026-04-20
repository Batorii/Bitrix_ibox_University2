<?php

namespace IPR;

use Bitrix\Main\Localization\Loc;

class EventHandler
{
    public function includeJS()
    {
        /**
         * We get the URI and make a check for connecting scripts and styles
         */
        $currentUrl = $_SERVER['REQUEST_URI'];
        $currentUrl = explode('?', $currentUrl);
        $currentUrl = $currentUrl[0];

        if (preg_match("/\/company\/personal\/user\/\d+\/$/", $currentUrl)) {

            \CJSCore::RegisterExt('ithive.ipr', array(
                'js' => [
                    '/bitrix/js/ithive.ipr/include.js'
                ],
                'css' => [
                    '/bitrix/css/main/font-awesome.css',
                    '/bitrix/css/main/bootstrap.css',
                    '/bitrix/css/ithive.ipr/style_for_ipr_list.css',
                    '/bitrix/css/ithive.ipr/style_competenties.css'
                ]
            ));
            \CUtil::InitJSCore(array('jquery', 'ithive.ipr'));
        }
        \CJSCore::RegisterExt('ithive.ipr.snippets', array(
            'js' => [
                '/bitrix/js/ithive.ipr/slider.js'
            ],
            'css' => [
                '/bitrix/css/ithive.ipr/snippets.css',
            ]
        ));
        \CUtil::InitJSCore(array('ithive.ipr.snippets'));
    }

    /**
     * The method is called on the OnBeforeUserUpdate event
     * When adding new competencies to the user in the 'Available competencies' and 'Provides support for competencies' fields,
     * it adds more competencies at a lower level, if any.
     * @param $arFields - Array of actual values of user fields
     */
    public function checkCompetenciesAddedToUser(&$arFields)
    {
        /**
         * Array of user field values before changes
         */
        $fieldsBeforeUserUpdate = \CUser::GetList(($by = "ID"), ($order = "asc"), array("ID" => $arFields["ID"]), array("SELECT" => array("UF_*")))->fetch();
        $arCompPrevLevelList = array();
        $arCompSupportPrevLevelList = array();

        if (is_array($arFields["UF_COMPETENTIES"])){
            foreach ($arFields["UF_COMPETENTIES"] as $idComp) {

                if (!in_array($idComp, $fieldsBeforeUserUpdate["UF_COMPETENTIES"])) {
                    self::getPrevLevelList($idComp, $arCompPrevLevelList);
                    $arCompPrevLevelList[] = $idComp;
                }
            }
        }

        if (is_array($arFields["UF_COMP_SUPPORT"])){
            foreach ($arFields["UF_COMP_SUPPORT"] as $idCompSupport) {

                if (!in_array($idCompSupport, $fieldsBeforeUserUpdate["UF_COMP_SUPPORT"])) {
                    self::getPrevLevelList($idCompSupport, $arCompSupportPrevLevelList);
                    $arCompSupportPrevLevelList[] = $idCompSupport;
                }
            }
        }


        /**
         * Removing empty elements
         */
        $arCompPrevLevelList = array_diff($arCompPrevLevelList, array(''));
        $arCompSupportPrevLevelList = array_diff($arCompSupportPrevLevelList, array(''));

        /**
         * Removing duplicate items
         */
        $arCompPrevLevelList = array_unique($arCompPrevLevelList, SORT_NUMERIC);
        $arCompSupportPrevLevelList = array_unique($arCompSupportPrevLevelList, SORT_NUMERIC);

        foreach ($arCompPrevLevelList as $compId) {
            if (!in_array($compId, $arFields["UF_COMPETENTIES"])) {
                $arFields["UF_COMPETENTIES"][] = $compId;
            }
        }

        foreach ($arCompSupportPrevLevelList as $compId) {

            if (!in_array($compId, $arFields["UF_COMP_SUPPORT"])) {
                $arFields["UF_COMP_SUPPORT"][] = $compId;
            }

            if (!in_array($compId, $arFields["UF_COMPETENTIES"])) {
                $arFields["UF_COMPETENTIES"][] = $compId;
            }
        }
    }

    /**
     * Searches for the competency of the previous level
     * @param $compId
     * @param $arCompPrevLevelList
     * @return mixed
     * @throws \Bitrix\Main\ArgumentNullException
     * @throws \Bitrix\Main\ArgumentOutOfRangeException
     */
    private function getPrevLevelList($compId, &$arCompPrevLevelList)
    {
        $prevLevel = \CIBlockElement::GetProperty(\Bitrix\Main\Config\Option::get('ithive.ipr', 'ipr_iblock_competenties'), $compId, array(), array("CODE" => "PREV_LEVEL"))->fetch();

        if (!empty($prevLevel['VALUE'])) {
            $arCompPrevLevelList[] = $prevLevel['VALUE'];
            self::getPrevLevelList($prevLevel['VALUE'], $arCompPrevLevelList);

            return $arCompPrevLevelList;
        }
    }

    /**
     * When the event is updated, updates the data of this event in the IPR
     * @param $arFields
     */
    public function updateEventsDate(&$arFields)
    {
        \CModule::IncludeModule('iblock');

        $iblockId = \CIBlock::GetList(["SORT" => "ASC"], ['CODE' => "ipr_actions"])->fetch()["ID"];
        $propertyEventsId = \CIBlockPropertyEnum::GetList(array(), array("IBLOCK_ID" => $iblockId, "CODE" => "TYPE", "XML_ID" => "events"))->fetch()["ID"];
        $iprActionsEvents = \CIBlockElement::GetList(array(), array("IBLOCK_ID" => $iblockId, "PROPERTY_TYPE" => $propertyEventsId, "PROPERTY_EVENT_ID" => $arFields["ID"]));

        while ($iprEvent = $iprActionsEvents->GetNext()) {
            \CIBlockElement::SetPropertyValues($iprEvent["ID"], $iblockId, $arFields["DATE_FROM"], "DATE_TO");
        }
    }

    /**
     * blocking the deletion of the "Development of corporate competencies" element in
     * the infoblock of positions
     * @param $ID
     * @return false|void
     * @throws \Bitrix\Main\ArgumentNullException
     * @throws \Bitrix\Main\ArgumentOutOfRangeException
     */
    public function blockingDeletionOfElementCorpComp($ID)
    {
        if ($ID == \Bitrix\Main\Config\Option::get("ithive.ipr", "ipr_element_corp_competenties")) {
            global $APPLICATION;
            $APPLICATION->throwException(Loc::getMessage("DELETE_WARNING"));
            return false;
        }
    }

    /**
     * @param $ATTEMPT_ID
     * @throws \Bitrix\Main\LoaderException
     */
    public function updatingCourseDataAfterPassingTest($ATTEMPT_ID)
    {
        \Bitrix\Main\Loader::includeModule("learning");
        \Bitrix\Main\Loader::includeModule("iblock");

        \CTestAttempt::OnAttemptChange($ATTEMPT_ID);
        $resAttempt = \CTestAttempt::GetByID($ATTEMPT_ID);

        if ($arAttempt = $resAttempt->GetNext()) {

            if ($arAttempt["COMPLETED"] == "Y") {
                //Checking active IPR for user
                $checkActiveIpr = \CIBlockElement::GetList(array(), array("IBLOCK_CODE" => "ipr", "ACTIVE" => "Y", "PROPERTY_SOTRUDNIK" => $arAttempt["USER_ID"], "PROPERTY_STATUS_VALUE" => Loc::getMessage("IN_WORK")), false, array(), array("ID"))->fetch()["ID"];
                if (!empty($checkActiveIpr)) {
                    //obtaining all IPR competencies
                    $arCompIpr = array();
                    $resCompIpr = \CIBlockElement::GetList(array(), array("IBLOCK_CODE" => "ipr_comp", "ACTIVE" => "Y", "PROPERTY_IPR" => $checkActiveIpr), false, array(), array("ID"));
                    if ($resCompIpr->SelectedRowsCount() > 0) {
                        while ($comp = $resCompIpr->fetch()) {
                            $arCompIpr[] = $comp["ID"];
                        }
                    }


                    if (!empty($arCompIpr)) {

                        $resTestsOfCourse = \CTest::GetList(array("SORT" => "ASC"), array("ACTIVE" => "Y", "COURSE_ID" => $arAttempt["COURSE_ID"]));
                        $arTestsOfCourse = array();
                        while ($test = $resTestsOfCourse->fetch()) {
                            $arTestsOfCourse[] = $test["ID"];
                        }

                        $arForCheckFinishedCourse = array();
                        $resTestsOfCourseInComp = \CIBlockElement::GetList(array(), array("IBLOCK_CODE" => "ipr_actions", "ACTIVE" => "Y", "PROPERTY_COMP" => $arCompIpr, "PROPERTY_ACT_ID_VALUE" => $arTestsOfCourse, "PROPERTY_TYPE_VALUE" => Loc::getMessage("TEST")), false, array(), array("ID", "PROPERTY_ACT_ID", "PROPERTY_COMP", "PROPERTY_DATE_CLOSED"));
                        while ($testInComp = $resTestsOfCourseInComp->fetch()) {
                            if ($testInComp["PROPERTY_ACT_ID_VALUE"] == $arAttempt["TEST_ID"]) {
                                \CIBlockElement::SetPropertyValuesEx($testInComp["ID"], "", array("DATE_CLOSED" => $arAttempt["DATE_END"]));
                                $arForCheckFinishedCourse[$testInComp["PROPERTY_COMP_VALUE"]][$testInComp["PROPERTY_ACT_ID_VALUE"]] = $arAttempt["DATE_END"];
                            } else{
                                $arForCheckFinishedCourse[$testInComp["PROPERTY_COMP_VALUE"]][$testInComp["PROPERTY_ACT_ID_VALUE"]] = $testInComp["PROPERTY_DATE_CLOSED_VALUE"];
                            }
                        }
                        self::checkingIfCourseIsOver($arAttempt["COURSE_ID"], $arForCheckFinishedCourse, $arAttempt["DATE_END"]);
                    }
                }
            }
        }
    }

    protected function checkingIfCourseIsOver($courseId, $arComp, $dateClosed)
    {
        if (is_array($arComp)) {
            foreach ($arComp as $compId => $testsData) {
                $countTests = count($arComp[$compId]);
                $countFinishedTests = 0;
                foreach ($testsData as $finishDate) {
                    if (!empty($finishDate)) $countFinishedTests++;
                }

                if ($countTests == $countFinishedTests) {
                    $actionCourseId = \CIBlockElement::GetList(array(), array("IBLOCK_CODE" => "ipr_actions", "ACTIVE" => "Y", "PROPERTY_COMP" => $compId, "PROPERTY_ACT_ID_VALUE" => $courseId, "PROPERTY_TYPE_VALUE" => Loc::getMessage("COURSE")), false, array(), array("ID"))->fetch()["ID"];
                    \CIBlockElement::SetPropertyValuesEx($actionCourseId, "", array("DATE_CLOSED" => $dateClosed));
                }
            }
        }
    }

}
