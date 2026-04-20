<?php

use Bitrix\Main\Error;
use Bitrix\Main\ErrorCollection;

use Bitrix\Main\Localization\Loc;

class AssessmentAlert extends \CBitrixComponent
{
    private ErrorCollection $errors;

    public function executeComponent()
    {
        $this->processParams();
        if (!$this->errors->isEmpty()) {
            $this->printErrors();
        } else {
            $this->includeComponentTemplate();
        }
    }

	public function onPrepareComponentParams($arParams)
	{
		$this->errors = new ErrorCollection();
		$this->arParams = $arParams;
		return $this->arParams;
	}

	private function processParams()
	{
//        if (!$this->arParams['TITLE']) {
//            $this->errors->setError(new Error(Loc::getMessage('ERROR_NOT_SET_TITLE')));
//        }
//        if (!$this->arParams['DESCRIPTION']) {
//            $this->errors->setError(new Error(Loc::getMessage('ERROR_NOT_SET_DESCRIPTION')));
//        }
        if (!$this->arParams['BORDER_COLOR']) {
            $this->arParams['BORDER_COLOR'] = '#FFB23E';
        }
	}

    private function printErrors()
	{
		foreach ($this->errors as $error)
		{
			ShowError($error->getMessage());
		}
	}
}