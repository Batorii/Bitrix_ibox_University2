<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();

$arComponentDescription = array(
	"NAME" => GetMessage("IPR_EDIT_NAME"),
	"DESCRIPTION" => GetMessage("IPR_EDIT_DESCRIPTION"),
	"ICON" => "/images/ipr_element_edit.gif",
	"SORT" => 50,
	"CACHE_PATH" => "Y",
	"PATH" => array(
		"ID" => "service",
		"CHILD" => array(
			"ID" => "ipr",
			"NAME" => GetMessage("IPR_NAME"),
			"SORT" => 35,
		)
	),
);

?>