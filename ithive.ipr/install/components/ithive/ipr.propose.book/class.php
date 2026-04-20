<?php

use Bitrix\Main\Config\Option;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Engine\Contract\Controllerable;
use Bitrix\Iblock\Elements\ElementProgramTemplatesTable;
use \Bitrix\Main\Loader;
use \IPR\Book;

/**
 * @global CUser $USER
 * @global CMain $APPLICATION
 */

Loc::loadMessages(__FILE__);

class IprProposeBook extends \CBitrixComponent implements Controllerable
{
    /**
     * @param $component
     */
    public function __construct($component = null)
    {
        parent::__construct($component);
    }

    /**
     * @return array
     */
    public function configureActions(): array
    {
        return [];
    }


    public function proposeBookAction($formData)
    {
        Loader::includeModule("ithive.ipr");
        $iblockId = Book::getIblockId();

        $arFields = [
            'IBLOCK_ID' => $iblockId,
            'CREATED_BY' => \Bitrix\Main\Engine\CurrentUser::get()->getId(),
            'ACTIVE' => 'N',
            'NAME' => $formData['name'],
            'DETAIL_TEXT' => $formData['description'],
            'PROPERTY_VALUES' => [
                'PRICE' => $formData['cost'],
                'LINK' => $formData['link'],
                'CATEGORY' => $formData['category'] !== 'none' ? $formData['category'] : '',
            ]
        ];

        $el = new \CIBlockElement();
        $elId = $el->Add($arFields);

        $workFlowTemplates = \CBPDocument::GetWorkflowTemplatesForDocumentType(['iblock', 'CIBlockDocument', 'iblock_' . $iblockId]);
        foreach ($workFlowTemplates as $key => $value) {

            if ($value['NAME'] == Loc::getMessage("IPR_PROPOSE_BOOK_BP_TEMPLATE_NAME")) {
                $workFlowTemplateId = $value['ID'];
            }
        }
        if ((int)$workFlowTemplateId > 0) {
            \CBPDocument::StartWorkflow($workFlowTemplateId, ['iblock', 'CIBlockDocument', $elId], [], $arErrorsTmp);
        }

        return [];
    }

    /**
     * @return mixed|void|null
     * @throws \Bitrix\Main\ArgumentException
     * @throws \Bitrix\Main\ObjectPropertyException
     * @throws \Bitrix\Main\SystemException
     */
    public function executeComponent()
    {
        $this->arResult['BOOK_CATEGORIES'] = $this->getBooksCategories();
        $this->arResult['MODERATORS'] = $this->getBooksModerators();

        if (count($this->arResult['MODERATORS']) > 0) {
            $this->arResult['MODERATORS_LINK_LIST'] = $this->getBooksModeratorsLinkString($this->arResult['MODERATORS']);
        }
        $this->includeComponentTemplate();
    }

    /**
     * @return array
     */
    public function getBooksCategories(): array
    {
        $result = [];

        $iblockLibraryId = \CIBlock::GetList([], ["CODE" => 'ithive_library'])->fetch()['ID'];
        $dbEnumList = \CIBlockProperty::GetPropertyEnum('CATEGORY', ['SORT' => 'ASC', 'XML_ID' => 'ASC'], ['IBLOCK_ID' => $iblockLibraryId]);

        while ($category = $dbEnumList->fetch()) {
            $result[$category['ID']] = [
                'ID' => $category['ID'],
                'NAME' => $category['VALUE']
            ];
        }

        return $result;
    }

    /**
     * @return array
     * @throws \Bitrix\Main\ArgumentException
     * @throws \Bitrix\Main\ObjectPropertyException
     * @throws \Bitrix\Main\SystemException
     */
    public function getBooksModerators(): array
    {
        $moderators = [];
        $moderatorsGroupId = (int)Option::get('ithive.ipr', 'ipr_group_books_moderate');

        if ($moderatorsGroupId > 0) {
            $resultUsers = \Bitrix\Main\UserGroupTable::getList([
                'filter' => ['GROUP_ID' => $moderatorsGroupId, 'USER.ACTIVE' => 'Y'],
                'select' => ['USER_ID', 'NAME' => 'USER.NAME', 'LAST_NAME' => 'USER.LAST_NAME'],
            ]);
            while ($arUser = $resultUsers->fetch()) {
                $arUser['LINK'] = "<a href='/company/personal/user/{$arUser['USER_ID']}/'>{$arUser['NAME']} {$arUser['LAST_NAME']}</a>";
                $moderators[$arUser['USER_ID']] = $arUser;
            }
        }

        return $moderators;
    }

    /**
     * @param $arModerators
     * @return string
     */
    public function getBooksModeratorsLinkString($arModerators): string
    {
        $resultStr = '';
        foreach ($arModerators as $arModerator) {
            if (empty($resultStr)) {
                $resultStr .= $arModerator['LINK'];
            } else {
                $resultStr .= ', ' . $arModerator['LINK'];
            }
        }

        return $resultStr;
    }
}
