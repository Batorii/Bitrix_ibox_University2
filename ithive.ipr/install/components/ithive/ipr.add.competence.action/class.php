<?php

use Bitrix\Main;
use Bitrix\Main\ArgumentException;
use Bitrix\Main\Config\Option;
use Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Engine\Contract\Controllerable;
use Bitrix\Iblock\Elements\ElementProgramTemplatesTable;
use Bitrix\Main\ObjectPropertyException;
use Bitrix\Main\ORM\Fields\Relations\Reference;
use Bitrix\Main\ORM\Query\Join;
use Bitrix\Main\SystemException;

/**
 * @global CUser $USER
 * @global CMain $APPLICATION
 */

Loc::loadMessages(__FILE__);

class IprAddCompetenceAction extends \CBitrixComponent implements Controllerable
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
     * @return mixed|void|null
     */
    public function executeComponent()
    {
        $this->arResult['OTHERS_MENTORS'] = $this->getUsedActionsIdByType();
        $this->arResult['PROGRAM_USED_ACTIONS'] = [];

        if (!empty($this->arResult['OTHERS_MENTORS'])) {
            foreach ($this->arResult['OTHERS_MENTORS'] as $value) {
                $this->arResult['PROGRAM_USED_ACTIONS'][] = $value['ACT_ID_VALUE'];
            }
        }

        $this->includeComponentTemplate();
    }

    /**
     * @return array
     */
    private function getProgramCompIdList(): array
    {
        $result = [];

        $resCompList = \Bitrix\Iblock\Elements\ElementIthiveIprCompetenceInIprTable::getList([
            'select' => ['ID'],
            'filter' => ['IPR.VALUE' => $this->arParams['PROGRAM_ID']],
        ]);
        while ($comp = $resCompList->fetch()) {
            $result[] = $comp['ID'];
        }

        return $result;
    }

    /**
     * @return array
     */
    private function getUsedActionsIdByType(): array
    {
        $result = [];
        $programCompList = $this->getProgramCompIdList();

        $resUsedActions = \Bitrix\Iblock\Elements\ElementIthiveIprActionsTable::getList([
            'select' => ['ID', 'ACT_ID_' => 'ACT_ID'],
            'filter' => ['COMP.VALUE' => $programCompList, 'TYPE.ITEM.XML_ID' => $this->getTemplateName()],
        ]);

        while ($action = $resUsedActions->fetch()) {
            $result[$action['ID']] = $action;
            $result[$action['ID']]['ACT_ID_VALUE'] = (int) $action['ACT_ID_VALUE'];
        }

        return array_unique($result);
    }

    /**
     * @param $entity
     * @param $filter
     * @return int
     * @throws ArgumentException
     * @throws ObjectPropertyException
     * @throws SystemException
     */
    public function getQueryTotalCount($entity, $filter): int
    {
        $query = $entity->getDataClass()::query()
            ->addSelect('ID')
            ->setFilter($filter)
            ->countTotal(true);

        return \Bitrix\Main\ORM\Query\QueryHelper::decompose($query, true, true)->count();
    }

    /**
     * @param array $collection
     * @param array $sort
     * @return void
     */
    public function sortCollection(array &$collection, array $sort): void
    {
        if (!empty($sort)) {
            foreach ($sort as $fieldName => $sortType) {
                $fieldName = 'get' . ucfirst(mb_strtolower($fieldName));

                if ($sortType === 'asc') {
                    usort($collection, function ($first, $second) use ($fieldName) {
                        return strtolower($first->$fieldName()) > strtolower($second->$fieldName());
                    });
                } else {
                    usort($collection, function ($first, $second) use ($fieldName) {
                        return strtolower($first->$fieldName()) < strtolower($second->$fieldName());
                    });
                }
            }
        }
    }


}
