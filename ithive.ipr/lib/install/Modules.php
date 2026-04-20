<?

namespace IPR\Install;
use \Bitrix\Main\ModuleManager;

/**
 * Class for creating agents
 */
class Modules
    implements InstallInterface
{
    /**
     * constants
     */

    const MODULE_ID = 'ithive.ipr';


    /**
     * Adding our modules
     */
    public static function install()
    {
        //do nothing
    }

    /**
     * Adding our modules
     */
    public static function installModule($module_id, $moduleClass, $silent_mode=false){
        if (!\CModule::IncludeModule($module_id)) {
            // include class
            $file = false;
            if(file_exists($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/" . $module_id . "/install/index.php")){
                $file = $_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/" . $module_id . "/install/index.php";
            }elseif(file_exists($_SERVER["DOCUMENT_ROOT"] . "/local/modules/" . $module_id . "/install/index.php")){
                $file = $_SERVER["DOCUMENT_ROOT"] . "/local/modules/" . $module_id . "/install/index.php";
            }
            if($file){
                include_once($file);
                // install module
                $obModule = new $moduleClass;
                if($silent_mode && method_exists($obModule,'enableSilentInstall')){
                    $obModule->enableSilentInstall();
                }
                if(!IsModuleInstalled($module_id)){
                    $obModule->DoInstall();
                }
            }
        }
    }

    public static function unregisterModule($module_id)
    {
        ModuleManager::unRegisterModule($module_id);
    }

    public static function uninstallModules($module_id, $moduleClass){
        if (\CModule::IncludeModule($module_id)) {
            // include class
            include_once($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/" . $module_id . "/install/index.php");
            // doinstall module
            $obModule = new $moduleClass;
            $obModule->DoUninstall();
            DeleteDirFilesEx('/bitrix/modules/'.$module_id);
        }
    }
    /**
     * Removing our modules
     */
    public static function uninstall()
    {
        //do nothing
    }
}