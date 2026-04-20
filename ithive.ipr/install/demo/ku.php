<?php

use Bitrix\Main\ArgumentException;
use Bitrix\Main\EventManager;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Loader;
use Bitrix\Main\ObjectPropertyException;
use Bitrix\Main\SiteTable;
use Bitrix\Main\SystemException;
use Bitrix\Forum\ForumTable;
use Bitrix\Main\Config\Option;
use Bitrix\Forum\TopicTable;
use Bitrix\Forum\MessageTable;
use Bitrix\Main\UserFieldTable;
use Bitrix\Iblock\PropertyTable;
use Bitrix\Iblock\ElementTable;
use Bitrix\Iblock\IblockTable;

Loc::loadMessages(__FILE__);

define('DEMO_IBLOCK_TYPE_ID', 'ku');

Loader::includeModule('iblock');
Loader::includeModule('learning');
Loader::includeModule("forum");
Loader::includeModule('calendar');

$iblocks = [];
$dbIblocks = \CIBlock::GetList(["SORT" => "ASC"], ['TYPE' => DEMO_IBLOCK_TYPE_ID]);
while ($iblock = $dbIblocks->fetch()) {
    $iblocks[] = $iblock['CODE'];
}

define("ALREADY_INSTALLED_IBLOCKS", $iblocks);

function installIblockType()
{
    $arFields = [
        'ID' => DEMO_IBLOCK_TYPE_ID,
        'SECTIONS' => 'Y',
        'IN_RSS' => 'N',
        'SORT' => 500,
        'LANG' => [
            'ru' => [
                'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLIBLOCKTYPE_NAME'),
            ],
            'en' => [
                'NAME' => 'Corporate University',
            ]
        ]
    ];

    $res = CIBlockType::GetList([], ['ID' => DEMO_IBLOCK_TYPE_ID]);
    if (!$arRes = $res->fetch()) {
        $obBlocktype = new CIBlockType;
        $obBlocktype->Add($arFields);
    }
}

function uninstallIblockType()
{
    if (Loader::includeModule("ithive.assessment360") == false) {
        $res = CIBlockType::GetList([], ['ID' => DEMO_IBLOCK_TYPE_ID]);
        if ($arRes = $res->fetch()) {
            CIBlockType::Delete($arRes['ID']);
        }
    }
}

function installIblocks()
{
    $obRights = new \CIBlockRights(0);

    $iblockRights = [
        'ipr' => [
            'n0' => [
                'GROUP_CODE' => 'G1',
                'DO_CLEAN' => 'N',
                'TASK_ID' => $obRights->LetterToTask('X')
            ],
            'n1' => [
                'GROUP_CODE' => 'G2',
                'DO_CLEAN' => 'N',
                'TASK_ID' => $obRights->LetterToTask('D')
            ],
            'n2' => [
                'GROUP_CODE' => '',
                'DO_CLEAN' => 'N',
                'TASK_ID' => ''
            ],
            'n3' => [
                'GROUP_CODE' => '',
                'DO_CLEAN' => 'N',
                'TASK_ID' => ''
            ]
        ],
        'ipr_competenties' => [
            'n0' => [
                'GROUP_CODE' => 'G1',
                'DO_CLEAN' => 'N',
                'TASK_ID' => $obRights->LetterToTask('X')
            ],
            'n1' => [
                'GROUP_CODE' => 'G2',
                'DO_CLEAN' => 'N',
                'TASK_ID' => $obRights->LetterToTask('R')
            ],
            'n2' => [
                'GROUP_CODE' => '',
                'DO_CLEAN' => 'N',
                'TASK_ID' => ''
            ],
            'n3' => [
                'GROUP_CODE' => '',
                'DO_CLEAN' => 'N',
                'TASK_ID' => ''
            ]
        ],
        'ipr_positions' => [
            'n0' => [
                'GROUP_CODE' => 'G1',
                'DO_CLEAN' => 'N',
                'TASK_ID' => $obRights->LetterToTask('X')
            ],
            'n1' => [
                'GROUP_CODE' => 'G2',
                'DO_CLEAN' => 'N',
                'TASK_ID' => $obRights->LetterToTask('R')
            ],
            'n2' => [
                'GROUP_CODE' => '',
                'DO_CLEAN' => 'N',
                'TASK_ID' => ''
            ],
            'n3' => [
                'GROUP_CODE' => '',
                'DO_CLEAN' => 'N',
                'TASK_ID' => ''
            ]
        ],
        'ipr_events' => [
            'n0' => [
                'GROUP_CODE' => 'G1',
                'DO_CLEAN' => 'N',
                'TASK_ID' => $obRights->LetterToTask('X')
            ],
            'n1' => [
                'GROUP_CODE' => 'G2',
                'DO_CLEAN' => 'N',
                'TASK_ID' => $obRights->LetterToTask('R')
            ],
            'n2' => [
                'GROUP_CODE' => '',
                'DO_CLEAN' => 'N',
                'TASK_ID' => ''
            ],
            'n3' => [
                'GROUP_CODE' => '',
                'DO_CLEAN' => 'N',
                'TASK_ID' => ''
            ]
        ],
        'ipr_rmactions' => [
            'n0' => [
                'GROUP_CODE' => 'G1',
                'DO_CLEAN' => 'N',
                'TASK_ID' => $obRights->LetterToTask('X')
            ],
            'n1' => [
                'GROUP_CODE' => 'G2',
                'DO_CLEAN' => 'N',
                'TASK_ID' => $obRights->LetterToTask('D')
            ],
            'n2' => [
                'GROUP_CODE' => '',
                'DO_CLEAN' => 'N',
                'TASK_ID' => ''
            ],
            'n3' => [
                'GROUP_CODE' => '',
                'DO_CLEAN' => 'N',
                'TASK_ID' => ''
            ]
        ],
        'ipr_comp' => [
            'n0' => [
                'GROUP_CODE' => 'G1',
                'DO_CLEAN' => 'N',
                'TASK_ID' => $obRights->LetterToTask('X')
            ],
            'n1' => [
                'GROUP_CODE' => 'G2',
                'DO_CLEAN' => 'N',
                'TASK_ID' => $obRights->LetterToTask('R')
            ],
            'n2' => [
                'GROUP_CODE' => '',
                'DO_CLEAN' => 'N',
                'TASK_ID' => ''
            ],
            'n3' => [
                'GROUP_CODE' => '',
                'DO_CLEAN' => 'N',
                'TASK_ID' => ''
            ]
        ],
        'ipr_actions' => [
            'n0' => [
                'GROUP_CODE' => 'G1',
                'DO_CLEAN' => 'N',
                'TASK_ID' => $obRights->LetterToTask('X')
            ],
            'n1' => [
                'GROUP_CODE' => 'G2',
                'DO_CLEAN' => 'N',
                'TASK_ID' => $obRights->LetterToTask('R')
            ],
            'n2' => [
                'GROUP_CODE' => '',
                'DO_CLEAN' => 'N',
                'TASK_ID' => ''
            ],
            'n3' => [
                'GROUP_CODE' => '',
                'DO_CLEAN' => 'N',
                'TASK_ID' => ''
            ]
        ],
        'ipr_points' => [
            'n0' => [
                'GROUP_CODE' => 'G1',
                'DO_CLEAN' => 'N',
                'TASK_ID' => $obRights->LetterToTask('X')
            ],
            'n1' => [
                'GROUP_CODE' => 'G2',
                'DO_CLEAN' => 'N',
                'TASK_ID' => $obRights->LetterToTask('R')
            ],
            'n2' => [
                'GROUP_CODE' => '',
                'DO_CLEAN' => 'N',
                'TASK_ID' => ''
            ],
            'n3' => [
                'GROUP_CODE' => '',
                'DO_CLEAN' => 'N',
                'TASK_ID' => ''
            ]
        ],
        'ipr_type_actions' => [
            'n0' => [
                'GROUP_CODE' => 'G1',
                'DO_CLEAN' => 'N',
                'TASK_ID' => $obRights->LetterToTask('X')
            ],
            'n1' => [
                'GROUP_CODE' => 'G2',
                'DO_CLEAN' => 'N',
                'TASK_ID' => $obRights->LetterToTask('R')
            ],
            'n2' => [
                'GROUP_CODE' => '',
                'DO_CLEAN' => 'N',
                'TASK_ID' => ''
            ],
            'n3' => [
                'GROUP_CODE' => '',
                'DO_CLEAN' => 'N',
                'TASK_ID' => ''
            ]
        ],
        'ku_news' => [
            'n0' => [
                'GROUP_CODE' => 'G1',
                'DO_CLEAN' => 'N',
                'TASK_ID' => $obRights->LetterToTask('X')
            ],
            'n1' => [
                'GROUP_CODE' => 'G2',
                'DO_CLEAN' => 'N',
                'TASK_ID' => $obRights->LetterToTask('R')
            ],
            'n2' => [
                'GROUP_CODE' => '',
                'DO_CLEAN' => 'N',
                'TASK_ID' => ''
            ],
            'n3' => [
                'GROUP_CODE' => '',
                'DO_CLEAN' => 'N',
                'TASK_ID' => ''
            ]
        ],
        'ipr_program_templates' => [
            'n0' => [
                'GROUP_CODE' => 'G1',
                'DO_CLEAN' => 'N',
                'TASK_ID' => $obRights->LetterToTask('X')
            ],
            'n1' => [
                'GROUP_CODE' => 'G2',
                'DO_CLEAN' => 'N',
                'TASK_ID' => $obRights->LetterToTask('R')
            ],
            'n2' => [
                'GROUP_CODE' => '',
                'DO_CLEAN' => 'N',
                'TASK_ID' => ''
            ],
            'n3' => [
                'GROUP_CODE' => '',
                'DO_CLEAN' => 'N',
                'TASK_ID' => ''
            ]
        ],
    ];

    $groups = \CGroup::GetList($by = "sort", $order = "asc", array("ID" => "~2"));
    while ($r = $groups->GetNext()) {
        if ($r['STRING_ID'] === 'EMPLOYEES_s1') {
            $iblockRights['ipr']['n2']['GROUP_CODE'] = 'G' . $r['ID'];
            $iblockRights['ipr']['n2']['TASK_ID'] = $obRights->LetterToTask('E');

            $iblockRights['ipr_rmactions']['n2']['GROUP_CODE'] = 'G' . $r['ID'];
            $iblockRights['ipr_rmactions']['n2']['TASK_ID'] = $obRights->LetterToTask('R');

            $iblockRights['ipr_comp']['n2']['GROUP_CODE'] = 'G' . $r['ID'];
            $iblockRights['ipr_comp']['n2']['TASK_ID'] = $obRights->LetterToTask('R');

            $iblockRights['ipr_actions']['n2']['GROUP_CODE'] = 'G' . $r['ID'];
            $iblockRights['ipr_actions']['n2']['TASK_ID'] = $obRights->LetterToTask('R');

            $iblockRights['ipr_points']['n2']['GROUP_CODE'] = 'G' . $r['ID'];
            $iblockRights['ipr_points']['n2']['TASK_ID'] = $obRights->LetterToTask('R');

            $iblockRights['ku_news']['n2']['GROUP_CODE'] = 'G' . $r['ID'];
            $iblockRights['ku_news']['n2']['TASK_ID'] = $obRights->LetterToTask('R');
        } elseif ($r['STRING_ID'] === 'PERSONNEL_DEPARTMENT') {
            $iblockRights['ipr']['n3']['GROUP_CODE'] = 'G' . $r['ID'];
            $iblockRights['ipr']['n3']['TASK_ID'] = $obRights->LetterToTask('W');

            $iblockRights['ipr_competenties']['n3']['GROUP_CODE'] = 'G' . $r['ID'];
            $iblockRights['ipr_competenties']['n3']['TASK_ID'] = $obRights->LetterToTask('X');

            $iblockRights['ipr_positions']['n3']['GROUP_CODE'] = 'G' . $r['ID'];
            $iblockRights['ipr_positions']['n3']['TASK_ID'] = $obRights->LetterToTask('X');

            $iblockRights['ipr_events']['n3']['GROUP_CODE'] = 'G' . $r['ID'];
            $iblockRights['ipr_events']['n3']['TASK_ID'] = $obRights->LetterToTask('W');

            $iblockRights['ku_news']['n3']['GROUP_CODE'] = 'G' . $r['ID'];
            $iblockRights['ku_news']['n3']['TASK_ID'] = $obRights->LetterToTask('W');
        }
    }

    $iblocksData = [
        [
            'IBLOCK_TYPE_ID' => DEMO_IBLOCK_TYPE_ID,
            'LID' => 's1',
            'CODE' => 'ipr_competenties',
            'API_CODE' => 'IthiveCompetenties',
            'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLIBLOCKS_NAME1'),
            'ACTIVE' => 'Y',
            'SORT' => '10',
            'LIST_PAGE_URL' => '#SITE_DIR#/university/competenties/',
            'DETAIL_PAGE_URL' => '#SITE_DIR#/university/competenties/#ELEMENT_ID#/',
            'SECTION_PAGE_URL' => '#SITE_DIR#/university/competenties/',
            'INDEX_ELEMENT' => 'Y',
            'INDEX_SECTION' => 'Y',
            'WORKFLOW' => 'N',
            'BIZPROC' => 'N',
            'SECTION_CHOOSER' => 'L',
            'LIST_MODE' => '',
            'VERSION' => '2',
            'SECTIONS_NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLIBLOCKS_CATEGORIES'),
            'SECTION_NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLIBLOCKS_CATEGORY'),
            'ELEMENTS_NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLIBLOCKS_NAME1'),
            'ELEMENT_NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLIBLOCKS_COMPETENCE'),
            'RIGHTS_MODE' => 'E',
            'SECTION_PROPERTY' => 'N',
            'PROPERTY_INDEX' => 'N',
            'LANG_DIR' => '/',
            'RIGHTS' => $iblockRights['ipr_competenties']
        ],
        [
            'IBLOCK_TYPE_ID' => DEMO_IBLOCK_TYPE_ID,
            'LID' => 's1',
            'CODE' => 'ipr_positions',
            'API_CODE' => 'IthiveIprPositions',
            'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLIBLOCKS_NAME2'),
            'ACTIVE' => 'Y',
            'SORT' => '20',
            'LIST_PAGE_URL' => '#SITE_DIR#/university/positions/',
            'DETAIL_PAGE_URL' => '#SITE_DIR#/university/positions/#ELEMENT_ID#/',
            'SECTION_PAGE_URL' => '#SITE_DIR#/university/positions/',
            'INDEX_ELEMENT' => 'Y',
            'INDEX_SECTION' => 'Y',
            'WORKFLOW' => 'N',
            'BIZPROC' => 'Y',
            'SECTION_CHOOSER' => 'L',
            'LIST_MODE' => '',
            'VERSION' => '2',
            'SECTIONS_NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLIBLOCKS_SECTIONS'),
            'SECTION_NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLIBLOCKS_SECTION'),
            'ELEMENTS_NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLIBLOCKS_NAME2'),
            'ELEMENT_NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLIBLOCKS_POSITION'),
            'RIGHTS_MODE' => 'E',
            'SECTION_PROPERTY' => 'N',
            'PROPERTY_INDEX' => 'N',
            'LANG_DIR' => '/',
            'RIGHTS' => $iblockRights['ipr_positions']
        ],
        [
            'IBLOCK_TYPE_ID' => DEMO_IBLOCK_TYPE_ID,
            'LID' => 's1',
            'CODE' => 'ipr_events',
            'API_CODE' => 'IthiveIprEvents',
            'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLIBLOCKS_NAME3'),
            'ACTIVE' => 'Y',
            'SORT' => '40',
            'LIST_PAGE_URL' => '#SITE_DIR#/university/index.php?ID=#IBLOCK_ID#',
            'DETAIL_PAGE_URL' => '#SITE_DIR#/university/detail.php?ID=#ELEMENT_ID#',
            'SECTION_PAGE_URL' => '#SITE_DIR#/university/list.php?SECTION_ID=#SECTION_ID#',
            'INDEX_ELEMENT' => 'Y',
            'INDEX_SECTION' => 'Y',
            'WORKFLOW' => 'N',
            'BIZPROC' => 'Y',
            'SECTION_CHOOSER' => 'L',
            'LIST_MODE' => 'S',
            'VERSION' => '2',
            'SECTIONS_NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLIBLOCKS_SECTIONS'),
            'SECTION_NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLIBLOCKS_SECTION'),
            'ELEMENTS_NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLIBLOCKS_NAME3'),
            'ELEMENT_NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLIBLOCKS_NAME3'),
            'RIGHTS_MODE' => 'E',
            'SECTION_PROPERTY' => 'N',
            'PROPERTY_INDEX' => 'N',
            'LANG_DIR' => '/',
            'RIGHTS' => $iblockRights['ipr_events']
        ],
        [
            'IBLOCK_TYPE_ID' => DEMO_IBLOCK_TYPE_ID,
            'LID' => 's1',
            'CODE' => 'ipr_rmactions',
            'API_CODE' => 'IthiveIprRmactions',
            'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLIBLOCKS_NAME4'),
            'ACTIVE' => 'Y',
            'SORT' => '40',
            'LIST_PAGE_URL' => '',
            'DETAIL_PAGE_URL' => '',
            'SECTION_PAGE_URL' => '',
            'INDEX_ELEMENT' => 'Y',
            'INDEX_SECTION' => 'Y',
            'WORKFLOW' => 'N',
            'BIZPROC' => 'Y',
            'SECTION_CHOOSER' => 'L',
            'LIST_MODE' => '',
            'VERSION' => '2',
            'SECTIONS_NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLIBLOCKS_SECTIONS'),
            'SECTION_NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLIBLOCKS_SECTION'),
            'ELEMENTS_NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLIBLOCKS_DEVELOPMENTAL_ACTIONS'),
            'ELEMENT_NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLIBLOCKS_DEVELOPMENTAL_ACTION'),
            'RIGHTS_MODE' => 'E',
            'SECTION_PROPERTY' => 'N',
            'PROPERTY_INDEX' => 'N',
            'LANG_DIR' => '/',
            'RIGHTS' => $iblockRights['ipr_rmactions']
        ],
        [
            'IBLOCK_TYPE_ID' => DEMO_IBLOCK_TYPE_ID,
            'LID' => 's1',
            'CODE' => 'ipr',
            'API_CODE' => 'IthiveIpr',
            'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLIBLOCKS_NAME5'),
            'ACTIVE' => 'Y',
            'SORT' => '100',
            'LIST_PAGE_URL' => '',
            'DETAIL_PAGE_URL' => '',
            'SECTION_PAGE_URL' => '',
            'INDEX_ELEMENT' => 'Y',
            'INDEX_SECTION' => 'Y',
            'WORKFLOW' => 'N',
            'BIZPROC' => 'Y',
            'SECTION_CHOOSER' => 'L',
            'LIST_MODE' => '',
            'VERSION' => '2',
            'SECTIONS_NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLIBLOCKS_SECTIONS'),
            'SECTION_NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLIBLOCKS_SECTION'),
            'ELEMENTS_NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLIBLOCKS_IPRS'),
            'ELEMENT_NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLIBLOCKS_NAME5'),
            'RIGHTS_MODE' => 'E',
            'SECTION_PROPERTY' => 'N',
            'PROPERTY_INDEX' => 'N',
            'LANG_DIR' => '/',
            'RIGHTS' => $iblockRights['ipr']
        ],
        [
            'IBLOCK_TYPE_ID' => DEMO_IBLOCK_TYPE_ID,
            'LID' => 's1',
            'CODE' => 'ipr_comp',
            'API_CODE' => 'IthiveIprCompetenceInIpr',
            'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLIBLOCKS_NAME6'),
            'ACTIVE' => 'Y',
            'SORT' => '110',
            'LIST_PAGE_URL' => '',
            'DETAIL_PAGE_URL' => '',
            'SECTION_PAGE_URL' => '',
            'INDEX_ELEMENT' => 'Y',
            'INDEX_SECTION' => 'Y',
            'WORKFLOW' => 'N',
            'BIZPROC' => 'N',
            'SECTION_CHOOSER' => 'L',
            'LIST_MODE' => '',
            'VERSION' => '2',
            'SECTIONS_NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLIBLOCKS_SECTIONS'),
            'SECTION_NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLIBLOCKS_SECTION'),
            'ELEMENTS_NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLIBLOCKS_ELEMENTS'),
            'ELEMENT_NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLIBLOCKS_ELEMENT'),
            'RIGHTS_MODE' => 'E',
            'SECTION_PROPERTY' => 'N',
            'PROPERTY_INDEX' => 'N',
            'LANG_DIR' => '/',
            'RIGHTS' => $iblockRights['ipr_comp']
        ],
        [
            'IBLOCK_TYPE_ID' => DEMO_IBLOCK_TYPE_ID,
            'LID' => 's1',
            'CODE' => 'ipr_actions',
            'API_CODE' => 'IthiveIprActions',
            'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLIBLOCKS_NAME7'),
            'ACTIVE' => 'Y',
            'SORT' => '120',
            'LIST_PAGE_URL' => '',
            'DETAIL_PAGE_URL' => '',
            'SECTION_PAGE_URL' => '',
            'INDEX_ELEMENT' => 'Y',
            'INDEX_SECTION' => 'Y',
            'WORKFLOW' => 'N',
            'BIZPROC' => 'N',
            'SECTION_CHOOSER' => 'L',
            'LIST_MODE' => '',
            'VERSION' => '2',
            'SECTIONS_NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLIBLOCKS_SECTIONS'),
            'SECTION_NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLIBLOCKS_SECTION'),
            'ELEMENTS_NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLIBLOCKS_ELEMENTS'),
            'ELEMENT_NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLIBLOCKS_ELEMENT'),
            'RIGHTS_MODE' => 'E',
            'SECTION_PROPERTY' => 'N',
            'PROPERTY_INDEX' => 'N',
            'LANG_DIR' => '/',
            'RIGHTS' => $iblockRights['ipr_actions']
        ],
        [
            'IBLOCK_TYPE_ID' => DEMO_IBLOCK_TYPE_ID,
            'LID' => 's1',
            'CODE' => 'ipr_points',
            'API_CODE' => 'IthiveIprPoints',
            'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLIBLOCKS_NAME8'),
            'ACTIVE' => 'Y',
            'SORT' => '130',
            'LIST_PAGE_URL' => '',
            'DETAIL_PAGE_URL' => '',
            'SECTION_PAGE_URL' => '',
            'INDEX_ELEMENT' => 'Y',
            'INDEX_SECTION' => 'Y',
            'WORKFLOW' => 'N',
            'BIZPROC' => 'N',
            'SECTION_CHOOSER' => 'L',
            'LIST_MODE' => '',
            'VERSION' => '2',
            'SECTIONS_NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLIBLOCKS_SECTIONS'),
            'SECTION_NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLIBLOCKS_SECTION'),
            'ELEMENTS_NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLIBLOCKS_ELEMENTS'),
            'ELEMENT_NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLIBLOCKS_ELEMENT'),
            'RIGHTS_MODE' => 'E',
            'SECTION_PROPERTY' => 'N',
            'PROPERTY_INDEX' => 'N',
            'LANG_DIR' => '/',
            'RIGHTS' => $iblockRights['ipr_points']
        ],
        [
            'IBLOCK_TYPE_ID' => DEMO_IBLOCK_TYPE_ID,
            'LID' => 's1',
            'CODE' => 'ipr_type_actions',
            'NAME' => Loc::getMessage('ITHIVE_IPR_ACTIONS_INSTALLIBLOCKS_NAME8'),
            'ACTIVE' => 'Y',
            'SORT' => '130',
            'LIST_PAGE_URL' => '',
            'DETAIL_PAGE_URL' => '',
            'SECTION_PAGE_URL' => '',
            'INDEX_ELEMENT' => 'Y',
            'INDEX_SECTION' => 'Y',
            'WORKFLOW' => 'N',
            'BIZPROC' => 'N',
            'SECTION_CHOOSER' => 'L',
            'LIST_MODE' => '',
            'VERSION' => '2',
            'SECTIONS_NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLIBLOCKS_SECTIONS'),
            'SECTION_NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLIBLOCKS_SECTION'),
            'ELEMENTS_NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLIBLOCKS_ELEMENTS'),
            'ELEMENT_NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLIBLOCKS_ELEMENT'),
            'RIGHTS_MODE' => 'E',
            'SECTION_PROPERTY' => 'N',
            'PROPERTY_INDEX' => 'N',
            'LANG_DIR' => '/',
            'RIGHTS' => $iblockRights['ipr_type_actions']
        ],
        [
            'IBLOCK_TYPE_ID' => DEMO_IBLOCK_TYPE_ID,
            'LID' => 's1',
            'CODE' => 'ku_news',
            'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLIBLOCKS_NAME9'),
            'ACTIVE' => 'Y',
            'SORT' => '600',
            'LIST_PAGE_URL' => '#SITE_DIR# /university/news/',
            'DETAIL_PAGE_URL' => '#SITE_DIR# /university/news/#CODE#/',
            'SECTION_PAGE_URL' => '#SITE_DIR# /university/news/',
            'INDEX_ELEMENT' => 'Y',
            'INDEX_SECTION' => 'N',
            'WORKFLOW' => 'N',
            'BIZPROC' => 'N',
            'SECTION_CHOOSER' => 'L',
            'LIST_MODE' => '',
            'VERSION' => '2',
            'SECTIONS_NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLIBLOCKS_SECTIONS'),
            'SECTION_NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLIBLOCKS_SECTION'),
            'ELEMENTS_NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLIBLOCKS_NEWS'),
            'ELEMENT_NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLIBLOCKS_NEW'),
            'RIGHTS_MODE' => 'E',
            'SECTION_PROPERTY' => '',
            'PROPERTY_INDEX' => '',
            'LANG_DIR' => '/',
            'RIGHTS' => $iblockRights['ku_news']
        ],
        [
            'IBLOCK_TYPE_ID' => DEMO_IBLOCK_TYPE_ID,
            'LID' => 's1',
            'CODE' => 'ipr_program_templates',
            'API_CODE' => 'ProgramTemplates',
            'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLIBLOCKS_NAME10'),
            'ACTIVE' => 'Y',
            'SORT' => '120',
            'LIST_PAGE_URL' => '',
            'DETAIL_PAGE_URL' => '',
            'SECTION_PAGE_URL' => '',
            'INDEX_ELEMENT' => 'Y',
            'INDEX_SECTION' => 'Y',
            'WORKFLOW' => 'N',
            'BIZPROC' => 'N',
            'SECTION_CHOOSER' => 'L',
            'LIST_MODE' => '',
            'VERSION' => '2',
            'SECTIONS_NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLIBLOCKS_SECTIONS'),
            'SECTION_NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLIBLOCKS_SECTION'),
            'ELEMENTS_NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLIBLOCKS_ELEMENTS'),
            'ELEMENT_NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLIBLOCKS_ELEMENT'),
            'RIGHTS_MODE' => 'E',
            'SECTION_PROPERTY' => 'N',
            'PROPERTY_INDEX' => 'N',
            'LANG_DIR' => '/',
            'RIGHTS' => $iblockRights['ipr_program_templates']
        ],
    ];

    $iblocks = [];
    $dbIblocks = \CIBlock::GetList(["SORT" => "ASC"], ['TYPE' => DEMO_IBLOCK_TYPE_ID]);
    while ($iblock = $dbIblocks->fetch()) {
        $iblocks[$iblock['CODE']] = $iblock['ID'];
    }

    foreach ($iblocksData as $iblock) {
        if (!isset($iblocks[$iblock['CODE']])) {
            if ($iblock['CODE'] == "ipr_competenties") {
                $checkIblock360 = \CIBlock::GetList(["SORT" => "ASC"], ['TYPE' => "assessment_360", "CODE" => "assessment_360_competenties"])->fetch();
                if (empty($checkIblock360)) {
                    $ib = new CIBlock;
                    $ib->Add($iblock);
                }
            } else {
                $ib = new CIBlock;
                $ib->Add($iblock);
            }
        }
    }

}

function uninstallIblocks()
{
    $moduleAssessmentInstalled = false;
    if (Loader::includeModule("ithive.assessment360")) $moduleAssessmentInstalled = true;
    $dbIblocks = \CIBlock::GetList(["SORT" => "ASC"], ['TYPE' => DEMO_IBLOCK_TYPE_ID]);
    while ($iblock = $dbIblocks->fetch()) {
        if ($moduleAssessmentInstalled) {
            if (($iblock['CODE'] == "ipr_competenties") || ($iblock['CODE'] == "ipr_positions")) {
                continue;
            } else {
                CIBlock::Delete($iblock['ID']);
            }
        } else {
            CIBlock::Delete($iblock['ID']);
        }

    }
    $iblockPositionsGroups = \CIBlock::GetList(["SORT" => "ASC"], ["TYPE" => "lists", "CODE" => "ithive_positions_groups"])->fetch();
    if (!empty($iblockPositionsGroups)) {
        CIBlock::Delete($iblockPositionsGroups['ID']);
    }
}

function getAlreadyExistprops($iblockId)
{
    $props = PropertyTable::getList([
        'filter' => ['IBLOCK_ID' => $iblockId],
        'select' => ['ID', 'CODE']
    ])->fetchAll();
    $props = array_column($props, 'ID', 'CODE');
    return $props;
}

