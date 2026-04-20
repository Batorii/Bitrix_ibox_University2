BX.namespace('Ithive.Ipr.IprEditNextTemplate')

BX.Ithive.Ipr.IprEditNextTemplate = {

    init: function (developmentTemplates, periodsData, nextProgramDeadline, programId) {
        this.programId = programId
        this.developmentTemplates = developmentTemplates
        this.periodsData = periodsData
        this.nextProgramDeadline = nextProgramDeadline
        this.periodSelector = BX('period-selector')
        this.inputDevelopmentTemplate = BX('input-next-template')
        this.tagSelector

        this.initEventHandlers()
        this.initInputTemplateSelector()
    },

    initInputTemplateSelector: function () {
        this.tagSelector = new BX.UI.EntitySelector.TagSelector({
            id: 'next-template',
            textBoxAutoHide: true,
            multiple: false,
            addButtonCaption: BX.message('IPR_EDIT_NEXT_TEMPLATE_BTN_ADD'),
            events: {
                onTagAdd: (event) => {
                    const {tag} = event.getData();
                    this.developmentTemplates.forEach(template => {
                        if (tag.id === template.id) {
                            this.setPeriodSelector(template.programTypeCode, template.programDeadline)
                            this.inputDevelopmentTemplate.value = tag.id
                        }
                    })
                },

                onTagRemove: (event) => {
                    this.periodSelector.replaceChildren()
                    this.inputDevelopmentTemplate.value = 0
                },
            },
            dialogOptions: {
                addButtonVisible: false,
                items: this.developmentTemplates,
                tabs: [
                    {id: 'next-template', title: BX.message('IPR_EDIT_NEXT_TEMPLATE_SELECT_TEMPLATES')}
                ],
                showAvatars: false,
                dropdownMode: true
            }
        })
        this.tagSelector.renderTo(BX('next-template'))

        this.initTemplatePeriodsSelector()
    },

    initTemplatePeriodsSelector: function () {
        this.developmentTemplates.forEach(template => {
            if (template.selected) {
                let nextDeadline = (this.nextProgramDeadline === '') ? template.programDeadline : this.nextProgramDeadline
                this.setPeriodSelector(template.programTypeCode, nextDeadline)
            }
        })
    },

    setPeriodSelector: function (typePeriod, periodId) {
        this.periodSelector.replaceChildren()

        this.periodsData[typePeriod].forEach(period => {
            let optionSelected = false
            if (periodId === period.ID) {
                optionSelected = true
            }

            this.periodSelector.append(new Option(period.VALUE, period.ID, optionSelected, optionSelected))
        })
    },

    initEventHandlers: function () {

        BX('ipr-submit-create').addEventListener("click", () => {
            const data = {
                programId: this.programId,
                templateId: this.inputDevelopmentTemplate.value,
                periodId: this.periodSelector.value,
            }

            BX.ajax.runComponentAction('ithive:ipr.edit.next.template', 'setNextDevelopmentTemplate', {
                mode: 'class',
                data: data,
            }).then(response => {
                const curSlider = BX.SidePanel.Instance.getTopSlider()
                let templateName = ''
                if (this.tagSelector.dialog.getSelectedItems().length > 0) {
                    templateName = this.tagSelector.dialog.getSelectedItems()[0].getTitle()
                    templateName += '<br>(' + this.periodSelector[this.periodSelector.selectedIndex].innerText + ')'
                }

                curSlider.data.set('selectedNextDevelopmentTemplate', {
                    templateName: templateName
                })
                curSlider.fireEvent('afterSaveNextDevelopmentTemplate')
            })
        })

    }
}

