<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();

$arComponentDescription = array(
	"NAME" => GetMessage("IPR_DETAIL_NAME"),
	"DESCRIPTION" => GetMessage("IPR_DETAIL_DESCRIPTION"),
	"ICON" => "/images/ipr_element_detail.gif",
	"SORT" => 50,
	"CACHE_PATH" => "Y",
	"PATH" => array(
		"ID" => "service",
		"CHILD" => array(
			"ID" => "ipr",
			"NAME" => GetMessage("IPR_DETAIL_NAME"),
			"SORT" => 35,
		)
	),
);

?>