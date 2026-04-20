BX.namespace('IPR.TestsDashboard.list');

BX.IPR.TestsDashboard.list = {
	/**
	 * Initiation
	 *
	 * @param params
	 */
	init: function (params) {
		this.grid = {
			id: params.grid.id
		};
		this.component = {
			id: params.component.id
		};
		// this.addSettingsMenu();
	},

	showActions: function(week) {
		var lastActions = new BX.PopupWindow('last_actions', BX('week-center-'+week), {
			autoHide : true,
			offsetTop : 1,
			offsetLeft : 0,
			lightShadow : true,
			closeIcon : false,
			closeByEsc : true,
			angle: { "position": "top", "offset": 10 },
		});
		lastActions.setContent(BX('week-'+week));
		lastActions.show();
	}

};

BX.ready(function(){
	BX.SidePanel.Instance.bindAnchors({
		rules:
			[
				{
					condition: [
						"/company/personal/user/(\\d+)/ipr/show/(\\d+)/",
					],

					options: {
						width: 1550,
					}
				},
			]
	});

});