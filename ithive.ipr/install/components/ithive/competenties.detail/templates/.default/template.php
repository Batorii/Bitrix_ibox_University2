<?php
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

if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
    die();
}

use \Bitrix\Main\Localization\Loc;
use \Bitrix\Main\Page\Asset;

CJSCore::Init(['ui.fontawesome4', 'ui.hint']);
Asset::getInstance()->addCss("/bitrix/assets/ithive.ipr/fontawesome6/css/all.css");

$messages = Loc::loadLanguageFile(__FILE__);

?>

<div id="ithive_ipr__component__competence_detail">

    <?php if ($arParams['IS_MOBILE'] === true) : ?>
        <?php # FOR MOBILE ?>

        <div class="ithive_mobile__card">

            <div class="competence_description">

                <div class="icon">
                    <div
                        class="competence_icon"
                        style="border: solid 1px <?=$arResult['COMPETENCE']['PROCESSED_DATA']['ICON_COLOR_1']?>;background: conic-gradient(from 180deg at 50% 50%, <?=$arResult['COMPETENCE']['PROCESSED_DATA']['ICON_COLOR_1']?> 0deg, <?=$arResult['COMPETENCE']['PROCESSED_DATA']['ICON_COLOR_2']?> 360deg);"
                    >
                        <div class="fa fa-lg white-icon <?=$arResult['COMPETENCE']['PROPERTIES']['ICON_CODE']['VALUE'] ? : 'os'?>">
                            <?=$arResult['COMPETENCE']['PROCESSED_DATA']['SHORT_NAME'] ? : ''?>
                        </div>
                    </div>
                </div>

                <div class="description">
                    <div>
                        <?= ($arResult['COMPETENCE']['PREVIEW_TEXT']) ?: (($arResult['COMPETENCE']['DETAIL_TEXT'])); ?>
                    </div>

                    <div class="user_competence_status">
                        <?php if (
                                $arResult['ADDITIONAL_MODULES']['ithive.assessment360']
                                &&
                                $arResult['COMPETENCE_AVERAGE_POINT_DATA']['AVERAGE_COMPETENCE_POINT']
                        ): ?>
                        <span class="rate">
                            <?=$arResult['COMPETENCE_AVERAGE_POINT_DATA']['AVERAGE_COMPETENCE_POINT']?>
                        </span>
                        <?php endif; ?>
                        <div class="competence_status <?=$arResult['USER']['CURRENT_COMPETENCE_USER_LEVEL']?>"></div>
                        <div class="competence_status_description">
                            <?=Loc::getMessage(mb_strtoupper($arResult['USER']['CURRENT_COMPETENCE_USER_LEVEL']))?>
                        </div>
                    </div>

                    <div>
                        <?php if ($arResult['COMPETENCE_OWNER_USER_LIST']) : ?>
                        <div class="mobile_competence_owners">
                            <span class="second_text">
                                <?=Loc::getMessage('USERS_COMPETENCE_HAVE')?>
                            </span>
                            <a class="user_list_competence_value" href="/mobile/university/ipr_users_grid.php?COMPETENCE_ID=<?=$arResult['COMPETENCE']['ID']?>&LOGIC=OWNER&IS_MOBILE=Y">
                                <?=count($arResult['COMPETENCE_OWNER_USER_LIST'])?>
                            </a>
                        </div>
                        <?php endif; ?>

                        <?php if ($arResult['COMPETENCE_EXPERT_USER_LIST']) : ?>
                        <div class="mobile_competence_owners">
                            <span class="second_text">
                                <?=Loc::getMessage('USERS_COMPETENCE_EXPERTS')?>
                            </span>
                            <a class="user_list_competence_value" href="/mobile/university/ipr_users_grid.php?COMPETENCE_ID=<?=$arResult['COMPETENCE']['ID']?>&LOGIC=EXPERT&IS_MOBILE=Y">
                                <?=count($arResult['COMPETENCE_EXPERT_USER_LIST'])?>
                            </a>
                        </div>
                        <?php endif; ?>

                        <?php if ($arResult['COMPETENCE_PROGRESS_USER_LIST']) : ?>
                        <div class="mobile_competence_owners">
                            <span class="second_text">
                                <?=Loc::getMessage('USERS_COMPETENCE_PROGRESS')?>
                            </span>
                            <a class="user_list_competence_value" href="/mobile/university/ipr_users_grid.php?COMPETENCE_ID=<?=$arResult['COMPETENCE']['ID']?>&LOGIC=PROGRESS&IS_MOBILE=Y">
                                <?=count($arResult['COMPETENCE_PROGRESS_USER_LIST'])?>
                            </a>
                        </div>
                        <?php endif; ?>
                    </div>

                </div>

            </div>

        </div>

        <?php if ($arResult['INDICATOR_LIST']) : ?>
        <div class="ithive_mobile__card">

            <div class="section_title">
                <div class="icon book"></div>
                <div class="title">
                    <?= Loc::getMessage('COMPETENCE_INDICATORS') ?>
                </div>
            </div>

            <div class="container">

                <?php foreach ($arResult['INDICATOR_LIST'] as $indicatorId => $indicatorData) : ?>

                    <div class="competence_indicator">

                        <?php if ($arResult['ADDITIONAL_MODULES']['ithive.assessment360']) : ?>

                            <?php if (
                                $arResult['COMPETENCE_AVERAGE_POINT_DATA']['AVERAGE_INDICATOR_LIST_POINT'][$indicatorId]
                                &&
                                (float)$arResult['COMPETENCE_AVERAGE_POINT_DATA']['AVERAGE_INDICATOR_LIST_POINT'][$indicatorId]
                                >=
                                (float)$arResult['MODULES_OPTIONS']['ithive.assessment360']['assessment_360_minimum_score_add']
                            ) : ?>
                                <div class="indicator" title="<?= Loc::getMessage('RATE_MORE_THEN_NEED') ?>">
                                    <div class="icon received"></div>
                                    <div class="rate received">
                                        <?= $arResult['COMPETENCE_AVERAGE_POINT_DATA']['AVERAGE_INDICATOR_LIST_POINT'][$indicatorId] ?>
                                    </div>
                                </div>
                            <?php elseif (
                                $arResult['COMPETENCE_AVERAGE_POINT_DATA']['AVERAGE_INDICATOR_LIST_POINT'][$indicatorId]
                                &&
                                (float)$arResult['COMPETENCE_AVERAGE_POINT_DATA']['AVERAGE_INDICATOR_LIST_POINT'][$indicatorId]
                                <
                                (float)$arResult['MODULES_OPTIONS']['ithive.assessment360']['assessment_360_minimum_score_add']
                            ) : ?>
                                <div class="indicator" title="<?= Loc::getMessage('RATE_LESS_THEN_NEED') ?>">
                                    <div class="icon not_received"></div>
                                    <div class="rate not_received">
                                        <?= $arResult['COMPETENCE_AVERAGE_POINT_DATA']['AVERAGE_INDICATOR_LIST_POINT'][$indicatorId] ?>
                                    </div>
                                </div>
                            <?php else : ?>
                                <div class="indicator" title="<?= Loc::getMessage('RATE_NOT_EXIST') ?>">
                                    <div class="icon not_received"></div>
                                    <?php if (!$arResult['COMPETENCE']['PROPERTIES']['INDICATORS_ENABLE_POINTS']['VALUE']) : ?>
                                        <div class="rate not_received">-</div>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>

                        <?php endif; ?>

                        <div class="info">
                            <div class="title">
                                <?= $indicatorData['TITLE'] ?>
                            </div>
                            <div class="description"><?=$indicatorData['DESCRIPTION']?></div>
                            <div class="value">
                                <?php if ($indicatorData['MODE'] === 'weight'): ?>
                                    <?= Loc::getMessage('WEIGHT') ?> <?= $indicatorData['VALUE'] ?>%
                                <?php endif; ?>
                                <?php if ($indicatorData['MODE'] === 'point'): ?>
                                    <?= Loc::getMessage('POINT') ?> <?= $indicatorData['VALUE'] ?>
                                <?php endif; ?>
                            </div>
                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

        </div>
        <?php endif; ?>

        <?php if ($arResult['POSITION_LIST']) : ?>
        <div class="ithive_mobile__card">

            <div class="section_title">
                <div class="icon case"></div>
                <div class="title">
                    <?= Loc::getMessage('POSITIONS') ?>
                </div>
                <span data-hint="<?= Loc::getMessage('POSITIONS_TIP') ?>"></span>
            </div>

            <div class="positions_container">

                <div class="position_required mobile">

                    <?php foreach ($arResult['POSITION_LIST'] as $position) : ?>
                        <a class="position_link" target="_blank" href="<?= $position['DETAIL_PAGE_URL']; ?>">
                            <div class="position mobile">
                                <div class="title">
                                    <?= $position['NAME'] ?>
                                </div>
                                <div class="position_icon mobile"></div>
                            </div>
                        </a>
                    <?php endforeach; ?>

                </div>

            </div>

        </div>
        <?php endif; ?>

        <div class="ithive_mobile__card">

            <div class="section_title">
                <div class="icon note"></div>
                <div class="title">
                    <?= Loc::getMessage('EVOLUTION') ?>
                </div>
                <span data-hint="<?= Loc::getMessage('EVOLUTION_TIP') ?>"></span>
            </div>

            <?php
            $APPLICATION->IncludeComponent(
                'ithive:ipr.actions.grid',
                '',
                [
                    'USER_ID' => $arResult['USER']['ID'],
                    'COMPETENCE_ID' => $arResult['COMPETENCE']['ID'],
                    'IS_MOBILE' => $arParams['IS_MOBILE']
                ]
            );
            ?>

        </div>

    <?php else : ?>
        <?php # FOR DESKTOP ?>

        <div class="competence_description_container border_container">

            <div class="icon">
                <div
                        class="competence_icon"
                        style="border: solid 1px <?= $arResult['COMPETENCE']['PROCESSED_DATA']['ICON_COLOR_1'] ?>;background: conic-gradient(from 180deg at 50% 50%, <?= $arResult['COMPETENCE']['PROCESSED_DATA']['ICON_COLOR_1'] ?> 0deg, <?= $arResult['COMPETENCE']['PROCESSED_DATA']['ICON_COLOR_2'] ?> 360deg);"
                >
                    <div class="fa fa-lg white-icon <?= $arResult['COMPETENCE']['PROPERTIES']['ICON_CODE']['VALUE'] ?: 'os' ?>">
                        <?= $arResult['COMPETENCE']['PROCESSED_DATA']['SHORT_NAME'] ?: '' ?>
                    </div>
                </div>
            </div>

            <div class="description">
                <div>
                    <?= ($arResult['COMPETENCE']['PREVIEW_TEXT']) ?: (($arResult['COMPETENCE']['DETAIL_TEXT'])); ?>
                </div>
                <div class="user_competence_status">

                    <?php if (
                        $arResult['ADDITIONAL_MODULES']['ithive.assessment360']
                        &&
                        $arResult['COMPETENCE_AVERAGE_POINT_DATA']['AVERAGE_COMPETENCE_POINT']
                    ): ?>
                        <span class="rate">
                    <?= $arResult['COMPETENCE_AVERAGE_POINT_DATA']['AVERAGE_COMPETENCE_POINT'] ?>
                </span>
                    <?php endif; ?>
                    <div class="competence_status <?= $arResult['USER']['CURRENT_COMPETENCE_USER_LEVEL'] ?>"></div>
                    <span>
                    <?= Loc::getMessage(mb_strtoupper($arResult['USER']['CURRENT_COMPETENCE_USER_LEVEL'])) ?>
                </span>

                </div>

                <div>

                    <?php if ($arResult['COMPETENCE_OWNER_USER_LIST']) : ?>
                        <span class="second_text">
                    <?= Loc::getMessage('USERS_COMPETENCE_HAVE') ?>
                </span>
                        <a class="user_list_competence_value" href="#"
                           onclick="BX['Ithive'].IPR.Competence.Detail.getUsersGrid(<?= $arResult['COMPETENCE']['ID'] ?>, 'OWNER')">
                            <?= count($arResult['COMPETENCE_OWNER_USER_LIST']) ?>
                        </a>
                    <?php endif; ?>

                    <?php if ($arResult['COMPETENCE_EXPERT_USER_LIST']) : ?>
                        <span class="second_text">
                    <?= Loc::getMessage('USERS_COMPETENCE_EXPERTS') ?>
                </span>
                        <a class="user_list_competence_value" href="#"
                           onclick="BX['Ithive'].IPR.Competence.Detail.getUsersGrid(<?= $arResult['COMPETENCE']['ID'] ?>, 'EXPERT')">
                            <?= count($arResult['COMPETENCE_EXPERT_USER_LIST']) ?>
                        </a>
                    <?php endif; ?>

                    <?php if ($arResult['COMPETENCE_PROGRESS_USER_LIST']) : ?>
                        <span class="second_text">
                    <?= Loc::getMessage('USERS_COMPETENCE_PROGRESS') ?>
                </span>
                        <a class="user_list_competence_value" href="#"
                           onclick="BX['Ithive'].IPR.Competence.Detail.getUsersGrid(<?= $arResult['COMPETENCE']['ID'] ?>, 'PROGRESS')">
                            <?= count($arResult['COMPETENCE_PROGRESS_USER_LIST']) ?>
                        </a>
                    <?php endif; ?>

                </div>
            </div>

            <?php if ($photo = $arResult['COMPETENCE']['DETAIL_PICTURE_SRC']) : ?>
                <div class="competence-photo">
                    <img src="<?=$photo?>">
                </div>
            <?php endif; ?>
        </div>

        <?php if ($arResult['INDICATOR_LIST']) : ?>

            <div class="section_title">
                <div class="icon book"></div>
                <div class="title">
                    <?= Loc::getMessage('COMPETENCE_INDICATORS') ?>
                </div>
            </div>

            <div class="container">

                <?php foreach ($arResult['INDICATOR_LIST'] as $indicatorId => $indicatorData) : ?>

                    <div class="competence_indicator">

                        <?php if ($arResult['ADDITIONAL_MODULES']['ithive.assessment360']) : ?>

                            <?php if (
                                $arResult['COMPETENCE_AVERAGE_POINT_DATA']['AVERAGE_INDICATOR_LIST_POINT'][$indicatorId]
                                &&
                                (float)$arResult['COMPETENCE_AVERAGE_POINT_DATA']['AVERAGE_INDICATOR_LIST_POINT'][$indicatorId]
                                >=
                                (float)$arResult['MODULES_OPTIONS']['ithive.assessment360']['assessment_360_minimum_score_add']
                            ) : ?>
                                <div class="indicator" title="<?= Loc::getMessage('RATE_MORE_THEN_NEED') ?>">
                                    <div class="icon received"></div>
                                    <div class="rate received">
                                        <?= $arResult['COMPETENCE_AVERAGE_POINT_DATA']['AVERAGE_INDICATOR_LIST_POINT'][$indicatorId] ?>
                                    </div>
                                </div>
                            <?php elseif (
                                $arResult['COMPETENCE_AVERAGE_POINT_DATA']['AVERAGE_INDICATOR_LIST_POINT'][$indicatorId]
                                &&
                                (float)$arResult['COMPETENCE_AVERAGE_POINT_DATA']['AVERAGE_INDICATOR_LIST_POINT'][$indicatorId]
                                <
                                (float)$arResult['MODULES_OPTIONS']['ithive.assessment360']['assessment_360_minimum_score_add']
                            ) : ?>
                                <div class="indicator" title="<?= Loc::getMessage('RATE_LESS_THEN_NEED') ?>">
                                    <div class="icon not_received"></div>
                                    <div class="rate not_received">
                                        <?= $arResult['COMPETENCE_AVERAGE_POINT_DATA']['AVERAGE_INDICATOR_LIST_POINT'][$indicatorId] ?>
                                    </div>
                                </div>
                            <?php else : ?>
                                <div class="indicator" title="<?= Loc::getMessage('RATE_NOT_EXIST') ?>">
                                    <div class="icon not_received"></div>
                                    <?php if (!$arResult['COMPETENCE']['PROPERTIES']['INDICATORS_ENABLE_POINTS']['VALUE']) : ?>
                                        <div class="rate not_received">-</div>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>

                        <?php endif; ?>

                        <div class="info">
                            <div class="title">
                                <?= $indicatorData['TITLE'] ?>
                            </div>
                            <div class="description"><?=$indicatorData['DESCRIPTION']?></div>
                            <div class="value">
                                <?php if ($indicatorData['MODE'] === 'weight'): ?>
                                    <?= Loc::getMessage('WEIGHT') ?> <?= $indicatorData['VALUE'] ?>%
                                <?php endif; ?>
                                <?php if ($indicatorData['MODE'] === 'point'): ?>
                                    <?= Loc::getMessage('POINT') ?> <?= $indicatorData['VALUE'] ?>
                                <?php endif; ?>
                            </div>
                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

        <?php if ($arResult['POSITION_LIST']) : ?>

            <div class="section_title">
                <div class="icon case"></div>
                <div class="title">
                    <?= Loc::getMessage('POSITIONS') ?>
                </div>
                <span data-hint="<?= Loc::getMessage('POSITIONS_TIP') ?>"></span>
            </div>

            <div class="positions_container">

                <div class="position_required">

                    <?php foreach ($arResult['POSITION_LIST'] as $position) : ?>
                        <a class="position_link" target="_blank" href="<?= $position['DETAIL_PAGE_URL']; ?>">
                            <div class="position">
                                <div class="title">
                                    <?= $position['NAME'] ?>
                                </div>
                                <div class="position_icon"></div>
                            </div>
                        </a>
                    <?php endforeach; ?>

                </div>

            </div>

        <?php endif; ?>

        <div class="section_title">
            <div class="icon note"></div>
            <div class="title">
                <?= Loc::getMessage('EVOLUTION') ?>
            </div>
            <span data-hint="<?= Loc::getMessage('EVOLUTION_TIP') ?>"></span>
        </div>

        <?php
        $APPLICATION->IncludeComponent(
            'ithive:ipr.actions.grid',
            '',
            [
                'USER_ID' => $arResult['USER']['ID'],
                'COMPETENCE_ID' => $arResult['COMPETENCE']['ID'],
                'IS_MOBILE' => $arParams['IS_MOBILE']
            ]
        );
        ?>

    <?php endif; ?>

</div>

<script>
    BX.ready(() => {
        BX['Ithive'].IPR.Competence.Detail.init({
            componentName: '<?=$component->getName()?>',
            templateFolder: '<?=$templateFolder?>',
            isMobile: <?=$arParams['IS_MOBILE'] === true ? 'true' : 'false'?>
        });
    });
    <?php if ($arParams['IS_MOBILE']): ?>
        BXMobileApp.UI.Page.TopBar.title.setText('<?=$arResult['COMPETENCE']['NAME']?>');
        BXMobileApp.UI.Page.TopBar.title.setDetailText('<?=Loc::getMessage('COMPETENCIES')?>');
        BXMobileApp.UI.Page.TopBar.title.show();
    <?php endif;?>
</script>
