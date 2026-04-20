<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true)
{
	die();
}

use Bitrix\Landing\Site\Type;
use \IPR\API\Course\Provider\CourseLessonsProvider;

\CBitrixComponent::includeComponentClass('bitrix:landing.base');

class LandingSelector extends LandingBaseComponent
{
	/**
	 * Base executable method.
	 * @return void
	 */
	public function executeComponent()
	{
        \Bitrix\Main\Loader::includeModule('learning');

        if($this->arParams['COURSE_ID']) {
            $this->arResult['ITEMS'] = \CLearnCacheOfLessonTreeComponent::GetData($this->arParams['COURSE_ID']);
        }

        parent::executeComponent();
	}
}
