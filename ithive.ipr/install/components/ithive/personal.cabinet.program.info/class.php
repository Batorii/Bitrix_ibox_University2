<?php

use Bitrix\Main\Config\Option;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Engine\Contract\Controllerable;
use IPR\Element;
use IPR\Position;
use Ipr\API\Ipr\Ipr;
use Bitrix\Main\Type\DateTime;

class PersonalCabinetProgramInfo extends \CBitrixComponent implements Controllerable
{
    protected Position $positionObj;

    public function __construct($component = null)
    {
        parent::__construct($component);
        $this->positionObj = new Position();
        $this->arResult["WAYS_FOR_DEVELOPMENT"] = [];
        $this->arResult['USER_CURRENT_POSITION'] = [];
    }

    public function configureActions()
    {

    }



    /**
     * @return void
     */
    private function getUserPosition()
    {
        $this->arResult['USER_CURRENT_POSITION'] = $this->positionObj->GetUserPosition($this->arParams['USER_ID']);
    }

    /**
     * @return void
     * @throws \Bitrix\Main\ArgumentException
     * @throws \Bitrix\Main\ObjectPropertyException
     * @throws \Bitrix\Main\SystemException
     */
    private function getWaysOfDevelopment()
    {
        global $USER;

        $this->arResult['USER_MANAGER'] = \IPR\Element::getUserManager($this->arParams['USER_ID']);
        $groupHr = Option::get("ithive.ipr", "ipr_group");

        $groupsCanCreatePis = unserialize(Option::get("ithive.ipr", "access_to_pis"));
        $groupsCanCreateIpr = unserialize(Option::get("ithive.ipr", "access_to_ipr"));
        $arUserGroups = CUser::GetUserGroup($USER->GetID());

        if (empty($groupsCanCreatePis)) {
            $groupsCanCreatePis = [];
        }

        if (empty($groupsCanCreateIpr)) {
            $groupsCanCreateIpr = [];
        }

        if (Option::get("ithive.ipr", "use_pis") === "Y" &&
            (
                $USER->isAdmin() // User is admin
                || CSite::InGroup([$groupHr]) // User in group HR
                || $USER->GetID() == $this->arResult['USER_MANAGER'] // Current user and user manager one person
                || $this->userCanCreateProgramForSelf($arUserGroups, $groupsCanCreatePis) // User in group - who can create program for self
            )
        ) {
            $this->arResult['WAYS_FOR_DEVELOPMENT'][] = [
                "NAME" => Loc::getMessage("TITLE_PIS_PROGRAM"),
                "TYPE" => "PIS",
                "SETTINGS" => [
                    "TYPE" => "pis",
                    "USER_ID" => $this->arParams['USER_ID'],
                ],
                "LINK" => "/bitrix/components/ithive/ipr.list/templates/.default/iprAdd.php"
            ];
        }

        if (
            $USER->isAdmin() // User is admin
            || CSite::InGroup([$groupHr]) // User in group HR
            || $USER->GetID() == $this->arResult['USER_MANAGER'] // Current user and user manager one person
            || $this->userCanCreateProgramForSelf($arUserGroups, $groupsCanCreateIpr) // User in group - who can create program for self
        )
        {
            $this->arResult["WAYS_FOR_DEVELOPMENT"][] = [
                "NAME" => Loc::getMessage("TITLE_PROGRAMS_DEVELOPMENT"),
                "TYPE" => "IPR",
                "SETTINGS" => [
                    "TYPE" => "ipr",
                    "USER_ID" => $this->arParams['USER_ID'],
                ],
                "LINK" => "/bitrix/components/ithive/ipr.list/templates/.default/iprAdd.php"
            ];
            $this->arResult["WAYS_FOR_DEVELOPMENT"][] = [
                "NAME" => Loc::getMessage("TITLE_FREE_COMPETENCIES"),
                "TYPE" => "FREE",
                "SETTINGS" => [
                    "TYPE" => "free",
                    "USER_ID" => $this->arParams['USER_ID'],
                ],
                "LINK" => "/bitrix/components/ithive/ipr.list/templates/.default/iprAdd.php"
            ];
        }

        if (isset($this->arResult["USER_CURRENT_POSITION"]["NAME"]) &&
            (
                $USER->isAdmin() // User is admin
                || CSite::InGroup([$groupHr]) // User in group HR
                || $USER->GetID() == $this->arResult['USER_MANAGER'] // Current user and user manager one person
                || $this->userCanCreateProgramForSelf($arUserGroups, $groupsCanCreateIpr) // User in group - who can create program for self
            )
        )
        {
            $arPositionsIdInActiveIprs = [];
            $activeIprsToPositions = \Ipr\API\Ipr\Ipr::getActiveIprsToPosition((int)$this->arParams['USER_ID']);
            foreach ($activeIprsToPositions as $ipr) {
                $arPositionsIdInActiveIprs[] = $ipr["PROPERTY_TARGET_POSITION_VALUE"];
            }
            $activePosition = Position::getListD7([], "NAME");

            if (
                !in_array($this->arResult['USER_CURRENT_POSITION']["ID"], $arPositionsIdInActiveIprs) &&
                array_key_exists($this->arResult['USER_CURRENT_POSITION']["ID"], $activePosition)
            ) {
                $this->arResult["WAYS_FOR_DEVELOPMENT"][] = [
                    "NAME" => Loc::getMessage("TITLE_IPR_FROM_CURRENT_POSITION"),
                    "TYPE" => "CURRENT_POSITION",
                    "SETTINGS" => [
                        "TYPE" => "position",
                        "TARGET_POSITION" => $this->arResult['USER_CURRENT_POSITION']["ID"],
                        "TARGET_POSITION_NAME" => $this->arResult['USER_CURRENT_POSITION']["NAME"],
                        "USER_ID" => $this->arParams['USER_ID'],
                    ],
                    "LINK" => "/bitrix/components/ithive/ipr.list/templates/.default/iprAdd.php"
                ];
            }

            $userProspectPositions = $this->positionObj->GetUserProspectPositions($this->arParams['USER_ID']);
            foreach ($userProspectPositions as $positionId => $position) {
                if (in_array($positionId, $arPositionsIdInActiveIprs)) {
                    unset($userProspectPositions[$positionId]);
                }
            }
            if (!empty($userProspectPositions)) {
                foreach ($userProspectPositions as $id => $position) {
                    if (array_key_exists($id, $activePosition)) {
                        $this->arResult["WAYS_FOR_DEVELOPMENT"][] = [
                            "NAME" => $position["NAME"],
                            "TYPE" => "POSITION",
                            "SETTINGS" => [
                                "TYPE" => "position",
                                "TARGET_POSITION" => $id,
                                "TARGET_POSITION_NAME" => $position["NAME"],
                                "USER_ID" => $this->arParams['USER_ID'],
                            ],
                            "LINK" => "/bitrix/components/ithive/ipr.list/templates/.default/iprAdd.php"
                        ];
                    }
                }
            }
        }

        if (empty($this->arResult['WAYS_FOR_DEVELOPMENT'])) {
            $this->arResult["START_DISABLED"] = "Y";
        }
    }

