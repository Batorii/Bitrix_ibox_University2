<?php
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
use Bitrix\Main\Config\Option;
?>

<?php
if (Option::get('ithive.ipr', 'show_reviews') === 'Y') {
	$APPLICATION->IncludeComponent(
		"ithive:ipr.course.review.add",
		"",
		[

		]
	);
} else {
	$APPLICATION->IncludeComponent(
        "ithive:ipr.courses.rating",
        "",
        [
            'COURSE_ID' => $_REQUEST['COURSE_ID'],
            'DETAIL' => 'Y'
        ]
    );
}

?>

<?php
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");
?>