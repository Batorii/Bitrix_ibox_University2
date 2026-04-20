<?php

namespace IPR\API\Course;

use Bitrix\Landing,
    Bitrix\Landing\Site,
    Bitrix\Landing\Transfer,
    Bitrix\Main\Application,
    Bitrix\Main\Engine\CurrentUser,
    Bitrix\Main\Event,
    Bitrix\Main\IO,
    Bitrix\Main\Loader,
    Bitrix\Main\Localization\Loc,
    Bitrix\Main\ORM\Entity,
    Bitrix\Main\Type\DateTime,
    Bitrix\Main\UserFieldTable,
    Bitrix\Main\Web\Json,
    Bitrix\Rest\Configuration,
    Bitrix\Rest\Configuration\DataProvider;
use IPR\CourseTable,
    IPR\IthiveTestTable,
    IPR\QuestionTable,
    IPR\AnswerTable;
    
Loc::loadMessages(__FILE__);

/**
 * Class ImportCourse
 *
 * @package IPR\API\Course
 */
class ImportCourse
{
    const ITHIVE_IPR_MODULE = "ithive.ipr";
    const SCOPE_CODE_COURSE = "COURSE";
    const ITHIVE_MANIFEST_CODE = "landing_course";
    const ITHIVE_SECTION_TYPE = "LANDING";
    const ITHIVE_SECTION_DEFAULT_TYPE = "KNOWLEDGE";
    const ITHIVE_CONTEXT_POSTFIX = "import";

    /**
     * @var string
     */
    protected $moduleLearning = "learning";
    protected $moduleLanding = "landing";
    protected $moduleRest = "rest";
    protected $path = "/upload/ithive.ipr/import/";
    protected $scormPath = "/upload/learning/scorm/";

    /**
     * @var array
     */
    protected $arCourseField = ["active", "code", "sort", "preview_picture", "preview_text", "preview_text_type", "detail_text", "detail_text_type", "active_from", "active_to", "rating", "rating_type"];
    protected $arLessonField = ["active", "code", "name", "sort", "preview_picture", "preview_text", "preview_text_type", "detail_text", "detail_text_type", "launch", "keywords"];
    protected $arTestsField = ["active", "name", "sort", "description", "description_type", "attempt_limit", "time_limit", "completed_score", "questions_from", "questions_amount", "random_questions", "random_answers", "approved", "include_self_test", "passage_type", "questions_from_id", "previous_test_course_id", "previous_test_id", "previous_test_score"];
    protected $arQuestionsField = ["active", "name", "sort", "question_type", "description", "description_type", "self", "point"];
    protected $arAnswersField = ["sort", "answer", "correct", "feedback"];
    protected $arDate = ["active_from", "active_to"];
    protected $arDraftFields = ["detail_text", "preview_text", "description"];
    protected $arPicture = ["detail_picture", "preview_picture", "file_id"];
    protected $arPictureCustom = ["file_one_id", "file_two_id"];
    protected $arFields = ["uf_ithive_ipr_course_time", "uf_ithive_ipr_course_tags", "uf_ipr_id_entity_kb"];
    protected $arFieldsEnum = ["uf_category"];


    /**
     * Unpack file
     *
     * @param int $fileId
     * @param string $filePath
     * 
     * @return void
     */
    public static function unpack(int $fileId, string $filePath): void
    {
        $class = static::class;
        $docRoot = Application::getDocumentRoot();
        $filePath = $docRoot . $filePath;

        if (!is_file($filePath)) {
            $class::saveStatus($fileId, ["STATUS" => "finish", "ERROR" => Loc::getMessage("ITHIVE_LEARNING_NOT_FILE"), "PROGRESS" => 100]);
            return;
        }

        $archive = \CBXArchive::GetArchive($filePath);
        
        if (!\CBXArchive::IsArchive($filePath) || !$archive) {
            $class::saveStatus($fileId, ["STATUS" => "finish", "ERROR" => Loc::getMessage("ITHIVE_LEARNING_NOT_TAR_GZ"), "PROGRESS" => 100]);
            return;
        }

        $path = $docRoot . (new $class)->path . "course_{$fileId}/";
        $tres = $archive->Unpack($path);

        if (!$tres) {
            $class::saveStatus($fileId, ["STATUS" => "finish", "ERROR" => Loc::getMessage("ITHIVE_LEARNING_ERROR_UNPACK"), "PROGRESS" => 100]);
            return;
        }

        $arch = new IO\File($filePath);
        $arch->delete();

        (new $class)->readManifest($fileId, $path);
    }


    /**
     * Reads the manifest file
     *
     * @param int $fileId
     * @param string $path
     * 
     * @return void
     */
    protected function readManifest(int $fileId, string $path): void
    {
        $class = static::class;
        $arCourseInfo = [
            "CHA" => 0,
            "LES" => 0,
            "TES" => 0,
            "QUE" => 0,
            "CODE" => ""
        ];
        $manifestPath = "{$path}imsmanifest.xml";
        $scorm = false;
        $courseType = "default";

        if (!is_file($manifestPath)) {
            $class::saveStatus($fileId, ["STATUS" => "finish", "ERROR" => Loc::getMessage("ITHIVE_LEARNING_MANIFEST_NOT_FOUND"), "PROGRESS" => 100]);
            return;
        }

        $class::saveStatus($fileId, ["STATUS" => "process", "PROGRESS" => 50]);

        $manifest = new \CDataXML();

        if (!$manifest->Load($manifestPath)) {
            $class::saveStatus($fileId, ["STATUS" => "finish", "ERROR" => Loc::getMessage("ITHIVE_LEARNING_MANIFEST_NOT_FOUND"), "PROGRESS" => 100]);
            return;
        }

        $title = $manifest->SelectNodes("/manifest/organizations/organization/item/title");

        # scorm ?
        if ($manifest->SelectNodes("/manifest/metadata/schema")) {
            $scorm = true;
            $courseType = "scorm";
            $title = $manifest->SelectNodes("/manifest/organizations/organization/title");
        }
        # end

        if (!$title || empty($title->content)) {
            $class::saveStatus($fileId, ["STATUS" => "error", "ERROR" => Loc::getMessage("ITHIVE_LEARNING_BAD_NAME"), "PROGRESS" => 100]);
            return;
        }

        # custom ?
        $organizations = $manifest->SelectNodes("/manifest/organizations/");

        if ($organizations) {
            $arOrg = $organizations->__toArray();

            if (array_key_exists("@", $arOrg) && !empty($arOrg["@"]) && array_key_exists("type", $arOrg["@"]) && $arOrg["@"]["type"] === "custom") {
                $courseType = "custom";
            }
        }
        # end

        # Memorize the info of the course
        $arCourseInfo["TITLE"] = $title->content;
        $arCourseInfo["SCORM"] = $scorm ? "1" : "0";
        $arCourseInfo["COURSE_TYPE"] = $courseType;
        # end

        $items = $manifest->SelectNodes("/manifest/organizations/organization/item/");

        if ($items) {
            $arItems = $items->__toArray();

            if ($scorm) {
                $arItems = $arItems["#"]["title"];
            } else if (array_key_exists("item", $arItems["#"])) {
                $arItems = $arItems["#"]["item"];
            } else {
                $arItems = [];
            }

            if (!empty($arItems)) {
                (new $class)->counter($arItems, $arCourseInfo);
            }
        }

        if ($scorm) {
            $class::saveStatus($fileId, ["STATUS" => "success", "PROGRESS" => 100, "COURSE_INFO" => $arCourseInfo]);
            return;
        } else {
            $class::saveStatus($fileId, ["STATUS" => "process", "PROGRESS" => 75]);
        }

        # read res1.xml
        $res1Path = "{$path}res1.xml";
        $res1 = new \CDataXML();

        if (!$res1->Load($res1Path)) {
            $class::saveStatus($fileId, ["STATUS" => "error", "ERROR" => Loc::getMessage("ITHIVE_LEARNING_RES1"), "PROGRESS" => 100]);
            return;
        }

        if ($data = $res1->SelectNodes("/content/uf_ipr_id_entity_kb/")) {
            $arFields = $data->__toArray();
            $arCourseInfo["CODE"] = $arFields["@"]["code"];

            $scormCheck = $res1->SelectNodes("/content/scorm/");
            $arFields = $scormCheck->__toArray();
            $arCourseInfo["SCORM"] = ($arFields["#"] === "Y") ? "1" : "0";
        }

        $class::saveStatus($fileId, ["STATUS" => "success", "PROGRESS" => 100, "COURSE_INFO" => $arCourseInfo]);
    }


