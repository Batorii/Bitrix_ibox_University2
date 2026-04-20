<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();

$arComponentDescription = array(
	"NAME" => GetMessage("USERS_LIST_NAME"),
	"DESCRIPTION" => GetMessage("USERS_LIST_DESCRIPTION"),
	"ICON" => "/images/users_list_all.gif",
	"COMPLEX" => "Y",
	"PATH" => array(
		"ID" => "service",
		"CHILD" => array(
			"ID" => "ipr",
			"NAME" => GetMessage("USERS_LIST_NAME"),
			"SORT" => 10,
			"CHILD" => array(
				"ID" => "users_lits",
			),
		),
	),
);

?>