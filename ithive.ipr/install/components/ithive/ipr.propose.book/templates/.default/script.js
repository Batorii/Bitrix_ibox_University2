BX.namespace('Ithive.IPR.IprProposeBook');

BX.Ithive.IPR.IprProposeBook = {

    init: function (params) {
        this.moderatorsCount = params.moderatorsCount
        this.formNode = BX('ipr-propose-book-form')
        this.initEventHandlers()
    },

    initEventHandlers: function () {
        BX.bind(BX('btn-propose-book'), 'click', () => {
            let formData = this.getAllFormData();

            if (this.moderatorsCount == 0) {
                return
            }

            if (formData.category == 0) {
                alert(BX.message("IPR_PROPOSE_BOOK_ERROR_CATEGORY"))
                return
            }
            if (formData.name == '') {
                alert(BX.message("IPR_PROPOSE_BOOK_ERROR_NAME"))
                return
            }
            if (formData.description == '') {
                alert(BX.message("IPR_PROPOSE_BOOK_ERROR_DESCRIPTION"))
                return
            }

            let curPageSidePanel = BX.SidePanel.Instance.getTopSlider()
            curPageSidePanel.showLoader()
            BX.ajax.runComponentAction('ithive:ipr.propose.book', 'proposeBook', {
                mode: 'class',
                data: {
                    formData
                }
            }).then(function (response) {
                if (curPageSidePanel) {
                    curPageSidePanel.destroy()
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
