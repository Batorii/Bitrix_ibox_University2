<?php

use Bitrix\Main\Localization\Loc;
use IPR\Common;

$arCompetenty = $arParams['COMPETENCY'];
$compId = $arCompetenty['PROPERTIES']['COMPETENCY']['VALUE'] ?: $arCompetenty['ID'];
$newCompId = isset($arCompetenty['PROPERTIES']['COMPETENCY']['VALUE']) ? $arCompetenty['ID'] : 'new-'.$arCompetenty['ID'];
$canEdit = $arParams['CAN_EDIT'];
$arTypeInfo = $arParams['ACTION_TYPE_INFO'];
$view = $arParams['VIEW'];
$userIpr = $arParams["USER_IPR"];
?>

<? if ($view == 'edit'):?>
    <div class="ipr-action">
        <div class="ipr-action-header">
            <div class="ipr-action-header-title">
                <?= Loc::getMessage('SPECIAL_PROJECTS'); ?>
            </div>
            <div compId="<?= $compId?>" prompt-type="prompt-tasks-and-projects" class="ipr-icon-mini icon-mini-prompt" id="icon-prompt-tasks-and-projects-<?= $compId?>"></div>
            <div class="show-prompt fadeOut" id="prompt-tasks-and-projects"><?= $arTypeInfo['PROPERTY_PROMPT_VALUE']; ?></div>
            <div class="ipr-action-header-promo">
                <?= $arTypeInfo['PROPERTY_HEADER_PROMO_VALUE']; ?>
            </div>
        </div>

        <div class="ipr-action-content">

            <div id="comp-<?= $newCompId; ?>-tasks-block">
                <? if (!empty($arCompetenty['ACTIONS']['task']) && is_array($arCompetenty['ACTIONS']['task'])) { ?>
                    <? foreach ($arCompetenty['ACTIONS']['task'] as $arTask) {

                        $actionStatus = getElementStatus($arTask['INFO']['DEADLINE']['FULL_DATE'], $arTask['INFO']['CLOSED_DATE']['FULL_DATE']);

                        if (!empty($arTask['INFO']['DEADLINE']['FULL_DATE']) && substr_count($arTask['INFO']['DEADLINE']['FULL_DATE'], ':') > 1) {
                            $arTask['INFO']['DEADLINE']['FULL_DATE'] = mb_substr($arTask['INFO']['DEADLINE']['FULL_DATE'], 0, mb_strrpos($arTask['INFO']['DEADLINE']['FULL_DATE'], ':'));
                        }
                        ?>
                        <div class="ipr-action-element-area"
                             id="comp-<?= $newCompId; ?>-task-<?= $arTask['ID']; ?>"
                            <?=$arTask["NOT_MARKED"] == "Y" ? "data-not-marked" : ""?>
                            <?=$arTask["OVERDUE"] == "Y" ? "data-overdue" : ""?>
                            <?=$arTask["ON_WEEK"] == "Y" ? "data-on-week" : ""?>
                            <?=$arTask["NEXT_FOUR_WEEKS"] == "Y" ? "data-next-four-weeks" : ""?>
                            <?=$arTask["WITHOUT_DATE_TO"] == "Y" ? "data-without-date-to" : ""?>
                        >
                            <div class="ipr-action-element <?= $actionStatus; ?>">
                                <div class="ipr-action-element-title">

                                    <? if (empty($actionStatus)) { ?>
                                        <? if ($arParams['STATUS'] == "NEW" || $arParams['STATUS'] == "SOGL") { ?>
                                            <span class="ipr-icon-mini ipr-icon-min-del task-remove"  data-task_del_comp="<?= $newCompId; ?>" data-task_del="<?= $arTask['ID']; ?>"></span>
                                        <? } ?>
                                    <? } ?>
                                    <? if ($actionStatus == 'completed') { ?>
                                        <span class="ipr-icon-mini ipr-icon-min-completed"  data-rmaction_del_comp="<?= $newCompId; ?>" data-rmaction_del="<?= $arTask['ID']; ?>"></span>
                                    <? } ?>
                                    <span class="ipr-action-element-title-name"><?= Loc::getMessage('TASK'); ?>:</span>
                                    <a target="_blank" href="/company/personal/user/<?= $userIpr; ?>/tasks/task/view/<?= $arTask['INFO']['ID']; ?>/"><?= $arTask['INFO']['TITLE']; ?></a>

                                    <? if ($arParams['STATUS'] == "NEW" || $arParams['STATUS'] == "SOGL") { ?>
                                        <input type="hidden" class="comp-<?= $newCompId; ?>-tasks-selected" value="<?= $arTask['INFO']['ID']; ?>">
                                    <? } ?>
                                    <input type="hidden" name="comp[<?= $newCompId; ?>][tasks][selected][]" value="<?= $arTask['ID']; ?>">
                                </div>
                                <div class="ipr-action-element-check ipr-action-element-check-task<? if (empty($arTask['INFO']['DEADLINE']['FULL_DATE'])) echo ' ipr-action-no-date'; ?>">
                                    <div class="ipr-action-element-check-date">
                                        <span style="vertical-align: text-top;" class="ipr-icon-mini icon-mini-date-check"></span>
                                        <p class="ipr-action-element-check-text" title="<? !empty($arTask['INFO']['DEADLINE']['FULL_DATE']) ? Loc::getMessage('DEADLINE') : Loc::getMessage('DEADLINE_NO'); ?>">
                                            <? echo (!empty($arTask['INFO']['DEADLINE']['FULL_DATE']) ? Loc::getMessage('DEADLINE_CUT').": <br><span class='action-label-date view'>".$arTask['INFO']['DEADLINE']['FULL_DATE']."</span>" : Loc::getMessage('DEADLINE_NO_CUT')); ?>
                                        </p>
                                    </div>
                                    <div class="ipr-action-element-check-completed">
                                        <p class="action-status-detailed">
                                            <? if (!empty($arTask['INFO']['CLOSED_DATE']['FULL_DATE'])) {
                                                echo Loc::getMessage('TASK_CLOSED');
                                            } else {
                                                echo Loc::getMessage('TASK_NOT_CLOSED');
                                            }?>
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="ipr-action-element-note">
                                <? if (!empty($arTask["~PREVIEW_TEXT"])) {?>

                                    <span class="icon-note-line"></span>
                                    <textarea readonly placeholder="<?= Loc::getMessage("NOTATION")?>" class="textarea-note textarea-note-show-text form-control" rows="2" name="comp[<?= $newCompId; ?>][tasks][COMMENT][<?= $arTask['ID']; ?>]"><?
                                        echo ($arTask["~PREVIEW_TEXT"]) ?: ""
                                        ?></textarea>
                                    <a style="display: none;" class="add-note"><?= Loc::getMessage('ADD_NOTE'); ?></a>
                                    <a class="edit-note"><?= Loc::getMessage('EDIT_NOTE'); ?></a>
                                    <button style="display: none; margin-top: 10px" type="button" class="save-note ui-btn ui-btn-primary"><?= Loc::getMessage('SAVE_NOTE'); ?></button>

                                <?} else{?>

                                    <span class="icon-note-line"></span>
                                    <textarea style="display: none;" placeholder="<?= Loc::getMessage("NOTATION")?>" class="textarea-note form-control" rows="2" name="comp[<?= $newCompId; ?>][tasks][COMMENT][<?= $arTask['ID']; ?>]"><?
                                        echo ($arTask["~PREVIEW_TEXT"]) ?: ""
                                        ?></textarea>
                                    <a class="add-note"><?= Loc::getMessage('ADD_NOTE'); ?></a>
                                    <a style="display: none;" class="edit-note"><?= Loc::getMessage('EDIT_NOTE'); ?></a>
                                    <button style="display: none; margin-top: 10px" type="button" class="save-note ui-btn ui-btn-primary"><?= Loc::getMessage('SAVE_NOTE'); ?></button>
                                <? } ?>
                            </div>
                        </div>
                    <? } ?>
                <? } ?>
            </div>
            <div class="action-block-buttons">
                <button type="button" class="addtask ui-btn ui-btn-primary" id="comp-<?= $newCompId; ?>-task-selector" data-element="<?= $newCompId; ?>" data-comp="<?= $compId; ?>"><?= $arTypeInfo['PROPERTY_BUTTON_TEXT_VALUE']; ?></button>
                <button type="button" class="task-create ui-btn ui-btn-light-border"><?= Loc::getMessage('CREATE_TASK'); ?></button>
            </div>


            <div class="ipr-action-content" style="padding: 0px; filter: unset; margin-bottom: 20px;">

                <?
                $arProjects = [];
                if (is_array($arCompetenty['ACTIONS']['project'])){
                    foreach ($arCompetenty['ACTIONS']['project'] as $arProject) {
                        $arTemp = [];
                        $arTemp['NAME'] = $arProject['INFO']['NAME'];
                        $arTemp['ID'] = $arProject['INFO']['ID'];
                        $arTemp['ENTITY_TYPE'] = "SG";

                        $arProjects[] = $arTemp;
                    }
                }
                ?>

                <div style="display: flex; align-items: center;" data-compid="<?= $newCompId; ?>">
                    <span class="projects-title"><?= Loc::getMessage('PROJECTS'); ?></span>
                    <div class="select-project">
                        <?
                        $APPLICATION->IncludeComponent(
                            'bitrix:tasks.widget.member.selector',
                            '',
                            array(
                                'TEMPLATE_CONTROLLER_ID' => $arCompetenty['ID'].'-project'.$arCompetenty['ID'],
                                'MAX' => 0,
                                'MAX_WIDTH' => 786,
                                'TYPES' => array('PROJECT'),
                                'INPUT_PREFIX' => 'comp['.$arCompetenty['ID'].'][SE_PROJECT1][ID]',
                                'ATTRIBUTE_PASS' => array(
                                    'ID',
                                ),
                                'DATA' => $arProjects,
                                'SOLE_INPUT_IF_MAX_1' => 'Y',
                                'PATH_TO_GROUP' => $arParams['PATH_TO_GROUP'],
                            ),
                            false,
                            array("HIDE_ICONS" => "Y", "ACTIVE_COMPONENT" => "Y")
                        );


                        $arProjects = [];
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

