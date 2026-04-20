<?php
/**
 * @global  \CMain $APPLICATION
 */


if (isset($_REQUEST['IFRAME']) && $_REQUEST['IFRAME'] == 'Y')
{
	define('SITE_TEMPLATE_ID', 'landing24');
}

require($_SERVER['DOCUMENT_ROOT'] . '/bitrix/header.php');
use Bitrix\Main\Localization\Loc;

Loc::loadMessages($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/ithive.ipr/public/university/learning/index.php");
$APPLICATION->SetTitle(Loc::getMessage('TITLE'));?>

<?php $APPLICATION->IncludeComponent(
	"ithive:learning",
	"",
	array(
		'COMPONENT_TEMPLATE' => '.default',
		'STRICT_TYPE' => 'Y',
		'TYPE' => 'COURSE',
		'TILE_LANDING_MODE' => 'view',
		'TILE_SITE_MODE' => 'view',
		'EDIT_FULL_PUBLICATION' => 'Y',
		'EDIT_PANEL_LIGHT_MODE' => 'Y',
		'REOPEN_LOCATION_IN_SLIDER' => 'Y',
		'DRAFT_MODE' => 'Y',
		"COURSE_DETAIL_TEMPLATE" => "course/#COURSE_ID#/?INDEX=Y",
		"TESTS_LIST_TEMPLATE" => "course/#COURSE_ID#/?TEST_LIST=Y",
		"SET_TITLE" => "N",
		"COMPOSITE_FRAME_MODE" => "A",
		"COMPOSITE_FRAME_TYPE" => "AUTO",
		"DISPLAY_BOTTOM_PAGER" => "Y",
		"DISPLAY_TOP_PAGER" => "N",
		"PAGER_BASE_LINK_ENABLE" => "N",
		"PAGER_DESC_NUMBERING" => "N",
		"PAGER_DESC_NUMBERING_CACHE_TIME" => "36000",
		"PAGER_SHOW_ALL" => "N",
		"PAGER_SHOW_ALWAYS" => "N",
		"PAGER_TEMPLATE" => ".default",
		"PAGER_TITLE" => "",
		"SEF_FOLDER" => "/university/learning/",
		"SEF_MODE" => "Y",
		"SEF_URL_TEMPLATES" => array(
			"list" => "/",
			"add_course" => "add/course/0/",
			"course" => "course/#COURSE_ID#/",
			"edit_course" => "edit/course/#ID#/",
			'landing_view' => 'lesson/#site_edit#/view/#landing_edit#/',
			'landing_edit' => 'lesson/#site_show#/#landing_edit#/',
		)
	),
	false,
	array(
		'HIDE_ICONS' => 'Y'
	)
); ?>


<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>