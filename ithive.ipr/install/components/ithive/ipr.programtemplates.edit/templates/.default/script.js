BX.namespace('Ithive.IPR.Program.Edit');

BX.Ithive.IPR.Program.Edit = {

    /* region Common */
    init: function (params) {
        this.mode = params.mode;
        this.availiableModeList = {
            edit: 'edit',
            create: 'create'
        };
        this.container = BX(params.container);
        this.assessingBtn = BX(params.assessingBtn) || '';
        this.formNode = BX(params.formNode) || '';
        this.componentName = params.componentName;
        this.signedParameters = params.signedParameters;
        this.deadlinePeriodList = params.deadlinePeriodList;
        if (this.container && this.formNode) {
            let $this = this;
            BX.UI.Hint.init(this.container);
            if (this.assessingBtn) {
                BX.bind(this.assessingBtn, 'click', BX.delegate(function (event) {
                    event.preventDefault();
                    $this.bindForm();
                }));
            }
            this.bindCompetencies();
            document.querySelectorAll("[data-issection]").forEach((node) => {
                this.checkSectionCheckbox(node.dataset.id)
            });
        }
        this.data = params.data;
        this.inputNodeList = {
            constant: {
                programType: this.container.querySelector('select[name="program_type"]'),
                deadlinePeriod: this.container.querySelector('select[name="deadline_period"]'),
                sendBossAgreement: this.container.querySelector('input[name="send_boss_agreement"]'),
                targetFunction: this.container.querySelector('input[name="target_function"]'),
                targetPosition: this.container.querySelector('input[name="target_position_search"]'),
                nextProgram: this.container.querySelector('input[name="next_program_search"]'),
                setAutoStart: this.container.querySelector('input[name="set_auto_start"]'),
            },
            dynamic: {
                // To be determined below
            }
        };
        this.resetNodeList = {
            extendedFields: this.container.querySelector('span[data-reset-id="extended_fields"]'),
            targetFunction: this.container.querySelector('span[data-reset-id="target_function"]'),
            targetPosition: this.container.querySelector('span[data-reset-id="target_position"]'),
            nextProgram: this.container.querySelector('span[data-reset-id="next_program"]'),
            autostart: this.container.querySelector('span[data-reset-id="autostart"]'),
        };
        this.departmentsSelector = this.initDepartmentsSelector();
        this.getExtendedFieldsSelect();
        this.setCompetenceDeadline();
        this.addEventsForInputs();
        if (this.mode === this.availiableModeList.edit) {
            this.resetControl();
        }
    },
    bindForm: function () {
        let $this = this;
        let post = this.getAllFormData();

        //todo: вынести в метод валидации
        if (!post['program_name']) {
            alert(BX.message("NOT_SELECTED_NAME"));
            return
        }
        if (!post['compitenties']) {
            alert(BX.message("NOT_SELECTED_COMP"));
            return
        }
        if (post.set_auto_start === 'Y' && post.autostartDepartments.length === 0) {
            BX.addClass(document.getElementById('departments_selector_node'), 'error');
            alert(BX.message('AUTOSTART_DEPARTMENT_ERROR'));
            return;
        }

        // Add deadline competence list
        let competenceDeadlineList = {};
        let competenceDeadlineNodeList = this.container.querySelectorAll('input[data-logic="competence_deadline"]');
        competenceDeadlineNodeList.forEach(function (node, index) {
            competenceDeadlineList[node.dataset.competenceId] = node.value
        });
        post.competence_deadline = competenceDeadlineList;

        $this.assessingBtn.disabled = true;
        BX.ajax.post(
            '/bitrix/components/ithive/ipr.programtemplates.edit/templates/.default/ajax.php',
            post,
            function (data) {
                if (data !== "error") {
                    BX.SidePanel.Instance.destroy("/bitrix/components/ithive/ipr.programtemplates.list/templates/.default/editTemplate.php");
                    $this.assessingBtn.disabled = false;
                } else {
                    let warningPopup = new BX.PopupWindow('ipr_create_warning', '', {
                        width: 500,
                        autoHide: true,
                        titleBar: BX.message('WARNING'),
                        offsetTop: 1,
                        lightShadow: true,
                        closeIcon: false,
                        closeByEsc: true,
                        overlay: true,
                        content: BX.message('WARNING'),
                        buttons: [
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
                    });
                    warningPopup.show();
                    $this.assessingBtn.disabled = false;
                }
            }
        );
    },
    getAllFormData: function () {
        let form = BX(this.formNode),
            prepared = BX.ajax.prepareForm(form),
            i;

        for (i in prepared.data) {
            if (prepared.data.hasOwnProperty(i) && i === '') {
                delete prepared.data[i];
            }
        }

        if (this.departmentsSelector) {
            prepared.data.autostartDepartments = this.departmentsSelector.getTags().map((tagItem) => tagItem.id);
        }

        return !!prepared && prepared.data ? prepared.data : {};
    },
    addEventsForInputs: function () {
        let $this = this;
        for (let key in this.inputNodeList.constant) {
            if (key === 'targetPosition' || key === 'nextProgram') {
                BX.bind(this.inputNodeList.constant[key].nextElementSibling, "change", BX.delegate(
                    function (event) {
                        let realInputNode = event.target;
                        let searchInputNode = realInputNode.parentNode.querySelector('input[type=text]');
                        let contentNode = searchInputNode.parentElement.nextElementSibling;
                        let optionNodeList = contentNode.querySelectorAll(`div.ipe__option`);

                        if (optionNodeList) {
                            if (realInputNode.value) {
                                let optionNodeList = contentNode.querySelectorAll(`div.ipe__option`);
                                optionNodeList.forEach(function (node) {
                                    if (node.dataset.id === realInputNode.value) {
                                        searchInputNode.value = node.innerText;
                                    }
                                })
                            } else {
                                searchInputNode.value = '';
                            }

                            contentNode.innerHTML = '';
                            BX.removeClass(contentNode, 'border_button');
                            $this.resetControl();
                        }
                    }, this
                ));
            }
        }

        BX.bind(this.inputNodeList.constant.setAutoStart, 'click', this.toggleAutostartCleanNode.bind(this));
    },

    toggleAutostartCleanNode: function () {
        const isChecked = this.inputNodeList.constant.setAutoStart.checked;
        const hasTags = this.departmentsSelector.getTags().length > 0;

        const resetNode = this.container.querySelector('[data-reset-id="autostart"]');

        if (isChecked || hasTags) {
            BX.show(resetNode);
        }
        else {
            BX.hide(resetNode);
        }
    },
    /* endregion */

    /* region Competence data - right block*/
    bindCompetencies: function () {
        let nodeLi = this.container.querySelectorAll('.competenties-section'),
            i;

        for (i in nodeLi) {
            if (nodeLi.hasOwnProperty(i)) {
                var ulNode = nodeLi[i].nextSibling.nextSibling;
                if (ulNode) {

                    BX.addClass(nodeLi[i].parentNode, 'subsection');

                    if (nodeLi[i].parentNode.querySelector('.ipr-col.opener'))
                        BX.addClass(nodeLi[i].parentNode, 'active');

                    BX.bind(nodeLi[i], 'click', BX.proxy(this.showByClick, this));
                }
            }
        }
    },
    showByClick: function (event) {
        let target = event.target || event.srcElement,
            parentNode = target.parentNode,
            nodeNext = target.nextSibling.nextSibling,
            getActive = parentNode.querySelector('active');
        if (BX.hasClass(parentNode, 'subsection')) {
            new BX.easing({
                duration: 500,
                start: {opacity: 0},
                finish: {opacity: 100},
                transition: BX.easing.transitions.linear,
                step: function (state) {
                    nodeNext.style.opacity = state.opacity / 100;
                },
                complete: function () {
                    nodeNext.removeAttribute('style');
                }
            }).animate();

            if (getActive)
                BX.removeClass(getActive, 'active');

            if (BX.hasClass(parentNode, 'active')) {
                BX.removeClass(parentNode, 'active');
            } else {
                BX.addClass(parentNode, 'active');
            }
        }
    },
    checkSelectedCompetencies: function (sectionNode, usercompList = []) {
        let $this = this;
        let sectionId = sectionNode.dataset.id;
        if (!!sectionId) {
            if (sectionNode.classList.contains('partial')) {
                sectionNode.classList.remove('partial');
                sectionNode.checked = true;
                document.querySelectorAll("[data-sectionid='" + sectionId + "']").forEach((node) => {
                    node.checked = true;
                    this.checkCompetenceDuplicates(node)
                })
            } else {
                let checked = sectionNode.checked;
                document.querySelectorAll("[data-sectionid='" + sectionId + "']").forEach((node) => {
                    node.checked = checked;
                    this.checkCompetenceDuplicates(node);
                    if (!!node.dataset.issection) {
                        this.checkSelectedCompetencies(node, usercompList)
                    }
                    if (node.checked === false) {
                        $this.removeDayInput(node);
                    }
                })
            }
            this.checkSectionCheckbox(sectionId)
        }
    },
    checkSectionCheckbox: function (sectionId) {
        let $this = this;
        if (!!sectionId) {
            let sectionNode = BX('competenties-section-' + sectionId);
            if (!!sectionNode) {
                let allCount = 0;
                let checkedCount = 0;
                document.querySelectorAll("[data-sectionid='" + sectionId + "']").forEach((node) => {
                    if (node.checked) {
                        checkedCount++;
                    } else {
                        $this.removeDayInput(node);
                    }
                    allCount++;
                })
                sectionNode.checked = false
                if (sectionNode.classList.contains('partial')) {
                    sectionNode.classList.remove('partial')
                }
                if (checkedCount > 0) {
                    if (checkedCount === allCount) {
                        sectionNode.checked = true
                    } else {
                        sectionNode.classList.add('partial')
                    }
                }
                if (!!sectionNode.dataset.sectionid) {
                    this.checkSectionCheckbox(sectionNode.dataset.sectionid)
                }
            }
        }
    },
    checkCompetenceDuplicates: function (competenceNode = false) {
        let $this = this;
        if (!!competenceNode) {
            document.querySelectorAll("[data-id='" + competenceNode.dataset.id + "']").forEach((node) => {
                node.checked = competenceNode.checked;
                this.checkSectionCheckbox(node.dataset.sectionid);
                let inputDayNode = node?.nextElementSibling?.nextElementSibling?.nextElementSibling;
                if (node.checked === true) {
                    $this.addDayInput(node);
                } else {
                    $this.removeDayInput(node);
                }
            })
        }
    },
    addDayInput: function (node, value = '') {
        if (node.name === 'compitenties[]') {
            node.nextElementSibling.nextElementSibling.insertAdjacentHTML(
                'afterend',
                `
                <div class="day_container">
                    <input
                            type="text"
                            class="input_day"
                            value="${value ? value : 5}"
                            name="competence_deadline[]"
                            data-competence-id="${node.dataset.id}"
                            data-logic="competence_deadline"
                            onchange="BX.Ithive.IPR.Program.Edit.controlCompetenceDay(event)"
                            maxlength="3"
                    >
                    <span class="label-title">
                        ${BX.message('DAY')}
                    </span>
                </div>
                `
            );
        }
    },
    removeDayInput: function (node) {
        if (node.name === 'compitenties[]') {
            node?.nextElementSibling?.nextElementSibling?.nextElementSibling?.remove();
        }
    },
    controlCompetenceDay: function (event) {
        event.preventDefault();
        let targetNode = event.target;
        let needReset = false;
        let val = targetNode.value;
        let valid = '1234567890';
        for (let i = 0; i < val.length; i++) {
            if (val[i] === '0' && i === 0) {
                needReset = true;
                break;
            }
            if (!valid.includes(val[i])) {
                needReset = true;
                break;
            }
        }
        if (!val) {
            needReset = true;
        }
        if (needReset) {
            targetNode.value = 5;
        } else {
            let allSuchCompetenceInputList = this.container.querySelectorAll(`input[data-competence-id="${targetNode.dataset.competenceId}"]`);
            allSuchCompetenceInputList.forEach(function (node) {
                if (node !== targetNode) {
                    node.value = val;
                }
            });
        }
    },
    setCompetenceDeadline: function () {
        let $this = this;
        if ($this.data.deadlineCompetenceList) {
            let competenceCheckedNodeList = $this.container.querySelectorAll('input[checked]');
            competenceCheckedNodeList.forEach(function (node) {
                $this.addDayInput(node, $this.data.deadlineCompetenceList[node.dataset.id]);
            });
        }
    },
    /* endregion */

    /* region Common data - left block */
    processSearch: function (event) {
        event.preventDefault();
        let targetNode = event.target;
        let val = targetNode.value;
        let optionContentNode = targetNode.parentElement.nextElementSibling;
        targetNode.style.width = getComputedStyle(targetNode).width;
        optionContentNode.style.width = getComputedStyle(targetNode).width;
        BX.addClass(optionContentNode, 'border_button');
        let logic = targetNode.nextElementSibling.name;
        let data = {};
        switch (logic) {
            case 'target_position':
                data = this.data.positionList;
                break;
            case 'next_program':
                data = this.data.programList;
                break;
        }
        if (!optionContentNode.hasChildNodes()) {
            for (let key in data) {
                optionContentNode.insertAdjacentHTML(
                    'afterbegin',
                    `
                    <div
                        class="ipe__option"
                        data-id="${key}"
                        data-text="${data[key]}"
                        onclick="BX.Ithive.IPR.Program.Edit.setValueFromSearch(event)"
                        >
                        ${data[key]}
                    </div>
                    `
                )
            }
        }
        let optionNodeList = optionContentNode.querySelectorAll('div.ipe__option');
        if (val.length >= 3)
        {
            optionNodeList.forEach(function (node, index){
                let option = node.dataset.id;
                if (data[option].toUpperCase().includes(val.toUpperCase()))
                {
                    node.style.display = 'block';
                } else {
                    node.style.display = 'none';
                }
            });
        } else {
            optionNodeList.forEach(function (node, index){
                node.style.display = 'block';
            });
        }
    },
    setValueFromSearch: function (event) {
        event.preventDefault();
        let targetNode = event.target;
        let contentOptionNode = targetNode.parentElement;
        let realInputNode = targetNode.parentElement.previousElementSibling.lastElementChild;
        let searchInputNode = realInputNode.previousElementSibling;
        realInputNode.value = targetNode.dataset.id;

        BX.fireEvent(realInputNode, 'change');

        searchInputNode.value = targetNode.dataset.text;
        contentOptionNode.innerHTML = '';
    },
    controlAdditionalBlock: function (event) {
        event.preventDefault();
        let targetNode = event.target;
        if (targetNode.tagName.toUpperCase() === 'SPAN') {
            targetNode = targetNode.parentElement;
        }
        let additionalBlockNode = targetNode.parentElement.nextElementSibling;
        let textStatusNode = targetNode.firstElementChild;
        if (additionalBlockNode.style.display === 'none') {
            additionalBlockNode.style.display = 'block';
            textStatusNode.innerText = BX.message('HIDE');
        } else {
            additionalBlockNode.style.display = 'none';
            textStatusNode.innerText = BX.message('SET');
        }
    },
    changeDeadLinePeriod: function () {
        let selectedProgramType = this.inputNodeList.constant.programType.value;
        this.inputNodeList.constant.deadlinePeriod.innerHTML = '';
        switch (selectedProgramType) {
            case 'PROGRAM_IPR':
                for (let key in this.data.deadlinePeriodList.PERIOD) {
                    this.inputNodeList.constant.deadlinePeriod.insertAdjacentHTML(
                        'beforeend',
                        `<option value="${this.data.deadlinePeriodList.PERIOD[key].ID}">${this.data.deadlinePeriodList.PERIOD[key].VALUE}</option>`
                    );
                }
                break;
            case 'PROGRAM_PIS':
                for (let key in this.data.deadlinePeriodList.PERIOD_PIS) {
                    this.inputNodeList.constant.deadlinePeriod.insertAdjacentHTML(
                        'beforeend',
                        `<option value="${this.data.deadlinePeriodList.PERIOD_PIS[key].ID}">${this.data.deadlinePeriodList.PERIOD_PIS[key].VALUE}</option>`
                    );
                }
                break;
        }
    },
    getExtendedFieldsSelect: function () {
        let extendedFieldsNode = this.container.querySelector('div.block_additional');
        let selectNodeList = extendedFieldsNode.querySelectorAll('select');
        if (selectNodeList?.length) {
            for (let i = 0; i < selectNodeList.length; i++) {
                this.inputNodeList.dynamic[selectNodeList[i].name] = selectNodeList[i];
            }
        }
    },
    resetControl: function () {
        let $this = this;
        // extendedFields
        let exFieldsSet = false;
        for (let key in $this.inputNodeList.dynamic) {
            if ($this.inputNodeList.dynamic[key].value) {
                exFieldsSet = true;
            }
        }
        if (exFieldsSet) {
            $this.resetNodeList.extendedFields.style.display = 'block';
        } else {
            $this.resetNodeList.extendedFields.style.display = 'none';
        }
        // targetFunction
        if ($this.inputNodeList.constant.targetFunction.value !== '') {
            $this.resetNodeList.targetFunction.style.display = 'block';
        } else {
            $this.resetNodeList.targetFunction.style.display = 'none';
        }
        // targetPosition
        if ($this.inputNodeList.constant.targetPosition.value) {
            $this.resetNodeList.targetPosition.style.display = 'block';
        } else {
            $this.resetNodeList.targetPosition.style.display = 'none';
        }
        // nextProgram
        if ($this.inputNodeList.constant.nextProgram.value) {
            $this.resetNodeList.nextProgram.style.display = 'block';
        } else {
            $this.resetNodeList.nextProgram.style.display = 'none';
        }
    },
    resetAdditionalData: function (event, logic) {
        event.preventDefault();
        let targetNode = event.target;
        switch (logic) {
            case 'extended_fields':
                for (let key in this.inputNodeList.dynamic) {
                    this.inputNodeList.dynamic[key].value = '';
                }
                break;
            case 'target_function':
                this.inputNodeList.constant.targetFunction.value = '';
                break;
            case 'target_position':
                this.inputNodeList.constant.targetPosition.value = '';
                this.inputNodeList.constant.targetPosition.nextElementSibling.value = '';
                break;
            case 'next_program':
                this.inputNodeList.constant.nextProgram.value = '';
                this.inputNodeList.constant.nextProgram.nextElementSibling.value = '';
                break;
            case 'autostart':
                this.inputNodeList.constant.setAutoStart.checked = false;
                this.departmentsSelector.removeTags();
                break;
        }
        targetNode.style.display = 'none';
    },
    /* endregion */

    initDepartmentsSelector: function () {
        const preselectedItems = this.data.selectedDepartmentIds.map((strId) => ([
            'ithive-department',
            strId,
        ]));

        const rootNode = document.getElementById('departments_selector_node');

        const tagSelector = new BX.UI.EntitySelector.TagSelector({
            id: 'departments',
            multiple: 'Y',
            dialogOptions: {
                context: 'IPR_TEMPLATE_EDIT_DEPARTMENT_SELECTOR',
                entities: [
                    {
                        id: 'ithive-department',
                        dynamicLoad: true,
                        dynamicSearch: true,
                    },
                ],
                recentTabOptions: {
                    visible: false,
                },
                preselectedItems: preselectedItems,
            },
            events: {
                onAfterTagAdd: () => {
                    this.toggleAutostartCleanNode();
                    BX.removeClass(rootNode, 'error');
                },
                onAfterTagRemove: this.toggleAutostartCleanNode.bind(this),
            },
        });
        tagSelector.renderTo(rootNode);

        return tagSelector;
    },
};