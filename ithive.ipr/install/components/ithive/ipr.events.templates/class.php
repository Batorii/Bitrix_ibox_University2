<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Calendar\Internals\SectionTable;
use Bitrix\Calendar\Internals\EventTable;
use Bitrix\Calendar\Rooms;
use Bitrix\Iblock\Iblock;
use Bitrix\Iblock\ORM\PropertyValue;
use Bitrix\Iblock\PropertyIndex\Manager;
use Bitrix\Iblock\PropertyTable;
use Bitrix\Iblock\PropertyEnumerationTable;
use Bitrix\Iblock\Model\Section;
use Bitrix\Main\Config\Option;
use Bitrix\Main\Engine\Contract\Controllerable;
use Bitrix\Main\Engine\CurrentUser;
use Bitrix\Main\Error;
use Bitrix\Main\ErrorCollection;
use Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\ORM\Fields\Relations\Reference;
use Bitrix\Main\ORM\Query\Join;
use Bitrix\Main\Type\Date;
use Bitrix\Main\Type\DateTime;
use Bitrix\Main\UserTable;
use Bitrix\Main\UserGroupTable;
use Bitrix\UI\Buttons;
use Bitrix\UI\Toolbar\Facade\Toolbar;
use IPR\Action;
use IPR\Helpers\Url;
use IPR\Helpers\User;
use Bitrix\Main\ORM\Fields\ExpressionField;

/**
 * @global CMain $APPLICATION
 */

Loc::loadMessages(__FILE__);

class IprEventsTemplatesComponent extends CBitrixComponent implements Controllerable
{
    protected ErrorCollection $errors;
    protected array $arModules = ["ithive.ipr", "iblock", "calendar", "socialnetwork"];
    protected array $requiredOptionList = [
        "ithive.ipr" => [
            "ipr_iblock_activity",
            "ipr_iblock_competenties",
            "ipr_iblock_ipr"
        ]
    ];
    protected array $moduleOptions;

    /**
     * Class Constructor
     *
     * @param  CBitrixComponent $component
     * @return void
     **/
    public function __construct($component = null)
    {
        if ($this->processErrors()) {
            parent::__construct($component);
        }
    }

    /**
     * @return array
     */
    public function configureActions(): array
    {
        return [
            "remove" => [
                "prefilters" => [],
            ],
            "removeEvent" => [
                "prefilters" => [],
            ],
            "edit" => [
                "prefilters" => [],
            ],
            "entries" => [
                "prefilters" => [],
            ],
            "addEvent" => [
                "prefilters" => [],
            ]
        ];
    }

    /**
     * Check and process errors before component execution
     *
     * @return bool
     * @throws ArgumentNullException
     * @throws LoaderException
     */
    protected function processErrors(): bool
    {
        $this->errors = new ErrorCollection();

        // Check modules
        foreach ($this->arModules as $moduleId) {
            if (!Loader::includeModule($moduleId)) {
                $this->errors->setError(new Error(Loc::getMessage("IPR_EVENTS_TEMPLATES_NOT_MODULE", ["#MODULE_TITLE#" => $moduleId])));
            }
        }

        // Check options
        foreach ($this->requiredOptionList as $moduleId => $requiredModuleOptionList) {
            $moduleOptionList = Option::getForModule($moduleId);

            foreach ($moduleOptionList as $optionTitle => $optionValue) {
                if (in_array($optionTitle, $this->requiredOptionList[$moduleId]) && empty($optionValue)) {
                    $this->errors->setError(
                        new Error(
                            Loc::getMessage(
                                "IPR_EVENTS_TEMPLATES_NOT_OPTIONS",
                                [
                                    "#OPTION_TITLE#" => $optionTitle,
                                    "#MODULE_TITLE#" => $moduleId
                                ]
                            )
                        )
                    );
                }
            }
        }

        // Check errors
        if (!$this->errors->isEmpty()) {
            foreach ($this->errors as $error) {
                ShowError($error->getMessage());
            }

            return false;
        } else {
            return true;
        }
    }

    /**
     * Processing incoming parameters
     * 
     * @return bool
     **/
    protected function prepareParams(): bool
    {
        Toolbar::deleteFavoriteStar();

        $this->arResult["TYPE"] = $this->arParams["TYPE"] ?: "edit";
        $userId = CurrentUser::get()->getId();
        $this->arResult["EVENT_ID"] = $this->arParams["ID"] ?: 0;
        $this->arResult["ACCESS"] = [
            "VIEW" => User::canAddEventsElements($userId),
            "EDIT" => User::canEditEventsElements($userId),
            "DEL" => User::canDeleteEventsElements($userId)
        ];

        $isAccess = false;
        $isParams = false;

        switch ($this->arResult["TYPE"]) {
            case "edit":
                if (
                    (int) $this->arResult["EVENT_ID"] === 0 &&
                    array_key_exists("OFFER", $this->arParams) && $this->arParams["OFFER"]
                ) {
                    $isAccess = $this->arResult["ACCESS"]["VIEW"];
                } else {
                    $isAccess = $this->arResult["ACCESS"]["EDIT"];
                }
                break;
            case "calendar":
                $isAccess = $this->arResult["ACCESS"]["EDIT"];
                break;
            case "remove":
                $isAccess = $this->arResult["ACCESS"]["DEL"];
                break;
            default:
                $isAccess = $this->arResult["ACCESS"]["VIEW"];
                break;
        }

        if (!$isAccess) {
            ShowError(Loc::getMessage("IPR_EVENTS_TEMPLATES_NOT_ACCESS"));
            return $isAccess;
        }

        $this->moduleOptions = Option::getForModule($this->arModules[0]);
        $this->arResult["IBLOCK_ID"] = $this->moduleOptions["ipr_iblock_activity"];

        switch ($this->arResult["TYPE"]) {
            case "detail":
            case "edit":
            case "remove":
            case "calendar":
                $functionName = "get" . mb_strtoupper($this->arResult["TYPE"]);

                if (method_exists($this, $functionName)) {
                    $isParams = $this->$functionName();
                }
                break;
            default:
                break;
        }

        if (!$isParams) {
            ShowError(Loc::getMessage("IPR_EVENTS_TEMPLATES_NOT_ELEMENT"));
            return $isParams;
        }

        return true;
    }

