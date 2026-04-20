<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();

$arComponentDescription = array(
	"NAME" => GetMessage("IPR_LIST_NAME"),
	"DESCRIPTION" => GetMessage("IPR_LIST_DESCRIPTION"),
	"ICON" => "/images/ipr_element_list.gif",
	"SORT" => 50,
	"CACHE_PATH" => "Y",
	"PATH" => array(
		"ID" => "service",
		"CHILD" => array(
			"ID" => "ipr",
			"NAME" => GetMessage("IPR_LIST_NAME"),
			"SORT" => 35,
		)
	),
);

?>