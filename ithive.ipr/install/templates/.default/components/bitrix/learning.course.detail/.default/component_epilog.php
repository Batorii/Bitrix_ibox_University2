<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();
use Bitrix\Main\Config\Option;
use Bitrix\Main\Localization\Loc;
/** @var array $arParams */
/** @var CMain $APPLICATION */
?>
<?php
if ($arParams['SHOW_REVIEWS']):
?>
<div class="course_reviews" id="course_reviews">
    <div class="course_reviews__title">
        <?=Loc::getMessage('REVIEWS')?>
    </div>
<?php
$APPLICATION->IncludeComponent(
    'bitrix:forum.comments',
    'ithive_course_reviews',
    [
        'FORUM_ID' => Option::get('ithive.ipr', 'ipr_forum_for_courses_reviews'),
        'ENTITY_TYPE' => 'IL',
        'ENTITY_ID' => $arParams['COURSE_ID'],
        'ENTITY_XML_ID' => 'COURSE_' . $arParams['COURSE_ID'],
        'URL_TEMPLATES_PROFILE_VIEW' => '/company/personal/user/#USER_ID#/',
        'CACHE_TYPE' => $arParams['CACHE_TYPE'],
        'CACHE_TIME' => $arParams['CACHE_TIME'],
        'IMAGE_HTML_SIZE' => 400,
        'MESSAGES_PER_PAGE' => 4,
        'PAGE_NAVIGATION_TEMPLATE' => 'arrows',
        'EDITOR_CODE_DEFAULT' => 'N',
        'SHOW_MODERATION' => 'N',
        'SHOW_AVATAR' => 'Y',
        'SHOW_RATING' => 'N',
        'SHOW_MINIMIZED' => 'N',
        'USE_CAPTCHA' => 'N',
        'PREORDER' => 'N',
        'SHOW_LINK_TO_FORUM' => 'N',
        'SHOW_SUBSCRIBE' => 'N',
        'FILES_COUNT' => 10,
        'SHOW_WYSIWYG_EDITOR' => 'N',
        'BIND_VIEWER' => 'N',
        'AUTOSAVE' => true,
        'PERMISSION' => 'U',
        'NAME_TEMPLATE' => '#NAME# #LAST_NAME#',
        'MESSAGE_COUNT' => 2,
        'PUBLIC_MODE' => '',
        'ALLOW_MENTION' => 'N',
        'USER_FIELDS_SETTINGS' => []
    ],
    false,
    [
        'HIDE_ICONS' => 'Y'
    ]
);
?>
</div>
<div class="buttons">
    <a href="/university/learning/course_review_add.php?COURSE_ID=<?=$arParams['COURSE_ID']?>" class="buttons__submit">
        <?=Loc::getMessage('ADD_REVIEW')?>
    </a>
</div>
<script>
    BX.SidePanel.Instance.bindAnchors({
        rules:
            [
                {
                    condition: [
                        "/university/learning/course_review_add.php",
                    ],

                    options: {
                        width: 720,
                    }
                },
            ]
    });
    let currentLocation = location.href;
    BX.addCustomEvent("SidePanel.Slider:onMessage", function (event) {
        if (event.eventId === "Ithive.Ipr.CourseReviewAdd") {
            location.href = currentLocation
        }
    })
</script>
<?php endif; ?>