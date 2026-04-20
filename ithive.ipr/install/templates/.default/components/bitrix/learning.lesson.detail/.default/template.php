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
?>

<script src="/bitrix/js/main/rating.js"></script>

<?php
if ($arResult['DELAYED']) {
    ShowError(GetMessage('LEARNING_DELAYED_LESSON', array('#DATETIME#' => $arResult['DELAYED'])));
    return;
}

if (!empty($arResult["LESSON"])) {

    if ($arResult["LESSON"]["DETAIL_TEXT_TYPE"] == "file") {

        $TYPE = \Bitrix\Main\IO\Path::getExtension($arResult["LESSON"]["LAUNCH"]);

        if ($TYPE == 'pdf') {
            $APPLICATION->IncludeComponent(
                "bitrix:pdf.viewer",
                "",
                array(
                    "HEIGHT" => "600",
                    "IFRAME" => "N",
                    "PATH" => $arResult["LESSON"]["LAUNCH"],
                    "PRINT" => "N",
                    "PRINT_URL" => "",
                    "TITLE" => "",
                    "VIEWER_ID" => "",

                )
            );
        } else if ($TYPE == 'jpg' || $TYPE == 'png') { ?>
            <img src="<?php echo $arResult["LESSON"]["LAUNCH"] ?>">
            <?
        } else { ?>
            <iframe width="100%" height="95%"
                    src="<?php echo $arResult["LESSON"]["LAUNCH"] ?>"<?= (substr_count($arResult["LESSON"]["LAUNCH"], "/scorm/")) ? ' class="scormframe"' : '' ?>
                    frameborder="0"></iframe>
        <? } ?>
    <? } else {
        ?>
        <? if ($arResult["LESSON"]["SELF_TEST_EXISTS"]): ?>
            <a href="<?= $arResult["LESSON"]["SELF_TEST_URL"] ?>"
               title="<?= GetMessage("LEARNING_PASS_SELF_TEST") ?>">
                <div title="<? echo GetMessage("LEARNING_PASS_SELF_TEST") ?>"
                     class="learn-self-test-icon float-right"></div>
            </a>
        <? endif ?>

        <? if ($arResult["LESSON"]["DETAIL_PICTURE_ARRAY"] !== false): ?>
            <div>
                <?= ShowImage(
                    $arResult["LESSON"]["DETAIL_PICTURE_ARRAY"],
                    250,
                    250,
                    "hspace='10' vspace='1' border='0'"
                    . ' alt="' . htmlspecialcharsbx($arResult["LESSON"]["DETAIL_PICTURE_ARRAY"]['DESCRIPTION']) . '"',
                    "",
                    true); ?>
            </div>
        <? endif ?>

        <?= $arResult["LESSON"]["DETAIL_TEXT"] ?>

        <?
        $arParams["SHOW_RATING"] = $arResult["COURSE"]["RATING"];
        CRatingsComponentsMain::GetShowRating($arParams);
        if ($arParams["SHOW_RATING"] == 'Y'):
            ?>
            <div class="learn-rating">
                <?
                $APPLICATION->IncludeComponent(
                    "bitrix:rating.vote", $arResult["COURSE"]["RATING_TYPE"],
                    array(
                        "ENTITY_TYPE_ID" => "LEARN_LESSON",
                        "ENTITY_ID" => $arResult["LESSON"]["LESSON_ID"],
                        "OWNER_ID" => $arResult["LESSON"]["CREATED_BY"],
                        "PATH_TO_USER_PROFILE" => $arParams["PATH_TO_USER_PROFILE"],
                    ),
                    $component,
                    array("HIDE_ICONS" => "Y")
                ); ?>
            </div>
        <? endif ?>
        <? if ($arResult["LESSON"]["SELF_TEST_EXISTS"]): ?>
            <div class="float-clear"></div>
            <br/>
            <div title="<? echo GetMessage("LEARNING_PASS_SELF_TEST") ?>"
                 class="learn-self-test-icon float-left"></div>&nbsp;<a
                    href="<?= $arResult["LESSON"]["SELF_TEST_URL"] ?>"><?= GetMessage("LEARNING_PASS_SELF_TEST") ?></a>
            <br/>
        <? endif ?>
        <?
    }
} ?>

<script>
    BX.ready(() => {
        const object = new LessonDetail()
    });
</script>
