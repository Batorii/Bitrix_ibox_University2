<?php

namespace IPR\Install;

use \Bitrix\Main\Loader;
use \Bitrix\Main\Config\Option;
use \Bitrix\Iblock\IblockTable;

/**
 * Class for creating agents
 */
class ModuleOptions
    implements InstallInterface
{
    /**
     * constants
     */

    const MODULE_ID = 'ithive.ipr';


    /**
     * Adding our options
     */
    public static function install()
    {
        self::setIblockIdFromLibraryModule();
    }

    /**
     * Removing our options
     */
    public static function uninstall()
    {

    }


    /** Set ID of Library module iblock from library module settings or using search threw iblocks by CODE
     * @return void
     */
    public static function setIblockIdFromLibraryModule()
    {
        $id = Option::get('ithive.ipr', 'ipr_iblock_library');

        if (!$id) {
            if (Loader::includeModule("ithive.library")) {
                $id = Option::get('ithive.library', 'library_iblock_library');
            }
        }

        if (!$id) {
            Loader::IncludeModule("iblock");
            $row = IblockTable::getList(['filter'=>['CODE'=>'ithive_library']])->fetch();
            if($row) {
                $id= $row['ID'];
            }
        }

        if ($id) {
            Option::set('ithive.ipr', 'ipr_iblock_library', $id);
        }
    }
}