    /**
     * Getting information for the detail and remove slider
     * For the detail/remove template
     *
     * @param bool $isButton
     * @return bool
     **/
    protected function getDetail($isButton = true): bool
    {
        if ((int) $this->arResult["EVENT_ID"] <= 0) {
            return false;
        }

        $arSelect = [
            "ID",
            "NAME",
            "ACTIVE",
            "CREATED_BY",
            "DETAIL_TEXT",
            "LINK_EVENT_VALUE" => "LINK_EVENT.VALUE",
            "DURATION_VALUE" => "DURATION.VALUE",
            "REMIND_VALUE" => "REMIND.VALUE",
            "REQUIRED_VALUE" => "REQUIRED.VALUE",
            "RECOMMENDED_VALUE" => "RECOMMENDED.VALUE",
            "PLACE_VALUE" => "PLACE.VALUE",
            "HOST_VALUE" => "HOST.VALUE",
            "PRICE_VALUE" => "PRICE.VALUE",
            "LINK_VALUE" => "LINK.VALUE",
            "SECTION_ID" => "SECTIONS.ID",
        ];
        $entity = Iblock::wakeUp($this->arResult["IBLOCK_ID"])->getEntityDataClass();

        if (!$entity) {
            return false;
        }

        $res = $entity::getList(
            [
                "select" => $arSelect,
                "filter" => ["ID" => $this->arResult["EVENT_ID"]]
            ]
        )->fetchAll();
        
        $this->arResult["ELEMENT"] = [
            "ID" => $this->arResult["EVENT_ID"],
            "NAME" => "",
            "ACTIVE" => "",
            "CREATED_BY" => [
                "ID" => 0,
                "NAME" => ""
            ],
            "DETAIL_TEXT" => "",
            "LINK_EVENT" => [],
            "DURATION" => 0,
            "REMIND" => [],
            "REQUIRED" => [],
            "RECOMMENDED" => [],
            "PLACE" => [
                "ID" => 0,
                "NAME" => ""
            ],
            "HOST" => [
                "ID" => 0,
                "NAME" => ""
            ],
            "PRICE" => 0,
            "LINK" => "",
            "SECTION_ID" => 0
        ];
        $arUserIds = [];

        if ($res) {
            foreach ($res as $k => $item) {
                if ($k === 0) {
                    $this->arResult["ELEMENT"]["NAME"] = $item["NAME"];
                    $this->arResult["ELEMENT"]["ACTIVE"] = $item["ACTIVE"];
                    $this->arResult["ELEMENT"]["DURATION"] = (int) $item["DURATION_VALUE"];
                    $this->arResult["ELEMENT"]["CREATED_BY"]["ID"] = (int) $item["CREATED_BY"];
                    $this->arResult["ELEMENT"]["PRICE"] = (int) $item["PRICE_VALUE"];
                    $this->arResult["ELEMENT"]["LINK"] = $item["LINK_VALUE"];
                    $this->arResult["ELEMENT"]["SECTION_ID"] = (int) $item["SECTION_ID"];
                    $arUserIds[] = $item["CREATED_BY"];

                    $parser = new \CTextParser();
                    $description = $parser->clearAllTags($item["DETAIL_TEXT"]);
                    $this->arResult["ELEMENT"]["DETAIL_TEXT"] = $parser->convertText($description);

                    if (!empty($item["HOST_VALUE"])) {
                        $arUserIds[] = (int) $item["HOST_VALUE"];
                        $this->arResult["ELEMENT"]["HOST"]["ID"] = (int) $item["HOST_VALUE"];
                    }

                    $this->arResult["ELEMENT"]["PLACE"] = $this->getPlace($item["PLACE_VALUE"]);
                    $this->getEvents($item["LINK_EVENT_VALUE"]);
                }

                $this->arResult["ELEMENT"]["REMIND"][] = (int) $item["REMIND_VALUE"];

                if (!empty($item["REQUIRED_VALUE"])) {
                    $this->arResult["ELEMENT"]["REQUIRED"][] = (int) $item["REQUIRED_VALUE"];
                }

                if (!empty($item["RECOMMENDED_VALUE"])) {
                    $this->arResult["ELEMENT"]["RECOMMENDED"][] = (int) $item["RECOMMENDED_VALUE"];
                }
            }

            $this->arResult["ELEMENT"]["REMIND"] = $this->arResult["ELEMENT"]["REMIND"] ? array_unique($this->arResult["ELEMENT"]["REMIND"]) : [];

            if ($this->arResult["ELEMENT"]["REQUIRED"]) {
                $this->arResult["ELEMENT"]["REQUIRED"] = array_unique($this->arResult["ELEMENT"]["REQUIRED"]);
            }

            if ($this->arResult["ELEMENT"]["RECOMMENDED"]) {
                $this->arResult["ELEMENT"]["RECOMMENDED"] = array_unique($this->arResult["ELEMENT"]["RECOMMENDED"]);
            }

            if ($arUserIds) {
                $arUserIds = array_unique($arUserIds);
                $users = User::getUserFormated($arUserIds);

                if ($users) {
                    foreach ($users as $id => $user) {
                        if ((int) $id === (int) $this->arResult["ELEMENT"]["CREATED_BY"]["ID"]) {
                            $this->arResult["ELEMENT"]["CREATED_BY"]["NAME"] = $user;
                        }

                        if ((int) $id === (int) $this->arResult["ELEMENT"]["HOST"]["ID"]) {
                            $this->arResult["ELEMENT"]["HOST"]["NAME"] = $user;
                        }
                    }
                }
            }

            if ($isButton) {
                $arButtons = [];

                if ($this->arResult["ACCESS"]["EDIT"]) {
                    $editUrl = Url::eventsEdit($this->arResult["EVENT_ID"]);
                    $arButtons[] = [
                        "text" => Loc::getMessage("IPR_EVENTS_TEMPLATES_BTN_EDIT"),
                        "onclick" => new Buttons\JsCode("this.popupWindow.close(); BX.SidePanel.Instance.open('{$editUrl}', {cacheable: false, width: 1570});"),
                    ];
                }

                if ($this->arResult["ACCESS"]["DEL"]) {
                    $deleteUrl = Url::eventsRemove($this->arResult["EVENT_ID"]);
                    $arButtons[] = [
                        "text" => Loc::getMessage("IPR_EVENTS_TEMPLATES_BTN_DELETE"),
                        "onclick" => new Buttons\JsCode("BX.SidePanel.Instance.getTopSlider().close(); BX.SidePanel.Instance.open('{$deleteUrl}', {cacheable: false, width: 725});"),
                    ];
                }

                if ($arButtons) {
                    $arButton = new Buttons\Button([
                        "color" => Buttons\Color::LIGHT_BORDER,
                        "icon" => Buttons\Icon::SETTING,
                        "dropdown" => false,
                        "menu" => [
                            "id" => "ipr_event_view_toolbar",
                            "items" => $arButtons,
                            "autoHide" => true,
                            "closeByEsc" => true,
                        ]
                    ]);
                    $this->createToolbar($arButton);
                }
            }

            return true;
        }

        return false;
    }

