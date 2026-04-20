BX.namespace('Ithive.IPR.IprAddCompetenceAction.Others');

BX.Ithive.IPR.IprAddCompetenceAction.Others = {

    init: function () {

    },

    addConsultant: function (consultantId, consultantName, consultantLink) {
        let curPageSidePanel = BX.SidePanel.Instance.getTopSlider()
        let consultantAvatar = '<span class="ipr-icon" style="left:0; top:0;"></span>';

        if (consultantLink) {
            consultantAvatar = '<img src="'+consultantLink+'" alt="" width="37" height="37" border="0">';
        }

        curPageSidePanel.showLoader()

        curPageSidePanel.data.set('consultantId', consultantId)
        curPageSidePanel.data.set('consultantName', '<a href="/company/personal/user/'+consultantId+'/">'+consultantName+'</a>')
        curPageSidePanel.data.set('consultantAvatar', consultantAvatar)
        curPageSidePanel.fireEvent('onAddConsultant')
    }
}
