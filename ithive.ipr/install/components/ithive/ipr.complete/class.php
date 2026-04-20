<?php
if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) {
    die();
}

use \Bitrix\Main\Engine\Contract\Controllerable,
    \Bitrix\Iblock\Iblock,
    \Bitrix\Iblock\Elements,
    \Bitrix\Main\Engine\CurrentUser,
    \Bitrix\Main\Config\Option,
    \Bitrix\Main\Localization\Loc,
    \Bitrix\Main\Loader,
    IPR\Action,
    IPR\Element,
    IPR\Competency;

Loc::loadMessages(__FILE__);

class IprComplete extends \CBitrixComponent implements Controllerable
{
    private string $moduleId;
    private int $ibIpr;
    private int $ibPoints;
    private int $ibProgramTempl;
    private string $ibPointsClass;
    private string $ibProgramTemplClass;
    private array $ibIprPeriod;
    private array $ibPointsSotr;
    private array $ibPointsRuk;

    public function __construct($component = null)
    {
        parent::__construct($component);
        $this->moduleId = "ithive.ipr";

        if (!Loader::includeModule($this->moduleId)) {
            return;
        }

        $this->ibIpr = Option::get($this->moduleId, "ipr_iblock_ipr");
        $this->ibPoints = Option::get($this->moduleId, "ipr_iblock_evals_in_ipr");
        $this->ibProgramTempl = Option::get($this->moduleId, "ipr_program_templates");

        if (
            empty($this->ibIpr) || (int) $this->ibIpr <= 0 ||
            empty($this->ibPoints) || (int) $this->ibPoints <= 0 ||
            empty($this->ibProgramTempl) || (int) $this->ibProgramTempl <= 0
        ) {
            return;
        }

        $this->ibPointsClass = Iblock::wakeUp($this->ibPoints)->getEntityDataClass();
        $this->ibProgramTemplClass = Iblock::wakeUp($this->ibProgramTempl)->getEntityDataClass();

        // $ibIprPeriod
        $enumsIpr = \CIBlockPropertyEnum::GetList(
            [],
            ["IBLOCK_ID" => $this->ibIpr]
        );
        while ($enum = $enumsIpr->fetch()) {
            if ($enum["PROPERTY_CODE"] === "PERIOD" || $enum["PROPERTY_CODE"] === "PERIOD_PIS") {
                $this->ibIprPeriod[$enum["ID"]] = $enum["VALUE"];
            }
        }

        // $ibPointsSotr & $ibPointsRuk
        $enums = \CIBlockPropertyEnum::GetList(
            [],
            ["IBLOCK_ID" => $this->ibPoints]
        );
        while ($enum = $enums->fetch()) {
            if ($enum["PROPERTY_CODE"] === "SOTR_POINT") {
                $this->ibPointsSotr[$enum["ID"]] = $enum["XML_ID"];
            }

            if ($enum["PROPERTY_CODE"] === "RUK_POINT") {
                $this->ibPointsRuk[$enum["ID"]] = $enum["XML_ID"];
            }
        }
    }

    /**
     * @return array
     */
    public function configureActions(): array
    {
        return [];
    }

    /**
     * @return bool
     **/
    private function prepareParams(): bool
    {
        if (!isset($this->arParams["PROGRAM_ID"]) || (int) $this->arParams["PROGRAM_ID"] <= 0) {
            return false;
        }

        return true;
    }