    /**
     * Counts the number of different elements
     *
     * @param array $arItems
     * @param array &$arCourseInfo
     * 
     * @return void
     */
    protected static function counter(array $arItems, array &$arCourseInfo)
    {
        $class = static::class;

        foreach ($arItems as $item) {
            if (!array_key_exists("identifier", $item["@"])) {
                $arCourseInfo["LES"]++;
            } else {
                $type = mb_substr($item["@"]["identifier"], 0, 3);

                if ($type === "TES") {
                    $arCourseInfo["TES"]++;
                } else if ($type === "QUE") {
                    $arCourseInfo["QUE"]++;
                } else {
                    if (array_key_exists("item", $item["#"])) {
                        $allType = [];

                        foreach ($item["#"]["item"] as $it) {
                            if (!array_key_exists("identifier", $it["@"])) {
                                $allType[] = "LES";
                            } else {
                                $allType[] = mb_substr($it["@"]["identifier"], 0, 3);
                            }
                        }

                        if (in_array("LES", $allType) || in_array("CHA", $allType)) {
                            $arCourseInfo["CHA"]++;
                        } else {
                            $arCourseInfo["LES"]++;
                        }

                        (new $class)->counter($item["#"]["item"], $arCourseInfo);
                    } else {
                        $arCourseInfo["LES"]++;
                    }
                }
            }
        }
    }


    /**
     * Course import
     *
     * @param int $userId
     * @param int $fileId
     * @param array $courseInfo
     * 
     * @return void
     */
    public static function import(int $userId, int $fileId, array $courseInfo)
    {
        $class = static::class;
        $docRoot = Application::getDocumentRoot();
        $path = $docRoot . (new $class)->path . "course_{$fileId}/";
        $dir = new IO\Directory($path);

        if (!$dir->isExists()) {
            $class::saveStatus($fileId, ["STATUS" => "error", "ERROR" => Loc::getMessage("ITHIVE_LEARNING_NOT_PATH"), "PROGRESS" => 100]);
            return;
        }

        $manifestPath = "{$path}imsmanifest.xml";
        $manifest = new \CDataXML();

        if (!$manifest->Load($manifestPath)) {
            $class::saveStatus($fileId, ["STATUS" => "error", "ERROR" => Loc::getMessage("ITHIVE_LEARNING_MANIFEST_NOT_FOUND"), "PROGRESS" => 100]);
            return;
        }

        $counter = 0;
        $maxCounter = 1 + (int) $courseInfo["CHA"] + (int) $courseInfo["LES"] + (int) $courseInfo["TES"] + (int) $courseInfo["QUE"];
        $courseCode = $courseInfo["CODE"];
        $courseScorm = $courseInfo["USER_SCORM"];
        $arCourse = [
            "NAME" => $courseInfo["TITLE"],
            "SCORM" => $courseInfo["USER_SCORM"],
            "COURSE_TYPE" => $courseInfo["COURSE_TYPE"],
            "SITE_ID" => $courseInfo["SITE_ID"],
            "LANDING" => false
        ];
        $arItems = [];

        if (empty($courseInfo["SITE_ID"])) {
            $class::saveStatus($fileId, ["STATUS" => "error", "ERROR" => Loc::getMessage("ITHIVE_LEARNING_NOT_SITE"), "PROGRESS" => 100]);
            return;
        }

        # mainfest -> resources
        $resources = $manifest->SelectNodes("/manifest/resources");

        if (!$resources) {
            $class::saveStatus($fileId, ["STATUS" => "error", "ERROR" => Loc::getMessage("ITHIVE_LEARNING_NOT_RESOURCES"), "PROGRESS" => 100]);
            return;
        }

        $resources = $resources->__toArray();
        $arResources = (new $class)->resources($resources["#"]["resource"]) ?: [];
        # end

        # mainfest -> items
        $course = $manifest->SelectNodes("/manifest/organizations/organization/item");
        
        if ($courseScorm === "Y" && $courseInfo["COURSE_TYPE"] === "scorm") {
            $course = $manifest->SelectNodes("/manifest/organizations/organization/");
        }

        $course = $course->__toArray();

        if (!$course) {
            $class::saveStatus($fileId, ["STATUS" => "error", "ERROR" => Loc::getMessage("ITHIVE_LEARNING_NOT_INFO"), "PROGRESS" => 100]);
            return;
        }

        if ($courseScorm === "Y" && $courseInfo["COURSE_TYPE"] === "scorm") {
            $arCourse["REF"] = $course["@"]["identifier"];
        } else {
            $arCourse["REF"] = $course["@"]["identifierref"];
        }

        if (array_key_exists($arCourse["REF"], $arResources)) {
            $arCourse["HREF"] = $arResources[$arCourse["REF"]]["HREF"];
            $arCourse["FILES"] = $arResources[$arCourse["REF"]]["FILES"];
        }

        $items = $course["#"]["item"];

        if ($items) {
            (new $class)->structureRecursion($items, "", $arResources, $arItems);
        }

        if (!$arItems) {
            $class::saveStatus($fileId, ["STATUS" => "error", "ERROR" => Loc::getMessage("ITHIVE_LEARNING_NOT_INFO"), "PROGRESS" => 100]);
            return;
        }
        # end

        # landing ?
        $landings = [];

        if (!empty($courseCode)) {
            $arCourse["LANDING"] = true;
            $landingPath = $path . "landing/";
            $dirLanding = new IO\Directory($landingPath);
    
            if ($dirLanding->isExists()) {
                $landings = (new $class)->landingImport($landingPath, $courseCode, $courseInfo["TITLE"], $userId);

                if (array_key_exists("ERROR", $landings)) {
                    $class::saveStatus($fileId, ["STATUS" => "error", "ERROR" => $landings["ERROR"], "PROGRESS" => 100]);
                    return;
                }

                # status stop?
                $status = (new $class)->status($fileId);

                if ($status["STATUS"] === "stop") {
                    (new $class)->status($fileId, true);
                    return;
                }
                # end

                $class::saveStatus($fileId, ["STATUS" => "process", "PROGRESS" => 25]);
            }
        }
        # end

        # custom field
        $arFieldsEnum = (new $class)->arFieldsEnum;
        $arCustomFields = (new $class)->getUserFields($arFieldsEnum) ?: [];
        # end

        # copying files from the resources folder
        (new $class)->copyResurces($fileId);

        # status stop?
        $status = (new $class)->status($fileId);

        if ($status["STATUS"] === "stop") {
            (new $class)->status($fileId, true);
            return;
        }
        # end

        # create course
        $result = (new $class)->createCourse($fileId, $arCourse, $landings, $arCustomFields, $userId);

        if (array_key_exists("ERROR", $result)) {
            $class::saveStatus($fileId, ["STATUS" => "error", "ERROR" => $result["ERROR"], "PROGRESS" => 100]);
            return;
        }

        $courseId = $result["COURSE_ID"];
        $courseLessonId = $result["LESSON_ID"];
        # end

        # copying scorm files
        if ($arItems && $courseId && $courseLessonId) {
            (new $class)->copyScorm($fileId, $courseId, $arCourse["COURSE_TYPE"]);
        }
        # end

        $counter++;

        $status = (new $class)->status($fileId);

        if ($status["STATUS"] === "stop") {
            (new $class)->status($fileId, true);
            return;
        }

        (new $class)->saveProgress($fileId, $counter, $maxCounter, $courseId, $courseCode);

        # processing child elements
        if ($arItems) {
            (new $class)->createContent($arItems, $landings, $arCustomFields, $courseLessonId, $courseId, $fileId, $counter, $maxCounter, $userId, $courseCode, true);
        } else {
            $counter = $maxCounter;
            (new $class)->saveProgress($fileId, $counter, $maxCounter, $courseId, $courseCode);
        }
        # end

        return;
    }


