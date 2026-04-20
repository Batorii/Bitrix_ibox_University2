<?php
define("STOP_STATISTICS", true);
define("NO_AGENT_STATISTIC","Y");
define("BX_SECURITY_SHOW_MESSAGE", true);

require_once($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

use \Bitrix\Main\Application,
    \Bitrix\Main\Type\DateTime,
    \Bitrix\Main\Text\Encoding,
    \Bitrix\Main\Loader,
    \Bitrix\Main\Config\Option,
    \Bitrix\Pull\Push,
    \Bitrix\Main\UserTable,
    IPR\Element,
    \IthiveIpr\API\Ipr\Ipr;

$moduleId = "ithive.ipr";

if (
    !Loader::includeModule($moduleId) || !Loader::includeModule("bizproc") ||
    !Loader::includeModule("im") || !Loader::includeModule("lists")
) {
    return;
};

$request = Application::getInstance()->getContext()->getRequest();
$requestData = $request->getPostList()->toArray();

if (isset($requestData["action"]) && !empty($requestData["action"])) {
    $imSend = Loader::includeModule("im") ? true : false;
    $pushSend = (Loader::includeModule("pull") && Option::get("pull", "push") === "Y") ? true : false;
    $datetime = new DateTime();
    $tagNotify = "SOGL_RES|" . $requestData["sotrId"] . "|" . $requestData["programId"];
    $programHref = "/company/personal/user/" . $requestData["sotrId"] . "/ipr/show/" . $requestData["programId"] . "/";

    foreach ($requestData as $key => $data) {
        $charset = mb_detect_encoding($data);

        if ($charset !== LANG_CHARSET) {
            $requestData[$key] = Encoding::convertEncoding($data, $charset, LANG_CHARSET);
        }
    }

    if ($requestData["action"] === "finish-sotr") {
        // update status pprogram
        Element::Update($requestData["programId"], [], ["STATUS" => "SOGL_RES"]);

        // confirm head
        if ($imSend) {
            $text = $requestData["confirmTitle"] . "<br><br>" . $requestData["actInfo"] . "<br>" . $requestData["compInfo"] . "<br>" . $requestData["dateInfo"];
            $grid = [
                "PROGRAM" => [],
                "TARGET" => []
            ];

            if (!empty($requestData["nextProgram"]) || !empty($requestData["targetFunc"]) || !empty($requestData["targetPos"])) {
                $text .= "[br][br]" . $requestData["text1"];

                if (!empty($requestData["nextProgram"])) {
                    $grid["PROGRAM"]["NAME"] = $requestData["text2"];
                    $grid["PROGRAM"]["TEXT"] = $requestData["text3"] . "[br]" . $requestData["text4"] . "[br]";
                }

                if (!empty($requestData["targetFunc"]) || !empty($requestData["targetPos"])) {
                    $grid["TARGET"]["NAME"] = $requestData["text5"];

                    if (!empty($requestData["targetFunc"])) {
                        $grid["TARGET"]["TEXT"] = $requestData["text6"] . "[br]";
                    }

                    if (!empty($requestData["targetPos"])) {
                        $grid["TARGET"]["TEXT"] .= $requestData["text7"] . "[br]";
                    }
                }
            }

            $attach = [];
            $attach1 = new \CIMMessageParamAttach(null, "#9dcf00");
            $attach2 = new \CIMMessageParamAttach(null, "#9dcf00");
            $attach3 = new \CIMMessageParamAttach(null, CIMMessageParamAttach::TRANSPARENT);
            $attach4 = new \CIMMessageParamAttach(null, CIMMessageParamAttach::TRANSPARENT);

            if (!empty($grid["PROGRAM"])) {
                $attach1->AddGrid([
                    [
                        "NAME" => $grid["PROGRAM"]["NAME"],
                        "VALUE" => $grid["PROGRAM"]["TEXT"],
                        "DISPLAY" => "BLOCK"
                    ]
                ]);
                $attach[] = $attach1;
            }

            if (!empty($grid["PROGRAM"]) && !empty($grid["TARGET"])) {
                $attach3->AddMessage("[br]");
                $attach[] = $attach3;
            }

            if (!empty($grid["TARGET"])) {
                $attach2->AddGrid([
                    [
                        "NAME" => $grid["TARGET"]["NAME"],
                        "VALUE" => $grid["TARGET"]["TEXT"],
                        "DISPLAY" => "BLOCK"
                    ]
                ]);
                $attach[] = $attach2;
            }

            $attach4->AddMessage("[br]");

            $attach4->AddLink([
                "NAME" => $requestData["btnText"],
                "LINK" => $programHref . "?complete"
            ]);

            $attach[] = $attach4;

            $arMessageFields = [
                "FROM_USER_ID" => $requestData["managerId"],
                "TO_USER_ID" => $requestData["managerId"],
                "NOTIFY_MODULE" => $moduleId,
                "NOTIFY_TAG" => $tagNotify,
                "NOTIFY_MESSAGE" => $text,
                "ATTACH" => $attach
            ];
    
            \CIMNotify::Add($arMessageFields);

            if ($pushSend) {
                Push::add([$employeeId], [
                    "module_id" => $moduleId,
                    "push" => [
                        "message" => $text
                    ]
                ]);
            }
        }

        echo "success";
    } else if ($requestData["action"] === "finish-adm") {
        $userFieldsUpdate = [];

        if (isset($requestData["checkNextProgram"]) && $requestData["checkNextProgram"] === "Y") {
            Ipr::createNewProgramAfterFinished((int) $requestData["programId"]);
        }

        if (isset($requestData["checkWorkPos"]) && $requestData["checkWorkPos"] === "Y") {
            $userFieldsUpdate["WORK_POSITION"] = $requestData["targetFunc"];
        }

        if (isset($requestData["checkUfPos"]) && $requestData["checkUfPos"] === "Y") {
            $userFieldsUpdate["UF_POSITION"] = $requestData["targetPosId"];
        }

        if (isset($requestData["compReceived"]) && !empty($requestData["compReceived"])) {
            $requestData["compReceived"] = \CUtil::JsObjectToPhp($requestData["compReceived"]);

            foreach ($requestData["compReceived"] as $key => $comp) {
                $userFieldsUpdate["UF_COMPETENTIES"][] = (int) $comp;
                $userFieldsUpdate["UF_COMP_SUPPORT"][] = (int) $comp;
            }
        }

        if (!empty($userFieldsUpdate)) {
            $user = UserTable::getList([
                "select" => ["ID", "UF_COMPETENTIES", "UF_COMP_SUPPORT"],
                "order" => ["ID" => "ASC"],
                "filter" => ["ACTIVE" => "Y", "ID" => $requestData["sotrId"]],
                "limit" => 1
            ]);

            if ($userInfo = $user->Fetch()) {
                if (!empty($userInfo["UF_COMPETENTIES"])) {
                    $userFieldsUpdate["UF_COMPETENTIES"] = (isset($userFieldsUpdate["UF_COMPETENTIES"]) && !empty($userFieldsUpdate["UF_COMPETENTIES"])) ? array_unique(array_merge($userFieldsUpdate["UF_COMPETENTIES"], $userInfo["UF_COMPETENTIES"])) : $userInfo["UF_COMPETENTIES"];
                }

                if (!empty($userInfo["UF_COMP_SUPPORT"])) {
                    $userFieldsUpdate["UF_COMP_SUPPORT"] = (isset($userFieldsUpdate["UF_COMP_SUPPORT"]) && !empty($userFieldsUpdate["UF_COMP_SUPPORT"])) ? array_unique(array_merge($userFieldsUpdate["UF_COMP_SUPPORT"], $userInfo["UF_COMP_SUPPORT"])) : $userInfo["UF_COMP_SUPPORT"];
                }
            }

            (new \CUser)->Update($requestData["sotrId"], $userFieldsUpdate);
        }
        
        // update status pprogram
        Element::Update($requestData["programId"], [], ["STATUS" => "FINISHED"]);

        // update finish date
        Element::Update($requestData["programId"], [], ["FINISH_FACT" => $datetime->format("Y-m-d H:i:s")], false);

        // stop bizproc
        $iprIblock = Option::get($moduleId, "ipr_iblock_ipr");

        if ($iprIblock) {
            $arDocumentStates = CBPDocument::GetDocumentStates(
                ["iblock", "CIBlockDocument", "iblock_" . $iprIblock],
                ["iblock", "CIBlockDocument", $requestData["programId"]]
            );

            if (count($arDocumentStates) > 500 ) {
                die();
            }

            foreach ($arDocumentStates as $arDocumentState) {
                $stopWorkflowId = $arDocumentState['ID'];
                
                $arState = CBPStateService::GetWorkflowState($stopWorkflowId);
                if (count($arState) > 0) {
                    CBPDocument::TerminateWorkflow(
                        $stopWorkflowId,
                        $arState["DOCUMENT_ID"],
                        $arErrorsTmp
                    );
                    
                    if (count($arErrorsTmp) > 0) {
                        foreach ($arErrorsTmp as $e)
                        $errorMessage .= $e["message"].". ";
                    }
                }
                
            }
        }

        echo "success";
    } else if ($requestData["action"] === "resume-sotr" || $requestData["action"] === "resume-adm") {
        // update status pprogram
        Element::Update($requestData["programId"], [], ["STATUS" => "WORK"]);
        
        // delete confirm head
        if ($imSend && $requestData["action"] === "resume-sotr") {
            \CIMNotify::DeleteByTag($tagNotify);
        }

        echo "success";
    } else {
        echo "error";
    }
}

require_once($_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/prolog_before.php');
