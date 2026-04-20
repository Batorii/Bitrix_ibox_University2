<?php if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();

/** @var TYPE_NAME $APPLICATION */
/** @var TYPE_NAME $templateFolder */

use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Web\Json;
use Bitrix\Main\Loader;
use Bitrix\Main\UI\Extension;
use \Bitrix\Main\Page\Asset;

Loader::includeModule("ithive.ipr");

\CJSCore::Init(["jquery", "date", "popup", 'ui.fontawesome4', "sidepanel"]);
Extension::load([
                    'ui',
                    'ui.buttons',
                    'ui.common',
                    'ui.hint',
                    'ui.forms',
                    'ui.entity-selector',
                    'ui.notification'
                ]);
Asset::getInstance()->addCss("/bitrix/assets/ithive.ipr/fontawesome6/css/all.css");

if (isset($_REQUEST["IFRAME"]) && $_REQUEST["IFRAME"] === "Y")
{
    $isInFrame = true;
}

$ajaxPath = $this->GetFolder() . "/ajax.php";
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
<?php
if($isBitrix24Template)
{
    $this->EndViewTarget();
}
if (!empty($arResult['ELEMENT']['ID']>0))
{
    $APPLICATION->SetTitle(Loc::getMessage("TITLE_EDIT", ["#COMP_NAME#"=>$arResult['ELEMENT']['NAME']]));
}
else
{
    $APPLICATION->SetTitle(Loc::getMessage("TITLE_NEW"));
}
$request = \Bitrix\Main\Application::getInstance()->getContext()->getRequest();
$request = $request->getQueryList();
?>
<div data-entity="competence-view-container" class="competence-view-container" id="competence-view-container">
    <form action="/university/competenties/edit/<?=$arResult['ELEMENT']['ID']?>/" id="COMPETENCE_FORM" method="post" id="competence-edit-form" name="competence-edit-form">
        <input type="hidden" name="ACTION" value="save"/>
        <input type="hidden" name="FROM_LIST" value="<?=$request['FROM_LIST']?>"/>
        <input type="hidden" name="ID" value="<?=$arResult['ELEMENT']['ID']?>"/>
        <div class="view-grid">
            <div class="view-column-left">

                <div class="field field-NAME">
                    <div class="label-title"><label><?=Loc::getMessage("FIELD_NAME_LABEL")?></label></div>
                    <div class="ui-ctl ui-ctl-textbox" style="width: 100%; display: block;">
                        <input type="text" id="NAME" name="NAME" class="ui-ctl-element"
                               value="<?=($arResult['ELEMENT'] ? $arResult['ELEMENT']['NAME'] : '')?>"/>
                    </div>
                </div>

                <div class="field field-ICON">
                    <?php
                    $colors_string = '<div class="icon-color-circle-palette">';
                    foreach ($arResult['DATA']['ICON_COLORS_RGB'] as $key=>$color)
                    {
                        $color = explode("-", $color);
                        $color = 'conic-gradient(from 180deg at 50% 50%, '.$color[0].' 0deg, '.$color[1].' 360deg);';
                        $colors_string.='<div class="icon-color-circle" onclick="BX.Ithive.Competence.changeIconColor(this);" data-id="'.$key.'" data-color="'.$color.'" style="background: '.$color.';"></div>';
                    }
                    $colors_string .= '</div>';
                    ?>
                    <div>
                        <div class="label-title"><label><?=Loc::getMessage("FIELD_ICON_CODE_LABEL")?></label></div>

                        <div class="ui-ctl ui-ctl-w100 ui-ctl-after-icon ui-ctl-dropdown">
                            <div class="ui-ctl-before" style="display: flex; align-items: center; justify-content: center;">
                                <div id="ICON_CHANGE_dropdown_icon_preview"
                                     class=" fa <?=($arResult['ELEMENT'] ? $arResult['ELEMENT']['PROPERTIES']['ICON_CODE']['VALUE'] : '')?>">
                                </div>
                            </div>
                            <div class="ui-ctl-after ui-ctl-icon-angle"></div>
                            <select id="ICON_CHANGE_dropdown" name="ICON_CHANGE_dropdown" class="ui-ctl-element"
                                    onmousedown="event.preventDefault(); BX.SidePanel.Instance.open('<?=$templateFolder?>/slider_icons.php?selected='+this.value);">
                                <option value="<?=($arResult['ELEMENT'] ? $arResult['ELEMENT']['PROPERTIES']['ICON_CODE']['VALUE'] : '')?>">
                                    <?=($arResult['ELEMENT'] ? $arResult['ELEMENT']['PROPERTIES']['ICON_CODE']['VALUE'] : '')?>
                                </option>
                            </select>
                        </div>
                        <input type="hidden" id="ICON_CODE" name="ICON_CODE"
                               value="<?=($arResult['ELEMENT'] ? $arResult['ELEMENT']['PROPERTIES']['ICON_CODE']['VALUE'] : "")?>"/>
                    </div>
                    <div>
                        <div class="label-title"><label><?=Loc::getMessage("FIELD_ICON_COLOR_LABEL")?></label></div>
                        <div class="icon-sample-holder">
                            <?php
                            $color = '';
                            if($arResult['ELEMENT'])
                            {
                                $color = explode("-", $arResult['ELEMENT']['PROPERTIES']['ICON_COLOR']['VALUE_XML_ID']);
                                $color = 'conic-gradient(from 180deg at 50% 50%, '.$color[0].' 0deg, '.$color[1].' 360deg);';
                            }
                            ?>
                            <div id="sampleIcon"
                                 class="fa <?=($arResult['ELEMENT'] ? $arResult['ELEMENT']['PROPERTIES']['ICON_CODE']['VALUE'] : '')?>"
                                 style="background: <?=$color?>"
                            ></div>
                            <label id="ICON_COLOR_CHANGE" onclick="window.ICON_COLOR_CHANGE_popup.show();">
                                <?=Loc::getMessage("FIELD_ICON_CHANGE_LABEL")?>
                            </label>
                            <input type="hidden" id="ICON_COLOR" name="ICON_COLOR"
                                   value="<?=($arResult['ELEMENT'] ? $arResult['ELEMENT']['PROPERTIES']['ICON_COLOR']['VALUE_ENUM_ID'] : "")?>"/>
                        </div>
                    </div>
                    <script>
                        BX.ready(function () {
                            window.ICON_COLOR_CHANGE_popup = BX.PopupWindowManager.create("ICON_COLOR_CHANGE_popup", BX('ICON_COLOR_CHANGE'), {
                                content: '<?=$colors_string?>',
                                width: 200,
                                height: 80,
                                zIndex: 100,
                                darkMode: false,
                                autoHide: true,
                                draggable: false,
                                resizable: false,
                                lightShadow: true,
                                buttons: [],
                            });
                        });
                    </script>
                </div>


                <div class="field field-SECTION">
                    <div class="label-title"><label><?=Loc::getMessage("FIELD_SECTION_LABEL")?></label></div>
                    <?php $arSectionsSelector = ['id'=>'field-SECTION-container','values'=>$arResult['ELEMENT_SECTIONS'], 'iblockId'=>$arResult['COMPETENCE_IBLOCK_ID'], 'fieldId'=>'IBLOCK_SECTION'];?>
                    <div id="field-SECTION-container"></div>
                </div>

                <div class="field field-DESCRIPTION">
                    <div class="label-title"><label><?=Loc::getMessage("FIELD_DESCRIPTION_LABEL")?></label></div>
                    <div class="ui-ctl ui-ctl-textarea" style="width: 100%; display: block;">
                        <textarea id="DESCRIPTION" name="DESCRIPTION" class="ui-ctl-element"><?=$arResult['ELEMENT']['~PREVIEW_TEXT']?></textarea>
                    </div>
                </div>

                <div class="field field-PICTURE">
                    <div class="label-title">
                        <label><?=Loc::getMessage("FIELD_PICTURE_LABEL")?></label>
                    </div>
                    <?=\Bitrix\Main\UI\FileInput::createInstance([
                        "name" => "PICTURE",
                        "description" => false,
                        "upload" => true,
                        "allowUpload" => "I",
                        "medialib" => true,
                        "fileDialog" => true,
                        "cloud" => true,
                        "delete" => true,
                        "maxCount" => 1
                    ])->show($arResult['ELEMENT']['PREVIEW_PICTURE']);
                    ?>
                </div>
            </div>



            <div class="view-column-right">
                <?php if(\Bitrix\Main\Loader::includeModule('ithive.assessment360'))
                {
                    ?>
                    <div class="field field-INDICATOR">
                        <div id="INDICATOR_TABLE" class="view-indicator-grid">
                            <div id="INDICATOR_TABLE_HEADER">
                                <div class="view-indicator-grid-row">
                                    <div class="view-indicator-grid-row-1">
                                        <div class="label-title">
                                            <label><?=Loc::getMessage("FIELD_INDICATORS_LABEL_INDICATORS")?></label>
                                        </div>
                                    </div>
                                    <div class="view-indicator-grid-row-2">
                                        <div class="label-title">
                                            <label id="indicators_weight_column_title"><?=($arResult['ELEMENT']['PROPERTIES']['INDICATORS_ENABLE_POINTS']['VALUE_XML_ID']=="indicators_enable_balls"
                                                    ? Loc::getMessage('FIELD_INDICATORS_LABEL_RIGHT_POINTS')
                                                    : Loc::getMessage('FIELD_INDICATORS_LABEL_RIGHT_WEIGHT'))?></label>
                                            <span id="indicators_hint" data-hint-html data-hint="<?=($arResult['ELEMENT']['PROPERTIES']['INDICATORS_ENABLE_POINTS']['VALUE_XML_ID']=="indicators_enable_balls"
                                                ? Loc::getMessage('FIELD_INDICATORS_HINT_POINTS')
                                                : Loc::getMessage('FIELD_INDICATORS_HINT_WEIGHT'))?>">
                                        </span>
                                        </div>
                                    </div>
                                    <div class="view-indicator-grid-row-3"></div>
                                    <div class="view-indicator-grid-row-4"></div>
                                </div>
                            </div>
                            <div id="INDICATOR_TABLE_BODY">
                                <?php
                                if(is_array($arResult['DATA']['SELECT_INDICATORS'][$arResult['ELEMENT']['ID']]))
                                {
                                    $indicator_counter=1;
                                    foreach($arResult['DATA']['SELECT_INDICATORS'][$arResult['ELEMENT']['ID']] as $indicator)
                                    {
                                        ?>
                                        <div class="view-indicator-grid-row view-indicator-grid-row-inputs">
                                            <div class="view-indicator-grid-row-1">
                                                <div>
                                                    <div class="ui-ctl ui-ctl-textbox ui-ctl-w100">
                                                        <div class="view-indicator-name"><?=$indicator['UF_NAME']?></div>
                                                        <input type="hidden" name="INDICATOR_VALUE[]" autocomplete="off"
                                                               value="<?=$indicator['UF_XML_ID']?>"/>
                                                    </div>
                                                    <div data-logic="option_content"></div>
                                                </div>

                                            </div>
                                            <div class="view-indicator-grid-row-2">
                                                <div class="ui-ctl ui-ctl-textbox" style="width: 100%; display: block;">
                                                    <input type="text" name="INDICATOR_DESCRIPTION[]" style="text-align: center;" onchange="BX.Ithive.Competence.RecalcIndicatorPoints()" value="" data-scale-score="<?=$indicator['VALUE']?>"
                                                           class="ui-ctl-element" autocomplete="off"/>
                                                </div>
                                            </div>
                                            <div class="view-indicator-grid-row-3">
                                                <div class="label-title">
                                                    <label class="indicator_percent_label">0%</label>
                                                </div>
                                            </div>
                                            <div class="view-indicator-grid-row-4" onclick="BX.Ithive.Competence.DeleteIndicator(this);">x</div>
                                        </div>
                                        <?php
                                        $indicator_counter++;
                                    }
                                }
                                ?>
                            </div>
                            <div id="INDICATOR_TABLE_FOOTER">
                                <div class="view-indicator-grid-row">
                                    <div class="view-indicator-grid-row-1">
                                        <label id="INDICATOR_ERROR_MESSAGE"></label>
                                    </div>
                                    <div class="view-indicator-grid-row-2" style="text-align: center;">
                                        <label id="INDICATOR_TOTAL_WEIGHT"><?=($arResult['ELEMENT']['ID'] === '0') ? '' : '100'?></label>
                                    </div>
                                    <div class="view-indicator-grid-row-3" style="text-align: center;">
                                        <label id="INDICATOR_TOTAL_PERCENT"><?=($arResult['ELEMENT']['ID'] === '0') ? '' : '100%'?></label>
                                    </div>
                                    <div class="view-indicator-grid-row-4"></div>
                                </div>
                                <div class="view-indicator-grid-row">
                                    <div class="view-indicator-grid-row-1">
                                        <button class="ui-btn ui-btn-primary" style="margin-top:15px; margin-bottom: 15px;"
                                                onclick="event.preventDefault(); BX.Ithive.Competence.ChangeIndicators();">
                                            <?=Loc::getMessage("FIELD_INDICATOR_ADD_LABEL")?>
                                        </button>
                                    </div>
                                </div>

                                <div class="score-methods-block">
                                    <div class="score-method"
                                         onclick="BX.Ithive.Competence.RecalcIndicatorPoints();
                                                 BX.Ithive.Competence.toggleContent(BX('indicators_weight_column_title'),'<?=Loc::getMessage("FIELD_INDICATORS_LABEL_RIGHT_WEIGHT")?>', '<?=Loc::getMessage("FIELD_INDICATORS_LABEL_RIGHT_POINTS")?>');
                                                 BX.Ithive.Competence.toggleIndicatorHint(BX('indicators_hint'), '<?=Loc::getMessage("FIELD_INDICATORS_HINT_WEIGHT")?>', '<?=Loc::getMessage("FIELD_INDICATORS_HINT_POINTS")?>');"

                                    >
                                        <input type="hidden" name="INDICATORS_SCALE_SCORE">
                                        <input type="radio"
                                               name="SCORING_METHOD"
                                               value="INDICATORS_SCALE_SCORE"
                                               id="INDICATORS_SCALE_SCORE"
                                               onclick="BX.Ithive.Competence.RecalcIndicatorPoints();
                                                       BX.Ithive.Competence.toggleContent(BX('indicators_weight_column_title'),'<?=Loc::getMessage("FIELD_INDICATORS_LABEL_RIGHT_WEIGHT")?>', '<?=Loc::getMessage("FIELD_INDICATORS_LABEL_RIGHT_POINTS")?>');
                                                       BX.Ithive.Competence.toggleIndicatorHint(BX('indicators_hint'), '<?=Loc::getMessage("FIELD_INDICATORS_HINT_WEIGHT")?>', '<?=Loc::getMessage("FIELD_INDICATORS_HINT_POINTS")?>');"
                                        <?=($arResult['ELEMENT']['PROPERTIES']['INDICATORS_SCALE_SCORE']['VALUE']  > 0 || $arResult['ELEMENT']['ID'] == 0) ? 'checked' : ''?>
                                        ">
                                        <label for="INDICATORS_SCALE_SCORE">
                                            <?=Loc::getMessage("FIELD_INDICATORS_USE_SCALE_SCORE")?>
                                        </label>
                                        <span id="indicators_use_scale_score_hint" data-hint-html data-hint="<?=Loc::getMessage("FIELD_INDICATORS_USE_SCALE_SCORE_HINT")?>"></span>
                                    </div>
                                    <div class="score-method"
                                         onclick="
                                                 BX.Ithive.Competence.RecalcIndicatorPoints();
                                                 BX.Ithive.Competence.toggleContent(BX('indicators_weight_column_title'),'<?=Loc::getMessage("FIELD_INDICATORS_LABEL_RIGHT_WEIGHT")?>', '<?=Loc::getMessage("FIELD_INDICATORS_LABEL_RIGHT_POINTS")?>');"
                                    >
                                        <input type="hidden" name="INDICATORS_ENABLE_POINTS">
                                        <input type="radio"
                                               name="SCORING_METHOD"
                                               value="INDICATORS_ENABLE_POINTS"
                                               id="INDICATORS_ENABLE_POINTS"
                                               onclick="
                                                       BX.Ithive.Competence.toggleIndicatorHint(BX('indicators_hint'), '<?=Loc::getMessage("FIELD_INDICATORS_HINT_WEIGHT")?>', '<?=Loc::getMessage("FIELD_INDICATORS_HINT_POINTS")?>');
                                                       BX.Ithive.Competence.RecalcIndicatorPoints();
                                                       BX.Ithive.Competence.toggleContent(BX('indicators_weight_column_title'),'<?=Loc::getMessage("FIELD_INDICATORS_LABEL_RIGHT_WEIGHT")?>', '<?=Loc::getMessage("FIELD_INDICATORS_LABEL_RIGHT_POINTS")?>');"
                                        <?=($arResult['ELEMENT']['PROPERTIES']['INDICATORS_ENABLE_POINTS']['VALUE'] > 0) ? 'checked' : ''?>
                                        ">
                                        <label for="INDICATORS_ENABLE_POINTS">
                                            <?=Loc::getMessage("FIELD_INDICATORS_USE_POINTS")?>
                                        </label>
                                        <span id="indicators_use_scale_score_hint" data-hint-html data-hint="<?=Loc::getMessage("FIELD_INDICATORS_USE_POINTS_HINT", ['#MIN#' => $arResult['DATA']['ASSESSMENT_SCALE']['MIN'], '#MAX#' => $arResult['DATA']['ASSESSMENT_SCALE']['MAX']])?>"></span>
                                    </div>
                                    <div class="score-method multiple-select">
                                        <input type="radio" style="visibility: hidden">
                                        <label>
                                            <input type="checkbox"
                                                   name="INDICATORS_MULTIPLE_SELECT"
                                                   value="INDICATORS_MULTIPLE_SELECT"
                                                   id="INDICATORS_MULTIPLE_SELECT"
                                                   onclick="
                                                           BX.Ithive.Competence.RecalcIndicatorPoints();
                                                           BX.Ithive.Competence.toggleContent(BX('indicators_weight_column_title'),'<?=Loc::getMessage("FIELD_INDICATORS_LABEL_RIGHT_WEIGHT")?>', '<?=Loc::getMessage("FIELD_INDICATORS_LABEL_RIGHT_POINTS")?>');"
                                            <?=($arResult['ELEMENT']['PROPERTIES']['INDICATORS_MULTIPLE_SELECT']['VALUE_XML_ID']=="indicators_multiple_select" && $arResult['ELEMENT']['PROPERTIES']['INDICATORS_ENABLE_POINTS']['VALUE_XML_ID']=="indicators_enable_balls")  ? 'checked' : ''?>
                                            <?=($arResult['ELEMENT']['PROPERTIES']['INDICATORS_ENABLE_POINTS'] > 0) ? '' : 'disabled'?>
                                            ">

                                            <?=Loc::getMessage("FIELD_INDICATORS_USE_MULTIPLE")?>
                                        </label>
                                        <span id="indicators_use_multiple_hint" data-hint-html data-hint="<?=Loc::getMessage("FIELD_INDICATORS_USE_MULTIPLE_HINT", ['#MIN#' => $arResult['DATA']['ASSESSMENT_SCALE']['MIN'], '#MAX#' => $arResult['DATA']['ASSESSMENT_SCALE']['MAX']])?>"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php
                }?>

                <div class="field-ACTIONS">
                    <div class="label-title"><label><?=Loc::getMessage("FIELD_ACTIONS_LABEL")?></label></div>

                    <div class="block_input">
                        <?php
                        $show=false;
                        if(is_array($arResult['DATA']['ACTION_EVENTS_REQUIRED']) && is_array($arResult['DATA']['ACTION_EVENTS_OPTIONAL']))
                        {
                            if(count($arResult['DATA']['ACTION_EVENTS_REQUIRED'])>0 || count($arResult['DATA']['ACTION_EVENTS_OPTIONAL'])>0) $show=true;
                        }
                        ?>
                        <div class="block_input_header">
                            <a class="ipr_link__action" onclick="BX.Ithive.Competence.toggleElement('block-action-events'); BX.Ithive.Competence.toggleContent(this, '<?=Loc::getMessage("FIELD_ACTIONS_EVENTS_SHOW")?>','<?=Loc::getMessage("FIELD_ACTIONS_EVENTS_HIDE")?>');">
                                <?=($show ? Loc::getMessage("FIELD_ACTIONS_EVENTS_HIDE") : Loc::getMessage("FIELD_ACTIONS_EVENTS_SHOW"))?>
                            </a>
                            <span style="display: block;" class="ipr_link__action_clean"  onclick="
                            BX.Ithive.Competence.clearTagSelector('action-events-required-container');
                            BX.Ithive.Competence.clearTagSelector('action-events-optional-container');
                            ">
                            <?=Loc::getMessage("FIELD_ACTIONS_LABEL_CLEAR")?>
                            </span>
                        </div>
                        <div id="block-action-events" style="<?=($show?"":'display: none;')?>">
                            <div class="label-title"><label><?=Loc::getMessage("FIELD_ACTIONS_LABEL_REQUIRED")?></label></div>
                            <?php $arActionsSelectors[] = ['id'=>'action-events-required-container','values'=>$arResult['DATA']['ACTION_EVENTS_REQUIRED'], 'action_type'=>'event', 'fieldId'=>'EVENT_REQUIRED_ID'];?>
                            <div id="action-events-required-container"></div>

                            <div class="label-title"><label><?=Loc::getMessage("FIELD_ACTIONS_LABEL_OPTIONAL")?></label></div>
                            <?php $arActionsSelectors[] = ['id'=>'action-events-optional-container','values'=>$arResult['DATA']['ACTION_EVENTS_OPTIONAL'], 'action_type'=>'event', 'fieldId'=>'EVENT_OPTIONAL_ID'];?>
                            <div id="action-events-optional-container"></div>
                        </div>
                    </div>

                    <div class="block_input">
                        <?php
                        $show=false;
                        if(is_array($arResult['DATA']['ACTION_LIBRARY_REQUIRED']) && is_array($arResult['DATA']['ACTION_LIBRARY_OPTIONAL']))
                        {
                            if (count($arResult['DATA']['ACTION_LIBRARY_REQUIRED']) > 0 || count($arResult['DATA']['ACTION_LIBRARY_OPTIONAL']) > 0) $show = true;
                        }
                        ?>
                        <div class="block_input_header">
                            <a class="ipr_link__action" onclick="BX.Ithive.Competence.toggleElement('block-action-library'); BX.Ithive.Competence.toggleContent(this, '<?=Loc::getMessage("FIELD_ACTIONS_LIBRARY_SHOW")?>','<?=Loc::getMessage("FIELD_ACTIONS_LIBRARY_HIDE")?>');">
                                <?=($show ? Loc::getMessage("FIELD_ACTIONS_LIBRARY_HIDE") : Loc::getMessage("FIELD_ACTIONS_LIBRARY_SHOW"))?>
                            </a>
                            <span style="display: block;" class="ipr_link__action_clean" onclick="
                                BX.Ithive.Competence.clearTagSelector('action-library-required-container');
                                BX.Ithive.Competence.clearTagSelector('action-library-optional-container');
                                "><?=Loc::getMessage("FIELD_ACTIONS_LABEL_CLEAR")?>
                            </span>
                        </div>
                        <div id="block-action-library" style="<?=($show?"":'display: none;')?>">
                            <div class="label-title"><label><?=Loc::getMessage("FIELD_ACTIONS_LABEL_REQUIRED")?></label></div>
                            <?php $arActionsSelectors[] = ['id'=>'action-library-required-container','values'=>$arResult['DATA']['ACTION_LIBRARY_REQUIRED'], 'action_type'=>'library', 'fieldId'=>'LIBRARY_REQUIRED_ID'];?>
                            <div id="action-library-required-container"></div>

                            <div class="label-title"><label><?=Loc::getMessage("FIELD_ACTIONS_LABEL_OPTIONAL")?></label></div>
                            <?php $arActionsSelectors[] = ['id'=>'action-library-optional-container','values'=>$arResult['DATA']['ACTION_LIBRARY_OPTIONAL'], 'action_type'=>'library', 'fieldId'=>'LIBRARY_OPTIONAL_ID'];?>
                            <div id="action-library-optional-container"></div>
                        </div>
                    </div>

                    <div class="block_input">
                        <?php
                        $show=false;
                        if(is_array($arResult['DATA']['ACTION_COURSE_REQUIRED']) && is_array($arResult['DATA']['ACTION_COURSE_OPTIONAL']))
                        {
                            if (count($arResult['DATA']['ACTION_COURSE_REQUIRED']) > 0 || count($arResult['DATA']['ACTION_COURSE_OPTIONAL']) > 0) $show = true;
                        }
                        ?>
                        <div class="block_input_header">
                            <a class="ipr_link__action" onclick="BX.Ithive.Competence.toggleElement('block-action-courses'); BX.Ithive.Competence.toggleContent(this, '<?=Loc::getMessage("FIELD_ACTIONS_COURSES_SHOW")?>','<?=Loc::getMessage("FIELD_ACTIONS_COURSES_HIDE")?>');">
                                <?=($show ? Loc::getMessage("FIELD_ACTIONS_COURSES_HIDE") : Loc::getMessage("FIELD_ACTIONS_COURSES_SHOW"))?>
                            </a>
                            <span style="display: block;" class="ipr_link__action_clean" onclick="
                                BX.Ithive.Competence.clearTagSelector('action-course-required-container');
                                BX.Ithive.Competence.clearTagSelector('action-course-optional-container');
                                "><?=Loc::getMessage("FIELD_ACTIONS_LABEL_CLEAR")?>
                            </span>
                        </div>
                        <div id="block-action-courses" style="<?=($show?"":'display: none;')?>">
                            <div class="label-title"><label><?=Loc::getMessage("FIELD_ACTIONS_LABEL_REQUIRED")?></label></div>
                            <?php $arActionsSelectors[] = ['id'=>'action-course-required-container','values'=>$arResult['DATA']['ACTION_COURSE_REQUIRED'], 'action_type'=>'course', 'fieldId'=>'COURSE_REQUIRED_ID'];?>
                            <div id="action-course-required-container"></div>

                            <div class="label-title"><label><?=Loc::getMessage("FIELD_ACTIONS_LABEL_OPTIONAL")?></label></div>
                            <?php $arActionsSelectors[] = ['id'=>'action-course-optional-container','values'=>$arResult['DATA']['ACTION_COURSE_OPTIONAL'], 'action_type'=>'course', 'fieldId'=>'COURSE_OPTIONAL_ID'];?>
                            <div id="action-course-optional-container"></div>
                        </div>
                    </div>

                    <div class="block_input">
                        <?php
                        $show=false;
                        if(is_array($arResult['DATA']['ACTION_ACTIONS_REQUIRED']) && is_array($arResult['DATA']['ACTION_ACTIONS_OPTIONAL']))
                        {
                            if(count($arResult['DATA']['ACTION_ACTIONS_REQUIRED'])>0 || count($arResult['DATA']['ACTION_ACTIONS_OPTIONAL'])>0) $show=true;
                        }
                        ?>
                        <div class="block_input_header">
                            <a class="ipr_link__action" onclick="BX.Ithive.Competence.toggleElement('block-action-actions'); BX.Ithive.Competence.toggleContent(this, '<?=Loc::getMessage("FIELD_ACTIONS_ACTIONS_SHOW")?>','<?=Loc::getMessage("FIELD_ACTIONS_ACTIONS_HIDE")?>');">
                                <?=($show ? Loc::getMessage("FIELD_ACTIONS_ACTIONS_HIDE") : Loc::getMessage("FIELD_ACTIONS_ACTIONS_SHOW"))?>
                            </a>
                            <span style="display: block;" class="ipr_link__action_clean" onclick="
                                BX.Ithive.Competence.clearTagSelector('action-action-required-container');
                                BX.Ithive.Competence.clearTagSelector('action-action-optional-container');
                                "><?=Loc::getMessage("FIELD_ACTIONS_LABEL_CLEAR")?>
                            </span>
                        </div>
                        <div id="block-action-actions" style="<?=($show?"":'display: none;')?>">
                            <div class="label-title"><label><?=Loc::getMessage("FIELD_ACTIONS_LABEL_REQUIRED")?></label></div>
                            <?php $arActionsSelectors[] = ['id'=>'action-action-required-container','values'=>$arResult['DATA']['ACTION_ACTIONS_REQUIRED'], 'action_type'=>'action', 'fieldId'=>'ACTION_REQUIRED_ID'];?>
                            <div id="action-action-required-container"></div>

                            <div class="label-title"><label><?=Loc::getMessage("FIELD_ACTIONS_LABEL_OPTIONAL")?></label></div>
                            <?php $arActionsSelectors[] = ['id'=>'action-action-optional-container','values'=>$arResult['DATA']['ACTION_ACTIONS_OPTIONAL'], 'action_type'=>'action', 'fieldId'=>'ACTION_OPTIONAL_ID'];?>
                            <div id="action-action-optional-container"></div>
                        </div>
                    </div>

                    <div class="block_input">
                        <?php
                        $show = false;
                        if ($arResult['DATA']['ACTION_TASK_TEMPLATES']) {
                            $show = true;
                        }
                        ?>
                        <div class="block_input_header">
                            <a class="ipr_link__action" onclick="BX.Ithive.Competence.toggleElement('block-action-task-templates'); BX.Ithive.Competence.toggleContent(this, '<?=Loc::getMessage('FIELD_ACTIONS_TASK_TEMPLATES_SHOW')?>', '<?=Loc::getMessage('FIELD_ACTIONS_TASK_TEMPLATES_HIDE')?>');">
                                <?=($show ? Loc::getMessage('FIELD_ACTIONS_TASK_TEMPLATES_HIDE') : Loc::getMessage('FIELD_ACTIONS_TASK_TEMPLATES_SHOW'))?>
                            </a>
                            <span style="display: block;" class="ipr_link__action_clean" onclick="
                                BX.Ithive.Competence.clearTagSelector('action-task-templates-container');
                                "><?=Loc::getMessage("FIELD_ACTIONS_LABEL_CLEAR")?>
                            </span>
                        </div>
                        <div id="block-action-task-templates" style="<?=($show?"":'display: none;')?>">
                            <div class="label-title"><label><?=Loc::getMessage("FIELD_ACTIONS_TASK_TEMPLATES")?></label></div>
                            <?php $arActionsSelectors[] = ['id'=>'action-task-templates-container','values'=>$arResult['DATA']['ACTION_TASK_TEMPLATES'], 'action_type'=>'task_template', 'fieldId'=>'TASK_TEMPLATE_ID'];?>
                            <div id="action-task-templates-container"></div>
                        </div>

                    </div>

                </div>
            </div>
        </div>
    </form>
    <div class="ipr-footer <?=($isInFrame)?"ipr-footer-fixed":""?>">
        <div class="tasks-form-footer-container">
            <button id="saveCompetenceButton" class="ui-btn ui-btn-primary" onclick="event.preventDefault(); BX.Ithive.Competence.SubmitForm();">
                <?=Loc::getMessage("BUTTON_SAVE_LABEL")?>
            </button>
            <button class="ui-btn ui-btn-light-border" onclick="event.preventDefault(); BX.Ithive.Competence.CancelForm();">
                <?=Loc::getMessage("BUTTON_CANCEL_LABEL")?>
            </button>
        </div>
    </div>
