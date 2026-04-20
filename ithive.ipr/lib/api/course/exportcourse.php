<?php

namespace IPR\API\Course;

use Bitrix\Landing\Landing,
    Bitrix\Landing\Site\Type,
    Bitrix\Main\Application,
    Bitrix\Main\Config\Option,
    Bitrix\Main\Engine\Response\Zip,
    Bitrix\Main\Entity\Base,
    Bitrix\Main\Error,
    Bitrix\Main\IO,
    Bitrix\Main\Loader,
    Bitrix\Main\Localization\CultureTable,
    Bitrix\Main\Localization\Loc,
    Bitrix\Main\ORM\Fields\Relations\Reference,
    Bitrix\Main\ORM\Query\Join,
    Bitrix\Main\SiteTable,
    Bitrix\Main\Type\DateTime,
    Bitrix\Main\UserFieldTable,
    Bitrix\Main\UserTable,
    Bitrix\Rest\Configuration\Controller,
    Bitrix\Rest\Configuration\Helper,
    Bitrix\Rest\Configuration\Manifest,
    Bitrix\Rest\Configuration\Setting,
    Bitrix\Rest\Configuration\Structure;
use IPR\CourseTable,
    IPR\LearnAnswerTable,
    IPR\LearnCourseSiteTable,
    IPR\LearnLessonEdgesTable,
    IPR\LearnLessonTable,
    IPR\LearnQuestionTable,
    IPR\LearnTestTable,
    IPR\LearnTestMarkTable;
    
Loc::loadMessages(__FILE__);

/**
 * Class ExportCourse
 *
 * @package IPR\API\Course
 */
class ExportCourse
{
    const ITHIVE_IPR_MODULE = "ithive.ipr";
    const SCOPE_CODE_COURSE = "COURSE";
    const ITHIVE_MANIFEST_CODE = "landing_course";
    const ITHIVE_SECTION_TYPE = "LANDING";
    const ITHIVE_CONTEXT_POSTFIX = "export";

    /**
     * @var int
     */
    protected $id = 0;
    protected $lessondId = 0;
    protected $landingId = 0;
    protected $counter = 1;
    protected $count = 0;
    protected $processed = 0;
    private $replacingResId;
    private $percent = 0;
    private $progress = 0;

    /**
     * @var string
     */
    protected $moduleLanding = "landing";
    protected $moduleRest = "rest";
    protected $error = "";
    protected $dom = "";
    protected $docRoot = "";
    protected $dateTimeFormat = "";
    protected $code = "";
    protected $charset = "";
    protected $strItems = "";
    protected $strResourses = "";
    protected $path = "/upload/ithive.ipr/export/";
    protected $tempPath = "/upload/ithive.ipr/export/";
    protected $scormPath = "/upload/learning/scorm/";
    protected $optionName = "export_";
    protected $finish = false;
    protected $stop = false;

    /**
     * @var array
     */
    public $arDate = ["active_from", "active_to", "timestamp_x", "date_create"];
    public $arLessons = [];
    protected $arCourse = [];
    protected $arTests = [];
    protected $arLandings = [];
    protected $runtime = [];
    protected $arUserField = [];
    protected $arUsers = [];
    protected $arItems = [];
    protected $arResources = [];
    protected $landingFiles = [];
    protected $arDraftFields = ["detail_text", "preview_text", "description"];
    protected $arPicture = ["detail_picture", "preview_picture", "file_id", "file_one_id", "file_two_id"];
    protected $arFields = ["uf_category", "uf_ithive_ipr_course_time", "uf_ithive_ipr_course_tags", "uf_ipr_id_entity_kb"];

