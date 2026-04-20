<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();

$arComponentParameters = array(
	"GROUPS" => array(
	),
	"PARAMETERS" => array(
		"SEF_MODE" => Array(
			"positions_list" => array(
				"NAME" => GetMessage("T_IBLOCK_POSITIONS_LIST"),
				"DEFAULT" => "/university/positions/",
				"VARIABLES" => array(),
			),
			"positions_detail" => array(
				"NAME" => GetMessage("T_IBLOCK_POSITIONS_DETAIL"),
				"DEFAULT" => "/university/positions/#ELEMENT_ID#/",
				"VARIABLES" => array(),
			),
		),
	),
);
?>
