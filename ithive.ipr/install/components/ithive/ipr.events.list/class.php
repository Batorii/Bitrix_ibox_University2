<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Calendar\Internals\SectionTable;
use Bitrix\Main\ArgumentException;
use Bitrix\Main\Loader;
use Bitrix\Main\LoaderException;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Grid\Options as GridOptions;
use Bitrix\Main\ObjectPropertyException;
use Bitrix\Main\SystemException;
use Bitrix\Main\UI\PageNavigation;
use Bitrix\Main\Type\DateTime;
use Bitrix\Main\Config\Option;
use Bitrix\Iblock\Iblock;
use Bitrix\Main\Engine\CurrentUser;
use IPR\Helpers\User;
use IPR\Helpers\Url;

/**
 * @global CMain $APPLICATION
 */

Loc::loadMessages(__FILE__);

class IprEventsListsComponent extends \CBitrixComponent
{
    public $sort;
    public $filter;
    public $gridOptions;
    public $columns;
    public $iblockTemplatesId;
    public $userId;
    protected $nav;
    protected $moduleOptions;
    protected $filterData;
    protected $navParams;

    /**
     * Execute component
     *
     * @return void
     * @throws ArgumentException
     * @throws ObjectPropertyException
     * @throws SystemException
     * @throws LoaderException
     */
    public function executeComponent()
    {
        $this->userId = CurrentUser::get()->getId();

        if (!Loader::includeModule("iblock") || !Loader::includeModule("ithive.ipr") || !$this->userId) {
            return;
        }

        $this->initialization();
        $this->getGridFilter();
        $this->checkGridFilterData();
        $this->getGridColumns();
        $this->arResult["NAV_OBJECT"] = $this->nav;
        $this->arResult["COLUMNS"] = $this->columns;
        $this->arResult["GRID_ROWS"] = $this->processingQueryResults();

        $this->includeComponentTemplate();
    }

    /**
     * Prepare data, set properties
     *
     * @throws LoaderException
     */
    public function initialization()
    {
        $this->moduleOptions = Option::getForModule("ithive.ipr");
        $this->gridOptions = new GridOptions("events_list");
        $this->sort = $this->gridOptions->GetSorting(["sort" => ["ID" => "DESC"], "vars" => ["by" => "by", "order" => "order"]]);
        $this->navParams = $this->gridOptions->GetNavParams();
        $this->nav = new PageNavigation("events_list");
        $this->nav->allowAllRecords(true)->setPageSize($this->navParams["nPageSize"])->initFromUri();
        $this->filter = [
            "ACTIVE" => "Y"
        ];
        $this->columns = [];
        $this->iblockTemplatesId = $this->arParams["IBLOCK_ID"];
    }

    /**
     * Prepare and add filter
     *
     * @return void
     * @throws ArgumentException
     */
    public function getGridFilter()
    {
        $filterOption = new \Bitrix\Main\UI\Filter\Options("events_list");
        $this->filterData = $filterOption->getFilter();
    }

    /**
     * Process filter
     *
     * @return void
     */
    public function checkGridFilterData()
    {
        foreach ($this->filterData as $key => $value) {
            if (!empty($value)) {
                switch ($key) {
                    case "NAME":
                    case "FIND":
                        if ($key === "FIND") {
                            $key = "NAME";
                        }
                        $this->filter["%{$key}"] = $value;
                        break;
                    case "PLACE":
                        $calendars = self::getCalendarList();
                        foreach ($calendars as $calkey => $calendar) {
                            if (strpos($calendar, $value) !== false) {
                                $foundKeys[] = $calkey;
                            }
                        }
                        $this->filter["%{$key}.VALUE"] = $foundKeys;
                        break;
                    case "REQUIRED":
                    case "RECOMMENDED":
                    case "HOST":
                        $this->filter["{$key}.VALUE"] = $value;
                        break;
                    case "DURATION_from":
                        $key = str_replace("_from", "", $key);
                        $this->filter[">={$key}.VALUE"] = $value;
                        break;
                    case "DURATION_to":
                        $key = str_replace("_to", "", $key);
                        $this->filter["<={$key}.VALUE"] = $value;
                        break;
                    case "TIMESTAMP_X_from":
                    case "DATE_CREATE_from":
                        $key = str_replace("_from", "", $key);
                        $this->filter[">={$key}"] = $value;
                        break;
                    case "TIMESTAMP_X_to":
                    case "DATE_CREATE_to":
                        $key = str_replace("_to", "", $key);
                        $this->filter["<={$key}"] = $value;
                        break;
                    case "CREATED_BY":
                    case "MODIFIED_BY":
                        $value = str_replace("U", "", $value);
                        $this->filter["={$key}"] = $value;
                        break;
                    default:
                        break;
                }
            }
        }
    }

