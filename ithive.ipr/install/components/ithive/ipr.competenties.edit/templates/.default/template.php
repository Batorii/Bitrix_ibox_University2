<? if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Localization\Loc;

/**
 * @global CMain $APPLICATION
 * @var array $arParams
 * @var array $arResult
 * @var CatalogSectionComponent $component
 * @var CBitrixComponentTemplate $this
 * @var string $templateName
 * @var string $componentPath
 **/
$APPLICATION->ShowHead();
$APPLICATION->SetTitle(Loc::getMessage('IPR_COMPETENTIES_EDIT', ['#USER_NAME#' => $arResult["USER"]["FORMAT_NAME"]]));
\Bitrix\Main\UI\Extension::load(array("ui", "ui.buttons", "ui.common", "ui.hint"));
\Bitrix\Main\Loader::includeModule('ithive.ipr');
CJSCore::Init(['ipr_checkselect']);
?>
<div data-entity="ipr-view-container" class="ipr-view-container" id="ipr-view-container">
    <form action="<?= POST_FORM_ACTION_URI ?>" method="post" id="ipr-form-view" name="ipr-form">
        <input type="hidden" name="USER_ID" value="<?= $arResult['USER']["ID"] ?>"/>
        <? if ($arResult["COMPITENTION_LIST"]): ?>
            <div class="competentions-wrapper">
                <ul class="competenties-list" id="competenties-list">
                    <?
                    $intCurrentDepth = 1;
                    $boolFirst = true;

                    foreach ($arResult["COMPITENTION_LIST"] as $arSection)
                    {
                    if ($intCurrentDepth < $arSection['DEPTH_LEVEL'])
                    {
                        if (0 < $intCurrentDepth)
                            echo "\n", str_repeat("\t", $arSection['DEPTH_LEVEL']), '<ul>';
                    } elseif ($intCurrentDepth == $arSection['DEPTH_LEVEL'])
                    {
                        if (!$boolFirst)
                            echo '</li>';
                    } else
                    {
                        while ($intCurrentDepth > $arSection['DEPTH_LEVEL'])
                        {
                            echo '</li>', "\n", str_repeat("\t", $intCurrentDepth), '</ul>', "\n", str_repeat("\t", $intCurrentDepth - 1);
                            $intCurrentDepth--;
                        }
                        echo str_repeat("\t", $intCurrentDepth - 1), '</li>';
                    }

                    echo(!$boolFirst ? "\n" : ''), str_repeat("\t", $arSection['DEPTH_LEVEL']);
                    ?>
                    <li>
                        <div class="competenties-section" <?= ($arSection["UF_COLOR"] ? "style='border-left:4px solid " . $arSection["UF_COLOR"] . ";'" : '') ?>><? echo $arSection["NAME"]; ?></div>

                        <ul>
                            <? if (is_array($arSection["ITEMS"])): ?>
                                <? foreach ($arSection["ITEMS"] as $ID => $ITEM) { ?>
                                    <li class="ipr-col" <?= ($arSection["UF_COLOR"] ? "style='border-left:4px solid " . $arSection["UF_COLOR"] . ";'" : '') ?>>
                                        <div class="indicator-list checkselect" data-id = "<?=$ID?>" >
                                            <? for ($i = 0; $i<3; $i++): ?>
                                                <input id="ind<?= $ITEM["ID"] .'_'.$ITEM['NUMBER']  .'_'. $i ?>" type="radio"
                                                       class="managers-user-radio" data-number = "<?=$ITEM['NUMBER']?>"
                                                       <? if (!$arResult["CAN_EDIT"]): ?>disabled="disabled"<? endif; ?>
                                                       name="<?=($ITEM['NUMBER']>1)?'IS_DOUBLE_':''?>COMPITENTION[<?= $ITEM["ID"] ?>]" value="<?=$i?>"
                                                       <? if ($ITEM['USER_LEVEL']===$i): ?>checked<? endif;
                                                ?>
                                                >
                                                <label class="managers-checkbox-radio"
                                                       for="ind<?= $ITEM["ID"]  .'_'. $ITEM['NUMBER']  .'_'. $i ?>">
                                                        <span class="indicator">
                                                            <span class="name"><?= Loc::getMessage("IPR_COMPETENTIES_LEVEL_".$i) ?></span>
                                                        </span>
                                                </label>
                                            <? endfor; ?>
                                        </div>
                                        <span class="compitention-name"><?= $ITEM["NAME"] ?><span data-hint="<?= $ITEM["PREVIEW_TEXT"] ?>"></span></span>
                                    </li>
                                    <?
                                } ?>
                            <? endif; ?>
                        </ul>
                        <?
                        $intCurrentDepth = $arSection['DEPTH_LEVEL'];
                        $boolFirst = false;
                        }
                        unset($arSection);
                        while ($intCurrentDepth > 1)
                        {
                            echo '</li>', "\n", str_repeat("\t", $intCurrentDepth), '</ul>', "\n", str_repeat("\t", $intCurrentDepth - 1);
                            $intCurrentDepth--;
                        }
                        if ($intCurrentDepth > 0)
                        {
                            echo '</li>', "\n";
                        }
                        ?>
                </ul>
            </div>
        <? endif; ?>
        <? if ($arResult["CAN_EDIT"]): ?>
            <div class="ipr-footer-fixed">
                <div class="tasks-form-footer-container">
                    <button id="ipr-submit-create"
                            class="ui-btn ui-btn-success"><?= Loc::getmessage('IPR_COMPETENTIES_SAVE_BTN') ?></button>
                    <button class="ui-btn ui-btn-link" href="javascript:void(0)" onclick="BX.SidePanel.Instance.close();"
                            id="ipr-cancel"><?= Loc::getmessage('IPR_COMPETENTIES_CANCEL_BTN') ?></button>
                </div>
            </div>
        <? endif; ?>
    </form>
</div>
<?php
$messages = Loc::loadLanguageFile(__FILE__);
?>
<script>
    BX.message(<?=CUtil::PhpToJSObject($messages)?>);
    BX.ready(
        function () {
            new BX.IPRCompetentiesEdit({
                container: 'ipr-view-container',
                formNode: 'ipr-form-view',
                assessingBtn: 'ipr-submit-create',
                userId: <?=$arResult['USER']['ID']?>,
                signedParameters: '<?=CUtil::JSEscape($this->getComponent()->getSignedParameters())?>',
                componentName: '<?=CUtil::JSEscape($this->getComponent()->getName())?>'
            });
        }
    );

    new BX.IthiveIPRCheckSelect(<?=CUtil::PhpToJSObject([
        0 => Loc::getMessage('IPR_COMPETENTIES_LEVEL_0'),
        1 => Loc::getMessage('IPR_COMPETENTIES_LEVEL_1'),
        2 => Loc::getMessage('IPR_COMPETENTIES_LEVEL_2'),
    ])?>)
</script>