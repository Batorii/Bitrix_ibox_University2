<?
// подключим все необходимые файлы:
use Bitrix\Main\Entity\ExpressionField;
use Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\ORM\Fields\Relations\Reference;
use Bitrix\Main\ORM\Query\Join;
use IPR\CourcesRatingTable;
use Bitrix\Main\Config\Option;

require_once($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_admin_before.php"); // первый общий пролог


IncludeModuleLangFile($_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/ithive.ipr/install/admin/course_rating.php');
Loader::includeModule('learning');
Loader::includeModule('ithive.ipr');

//region проверка прав
global $USER;
$checkAccess = false;
if ($USER->IsAdmin()){
	$checkAccess = true;
} else {
	$resUserGroups = CUser::GetUserGroupList($USER->GetID());
	$groupRights = unserialize(Option::get("ithive.ipr", "ipr_rights", serialize([])));
	while ($arGroup = $resUserGroups->Fetch()) {
		if (in_array($arGroup["GROUP_ID"], $groupRights)) {
			$checkAccess = true;
			break;
		}
	}
}

if (!$checkAccess)
	$APPLICATION->AuthForm(Loc::getMessage("ACCESS_DENIED"));
//endregion

if ((int)$_REQUEST['COURSE_ID'] > 0)
{
	$sTableID = "course_rating"; // ID таблицы
	$lAdmin = new CAdminList($sTableID); // основной объект списка
// список в экземпляр класса CAdminResult
	$rsData = CCourse::GetList([], ['ID' => $_REQUEST['COURSE_ID']]);
	$rsData = new CAdminResult($rsData, $sTableID);

//region заголовки таблицы
	$lAdmin->AddHeaders([
		[
			"id" => "ID",
			"content" => "ID",
			"default" => true,
		],
		[
			"id" => 'NAME',
			"content" => Loc::getMessage("LABEL_COURSE"),
			"default" => true,
		],
		[
			"id" => 'LAST_VOTING_DATE',
			"content" => Loc::getMessage("LABEL_LAST_VOTING_DATE"),
			"default" => true,
		],
		[
			"id" => 'SORT',
			"content" => Loc::getMessage("LABEL_SORT"),
			"default" => true,
		],
		[
			"id" => 'ACTIVE',
			"content" => Loc::getMessage("LABEL_ACTIVE"),
			"default" => true,
		],
		[
			"id" => 'SCORE_AVG',
			"content" => Loc::getMessage("LABEL_SCORE_AVG"),
			"default" => true,
		],
		[
			"id" => 'COUNT',
			"content" => Loc::getMessage("LABEL_COUNT"),
			"default" => true,
		],
	]);
//endregion
//region получение оценок
	$rsRating = CourcesRatingTable::getList([
		'filter' => [
			'COURSE_ID' => $_REQUEST['COURSE_ID'],
		],
		'runtime' => [
			new ExpressionField('SCORE_AVG', 'AVG(%s)', ['SCORE']),
			new ExpressionField('COUNT', 'COUNT(%s)', ['USER_ID']),
			new ExpressionField('LAST_VOTING_DATE', 'MAX(%s)', ['VOTING_DATE']),
		],
		'select' => ['COURSE_ID', 'SCORE_AVG', 'COUNT', 'LAST_VOTING_DATE']
	]);
	$arData = [];
	while ($item = $rsRating->fetch())
	{
		$arData[$item['COURSE_ID']] = $item;
	}
//endregion

//region запись в таблицу
	if ($arRes = $rsData->NavNext(true, "f_"))
	{
		$row =& $lAdmin->AddRow($f_ID, $arRes);
		$row->AddViewField('ACTIVE', ($f_ACTIVE === 'Y') ? Loc::getMessage('YES') : Loc::getMessage('NO'));
		$row->AddViewField('LAST_VOTING_DATE', $arData[$f_ID]['LAST_VOTING_DATE']);
		$row->AddViewField('COUNT', '<a target="_blank" href="courses_rating.php?set_filter=Y&find_course='.$f_ID.'">'.$arData[$f_ID]['COUNT'].'</a>');
		$row->AddViewField('SCORE_AVG', round($arData[$f_ID]['SCORE_AVG'],1));

	}
//endregion
} else
{
	$error = true;
}
// установим заголовок страницы
$APPLICATION->SetTitle(Loc::getMessage('TITLE'));

require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_admin_after.php");

if ($error)
{
	$aContext = array(
		array(
			"ICON" => "btn_list",
			"TEXT" => Loc::getMessage("LEARNING_BACK_TO_ADMIN"),
			"LINK" => "learn_unilesson_admin.php?lang=" . LANG
				. '&PARENT_LESSON_ID=-1'
				. GetFilterParams("filter_"),
			"TITLE" => Loc::getMessage("LEARNING_BACK_TO_ADMIN")
		),
	);
	$context = new CAdminContextMenu($aContext);
	$context->Show();

	CAdminMessage::ShowMessage(Loc::getMessage("LABEL_ERROR"));
} else
{
//region вывод таблицы
	$lAdmin->DisplayList();
//endregion
}

?>

<?
// завершение страницы
require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/epilog_admin.php");
?>