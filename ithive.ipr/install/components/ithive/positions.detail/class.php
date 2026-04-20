<?php

use Bitrix\Highloadblock\HighloadBlockTable;
use Bitrix\Main\ArgumentException;
use Bitrix\Main\Engine\Contract\Controllerable;
use Bitrix\Main\ObjectPropertyException;
use Bitrix\Main\ORM\Data\DataManager;
use Bitrix\Main\SystemException;
use IPR\Competency;
use Bitrix\Main\Loader;
use Bitrix\Main\LoaderException;
use IPR\Position;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Config\Option;
use Bitrix\UI\Buttons;


class PositionsDetail extends \CBitrixComponent implements Controllerable
{
	private array $position;
	private array $competencies;
	private array $requiredCompetencies;
	private array $recommendedCompetencies;
	private array $developingActions;
	private array $userAssessment;
	private array $competenciesFilters;
	private array $competenciesFiltersNeed;
	private array $competenciesSections;
	private array $developingActionsType;
	private array $developingActionsNeed;
	private bool $is360Installed;
	/**
	 * @property string $positionIblockId
	 */
	public string $positionIblockId;

	/**
	 * @throws LoaderException
	 * @global CUser $USER
	 */

	public function __construct($component = null)
	{
		parent::__construct($component);
		$this->positionIblockId = Option::get('ithive.ipr', 'ipr_iblock_positions');
		$this->competencyIblockId = Option::get('ithive.ipr', 'ipr_iblock_competenties');
		$this->is360Installed = Loader::includeModule('ithive.assessment360');
		if ($this->is360Installed)
			$this->userAssessment = $this->getUserAssessment();
		$this->developingActions = [];
		$this->developingActionsType = [];
		$this->developingActionsNeed = [];

		$this->competenciesFilters = [];
		$this->competenciesFiltersNeed = [];
		$this->competenciesSections = $this->getCompetenciesSections();
	}

	/**
	 * @return array
	 */
	public function configureActions()
	{
		return [];
	}

	/**
	 * @return void
	 * @throws LoaderException
	 */
	public function executeComponent()
	{
		if (!Loader::includeModule('ithive.ipr'))
			return;
		$this->arResult['CAN_EDIT'] = self::canEditPosition();
		$this->arResult['POSITION'] = $this->position = $this->getPosition();

		$this->requiredCompetencies = $this->getRequiredCompetencies();
		$this->recommendedCompetencies = $this->getRecommendedCompetencies();
		$this->competencies = array_merge($this->recommendedCompetencies, $this->requiredCompetencies);

		$this->arResult['USERS'] = $this->getPositionUsers();
		$this->arResult['TOOLBAR'] = $this->prepareToolbar();
		$this->arResult['ASSESSMENT_360'] = $this->is360Installed;

		if (!empty($this->competencies)) {
			$this->arResult['COMPETENCIES'] = $this->getCompetencies();
			asort($this->competenciesFilters);
			$this->arResult['COMPETENCIES_FILTER'] = $this->competenciesFilters;
			$this->arResult['COMPETENCIES_FILTER_NEED'] = $this->competenciesFiltersNeed;

			$this->arResult['DEVELOPING_ACTIONS'] = $this->developingActions;
			$this->arResult['DEVELOPING_ACTIONS_FILTER_TYPE'] = $this->developingActionsType;
			$this->arResult['DEVELOPING_ACTIONS_FILTER_NEED'] = $this->developingActionsNeed;
		}
		$this->includeComponentTemplate();
	}

	/**
	 * Get all information about position
	 * @return array|false|mixed
	 */
	public function getPosition()
	{
		return Position::GetByID($this->arParams['ID']);
	}

	/**
	 * Get all information about position's competencies
	 * @return array
	 */
	private function getCompetencies(): array
	{
		$result = [];
		foreach ($this->competencies as $competency) {
			$result[$competency] = $this->prepareCompetency($competency);
			if ($this->is360Installed) {
				$competenceLevels = unserialize($this->position['PROPERTIES']['COMPETENCE_LEVELS']['~VALUE']);
				if (is_array($competenceLevels)) {
					$competenceLevels = self::prepareLevels($competenceLevels);
				}
				$indicators = $result[$competency]['INDICATORS'];
				if (!empty($indicators)) {
					foreach ($indicators as $indicator) {
						if ($competenceLevels[$competency]['INDICATORS'][$indicator['ID']]) {
							$result[$competency]['INDICATORS'][$indicator['ID']]['WEIGHT']['REQUIRED'] = $competenceLevels[$competency]['INDICATORS'][$indicator['ID']];
						}
					}
				}
				$marks = $result[$competency]['MARKS'];
				if (!empty($marks) && $competenceLevels[$competency]['MARK']) {
					$result[$competency]['MARKS']['REQUIRED'] = $competenceLevels[$competency]['MARK'];
				}
			}
		}
		return $result;
	}