    /**
     * Construct
     *
     * @param int $courseId
     * @param int $lessondId
     * @param int $landingId
     * @param string $code
     * @param int $count
     * @param int $userId
     * @return void
     * @throws conditon
     **/
    public function __construct(int $courseId, int $lessondId, int $landingId = 0, string $code = "", int $count = 0, int $userId = 0)
    {
        $this->id = $courseId;
        $this->lessondId = $lessondId;
        $this->landingId = $landingId;
        $this->code = $code;
        $this->count = $count + 2;
        $this->arCourse = CourseTable::getById($this->id)->fetch();

        if (!$this->arCourse || !$this->count) {
            $this->error = Loc::getMessage("ITHIVE_LEARNING_BAD_COURSE_ID_EX");
            $this->stop = true;
            $this->option();
            return false;
        }

        $db = LearnCourseSiteTable::getRow([
            "select" => ["*", "CULTURE_ID" => "SITE.CULTURE_ID", "CHARSET" => "CULTURE.CHARSET"],
            "filter" => ["COURSE_ID" => $this->id],
            "runtime" => [
                new Reference(
                    "SITE",
                    SiteTable::class,
                    Join::on("this.SITE_ID", "ref.ID")
                ),
                new Reference(
                    "CULTURE",
                    CultureTable::class,
                    Join::on("this.CULTURE_ID", "ref.ID")
                )
            ]
        ]);

        if ($db) {
            $charset = $db["CHARSET"];
        } else {
            $this->error = Loc::getMessage("ITHIVE_LEARNING_BAD_SITE_ID_EX");
            $this->stop = true;
            $this->option();
            return;
        }

        if ($charset === "") {
            if (defined("SITE_CHARSET") && SITE_CHARSET <> "") {
                $charset = SITE_CHARSET;
            } else {
                $charset = "windows-1251";
            }
        }

        $this->charset = $charset;
        $this->dateTimeFormat = DateTime::getFormat();
        $entityField = Base::compileEntity(
            "COURSE_FIELDS",
            [
                "VALUE_ID" => ["data_type" => "integer"],
                "UF_CATEGORY" => ["data_type" => "text"],
                "UF_ITHIVE_IPR_COURSE_TIME" => ["data_type" => "integer"],
                "UF_ITHIVE_IPR_COURSE_TAGS" => ["data_type" => "text"],
                "UF_IPR_ID_ENTITY_KB" => ["data_type" => "integer"],
            ],
            ["table_name" => "b_uts_learning_lessons"]
        );
        $entityField2 = Base::compileEntity(
            "PUBLISH",
            [
                "COURSE_LESSON_ID" => ["data_type" => "integer"],
                "PROHIBITED_LESSON_ID" => ["data_type" => "integer"],
            ],
            ["table_name" => "b_learn_publish_prohibition"]
        );
        $this->arUserField = $this->getUserFields($this->arFields);
        $entityFieldClass = $entityField->getDataClass();
        $entityFieldClass2 = $entityField2->getDataClass();

        $this->runtime = [
            new Reference(
                "COURSE_FIELDS",
                $entityFieldClass,
                Join::on("this.ID", "ref.VALUE_ID")
            ),
            new Reference(
                "PUBLISH",
                $entityFieldClass2,
                Join::on("this.ID", "ref.PROHIBITED_LESSON_ID")
            )
        ];

        $db = LearnLessonTable::getRow([
            "select" => ["*", "_" => "COURSE_FIELDS", "META_PUBLISH_PROHIBITED" => "PUBLISH.PROHIBITED_LESSON_ID"],
            "filter" => ["ID" => $this->arCourse["LINKED_LESSON_ID"]],
            "runtime" => $this->runtime
        ]);

        if ($db) {
            foreach ($db as $key => $item) {
                if ($key === "ID") {
                    $this->arCourse["LESSON_ID"] = $item;
                } else if ($key !== "_VALUE_ID") {
                    if (str_starts_with($key, "_")) {
                        $newKey = substr($key, 1);
                        if ($newKey === "UF_CATEGORY" && !empty($item)) {
                            $this->arCourse[$newKey] = unserialize($item);
                        } else if ($newKey === "UF_IPR_ID_ENTITY_KB") {
                            $this->arCourse[$newKey] = [
                                "ID" => $item,
                                "CODE" => $this->code
                            ];
                        } else {
                            $this->arCourse[$newKey] = $item;
                        }
                    } else {
                        if ($key === "META_PUBLISH_PROHIBITED") {
                            $this->arCourse[$key] = $item ? "Y" : "N";
                        } else {
                            $this->arCourse[$key] = $item;
                        }
                    }
                }
            }
        }

        $this->optionName .= "{$userId}_{$this->id}";
        $this->tempPath .= "user_{$userId}_course_{$this->arCourse["ID"]}/";
        $this->docRoot = Application::getDocumentRoot();
        $server = Application::getInstance()->getContext()->getServer();
        $this->dom = $server->get("HTTP_ORIGIN");
        $dir = new IO\Directory("{$this->docRoot}{$this->path}");
        $tempDir = new IO\Directory("{$this->docRoot}{$this->tempPath}");

        if (!$dir->isExists()) {
            $dir->create();
        }

        if (!$tempDir->isExists()) {
            $tempDir->create();
        }

        if ($this->landingId && Loader::includeModule($this->moduleLanding)) {
            Type::setScope(self::SCOPE_CODE_COURSE);
            
            $landings = Landing::getList([
                "select" => ["ID", "CODE", "SITE_ID"],
                "filter" => ["SITE_ID" => $this->landingId]
            ])->fetchAll();

            if ($landings) {
                foreach ($landings as $landing) {
                    $this->arLandings[$landing["ID"]] = $landing["CODE"];
                }
            }

            $landingDir = new IO\Directory("{$this->docRoot}{$this->tempPath}landing/");

            if (!$landingDir->isExists()) {
                $landingDir->create();
            }

            $this->getContentLanding();
        }

        $this->getTests();

        $this->arCourse = $this->getDateFormat($this->arCourse);
        $arCourseQuestions = $this->getQuestions($this->lessondId);
        $arCourseTest = array_key_exists($this->lessondId, $this->arTests) ? $this->arTests[$this->lessondId] : [];

        # Interrupting the processing
        if ($this->finish) {
            $this->stop = true;
            $this->option();
            return;
        }
        # end

        $this->strItems = "<?xml version=\"1.0\" encoding=\"" . $this->charset . "\"?".">\n" . '<manifest xmlns="http://www.imsproject.org/xsd/imscp_rootv1p1p2" identifier="toc1">' . "\n" . '<organizations default="man1" type="custom">' ."\n" . '<organization structure="hierarchical">' . "\n";

        $this->arItems[$this->counter] = $this->createContent("LES", $this->arCourse, $this->counter);
        $this->strItems .= '<item identifier="LES' . $this->counter . '" identifierref="RES' . $this->counter . '">' . "\n<title>" . htmlspecialcharsbx($this->arCourse["NAME"]) . "</title>\n";
        $this->strResourses  .= '<resource identifier="RES' . $this->counter . '" type="webcontent" href="res' . $this->counter. '.xml">' . "\n" . $this->getResourceFiles($this->counter) . "</resource>\n";
        $this->counter++;

        if (!empty($arCourseTest)) {
            foreach ($arCourseTest as $test) {
                $this->strItems .= '<item identifier="TES' . $this->counter . '" identifierref="RES' . $this->counter . '">' . "\n<title>" . htmlspecialcharsbx($test["NAME"]) . "</title>\n";
                $this->arItems[$this->counter] = $this->createContent("TES", $test, $this->counter);
                $this->strItems .= "</item>\n";
                $this->strResourses  .= '<resource identifier="RES' . $this->counter . '" type="webcontent" href="res' . $this->counter. '.xml">' . "\n" . $this->getResourceFiles($this->counter) . "</resource>\n";
                $this->counter++;
            }
        }

        # Interrupting the processing
        if ($this->finish) {
            $this->stop = true;
            $this->option();
            return;
        }
        # end

        if (!empty($arCourseQuestions)) {
            foreach ($arCourseQuestions as $question) {
                $this->strItems .= '<item identifier="QUE' . $this->counter . '" identifierref="RES' . $this->counter . '">' . "\n<title>" . htmlspecialcharsbx($question["NAME"]) . "</title>\n";
                $this->arItems[$this->counter] = $this->createContent("QUE", $question, $this->counter);
                $this->strItems .= "</item>\n";
                $this->strResourses  .= '<resource identifier="RES' . $this->counter . '" type="webcontent" href="res' . $this->counter. '.xml">' . "\n" . $this->getResourceFiles($this->counter) . "</resource>\n";
                $this->counter++;
            }
        }

        $this->processed++;
        $this->option();
        $this->getCourseContent((int) $this->arCourse["LESSON_ID"], $this->runtime);
        $this->option();
        $this->strItems .= "</item>\n</organization>\n</organizations>\n<resources>\n" . $this->strResourses . "</resources>\n</manifest>";

        $this->createdFiles("{$this->docRoot}{$this->tempPath}");
        $this->checkScorm();
        $this->option();
        $this->package();
        $this->deleteTmp();

        return ["LINK" => "{$this->path}/package{$this->id}.tar.gz", "ERROR" => $this->error];
    }

