<?php if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
    die();
}

use \Bitrix\Main\ModuleManager;
use \Bitrix\Main\Localization\Loc;
use \Bitrix\Main\EventManager;
use \Bitrix\Main\Application;
use \Bitrix\Main\Loader;
use Bitrix\Main\Config\Option;
use Bitrix\Main\Entity\Base;

use \IPR\Install\Agents;
use \IPR\Install\Data;
use \IPR\Install\Dependencies;
use \IPR\Install\EventCalendar;
use \IPR\Install\Files;
use \IPR\Install\Mail;
use \IPR\Install\MenuItem;
use \IPR\Install\Modules;
use \IPR\Install\Snippets;
use \IPR\Install\UrlRewrite;
use \IPR\Install\UserOptions;
use \IPR\Integration\Market as Market;
use \IPR\Install\ModuleOptions;

Loc::loadMessages(__FILE__);


/**
 * Class ithive_ipr
 */
class ithive_ipr extends CModule
{
    /** @var string */
    public $MODULE_ID = "ithive.ipr";

    /** @var string */
    public $MODULE_VERSION;

    /** @var string */
    public $MODULE_VERSION_DATE;

    /** @var string */
    public $MODULE_NAME;

    /** @var string */
    public $MODULE_DESCRIPTION;

    /** @var string */
    public $MODULE_GROUP_RIGHTS;

    /** @var string */
    public $PARTNER_NAME = "";

    /** @var string */
    public $PARTNER_URI = "";

    /** @var string */
    public $SHOW_SUPER_ADMIN_GROUP_RIGHTS;

    /**
     * @var string
     */
    protected $moduleId;
    /**
     * @var string
     */
    protected $moduleLang;

    /**
     * @var string
     */
    protected $PARTNER_CODE;
    /**
     * @var string
     */
    protected $MODULE_CODE;

    protected $SILENT_INSTALL = false;

    const TABLE_LIST = [
        '\IPR\HistoryTable',
        '\IPR\AnswerTable',
        '\IPR\QuestionTable',
        '\IPR\IthiveTestTable',
        '\IPR\CourcesRatingTable',
    ];

    /**
     * ithive_meeting constructor.
     */
    public function __construct()
    {
        require_once $_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/classes/general/update_client.php";
        $arModuleVersion = [];
        include __DIR__ . "/version.php";
        $this->moduleId = strtolower(basename(dirname(__DIR__)));
        if (is_array($arModuleVersion) && array_key_exists("VERSION", $arModuleVersion)) {
            $this->MODULE_VERSION = $arModuleVersion["VERSION"];
            $this->MODULE_VERSION_DATE = $arModuleVersion["VERSION_DATE"];
        }
        $this->MODULE_ID = $this->moduleId;
        $this->MODULE_NAME = Loc::getMessage("ITHIVE_IPR_MODULE_NAME");
        $this->MODULE_DESCRIPTION = Loc::getMessage("ITHIVE_IPR_MODULE_DESCRIPTION");
        $this->PARTNER_NAME = Loc::getMessage("ITHIVE_IPR_PARTNER_NAME");
        $this->PARTNER_URI = Loc::getMessage("ITHIVE_IPR_PARTNER_URI");

        $this->MODULE_GROUP_RIGHTS = "Y";
        $this->SHOW_SUPER_ADMIN_GROUP_RIGHTS = "Y";

        $this->PARTNER_CODE = $this->getPartnerCodeByModuleID();
        $this->MODULE_CODE = $this->getModuleCodeByModuleID();

        $rsSites = CSite::GetList($by = "sort", $order = "desc", ["ACTIVE" => "Y"]);
        $arSite = $rsSites->Fetch();
        $this->siteId = $arSite["ID"];
    }

    /**
     * the function returns the current PATH for the installer
     * @param bool $notDocumentRoot
     * @return mixed|string
     */
    protected function GetPath($notDocumentRoot = false)
    {
        if ($notDocumentRoot) {
            return str_ireplace(\Bitrix\Main\Application::getDocumentRoot(), "", dirname(__DIR__));
        } else {
            return dirname(__DIR__);
        }
    }


    /**
     * Getting partner code from module ID
     * @return string
     */
    protected function getPartnerCodeByModuleID()
    {
        $delimeterPos = strpos($this->MODULE_ID, ".");
        $pCode = substr($this->MODULE_ID, 0, $delimeterPos);

        if (!$pCode) {
            $pCode = $this->MODULE_ID;
        }

        return $pCode;
    }

    /**
     * Getting module code from module ID
     * @return string
     */
    protected function getModuleCodeByModuleID()
    {
        $delimeterPos = strpos($this->MODULE_ID, ".") + 1;
        $mCode = substr($this->MODULE_ID, $delimeterPos);

        if (!$mCode) {
            $mCode = $this->MODULE_ID;
        }

        return $mCode;
    }

