<?php if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();

use Bitrix\Main\ArgumentException;
use Bitrix\Main\Config\Option;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\ObjectPropertyException;
use Bitrix\Main\SystemException;
use Bitrix\Tasks\Internals\Task\TemplateTable;
use IPR\Competency;
use Bitrix\Main\Loader;
use Bitrix\Main\Application;
use Bitrix\Iblock\PropertyEnumerationTable;
use Bitrix\Iblock\PropertyTable;
use Bitrix\Main\Web\Json;
use ITHive\Assessment360\Action;

Loader::includeModule("tasks");
Loader::includeModule("iblock");
Loader::includeModule("highloadblock");
if (!CModule::IncludeModule('ithive.ipr')) return;

global $USER, $APPLICATION;
$request = Application::getInstance()->getContext()->getRequest();
$request = $request->getPostList();

if($request['ACTION']=="save")
{
    $result = array();
    if(empty($request['NAME'])) {
        $result['fields'][] = 'NAME';
        $result['text'][] = Loc::getMessage('ERROR_REQUIRED_FIELD_NAME');
    }

    if(empty($request['IBLOCK_SECTION'])) {
        $result['fields'][] = 'IBLOCK_SECTION';
        $result['text'][] = Loc::getMessage('ERROR_REQUIRED_FIELD_IBLOCK_SECTION');
    }

    if(!empty($result)) {
        $APPLICATION->RestartBuffer();
        header('Content-Type: application/json');
        $result['isSuccess'] = false;
        echo Json::encode($result);
        die();
    }

    //get picture data
    if($request['PICTURE_del']=='Y')
    {
        $picture=['del' => 'Y'];
    }
    else
    {
        $picture=[];
        if(is_array($request['PICTURE']))
        {
            $arFile = \Bitrix\Main\UI\FileInput::prepareFile($_REQUEST['PICTURE']);
            $arFile['MODULE_ID']="ithive.ipr";
            if (isset($arFile['tmp_name']) && !file_exists($arFile['tmp_name']))
            {
                $tmpFilesDir = \CTempFile::GetAbsoluteRoot();
                $arFile['tmp_name'] = $tmpFilesDir . $arFile['tmp_name'];
            }

            if (!file_exists($_SERVER['DOCUMENT_ROOT'] . '/upload/ithive.ipr')) mkdir($_SERVER['DOCUMENT_ROOT'] . '/upload/ithive.ipr');
            $pictureID = \CFile::SaveFile($arFile, 'ithive.ipr', true);

            if($pictureID)
            {
                $path = \CFile::GetByID($pictureID)->fetch();

                if(!$path["SRC"]) {
                    $path = $_SERVER["DOCUMENT_ROOT"] . '/upload/' . $path['SUBDIR'] . '/' . $path['FILE_NAME'];
                    $picture = \CFile::MakeFileArray($path);
                }else{
                    $picture = \CFile::MakeFileArray($path["SRC"]);
                }
            }
        }
    }

    //save form

    $iblockID = (int)Option::get("ithive.ipr", "ipr_iblock_competenties", 0);
    $indicators = [];
    foreach($request['INDICATOR_VALUE'] as $key=>$val)
    {
        $indicators[] = ['VALUE'=>$val, 'DESCRIPTION'=>$request['INDICATOR_DESCRIPTION'][$key]];
    }


    $property_points_yes = 0;
    $rows = \CIBlockPropertyEnum::GetList([], ["IBLOCK_ID"=>$iblockID, "CODE"=>"INDICATORS_ENABLE_POINTS", "XML_ID"=>"indicators_enable_balls"]);
    if($row = $rows->GetNext())
    {
        $property_points_yes = $row['ID'];
    }

    $property_multiple_yes = 0;
    $rows = \CIBlockPropertyEnum::GetList([], ["IBLOCK_ID"=>$iblockID, "CODE"=>"INDICATORS_MULTIPLE_SELECT", "XML_ID"=>"indicators_multiple_select"]);
    if($row = $rows->GetNext())
    {
        $property_multiple_yes = $row['ID'];
    }

    $property_scale_yes = 0;
    $rows = \CIBlockPropertyEnum::GetList([], ["IBLOCK_ID"=>$iblockID, "CODE"=>"INDICATORS_SCALE_SCORE", "XML_ID"=>"indicators_scale_score"]);
    if($row = $rows->GetNext())
    {
        $property_scale_yes = $row['ID'];
    }


    $arProperties = [
        'ICON_CODE'=>$request['ICON_CODE'],
        'ICON_COLOR'=>$request['ICON_COLOR'],
        'INDICATORS'=>$indicators,
        'INDICATORS_ENABLE_POINTS'=>($request['INDICATORS_ENABLE_POINTS']=="on" ? $property_points_yes : ''),
        'INDICATORS_MULTIPLE_SELECT'=>($request['INDICATORS_MULTIPLE_SELECT']=="on" ? $property_multiple_yes : ''),
        'INDICATORS_SCALE_SCORE' =>($request['INDICATORS_SCALE_SCORE']=="on" ? $property_scale_yes : ''),
        'REQ_COUR'=>$request['COURSE_REQUIRED_ID'],
        'RECOM_COUR'=>$request['COURSE_OPTIONAL_ID'],
        'TASK_TEMPLATES' => $request['TASK_TEMPLATE_ID']
    ];
    $arFields = [
        'MODIFIED_BY'=>$USER->GetID(),
        'NAME'=>$request['NAME'],
        'IBLOCK_SECTION'=>$request['IBLOCK_SECTION'],
        'PREVIEW_TEXT'=>$request['DESCRIPTION'],
        //'PREVIEW_PICTURE'=> \CFile::GetById($pictureID),
        //'DETAIL_PICTURE'=>\CFile::GetById($pictureID),
        'PREVIEW_PICTURE'=> $picture,
        'DETAIL_PICTURE'=>$picture,
    ];
//    region for win-1251 portals
    $stringFields = ['NAME', 'PREVIEW_TEXT'];
    foreach ($stringFields as $field){
        $value = $arFields[$field];
        if(mb_detect_encoding($value) !== LANG_CHARSET){
            $arFields[$field] = iconv(mb_detect_encoding($value), LANG_CHARSET, $value);
        }
    }
//    endregion for win-1251 portals
    $el = new \CIBlockElement;

    if($request['ID']>0)
    {
        $el->Update($request['ID'], $arFields);
        \CIBlockElement::SetPropertyValuesEx($request['ID'], $iblockID, $arProperties);
        $arParams["ID"] = $request['ID'];
    }
    else
    {
        $iblockID = (int)Option::get("ithive.ipr", "ipr_iblock_competenties", 0);
        $arFields['IBLOCK_ID']=$iblockID;
        $elementID = $el->Add($arFields);
        \CIBlockElement::SetPropertyValuesEx($elementID, false, $arProperties);
        $arParams['ID'] = $elementID;

    }

    //save new
    $iblockID = (int)Option::get("ithive.ipr", "ipr_iblock_activity", 0);
    CompetenceComponentHelper::removeFromAllElements($arParams['ID'], $iblockID, 'REQUIRED');
    CompetenceComponentHelper::addToElements($arParams['ID'], $iblockID, 'REQUIRED', $request['EVENT_REQUIRED_ID']);
    CompetenceComponentHelper::removeFromAllElements($arParams['ID'], $iblockID, 'RECOMMENDED');
    CompetenceComponentHelper::addToElements($arParams['ID'], $iblockID, 'RECOMMENDED', $request['EVENT_OPTIONAL_ID']);
    $iblockID = (int)Option::get("ithive.library", "library_iblock_library", 0);
    CompetenceComponentHelper::removeFromAllElements($arParams['ID'], $iblockID, 'REQUIRED');
    CompetenceComponentHelper::addToElements($arParams['ID'], $iblockID, 'REQUIRED', $request['LIBRARY_REQUIRED_ID']);
    CompetenceComponentHelper::removeFromAllElements($arParams['ID'], $iblockID, 'RECOMMENDED');
    CompetenceComponentHelper::addToElements($arParams['ID'], $iblockID, 'RECOMMENDED', $request['LIBRARY_OPTIONAL_ID']);
    $iblockID = (int)Option::get("ithive.ipr", "ipr_iblock_works_development", 0);
    CompetenceComponentHelper::removeFromAllElements($arParams['ID'], $iblockID, 'REQUIRED');
    CompetenceComponentHelper::addToElements($arParams['ID'], $iblockID, 'REQUIRED', $request['ACTION_REQUIRED_ID']);
    CompetenceComponentHelper::removeFromAllElements($arParams['ID'], $iblockID, 'RECOMMENDED');
    CompetenceComponentHelper::addToElements($arParams['ID'], $iblockID, 'RECOMMENDED', $request['ACTION_OPTIONAL_ID']);

    if(empty($result)) {
        $APPLICATION->RestartBuffer();
        header('Content-Type: application/json');
        if ($request['FROM_LIST']) {
            $redirectUrn = '/university/competenties/';
        } else {
            $redirectUrn = CComponentEngine::MakePathFromTemplate($arParams['COMP_ELEMENT_URL'], array('element_id' => $arParams['ID']));
        }
        $result = array(
            'isSuccess' => true,
            'redirectUrn' => $redirectUrn,
        );
        echo Json::encode($result);
        die();
    }
}
else
{
    //show form
}


