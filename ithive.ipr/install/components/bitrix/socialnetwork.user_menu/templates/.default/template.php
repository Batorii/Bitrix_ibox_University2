<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>
<?
use Bitrix\Tasks\Internals\Counter;
use Bitrix\Tasks\Internals\Counter\Name;
use Bitrix\Tasks\Util\User;

CUtil::InitJSCore(array("popup"));

if (
	!isset($arResult["User"]["ID"])
	|| (
		$USER->IsAuthorized()
		&& $arResult["User"]["ID"] == $USER->GetID()
		&& $arParams["PAGE_ID"] != "user"
	)
)
{
	return;
}

$this->addExternalCss(SITE_TEMPLATE_PATH."/css/profile_menu.css");
$bodyClass = $APPLICATION->GetPageProperty("BodyClass");
$APPLICATION->SetPageProperty("BodyClass", ($bodyClass ? $bodyClass." " : "")."profile-menu-mode");

if (!(isset($_REQUEST["IFRAME"]) && $_REQUEST["IFRAME"] === "Y"))
{
    $this->SetViewTarget("above_pagetitle", 100);
}
elseif($arParams['PAGE_ID'] == 'user')
{
    $this->SetViewTarget("below_pagetitle", 100);
}
$className = '';
if ($arResult["User"]["TYPE"] == 'extranet')
{
	$className = ' profile-menu-user-info-extranet';
}
elseif ($arResult["User"]["TYPE"] == 'email')
{
	$className = ' profile-menu-user-info-email';
}
/*
elseif ($arResult["User"]["TYPE"] == 'imconnector')
{
	$className = ' profile-menu-user-info-imconnector';
}
elseif ($arResult["User"]["TYPE"] == 'bot')
{
	$className = ' profile-menu-user-info-bot';
}
elseif ($arResult["User"]["TYPE"] == 'replica')
{
	$className = ' profile-menu-user-info-replica';
}
*/
elseif ($arResult["User"]["IS_EXTRANET"] == 'Y')
{
	$className = ' profile-menu-user-info-extranet';
}
?>


<?

$items = array(
    array
    (
        "TEXT" => GetMessage("SONET_UM_GENERAL"),
        "CLASS" => "",
        "CLASS_SUBMENU_ITEM" => "",
        "ID" => "profile",
        "SUB_LINK" => "",
        "COUNTER" => "",
        "COUNTER_ID" => "",
        "IS_ACTIVE" => 1,
        "IS_LOCKED" => "",
        "IS_DISABLED" => 1
    ),
);


if (
    is_array($arResult["CanView"])
    && !!$arResult["CanView"]['files']
)
{
    $uri = new \Bitrix\Main\Web\Uri($arResult["Urls"]['files']);
    $uri->addParams(array("IFRAME" => "Y"));
    $redirect = $uri->getUri();

    $items = array_merge($items, array(
        array
        (
            "ID" => "files",
            "TEXT" => $arResult["Title"]['files'],
            "ON_CLICK" => "BX.SidePanel.Instance.open('".$uri->getUri()."', { width: 1000 })"
        )
    ));
}
if (
    is_array($arResult["CanView"])
    && !!$arResult["CanView"]['tasks']
)
{
    $uri = new \Bitrix\Main\Web\Uri($arResult["Urls"]['tasks']);
    $uri->addParams(array("IFRAME" => "Y"));
    $redirect = $uri->getUri();

    $items = array_merge($items, array(
        array
        (
            "ID" => "tasks",
            "TEXT" => $arResult["Title"]['tasks'],
            "ON_CLICK" => "BX.SidePanel.Instance.open('".$uri->getUri()."', { width: 1000 })",
            'SUB_LINK' => array(
                'CLASS' => '',
                'URL' => SITE_DIR."company/personal/user/".$arResult["User"]["ID"]."/tasks/task/edit/0/"
            ),
        )
    ));
}



if (
    is_array($arResult["CanView"])
    && !!$arResult["CanView"]['calendar']
)
{
    $uri = new \Bitrix\Main\Web\Uri($arResult["Urls"]['calendar']);
    $uri->addParams(array("IFRAME" => "Y"));
    $redirect = $uri->getUri();

    $items = array_merge($items, array(
        array
        (
            "ID" => "calendar",
            "TEXT" => $arResult["Title"]['calendar'],
            "ON_CLICK" => "BX.SidePanel.Instance.open('".$uri->getUri()."', { width: 1000 })"
        )
    ));
}



