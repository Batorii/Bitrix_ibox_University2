<? if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Localization\Loc;

\Bitrix\Main\UI\Extension::load("ui.label");
?>

<div data-entity="ipr-view-container" class="ipr-view-container" id="ipr-view-container">
    <? if ($arResult["COMPITENTION_LIST"]) { ?>
        <div class="competentions-wrapper">

            <div class="competencies-filter" id="competencies-filter">
                <button onclick="PersonalCabinetCompetencies.applyFilter('existing-competencies')"
                        type="button"
                        class="ui-btn ui-btn-light-border ui-btn-round ui-btn-active"
                        filter-state="existing-competencies"
                >
                    <?=Loc::getMessage("EXISTING_COMPETENCIES")?>
                    <div class='ui-label ui-label-light ui-label-fill ui-label-link count-indicator'>33</div>
                </button>

                <button onclick="PersonalCabinetCompetencies.applyFilter('provides-support')"
                        type="button"
                        class="ui-btn ui-btn-light-border ui-btn-round"
                        filter-state="provides-support"
                >
                    <?=Loc::getMessage("PROVIDES_SUPPORT")?>
                    <div class='ui-label ui-label-light ui-label-fill ui-label-link count-indicator'>33</div>
                </button>

                <button onclick="PersonalCabinetCompetencies.applyFilter('all-competencies')"
                        type="button"
                        class="ui-btn ui-btn-light-border ui-btn-round"
                        filter-state="all-competencies"
                >
                    <?=Loc::getMessage("ALL_COMPETENCIES")?>
                    <div class='ui-label ui-label-light ui-label-fill ui-label-link count-indicator'>33</div>
                </button>
            </div>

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
                            <?=($arSection['DEPTH_LEVEL'] == 1) ? "<div class='ui-label ui-label-light ui-label-fill ui-label-link count-indicator'>33</div>" : ""?>
                        </div>

                        <ul>
                            <? if (is_array($arSection["ITEMS"])) {?>
                                <? foreach ($arSection["ITEMS"] as $ID => $ITEM) { ?>
                                    <li class="ipr-col"
                                        <?=isset($ITEM["EXISTING_COMPETENCIES"]) ? "existing-competencies='true'" : "";?>
                                        <?=isset($ITEM["PROVIDES_SUPPORT"]) ? "provides-support='true'" : "";?>
                                        <?= ($arSection["UF_COLOR"] ? "style='border-left:4px solid " . $arSection["UF_COLOR"] . ";'" : '') ?>>
                                        <span class="compitention-name"><?=$ITEM["NAME"] ?>
                                            <span data-hint="<?=$ITEM["PREVIEW_TEXT"] ?>"></span>
                                        </span>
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
    <?}?>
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
