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

$sectionChecked = [];
?>

<div id="<?= $arResult['COMMON_NODE_ID'] ?>" class="ipr_competence_list">

    <div class="label-title">
        <label><?=Loc::getMessage('COMPETENCES')?></label>
    </div>

    <?php if ($arResult['COMPETENCIES_LIST']): ?>
    <div class="display_none" id="warning-comp-deadline"><?= Loc::getMessage("WARNING_DATE"); ?></div>
    <div class="competence_wrapper">
        <ul class="competence_list" id="competence_list">
            <?php
            $intCurrentDepth = 1;
            $boolFirst = true;
            foreach ($arResult['COMPETENCIES_LIST'] as $arSection) {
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
                <div class="competence_section" <?= ($arSection['UF_COLOR'] ? "style='border-left:4px solid " . $arSection['UF_COLOR'] . ";'" : '') ?>>
                    <input
                        id="competence_section_<?= $arSection['ID'] ?>"
                        class="managers-user-checkbox"
                        type="checkbox"
                        data-id="<?= $arSection['ID'] ?>"
                        data-is-section="true"
                        data-section-id="<?= $arSection['IBLOCK_SECTION_ID'] ?>"
                    />
                    <label class="managers-checkbox-radio"
                           for="competence_section_<?= $arSection['ID'] ?>"></label>
                    <?php echo $arSection['NAME']; ?>
                </div>

                <ul>
                    <?php if (is_array($arSection['ITEMS'])): ?>
                        <?php foreach ($arSection['ITEMS'] as $ID => $ITEM) {
                            $checked = in_array($ID, $arResult["COMPETENCIES_CHECKED"]) ? "checked" : "";
                            $disabled = in_array($ID, $arResult["COMPETENCIES_DISABLED"]) ? "disabled" : "";
                            $deadline = array_key_exists($ID, $arResult["COMPETENCIES_TERM"]) ? $arResult["COMPETENCIES_TERM"][$ID] : $arResult['DEFAULT_DEADLINE_DATE'];
                            
                            if ($checked === "checked") {
                                $sectionChecked[] = $arSection['ID'];
                                $sectionChecked = !empty($sectionChecked) ? array_unique($sectionChecked) : [];
                            }
                        ?>
                            <li class="ipr-col" <?= ($arSection['UF_COLOR'] ? "style='border-left:4px solid " . $arSection['UF_COLOR'] . ";'" : '') ?>>

                                <div class="competence_title">
                                    <input
                                        id="competence_element_<?= $ID . '_' . $ITEM['NUMBER'] ?>"
                                        class="managers-user-checkbox"
                                        type="checkbox"
                                        name="competenceList[]"
                                        value="<?= $ID ?>"
                                        data-id="<?= $ID ?>"
                                        data-is-section="false"
                                        data-section-id="<?= $arSection['ID'] ?>"
                                        data-user-status="<?=mb_strtolower($ITEM['ITEM_USER_STATUS'])?>" 
                                        <?= $checked ?>
                                        <?= $disabled ?>
                                    />
                                    <label class="managers-checkbox-radio"
                                        for="competence_element_<?= $ID . '_' . $ITEM['NUMBER'] ?>"></label>
                                    <span class="competence_name">
                                          <?= $ITEM['NAME'] ?>
                                          <span data-hint="<?= $ITEM['PREVIEW_TEXT'] ?>"></span>
                                    </span>
                                </div>

                                <div class="competence-indicators display_none" data-competence-id="<?= $ID ?>">

                                    <div class="competence_deadline_date">
                                        <div class="competence_flag"></div>
                                        <input name="competenceDeadline[]" type="hidden" value="<?= $deadline ?>"/>
                                        <div class="competence_deadline_value" data-competence-id="<?= $ID ?>">
                                            <?= $deadline ?>
                                        </div>
                                    </div>

                                    <?php if ($arResult['ASSESSMENT_360_ENABLED']): ?>
                                    <div class="ithive_360__competence_ratting">
                                        <span class="<?= $ITEM['ASSESSMENT'] >= $arResult['ASSESSMENT_360_MINIMUM_SCORE_ADD'] ? 'complete' : '' ?>">
                                            <?= $ITEM['ASSESSMENT'] ?? '-' ?>
                                        </span>
                                    </div>
                                    <?php endif; ?>

                                </div>

                                <div class="icon_user_competence_status <?=mb_strtolower($ITEM['ITEM_USER_STATUS'])?>"></div>

                            </li>
                            <?php
                        } ?>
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

<script>
    BX.ready(() => {
        BX.message(<?=CUtil::PhpToJSObject(Loc::loadLanguageFile(__FILE__))?>);
        BX['Ithive'].IPR.Competence.List.init({
            container: BX('<?=$arResult['COMMON_NODE_ID']?>'),
            compParams: <?= CUtil::PhpToJSObject($arResult["COMPETENCIES_IPR"]["PARAMS"]) ?>,
            sectionChecked: <?= CUtil::PhpToJSObject($sectionChecked) ?>,
        });
    });
</script>
