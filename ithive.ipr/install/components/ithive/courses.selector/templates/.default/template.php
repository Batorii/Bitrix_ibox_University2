<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

use \Bitrix\Main\Localization\Loc;
use \Bitrix\Main\UI\Extension;

CJSCore::Init(['jquery3', 'sidepanel', 'date']);
Extension::load(["ui.buttons", "ui.forms", "ui.entity-selector", "ui.alerts"]);
?>
<link href="/bitrix/css/main/bootstrap.css" type="text/css" rel="stylesheet"><?php

function _getChilds($arItem, $level = 0)
{
    if (!is_array($arItem['CHILDS'])) {
        return false;
    } else {
        $level++;
        for ($i = 1; $i <= $level; $i++) {
            $sectionPrefix .= ".";
        }
        foreach ($arItem['CHILDS'] as $key => $arChild) {
            ?>
            <option value="<?= $arChild['ID']; ?>"><?= $sectionPrefix . $arChild['NAME']; ?></option>
            <?
            _getChilds($arChild, $level);
        }
    }
}

$request = \Bitrix\Main\Context::getCurrent()->getRequest();
$courseId = $request['COURSE_ID'];

?>
<h1 class="course-selector-title">
    <?if (!empty($arResult['TESTS'])) {
        echo Loc::getMessage(
            'COURSES_SELECTOR_TITLE',
            ["#COURSE_TITLE#" => $arResult['COURSE_NAME']]
        );
    } else {
        echo Loc::getMessage(
            'COURSES_SELECTOR_NO_TESTS',
            ["#COURSE_TITLE#" => $arResult['COURSE_NAME']]
        );
    }?>