    /**
     * Forming the resources structure
     *
     * @param array $resources
     * 
     * @return void
     */
    protected function resources(array $resources)
    {
        $arResources = [];

        foreach ($resources as $resource) {
            if (!empty($resource["@"])) {
                $ident = $resource["@"]["identifier"];
                $href = array_key_exists("href", $resource["@"]) ? $resource["@"]["href"] : "";
                $files = [];

                if (!empty($resource["#"]) && is_array($resource["#"])) {
                    foreach ($resource["#"]["file"] as $file) {
                        $files[] = $file["@"]["href"];
                    }
                }

                $arResources[$ident] = [
                    "HREF" => $href,
                    "FILES" => $files
                ];
            }
        }

        return $arResources;
    }


    /**
     * Forming the course structure
     *
     * @param array $items
     * @param string $key
     * @param array $arResources
     * @param array &$arItems
     * 
     * @return void
     */
    protected function structureRecursion(array $items, string $key = "", array $arResources, array &$arItems)
    {
        $class = static::class;

        foreach ($items as $item) {
            $info = [
                "TITLE" => $item["#"]["title"][0]["#"],
                "REF" => $item["@"]["identifierref"],
                "HREF" => "",
                "PARAMS" => array_key_exists("parameters", $item["@"]) ? $item["@"]["parameters"] : ""
            ];

            if ($arResources && array_key_exists($item["@"]["identifierref"], $arResources)) {
                $info["HREF"] = $arResources[$item["@"]["identifierref"]]["HREF"];
                $info["FILES"] = $arResources[$item["@"]["identifierref"]]["FILES"];
            }

            if (empty($info["HREF"])) {
                $info["HREF"] = strtolower($info["REF"]) . ".xml";
            }

            if ($key !== "") {
                $arItems[$key]["ITEM"][$item["@"]["identifier"]] = $info;

                if (array_key_exists("item", $item["#"])) {
                    (new $class)->structureRecursion($item["#"]["item"], $item["@"]["identifier"], $arResources, $arItems[$key]["ITEM"]);
                }
            } else {
                $arItems[$item["@"]["identifier"]] = $info;

                if (array_key_exists("item", $item["#"])) {
                    (new $class)->structureRecursion($item["#"]["item"], $item["@"]["identifier"], $arResources, $arItems);
                }
            }
        }
    }


