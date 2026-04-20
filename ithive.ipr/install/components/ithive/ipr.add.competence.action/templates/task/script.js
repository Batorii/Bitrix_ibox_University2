BX.namespace('Ithive.IPR.IprAddCompetenceAction.Task')

BX.Ithive.IPR.IprAddCompetenceAction.Task = {

    init: function (params) {
        this.gridId = params.gridId
        this.grid = BX.Main.gridManager.getById(this.gridId)
        this.programId = params.programId
        this.competenceId = params.competenceId
        this.userId = params.userId
        this.slider = BX.SidePanel.Instance.getTopSlider()
        this.btnSaveNode = document.querySelector('#add-tasks-btn')
        this.formNode = document.querySelector(`form[name="form_program_choose_task_${this.programId}_${this.competenceId}_${this.userId}"]`)

        this.initEventHandlers()
    },

    initEventHandlers: function () {
        this.btnSaveNode.addEventListener('click', () => {
            this.addTasks()
        })

        BX.addCustomEvent("Grid::selectRow", (event) => {
            this.setSaveBtnState()
        })
        BX.addCustomEvent("Grid::unselectRow", (event) => {
            this.setSaveBtnState()
        })
        BX.addCustomEvent("Grid::allRowsSelected", (event) => {
            this.setSaveBtnState()
        })
        BX.addCustomEvent("Grid::allRowsUnselected", (event) => {
            this.setSaveBtnState()
        })
    },

    setSaveBtnState: function () {
        const formData = this.getAllFormData()

        if (formData.ID && formData.ID.length > 0) {
            this.btnSaveNode.classList.remove('ui-btn-disabled')
            this.btnSaveNode.classList.add('ui-btn-primary')
        } else {
            this.btnSaveNode.classList.remove('ui-btn-primary')
            this.btnSaveNode.classList.add('ui-btn-disabled')
        }
    },

    getAllFormData: function () {
        const form = BX(this.formNode)
        let prepared = BX.ajax.prepareForm(form)
        let i

        for (i in prepared.data) {
            if (prepared.data.hasOwnProperty(i) && i == '') {
                delete prepared.data[i]
            }
        }

        return !!prepared && prepared.data ? prepared.data : {}
    },

    selectTask: function (taskId, taskName, taskDeadline, userId) {
        const selectedRowsData = []
        if (taskDeadline === '') {
            alert(BX.message('IPR_ADD_COMPETENCE_ACTION_TASK_ERROR_DEADLINE'))
            return
        }

        this.slider.showLoader()

        selectedRowsData.push({
            id: taskId,
            name: taskName,
            deadline: taskDeadline.substring(0, 16),
            userId: userId,
        })

        this.slider.data.set('selectedTasksData', selectedRowsData)
        this.slider.fireEvent('onAddTasks')
    },

    addTasks: function () {
        const formData = this.getAllFormData()

        if (formData.ID && formData.ID.length > 0) {
            this.slider.showLoader()
            let isEmptyDeadline = false
            const selectedRowsData = []

            formData.ID.forEach(id => {
                const row = this.grid.instance.rows.getById(id)
                if (row.getContent(row.getCellById('DEADLINE')) === '') {
                    alert(BX.message('IPR_ADD_COMPETENCE_ACTION_TASK_ERROR_DEADLINE'))
                    isEmptyDeadline = true
                    this.slider.closeLoader()
                }
                selectedRowsData.push({
                    id,
                    name: row.getContent(row.getCellById('TITLE')),
                    deadline: row.getContent(row.getCellById('DEADLINE')).substring(0, 16),
                    userId: this.userId,
                })
            })

            if (!isEmptyDeadline) {
                this.slider.data.set('selectedTasksData', selectedRowsData)
                this.slider.fireEvent('onAddTasks')
            }
        } else {
            return
        }

    }

}
