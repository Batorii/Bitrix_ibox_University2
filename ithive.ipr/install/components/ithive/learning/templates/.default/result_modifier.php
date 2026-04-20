<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED!==true)
{
	die();
}

/** @var array $arParams */
/** @var array $arResult */
/** @var \CMain $APPLICATION */

use Bitrix\Main\Application;
use Bitrix\Main\Localization\Loc;

$context = Application::getInstance()->getContext();
$session = Application::getInstance()->getSession();
$request = $context->getRequest();

// some pages we should open only in slider
if ($request->get('IFRAME') !== 'Y' && $context->getServer()->getRequestMethod() === 'GET')
{
    if (!in_array($this->getPageName(), ['template','site_show', 'sites', 'list', 'course', 'edit_course', 'add_course', 'landing_view', 'notes']))
	{
        $session->set('LANDING_OPEN_SIDE_PANEL', Application::getInstance()->getContext()->getRequest()->getRequestUri());
		//when opening link to create page in existing site
		if (($arResult['VARS']['site_show'] ?? 0) > 0 && $arResult['VARS']['landing_edit'] === '0' && $this->getPageName() === 'landing_edit')
		{
			localRedirect('/sites/site/' . $arResult['VARS']['site_show'] . '/');
		}
        localRedirect($arParams['PAGE_URL_SITES']);
	}

}
if ($session->has('LANDING_OPEN_SIDE_PANEL'))
{
    ?>
    <script>
        BX.ready(function()
        {
            <?php if (preg_match('/width=([\d]+)/', $session['LANDING_OPEN_SIDE_PANEL'], $matches)):?>
            BX.SidePanel.Instance.open('<?= \CUtil::JSEscape($session['LANDING_OPEN_SIDE_PANEL'])?>', {allowChangeHistory: false, width: <?= $matches[0]?>});
            <?php else:?>
            BX.SidePanel.Instance.open('<?= \CUtil::JSEscape($session['LANDING_OPEN_SIDE_PANEL'])?>', {allowChangeHistory: false});
            <?php endif?>
        });
    </script>
    <?
    $session->remove('LANDING_OPEN_SIDE_PANEL');
}
// special design for next sliders
if (in_array($this->getPageName(), ['site_domain', 'site_domain_switch', 'site_cookies', 'notes']))
{
	\Bitrix\Landing\Manager::getApplication()->restartBuffer();
	return;
}

Loc::loadMessages(__DIR__ . '/template.php');

$disableFrame = $this->getPageName() == 'landing_view';

ob_start();
?>
<script type="text/javascript">
	BX.message({
		LANDING_TPL_JS_PAY_TARIFF_TITLE: '<?= \CUtil::jsEscape(Loc::getMessage('LANDING_TPL_JS_PAY_TARIFF_TITLE'));?>',
		LANDING_TPL_JS_PAY_TARIFF: '<?= \CUtil::jsEscape(Loc::getMessage('LANDING_TPL_JS_PAY_TARIFF'));?>'
	});
</script>
<?
\Bitrix\Main\Page\Asset::getInstance()->addString(ob_get_contents());
ob_end_clean();

// prepare links
if ($arParams['SEF_MODE'] != 'Y')
{
	foreach ($arParams['VARIABLE_ALIASES'] as $k => $v)
	{
		$majorVars = array('PAGE_URL_SITE_SHOW', 'PAGE_URL_SITE_EDIT',
							'PAGE_URL_LANDING_EDIT', 'PAGE_URL_LANDING_VIEW',
							'PAGE_URL_DOMAIN_EDIT');
		foreach ($majorVars as $code)
		{
			$arParams[$code] = str_replace(
				'#' . $v . '#',
				'#' . $k . '#',
				$arParams[$code]
			);
		}
	}
}

// ajax
elseif ($request->get('IS_AJAX') == 'Y')
{
	\Bitrix\Landing\Manager::getApplication()->restartBuffer();
}
// add filter and action button

elseif (in_array($this->getPageName(), ['templage', 'site_show', 'course']))
{

    $link = '';
	$title = '';

	/**
	 * @return LandingBaseComponent
	 */

    $getComponent = function () use ($arParams, $arResult) {
		$componentClass = \CBitrixComponent::includeComponentClass('bitrix:landing.base');
		$component = new $componentClass;

        $component->arParams['TYPE'] = $arParams['TYPE'];
		$component->arParams['PAGE_URL_LANDING_EDIT'] = $arParams['PAGE_URL_LANDING_EDIT'];
		$component->arParams['PAGE_URL_SITE_EDIT'] = $arParams['PAGE_URL_SITE_EDIT'];
		$component->arParams['ACTION_FOLDER'] = $arParams['ACTION_FOLDER'];
		$component->arParams['SITE_ID'] = $arResult['VARS']['site_show'] ?? 0;

		return $component;
	};

    if (
		$this->getPageName() == 'site_show'
		&& $arResult['ACCESS_PAGE_NEW'] == 'Y'
	)
	{
		$link = $getComponent()->getUrlAdd(false);
		$title = Loc::getMessage('LANDING_TPL_ADD_PAGE');
	}
	else if ($arResult['ACCESS_SITE_NEW'] == 'Y')
	{
		$link = $getComponent()->getUrlAdd(true);
		$title = Loc::getMessage('LANDING_TPL_ADD_SITE_2');
	}

	$folderId = $request->get($arParams['ACTION_FOLDER']);
}