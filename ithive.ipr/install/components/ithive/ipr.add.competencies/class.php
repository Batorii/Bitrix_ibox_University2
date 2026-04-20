<?php

use Bitrix\Main;
use Bitrix\Main\ArgumentException;
use Bitrix\Main\Config\Option;
use Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Engine\Contract\Controllerable;
use Bitrix\Iblock\Elements\ElementProgramTemplatesTable;
use Bitrix\Main\ObjectPropertyException;
use Bitrix\Main\ORM\Fields\Relations\Reference;
use Bitrix\Main\ORM\Query\Join;
use Bitrix\Main\SystemException;

/**
 * @global CUser $USER
 * @global CMain $APPLICATION
 */

Loc::loadMessages(__FILE__);

class IprAddCompetencies extends \CBitrixComponent implements Controllerable
{

    public function __construct($component = null)
    {
        parent::__construct($component);
        $this->blockIprId = Option::get("ithive.ipr", "ipr_iblock_ipr");

        // Set empty - if calendar module options never saved OR they empty
        $this->weekHolidays = Option::get('calendar', 'week_holidays');
        if (!$this->weekHolidays || strlen($this->weekHolidays) === 0) {
            $this->weekHolidays = 'SA|SU';
        }
        $this->yearHolidays = Option::get('calendar', 'year_holidays');
        if (!$this->yearHolidays || strlen($this->yearHolidays) === 0) {
            $this->yearHolidays = '1.01,2.01,7.01,23.02,8.03,1.05,9.05,12.06,4.11';
        }
        $this->yearWorkdays = Option::get('calendar', 'year_workdays');
        if (!$this->yearWorkdays || strlen($this->yearWorkdays) === 0) {
            $this->yearWorkdays = '31.12';
        }
    }

    /**
     * @return array
     */
    public function configureActions(): array
    {
        return [];
    }

    /**
     * @param int $dayCounter
     * @return string
     * @throws Main\LoaderException
     */
    private function getDeadlineDate(int $dayCounter = 5): string
    {
        Loader::includeModule("intranet");
        $workDaysCount = 0;
        $curDateTime = new \DateTime();
        $curTimestamp = $curDateTime->getTimestamp();
        $nextTimestamp = false;
        $daysOff = [];
        $holidays = [];
        $todayWorkDays = [];
        if ($this->weekHolidays) {
            $daysOff = explode('|', $this->weekHolidays);
        }
        if ($this->yearHolidays) {
            $holidays = explode(',', $this->yearHolidays);
        }
        if ($this->yearWorkdays) {
            $todayWorkDays = explode(',', $this->yearWorkdays);
        }
        while ($workDaysCount < $dayCounter) {
            $isWeekHolidays = false;
            $isYearHolidays = false;
            $isWorkDay = false;
            $nextTimestamp = strtotime('+1 day', $curTimestamp);
            $date_DD = strtoupper(substr(date('D', $nextTimestamp), 0, 2));
            $date_d_m = date('j.m', $nextTimestamp);
            $curTimestamp = $nextTimestamp;
            if (in_array($date_DD, $daysOff)) {
                $isWeekHolidays = true;
            }
            if (in_array($date_d_m, $holidays)) {
                $isYearHolidays = true;
            }
            if (in_array($date_d_m, $todayWorkDays)) {
                $isWorkDay = true;
            }
            if ($isWeekHolidays || $isYearHolidays) {
                if ($isWorkDay) {
                    $workDaysCount++;
                }
            } else {
                $workDaysCount++;
            }
        }
        return date('d.m.Y', $nextTimestamp);
    }

    /**
     * @return mixed|void|null
     */
    public function executeComponent()
    {
        $this->getUserInfo();
        $this->arResult['ASSESSMENT_360_ENABLED'] = Loader::includeModule('ithive.assessment360');
        $this->arResult["DEFAULT_DEADLINE_DATE"] = $this->getDeadlineDate();
        $this->arResult["COMPITENTION_LIST"] = $this->getCompitentionsList();
        $this->arResult["ACTIVE_COMPETENCIES_LIST"] = $this->getActiveCompetenciesForUser();
        $this->arResult["PROGRAM_DATA"] = $this->getProgramData();
        $this->includeComponentTemplate();
    }

