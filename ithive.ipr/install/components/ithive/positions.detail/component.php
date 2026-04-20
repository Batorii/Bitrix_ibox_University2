<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
if (!CModule::IncludeModule("iblock")) return;
if (!CModule::IncludeModule('ithive.ipr')) return;


if ($this->StartResultCache()){
    $arResult["SECTIONS_COLOR"] = \IPR\Position::getSectionsColor(\Bitrix\Main\Config\Option::get("ithive.ipr", "ipr_iblock_competenties"));

    $arResult['POSITION'] = \IPR\Position::GetByID($arParams['ID']);

    //Обязательные компетенции
    $arResult['COMP_REQUIRED'] = \IPR\Position::GetCompList($arParams['ID']);

    $arNeedMainSection = [];

    if (!empty($arResult['COMP_REQUIRED'])) {
        foreach ($arResult['COMP_REQUIRED'] as &$arComp) {

            //Добавляем цвет компетенции от главного раздела
            if (!empty($arResult["SECTIONS_COLOR"]) && $arComp["IBLOCK_SECTION_ID"] > 0) {
                $mainElementSection = \IPR\Position::getElementMainSectionId($arComp["IBLOCK_SECTION_ID"]);
                $arComp["COLOR"] = $arResult["SECTIONS_COLOR"][$mainElementSection]["COLOR"];
                $arComp["MAIN_SECTION"] = $mainElementSection;
                $arNeedMainSection[] = $arComp["IBLOCK_MAIN_SECTION_ID"];
            }

            // Обязательные для прочтения книги
            $arReqBooks = \IPR\Competency::GetReqBookList($arComp['ID']);
            foreach ($arReqBooks as $arBook) {
                $arResult['BOOKS_REQUIRED'][$arBook['ID']] = $arBook;
            }

            // Рекомендуемые для прочтения книги
            $arRecomBooks = \IPR\Competency::GetRecomBookList($arComp['ID']);
            foreach ($arRecomBooks as $arBook) {
                $arResult['BOOKS_RECOMENDED'][$arBook['ID']] = $arBook;
            }

            // Обязательные онлайн-курсы
            $arReqCourses = \IPR\Competency::GetReqCourseList($arComp['ID']);
            foreach ($arReqCourses as $arCourse) {
                $arResult['COURSES_REQUIRED'][$arCourse['ID']] = $arCourse;
            }

            // Рекомендуемые онлайн-курсы
            $arRecomCourses = \IPR\Competency::GetRecomCourseList($arComp['ID']);
            foreach ($arRecomCourses as $arCours) {
                $arResult['COURSES_RECOMENDED'][$arCourse['ID']] = $arCourse;
            }

            // Обязательные семинары и мероприятия
            $arReqEvents = \IPR\Competency::GetReqEventList($arComp['ID']);
            foreach ($arReqEvents as $arEvent) {
                $arResult['EVENTS_REQUIRED'][$arEvent['ID']] = $arEvent;
            }

            // Рекомендуемые семинары и мероприятия
            $arRecomEvents = \IPR\Competency::GetRecomEventList($arComp['ID']);
            foreach ($arRecomEvents as $arEvent) {
                $arResult['EVENTS_RECOMENDED'][$arEvent['ID']] = $arEvent;
            }
        }
    }

    //Рекомендуемые компетенции
    $arResult['COMP_RECOMENDED'] = \IPR\Position::GetCompRecomendedList($arParams['ID']);
    if (!empty($arResult['COMP_RECOMENDED'])) {
        foreach ($arResult['COMP_RECOMENDED'] as &$arRecomComp) {
            //Добавляем цвет компетенции от главного раздела
            if (!empty($arResult["SECTIONS_COLOR"]) && $arRecomComp["IBLOCK_SECTION_ID"] > 0) {
                $mainElementSection = \IPR\Position::getElementMainSectionId($arRecomComp["IBLOCK_SECTION_ID"]);
                $arRecomComp["COLOR"] = $arResult["SECTIONS_COLOR"][$mainElementSection]["COLOR"];
                $arRecomComp["MAIN_SECTION"] = $mainElementSection;
                $arNeedMainSection[] = $arComp["IBLOCK_MAIN_SECTION_ID"];
            }
        }
    }

    if (!empty($arNeedMainSection)){
        $arNeedMainSection = array_unique($arNeedMainSection);
        foreach ($arResult["SECTIONS_COLOR"] as $sectId => $sectData){
            if (!in_array($sectId, $arNeedMainSection)){
                unset($arResult["SECTIONS_COLOR"][$sectId]);
            }
        }
    }

    //Работают в должности
    $arWorks = \IPR\Position::GetUsersInPosition($arParams['ID']);
    foreach ($arWorks as $arUser) {
        $arResult['WORK_IN_POSITION'][] = $arUser;

        $arResult['WORK_IN_POSITION_MOBILE_VERSION'][] = $GLOBALS["APPLICATION"]->IncludeComponent("bitrix:main.user.link",
            '',
            array(
                "ID" => $arUser['ID'],
                "HTML_ID" => "structure_list_" . $arUser['ID'],
                "NAME" => $arUser['NAME'],
                "LAST_NAME" => $arUser['LAST_NAME'],
                "SECOND_NAME" => $arUser['SECOND_NAME'],
                "LOGIN" => $arUser['LOGIN'],
                "PROFILE_URL" => $arUser['DETAIL_URL'],
                "PATH_TO_SONET_MESSAGES_CHAT" => "",
                "PATH_TO_CONPANY_DEPARTMENT" => "",
                "PATH_TO_VIDEO_CALL" => "",
                "USE_THUMBNAIL_LIST" => "Y",
                "DATE_TIME_FORMAT" => "",
                "SHOW_LOGIN" => false,
                "DO_RETURN" => "Y",
            ),
            false
            , array("HIDE_ICONS" => "Y")
        );
    }

    //Развиваются для данной должности
    $developForPositionUsers = [];
    $arResult["DEVELOP_FOR_POSITION"] = \IPR\Position::GetUsersDevelopForPosition($arParams['ID']);

    $this->EndResultCache();
}
$this->IncludeComponentTemplate();
