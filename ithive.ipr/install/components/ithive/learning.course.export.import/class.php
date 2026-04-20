<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

/**
 * Bitrix vars
 *
 * @var array $arParams
 * @var array $arResult
 * @var CBitrixComponent $this
 * @global CMain $APPLICATION
 * @global CUser $USER
 */

use Bitrix\Main\Application,
    Bitrix\Main\IO,
    Bitrix\Main\Config\Option,
    Bitrix\Main\Localization\Loc,
    Bitrix\Main\Loader,
    Bitrix\Main\Engine\Contract\Controllerable,
    Bitrix\Main\ErrorCollection,
    Bitrix\Main\Error,
    Bitrix\Main\Web\HttpClient,
    Bitrix\Main\Web\Http,
    Bitrix\Main\Web\Json,
    Bitrix\Main\Web\Uri;
use IPR\API\Course\Course,
    IPR\API\Course\ImportCourse;

Loc::loadMessages(__FILE__);

/**
 * Class LearningCourseExportImport
 */
class LearningCourseExportImport extends \CBitrixComponent implements Controllerable
{
    /**
     * @var bool
     */
    protected $isModuleLoaded = false;
    protected $export = false;
    protected $import = false;

    /**
     * @var string
     */
    protected $module = "ithive.ipr";
    protected $moduleLearning = "learning";
    protected $moduleLanding = "landing";
    protected $moduleRest = "rest";

    private ErrorCollection $errors;

    /**
     * @return array
     */
    public function configureActions()
    {
        return [
            "export" => [
                "prefilters" => [],
                "postfilters" => []
            ],
            "check" => [
                "prefilters" => [],
                "postfilters" => []
            ],
            "import" => [
                "prefilters" => [],
                "postfilters" => []
            ],
        ];
    }

    /**
     * @param $component
     * @throws Main\LoaderException
     */
    public function __construct($component = null)
    {
        parent::__construct($component);

        $this->isModuleLoaded = Loader::includeModule($this->module) && Loader::includeModule($this->moduleLearning);
        $this->errors = new ErrorCollection();
    }

    /**
     * @return mixed|void|null
     * @throws \Bitrix\Main\ArgumentException
     * @throws \Bitrix\Main\ArgumentNullException
     * @throws \Bitrix\Main\ArgumentOutOfRangeException
     * @throws \Bitrix\Main\ObjectPropertyException
     * @throws \Bitrix\Main\SystemException
     */
    public function executeComponent()
    {
        global $APPLICATION;

        if ($this->arParams["COMPONENT_ID"] === "export") {
            $APPLICATION->SetTitle(Loc::getMessage("ITHIVE_EXPORT_TITLE"));
            $this->export = true;
        } else {
            $APPLICATION->SetTitle(Loc::getMessage("ITHIVE_IMPORT_TITLE"));
            $this->import = true;
        }

        if (!$this->isModuleLoaded) {
            $this->errors[] = new Error(Loc::getMessage("ITHIVE_LEARNING_MODULE_NOT_INSTALLED"));
        }

        $this->init();

        if (!$this->errors->isEmpty()) {
            $this->printErrors();
        } else {
            $this->setFrameMode(false);
            $this->includeComponentTemplate();
        }
    }

    /**
    * Initial checks
    *
    * @return void
    * @throws Main\ArgumentException
    * @throws Main\ArgumentNullException
    * @throws Main\ArgumentOutOfRangeException
    * @throws Main\ObjectPropertyException
    * @throws Main\SystemException|Main\LoaderException
    */
    private function init(): void
    {
        if ($this->export) {
            $this->getExport();
        } else {
            $this->getImport();
        }
    }

    /**
    * Getting data for export
    *
    * @return void
    * @throws Main\ArgumentException
    * @throws Main\ArgumentNullException
    * @throws Main\ArgumentOutOfRangeException
    * @throws Main\ObjectPropertyException
    * @throws Main\SystemException|Main\LoaderException
    */  
    private function getExport(): void
    {
        if (array_key_exists("COURSE_ID", $this->arParams) && $this->arParams["COURSE_ID"]) {
            $this->arResult["COURSE_ID"] = $this->arParams["COURSE_ID"];
            $this->arResult["COURSE_INFO"] = Course::getCourseCheck($this->arResult["COURSE_ID"]);
            $this->arResult["ERROR"] = false;
            $this->arResult["ERROR_REST"] = false;

            if ($this->arResult["COURSE_INFO"]["SITE24"]) {
                if (!Loader::includeModule($this->moduleLanding)) {
                    $this->arResult["ERROR"] = true;
                } else if (!Loader::includeModule($this->moduleRest)) {
                    $this->arResult["ERROR_REST"] = true;
                }
            }
        } else {
            $this->errors[] = new Error(Loc::getMessage("ITHIVE_COURSE_NOT_ID"));
        }
    }