    /**
     * Getting information for the remove slider
     * For the remove template
     *
     * @return bool
     **/
    protected function getRemove(): bool
    {
        if ($this->getDetail(false)) {
            $this->arResult["IPR"] = [];

            if (
                $this->moduleOptions["ipr_iblock_actions_in_ipr"] &&
                $this->moduleOptions["ipr_iblock_competenties_in_ipr"] &&
                $this->moduleOptions["ipr_iblock_ipr"]
            ) {
                $entityActions = Iblock::wakeUp($this->moduleOptions["ipr_iblock_actions_in_ipr"])->getEntityDataClass();
                $entityComp = Iblock::wakeUp($this->moduleOptions["ipr_iblock_competenties_in_ipr"])->getEntityDataClass();
                $entityIpr = Iblock::wakeUp($this->moduleOptions["ipr_iblock_ipr"])->getEntityDataClass();

                if (!$entityActions || !$entityComp || !$entityIpr) {
                    return false;
                }

                $dbIpr = $entityActions::getList([
                    "select" => [
                        "ID", "COMP_VALUE" => "COMP.VALUE",
                        "IPR_ID" => "IPR_COMP.IPR.VALUE",
                        "IPR_NAME" => "IPR.NAME",
                        "USER_ID" => "IPR.SOTRUDNIK.VALUE",
                        "USER_PHOTO" => "USER.PERSONAL_PHOTO",
                        "USER_POSITION" => "USER.WORK_POSITION",
                        "IPR_STATUS" => "IPR.STATUS.ITEM.XML_ID",
                        "IPR_STATUS_NAME" => "IPR.STATUS.ITEM.VALUE",
                    ],
                    "order" => ["IPR.DATE_CREATE" => "DESC"],
                    "filter" => [
                            "ACT_ID.VALUE" =>  $this->arResult["EVENT_ID"],
                            "IPR.ACTIVE" => "Y",
                            "!USER_ID" => false
                    ],
                    "runtime" => [
                        new Reference("IPR_COMP", $entityComp, Join::on("this.COMP_VALUE", "ref.ID")),
                        new Reference("IPR", $entityIpr, Join::on("this.IPR_ID", "ref.ID")),
                        new ExpressionField(
                            "USER_ID_INT",
                            "CAST(%s AS INTEGER)",
                            ["IPR.SOTRUDNIK.VALUE"]
                        ),
                        new Reference("USER", UserTable::class, Join::on("this.USER_ID_INT", "ref.ID")),
                    ]
                ])->fetchAll();

                if ($dbIpr) {
                    $arIpr = [];
                    $arUserIds = [];

                    foreach ($dbIpr as $ipr) {
                        $userPhoto = [];

                        if (!empty($ipr["USER_PHOTO"])) {
                            if (!str_starts_with($ipr["USER_PHOTO"], "http")) {
                                $userPhoto = \CFile::ResizeImageGet(
                                    $ipr["USER_PHOTO"],
                                    ["width" => 100, "height" => 100],
                                    BX_RESIZE_IMAGE_EXACT,
                                    true
                                );
                            } else {
                                $userPhoto["src"] = $ipr["USER_PHOTO"];
                            }
                        }

                        $arIpr[$ipr["IPR_ID"]] = [
                            "NAME" => $ipr["IPR_NAME"],
                            "STATUS" => [
                                "XML" => $ipr["IPR_STATUS"],
                                "NAME" => $ipr["IPR_STATUS_NAME"]
                            ],
                            "DETAIL_URL" => Url::iprDetail([
                                "#ID#" => $ipr["IPR_ID"],
                                "#USER_ID#" => $ipr["USER_ID"],
                            ]),
                            "USER" => [
                                "ID" => $ipr["USER_ID"],
                                "PHOTO" => $userPhoto ? $userPhoto["src"] : "",
                                "POSITION" => $ipr["USER_POSITION"],
                                "URL" => Url::userDetail($ipr["USER_ID"])
                            ],
                        ];
                        $arUserIds[] = $ipr["USER_ID"];
                    }

                    $arIpr = array_slice($arIpr, 0, 5);

                    if ($arUserIds) {
                        $arUser = User::getUserFormated($arUserIds);

                        foreach ($arIpr as $ipr) {
                            if (array_key_exists($ipr["USER"]["ID"], $arUser)) {
                                $ipr["USER"]["NAME"] = $arUser[$ipr["USER"]["ID"]];
                                $this->arResult["IPR"][] = $ipr;
                            }
                        }
                    }
                }
            }

            return true;
        }

        return false;
    }

    /**
     * Getting information for the edit slider
     * For the edit template
     *
     * @return bool
     **/
    protected function getEdit(): bool
    {
        if ($this->arResult["EVENT_ID"] > 0) {
            $this->getDetail(false);
        }

        $this->arResult["CALENDAR_URL"] = Url::eventsCalendarAdd();

        $this->getRemind();
        $this->getSections();
        $this->getRooms();

        return true;
    }

