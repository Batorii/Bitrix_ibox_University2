<?
// подключим все необходимые файлы:
use Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\ORM\Fields\Relations\Reference;
use Bitrix\Main\ORM\Query\Join;
use IPR\CourcesRatingTable;
use Bitrix\Main\Config\Option;

require_once($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_admin_before.php"); // первый общий пролог



IncludeModuleLangFile($_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/ithive.ipr/install/admin/courses_rating.php');
IncludeModuleLangFile($_SERVER['DOCUMENT_ROOT'] . '/local/modules/ithive.ipr/install/admin/courses_rating.php');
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

$sTableID = "courses_rating"; // ID таблицы
$oSort = new CAdminSorting($sTableID, "ID", "desc"); // объект сортировки
$lAdmin = new CAdminList($sTableID, $oSort); // основной объект списка

//region фильтр
$FilterArr = array(
	"find",
	"find_id",
	'find_course',
	'find_user',
	'find_begin_date',
	'find_end_date',
    'find_score',
    'find_work_position'
);


$lAdmin->InitFilter($FilterArr);

$arFilter = [];
if ($find_id)
{
	$arFilter['ID'] = $find_id;
}
if ($find_course)
{
	$arFilter['COURSE_ID'] = $find_course;
}
if ($filter_user_type && $find_user)
{
	$arFilter[$filter_user_type] = $find_user;
}
if ($find_begin_date)
{
	$arFilter['>=VOTING_DATE'] = $find_begin_date.' 00:00';
}
if ($find_end_date)
{
	$arFilter['<=VOTING_DATE'] = $find_end_date.' 23:59';
}
if($find_work_position){
    $arFilter['USER_WORK_POSITION']=$find_work_position;
}
if($find_score){
	$arFilter['SCORE']=$find_score;
}
//endregion

//region обработка одиночных и групповых действий
if(($arID = $lAdmin->GroupAction()) && $POST_RIGHT=="W")
{
	// если выбрано "Для всех элементов"
	if($_REQUEST['action_target']=='selected')
	{
		$rsData = CourcesRatingTable::getList([
			'order' => [$by => $order],
			'filter' => $arFilter
		]);
		while ($arRes = $rsData->Fetch())
			$arID[] = $arRes['ID'];
	}
	foreach($arID as $ID)
	{
		if(strlen($ID)<=0)
			continue;
		$ID = IntVal($ID);

		switch($_REQUEST['action'])
		{
			case "delete":
				@set_time_limit(0);
				$DB->StartTransaction();
				if(!CourcesRatingTable::delete($ID))
				{
					$DB->Rollback();
					$lAdmin->AddGroupError(Loc::getMessage("ERROR_DELETE_RATING"), $ID);
				}
				$DB->Commit();
				break;
		}
	}
}
//endregion
//region получение оценок
$rsData = CourcesRatingTable::getList([
	'filter' => $arFilter,
	'order' => array($by => $order),
	'runtime' => [
		new Reference('USER', \Bitrix\Main\UserTable::class, Join::on('this.USER_ID', 'ref.ID'))
	],
	'select' => [
		'ID', 'USER_ID', 'VOTING_DATE', 'SCORE', 'COURSE_ID',
		'USER_NAME' => 'USER.NAME',
		'USER_LAST_NAME' => 'USER.LAST_NAME',
		'USER_LOGIN' => 'USER.LOGIN',
		'USER_WORK_POSITION' => 'USER.WORK_POSITION'
	]
]);
//endregion

// список в экземпляр класса CAdminResult
$rsData = new CAdminResult($rsData, $sTableID);

//region навигация
$rsData->NavStart();
$lAdmin->NavText($rsData->GetNavPrint(GetMessage("rub_nav")));
//endregion
//region заголовки таблицы
$lAdmin->AddHeaders([
	[
		"id" => "ID",
		"content" => "ID",
		'sort' => 'ID',
		"default" => true,
	],
	[
		"id" => 'STUDENT',
		"content" => Loc::getMessage("LABEL_STUDENT"),
		'sort' => 'USER_ID',
		"default" => true,
	],
	[
		"id" => 'WORK_POSITION',
		"content" => Loc::getMessage("LABEL_WORK_POSITION"),
		'sort' => 'USER_WORK_POSITION',
		"default" => true,
	],
	[
		"id" => 'COURSE',
		"content" => Loc::getMessage("LABEL_COURSE"),
		'sort' => 'COURSE_ID',
		"default" => true,
	],
	[
		"id" => 'VOTING_DATE',
		"content" => Loc::getMessage("LABEL_VOTING_DATE"),
		'sort' => 'VOTING_DATE',
		"default" => true,
	],
	[
		"id" => 'SCORE',
		"content" => Loc::getMessage("LABEL_SCORE"),
		'sort' => 'SCORE',
		"default" => true,
	],
]);
//endregion
//region получение курсов
$courses = [];
$rsCourses = CCourse::GetList();
while ($course = $rsCourses->Fetch())
{
	$courses[$course['ID']] = $course['NAME'];
}
//endregion
//region запись в таблицу
while ($arRes = $rsData->NavNext(true, "f_")):

	// создаем строку. результат - экземпляр класса CAdminListRow
	$row =& $lAdmin->AddRow($f_ID, $arRes);
	$row->AddViewField('STUDENT', '[<a href="user_edit.php?lang=' . LANG . '&ID=' . $f_USER_ID . '" title="' . 'Перейти к редактированию профиля' . '">' . $f_USER_ID . '</a>] (' . $f_USER_LOGIN . ') ' . $f_USER_LAST_NAME . ' ' . $f_USER_NAME);
	$row->AddViewField('COURSE', $courses[$f_COURSE_ID]);
	$row->AddViewField('WORK_POSITION', $f_USER_WORK_POSITION);
	$row->AddViewField('VOTING_DATE', $f_VOTING_DATE);
// сформируем контекстное меню
	$arActions = Array();

	// редактирование элемента
	$arActions[] = array(
		"ICON"=>"edit",
		"DEFAULT"=>true,
		"TEXT"=>Loc::getMessage("LABEL_EDIT"),
		"ACTION"=>$lAdmin->ActionRedirect("perfmon_row_edit.php?lang=ru&table_name=ipr_courses_rating&pk%5BID%5D=".$f_ID)
	);

	// удаление элемента
	if ($POST_RIGHT>="W")
		$arActions[] = array(
			"ICON"=>"delete",
			"TEXT"=>Loc::getMessage("LABEL_DELETE"),
			"ACTION"=>"if(confirm('".Loc::getMessage("LABEL_DELETE_STEP2")."')) ".$lAdmin->ActionDoGroup($f_ID, "delete")
		);

	// вставим разделитель
	$arActions[] = array("SEPARATOR"=>true);

	// если последний элемент - разделитель, почистим мусор.
	if(is_set($arActions[count($arActions)-1], "SEPARATOR"))
		unset($arActions[count($arActions)-1]);

	// применим контекстное меню к строке
	$row->AddActions($arActions);
endwhile;
//endregion
// region резюме таблицы
$lAdmin->AddFooter(
	array(
		array("title"=>Loc::getMessage("MAIN_ADMIN_LIST_SELECTED"), "value"=>$rsData->SelectedRowsCount()), // кол-во элементов
		array("counter"=>true, "title"=>Loc::getMessage("MAIN_ADMIN_LIST_CHECKED"), "value"=>"0"), // счетчик выбранных элементов
	)
);
//endregion
// region групповые действия
$lAdmin->AddGroupActionTable(Array(
	"delete"=>Loc::getMessage("LABEL_DELETE"), // удалить выбранные элементы
));
//endregion
//добавляет "шестеренку" с экспортом и выбором столбцов
$lAdmin->AddAdminContextMenu();
//проверяет тип вывода (excel, ajax)
$lAdmin->CheckListMode();

// установим заголовок страницы
$APPLICATION->SetTitle(Loc::getMessage("TITLE"));

require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_admin_after.php");

//region вывод фильтра
$oFilter = new CAdminFilter(
	$sTableID . "_filter",
	array(
		"ID",
		Loc::getMessage("LABEL_WORK_POSITION"),
		Loc::getMessage("LABEL_SCORE"),
		Loc::getMessage("LABEL_COURSE"),
		Loc::getMessage("LABEL_STUDENT"),
		Loc::getMessage("LABEL_VOTING_DATE"),
	)
);
?>
	<form name="find_form" method="get" action="<? echo $APPLICATION->GetCurPage(); ?>">
		<? $oFilter->Begin(); ?>
		<tr>
			<td><?= "ID" ?>:</td>
			<td>
				<input type="text" name="find_id" size="47" value="<? echo htmlspecialchars($find_id) ?>">
			</td>
		</tr>
		<tr>
            <td><?= Loc::getMessage("LABEL_WORK_POSITION") ?>:</td>
            <td>
                <input type="text" name="find_work_position" size="47" value="<? echo htmlspecialchars($find_work_position) ?>">
            </td>
        </tr>
        <tr>
            <td><?= Loc::getMessage("LABEL_SCORE") ?>:</td>
            <td>
                <input type="text" name="find_score" size="47" value="<? echo htmlspecialchars($find_score) ?>">
            </td>
        </tr>
		<tr>
			<td>
				<?=Loc::getMessage("LABEL_COURSE")?>:
			</td>
			<td>
				<select name="find_course">
					<option value=""><?= Loc::getMessage("EMPTY_OPTION") ?></option>
					<? foreach ($courses as $id => $name): ?>
						<option value="<?= $id ?>"
							<? if ($id == $find_course)
							{
								echo 'selected';
							} ?>
						><?= $name ?></option>
					<? endforeach; ?>
				</select>
			</td>
		</tr>
		<tr>
			<td><?=Loc::getMessage("LABEL_STUDENT")?>:</td>
			<td>
				<input type="text" name="find_user" value="<? echo htmlspecialcharsbx($find_user) ?>" size="25">

				<?= SelectBoxFromArray(
					"filter_user_type",
					array(
						"reference" => array(
							Loc::getMessage("FILTER_LOGIN"),
							Loc::getMessage("FILTER_LAST_NAME"),
							"ID",
							Loc::getMessage("FILTER_NAME")
						),
						"reference_id" => array(
							"USER_LOGIN",
							"USER_LAST_NAME",
							"USER_ID",
							"USER_NAME",
						)
					),
					$filter_user_type,
					"",
					""
				); ?>

			</td>
		</tr>
		<tr>
			<td><?=Loc::getMessage("LABEL_VOTING_DATE")?>:</td>
			<td>
				<?php echo CalendarPeriod('find_begin_date', $find_begin_date, 'find_end_date', $find_end_date, 'find_form', 'Y'); ?>
			</td>
		</tr>
		<?
		$oFilter->Buttons(array("table_id" => $sTableID, "url" => $APPLICATION->GetCurPage(), "form" => "find_form"));
		$oFilter->End();
		?>
	</form>

<?
//endregion
//region вывод таблицы
$lAdmin->DisplayList();
//endregion
?>

<?
// завершение страницы
require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/epilog_admin.php");
?>