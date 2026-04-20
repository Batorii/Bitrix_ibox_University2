<?php

namespace IPR;

use \Bitrix\Main\Loader;
use \Bitrix\Main\Config\Option;

/**
 * Class Book
 *
 * @package IPR
 */
class Book
{
    /**
     * get list of books
     *
     * @param bool $iprId
     * @param bool $categoryId
     * @param string $searchText
     * @param array $exclude
     *
     * @return array
     *
     * format:
        [
            16205 =>
            [
                'ID' => 15696,
                'ACTIVE' => 'Y',
                'PROPERTIES' => []
                ...
            ]
        ]
     */
    public static function GetList($iprId = false, $categoryId = false, $searchText = "", $exclude = [])
    {
        if (!Loader::includeModule("iblock"))
            return [];

    	$arBooks = [];

    	$arFilter = ["IBLOCK_CODE" => "ithive_library"];
    	if ($categoryId)
    		$arFilter["SECTION_ID"] = $categoryId;
    	if (strlen($searchText))
    		$arFilter["NAME"] = "%{$searchText}%";

        $dbBooks = \CIBlockElement::GetList([], $arFilter);
        while ($res = $dbBooks->GetNextElement()) {
			$arBook = $res->GetFields();
	        $arBook["PROPERTIES"] = $res->GetProperties();
	        $arBooks[$arBook["ID"]] = $arBook;
        }

        return $arBooks;
    }

    /** Return ID of Library module iblock
     * @return int
     */
    public static function getIblockId() : int
    {
        $result = 0;
        $result = Option::get('ithive.library', 'library_iblock_library');
        if(!$result) Option::get('ithive.ipr', 'ipr_iblock_library');

        return (int)$result;
    }
}