    /**
     * @return bool
     **/
    private function elementInfo(): bool
    {
        $program = Element::GetByID($this->arParams["PROGRAM_ID"]);
        if (empty($program)) {
            return false;
        }

        $this->arResult["PROGRAM_NAME"] = $program["NAME"];
        $this->arResult["PROGRAM_FINISH_DATE"] = $program["PROPERTIES"]["FINISH_DATE"]["VALUE"];

        $this->arResult["SOTRUDNIK"] = $program["USER"];
        $this->arResult["MANAGER"] = $program["CUR_MANAGER"];

        // next program
        $this->arResult["NEXT_PROGRAM"]["ID"] = $program["PROPERTIES"]["NEXT_TEMPLATE_DEVELOPMENT"]["VALUE"];
        $this->arResult["NEXT_PROGRAM"]["PERIOD"] = $program["PROPERTIES"]["NEXT_PROGRAM_DATE"]["VALUE"];
        if (!empty($this->arResult["NEXT_PROGRAM"]["ID"])) {
            $this->nextProgramInfo();
        }

        $this->arResult["TARGET_POSITION"] = $program["PROPERTIES"]["TARGET_POSITION"]["DESCRIPTION"];
        $this->arResult["TARGET_POSITION_ID"] = $program["PROPERTIES"]["TARGET_POSITION"]["VALUE"];
        $this->arResult["TARGET_FUNCTION"] = $program["PROPERTIES"]["TARGET_FUNCTION"]["VALUE"];

        if (!empty($this->arResult["SOTRUDNIK"]["PERSONAL_PHOTO"])) {
            $photoArr = \CFile::ResizeImageGet($this->arResult["SOTRUDNIK"]["PERSONAL_PHOTO"], ["width" => 40, "height" => 40, BX_RESIZE_IMAGE_PROPORTIONAL]);
            $this->arResult["SOTRUDNIK"]["PERSONAL_PHOTO"] = $photoArr["src"];
        }

        if (!empty($this->arResult["MANAGER"]["PERSONAL_PHOTO"])) {
            $photoArr = \CFile::ResizeImageGet($this->arResult["MANAGER"]["PERSONAL_PHOTO"], ["width" => 40, "height" => 40, BX_RESIZE_IMAGE_PROPORTIONAL]);
            $this->arResult["MANAGER"]["PERSONAL_PHOTO"] = $photoArr["src"];
        }

        $this->arResult["STATUS"] = $program["PROPERTIES"]["STATUS"]["VALUE_XML_ID"];
        $this->arResult["COMPETENCIES"] = [];
        $this->arResult["COUNT_ACT_ALL"] = 0;
        $this->arResult["COUNT_ACT_CLOSED"] = 0;
        $this->arResult["COUNT_ACT_OPEN"] = 0;
        $this->arResult["COUNT_ACT_OVERDUE"] = 0;

        if (!empty($program["COMPETENTIES"]) && is_array($program["COMPETENTIES"])) {
            foreach ($program["COMPETENTIES"] as $competence) {
                $this->arResult["COMPETENCIES"][$competence["ID"]]["NAME"] = $competence["NAME"];
                $this->arResult["COMPETENCIES"][$competence["ID"]]["REAL_ID"] = $competence["PROPERTIES"]["COMPETENCY"]["VALUE"];
                $this->arResult["COMPETENCIES"][$competence["ID"]]["REAL_NAME"] = $competence["PROPERTIES"]["COMPETENCY"]["DESCRIPTION"];
                $comp = Competency::GetByID($competence["PROPERTIES"]["COMPETENCY"]["VALUE"]);
                $this->arResult["COMPETENCIES"][$competence["ID"]]["ICON_CODE"] = $comp["PROPERTIES"]["ICON_CODE"]["VALUE"];
                $this->arResult["COMPETENCIES"][$competence["ID"]]["ICON_COLOR"] = $comp["PROPERTIES"]["ICON_COLOR"]["VALUE_XML_ID"];
                $this->arResult["COMPETENCIES"][$competence["ID"]]["STATUS"] = "OPEN";
                $this->arResult["COMPETENCIES"][$competence["ID"]]["ACTIONS"] = [];
                $closedActions = 0;

                if (!empty($competence["ACTIONS"]) && is_array($competence["ACTIONS"])) {
                    foreach ($competence["ACTIONS"] as $actions) {
                        if (!empty($actions) && is_array($actions)) {
                            foreach ($actions as $act) {
                                $this->arResult["COUNT_ACT_ALL"]++;
                                $this->arResult["COMPETENCIES"][$competence["ID"]]["ACTIONS"][$act["ID"]]["NAME"] = $act["NAME"];
                                $this->arResult["COMPETENCIES"][$competence["ID"]]["ACTIONS"][$act["ID"]]["DATE_TO"] = $act["PROPERTIES"]["DATE_TO"]["VALUE"];
                                $this->arResult["COMPETENCIES"][$competence["ID"]]["ACTIONS"][$act["ID"]]["DATE_CLOSED"] = $act["PROPERTIES"]["DATE_CLOSED"]["VALUE"];

                                if (!empty($act["PROPERTIES"]["DATE_CLOSED"]["VALUE"])) {
                                    $this->arResult["COUNT_ACT_CLOSED"]++;
                                    $this->arResult["COMPETENCIES"][$competence["ID"]]["ACTIONS"][$act["ID"]]["STATUS"] = "CLOSED";
                                    $closedActions++;
                                } else {
                                    $this->arResult["COUNT_ACT_OPEN"]++;
                                    $this->arResult["COMPETENCIES"][$competence["ID"]]["ACTIONS"][$act["ID"]]["STATUS"] = "OPEN";

                                    if (!empty($act["PROPERTIES"]["DATE_TO"]["VALUE"])) {
                                        $dateToTimestamp = new DateTime($act["PROPERTIES"]["DATE_TO"]["VALUE"]);
                                        $dateToTimestamp = $dateToTimestamp->getTimestamp();

                                        if (time() > $dateToTimestamp) {
                                            $this->arResult["COUNT_ACT_OVERDUE"]++;
                                            $this->arResult["COMPETENCIES"][$competence["ID"]]["ACTIONS"][$act["ID"]]["STATUS"] = "OVERDUE";
                                        }
                                    }
                                }
                            }
                        }
                    }
                }

                if ($closedActions > 0 && $closedActions === (int) count($this->arResult["COMPETENCIES"][$competence["ID"]]["ACTIONS"])) {
                    $this->arResult["COMPETENCIES"][$competence["ID"]]["STATUS"] = "CLOSED";
                }
            }
        }

        $this->arResult["COUNT_COMPETENCIES"] = count($this->arResult["COMPETENCIES"]);

        return true;
    }

