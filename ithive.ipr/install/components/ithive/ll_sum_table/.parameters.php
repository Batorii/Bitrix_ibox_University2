<?php if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();

$arComponentParameters = array(
	"GROUPS" => array(
	),
	"PARAMETERS" => array(
		"HEAD_DEP_ID" => array(
			"PARENT" => "BASE",
			"NAME" => GetMessage('LL_SUM_TABLE_HEAD_DEP_ID'),
			"TYPE" => "TEXT"
		),
		"USER_GROUP_ID" => array(
			"PARENT" => "BASE",
			"NAME" => GetMessage('LL_SUM_TABLE_USER_GROUP_ID'),
			"TYPE" => "TEXT"
		),
        "USER_COUNT" => array(
            "PARENT" => "BASE",
            "NAME" => GetMessage('LL_SUM_TABLE_USER_COUNT'),
            "TYPE" => "TEXT",
            "DEFAULT" => 20
        ),
		"CACHE_TIME" => array("DEFAULT" => 3600),
	)
);