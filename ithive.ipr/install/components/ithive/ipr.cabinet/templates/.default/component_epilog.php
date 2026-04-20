<? if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

/**
 * @var array $arParams
 * @var array $templateData
 * @var string $templateFolder
 * @var CatalogSectionComponent $component
 */

global $APPLICATION;

//	lazy load and big data json answers
$request = \Bitrix\Main\Context::getCurrent()->getRequest();
if ($request->isAjaxRequest() && ($request->get('action') === 'getActionsList'))
{
    $content = ob_get_contents();
    ob_end_clean();

    list(, $filtersContainer) = explode('<!-- filters-container -->', $content);
    list(, $filtersDateContainer) = explode('<!-- filters-date-container -->', $content);
    list(, $itemsContainer) = explode('<!-- items-container -->', $content);
    list(, $paginationContainer) = explode('<!-- pagination-container -->', $content);
    list(, $epilogue) = explode('<!-- component-end -->', $content);

    if ($arParams['AJAX_MODE'] === 'Y')
    {
        $component->prepareLinks($paginationContainer);
    }

    $component::sendJsonAnswer(array(
        'items' => $itemsContainer,
        'filters' => $filtersContainer,
        'filtersDate' => $filtersDateContainer,
        'pagination' => $paginationContainer,
        'epilogue' => $epilogue,
    ));
}