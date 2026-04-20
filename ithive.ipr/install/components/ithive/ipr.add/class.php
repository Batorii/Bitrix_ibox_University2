<?php

if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) {
    die();
}

use Bitrix\Main,
    Bitrix\Main\Engine\Contract\Controllerable,
    Bitrix\Main\SystemException,
    Bitrix\Main\ArgumentException,
    Bitrix\Main\ObjectPropertyException,
    Bitrix\Main\Config\Option,
    Bitrix\Main\Loader,
    Bitrix\Main\Localization\Loc,
    Bitrix\Main\Type\DateTime,
    Bitrix\Main\Engine\CurrentUser;

use IPR\Common,
    IPR\Action,
    IPR\Element,
    IPR\Position,
    IPR\Program;

/** @var CBitrixComponent $this */
/** @var array $this->arParams */
/** @var array $this->arResult */
/** @var string $componentPath */
/** @var string $componentName */
/** @var string $componentTemplate */
/** @global CDatabase $DB */
/** @global CUser $USER */
/** @global CMain $APPLICATION */

Loc::loadMessages(__FILE__);

class IprAdd extends \CBitrixComponent implements Controllerable
{
    # region Properties
    private array $dependedModuleList = [
        "calendar",
        "ithive.ipr",
        "ithive.assessment360"
    ];
    private array $supportedModeList = [
        "ipr",
        "pis",
        "position",
        "free"
    ];
    private array $supportedTagSelectorList = [
        "template_current",
        "template_next",
        "target_position"
    ];
    private array $defaultTagSelectorSettings = [
        "id" => "",
        "multiple" => false,
        "dialogOptions" => [
            "id" => "",
            "context" => "ipr.add",
            "searchable" => true,
            "items" => [],
            "selectedItems" => [],
            "undeselectedItems" => [],
            "recentTabOptions" => [
                "visible" => false
            ],
        ]
    ];
    # endregion

    # region Common
    /**
     * Configure actions for AJAX requests
     *
     * @return array
     */
    public function configureActions(): array
    {
        return [
            "create" => [
                "prefilters" => [],
            ],
        ];
    }

    /**
     * Execute component
     *
     * @return void
     * @throws Main\ArgumentException
     * @throws Main\ArgumentNullException
     * @throws Main\ArgumentOutOfRangeException
     * @throws Main\ObjectPropertyException
     * @throws Main\SystemException|Main\LoaderException
     */
    public function executeComponent(): void
    {
        $this->arResult["MODULE_LIST_OPTION"] = Common::getForModuleListOptionData($this->dependedModuleList);
        $this->arResult["ASSESSMENT_360_ENABLED"] = Loader::includeModule("ithive.assessment360");
        $this->getUserData($this->arParams["USER_ID"] ? (int) $this->arParams["USER_ID"] : CurrentUser::get()->getId());
        $this->arResult["PROGRAM_ALL_TEMPLATES"] = Program::getProgramList();
        $this->arResult["POSITION_LIST"] = Position::getListD7(["select" => ["ID", "NAME", "COMP_REQ_D7" => "COMP_REQ.VALUE"], "filter" => ["ACTIVE" => "Y"]]);
        $this->arResult["USER_POSITION"] = Position::GetUserPosition($this->arResult["USER"]["ID"]);
        $this->getType();
        $this->programTemp();
        $this->targetPosition();
        $this->arResult["TARGET_FUNCTION"] = (array_key_exists("TARGET_FUNCTION", $this->arParams) && !empty($this->arParams["TARGET_FUNCTION"])) ? $this->arParams["TARGET_FUNCTION"] : "";
        $this->arResult["TARGET_FUNCTION_VISIBLE"] = (($this->arResult["TYPE"] === "free" && !empty($this->arResult["TARGET_FUNCTION"])) || $this->arResult["TYPE"] !== "free") ? true : false;

        $this->arResult["SEND_BOSS_AGREEMENT"] = (array_key_exists("SEND_BOSS_AGREEMENT", $this->arParams) && $this->arParams["SEND_BOSS_AGREEMENT"] === "Y") ? true : false;

        $this->arResult["TERMS"] = $this->getTerms($this->arResult["TYPE"]);
        $this->arResult["PROGRAM_TYPE_TEPMLATES"] = Program::getProgramType($this->arResult["TYPE"]);
        $this->nextProgram();
        $this->getTagSelectorDataList();

        $this->arResult["DEFAULT_DEADLINE_DATE"] = Common::getDeadlineDate();
        $this->arResult["TITLE"] = $this->getTitle();

        $this->arResult["COMPETENCIES"]["PARAMS"] = array_key_exists("COMPETENCIES", $this->arParams) ? $this->arParams["COMPETENCIES"] : [];

        $this->includeComponentTemplate();
    }
    # endregion