function installProps()
{
    $iblocks = [];
    $dbIblocks = \CIBlock::GetList(["SORT" => "ASC"], ['TYPE' => DEMO_IBLOCK_TYPE_ID]);
    while ($iblock = $dbIblocks->fetch()) {
        $iblocks[$iblock['CODE']] = $iblock['ID'];
    }

    $dbIblocks = \CIBlock::GetList(["SORT" => "ASC"], ['TYPE' => 'events']);
    while ($iblock = $dbIblocks->fetch()) {
        $iblocks[$iblock['CODE']] = $iblock['ID'];
    }

    $dbIblocks = \CIBlock::GetList(["SORT" => "ASC"], ['TYPE' => 'structure']);
    while ($iblock = $dbIblocks->fetch()) {
        $iblocks[$iblock['CODE']] = $iblock['ID'];
    }
    $alreadyExistProps = [];
    //получить старые свойства ИБ
    foreach ($iblocks as $iblockCode => $value) {
        $alreadyExistProps[$iblockCode] = getAlreadyExistprops($value);
    }
    $iblockProps = [
        'ipr_competenties' => [
            [
                'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_NAME4'),
                'SORT' => '40',
                'CODE' => 'REQ_COUR',
                'PROPERTY_TYPE' => 'S',
                'LIST_TYPE' => 'L',
                'MULTIPLE' => 'Y',
                'MULTIPLE_CNT' => '5',
                'LINK_IBLOCK_ID' => '0',
                'WITH_DESCRIPTION' => 'N',
                'SEARCHABLE' => 'N',
                'FILTRABLE' => 'N',
                'IS_REQUIRED' => 'N',
                'VERSION' => '2',
                'USER_TYPE' => 'ithive_propertylink',
                'USER_TYPE_SETTINGS' => [
                    'DATA_SOURCE' => 'learning_course',
                    'SORT_BY1' => 'NAME',
                    'SORT_ORDER1' => 'ASC',
                    'SORT_BY2' => 'ID',
                    'SORT_ORDER2' => 'DESC',
                    'CHECK_PERMISSIONS' => 'Y',
                    'COURSE_URL' => '',
                    'HIDE_COURSES' => [
                        0 => ''
                    ],
                    'INTERFACE' => 'selectsearch',
                    'PUBLIC_EDIT_TEMPLATE' => '',
                    'ADMIN_EDIT_TEMPLATE' => '',
                    'ADMIN_FILTER_EDIT_TEMPLATE' => ''
                ]
            ],
            [
                'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_NAME5'),
                'SORT' => '50',
                'CODE' => 'RECOM_COUR',
                'PROPERTY_TYPE' => 'S',
                'LIST_TYPE' => 'L',
                'MULTIPLE' => 'Y',
                'MULTIPLE_CNT' => '5',
                'LINK_IBLOCK_ID' => '0',
                'WITH_DESCRIPTION' => 'N',
                'SEARCHABLE' => 'N',
                'FILTRABLE' => 'N',
                'IS_REQUIRED' => 'N',
                'VERSION' => '2',
                'USER_TYPE' => 'ithive_propertylink',
                'USER_TYPE_SETTINGS' => [
                    'DATA_SOURCE' => 'learning_course',
                    'SORT_BY1' => 'NAME',
                    'SORT_ORDER1' => 'ASC',
                    'SORT_BY2' => 'ID',
                    'SORT_ORDER2' => 'DESC',
                    'CHECK_PERMISSIONS' => 'Y',
                    'COURSE_URL' => '',
                    'HIDE_COURSES' => [
                        0 => ''
                    ],
                    'INTERFACE' => 'selectsearch',
                    'PUBLIC_EDIT_TEMPLATE' => '',
                    'ADMIN_EDIT_TEMPLATE' => '',
                    'ADMIN_FILTER_EDIT_TEMPLATE' => ''
                ]
            ],
            [
                'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_NAME58'),
                'SORT' => '60',
                'CODE' => 'ICON_CODE',
                'PROPERTY_TYPE' => 'S',
                'LIST_TYPE' => 'L',
                'MULTIPLE' => 'N',
                'MULTIPLE_CNT' => '5',
                'LINK_IBLOCK_ID' => '0',
                'WITH_DESCRIPTION' => 'N',
                'SEARCHABLE' => 'N',
                'FILTRABLE' => 'N',
                'IS_REQUIRED' => 'N',
                'VERSION' => '2',
                'USER_TYPE' => '',
                'USER_TYPE_SETTINGS' => '',
                'HINT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_NAME58_HINT'),
            ],
            [
                'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_NAME59'),
                'SORT' => '70',
                'CODE' => 'ICON_COLOR',
                'PROPERTY_TYPE' => 'L',
                'LIST_TYPE' => 'L',
                'MULTIPLE' => 'N',
                'MULTIPLE_CNT' => '5',
                'LINK_IBLOCK_ID' => '0',
                'WITH_DESCRIPTION' => 'N',
                'SEARCHABLE' => 'N',
                'FILTRABLE' => 'N',
                'IS_REQUIRED' => 'Y',
                'VERSION' => '2',
                'USER_TYPE' => '',
                'USER_TYPE_SETTINGS' => '',
                'VALUES' => [
                    ['XML_ID' => '#F93C92-#D82376', 'VALUE' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_VALUE49'), 'DEF' => 'Y', 'SORT' => '10'],
                    ['XML_ID' => '#BF55ED-#A138CF', 'VALUE' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_VALUE50'), 'DEF' => 'N', 'SORT' => '20'],
                    ['XML_ID' => '#B5179E-#90107E', 'VALUE' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_VALUE51'), 'DEF' => 'N', 'SORT' => '30'],
                    ['XML_ID' => '#7B2CBF-#5F179D', 'VALUE' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_VALUE52'), 'DEF' => 'N', 'SORT' => '40'],
                    ['XML_ID' => '#560BAD-#460E88', 'VALUE' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_VALUE53'), 'DEF' => 'N', 'SORT' => '50'],

                    ['XML_ID' => '#87D37B-#6EBD61', 'VALUE' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_VALUE54'), 'DEF' => 'N', 'SORT' => '60'],
                    ['XML_ID' => '#AACC00-#9AAF30', 'VALUE' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_VALUE55'), 'DEF' => 'N', 'SORT' => '70'],
                    ['XML_ID' => '#00B169-#079259', 'VALUE' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_VALUE56'), 'DEF' => 'N', 'SORT' => '80'],
                    ['XML_ID' => '#50A32A-#3C831C', 'VALUE' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_VALUE57'), 'DEF' => 'N', 'SORT' => '90'],
                    ['XML_ID' => '#008000-#066B06', 'VALUE' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_VALUE58'), 'DEF' => 'N', 'SORT' => '100'],

                    ['XML_ID' => '#FFB700-#E5A603', 'VALUE' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_VALUE59'), 'DEF' => 'N', 'SORT' => '110'],
                    ['XML_ID' => '#FF9500-#E58907', 'VALUE' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_VALUE60'), 'DEF' => 'N', 'SORT' => '120'],
                    ['XML_ID' => '#FF7B00-#E37208', 'VALUE' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_VALUE61'), 'DEF' => 'N', 'SORT' => '130'],
                    ['XML_ID' => '#FF5400-#E54F05', 'VALUE' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_VALUE62'), 'DEF' => 'N', 'SORT' => '140'],
                    ['XML_ID' => '#EF233C-#DB1B32', 'VALUE' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_VALUE63'), 'DEF' => 'N', 'SORT' => '150'],

                    ['XML_ID' => '#4ECDC4-#35B4AB', 'VALUE' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_VALUE64'), 'DEF' => 'N', 'SORT' => '160'],
                    ['XML_ID' => '#5BCCEF-#39B0D4', 'VALUE' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_VALUE65'), 'DEF' => 'N', 'SORT' => '170'],
                    ['XML_ID' => '#4895EF-#2F7CD7', 'VALUE' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_VALUE66'), 'DEF' => 'N', 'SORT' => '180'],
                    ['XML_ID' => '#304DD1-#1A35B1', 'VALUE' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_VALUE67'), 'DEF' => 'N', 'SORT' => '190'],
                    ['XML_ID' => '#1F3A93-#162A6A', 'VALUE' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_VALUE68'), 'DEF' => 'N', 'SORT' => '200'],
                ]
            ],
            [
                'NAME' => Loc::getMessage('ITHIVE_IPR_IBLOCK_PROPERTY__TASK_TEMPLATES'),
                'ACTIVE' => 'Y',
                'SORT' => '500',
                'CODE' => 'TASK_TEMPLATES',
                'DEFAULT_VALUE' => '',
                'PROPERTY_TYPE' => 'S',
                'ROW_COUNT' => '1',
                'COL_COUNT' => '30',
                'LIST_TYPE' => 'L',
                'MULTIPLE' => 'Y',
                'XML_ID' => NULL,
                'FILE_TYPE' => '',
                'MULTIPLE_CNT' => '5',
                'LINK_IBLOCK_ID' => '0',
                'WITH_DESCRIPTION' => 'Y',
                'SEARCHABLE' => 'Y',
                'FILTRABLE' => 'Y',
                'IS_REQUIRED' => 'N',
                'VERSION' => '2',
                'USER_TYPE' => NULL,
                'USER_TYPE_SETTINGS' => NULL,
                'HINT' => '',
                'FEATURES' =>
                    [
                        0 => [
                            'MODULE_ID' => 'iblock',
                            'FEATURE_ID' => 'DETAIL_PAGE_SHOW',
                            'IS_ENABLED' => 'Y',
                        ],
                        1 => [
                            'MODULE_ID' => 'iblock',
                            'FEATURE_ID' => 'LIST_PAGE_SHOW',
                            'IS_ENABLED' => 'Y',
                        ]
                    ],
            ]
        ],
        'ipr_positions' => [
            [
                'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_NAME6'),
                'SORT' => '10',
                'CODE' => 'LEVEL',
                'PROPERTY_TYPE' => 'L',
                'LIST_TYPE' => 'L',
                'MULTIPLE' => 'N',
                'MULTIPLE_CNT' => '5',
                'LINK_IBLOCK_ID' => '0',
                'WITH_DESCRIPTION' => 'N',
                'SEARCHABLE' => 'N',
                'FILTRABLE' => 'N',
                'IS_REQUIRED' => 'Y',
                'VERSION' => '2',
                'USER_TYPE' => '',
                'USER_TYPE_SETTINGS' => '',
                'VALUES' => [
                    ['XML_ID' => 'PL1', 'VALUE' => '1', 'DEF' => 'Y', 'SORT' => '10'],
                    ['XML_ID' => 'PL2', 'VALUE' => '2', 'DEF' => 'N', 'SORT' => '20'],
                    ['XML_ID' => 'PL3', 'VALUE' => '3', 'DEF' => 'N', 'SORT' => '30'],
                    ['XML_ID' => 'PL4', 'VALUE' => '4', 'DEF' => 'N', 'SORT' => '40'],
                    ['XML_ID' => 'PL5', 'VALUE' => '5', 'DEF' => 'N', 'SORT' => '50'],
                    ['XML_ID' => 'PL6', 'VALUE' => '6', 'DEF' => 'N', 'SORT' => '60'],
                    ['XML_ID' => 'PL7', 'VALUE' => '7', 'DEF' => 'N', 'SORT' => '70'],
                    ['XML_ID' => 'PL8', 'VALUE' => '8', 'DEF' => 'N', 'SORT' => '80'],
                    ['XML_ID' => 'PL9', 'VALUE' => '9', 'DEF' => 'N', 'SORT' => '90'],
                    ['XML_ID' => 'PL10', 'VALUE' => '10', 'DEF' => 'N', 'SORT' => '100']
                ]
            ],
            [
                'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_NAME7'),
                'SORT' => '20',
                'CODE' => 'LEVELUP',
                'PROPERTY_TYPE' => 'E',
                'LIST_TYPE' => 'L',
                'MULTIPLE' => 'Y',
                'MULTIPLE_CNT' => '5',
                'LINK_IBLOCK_ID' => $iblocks['ipr_positions'],
                'WITH_DESCRIPTION' => 'N',
                'SEARCHABLE' => 'N',
                'FILTRABLE' => 'N',
                'IS_REQUIRED' => 'N',
                'VERSION' => '2',
                'USER_TYPE' => '',
                'USER_TYPE_SETTINGS' => ''
            ],
            [
                'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_LEVELUP_HOR'),
                'SORT' => '20',
                'CODE' => 'LEVELUP_HOR',
                'PROPERTY_TYPE' => 'E',
                'LIST_TYPE' => 'L',
                'MULTIPLE' => 'Y',
                'MULTIPLE_CNT' => '5',
                'LINK_IBLOCK_ID' => $iblocks['ipr_positions'],
                'WITH_DESCRIPTION' => 'N',
                'SEARCHABLE' => 'N',
                'FILTRABLE' => 'N',
                'IS_REQUIRED' => 'N',
                'VERSION' => '2',
                'USER_TYPE' => '',
                'USER_TYPE_SETTINGS' => ''
            ],
            [
                'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_NAME8'),
                'SORT' => '30',
                'CODE' => 'COMP_REQ',
                'PROPERTY_TYPE' => 'E',
                'LIST_TYPE' => 'L',
                'MULTIPLE' => 'Y',
                'MULTIPLE_CNT' => '5',
                'LINK_IBLOCK_ID' => $iblocks['ipr_competenties'],
                'WITH_DESCRIPTION' => 'N',
                'SEARCHABLE' => 'N',
                'FILTRABLE' => 'N',
                'IS_REQUIRED' => 'N',
                'VERSION' => '2',
                'USER_TYPE' => '',
                'USER_TYPE_SETTINGS' => ''
            ],
            [
                'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_NAME9'),
                'SORT' => '40',
                'CODE' => 'COMP_RECOM',
                'PROPERTY_TYPE' => 'E',
                'LIST_TYPE' => 'L',
                'MULTIPLE' => 'Y',
                'MULTIPLE_CNT' => '5',
                'LINK_IBLOCK_ID' => $iblocks['ipr_competenties'],
                'WITH_DESCRIPTION' => 'N',
                'SEARCHABLE' => 'N',
                'FILTRABLE' => 'N',
                'IS_REQUIRED' => 'N',
                'VERSION' => '2',
                'USER_TYPE' => '',
                'USER_TYPE_SETTINGS' => ''
            ],
            [
                'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_COMPETENCE_LEVELS'),
                'ACTIVE' => 'Y',
                'SORT' => '500',
                'CODE' => 'COMPETENCE_LEVELS',
                'DEFAULT_VALUE' => '',
                'PROPERTY_TYPE' => 'S',
                'ROW_COUNT' => '1',
                'COL_COUNT' => '30',
                'LIST_TYPE' => 'L',
                'MULTIPLE' => 'N',
                'XML_ID' => NULL,
                'FILE_TYPE' => '',
                'MULTIPLE_CNT' => '5',
                'LINK_IBLOCK_ID' => '0',
                'WITH_DESCRIPTION' => 'Y',
                'SEARCHABLE' => 'N',
                'FILTRABLE' => 'Y',
                'IS_REQUIRED' => 'N',
                'VERSION' => '2',
                'USER_TYPE' => NULL,
                'USER_TYPE_SETTINGS' => NULL,
                'HINT' => '',
                'FEATURES' => [
                    0 => [
                        'MODULE_ID' => 'iblock',
                        'FEATURE_ID' => 'DETAIL_PAGE_SHOW',
                        'IS_ENABLED' => 'Y',
                    ],
                    1 => [
                        'MODULE_ID' => 'iblock',
                        'FEATURE_ID' => 'LIST_PAGE_SHOW',
                        'IS_ENABLED' => 'Y',
                    ],
                ],
            ]
        ],
        'ipr_events' => [
            [
                'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_NAME10'),
                'SORT' => '10',
                'CODE' => 'LINK_EVENT',
                'PROPERTY_TYPE' => 'S',
                'LIST_TYPE' => 'L',
                'MULTIPLE' => 'N',
                'MULTIPLE_CNT' => '5',
                'LINK_IBLOCK_ID' => '0',
                'WITH_DESCRIPTION' => 'N',
                'SEARCHABLE' => 'N',
                'FILTRABLE' => 'N',
                'IS_REQUIRED' => 'N',
                'VERSION' => '2',
                'USER_TYPE' => 'LinkEvent',
                'USER_TYPE_SETTINGS' => ''
            ],
            [
                'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_NAME11'),
                'SORT' => '20',
                'CODE' => 'DURATION',
                'DEFAULT_VALUE' => '60',
                'PROPERTY_TYPE' => 'N',
                'LIST_TYPE' => 'L',
                'MULTIPLE' => 'N',
                'MULTIPLE_CNT' => '5',
                'LINK_IBLOCK_ID' => '0',
                'WITH_DESCRIPTION' => 'N',
                'SEARCHABLE' => 'N',
                'FILTRABLE' => 'N',
                'IS_REQUIRED' => 'N',
                'VERSION' => '2',
                'USER_TYPE' => '',
                'USER_TYPE_SETTINGS' => ''
            ],
            [
                'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_NAME12'),
                'SORT' => '25',
                'CODE' => 'REMIND',
                'PROPERTY_TYPE' => 'L',
                'LIST_TYPE' => 'L',
                'MULTIPLE' => 'Y',
                'MULTIPLE_CNT' => '5',
                'LINK_IBLOCK_ID' => '0',
                'WITH_DESCRIPTION' => 'N',
                'SEARCHABLE' => 'N',
                'FILTRABLE' => 'N',
                'IS_REQUIRED' => 'N',
                'VERSION' => '2',
                'USER_TYPE' => '',
                'USER_TYPE_SETTINGS' => '',
                'VALUES' => [
                    ['XML_ID' => '15.0', 'VALUE' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_VALUE7'), 'DEF' => 'N', 'SORT' => '15'],
                    ['XML_ID' => '30.0', 'VALUE' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_VALUE8'), 'DEF' => 'N', 'SORT' => '30'],
                    ['XML_ID' => '60.0', 'VALUE' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_VALUE9'), 'DEF' => 'Y', 'SORT' => '60'],
                    ['XML_ID' => '120.0', 'VALUE' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_VALUE10'), 'DEF' => 'N', 'SORT' => '120'],
                    ['XML_ID' => '180.0', 'VALUE' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_VALUE11'), 'DEF' => 'N', 'SORT' => '180'],
                    ['XML_ID' => '240.0', 'VALUE' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_VALUE12'), 'DEF' => 'N', 'SORT' => '240'],
                    ['XML_ID' => '720.0', 'VALUE' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_VALUE13'), 'DEF' => 'N', 'SORT' => '720'],
                    ['XML_ID' => '1440.0', 'VALUE' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_VALUE14'), 'DEF' => 'N', 'SORT' => '1440']
                ]
            ],
            [
                'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_NAME13'),
                'SORT' => '30',
                'CODE' => 'REQUIRED',
                'PROPERTY_TYPE' => 'E',
                'LIST_TYPE' => 'L',
                'MULTIPLE' => 'Y',
                'MULTIPLE_CNT' => '2',
                'LINK_IBLOCK_ID' => $iblocks['ipr_competenties'],
                'WITH_DESCRIPTION' => 'N',
                'SEARCHABLE' => 'N',
                'FILTRABLE' => 'N',
                'IS_REQUIRED' => 'N',
                'VERSION' => '2',
                'USER_TYPE' => '',
                'USER_TYPE_SETTINGS' => ''
            ],
            [
                'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_NAME14'),
                'SORT' => '40',
                'CODE' => 'RECOMMENDED',
                'PROPERTY_TYPE' => 'E',
                'LIST_TYPE' => 'L',
                'MULTIPLE' => 'Y',
                'MULTIPLE_CNT' => '2',
                'LINK_IBLOCK_ID' => $iblocks['ipr_competenties'],
                'WITH_DESCRIPTION' => 'N',
                'SEARCHABLE' => 'N',
                'FILTRABLE' => 'N',
                'IS_REQUIRED' => 'N',
                'VERSION' => '2',
                'USER_TYPE' => '',
                'USER_TYPE_SETTINGS' => ''
            ],
            [
                'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_NAME15'),
                'SORT' => '50',
                'CODE' => 'HOST',
                'PROPERTY_TYPE' => 'S',
                'LIST_TYPE' => 'L',
                'MULTIPLE' => 'N',
                'MULTIPLE_CNT' => '5',
                'LINK_IBLOCK_ID' => '0',
                'WITH_DESCRIPTION' => 'N',
                'SEARCHABLE' => 'N',
                'FILTRABLE' => 'N',
                'IS_REQUIRED' => 'Y',
                'VERSION' => '2',
                'USER_TYPE' => 'UserID',
                'USER_TYPE_SETTINGS' => ''
            ],
            [
                'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_NAME17'),
                'SORT' => '70',
                'CODE' => 'PLACE',
                'PROPERTY_TYPE' => 'S',
                "ACTIVE" => "Y",
                "USER_TYPE" => "ithive_propertylink",
                'USER_TYPE_SETTINGS' =>
                    [
                        'DATA_SOURCE' => 'calendar',
                        'INTERFACE' => 'ajax',
                        'PUBLIC_EDIT_TEMPLATE' => '',
                        'ADMIN_EDIT_TEMPLATE' => '',
                        'ADMIN_FILTER_EDIT_TEMPLATE' => '',
                    ],
                'MULTIPLE' => 'N',
                'SEARCHABLE' => 'N',
                'FILTRABLE' => 'N',
                'IS_REQUIRED' => 'N',
                'VERSION' => '2',
            ],
            [
                'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_NAME_LINK'),
                'SORT' => '120',
                'CODE' => 'LINK',
                'PROPERTY_TYPE' => 'S',
                'LIST_TYPE' => 'L',
                'MULTIPLE' => 'N',
                'MULTIPLE_CNT' => '5',
                'LINK_IBLOCK_ID' => '0',
                'WITH_DESCRIPTION' => 'N',
                'SEARCHABLE' => 'N',
                'FILTRABLE' => 'N',
                'IS_REQUIRED' => 'N',
                'VERSION' => '2',
                'USER_TYPE' => '',
                'USER_TYPE_SETTINGS' => ''
            ],
            [
                'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_NAME_PRICE'),
                'SORT' => '130',
                'CODE' => 'PRICE',
                'PROPERTY_TYPE' => 'S',
                'LIST_TYPE' => 'L',
                'MULTIPLE' => 'N',
                'MULTIPLE_CNT' => '5',
                'LINK_IBLOCK_ID' => '0',
                'WITH_DESCRIPTION' => 'N',
                'SEARCHABLE' => 'N',
                'FILTRABLE' => 'N',
                'IS_REQUIRED' => 'N',
                'VERSION' => '2',
                'USER_TYPE' => '',
                'USER_TYPE_SETTINGS' => ''
            ]
        ],
        'ipr_rmactions' => [
            [
                'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_NAME18'),
                'SORT' => '20',
                'CODE' => 'REQUIRED',
                'PROPERTY_TYPE' => 'E',
                'LIST_TYPE' => 'L',
                'MULTIPLE' => 'Y',
                'MULTIPLE_CNT' => '2',
                'LINK_IBLOCK_ID' => $iblocks['ipr_competenties'],
                'WITH_DESCRIPTION' => 'N',
                'SEARCHABLE' => 'N',
                'FILTRABLE' => 'N',
                'IS_REQUIRED' => 'N',
                'VERSION' => '2',
                'USER_TYPE' => '',
                'USER_TYPE_SETTINGS' => ''
            ],
            [
                'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_NAME19'),
                'SORT' => '30',
                'CODE' => 'RECOMMENDED',
                'PROPERTY_TYPE' => 'E',
                'LIST_TYPE' => 'L',
                'MULTIPLE' => 'Y',
                'MULTIPLE_CNT' => '2',
                'LINK_IBLOCK_ID' => $iblocks['ipr_competenties'],
                'WITH_DESCRIPTION' => 'N',
                'SEARCHABLE' => 'N',
                'FILTRABLE' => 'N',
                'IS_REQUIRED' => 'N',
                'VERSION' => '2',
                'USER_TYPE' => '',
                'USER_TYPE_SETTINGS' => ''
            ],
            [
                'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_NAME21'),
                'SORT' => '1000',
                'CODE' => 'PRIVATE',
                'PROPERTY_TYPE' => 'S',
                'LIST_TYPE' => 'L',
                'MULTIPLE' => 'N',
                'MULTIPLE_CNT' => '5',
                'LINK_IBLOCK_ID' => '0',
                'WITH_DESCRIPTION' => 'N',
                'SEARCHABLE' => 'N',
                'FILTRABLE' => 'N',
                'IS_REQUIRED' => 'N',
                'VERSION' => '2',
                'USER_TYPE' => 'UserID',
                'USER_TYPE_SETTINGS' => ''
            ],
        ],
        'ipr' => [
            [
                'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_NAME22'),
                'SORT' => '500',
                'CODE' => 'SOTRUDNIK',
                'PROPERTY_TYPE' => 'S',
                'LIST_TYPE' => 'L',
                'MULTIPLE' => 'N',
                'MULTIPLE_CNT' => '5',
                'LINK_IBLOCK_ID' => '0',
                'WITH_DESCRIPTION' => 'N',
                'SEARCHABLE' => 'N',
                'FILTRABLE' => 'N',
                'IS_REQUIRED' => 'Y',
                'VERSION' => '2',
                'USER_TYPE' => 'UserID',
                'USER_TYPE_SETTINGS' => ''
            ],
            [
                'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_NAME23'),
                'SORT' => '500',
                'CODE' => 'PERIOD',
                'PROPERTY_TYPE' => 'L',
                'LIST_TYPE' => 'L',
                'MULTIPLE' => 'N',
                'MULTIPLE_CNT' => '5',
                'LINK_IBLOCK_ID' => '0',
                'WITH_DESCRIPTION' => 'N',
                'SEARCHABLE' => 'N',
                'FILTRABLE' => 'N',
                'IS_REQUIRED' => 'Y',
                'VERSION' => '2',
                'USER_TYPE' => '',
                'USER_TYPE_SETTINGS' => '',
                'VALUES' => [
                    ['XML_ID' => '6', 'VALUE' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_VALUE15'), 'DEF' => 'N', 'SORT' => '100'],
                    ['XML_ID' => '9', 'VALUE' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_VALUE16'), 'DEF' => 'N', 'SORT' => '200'],
                    ['XML_ID' => '12', 'VALUE' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_VALUE17'), 'DEF' => 'Y', 'SORT' => '300'],
                    ['XML_ID' => '18', 'VALUE' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_VALUE18'), 'DEF' => 'N', 'SORT' => '400'],
                    ['XML_ID' => '24', 'VALUE' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_VALUE19'), 'DEF' => 'N', 'SORT' => '500']
                ]
            ],
            [
                'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_NAME24'),
                'SORT' => '500',
                'CODE' => 'FINISH_DATE',
                'PROPERTY_TYPE' => 'S',
                'LIST_TYPE' => 'L',
                'MULTIPLE' => 'N',
                'MULTIPLE_CNT' => '5',
                'LINK_IBLOCK_ID' => '0',
                'WITH_DESCRIPTION' => 'N',
                'SEARCHABLE' => 'N',
                'FILTRABLE' => 'N',
                'IS_REQUIRED' => 'Y',
                'VERSION' => '2',
                'USER_TYPE' => 'Date',
                'USER_TYPE_SETTINGS' => ''
            ],
            [
                'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_NAME25'),
                'SORT' => '500',
                'CODE' => 'TARGET',
                'PROPERTY_TYPE' => 'L',
                'LIST_TYPE' => 'L',
                'MULTIPLE' => 'N',
                'MULTIPLE_CNT' => '5',
                'LINK_IBLOCK_ID' => '0',
                'WITH_DESCRIPTION' => 'N',
                'SEARCHABLE' => 'N',
                'FILTRABLE' => 'N',
                'IS_REQUIRED' => 'Y',
                'VERSION' => '2',
                'USER_TYPE' => '',
                'USER_TYPE_SETTINGS' => '',
                'VALUES' => [
                    ['XML_ID' => 'KR', 'VALUE' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_VALUE20'), 'DEF' => 'N', 'SORT' => '500'],
                    ['XML_ID' => 'RK', 'VALUE' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_VALUE21'), 'DEF' => 'Y', 'SORT' => '500']
                ]
            ],
            [
                'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_NAME26'),
                'SORT' => '500',
                'CODE' => 'TARGET_POSITION',
                'PROPERTY_TYPE' => 'E',
                'LIST_TYPE' => 'L',
                'MULTIPLE' => 'N',
                'MULTIPLE_CNT' => '5',
                'LINK_IBLOCK_ID' => $iblocks['ipr_positions'],
                'WITH_DESCRIPTION' => 'N',
                'SEARCHABLE' => 'N',
                'FILTRABLE' => 'N',
                'IS_REQUIRED' => 'Y',
                'VERSION' => '2',
                'USER_TYPE' => '',
                'USER_TYPE_SETTINGS' => ''
            ],
            [
                'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_NAME27'),
                'SORT' => '500',
                'CODE' => 'TARGET_DEPT',
                'PROPERTY_TYPE' => 'G',
                'LIST_TYPE' => 'L',
                'MULTIPLE' => 'N',
                'MULTIPLE_CNT' => '5',
                'LINK_IBLOCK_ID' => $iblocks['departments'],
                'WITH_DESCRIPTION' => 'N',
                'SEARCHABLE' => 'N',
                'FILTRABLE' => 'N',
                'IS_REQUIRED' => 'N',
                'VERSION' => '2',
                'USER_TYPE' => '',
                'USER_TYPE_SETTINGS' => ''
            ],
            [
                'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_NAME28'),
                'SORT' => '500',
                'CODE' => 'RESRV',
                'PROPERTY_TYPE' => 'L',
                'LIST_TYPE' => 'L',
                'MULTIPLE' => 'N',
                'MULTIPLE_CNT' => '5',
                'LINK_IBLOCK_ID' => '0',
                'WITH_DESCRIPTION' => 'N',
                'SEARCHABLE' => 'N',
                'FILTRABLE' => 'N',
                'IS_REQUIRED' => 'N',
                'VERSION' => '2',
                'USER_TYPE' => '',
                'USER_TYPE_SETTINGS' => '',
                'VALUES' => [
                    ['XML_ID' => 'ST', 'VALUE' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_VALUE22'), 'DEF' => 'N', 'SORT' => '500'],
                    ['XML_ID' => 'TK', 'VALUE' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_VALUE23'), 'DEF' => 'N', 'SORT' => '500']
                ]
            ],
            [
                'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_NAME29'),
                'SORT' => '500',
                'CODE' => 'STATUS',
                'PROPERTY_TYPE' => 'L',
                'LIST_TYPE' => 'L',
                'MULTIPLE' => 'N',
                'MULTIPLE_CNT' => '5',
                'LINK_IBLOCK_ID' => '0',
                'WITH_DESCRIPTION' => 'N',
                'SEARCHABLE' => 'N',
                'FILTRABLE' => 'N',
                'IS_REQUIRED' => 'Y',
                'VERSION' => '2',
                'USER_TYPE' => '',
                'USER_TYPE_SETTINGS' => '',
                'VALUES' => [
                    ['XML_ID' => 'FINISHED', 'VALUE' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_VALUE24'), 'DEF' => 'N', 'SORT' => '500'],
                    ['XML_ID' => 'NEW', 'VALUE' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_VALUE25'), 'DEF' => 'Y', 'SORT' => '500'],
                    ['XML_ID' => 'SOGL', 'VALUE' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_VALUE26'), 'DEF' => 'N', 'SORT' => '500'],
                    ['XML_ID' => 'WORK', 'VALUE' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_VALUE27'), 'DEF' => 'N', 'SORT' => '500'],
                    ['XML_ID' => 'SOGL_RES', 'VALUE' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_VALUE69'), 'DEF' => 'N', 'SORT' => '500']
                ]
            ],
            [
                'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_NAME30'),
                'SORT' => '500',
                'CODE' => 'FINISH_FACT',
                'PROPERTY_TYPE' => 'S',
                'LIST_TYPE' => 'L',
                'MULTIPLE' => 'N',
                'MULTIPLE_CNT' => '5',
                'LINK_IBLOCK_ID' => '0',
                'WITH_DESCRIPTION' => 'N',
                'SEARCHABLE' => 'N',
                'FILTRABLE' => 'N',
                'IS_REQUIRED' => 'N',
                'VERSION' => '2',
                'USER_TYPE' => 'DateTime',
                'USER_TYPE_SETTINGS' => ''
            ],
            [
                'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_NAME31'),
                'SORT' => '500',
                'CODE' => 'START_FACT',
                'PROPERTY_TYPE' => 'S',
                'LIST_TYPE' => 'L',
                'MULTIPLE' => 'N',
                'MULTIPLE_CNT' => '5',
                'LINK_IBLOCK_ID' => '0',
                'WITH_DESCRIPTION' => 'N',
                'SEARCHABLE' => 'N',
                'FILTRABLE' => 'N',
                'IS_REQUIRED' => 'N',
                'VERSION' => '2',
                'USER_TYPE' => 'DateTime',
                'USER_TYPE_SETTINGS' => ''
            ],
            [
                'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_NAME32'),
                'SORT' => '500',
                'CODE' => 'TYPE',
                'PROPERTY_TYPE' => 'L',
                'LIST_TYPE' => 'L',
                'MULTIPLE' => 'N',
                'MULTIPLE_CNT' => '5',
                'LINK_IBLOCK_ID' => '0',
                'WITH_DESCRIPTION' => 'N',
                'SEARCHABLE' => 'N',
                'FILTRABLE' => 'N',
                'IS_REQUIRED' => 'N',
                'VERSION' => '2',
                'USER_TYPE' => '',
                'USER_TYPE_SETTINGS' => '',
                'VALUES' => [
                    ['XML_ID' => 'IPR', 'VALUE' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_VALUE28'), 'DEF' => 'Y', 'SORT' => '500'],
                    ['XML_ID' => 'PIS', 'VALUE' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_VALUE29'), 'DEF' => 'N', 'SORT' => '500'],
                ]
            ],
            [
                'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_NAME57'),
                'ACTIVE' => 'Y',
                'SORT' => '500',
                'CODE' => 'PERIOD_PIS',
                'DEFAULT_VALUE' => '',
                'PROPERTY_TYPE' => 'L',
                'ROW_COUNT' => '1',
                'COL_COUNT' => '30',
                'LIST_TYPE' => 'L',
                'MULTIPLE' => 'N',
                'XML_ID' => NULL,
                'FILE_TYPE' => '',
                'MULTIPLE_CNT' => '5',
                'LINK_IBLOCK_ID' => '0',
                'WITH_DESCRIPTION' => 'N',
                'SEARCHABLE' => 'N',
                'FILTRABLE' => 'N',
                'IS_REQUIRED' => 'N',
                'VERSION' => '2',
                'USER_TYPE' => NULL,
                'USER_TYPE_SETTINGS' => NULL,
                'HINT' => '',
                'VALUES' =>
                    array(
                        0 =>
                            array(
                                'VALUE' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_VALUE46'),
                                'DEF' => 'N',
                                'SORT' => '500',
                                'XML_ID' => '1',
                            ),
                        1 =>
                            array(
                                'VALUE' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_VALUE47'),
                                'DEF' => 'N',
                                'SORT' => '500',
                                'XML_ID' => '2',
                            ),
                        2 =>
                            array(
                                'VALUE' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_VALUE48'),
                                'DEF' => 'N',
                                'SORT' => '500',
                                'XML_ID' => '3',
                            ),
                    ),
                'FEATURES' =>
                    array(
                        0 =>
                            array(
                                'MODULE_ID' => 'iblock',
                                'FEATURE_ID' => 'DETAIL_PAGE_SHOW',
                                'IS_ENABLED' => 'N',
                            ),
                        1 =>
                            array(
                                'MODULE_ID' => 'iblock',
                                'FEATURE_ID' => 'LIST_PAGE_SHOW',
                                'IS_ENABLED' => 'N',
                            ),
                    ),
            ],
            [
                'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLPROPS_NAME66"),
                'ACTIVE' => 'Y',
                'SORT' => '500',
                'CODE' => 'AGREE_WITH_MANAGER',
                'DEFAULT_VALUE' => '',
                'PROPERTY_TYPE' => 'L',
                'ROW_COUNT' => '1',
                'COL_COUNT' => '30',
                'LIST_TYPE' => 'L',
                'MULTIPLE' => 'N',
                'WITH_DESCRIPTION' => 'N',
                'SEARCHABLE' => 'Y',
                'FILTRABLE' => 'Y',
                'IS_REQUIRED' => 'N',
                'VERSION' => '2',
                'VALUES' => [
                    [
                        'VALUE' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLPROPS_VALUE30"),
                        'DEF' => 'N',
                        'SORT' => '500',
                        'XML_ID' => 'Y',
                    ]
                ]
            ],
            [
                'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLPROPS_NAME67"),
                'ACTIVE' => 'Y',
                'SORT' => '500',
                'CODE' => 'TARGET_FUNCTION',
                'DEFAULT_VALUE' => '',
                'PROPERTY_TYPE' => 'S',
                'ROW_COUNT' => '1',
                'COL_COUNT' => '30',
                'LIST_TYPE' => 'L',
                'MULTIPLE' => 'N',
                'XML_ID' => NULL,
                'FILE_TYPE' => '',
                'MULTIPLE_CNT' => '5',
                'LINK_IBLOCK_ID' => '0',
                'WITH_DESCRIPTION' => 'N',
                'SEARCHABLE' => 'Y',
                'FILTRABLE' => 'N',
                'IS_REQUIRED' => 'N',
                'VERSION' => '2'
            ],
            [
                'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLPROPS_NAME68"),
                'ACTIVE' => 'Y',
                'SORT' => '500',
                'CODE' => 'NEXT_TEMPLATE_DEVELOPMENT',
                'DEFAULT_VALUE' => '',
                'PROPERTY_TYPE' => 'E',
                'ROW_COUNT' => '1',
                'COL_COUNT' => '30',
                'LIST_TYPE' => 'L',
                'MULTIPLE' => 'N',
                'XML_ID' => NULL,
                'FILE_TYPE' => '',
                'MULTIPLE_CNT' => '5',
                'LINK_IBLOCK_ID' => $iblocks['ipr_program_templates'],
                'WITH_DESCRIPTION' => 'N',
                'SEARCHABLE' => 'N',
                'FILTRABLE' => 'Y',
                'IS_REQUIRED' => 'N',
                'VERSION' => '2'
            ],
            [
                'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLPROPS_NAME_TEMPLATE"),
                'ACTIVE' => 'Y',
                'SORT' => '500',
                'CODE' => 'IPR_PROGRAM_TEMPLATES',
                'DEFAULT_VALUE' => '',
                'PROPERTY_TYPE' => 'E',
                'ROW_COUNT' => '1',
                'COL_COUNT' => '30',
                'LIST_TYPE' => 'L',
                'MULTIPLE' => 'N',
                'XML_ID' => NULL,
                'FILE_TYPE' => '',
                'MULTIPLE_CNT' => '5',
                'LINK_IBLOCK_ID' => $iblocks['ipr_program_templates'],
                'WITH_DESCRIPTION' => 'N',
                'SEARCHABLE' => 'N',
                'FILTRABLE' => 'Y',
                'IS_REQUIRED' => 'N',
                'VERSION' => '2'
            ],

            [
                'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLPROPS_NAME69"),
                'ACTIVE' => 'Y',
                'SORT' => '500',
                'CODE' => 'NEXT_PROGRAM_DATE',
                'DEFAULT_VALUE' => '',
                'PROPERTY_TYPE' => 'N',
                'ROW_COUNT' => '1',
                'COL_COUNT' => '30',
                'LIST_TYPE' => 'L',
                'MULTIPLE' => 'N',
                'XML_ID' => NULL,
                'FILE_TYPE' => '',
                'MULTIPLE_CNT' => '5',
                'LINK_IBLOCK_ID' => '0',
                'WITH_DESCRIPTION' => 'N',
                'SEARCHABLE' => 'Y',
                'FILTRABLE' => 'Y',
                'IS_REQUIRED' => 'N',
                'VERSION' => '2',
                'USER_TYPE' => NULL,
                'USER_TYPE_SETTINGS' => NULL,
                'HINT' => ''
            ],
            [
                'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLPROPS_NAME71"),
                'SORT' => '500',
                'CODE' => 'OBSERVERS',
                'PROPERTY_TYPE' => 'S',
                'LIST_TYPE' => 'L',
                'MULTIPLE' => 'Y',
                'LINK_IBLOCK_ID' => '0',
                'WITH_DESCRIPTION' => 'N',
                'SEARCHABLE' => 'N',
                'FILTRABLE' => 'N',
                'IS_REQUIRED' => 'N',
                'VERSION' => '1',
                'USER_TYPE' => 'UserID',
                'USER_TYPE_SETTINGS' => ''
            ]
        ],
        'ipr_comp' => [
            [
                'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_NAME33'),
                'SORT' => '100',
                'CODE' => 'IPR',
                'PROPERTY_TYPE' => 'E',
                'LIST_TYPE' => 'L',
                'MULTIPLE' => 'N',
                'MULTIPLE_CNT' => '5',
                'LINK_IBLOCK_ID' => $iblocks['ipr'],
                'WITH_DESCRIPTION' => 'N',
                'SEARCHABLE' => 'N',
                'FILTRABLE' => 'N',
                'IS_REQUIRED' => 'Y',
                'VERSION' => '2',
                'USER_TYPE' => '',
                'USER_TYPE_SETTINGS' => ''
            ],
            [
                'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_NAME34'),
                'SORT' => '200',
                'CODE' => 'COMPETENCY',
                'PROPERTY_TYPE' => 'E',
                'LIST_TYPE' => 'L',
                'MULTIPLE' => 'N',
                'MULTIPLE_CNT' => '5',
                'LINK_IBLOCK_ID' => $iblocks['ipr_competenties'],
                'WITH_DESCRIPTION' => 'N',
                'SEARCHABLE' => 'N',
                'FILTRABLE' => 'N',
                'IS_REQUIRED' => 'Y',
                'VERSION' => '2',
                'USER_TYPE' => '',
                'USER_TYPE_SETTINGS' => ''
            ],
            [
                'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_NAME35'),
                'SORT' => '500',
                'CODE' => 'NEC',
                'PROPERTY_TYPE' => 'L',
                'LIST_TYPE' => 'C',
                'MULTIPLE' => 'N',
                'MULTIPLE_CNT' => '5',
                'LINK_IBLOCK_ID' => '0',
                'WITH_DESCRIPTION' => 'N',
                'SEARCHABLE' => 'N',
                'FILTRABLE' => 'N',
                'IS_REQUIRED' => 'N',
                'VERSION' => '2',
                'USER_TYPE' => '',
                'USER_TYPE_SETTINGS' => '',
                'VALUES' => [
                    ['XML_ID' => 'Y', 'VALUE' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_VALUE30'), 'DEF' => 'N', 'SORT' => '500']
                ]
            ],
            [
                'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_NAME36'),
                'SORT' => '500',
                'CODE' => 'COMP_TARGET',
                'DEFAULT_VALUE' => [
                    'TEXT' => 'Array',
                    'TYPE' => 'HTML'
                ],
                'PROPERTY_TYPE' => 'S',
                'LIST_TYPE' => 'L',
                'MULTIPLE' => 'N',
                'MULTIPLE_CNT' => '5',
                'LINK_IBLOCK_ID' => '0',
                'WITH_DESCRIPTION' => 'N',
                'SEARCHABLE' => 'N',
                'FILTRABLE' => 'N',
                'IS_REQUIRED' => 'N',
                'VERSION' => '2',
                'USER_TYPE' => 'HTML',
                'USER_TYPE_SETTINGS' => [
                    'height' => '200'
                ]
            ],
            [
                'NAME' => Loc::getMessage("ITHIVE_IPR_IBLOCK_PROPERTY__TASK_TEMPLATES"),
                'ACTIVE' => 'Y',
                'SORT' => '500',
                'CODE' => 'STATUS',
                'DEFAULT_VALUE' => '',
                'PROPERTY_TYPE' => 'L',
                'ROW_COUNT' => '1',
                'COL_COUNT' => '30',
                'LIST_TYPE' => 'L',
                'MULTIPLE' => 'N',
                'XML_ID' => NULL,
                'FILE_TYPE' => '',
                'MULTIPLE_CNT' => '5',
                'LINK_IBLOCK_ID' => '0',
                'WITH_DESCRIPTION' => 'N',
                'SEARCHABLE' => 'Y',
                'FILTRABLE' => 'N',
                'IS_REQUIRED' => 'N',
                'VERSION' => '2',
                'USER_TYPE' => NULL,
                'USER_TYPE_SETTINGS' => NULL,
                'HINT' => '',
                'VALUES' => [
                    [
                        'VALUE' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLPROPS_IPR_COMP_STATUS_VALUE_WAITING_VERIFICATION"),
                        'DEF' => 'N',
                        'SORT' => '500',
                        'XML_ID' => 'AWAITING_EVALUATION',
                    ],
                    [
                        'VALUE' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLPROPS_IPR_COMP_STATUS_VALUE_RECEIVED"),
                        'DEF' => 'N',
                        'SORT' => '500',
                        'XML_ID' => 'RECEIVED',
                    ],
                ],
            ],
        ],
        'ipr_actions' => [
            [
                'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_NAME37'),
                'SORT' => '500',
                'CODE' => 'COMP',
                'PROPERTY_TYPE' => 'E',
                'LIST_TYPE' => 'L',
                'MULTIPLE' => 'N',
                'MULTIPLE_CNT' => '5',
                'LINK_IBLOCK_ID' => $iblocks['ipr_comp'],
                'WITH_DESCRIPTION' => 'N',
                'SEARCHABLE' => 'N',
                'FILTRABLE' => 'N',
                'IS_REQUIRED' => 'Y',
                'VERSION' => '2',
                'USER_TYPE' => '',
                'USER_TYPE_SETTINGS' => ''
            ],
            [
                'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_NAME38'),
                'SORT' => '500',
                'CODE' => 'TYPE',
                'PROPERTY_TYPE' => 'L',
                'LIST_TYPE' => 'L',
                'MULTIPLE' => 'N',
                'MULTIPLE_CNT' => '5',
                'LINK_IBLOCK_ID' => '0',
                'WITH_DESCRIPTION' => 'N',
                'SEARCHABLE' => 'N',
                'FILTRABLE' => 'N',
                'IS_REQUIRED' => 'Y',
                'VERSION' => '2',
                'USER_TYPE' => '',
                'USER_TYPE_SETTINGS' => '',
                'VALUES' => [
                    ['XML_ID' => 'course', 'VALUE' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_VALUE31'), 'DEF' => 'N', 'SORT' => '500'],
                    ['XML_ID' => 'events', 'VALUE' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_VALUE32'), 'DEF' => 'N', 'SORT' => '500'],
                    ['XML_ID' => 'library', 'VALUE' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_VALUE33'), 'DEF' => 'N', 'SORT' => '500'],
                    ['XML_ID' => 'others', 'VALUE' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_VALUE34'), 'DEF' => 'N', 'SORT' => '500'],
                    ['XML_ID' => 'project', 'VALUE' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_VALUE35'), 'DEF' => 'N', 'SORT' => '500'],
                    ['XML_ID' => 'rmactions', 'VALUE' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_VALUE36'), 'DEF' => 'N', 'SORT' => '500'],
                    ['XML_ID' => 'task', 'VALUE' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_VALUE37'), 'DEF' => 'N', 'SORT' => '500'],
                    ['XML_ID' => 'test', 'VALUE' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_VALUE38'), 'DEF' => 'N', 'SORT' => '500'],
                ]
            ],
            [
                'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_NAME39'),
                'SORT' => '500',
                'CODE' => 'ACT_ID',
                'DEFAULT_VALUE' => '',
                'PROPERTY_TYPE' => 'N',
                'LIST_TYPE' => 'L',
                'MULTIPLE' => 'N',
                'MULTIPLE_CNT' => '5',
                'LINK_IBLOCK_ID' => '0',
                'WITH_DESCRIPTION' => 'N',
                'SEARCHABLE' => 'N',
                'FILTRABLE' => 'N',
                'IS_REQUIRED' => 'Y',
                'VERSION' => '2',
                'USER_TYPE' => '',
                'USER_TYPE_SETTINGS' => ''
            ],
            [
                'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_NAME40'),
                'SORT' => '500',
                'CODE' => 'DATE_TO',
                'PROPERTY_TYPE' => 'S',
                'LIST_TYPE' => 'L',
                'MULTIPLE' => 'N',
                'MULTIPLE_CNT' => '5',
                'LINK_IBLOCK_ID' => '0',
                'WITH_DESCRIPTION' => 'N',
                'SEARCHABLE' => 'N',
                'FILTRABLE' => 'N',
                'IS_REQUIRED' => 'Y',
                'VERSION' => '2',
                'USER_TYPE' => 'DateTime',
                'USER_TYPE_SETTINGS' => ''
            ],
            [
                'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_NAME41'),
                'SORT' => '500',
                'CODE' => 'NEC',
                'PROPERTY_TYPE' => 'L',
                'LIST_TYPE' => 'C',
                'MULTIPLE' => 'N',
                'MULTIPLE_CNT' => '5',
                'LINK_IBLOCK_ID' => '0',
                'WITH_DESCRIPTION' => 'N',
                'SEARCHABLE' => 'N',
                'FILTRABLE' => 'N',
                'IS_REQUIRED' => 'N',
                'VERSION' => '2',
                'USER_TYPE' => '',
                'USER_TYPE_SETTINGS' => '',
                'VALUES' => [
                    ['XML_ID' => 'Y', 'VALUE' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_VALUE30'), 'DEF' => 'N', 'SORT' => '500']
                ]
            ],
            [
                'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_NAME42'),
                'SORT' => '500',
                'CODE' => 'EVENT_ID',
                'PROPERTY_TYPE' => 'S',
                'LIST_TYPE' => 'L',
                'MULTIPLE' => 'N',
                'MULTIPLE_CNT' => '5',
                'LINK_IBLOCK_ID' => '0',
                'WITH_DESCRIPTION' => 'N',
                'SEARCHABLE' => 'N',
                'FILTRABLE' => 'N',
                'IS_REQUIRED' => 'N',
                'VERSION' => '2',
                'USER_TYPE' => '',
                'USER_TYPE_SETTINGS' => ''
            ],
            [
                'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_NAME43'),
                'SORT' => '500',
                'CODE' => 'USER',
                'PROPERTY_TYPE' => 'S',
                'LIST_TYPE' => 'L',
                'MULTIPLE' => 'N',
                'MULTIPLE_CNT' => '5',
                'LINK_IBLOCK_ID' => '0',
                'WITH_DESCRIPTION' => 'N',
                'SEARCHABLE' => 'N',
                'FILTRABLE' => 'N',
                'IS_REQUIRED' => 'N',
                'VERSION' => '2',
                'USER_TYPE' => 'UserID',
                'USER_TYPE_SETTINGS' => ''
            ],
            [
                'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_NAME44'),
                'SORT' => '500',
                'CODE' => 'DATE_CLOSED',
                'PROPERTY_TYPE' => 'S',
                'LIST_TYPE' => 'L',
                'MULTIPLE' => 'N',
                'MULTIPLE_CNT' => '5',
                'LINK_IBLOCK_ID' => '0',
                'WITH_DESCRIPTION' => 'N',
                'SEARCHABLE' => 'N',
                'FILTRABLE' => 'N',
                'IS_REQUIRED' => 'N',
                'VERSION' => '2',
                'USER_TYPE' => 'DateTime',
                'USER_TYPE_SETTINGS' => ''
            ],
            [
                'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_NAME54'),
                'SORT' => '500',
                'CODE' => 'ADDED_AFTER_START',
                'PROPERTY_TYPE' => 'L',
                'LIST_TYPE' => 'L',
                'MULTIPLE' => 'N',
                'MULTIPLE_CNT' => '5',
                'LINK_IBLOCK_ID' => '0',
                'WITH_DESCRIPTION' => 'N',
                'SEARCHABLE' => 'N',
                'FILTRABLE' => 'N',
                'IS_REQUIRED' => 'N',
                'VERSION' => '2',
                'USER_TYPE' => '',
                'USER_TYPE_SETTINGS' => '',
                'VALUES' => [
                    ['XML_ID' => 'Y', 'VALUE' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_VALUE30'), 'DEF' => 'N', 'SORT' => '500']
                ]
            ],
        ],
        'ipr_points' => [
            [
                'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_NAME45'),
                'SORT' => '500',
                'CODE' => 'SOTR_POINT',
                'PROPERTY_TYPE' => 'L',
                'LIST_TYPE' => 'L',
                'MULTIPLE' => 'N',
                'MULTIPLE_CNT' => '5',
                'LINK_IBLOCK_ID' => '0',
                'WITH_DESCRIPTION' => 'N',
                'SEARCHABLE' => 'N',
                'FILTRABLE' => 'N',
                'IS_REQUIRED' => 'Y',
                'VERSION' => '2',
                'USER_TYPE' => '',
                'USER_TYPE_SETTINGS' => '',
                'VALUES' => [
                    ['XML_ID' => 'p0', 'VALUE' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_VALUE39'), 'DEF' => 'N', 'SORT' => '10'],
                    ['XML_ID' => 'p1', 'VALUE' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_VALUE40'), 'DEF' => 'N', 'SORT' => '20'],
                    ['XML_ID' => 'p2', 'VALUE' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_VALUE41'), 'DEF' => 'N', 'SORT' => '30'],
                    ['XML_ID' => 'p3', 'VALUE' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_VALUE42'), 'DEF' => 'N', 'SORT' => '40']
                ]
            ],
            [
                'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_NAME46'),
                'SORT' => '500',
                'CODE' => 'SOTR_COMMENT',
                'PROPERTY_TYPE' => 'S',
                'LIST_TYPE' => 'L',
                'MULTIPLE' => 'N',
                'MULTIPLE_CNT' => '5',
                'LINK_IBLOCK_ID' => '0',
                'WITH_DESCRIPTION' => 'N',
                'SEARCHABLE' => 'N',
                'FILTRABLE' => 'N',
                'IS_REQUIRED' => 'Y',
                'VERSION' => '2',
                'USER_TYPE' => '',
                'USER_TYPE_SETTINGS' => ''
            ],
            [
                'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_NAME47'),
                'SORT' => '500',
                'CODE' => 'RUK_DATE',
                'PROPERTY_TYPE' => 'S',
                'LIST_TYPE' => 'L',
                'MULTIPLE' => 'N',
                'MULTIPLE_CNT' => '5',
                'LINK_IBLOCK_ID' => '0',
                'WITH_DESCRIPTION' => 'N',
                'SEARCHABLE' => 'N',
                'FILTRABLE' => 'N',
                'IS_REQUIRED' => 'Y',
                'VERSION' => '2',
                'USER_TYPE' => 'DateTime',
                'USER_TYPE_SETTINGS' => ''
            ],
            [
                'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_NAME48'),
                'SORT' => '500',
                'CODE' => 'RUK_POINT',
                'PROPERTY_TYPE' => 'L',
                'LIST_TYPE' => 'L',
                'MULTIPLE' => 'N',
                'MULTIPLE_CNT' => '5',
                'LINK_IBLOCK_ID' => '0',
                'WITH_DESCRIPTION' => 'N',
                'SEARCHABLE' => 'N',
                'FILTRABLE' => 'N',
                'IS_REQUIRED' => 'Y',
                'VERSION' => '2',
                'USER_TYPE' => '',
                'USER_TYPE_SETTINGS' => '',
                'VALUES' => [
                    ['XML_ID' => 'p0', 'VALUE' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_VALUE39'), 'DEF' => 'N', 'SORT' => '10'],
                    ['XML_ID' => 'p1', 'VALUE' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_VALUE40'), 'DEF' => 'N', 'SORT' => '20'],
                    ['XML_ID' => 'p2', 'VALUE' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_VALUE41'), 'DEF' => 'N', 'SORT' => '30'],
                    ['XML_ID' => 'p3', 'VALUE' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_VALUE42'), 'DEF' => 'N', 'SORT' => '40']
                ]
            ],
            [
                'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_NAME49'),
                'SORT' => '500',
                'CODE' => 'RUK_COMMENT',
                'PROPERTY_TYPE' => 'S',
                'LIST_TYPE' => 'L',
                'MULTIPLE' => 'N',
                'MULTIPLE_CNT' => '5',
                'LINK_IBLOCK_ID' => '0',
                'WITH_DESCRIPTION' => 'N',
                'SEARCHABLE' => 'N',
                'FILTRABLE' => 'N',
                'IS_REQUIRED' => 'Y',
                'VERSION' => '2',
                'USER_TYPE' => '',
                'USER_TYPE_SETTINGS' => ''
            ],
            [
                'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_NAME50'),
                'SORT' => '500',
                'CODE' => 'COMP_ID',
                'PROPERTY_TYPE' => 'E',
                'LIST_TYPE' => 'L',
                'MULTIPLE' => 'N',
                'MULTIPLE_CNT' => '5',
                'LINK_IBLOCK_ID' => $iblocks['ipr_comp'],
                'WITH_DESCRIPTION' => 'N',
                'SEARCHABLE' => 'N',
                'FILTRABLE' => 'N',
                'IS_REQUIRED' => 'Y',
                'VERSION' => '2',
                'USER_TYPE' => '',
                'USER_TYPE_SETTINGS' => ''
            ],
            [
                'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_NAME51'),
                'SORT' => '500',
                'CODE' => 'USER',
                'PROPERTY_TYPE' => 'S',
                'LIST_TYPE' => 'L',
                'MULTIPLE' => 'N',
                'MULTIPLE_CNT' => '5',
                'LINK_IBLOCK_ID' => '0',
                'WITH_DESCRIPTION' => 'N',
                'SEARCHABLE' => 'N',
                'FILTRABLE' => 'N',
                'IS_REQUIRED' => 'N',
                'VERSION' => '2',
                'USER_TYPE' => 'UserID',
                'USER_TYPE_SETTINGS' => ''
            ],
        ],
        'ipr_type_actions' => [
            [
                'NAME' => Loc::getMessage('ITHIVE_IPR_ACTIONS_INSTALLPROPS_NAME1'),
                'SORT' => '500',
                'CODE' => 'PROMPT',
                'PROPERTY_TYPE' => 'S',
                'LIST_TYPE' => 'L',
                'MULTIPLE' => 'N',
                'MULTIPLE_CNT' => '5',
                'LINK_IBLOCK_ID' => '0',
                'WITH_DESCRIPTION' => 'N',
                'SEARCHABLE' => 'N',
                'FILTRABLE' => 'N',
                'IS_REQUIRED' => 'N',
                'VERSION' => '2',
                'USER_TYPE' => '',
                'USER_TYPE_SETTINGS' => ''
            ],
            [
                'NAME' => Loc::getMessage('ITHIVE_IPR_ACTIONS_INSTALLPROPS_NAME2'),
                'SORT' => '500',
                'CODE' => 'HEADER_PROMO',
                'PROPERTY_TYPE' => 'S',
                'LIST_TYPE' => 'L',
                'MULTIPLE' => 'N',
                'MULTIPLE_CNT' => '5',
                'LINK_IBLOCK_ID' => '0',
                'WITH_DESCRIPTION' => 'N',
                'SEARCHABLE' => 'N',
                'FILTRABLE' => 'N',
                'IS_REQUIRED' => 'N',
                'VERSION' => '2',
                'USER_TYPE' => '',
                'USER_TYPE_SETTINGS' => ''
            ],
            [
                'NAME' => Loc::getMessage('ITHIVE_IPR_ACTIONS_INSTALLPROPS_NAME3'),
                'SORT' => '500',
                'CODE' => 'BUTTON_TEXT',
                'PROPERTY_TYPE' => 'S',
                'LIST_TYPE' => 'L',
                'MULTIPLE' => 'N',
                'MULTIPLE_CNT' => '5',
                'LINK_IBLOCK_ID' => '0',
                'WITH_DESCRIPTION' => 'N',
                'SEARCHABLE' => 'N',
                'FILTRABLE' => 'N',
                'IS_REQUIRED' => 'N',
                'VERSION' => '2',
                'USER_TYPE' => '',
                'USER_TYPE_SETTINGS' => ''
            ],
            [
                'NAME' => Loc::getMessage('ITHIVE_IPR_ACTIONS_INSTALLPROPS_NAME4'),
                'SORT' => '500',
                'CODE' => 'TEMPLATE_CODE',
                'PROPERTY_TYPE' => 'S',
                'LIST_TYPE' => 'L',
                'MULTIPLE' => 'N',
                'MULTIPLE_CNT' => '5',
                'LINK_IBLOCK_ID' => '0',
                'WITH_DESCRIPTION' => 'N',
                'SEARCHABLE' => 'N',
                'FILTRABLE' => 'N',
                'IS_REQUIRED' => 'N',
                'VERSION' => '2',
                'USER_TYPE' => '',
                'USER_TYPE_SETTINGS' => ''
            ],
            [
                'NAME' => Loc::getMessage("ITHIVE_IPR_ACTIONS_INSTALLPROPS_NAME5"),
                'ACTIVE' => 'Y',
                'SORT' => '500',
                'CODE' => 'SEND',
                'PROPERTY_TYPE' => 'L',
                'ROW_COUNT' => '1',
                'COL_COUNT' => '30',
                'LIST_TYPE' => 'L',
                'MULTIPLE' => 'N',
                'XML_ID' => NULL,
                'FILE_TYPE' => '',
                'MULTIPLE_CNT' => '5',
                'LINK_IBLOCK_ID' => '0',
                'WITH_DESCRIPTION' => 'N',
                'SEARCHABLE' => 'Y',
                'FILTRABLE' => 'N',
                'IS_REQUIRED' => 'N',
                'VERSION' => '2',
                'USER_TYPE' => NULL,
                'USER_TYPE_SETTINGS' => NULL,
                'HINT' => '',
                'VALUES' => [
                    [
                        'VALUE' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLPROPS_VALUE30"),
                        'DEF' => 'Y',
                        'SORT' => '500',
                        'XML_ID' => 'Y',
                    ],
                ],
            ],
            [
                'NAME' => Loc::getMessage("ITHIVE_IPR_ACTIONS_INSTALLPROPS_NAME6"),
                'ACTIVE' => 'Y',
                'SORT' => '500',
                'CODE' => 'DAYS',
                'DEFAULT_VALUE' => '',
                'PROPERTY_TYPE' => 'N',
                'ROW_COUNT' => '1',
                'COL_COUNT' => '30',
                'LIST_TYPE' => 'L',
                'MULTIPLE' => 'N',
                'XML_ID' => NULL,
                'FILE_TYPE' => '',
                'MULTIPLE_CNT' => '5',
                'LINK_IBLOCK_ID' => '0',
                'WITH_DESCRIPTION' => 'N',
                'SEARCHABLE' => 'Y',
                'FILTRABLE' => 'N',
                'IS_REQUIRED' => 'N',
                'VERSION' => '2',
                'USER_TYPE' => NULL,
                'USER_TYPE_SETTINGS' => NULL,
            ],
            [
                'NAME' => Loc::getMessage("ITHIVE_IPR_ACTIONS_INSTALLPROPS_NAME7"),
                'ACTIVE' => 'Y',
                'SORT' => '500',
                'CODE' => 'TMP',
                'DEFAULT_VALUE' => '',
                'PROPERTY_TYPE' => 'S',
                'ROW_COUNT' => '5',
                'COL_COUNT' => '30',
                'LIST_TYPE' => 'L',
                'MULTIPLE' => 'N',
                'XML_ID' => NULL,
                'FILE_TYPE' => '',
                'MULTIPLE_CNT' => '5',
                'LINK_IBLOCK_ID' => '0',
                'WITH_DESCRIPTION' => 'N',
                'SEARCHABLE' => 'Y',
                'FILTRABLE' => 'N',
                'IS_REQUIRED' => 'N',
                'VERSION' => '2',
                'USER_TYPE' => NULL,
                'USER_TYPE_SETTINGS' => NULL,
            ]
        ],
        'ku_news' => [
            [
                'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_NAME52'),
                'SORT' => '500',
                'CODE' => 'LINK',
                'DEFAULT_VALUE' => '',
                'PROPERTY_TYPE' => 'S',
                'LIST_TYPE' => 'L',
                'MULTIPLE' => 'N',
                'MULTIPLE_CNT' => '5',
                'LINK_IBLOCK_ID' => '0',
                'WITH_DESCRIPTION' => 'N',
                'SEARCHABLE' => 'N',
                'FILTRABLE' => 'N',
                'IS_REQUIRED' => 'N',
                'VERSION' => '2',
                'USER_TYPE' => '',
                'USER_TYPE_SETTINGS' => ''
            ],
        ],
        'ipr_program_templates' => [
            [
                'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_NAME55'),
                'SORT' => '500',
                'CODE' => 'COMPETENCIES',
                'DEFAULT_VALUE' => '',
                'PROPERTY_TYPE' => 'S',
                'ROW_COUNT' => '1',
                'COL_COUNT' => '30',
                'LIST_TYPE' => 'L',
                'MULTIPLE' => 'Y',
                'XML_ID' => NULL,
                'FILE_TYPE' => '',
                'MULTIPLE_CNT' => '5',
                'LINK_IBLOCK_ID' => '0',
                'WITH_DESCRIPTION' => 'N',
                'SEARCHABLE' => 'N',
                'FILTRABLE' => 'N',
                'IS_REQUIRED' => 'Y',
                'VERSION' => '1',
                'USER_TYPE' => 'ithive_propertylink',
                'USER_TYPE_SETTINGS' =>
                    array(
                        'DATA_SOURCE' => 'iblock_element',
                        'IBLOCK_TYPE' => DEMO_IBLOCK_TYPE_ID,
                        'IBLOCK_ID' => $iblocks['ipr_competenties'],
                        'PARENT_SECTION' => '',
                        'INCLUDE_SUBSECTIONS' => 'Y',
                        'CHECK_PERMISSIONS' => 'Y',
                        'SORT_BY1' => 'ACTIVE_FROM',
                        'SORT_ORDER1' => 'DESC',
                        'SORT_BY2' => 'SORT',
                        'SORT_ORDER2' => 'ASC',
                        'DETAIL_URL' => '',
                        'INTERFACE' => 'ajax',
                        'PUBLIC_EDIT_TEMPLATE' => '',
                        'ADMIN_EDIT_TEMPLATE' => '',
                        'ADMIN_FILTER_EDIT_TEMPLATE' => '',
                    ),
                'HINT' => '',
                'FEATURES' =>
                    array(
                        0 =>
                            array(
                                'MODULE_ID' => 'iblock',
                                'FEATURE_ID' => 'DETAIL_PAGE_SHOW',
                                'IS_ENABLED' => 'N',
                            ),
                        1 =>
                            array(
                                'MODULE_ID' => 'iblock',
                                'FEATURE_ID' => 'LIST_PAGE_SHOW',
                                'IS_ENABLED' => 'N',
                            ),
                    ),
            ],
            [
                'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_NAME56'),
                'SORT' => '500',
                'CODE' => 'PROGRAM_TYPE',
                'PROPERTY_TYPE' => 'L',
                'LIST_TYPE' => 'L',
                'MULTIPLE' => 'N',
                'MULTIPLE_CNT' => '5',
                'LINK_IBLOCK_ID' => '0',
                'WITH_DESCRIPTION' => 'N',
                'SEARCHABLE' => 'N',
                'FILTRABLE' => 'N',
                'VERSION' => '2',
                'USER_TYPE' => '',
                'IS_REQUIRED' => 'Y',
                'USER_TYPE_SETTINGS' => '',
                'VALUES' => [
                    ['XML_ID' => 'PROGRAM_PIS', 'VALUE' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_VALUE43'), 'DEF' => 'N', 'SORT' => '500'],
                    ['XML_ID' => 'PROGRAM_IPR', 'VALUE' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_VALUE44'), 'DEF' => 'N', 'SORT' => '500'],
                ]
            ],
            [
                'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_NAME60'),
                'ACTIVE' => 'Y',
                'SORT' => '500',
                'CODE' => 'DEADLINE',
                'DEFAULT_VALUE' => '',
                'PROPERTY_TYPE' => 'N',
                'ROW_COUNT' => '1',
                'COL_COUNT' => '30',
                'LIST_TYPE' => 'L',
                'MULTIPLE' => 'N',
                'XML_ID' => NULL,
                'FILE_TYPE' => '',
                'MULTIPLE_CNT' => '5',
                'LINK_IBLOCK_ID' => '0',
                'WITH_DESCRIPTION' => 'N',
                'SEARCHABLE' => 'N',
                'FILTRABLE' => 'N',
                'IS_REQUIRED' => 'Y',
                'VERSION' => '2',
                'USER_TYPE' => NULL,
                'USER_TYPE_SETTINGS' => NULL,
                'HINT' => ''
            ],
            [
                'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_NAME61'),
                'ACTIVE' => 'Y',
                'SORT' => '500',
                'CODE' => 'SEND_BOSS_AGREEMENT',
                'DEFAULT_VALUE' => '',
                'PROPERTY_TYPE' => 'L',
                'ROW_COUNT' => '1',
                'COL_COUNT' => '30',
                'LIST_TYPE' => 'L',
                'MULTIPLE' => 'N',
                'XML_ID' => NULL,
                'FILE_TYPE' => '',
                'MULTIPLE_CNT' => '5',
                'LINK_IBLOCK_ID' => '0',
                'WITH_DESCRIPTION' => 'N',
                'SEARCHABLE' => 'N',
                'FILTRABLE' => 'N',
                'IS_REQUIRED' => 'N',
                'VERSION' => '2',
                'USER_TYPE' => NULL,
                'USER_TYPE_SETTINGS' => NULL,
                'HINT' => '',
                'VALUES' =>
                    [
                        0 => [
                            'VALUE' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_VALUE30'),
                            'DEF' => 'N',
                            'SORT' => '500',
                            'XML_ID' => 'Y',
                        ],
                    ],
                'FEATURES' =>
                    [
                        0 => [
                            'MODULE_ID' => 'iblock',
                            'FEATURE_ID' => 'DETAIL_PAGE_SHOW',
                            'IS_ENABLED' => 'N',
                        ],
                        1 => [
                            'MODULE_ID' => 'iblock',
                            'FEATURE_ID' => 'LIST_PAGE_SHOW',
                            'IS_ENABLED' => 'N',
                        ]
                    ]
            ],
            [
                'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_NAME62'),
                'ACTIVE' => 'Y',
                'SORT' => '500',
                'CODE' => 'TARGET_FUNCTION',
                'DEFAULT_VALUE' => '',
                'PROPERTY_TYPE' => 'S',
                'ROW_COUNT' => '1',
                'COL_COUNT' => '30',
                'LIST_TYPE' => 'L',
                'MULTIPLE' => 'N',
                'XML_ID' => NULL,
                'FILE_TYPE' => '',
                'MULTIPLE_CNT' => '5',
                'LINK_IBLOCK_ID' => '0',
                'WITH_DESCRIPTION' => 'N',
                'SEARCHABLE' => 'N',
                'FILTRABLE' => 'N',
                'IS_REQUIRED' => 'N',
                'VERSION' => '2',
                'USER_TYPE' => NULL,
                'USER_TYPE_SETTINGS' => NULL,
                'HINT' => ''
            ],
            [
                'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_NAME63'),
                'ACTIVE' => 'Y',
                'SORT' => '500',
                'CODE' => 'TARGET_POSITION',
                'DEFAULT_VALUE' => '',
                'PROPERTY_TYPE' => 'E',
                'ROW_COUNT' => '1',
                'COL_COUNT' => '30',
                'LIST_TYPE' => 'L',
                'MULTIPLE' => 'N',
                'XML_ID' => NULL,
                'FILE_TYPE' => '',
                'MULTIPLE_CNT' => '5',
                'LINK_IBLOCK_ID' => $iblocks['ipr_positions'],
                'WITH_DESCRIPTION' => 'N',
                'SEARCHABLE' => 'N',
                'FILTRABLE' => 'N',
                'IS_REQUIRED' => 'N',
                'VERSION' => '2',
                'USER_TYPE' => NULL,
                'USER_TYPE_SETTINGS' => NULL,
                'HINT' => '',
                'FEATURES' =>
                    [
                        0 => [
                            'MODULE_ID' => 'iblock',
                            'FEATURE_ID' => 'DETAIL_PAGE_SHOW',
                            'IS_ENABLED' => 'N',
                        ],
                        1 => [
                            'MODULE_ID' => 'iblock',
                            'FEATURE_ID' => 'LIST_PAGE_SHOW',
                            'IS_ENABLED' => 'N',
                        ]
                    ]
            ],
            [
                'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_NAME64'),
                'ACTIVE' => 'Y',
                'SORT' => '500',
                'CODE' => 'NEXT_PROGRAM',
                'DEFAULT_VALUE' => '',
                'PROPERTY_TYPE' => 'E',
                'ROW_COUNT' => '1',
                'COL_COUNT' => '30',
                'LIST_TYPE' => 'L',
                'MULTIPLE' => 'N',
                'XML_ID' => NULL,
                'FILE_TYPE' => '',
                'MULTIPLE_CNT' => '5',
                'LINK_IBLOCK_ID' => $iblocks['ipr_program_templates'],
                'WITH_DESCRIPTION' => 'N',
                'SEARCHABLE' => 'N',
                'FILTRABLE' => 'N',
                'IS_REQUIRED' => 'N',
                'VERSION' => '2',
                'USER_TYPE' => NULL,
                'USER_TYPE_SETTINGS' => NULL,
                'HINT' => '',
                'FEATURES' =>
                    [
                        0 => [
                            'MODULE_ID' => 'iblock',
                            'FEATURE_ID' => 'DETAIL_PAGE_SHOW',
                            'IS_ENABLED' => 'N',
                        ],
                        1 => [
                            'MODULE_ID' => 'iblock',
                            'FEATURE_ID' => 'LIST_PAGE_SHOW',
                            'IS_ENABLED' => 'N',
                        ],
                    ]
            ],
            [
                'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_NAME65'),
                'ACTIVE' => 'Y',
                'SORT' => '500',
                'CODE' => 'COMPETENCE_DEADLINE',
                'DEFAULT_VALUE' => '',
                'PROPERTY_TYPE' => 'S',
                'ROW_COUNT' => '1',
                'COL_COUNT' => '30',
                'LIST_TYPE' => 'L',
                'MULTIPLE' => 'N',
                'XML_ID' => NULL,
                'FILE_TYPE' => '',
                'MULTIPLE_CNT' => '5',
                'LINK_IBLOCK_ID' => '0',
                'WITH_DESCRIPTION' => 'N',
                'SEARCHABLE' => 'N',
                'FILTRABLE' => 'N',
                'IS_REQUIRED' => 'Y',
                'VERSION' => '2',
                'USER_TYPE' => NULL,
                'USER_TYPE_SETTINGS' => NULL,
                'HINT' => ''
            ],
            [
                'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_AUTO_START'),
                'SORT' => '500',
                'CODE' => 'AUTO_START',
                'PROPERTY_TYPE' => 'L',
                'LIST_TYPE' => 'L',
                'MULTIPLE' => 'N',
                'MULTIPLE_CNT' => '5',
                'LINK_IBLOCK_ID' => '0',
                'WITH_DESCRIPTION' => 'N',
                'SEARCHABLE' => 'N',
                'FILTRABLE' => 'N',
                'VERSION' => '2',
                'USER_TYPE' => '',
                'IS_REQUIRED' => 'Y',
                'USER_TYPE_SETTINGS' => '',
                'VALUES' => [
                    ['XML_ID' => 'AUTO_START_Y', 'VALUE' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_VALUE30'), 'DEF' => 'N', 'SORT' => '500'],
                ],
            ],
            [
                'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLPROPS_AUTO_START_DEPT'),
                'ACTIVE' => 'Y',
                'SORT' => '500',
                'CODE' => 'AUTO_START_DEPT',
                'DEFAULT_VALUE' => '',
                'PROPERTY_TYPE' => 'S',
                'ROW_COUNT' => '1',
                'COL_COUNT' => '30',
                'LIST_TYPE' => 'L',
                'MULTIPLE' => 'N',
                'XML_ID' => NULL,
                'FILE_TYPE' => '',
                'MULTIPLE_CNT' => '5',
                'LINK_IBLOCK_ID' => '0',
                'WITH_DESCRIPTION' => 'N',
                'SEARCHABLE' => 'N',
                'FILTRABLE' => 'N',
                'IS_REQUIRED' => 'N',
                'VERSION' => '2',
                'USER_TYPE' => NULL,
                'USER_TYPE_SETTINGS' => NULL,
                'HINT' => '',
            ],
        ]
    ];

    $ibp = new CIBlockProperty;
    foreach ($iblockProps as $iblockCode => $iblockProp) {
        if (!in_array($iblockCode, ALREADY_INSTALLED_IBLOCKS)) {
            foreach ($iblockProp as $prop) {
                $prop['IBLOCK_ID'] = $iblocks[$iblockCode];
                $ibp->Add($prop);
            }
        } else {
            foreach ($iblockProp as $iblockCode => $prop) {
                $prop['IBLOCK_ID'] = $iblocks[$iblockCode];
                if (!$alreadyExistProps[$iblockCode][$prop['CODE']]) {
                    $ibp = new \CIBlockProperty;
                    $propID = $ibp->Add($prop);
                }
            }
        }
    }

}

function installUserFields()
{
    $iblocks = [];
    $dbIblocks = \CIBlock::GetList(["SORT" => "ASC"], ['TYPE' => DEMO_IBLOCK_TYPE_ID]);
    while ($iblock = $dbIblocks->fetch()) {
        $iblocks[$iblock['CODE']] = $iblock['ID'];
    }

    $depIblockId = Option::get('intranet', 'iblock_structure');

    $iblockOfCometency = \CIBlock::GetList(["SORT" => "ASC"], ['TYPE' => 'ku', 'CODE' => 'ipr_competenties'])->fetch();
    $userFields = [
        'ipr_competenties' => [
            [
                'ENTITY_ID' => 'IBLOCK_' . $iblockOfCometency['ID'] . '_SECTION',
                'FIELD_NAME' => 'UF_COLOR',
                'USER_TYPE_ID' => 'string',
                'XML_ID' => 'UF_COLOR',
                'SORT' => '100',
                'EDIT_FORM_LABEL' => ['en' => 'Section color', 'ru' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLUSERFIELDS_EDIT_FORM_LABEL17")],
                'LIST_COLUMN_LABEL' => ['en' => 'Section color', 'ru' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLUSERFIELDS_EDIT_FORM_LABEL17")],
                'LIST_FILTER_LABEL' => ['en' => 'Section color', 'ru' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLUSERFIELDS_EDIT_FORM_LABEL17")],
            ]
        ],
        'ipr_events' => [
            [
                'ENTITY_ID' => 'IBLOCK_' . $iblocks['ipr_events'] . '_SECTION',
                'FIELD_NAME' => 'UF_CALENDAR_ID',
                'USER_TYPE_ID' => 'integer',
                'XML_ID' => 'UF_CALENDAR_ID',
                'SORT' => '100',
                'MULTIPLE' => 'N',
                'MANDATORY' => 'N',
                'SHOW_FILTER' => 'N',
                'SHOW_IN_LIST' => 'Y',
                'EDIT_IN_LIST' => 'Y',
                'IS_SEARCHABLE' => 'N',
                'SETTINGS' => [
                    'SIZE' => '20',
                    'MIN_VALUE' => '0',
                    'MAX_VALUE' => '0',
                    'DEFAULT_VALUE' => ''
                ],
                'EDIT_FORM_LABEL' => ['ru' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLUSERFIELDS_EDIT_FORM_LABEL1'), 'en' => 'Calendar ID'],
                'LIST_COLUMN_LABEL' => ['ru' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLUSERFIELDS_EDIT_FORM_LABEL1'), 'en' => 'Calendar ID'],
                'LIST_FILTER_LABEL' => ['ru' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLUSERFIELDS_EDIT_FORM_LABEL1'), 'en' => 'Calendar ID']
            ],
            [
                'ENTITY_ID' => 'IBLOCK_' . $iblocks['ipr_events'] . '_SECTION',
                'FIELD_NAME' => 'UF_CALENDAR_TYPE',
                'USER_TYPE_ID' => 'enumeration',
                'XML_ID' => 'UF_CALENDAR_TYPE',
                'SORT' => '100',
                'MULTIPLE' => 'N',
                'MANDATORY' => 'N',
                'SHOW_FILTER' => 'N',
                'SHOW_IN_LIST' => 'Y',
                'EDIT_IN_LIST' => 'Y',
                'IS_SEARCHABLE' => 'N',
                'SETTINGS' => [
                    'DISPLAY' => 'LIST',
                    'LIST_HEIGHT' => '5',
                    'CAPTION_NO_VALUE' => '',
                    'SHOW_NO_VALUE' => 'Y'
                ],
                'ENUM_VALUES' => [
                    [
                        'VALUE' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLUSERFIELDS_VALUE1'),
                        'DEF' => 'N',
                        'SORT' => '100',
                        'XML_ID' => 'company_calendar'
                    ],
                    [
                        'VALUE' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLUSERFIELDS_VALUE2'),
                        'DEF' => 'N',
                        'SORT' => '200',
                        'XML_ID' => 'events'
                    ],
                    [
                        'VALUE' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLUSERFIELDS_VALUE3'),
                        'DEF' => 'N',
                        'SORT' => '300',
                        'XML_ID' => 'group'
                    ],
                    [
                        'VALUE' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLUSERFIELDS_VALUE3'),
                        'DEF' => 'N',
                        'SORT' => '400',
                        'XML_ID' => 'user'
                    ]
                ],
                'EDIT_FORM_LABEL' => ['ru' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLUSERFIELDS_EDIT_FORM_LABEL2'), 'en' => 'Calendar type'],
                'LIST_COLUMN_LABEL' => ['ru' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLUSERFIELDS_EDIT_FORM_LABEL2'), 'en' => 'Calendar type'],
                'LIST_FILTER_LABEL' => ['ru' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLUSERFIELDS_EDIT_FORM_LABEL2'), 'en' => 'Calendar type']
            ]
        ],
        'user' => [
            [
                'ENTITY_ID' => 'USER',
                'FIELD_NAME' => 'UF_COMP_LIST_SHOW',
                'USER_TYPE_ID' => 'string',
                'XML_ID' => 'UF_COMP_LIST_SHOW',
                'SORT' => '100',
                'MULTIPLE' => 'N',
                'MANDATORY' => 'N',
                'SHOW_FILTER' => 'N',
                'SHOW_IN_LIST' => 'N',
                'EDIT_IN_LIST' => 'N',
                'IS_SEARCHABLE' => 'N',
                'SETTINGS' => [
                    'SIZE' => '20',
                    'MIN_VALUE' => '0',
                    'MAX_VALUE' => '0',
                    'DEFAULT_VALUE' => ''
                ],
                'EDIT_FORM_LABEL' => ['ru' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLUSERFIELDS_EDIT_FORM_LABEL3')],
                'LIST_COLUMN_LABEL' => ['ru' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLUSERFIELDS_EDIT_FORM_LABEL3')],
                'LIST_FILTER_LABEL' => ['ru' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLUSERFIELDS_EDIT_FORM_LABEL3')]
            ],
            [
                'ENTITY_ID' => 'USER',
                'FIELD_NAME' => 'UF_LINE_MANAGER_ID',
                'USER_TYPE_ID' => 'employee',
                'XML_ID' => 'UF_LINE_MANAGER_ID',
                'SORT' => '100',
                'MULTIPLE' => 'N',
                'MANDATORY' => 'N',
                'SHOW_FILTER' => 'N',
                'SHOW_IN_LIST' => 'N',
                'EDIT_IN_LIST' => 'N',
                'IS_SEARCHABLE' => 'N',
                'SETTINGS' => [
                    'SIZE' => '20',
                    'MIN_VALUE' => '0',
                    'MAX_VALUE' => '0',
                    'DEFAULT_VALUE' => ''
                ],
                'EDIT_FORM_LABEL' => ['ru' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLUSERFIELDS_EDIT_FORM_LABEL4')],
                'LIST_COLUMN_LABEL' => ['ru' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLUSERFIELDS_EDIT_FORM_LABEL4')],
                'LIST_FILTER_LABEL' => ['ru' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLUSERFIELDS_EDIT_FORM_LABEL4')]
            ],
            [
                'ENTITY_ID' => 'USER',
                'FIELD_NAME' => 'UF_COMPETENTIES',
                'USER_TYPE_ID' => 'iblock_element',
                'XML_ID' => 'UF_COMPETENTIES',
                'SORT' => '100',
                'MULTIPLE' => 'Y',
                'MANDATORY' => 'N',
                'SHOW_FILTER' => 'N',
                'SHOW_IN_LIST' => 'Y',
                'EDIT_IN_LIST' => 'Y',
                'IS_SEARCHABLE' => 'N',
                'SETTINGS' => [
                    'IBLOCK_TYPE_ID' => DEMO_IBLOCK_TYPE_ID,
                    'IBLOCK_ID' => $iblocks['ipr_competenties'],
                    'DISPLAY' => 'CHECKBOX',
                    'DEFAULT_VALUE' => ''
                ],
                'EDIT_FORM_LABEL' => ['ru' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLUSERFIELDS_EDIT_FORM_LABEL5')],
                'LIST_COLUMN_LABEL' => ['ru' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLUSERFIELDS_EDIT_FORM_LABEL5')],
                'LIST_FILTER_LABEL' => ['ru' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLUSERFIELDS_EDIT_FORM_LABEL5')]
            ],
            [
                'ENTITY_ID' => 'USER',
                'FIELD_NAME' => 'UF_COMP_SUPPORT',
                'USER_TYPE_ID' => 'iblock_element',
                'XML_ID' => 'UF_COMP_SUPPORT',
                'SORT' => '100',
                'MULTIPLE' => 'Y',
                'MANDATORY' => 'N',
                'SHOW_FILTER' => 'N',
                'SHOW_IN_LIST' => 'Y',
                'EDIT_IN_LIST' => 'Y',
                'IS_SEARCHABLE' => 'N',
                'SETTINGS' => [
                    'IBLOCK_TYPE_ID' => DEMO_IBLOCK_TYPE_ID,
                    'IBLOCK_ID' => $iblocks['ipr_competenties'],
                    'DISPLAY' => 'CHECKBOX',
                    'DEFAULT_VALUE' => ''
                ],
                'EDIT_FORM_LABEL' => ['ru' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLUSERFIELDS_EDIT_FORM_LABEL6')],
                'LIST_COLUMN_LABEL' => ['ru' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLUSERFIELDS_EDIT_FORM_LABEL6')],
                'LIST_FILTER_LABEL' => ['ru' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLUSERFIELDS_EDIT_FORM_LABEL6')]
            ],
            [
                'ENTITY_ID' => 'USER',
                'FIELD_NAME' => 'UF_POSITION',
                'USER_TYPE_ID' => 'iblock_element',
                'XML_ID' => 'UF_POSITION',
                'SORT' => '100',
                'MULTIPLE' => 'N',
                'MANDATORY' => 'N',
                'SHOW_FILTER' => 'N',
                'SHOW_IN_LIST' => 'Y',
                'EDIT_IN_LIST' => 'Y',
                'IS_SEARCHABLE' => 'N',
                'SETTINGS' => [
                    'IBLOCK_TYPE_ID' => DEMO_IBLOCK_TYPE_ID,
                    'IBLOCK_ID' => $iblocks['ipr_positions'],
                    'DISPLAY' => 'LIST',
                    'DEFAULT_VALUE' => ''
                ],
                'EDIT_FORM_LABEL' => ['ru' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLUSERFIELDS_EDIT_FORM_LABEL7')],
                'LIST_COLUMN_LABEL' => ['ru' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLUSERFIELDS_EDIT_FORM_LABEL7')],
                'LIST_FILTER_LABEL' => ['ru' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLUSERFIELDS_EDIT_FORM_LABEL7')]
            ]
        ],
        'section' => [
            [
                'ENTITY_ID' => 'IBLOCK_' . $depIblockId . '_SECTION',
                'FIELD_NAME' => 'UF_POS_LL_TBL',
                'USER_TYPE_ID' => 'string',
                'XML_ID' => 'UF_POS_LL_TBL',
                'SORT' => '100',
                'MULTIPLE' => 'N',
                'MANDATORY' => 'N',
                'SHOW_FILTER' => 'N',
                'SHOW_IN_LIST' => 'N',
                'EDIT_IN_LIST' => 'N',
                'IS_SEARCHABLE' => 'N',
                'SETTINGS' => [
                    'SIZE' => '20',
                    'MIN_VALUE' => '0',
                    'MAX_VALUE' => '0',
                    'DEFAULT_VALUE' => ''
                ],
                'EDIT_FORM_LABEL' => ['ru' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLUSERFIELDS_EDIT_FORM_LABEL8')],
                'LIST_COLUMN_LABEL' => ['ru' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLUSERFIELDS_EDIT_FORM_LABEL8')],
                'LIST_FILTER_LABEL' => ['ru' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLUSERFIELDS_EDIT_FORM_LABEL8')]
            ],
            [
                'ENTITY_ID' => 'IBLOCK_' . $depIblockId . '_SECTION',
                'FIELD_NAME' => 'UF_ACT_LL_TBL',
                'USER_TYPE_ID' => 'boolean',
                'XML_ID' => 'UF_ACT_LL_TBL',
                'SORT' => '100',
                'MULTIPLE' => 'N',
                'MANDATORY' => 'N',
                'SHOW_FILTER' => 'N',
                'SHOW_IN_LIST' => 'N',
                'EDIT_IN_LIST' => 'Y',
                'IS_SEARCHABLE' => 'N',
                'EDIT_FORM_LABEL' => ['ru' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLUSERFIELDS_EDIT_FORM_LABEL9')],
                'LIST_COLUMN_LABEL' => ['ru' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLUSERFIELDS_EDIT_FORM_LABEL9')],
                'LIST_FILTER_LABEL' => ['ru' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLUSERFIELDS_EDIT_FORM_LABEL9')]
            ]
        ],
        'course' => [
            [
                'ENTITY_ID' => 'LEARNING_LESSONS',
                'FIELD_NAME' => 'UF_CATEGORY',
                'USER_TYPE_ID' => 'enumeration',
                'XML_ID' => 'UF_CATEGORY',
                'SORT' => '70',
                'MULTIPLE' => 'Y',
                'MANDATORY' => 'N',
                'SHOW_FILTER' => 'N',
                'SHOW_IN_LIST' => 'Y',
                'EDIT_IN_LIST' => 'Y',
                'IS_SEARCHABLE' => 'N',
                'SETTINGS' =>
                    [
                        'DISPLAY' => 'LIST',
                        'LIST_HEIGHT' => 5,
                        'CAPTION_NO_VALUE' => '',
                        'SHOW_NO_VALUE' => 'Y',
                    ],
                'EDIT_FORM_LABEL' => ['en' => 'Category', 'ru' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLUSERFIELDS_EDIT_FORM_LABEL10")],
                'LIST_COLUMN_LABEL' => ['en' => 'Category', 'ru' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLUSERFIELDS_EDIT_FORM_LABEL10")],
                'LIST_FILTER_LABEL' => ['en' => 'Category', 'ru' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLUSERFIELDS_EDIT_FORM_LABEL10")],
                'ENUM_VALUES' => [
                    [
                        'VALUE' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLUSERFIELDS_VALUE5"),
                        'DEF' => 'N',
                        'SORT' => '500',
                    ],
                    [
                        'VALUE' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLUSERFIELDS_VALUE6"),
                        'DEF' => 'N',
                        'SORT' => '500',
                    ],
                    [
                        'VALUE' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLUSERFIELDS_VALUE7"),
                        'DEF' => 'N',
                        'SORT' => '500',
                    ],
                    [
                        'VALUE' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLUSERFIELDS_VALUE8"),
                        'DEF' => 'N',
                        'SORT' => '500',
                    ],
                    [
                        'VALUE' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLUSERFIELDS_VALUE9"),
                        'DEF' => 'N',
                        'SORT' => '500',
                    ]
                ]
            ],
            [
                'ENTITY_ID' => 'LEARNING_LESSONS',
                'FIELD_NAME' => 'UF_IPR_DIVISION',
                'USER_TYPE_ID' => 'iblock_element',
                'XML_ID' => 'UF_IPR_DIVISION',
                'SORT' => '80',
                'MULTIPLE' => 'Y',
                'MANDATORY' => 'N',
                'SHOW_FILTER' => 'S',
                'SHOW_IN_LIST' => 'Y',
                'EDIT_IN_LIST' => 'Y',
                'IS_SEARCHABLE' => 'Y',
                'SETTINGS' =>
                    [
                        'DISPLAY' => 'LIST',
                        'LIST_HEIGHT' => 7,
                        'IBLOCK_ID' => $iblockDevisions["ID"],
                        'DEFAULT_VALUE' => '',
                        'ACTIVE_FILTER' => 'N',
                    ],
                'EDIT_FORM_LABEL' => ['en' => 'Division', 'ru' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLUSERFIELDS_EDIT_FORM_LABEL11")],
                'LIST_COLUMN_LABEL' => ['en' => 'Division', 'ru' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLUSERFIELDS_EDIT_FORM_LABEL11")],
                'LIST_FILTER_LABEL' => ['en' => 'Division', 'ru' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLUSERFIELDS_EDIT_FORM_LABEL11")],
            ],
            [
                'ENTITY_ID' => 'LEARNING_LESSONS',
                'FIELD_NAME' => 'UF_IPR_ID_ENTITY_KB',
                'USER_TYPE_ID' => 'integer',
                'XML_ID' => 'UF_IPR_ID_ENTITY_KB',
                'SORT' => '100',
                'MULTIPLE' => 'N',
                'MANDATORY' => 'N',
                'SHOW_FILTER' => 'N',
                'SHOW_IN_LIST' => 'Y',
                'EDIT_IN_LIST' => 'N',
                'IS_SEARCHABLE' => 'Y',
                'SETTINGS' =>
                    [
                        'SIZE' => 20,
                        'MIN_VALUE' => 0,
                        'MAX_VALUE' => 0,
                        'DEFAULT_VALUE' => NULL,
                    ],
                'EDIT_FORM_LABEL' => ['ru' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLUSERFIELDS_EDIT_FORM_LABEL12")],
                'LIST_COLUMN_LABEL' => ['ru' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLUSERFIELDS_EDIT_FORM_LABEL12")],
                'LIST_FILTER_LABEL' => ['ru' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLUSERFIELDS_EDIT_FORM_LABEL12")],
            ],
            [
                'ENTITY_ID' => 'LEARNING_LESSONS',
                'FIELD_NAME' => 'UF_IPR_TYPE_ENTITY_KB',
                'USER_TYPE_ID' => 'enumeration',
                'XML_ID' => 'UF_IPR_TYPE_ENTITY_KB',
                'SORT' => '100',
                'MULTIPLE' => 'N',
                'MANDATORY' => 'N',
                'SHOW_FILTER' => 'S',
                'SHOW_IN_LIST' => 'Y',
                'EDIT_IN_LIST' => 'N',
                'IS_SEARCHABLE' => 'Y',
                'SETTINGS' =>
                    [
                        'DISPLAY' => 'CHECKBOX',
                        'LIST_HEIGHT' => 5,
                        'CAPTION_NO_VALUE' => '',
                        'SHOW_NO_VALUE' => 'Y',
                    ],
                'ENUM_VALUES' =>
                    [
                        [
                            'VALUE' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLUSERFIELDS_EDIT_FORM_LABEL14"),
                            'DEF' => 'N',
                            'SORT' => '500',
                            'XML_ID' => 'KB_SITE',
                        ],
                        [
                            'VALUE' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLUSERFIELDS_EDIT_FORM_LABEL15"),
                            'DEF' => 'N',
                            'SORT' => '500',
                            'XML_ID' => 'KB_FOLDER',
                        ],
                        [
                            'VALUE' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLUSERFIELDS_EDIT_FORM_LABEL16"),
                            'DEF' => 'N',
                            'SORT' => '500',
                            'XML_ID' => 'KB_LANDING',
                        ],
                    ],
                'EDIT_FORM_LABEL' => ['ru' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLUSERFIELDS_EDIT_FORM_LABEL13")],
                'LIST_COLUMN_LABEL' => ['ru' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLUSERFIELDS_EDIT_FORM_LABEL13")],
                'LIST_FILTER_LABEL' => ['ru' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLUSERFIELDS_EDIT_FORM_LABEL13")],
            ],
            [
                'ENTITY_ID' => 'LEARNING_LESSONS',
                'FIELD_NAME' => 'UF_IPR_DATE_CREATE',
                'USER_TYPE_ID' => 'datetime',
                'XML_ID' => 'UF_IPR_DATE_CREATE',
                'SORT' => '95',
                'MULTIPLE' => 'N',
                'MANDATORY' => 'N',
                'SHOW_FILTER' => 'S',
                'SHOW_IN_LIST' => 'Y',
                'EDIT_IN_LIST' => 'Y',
                'IS_SEARCHABLE' => 'N',
                'SETTINGS' =>
                    [
                        'DEFAULT_VALUE' =>
                            [
                                'TYPE' => 'NOW',
                                'VALUE' => '',
                            ],
                        'USE_SECOND' => 'Y',
                        'USE_TIMEZONE' => 'N',
                    ],
                'EDIT_FORM_LABEL' =>
                    [
                        'ru' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLUSERFIELDS_EDIT_FORM_LABEL19"),
                    ],
                'LIST_COLUMN_LABEL' =>
                    [
                        'ru' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLUSERFIELDS_EDIT_FORM_LABEL19"),
                    ],
                'LIST_FILTER_LABEL' =>
                    [
                        'ru' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLUSERFIELDS_EDIT_FORM_LABEL19"),
                    ]
            ],
            [
                'ENTITY_ID' => 'LEARNING_LESSONS',
                'FIELD_NAME' => 'UF_ITHIVE_IPR_COURSE_TIME',
                'USER_TYPE_ID' => 'double',
                'XML_ID' => 'UF_ITHIVE_IPR_COURSE_TIME',
                'SORT' => '96',
                'MULTIPLE' => 'N',
                'MANDATORY' => 'N',
                'SHOW_FILTER' => 'N',
                'SHOW_IN_LIST' => 'Y',
                'EDIT_IN_LIST' => 'Y',
                'IS_SEARCHABLE' => 'Y',
                'SETTINGS' =>
                    [
                        'PRECISION' => 2,
                        'SIZE' => 20,
                        'MIN_VALUE' => 0.0,
                        'MAX_VALUE' => 0.0,
                        'DEFAULT_VALUE' => NULL,
                    ],
                'EDIT_FORM_LABEL' => ['ru' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLUSERFIELDS_EDIT_FORM_LABEL20")],
                'LIST_COLUMN_LABEL' => ['ru' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLUSERFIELDS_EDIT_FORM_LABEL20")],
                'LIST_FILTER_LABEL' => ['ru' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLUSERFIELDS_EDIT_FORM_LABEL20")]
            ],
            [
                'ENTITY_ID' => 'LEARNING_LESSONS',
                'FIELD_NAME' => 'UF_ITHIVE_IPR_COURSE_TAGS',
                'USER_TYPE_ID' => 'string',
                'XML_ID' => 'UF_ITHIVE_IPR_COURSE_TAGS',
                'SORT' => '97',
                'MULTIPLE' => 'N',
                'MANDATORY' => 'N',
                'SHOW_FILTER' => 'N',
                'SHOW_IN_LIST' => 'Y',
                'EDIT_IN_LIST' => 'Y',
                'IS_SEARCHABLE' => 'Y',
                'SETTINGS' =>
                    [
                        'PRECISION' => 2,
                        'SIZE' => 20,
                        'MIN_VALUE' => 0.0,
                        'MAX_VALUE' => 0.0,
                        'DEFAULT_VALUE' => NULL,
                    ],
                'EDIT_FORM_LABEL' => ['ru' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLUSERFIELDS_EDIT_FORM_LABEL21")],
                'LIST_COLUMN_LABEL' => ['ru' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLUSERFIELDS_EDIT_FORM_LABEL22")],
                'LIST_FILTER_LABEL' => ['ru' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLUSERFIELDS_EDIT_FORM_LABEL22")]
            ]
        ]
    ];
    $newUserFieldsNames = [];

    foreach ($userFields as $type => $userFieldData) {
        foreach ($userFieldData as $userField) {
            $newUserFieldsNames[] = $userField['FIELD_NAME'];
            $obUserField = new \CUserTypeEntity;
            $userFieldId = $obUserField->Add($userField);
            if (isset($userField['ENUM_VALUES'])) {
                $enums = [];

                $i = 0;
                foreach ($userField['ENUM_VALUES'] as $enum) {
                    $enums['n' . $i] = $enum;
                    $i++;
                }

                $obEnum = new \CUserFieldEnum();
                $obEnum->SetEnumValues($userFieldId, $enums);
            }
        }
    }
    $existUserFields = UserFieldTable::getList([
        'select' => ['ID', 'FIELD_NAME'],
        'filter' => ['FIELD_NAME' => $newUserFieldsNames]
    ]);
    $existUserFieldsCodes = [];
    while ($existUserField = $existUserFields->fetch()) {
        foreach ($userFields as $type => $userFieldData) {
            foreach ($userFieldData as $userField) {
                if ($userField['FIELD_NAME'] === $existUserField['FIELD_NAME']) {
                    $obUserField = new \CUserTypeEntity;
                    $id = $obUserField->Update($existUserField['ID'], $userField);
                }
            }
        }
    }
}

function uninstallUserFields()
{
    $userFields = [
        'UF_COMP_LIST_SHOW',
        'UF_COMPETENTIES',
        'UF_COMP_SUPPORT',
        'UF_POSITION',
        'UF_LINE_MANAGER_ID',
        'UF_POS_LL_TBL',
        'UF_ACT_LL_TBL',
        'UF_COLOR',
        'UF_IPR_TYPE_ENTITY_KB',
    ];

    foreach ($userFields as $userFieldCode) {
        $rsData = CUserTypeEntity::GetList([], ['FIELD_NAME' => $userFieldCode]);
        if ($arRes = $rsData->Fetch()) {
            $oUserTypeEntity = new CUserTypeEntity();
            $oUserTypeEntity->Delete($arRes['ID']);
        }
    }
}

function installSections($onlyCompanyCompetency = false)
{
    $iblocks = [];
    $dbIblocks = \CIBlock::GetList(["SORT" => "ASC"], ['TYPE' => DEMO_IBLOCK_TYPE_ID]);
    while ($iblock = $dbIblocks->fetch()) {
        $iblocks[$iblock['CODE']] = $iblock['ID'];
    }

    $obEnum = new \CUserFieldEnum;
    $dbres = $obEnum->GetList([], ['USER_FIELD_NAME' => 'UF_CALENDAR_TYPE']);

    $companyCalendar = 0;

    while ($enum = $dbres->Fetch()) {
        if ($enum['XML_ID'] === 'company_calendar') {
            $companyCalendar = $enum['ID'];
        }
    }


    $iblockSections = [
        'ipr_competenties' => [
            [
                'NAME' => Loc::getMessage('ASSESSMENT_IBLOCKSECTIONS_NAME_1'),
                'SORT' => '100',
                'CODE' => 'soft-skills',
                'UF_COLOR' => "#FC8507",
                'CHILDREN' => [],
            ],
            [
                'NAME' => Loc::getMessage('ASSESSMENT_IBLOCKSECTIONS_NAME_2'),
                'SORT' => '200',
                'CODE' => 'hard-skills',
                'UF_COLOR' => "#7CC623",
                'CHILDREN' => [
                    [
                        'NAME' => Loc::getMessage('ITHIVE_COMPETENCE_HEADS_PROJECT'),
                        'SORT' => '210',
                    ],
                    [
                        'NAME' => Loc::getMessage('ITHIVE_COMPETENCE_ACCOUNT'),
                        'SORT' => '220',
                    ],
                    [
                        'NAME' => Loc::getMessage('ITHIVE_COMPETENCE_ANALYTICS'),
                        'SORT' => '230',
                    ],
                    [
                        'NAME' => Loc::getMessage('ITHIVE_COMPETENCE_DEVELOPER'),
                        'SORT' => '240',
                    ],
                    [
                        'NAME' => Loc::getMessage('ITHIVE_COMPETENCE_TP'),
                        'SORT' => '250',
                    ],
                    [
                        'NAME' => Loc::getMessage('ITHIVE_COMPETENCE_DESIGNER'),
                        'SORT' => '260',
                    ],
                    [
                        'NAME' => Loc::getMessage('ITHIVE_COMPETENCE_MARKETING'),
                        'SORT' => '270',
                    ],
                ],
            ],
            [
                'NAME' => Loc::getMessage('ASSESSMENT_IBLOCKSECTIONS_NAME_3'),
                'SORT' => '300',
                'CODE' => 'behavioral-features',
                'UF_COLOR' => "#FFBD2D",
                'CHILDREN' => [],
            ],
            [
                'NAME' => Loc::getMessage('ASSESSMENT_IBLOCKSECTIONS_NAME_4'),
                'SORT' => '400',
                'CODE' => 'corporate-competencies',
                'UF_COLOR' => "#3D86F3",
                'CHILDREN' => [],
            ],
            [
                'NAME' => Loc::getMessage('ASSESSMENT_IBLOCKSECTIONS_NAME_5'),
                'SORT' => '500',
                'CODE' => 'onboarding',
                'UF_COLOR' => "#FB00FF",
                'CHILDREN' => [],
            ],
            [
                'NAME' => Loc::getMessage('ASSESSMENT_IBLOCKSECTIONS_NAME_6'),
                'SORT' => '600',
                'CODE' => 'polls',
                'UF_COLOR' => "#63C3F1",
                'CHILDREN' => [
                    [
                        'NAME' => Loc::getMessage('ITHIVE_COMPETENCE_COMMUNICATE_SKIILS'),
                        'SORT' => '610',
                    ],
                    [
                        'NAME' => Loc::getMessage('ITHIVE_COMPETENCE_PROJECTS_SKILLS'),
                        'SORT' => '620',
                    ],
                ],
            ],
        ],
        'ipr_positions' => [
            [
                'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLSECTIONS_NAME5'),
                'SORT' => '100',
                'CHILDREN' => []
            ],
            [
                'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLSECTIONS_NAME6'),
                'SORT' => '200',
                'CHILDREN' => []
            ],
            [
                'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLSECTIONS_NAME7'),
                'SORT' => '300',
                'CHILDREN' => [
                    [
                        'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLSECTIONS_CHILDREN_NAME30'),
                        'SORT' => '310',
                    ],
                    [
                        'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLSECTIONS_CHILDREN_NAME29'),
                        'SORT' => '320',
                    ],
                    [
                        'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLSECTIONS_CHILDREN_NAME28'),
                        'SORT' => '330',
                    ],
                    [
                        'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLSECTIONS_CHILDREN_NAME31'),
                        'SORT' => '340',
                    ],
                    [
                        'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLSECTIONS_CHILDREN_NAME32'),
                        'SORT' => '350',
                    ],
                    [
                        'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLSECTIONS_CHILDREN_NAME33'),
                        'SORT' => '360',
                    ],
                ]
            ],
            [
                'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLSECTIONS_NAME8'),
                'SORT' => '400',
                'CHILDREN' => []
            ],
        ],
        'ipr_events' => [
            [
                'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLSECTIONS_NAME10'),
                'SORT' => '500',
                'CHILDREN' => [],
                'UF_CALENDAR_TYPE' => $companyCalendar
            ],
            [
                'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLSECTIONS_NAME11'),
                'SORT' => '500',
                'CHILDREN' => [],
                'UF_CALENDAR_TYPE' => $companyCalendar
            ],
        ]
    ];

    foreach ($iblockSections as $iblockCode => $iblockSection) {

        if (!in_array($iblockCode, ALREADY_INSTALLED_IBLOCKS)) {
            foreach ($iblockSection as $section) {
                $bs = new CIBlockSection;
                $arFields = [
                    'NAME' => $section['NAME'],
                    'SORT' => $section['SORT'],
                    'IBLOCK_ID' => $iblocks[$iblockCode]
                ];

                if (isset($section['CODE'])) {
                    $arFields['CODE'] = $section['CODE'];
                }

                if (isset($section['UF_CALENDAR_ID'])) {
                    $arFields['UF_CALENDAR_ID'] = $section['UF_CALENDAR_ID'];
                }

                if (isset($section['UF_CALENDAR_TYPE'])) {
                    $arFields['UF_CALENDAR_TYPE'] = $section['UF_CALENDAR_TYPE'];
                }

                if (isset($section['UF_COLOR'])) {
                    $arFields['UF_COLOR'] = $section['UF_COLOR'];
                }

                $ID = $bs->Add($arFields);

                if ($section['CHILDREN'] > 0) {
                    foreach ($section['CHILDREN'] as $childrenSection) {
                        $arFields2 = [
                            'NAME' => $childrenSection['NAME'],
                            'SORT' => $childrenSection['SORT'],
                            'IBLOCK_ID' => $iblocks[$iblockCode],
                            'IBLOCK_SECTION_ID' => $ID
                        ];
                        $bs2 = new CIBlockSection;
                        $id2 = $bs2->Add($arFields2);
                    }
                }
            }
        }

    }
}

/**
 * @return void
 * @throws \Bitrix\Main\LoaderException
 */
function installCourses()
{
    if (!Loader::includeModule('learning')) return;
    $alreadyExistCourses = getAllCourses();
    $courses = [
        [
            'SITE_ID' => ['s1'],
            'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLCOURSES_NAME'),
            'SORT' => '500',
            'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLCOURSES_PREVIEW_TEXT'),
            'PREVIEW_PICTURE' => CFile::MakeFileArray(__DIR__ . '/images/Klientoorientirovannost.jpg')
        ]
    ];
    foreach ($courses as $courseData) {
        foreach ($alreadyExistCourses as $oldCourse) {
            if ($oldCourse['NAME'] === $courseData['NAME']) {
                continue;
            } else {
                $course = new CCourse();
                $courseId = $course->Add($courseData);

            }
        }
    }


}

function installBp()
{
    if (Loader::includeModule("bizproc")) {
        $iblocks = [];
        $dbIblocks = \CIBlock::GetList(["SORT" => "ASC"], ['TYPE' => DEMO_IBLOCK_TYPE_ID]);
        while ($iblock = $dbIblocks->fetch()) {
            $iblocks[$iblock['CODE']] = $iblock['ID'];
        }

        $bpArray = [
            [
                'FILE_NAME' => 'ipr-1.bpt',
                'TITLE' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLBP_TITLE1'),
                'IBLOCK_CODE' => 'ipr',
                'AUTO_TYPE' => 1
            ],
            [
                'FILE_NAME' => 'ipr_positions-1.bpt',
                'TITLE' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLBP_TITLE3'),
                'IBLOCK_CODE' => 'ipr_positions',
                'AUTO_TYPE' => 3
            ],
            [
                'FILE_NAME' => 'ipr_rmactions.bpt',
                'TITLE' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLBP_TITLE5'),
                'IBLOCK_CODE' => 'ipr_rmactions',
                'AUTO_TYPE' => 1
            ]
        ];

        foreach ($bpArray as $value) {
            if (!in_array($value["IBLOCK_CODE"], ALREADY_INSTALLED_IBLOCKS)) {
                $bp = __DIR__ . '/bp/' . $value['FILE_NAME'];

                $f = fopen($bp, "rb");
                $datum = fread($f, filesize($bp));
                fclose($f);

                $r = CBPWorkflowTemplateLoader::ImportTemplate(
                    0,
                    ['iblock', 'CIBlockDocument', 'iblock_' . $iblocks[$value['IBLOCK_CODE']]],
                    $value['AUTO_TYPE'],
                    $value['TITLE'],
                    '',
                    $datum
                );
            }
        }
        $iprCompetenties = CIBlock::GetList([], ['CODE' => 'ipr_competenties']);
        while ($iprCompetence = $iprCompetenties->fetch()) {
            $obProp = CIBlockProperty::GetList([], ['IBLOCK_ID' => $iprCompetence['ID'], 'CODE' => 'LEVEL']);
            while ($prop = $obProp->fetch())
                CIBlockProperty::Delete($prop['ID']);
            $obProp = CIBlockProperty::GetList([], ['IBLOCK_ID' => $iprCompetence['ID'], 'CODE' => 'PREV_LEVEL']);
            while ($prop = $obProp->fetch())
                CIBlockProperty::Delete($prop['ID']);
            $obProp = CIBlockProperty::GetList([], ['IBLOCK_ID' => $iprCompetence['ID'], 'CODE' => 'NEXT_LEVEL']);
            while ($prop = $obProp->fetch())
                CIBlockProperty::Delete($prop['ID']);
        }
        $iprRmActions = CIBlock::GetList([], ['CODE' => 'ipr_rmactions']);
        while ($iprRmAction = $iprRmActions->fetch()) {
            $obProp = CIBlockProperty::GetList([], ['IBLOCK_ID' => $iprRmAction['ID'], 'CODE' => 'LEVEL']);
            while ($prop = $obProp->fetch())
                CIBlockProperty::Delete($prop['ID']);
            $obProp = CIBlockProperty::GetList([], ['IBLOCK_ID' => $iprRmAction['ID'], 'CODE' => 'DESCRIPTION']);
            while ($prop = $obProp->fetch())
                CIBlockProperty::Delete($prop['ID']);
        }
    }
}

function installElements($onlyDefaultStructure = false)
{
    $iblocks = [];
    $dbIblocks = \CIBlock::GetList(["SORT" => "ASC"], ['TYPE' => [DEMO_IBLOCK_TYPE_ID, "lists"]]);
    while ($iblock = $dbIblocks->fetch()) {
        $iblocks[$iblock['CODE']] = $iblock['ID'];
    }

    $sections = [];
    $rsSect = CIBlockSection::GetList([], ['IBLOCK_ID' => array_values($iblocks)], false, ['ID', 'NAME'], false);
    while ($arSect = $rsSect->GetNext()) {
        $sections[$arSect['NAME']] = $arSect['ID'];
    }

    $props = [];
    $propsEnums = [];
    $properties = CIBlockProperty::GetList([], []);
    while ($propFields = $properties->GetNext()) {
        if (in_array($propFields['IBLOCK_ID'], array_values($iblocks))) {
            $props[$propFields['IBLOCK_ID']][$propFields['CODE']] = $propFields;

            if ($propFields['PROPERTY_TYPE'] === 'L') {
                $dbEnumList = CIBlockProperty::GetPropertyEnum($propFields['CODE'], array('SORT' => 'ASC', 'XML_ID' => 'ASC'), ['IBLOCK_ID' => $propFields['IBLOCK_ID']]);
                while ($arRes = $dbEnumList->GetNext()) {
                    $propsEnums[$propFields['IBLOCK_ID']][$propFields['CODE']][$arRes['XML_ID']] = $arRes;
                }
            }

        }
    }
    $iblockId = $iblocks["ipr_competenties"];
    if ($onlyDefaultStructure) {
        $iblockElements = [
            'ipr_competenties' => [
                0 =>
                    array(
                        'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME34'),
                        'CODE' => 'selfeducation',
                        'SORT' => '320',
                        'PROPERTY_VALUES' =>
                            array(
                                $props[$iblocks["ipr_competenties"]]["LEVEL"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["LEVEL"]["none"]["ID"],
                                $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]["#FFB700-#E5A603"]["ID"],
                            ),
                    ),
            ],
        ];
    } else {
        $iblockElements = [
            'ipr_competenties' => [
                //soft-skills block
                0 => [
                    'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME0'),
                    'SORT' => '10',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR0'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ASSESSMENT_IBLOCKSECTIONS_NAME_1')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-street-view',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]["#87D37B-#6EBD61"]["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],
                1 => [
                    'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME1'),
                    'SORT' => '20',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR1'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ASSESSMENT_IBLOCKSECTIONS_NAME_1')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-space-shuttle',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]["#F93C92-#D82376"]["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],
                2 => [
                    'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME2'),
                    'SORT' => '30',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR2'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ASSESSMENT_IBLOCKSECTIONS_NAME_1')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-list',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]["#AACC00-#9AAF30"]["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],
                3 => [
                    'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME3'),
                    'SORT' => '40',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR3'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ASSESSMENT_IBLOCKSECTIONS_NAME_1')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-code-fork',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]["#00B169-#079259"]["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],
                4 => [
                    'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME4'),
                    'SORT' => '50',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR4'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ASSESSMENT_IBLOCKSECTIONS_NAME_1')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-exclamation',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]["#50A32A-#3C831C"]["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],
                5 => [
                    'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME5'),
                    'SORT' => '60',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR5'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ASSESSMENT_IBLOCKSECTIONS_NAME_1')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-fire-extinguisher',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]["#008000-#066B06"]["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],

                //corp comp block
                6 => [
                    'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME6'),
                    'SORT' => '310',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR6'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION' => [
                        $sections[Loc::getMessage('ASSESSMENT_IBLOCKSECTIONS_NAME_3')],
                        $sections[Loc::getMessage('ASSESSMENT_IBLOCKSECTIONS_NAME_4')]
                    ],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-question',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]["#008000-#066B06"]["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],
                7 => [
                    'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME7'),
                    'SORT' => '320',
                    'PREVIEW_TEXT' =>Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR7'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION' => [
                        $sections[Loc::getMessage('ASSESSMENT_IBLOCKSECTIONS_NAME_3')],
                        $sections[Loc::getMessage('ASSESSMENT_IBLOCKSECTIONS_NAME_4')]
                    ],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-apple',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]["#FF9500-#E58907"]["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],
                8 => [
                    'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME8'),
                    'SORT' => '320',
                    'PREVIEW_TEXT' => "",
                    'DETAIL_TEXT' => "",
                    "CODE" => "selfeducation",
                    'IBLOCK_SECTION' => [
                        $sections[Loc::getMessage('ASSESSMENT_IBLOCKSECTIONS_NAME_3')],
                        $sections[Loc::getMessage('ASSESSMENT_IBLOCKSECTIONS_NAME_4')]
                    ],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-fire',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]["#EF233C-#DB1B32"]["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],
                9 => [
                    'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME9'),
                    'SORT' => '321',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR9'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION' => [
                        $sections[Loc::getMessage('ASSESSMENT_IBLOCKSECTIONS_NAME_3')],
                        $sections[Loc::getMessage('ASSESSMENT_IBLOCKSECTIONS_NAME_4')]
                    ],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-sitemap',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]["#1F3A93-#162A6A"]["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],
                10 => [
                    'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME10'),
                    'SORT' => '322',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR10'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION' => [
                        $sections[Loc::getMessage('ASSESSMENT_IBLOCKSECTIONS_NAME_3')],
                        $sections[Loc::getMessage('ASSESSMENT_IBLOCKSECTIONS_NAME_4')]
                    ],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-legal',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]["#EF233C-#DB1B32"]["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],
                11 => [
                    'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME11'),
                    'SORT' => '330',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR11'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION' => [
                        $sections[Loc::getMessage('ASSESSMENT_IBLOCKSECTIONS_NAME_3')],
                        $sections[Loc::getMessage('ASSESSMENT_IBLOCKSECTIONS_NAME_4')]
                    ],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-forward',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#FFB700-#E5A603']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],
                12 => [
                    'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME12'),
                    'SORT' => '340',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR12'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION' => [
                        $sections[Loc::getMessage('ASSESSMENT_IBLOCKSECTIONS_NAME_3')],
                        $sections[Loc::getMessage('ASSESSMENT_IBLOCKSECTIONS_NAME_4')]
                    ],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-strikethrough',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#560BAD-#460E88']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],
                13 => [
                    'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME13'),
                    'SORT' => '350',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR13'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION' => [
                        $sections[Loc::getMessage('ASSESSMENT_IBLOCKSECTIONS_NAME_3')],
                        $sections[Loc::getMessage('ASSESSMENT_IBLOCKSECTIONS_NAME_4')]
                    ],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-lemon-o',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#BF55ED-#A138CF']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],
                14 => [
                    'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME14'),
                    'SORT' => '360',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR14'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION' => [
                        $sections[Loc::getMessage('ASSESSMENT_IBLOCKSECTIONS_NAME_3')],
                        $sections[Loc::getMessage('ASSESSMENT_IBLOCKSECTIONS_NAME_4')]
                    ],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-legal',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#FF7B00-#E37208']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],
                15 => [
                    'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME15'),
                    'SORT' => '370',
                    'PREVIEW_TEXT' =>Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR15'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION' => [
                        $sections[Loc::getMessage('ASSESSMENT_IBLOCKSECTIONS_NAME_3')],
                        $sections[Loc::getMessage('ASSESSMENT_IBLOCKSECTIONS_NAME_4')]
                    ],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-eye',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#5BCCEF-#39B0D4']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],
                16 => [
                    'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME16'),
                    'SORT' => '380',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR16'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION' => [
                        $sections[Loc::getMessage('ASSESSMENT_IBLOCKSECTIONS_NAME_3')],
                        $sections[Loc::getMessage('ASSESSMENT_IBLOCKSECTIONS_NAME_4')]
                    ],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-user-md',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#4895EF-#2F7CD7']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],
                17 => [
                    'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME17'),
                    'SORT' => '390',
                    'PREVIEW_TEXT' =>Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR17'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION' => [
                        $sections[Loc::getMessage('ASSESSMENT_IBLOCKSECTIONS_NAME_3')],
                        $sections[Loc::getMessage('ASSESSMENT_IBLOCKSECTIONS_NAME_4')]
                    ],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-refresh',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#F93C92-#D82376']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],


                18 => [
                    'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME18'),
                    'SORT' => '400',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR18'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ASSESSMENT_IBLOCKSECTIONS_NAME_3')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-life-bouy',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#008000-#066B06']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],
                19 => [
                    'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME19'),
                    'SORT' => '410',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR19'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ASSESSMENT_IBLOCKSECTIONS_NAME_3')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-diamond',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#1F3A93-#162A6A']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],
                20 => [
                    'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME20'),
                    'SORT' => '420',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR20'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ASSESSMENT_IBLOCKSECTIONS_NAME_3')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-thumbs-o-up',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#7B2CBF-#5F179D']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],
                21 => [
                    'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME21'),
                    'SORT' => '430',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR21'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ASSESSMENT_IBLOCKSECTIONS_NAME_3')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-eject',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#EF233C-#DB1B32']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],
                22 => [
                    'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME22'),
                    'SORT' => '440',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR22'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ASSESSMENT_IBLOCKSECTIONS_NAME_3')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-adjust',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#FF9500-#E58907']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],
                23 => [
                    'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME23'),
                    'SORT' => '450',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR23'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ASSESSMENT_IBLOCKSECTIONS_NAME_3')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-volume-up',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#AACC00-#9AAF30']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],
                24 => [
                    'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME24'),
                    'SORT' => '460',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR24'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ASSESSMENT_IBLOCKSECTIONS_NAME_3')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-comments',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#5BCCEF-#39B0D4']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],
                25 => [
                    'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME25'),
                    'SORT' => '470',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR25'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ASSESSMENT_IBLOCKSECTIONS_NAME_3')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-eye',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#FF5400-#E54F05']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],

                //onboarding
                26 => [
                    'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME26'),
                    'SORT' => '500',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR26'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ASSESSMENT_IBLOCKSECTIONS_NAME_5')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-forumbee',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#FF9500-#E58907']["ID"],
                        ],
                ],
                27 => [
                    'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME27'),
                    'SORT' => '500',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR27'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ASSESSMENT_IBLOCKSECTIONS_NAME_5')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-list-ol',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#50A32A-#3C831C']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],
                28 => [
                    'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME28'),
                    'SORT' => '500',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR28'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ASSESSMENT_IBLOCKSECTIONS_NAME_5')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-forumbee',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#FF7B00-#E37208']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],
                29 => [
                    'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME29'),
                    'SORT' => '500',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR29'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ASSESSMENT_IBLOCKSECTIONS_NAME_5')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-gear',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#5BCCEF-#39B0D4']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],
                30 => [
                    'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME30'),
                    'SORT' => '500',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR30'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ASSESSMENT_IBLOCKSECTIONS_NAME_5')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-home',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#304DD1-#1A35B1']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],

                        ],
                ],
                31 => [
                    'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME31'),
                    'SORT' => '500',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR31'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ASSESSMENT_IBLOCKSECTIONS_NAME_5')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-arrow-circle-right',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#F93C92-#D82376']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],

                        ],
                ],
                32 => [
                    'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME32'),
                    'SORT' => '530',
                    'PREVIEW_TEXT' =>Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR32'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ASSESSMENT_IBLOCKSECTIONS_NAME_5')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-forumbee',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#FFB700-#E5A603']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],

                        ],
                ],
                33 => [
                    'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME33'),
                    'SORT' => '540',
                    'PREVIEW_TEXT' =>Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR33'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ASSESSMENT_IBLOCKSECTIONS_NAME_5')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-comments-o',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#4895EF-#2F7CD7']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],

                        ],
                ],

                //hard skills block
                34 => [
                    'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME34'),
                    'SORT' => '210',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR34'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_COMPETENCE_HEADS_PROJECT')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-comments-o',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#87D37B-#6EBD61']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],
                35 => [
                    'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME35"),
                    'SORT' => '220',
                    'PREVIEW_TEXT' =>Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR35'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_COMPETENCE_HEADS_PROJECT')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-suitcase',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#AACC00-#9AAF30']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],

                        ],
                ],
                36 => [
                    'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME36"),
                    'SORT' => '230',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR36'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_COMPETENCE_HEADS_PROJECT')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-list-ol',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#F93C92-#D82376']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],

                        ],
                ],
                37 => [
                    'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME37"),
                    'SORT' => '240',
                    'PREVIEW_TEXT' =>  Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR37'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_COMPETENCE_HEADS_PROJECT')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-stethoscope',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#4ECDC4-#35B4AB']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],

                        ],
                ],
                38 => [
                    'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME38"),
                    'SORT' => '250',
                    'PREVIEW_TEXT' =>  Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR38'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_COMPETENCE_HEADS_PROJECT')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-edit',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#FFB700-#E5A603']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],

                        ],
                ],
                39 => [
                    'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME39"),
                    'SORT' => '310',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR39'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_COMPETENCE_HEADS_PROJECT')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-gear',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#BF55ED-#A138CF']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],

                        ],
                ],
                40 => [
                    'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME40"),
                    'SORT' => '320',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR40'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_COMPETENCE_HEADS_PROJECT')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-compress',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#00B169-#079259']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],

                        ],
                ],
                41 => [
                    'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME41"),
                    'SORT' => '330',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR41'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_COMPETENCE_HEADS_PROJECT')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => '',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#FF9500-#E58907']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],

                        ],
                ],
                42 => [
                    'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME42"),
                    'SORT' => '340',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR42'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_COMPETENCE_HEADS_PROJECT')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-wrench',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#FF5400-#E54F05']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],

                        ],
                ],

                44 => [
                    'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME44"),
                    'SORT' => '201',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR44'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_COMPETENCE_ACCOUNT')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-book',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#008000-#066B06']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],
                45 => [
                    'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME45"),
                    'SORT' => '202',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR45'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_COMPETENCE_ACCOUNT')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-plus-circle',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#00B169-#079259']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],
                46 => [
                    'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME46"),
                    'SORT' => '203',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR46'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_COMPETENCE_ACCOUNT')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-thumbs-o-up',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#1F3A93-#162A6A']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],
                47 => [
                    'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME47"),
                    'SORT' => '204',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR47'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_COMPETENCE_ACCOUNT')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-calculator',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#304DD1-#1A35B1']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],
                48 => [
                    'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME48"),
                    'SORT' => '205',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR48'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_COMPETENCE_ACCOUNT')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-comments-o',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#4895EF-#2F7CD7']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],
                49 => [
                    'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME49"),
                    'SORT' => '206',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR49'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_COMPETENCE_ACCOUNT')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-indent',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#4ECDC4-#35B4AB']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],
                50 => [
                    'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME50"),
                    'SORT' => '206',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR50'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_COMPETENCE_ACCOUNT')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-folder-open-o',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#50A32A-#3C831C']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],
                51 => [
                    'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME51"),
                    'SORT' => '207',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR51'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_COMPETENCE_ACCOUNT')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-list-ol',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#560BAD-#460E88']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],
                52 => [
                    'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME52"),
                    'SORT' => '208',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR52'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_COMPETENCE_ACCOUNT')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-phone',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#5BCCEF-#39B0D4']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],
                53 => [
                    'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME53"),
                    'SORT' => '209',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR53'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_COMPETENCE_ACCOUNT')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-cart-arrow-down',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#7B2CBF-#5F179D']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],
                54 => [
                    'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME54"),
                    'SORT' => '500',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR54'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_COMPETENCE_ACCOUNT')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-pencil-square',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#87D37B-#6EBD61']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],

                55 => [
                    'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME55"),
                    'SORT' => '212',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR55'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_COMPETENCE_ANALYTICS')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-gears',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#AACC00-#9AAF30']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],
                56 => [
                    'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME56"),
                    'SORT' => '213',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR56'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_COMPETENCE_ANALYTICS')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-indent',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#00B169-#079259']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],
                57 => [
                    'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME57"),
                    'SORT' => '214',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR57'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_COMPETENCE_ANALYTICS')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-book',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#87D37B-#6EBD61']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],
                58 => [
                    'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME58"),
                    'SORT' => '215',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR58'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_COMPETENCE_ANALYTICS')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-list-alt',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#50A32A-#3C831C']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],
                59 => [
                    'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME59"),
                    'SORT' => '216',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR59'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_COMPETENCE_ANALYTICS')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-puzzle-piece',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#008000-#066B06']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],
                60 => [
                    'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME60"),
                    'SORT' => '217',
                    'PREVIEW_TEXT' =>Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR60'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_COMPETENCE_ANALYTICS')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-comments-o',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#87D37B-#6EBD61']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],
                61 => [
                    'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME61"),
                    'SORT' => '218',
                    'PREVIEW_TEXT' =>Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR61'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_COMPETENCE_ANALYTICS')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-calendar-o',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#FF9500-#E58907']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],
                62 => [
                    'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME62"),
                    'SORT' => '219',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR62'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_COMPETENCE_ANALYTICS')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-book',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#FF7B00-#E37208']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],
                63 => [
                    'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME63"),
                    'SORT' => '220',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR63'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_COMPETENCE_ANALYTICS')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-check',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#FF5400-#E54F05']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],
                64 => [
                    'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME64"),
                    'SORT' => '221',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR64'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_COMPETENCE_ANALYTICS')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-trophy',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#EF233C-#DB1B32']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],

                65 => [
                    'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME65"),
                    'SORT' => '500',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR65'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_COMPETENCE_DEVELOPER')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-quote-right',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#4ECDC4-#35B4AB']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],
                66 => [
                    'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME66"),
                    'SORT' => '500',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR66'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_COMPETENCE_DEVELOPER')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-compress',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#5BCCEF-#39B0D4']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],
                67 => [
                    'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME67"),
                    'SORT' => '500',
                    'PREVIEW_TEXT' =>Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR67'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_COMPETENCE_DEVELOPER')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-database',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#4895EF-#2F7CD7']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],
                68 => [
                    'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME68"),
                    'SORT' => '500',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR68'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_COMPETENCE_DEVELOPER')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-thumbs-o-up',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#304DD1-#1A35B1']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],
                69 => [
                    'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME69"),
                    'SORT' => '500',
                    'PREVIEW_TEXT' =>Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR69'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_COMPETENCE_DEVELOPER')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-code',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#F93C92-#D82376']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],
                70 => [
                    'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME70"),
                    'SORT' => '500',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR70'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_COMPETENCE_DEVELOPER')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-file-code-o',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#008000-#066B06']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],
                71 => [
                    'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME71"),
                    'SORT' => '500',
                    'PREVIEW_TEXT' =>Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR71'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_COMPETENCE_DEVELOPER')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-magic',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#00B169-#079259']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],
                72 => [
                    'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME72"),
                    'SORT' => '500',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR72'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_COMPETENCE_DEVELOPER')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-shield',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#1F3A93-#162A6A']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],
                73 => [
                    'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME73"),
                    'SORT' => '500',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR73'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_COMPETENCE_DEVELOPER')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-yelp',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#4895EF-#2F7CD7']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],
                74 => [
                    'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME74"),
                    'SORT' => '500',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR74'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_COMPETENCE_DEVELOPER')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-gittip',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#BF55ED-#A138CF']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],

                75 => [
                    'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME75"),
                    'SORT' => '500',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR75'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_COMPETENCE_TP')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-comment-o',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#87D37B-#6EBD61']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],
                76 => [
                    'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME76"),
                    'SORT' => '500',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR76'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_COMPETENCE_TP')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-key',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#F93C92-#D82376']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],
                77 => [
                    'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME77"),
                    'SORT' => '500',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR77'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_COMPETENCE_TP')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-medkit',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#FFB700-#E5A603']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],
                78 => [
                    'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME78"),
                    'SORT' => '500',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR78'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_COMPETENCE_TP')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-gears',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#4ECDC4-#35B4AB']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],
                79 => [
                    'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME79"),
                    'SORT' => '500',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR79'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_COMPETENCE_TP')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-mortar-board',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#AACC00-#9AAF30']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],
                80 => [
                    'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME80"),
                    'SORT' => '500',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR80'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_COMPETENCE_TP')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-puzzle-piece',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#BF55ED-#A138CF']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],
                81 => [
                    'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME81"),
                    'SORT' => '500',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR81'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_COMPETENCE_TP')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-sign-in',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#FF9500-#E58907']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],
                82 => [
                    'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME82"),
                    'SORT' => '500',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR82'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_COMPETENCE_TP')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-wechat',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#5BCCEF-#39B0D4']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],
                83 => [
                    'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME83"),
                    'SORT' => '500',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR83'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_COMPETENCE_TP')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-asterisk',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#B5179E-#90107E']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],
                84 => [
                    'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME84"),
                    'SORT' => '500',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR84'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_COMPETENCE_TP')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-shield',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#FF7B00-#E37208']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],

                85 => [
                    'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME85"),
                    'SORT' => '500',
                    'PREVIEW_TEXT' =>Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR85'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_COMPETENCE_DESIGNER')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-refresh',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#87D37B-#6EBD61']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],
                86 => [
                    'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME86"),
                    'SORT' => '500',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR86'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_COMPETENCE_DESIGNER')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-road',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#AACC00-#9AAF30']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],
                87 => [
                    'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME87"),
                    'SORT' => '500',
                    'PREVIEW_TEXT' =>Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR87'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_COMPETENCE_DESIGNER')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-expand',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#00B169-#079259']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],
                88 => [
                    'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME88"),
                    'SORT' => '500',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR88'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_COMPETENCE_DESIGNER')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-pencil',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#50A32A-#3C831C']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],
                89 => [
                    'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME89"),
                    'SORT' => '500',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR89'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_COMPETENCE_DESIGNER')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-crosshairs',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#008000-#066B06']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],
                90 => [
                    'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME90"),
                    'SORT' => '500',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR90'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_COMPETENCE_DESIGNER')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-plus-circle',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#560BAD-#460E88']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],
                91 => [
                    'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME91"),
                    'SORT' => '500',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR91'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_COMPETENCE_DESIGNER')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-navicon',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#7B2CBF-#5F179D']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],
                92 => [
                    'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME92"),
                    'SORT' => '500',
                    'PREVIEW_TEXT' =>  Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR92'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_COMPETENCE_DESIGNER')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-hand-o-up',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#B5179E-#90107E']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],
                93 => [
                    'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME93"),
                    'SORT' => '500',
                    'PREVIEW_TEXT' =>  Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR93'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_COMPETENCE_DESIGNER')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-text-height',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#BF55ED-#A138CF']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],
                94 => [
                    'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME94"),
                    'SORT' => '500',
                    'PREVIEW_TEXT' =>  Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR94'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_COMPETENCE_DESIGNER')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-dedent',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#F93C92-#D82376']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],

                95 => [
                    'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME95"),
                    'SORT' => '500',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR95'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_COMPETENCE_MARKETING')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-microphone',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#F93C92-#D82376']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],
                96 => [
                    'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME96"),
                    'SORT' => '500',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR96'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_COMPETENCE_MARKETING')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-volume-off',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#BF55ED-#A138CF']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],
                97 => [
                    'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME97"),
                    'SORT' => '500',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR97'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_COMPETENCE_MARKETING')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-check',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#B5179E-#90107E']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],
                98 => [
                    'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME98"),
                    'SORT' => '500',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR98'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_COMPETENCE_MARKETING')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-camera',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#7B2CBF-#5F179D']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],
                99 => [
                    'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME99"),
                    'SORT' => '500',
                    'PREVIEW_TEXT' =>Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR99'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_COMPETENCE_MARKETING')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-barcode',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#560BAD-#460E88']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],
                100 => [
                    'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME100"),
                    'SORT' => '500',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR100'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_COMPETENCE_MARKETING')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-inbox',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#87D37B-#6EBD61']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],
                101 => [
                    'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME101"),
                    'SORT' => '500',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR101'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_COMPETENCE_MARKETING')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-compress',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#AACC00-#9AAF30']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],
                102 => [
                    'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME102"),
                    'SORT' => '500',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR102'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_COMPETENCE_MARKETING')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-th-list',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#00B169-#079259']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],
                103 => [
                    'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME103"),
                    'SORT' => '500',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR103'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_COMPETENCE_MARKETING')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-adjust',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#50A32A-#3C831C']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],
                104 => [
                    'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME104"),
                    'SORT' => '500',
                    'PREVIEW_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_DESCR104'),
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_COMPETENCE_MARKETING')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_CODE"]['ID'] => 'fa-heart',
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#008000-#066B06']["ID"],
                            $props[$iblockId]["INDICATORS_SCALE_SCORE"]['ID'] => $propsEnums[$iblockId]["INDICATORS_SCALE_SCORE"]["indicators_scale_score"]["ID"],
                        ],
                ],

                //polls block section 1
                105 => [
                    'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME105"),
                    'SORT' => '10',
                    'PREVIEW_TEXT' => "",
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_COMPETENCE_COMMUNICATE_SKIILS')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#F93C92-#D82376']["ID"],
                            $props[$iblockId]["INDICATORS_ENABLE_POINTS"]['ID'] => $propsEnums[$iblockId]["INDICATORS_ENABLE_POINTS"]["indicators_enable_balls"]["ID"],
                        ],
                ],
                106 => [
                    'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME106"),
                    'SORT' => '20',
                    'PREVIEW_TEXT' => "",
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_COMPETENCE_COMMUNICATE_SKIILS')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#FF5400-#E54F05']["ID"],
                            $props[$iblockId]["INDICATORS_ENABLE_POINTS"]['ID'] => $propsEnums[$iblockId]["INDICATORS_ENABLE_POINTS"]["indicators_enable_balls"]["ID"],
                        ],
                ],
                107 => [
                    'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME107"),
                    'SORT' => '30',
                    'PREVIEW_TEXT' => "",
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_COMPETENCE_COMMUNICATE_SKIILS')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#00B169-#079259']["ID"],
                            $props[$iblockId]["INDICATORS_ENABLE_POINTS"]['ID'] => $propsEnums[$iblockId]["INDICATORS_ENABLE_POINTS"]["indicators_enable_balls"]["ID"],
                        ],
                ],
                108 => [
                    'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME108"),
                    'SORT' => '40',
                    'PREVIEW_TEXT' => "",
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_COMPETENCE_COMMUNICATE_SKIILS')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#4895EF-#2F7CD7']["ID"],
                            $props[$iblockId]["INDICATORS_ENABLE_POINTS"]['ID'] => $propsEnums[$iblockId]["INDICATORS_ENABLE_POINTS"]["indicators_enable_balls"]["ID"],
                        ],
                ],
                109 => [
                    'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME109"),
                    'SORT' => '50',
                    'PREVIEW_TEXT' => "",
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_COMPETENCE_COMMUNICATE_SKIILS')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#BF55ED-#A138CF']["ID"],
                            $props[$iblockId]["INDICATORS_ENABLE_POINTS"]['ID'] => $propsEnums[$iblockId]["INDICATORS_ENABLE_POINTS"]["indicators_enable_balls"]["ID"],
                        ],
                ],

                //polls block section 2
                110 => [
                    'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME110"),
                    'SORT' => '10',
                    'PREVIEW_TEXT' => "",
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_COMPETENCE_PROJECTS_SKILLS')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#FFB700-#E5A603']["ID"],
                            $props[$iblockId]["INDICATORS_ENABLE_POINTS"]['ID'] => $propsEnums[$iblockId]["INDICATORS_ENABLE_POINTS"]["indicators_enable_balls"]["ID"],
                            $props[$iblockId]["INDICATORS_MULTIPLE_SELECT"]['ID'] => $propsEnums[$iblockId]["INDICATORS_MULTIPLE_SELECT"]["indicators_multiple_select"]["ID"],
                        ],
                ],
                111 => [
                    'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME111"),
                    'SORT' => '20',
                    'PREVIEW_TEXT' => "",
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_COMPETENCE_PROJECTS_SKILLS')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#BF55ED-#A138CF']["ID"],
                            $props[$iblockId]["INDICATORS_ENABLE_POINTS"]['ID'] => $propsEnums[$iblockId]["INDICATORS_ENABLE_POINTS"]["indicators_enable_balls"]["ID"],
                            $props[$iblockId]["INDICATORS_MULTIPLE_SELECT"]['ID'] => $propsEnums[$iblockId]["INDICATORS_MULTIPLE_SELECT"]["indicators_multiple_select"]["ID"],
                        ],
                ],
                112 => [
                    'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME112"),
                    'SORT' => '30',
                    'PREVIEW_TEXT' => "",
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_COMPETENCE_PROJECTS_SKILLS')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#87D37B-#6EBD61']["ID"],
                            $props[$iblockId]["INDICATORS_ENABLE_POINTS"]['ID'] => $propsEnums[$iblockId]["INDICATORS_ENABLE_POINTS"]["indicators_enable_balls"]["ID"],
                            $props[$iblockId]["INDICATORS_MULTIPLE_SELECT"]['ID'] => $propsEnums[$iblockId]["INDICATORS_MULTIPLE_SELECT"]["indicators_multiple_select"]["ID"],
                        ],
                ],
                113 => [
                    'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME113"),
                    'SORT' => '40',
                    'PREVIEW_TEXT' => "",
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_COMPETENCE_PROJECTS_SKILLS')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#5BCCEF-#39B0D4']["ID"],
                            $props[$iblockId]["INDICATORS_ENABLE_POINTS"]['ID'] => $propsEnums[$iblockId]["INDICATORS_ENABLE_POINTS"]["indicators_enable_balls"]["ID"],
                            $props[$iblockId]["INDICATORS_MULTIPLE_SELECT"]['ID'] => $propsEnums[$iblockId]["INDICATORS_MULTIPLE_SELECT"]["indicators_multiple_select"]["ID"],
                        ],
                ],
                114 => [
                    'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME114"),
                    'SORT' => '50',
                    'PREVIEW_TEXT' => "",
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_COMPETENCE_PROJECTS_SKILLS')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_competenties"]]["ICON_COLOR"]["ID"] => $propsEnums[$iblocks["ipr_competenties"]]["ICON_COLOR"]['#560BAD-#460E88']["ID"],
                            $props[$iblockId]["INDICATORS_ENABLE_POINTS"]['ID'] => $propsEnums[$iblockId]["INDICATORS_ENABLE_POINTS"]["indicators_enable_balls"]["ID"],
                            $props[$iblockId]["INDICATORS_MULTIPLE_SELECT"]['ID'] => $propsEnums[$iblockId]["INDICATORS_MULTIPLE_SELECT"]["indicators_multiple_select"]["ID"],
                        ],
                ],
            ],
            'ipr_positions' => [
                1 => [
                    'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME0'),
                    'SORT' => '400',
                    'CODE' => '',
                    'DETAIL_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_DETAIL_TEXT0'),
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLSECTIONS_NAME7')],
                    'PROPERTY_VALUES' =>
                        array(
                            $props[$iblocks["ipr_positions"]]["LEVEL"]["ID"] => $propsEnums[$iblocks["ipr_positions"]]["LEVEL"]["PL8"]["ID"],
                        ),
                ],
                2 => [
                    'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME4'),
                    'SORT' => '325',
                    'CODE' => '',
                    'DETAIL_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME4_DETAIL_TEXT'),
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLSECTIONS_CHILDREN_NAME29')],
                    'PROPERTY_VALUES' =>
                        array(
                            $props[$iblocks["ipr_positions"]]["LEVEL"]["ID"] => $propsEnums[$iblocks["ipr_positions"]]["LEVEL"]["PL1"]["ID"],
                        ),
                ],
                3 => [
                    'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME57'),
                    'SORT' => '361',
                    'CODE' => '',
                    'DETAIL_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_DETAIL_TEXT57'),
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLSECTIONS_CHILDREN_NAME33')],
                    'PROPERTY_VALUES' =>
                        array(
                            $props[$iblocks["ipr_positions"]]["LEVEL"]["ID"] => $propsEnums[$iblocks["ipr_positions"]]["LEVEL"]["PL4"]["ID"],
                        ),
                ],
                4 => [
                    'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME6'),
                    'SORT' => '324',
                    'CODE' => '',
                    'DETAIL_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME6_DETAIL_TEXT'),
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLSECTIONS_CHILDREN_NAME29')],
                    'PROPERTY_VALUES' =>
                        array(
                            $props[$iblocks["ipr_positions"]]["LEVEL"]["ID"] => $propsEnums[$iblocks["ipr_positions"]]["LEVEL"]["PL2"]["ID"],
                        ),
                ],
                5 => [
                    'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME7'),
                    'SORT' => '323',
                    'CODE' => '',
                    'DETAIL_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME7_DETAIL_TEXT'),
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLSECTIONS_CHILDREN_NAME29')],
                    'PROPERTY_VALUES' =>
                        array(
                            $props[$iblocks["ipr_positions"]]["LEVEL"]["ID"] => $propsEnums[$iblocks["ipr_positions"]]["LEVEL"]["PL3"]["ID"],
                        ),
                ],
                6 => [
                    'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME8'),
                    'SORT' => '322',
                    'CODE' => '',
                    'DETAIL_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME8_DETAIL_TEXT'),
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLSECTIONS_CHILDREN_NAME29')],
                    'PROPERTY_VALUES' =>
                        array(
                            $props[$iblocks["ipr_positions"]]["LEVEL"]["ID"] => $propsEnums[$iblocks["ipr_positions"]]["LEVEL"]["PL4"]["ID"],
                        ),
                ],
                7 => [
                    'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME60'),
                    'SORT' => '364',
                    'CODE' => '',
                    'DETAIL_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_DETAIL_TEXT60'),
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLSECTIONS_CHILDREN_NAME33')],
                    'PROPERTY_VALUES' =>
                        array(
                            $props[$iblocks["ipr_positions"]]["LEVEL"]["ID"] => $propsEnums[$iblocks["ipr_positions"]]["LEVEL"]["PL2"]["ID"],
                        ),
                ],
                8 => [
                    'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME59'),
                    'SORT' => '363',
                    'CODE' => '',
                    'DETAIL_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_DETAIL_TEXT59'),
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLSECTIONS_CHILDREN_NAME33')],
                    'PROPERTY_VALUES' =>
                        array(
                            $props[$iblocks["ipr_positions"]]["LEVEL"]["ID"] => $propsEnums[$iblocks["ipr_positions"]]["LEVEL"]["PL3"]["ID"],
                        ),
                ],
                9 => [
                    'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME58'),
                    'SORT' => '362',
                    'CODE' => '',
                    'DETAIL_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_DETAIL_TEXT58'),
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLSECTIONS_CHILDREN_NAME33')],
                    'PROPERTY_VALUES' =>
                        array(
                            $props[$iblocks["ipr_positions"]]["LEVEL"]["ID"] => $propsEnums[$iblocks["ipr_positions"]]["LEVEL"]["PL4"]["ID"],
                        ),
                ],
                10 => [
                    'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME26_1'),
                    'SORT' => '321',
                    'CODE' => '',
                    'DETAIL_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME26_1_DETAIL_TEXT'),
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLSECTIONS_CHILDREN_NAME29')],
                    'PROPERTY_VALUES' =>
                        array(
                            $props[$iblocks["ipr_positions"]]["LEVEL"]["ID"] => $propsEnums[$iblocks["ipr_positions"]]["LEVEL"]["PL6"]["ID"],
                        ),
                ],
                11 => [
                    'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME49'),
                    'SORT' => '341',
                    'CODE' => '',
                    'DETAIL_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_DETAIL_TEXT49'),
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLSECTIONS_CHILDREN_NAME31')],
                    'PROPERTY_VALUES' =>
                        array(
                            $props[$iblocks["ipr_positions"]]["LEVEL"]["ID"] => $propsEnums[$iblocks["ipr_positions"]]["LEVEL"]["PL8"]["ID"],
                        ),
                ],
                12 => [
                    'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME53'),
                    'SORT' => '351',
                    'CODE' => '',
                    'DETAIL_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_DETAIL_TEXT53'),
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLSECTIONS_CHILDREN_NAME32')],
                    'PROPERTY_VALUES' =>
                        array(
                            $props[$iblocks["ipr_positions"]]["LEVEL"]["ID"] => $propsEnums[$iblocks["ipr_positions"]]["LEVEL"]["PL1"]["ID"],
                        ),
                ],
                13 => [
                    'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME55'),
                    'SORT' => '353',
                    'CODE' => '',
                    'DETAIL_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_DETAIL_TEXT55'),
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLSECTIONS_CHILDREN_NAME32')],
                    'PROPERTY_VALUES' =>
                        array(
                            $props[$iblocks["ipr_positions"]]["LEVEL"]["ID"] => $propsEnums[$iblocks["ipr_positions"]]["LEVEL"]["PL2"]["ID"],
                        ),
                ],
                14 => [
                    'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME56'),
                    'SORT' => '353',
                    'CODE' => '',
                    'DETAIL_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_DETAIL_TEXT56'),
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLSECTIONS_CHILDREN_NAME32')],
                    'PROPERTY_VALUES' =>
                        array(
                            $props[$iblocks["ipr_positions"]]["LEVEL"]["ID"] => $propsEnums[$iblocks["ipr_positions"]]["LEVEL"]["PL3"]["ID"],
                        ),
                ],
                15 => [
                    'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME54'),
                    'SORT' => '352',
                    'CODE' => '',
                    'DETAIL_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_DETAIL_TEXT54'),
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLSECTIONS_CHILDREN_NAME32')],
                    'PROPERTY_VALUES' =>
                        array(
                            $props[$iblocks["ipr_positions"]]["LEVEL"]["ID"] => $propsEnums[$iblocks["ipr_positions"]]["LEVEL"]["PL4"]["ID"],
                        ),
                ],
                16 => [
                    'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME52'),
                    'SORT' => '344',
                    'CODE' => '',
                    'DETAIL_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_DETAIL_TEXT52'),
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLSECTIONS_CHILDREN_NAME31')],
                    'PROPERTY_VALUES' =>
                        array(
                            $props[$iblocks["ipr_positions"]]["LEVEL"]["ID"] => $propsEnums[$iblocks["ipr_positions"]]["LEVEL"]["PL2"]["ID"],
                        ),
                ],
                17 => [
                    'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME51'),
                    'SORT' => '343',
                    'CODE' => '',
                    'DETAIL_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_DETAIL_TEXT51'),
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLSECTIONS_CHILDREN_NAME31')],
                    'PROPERTY_VALUES' =>
                        array(
                            $props[$iblocks["ipr_positions"]]["LEVEL"]["ID"] => $propsEnums[$iblocks["ipr_positions"]]["LEVEL"]["PL3"]["ID"],
                        ),
                ],
                18 => [
                    'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME50'),
                    'SORT' => '342',
                    'CODE' => '',
                    'DETAIL_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_DETAIL_TEXT50'),
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLSECTIONS_CHILDREN_NAME31')],
                    'PROPERTY_VALUES' =>
                        array(
                            $props[$iblocks["ipr_positions"]]["LEVEL"]["ID"] => $propsEnums[$iblocks["ipr_positions"]]["LEVEL"]["PL4"]["ID"],
                        ),
                ],
                19 => [
                    'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME23'),
                    'SORT' => '314',
                    'CODE' => '',
                    'DETAIL_PICTURE' => CFile::MakeFileArray(__DIR__ . '/images/proj.webp'),
                    'DETAIL_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_DETAIL_TEXT23'),
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLSECTIONS_CHILDREN_NAME30')],
                    'PROPERTY_VALUES' =>
                        array(
                            $props[$iblocks["ipr_positions"]]["LEVEL"]["ID"] => $propsEnums[$iblocks["ipr_positions"]]["LEVEL"]["PL3"]["ID"],
                        ),
                ],
                20 => [
                    'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME24'),
                    'SORT' => '313',
                    'CODE' => '',
                    'DETAIL_PICTURE' => CFile::MakeFileArray(__DIR__ . '/images/proj.webp'),
                    'DETAIL_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_DETAIL_TEXT24'),
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLSECTIONS_CHILDREN_NAME30')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_positions"]]["LEVEL"]["ID"] => $propsEnums[$iblocks["ipr_positions"]]["LEVEL"]["PL4"]["ID"],
                        ],
                ],
                21 => [
                    'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME25'),
                    'SORT' => '312',
                    'CODE' => '',
                    'DETAIL_PICTURE' => CFile::MakeFileArray(__DIR__ . '/images/proj.webp'),
                    'DETAIL_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_DETAIL_TEXT25'),
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLSECTIONS_CHILDREN_NAME30')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_positions"]]["LEVEL"]["ID"] => $propsEnums[$iblocks["ipr_positions"]]["LEVEL"]["PL5"]["ID"],
                        ],
                ],
                22 => [
                    'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME12_1'),
                    'SORT' => '311',
                    'CODE' => '',
                    'DETAIL_PICTURE' => CFile::MakeFileArray(__DIR__ . '/images/proj_head.webp'),
                    'DETAIL_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_DETAIL_TEXT12_1'),
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLSECTIONS_CHILDREN_NAME30')],
                    'PROPERTY_VALUES' =>
                        [
                            $props[$iblocks["ipr_positions"]]["LEVEL"]["ID"] => $propsEnums[$iblocks["ipr_positions"]]["LEVEL"]["PL6"]["ID"],
                        ],
                ],
                23 => [
                    'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME27'),
                    'SORT' => '510',
                    'CODE' => '',
                    'DETAIL_PICTURE' => CFile::MakeFileArray(__DIR__ . '/images/account.webp'),
                    'DETAIL_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_DETAIL_TEXT27'),
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLSECTIONS_NAME6')],
                    'PROPERTY_VALUES' =>
                        array(
                            $props[$iblocks["ipr_positions"]]["LEVEL"]["ID"] => $propsEnums[$iblocks["ipr_positions"]]["LEVEL"]["PL3"]["ID"],
                        ),
                ],
                24 => [
                    'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME28'),
                    'SORT' => '520',
                    'CODE' => '',
                    'DETAIL_PICTURE' => CFile::MakeFileArray(__DIR__ . '/images/account.webp'),
                    'DETAIL_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_DETAIL_TEXT28'),
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLSECTIONS_NAME6')],
                    'PROPERTY_VALUES' =>
                        array(
                            $props[$iblocks["ipr_positions"]]["LEVEL"]["ID"] => $propsEnums[$iblocks["ipr_positions"]]["LEVEL"]["PL4"]["ID"],
                        ),
                ],
                25 => [
                    'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME29'),
                    'SORT' => '530',
                    'CODE' => '',
                    'DETAIL_PICTURE' => CFile::MakeFileArray(__DIR__ . '/images/account.webp'),
                    'DETAIL_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_DETAIL_TEXT29'),
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLSECTIONS_NAME6')],
                    'PROPERTY_VALUES' =>
                        array(
                            $props[$iblocks["ipr_positions"]]["LEVEL"]["ID"] => $propsEnums[$iblocks["ipr_positions"]]["LEVEL"]["PL5"]["ID"],
                        ),
                ],
                26 => [
                    'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME30'),
                    'SORT' => '600',
                    'CODE' => '',
                    'DETAIL_PICTURE' => CFile::MakeFileArray(__DIR__ . '/images/account_head.webp'),
                    'DETAIL_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_DETAIL_TEXT30'),
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLSECTIONS_NAME6')],
                    'PROPERTY_VALUES' =>
                        array(
                            $props[$iblocks["ipr_positions"]]["LEVEL"]["ID"] => $propsEnums[$iblocks["ipr_positions"]]["LEVEL"]["PL6"]["ID"],
                        ),
                ],
                27 => [
                    'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME31'),
                    'SORT' => '800',
                    'CODE' => '',
                    'DETAIL_PICTURE' => CFile::MakeFileArray(__DIR__ . '/images/account_dir.jpg'),
                    'DETAIL_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_DETAIL_TEXT31'),
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLSECTIONS_NAME6')],
                    'PROPERTY_VALUES' =>
                        array(
                            $props[$iblocks["ipr_positions"]]["LEVEL"]["ID"] => $propsEnums[$iblocks["ipr_positions"]]["LEVEL"]["PL8"]["ID"],
                        ),
                ],
                28 => [
                    'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME32'),
                    'SORT' => '1000',
                    'CODE' => '',
                    'DETAIL_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_DETAIL_TEXT32'),
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLSECTIONS_NAME5')],
                    'PROPERTY_VALUES' =>
                        array(
                            $props[$iblocks["ipr_positions"]]["LEVEL"]["ID"] => $propsEnums[$iblocks["ipr_positions"]]["LEVEL"]["PL9"]["ID"],
                        ),
                ],
                29 => [
                    'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME33'),
                    'SORT' => '400',
                    'CODE' => '',
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLSECTIONS_NAME5')],
                    'PROPERTY_VALUES' =>
                        array(
                            $props[$iblocks["ipr_positions"]]["LEVEL"]["ID"] => $propsEnums[$iblocks["ipr_positions"]]["LEVEL"]["PL1"]["ID"],
                        ),
                ],
                30 => [
                    'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME34'),
                    'SORT' => '410',
                    'CODE' => '',
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLSECTIONS_NAME5')],
                    'PROPERTY_VALUES' =>
                        array(
                            $props[$iblocks["ipr_positions"]]["LEVEL"]["ID"] => $propsEnums[$iblocks["ipr_positions"]]["LEVEL"]["PL4"]["ID"],
                        ),
                ],
                31 => [
                    'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME35'),
                    'SORT' => '420',
                    'CODE' => '',
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLSECTIONS_NAME5')],
                    'PROPERTY_VALUES' =>
                        array(
                            $props[$iblocks["ipr_positions"]]["LEVEL"]["ID"] => $propsEnums[$iblocks["ipr_positions"]]["LEVEL"]["PL5"]["ID"],
                        ),
                ],
                32 => [
                    'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME36'),
                    'SORT' => '430',
                    'CODE' => '',
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLSECTIONS_NAME5')],
                    'PROPERTY_VALUES' =>
                        array(
                            $props[$iblocks["ipr_positions"]]["LEVEL"]["ID"] => $propsEnums[$iblocks["ipr_positions"]]["LEVEL"]["PL5"]["ID"],
                        ),
                ],
                33 => [
                    'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME37'),
                    'SORT' => '440',
                    'CODE' => '',
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLSECTIONS_NAME5')],
                    'PROPERTY_VALUES' =>
                        array(
                            $props[$iblocks["ipr_positions"]]["LEVEL"]["ID"] => $propsEnums[$iblocks["ipr_positions"]]["LEVEL"]["PL8"]["ID"],
                        ),
                ],
                34 => [
                    'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME38'),
                    'SORT' => '337',
                    'CODE' => '',
                    'DETAIL_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_DETAIL_TEXT38'),
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLSECTIONS_CHILDREN_NAME28')],
                    'PROPERTY_VALUES' =>
                        array(
                            $props[$iblocks["ipr_positions"]]["LEVEL"]["ID"] => $propsEnums[$iblocks["ipr_positions"]]["LEVEL"]["PL1"]["ID"],
                        ),
                ],
                35 => [
                    'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME39'),
                    'SORT' => '336',
                    'CODE' => '',
                    'DETAIL_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_DETAIL_TEXT39'),
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLSECTIONS_CHILDREN_NAME28')],
                    'PROPERTY_VALUES' =>
                        array(
                            $props[$iblocks["ipr_positions"]]["LEVEL"]["ID"] => $propsEnums[$iblocks["ipr_positions"]]["LEVEL"]["PL2"]["ID"],
                        ),
                ],
                36 => [
                    'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME40'),
                    'SORT' => '335',
                    'CODE' => '',
                    'DETAIL_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_DETAIL_TEXT40'),
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLSECTIONS_CHILDREN_NAME28')],
                    'PROPERTY_VALUES' =>
                        array(
                            $props[$iblocks["ipr_positions"]]["LEVEL"]["ID"] => $propsEnums[$iblocks["ipr_positions"]]["LEVEL"]["PL3"]["ID"],
                        ),
                ],
                37 => [
                    'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME41'),
                    'SORT' => '334',
                    'CODE' => '',
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLSECTIONS_CHILDREN_NAME28')],
                    'PROPERTY_VALUES' =>
                        array(
                            $props[$iblocks["ipr_positions"]]["LEVEL"]["ID"] => $propsEnums[$iblocks["ipr_positions"]]["LEVEL"]["PL2"]["ID"],
                        ),
                ],
                38 => [
                    'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME42'),
                    'SORT' => '333',
                    'CODE' => '',
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLSECTIONS_CHILDREN_NAME28')],
                    'PROPERTY_VALUES' =>
                        array(
                            $props[$iblocks["ipr_positions"]]["LEVEL"]["ID"] => $propsEnums[$iblocks["ipr_positions"]]["LEVEL"]["PL3"]["ID"],
                        ),
                ],
                39 => [
                    'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME43'),
                    'SORT' => '332',
                    'CODE' => '',
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLSECTIONS_CHILDREN_NAME28')],
                    'PROPERTY_VALUES' =>
                        array(
                            $props[$iblocks["ipr_positions"]]["LEVEL"]["ID"] => $propsEnums[$iblocks["ipr_positions"]]["LEVEL"]["PL4"]["ID"],
                        ),
                ],
                40 => [
                    'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME44'),
                    'SORT' => '331',
                    'CODE' => '',
                    'DETAIL_TEXT' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_DETAIL_TEXT44'),
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLSECTIONS_CHILDREN_NAME28')],
                    'PROPERTY_VALUES' =>
                        array(
                            $props[$iblocks["ipr_positions"]]["LEVEL"]["ID"] => $propsEnums[$iblocks["ipr_positions"]]["LEVEL"]["PL5"]["ID"],
                        ),
                ],
                41 => [
                    'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME45'),
                    'SORT' => '470',
                    'CODE' => '',
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLSECTIONS_NAME8')],
                    'PROPERTY_VALUES' =>
                        array(
                            $props[$iblocks["ipr_positions"]]["LEVEL"]["ID"] => $propsEnums[$iblocks["ipr_positions"]]["LEVEL"]["PL1"]["ID"],
                        ),
                ],
                42 => [
                    'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME46'),
                    'SORT' => '450',
                    'CODE' => '',
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLSECTIONS_NAME8')],
                    'PROPERTY_VALUES' =>
                        array(
                            $props[$iblocks["ipr_positions"]]["LEVEL"]["ID"] => $propsEnums[$iblocks["ipr_positions"]]["LEVEL"]["PL8"]["ID"],
                        ),
                ],
                43 => [
                    'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME47'),
                    'SORT' => '460',
                    'CODE' => '',
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLSECTIONS_NAME8')],
                    'PROPERTY_VALUES' =>
                        array(
                            $props[$iblocks["ipr_positions"]]["LEVEL"]["ID"] => $propsEnums[$iblocks["ipr_positions"]]["LEVEL"]["PL5"]["ID"],
                        ),
                ],
                44 => [
                    'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME23_1'),
                    'SORT' => '500',
                    'CODE' => '',
                    'DETAIL_TEXT' => "",
                    'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLSECTIONS_CHILDREN_NAME30')],
                    'PROPERTY_VALUES' =>
                        array(
                            $props[$iblocks["ipr_positions"]]["LEVEL"]["ID"] => $propsEnums[$iblocks["ipr_positions"]]["LEVEL"]["PL3"]["ID"],
                        ),
                ],
            ],
            'ipr_rmactions' => [],
            'ipr_events' => [
                0 =>
                    array(
                        'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_EVENT_NAME0'),
                        'SORT' => '10',
                        'CODE' => '',
                        'DETAIL_TEXT' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_EVENT__DESCR0"),
                        'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLSECTIONS_NAME10')],
                        'PROPERTY_VALUES' =>
                            array(
                                "HOST" => 1,
                            ),
                    ),
                1 =>
                    array(
                        'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_EVENT_NAME1'),
                        'SORT' => '11',
                        'CODE' => '',
                        'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLSECTIONS_NAME10')],
                        'PROPERTY_VALUES' =>
                            array(
                                "HOST" => 1,
                            ),
                    ),
                2 =>
                    array(
                        'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_EVENT_NAME2'),
                        'SORT' => '12',
                        'CODE' => '',
                        'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLSECTIONS_NAME10')],
                        'PROPERTY_VALUES' =>
                            array(
                                "HOST" => 1,
                            ),
                    ),
                3 =>
                    array(
                        'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_EVENT_NAME3'),
                        'SORT' => '13',
                        'CODE' => '',
                        'IBLOCK_SECTION_ID' => $sections[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLSECTIONS_NAME10')],
                        'PROPERTY_VALUES' =>
                            array(
                                "HOST" => 1,
                            ),
                    ),
            ],
        ];
    }

    foreach ($iblockElements as $iblockCode => $iblockElement) {
        if (!in_array($iblockCode, ALREADY_INSTALLED_IBLOCKS)) {
            //установка мероприятий
            if ($iblockCode === 'ipr_rmactions') {
                for ($i = 0; $i <= 123; $i++) {
                    $element = [
                        'IBLOCK_ID' => $iblocks[$iblockCode],
                        'NAME' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME" . $i),
                        'PREVIEW_TEXT' => Loc::getMessage("ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_DESCRIPTION" . $i),
                        'SORT' => 500
                    ];
                    $el = new CIBlockElement;
                    $elementId = $el->Add($element);
                    if (!$elementId) {
                    }
                }
            }
            foreach ($iblockElement as $element) {
                $element['IBLOCK_ID'] = $iblocks[$iblockCode];
                $el = new CIBlockElement;
                $el->Add($element);
            }
        }
    }
}

