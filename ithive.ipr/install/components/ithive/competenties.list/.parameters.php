<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();

$arComponentParameters = array(
	"GROUPS" => array(
	),
	"PARAMETERS" => array(
		"SEF_MODE" => Array(
			"positions_list" => array(
				"NAME" => GetMessage("T_IBLOCK_COMPETENTIES_LIST"),
				"DEFAULT" => "/university/competenties/",
				"VARIABLES" => array(),
			),
			"positions_detail" => array(
				"NAME" => GetMessage("T_IBLOCK_COMPETENTIES_DETAIL"),
				"DEFAULT" => "/university/competenties/#ELEMENT_ID#/",
				"VARIABLES" => array(),
			),
		),
	),
);
?>