	/**
	 * Prepares competency to present
	 * @param $competencyId
	 * @return array
	 */
	private function prepareCompetency($competencyId)
	{
		$result = Competency::GetByID($competencyId);
		if (in_array($competencyId, $this->requiredCompetencies)) {
			$result['REQUIRED'] = true;
			$this->competenciesFiltersNeed['REQUIRED'] = true;
		}

		if (in_array($competencyId, $this->recommendedCompetencies)) {
			$result['RECOMMENDED'] = true;
			$this->competenciesFiltersNeed['RECOMMENDED'] = true;
		}

		$result['INDICATORS'] = $this->getCompetencyIndicators([$competencyId]);

		if ($this->is360Installed) {
			$result['MARKS']['USER'] = $this->prepareUserCompetencyMark($competencyId);
		}
		$filter = $this->competenciesSections[$result['IBLOCK_SECTION_ID']];

		$result['SECTION'] = $this->competenciesSections[$result['IBLOCK_SECTION_ID']];

		$this->competenciesFilters[$filter] = [
			'NAME' => $filter,
			'COUNT' => ($this->competenciesFilters[$filter]['COUNT'] > 0) ? $this->competenciesFilters[$filter]['COUNT'] + 1 : 1
		];
		$this->developingActions = array_merge($this->developingActions, $this->getDevelopingActions($competencyId));
		return $result;
	}

	/**
	 * Gets all information about competency's indicators, if ithive.assessment360 installed, looks for users's assessments
	 * @param array $competencyId
	 * @return array
	 * @throws ArgumentException
	 * @throws ObjectPropertyException
	 * @throws SystemException
	 */
	private function getCompetencyIndicators(array $competencyId): array
	{
		$result = [];
		$indicators = Competency::getIndicatorsDataForCompetence($competencyId);
		$indicators = array_shift($indicators);
		if (empty($indicators))
			return $result;
		self::GetAssessment360Class();
		if ($this->is360Installed) {
			$dataClass = self::GetAssessment360Class();
			foreach ($indicators['PROPERTY_INDICATORS_VALUE'] as $index => $value) {
				$indicator = $dataClass::getList([
					'filter' => [
						'=ID' => $value
					],
					'select' => ['UF_NAME', 'UF_FULL_DESCRIPTION']
				])->fetch();
				$result[$value] = [
					'ID' => $value,
					'NAME' => $indicator['UF_NAME'],
					'DESCRIPTION' => $indicator['UF_FULL_DESCRIPTION'],
					'WEIGHT' => [
						'USER' => $this->getUserMark($competencyId[0], $value),
						'REQUIRED' => 0
					]
				];
			}
		} else {
			foreach ($indicators['PROPERTY_INDICATORS_VALUE'] as $value) {
				$result[] = [
					'NAME' => $value
				];
			}
		}
		return $result;
	}

	/**
	 * Prepares assessment360's DataManager Class
	 * @return DataManager|false|string
	 * @throws LoaderException
	 * @throws ArgumentException
	 * @throws ObjectPropertyException
	 * @throws SystemException
	 */
	private static function GetAssessment360Class()
	{
		if (!Loader::includeModule('ithive.assessment360') || !Loader::includeModule('highloadblock'))
			return false;
		$hlBlock = HighloadBlockTable::getList([
			'filter' => [
				'=NAME' => 'IthiveAssessmentIndicators'
			],
			'select' => ['ID', 'NAME', 'TABLE_NAME']
		])->fetch();
		$entity = HighloadBlockTable::compileEntity($hlBlock);
		return $entity->getDataClass();
	}