</div>
<?php
$messages = Loc::loadLanguageFile(__FILE__);
foreach ($messages as $const => $message) {
    $message = str_replace(['#MIN#', '#MAX#'], [$arResult['DATA']['ASSESSMENT_SCALE']['MIN'], $arResult['DATA']['ASSESSMENT_SCALE']['MAX']], $message);
    $messages[$const] = $message;
}
?>
<script>
    BX.message(<?=CUtil::PhpToJSObject($messages)?>);
    BX.ready(function()
    {
        BX.Ithive.Competence.init({
            data: <?=Json::encode($arResult['DATA'])?>
        });

        //prepare searchSelects
        BX.UI.Hint.init(BX('competence-view-container'));

        //prepare TagSelectors
        BX.Ithive.Competence.buildSectionTagSelector(<?=Json::encode($arSectionsSelector)?>, '<?=$templateFolder?>')
        BX.Ithive.Competence.buildActionTagSelectors(<?=Json::encode($arActionsSelectors)?>, '<?=$templateFolder?>');

        //action for iconChange
        BX.addCustomEvent(window, "SidePanel.Slider:onMessage", function (event)
        {
            if(event.eventId=="ithive-icon-change")
            {
                let patterns = [
                    'fa ',
                    'fa-solid',
                    'fa-brands',
                    'fa-regular'
                ];
                let iconName = event.data.id;
                patterns.forEach((item) => {
                    if(iconName.match(item)) {
                        iconName = iconName.replace(item, '');
                    }
                })
                BX('sampleIcon').className = "fa "+event.data.id;
                BX('ICON_CHANGE_dropdown_icon_preview').className = "fa "+event.data.id;
                BX('ICON_CODE').value = event.data.id;

                //clear select options
                var select = BX('ICON_CHANGE_dropdown');
                var i, y = select.options.length - 1;
                for(i = y; i >= 0; i--) { select.remove(i);  }
                //add new option
                var newOption = document.createElement('option');
                newOption.value = event.data.id;
                newOption.innerHTML = iconName;
                select.appendChild(newOption);
            }
        });
        if (document.querySelector('div.field.field-INDICATOR')) {
            BX.Ithive.Competence.RecalcIndicatorPoints();
        }
    });
</script>

