<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
use Bitrix\Main\Grid\Options as GridOptions;
use Bitrix\Main\UI\PageNavigation;
global $USER;

if (!CModule::IncludeModule('intranet')) return;

$APPLICATION->SetTitle(GetMessage('USERS_LIST_TITLE'));

$arResult['LIST_ID'] = 'ithive_users_list';
$arResult['FILTER_ID'] = 'ithive_users_list';

$arParams['FILTER'] = "Y";
$arParams['NAME_TEMPLATE'] = $arParams['NAME_TEMPLATE'] ? $arParams['NAME_TEMPLATE'] : CSite::GetNameFormat(false);

$arParams['DETAIL_URL'] = COption::GetOptionString('intranet', 'search_user_url', '/user/#ID#/');

if (!array_key_exists("PM_URL", $arParams))
    $arParams["~PM_URL"] = $arParams["PM_URL"] = "/company/personal/messages/chat/#USER_ID#/";
if (!array_key_exists("PATH_TO_USER_EDIT", $arParams))
    $arParams["~PATH_TO_USER_EDIT"] = $arParams["PATH_TO_USER_EDIT"] = '/company/personal/user/#user_id#/edit/';
if (!array_key_exists("PATH_TO_CONPANY_DEPARTMENT", $arParams))
    $arParams["~PATH_TO_CONPANY_DEPARTMENT"] = $arParams["PATH_TO_CONPANY_DEPARTMENT"] = "/company/structure.php?set_filter_structure=Y&structure_UF_DEPARTMENT=#ID#";
if (IsModuleInstalled("video") && !array_key_exists("PATH_TO_VIDEO_CALL", $arParams))
    $arParams["~PATH_TO_VIDEO_CALL"] = $arParams["PATH_TO_VIDEO_CALL"] = "/company/personal/video/#USER_ID#/";

if(!isset($arParams["CACHE_TIME"]))
    $arParams["CACHE_TIME"] = 3600;

if ($arParams['CACHE_TYPE'] == 'A')
    $arParams['CACHE_TYPE'] = COption::GetOptionString("main", "component_cache_on", "Y");

//Show error message if required
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['error']))
{
	if ($_GET['error'] === $errorID)
	{
		if (!isset($_SESSION[$errorID]))
		{
			LocalRedirect(CHTTP::urlDeleteParams($APPLICATION->GetCurPage(), array('error')));
		}

		$strError = strval($_SESSION[$errorID]);
		unset($_SESSION[$errorID]);
		if ($strError !== '')
		{
			ShowError(htmlspecialcharsbx($strError));
		}
	}
}

$list_options = new Bitrix\Main\Grid\Options($arResult["LIST_ID"]);
$list_sort = $list_options->GetSorting(array("sort"=>array("name"=>"asc")));
$arResult['SORT'] = $list_sort;


/* Grid navigation */
$nav_params = $list_options->GetNavParams();

$nav = new PageNavigation($arResult['LIST_ID']);
$nav->allowAllRecords(false)
	->setPageSize($nav_params['nPageSize'])
	->initFromUri();
if ($nav->allRecordsShown()) {
	$nav_params = false;
} else {
	$nav_params['iNumPage'] = $nav->getCurrentPage();
}

$arResult['NAV'] = $nav;
$arResult["LIST_PAGE_SIZES"] = array(
    array("NAME" => "5", "VALUE" => "5"),
    array("NAME" => "10", "VALUE" => "10"),
    array("NAME" => "20", "VALUE" => "20"),
    array("NAME" => "50", "VALUE" => "50"),
    array("NAME" => "100", "VALUE" => "100")
);

$arResult["ELEMENTS_HEADERS"] = [
	['id' => 'NAME', 'name' => GetMessage('USERS_LIST_NAME'), 'sort' => 'NAME', 'default' => true],
	['id' => 'WORK_POSITION', 'name' => GetMessage('USERS_LIST_WORK_POSITION'), 'sort' => false, 'default' => true],
	['id' => 'CONTACTS', 'name' => GetMessage('USERS_LIST_CONTACTS'), 'sort' => false, 'default' => true],
	['id' => 'COMPETENTIES', 'name' => GetMessage('USERS_LIST_COMPETENCIES'), 'sort' => false, 'default' => true],
];