	/**
	 * Gets user's mark for competency and indicator from last or pre last assessment.
	 * @param $competencyId
	 * @param $indicator
	 * @return int|mixed
	 */
	private function getUserMark($competencyId, $indicator)
	{
		if (!$this->is360Installed)
			return 0;
		return ($this->userAssessment[$competencyId]['INDICATORS'][$indicator]) ? $this->userAssessment[$competencyId]['INDICATORS'][$indicator] : 0;
	}

	/**
	 * Prepares mark to present
	 * @param $competencyId
	 * @return float|int|mixed
	 */
	private function prepareUserCompetencyMark($competencyId)
	{
		$assessment = $this->userAssessment[$competencyId];
		if ($assessment['COMPETENCY_MARK'])
			return round($assessment['COMPETENCY_MARK'], 1);
		elseif ($assessment['INDICATORS']) {
			return self::getAverage($assessment['INDICATORS']);
		} else {
			return 0;
		}
	}

	/**
	 * Trys to find user's assessment
	 * @return array
	 */
	private function getUserAssessment(): array
	{
		global $USER;
		$result = [];
		$approved = \CIBlockPropertyEnum::GetList([], ['XML_ID' => 'assessment_completed'])->Fetch();
		$approved = $approved['ID'];
		$assessments = CIBlockElement::GetList(
			['ID' => 'ASC'],
			[
				'ACTIVE' => 'Y',
				'IBLOCK_CODE' => 'assessment_360',
				'PROPERTY_ASSESSMENT_USER' => $USER->GetID(),
				'PROPERTY_STATUS' => $approved
			],
			false,
		);
		while ($assessment = $assessments->fetch()) {
			$marks = \CIBlockElement::GetProperty($assessment['IBLOCK_ID'], $assessment['ID'], [], ['CODE' => 'FINAL_ASSESSMENT']);
			while ($mark = $marks->fetch()) {
				$markValue = unserialize($mark['VALUE']);
				if (is_array($markValue)) {
					$result[$mark['DESCRIPTION']]['INDICATORS'] = $markValue;
				}
				else
					$result[$mark['DESCRIPTION']]['COMPETENCY_MARK'] = floatval($mark['VALUE']);
			}
		}
		return $result;
	}

	/**
	 * Gets required competencies to position
	 * @return array
	 */
	private function getRequiredCompetencies(): array
	{
		if (is_array($this->position['PROPERTIES']['COMP_REQ']['VALUE']))
			return $this->position['PROPERTIES']['COMP_REQ']['VALUE'];
		else
			return [];
	}

	/**
	 * Gets recommended competencies to position
	 * @return array
	 */
	private function getRecommendedCompetencies(): array
	{
		if (is_array($this->position['PROPERTIES']['COMP_RECOM']['VALUE']))
			return $this->position['PROPERTIES']['COMP_RECOM']['VALUE'];
		else
			return [];
	}

	/**
	 * Gets and prepares all user working, developing and reserved for position to present
	 * @return array[]
	 */
	private function getPositionUsers()
	{
		return [
			'WORKING' => [
				'LABEL' => Loc::getMessage('WORKING_IN_POSITION'),
				'COUNT' => count($this->getUsersWorkingInPosition()),
				'SLIDER' => (count($this->getUsersWorkingInPosition()) > 0) ? 'BX.IPR.Position.Detail.openDataOnSlider(' . $this->arParams['ID'] . ')' : 'N'
			],
			'DEVELOPING' => [
				'LABEL' => Loc::getMessage('DEVELOPING_IN_POSITION'),
				'COUNT' => count($this->getUsersDevelopingInPosition()),
				'SLIDER' => (count($this->getUsersDevelopingInPosition()) > 0) ? 'BX.IPR.Position.Detail.openSlider(' . $this->arParams['ID'] . ')' : 'N'
			],

			'RESERVED' => [
				'LABEL' => Loc::getMessage('DEVELOPING_IN_POSITION'),
				'COUNT' => count($this->getUsersReservedForPosition()),
				'SLIDER' => (count($this->getUsersReservedForPosition()) > 0) ? 'BX.IPR.Position.Detail.openSlider(' . $this->arParams['ID'] . ')' : 'N'
			],

		];
	}

