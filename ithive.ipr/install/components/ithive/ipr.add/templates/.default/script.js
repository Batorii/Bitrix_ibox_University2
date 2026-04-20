BX.namespace("BX.Ithive.IPR.Program.IprAdd");

BX.Ithive.IPR.Program.IprAdd = {

    /* region Common */
    /**
    * Object initialization
    *
    * @param params
    */
    init: function(params) {
        this.userId = params.userId;
        this.mode = params.mode;
        this.container = params.container;
        this.title = params.title;
        this.submitBtnNode = BX(params.submitBtnNode) || '';
        this.tagSelectorDataList = params.tagSelectorDataList;
        this.inputNodeList = {
            templateCurrent: this.container.querySelector('input[name="template_current"]'),
            manager: this.container.querySelector('input[name="manager"]'),
            sendBossAgreement: this.container.querySelector('input[name="send_boss_agreement"]'),
            term: this.container.querySelector('select[name="term"]'),
            targetFunction: this.container.querySelector('input[name="target_function"]'),
            targetPosition: this.container.querySelector('input[name="target_position"]'),
            templateNext: this.container.querySelector('input[name="template_next"]'),
        };
        this.resetNodeList = {
            targetFunction: this.container.querySelector('span[data-reset-id="target_function"]'),
            targetPosition: this.container.querySelector('span[data-reset-id="target_position"]'),
            templateNext: this.container.querySelector('span[data-reset-id="next_program"]')
        };
        this.tagSelectorList = {
            /* will be added below*/
        };
        this.programList = params.programList;
        this.positionList = params.positionList;
        this.run();
    },

    /**
    * Run object logic
    */
    run: function() {
        BX.UI.Hint.init(this.container);
        this.addTagSelectorList();
        this.bindProgramTemplate();
        this.customClose();
        this.createButtonHandler();
    },
    /* endregion*/

    /**
    * Add tagSelector list to layout
    */
    addTagSelectorList: function() {
        let $this = this,
            tagSelectorEntity;
        for (let tagSelectorId in this.tagSelectorDataList) {
            let inputValueNode = this.container.querySelector(`input[name="${tagSelectorId}"]`);
            if (inputValueNode) {
                this.tagSelectorDataList[tagSelectorId].events = {
                    onBeforeTagAdd: function(event) {
                        inputValueNode.value = event.getData().tag.id;
                    },
                    onAfterTagAdd: function(event) {
                        $this.controlResetButton();
                        BX.fireEvent(
                            $this.container.querySelector(`input[name="${tagSelectorId}"]`),
                            "change"
                        );
                    },
                    onTagRemove: function() {
                        inputValueNode.value = "";
                        $this.controlResetButton();
                        BX.fireEvent(
                            $this.container.querySelector(`input[name="${tagSelectorId}"]`),
                            "change"
                        );
                    },
                }
                tagSelectorEntity = new BX.UI.EntitySelector.TagSelector(this.tagSelectorDataList[tagSelectorId]);
                this.tagSelectorList[tagSelectorId] = tagSelectorEntity;
                tagSelectorEntity.renderTo(BX(tagSelectorId));
            }
        }
    },

    /**
    * Bind change event for current template
    */
    bindProgramTemplate: function() {
        let $this = this,
            currentTemplateInput = document.querySelector(`input[name="template_current"]`);
        if (currentTemplateInput) {
            currentTemplateInput.addEventListener("change", function() {
                $this.synchronizeProgramTemplate(currentTemplateInput.value);
            })
        }
    },

    /**
    * Custom slider closing function
    */
    customClose: function() {
        let $this = this,
            template = false,
            tFunction = false,
            tPosition = false,
            nextTemplate = false,
            competencies = false;

        BX.addCustomEvent("SidePanel.Slider:onClose", (event) => {
            template = $this.completionClose("template");
            tPosition = $this.completionClose("position");
            tFunction = $this.completionClose("function");
            nextTemplate = $this.completionClose("next_template");
            competencies = $this.completionClose("competencies");

            if (template || tFunction || tPosition || nextTemplate || competencies) {
                // Content for popup
                let content = `
                    <div class="ithive_popup__header">
                        <span>${BX.message("IPR_POPUP_CLOSE_TITLE")}</span>
                    </div>
                    <div class="ithive_popup__delimiter"></div>
                    <div class="ithive_popup__content">
                        <span>${BX.message("WARNING_CANCEL_PROGRAM")}</span>
                    </div>
                `;
        
                // Creating popup
                let popup = BX.PopupWindowManager.create("exit_from_create_program", null, {
                    content: content,
                    width: 450,
                    height: 180,
                    zIndex: 100,
                    padding: 0,
                    closeIcon: {
                        height: "60px",
                        width: "50px"
                    },
                    titleBar: "",
                    closeByEsc: true,
                    darkMode: false,
                    autoHide: false,
                    draggable: false,
                    resizable: false,
                    lightShadow: true,
                    angle: false,
                    overlay: {
                        backgroundColor: "black",
                        opacity: 750
                    },
                    buttons: [
                        new BX.PopupWindowButton({
                            text: BX.message("IPR_ADD_CANCEL_BTN2"),
                            className: "ui-btn ui-btn-danger",
                            events: {
                                click: function() {
                                    event.getSlider().destroy();
                                }
                            }
                        }),
        
                        new BX.PopupWindowButton({
                            text: BX.message("IPR_ADD_RESUME_BTN"),
                            className: "ui-btn ui-btn-link",
                            events: {
                                click: function() {
                                    popup.close();
                                }
                            }
                        }),
                    ],
                    events: {
                        onPopupClose: function() {
                            popup.destroy();
                        }
                    }
                });
                popup.show();
                event.denyAction();
            }

            // We block it when showing startup errors
            if (document.querySelector("#from_create_program")) {
                event.denyAction();
            }
        });
    },

    /**
     * Create button handler
     */
    createButtonHandler: function () {
        let $this = this;
        if (this.submitBtnNode) {
            BX.bind(this.submitBtnNode, 'click', BX.delegate(function (e) {
                e.preventDefault();
                $this.changeSubmitButtonState(false);
                $this.create();
            }));
        }
    },

    /**
     * Change submit button state
     * @param {boolean} active Active.
     */
    changeSubmitButtonState: function (active) {
        if (this.submitBtnNode) {
            this.submitBtnNode.disabled = !active;
            this.submitBtnNode.classList.toggle('ui-btn-wait', !active);
        }
    },

    /**
    * Checking the fields before showing the popup
    */
    completionClose: function(field) {
        let ret = false;

        switch (field) {
            case "template":
                if (this.inputNodeList.templateCurrent && this.inputNodeList.templateCurrent.value !== "") {
                    ret = true;
                }
                break;
            case "position":
                if (this.inputNodeList.targetPosition && this.inputNodeList.targetPosition.value !== "") {
                    ret = true;
                }
                break;
            case "function":
                if (this.inputNodeList.targetFunction && this.inputNodeList.targetFunction.value !== "") {
                    ret = true;
                }
                break;
            case "next_template":
                if (this.inputNodeList.templateNext && this.inputNodeList.templateNext.value !== "") {
                    ret = true;
                }
                break;
            case "competencies":
                let comp = document.querySelectorAll(`[name="competenceList[]"]:checked`);
                
                if (comp.length > 0) {
                    ret = true;
                }

                break;
            default:
                break;
        }

        return ret;
    },

    /* region Additional block*/
    /**
    * Show or hide additional block on layout
    *
    * @param event
    */
    controlAdditionalBlock: function(event) {
        event.preventDefault();
        let targetNode = event.target;
        if (targetNode.tagName.toUpperCase() === "SPAN") {
            targetNode = targetNode.parentElement;
        }
        let additionalBlockNode = targetNode.parentElement.nextElementSibling;
        let textStatusNode = targetNode.firstElementChild;
        if (additionalBlockNode.classList.contains("display_none")) {
            additionalBlockNode.classList.remove("display_none");
            textStatusNode.innerText = BX.message("HIDE");
        } else {
            additionalBlockNode.classList.add("display_none");
            textStatusNode.innerText = BX.message("SET");
        }
    },

    /**
    * Show or hide button "Clean"
    */
    controlResetButton: function() {
        // targetFunction
        if (this.inputNodeList.targetFunction) {
            if (this.inputNodeList.targetFunction.value !== "") {
                this.resetNodeList.targetFunction.classList.remove("display_none");
            } else {
                this.resetNodeList.targetFunction.classList.add("display_none");
            }
        }
        // targetPosition
        if (this.inputNodeList.targetPosition && this.resetNodeList.targetPosition) {
            if (this.inputNodeList.targetPosition.value) {
                this.resetNodeList.targetPosition.classList.remove("display_none");
            } else {
                this.resetNodeList.targetPosition.classList.add("display_none");
            }
        }
        // templateNext
        if (this.inputNodeList.templateNext) {
            if (this.inputNodeList.templateNext.value !== "") {
                this.resetNodeList.templateNext.classList.remove("display_none");
            } else {
                this.resetNodeList.templateNext.classList.add("display_none");
            }
        }
    },

    /**
    * Clean additional block data todo
    *
    * @param event
    * @param logic
    */
    resetAdditionalData: function(event, logic) {
        if (event) {
            event.preventDefault();
            let targetNode = event.target;
            targetNode.classList.add("display_none");
        }
        
        switch (logic) {
            case "target_function":
                this.inputNodeList.targetFunction.value = "";
                break;
            case "template_next":
            case "target_position":
                this.tagSelectorList[logic].removeTags();
                break;
        }
    },
    /* endregion*/

    /**
    * Updating the completion date from the deadline
    * 
    * @param optionNode 
    */
    setDateClose: function(optionNode) {
        let nodeDateClose = BX("pis-date-close");
        let optionDate = optionNode.options[optionNode.selectedIndex].dataset.date;
        nodeDateClose.setAttribute("placeholder", optionDate);
        nodeDateClose.value = optionDate;
    
        this.checkWarningDeadlineDate();
    },

    /**
    * Checking deadlines for competencies
    */
    checkWarningDeadlineDate: function() {
        let isWarningTerm = false,
            isWarningCur = false,
            competenciesListNode = document.querySelector(".ipr_block__right"),
            inputsCompetenciesList = competenciesListNode.querySelectorAll('[name="competenceList[]"]'),
            programDeadline = BX("pis-date-close"),
            strDeadline = programDeadline.value.split("."),
            deadline = new Date(strDeadline[2] + "-" + strDeadline[1] + "-" + strDeadline[0]),
            currentDate = (new Date()).getTime() - 24 * 60 * 60 * 1000,
            currentWarning = document.querySelector("#warning-comp-deadline");

        inputsCompetenciesList.forEach((input) => {
            if (input.checked) {
                let id = input.dataset.id,
                    strDate = document.querySelector(`[data-competence-id="${id}"] input`).value.split("."),
                    date = new Date(strDate[2] + "-" + strDate[1] + "-" + strDate[0]),
                    flagWarning = document.querySelector(`[data-competence-id="${id}"] .competence_flag`);
                if (deadline.getTime() < date.getTime() || currentDate > date.getTime()) {
                    if (deadline.getTime() < date.getTime()) {
                        isWarningTerm = true;
                    } else {
                        isWarningCur = true;
                    }

                    if (!flagWarning.classList.contains("warning")) {
                        flagWarning.classList.add("warning");
                    }
                } else {
                    if (flagWarning.classList.contains("warning")) {
                        flagWarning.classList.remove("warning");
                    }
                }
            }
        });

        if (isWarningCur) {
            if (currentWarning.classList.contains("display_none")) {
                currentWarning.classList.remove("display_none");
            }
        } else {
            if (!currentWarning.classList.contains("display_none")) {
                currentWarning.classList.add("display_none");
            }
        }

        if (isWarningTerm) {
            if (!programDeadline.classList.contains("warning")) {
                programDeadline.classList.add("warning");
            }

            if (BX("warning-program-deadline-date").classList.contains("display_none")) {
                BX("warning-program-deadline-date").classList.remove("display_none");
            }
        } else {
            if (programDeadline.classList.contains("warning")) {
                programDeadline.classList.remove("warning");
            }

            if (!BX("warning-program-deadline-date").classList.contains("display_none")) {
                BX("warning-program-deadline-date").classList.add("display_none");
            }
        }
    },

    /**
    * Updating the data according to the selected template
    * 
    * @param templateId 
    */
    synchronizeProgramTemplate: function(templateId) {
        let sendBoss = document.querySelector("#send_boss_agreement"),
            term = document.querySelector(`[name="term"]`),
            dateClose = document.querySelector(`[name="date_close"]`),
            targetFunction = document.querySelector(`[name="target_function"]`),
            targetPosition = document.querySelector(`[name="target_position"]`),
            templateNext = document.querySelector(`[name="template_next"]`);

        if (targetPosition.value !== "") {
            this.resetAdditionalData(false, "target_position");
        }

        if (templateNext.value !== "") {
            this.resetAdditionalData(false, "template_next");
        }

        targetFunction.value = "";

        if (!templateId) {
            sendBoss.checked = false;
            term.selectedIndex = 0;
            BX.Ithive.IPR.Competence.List.compProgramTemplate();
        } else {
            let settings = this.programList[templateId],
                iSelect = 0;
                date = "";

            sendBoss.checked = settings.SEND_BOSS ? true : false;
            
            if (settings.DEADLINE_PROGRAM) {
                [...term.children].forEach((opt, ind) => {
                    if (Number(opt.dataset.id) === Number(settings.DEADLINE_PROGRAM)) {
                        iSelect = ind;
                        date = opt.dataset.date;
                    }
                });
            }

            term.selectedIndex = iSelect;
            dateClose.placeholder = date;
            dateClose.value = date;
            targetFunction.value = settings.TARGET_FUNCTION;

            if (settings.TARGET_POSITION.ID !== "" && this.positionList[settings.TARGET_POSITION.ID]) {
                this.tagSelectorList["target_position"].addTag({
                    id: settings.TARGET_POSITION.ID,
                    entityId: "ithive_iblock_tree",
                    title: settings.TARGET_POSITION.NAME
                });
            }

            if (settings.NEXT_PROGRAM.ID !== "" && this.programList[settings.NEXT_PROGRAM.ID]) {
                this.tagSelectorList["template_next"].addTag({
                    id: settings.NEXT_PROGRAM.ID,
                    entityId: "ithive_iblock_tree",
                    title: settings.NEXT_PROGRAM.NAME
                });
            }

            BX.Ithive.IPR.Competence.List.compProgramTemplate(this.programList[templateId].COMPETENCIES);
        }

        this.controlResetButton();
    },

    /* region Create ipr*/
    create: function() {
        let $this = this,
            text = this.createComplect();

        if (text !== "") {
            let popup = BX.PopupWindowManager.create("from_create_program", null, {
                content: `<div class="ithive_popup__content"><span>${text}</span></div>`,
                width: 300,
                height: 130,
                overlay: {
                    backgroundColor: "black",
                    opacity: 750
                },
                buttons: [
                    new BX.PopupWindowButton({
                        text: "OK",
                        className: "ui-btn ui-btn-primary",
                        events: {
                            click: function() {
                                popup.close();
                                $this.changeSubmitButtonState(true);
                            }
                        }
                    }),
                ],
                events: {
                    onPopupClose: function() {
                        popup.destroy();
                    }
                }
            });

            popup.show();
        } else {
            let data = this.getFormData();

            if (Object.keys(data).length > 0) {
                BX.ajax.runComponentAction(
                    "ithive:ipr.add",
                    "create",
                    {
                        mode: "class",
                        data:  {DATA: data},
                    }
                ).then(function(res) {
                    let sliderTop = BX.SidePanel.Instance.getTopSlider();
                    BX.SidePanel.Instance.getOpenSliders().forEach((slider) => {
                        if (res.data) {
                            BX.SidePanel.Instance.open("/company/personal/user/" + $this.userId + "/ipr/show/" + res.data + "/", {});
                            sliderTop.close();
                            sliderTop.destroy();
                        } else {
                            slider.reload();
                            $this.changeSubmitButtonState(true);
                        }
                    });
                });
            }
        }
    },

    /**
    * Checking the required fields
    * 
    * @return string 
    */
    createComplect: function() {
        if (this.mode === "ipr" || this.mode === "pis") {
            if (this.inputNodeList.templateCurrent.value === "") {
                return BX.message("NOT_SELECTED_TEMPLATE");
            }
        }

        if (this.inputNodeList.manager.value === "") {
            return BX.message("NOT_SELECTED_MANAGER");
        } else {
            let managerId = this.inputNodeList.manager.value.slice(1);

            if (Number(managerId) === Number(this.userId)) {
                return BX.message("SELECTED_NOT_CORRECT_MANAGER");
            }
        }

        if (document.querySelectorAll('[name="competenceList[]"]:checked').length === 0) {
            return BX.message("NOT_SELECTED_COMP");
        }

        return "";
    },

    /**
    * Receiving and processing form data
    * 
    * @return object 
    */
    getFormData: function() {
        let form = BX("ipr-add"),
            prepared = BX.ajax.prepareForm(form),
            i;

        for (i in prepared.data) {
            if (prepared.data.hasOwnProperty(i) && i === "") {
                delete prepared.data[i];
            }
        }

        prepared.data.manager = prepared.data.manager.slice(1);
        prepared.data.competenceList = {};

        delete prepared.data.competenceDeadline;

        prepared.data.type = this.mode;

        prepared.data.send_boss_agreement = (prepared.data.hasOwnProperty("send_boss_agreement")) ? true : false;

        let competencies = document.querySelectorAll('[name="competenceList[]"]:checked');

        if ((this.mode === "pis" || this.mode === "ipr") && prepared.data.hasOwnProperty("template_current") && prepared.data.template_current !== "") {
            prepared.data.title = this.programList[prepared.data.template_current]["NAME"];
        } else {
            prepared.data.title = this.title;
        }

        competencies.forEach(comp => {
            let compId = comp.dataset.id,
                data = document.querySelector(`[data-competence-id="${compId}"] input`).value;
            prepared.data.competenceList[compId] = data;
        });
        
        return !!prepared && prepared.data ? prepared.data : {};
    },
};
