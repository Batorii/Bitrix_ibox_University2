<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();

$arComponentDescription = array(
	"NAME" => GetMessage("IBLOCK_IPR_NAME"),
	"DESCRIPTION" => GetMessage("IBLOCK_IPR_DESCRIPTION"),
	"ICON" => "/images/ipr_all.gif",
	"COMPLEX" => "Y",
	"PATH" => array(
		"ID" => "service",
		"CHILD" => array(
			"ID" => "ipr",
			"NAME" => GetMessage("T_IBLOCK_DESC_IPR"),
			"SORT" => 10,
			"CHILD" => array(
				"ID" => "ipr_cmpx",
			),
		),
	),
);

?>