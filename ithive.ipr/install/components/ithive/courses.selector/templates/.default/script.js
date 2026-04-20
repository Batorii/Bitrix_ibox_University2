BX.namespace("BX.IPR.Courses.Selector");

(function() {

    BX.IPR.Courses.Selector = {

        //Format dd.mm.YYYY
        checkDate: function (dateString) {
            if (!/^\d{1,2}\.\d{1,2}\.\d{4}$/.test(dateString))
                return false;

            let parts = dateString.split(".");
            let day = parseInt(parts[0], 10);
            let month = parseInt(parts[1], 10);
            let year = parseInt(parts[2], 10);

            if (year < 1000 || year > 3000 || month == 0 || month > 12)
                return false;

            let monthLength = [31, 28, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31];

            if (year % 400 == 0 || (year % 100 != 0 && year % 4 == 0))
                monthLength[1] = 29;

            return day > 0 && day <= monthLength[month - 1];
        },
        selectAllUsers: function (selector){
            const getAllCheckboxUsers = document.querySelectorAll('input[name="users[]"]')
            if (selector.checked){
                getAllCheckboxUsers.forEach(el => {
                    if (!el.disabled){
                        el.checked = true;
                    }
                })
            } else {
                getAllCheckboxUsers.forEach(el => {
                    if (!el.disabled){
                        el.checked = false;
                    }
                })
            }
        },
        controlCheckAll: function (controlNode) {
            let checkboxNodeList = document.querySelectorAll('[name="tests[]"][type="checkbox"]');
            checkboxNodeList.forEach(function (node){
                node.checked = controlNode.checked === true;
            });
            BX.IPR.Courses.Selector.controlDateStepAll();
        },
        addDays: function (calendarNode, addFrom) {
            let step = document.getElementById('control_step_day').value;
            if (addFrom !== '')
            {
                let result = '';
                if (step !== '0') {
                    let dateString = addFrom.split('.');
                    let jsDateString = dateString[2] + ',' + dateString[1] + ',' + dateString[0];
                    let dateObject = new Date(jsDateString);
                    let newDate = dateObject.setDate(dateObject.getDate() + Number(step));
                    let newJsDate = new Date(newDate);
                    let dd = newJsDate.getDate().toString();
                    if (dd < 10) {
                        dd = '0' + dd;
                    }
                    let mm = (newJsDate.getMonth() + 1).toString();
                    if (mm < 10) {
                        mm = '0' + mm;
                    }
                    let yyyy = newJsDate.getFullYear();
                    result = dd + '.' + mm + '.' + yyyy;
                } else {
                    result = addFrom;
                }
                calendarNode.value = result;
            }
        },
        controlDateStepAll: function () {
            let $this = this;
            let addFrom = '';
            let testDateNodeList = document.querySelectorAll('[name="testdate[]"]');
            let testDateNodeListTestChecked = [];
            testDateNodeList.forEach(function (node, index){
                if (node.parentElement.previousElementSibling.previousElementSibling.lastElementChild.checked) {
                    testDateNodeListTestChecked.push(node);
                } else {
                    node.value = '';
                }
            });
            testDateNodeListTestChecked.forEach(function (node, index){
                if (index === 0) {
                    if (document.getElementById('control_test_date') !== null && document.getElementById('control_test_date') !== undefined) {
                        node.value = document.getElementById('control_test_date').value;
                    }
                } else {
                    $this.addDays(node, addFrom);
                }
                addFrom = node.value;
            });
        },
        init: function (courseId) {

            BX.ready(function () {
                const departmentTagSelector = new BX.UI.EntitySelector.TagSelector({
                    dialogOptions: {
                        context: 'select_course',
                        entities: [
                            {
                                id: 'department',
                                options: {
                                    selectMode: 'departmentsOnly',
                                }
                            },
                        ],
                    },
                    multiple: false
                });

                departmentTagSelector.renderTo(document.getElementById('structure'));

                BX.bindDelegate(
                    document.body, 'click', {className: 'get-users'},
                    function () {
                        if (departmentTagSelector.tags.length > 0) {
                            const post = {
                                action: 'get_users',
                                COURSE_ID: courseId,
                                DEPT_ID: departmentTagSelector.tags[0].id,
                            };
                            if (BX('subdevision').checked) {
                                post.subdevision = 'Y';
                            }
                            if (BX('position').value !== '') {
                                post.position = BX('position').value;
                            }
                            if (BX('user_name').value !== '') {
                                post.user_name = BX('user_name').value;
                            }

                            BX.ajax.post(
                                '/university/learning/setcourse.php',
                                post,
                                function (data) {
                                    $("#courses_users_list").html(data).removeClass("ithive-hidden");
                                }
                            );

                        } else {
                            alert(BX.message('COURSES_WARNING_DEPT'));
                            return;
                        }
                    }
                );

            });
        }
    };
})();
