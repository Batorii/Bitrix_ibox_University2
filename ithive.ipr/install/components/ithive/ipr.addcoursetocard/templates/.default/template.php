<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Loader;
use Bitrix\Main\Web\Json;
use Bitrix\Main\UI\Extension;
use Bitrix\Main\Localization\Loc;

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
$APPLICATION->ShowHead();
$APPLICATION->SetTitle(Loc::getMessage('ADD_COURSE_TITLE', ['#NAME#' => $arResult['NAME']]));
Loader::includeModule('ithive.ipr');
Extension::load(["calendar", "ui", "ui.buttons", "ui.common", "ui.hint", "ui.forms", "ui.entity-selector"]);
CJSCore::Init(["jquery", "date"]);
?>
<div data-entity="ipr-view-container" class="ipr-view-container" id="ipr-view-container">

    <form action="" method="post" id="form-program" name="ipr-form-add-program">

        <div class="ipr_block">

            <div class="block_input">
                <div class="label-title">
                    <?= Loc::getMessage('DEADLINE_DATE') ?>
                </div>
                <div class="ui-ctl ui-ctl-textbox deadline_date__container">
                    <div class="ui-ctl-element deadline_date__input" onclick="BX.calendar({node: this, field: this.querySelector('input'), callback: date => BX.IPR.chooseDate(date), callback_after: date => {BX.IPR.afterChooseDate(this, date)}, bTime: false, bHideTime: false, currentTime: ''});">
                        <svg width="17" height="16" viewBox="0 0 17 16" fill="none"
                             xmlns="http://www.w3.org/2000/svg" class="deadline_date__icon">
                            <path d="M12.2203 3.0793C12.416 3.0793 12.6036 3.0037 12.7419 2.86914C12.8801 2.73458 12.9577 2.55212 12.9574 2.36197V1.28648C12.9574 0.890882 12.6274 0.57019 12.2203 0.57019C11.8132 0.57019 11.4832 0.890882 11.4832 1.28648V2.36197C11.4829 2.55212 11.5605 2.73458 11.6987 2.86914C11.837 3.0037 12.0246 3.0793 12.2203 3.0793ZM4.7858 3.15259C5.21693 3.15259 5.56642 2.81294 5.56642 2.39397V1.25862C5.56642 0.839648 5.21693 0.5 4.7858 0.5C4.35467 0.5 4.00518 0.839648 4.00518 1.25862V2.39397C4.00518 2.59517 4.08742 2.78812 4.23382 2.93039C4.38021 3.07266 4.57877 3.15259 4.7858 3.15259ZM15.0369 2.08226H13.8134V2.59833C13.8134 3.45338 13.1002 4.14653 12.2203 4.14653C11.3405 4.14653 10.6272 3.45338 10.6272 2.59833V2.08226H6.37891V2.59833C6.37891 3.45338 5.66565 4.14653 4.7858 4.14653C3.90595 4.14653 3.19269 3.45338 3.19269 2.59833V2.08226H1.96918C1.41963 2.08108 0.894689 2.30361 0.521737 2.69586C0.148786 3.08811 -0.0380839 3.61423 0.00647571 4.14653V14.4679C0.00647571 15.0379 0.481982 15.5 1.06855 15.5H15.9376C16.5241 15.5 16.9996 15.0379 16.9996 14.4679V4.14653C17.0205 3.05844 16.1547 2.14791 15.0369 2.08226ZM15 13.5H2V6.5H15V13.5ZM5.67051 10.1412C5.24496 10.4983 4.86743 10.9061 4.54683 11.3549C4.36168 11.6495 4.24564 11.98 4.20697 12.3231H7.7065V11.422H5.72361C5.78206 11.3258 5.85038 11.2355 5.92753 11.1526C6.01108 11.0604 6.21075 10.874 6.52654 10.5932C6.76081 10.3943 6.97916 10.1783 7.17971 9.94711C7.34448 9.75159 7.47934 9.53399 7.58011 9.30101C7.66391 9.09354 7.70679 8.87261 7.7065 8.64973C7.71489 8.26877 7.55388 7.90278 7.26468 7.64546C6.93122 7.36175 6.49636 7.2168 6.05392 7.2419C5.63544 7.22778 5.22416 7.35023 4.88564 7.58972C4.54331 7.88094 4.34127 8.29757 4.32805 8.73952L5.31684 8.83655C5.31187 8.61594 5.38708 8.40068 5.52925 8.22862C5.81246 7.98824 6.23382 7.98473 6.52123 8.22037C6.64885 8.35566 6.71407 8.53574 6.70178 8.71889C6.69373 8.93292 6.61973 9.13968 6.48936 9.31236C6.24085 9.61208 5.96694 9.89103 5.67051 10.1463V10.1412ZM10.6697 12.3231H11.6351V11.3044H12.283V10.456H11.6351V7.24603H10.7971L8.5381 10.4601V11.3085H10.6697V12.3272V12.3231ZM9.47272 10.4518L10.6697 8.72198V10.456H9.47272V10.4518Z"
                                  fill="#8C8C8C"/>
                        </svg>
                        <span><?= $arResult['NEW_DATE'] ?></span>
                        <input type="hidden" id="add_course_deadline" value="<?= $arResult['NEW_DATE'] ?>">
                    </div>
                </div>
            </div>

            <div class="block_input">
                <?php
                $APPLICATION->IncludeComponent(
                    'ithive:ipr.alert',
                    '.default',
                    [
                        'DESCRIPTION' => Loc::getMessage('ALERT_DESCRIPTION'),
                        'IN_HTML' => 'Y'
                    ]
                )
                ?>
            </div>

        </div>

        <div class="ipr-footer-fixed">
            <div class="tasks-form-footer-container">
                <button type="button" id="ipr-course-card-submit"
                        class="ui-btn ui-btn-primary" onclick="add2Ipr('<?=$arParams['TYPE']?>', '<?=$arParams['ID']?>', BX('add_course_deadline').value)"><?= Loc::getmessage('PROGRAM_CREATE_BTN') ?></button>
                <button class="ui-btn ui-btn-link" href="javascript:void(0)"
                        onclick="BX.SidePanel.Instance.close();"
                        id="ipr-cancel"><?= Loc::getmessage('PROGRAM_CANCEL_BTN') ?></button>
            </div>
        </div>


    </form>

