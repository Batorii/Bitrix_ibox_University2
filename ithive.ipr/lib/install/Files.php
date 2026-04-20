<?
namespace IPR\Install;

use \Bitrix\Main\Application,
    Bitrix\Main\IO\Directory;

class Files
    implements InstallInterface
{
    /**
     * constants
     */
    const MODULE_ID  = 'ithive.ipr';

    /**
     * Copying files when installing a module
     */
    public static function install()
    {
        CopyDirFiles(
            $_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/ithive.ipr/install/admin/",
            Application::getDocumentRoot()."/bitrix/admin",
            true
        );
        CopyDirFiles(
            $_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/ithive.ipr/install/assets/".self::MODULE_ID."/",
            Application::getDocumentRoot()."/bitrix/assets/".self::MODULE_ID."/",
            true,
            true
        );
        CopyDirFiles(
            $_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/ithive.ipr/install/css",
            Application::getDocumentRoot()."/bitrix/css/",
            true,
            true
        );
        CopyDirFiles(
            $_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/ithive.ipr/install/components/ithive",
            Application::getDocumentRoot()."/bitrix/components/ithive/",
            true,
            true
        );
        CopyDirFiles(
            $_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/ithive.ipr/install/templates",
            Application::getDocumentRoot()."/bitrix/templates/",
            true,
            true
        );
        CopyDirFiles(
            $_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/ithive.ipr/install/images",
            Application::getDocumentRoot()."/bitrix/images/",
            true,
            true
        );
        CopyDirFiles(
            $_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/ithive.ipr/install/php_interface/include",
            Application::getDocumentRoot()."/bitrix/php_interface/include/",
            true,
            true
        );
        rename(Application::getDocumentRoot()."/company/index.php", Application::getDocumentRoot()."/company/_index.php");
        CopyDirFiles(
            $_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/ithive.ipr/install/public",
            Application::getDocumentRoot()."/",
            true,
            true
        );
        $handle = @opendir($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/ithive.ipr/install/modules/");
        while (($file = readdir($handle)) !== false)
        {
            if ($file == "." || $file == "..")
                continue;

            if(!is_dir(Application::getDocumentRoot()."/local/modules/".$file)){
                CopyDirFiles(
                    $_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/ithive.ipr/install/modules/".$file,
                    Application::getDocumentRoot()."/bitrix/modules/".$file,
                    true,
                    true
                );
            }
        }
        CopyDirFiles(
            $_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/ithive.ipr/install/js",
            Application::getDocumentRoot()."/bitrix/js",
            true,
            true
        );
        CopyDirFiles(
            $_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/ithive.ipr/install/tools",
            Application::getDocumentRoot()."/bitrix/tools",
            true,
            true
        );
        CopyDirFiles(
            $_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/ithive.ipr/install/snippets",
            Application::getDocumentRoot()."/bitrix/templates/bitrix24",
            true,
            true
        );
        CopyDirFiles(
            $_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/ithive.ipr/install/snippets",
            Application::getDocumentRoot()."/bitrix/templates/.default",
            true,
            true
        );
    }

    /**
     * Removing files when uninstalling a module
     */
    public static function uninstall()
    {
        DeleteDirFiles(
            $_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/ithive.ipr/install/admin/",
            $_SERVER['DOCUMENT_ROOT'].'/bitrix/admin'
        );

        DeleteDirFilesEx("/bitrix/css/ithive.ipr/");
        DeleteDirFilesEx("/bitrix/assets/ithive.ipr/");

        //delete ithive components
        DeleteDirFilesEx("/bitrix/components/ithive/competenties/");
        DeleteDirFilesEx("/bitrix/components/ithive/competenties.detail/");
        DeleteDirFilesEx("/bitrix/components/ithive/competenties.edit/");
        DeleteDirFilesEx("/bitrix/components/ithive/competenties.edit.actions/");
        DeleteDirFilesEx("/bitrix/components/ithive/competenties.edit.icons/");
        DeleteDirFilesEx("/bitrix/components/ithive/competenties.list/");
        DeleteDirFilesEx("/bitrix/components/ithive/courses.list/");
        DeleteDirFilesEx("/bitrix/components/ithive/courses.selector/");
        DeleteDirFilesEx("/bitrix/components/ithive/ipr/");
        DeleteDirFilesEx("/bitrix/components/ithive/ipr.action/");
        DeleteDirFilesEx("/bitrix/components/ithive/ipr.actions.list/");
        DeleteDirFilesEx("/bitrix/components/ithive/ipr.cabinet/");
        DeleteDirFilesEx("/bitrix/components/ithive/ipr.courses.rating/");
        DeleteDirFilesEx("/bitrix/components/ithive/ipr.dashboard/");
        DeleteDirFilesEx("/bitrix/components/ithive/ipr.detail/");
        DeleteDirFilesEx("/bitrix/components/ithive/ipr.edit/");
        DeleteDirFilesEx("/bitrix/components/ithive/ipr.list/");
        DeleteDirFilesEx("/bitrix/components/ithive/ipr.add/");
        DeleteDirFilesEx("/bitrix/components/ithive/learning.grid/");
        DeleteDirFilesEx("/bitrix/components/ithive/ll_sum_table/");
        DeleteDirFilesEx("/bitrix/components/ithive/ll_sum_table_settings/");
        DeleteDirFilesEx("/bitrix/components/ithive/mobile.interface.grid/");
        DeleteDirFilesEx("/bitrix/components/ithive/mobile.ithive.my.education/");
        DeleteDirFilesEx("/bitrix/components/ithive/positions/");
        DeleteDirFilesEx("/bitrix/components/ithive/positions.detail/");
        DeleteDirFilesEx("/bitrix/components/ithive/positions.list/");
        DeleteDirFilesEx("/bitrix/components/ithive/users.list/");
        DeleteDirFilesEx("/bitrix/components/ithive/ipr.course.review.add/");
        DeleteDirFilesEx("/bitrix/components/ithive/ipr.add.competence.action/");
        DeleteDirFilesEx("/bitrix/components/ithive/ipr.add.competencies/");
        DeleteDirFilesEx("/bitrix/components/ithive/ipr.addcoursetocard/");
        DeleteDirFilesEx("/bitrix/components/ithive/ipr.alert/");
        DeleteDirFilesEx("/bitrix/components/ithive/ipr.competenties.edit/");
        DeleteDirFilesEx("/bitrix/components/ithive/ipr.edit.next.template/");
        DeleteDirFilesEx("/bitrix/components/ithive/ipr.programtemplates.edit/");
        DeleteDirFilesEx("/bitrix/components/ithive/ipr.programtemplates.list/");
        DeleteDirFilesEx("/bitrix/components/ithive/ipr.propose.book/");
        DeleteDirFilesEx("/bitrix/components/ithive/ipr.propose.event/");
        DeleteDirFilesEx("/bitrix/components/ithive/learning.student.certificates/");
        DeleteDirFilesEx("/bitrix/components/ithive/personal.cabinet.competencies/");
        DeleteDirFilesEx("/bitrix/components/ithive/personal.cabinet.program.info/");
        DeleteDirFilesEx("/bitrix/components/ithive/personal.cabinet.program.info.competencies/");
        DeleteDirFilesEx("/bitrix/components/ithive/personal.cabinet.sidepanel/");
        DeleteDirFilesEx("/bitrix/components/ithive/positions.detail.copy/");
        DeleteDirFilesEx("/bitrix/components/ithive/positions.detail.edit/");

        DeleteDirFilesEx("/bitrix/php_interface/include/user_manager.php");

        DeleteDirFilesEx("/company/ipr.php");
        DeleteDirFilesEx("/mobile/library/");
        DeleteDirFilesEx("/mobile/university/");
        DeleteDirFilesEx("/university/");
        DeleteDirFilesEx("/bitrix/js/ithive.ipr/");
        DeleteDirFilesEx("/bitrix/tools/ithive.ipr/");


        //delete custom templates
        DeleteDirFilesEx("/bitrix/templates/.default/components/bitrix/learning.chapter.detail/mobile/");
        DeleteDirFilesEx("/bitrix/templates/.default/components/bitrix/learning.course/course/");
        DeleteDirFilesEx("/bitrix/templates/.default/components/bitrix/learning.course/mobile-course/");
        DeleteDirFilesEx("/bitrix/templates/.default/components/bitrix/learning.course.detail/.default/");
        DeleteDirFilesEx("/bitrix/templates/.default/components/bitrix/learning.course.detail/mobile/");
        DeleteDirFilesEx("/bitrix/templates/.default/components/bitrix/learning.course.tree/.default/");
        DeleteDirFilesEx("/bitrix/templates/.default/components/bitrix/learning.course.tree/mobile-navigation/");
        DeleteDirFilesEx("/bitrix/templates/.default/components/bitrix/learning.course.tree/navigation/");
        DeleteDirFilesEx("/bitrix/templates/.default/components/bitrix/learning.lesson.detail/.default/");
        DeleteDirFilesEx("/bitrix/templates/.default/components/bitrix/learning.lesson.detail/mobile/");
        DeleteDirFilesEx("/bitrix/templates/.default/components/bitrix/learning.student.gradebook/mobile/");
        DeleteDirFilesEx("/bitrix/templates/.default/components/bitrix/learning.student.gradebook/ithive_ipr/");
        DeleteDirFilesEx("/bitrix/templates/.default/components/bitrix/learning.test/.default/");
        DeleteDirFilesEx("/bitrix/templates/.default/components/bitrix/learning.test/mobile/");
        DeleteDirFilesEx("/bitrix/templates/.default/components/bitrix/learning.test.list/.default/");
        DeleteDirFilesEx("/bitrix/templates/.default/components/bitrix/learning.test.list/mobile/");
        DeleteDirFilesEx("/bitrix/templates/.default/components/bitrix/learning.test.self/mobile/");
        DeleteDirFilesEx("/bitrix/templates/.default/components/bitrix/main.user.link/ithive_ipr/");
        DeleteDirFilesEx("/bitrix/templates/.default/components/bitrix/news/news-corp/");
        DeleteDirFilesEx("/bitrix/templates/.default/components/bitrix/news/news-corp-mob/");
        DeleteDirFilesEx("/bitrix/templates/.default/components/bitrix/news.detail/mobile/");
        DeleteDirFilesEx("/bitrix/templates/.default/components/bitrix/system.pagenavigation/mobile/");
        DeleteDirFilesEx("/bitrix/templates/.default/components/bitrix/system.pagenavigation/mobile-new/");
        DeleteDirFilesEx("/bitrix/templates/.default/components/bitrix/system.pagenavigation/news-corp/");

        DeleteDirFilesEx("/bitrix/templates/bitrix24/snippets");
        DeleteDirFilesEx("/bitrix/templates/bitrix24/lang/ru/snippets");
        DeleteDirFilesEx("/bitrix/templates/.default/snippets");
        DeleteDirFilesEx("/bitrix/templates/.default/lang/ru/snippets");

        DeleteDirFilesEx("/bitrix/images/ithive.ipr");
        DeleteDirFilesEx("/bitrix/js/ithive.ipr");
        DeleteDirFilesEx("/bitrix/css/ithive.ipr");

        rename(Application::getDocumentRoot()."/company/_index.php", Application::getDocumentRoot()."/company/index.php");
    }
}