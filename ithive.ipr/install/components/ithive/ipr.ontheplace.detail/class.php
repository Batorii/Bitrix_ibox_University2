<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;
use IPR\Helpers\User;

class IprOtherplaceDetail extends CBitrixComponent
{
    public function __construct($component = null)
    {
        parent::__construct($component);

        Loader::includeModule('ithive.ipr');
    }

    public function onPrepareComponentParams($arParams)
    {
        $arParams['ID'] = intval($arParams['ID']);

        $this->arParams = $arParams;

        return parent::onPrepareComponentParams($arParams);
    }

    public function executeComponent()
    {
        $this->prepareResult();
        $this->includeComponentTemplate();
    }

    protected function prepareResult()
    {
        $item = $this->getCompetencyItem();
        $item['PRIVATE_VALUE_HTML'] = '';
        if ($userId = $item['PRIVATE_VALUE']) {
            $user = \Bitrix\Main\UserTable::getRow([
                'select' => [
                    'ID',
                    'NAME',
                    'LAST_NAME',
                    'SECOND_NAME',
                    'LOGIN',
                    'WORK_POSITION',
                    'PERSONAL_GENDER',
                ],
                'filter' => [
                    '=ID' => $userId,
                ],
            ]);

            $item['PRIVATE_VALUE_HTML'] = Loc::getMessage('IOD_PRIVATE_VALUE_TEMPLATE', [
                '#URL#' => Loc::getMessage('IOD_USER_URL_TEMPLATE', [
                    '#USER_ID#' => $userId,
                ]),
                '#FULL_NAME#' => CUser::FormatName(CSite::GetNameFormat(), $user, true, false),
            ]);
        }

        $this->arResult = [
            'ITEM' => $item,
            'IS_ITEM_FOUND' => $item['ID'] > 0,
            'CAN_READ' => User::canReadIprRmAction($item['ID']),
            'CAN_EDIT' => User::canEditIprRmAction($item['ID']),
            'CAN_DELETE' => User::canDeleteIprRmAction($item['ID']),
        ];
    }

    protected function getCompetencyItem()
    {
        $id = $this->arParams['ID'];

        $item = \IPR\Api\IprRmAction\IprRmAction::getByID($id);
        $item['PREVIEW_TEXT_HTML'] = $item['PREVIEW_TEXT'] ? \IPR\Helpers\Text::replaceLinksToHtml($item['PREVIEW_TEXT']) : "";

        return $item;
    }
}