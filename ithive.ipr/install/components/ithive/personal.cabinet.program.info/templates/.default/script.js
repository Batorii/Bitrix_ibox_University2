BX.namespace('Ithive.IPR.Program.Info');

BX.Ithive.IPR.Program.Info = {
    init: function (params) {
        if (params.waysForDevelopment) {
            this.userId = params.userId;
            this.waysMenuItemList = this.generateWaysList(params.waysForDevelopment);
            this.canStartNewProgram = params.canStartNewProgram;
            this.initEventHandlers();
        }
        BX.UI.Hint.init(BX('programs-info'));
        this.setOpenSidePanelRules();
    },
    setOpenSidePanelRules: function () {
        BX.SidePanel.Instance.bindAnchors(
            {
                rules:
                    [
                        {
                            condition: [
                                "/company/personal/user/(\\d+)/ipr/show/(\\d+)/",
                                "/company/personal/user/(\\d+)/ipr/edit/(\\d+)/",
                            ],
                            loader: "tasks:view-loader"
                        }
                    ]
            }
        )
    },
    generateWaysList: function (waysForDevelopment) {
        let menuWays = [];
        let elementCounter = 0;

        waysForDevelopment.forEach(way => {
            elementCounter++;

            if (way.TYPE === "CURRENT_POSITION" && elementCounter > 1) {
                menuWays.push({delimiter: true});
            }

            menuWays.push({
                text: way.NAME,
                href: '#',
                className: 'menu-popup-item menu-popup-no-icon',
                onclick: function (e, item) {
                    this.close()
                    BX.SidePanel.Instance.open(
                        way.LINK,
                        {
                            requestMethod: "POST",
                            requestParams: way.SETTINGS,
                            width: 1600,
                            cacheable: false,
                        }
                    )
                }
            });

            if (way.TYPE === "CURRENT_POSITION" && waysForDevelopment.length > elementCounter) {
                menuWays.push({delimiter: true});
            }
        })

        return menuWays;
    },
    showPopupMenuWays: function () {
        BX.PopupMenu.show(
            'demo-popup-menu',
            BX('select-program'),
            this.waysMenuItemList,
            {
                autoHide: true,
                offsetTop: 0,
                zIndex: 100,
                offsetLeft: 100,
                width: 300,
                angle: {offset: 45},
                events: {
                    onPopupClose: function () {
                        this.destroy()
                    }
                }
            }
        );
    },
    initEventHandlers: function () {
        if(this.canStartNewProgram) {
            BX('select-program')?.addEventListener("click", () => {
                this.showPopupMenuWays()
            });
        }
    }
}