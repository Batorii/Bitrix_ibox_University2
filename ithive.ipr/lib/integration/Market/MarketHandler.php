<?php
namespace IPR\Integration\Market;
use Bitrix\Main\EventManager;

/**
 * Class MarketHandler
 */
class MarketHandler
{
    protected static string $MODULE_NAME = 'ithive.ipr';

    protected static int $PARTNER_ID = 317080;

    /**
     *
     * @param $params array
     * @return array
     */
    public static function executePartnerREST(array $params): array
    {
        $queryUrl = 'https://partners.1c-bitrix.ru/rest/';
        $queryData = http_build_query( $params);

        $http=new \Bitrix\Main\Web\HttpClient(array('disableSslVerification'=> true));

        $res = $http->post($queryUrl, $queryData);
        $result = json_decode($res, true);
        return $result;
    }

    /**
     *check coupon
     * @return bool
     */
    public static function checkLibraryLicense()
    {
        require_once($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/classes/general/update_client.php");
        $activateLicense = true;
        $licenseKey = \CUpdateClient::GetLicenseKey();

        $couponInfo =  self::executePartnerREST([
            "action" => "marketplace.product.self.check",
            "partnerId" => self::$PARTNER_ID   ,
            "auth" => md5($licenseKey  ."|". 'marketplace.product.self.check'   ."|".   self::$PARTNER_ID ."|". 'wehive.digital' ),
            'key' => $licenseKey,
            'code' => 'ithive.library'
        ]);

        if (!$couponInfo['error'] && $couponInfo['result']['isPaid'] === 1) {
            $activateLicense = false;
        }
        return $activateLicense;
    }

    /**
     *
     *
     * @return void
     */
    public static function activateLibraryModule() {
        $shouldActivate = self::checkLibraryLicense();

        if(!$shouldActivate) {
            return;
        }

        require_once($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/classes/general/update_client.php");
        $partnerData = self::executePartnerREST([
            'key' =>\CUpdateClient::GetLicenseKey(), "action" => "key.info",
            "partnerId" => self::$PARTNER_ID,
            "auth" => md5(\CUpdateClient::GetLicenseKey()."|". "key.info" ."|". self::$PARTNER_ID ."|". 'wehive.digital'  )
        ]);

        $clientAdd =  self::executePartnerREST([
            'key' =>\CUpdateClient::GetLicenseKey(), "action" => "marketplace.client.add",
            'code' => 'ithive.library',
            "partnerId" => self::$PARTNER_ID,
            "auth" => md5(\CUpdateClient::GetLicenseKey()."|". 'ithive.library'."|". "marketplace.client.add" ."|". self::$PARTNER_ID ."|". 'wehive.digital'  )
        ]);

        $clientName = $partnerData["result"]["CLIENT"];
        $clientEmail = $partnerData["result"]["CLIENT_EMAIL"];

        $couponAdd = self::executePartnerREST([
            "action" => "marketplace.coupon.add",
            "partnerId" => self::$PARTNER_ID,
            "auth" => md5('ithive.library' ."|". "marketplace.coupon.add"."|".   self::$PARTNER_ID ."|". 'wehive.digital' ),
            'code' => 'ithive.library',
            'name' => $clientName,
            'email' => $clientEmail,
            'active' => 'Y',
            'prolongation' => 'N',
            'sendCouponToBuyer' => 'Y'
        ]);

        if($couponAdd["result"]["coupon"]) {
            $errString ='';
            $updateRes = \CUpdateClient::ActivateCoupon($couponAdd["result"]["coupon"],$errString,false, "N" );
        }
    }

    /**
     *
     *
     * @return string|void
     */
    private static function updateModule() {
        require_once($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/classes/general/update_client_partner.php");
        require_once($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_admin_before.php");

        @set_time_limit(0);
        ini_set("track_errors", "1");
        ignore_user_abort(true);

        IncludeModuleLangFile(__FILE__);

        $errorMessage = "";

        $stableVersionsOnly = \COption::GetOptionString("main", "stable_versions_only", "Y");

        $queryType = "M";

        $arRequestedModules = array();
        if (array_key_exists("reqm", $_REQUEST))
        {
            $arRequestedModulesTmp = explode(",", $_REQUEST["reqm"]);
            for ($i = 0, $cnt = count($arRequestedModulesTmp); $i < $cnt; $i++)
                if (!in_array($arRequestedModulesTmp[$i], $arRequestedModules))
                    $arRequestedModules[] = $arRequestedModulesTmp[$i];
        }
        else
        {
            $arRequestedModules = \CUpdateClientPartner::GetRequestedModules($_REQUEST["addmodule"]);
        }

        \COption::SetOptionString("main", "update_system_update", Date($GLOBALS["DB"]->DateFormatToPHP(\CSite::GetDateFormat("FULL")), time()));

        /************************************/
        $arUpdatedModulesList = array();

        $arUpdateDescription = array();

        $loadResult = \CUpdateClientPartner::LoadModulesUpdates($errorMessage, $arUpdateDescription, LANG, $stableVersionsOnly, $arRequestedModules, array_key_exists("reqm", $_REQUEST));

        if ($loadResult == "S")
        {
            \CUpdateClientPartner::AddMessage2Log("LoadModulesUpdates-Step", "LMU01");

            $message = "";
            if (isset($arUpdateDescription["DATA"]["#"]["ITEM"]))
            {
                for ($i = 0, $cnt = count($arUpdateDescription["DATA"]["#"]["ITEM"]); $i < $cnt; $i++)
                {
                    if ($message <> '')
                        $message .= ", ";
                    $message .= $arUpdateDescription["DATA"]["#"]["ITEM"][$i]["@"]["NAME"];
                    if ($arUpdateDescription["DATA"]["#"]["ITEM"][$i]["@"]["VALUE"] <> '')
                        $message .= " (".$arUpdateDescription["DATA"]["#"]["ITEM"][$i]["@"]["VALUE"].")";
                }
            }

            return ("STP0|".$message);
        }
        elseif ($loadResult == "E")
        {
            if ($errorMessage == '')
                $errorMessage = "[CL02] ".GetMessage("SUPC_ME_PACK");
            \CUpdateClientPartner::AddMessage2Log($errorMessage, "CL02");
        }
        elseif ($loadResult == "F")
        {
            \CUpdateClientPartner::AddMessage2Log("Finish - NOUPDATES", "STEP");
            return ("FIN");
        }

        if ($errorMessage == '')
        {
            $temporaryUpdatesDir = "";
            if (!\CUpdateClientPartner::UnGzipArchive($temporaryUpdatesDir, $errorMessage, true))
            {
                $errorMessage .= "[CL02] ".GetMessage("SUPC_ME_PACK").". ";
                \CUpdateClientPartner::AddMessage2Log(GetMessage("SUPC_ME_PACK"), "CL02");
            }
        }

        if ($errorMessage == '')
        {
            if (!\CUpdateClientPartner::CheckUpdatability($temporaryUpdatesDir, $errorMessage))
            {
                $errorMessage .= "[CL03] ".GetMessage("SUPC_ME_CHECK").". ";
                \CUpdateClientPartner::AddMessage2Log(GetMessage("SUPC_ME_CHECK"), "CL03");
            }
        }

        $arStepUpdateInfo = $arUpdateDescription;

        if ($errorMessage == '')
        {
            if (isset($arStepUpdateInfo["DATA"]["#"]["ERROR"]))
            {
                for ($i = 0, $cnt = count($arStepUpdateInfo["DATA"]["#"]["ERROR"]); $i < $cnt; $i++)
                    $errorMessage .= "[".$arStepUpdateInfo["DATA"]["#"]["ERROR"][$i]["@"]["TYPE"]."] ".$arStepUpdateInfo["DATA"]["#"]["ERROR"][$i]["#"];
            }
        }

        $arItemsUpdated = array();
        $arItemsUpdatedDescr = array();
        if ($errorMessage == '')
        {
            if (isset($arStepUpdateInfo["DATA"]["#"]["ITEM"]))
            {
                for ($i = 0, $cnt = count($arStepUpdateInfo["DATA"]["#"]["ITEM"]); $i < $cnt; $i++)
                {
                    $arItemsUpdated[$arStepUpdateInfo["DATA"]["#"]["ITEM"][$i]["@"]["NAME"]] = $arStepUpdateInfo["DATA"]["#"]["ITEM"][$i]["@"]["VALUE"];
                    $arItemsUpdatedDescr[$arStepUpdateInfo["DATA"]["#"]["ITEM"][$i]["@"]["NAME"]] = $arStepUpdateInfo["DATA"]["#"]["ITEM"][$i]["@"]["DESCR"];
                }
            }
        }

        if ($errorMessage == '')
        {
            if (isset($arStepUpdateInfo["DATA"]["#"]["NOUPDATES"]))
            {
                \CUpdateClientPartner::ClearUpdateFolder($_SERVER["DOCUMENT_ROOT"]."/bitrix/updates/".$temporaryUpdatesDir);
                \CUpdateClientPartner::AddMessage2Log("Finish - NOUPDATES", "STEP");
            }
            else
            {
                if (!\CUpdateClientPartner::UpdateStepModules($temporaryUpdatesDir, $errorMessage))
                {
                    $errorMessage .= "[CL04] ".GetMessage("SUPC_ME_UPDATE").". ";
                    \CUpdateClientPartner::AddMessage2Log(GetMessage("SUPC_ME_UPDATE"), "CL04");
                }

                if ($errorMessage <> '')
                {
                    \CUpdateClientPartner::AddMessage2Log("Error: ".$errorMessage, "UPD_ERROR");
                }
                else
                {
                    $bFirst = true;

                    foreach ($arItemsUpdated as $key => $value)
                    {
                        $strModuleDescr = "";
                        if ($arItemsUpdatedDescr[$key] <> '')
                        {
                            $strModuleDescr = "<br>".htmlspecialcharsback($arItemsUpdatedDescr[$key]);
                            $strModuleDescr = preg_replace("#</?pre>#i", " ", $strModuleDescr);
                            $strModuleDescr = preg_replace("/[\s\n\r]+/", " ", $strModuleDescr);
                            $strModuleDescr = addslashes($strModuleDescr);
                        }

                        \CUpdateClientPartner::AddMessage2Log("Updated: ".$key.(($value <> '') ? " (".$value.")" : "").$strModuleDescr, "UPD_SUCCESS");
                        if(\COption::GetOptionString("main", "event_log_marketplace", "Y") === "Y")
                            \CEventLog::Log("INFO", "MP_MODULE_DOWNLOADED", "main", $key, $value);
                        $bFirst = false;
                    }
                }
            }
        }
        else
        {
            \CUpdateClientPartner::AddMessage2Log("Error: ".$errorMessage, "UPD_ERROR");
        }

    }

    /**
     *
     * @return void
     */
    public static function downloadHelperModule(string $moduleName) {
        require_once($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/classes/general/update_client_partner.php");

        $strError_tmp = "";
        $arClientModules = \CUpdateClientPartner::GetCurrentModules($strError_tmp);
        $errorMessage = "";
        $stableVersionsOnly = \COption::GetOptionString("main", "stable_versions_only", "Y");

        $arRequestedModules = array($moduleName);
        $arUpdateList = \CUpdateClientPartner::GetUpdatesList($errorMessage, LANG, $stableVersionsOnly, $arRequestedModules);

        if ($arUpdateList)
        {
            if (isset($arUpdateList["MODULE"]) && is_array($arUpdateList["MODULE"]))
                $countModuleUpdates = count($arUpdateList["MODULE"]);
            if ($countModuleUpdates > 0)
            {
                for ($i = 0, $cnt = count($arUpdateList["MODULE"]); $i < $cnt; $i++)
                {
                    if($arUpdateList["MODULE"][$i]["@"]["ID"] == $moduleName) {
                        if (isset($arUpdateList["MODULE"][$i]["#"]["VERSION"]))
                            $countTotalImportantUpdates += count($arUpdateList["MODULE"][$i]["#"]["VERSION"]);
                    }
                }
            }
        }
        for ($i = 0; $i <= $countTotalImportantUpdates; $i++) {
            bitrix_sessid_get();
            $_REQUEST["reqm"] = $moduleName;

            self::updateModule();
            self::updateModule();
        }
    }

    /**
     *
     * @return void
     */
    public static function activateLicense() {
        self::activateLibraryModule();
    }

}