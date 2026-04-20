(function () {
    BX.namespace('Ipr.Ontheplace.Detail');

    BX.Ipr.Ontheplace.Detail = {
        DOM: {
            closeButton: null,
            settingsButton: null,
        },

        menuItems: [],
        angleMinTop: 0,
        offsetLeft: 0,
        menu: null,
        editUrl: '',
        removeUrl: '',

        /**
         * @param {Object} params
         * @param {Array} params.menuItems
         * @param {Number} params.angleMinTop
         * @param {Number} params.offsetLeft
         * @param {String} params.editUrl
         * @param {String} params.removeUrl
         */
        init: function (params) {
            this.DOM.closeButton = BX('close-button');
            this.DOM.settingsButton = BX('settings-button');

            this.menuItems = params.menuItems || [];
            this.angleMinTop = params.angleMinTop || 0;
            this.offsetLeft = params.offsetLeft || 0;
            this.editUrl = params.editUrl || '';
            this.removeUrl = params.removeUrl || '';

            this.bindEvents();
        },
        bindEvents: function () {
            BX.bind(this.DOM.closeButton, 'click', this.onCloseButtonClick.bind(this));
            if (this.DOM.settingsButton) {
                BX.bind(this.DOM.settingsButton, 'click', this.onSettingsButtonClick.bind(this));
            }

            BX.addCustomEvent('remove-ontheplace-item', this.onRemoveOntheplaceItem.bind(this));
            BX.addCustomEvent('update-ontheplace-item', this.onUpdateOntheplaceItem.bind(this));
        },
        onRemoveOntheplaceItem: function() {
            if (window.top.BX.Main.gridManager) {
                window.top.BX.Main.gridManager.getById('ipr_ontherplace').instance.reloadTable();
            }

            this.closeSlider();
        },
        onUpdateOntheplaceItem: function () {
            if (window.top.BX.Main.gridManager) {
                window.top.BX.Main.gridManager.getById('ipr_ontherplace').instance.reloadTable();
            }

            this.getSlider().reload();
        },
        onCloseButtonClick: function () {
            this.closeSlider();
        },
        onSettingsButtonClick: function () {
            this.getMenu().popupWindow.show();
        },
        edit: function () {
            BX.SidePanel.Instance.open(this.editUrl, {
                cacheable: false,
            });
        },
        remove: function () {
            BX.SidePanel.Instance.open(this.removeUrl, {
                cacheable: false,
                width: 721,
            });
        },
        getMenu: function () {
            if (!this.menu) {
                BX.PopupWindow.setOptions({
                    angleMinTop: this.angleMinTop,
                    offsetLeft: this.offsetLeft,
                });
                this.menu = BX.PopupMenu.create(
                    'ipr_ontheplace_detail_toolbar' + Math.random(),
                    this.DOM.settingsButton,
                    this.menuItems,
                    {
                        closeByEsc: true,
                        angle: true,
                    },
                );
            }

            return this.menu;
        },
        closeSlider: function () {
            this.getSlider().close();
        },
        getSlider: function () {
            var openSliders = BX.SidePanel.Instance.openSliders;
            return openSliders[openSliders.length - 1];
        },
    };
})();