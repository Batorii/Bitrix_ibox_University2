<?

namespace IPR\Install;


/**
 * Class for creating agents
 */
class UserOptions
    implements InstallInterface
{
    /**
     * constants
     */

    const MODULE_ID = 'ithive.ipr';


    /**
     * Adding our options
     */
    public static function install()
    {
        $isUserEditOption = \CUserOptions::GetOption("form", "user_edit", "", 0);

        if (empty($isUserEditOption)) {

            \CUserOptions::SetOption("form", "user_edit",  Array(
                "tabs"=>"edit1--#--".GetMessage("main_opt_user_user")."--,--LAST_UPDATE--#--  ".GetMessage("main_opt_user_upd")."--,--LAST_LOGIN--#--  ".GetMessage("main_opt_user_last")."--,--NAME--#--  ".GetMessage("main_opt_user_name")."--,--LAST_NAME--#--  ".GetMessage("main_opt_user_lastname")."--,--SECOND_NAME--#--  ".GetMessage("main_opt_user_secondname")."--,--EMAIL--#--*E-Mail--,--LOGIN--#--*".GetMessage("main_opt_user_login")."--,--PASSWORD--#--*".GetMessage("main_opt_user_pass")."--,--edit1_csection1--#----".GetMessage("main_opt_user_str")."--,--UF_DEPARTMENT--#--  ".GetMessage("main_opt_user_dep")."--;--edit2--#--".GetMessage("main_opt_user_group")."--,--GROUP_ID--#--  ".GetMessage("main_opt_user_group_user")."--;--edit3--#--".GetMessage("main_opt_user_pers")."--,--PERSONAL_GENDER--#--  ".GetMessage("main_opt_user_sex")."--,--PERSONAL_BIRTHDAY--#--  ".GetMessage("main_opt_user_bith")."--,--PERSONAL_PHOTO--#--  ".GetMessage("main_opt_user_photo")."--,--PERSONAL_PROFESSION--#--  ".GetMessage("main_opt_user_spec")."--,--UF_INN--#--  ".GetMessage("main_opt_user_inn")."--,--PERSONAL_WWW--#--  ".GetMessage("main_opt_user_www")."--,--PERSONAL_ICQ--#--  ICQ--,--USER_PHONES--#----".GetMessage("main_opt_user_ph")."--,--PERSONAL_PHONE--#--  ".GetMessage("main_opt_user_ph1")."--,--PERSONAL_FAX--#--  ".GetMessage("main_opt_user_fax")."--,--PERSONAL_MOBILE--#--  ".GetMessage("main_opt_user_mobile")."--,--UF_SKYPE--#--  ".GetMessage("main_opt_user_skype")."--,--USER_POST_ADDRESS--#----".GetMessage("main_opt_user_addr")."--,--PERSONAL_COUNTRY--#--  ".GetMessage("main_opt_user_country")."--,--PERSONAL_STATE--#--  ".GetMessage("main_opt_user_reg")."--,--PERSONAL_CITY--#--  ".GetMessage("main_opt_user_city")."--,--PERSONAL_ZIP--#--  ".GetMessage("main_opt_user_zip")."--,--UF_DISTRICT--#--  ".GetMessage("main_opt_user_distr")."--,--PERSONAL_STREET--#--  ".GetMessage("main_opt_user_street")."--,--PERSONAL_MAILBOX--#--  ".GetMessage("main_opt_user_pb")."--,--PERSONAL_NOTES--#--  ".GetMessage("main_opt_user_notes")."--;--edit4--#--".GetMessage("main_opt_user_work")."--,--edit4_csection2--#----".GetMessage("main_opt_user_work_title")."--,--WORK_DEPARTMENT--#--  ".GetMessage("main_opt_user_work_dep")."--,--WORK_POSITION--#--  ".GetMessage("main_opt_user_work_title1")."--,--WORK_PROFILE--#--  ".GetMessage("main_opt_user_work_desc")."--,--USER_WORK_PHONES--#----".GetMessage("main_opt_user_ph")."--,--WORK_PHONE--#--  ".GetMessage("main_opt_user_ph1")."--,--UF_PHONE_INNER--#--  ".GetMessage("main_opt_user_internal_ph")."--,--WORK_FAX--#--  ".GetMessage("main_opt_user_fax")."--,--edit4_csection1--#----".GetMessage("main_opt_user_comp")."--,--WORK_COMPANY--#--  ".GetMessage("main_opt_user_comp_name")."--,--WORK_WWW--#--  ".GetMessage("main_opt_user_www")."--,--WORK_LOGO--#--  ".GetMessage("main_opt_user_comp_logo")."--,--USER_WORK_POST_ADDRESS--#----".GetMessage("main_opt_user_addr")."--,--WORK_COUNTRY--#--  ".GetMessage("main_opt_user_country")."--,--WORK_STATE--#--  ".GetMessage("main_opt_user_reg")."--,--WORK_CITY--#--  ".GetMessage("main_opt_user_city")."--,--WORK_ZIP--#--  ".GetMessage("main_opt_user_zip")."--,--WORK_STREET--#--  ".GetMessage("main_opt_user_street")."--,--WORK_MAILBOX--#--  ".GetMessage("main_opt_user_pb")."--,--WORK_NOTES--#--  ".GetMessage("main_opt_user_notes")."--;--edit5--#--".GetMessage("main_opt_user_blog")."--,--MODULE_TAB_blog--#--  ".GetMessage("main_opt_user_blog")."--;--edit6--#--".GetMessage("main_opt_user_forum")."--,--MODULE_TAB_forum--#--  ".GetMessage("main_opt_user_forum")."--;--edit7--#--".GetMessage("main_opt_user_learning")."--,--MODULE_TAB_learning--#--  ".GetMessage("main_opt_user_learning")."--;--user_fields_tab--#--".GetMessage("main_opt_user_addit")."--,--ACTIVE--#--  ".GetMessage("main_opt_user_active")."--,--user_fields_tab_csection2--#----".GetMessage("main_opt_user_userprop")."--,--USER_FIELDS_ADD--#--  ".GetMessage("main_opt_user_userprop_add")."--,--UF_1C--#--  ".GetMessage("main_opt_user_userprop_1c")."--,--user_fields_tab_csection3--#----".GetMessage("main_opt_user_notify")."--,--LID--#--  ".GetMessage("main_opt_user_notify_site")."--,--user_info_event--#--  ".GetMessage("main_opt_user_notify_do")."--,--user_fields_tab_csection1--#----".GetMessage("main_opt_user_admin")."--,--ADMIN_NOTES--#--  ".GetMessage("main_opt_user_admin")."--;--" . "cedit1--#--" . GetMessage("main_opt_ipr") . "--,--UF_POSITION--#--" . GetMessage("main_opt_ipr_position") . "--,--UF_COMPETENTIES--#--" . GetMessage("main_opt_ipr_is_comp") . "--,--UF_COMP_SUPPORT--#--" . GetMessage("main_opt_ipr_support_comp") . "--;--"
            ), true);

        } else {
            $pos = strpos($isUserEditOption['tabs'], GetMessage("main_opt_ipr_support_comp"));
            if ($pos === false) {
                $newOption = $isUserEditOption['tabs'] . "cedit1--#--" . GetMessage("main_opt_ipr") . "--,--UF_POSITION--#--" . GetMessage("main_opt_ipr_position") . "--,--UF_COMPETENTIES--#--" . GetMessage("main_opt_ipr_is_comp") . "--,--UF_COMP_SUPPORT--#--" . GetMessage("main_opt_ipr_support_comp") . "--;--";
                \CUserOptions::SetOption("form", "user_edit", array(
                    "tabs" => $newOption
                ), true);
            }
        }
    }

    /**
     * Removing our options
     */
    public static function uninstall()
    {

    }
}