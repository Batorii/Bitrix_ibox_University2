<?php
require_once($_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php');

use Bitrix\Iblock\PropertyEnumerationTable;
use Bitrix\Main\Localization\Loc;
use IPR\ExtendedFields;
use Bitrix\Main\Config\Option;

Loc::loadMessages(__FILE__);

global $USER;

CModule::IncludeModule('ithive.ipr');
CModule::IncludeModule('iblock');

$request = \Bitrix\Main\Application::getInstance()->getContext()->getRequest()->toArray();

# region Process form fields
$iblockId = Option::get('ithive.ipr', "ipr_program_templates");
// Competence
$competenceList = $request['compitenties'];
$competenceList = array_unique($competenceList);
// Name
if (LANG_CHARSET === "windows-1251"){
    $name =  iconv('utf-8', 'windows-1251', $request['program_name']);
} else {
    $name =  $request['program_name'];
}
// Program type
$programType = $request['program_type'];
$typeId = CIBlockPropertyEnum::GetList([], ["IBLOCK_ID" => $iblockId, "CODE" => "PROGRAM_TYPE", "XML_ID" => strtoupper($programType)])->Fetch()["ID"];
// Action
$action = $request['action'];
// Extension fields
$exFields = ExtendedFields::getExtendedFields();
foreach ($exFields as $fieldCode => $fieldData)
{
    $PROP[$fieldCode] = $request[$fieldCode];
}
// Deadline
$PROP['DEADLINE'] = $request['deadline_period'];
// Send boss agreement
$sendBossId = CIBlockPropertyEnum::GetList([], ["IBLOCK_ID" => $iblockId, "CODE" => "SEND_BOSS_AGREEMENT"])->Fetch()["ID"];
$PROP['SEND_BOSS_AGREEMENT'] = $request['send_boss_agreement'] ? $sendBossId : '';
// Target function
if (LANG_CHARSET === "windows-1251"){
    $PROP['TARGET_FUNCTION'] =  iconv('utf-8', 'windows-1251', $request['target_function']);
} else {
    $PROP['TARGET_FUNCTION'] =  $request['target_function'];
}
// Target position
$PROP['TARGET_POSITION'] = $request['target_position'];
// Next program
$PROP['NEXT_PROGRAM'] = $request['next_program'];
// Competence deadline
$PROP['COMPETENCE_DEADLINE'] = trim(serialize($request['competence_deadline']));
# endregion

if ($request['set_auto_start'] == 'Y') {
    $PROP['AUTO_START'] = PropertyEnumerationTable::getRow([
        'select' => ['ID'],
        'filter' => [
            '=PROPERTY.IBLOCK_ID' => $iblockId,
            '=PROPERTY.CODE' => 'AUTO_START',
            '=XML_ID' => 'AUTO_START_Y',
        ],
    ])['ID'];
}
$PROP['AUTO_START_DEPT'] = implode(',', $request['autostartDepartments'] ?: []);

if ($action == "create") {
    $el = new CIBlockElement;
    $PROP['PROGRAM_TYPE'] = $typeId;
    $PROP['COMPETENCIES'] = $competenceList;

    $arLoadProductArray = [
        "IBLOCK_ID" => $iblockId,
        "PROPERTY_VALUES" => $PROP,
        "NAME" => $name,
        "ACTIVE" => "Y",
    ];

    if (!$PRODUCT_ID = $el->Add($arLoadProductArray)) {
        echo "error";
    }
}
if ($action == 'edit') {
    $el = new CIBlockElement;
    $PROP['PROGRAM_TYPE'] = $typeId;
    $PROP['COMPETENCIES'] = $competenceList;

    $arLoadProductArray = [
        "IBLOCK_ID" => $iblockId,
        "PROPERTY_VALUES" => $PROP,
        "NAME" => $name,
        "ACTIVE" => "Y",
        "MODIFIED_BY" => $USER->GetID()
    ];

    if (!$PRODUCT_ID = $el->Update($request['program_id'], $arLoadProductArray)) {
        echo "error";
    }
}

die;



