<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED!==true)
{
    die();
}

/** @var array $arParams */
/** @var array $arResult */
/** @var CMain $APPLICATION */
/** @var CBitrixComponent $component */

$context = \Bitrix\Main\Application::getInstance()->getContext();
$request = $context->getRequest();
require_once($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");
?>

<?php if ($arParams['REOPEN_LOCATION_IN_SLIDER'] === 'Y' && $request->get('IS_AJAX') !== 'Y'):
    CJSCore::init(['sidepanel','landing_core']);
    ?>
    <script type="text/javascript">
        BX.ready(function()
        {
            if(!BX.SidePanel.Instance.isOpen()) {
                BX.SidePanel.Instance.open(window.location.href, {
                    cacheable: false,
                    customLeftBoundary: 60,
                    allowChangeHistory: true,
                    events: {
                        onClose: function onClose(event) {
                            const slider = event.getSlider();
                            if(slider && slider.url != window.location.pathname) {
                                window.location.href = slider.url;
                            }else{
                                window.location.href = '<?=$arParams["SEF_FOLDER"]?>';
                            }
                        }
                    }
                });
            }
        });
    </script>
<?php endif?>


<?php
if ($request->get('IFRAME') == 'Y'):

    $APPLICATION->IncludeComponent(
        'ithive:learning.course.lesson.landing',
        '',
        array(
            'NOT_CHECK_DOMAIN' => 'Y',
            'SITE_TYPE' => $arParams['TYPE'],
            'PAGE_URL_LANDING_VIEW' => $arParams["SEF_FOLDER"] . $arParams["SEF_URL_TEMPLATES"]["landing_view"],
            'PAGE_URL_SITE_SHOW' => $arParams["SEF_FOLDER"] . $arParams["SEF_URL_TEMPLATES"]["site_edit"],
            'PAGE_URL_SITES' => $arParams["SEF_FOLDER"],
            'COURSE_DETAIL_TEMPLATE' => $arParams["COURSE_DETAIL_TEMPLATE"],
            'TESTS_LIST_TEMPLATE' => $arParams["TESTS_LIST_TEMPLATE"],
            'SHOW_EDIT_PANEL' => 'Y',
            'CHECK_PERMISSIONS' => 'Y',
            'TYPE' => 'COURSE',
            'DRAFT_MODE' => 'Y'
        ),
        null,
        array(
            'HIDE_ICONS' => 'Y'
        )
    );

    ?><?php
endif;

include($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/epilog_after.php");
?>