$userId = $USER->GetID();
$rsUser = CUser::GetByID($userId)->fetch();
$arResult['USER_ID'] = $userId;
$arResult['COMPETENCE_IBLOCK_ID'] = intval(Option::get("ithive.ipr", "ipr_iblock_competenties", 0));
$arResult['ELEMENT'] = \IPR\Competency::GetByID($arParams['ID']);
if(!$arResult['ELEMENT']['ID'])
{
    $default_icon_color=[];
    $default_level=[];

    $iblockID = intval(Option::get("ithive.ipr", "ipr_iblock_competenties", 0));
    $connection = Application::getConnection();
    $dbType = $connection->getType();
    $rand = 'RAND';
    if ($dbType === 'pgsql') {
        $rand  = 'RANDOM';
    }
    if($iblockID > 0) {
        $resProperty = PropertyEnumerationTable::getList(array(
            'order' => array('RAND'=>'ASC'),
            'filter' => array(
                'FIELD_PROPERTY_CODE' => 'ICON_COLOR',
                'FIELD_PROPERTY_IBLOCK_ID' => $iblockID
            ),
            'select' => array(
                '*',
                'FIELD_PROPERTY_CODE' => 'FIELD_PROPERTY.CODE',
                'FIELD_PROPERTY_IBLOCK_ID' => 'FIELD_PROPERTY.IBLOCK_ID'
            ),
            'limit' => 1,
            'runtime' => array(
                'RAND' => array(
                    'data_type' => 'float',
                    'expression' => array("$rand()")
                ),
                'FIELD_PROPERTY' => array(
                    'data_type' => PropertyTable::class,
                    'reference' => [
                        '=this.PROPERTY_ID' => 'ref.ID',
                    ],
                )
            ),
        ));
        if($arProperty = $resProperty->fetch()) {
            $default_icon_color = array(
                'VALUE_XML_ID' => $arProperty['XML_ID'],
                'VALUE_ENUM_ID' => $arProperty['ID']
            );
        }
    }

    $properties = \CIBlockPropertyEnum::GetList(["ID"=>"DESC"], ["DEF"=>"Y", "IBLOCK_ID"=>intval(Option::get("ithive.ipr", "ipr_iblock_competenties", 0)), "CODE"=>"LEVEL"]);
    if($property = $properties->GetNext())
    {
        $default_level = ['VALUE'=>$property['VALUE'], 'VALUE_ENUM_ID'=>$property['ID']];
    }
    $arResult['ELEMENT']=['ID'=>$arParams['ID'], 'PROPERTIES'=>['ICON_COLOR'=>$default_icon_color, 'LEVEL'=>$default_level]];

}
$arResult['ELEMENT_SECTIONS'] = [];

