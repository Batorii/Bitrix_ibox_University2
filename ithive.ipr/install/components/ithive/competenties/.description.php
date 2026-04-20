<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();

$arComponentDescription = array(
	"NAME" => GetMessage("IBLOCK_COMPETENTIES_NAME"),
	"DESCRIPTION" => GetMessage("IBLOCK_COMPETENTIES_DESCRIPTION"),
	"ICON" => "/images/positions_all.gif",
	"COMPLEX" => "Y",
	"PATH" => array(
		"ID" => "service",
		"CHILD" => array(
			"ID" => "POSITIONS",
			"NAME" => GetMessage("T_IBLOCK_DESC_COMPETENTIES"),
			"SORT" => 10,
			"CHILD" => array(
				"ID" => "COMPETENTIES_cmpx",
			),
		),
	),
);

?>