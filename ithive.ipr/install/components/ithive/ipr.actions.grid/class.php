<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
    die();
}
/** @var CBitrixComponent $this */
/** @var array $this ->arParams */
/** @var array $this ->arResult */
/** @var string $componentPath */
/** @var string $componentName */
/** @var string $componentTemplate */
/** @global CDatabase $DB */
/** @global CUser $USER */

/** @global CMain $APPLICATION */

use Bitrix\Main\ArgumentException;
use Bitrix\Main\ArgumentNullException;
use Bitrix\Main\ObjectPropertyException;
use Bitrix\Main\SystemException;

use IPR\Action;
use IPR\Competency;

class IprActionsGridComponent extends CBitrixComponent
{
    // region Common

    /**
     * Execute component
     *
     * @return void
     */
    public function executeComponent(): void
    {
        $this->arResult['COMPONENT_MODE'] = $this->detectComponentMode();
        if ($this->hasNoErrors()) {
            $this->arResult['DATA'] = $this->getGridData(
                $this->arResult['COMPONENT_MODE'],
                [
                    'mode' => 'required',
                    'type' => 'all',
                    'competenceId' => $this->arParams['COMPETENCE_ID']
                ]
            );
            $this->includeComponentTemplate();
        }
    }

    // endregion

    // region Logic

    /**
     * Detect component mode
     *
     * @return string
     */
    private function detectComponentMode(): string
    {
        if (array_key_exists('COMPETENCE_ID', $this->arParams)) {
            return 'COMPETENCE';
        } else {
            return 'IPR';
        }
    }

    /**
     * Checking errors
     *
     * @return bool
     */
    private function hasNoErrors(): bool
    {
        $hasNoErrors = true;
        if (!$this->arResult['COMPONENT_MODE']) {
            ShowError($this->getName() . ' : component mode not detected');
            $hasNoErrors = false;
        }
        if ((int)$this->arParams['COMPETENCE_ID'] <= 1) {
            ShowError($this->getName() . ' : for component mode COMPETENCE - competence id is required');
            $hasNoErrors = false;
        }
        return $hasNoErrors;
    }

    // endregion

    // region Actions

    public function getGridData($componentMode, $requestData): ?array
    {
        $data = [];
        switch ($componentMode) {
            case 'COMPETENCE':
                $data = $this->getCompetenceActionList($requestData);
                $data = $this->addAdditionalDataForCompetenceActions($data);
                break;
            case 'IPR':
                $data = $this->getIPRActionList($requestData);
                break;
        }
        return $data;
    }

    // endregion

    // region COMPONENT_MODE === COMPETENCE

    /**
     * Get data - competence actions list
     *
     * @param $requestData
     * @return array|array[][]
     */
    private function getCompetenceActionList($requestData): array
    {
        $data = [
            'required' => [
                'course' => [],
                //'event' => [], # not used yet
                'library' => [],
                'others' => [],
            ],
            'recommended' => [
                'course' => [],
                //'event' => [], # not used yet
                'library' => [],
                'others' => [],
            ],
        ];

        // Required
        $data['required']['course'] = Competency::GetReqCourseList($requestData['competenceId']);
        //$data['required']['event'] = Competency::GetRecomEventList($requestData['competenceId']); # not used yet
        $data['required']['library'] = Competency::GetReqBookList($requestData['competenceId']);
        $data['required']['others'] = Competency::GetReqSelfEdList($requestData['competenceId']);

        // Recommended
        $data['recommended']['course'] = Competency::GetRecomCourseList($requestData['competenceId']);
        //$data['recommended']['event'] = Competency::GetReqEventList($requestData['competenceId']); # not used yet
        $data['recommended']['library'] = Competency::GetRecomBookList($requestData['competenceId']);
        $data['recommended']['others'] = Competency::GetRecomSelfEdList($requestData['competenceId']);

        return $data;
    }

    /**
     * Add additional data for competence actions
     *
     * 1. add info about user actions overdue
     * 2. add info data DATE_TO for user action
     *
     * @param $competenceActions
     * @return array
     * @throws ArgumentException
     * @throws ArgumentNullException
     * @throws ObjectPropertyException
     * @throws SystemException
     */
    private function addAdditionalDataForCompetenceActions(&$competenceActions): array
    {
        $userActionList = Action::getUserActionList(['NEW', 'SOGL', 'WORK'], $GLOBALS['USER']->GetId());
        foreach ($competenceActions as $logic => $actionType) {
            foreach ($actionType as $type => $actionList) {
                foreach ($actionList as $actionId => $action) {
                    $competenceActions[$logic][$type][$actionId]['PREVIEW_TEXT'] = \IPR\Element::blankUrl($action['PREVIEW_TEXT']);
                    // 1. Add links
                    $competenceActions[$logic][$type][$actionId]['LINK_TO_ACTION'] =
                        $this->getLinkToAction($action);
                    foreach ($userActionList as $userActionData) {
                        if ($actionId === $userActionData['ACT_ID']) {
                            // 2. Add marker this action in user IPR card
                            $competenceActions[$logic][$type][$actionId]['IS_USER_ACTION'] = true;
                            // 3. Add overdue info to action
                            $competenceActions[$logic][$type][$actionId]['BY_USER']['OVERDUE'] =
                                Action::getOverdueInfo($userActionData);
                            // 4. Add date to info to action
                            $competenceActions[$logic][$type][$actionId]['BY_USER']['DATE_TO'] =
                                $userActionData['DATE_TO_VALUE'];
                        }
                    }

                }
            }
        }
        return $competenceActions;
    }

    /**
     * Get link to action
     *
     * @param $actionCompetence
     * @return string
     */
    private function getLinkToAction($actionCompetence): string
    {
        $actionType = $actionCompetence['PROPERTIES']['TYPE']['VALUE_XML_ID'];
        $actionId = $actionCompetence['PROPERTIES']['ACT_ID']['VALUE'];
        if ($this->arParams['IS_MOBILE']) {
            $actionLink = '/mobile/';
        } else {
           $actionLink = '';
        }
        switch ($actionType) {
            case 'course':
                $actionLink .= '/university/learning/course.php?COURSE_ID=' . $actionId . '&INDEX=Y';
                break;
            case 'library':
                $actionLink .= '/library/'.$actionId.'/';
                break;
            case 'others':
            case 'rmactions':
                $actionLink .= "";
                break;
            case 'events':
            case 'test':
            case 'project':
            case 'task':
                # not used yet
                break;
        }
        return $actionLink;
    }

    // endregion

    // region COMPONENT_MODE === IPR

    //todo: if need realization for user personal IPR cabinet
    private function getIPRActionList($requestData): array
    {
        $actionList = [];
        return $actionList;
    }
    // endregion

}