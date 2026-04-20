<?php

use Bitrix\Main\Config\Option;
use Bitrix\Main\Loader;
use \Bitrix\Main\Localization\Loc;
Loc::loadMessages(__FILE__);

global $USER_FIELD_MANAGER;
$arrUF = $USER_FIELD_MANAGER->GetUserFields("USER", 0, LANGUAGE_ID);

//Группы
$valGroup = Option::get("ithive.ipr", "ipr_group");
$valGroupBooksModerate = Option::get("ithive.ipr", "ipr_group_books_moderate");
$valGroupEventsModerate = Option::get("ithive.ipr", "ipr_group_events_moderate");
$valGroupIprFromCompetence = Option::get("ithive.ipr", "ipr_group_ipr_from_competence");
$valGroupSetCourse = Option::get("ithive.ipr", "ipr_group_ithive_set_course");
$valGroupTrainingReports = Option::get("ithive.ipr", "ipr_group_ithive_training_reports");

$arGroups = [];
$dbGroups = \CGroup::GetList(($by="c_sort"), ($order="desc"), []);
while ($arGroup = $dbGroups->Fetch()) {
    $arGroups[] = $arGroup;
}

$accessToPis = unserialize(Option::get("ithive.ipr", "access_to_pis"));
$accessToIpr = unserialize(Option::get("ithive.ipr", "access_to_ipr"));
$canCompleteCard = unserialize(Option::get("ithive.ipr", "can_complete_card"));

if (empty($accessToPis)){
    $accessToPis = [];
}

if (empty($accessToIpr)){
    $accessToIpr = [];
}

if (empty($canCompleteCard)){
    $canCompleteCard = [];
}

$usePis = Option::get("ithive.ipr", "use_pis");

$useKnowledgeBaseForCourse = Option::get("ithive.ipr", "use_knowledge_base_for_course");

$can_hr_send_ipr_to_manager = Option::get("ithive.ipr", "can_hr_send_ipr_to_manager");

$display_tab_ipr_in_sidepanel = Option::get("ithive.ipr", "display_tab_ipr_in_sidepanel");

$countOfPossiblePrograms = Option::get("ithive.ipr", "count_of_possible_programs");

$show_news = Option::get("ithive.ipr", "show_news");

$show_reviews = Option::get("ithive.ipr", "show_reviews");

// Дополнительные поля для фильтрации аналитики по курсам
$attemptsUserfieldsOptions = unserialize(Option::get("ithive.ipr", "ipr_attempts_userfields")) ;

if (!$attemptsUserfieldsOptions) {
    $attemptsUserfieldsOptions = [];
}

$attemptsUserfields = [
    [
        'ID' => 'WORK_POSITION',
        'NAME' => Loc::getMessage("IPR_GENERAL_OPTIONS_FIELD_WORK_POSITION")
    ]
];

$allowedTypes = [
    'iblock_section',
    'string',
    'date',
    'datetime',
    'employee',
    'enumeration',
    'double'
];

foreach ($arrUF as $userField) {
    if ($userField['EDIT_FORM_LABEL'] && in_array($userField['USER_TYPE_ID'], $allowedTypes)) {
        $attemptsUserfields[] = ['ID' => $userField['ID'], 'NAME' => $userField['EDIT_FORM_LABEL']];
    }
}
?>
<style>
    .option-name {
        display: inline-block;
        width: 30%;
        text-align: right;
        margin-right: 10px;
        vertical-align: top;
    }

    .section-settings-title {
        margin: 10px 0px;
        padding: 8px 70px 10px;
        background-color: #e0e8ea;
        color: #4b6267;
        font-size: 14px;
        font-weight: var(--ui-font-weight-bold);
        text-align: center;
        text-shadow: 0 1px #fff;
    }
</style>

