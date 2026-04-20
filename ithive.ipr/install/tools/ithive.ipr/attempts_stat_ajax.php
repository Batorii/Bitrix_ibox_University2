<?php

require_once($_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/prolog_before.php');
use \Bitrix\Main\Loader;
use \Bitrix\Main\Localization\Loc;
Loc::loadMessages(__FILE__);

global $USER;


if ($_REQUEST['id']) {

    $arrRes = array();
    $resStructure =  CIntranetUtils::GetStructure();

    foreach ($resStructure['TREE'] as $depId => $subsections){
        if ($depId == $_REQUEST['id']){
            foreach ($subsections as $subsectionId){
                $arrRes[$subsectionId] = $resStructure['DATA'][$subsectionId]['NAME'];
            }
        }
    }

    $enc_value = \Bitrix\Main\Web\Json::encode($arrRes, $options = null);
    echo $enc_value;
}

require_once($_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/prolog_before.php');