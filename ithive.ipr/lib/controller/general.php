<?php

namespace IPR\Controller;

use Bitrix\Main\Engine\Controller;
use Bitrix\Main\Engine\Response\Component;
use IPR\Integration\Market\MarketHandler;

class General extends Controller
{
    const MODULE_ID = 'ithive.ipr';
    const MODULE_ID_LIBRARY = 'ithive.library';

    /**
     * Get component from ajax
     *
     * @param string $componentName - component name
     * @param string $componentTemplate - component template
     * @param array $componentParams - component params
     * @return Component
     */
    public function getComponentAction(string $componentName, string $componentTemplate = '', array $componentParams = []): Component
    {
        if ($componentName === '') {
            die('Component name not set');
        }

        return new Component(
            $componentName,
            $componentTemplate,
            $componentParams
        );
    }

    /**
     * Get user data
     *
     * @param int|string $userId - user id
     * @param array $arFieldsNeedle - fields name
     * @return array|false
     */
    public function getUserDataAction($userId, array $arFieldsNeedle = [])
    {
        $arResult = [];

        $rsUser = \CUser::GetByID($userId);
        $arUser = $rsUser->Fetch();
        if (count($arFieldsNeedle) > 0) {
            foreach ($arFieldsNeedle as $fieldName)
            {
                $arResult[$fieldName] = $arUser[$fieldName];
            }
        } else {
            $arResult = $arUser;
        }

        return $arResult;
    }

    /**
     * checkHandler activate coupon click bnt on bitrix/admin/update_system_partner.php page
     * @return void
     */
    public static function activateMarketCupounHandlerAction() {
        $moduleMode =  \CModule::IncludeModuleEx(self::MODULE_ID);
        $moduleModeLibrary =  \CModule::IncludeModuleEx(self::MODULE_ID_LIBRARY);
        if ($moduleMode !== MODULE_DEMO && ($moduleModeLibrary === MODULE_DEMO || $moduleModeLibrary === MODULE_DEMO_EXPIRED)) {
            MarketHandler::activateLibraryModule();
        }
    }
}
