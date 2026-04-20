<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true)
{
    die();
}

use Bitrix\Main\Application;
use Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Web\Uri;
use Bitrix\Rest\PlacementTable;
use \Bitrix\Landing\Landing;
use Bitrix\Main\Engine\Contract\Controllerable;
use Bitrix\Landing\Manager;
use IPR\Controller\LearningLanding;

Loc::loadMessages(__FILE__);

\CBitrixComponent::includeComponentClass('bitrix:landing.base');

/**
 *
 */
class LearningCourseLessonLandingChangeComponent extends LandingBaseComponent implements Controllerable
{

    const SCOPE_CODE_COURSE = 'COURSE';

    /**
     * @return array
     */
    public function configureActions()
    {
        return [
            'save' => [
                'prefilters' => [],
            ],
        ];
    }

    /**
     *
     */
    protected const PAGE_URL_PREFIX = 'PAGE_URL_';

    /**
     *
     */
    protected const AVAILABLE_PAGES = [
        'SITE_EDIT' => self::PAGE_SITE_EDIT,
        'SITE_DESIGN' => self::PAGE_SITE_DESIGN,
        'LANDING_EDIT' => self::PAGE_LANDING_EDIT,
        'LANDING_DESIGN' => self::PAGE_LANDING_DESIGN,
        'CATALOG_EDIT' => self::PAGE_CATALOG_EDIT,
    ];
    /**
     *
     */
    protected const PAGE_SITE_EDIT = 'SITE_EDIT';
    /**
     *
     */
    protected const PAGE_SITE_DESIGN = 'SITE_DESIGN';
    /**
     *
     */
    protected const PAGE_LANDING_EDIT = 'LANDING_EDIT';
    /**
     *
     */
    protected const PAGE_LANDING_DESIGN = 'LANDING_DESIGN';
    /**
     *
     */
    protected const PAGE_CATALOG_EDIT = 'CATALOG_EDIT';

    /**
     *
     */
    protected const REPLACER_PAGE_CATALOG = 'SITE_EDIT';
    /**
     *
     */
    protected const PAGES_FOR_LANDING = [
        'LANDING_EDIT',
        'LANDING_DESIGN',
    ];

    /**
     * Base executable method.
     *
     * @return void
     */
    public function executeComponent(): void
    {
        global $APPLICATION;
        $this->checkParam('SITE_ID', 0);
        $this->checkParam('LANDING_ID', 0);
        $this->checkParam('TYPE', '');

        $this->arResult['ITEMS'] = [];

        foreach (self::AVAILABLE_PAGES as $code)
        {
            $pageCode = self::PAGE_URL_PREFIX . $code;
            if ($code === self::PAGE_CATALOG_EDIT)
            {
                if ($this->arParams['TYPE'] !== 'STORE')
                {
                    continue;
                }
                $pageCode = self::PAGE_URL_PREFIX . self::REPLACER_PAGE_CATALOG;
            }
            elseif (!isset($this->arParams['PAGES'][$pageCode]))
            {
                continue;
            }

            if (
                !$this->arParams['LANDING_ID']
                && in_array($code, self::PAGES_FOR_LANDING, true)
            )
            {
                continue;
            }

            $pageData = [
                'page' => $code,
                'name' => $this->getMessageType('LANDING_SITE_SETTINGS_' . $code),
            ];

            $link = str_replace(
                ['#site_edit#', '#site_show#', '#landing_edit#'],
                [$this->arParams['SITE_ID'], $this->arParams['SITE_ID'], $this->arParams['LANDING_ID']],
                $this->arParams['PAGES'][$pageCode]
            );
            $uri = new Uri($link);
            $uri->addParams([
                'IFRAME' => 'Y',
            ]);

            $pageData['link'] = $uri->getUri();

            $uri->addParams(['action' => 'save']);
            $uri->addParams(['actionType' => 'json']);
            $pageData['linkToSave'] = $uri->getUri();

            $this->arResult['ITEMS'][$code] = $pageData;
        }

        $this->addPlacementsItems();
        $this->getLearningEntity("LESSON", $this->arParams["LANDING_ID"]);
        $this->getLandingEntity($this->arParams["LANDING_ID"]);
        // check active page
        $request = Application::getInstance()->getContext()->getRequest();
        $currentPage = $request->get('PAGE');
        if ($currentPage && isset($this->arResult['ITEMS'][$currentPage]))
        {
            $this->arResult['ITEMS'][$currentPage]['current'] = true;
        }
        else
        {
            $this->arResult['ITEMS'][array_keys($this->arResult['ITEMS'])[0]]['current'] = true;
        }

        $title = ($this->arParams["ACTION"] === "add") ? Loc::getMessage("TITLE_ADD") : Loc::getMessage("TITLE_EDIT");

        $APPLICATION->SetTitle($title);

        parent::executeComponent();
    }

