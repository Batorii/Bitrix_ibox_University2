<?php

namespace IPR\API\Ipr\Provider;

use Bitrix\Iblock\EO_Section_Collection;
use Bitrix\Iblock\SectionTable;
use Bitrix\Main\Config\Option;
use Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;
use Bitrix\Socialnetwork\Integration\UI\EntitySelector\UserProvider;
use Bitrix\UI\EntitySelector\BaseProvider;
use Bitrix\UI\EntitySelector\Dialog;
use Bitrix\UI\EntitySelector\Item;
use Bitrix\UI\EntitySelector\SearchQuery;
use Bitrix\UI\EntitySelector\Tab;

class DepartmentProvider extends BaseProvider
{
    private $limit = 100;

    /**
     * DepartmentProvider constructor.
     * @param array $options
     * @throws \Bitrix\Main\LoaderException
     */
    public function __construct(array $options = [])
    {
        Loc::loadLanguageFile($_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/intranet/lib/integration/ui/entityselector/departmentprovider.php');

        parent::__construct();

        $this->options['allowSelectRootDepartment'] = true;
        if (isset($options['allowSelectRootDepartment']) && is_bool($options['allowSelectRootDepartment'])) {
            $this->options['allowSelectRootDepartment'] = $options['allowSelectRootDepartment'];
        }

        if (isset($options['userOptions']) && is_array($options['userOptions'])) {
            if (Loader::includeModule('socialnetwork')) {
                $userProvider = new UserProvider($options['userOptions']); // process options by UserProvider
                $this->options['userOptions'] = $userProvider->getOptions();
            }
        }

        $this->options['hideChatBotDepartment'] = true;
        if (isset($options['hideChatBotDepartment']) && is_bool($options['hideChatBotDepartment'])) {
            $this->options['hideChatBotDepartment'] = $options['hideChatBotDepartment'];
        }
    }

    /**
     * @return int
     */
    public function getLimit(): int
    {
        return $this->limit;
    }

    /**
     * @return bool
     * @throws \Bitrix\Main\LoaderException
     */
    public function isAvailable(): bool
    {
        if (!$GLOBALS['USER']->isAuthorized()) {
            return false;
        }

        if (!Loader::includeModule('socialnetwork') || !Loader::includeModule('iblock')) {
            return false;
        }

        return UserProvider::isIntranetUser();
    }

    /**
     * @param array $ids
     * @return array
     */
    public function getItems(array $ids): array
    {
        return $this->getDepartments($ids);
    }

    /**
     * @param array $ids
     * @return array
     */
    public function getSelectedItems(array $ids): array
    {
        return $this->getDepartments($ids, ['active' => null]);
    }

    /**
     * @param \Bitrix\UI\EntitySelector\Dialog $dialog
     */
    public function fillDialog(Dialog $dialog): void
    {
        $limit = $this->getLimit();

        // Try to select all departments
        $departments = self::getStructure(['limit' => $limit]);
        $limitExceeded = $limit <= $departments->count();
        if ($limitExceeded) {
            // Select only the first level
            $departments = self::getStructure(['depthLevel' => 1]);
        }

        $forceDynamic = $limitExceeded ? null : false;
        $this->fillDepartments($dialog, $departments, $forceDynamic);

        $icon =
            'data:image/svg+xml;charset=US-ASCII,%3Csvg%20width%3D%2223%22%20height%3D%2223%22%20fill%3D%22' .
            'none%22%20xmlns%3D%22http%3A//www.w3.org/2000/svg%22%3E%3Cpath%20d%3D%22M15.953%2018.654a29.847%' .
            '2029.847%200%2001-6.443.689c-2.672%200-5.212-.339-7.51-.948.224-1.103.53-2.573.672-3.106.238-.896' .
            '%201.573-1.562%202.801-2.074.321-.133.515-.24.71-.348.193-.106.386-.213.703-.347.036-.165.05-.333.' .
            '043-.5l.544-.064s.072.126-.043-.614c0%200-.61-.155-.64-1.334%200%200-.458.148-.486-.566a1.82%201.' .
            '82%200%2000-.08-.412c-.087-.315-.164-.597.233-.841l-.287-.74S5.87%204.583%207.192%204.816c-.537-.' .
            '823%203.99-1.508%204.29%201.015.119.76.119%201.534%200%202.294%200%200%20.677-.075.225%201.17%200' .
            '%200-.248.895-.63.693%200%200%20.062%201.133-.539%201.325%200%200%20.043.604.043.645l.503.074s-.01' .
            '4.503.085.557c.458.287.96.505%201.488.645%201.561.383%202.352%201.041%202.352%201.617%200%200%20.6' .
            '41%202.3.944%203.802z%22%20fill%3D%22%23ABB1B8%22/%3E%3Cpath%20d%3D%22M21.47%2016.728c-.36.182-.73' .
            '.355-1.112.52h-3.604c-.027-.376-.377-1.678-.58-2.434-.081-.299-.139-.513-.144-.549-.026-.711-1.015-' .
            '1.347-2.116-1.78a1.95%201.95%200%2000.213-.351c.155-.187.356-.331.585-.42l.017-.557-1.208-.367s-.31' .
            '-.14-.342-.14c.036-.086.08-.168.134-.245.023-.06.17-.507.17-.507-.177.22-.383.415-.614.58.211-.363.' .
            '39-.743.536-1.135a7.02%207.02%200%2000.192-1.15%2016.16%2016.16%200%2001.387-2.093c.125-.343.346-.64' .
            '7.639-.876a3.014%203.014%200%20011.46-.504h.062c.525.039%201.03.213%201.462.504.293.229.514.532.64.8' .
            '76.174.688.304%201.387.387%202.092.037.38.104.755.201%201.124.145.4.322.788.527%201.161a3.066%203.06' .
            '6%200%2001-.614-.579s.113.406.136.466c.063.09.119.185.167.283-.03%200-.342.141-.342.141l-1.208.367.0' .
            '17.558c.23.088.43.232.585.419.073.179.188.338.337.466.292.098.573.224.84.374.404.219.847.36%201.306.' .
            '416.463.074.755.8.755.8l.037.729.093%201.811z%22%20fill%3D%22%23ABB1B8%22/%3E%3C/svg%3E';

        $dialog->addTab(
            new Tab([
                'id' => 'departments',
                'title' => Loc::getMessage('INTRANET_ENTITY_SELECTOR_DEPARTMENTS_TAB_TITLE'),
                'itemMaxDepth' => 7,
                'icon' => [
                    'default' => $icon,
                    'selected' => str_replace('ABB1B8', 'fff', $icon),
                    //'default' => '/bitrix/js/intranet/entity-selector/src/images/department-tab-icon.svg',
                    //'selected' => '/bitrix/js/intranet/entity-selector/src/images/department-tab-icon-selected.svg'
                ]
            ])
        );
    }

    /**
     * @param \Bitrix\UI\EntitySelector\Dialog $dialog
     * @param \Bitrix\Iblock\EO_Section_Collection $departments
     * @param bool|null $forceDynamic
     */
    private function fillDepartments(Dialog $dialog, EO_Section_Collection $departments, ?bool $forceDynamic = null)
    {
        $parents = [];
        $parentIdList = [];
        foreach ($departments as $department) {
            $isRootDepartment =
                $department->getDepthLevel() === 1 || $department->getId() === self::getRootDepartmentId();
            $hideRootDepartment = $isRootDepartment && !$this->options['allowSelectRootDepartment'];
            $parentIdList[$department->getId()] = $department->getIblockSectionId();

            $availableInRecentTab = true;
            if ($hideRootDepartment) {
                $availableInRecentTab = false;
            }

            $item = new Item([
                'id' => $department->getId(),
                'entityId' => 'ithive-department',
                'title' => $department->getName(),
                'tabs' => 'departments',
                'searchable' => $availableInRecentTab,
                'availableInRecentTab' => $availableInRecentTab,
                'nodeOptions' => [
                    'dynamic' => is_bool($forceDynamic) ? $forceDynamic : true,
                    'open' => $isRootDepartment,
                    'avatar' => '/bitrix/js/intranet/entity-selector/src/images/department.svg',
                ],
            ]);

            if (!$hideRootDepartment) {
                $item->addChild(
                    new Item([
                        'id' => 'DR' . $department->getId(),
                        'title' => $department->getName() . Loc::getMessage('INTRANET_ENTITY_WITH_SUBDEPARTMENTS'),
                        'entityId' => 'ithive-department',
                        'nodeOptions' => [
                            'title' => Loc::getMessage('INTRANET_ENTITY_SELECTOR_SELECT_DEPARTMENT_AND_SUBDEPARTMENTS'),
                            'renderMode' => 'override',
                        ],
                    ])
                );
                $item->addChild(
                    new Item([
                        'id' => 'D' . $department->getId(),
                        'title' => $department->getName(),
                        'entityId' => 'ithive-department',
                        'nodeOptions' => [
                            'title' => Loc::getMessage('INTRANET_ENTITY_SELECTOR_SELECT_DEPARTMENT_WITHOUT_SUBDEPARTMENTS'),
                            'renderMode' => 'override',
                        ],
                    ])
                );
            }

            $parentItem = $parents[$department->getIblockSectionId()] ?? null;
            if ($parentItem) {
                $parentItem->addChild($item);
            } else {
                $dialog->addItem($item);
            }

            $parents[$department->getId()] = $item;
        }
    }

    /**
     * @param \Bitrix\UI\EntitySelector\Item $parentItem
     * @param \Bitrix\UI\EntitySelector\Dialog $dialog
     */
    public function getChildren(Item $parentItem, Dialog $dialog): void
    {
        $departmentId = (int)$parentItem->getId();
        $structureIBlockId = self::getStructureIBlockId();
        if ($structureIBlockId <= 0) {
            return;
        }

        // SectionTable cannot select UF_HEAD
        $department = \CIBlockSection::getList(
            [],
            [
                'ID' => $departmentId,
                'IBLOCK_ID' => $structureIBlockId,
                'ACTIVE' => 'Y',
            ],
            false,
            ['UF_HEAD']
        )->fetch();

        if (!$department) {
            return;
        }

        $departments = $this->getStructure(['parentId' => $departmentId]);
        $this->fillDepartments($dialog, $departments);
    }

    /**
     * @param \Bitrix\UI\EntitySelector\SearchQuery $searchQuery
     * @param \Bitrix\UI\EntitySelector\Dialog $dialog
     */
    public function doSearch(SearchQuery $searchQuery, Dialog $dialog): void
    {
        $limit = $this->getLimit();

        // Try to select all departments
        $departments = $this->getStructure([
            'searchQuery' => $searchQuery->getQuery(),
            'limit' => $limit,
        ]);

        $limitExceeded = $limit <= $departments->count();
        if ($limitExceeded) {
            $searchQuery->setCacheable(false);
        }

        foreach ($departments as $department) {
            $isRootDepartment = $department->getDepthLevel() === 1;
            $hideRootDepartment = $isRootDepartment && !$this->options['allowSelectRootDepartment'];
            if ($hideRootDepartment) {
                continue;
            }

            $dialog->addItem(
                new Item([
                    'id' => $department->getId(),
                    'entityId' => 'ithive-department',
                    'title' => $department->getName(),
                ])
            );
        }
    }

    /**
     * @param array $options
     * @return \Bitrix\Iblock\EO_Section_Collection
     * @throws \Bitrix\Main\ArgumentException
     * @throws \Bitrix\Main\ObjectPropertyException
     * @throws \Bitrix\Main\SystemException
     */
    public function getStructure(array $options = []): EO_Section_Collection
    {
        $structureIBlockId = self::getStructureIBlockId();
        if ($structureIBlockId <= 0) {
            return new EO_Section_Collection();
        }

        $filter = [
            '=IBLOCK_ID' => $structureIBlockId,
            '=ACTIVE' => 'Y',
        ];

        if (!empty($options['searchQuery']) && is_string($options['searchQuery'])) {
            $filter['?NAME'] = $options['searchQuery'];
        }

        if (!empty($options['parentId']) && is_int($options['parentId'])) {
            $filter['=IBLOCK_SECTION_ID'] = $options['parentId'];
        }

        $limit = isset($options['limit']) && is_int($options['limit']) ? $options['limit'] : 100;

        if ($this->getOptions()['hideChatBotDepartment']) {
            $filter['!=XML_ID'] = 'im_bot';
        }

        $rootDepartment = null;
        $rootDepartmentId = self::getRootDepartmentId();
        if ($rootDepartmentId > 0) {
            $rootDepartment = SectionTable::getList([
                'select' => ['ID', 'LEFT_MARGIN', 'RIGHT_MARGIN', 'DEPTH_LEVEL'],
                'filter' => [
                    '=ID' => $rootDepartmentId,
                    '=IBLOCK_ID' => $structureIBlockId,
                    '=ACTIVE' => 'Y',
                ],
            ])->fetchObject();

            if ($rootDepartment) {
                $filter['>=LEFT_MARGIN'] = $rootDepartment->getLeftMargin();
                $filter['<=RIGHT_MARGIN'] = $rootDepartment->getRightMargin();
            }
        }

        if (!empty($options['depthLevel']) && is_int($options['depthLevel'])) {
            if ($rootDepartment) {
                $filter['<=DEPTH_LEVEL'] = $options['depthLevel'] + $rootDepartment->getDepthLevel();
            } else {
                $filter['<=DEPTH_LEVEL'] = $options['depthLevel'];
            }
        }

        return SectionTable::getList([
            'select' => ['ID', 'NAME', 'DEPTH_LEVEL', 'IBLOCK_SECTION_ID', 'LEFT_MARGIN', 'RIGHT_MARGIN'],
            'filter' => $filter,
            'order' => ['LEFT_MARGIN' => 'asc'],
            'limit' => $limit,
        ])->fetchCollection();
    }

    /**
     * @return int
     */
    public static function getStructureIBlockId(): int
    {
        return (int)Option::get('intranet', 'iblock_structure', 0);
    }

    /**
     * @return int
     */
    public static function getRootDepartmentId(): int
    {
        static $rootDepartmentId = null;

        if ($rootDepartmentId === null) {
            $rootDepartmentId = (int)Option::get('main', 'wizard_departament', false, SITE_ID);
        }

        return $rootDepartmentId;
    }

    /**
     * @param array $ids
     * @param array $options
     * @return array
     * @throws \Bitrix\Main\ArgumentException
     * @throws \Bitrix\Main\ObjectPropertyException
     * @throws \Bitrix\Main\SystemException
     */
    public function getDepartments(array $ids, array $options = []): array
    {
        $structureIBlockId = self::getStructureIBlockId();
        if ($structureIBlockId <= 0) {
            return [];
        }

        $query = SectionTable::query();
        $query->setSelect(['ID', 'NAME', 'DEPTH_LEVEL', 'IBLOCK_SECTION_ID', 'LEFT_MARGIN', 'RIGHT_MARGIN']);
        $query->setOrder(['LEFT_MARGIN' => 'asc']);
        $query->where('IBLOCK_ID', $structureIBlockId);

        // ids = [1, '1:F', '10:F', '5:F', 5]
        $integerIds = array_map('intval', $ids);
        $idMap = array_combine($ids, $integerIds);
        $query->whereIn('ID', array_unique($integerIds));

        $active = $options['active'] ?? true;
        if (is_bool($active)) {
            $query->where('ACTIVE', $active ? 'Y' : 'N');
        }

        $items = [];
        $departments = $query->exec()->fetchCollection();
        if ($departments->count() > 0) {
            foreach ($idMap as $id => $integerId) {
                $department = $departments->getByPrimary($integerId);
                if (!$department) {
                    continue;
                }

                $items[] = new Item([
                    'id' => $id,
                    'entityId' => 'ithive-department',
                    'title' => $department->getName(),
                    'availableInRecentTab' => false,
                    'searchable' => false,
                ]);
            }
        }

        return $items;
    }
}