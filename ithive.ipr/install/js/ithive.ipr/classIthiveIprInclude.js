function setValueToSelecrorSort(lastSort) {
    var sort = document.querySelector('[name="SORT"]');
    sort.setAttribute('value', lastSort);
    sort.value = lastSort;
}

function needAttemptPopup(lessonDataName, isMobile) {
    let needAttemptPopup = BX.PopupWindowManager.create(
        `needAttempt`,
        null,
        {
            overlay: true,
            closeByEsc : true,
            content: BX.message(`TEST_CONSTANT_1`) + lessonDataName + BX.message(`TEST_CONSTANT_2`),
            zIndex: 0,
            offsetLeft: 10,
            offsetTop: 0,
            width: isMobile ? 300 : 500,
            lightShadow: true,
            contentPadding: 10,
            draggable: {
                restrict: false
            },
            buttons: [
                new BX.PopupWindowButton({
                    text: BX.message('CLOSE'),
                    className: "webform-button-link-cancel",
                    events: {
                        click: function () {
                            let url = window.location.href;
                            window.location.replace(url.replace(`&NEED_ATTEMPT=Y`, `&CUSTOM_TESTS_LIST=Y`));
                        }
                    }
                })
            ]
        }
    );
    needAttemptPopup.show();
}

function createMenuItemsOptions(menuItemsOptions) {

    var coursesMenuButton = BX.create('button', {
        props: {
            id: 'courses-popupMenuOptions',
            className: 'ui-btn ui-btn-light-border ui-btn-themes ui-btn-icon-setting webform-cogwheel'
        }
    });
    BX.insertBefore(coursesMenuButton, BX('bx-context-toolbar-edit-course'));

    var buttonRect = BX("courses-popupMenuOptions");
    if (buttonRect) {
        buttonRect = buttonRect.getBoundingClientRect();
        for (let i = 0; i < menuItemsOptions.length; i++) {
            if (menuItemsOptions[i]["items"]) {
                menuItemsOptions[i]["items"] = JSON.parse(menuItemsOptions[i]["items"]);
            }
        }
        var menu = BX.PopupMenu.create(
            "popupMenuOptions",
            BX("courses-popupMenuOptions"),
            menuItemsOptions,
            {
                closeByEsc: true,
                offsetLeft: buttonRect.width / 2,
                angle: false
            }
        );
    }

    BX.bind(BX("courses-popupMenuOptions"), "click", BX.delegate(function () {
        if (BX.data(BX("courses-popupMenuOptions"), "disabled") !== true) {
            menu.popupWindow.show();
        }
    }, this));
}

function changeTTestAdminAction(options) {

    BX.bind(document.querySelector('#t_test_admin_action'), 'change', BX.delegate(function (e) {
        if (e.target.value === 'copy') {
            var copyTest = new BX.PopupWindow(
                "copyTest",
                null,
                {
                    overlay: true,
                    titleBar: {
                        content: BX.create("span", {
                            html: '<strong style="padding-top: 15px; display: inline-block;">' + BX.message('CHOOSE_COURSE') + '</strong>',
                            'props': {'className': 'access-title-bar'}
                        })
                    },
                    content: '<select name="copy_course_id">' + options + '</select>',
                    zIndex: 0,
                    offsetLeft: 0,
                    offsetTop: 0,
                    draggable: {restrict: false},
                    buttons: [
                        new BX.PopupWindowButton({
                            text: BX.message('COPY'),
                            className: "popup-window-button-accept",
                            events: {
                                click: function () {
                                    var ids = [];
                                    var courseId = document.querySelector('[name=copy_course_id]').value;

                                    var table = BX('t_test_admin');

                                    var fields = BX.findChild(table, {'attribute': {'name': 'ID[]'}}, true, true);
                                    fields.forEach(function (checkbox) {
                                        if (checkbox.checked) {
                                            ids.push(checkbox.value);
                                        }
                                    });

                                    BX.ajax({
                                        method: 'POST',
                                        url: '/bitrix/admin/learn_test_admin.php',
                                        data:
                                            {
                                                IDS: ids,
                                                COURSE_ID: courseId,
                                                ACTION: 'COURSE_COPY'
                                            },
                                        onsuccess: function (result) {
                                            location.reload();
                                        }
                                    });
                                }
                            }
                        }),
                        new BX.PopupWindowButton({
                            text: BX.message('CLOSE'),
                            className: "webform-button-link-cancel",
                            events: {
                                click: function () {
                                    this.popupWindow.destroy();
                                }
                            }
                        })
                    ]
                }
            );
            copyTest.show();
        }
    }));
}

