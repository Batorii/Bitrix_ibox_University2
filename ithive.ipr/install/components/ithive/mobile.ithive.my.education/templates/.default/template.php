<?php
if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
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
use \Bitrix\Main\Localization\Loc;
$this->setFrameMode(true);
?>
<div class="ithive" id="ithive">

<?php foreach ($arResult['ACTIONS'] as $actionData): ?>

<?php
$title = $actionData['ADDITIONAL_DATA']['NAME'] ? : $actionData['ADDITIONAL_DATA']['TITLE'];
$previewText = $actionData['ADDITIONAL_DATA']['PREVIEW_TEXT'] ? : $actionData['PREVIEW_TEXT'];
$previewPictureId = $actionData['ADDITIONAL_DATA']['PREVIEW_PICTURE'] ? : $actionData['PREVIEW_PICTURE'];
$previewPictureSRC = CFile::GetFileArray($previewPictureId)['SRC'] ? : '';
$url = $actionData['ADDITIONAL_DATA']['URL'] ? : '';
?>

<?//=$actionData['ID'].' - '.$actionData['TYPE'].'<br>'?>
<?php //continue?>

<div class="container <?=$actionData['OVERDUE'] === 'Y' ? 'warning' : ''?>">

    <div class="label">
        <?=Loc::getMessage($actionData['TYPE'])?>
    </div>

    <?php if ($previewPictureSRC): ?>

    <?php if ($url): ?>
    <a href="<?=$url?>">
    <?php endif;?>

        <div class="picture_container">
            <img class="picture" src="<?=$previewPictureSRC?>">
        </div>

    <?php if ($url): ?>
    </a>
    <?php endif;?>

    <?php endif;?>

    <div class="content">

        <div class="title">
            <?=TruncateText($title, 50)?>
        </div>

        <div class="description">
            <?=TruncateText($previewText, 100)?>
        </div>

        <div class="date">
            <div class="icon"></div>
            <div class="text">
                <?=Loc::getMessage('DEADLINE_TO')?>
            </div>
            <div class="value">
                <?=$actionData['DEADLINE'] ? $actionData['DEADLINE'] . ' ' . Loc::getMessage('YEAR_SHORT') : Loc::getMessage('DEADLINE_EMPTY')?>
            </div>
        </div>

        <?php if ($url): ?>
        <a href="<?=$url?>" class="link">
            <button class="button">
                <?=Loc::getMessage($actionData['TYPE'].'_open') ? : Loc::getMessage('OPEN')?>
            </button>
        </a>
        <?php endif; ?>

    </div>

</div>
<?php endforeach; ?>
<?php
$APPLICATION->IncludeComponent(
    'bitrix:main.pagenavigation',
    "ithive_mobile",
    [
        'NAV_OBJECT' => $arResult['NAV'],
        'SEF_MODE' => 'N',
        'SHOW_ALWAYS' => 'N'
    ],
    false
);
?>
</div>

<script type="text/javascript">
    BX.ready(function() {
        BX.Ithive.IPR.Mobile.MyEducation.init({
            pageNavigationOptions: {
                id: 'my_education'
            }
        });
    });
</script>