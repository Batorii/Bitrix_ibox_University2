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

CJSCore::Init(['ui.buttons']);

$hasReqCourses = !empty($arResult['DATA']['required']['course']);
$hasReqBooks = !empty($arResult['DATA']['required']['library']);
$hasReqOthers = !empty($arResult['DATA']['required']['others']);

$hasRecCourses = !empty($arResult['DATA']['recommended']['course']);
$hasRecBooks = !empty($arResult['DATA']['recommended']['library']);
$hasRecOthers = !empty($arResult['DATA']['recommended']['others']);
?>

<div id="ithive__ipr_actions_grid__default">

    <?php if ($arParams['IS_MOBILE']) : ?>
        <?php # MOBILE ----------------------------------------------------------------------------------------------- # ?>

        <div class="switcher_toolbar mobile" id="ithive__ipr_actions_grid__default__filter_container">
            <div class="switcher_buttons part_1">
                <button data-logic="mode" data-value="required" onclick="BX['Ithive'].IPR.Actions.Grid.updateFilter(this)"
                        class="button"><?= Loc::getMessage('FILTER_MANDATORY') ?></button>
                <button data-logic="mode" data-value="recommended" onclick="BX['Ithive'].IPR.Actions.Grid.updateFilter(this)"
                        class="button"><?= Loc::getMessage('FILTER_RECOMMENDED') ?></button>
            </div>
            <div class="separator"></div>
            <div class="switcher_buttons part_2">
                <button data-logic="type" data-value="all" onclick="BX['Ithive'].IPR.Actions.Grid.updateFilter(this)"
                        class="button active"><?= Loc::getMessage('FILTER_ALL') ?></button>
                <button data-logic="type" data-value="course" onclick="BX['Ithive'].IPR.Actions.Grid.updateFilter(this)"
                        class="button"><?= Loc::getMessage('FILTER_COURSES') ?></button>
                <button data-logic="type" data-value="library" onclick="BX['Ithive'].IPR.Actions.Grid.updateFilter(this)"
                        class="button"><?= Loc::getMessage('FILTER_BOOKS') ?></button>
                <button data-logic="type" data-value="others" onclick="BX['Ithive'].IPR.Actions.Grid.updateFilter(this)"
                        class="button"><?= Loc::getMessage('FILTER_OTHERS') ?></button>
                <?php # not used yet ?>
                <!--        <button data-logic="type" data-value="test" onclick="BX['Ithive'].IPR.Actions.Grid.updateFilter(this)"-->
                <!--                class="button">--><?php //= Loc::getMessage('FILTER_TESTS') ?><!--</button>-->
                <!--        <button data-logic="type" data-value="task" onclick="BX['Ithive'].IPR.Actions.Grid.updateFilter(this)"-->
                <!--                class="button">--><?php //= Loc::getMessage('FILTER_TASKS') ?><!--</button>-->
                <!--        <button data-logic="type" data-value="event" onclick="BX['Ithive'].IPR.Actions.Grid.updateFilter(this)"-->
                <!--                class="button">--><?php //= Loc::getMessage('FILTER_EVENTS') ?><!--</button>-->
                <!--        <button data-logic="type" data-value="meeting" onclick="BX['Ithive'].IPR.Actions.Grid.updateFilter(this)"-->
                <!--                class="button">--><?php //= Loc::getMessage('FILTER_MEETINGS') ?><!--</button>-->
                <!--        <button data-logic="type" data-value="project" onclick="BX['Ithive'].IPR.Actions.Grid.updateFilter(this)"-->
                <!--                class="button">--><?php //= Loc::getMessage('FILTER_PROJECTS') ?><!--</button>-->
            </div>
        </div>

        <div class="card_container mobile" id="ithive__ipr_actions_grid__default__grid_container">

            <?php foreach ($arResult['DATA'] as $mode => $typeList) : ?>
                <?php foreach ($typeList as $type => $elementList) : ?>
                    <?php foreach ($elementList as $index => $action) : ?>

                        <div
                                class="card mobile hidden <?=$action['BY_USER']['OVERDUE'] === 'Y' ? 'warning' : ''?>"
                                data-mode="<?= $mode ?>"
                                data-type="<?= $type ?>"
                        >
                            <div class="picture mobile">
                                <div class="label mobile">
                                    <?= Loc::getMessage('LABEL_' . mb_strtoupper($action['PROPERTIES']['TYPE']['VALUE_XML_ID'])) ?>
                                </div>
                                <?php if ($action['PREVIEW_PICTURE']) : ?>
                                    <div class="image mobile"
                                         style="background-image: url('<?= CFile::GetPath($action['PREVIEW_PICTURE']) ?>')"></div>
                                <?php endif; ?>
                            </div>

                            <div class="data mobile">

                                <div class="info mobile">
                                    <div
                                            class="title <?=$action['PREVIEW_PICTURE'] === NULL ? 'shift_top' : ''?>"
                                    >
                                        <?= TruncateText($action['NAME'], 123) ?: '' ?>
                                    </div>
                                    <div class="description">
                                        <?= $action['PREVIEW_TEXT'] ? strip_tags($action['PREVIEW_TEXT']): '' ?>
                                    </div>
                                </div>

                                <?php if ($action['IS_USER_ACTION']) : ?>
                                    <div class="deadline mobile">
                                        <div class="icon"></div>
                                        <div class="to">
                                            <?=Loc::getMessage('DEADLINE_TO')?>
                                        </div>
                                        <div class="date">
                                            <?php if ($action['BY_USER']['DATE_TO']) : ?>
                                                <?=date('d.m.Y', strtotime($action['BY_USER']['DATE_TO'])).' '.Loc::getMessage('YEAR_SHORT')?>
                                            <?php else :?>
                                                <?=Loc::getMessage('DEADLINE_NOT_SET')?>
                                            <?php endif;?>
                                        </div>
                                    </div>
                                <?php endif; ?>

                                <div class="buttons">

                                    <?php if ($action['IS_USER_ACTION']) : ?>

                                        <?php if ($type === 'course') : ?>
                                            <a href="<?=$action['LINK_TO_ACTION']?>" target="_blank">
                                                <button class="ui-btn ui-btn-primary">
                                                    <?=Loc::getMessage('PASS')?>
                                                </button>
                                            </a>
                                        <?php endif;?>

                                        <?php if ($type === 'library') : ?>
                                            <a href="<?=$action['LINK_TO_ACTION']?>" target="_blank">
                                                <button class="ui-btn ui-btn-primary">
                                                    <?=Loc::getMessage('READ')?>
                                                </button>
                                            </a>
                                        <?php endif;?>

                                        <?php if ($type === 'others' || $type === 'rmactions') : ?>
                                            <span
                                                    onclick="BX['Ithive'].IPR.Actions.Grid.openSliderIprDetailAction(<?=$action['ID']?>, '<?=$type?>', <?=$arParams['COMPETENCE_ID']?>)"
                                            >
                                    <button class="ui-btn ui-btn-primary">
                                        <?=Loc::getMessage('OPEN')?>
                                    </button>
                                </span>
                                        <?php endif;?>

                                    <?php else : ?>

                                        <?php if ($type === 'others' || $type === 'rmactions') : ?>
                                            <span
                                                    onclick="BX['Ithive'].IPR.Actions.Grid.openSliderIprDetailAction(<?=$action['ID']?>, '<?=$type?>', <?=$arParams['COMPETENCE_ID']?>)"
                                            >
                                    <button class="ui-btn ui-btn-primary">
                                        <?=Loc::getMessage('OPEN')?>
                                    </button>
                                </span>
                                        <?php else: ?>

                                            <a href="<?=$action['LINK_TO_ACTION']?>" target="_blank">
                                                <button class="ui-btn ui-btn-primary">
                                                    <?=Loc::getMessage('OPEN')?>
                                                </button>
                                            </a>

                                        <?php endif;?>

                                    <?php endif ?>

                                </div>

                            </div>

                        </div>

                    <?php endforeach; ?>
                <?php endforeach; ?>
            <?php endforeach; ?>

        </div>

    <?php else : ?>
        <?php # DESKTOP ---------------------------------------------------------------------------------------------- # ?>

        <div class="switcher_toolbar" id="ithive__ipr_actions_grid__default__filter_container">
            <button data-logic="mode" data-value="required" onclick="BX['Ithive'].IPR.Actions.Grid.updateFilter(this)"
                    class="button"><?= Loc::getMessage('FILTER_MANDATORY') ?></button>
            <button data-logic="mode" data-value="recommended" onclick="BX['Ithive'].IPR.Actions.Grid.updateFilter(this)"
                    class="button"><?= Loc::getMessage('FILTER_RECOMMENDED') ?></button>
            <div class="separator"></div>
            <button data-logic="type" data-value="all" onclick="BX['Ithive'].IPR.Actions.Grid.updateFilter(this)"
                    class="button active"><?= Loc::getMessage('FILTER_ALL') ?></button>
            <button data-logic="type" data-value="course" onclick="BX['Ithive'].IPR.Actions.Grid.updateFilter(this)"
                    class="button"><?= Loc::getMessage('FILTER_COURSES') ?></button>
            <button data-logic="type" data-value="library" onclick="BX['Ithive'].IPR.Actions.Grid.updateFilter(this)"
                    class="button"><?= Loc::getMessage('FILTER_BOOKS') ?></button>
            <button data-logic="type" data-value="others" onclick="BX['Ithive'].IPR.Actions.Grid.updateFilter(this)"
                    class="button"><?= Loc::getMessage('FILTER_OTHERS') ?></button>
            <?php # not used yet ?>
            <!--        <button data-logic="type" data-value="test" onclick="BX['Ithive'].IPR.Actions.Grid.updateFilter(this)"-->
            <!--                class="button">--><?php //= Loc::getMessage('FILTER_TESTS') ?><!--</button>-->
            <!--        <button data-logic="type" data-value="task" onclick="BX['Ithive'].IPR.Actions.Grid.updateFilter(this)"-->
            <!--                class="button">--><?php //= Loc::getMessage('FILTER_TASKS') ?><!--</button>-->
            <!--        <button data-logic="type" data-value="event" onclick="BX['Ithive'].IPR.Actions.Grid.updateFilter(this)"-->
            <!--                class="button">--><?php //= Loc::getMessage('FILTER_EVENTS') ?><!--</button>-->
            <!--        <button data-logic="type" data-value="meeting" onclick="BX['Ithive'].IPR.Actions.Grid.updateFilter(this)"-->
            <!--                class="button">--><?php //= Loc::getMessage('FILTER_MEETINGS') ?><!--</button>-->
            <!--        <button data-logic="type" data-value="project" onclick="BX['Ithive'].IPR.Actions.Grid.updateFilter(this)"-->
            <!--                class="button">--><?php //= Loc::getMessage('FILTER_PROJECTS') ?><!--</button>-->
        </div>

        <div class="card_container" id="ithive__ipr_actions_grid__default__grid_container">

            <?php
            $page = 1;
            $counter = 0;
            ?>

            <?php foreach ($arResult['DATA'] as $mode => $typeList) : ?>
                <?php foreach ($typeList as $type => $elementList) : ?>
                    <?php foreach ($elementList as $index => $action) : ?>

                        <?php
                        if ($counter === 10) {
                            $page++;
                            $counter = 0;
                        }
                        $counter++;
                        ?>

                        <div
                                class="card hidden <?=$action['BY_USER']['OVERDUE'] === 'Y' ? 'warning' : ''?>"
                                data-page="<?= $page ?>"
                                data-mode="<?= $mode ?>"
                                data-type="<?= $type ?>"
                        >

                            <div class="data">
                                <div class="info">
                                    <div class="title">
                                        <?= TruncateText($action['NAME'], 123) ?: '' ?>
                                    </div>
                                    <div class="description">
                                        <?= $action['PREVIEW_TEXT'] ? strip_tags($action['PREVIEW_TEXT']): '' ?>
                                    </div>
                                </div>
                                <div class="picture">
                                    <div class="label">
                                        <?= Loc::getMessage('LABEL_' . mb_strtoupper($action['PROPERTIES']['TYPE']['VALUE_XML_ID'])) ?>
                                    </div>
                                    <div>
                                        <?php if ($action['PREVIEW_PICTURE']) : ?>
                                            <div class="image"
                                                 style="background-image: url('<?= CFile::GetPath($action['PREVIEW_PICTURE']) ?>')"></div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>

                            <div class="buttons">

                                <?php if ($action['IS_USER_ACTION']) : ?>

                                    <?php if ($type === 'course') : ?>
                                        <a href="<?=$action['LINK_TO_ACTION']?>" target="_blank">
                                            <button class="ui-btn ui-btn-primary">
                                                <?=Loc::getMessage('PASS')?>
                                            </button>
                                        </a>
                                    <?php endif;?>

                                    <?php if ($type === 'library') : ?>
                                        <a href="<?=$action['LINK_TO_ACTION']?>" target="_blank">
                                            <button class="ui-btn ui-btn-primary">
                                                <?=Loc::getMessage('READ')?>
                                            </button>
                                        </a>
                                    <?php endif;?>

                                    <?php if ($type === 'others' || $type === 'rmactions') : ?>
                                        <span
                                                onclick="BX['Ithive'].IPR.Actions.Grid.openSliderIprDetailAction(<?=$action['ID']?>, '<?=$type?>', <?=$arParams['COMPETENCE_ID']?>)"
                                        >
                                    <button class="ui-btn ui-btn-primary">
                                        <?=Loc::getMessage('OPEN')?>
                                    </button>
                                </span>
                                    <?php endif;?>

                                <?php else : ?>

                                    <?php if ($type === 'others' || $type === 'rmactions') : ?>
                                        <span
                                                onclick="BX['Ithive'].IPR.Actions.Grid.openSliderIprDetailAction(<?=$action['ID']?>, '<?=$type?>', <?=$arParams['COMPETENCE_ID']?>)"
                                        >
                                    <button class="ui-btn ui-btn-primary">
                                        <?=Loc::getMessage('OPEN')?>
                                    </button>
                                </span>
                                    <?php else: ?>

                                        <a href="<?=$action['LINK_TO_ACTION']?>" target="_blank">
                                            <button class="ui-btn ui-btn-primary">
                                                <?=Loc::getMessage('OPEN')?>
                                            </button>
                                        </a>
                                        <?php if ($mode !== 'required') : ?>
                                            <span
                                                    onclick="BX['Ithive'].IPR.Actions.Grid.showPopupAddToIprAction(<?=$action['ID']?>, '<?=$type?>', '<?=$action['NAME']?>')"
                                            >
                                    <button class="ui-btn ui-btn-light-border">
                                    <?php if ($type === 'course') :?>
                                        <?=Loc::getMessage('PASS_FUTURE')?>
                                    <?php endif; ?>
                                    <?php if ($type === 'library') :?>
                                        <?=Loc::getMessage('READ_FUTURE')?>
                                    <?php endif; ?>
                                    </button>
                                </span>
                                        <?php endif;?>

                                    <?php endif;?>

                                <?php endif ?>

                                <?php if ($action['IS_USER_ACTION']) : ?>
                                    <div class="deadline">
                                        <div class="icon"></div>
                                        <div class="to">
                                            <?=Loc::getMessage('DEADLINE_TO')?>
                                        </div>
                                        <div class="date">
                                            <?php if ($action['BY_USER']['DATE_TO']) : ?>
                                                <?=date('d.m.Y', strtotime($action['BY_USER']['DATE_TO'])).' '.Loc::getMessage('YEAR_SHORT')?>
                                            <?php else :?>
                                                <?=Loc::getMessage('DEADLINE_NOT_SET')?>
                                            <?php endif;?>
                                        </div>
                                    </div>
                                <?php endif; ?>

                            </div>
                        </div>

                    <?php endforeach; ?>
                <?php endforeach; ?>
            <?php endforeach; ?>

        </div>

        <div class="pagination" id="ithive__ipr_actions_grid__default__pagination">
            <div class="pagination__item back" onclick="BX['Ithive'].IPR.Actions.Grid.showPageCardListByNavigationButton('back')"></div>
            <div class="navigation_items" id="ithive__ipr_actions_grid__default__navigation_items"></div>
            <div class="pagination__item next" onclick="BX['Ithive'].IPR.Actions.Grid.showPageCardListByNavigationButton('next')"></div>
        </div>

    <?php endif; ?>

