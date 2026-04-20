<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();

use \Bitrix\Main\Config\Option,
    \Bitrix\Main\Loader,
    \Bitrix\Main\Localization\Loc,
    \Bitrix\Main\Page\Asset,
    \Bitrix\Main\Type,
    \Bitrix\Main\UI\Extension;

Loc::loadMessages(__FILE__);
Loader::includeModule("socialnetwork");
Loader::includeModule("ithive.ipr");
\CJSCore::Init(["sidepanel", "ui.fontawesome4", "ui.hint", "ui.icons"]);
\CUtil::InitJSCore(["popup", "tooltip", "date"]);
Extension::load(["ui.entity-selector", "ui.buttons"]);
Asset::getInstance()->addCss("/bitrix/assets/ithive.ipr/fontawesome6/css/all.css");

$APPLICATION->SetTitle(Loc::getMessage("IPR_COMPLETE_TITLE"));

$this->addExternalCss("/bitrix/js/intranet/intranet-common.css");
$this->addExternalCss("/bitrix/js/main/core/css/core_popup.css");
$this->addExternalCss("/bitrix/css/main/bootstrap.css");

$containerCLass = strtolower($arResult["STATUS"]);
$containerCLass .= $arResult["USER_SOTR"] ? "-sotr" : "-adm";
$today = (new Type\Date())->__toString();
$todayTime = (new Type\DateTime())->__toString();
$ajaxPath = $this->GetFolder() . "/ajax.php";
?>

