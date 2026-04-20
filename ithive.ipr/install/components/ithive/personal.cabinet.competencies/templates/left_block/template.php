<? if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Localization\Loc;
use IPR\Action;

\Bitrix\Main\UI\Extension::load("ui.label");
?>
<? if ($arResult["COMPITENTION_LIST"] && $arResult["IS_USER_COMPETENCIES"] === "Y") { ?>
<div class="intranet-user-profile-column-block">
    <div class="intranet-user-profile-column-block-title">
        <?= Loc::getMessage('EXISTING_COMPETENCIES') ?>
        <? if (Action::checkUserIPRGroupOrAdmin()): ?>
            <span class="ui-entity-editor-header-title-edit-icon"
                  onclick="BX.SidePanel.Instance.open('/company/personal/user/<?= $arParams['USER_ID'] . "/ipr/competenties_edit/" ?>', { width: 800 });"
            ></span>
        <?endif; ?>
    </div>
    <div data-entity="ipr-view-container" class="ipr-view-container" id="ipr-view-container">
            <div class="competentions-wrapper">
                <ul class="competenties-list" id="competenties-list">
                    <?
                    $intCurrentDepth = 1;
                    $boolFirst = true;
                    foreach ($arResult["COMPITENTION_LIST"] as $arSection) {
                        if ($intCurrentDepth < $arSection['DEPTH_LEVEL']) {
                            if (0 < $intCurrentDepth) {
                                echo "\n", str_repeat("\t", $arSection['DEPTH_LEVEL']), '<ul>';
                            }
                        } elseif ($intCurrentDepth == $arSection['DEPTH_LEVEL']) {
                            if (!$boolFirst){
                                echo '</li>';
                            }
                        } else {
                            while ($intCurrentDepth > $arSection['DEPTH_LEVEL']) {
                                echo '</li>', "\n", str_repeat("\t", $intCurrentDepth), '</ul>', "\n", str_repeat("\t", $intCurrentDepth - 1);
                                $intCurrentDepth--;
                            }
                            echo str_repeat("\t", $intCurrentDepth - 1), '</li>';
                        }

                        echo(!$boolFirst ? "\n" : ''), str_repeat("\t", $arSection['DEPTH_LEVEL']); ?>
                        <li data-section-filter>
                            <div class="competenties-section" <?= ($arSection["UF_COLOR"] ? "style='border-left:4px solid " . $arSection["UF_COLOR"] . ";'" : '') ?>>
                                <? echo $arSection["NAME"]; ?>
                            </div>

                            <ul>
                                <? if (is_array($arSection["ITEMS"])) {?>
                                    <? foreach ($arSection["ITEMS"] as $ID => $ITEM) { ?>
                                        <li class="ipr-col"
                                            <?=isset($ITEM["EXISTING_COMPETENCIES"]) ? "existing-competencies='true'" : "";?>
                                            <?=isset($ITEM["PROVIDES_SUPPORT"]) ? "provides-support='true'" : "";?>
                                            <?= ($arSection["UF_COLOR"] ? "style='border-left:4px solid " . $arSection["UF_COLOR"] . ";'" : '') ?>>
                                            <span class="compitention-name"><?=$ITEM["NAME"] ?>
                                                <span data-hint='<?=htmlspecialchars($ITEM["PREVIEW_TEXT"]) ?>'></span>
                                            </span>
                                            <?if(isset($ITEM["PROVIDES_SUPPORT"])){?>
                                                <div class="provides-icon"></div>
                                            <?}?>
                                        </li>
                                    <? } ?>
                                <?}?>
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
                    } ?>
                </ul>
            </div>
    </div>
</div>
    <script>
        BX.ready(
            function () {
                new PersonalCabinetCompetencies({
                    container: 'ipr-view-container',
                    userId: <?=$arParams['USER_ID']?>,
                });
            }
        );
    </script>
<?php }?>

