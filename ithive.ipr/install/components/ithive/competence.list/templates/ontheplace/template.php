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

$selectedIds = array_merge($arParams['REQUIRED_IDS'], $arParams['RECOMMENDED_IDS']);
?>
<div id="<?= $arResult['COMMON_NODE_ID'] ?>" class="ipr_competence_list">

    <div class="ipr_tip" id="ipr_tip">
        <div class="label-title">
            <?=Loc::getMessage('COMPETENCES_PROPERTIES')?>
        </div>
        <div class="ipr_tip__icon">
            <span data-hint="<?=Loc::getMessage('COMPETENCES_HINT')?>"></span>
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
            ?>
            <li>
                <div class="competence_section" <?= ($arSection["UF_COLOR"] ? "style='border-left:4px solid " . $arSection["UF_COLOR"] . ";'" : '') ?>>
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
                        <?php foreach ($arSection["ITEMS"] as $ID => $ITEM) { ?>
                            <li class="ipr-col" <?= ($arSection["UF_COLOR"] ? "style='border-left:4px solid " . $arSection["UF_COLOR"] . ";'" : '') ?>>

                                <input type="checkbox"
                                       class="managers-user-checkbox"
                                       data-sectionID="<?= $arSection["ID"] ?>"
                                       data-id="<?= $ID ?>"
                                       onchange="BX['Ithive'].IPR.Competence.List.checkCompetenceDuplicates(this);"
                                       name="competenceList[]"
                                       id="competencies-<?= $ID . '_' . $ITEM['NUMBER'] ?>"
                                       value="<?= $ID ?>"
                                       <?=in_array($ID, $selectedIds) ? 'checked' : ''?>
                                />
                                <label class="managers-checkbox-radio"
                                       for="competencies-<?= $ID . '_' . $ITEM['NUMBER'] ?>"></label>

                                <span class="competence_name">
                                      <?= $ITEM["NAME"] ?>
                                      <span data-hint="<?= $ITEM["PREVIEW_TEXT"] ?>"></span>
                                </span>

                                <select id="competency_type_<?=$ID?>" class="required-or-recommended" name="competency[<?=$ID?>]">
                                    <option value="required" <?=in_array($ID, $arParams['REQUIRED_IDS']) ? 'selected' : ''?>><?=Loc::getMessage('COMPETENCES_REQUIRED')?></option>
                                    <option value="recommended" <?=in_array($ID, $arParams['RECOMMENDED_IDS']) ? 'selected' : ''?>><?=Loc::getMessage('COMPETENCES_RECOMMENDED')?></option>
                                </select>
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
    BX.ready(function () {
        BX.message(<?=CUtil::PhpToJSObject(Loc::loadLanguageFile(__FILE__))?>);
        BX['Ithive'].IPR.Competence.List.init({
            container: BX('<?=$arResult['COMMON_NODE_ID']?>'),
        });
    });
</script>
