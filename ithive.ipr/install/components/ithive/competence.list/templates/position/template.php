<?php

if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Main\Localization\Loc;

/** @var array $arParams */
/** @var array $arResult */
/** @global CMain $APPLICATION */
/** @global CUser $USER */
/** @global CDatabase $DB */
/** @var CBitrixComponentTemplate $this */
/** @var string $templateName */
/** @var string $templateFile */
/** @var string $templateFolder */
/** @var string $componentPath */
/** @var CBitrixComponent $component */

CJSCore::Init(['ipr_checkselect']);

$assessment360 = $arParams['ADDITIONAL_MODULES']['ithive.assessment360'];

?>

<div id="<?= $arResult['COMMON_NODE_ID'] ?>" class="ipr_competence_list">

    <div class="ipr_tip" id="ipr_tip">
        <div class="label-title">
            <?=$assessment360 ? Loc::getMessage('COMPETENCES_PROPERTIES_360') : Loc::getMessage('COMPETENCES_PROPERTIES') ?>
        </div>
        <div class="ipr_tip__icon">
            <span data-hint="<?=Loc::getMessage('COMPETENCES_HINT')?>" data-hint-html></span>
        </div>
    </div>

    <div class="label-title">
        <label><?=Loc::getMessage('COMPETENCES')?></label>
    </div>

    <?php if ($arResult["COMPETENCE_LIST"]): ?>
    <div class="competence_wrapper">
        <ul class="competence_list" id="competence_list">
            <?php
            $intCurrentDepth = 1;
            $boolFirst = true;
            foreach ($arResult["COMPETENCE_LIST"] as $arSection) {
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
            $sectionStyle = '';
            $indicatorStyle = '';
            if ($arSection["UF_COLOR"]) {
                $sectionStyle = "style='border-left:4px solid " . $arSection["UF_COLOR"] . ";'";
                $indicatorStyle = "style='background: " . $arSection["UF_COLOR"] . ";'";
            }
            ?>
            <li>
                <div class="competence_section" <?=$sectionStyle?>>
                    <input class="managers-user-checkbox"
                           data-issection="true"
                           data-sectionid="<?= $arSection["IBLOCK_SECTION_ID"] ?>"
                           data-id="<?= $arSection['ID'] ?>"
                           type="checkbox"
                           id="competence_section_<?= $arSection["ID"] ?>"
                           onchange="BX['Ithive'].IPR.Competence.List.checkSelectedCompetencies(this)">
                    <label class="managers-checkbox-radio"
                           for="competence_section_<?= $arSection["ID"] ?>"></label>
                    <?php echo $arSection["NAME"]; ?>
                </div>

                <ul>
                    <?php if (is_array($arSection["ITEMS"])): ?>
                        <?php foreach ($arSection["ITEMS"] as $ID => $ITEM) : ?>

                            <?php
                            $isIndicatorPointsMode = ($ITEM['INDICATORS_ENABLE_POINTS_VALUE'] !== NULL);
                            ?>

                            <li class="ipr-col" <?= ($arSection["UF_COLOR"] ? "style='border-left:4px solid " . $arSection["UF_COLOR"] . ";'" : '') ?>>

                                <div class="display_flex">

                                    <input type="checkbox"
                                           class="competence_checkbox managers-user-checkbox"
                                           data-sectionID="<?= $arSection["ID"] ?>"
                                           data-id="<?= $ID ?>"
                                           data-indicator-is-point="<?=!$isIndicatorPointsMode?>"
                                           onchange="BX['Ithive'].IPR.Competence.List.checkCompetenceDuplicates(this);"
                                           id="competencies-<?= $ID . '_' . $ITEM['NUMBER'] ?>"
                                           value="<?= $ID ?>"
                                           <?=$ITEM['POSITION_LEVEL'] !== 'NO_NEED' ? 'checked' : ''?>
                                    />
                                    <label class="managers-checkbox-radio"
                                           for="competencies-<?= $ID . '_' . $ITEM['NUMBER'] ?>"
                                    >
                                        <?= $ITEM["NAME"] ?>
                                        <span data-hint="<?= $ITEM["PREVIEW_TEXT"] ?>" data-hint-html></span>
                                    </label>

                                </div>

                                <div class="display_flex">

                                    <div class="ui-ctl ui-ctl-after-icon ui-ctl-dropdown right_select display_flex">
                                        <div class="ui-ctl-after ui-ctl-icon-angle select_angle"></div>
                                        <label for="COMPETENCE_RECEIVED_<?=$ITEM["ID"].'_'.$ITEM['NUMBER']?>">
                                            <select
                                                class="ui-ctl-element container_select"
                                                name="COMPETENCE_RECEIVED_<?=$ITEM["ID"].'_'.$ITEM['NUMBER']?>"
                                                data-competence-select-id="<?=$ITEM["ID"]?>"
                                                onchange="BX['Ithive'].IPR.Competence.List.processCompetenceStatusInput(this)"
                                            >
                                                <option value="REQUIRED" <?=$ITEM['POSITION_LEVEL'] === 'REQUIRED' ? 'selected' : ''?>><?=Loc::getMessage('IPR_POSITION_EDIT_LEVEL_REQUIRED')?></option>
                                                <option value="RECOMMENDED" <?=$ITEM['POSITION_LEVEL'] === 'RECOMMENDED' ? 'selected' : ''?>><?=Loc::getMessage('IPR_POSITION_EDIT_LEVEL_RECOMMENDED')?></option>
                                            </select>
                                        </label>
                                    </div>

                                    <?php if ($assessment360) : ?>
                                    <?php if ($ITEM['INDICATORS'] && !$isIndicatorPointsMode): ?>
                                        <div
                                            data-id="indicator_general_<?=$ID?>"
                                            class="indicator_general_value fake_disabled_input"
                                            data-hint="<?=Loc::getMessage('IPR_POSITION_WEIGHT_MODE_GENERAL_INDICATOR_HINT')?>"
                                            data-hint-no-icon
                                            data-hint-html
                                        >
                                        </div>
                                    <?php else: ?>
                                        <label
                                            for="indicator_general_<?=$ID . '_' . $ITEM['NUMBER']?>"
                                            class="indicator_value_label"
                                        >
                                            <input
                                                data-id="indicator_general_<?=$ID?>"
                                                name="indicator_general_<?=$ID . '_' . $ITEM['NUMBER']?>"
                                                type="text"
                                                maxlength="3"
                                                class="ui-ctl-element indicator_value"
                                                oninput="BX['Ithive'].IPR.Competence.List.processIndicatorValueInput(this)"
                                                value=""
                                                data-hint="<?=Loc::getMessage('IPR_POSITION_POINT_MODE_GENERAL_INDICATOR_HINT')?>"
                                                data-hint-no-icon
                                                data-hint-html
                                            >
                                        </label>
                                    <?php endif; ?>
                                    <?php endif;?>

                                </div>

                            </li>

                            <?php if ($ITEM['INDICATORS'] && $assessment360 && !$isIndicatorPointsMode): ?>

                            <div
                                data-indicator-list-id="<?=$ID?>"
                                data-type="indicator_list"
                                class="display_none"
                            >
                                <?php foreach ($ITEM['INDICATORS'] as $indicator): ?>
                                <div class="indicator">
                                    <div class="indicator_border" <?=$indicatorStyle?>></div>
                                    <div class="indicator_data">
                                        <div class="indicator_data__left">
                                            <?=$indicator['UF_NAME']?>
                                            <span data-hint="<?= $indicator["UF_FULL_DESCRIPTION"] ?>" data-hint-html></span>
                                        </div>
                                        <div class="indicator_data__right">
                                            <?php if (!$isIndicatorPointsMode): ?>
                                            <div class="indicator_value_text">
                                                <?=Loc::getMessage('IPR_POSITION_EDIT_WEIGHT')?> <?=$indicator['WEIGHT_AVERAGE_VALUE']?>%
                                            </div>
                                            <div class="ui-ctl ui-ctl-textbox ui-ctl-w25">
                                                <label
                                                    for="indicator_item_<?= $ID . '_' . $ITEM['NUMBER'] .'_'. $indicator['ID']?>"
                                                    class="indicator_value_label"
                                                >
                                                    <input
                                                        name="indicator_item_<?= $ID . '_' . $ITEM['NUMBER'] .'_'. $indicator['ID']?>"
                                                        data-id="<?= $ID . '_' . $indicator['ID'] ?>"
                                                        data-complex-id="indicator_item_<?= $ID . '_' . $ITEM['NUMBER'] ?>"
                                                        data-competence-id="<?= $ID ?>"
                                                        data-indicator-id="<?= $indicator['ID'] ?>"
                                                        data-indicator-value="<?= $indicator['VALUE'] ?>"
                                                        type="text"
                                                        maxlength="3"
                                                        class="ui-ctl-element indicator_value"
                                                        oninput="BX['Ithive'].IPR.Competence.List.processIndicatorValueInput(this)"
                                                        value=""
                                                        data-hint="<?=Loc::getMessage('IPR_POSITION_WEIGHT_MODE_VALUE_INDICATOR_HINT')?>"
                                                        data-hint-no-icon
                                                        data-hint-html
                                                    >
                                                </label>
                                            </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            <?php endif; ?>

                        <?php endforeach; ?>
                    <?php endif; ?>
                </ul>
                <?php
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
    <?php endif; ?>

</div>

<?php
$messages = Loc::loadLanguageFile(__FILE__);
?>

<script>
    BX.ready(() => {
        BX.message(<?=CUtil::PhpToJSObject($messages)?>);
        BX.ready(
            function () {
                BX['Ithive'].IPR.Competence.List.init({
                    container: BX('<?=$arResult['COMMON_NODE_ID']?>'),
                    competenceLevels: <?=CUtil::PhpToJSObject($arResult['COMPETENCE_LEVELS'])?>
                });
            }
        );
    });
</script>
