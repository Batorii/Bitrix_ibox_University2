<?php if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();?>

<?php

use Bitrix\Main\Localization\Loc;
use \Bitrix\Main\Page\Asset;
CJSCore::Init(['ui.fontawesome4', 'ui.hint']);
Asset::getInstance()->addCss("/bitrix/assets/ithive.ipr/fontawesome6/css/all.css");

?>

<? if ($arParams["HEADER_SHOW"] !== "N") {?>
<div class="program-competencies-icons-header">
    <div class="program-competencies-header-count"><?=Loc::getMessage("PERSONAL_CABINET_PROGRAM_INFO_COMPETENCIES_COMPETENCIES")?> (<?=$arResult["COUNT_COMPLETED_AND_EVALUATED_COMPETENCE"]?>/<?=count($arResult["PROGRAM_COMPETENCIES"])?>)</div>
    <a href="/company/personal/user/<?=$arParams["USER_ID"]?>/ipr/show/<?=$arParams["PROGRAM_ID"]?>/" class="program-competencies-header-program-link"><?=Loc::getMessage("PERSONAL_CABINET_PROGRAM_INFO_COMPETENCIES_OPEN")?></a>
</div>
<?}?>

<div class="program-competencies-icons-block">
    <?php
    $counterCompetence = 0;
    foreach ($arResult["PROGRAM_COMPETENCIES"] as $competence) {
        ++$counterCompetence;
        if ($counterCompetence > 5) {
            continue;
        }

        $additionalClass = $competence["ICON_CODE"] ? '' : 'os';

        $iconPrefix = 'fa';
        if (!empty($competence["ICON_CODE"])) {
            $competence["ICON_CODE"] .= ' fa-lg';
        }
        ?>

        <?php if ($competence["STATUS"] === "COMPLETED_AND_EVALUATED"){?>
            <div style="border: solid 1px <?=$competence["ICON_COLOR_1"]?>; background: conic-gradient(from 180deg at 50% 50%, <?=$competence["ICON_COLOR_1"]?> 0deg, <?=$competence["ICON_COLOR_2"]?> 360deg);"
                 class="competence-icon-block <?=$counterCompetence > 1 && $counterCompetence < 6 ? "superposition" : ""?>"
                 title="<?=$competence["NAME"]?>"
            >
                <div class="<?=$iconPrefix?> <?=$additionalClass?> <?=$competence["ICON_CODE"]?> fa-lg white-icon">
                    <?=$competence["SHORT_NAME"]?>
                </div>
            </div>
        <?}?>

        <?php if ($competence["STATUS"] === "COMPLETED"){?>
            <div style='border: solid 1px <?=$competence["ICON_COLOR_1"]?>;'
                 class="competence-icon-block <?=$counterCompetence > 1 && $counterCompetence < 6 ? "superposition" : ""?>"
                 title="<?=$competence["NAME"]?>"
            >
                <div class="<?=$iconPrefix?> <?=$additionalClass?> <?=$competence["ICON_CODE"]?>">
                    <?=$competence["SHORT_NAME"]?>
                </div>
            </div>
        <?}?>

        <?php if ($competence["STATUS"] === "NOT_COMPLETED"){?>
            <div class="competence-icon-block <?=$counterCompetence > 1 && $counterCompetence < 6 ? "superposition" : ""?>"
                 title="<?=$competence["NAME"]?>"
            >
                <div class="<?=$iconPrefix?> <?=$additionalClass?> <?=$competence["ICON_CODE"]?>">
                    <?=$competence["SHORT_NAME"]?>
                </div>
            </div>
        <?}?>

    <? }
    if ($counterCompetence > 5) {?>
        <div class="dash"><?=Loc::getMessage('PERSONAL_CABINET_PROGRAM_INFO_COMPETENCIES_DASH')?></div>
        <div class="competence-icon-block others">
            <div>+<?=$counterCompetence - 5?></div>
        </div>
    <?}?>
</div>