    /**
     * Getting information for the calendar slider
     * For the calendar template
     *
     * @return bool
     **/
    protected function getCalendar(): bool
    {
        $this->arResult["CALENDAR_URL"] = Url::eventsCalendarAdd();
        $this->arResult["SECTION_ID"] = (int) $this->arParams["SECTION_ID"];
        $this->arResult["EVENT_ID"] = (int) $this->arParams["EVENT_ID"];
        $this->arResult["DATA"] = $this->arParams["DATA"];
        $this->arResult["STEP"] = 1;

        if ($this->arResult["SECTION_ID"]) {
            $this->arResult["STEP"] = 2;
            $parser = new \CTextParser();

            if (empty($this->arResult["DATA"]["NAME"])) {
                $arSelect = [
                    "ID",
                    "NAME",
                    "DETAIL_TEXT",
                    "DURATION_VALUE" => "DURATION.VALUE",
                    "REMIND_VALUE" => "REMIND.VALUE",
                    "PLACE_VALUE" => "PLACE.VALUE",
                    "HOST_VALUE" => "HOST.VALUE",
                ];
                $entity = Iblock::wakeUp($this->arResult["IBLOCK_ID"])->getEntityDataClass();

                if (!$entity) {
                    return false;
                }

                $res = $entity::getList(
                    [
                        "select" => $arSelect,
                        "filter" => ["ID" => $this->arResult["EVENT_ID"]]
                    ]
                )->fetchAll();

                if ($res) {
                    foreach ($res as $key => $item) {
                        if ($key === 0) {
                            $this->arResult["DATA"]["NAME"] = $item["NAME"];
                            $this->arResult["DATA"]["DURATION"] = (int) $item["DURATION_VALUE"];
                            $this->arResult["DATA"]["PLACE"] = $this->getPlace($item["PLACE_VALUE"]);
                            $this->arResult["DATA"]["HOST"]["ID"] = (int) $item["HOST_VALUE"];
                            
                            $description = $parser->clearAllTags($item["DETAIL_TEXT"]);
                            $this->arResult["DATA"]["DESCRIPTION"] = $parser->convertText($description);
                        }

                        $this->arResult["DATA"]["REMIND"][] = (int) $item["REMIND_VALUE"];
                    }
                }
            } else {
                $description = $parser->clearAllTags($this->arResult["DATA"]["DESCRIPTION"]);
                $this->arResult["DATA"]["DESCRIPTION"] = $parser->convertText($description);
                $this->arResult["DATA"]["NAME"] = htmlspecialcharsEx($this->arResult["DATA"]["NAME"]);
            }

            if (!$this->arResult["DATA"]["HOST"]["ID"]) {
                $this->arResult["DATA"]["HOST"]["ID"] = CurrentUser::get()->getId();
            }

            $this->getRemind("DATA");
            $this->getRooms();

            $result = $this->getCheckDate();
            $this->arResult["DATA"]["DURATION"] = $this->arResult["DATA"]["DURATION"] ?: 60;

            if (!$this->arResult["DATA"]["DATE"]) {
                $this->arResult["DATA"]["DATE"] = $result["DATE"];
                $this->arResult["DATA"]["TIME_START"] = $result["TIME_START"];
                $timeEnd = (new DateTime($result["DATE"] . " " . $result["TIME_START"]))->add("{$this->arResult["DATA"]["DURATION"]} minutes");
                $this->arResult["DATA"]["TIME_END"] = $timeEnd->format("H:i");
            }

            $dateFrom = $this->arResult["DATA"]["DATE"] . " " . $this->arResult["DATA"]["TIME_START"];
            $dateTo = $this->arResult["DATA"]["DATE"] . " " . $this->arResult["DATA"]["TIME_END"];

            if (strtotime($dateFrom) > strtotime($dateTo)) {
                $this->arResult["DATA"]["TIME_END"] = "00:00";
                $dateTo = $this->arResult["DATA"]["DATE"] . " 00:00";
            }

            $dateTimeFormat = DateTime::getFormat();
            $dateTimeFormat = str_replace([":SS", ":ss", ":s"], ["", "", ""], $dateTimeFormat);

            if (strtotime($dateFrom) <= strtotime($this->arResult["DATA"]["DATE"] . " " . $result["WORK_START"])) {
                if ((new DateTime($dateFrom))->format("H") === "00") {
                    $workStart = 0;
                } else {
                    $workStart = (new DateTime($dateFrom))->add("-1 hour")->format("H");
                }
            } else {
                $workStart = (new DateTime($this->arResult["DATA"]["DATE"] . " " . $result["WORK_START"]))->format("H");
            }

            if ((new DateTime($dateTo))->format("H") === "00") {
                $workEnd = 24;
            } elseif (strtotime($dateTo) >= strtotime($this->arResult["DATA"]["DATE"] . " " . $result["WORK_END"])) {
                $workEnd = (int) (new DateTime($dateTo))->format("H");
            } else {
                $workEnd = (int) (new DateTime($this->arResult["DATA"]["DATE"] . " " . $result["WORK_END"]))->format("H");
            }

            if ((int) substr($workStart, 0, 1) === 0) {
                $workStart = (int) substr($workStart, 1, 2);
            }

            $resEntries = $this->entriesAction([
                "USER_ID" => (int) $this->arResult["DATA"]["HOST"]["ID"],
                "PLACE_ID" => (int) $this->arResult["DATA"]["PLACE"]["ID"],
                "PLACE_NAME" => $this->arResult["DATA"]["PLACE"]["NAME"] ?: "",
                "DATETIME_START" => $dateFrom,
                "DATETIME_END" => $dateTo
            ]);
            $this->arResult["DATA"]["HOST"]["NAME"] = $resEntries["ENTRIES"][0]["name"];
            $this->arResult["DATA"]["HOST"]["PHOTO"] = $resEntries["ENTRIES"][0]["avatar"];
            $this->arResult["PLANNER"] = [
                "CONFIG" => [
                    "scaleDateFrom" => (new DateTime($dateFrom))->add("-1 week")->format($dateTimeFormat),
                    "scaleDateTo" => (new DateTime($dateTo))->add("3 months")->format($dateTimeFormat),
                    "workTime" => [$workStart, $workEnd],
                ],
                "PARAMS" => [
                    "show" => true,
                    "focusSelector" => true,
                    "selector" => [
                        "from" => $dateFrom,
                        "to" => $dateTo,
                        "fullDay" => false,
                        "animation" => false,
                        "updateScaleLimits" => true,
                    ],
                    "data" => [
                        "entries" => $resEntries["ENTRIES"],
                        "accessibility" => $resEntries["ACCESSIBILITY"]
                    ]
                ]
            ];
        } else {
            $this->getSections();
            $this->getElements();
        }

        return true;
    }

    /**
     * We receive information about the venue
     * 
     * @param string $place
     * @return array
     */
    protected function getPlace($place = ""): array
    {
        $result = [
            "ID" => 0,
            "NAME" => $place
        ];

        if (!empty($place) && str_contains($place, "calendar_")) {
            $id = str_replace("calendar_", "", $place);
            $dbPlace = SectionTable::getRow([
                "select" => ["ID", "NAME"],
                "filter" => ["ID" => (int) $id],
                "cache" => ["ttl" => 3600],
            ]);

            if ($dbPlace) {
                $result = [
                    "ID" => $id,
                    "NAME" => $dbPlace["NAME"]
                ];
            }
        }

        return $result;
    }