<div class="adm-detail-content-cell-r">
    <label>
        <span class="option-name"><?=Loc::getMessage("IPR_GENERAL_OPTIONS_FIELD_USE_KNOWLEDGE_BASE_FOR_COURSE")?></span>
        <input <?=!Loader::includeModule("landing") ? "disabled" : ""?> type="checkbox" id="use_knowledge_base_for_course" name="use_knowledge_base_for_course" value="Y" class="adm-designed-checkbox" <?=$useKnowledgeBaseForCourse == "Y" ? "checked" : ""?>>
        <label class="adm-designed-checkbox-label" for="use_knowledge_base_for_course" title=""></label>
    </label>
    <?if(!Loader::includeModule("landing")) {?>
        <label><?=Loc::getMessage("IPR_GENERAL_OPTIONS_FIELD_USE_KNOWLEDGE_BASE_FOR_COURSE_LANDING_NOT_INSTALL")?></label>
    <?}?>
</div>


<div class="section-settings-title">
    <?=Loc::getMessage("IPR_GENERAL_OPTIONS_SECTION_GROUPS_AND_ACCESS")?>
</div>

<div class="adm-detail-content-cell-r">
    <label>
        <span class="option-name">
            <img class="option-hint" src="/bitrix/js/main/core/images/hint.gif" style="margin-left: 5px;">
            <?=Loc::getMessage("IPR_GENERAL_OPTIONS_DISPLAY_IPR_PIS_IN_SIDEPANEL")?>
        </span>
        <input type="checkbox" id="display_tab_ipr_in_sidepanel" name="display_tab_ipr_in_sidepanel" value="Y" class="adm-designed-checkbox" <?=$display_tab_ipr_in_sidepanel == "Y" ? "checked" : ""?>>
        <label class="adm-designed-checkbox-label" for="display_tab_ipr_in_sidepanel" title=""></label>
    </label>
</div>

<div class="adm-detail-content-cell-r">
    <label>
        <span class="option-name">
            <?=Loc::getMessage('IPR_GENERAL_OPTIONS_SHOW_NEWS')?>
        </span>
        <input
                type="checkbox"
                id="show_news"
                name="show_news"
                value="Y"
                class="adm-designed-checkbox" <?=$show_news == "Y" ? "checked" : ""?>
        >
        <label
                class="adm-designed-checkbox-label"
                for="show_news"
                title="">
        </label>
    </label>
</div>

<div class="adm-detail-content-cell-r">
    <label>
        <span class="option-name">
            <?=Loc::getMessage('IPR_GENERAL_OPTIONS_SHOW_REVIEWS')?>
        </span>
        <input
                type="checkbox"
                id="show_reviews"
                name="show_reviews"
                value="Y"
                class="adm-designed-checkbox" <?=$show_reviews == "Y" ? "checked" : ""?>
        >
        <label
                class="adm-designed-checkbox-label"
                for="show_reviews"
                title="">
        </label>
    </label>
</div>

<div class="adm-detail-content-cell-r">
    <label>
        <span class="option-name">
            <?=Loc::getMessage("IPR_GENERAL_OPTIONS_USE_PIS")?>
        </span>
        <input type="checkbox" id="use_pis" name="use_pis" value="Y" class="adm-designed-checkbox" <?=$usePis == "Y" ? "checked" : ""?>>
        <label class="adm-designed-checkbox-label" for="use_pis" title=""></label>
    </label>
</div>

<div class="adm-detail-content-cell-r">
    <label>
        <span class="option-name"><?=Loc::getMessage("IPR_GENERAL_OPTIONS_ACCESS_TO_PIS")?></span>
        <select multiple id="access_to_pis" name="access_to_pis[]" style="width:50%">
            <?foreach ($arGroups as $arGroup) {?>
                <option value="<?=$arGroup["ID"]?>" <?=in_array($arGroup["ID"], $accessToPis) ? "selected" : ""?>><?=$arGroup["NAME"]?></option>
            <?}?>
        </select>
    </label>
</div>

<div class="adm-detail-content-cell-r">
    <label>
        <span class="option-name"><?=Loc::getMessage("IPR_GENERAL_OPTIONS_ACCESS_TO_IPR")?></span>
        <select multiple id="access_to_ipr" name="access_to_ipr[]" style="width:50%">
            <?foreach ($arGroups as $arGroup) {?>
                <option value="<?=$arGroup["ID"]?>" <?=in_array($arGroup["ID"], $accessToIpr) ? "selected" : ""?>><?=$arGroup["NAME"]?></option>
            <?}?>
        </select>
    </label>
