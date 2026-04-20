<?php

use Bitrix\Main\ArgumentException;
use Bitrix\Main\Loader;
use Bitrix\Main\LoaderException;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Grid\Options as GridOptions;
use Bitrix\Main\ObjectPropertyException;
use Bitrix\Main\SystemException;
use Bitrix\Main\UI\PageNavigation;
use Bitrix\Main\Config\Option;
use Bitrix\Iblock\Iblock;
use Bitrix\Main\Engine\CurrentUser;
use Bitrix\Iblock\Component\Tools;
use IPR\Helpers\User;
use IPR\Helpers\Url;

/**
 * @global CMain $APPLICATION
 */

Loc::loadMessages(__FILE__);

class IprEventsOffersComponent extends \CBitrixComponent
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
    protected $customFilter;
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

        if (!User::canEditEventsElements($this->userId)) {
            Tools::process404("", true, true, true, false);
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
        $this->gridOptions = new GridOptions("events_list_offers");
        $this->sort = $this->gridOptions->GetSorting(["sort" => ["ID" => "DESC"], "vars" => ["by" => "by", "order" => "order"]]);
        $this->navParams = $this->gridOptions->GetNavParams();
        $this->nav = new PageNavigation("events_list_offers");
        $this->nav->allowAllRecords(true)->setPageSize($this->navParams["nPageSize"])->initFromUri();
        $this->filter = [
            "ACTIVE" => "N"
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
        $filterOption = new \Bitrix\Main\UI\Filter\Options("events_list_offers");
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
                    case "DETAIL_TEXT":
                        if ($key === "FIND") {
                            $key = "NAME";
                        }
                        $this->filter["%{$key}"] = $value;
                        break;
                    case "LINK":
                        $this->filter["%{$key}.VALUE"] = $value;
                        break;
                    case "PRICE_from":
                        $key = str_replace("_from", "", $key);
                        $this->customFilter["MIN"] = $value;
                        break;
                    case "PRICE_to":
                        $key = str_replace("_to", "", $key);
                        $this->customFilter["MAX"] = $value;
                        break;
                    case "SECTIONS":
                        $this->filter["{$key}.ID"] = $value;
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
                        $this->filter["{$key}"] = $value;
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
            "CREATED_BY",
            "DATE_CREATE",
            "TIMESTAMP_X",
            "MODIFIED_BY",
            "DETAIL_TEXT",
            "LINK",
            "PRICE",
            "SECTIONS"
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
     * Get grid columns
     *
     * @return void
     */
    public function getGridColumns()
    {
        $this->columns[] = ["id" => "NAME", "sort" => "NAME", "name" => Loc::getMessage("IPR_EVENTS_OFFERS_COLUMN_NAME"), "default" => true];
        $this->columns[] = ["id" => "DETAIL_TEXT", "sort" => "DETAIL_TEXT", "name" => Loc::getMessage("IPR_EVENTS_OFFERS_COLUMN_DETAIL_TEXT"), "default" => false];
        $this->columns[] = ["id" => "LINK", "sort" => "LINK.VALUE", "name" => Loc::getMessage("IPR_EVENTS_OFFERS_COLUMN_LINK"), "default" => true];
        $this->columns[] = ["id" => "PRICE", "name" => Loc::getMessage("IPR_EVENTS_OFFERS_COLUMN_PRICE"), "default" => true];
        $this->columns[] = ["id" => "CATEGORY", "sort" => "SECTIONS.NAME", "name" => Loc::getMessage("IPR_EVENTS_OFFERS_COLUMN_CATEGORY"), "default" => true];
        $this->columns[] = ["id" => "DATE_CREATE", "sort" => "DATE_CREATE", "name" => Loc::getMessage("IPR_EVENTS_OFFERS_COLUMN_DATE_CREATE"), "default" => true];
        $this->columns[] = ["id" => "CREATED_BY", "sort" => "CREATED_BY", "name" => Loc::getMessage("IPR_EVENTS_OFFERS_COLUMN_CREATED_BY"), "default" => true];
        $this->columns[] = ["id" => "TIMESTAMP_X", "sort" => "TIMESTAMP_X", "name" => Loc::getMessage("IPR_EVENTS_OFFERS_COLUMN_DATE_MODIFIED"), "default" => false];
        $this->columns[] = ["id" => "MODIFIED_BY", "sort" => "NAME", "name" => Loc::getMessage("IPR_EVENTS_OFFERS_COLUMN_MODIFIED_BY"), "default" => false];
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
        $list = [];

        if (gettype($result) == "object") {
            $arUsersId = [];
            $arUsersData = [];
            $count = (int) $result->getCount();

            while ($row = $result->fetchObject()) {
                if ($this->customFilter) {
                    $min = array_key_exists("MIN", $this->customFilter) ? $this->customFilter["MIN"] : false;
                    $max = array_key_exists("MAX", $this->customFilter) ? $this->customFilter["MAX"] : false;
                    $price = (int) $row->Get("PRICE")->get("VALUE");

                    if ($min && $max) {
                        if ($price < (int) $min || $price > (int) $max) {
                            $count--;
                            continue;
                        }
                    } else {
                        if (
                            ($min && $price < (int) $min) || 
                            ($max && $price > (int) $max)
                        ) {
                            $count--;
                            continue;
                        }
                    }
                }

                $actions = [];
                $detailUrl = Url::eventsOffersDetail($row->Get('ID'));
                $currentElementSliderUrl = '<a class="ipr-events-show" href="' . $detailUrl . '">#TEXT#</a>';

                if (User::canAddEventsElements($this->userId)) {
                    $actions[] = [
                        "text" => Loc::getMessage("IPR_EVENTS_OFFERS_OPEN"),
                        "onclick" => "BX.SidePanel.Instance.open('{$detailUrl}', {cacheable: false, width: 725});"
                        
                    ];
                }

                if (User::canEditEventsElements($this->userId)) {
                    $editUrl = Url::eventsOffersEdit($row->Get('ID'));
                    $actions[] =
                        [
                            "text" => Loc::getMessage("IPR_EVENTS_OFFERS_EDIT"),
                            "onclick" => "BX.SidePanel.Instance.open('{$editUrl}', {cacheable: false, width: 1570});"
                        ];
                }

                if (User::canDeleteEventsElements($this->userId)) {
                    $deleteUrl = Url::eventsOffersRemove($row->Get('ID'));
                    $actions[] =
                        [
                            "text" => Loc::getMessage("IPR_EVENTS_OFFERS_DELETE"),
                            "onclick" => "BX.SidePanel.Instance.open('{$deleteUrl}', {cacheable: false, width: 725});"
                        ];
                }

                if (!empty($row->Get("CREATED_BY"))) {
                    $arUsersId[$row->Get("CREATED_BY")] = $row->Get("CREATED_BY");
                }

                if (!empty($row->Get("MODIFIED_BY"))) {
                    $arUsersId[$row->Get("MODIFIED_BY")] = $row->Get("MODIFIED_BY");
                }

                $parser = new \CTextParser();
                $description = $parser->clearAllTags($row->Get("DETAIL_TEXT"));
                $description = $parser->convertText($description);
                $sectionName = "";

                if ($row->getSections()) {
                    foreach ($row->getSections()->getAll() as $section) {
                        $sectionName = $section->getName();
                        break;
                    }
                }

                $rowData = [
                    "data" => [
                        "ID" => $row->Get("ID"),
                        "NAME" => str_replace("#TEXT#", $row->Get("NAME"), $currentElementSliderUrl),
                        "DETAIL_TEXT" => $description,
                        "LINK" => $row->Get("LINK")->get("VALUE"),
                        "PRICE" => $row->Get("PRICE")->get("VALUE"),
                        "CATEGORY" => $sectionName,
                        "DATE_CREATE" => $row->Get("DATE_CREATE"),
                        "CREATED_BY" => $row->Get("CREATED_BY"),
                        "TIMESTAMP_X" => $row->Get("TIMESTAMP_X"),
                        "MODIFIED_BY" => $row->Get("MODIFIED_BY"),
                    ],
                    "actions" => $actions,
                    "default_action" => [
                        "title" => Loc::getMessage("IPR_EVENTS_OFFERS_OPEN"),
                        "onclick" => "BX.SidePanel.Instance.open('{$detailUrl}', {cacheable: false, width: 725});"
                    ],
                ];
                $list[] = $rowData;
            }

            $this->nav->setRecordCount($count);

            $this->customFilter = [];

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