    /**
     * Creating a list of events
     *
     * @param string $links
     * @return void
     **/
    protected function getEvents(?string $links = ""): void
    {
        if ($links && !empty($links)) {
            $currentDate = (new DateTime())->toUserTime();
            $dateTimeFormat = DateTime::getFormat();
            $dateTimeFormat = str_replace([":SS", ":ss", ":s"], ["", "", ""], $dateTimeFormat);
            $arEventIds = explode("|", $links);
            $arEventIds = array_filter($arEventIds);

            if (!empty($arEventIds)) {
                // Order / Sorting: ID => DESC
                $arEvents = CCalendarEvent::GetList(["arFilter" => ["ID" => $arEventIds, "ACTIVE" => "Y", "DELETED" => "N"]]);

                foreach ($arEvents as $arEvent) {
                    $validateDate = new Datetime($arEvent["DATE_FROM"]);
                    $this->arResult["ELEMENT"]["LINK_EVENT"][$arEvent["ID"]] = [
                        "DATE_FROM" => date($dateTimeFormat, strtotime($arEvent["DATE_FROM"])),
                        "DATE_FROM_LINK" => date("d.m.Y", strtotime($arEvent["DATE_FROM"])),
                        "FUTURE" => ($validateDate > $currentDate),
                        "URL" => Url::eventsCalendarOpen([
                            "#ID#" => $arEvent["ID"],
                            "#DATE#" => date("d.m.Y", strtotime($arEvent["DATE_FROM"])),
                        ])
                    ];
                }

                krsort($this->arResult["ELEMENT"]["LINK_EVENT"]);
            }

            if ($this->arResult["ELEMENT"]["LINK_EVENT"] && $this->arResult["TYPE"] !== "edit") {
                $this->arResult["ELEMENT"]["LINK_EVENT"] = array_chunk($this->arResult["ELEMENT"]["LINK_EVENT"], 20, true);
            }
        }
    }

    /**
     * Creating a toolbar
     *
     * @param Buttons\Button $arButton
     * @return void
     **/
    protected function createToolbar(Buttons\Button $arButton): void
    {        
        if ($arButton) {
            Toolbar::addButton($arButton);
        }
    }

    /**
     * We get the values of the "Reminders" property
     * For the edit / calendar template
     * 
     * @param string $code (ELEMENT || DATA)
     * @return void
     */
    protected function getRemind($code = "ELEMENT"): void
    {
        $this->arResult["REMIND_LIST"] = [];

        $remind = PropertyTable::getRow([
            "select" => ["ID"],
            "filter" => ["IBLOCK_ID" => $this->moduleOptions["ipr_iblock_activity"], "CODE" => "REMIND"]
        ]);

        if ($remind && $remind["ID"]) {
            $dbRemind = PropertyEnumerationTable::getList([
                "select" => ["*"],
                "filter" => ["PROPERTY_ID" => $remind["ID"]]
            ])->fetchAll();

            if ($dbRemind) {
                foreach ($dbRemind as $rem) {
                    $remind = [
                        "id" => $rem["ID"],
                        "sort" => $rem["SORT"],
                        "xml" => $rem["XML_ID"],
                        "entityId" => "remind",
                        "tabs" => ["remind"],
                        "title" => Loc::getMessage("IPR_EVENTS_TEMPLATES_REMIND", ["#TIME#" => $rem["VALUE"]])
                    ];
                    
                    $this->arResult["REMIND_LIST"][] = $remind;

                    if (
                        $this->arResult[$code] && $this->arResult[$code]["REMIND"] &&
                        in_array((int) $rem["ID"], $this->arResult[$code]["REMIND"])
                    ) {
                        $this->arResult["REMIND_SELECTED"][] = $remind;
                    }
                }
            }
        }
    }

    /**
     * We get the values of the "Sections/Categories"
     * For the edit/calendar template
     * 
     * @return void
     */
    protected function getSections(): void
    {
        $this->arResult["SECTIONS"] = [];
        $entity = Section::compileEntityByIblock($this->moduleOptions["ipr_iblock_activity"]);

        if ($entity) {
            $dbSections = $entity::getList([
                "select" => ["ID", "NAME", "UF_CALENDAR_ID", "UF_CALENDAR_TYPE"],
                "filter" => ["ACTIVE" => "Y"]
            ])->fetchAll();

            if ($dbSections) {
                $keys = array_column($dbSections, "ID");
                $this->arResult["SECTIONS"] = array_combine($keys, $dbSections);
            }
        }
    }

    /**
     * We get the values of the "Sections/Categories"
     * For the calendar template
     * 
     * @return void
     */
    protected function getElements(): void
    {
        $this->arResult["ELEMENTS"] = [];
        $entity = Iblock::wakeUp($this->arResult["IBLOCK_ID"])->getEntityDataClass();
        $arSelect = [
            "ID",
            "NAME",
            "ACTIVE",
            "SECTION_ID" => "SECTIONS.ID",
        ];

        if ($entity) {
            $dbElements = $entity::getList(
                [
                    "select" => $arSelect,
                    "filter" => ["ACTIVE" => "Y"]
                ]
            )->fetchAll();

            if ($dbElements) {
                foreach ($dbElements as $elem) {
                    $this->arResult["ELEMENTS"][$elem["SECTION_ID"]][] = [
                        "ID" => $elem["ID"],
                        "NAME" => $elem["NAME"],
                    ];
                }
            }
        }
    }

    /**
     * We receive negotiation documents
     * For the edit / calendar template
     * 
     * @return void
     */
    protected function getRooms(): void
    {
        $this->arResult["ROOMS"] = Rooms\Manager::getRoomsList();
    }