    # region Logic
    /**
     * Define component operation type
     *
     * - ipr
     * - pis
     * - free
     * - position
     *
     * @return void
     */
    private function getType(): void
    {
        if ($this->arParams["TYPE"]) {
            $mode = $this->arParams["TYPE"];

            if ($mode === "position") {
                if (
                    !array_key_exists("TARGET_POSITION", $this->arParams) ||
                    empty($this->arParams["TARGET_POSITION"]) ||
                    !array_key_exists($this->arParams["TARGET_POSITION"], $this->arResult["POSITION_LIST"])
                ) {
                    $mode = "ipr";
                }
            }
        } else {
            $mode = "free";
        }

        if (in_array($mode, $this->supportedModeList, true)) {
            $this->arResult["TYPE"] = $mode;
        } else {
            throw new Error("Not supported mode for current component");
        }
    }

    /**
     * Processing the program template
     *
     * @return void
     */
    private function programTemp(): void
    {
        $this->arResult["PROGRAM_CURRENT"] = [
            "ID" => "",
            "NAME" => ""
        ];

        if ($this->arResult["TYPE"] !== "free" && $this->arResult["TYPE"] !== "position") {
            if (
                array_key_exists("TEMPLATE_ID", $this->arParams) &&
                !empty($this->arParams["TEMPLATE_ID"]) &&
                array_key_exists($this->arParams["TEMPLATE_ID"], $this->arResult["PROGRAM_ALL_TEMPLATES"])
            ) {
                $this->arResult["PROGRAM_CURRENT"]["ID"] = $this->arParams["TEMPLATE_ID"];
                $program = $this->arResult["PROGRAM_ALL_TEMPLATES"][$this->arParams["TEMPLATE_ID"]];
                $this->arResult["PROGRAM_CURRENT"]["NAME"] = $program["NAME"];
                $this->arResult["TYPE"] = ($program["PROGRAM_TYPE"]["XML_ID"] === "PROGRAM_PIS") ? "pis" : "ipr";
                $this->arParams["TERM"] =
                $this->arParams["TARGET_FUNCTION"] = $program["TARGET_FUNCTION"];
                $this->arParams["TARGET_POSITION"] = $program["TARGET_POSITION"]["ID"];
                $this->arParams["NEXT_PROGRAM"] = $program["NEXT_PROGRAM"]["ID"];
                $this->arParams["SEND_BOSS_AGREEMENT"] = $program["SEND_BOSS"] ? "Y" : "N";
                $this->arResult["COMPETENCIES"]["TEMPLATE"] = $program["COMPETENCIES"];
            }
        }
    }

