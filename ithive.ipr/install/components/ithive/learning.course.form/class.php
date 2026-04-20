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

use \Bitrix\Main;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Config\Option;
use Bitrix\Main\Engine\Contract\Controllerable;
use Bitrix\Iblock\ElementTable;
use Bitrix\Main\ErrorCollection;
use Bitrix\Main\Loader;
use Bitrix\Main\ErrorableImplementation;
use Bitrix\Main\Errorable;
use Bitrix\Main\Error;
use IPR\API\Course\Course;
use Bitrix\Landing\Internals\SiteTable;
use \Bitrix\Landing\Landing;
use \Bitrix\Main\EventManager;
use \Bitrix\Landing\Manager;
use \Bitrix\Landing\Hook;
use \Bitrix\Landing\Site;
use \Bitrix\Main\ORM\Data\DataManager;
use Bitrix\Main\Entity\AddResult;
use \Bitrix\Landing\Domain;

Loc::loadMessages(__FILE__);


/**
 * Class LearningCourseFormComponent
 */
class LearningCourseFormComponent extends \CBitrixComponent implements Controllerable, Errorable
{
    use ErrorableImplementation;

    /**
     * Scope knowledge.
     */
    const SCOPE_CODE_COURSE = 'COURSE';

    /**
     * @var bool
     */
    protected $isModuleLoaded = false;

    /**
     * @var int
     */
    protected $domainId = 0;
    /**
     * @var int
     */
    protected $siteId = 0;
    /**
     * @var string
     */
    protected $domainName = 'ithive.ipr.learning';
    /**
     * @var string[]
     */
    protected $arUserSelecteFileds = [
        "UF_CATEGORY",
        "UF_IPR_DIVISION_EXT",
        "UF_ITHIVE_POSITIONS_GROUPS_EXT",
    ];

