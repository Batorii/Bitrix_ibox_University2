<?php if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Localization\Loc;

$APPLICATION->SetTitle(Loc::getMessage('IPR_ADD_COMPETENCIES_TITLE'));
\Bitrix\Main\UI\Extension::load(array("ui", "ui.buttons", "ui.common", "ui.hint", "date"));


$arUserCompetencies = [];
if (!empty($arResult['USER']["UF_COMPETENTIES"])){
    $arUserCompetencies = $arResult['USER']["UF_COMPETENTIES"];
}
?>
<div data-entity="competencies-view-container" class="competencies-view-container" id="competencies-view-container">

    <div class="competence-description-item">
        <div class="icon-user-blocked-comp"></div>
        <div class="competence-description-item-text"><?=Loc::getMessage("IPR_ADD_COMPETENCIES_DESCRIPTION_BLOCKED_COMP")?></div>
    </div>
    <?php if ($arResult['ASSESSMENT_360_ENABLED']):?>
        <div class="competence-description-item">
            <div class="icon-user-score">X.X</div>
            <div class="competence-description-item-text"><?=Loc::getMessage("IPR_ADD_COMPETENCIES_GRADE_360_ANNOTATION")?></div>
        </div>
    <?php endif;?>
    <div class="competence-description-item">
        <div class="icon-user-not-comp"></div>
        <div class="competence-description-item-text"><?=Loc::getMessage("IPR_ADD_COMPETENCIES_DESCRIPTION_USER_HAS_NOT_COMP")?></div>
    </div>
    <div class="competence-description-item">
        <div class="icon-user-has-comp"></div>
        <div class="competence-description-item-text"><?=Loc::getMessage("IPR_ADD_COMPETENCIES_DESCRIPTION_USER_HAS_COMP")?></div>
    </div>
    <div class="competence-description-item">
        <div class="icon-user-is-expert"></div>
        <div class="competence-description-item-text"><?=Loc::getMessage("IPR_ADD_COMPETENCIES_DESCRIPTION_USER_IS_EXPERT")?></div>
    </div>

    <form action="" method="post" id="ipr-add-competencies" name="ipr-form-add-competencies">

        <input type="text" id="program-date-close" name="program_date_close" value="<?=$arResult["PROGRAM_DATA"]["FINISH_DATE_VALUE"]?>" style="display: none">

        <div class="label-title">
            <label><?=Loc::getMessage("IPR_ADD_COMPETENCIES_COMPETENCIES")?></label>
        </div>

        <? if ($arResult["COMPITENTION_LIST"]) { ?>
            <div class="competentions-wrapper">
                <ul class="competenties-list" id="competenties-list">
                    <?
                    $intCurrentDepth = 1;
                    $boolFirst = true;

                    foreach ($arResult["COMPITENTION_LIST"] as $arSection) {
                    if ($intCurrentDepth < $arSection['DEPTH_LEVEL']) {
                        if (0 < $intCurrentDepth)
                            echo "\n", str_repeat("\t", $arSection['DEPTH_LEVEL']), '<ul>';
                    } elseif ($intCurrentDepth == $arSection['DEPTH_LEVEL']) {
                        if (!$boolFirst)
                            echo '</li>';
                    } else {
                        while ($intCurrentDepth > $arSection['DEPTH_LEVEL']) {
                            echo '</li>', "\n", str_repeat("\t", $intCurrentDepth), '</ul>', "\n", str_repeat("\t", $intCurrentDepth - 1);
                            $intCurrentDepth--;
                        }
                        echo str_repeat("\t", $intCurrentDepth - 1), '</li>';
                    }

                    echo(!$boolFirst ? "\n" : ''), str_repeat("\t", $arSection['DEPTH_LEVEL']);
                    ?>
                    <li>
                        <div class="competenties-section" <?= ($arSection["UF_COLOR"] ? "style='border-left:4px solid " . $arSection["UF_COLOR"] . ";'" : '') ?>>
                            <input class="managers-user-checkbox"
                                   data-issection="true"
                                   data-sectionid="<?=$arSection["IBLOCK_SECTION_ID"]?>"
                                   data-id="<?=$arSection['ID']?>"
                                   type="checkbox"
                                   id="competenties-section-<?=$arSection["ID"]?>"
                                   onchange="BX.Ithive.IprAddCompetencies.checkSelectedCompetencies(this, BX.Ithive.IprAddCompetencies.disabledCompetenciesId);">
                            <label class="managers-checkbox-radio" for="competenties-section-<?=$arSection["ID"]?>"></label>
                            <? echo $arSection["NAME"]; ?>
                        </div>

                        <ul>
                            <? if (is_array($arSection["ITEMS"])): ?>
                                <? foreach ($arSection["ITEMS"] as $ID => $ITEM) {?>
                                    <li class="ipr-col" <?= ($arSection["UF_COLOR"] ? "style='border-left:4px solid " . $arSection["UF_COLOR"] . ";'" : '') ?>>
                                        <div class="competence-title">
                                            <input type="checkbox" class="managers-user-checkbox"
                                                   data-sectionID="<?=$arSection["ID"]?>"
                                                   data-id="<?=$ID?>"
                                                   onchange="BX.Ithive.IprAddCompetencies.checkErrorSendform(this);"
                                                   name="compitenties[]"
                                                   id="competencies-<?=$ID.'_'.$ITEM['NUMBER']?>"
                                                   data-comp-user-status="<?=mb_strtolower($ITEM["ITEM_USER_STATUS"])?>"
                                                   value="<?=$ID?>"/>
                                            <label class="managers-checkbox-radio"
                                                   for="competencies-<?=$ID.'_'.$ITEM['NUMBER']?>"
                                            >
                                            </label>
                                            <span class="compitention-name"><?= $ITEM["NAME"] ?></span>
                                        </div>
                                        <div class="competence-indicators">
                                            <div class="competence-deadline-date" >
                                                <div class="competence-flag"></div>
                                                <input type="text" style="display: none;"
                                                       value="<?=$arResult["DEFAULT_DEADLINE_DATE"]?>"
                                                       name="competence_deadline[]"
                                                />
                                                <div class="competence_deadline-value">
                                                    <?=$arResult["DEFAULT_DEADLINE_DATE"]?>
                                                </div>
                                            </div>
                                            <?php if ($arResult['ASSESSMENT_360_ENABLED'] && $ITEM['ASSESSMENT']):
                                                $options = \ITHive\Assessment360\Action::getOptionModules();
                                                $scoreLimit = $options['assessment_360_minimum_score_add'];
                                                ?>
                                                <div class="ithive_360__competence_ratting">
                                                    <span class="<?= $ITEM['ASSESSMENT'] >= $scoreLimit ? 'complete' : '' ?>">
                                                        <?= $ITEM['ASSESSMENT'] ?? '-' ?> / <?=$scoreLimit?>
                                                    </span>
                                                </div>
                                            <?php endif; ?>
                                            <div class="icon-user-competence-state <?=mb_strtolower($ITEM["ITEM_USER_STATUS"])?>"></div>
                                        </div>
                                    </li>
                                <?}?>
                            <? endif; ?>
                        </ul>
                        <?
                        $intCurrentDepth = $arSection['DEPTH_LEVEL'];
                        $boolFirst = false;
                        }
                        unset($arSection);
                        while ($intCurrentDepth > 1) {
                            echo '</li>', "\n", str_repeat("\t", $intCurrentDepth), '</ul>', "\n", str_repeat("\t", $intCurrentDepth - 1);
                            $intCurrentDepth--;
                        }
                        if ($intCurrentDepth > 0) {
                            echo '</li>', "\n";
                        }
                        ?>
                </ul>
            </div>
        <? } ?>

        <div class="competencies-footer-fixed">
            <button type="button"
                    id="competencies-submit-create"
                    class="ui-btn ui-btn-primary"
            ><?= Loc::getmessage('IPR_ADD_COMPETENCIES_ADD_BTN') ?>
            </button>
            <button class="ui-btn ui-btn-link" href="javascript:void(0)" onclick="BX.SidePanel.Instance.close();">
                <?= Loc::getmessage('IPR_ADD_COMPETENCIES_CANCEL_BTN') ?>
            </button>
        </div>
    </form>

</div>
<?php
$messages = Loc::loadLanguageFile(__FILE__);
?>
<script>
    BX.message(<?=CUtil::PhpToJSObject($messages)?>);
    BX.ready(
        function () {
            BX.Ithive.IprAddCompetencies.init({
                container: 'competencies-view-container',
                formNode: 'ipr-add-competencies',
                assessingBtn: 'competencies-submit-create',
                signedParameters: '<?=CUtil::JSEscape($this->getComponent()->getSignedParameters())?>',
                activeUserCompetencies: <?=CUtil::PhpToJSObject($arResult["ACTIVE_COMPETENCIES_LIST"]);?>,
            });
        }
    );
</script>