<?php
require_once($_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php');

use \Bitrix\Main\Localization\Loc;

Loc::loadMessages(__FILE__);

global $USER;

CModule::IncludeModule('ithive.ipr');
CModule::IncludeModule('iblock');

$request = \Bitrix\Main\Application::getInstance()->getContext()->getRequest()->toArray();

CIBlockElement::Delete($request['template_id']);

die;
