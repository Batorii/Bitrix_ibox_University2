<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
use Bitrix\Main\Localization\Loc;
Loc::loadMessages($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/ithive.ipr/public/mobile/university/learning/index.php");
$APPLICATION->SetTitle(Loc::getMessage('TITLE'));?>

<?$APPLICATION->IncludeComponent(
	"ithive:learning.student.certificates",
	"mobile-courses",
	array(
		"COURSE_DETAIL_TEMPLATE" => "/mobile/university/learning/course.php?COURSE_ID=#COURSE_ID#&INDEX=Y",
		"TESTS_LIST_TEMPLATE" => "course.php?COURSE_ID=#COURSE_ID#&TEST_LIST=Y",
		"SET_TITLE" => "N",
		"COMPONENT_TEMPLATE" => "courses"
	),
	false
);?>

<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>