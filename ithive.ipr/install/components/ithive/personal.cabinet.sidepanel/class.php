<?php
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Engine\Contract\Controllerable;

class PersonalCabinetSidePanel extends \CBitrixComponent implements Controllerable
{

    public function configureActions()
    {

    }

    /**
     * @return mixed|void|null
     */
    public function executeComponent()
    {
        $this->includeComponentTemplate();
    }

}