    private function applyAssessmentInfo(array &$items):void{
        if(!$this->arResult['ASSESSMENT_360_ENABLED']){
            return;
        }
        $assessments = [];
        $weights = [];

        $competencies = array_column(array_merge(...$items),'ID');
        $options = \ITHive\Assessment360\Action::getOptionModules();

        $assessmentCards = CIBlockElement::GetList(['TIMESTAMP_X' => 'DESC'],[
            'IBLOCK_ID' => $options['assessment_360'],
            'PROPERTY_ASSESSMENT_USER' => $this->arResult['USER']['ID'],
            'PROPERTY_COMPETENTIONS_LIST' => $competencies,
            'PROPERTY_FINAL_ASSESSMENT_VALUE_ID' => $competencies,
        ]);

        while ($assessmentCard = $assessmentCards->GetNextElement()) {
            $properties = $assessmentCard->getProperties();
            if($properties['FINAL_ASSESSMENT']['VALUE']) {
                $assessments += array_combine($properties['FINAL_ASSESSMENT']['DESCRIPTION'], $properties['FINAL_ASSESSMENT']['VALUE']);
            }
            if($properties['INDICATORS_WEIGHT']['VALUE']) {
                $weights += array_combine($properties['INDICATORS_WEIGHT']['DESCRIPTION'], $properties['INDICATORS_WEIGHT']['VALUE']);
            }
        }

        foreach ($items as $section => &$competencies){
            foreach ($competencies as &$competency){
                $unserializeValue = unserialize($assessments[$competency['ID']]);
                if($unserializeValue === false) {
                    $competency['ASSESSMENT'] = round($assessments[$competency['ID']], 1);
                } else {
                    $sumWeight = 0;
                    $sum = 0;
                    $count = 0;

                    $weightArray = unserialize($weights[$competency['ID']]);
                    if($weightArray !== false) {
                        foreach ($unserializeValue as $index => $value) {
                            $count++;
                            $sumWeight += abs($weightArray[$index]);
                            $sum += abs($value * $weightArray[$index]);
                        }
                        $competency['ASSESSMENT'] = round($sum / $sumWeight , 1);
                    } else {
                        foreach ($unserializeValue as $index => $value) {
                            $count++;
                            $sum += abs($value);
                        }
                        $competency['ASSESSMENT'] = round($sum / $count , 1);
                    }
                }
            }
        }
    }

    private function getProgramData()
    {
        return \Bitrix\Iblock\Elements\ElementIthiveIprTable::getList([
            'select' => ["ID", "FINISH_DATE_" => "FINISH_DATE"],
            'filter' => ["ID" => $this->arParams["PROGRAM_ID"]],
        ])->fetch();
    }

    private function getActiveCompetenciesForUser()
    {
        (int)$userId = $this->arParams["USER_ID"];
        $arActiveProgramId = [];
        $arActiveCompetenceId = [];

        $resUserActiveIpr = \Bitrix\Iblock\Elements\ElementIthiveIprTable::getList([
            'select' => ["ID"],
            'filter' => ["!STATUS.ITEM.XML_ID" => "FINISHED", "SOTRUDNIK.VALUE" => $userId],
        ]);
        while ($ipr = $resUserActiveIpr->fetch()) {
            $arActiveProgramId[] = $ipr["ID"];
        }

        if (!empty($arActiveProgramId)) {
            $resActiveCompetencies = \Bitrix\Iblock\Elements\ElementIthiveIprCompetenceInIprTable::getList([
                'select' => ["ID", "COMPETENCY_" => "COMPETENCY", "ORIGIN_COMPETENCE_ID" => "ORIGIN_COMPETENCE.ID"],
                'filter' => ["IPR.VALUE" => $arActiveProgramId],
                'runtime' => [
                    new Reference(
                        'ORIGIN_COMPETENCE',
                        \Bitrix\Iblock\Elements\ElementIthiveCompetentiesTable::class,
                        Join::on('this.COMPETENCY_VALUE', 'ref.ID'),
                        ['join_type' => 'LEFT']
                    ),
                ]
            ]);
            while ($competence = $resActiveCompetencies->fetch()) {
                $arActiveCompetenceId[] = $competence["ORIGIN_COMPETENCE_ID"];
            }
        }

        return $arActiveCompetenceId;
    }

