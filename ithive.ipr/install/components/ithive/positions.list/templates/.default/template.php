<?php

if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) {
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

CJSCore::Init(['jquery', 'sidepanel']);
$ComponentPath = $this->GetFolder();

$this->addExternalJs($ComponentPath . '/go.js');
$this->addExternalJs($ComponentPath . '/extensions/HyperlinkText.js');

global $USER, $siteTemplate;

use Bitrix\Main;
use Bitrix\Main\Localization\Loc;

$iprHRGroup[] = \COption::GetOptionString("ithive.ipr", "ipr_group");
$canView = false;
$groupRight = $APPLICATION->GetGroupRight("ithive.ipr");
$checkContext = \Bitrix\Main\Context::getCurrent()->getRequest();

if ($groupRight != "D" && $checkContext->isAdminSection()) {
    $canView =  true;
}

if (SITE_TEMPLATE_ID === "bitrix24")
{
    $APPLICATION->SetPageProperty("BodyClass", "pagetitle-toolbar-field-view");
}
?>
<?php if ($arResult['ADMIN_RIGHT']): ?>
    <div id="positions-list-information">
        <span class="icon-version" style="display: none">
            <svg width="23" height="27" viewBox="0 0 23 27" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M9.00001 0.200012C9.21219 0.200012 9.41567 0.284298 9.5657 0.434327C9.71573 0.584356 9.80001 0.787839 9.80001 1.00001V4.20001C9.80001 4.41219 9.71573 4.61567 9.5657 4.7657C9.41567 4.91573 9.21219 5.00001 9.00001 5.00001C8.78784 5.00001 8.58436 4.91573 8.43433 4.7657C8.2843 4.61567 8.20001 4.41219 8.20001 4.20001V1.00001C8.20001 0.787839 8.2843 0.584356 8.43433 0.434327C8.58436 0.284298 8.78784 0.200012 9.00001 0.200012V0.200012ZM2.77601 2.77601C2.85033 2.70151 2.93861 2.6424 3.0358 2.60207C3.13299 2.56174 3.23718 2.54098 3.34241 2.54098C3.44764 2.54098 3.55183 2.56174 3.64903 2.60207C3.74622 2.6424 3.8345 2.70151 3.90881 2.77601L6.17121 5.04001C6.24762 5.11381 6.30857 5.20209 6.35049 5.29969C6.39242 5.39729 6.41449 5.50227 6.41541 5.60849C6.41634 5.71471 6.39609 5.82006 6.35587 5.91838C6.31564 6.01669 6.25624 6.10601 6.18113 6.18113C6.10601 6.25624 6.01669 6.31564 5.91838 6.35587C5.82006 6.39609 5.71472 6.41634 5.60849 6.41541C5.50227 6.41449 5.39729 6.39242 5.29969 6.35049C5.20209 6.30857 5.11381 6.24762 5.04001 6.17121L2.77761 3.90881C2.62764 3.75879 2.54338 3.55534 2.54338 3.34321C2.54338 3.13108 2.62764 2.92763 2.77761 2.77761L2.77601 2.77601ZM15.224 2.77601C15.2985 2.85032 15.3576 2.93861 15.398 3.0358C15.4383 3.13299 15.459 3.23718 15.459 3.34241C15.459 3.44764 15.4383 3.55183 15.398 3.64903C15.3576 3.74622 15.2985 3.8345 15.224 3.90881L12.9584 6.17121C12.8846 6.24762 12.7963 6.30857 12.6987 6.35049C12.6011 6.39242 12.4962 6.41449 12.3899 6.41541C12.2837 6.41634 12.1784 6.39609 12.08 6.35587C11.9817 6.31564 11.8924 6.25624 11.8173 6.18113C11.7422 6.10601 11.6828 6.01669 11.6426 5.91838C11.6023 5.82006 11.5821 5.71471 11.583 5.60849C11.5839 5.50227 11.606 5.39729 11.6479 5.29969C11.6899 5.20209 11.7508 5.11381 11.8272 5.04001L14.0896 2.77761C14.2396 2.62764 14.4431 2.54338 14.6552 2.54338C14.8673 2.54338 15.0708 2.62764 15.2208 2.77761L15.224 2.77601ZM0.200012 9.00001C0.200012 8.78784 0.284298 8.58436 0.434327 8.43433C0.584356 8.2843 0.787839 8.20001 1.00001 8.20001H4.20001C4.41219 8.20001 4.61567 8.2843 4.7657 8.43433C4.91573 8.58436 5.00001 8.78784 5.00001 9.00001C5.00001 9.21218 4.91573 9.41567 4.7657 9.5657C4.61567 9.71573 4.41219 9.80001 4.20001 9.80001H1.00001C0.787839 9.80001 0.584356 9.71573 0.434327 9.5657C0.284298 9.41567 0.200012 9.21218 0.200012 9.00001ZM10.824 8.68001C10.5905 8.48552 10.3065 8.36155 10.0051 8.32261C9.70369 8.28366 9.39745 8.33134 9.12218 8.46008C8.84691 8.58882 8.614 8.79329 8.45069 9.04957C8.28738 9.30584 8.20043 9.60333 8.20001 9.90721V24.4688C8.20001 25.9472 10.032 26.6352 11.0048 25.5232L14.2464 21.8176C14.4719 21.5605 14.7497 21.3545 15.0612 21.2135C15.3728 21.0725 15.7108 20.9997 16.0528 21H21.1904C22.6864 21 23.3648 19.128 22.2144 18.1712L10.824 8.67841V8.68001ZM9.80001 24.472V9.90721L21.1904 19.4H16.0528C15.4825 19.3999 14.9188 19.5218 14.3994 19.7575C13.8801 19.9932 13.4171 20.3372 13.0416 20.7664L9.80001 24.4704V24.472Z"
                      fill="#1F2E4D"/>
            </svg>
        </span>
        <span class="text-version">
                <?= Loc::getMessage('ITHIVE_IPR_POSITIONS_INFORMATION') ?>
        </span>
    </div>

<script>
    function openSlider(mode) {
        let link = '';
        let hint = BX('positions-list-hints');
        switch (mode) {
            case 'new':
                link = `<?=$arParams['FOLDER'].$arParams['URL_TEMPLATES']['positions_edit']?>`.replaceAll('#ELEMENT_ID#', '0');
                break;
            case 'edit':
                link = `<?=$arParams['FOLDER'].$arParams['URL_TEMPLATES']['positions_edit']?>`.replaceAll('#ELEMENT_ID#', BX('positions-list-hints').dataset.position_id)
                break;
            case 'copy':
                link = `<?=$arParams['FOLDER'].$arParams['URL_TEMPLATES']['positions_copy']?>`.replaceAll('#ELEMENT_ID#', BX('positions-list-hints').dataset.position_id)
                break;
        }
        BX.SidePanel.Instance.open(link, {width: 1570, cacheable: false});
        if (!!hint && mode !== 'new') {
            BX.removeClass(hint, 'active')
        }
    }
</script>
    <div id="positions-list-hints" data-position_id="0">
        <div onclick="openSlider(`edit`)">
			<?= Loc::getMessage('ITHIVE_IPR_POSITIONS_HINTS_EDIT') ?>
        </div>
        <hr>
        <div onclick="openSlider(`copy`)">
			<?= Loc::getMessage('ITHIVE_IPR_POSITIONS_HINTS_COPY') ?>
        </div>
    </div>
<?php endif; ?>
<div id="PositionsList" style="background-color: white; border: solid 1px black; height: 900px"></div>
<div id="modelChangedLog"></div>
<?php
$signer = new Main\Security\Sign\Signer;
$signedParams = $signer->sign(base64_encode(serialize($arParams)), 'sale.order.ajax');
?>
    <script>
    var params = <?=CUtil::PhpToJSObject($arParams["JS_OPTION"])?>;
    var positions = { "class": "go.GraphLinksModel",
        "nodeDataArray": [
            <?php
            foreach ($arResult['POSITIONS'] as $key => $arItem)
            {
                ?>
                {"key":"<?=$arItem['ID'];?>", "name":"<?=$arItem['NAME'];?>",  "title":"<?=( $arItem['CURRENT'] == "Y" ? Loc::getMessage('ITHIVE_IPR_POSITIONS_LIST_YOU') : "" );?>", "url":"<?= ($siteTemplate === 'mobile_app') ? '/mobile' :''?><?=$arItem['DETAIL_PAGE_URL'];?>"},
            <?php
            }
            ?>
        ],
        "linkDataArray": [
            <?php
            foreach ($arResult['RELATIONS'] as $level => $arLevel)
            {
                foreach ($arLevel as $key => $arRelation) {
                    $nextLevel = (int)$arRelation['FROM_LEVEL'] + 1;
                    if ($arResult['POSITIONS'][$arRelation['FROM']]["CURRENT"] == "Y") {
                        $currentSupport = false;
                        if (!($arRelation['FROM_LEVEL'] === NULL || $arRelation['TO_LEVEL'] === NULL)) {
                            if ($arRelation['FROM_LEVEL'] >= $arRelation['TO_LEVEL']) {
                                $currentSupport = true;
                            }
                        }
                    ?>
                        {"from": "<?=$arRelation['TO'];?>", "to": "<?=$arRelation['FROM'];?>", "category": "<?=( $currentSupport ? "CurrentSupport" : "Current" );?>", "text":""},
            <?php
                    }
                    elseif ($arResult['POSITIONS'][$arRelation['FROM']]["NONEXT"] == "Y") {
                        ?>
                        {"from": "<?=$arRelation['TO'];?>", "to": "<?=$arRelation['FROM'];?>", "category": "Nonext", "text":""},
            <?php
                    }
                    elseif ($arRelation['FROM_LEVEL'] >= $arRelation['TO_LEVEL']) {
                    ?>
                        {"from": "<?=$arRelation['TO'];?>", "to": "<?=$arRelation['FROM'];?>", "category": "Support", "text":""},
            <?php
                    } else {
                    ?>
                        {"from": "<?=$arRelation['TO'];?>", "to": "<?=$arRelation['FROM'];?>"},
            <?php
                    }
                 }
            }
            ?>
        ]
    };

    init(params, '<?=$this->GetFolder();?>/ajax.php', '<?=$arResult["CANVIEW"]?>', '<?=CUtil::JSEscape($signedParams)?>', <?=$canView?>);
    new BX.IPRPositionsList(<?=(int)$arResult['ADMIN_RIGHT']?>)

</script>

