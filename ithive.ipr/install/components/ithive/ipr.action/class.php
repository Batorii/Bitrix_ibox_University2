<?php

use Bitrix\Main\Engine\Contract\Controllerable,
    Bitrix\Main\Engine\CurrentUser,
    IPR\Action;

class IprAction extends \CBitrixComponent implements Controllerable
{
    /**
     * @return array|void
     */
    public function configureActions()
    {

    }

    /**
     * @return mixed|void|null
     */
    public function executeComponent()
    {
        $this->userCanEdit();
        $this->includeComponentTemplate();
    }

    /**
     * @return null
     */
    private function userCanEdit()
    {
        $curUser = CurrentUser::get();
        $userId = $curUser->getId();
        $arCurrentUserGroups = $curUser->getUserGroups();
        $this->arResult["USER_CAN_EDIT"] = Action::checkUserIPRGroupOrAdmin();
        $this->arResult["USER_CAN_EDIT_UP"] = ((int) $userId === (int) $this->arParams["CUR_MANAGER"]) ? true : false;
    }
}
