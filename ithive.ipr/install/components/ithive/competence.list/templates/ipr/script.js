BX.namespace("BX.Ithive.IPR.Competence.List");

BX.Ithive.IPR.Competence.List = {
    /**
    * Object initialization
    * @param params
    */
    init: function(params) {
        this.container = params.container;
        this.compParams = params.compParams;
        this.sectionChecked = params.sectionChecked;
        this.competenceInputList = this.container.querySelectorAll(`input[name="competenceList[]"]`);
        BX.UI.Hint.init(this.container);
        this.sectionCheck();
        this.bindEvents();
    },

   /**
   * We check the sections if the competencies have been transferred
   */
    sectionCheck: function() {
        if (this.sectionChecked.length > 0) {
            this.sectionChecked.forEach((id) => {
                this.synchronizeSectionCheckbox({
                    sectionId: id
                });
            });

            BX.Ithive.IPR.Program.IprAdd.checkWarningDeadlineDate();
        }
    },

    /**
    * Bind events for competence list
    */
    bindEvents: function() {
        this.bindSectionCompetenceList();
        this.bindElementCompetenceList();
        this.bindDeadlineList();
    },
    
    /**
    * Bind click event for section node list
    */
    bindSectionCompetenceList: function() {
        let nodeLi = this.container.querySelectorAll(".competence_section");
        let i;
        for (i in nodeLi) {
            if (nodeLi.hasOwnProperty(i)) {
                let ulNode = nodeLi[i].nextSibling.nextSibling;
                if (ulNode) {
                    BX.addClass(nodeLi[i].parentNode, "subsection");
                    if (nodeLi[i].parentNode.querySelector(".ipr-col.opener")) {
                        BX.addClass(nodeLi[i].parentNode, "active");
                    }
                    BX.bind(nodeLi[i], "click", BX.proxy(this.showSectionByClick, this));
                }
            }
        }
    },

    /**
    * Show section content on click
    * @param event
    */
    showSectionByClick: function(event) {
        let target = event.target || event.srcElement,
            parentNode = target.parentNode,
            nodeNext = target.nextSibling.nextSibling,
            getActive = parentNode.querySelector("active");
        if (BX.hasClass(parentNode, "subsection")) {
            new BX.easing({
                duration: 500,
                start: {opacity: 0},
                finish: {opacity: 100},
                transition: BX.easing.transitions.linear,
                step: function(state) {
                    nodeNext.style.opacity = state.opacity / 100;
                },
                complete: function() {
                    nodeNext.removeAttribute("style");
                }
            }).animate();
            if (getActive) {
                BX.removeClass(getActive, "active");
            }
            if (BX.hasClass(parentNode, "active")) {
                BX.removeClass(parentNode, "active");
            } else {
                BX.addClass(parentNode, "active");
            }
        }
    },

    /**
    * Bind change event for input checkbox list on competence list
    */
    bindElementCompetenceList: function() {
        this.container.querySelectorAll(`input[type="checkbox"]`).forEach((checkbox) => {
             checkbox.addEventListener("change", () => {
                 this.processCheckboxChange(checkbox);
                 this.synchronizeVisibilityCompetenceAdditionalData(checkbox);
             });
        });
    },

    /**
    * Bind click event for date div node for each competence
    */
    bindDeadlineList: function() {
        this.container.querySelectorAll(".competence_deadline_value").forEach((deadlineNode) => {
            deadlineNode.addEventListener("click", () => {
                this.setCalendarCompetenceDeadlineDate(deadlineNode);
            });
        });
    },

    /**
    * Check the competencies from the template and mark/uncheck the checkbox
    * @param competencies
    */
    compProgramTemplate: function(competencies = {}) {
        let sections = [];
        this.competenceInputList.forEach((input) => {
            let compId = input.dataset.id,
                status = input.dataset.userStatus,
                section = input.dataset.sectionId;

            if (!Object.hasOwn(this.compParams, compId)) {
                if (section !== "") {
                    sections.push(section);
                }

                if (Object.hasOwn(competencies, compId) && status === "not_received") {
                    let deadline = competencies[compId];
                    input.disabled = true;
                    input.checked = true;
                    this.synchronizeDeadlineNode(compId, deadline);
                } else {
                    input.disabled = false;
                    input.checked = false;
                }
            }
        });

        if (sections.length > 0) {
            let unique = Array.from(new Set(sections));

            unique.forEach((id) => {
                this.synchronizeSectionCheckbox({
                    sectionId: id
                });
            });
        }
    },

    /**
    * Entrypoint for checkbox event onchange for competence list
    * @param checkbox
    */
    processCheckboxChange: function(checkbox) {
        let nodeData = {
            id: checkbox.dataset.id,
            isChecked: checkbox.checked,
            isSection: checkbox.dataset.isSection === "true",
            sectionId: checkbox.dataset.sectionId
        };
        if (nodeData.isSection) {
            nodeData.childListNode = checkbox.parentElement.parentElement;
            this.synchronizeSectionCheckboxChildList(nodeData);
        } else {
            this.synchronizeSameCompetence(nodeData);
        }
    },

    /**
    * Synchronize child sections and elements checked status by parent section checkbox
    * @param nodeData
    */
    synchronizeSectionCheckboxChildList: function(nodeData) {
        if (nodeData.childListNode) {
            nodeData.childListNode.querySelectorAll(`input[type="checkbox"]`).forEach((checkbox) => {
                if (!checkbox.disabled) {
                    checkbox.checked = nodeData.isChecked;
                    if (checkbox.dataset.isSection === "false") {
                        this.synchronizeSameCompetence({
                            id: checkbox.dataset.id,
                            isChecked: nodeData.isChecked
                        });
                    }
                }
            });
        }
    },

    /**
    * Synchronize some competence
    * @param nodeData
    */
    synchronizeSameCompetence: function(nodeData) {
        this.container.querySelectorAll(`input[data-id="${nodeData.id}"][data-is-section="false"]`).forEach((checkbox) => {
            checkbox.checked = nodeData.isChecked;
            this.synchronizeSectionCheckbox({
                sectionId: checkbox.dataset.sectionId
            });
        });
    },

    /**
    * Synchronize section tree checkbox list
    * @param nodeData
    */
    synchronizeSectionCheckbox: function(nodeData) {
        this.container.querySelectorAll(`input[data-id="${nodeData.sectionId}"][data-is-section="true"]`).forEach((sectionCheckbox) => {
            let childCheckboxList =  sectionCheckbox.parentElement.parentElement.querySelectorAll(`input[data-section-id="${nodeData.sectionId}"]`),
                total = childCheckboxList.length,
                checked = 0,
                partial = 0
            childCheckboxList.forEach((childCheckbox) => {
                if (childCheckbox.dataset.isSection === "false") {
                    if (childCheckbox.checked) {
                        checked++;
                    }

                    this.synchronizeVisibilityCompetenceAdditionalData(childCheckbox);
                } else {
                    if (childCheckbox.checked) {
                        checked++;
                    } else if (childCheckbox.classList.contains("partial")) {
                        partial++;
                    }
                }
            });
            sectionCheckbox.classList.remove("partial");
            sectionCheckbox.checked = false;
            if (total === checked) {
                sectionCheckbox.checked = true;
            } else if (total !== checked && checked > 0) {
                sectionCheckbox.checked = false;
                sectionCheckbox.classList.add("partial");
            } else if (partial !== 0) {
                sectionCheckbox.classList.add("partial");
            }
            if (sectionCheckbox.dataset.sectionId) {
                this.synchronizeSectionCheckbox({
                    sectionId: sectionCheckbox.dataset.sectionId
                })
            }
        });
    },
    /* endregion*/

    /**
    * Synchronize visibility container competence additional data
    * @param checkbox
    */
    synchronizeVisibilityCompetenceAdditionalData: function(checkbox) {
        let additionalDataCompetenceList =
            this.container.querySelectorAll(`.competence-indicators[data-competence-id="${checkbox.dataset.id}"]`);

        if (additionalDataCompetenceList.length > 0) {
            additionalDataCompetenceList.forEach((additionalDataCompetenceNode) => {
                if (checkbox.checked) {
                    if (additionalDataCompetenceNode.classList.contains("display_none")) {
                        additionalDataCompetenceNode.classList.remove("display_none");
                    }
                } else {
                    if (!additionalDataCompetenceNode.classList.contains("display_none")) {
                        additionalDataCompetenceNode.classList.add("display_none");
                    }
                }
            });
        }
    },

    /**
    * Show BX calendar and set value in node from him and
    * @param deadlineNode
    */
    setCalendarCompetenceDeadlineDate: function(deadlineNode) {
        BX.calendar({
            node: deadlineNode,
            bTime: false,
            callback_after: (selectedDate) => {
                let newDate = new Date(selectedDate);
                let day = String(newDate.getDate()).padStart(2, "0");
                let month = String(newDate.getMonth() + 1).padStart(2, "0");
                let year = newDate.getFullYear();
                let dateText = day + "." + month + "." + year;
                this.synchronizeDeadlineNode(deadlineNode.dataset.competenceId, dateText);
            }
        });
    },

    /**
    * Synchronize deadline date for some competence
    * @param competenceId
    * @param dateText
    */
    synchronizeDeadlineNode: function(competenceId, dateText) {
        this.container.querySelectorAll(`.competence_deadline_value[data-competence-id="${competenceId}"]`).forEach((deadlineNode) => {
            deadlineNode.innerHTML = dateText;
            deadlineNode.previousElementSibling.value = dateText;
            BX.Ithive.IPR.Program.IprAdd.checkWarningDeadlineDate();
        });
    }
};
