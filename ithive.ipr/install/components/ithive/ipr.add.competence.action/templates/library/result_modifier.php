<?php
/** @var array $arParams */

use Bitrix\Iblock\IblockTable;
use Bitrix\Main\Application;
use Bitrix\Main\Config\Option;
use Bitrix\Main\Localization\Loc;
use \Bitrix\Main\Loader;
use \IPR\Book;

$iblockApiCode = 0;
$iblockPropertyIdAuthor = 0;
$arFilterCategories = [];
$arCompetenciesName = [];
$arFilterCompetencies = [];
$arFilterAuthors = [];
$arAuthorsName = [];
$componentObj = $this->getComponent();
$arResult['GRID_ROWS'] = [];
$arResult['CUR_USER'] = \Bitrix\Main\Engine\CurrentUser::get()->getId();

Loader::includeModule("ithive.ipr");

$arLibraryIblock = IblockTable::getList([
    'select' => ['ID', 'API_CODE', 'PROPERTIES'],
    'filter' => ['ID' => Book::getIblockId()]
])->fetchCollection();

foreach ($arLibraryIblock as $iblock) {
    $iblockApiCode = $iblock->get('API_CODE');

    foreach ($iblock->getProperties()->getAll() as $prop) {
        if ($prop->get('CODE') === 'AUTHOR') {
            $iblockPropertyIdAuthor = $prop->get('ID');
        }
    }
}

$requestData = Application::getInstance()->getContext()->getRequest();
$arPostParams = $requestData->getPostList()->toArray();
$arGetParams = $requestData->getQueryList()->toArray();

//region init filter fields

$arResult['FILTER_ID'] = "filter_program_choose_book_{$arParams['PROGRAM_ID']}_{$arParams['COMPETENCE_ID']}_{$arResult['CUR_USER']}";

$resCategories = \Bitrix\Iblock\SectionTable::getList([
    'select' => ['ID', 'NAME'],
    'filter' => ['IBLOCK_ID' => Book::getIblockId()]
]);
while ($category = $resCategories->fetch()) {
    $arFilterCategories[] = [
        'id' => $category['ID'],
        'title' => $category['NAME'],
        'entityId' => 'my-entity',
        'tabs' => 'filter-categories'
    ];
    $arCategoriesName[$category['ID']] = $category['NAME'];
}

$resCompList = \Bitrix\Iblock\Elements\ElementIthiveCompetentiesTable::getList([
    'select' => ['ID', 'NAME'],
    'filter' => ['ACTIVE' => 'Y'],
]);
while ($comp = $resCompList->fetch()) {
    $arFilterCompetencies[] = [
        'id' => $comp['ID'],
        'title' => $comp['NAME'],
        'entityId' => 'my-entity',
        'tabs' => 'filter-competencies'
    ];
    $arCompetenciesName[$comp['ID']] = $comp['NAME'];
}

$resAuthors = \Bitrix\Iblock\PropertyEnumerationTable::getList([
    'select' => ['ID', 'PROPERTY_ID', 'VALUE'],
    'filter' => ['PROPERTY_ID' => $iblockPropertyIdAuthor]
]);
while ($author = $resAuthors->fetch()) {
    $arFilterAuthors[] = [
        'id' => $author['ID'],
        'title' => $author['VALUE'],
        'entityId' => 'my-entity',
        'tabs' => 'filter-authors'
    ];
    $arAuthorsName[$comp['ID']] = $comp['NAME'];
}

