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

use Bitrix\Main\Localization\Loc;
use IPR\API\Course\Course;

\Bitrix\Main\UI\Extension::load("ui.dialogs.messagebox");

$ipr = new IthiveiprInclude;

?>

<?php if (sizeof($arResult["ACCESS_ERRORS"])): ?>

    <?php foreach ($arResult["ACCESS_ERRORS"] as $error): ?>
        <p><font class="errortext"><?php echo $error ?></font></p>
    <?php endforeach ?>

<?php else: ?>

    <?php if (!empty($arResult["QUESTION"])): ?>

        <?php if (is_array($arResult["INCORRECT_QUESTION"])): ?>
            <div id="learn-test-message">
                <?php if ($arResult["INCORRECT_QUESTION"]["ID"] != $arResult["QUESTION"]["ID"]): ?>
                    <?= Loc::getMessage("INCORRECT_QUESTION_NAME"); ?>: <?php echo $arResult["INCORRECT_QUESTION"]["NAME"] ?>
                    <br/>
                <?php endif ?>
                <?= Loc::getMessage("INCORRECT_QUESTION_MESSAGE"); ?>
                : <?php echo $arResult["INCORRECT_QUESTION"]["INCORRECT_MESSAGE"] ?>
            </div>
        <?php endif ?>

        <div class="learn-test-tabs">
            <div class="title">
                <?= Loc::getMessage("LEARNING_QUESTION_TITLE") ?>
            </div>

            <?php if ($arResult["TEST"]["PASSAGE_TYPE"] == 2 && $arResult["NAV"]["PREV_NOANSWER"] != $arResult["NAV"]["PREV_QUESTION"] && $arResult["NAV"]["PREV_NOANSWER"]): ?>

                <a class="previous" href="<?= $arResult["QBAR"][$arResult["NAV"]["PREV_NOANSWER"]]["URL"] ?>"
                   title="<?= Loc::getMessage("LEARNING_QBAR_PREVIOUS_NOANSWER_TITLE") ?>">&lsaquo;&lsaquo;</a>
                <a class="first" href="<?= $arResult["QBAR"][$arResult["NAV"]["PREV_QUESTION"]]["URL"] ?>"
                   title="<?= Loc::getMessage("LEARNING_QBAR_PREVIOUS_TITLE") ?>">&lsaquo;</a>

            <?php elseif ($arResult["NAV"]["PREV_QUESTION"]): ?>
                <a class="previous" href="<?= $arResult["QBAR"][$arResult["NAV"]["PREV_QUESTION"]]["URL"] ?>"
                   title="<?= Loc::getMessage("LEARNING_QBAR_PREVIOUS_TITLE") ?>">&lsaquo;</a>
            <?php endif ?>


            <?php while ($arResult["NAV"]["START_PAGE"] <= $arResult["NAV"]["END_PAGE"]): ?>

                <?php if ($arResult["NAV"]["START_PAGE"] == $arResult["NAV"]["PAGE_NUMBER"]): ?>
                    <a class="selected"
                       title="<?= Loc::getMessage("LEARNING_QBAR_CURRENT_TITLE") ?>"><?= $arResult["NAV"]["START_PAGE"] ?>
                    </a>
                <?php elseif ($arResult["QBAR"][$arResult["NAV"]["START_PAGE"]]["ANSWERED"] === "Y"): ?>

                    <?php if ($arResult["TEST"]["PASSAGE_TYPE"] == 2): ?>
                        <a href="<?= $arResult["QBAR"][$arResult["NAV"]["START_PAGE"]]["URL"] ?>" class="answered"
                           title="<?= Loc::getMessage("LEARNING_QBAR_ANSWERED_TITLE") ?>"><?= $arResult["NAV"]["START_PAGE"] ?>
                        </a>
                    <?php else: ?>
                        <a class="disabled"
                           title="<?= Loc::getMessage("LEARNING_QBAR_ANSWERED_TITLE") ?>"><?= $arResult["NAV"]["START_PAGE"] ?>
                        </a>
                    <?php endif ?>

                <?php else: ?>

                    <?php if ($arResult["TEST"]["PASSAGE_TYPE"] == 0): ?>
                        <a title="<?= Loc::getMessage("LEARNING_QBAR_NOANSWERED_TITLE") ?>"><?= $arResult["NAV"]["START_PAGE"] ?>
                        </a>
                    <?php else: ?>
                        <a title="<?= Loc::getMessage("LEARNING_QBAR_NOANSWERED_TITLE") ?>"
                           href="<?= $arResult["QBAR"][$arResult["NAV"]["START_PAGE"]]["URL"] ?>"><?= $arResult["NAV"]["START_PAGE"] ?>
                        </a>
                    <?php endif ?>

                <?php endif; ?>

                <?php
                $arResult["NAV"]["START_PAGE"]++;
            endwhile;
            ?>

            <?php if ($arResult["TEST"]["PASSAGE_TYPE"] === 2 && $arResult["NAV"]["NEXT_NOANSWER"] !== $arResult["NAV"]["NEXT_QUESTION"] && $arResult["NAV"]["NEXT_NOANSWER"]): ?>

                <a class="last" href="<?= $arResult["QBAR"][$arResult["NAV"]["NEXT_QUESTION"]]["URL"] ?>"
                   title="<?= Loc::getMessage("LEARNING_QBAR_NEXT_TITLE") ?>">&rsaquo;</a>
                <a class="next" href="<?= $arResult["QBAR"][$arResult["NAV"]["NEXT_NOANSWER"]]["URL"] ?>"
                   title="<?= Loc::getMessage("LEARNING_QBAR_NEXT_NOANSWER_TITLE") ?>">&rsaquo;&rsaquo;</a>

            <?php elseif ($arResult["NAV"]["NEXT_QUESTION"]): ?>
                <a class="next" href="<?= $arResult["QBAR"][$arResult["NAV"]["NEXT_QUESTION"]]["URL"] ?>"
                   title="<?= Loc::getMessage("LEARNING_QBAR_NEXT_TITLE") ?>">&rsaquo;</a>
            <?php endif ?>

            <?php if ($arResult["TEST"]["TIME_LIMIT"] > 0 && $arParams["SHOW_TIME_LIMIT"] === "Y"): ?>
                <div id="learn-test-timer"
                     title="<?= Loc::getMessage("LEARNING_TEST_TIME_LIMIT"); ?>"><?= $arResult["SECONDS_TO_END_STRING"] ?></div>
                <script type="text/javascript">
                    var clockID = null;
                    clockID = setTimeout("UpdateClock(<?=$arResult["SECONDS_TO_END"]?>)", 950);
                </script>
            <?php endif ?>

            <?php if ((int)$arResult["TEST"]["CURRENT_INDICATION"] > 0): ?>
                <div class="current_result_control">
                    <?php if ($arResult["TEST"]["CURRENT_INDICATION_PERCENT"] === "Y"): ?>
                        <?= Loc::getMessage("LEARNING_CURRENT_RIGHT_COUNT") ?> - <?= $arResult["COMPLETE_PERCENT"] ?>%.
                    <?php endif ?>

                    <?php if ($arResult["TEST"]["CURRENT_INDICATION_MARK"] === "Y" && $arResult["CURRENT_MARK"]): ?>
                        <?= Loc::getMessage("LEARNING_CURRENT_MARK") ?> - <?= $arResult["CURRENT_MARK"] ?>.
                    <?php endif ?>
                </div>
            <?php endif ?>

        </div>

        <div class="learn-question-cloud">

            <div class="learn-question-name"><?= $arResult["QUESTION"]["NAME"] ?>
                <?php if (strlen($arResult["QUESTION"]["DESCRIPTION"]) > 0): ?>
                    <br/><?= $arResult["QUESTION"]["DESCRIPTION"] ?>
                <?php endif ?>
            </div>
        </div>

        <?php if ($arResult["QUESTION"]["FILE"] !== false): ?>
            <div class="question_picture" style="background-image: url('<?=$arResult["QUESTION"]["FILE"]["SRC"]?>');"></div>
        <?php endif ?>

        <b>
            <?php if ($arResult["QUESTION"]["QUESTION_TYPE"] === "T"): ?>
                <div class="question_type_title">
                    <?= Loc::getMessage("LEARNING_INPUT_ANSWER") ?>
                </div>
            <?php else: ?>
                <div class="question_type_title">
                    <?= Loc::getMessage("LEARNING_CHOOSE_ANSWER") ?>
                </div>
            <?php endif; ?>
        </b>

        <form name="learn_test_answer" action="<?= $arResult["ACTION_PAGE"] ?>" method="post">
            <?= bitrix_sessid_post() ?>
            <input type="hidden" name="TEST_RESULT"
                   value="<?= $arResult["QBAR"][$arResult["NAV"]["PAGE_NUMBER"]]["ID"] ?>">
            <input type="hidden" name="<?= $arParams["PAGE_NUMBER_VARIABLE"] ?>"
                   value="<?= ($arResult["NAV"]["PAGE_NUMBER"] + 1) ?>">
            <input type="hidden" name="back_page" value="<?= $arResult["SAFE_REDIRECT_PAGE"] ?>"/>

            <?php if ($arResult["QUESTION"]["QUESTION_TYPE"] === "T"): ?>
                <textarea name="answer" rows="5"
                          cols="60"><?php echo(isset($arResult["QBAR"][$arResult["NAV"]["PAGE_NUMBER"]]["RESPONSE"]) ? implode(',', $arResult["QBAR"][$arResult["NAV"]["PAGE_NUMBER"]]["RESPONSE"]) : "") ?></textarea>
                <br/>
            <?php elseif ($arResult["QUESTION"]["QUESTION_TYPE"] === "R"): ?>
                <?php if ($arResult['CUSTOM_TYPE'] === $ipr::$QUESTION_TYPE_MATCH_TEXT): ?>
                    <input type="hidden" name="CUSTOM_TEST_RESULT"
                           value="<?= $arResult["QBAR"][$arResult["NAV"]["PAGE_NUMBER"]]["ID"] ?>">
                    <?php
                    $customAnswers = [];
                    for ($i = 0; $i < sizeof($arResult["QUESTION"]["ANSWERS"]); $i++):
                        $customAnswers[] = $arResult["QUESTION"]["ANSWERS"][$i]["ID"];
                        ?>

                        <div class="ratio">

                            <div class="item">

                                <div class="number">
                                    <?=($i + 1)?>.
                                </div>

                                <div class="original">
                                    <?= $arResult["QUESTION"]["ANSWERS"][$i]["ANSWER_ORIGINAL"] ?>
                                </div>

                            </div>

                            <div class="item">

                                <div class="icon"></div>

                                <div class="icon_choice"></div>

                                <select name="answer[]">
                                    <option value="0">&nbsp;</option>
                                    <?php foreach ($arResult['RANDOM'] as $j): ?>
                                        <option value="<?php echo $arResult["QUESTION"]["ANSWERS"][$j]["ID"] ?>" <?php echo($arResult["QUESTION"]["ANSWERS"][$j]["ID"] == $arResult["QBAR"][$arResult["NAV"]["PAGE_NUMBER"]]["RESPONSE"][$i] ? " selected" : "") ?>><?php echo $arResult["QUESTION"]["ANSWERS"][$j]["ANSWER"] ?></option>
                                    <?php endforeach ?>
                                </select>

                                <div class="select_icon"></div>

                            </div>

                        </div>

                    <?php endfor ?>
                    <input type="hidden" name="CUSTOM_ANSWERS" value="<?= implode(',', $customAnswers) ?>">
                <?php elseif ($arResult['CUSTOM_TYPE'] === $ipr::$QUESTION_TYPE_MATCH_IMAGE) : ?>
                    <input type="hidden" name="CUSTOM_TEST_RESULT"
                           value="<?= $arResult["QBAR"][$arResult["NAV"]["PAGE_NUMBER"]]["ID"] ?>">
                    <input type="hidden" name="CUSTOM_ANSWERS"
                           value="<?= implode(',', $arResult["QUESTION"]["ANSWERS"]) ?>">
                    <?php
                    $customAnswers = [];
                    for ($i = 0; $i < sizeof($arResult["QUESTION"]["ANSWERS"]); $i++):
                        $customAnswers[] = $arResult["QUESTION"]["ANSWERS"][$i]["ID"];
                        ?>
                        <div class="sorting question-image-block">
                            <div class="answer-image">
                                <?php echo $i + 1 ?>.
                                <?= $arResult["QUESTION"]["ANSWERS"][$i]["ANSWER"] ?>
                            </div>

                            <div class="question-image-block answer-image-block" style=""></div>

                            <select class="hidden" name="answer[]">
                                <option value="0">&nbsp;</option>
                                <?php foreach ($arResult['RANDOM'] as $j): ?>
                                    <option value="<?php echo $arResult["QUESTION"]["ANSWERS"][$j]["ID"] ?>" <?php echo($arResult["QUESTION"]["ANSWERS"][$j]["ID"] == $arResult["QBAR"][$arResult["NAV"]["PAGE_NUMBER"]]["RESPONSE"][$i] ? " selected" : "") ?>><?php echo $arResult["QUESTION"]["ANSWERS"][$j]["ANSWER"] ?></option>
                                <?php endforeach ?>
                            </select>
                            <a class="select-image"
                               href="javascript:void(0);"><?= Loc::getMessage("SELECT_IMAGE") ?></a>
                            <div class="images-block-hidden hidden">
                                <?php foreach ($arResult['RANDOM'] as $j): ?>
                                    <div data-image="<?php echo $arResult["QUESTION"]["ANSWERS"][$j]["ID"] ?>"
                                         class="question-image-block question-select-block"
                                         style="background-image: url('<?= $arResult["QUESTION"]["ANSWERS"][$j]['IMAGE']['src'] ?>');"></div>
                                <?php endforeach ?>
                            </div>
                        </div>
                    <?php endfor ?>
                    <input type="hidden" name="CUSTOM_ANSWERS" value="<?= implode(',', $customAnswers) ?>">
                <?php else: ?>
                    <?php
                    shuffle($arResult["QUESTION"]["ANSWERS"]);
                    for ($i = 0; $i < sizeof($arResult["QUESTION"]["ANSWERS"]); $i++):?>

                        <div class="sorting">

                            <div class="number">
                                <?=($i + 1)?>.
                            </div>

                            <select name="answer[]">
                                <option value="0">&nbsp;</option>
                                <?php foreach ($arResult["QUESTION"]["ANSWERS"] as $key => $item) { ?>
                                    <option value="<?php echo $arResult["QUESTION"]["ANSWERS"][$key]["ID"] ?>" <?php echo($arResult["QUESTION"]["ANSWERS"][$key]["ID"] == $arResult["QBAR"][$arResult["NAV"]["PAGE_NUMBER"]]["RESPONSE"][$i] ? " selected" : "") ?>><?php echo $arResult["QUESTION"]["ANSWERS"][$key]["ANSWER"] ?></option>
                                <?php } ?>
                            </select>

                            <div class="select_icon"></div>

                        </div>

                    <?php endfor ?>
                <?php endif; ?>
            <?php else: ?>
                <?php foreach ($arResult["QUESTION"]["ANSWERS"] as $arAnswer): ?>

                    <?php if ($arResult["QUESTION"]["QUESTION_TYPE"] === "M"): ?>
                        <?php if ($arResult['CUSTOM_TYPE'] === $ipr::$QUESTION_TYPE_IMAGE): ?>
                            <label class="question-image">
                                <input type="checkbox" name="answer[]" value="<?= $arAnswer["ID"] ?>"
                                       <?php if (in_array($arAnswer["ID"], $arResult["QBAR"][$arResult["NAV"]["PAGE_NUMBER"]]["RESPONSE"])): ?>checked <?php endif ?>/><span><?= $arAnswer["ANSWER"] ?></span>
                                <br>
                                <?php if (isset($arAnswer['IMAGE'])): ?>

                                    <div class="question_item_picture"
                                         style="background-image: url('<?=$arAnswer['IMAGE']['src']?>');"></div>

                                <?php endif; ?>
                            </label>
                        <?php else: ?>
                            <label><input type="checkbox" name="answer[]" value="<?= $arAnswer["ID"] ?>"
                                          <?php if (in_array($arAnswer["ID"], $arResult["QBAR"][$arResult["NAV"]["PAGE_NUMBER"]]["RESPONSE"])): ?>checked <?php endif ?>/><span><?= $arAnswer["ANSWER"] ?></span>
                            </label>
                        <?php endif; ?>
                    <?php elseif ($arResult["QUESTION"]["QUESTION_TYPE"] === "S"): ?>
                        <label><input type="radio" name="answer" value="<?= $arAnswer["ID"] ?>"
                                      <?php if (in_array($arAnswer["ID"], $arResult["QBAR"][$arResult["NAV"]["PAGE_NUMBER"]]["RESPONSE"])): ?>checked <?php endif ?>/><span><?= $arAnswer["ANSWER"] ?></span>
                        </label>
                    <?php endif ?>

                <?php endforeach ?>
            <?php endif ?>

            <br/>

            <?php if ($arResult["TEST"]["PASSAGE_TYPE"] > 0 && $arResult["NAV"]["PREV_QUESTION"]): ?>
                <input type="submit" name="previous"
                       onClick="javascript:window.location='<?= CUtil::JSEscape($arResult["QBAR"][$arResult["NAV"]["PREV_QUESTION"]]["URL"]) ?>'; return false;"
                       value="<?= Loc::getMessage("LEARNING_BTN_PREVIOUS") ?>"/>
            <?php endif ?>

            <input type="submit" name="next"
                   value="<?= Loc::getMessage("LEARNING_BTN_NEXT") ?>"<?php if ($arResult["TEST"]["PASSAGE_TYPE"] == 0): ?> OnClick="return <?php if ($arResult["QUESTION"]["QUESTION_TYPE"] == "R"): ?>checkSorting('<?= Loc::getMessage("LEARNING_INVALID_SORT_CONFIRM") ?>');<?php else: ?>checkForEmpty('<?php if ($arResult["QUESTION"]["QUESTION_TYPE"] == "T"): ?><?= Loc::getMessage("LEARNING_EMPTY_RESPONSE_CONFIRM") ?><?php else: ?><?= Loc::getMessage("LEARNING_NO_RESPONSE_CONFIRM") ?><?php endif ?>');<?php endif ?>"<?php endif ?>>

            <div class="finish-btn" onClick="confirmFinish();"><?= Loc::getMessage("LEARNING_BTN_FINISH") ?></div>

            <input type="hidden" name="ANSWERED" value="Y">

        </form>

    <?php elseif ($arResult["TEST_FINISHED"] === true): ?>

        <?php ShowError($arResult["ERROR_MESSAGE"]); ?>

        <div class="simple_text">
            <?= Loc::getMessage("LEARNING_COMPLETED") ?>
        </div>

        <?php if ($arResult["ATTEMPT"]["COMPLETED"]): ?>
            <?php if ($arResult["ATTEMPT"]["COMPLETED"] === "N"): ?>
                <div class="unsuccess_text">
                    <?= Loc::getMessage("LEARNING_TEST_FAILED") ?>
                </div>
            <?php elseif ($arResult["ATTEMPT"]["COMPLETED"] === "Y"): ?>
                <div class="success_text">
                    <?= Loc::getMessage("LEARNING_TEST_PASSED") ?>
                </div>
            <?php endif ?>
        <?php endif ?>

        <?php if ((int)$arResult["TEST"]["FINAL_INDICATION"] > 0): ?>

            <table class="ithive_test_result">
                <tbody>

                <?php if ($arResult["TEST"]["FINAL_INDICATION_CORRECT_COUNT"] === "Y"): ?>
                    <tr>
                        <td>
                            <?= Loc::getMessage("LEARNING_RESULT_QUESTIONS_COUNT") ?>
                        </td>
                        <td>
                            <?= $arResult["ATTEMPT"]["QUESTIONS"] ?>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <?= Loc::getMessage("LEARNING_RESULT_RIGHT_COUNT") ?>
                        </td>
                        <td>
                            <?= $arResult["ATTEMPT"]["CORRECT_COUNT"] ?>
                        </td>
                    </tr>
                <?php endif ?>

                <?php
                $percent = round($arResult["ATTEMPT"]["SCORE"] / $arResult["ATTEMPT"]["MAX_SCORE"] * 100, 2);
                ?>

                <?php if ($arResult["TEST"]["FINAL_INDICATION_SCORE"] === "Y"): ?>
                    <tr>
                        <td>
                            <?= Loc::getMessage("LEARNING_RESULT_MAX_SCORE") ?>
                        </td>
                        <td>
                            <?= $arResult["ATTEMPT"]["MAX_SCORE"] ?>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <?= Loc::getMessage('LEARNING_RESULT_SCORE') ?>
                        </td>
                        <td>
                            <?= $arResult["ATTEMPT"]["SCORE"] ?> (<?= $percent ?>%)
                        </td>
                    </tr>
                <?php endif ?>

                <?php if (
                    $arResult["ATTEMPT"]["MARK"] &&
                    (
                        $arResult["ATTEMPT"]["COMPLETED"] === "Y" ||
                        (
                            $arResult["ATTEMPT"]["COMPLETED"] === "N" &&
                            $percent < $arResult["TEST"]["COMPLETED_SCORE"]
                        )
                    )
                ): ?>

                    <?php if ($arResult["TEST"]["FINAL_INDICATION_MARK"] === "Y"): ?>
                        <tr>
                            <td>
                                <?= Loc::getMessage("LEARNING_RESULT_MARK") ?>
                            </td>
                            <td>
                                <?= $arResult["ATTEMPT"]["MARK"] ?>
                            </td>
                        </tr>
                    <?php endif; ?>

                    <?php if ($arResult["ATTEMPT"]["MESSAGE"] && $arResult["TEST"]["FINAL_INDICATION_MESSAGE"] === "Y"): ?>
                        <tr>
                            <td>
                                <?= Loc::getMessage("LEARNING_RESULT_MESSAGE") ?>
                            </td>
                            <td>
                                <?= $arResult["ATTEMPT"]["MESSAGE"] ?>
                            </td>
                        </tr>
                    <?php endif; ?>

                <?php endif; ?>

                </tbody>
            </table>

        <?php endif ?>

        <?php if ($arResult["GRADEBOOK_URL"]): ?>

            <a href="<?= $arResult["GRADEBOOK_URL"] ?>">
                <div class="ithive_mobile_navigation_container">
                    <div class="content">
                        <div class="navigation">
                            <div class="next">
                                <div class="icon test_result_list"></div>
                                <div class="description">
                                    <div class="name">
                                        <?= Loc::getMessage("LEARNING_PROFILE") ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </a>

        <?php endif ?>

    <?php elseif (strlen($arResult["ERROR_MESSAGE"]) > 0): ?>

        <?php ShowError($arResult["ERROR_MESSAGE"]); ?>
        <br/>
        <form name="learn_test_start" method="post" action="<?= $arResult["ACTION_PAGE"] ?>">
            <?= bitrix_sessid_post() ?>
            <input type="hidden" name="back_page" value="<?= $arResult["SAFE_REDIRECT_PAGE"] ?>"/>
            <input type="submit" name="next" value="<?= Loc::getMessage("LEARNING_BTN_CONTINUE") ?>">
        </form>

    <?php else: ?>

        <?php // start test page ?>

        <div class="ithive__learning_test_list__mobile">

            <div class="container">

                <div class="title">
                    <?= Loc::getMessage("LEARNING_TEST_NAME") ?>: <?= $arResult["TEST"]["NAME"] ?>
                </div>

                <?php if (strlen($arResult["TEST"]["DESCRIPTION"]) > 0): ?>
                    <div class="description">
                        <?= $arResult["TEST"]["DESCRIPTION"] ?><br/>
                    </div>
                <?php endif ?>

                <table>
                    <tbody>
                    <tr>
                        <td>
                            <?=Loc::getMessage('LEARNING_TEST_ATTEMPT_LIMIT')?>:
                        </td>
                        <td>
                            <?php if ($arResult["TEST"]["ATTEMPT_LIMIT"] > 0): ?>
                                <?= $arResult["TEST"]["ATTEMPT_LIMIT"] ?>
                            <?php else: ?>
                                <?= Loc::getMessage("LEARNING_TEST_ATTEMPT_UNLIMITED") ?>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <?=Loc::getMessage('LEARNING_TEST_TIME_LIMIT')?>:
                        </td>
                        <td>
                            <?php if ($arResult["TEST"]["TIME_LIMIT"] > 0): ?>
                                <?= $arResult["TEST"]["TIME_LIMIT"] ?> <?= Loc::getMessage("LEARNING_TEST_TIME_LIMIT_MIN") ?>
                            <?php else: ?>
                                <?= Loc::getMessage("LEARNING_TEST_TIME_LIMIT_UNLIMITED") ?>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <?=Loc::getMessage('LEARNING_PASSAGE_TYPE')?>:
                        </td>
                        <td>
                            <?php
                            switch ($arResult["TEST"]["PASSAGE_TYPE"])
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

                <form name="learn_test_start" method="post" action="<?= $arResult["ACTION_PAGE"] ?>">
                    <?= bitrix_sessid_post() ?>
                    <input type="hidden" name="back_page" value="<?= $arResult["SAFE_REDIRECT_PAGE"] ?>"/>
                    <input type="submit" name="next" value="<?= Loc::getMessage("LEARNING_BTN_START") ?>">
                </form>

            </div>

        </div>

    <?php endif ?>