</h1>
<div>
    <form id="tests-form">
        <input id="courseId" type="hidden" name="courseId" value="<?= $courseId ?>">

        <div class="ithive-block">
            <h2 class="ithive-block-notice-title"><?= Loc::getMessage('COURSES_SELECTOR_WHAT_COURSE'); ?></h2>
            <div class="ui-alert ui-alert-warning ui-alert-icon-info">
                    <span class="ui-alert-message">
                        <?= Loc::getMessage('COURSES_SELECTOR_TESTS_NOTICE'); ?>
                    </span>
            </div>

            <div class="ithive_control ithive-control-header">
                <?
                if (count($arResult['TESTS']) == 1) { ?>
                    <div class="ithive_block__middle">
                        <div class="ithive_control ithive_control_second">
                            <div>
                                <input name="control_test_all" type="checkbox"
                                       onclick="BX.IPR.Courses.Selector.controlCheckAll(this)">
                                <label for="control_test_all"><?= Loc::getMessage('COURSES_INPUT_CHECK_ALL') ?>
                                    (<?= count($arResult['TESTS']) ?>)</label>
                            </div>
                            <div style="justify-content: end">
                                <label style="margin-right: 9px;"><?= Loc::getMessage(
                                        'COURSES_SELECTOR_DEADLINE'
                                    ); ?></label>
                            </div>
                        </div>
                    </div>
                    <?
                }; ?>
                <?
                if (count($arResult['TESTS']) === 0) {?>
                <div class="ithive-control-header-input-cnt">
                    <label class="control_test_date"
                           for="control_test_date"><?= Loc::getMessage(
                            'COURSES_INPUT_DATE_END'
                        ) ?></label>
                        <span class="calendar-icon calendar-icon-header"></span>
                        <input onclick="BX.calendar({node: this, field: this, bTime: false, });"
                               name="coursedate" id="date<?= $courseId; ?>"
                               class="form-control course-date" type="text">
                </div>
                <?}
                if (count($arResult['TESTS']) > 1) { ?>
                    <div class="ithive-control-header-input-cnt">
                        <label class="control_test_date"
                               for="control_test_date"><?= Loc::getMessage(
                                'COURSES_INPUT_DATE_START_TESTS'
                            ) ?></label>
                        <span class="calendar-icon calendar-icon-header"></span>
                        <input
                                onclick="BX.calendar({node: this, field: this, bTime: false, });"
                                name="control_test_date"
                                id="control_test_date"
                                class="form-control test-date"
                                type="text"
                                onchange="BX.IPR.Courses.Selector.controlDateStepAll()"
                        >
                    </div>
                    <!--??? ????-->
                    <div>
                        <label class="control_test_date"
                               for="control_step_day"><?= Loc::getMessage('COURSES_INPUT_STEP_WORKDAYS') ?></label>
                        <select
                                name="control_step_day"
                                id="control_step_day"
                                class="form-control"
                                onchange="BX.IPR.Courses.Selector.controlDateStepAll()"
                        >
                            <option value="0" selected>-</option>
                            <?php
                            for ($i = 1; $i < 31; $i++): ?>
                                <option value="<?= $i ?>"><?= $i ?></option>
                            <?php
                            endfor; ?>
                        </select>
                    </div>
                    <?
                }; ?>
            </div>
            <?php
            if (count($arResult['TESTS']) >= 2) { ?>
                <div class="ithive_block__middle">
                    <div class="ithive_control ithive_control_second">
                        <div>
                            <input name="control_test_all" type="checkbox"
                                   onclick="BX.IPR.Courses.Selector.controlCheckAll(this)">
                            <label for="control_test_all"><?= Loc::getMessage('COURSES_INPUT_CHECK_ALL') ?>
                                (<?= count($arResult['TESTS']) ?>)</label>
                        </div>
                        <div>
                            <label style="margin-right: 9px;"><?= Loc::getMessage(
                                    'COURSES_SELECTOR_DEADLINE'
                                ); ?></label>
                        </div>
                    </div>
                </div>
                <?php
            }; ?>

            <table class="tests-table">
                <?if (!empty($arResult['TESTS'])) {
                    foreach ($arResult['TESTS'] as $arTest) { ?>
                        <tr>
                            <td class="td_checkbox">
                                <input type="hidden" name="alltests[]" value="<?= $arTest['ID']; ?>">
                                <input name="tests[]" class="tests-test form-check-input" type="checkbox"
                                       value="<?= $arTest['ID']; ?>"
                                       id="test<?= $arTest['COURSE_ID']; ?>" <?= count(
                                    $arResult['TESTS']
                                ) > 1 ? 'onchange="BX.IPR.Courses.Selector.controlDateStepAll()"' : '' ?>>
                            </td>
                            <td><?= $arTest['NAME']; ?></td>
                            <td class="td_input">
                                <span class="calendar-icon"></span>
                                <input onclick="BX.calendar({node: this, field: this, bTime: false, });"
                                       name="testdate[]" id="date<?= $arTest['COURSE_ID']; ?>"
                                       class="form-control test-date" type="text">
                            </td>
                        </tr>
                        <?
                    }
                }?>
            </table>
        </div>
        <div class="ithive-block">
            <?
            $APPLICATION->IncludeComponent(
                "ithive:tests.dashboard",
                "",
                array(),
                false
            ); ?>
        </div>

    </form>
</div>
<div class="ithive-users-footer">
<span id="set-course-button" class="tests-button submit-button ui-btn ui-btn-success"
      title="<?= !empty($arResult['TESTS']) ? Loc::getMessage("COURSES_WARNING_NOT_TEST") : '' ?>"><?= Loc::getMessage(
        'COURSES_SELECTOR_SUBMIT'
    ); ?></span>
    <span class="tests-cancel"
          onclick="BX.SidePanel.Instance.close();"><?= Loc::getMessage('COURSES_SELECTOR_CANCEL'); ?></span>