<div class="ipr-complete <?= $containerCLass; ?>">
    <div class="ipr-complete-users">
        <div class="ipr-complete-sotr">
            <p class="ipr-complete-users-title"><?= Loc::getMessage("IPR_COMPLETE_USERS_TITLE_1"); ?></p>
            <div class="ui-icon ui-icon-common-user feed-user-avatar">
                <i <?if ($arResult["SOTRUDNIK"]["PERSONAL_PHOTO"]) echo "style='background: url(" . $arResult["SOTRUDNIK"]["PERSONAL_PHOTO"] . "); background-size: cover;'"; ?>></i>
            </div>
            <div class="feed-user-name-wrap">
                <?
                $sotrName = \CUser::FormatName(\CSite::GetNameFormat(), $arResult["SOTRUDNIK"], true, false);
                ?>
                <a href="/company/personal/user/<?= $arResult["SOTRUDNIK"]["ID"] ?>/" class="feed-workday-user-name"><?= $sotrName; ?></a>
                <?
                $userPositionName = isset($arResult["SOTRUDNIK"]["WORK_POSITION"]) ? $arResult["SOTRUDNIK"]["WORK_POSITION"] : "";
                ?>
                <p class="ipr-complete-position"><?= $userPositionName ?></p>
            </div>
        </div>
        <div class="ipr-complete-sotr">
            <p class="ipr-complete-users-title"><?= Loc::getMessage("IPR_COMPLETE_USERS_TITLE_2"); ?></p>
            <div class="ui-icon ui-icon-common-user feed-user-avatar">
                <i <?if ($arResult["MANAGER"]["PERSONAL_PHOTO"]) echo "style='background: url(" . $arResult["MANAGER"]["PERSONAL_PHOTO"] . "); background-size: cover;'"; ?>></i>
            </div>
            <div class="feed-user-name-wrap">
                <?
                $manName = \CUser::FormatName(\CSite::GetNameFormat(), $arResult["MANAGER"], true, false);
                ?>
                <a href="/company/personal/user/<?= $arResult["MANAGER"]["ID"] ?>/" class="feed-workday-user-name"><?= $manName; ?></a>
                <?php
                $userPositionName = isset($arResult["MANAGER"]["WORK_POSITION"]) ? $arResult["MANAGER"]["WORK_POSITION"] : "";
                ?>
                <p class="ipr-complete-position"><?= $userPositionName ?></p>
            </div>
        </div>
    </div>
    <?if ($arResult["USER_SOTR"] || (!$arResult["USER_SOTR"] && $arResult["STATUS"] === "WORK")) {?>
        <div class="ipr-complete-info">
            <p class="ipr-complete-info-title"><?= Loc::getMessage("IPR_COMPLETE_COMP"); ?></p>
            <table class="ipr-complete-info-table">
                <thead class="ipr-complete-info-thead">
                <tr class="ipr-complete-info-tr">
                    <th class="ipr-complete-info-th"><?= Loc::getMessage("IPR_COMPLETE_COMP_SUM"); ?></th>
                    <th class="ipr-complete-info-th"><?= Loc::getMessage("IPR_COMPLETE_COMP_RECEIVED"); ?></th>
                    <th class="ipr-complete-info-th"><?= Loc::getMessage("IPR_COMPLETE_COMP_RUK"); ?></th>
                    <th class="ipr-complete-info-th"><?= Loc::getMessage("IPR_COMPLETE_COMP_SOTR"); ?></th>
                </tr>
                </thead>
                <tbody class="ipr-complete-info-tbody">
                <tr class="ipr-complete-info-tr">
                    <td class="ipr-complete-info-td"><?= $arResult["COUNT_COMPETENCIES"]; ?></td>
                    <td class="ipr-complete-info-td ipr-complete-info-td-comp">
                        <?if ((int) count($arResult["COMPETENCIES_RECEIVED"]) > 0) {
                            $APPLICATION->IncludeComponent("ithive:ipr.competencies.view", "", [
                                "COMPETENCY_IDS" => $arResult["COMPETENCIES_RECEIVED"],
                            ]);
                        }?>
                    </td>
                    <td class="ipr-complete-info-td ipr-complete-info-td-comp">
                        <?if ((int) count($arResult["COMPETENCIES_RUK"]) > 0) {
                            $APPLICATION->IncludeComponent("ithive:ipr.competencies.view", "", [
                                "COMPETENCIES" => $arResult["COMPETENCIES_RUK"],
                            ]);
                        }?>
                    </td>
                    <td class="ipr-complete-info-td ipr-complete-info-td-comp">
                        <?if ((int) count($arResult["COMPETENCIES_SOTR"]) > 0) {
                            $APPLICATION->IncludeComponent("ithive:ipr.competencies.view", "", [
                                "COMPETENCIES" => $arResult["COMPETENCIES_SOTR"],
                            ]);
                        }?>
                    </td>
                </tr>
                </tbody>
            </table>
            <p class="ipr-complete-info-title"><?= Loc::getMessage("IPR_COMPLETE_ACT"); ?></p>
            <table class="ipr-complete-info-table">
                <thead class="ipr-complete-info-thead">
                <tr class="ipr-complete-info-tr">
                    <th class="ipr-complete-info-th"><?= Loc::getMessage("IPR_COMPLETE_ACT_ALL"); ?></th>
                    <th class="ipr-complete-info-th"><?= Loc::getMessage("IPR_COMPLETE_ACT_CLOSED"); ?></th>
                    <th class="ipr-complete-info-th"><?= Loc::getMessage("IPR_COMPLETE_ACT_OPEN"); ?></th>
                    <th class="ipr-complete-info-th"><?= Loc::getMessage("IPR_COMPLETE_ACT_OVERDUE"); ?></th>
                </tr>
                </thead>
                <tbody class="ipr-complete-info-tbody">
                <tr class="ipr-complete-info-tr">
                    <td class="ipr-complete-info-td"><?= $arResult["COUNT_ACT_ALL"]; ?></td>
                    <td class="ipr-complete-info-td"><?= $arResult["COUNT_ACT_CLOSED"]; ?></td>
                    <td class="ipr-complete-info-td"><?= $arResult["COUNT_ACT_OPEN"]; ?></td>
                    <td class="ipr-complete-info-td"><?= $arResult["COUNT_ACT_OVERDUE"]; ?></td>
                </tr>
                </tbody>
            </table>
        </div>
    <?}?>

    <div class="ipr-complete-block">
        <?
        $actInfo = Loc::getMessage("IPR_COMPLETE_INFO_14") . $arResult["COUNT_ACT_CLOSED"] . Loc::getMessage("IPR_COMPLETE_INFO_15") . $arResult["COUNT_ACT_ALL"];
        $compInfo = Loc::getMessage("IPR_COMPLETE_INFO_16") . count($arResult["COMPETENCIES_RECEIVED"]) . Loc::getMessage("IPR_COMPLETE_INFO_15") . $arResult["COUNT_COMPETENCIES"];
        $dateInfo = Loc::getMessage("IPR_COMPLETE_INFO_17") . $arResult["PROGRAM_FINISH_DATE"] . Loc::getMessage("IPR_COMPLETE_INFO_18") . $today;
        ?>
        <?if (!$arResult["USER_SOTR"] && $arResult["STATUS"] === "SOGL_RES") {
            $classAdd = ((int) $arResult["COUNT_ACT_CLOSED"] !== (int) $arResult["COUNT_ACT_ALL"] || (int) count($arResult["COMPETENCIES_RECEIVED"]) !== (int) $arResult["COUNT_COMPETENCIES"]) ? "yellow" : "green";
            ?>
            <div class="ipr-complete-additional ipr-complete-additional-<?= $classAdd; ?>">
                <div class="ipr-complete-additional-content">
                    <p class="ipr-complete-additional-text">
                        <?= $actInfo ?>.<br>
                        <?= $compInfo ?>.<br>
                        <?= $dateInfo ?>.
                    </p>
                </div>
            </div>
        <?}?>

        <?if (!empty($arResult["NEXT_PROGRAM"]["ID"]) || !empty($arResult["TARGET_FUNCTION"]) || !empty($arResult["TARGET_POSITION"])) {
            $classParent = ($arResult["USER_SOTR"]) ? "yellow" : "adm";

            $text1 = ($classParent === "adm") ? Loc::getMessage("IPR_COMPLETE_INFO_9") : Loc::getMessage("IPR_COMPLETE_INFO_1");
            $text2 = ($classParent === "adm") ? Loc::getMessage("IPR_COMPLETE_INFO_10") : Loc::getMessage("IPR_COMPLETE_INFO_2");
            $text3 = ($classParent === "adm") ? (Loc::getMessage("IPR_COMPLETE_INFO_3", ["#DELIMETR#"=>": ", "#NAME#"=>$arResult["NEXT_PROGRAM"]["NAME"]])) : (Loc::getMessage("IPR_COMPLETE_INFO_3", ["#DELIMETR#"=>" - ", "#NAME#"=>$arResult["NEXT_PROGRAM"]["NAME"]]) . ";");

            $text4 = Loc::getMessage("IPR_COMPLETE_INFO_4", ["#PERIOD#"=>$arResult["NEXT_PROGRAM"]["PERIOD"]]);
            if ($arResult["USER_SOTR"]) {
                $text4 .= ".";
            }

            $text5 = ($classParent === "adm") ? Loc::getMessage("IPR_COMPLETE_INFO_11") : Loc::getMessage("IPR_COMPLETE_INFO_5");

            $text6 = ($classParent === "adm") ? (Loc::getMessage("IPR_COMPLETE_INFO_12") . $arResult["TARGET_FUNCTION"]) : ("&laquo;" . $arResult["SOTRUDNIK"]["WORK_POSITION_TEXT"] . "&raquo;" . Loc::getMessage("IPR_COMPLETE_INFO_6") . "&laquo;" . $arResult["TARGET_FUNCTION"] . "&raquo;");
            $text6 .= ($arResult["USER_SOTR"] && !empty($arResult["TARGET_POSITION"]) && $arResult["SOTRUDNIK"]["UF_POSITION"]) ? ";" : ".";

            $text7 = ($classParent === "adm") ? (Loc::getMessage("IPR_COMPLETE_INFO_13") . $arResult["TARGET_POSITION"]) : ("&laquo;" . $arResult["SOTRUDNIK"]["WORK_POSITION"] . "&raquo;" . Loc::getMessage("IPR_COMPLETE_INFO_6") . "&laquo;" . $arResult["TARGET_POSITION"] . "&raquo;.");
            ?>
            <div class="ipr-complete-additional ipr-complete-additional-<?= $classParent; ?>">
                <div class="ipr-complete-additional-content">
                    <p class="ipr-complete-additional-text"><?= $text1; ?></p>
                    <ul class="ipr-complete-additional-list">
                        <?if (!empty($arResult["NEXT_PROGRAM"]["ID"])) {?>
                            <li class="ipr-complete-additional-list-item">
                                <?if ($arResult["USER_SOTR"]) {?>
                                    <?= $text2; ?>
                                <?} else {?>
                                    <label class="ipr-complete-additional-label" id="label_next_program">
                                        <input type="checkbox" name="next_program" checked>
                                        <span><?= $text2; ?></span>
                                    </label>
                                <?}?>
                                <ul class="ipr-complete-additional-list">
                                    <li class="ipr-complete-additional-list-item"><?= $text3; ?></li>
                                    <li class="ipr-complete-additional-list-item"><?= $text4; ?></li>
                                </ul>
                            </li>
                        <?}?>
                        <?if (!empty($arResult["TARGET_FUNCTION"]) || (!empty($arResult["TARGET_POSITION"]) && $arResult["SOTRUDNIK"]["UF_POSITION"])) {?>
                            <li class="ipr-complete-additional-list-item">
                                <?if ($arResult["USER_SOTR"]) {?>
                                    <?= $text5; ?>
                                <?} else {?>
                                    <label class="ipr-complete-additional-label" id="label_profile_settings">
                                        <input type="checkbox" name="profile_settings" checked>
                                        <span><?= $text5; ?></span>
                                    </label>
                                <?}?>
                                <ul class="ipr-complete-additional-list">
                                    <?if (!empty($arResult["TARGET_FUNCTION"])) {?>
                                        <li class="ipr-complete-additional-list-item">
                                            <?if ($arResult["USER_SOTR"]) {?>
                                                <?= $text6; ?>
                                            <?} else {?>
                                                <label class="ipr-complete-additional-label" id="label_work_position">
                                                    <input type="checkbox" name="work_position" checked>
                                                    <span><?= $text6; ?></span>
                                                </label>
                                            <?}?>
                                        </li>
                                    <?}?>
                                    <?if (!empty($arResult["TARGET_POSITION"]) && $arResult["SOTRUDNIK"]["UF_POSITION"]) {?>
                                        <li class="ipr-complete-additional-list-item">
                                            <?if ($arResult["USER_SOTR"]) {?>
                                                <?= $text7; ?>
                                            <?} else {?>
                                                <label class="ipr-complete-additional-label" id="label_uf_position">
                                                    <input type="checkbox" name="uf_position" checked>
                                                    <span><?= $text7; ?></span>
                                                </label>
                                            <?}?>
                                        </li>
                                    <?}?>
                                </ul>
                            </li>
                        <?}?>
                    </ul>
                </div>
            </div>
        <?}?>

        <?if ($arResult["USER_SOTR"] || (!$arResult["USER_SOTR"] && $arResult["STATUS"] === "WORK")) {
            $dopClass = ((int) $arResult["COUNT_COMPETENCIES"] === (int) count($arResult["COMPETENCIES_RECEIVED"])) ? "green" : "red";
            ?>
            <div class="ipr-complete-additional ipr-complete-additional-<?= $dopClass; ?>">
                <div class="ipr-complete-additional-content">
                    <p>
                        <?= Loc::getMessage("IPR_COMPLETE_INFO_7"); ?>
                        <?if ($dopClass === "red") {?>
                            <br>
                            <?= Loc::getMessage("IPR_COMPLETE_INFO_8"); ?>
                        <?}?>
                    </p>
                </div>
            </div>
        <?}?>

        <?if (!$arResult["USER_SOTR"] && $arResult["STATUS"] === "SOGL_RES" && ((int) $arResult["COUNT_ACT_CLOSED"] !== (int) $arResult["COUNT_ACT_ALL"] || (int) count($arResult["COMPETENCIES_RECEIVED"]) !== (int) $arResult["COUNT_COMPETENCIES"])) {
            ?>
            <div class="ipr-complete-additional ipr-complete-additional-red">
                <div class="ipr-complete-additional-content">
                    <p class="ipr-complete-additional-text"><?= Loc::getMessage("IPR_COMPLETE_INFO_19") ?></p>
                </div>
            </div>
        <?}?>
    </div>

    <div class="ipr-complete-buttons">
        <?if (
            $arResult["STATUS"] === "WORK" ||
            ($arResult["STATUS"] === "SOGL_RES" && ($arResult["USER_RUC"] || $arResult["USER_HR_ADM"]))
        ) {
            $btnClass = ((int) $arResult["COUNT_COMPETENCIES"] === (int) count($arResult["COMPETENCIES_RECEIVED"])) ? "success" : "danger";
            $btnClass = ($arResult["STATUS"] === "SOGL_RES") ? "success" : $btnClass;
            $id = $arResult["USER_SOTR"] ? "sotr" : "adm";
            ?>
            <button class="ui-btn ui-btn-<?= $btnClass; ?>" id="ipr-complete-finish-<?= $id ?>"><?= Loc::getMessage("IPR_COMPLETE_BTN_1"); ?></button>
        <?}?>

        <?if ($arResult["STATUS"] === "SOGL_RES") {
            $btnClass = $arResult["USER_SOTR"] ? "success" : "danger";
            $id = $arResult["USER_SOTR"] ? "sotr" : "adm";
            ?>
            <button class="ui-btn ui-btn-<?= $btnClass; ?>" id="ipr-complete-resume-<?= $id ?>"><?= Loc::getMessage("IPR_COMPLETE_BTN_3"); ?></button>
        <?}?>

        <button class="ui-btn ui-btn-link" id="ipr-complete-close"><?= Loc::getMessage("IPR_COMPLETE_BTN_2"); ?></button>
    </div>
