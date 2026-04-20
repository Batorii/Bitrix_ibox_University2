<? if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();
$this->addExternalCss("/bitrix/js/tasks/css/tasks.css");
$this->addExternalCss("/bitrix/components/bitrix/tasks.task/templates/.default/style.css");
$this->addExternalCss("/bitrix/css/main/bootstrap.css");
$this->addExternalCss("/bitrix/assets/ithive.ipr/fontawesome6/css/all.css");

// Отмена стилей бутстрапа для блока с заголовком ?>
    <style>
        .page-header {
            padding-bottom: 0;
            margin: 0;
            border-bottom: none;
        }
    </style>
<?
if (!empty($arResult['POSITION'])) {
    $APPLICATION->SetTitle($arResult['POSITION']['NAME']);
    ?>
    <div class="task-form tasks">
        <div class="task-options task-options-main">
            <div class="pinable-block task-openable-block">
                <div class="task-options-item">
                    <?=$arResult['POSITION']['DETAIL_TEXT'];?>
                </div>
            </div>
        </div>
        <div data-bx-id="task-edit-additional" class="task-additional-block">

            <div data-bx-id="task-edit-additional-header" class="task-additional-alt opened">
                <div class="task-additional-alt-more">
                    <?=Loc::getMessage("IPR_COMPS")?>
                </div>

                <div class="task-additional-alt-promo">
                    <?=Loc::getMessage("IPR_REQUIRED")?>
                </div>
            </div>

            <div data-bx-id="task-edit-unchosen-blocks" class="task-options task-options-more task-openable-block">
                <div class="task-edit-block-place">
                    <div class="task-options-item">
                        <div class="task-options-item-open-inner">
                            <?=Loc::getMessage("IPR_COMP")?>
                        </div>
                    </div>
                    <div class="task-options-item">
                        <div class="task-options-item-open-inner">
                            <?=Loc::getMessage("IPR_COMP")?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div data-bx-id="task-edit-additional" class="task-additional-block">

            <div data-bx-id="task-edit-additional-header" class="task-additional-alt opened">
                <div class="task-additional-alt-more">
                    <?=Loc::getMessage("IPR_EVENTS")?>
                </div>

                <div class="task-additional-alt-promo">
                    <?=Loc::getMessage("IPR_REQUIRED")?>
                </div>
            </div>

            <div data-bx-id="task-edit-unchosen-blocks" class="task-options task-options-more task-openable-block">
                <div class="task-edit-block-place">
                    <div class="task-options-item">
                        <div class="task-options-item-open-inner">
                            <?=Loc::getMessage("IPR_LIST")?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div data-bx-id="task-edit-additional" class="task-additional-block">
            <div data-bx-id="task-edit-additional-header" class="task-additional-alt opened">
                <div class="task-additional-alt-more">
                    <?=Loc::getMessage("IPR_EVENTS")?>
                </div>

                <div class="task-additional-alt-promo">
                    <?=Loc::getMessage("IPR_RECOMMENDED")?>
                </div>
            </div>

            <div data-bx-id="task-edit-unchosen-blocks" class="task-options task-options-more task-openable-block">
                <div class="task-edit-block-place">
                    <div class="task-options-item">
                        <div class="task-options-item-open-inner">
                            <?=Loc::getMessage("IPR_LIST")?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div data-bx-id="task-edit-additional" class="task-additional-block">
            <div data-bx-id="task-edit-additional-header" class="task-additional-alt opened">
                <div class="task-additional-alt-more">
                    <?=Loc::getMessage("IPR_POSITIONS_WORKERS")?>
                </div>

                <div class="task-additional-alt-promo">
                    &nbsp;
                </div>
            </div>

            <div data-bx-id="task-edit-unchosen-blocks" class="task-options task-options-more task-openable-block">
                <div class="task-edit-block-place">
                    <div class="task-options-item">
                        <div class="task-options-item-open-inner">
                            <div class="media text-muted pt-3">
                                <img data-src="" alt="32x32" class="mr-2 rounded" style="width: 32px; height: 32px;" src="data:image/svg+xml;charset=UTF-8,%3Csvg%20width%3D%2232%22%20height%3D%2232%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20viewBox%3D%220%200%2032%2032%22%20preserveAspectRatio%3D%22none%22%3E%3Cdefs%3E%3Cstyle%20type%3D%22text%2Fcss%22%3E%23holder_16522fa8f98%20text%20%7B%20fill%3A%23007bff%3Bfont-weight%3Abold%3Bfont-family%3AArial%2C%20Helvetica%2C%20Open%20Sans%2C%20sans-serif%2C%20monospace%3Bfont-size%3A2pt%20%7D%20%3C%2Fstyle%3E%3C%2Fdefs%3E%3Cg%20id%3D%22holder_16522fa8f98%22%3E%3Crect%20width%3D%2232%22%20height%3D%2232%22%20fill%3D%22%23007bff%22%3E%3C%2Frect%3E%3Cg%3E%3Ctext%20x%3D%2211.546875%22%20y%3D%2216.9%22%3E32x32%3C%2Ftext%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fsvg%3E" data-holder-rendered="true">
                                <?=Loc::getMessage("IPR_USER")?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?
}
// @TODO: вывод ошибок