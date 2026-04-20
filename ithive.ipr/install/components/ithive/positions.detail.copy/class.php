<?

use Bitrix\Iblock\Elements\ElementIthiveCompetentiesTable;
use Bitrix\Iblock\Elements\ElementIthiveIprPositionsTable;
use \Bitrix\Main;
use Bitrix\Main\Config\Option;
use \Bitrix\Main\Localization\Loc;
use Bitrix\Main\Engine\Contract\Controllerable;
use Bitrix\Main\ORM\Fields\Relations\Reference;
use Bitrix\Main\ORM\Query\Join;
use IPR\Action;
use IPR\Position;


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
		$this->arResult['STEP'] = 1;
		$this->getPositionInfo();
		if ($_POST['COPY_POSITION'] > 0)
		{
			$this->arResult['STEP'] = 2;
		}

		if ($this->arResult['STEP'] === 2)
		{
			$this->getCopyPositionInfo();
			$this->arResult["COMPITENTION_LIST"] = $this->getCompitentionsList();
		} else
		{
			$this->arResult["POSITION_LIST"] = $this->getPositionsList();
		}
		$this->arResult["CAN_EDIT"] = Action::checkUserIPRGroupOrAdmin();
		$this->includeComponentTemplate();
	}

	/**
	 * @throws \Bitrix\Main\ArgumentException
	 * @throws \Bitrix\Main\ObjectPropertyException
	 * @throws \Bitrix\Main\SystemException
	 */
	function getCopyPositionInfo()
	{
		$this->arResult['COPY_POSITION'] = Position::GetByID($_POST['COPY_POSITION']);
	}

	function getPositionInfo()
	{
		$this->arResult['POSITION'] = Position::GetByID($this->arParams['ID']);
	}

	/**
	 * @return array
	 * @throws \Bitrix\Main\ArgumentNullException
	 * @throws \Bitrix\Main\ArgumentOutOfRangeException
	 */
	function getCompitentionsList()
	{
		global $USER_FIELD_MANAGER;
		//region get elements compitention
		$arItems = [];
		$oldReq = $this->arResult['POSITION']['PROPERTIES']['COMP_REQ']['VALUE']?:[];
		$oldRecom= $this->arResult['POSITION']['PROPERTIES']['COMP_RECOM']['VALUE']?:[];
		$copyReq = $this->arResult['COPY_POSITION']['PROPERTIES']['COMP_REQ']['VALUE']?:[];
		$copyRecom = $this->arResult['COPY_POSITION']['PROPERTIES']['COMP_RECOM']['VALUE']?:[];
		$iblockId = Option::get("ithive.ipr", "ipr_iblock_competenties");
		$entity = \Bitrix\Iblock\Model\Section::compileEntityByIblock((int)$iblockId);
        $colors = $this->getSectionColor($iblockId);
		$productIterator = ElementIthiveCompetentiesTable::getList([
            'order' => ['SORT' => 'ASC', 'NAME' => 'ASC'],
            'select' => ['ID', 'NAME', 'IBLOCK_SECTION_ID', 'PREVIEW_TEXT', 'COLOR'=>'SECTION.UF_COLOR'],
			'filter' => [
				'=ACTIVE' => 'Y',
				'ID' => array_merge($copyReq, $copyRecom)
			],
			'runtime' => [
				new Reference('SECTION', $entity, Join::on('this.IBLOCK_SECTION_ID', 'ref.ID'))
			],
		]);
		while ($arItem = $productIterator->fetch())
		{
			$arItem['POSITION_LEVEL'] = 0;
			$arItem['OLD_POSITION_LEVEL'] = 0;
			if (in_array($arItem['ID'], $oldReq))
			{
				$arItem['OLD_POSITION_LEVEL'] = 2;
			} elseif (in_array($arItem['ID'], $oldRecom))
			{
				$arItem['OLD_POSITION_LEVEL'] = 1;
			}
			if (!$arItem['OLD_POSITION_LEVEL'])
			{
				if (in_array($arItem['ID'], $copyReq))
				{
					$arItem['POSITION_LEVEL'] = 2;
				} elseif (in_array($arItem['ID'], $copyRecom))
				{
					$arItem['POSITION_LEVEL'] = 1;
				}
			}else{
				$arItem['POSITION_LEVEL'] = $arItem['OLD_POSITION_LEVEL'];
			}
            if (empty($arItem['COLOR'])) {
                $arItem['COLOR'] = $this->checkColor($arItem['IBLOCK_SECTION_ID'], $colors);
            }

			$arItems[$arItem['ID']] = $arItem;
		}
		//endregion

		return $arItems;
	}

    function getSectionColor($iblockId)
    {
        $entity = \Bitrix\Iblock\Model\Section::compileEntityByIblock((int)$iblockId);
        $sections = $entity::getList([
            'select' => ['ID', 'IBLOCK_SECTION_ID', 'UF_COLOR'],
            'filter' => ['IBLOCK_ID' => $iblockId]
        ]);
        $colors = [];
        while ($section = $sections->fetch()) {
            $colors[$section['ID']] = $section;
        }
        return $colors;
    }

    function checkColor($id, $colors)
    {
        if (empty($colors[$id]['UF_COLOR'])) {
            if ($colors[$id]['IBLOCK_SECTION_ID']) {
                return $this->checkColor($colors[$id]['IBLOCK_SECTION_ID'], $colors);
            } else {
                return '';
            }
        } else {
            return $colors[$id]['UF_COLOR'];
        }
    }


	function getPositionsList()
	{
		//region get section compitention
		$arSections = [];
		$iblock = $this->arParams['IBLOCK_ID'];
		$rsSection = \CIBlockSection::GetTreeList(
			['IBLOCK_ID' => $iblock,
				'=ACTIVE' => 'Y'],
			['ID', 'CODE', 'NAME', 'DEPTH_LEVEL', 'IBLOCK_SECTION_ID']
		);

		while ($arSection = $rsSection->fetch())
		{
			$arSections[$arSection["ID"]] = $arSection;
		}
		//endregion

		//region get elements compitention
		$arItems = [];
		$productIterator = ElementIthiveIprPositionsTable::getList([
			'select' => ['ID', 'NAME', 'IBLOCK_SECTION_ID', 'PREVIEW_TEXT'],
			'filter' => ['=ACTIVE' => 'Y', '!ID' => $this->arParams['ID']]
		]);
		while ($arItem = $productIterator->fetch())
		{
			$arItems[$arItem['IBLOCK_SECTION_ID']][$arItem['ID']] = $arItem;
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
		$fields = [
			'COMP_RECOM' => [],
			'COMP_REQ' => []
		];
		if (is_array($DATA['COMPITENTION']) && $DATA['POSITION_ID'] && $DATA['IBLOCK_ID'])
		{
			foreach ($DATA['COMPITENTION'] as $compId => $value)
			{
				if ($value > 1)
				{
					$fields['COMP_REQ'][] = $compId;
				} elseif ($value > 0)
				{
					$fields['COMP_RECOM'][] = $compId;
				}
			}
		}
		CUserOptions::SetOption('test', 'test', $DATA['COMPITENTION']);
		CIBlockElement::SetPropertyValuesEx($DATA['POSITION_ID'], $DATA['IBLOCK_ID'], $fields);
	}
}
