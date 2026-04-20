<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
    die();
}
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
?>

<?php
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Page\Asset;
?>

<?php
Asset::getInstance()->addCss('/bitrix/templates/.default/components/bitrix/learning.test/mobile/style.css');
?>

<?= $arResult['ERROR_MESSAGE'] ?>

<?php if ($arResult['QUESTIONS_COUNT'] > 0): ?>

    <div class="ithive__learning_test_self__mobile">

        <div class="title">
            <?= Loc::getMessage('LEARNING_QUESTION_S') ?>
        </div>

        <div class="questions">

            <?php for ($tabIndex = 1; $tabIndex <= $arResult['QUESTIONS_COUNT']; $tabIndex++): ?>
                <div
                    onclick="BX.Ithive.Learning.Test.Self.Mobile.selectTab(<?=$tabIndex?>)"
                    id="learn_tab_<?= $arResult["LESSON"]["ID"] ?>_<?= $tabIndex ?>"
                    class="question_icon"
                >
                    &nbsp;<?= $tabIndex ?>&nbsp;
                </div>
            <?php endfor; ?>

        </div>

        <?php foreach ($arResult['QUESTIONS'] as $index => $question): ?>

            <div
                id="learn_question_<?= $arResult['LESSON']['ID'] ?>_<?= ($index + 1) ?>"
                class="question"
                style="display:none;"
            >

                <div class="title">
                    <?= $question['NAME'] ?>
                </div>

                <?php if (strlen($question['DESCRIPTION']) > 0): ?>
                    <div class="description">
                        <?= $question['DESCRIPTION'] ?>
                    </div>
                <?php endif; ?>

                <?php if (strlen($question['INCORRECT_MESSAGE']) > 0): ?>
                    <div id="INCORRECT_MESSAGE_FOR_QUESTION_<?= $question['ID'] ?>" class="wrong_answer"
                         style="display:none;">
                        <?= Loc::getMessage('INCORRECT_QUESTION_MESSAGE') . ': ' . $question['INCORRECT_MESSAGE'] ?>
                    </div>
                <?php endif; ?>

                <?php if ($question['FILE'] !== false): ?>

                    <div
                        class="picture"
                        style="background: 100% no-repeat url('<?= $question['FILE']['SRC'] ?>'); background-size: 100% 100%"
                    ></div>

                <?php endif; ?>

                <div class="choice_text">
                    <?php
                    if ($question['QUESTION_TYPE'] === 'T') {
                        echo Loc::getMessage('LEARNING_INPUT_ANSWER');
                    } else {
                        echo Loc::getMessage('LEARNING_SELECT_ANSWER');
                    }
                    ?>
                </div>

                <form
                    name="form_self_<?= $arResult['LESSON']['ID'] ?>_<?= ($index + 1) ?>"
                    onSubmit="return false;"
                    action=""
                >

                    <input
                        type="hidden"
                        name="QUESTION_TYPE"
                        id="question_type_<?=$question['ID']?>"
                        value="<?=$question['QUESTION_TYPE']?>"
                    />

                    <?php $iMax = count($question['ANSWERS'])?>

                    <?php for ($i = 0; $i < $iMax; $i++):?>

                    <div
                        class="learn-answer"
                        id="correct_<?= $arResult["LESSON"]["ID"] ?>_<?= ($index + 1) ?>_<?= $i ?>">
                    </div>

                    <?php if ($question['QUESTION_TYPE'] === 'S'): ?>

                            <label>
                                <input
                                    type="radio"
                                    name="answer"
                                    onclick="BX.Ithive.Learning.Test.Self.Mobile.changeAnswer(<?=$question['ID']?>);"
                                />
                            </label>
                            <span class="answer">
                                <?=$question['ANSWERS'][$i]['ANSWER']?>
                            </span>

                    <?php elseif ($question['QUESTION_TYPE'] === 'M'): ?>

                            <label>
                                <input
                                    type="checkbox"
                                    name="answer"
                                    onclick="BX.Ithive.Learning.Test.Self.Mobile.changeAnswer(<?=$question['ID']?>);"
                                />

                                <?php if (isset($question['ANSWERS'][$i]['IMAGE'])): ?>
                                <div
                                    class="question_item_picture"
                                    style="background: 100% no-repeat url('<?= $question['ANSWERS'][$i]['IMAGE'] ?>'); background-size: 100% 100%">
                                </div>
                                <?php endif; ?>
                            </label>
                            <span class="answer">
                                <?=$question['ANSWERS'][$i]['ANSWER']?>
                            </span>

                    <?php elseif ($question['QUESTION_TYPE'] === 'R'): ?>

                        <?php if ($question['CUSTOM_TYPE'] === 'C'): ?>

                            <?php $iMax = count($question['ANSWERS'])?>

                            <div class="ratio">
                                <div class="item">
                                    <div class="number">
                                        <?=$i+1?>.
                                    </div>
                                    <div class="original">
                                        <?= $question['ANSWERS'][$i]['ANSWER_ORIGINAL'] ?>
                                    </div>
                                </div>
                                <div class="item">
                                    <div class="icon"></div>
                                    <div class="icon_choice"></div>
                                    <select
                                        name="answer[<?= $question['ANSWERS_ORIGINAL'][$i]['ID'] ?>]"
                                        onChange="BX.Ithive.Learning.Test.Self.Mobile.changeAnswer(<?=$question['ID']?>);"
                                    >
                                        <option value="0"> </option>
                                        <?php for ($j = 0; $j < $iMax; $j++):?>
                                            <option value="<?=$question['ANSWERS'][$j]['ID']?>"><?=$question['ANSWERS'][$j]['ANSWER']?></option>
                                        <?php endfor?>
                                    </select>
                                    <div class="select_icon"></div>
                                </div>
                            </div>

                        <?php else: ?>

                            <div class="sorting">
                                <div class="number">
                                    <?=$i+1?>.
                                </div>
                                <select
                                    name="answer[<?=$question['ANSWERS_ORIGINAL'][$i]['ID']?>]"
                                    onChange="BX.Ithive.Learning.Test.Self.Mobile.changeAnswer(<?=$question['ID']?>);"
                                >
                                    <option value="0"> </option>
                                    <?php $iMax = count($question['ANSWERS'])?>
                                    <?php for ($j = 0; $j < $iMax; $j++):?>
                                        <option value="<?=$question['ANSWERS'][$j]['ID']?>"><?=$question['ANSWERS'][$j]['ANSWER']?></option>
                                    <?php endfor?>
                                </select>
                            </div>

                        <?php endif;?>

                    <?php endif; ?>

                    <input type="hidden" name="right_<?= $i ?>" value="<?= $question['ANSWERS'][$i]['CORRECT'] ?>"/>

                    <?php endfor; ?>

                    <?php
                    $jsIncorrectBlockId = 'null';
                    if (strlen($question['INCORRECT_MESSAGE']) > 0) {
                        $jsIncorrectBlockId = "'INCORRECT_MESSAGE_FOR_QUESTION_" . (int)$question['ID'] . "'";
                    }
                    ?>

                    <div class="buttons">

                        <input
                            type="submit"
                            name="submit"
                            class="submit"
                            value="<?=Loc::getMessage('LEARNING_SUBMIT_ANSWER')?>"
                            disabled="disabled"
                            onclick="BX.Ithive.Learning.Test.Self.Mobile.checkAnswer(<?=$jsIncorrectBlockId?>);"
                        >

                        <input
                            type="button"
                            name="back"
                            class="back"
                            onclick="BX.Ithive.Learning.Test.Self.Mobile.goToQuestion('back')"
                            value="<?=Loc::getMessage('BACK')?>"
                        >

                        <input
                            type="button"
                            name="next"
                            class="next"
                            onclick="BX.Ithive.Learning.Test.Self.Mobile.goToQuestion('next')"
                            value="<?=Loc::getMessage('NEXT')?>"
                        >

                    </div>

                </form>

            </div>

        <?php endforeach ?>

    </div>

    <noscript><?= Loc::getMessage('LEARNING_ENABLE_JAVASCRIPT') ?></noscript>

<?php endif ?>
<script type="text/javascript">
    BXMobileApp.UI.Page.TopBar.title.setText('<?=$arResult['LESSON']['NAME']?>');
    BXMobileApp.UI.Page.TopBar.title.show();
    BX.ready(function (){
       BX.Ithive.Learning.Test.Self.Mobile.init({
           testID: <?=$arResult['LESSON']['ID']?>,
           activeTab: 1,
           questionsCount: <?=count($arResult['QUESTIONS'])?>,
           questionPrefix: 'learn_question_' + '<?=$arResult['LESSON']['ID']?>' + '_',
           tabPrefix: 'learn_tab_' + '<?=$arResult['LESSON']['ID']?>' + '_',
           formPrefix: 'form_self_' + '<?=$arResult['LESSON']['ID']?>' + '_',
        })
    });
</script>