</div>
<script>
    BX.ready(
        function () {
            BX['Ithive'].IPR.Complete.init({
                ajaxURL: '<?= $ajaxPath ?>',
                programId: '<?= $arParams["PROGRAM_ID"] ?>',
                sotrName: '<?= $sotrName ?>',
                sotrId: '<?= $arResult["SOTRUDNIK"]["ID"] ?>',
                managerId: '<?= $arResult["MANAGER"]["ID"] ?>',
                nextProgram: '<?= $arResult["NEXT_PROGRAM"]["ID"] ?>',
                targetFunc: '<?= $arResult["TARGET_FUNCTION"] ?>',
                targetPos: '<?= $arResult["TARGET_POSITION"] ?>',
                targetPosId: '<?= $arResult["TARGET_POSITION_ID"] ?>',
                compReceived: `<?= \CUtil::PhpToJSObject($arResult["COMPETENCIES_RECEIVED"]) ?>`,
                confirmTitle: '<?= $sotrName . Loc::getMessage("IPR_COMPLETE_JS_TITLE") . $arResult["PROGRAM_NAME"] . Loc::getMessage("IPR_COMPLETE_JS_TITLE_END") ?>',
                actInfo: '<?= $actInfo ?>',
                compInfo: '<?= $compInfo ?>',
                dateInfo: '<?= $dateInfo ?>',
                text1: '<?= Loc::getMessage("IPR_COMPLETE_INFO_9") ?>',
                text2: '<?= Loc::getMessage("IPR_COMPLETE_INFO_10") ?>',
                text3: '<?= Loc::getMessage("IPR_COMPLETE_INFO_3", ["#DELIMETR#"=>": ", "#NAME#"=>$arResult["NEXT_PROGRAM"]["NAME"]]) ?>',
                text4: '<?= Loc::getMessage("IPR_COMPLETE_INFO_4", ["#PERIOD#"=>$arResult["NEXT_PROGRAM"]["PERIOD"]]) ?>',
                text5: '<?= Loc::getMessage("IPR_COMPLETE_INFO_11") ?>',
                text6: '<?= Loc::getMessage("IPR_COMPLETE_INFO_12") . $arResult["TARGET_FUNCTION"] ?>',
                text7: '<?= Loc::getMessage("IPR_COMPLETE_INFO_13") . $arResult["TARGET_POSITION"] ?>',
                btnText: '<?= Loc::getMessage("IPR_COMPLETE_JS_BTN") ?>',
                textError: '<?= Loc::getMessage("IPR_COMPLETE_JS_ERROR") ?>'
            });
        }
    );
</script>
