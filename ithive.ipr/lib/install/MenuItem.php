<?
namespace IPR\Install;

use Bitrix\Main\Localization\Loc,
    Bitrix\Main\Loader;

/**
 * Class for creating left menu items
 */
class MenuItem
    implements InstallInterface
{

    public static function getItems()
    {
        return [
            [
                Loc::getMessage("ITHIVE_IPR_INSTALL_MENU_TITLE"),
                "/university/",
                [],
                [],
                ""
            ]
        ];
    }

    /**
     * @param $menuFile
     * @param $menuItem
     * @param $siteID
     * @param int $pos
     */
    public static function AddMenuItem($menuFile, $menuItem, $siteID, $pos = -1)
    {
        if (\CModule::IncludeModule('fileman'))
        {
            $arResult = \CFileMan::GetMenuArray($_SERVER["DOCUMENT_ROOT"].$menuFile);
            $arMenuItems = $arResult["aMenuLinks"];
            $menuTemplate = $arResult["sMenuTemplate"];

            $bFound = false;
            foreach($arMenuItems as $item)
                if($item[1] == $menuItem[1])
                    $bFound = true;

            if(!$bFound)
            {
                if($pos<0 || $pos>=count($arMenuItems))
                    $arMenuItems[] = $menuItem;
                else
                {
                    for($i=count($arMenuItems); $i>$pos; $i--)
                        $arMenuItems[$i] = $arMenuItems[$i-1];

                    $arMenuItems[$pos] = $menuItem;
                }

                \CFileMan::SaveMenu(Array($siteID, $menuFile), $arMenuItems, $menuTemplate);
            }
        }
    }

    /**
     * @param $menuFile
     * @param $menuItem
     * @param $siteID
     * @param int $pos
     */
    public static function DelMenuItem($menuFile, $menuItem, $siteID, $pos = -1)
    {
        if (\CModule::IncludeModule('fileman'))
        {
            $arResult = \CFileMan::GetMenuArray($_SERVER["DOCUMENT_ROOT"].$menuFile);
            $arMenuItems = $arResult["aMenuLinks"];
            $menuTemplate = $arResult["sMenuTemplate"];

            foreach($arMenuItems as $key=>$item) {
                if ($item[1] == $menuItem[1]) {
                    unset($arMenuItems[$key]);
                }
            }

            \CFileMan::SaveMenu(Array($siteID, $menuFile), $arMenuItems, $menuTemplate);
        }
    }

    /**
     * Adding a menu item when installing a module
     */
    public static function install()
    {
        foreach (self::getItems() as $item) {
            self::AddMenuItem("/.top.menu.php", $item, "s1");
        }
    }

    /**
     * Removing a menu item when removing a module
     */
    public static function uninstall()
    {
        foreach (self::getItems() as $item) {
            self::DelMenuItem("/.top.menu.php", $item, "s1");
        }
    }
}