function updateElements()
{
    $iblocks = [];
    $dbIblocks = \CIBlock::GetList(["SORT" => "ASC"], ['TYPE' => DEMO_IBLOCK_TYPE_ID]);
    while ($iblock = $dbIblocks->fetch()) {
        $iblocks[$iblock['CODE']] = $iblock['ID'];
    }

    $props = [];
    $properties = CIBlockProperty::GetList([], []);
    $propsEnums = [];
    while ($propFields = $properties->GetNext()) {
        if (in_array($propFields['IBLOCK_ID'], array_values($iblocks))) {
            $props[$propFields['IBLOCK_ID']][$propFields['CODE']] = $propFields;

            if ($propFields['PROPERTY_TYPE'] === 'L') {
                $dbEnumList = CIBlockProperty::GetPropertyEnum($propFields['CODE'], array('SORT' => 'ASC', 'XML_ID' => 'ASC'), ['IBLOCK_ID' => $propFields['IBLOCK_ID']]);
                while ($arRes = $dbEnumList->GetNext()) {
                    $propsEnums[$propFields['IBLOCK_ID']][$propFields['CODE']][$arRes['XML_ID']] = $arRes;
                }
            }
        }
    }

    $competentiesElements = [];
    $arFilter = ['IBLOCK_ID' => $iblocks['ipr_competenties']];
    $arSelect = ['ID', 'NAME'];
    $res = \CIBlockElement::GetList([], $arFilter, false, false, $arSelect);
    while ($arFields = $res->fetch()) {
        $competentiesElements[$arFields['NAME']] = $arFields;
    }

    $positionsElements = [];
    $arFilter = ['IBLOCK_ID' => $iblocks['ipr_positions']];
    $arSelect = ['ID', 'NAME'];
    $res = \CIBlockElement::GetList([], $arFilter, false, false, $arSelect);
    while ($arFields = $res->fetch()) {
        $positionsElements[$arFields['NAME']] = $arFields;
    }

    $rmactionsElements = [];
    $arFilter = ['IBLOCK_ID' => $iblocks['ipr_rmactions']];
    $arSelect = ['ID', 'NAME'];
    $res = \CIBlockElement::GetList([], $arFilter, false, false, $arSelect);
    while ($arFields = $res->fetch()) {
        $rmactionsElements[$arFields['NAME']] = $arFields;
    }

    $eventsElements = [];
    $arFilter = ['IBLOCK_ID' => $iblocks['ipr_events']];
    $arSelect = ['ID', 'NAME'];
    $res = \CIBlockElement::GetList([], $arFilter, false, false, $arSelect);
    while ($arFields = $res->fetch()) {
        $eventsElements[$arFields['NAME']] = $arFields;
    }


    $iblockElements = [
        'ipr_positions' => [
            $positionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME35')]["ID"] => [
                $props[$iblocks["ipr_positions"]]["LEVELUP"]["ID"] => [
                    $positionsElements[Loc::getMessage(
                        'ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME37'
                    )]["ID"]
                ],
            ],
            $positionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME32')]["ID"] => [
                $props[$iblocks["ipr_positions"]]["COMP_REQ"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME0')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME48')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME2')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME3')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME4')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME5')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME1')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME34')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME36')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME38')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME47')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME68')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME39')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME40')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME41')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME42')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME49')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME50')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME7')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME11')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME12')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME13')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME14')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME15')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME16')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME17')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME9')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME10')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME20')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME21')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME23')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME24')]["ID"],
                ],
            ],
            $positionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME27')]["ID"] => [
                $props[$iblocks["ipr_positions"]]["LEVELUP"]["ID"] => [
                    $positionsElements[Loc::getMessage(
                        'ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME28'
                    )]["ID"]
                ],
                $props[$iblocks["ipr_positions"]]["COMP_REQ"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME0')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME3')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME4')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME5')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME1')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME44')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME45')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME46')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME47')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME48')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME49')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME51')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME52')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME53')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME50')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME54')]["ID"],
                ],
            ],
            $positionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME28')]["ID"] => [
                $props[$iblocks["ipr_positions"]]["LEVELUP"]["ID"] => [
                    $positionsElements[Loc::getMessage(
                        'ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME29'
                    )]["ID"]
                ],
                $props[$iblocks["ipr_positions"]]["COMP_REQ"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME0')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME3')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME4')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME5')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME1')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME44')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME45')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME46')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME47')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME48')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME49')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME51')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME52')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME53')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME50')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME54')]["ID"],
                ],
            ],
            $positionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME29')]["ID"] => [
                $props[$iblocks["ipr_positions"]]["LEVELUP"]["ID"] => [
                    $positionsElements[Loc::getMessage(
                        'ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME30'
                    )]["ID"]
                ],
                $props[$iblocks["ipr_positions"]]["COMP_REQ"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME0')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME3')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME4')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME5')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME1')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME44')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME45')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME46')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME47')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME48')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME49')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME51')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME52')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME53')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME50')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME54')]["ID"],
                ],
            ],
            $positionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME30')]["ID"] => [
                $props[$iblocks["ipr_positions"]]["LEVELUP"]["ID"] => [
                    $positionsElements[Loc::getMessage(
                        'ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME31'
                    )]["ID"]
                ],
                $props[$iblocks["ipr_positions"]]["COMP_REQ"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME0')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME2')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME3')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME4')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME5')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME1')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME44')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME45')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME46')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME47')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME48')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME49')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME51')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME52')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME53')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME50')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME54')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME7')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME12')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME13')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME14')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME23')]["ID"],
                ],
            ],
            $positionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME31')]["ID"] => [
                $props[$iblocks["ipr_positions"]]["LEVELUP"]["ID"] => [
                    $positionsElements[Loc::getMessage(
                        'ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME32'
                    )]["ID"]
                ],
                $props[$iblocks["ipr_positions"]]["COMP_REQ"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME0')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME2')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME3')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME4')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME5')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME1')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME44')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME45')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME46')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME47')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME48')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME49')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME51')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME52')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME53')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME50')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME54')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME7')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME12')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME13')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME14')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME23')]["ID"],
                ],
            ],
            $positionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME0')]["ID"] => [
                $props[$iblocks["ipr_positions"]]["LEVELUP"]["ID"] => [
                    $positionsElements[Loc::getMessage(
                        'ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME32'
                    )]["ID"]
                ],
                $props[$iblocks["ipr_positions"]]["COMP_REQ"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME0')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME2')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME3')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME4')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME5')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME1')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME34')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME36')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME38')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME47')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME68')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME39')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME40')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME41')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME42')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME7')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME11')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME12')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME13')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME14')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME15')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME16')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME17')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME9')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME10')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME20')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME21')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME23')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME24')]['ID'],
                ],
            ],
            $positionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME25')]["ID"] => [
                $props[$iblocks["ipr_positions"]]["LEVELUP"]["ID"] => [
                    $positionsElements[Loc::getMessage(
                        'ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME12_1'
                    )]["ID"]
                ],
                $props[$iblocks["ipr_positions"]]["COMP_REQ"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME0')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME1')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME34')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME36')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME38')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME47')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME68')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME39')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME40')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME41')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME42')]['ID'],
                ],
                $props[$iblocks["ipr_positions"]]["COMP_RECOM"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME2')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME3')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME4')]["ID"],
                ],
            ],
            $positionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME24')]["ID"] => [
                $props[$iblocks["ipr_positions"]]["LEVELUP"]["ID"] => [
                    $positionsElements[Loc::getMessage(
                        'ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME25'
                    )]["ID"]
                ],
                $props[$iblocks["ipr_positions"]]["COMP_REQ"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME0')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME1')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME34')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME36')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME38')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME47')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME68')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME39')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME40')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME41')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME42')]['ID'],
                ],
                $props[$iblocks["ipr_positions"]]["COMP_RECOM"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME2')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME4')]["ID"],
                ],
            ],
            $positionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME23')]["ID"] => [
                $props[$iblocks["ipr_positions"]]["LEVELUP"]["ID"] => [
                    $positionsElements[Loc::getMessage(
                        'ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME24'
                    )]["ID"]
                ],
                $props[$iblocks["ipr_positions"]]["COMP_REQ"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME0')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME1')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME34')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME36')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME38')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME47')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME68')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME39')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME40')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME41')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME42')]['ID'],
                ],
                $props[$iblocks["ipr_positions"]]["COMP_RECOM"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME2')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME3')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME4')]["ID"],
                ],
                $props[$iblocks["ipr_positions"]]["LEVELUP_HOR"]["ID"] => [
                    $positionsElements[Loc::getMessage(
                        'ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME39'
                    )]["ID"],
                    $positionsElements[Loc::getMessage(
                        'ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME51'
                    )]["ID"],
                    $positionsElements[Loc::getMessage(
                        'ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME59'
                    )]["ID"],
                ],
            ],
            $positionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME23_1')]["ID"] => [
                $props[$iblocks["ipr_positions"]]["LEVELUP"]["ID"] => [
                    $positionsElements[Loc::getMessage(
                        'ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME23'
                    )]["ID"]
                ],
            ],
            $positionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME12_1')]["ID"] => [
                $props[$iblocks["ipr_positions"]]["LEVELUP"]["ID"] => [
                    $positionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME0')]["ID"]
                ],
                $props[$iblocks["ipr_positions"]]["COMP_REQ"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME0')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME2')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME3')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME4')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME5')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME1')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME44')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME36')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME38')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME47')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME46')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME39')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME40')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME41')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME42')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME7')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME12')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME13')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME16')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME23')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME34')]['ID'],
                ],
            ],
            $positionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME26_1')]["ID"] => [
                $props[$iblocks["ipr_positions"]]["LEVELUP"]["ID"] => [
                    $positionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME0')]["ID"]
                ],
                $props[$iblocks["ipr_positions"]]["COMP_RECOM"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME0')]['ID'],
                ],
                $props[$iblocks["ipr_positions"]]["COMP_REQ"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME2')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME4')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME1')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME7')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME12')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME13')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME9')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME65')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME66')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME67')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME68')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME69')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME70')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME71')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME72')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME73')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME74')]['ID'],
                ],
            ],
            $positionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME8')]["ID"] => [
                $props[$iblocks["ipr_positions"]]["LEVELUP"]["ID"] => [
                    $positionsElements[Loc::getMessage(
                        'ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME26_1'
                    )]["ID"]
                ],
                $props[$iblocks["ipr_positions"]]["COMP_RECOM"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME0')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME1')]['ID'],
                ],
                $props[$iblocks["ipr_positions"]]["COMP_REQ"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME2')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME4')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME7')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME12')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME13')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME9')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME65')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME66')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME67')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME68')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME69')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME70')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME71')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME72')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME73')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME74')]['ID'],
                ],
            ],
            $positionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME7')]["ID"] => [
                $props[$iblocks["ipr_positions"]]["LEVELUP"]["ID"] => [
                    $positionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME8')]["ID"]
                ],
                $props[$iblocks["ipr_positions"]]["COMP_REQ"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME65')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME66')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME69')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME70')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME71')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME72')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME73')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME74')]['ID'],
                ],
                $props[$iblocks["ipr_positions"]]["COMP_RECOM"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME0')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME67')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME68')]['ID'],
                ],
            ],
            $positionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME6')]["ID"] => [
                $props[$iblocks["ipr_positions"]]["LEVELUP"]["ID"] => [
                    $positionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME7')]["ID"]
                ],
                $props[$iblocks["ipr_positions"]]["COMP_REQ"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME65')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME66')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME69')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME70')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME71')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME72')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME73')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME74')]['ID'],
                ],
                $props[$iblocks["ipr_positions"]]["COMP_RECOM"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME0')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME67')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME68')]['ID'],
                ],
            ],
            $positionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME4')]["ID"] => [
                $props[$iblocks["ipr_positions"]]["LEVELUP"]["ID"] => [
                    $positionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME6')]["ID"]
                ],
                $props[$iblocks["ipr_positions"]]["COMP_REQ"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME65')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME66')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME69')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME70')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME71')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME72')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME73')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME74')]['ID'],
                ],
                $props[$iblocks["ipr_positions"]]["COMP_RECOM"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME0')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME67')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME68')]['ID'],
                ],
            ],
            $positionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME44')]["ID"] => [
                $props[$iblocks["ipr_positions"]]["LEVELUP"]["ID"] => [
                    $positionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME0')]["ID"]
                ],
                $props[$iblocks["ipr_positions"]]["COMP_REQ"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME0')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME2')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME3')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME4')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME1')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME5')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME75')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME76')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME77')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME78')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME79')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME80')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME81')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME82')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME83')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME84')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME7')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME12')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME13')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME14')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME23')]['ID'],
                ]
            ],
            $positionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME43')]["ID"] => [
                $props[$iblocks["ipr_positions"]]["LEVELUP"]["ID"] => [
                    $positionsElements[Loc::getMessage(
                        'ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME44'
                    )]["ID"]
                ],
            ],
            $positionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME42')]["ID"] => [
                $props[$iblocks["ipr_positions"]]["LEVELUP"]["ID"] => [
                    $positionsElements[Loc::getMessage(
                        'ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME43'
                    )]["ID"]
                ],
            ],
            $positionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME41')]["ID"] => [
                $props[$iblocks["ipr_positions"]]["LEVELUP"]["ID"] => [
                    $positionsElements[Loc::getMessage(
                        'ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME42'
                    )]["ID"]
                ],
            ],
            $positionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME40')]["ID"] => [
                $props[$iblocks["ipr_positions"]]["LEVELUP"]["ID"] => [
                    $positionsElements[Loc::getMessage(
                        'ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME44'
                    )]["ID"]
                ],
                $props[$iblocks["ipr_positions"]]["COMP_REQ"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME0')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME2')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME3')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME75')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME76')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME77')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME78')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME79')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME80')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME81')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME82')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME83')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME84')]['ID'],
                ],
            ],
            $positionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME39')]["ID"] => [
                $props[$iblocks["ipr_positions"]]["LEVELUP"]["ID"] => [
                    $positionsElements[Loc::getMessage(
                        'ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME40'
                    )]["ID"]
                ],
                $props[$iblocks["ipr_positions"]]["COMP_REQ"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME0')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME2')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME3')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME75')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME76')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME77')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME78')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME79')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME80')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME81')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME82')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME83')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME84')]['ID'],
                ],
            ],
            $positionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME38')]["ID"] => [
                $props[$iblocks["ipr_positions"]]["LEVELUP"]["ID"] => [
                    $positionsElements[Loc::getMessage(
                        'ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME39'
                    )]["ID"]
                ],
                $props[$iblocks["ipr_positions"]]["COMP_REQ"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME0')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME2')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME3')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME75')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME76')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME77')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME78')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME79')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME80')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME81')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME82')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME83')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME84')]['ID'],
                ],

            ],
            $positionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME49')]["ID"] => [
                $props[$iblocks["ipr_positions"]]["LEVELUP"]["ID"] => [
                    $positionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME0')]["ID"]
                ],
                $props[$iblocks["ipr_positions"]]["COMP_REQ"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME0')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME2')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME3')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME4')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME5')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME1')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME55')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME56')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME57')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME58')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME59')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME60')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME61')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME62')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME63')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME64')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME7')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME12')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME13')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME14')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME23')]['ID'],
                ],
            ],
            $positionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME50')]["ID"] => [
                $props[$iblocks["ipr_positions"]]["LEVELUP"]["ID"] => [
                    $positionsElements[Loc::getMessage(
                        'ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME49'
                    )]["ID"]
                ],
                $props[$iblocks["ipr_positions"]]["COMP_REQ"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME0')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME2')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME3')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME55')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME56')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME57')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME58')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME59')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME60')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME61')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME62')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME63')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME64')]['ID'],
                ],
            ],
            $positionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME51')]["ID"] => [
                $props[$iblocks["ipr_positions"]]["LEVELUP"]["ID"] => [
                    $positionsElements[Loc::getMessage(
                        'ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME50'
                    )]["ID"]
                ],
                $props[$iblocks["ipr_positions"]]["COMP_REQ"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME0')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME2')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME3')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME55')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME56')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME57')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME58')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME59')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME60')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME61')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME62')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME63')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME64')]['ID'],
                ],

            ],
            $positionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME52')]["ID"] => [
                $props[$iblocks["ipr_positions"]]["LEVELUP"]["ID"] => [
                    $positionsElements[Loc::getMessage(
                        'ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME51'
                    )]["ID"]
                ],
                $props[$iblocks["ipr_positions"]]["COMP_REQ"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME0')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME2')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME3')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME55')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME56')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME57')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME58')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME59')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME60')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME61')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME62')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME63')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME64')]['ID'],
                ],

            ],
            $positionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME53')]["ID"] => [
                $props[$iblocks["ipr_positions"]]["LEVELUP"]["ID"] => [
                    $positionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME0')]["ID"]
                ],
                $props[$iblocks["ipr_positions"]]["COMP_REQ"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME0')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME2')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME3')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME4')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME5')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME1')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME85')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME86')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME87')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME88')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME89')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME90')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME91')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME92')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME93')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME94')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME7')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME12')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME13')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME14')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME23')]['ID'],
                ],
            ],
            $positionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME54')]["ID"] => [
                $props[$iblocks["ipr_positions"]]["LEVELUP"]["ID"] => [
                    $positionsElements[Loc::getMessage(
                        'ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME53'
                    )]["ID"]
                ],
                $props[$iblocks["ipr_positions"]]["COMP_REQ"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME0')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME3')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME3')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME85')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME86')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME87')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME88')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME89')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME90')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME91')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME92')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME93')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME94')]['ID'],
                ],
            ],
            $positionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME55')]["ID"] => [
                $props[$iblocks["ipr_positions"]]["LEVELUP"]["ID"] => [
                    $positionsElements[Loc::getMessage(
                        'ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME56'
                    )]["ID"]
                ],
                $props[$iblocks["ipr_positions"]]["COMP_REQ"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME0')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME3')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME85')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME86')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME87')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME88')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME89')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME90')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME91')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME92')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME93')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME94')]['ID'],
                ],
                $props[$iblocks["ipr_positions"]]["COMP_RECOM"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME91')]['ID'],
                ],

            ],
            $positionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME56')]["ID"] => [
                $props[$iblocks["ipr_positions"]]["LEVELUP"]["ID"] => [
                    $positionsElements[Loc::getMessage(
                        'ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME54'
                    )]["ID"]
                ],
                $props[$iblocks["ipr_positions"]]["COMP_RECOM"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME91')]['ID'],
                ],
                $props[$iblocks["ipr_positions"]]["COMP_REQ"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME0')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME3')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME85')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME86')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME87')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME88')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME89')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME90')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME91')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME92')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME93')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME94')]['ID'],
                ],

            ],
            $positionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME57')]["ID"] => [
                $props[$iblocks["ipr_positions"]]["LEVELUP"]["ID"] => [
                    $positionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME0')]["ID"]
                ],
                $props[$iblocks["ipr_positions"]]["COMP_REQ"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME0')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME2')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME3')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME4')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME5')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME1')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME7')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME12')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME13')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME14')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME23')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME75')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME76')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME77')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME78')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME79')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME80')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME81')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME82')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME83')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME84')]['ID'],

                ],
            ],
            $positionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME58')]["ID"] => [
                $props[$iblocks["ipr_positions"]]["LEVELUP"]["ID"] => [
                    $positionsElements[Loc::getMessage(
                        'ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME57'
                    )]["ID"]
                ],
                $props[$iblocks["ipr_positions"]]["COMP_REQ"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME0')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME2')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME3')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME7')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME75')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME76')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME77')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME78')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME79')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME80')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME81')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME82')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME83')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME84')]['ID'],
                ],
            ],
            $positionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME59')]["ID"] => [
                $props[$iblocks["ipr_positions"]]["LEVELUP"]["ID"] => [
                    $positionsElements[Loc::getMessage(
                        'ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME11'
                    )]["ID"]
                ],
                $props[$iblocks["ipr_positions"]]["COMP_REQ"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME0')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME2')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME3')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME7')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME75')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME76')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME77')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME78')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME79')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME80')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME81')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME82')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME83')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME84')]['ID'],
                ],

            ],
            $positionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME60')]["ID"] => [
                $props[$iblocks["ipr_positions"]]["LEVELUP"]["ID"] => [
                    $positionsElements[Loc::getMessage(
                        'ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME59'
                    )]["ID"]
                ],
                $props[$iblocks["ipr_positions"]]["COMP_REQ"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME0')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME2')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME3')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME7')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME75')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME76')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME77')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME78')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME79')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME80')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME81')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME82')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME83')]['ID'],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME84')]['ID'],
                ],
            ],
            $positionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME47')]["ID"] => [
                $props[$iblocks["ipr_positions"]]["LEVELUP"]["ID"] => [
                    $positionsElements[Loc::getMessage(
                        'ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME46'
                    )]["ID"]
                ],
            ],
            $positionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME45')]["ID"] => [
                $props[$iblocks["ipr_positions"]]["LEVELUP"]["ID"] => [
                    $positionsElements[Loc::getMessage(
                        'ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME47'
                    )]["ID"]
                ],
            ],
        ],
        'ipr_rmactions' => [
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME0')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME1')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME1')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME37')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME2')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME38')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME3')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME38')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME4')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME37')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME5')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME35')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME6')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME0')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME7')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME37')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME8')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME37')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME9')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME38')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME10')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME39')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME11')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME38')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME12')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME37')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME13')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME29')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME14')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME37')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME15')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME39')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME16')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME36')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME17')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME5')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME18')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME5')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME19')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME2')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME20')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME2')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME21')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["RECOMMENDED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME2')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME22')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME1')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME23')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME39')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME24')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME37')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME25')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME39')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME26')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME38')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME27')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => []
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME28')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME1')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME29')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME37')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME30')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME39')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME31')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME3')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME32')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME34')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME33')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME33')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME34')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME31')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME35')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME31')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME36')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME31')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME37')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME34')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME38')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME34')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME39')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME3')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME40')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME34')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME41')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME39')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME42')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME31')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME30')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME43')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME32')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME44')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME31')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME45')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME28')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME46')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME28')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME47')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME31')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME30')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME48')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME26')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME49')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME30')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME50')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME28')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME51')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME28')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME52')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME28')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME53')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME29')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME54')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME30')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME55')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME26')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME56')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME30')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME57')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME26')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME58')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME29')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME59')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME27')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME60')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME32')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME61')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME4')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME62')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME35')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME63')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME38')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME64')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME48')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME65')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME37')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME66')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME40')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME67')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME40')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME68')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME40')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME69')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME35')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME70')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME42')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME71')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME42')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME72')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME42')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME73')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME42')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME74')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME42')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME32')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME75')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME42')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME32')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME76')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME42')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME32')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME77')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME42')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME78')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME42')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME79')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME42')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME80')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME42')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME32')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME81')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME42')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME32')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME82')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME42')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME32')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME83')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME35')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME84')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME35')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME85')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME35')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME86')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME35')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME87')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME34')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME88')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME35')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME89')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME34')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME90')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME37')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME91')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME40')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME92')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME40')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME93')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME34')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME94')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME3')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME95')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME35')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME96')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME1')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME97')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME37')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME98')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME40')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME116')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME4')]["ID"],
                ],
                $props[$iblocks["ipr_rmactions"]]["RECOMMENDED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME48')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME34')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME7')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME74')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME82')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME92')]["ID"],
                ]
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME106')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME3')]["ID"],
                ],
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME118')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME2')]["ID"],
                ],
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME105')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME40')]["ID"],
                ],
            ],

            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME120')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME40')]["ID"],
                ],
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME110')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME47')]["ID"],
                ],
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME121')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME47')]["ID"],
                ],
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME114')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME38')]["ID"],
                ],
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME100')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME40')]["ID"],
                ],
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME102')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME40')]["ID"],
                ],
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME108')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME34')]["ID"],
                ],
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME115')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME37')]["ID"],
                ],
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME113')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME37')]["ID"],
                ],
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME117')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME37')]["ID"],
                ],
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME123')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME37')]["ID"],
                ],
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME112')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME37')]["ID"],
                ],
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME122')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME39')]["ID"],
                ],
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME111')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME39')]["ID"],
                ],
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME103')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME39')]["ID"],
                ],
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME119')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME39')]["ID"],
                ],
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME101')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME40')]["ID"],
                ],
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME109')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME40')]["ID"],
                ],
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME104')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME40')]["ID"],
                ],
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME107')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME40')]["ID"],
                ],
            ],
            $rmactionsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_RMACTIONS_NAME99')]["ID"] => [
                $props[$iblocks["ipr_rmactions"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME40')]["ID"],
                ],
            ],
        ],
        'ipr_events' => [
            $eventsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_EVENT_NAME1')]["ID"] => [
                $props[$iblocks["ipr_events"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME26')]["ID"],
                ],
            ],
            $eventsElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_EVENT_NAME3')]["ID"] => [
                $props[$iblocks["ipr_events"]]["REQUIRED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME32')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME42')]["ID"],
                ],
                $props[$iblocks["ipr_events"]]["RECOMMENDED"]["ID"] => [
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME44')]["ID"],
                    $competentiesElements[Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME39')]["ID"],
                ]
            ],
        ]
    ];
    foreach ($iblockElements as $iblockCode => $iblockElement) {
        if (!in_array($iblockCode, ALREADY_INSTALLED_IBLOCKS)) {
            foreach ($iblockElement as $elementId => $props) {
                \CIBlockElement::SetPropertyValuesEx($elementId, $iblocks[$iblockCode], $props);
            }
        }
    }
}

