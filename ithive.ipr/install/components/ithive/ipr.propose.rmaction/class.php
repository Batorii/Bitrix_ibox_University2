<?php

use Bitrix\Iblock\IblockTable;
use Bitrix\Main\Engine\Contract\Controllerable;

class IprProposeRmaction extends \CBitrixComponent implements Controllerable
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
        $this->includeComponentTemplate();
    }

    public function proposeRmactionAction($formData)
    {
        $newElId = 0;

        if ((isset($formData['name']) && !empty($formData['name'])) &&
            (isset($formData['description']) && !empty($formData['description'])))
        {
            //TODO: here is a problem with D7 in postgresql. Awaiting a fix from vendor
            // as temporary solution will use old API CIblockElement Add();
            $el = new CIBlockElement;
            $arLoadProductArray = Array(
                'IBLOCK_SECTION_ID' => false, // element placed in root of iblock
                'IBLOCK_ID' => \Bitrix\Iblock\Elements\ElementIthiveIprRmactionsTable::getEntity()->getIblock()->getId(),
                'NAME' => $formData['name'],
                'PREVIEW_TEXT' => $formData['description'],
            );
            $newElId = $el->Add($arLoadProductArray);

            if ($newElId) {
                global $USER;
                $iblockId = \Bitrix\Iblock\Elements\ElementIthiveIprRmactionsTable::getEntity()->getIblock()->getId();
                \CIBlockElement::SetPropertyValuesEx($newElId, $iblockId, [
                    'PRIVATE' => $USER->GetID(),
                ]);
            }
        }

        return ['ID' => $newElId];
    }

}