</div>

<script>
    <?php $messages = Loc::loadLanguageFile(__FILE__);?>
    BX.message(<?=CUtil::PhpToJSObject($messages)?>);
    BX.ready(() => {
        BX['Ithive'].IPR.Actions.Grid.init({
            componentMode: '<?=$arResult['COMPONENT_MODE']?>',
            componentParams: <?=CUtil::PhpToJSObject($arParams)?>,
            templateFolder: '<?=$templateFolder?>',
            isMobile: <?=$arParams['IS_MOBILE'] === true ? 'true' : 'false'?>,
            filter: {
                mode: 'required',
                type: 'all',
            },
            navigation: {
                pageNum: 1,
                pageLength: 10
            },
            nodeList: {
                filterContainer: BX('ithive__ipr_actions_grid__default__filter_container'),
                gridContainer: BX('ithive__ipr_actions_grid__default__grid_container'),
                cardContainerList: BX('ithive__ipr_actions_grid__default__grid_container').querySelectorAll('div.card'),
                navigationItemsContainer: BX('ithive__ipr_actions_grid__default__navigation_items')
            },
            hasReqCourses: <?=json_encode($hasReqCourses)?>,
            hasReqBooks: <?=json_encode($hasReqBooks)?>,
            hasReqOthers: <?=json_encode($hasReqOthers)?>,
            hasRecCourses: <?=json_encode($hasRecCourses)?>,
            hasRecBooks: <?=json_encode($hasRecBooks)?>,
            hasRecOthers: <?=json_encode($hasRecOthers)?>,
        })
    });
</script>