function installGroups()
{
    $userGroups = [
        [
            "ACTIVE" => "Y",
            "NAME" => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLGROUPS_NAME1'),
            "STRING_ID" => "BOOKS_MODERATE"
        ],
        [
            "ACTIVE" => "Y",
            "NAME" => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLGROUPS_NAME2'),
            "STRING_ID" => "EVENTS_MODERATE"
        ],
        [
            "ACTIVE" => "Y",
            "NAME" => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLGROUPS_NAME3'),
            "STRING_ID" => "ITHIVE_TRAINING_REPORTS"
        ],
        [
            "ACTIVE" => "Y",
            "NAME" => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLGROUPS_NAME4'),
            "STRING_ID" => "ITHIVE_SET_COURSE"
        ],
        [
            "ACTIVE" => "Y",
            "NAME" => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLGROUPS_NAME5'),
            "STRING_ID" => "COURSE_AUTHOR"
        ]
    ];

    foreach ($userGroups as $userGroup) {
        $rsGroups = \CGroup::GetList($by = "c_sort", $order = "asc", ["STRING_ID" => $userGroup['STRING_ID']]);
        if (!$arGroup = $rsGroups->fetch()) {
            $group = new \CGroup;
            $group->Add($userGroup);
        }
    }
}

