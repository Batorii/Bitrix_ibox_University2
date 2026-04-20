<? if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();
$this->addExternalCss("/bitrix/js/tasks/css/tasks.css");
$this->addExternalCss("/bitrix/components/bitrix/tasks.task/templates/.default/style.css");
$this->addExternalCss("/bitrix/css/main/bootstrap.css");
$this->addExternalCss("/bitrix/assets/ithive.ipr/fontawesome6/css/all.css");
CJSCore::Init(array("jquery"));

// Отмена стилей бутстрапа для блока с заголовком ?>
    <style>
        .page-header {
            padding-bottom: 0;
            margin: 0;
            border-bottom: none;
        }
    </style>
<?
$isBitrix24Template = (SITE_TEMPLATE_ID == "bitrix24");
$pagetitleFlexibleSpace = "lists-pagetitle-flexible-space";
$pagetitleAlignRightContainer = "lists-align-right-container";
if($isBitrix24Template)
{
    $bodyClass = $APPLICATION->GetPageProperty("BodyClass");
    $APPLICATION->SetPageProperty("BodyClass", "pagetitle-toolbar-field-view");
    $this->SetViewTarget("inside_pagetitle");
    $pagetitleFlexibleSpace = "";
    $pagetitleAlignRightContainer = "";
}
elseif(!IsModuleInstalled("intranet"))
{
    $APPLICATION->SetAdditionalCSS("/bitrix/js/lists/css/intranet-common.css");
}?>
    <div class="pagetitle-container pagetitle-flexible-space <?=$pagetitleFlexibleSpace?>">

    </div>

<?
if($isBitrix24Template)
{
    $this->EndViewTarget();
}

