BX.namespace('Ithive.IPR.IprProposeRmaction');

BX.Ithive.IPR.IprProposeRmaction = {

    init: function () {
        this.formNode = BX('ipr-propose-rmaction-form')
        this.initEventHandlers()
    },

    initEventHandlers: function () {
        BX.bind(BX('btn-propose-rmaction'), 'click', () => {
            let formData = this.getAllFormData();

            if (formData.name == '') {
                alert(BX.message("IPR_PROPOSE_RMACTION_ERROR_NAME"))
                return
            }
            if (formData.description == '') {
                alert(BX.message("IPR_PROPOSE_RMACTION_ERROR_DESCRIPTION"))
                return
            }

            let curPageSidePanel = BX.SidePanel.Instance.getTopSlider()
            curPageSidePanel.showLoader()
            BX.ajax.runComponentAction('ithive:ipr.propose.rmaction', 'proposeRmaction', {
                mode: 'class',
                data: {
                    formData
                }
            }).then((response) => {
                if (curPageSidePanel) {
                    console.log(response)
                    const selectedData = []
                    selectedData.push({
                        id: response.data.ID,
                        name: formData.name,
                        description: formData.description,
                    })

                    curPageSidePanel.data.set('proposedRmactionData', selectedData)
                    curPageSidePanel.fireEvent('onPropose')
                }
            });
        })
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

        return !!prepared && prepared.data ? prepared.data : {};
    },
}