// Собираем список отделов и список компетенций
    $dbRes = CIBlockSection::GetList(
        array("left_margin"=>"asc"),
        array(
            'IBLOCK_ID' => COption::GetOptionInt('intranet', 'iblock_structure'),
            //'ID' => array_unique($arDepartments)
        ),
        array('ID', 'NAME', 'SECTION_PAGE_URL', 'DEPTH_LEVEL', 'IBLOCK_SECTION_ID','UF_HEAD')
    );

    while ($arSect = $dbRes->Fetch())
    {
        $arSect['USERS'] = array();
        //$arDepartments[$arSect['ID']] = $arSect['NAME'];
        $arResult['DEPARTMENTS'][$arSect['ID']] = $arSect;
    }

    // Список компетенций
    $iblockComp = \CIBlock::GetList([], ["CODE" => 'competenties'])->Fetch()['ID'];
    $arSelect = Array("ID", "IBLOCK_ID", "NAME");
    $arFilter = Array("IBLOCK_ID" => $iblockComp, "ACTIVE_DATE" => "Y", "ACTIVE" => "Y");
    $res = CIBlockElement::GetList(Array("NAME" => "ASC"), $arFilter, false, Array(), $arSelect);

    while ($ob = $res->GetNextElement()) {
        $arItem = $ob->GetFields();
        $arResult['COMPETENTIES'][$arItem['ID']] = $arItem;
    }

    // Список должностей
    $iblockComp = \CIBlock::GetList([], ["CODE" => 'positions'])->Fetch()['ID'];
    $arSelect = Array("ID", "IBLOCK_ID", "NAME");
    $arFilter = Array("IBLOCK_ID" => $iblockComp, "ACTIVE_DATE" => "Y", "ACTIVE" => "Y");
    $res = CIBlockElement::GetList(Array("NAME" => "ASC"), $arFilter, false, Array(), $arSelect);

    while ($ob = $res->GetNextElement()) {
        $arItem = $ob->GetFields();
        $arResult['POSITIONS'][$arItem['ID']] = $arItem;
    }


// Поля фильтра
$arResult["FILTER"] = [
    ['id' => 'UF_DEPARTMENT', 'name' => GetMessage('USERS_LIST_DEPT'), 'type'=>'list', 'default' => true, 'items' => $arResult['DEPARTMENTS']],
    ['id' => 'UF_COMPETENTIES', 'name' => GetMessage('USERS_LIST_COMPETENTIE'), 'type'=>'list', 'default' => true, 'items' => $arResult['COMPETENTIES'], 'params' => ['multiple' => 'Y']],
    ['id' => 'UF_POSITION', 'name' => GetMessage('USERS_LIST_POSITION'), 'type'=>'list', 'default' => true, 'items' => $arResult['POSITIONS']],
];
// Фильтр по группам пользователей для админов
if ($USER->CanDoOperation("edit_all_users")) {
    $arUserCats = [
        'active' => [
            'VALUE' => 'active',
            'NAME' => GetMessage('USERS_LIST_CAT_ACTIVE'),
        ],
        'fired' => [
            'VALUE' => 'fired',
            'NAME' => GetMessage('USERS_LIST_CAT_FIRED'),
        ],
        'extranet' => [
            'VALUE' => 'extranet',
            'NAME' => GetMessage('USERS_LIST_CAT_EXTRANET'),
        ],
        'inactive' => [
            'VALUE' => 'inactive',
            'NAME' => GetMessage('USERS_LIST_CAT_INACTIVE'),
        ],
    ];

    $arResult["FILTER"][] = ['id' => 'SHOW_USER', 'name' => GetMessage('USERS_LIST_CATEGORY'), 'type'=>'list', 'default' => true, 'items' => $arUserCats];
}

// prepare filter
$arFilter = [];
$filterOption = new Bitrix\Main\UI\Filter\Options($arResult['LIST_ID']);
$filterData = $filterOption->getFilter($arResult["FILTER"]);

foreach ($filterData as $k => $v) {
    switch($k)
    {
        case 'FIND':
            if (!empty($filterData['FIND'])) { $arFilter['NAME'] = "%".$filterData['FIND']."%"; };
        break;
        /*
         Раскомментировать для логики AND
        case 'UF_COMPETENTIES':

            break;
        */

        default:
            $arFilter[$k] = $v;
    }

}

