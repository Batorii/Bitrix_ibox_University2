<?php

use Bitrix\Main\Error;
use Bitrix\Main\ErrorCollection;

use Bitrix\Main\Localization\Loc;
use \IPR\Position;

class PositionUsers extends \CBitrixComponent
{
	private ErrorCollection $errors;

	public function executeComponent()
	{
		\Bitrix\Main\UI\Extension::load("ui.icons");

		$positionId = $this->arParams['POSITION_ID'];
		$positionType= $this->arParams['TYPE'];

		$userIds = [];
		switch($positionType) {
			case "WORKING":
				$userIds = $this->getUsersWorkingInPosition($positionId);
				break;
			case "DEVELOPING":
				$userIds = $this->getUsersDevelopingInPosition($positionId);
				break;
		}
		$userIds = array_keys($userIds);
		$this->getUsersData($userIds);

		$this->arResult['columns'] = [
			[
				'id' => 'user',
				'name' => Loc::getMessage('EMPLOYEE'),
				'default' => true,
			],
			[
				'id' => 'department',
				'name' => Loc::getMessage('DEPARTMENT'),
				'default' => true
			]
		];
		$this->arResult['rows']=[];

		$i=0;
		foreach($this->arResult['USERS_DATA'] as $data)
		{
			$this->arResult['rows'][] = [
				'id'=>$i,
				'columns'=>[
					'user'=>$data['user'],
					'department'=>$data['department'],
				]
			];
			$i++;
		}


		$this->includeComponentTemplate();
	}

	public function getUsersData(array $userIds)
	{
		$result=[];

		\Bitrix\Main\Loader::includeModule("intranet");
		$structure = \CIntranetUtils::GetStructure();

		foreach($userIds as $userId)
		{
			$user = \CUser::GetByID($userId)->fetch();

			$background = '';
			if($user['PERSONAL_PHOTO']) $background = "background-image: url('".\CFile::GetPath($user["PERSONAL_PHOTO"])."')";
			$name = implode(" ", [$user['NAME'], $user['LAST_NAME']]);

//            $name='<div class="ui-user-row"><div class="ui-icon ui-icon-common-user feed-user-avatar"><i style="'.$background.'"></i></div><a href="/company/personal/user/'.$user['ID'].'/">'.$name.'</a></div>';


			$department ='';
			if(is_array($user['UF_DEPARTMENT']))
			{
				if($structure['DATA'][$user['UF_DEPARTMENT'][0]])
				{
					$department = $structure['DATA'][$user['UF_DEPARTMENT'][0]]['NAME'];
				}
			}
			elseif($user['UF_DEPARTMENT']!="")
			{
				if($structure['DATA'][$user['UF_DEPARTMENT']])
				{
					$department = $structure['DATA'][$user['UF_DEPARTMENT']]['NAME'];
				}
			}

			$result[] = [
				'user'=>$name,
				'department'=>$department
			];
		}



		$this->arResult['USERS_DATA'] = $result;
	}

	private function getUsersWorkingInPosition($positionId): array
	{
		\Bitrix\Main\Loader::includeModule("ipr");
		return Position::GetUsersInPosition($positionId);
	}

	private function getUsersDevelopingInPosition($positionId): array
	{
		\Bitrix\Main\Loader::includeModule("ipr");
		return Position::GetUsersDevelopForPosition($positionId);
	}
}