    /**
     * @return array
     * @throws ArgumentException
     * @throws ObjectPropertyException
     * @throws SystemException
     */
    function getCompitentionsList()
    {
        //region get section compitention
        $arSections = [];
        $iblock = Option::get("ithive.ipr", "ipr_iblock_competenties");
        $rsSection = \CIBlockSection::GetTreeList(
            ['IBLOCK_ID' => $iblock,
                '=ACTIVE' => 'Y'],
            ['ID', 'CODE', 'NAME', 'DEPTH_LEVEL', 'UF_COLOR', 'IBLOCK_SECTION_ID']
        );

        while ($arSection = $rsSection->fetch()) {
            if(!$arSection['UF_COLOR']){
                $arSection['UF_COLOR'] =  $arSections[$arSection["IBLOCK_SECTION_ID"]]['UF_COLOR'];
            }
            $arSections[$arSection["ID"]] = $arSection;
        }
        //endregion
        $arBinds = [];
        $rsBinds = \Bitrix\Iblock\SectionElementTable::getList(['filter' => ['IBLOCK_SECTION_ID' => array_keys($arSections)]]);
        while ($bind = $rsBinds->fetch()) {
            $arBinds[$bind['IBLOCK_ELEMENT_ID']][] = $bind['IBLOCK_SECTION_ID'];
        }
        //region get elements compitention
        $arItems = [];
        $productIterator = \Bitrix\Iblock\Elements\ElementIthiveCompetentiesTable::getList([
            'order' => ['SORT' => 'ASC', 'NAME' => 'ASC'],
            'select' => ['ID', 'NAME', 'PREVIEW_TEXT'],
            'filter' => ['=ACTIVE' => 'Y']
        ]);
        while ($arItem = $productIterator->fetch()) {
            $number = 1;
            foreach ($arBinds[$arItem['ID']] as $sectionId) {
                $arItem['NUMBER'] = $number;
                $arItems[$sectionId][$arItem['ID']] = $arItem;
                $arItems[$sectionId][$arItem['ID']]["ITEM_USER_STATUS"] = $this->getStatusUserCompetence($arItem['ID']);
                $number++;
            }
        }
        //endregion

        $this->applyAssessmentInfo($arItems);

        foreach ($arSections as &$arSection) {
            if ($arItems[$arSection["ID"]]) {
                $arSection["ITEMS"] = $arItems[$arSection["ID"]];
            }
            if ($arSection['IBLOCK_SECTION_ID'] > 0) {
                $arSections[$arSection['IBLOCK_SECTION_ID']]['CHILDREN'][] = $arSection["ID"];
            }
        }

        unset($arSection);
        unset($arItems);
        return $arSections;
    }

    /**
     * @param $competenceId
     * @return string
     */
    private function getStatusUserCompetence($competenceId): string
    {
        $status = "NOT_RECEIVED";

        if (is_array($this->arResult['USER']["UF_COMP_SUPPORT"]) && in_array($competenceId, $this->arResult['USER']["UF_COMP_SUPPORT"])) {
            $status = "PROVIDES_SUPPORT";
        } elseif (is_array($this->arResult['USER']["UF_COMP_SUPPORT"]) && in_array($competenceId, $this->arResult['USER']["UF_COMPETENTIES"])) {
            $status = "RECEIVED";
        }

        return $status;
    }

    /**
     * @return void
     * @throws ArgumentException
     * @throws Main\LoaderException
     * @throws ObjectPropertyException
     * @throws SystemException
     */
    function getUserInfo()
    {
        $arUser = Main\UserTable::getRow(
            [
                'filter' => ['ID' => $this->arParams['USER_ID']],
                'select' => [
                    'NAME', 'ID', 'LOGIN', 'LAST_NAME', 'SECOND_NAME', 'UF_COMP_SUPPORT', 'UF_COMPETENTIES'
                ]
            ]);
        $arUser['FORMAT_NAME'] = CUser::FormatName(CSite::GetNameFormat(), $arUser, true);
        $this->arResult['USER'] = $arUser;
    }
}
