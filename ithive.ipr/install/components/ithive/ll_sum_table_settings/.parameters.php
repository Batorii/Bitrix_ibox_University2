<?php if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();

$arComponentParameters = array(
	"GROUPS" => array(
	),
	"PARAMETERS" => array(
		"USER_GROUP_ID" => array(
			"PARENT" => "BASE",
			"NAME" => GetMessage('LL_SUM_TABLE_USER_GROUP_ID'),
			"TYPE" => "TEXT"
		),
        "DEPS_COUNT" => array(
            "PARENT" => "BASE",
            "NAME" => GetMessage('LL_SUM_TABLE_DEPS_COUNT'),
            "TYPE" => "TEXT",
            "DEFAULT" => 20
        ),
		"CACHE_TIME" => array("DEFAULT" => 3600),
	)
);