    /**
     * @return void
     */
    private function userRole(): void
    {
        $curUser = CurrentUser::get();
        $userId = $curUser->getId();
        $arCurrentUserGroups = $curUser->getUserGroups();
        $this->arResult["USER_HR_ADM"] = Action::checkUserIPRGroupOrAdmin();
        $this->arResult["USER_RUC"] = ((int) $userId === (int) $this->arResult["MANAGER"]["ID"]) ? true : false;
        $this->arResult["USER_SOTR"] = ((int) $userId === (int) $this->arResult["SOTRUDNIK"]["ID"]) ? true : false;
    }

    /**
     * @return void
     */
    private function competencesDivide(): void
    {
        $this->arResult["COMPETENCIES_RECEIVED"] = [];
        $this->arResult["COMPETENCIES_RUK"] = [];
        $this->arResult["COMPETENCIES_SOTR"] = [];

        if (!empty($this->arResult["COMPETENCIES"])) {
            foreach ($this->arResult["COMPETENCIES"] as $key => &$competence) {
                $points = [];

                $dbRes = $this->ibPointsClass::getList([
                    "filter" => ["COMP_ID.VALUE" => $key],
                    "select" => ["ID", "NAME", "COMP_ID_" => "COMP_ID", "RUK_POINT_" => "RUK_POINT", "SOTR_POINT_" => "SOTR_POINT"]
                ]);

                if ($res = $dbRes->fetchAll()) {
                    foreach ($res as $point) {
                        $points[] = $point;
                    }
                }

                $competence["POINTS"] = $points;

                if (empty($points)) {
                    $this->arResult["COMPETENCIES_RUK"][$key]["NAME"] = $competence["REAL_NAME"];
                    $this->arResult["COMPETENCIES_RUK"][$key]["SHORT_NAME"] = empty($competence["ICON_CODE"]) ? $this->initShortCompetenceName($competence["REAL_NAME"]) : "";
                    $this->arResult["COMPETENCIES_SOTR"][$key]["NAME"] = $competence["REAL_NAME"];
                    $this->arResult["COMPETENCIES_SOTR"][$key]["SHORT_NAME"] = empty($competence["ICON_CODE"]) ? $this->initShortCompetenceName($competence["REAL_NAME"]) : "";
                    $colors = (!empty($competence["ICON_COLOR"]) && $competence["STATUS"] === "CLOSED") ? explode("-", $competence["ICON_COLOR"]) : "";

                    $this->arResult["COMPETENCIES_RUK"][$key]["ICON_COLOR_1"] = is_array($colors) ? $colors[0] : "";
                    $this->arResult["COMPETENCIES_SOTR"][$key]["ICON_COLOR_1"] = is_array($colors) ? $colors[0] : "";
                    $this->arResult["COMPETENCIES_RUK"][$key]["ICON_COLOR_2"] = "";
                    $this->arResult["COMPETENCIES_SOTR"][$key]["ICON_COLOR_2"] = "";
                    $this->arResult["COMPETENCIES_RUK"][$key]["ICON_CODE"] = $competence["ICON_CODE"];
                    $this->arResult["COMPETENCIES_SOTR"][$key]["ICON_CODE"] = $competence["ICON_CODE"];
                } else {
                    if ($competence["STATUS"] === "CLOSED") {
                        $pointRuk = 0;
                        $pointSotr= 0;
                        foreach ($points as $point) {
                            $pointRuk = ((int) $point["RUK_POINT_VALUE"] > $pointRuk) ? $point["RUK_POINT_VALUE"] : $pointRuk;
                            $pointSotr = ((int) $point["SOTR_POINT_VALUE"] > $pointSotr) ? $point["SOTR_POINT_VALUE"] : $pointSotr;
                        }

                        if ($pointRuk === 0) {
                            $this->arResult["COMPETENCIES_RUK"][$key]["NAME"] = $competence["REAL_NAME"];
                            $this->arResult["COMPETENCIES_RUK"][$key]["SHORT_NAME"] = empty($competence["ICON_CODE"]) ? $this->initShortCompetenceName($competence["REAL_NAME"]) : "";
                            $colors = (!empty($competence["ICON_COLOR"]) && $competence["STATUS"] === "CLOSED") ? explode("-", $competence["ICON_COLOR"]) : "";

                            $this->arResult["COMPETENCIES_RUK"][$key]["ICON_COLOR_1"] = is_array($colors) ? $colors[0] : "";
                            $this->arResult["COMPETENCIES_RUK"][$key]["ICON_COLOR_2"] = "";
                            $this->arResult["COMPETENCIES_RUK"][$key]["ICON_CODE"] = $competence["ICON_CODE"];
                        } else if (
                            ($this->ibPointsSotr[$pointSotr] === "p2" || $this->ibPointsSotr[$pointSotr] === "p3") &&
                            ($this->ibPointsRuk[$pointRuk] === "p2" || $this->ibPointsRuk[$pointRuk] === "p3")
                        ) {
                            $this->arResult["COMPETENCIES_RECEIVED"][] = $competence["REAL_ID"];
                        }
                    }
                }
            }
        }
    }