</div>

<div class="adm-detail-content-cell-r">
    <label>
        <span class="option-name"><?=Loc::getMessage('IPR_GENERAL_OPTIONS_CAN_COMPLETE_CARD')?></span>
        <select multiple id="can_complete_card" name="can_complete_card[]" style="width:50%">
            <?foreach ($arGroups as $arGroup) {?>
                <option value="<?=$arGroup["ID"]?>" <?=in_array($arGroup["ID"], $canCompleteCard) ? "selected" : ""?>><?=$arGroup["NAME"]?></option>
            <?}?>
        </select>
    </label>
</div>

<div class="adm-detail-content-cell-r">
    <label>
        <span class="option-name"><?=Loc::getMessage("IPR_GENERAL_OPTIONS_COUNT_OF_POSSIBLE_PROGRAMS")?></span>
        <input type="text" value="<?=$countOfPossiblePrograms?>" name="count_of_possible_programs">
    </label>
</div>

<div class="adm-detail-content-cell-r">
    <label>
        <span class="option-name"><?=Loc::getMessage("IPR_GENERAL_OPTIONS_GROUP")?></span>
        <select name="ipr_group" class="typeselect">
            <option value=""><?=Loc::getMessage("IPR_GENERAL_OPTIONS_NONE_VALUE")?></option>
            <?foreach ($arGroups as $arGroup):?>
                <option value="<?=$arGroup["ID"]?>" <?=$valGroup == $arGroup["ID"] ? "selected" : ""?>><?=$arGroup["NAME"]?></option>
            <?endforeach;?>
        </select>
    </label>
</div>

<div class="adm-detail-content-cell-r">
    <label>
         <span class="option-name">
            <img class="option-hint" src="/bitrix/js/main/core/images/hint.gif" style="margin-left: 5px;">
             <?=Loc::getMessage("IPR_GENERAL_OPTIONS_CAN_HR_SEND_IPR_TO_MANAGER")?>
        </span>
        <input type="checkbox" id="can_hr_send_ipr_to_manager" name="can_hr_send_ipr_to_manager" value="Y" class="adm-designed-checkbox" <?=$can_hr_send_ipr_to_manager == "Y" ? "checked" : ""?>>
        <label class="adm-designed-checkbox-label" for="can_hr_send_ipr_to_manager" title=""></label>
    </label>
</div>

<div class="adm-detail-content-cell-r">
    <label>
        <span class="option-name"><?=Loc::getMessage("IPR_GENERAL_OPTIONS_GROUP_BOOKS_MODERATE")?></span>
        <select name="ipr_group_books_moderate" class="typeselect">
            <option value=""><?=Loc::getMessage("IPR_GENERAL_OPTIONS_NONE_VALUE")?></option>
            <?foreach ($arGroups as $arGroup):?>
                <option value="<?=$arGroup["ID"]?>" <?=$valGroupBooksModerate == $arGroup["ID"] ? "selected" : ""?>><?=$arGroup["NAME"]?></option>
            <?endforeach;?>
        </select>
    </label>
</div>

<div class="adm-detail-content-cell-r">
    <label>
        <span class="option-name"><?=Loc::getMessage("IPR_GENERAL_OPTIONS_GROUP_EVENTS_MODERATE")?></span>
        <select name="ipr_group_events_moderate" class="typeselect">
            <option value=""><?=Loc::getMessage("IPR_GENERAL_OPTIONS_NONE_VALUE")?></option>
            <?foreach ($arGroups as $arGroup):?>
                <option value="<?=$arGroup["ID"]?>" <?=$valGroupEventsModerate == $arGroup["ID"] ? "selected" : ""?>><?=$arGroup["NAME"]?></option>
            <?endforeach;?>
        </select>
    </label>
</div>

