(function () {
    BX.namespace('Ipr.Ontheplace.Remove');

    BX.Ipr.Ontheplace.Remove = {
        id: 0,
        init: function (params) {
            this.id = params.id;

            this.bindEvents();
        },
        bindEvents: function () {
            var items = BX.findChildrenByClassName(document, 'js-sidepanel-item', true);
            for (var i = 0; i < items.length; i++) {
                var node = items[i];

                BX.bind(node, 'click', this.onSidepanelItemClick.bind(this));
            }

            var removeButton = BX('remove-button');
            if (removeButton) {
                BX.bind(removeButton, 'click', this.removeItem.bind(this));
            }
            BX.bind(BX('close-button'), 'click', this.closeSlider.bind(this));
        },
        onSidepanelItemClick: function (e) {
            e.stopPropagation();
            e.preventDefault();

            var url = e.target.href;

            BX.SidePanel.Instance.open(url, {
                cacheable: false,
            });
        },
        removeItem: function () {
            this.getCurSlider().showLoader();
            BX.ajax.runComponentAction('ithive:ipr.ontheplace.remove', 'remove', {
                method: 'post',
                mode: 'class',
                data: {
                    id: this.id,
                },
            })
            .then(function () {
                var sliders = BX.SidePanel.Instance.openSliders;

                if (sliders.length === 1) {
                    if (window.top.BX.Main.gridManager) {
                        window.top.BX.Main.gridManager.getById('ipr_ontherplace').instance.reloadTable();
                    }

                    this.closeSlider();
                }
                else {
                    var prevSlider = sliders[sliders.length - 2];
                    this.closeSlider(function () {
                        prevSlider.iframe.contentWindow.BX.onCustomEvent('remove-ontheplace-item');
                    });
                }
            }.bind(this))
            .catch(function (response) {
                this.getCurSlider().closeLoader();

                var strError = response.errors.map(function (error) {
                    return error.message;
                }).join('<br>');

                BX.UI.Notification.Center.notify({
                    content: strError,
                });
            }.bind(this));
        },
        closeSlider: function (callback) {
            this.getCurSlider().close(false, callback);
        },
        getCurSlider: function () {
            var sliders = BX.SidePanel.Instance.openSliders;

            return sliders[sliders.length - 1];
        },
    };
})();