    /**
     * @return bool
     */
    protected function isVersionD7()
    {
        return CheckVersion(ModuleManager::getVersion("main"), "14.00.00");
    }

    /**
     * @return void
     */
    public function DoInstall()
    {
        global $APPLICATION;
        $context = Application::getInstance()->getContext();
        $request = $context->getRequest();

        if (!Loader::includeModule('learning')) {
            $this->throwError(Loc::getMessage('WARNING_MODULE_LEARNING_NOT_INSTALLED'));
        }

        if ($this->SILENT_INSTALL) {
            $this->installProcess(true);
        } else {
            if ($APPLICATION->GetException()) {
                return false;
            }
            $step = (int)$request->get("step");

            if (Loader::includeModule("ithive.assessment360")) {
                //TODO check this variant
                $APPLICATION->IncludeAdminFile(Loc::getMessage("ITHIVE_IPR_INSTALL_TITLE"),
                    $this->getPath() . "/install/step3.php");
            }

            if ($step < 2) {
                $APPLICATION->IncludeAdminFile(Loc::getMessage("ITHIVE_IPR_INSTALL_TITLE"),
                    $this->getPath() . "/install/step1.php");
            }

            if ($step == 2) {
                if ($request->get("demo") === 'Y') {
                    $APPLICATION->IncludeAdminFile(Loc::getMessage("ITHIVE_IPR_INSTALL_TITLE"),
                        $this->getPath() . "/install/step2.php");
                    $this->installProcess(true);
                } else {
                    $this->installProcess(false);
                }
            }

            if ($step == 3) {
                $this->installProcess(true);
            }
        }
        if ($APPLICATION->GetException()) {
            return false;
        }
    }

    public function enableSilentInstall()
    {
        $this->SILENT_INSTALL = true;
    }

    /**
     * Check eprider period demo module
     */
    public function checkExpiredDemo()
    {

        ModuleManager::registerModule($this->MODULE_ID);
        $this->InstallDB();

        if (CModule::IncludeModuleEx($this->MODULE_ID) === MODULE_DEMO_EXPIRED) {
            $this->UnInstallDB();
            ModuleManager::unRegisterModule($this->MODULE_ID);
            return false;
        }

        return true;
    }

    /**
     * Module installation logic.
     * @param bool $install_demo Does need to install demo-data
     * @param array $requestValues Context->getRequest()->getQueryList()->toArray() array
     */
    private function installProcess(bool $install_demo = false)
    {
        if ($this->isVersionD7()) {
            try {
                $context = Application::getInstance()->getContext();
                $request = $context->getRequest();
                $requestValues = $request->getQueryList()->toArray();

                if (Loader::includeModule("ithive.assessment360") && $this->SILENT_INSTALL) {
                    $this->throwError(Loc::getMessage('WARNING_MODULE_ITHIVE_ASSESSMENT360_IS_INSTALLED'));
                }

                if (!$this->checkExpiredDemo()) {
                    $this->throwError(Loc::getMessage('ITHIVE_IPR_DEMO_MODE_ERROR'));
                } else {
                    CModule::IncludeModule($this->MODULE_ID);

                    Files::install();
                    Snippets::install();
                    Modules::install();
                    Market\MarketHandler::downloadHelperModule('ithive.propertylinks');
                    Modules::installModule('ithive.propertylinks', 'ithive_propertylinks');
                    UrlRewrite::install();

                    if ($install_demo) {
                        if (!Loader::IncludeModule('learning')) {
                            $this->throwError(Loc::getMessage('WARNING_NOT_INSTALL_MODULE_LEARNING_WITH_DEMO'));
                            global $APPLICATION;
                            if ($APPLICATION->GetException()) {
                                return false;
                            }
                        } else {
                            Data::installDemo();
                        }

                    } else {
                        Data::installDefaultStructure();
                    }


                    Dependencies::install();
                    Agents::install();
                    Mail::install();

                    if ($this->SILENT_INSTALL) {
                        EventCalendar::addDefaultCalendarSections($requestValues);
                    }
                    EventCalendar::setParams($requestValues);
                    EventCalendar::install();

                    UserOptions::install();
                    MenuItem::install();

                    $_REQUEST["demo"] = "Y";

                    $moduleMode = CModule::IncludeModuleEx($this->MODULE_ID);
                    if ($moduleMode !== MODULE_DEMO) {
                        Market\MarketHandler::activateLicense();
                        Market\MarketHandler::downloadHelperModule('ithive.library');
                    } else {
                        Market\MarketHandler::downloadHelperModule('ithive.library');
                    }

                    ModuleOptions::install();
                }
            } catch (Throwable $e) {
                ModuleManager::unRegisterModule($this->MODULE_ID);
                $this->throwError($e->getMessage());
            }
        } else {
            $this->throwError(Loc::getMessage("ITHIVE_IPR_INSTALL_ERROR_WRONG_VERSION"));
        }
    }


