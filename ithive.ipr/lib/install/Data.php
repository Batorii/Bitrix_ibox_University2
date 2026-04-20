<?

namespace IPR\Install;
use \Bitrix\Main\Loader;

/**
 * Class for creating agents
 */
class Data
    implements InstallInterface
{
    /**
     * constants
     */

    const MODULE_ID = 'ithive.ipr';


    /**
     * Adding our agents
     */
    public static function install()
    {

    }

    /**
     * Removing our agents
     */
    public static function uninstall()
    {

    }

    /**
     * @return void
     */
    public static function installDemo()
    {
        if (Loader::includeModule('iblock')) {
            include_once $_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/ithive.ipr/install/demo/ku.php";

            installGroups();
            installIblockType();
            installIblocks();
            installProps();
            installUserFields();
            installSections();
            installCourses();
            installElements();
            updateElements();
            installBp();
            setOptions();
            setPositionToAdmin();
            setCompetenceToAdmin();
            addDatesForIprEvents();
            installIblockElementsActionTypes();
            addDateCreateForLessons();
        }
    }

    /**
     * @throws \Bitrix\Main\LoaderException
     */
    public static function installDefaultStructure()
    {
        if (Loader::includeModule('iblock')) {
            include_once $_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/ithive.ipr/install/demo/ku.php";

            $checkStructure = \CIBlockType::GetList([], ['ID' => 'ku']);
            if (!$arRes = $checkStructure->fetch()) {

                installGroups();
                installIblockType();
                installIblocks();
                installProps();
                installElements(true);
                installUserFields();
                installBp();
                setOptions();
                installIblockElementsActionTypes();
                addCoursesReviewsTopics();
            }
        }
    }

    /**
     * @return void
     */
    public static function uninstallStructure()
    {
        if (Loader::includeModule('iblock')) {
            include_once $_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/ithive.ipr/install/demo/ku.php";

            uninstallIblocks();
            uninstallIblockType();
            uninstallUserFields();
            uninstallGroups();
            unInstallForum();
            removeCoursesReviewsTopics();
            unInstallForumForCourseReviews();
        }
    }
}