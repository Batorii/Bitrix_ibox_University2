<?php

use Bitrix\Main\Localization\Loc;

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

CJSCore::Init(['ui.fontawesome4', 'ui.hint']);
$this->addExternalCss("/bitrix/assets/ithive.ipr/fontawesome6/css/all.css");

/**
 * @var array $arResult
 * @var array $arParams
 */

if (!$arResult['ITEMS']) {
    return;
}
?>
<div class="program-competencies-icons-block">
<?php
$counterCompetence = 0;
for ($i = 0; $i < $arResult['ITEMS_TO_SHOW']; $i++) :
    $competence = $arResult['ITEMS'][$i];
    $additionalClass = $competence['ICON_CODE'] ? '' : 'os';
    $style = "";
    if (!empty($competence['ICON_COLOR_1'])) {
        $style = "border: solid 1px " . $competence['ICON_COLOR_1'] . "; ";

        if (!empty($competence['ICON_COLOR_2'])) {
            $style .= "background: conic-gradient(from 180deg at 50% 50%, " . $competence["ICON_COLOR_1"] . " 0deg, " . $competence["ICON_COLOR_2"] . " 360deg);";
        }
    }

    ?>
    <div <? if (!empty($style)) echo "style='" . $style . "'" ?> class="competence-icon-block <?=$i > 0 ? 'superposition' : ''?>" title="<?=$competence['NAME']?>">
        <div class="fa fa-lg <? if (!empty($competence['ICON_COLOR_2'])) echo " white-icon" ?> <?=$additionalClass?> <?=$competence['ICON_CODE'] ?: 'without-icon'?>"><?=$competence['SHORT_NAME']?></div>
    </div>
<?php endfor; ?>
<?php if ($arResult['HIDDEN_ITEMS_COUNT']) : ?>
    <div class="dash"><?=Loc::getMessage('PERSONAL_CABINET_PROGRAM_INFO_COMPETENCIES_DASH')?></div>
    <div class="competence-icon-block others">
        <div>+<?=$arResult['HIDDEN_ITEMS_COUNT']?></div>
    </div>
<?php endif; ?>
</div>