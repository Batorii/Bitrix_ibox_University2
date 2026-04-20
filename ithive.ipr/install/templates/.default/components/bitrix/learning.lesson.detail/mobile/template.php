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
use Bitrix\Main\IO\Path;

?>

<div class="ithive__learning_lesson_detail">

    <?php
    if ($arResult['DELAYED']) {
        ShowError(Loc::getMessage('LEARNING_DELAYED_LESSON', array('#DATETIME#' => $arResult['DELAYED'])));
        return;
    }
    ?>

    <?php if (!empty($arResult['LESSON'])): ?>

        <?php if ($arResult['LESSON']['DETAIL_TEXT_TYPE'] === 'file'): ?>

            <?php
            $type = Path::getExtension($arResult["LESSON"]["LAUNCH"]);
            ?>

            <?php if ($type === 'pdf'): ?>

                <?php
                $APPLICATION->IncludeComponent(
                    'bitrix:pdf.viewer',
                    '',
                    array(
                        "HEIGHT" => '600',
                        "IFRAME" => 'N',
                        "PATH" => $arResult['LESSON']['LAUNCH'],
                        "PRINT" => 'N',
                        "PRINT_URL" => '',
                        "TITLE" => '',
                        "VIEWER_ID" => '',
                        "WIDTH" => '320'
                    )
                );
                ?>

            <?php elseif ($type === 'jpg' || $type === 'png'): ?>

                <img src="<?= $arResult['LESSON']['LAUNCH'] ?>" class="responsive-img">

            <?php else: ?>

                <iframe
                        width="100%"
                        height="95%"
                        src="<?php echo $arResult["LESSON"]["LAUNCH"] ?>"<?= (substr_count($arResult['LESSON']['LAUNCH'], '/scorm/')) ? ' class="scormframe"' : '' ?>
                >
                </iframe>

            <?php endif; ?>

        <?php else: ?>

            <?php if ($arResult['LESSON']['SELF_TEST_EXISTS']): ?>

                <a href="<?= $arResult['LESSON']['SELF_TEST_URL'] ?>"
                   title="<?= Loc::getMessage('LEARNING_PASS_SELF_TEST') ?>">
                    <div title="<?= Loc::getMessage('LEARNING_PASS_SELF_TEST') ?>"></div>
                </a>

            <?php endif; ?>

            <?php if ($arResult["LESSON"]["DETAIL_PICTURE_ARRAY"] !== false): ?>
            <div
                class="picture"
                style="background: 100% no-repeat url('<?= $arResult["LESSON"]["DETAIL_PICTURE_ARRAY"]['SRC'] ?>'); background-size: 100% 100%"
            >
            </div>
            <?php endif; ?>

            <div class="block_courses content">
                <div class="text">
                    <?= $arResult['LESSON']['DETAIL_TEXT'] ?>
                </div>
                <?php if ($arResult['LESSON']['SELF_TEST_EXISTS']): ?>
                <div
                    title="<?=Loc::getMessage("LEARNING_PASS_SELF_TEST") ?>"
                    class="self_test"
                >
                    <div class="self_test_icon"></div>
                    <div class="self_test_link">
                        <a
                            href="<?= $arResult["LESSON"]["SELF_TEST_URL"] ?>"><?= Loc::getMessage("LEARNING_PASS_SELF_TEST") ?>
                        </a>
                    </div>
                </div>
                <?php endif ?>
            </div>

        <?php endif; ?>
    <?php endif; ?>

</div>

<script type="text/javascript">
    BXMobileApp.UI.Page.TopBar.title.setText('<?=$arResult["LESSON"]["NAME"]?>');
    BXMobileApp.UI.Page.TopBar.title.setDetailText('<?=$arResult["COURSE"]["NAME"]?>');
    BXMobileApp.UI.Page.TopBar.title.show();
</script>
