<?php

use Bitrix\Iblock\IblockTable;
use Bitrix\Main\Localization\Loc;

\Bitrix\Main\Loader::includeModule('calendar');

$arResult['GRID_ID'] = "program_choose_event_date_{$arParams['PROGRAM_ID']}";

//region init columns of table
$arResult['COLUMNS'] = [
    ['id' => 'DATE', 'name' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_EVENT_DATE_GRID_HEADER_DATE'), 'default' => true],
    ['id' => 'PLACE', 'name' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_EVENT_DATE_GRID_HEADER_PLACE'), 'default' => true],
    ['id' => 'HOST', 'name' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_EVENT_DATE_GRID_HEADER_HOST'), 'default' => true],
];
//end region

//region init table data
$arResult['GRID_ROWS'] = [];

$iblockEventsEntity = IblockTable::compileEntity('IthiveIprEvents');
$query = $iblockEventsEntity->getDataClass()::query()
    ->setSelect([
        'ID', 'NAME', 'LINK_EVENT', 'PLACE', 'HOST'
    ])
    ->setFilter(['ACTIVE' => 'Y', 'ID' => $arParams['EVENT_ID']]);
$eventsCollection = \Bitrix\Main\ORM\Query\QueryHelper::decompose($query, true, true);

$arEvent = [];
foreach ($eventsCollection as $event) {
    $arEvent = [
        'ID' => $event->getId(),
        'LINK_EVENT' => explode('|', $event->getLinkEvent()->getValue())
    ];

    $arResult['PAGE_TITLE'] = Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_EVENT_DATE_PAGE_TITLE', ['#EVENT_NAME#' => $event->getName()]);
    $arResult['HOST'] = '';
    $arResult['PLACE'] = $event->getPlace()->getValue();

    if (!empty($event->getHost()->getValue())) {
        $userId = $event->getHost()->getValue();
        $arUser = CUser::GetByID($userId)->fetch();
        $userFullName = CUser::FormatName(\CSite::GetNameFormat(), $arUser, true, false);
        $arResult['HOST'] = $userFullName;
    }

}

$dateTime = new \Bitrix\Main\Type\DateTime();
$arCalEvents = \Bitrix\Calendar\Internals\EventTable::getList([
    'select' => ['ID', 'NAME', 'DATE_FROM'],
    'filter' => ['ID' => $arEvent['LINK_EVENT'], '>=DATE_FROM' => $dateTime]
]);

foreach ($arCalEvents as $arCalEvent) {
    $arResult['GRID_ROWS'][] = [
        'data' => [
            'ID' => $arCalEvent['ID'],
            'DATE' => $arCalEvent['DATE_FROM'],
            'PLACE' => $arResult['PLACE'],
            'HOST' => $arResult['HOST']
        ],
        'default_action' => [
            'title' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_EVENT_DATE_GRID_ACTIONS_CHOOSE'),
            'onclick' => "BX.Ithive.IPR.IprAddCompetenceAction.EventDate.saveEvent({$arCalEvent['ID']}, '{$arCalEvent['DATE_FROM']}')"
        ],
        'actions' => [
            [
                'text' => Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_EVENT_DATE_GRID_ACTIONS_CHOOSE'),
                'onclick' => "BX.Ithive.IPR.IprAddCompetenceAction.EventDate.saveEvent({$arCalEvent['ID']}, '{$arCalEvent['DATE_FROM']}')"
            ]
        ],
    ];
}
//end region