    /**
     * Importing the landing page
     *
     * @param string $path
     * @param string $code
     * @param string $title
     * @param int $userId
     * 
     * @return array
     */
    protected function landingImport(string $path, string $code, string $title, int $userId): array
    {
        $result = [];
        $dir = new IO\Directory($path);
        $files = $dir->getChildren();
        $zipPath = "";

        if (!$files) {
            $result["ERROR"] = Loc::getMessage("ITHIVE_LEARNING_NOT_LANDING");
            return $result;
        }

        foreach ($files as $file) {
            if ($file->getExtension() === "zip") {
                $zipPath = $file->getPath();
                break;
            }
        }

        $moduleLanding = $this->moduleLanding;
        $moduleRest = $this->moduleRest;

        if (!$zipPath) {
            $result["ERROR"] = Loc::getMessage("ITHIVE_LEARNING_NOT_LANDING");
            return $result;
        }

        if (!Loader::includeModule($moduleLanding) || !Loader::includeModule($moduleRest)) {
            $result["ERROR"] = Loc::getMessage("ITHIVE_LEARNING_ERROR_MODULE");
            return $result;
        }

        $fileInfo = \CFile::MakeFileArray($zipPath);
        $postfix = self::ITHIVE_CONTEXT_POSTFIX . self::ITHIVE_MANIFEST_CODE;
        $context = Configuration\Helper::getInstance()->getContextUser($postfix);
        $setting = new Configuration\Setting($context);
        $setting->deleteFull();
        $setting->set(Configuration\Setting::MANIFEST_CODE, self::ITHIVE_MANIFEST_CODE);
        $structure = new Configuration\Structure($context);

        if ($structure->unpack($fileInfo)) {
            $folder = $structure->getFolder();
            $zip = [
                "IMPORT_CONTEXT" => $context,
                "IMPORT_FOLDER_FILES" => $folder,
                "IMPORT_ACCESS" => true,
            ];

            if ($zip["IMPORT_FOLDER_FILES"]) {
                $fileList = scandir($zip["IMPORT_FOLDER_FILES"]);
                $key = array_search("manifest.json", $fileList);

                if (!$key) {
                    $result["ERROR"] = Loc::getMessage("ITHIVE_LEARNING_NOT_MANIFEST_LANDING");
                    return $result;
                }

                $data = file_get_contents($zip["IMPORT_FOLDER_FILES"] . $fileList[$key]);

                if (!$data) {
                    $result["ERROR"] = Loc::getMessage("ITHIVE_LEARNING_EMPTY_MANIFEST_LANDING");
                    return $result;
                }

                $zip["IMPORT_MANIFEST_FILE"] = Json::decode($data);

                if (empty($zip["IMPORT_MANIFEST_FILE"])) {
                    $result["ERROR"] = Loc::getMessage("ITHIVE_LEARNING_INCORRECT_MANIFEST_LANDING");
                    return $result;
                }

                if ($zip["IMPORT_MANIFEST_FILE"]["CODE"] !== self::ITHIVE_MANIFEST_CODE) {
                    $result["ERROR"] = Loc::getMessage("ITHIVE_LEARNING_INCORRECT_MANIFEST_LANDING");
                    return $result;
                }

                $zip["MANIFEST_CODE"] = htmlspecialcharsbx($zip["IMPORT_MANIFEST_FILE"]["CODE"]);
                $zip["MANIFEST"] = Configuration\Manifest::get($zip["IMPORT_MANIFEST_FILE"]["CODE"]);
                $codeList = Configuration\Controller::getEntityCodeList();
                $sections = $codeList ? array_values($codeList) : [];

                if (!$sections || !in_array(self::ITHIVE_SECTION_TYPE, $sections)) {
                    $result["ERROR"] = Loc::getMessage("ITHIVE_LEARNING_ERROR_IMPORT");
                    return $result;
                }

                $next = 1;
                $step = 0;
                $siteId = 0;
                $dirLanding = new IO\Directory($folder . "/" . self::ITHIVE_SECTION_TYPE);
                $order = [];

                if (!$dirLanding->isExists()) {
                    $result["ERROR"] = Loc::getMessage("ITHIVE_LEARNING_DELETE_FOLDER_LANDING");
                    return $result;
                }

                $children = $dirLanding->getChildren();
                $files = [];

                if ($children) {
                    foreach ($children as $child) {
                        $files[] = $child->getPath();
                    }
                }

                if (!$files) {
                    $result["ERROR"] = Loc::getMessage("ITHIVE_LEARNING_DELETE_FOLDER_LANDING");
                    return $result;
                }

                sort($files);

                do {
                    $providerCode = DataProvider\Controller::CODE_IO;
                    $file = $files[$step];
                    $provider = DataProvider\Controller::getInstance()->get(
                        $providerCode,
                        [
                            "CONTEXT" => Configuration\Helper::getInstance()->getContextAction(0),
                            "CONTEXT_USER" => $context,
                        ]
                    );
                    $content = $provider->getContent($file, (int) $step);
                    $data = $content["DATA"];
                    $dateTimeFormat = DateTime::getFormat();
                    $landingCode = $data["CODE"];
                    $notAllowedKeys = [
                        "ID", "DOMAIN_ID", "DATE_CREATE", "DATE_MODIFY",
                        "CREATED_BY_ID", "MODIFIED_BY_ID", "SYS_PAGES",
                        "FOLDERS_NEW", "TEMPLATES", "TEMPLATE_REF"
                    ];
                    
                    foreach ($notAllowedKeys as $key) {
                        if (isset($data[$key])) {
                            unset($data[$key]);
                        }
                    }

                    $data["CREATED_BY_ID"] = $userId;
                    $data["MODIFIED_BY_ID"] = $userId;
                    $data["DATE_MODIFY"] = date("d.m.Y H:i:s");
                    $data["DATE_CREATE"] = (new DateTime())->format($dateTimeFormat);

                    if ((int) $step === 0) {
                        $data["DATE_MODIFY"] = new DateTime();
                        $data["DATE_CREATE"] = new DateTime();
                        $landingCode = str_replace($landingCode, "/{$code}/", $landingCode);
                        $random = true;
                        Site\Type::setScope(self::SCOPE_CODE_COURSE);

                        while ($random) {
                            $check = Site::getList([
                                "select" => ["ID"],
                                "filter" => ["=CODE" => $landingCode]
                            ]);

                            if (!$check->fetch()) {
                                $random = false;
                                break;
                            }

                            $newCode = $code . "_" . strtolower(\randString(5));
                            $landingCode = "/{$newCode}/";
                        }

                        $data["XML_ID"] = str_replace($data["TITLE"], $title, $data["XML_ID"]);
                        $data["TITLE"] = $title;
                        $data["CODE"] = $landingCode;
                        $data["DOMAIN_ID"] = 0;
                        $data["ACTIVE"] = "Y";

                        # files
                        $arFiles = [];
                        if (!empty($data["ADDITIONAL_FIELDS"])) {
                            foreach (Landing\Hook::HOOKS_CODES_FILES as $hookCode) {
                                if (isset($data["ADDITIONAL_FIELDS"][$hookCode]) && $data["ADDITIONAL_FIELDS"][$hookCode] > 0) {
                                    $unpackFile = $structure->getUnpackFile($data["ADDITIONAL_FIELDS"][$hookCode]);
    
                                    if ($unpackFile) {
                                        $arFiles[] = $data["ADDITIONAL_FIELDS"][$hookCode] = Transfer\AppConfiguration::saveFile($unpackFile);
                                    }
                                }
                            }
                        }
                        # end

                        unset($data["ADDITIONAL_FIELDS"]);

                        try {
                            $entity = Entity::getInstance("\Bitrix\Landing\Internals\SiteTable");
                            $arFields = [];
                            
                            foreach ($data as $fieldName => $value) {
                                $field = $entity->getField($fieldName);
                                $arFields[$entity->getField($fieldName)->getColumnName()] = $field->modifyValueBeforeSave($value, $data);
                            }
                            
                            $connection = $entity->getConnection();
                            $tableName = $entity->getDBTableName();
                            $identity = $entity->getAutoIncrement();
                            $siteId = $connection->add($tableName, $arFields, $identity);
                            $result["SITE_ID"] = $siteId;
                        } catch (Exception $e) {
                            $result["ERROR"] = $e->getMessage();
                            $next = false;
                        }

                        if ($siteId && $arFiles) {
                            Landing\Rights::setOff();

                            foreach ($arFiles as $fileId) {
                                Landing\File::addToSite($siteId, $fileId);
                            }

                            Landing\Rights::setOn();
                        }
                    } else {
                        if ((int) $siteId > 0) {
                            $data["SITE_ID"] = $siteId;
                            $content["DATA"] = $data;
                            $content["~DATA"] = $data;
                            $order[] = $data["CODE"];

                            $parameters = [
                                "CODE" => self::ITHIVE_SECTION_TYPE,
                                "CONTENT" => $content,
                                "RATIO" => [
                                    "LANDING" => [
                                        "SITE_ID" => $siteId,
                                        "SPECIAL_PAGES" => [
                                            "LANDING_ID_INDEX" => 0,
                                            "LANDING_ID_404" => 0,
                                            "LANDING_ID_503" => 0
                                        ],
                                        "IS_PAGE_IMPORT" => "",
                                        "TYPE" => self::SCOPE_CODE_COURSE,
                                    ]
                                ],
                                "CONTEXT" => "external",
                                "CONTEXT_USER" => $context,
                                "USER_ID" => $userId,
                                "MANIFEST_CODE" => self::ITHIVE_MANIFEST_CODE,
                                "IMPORT_MANIFEST" => $zip["MANIFEST"],
                                "ADDITIONAL_OPTION" => []
                            ];

                            $event = new Event(self::ITHIVE_IPR_MODULE, "OnRestApplicationConfigurationImport", $parameters);
                            $res = Transfer\Import\Landing::importLanding($event);

                            if (!empty($res["ERROR_MESSAGES"])) {
                                $result["ERROR"] = "";

                                foreach ($res["ERROR_MESSAGES"] as $error) {
                                    $result["ERROR"] .= $error . " ";
                                }

                                break;
                            }
                        }
                    }

                    $step++;

                    if ((int) $step >= count($files)) {
                        $next = 0;
                    }
                } while($next);

                if ((int) $siteId <= 0) {
                    $result["ERROR"] = Loc::getMessage("ITHIVE_LEARNING_ERROR_IMPORT");
                    return $result;
                }
                
                $db = Landing\Landing::getList([
                    "order" => ["ID" => "ASC"],
                    "select" => ["ID", "CODE"],
                    "filter" => ["SITE_ID" => $siteId]
                ])->fetchAll();

                if ($db) {
                    foreach ($db as $key => $item) {
                        $c = $order[$key];
                        $result[$c] = $item["ID"];
                    }
                }
            }
        }

        return $result;
    }