    /**
     * Get template list (data for grid)
     *
     * @return mixed
     */
    public function getEvents()
    {
        if (!$this->moduleOptions["ipr_iblock_competenties"] || !$this->moduleOptions["ipr_iblock_activity"]) {
            return;
        }

        $select = [
            "IBLOCK_ID",
            "ID",
            "NAME",
            "DURATION",
            "CREATED_BY",
            "DATE_CREATE",
            "HOST",
            "TIMESTAMP_X",
            "MODIFIED_BY",
            "DETAIL_TEXT",
            "PLACE",
            "LINK_EVENT",
        ];

        $entity = Iblock::wakeUp($this->moduleOptions["ipr_iblock_activity"])->getEntityDataClass();
        $res = $entity::getList(
            [
                "select" => $select,
                "filter" => $this->filter,
                "count_total" => true,
                "offset" => $this->nav->getOffset(),
                "limit" => $this->nav->getLimit(),
                "order" => $this->sort["sort"]
            ]
        );
        $this->nav->setRecordCount($res->getCount());
        return $res;
    }


    /**
     * Get all calendar in bitrix
     *
     * @return array
     */
    public function getCalendarList(): array
    {
        if (!Loader::includeModule("calendar")) {
            return [];
        }

        $arSections = [];
        $dbSections = SectionTable::getList([
            "select" => [
                "ID",
                "NAME",
            ],
            "filter" => [
                "CAL_TYPE" => "location",
            ],
            "cache" => [
                "ttl" => 360,
            ],
        ]);

        while ($item = $dbSections->fetch()) {
            $arSections["calendar_" . $item["ID"]] = $item["NAME"];
        }

        return $arSections ?: [];
    }

    /**
     * Get grid columns
     *
     * @return void
     */
    public function getGridColumns()
    {
        $this->columns[] = ["id" => "NAME", "sort" => "NAME", "name" => Loc::getMessage("IPR_EVENTS_LIST_COLUMN_NAME"), "default" => true];
        $this->columns[] = ["id" => "EVENT_DATE", "name" => Loc::getMessage("IPR_EVENTS_LIST_COLUMN_EVENT_DATE"), "default" => true];
        $this->columns[] = ["id" => "DURATION", "sort" => "DURATION.VALUE", "name" => Loc::getMessage("IPR_EVENTS_LIST_COLUMN_DURATION"), "default" => true];
        $this->columns[] = ["id" => "IMPORTANT_FOR", "name" => Loc::getMessage("IPR_EVENTS_LIST_COLUMN_IMPORTANT_FOR"), "default" => true];
        $this->columns[] = ["id" => "RECOMMEND_FOR", "name" => Loc::getMessage("IPR_EVENTS_LIST_COLUMN_RECOMMEND_FOR"), "default" => true];
        $this->columns[] = ["id" => "HOST", "sort" => "HOST.VALUE", "name" => Loc::getMessage("IPR_EVENTS_LIST_COLUMN_ORGANIZER"), "default" => true];
        $this->columns[] = ["id" => "PLACE", "sort" => "PLACE.VALUE", "name" => Loc::getMessage("IPR_EVENTS_LIST_COLUMN_PLACE"), "default" => true];
        $this->columns[] = ["id" => "DETAIL_TEXT", "sort" => "DETAIL_TEXT", "name" => Loc::getMessage("IPR_EVENTS_LIST_COLUMN_DETAIL_TEXT"), "default" => false];
        $this->columns[] = ["id" => "DATE_CREATE", "sort" => "DATE_CREATE", "name" => Loc::getMessage("IPR_EVENTS_LIST_COLUMN_DATE_CREATE"), "default" => false];
        $this->columns[] = ["id" => "CREATED_BY", "sort" => "CREATED_BY", "name" => Loc::getMessage("IPR_EVENTS_LIST_COLUMN_CREATED_BY"), "default" => false];
        $this->columns[] = ["id" => "TIMESTAMP_X", "sort" => "TIMESTAMP_X", "name" => Loc::getMessage("IPR_EVENTS_LIST_COLUMN_TIMESTAMP_X"), "default" => false];
        $this->columns[] = ["id" => "MODIFIED_BY", "sort" => "MODIFIED_BY", "name" => Loc::getMessage("IPR_EVENTS_LIST_COLUMN_MODIFIED_BY"), "default" => false];
    }