function uninstallGroups()
{

    $userGroups = [
        ["STRING_ID" => "BOOKS_MODERATE"],
        ["STRING_ID" => "EVENTS_MODERATE"],
        ["STRING_ID" => "ITHIVE_TRAINING_REPORTS"],
        ["STRING_ID" => "ITHIVE_SET_COURSE"],
    ];

    foreach ($userGroups as $userGroup) {
        $rsGroups = \CGroup::GetList($by = "c_sort", $order = "asc", ["STRING_ID" => $userGroup['STRING_ID']]);
        if ($arGroup = $rsGroups->fetch()) {
            $group = new \CGroup;
            $group->Delete($arGroup['ID']);
        }
    }

}

function setOptions()
{
    $dbGroups = \CGroup::GetList(($by = "c_sort"), ($order = "desc"), []);
    while ($arGroup = $dbGroups->Fetch()) {
        if ($arGroup['STRING_ID'] === 'BOOKS_MODERATE') {
            Option::set('ithive.ipr', 'ipr_group_books_moderate', $arGroup['ID']);
        } elseif ($arGroup['STRING_ID'] === 'EVENTS_MODERATE') {
            Option::set('ithive.ipr', 'ipr_group_events_moderate', $arGroup['ID']);
        } elseif ($arGroup['STRING_ID'] === 'PERSONNEL_DEPARTMENT') {
            Option::set('ithive.ipr', 'ipr_group', $arGroup['ID']);
        } elseif (stripos($arGroup['STRING_ID'], 'EMPLOYEES_') === 0) {
            Option::set('ithive.ipr', 'ipr_group_ipr_from_competence', $arGroup['ID']);
        } elseif (stripos($arGroup['STRING_ID'], 'ITHIVE_SET_COURSE') === 0) {
            Option::set('ithive.ipr', 'ipr_group_ithive_set_course', $arGroup['ID']);
        } elseif (stripos($arGroup['STRING_ID'], 'ITHIVE_TRAINING_REPORTS') === 0) {
            global $APPLICATION;
            Option::set('ithive.ipr', 'ipr_group_ithive_training_reports', $arGroup['ID']);
            $APPLICATION->SetFileAccessPermission("/bitrix/admin", array($arGroup['ID'] => "R"));
        }
    }

    //???????? ??????????????? ????????????? ??????? ? ?????
    $dbIblocks = \CIBlock::GetList(["SORT" => "ASC"], ['TYPE' => 'ku']);
    while ($iblock = $dbIblocks->fetch()) {
        if ($iblock['CODE'] === "ipr_competenties") {
            $checkIblock360 = \CIBlock::GetList(["SORT" => "ASC"], ['TYPE' => "assessment_360", "CODE" => "assessment_360_competenties"])->fetch();
            if (!empty($checkIblock360)) {
                Option::set("ithive.ipr", "ipr_iblock_competenties", $checkIblock360['ID']);
            } else {
                Option::set("ithive.ipr", "ipr_iblock_competenties", $iblock['ID']);
            }
        }
        if ($iblock['CODE'] === "ipr_events") {
            Option::set("ithive.ipr", "ipr_iblock_activity", $iblock['ID']);
            $groupModerate = Option::get('ithive.ipr', 'ipr_group_events_moderate');

            if ($groupModerate) {
                $rights = new \CIBlockRights($iblock['ID']);
                $taskId = $rights->LetterToTask("X"); // Full access
                $userRights = $rights->UserHasRightTo($iblock['ID'], $iblock['ID'], "", \CIBlockRights::RETURN_OPERATIONS);
                $allRights = $rights->GetRights($operations); // Access rights to
                $ibRights = [];
                $checkRight = false;

                foreach ($allRights as $key => $right) {
                    if ($right["ENTITY_TYPE"] === "iblock") {
                        if ($right["GROUP_CODE"] === "G" . $groupModerate) {
                            $right["TASK_ID"] = $taskId;
                            $checkRight = true;
                        }

                        $ibRights[$key] = $right;
                    }
                }

                if (!$checkRight) {
                    $ibRights["n0"] = [
                        "GROUP_CODE" => "G" . $groupModerate,
                        "DO_CLEAN" => "N",
                        "TASK_ID" => $taskId
                    ];
                }

                $newRights = $rights->SetRights($ibRights);
            }
        };
        if ($iblock['CODE'] === "ipr_rmactions") Option::set("ithive.ipr", "ipr_iblock_works_development", $iblock['ID']);
        if ($iblock['CODE'] === "ipr") Option::set("ithive.ipr", "ipr_iblock_ipr", $iblock['ID']);
        if ($iblock['CODE'] === "ipr_comp") Option::set("ithive.ipr", "ipr_iblock_competenties_in_ipr", $iblock['ID']);
        if ($iblock['CODE'] === "ipr_actions") Option::set("ithive.ipr", "ipr_iblock_actions_in_ipr", $iblock['ID']);
        if ($iblock['CODE'] === "ipr_points") Option::set("ithive.ipr", "ipr_iblock_evals_in_ipr", $iblock['ID']);
        if ($iblock['CODE'] === "ku_news") Option::set("ithive.ipr", "ipr_iblock_news_ku", $iblock['ID']);
        if ($iblock['CODE'] === "ipr_positions") Option::set("ithive.ipr", "ipr_iblock_positions", $iblock['ID']);
        if ($iblock['CODE'] === "ipr_program_templates") Option::set("ithive.ipr", "ipr_program_templates", $iblock['ID']);
    }

    $rsSect = CIBlockSection::GetList(
        [],
        [
            'IBLOCK_CODE' => 'ipr_competenties',
            'DEPTH_LEVEL' => '1'
        ],
        false,
        ['ID', 'NAME', 'IBLOCK_TYPE_ID'],
        false
    );
    while ($arSect = $rsSect->fetch()) {
        if ($arSect['NAME'] === Loc::getMessage('ITHIVE_IPR_DEMO_SETOPTIONS_NAME')) Option::set("ithive.ipr", "ipr_section_corp_competenties", $arSect['ID']);
    }

    $iblockPosition = CIBlock::GetList(["SORT" => "ASC"], ['TYPE' => "ku", "CODE" => "ipr_positions"])->fetch();
    $elementCorpComp = CIBlockElement::GetList(array(), array("IBLOCK_ID" => $iblockPosition["ID"], "CODE" => "COMPANY_COMPETENCY", "ACTIVE" => "Y"))->fetch()["ID"];
    Option::set("ithive.ipr", "ipr_element_corp_competenties", $elementCorpComp);

    Option::set("ithive.ipr", "custom_class_path", "/bitrix/php_interface/include/user_manager.php");
    Option::set("ithive.ipr", "custom_manager_func", "getUsersManagerCustom");

    //????????? id ??????
    $forumId = installForum();
    Option::set("ithive.ipr", "ipr_forum", $forumId);
    $forumForCourseReviewsId = installForumForCourseReviews();
    Option::set('ithive.ipr', 'ipr_forum_for_courses_reviews', $forumForCourseReviewsId);

    Option::set("ithive.ipr", "show_reviews", "Y");

    Option::set("ithive.ipr", "use_pis", "");

    Option::set("ithive.ipr", "can_hr_send_ipr_to_manager", "");

    Option::set("ithive.ipr", "display_tab_ipr_in_sidepanel", "");

    Option::set("ithive.ipr", "add_students_for_events", "Y");

    Option::set("ithive.ipr", "access_to_ipr", serialize([]));
    Option::set("ithive.ipr", "access_to_pis", serialize([]));
    Option::set("ithive.ipr", "can_complete_card", serialize([Option::get('ithive.ipr', 'ipr_group_ipr_from_competence')]));

    Option::set("ithive.ipr", "use_knowledge_base_for_course", "Y");

    Option::set("ithive.ipr", "count_of_possible_programs", 2);

    Option::set("ithive.ipr", "ipr_im", Loc::getMessage('ITHIVE_IPR_NOTIFY_OPTIONS1'));
    Option::set("ithive.ipr", "ipr_im_push", Loc::getMessage('ITHIVE_IPR_NOTIFY_OPTIONS2'));
    Option::set("ithive.ipr", "ipr_im_final", Loc::getMessage('ITHIVE_IPR_NOTIFY_OPTIONS3'));
    Option::set("ithive.ipr", "ipr_im_final_push", Loc::getMessage('ITHIVE_IPR_NOTIFY_OPTIONS4'));
    Option::set("ithive.ipr", "im_pis_create", Loc::getMessage('ITHIVE_IPR_NOTIFY_OPTIONS5'));
    Option::set("ithive.ipr", "im_ipr_create", Loc::getMessage('ITHIVE_IPR_NOTIFY_OPTIONS6'));
    Option::set("ithive.ipr", "im_on_add_developmental_action", Loc::getMessage('ITHIVE_IPR_NOTIFY_OPTIONS7'));
    Option::set("ithive.ipr", "im_use_general_template_for_all_types", "Y");
    Option::set("ithive.ipr", "im_before_deadline", Loc::getMessage('ITHIVE_IPR_NOTIFY_OPTIONS8'));
    Option::set("ithive.ipr", "count_days_before_deadline_date_notify", 3);
}

