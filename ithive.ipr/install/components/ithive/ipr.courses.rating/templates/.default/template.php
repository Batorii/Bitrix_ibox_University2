<? use Bitrix\Main\Localization\Loc;

if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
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
$this->setFrameMode(true);
CJSCore::Init(["ajax"]);
$arJSParams = [
	"progressId" => "_progr_".$arParams["COURSE_ID"],
	"ratingId" => "rating_".$arParams["COURSE_ID"],
	"starsId" => "stars_".$arParams["COURSE_ID"],
	'userId'=> $USER->GetID(),
	'isDetail'=> ($arParams['DETAIL'] === 'Y'),
    'singleVote' => ($arParams['SINGLE_VOTE'] === 'Y'),
    'useLikeInput' => ($arParams['USE_LIKE_INPUT'] === 'Y'),
	'voteData' => [
		'course' => (int)$arParams["COURSE_ID"],
		'percent' => $arResult['PERCENT'],
		'count' => $arResult['COUNT']
	],
];
if ($arParams['USE_LIKE_INPUT'] === 'Y') {
    if ($arResult['PERCENT'] > 0) {
        $score = intval($arResult['PERCENT'] / 20);
    } else {
        $score = 0;
    }
}
$test='test_'.$arParams["COURSE_ID"];
?>
<div class="bx_item_detail_rating <?if($arParams['DETAIL']==='Y'):?>rating-detail<?endif?>">
    <div class="bx_item_rating" id="rating">

        <span class="rating-label"><?=empty($arParams['LABEL']) ? Loc::getMessage('REVIEW_THIS_COURSE') : $arParams['LABEL']?></span>

        <div class="bx_stars_container">
            <div id="<?= $arJSParams["starsId"] ?>" class="bx_stars_bg"></div>
            <div id="<?= $arJSParams["progressId"] ?>" class="bx_stars_progress" style="width: <?=$arResult['PERCENT']?>%;"></div>
        </div>

        <?php if($arParams['SINGLE_VOTE'] !== 'Y'):?>
        <span id="<?= $arJSParams["ratingId"] ?>" class="bx_stars_rating_votes">
            <?=$arResult['COUNT']?>
        </span>
        <?php endif;?>

    </div>

    <div id="rating-ready" style="display: none"><?= Loc::getMessage("RATING_READY") ?></div>

    <?php if($arParams['USE_LIKE_INPUT']):?>
    <input
        type="hidden"
        name="course_rating_input"
        id="<?= $arJSParams["ratingId"] ?>_rating_input"
        value="<?=$score?>"
    >
    <?php endif;?>

</div>
<script>
    BX.ready(
        function () {
            new BX.IthiveRatingStars(
                <?=CUtil::PhpToJSObject($arJSParams, false, true, true);?>
            );
            if (BX.browser.IsMobile()) {
                BXMobileApp.UI.Page.TopBar.title.setText('<?=Loc::getMessage('RATTING')?>');
                BXMobileApp.UI.Page.TopBar.title.setDetailText('<?=$arResult['COURSE_NAME']?>');
                BXMobileApp.UI.Page.TopBar.title.show();
            }
        }
    )
</script>