<div class="adm-detail-content-cell-r">
    <label>
        <span class="option-name"><?=Loc::getMessage("IPR_GENERAL_OPTIONS_GROUP_IPR_FROM_COMPETENCE")?></span>
        <select name="ipr_group_ipr_from_competence" class="typeselect">
            <option value=""><?=Loc::getMessage("IPR_GENERAL_OPTIONS_NONE_VALUE")?></option>
            <?foreach ($arGroups as $arGroup):?>
                <option value="<?=$arGroup["ID"]?>" <?=$valGroupIprFromCompetence == $arGroup["ID"] ? "selected" : ""?>><?=$arGroup["NAME"]?></option>
            <?endforeach;?>
        </select>
    </label>
</div>

<div class="adm-detail-content-cell-r">
    <label>
        <span class="option-name"><?=Loc::getMessage("IPR_GENERAL_OPTIONS_GROUP_ITHIVE_SET_COURSE")?></span>
        <select name="ipr_group_ithive_set_course" class="typeselect">
            <option value=""><?=Loc::getMessage("IPR_GENERAL_OPTIONS_NONE_VALUE")?></option>
            <?foreach ($arGroups as $arGroup):?>
                <option value="<?=$arGroup["ID"]?>" <?=$valGroupSetCourse == $arGroup["ID"] ? "selected" : ""?>><?=$arGroup["NAME"]?></option>
            <?endforeach;?>
        </select>
    </label>
</div>

<div class="adm-detail-content-cell-r">
    <label>
        <span class="option-name"><?=Loc::getMessage("IPR_GENERAL_OPTIONS_GROUP_ITHIVE_TRAINING_REPORTS")?></span>
        <select name="ipr_group_ithive_training_reports" class="typeselect">
            <option value=""><?=Loc::getMessage("IPR_GENERAL_OPTIONS_NONE_VALUE")?></option>
            <?foreach ($arGroups as $arGroup):?>
                <option value="<?=$arGroup["ID"]?>" <?=$valGroupTrainingReports == $arGroup["ID"] ? "selected" : ""?>><?=$arGroup["NAME"]?></option>
            <?endforeach;?>
        </select>
    </label>
</div>

<div class="section-settings-title">
    <?=Loc::getMessage("IPR_GENERAL_OPTIONS_SECTION_IBLOCKS_AND_COMMENTS")?>
</div>

<?
//Форумы
if (Loader::includeModule("forum"))
{
    $valForum = Option::get("ithive.ipr", "ipr_forum");
    $arForums = [];
    $dbForums = \CForumNew::GetList([], []);
    while ($arForum = $dbForums->Fetch()) {
        $arForums[] = $arForum;
    }
    ?>
    <div class="adm-detail-content-cell-r">
        <label>
            <span class="option-name"><?=Loc::getMessage("IPR_GENERAL_OPTIONS_FORUM")?></span>
            <select name="ipr_forum" class="typeselect">
                <option value=""><?=Loc::getMessage("IPR_GENERAL_OPTIONS_NONE_VALUE")?></option>
                <?foreach ($arForums as $arForum):?>
                    <option value="<?=$arForum["ID"]?>" <?=$valForum == $arForum["ID"] ? "selected" : ""?>><?=$arForum["NAME"]?></option>
                <?endforeach;?>
            </select>
        </label>
    </div>
<?}?>