	/**
	 * Gets books and courses as developing actions to competency
	 * @param $competencyId
	 * @return array
	 */
	private function getDevelopingActions($competencyId)
	{
		$result = [];
		$reqBooks = Competency::GetReqBookList($competencyId);
		foreach ($reqBooks as $reqBook) {
			if ($this->developingActions[$reqBook['ID']]) {
				$this->developingActions[$reqBook['ID']]['REQUIRED'] = true;
			} else {
				$result[$reqBook['ID']] = $reqBook;
				$result[$reqBook['ID']]['REQUIRED'] = true;
				$result[$reqBook['ID']]['TYPE'] = 'BOOK';
				$result[$reqBook['ID']]['TIME_TO_FINISH'] = $this->ExamineUserActions($reqBook['ID']);
				$result[$reqBook['ID']]['OUT_OF_TIME'] = self::compareDates($result[$reqBook['ID']]['TIME_TO_FINISH'] );
				$this->developingActionsType['BOOK'] = true;
				$this->developingActionsNeed['REQUIRED'] = true;
			}
		}
		$recomBooks = Competency::GetRecomBookList($competencyId);
		foreach ($recomBooks as $recomBook) {
			if ($this->developingActions[$recomBook['ID']]) {
				$this->developingActions[$recomBook['ID']]['RECOMMENDED'] = true;
			} else {
				$result[$recomBook['ID']] = $recomBook;
				$result[$recomBook['ID']]['RECOMMENDED'] = true;
				$result[$recomBook['ID']]['TYPE'] = 'BOOK';
				$result[$recomBook['ID']]['TIME_TO_FINISH'] = $this->ExamineUserActions($recomBook['ID']);
				$result[$recomBook['ID']]['OUT_OF_TIME'] = self::compareDates($result[$recomBook['ID']]['TIME_TO_FINISH'] );
				$this->developingActionsType['BOOK'] = true;
				$this->developingActionsNeed['RECOMMENDED'] = true;
			}
		}
		$reqCourses = Competency::GetReqCourseList($competencyId);
		foreach ($reqCourses as $reqCourse) {
			if ($this->developingActions[$reqCourse['ID']]) {
				$this->developingActions[$reqCourse['ID']]['REQUIRED'] = true;
			} else {
				$result[$reqCourse['ID']] = $reqCourse;
				$result[$reqCourse['ID']]['REQUIRED'] = true;
				$result[$reqCourse['ID']]['TYPE'] = 'COURSE';
				$result[$reqCourse['ID']]['TIME_TO_FINISH'] = $this->ExamineUserActions($reqCourse['ID']);
				$result[$reqCourse['ID']]['OUT_OF_TIME'] = self::compareDates($result[$reqCourse['ID']]['TIME_TO_FINISH'] );
				$this->developingActionsType['COURSES'] = true;
				$this->developingActionsNeed['REQUIRED'] = true;
			}
		}
		$recCourses = Competency::GetRecomCourseList($competencyId);
		foreach ($recCourses as $recCourse) {
			if ($this->developingActions[$recCourse['ID']]) {
				$this->developingActions[$recCourse['ID']]['RECOMMENDED'] = true;
			} else {
				$result[$recCourse['ID']] = $recCourse;
				$result[$recCourse['ID']]['RECOMMENDED'] = true;
				$result[$recCourse['ID']]['TYPE'] = 'COURSE';
				$result[$recCourse['ID']]['TIME_TO_FINISH'] = $this->ExamineUserActions($recCourse['ID']);
				$result[$recCourse['ID']]['OUT_OF_TIME'] = self::compareDates($result[$recCourse['ID']]['TIME_TO_FINISH'] );
				$this->developingActionsType['COURSES'] = true;
				$this->developingActionsNeed['RECOMMENDED'] = true;
			}
		}
		return $result;
	}

	/**
	 * Gets user working in position
	 * @return array
	 */
	private function getUsersWorkingInPosition(): array
	{
		return Position::GetUsersInPosition($this->arParams['ID']);
	}

	/**
	 * Gets user developing in position
	 * @return array
	 * @throws ArgumentException
	 * @throws ObjectPropertyException
	 * @throws SystemException
	 */
	private function getUsersDevelopingInPosition(): array
	{
		return Position::GetUsersDevelopForPosition($this->arParams['ID']);
	}

	/**
	 * Gets users reserved for position
	 * @return array
	 */
	private function getUsersReservedForPosition(): array
	{
		return [];
	}

