<?php

use \Bitrix\Main\Localization\Loc;

Loc::loadMessages(__FILE__);

if (!check_bitrix_sessid()) {
    return;
}

echo CAdminMessage::ShowMessage(
    array(
        'TYPE' => 'ERROR',
        'MESSAGE' => Loc::getMessage('WARNING_MODULE_ITHIVE_ASSESSMENT360_IS_INSTALLED'),
        'DETAILS' => '',
        'HTML' => true,
    )
);
?>

<form action="<?= $APPLICATION->GetCurPage() ?>">
    <input type='hidden' name='lang' value="<?= LANGUAGE_ID ?>"/>
    <input type='submit' value='<?= Loc::getMessage('MOD_BACK') ?>'/>
</form>