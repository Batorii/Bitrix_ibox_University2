<?php
define('STOP_STATISTICS', true);
define('NO_AGENT_STATISTIC','Y');
define('BX_SECURITY_SHOW_MESSAGE', true);

require_once($_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/prolog_before.php');

use Bitrix\Main\Application;
use Bitrix\Main\Config\Option;
use \Bitrix\Main\Loader;
use \Bitrix\Main\Localization\Loc;
use Ipr\API\IprCompetence\IprCompetence;

Loc::loadMessages(__FILE__);

global $USER;

if (!Loader::includeModule('ithive.ipr')) return;
if (!Loader::includeModule('iblock')) return;
if (!Loader::includeModule('bizproc')) return;
if (!Loader::includeModule('im')) return;
if (!Loader::includeModule('lists')) return;

$request = Application::getInstance()->getContext()->getRequest();
$requestData = $request->getPostList()->toArray();

if (isset($requestData['action'])) {

    if ($requestData['action'] == "editActionDate" && !empty($requestData['actionId']) && !empty($requestData['dateValue'])) {
        $iblockActionInIprId = Option::get("ithive.ipr", "ipr_iblock_actions_in_ipr");

        $arActionPropertyValues = ["DATE_TO" => $requestData['dateValue']];

        if ($requestData["actionType"] === "event"){
            $arActionPropertyValues["EVENT_ID"] = $requestData['calevent'];
        }

        CIBlockElement::SetPropertyValuesEx(
            $requestData['actionId'],
            $iblockActionInIprId,
            $arActionPropertyValues
        );
    }

    if ($requestData['action'] == "selectProgramPeriod" && isset($requestData['programPeriodId']) && (int)$requestData['programPeriodId'] > 0) {
        (int)$iblockIprId = Option::get("ithive.ipr", "ipr_iblock_ipr");

        $typePisId = CIBlockPropertyEnum::GetList([], ["IBLOCK_ID" => $iblockIprId, "CODE" => "TYPE", "XML_ID" => "PIS"])->fetch()["ID"];

        $arProgram = CIBlockElement::GetList(
            [],
            ["IBLOCK_ID" => $iblockIprId, "ID" => $requestData['programId']],
            false,
            false,
            ["ID", "PROPERTY_TYPE"]
        )->fetch();

        $propertyPeriodName = "PERIOD";
        if ($arProgram["PROPERTY_TYPE_ENUM_ID"] == $typePisId) {
            $propertyPeriodName = "PERIOD_PIS";
        }

        CIBlockElement::SetPropertyValuesEx($requestData['programId'], $iblockIprId, [$propertyPeriodName => $requestData['programPeriodId']]);
        CIBlockElement::SetPropertyValuesEx($requestData['programId'], $iblockIprId, ["FINISH_DATE" => $requestData['finishDate']]);
    }

    if ($requestData['action'] == "selectManager" && isset($requestData['userId']) && (int)$requestData['userId'] > 0) {
        (int)$iblockIprId = Option::get("ithive.ipr", "ipr_iblock_ipr");

        CIBlockElement::SetPropertyValuesEx($requestData['programId'], $iblockIprId, ["CUR_MANAGER" => $requestData['userId']]);

        $objectElementRights = new \CIBlockElementRights($iblockIprId, $requestData['programId']);
        $arRights = $objectElementRights->GetRights();
        $arRights['n0'] = ["GROUP_CODE" => "U" . $requestData['userId'], "TASK_ID" => $objectElementRights->LetterToTask('W')];
        $objectElementRights->SetRights($arRights);
    }

    if ($requestData['action'] == "selectObserver") {
        (int)$iblockIprId = Option ::get("ithive.ipr", "ipr_iblock_ipr");
        CIBlockElement ::SetPropertyValuesEx(
            $requestData['programId'],
            $iblockIprId,
            ["OBSERVERS" => $requestData['observersId']]
        );

        $object = new \CIBlockElementRights($iblockIprId, $requestData['programId']);
        $rights = $object -> GetRights();
        foreach ($rights as $key => $right) {
            if (str_contains($right['XML_ID'], 'observer')) {
                unset($rights[$key]);
            }
        }
        foreach ($requestData['observersId'] as $key => $item) {
            $rights['n' . $key] = [
                'GROUP_CODE' => 'U' . $item,
                'XML_ID' => 'observer' . $item,
                'TASK_ID' => CIBlockRights ::LetterToTask('R'),
            ];
        }
        $object -> SetRights($rights);
    }

    if ($requestData['action'] == "action_done" && $requestData['action_id']) {

        $dataResult = array();
        $iblockId = \CIBlock::GetList([], ["CODE" => "ipr_actions"])->Fetch()["ID"];
        if ($requestData['value'] == "Y") {
            $val = new \Bitrix\Main\Type\DateTime();
            CIBlockElement::SetPropertyValues($requestData['action_id'], $iblockId, $val, "DATE_CLOSED");
            $dataResult['status'] = 'completed';
            $dataResult['complited-date'] = (string) $val->toString();
        } else {
            $val = "";
            CIBlockElement::SetPropertyValues($requestData['action_id'], $iblockId, $val, "DATE_CLOSED");
            if (isset($requestData['date_to']))  {

                $dateToTimestamp = new \Bitrix\Main\Type\DateTime($requestData['date_to']);
                $dateToTimestamp = $dateToTimestamp->getTimestamp();
                if (time() > $dateToTimestamp) $dataResult['status'] = "not-completed";
            }
        }
        echo json_encode($dataResult);
    }

    if ($requestData['action'] == 'set_user_point' && !empty($requestData['COMP']) && !empty($requestData['POINT'])) {
        $arIPR = \IPR\Element::GetIPRByCompId($requestData['COMP']);

        if ($arIPR['PROPERTIES']['SOTRUDNIK']['VALUE'] == $USER->GetID() && $arIPR['PROPERTIES']['STATUS']['VALUE_XML_ID'] == "WORK") {
            $iblockPointsId = \CIBlock::GetList([], ["CODE" => 'ipr_points'])->Fetch()['ID'];

            $arProps['COMP_ID'] = $requestData['COMP'];
            $arProps['SOTR_POINT']['VALUE'] = $requestData['POINT'];
            $arProps['SOTR_COMMENT'] = \Bitrix\Main\Text\Encoding::convertEncoding($requestData['COMMENT'], "utf-8", LANG_CHARSET);

            if ($requestData['POINT_ID']) {
                CIBlockElement::SetPropertyValuesEx($requestData['POINT_ID'], $iblockPointsId, $arProps);
                $iprPointId = $requestData['POINT_ID'];
            } else {
                $el = new CIBlockElement;

                $arFields = [
                    'MODIFIED_BY'       => $USER->GetID(),
                    'IBLOCK_ID'         => $iblockPointsId,
                    'NAME'              => Loc::getMessage("IPR_COMP_RATE").$requestData['COMP'],
                    'ACTIVE'            => "Y",
                    'PROPERTY_VALUES'   => $arProps,
                ];

                $iprPointId = $el->Add($arFields);
            }

            if ($iprPointId > 0 ) {

                // Ищем руководителя владельца ИПРа
                $managers = [];
                if (isset($arIPR['PROPERTIES']['CUR_MANAGER']['VALUE']) && $arIPR['PROPERTIES']['CUR_MANAGER']['VALUE'] > 0) {
                    $managers[] = $arIPR['PROPERTIES']['CUR_MANAGER']['VALUE'];
                } else {
                    $arUserSections = CIntranetUtils::GetUserDepartments($arIPR['PROPERTIES']['SOTRUDNIK']['VALUE']);
                    $arManagers = CIntranetUtils::GetDepartmentManager($arUserSections, $arIPR['PROPERTIES']['SOTRUDNIK']['VALUE'], true);
                    foreach ($arManagers as $key => $value) {
                        $managers[] = $key;
                        break;
                    }
                }

                if (!empty($managers)) {
                    foreach ($managers as $manager) {
                        $arMessageFields = [
                            "FROM_USER_ID" => $arIPR['PROPERTIES']['SOTRUDNIK']['VALUE'],
                            "TO_USER_ID" => $manager,
                            "NOTIFY_TYPE" => 4,
                            "NOTIFY_MESSAGE" => Loc::getMessage("IPR_RATE_ADDED") . ' <a href="/company/personal/user/'.$arIPR['PROPERTIES']['SOTRUDNIK']['VALUE'].'/ipr/show/'.$arIPR['ID'].'/">'.$arIPR['NAME'].'</a>',
                            "NOTIFY_MESSAGE_OUT" => Loc::getMessage("IPR_RATE_ADDED_SUCCESS").$arIPR['NAME'],
                            "NOTIFY_MODULE" => "ithive.ipr",
                            "NOTIFY_EVENT" => "ipr"
                        ];

                        \CIMNotify::Add($arMessageFields);
                    }
                }

                echo "success";
            }

        } else {
            echo Loc::getMessage("IPR_ADD_ERROR");
        }
    }

    if ($requestData['action'] == 'set_ruk_point' && !empty($requestData['COMP']) && !empty($requestData['POINT'])) {
        $arIPR = \IPR\Element::GetIPRByCompId($requestData['COMP']);
        global $USER;

        $iblockPointsId = \CIBlock::GetList([], ["CODE" => 'ipr_points'])->Fetch()['ID'];

        // Ищем руководителя владельца ИПРа
        $managers = [];
        if (isset($arIPR['PROPERTIES']['CUR_MANAGER']['VALUE']) && $arIPR['PROPERTIES']['CUR_MANAGER']['VALUE'] > 0) {
            $managers[] = $arIPR['PROPERTIES']['CUR_MANAGER']['VALUE'];
        } else {
            $arUserSections = CIntranetUtils::GetUserDepartments($arIPR['PROPERTIES']['SOTRUDNIK']['VALUE']);
            $arManagers = CIntranetUtils::GetDepartmentManager($arUserSections, $arIPR['PROPERTIES']['SOTRUDNIK']['VALUE'], true);
            foreach ($arManagers as $key => $value) {
                $managers[] = $key;
                break;
            }
        }

        if (in_array($USER->GetID(), $managers) || $USER->GetID() == $arIPR['PROPERTIES']['CUR_MANAGER']['VALUE']) {
            $datetime = new DateTime();
            $arProps['RUK_DATE'] = $datetime->format('Y-m-d H:i:s');
            $arProps['RUK_POINT'] = $requestData['POINT'];
            $arProps['RUK_COMMENT'] = $USER->GetFullName() . ": " . \Bitrix\Main\Text\Encoding::convertEncoding($requestData['COMMENT'], "utf-8", LANG_CHARSET);

            if ($requestData['POINT_ID']) {
                CIBlockElement::SetPropertyValuesEx($requestData['POINT_ID'], $iblockPointsId, $arProps);
            } else {
                $arProps['COMP_ID'] = $requestData['COMP'];
                $arFields = [
                    'NAME' => Loc::getMessage("IPR_COMP_RATE") . $requestData['COMP'],
                    'ACTIVE' => 'Y',
                    'IBLOCK_ID' => $iblockPointsId,
                    'PROPERTY_VALUES' => $arProps,
                ];
                $el = new CIBlockElement();
                $iprPointId = $el->Add($arFields);
            }

            $arMessageFields = [
                "FROM_USER_ID" => $USER->GetID(),
                "TO_USER_ID" => $arIPR['PROPERTIES']['SOTRUDNIK']['VALUE'],
                "NOTIFY_TYPE" => 4,
                "NOTIFY_MESSAGE" => Loc::getMessage("IPR_RATE_ADDED_BY_HEAD") . ' <a href="/company/personal/user/'.$arIPR['PROPERTIES']['SOTRUDNIK']['VALUE'].'/ipr/show/'.$arIPR['ID'].'/">'.$arIPR['NAME'].'</a>',
                "NOTIFY_MESSAGE_OUT" => Loc::getMessage("IPR_RATE_ADDED_SUCCESS_BY_HEAD").$arIPR['NAME'],
                "NOTIFY_MODULE" => "ithive.ipr",
                "NOTIFY_EVENT" => "ipr"
            ];

            \CIMNotify::Add($arMessageFields);

            $currentStatus = IprCompetence::getStatusState($requestData['COMP']);
            IprCompetence::setStatus($requestData['COMP'], $currentStatus);

            // Завершение работы с ИПРом


            if (time() >= strtotime($arIPR['PROPERTIES']['FINISH_DATE']['VALUE'])) {
                \IPR\Element::Update($arIPR['ID'], [], array('STATUS' => 'FINISHED', 'FINISH_FACT' => $datetime->format('Y-m-d H:i:s')));

                // Добавление пользователю полученных компетенций
                $arCompDone = [];

                $ids[]=\CIBlockPropertyEnum::GetList([], ['IBLOCK_ID' => $iblockPointsId, 'CODE' => 'PROPERTY_RUK_POINT', 'XML_ID' => 'p2'])->Fetch()['ID'];
                $ids[]=\CIBlockPropertyEnum::GetList([], ['IBLOCK_ID' => $iblockPointsId, 'CODE' => 'PROPERTY_RUK_POINT', 'XML_ID' => 'p3'])->Fetch()['ID'];

                foreach ($arIPR['COMPETENTIES'] as $compID => $arComp) {
                    $arFilter = [
                        'IBLOCK_ID' => $iblockPointsId,
                        "ACTIVE_DATE" => "Y",
                        "ACTIVE" => "Y",
                        "PROPERTY_RUK_POINT" => $ids,
                        "PROPERTY_COMP_ID" => $compID,
                    ];
                    $dbPoints = CIBlockElement::GetList([], $arFilter);
                    while ($res = $dbPoints->GetNextElement()) {
                        $arCompDone[] = $arIPR['COMPETENTIES'][$compID]['PROPERTIES']['COMPETENCY']['VALUE'];
                    }
                }

                $arCompDone = array_unique($arCompDone);

                $rsUser = CUser::GetByID($arIPR['PROPERTIES']['SOTRUDNIK']['VALUE']);
                $arUser = $rsUser->Fetch();

                $userComps = array_unique(array_merge($arUser['UF_COMPETENTIES'],$arCompDone));

                $IPRuser = new CUser;
                $arFields = Array(
                    "UF_COMPETENTIES" => $userComps,
                );


                $IPRuser->Update($arIPR['PROPERTIES']['SOTRUDNIK']['VALUE'], $arFields);
                $strError .= $IPRuser->LAST_ERROR;


                // Переводим ИПР в завершённый статус
                // Добавляем действия, доступные по БП
                $arIBlock = CIBlock::GetArrayByID(intval($iblockPointsId));
                $arResult["~IBLOCK"] = $arIBlock;
                $arResult["IBLOCK"] = $arIBlock;
                $arCurrentUserGroups = $USER->GetUserGroupArray();
                $arDocumentStates = array();
                define("MODULE_ID", "iblock");
                define("ENTITY", "CIBlockDocument");
                define("DOCUMENT_TYPE", "iblock_".$arResult["IBLOCK_ID"]);
                $arCurrentUserGroups[] = "Author";

                $arDocumentStates = CBPDocument::GetDocumentStates(
                    array(MODULE_ID, ENTITY, DOCUMENT_TYPE),
                    ($arIPR['ID'] > 0) ? array(MODULE_ID, ENTITY, $arIPR['ID']) : null
                );
                foreach ($arDocumentStates as $arDocumentState)
                {
                    $bizProcIndex++;
                    if (strlen($arDocumentState["ID"]) > 0)
                    {
                        $canViewWorkflow = CBPDocument::CanUserOperateDocument(
                            CBPCanUserOperateOperation::ViewWorkflow,
                            $USER->GetID(),
                            array(MODULE_ID, ENTITY, $arIPR['ID']),
                            array("AllUserGroups" => $arCurrentUserGroups, "DocumentStates" => $arDocumentStates, "WorkflowId" => $arDocumentState["ID"] > 0 ? $arDocumentState["ID"] : $arDocumentState["TEMPLATE_ID"])
                        );
                    }
                    else
                    {
                        $canViewWorkflow = CBPDocument::CanUserOperateDocumentType(
                            CBPCanUserOperateOperation::ViewWorkflow,
                            $USER->GetID(),
                            array(MODULE_ID, ENTITY, DOCUMENT_TYPE),
                            array("AllUserGroups" => $arCurrentUserGroups, "DocumentStates" => $arDocumentStates, "WorkflowId" => $arDocumentState["ID"] > 0 ? $arDocumentState["ID"] : $arDocumentState["TEMPLATE_ID"])
                        );
                    }

                    if (strlen($arDocumentState["ID"]) <= 0)
                    {
                        CBPDocument::StartWorkflowParametersShow(
                            $arDocumentState["TEMPLATE_ID"],
                            $arDocumentState["TEMPLATE_PARAMETERS"],
                            ($bCustomForm ? "tabControl" : "form_element_".$IBLOCK_ID)."_form",
                            $bVarsFromForm
                        );
                        if (is_array($arDocumentState["TEMPLATE_PARAMETERS"]))
                        {
                            foreach ($arDocumentState["TEMPLATE_PARAMETERS"] as $arParameter)
                            {
                                if ($arParameter["Required"])
                                    $required = true;
                            }
                        }
                    }

                    $arEvents = CBPDocument::GetAllowableEvents($USER->GetID(), $arCurrentUserGroups, $arDocumentState, $arIBlock["RIGHTS_MODE"] === "E");
                    if (!empty($arEvents))
                    {
                        foreach ($arEvents as $e) {
                            $e_action = explode("#", $e['TITLE']);
                            $e_name = $e_action[0];
                            $action = ( !empty($e_action[1]) ? $e_action[1] : "confirmaction" );
                            $reload = ( !empty($e_action[2]) ? $e_action[2] : "true" );
                            if ($action  == 'finish') {

                                CBPDocument::SendExternalEvent(
                                    $arDocumentState['ID'],
                                    htmlspecialcharsbx($e['NAME']),
                                    array("Groups" => $arCurrentUserGroups, "User" => $GLOBALS["USER"]->GetID()),
                                    $arErrorTmp
                                );

                            }
                        }
                    }
                }

            }

            echo "success";
        }


    }

    if ($requestData['action'] === 'remember_comps') {
        $userId = $USER->GetID();
        $rsUser = CUser::GetByID($userId);

        if ($arUser = $rsUser->Fetch()) {
            $compListShowValues = [];

            if ($arUser['UF_COMP_LIST_SHOW']) {
                $compListShowValues = unserialize($arUser['UF_COMP_LIST_SHOW']);
            }

            foreach ($requestData['comp_id'] as $key => $value) {
                $compId = $requestData['comp_id'][$key];
                $compValue = $requestData['comp_value'][$key];

                if ($compValue === 'true') {
                    $compListShowValues[$compId] = true;
                } else {
                    $compListShowValues[$compId] = false;
                }
            }

            $strCompListShowValues = serialize($compListShowValues);

            $user = new CUser;
            $user->Update($userId, ['UF_COMP_LIST_SHOW' => $strCompListShowValues]);
        }

        die();
    }

    if ($requestData['action'] == 'event_dates' && $requestData['event_id']) {
        $APPLICATION->IncludeComponent(
            'bitrix:ui.sidepanel.wrapper',
            '',
            [
                'POPUP_COMPONENT_NAME' => 'ithive:ipr.add.competence.action',
                'POPUP_COMPONENT_TEMPLATE_NAME' => 'eventdata',
                'USE_UI_TOOLBAR' => 'Y',
                'POPUP_COMPONENT_PARAMS' => [
                    'PROGRAM_ID' => $requestData['programId'],
                    'ACTION_CODE' => 'eventdata',
                    'EVENT_ID' => $requestData['event_id'],
                ]
            ]
        );
    }
}

require_once($_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/prolog_before.php');