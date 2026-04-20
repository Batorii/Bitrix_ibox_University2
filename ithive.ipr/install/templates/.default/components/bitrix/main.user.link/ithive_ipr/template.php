<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
/** @var array $arParams */
/** @var array $arResult */
/** @global CDatabase $DB */
/** @global CUser $USER */
/** @global CMain $APPLICATION */

use Bitrix\Main\UI;
use Bitrix\Main\Localization\Loc;

UI\Extension::load("ui.tooltip");

if(strlen($arResult["FatalError"])>0)
{
	?><span class='errortext'><?=$arResult["FatalError"]?></span><br /><br /><?
}
else
{
	$anchor_id = RandString(8);

	if ($arParams["INLINE"] != "Y")
	{
		$tooltipUserId = (
			strlen($arResult["User"]["DETAIL_URL"]) > 0
			&& $arResult["CurrentUserPerms"]["Operations"]["viewprofile"]
			&& (
				!array_key_exists("USE_TOOLTIP", $arResult)
				|| $arResult["USE_TOOLTIP"]
			)
				? $arResult["User"]["ID"]
				: ''
		);

		if (strlen($arResult["User"]["DETAIL_URL"]) > 0 && $arResult["CurrentUserPerms"]["Operations"]["viewprofile"])
		{
			?><div class="ipr-user-name"><table cellspacing="0" cellpadding="0" border="0" id="anchor_<?=$anchor_id?>" class="bx-ipr-user-info-anchor" bx-tooltip-user-id="<?=$tooltipUserId?>"><?
		}
		else
		{
			?><table cellspacing="0" cellpadding="0" border="0" id="anchor_<?=$anchor_id?>" class="bx-ipr-user-info-anchor-nolink" bx-tooltip-user-id="<?=$tooltipUserId?>"><?
		}
		?><tr><?
		if ($arParams["USE_THUMBNAIL_LIST"] == "Y")
		{
			?><td class="bx-ipr-user-info-anchor-cell"><div class="bx-ipr-user-info-thumbnail" align="center" valign="middle" <?if (intval($arParams["THUMBNAIL_LIST_SIZE"]) > 0): echo 'style="width: '.intval($arParams["THUMBNAIL_LIST_SIZE"]).'px; height: '.intval($arParams["THUMBNAIL_LIST_SIZE"]+2).'px;"'; endif;?>><?
			if (strlen($arResult["User"]["HREF"]) > 0)
			{
				?><a href="<?=$arResult["User"]["HREF"]?>"<?=($arParams["SEO_USER"] == "Y" ? ' rel="nofollow"' : '')?>><?=$arResult["User"]["PersonalPhotoImgThumbnail"]["Image"]?></a><?
			}
			elseif (
				strlen($arResult["User"]["DETAIL_URL"]) > 0
				&& $arResult["CurrentUserPerms"]["Operations"]["viewprofile"]
			)
			{
				?><a href="<?=$arResult["User"]["DETAIL_URL"]?>"<?=($arParams["SEO_USER"] == "Y" ? ' rel="nofollow"' : '')?>><?=$arResult["User"]["PersonalPhotoImgThumbnail"]["Image"]?></a><?
			}
			else
			{
				?><?=$arResult["User"]["PersonalPhotoImgThumbnail"]["Image"]?><?
			}
			?></div></td><?
		}
		?><td class="bx-ipr-user-info-anchor-cell ipr-username-name" valign="middle"><?
		if (strlen($arResult["User"]["HREF"]) > 0)
		{
			?><a class="bx-ipr-user-info-name" href="<?=$arResult["User"]["HREF"]?>"<?=($arParams["SEO_USER"] == "Y" ? ' rel="nofollow"' : '')?>><?=$arResult["User"]["NAME_FORMATTED"]?></a><?
		}
		elseif (
			strlen($arResult["User"]["DETAIL_URL"]) > 0
			&& $arResult["CurrentUserPerms"]["Operations"]["viewprofile"]
		)
		{
			?><a class="bx-ipr-user-info-name" href="<?=$arResult["User"]["DETAIL_URL"]?>"<?=($arParams["SEO_USER"] == "Y" ? ' rel="nofollow"' : '')?>><?=$arResult["User"]["NAME_FORMATTED"]?></a><?
		}
		else
		{
			?><div class="bx-ipr-user-info-name"><?=$arResult["User"]["NAME_FORMATTED"]?></div><?
		}
		?><?=(strlen($arResult["User"]["NAME_DESCRIPTION"]) > 0 ? " (".$arResult["User"]["NAME_DESCRIPTION"].")": "")?><?
		if ($arResult["bSocialNetwork"])
		{
			if (array_key_exists("IS_ONLINE", $arParams))
			{
				$online_class_attrib = ($arParams["IS_ONLINE"] === true ? ' class="bx-ipr-user-info-online"' : ' class="bx-ipr-user-info-offline"');
			}
			else
			{
				$online_class_attrib = '';
			}

			if (strlen($arResult["User"]["HREF"]) > 0)
			{
				$link = $arResult["User"]["HREF"];
			}
			elseif (
				strlen($arResult["User"]["DETAIL_URL"]) > 0
				&& $arResult["CurrentUserPerms"]["Operations"]["viewprofile"]
			)
			{
				$link = $arResult["User"]["DETAIL_URL"];
			}
			else
			{
				$link = false;
			}
			?>
			<? if (!empty($arParams['WORK_POSITION'])) { ?>
			    <div class="user-link-work-position"><?=$arParams['WORK_POSITION'];?></div>
			<?

			}

            $iblockId = \Bitrix\Main\Config\Option::get("ithive.ipr", "ipr_iblock_ipr");
            $statusId1 = \CIBlockPropertyEnum::GetList([], ["IBLOCK_ID" => $iblockId, "CODE" => "STATUS", "XML_ID" => "WORK"])->Fetch()["ID"];
            $statusId2 = \CIBlockPropertyEnum::GetList([], ["IBLOCK_ID" => $iblockId, "CODE" => "STATUS", "XML_ID" => "SOGL"])->Fetch()["ID"];
            $statusId3 = \CIBlockPropertyEnum::GetList([], ["IBLOCK_ID" => $iblockId, "CODE" => "STATUS", "XML_ID" => "NEW"])->Fetch()["ID"];

            $checkActiveIpr = CIBlockElement::GetList(array(), ["IBLOCK_ID" => $iblockId, "ACTIVE" => "Y", "PROPERTY_SOTRUDNIK" => $arResult["User"]["ID"], "PROPERTY_STATUS" => [$statusId1, $statusId2, $statusId3]], false, [], ["ID", "NAME"])->fetch();
            if ($checkActiveIpr){?>
                <a class="bx-ipr-user-info-name"
                   onclick='BX.SidePanel.Instance.open("/company/personal/user/<?=$arResult["User"]["ID"]?>/ipr/show/<?=$checkActiveIpr["ID"]?>/", {width: 1600})'
                   style="font-size: 14px; font-weight: lighter; font-family: 'Open Sans';">
                    <?=Loc::getMessage("MAIN_UL_OPEN_IPR")?>
                </a>
            <?}
		}
		?></td>
		</tr>
		</table></div><?
	}
	else
	{
		if (
			strlen($arResult["User"]["DETAIL_URL"]) > 0
			&& $arResult["CurrentUserPerms"]["Operations"]["viewprofile"]
		)
		{
			?><a href="<?=$arResult["User"]["DETAIL_URL"]?>"<?=($arParams["SEO_USER"] == "Y" ? ' rel="nofollow"' : '')?> id="anchor_<?=$anchor_id?>" bx-tooltip-user-id="<?=$arResult["User"]["ID"]?>"><?=$arResult["User"]["NAME_FORMATTED"]?></a><?
		}
		elseif (strlen($arResult["User"]["DETAIL_URL"]) > 0 && !$arResult["bSocialNetwork"])
		{
			?><a href="<?=$arResult["User"]["DETAIL_URL"]?>"<?=($arParams["SEO_USER"] == "Y" ? ' rel="nofollow"' : '')?> id="anchor_<?=$anchor_id?>"><?=$arResult["User"]["NAME_FORMATTED"]?></a><?
		}
		else
		{
			?><?=$arResult["User"]["NAME_FORMATTED"]?><?
		}
		?><?=(strlen($arResult["User"]["NAME_DESCRIPTION"]) > 0 ? " (".$arResult["User"]["NAME_DESCRIPTION"].")": "")?><?
	}
}
?>