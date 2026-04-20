<? if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Config\Option;

\Bitrix\Main\UI\Extension::load(["ui.buttons", "ui.hint"]);
CJSCore::Init(['popup']);
global $APPLICATION;
?>
<div class="programs-info" id="programs-info">
    <div class="programs-info-title"><?=Loc::getMessage("PROGRAM_INFO_TITLE")?></div>

    <div class="programs-info-content">
        <div class="programs-list" <?=$arParams["SHOW_LAUNCH_PROGRAMS"] === "N" ? "style='width:100%;'" : '';?>>
            <?php if (empty($arResult["USER_PROGRAMS"])) {?>
                <div class="active-program-statistic">
                   <?
                   echo str_replace(
                           ["#COUNT_ACTIVE_PROGRAMS#", "#MAX_ACTIVE_PROGRAM_COUNT#"],
                           [$arResult["COUNT_ACTIVE_PROGRAMS"], Option::get("ithive.ipr", "count_of_possible_programs")],
                           Loc::getMessage("PROGRAM_INFO_ACTIVE_PROGRAMS_STATISTIC")
                        );?>
                    <div class="active-program-statistic-icon" data-hint="<?=Loc::getMessage("PROGRAM_INFO_ACTIVE_PROGRAMS_STATISTIC_WARNING")?>"></div>
                </div>
            <?} else {
                foreach ($arResult["USER_PROGRAMS"] as $program) {?>
                    <div class="program-block">
                        <div class="program-header">
                            <a href="/company/personal/user/<?=$arParams['USER_ID']?>/ipr/show/<?=$program["ID"]?>/" class="program-name"><?=$program["NAME"]?></a>
                            <div class="program-status"><?=$program["PROPERTY_STATUS_VALUE"]?></div>
                        </div>
                        <div class="program-percents">
                            <div class="percent-line">
                                <div class="percent-progress" style="width: <?=$program["PERCENT_PROGRAM"]?>%;"></div>
                            </div>
                            <div class="percent-value"><?=$program["PERCENT_PROGRAM"]?>%</div>
                        </div>

                        <div class="program-detail-data">

                            <div class="program-competencies">
                                <?$APPLICATION->IncludeComponent(
                                    "ithive:personal.cabinet.program.info.competencies",
                                    "",
                                    [
                                        "PROGRAM_ID" => $program["ID"],
                                        "USER_ID" => $arParams['USER_ID']
                                    ]
                                );?>
                            </div>

                            <div class="finish-date">
                                <div class="finish-date-icon <?=$program["PROGRAM_OVERDUE"] == "Y" ? "overdue" : ""?>"></div>
                                <div class="finish-date-status <?=$program["PROGRAM_OVERDUE"] == "Y" ? "overdue" : ""?>">
                                    <? if($program["IS_FINISHED"]){
                                        echo Loc::getMessage("PROGRAM_INFO_STATUS_FINISHED");
                                    } else {
                                        echo Loc::getMessage("PROGRAM_INFO_STATUS_NOT_FINISHED");
                                    }?>
                                </div>
                                <div class="finish-date-value <?=$program["PROGRAM_OVERDUE"] == "Y" ? "overdue" : ""?>">
                                    <?=$program["PROPERTY_FINISH_DATE_VALUE"] . " " . Loc::getMessage("PROGRAM_INFO_SHORT_YEAR")?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php }
            }?>
        </div>

        <?if($arParams["HIDE_LAUNCH_PROGRAMS"] != "Y" && $arResult['WAYS_FOR_DEVELOPMENT']){?>
            <div class="program-start">
            <div class="launch-program">
                <div id="select-program"
                     class="ui-btn-split <?= $arResult["START_DISABLED"] == "Y" ? "ui-btn-disabled" : "ui-btn-success" ?>  ui-btn-round">
                    <button class="ui-btn-main"><?= Loc::getMessage("PROGRAM_INFO_BUTTON_LAUNCH") ?></button>
                    <button class="ui-btn-menu"></button>
                </div>
                <?if(!empty($arResult["USER_PROGRAMS"])) {?>
                     <div class="active-program-statistic">
                    <?=str_replace(
                        ["#COUNT_ACTIVE_PROGRAMS#", "#MAX_ACTIVE_PROGRAM_COUNT#"],
                        [$arResult["COUNT_ACTIVE_PROGRAMS"], Option::get("ithive.ipr", "count_of_possible_programs")],
                        Loc::getMessage("PROGRAM_INFO_ACTIVE_PROGRAMS_STATISTIC")
                    ) ?>
                    <div class="active-program-statistic-icon" data-hint="<?=Loc::getMessage("PROGRAM_INFO_ACTIVE_PROGRAMS_STATISTIC_WARNING")?>"></div>
                </div>
                <?}?>

            </div>
        </div>
        <?}?>
    </div>
</div>

<?php
if (empty($arResult["STARTED_PROGRAM"])){?>
    <script>
        BX.ready(function (){
            BX.Ithive.IPR.Program.Info.init({
                userId: <?=$arParams["USER_ID"]?>,
                waysForDevelopment: <?=CUtil::PhpToJSObject($arResult["WAYS_FOR_DEVELOPMENT"])?>,
                canStartNewProgram: <?= !($arResult["START_DISABLED"] === "Y") ? 'true' : 'false'?>
            });
        });
    </script>
<?php }?>