    public function throwError($message)
    {
        global $APPLICATION;
        if ($this->SILENT_INSTALL) {
            throw new \Bitrix\Main\SystemException($message);
        } else {
            $APPLICATION->ThrowException($message);
        }
    }


    /**
     * @return void
     */
    public function DoUnInstall()
    {
        if (!CModule::IncludeModule($this->MODULE_ID)) {
            // fix for expired demo modules
            Loader::registerAutoLoadClasses($this->MODULE_ID, [
                '\IPR\Install\InstallInterface'      => 'lib/install/InstallInterface.php',
                '\IPR\Install\Dependencies' => 'lib/install/Dependencies.php',
                '\IPR\Install\Agents' => 'lib/install/Agents.php',
                '\IPR\Install\Files' => 'lib/install/Files.php',
                '\IPR\Install\Mail' => 'lib/install/Mail.php',
                '\IPR\Install\UrlRewrite' => 'lib/install/UrlRewrite.php',
                '\IPR\Install\EventCalendar' => 'lib/install/EventCalendar.php',
                '\IPR\Install\Data' => 'lib/install/Data.php',
                '\IPR\Install\MenuItem' => 'lib/install/MenuItem.php',
                '\IPR\Install\ModuleOptions' => 'lib/install/ModuleOptions.php',
            ]);
        }

        global $APPLICATION;
        $context = Application::getInstance()->getContext();
        $request = $context->getRequest();
        if ($request->get("step") < 2) {
            $APPLICATION->IncludeAdminFile(Loc::getMessage("ITHIVE_IPR_UNINSTALL_TITLE"),
                $this->getPath() . "/install/unstep1.php");
        } elseif ($request->get("step") == 2) {
            Dependencies::uninstall();
            Agents::uninstall();
            Files::uninstall();
            Mail::uninstall();
            UrlRewrite::uninstall();

            if ($request->get("savedata") !== "Y") {
                if (!Loader::IncludeModule('learning')) {
                    $this->throwError(Loc::getMessage('WARNING_NOT_UNIINSTALL_MODULE_LEARNING_WITH_DEMO'));
                } else {
                    EventCalendar::uninstall();
                    $this->UnInstallDB();
                    Data::uninstallStructure();
                }
                if ($APPLICATION->GetException()) {
                    return false;
                }
            }


            MenuItem::uninstall();

            ModuleManager::unRegisterModule($this->MODULE_ID);

            $_REQUEST["noIncludeStepinIPR"] = "Y";

            if ($request->get("DEL_MODULES")['ithive.library'] === "Y") {
                Modules::unregisterModule('ithive.library');
            }

            if ($request->get("DEL_MODULES")['ithive.propertylinks'] === "Y") {
                Modules::unregisterModule('ithive.propertylinks');
            }

            ModuleOptions::uninstall();

            $APPLICATION->IncludeAdminFile(Loc::getMessage("ITHIVE_IPR_UNINSTALL_TITLE"),
                $this->getPath() . "/install/unstep2.php");
        }
    }

    /**
     * @return bool|void
     * @throws \Bitrix\Main\LoaderException
     * @throws \Bitrix\Main\SystemException
     */
    public function InstallDB()
    {
        $connection = Bitrix\Main\Application::getConnection();
        if (Loader::includeModule($this->MODULE_ID)) {
            foreach (self::TABLE_LIST as $tableName) {
                if (!$connection->isTableExists(Base::getInstance($tableName)->getDBTableName())) {
                    $tableName::createTable();
                }
            }
        }

        return true;
    }

    /**
     * @throws \Bitrix\Main\Db\SqlQueryException
     * @throws \Bitrix\Main\LoaderException
     * @throws \Bitrix\Main\SystemException
     */
    public function UnInstallDB()
    {
        if (Loader::includeModule($this->MODULE_ID)) {
            \COption::RemoveOption($this->MODULE_ID);
            $connection = Application::getInstance()->getConnection();
            if ($connection->isTableExists("ipr_history")) {
                $connection->dropTable("ipr_history");
            }
            if ($connection->isTableExists("ithive_learn_answer")) {
                $connection->dropTable("ithive_learn_answer");
            }
            if ($connection->isTableExists("ithive_learn_question")) {
                $connection->dropTable("ithive_learn_question");
            }
            if ($connection->isTableExists("ithive_learn_test")) {
                $connection->dropTable("ithive_learn_test");
            }
            if ($connection->isTableExists("ipr_courses_rating")) {
                $connection->dropTable("ipr_courses_rating");
            }
        }

        return true;
    }
}

?>