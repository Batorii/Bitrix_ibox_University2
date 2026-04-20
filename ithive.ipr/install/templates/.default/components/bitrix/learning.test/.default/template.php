<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
$ipr = new IthiveiprInclude;
?>

<?php if (sizeof($arResult["ACCESS_ERRORS"])):?>

	<?php foreach ($arResult["ACCESS_ERRORS"] as $error):?>
		<p><font class="errortext"><?php echo $error?></font></p>
	<?php endforeach?>

<?php else:?>

	<?if (!empty($arResult["QUESTION"])):?>
	<?php if (is_array($arResult["INCORRECT_QUESTION"])):?>
		<div id="learn-test-message">
			<?php if ($arResult["INCORRECT_QUESTION"]["ID"] != $arResult["QUESTION"]["ID"]):?>
				<?=GetMessage("INCORRECT_QUESTION_NAME");?>: <?php echo $arResult["INCORRECT_QUESTION"]["NAME"]?><br />
			<?php endif?>
			<?=GetMessage("INCORRECT_QUESTION_MESSAGE");?>: <?php echo $arResult["INCORRECT_QUESTION"]["INCORRECT_MESSAGE"]?>
		</div>
	<?php endif?>
        <div class="learn-test-title"><?=$arResult['TEST']['NAME']?></div>
	<div class="learn-test-tabs"><?=GetMessage("LEARNING_QUESTION_TITLE");?>&nbsp;

	<?if ($arResult["TEST"]["PASSAGE_TYPE"] == 2 && $arResult["NAV"]["PREV_NOANSWER"] != $arResult["NAV"]["PREV_QUESTION"] && $arResult["NAV"]["PREV_NOANSWER"]):?>

		<a class="previous" href="<?=$arResult["QBAR"][$arResult["NAV"]["PREV_NOANSWER"]]["URL"]?>" title="<?=GetMessage("LEARNING_QBAR_PREVIOUS_NOANSWER_TITLE")?>">&lsaquo;&lsaquo;</a>
		<a class="first" href="<?=$arResult["QBAR"][$arResult["NAV"]["PREV_QUESTION"]]["URL"]?>" title="<?=GetMessage("LEARNING_QBAR_PREVIOUS_TITLE")?>">&lsaquo;</a>

	<?elseif ($arResult["NAV"]["PREV_QUESTION"]):?>
		<a class="previous" href="<?=$arResult["QBAR"][$arResult["NAV"]["PREV_QUESTION"]]["URL"]?>" title="<?=GetMessage("LEARNING_QBAR_PREVIOUS_TITLE")?>">&lsaquo;</a>
	<?endif?>


	<?while($arResult["NAV"]["START_PAGE"] <= $arResult["NAV"]["END_PAGE"]):?>

		<?if ($arResult["NAV"]["START_PAGE"] == $arResult["NAV"]["PAGE_NUMBER"]):?>
			<a class="selected" title="<?=GetMessage("LEARNING_QBAR_CURRENT_TITLE")?>"><?=$arResult["NAV"]["START_PAGE"]?></a>
		<?elseif ($arResult["QBAR"][$arResult["NAV"]["START_PAGE"]]["ANSWERED"] == "Y"):?>

			<?if ($arResult["TEST"]["PASSAGE_TYPE"] == 2):?>
				<a href="<?=$arResult["QBAR"][$arResult["NAV"]["START_PAGE"]]["URL"]?>" class="answered" title="<?=GetMessage("LEARNING_QBAR_ANSWERED_TITLE")?>"><?=$arResult["NAV"]["START_PAGE"]?></a>
			<?else:?>
				<a class="disabled" title="<?=GetMessage("LEARNING_QBAR_ANSWERED_TITLE")?>"><?=$arResult["NAV"]["START_PAGE"]?></a>
			<?endif?>

		<?else:?>

			<?if ($arResult["TEST"]["PASSAGE_TYPE"] == 0):?>
			<a title="<?=GetMessage("LEARNING_QBAR_NOANSWERED_TITLE")?>"><?=$arResult["NAV"]["START_PAGE"]?></a>
			<?else:?>
			<a title="<?=GetMessage("LEARNING_QBAR_NOANSWERED_TITLE")?>" href="<?=$arResult["QBAR"][$arResult["NAV"]["START_PAGE"]]["URL"]?>"><?=$arResult["NAV"]["START_PAGE"]?></a>
			<?endif?>

		<?endif;?>

	<?
	$arResult["NAV"]["START_PAGE"]++;
	endwhile;
	?>

	<?if ($arResult["TEST"]["PASSAGE_TYPE"] == 2 && $arResult["NAV"]["NEXT_NOANSWER"] != $arResult["NAV"]["NEXT_QUESTION"] && $arResult["NAV"]["NEXT_NOANSWER"]):?>

		<a class="last" href="<?=$arResult["QBAR"][$arResult["NAV"]["NEXT_QUESTION"]]["URL"]?>" title="<?=GetMessage("LEARNING_QBAR_NEXT_TITLE")?>">&rsaquo;</a>
		<a class="next" href="<?=$arResult["QBAR"][$arResult["NAV"]["NEXT_NOANSWER"]]["URL"]?>" title="<?=GetMessage("LEARNING_QBAR_NEXT_NOANSWER_TITLE")?>">&rsaquo;&rsaquo;</a>

	<?elseif ($arResult["NAV"]["NEXT_QUESTION"]):?>
		<a class="next" href="<?=$arResult["QBAR"][$arResult["NAV"]["NEXT_QUESTION"]]["URL"]?>" title="<?=GetMessage("LEARNING_QBAR_NEXT_TITLE")?>">&rsaquo;</a>
	<?endif?>
    <span><?=GetMessage('LEARNING_TOTAL_QUESTIONS', ['#NUM#' => $arResult["NAV"]["PAGE_COUNT"]])?></span>
	<?if ($arResult["TEST"]["TIME_LIMIT"]>0 && $arParams["SHOW_TIME_LIMIT"] == "Y"):?>
		<div id="learn-test-timer" title="<?=GetMessage("LEARNING_TEST_TIME_LIMIT");?>"><?=$arResult["SECONDS_TO_END_STRING"]?></div>
		<script type="text/javascript">
			var clockID = null; clockID = setTimeout("UpdateClock(<?=$arResult["SECONDS_TO_END"]?>)", 950);
		</script>
	<?endif?>

	</div>



	<div class="learn-question-head">
		<div class="learn-question-name"><?=$arResult["QUESTION"]["NAME"]?></div>
			<?if (strlen($arResult["QUESTION"]["DESCRIPTION"]) > 0):?>
                <div class="learn-question-desc"><?=$arResult["QUESTION"]["DESCRIPTION"]?></div>
			<?endif?>

			<?if ($arResult["QUESTION"]["FILE"] !== false):?>
                <div class="learn-question-img"><img src="<?=$arResult["QUESTION"]["FILE"]["SRC"]?>" width="<?=$arResult["QUESTION"]["FILE"]["WIDTH"]?>" height="<?=$arResult["QUESTION"]["FILE"]["HEIGHT"]?>" /></div>
			<?endif?>

	</div>

	<b class="learn-question-choose"><?php if ($arResult["QUESTION"]["QUESTION_TYPE"] == "T"):?><?=GetMessage("LEARNING_INPUT_ANSWER")?><?php else:?><?=GetMessage("LEARNING_CHOOSE_ANSWER")?><?php endif?>:</b>

	<form name="learn_test_answer" action="<?=$arResult["ACTION_PAGE"]?>" method="post">
		<?=bitrix_sessid_post()?>
		<input type="hidden" name="TEST_RESULT" value="<?=$arResult["QBAR"][$arResult["NAV"]["PAGE_NUMBER"]]["ID"]?>">
		<input type="hidden" name="<?=$arParams["PAGE_NUMBER_VARIABLE"]?>" value="<?=($arResult["NAV"]["PAGE_NUMBER"] + 1)?>">
		<input type="hidden" name="back_page" value="<?=$arResult["SAFE_REDIRECT_PAGE"]?>" />

		<?php if ($arResult["QUESTION"]["QUESTION_TYPE"] == "T"):?>
			<textarea class="textarea-answer" name="answer" rows="5" cols="60"><?php echo (isset($arResult["QBAR"][$arResult["NAV"]["PAGE_NUMBER"]]["RESPONSE"]) ? implode(',', $arResult["QBAR"][$arResult["NAV"]["PAGE_NUMBER"]]["RESPONSE"]) : "")?></textarea><br />
		<?php elseif ($arResult["QUESTION"]["QUESTION_TYPE"] == "R"):?>
            <? if ($arResult['CUSTOM_TYPE'] === $ipr::$QUESTION_TYPE_MATCH_TEXT): ?>
                <input type="hidden" name="CUSTOM_TEST_RESULT" value="<?=$arResult["QBAR"][$arResult["NAV"]["PAGE_NUMBER"]]["ID"]?>">
                <?php
                $customAnswers = [];
                for ($i = 0; $i < sizeof($arResult["QUESTION"]["ANSWERS"]); $i++):
                    $customAnswers[] = $arResult["QUESTION"]["ANSWERS"][$i]["ID"];
                    ?>
                    <div class="sorting">
                        <span class="sorting-num"><?php echo $i+1?>.</span>
                        <div class="answer-original">
                            <?= $arResult["QUESTION"]["ANSWERS"][$i]["ANSWER_ORIGINAL"]?>
                        </div>
                        <div class="sorting-separator"></div>
                        <div class="sorting-select-wrapper">
                            <select name="answer[]" class="sorting-select">
                                <option value="0">&nbsp;</option>
                                <?php foreach ($arResult['RANDOM'] as $j):?>
                                    <option value="<?php echo $arResult["QUESTION"]["ANSWERS"][$j]["ID"]?>" <?php echo ($arResult["QUESTION"]["ANSWERS"][$j]["ID"] == $arResult["QBAR"][$arResult["NAV"]["PAGE_NUMBER"]]["RESPONSE"][$i] ? " selected" : "")?>><?php echo $arResult["QUESTION"]["ANSWERS"][$j]["ANSWER"]?></option>
                                <?php endforeach?>
                            </select>
                        </div>
                    </div>
                <?php endfor?>
                <input type="hidden" name="CUSTOM_ANSWERS" value="<?=implode(',', $customAnswers)?>">
            <? elseif ($arResult['CUSTOM_TYPE'] === $ipr::$QUESTION_TYPE_MATCH_IMAGE) :?>
                <input type="hidden" name="CUSTOM_TEST_RESULT" value="<?=$arResult["QBAR"][$arResult["NAV"]["PAGE_NUMBER"]]["ID"]?>">
                <input type="hidden" name="CUSTOM_ANSWERS" value="<?=implode(',', $arResult["QUESTION"]["ANSWERS"])?>">
                <?php
                $customAnswers = [];
                for ($i = 0; $i < sizeof($arResult["QUESTION"]["ANSWERS"]); $i++):
                    $customAnswers[] = $arResult["QUESTION"]["ANSWERS"][$i]["ID"];
                    ?>
                    <div class="sorting question-image-block">
                        <div class="answer-image">
                            <?php echo $i+1?>.
                            <?= $arResult["QUESTION"]["ANSWERS"][$i]["ANSWER"]?>
                        </div>

                        <div class="question-image-block answer-image-block" style=""></div>

                        <select class="hidden" name="answer[]">
                            <option value="0">&nbsp;</option>
							<?php foreach ($arResult['RANDOM'] as $j):?>
                                <option value="<?php echo $arResult["QUESTION"]["ANSWERS"][$j]["ID"]?>" <?php echo ($arResult["QUESTION"]["ANSWERS"][$j]["ID"] == $arResult["QBAR"][$arResult["NAV"]["PAGE_NUMBER"]]["RESPONSE"][$i] ? " selected" : "")?>><?php echo $arResult["QUESTION"]["ANSWERS"][$j]["ANSWER"]?></option>
                            <?php endforeach?>
                        </select>
                        <a class="select-image" href="javascript:void(0);"><?=GetMessage("SELECT_IMAGE")?></a>
                        <div class="images-block-hidden hidden">
					        <?php foreach ($arResult['RANDOM'] as $j):?>
                                <div data-image="<?php echo $arResult["QUESTION"]["ANSWERS"][$j]["ID"]?>" class="question-image-block question-select-block" style="background-image: url('<?=$arResult["QUESTION"]["ANSWERS"][$j]['IMAGE']['src']?>');"></div>
                            <?php endforeach?>
                        </div>
                    </div>
                <?php endfor?>
                <input type="hidden" name="CUSTOM_ANSWERS" value="<?=implode(',', $customAnswers)?>">
            <? else: ?>
                <?php
                    shuffle($arResult["QUESTION"]["ANSWERS"]);
                    for ($i = 0; $i < sizeof($arResult["QUESTION"]["ANSWERS"]); $i++):?>
                    <div class="sorting">
                        <span class="sorting-num"><?php echo $i+1?>.</span>
                        <select name="answer[]" class="sorting-select">
                            <option value="0">&nbsp;</option>

                            <? foreach ($arResult["QUESTION"]["ANSWERS"] as $key => $item) {?>
                                <option value="<?php echo $arResult["QUESTION"]["ANSWERS"][$key]["ID"]?>" <?php echo ($arResult["QUESTION"]["ANSWERS"][$key]["ID"] == $arResult["QBAR"][$arResult["NAV"]["PAGE_NUMBER"]]["RESPONSE"][$i] ? " selected" : "")?>><?php echo $arResult["QUESTION"]["ANSWERS"][$key]["ANSWER"]?></option>
                            <?}?>

                        </select>
                    </div>
                <?php endfor?>
            <? endif; ?>

		<?php else:?>
        <div class="learn-question-answer-list">
			<?foreach($arResult["QUESTION"]["ANSWERS"] as $arAnswer):?>

				<?if ($arResult["QUESTION"]["QUESTION_TYPE"] == "M"):?>

                    <? if ($arResult['CUSTOM_TYPE'] === $ipr::$QUESTION_TYPE_IMAGE): ?>
                        <input class="custom-checkbox" type="checkbox" name="answer[]" id="answer-<?=$arAnswer["ID"]?>" value="<?=$arAnswer["ID"]?>" <?if (in_array($arAnswer["ID"], $arResult["QBAR"][$arResult["NAV"]["PAGE_NUMBER"]]["RESPONSE"])):?>checked <?endif?>/>
                        <label for="answer-<?=$arAnswer["ID"]?>" class="question-image"><span><?=$arAnswer["ANSWER"]?></span>
                            <? if (isset($arAnswer['IMAGE'])): ?>
                                <div class="question-image-block" style="background-image: url('<?=$arAnswer['IMAGE']['src']?>');"></div>
                            <? endif; ?>
                        </label>
                    <? else: ?>
                        <input class="custom-checkbox" type="checkbox" name="answer[]" id="answer-<?=$arAnswer["ID"]?>" value="<?=$arAnswer["ID"]?>" <?if (in_array($arAnswer["ID"], $arResult["QBAR"][$arResult["NAV"]["PAGE_NUMBER"]]["RESPONSE"])):?>checked <?endif?>/>
                        <label for="answer-<?=$arAnswer["ID"]?>"><span><?=$arAnswer["ANSWER"]?></span></label>
                    <? endif; ?>
                <?elseif ($arResult["QUESTION"]["QUESTION_TYPE"] == "S"):?>
                    <input class="custom-radio" type="radio" name="answer" id="answer-<?=$arAnswer["ID"]?>" value="<?=$arAnswer["ID"]?>" <?if (in_array($arAnswer["ID"], $arResult["QBAR"][$arResult["NAV"]["PAGE_NUMBER"]]["RESPONSE"])):?>checked <?endif?>/>
                    <label for="answer-<?=$arAnswer["ID"]?>"><span><?=$arAnswer["ANSWER"]?></span></label>
				<?endif?>

			<?endforeach?>
        </div>
		<?php endif?>

		<br />


        <div class="control-buttons">

            <?if ($arResult["TEST"]["PASSAGE_TYPE"] > 0 && $arResult["NAV"]["PREV_QUESTION"]):?>
                <button class="ui-btn ui-btn-light-border" type="submit" name="previous" onClick="javascript:window.location='<?=CUtil::JSEscape($arResult["QBAR"][$arResult["NAV"]["PREV_QUESTION"]]["URL"])?>'; return false;" value="<?=GetMessage("LEARNING_BTN_PREVIOUS")?>" ><?=GetMessage("LEARNING_BTN_PREVIOUS")?></button>
            <?endif?>

            <button class="ui-btn ui-btn-primary" type="submit" name="next" value="<?=GetMessage("LEARNING_BTN_NEXT")?>"<?if ($arResult["TEST"]["PASSAGE_TYPE"] == 0):?> OnClick="return <?php if ($arResult["QUESTION"]["QUESTION_TYPE"] == "R"):?>checkSorting('<?=GetMessage("LEARNING_INVALID_SORT_CONFIRM")?>');<?php else:?>checkForEmpty('<?php if ($arResult["QUESTION"]["QUESTION_TYPE"] == "T"):?><?=GetMessage("LEARNING_EMPTY_RESPONSE_CONFIRM")?><?php else:?><?=GetMessage("LEARNING_NO_RESPONSE_CONFIRM")?><?php endif?>');<?php endif?>"<?endif?>><?=GetMessage("LEARNING_BTN_NEXT")?></button>
            <?php
            {
                ?>
                <button class="ui-btn ui-btn-light-border" type="submit" name="finish" value="<?=GetMessage("LEARNING_BTN_FINISH")?>" onClick="return confirm('<?=GetMessage("LEARNING_BTN_CONFIRM_FINISH")?>')"><?=GetMessage("LEARNING_BTN_FINISH")?></button>
                <?php
            }
            ?>
        </div>

		<input type="hidden" name="ANSWERED" value="Y">

	</form>
	<?php if (intval($arResult["TEST"]["CURRENT_INDICATION"]) > 0):?>
		<div><?php if ($arResult["TEST"]["CURRENT_INDICATION_PERCENT"] == "Y"):?><?=GetMessage("LEARNING_CURRENT_RIGHT_COUNT")?> - <?php echo $arResult["COMPLETE_PERCENT"]?>%.<?php endif?><?php if ($arResult["TEST"]["CURRENT_INDICATION_MARK"] == "Y" && $arResult["CURRENT_MARK"]):?> <?=GetMessage("LEARNING_CURRENT_MARK")?> - <?php echo $arResult["CURRENT_MARK"]?>.<?php endif?></div>
	<?php endif?>

	<?elseif ($arResult["TEST_FINISHED"] === true):?>
        <div class="learn-test-title"><?=$arResult['TEST']['NAME']?></div>
        <div class="learning-completed-text"><?=GetMessage("LEARNING_COMPLETED")?></div>
		<?ShowError($arResult["ERROR_MESSAGE"]);?>
		<?php if ($arResult["ATTEMPT"]["COMPLETED"]):?>
			<?php if ($arResult["ATTEMPT"]["COMPLETED"] == "N"):?>
				<?php ShowError(GetMessage("LEARNING_TEST_FAILED"))?>
			<?php elseif ($arResult["ATTEMPT"]["COMPLETED"] == "Y"):?>
				<b><?php ShowNote(GetMessage("LEARNING_TEST_PASSED"));?></b>
			<?php endif?>
		<?php endif?>
		<?php if (intval($arResult["TEST"]["FINAL_INDICATION"]) > 0):?>
			<table class="learn-result-table">
				<?php if ($arResult["TEST"]["FINAL_INDICATION_CORRECT_COUNT"] == "Y"):?>
					<tr>
						<th><?php echo GetMessage("LEARNING_RESULT_QUESTIONS_COUNT")?></th>
						<td><?php echo $arResult["ATTEMPT"]["QUESTIONS"]?></td>
					</tr>
					<tr>
						<th><?php echo GetMessage("LEARNING_RESULT_RIGHT_COUNT")?></th>
						<td><?php echo $arResult["ATTEMPT"]["CORRECT_COUNT"]?></td>
					</tr>
				<?php endif?>

				<?php

                $percent = (isset($arResult["ATTEMPT"]["MAX_SCORE"]) && ($arResult["ATTEMPT"]["MAX_SCORE"] > 0))
                    ? round($arResult["ATTEMPT"]["SCORE"] / $arResult["ATTEMPT"]["MAX_SCORE"] * 100, 2) : 0;

                ?>

				<?php if ($arResult["TEST"]["FINAL_INDICATION_SCORE"] == "Y"):?>
				<tr>
					<th><?php echo GetMessage("LEARNING_RESULT_MAX_SCORE")?></th>
					<td><?php echo $arResult["ATTEMPT"]["MAX_SCORE"]?></td>
				</tr>
				<tr>
					<th><?php echo GetMessage("LEARNING_RESULT_SCORE")?></th>
					<td><?php echo $arResult["ATTEMPT"]["SCORE"]?> (<?=$percent?>%)</td>
				</tr>
				<?php endif?>
				<?php if (
					$arResult["ATTEMPT"]["MARK"] &&
					(
						$arResult["ATTEMPT"]["COMPLETED"] === "Y" ||
						(
							$arResult["ATTEMPT"]["COMPLETED"] === "N" &&
							$percent < $arResult["TEST"]["COMPLETED_SCORE"]
						)
					)
				):?>
					<?php if ($arResult["TEST"]["FINAL_INDICATION_MARK"] == "Y"):?>
						<tr>
							<th><?php echo GetMessage("LEARNING_RESULT_MARK")?></th>
							<td><?php echo $arResult["ATTEMPT"]["MARK"]?></td>
						</tr>
					<?php endif?>
					<?php if ($arResult["ATTEMPT"]["MESSAGE"] && $arResult["TEST"]["FINAL_INDICATION_MESSAGE"] == "Y"):?>
						<tr>
							<th><?php echo GetMessage("LEARNING_RESULT_MESSAGE")?></th>
							<td><?php echo $arResult["ATTEMPT"]["MESSAGE"]?></td>
						</tr>
					<?php endif?>
				<?php endif?>
			</table>
		<?php endif?>

		<?php if ($arResult["GRADEBOOK_URL"]):?>
            <a class="my-learning-profile" href="<?=$arResult["GRADEBOOK_URL"]?>"><?=GetMessage("LEARNING_PROFILE")?></a>
		<?php endif?>

	<?elseif (strlen($arResult["ERROR_MESSAGE"]) > 0):?>
        <div class="learn-test-title"><?=$arResult['TEST']['NAME']?></div>
        <div class="error-message"><?=$arResult["ERROR_MESSAGE"]?></div>
		<form name="learn_test_start" method="post" action="<?=$arResult["ACTION_PAGE"]?>">
		<?=bitrix_sessid_post()?>
		<input type="hidden" name="back_page" value="<?=$arResult["SAFE_REDIRECT_PAGE"]?>" />
		<input class="ui-btn ui-btn-light-border" type="submit" name="next" value="<?=GetMessage("LEARNING_BTN_CONTINUE")?>">
		</form>

	<?else:?>
        <div class="gray-text">
        <strong><?=$arResult["TEST"]["NAME"];?></strong><br />
		<?if (strlen($arResult["TEST"]["DESCRIPTION"]) > 0):?>
			<div class="description-block"><?=$arResult["TEST"]["DESCRIPTION"]?></div>
		<?endif?>
            <br>
		<?if ($arResult["TEST"]["ATTEMPT_LIMIT"] > 0):?>
            <strong><?=GetMessage("LEARNING_TEST_ATTEMPT_LIMIT")?></strong>: <?=$arResult["TEST"]["ATTEMPT_LIMIT"]?>
		<?else:?>
			<strong><?=GetMessage("LEARNING_TEST_ATTEMPT_LIMIT")?></strong>: <?=GetMessage("LEARNING_TEST_ATTEMPT_UNLIMITED")?>
		<?endif?>
		<br />

		<?if ($arResult["TEST"]["TIME_LIMIT"] > 0):?>
			<strong><?=GetMessage("LEARNING_TEST_TIME_LIMIT")?></strong>: <?=$arResult["TEST"]["TIME_LIMIT"]?> <?=GetMessage("LEARNING_TEST_TIME_LIMIT_MIN")?>
		<?else:?>
			<strong><?=GetMessage("LEARNING_TEST_TIME_LIMIT")?></strong>: <?=GetMessage("LEARNING_TEST_TIME_LIMIT_UNLIMITED")?>
		<?endif?>
		<br />

		<strong><?=GetMessage("LEARNING_PASSAGE_TYPE")?></strong>:
		<?if ($arResult["TEST"]["PASSAGE_TYPE"] == 2):?>
			<?=GetMessage("LEARNING_PASSAGE_FOLLOW_EDIT")?>
		<?elseif ($arResult["TEST"]["PASSAGE_TYPE"] == 1):?>
			<?=GetMessage("LEARNING_PASSAGE_FOLLOW_NO_EDIT")?>
		<?else:?>
			<?=GetMessage("LEARNING_PASSAGE_NO_FOLLOW_NO_EDIT")?>
		<?endif?>
		<br />

		<?if ($arResult["TEST"]["PREVIOUS_TEST_ID"] > 0 && $arResult["TEST"]["PREVIOUS_TEST_SCORE"] > 0 && $arResult["TEST"]["PREVIOUS_TEST_LINK"]):?>
			<?=str_replace(array("#TEST_LINK#", "#TEST_SCORE#"), array('"'.$arResult["TEST"]["PREVIOUS_TEST_LINK"].'"', $arResult["TEST"]["PREVIOUS_TEST_SCORE"]), GetMessage("LEARNING_PREV_TEST_REQUIRED"))?>
			<br />
		<?endif?>
        </div>
		<br />
		<form name="learn_test_start" method="post" action="<?=$arResult["ACTION_PAGE"]?>">
		<?=bitrix_sessid_post()?>
		<input type="hidden" name="back_page" value="<?=$arResult["SAFE_REDIRECT_PAGE"]?>" />
		<input type="submit" class="start ui-btn ui-btn-primary" name="next" value="<?=GetMessage("LEARNING_BTN_START")?>">
		</form>
        <div class="test-item-hr"></div>
	<?endif?>
<?php endif?>

<?php if (!empty($arResult['QBAR'])): ?>
<script>
    removeNavigationContainerWhenTestStart();
</script>
<?php endif; ?>
