(function () {
    BX.namespace('Ipr.Ontheplace.Form');

    BX.Ipr.Ontheplace.Form = {
        id: 0,
        removeUrl: '',
        menu: null,
        init: function (params) {
            this.id = params.id;
            this.removeUrl = params.removeUrl;
            this.bindEvents();
        },
        bindEvents: function () {
            var saveButton = BX('save-button');
            if (saveButton) {
                BX.bind(saveButton, 'click', this.saveAction.bind(this));
            }

            var settingsButton = BX('settings-button');
            if (settingsButton) {
                BX.bind(settingsButton, 'click', this.onSettingsButtonClick.bind(this));
                BX.addCustomEvent('remove-ontheplace-item', this.onRemoveOntheplaceItem.bind(this));
            }

            BX.bind(BX('close-button'), 'click', this.closeSlider.bind(this));
        },
        onSettingsButtonClick: function () {
            this.getMenu().popupWindow.show();
        },
        getMenu: function () {
            if (!this.menu) {
                var menuItems = [
                    {
                        text: BX.message('IOE_DELETE_TITLE'),
                        onclick: "BX.Ipr.Ontheplace.Form.remove()"
                    },
                ];
                this.menu = BX.PopupMenu.create(
                    'ipr_ontheplace_detail_toolbar' + Math.random(),
                    BX('settings-button'),
                    menuItems,
                    {
                        closeByEsc: true,
                        angle: true,
                    },
                );
            }

            return this.menu;
        },
        onRemoveOntheplaceItem: function() {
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
                    prevSlider.iframe.contentWindow.BX.onCustomEvent('delete-ontheplace-item');
                });
            }
        },
        remove: function () {
            BX.SidePanel.Instance.open(this.removeUrl, {
                cacheable: false,
                width: 721,
            });
        },
        saveAction: function () {
            this.getSlider().showLoader();
            BX.ajax.runComponentAction('ithive:ipr.ontheplace.form', 'save', {
                mode: 'class',
                method: 'post',
                data: this.getData(),
            }).then(function () {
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
                        prevSlider.iframe.contentWindow.BX.onCustomEvent('update-ontheplace-item');
                    });
                }
            }.bind(this))
            .catch(function (response) {
                this.getSlider().closeLoader();

                var errorStr = response.errors.map(function (error) {
                    return error.message;
                }).join('<br>');

                BX.UI.Notification.Center.notify({
                    content: errorStr,
                });
            }.bind(this));
        },
        closeSlider: function (callback) {
            this.getSlider().close(false, callback);
        },
        getSlider: function () {
            var sliders = BX.SidePanel.Instance.openSliders;

            return sliders[sliders.length - 1];
        },
        getData: function () {
            var nameNode = BX.findChild(document, {
                attrs: {
                    name: 'name',
                },
            }, true);

            var descNode = BX.findChild(document, {
                attrs: {
                    name: 'description',
                },
            }, true);

            var user = window.tagSelector_private_value.tags[0];

            var selectedCompetencies = BX.findChildren(document, {
                attrs: {
                    name: 'competenceList[]',
                },
            }, true).reduce(function (carry, checkboxNode) {
                if (checkboxNode.checked) {
                    var id = checkboxNode.value;
                    var key = BX('competency_type_' + id).value;

                    carry[key].push(id);
                }

                return carry;
            }, {
                required: [],
                recommended: [],
            });

            return {
                id: this.id,
                name: nameNode.value,
                description: descNode.value,
                userId: user ? user.id : 0,
                requiredIds: selectedCompetencies.required,
                recommendedIds: selectedCompetencies.recommended,
            };
        },
    };
})();