    /**
     * We get the next working day and time
     * 
     * @return array
     */
    protected function getCheckDate(): array
    {
        $result = [];

        $currentDate = (new DateTime())->toUserTime();
        $dateTimeFormat = DateTime::getFormat();
        $dateFormat = Date::getFormat();
        $dateTimeFormat = str_replace([":SS", ":ss", ":s"], ["", "", ""], $dateTimeFormat);

        if ((int) $currentDate->format("i") > 0) {
            $min = 60 - (int) $currentDate->format("i");
            $currentDate->add("{$min} minutes");
        }

        $settings = \CCalendar::GetSettings();
        $holidays = $settings["year_holidays"] ? explode(",", $settings["year_holidays"]) : explode(",", "1.01,2.01,7.01,23.02,8.03,1.05,9.05,12.06,4.11");
        $workdays = $settings["year_workdays"] ? explode(",", $settings["year_workdays"]) : explode(",", "31.12");
        $workStart = $settings["work_time_start"] ? (str_contains($settings["work_time_start"], ".") ? str_replace(".", ":", $settings["work_time_start"]) : $settings["work_time_start"] . ":00") : "9:00";
        $workEnd = $settings["work_time_end"] ? (str_contains($settings["work_time_end"], ".") ? str_replace(".", ":", $settings["work_time_end"]) : $settings["work_time_end"] . ":00") : "19:00";
        $weekHolidays = $settings["week_holidays"];

        if ((int) explode(":", $workStart)[0] < 10) {
            $workStart = "0{$workStart}";
        }
        
        if ((int) explode(":", $workEnd)[0] < 10) {
            $workEnd = "0{$workEnd}";
        }

        $result["WORK_START"] = $workStart;
        $result["WORK_END"] = $workEnd;

        foreach ($holidays as $key => $day) {
            $day = date($dateFormat, strtotime(trim($day, " ") . "." . date("Y")));
            $dayNewYear = date($dateFormat, strtotime($day . "+ 1 year"));
            $holidays[$key] = (new DateTime($day))->format($dateFormat);
            $holidays[] = (new DateTime($dayNewYear))->format($dateFormat);
        }

        foreach ($workdays as $key => $day) {
            $day = date($dateFormat, strtotime(trim($day, " ") . "." . date("Y")));
            $dayNewYear = date($dateFormat, strtotime($day . "+ 1 year"));
            $workdays[$key] = (new DateTime($day))->format($dateFormat);
            $workdays[] = (new DateTime($dayNewYear))->format($dateFormat);
        }

        foreach ($weekHolidays as $key => $weekDay) {
            switch ($weekDay) {
                case "MO":
                    $weekHolidays[$key] = "Mon";
                    break;
                case "TU":
                    $weekHolidays[$key] = "Tue";
                    break;
                case "WE":
                    $weekHolidays[$key] = "Wed";
                    break;
                case "TH":
                    $weekHolidays[$key] = "Thu";
                    break;
                case "FR":
                    $weekHolidays[$key] = "Fri";
                    break;
                case "SA":
                    $weekHolidays[$key] = "Sat";
                    break;
                case "SU":
                    $weekHolidays[$key] = "Sun";
                    break;
                default:
                    break;
            }
        }

        $check = function($date, $check) use ($holidays, $workdays, $weekHolidays, $dateFormat) {
            $day = date("D", strtotime($date));

            if (in_array($date, $holidays)) {
                $newDate = (new DateTime($date))->add("1 days");
                $date = $check($newDate->format($dateFormat), $check);
            } elseif (in_array($day, $weekHolidays) && !in_array($date, $workdays)) {
                $newDate = (new DateTime($date))->add("1 days");
                $date = $check($newDate->format($dateFormat), $check);
            }

            return $date;
        };

        $result["DATE"] = $check($currentDate->format($dateFormat), $check);

        if (strtotime((new Date($result["DATE"]))->format($dateFormat)) < strtotime($currentDate->format($dateFormat))) {
            $result["DATE"] = $check($currentDate->add("1 days")->format($dateFormat), $check);
        }

        if ($currentDate->format($dateFormat) !== $result["DATE"]) {
            $result["TIME_START"] = $workStart;
        } else {
            if ((int) explode(":", $workEnd)[0] <= (int) $currentDate->format("H")) {
                $result["DATE"] = $check($currentDate->format($dateFormat), $check);
                $result["TIME_START"] = $workStart;
            } else {
                $result["TIME_START"] = $currentDate->format("H:i");
            }
        }

        return $result;
    }

    /**
     * Function for ajax request to entries AND initial data acquisition
     *
     * @param array $data
     * [
     *  USER_ID => 0,
     *  PLACE_ID => 0,
     *  PLACE_NAME => "",
     *  DATETIME_START => string || "" || null,
     *  DATETIME_END => string || "" || null,
     * ]
     * 
     * @return array
     **/
    public function entriesAction($data = []): array
    {
        $result = [
            "ENTRIES" => [],
            "ACCESSIBILITY" => []
        ];

        if (!empty($data)) {
            $userId = (array_key_exists("USER_ID", $data) && $data["USER_ID"]) ? $data["USER_ID"] : 0;
            $placeId = (array_key_exists("PLACE_ID", $data) && $data["PLACE_ID"]) ? (int) $data["PLACE_ID"] : 0;
            $placeName = (array_key_exists("PLACE_NAME", $data) && $data["PLACE_NAME"]) ? $data["PLACE_NAME"] : 0;
            $dateTimeStart = (array_key_exists("DATETIME_START", $data) && $data["DATETIME_START"]) ? new DateTime($data["DATETIME_START"]) : new DateTime();
            $dateTimeEnd = (array_key_exists("DATETIME_END", $data) && $data["DATETIME_END"]) ? new DateTime($data["DATETIME_END"]) : new DateTime();

            if ((int) $userId > 0) {
                $users = User::getUserFormated([$userId]);
                $user = UserTable::getRow([
                    "select" => ["ID", "PERSONAL_PHOTO"],
                    "filter" => ["ID" => $userId]
                ]);
                $result["ENTRIES"][] = [
                    "type" => "user",
                    "id" => 'ipr-planner',
                    "uid" => $userId,
                    "name" => $users[$userId],
                    "avatar" => ""
                ];

                if ($user && $user["PERSONAL_PHOTO"]) {
                    if (!str_starts_with($user["PERSONAL_PHOTO"], "http")) {
                        $photo = \CFile::ResizeImageGet(
                            $user["PERSONAL_PHOTO"],
                            ["width" => 100, "height" => 100],
                            BX_RESIZE_IMAGE_EXACT,
                            true
                        );
                        $result["ENTRIES"][0]["avatar"] = $photo ? $photo["src"] : "";
                    } else {
                        $result["ENTRIES"][0]["avatar"] = $user["PERSONAL_PHOTO"];
                    }
                }

                $hostEvents = \CCalendar::GetAccessibilityForUsers([
                    "users" => [$userId],
                    "from" => $dateTimeStart->add("-1 week"),
                    "to" => $dateTimeEnd->add("3 months"),
                    "getFromHR" => true                
                ]);

                if ($hostEvents && $hostEvents[$userId]) {
                    foreach ($hostEvents[$userId] as $ev) {
                        $result["ACCESSIBILITY"][1][] = [
                            "dateFrom" => $ev["DATE_FROM"],
                            "dateTo" => $ev["DATE_TO"],
                        ];
                    }
                }
            }

            if ((int) $placeId > 0) {
                $result["ENTRIES"][] = [
                    "type" => "resource",
                    "id" => 2,
                    "name" => $placeName
                ];

                $place = "calendar_{$placeId}";
                $dateTimeFormat = DateTime::getFormat();
                $roomEvents = EventTable::getList([
                    "select" => ["LOCATION", "DATE_FROM", "DATE_TO", "ID"],
                    "filter" => [
                        "CAL_TYPE" => "company_calendar",
                        [
                            "LOGIC" => "OR",
                            ["LOCATION" => "{$place}_%"],
                            ["LOCATION" => $place]
                        ],
                        ">=DATE_FROM" => $dateTimeStart->add("-1 week"),
                        "<=DATE_TO" => $dateTimeEnd->add("3 months"),
                    ]
                ])->fetchAll();

                if ($roomEvents) {
                    foreach ($roomEvents as $ev) {
                        $result["ACCESSIBILITY"][2][] = [
                            "dateFrom" => $ev["DATE_FROM"]->format($dateTimeFormat),
                            "dateTo" => $ev["DATE_TO"]->format($dateTimeFormat)
                        ];
                    }
                }
            }
        }

        return $result;
    }