if($arParams['ID']>0)
{
    CModule::IncludeModule('iblock');
    $rows = CIBlockElement::GetElementGroups($arParams['ID'], true);
    while($row = $rows->Fetch())
    {
        $arResult['ELEMENT_SECTIONS'][]=['ID'=>$row['ID'], 'NAME'=>$row['NAME']];
    }
}

$arResult['DATA'] = CompetenceComponentHelper::getData($arParams['ID'], $arResult['ELEMENT']);
$arResult['DATA']['ASSESSMENT_SCALE'] = CompetenceComponentHelper::getAssessmentScale();

$this->IncludeComponentTemplate();

class CompetenceComponentHelper
{
    public static function getData($competenceID, $competenceData)
    {
        $result = [];
        $result['COMPETENCES'] = self::getCompetences();
        $result['SELECT_INDICATORS'] = self::addIndicatorsDataForCompetenceList([$competenceData['ID']]);
        $result['ICON_CODES'] = self::getIconCodes();
        $result['ICON_COLORS'] = self::getIconColors();
        $result['ICON_COLORS_RGB'] = self::getIconColorsRgb();
        $result['INDICATORS'] = self::getIndicators();

        $result['ACTION_EVENTS_REQUIRED'] = self::getActionEventsRequired($competenceID);
        $result['ACTION_EVENTS_OPTIONAL'] = self::getActionEventsOptional($competenceID);
        $result['ACTION_LIBRARY_REQUIRED'] = self::getActionLibraryRequired($competenceID);
        $result['ACTION_LIBRARY_OPTIONAL'] = self::getActionLibraryOptional($competenceID);
        $result['ACTION_COURSE_REQUIRED'] = self::getActionCourseRequired($competenceData);
        $result['ACTION_COURSE_OPTIONAL'] = self::getActionCourseOptional($competenceData);
        $result['ACTION_ACTIONS_REQUIRED'] = self::getActionActionsRequired($competenceID);
        $result['ACTION_ACTIONS_OPTIONAL'] = self::getActionActionsOptional($competenceID);
        $result['ACTION_TASK_TEMPLATES'] = self::getActionTaskTemplates($competenceData);

        return $result;
    }

