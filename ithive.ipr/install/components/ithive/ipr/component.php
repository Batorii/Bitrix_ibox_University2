<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
$arDefaultUrlTemplates404 = array(
    "ipr_detail" => "personal/user/#USER_ID#/ipr/show/#ELEMENT_ID#/",
    "ipr_edit" => "personal/user/#USER_ID#/ipr/edit/#ELEMENT_ID#/",
    "ipr_list" => "personal/user/#USER_ID#/",
    "ipr_competenties_edit" => "personal/user/#USER_ID#/ipr/competenties_edit/",
    "ku_personal_cabinet" => "personal/user/#USER_ID#/ku/cabinet/",
    "ipr_edit_next_template" => "personal/user/#USER_ID#/ipr/#ELEMENT_ID#/edit-next-template/",
    "ipr_add_competencies" => "personal/user/#USER_ID#/ipr/edit/#ELEMENT_ID#/add_competencies/",
    "ipr_add_competence_action" => "personal/user/#USER_ID#/ipr/edit/#ELEMENT_ID#/add_action/#ACTION_CODE#/#COMPETENCE_ID#/",
    "ipr_complete" => "personal/user/#USER_ID#/ipr/#ELEMENT_ID#/complete/",
);

$arDefaultVariableAliases404 = array();

$arDefaultVariableAliases = array();

$arComponentVariables = array(
    "ELEMENT_ID",
    "USER_ID",
);

if($arParams["SEF_MODE"] == "Y")
{
    $arVariables = array();

    $arUrlTemplates = CComponentEngine::makeComponentUrlTemplates($arDefaultUrlTemplates404, $arParams["SEF_URL_TEMPLATES"]);
    $arVariableAliases = CComponentEngine::makeComponentVariableAliases($arDefaultVariableAliases404, $arParams["VARIABLE_ALIASES"]);

    $engine = new CComponentEngine($this);
    if (CModule::IncludeModule('iblock'))
    {
        $engine->addGreedyPart("#SECTION_CODE_PATH#");
        $engine->setResolveCallback(array("CIBlockFindTools", "resolveComponentEngine"));
    }
    $componentPage = $engine->guessComponentPath(
        $arParams["SEF_FOLDER"],
        $arUrlTemplates,
        $arVariables
    );

    $b404 = false;
    if(!$componentPage)
    {
        $componentPage = "ipr";
        $b404 = true;
    }

    CComponentEngine::initComponentVariables($componentPage, $arComponentVariables, $arVariableAliases, $arVariables);

    $arResult = array(
        "FOLDER" => $arParams["SEF_FOLDER"],
        "URL_TEMPLATES" => $arUrlTemplates,
        "VARIABLES" => $arVariables,
        "ALIASES" => $arVariableAliases,
    );
}

if ($arParams["SEF_MODE"] == "N" && $arParams["ICLUDE_FROM_SCRIPT"] == "Y"){

    $arResult = array(

    );
    $componentPage = "ipr_list";
}

$this->includeComponentTemplate($componentPage);