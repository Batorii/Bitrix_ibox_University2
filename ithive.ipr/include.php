<?php

use \Bitrix\Main\Config\Option;

\Bitrix\Main\Loader::registerAutoLoadClasses('ithive.ipr', [
    "\IPR\Common" => 'classes/general/common.php',
    "\IPR\Position" => 'classes/general/position.php',
    "\IPR\Competency" => 'classes/general/competency.php',
    "\IPR\Program" => 'classes/general/program.php',
    "\IPR\Element" => 'classes/general/element.php',
    "\IPR\Book" => 'classes/general/book.php',
    "\IPR\History" => 'classes/general/history.php',
    "\IPR\Action" => 'classes/general/action.php',
    "\IPR\ExtendedFields" => 'classes/general/ExtendedFields.php',
    "\IPR\SynchronizeCourseTestCompleteAgent" => 'classes/general/SynchronizeCourseTestCompleteAgent.php',
    "\IPR\ExportImportClearAgent" => 'classes/general/exportimportclearagent.php',

    "\IPR\Controller\General" => 'lib/controller/general.php',
    "\IPR\Controller\Ipr" => 'lib/controller/ipr.php',
    "\IPR\Controller\LearningLanding" => 'lib/controller/learninglanding.php',

    "\IPR\Internals\SiteTable" => 'lib/internals/site.php',
    "\IPR\HistoryTable" => 'lib/history.php',
    "\IPR\IthiveTestTable" => 'lib/ithivetest.php',
    "\IPR\TestResultTable" => 'lib/testresult.php',
    "\IPR\Helpers\Url" => 'lib/helpers/url.php',
    "\IPR\Helpers\User" => 'lib/helpers/user.php',
    "\IPR\Helpers\Text" => 'lib/helpers/Text.php',
    "\IPR\Helpers\CourseTest" => 'lib/helpers/CourseTest.php',
    "\IPR\AnalyticsCourseTable" => 'lib/analyticscourse.php',
    "\IPR\LearnAnswerTable" => 'lib/learnanswer.php',
    "\IPR\LearnCourseSiteTable" => 'lib/learncoursesite.php',
    "\IPR\LearnQuestionTable" => 'lib/learnquestion.php',
    "\IPR\LearnLessonTable" => 'lib/learnlesson.php',
    "\IPR\LearnLessonEdgesTable" => 'lib/learnlessonedges.php',
    "\IPR\LearnTestTable" => 'lib/learntest.php',
    "\IPR\LearnTestMarkTable" => 'lib/learntestmark.php',
    "\IPR\AnswerTable" => 'lib/answer.php',
    "\IPR\QuestionTable" => 'lib/question.php',
    "\IPR\CourcesRatingTable" => 'lib/rating.php',
    "\IPR\CourseTable" => 'lib/course.php',
    "\IPR\TestTable" => 'lib/test.php',
    "\IPR\TestAttemptTable" => 'lib/testattempt.php',
    "\IPR\EventHandler" => 'lib/eventhandler.php',
    "\IPR\Handlers\Main\User" => 'lib/handlers/main/User.php',
    "\IPR\Handlers\IblockElementProperty" => 'lib/handlers/IblockElementProperty.php',
    "\IPR\Handlers\Tasks" => 'lib/handlers/Tasks.php',
    "\IPR\Handlers\Learning" => 'lib/handlers/learning.php',
    "\IPR\API\IprAction\IprAction" => 'lib/api/ipraction/ipraction.php',
    "\IPR\API\IprAction\Provider\Notification" => 'lib/api/ipraction/provider/notification.php',
    "\IPR\API\Ipr\Provider\DepartmentProvider" => 'lib/api/ipr/provider/DepartmentProvider.php',
    "\IPR\API\Ipr\Provider\IblockTreeProvider" => 'lib/api/ipr/provider/IblockTreeProvider.php',
    "\IPR\API\Ipr\Provider\HlIblockElementsProvider" => 'lib/api/ipr/provider/HlIblockElementsProvider.php',
    "\IPR\API\Course\Provider\Notification" => 'lib/api/course/provider/notification.php',
    "\IPR\API\Ipr\Ipr" => 'lib/api/ipr/ipr.php',
    "\IPR\API\Ipr\Provider\Notification" => 'lib/api/ipr/provider/notification.php',
    '\IPR\API\Ipr\Provider\UserPropertyEnumerationProvider' => 'lib/api/ipr/provider/UserPropertyEnumerationProvider.php',

    "\IPR\API\Course\Course" => 'lib/api/course/course.php',
    "\IPR\API\Course\ExportCourse" => 'lib/api/course/exportcourse.php',
    "\IPR\API\Course\ImportCourse" => 'lib/api/course/importcourse.php',
    "\IPR\API\IprTemplate\IprTemplate" => 'lib/api/iprtemplate/iprtemplate.php',
    "\IPR\API\IprCompetence\IprCompetence" => 'lib/api/iprcompetence/iprcompetence.php',
    "\IPR\API\IprRmAction\IprRmAction" => 'lib/api/iprrmaction/iprrmaction.php',
    "\IPR\Helpers\FontAwesome" => 'lib/helpers/FontAwesome.php',
    "\IPR\Helpers\Section" => 'lib/helpers/Section.php',
    "\IPR\RestConfiguration" => 'classes/general/restconfiguration.php',
    "IthiveiprInclude" => 'classes/general/ithiveiprinclude.php',

    "\IthiveIpr\API\Ipr\Provider\Notification" => 'lib/api/ipr/provider/notificationBp.php',
    "\IthiveIpr\API\Ipr\Ipr" => '/lib/api/ipr/iprBp.php',

    '\IPR\Install\Agents'                => 'lib/install/Agents.php',
    '\IPR\Install\Data'                  => 'lib/install/Data.php',
    '\IPR\Install\Dependencies'          => 'lib/install/Dependencies.php',
    '\IPR\Install\EventCalendar'         => 'lib/install/EventCalendar.php',
    '\IPR\Install\Files'                 => 'lib/install/Files.php',
    '\IPR\Install\InstallInterface'      => 'lib/install/InstallInterface.php',
    '\IPR\Install\Mail'                  => 'lib/install/Mail.php',
    '\IPR\Install\MenuItem'              => 'lib/install/MenuItem.php',
    '\IPR\Install\Modules'               => 'lib/install/Modules.php',
    '\IPR\Install\Snippets'              => 'lib/install/Snippets.php',
    '\IPR\Install\UrlRewrite'            => 'lib/install/UrlRewrite.php',
    '\IPR\Install\UserOptions'           => 'lib/install/UserOptions.php',
    '\IPR\Install\ModuleOptions'         => 'lib/install/ModuleOptions.php',
    '\IPR\Integration\Market\MarketHandler'            => 'lib/integration/Market/MarketHandler.php',
    '\Bitrix\Landing\Rights'            => 'lib/integration/landing/rights.php',
    '\IPR\Helpers\PublicUI' => 'lib/helpers/PublicUI.php',
    'CLearnLesson' => 'lib/integration/learning/clearnlesson.php',
]);

