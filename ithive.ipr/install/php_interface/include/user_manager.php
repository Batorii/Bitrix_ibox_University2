<?
use \Bitrix\Main\Loader;

/**
 * Ищем руководителя(ей) сотрудника, только из
    определенного числа подразделений, в которых может
    состоять сотрудник (например только из коммерческих)
    Берем первого из найденных
    И не учитываем отсутствие руководителей
 * @param int | $userId
 * @return int | $managerId
 * @throws \Bitrix\Main\LoaderException
 */
function getUsersManagerCustom($userId) {
    Loader::includeModule("intranet");

    if(!$userId)
        $userId = $GLOBALS["USER"]->GetID();

    $depts = CIntranetUtils::GetUserDepartments($userId);

    $arManagers = array_keys(CIntranetUtils::GetDepartmentManager($depts, $userId, true));

    return $arManagers[0];
}