    /**
     * Getting information about user fields
     *
     * @param array $arFields
     * 
     * @return array
     */
    protected function getUserFields(array $arFields): array
    {
        $arNames = [];
        $arEnumeration = [];
        $arComparison = [];
        $arUserField = [];

        foreach ($arFields as $name) {
            $arNames[] = strtoupper($name);
        }

        $db = UserFieldTable::getList([
            "filter" => ["ENTITY_ID" => "LEARNING_LESSONS", "FIELD_NAME" => $arNames],
            "select" => ["ID", "ENTITY_ID", "FIELD_NAME", "USER_TYPE_ID"]
        ])->fetchAll();

        if ($db) {
            foreach ($db as $item) {
                if ($item["USER_TYPE_ID"] === "enumeration") {
                    $arEnumeration[] = $item["ID"];
                    $arComparison[$item["ID"]] = $item["FIELD_NAME"];
                }
            }
        }

        if ($arEnumeration) {
            $obEnum = new \CUserFieldEnum;
            $rsEnum = $obEnum->GetList([], ["USER_FIELD_ID" => $arEnumeration]);

            while ($arEnum = $rsEnum->Fetch()) {
                $fieldCode = $arComparison[$arEnum["USER_FIELD_ID"]];
                $arUserField[$fieldCode]["USER_FIELD_ID"] = $arEnum["USER_FIELD_ID"];
                $arUserField[$fieldCode][$arEnum["XML_ID"]] = $arEnum["ID"];
            }
        }

        return $arUserField;
    }


    /**
     * Copying files from the resources folder
     *
     * @param int $fileId
     * 
     * @return void
     */
    protected function copyResurces($fileId): void
    {
        $docRoot = Application::getDocumentRoot();
        $path = $docRoot . $this->path . "course_{$fileId}/resources";
        $dir = new IO\Directory($path);

        if ($dir->isExists()) {
            CopyDirFiles($path, "{$docRoot}/upload/learning/c{$fileId}", true, true);
        }
    }


    /**
     * Creates a course
     *
     * @param int $fileId
     * @param array $arCourse
     * @param array $landings
     * @param array $arCustomFields
     * @param int $userId
     * 
     * @return array
     */
    protected function createCourse(int $fileId, array $arCourse, array $landings, array &$arCustomFields, int $userId): array
    {
        $result = [];
        $docRoot = Application::getDocumentRoot();
        $path = $docRoot . $this->path . "course_{$fileId}/";
        $dir = new IO\Directory($path);
        $dateTimeFormat = DateTime::getFormat();
        $course = [
            "NAME" => $arCourse["NAME"],
            "SCORM" => $arCourse["SCORM"],
            "ACTIVE" => "Y",
            "SITE_ID" => [$arCourse["SITE_ID"]],
        ];
        $arUserField = [];

        if (!$dir->isExists()) {
            $result["ERROR"] = Loc::getMessage("ITHIVE_LEARNING_NOT_PATH");
            return $result;
        }

        if ($arCourse["SCORM"] === "N") {
            $file = new IO\File($path . $arCourse["HREF"]);

            if (!$file->isExists()) {
                $result["ERROR"] = Loc::getMessage("ITHIVE_LEARNING_RES1");
                return $result;
            }

            $res = new \CDataXML();

            if (!$res->Load($path . $arCourse["HREF"])) {
                $result["ERROR"] = Loc::getMessage("ITHIVE_LEARNING_ERROR_STRUCTURE");
                return $result;
            }

            if ($arCourse["COURSE_TYPE"] === "default") {
                $content = $res->SelectNodes("/coursetoc");
            } else {
                $content = $res->SelectNodes("/content");
            }

            if (!$content) {
                $result["ERROR"] = Loc::getMessage("ITHIVE_LEARNING_ERROR_STRUCTURE");
                return $result;
            }

            $content = $content->__toArray();
            $content = $content["#"];

            if ($content) {
                foreach ($content as $key => $val) {
                    $k = strtoupper($key);

                    if (in_array($key, $this->arCourseField)) {
                        if (in_array($key, $this->arDate) && !empty($val[0]["#"])) {
                            $course[$k] = date($dateTimeFormat, $val[0]["#"]);
                        } else if (in_array($key, $this->arPicture)) {
                            if (!empty($val[0]["#"])) {
                                $filePath = $path . "dbresources/" . $val[0]["#"];
                                $pic = new IO\File($filePath);

                                if (!$pic->isExists()) {
                                    $filePath = $path . "dbresources/" . strtolower($arCourse["REF"]) . "/" . $val[0]["#"];
                                    $pic = new IO\File($filePath);

                                    if (!$pic->isExists()) {
                                        $filePath = "";
                                    }
                                }

                                if (!empty($filePath)) {
                                    $course[$k] = \CFile::MakeFileArray($filePath);
                                }
                            }
                        } else if (in_array($key, $this->arDraftFields) && !empty($val[0]["#"])) {
                            $course[$k] = str_replace("cid:resources", "/upload/learning/c{$fileId}", $val[0]["#"]);
                        } else {
                            $course[$k] = $val[0]["#"];
                        }
                    } else if (in_array($key, $this->arFields)) {
                        if (!empty($val[0]["#"])) {
                            if ($key === "uf_ipr_id_entity_kb") {
                                if (!empty($landings)) {
                                    $arUserField[$k] = $landings["SITE_ID"];
                                }
                            } else {
                                $arUserField[$k] = $val[0]["#"];
                            }
                        }
                    } else if (in_array($key, $this->arFieldsEnum) && !empty($val[0]["#"])) {
                        foreach ($val as $uf) {
                            $arUserField[$k][$uf["@"]["code"]] = $uf["#"];
                        }
                    }
                }
            }
        }

        if (!Loader::includeModule($this->moduleLearning)) {
            $result["ERROR"] = Loc::getMessage("ITHIVE_LEARNING_ERROR_MODULE_LEARNING");
            return $result;
        }

        if (!empty($arUserField)) {
            $arNew = [];

            foreach ($arUserField as $name => $val) {
                $key = strtolower($name);

                if (in_array($key, $this->arFieldsEnum) && is_array($val) && array_key_exists($name, $arCustomFields)) {
                    $enums = $arCustomFields[$name];

                    foreach ($val as $code => $v) {
                        if (!array_key_exists($code, $enums)) {
                            $arNew[$name][$code] = $v;
                        }
                    }
                }
            }

            if (!empty($arNew)) {
                $this->enumCreate($arNew, $arCustomFields);
            }

            foreach ($arUserField as $name => $val) {
                if (is_array($val)) {
                    if (array_key_exists($name, $arCustomFields)) {
                        $values = $arCustomFields[$name];

                        foreach ($val as $code => $v) {
                            if (array_key_exists($code, $values)) {
                                $course[$name][] = $values[$code];
                            }
                        }

                    }
                } else {
                    $course[$name] = $val;
                }
            }
        }

        # Bitte, verzeihen Sie mich. Es gab keinen anderen Ausweg
        global $USER; 
        $USER->Authorize($userId);
        # end

        if (!CurrentUser::get()->getId()) {
            $result["ERROR"] = Loc::getMessage("ITHIVE_LEARNING_AUTHORIZE_ERROR");
            return $result;
        }

        $newCourse = new \CCourse;
        $courseId = $newCourse->Add($course);
        $result["COURSE_ID"] = $courseId;
        $lesson = CourseTable::getRow([
            "select" => ["ID", "LINKED_LESSON_ID"],
            "filter" => ["ID" => $courseId]
        ]);
        $result["LESSON_ID"] = $lesson["LINKED_LESSON_ID"];

        return $result;
    }