// Соберём фильтр с логикой AND
/*if (!empty($filterData['UF_COMPETENTIES'])) {
    $andFilter['LOGIC'] = "AND";
    foreach ($filterData['UF_COMPETENTIES'] as $v) {
        $andFilter[] = [
            "UF_COMPETENTIES" => $v,
        ];
    }
    $arFilter[] = $andFilter;
}*/

// Категории пользоватлей Уволен/Экстранет/Приглашённые
$arParams["SHOW_USER"] = $arFilter['SHOW_USER'];
unset($arFilter['SHOW_USER']);

if (!$USER->CanDoOperation("edit_all_users") || !$arParams["SHOW_USER"] || empty($arParams["SHOW_USER"]))
	$arParams["SHOW_USER"] = "active";
if (!(CModule::IncludeModule('extranet') && CExtranet::IsExtranetSite()))  // from intranet
{
	if (!isset($arParams["SHOW_USER"]))
	{
		$arFilter['ACTIVE'] = 'Y';
	}
	else
	{
		switch ($arParams["SHOW_USER"])
		{
			case "fired":
                $arFilter['ACTIVE'] = 'N';
				break;
			case "inactive":
                $arFilter['ACTIVE'] = 'Y';
                $arFilter['LAST_LOGIN'] = false;
				break;
			case "extranet":
				if (CModule::IncludeModule('extranet'))
				{
					if (IsModuleInstalled("bitrix24")) {
                        $arFilter['ACTIVE'] = 'Y';
                        $arFilter['GROUPS_ID'] = CExtranet::GetExtranetUserGroupID();
                        $arFilter['!LAST_LOGIN'] = false;
                    } else {
						$arFilter['ACTIVE'] = 'Y';
					    $arFilter['GROUPS_ID'] = CExtranet::GetExtranetUserGroupID();
					}
				}
				break;
			case "active":
				if (IsModuleInstalled("bitrix24")) {
                    $arFilter['ACTIVE'] = 'Y';
                    $arFilter['!LAST_LOGIN'] = false;
                } else {
                    $arFilter['ACTIVE'] = 'Y';
                }
				break;
		}
		$arResult["SHOW_USER"] = $arParams["SHOW_USER"];
	}
}
else   //from extranet
{
	$arFilter["ACTIVE"] = "Y";
	//$arFilter["GROUPS_ID"] = array(CExtranet::GetExtranetUserGroupID());
	if ($arParams["EXTRANET_TYPE"] == "employees")
		$arFilter["!UF_DEPARTMENT"] = false;
	else
		$arFilter["UF_DEPARTMENT"] = false;
}

$onlineInterval = 180;
$userParams = array(
    'SELECT' => array('UF_COMPETENTIES','UF_DEPARTMENT','UF_POSITION', 'UF_PHONE_INNER'),
    'FIELDS' => array(
        'ID',
        'ACTIVE',
        'IS_ONLINE',
        'LOGIN',
        'LAST_LOGIN',
        'FULL_NAME',
        'NAME',
        'LAST_NAME',
        'SECOND_NAME',
        'EMAIL',
        'PERSONAL_MOBILE',
        'PERSONAL_PHONE',
        'WORK_COMPANY',
        'WORK_DEPARTMENT',
        'WORK_POSITION',
        'WORK_PHONE',
        'DETAIL_URL',

    ),
    'NAV_PARAMS' => $nav_params,
    'ONLINE_INTERVAL' => $onlineInterval
);

$userBy = array_keys($arResult['SORT']['sort']);
$userOrder = $arResult['SORT']['sort'][$userBy[0]];

$rsUsers = CUser::GetList(
    $userBy[0],
    $userOrder,
    $arFilter,
    $userParams
);

$nav->setRecordCount($rsUsers->selectedRowsCount());