<? endif; ?>
<? if ($view=='detail'):?>
    <div class="ipr-action">
        <div class="ipr-action-header">
            <div class="ipr-action-header-title">
                <?= Loc::getMessage('SPECIAL_PROJECTS'); ?>
            </div>
            <div compId="<?= $compId?>" prompt-type="prompt-tasks-and-projects" class="ipr-icon-mini icon-mini-prompt" id="icon-prompt-tasks-and-projects-<?= $compId?>"></div>
            <div class="show-prompt fadeOut" id="prompt-tasks-and-projects"><?= $arTypeInfo['PROPERTY_PROMPT_VALUE']; ?></div>
            <div class="ipr-action-header-promo">
                <?= $arTypeInfo['PROPERTY_HEADER_PROMO_VALUE']; ?>
            </div>
        </div>

        <? if (!empty($arCompetenty['ACTIONS']['task']) && is_array($arCompetenty['ACTIONS']['task'])) { ?>
            <div class="ipr-action-content">
                <? foreach ($arCompetenty['ACTIONS']['task'] as $arTask) {
                    $actionStatus = getElementStatus($arTask['INFO']['DEADLINE']['FULL_DATE'], $arTask['INFO']['CLOSED_DATE']['FULL_DATE']);

                    if (!empty($arTask['INFO']['DEADLINE']['FULL_DATE']) && substr_count($arTask['INFO']['DEADLINE']['FULL_DATE'], ':') > 1) {
                        $arTask['INFO']['DEADLINE']['FULL_DATE'] = mb_substr($arTask['INFO']['DEADLINE']['FULL_DATE'], 0, mb_strrpos($arTask['INFO']['DEADLINE']['FULL_DATE'], ':'));
                    }
                    ?>
                    <div class="ipr-action-element <?=getElementStatus($arTask['INFO']['DEADLINE']['FULL_DATE'], $arTask['INFO']['CLOSED_DATE']['FULL_DATE'])?>"
                        <?=$arTask["NOT_MARKED"] == "Y" ? "data-not-marked" : ""?>
                        <?=$arTask["OVERDUE"] == "Y" ? "data-overdue" : ""?>
                        <?=$arTask["ON_WEEK"] == "Y" ? "data-on-week" : ""?>
                        <?=$arTask["NEXT_FOUR_WEEKS"] == "Y" ? "data-next-four-weeks" : ""?>
                        <?=$arTask["WITHOUT_DATE_TO"] == "Y" ? "data-without-date-to" : ""?>
                    >
                        <div class="ipr-action-element-title">
                            <? if ($actionStatus == 'completed') { ?>
                                <span class="ipr-icon-mini ipr-icon-min-completed"  data-rmaction_del_comp="<?= $newCompId; ?>" data-rmaction_del="<?= $arTask['ID']; ?>"></span>
                            <? } ?>
                            <span class="ipr-action-element-title-name"><?= Loc::getMessage('TASK'); ?>:</span>
                            <a target="_blank" href="/company/personal/user/<?= $userIpr; ?>/tasks/task/view/<?= $arTask['INFO']['ID']; ?>/"><?= $arTask['INFO']['TITLE']; ?></a>
                        </div>
                        <div class="ipr-action-element-check ipr-action-element-check-task<? if (empty($arTask['INFO']['DEADLINE']['FULL_DATE'])) echo ' ipr-action-no-date'; ?>">
                            <div class="ipr-action-element-check-date">
                                <span style="vertical-align: text-top;" class="ipr-icon-mini icon-mini-date-check"></span>
                                <p class="ipr-action-element-check-text" title="<? !empty($arTask['INFO']['DEADLINE']['FULL_DATE']) ? Loc::getMessage('DEADLINE') : Loc::getMessage('DEADLINE_NO'); ?>">
                                    <? echo (!empty($arTask['INFO']['DEADLINE']['FULL_DATE']) ? Loc::getMessage('DEADLINE_CUT').": <br><span class='action-label-date view'>".$arTask['INFO']['DEADLINE']['FULL_DATE']."</span>" : Loc::getMessage('DEADLINE_NO_CUT')); ?>
                                </p>
                            </div>
                            <div class="ipr-action-element-check-completed">
                                <p class="action-status-detailed">
                                    <? if (!empty($arTask['INFO']['CLOSED_DATE']['FULL_DATE'])) {
                                        echo Loc::getMessage('TASK_CLOSED');
                                    } else {
                                        echo Loc::getMessage('TASK_NOT_CLOSED');
                                    }?>
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="ipr-action-element-note">
                        <? if (!empty($arTask["PREVIEW_TEXT"])) {?>
                            <span class="icon-note-line"></span>
                            <div class="icon-note-text"><?=Common::replaceAllLinksWithHtmlHref($arTask["PREVIEW_TEXT"])?></div>
                        <? } ?>
                    </div>
                <? } ?>
            </div>
        <? } ?>

        <? if (!empty($arCompetenty['ACTIONS']['project']) && is_array($arCompetenty['ACTIONS']['project'])) { ?>

            <div class="ipr-action-content">
                <div class="ipr-action-element">
                    <div class="ipr-action-element-title">
                        <span class="ipr-action-element-title-name"><?= Loc::getMessage('PROJECT'); ?>:</span>
                        <? foreach ($arCompetenty['ACTIONS']['project'] as $arProject) { ?>
                            <a style="margin-right: 10px;" target="_blank" href="/workgroups/group/<?= $arProject['INFO']['ID']; ?>/"><?= $arProject['INFO']['NAME']; ?>;</a>
                        <? } ?>
                    </div>
                </div>
                <div class="ipr-action-element-note">
                </div>
            </div>
        <? } ?>
    </div>
<? endif; ?>