    /**
     * Target position info
     *
     * @return void
     */
    private function targetPosition(): void
    {
        $this->arResult["TARGET_POSITION"] = [
            "ID" => "",
            "NAME" => "",
            "DISABLED" => false
        ];

        if (
            array_key_exists("TARGET_POSITION", $this->arParams) &&
            $this->arParams["TARGET_POSITION"] > 0 &&
            array_key_exists($this->arParams["TARGET_POSITION"], $this->arResult["POSITION_LIST"])
        ) {
            $this->arResult["TARGET_POSITION"]["ID"] = $this->arParams["TARGET_POSITION"];
            $this->arResult["TARGET_POSITION"]["NAME"] = (array_key_exists("TARGET_POSITION_NAME", $this->arParams) && !empty($this->arParams["TARGET_POSITION_NAME"])) ? $this->arParams["TARGET_POSITION_NAME"] : $this->arResult["POSITION_LIST"][$this->arParams["TARGET_POSITION"]]["NAME"];
            $this->arResult["TARGET_POSITION"]["DISABLED"] = ($this->arParams["TYPE"] === "position") ? true : false;

            if (array_key_exists("TARGET_POSITION_DISABLED", $this->arParams)) {
                $this->arResult["TARGET_POSITION"]["DISABLED"] = ($this->arParams["TARGET_POSITION_DISABLED"] === "Y") ? true : false;
            }

            if ($this->arResult["TYPE"] === "position") {
                $this->arResult["COMPETENCIES"]["POSITION"] = $this->arResult["POSITION_LIST"][$this->arParams["TARGET_POSITION"]]["COMP_REQ_D7"];
            }
        }

        $this->arResult["TARGET_POSITION_VISIBLE"] = (($this->arResult["TYPE"] === "free" && !empty($this->arResult["TARGET_POSITION"]["ID"])) || $this->arResult["TYPE"] !== "free") ? true : false;
    }

    /**
     * Next program info
     *
     * @return void
     */
    private function nextProgram(): void
    {
        $this->arResult["NEXT_PROGRAM"] = [
            "ID" => "",
            "NAME" => "",
        ];

        if (array_key_exists("NEXT_PROGRAM", $this->arParams) && $this->arParams["NEXT_PROGRAM"] > 0 && array_key_exists($this->arParams["NEXT_PROGRAM"], $this->arResult["PROGRAM_ALL_TEMPLATES"])) {
            $this->arResult["NEXT_PROGRAM"]["ID"] = $this->arParams["NEXT_PROGRAM"];
            $this->arResult["NEXT_PROGRAM"]["NAME"] = $this->arResult["PROGRAM_ALL_TEMPLATES"][$this->arParams["NEXT_PROGRAM"]]["NAME"];
        }

        $this->arResult["NEXT_PROGRAM_VISIBLE"] = (($this->arResult["TYPE"] === "free" && !empty($this->arResult["NEXT_PROGRAM"]["ID"])) || $this->arResult["TYPE"] !== "free") ? true : false;
    }

    /**
     * Get user data
     *
     * @param int $userId
     * @return void
     * @throws ArgumentException
     * @throws Main\LoaderException
     * @throws ObjectPropertyException
     * @throws SystemException
     */
    private function getUserData(int $userId): void
    {
        $this->arResult["USER"] = [
            "ID" => $userId,
            "FORMAT_NAME" => Action::getFormattedUserName($userId)
        ];
        $this->arResult["USER"]["MANAGER"] = !empty($this->arParams["MANAGER_ID"]) ? $this->arParams["MANAGER_ID"] : Element::getUserManager($userId);
    }