$arResult['FILTER_FIELDS'] = [
    [
        'id' => 'NAME',
        'name' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_LIBRARY_COLUMN_NAME'),
        'type' => 'text',
        'default' => true
    ],
    [
        'id' => 'AUTHOR',
        'name' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_LIBRARY_COLUMN_AUTHOR'),
        'type' => 'entity_selector',
        'params' => [
            'multiple' => 'Y',
            'dialogOptions' => [
                'items' => $arFilterAuthors,
                'tabs' => [
                    ['id' => 'filter-authors', 'title' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_LIBRARY_COLUMN_AUTHOR')]
                ],
                'showAvatars' => false,
                'dropdownMode' => true,
                'height' => 250,
            ]
        ],
    ],
    [
        'id' => 'IBLOCK_SECTION_ID',
        'name' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_LIBRARY_COLUMN_CATEGORY'),
        'type' => 'entity_selector',
        'params' => [
            'multiple' => 'Y',
            'dialogOptions' => [
                'items' => $arFilterCategories,
                'tabs' => [
                    ['id' => 'filter-categories', 'title' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_LIBRARY_COLUMN_CATEGORY')]
                ],
                'showAvatars' => false,
                'dropdownMode' => true,
                'height' => 250,
            ]
        ],
    ],
    [
        'id' => 'REQUIRED',
        'name' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_LIBRARY_COLUMN_REQUIRED'),
        'type' => 'entity_selector',
        'default' => true,
        'params' => [
            'multiple' => 'Y',
            'dialogOptions' => [
                'items' => $arFilterCompetencies,
                'tabs' => [
                    ['id' => 'filter-competencies', 'title' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_LIBRARY_COLUMN_REQUIRED')]
                ],
                'showAvatars' => false,
                'dropdownMode' => true,
                'height' => 250,
            ]
        ],
    ],
    [
        'id' => 'RECOMMENDED',
        'name' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_LIBRARY_COLUMN_RECOMMENDED'),
        'type' => 'entity_selector',
        'params' => [
            'multiple' => 'Y',
            'dialogOptions' => [
                'items' => $arFilterCompetencies,
                'tabs' => [
                    ['id' => 'filter-competencies', 'title' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_LIBRARY_COLUMN_RECOMMENDED')]
                ],
                'showAvatars' => false,
                'dropdownMode' => true,
                'height' => 250,
            ]
        ],
    ],
    [
        'id' => 'AVAILABLE_IN_PAPER',
        'name' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_LIBRARY_COLUMN_AVAILABLE_IN_PAPER'),
        'type' => 'checkbox',
    ],
    [
        'id' => 'AVAILABLE_IN_ELECTRONIC',
        'name' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_LIBRARY_COLUMN_AVAILABLE_IN_ELECTRONIC'),
        'type' => 'checkbox',
    ],
    [
        'id' => 'AVAILABLE_AUDIOBOOK',
        'name' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_LIBRARY_COLUMN_AVAILABLE_AUDIOBOOK'),
        'type' => 'checkbox',
    ]
];
$arResult['FILTER_PRESETS'] = [
    "defaultPreset" => [
        "name" => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_LIBRARY_COLUMN_FILTER_PRESET_RECOMMENDED'),
        "default" => true,
        "fields" => [
            "RECOMMENDED" => ["{$arParams['COMPETENCE_ID']}"]
        ]
    ],
];
//end region

//region prepare filter data
$filterOption = new Bitrix\Main\UI\Filter\Options($arResult['FILTER_ID'], $arResult['FILTER_PRESETS']);
$filterData = $filterOption->getFilter([]);

if (
    is_array($filterData) && count($filterData) <= 0
    && !isset($arPostParams['clear_nav'])
    && !isset($arGetParams['grid_action'])
) {
    $filterOption->restore($arResult['FILTER_PRESETS']);
    $filterOption->save();

    $filterOption = new Bitrix\Main\UI\Filter\Options($arResult['FILTER_ID'], $arResult['FILTER_PRESETS']);
    $filterData = $filterOption->getFilter([]);
}

if (isset($arPostParams['usedResourcesId']) && !empty($arPostParams['usedResourcesId'])) {
    $arResult['PROGRAM_USED_ACTIONS'] = array_merge($arResult['PROGRAM_USED_ACTIONS'], $arPostParams['usedResourcesId']);
}
$filter = ['!ID' => $arResult['PROGRAM_USED_ACTIONS'], 'ACTIVE' => 'Y'];

foreach ($filterData as $key => $value) {

    if ($key === 'AUTHOR') {
        $filter['AUTHOR.VALUE'] = $value;
    }
    if ($key === 'IBLOCK_SECTION_ID') {
        $filter['IBLOCK_SECTION_ID'] = $value;
    }
    if ($key === 'REQUIRED') {
        $filter['REQUIRED.VALUE'] = $value;
    }
    if ($key === 'RECOMMENDED') {
        $filter['RECOMMENDED.VALUE'] = $value;
    }
    if ($key === 'AVAILABLE_IN_PAPER') {
        if ($value === 'Y') {
            $filter['!==PAPER_VERSION.ITEM.VALUE'] = null;
        }
        if ($value === 'N') {
            $filter['==PAPER_VERSION.ITEM.VALUE'] = null;
        }
    }
    if ($key === 'AVAILABLE_IN_ELECTRONIC') {
        if ($value === 'Y') {
            $filter['!==EBOOK_FILES.FILE.ID'] = null;
        }
        if ($value === 'N') {
            $filter['==EBOOK_FILES.FILE.ID'] = null;
        }
    }
    if ($key === 'AVAILABLE_AUDIOBOOK') {
        if ($value === 'Y') {
            $filter['!==AUDIO_BOOK.FILE.ID'] = null;
        }
        if ($value === 'N') {
            $filter['==AUDIO_BOOK.FILE.ID'] = null;
        }
    }
}
if (isset($filterData['NAME']) && !empty($filterData['NAME'])) {
    $filter['%=NAME'] = '%' . $filterData['NAME'] . '%';
} elseif (!isset($filterData['NAME']) && isset($filterData['FIND'])) {
    $filter['%=NAME'] = '%' . $filterData['FIND'] . '%';
}
//end region

//region init grid options
$arResult['GRID_ID'] = "program_choose_book_{$arParams['PROGRAM_ID']}_{$arParams['COMPETENCE_ID']}_{$arResult['CUR_USER']}";
$gridOptions = new Bitrix\Main\Grid\Options($arResult['GRID_ID']);
$sort = $gridOptions->GetSorting(['sort' => ['ID' => 'DESC'], 'vars' => ['by' => 'by', 'order' => 'order']]);
$navParams = $gridOptions->GetNavParams();

$nav = new Bitrix\Main\UI\PageNavigation('program_choose_books_' . $arResult['CUR_USER']);
$nav->allowAllRecords(true)
    ->setPageSize($navParams['nPageSize'])
    ->initFromUri();
//end region

//region init columns of table
$arResult['COLUMNS'] = [
    ['id' => 'NAME', 'name' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_LIBRARY_COLUMN_NAME'), 'sort' => 'NAME', 'default' => true],
    ['id' => 'AUTHOR', 'name' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_LIBRARY_COLUMN_AUTHOR'), 'default' => true],
    ['id' => 'CATEGORY', 'name' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_LIBRARY_COLUMN_CATEGORY'), 'default' => true],
    ['id' => 'REQUIRED', 'name' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_LIBRARY_COLUMN_REQUIRED')],
    ['id' => 'RECOMMENDED', 'name' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_LIBRARY_COLUMN_RECOMMENDED')],
    ['id' => 'AVAILABLE_IN_PAPER', 'name' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_LIBRARY_COLUMN_AVAILABLE_IN_PAPER')],
    ['id' => 'AVAILABLE_IN_ELECTRONIC', 'name' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_LIBRARY_COLUMN_AVAILABLE_IN_ELECTRONIC')],
    ['id' => 'AVAILABLE_AUDIOBOOK', 'name' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_LIBRARY_COLUMN_AVAILABLE_AUDIOBOOK')],
];
//end region

//region init table data
$iblockBooksEntity = IblockTable::compileEntity($iblockApiCode);
if ($iblockBooksEntity) {
    $query = $iblockBooksEntity->getDataClass()::query()
        ->setSelect([
            'ID', 'NAME', 'IBLOCK_SECTION_ID', 'REQUIRED.ELEMENT', 'RECOMMENDED.ELEMENT', 'AUTHOR.ITEM', 'PAPER_VERSION.ITEM', 'EBOOK_FILES.FILE', 'AUDIO_BOOK.FILE'
        ])
        ->setFilter($filter)
        ->setOffset($nav->getOffset())
        ->setLimit($nav->getLimit());

    $booksCollection = Bitrix\Main\ORM\Query\QueryHelper::decompose($query, true, true)->getAll();
    $componentObj->sortCollection($booksCollection, $sort['sort']);

    foreach ($booksCollection as $book) {
        $arRow = [
            'data' => [
                'ID' => $book->getId(),
                'NAME' => $book->getName(),
                'CATEGORY' => $arCategoriesName[$book->getIblockSectionId()],
            ],
            'default_action' => [
                'title' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_LIBRARY_GRID_ACTIONS_CHOOSE'),
                'onclick' => "BX.Ithive.IPR.IprAddCompetenceAction.Library.selectBook({$book->getId()}, '{$book->getName()}')"
            ],
            'actions' => [
                [
                    'text' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_LIBRARY_GRID_ACTIONS_CHOOSE'),
                    'onclick' => "BX.Ithive.IPR.IprAddCompetenceAction.Library.selectBook({$book->getId()}, '{$book->getName()}')"
                ]
            ]
        ];

        if ($book->getPaperVersion()->getItem() !== null) {
            $arRow['data']['AVAILABLE_IN_PAPER'] = $book->getPaperVersion()->getItem()->getValue();
        } else {
            $arRow['data']['AVAILABLE_IN_PAPER'] = Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_LIBRARY_COLUMN_AVAILABLE_NO');
        }
        if (count($book->getEbookFiles()->getAll()) > 0) {
            $arRow['data']['AVAILABLE_IN_ELECTRONIC'] = Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_LIBRARY_COLUMN_AVAILABLE_YES');
        } else {
            $arRow['data']['AVAILABLE_IN_ELECTRONIC'] = Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_LIBRARY_COLUMN_AVAILABLE_NO');
        }
        if (count($book->getAudioBook()->getAll()) > 0) {
            $arRow['data']['AVAILABLE_AUDIOBOOK'] = Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_LIBRARY_COLUMN_AVAILABLE_YES');
        } else {
            $arRow['data']['AVAILABLE_AUDIOBOOK'] = Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_LIBRARY_COLUMN_AVAILABLE_NO');
        }

        foreach ($book->getRequired()->getAll() as $prop) {
            $arRow['data']['REQUIRED'] .= $prop->getElement()->getName() . ';<br>';
        }
        foreach ($book->getRecommended()->getAll() as $prop) {
            $arRow['data']['RECOMMENDED'] .= $prop->getElement()->getName() . ';<br>';
        }
        foreach ($book->getAuthor()->getAll() as $prop) {
            $arRow['data']['AUTHOR'] .= $prop->getItem()->getValue() . ';<br>';
        }

        $arResult['GRID_ROWS'][] = $arRow;
    }
    //end region
    $queryTotalCount = $componentObj->getQueryTotalCount($iblockBooksEntity, $filter);
    $nav->setRecordCount($queryTotalCount);
    $arResult['NAV'] = $nav;
} else {
    $arResult['GRID_ROWS'] = [];
    $arResult['NAV'] = null;
}