    private static function getIndicators()
    {
        if (!Loader::includeModule('ithive.assessment360'))
            return false;

        $result = [];

        $rows = \Bitrix\Highloadblock\HighloadBlockTable::getList(['filter'=>['=NAME'=>"IthiveAssessmentIndicators"]]);
        if($row = $rows->fetch())
        {
            $hlblock = \Bitrix\Highloadblock\HighloadBlockTable::getById($row['ID'])->fetch();
            $hlblockEntity = \Bitrix\Highloadblock\HighloadBlockTable::compileEntity($hlblock);
            $entityDataClass = $hlblockEntity->getDataClass();
            $rows = $entityDataClass::getList(["select" => ["ID", "UF_NAME"]]);
            while($row = $rows->Fetch()){
                $result[$row['ID']] = $row['UF_NAME'];
            }
        }
        return $result;
    }

    private static function getLevelPropertyEnum()
    {
        $result = [];

        $iblockID = intval(Option::get("ithive.ipr", "ipr_iblock_competenties", 0));
        if($iblockID>0)
        {
            $rows = \CIBlockPropertyEnum::GetList([],[
                "IBLOCK_ID" => $iblockID,
                "CODE" => "LEVEL"
            ]);
            while ($row = $rows->fetch())
            {
                $result[$row['ID']] = $row['VALUE'];
            }
        }

        return $result;
    }

    private static function getCompetences()
    {
        $result = [];
        $iblockID = (int)Option::get("ithive.ipr", "ipr_iblock_competenties", 0);
        if($iblockID>0)
        {
            $arSelect = ["ID", "IBLOCK_ID", "NAME"];
            $arFilter = ["IBLOCK_ID"=>$iblockID, "ACTIVE_DATE"=>"Y", "ACTIVE"=>"Y"];
            $rows = \CIBlockElement::GetList([], $arFilter, false, false, $arSelect);
            while($row = $rows->fetch())
            {
                $result[$row['ID']] = $row['NAME'];
            }
        }

        return $result;
    }