<?php
// Инфоблоки
if (Loader::includeModule("iblock")) {
    $iblockCompetenties = Option::get("ithive.ipr", "ipr_iblock_competenties");
    $iblockLibrary = Option::get("ithive.ipr", "ipr_iblock_library");
    $iblockEvalsInIpr = Option::get("ithive.ipr", "ipr_iblock_evals_in_ipr");
    $iblockIpr = Option::get("ithive.ipr", "ipr_iblock_ipr");
    $iblockActionsInIpr = Option::get("ithive.ipr", "ipr_iblock_actions_in_ipr");
    $iblockCompetentiesInInpr = Option::get("ithive.ipr", "ipr_iblock_competenties_in_ipr");
    $iblockPositions = Option::get("ithive.ipr", "ipr_iblock_positions");
    $iblockWorksDevelopment = Option::get("ithive.ipr", "ipr_iblock_works_development");
    $iblockActivity = Option::get("ithive.ipr", "ipr_iblock_activity");
    $iblockNewsKu = Option::get("ithive.ipr", "ipr_iblock_news_ku");
    $iblockProgramTemplates = Option::get("ithive.ipr", "ipr_program_templates");
    $sectionCorpCompetenties = Option::get("ithive.ipr", "ipr_section_corp_competenties");


    $arTypeIblocks =array('ku', 'ithive_library', 'assessment_360');
    $arTypeIblocksNames = array();

    foreach ($arTypeIblocks as $typeId){
        $arTypeIblocksNames[$typeId] = CIBlockType::GetByIDLang($typeId, LANG)["NAME"];
    }


    $iblocks = [];
    $dbIblocks = \CIBlock::GetList(["SORT" => "ASC"], ['TYPE' =>  $arTypeIblocks]);
    while ($iblock = $dbIblocks->fetch()) {
        $iblocks[] = $iblock;
    }

    $sections = [];
    $rsSect = CIBlockSection::GetList(
        [],
        [
            'IBLOCK_CODE' => array('ipr_competenties', 'assessment_360_competenties'),
            'DEPTH_LEVEL' => '1'
        ],
        false,
        ['ID', 'NAME', 'IBLOCK_TYPE_ID'],
        false
    );

    while ($arSect = $rsSect->fetch()) {
        if ($arSect['IBLOCK_TYPE_ID'] === 'ku') {
            $sections[] = $arSect;
        }
        if ($arSect['IBLOCK_TYPE_ID'] === 'assessment_360') {
            $sections[] = $arSect;
        }
    }
    ?>
    <div class="adm-detail-content-cell-r">
        <label>
            <span class="option-name"><?=Loc::getMessage("IPR_GENERAL_OPTIONS_IBLOCK_COMPETENTIES")?></span>
            <select name="ipr_iblock_competenties" class="typeselect">
                <option value=""><?=Loc::getMessage("IPR_GENERAL_OPTIONS_NONE_VALUE")?></option>
                <?foreach ($iblocks as $iblock):?>
                    <option value="<?=$iblock["ID"]?>" <?=$iblockCompetenties == $iblock["ID"] ? "selected" : ""?>><?=$iblock["NAME"] . " (" . $arTypeIblocksNames[$iblock["IBLOCK_TYPE_ID"]] . ")"?></option>
                <?endforeach;?>
            </select>
        </label>
    </div>
    <div class="adm-detail-content-cell-r">
        <label>
            <span class="option-name"><?=Loc::getMessage("IPR_GENERAL_OPTIONS_IBLOCK_LIBRARY")?></span>
            <select name="ipr_iblock_library" class="typeselect">
                <option value=""><?=Loc::getMessage("IPR_GENERAL_OPTIONS_NONE_VALUE")?></option>
                <?foreach ($iblocks as $iblock):?>
                    <option value="<?=$iblock["ID"]?>" <?=$iblockLibrary == $iblock["ID"] ? "selected" : ""?>><?=$iblock["NAME"] . " (" . $arTypeIblocksNames[$iblock["IBLOCK_TYPE_ID"]] . ")"?></option>
                <?endforeach;?>
            </select>
        </label>
    </div>
    <div class="adm-detail-content-cell-r">
        <label>
            <span class="option-name"><?=Loc::getMessage("IPR_GENERAL_OPTIONS_IBLOCK_EVALS_IN_IPR")?></span>
            <select name="ipr_iblock_evals_in_ipr" class="typeselect">
                <option value=""><?=Loc::getMessage("IPR_GENERAL_OPTIONS_NONE_VALUE")?></option>
                <?foreach ($iblocks as $iblock):?>
                    <option value="<?=$iblock["ID"]?>" <?=$iblockEvalsInIpr == $iblock["ID"] ? "selected" : ""?>><?=$iblock["NAME"] . " (" . $arTypeIblocksNames[$iblock["IBLOCK_TYPE_ID"]] . ")"?></option>
                <?endforeach;?>
            </select>
        </label>
    </div>
    <div class="adm-detail-content-cell-r">
        <label>
            <span class="option-name"><?=Loc::getMessage("IPR_GENERAL_OPTIONS_IBLOCK_IPR")?></span>
            <select name="ipr_iblock_ipr" class="typeselect">
                <option value=""><?=Loc::getMessage("IPR_GENERAL_OPTIONS_NONE_VALUE")?></option>
                <?foreach ($iblocks as $iblock):?>
                    <option value="<?=$iblock["ID"]?>" <?=$iblockIpr == $iblock["ID"] ? "selected" : ""?>><?=$iblock["NAME"] . " (" . $arTypeIblocksNames[$iblock["IBLOCK_TYPE_ID"]] . ")"?></option>
                <?endforeach;?>
            </select>
        </label>
    </div>
    <div class="adm-detail-content-cell-r">
        <label>
            <span class="option-name"><?=Loc::getMessage("IPR_GENERAL_OPTIONS_IBLOCK_ACTIONS_IN_IPR")?></span>
            <select name="ipr_iblock_actions_in_ipr" class="typeselect">
                <option value=""><?=Loc::getMessage("IPR_GENERAL_OPTIONS_NONE_VALUE")?></option>
                <?foreach ($iblocks as $iblock):?>
                    <option value="<?=$iblock["ID"]?>" <?=$iblockActionsInIpr == $iblock["ID"] ? "selected" : ""?>><?=$iblock["NAME"] . " (" . $arTypeIblocksNames[$iblock["IBLOCK_TYPE_ID"]] . ")"?></option>
                <?endforeach;?>
            </select>
        </label>
    </div>
    <div class="adm-detail-content-cell-r">
        <label>
            <span class="option-name"><?=Loc::getMessage("IPR_GENERAL_OPTIONS_IBLOCK_COMPETENTIES_IN_IPR")?></span>
            <select name="ipr_iblock_competenties_in_ipr" class="typeselect">
                <option value=""><?=Loc::getMessage("IPR_GENERAL_OPTIONS_NONE_VALUE")?></option>
                <?foreach ($iblocks as $iblock):?>
                    <option value="<?=$iblock["ID"]?>" <?=$iblockCompetentiesInInpr == $iblock["ID"] ? "selected" : ""?>><?=$iblock["NAME"] . " (" . $arTypeIblocksNames[$iblock["IBLOCK_TYPE_ID"]] . ")"?></option>
                <?endforeach;?>
            </select>
        </label>
    </div>
    <div class="adm-detail-content-cell-r">
        <label>
            <span class="option-name"><?=Loc::getMessage("IPR_GENERAL_OPTIONS_IBLOCK_POSITIONS")?></span>
            <select name="ipr_iblock_positions" class="typeselect">
                <option value=""><?=Loc::getMessage("IPR_GENERAL_OPTIONS_NONE_VALUE")?></option>
                <?foreach ($iblocks as $iblock):?>
                    <option value="<?=$iblock["ID"]?>" <?=$iblockPositions == $iblock["ID"] ? "selected" : ""?>><?=$iblock["NAME"] . " (" . $arTypeIblocksNames[$iblock["IBLOCK_TYPE_ID"]] . ")"?></option>
                <?endforeach;?>
            </select>
        </label>
    </div>
    <div class="adm-detail-content-cell-r">
        <label>
            <span class="option-name"><?=Loc::getMessage("IPR_GENERAL_OPTIONS_IBLOCK_WORKS_DEVELOPMENT")?></span>
            <select name="ipr_iblock_works_development" class="typeselect">
                <option value=""><?=Loc::getMessage("IPR_GENERAL_OPTIONS_NONE_VALUE")?></option>
                <?foreach ($iblocks as $iblock):?>
                    <option value="<?=$iblock["ID"]?>" <?=$iblockWorksDevelopment == $iblock["ID"] ? "selected" : ""?>><?=$iblock["NAME"] . " (" . $arTypeIblocksNames[$iblock["IBLOCK_TYPE_ID"]] . ")"?></option>
                <?endforeach;?>
            </select>
        </label>
    </div>
    <div class="adm-detail-content-cell-r">
        <label>
            <span class="option-name"><?=Loc::getMessage("IPR_GENERAL_OPTIONS_IBLOCK_ACTIVITY")?></span>
            <select name="ipr_iblock_activity" class="typeselect">
                <option value=""><?=Loc::getMessage("IPR_GENERAL_OPTIONS_NONE_VALUE")?></option>
                <?foreach ($iblocks as $iblock):?>
                    <option value="<?=$iblock["ID"]?>" <?=$iblockActivity == $iblock["ID"] ? "selected" : ""?>><?=$iblock["NAME"] . " (" . $arTypeIblocksNames[$iblock["IBLOCK_TYPE_ID"]] . ")"?></option>
                <?endforeach;?>
            </select>
        </label>
    </div>
    <div class="adm-detail-content-cell-r">
        <label>
            <span class="option-name"><?=Loc::getMessage("IPR_GENERAL_OPTIONS_IBLOCK_NEWS_KU")?></span>
            <select name="ipr_iblock_news_ku" class="typeselect">
                <option value=""><?=Loc::getMessage("IPR_GENERAL_OPTIONS_NONE_VALUE")?></option>
                <?foreach ($iblocks as $iblock):?>
                    <option value="<?=$iblock["ID"]?>" <?=$iblockNewsKu == $iblock["ID"] ? "selected" : ""?>><?=$iblock["NAME"] . " (" . $arTypeIblocksNames[$iblock["IBLOCK_TYPE_ID"]] . ")"?></option>
                <?endforeach;?>
            </select>
        </label>
    </div>
    <div class="adm-detail-content-cell-r">
        <label>
            <span class="option-name"><?=Loc::getMessage("IPR_GENERAL_OPTIONS_IBLOCK_PROGRAM_TEMPLATE")?></span>
            <select name="ipr_program_templates" class="typeselect">
                <option value=""><?=Loc::getMessage("IPR_GENERAL_OPTIONS_NONE_VALUE")?></option>
                <?foreach ($iblocks as $iblock):?>
                    <option value="<?=$iblock["ID"]?>" <?=$iblockProgramTemplates == $iblock["ID"] ? "selected" : ""?>><?=$iblock["NAME"] . " (" . $arTypeIblocksNames[$iblock["IBLOCK_TYPE_ID"]] . ")"?></option>
                <?endforeach;?>
            </select>
        </label>
    </div>
<?php } ?>

