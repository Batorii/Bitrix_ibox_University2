<?php
require_once($_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/prolog_before.php');

use Bitrix\Main\Application;

$request = Application::getInstance()->getContext()->getRequest();
$params = $request->getPostList()->toArray();

$APPLICATION->IncludeComponent(
    'bitrix:ui.sidepanel.wrapper',
    '',
    [
        'POPUP_COMPONENT_NAME' => 'ithive:ipr.add.competence.action',
        'POPUP_COMPONENT_TEMPLATE_NAME' => 'eventdata',
        'USE_UI_TOOLBAR' => 'Y',
        'POPUP_COMPONENT_PARAMS' => [
            'PROGRAM_ID' => $params['programId'],
            'ACTION_CODE' => 'eventdata',
            'EVENT_ID' => $params['eventId']
        ]
    ]
);