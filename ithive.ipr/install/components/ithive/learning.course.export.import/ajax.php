<?php
define("NO_KEEP_STATISTIC", true);
define("NOT_CHECK_PERMISSIONS", true);
define("BX_CRONTAB", true);
define("BX_WITH_ON_AFTER_EPILOG", true);
define("BX_NO_ACCELERATOR_RESET", true);

require_once($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php");

use Bitrix\Main\Application,
    Bitrix\Main\Config\Option,
    Bitrix\Main\Web\Json,
    Bitrix\Main\Loader;
use IPR\API\Course;

$context = Application::getInstance()->getContext();
$request = $context->getCurrent()->getRequest();
$userId = (int) $request->get("USER_ID") ?: 0;
$type = $request->get("TYPE") ?: "";
$moduleId = "ithive.ipr";

if (!$type || !Loader::includeModule($moduleId)) {
    return ["ERROR" => "There is not enough data"];
}

if ($type === "export") {
    $courseId = (int) $request->get("COURSE_ID");
    $lessonId = (int) $request->get("LESSON_ID");
    $landingId = (int) $request->get("LANDING_ID") ?: 0;
    $code = $request->get("CODE") ?: "";
    $count = (int) $request->get("COUNT") ?: 0;

    if (!$courseId || !$lessonId || !$count || !$userId) {
        return ["ERROR" => "There is not enough data"];
    }

    $optionName = "{$type}_{$userId}_{$courseId}";
    Option::set($moduleId, $optionName, "0");
    
    new Course\ExportCourse($courseId, $lessonId, $landingId, $code, $count, $userId);
} else if ($type === "unpack" || $type === "import") {
    $fileID = $request->get("FILE_ID") ?: 0;
    $filePath = $request->get("FILE_PATH") ?: false;
    $courseInfo = $request->get("COURSE") ?: false;

    if (!$filePath || !$fileID || ($type === "import" && !$courseInfo && !$userId )) {
        return ["ERROR" => "There is not enough data"];
    }

    if ($type === "import") {
        $courseInfo = Json::decode($courseInfo);
        $courseInfo["SITE_ID"] = $context->getSite();

        if ($request->get("NAME")) {
            $courseInfo["TITLE"] = $request->get("NAME");
        }

        if ($request->get("COURSE_CODE")) {
            $courseInfo["CODE"] = $request->get("COURSE_CODE");
        }

        if ($request->get("SCORM")) {
            $courseInfo["USER_SCORM"] = $request->get("SCORM");
        }

        Course\ImportCourse::$type((int) $userId, (int) $fileID, $courseInfo);
    } else {
        Course\ImportCourse::$type((int) $fileID, $filePath);
    }
}

return true;
