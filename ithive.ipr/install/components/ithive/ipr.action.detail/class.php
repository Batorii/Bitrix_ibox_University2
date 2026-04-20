<?php

/** @var CBitrixComponent $this */
/** @var array $this ->arParams */
/** @var array $this ->arResult */
/** @var string $componentPath */
/** @var string $componentName */
/** @var string $componentTemplate */
/** @global CDatabase $DB */
/** @global CUser $USER */
/** @global CMain $APPLICATION */

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

use IPR\Competency;

class IprActionDetailComponent extends CBitrixComponent
{
    // region Common

    /**
     * Execute component
     *
     * @return mixed|void|null
     */
    public function executeComponent()
    {
        $this->arResult['ACTION_DATA'] = self::getActionData($this->arParams['ACTION_ID']);
        if (
            $this->arResult['ACTION_DATA']['PREVIEW_TEXT_TYPE'] === 'text'
            &&
            self::checkLinks($this->arResult['ACTION_DATA']['PREVIEW_TEXT'])
        ) {
            $this->arResult['ACTION_DATA']['PREVIEW_TEXT'] = htmlspecialcharsBack(
                $this->arResult['ACTION_DATA']['PREVIEW_TEXT']
            );
        }
        if ($this->arParams['IS_MOBILE']) {
            $this->arResult['COMPETENCE_TITLE'] = Competency::GetByID($this->arParams['COMPETENCE_ID'])['NAME'];
        }
        $this->includeComponentTemplate();
    }

    // endregion

    // region Logic

    /**
     * Get action data
     *
     * @param $actionId
     * @return mixed
     */
    private static function getActionData($actionId)
    {
        $res = CIBlockElement::GetList([],['ID' => $actionId],false,false)->GetNextElement();
        $actionData = $res->GetFields();
        $actionData['PROPS'] = $res->GetProperties();
        if(!empty($actionData['PROPS']['PRIVATE']['VALUE'])){
            $actionData['PROPS']['PRIVATE']['USER_NAME'] = \IPR\Action::getFormattedUserName($actionData['PROPS']['PRIVATE']['VALUE']);
        }
        return $actionData;
    }

    /**
     * Check links existing
     *
     * @param $detailText
     * @return bool
     */
    private static function checkLinks($detailText): bool
    {
        return strpos($detailText, 'href') !== false;
    }

    // endregion

}