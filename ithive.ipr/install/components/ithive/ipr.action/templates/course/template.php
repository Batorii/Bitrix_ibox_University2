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
$userCanEdit = $arResult["USER_CAN_EDIT"];
$userCanEditUp = $arResult["USER_CAN_EDIT_UP"];
?>

<? if ($view == 'edit'):?>
    <div class="ipr-action">
        <div class="ipr-action-header">
            <div class="ipr-action-header-title">
                <?= Loc::getMessage('COURSES'); ?>
            </div>
            <div compId="<?= $compId?>" prompt-type="prompt-courses" class="ipr-icon-mini icon-mini-prompt" id="icon-prompt-courses-<?= $compId?>"></div>
            <div class="show-prompt fadeOut" id="prompt-courses"><?= $arTypeInfo['PROPERTY_PROMPT_VALUE']; ?></div>
            <div class="ipr-action-header-promo">
                <?= $arTypeInfo['PROPERTY_HEADER_PROMO_VALUE']; ?>
            </div>
        </div>

        <div class="ipr-action-content">

            <div id="comp-<?= $newCompId; ?>-courses-block">
                <? if (!empty($arCompetenty['ACTIONS']['course']) && is_array($arCompetenty['ACTIONS']['course'])) { ?>
                    <? foreach ($arCompetenty['ACTIONS']['course'] as $arAction) {
                        $actionStatus = getElementStatus($arAction['PROPERTIES']['DATE_TO']['VALUE'], $arAction['PROPERTIES']['DATE_CLOSED']['VALUE']);

                        if (!empty($arAction['PROPERTIES']['DATE_TO']['VALUE'])) {
                            $arAction['PROPERTIES']['DATE_TO']['VALUE'] = (new DateTime($arAction['PROPERTIES']['DATE_TO']['VALUE']))->format('d.m.Y');
                        }

                        if (!empty($arAction['PROPERTIES']['DATE_CLOSED']['VALUE'])) {
                            $arAction['PROPERTIES']['DATE_CLOSED']['VALUE'] = (new DateTime($arAction['PROPERTIES']['DATE_CLOSED']['VALUE']))->format('d.m.Y');
                        }

                        //???????? Id ?????? ?? ???
                        $actionTestId = array();
                        if (isset($arCompetenty['ACTIONS']['test'])) {
                            foreach ($arCompetenty['ACTIONS']['test'] as $actionTest) {
                                if (!empty($actionTest['PROPERTIES']['DATE_TO']['VALUE'])) {
                                    $actionTest['PROPERTIES']['DATE_TO']['VALUE'] = (new DateTime($actionTest['PROPERTIES']['DATE_TO']['VALUE']))->format('d.m.Y');
                                }
                                $actionTestId[$actionTest['PROPERTIES']['ACT_ID']['VALUE']]["DATE_TO"] = $actionTest['PROPERTIES']['DATE_TO']['VALUE'];
                                $actionTestId[$actionTest['PROPERTIES']['ACT_ID']['VALUE']]["ACTION_ID"] = $actionTest['ID'];
                            }
                        }
                        ?>
                        <div class="ipr-action-element-area"
                             id="comp-<?= $newCompId; ?>-course-<?= $arAction['ID']; ?>"
                            <?=$arAction["NOT_MARKED"] == "Y" ? "data-not-marked" : ""?>
                            <?=$arAction["OVERDUE"] == "Y" ? "data-overdue" : ""?>
                            <?=$arAction["ON_WEEK"] == "Y" ? "data-on-week" : ""?>
                            <?=$arAction["NEXT_FOUR_WEEKS"] == "Y" ? "data-next-four-weeks" : ""?>
                            <?=$arAction["WITHOUT_DATE_TO"] == "Y" ? "data-without-date-to" : ""?>
                        >
                            <div class="ipr-action-element <?= $actionStatus; ?>">
                                <div class="ipr-action-element-title">
                                    <? if (empty($actionStatus)) { ?>
                                        <? if (
                                            (($arParams['STATUS'] == "NEW" || $arParams['STATUS'] == "SOGL") && ($userCanEdit || $userCanEditUp)) ||
                                            (
                                                $arAction['PROPERTIES']['NEC']['VALUE_XML_ID'] != "Y" &&
                                                ($arParams['STATUS'] == "NEW" || $arParams['STATUS'] == "SOGL" || empty($arAction['PROPERTIES']['DATE_TO']['VALUE']))
                                            )
                                        ) { ?>
                                            <span class="ipr-icon-mini ipr-icon-min-del course-remove"  data-course_del_comp="<?= $newCompId; ?>" data-course_del="<?= $arAction['ID']; ?>"></span>
                                        <? } ?>
                                    <? } ?>
                                    <? if ($actionStatus == 'completed') { ?>
                                        <span class="ipr-icon-mini ipr-icon-min-completed"  data-course_del_comp="<?= $newCompId; ?>" data-course_del="<?= $arAction['ID']; ?>"></span>
                                    <? } ?>

                                    <span class="ipr-action-element-title-name"><?= Loc::getMessage("COURSE")?> </span>
                                    <a target="_blank" href="/university/learning/course.php?COURSE_ID=<?= $arAction['INFO']['ID']; ?>&INDEX=Y"><?= $arAction['INFO']['NAME']; ?></a>

                                    <? if ($arParams['STATUS'] == "NEW" || $arParams['STATUS'] == "SOGL" || empty($arAction['PROPERTIES']['DATE_TO']['VALUE'])) { ?>
                                        <input type="hidden" class="comp-<?= $newCompId; ?>-courses-selected" value="<?= $arAction['PROPERTIES']['ACT_ID']['VALUE']; ?>">
                                    <? } ?>
                                    <input type="hidden" name="comp[<?= $newCompId; ?>][courses][selected][<?= $arAction['PROPERTIES']['ACT_ID']['VALUE']; ?>]" value="<?= $arAction['ID']; ?>">
                                    <?php if ($arResult['COURSE_COUNT_TESTS_TOTAL'][$arAction['INFO']['ID']]) {
                                        $selectedTests = 0;
                                        foreach ($arCompetenty['ACTIONS']['test'] as $test) {
                                            if ($test['INFO']['COURSE_ID'] === $arAction['INFO']['ID']) {
                                                $selectedTests++;
                                            }
                                        }
                                        ?>
                                        <span class="ipr-tests-count">
                            <?=Loc::getMessage('TESTS_COUNTER')?>
                            <span class="ipr-tests-count-result" courseid="<?=$arAction['INFO']['COURSE_ID']?>"><?=$selectedTests?></span>/<?=$arResult['COURSE_COUNT_TESTS_TOTAL'][$arAction['INFO']['ID']]?>
                        </span>
                                    <?php } else { ?>
                                        <span class="ipr-tests-count">
                            <?=Loc::getMessage('NO_TESTS')?>
                        </span>
                                    <?php } ?>
                                </div>
                                <div class="ipr-action-element-check ipr-action-element-check-course<? if (empty($arAction['PROPERTIES']['DATE_TO']['VALUE'])) echo ' ipr-action-no-date'; ?>">
                                    <div class="ipr-action-element-check-date">
                                        <span style="vertical-align: text-top;" class="ipr-icon-mini icon-mini-date-check"></span>
                                        <? if (!empty($arAction['PROPERTIES']['DATE_TO']['VALUE'])) { ?>
                                            <?= Loc::getMessage('COURSE_TO'); ?>:&nbsp;<br>
                                        <? } ?>
                                        <label class="action-label-date<? if (!empty($arAction['PROPERTIES']['DATE_TO']['VALUE']) && $arParams['STATUS'] == "WORK") echo ' view'; ?>">
                                            <? if ($arParams['STATUS'] == "NEW" ||
                                                $arParams['STATUS'] == "SOGL" ||
                                                empty($arAction['PROPERTIES']['DATE_TO']['VALUE']) ||
                                                ($arParams['STATUS'] == "WORK" && $userCanEdit)
                                            ) {
                                                if (empty($arAction['PROPERTIES']['DATE_TO']['VALUE'])) { ?>
                                                    <div><?= Loc::getMessage("CHOOSE_EVENT_DATE"); ?></div>
                                                <? } else { ?>
                                                    <div><?= $arAction['PROPERTIES']['DATE_TO']['VALUE']; ?></div>
                                                <? } ?>
                                            <? } else { ?>
                                                <div><?= $arAction['PROPERTIES']['DATE_TO']['VALUE']; ?></div>
                                            <? } ?>
                                            <input class="choose-date" type="text"
                                                <? if ($arParams['STATUS'] == "NEW" || $arParams['STATUS'] == "SOGL" || empty($arAction['PROPERTIES']['DATE_TO']['VALUE'])) { ?>
                                                    <? if (empty($arAction['PROPERTIES']['DATE_TO']['VALUE'])) { ?>
                                                        onclick="BX.calendar({node: this.parentElement, field: this, callback_after: date => {BX.IPR.chooseDate(this)}, bTime: false, bHideTime: false});"
                                                    <? }
                                                } ?>
                                                <? if (!empty($arAction['PROPERTIES']['DATE_TO']['VALUE']) && $arParams['STATUS'] != "WORK" && $arParams['STATUS'] != "FINISHED") { ?>
                                                    onclick="BX.calendar({node: this.parentElement, field: this, callback_after: date => {BX.IPR.chooseDate(this)}, bTime: false, bHideTime: false, currentTime: '<?= $arAction['PROPERTIES']['DATE_TO']['VALUE']; ?>'});"
                                                <? } ?>
                                                   name="comp[<?= $newCompId; ?>][course][<?= !empty($arAction['PROPERTIES']['DATE_TO']['VALUE']) ? $arAction['ID'] : 'n0' ?>]" value="<?= $arAction['PROPERTIES']['DATE_TO']['VALUE']; ?>" hidden>
                                        </label>
                                    </div>
                                    <div class="ipr-action-element-check-completed<?= empty($arAction['PROPERTIES']['DATE_TO']['VALUE']) ? ' keep' : ''; ?>">
                                        <label class="action-label">
                                            <input
                                                <?=$arResult['COURSE_HAVE_TEST_LIST'][$arAction['PROPERTIES']['ACT_ID']['VALUE']] ? 'disabled' : ''?>
                                                    action-date-to="<?= $arAction['PROPERTIES']['DATE_TO']['VALUE']; ?>"
                                                    style="margin-left: 20px;"
                                                    type="checkbox"<?= (!empty($arAction['PROPERTIES']['DATE_CLOSED']['VALUE']) ? ' checked' : '' ); ?>
                                                    class="action-done"
                                                    data-id="<?= $arAction['ID']; ?>"
                                            >
                                            <span></span>
                                        </label>
                                        <p class="action-status-detailed"><?= Loc::getMessage("COMPLETED"); ?>
                                            <? if (getElementStatus($arAction['PROPERTIES']['DATE_TO']['VALUE'], $arAction['PROPERTIES']['DATE_CLOSED']['VALUE']) == 'completed') echo "<br><span class='marked-text'>" . $arAction['PROPERTIES']['DATE_CLOSED']['VALUE'] . "</span>"; ?>
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="ipr-action-element-note">
                                <? if (!empty($arAction["~PREVIEW_TEXT"])) {?>
                                    <span class="icon-note-line"></span>
                                    <textarea readonly placeholder="<?= Loc::getMessage("NOTATION")?>" class="textarea-note textarea-note-show-text form-control" rows="2" name="comp[<?= $newCompId; ?>][courses][COMMENT][<?= $arAction['ID']; ?>]"><?
                                        echo ($arAction["~PREVIEW_TEXT"]) ?: ""
                                        ?></textarea>
                                    <a style="display: none;" class="add-note"><?= Loc::getMessage('ADD_NOTE'); ?></a>
                                    <a class="edit-note"><?= Loc::getMessage('EDIT_NOTE'); ?></a>
                                    <button style="display: none; margin-top: 10px" type="button" class="save-note ui-btn ui-btn-primary"><?= Loc::getMessage('SAVE_NOTE'); ?></button>

                                <? } else { ?>

                                    <span class="icon-note-line"></span>
                                    <textarea style="display: none;" placeholder="<?= Loc::getMessage("NOTATION")?>" class="textarea-note form-control" rows="2" name="comp[<?= $newCompId; ?>][courses][COMMENT][<?= $arAction['ID']; ?>]"><?
                                        echo ($arAction["~PREVIEW_TEXT"]) ?: ""
                                        ?></textarea>
                                    <a class="add-note"><?= Loc::getMessage('ADD_NOTE'); ?></a>
                                    <a style="display: none;" class="edit-note"><?= Loc::getMessage('EDIT_NOTE'); ?></a>
                                    <button style="display: none; margin-top: 10px" type="button" class="save-note ui-btn ui-btn-primary"><?= Loc::getMessage('SAVE_NOTE'); ?></button>
                                <? } ?>
                            </div>


                            <div class="ipr-action-subelement-area">
                                <?
                                $res = CTest::GetList(
                                    Array(),
                                    Array("ACTIVE" => "Y", "COURSE_ID" => $arAction['INFO']['COURSE_ID'])
                                );
                                while ($arTest = $res->GetNext()) {
                                    ?>
                                    <div class="ipr-action-subelement<? if (!empty($actionTestId[$arTest["ID"]]['DATE_TO'])) echo ' ipr-action-subelement-test'; ?>">
                                        <div style="display: flex; align-items: center;">
                                            <div class="ipr-action-element-title">
                                                <input <?=array_key_exists($arTest['ID'], $actionTestId) !== false ? "checked " . 'value="Y"' : 'value=""';?>
                                                        type="checkbox"
                                                        class="add-test-to-course"
                                                        style="margin-top: 0px"
                                                        name="comp[<?= $newCompId; ?>][tests][selected][<?= $arTest['ID']; ?>]"
                                                        onchange= "BX.IPR.rewriteTestsCounter(<?=$arAction['INFO']['COURSE_ID']?>, this)"
                                                />
                                                <span class="ipr-action-element-title-name"><?= $arTest['NAME']; ?>
                                            </div>
                                            <div style="margin-right: auto; margin-left: unset;" class="ipr-action-element-check ipr-action-element-check-test<? if (empty($arAction['PROPERTIES']['DATE_TO']['VALUE'])) echo ' ipr-action-no-date'; ?>">
                                                <div class="ipr-action-element-check-date">
                                                    <span style="vertical-align: text-top;" class="ipr-icon-mini icon-mini-date-check"></span>
                                                    <? if (!empty($actionTestId[$arTest["ID"]]['DATE_TO'])) { ?>
                                                        <?= Loc::getMessage('COURSE_TO'); ?>:&nbsp;<br>
                                                    <? } ?>
                                                    <label class="action-label-date<? if (!empty($actionTestId[$arTest["ID"]]['DATE_TO'])) echo ' view'; ?>">
                                                        <? if ($arParams['STATUS'] == "NEW" ||
                                                            $arParams['STATUS'] == "SOGL" ||
                                                            empty($actionTestId[$arTest["ID"]]['DATE_TO']) ||
                                                            ($arParams['STATUS'] == "WORK" && $userCanEdit)
                                                        ) {
                                                            if (empty($actionTestId[$arTest["ID"]]['DATE_TO'])) { ?>
                                                                <div><?= Loc::getMessage("CHOOSE_EVENT_DATE"); ?></div>
                                                            <? } else { ?>
                                                                <div><?= $actionTestId[$arTest["ID"]]['DATE_TO']; ?></div>
                                                            <? } ?>
                                                        <? } else { ?>
                                                            <div><?= $actionTestId[$arTest["ID"]]['DATE_TO']; ?></div>
                                                        <? } ?>
                                                        <input class="choose-date" type="text" <? if (isset($arParams["CAN_EDIT_ACTION_DEADLINE_DATE"]) && $arParams["CAN_EDIT_ACTION_DEADLINE_DATE"] === "Y") { ?>onclick="BX.calendar({node: this.parentElement, field: this, callback_after: date => {BX.IPR.chooseDate(this)}, bTime: false, bHideTime: false, currentTime: '<?= $actionTestId[$arTest["ID"]]['DATE_TO'];?>'});"<? } ?> name="comp[<?=$newCompId;?>][test][<?=$arTest['ID'];?>]" value="<?=$actionTestId[$arTest["ID"]]['DATE_TO'];?>" hidden>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>

                                        <?
                                        $dateStartAttemptFrom = new DateTime();
                                        $dateStartAttemptFrom->modify('-6 month');
                                        $dateStartAttemptFrom = $dateStartAttemptFrom->format('d.m.Y H:i:s');

                                        $resTestAttempts = CTestAttempt::GetList(
                                            Array("ID" => "DESC"),
                                            Array("TEST_ID" => $arTest['ID'], "STUDENT_ID" => $userIpr, ">DATE_START" => $dateStartAttemptFrom)
                                        );
                                        if ($resTestAttempts->SelectedRowsCount() > 0) {

                                            $arStatus = array(
                                                "Y" => GetMessage('LEARNING_YES'),
                                                "N" => GetMessage('LEARNING_NO'),
                                            ); ?>

                                            <div class="test-statistic">
                                                <table>
                                                    <tr>
                                                        <th><?= Loc::getMessage('TEST_COMLETED')?></th>
                                                        <th><?= Loc::getMessage('TEST_DATE')?></th>
                                                        <th><?= Loc::getMessage('TEST_TIME')?></th>
                                                        <th><?= Loc::getMessage('TEST_QUESTION')?></th>
                                                        <th><?= Loc::getMessage('TEST_POINTS')?></th>
                                                    </tr>
                                                    <?
                                                    while ($arTestAttempts = $resTestAttempts->GetNext()) { ?>
                                                        <tr>
                                                            <td><?= $arStatus[$arTestAttempts['COMPLETED']]; ?></td>
                                                            <td><?= $arTestAttempts['DATE_START']; ?></td>
                                                            <td>
                                                                <? if ($arTestAttempts['DATE_END'] <> ''): ?>
                                                                    <?= convertToTime(strtotime($arTestAttempts['DATE_END']) - strtotime($arTestAttempts['DATE_START'])); ?>
                                                                <? else: ?>
                                                                    <?= Loc::getMessage('ATTEMPT_NOT_FINISHED') ?>
                                                                <? endif; ?>
                                                            </td>
                                                            <td><?= $arTestAttempts['QUESTIONS']; ?></td>
                                                            <td><?= $arTestAttempts['SCORE'] . '/' . $arTestAttempts['MAX_SCORE']; ?></td>
                                                        </tr>
                                                    <? } ?>
                                                </table>
                                            </div>

                                        <? } ?>

                                    </div>
                                <? } ?>
                            </div>
                        </div>
                    <? } ?>
                <? } ?>
            </div>
            <div class="action-block-buttons">
                <button type="button" class="addcourse ui-btn ui-btn-primary"id="comp-<?= $newCompId; ?>-course-selector" data-element="<?= $newCompId; ?>" data-comp="<?= $compId; ?>"><?= $arTypeInfo['PROPERTY_BUTTON_TEXT_VALUE']; ?></button>
            </div>
        </div>
    </div>
