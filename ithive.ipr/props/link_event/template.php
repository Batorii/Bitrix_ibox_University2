<?
use \Bitrix\Main\Localization\Loc;
Loc::loadMessages(__FILE__);

CJSCore::Init(["jquery"]);
?>

<style>
	<?include $arResult["BASE_URL"] . "style.css";?>
</style>

<?if ($arResult["IS_NEW"] == "Y"):?>
	<?=Loc::getMessage("IPR_EVENT_PROP_SAVE_NOTIFY")?>
<?elseif ($arResult["CALENDAR_ERROR"] == "Y"):?>
	<?=Loc::getMessage("IPR_EVENT_PROP_CALENDAR_NOT_DEFINED")?>
<?else:?>
	<div class="list_event_wrap">
		<input type="hidden" value="<?=$arResult["VALUE_STR"]?>" name="<?=$arResult["CONTROL_NAME"]?>">

		<ul class="list_event">
			<?
            if (!empty($arResult["EVENTS"])){
                foreach ($arResult["EVENTS"] as $arEvent) {?>
                    <li data-id="<?=$arEvent["ID"]?>">
                        <a target="_blank" href="/calendar/?EVENT_ID=<?=$arEvent["ID"]?>&EVENT_DATE=<?=$arEvent["DATE_FROM"]?>"><?=$arEvent["DATETIME_FROM"]?></a> <span class="del_event" title="<?=Loc::getMessage("IPR_EVENT_PROP_DELETE")?>"></span>
                    </li>
                <?}
            }

            if (isset($arResult["CREATED_ERROR"])) {
                echo "<div style='display: none' id='created-event-error'>" . Loc::getMessage("IPR_EVENT_NOT_ADDED") . "</div>";
            }
            ?>
		</ul>
	</div>	
	<input type="button" class="button" name="add_date_event" id="add_date_event" value="<?=Loc::getMessage("IPR_EVENT_PROP_ADD_DATE")?>">
<?endif;?>

<script>
    BX.message({
        IPR_EVENT_PROP_EVENT_DELETE: "<?=Loc::getMessage("IPR_EVENT_PROP_EVENT_DELETE")?>"
    });
	<?include $arResult["BASE_URL"] . "script.js";?>
</script>