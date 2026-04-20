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
$APPLICATION->SetTitle(Loc::getMessage('IPR_POSITION_COPY_TITLE_STEP_'.$arResult['STEP']?:1, ['#POSITION_NAME#' => $arResult["COPY_POSITION"]["NAME"]]));
\Bitrix\Main\UI\Extension::load(array("ui", "ui.buttons", "ui.common", "ui.hint"));
\Bitrix\Main\Loader::includeModule('ithive.ipr');
CJSCore::Init(['ipr_checkselect']);
?>
<?if($arResult['STEP']===2):?>
    <div data-entity="ipr-view-container" class="ipr-view-container" id="ipr-view-container">
        <form action="<?= POST_FORM_ACTION_URI ?>" method="post" id="ipr-form-view" name="ipr-form">
            <input type="hidden" name="POSITION_ID" value="<?= $arResult['POSITION']['ID'] ?>"/>
            <input type="hidden" name="COPY_POSITION_ID" value="<?= $arResult['COPY_POSITION']['ID'] ?>"/>
            <input type="hidden" name="IBLOCK_ID" value="<?= $arParams['IBLOCK_ID'] ?>"/>
			<? if ($arResult["COMPITENTION_LIST"]): ?>
                <p class="position-copy-content">
                <span style="color: #414141; font-size: 15px;">
                    <?= Loc::getMessage("IPR_POSITION_COPY_CONTENT_1") ?>
                </span>
                </p>
                <div class="competentions-wrapper">
                    <ul class="competenties-list single">
						<? foreach ($arResult["COMPITENTION_LIST"] as $ID => $ITEM) { ?>
                            <li class="ipr-col" <?= ($ITEM["COLOR"] ? "style='border-left:4px solid " . $ITEM["COLOR"] . ";'" : '') ?>>
                                <div class="indicator-list checkselect <? if (!$arResult["CAN_EDIT"] /*|| $ITEM['OLD_POSITION_LEVEL'] > 0*/): ?>disabled<? endif; ?>">
									<? for ($i = 0; $i < 3; $i++): ?>
                                        <input id="ind<?= $ITEM["ID"] . $i ?>" type="radio"
                                               class="managers-user-radio"
											   <? if (!$arResult["CAN_EDIT"] /*|| $ITEM['OLD_POSITION_LEVEL'] > 0*/): ?>disabled="disabled"<? endif; ?>
                                               name="COMPITENTION[<?= $ITEM["ID"] ?>]" value="<?= $i ?>"
											   <? if ($ITEM['POSITION_LEVEL'] === $i): ?>checked<? endif;
										?>
                                        >
                                        <label class="managers-checkbox-radio"
                                               for="ind<?= $ITEM["ID"] . $i ?>">
                                                        <span class="indicator">
                                                            <span class="name"><?= Loc::getMessage("IPR_POSITION_COPY_LEVEL_" . $i) ?></span>
                                                        </span>
                                        </label>
									<? endfor; ?>
									<? /*if ($ITEM['OLD_POSITION_LEVEL'] > 0): ?>
                                        <input type="hidden"
                                               name="COMPITENTION[<?= $ITEM["ID"] ?>]" value="<?= $ITEM['OLD_POSITION_LEVEL'] ?>">
									<? endif;*/ ?>
                                </div>
                                <span class="compitention-name"><?= $ITEM["NAME"] ?></span>
                            </li>
								<?
							} ?>
                    </ul>
                </div>
			<?else:?>
                <span class="empty-compitentions"><?=Loc::GetMessage('IPR_POSITION_COPY_CONTENT_3');?></span>
            <?endif; ?>
			<? if ($arResult["CAN_EDIT"]): ?>
                <div class="ipr-footer-fixed">
                    <div class="tasks-form-footer-container">
                        <? if ($arResult["COMPITENTION_LIST"]): ?>
                        <button id="ipr-submit-create"
                                class="ui-btn ui-btn-success"><?= Loc::getmessage('IPR_POSITION_COPY_SAVE_BTN') ?></button>
                        <?else:?>
                            <button id="ipr-submit-back"
                                    class="ui-btn ui-btn-success"><?= Loc::getmessage('IPR_POSITION_COPY_SAVE_BACK') ?></button>
                        <?endif;?>
                        <button class="ui-btn ui-btn-link" href="javascript:void(0)"
                                onclick="BX.SidePanel.Instance.close();"
                                id="ipr-cancel"><?= Loc::getmessage('IPR_POSITION_COPY_CANCEL_BTN') ?></button>
                    </div>
                </div>
			<? endif; ?>
        </form>
    </div>
    <script>
        new BX.IthiveIPRCheckSelect(<?=CUtil::PhpToJSObject([
			0 => Loc::getMessage('IPR_POSITION_COPY_LEVEL_0'),
			1 => Loc::getMessage('IPR_POSITION_COPY_LEVEL_1'),
			2 => Loc::getMessage('IPR_POSITION_COPY_LEVEL_2'),
		])?>)
    </script>
<?else:?>
    <div data-entity="ipr-view-container" class="ipr-view-container" id="ipr-view-container">
        <form action="<?= POST_FORM_ACTION_URI ?>" method="post" id="ipr-form-view" name="ipr-form">
            <input type="hidden" name="POSITION_ID" value="<?= $arResult['POSITION']["ID"] ?>"/>
            <input type="hidden" name="IBLOCK_ID" value="<?= $arParams['IBLOCK_ID'] ?>"/>
			<? if ($arResult["POSITION_LIST"]): ?>
                <div class="competentions-wrapper">
                    <ul class="competenties-list position" id="competenties-list">
						<?
						$intCurrentDepth = 1;
						$boolFirst = true;

						foreach ($arResult["POSITION_LIST"] as $arSection)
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
                                            <input id="comp<?= $ITEM["ID"]?>" type="radio"
                                                   class="managers-user-radio"
												   <? if (!$arResult["CAN_EDIT"]): ?>disabled="disabled"<? endif; ?>
                                                   name="COPY_POSITION" value="<?=$ITEM["ID"]?>"
                                            >
                                            <label class="managers-checkbox-radio"
                                                   for="comp<?= $ITEM["ID"] ?>">
                                                <span class="compitention-name"><?= $ITEM["NAME"] ?></span>
                                            </label>
                                            <span data-hint="<?= $ITEM["PREVIEW_TEXT"] ?>"></span>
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
                        <button id="ipr-submit-choice"
                                class="ui-btn ui-btn-success"><?= Loc::getmessage('IPR_POSITION_COPY_CHOICE_BTN') ?></button>
                        <button class="ui-btn ui-btn-link" href="javascript:void(0)" onclick="BX.SidePanel.Instance.close();"
                                id="ipr-cancel"><?= Loc::getmessage('IPR_POSITION_COPY_CANCEL_BTN') ?></button>
                    </div>
                </div>
			<? endif; ?>
        </form>
    </div>
<?endif;?>

<?php
$messages = Loc::loadLanguageFile(__FILE__);
?>
<script>
    BX.message(<?=CUtil::PhpToJSObject($messages)?>);
    BX.ready(
        function () {
            new BX.IPRPositionEdit({
                container: 'ipr-view-container',
                formNode: 'ipr-form-view',
                createBtn: 'ipr-submit-create',
                choiceBtn: 'ipr-submit-choice',
                backBtn: 'ipr-submit-back',
                positionId: <?=$arResult['POSITION']['ID']?:0?>,
                signedParameters: '<?=CUtil::JSEscape($this->getComponent()->getSignedParameters())?>',
                componentName: '<?=CUtil::JSEscape($this->getComponent()->getName())?>'
            });
        }
    );
</script>
