<?

use \Bitrix\Main;
use Bitrix\Main\Config\Option;
use \Bitrix\Main\Localization\Loc;
use Bitrix\Main\Engine\Contract\Controllerable;
use IPR\Action;


if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

/**
 * @global CUser $USER
 * @global CMain $APPLICATION
 */

Loc::loadMessages(__FILE__);

class IPRCompetentiesEdit extends \CBitrixComponent implements Controllerable
{
    protected $avatarSize = array('width' => 42, 'height' => 42);

    /**
     * @return array
     */
    public function configureActions()
    {
        return [
            'saveCompetenties' => [
                'prefilters' => [],
            ],
        ];
    }


    /**
     * @return mixed|void|null
     * @throws \Bitrix\Main\ArgumentException
     * @throws \Bitrix\Main\ArgumentNullException
     * @throws \Bitrix\Main\ArgumentOutOfRangeException
     * @throws \Bitrix\Main\ObjectPropertyException
     * @throws \Bitrix\Main\SystemException
     */
    public function executeComponent()
    {
        $this->getUserInfo();
        $this->arResult["COMPITENTION_LIST"] = $this->getCompitentionsList();
        $this->arResult["CAN_EDIT"] = Action::checkUserIPRGroupOrAdmin();
        $this->includeComponentTemplate();
    }

    /**
     * @throws \Bitrix\Main\ArgumentException
     * @throws \Bitrix\Main\ObjectPropertyException
     * @throws \Bitrix\Main\SystemException
     */
    function getUserInfo()
    {
        $arUser = Main\UserTable::getRow(
            [
                'filter' => ['ID' => $this->arParams['USER_ID']],
                'select' => [
                    'NAME', 'ID', 'LOGIN', 'LAST_NAME', 'SECOND_NAME', 'UF_COMP_SUPPORT', 'UF_COMPETENTIES'
                ]
            ]);
        $arUser['FORMAT_NAME'] = CUser::FormatName(CSite::GetNameFormat(), $arUser, true);
        $this->arResult['USER'] = $arUser;
    }

    /**
     * @return array
     * @throws \Bitrix\Main\ArgumentNullException
     * @throws \Bitrix\Main\ArgumentOutOfRangeException
     */
    function getCompitentionsList()
    {
        //region get section compitention
        $arSections = [];
        $iblock = Option::get("ithive.ipr", "ipr_iblock_competenties");
        $rsSection = \CIBlockSection::GetTreeList(
            ['IBLOCK_ID' => $iblock,
                '=ACTIVE' => 'Y'],
            ['ID', 'CODE', 'NAME', 'DEPTH_LEVEL', 'UF_COLOR', 'IBLOCK_SECTION_ID']
        );

        while ($arSection = $rsSection->fetch())
        {
            if(!$arSection['UF_COLOR']){
                $arSection['UF_COLOR'] =  $arSections[$arSection["IBLOCK_SECTION_ID"]]['UF_COLOR'];
            }
            $arSections[$arSection["ID"]] = $arSection;
        }

        foreach ($arSections as $key => $value) {
            if ($value["IBLOCK_SECTION_ID"] && !$arSections[$value["IBLOCK_SECTION_ID"]]) {
                unset($arSections[$key]);
            }
        }
        //endregion
        $arBinds = [];
        $rsBinds = \Bitrix\Iblock\SectionElementTable::getList(['filter'=>['IBLOCK_SECTION_ID'=>array_keys($arSections)]]);
        while($bind = $rsBinds->fetch()){
            $arBinds[$bind['IBLOCK_ELEMENT_ID']][] = $bind['IBLOCK_SECTION_ID'];
        }
        //region get elements compitention
        $arItems = [];
        $productIterator = \Bitrix\Iblock\Elements\ElementIthiveCompetentiesTable::getList(array(
            'order' => ['SORT' => 'ASC', 'NAME' => 'ASC'],
            'select' => array('ID', 'NAME', 'PREVIEW_TEXT'),
            'filter' => array('=ACTIVE' => 'Y')
        ));
        while ($arItem = $productIterator->fetch())
        {
            $arItem['USER_LEVEL'] = 0;
            if (in_array($arItem['ID'], $this->arResult['USER']['UF_COMP_SUPPORT']))
            {
                $arItem['USER_LEVEL'] = 2;
            } elseif (in_array($arItem['ID'], $this->arResult['USER']['UF_COMPETENTIES']))
            {
                $arItem['USER_LEVEL'] = 1;
            }
            $number = 1;
            foreach ($arBinds[$arItem['ID']] as $sectionId){
                $arItem['NUMBER'] = $number;
                $arItems[$sectionId][$arItem['ID']] = $arItem;
                $number++;
            }
        }
        //endregion

        foreach ($arSections as &$arSection)
        {
            if ($arItems[$arSection["ID"]])
            {
                $arSection["ITEMS"] = $arItems[$arSection["ID"]];
            }
            if ($arSection['IBLOCK_SECTION_ID'] > 0)
            {
                $arSections[$arSection['IBLOCK_SECTION_ID']]['CHILDREN'][] = $arSection["ID"];
            }
        }

        unset($arSection);
        unset($arItems);
        return $arSections;
    }

    /**
     * @param $DATA
     */
    public static function saveCompetentiesAction($DATA)
    {
        global $USER_FIELD_MANAGER;
        $fields = [
            'UF_COMPETENTIES' => [],
            'UF_COMP_SUPPORT' => []
        ];
        if (is_array($DATA['COMPITENTION']) && $DATA['USER_ID'])
        {
            foreach ($DATA['COMPITENTION'] as $compId => $value)
            {
                if ($value > 1)
                {
                    $fields['UF_COMP_SUPPORT'][] = $compId;
                    $fields['UF_COMPETENTIES'][] = $compId;
                } elseif ($value > 0)
                {
                    $fields['UF_COMPETENTIES'][] = $compId;
                }
            }
            $USER_FIELD_MANAGER->Update('USER', $DATA['USER_ID'], $fields);
        }
    }
}
