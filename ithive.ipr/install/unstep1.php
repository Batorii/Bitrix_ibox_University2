<?php

use \Bitrix\Main\Localization\Loc;

if (!check_bitrix_sessid()) {
    return false;
}

Loc::loadMessages(__FILE__);
$moduleId = strtolower(basename(dirname(__DIR__)));

$arModulesToRemove = [];
$handle = @opendir(__DIR__ . "/modules/");
while (($file = readdir($handle)) !== false) {
    if ($file == "." || $file == ".." || $file == "landing") {
        continue;
    }
    Loc::loadLanguageFile(__DIR__ . "/modules/" . $file . "/install/index.php");
    $moduleClass = str_replace('.', '_', $file);
    if (!class_exists($moduleClass)) {
        continue;
    }
    $obModule = new $moduleClass;
    $arModulesToRemove[] = [
        'name' => $obModule->MODULE_NAME,
        'file' => $file,
    ];
}
?>
<form action="<?= $APPLICATION->GetCurPage() ?>">
    <?= bitrix_sessid_post() ?>
    <input type="hidden" name="lang" value="<?= LANGUAGE_ID ?>">
    <input type="hidden" name="id" value="<?= $moduleId ?>">
    <input type="hidden" name="uninstall" value="Y">
    <input type="hidden" name="step" value="2">

    <?= CAdminMessage::ShowMessage(Loc::getMessage("MOD_UNINST_WARN")) ?>

    <p><b><?= Loc::getMessage("MOD_UNINST_SAVE") ?></b></p>
    <p><input type="checkbox" value="Y" name="savedata" id="savedata" value="Y" checked>
        <label for="savedata"><?= Loc::getMessage("MOD_UNINST_SAVE_TABLES_AND_DATA") ?></label>
    </p>
    <?php if ($arModulesToRemove) : ?>
        <p><b><?= Loc::getMessage("ITHIVE_IPR_DELETE_MODULES") ?></b></p>
        <?php foreach ($arModulesToRemove as $module) : ?>
            <p>
                <input type="checkbox" value="Y" name="DEL_MODULES[<?=$module['file']?>]" id="<?=$module['file']?>" checked>
                <label for="<?=$module['file']?>"><?=$module['name']?></label>
            </p>
        <?php endforeach; ?>
    <?php endif; ?>
    <input type="submit" name="" value="<?= Loc::getMessage("MOD_UNINST_DEL") ?>">
</form>