    private static function getIconCodes()
    {
        $result= [];
        $contents = file_get_contents( $_SERVER['DOCUMENT_ROOT']."/bitrix/css/main/font-awesome.css");
        $contents = explode("}", $contents);

        foreach($contents as $content)
        {
            $style = explode("{", $content);
            $style = end($style);

            if(strpos($style, "content")!==false)
            {
                $startPos = strpos($content, ".fa-");
                $endPos = strpos($content, ":before");
                $name = substr($content, $startPos, $endPos-$startPos);
                $name = str_replace(".", "", $name);

                if($name) $result[$name] = $name;
            }
        }
        return $result;
    }

    private static function getIconColors()
    {
        $result = [];
        $iblockID = intval(Option::get("ithive.ipr", "ipr_iblock_competenties", 0));
        if($iblockID>0)
        {
            $rows = \CIBlockPropertyEnum::GetList([],[
                "IBLOCK_ID" => $iblockID,
                "CODE" => "ICON_COLOR"
            ]);
            while ($row = $rows->fetch())
            {
                $result[$row['ID']] = $row['VALUE'];
            }
        }

        return $result;
    }

    private static function getIconColorsRgb()
    {
        $result = [];
        $iblockID = intval(Option::get("ithive.ipr", "ipr_iblock_competenties", 0));
        if($iblockID>0)
        {
            $rows = \CIBlockPropertyEnum::GetList([],[
                "IBLOCK_ID" => $iblockID,
                "CODE" => "ICON_COLOR"
            ]);
            while ($row = $rows->fetch())
            {
                $result[$row['ID']] = $row['XML_ID'];
            }
        }

        return $result;
    }

    private static function getActionEventsRequired($competenceID)
    {
        $result = [];
        $iblockID = intval(Option::get("ithive.ipr", "ipr_iblock_activity", 0));
        if($iblockID>0  && $competenceID>0)
        {
            $arSelect = ["ID", "IBLOCK_ID", "NAME"];
            $arFilter = ["IBLOCK_ID"=>$iblockID, "ACTIVE_DATE"=>"Y", "ACTIVE"=>"Y", "PROPERTY_REQUIRED"=>$competenceID];
            $rows = \CIBlockElement::GetList([], $arFilter, false, false, $arSelect);
            while($row = $rows->fetch())
            {
                $result[] = ['ID'=>$row['ID'], "NAME"=>$row['NAME']];
            }
        }

        return $result;
    }

    private static function getActionEventsOptional($competenceID)
    {
        $result = [];
        $iblockID = intval(Option::get("ithive.ipr", "ipr_iblock_activity", 0));
        if($iblockID>0  && $competenceID>0)
        {
            $arSelect = ["ID", "IBLOCK_ID", "NAME"];
            $arFilter = ["IBLOCK_ID"=>$iblockID, "ACTIVE_DATE"=>"Y", "ACTIVE"=>"Y", "PROPERTY_RECOMMENDED"=>$competenceID];
            $rows = \CIBlockElement::GetList([], $arFilter, false, false, $arSelect);
            while($row = $rows->fetch())
            {
                $result[] = ['ID'=>$row['ID'], "NAME"=>$row['NAME']];
            }
        }
        return $result;
    }

    private static function getActionLibraryRequired($competenceID)
    {
        $result = [];
        $iblockID = intval(Option::get("ithive.library", "library_iblock_library", 0));
        if($iblockID>0  && $competenceID>0)
        {
            $arSelect = ["ID", "IBLOCK_ID", "NAME"];
            $arFilter = ["IBLOCK_ID"=>$iblockID, "ACTIVE_DATE"=>"Y", "ACTIVE"=>"Y", "PROPERTY_REQUIRED"=>$competenceID];
            $rows = \CIBlockElement::GetList([], $arFilter, false, false, $arSelect);
            while($row = $rows->fetch())
            {
                $result[] = ['ID'=>$row['ID'], "NAME"=>$row['NAME']];
            }
        }
        return $result;
    }

