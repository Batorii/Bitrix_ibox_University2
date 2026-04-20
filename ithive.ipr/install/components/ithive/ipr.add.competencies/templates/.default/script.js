BX.namespace('Ithive.IprAddCompetencies');

BX.Ithive.IprAddCompetencies = {

    init: function (params) {
        this.container = BX(params.container)
        this.assessingBtn = BX(params.assessingBtn)
        this.formNode = BX(params.formNode) || ''
        this.countCompetentiesAccess = params.countCompetentiesAccess
        this.curSlider = BX.SidePanel.Instance.getTopSlider()
        this.curProgramCompetenties = this.curSlider.data.get('selectedCompetencies')
        this.activeUserCompetencies = params.activeUserCompetencies
        this.disabledCompetenciesId =  [...new Set([...this.curProgramCompetenties, ... this.activeUserCompetencies])]

        if (this.container && this.formNode) {
            this.start()
        }
    },

    start: function () {
        BX.UI.Hint.init(this.container);

        let $this = this;

        if (this.assessingBtn)
            BX.bind(this.assessingBtn, 'click', BX.delegate(function (event) {
                $this.bindForm()
            }))

        this.bindCompitentions()
        this.initEventsHandlers()
        this.initDisabledItems()

        document.querySelectorAll("[data-issection]").forEach((node) => {
            this.checkSectionCheckbox(node.dataset.id)
        })
    },

    initDisabledItems: function () {
        if (this.disabledCompetenciesId.length > 0) {
            this.disabledCompetenciesId.forEach(compId => {
                document.querySelector(`input.managers-user-checkbox[data-id="${compId}"]`).setAttribute('disabled', 'disabled')
            })
        }
    },

    setCalendarCompetenceDeadlineDate: function (el, deadlineInput) {
        BX.calendar({
            node: el,
            field: deadlineInput,
            bTime: false,
            callback_after: (selectedDate) => {
                let newDate = new Date(selectedDate)
                let day = String(newDate.getDate()).padStart(2, '0')
                let month = String(newDate.getMonth() + 1).padStart(2, '0')
                let year = newDate.getFullYear()
                el.innerHTML = day + '.' + month + '.' + year
                this.checkWarningDeadlineDate()
            }
        })
    },

    initEventsHandlers: function () {
        let deadlineNodeList = document.querySelectorAll('.competence_deadline-value')
        deadlineNodeList.forEach(el => {
            el.addEventListener('click', () => {
                let deadlineInput = el.previousElementSibling
                this.setCalendarCompetenceDeadlineDate(el, deadlineInput)
            })
        })

        //init warning flag popup
        let competenceFlag = document.querySelectorAll('.competence-flag')
        competenceFlag.forEach(el => {
            el.addEventListener('mouseover', () => {
                if (el.classList.contains('warning')) {
                    let popupFlagWarning = BX.PopupWindowManager.create("flag-warning", el, {
                        content: BX.message('IPR_ADD_COMPETENCIES_FLAG_WARNING_TEXT'),
                        width: 210,
                        height: 95,
                        angle: true,
                    })

                    popupFlagWarning.show()
                }
            })

            el.addEventListener('mouseout', () => {
                if (el.classList.contains('warning')) {
                    let popupFlagWarning = BX.PopupWindowManager.getPopupById("flag-warning")
                    popupFlagWarning.destroy()
                }
            })
        })

    },

    bindForm: function () {
        let post = this.getAllFormData();

        if (post['compitenties'].length === 0) {
            alert(BX.message("IPR_ADD_COMPETENCIES_NOT_SELECTED_COMP"))
            return
        }

        let curPageSidePanel = BX.SidePanel.Instance.getTopSlider()
        curPageSidePanel.data.set('selectedCompetencies', post)
        curPageSidePanel.fireEvent('onAddCompetencies')
    },

    getAllFormData: function () {
        let form = BX(this.formNode),
            prepared = BX.ajax.prepareForm(form),
            i;

        for (i in prepared.data) {
            if (prepared.data.hasOwnProperty(i) && i == '') {
                delete prepared.data[i];
            }
        }

        if (!!prepared && prepared.data) {
            let competenciesListNode = document.querySelector('.competencies-view-container')
            let inputsCompetenciesList = competenciesListNode.querySelectorAll('.competence-title input.managers-user-checkbox')

            prepared.data['compitenties'] = []
            prepared.data['competence_deadline'] = {}
            inputsCompetenciesList.forEach(input => {
                if (input.checked) {
                    prepared.data['compitenties'].push(input.dataset.id)
                    prepared.data['competence_deadline'][input.dataset.id] = input?.closest('li.ipr-col')?.querySelector('.competence-deadline-date input').value
                }
            })
        }

        return !!prepared && prepared.data ? prepared.data : {};
    },

    bindCompitentions: function () {
        var nodeLi = this.container.querySelectorAll('.competenties-section'),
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

        var target = event.target || event.srcElement,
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

    checkAllCompitentions: function (event) {

        var target = event.target || event.srcElement,
            nodeLi = this.container.querySelectorAll('.competenties-section'),
            i, c;

        for (i in nodeLi) {
            if (nodeLi.hasOwnProperty(i)) {
                var ulNode = nodeLi[i].nextSibling.nextSibling;
                if (ulNode) {

                    if (!BX.hasClass(nodeLi[i].parentNode, 'active'))
                        BX.addClass(nodeLi[i].parentNode, 'active');

                    var parentCheckBox = nodeLi[i].parentNode.querySelectorAll('input[type=checkbox]');

                    if (parentCheckBox) {
                        for (c in parentCheckBox) {
                            if (parentCheckBox.hasOwnProperty(c)) {
                                parentCheckBox[c].checked = true;
                                if (parentCheckBox[c].classList.contains('partial')) {
                                    parentCheckBox[c].classList.remove('partial')
                                }
                            }
                        }
                    }
                }
            }
        }

        this.createBtn.removeAttribute('disabled');
    },

    checkSelectedCompetencies: function (sectionNode, usercompList = []) {
        let sectionId = sectionNode.dataset.id
        if (!!sectionId) {
            if (sectionNode.classList.contains('partial')) {
                sectionNode.classList.remove('partial')
                document.querySelectorAll("[data-sectionid='" + sectionId + "']").forEach((node) => {
                    node.checked = false
                    this.checkSelectedCompetencies(node, usercompList)
                })
            } else {
                let checked = sectionNode.checked
                document.querySelectorAll("[data-sectionid='" + sectionId + "']").forEach((node) => {
                    if (usercompList.length > 0) {
                        if (usercompList.indexOf(node.value) == -1) {
                            node.checked = checked
                        }
                    } else {
                        node.checked = checked
                    }
                    this.checkCompetenceDuplicates(node)
                    if (!!node.dataset.issection) {
                        this.checkSelectedCompetencies(node, usercompList)
                    }
                })
            }
            this.checkSectionCheckbox(sectionId)
        }
    },

    checkSectionCheckbox: function (sectionId) {
        if (!!sectionId) {

            let sectionNode = BX('competenties-section-' + sectionId)
            if (!!sectionNode) {
                let allCount = 0
                let checkedCount = 0
                let sectionsPartial = false
                document.querySelectorAll("[data-sectionid='" + sectionId + "']").forEach((node) => {
                    if (node.checked) {
                        checkedCount++;
                    } else if (node.classList.contains('partial')) {
                        sectionsPartial = true
                    }
                    allCount++;
                })
                sectionNode.checked = false
                if (sectionNode.classList.contains('partial')) {
                    sectionNode.classList.remove('partial')
                }
                if (checkedCount > 0 || sectionsPartial) {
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
        if (!!competenceNode) {
            document.querySelectorAll("[data-id='" + competenceNode.dataset.id + "']").forEach((node) => {
                node.checked = competenceNode.checked
                this.checkSectionCheckbox(node.dataset.sectionid)
            })
        }
    },

    checkErrorSendform: function (crm = false) {

        if (!!crm) {
            document.querySelectorAll("[data-id='" + crm.dataset.id + "']").forEach((node) => {
                node.checked = crm.checked
            })
            this.checkSectionCheckbox(crm.dataset.sectionid)
        }
    },

    checkWarningDeadlineDate: function () {
        let isWarningTerm = false
        let competenciesListNode = document.querySelector('#competencies-view-container')
        let inputsCompetenciesList = competenciesListNode.querySelectorAll('.competence-title input.managers-user-checkbox')
        let programDeadline = BX('program-date-close')

        inputsCompetenciesList.forEach(input => {
            let rootCompetenceNode = input.closest('li.ipr-col')
            let deadlineInputValue = rootCompetenceNode.querySelector('.competence-deadline-date input').value
            let flagNode = rootCompetenceNode.querySelector('.competence-flag')
            if (input.checked) {
                if (this.isWarningDeadlineDate(deadlineInputValue, programDeadline.value)) {
                    flagNode.classList.add('warning')
                    isWarningTerm = true
                } else {
                    flagNode.classList.remove('warning')
                }
            } else {
                flagNode.classList.remove('warning')
            }
        })
    },

    isWarningDeadlineDate: function (competenceDeadlineDate, programDeadlineDate) {
        let arrayCompetenceDeadlineDateValues = competenceDeadlineDate.split('.')
        let objProgramDeadlineDate = new Date(programDeadlineDate)
        let objCompetenceDeadlineDate = new Date(arrayCompetenceDeadlineDateValues[2] + "-" + arrayCompetenceDeadlineDateValues[1] + "-" + arrayCompetenceDeadlineDateValues[0])

        if (objCompetenceDeadlineDate > objProgramDeadlineDate) {
            return true
        }

        return false
    }
}