function installForum()
{
    $arFields = array(
        "NAME" => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLFORUM_NAME'),
        "DESCRIPTION" => "",
        "FORUM_GROUP_ID" => 0,
        "SITES" => array(),
        "ACTIVE" => "Y",
        "INDEXATION" => "Y",
        "SORT" => 150,
        "USE_CAPTCHA" => "N",
        "ALLOW_UPLOAD" => "Y",
        "ALLOW_UPLOAD_EXT" => "",
        "ALLOW_TOPIC_TITLED" => "N",
        "EVENT1" => "forum");

    $db_res = CSite::GetList($lby = "sort", $lorder = "asc");
    while ($res = $db_res->Fetch()):
        $arFields["SITES"][$res["LID"]] = "/" . $res["LID"] . "/forum/#FORUM_ID#/#TOPIC_ID#/";
    endwhile;

    $res = CForumNew::Add($arFields);

    return $res;
}

/**
 * Install forum for courses reviews
 *
 * @return int|void - forum id
 * @throws ArgumentException
 * @throws ObjectPropertyException
 * @throws SystemException
 */
function installForumForCourseReviews()
{

    $forumExistId = ForumTable::getList([
        'select' => [
            'ID'
        ],
        'filter' => [
            'XML_ID' => 'COURSES_REVIEWS_FORUM'
        ]
    ])->fetch()['ID'];
    if ($forumExistId) {
        return $forumExistId;
    } else {
        $arFields = [
            'NAME' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLFORUM_NAME_REVIEWS_FOR_COURSES_NAME'),
            'DESCRIPTION' => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLFORUM_NAME_REVIEWS_FOR_COURSES_NAME'),
            'FORUM_GROUP_ID' => 0,
            'XML_ID' => 'COURSES_REVIEWS_FORUM',
            'GROUP_ID' => [
                1 => 'Y',
                2 => 'I'
            ],
            'SITES' => [],
            'ACTIVE' => 'Y',
            'MODERATION' => 'N',
            'INDEXATION' => 'Y',
            'SORT' => 150,
            'ASK_GUEST_EMAIL' => 'N',
            'USE_CAPTCHA' => 'N',
            'ALLOW_HTML' => 'N',
            'ALLOW_ANCHOR' => 'Y',
            'ALLOW_BIU' => 'Y',
            'ALLOW_IMG' => 'Y',
            'ALLOW_VIDEO' => 'Y',
            'ALLOW_LIST' => 'Y',
            'ALLOW_QUOTE' => 'Y',
            'ALLOW_CODE' => 'Y',
            'ALLOW_FONT' => 'Y',
            'ALLOW_SMILES' => 'Y',
            'ALLOW_UPLOAD' => 'Y',
            'ALLOW_UPLOAD_EXT' => '',
            'ALLOW_TOPIC_TITLED' => 'N',
            'EVENT1' => 'forum',
            'FIELDS' => [
                'PREVIEW_PICTURE' => [
                    'DEFAULT_VALUE' => [
                        'SCALE' => 'Y',
                        'WIDTH' => 215
                    ]
                ],
                'DETAIL_PICTURE' => [
                    'DEFAULT_VALUE' => [
                        'SCALE' => 'Y',
                        'WIDTH' => 350
                    ]
                ]
            ]
        ];
        $res = SiteTable::getList([
            'select' => [
                'LID'
            ]
        ]);
        while ($row = $res->fetch()) {
            $arFields["SITES"][$row["LID"]] = "/" . $row["LID"] . "/forum/#FORUM_ID#/#TOPIC_ID#/";
        }
        $res = \CForumNew::Add($arFields);
        return intval($res);
    }
}

