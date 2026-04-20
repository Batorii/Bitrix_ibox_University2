<?php

namespace IPR;

use Bitrix\Landing\Restriction,
    Bitrix\Landing\Transfer\Export,
    Bitrix\Landing\Transfer\Import,
    Bitrix\Main\Application,
    Bitrix\Main\Event,
    Bitrix\Main\Loader,
    Bitrix\Main\Localization\Loc;

Loc::loadMessages(__FILE__);

/**
 * Class RestConfiguration
 */
class RestConfiguration
{
    /**
    * Prefix code.
    */
    const PREFIX_CODE = "landing_";
    
    /**
    * If transfer are processing.
    * @var bool
    */
    protected static $processing = false;
    
    /**
    * Additional magic manifest.
    * @var array
    */
    private static $code = "landing_course";
    
    /**
    * With which entities we can work.
    * @var array
    */
    private static $entityList = [
        "LANDING" => 500
    ];


    /**
    * Builds manifests for each placement.
    * @param Event $event Event instance.
    * @return array
    */
    public static function onRestManifestHandler(Event $event): array
    {
        if (!Loader::includeModule("rest")) {
            return [];
        }
        
        $request = Application::getInstance()->getContext()->getRequest();
        $additional = $request->get("additional");
        $siteId = $additional["siteId"] ?? null;
        $manifestList[] = [
            "CODE" => self::$code,
            "VERSION" => 1,
            "ACTIVE" => "Y",
            "PLACEMENT" => [self::$code],
            "USES" => [self::$code, "app"],
            "DISABLE_CLEAR_FULL" => "Y",
            "DISABLE_NEED_START_BTN" => "Y",
            "COLOR" => "#ff799c",
            "ICON" => "/bitrix/images/landing/landing_transfer.svg",
            "TITLE" => Loc::getMessage("ITHIVE_REST_EXPORT_TITLE"),
            "EXPORT_TITLE_PAGE" => Loc::getMessage("ITHIVE_REST_EXPORT_TITLE"),
            "EXPORT_TITLE_BLOCK" => Loc::getMessage("ITHIVE_REST_EXPORT_TITLE"),
            "EXPORT_ACTION_DESCRIPTION" => Loc::getMessage("ITHIVE_REST_EXPORT_TITLE"),
            "IMPORT_TITLE_PAGE" => Loc::getMessage("ITHIVE_REST_EXPORT_TITLE"),
            "IMPORT_TITLE_BLOCK" => Loc::getMessage("ITHIVE_REST_EXPORT_TITLE"),
            "IMPORT_DESCRIPTION_UPLOAD" => Loc::getMessage("ITHIVE_REST_EXPORT_TITLE"),
            "IMPORT_DESCRIPTION_START" => " ",
            "IMPORT_INSTALL_FINISH_TEXT" => "",
            "IMPORT_TITLE_PAGE_CREATE" => Loc::getMessage("ITHIVE_REST_IMPORT_TITLE"),
            "REST_IMPORT_AVAILABLE" => "Y",
            "SITE_ID" => $siteId
        ];
        
        return $manifestList;
    }


    /**
    * Export step.
    * @param Event $event Event instance.
    * @return array|null
    */
    public static function onRestExportHandler(Event $event): ?array
    {
        if (!Loader::includeModule("rest") || !Loader::includeModule("landing")) {
            return null;
        }
        
        $code = $event->getParameter("CODE");
        $manifest = $event->getParameter("MANIFEST");
        $manifestList = [self::$code];
        $access = array_intersect($manifest["USES"], $manifestList);
        
        self::$processing = true;
        
        if (Restriction\Manager::isAllowed("limit_sites_transfer")) {
            if ($access && isset(static::$entityList[$code])) {
                return Export\Site::nextStep($event);
            }
        }
        
        return null;
    }


    /**
    * Preparing steps before export start.
    * @param Event $event Event instance.
    * @return array|null
    */
    public static function onRestSettingHandler(Event $event): ?array
    {
        if (!Loader::includeModule("rest") || !Loader::includeModule("landing")) {
            return null;
        }
        
        $code = $event->getParameter("CODE");
        $type = $event->getParameter("TYPE");
        
        self::$processing = true;
        
        if ($code === self::$code) {
            if ($type == "EXPORT") {
                return Export\Site::getInitManifest($event);
            } else if ($type == "IMPORT") {
                return Import\Site::getInitManifest($event);
            }
        }
        
        return null;
    }
}