<div class="section-settings-title">
    <?=Loc::getMessage("IPR_GENERAL_OPTIONS_SECTION_SETTINGS_ANALITICS")?>
</div>

<div class="adm-detail-content-cell-r">
    <label>
        <span class="option-name"><?=Loc::getMessage("IPR_GENERAL_OPTIONS_ATTEMPTS_USERFIELDS")?></span>
        <select name="ipr_attempts_userfields[]" multiple="multiple" size="8" class="typeselect">
            <?foreach ($attemptsUserfields as $value):?>
                <option value="<?=$value["ID"]?>" <?= in_array($value['ID'], $attemptsUserfieldsOptions) ? "selected" : ""?>><?=$value["NAME"]?></option>
            <?endforeach;?>
        </select>
    </label>
</div>
<?php
$messages = Loc::loadLanguageFile(__FILE__);
?>
<script>
    BX.message(<?=CUtil::PhpToJSObject($messages)?>);
    BX.ready(() => {
        let elHintList = document.querySelectorAll('.option-hint')
        elHintList?.forEach(elHint => {
            let optionName = elHint.parentNode.nextElementSibling.name.toUpperCase()
            let hint = new BX.CHint({parent: elHint, hint: BX.message('IPR_OPTION_HINT_' + optionName)});

            BX.bind(elHint, 'mouseover', () => {
                hint.Show()
            })
        })
    })
</script>