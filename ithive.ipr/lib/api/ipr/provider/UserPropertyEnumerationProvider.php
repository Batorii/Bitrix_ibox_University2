<?php

namespace IPR\API\Ipr\Provider;

use Bitrix\Iblock\IblockTable;
use Bitrix\Iblock\PropertyEnumerationTable;
use Bitrix\Iblock\PropertyTable;
use Bitrix\Main\Loader;
use Bitrix\UI\EntitySelector\BaseProvider;
use Bitrix\UI\EntitySelector\Dialog;
use Bitrix\UI\EntitySelector\Item;
use Bitrix\UI\EntitySelector\SearchQuery;
use Bitrix\UI\EntitySelector\Tab;

class UserPropertyEnumerationProvider extends BaseProvider
{
    private const TAB_ID = 'user_property_enumeration';

    protected $entytiId;

    protected $propertyId;

    public function __construct(array $options = [])
    {

        parent::__construct($options);

        Loader::requireModule('main');

        $this->propertyId = $options['FIELD_NAME'];
        $this->entytiId = $options['ENTITY_ID'];
    }

    public function isAvailable(): bool
    {
        return $this->entytiId && $this->propertyId;
    }

    public function getItems(array $ids): array
    {
        $items = [];

        $filter = $ids ? ['=ID' => $ids] : [];
        foreach ($this->getElements($filter) as $element) {
            $items[] = $this->makeItem($element);
        }

        return $items;
    }

    protected function getElements(array $filter = []): array
    {

        $arItems = [];

        $userFields = \Bitrix\Main\UserFieldTable::getList([
            'order' => array('ENTITY_ID' => 'ASC', 'SORT' => 'ASC'),
            'filter' => ['FIELD_NAME' => $this->propertyId, 'ENTITY_ID' => $this->entytiId]
        ]);
        if ($userField = $userFields->fetch()) {
            $dbItems = \CUserFieldEnum::GetList([], ['USER_FIELD_ID' => $userField['ID']]);
            while ($item = $dbItems->fetch()) {
                $arItems[] = [
                    'id' => (int)$item['ID'],
                    'name' => $item['VALUE'],
                ];
            }
        }

        return $arItems;
    }

    /**
     * @param Dialog $dialog
     * @return void
     */
    public function fillDialog(Dialog $dialog): void
    {
        $dialog->loadPreselectedItems();

        if ($dialog->getItemCollection()->count() > 0) {
            foreach ($dialog->getItemCollection() as $item) {
                $dialog->addRecentItem($item);
            }
        }
        foreach ($this->getElements() as $item) {
            $dialog->addRecentItem(
                $this->makeItem($item)
            );
        }

        $dialog->addTab(
            new Tab([
                'id' => self::TAB_ID,
                'title' => 'title',
                'icon' => false,
            ])
        );
    }

    /**
     * Dialog search
     *
     * @param SearchQuery $searchQuery
     * @param Dialog $dialog
     *
     * @return void
     */
    public function doSearch(SearchQuery $searchQuery, Dialog $dialog): void
    {
        $filter = [];

        $query = $searchQuery->getQuery();
        if ($query !== '') {
            $filter['%NAME'] = $query;
        }
        foreach ($this->getElements($filter) as $item) {
            $dialog->addItem(
                $this->makeItem($item)
            );
        }

        $searchQuery->setCacheable(false);
    }

    /**
     * Make entity selector item object
     *
     * @param array $item
     * @return Item
     */
    protected function makeItem(array $item): Item
    {
        return new Item([
            'id' => $item['id'],
            'entityId' => "default",
            'title' => $item['name'],
            'tabs' => self::TAB_ID,
        ]);
    }
}