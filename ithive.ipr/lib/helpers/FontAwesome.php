<?php

namespace IPR\Helpers;

use Bitrix\Main\IO,
    Bitrix\Main\Application;

class FontAwesome
{
    /**
     *
     * Returns a list of branded icons from fontawesome6 in fontawesome4 format
     *
     * @return array
     * @throws IO\FileNotFoundException
     */
    public static function getBrandsIconList(): array
    {
        $arResult = [];
        $arResultRegular = [];
        $arResultSolid = [];
        $arResultBrands = [];

        $dirBrandsIcons = new IO\Directory(
            Application::getDocumentRoot() . "/bitrix/assets/ithive.ipr/fontawesome6/svgs/brands/"
        );
        $iconFilesCollectionBrands = $dirBrandsIcons->getChildren();


        $dirRegularIcons = new IO\Directory(
            Application::getDocumentRoot() . "/bitrix/assets/ithive.ipr/fontawesome6/svgs/regular/"
        );
        $iconFilesCollectionRegular = $dirRegularIcons->getChildren();

        $dirSolidIcons = new IO\Directory(
            Application::getDocumentRoot() . "/bitrix/assets/ithive.ipr/fontawesome6/svgs/solid/"
        );
        $iconFilesCollectionSolid = $dirSolidIcons->getChildren();

        foreach ($iconFilesCollectionRegular as $iconFile) {
            if ($iconFile->getExtension() === 'svg') {
                $fileName = $iconFile->getName();
                $arResultRegular[] = 'fa fa-regular fa-' . mb_substr(
                        $fileName,
                        0,
                        mb_strlen($fileName) - 4
                    );
            }
        }

        foreach ($iconFilesCollectionBrands as $iconFile) {
            if ($iconFile->getExtension() === 'svg') {
                $fileName = $iconFile->getName();
                $arResultBrands[] = 'fa fa-brands fa-' . mb_substr(
                        $fileName,
                        0,
                        mb_strlen($fileName) - 4
                    );
            }
        }

        foreach ($iconFilesCollectionSolid as $iconFile) {
            if ($iconFile->getExtension() === 'svg') {
                $fileName = $iconFile->getName();
                $arResultSolid[] = 'fa fa-solid fa-' . mb_substr(
                        $fileName,
                        0,
                        mb_strlen($fileName) - 4);
            }
        }

        $iconsFromCss = self::getIconListFromCss();

        $arResult = array_unique(array_merge($arResultRegular, $arResultBrands, $iconsFromCss, $arResultSolid));
        return $arResult;
    }

    public static function getIconListFromCss(): array
    {
        $contents = file_get_contents($_SERVER['DOCUMENT_ROOT'] . "/bitrix/css/main/font-awesome.css");
        $contents = explode("}", $contents);
        foreach ($contents as $content) {
            $style = explode("{", $content);
            $style = end($style);

            if (strpos($style, "content") !== false) {
                $startPos = strpos($content, ".fa-");
                $endPos = strpos($content, ":before");
                $name = substr($content, $startPos, $endPos - $startPos);
                $name = str_replace(".", "", $name);

                if ($name) {
                    $result[] = "fa ".$name;
                }
            }
        }
        return $result;
    }
}