    private static function getActionLibraryOptional($competenceID)
    {
        $result = [];
        $iblockID = intval(Option::get("ithive.library", "library_iblock_library", 0));
        if($iblockID>0  && $competenceID>0)
        {
            $arSelect = ["ID", "IBLOCK_ID", "NAME"];
            $arFilter = ["IBLOCK_ID"=>$iblockID, "ACTIVE_DATE"=>"Y", "ACTIVE"=>"Y", "PROPERTY_RECOMMENDED"=>$competenceID];
            $rows = \CIBlockElement::GetList([], $arFilter, false, false, $arSelect);
            while($row = $rows->fetch())
            {
                $result[] = ['ID'=>$row['ID'], "NAME"=>$row['NAME']];
            }
        }
        return $result;
    }

    private static function getActionCourseRequired($competenceData)
    {
        $result = [];
        $ids = $competenceData['PROPERTIES']['REQ_COUR']['VALUE'];
        if(is_array($ids) && count($ids)>0)
        {
            Loader::includeModule("learning");
            $rows = \CLearnLesson::GetList();
            while($row = $rows->fetch())
            {
                if(in_array($row['COURSE_ID'], $ids))
                {
                    $result[] = ['ID'=>$row['COURSE_ID'], "NAME"=>$row['NAME']];
                }
            }
        }
        return $result;
    }

    private static function getActionCourseOptional($competenceData)
    {
        $result = [];
        $ids = $competenceData['PROPERTIES']['RECOM_COUR']['VALUE'];
        if(is_array($ids) && count($ids)>0)
        {
            Loader::includeModule("learning");
            $rows = \CLearnLesson::GetList();
            while($row = $rows->fetch())
            {
                if(in_array($row['COURSE_ID'], $ids))
                {
                    $result[] = ['ID'=>$row['COURSE_ID'], "NAME"=>$row['NAME']];
                }
            }
        }
        return $result;
    }

    private static function getActionActionsRequired($competenceID)
    {
        $result = [];
        $iblockID = intval(Option::get("ithive.ipr", "ipr_iblock_works_development", 0));
        if($iblockID>0 && $competenceID>0)
        {
            $arSelect = ["ID", "IBLOCK_ID", "NAME"];
            $arFilter = ["IBLOCK_ID"=>$iblockID, "ACTIVE_DATE"=>"Y", "ACTIVE"=>"Y", "PROPERTY_REQUIRED"=>$competenceID];
            $rows = \CIBlockElement::GetList([], $arFilter, false, false, $arSelect);
            while($row = $rows->fetch())
            {
                $result[] = ['ID'=>$row['ID'], "NAME"=>$row['NAME']];
            }
        }
        return $result;
    }

    private static function getActionActionsOptional($competenceID)
    {
        $result = [];
        $iblockID = intval(Option::get("ithive.ipr", "ipr_iblock_works_development", 0));
        if($iblockID>0  && $competenceID>0)
        {
            $arSelect = ["ID", "IBLOCK_ID", "NAME"];
            $arFilter = ["IBLOCK_ID"=>$iblockID, "ACTIVE_DATE"=>"Y", "ACTIVE"=>"Y", "PROPERTY_RECOMMENDED"=>$competenceID];
            $rows = \CIBlockElement::GetList([], $arFilter, false, false, $arSelect);
            while($row = $rows->fetch())
            {
                $result[] = ['ID'=>$row['ID'], "NAME"=>$row['NAME']];
            }
        }
        return $result;
    }

