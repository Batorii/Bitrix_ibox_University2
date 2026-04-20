<?

namespace IPR\Install;
use \Bitrix\Main\Localization\Loc;

/**
 * Class for creating agents
 */
class Snippets
    implements InstallInterface
{
    /**
     * constants
     */

    const MODULE_ID = 'ithive.ipr';

    /**
     * Adding our snippets
     */
    public static function install()
    {
        \CModule::IncludeModule('fileman');

        Loc::loadMessages($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/ithive.ipr/install/snippets/snippets/.content.php");
        if (LANG_CHARSET === "UTF-8") {
            \Bitrix\Main\Loader::includeModule("fileman");

            $arFiles = [
                Loc::getMessage('SNIP_GLOSSARY_FOLDER') . '/snippet0001.snp',
                Loc::getMessage('SNIP_GLOSSARY_FOLDER') . '/snippet0002.snp',
                Loc::getMessage('SNIP_GLOSSARY_FOLDER') . '/snippet0003.snp',
                Loc::getMessage('SNIP_GLOSSARY_FOLDER') . '/snippet0004.snp',
                Loc::getMessage('SNIP_GLOSSARY_FOLDER') . '/snippet0005.snp',
                Loc::getMessage('SNIP_GLOSSARY_FOLDER') . '/snippet0006.snp',
                Loc::getMessage('SNIP_GLOSSARY_FOLDER') . '/snippet0007.snp',

                Loc::getMessage('SNIP_GALLERY_FOLDER') . '/snippet0001.snp',
                Loc::getMessage('SNIP_GALLERY_FOLDER') . '/snippet0002.snp',
                Loc::getMessage('SNIP_GALLERY_FOLDER') . '/snippet0003.snp',
                Loc::getMessage('SNIP_GALLERY_FOLDER') . '/snippet0004.snp',
                Loc::getMessage('SNIP_GALLERY_FOLDER') . '/snippet0005.snp',
                Loc::getMessage('SNIP_GALLERY_FOLDER') . '/snippet0006.snp',
                Loc::getMessage('SNIP_GALLERY_FOLDER') . '/snippet0007.snp',
                Loc::getMessage('SNIP_GALLERY_FOLDER') . '/snippet0008.snp',
                Loc::getMessage('SNIP_GALLERY_FOLDER') . '/snippet0009.snp',

                Loc::getMessage('SNIP_QUOTE_FOLDER') . '/snippet0001.snp',
                Loc::getMessage('SNIP_QUOTE_FOLDER') . '/snippet0002.snp',
                Loc::getMessage('SNIP_QUOTE_FOLDER') . '/snippet0003.snp',

                Loc::getMessage('SNIP_NAVIGATION_FOLDER') . '/snippet0001.snp',
                Loc::getMessage('SNIP_NAVIGATION_FOLDER') . '/snippet0002.snp',
                Loc::getMessage('SNIP_NAVIGATION_FOLDER') . '/snippet0003.snp',
                Loc::getMessage('SNIP_NAVIGATION_FOLDER') . '/snippet0004.snp',
                Loc::getMessage('SNIP_NAVIGATION_FOLDER') . '/snippet0005.snp',

                Loc::getMessage('SNIP_HEADER_FOLDER') . '/snippet0001.snp',
                Loc::getMessage('SNIP_HEADER_FOLDER') . '/snippet0002.snp',
                Loc::getMessage('SNIP_HEADER_FOLDER') . '/snippet0003.snp',
                Loc::getMessage('SNIP_HEADER_FOLDER') . '/snippet0004.snp',
                Loc::getMessage('SNIP_HEADER_FOLDER') . '/snippet0005.snp',
                Loc::getMessage('SNIP_HEADER_FOLDER') . '/snippet0006.snp',
                Loc::getMessage('SNIP_HEADER_FOLDER') . '/snippet0007.snp',
                Loc::getMessage('SNIP_HEADER_FOLDER') . '/snippet0008.snp',
                Loc::getMessage('SNIP_HEADER_FOLDER') . '/snippet0009.snp',

                Loc::getMessage('SNIP_ICONS_FOLDER') . '/snippet0001.snp',
                Loc::getMessage('SNIP_ICONS_FOLDER') . '/snippet0002.snp',
                Loc::getMessage('SNIP_ICONS_FOLDER') . '/snippet0003.snp',
                Loc::getMessage('SNIP_ICONS_FOLDER') . '/snippet0004.snp',
                Loc::getMessage('SNIP_ICONS_FOLDER') . '/snippet0005.snp',
            ];

            foreach ($arFiles as $file){
                $file_string = file_get_contents($_SERVER['DOCUMENT_ROOT'] . "/bitrix/templates/bitrix24/snippets/" . $file);
                $file_string = mb_convert_encoding($file_string, "UTF-8", "WINDOWS-1251");
                file_put_contents($_SERVER['DOCUMENT_ROOT'] . "/bitrix/templates/bitrix24/snippets/" . $file, $file_string);
            }

            foreach ($arFiles as $file){
                $file_string = file_get_contents($_SERVER['DOCUMENT_ROOT'] . "/bitrix/templates/.default/snippets/" . $file);
                $file_string = mb_convert_encoding($file_string, "UTF-8", "WINDOWS-1251");
                file_put_contents($_SERVER['DOCUMENT_ROOT'] . "/bitrix/templates/.default/snippets/" . $file, $file_string);
            }
            \CSnippets::ClearCache();
        }
    }

    /**
     * Removing our snippets
     */
    public static function uninstall()
    {
        //do nothing
    }
}