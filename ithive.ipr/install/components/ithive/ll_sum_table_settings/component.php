<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Config\Option;
use \Bitrix\Main\Loader;
use Bitrix\Main\Page\Asset;

$requiredModules = ['learning', 'main'];

foreach ($requiredModules as $requiredModule) {
    if (!Loader::includeModule($requiredModule)) {
        ShowError(GetMessage("F_NO_MODULE"));
        return 0;
    }
}

global $USER, $APPLICATION;
if (!$USER->IsAdmin() && !in_array($arParams['USER_GROUP_ID'], CUser::GetUserGroup($USER->GetID()))) {
    echo GetMessage("LL_SUM_TABLE_RIGHTS_ERROR");
    return false;
}


\CJSCore::Init(['jquery']);
Asset::getInstance()->addJs($this->GetPath() . '/templates/.default/chosen/chosen.jquery.min.js');
Asset::getInstance()->addCss($this->GetPath() . '/templates/.default/chosen/chosen.css');

$depIblockId = Option::get('intranet', 'iblock_structure');

if ($_POST['save'] && !empty($_POST['dep'])) {
    $arSaveDeps = $_POST['dep'];
    global $USER_FIELD_MANAGER;
    foreach ($arSaveDeps as $depId => $arDep) {
        $arFields = [
            'UF_ACT_LL_TBL' => $arDep['active'],
            'UF_POS_LL_TBL' => serialize($arDep['position'])
        ];
        $USER_FIELD_MANAGER->Update('IBLOCK_' . $depIblockId . '_SECTION', $depId, $arFields);
    }
}

global $USER;
$arDepFilter['IBLOCK_ID'] = $depIblockId;
$arUsersFilter = ['!UF_DEPARTMENT' => false, 'ACTIVE' => 'Y'];

$nav = new \Bitrix\Main\UI\PageNavigation("nav-sum-ll");
$nav->allowAllRecords(true)
    ->setPageSize(15)
    ->initFromUri();

$nav->allowAllRecords(false);

//выборка структуры компании
$entity = \Bitrix\Iblock\Model\Section::compileEntityByIblock($depIblockId);
$resDep = $entity::getList(
    [
        'select' => ['ID', 'NAME', 'UF_ACT_LL_TBL', 'UF_POS_LL_TBL'],
        'filter' => $arDepFilter,
        'count_total' => true,
        'offset' => $nav->getOffset(),
        'limit' => $nav->getLimit(),
    ]
);
$nav->setRecordCount($resDep->getCount());
while ($arDep = $resDep->fetch()) {
    if ($arDep['UF_POS_LL_TBL']) {
        $arDep['UF_POS_LL_TBL'] = array_filter(unserialize($arDep['UF_POS_LL_TBL']));
    }
    $arResult['DEPARTMENTS'][$arDep['ID']] = $arDep;
}

$arResult['NAV'] = $nav;

//—бор всех вариантов должностей
$arResult['POSITIONS'] = [];
$resUser = \Bitrix\Main\UserTable::getList([
    'select' => ['ID', 'WORK_POSITION', 'UF_DEPARTMENT'],
    'order' => ['ID' => 'DESC']
]);
while ($arUser = $resUser->fetch()) {
    if (!empty($arUser['WORK_POSITION']) && !empty($arUser['UF_DEPARTMENT'])) {
        foreach ($arUser['UF_DEPARTMENT'] as $depId) {
            if (empty($arResult['DEPARTMENTS'][$depId]['POSITIONS'])) $arResult['DEPARTMENTS'][$depId]['POSITIONS'] = [];
            if (!in_array(strtolower($arUser['WORK_POSITION']), $arResult['DEPARTMENTS'][$depId]['POSITIONS'])
                && isset($arResult['DEPARTMENTS'][$depId])
            ) {
                $arResult['DEPARTMENTS'][$depId]['POSITIONS'][] = strtolower($arUser['WORK_POSITION']);
            }
        }
    }
}

$this->IncludeComponentTemplate();