    /**
     * Converts dates to timestamps
     *
     * @param array $arLesson
     * 
     * @return array
     */
    protected function getDateFormat(array $arLesson): array
    {
        if (!empty($arLesson) && is_array($arLesson)) {
            foreach ($this->arDate as $date) {
                $code = strtoupper($date);

                if (array_key_exists($code, $arLesson) && !empty($arLesson[$code])) {
                    $time = $arLesson[$code]->format($this->dateTimeFormat);
                    $arLesson[$code] = strtotime($time);
                }
            }
        }

        return $arLesson;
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
        # Interrupting the processing
        if ($this->finish) {
            $this->option();
            return [];
        }
        # end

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
                $arUserField[$fieldCode][$arEnum["ID"]] = [
                    "XML_ID" => $arEnum["XML_ID"],
                    "VALUE" => $arEnum["VALUE"]
                ];
            }
        }

        return $arUserField;
    }

    /**
     * Creating xml for the content of chapters and lessons
     *
     * @param int $parentLessonId
     * @param array $runtime
     * 
     * @return void
     */
    protected function getCourseContent(int $parentLessonId, array $runtime = []): void
    {
        # Interrupting the processing
        if ($this->finish) {
            $this->stop = true;
            $this->option();
            return;
        }
        # end

        $children = [];
        $arChilds = [];
        $db = LearnLessonEdgesTable::getList([
            "select" => ["SOURCE_NODE", "TARGET_NODE"],
            "filter" => ["SOURCE_NODE" => $parentLessonId],
        ])->fetchAll();

        if (!$db) {
            return;
        }

        $children = array_column($db, "TARGET_NODE");
        $this->processed++;

        if (!$children) {
            return;
        }

        $db = LearnLessonTable::getList([
            "select" => ["*", "_" => "COURSE_FIELDS", "META_PUBLISH_PROHIBITED" => "PUBLISH.PROHIBITED_LESSON_ID"],
            "filter" => ["ID" => $children],
            "runtime" => $runtime
        ])->fetchAll();

        if (!$db) {
            return;
        }

        foreach ($db as $arItem) {
            if (is_array($arItem)) {
                $arItem = self::getDateFormat($arItem);
                $content = [];

                foreach ($arItem as $key => &$item) {

                    if (str_starts_with($key, "_")) {
                        $newKey = substr($key, 1);

                        if ($newKey === "UF_CATEGORY" && !empty($item)) {
                            $content[$newKey] = unserialize($item);
                        } else if ($newKey === "UF_IPR_ID_ENTITY_KB") {
                            $content[$newKey] = [
                                "ID" => $item,
                                "CODE" => ($this->landingId && $item && array_key_exists($item, $this->arLandings)) ? $this->arLandings[$item] : ""
                            ];
                        } else {
                            $content[$newKey] = $item;
                        }
                    } else {
                        $content[$key] = ($key === "META_PUBLISH_PROHIBITED") ? ($item ? "Y" : "N") : $item;
                    }
                }

                $content["QUESTIONS"] = $this->getQuestions($arItem["ID"]);
                $arChilds[] = $content;
            }
        }

        foreach ($arChilds as $arChild) {
            $arTest = array_key_exists($arChild["ID"], $this->arTests) ? $this->arTests[$arChild["ID"]] : [];
            $questions = $arChild["QUESTIONS"];
            unset($arChild["QUESTIONS"]);
            $this->arItems[$this->counter] = $this->createContent("LES", $arChild, $this->counter);
            $this->strItems .= '<item identifier="LES' . $this->counter . '" identifierref="RES' . $this->counter . '">' . "\n<title>" . htmlspecialcharsbx($arChild["NAME"]) . "</title>\n";
            $this->strResourses  .= '<resource identifier="RES' . $this->counter . '" type="webcontent" href="res' . $this->counter. '.xml">' . "\n" . $this->getResourceFiles($this->counter) . "</resource>\n";
            $this->counter++;

            if (!empty($arTest)) {
                foreach ($arTest as $test) {
                    $this->strItems .= '<item identifier="TES' . $this->counter . '" identifierref="RES' . $this->counter . '">' . "\n<title>" . htmlspecialcharsbx($test["NAME"]) . "</title>\n";
                    $this->arItems[$this->counter] = $this->createContent("TES", $test, $this->counter);
                    $this->strItems .= "</item>\n";
                    $this->strResourses  .= '<resource identifier="RES' . $this->counter . '" type="webcontent" href="res' . $this->counter. '.xml">' . "\n" . $this->getResourceFiles($this->counter) . "</resource>\n";
                    $this->counter++;
                }
            }

            if (!empty($questions)) {
                foreach ($questions as $question) {
                    $this->strItems .= '<item identifier="QUE' . $this->counter . '" identifierref="RES' . $this->counter . '">' . "\n<title>" . htmlspecialcharsbx($question["NAME"]) . "</title>\n";
                    $this->arItems[$this->counter] = $this->createContent("QUE", $question, $this->counter);
                    $this->strItems .= "</item>\n";
                    $this->strResourses  .= '<resource identifier="RES' . $this->counter . '" type="webcontent" href="res' . $this->counter. '.xml">' . "\n" . $this->getResourceFiles($this->counter) . "</resource>\n";
                    $this->counter++;
                }
            }

            $this->option();
            $this->getCourseContent($arChild["ID"], $runtime);
            $this->strItems .= "</item>\n";
        }
    }

    /**
     * Getting chapter/lesson tests
     *
     * @return void
     */
    protected function getTests(): void
    {
        # Interrupting the processing
        if ($this->finish) {
            $this->stop = true;
            $this->option();
            return;
        }
        # end

        $db = LearnTestTable::getList([
            "select" => ["*", "REQUIRED_TEST" => "LEARN_TEST.REQUIRED_TEST", "LEARNING_ID" => "LEARN_TEST.LEARNING_ID", "LESSON_ID" => "LEARNING.LINKED_LESSON_ID"],
            "filter" => ["COURSE_ID" => $this->id]
        ])->fetchAll();

        if ($db) {
            foreach ($db as $item) {
                if ($item["LEARNING_ID"]) {
                    $lesId = $item["LEARNING_ID"];
                } else {
                    $lesId = $item["LESSON_ID"];
                }

                unset($item["LEARNING_ID"]);
                unset($item["LESSON_ID"]);

                $scores = LearnTestMarkTable::getList([
                    "select" => ["*"],
                    "filter" => ["TEST_ID" => $item["ID"]],
                ])->fetchAll();

                $item["SCORES"] = $scores ?: [];

                $this->arTests[$lesId][] = self::getDateFormat($item);
            }
        }
    }

    /**
     * Getting chapter/lesson questions
     *
     * @param int $lessonId
     * 
     * @return array
     */
    protected function getQuestions(int $lessonId): array
    {
        # Interrupting the processing
        if ($this->finish) {
            $this->option();
            return [];
        }
        # end

        $arQuestions = [];
        $db = LearnQuestionTable::getList([
            "select" => ["*", "CUSTOM_QUESTION_TYPE" => "CUSTOM_QUESTION.QUESTION_TYPE"],
            "filter" => ["LESSON_ID" => $lessonId]
        ])->fetchAll();

        if ($db) {
            foreach ($db as $item) {
                $item["ANSWERS"] = LearnAnswerTable::getList([
                    "select" => ["*", "FILE_ONE_ID" => "LEARN_ANSWER.FILE_ONE_ID", "FILE_TWO_ID" => "LEARN_ANSWER.FILE_TWO_ID", "DESC_INPUT" => "LEARN_ANSWER.DESC_INPUT"],
                    "filter" => ["QUESTION_ID" => $item["ID"]]
                ])->fetchAll();
                $arQuestions[] = self::getDateFormat($item);
            }
        }

        return $arQuestions;
    }

    /**
     * Creating content for a chapter/lesson
     *
     * @param string $type
     * @param array $arParams
     * @param int $counter
     * @return string
     * @throws conditon
     **/
    protected function createContent(string $type, array $arParams, int $counter): string
    {
        # Interrupting the processing
        if ($this->finish) {
            $this->option();
            return "";
        }
        # end

        $str = "<?xml version=\"1.0\" encoding=\"".$this->charset."\"?>\n";
        $str .= '<content type="' . $type . '">' . "\n";
        unset($arParams["QUESTIONS"]);

        foreach ($arParams as $key => $val) {
            $strDelayed = "";
            $k = mb_strtolower($key);

            if (!is_array($val)) {
                $str .= "<{$k}>";

                if (in_array($k, $this->arDraftFields) && $val) {
                    $str .= "<![CDATA[" . $this->replaceImages($val, $counter) . "]]>";
                } else if (in_array($k, $this->arPicture) && $val) {
                    $src = \CFile::GetPath($val);
                    $ext = GetFileExtension($src);
                    $this->arResources[$counter][] = ["DB" => $val, "SRC" => $src,  "ID" => $val . "." . $ext];
                    $str .= $val . "." . $ext;
                    $rs = \CFile::GetByID($val);

                    if ($arFileData = $rs->Fetch()) {
                        $strDelayed = "<{$k}_description>" . htmlspecialcharsbx($arFileData["DESCRIPTION"]) . "</{$k}_description>\n";
                    }
                } else if ($this->arCourse["SCORM"] === "Y" && $key === "LAUNCH" && !empty($val)) {
                    $pattern = "/(\/upload\/learning\/scorm\/)([0-9]{0,})(.)/";
                    $str .= preg_replace($pattern, '${1}#COURSE_ID#${3}', $val);
                } else {
                    $str .= htmlspecialcharsbx($val);
                }

                $str .= "</{$k}>\n";

                if ($key === "CREATED_BY") {
                    if (!array_key_exists($val, $this->arUsers)) {
                        $row = UserTable::getRow([
                            "select" => ["ID", "NAME", "LAST_NAME", "LOGIN"],
                            "filter" => ["ID" => $val]
                        ]);
                        $this->arUsers[$val] = $row;
                    }

                    if ($this->arUsers[$val]) {
                        $str .= "<{$k}_user_name>({$this->arUsers[$val]["LOGIN"]}) {$this->arUsers[$val]["NAME"]} {$this->arUsers[$val]["LAST_NAME"]}</{$k}_user_name>\n";
                    }
                }
            } else if ($key === "UF_CATEGORY" || $key === "UF_IPR_ID_ENTITY_KB") {
                if (empty($val) || ($key === "UF_IPR_ID_ENTITY_KB" && !Loader::includeModule($this->moduleLanding))) {
                    $str .= "<" . $k . "></" . $k . ">\n";
                } else {
                    if ($key === "UF_IPR_ID_ENTITY_KB") {
                        $str .= "<{$k}" . ' code="' . $val["CODE"] . '">' . $val["ID"] . "</{$k}>\n";
                    } else {
                        foreach ($val as $v) {
                            $str .= "<{$k}" . ' code="' . $this->arUserField[$key][$v]["XML_ID"] . '">' . $this->arUserField[$key][$v]["VALUE"] . "</{$k}>\n";
                        }
                    }
                }
            } else if (($key === "SCORES" || $key === "ANSWERS") && !empty($val)) {
                foreach ($val as $v) {
                    $str .= "<{$k}>" . "\n";
                    
                    foreach ($v as $c => $i) {
                        $c = mb_strtolower($c);
                        $str .= "<{$c}>";

                        if (in_array($c, $this->arPicture) && $i) {
                            $src = \CFile::GetPath($i);
                            $ext = GetFileExtension($src);
                            $this->arResources[$counter][] = ["DB" => $i, "SRC" => $src,  "ID" => $i . "." . $ext];
                            $str .= $i . "." . $ext;
                            $rs = \CFile::GetByID($i);
        
                            if ($arFileData = $rs->Fetch()) {
                                $strDelayed = "<{$c}_description>" . htmlspecialcharsbx($arFileData["DESCRIPTION"]) . "</{$c}_description>\n";
                            }
                        } else {
                            $str .= htmlspecialcharsbx($i);
                        }
                            
                        $str .= "</{$c}>\n";
                    }

                    $str .= "</{$k}>\n";
                }
            }

            $str .= $strDelayed;
        }

        $str .= "</content>";
        
        return $str;
    }

    /**
     * Checking for src
     *
     * @param string $text
     * @param int $counter
     * @return string
     * @throws conditon
     **/
    protected function replaceImages(string $text, int $counter): string
    {
        $this->replacingResId = $counter;
        return preg_replace_callback("/(<.+?src\\s*=\\s*)([\"']?)(.*?)(\\2)(.*?>)/is", array($this, "replaceImg"), $text);
    }

    /**
     * We are replacing the paths to the pictures
     *
     * @param array $matches
     * @return string
     * @throws conditon
     **/
    protected function replaceImg(array $matches): string
    {
        $src = $matches[3];

        if ($src && is_file($this->docRoot . $src)) {
            $dest = basename($src);
            $uid = RandString(5);

            $this->arResources[$this->replacingResId][] = ["SRC" => $src, "ID" => $uid . "." . $dest];
            return stripslashes($matches[1].$matches[2]."cid:resources/res" . $this->replacingResId . "/" . $uid . ".". $dest.$matches[4].$matches[5]);
        }

        return stripslashes($matches[0]);
    }


    /**
     * If there are files with content, then specify this
     *
     * @param int $counter
     * @return string
     * @throws conditon
     **/
    protected function getResourceFiles($counter): string
    {
        # Interrupting the processing
        if ($this->finish) {
            $this->option();
            return "";
        }
        # end

        $str = "";

        if (array_key_exists($counter, $this->arResources) && !empty($this->arResources[$counter])) {
            foreach ($this->arResources[$counter] as $arFile) {
                if (array_key_exists("DB", $arFile)) {
                    $str .= '<file href="dbresources/' . $arFile["ID"] . '" />' . "\n";
                } else {
                    $str .= '<file href="resources/res' . $counter . '/' . $arFile["ID"] . '" />' . "\n";
                }
            }
        }

        return $str;
    }

    /**
     * Creating/copying content in the temporary folder of the course
     *
     * @param string $tempDir
     * @return void
     * @throws conditon
     **/
    protected function createdFiles(string $tempDir): void
    {
        # Interrupting the processing
        if ($this->finish) {
            $this->stop = true;
            $this->option();
            return;
        }
        # end

        $manifest = "{$tempDir}imsmanifest.xml";
        $manifestFile = new IO\File($manifest);
        $manifestFile->putContents($this->strItems);

        if ($this->arItems) {
            foreach ($this->arItems as $fileId => $item) {
                $path = "{$tempDir}res{$fileId}.xml";
                $file = new IO\File($path);
                $file->putContents($item);
            }
        }

        if ($this->arResources) {
            $resources = new IO\Directory("{$tempDir}resources/");
            $dbresources = new IO\Directory("{$tempDir}dbresources/");

            if (!$resources->isExists()) {
                $resources->create();
            }

            if (!$dbresources->isExists()) {
                $dbresources->create();
            }

            foreach ($this->arResources as $pathId => $arResource) {
                foreach ($arResource as $resource) {
                    $original = $this->docRoot . $resource["SRC"];

                    if (array_key_exists("DB", $resource)) {
                        $dir = "{$tempDir}dbresources/res{$pathId}/";
                    } else {
                        $dir = "{$tempDir}resources/res{$pathId}/";
                    }

                    $newPath = "{$dir}{$resource["ID"]}";
                    $dir = new IO\Directory($dir);

                    if (!$dir->isExists()) {
                        $dir->create();
                    }

                    copy($original, $newPath);
                }
            }
        }
    }

    /**
     * Checking to see if it's a scorm
     * 
     * @return void
     */
    protected function checkScorm(): void
    {
        # Interrupting the processing
        if ($this->finish) {
            $this->stop = true;
            $this->option();
            return;
        }
        # end

        if ($this->arCourse["SCORM"] === "Y") {
            $tempPath = "{$this->docRoot}{$this->tempPath}scorm/";
            $originalPath = "{$this->docRoot}{$this->scormPath}{$this->id}/";
            $tempDir = new IO\Directory($tempPath);
            $contentDir = new IO\Directory($originalPath);

            if ($contentDir->isExists()) {
                if (!$tempDir->isExists()) {
                    $tempDir->create();
                }

                CopyDirFiles($originalPath, $tempPath, true, true);
            }
        }
    }


    /**
     * Get files for landing
     * 
     * @return void
     */
    protected function getContentLanding()
    {
        # Interrupting the processing
        if ($this->finish) {
            $this->stop = true;
            $this->option();
            return;
        }
        # end

        if (!Loader::includeModule($this->moduleRest)) {
            $this->percent = 10;
            $this->option();
            return;
        }

        $postfix = self::ITHIVE_CONTEXT_POSTFIX . self::ITHIVE_MANIFEST_CODE;
        $context = Helper::getInstance()->getContextUser($postfix);
        $setting = new Setting($context);
        $setting->deleteFull();
        $setting->set(Setting::MANIFEST_CODE, self::ITHIVE_MANIFEST_CODE);
        $structure = new Structure($context);
        $textError = "";
        $errorCodes = ["ERROR_EXCEPTION", "ERROR_MESSAGES", "ERROR_ACTION"];

        if ($structure->getFolder()) {
            $sections = Controller::getEntityCodeList();
            $structure->setArchiveName($this->code);

            $items = Manifest::callEventInit(
                self::ITHIVE_MANIFEST_CODE,
                [
                    "TYPE" => "EXPORT",
                    "STEP" => 0,
                    "NEXT" => false,
                    "ITEM_CODE" => $this->landingId,
                    "CONTEXT_USER" => $context
                ]
            );
            
            foreach ($items as $item) {
                if ($item["ERROR_MESSAGES"]) {
                    $textError = $item["ERROR_MESSAGES"];
                }

                if ($item["ERROR_ACTION"]) {
                    $textError .= " " . $item["ERROR_ACTION"];
                    break;
                }
            }

            if ($textError !== "") {
                $this->error = new Error($textError);
            } else {
                if ($sections && in_array(self::ITHIVE_SECTION_TYPE, $sections)) {
                    # manifest
                    $manifest = Manifest::get(self::ITHIVE_MANIFEST_CODE);

                    if (!is_null($manifest)) {
                        $manifest = [
                            "CODE" => $manifest["CODE"],
                            "VERSION" => Setting::VERSION,
                            "MANIFEST_VERSION" => $manifest["VERSION"],
                            "USES" => $manifest["USES"]
                        ];

                        $structure->saveContent(false, "manifest", $manifest);
                    }

                    # other files
                    $next = 0;
                    $step = 0;
                    $otherFiles = [];
                    
                    do {
                        $items = Controller::callEventExport(
                            self::ITHIVE_MANIFEST_CODE,
                            self::ITHIVE_SECTION_TYPE,
                            $step,
                            $next,
                            $this->landingId,
                            $context
                        );

                        $step++;

                        foreach ($items as $item) {
                            if ($this->error) {
                                break;
                            }

                            $textError = "";
                            $fileName = !is_array($item["FILE_NAME"]) ? (string) $item["FILE_NAME"] : "";

                            if ($fileName <> "") {
                                $saveResult = $structure->saveContent(self::ITHIVE_SECTION_TYPE, $fileName, $item["CONTENT"]);
                                
                                if (is_array($saveResult)) {
                                    foreach ($saveResult as $error) {
                                        $this->error = new Error($error);
                                        break;
                                    }
                                }
                            }

                            foreach ($errorCodes as $code) {
                                if ($item[$code]) {
                                    $textError .= " " . $item[$code];
                                }
                            }

                            if ($textError !== "") {
                                $this->error = new Error($textError);
                                break;
                            }
 
                            if (isset($item["FILES"]) && is_array($item["FILES"])) {
                                foreach ($item["FILES"] as $file) {
                                    if (isset($file["ID"])) {
                                        $arFile = \CFile::getFileArray((int) $file["ID"]);
                                        $otherFiles[$file["ID"]] = array_merge(["NAME" => $arFile["ORIGINAL_NAME"]], $file);
                                        $structure->saveFile($file["ID"], $file);
                                    }
                                }
                            }
        
                            $next = $item["NEXT"];
                        }
                    } while($next);
                }

                if ($otherFiles) {
                    $structure->saveContent(false, Helper::STRUCTURE_FILES_NAME, $otherFiles);
                }

                $this->percent = 10;
                $this->option();
                $this->saveContentLanding($postfix);
            }
        }
    }


    /**
     * Save files for landing
     * 
     * @param string $postfix
     * @return void
     */
    protected function saveContentLanding(string $postfix = ""): void
    {
        # Interrupting the processing
        if ($this->finish) {
            $this->stop = true;
            $this->option();
            return;
        }
        # end

        if (!Loader::includeModule($this->moduleRest)) {
            $this->percent = 30;
            $this->option();
            return;
        }

        if (!empty($postfix)) {
            $context = Helper::getInstance()->getContextUser($postfix);
            $structure = new Structure($context);
            $structure->clearContentAgent();
            $name = $structure->getArchiveName();

            if (empty($name)) {
                $name = Helper::DEFAULT_ARCHIVE_NAME;
            }

            $name .= "." . Helper::DEFAULT_ARCHIVE_FILE_EXTENSIONS;
            $files = [];
            $fileList = $structure->getFileList();
            $archiveEntryBuilder = new Zip\EntryBuilder();
            $tempDir = "{$this->docRoot}{$this->tempPath}landing/";

            if (is_array($fileList)) {
                $folderName = Helper::STRUCTURE_FILES_NAME;

                foreach ($fileList as $file) {
                    $id = (int) $file["ID"];
                    $fileArray = \CFile::getFileArray($id);

                    if ($fileArray) {
                        $entry = $archiveEntryBuilder->createFromFileArray($fileArray, $folderName . "/" . $id);
                        $newPath = "{$tempDir}{$entry->getPath()}";
                        $this->landingFiles[] = $newPath;
                        $folder = pathinfo($newPath)["dirname"];
                        $dir = new IO\Directory($folder);
                        
                        if (!$dir->isExists()) {
                            $dir->create();
                        }

                        copy($this->docRoot . $entry->getServerRelativeUrl(), $newPath);
                        $files[$id] = array_merge(["NAME" => $fileArray["ORIGINAL_NAME"]], $file);
                    }
                }
            }

            if ($files) {
                $structure->saveContent(false, Helper::STRUCTURE_FILES_NAME, $files);

                foreach ($files as $file) {
                    \CFile::Delete($file["ID"]);
                }
            }

            $smallFilesList = $structure->listSmallFile();

            if ($smallFilesList) {
                $structure->saveContent(false, Helper::STRUCTURE_SMALL_FILES_NAME, $smallFilesList);
            }

            $folderFiles = $structure->getConfigurationFileList();

            foreach ($folderFiles as $file) {
                $entry = $archiveEntryBuilder->createFromFileId((int) $file["ID"], $file["NAME"]);

                if ($entry) {
                    $newPath = "{$tempDir}{$entry->getPath()}";
                    $this->landingFiles[] = $newPath;
                    $folder = pathinfo($newPath)["dirname"];
                    $dir = new IO\Directory($folder);
                    
                    if (!$dir->isExists()) {
                        $dir->create();
                    }

                    copy($this->docRoot . $entry->getServerRelativeUrl(), $newPath);
                    \CFile::Delete($file["ID"]);
                }
            }

            $this->percent = 30;
            $this->option();
            $this->packageLanding($name);
        }
    }


    /**
     * Packing the landing page
     * 
     * @param string $name
     * @return void
     */
    protected function packageLanding(string $name): void
    {
        # Interrupting the processing
        if ($this->finish) {
            $this->stop = true;
            $this->option();
            return;
        }
        # end

        if ($this->landingFiles) {
            # Creating a zip archive
            $tempDir = "{$this->docRoot}{$this->tempPath}landing/";
            $path = "{$this->docRoot}{$this->tempPath}{$name}";
            $zip = new \ZipArchive();
            $zip->open($path, \ZIPARCHIVE::CREATE);

            foreach ($this->landingFiles as $file) {
                $newPath = str_replace($tempDir, "", $file);
                $zip->addFile($file, $newPath);
            }

            $zip->close();

            $landingDir = new IO\Directory($tempDir);
            $zipFile = new IO\File($path);

            if ($landingDir->isExists()) {
                $landingDir->delete();
                $landingDir->create();
            }

            if ($zipFile->isExists()) {
                $zipFile->rename("{$this->docRoot}{$this->tempPath}landing/{$name}");
            }
        }

        $this->percent = 50;
        $this->option();
    }


    /**
     * We pack it into the archive
     * 
     * @return void
     */
    protected function package(): void
    {
        # Interrupting the processing
        if ($this->finish) {
            $this->stop = true;
            $this->option();
            return;
        }
        # end

        $path = "{$this->docRoot}{$this->path}package{$this->id}.tar.gz";
        $file = new IO\File($path);

        if ($file->isExists()) {
            $file->delete();
        }

        $archive = new \CArchiver($path, true);
        $this->tempPath = substr($this->tempPath, 0, -1);
        $tres = $archive->add($this->docRoot . $this->tempPath, false, $this->docRoot . $this->tempPath);

        if (!$tres) {
            $textError = "Archiver error";
            $arErrors = &$archive->GetErrors();

            if (!empty($arErrors)) {
                $textError .= ":<br>";

                foreach ($arErrors as $value) {
                    $textError .= "[" . $value[0] . "] " . $value[1] . "<br>";
                }
            } else {
                $textError .= ".<br>";
            }

            $this->error = new Error($textError);
        }

        $this->processed = $this->count;
        $this->option();
    }


    /**
    * Check and save option
    *
    * @return void
    **/
    protected function option(): void
    {
        $val = Option::get(self::ITHIVE_IPR_MODULE, $this->optionName) ?: "0";

        if ($val === "stop") {
            $this->stop = true;
            $this->finish = true;
            Option::delete(self::ITHIVE_IPR_MODULE, ["name" => $this->optionName]);
            $this->deleteTmp();
        } else if ($this->finish || $this->error) {
            $status = $this->error ? "error" : "finish";
            $this->finish = true;
            Option::set(self::ITHIVE_IPR_MODULE, $this->optionName, $status);
            $this->deleteTmp();
        } else {
            if ($this->landingId && Loader::includeModule($this->moduleLanding)) {
                $this->progress = ($this->processed !== 0) ? ($this->percent + 50 / (int) $this->count * (int) $this->processed) : $this->percent;
            } else {
                if ($this->processed !== 0) {
                    $this->progress = ((int) $this->processed === (int) $this->count) ? 100 : (100 / (int) $this->count * (int) $this->processed);
                }
            }

            $this->progress = round($this->progress);

            if ($this->progress >= 100) {
                Option::set(self::ITHIVE_IPR_MODULE, $this->optionName, "finish");
                $this->finish = true;
            } else {
                Option::set(self::ITHIVE_IPR_MODULE, $this->optionName, $this->progress);
            }
        }

        if ($this->stop) {
            Option::delete(self::ITHIVE_IPR_MODULE, ["name" => $this->optionName]);
        }
    }


    /**
     * Deleting the temporary folder
     * 
     * @return void
     */
    protected function deleteTmp(): void
    {
        $tempDir = new IO\Directory("{$this->docRoot}{$this->tempPath}");

        if ($tempDir->isExists()) {
            $tempDir->delete();
        }

        $this->percent = 100;
        $this->finish = true;
    }
}
