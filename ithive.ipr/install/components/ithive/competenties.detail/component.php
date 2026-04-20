<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();

CModule::IncludeModule("iblock");
if (!CModule::IncludeModule('ithive.ipr')) return;

global $USER;
//Получаем текущего пользователя
$userId = $USER->GetID();
$rsUser = CUser::GetByID($userId)->fetch();
$arResult['USER_ID'] = $userId;

$arResult['ALLOW_EDIT_COMPETECE'] = false;
if($USER->IsAdmin()) $arResult['ALLOW_EDIT_COMPETECE']=true;
$CompetenceEditGroup = \Bitrix\Main\Config\Option::get("ithive.ipr", "ipr_group");
if($CompetenceEditGroup)
{
    $arCurrentUserGroups=$USER->GetUserGroupArray();
    if(is_array($arCurrentUserGroups) && in_array(\Bitrix\Main\Config\Option::get("ithive.ipr", "ipr_group"), $arCurrentUserGroups))
    {
        $arResult['ALLOW_EDIT_COMPETECE']=true;
    }
}


$arResult['COMP'] = \IPR\Competency::GetByID($arParams['ID']);

// Должности
$arResult['POSITIONS'] = \IPR\Position::GetList(['IBLOCK_CODE' => 'ipr_positions', 'PROPERTY_COMP_REQ' => $arParams['ID']]);

// Обязательные семинары и мероприятия
$arResult['EVENTS_REQUIRED'] = \IPR\Competency::GetReqEventList($arParams['ID']);

// Рекомендуемые семинары и мероприятия
$arResult['EVENTS_RECOMENDED'] = \IPR\Competency::GetRecomEventList($arParams['ID']);

// Консультанты по данной компетенции
$arConsults = \IPR\Competency::GetConsultUsersList($arParams['ID']);
$arResult["COMPETENCY_CONSULTANTS"] = $arConsults;
foreach ($arConsults as $arUser) {
    $arResult['CONSULT'][$arUser['ID']] = $GLOBALS["APPLICATION"]->IncludeComponent("bitrix:main.user.link",
        '',
        array(
            "ID" => $arUser['ID'],
            "HTML_ID" => "structure_list_".$arUser['ID'],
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

// Обязательные для прочтения книги
$arResult['BOOKS_REQUIRED'] = \IPR\Competency::GetReqBookList($arParams['ID']);

// Рекомендуемые для прочтения книги
$arResult['BOOKS_RECOMENDED'] = \IPR\Competency::GetRecomBookList($arParams['ID']);

// Обязательные онлайн-курсы
$arResult['COURSES_REQUIRED'] = \IPR\Competency::GetReqCourseList($arParams['ID']);

// Рекомендуемые онлайн-курсы
$arResult['COURSES_RECOMENDED'] = \IPR\Competency::GetRecomCourseList($arParams['ID']);

// Сотрудники, развивающие у себя данную компетенцию
$arTargetUsers = \IPR\Competency::GetTargetUsersList($arParams['ID']);
$arResult["DEVELOPING_COMPETENCE"] = $arTargetUsers;
foreach ($arTargetUsers as $arUser) {
    $arResult['COMP_USERS'][$arUser['ID']] = $GLOBALS["APPLICATION"]->IncludeComponent("bitrix:main.user.link",
        '',
        array(
            "ID" => $arUser['ID'],
            "HTML_ID" => "structure_list_".$arUser['ID'],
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

//Сотрудники, обладающие данной компетенцией
$arResult["OWNERS_COMP"] = \IPR\Competency::getOwnersList($arParams['ID']);

//Проверка для отображения кнопкок Добавить в ИПР
$arUserGroups = $USER->GetUserGroupArray();
$valGroupIprFromCompetence = \Bitrix\Main\Config\Option::get("ithive.ipr", "ipr_group_ipr_from_competence");
if (is_array($arUserGroups) && in_array($valGroupIprFromCompetence, $arUserGroups) || $USER->IsAdmin()){

    if (is_array($rsUser['UF_COMPETENTIES']) && !in_array($arParams['ID'], $rsUser['UF_COMPETENTIES']) && !empty($rsUser['UF_POSITION'])) {

        $iblockIpr = \Bitrix\Main\Config\Option::get("ithive.ipr", "ipr_iblock_ipr");
        $resIpr = CIBlockElement::GetList(
            array(),
            array("IBLOCK_ID" => $iblockIpr,
                "ACTIVE"=>"Y",
                "PROPERTY_SOTRUDNIK" => $userId,
                "PROPERTY_STATUS_VALUE" => array(getMessage("ON_APPROVAL"), getMessage("IN_WORK"), getMessage("DRAFT")),
            ),
            "",
            "",
            array("ID", "PROPERTY_STATUS")
        );

        if ($resIpr->SelectedRowsCount() > 0) {

            $resIpr = $resIpr->fetch();

            if ($resIpr['PROPERTY_STATUS_VALUE'] == getMessage("DRAFT")){

                $iblockCompetentiesInIpr = \Bitrix\Main\Config\Option::get("ithive.ipr", "ipr_iblock_competenties_in_ipr");
                $resCompetenceInIpr = CIBlockElement::GetList(
                    array(),
                    array("IBLOCK_ID" => $iblockCompetentiesInIpr,
                        "ACTIVE"=>"Y",
                        "PROPERTY_COMPETENCY" => $arParams['ID'],
                        "PROPERTY_IPR" => $resIpr['ID'],
                    ),
                    "",
                    "",
                    array("ID")
                );

                if ($resCompetenceInIpr->SelectedRowsCount() == 0) $arResult['SHOW_BUTTON_ADD_TO_IPR'] = 1;
                $arResult['NEW_NAME_COMP_IN_IPR'] = $rsUser['NAME'] . " " . $rsUser['LAST_NAME'] . " - " . $arResult['COMP']['NAME'];
                $arResult['OPENED_IPR_ID'] = $resIpr['ID'];
            }

        } else {
            //Проверка для отображения кнопки Создать ИПР
            if ($resIpr->SelectedRowsCount() == 0) {
                $arResult['SHOW_BUTTON_CREATE_IPR'] = 1;
                $arResult['USER_POSITION'] = $rsUser['UF_POSITION'];
            }
        }
    }
}

$this->IncludeComponentTemplate();
