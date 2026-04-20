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
<?php foreach ($arResult['COURSES'] as $courseData): ?>

<div class="container <?=$courseData['OVERDUE'] === 'Y' ? 'warning' : ''?>">

    <div class="label">
        <?=Loc::getMessage('COURSE')?>
    </div>

    <?php if($courseData['PREVIEW_PICTURE']): ?>

    <?php
    $pictureSRC = CFile::GetFileArray($courseData['PREVIEW_PICTURE'])['SRC'];
    ?>

    <a href="<?=$courseData['COURSE_DETAIL_URL']?>">
        <div class="picture_container">
            <img class="picture" src="<?=$pictureSRC?>">
        </div>
    </a>

    <?php endif;?>

    <div class="content">

        <div class="title">
            <?=TruncateText($courseData['NAME'], 50)?>
        </div>

        <div class="description">
            <?=TruncateText(htmlspecialchars_decode(strip_tags($courseData['PREVIEW_TEXT'])), 160)?>
        </div>

        <?php if (array_key_exists('DEADLINE', $courseData)): ?>
        <div class="date">
            <div class="icon"></div>
            <div class="text">
                <?=Loc::getMessage('DEADLINE_TO')?>
            </div>
            <div class="value">
                <?=$courseData['DEADLINE'] > 0 ? date('d.m.Y', $courseData['DEADLINE']) . ' ' . Loc::getMessage('YEAR_SHORT') : Loc::getMessage('DEADLINE_EMPTY')?>
            </div>
        </div>
        <?php endif; ?>

        <a href="<?=$courseData['COURSE_DETAIL_URL']?>" class="link">
            <button class="button">
                <?=array_key_exists('DEADLINE', $courseData) ? Loc::getMessage('PASS') : Loc::getMessage('OPEN')?>
            </button>
        </a>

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
        'SHOW_ALWAYS' => 'Y'
    ],
    false
);
?>
</div>

<script type="text/javascript">
    BX.ready(function() {
        BX.Ithive.IPR.Mobile.CourseList.init({
            pageNavigationOptions: {
                id: 'onlinecourses'
            }
        });
    });
</script>