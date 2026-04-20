<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

use \Bitrix\Main\Localization\Loc;

$this->addExternalCss("/bitrix/css/ithive.ipr/style_competenties.css");
$this->addExternalCss("/bitrix/assets/ithive.ipr/fontawesome6/css/all.css");



if ($arResult['ALLOW_EDIT_BUTTON']){
    \Bitrix\Main\Loader::includeModule('ui');

    $connectButton = new \Bitrix\UI\Buttons\Button([
        "color" => \Bitrix\UI\Buttons\Color::LIGHT_BORDER,
        "icon" => \Bitrix\UI\Buttons\Icon::SETTING,
    ]);
    $connectButton->addClass('btn-competencies-control');

    \Bitrix\UI\Toolbar\Facade\Toolbar::addButton($connectButton);
}
\Bitrix\Main\UI\Extension::load(["ui", "ui.buttons", "ui.common", "ui.hint"]);
CJSCore::Init(array("jquery", 'ui.fontawesome4', 'ui.fontawesome6'));
?>

<div class="top-text"><?=Loc::getMessage('T_IBLOCK_COMPETENTIES_LIST_TOP_TEXT')?></div>

<div class="main-block-competencies">

    <div class="competencies-list-block">
        <?
        \IPR\Competency::showCategoriesList(false, $arResult['CATEGORIES'], $arResult['COMPETENTIES'], $arResult['ASSESSMENT_360_ENABLED'], $arResult['ALLOW_EDIT_COMPETECE']);
        ?>
    </div>

    <div class="my-competencies" id="my-competencies">
        <div class="competence-description">
            <?php if ($arResult['ASSESSMENT_360_ENABLED']):?>
                <div class="competence-description-item">
                    <div class="icon-user-score">X.X</div>
                    <div class="competence-description-item-text assessment-item"><?=Loc::getMessage("IPR_COMP_DESCRIPTION_CURRENT_USER_MARK")?></div><span data-hint="<?= htmlspecialchars(Loc::getMessage('IPR_COMP_DESCRIPTION_USER_CURRENT'),ENT_QUOTES,LANG_CHARSET) ?>"></span>
                </div>
            <?php endif;?>
            <div class="competence-description-item">
                <div class="icon-user-not-comp"></div>
                <div class="competence-description-item-text"><?=Loc::getMessage("IPR_COMP_DESCRIPTION_USER_HAS_NOT_COMP")?></div>
            </div>
            <div class="competence-description-item">
                <div class="icon-user-has-comp"></div>
                <div class="competence-description-item-text"><?=Loc::getMessage("IPR_COMP_DESCRIPTION_USER_HAS_COMP")?></div>
            </div>
            <div class="competence-description-item">
                <div class="icon-user-is-expert"></div>
                <div class="competence-description-item-text"><?=Loc::getMessage("IPR_COMP_DESCRIPTION_USER_IS_EXPERT")?></div>
            </div>
        </div>
        <?if ($arResult['ASSESSMENT_360_ENABLED']):?>
            <div class="competence-score">
                <div class="competence-score-header"><?=Loc::getMessage("IPR_COMP_SCORE_CAPTION")?></div>
                <div class="competence-score-content <?=!count($arResult['COMPLETE_SCORES']) ? 'with-padding' : ''?>">
                    <?if (!$arResult['HAS_ASSESSMENT_CARDS']):?>
                        <div class="competence-score-warning">
                            <div class="competence-score-warning-icon"></div>
                            <div class="competence-score-warning-content"><?=Loc::getMessage("IPR_COMP_SCORE_NULL", ["#USER_NAME#" => $arResult['USER']['FORMAT_NAME']])?></div>
                        </div>
                    <?elseif (!$arResult['HAS_COMPLETE_STATUS']):?>
                        <div class="competence-score-warning">
                            <div class="competence-score-warning-icon"></div>
                            <div class="competence-score-warning-content"><?=Loc::getMessage("IPR_COMP_SCORE_NOT_FINISHED", ["#USER_NAME#" => $arResult['USER']['FORMAT_NAME']])?></div>
                        </div>
                    <?elseif(count($arResult['COMPLETE_SCORES'])):?>
                        <div class="competence-score-table">
                            <div class="competence-score-table-heading competence-score-table-row">
                                <div><?=Loc::getMessage("IPR_COMP_COMPLETED_SCORES_COUNT")?></div>
                                <div><?=Loc::getMessage("IPR_COMP_COMPLETED_SCORES_DATE")?></div>
                            </div>
                            <?foreach ($arResult['COMPLETE_SCORES'] as $score) :?>
                                <div class="competence-score-table-row">
                                    <div><?=$score['COMPETENCIES_COUNT']?></div>
                                    <div><a href="<?=$score['LINK']?>" target="_blank"><?=$score['DATE']?></a></div>
                                </div>
                            <?endforeach;?>
                        </div>
                    <?endif;?>
                </div>
            </div>
        <?endif;?>
    </div>
</div>

<?
$messages = Loc::loadLanguageFile(__FILE__);
?>
<script>
    BX.message(<?=CUtil::PhpToJSObject($messages)?>);

    BX.IPR.CompetenciesList.init(
        <?=$arParams['IBLOCK_ID']?>,
        <?=\CUtil::PhpToJSObject($arResult['ALLOW_CONTROL_COMPETECE'])?>,
        <?=\CUtil::PhpToJSObject($arResult['ALLOW_EDIT_COMPETECE'])?>);

    BX.ready(function () {
        BX.UI.Hint.init(BX('#workarea'));
    });
</script>