function addContentToAdminTabControl(id, lang, lessonPath, questionTypeImage, customQuestionType, questionTypeMatchText, questionTypeMatchImage) {

    var questionType = document.querySelector('[name=QUESTION_TYPE]');
    var select = BX.findPreviousSibling(questionType, {'tag': 'select'},);

    var option = document.createElement("option");
    option.text = BX.message('PICTURE_RESPONSE');
    option.value = '/bitrix/admin/learn_question_edit.php?ID=' + id + '&lang=' + lang + '&LESSON_PATH=' + lessonPath + '&QUESTION_TYPE=M&CUSTOM_QUESTION_TYPE=' + questionTypeImage;

    if (customQuestionType === questionTypeImage) {
        option.selected = true;
    }

    select.add(option);

    var option = document.createElement("option");
    option.text = BX.message('COMPARISON');
    option.value = '/bitrix/admin/learn_question_edit.php?ID=' + id + '&lang=' + lang + '&LESSON_PATH=' + lessonPath + '&QUESTION_TYPE=R&CUSTOM_QUESTION_TYPE=' + questionTypeMatchText;

    if (customQuestionType === questionTypeMatchText
        || customQuestionType === questionTypeMatchImage) {

        option.selected = true;
    }

    select.add(option);
}

function createAnswersWithPictures(questionTypeImage, customQuestionType, questionTypeMatchText, questionTypeMatchImage) {
    let curtAttempt = 0;
    let maxAttempts = 100;
    let interval = setInterval(() => {
        curtAttempt++;
        let generalNode = BX('answers-table');
        if (generalNode) {
            var answersTable = BX('answers-table');
            var answerHead = answersTable.querySelectorAll('.heading td');
            var addBtn = answersTable.parentNode.querySelector('.adm-btn');
            var text = '';
            if (customQuestionType === questionTypeMatchText) {
                text = BX.message('TEXT');
            } else {
                text = BX.message('FILE');
            }

            var checked = '';
            if (customQuestionType === questionTypeMatchImage) {
                checked = 'checked';
            }

            var from = '';
            var to = '';
            if (customQuestionType === questionTypeMatchImage) {
                from = 'CUSTOM_QUESTION_TYPE=' + questionTypeMatchImage;
                to = 'CUSTOM_QUESTION_TYPE=' + questionTypeMatchText;
            } else {
                from = 'CUSTOM_QUESTION_TYPE=' + questionTypeMatchText;
                to = 'CUSTOM_QUESTION_TYPE=' + questionTypeMatchImage;
            }

            var headTd = BX.create('td', {'text': text, 'attrs': {'align': 'center'}});
            var hiddenInput = BX.create('input', {
                'attrs': {
                    'type': 'hidden',
                    'name': 'CUSTOM_QUESTION_TYPE',
                    'value': customQuestionType
                }
            });

            if (customQuestionType !== questionTypeImage) {
                var answerTitle = BX.findChild(BX.findParent(answersTable, {'class': 'adm-detail-content'}), {'class': 'adm-detail-title'});
                var checkbox = BX.create('input', {
                    'attrs': {
                        'id': 'IMAGE_MATCH_TYPE',
                        'name': 'IMAGE_MATCH_TYPE',
                        'type': 'checkbox',
                        'class': 'adm-designed-checkbox',
                        'value': 'Y',
                        'checked': checked
                    }
                });

                let isAdminPanel;
                if (document?.body?.id === 'bx-admin-prefix') {
                    isAdminPanel = true;
                } else {
                    isAdminPanel = false;
                }

                var label = BX.create('label',
                    {
                        'attrs': {
                            'class': 'adm-designed-checkbox-label',
                            'for': 'IMAGE_MATCH_TYPE'
                        },
                        'style': {'width': '185px', 'display': 'inline-block', 'padding-left': '20px', 'margin-bottom': '10px'},
                        'text': BX.message('COMPARISON_WITH_PICTURE'),
                        'events': {
                            "click": () => {
                                let url = window.location.href;
                                if (isAdminPanel) {
                                    window.location.replace(url.replace(from, to));
                                } else {
                                    BX.WindowManager.Get().Close();
                                    new BX.CAdminDialog({
                                        content_url: `/bitrix/admin/learn_question_edit.php?lang=${BX('LANGUAGE_ID')}&COURSE_ID=2&LESSON_PATH=2&${to}&QUESTION_TYPE=R&bxpublic=Y&from_module=learning`,
                                        width: 1200,
                                        height: 600
                                    }).Show()
                                }
                            }
                        }
                    }
                );
                BX.insertAfter(label, answerTitle);
                BX.insertAfter(checkbox, answerTitle);
            }

            BX.bind(addBtn, 'click', function () {
                checkAnswers();
            });

            var answerHeadFlag = 1;
            if (customQuestionType === questionTypeImage) answerHeadFlag = 2;
            BX.insertAfter(headTd, answerHead[answerHeadFlag]);

            BX.insertAfter(hiddenInput, document.querySelector('[name=QUESTION_TYPE]'));

            checkAnswers();
            clearInterval(interval);
        } else {
            if (curtAttempt >= maxAttempts) {
                clearInterval(interval);
            }
        }
    }, 100);
}

function newFileName(ob) {
    var
        str_filename,
        filename,
        str_file = ob.value,
        num = ob.name;

    num = num.substr(num.lastIndexOf("_") + 1);
    str_file = str_file.replace(/\\/g, '/');
    filename = str_file.substr(str_file.lastIndexOf("/") + 1);

    var spanText = BX.findChild(ob.parentNode, {'tag': 'span'});

    spanText.innerText = filename;
}