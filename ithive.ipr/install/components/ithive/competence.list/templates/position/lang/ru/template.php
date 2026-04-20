<?php

if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
    die();
}

# region Header
$MESS['COMPETENCES'] = 'Компетенции';
$MESS['COMPETENCES_PROPERTIES'] = 'Обязательность';
$MESS['COMPETENCES_PROPERTIES_360'] = 'Обязательность, вес, уровень владения';
$MESS['COMPETENCES_HINT'] = '
Ниже, для активных компетенций задаётся обязательна ли она для текущего профиля позиции или рекомендуема. 
В случае если в системе установлен модуль Оценка 360,
то появляется возможность задавать требуемый уровень владения компетенцией.
В случае если у компетенции заданы индикаторы, то уровень владения задаётся через них.
Если у индикаторов заданы веса, то здесь они выводятся в качестве дополнительной информации.
';
# endregion

# region Current template
$MESS['IPR_POSITION_EDIT_LEVEL_RECOMMENDED'] = 'Рекомендуемая';
$MESS['IPR_POSITION_EDIT_LEVEL_REQUIRED'] = 'Обязательная';
$MESS['IPR_POSITION_EDIT_WEIGHT'] = 'Вес:';
$MESS['IPR_POSITION_EDIT_POINT'] = 'Баллы:';
$MESS['IPR_POSITION_POINT_MODE_GENERAL_INDICATOR_HINT'] = 'Задайте уровень владения компетенцией для сотрудника работающего в этой должности';
$MESS['IPR_POSITION_WEIGHT_MODE_GENERAL_INDICATOR_HINT'] = 'Средневзвешенное значение уровня владения компетенцией на основе значений заданных у индикаторов';
$MESS['IPR_POSITION_WEIGHT_MODE_VALUE_INDICATOR_HINT'] = 'Задайте уровень проявленности индикатора для сотрудника работающего в этой должности';
# endregion