    /**
     * Function for ajax request to remove event element
     *
     * @param int $id
     * @param int $iblockId
     * @return mixed
     **/
    public function removeAction(int $id = 0, int $iblockId = 0): mixed
    {
        if ($id && $iblockId) {
            $userId = CurrentUser::get()->getId();
            $entity = Iblock::wakeUp($iblockId)->getEntityDataClass();
            
            if (!User::canDeleteEventsElements($userId) || !$entity) {
                return ["access" => false];
            }

            return $entity::delete($id);
        }

        return ["parameters" => false];
    }

    /**
     * Function for ajax request to calendar event element
     *
     * @param int $id
     * @param int $eventId
     * @param int $iblockId
     * @param array $events
     * @return mixed
     **/
    public function removeEventAction(int $id = 0, int $eventId = 0, int $iblockId = 0, array $events = []): mixed
    {
        if ($eventId && $iblockId) {
            $userId = CurrentUser::get()->getId();
            $entity = Iblock::wakeUp($iblockId)->getEntityDataClass();
            
            if (!User::canEditEventsElements($userId) || !$entity) {
                return ["access" => false];
            }

            \CCalendar::DeleteEvent($eventId);

            if ($id) {
                $newEvents = "";

                if ($events) {
                    $ids = array_keys($events);
                    $newEvents = implode("|", $ids);
                }

                $element = $entity::getList([
                    "select" => ["ID", "LINK_EVENT"],
                    "filter" => ["ID" => $id],
                ])->fetchObject();

                if ($element) {
                    $element->__call("set", ["LINK_EVENT", new PropertyValue($newEvents)]);
                    $element->save();
                    return Manager::updateElementIndex($iblockId, $id);
                }

                return true;
            }
        }

        return ["parameters" => false];
    }

    /**
     * Function for ajax request to edit event element
     *
     * @param array $data
     * @param int $iblockId
     * @return mixed
     **/
    public function editAction(array $data = [], int $iblockId = 0): mixed
    {
        if (!Loader::includeModule("iblock")) {
            return false;
        }

        if ($data && $iblockId) {
            $userId = CurrentUser::get()->getId();
            $entity = Iblock::wakeUp($iblockId)->getEntityDataClass();
            
            if (!User::canDeleteEventsElements($userId) || !$entity) {
                return ["access" => false];
            }

            $id = (int) $data["ID"];
            $defaultFields = [];
            $offer = false;
            $defaultFields["NAME"] = htmlspecialcharsEx($data["NAME"]);
            $defaultFields["DETAIL_TEXT"] = !empty($data["DETAIL_TEXT"]) ? htmlspecialcharsEx($data["DETAIL_TEXT"]) : "";
            $defaultFields["IBLOCK_SECTION"] = [$data["SECTION_ID"]];

            if ($id === 0) {
                if ($data["OFFER"]) {
                    $offer = true;
                    $defaultFields["ACTIVE"] = "N";
                } else {
                    $defaultFields["ACTIVE"] = $data["ACTIVE"];
                }
            } else {
                $defaultFields["ACTIVE"] = $data["ACTIVE"];
            }

            if ($data["HOST"]) {
                $host = $data["HOST"][0];
                unset($data["HOST"]);
                $data["HOST"] = $host;
            } else {
                $data["HOST"] = 0;
            }

            if ($data["LINK_EVENT"]) {
                $events = array_keys($data["LINK_EVENT"]);
                unset($data["LINK_EVENT"]);
                $data["LINK_EVENT"] = implode("|", $events);
            }

            $data["REQUIRED"] = [];
            $data["RECOMMENDED"] = [];

            if ($data["COMPETENCIES"]) {
                $competencies = $data["COMPETENCIES"];

                foreach ($competencies as $comp) {
                    if ($comp["value"] === "required") {
                        $data["REQUIRED"][] = $comp["id"];
                    } elseif ($comp["value"] === "recommended") {
                        $data["RECOMMENDED"][] = $comp["id"];
                    }
                }
            }

            if ($data["REQUIRED"]) {
                $data["REQUIRED"] = array_unique($data["REQUIRED"]);
            }

            if ($data["RECOMMENDED"]) {
                $data["RECOMMENDED"] = array_unique($data["RECOMMENDED"]);
            }

            if (!empty($data["DURATION"])) {
                $data["DURATION"] = (int) htmlspecialcharsEx($data["DURATION"]);
            }

            if (!empty($data["PLACE"])) {
                $data["PLACE"] = htmlspecialcharsEx($data["PLACE"]);
            }
            
            unset($data["ID"]);
            unset($data["NAME"]);
            unset($data["OFFER"]);
            unset($data["SECTION_ID"]);
            unset($data["DETAIL_TEXT"]);
            unset($data["COMPETENCIES"]);

            if (array_key_exists("LINK", $data) && !empty($data["LINK"])) {
                if ($offer) { 
                    $data["LINK"] = htmlspecialcharsEx($data["LINK"]);
                } else {
                    unset($data["LINK"]);
                }
            }

            if (array_key_exists("PRICE", $data) && !empty($data["PRICE"])) {
                if ($offer) { 
                    $data["PRICE"] = (int) htmlspecialcharsEx($data["PRICE"]);
                } else {
                    unset($data["PRICE"]);
                }
            }

            if ($id === 0) {
                $el = new \CIBlockElement;
                $fields = [
                    'IBLOCK_ID' => $iblockId,
                    'NAME' => $defaultFields['NAME'],
                    'ACTIVE' => $defaultFields['ACTIVE'],
                    'CREATED_BY' => $userId,
                    'MODIFIED_BY' => $userId,
                    'PROPERTY_VALUES' => [
                        'HOST' => 0,
                    ],
                ];
                $newElementId = $el->Add($fields);
                $id = (int)$newElementId;
            }

            if ($id) {
                $arFields = $defaultFields;
                $arFields["MODIFIED_BY"] = $userId;
                $arFields["IBLOCK_ID"] = $iblockId;

                if ($offer) {
                    $arFields["XML_ID"] = $id;
                }

                if ($data) {
                    $arFields["PROPERTY_VALUES"] = $data;
                }

                if ($offer) {
                    $group = Option::get($this->arModules[0], "ipr_group_events_moderate");

                    if ($group) {
                        $users = UserGroupTable::getList([
                            "select" => ["USER_ID"],
                            "filter" => ["GROUP_ID" => $group, "USER.ACTIVE" => "Y"]
                        ])->fetchAll();

                        if ($users) {
                            $recipients = array_column($users, "USER_ID");
                            $url = Url::eventsOffersDetail($id);
                            $message = Loc::getMessage("IPR_EVENTS_TEMPLATES_MESSAGE", ["#URL#" => $url, "#NAME#" => $arFields["NAME"]]);

                            Action::sendMessage($recipients, $message, (int) $userId);
                        }
                    }
                }

                return (new \CIBlockElement)->Update($id, $arFields);
            }

            return false;
        }

        return ["parameters" => false];
    }

