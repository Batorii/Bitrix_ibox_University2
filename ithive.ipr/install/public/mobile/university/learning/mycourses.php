<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle(""); ?>

<?$APPLICATION->IncludeComponent("ithive:learning.student.certificates", "courses", Array(
	"COURSE_DETAIL_TEMPLATE" => "course.php?COURSE_ID=#COURSE_ID#&INDEX=Y",	// URL, ведущий на страницу с детальным просмотром курса
		"TESTS_LIST_TEMPLATE" => "course.php?COURSE_ID=#COURSE_ID#&TEST_LIST=Y",	// URL, ведущий на страницу со списком тестов
		"SET_TITLE" => "Y",	// Устанавливать заголовок страницы
	),
	false
);?>

<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>