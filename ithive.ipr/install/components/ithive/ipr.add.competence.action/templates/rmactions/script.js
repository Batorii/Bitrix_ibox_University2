BX.namespace('Ithive.IPR.IprAddCompetenceAction.Rmaction')

BX.Ithive.IPR.IprAddCompetenceAction.Rmaction = {

    init: function (params) {
        this.gridId = params.gridId
        this.grid = BX.Main.gridManager.getById(this.gridId)
        this.programId = params.programId
        this.competenceId = params.competenceId
        this.userId = params.userId
        this.slider = BX.SidePanel.Instance.getTopSlider()
        this.btnSaveNode = document.querySelector('#add-rmactions-btn')
        this.formNode = document.querySelector(`form[name="form_program_choose_rmaction_${this.programId}_${this.competenceId}_${this.userId}"]`)

        this.initEventHandlers()
    },

    initEventHandlers: function () {
        this.btnSaveNode.addEventListener('click', () => {
            this.addRmactions()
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

    selectRmaction: function (rmactionId, rmactionName, userId) {
        const selectedRowsData = []
        this.slider.showLoader()

        selectedRowsData.push({
            id: rmactionId,
            name: rmactionName,
            userId: userId,
        })

        this.slider.data.set('selectedRmactionsData', selectedRowsData)
        this.slider.fireEvent('onAddRmactions')
    },

    addRmactions: function () {
        const formData = this.getAllFormData()

        if (formData.ID && formData.ID.length > 0) {
            this.slider.showLoader()
            let isEmptyDeadline = false
            const selectedRowsData = []

            formData.ID.forEach(id => {
                const row = this.grid.instance.rows.getById(id)
                selectedRowsData.push({
                    id,
                    name: row.getContent(row.getCellById('NAME')),
                    userId: this.userId,
                })
            })

            if (!isEmptyDeadline) {
                this.slider.data.set('selectedRmactionsData', selectedRowsData)
                this.slider.fireEvent('onAddRmactions')
            }
        } else {
            return
        }

    }

}