	/**
	 * Prepares toolbar to present
	 * @return array[]
	 */
	private function prepareToolbar()
	{
		return [
			'BUTTONS' => $this->prepareButtons()
		];
	}

	/**
	 * Prepares buttons for toolbar
	 * @return array
	 */
	private function prepareButtons()
	{
		return [
			'EDIT' => new Buttons\Button([
				'color' => Buttons\Color::LIGHT_BORDER,
				'icon' => Buttons\Icon::SETTINGS,
				'dropdown' => false,
				'menu' => [
					'items' => [
						[
							'text' => Loc::getMessage('EDIT'),
							'onclick' => new Buttons\JsCode(
								'BX.SidePanel.Instance.open("/university/positions/edit/'.$this->position["ID"].'/")'
							)
						],
					],
				],
			]),
			'TO_LIST' => new Buttons\Button([
				"link" => '/university/positions/',
				"text" => Loc::getMessage('TO_LIST'),
				"color" => \Bitrix\UI\Buttons\Color::LIGHT_BORDER
			])
		];
	}

	/**
	 * Gets competencies iblock's sections as names to the filter
	 * @return array
	 */
	private function getCompetenciesSections()
	{
		$parentSections = [];
		$childSections = [];
		$sections = \CIBlockSection::GetList([], ['IBLOCK_ID' => $this->competencyIblockId], false, []);
		while ($section = $sections->fetch()) {
			if (!$section['IBLOCK_SECTION_ID']) {
				$parentSections[$section['ID']] = $section['NAME'];
			} else {
				$childSections[$section['ID']] = $parentSections[$section['IBLOCK_SECTION_ID']];
			}
		};
		return $childSections + $parentSections;
	}

	/**
	 * Examines developing action for the time user has to end it
	 * @param $iprId
	 * @return false|string|null
	 */
	private function ExamineUserActions($iprId)
	{
		global $USER;
		$iBlockId = Option::get('ithive.ipr', 'ipr_iblock_actions_in_ipr');
		$userActions = \CIBlockElement::GetList(
			['ID' => 'DESC'],
			[
				'IBLOCK_ID' => $iBlockId,
				'PROPERTY_USER' => $USER->GetID(),
				'PROPERTY_ACT_ID' => $iprId
			],
			false,
			false,
			[
				'PROPERTY_DATE_TO'
			]
		);
		if ($userAction = $userActions->Fetch()) {
			if ($userAction['PROPERTY_DATE_TO_VALUE']) {
				preg_match('/\d{2}.\d{2}.\d{4}/', $userAction['PROPERTY_DATE_TO_VALUE'], $matches);
				return $matches[0];
			} else {
				return Loc::getMessage('NO_DATE');
			}
		} else {
			return false;
		}
	}

	/**
	 * Utility method to get average
	 * @param $array
	 * @return float|int
	 */
	private static function getAverage($array)
	{
		if (count($array) === 0)
			return 0;
		else
			return round(array_sum($array) / count($array), 2);
	}

	private static function prepareLevels($levels)
	{
		if (empty($levels))
			return [];
		$result = [];
		if ($levels['COMPETENCE_ID']) {
			$result[$levels['COMPETENCE_ID']] = [
				'MARK' => $levels['LEVEL'],
				'INDICATORS' => $levels['INDICATORS']
			];
			return $result;
		} else {
			foreach ($levels as $level) {
				$result[$level['COMPETENCE_ID']] = [
					'MARK' => $level['LEVEL'],
					'INDICATORS' => $level['INDICATORS']
				];
			}
			return $result;
		}
	}

	/**
	 * Utility method to compare date with today
	 * @param $date
	 * @return bool
	 */
	private static function compareDates($date)
	{

		if (!$date) {
			return false;
		} else {
			$date = strtotime($date);
			$today = time();
			if ($date < $today) {
				return true;
			} else {
				return false;
			}
		}
	}
	private function canEditPosition(): bool
	{
		if ($GLOBALS['USER']->IsAdmin()) {
			return true;
		}
		$currentUserGroupList = $GLOBALS['USER']->GetUserGroupArray();
		$iprGroupId = $this->arResult['MODULES_OPTIONS']['ithive.ipr']['ipr_group'];
		return $iprGroupId && in_array($iprGroupId, $currentUserGroupList, true);
	}
}