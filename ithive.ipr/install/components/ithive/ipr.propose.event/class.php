<?php

use Bitrix\Main\Config\Option;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Engine\Contract\Controllerable;
use Bitrix\Iblock\Elements\ElementProgramTemplatesTable;

/**
 * @global CUser $USER
 * @global CMain $APPLICATION
 */

Loc::loadMessages(__FILE__);

class IprProposeEvent extends \CBitrixComponent implements Controllerable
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

    /**
     * @param $formData
     * @return array
     */
    public function proposeEventAction($formData): array
    {
        $iblockId = (int)Option::get('ithive.ipr', 'ipr_iblock_activity');

        $arFields = [
            'IBLOCK_ID' => $iblockId,
            'CREATED_BY' => \Bitrix\Main\Engine\CurrentUser::get()->getId(),
            'ACTIVE' => 'N',
            'IBLOCK_SECTION_ID' => $formData['category'],
            'NAME' => $formData['name'],
            'DETAIL_TEXT' => $formData['description'],
            'PROPERTY_VALUES' => [
                'PRICE' => $formData['cost'],
                'LINK' => $formData['link'],
            ]
        ];

        $el = new \CIBlockElement();
        $elId = $el->Add($arFields);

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
        $this->arResult['EVENT_CATEGORIES'] = $this->getEventsCategories();
        $this->arResult['MODERATORS'] = $this->getEventsModerators();

        if (count($this->arResult['MODERATORS']) > 0) {
            $this->arResult['MODERATORS_LINK_LIST'] = $this->getEventsModeratorsLinkString($this->arResult['MODERATORS']);
        }
        $this->includeComponentTemplate();
    }

    /**
     * @return array
     * @throws \Bitrix\Main\ArgumentException
     * @throws \Bitrix\Main\ObjectPropertyException
     * @throws \Bitrix\Main\SystemException
     */
    public function getEventsCategories(): array
    {
        $result = [];

        $resCategories = \Bitrix\Iblock\SectionTable::getList([
            'select' => ['ID', 'NAME'],
            'filter' => ['IBLOCK_ID' => Option::get('ithive.ipr', 'ipr_iblock_activity')]
        ]);
        while ($category = $resCategories->fetch()) {
            $result[$category['ID']] = [
                'ID' => $category['ID'],
                'NAME' => $category['NAME']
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
    public function getEventsModerators(): array
    {
        $moderators = [];
        $moderatorsGroupId = (int)Option::get('ithive.ipr', 'ipr_group_events_moderate');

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
    public function getEventsModeratorsLinkString($arModerators): string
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