if (!empty($arResult['COMP'])) {
    $APPLICATION->SetTitle($arResult['COMP']['NAME']);
   ?>
    <div class="task-form tasks">
    <div class="task-options task-options-main">
        <div class="pinable-block task-openable-block">
            <div class="task-options-item">
                <?=$arResult['COMP']['DETAIL_TEXT'];?>
            </div>
        </div>
    </div>
    <? if (!empty($arResult['POSITIONS'])) { ?>
        <div data-bx-id="task-edit-additional" class="task-additional-block">

            <div data-bx-id="task-edit-additional-header" class="task-additional-alt opened">
                <div class="task-additional-alt-more">
                    <?=GetMessage('POSITIONS');?>
                </div>

                <div class="task-additional-alt-promo">

                </div>
            </div>

            <div data-bx-id="task-edit-unchosen-blocks" class="task-options task-options-more task-openable-block">
                <div class="task-edit-block-place">
                    <? foreach ($arResult['POSITIONS'] as $arPosition) { ?>
                        <div class="task-options-item">
                            <div class="task-options-item-open-inner">
                                <a href="/mobile<?=$arPosition['DETAIL_PAGE_URL'];?>"><?=$arPosition['NAME'];?></a>
                            </div>
                        </div>
                    <? } ?>
                </div>
            </div>
        </div>
    <? } ?>

    <? if (!empty($arResult['EVENTS_REQUIRED'])) { ?>
        <div data-bx-id="task-edit-additional" class="task-additional-block">

            <div data-bx-id="task-edit-additional-header" class="task-additional-alt opened">
                <div class="task-additional-alt-more">
                    <?=GetMessage('EVENTS');?>
                </div>

                <div class="task-additional-alt-promo">
                    <?=GetMessage('REQUIRED');?>
                </div>
            </div>

            <div data-bx-id="task-edit-unchosen-blocks" class="task-options task-options-more task-openable-block">
                <div class="task-edit-block-place">
                    <? foreach ($arResult['EVENTS_REQUIRED'] as $arEvent) { ?>
                        <div class="task-options-item">
                            <div class="task-options-item-open-inner">
                                <?=$arEvent['NAME'];?>
                            </div>
                        </div>
                    <? } ?>
                </div>
            </div>
        </div>
    <? } ?>

    <? if (!empty($arResult['EVENTS_RECOMENDED'])) { ?>
        <div data-bx-id="task-edit-additional" class="task-additional-block">

            <div data-bx-id="task-edit-additional-header" class="task-additional-alt opened">
                <div class="task-additional-alt-more">
                    <?=GetMessage('EVENTS');?>
                </div>

                <div class="task-additional-alt-promo">
                    <?=GetMessage('RECOMENDED');?>
                </div>
            </div>

            <div data-bx-id="task-edit-unchosen-blocks" class="task-options task-options-more task-openable-block">
                <div class="task-edit-block-place">
                    <? foreach ($arResult['EVENTS_RECOMENDED'] as $arEvent) { ?>
                        <div class="task-options-item">
                            <div class="task-options-item-open-inner">
                                <?=$arEvent['NAME'];?>
                            </div>
                        </div>
                    <? } ?>
                </div>
            </div>
        </div>
    <? } ?>

    <? if (!empty($arResult['CONSULT'])) { ?>
        <div data-bx-id="task-edit-additional" class="task-additional-block">
            <div data-bx-id="task-edit-additional-header" class="task-additional-alt opened">
                <div class="task-additional-alt-more">
                    <?=GetMessage('CONSULTS');?>
                </div>

                <div class="task-additional-alt-promo">
                    &nbsp;
                </div>
            </div>

            <div data-bx-id="task-edit-unchosen-blocks" class="task-options task-options-more task-openable-block">
                <div class="task-edit-block-place">
                    <? foreach ($arResult['CONSULT'] as $arPUser) { ?>
                        <div class="task-options-item">
                            <div class="task-options-item-open-inner">
                                <div class="media text-muted pt-3">
                                    <?=$arPUser;?>
                                </div>
                            </div>
                        </div>
                    <? } ?>
                </div>
            </div>
        </div>
    <? } ?>

    <? if (!empty($arResult['BOOKS_REQUIRED'])) { ?>
        <div data-bx-id="task-edit-additional" class="task-additional-block">

            <div data-bx-id="task-edit-additional-header" class="task-additional-alt opened">
                <div class="task-additional-alt-more">
                    <?=GetMessage('BOOKS');?>
                </div>

                <div class="task-additional-alt-promo">
                    <?=GetMessage('REQUIRED');?>
                </div>
            </div>

            <div data-bx-id="task-edit-unchosen-blocks" class="task-options task-options-more task-openable-block">
                <div class="task-edit-block-place">
                    <? foreach ($arResult['BOOKS_REQUIRED'] as $arBook) { ?>
                        <div class="task-options-item">
                            <div class="task-options-item-open-inner">
                                <a href="/mobile<?=$arBook['DETAIL_PAGE_URL'];?>"><?=$arBook['NAME'];?></a>
                            </div>
                        </div>
                    <? } ?>
                </div>
            </div>
        </div>
    <? } ?>

    <? if (!empty($arResult['BOOKS_RECOMENDED'])) { ?>
        <div data-bx-id="task-edit-additional" class="task-additional-block">

            <div data-bx-id="task-edit-additional-header" class="task-additional-alt opened">
                <div class="task-additional-alt-more">
                    <?=GetMessage('BOOKS');?>
                </div>

                <div class="task-additional-alt-promo">
                    <?=GetMessage('RECOMENDED');?>
                </div>
            </div>

            <div data-bx-id="task-edit-unchosen-blocks" class="task-options task-options-more task-openable-block">
                <div class="task-edit-block-place">
                    <? foreach ($arResult['BOOKS_RECOMENDED'] as $arBook) { ?>
                        <div class="task-options-item">
                            <div class="task-options-item-open-inner">
                                <a href="/mobile<?=$arBook['DETAIL_PAGE_URL'];?>"><?=$arBook['NAME'];?></a>
                            </div>
                        </div>
                    <? } ?>
                </div>
            </div>
        </div>
    <? } ?>

    <? if (!empty($arResult['COURSES_REQUIRED'])) { ?>
        <div data-bx-id="task-edit-additional" class="task-additional-block">

            <div data-bx-id="task-edit-additional-header" class="task-additional-alt opened">
                <div class="task-additional-alt-more">
                    <?=GetMessage('COURSES');?>
                </div>

                <div class="task-additional-alt-promo">
                    <?=GetMessage('REQUIRED');?>
                </div>
            </div>

            <div data-bx-id="task-edit-unchosen-blocks" class="task-options task-options-more task-openable-block">
                <div class="task-edit-block-place">
                    <? foreach ($arResult['COURSES_REQUIRED'] as $arCourse) { ?>
                        <div class="task-options-item">
                            <div class="task-options-item-open-inner">
                                <a href="/mobile/university/learning/course.php?COURSE_ID=<?=$arCourse['ID'];?>"><?=$arCourse['NAME'];?></a>
                            </div>
                        </div>
                    <? } ?>
                </div>
            </div>
        </div>
    <? } ?>

    <? if (!empty($arResult['COURSES_RECOMENDED'])) { ?>
        <div data-bx-id="task-edit-additional" class="task-additional-block">

            <div data-bx-id="task-edit-additional-header" class="task-additional-alt opened">
                <div class="task-additional-alt-more">
                    <?=GetMessage('COURSES');?>
                </div>

                <div class="task-additional-alt-promo">
                    <?=GetMessage('RECOMENDED');?>
                </div>
            </div>

            <div data-bx-id="task-edit-unchosen-blocks" class="task-options task-options-more task-openable-block">
                <div class="task-edit-block-place">
                    <? foreach ($arResult['COURSES_RECOMENDED'] as $arCourse) { ?>
                        <div class="task-options-item">
                            <div class="task-options-item-open-inner">
                                <a href="/mobile/university/learning/course.php?COURSE_ID=<?=$arCourse['ID'];?>"><?=$arCourse['NAME'];?></a>
                            </div>
                        </div>
                    <? } ?>
                </div>
            </div>
        </div>
    <? } ?>

    <? if (!empty($arResult['COMP_USERS'])) { ?>
        <div data-bx-id="task-edit-additional" class="task-additional-block">
            <div data-bx-id="task-edit-additional-header" class="task-additional-alt opened">
                <div class="task-additional-alt-more">
                    <?=GetMessage('TARGET_USERS');?>
                </div>

                <div class="task-additional-alt-promo">
                    &nbsp;
                </div>
            </div>

            <div data-bx-id="task-edit-unchosen-blocks" class="task-options task-options-more task-openable-block">
                <div class="task-edit-block-place">
                    <? foreach ($arResult['COMP_USERS'] as $arPUser) { ?>
                        <div class="task-options-item">
                            <div class="task-options-item-open-inner">
                                <div class="media text-muted pt-3">
                                    <?=$arPUser;?>
                                </div>
                            </div>
                        </div>
                    <? } ?>
                </div>
            </div>
        </div>
    <? } ?>

    <script>
        BX.ready(function() {
            BX.bindDelegate(
                document.body, 'click', {className: 'task-additional-alt' },
                function()
                {
                    $(this).toggleClass('opened');
                    $(this).parent('.task-additional-block').find('.task-options-more').slideToggle("fast");
                });
            }
        );
    </script>
    </div>
    <?
}
// @TODO: вывод ошибок
    ?>
<div class="pagetitle-container pagetitle-align-right-container <?=$pagetitleAlignRightContainer?> list-back">
    <a href="<?=$arParams["COMP_LIST_URL"]?>" class="ipr-list-back">
        <?=GetMessage("COMP_LIST_RETURN")?>
    </a>
</div>
<script type="text/javascript">
    BXMobileApp.UI.Page.TopBar.title.setText('<?=$arResult['COMP']['NAME']?>');
    BXMobileApp.UI.Page.TopBar.title.setDetailText('<?=GetMessage("COMP")?>');
    BXMobileApp.UI.Page.TopBar.title.show();
</script>