if (
    is_array($arResult["CanView"])
    && !!$arResult["CanView"]['blog']
)
{
    $uri = new \Bitrix\Main\Web\Uri($arResult["Urls"]['blog']);
    $uri->addParams(array("IFRAME" => "Y"));
    $redirect = $uri->getUri();

    $items = array_merge($items, array(
        array
        (
            "ID" => "blog",
            "TEXT" => $arResult["Title"]['blog'],
            "ON_CLICK" => "BX.SidePanel.Instance.open('".$uri->getUri()."', {
				loader: '".$this->getFolder()."/images/slider/livefeed.svg', 
				width: 1000 
			})"
        )
    ));
}
if (
    is_array($arResult["CanView"])
    && !!$arResult["CanView"]['forum']
)
{
    $uri = new \Bitrix\Main\Web\Uri($arResult["Urls"]['forum']);
    $uri->addParams(array("IFRAME" => "Y"));
    $redirect = $uri->getUri();

    $items = array_merge($items, array(
        array
        (
            "ID" => "photo",
            "TEXT" => $arResult["Title"]['forum'],
            "ON_CLICK" => "BX.SidePanel.Instance.open('".$uri->getUri()."', { width: 1000 })",
            'SUB_LINK' => array(
                'CLASS' => '',
                'URL' => SITE_DIR."company/personal/user/".$arResult["User"]["ID"]."/forum/"
            ),
        )
    ));
}

if (
    is_array($arResult["CanView"])
    && !!$arResult["CanView"]['photo']
)
{
    $uri = new \Bitrix\Main\Web\Uri($arResult["Urls"]['photo']);
    $uri->addParams(array("IFRAME" => "Y"));
    $redirect = $uri->getUri();

    $items = array_merge($items, array(
        array
        (
            "ID" => "photo",
            "TEXT" => $arResult["Title"]['photo'],
            "ON_CLICK" => "BX.SidePanel.Instance.open('".$uri->getUri()."', { width: 1000 })",
            'SUB_LINK' => array(
                'CLASS' => '',
                'URL' => SITE_DIR."company/personal/user/".$arResult["User"]["ID"]."/photo/"
            ),
        )
    ));
}
// Добавляем вывод ссылки на ИПР
if (CModule::IncludeModule('ithive.ipr')) {
    $arUserIPR = \IPR\Element::GetUserList($arResult['User']['ID']);

    if (!empty($arUserIPR['ID'])) {

        $items[] = array(
            "ID" => "ithiveipr",
            "CLASS" => "ithiveipr",
            "TEXT" => $arUserIPR['IBLOCK_NAME'],
            "ON_CLICK" => "BX.SidePanel.Instance.open('".$arResult['Urls']['Main']."ipr/show/".$arUserIPR['ID']."/', { width: 1600 })",
        );

    }
}

function checkEffectiveRights($viewedUser)
{
    //TODO move to tasks/security later
    \Bitrix\Main\Loader::includeModule('tasks');
    $currentUser = User::getId();

    if (!$viewedUser)
    {
        return false;
    }

    return
        $currentUser == $viewedUser ||
        User::isSuper($currentUser) ||
        User::isBossRecursively($currentUser, $viewedUser);
}

