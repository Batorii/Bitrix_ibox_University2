<?php

use Bitrix\Main\Loader;
use Bitrix\Main\Config\Option;
use Bitrix\Main\Localization\Loc;

$prolog_admin_before = $_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/prolog_admin_before.php';
$prolog_admin_after = $_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/prolog_admin_after.php';
$epilog_admin = $_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/epilog_admin.php';
$prolog = $_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/learning/prolog.php';

require_once($prolog_admin_before);

Loc::loadMessages(__FILE__);

if (!Loader::includeModule('learning'))
{
	require($prolog_admin_before); // second system's prolog

	if (IsModuleInstalled('learning') && defined('LEARNING_FAILED_TO_LOAD_REASON'))
		echo LEARNING_FAILED_TO_LOAD_REASON;
	else
		CAdminMessage::ShowMessage(Loc::getMessage('LEARNING_MODULE_NOT_FOUND'));

	require($epilog_admin); // system's epilog
	exit();
}
require_once($prolog);
Loc::loadLanguageFile(__FILE__);
Loc::loadLanguageFile($_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/learning/admin/learn_test_result_admin.php');
$ATTEMPT_ID = intval($GLOBALS['ATTEMPT_ID']);
$r = CTestAttempt::GetList(
	[],
	[
		'ID' => $ATTEMPT_ID,
		'ACCESS_OPERATIONS' =>
			CLearnAccess::OP_LESSON_READ
		]
	);

$arAttempt = $r->GetNext();

$sTableID = "t_test_result_admin";
$oSort = new CAdminSorting($sTableID, "ID", "desc"); // sort initializing
$lAdmin = new CAdminList($sTableID, $oSort); // list initializing

$arFilterFields = [
	"filter_question_name",
	"filter_id",
	"filter_answered",
	"filter_correct"
];

$lAdmin->InitFilter($arFilterFields); // filter initializing

$arFilter = [
	"ID" => $filter_id,
	"ANSWERED" => $filter_answered,
	"CORRECT" => $filter_correct,
	"?QUESTION_NAME" => $filter_question_name
];

if ($ATTEMPT_ID > 0)
{
	$arFilter["ATTEMPT_ID"] = $ATTEMPT_ID;
}

if($lAdmin->EditAction()) // save from the list
{
	foreach($FIELDS as $ID=>$arFields)
	{
		if(!$lAdmin->IsUpdated($ID))
			continue;

		$DB->StartTransaction();
		$ID = intval($ID);

		$ob = new CTestResult;
		if(!$ob->Update($ID, $arFields))
		{
			if($e = $APPLICATION->GetException())
			{
				$lAdmin->AddUpdateError(Loc::getMessage("SAVE_ERROR").$ID.": ".$e->GetString(), $ID);
				$DB->Rollback();
			}
		}
		else
		{
			$ob->OnTestResultChange($ID);
		}
		$DB->Commit();
	}
}

// group and single actions processing
if($arID = $lAdmin->GroupAction())
{
	if($_REQUEST['action_target']=='selected')
	{
		$rsData = CTestResult::GetList([$by => $order], $arFilter);
		while($arRes = $rsData->Fetch())
			$arID[] = $arRes['ID'];
	}

	foreach($arID as $ID)
	{
		if($ID == '')
			continue;

		$ID = intval($ID);
		switch($_REQUEST['action'])
		{
		case "delete":
			@set_time_limit(0);
			$DB->StartTransaction();
			if(!CTestResult::Delete($ID))
			{
				$DB->Rollback();
				$lAdmin->AddGroupError(Loc::getMessage("LEARNING_DELETE_ERROR"), $ID);
			}
			else
			{
				CTestAttempt::RecountQuestions($ATTEMPT_ID);
				CTestAttempt::OnAttemptChange($ATTEMPT_ID);
			}
			$DB->Commit();
			break;
		}
	}
}

// fetch data
$rsData = CTestResult::GetList([$by=>$order],$arFilter);
$rsData = new CAdminResult($rsData, $sTableID);
$rsData->NavStart();

// navigation string setup
$lAdmin->NavText($rsData->GetNavPrint(Loc::getMessage("LEARNING_ADMIN_RESULTS")));


// list header
$lAdmin->AddHeaders([
	["id"=>"ID", "content"=>"ID", "sort"=>"id", "default"=>true],
	["id"=>"QUESTION_NAME", "content"=>Loc::getMessage('LEARNING_ADMIN_QUESTION_NAME'), "sort" =>"question_name", "default"=>true],
	["id"=>"ANSWERED", "content"=>Loc::getMessage('LEARNING_ADMIN_ANSWERED'),"sort" => "answered", "default"=>true],
	["id"=>"CORRECT", "content"=>Loc::getMessage('LEARNING_ADMIN_CORRECT'),"sort" => "correct", "default"=>true],
	["id"=>"POINT", "content"=>Loc::getMessage('LEARNING_ADMIN_POINT'),"sort"=>"point", "default"=>true],
	["id"=>"RESPONSE_TEXT", "content"=>Loc::getMessage('LEARNING_ADMIN_USER_RESPONSE_TEXT'), "default"=>true],
	["id"=>"CORRECT_REQUIRED", "content"=>Loc::getMessage('LEARNING_CORRECT_REQUIRED'), "default"=> false],
]);

// building list
while($arRes = $rsData->NavNext(true, "f_"))
{
	$arRes['RESPONSE_TEXT'] = '';
	$result = CLQuestion::GetByID($arRes['QUESTION_ID']);
	$arData = $result->Fetch();
	if ($arData['QUESTION_TYPE'] === 'T')
		$arRes['RESPONSE_TEXT'] = htmlspecialcharsbx($arRes['RESPONSE']);
	elseif ( ! empty($arRes['RESPONSE']) )
	{
		$arResponseIDs = explode(',', $arRes['RESPONSE']);
		foreach ($arResponseIDs as $responseID)
		{
			$rsResponse = CLAnswer::GetByID((int) $responseID);
			$arResponseData = $rsResponse->GetNext();

			if ($arRes['RESPONSE_TEXT'] <> '')
				$arRes['RESPONSE_TEXT'] .=  '<hr>';

			$arRes['RESPONSE_TEXT'] .=  $arResponseData['ANSWER'];
		}
	}

	$row =& $lAdmin->AddRow($f_ID, $arRes);
	$row->AddInputField("POINT", ["size"=>"3"]);
	$row->AddCheckField("ANSWERED");
	$row->AddCheckField("CORRECT");
	$row->AddViewField('RESPONSE_TEXT', $arRes['RESPONSE_TEXT']);
	$row->AddViewField("CORRECT_REQUIRED", $arData["CORRECT_REQUIRED"] === "Y" ? Loc::getMessage("LEARNING_YES") : Loc::getMessage("LEARNING_NO"));

	$arActions = [];

	$arActions[] = [
		"ICON"=>"edit",
		"DEFAULT" => "Y",
		"TEXT"=>Loc::getMessage("MAIN_ADMIN_MENU_EDIT"),
		"ACTION"=>$lAdmin->ActionRedirect("learn_test_result_edit.php?lang=".LANG."&ID=".$f_ID."&ATTEMPT_ID=".$ATTEMPT_ID.GetFilterParams("filter_", false))
	];

	$arActions[] = ["SEPARATOR"=>true];

	$arActions[] = [
		"ICON"=>"delete",
		"TEXT"=>Loc::getMessage("MAIN_ADMIN_MENU_DELETE"),
		"ACTION"=>"if(confirm('".GetMessageJS('LEARNING_CONFIRM_DEL_MESSAGE')."')) ".$lAdmin->ActionDoGroup($f_ID, "delete","ATTEMPT_ID=".$ATTEMPT_ID)
    ];

	$row->AddActions($arActions);

}

// list footer
$lAdmin->AddFooter(
	[
		["title"=>Loc::getMessage("MAIN_ADMIN_LIST_SELECTED"), "value"=>$rsData->SelectedRowsCount()],
		["counter"=>true, "title"=>Loc::getMessage("MAIN_ADMIN_LIST_CHECKED"), "value"=>"0"],
	]
);

$lAdmin->AddGroupActionTable([
	"delete"=>Loc::getMessage("MAIN_ADMIN_LIST_DELETE"),
]);

$adminChain->AddItem(["TEXT"=>Loc::getMessage("LEARNING_ADMIN_RESULTS"), "LINK"=>""]);

$lAdmin->AddAdminContextMenu([]);

$lAdmin->CheckListMode();

$GLOBALS['APPLICATION']->SetTitle(Loc::getMessage("ITHIVE_IPR_TEST_RESULT_RESULT_LAST_ATTEMPT").($arAttempt ? ": ".$arAttempt["~TEST_NAME"].": ".$arAttempt["~USER_NAME"] : ""));
require($prolog_admin_after);

$filter = new CAdminFilter(
	$sTableID."_filter",
	[
		"ID",
		Loc::getMessage("LEARNING_ADMIN_ANSWERED"),
		Loc::getMessage("LEARNING_ADMIN_CORRECT"),
	]
);

$arUserGroups = $GLOBALS['USER']->GetUserGroupArray();
if (
    !empty(Option::get("ithive.ipr", "ipr_group_ithive_training_reports"))
    &&
    in_array(Option::get("ithive.ipr", "ipr_group_ithive_training_reports"), $arUserGroups)
) {

} elseif (defined("LEARNING_ADMIN_ACCESS_DENIED")) {
    $APPLICATION->AuthForm(Loc::getMessage("ACCESS_DENIED"), false);
}

?>

<form name="form1" method="GET" action="<?echo $APPLICATION->GetCurPage()?>" onsubmit="return this.set_filter.onclick();">
<?$filter->Begin();?>

	<tr>
		<td><b><?echo Loc::getMessage("LEARNING_ADMIN_QUESTION_NAME")?>:</b></td>
		<td align="left">
			<input type="text" name="filter_question_name" size="50" value="<?echo htmlspecialcharsex($filter_question_name)?>" size="30">&nbsp;<?=ShowFilterLogicHelp()?>
		</td>
	</tr>

	<tr>
		<td>ID:</b></td>
		<td><input type="text" name="filter_id" value="<?echo htmlspecialcharsbx($filter_id)?>" size="47"></td>
	</tr>

	<tr>
		<td><?=Loc::getMessage("LEARNING_ADMIN_ANSWERED")?>:</td>
		<td>
			<?
			$arr = ["reference"=>[Loc::getMessage("LEARNING_YES"), Loc::getMessage("LEARNING_NO")], "reference_id"=>["Y","N"]];
			echo SelectBoxFromArray("filter_answered", $arr, htmlspecialcharsex($filter_answered), Loc::getMessage('LEARNING_ALL'));
			?>
		</td>
	</tr>

	<tr>
		<td><?=Loc::getMessage("LEARNING_ADMIN_CORRECT")?>:</td>
		<td>
			<?
			$arr = ["reference"=>[Loc::getMessage("LEARNING_YES"), Loc::getMessage("LEARNING_NO")], "reference_id"=>["Y","N"]];
			echo SelectBoxFromArray("filter_correct", $arr, htmlspecialcharsex($filter_correct), Loc::getMessage('LEARNING_ALL'));
			?>
		</td>
	</tr>

<?
$filter->Buttons([
	    "table_id"=>$sTableID,
	    "url"=>$APPLICATION->GetCurPage()."?ATTEMPT_ID=".$ATTEMPT_ID.GetFilterParams("filter_", false), "form"=>"form1"
    ]
);
$filter->End();?>
</form>


<?$lAdmin->DisplayList();?>
<?php
require($epilog_admin);