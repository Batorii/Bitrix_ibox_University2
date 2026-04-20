<?require_once($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_admin_before.php");
use \Bitrix\Main\Localization\Loc;
Loc::loadMessages(__FILE__);

$APPLICATION->SetTitle(Loc::getMessage("ITHIVE_IPR_SETTINGS_TITLE"));
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_admin_after.php");

CJSCore::Init(array("jquery"));
if (!IthiveiprInclude::checkIprModuleRights())
	echo Loc::getMessage("ITHIVE_IPR_SETTINGS_NO_RIGHTS");
else {
	if ($_POST["Save"]) {
        $APPLICATION->DelGroupRight("ithive.ipr");
        if (is_array($_POST["ipr_rights"])){
            foreach ($_POST["ipr_rights"] as $groupId){
                $APPLICATION->SetGroupRight("ithive.ipr",$groupId, "W");
            }
        }

        \COption::SetOptionString("ithive.ipr", "ipr_rights", serialize($_POST["ipr_rights"]));

		\COption::SetOptionString("ithive.ipr", "ipr_group", $_POST["ipr_group"]);

        \COption::SetOptionString("ithive.ipr", "ipr_group_books_moderate", $_POST["ipr_group_books_moderate"]);
        \COption::SetOptionString("ithive.ipr", "ipr_group_events_moderate", $_POST["ipr_group_events_moderate"]);
        \COption::SetOptionString("ithive.ipr", "ipr_group_ipr_from_competence", $_POST["ipr_group_ipr_from_competence"]);
        \COption::SetOptionString("ithive.ipr", "ipr_group_ithive_set_course", $_POST["ipr_group_ithive_set_course"]);
        \COption::SetOptionString("ithive.ipr", "ipr_group_ithive_training_reports", $_POST["ipr_group_ithive_training_reports"]);

        \COption::SetOptionString("ithive.ipr", "ipr_forum", $_POST["ipr_forum"]);

		\COption::SetOptionString("ithive.ipr", "ipr_im", $_POST["ipr_im"]);
		\COption::SetOptionString("ithive.ipr", "ipr_im_push", $_POST["ipr_im_push"]);
		\COption::SetOptionString("ithive.ipr", "ipr_im_final", $_POST["ipr_im_final"]);
		\COption::SetOptionString("ithive.ipr", "ipr_im_final_push", $_POST["ipr_im_final_push"]);
		\COption::SetOptionString("ithive.ipr", "im_pis_create", $_POST["im_pis_create"]);
		\COption::SetOptionString("ithive.ipr", "im_ipr_create", $_POST["im_ipr_create"]);
		\COption::SetOptionString("ithive.ipr", "im_on_add_developmental_action", $_POST["im_on_add_developmental_action"]);
		\COption::SetOptionString("ithive.ipr", "im_use_general_template_for_all_types", $_POST["im_use_general_template_for_all_types"]);
		\COption::SetOptionString("ithive.ipr", "im_before_deadline", $_POST["im_before_deadline"]);

        if (empty($_POST["count_days_before_deadline_date_notify"])) {
            $_POST["count_days_before_deadline_date_notify"] = 0;
        }
        \COption::SetOptionString("ithive.ipr", "count_days_before_deadline_date_notify", (int)$_POST["count_days_before_deadline_date_notify"]);

		\COption::SetOptionString("ithive.ipr", "custom_class_path", $_POST["custom_class_path"]);
		\COption::SetOptionString("ithive.ipr", "custom_manager_func", $_POST["custom_manager_func"]);

        \COption::SetOptionString("ithive.ipr", "ipr_iblock_competenties", $_POST["ipr_iblock_competenties"]);
        \COption::SetOptionString("ithive.ipr", "ipr_iblock_library", $_POST["ipr_iblock_library"]);
        \COption::SetOptionString("ithive.ipr", "ipr_iblock_evals_in_ipr", $_POST["ipr_iblock_evals_in_ipr"]);
        \COption::SetOptionString("ithive.ipr", "ipr_iblock_ipr", $_POST["ipr_iblock_ipr"]);
        \COption::SetOptionString("ithive.ipr", "ipr_iblock_actions_in_ipr", $_POST["ipr_iblock_actions_in_ipr"]);
        \COption::SetOptionString("ithive.ipr", "ipr_iblock_competenties_in_ipr", $_POST["ipr_iblock_competenties_in_ipr"]);
        \COption::SetOptionString("ithive.ipr", "ipr_iblock_positions", $_POST["ipr_iblock_positions"]);
        \COption::SetOptionString("ithive.ipr", "ipr_iblock_works_development", $_POST["ipr_iblock_works_development"]);
        \COption::SetOptionString("ithive.ipr", "ipr_iblock_activity", $_POST["ipr_iblock_activity"]);
        \COption::SetOptionString("ithive.ipr", "ipr_iblock_news_ku", $_POST["ipr_iblock_news_ku"]);
        \COption::SetOptionString("ithive.ipr", "ipr_program_templates", $_POST["ipr_program_templates"]);
        \COption::SetOptionString("ithive.ipr", "can_hr_send_ipr_to_manager", $_POST["can_hr_send_ipr_to_manager"]);
        $obRights = new \CIBlockRights(\COption::GetOptionString("ithive.ipr", "ipr_program_templates"));
        $rights = $obRights->GetRights();
        $newRights = [
            'GROUP_CODE' => 'G'.$_POST["ipr_group"],
            'TASK_ID' => $obRights->LetterToTask('U')
        ];
        foreach ($rights as $i => $right) {
            if (!in_array($right['GROUP_CODE'], ['G1', 'G2'])) {
                unset($rights[$i]);
            }
        }
        if ($_POST["can_hr_send_ipr_to_manager"] === 'Y') {
            $rights['n0'] = $newRights;
        }
        $obRights->SetRights($rights);

        \COption::SetOptionString("ithive.ipr", "use_pis", $_POST["use_pis"]);

        \COption::SetOptionString("ithive.ipr", "use_knowledge_base_for_course", $_POST["use_knowledge_base_for_course"]);

        \COption::SetOptionString("ithive.ipr", "display_tab_ipr_in_sidepanel", $_POST["display_tab_ipr_in_sidepanel"]);

        \COption::SetOptionString("ithive.ipr", "show_news", $_POST["show_news"]);

        \COption::SetOptionString("ithive.ipr", "show_reviews", $_POST["show_reviews"]);

        \COption::SetOptionString("ithive.ipr", "add_students_for_events", $_POST["add_students_for_events"]);

        \COption::SetOptionString("ithive.ipr", "access_to_pis", serialize($_POST["access_to_pis"]));
        \COption::SetOptionString("ithive.ipr", "access_to_ipr", serialize($_POST["access_to_ipr"]));
        \COption::SetOptionString("ithive.ipr", "can_complete_card", serialize($_POST["can_complete_card"]));

        if ((int)$_POST["count_of_possible_programs"] >= 1 && (int)$_POST["count_of_possible_programs"] <= 5) {
            \COption::SetOptionString("ithive.ipr", "count_of_possible_programs", (int)$_POST["count_of_possible_programs"]);
        } else {
            CAdminMessage::ShowNote(
                    Loc::getMessage(
                            'ITHIVE_IPR_SETTINGS_INCORRECT_COUNT_RUN_PROGRAMS',
                            ['#COUNT#' => \COption::GetOptionInt("ithive.ipr", "count_of_possible_programs")]
                    )
            );
        }

        \COption::SetOptionString("ithive.ipr", "ipr_attempts_userfields", serialize($_POST["ipr_attempts_userfields"]));

        $isFieldComp = CUserTypeEntity::GetList([], ['FIELD_NAME' => "UF_COMPETENTIES"])->fetch()["ID"];
        $isFieldSupComp = CUserTypeEntity::GetList([], ['FIELD_NAME' => "UF_COMP_SUPPORT"])->fetch()["ID"];

        if (!empty($isFieldComp)) {
            $update = new CUserTypeEntity;
            $update->Update($isFieldComp, array('SETTINGS' => ['IBLOCK_ID' => $_POST["ipr_iblock_competenties"]]));
        }

        if (!empty($isFieldSupComp)) {
            $update = new CUserTypeEntity;
            $update->Update($isFieldSupComp, array('SETTINGS' => ['IBLOCK_ID' => $_POST["ipr_iblock_competenties"]]));
        }
        
	}

	$arTabs = [
        [
            "DIV" => "settings",
            "TAB" => Loc::getMessage("ITHIVE_IPR_SETTINGS_MAIN_TAB_TITLE"),
            "ICON" => "settings",
            "TITLE" => Loc::getMessage("ITHIVE_IPR_SETTINGS_MAIN_TAB_TITLE")
        ],
		[
			"DIV" => "notify",
			"TAB" => Loc::getMessage("ITHIVE_IPR_SETTINGS_NOTIFY_TAB_TITLE"),
			"ICON" => "notify",
			"TITLE" => Loc::getMessage("ITHIVE_IPR_SETTINGS_NOTIFY_TAB_TITLE")
		],
		[
			"DIV" => "user_func",
			"TAB" => Loc::getMessage("ITHIVE_IPR_SETTINGS_CUSTOM_CLASS_TAB_TITLE"),
			"ICON" => "user_func",
			"TITLE" => Loc::getMessage("ITHIVE_IPR_SETTINGS_CUSTOM_CLASS_TAB_TITLE")
		],
        [
            "DIV" => "positions_list",
            "TAB" => Loc::getMessage("ITHIVE_IPR_SETTINGS_POSITIONS_LIST_TAB_TITLE"),
            "ICON" => "positions_list",
            "TITLE" => Loc::getMessage("ITHIVE_IPR_SETTINGS_POSITIONS_LIST_TAB_TITLE"),
            'ONSELECT' => "window.dispatchEvent(new Event('resize'));"
        ],
        [
            "DIV" => "actions_list",
            "TAB" => Loc::getMessage("ITHIVE_IPR_SETTINGS_ACTIONS_LIST_TAB_TITLE"),
            "ICON" => "actions_list",
            "TITLE" => Loc::getMessage("ITHIVE_IPR_SETTINGS_POSITIONS_LIST_TAB_TITLE"),
        ],
        [
            "DIV" => "rights",
            "TAB" => Loc::getMessage("ITHIVE_IPR_SETTINGS_RIGHTS_TAB_TITLE"),
            "ICON" => "rights",
            "TITLE" => Loc::getMessage("ITHIVE_IPR_SETTINGS_RIGHTS_TAB_TITLE")
        ],
	];

	$oTabControl = new CAdmintabControl("tabControl", $arTabs);
	$oTabControl->Begin();
	?>
	<form method="POST">
        <?
        $oTabControl->BeginNextTab();
        if(file_exists($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/ithive.ipr/tabs/settings/general.php"))
            include ($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/ithive.ipr/tabs/settings/general.php");
        elseif(file_exists($_SERVER["DOCUMENT_ROOT"] . "/local/modules/ithive.ipr/tabs/settings/general.php"))
            include ($_SERVER["DOCUMENT_ROOT"] . "/local/modules/ithive.ipr/tabs/settings/general.php");
        $oTabControl->EndTab();

        $oTabControl->BeginNextTab();
        if(file_exists($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/ithive.ipr/tabs/settings/notify.php"))
            include ($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/ithive.ipr/tabs/settings/notify.php");
        elseif(file_exists($_SERVER["DOCUMENT_ROOT"] . "/local/modules/ithive.ipr/tabs/settings/notify.php"))
            include ($_SERVER["DOCUMENT_ROOT"] . "/local/modules/ithive.ipr/tabs/settings/notify.php");
        $oTabControl->EndTab();

        $oTabControl->BeginNextTab();
        if(file_exists($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/ithive.ipr/tabs/settings/user_func.php"))
            include ($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/ithive.ipr/tabs/settings/user_func.php");
        elseif(file_exists($_SERVER["DOCUMENT_ROOT"] . "/local/modules/ithive.ipr/tabs/settings/user_func.php"))
            include ($_SERVER["DOCUMENT_ROOT"] . "/local/modules/ithive.ipr/tabs/settings/user_func.php");
        $oTabControl->EndTab();
        $oTabControl->BeginNextTab();

        $iprPositionsIblockId = \COption::GetOptionString("ithive.ipr", "ipr_iblock_positions");

        if ($iprPositionsIblockId) {
            $APPLICATION->IncludeComponent(
                "ithive:positions.list",
                "",
                Array(
                    "IBLOCK_ID" => $iprPositionsIblockId,
                    "IBLOCK_TYPE_ID" => 'ku'
                )
            );
        } else {
            ?>
            <script>
                BX.addClass(BX('tab_cont_positions_list'), 'adm-detail-tab-disable');
                BX.adjust(BX('tab_cont_positions_list'), {'attrs': {'onclick': ''}});
            </script>
            <?
        }


        $oTabControl->EndTab();

        $oTabControl->BeginNextTab();
        if(file_exists($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/ithive.ipr/tabs/settings/actions.php"))
            include ($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/ithive.ipr/tabs/settings/actions.php");
        elseif(file_exists($_SERVER["DOCUMENT_ROOT"] . "/local/modules/ithive.ipr/tabs/settings/actions.php"))
            include ($_SERVER["DOCUMENT_ROOT"] . "/local/modules/ithive.ipr/tabs/settings/actions.php");
        $oTabControl->EndTab();

        $oTabControl->BeginNextTab();
        if(file_exists($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/ithive.ipr/tabs/settings/rights.php"))
            include ($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/ithive.ipr/tabs/settings/rights.php");
        elseif(file_exists($_SERVER["DOCUMENT_ROOT"] . "/local/modules/ithive.ipr/tabs/settings/rights.php"))
            include ($_SERVER["DOCUMENT_ROOT"] . "/local/modules/ithive.ipr/tabs/settings/rights.php");
        $oTabControl->EndTab();

        $oTabControl->Buttons();
        ?>
        <input type="submit" name="Save" value="<?=Loc::getMessage("ITHIVE_IPR_SETTINGS_SAVE_BTN");?>" class="adm-btn-save">
	</form>
	<?
	$oTabControl->End();
}

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/epilog_admin.php");