    /**
     * Get data for tag selector list
     *
     * @return void
     */
    private function getTagSelectorDataList(): void
    {
        foreach ($this->supportedTagSelectorList as $tagSelectorLogicId) {
            $currentTagSelectorData = $this->defaultTagSelectorSettings;
            $currentTagSelectorData["id"] = $tagSelectorLogicId;
            $currentTagSelectorData["dialogOptions"]["id"] = $tagSelectorLogicId;
            $currentTagSelectorData["dialogOptions"]["context"] = $tagSelectorLogicId;
            $currentTagSelectorData["dialogOptions"]["selectedItems"] = [];
            $currentTagSelectorData["dialogOptions"]["undeselectedItems"] = [];
            if ($tagSelectorLogicId === "target_position") {
                if (!empty($this->arResult["TARGET_POSITION"]["ID"])) {
                    $currentTagSelectorData["dialogOptions"]["selectedItems"] = [
                        [
                            "id" => $this->arResult["TARGET_POSITION"]["ID"],
                            "entityId" => "ithive_iblock_tree",
                            "title" => $this->arResult["TARGET_POSITION"]["NAME"]
                        ]
                    ];
                }

                if ($this->arResult["TARGET_POSITION"]["DISABLED"]) {
                    $currentTagSelectorData["readonly"] = true;
                }

                $currentTagSelectorData["dialogOptions"]["entities"][] = [
                    "id" => "ithive_iblock_tree",
                    "dynamicLoad" => true,
                    "options" => [
                        "mode" => "elements",
                        "iblockId" => $this->arResult["MODULE_LIST_OPTION"]["ithive.ipr"]["ipr_iblock_positions"],
                    ]
                ];
            } else {
                $common = [
                    "id" => "ithive_iblock_tree",
                    "dynamicLoad" => true,
                    "options" => [
                        "mode" => "elements",
                        "iblockId" => $this->arResult["MODULE_LIST_OPTION"]["ithive.ipr"]["ipr_program_templates"],
                    ]
                ];

                if ($tagSelectorLogicId === "template_next") {
                    if (!empty($this->arResult["NEXT_PROGRAM"]["ID"])) {
                        $currentTagSelectorData["dialogOptions"]["selectedItems"] = [
                            [
                                "id" => $this->arResult["NEXT_PROGRAM"]["ID"],
                                "entityId" => "ithive_iblock_tree",
                                "title" => $this->arResult["NEXT_PROGRAM"]["NAME"]
                            ]
                        ];
                    }
                }

                if ($tagSelectorLogicId === "template_current") {
                    $common["options"]["term"] = !empty($this->arResult["PROGRAM_TYPE_TEPMLATES"]) ? array_keys($this->arResult["PROGRAM_TYPE_TEPMLATES"]) : [];

                    if (!empty($this->arResult["PROGRAM_CURRENT"]["ID"])) {
                        $currentTagSelectorData["dialogOptions"]["selectedItems"] = [
                            [
                                "id" => $this->arResult["PROGRAM_CURRENT"]["ID"],
                                "entityId" => "ithive_iblock_tree",
                                "title" => $this->arResult["PROGRAM_CURRENT"]["NAME"]
                            ]
                        ];
                    }
                }

                $currentTagSelectorData["dialogOptions"]["entities"][] = $common;
            }
            $this->arResult["TAG_SELECTOR_DATA_LIST"][$tagSelectorLogicId] = $currentTagSelectorData;
        }
    }
    # endregion

    /**
     * Get title for template
     *
     * @return string|null
     */
    private function getTitle(): ? string
    {
        switch ($this->arResult["TYPE"])
        {
            case "ipr":
                return Loc::getMessage("IPR");
            case "pis":
                return Loc::getMessage("PIS");
            case "free":
                return Loc::getMessage("FREE_CHOICE_OF_COMPETENCES");
            case "position":
                return Loc::getMessage("DEVELOPMENT_TO") . " " . $this->arResult["TARGET_POSITION"]["NAME"];
            default:
                throw new Error("component operation mode not defined");
        }
    }