    public function saveAction($DATA) {
        if (empty($DATA) || !Loader::includeModule("learning"))
            return true;

        \Bitrix\Landing\Site\Type::setScope(
            self::SCOPE_CODE_COURSE
        );

        $landingView = '';

        if (\CLearnLesson::update($DATA["LESSON_ID"], array("NAME"=>$DATA["NAME"]))) {

            $landingViewOld = LearningLanding::getPublicUrl($DATA["LANDING_ID"], false);

            $DATA['CODE'] = LearningLanding::htmlspecialcharsback($DATA['CODE']);

            $reUpdate = [
                'CODE' => $DATA['CODE'],
                '!ID' => $DATA["LANDING_ID"]
            ];

            if (Landing::getList(['filter' => $reUpdate])->fetch()){
                $reUpdate = [
                    'CODE' => $DATA['CODE'] . '_' . Manager::getRandomString(4),
                ];
            }

            $reUpdate['TITLE'] = LearningLanding::htmlspecialcharsback($DATA["NAME"]);

            Landing::update($DATA["LANDING_ID"], $reUpdate);

            $landingView = LearningLanding::getPublicUrl($DATA["LANDING_ID"], false);

            if($landingView == $landingViewOld)
                $landingView = '';
        }

        return $landingView;
    }

    /**
     * Detect Course by ID site.
     * @return bool
     */
    public function getLearningEntity($type = "COURSE", $ENTITY_ID)
    {
        $this->arResult[$type] = [];

        if(!Loader::includeModule("learning"))
            return false;

        switch ($type){
            case "LESSON":
                $this->arResult[$type] = \CLearnLesson::GetList([], ["UF_IPR_ID_ENTITY_KB" => $ENTITY_ID])->fetch();
                break;
            default:
                $this->arResult[$type] = \CCourse::GetList([], ["UF_IPR_ID_ENTITY_KB" => $ENTITY_ID])->fetch();
                break;
        }

        return true;
    }

    /**
     * @param int $landingId
     * @return void
     */
    public function getLandingEntity(int $landingId)
    {
        $res = Landing::getList([
            'select' => [
                'CODE','ID'
            ],
            'filter' => [
                'ID' => $landingId,
                'CHECK_PERMISSIONS' => 'N'
            ]
        ]);
        if ($row = $res->fetch())
        {
            $this->arResult["LANDING"] = $row;
        }
    }

    /**
     * @return void
     * @throws \Bitrix\Main\LoaderException
     */
    protected function addPlacementsItems(): void
    {
        if (Loader::includeModule('rest'))
        {
            $res = PlacementTable::getList([
                'select' => [
                    'ID', 'APP_ID', 'PLACEMENT', 'TITLE',
                    'APP_NAME' => 'REST_APP.APP_NAME',
                ],
                'filter' => [
                    '=PLACEMENT' => 'LANDING_SETTINGS',
                ],
                'order' => [
                    'ID' => 'DESC',
                ],
            ]);
            while ($row = $res->fetch())
            {
                $this->arResult['ITEMS']['placement_' . $row['ID']] = [
                    'name' => $row['TITLE'],
                    'placementId' => $row['ID'],
                    'appId' => $row['APP_ID'],
                    'placement' => $row['PLACEMENT'],
                ];
            }
        }
    }
}