    /**
     * Get task templates actions
     *
     * @param $competenceData
     * @return array
     * @throws ArgumentException
     * @throws ObjectPropertyException
     * @throws SystemException
     */
    private static function getActionTaskTemplates($competenceData): array
    {
        $result = [];
        $idList = $competenceData['PROPERTIES']['TASK_TEMPLATES']['VALUE'];

        $res = TemplateTable::getList([
            'select' => [
                'ID',
                'TITLE',
                'GROUP_ID'
            ],
            'filter' => [
                'ID' => $idList,
                'ZOMBIE' => 'N'
            ]
        ]);
        while ($row = $res->fetch())
        {
            $result[] = [
                'ID' => $row['ID'],
                'NAME' => $row['TITLE']
            ];
        }

        return $result;
    }

    public static function removeFromAllElements($value, $iblockID, $propertyCode)
    {
        if($iblockID>0)
        {
            $arSelect = ["ID"];
            $arFilter = ["IBLOCK_ID"=>$iblockID, "PROPERTY_".$propertyCode=>$value];
            $rows = \CIBlockElement::GetList([], $arFilter, false, false, $arSelect);
            while($row = $rows->fetch())
            {
                $old_values = [];
                $elements = \CIBlockElement::GetProperty($iblockID, $row['ID'], array("sort" => "asc"), ["CODE"=>$propertyCode]);
                while ($element = $elements->fetch())
                {
                    $old_values[$element['VALUE']] = $element['VALUE'];
                }
                $new_values = $old_values;
                unset($new_values[$value]);
                $new_values = array_values($new_values);
                if(count($new_values)==0) $new_values=false;
                \CIBlockElement::SetPropertyValuesEx($row['ID'], $iblockID, [$propertyCode => $new_values]);
            }
        }
    }

    public static function addToElements($value, $iblockID, $propertyCode, $iblockelements)
    {
        if($iblockID>0)
        {
            if(is_array($iblockelements) && count($iblockelements)>0)
            {
                $arSelect = ["ID"];
                $arFilter = ["IBLOCK_ID"=>$iblockID, 'ID'=>$iblockelements];
                $rows = \CIBlockElement::GetList([], $arFilter, false, false, $arSelect);
                while($row = $rows->fetch())
                {
                    $old_values = [];
                    $elements = \CIBlockElement::GetProperty($iblockID, $row['ID'], array("sort" => "asc"), ["CODE"=>$propertyCode]);
                    while ($element = $elements->fetch())
                    {
                        $old_values[$element['VALUE']] = $element['VALUE'];
                    }

                    $new_values = $old_values;
                    $new_values[$value]=$value;
                    $new_values = array_values($new_values);
                    if(count($new_values)==0) $new_values=false;
                    \CIBlockElement::SetPropertyValuesEx($row['ID'], $iblockID, array($propertyCode => $new_values));
                }
            }

        }
    }

    /**
     * Add indicators data for competences
     *
     * @return array
     * @throws ArgumentException
     * @throws LoaderException
     * @throws ObjectPropertyException
     * @throws SystemException
     */
    public static function addIndicatorsDataForCompetenceList($competenceIdList): array
    {
        $competenceIndicatorRelation = Competency::getIndicatorsDataForCompetence($competenceIdList);
        return Competency::getPreparedCompetenceIndicatorsData($competenceIndicatorRelation);
    }

	public static function getAssessmentScale()
	{
		$arAssessment = [];
		if (\Bitrix\Main\Loader::includeModule('ithive.assessment360')) {
			$arAssessment = Action::getListAssessment(['=DISABLED' =>'N'], true);
			if ($arAssessment) {
				$positive = array_filter($arAssessment, function ($val) {
					return ($val['TYPE'] === 'positive');
				});
				$negative = array_filter($arAssessment, function ($val) {
					return ($val['TYPE'] === 'negative');
				});
				$arAssessment = [
					'POSITIVE' => array_values($positive),
					'NEGATIVE' => array_values($negative),
				];
				unset($positive, $negative);
			}
		}
		return [
			'MAX' => (!empty($arAssessment)) ? end($arAssessment['POSITIVE'])['ASSESSMENT_VALUE'] : '10',
			'MIN' => (!empty($arAssessment)) ? end($arAssessment['NEGATIVE'])['ASSESSMENT_VALUE'] : '-10'
			];
	}

}