    /**
     * Copying scorm files
     *
     * @param int $fileId
     * @param int $courseId
     * @param string $type
     * 
     * @return void
     */
    protected function copyScorm(int $fileId, int $courseId, string $type): void
    {
        $docRoot = Application::getDocumentRoot();
        $path = $docRoot . $this->path;

        if ($type === "scorm") {
            $path .= "course_{$fileId}";
        } else {
            $path .= "course_{$fileId}/scorm";
        }

        $dir = new IO\Directory($path);

        if ($dir->isExists()) {
            CopyDirFiles($path, $docRoot . $this->scormPath . $courseId, true, true);
        }
    }


    /**
     * Creates the content of the course elements
     *
     * @param array $arItems
     * @param array $landings
     * @param array $arCustomFields
     * @param int $courseLessonId
     * @param int $courseId
     * @param int $fileId
     * @param int $counter
     * @param int $maxCounter
     * @param int $userId
     * @param string $courseCode
     * @param bool $high
     * @param array $comparison
     * 
     * @return void
     */
    protected function createContent(array $arItems, array $landings, array &$arCustomFields, int $parentId, int $courseId, int $fileId, int &$counter, int $maxCounter, int $userId, string $courseCode = "", bool $high = false, array &$comparison = []): void
    {
        $docRoot = Application::getDocumentRoot();
        $path = $docRoot . $this->path . "course_{$fileId}/";
        $dateTimeFormat = DateTime::getFormat();

        # Bitte, verzeihen Sie mich. Es gab keinen anderen Ausweg
        global $USER; 
        $USER->Authorize($userId);
        # end

        foreach ($arItems as $type => $items) {
            $type = mb_substr($type, 0, 3);
            $res = $items["HREF"];
            $file = new IO\File($path . $res);
            $arFields = [];

            $status = $this->status($fileId);

            if ($status["STATUS"] === "stop") {
                $this->status($fileId, true);
                return;
            }

            if ($type !== "TES" && $type !== "TMK" && $type !== "QUE") {
                $type = "LES";
            }

            if ($file->isExists()) {
                $fileExt = $file->getExtension();

                if ($fileExt !== "xml") {
                    $arFields["NAME"] = $items["TITLE"];
                    $arFields["ACTIVE"] = "Y";
                    $arFields["DETAIL_TEXT_TYPE"] = "file";
                    $arFields["LAUNCH"] = $this->scormPath . $courseId . "/" . $res;

                    if (!empty($items["PARAMS"])) {
                        $arFields["LAUNCH"] .= $items["PARAMS"];
                    }

                    $id = \CLearnLesson::Add($arFields, false, $parentId);
                } else {
                    $xml = new \CDataXML();
                    $content = [];

                    if ($xml->Load($path . $res)) {
                        $content = $xml->SelectNodes("/content");

                        if (!$content) {
                            $content = $xml->SelectNodes("/questestinterop");
                        }
                    }

                    if ($content) {
                        $content = $content->__toArray();
                        $content = $content["#"];
                        $contentDefault = $content;

                        if ($type === "TES") {
                            $fields = $this->arTestsField;
                        } else if ($type === "TMK") {
                            $fields = $this->arTestsField;
                        } else if ($type === "QUE") {
                            $fields = $this->arQuestionsField;

                            if (array_key_exists("item", $content)) {
                                $content = $content["item"][0]["#"]["bitrix"][0]["#"];
                            }
                        } else {
                            $fields = $this->arLessonField;
                        }

                        if ($content) {
                            if ($type === "LES" || $type === "TES") {
                                $comparison[$type . $content["id"][0]["#"]] = 0;
                            }

                            if ($fields) {
                                foreach ($content as $key => $val) {
                                    $k = strtoupper($key);

                                    if (in_array($key, $fields)) {
                                        if (in_array($key, $this->arPicture)) {
                                            if (!empty($val[0]["#"])) {
                                                $filePath = $path . "dbresources/" . $val[0]["#"];
                                                $pic = new IO\File($filePath);

                                                if (!$pic->isExists()) {
                                                    $filePath = $path . "dbresources/" . strtolower($items["REF"]) . "/" . $val[0]["#"];
                                                    $pic = new IO\File($filePath);
                    
                                                    if (!$pic->isExists()) {
                                                        $filePath = "";
                                                    }

                                                    if (!empty($filePath)) {
                                                        $arFields[$k] = \CFile::MakeFileArray($filePath);
                                                    }
                                                }
                                            }
                                        } else if (in_array($key, $this->arDate) && !empty($val[0]["#"])) {
                                            $arFields[$k] = date($dateTimeFormat, $val[0]["#"]);
                                        } else if (in_array($key, $this->arDraftFields) && !empty($val[0]["#"])) {
                                            $arFields[$k] = str_replace("cid:resources", "/upload/learning/c{$fileId}", $val[0]["#"]);
                                        } else if ($key === "launch" && !empty($val[0]["#"])) {
                                            $arFields[$k]["DETAIL_TEXT_TYPE"] = "file";
                                            $arFields[$k] = str_replace("#COURSE_ID#", $courseId, $val[0]["#"]);
                                        } else {
                                            $arFields[$k] = $val[0]["#"];
                                        }
                                    }
                                }
                            }

                            if ($type === "TES") {
                                $arFields["COURSE_ID"] = $courseId;
                                $arFields["PREVIOUS_TEST_COURSE_ID"] = $courseId;
                                $previousTestId = $arFields["PREVIOUS_TEST_ID"] ?: 0;
                                $questionsFromId = (int) $arFields["QUESTIONS_FROM_ID"];

                                if ($previousTestId !== 0 && array_key_exists("TES{$previousTestId}", $comparison)) {
                                    $arFields["PREVIOUS_TEST_ID"] = $comparison["LES{$previousTestId}"];
                                }

                                if ($questionsFromId !== 0 && array_key_exists("LES{$questionsFromId}", $comparison)) {
                                    $arFields["QUESTIONS_FROM_ID"] = $comparison["LES{$questionsFromId}"];
                                }
                                
                                $id = (new \CTest)->Add($arFields);
                                $comparison[$type . $content["id"][0]["#"]] = $id;

                                # custom table ithive_learn_test
                                $learningId = $high ? $courseId : $parentId;
                                $reuqired = array_key_exists("required_test", $content) ? $content["required_test"][0]["#"] : "N";

                                sleep(1);

                                $el = IthiveTestTable::getRow([
                                    "select" => ["ID", "TEST_ID"],
                                    "filter" => ["TEST_ID" => $id]
                                ]);

                                if ($el) {
                                    IthiveTestTable::update(
                                        $el["ID"],
                                        [
                                            "TEST_ID" => $id,
                                            "REQUIRED_TEST" => $reuqired,
                                            "LEARNING_ID" => $learningId
                                        ]
                                    );
                                } else {
                                    IthiveTestTable::add([
                                        "TEST_ID" => $id,
                                        "REQUIRED_TEST" => $reuqired,
                                        "LEARNING_ID" => $learningId
                                    ]);
                                }
                                # end

                                # mark
                                $mark = [];

                                if (array_key_exists("ITEM", $items)) {
                                    foreach ($items["ITEM"] as $item) {
                                        $xmlMark = new \CDataXML();

                                        if ($xmlMark->Load($path . $item["HREF"])) {
                                            $markContent = $xmlMark->SelectNodes("/content");
                    
                                            if ($markContent) {
                                                $markContent = $markContent->__toArray();
                                                $markContent = $markContent["#"];
                                                $newMark = ["TEST_ID" => $id];

                                                foreach ($markContent as $code => $v) {
                                                    $newMark[strtoupper($code)] = $v[0]["#"];
                                                }

                                                $mark[] = $newMark;
                                            }
                                        }
                                    }
                                } else if (array_key_exists("scores", $content) && !empty($content["scores"])) {
                                    foreach ($content["scores"] as $scores) {
                                        $mark[] = [
                                            "TEST_ID" => $id,
                                            "SCORE" => $scores["#"]["score"][0]["#"],
                                            "MARK" => $scores["#"]["mark"][0]["#"],
                                            "DESCRIPTION" => $scores["#"]["description"][0]["#"],
                                        ];
                                    }
                                }

                                if (!empty($mark)) {
                                    foreach ($mark as $m) {
                                        (new \CLTestMark)->Add($m);
                                    }
                                }
                                # end
                            } else if ($type === "QUE") {
                                $arFields["LESSON_ID"] = $parentId;

                                if (array_key_exists("item", $contentDefault)) {
                                    $contentDefault = $contentDefault["item"][0]["#"];

                                    $arFields["NAME"] = $contentDefault["presentation"][0]["#"]["material"][0]["#"]["mattext"][0]["#"];

                                    if (array_key_exists("matimage", $contentDefault["presentation"][0]["#"]["material"][0]["#"])) {
                                        $filePath = $path . $contentDefault["presentation"][0]["#"]["material"][0]["#"]["matimage"][0]["@"]["uri"];
                                        $pic = new IO\File($filePath);

                                        if ($pic->isExists()) {
                                            $arFields["FILE_ID"] = \CFile::MakeFileArray($filePath);
                                        }

                                        $arFields["FILE_ID_DESCRIPTION"] = $contentDefault["presentation"][0]["#"]["material"][0]["#"]["image_description"][0]["#"];
                                    }

                                    $questionType = $contentDefault["presentation"][0]["#"]["response_lid"][0]["@"]["rcardinality"];

                                    switch ($questionType) {
                                        case "Multiple":
                                            $arFields["QUESTION_TYPE"] = "M";
                                            break;
                                        case "Text":
                                            $arFields["QUESTION_TYPE"] = "T";
                                            break;
                                        case "Sort":
                                            $arFields["QUESTION_TYPE"] = "R";
                                            break;
                                        default:
                                            $arFields["QUESTION_TYPE"] = "S";
                                            break;
                                    }

                                    $arFields["POINT"] = $contentDefault["resprocessing"][0]["#"]["respcondition"][0]["#"]["setvar"][0]["#"];
                                }

                                if ($arFields) {
                                    $questionId = (new \CLQuestion)->Add($arFields);
                                    $arAnswers = [];

                                    # custom table ithive_learn_question
                                    if (array_key_exists("custom_question_type", $contentDefault) && !empty($contentDefault["custom_question_type"][0]["#"])) {
                                        QuestionTable::add([
                                            "QUESTION_ID" => $questionId,
                                            "QUESTION_TYPE" => $contentDefault["custom_question_type"][0]["#"]
                                        ]);
                                    }
                                    # end

                                    if (array_key_exists("presentation", $contentDefault) && is_array($contentDefault["presentation"][0]["#"])) {
                                        if (array_key_exists("render_choice", $contentDefault["presentation"][0]["#"]["response_lid"][0]["#"]) && is_array($contentDefault["presentation"][0]["#"]["response_lid"][0]["#"]["render_choice"][0]["#"])) {
                                            $labels = $contentDefault["presentation"][0]["#"]["response_lid"][0]["#"]["render_choice"][0]["#"]["response_label"];

                                            foreach ($labels as $label) {
                                                $arAnswers[$label["@"]["ident"]] = [
                                                    "QUESTION_ID" => $questionId,
                                                    "CORRECT" => "N",
                                                    "ANSWER" => $label["#"]["material"][0]["#"]["mattext"][0]["#"]
                                                ];
                                            }

                                            if (
                                                array_key_exists("resprocessing", $contentDefault) && is_array($contentDefault["resprocessing"][0]["#"]) &&
                                                array_key_exists("respcondition", $contentDefault["resprocessing"][0]["#"]) && is_array($contentDefault["resprocessing"][0]["#"]["respcondition"][0]["#"]) &&
                                                array_key_exists("conditionvar", $contentDefault["resprocessing"][0]["#"]["respcondition"][0]["#"]) && is_array($contentDefault["resprocessing"][0]["#"]["respcondition"][0]["#"]["conditionvar"][0]["#"]) &&
                                                array_key_exists("varequal", $contentDefault["resprocessing"][0]["#"]["respcondition"][0]["#"]["conditionvar"][0]["#"]) && is_array($contentDefault["resprocessing"][0]["#"]["respcondition"][0]["#"]["conditionvar"][0]["#"]["varequal"])
                                            ) {
                                                $varequal = $contentDefault["resprocessing"][0]["#"]["respcondition"][0]["#"]["conditionvar"][0]["#"]["varequal"];

                                                foreach ($varequal as $var) {
                                                    $arAnswers[$var["#"]]["CORRECT"] = "Y";
                                                }
                                            }
                                        }
                                    } else if (array_key_exists("answers", $contentDefault)) {
                                        foreach ($contentDefault["answers"] as $answers) {
                                            $newAnswer = ["QUESTION_ID" => $questionId];

                                            foreach ($answers["#"] as $code => $v) {
                                                if (in_array($code, $this->arAnswersField) || $code === "desc_input") {
                                                    $newAnswer[strtoupper($code)] = $v[0]["#"];
                                                } else if (in_array($code, $this->arPictureCustom)) {
                                                    $newFileId = 0;

                                                    if (!empty($v[0]["#"])) {
                                                        $ref = strtolower($items["REF"]);
                                                        $file = new IO\File("{$path}dbresources/{$ref}/" . $v[0]["#"]);

                                                        if ($file->isExists()) {
                                                            $arFile = \CFile::MakeFileArray("{$path}dbresources/{$ref}/" . $v[0]["#"]);
                                                            $newFileId = \CFile::SaveFile($arFile, "ithive_learn");
                                                        }
                                                    }
                                                    
                                                    $newAnswer[strtoupper($code)] = $newFileId;
                                                }
                                            }

                                            $arAnswers[] = $newAnswer;
                                        }
                                    }

                                    if (!empty($arAnswers)) {
                                        foreach ($arAnswers as $ans) {
                                            $customField = [];

                                            if (array_key_exists("FILE_ONE_ID", $ans)) {
                                                $customField["FILE_ONE_ID"] = $ans["FILE_ONE_ID"] ?: 0;
                                                unset($ans["FILE_ONE_ID"]);
                                            } 

                                            if (array_key_exists("FILE_TWO_ID", $ans)) {
                                                $customField["FILE_TWO_ID"] = $ans["FILE_TWO_ID"] ?: 0;
                                                unset($ans["FILE_TWO_ID"]);
                                            }

                                            if (array_key_exists("DESC_INPUT", $ans)) {
                                                $customField["DESC_INPUT"] = $ans["DESC_INPUT"];
                                                unset($ans["DESC_INPUT"]);
                                            }

                                            $answerId = (new \CLAnswer)->Add($ans);

                                            # custom table ithive_learn_answer+
                                            if (!empty($customField)) {
                                                $is = (!$customField["FILE_ONE_ID"] && !$customField["FILE_TWO_ID"] && !$customField["DESC_INPUT"]);

                                                if (!$is) {
                                                    $customField["ANSWER_ID"] = $answerId;

                                                    AnswerTable::add($customField);
                                                }
                                            }
                                            # end
                                        }
                                    }
                                }
                            } else {
                                if ($arFields) {
                                    $arUserField = [];

                                    if (array_key_exists("uf_category", $content)) {
                                        foreach ($content as $key => $val) {
                                            $k = strtoupper($key);

                                            if (in_array($key, $this->arFields)) {
                                                if (!empty($val[0]["#"])) {
                                                    if ($key === "uf_ipr_id_entity_kb") {
                                                        if (!empty($landings)) {
                                                            $c = $val[0]["@"]["code"];
                                                            $arUserField[$k] = $landings[$c];
                                                        }
                                                    } else {
                                                        $arUserField[$k] = $val[0]["#"];
                                                    }
                                                }
                                            } else if (in_array($key, $this->arFieldsEnum) && !empty($val[0]["#"])) {
                                                foreach ($val as $uf) {
                                                    $arUserField[$k][$uf["@"]["code"]] = $uf["#"];
                                                }
                                            }
                                        }

                                        if (!empty($arUserField)) {
                                            $arNew = [];
                                
                                            foreach ($arUserField as $name => $val) {
                                                $key = strtolower($name);
                                
                                                if (in_array($key, $this->arFieldsEnum) && is_array($val) && array_key_exists($name, $arCustomFields)) {
                                                    $enums = $arCustomFields[$name];
                                
                                                    foreach ($val as $code => $v) {
                                                        if (!array_key_exists($code, $enums)) {
                                                            $arNew[$name][$code] = $v;
                                                        }
                                                    }
                                                }
                                            }
                                
                                            if (!empty($arNew)) {
                                                $this->enumCreate($arNew, $arCustomFields);
                                            }
                                
                                            foreach ($arUserField as $name => $val) {
                                                if (is_array($val)) {
                                                    if (array_key_exists($name, $arCustomFields)) {
                                                        $values = $arCustomFields[$name];
                                
                                                        foreach ($val as $code => $v) {
                                                            if (array_key_exists($code, $values)) {
                                                                $arFields[$name][] = $values[$code];
                                                            }
                                                        }
                                
                                                    }
                                                } else {
                                                    $arFields[$name] = $val;
                                                }
                                            }
                                        }
                                    }

                                    $sort = $arFields["SORT"] ?: 500;

                                    if ($arFields["SORT"]) {
                                        unset($arFields["SORT"]);
                                    }

                                    $id = \CLearnLesson::Add($arFields, false, $parentId, ["SORT" => $sort]);
                                    $comparison[$type . $content["id"][0]["#"]] = $id;

                                    if (array_key_exists("meta_publish_prohibited", $content) && $content["meta_publish_prohibited"][0]["#"] === "Y") {
                                        \CLearnLesson::PublishProhibitionSetTo($id, $parentId, true);
                                    }
                                }
                            }
                        }
                    }
                }
            }

            $counter++;
            $status = $this->status($fileId);

            if ($status["STATUS"] === "stop") {
                $this->status($fileId, true);
                return;
            }

            $this->saveProgress($fileId, $counter, $maxCounter, $courseId, $courseCode);
            $id = $id ?: $parentId;

            if ($type === "LES" && array_key_exists("ITEM", $items)) {
                $this->createContent($items["ITEM"], $landings, $arCustomFields, $id, $courseId, $fileId, $counter, $maxCounter, $userId, $courseCode, false, $comparison);
            }
        }
    }