while ($arUser = $rsUsers->GetNext()) {
    $arUserData = [];

    $arUserData['NAME'] = $GLOBALS["APPLICATION"]->IncludeComponent("bitrix:main.user.link",
        '',
        array(
            "ID" => $arUser['ID'],
            "HTML_ID" => "structure_list_".$arUser['ID'],
            "NAME" => $arUser['NAME'],
            "LAST_NAME" => $arUser['LAST_NAME'],
            "SECOND_NAME" => $arUser['SECOND_NAME'],
            "LOGIN" => $arUser['LOGIN'],
            "PROFILE_URL" => $arUser['DETAIL_URL'],
            "PATH_TO_SONET_MESSAGES_CHAT" => $arParams["PM_URL"],
            "PATH_TO_CONPANY_DEPARTMENT" => $arParams["~PATH_TO_CONPANY_DEPARTMENT"],
            "PATH_TO_VIDEO_CALL" => $arParams["~PATH_TO_VIDEO_CALL"],
            "USE_THUMBNAIL_LIST" => "N",
            "DATE_TIME_FORMAT" => $arParams["DATE_TIME_FORMAT"],
            "SHOW_LOGIN" => false,
            "DO_RETURN" => "Y",
        ),
        false
        , array("HIDE_ICONS" => "Y")
    );

   // Список департаментов и должность
    $bFirst = true;
    $str = '';

    $str = ( !empty($arUser['WORK_POSITION']) ? GetMessage('USERS_LIST_POSITION').": ".$arUser['WORK_POSITION']."<br>".GetMessage('USERS_LIST_DEPT').": " : GetMessage('USERS_LIST_DEPT').": " );

    if (is_array($arUser['UF_DEPARTMENT']) && count($arUser['UF_DEPARTMENT']) > 0)
    {
        foreach ($arUser['UF_DEPARTMENT'] as $dept_id)
        {
            if (!$bFirst) $str .= ', ';
            else $bFirst = false;

            $str .= '<a href="/company/structure.php?set_filter_structure=Y&structure_UF_DEPARTMENT='.$dept_id.'">'.htmlspecialcharsbx($arResult['DEPARTMENTS'][$dept_id]['NAME']).'</a>';
        }

        $arUserData['DEPT'] = $str;
    }
    else
        $arUserData['DEPT'] = '';

    // Контакты пользователя
    foreach ($arUser as $fkey => $user_field) {
        if (!empty($user_field)) {
            switch($fkey)
            {
                case 'EMAIL':
                    $arUserData['CONTACTS'] .= GetMessage('USERS_LIST_EMAIL').': <a href="mailto:'.urlencode($user_field).'">'.htmlspecialcharsbx($user_field).'</a><br>';
                    break;

                case 'PERSONAL_PHONE':
                    $arUserData['CONTACTS'] .= GetMessage('USERS_LIST_PERSONAL_PHONE').': <a href="mailto:'.urlencode($user_field).'">'.htmlspecialcharsbx($user_field).'</a><br>';
                    break;

                case 'PERSONAL_MOBILE':
                    $arUserData['CONTACTS'] .= GetMessage('USERS_LIST_PERSONAL_MOBILE').': <a href="mailto:'.urlencode($user_field).'">'.htmlspecialcharsbx($user_field).'</a><br>';
                    break;

                case 'WORK_PHONE':
                    $arUserData['CONTACTS'] .= GetMessage('USERS_LIST_WORK_PHONE').': <a href="mailto:'.urlencode($user_field).'">'.htmlspecialcharsbx($user_field).'</a><br>';
                    break;

                case 'UF_PHONE_INNER':
                    $arUserData['CONTACTS'] .= GetMessage('USERS_LIST_PHONE_INNER').': <a href="mailto:'.urlencode($user_field).'">'.htmlspecialcharsbx($user_field).'</a><br>';
                    break;
            }
        }
    }

    // Компетенции пользователя
    $bFirst = true;
    $str = '';

    if (!empty($arUser['UF_COMPETENTIES'])) {
        if (is_array($arUser['UF_COMPETENTIES']) && count($arUser['UF_COMPETENTIES']) > 0)
        {
            foreach ($arUser['UF_COMPETENTIES'] as $comp_id)
            {
                if (!$bFirst) $str .= ', ';
                else $bFirst = false;

                $str .= $arResult['COMPETENTIES'][$comp_id]['NAME'];
            }

            $arUserData['COMP'] = $str;
        }
        elseif (!is_array($arUser['UF_COMPETENTIES'])) {
            $arUserData['COMP'] = $arResult['COMPETENTIES'][intval($arUser['UF_COMPETENTIES'])]['NAME'];
        }
        else
            $arUserData['COMP'] = '';
    }

    $arResult['ELEMENTS_ROWS'][] = [
        'data' => [
            'ID' => $arUser['ID'],
            'NAME' => $arUserData['NAME'],
            'WORK_POSITION' => $arUserData['DEPT'],
            'CONTACTS' => $arUserData['CONTACTS'],
            'COMPETENTIES' => $arUserData['COMP'],
        ],
    ];
}

$this->IncludeComponentTemplate();