$arExtetions = [
    "ipr_market" => [
        'js' => '/bitrix/js/ithive.ipr/market.js',
        'use' => \CJSCore::USE_ADMIN
    ],
    "ipr_learning" => [
        'js' => '/bitrix/js/ithive.ipr/learning.js',
        "lang" => ['/bitrix/modules/ithive.ipr/lang/' . LANGUAGE_ID . '/js/learning.php'],
        'use' => \CJSCore::USE_PUBLIC
    ],
    "ipr_checkselect" => [
        'js' => '/bitrix/js/ithive.ipr/checkselect.js',
        'css' => '/bitrix/css/ithive.ipr/checkselect.css',
        'use' => \CJSCore::USE_PUBLIC
    ],
    "adaptiveContent" => [
        'js' => '/bitrix/js/ithive.ipr/adaptiveContent.js',
        'css' => '/bitrix/css/ithive.ipr/adaptiveContent.css',
        'use' => \CJSCore::USE_PUBLIC
    ],
    "ipr_calendar_event" => [
        'js' => '/bitrix/js/ithive.ipr/calendar.js',
        'rel' => 'calendar.sliderloader',
        'use' => \CJSCore::USE_PUBLIC
    ]
];
foreach ($arExtetions as $ID => $arExtetion) {
    \CJSCore::RegisterExt(
        $ID, $arExtetion
    );
}

\CJSCore::Init(array("ipr_market", "ipr_learning"));

if (!function_exists('kernelClass')) {
    function kernelClass(string $className, string $path, string $cutFrom, string $newClassName)
    {
        $class = file_get_contents(\Bitrix\Main\Application::getDocumentRoot() . $path);
        $start = strpos($class, $cutFrom);
        $class = substr($class, $start);

        // we do this to allow ourselves to inherit final methods from core class
        #todo When we deleting kernel CLearnLesson, we should delete this line
        $class = str_replace("final public static function", "public static function", $class);
        $class = str_replace("class $className", "class $newClassName", $class);
        eval($class);
    }
}

\CJSCore::RegisterExt('autosize', [
    'js' => '/bitrix/js/ithive.ipr/vendor/autosize.js',
]);
?>