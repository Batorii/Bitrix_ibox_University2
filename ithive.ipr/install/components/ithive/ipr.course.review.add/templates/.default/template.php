<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();
use Bitrix\Main\Localization\Loc;
/** @var array $arParams */
/** @var array $arResult */
/** @var CMain $APPLICATION */
use \IPR\Controller\LearningLanding;
?>

<?php
if ($arParams['IFRAME']) {
    $APPLICATION->SetTitle(Loc::getMessage('SLIDER_TITLE'));
}

?>

<div id="ithive">

    <input type="hidden" name="course" id="course" value="<?= $arParams['COURSE_ID'] ?>">
    <input type="hidden" name="forum" id="forum" value="<?= $arResult['FORUM_ID'] ?>">
    <input type="hidden" name="topic" id="topic" value="<?= $arResult['TOPIC_ID'] ?>">
    <input type="hidden" name="hash" id="hash" value="<?= $arResult['HASH'] ?>">
    <input type="hidden" name="islanding" id="islanding" value="<?=$arParams['IS_LANDING']?>">

    <?php
    $APPLICATION->IncludeComponent(
        "ithive:ipr.courses.rating",
        "",
        [
            'COURSE_ID' => $arParams['COURSE_ID'],
            'DETAIL' => 'Y',
            'LABEL' => Loc::getMessage('REVIEW_RATING_TITLE'),
            'SINGLE_VOTE' => 'Y',
            'USE_LIKE_INPUT' => 'Y'
        ]
    );
    ?>

    <label for="course_review"><?= Loc::getMessage('REVIEW_ABOUT_COURSE') ?></label>
    <textarea
            name="course_review"
            id="course_review"
            class="ithive_textarea <?=$arParams['IFRAME'] ? 'ithive_textarea__slider' : ''?>"
    ><?=$arResult['REVIEW_DATA']['USER_REVIEW']?></textarea>


    <?php
    if (isset($arResult['USER_COURSE_RESULT']['RESULT_TEST_LIST']) && count($arResult['USER_COURSE_RESULT']['RESULT_TEST_LIST']) > 0) { ?>
    <input
            type="checkbox"
            class="ithive_checkbox"
            name="show_info_test_passing"
            id="show_info_test_passing"
    />
        <label for="show_info_test_passing">
            <?= Loc::getMessage('ADD_COURSE_PROGRESS_INFO') ?>
        </label>
        <input
                type="checkbox"
                class="ithive_checkbox"
                name="show_result_test_passing"
                id="show_result_test_passing"
        />
        <label class="hidden" for="show_result_test_passing">
            <?= Loc::getMessage('ADD_TEST_PASSING_RESULT') ?>
        </label>
        <div class="ithive_quote hidden" id="quote"
            <?= $arParams['IFRAME'] ? 'style="width: 100%"' : '' ?>>
        <div class="ithive_quote__icon"></div>
        <span class="ithive_quote__status"><?=$arResult['USER_COURSE_RESULT']['COURSE_COMPLETED'] ? Loc::getMessage('COURSE_COMPLETED').' '.$arResult['USER_COURSE_RESULT']['COURSE_DATE_COMPLETED'] : Loc::getMessage('COURSE_NOT_COMPLETED')?><br></span>
        <div class="ithive_quote__test hidden" id="quote_test">
            <?php foreach ($arResult['USER_COURSE_RESULT']['RESULT_TEST_LIST'] as $testId => $testData):?>
                <?php if($testData['WAS_ATTEMPT'] === 'Y'):?>
                    <?='<span class="js_test_item">'.Loc::getMessage('TEST').' "'.$testData['TEST_TITLE'].'" - '.$testData['LAST_SCORE'].' / '.$testData['MAX_SCORE'].' '.Loc::getMessage('POINTS').' ('.$testData['CURRENT_PERCENT'].'%)'.$testData['PERCENT_LABEL'].'<br>'.'</span>'?>
                <?php else:?>
                    <?='<span class="js_test_item">'.Loc::getMessage('TEST').' "'.$testData['TEST_TITLE'].'" - '.Loc::getMessage('NO_ATTEMPTS').'<br>'.'</span>'?>
                <?php endif;?>
            <?php endforeach;?>
        </div>
    </div>
    <?php } ?>

    <?php if (!array_key_exists('IFRAME', $arParams)):?>
        <div class="ithive_buttons">
            <button class="ithive_buttons__submit" id="ui-button-panel-save">
                <?=Loc::getMessage('SUBMIT')?>
            </button>
        </div>
    <?php endif;?>

</div>

<?php
$messages = Loc::loadLanguageFile(__FILE__);
?>

<script>
    BX.ready(function () {
        BX.message(<?=CUtil::PhpToJSObject($messages)?>);
        BX.Ithive.IPR.Course.Review.Add.init({
            common: {
                componentName: '<?=$this->getComponent()->getName()?>',
                isSlider: <?=$arParams['IFRAME'] ? 'true' : 'false' ?>
            },
            data: {
                showInfo: <?= $arResult['REVIEW_DATA']['SHOW_INFO'] === 'Y' ? 'true' : 'false' ?>,
                showResult: <?= $arResult['REVIEW_DATA']['SHOW_RESULT'] === 'Y' ? 'true' : 'false' ?>,
                existReview: <?= $arResult['REVIEW_DATA']['EXIST_REVIEW'] === 'Y' ? 'true' : 'false' ?>
            },
            nodeList: {
                rating: document.getElementById('rating_<?=$arParams['COURSE_ID']?>_rating_input'),
                review: document.getElementById('course_review'),
                showInfo: document.getElementById('show_info_test_passing'),
                showResult: document.getElementById('show_result_test_passing'),
                quote: document.getElementById('quote'),
                quoteTest: document.getElementById('quote_test'),
                submit: document.getElementById('ui-button-panel-save'),
                course: document.getElementById('course'),
                islanding: document.getElementById('islanding'),
                forum: document.getElementById('forum'),
                topic: document.getElementById('topic'),
                hash: document.getElementById('hash')
            },
        });
    });
</script>