function unInstallForum()
{

    $arFilter = array("TEXT" => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLFORUM_NAME'));
    $resForum = CForumNew::GetList(array(), $arFilter);
    $check = $resForum->SelectedRowsCount();

    if ($check > 0) {
        $resForum = $resForum->fetch();
        CForumNew::Delete($resForum["ID"]);
    }
}

/**
 * Uninstall forum for courses reviews
 *
 * @return void
 * @throws ArgumentException
 * @throws ObjectPropertyException
 * @throws SystemException
 */
function unInstallForumForCourseReviews()
{
    $res = ForumTable::getList([
        'select' => [
            'ID'
        ],
        'filter' => [
            'XML_ID' => 'COURSES_REVIEWS_FORUM'
        ]
    ]);
    while ($row = $res->fetch()) {
        CForumNew::Delete($row['ID']);
    }
}

function setPositionToAdmin()
{

    $iblock = CIBlock::GetList(array(), array("CODE" => 'ipr_positions'))->fetch();
    $position = CIBlockElement::GetList(array(), array("IBLOCK_ID" => $iblock["ID"], "NAME" => Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_POSITIONS_NAME23')))->fetch();

    $setPositionToAdmin = new CUser;
    $curUserId = \Bitrix\Main\Engine\CurrentUser::get()->getId();
    $setPositionToAdmin->Update((int)$curUserId, array("UF_POSITION" => $position["ID"]));
}

function setCompetenceToAdmin()
{
    $ufCompetentiesId = array();
    $ufSupportCompetentiesId = array();
    $arCompetentiesName = array(
        Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME34'),
        Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME41'),
        Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME42'),
        Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME101'),
        Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME26'),
    );
    $arSupportCompetentiesName = array(
        Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME28'),
        Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_NAME39'),
    );
    $iblock = CIBlock::GetList(array(), array("CODE" => 'ipr_competenties'))->fetch();


    foreach ($arCompetentiesName as $competenceName) {
        $resCompetenties = CIBlockElement::GetList(array(), array("IBLOCK_ID" => $iblock["ID"], "NAME" => $competenceName))->fetch();
        $ufCompetentiesId[] = $resCompetenties["ID"];
    }

    foreach ($arSupportCompetentiesName as $competenceName) {
        $resCompetenties = CIBlockElement::GetList(array(), array("IBLOCK_ID" => $iblock["ID"], "NAME" => $competenceName))->fetch();
        $ufSupportCompetentiesId[] = $resCompetenties["ID"];
    }
    $userId = \Bitrix\Main\Engine\CurrentUser::get()->getId();
    $setCompetenceToAdmin = new CUser;
    $setCompetenceToAdmin->Update($userId, array("UF_COMPETENTIES" => $ufCompetentiesId, "UF_COMP_SUPPORT" => $ufSupportCompetentiesId));
}

function addDatesForIprEvents()
{
    Loader::includeModule('calendar');
    $events = [];
    $dateEventsLink = [
        Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_EVENT_NAME0') => [
            "DAY" => "Tuesday",
            "TIME" => "14:00"
        ],
        Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_EVENT_NAME1') => [
            "DAY" => "Wednesday",
            "TIME" => "15:00"
        ],
        Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_EVENT_NAME2') => [
            "DAY" => "Thursday",
            "TIME" => "16:00"
        ],
        Loc::getMessage('ITHIVE_IPR_DEMO_INSTALLELEMENTS_IPR_EVENT_NAME3') => [
            "DAY" => "Friday",
            "TIME" => "17:00"
        ]
    ];

    $iblock = IblockTable::GetList(['filter' => ["CODE" => 'ipr_events']])->fetch();
    $iblockElements = ElementTable::getList([
        'select' => ['ID', 'NAME'],
        'filter' => ['IBLOCK_ID' => $iblock['ID'], 'NAME' => array_keys($dateEventsLink)]
    ])->fetchAll();

    foreach ($iblockElements as $element) {
        $events[$element['NAME']] = [
            'NAME' => $element['NAME'],
            'ID' => $element['ID'],
            "DAY" => $dateEventsLink[$element['NAME']]['DAY'],
            "TIME" => $dateEventsLink[$element['NAME']]['TIME'],
        ];
    }
    $startDate = date('d.m.Y H:i:s');
    $datesForEvent = generateEventDates($startDate, $events);

    foreach ($datesForEvent as $eventName => $eventDates) {
        foreach ($eventDates as $date) {
            $arParams[$eventName][] = [
                'arFields' => [
                    'ID' => 0,
                    'DATE_FROM' => $date,
                    'DATE_TO' => date("d.m.Y H:i:S", strtotime("+ 1 hour", strtotime($date))),
                    'NAME' => $eventName,
                    'DESCRIPTION' => '',
                    'PRIVATE_EVENT' => false,
                    'RRULE' => false,
                    'LOCATION' => [
                        'OLD' => 'false',
                        'NEW' => '',
                    ],
                    'REMIND' => [
                        0 => [
                            'type' => 'min',
                            'count' => 15,
                        ],
                    ],
                    'IS_MEETING' => false,
                    'SKIP_TIME' => false,
                    'CAL_TYPE' => 'company_calendar',
                    'VERSION' => 1,
                ],
                'silentErrorMode' => false,
                'recursionEditMode' => 'skip',
            ];
        }
    }

    foreach ($arParams as $key => $param) {
        foreach ($param as $data) {
            $calendarEventsIds[$key][] = CCalendarEvent::Edit($data);
        }
    }

    foreach ($calendarEventsIds as $key => $eventIds) {
        \CIBlockElement::SetPropertyValuesEx(
            $events[$key]["ID"],
            $iblock["ID"],
            ["LINK_EVENT" => implode("|", $eventIds)],
        );
    }
}

