<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();

$arComponentParameters = array(
	"GROUPS" => array(
	),
	"PARAMETERS" => array(
		"SEF_MODE" => Array(
			"ipr_list" => array(
				"NAME" => GetMessage("BN_P_IBLOCK_TYPE"),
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
			"ipr_competenties_edit" => array(
				"NAME" => GetMessage("T_IBLOCK_IPR_COMPETENTIES_EDIT"),
				"DEFAULT" => "/company/personal/user/#USER_ID#/ipr/competenties_edit/",
				"VARIABLES" => array(),
			),
			"ku_personal_cabinet" => array(
				"NAME" => GetMessage("T_IBLOCK_KU_CABINET"),
				"DEFAULT" => "/personal/user/#USER_ID#/ku/cabinet/",
				"VARIABLES" => array(),
			),
		),
		"COMPANY_COMPETENCY_SECTION_ID" => array(
			"PARENT" => "BASE",
			"NAME" => "COMPANY_COMPETENCY_SECTION_ID",
			"TYPE" => "STRING",
			"MULTIPLE" => "N",
			"DEFAULT" => "",
		),
		"COMPANY_COMPETENCY_POSITION_CODE" => array(
			"PARENT" => "BASE",
			"NAME" => "COMPANY_COMPETENCY_POSITION_CODE",
			"TYPE" => "STRING",
			"MULTIPLE" => "N",
			"DEFAULT" => "",
		),

	),
);
?>