    /**
     * Process data before send to grid
     *
     * @return array
     * @throws ArgumentException
     * @throws ObjectPropertyException
     * @throws SystemException
     */
    public function processingQueryResults(): array
    {
        $result = $this->getEvents();
        $calendarList = $this->getCalendarList();
        $list = [];
        $currentDate = new DateTime();
        $dateTimeFormat = DateTime::getFormat();
        $dateTimeFormat = str_replace([":SS", ":ss", ":s"], ["", "", ""], $dateTimeFormat);

        if (gettype($result) == "object") {
            $arUsersId = [];
            $arUsersData = [];

            while ($row = $result->fetchObject()) {
                $actions = [];
                $arResultEvents = [];
                $detailUrl = Url::eventsDetail($row->Get('ID'));
                $currentElementSliderUrl = '<a class="ipr-events-show" href="' . $detailUrl . '" >#TEXT#</a>';

                if (User::canAddEventsElements($this->userId)) {
                    $actions[] = [
                        "text" => Loc::getMessage("IPR_EVENTS_LIST_OPEN"),
                        "onclick" => "BX.SidePanel.Instance.open('{$detailUrl}', {cacheable: false, width: 725});"

                    ];
                }

                if (User::canEditEventsElements($this->userId)) {
                    $editUrl = Url::eventsEdit($row->Get('ID'));
                    $actions[] =
                        [
                            "text" => Loc::getMessage("IPR_EVENTS_LIST_EDIT"),
                            "onclick" => "BX.SidePanel.Instance.open('{$editUrl}', {cacheable: false, width: 1570});"
                        ];
                }

                if (User::canDeleteEventsElements($this->userId)) {
                    $deleteUrl = Url::eventsRemove($row->Get('ID'));
                    $actions[] =
                        [
                            "text" => Loc::getMessage("IPR_EVENTS_LIST_DELETE"),
                            "onclick" => "BX.SidePanel.Instance.open('{$deleteUrl}', {cacheable: false, width: 725});"
                        ];
                }

                if (!empty($row->Get("CREATED_BY"))) {
                    $arUsersId[$row->Get("CREATED_BY")] = $row->Get("CREATED_BY");
                }

                if (!empty($row->Get("MODIFIED_BY"))) {
                    $arUsersId[$row->Get("MODIFIED_BY")] = $row->Get("MODIFIED_BY");
                }

                if (!empty($row->Get("HOST")->get("VALUE"))) {
                    $arUsersId[$row->Get("HOST")->get("VALUE")] = $row->Get("HOST")->get("VALUE");
                }

                $resCompValues = CIBlockElement::GetProperty($row->Get("IBLOCK_ID"), $row->Get("ID"), [], ["=CODE" => ["REQUIRED", "RECOMMENDED"]]);

                $competentImportantIds = [];
                $competentRecommendIds = [];
                while ($value = $resCompValues->fetch()) {
                    if ($value["CODE"] == "REQUIRED" && $value["VALUE"]) {
                        $competentImportantIds[] = $value["VALUE"];
                    } elseif ($value["CODE"] == "RECOMMENDED" && $value["VALUE"]) {
                        $competentRecommendIds[] = $value["VALUE"];
                    }
                }

                ob_start();
                global $APPLICATION;
                $APPLICATION->IncludeComponent("ithive:ipr.competencies.view", "", [
                    "COMPETENCY_IDS" => $competentImportantIds,
                ]);
                $competentImportantHtml = ob_get_contents();
                ob_end_clean();

                ob_start();
                global $APPLICATION;
                $APPLICATION->IncludeComponent("ithive:ipr.competencies.view", "", [
                    "COMPETENCY_IDS" => $competentRecommendIds,
                ]);
                $competentRecommendHtml = ob_get_contents();
                ob_end_clean();

                $calendarInfoValue = $row->Get("PLACE")->get("VALUE");
                if (str_contains($calendarInfoValue, "calendar_")) {
                    $calendarInfoValue = $calendarList[$calendarInfoValue];
                }

                $arEventIds = explode("|", $row->Get("LINK_EVENT")->getValue());
                $arEventIds = array_filter($arEventIds);
                $eventsHtml = "";

                if (!empty($arEventIds)) {
                    // Sort DESC
                    $arEvents = CCalendarEvent::GetList(array(
                        "arFilter" => ["ID" => $arEventIds, "ACTIVE" => "Y", "DELETED" => "N"]
                    ));

                    $currentIndex = 0;
                    foreach ($arEvents as $arEvent) {
                        $arResultEvents[$arEvent["ID"]] = $arEvent;
                    }
                    krsort($arResultEvents);
                    foreach ($arResultEvents as $arEvent) {
                        if ($currentIndex >= 5) {
                            continue;
                        }

                        $validateDate = new Datetime($arEvent["DATE_FROM"]);
                        $url = Url::eventsCalendarOpen([
                            "#ID#" => $arEvent["ID"],
                            "#DATE#" => date("d.m.Y", strtotime($arEvent["DATE_FROM"])),
                        ]);
                        $eventsHtml .= '<a class="ipr-events-link ' . ($validateDate < $currentDate ? "ipr-events-link-gray" : "") . '" data-event-id="' . $arEvent["ID"] . '" data-event-from="' . date("d.m.Y", strtotime($arEvent["DATE_FROM"])) . '" href="' . $url . '">' . date($dateTimeFormat, strtotime($arEvent["DATE_FROM"])) . '</a><br>';

                        $currentIndex++;
                    }
                    if (count($arResultEvents) > 5) {
                        $eventsHtml .= str_replace("#TEXT#", Loc::getMessage("IPR_EVENTS_LIST_MORE"), $currentElementSliderUrl) . "<br>";
                    }
                }

                $parser = new \CTextParser();
                $description = $parser->clearAllTags($row->Get("DETAIL_TEXT"));
                $description = $parser->convertText($description);

                $rowData = [
                    "data" => [
                        "ID" => $row->Get("ID"),
                        "NAME" => str_replace("#TEXT#", $row->Get("NAME"), $currentElementSliderUrl),
                        "CREATED_BY" => $row->Get("CREATED_BY"),
                        "DURATION" => $row->Get("DURATION")->getValue() ?: "",
                        "IMPORTANT_FOR" => $competentImportantIds,
                        "RECOMMEND_FOR" => $competentRecommendIds,
                        "DATE_CREATE" => $row->Get("DATE_CREATE"),
                        "TIMESTAMP_X" => $row->Get("TIMESTAMP_X"),
                        "MODIFIED_BY" => $row->Get("MODIFIED_BY"),
                        "DETAIL_TEXT" => $description,
                        "HOST" => $row->Get("HOST")->get("VALUE"),
                        "EVENT_DATE" => $eventsHtml,
                        "PLACE" => $calendarInfoValue,
                    ],
                    "columns" => [
                        "IMPORTANT_FOR" => $competentImportantHtml,
                        "RECOMMEND_FOR" => $competentRecommendHtml,
                    ],
                    "actions" => $actions,
                    "default_action" => [
                        "title" => Loc::getMessage("IPR_EVENTS_LIST_OPEN"),
                        "onclick" => "BX.SidePanel.Instance.open('{$detailUrl}', {cacheable: false, width: 725});"
                    ],
                ];
                $list[] = $rowData;
            }

            if (!empty($arUsersId)) {
                $users = User::getUserFormated($arUsersId);

                if ($users) {
                    foreach ($users as $id => $user) {
                        $arUsersData[$id] = "<a href='/company/personal/user/{$id}/'>" . $user . "</a>";
                    }
                }
            }

            foreach ($list as $key => $data) {
                foreach ($data as $dataKey => $row) {
                    if ($dataKey !== "data") {
                        continue;
                    }
                    $list[$key]["data"]["CREATED_BY"] = $arUsersData[$row["CREATED_BY"]];
                    $list[$key]["data"]["MODIFIED_BY"] = $arUsersData[$row["MODIFIED_BY"]];
                    $list[$key]["data"]["HOST"] = $arUsersData[$row["HOST"]];
                }
            }
        }

        return $list;
    }
}