    /**
     * Check - user can create program for self
     *
     * @param array $arUserGroups - user groups
     * @param array $arOptionGroup - option group (can be: access_to_ipr OR access_to_pis)
     * @return bool
     */
    private function userCanCreateProgramForSelf(array $arUserGroups, array $arOptionGroup): bool
    {
        if (
            !empty(array_intersect($arUserGroups, $arOptionGroup))
            &&
            $this->arParams['USER_ID'] == $GLOBALS['USER']->GetID()
        ) {
            return true;
        } else {
            return false;
        }
    }

    /**
     * @return void
     * @throws \Bitrix\Main\LoaderException
     * @throws \Bitrix\Main\ObjectException
     */
    public function prepareUserPrograms(): void
    {
        $statusFinishedId = Ipr::getIblockIprPropertyStatusId("FINISHED");
        $this->arResult["COUNT_ACTIVE_PROGRAMS"] = 0;
        $programsStatuses = [];
        if (!empty($this->arParams["FILTER_PROGRAMS_ONLY_STATUSES"])) {
            foreach ($this->arParams["FILTER_PROGRAMS_ONLY_STATUSES"] as $statusName)
            $programsStatuses[] = $statusName;
        } else {
            $programsStatuses = ["NEW", "SOGL", "WORK", 'SOGL_RES'];
        }
        $this->arResult["USER_PROGRAMS"] = Ipr::getUserPrograms($this->arParams['USER_ID'], $programsStatuses);

        foreach ($this->arResult["USER_PROGRAMS"] as $key => &$program) {
            $program["PERCENT_PROGRAM"] = (int)\IPR\Action::getIprActionsPercent($program["ID"]);

            if ($program["PROPERTY_STATUS_ENUM_ID"] == $statusFinishedId) {
                $program["IS_FINISHED"] = "Y";
            } else {
                $programFinishDate = new DateTime($program["PROPERTY_FINISH_DATE_VALUE"]);
                $programFinishDate = $programFinishDate->getTimestamp();

                $currentDate = new DateTime();
                $currentDate = $currentDate->getTimestamp();

                if ($programFinishDate < $currentDate) {
                    $program["PROGRAM_OVERDUE"] = "Y";
                }

                $this->arResult["COUNT_ACTIVE_PROGRAMS"]++;
            }
        }

        if ($this->arResult["COUNT_ACTIVE_PROGRAMS"] >= Option::get("ithive.ipr", "count_of_possible_programs")) {
            $this->arResult["START_DISABLED"] = "Y";
        }
    }

    /**
     * @return mixed|void|null
     * @throws \Bitrix\Main\ArgumentException
     * @throws \Bitrix\Main\ObjectPropertyException
     * @throws \Bitrix\Main\SystemException
     * @throws \Bitrix\Main\LoaderException
     */
    public function executeComponent()
    {
        $this->prepareUserPrograms();
        $this->getUserPosition();
        if (empty($this->arResult["STARTED_PROGRAM"])) {
            $this->getWaysOfDevelopment();
        }

        $this->includeComponentTemplate();
    }

}
