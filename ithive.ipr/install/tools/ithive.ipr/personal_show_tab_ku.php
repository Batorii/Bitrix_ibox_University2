<?php
require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php");

use Bitrix\Main\Application;
use Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;

Loc::loadMessages($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/ithive.ipr/tools/ithive.ipr/personal_show_tab_ku.php");

Loader::includeModule("ithive.ipr");

global $USER;

$request = Application::getInstance()->getContext()->getRequest();
$userId = $request->getPost("user_id");
$titlePage = Loc::getMessage("PERSONAL_TAB_KU_TITLE");

$responseData = ["canDisplay" => false];


if (\IPR\Position::CanView($userId)){
    $responseData["canDisplay"] = true;

    $responseData["html"] = <<<HTML
                        <div class="main-buttons-item " 
                             id="socialnetwork_profile_menu_user_${userId}_ku" 
                             data-disabled="false"
                             data-item='{"ID":"socialnetwork_profile_menu_user_${userId}_ku","ON_CLICK":"BX.SidePanel.Instance.open(\\u0027\\/company\\/personal\\/user\\/${userId}\\/ku\\/cabinet\\/\\u0027, { width: 1000})","TEXT":"${titlePage}"}'
                             data-top-menu-id="socialnetwork_profile_menu_user_${userId}"
                        >
                        <span class="main-buttons-item-link">
                            <span class="main-buttons-item-text">
                                <span class="main-buttons-item-text-title">
                                <span class="main-buttons-item-text-box">${titlePage}</span>
                            </span>
                            </span>
                        </span>
                    </div>

HTML;

}

echo \Bitrix\Main\Web\Json::encode($responseData);

