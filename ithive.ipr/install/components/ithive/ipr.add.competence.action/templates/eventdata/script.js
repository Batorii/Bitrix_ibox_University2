BX.namespace('Ithive.IPR.IprAddCompetenceAction.EventDate');

BX.Ithive.IPR.IprAddCompetenceAction.EventDate = {

    init: function () {

    },

    saveEvent: function (calEventId, calEventDate, eventName = '') {
        let curPageSidePanel = BX.SidePanel.Instance.getTopSlider();
        curPageSidePanel.showLoader();

        curPageSidePanel.data.set('calEventId', calEventId);
        curPageSidePanel.data.set('calEventDate', calEventDate.substring(0, 16));

        curPageSidePanel.fireEvent('onSelectEventDate')
        curPageSidePanel.fireEvent('onEditEventDate')
    }
}
