<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
use \Bitrix\Main\Localization\Loc;
Loc::loadMessages(__FILE__);
?>

<?ShowError($arResult["ERROR_MESSAGE"]);?>

<?if ($arResult["TESTS_COUNT"] > 0):?>
    <? if ($arResult['TESTS_TITLE']): ?>
        <h2><?=$arResult['TESTS_TITLE']?></h2>
    <? endif; ?>
	<?
    $i = 0;
    foreach ($arResult["TESTS"] as $arTest):
        $i++; ?>

        <strong class="<?=$arTest['COMPLETED'] ? 'completed-test' : ''?>"><?=Loc::getMessage("TEST_CAPTION").' '.$i ?>: <?=$arTest["NAME"];?></strong>
        <? if ($arTest['COMPLETED']): ?>
            <span class="completed-label"><?=Loc::getMessage("TEST_COMPLETED")?></span>
        <? endif; ?>
        <br />
        <div class="description-block">
            <?if (strlen($arTest["DESCRIPTION"]) > 0):?>
                <?=$arTest["DESCRIPTION"]?><br />
            <?endif?>
        </div>

		<?if ($arTest["ATTEMPT_LIMIT"] > 0):?>
            <strong><?=Loc::getMessage("LEARNING_TEST_ATTEMPT_LIMIT")?>:</strong> <?=$arTest["ATTEMPT_LIMIT"]?>
		<?else:?>
            <strong><?=Loc::getMessage("LEARNING_TEST_ATTEMPT_LIMIT")?>:</strong> <?=Loc::getMessage("LEARNING_TEST_ATTEMPT_UNLIMITED")?>
		<?endif?>
		<br />

		<?if ($arTest["TIME_LIMIT"] > 0):?>
            <strong><?=Loc::getMessage("LEARNING_TEST_TIME_LIMIT")?>:</strong> <?=$arTest["TIME_LIMIT"]?> <?=Loc::getMessage("LEARNING_TEST_TIME_LIMIT_MIN")?>
		<?else:?>
            <strong><?=Loc::getMessage("LEARNING_TEST_TIME_LIMIT")?>:</strong> <?=Loc::getMessage("LEARNING_TEST_TIME_LIMIT_UNLIMITED")?>
		<?endif?>
		<br />

        <strong><?=Loc::getMessage("LEARNING_PASSAGE_TYPE")?>:</strong>
		<?if ($arTest["PASSAGE_TYPE"] == 2):?>
			<?=Loc::getMessage("LEARNING_PASSAGE_FOLLOW_EDIT")?>
		<?elseif ($arTest["PASSAGE_TYPE"] == 1):?>
			<?=Loc::getMessage("LEARNING_PASSAGE_FOLLOW_NO_EDIT")?>
		<?else:?>
			<?=Loc::getMessage("LEARNING_PASSAGE_NO_FOLLOW_NO_EDIT")?>
		<?endif?>
		<br />

		<?if ($arTest["PREVIOUS_TEST_ID"] > 0 && $arTest["PREVIOUS_TEST_SCORE"] > 0 && $arTest["PREVIOUS_TEST_LINK"]):?>
			<?=str_replace(array("#TEST_LINK#", "#TEST_SCORE#"), array('"'.$arTest["PREVIOUS_TEST_LINK"].'"', $arTest["PREVIOUS_TEST_SCORE"]), Loc::getMessage("LEARNING_PREV_TEST_REQUIRED"))?>
			<br />
		<?endif?>

		<br />
		<form class="test-control" action="<?=$arTest["TEST_DETAIL_URL"]?>" method="post">
			<input type="hidden" name="COURSE_ID" value="<?=$arTest["COURSE_ID"]?>" />
			<input type="hidden" name="ID" value="<?=$arTest["ID"]?>" />
			<?if ($arTest["ATTEMPT"] === false):?>
                <button class="start ui-btn ui-btn-primary" type="submit" name="next" value="<?=Loc::getMessage("LEARNING_BTN_START")?>"<?php echo isset($arTest["PREVIOUS_NOT_COMPLETE"]) ? " disabled=\"1\"" : ""?>><?=Loc::getMessage("LEARNING_BTN_START")?></button>
			<?else:?>
                <button class="ui-btn ui-btn-light-border" type="submit" name="next" value="<?=Loc::getMessage("LEARNING_BTN_CONTINUE")?>"<?php echo isset($arTest["PREVIOUS_NOT_COMPLETE"]) ? " disabled=\"1\"" : ""?> ><?=Loc::getMessage("LEARNING_BTN_CONTINUE")?></button>
			<?endif?>
		</form>
		<div class="test-list-hr"></div>

	<?endforeach?> 

    <?
    if (!isset($_REQUEST['CUSTOM_TESTS_LIST']) && $_REQUEST['CUSTOM_TESTS_LIST'] !== 'Y') echo $arResult["NAV_STRING"];?>

    <script>
        BX.message({
            ITHIVE_SERT_SEND: "<?=Loc::getMessage("ITHIVE_SERT_SEND")?>"
        });
    </script>
<?endif?>