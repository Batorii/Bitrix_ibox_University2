<?php

namespace IPR\Handlers;

use Bitrix\Main\Config\Option;
use IPR\API\IprCompetence\IprCompetence;

/**
 * Class Tasks
 *
 * @package IPR\Handlers
 */
class Tasks
{
    /**
     * onTaskUpdate handler
     *
     * the handler responds to the completion of the task
     * and sets the completion date for the actions in the IPR
     * that are attached to this task
     *
     * @param int $taskId
     * @param array $arFields
     * @return void
     */
    public static function onTaskFinish(int $taskId, array $arFields): void
    {
        if ($arFields["STATUS"] == \CTasks::STATE_COMPLETED &&
            $arFields["STATUS"] != $arFields["META:PREV_FIELDS"]["STATUS"]
        ) {
            $dateClose = $arFields["CLOSED_DATE"];
        } elseif ($arFields["STATUS"] != \CTasks::STATE_COMPLETED &&
            $arFields["META:PREV_FIELDS"]["STATUS"] == \CTasks::STATE_COMPLETED
        ) {
            $dateClose = '';
        } else {
            return;
        }

        $iblockIprActionId = Option::get("ithive.ipr", "ipr_iblock_actions_in_ipr");

        $resTaskActions = \Bitrix\Iblock\Elements\ElementIthiveIprActionsTable::getList([
            'select' => ["ID", "COMP_" => "COMP"],
            'filter' => ["ACT_ID.VALUE" => $taskId, "TYPE.ITEM.XML_ID" => "task"]
        ]);

        while ($action = $resTaskActions->fetch()) {
            \CIBlockElement::SetPropertyValues($action["ID"], $iblockIprActionId, $dateClose, "DATE_CLOSED");
        }
    }
}
