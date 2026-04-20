<?php

namespace IPR\Controller;

use Bitrix\Main\ArgumentException;
use Bitrix\Main\ArgumentNullException;
use Bitrix\Main\ArgumentOutOfRangeException;
use Bitrix\Main\Engine\Controller;

use Bitrix\Main\LoaderException;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\ObjectPropertyException;
use Bitrix\Main\SystemException;
use Ipr\API\Ipr\Ipr as IprCard;
use IPR\Competency;
use IPR\Position;
use IPR\Element;

class Ipr extends Controller
{

    /**
     * Add action for self education for current user
     *
     * 1) Checking user existing not completed IPR - (get last one id OR create new)
     * 2) Checking competence in user IPR existing - (get id OR create new)
     * 3) Create action for competence in IPR
     *
     * @param $actionId
     * @param $actionType
     * @return array
     *
     * format: [
     *     'IPR_ID'    => 1, - is existing IPR id or new created IPR id
     *     'ACTION_ID' => 2  - is always new created action id
     * ]
     *
     * @throws LoaderException
     * @throws ArgumentException
     * @throws ArgumentNullException
     * @throws ArgumentOutOfRangeException
     * @throws ObjectPropertyException
     * @throws SystemException
     */
    public function addActionToIprForSelfEducationAction($actionId, $actionType): array
    {
        // Common data
        $userId = $GLOBALS['USER']->GetId();
        $latestCreatedIprId = IprCard::getLastCreatedProgramId($userId);
        $selfEducationCompetenceId = Competency::GetByCode('selfeducation')['ID'];

        // Date data
        $date = new \DateTime();
        $date->modify('+1 month');
        $actionDeadline = $date->format('d.m.Y');
        $iprPeriod = '12'; // standard - one year

        // Action data
        $actionFields = [
            'PREVIEW_TEXT' => ''
        ];
        $actionProperties = [
            'ACT_ID' => $actionId,
            'TYPE' => $actionType,
            'DATE_TO' => $actionDeadline
        ];

        // Logic
        if ($latestCreatedIprId) {
            $existingCompetenceInIpr = IprCard::checkCompetenceInIpr($selfEducationCompetenceId, $userId, $latestCreatedIprId);
            if (!$existingCompetenceInIpr) {
                $existingCompetenceInIpr = Element::CreateCompetency($latestCreatedIprId, $selfEducationCompetenceId);
            }
        } else {
            $data = [
                'positionId' => Position::GetUserPosition($userId)['ID'],
                'competenceSectionId' => 0,
                'arCompetenceIds' => [
                    $selfEducationCompetenceId
                ],
                'userId' => false,
                'arLang' => [],
                'period' => $iprPeriod,
                'managerId' => false,
                'newElementName' => Loc::getMessage('SELF_EDUCATION'),
                'additionalProperties' => [
                    'COMPETENCE_DEADLINE' => [
                        $selfEducationCompetenceId => ''
                    ],
                ]
            ];
            $latestCreatedIprId = Element::CreateCompanyCompetence(
                $data['positionId'],
                $data['competenceSectionId'],
                $data['arCompetenceIds'],
                $data['userId'],
                $data['arLang'],
                $data['period'],
                $data['managerId'],
                $data['newElementName'],
                $data['additionalProperties']
            );
        }
        $existingCompetenceInIpr = IprCard::checkCompetenceInIpr($selfEducationCompetenceId, $userId, $latestCreatedIprId);
        $createdActionId = Element::CreateAction($existingCompetenceInIpr, $actionFields, $actionProperties);
        return [
            'IPR_ID' => $latestCreatedIprId,
            'ACTION_ID' => $createdActionId
        ];
    }
}