</div>
<?php
$messages = Loc::loadLanguageFile(__FILE__);
?>
<script>
    BX.message(<?=CUtil::PhpToJSObject($messages)?>);

    function limitText(limitField, limitNum) {
        if (limitField.value.length > limitNum) {
            limitField.value = limitField.value.substring(0, limitNum);
        }
    }

    function checkUsersSelection() {
        let checkedInput = document.querySelectorAll(".main-grid-row-checked");
        let users = [];
        checkedInput.forEach((row) => {
            let element = row.querySelector('[name="usersId[]"]');
            if(element){
                let userIdValue = element.value;
                users.push(userIdValue);
            }

        })
        return users;
    }

    function createhiddenInput(users) {
        var parentElement = document.getElementById('tests-form');
        users.forEach(function (userId) {
            var existingInput = parentElement.querySelector('input[data-user-id="' + userId + '"]');
            if (!existingInput) {
                var input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'users';
                input.value = userId;
                input.setAttribute('data-user-id', userId);
                parentElement.appendChild(input);
            }
        });
    }

    function checkSelection() {
        let testsok = $(".tests-test:checked").length
        let courseDate = $("[name='coursedate']")
        let users = checkUsersSelection();
        createhiddenInput(users);
        let usersok = users.length
        let dateok = false
        let titleButtonText = ''

        $(".tests-test:checked").each(function () {
            titleButtonText = ''
            let parentTr = BX.findParent(this, {"tag": "tr"})
            let selectedDateElement = BX.findChild(
                parentTr,
                {
                    "tag": "input",
                    "class": "test-date"
                },
                true
            );
            let selectedDateElementValue = selectedDateElement.value

            if (selectedDateElementValue) {
                if (!BX.IPR.Courses.Selector.checkDate(selectedDateElementValue)) {
                    alert(BX.message('COURSES_WARNING_NOT_CORRECT_TEST_DATE'))
                    selectedDateElement.value = ''
                    dateok = false
                    return false
                } else {
                    dateok = true
                }
            } else {
                // document.querySelector('.submit-button').classList.add('button-disabled')
                dateok = false
                return false
            }
        });

        if (!(testsok > 0)) {
            titleButtonText += BX.message('COURSES_WARNING_NOT_TEST')
        }
        if (testsok > 0 && !dateok) {
            titleButtonText += BX.message('COURSES_WARNING_NOT_TEST_DATE')
        }
        if (!(usersok > 0)) {
            titleButtonText += BX.message('COURSES_WARNING_NOT_USER')
        }
        if (courseDate.length && !courseDate.val()) {
            titleButtonText = BX.message('COURSES_WARNING_EMPTY_DATE')
        }

        if (testsok > 0 && usersok > 0 && dateok || courseDate.length && courseDate.val()) {
            BX('set-course-button').setAttribute('title', titleButtonText)
            return true;
        } else {
            BX('set-course-button').setAttribute('title', titleButtonText)
            return false;
        }
    }

    BX.ready(function () {
        const submitButton = BX("set-course-button");

        let elements = document.querySelectorAll(".tests-test, .tests-users, .test-date, [name='control_test_all']");
        elements.forEach(function(element) {
            element.addEventListener('click', function() {
                checkSelection();
            });
        });

        BX.bindDelegate(
            document.body,
            'click',
            {
                attribute: {id: 'select-all-users',}
            },
            () => {
                checkSelection();
            }
        )


        BX.bind(submitButton, "click", function () {
            event.preventDefault();
            if (checkSelection()) {
                let formData = $("#tests-form").serializeArray();
                let data = {
                    formData: formData,
                    courseId: BX("courseId").value,
                    onlyCourse: !!$('[name="coursedate"]').length
                };
                BX.ajax({
                    url: '<?=$templateFolder?>/setTests.php',
                    data: data,
                    method: 'POST',
                    dataType: 'json',
                    timeout: 100,
                    onsuccess: function (result) {
                        let slider = BX.SidePanel.Instance.getTopSlider();
                        BX.SidePanel.Instance.open('<?=$templateFolder?>/testSuccessAdd.php', {
                            requestMethod: "post",
                            width: 676,
                            cacheable: false,
                            requestParams: {
                                data: result
                            },
                            events: {
                                onClose: function () {
                                    slider.close();
                                }
                            }
                        });
                    },
                    onfailure: function () {
                    }
                });
            }
        });

    });
</script>