if (
    is_array($arResult["CurrentUserPerms"])
    && is_array($arResult["CurrentUserPerms"]["Operations"])
    && !!$arResult["CurrentUserPerms"]["Operations"]["timeman"]
)
{
    $items = array_merge($items, array(
        array
        (
            "ID" => "timeman",
            "TEXT"     => GetMessage("SONET_UM_TIME"),
            "ON_CLICK" => "BX.SidePanel.Instance.open('".SITE_DIR."timeman/timeman.php?&USERS=U".$arResult["User"]["ID"]."&apply_filter=Y', { width: 1000 })"
        ),
        array
        (
            "ID" => "work_report",
            "TEXT"     => GetMessage("SONET_UM_REPORTS"),
            "ON_CLICK" => "BX.SidePanel.Instance.open('".SITE_DIR."timeman/work_report.php', { width: 1000 })"
        )
    ));
}
if (
    is_array($arResult["CurrentUserPerms"])
    && is_array($arResult["CurrentUserPerms"]["Operations"])
    && !!$arResult["CurrentUserPerms"]["Operations"]['viewgroups']
)
{
    $uri = new \Bitrix\Main\Web\Uri($arResult["Urls"]['groups']);
    $uri->addParams(array("IFRAME" => "Y"));
    $redirect = $uri->getUri();

    $items = array_merge($items, array(
        array
        (
            "ID" => "groups",
            "TEXT" => GetMessage("SONET_UM_GROUPS"),
            "ON_CLICK" => "BX.SidePanel.Instance.open('".$arResult["Urls"]['groups']."', { width: 1000 })"
        )
    ));
}
?>
<?
$APPLICATION->IncludeComponent(
    "bitrix:main.interface.buttons",
    "",
    array(
        "ID" => "socialnetwork_profile_menu_user_".$arResult["User"]["ID"],
        "ITEMS" => $items,
        "DISABLE_SETTINGS" => !(
            $USER->isAuthorized()
            && (
                $USER->getId() == $arResult["User"]["ID"]
                || (\Bitrix\Main\Loader::includeModule('socialnetwork') && \CSocNetUser::isCurrentUserModuleAdmin())
            )
        )
    )
);
?>
<script type="text/javascript">
function openProfileMenuPopup(bindElement)
{
	BX.addClass(bindElement, "profile-menu-user-active");

	var menu = [];

	<?if ($arResult["CAN_MESSAGE"] && $arResult["User"]["ACTIVE"] != "N"):?>
		menu.push(
			{
				text : "<?=GetMessage("SONET_UM_SEND_MESSAGE")?>",

				onclick : function() {
					this.popupWindow.close();
					BXIM.openMessenger(<?=$arResult["User"]["ID"]?>);
				}
			}
		);
	<?endif;

	if ($arResult["CAN_MESSAGE_HISTORY"]):?>
		menu.push(
			{
				text : "<?=GetMessage("SONET_UM_MESSAGE_HISTORY")?>",
				onclick : function() {
					this.popupWindow.close();
					BXIM.openHistory(<?=$arResult["User"]["ID"]?>);
				}
			}
		);
	<?endif;

	if ($arResult["CurrentUserPerms"]["Operations"]["modifyuser"])
	{
		if ($arResult["CurrentUserPerms"]["Operations"]["modifyuser_main"])
		{
			?>
			menu.push(
				{
					text : "<?=GetMessage("SONET_UM_EDIT_PROFILE")?>",
					title: "<?=GetMessage("SONET_UM_EDIT_PROFILE")?>",
					href: "<?=CUtil::JSUrlEscape(CUtil::JsEscape($arResult["Urls"]["Edit"]))?>"
				}
			);
			<?
		}
		?>
		menu.push(
			{
				text : "<?=GetMessage("SONET_UM_REQUESTS")?>",
				title: "<?=GetMessage("SONET_UM_REQUESTS")?>",
				href: "<?=CUtil::JSUrlEscape($arResult["Urls"]["UserRequests"])?>"
			}
		);
		<?
	}

	if (
		($arResult["CurrentUserPerms"]["IsCurrentUser"] || $arResult["CurrentUserPerms"]["Operations"]["viewprofile"])
		&& !class_exists("CSocNetSubscription")
	):
		?>
		menu.push(
			{
				text : "<?=GetMessage("SONET_UM_SUBSCRIBE")?>",
				title: "<?=GetMessage("SONET_UM_SUBSCRIBE")?>",
				href: "<?=CUtil::JSUrlEscape($arResult["Urls"]["Subscribe"])?>"
			}
		);
	<?endif;

	if (IsModuleInstalled("bitrix24") && $arResult["CurrentUserPerms"]["Operations"]["modifyuser"]):?>
		menu.push(
			{
				text : "<?=GetMessage("SONET_TELEPHONY_HISTORY")?>",
				title: "<?=GetMessage("SONET_TELEPHONY_HISTORY")?>",
				href: "/telephony/detail.php?USER_ID=<?=$arResult["User"]["ID"]?>"
			}
		);
	<?endif;

	/*if ($arResult["CurrentUserPerms"]["Operations"]["videocall"] && $arParams['PATH_TO_VIDEO_CALL']):
		?>
		menu.push(
			{
				text : "<?=GetMessage("SONET_UM_VIDEO_CALL")?>",
				className : "profile-menu-videocall",
				onclick : function() {
					window.open('<?echo $arResult["Urls"]["VideoCall"] ?>', '', 'status=no,scrollbars=yes,resizable=yes,width=1000,height=600,top='+Math.floor((screen.height - 600)/2-14)+',left='+Math.floor((screen.width - 1000)/2-5));
					return false;
				}
			}
		);
		<?
	endif; */
	?>

}
</script>
<?$this->EndViewTarget();?>