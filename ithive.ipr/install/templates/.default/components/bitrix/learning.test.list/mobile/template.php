<?php
if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();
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
use Bitrix\Main\Localization\Loc;
use IPR\API\Course\Course;
?>

<div class="ithive__learning_test_list__mobile">

    <?php foreach ($arResult['TESTS'] as $test): ?>

    <div class="container <?=($test['BUTTON_MESSAGE_TYPE'] === 'LEARNING_BTN_START' ? '' : 'white')?>">

        <div class="title">
            <?=$test['NAME']?>
        </div>

        <?php if (strlen($test['DESCRIPTION']) > 0): ?>
        <div class="description">
            <?=$test['DESCRIPTION']?>
        </div>
        <?php endif; ?>

        <table>
            <tbody>
                <tr>
                    <td>
                        <?=Loc::getMessage('LEARNING_TEST_ATTEMPT_LIMIT')?>:
                    </td>
                    <td>
                        <?=($test['ATTEMPT_LIMIT'] > 0) ? $test['ATTEMPT_LIMIT'] : Loc::getMessage('LEARNING_TEST_ATTEMPT_UNLIMITED')?>
                    </td>
                </tr>
                <tr>
                    <td>
                        <?=Loc::getMessage('LEARNING_TEST_TIME_LIMIT')?>:
                    </td>
                    <td>
                        <?=($test['TIME_LIMIT'] > 0) ? $test['TIME_LIMIT'].' '.Loc::getMessage('LEARNING_TEST_TIME_LIMIT_MIN') : Loc::getMessage('LEARNING_TEST_ATTEMPT_UNLIMITED')?>
                    </td>
                </tr>
                <tr>
                    <td>
                        <?=Loc::getMessage('LEARNING_PASSAGE_TYPE')?>:
                    </td>
                    <td>
                        <?php
                        switch ($test['PASSAGE_TYPE'])
                        {
                            case '1':
                                echo Loc::getMessage('LEARNING_PASSAGE_FOLLOW_NO_EDIT');
                                break;
                            case '2':
                                echo Loc::getMessage('LEARNING_PASSAGE_FOLLOW_EDIT');
                                break;
                            default:
                                echo Loc::getMessage('LEARNING_PASSAGE_NO_FOLLOW_NO_EDIT');
                                break;
                        }
                        ?>
                    </td>
                </tr>
            </tbody>
        </table>

        <?php if ($test['PREVIOUS_TEST_ID'] > 0 && $test['PREVIOUS_TEST_SCORE'] > 0 && $test['PREVIOUS_TEST_LINK']): ?>
        <div class="notification">
            <?=str_replace(
                    [
                        '#TEST_LINK#',
                        '#TEST_SCORE#'
                    ],
                    [
                        '"'.$test['PREVIOUS_TEST_LINK'].'"',
                        $test['PREVIOUS_TEST_SCORE']
                    ],
                    Loc::getMessage('LEARNING_PREV_TEST_REQUIRED')
            )?>
        </div>
        <?php endif; ?>

        <form action="<?=$test['TEST_DETAIL_URL']?>" method="post">
            <input type="hidden" name="ID" value="<?=$test['ID']?>"/>
            <input type="hidden" name="COURSE_ID" value="<?=$test['COURSE_ID']?>"/>
            <input type="submit" name="next" value="<?=Loc::getMessage($test['BUTTON_MESSAGE_TYPE'])?>"/>
        </form>

    </div>

    <?php endforeach; ?>

</div>

<script>
if (BX.browser.IsMobile()) {
    BXMobileApp.UI.Page.TopBar.title.setText('<?=Loc::getMessage('TOTAL_TESTS')?>');
    BXMobileApp.UI.Page.TopBar.title.setDetailText('<?=Course::getCourse($arParams['COURSE_ID'])['NAME']?>');
    BXMobileApp.UI.Page.TopBar.title.show();
}
</script>
