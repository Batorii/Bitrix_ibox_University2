BX.namespace('IPR.Dashboard.list');

BX.IPR.Dashboard.list = {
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
		this.addSettingsMenu();
	},

	/**
	 * Add settings menu
	 */
	addSettingsMenu: function () {
		let $this = this;
		let settingButtonNode = document.querySelector('[data-id="' + this.grid.id + '___settings"]');
		BX.bind(settingButtonNode, 'click', function () {
			BX.PopupMenu.show('demo-popup-menu', settingButtonNode, [{
				text: BX.message('LIST_EXPORT'),
				href: '#',
				className: 'menu-popup-item menu-popup-no-icon',
				items: $this.getExportButtonList()
			}], {
				autoHide: true,
				offsetTop: 0,
				offsetLeft: 20,
				angle: true,
			});
		});
	},

	/**
	 * Add export button list
	 *
	 * @returns {[{onclick: onclick, text: string, href: string},{onclick: onclick, text: string, href: string}]}
	 */
	getExportButtonList: function () {
		let $this = this;
		return [
			{
				text: 'csv',
				href: '#',
				onclick: function (e) {
					BX.PreventDefault(e);
					$this.exportList('csv');
				}
			}
		]
	},

	/**
	 * Get export file
	 *
	 * @param fileType
	 */
	exportList: function (fileType) {
		let $this = this;
		BX.ajax.runComponentAction(
			$this.component.id,
			'exportList',
			{
				mode: 'class',
				data: {
					fileType: fileType,
				}
			},
		).then(function (response) {
			if (response.status === 'success') {
				let a = document.createElement('a');
				a.href = response.data.SRC;
				a.download = response.data.ORIGINAL_NAME;
				a.click();
				BX.PopupMenu.destroy('demo-popup-menu');
			} else {
				console.error('error has been occurred!');
			}
		});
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