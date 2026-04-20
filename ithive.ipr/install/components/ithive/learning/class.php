<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

/**
 * Bitrix vars
 *
 * @var array $this->arParams
 * @var array $this->arResult
 * @var CBitrixComponent $this
 * @global CMain $APPLICATION
 * @global CUser $USER
 */

use Bitrix\Main\Localization\Loc;
use \Bitrix\Landing\Manager;
use \Bitrix\Main\Application;
use \Bitrix\Main\Web\Uri;
use \Bitrix\Main\Loader;
use \Bitrix\Main\SiteTemplateTable;

Loc::loadMessages(__FILE__);

if (!Loader::includeModule('landing'))
{
    Showerror(Loc::getMessage('LANDING_CMP_MODULE_NOT_INSTALLED'));
    return;
}

/**
 * Class ControllPmoComponent
 */
class ControllCoursesComponent extends CBitrixComponent
{
    /**
     * @return mixed|void
     * @throws \Bitrix\Main\LoaderException
     */
    public function executeComponent()
    {
        $this->arResult['CHECK_FEATURE_PERM'] = false;
        if(Loader::includeModule('landing')){
        \Bitrix\Landing\Site\Type::setScope(
            $this->arParams['TYPE']
        );
            $this->arResult['CHECK_FEATURE_PERM'] = \Bitrix\Landing\Restriction\Manager::isAllowed('limit_sites_access_permissions');
        }
        $this->errors = new \Bitrix\Main\ErrorCollection();

        $arDefaultUrlTemplates404 = array(
            'add_course' => 'add/course/0/',
            'edit_course' => 'edit/course/#ID#/',
            'list' => '/',
            'course' => 'course/#COURSE_ID#/',
            'export' => 'course/#COURSE_ID#/export/',
            'import' => 'course/import/',
            'landing_view' => 'lesson/#site_show#/view/#landing_edit#/',
            'landing_edit' => 'lesson/#site_show#/edit/#landing_edit#/',
            'landing_settings' => 'lesson/#site_show#/settings/#landing_edit#/',
        );

        $urlTpls = array(
            'list' => array(),
            'course' => array('course_id'),
            'landing_edit' => array('landing_edit', 'site_show'),
            'landing_view' => array('landing_edit', 'site_show'),
            'landing_settings' => array('landing_edit', 'site_show'),
        );

        // init vars
        $variables = array();
        $componentPage = '';
        $request = Application::getInstance()->getContext()->getRequest();
        $uriString = $request->getRequestUri();
        $uriPage = $request->getRequestedPage();
        $method = $request->getRequestMethod();

        // template vars
        $this->arResult['AGREEMENT'] = array();
        $this->arResult['AGREEMENT_ACCEPTED'] = false;
        $this->arParams['ACTION_FOLDER'] = isset($this->arParams['ACTION_FOLDER']) ? $this->arParams['ACTION_FOLDER'] : 'folderId';
        $this->arParams['SEF_MODE'] = isset($this->arParams['SEF_MODE']) ? $this->arParams['SEF_MODE'] : 'Y';
        $this->arParams['SEF_FOLDER'] = isset($this->arParams['SEF_FOLDER']) ? $this->arParams['SEF_FOLDER'] : '/';
        $this->arParams['SEF_URL_TEMPLATES'] = isset($this->arParams['SEF_URL_TEMPLATES']) ? $this->arParams['SEF_URL_TEMPLATES'] : array();
        $this->arParams['VARIABLE_ALIASES'] = isset($this->arParams['VARIABLE_ALIASES']) ? $this->arParams['VARIABLE_ALIASES'] : array();
        $this->arParams['TILE_LANDING_MODE'] = isset($this->arParams['TILE_LANDING_MODE']) ? $this->arParams['TILE_LANDING_MODE'] : 'edit';
        $this->arParams['TILE_SITE_MODE'] = isset($this->arParams['TILE_SITE_MODE']) ? $this->arParams['TILE_SITE_MODE'] : 'list';
        $this->arParams['EDIT_FULL_PUBLICATION'] = isset($this->arParams['EDIT_FULL_PUBLICATION']) ? $this->arParams['EDIT_FULL_PUBLICATION'] : 'N';
        $this->arParams['EDIT_PANEL_LIGHT_MODE'] = isset($this->arParams['EDIT_PANEL_LIGHT_MODE']) ? $this->arParams['EDIT_PANEL_LIGHT_MODE'] : 'N';
        $this->arParams['EDIT_DONT_LEAVE_FRAME'] = isset($this->arParams['EDIT_DONT_LEAVE_FRAME']) ? $this->arParams['EDIT_DONT_LEAVE_FRAME'] : 'N';
        $this->arParams['REOPEN_LOCATION_IN_SLIDER'] = isset($this->arParams['REOPEN_LOCATION_IN_SLIDER']) ? $this->arParams['REOPEN_LOCATION_IN_SLIDER'] : 'N';
        $this->arParams['DRAFT_MODE'] = isset($this->arParams['DRAFT_MODE']) ? $this->arParams['DRAFT_MODE'] : 'N';
        $this->arParams['TYPE'] = 'COURSE';

        foreach ($arDefaultUrlTemplates404 as $pageCode => $pagePath)
        {
            if (!isset($this->arParams['SEF_URL_TEMPLATES'][$pageCode]))
            {
                $this->arParams['SEF_URL_TEMPLATES'][$pageCode] = $pagePath;
            }
        }

        if (!isset($this->arParams['SHOW_MENU']))
        {
            $this->arParams['SHOW_MENU'] = ($this->arParams['TYPE'] == 'STORE') ? 'N' : 'Y';
        }

        // sef / not sef modes
        if ($this->arParams['SEF_MODE'] == 'Y')
        {
            $defaultVariableAliases404 = [];
            $componentVariables = [];
            // resolve variables, values and template page
            $urlTemplates = \CComponentEngine::makeComponentUrlTemplates(
                $arDefaultUrlTemplates404,
                $this->arParams['SEF_URL_TEMPLATES']
            );
            $variableAliases = \CComponentEngine::makeComponentVariableAliases(
                $defaultVariableAliases404,
                $this->arParams['VARIABLE_ALIASES']
            );
            $componentPage = \CComponentEngine::parseComponentPath(
                $this->arParams['SEF_FOLDER'],
                $urlTemplates,
                $variables
            );

            \CComponentEngine::initComponentVariables(
                $componentPage,
                $componentVariables,
                $variableAliases,
                $variables
            );

            // build urls by rules
            foreach ($urlTpls as $code => $var)
            {
                $this->arParams['PAGE_URL_'.mb_strtoupper($code)] = $this->arParams['SEF_FOLDER'] . $this->arParams['SEF_URL_TEMPLATES'][$code];
            }

        }
        else
        {
            // default variable aliases
            $defaultVariableAliases = [
                'page' => 'page'
            ];
            foreach ($urlTpls as $key => $vars)
            {
                foreach ($vars as $var)
                {
                    $defaultVariableAliases[$var] = $var;
                }
            }
            // resolve variables and values
            $variableAliases = \CComponentEngine::makeComponentVariableAliases(
                $defaultVariableAliases,
                $this->arParams['VARIABLE_ALIASES']
            );
            \CComponentEngine::initComponentVariables(
                false,
                $defaultVariableAliases,
                $variableAliases,
                $variables
            );
            // resolve template page
            if (isset($variables['page']) && isset($urlTpls[$variables['page']]))
            {
                $componentPage = $variables['page'];
                if (!$arDefaultUrlTemplates404[$componentPage])
                {
                    $componentPage = '';
                }
            }

            // build urls by rules
            foreach ($urlTpls as $code => $vars)
            {
                $paramCode = 'PAGE_URL_' . mb_strtoupper($code);
                $uri = new Uri($uriPage);
                $uri->addParams(['page' => $code]);

                foreach ($vars as $var)
                {
                    if (isset($defaultVariableAliases[$var]))
                    {
                        $uri->addParams([$var => '#' . $var . '#']);
                    }
                }
                $this->arParams[$paramCode] = urldecode($uri->getUri());
            }
        }

        $this->arResult['VARS'] = $variables;

        // check rules for templates
        if (
            $this->arParams['SEF_MODE'] == 'Y' &&
            isset($this->arParams['PAGE_URL_LANDING_VIEW'])&&
            Loader::includeModule('landing')
        )
        {
            $condition = $this->arParams['PAGE_URL_LANDING_VIEW'];

            $condition = str_replace(
                array('#site_edit#','#site_show#', '#landing_edit#'),
                '[\\d]+',
                $condition
            );
            $condition = 'preg_match(\'#' . $condition . '#\', ' .
                '$GLOBALS[\'APPLICATION\']->GetCurPage(0))';

            $res = SiteTemplateTable::getList(array(
                'select' => array(
                    'ID'
                ),
                'filter' => array(
                    '=SITE_ID' => SITE_ID,
                    '=CONDITION' => $condition
                )
            ));
            if (!$res->fetch())
            {
                SiteTemplateTable::add(array(
                    'TEMPLATE' => Manager::getTemplateId(SITE_ID),
                    'SITE_ID' => SITE_ID,
                    'SORT' => 500,
                    'CONDITION' => $condition
                ));
                Manager::getCacheManager()->clean('b_site_template');
                if ($componentPage == 'landing_view')
                {
                    \localRedirect(Manager::getApplication()->getCurPage());
                }
            }
        }

        // rights
        $this->arResult['ACCESS_PAGE_NEW'] = 'Y';
        $this->arResult['ACCESS_SITE_NEW'] = 'Y';
        $this->arResult['ACCESS_SITE_SETTINGS'] = 'Y';

        // disable domain's pages in the cloud
        if ($componentPage == 'domains' || $componentPage == 'domain_edit' )
        {
            $componentPage = '';
        }

        if ($uriString === $this->arParams['SEF_FOLDER'] || (!strpos($uriString,'course') && !strpos($uriString,'lesson'))) {
            $componentPage = 'list';
        }

        foreach ($urlTemplates as $url => $value) {
            $key = 'PATH_TO_ONEC_' . mb_strtoupper($url);
            $this->arResult[$key] = isset($this->arParams[$key][0]) ? $this->arParams[$key] : $this->arParams['SEF_FOLDER'] . $value;
        }

        $this->arResult =
            array_merge(
                array(
                    'templateName' => ($request['templateName']) ? $request['templateName'] : ".default",
                    'VARIABLES' => $variables,
                    'ALIASES' => $variableAliases,
                    'COMPONENT_ID' => $componentPage,
                    'URL_TEMPLATES' => $urlTemplates ?: []
                ),
                $this->arResult
            );

        if (
            $request->get('landing_mode')
        )
        {
            $this->IncludeComponentTemplate($componentPage);
            return;
        }

        if (!$this->errors->isEmpty())
            $this->printErrors();
        else {

            $this->includeComponentTemplate($componentPage);
        }

    }

    /**
     *
     */
    protected function printErrors()
    {
        foreach ($this->errors as $error) {
            ShowError($error->getMessage());
        }
    }
}