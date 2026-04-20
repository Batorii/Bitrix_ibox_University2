<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

/**
 * @var string $componentPath
 * @var string $componentName
 * @var array $arCurrentValues
 * @var array $templateProperties
 * @global CUserTypeManager $USER_FIELD_MANAGER
 */

use \Bitrix\Main\Localization\Loc,
    Bitrix\Main\ModuleManager,
    Bitrix\Main\Loader,
    Bitrix\Main\Web\Json;

Loc::loadMessages(__FILE__);

$arComponentParameters = array(
    "COURSE_DETAIL_TEMPLATE" => array(
        "NAME" => GetMessage("LEARNING_COURSE_DETAIL_TEMPLATE_NAME"),
        "TYPE" => "STRING",
        "PARENT" => "URL_TEMPLATES",
        "COLS" => 45,
        "DEFAULT" => "course/index.php?COURSE_ID=#COURSE_ID#&INDEX=Y"
    ),

    "TESTS_LIST_TEMPLATE" => array(
        "NAME" => GetMessage("LEARNING_TESTS_LIST_TEMPLATE_NAME"),
        "TYPE" => "STRING",
        "COLS" => 45,
        "PARENT" => "URL_TEMPLATES",
        "DEFAULT" => 'course/index.php?COURSE_ID=#COURSE_ID#&TEST_LIST=Y'
    ),

    "TYPE" => array(
        "NAME" => GetMessage("CONF_CONTROLL_TYPE"),
        "TYPE" => "STRING",
        "DEFAULT" => 'COURSE'
    ),
    'STRICT_TYPE' => array(
        'NAME' => getMessage('LANDING_CMP_PAR_STRICT_TYPE'),
        'TYPE' => 'CHECKBOX'
    ),
    'SHOW_MENU' => array(
        'NAME' => getMessage('LANDING_CMP_PAR_SHOW_MENU'),
        'TYPE' => 'CHECKBOX'
    ),
    'REOPEN_LOCATION_IN_SLIDER' => array(
        'NAME' => getMessage('LANDING_CMP_PAR_REOPEN_LOCATION_IN_SLIDER'),
        'TYPE' => 'CHECKBOX'
    ),
    'TILE_LANDING_MODE' => array(
        'NAME' => getMessage('LANDING_CMP_PAR_TILE_LANDING_MODE'),
        'TYPE' => 'LIST',
        'DEFAULT' => 'edit',
        'VALUES' => [
            'edit' => getMessage('LANDING_CMP_PAR_TILE_LANDING_MODE_EDIT'),
            'view' => getMessage('LANDING_CMP_PAR_TILE_LANDING_MODE_VIEW')
        ]
    ),
    'TILE_SITE_MODE' => array(
        'NAME' => getMessage('LANDING_CMP_PAR_TILE_SITE_MODE'),
        'TYPE' => 'LIST',
        'DEFAULT' => 'list',
        'VALUES' => [
            'list' => getMessage('LANDING_CMP_PAR_TILE_SITE_MODE_LIST'),
            'view' => getMessage('LANDING_CMP_PAR_TILE_SITE_MODE_VIEW')
        ]
    ),
    'EDIT_FULL_PUBLICATION' => array(
        'NAME' => getMessage('LANDING_CMP_PAR_EDIT_FULL_PUBLICATION'),
        'TYPE' => 'CHECKBOX'
    ),
    'EDIT_PANEL_LIGHT_MODE' => array(
        'NAME' => getMessage('LANDING_CMP_PAR_EDIT_PANEL_LIGHT_MODE'),
        'TYPE' => 'CHECKBOX'
    ),
    'EDIT_DONT_LEAVE_FRAME' => array(
        'NAME' => getMessage('LANDING_CMP_PAR_EDIT_DONT_LEAVE_FRAME'),
        'TYPE' => 'CHECKBOX'
    ),
    'DRAFT_MODE' => array(
        'NAME' => getMessage('LANDING_CMP_PAR_DRAFT_MODE'),
        'TYPE' => 'CHECKBOX'
    ),
    'VARIABLE_ALIASES' => Array(
        'page' => Array(
            'NAME' => getMessage('LANDING_CMP_PAR_VAR_PAGE'),
            'DEFAULT' => 'page'
        ),
        'site_show' => Array(
            'NAME' => getMessage('LANDING_CMP_PAR_VAR_SITE'),
            'DEFAULT' => 'site_show'
        ),
        'site_edit' => Array(
            'NAME' => getMessage('LANDING_CMP_PAR_VAR_SITE_EDIT'),
            'DEFAULT' => 'site_edit'
        ),
        'landing_edit' => Array(
            'NAME' => getMessage('LANDING_CMP_PAR_VAR_LANDING_EDIT'),
            'DEFAULT' => 'landing_edit'
        ),
        'landing_view' => Array(
            'NAME' => getMessage('LANDING_CMP_PAR_VAR_LANDING_VIEW'),
            'DEFAULT' => 'landing_view'
        ),
    ),
    "SET_TITLE" => array(),

    'PARAMETERS' => array(
        'SEF_MODE' => array(
            'list' => array(
                'NAME' => Loc::getMessage('CONF_CONTROLL_SEF_PATH_TO_LIST'),
                'DEFAULT' => '/',
                'VARIABLES' => array()
            ),
            'add_course' => array(
                'NAME' => Loc::getMessage('CONF_CONTROLL_SEF_PATH_TO_ADD'),
                'DEFAULT' => 'add/course/0/',
            ),
            'edit_course' => array(
                'NAME' => Loc::getMessage('CONF_CONTROLL_SEF_PATH_TO_EDIT'),
                'DEFAULT' => 'edit/course/#ID#/',
            ),
            'site_show' => array(
                'NAME' => getMessage('LANDING_CMP_PAR_SM_SITE'),
                'DEFAULT' => 'site/#site_show#/',
                'VARIABLES' => array('site_show')
            ),
            'site_edit' => array(
                'NAME' => getMessage('LANDING_CMP_PAR_SM_SITE_EDIT'),
                'DEFAULT' => 'site/edit/#site_edit#/',
                'VARIABLES' => array('site_edit')
            ),
            'landing_edit' => array(
                'NAME' => getMessage('LANDING_CMP_PAR_SM_LANDING_EDIT'),
                'DEFAULT' => 'site/#site_show#/edit/#landing_edit#/',
                'VARIABLES' => array('site_show', 'landing_edit')
            ),
            'landing_view' => array(
                'NAME' => getMessage('LANDING_CMP_PAR_SM_LANDING_VIEW'),
                'DEFAULT' => 'site/#site_show#/view/#landing_edit#/',
                'VARIABLES' => array('site_show', 'landing_edit')
            )
        ),
    )
);
CIBlockParameters::AddPagerSettings(
    $arComponentParameters,
    GetMessage("T_IBLOCK_DESC_PAGER_NEWS"), //$pager_title
    true, //$bDescNumbering
    true, //$bShowAllParam
    true, //$bBaseLink
    $arCurrentValues["PAGER_BASE_LINK_ENABLE"] === "Y" //$bBaseLinkEnabled
);
?>