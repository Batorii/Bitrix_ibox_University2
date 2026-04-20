<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();

$arComponentDescription = array(
	"NAME" => GetMessage('LL_SUM_TABLE_COMPONENT_NAME'),
	"DESCRIPTION" => GetMessage('LL_SUM_TABLE_COMPONENT_DESCRIPTION'),
	"ICON" => "images/hl_list.gif",
	"CACHE_PATH" => "Y",
	"SORT" => 10,
	"PATH" => array(
		"ID" => "ITHIVE",
		"CHILD" => array(
			"ID" => "ll",
			//"NAME" => GetMessage('LL_SUM_TABLE_COMPONENT_CATEGORY_TITLE'),
		),
	),
);

?>