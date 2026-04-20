<?
use Bitrix\Main\Config\Option;
use \Bitrix\Main\Localization\Loc;
Loc::loadMessages(__FILE__);

$customClass = Option::get("ithive.ipr", "custom_class_path", '/bitrix/php_interface/include/user_manager.php');
$managerFunc = Option::get("ithive.ipr", "custom_manager_func", 'getUsersManagerCustom');
?>

<div class="adm-detail-content-cell-r">
    <label>
        <?=Loc::getMessage("ITHIVE_IPR_SETTINGS_CUSTOM_CLASS_PATH")?><br>
        <input name="custom_class_path" cols="50" rows="5" style="resize: none;" value="<?=$customClass?>">
    </label>
</div>

<div class="adm-detail-content-cell-r">
    <label>
        <?=Loc::getMessage("ITHIVE_IPR_SETTINGS_CUSTOM_MANAGER_FUNC_NAME")?><br>
        <input name="custom_manager_func" cols="50" rows="5" style="resize: none;" value="<?=$managerFunc?>">
    </label>
</div>
<div class="adm-info-message">
    <span class="required">
        <?=Loc::getMessage("ITHIVE_IPR_SETTINGS_CUSTOM_CLASS_NOTIFY")?>
    </span>
</div>
