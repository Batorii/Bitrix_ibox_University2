<?php
use IPR\CourcesRatingTable;
/** @var array $arResult */
/** @var array $arParams */
/** @var CMain $APPLICATION */

// region Get ratting data
$arResult['RATING_DATA'] = [];
$res = CourcesRatingTable::getList([
    'filter' => [
        'COURSE_ID' => $arParams['ENTITY_ID']
    ],
    'select' => [
        'ID',
        'SCORE',
        'USER_ID'
    ]
]);
while ($row = $res->fetch())
{
    $arResult['RATING_DATA'][$row['USER_ID']] = $row;
}
// endregion
