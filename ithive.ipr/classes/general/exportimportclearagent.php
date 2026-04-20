<?php

namespace IPR;

use Bitrix\Main\Application,
    Bitrix\Main\IO\Directory;

/**
 * Class ExportImportClearAgent
 *
 * @package IPR
 */
class ExportImportClearAgent
{
    /**
     * Clears the folder with the exported courses
     *
     * @return string
     * @throws ArgumentException
     * @throws ArgumentNullException
     * @throws ArgumentOutOfRangeException
     * @throws ObjectPropertyException
     * @throws SystemException
     */
    public static function run(): string
    {
        $docRoot = Application::getDocumentRoot();
        $directories = ["export", "import"];

        foreach ($directories as $directory) {
            $dir = new Directory("{$docRoot}/upload/ithive.ipr/{$directory}/");

            if ($dir->isExists()) {
                $dir->delete();
            }
        }

        return "\IPR\ExportImportClearAgent::run();";
    }
}
