<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();

$arComponentParameters = array(
	"GROUPS" => array(
	),
	"PARAMETERS" => array(
		"SEF_MODE" => Array(
			"positions_list" => array(
				"NAME" => GetMessage("COMPETENTIES_LIST"),
				"DEFAULT" => "ku/competenties/",
				"VARIABLES" => array(),
			),
			"positions_detail" => array(
				"NAME" => GetMessage("COMPETENTIES_DETAIL"),
				"DEFAULT" => "ku/competenties/#ELEMENT_ID#/",
				"VARIABLES" => array(),
			),
		),
	),
);
?>
