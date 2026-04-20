<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Main\Config\Option;
use Bitrix\Main\Engine\Contract\Controllerable;
use Bitrix\Main\Engine\CurrentUser;
use Bitrix\Main\Error;
use Bitrix\Main\Errorable;
use Bitrix\Main\ErrorableImplementation;
use Bitrix\Main\ErrorCollection;
use Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;
use IPR\Api\IprRmAction\IprRmAction;

class IprOtherplaceEdit extends CBitrixComponent implements Controllerable, Errorable
{
    use ErrorableImplementation;

    protected $iblockId;
    protected $currentUserId;

    public function __construct($component = null)
    {
        parent::__construct($component);

        Loader::includeModule('iblock');
        Loader::includeModule('ithive.ipr');

        $this->iblockId = Option::get('ithive.ipr', 'ipr_iblock_actions_in_ipr');
        $this->currentUserId = CurrentUser::get()->getId();

        $this->errorCollection = new ErrorCollection([]);
    }

    public function configureActions()
    {
        return [
            'save' => [
                'prefilters' => [],
                'postfilters' => [],
            ],
        ];
    }

    public function onPrepareComponentParams($arParams)
    {
        $arParams['ID'] = intval($arParams['ID']);

        $this->arParams = $arParams;

        return parent::onPrepareComponentParams($arParams);
    }

    public function saveAction()
    {
        $id = $this->request->get('id');

        if ($id) {
            $item = IprRmAction::getByID($id);
            if (!$item) {
                $this->errorCollection->setError(new Error(Loc::getMessage('IOF_ITEM_NOT_FOUND')));
                return;
            }
        }

        if (!\IPR\Helpers\User::canEditIprRmAction($id, $this->currentUserId)) {
            $this->errorCollection->setError(new Error(Loc::getMessage('IOF_EDIT_ACCESS_DENIED')));
            return;
        }

        $data = [
            'name' => $this->request->get('name'),
            'description' => $this->request->get('description'),
            'userId' => $this->request->get('userId'),
            'requiredIds' => $this->request->get('requiredIds'),
            'recommendedIds' => $this->request->get('recommendedIds'),
        ];

        $result = $id == 0
            ? IprRmAction::add($data)
            : IprRmAction::update($id, $data);

        if (!$result->isSuccess()) {
            $this->errorCollection->add($result->getErrors());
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

        $id = intval($this->arParams['ID']);

        $this->arResult = [
            'ITEM' => $item,
            'ITEM_FOUND' => $item['ID'] > 0,
            'IS_NEW' => $id == 0,
            'CAN_EDIT' => \IPR\Helpers\User::canEditIprRmAction($id, $this->currentUserId),
            'CAN_DELETE' => \IPR\Helpers\User::canDeleteIprRmAction($id, $this->currentUserId),
        ];
    }

    protected function getCompetencyItem()
    {
        $id = intval($this->arParams['ID']);

        return IprRmAction::getByID($id);
    }
}