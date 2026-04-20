<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();

$arComponentParameters = array(
	"GROUPS" => array(
	),
	"PARAMETERS" => array(
		"SEF_MODE" => Array(
			"ipr_list" => array(
				"NAME" => GetMessage("T_IBLOCK_SEF_PAGE_HR_CANDIDATES"),
				"DEFAULT" => "company/personal/user/#USER_ID#/",
				"VARIABLES" => array(),
			),
			"ipr_detail" => array(
				"NAME" => GetMessage("T_IBLOCK_IPR_DETAIL"),
				"DEFAULT" => "/company/personal/user/#USER_ID#/ipr/show/#ELEMENT_ID#/",
				"VARIABLES" => array(),
			),
			"ipr_edit" => array(
				"NAME" => GetMessage("T_IBLOCK_IPR_EDIT"),
				"DEFAULT" => "/company/personal/user/#USER_ID#/ipr/edit/#ELEMENT_ID#/",
				"VARIABLES" => array(),
			),
		),
	),
);
?>