    /**
    * Getting data for import
    *
    * @return void
    * @throws Main\ArgumentException
    * @throws Main\ArgumentNullException
    * @throws Main\ArgumentOutOfRangeException
    * @throws Main\ObjectPropertyException
    * @throws Main\SystemException|Main\LoaderException
    */  
    private function getImport(): void
    {
        $request = Application::getInstance()->getContext()->getRequest();

        $this->arResult["STEP"] = $request["STEP"] ? (int) $request["STEP"] : 1;
        $this->arResult["FILE_ID"] = $request["FILE_ID"] ?: 0;
        $this->arResult["FILE_PATH"] = $request["FILE_PATH"] ?: "";
        $this->arResult["ERROR"] = false;
        $this->arResult["ERROR_SITE"] = false;
        $this->arResult["ERROR_REST"] = false;
        $this->arResult["CUSTOM_ERROR"] = false;
        $this->arResult["WARNING"] = false;
        $this->arResult["COURSE_CODE"] = $request["COURSE_CODE"] ?: "";
        $this->arResult["COURSE"] = $request["COURSE"] ?: "";

        if ($this->arResult["STEP"] === 2) {
            $files = $request->getFile("FILE");
            $oldFile = new IO\File(Application::getDocumentRoot() . "/{$files["name"]}");

            if ($oldFile->isExists()) {
                $oldFile->delete();
            }

            if ($files["type"] === "application/x-gzip" || $files["type"] === "application/x-zip" || $files["type"] === "application/x-zip-compressed") {
                $this->arResult["FILE_ID"] = \CFile::SaveFile(
                    [
                        "name" => $files["name"],
                        "size" => $files["size"],
                        "tmp_name" => $files["tmp_name"],
                        "type" => $files["type"],
                        "old_file" => 0,
                        "del" => "Y",
                        "MODULE_ID" => $this->module,
                    ],
                    "{$this->module}/import/"
                );
            }
        } else if ($this->arResult["STEP"] === 3) {
            if (!$request["FILE_PATH"]) {
                $this->arResult["ERROR"] = true;
                $this->arResult["CUSTOM_ERROR"] = $request["CUSTOM_ERROR"] ?: "";
            } else {
                if ($this->arResult["COURSE"]) {
                    $this->arResult["COURSE_INFO"] = Json::decode($this->arResult["COURSE"]);

                    if (!empty($this->arResult["COURSE_INFO"]["CODE"])) {
                        if (!Loader::includeModule($this->moduleLanding)) {
                            $this->arResult["ERROR_SITE"] = true;
                        } else if (!Loader::includeModule($this->moduleRest)) {
                            $this->arResult["ERROR_REST"] = true;
                        } else {
                            $this->arResult["WARNING"] = true;
                        }
                    }
                }
            }
        } else if ($this->arResult["STEP"] === 4) {
            $this->arResult["NAME"] = $request["NAME"] ?: "";
            $this->arResult["SCORM"] = $request["SCORM"] ? "Y" : "N";
        }
    }

    /**
     * Actions export for AJAX
     * 
     * @param array $data
     * @return mixed
     * @throws \Bitrix\Main\LoaderException
     */
    public function exportAction(array $data)
    {
        if (!empty($data)) {
            if (array_key_exists("COURSE_ID", $data) && $data["COURSE_ID"] && array_key_exists("LESSON_ID", $data) && $data["LESSON_ID"] && array_key_exists("USER_ID", $data) && $data["USER_ID"] && array_key_exists("URL", $data) && $data["URL"]) {
                $optionName = "{$data["TYPE"]}_{$data["USER_ID"]}_{$data["COURSE_ID"]}";
                Option::set($this->module, $optionName, 0);

                $http = new HttpClient();
                $http->waitResponse(false);
                $request = (new Http\Request(Http\Method::POST, new Uri($data["URL"]))) ->withBody(new Http\FormStream($data));
                $promise = $http->sendAsyncRequest($request);
                $promise->wait();
            }
        }

        return true;
    }

