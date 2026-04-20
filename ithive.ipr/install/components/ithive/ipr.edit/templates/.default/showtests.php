<?
require_once($_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/prolog_before.php');
use \Bitrix\Main\Loader;
use \Bitrix\Main\Localization\Loc;
use Bitrix\Main\Config\Option;

Loc::loadMessages(__DIR__ . "/template.php");

Loader::includeModule("learning");
function convertToTime($countSeconds)
{

    $hours = floor($countSeconds / 3600);
    if ($hours < 10) $hours = '0' . $hours;

    $minutes = floor(($countSeconds - $hours * 3600) / 60);
    if ($minutes < 10) $minutes = '0' . $minutes;

    $seconds = $countSeconds - $hours * 3600 - $minutes * 60;
    if ($seconds < 10) $seconds = '0' . $seconds;

    $time = "$hours:$minutes:$seconds";

    return $time;
}

if (isset($_REQUEST['show_tests'])) {?>
    <div class="ipr-action-subelement-area">
        <?
        $res = \CTest::GetList(
            Array(),
            Array("ACTIVE" => "Y", "COURSE_ID" => $_REQUEST['course_id'])
        );
        while ($arTest = $res->GetNext()) {?>
            <div class="ipr-action-subelement">
                <div style="display: flex">
                    <div class="ipr-action-element-title">
                        <input type="checkbox" style="margin-top:0px;" class="add-test-to-course" name="comp[<?=$_REQUEST['comp_in_ipr'];?>][tests][selected][<?=$arTest['ID'];?>]">
                        <span class="ipr-action-element-title-name"><?=$arTest['NAME'];?>&nbsp;&nbsp;</span>
                    </div>
                    <div class="ipr-action-element-check ipr-action-element-check-test ipr-action-no-date">
                        <div class="ipr-action-element-check-date">
                             <span style="vertical-align: text-top;" class="ipr-icon-mini icon-mini-date-check"></span>
                            <label class="action-label-date">
                                <div><?= Loc::getMessage("CHOOSE_EVENT_DATE"); ?></div>
                                <input class="choose-date short-date" type="text" onclick="BX.calendar({node: this.parentElement, field: this, callback_after: date => {BX.IPR.chooseDate(this)}, bTime: false, bHideTime: false, currentTime: ''});" name="comp[<?=$_REQUEST['comp_in_ipr'];?>][test][<?=$arTest['ID'];?>]" value="" hidden>
                                <span></span>
                            </label>
                        </div>
                        <div class="ipr-action-element-check-completed keep">
                            <label class="action-label">
                                <input action-date-to="" type="checkbox" class="action-done">
                                <span></span>
                            </label>
                            <p class="action-status-detailed"><?= Loc::getMessage("COMPLETED")?></p>
                        </div>
                    </div>
                </div>

                <?
                $resTestAttempts = \CTestAttempt::GetList(
                    Array(),
                    Array("TEST_ID" => $arTest['ID'], "STUDENT_ID" => $_REQUEST['user_id'], "<DATE_START" => $_REQUEST['date_create'])
                );
                if ($resTestAttempts->SelectedRowsCount() > 0) {

                    $arStatus = array(
                        "Y" => GetMessage('LEARNING_YES'),
                        "N" => GetMessage('LEARNING_NO'),
                    );?>

                    <div class="test-statistic">
                        <table>
                            <tr>
                                <th><?=Loc::getMessage("COMPLETED")?></th>
                                <th><?=Loc::getMessage("DATE_COMPLETED")?></th>
                                <th><?=Loc::getMessage("ELAPSED_TIME")?></th>
                                <th><?=Loc::getMessage("QUESTIONS")?></th>
                                <th><?=Loc::getMessage("POINTS")?></th>
                            </tr>
                            <?
                            while ($arTestAttempts = $resTestAttempts->GetNext()){?>
                                <tr>
                                    <td><?=$arStatus[$arTestAttempts['COMPLETED']];?></td>
                                    <td><?=$arTestAttempts['DATE_START'];?></td>
                                    <td>
                                        <? if ($arTestAttempts['DATE_END'] <> ''): ?>
                                            <?= convertToTime(strtotime($arTestAttempts['DATE_END']) - strtotime($arTestAttempts['DATE_START'])); ?>
                                        <? else: ?>
                                            <?= Loc::getMessage('ATTEMPT_NOT_FINISHED') ?>
                                        <? endif; ?>
                                    </td>
                                    <td><?=$arTestAttempts['QUESTIONS'];?></td>
                                    <td><?=$arTestAttempts['SCORE'] . '/' . $arTestAttempts['MAX_SCORE'];?></td>
                                </tr>
                            <?}?>
                        </table>
                    </div>

                <?}?>

            </div>
        <?}?>
    </div>
<?}?>


<?require_once($_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/prolog_before.php');