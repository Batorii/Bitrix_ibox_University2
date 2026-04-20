<?php
$MESS['IIE_NAME'] = 'Компетенция';
$MESS['IIE_POINTS'] = 'Вес/баллы';
$MESS['IIE_SETTINGS'] = 'Настройки';
$MESS['POINTS_1'] = 'балл';
$MESS['POINTS_2'] = 'балла';
$MESS['POINTS_5'] = 'баллов';
$MESS['IIE_ENABLE_POINTS'] = 'Вместо веса у индикаторов баллы';
$MESS['IIE_MULTIPLE_SELECT_VALUE'] = 'Множественный выбор индикаторов (для суммирования баллов)';
$MESS['IIE_SCALE_SCORE_VALUE'] = 'Оценка индикаторов производится по шкале';
$MESS['IIE_SETTINGS_ROW'] = <<<HTML
<div class="ui-settings-row">
    <input type="checkbox" disabled="disabled" #CHECKBOX_ATTRS#> 
    <div class="ui-settings-label">#LABEL#</div>
</div>
HTML;
$MESS['IIE_COMPETENCY_ROW'] = <<<HTML
<div class="ui-competency-row">
    #COMPETENCY_HTML#
    <div class="ui-competency-name-container">
        <div class="ui-competency-name">
            <a href='/university/competenties/#ID#/' target='_blank'>#NAME#</a>
        </div>
    </div>
</div>
HTML;
$MESS['IIE_COMPETENCY_EDITABLE_ROW'] = <<<HTML
<div class="ui-competency-row editable">
    #COMPETENCY_HTML#
    <div class="ui-competency-name-container">
        <div class="ui-competency-name">
            <a href='/university/competenties/#ID#/' target='_blank'>#NAME#</a>
        </div>
        <span>Редактируемая компетенция</span>
    </div>
</div>
HTML;