<?endif; ?>
<? if ($view=='detail'):?>
    <div class="ipr-action">
        <div class="ipr-action-header">
            <div class="ipr-action-header-title">
                <?= Loc::getMessage('COURSES'); ?>
            </div>
            <div compId="<?= $compId?>" prompt-type="prompt-courses" class="ipr-icon-mini icon-mini-prompt" id="icon-prompt-courses-<?= $compId?>"></div>
            <div class="show-prompt fadeOut" id="prompt-courses"><?= $arTypeInfo['PROPERTY_PROMPT_VALUE']; ?></div>
            <div class="ipr-action-header-promo">
                <?= $arTypeInfo['PROPERTY_HEADER_PROMO_VALUE']; ?>
            </div>
        </div>

        <div class="ipr-action-content">
            <? foreach ($arCompetenty['ACTIONS']['course'] as $arAction) {
                $actionStatus = getElementStatus($arAction['PROPERTIES']['DATE_TO']['VALUE'], $arAction['PROPERTIES']['DATE_CLOSED']['VALUE']);

                if (!empty($arAction['PROPERTIES']['DATE_TO']['VALUE'])) {
                    $arAction['PROPERTIES']['DATE_TO']['VALUE'] = (new DateTime($arAction['PROPERTIES']['DATE_TO']['VALUE']))->format('d.m.Y');
                }

                if (!empty($arAction['PROPERTIES']['DATE_CLOSED']['VALUE'])) {
                    $arAction['PROPERTIES']['DATE_CLOSED']['VALUE'] = (new DateTime($arAction['PROPERTIES']['DATE_CLOSED']['VALUE']))->format('d.m.Y');
                }

                //???????? Id ?????? ?? ???
                $actionTestId = [];
                $actionId = [];
                if (isset($arCompetenty['ACTIONS']['test'])) {
                    foreach ($arCompetenty['ACTIONS']['test'] as $key => $actionTest) {
                        if (!empty($actionTest['PROPERTIES']['DATE_TO']['VALUE'])) {
                            $actionTest['PROPERTIES']['DATE_TO']['VALUE'] = (new DateTime($actionTest['PROPERTIES']['DATE_TO']['VALUE']))->format('d.m.Y');
                        }
                        $actionTestId[$actionTest['PROPERTIES']['ACT_ID']['VALUE']] = $actionTest['PROPERTIES']['DATE_TO']['VALUE'];
                        $actionId[$actionTest['PROPERTIES']['ACT_ID']['VALUE']] = $actionTest["ID"];
                    }
                }
                ?>
                <div class="ipr-action-element <?=getElementStatus($arAction['PROPERTIES']['DATE_TO']['VALUE'], $arAction['PROPERTIES']['DATE_CLOSED']['VALUE'])?>"
                    <?=$arAction["NOT_MARKED"] == "Y" ? "data-not-marked" : ""?>
                    <?=$arAction["OVERDUE"] == "Y" ? "data-overdue" : ""?>
                    <?=$arAction["ON_WEEK"] == "Y" ? "data-on-week" : ""?>
                    <?=$arAction["NEXT_FOUR_WEEKS"] == "Y" ? "data-next-four-weeks" : ""?>
                    <?=$arAction["WITHOUT_DATE_TO"] == "Y" ? "data-without-date-to" : ""?>
                >
                    <div class="ipr-action-element-title">
                        <? if ($actionStatus == 'completed') { ?>
                            <span class="ipr-icon-mini ipr-icon-min-completed"  data-course_del_comp="<?= $newCompId; ?>" data-course_del="<?= $arAction['ID']; ?>"></span>
                        <? } ?>
                        <span class="ipr-action-element-title-name"><?= Loc::getMessage("COURSE")?></span>
                        <a target="_blank" href="/university/learning/course.php?COURSE_ID=<?= $arAction['INFO']['ID']; ?>&INDEX=Y"><?= $arAction['INFO']['NAME']; ?></a>
                        <?php if ($arResult['COURSE_COUNT_TESTS_TOTAL'][$arAction['INFO']['ID']]) {
                            $selectedTests = 0;
                            foreach ($arCompetenty['ACTIONS']['test'] as $test) {
                                if ($test['INFO']['COURSE_ID'] === $arAction['INFO']['ID']) {
                                    $selectedTests++;
                                }
                            }
                            ?>
                            <span class="ipr-tests-count">
                            <?=Loc::getMessage('TESTS_COUNTER')?>
                            <span class="ipr-tests-count-result"><?=$selectedTests?></span>/<?=$arResult['COURSE_COUNT_TESTS_TOTAL'][$arAction['INFO']['ID']]?>
                        </span>
                        <?php } else { ?>
                            <span class="ipr-tests-count">
                            <?=Loc::getMessage('NO_TESTS')?>
                        </span>
                        <?php } ?>
                    </div>
                    <div class="ipr-action-element-check ipr-action-element-check-course<? if (empty($arAction['PROPERTIES']['DATE_TO']['VALUE'])) echo ' ipr-action-no-date'; ?>">
                        <div class="ipr-action-element-check-date">
                            <span style="vertical-align: text-top;" class="ipr-icon-mini icon-mini-date-check"></span>
                            <?= Loc::getMessage('COURSE_TO'); ?>:&nbsp;
                            <label class="action-label-date <?=isset($arParams["CAN_EDIT_ACTION_DEADLINE_DATE"]) && $arParams["CAN_EDIT_ACTION_DEADLINE_DATE"] === "Y" ? "pointer" : ""?> <?=!empty($arAction['PROPERTIES']['DATE_TO']['VALUE']) ? ' view' : ''; ?>">
                                <div>
                                    <?php
                                    if (!empty($arAction['PROPERTIES']['DATE_TO']['VALUE'])) {
                                        echo $arAction['PROPERTIES']['DATE_TO']['VALUE'];
                                    } else {
                                        echo Loc::getMessage("CHOOSE_EVENT_DATE");
                                    }
                                    ?>
                                </div>
                                <input class="choose-date"
                                       type="text"
                                       name="comp[<?= $newCompId; ?>][course][<?=$arAction['ID']?>]"
                                       data-action-id="<?=$arAction['ID']?>"
                                       value="<?= $arAction['PROPERTIES']['DATE_TO']['VALUE']; ?>"
                                       hidden
                                    <?php
                                    if (isset($arParams["CAN_EDIT_ACTION_DEADLINE_DATE"]) && $arParams["CAN_EDIT_ACTION_DEADLINE_DATE"] === "Y") { ?>
                                        onclick="BX.IPR.Detail.editCourseDate(this, '<?=$arAction['PROPERTIES']['DATE_TO']['VALUE']; ?>')"
                                    <? } ?>
                                />
                            </label>
                        </div>

                        <div class="ipr-action-element-check-completed<?= empty($arAction['PROPERTIES']['DATE_TO']['VALUE']) ? ' keep' : ''; ?>">
                            <label class="action-label">
                                <input
                                    <?=$arResult['COURSE_HAVE_TEST_LIST'][$arAction['PROPERTIES']['ACT_ID']['VALUE']] ? 'disabled' : ''?>
                                        action-date-to="<?= $arAction['PROPERTIES']['DATE_TO']['VALUE']; ?>"
                                        style="margin-left: 20px;"
                                        type="checkbox"<?= (!empty($arAction['PROPERTIES']['DATE_CLOSED']['VALUE']) ? ' checked' : '' ); ?>
                                        class="action-done"
                                        data-id="<?= $arAction['ID']; ?>"
                                >
                                <span></span>
                            </label>
                            <p class="action-status-detailed"><?= Loc::getMessage("COMPLETED")?>
                                <? if (getElementStatus($arAction['PROPERTIES']['DATE_TO']['VALUE'], $arAction['PROPERTIES']['DATE_CLOSED']['VALUE']) == 'completed') echo "<br><span class='marked-text'>" . $arAction['PROPERTIES']['DATE_CLOSED']['VALUE'] . "</span>"; ?>
                            </p>
                        </div>
                    </div>
                </div>
                <div class="ipr-action-element-note">
                    <? if (!empty($arAction["~PREVIEW_TEXT"])) {?>
                        <span class="icon-note-line"></span>
                        <div class="icon-note-text"><?=Common::replaceAllLinksWithHtmlHref($arAction["~PREVIEW_TEXT"])?></div>
                    <? } ?>
                </div>

                <div class="ipr-action-subelement-area">

                    <?
                    $res = CTest::GetList(
                        Array(),
                        Array("ACTIVE" => "Y", "COURSE_ID" => $arAction['INFO']['COURSE_ID'])
                    );

                    while ($arTest = $res->GetNext()) {
                        if (array_key_exists($arTest['ID'], $actionTestId) !== false){
                            $arTestAction = $arCompetenty['ACTIONS']['test'][$actionId[$arTest['ID']]];

                            $testStatus = getElementStatus($arTestAction['PROPERTIES']['DATE_TO']['VALUE'], $arTestAction['PROPERTIES']['DATE_CLOSED']['VALUE']);
                            ?>

                            <div
                                class="ipr-action-subelement <?=$testStatus;?>"
                                <?=$arTestAction["NOT_MARKED"] == "Y" ? "data-not-marked" : ""?>
                                <?=$arTestAction["OVERDUE"] == "Y" ? "data-overdue" : ""?>
                                <?=$arTestAction["ON_WEEK"] == "Y" ? "data-on-week" : ""?>
                                <?=$arTestAction["NEXT_FOUR_WEEKS"] == "Y" ? "data-next-four-weeks" : ""?>
                                <?=$arTestAction["WITHOUT_DATE_TO"] == "Y" ? "data-without-date-to" : ""?>
                            >
                                <div style="display: flex; align-items: center;">
                                    <div class="ipr-action-element-title">
                                        <span class="ipr-action-element-title-name"><?= $arTest['NAME']; ?></span>
                                    </div>
                                    <div class="ipr-action-element-check" style="margin-right: auto; margin-left: unset;">
                                        <div class="ipr-action-element-check-date">
                                            <span style="vertical-align: text-top;" class="ipr-icon-mini icon-mini-date-check"></span>
                                            <?= Loc::getMessage("COURSE_TO")?>:&nbsp
                                            <label class="action-label-date <?=isset($arParams["CAN_EDIT_ACTION_DEADLINE_DATE"]) && $arParams["CAN_EDIT_ACTION_DEADLINE_DATE"] === "Y" ? "pointer" : ""?> <?=!empty($actionTestId[$arTest['ID']]) ? ' view' : ''; ?>">
                                                <div>
                                                    <?php
                                                    if (!empty($actionTestId[$arTest['ID']])) {
                                                        echo $actionTestId[$arTest['ID']];
                                                    } else {
                                                        echo Loc::getMessage("CHOOSE_EVENT_DATE");
                                                    }
                                                    ?>
                                                </div>
                                                <input class="choose-date"
                                                       type="text"
                                                       data-action-id="<?=$arCompetenty['ACTIONS']['test'][$actionId[$arTest['ID']]]["ID"]?>"
                                                       value="<?= $actionTestId[$arTest['ID']]; ?>"
                                                       hidden
                                                    <?php
                                                    if (isset($arParams["CAN_EDIT_ACTION_DEADLINE_DATE"]) && $arParams["CAN_EDIT_ACTION_DEADLINE_DATE"] === "Y") { ?>
                                                        onclick="BX.calendar({node: this.parentElement, field: this, callback_after: () => {BX.IPR.Detail.editActionDate(this, 'test')}, bTime: false, bHideTime: false, currentTime: '<?= $actionTestId[$arTest['ID']]; ?>'});"
                                                    <? } ?>
                                                />
                                            </label>
                                        </div>
                                        <div class="ipr-action-element-check-completed">
                                            <label class="action-label">
                                                <input
                                                    class="action-done"
                                                    type="checkbox"
                                                    disabled=""
                                                    <?=$testStatus == 'completed' ? 'checked' : ''?>
                                                    style="margin-left: 20px;"
                                                >
                                                <span></span>
                                            </label>
                                            <p class="action-status-detailed"><?=Loc::getMessage('IA_COMPLETED')?></p>
                                        </div>
                                    </div>
                                </div>

                                <?
                                $dateStartAttemptFrom = new DateTime();
                                $dateStartAttemptFrom->modify('-6 month');
                                $dateStartAttemptFrom = $dateStartAttemptFrom->format('d.m.Y H:i:s');

                                $resTestAttempts = CTestAttempt::GetList(
                                    Array("ID" => "DESC"),
                                    Array("TEST_ID" => $arTest['ID'], "STUDENT_ID" => $userIpr, ">DATE_START" => $dateStartAttemptFrom)
                                );

                                if ($resTestAttempts->SelectedRowsCount() > 0){

                                    $arStatus = Array(
                                        "Y" => Loc::getMessage('LEARNING_YES'),
                                        "N" => Loc::getMessage('LEARNING_NO'),
                                    ); ?>

                                    <div class="test-statistic">
                                        <table>
                                            <tr>
                                                <th><?= Loc::getMessage('TEST_COMLETED')?></th>
                                                <th><?= Loc::getMessage('TEST_DATE')?></th>
                                                <th><?= Loc::getMessage('TEST_TIME')?></th>
                                                <th><?= Loc::getMessage('TEST_QUESTION')?></th>
                                                <th><?= Loc::getMessage('TEST_POINTS')?></th>
                                            </tr>
                                            <?
                                            while ($arTestAttempts = $resTestAttempts->GetNext()) { ?>
                                                <tr>
                                                    <td><?= $arStatus[$arTestAttempts['COMPLETED']]; ?></td>
                                                    <td><?= $arTestAttempts['DATE_START']; ?></td>
                                                    <td>
                                                        <? if ($arTestAttempts['DATE_END'] <> ''): ?>
                                                            <?= convertToTime(strtotime($arTestAttempts['DATE_END']) - strtotime($arTestAttempts['DATE_START'])); ?>
                                                        <? else: ?>
                                                            <?= Loc::getMessage('ATTEMPT_NOT_FINISHED') ?>
                                                        <? endif; ?>
                                                    </td>
                                                    <td><?= $arTestAttempts['QUESTIONS']; ?></td>
                                                    <td><?= $arTestAttempts['SCORE'] . '/' . $arTestAttempts['MAX_SCORE']; ?></td>
                                                </tr>
                                            <? } ?>
                                        </table>
                                    </div>
                                <? } ?>
                            </div>
                        <? } ?>
                    <? } ?>
                </div>
            <? } ?>
        </div>
    </div>
<?endif; ?>