    /**
     * Creates new options for the list field
     *
     * @param array $arNew
     * @param array $arCustomFields
     * 
     * @return void
     */
    protected function enumCreate(array $arNew, array &$arCustomFields): void
    {
        $arFieldsEnum = $this->arFieldsEnum;
        
        foreach ($arNew as $fieldCode => $ar) {
            $fieldId = $arCustomFields[$fieldCode]["USER_FIELD_ID"];
            $items = [];
            $counter = 0;

            foreach ($ar as $code => $v) {
                $items["n{$counter}"] = [
                    "VALUE" => $v,
                    "XML_ID" => $code
                ];

                $counter++;
            }

            if (!empty($items)) {
                $obEnum = new \CUserFieldEnum;
                $obEnum->SetEnumValues($fieldId, $items);
            }
        }

        $arCustomFields = $this->getUserFields($arFieldsEnum);
    }


    /**
     * We receive information about the progress
     *
     * @param int $fileId
     * @param int $counter
     * @param int $maxCounter
     * @param string $courseCode
     * 
     * @return void
     */
    public static function saveProgress(int $fileId, int $counter, int $maxCounter, int $courseId = 0, string $courseCode = ""): void
    {
        $class = static::class;
        $status = "process";
        $progress = 0;

        if ($counter === $maxCounter) {
            $progress = 100;
            $status = "success";
        } else {
            $progress = !empty($courseCode) ? (25 + 75 / $maxCounter * $counter) : (100 / $maxCounter * $counter);
            $progress = round($progress);
        }

        if ($progress > 100) {
            $progress = 100;
            $status = "success";
        }

        $result = ["STATUS" => $status, "PROGRESS" => $progress];

        if ($progress === 100) {
            $result["LINK"] = "/university/learning/course/{$courseId}/";
        }

        # status stop?
        $status = (new $class)->status($fileId);

        if ($status["STATUS"] === "stop") {
            (new $class)->status($fileId, true);
            return;
        }
        # end

        $class::saveStatus($fileId, $result);
    }