    /**
     * Actions check for AJAX
     * 
     * @param array $data
     * @return array
     * @throws \Bitrix\Main\LoaderException
     */
    public function checkAction(array $data)
    {
        if (!empty($data) && array_key_exists("TYPE", $data) && array_key_exists("USER_ID", $data) && $data["USER_ID"] && $data["TYPE"] === "export" && array_key_exists("COURSE_ID", $data) && $data["COURSE_ID"]) {
            $optionName = "{$data["TYPE"]}_{$data["USER_ID"]}_{$data["COURSE_ID"]}";

            if ($data["STOP"]) {
                Option::set($this->module, $optionName, "stop");
                return ["STATUS" => "stop"];
            } else {
                $val = Option::get($this->module, $optionName) ?: "0";

                if ($val === "finish" || $val === "error") {
                    Option::delete($this->module, ["name" => $optionName]);

                    if ($val === "error") {
                        return ["STATUS" => "error", "PROGRESS" => 100];
                    } else {
                        $date = strtotime(date("d.m.Y H:i:s"));
                        return ["STATUS" => "finish", "PROGRESS" => 100, "LINK" => "/upload/ithive.ipr/export/package{$data["COURSE_ID"]}.tar.gz?hash={$date}"];
                    }
                } else {
                    return ["STATUS" => "process", "PROGRESS" => $val];
                }
            }
        }

        return true;
    }


    /**
     * Actions import for AJAX
     * 
     * @param array $data
     * @return array
     * @throws \Bitrix\Main\LoaderException
     */
    public function importAction(array $data)
    {
        if (!empty($data) && array_key_exists("TYPE", $data) && $data["TYPE"]) {
            if ($data["TYPE"] === "unpack" || $data["TYPE"] === "import") {
                if (array_key_exists("FILE_ID", $data) && !empty($data["FILE_ID"]) && array_key_exists("URL", $data) && $data["URL"] && array_key_exists("FILE_PATH", $data) && !empty($data["FILE_PATH"])) {
                    $http = new HttpClient();
                    $http->waitResponse(false);
                    $request = (new Http\Request(Http\Method::POST, new Uri($data["URL"]))) ->withBody(new Http\FormStream($data));
                    $promise = $http->sendAsyncRequest($request);
                    $promise->wait();
                }
                
                return true;
            } else if ($data["TYPE"] === "upload") {
                if ((int) $data["FILE_ID"] !== 0) {
                    $docRoot = Application::getDocumentRoot();
                    $filePath = \CFile::GetPath((int) $data["FILE_ID"]);
                    $file = new IO\File($docRoot . $filePath);

                    if (!$file->isExists()) {
                        return ["STATUS" => "finish", "PROGRESS" => 100];
                    }

                    $newDir = "/upload/{$this->module}/import/course_{$data["FILE_ID"]}/";
                    $dir = new IO\Directory($docRoot . $newDir);
                    $dir->create();

                    $fileName = $file->getName();
                    $path = $newDir . $fileName;
                    $file->rename($docRoot . $path);

                    \CFile::Delete((int) $data["FILE_ID"]);

                    return ["STATUS" => "upload", "PROGRESS" => 25, "PATH" => $path];
                } else {
                    return ["STATUS" => "finish", "PROGRESS" => 100];
                }
            } else {
                if ($data["FILE_ID"]) {
                    if ($data["TYPE"] === "saveStatus") {
                        return ImportCourse::saveStatus((int) $data["FILE_ID"], ["STATUS" => "stop"]);
                    } else {
                        return ImportCourse::status((int) $data["FILE_ID"]);
                    }
                }
            }
        }

        return true;
    }


    /**
     * Actions check for AJAX
     * 
     * @param array $data
     * @return array
     * @throws \Bitrix\Main\LoaderException
     */


    /**
     * Error output
     */
    protected function printErrors()
    {
        foreach ($this->errors as $error)
        {
            ShowError($error->getMessage());
        }
    }
}

?>
