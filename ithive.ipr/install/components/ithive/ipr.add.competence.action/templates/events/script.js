BX.namespace('Ithive.IPR.IprAddCompetenceAction.Events');

BX.Ithive.IPR.IprAddCompetenceAction.Events = {

    init: function (params) {
        this.ajaxPath = params.ajaxPath
        this.componentParams = params.componentParams
    },

    showEventList: function (eventId, programId, competenceId, eventName) {

        let curPageSidePanel = BX.SidePanel.Instance.getTopSlider()

        BX.SidePanel.Instance.open(this.ajaxPath, {
            width: 850,
            data: {
                eventId,
                programId,
                competenceId,
                eventName,
                programCompetenceId: curPageSidePanel.getData().get('programCompetenceId')
            },
            requestMethod: 'POST',
            requestParams: {
                eventId,
                programId
            },
            events: {
                onSelectEventDate:  (event) => {
                    const slider = event.getSlider()
                    const sliderData = slider.getData().data


                    curPageSidePanel.data.set('eventId', eventId)
                    curPageSidePanel.data.set('eventName', eventName)

                    curPageSidePanel.data.set('calEventId', sliderData.calEventId)
                    curPageSidePanel.data.set('calEventName', sliderData.calEventName)
                    curPageSidePanel.data.set('calEventDate', sliderData.calEventDate.substring(0, 16))

                    curPageSidePanel.fireEvent('onSelectEventDate')
                }
            }
        })

        curPageSidePanel.close()
    }
}