    /**
     * We receive information about the progress
     *
     * @param int $fileId
     * @param bool $delete
     * 
     * @return array
     */
    public static function status(int $fileId, bool $delete = false): array
    {
        $class = static::class;
        $result = [];
        $docRoot = Application::getDocumentRoot();
        $path = (new $class)->path;
        $file = new IO\File("{$docRoot}/{$path}course_{$fileId}.txt");

        if (!$file->isExists()) {
            $result = ["STATUS" => "process"];
        } else {
            $content = $file->getContents();
            $result = unserialize($content);
        }

        if (array_key_exists("ERROR", $result) || $result["STATUS"] === "success" || $delete) {
            $file->delete();
        }

        if (array_key_exists("ERROR", $result) || array_key_exists("LINK", $result) || $delete) {
            $dir = new IO\Directory("{$docRoot}/{$path}/course_{$fileId}/");

            if ($dir->isExists()) {
                $dir->delete();
            }
        }

        return $result;
    }


    /**
     * Saves the execution status
     *
     * @param int $fileId
     * @param array $result
     * 
     * @return void
     */
    public static function saveStatus(int $fileId, array $result): void
    {
        $class = static::class;
        $docRoot = Application::getDocumentRoot();
        $path = (new $class)->path;
        $file = new IO\File("{$docRoot}/{$path}/course_{$fileId}.txt");

        if ($result["STATUS"] === "stop") {
            $dir = new IO\Directory("{$docRoot}/{$path}/course_{$fileId}/");

            if ($dir->isExists()) {
                $dir->delete();
            }
        }

        $result = serialize($result);
        $file->putContents($result);
    }
}