    /**
     * @return array
     */
    public function configureActions()
    {
        return [
            'saveCourse' => [
                'prefilters' => [],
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

        $this->isModuleLoaded = Loader::includeModule('learning') && Loader::includeModule('ithive.ipr');

        $this->errorCollection = new ErrorCollection();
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
        if (!$this->isModuleLoaded) {
            $this->errorCollection[] = new Error(Loc::getMessage('LEARNING_MODULE_NOT_INSTALLED'));
        }

        global $APPLICATION;

        $APPLICATION->SetTitle(Loc::getMessage("TITLE_NEW"));

        $this->arResult["COURSE"]["ID"] = (is_set($this->arParams["ID"]) ? (int)$this->arParams["ID"] : 0);

        if($this->arResult["COURSE"]["ID"] > 0) {
            $this->getData();
            $APPLICATION->SetTitle(Loc::getMessage("TITLE_EDIT"));
        }

        $this->getUserFields();
        self::checkManageRights();
        $this->includeComponentTemplate();
    }

    /**
     * @return void
     */
    public function checkManageRights()
    {
        global $USER;
        $this->arResult['CAN_EDIT'] = false;
        $oAccess = CLearnAccess::GetInstance($USER->GetID());
        $this->arResult['CAN_EDIT'] = $oAccess->IsBaseAccess(CLearnAccess::OP_LESSON_MANAGE_RIGHTS);

    }
    /**
     * @param $DATA
     */
    public function saveCourseAction($fields)
    {
        global $USER, $DB;
        $request = \Bitrix\Main\Application::getInstance()->getContext()->getRequest()->getPostList()->toArray();
        $COURSE_ID = (is_set($request["fields"]["ID"]) ? (int)$request["fields"]["ID"] : 0);
        $date = new \Bitrix\Main\Type\DateTime;

        $DB->StartTransaction();

        $arFields = $request["fields"];
        $arFields["ACTIVE"] = "Y";
        $arFields["DETAIL_TEXT_TYPE"] = "text";
        $arFields["PREVIEW_TEXT_TYPE"] = "text";
        $arFields["UF_IPR_DATE_CREATE"] = $date;
        $arFields["SITE_ID"] = [SITE_ID];

        unset($arFields["hidden_focus"]);
        unset($arFields["LESSON_RIGHTS"]);
        unset($arFields["LESSON_RIGHTS_marker"]);
        unset($arFields["SEF_URL_DETAIL_COURSE"]);

        $arFields["PREVIEW_PICTURE"] = CIBlock::makeFileArray($arFields['PREVIEW_PICTURE'], (($arFields['PREVIEW_PICTURE_del'] === "Y")?true:false));
        unset($arFields["PREVIEW_PICTURE_del"]);

        if (empty($arFields["NAME"])) {
            $this->errorCollection[] = new Error(Loc::getMessage("LEARNING_NAME_ERROR"));
        }

        if (!empty($arFields["UF_ITHIVE_IPR_COURSE_TIME"])) {
            $arFields["UF_ITHIVE_IPR_COURSE_TIME"] = number_format($arFields["UF_ITHIVE_IPR_COURSE_TIME"], 2, '.', '');
        }

        $course = new CCourse;
        $oAccess = CLearnAccess::GetInstance($USER->GetID());

        //region save
        if ($COURSE_ID > 0) {
            $linkedLessonId = CCourse::CourseGetLinkedLesson($COURSE_ID);
            if ($linkedLessonId !== false) {
                $res = $course->Update($COURSE_ID, $arFields);
            }
        } else {
            $COURSE_ID = $course->Add($arFields);
            if (
                $COURSE_ID > 0 &&
                Option::get("ithive.ipr", "use_knowledge_base_for_course") === "Y" &&
                Loader::includeModule('landing')){
                $this->addLandingCourseSite($arFields);
                if ($this->siteId > 0) {
                    $course->Update($COURSE_ID, ["UF_IPR_ID_ENTITY_KB"=>$this->siteId]);
                }
            }
        }
        //endregion

        //region set permission
        try {
            // Work with permissions
            if (isset($request["fields"]['LESSON_RIGHTS_marker'])
                && ($COURSE_ID > 0)
            ) {
                $linkedLessonId = CCourse::CourseGetLinkedLesson($COURSE_ID);
                if (($linkedLessonId !== false)) {
                    // Process permissions
                    $arPostedRights = array();
                    if (is_array($request["fields"]['LESSON_RIGHTS']))
                        $arPostedRights = $request["fields"]['LESSON_RIGHTS'];

                    $arAccessSymbols = array();
                    $arTaskIds = array();
                    foreach ($arPostedRights as $key => $arData) {
                        if (isset($arData['GROUP_CODE']))
                            $arAccessSymbols[] = $arData['GROUP_CODE'];
                        elseif (isset($arData['TASK_ID']))
                            $arTaskIds[] = $arData['TASK_ID'];
                    }

                    if (count($arAccessSymbols) !== count($arTaskIds))
                        throw new LearnException('', LearnException::EXC_ERR_ALL_LOGIC | LearnException::EXC_ERR_ALL_GIVEUP);

                    $arPermPairs = array();

                    if (
                        is_array($arAccessSymbols)
                        && is_array($arTaskIds)
                        && (($cntAccessSymbols = count($arAccessSymbols)) > 0)
                        && ($cntAccessSymbols === count($arTaskIds))
                    ) {
                        $arPermPairs = array_combine($arAccessSymbols, $arTaskIds);
                    }

                    // Save permissions
                    $oAccess->SetLessonsPermissions(array($linkedLessonId => $arPermPairs));
                }
            }
        } catch (Exception $e) {
            $res = false;
        }
        //endregion

        if ($COURSE_ID > 0) {
            $DB->Commit();
            return str_replace('#COURSE_ID#',$COURSE_ID, $request["fields"]["SEF_URL_DETAIL_COURSE"]);
        } else {
            $DB->Rollback();
        }
    }

    /**
     * @return void
     */
    protected function addLandingCourseDomain()
    {
        if ($this->domainId === 0) {
            // add new domain
            $resDomain = Domain::add(array(
                'ACTIVE' => 'Y',
                'DOMAIN' => $this->domainName
            ));
            $this->domainId = $resDomain->getId();

        }
    }

    /**
     * @param $arFields
     * @return void
     * @throws Main\ArgumentException
     * @throws Main\DB\SqlQueryException
     * @throws Main\SystemException
     */
    protected function addLandingCourseSite($arFields)
    {
        \Bitrix\Landing\Site\Type::clearScope();

        \Bitrix\Landing\Site\Type::setScope(
            self::SCOPE_CODE_COURSE
        );

        $uid = Manager::getUserId();
        $uid = $uid ? $uid : 1;
        $date = new \Bitrix\Main\Type\DateTime;
        $entity = \Bitrix\Main\ORM\Entity::getInstance('\Bitrix\Landing\Internals\SiteTable');
        $result = new AddResult();

        $arFileds = [
            'ACTIVE' => 'Y',
            'DELETED' => 'N',
            'SPECIAL' => 'N',
            'VERSION' => 3,
            'LANDING_ID_404' => 0,
            'TITLE' => $arFields["NAME"],
            'XML_ID' => $arFields["NAME"] . "|empty-multipage",
            'TYPE' => self::SCOPE_CODE_COURSE,
            'TPL_ID' => 1,
            'LANDING_ID_INDEX' => 0,
            'CREATED_BY_ID' => $uid,
            'MODIFIED_BY_ID' => $uid,
            'DATE_CREATE' => $date,
            'DATE_MODIFY' => $date,
            'LANG' => 'ru',
            'TPL_CODE' => 'empty-multipage',
            'DOMAIN_ID' => $this->domainId
        ];

        //region add b_landing_domain
        if (!$this->checkDomain()) {
            $this->addLandingCourseDomain();
        }
        //endregion

        // generate CODE from TITLE, if CODE is empty (in create)
        $arFileds['CODE'] = \CUtil::translit(
            (array_key_exists('TITLE', $arFileds) && trim($arFileds['TITLE']))
                ? $arFileds['TITLE'] : 'site',
            LANGUAGE_ID
        );

        // only digits is disallowed
        if (preg_match('/^[\d]+$/', $arFileds['CODE'])) {
            $arFileds['CODE'] = 'site' . $arFileds['CODE'];
        }

        $unique = self::checkUniqueInDomain(
            '/' .  mb_substr($arFileds['CODE'], 0, 253) . '/',
            0,
            $this->domainId
        );

        if (!$arFileds['CODE'] || !$unique) {
            $arFileds['CODE'] = $arFileds['CODE'] . "_" . randString(12);

        }
        $arFileds['CODE'] = mb_substr($arFileds['CODE'], 0, 253);
        $arFileds['CODE'] = '/' . $arFileds['CODE'] . '/';

        try {
            // use save modifiers
            $fieldsToDb = $arFileds;

            foreach ($fieldsToDb as $fieldName => $value) {
                $field = $entity->getField($fieldName);
                $fieldsToDb[$fieldName] = $field->modifyValueBeforeSave($value, $arFileds);
            }

            // save data
            $connection = $entity->getConnection();
            $tableName = $entity->getDBTableName();
            $identity = $entity->getAutoIncrement();

            $dataReplacedColumn = static::replaceFieldName($fieldsToDb, $entity);

            $this->siteId = $connection->add($tableName, $dataReplacedColumn, $identity);
        } catch (\Exception $e) {
            // check result to avoid warning
            $result->isSuccess();

            throw $e;
        }

        if ($this->domainId && $this->siteId > 0) {
            SiteTable::update($this->siteId, array(
                'DOMAIN_ID' => $this->domainId
            ));
        }

    }

    /**
     * Check CODE domain.
     * @param string $code Domain code.
     */
    protected function checkDomain()
    {
        $res = Domain::getList(array(
            'select' => array(
                'ID'
            ),
            'filter' => array(
                'DOMAIN' => $this->domainName
            )
        ));
        if ($domain = $res->fetch()) {
            $this->domainId = $domain['ID'];
        }
    }

    /**
     * Check CODE unique in site group.
     * @param string $code Site code.
     * @param int $domainId Domain id.
     * @return boolean
     */
    protected static function checkUniqueInDomain($code, $domainId)
    {
        $res = SiteTable::getList(array(
            'select' => array(
                'ID'
            ),
            'filter' => array(
                'DOMAIN_ID' => $domainId,
                '=CODE' => $code,
                '=DELETED' => ['Y', 'N'],
                'CHECK_PERMISSIONS' => 'N'
            )
        ));
        return $res->fetch() ? false : true;
    }

    /**
     * @param array $data
     *
     * @return array
     * @throws Main\ArgumentException
     * @throws Main\SystemException
     */
    protected static function replaceFieldName($data = array(), $entity)
    {
        $newData = [];

        foreach ($data as $fieldName => $value) {
            $newData[$entity->getField($fieldName)->getColumnName()] = $value;
        }

        return $newData;
    }

    /**
     * @return void
     */
    protected function getData()
    {
        $rsCourse = CCourse::GetList(
            Array(),
            Array(
                "ID" => $this->arResult["COURSE"]["ID"],
                "ACTIVE" => "Y",
                "ACTIVE_DATE" => "Y",
                "SITE_ID" => LANG,
                "CHECK_PERMISSIONS" => 'N'
            )
        );

        if (!$this->arResult["COURSE"] = $rsCourse->GetNext())
        {
            $this->errorCollection[] = new Error(Loc::getMessage('COURSE_NOT_FOUND'));
            return;
        }

        //region clear html tags
        $this->arResult["COURSE"]["SHOW_NOTICE"] = [
            "PREVIEW_TEXT" => false,
            "DETAIL_TEXT" => false
        ];
        if($this->arResult["COURSE"]["~PREVIEW_TEXT"]){
            $this->arResult["COURSE"]["PREVIEW_TEXT"] = $this->arResult["COURSE"]["~PREVIEW_TEXT"];
        }
        if($this->arResult["COURSE"]["PREVIEW_TEXT"] && $this->arResult["COURSE"]["PREVIEW_TEXT"] !== 'text'){
            $description = $this->getClearText($this->arResult["COURSE"]["PREVIEW_TEXT"]);
            similar_text($this->arResult["COURSE"]["PREVIEW_TEXT"], $description, $perc);
            if ((int)$perc < 99.5) {
                $this->arResult["COURSE"]["SHOW_NOTICE"]["PREVIEW_TEXT"] = true;
                $this->arResult["COURSE"]["PREVIEW_TEXT"] = $description;
            }
        }
        if($this->arResult["COURSE"]["~DETAIL_TEXT"]){
            $this->arResult["COURSE"]["DETAIL_TEXT"] = $this->arResult["COURSE"]["~DETAIL_TEXT"];
        }
        if($this->arResult["COURSE"]["DETAIL_TEXT"] && $this->arResult["COURSE"]["DETAIL_TEXT_TYPE"] !== 'text'){
            $description = $this->getClearText($this->arResult["COURSE"]["DETAIL_TEXT"]);
            similar_text($this->arResult["COURSE"]["DETAIL_TEXT"], $description, $perc);
            if ((int)$perc < 99.5) {
                $this->arResult["COURSE"]["SHOW_NOTICE"]["DETAIL_TEXT"] = true;
                $this->arResult["COURSE"]["DETAIL_TEXT"] = $description;
            }
        }
        //endregion
    }

    /**
     * @param string $body
     * @return string
     */
    protected function getClearText(string $body): string
    {

        $innerBody = trim(preg_replace('/(.*?<body[^>]*>)(.*?)(<\/body>.*)/is', '$2', $body));
        $body = $innerBody ?: $body;

        // modify links to text version
        $body = preg_replace_callback(
            "%<a[^>]*?href=(['\"])(?<href>[^\1]*?)(?1)[^>]*?>(?<text>.*?)<\/a>%ims",
            function ($matches) {
                $href = $matches['href'];
                $text = trim($matches['text']);
                if (!$href) {
                    return $matches[0];
                }
                $text = strip_tags($text);
                return ($text ? "$text:" : '') . "\n$href\n";
            },
            $body
        );

        // change <br> to new line
        $body = preg_replace('/\<br(\s*)?\/?\>/i', "\n", $body);

        $body = preg_replace('|(<style[^>]*>)(.*?)(<\/style>)|isU', '', $body);
        $body = preg_replace('|(<script[^>]*>)(.*?)(<\/script>)|isU', '', $body);

        // remove tags
        $body = strip_tags($body);

        // format text to the left side
        $lines = [];
        foreach (explode("\n", trim($body)) as $line) {
            $lines[] = trim($line);
        }

        // remove redundant new lines
        $body = preg_replace("/[\\n]{2,}/", "\n\n", implode("\n", $lines));

        // remove redundant spaces
        $body = preg_replace("/[ \\t]{2,}/", "  ", $body);


        // decode html-entities
        return html_entity_decode($body);
    }

    /**
     * @return void
     * @throws Main\ArgumentException
     * @throws Main\ObjectPropertyException
     * @throws Main\SystemException
     */
    function getUserFields()
    {
        global $USER_FIELD_MANAGER;

        $this->arResult["USER_FIELDS"] = $USER_FIELD_MANAGER->GetUserFields("LEARNING_LESSONS", (($this->arResult["COURSE"]["LESSON_ID"]) ? $this->arResult["COURSE"]["LESSON_ID"] : 0), LANGUAGE_ID);

        foreach ($this->arUserSelecteFileds as $userFieldCode) {
            if ($this->arResult["USER_FIELDS"][$userFieldCode]) {

                switch ($this->arResult["USER_FIELDS"][$userFieldCode]["USER_TYPE_ID"]):
                    case "iblock_element":
                        $res = ElementTable::getList([
                            'select' => [
                                'ID',
                                'NAME',
                                'WF_PARENT_ELEMENT_ID'
                            ],
                            'filter' => [
                                'IBLOCK_ID' => $this->arResult["USER_FIELDS"][$userFieldCode]["SETTINGS"]["IBLOCK_ID"],
                                'ACTIVE' => 'Y',
                            ]
                        ]);
                        while ($row = $res->fetch()) {
                            if (isset($row['WF_PARENT_ELEMENT_ID'])) {
                                $this->arResult['DATA'][$this->arResult["USER_FIELDS"][$userFieldCode]["FIELD_NAME"]]['HIDE_FIELDS'][$row['ID']] = $row['NAME'];
                            } else {
                                $this->arResult['DATA'][$this->arResult["USER_FIELDS"][$userFieldCode]["FIELD_NAME"]]['SHOW_FIELDS'][$row['ID']] = $row['NAME'];
                            }
                        }
                        break;
                    case "enumeration":
                        $dbValues = \CUserFieldEnum::GetList([], ['USER_FIELD_ID' => $this->arResult["USER_FIELDS"][$userFieldCode]['ID']]);
                        while ($field = $dbValues->fetch()) {
                            $this->arResult['DATA'][$this->arResult["USER_FIELDS"][$userFieldCode]["FIELD_NAME"]][$field['ID']] = $field['VALUE'];
                        }
                        break;
                endswitch;
            }
        }

    }
}

?>
