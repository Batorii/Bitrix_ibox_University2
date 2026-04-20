'use strict';

BX.namespace('Ithive.IPR.Competence.Detail');

BX['Ithive'].IPR.Competence.Detail = {

    init: function (parameters) {
        this.componentName = parameters.componentName ?? '';
        this.templateFolder = parameters.templateFolder ?? '';
        this.isMobile = parameters.isMobile;
        this.addHints();
    },

    addHints: function () {
        BX.UI.Hint.init(BX('ithive_ipr__component__competence_detail'));
    },

    getUsersGrid: function (competenceId, logic) {
        if (this.isMobile === true) {
            window.location.href = `/mobile/university/ipr_users_grid.php?COMPETENCE_ID=${competenceId}&LOGIC=${logic}&IS_MOBILE=Y`;
        } else {
            BX.SidePanel.Instance.open(
                `/mobile/university/ipr_users_grid.php?COMPETENCE_ID=${competenceId}&LOGIC=${logic}`,
                {
                    width: 720,
                    cacheable: false
                }
            );
        }
    }

}