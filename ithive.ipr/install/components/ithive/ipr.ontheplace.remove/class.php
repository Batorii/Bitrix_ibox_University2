<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Main\Engine\Contract\Controllerable;
use Bitrix\Main\Error;
use Bitrix\Main\Errorable;
use Bitrix\Main\ErrorableImplementation;
use Bitrix\Main\ErrorCollection;
use Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;
use IPR\API\IprRmAction\IprRmAction;
use IPR\Helpers\User;

class IprOntheplaceRemove extends CBitrixComponent implements Controllerable, Errorable
{
    use ErrorableImplementation;

    public function __construct($component = null)
    {
        parent::__construct($component);

        $this->errorCollection = new ErrorCollection([]);

        Loader::includeModule('ithive.ipr');
    }

    public function onPrepareComponentParams($arParams)
    {
        $arParams['ID'] = intval($arParams['ID']);

        return parent::onPrepareComponentParams($arParams);
    }

    public function removeAction($id)
    {
        if (User::canDeleteIprRmAction($id)) {
            IprRmAction::delete($id);
        } else {
            $this->errorCollection->setError(new Error(Loc::getMessage('IOR_REMOVE_ACCESS_DENIED')));
        }
    }

    public function executeComponent()
    {
        $this->prepareResult();
        $this->includeComponentTemplate();
    }

    protected function prepareResult()
    {
        $item = $this->getCompetencyItem();

        $this->arResult = [
            'ITEM' => $item,
            'IS_ITEM_FOUND' => $item['id'] > 0,
            'CAN_REMOVE' => User::canDeleteIprRmAction($item['id']),
        ];
    }

    protected function getCompetencyItem()
    {
        $id = intval($this->arParams['ID']);

        $item = IprRmAction::getByID($id);

        return [
            'id' => $item['ID'],
            'name' => $item['NAME'],
            'iprs' => IprRmAction::getDependedIprs($id),
            'requiredIds' => $item['REQUIRED_VALUE'] ?? [],
            'recommendedIds' => $item['RECOMMENDED_VALUE'] ?? [],
        ];
    }

    public function configureActions()
    {
        return [
            'remove' => [
                'prefilters' => [],
                'postfilters' => [],
            ],
        ];
    }
}