<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
IncludeModuleLangFile($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/intranet/public/company/index.php");
$APPLICATION->SetTitle(GetMessage("COMPANY_TITLE"));
?>
<?
$componentParams = [
    "PATH_TO_DEPARTMENT" => "/company/structure.php?set_filter_structure=Y&structure_UF_DEPARTMENT=#ID#",
    "LIST_URL" => "/company/",
    "USER_PROPERTY_LIST" => array(
        0 => "PERSONAL_PHOTO",
        1 => "FULL_NAME",
        2 => "NAME",
        3 => "SECOND_NAME",
        4 => "LAST_NAME",
        5 => "EMAIL",
        6 => "DATE_REGISTER",
        7 => "PERSONAL_WWW",
        8 => "PERSONAL_BIRTHDAY",
        9 => "PERSONAL_GENDER",
        10 => "PERSONAL_FAX",
        11 => "PERSONAL_MOBILE",
        12 => "PERSONAL_STREET",
        13 => "PERSONAL_MAILBOX",
        14 => "PERSONAL_CITY",
        15 => "PERSONAL_STATE",
        16 => "PERSONAL_ZIP",
        17 => "PERSONAL_COUNTRY",
        18 => "PERSONAL_NOTES",
        19 => "WORK_POSITION",
        20 => "WORK_PHONE",
        21 => "WORK_FAX",
        22 => "TAGS",
        23 => "UF_DEPARTMENT",
        24 => "UF_PHONE_INNER",
        25 => "UF_USER_CRM_ENTITY",
        26 => "UF_IM_SEARCH",
        27 => "UF_CONNECTOR_MD5",
        28 => "UF_1C",
        29 => "UF_INN",
        30 => "UF_DISTRICT",
        31 => "UF_SKYPE",
        32 => "UF_TWITTER",
        33 => "UF_FACEBOOK",
        34 => "UF_LINKEDIN",
        35 => "UF_XING",
        36 => "UF_WEB_SITES",
        37 => "UF_SKILLS",
        38 => "UF_INTERESTS",
        39 => "UF_WORK_BINDING",
        50 => "UF_WORKPLACE",
        51 => "UF_POSITION",
        52 => "UF_COMPETENTIES",
        53 => "UF_COMP_SUPPORT",

    )
];

$APPLICATION->IncludeComponent(
    "bitrix:ui.sidepanel.wrapper",
    "",
    array(
        'POPUP_COMPONENT_NAME' => "bitrix:intranet.user.list",
        "POPUP_COMPONENT_TEMPLATE_NAME" => "",
        "nPageSize"=>1,
        "POPUP_COMPONENT_PARAMS" => $componentParams,
        "USE_UI_TOOLBAR" => "Y"
    )
);

?>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>