</div>
<?php
$messages = Loc::loadLanguageFile(__FILE__);
$weekends = [];
foreach ($arResult['WEEKEND'] as $weekend) {
    $weekends[] = $messages['DAY_'.$weekend];
}
$messages['DEADLINE_DATE_ERROR'] = str_replace('#HOLIDAY#', implode(', ', $arResult['HOLIDAY']), $messages['DEADLINE_DATE_ERROR']);
$messages['DEADLINE_DATE_ERROR'] = str_replace('#WEEKEND#', implode(', ', $weekends), $messages['DEADLINE_DATE_ERROR']);
?>
<script>
    BX.message(<?=CUtil::PhpToJSObject($messages)?>);
    const holidays = <?=json_encode($arResult['HOLIDAY'])?>;
    const weekends = <?=json_encode($arResult['WEEKEND_NUM'])?>;
    const newDateTimestamp = <?=$arResult['NEW_DATE_TIMESTAMP']?>;
    const newDate = '<?=$arResult['NEW_DATE']?>';

    function add2Ipr(type, id, date) {
        var post = {
            action: 'ku_actions_add2ipr',
            type,
            id,
            date
        };
        BX.ajax.post(
            '<?=$templateFolder . "/ajax.php"?>',
            post,
            function (data) {
                let node = window.top.document.querySelector(`#${type}-${id}`);
                node.textContent = '<?=Loc::getMessage('MY_EDUCATION_ACTION_ADD_TO_IPR_ADDED');?>';
                node.classList.add("action_added");
                node.setAttribute("onclick", "");
                BX.SidePanel.Instance.close();
                BX.SidePanel.Instance.open('/company/personal/user/<?=$arResult['USER_ID'];?>/ipr/edit/' + data + '/', {width: 1600});
            }
        );
    }
</script>