    /**
     * Get available period list for program types
     *
     * @param $programType
     * @return array
     */
    public function getTerms($programType): array
    {
        $arTerms = [];
        $selected = false;
        $enumCode = "";
        if ($programType === "pis") {
            $enumCode = "PERIOD_PIS";
        } else {
            $enumCode = "PERIOD";
        }

        $arEnums = Element::getPropertyEnumerationList($this->arResult["MODULE_LIST_OPTION"]["ithive.ipr"]["ipr_iblock_ipr"], $enumCode);

        foreach ($arEnums[$enumCode] as $key => $enum) {
            $arTerms[$enum["XML_ID"]]["ID"] = $enum["ID"];
            $arTerms[$enum["XML_ID"]]["VALUE"] = $enum["VALUE"];
            $arTerms[$enum["XML_ID"]]["SELECTED"] = false;

            $dateTime = new DateTime();
            $arTerms[$enum["XML_ID"]]["DATE"] = $dateTime->add("+ " . $enum["XML_ID"] . "months")->format("d.m.Y");

            if (!empty($this->arResult["PROGRAM_CURRENT"]["ID"])) {
                $program = $this->arResult["PROGRAM_ALL_TEMPLATES"][$this->arParams["TEMPLATE_ID"]];

                if ((int) $enum["ID"] === (int) $program["DEADLINE_PROGRAM"]) {
                    $arTerms[$enum["XML_ID"]]["SELECTED"] = true;
                    $this->arResult["DATE_CLOSE"] = $arTerms[$enum["XML_ID"]]["DATE"];
                    $selected = true;
                }
            }
        }

        if (!$selected) {
            if (array_key_exists("TERM", $this->arParams) && !empty($this->arParams["TERM"]) && array_key_exists($this->arParams["TERM"], $arTerms)) {
                $this->arResult["DATE_CLOSE"] = $arTerms[$this->arParams["TERM"]]["DATE"];
                $arTerms[$this->arParams["TERM"]]["SELECTED"] = true;
            } else {
                $this->arResult["DATE_CLOSE"] = $arTerms[array_key_first($arTerms)]["DATE"];
                $arTerms[array_key_first($arTerms)]["SELECTED"] = true;
            }
        }

        if (array_key_exists("DATE_CLOSE", $this->arParams) && !empty($this->arParams["DATE_CLOSE"]) && strtotime($this->arParams["DATE_CLOSE"])) {
            $this->arResult["DATE_CLOSE"] = $this->arParams["DATE_CLOSE"];
        }

        return $arTerms;
    }


    /**
     * Function for ajax request to create a development card
     *
     * @param object $DATA Data form
     * @return mixed
     **/
    public function createAction($DATA)
    {
        if (empty($DATA)) {
            return false;
        }

        $type = $DATA["type"];
        $userId = $DATA["user_id"];
        $managerId = $DATA["manager"];
        $currentPosition =  $DATA["current_position"] ?: 0;
        $template = $DATA["template_current"] ?: 0;
        $agreement = $DATA["send_boss_agreement"] ?: false;
        $term = $DATA["term"];
        $dateClose = $DATA["date_close"];
        $function = $DATA["target_function"] ?: "";
        $position = $DATA["target_position"] ?: 0;
        $nextTemplate = $DATA["template_next"] ?: 0;
        $competencies = array_keys($DATA["competenceList"]);
        $competenciesDeadline = $DATA["competenceList"];

        $newName = $DATA["title"] ?: "";

        $arParams = [
            "COMPETENCE_DEADLINE" => $competenciesDeadline,
            "DATE_CLOSE" => $dateClose,
            "TERM" => $term,
            "AGREE_WITH_MANAGER" => $agreement,
            "TARGET_FUNCTION" => $function,
            "TARGET_POSITION" => $position,
            "NEXT_PROGRAM" => $nextTemplate,
            'IPR_PROGRAM_TEMPLATES' => $template,
        ];

        if ($type === "pis") {
            $arParams["COMPETENTIES"] = $competencies;
            $arParams["MANAGER_ID"] = $managerId;

            $arResult = Element::Create(
                $currentPosition,
                $userId,
                $type,
                false,
                false,
                $arParams,
                $newName
            );
        } else {
            if ($type === "free") {
                $newName = "";
            }

            $arResult = Element::CreateCompanyCompetence(
                $currentPosition,
                0,
                $competencies,
                $userId,
                [],
                $term,
                $managerId,
                $newName,
                $arParams,
            );
        }

        if ((int) $arResult > 0) {
            return $arResult;
        } else {
            return false;
        }
    }
}