    /**
     * Function for ajax request to add new event
     *
     * @param array $data
     * @param int $iblockId
     * @return mixed
     **/
    public function addEventAction(array $data): mixed
    {
        if (!Loader::includeModule("calendar")) {
            return false;
        }

        $arFields = [];

        if (!$data["SECTION_ID"] || !$data["IBLOCK_ID"] || !$data["HOST"]) {
            return ["parameters" => false];
        }

        $entity = Section::compileEntityByIblock((int) $data["IBLOCK_ID"]);

        if (!$entity) {
            return ["iblock" => false];
        }

        $dbSection = $entity::getRow([
            "select" => ["ID", "NAME", "UF_CALENDAR_ID", "UF_CALENDAR_TYPE"],
            "filter" => ["ID" => $data["SECTION_ID"]]
        ]);

        if (!$dbSection) {
            return ["section" => false];
        }

        $elementId = $data["ID"];
        $arFields["CAL_TYPE"] = $dbSection["UF_CALENDAR_TYPE"];
        $arFields["SECTIONS"] = ($dbSection["UF_CALENDAR_TYPE"] === "group") ? "" : $dbSection["UF_CALENDAR_ID"];
        $arFields["NAME"] = htmlspecialcharsEx($data["NAME"]);
        $parser = new \CTextParser();
        $arFields["DESCRIPTION"] = $data["DESCRIPTION"] ? $parser->convertHTMLToBB($data["DESCRIPTION"]) : "";
        $arFields["OWNER_ID"] = ($dbSection["UF_CALENDAR_TYPE"] === "group") ? $dbSection["UF_CALENDAR_ID"] : 0;
        $arFields["LOCATION"] = $data["PLACE_ID"] ? "calendar_{$data["PLACE_ID"]}" : $data["PLACE_NAME"];
        $arFields["MEETING_HOST"] = $data["HOST"];
        $arFields["CREATED_BY"] = CurrentUser::get()->getId();
        $arFields["DATE_FROM"] = $data["DATE"] . " " . $data["TIME_START"];
        $arFields["DATE_TO"] = $data["DATE"] . " " . $data["TIME_END"];
        $arFields["ACCESSIBILITY"] = "busy";
        $arFields["REMIND"] = [];

        if ($data["REMIND"]) {
            $remind = PropertyTable::getRow([
                "select" => ["ID"],
                "filter" => ["IBLOCK_ID" => $data["IBLOCK_ID"], "CODE" => "REMIND"]
            ]);

            if ($remind && $remind["ID"]) {
                $dbRemind = PropertyEnumerationTable::getList([
                    "select" => ["ID", "XML_ID"],
                    "filter" => ["PROPERTY_ID" => $remind["ID"]]
                ])->fetchAll();

                if ($dbRemind) {
                    foreach ($dbRemind as $rem) {
                        if (in_array((int) $rem["ID"], $data["REMIND"])) {
                            $arFields["REMIND"][] = [
                                "type" => "min",
                                "count" => (int) $rem["XML_ID"],
                            ];
                        }
                    }
                }
            }
        }

        $eventId = \CCalendar::SaveEvent(["arFields" => $arFields]);
        $currentDate = (new DateTime())->toUserTime();
        $validateDate = new Datetime($arFields["DATE_FROM"]);

        if ($elementId) {
            $entityEl = Iblock::wakeUp($data["IBLOCK_ID"])->getEntityDataClass();
            $element = $entityEl::getList([
                "select" => ["ID", "LINK_EVENT"],
                "filter" => ["ID" => $elementId],
            ])->fetchObject();

            if ($element) {
                $oldEvents = $element->getLinkEvent()->getValue();
                $newEvents = $oldEvents ? $oldEvents . "|" . $eventId : $eventId;
                $element->__call("set", ["LINK_EVENT", new PropertyValue($newEvents)]);
                $element->save();
                Manager::updateElementIndex($data["IBLOCK_ID"], $elementId);
            }
        }

        return [
            "EVENT_ID" => $eventId,
            "DATE_FROM" => $arFields["DATE_FROM"],
            "DATE_FROM_LINK" => date("d.m.Y", strtotime($arFields["DATE_FROM"])),
            "FUTURE" => ($validateDate > $currentDate),
            "URL" => Url::eventsCalendarOpen([
                "#ID#" => $eventId,
                "#DATE#" => date("d.m.Y", strtotime($arFields["DATE_FROM"])),
            ])
        ];
    }

    /**
     * Initializing the component
     * 
     * @throws \Bitrix\Main\IO\FileNotFoundException
     * @return CBitrixComponent
     */
    public function executeComponent()
    {
        if ($this->prepareParams()) {
            $this->includeComponentTemplate();
        }
    }
}