<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
use Bitrix\Main\Localization\Loc;
?>


<?if (!empty($arResult["COURSES"])):?>
<div class="course-container">
    <?foreach($arResult["COURSES"] as $arCourse):?>
        <div class="course-item">
                <?if($arCourse['PREVIEW_PICTURE']):?>
                    <div class="course-item__pic">
                        <img src="<?=CFile::GetPath($arCourse['PREVIEW_PICTURE'])?>" alt="Pic">
                    </div>
                <?endif;?>
            <div class="text-wrap">
                <div class="course-desc">
                    <div class="course-item__time">
                        <?=FormatDate('d.m.Y', MakeTimeStamp($arCourse['DATE_CREATE']))?>
                    </div>
                    <a href="<?=$arCourse["COURSE_DETAIL_URL"]?>" class="course-item__title"><?=$arCourse["NAME"]?></a>
                    <div class="course-item__text"><?=$arCourse['PREVIEW_TEXT']?></div>
                    <div class="course-item__line-btn">
                        <a class="course-item__btn" href="<?=$arCourse["COURSE_DETAIL_URL"]?>">
                            <?=Loc::getMessage('LEARNING_MYCOURSES_MORE')?>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    <?endforeach?>
</div>
<?endif;?>
