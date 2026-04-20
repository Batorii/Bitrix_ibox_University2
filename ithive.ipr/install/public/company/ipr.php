<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
?>
<?$APPLICATION->IncludeComponent(
	"ithive:ipr",
	"",
	Array(
		"SEF_FOLDER" => "/company/",
		"SEF_MODE" => "Y",
		"SEF_URL_TEMPLATES" => Array(
			"ipr_detail" => "personal/user/#USER_ID#/ipr/show/#ELEMENT_ID#/",
			"ipr_edit" => "personal/user/#USER_ID#/ipr/edit/#ELEMENT_ID#/",
			"ipr_list" => "personal/user/#USER_ID#/"
		),
		"COMPANY_COMPETENCY_SECTION_ID" => \COption::GetOptionString("ithive.ipr", "ipr_section_corp_competenties"),
		"COMPANY_COMPETENCY_POSITION_CODE" => "COMPANY_COMPETENCY",
	)
);?>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>