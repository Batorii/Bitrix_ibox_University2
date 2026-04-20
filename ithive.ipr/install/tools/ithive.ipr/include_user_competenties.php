<?
require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php");
use Bitrix\Main\Localization\Loc;
use IPR\Action;
use Bitrix\Main\Application;

Loc::loadMessages($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/ithive.ipr/tools/ithive.ipr/include_user_competenties.php");
global $USER;
CModule::IncludeModule('ithive.ipr');
$request = Application::getInstance()->getContext()->getRequest();
$userId = $request->getPost("user_id");
//Получаем данные о пользователе
$filter = array(
    "ID_EQUAL_EXACT" => $userId
);
$params = array(
    "FIELDS" => array('ID', 'LOGIN', 'EMAIL', 'NAME', 'SECOND_NAME', 'LAST_NAME', 'WORK_POSITION', 'PERSONAL_GENDER',
        'WORK_PHONE', 'WORK_COMPANY', 'WORK_DEPARTMENT', 'PERSONAL_PROFESSION', 'WORK_NOTES', 'WORK_PROFILE'
    ),
    "SELECT" => array("UF_*")
);
$rsUser = \CUser::GetList(($by = "id"), ($order = "asc"), $filter, $params)->fetch();

//Формирование массива с информацией о компетенциях
if (is_array($rsUser["UF_COMPETENTIES"]) && count($rsUser["UF_COMPETENTIES"]) ||
    is_array($rsUser["UF_COMP_SUPPORT"]) && count($rsUser["UF_COMP_SUPPORT"])) {

    if (empty($rsUser["UF_COMP_SUPPORT"])) $rsUser["UF_COMP_SUPPORT"] = array();
    $arCompetentiesIds = array_merge($rsUser["UF_COMPETENTIES"], $rsUser["UF_COMP_SUPPORT"]);
    CModule::IncludeModule('iblock');

    $dbIblock = CIBlock::GetList(array(), array("ID" => \Bitrix\Main\Config\Option::get("ithive.ipr", "ipr_iblock_competenties")), true);
    if ($arIblock = $dbIblock->Fetch())
        $competentiesIblockId = $arIblock["ID"];

    if ($competentiesIblockId) {
        $arFilter = array("IBLOCK_ID" => $competentiesIblockId, "ID" => $arCompetentiesIds);
        $arSelect = array("ID", "NAME", "IBLOCK_SECTION_ID");
        $res = CIBlockElement::GetList(array(), $arFilter, false, array(), $arSelect);
        $arSectionsCompitations = array();
        while ($arFields = $res->GetNext()) {
            $arCompetenties["ELEMENTS"][$arFields["IBLOCK_SECTION_ID"]][$arFields["ID"]] = $arFields["NAME"];
            //$arCompetenties["SECTIONS"][$arFields["IBLOCK_SECTION_ID"]] = $arFields["IBLOCK_SECTION_ID"];
            $arSectionsCompitations[$arFields["IBLOCK_SECTION_ID"]] = $arFields["IBLOCK_SECTION_ID"];
        }

        if (!empty($arSectionsCompitations)) {
            $arFilter = array("IBLOCK_ID" => $competentiesIblockId, "ID" => $arCompetenties["SECTIONS"]);
            $arSelect = array("ID", "NAME");
            $rsSect = CIBlockSection::GetList(array("SORT" => "ASC"), $arFilter, false, $arSelect, false);

            while ($arSect = $rsSect->GetNext()) {
                $arCompetenties["SECTIONS"][$arSect["ID"]] = $arSect["NAME"];
            }
        }

        $rsUser["COMPETENTIES"] = $arCompetenties;
    }
}

//Вывод блока с имеющимися компетенциями
if (is_array($rsUser["COMPETENTIES"]) && count($rsUser["COMPETENTIES"])) {

    if (is_array($rsUser["UF_COMPETENTIES"]) && count($rsUser["UF_COMPETENTIES"])) {
		?>
        <div class="intranet-user-profile-column-block">
        <div class="intranet-user-profile-column-block-title">
			<?= Loc::getMessage('AVAILABLE_COMPETENCES') ?>
			<? if (Action::checkUserIPRGroupOrAdmin()): ?>
                <span class="ui-entity-editor-header-title-edit-icon"
                      onclick="BX.SidePanel.Instance.open('/company/personal/user/<?= $userId . "/ipr/competenties_edit/" ?>', { width: 800 });"
                ></span>
			<?endif; ?>
        </div>
        <div class="intranet-user-profile-container-body">
			<?
			foreach ($rsUser["COMPETENTIES"]["SECTIONS"] as $sid => $sname)
			{
				$flag = false;
				if (is_array($rsUser["COMPETENTIES"]["ELEMENTS"][$sid]))
				{
					foreach ($rsUser["COMPETENTIES"]["ELEMENTS"][$sid] as $eid => $ename)
					{

						if (!in_array($eid, $rsUser["UF_COMPETENTIES"])) continue;
						$flag = true;
						break;
					}
				}
				if ($flag)
				{
					?>
                    <div class="wrap-ipr">
                    <div class="competenties-group-name" id="section_<?= $sid ?>"><?= $sname ?>
                        <div class="right-block-for-icon">
                            <div class="right-icon-for-competenties"></div>
                        </div>
                    </div>
					<?
					foreach ($rsUser["COMPETENTIES"]["ELEMENTS"][$sid] as $eid => $ename)
					{
						if (!in_array($eid, $rsUser["UF_COMPETENTIES"])) continue;
						?><a href="/university/competenties/<?= $eid ?>/"
                             class="competenties-name hide"
                             data-section-id="section_<?= $sid ?>" target="_blank"><i class="fa fa-check"
                                                                                      aria-hidden="true"></i> <?= $ename ?>
                        </a><?
					}
					?></div><?
				}
			}
			?>
        </div>
        </div><?
    }

    if (is_array($rsUser["UF_COMP_SUPPORT"]) && count($rsUser["UF_COMP_SUPPORT"])) {
        ?>
        <div class="intranet-user-profile-column-block">
        <div class="intranet-user-profile-column-block-title">
            <?=Loc::getMessage('SUPPORT_FOR_COMPETENCIES')?>
			<? if (Action::checkUserIPRGroupOrAdmin()): ?>
                <span class="ui-entity-editor-header-title-edit-icon"
                      onclick="BX.SidePanel.Instance.open('/company/personal/user/<?= $userId . "/ipr/competenties_edit/" ?>', { width: 800 });"
                ></span>
			<?endif; ?>
        </div>
        <div class="intranet-user-profile-container-body">
            <?
            foreach ($rsUser["COMPETENTIES"]["SECTIONS"] as $sid => $sname) {
                $flag = false;
                if (is_array($rsUser["COMPETENTIES"]["ELEMENTS"][$sid])) {
                    foreach ($rsUser["COMPETENTIES"]["ELEMENTS"][$sid] as $eid => $ename) {
                        if (!in_array($eid, $rsUser["UF_COMP_SUPPORT"])) continue;
                        $flag = true;
                        break;
                    }
                }
                if ($flag) {
                    ?>
                    <div class="wrap-ipr">
                        <div class="competenties-group-name" id="section_<?= $sid ?>"><?= $sname ?>:
                            <div class="right-block-for-icon">
                                <div class="right-icon-for-competenties"></div>
                            </div>
                        </div><?
                        foreach ($rsUser["COMPETENTIES"]["ELEMENTS"][$sid] as $eid => $ename) {
                            if (!in_array($eid, $rsUser["UF_COMP_SUPPORT"])) continue;
                            ?><a href="/university/competenties/<?= $eid ?>/"
                                 class="competenties-name hide"
                                 data-section-id="section_<?= $sid ?>" target="_blank"><i class="fa fa-check"
                                                                                          aria-hidden="true"></i> <?= $ename ?>
                            </a><?
                        } ?>
                    </div>
                    <?
                }
            }
            ?>
        </div>
        </div><?
    }
}