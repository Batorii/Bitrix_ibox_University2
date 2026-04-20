<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();

if(!CModule::IncludeModule("intranet") || !CModule::IncludeModule("iblock"))
	return;

$arComponentParameters = array(
	"GROUPS" => array(
	),
	"PARAMETERS" => array(
		"TMTASKS_GROUP" => Array(
			"PARENT" => "",
			"NAME" => GetMessage("TMTASKS_GROUP"),
			"TYPE" => "STRING",
			"DEFAULT" => "49",
		),
		"REPORTS_IBLOCK" => Array(
			"PARENT" => "",
			"NAME" => GetMessage("REPORTS_IBLOCK"),
			"TYPE" => "STRING",
			"DEFAULT" => "53",
		),
		"ABSENCE_IBLOCK" => Array(
			"PARENT" => "",
			"NAME" => GetMessage("ABSENCE_IBLOCK"),
			"TYPE" => "STRING",
			"DEFAULT" => "3",
		),
		"CACHE_TIME"  =>  Array("DEFAULT"=>3600),
	),
);

?>
