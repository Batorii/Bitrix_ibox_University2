<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();

$arComponentDescription = array(
	"NAME" => GetMessage("IBLOCK_POSITIONS_NAME"),
	"DESCRIPTION" => GetMessage("IBLOCK_POSITIONS_DESCRIPTION"),
	"ICON" => "/images/positions_all.gif",
	"COMPLEX" => "Y",
	"PATH" => array(
		"ID" => "service",
		"CHILD" => array(
			"ID" => "POSITIONS",
			"NAME" => GetMessage("T_IBLOCK_DESC_POSITIONS"),
			"SORT" => 10,
			"CHILD" => array(
				"ID" => "POSITIONS_cmpx",
			),
		),
	),
);

?>