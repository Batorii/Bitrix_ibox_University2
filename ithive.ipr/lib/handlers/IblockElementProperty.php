<?php

namespace IPR\Handlers;

use Bitrix\Main\Config\Option;
use IPR\API\IprCompetence\IprCompetence;
use Bitrix\Iblock\Elements;

/**
 * Class IblockElementProperty
 *
 * @package IPR\Handlers
 */
class IblockElementProperty
{
    /**
     * onAfterIBlockElementSetPropertyValues handler
     *
     * @param $actionId
     * @param $iblockId
     * @param $propValues
     * @param $propertyCode
     *
     * @return void
     */
    public static function OnAfterIprActionUpdate($actionId, $iblockId, $propValues, $propertyCode): void
    {
        (int)$iblockIprActionId = Option::get("ithive.ipr", "ipr_iblock_actions_in_ipr");

        if ((int)$iblockId == $iblockIprActionId && $propertyCode === "DATE_CLOSED") {

            (int)$competenceId = \Bitrix\Iblock\Elements\ElementIthiveIprActionsTable::getByPrimary($actionId, [
                'select' => ["COMP_" => "COMP"]
            ])->fetch()["COMP_VALUE"];

            if ($competenceId == 0) {
                return;
            }

            $currentStatus = IprCompetence::$COMPETENCE_STATUS_NOT_RECEIVED;
            if (!empty($propValues[0])) {
                $currentStatus = IprCompetence::getStatusState($competenceId);
            }

            IprCompetence::setStatus($competenceId, $currentStatus);
        }
    }

}