    /**
     * Retrieving the first two characters of a passed competency name
     *
     * @param string $fullName
     * @return string
     */
    private function initShortCompetenceName($fullName): string
    {
        $shortName = '';
        $pattern = '#[' . Loc::getMessage("INFO_COMPETENCIES_REG") . ']+#'.BX_UTF_PCRE_MODIFIER;
        if (preg_match_all($pattern, $fullName, $m)) {
            foreach ($m[0] as $word) {
                $shortName .= mb_strtoupper(mb_substr($word, 0, 1));
            }
        }

        return mb_substr($shortName, 0, 2);
    }

    /**
     * @return void
     */
    private function nextProgramInfo(): void
    {
        $programId = (int) $this->arResult["NEXT_PROGRAM"]["ID"];

        if (!empty($programId) && $programId > 0) {
            $dbRes = $this->ibProgramTemplClass::getList([
                "filter" => ["ID" => $programId],
                "select" => ["ID", "NAME","DEADLINE"]
            ]);

            if ($res = $dbRes->fetchAll()) {
                foreach ($res as $prog) {
                    $this->arResult["NEXT_PROGRAM"]["NAME"] = $prog["NAME"];
                    if($prog["IBLOCK_ELEMENTS_ELEMENT_PROGRAM_TEMPLATES_DEADLINE_VALUE"]) {
                        $this->arResult["NEXT_PROGRAM"]["PERIOD"] = array_key_exists((int) $prog["IBLOCK_ELEMENTS_ELEMENT_PROGRAM_TEMPLATES_DEADLINE_VALUE"], $this->ibIprPeriod) ? $this->ibIprPeriod[(int) $prog["IBLOCK_ELEMENTS_ELEMENT_PROGRAM_TEMPLATES_DEADLINE_VALUE"]] : "";
                    }
                }
            }
        }
    }

    /**
     * @throws \Bitrix\Main\IO\FileNotFoundException
     */
    public function executeComponent()
    {
        if ($this->prepareParams()) {
            $this->elementInfo();
            $this->competencesDivide();
            $this->userRole();
            $this->includeComponentTemplate();
        }
    }
}
