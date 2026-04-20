<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();

$arComponentParameters = array(
	"GROUPS" => array(
        "JS_OPT_TITLE" => array(
            "NAME" => GetMessage('JS_OPT_TITLE')
        )
	),
	"PARAMETERS" => array(
        'JS_OPT_SCALE' => array(
            'PARENT' => 'JS_OPT_TITLE',
            'NAME' => GetMessage('JS_OPT_SCALE'),
            'TYPE' => 'STRING',
            'DEFAULT' => '1'
        ),
		"SEF_MODE" => Array(
			"positions_list" => array(
				"NAME" => GetMessage("POSITIONS_LIST"),
				"DEFAULT" => "ku/positions/",
				"VARIABLES" => array(),
			),
			"positions_detail" => array(
				"NAME" => GetMessage("POSITIONS_DETAIL"),
				"DEFAULT" => "ku/positions/#ELEMENT_ID#/",
				"VARIABLES" => array(),
			),
			"positions_edit" => array(
				"NAME" => GetMessage("POSITIONS_DETAIL_EDIT"),
				"DEFAULT" => "ku/positions/edit/#ELEMENT_ID#/",
				"VARIABLES" => array(),
			),

			"positions_copy" => array(
				"NAME" => GetMessage("POSITIONS_DETAIL_COPY"),
				"DEFAULT" => "ku/positions/copy/#ELEMENT_ID#/",
				"VARIABLES" => array(),
			),
		),
	),
);
?>