function addDateCreateForLessons()
{
    $res = CLearnLesson::GetList();
    while ($row = $res->Fetch()) {
        $lessonId = $row['LESSON_ID'] ?: 0;
        $courseId = $row['COURSE_ID'] ?: 0;
        $id = $lessonId > 0 ? $lessonId : $courseId;
        $currentValue = $GLOBALS['USER_FIELD_MANAGER']->GetUserFieldValue(
            'LEARNING_LESSONS',
            'UF_IPR_DATE_CREATE',
            $id
        );
        if (!$currentValue) {
            $GLOBALS['USER_FIELD_MANAGER']->Update('LEARNING_LESSONS', $id, [
                'UF_IPR_DATE_CREATE' => '01.01.2022 00:00:00',
            ]);
        }
    }
}

function installIblockElementsActionTypes()
{
    if (!in_array('ipr_type_actions', ALREADY_INSTALLED_IBLOCKS)) {
        $filter = ['=CODE' => 'ipr_type_actions'];
        $iblockId = \CIBlock::GetList(['SORT' => 'ASC'], $filter)->Fetch()['ID'];
        if ($iblockId) {
            $propertyEnumSendId = CIBlockPropertyEnum::GetList([], ["IBLOCK_ID" => $iblockId, "CODE" => "SEND"])->fetch()["ID"];

            $dataProps = [
                [
                    'FIELDS' => [
                        'NAME' => Loc::getMessage('ITHIVE_IPR_ACTION_TYPE_TEXT1')
                    ],
                    'PROPERTY_VALUES' => [
                        'PROMPT' => Loc::getMessage('ITHIVE_IPR_ACTION_TYPE_TEXT2'),
                        'HEADER_PROMO' => Loc::getMessage('ITHIVE_IPR_ACTION_TYPE_TEXT3'),
                        'BUTTON_TEXT' => Loc::getMessage('ITHIVE_IPR_ACTION_TYPE_TEXT4'),
                        'TEMPLATE_CODE' => Loc::getMessage('ITHIVE_IPR_ACTION_TYPE_TEXT5'),
                        'SEND' => '',
                        'DAYS' => 3,
                        'TMP' => Loc::getMessage("ITHIVE_IPR_ACTION_TYPE_TEXT31")

                    ]
                ],
                [
                    'FIELDS' => [
                        'NAME' => Loc::getMessage('ITHIVE_IPR_ACTION_TYPE_TEXT6')
                    ],
                    'PROPERTY_VALUES' => [
                        'PROMPT' => Loc::getMessage('ITHIVE_IPR_ACTION_TYPE_TEXT7'),
                        'HEADER_PROMO' => Loc::getMessage('ITHIVE_IPR_ACTION_TYPE_TEXT8'),
                        'BUTTON_TEXT' => Loc::getMessage('ITHIVE_IPR_ACTION_TYPE_TEXT9'),
                        'TEMPLATE_CODE' => Loc::getMessage('ITHIVE_IPR_ACTION_TYPE_TEXT10'),
                        'SEND' => '',
                        'DAYS' => 3,
                        'TMP' => Loc::getMessage("ITHIVE_IPR_ACTION_TYPE_TEXT32")
                    ]
                ],
                [
                    'FIELDS' => [
                        'NAME' => Loc::getMessage('ITHIVE_IPR_ACTION_TYPE_TEXT11')
                    ],
                    'PROPERTY_VALUES' => [
                        'PROMPT' => Loc::getMessage('ITHIVE_IPR_ACTION_TYPE_TEXT12'),
                        'HEADER_PROMO' => Loc::getMessage('ITHIVE_IPR_ACTION_TYPE_TEXT13'),
                        'BUTTON_TEXT' => Loc::getMessage('ITHIVE_IPR_ACTION_TYPE_TEXT14'),
                        'TEMPLATE_CODE' => Loc::getMessage('ITHIVE_IPR_ACTION_TYPE_TEXT15'),
                        'SEND' => $propertyEnumSendId,
                        'DAYS' => 3,
                        'TMP' => Loc::getMessage("ITHIVE_IPR_ACTION_TYPE_TEXT33")
                    ]
                ],
                [
                    'FIELDS' => [
                        'NAME' => Loc::getMessage('ITHIVE_IPR_ACTION_TYPE_TEXT16')
                    ],
                    'PROPERTY_VALUES' => [
                        'PROMPT' => Loc::getMessage('ITHIVE_IPR_ACTION_TYPE_TEXT17'),
                        'HEADER_PROMO' => Loc::getMessage('ITHIVE_IPR_ACTION_TYPE_TEXT18'),
                        'BUTTON_TEXT' => Loc::getMessage('ITHIVE_IPR_ACTION_TYPE_TEXT19'),
                        'TEMPLATE_CODE' => Loc::getMessage('ITHIVE_IPR_ACTION_TYPE_TEXT20'),
                        'SEND' => '',
                        'DAYS' => 3,
                        'TMP' => Loc::getMessage("ITHIVE_IPR_ACTION_TYPE_TEXT34")
                    ]
                ],
                [
                    'FIELDS' => [
                        'NAME' => Loc::getMessage('ITHIVE_IPR_ACTION_TYPE_TEXT21')
                    ],
                    'PROPERTY_VALUES' => [
                        'PROMPT' => Loc::getMessage('ITHIVE_IPR_ACTION_TYPE_TEXT22'),
                        'HEADER_PROMO' => Loc::getMessage('ITHIVE_IPR_ACTION_TYPE_TEXT23'),
                        'BUTTON_TEXT' => Loc::getMessage('ITHIVE_IPR_ACTION_TYPE_TEXT24'),
                        'TEMPLATE_CODE' => Loc::getMessage('ITHIVE_IPR_ACTION_TYPE_TEXT25'),
                        'SEND' => $propertyEnumSendId,
                        'DAYS' => 3,
                        'TMP' => Loc::getMessage("ITHIVE_IPR_ACTION_TYPE_TEXT35")
                    ]
                ],
                [
                    'FIELDS' => [
                        'NAME' => Loc::getMessage('ITHIVE_IPR_ACTION_TYPE_TEXT26')
                    ],
                    'PROPERTY_VALUES' => [
                        'PROMPT' => Loc::getMessage('ITHIVE_IPR_ACTION_TYPE_TEXT27'),
                        'HEADER_PROMO' => Loc::getMessage('ITHIVE_IPR_ACTION_TYPE_TEXT28'),
                        'BUTTON_TEXT' => Loc::getMessage('ITHIVE_IPR_ACTION_TYPE_TEXT29'),
                        'TEMPLATE_CODE' => Loc::getMessage('ITHIVE_IPR_ACTION_TYPE_TEXT30'),
                        'SEND' => $propertyEnumSendId,
                        'DAYS' => 3,
                        'TMP' => Loc::getMessage("ITHIVE_IPR_ACTION_TYPE_TEXT36")
                    ]
                ],
            ];

            $el = new \CIBlockElement();
            foreach ($dataProps as $dataProp) {
                $default = [
                    'IBLOCK_SECTION_ID' => false,
                    'ACTIVE' => 'Y',
                    'PREVIEW_TEXT' => '',
                    'DETAIL_TEXT' => '',
                ];
                $fields = array_merge($default, $dataProp['FIELDS']);
                $fields['IBLOCK_ID'] = $iblockId;
                $fields['PROPERTY_VALUES'] = $dataProp['PROPERTY_VALUES'];
                $el->Add($fields);
            }
        }
    }

}

/**
 * @return void
 * @throws ArgumentException
 * @throws ObjectPropertyException
 * @throws SystemException
 * @throws \Bitrix\Main\LoaderException
 */
function addCoursesReviewsTopics()
{
    if (!Loader::includeModule('learning')) return;

    $courseList = getAllCourses();
    $topicCourseIdList = [];
    $res = TopicTable::getList([
        'filter' => [
            '%XML_ID' => 'COURSE_'
        ],
        'select' => [
            'ID',
            'XML_ID'
        ]
    ]);
    while ($row = $res->fetch()) {
        $row['COURSE_ID'] = explode('_', $row['XML_ID'])[1];
        $topicCourseIdList[] = $row['COURSE_ID'];
    }
    foreach ($courseList as $courseId => $courseData) {
        if (!in_array($courseId, $topicCourseIdList)) {
            $newTopicData = [
                'FORUM_ID' => Option::get('ithive.ipr', 'ipr_forum_for_courses_reviews'),
                'TITLE' => Loc::getMessage('ITHIVE_IPR_TOPIC_TITLE') . $courseData['NAME'],
                'TITLE_SEO' => Loc::getMessage('ITHIVE_IPR_TOPIC_TITLE') . $courseData['NAME'],
                'XML_ID' => 'COURSE_' . $courseId,
                'STATE' => 'Y',
                'APPROVED' => 'Y',
                'POSTS' => 0,
                'POSTS_SERVICE' => 0,
                'POSTS_UNAPPROVED' => 0,
                'USER_START_NAME' => 'Ithive',
                'LAST_POSTER_NAME' => 'Ithive',
                'USER_START_ID' => 0,
                'LAST_POSTER_ID' => 0,
                'LAST_MESSAGE_ID' => 0,
                'ABS_LAST_POSTER_ID' => 0,
                'ABS_LAST_POSTER_NAME' => 'Ithive',
                'ABS_LAST_MESSAGE_ID' => 0
            ];
            TopicTable::add($newTopicData);
        }
    }
}

function removeCoursesReviewsTopics()
{
    $courseList = getAllCourses();
    foreach ($courseList as $courseId => $courseData) {
        $topicId = TopicTable::getList(['filter' => ['XML_ID' => 'COURSE_' . $courseId], 'select' => ['ID']])->fetch()['ID'];
        if ($topicId) {
            $res = MessageTable::getList([
                'filter' => [
                    'TOPIC_ID' => $topicId
                ],
                'select' => [
                    'ID'
                ]
            ]);
            while ($row = $res->fetch()) {
                MessageTable::delete($row['ID']);
            }
            TopicTable::delete($topicId);
        }
    }
}

function getAllCourses()
{
    $courseList = [];
    $res = \CLearnLesson::GetList(
        [],
        [
            '!COURSE_ID' => false
        ],
        [
            'NAME',
            'COURSE_ID'
        ]
    );
    while ($row = $res->Fetch()) {
        $courseList[$row['COURSE_ID']] = $row;
    }
    return $courseList;
}

/**
 * @param $startDate
 * @param $events
 * @return array
 */
function generateEventDates($startDate, $events)
{
    $eventDates = [];
    $nextWeekStart = strtotime('next Monday', strtotime($startDate));

    foreach ($events as $event) {
        $dates = [];
        $eventStartDate = strtotime("next {$event['DAY']}", $nextWeekStart);
        $eventStartTime = match ($event['DAY']) {
            'Tuesday' => '14:00:00',
            'Wednesday' => '15:00:00',
            'Thursday' => '16:00:00',
            'Friday' => '17:00:00',
            default => '00:00:00'
        };
        for ($i = 0; $i < 6; $i++) {
            $eventDate = strtotime("+".($i * 4)." weeks", $eventStartDate);
            $dates[] = date("d.m.Y" . " " . $eventStartTime, $eventDate);
        }
        $eventDates[$event['NAME']] = $dates;
    }
    return $eventDates;
}
