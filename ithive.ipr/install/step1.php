<?
/** @global CMain $APPLICATION */
IncludeModuleLangFile(__FILE__);

use \Bitrix\Main\Loader;

?>

<form action="<?echo $APPLICATION->GetCurPage(); ?>" name="form1">
    <?echo bitrix_sessid_post(); ?>
    <input type="hidden" name="lang" value="<?echo LANG ?>">
    <input type="hidden" name="id" value="ithive.ipr">
    <input type="hidden" name="install" value="Y">
    <input type="hidden" name="step" value="2">
    <label>
        <input type="checkbox" name="demo" value="Y" checked="checked">
        <?echo GetMessage("MOD_INSTALL_DEMO"); ?>
    </label>
    <br><br>
    <input type="submit" name="inst" value="<?echo GetMessage("MOD_INSTALL"); ?>">
</form>