<?php endif ?>

<script>
    function confirmFinish() {
        const messageBox = new BX.UI.Dialogs.MessageBox(
            {
                message: '<?=Loc::getMessage('LEARNING_BTN_CONFIRM_FINISH')?>',
                buttons: BX.UI.Dialogs.MessageBoxButtons.OK_CANCEL,
                okCaption: '<?=Loc::getMessage('LEARNING_BTN_CONFIRM_FINISH_OK')?>',
                cancelCaption: '<?=Loc::getMessage('LEARNING_BTN_CONFIRM_FINISH_CANCEL')?>',
                onOk: function (messageBox) {
                    messageBox.close();
                    BX.ajax.post(
                        '<?=$APPLICATION->GetCurURI()?>',
                        {
                            finish: '<?= Loc::getMessage("LEARNING_BTN_FINISH") ?>',
                            ANSWERED: 'Y',
                            sessid: BX('sessid').value,
                            TEST_RESULT: document.querySelector('[name="TEST_RESULT"]').value,
                            PAGE: document.querySelector('[name="PAGE"]').value,
                            back_page: document.querySelector('[name="back_page"]').value,
                            answer: document.querySelector('[name="answer"]').value
                        },
                        function (data) {
                            document.querySelector('body').innerHTML = data;
                        }
                    );
                },
                onCancel: function (messageBox) {
                    messageBox.close();
                },
            }
        );
        messageBox.show();
    }
    if (BX.browser.IsMobile()) {

        <?php if ($arResult["TEST_FINISHED"] === true): ?>
        BXMobileApp.UI.Page.TopBar.title.setText('<?=Loc::getMessage('RESULT')?>');
        <?php else: ?>
        BXMobileApp.UI.Page.TopBar.title.setText('<?=$arResult['TEST']['NAME']?>');
        <?php endif; ?>
        BXMobileApp.UI.Page.TopBar.title.setDetailText('<?=Course::getCourse($arParams['COURSE_ID'])['NAME']?>');
        BXMobileApp.UI.Page.TopBar.title.show();
    }
</script>

<?php if (!empty($arResult['QBAR'])): ?>
<script>
    removeNavigationContainerWhenTestStart();
</script>
<?php endif; ?>
