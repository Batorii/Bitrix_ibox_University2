(function () {
    BX.namespace('Ithive.Ipr.Indicator.Edit');

    BX.Ithive.Ipr.Indicator.Edit = function () {
        this.init();
    };
    BX.Ithive.Ipr.Indicator.Edit.prototype = {
        init: function () {
            this.DOM = {
                id: document.getElementById('ID'),
                name: document.getElementById('NAME'),
                description: document.getElementById('DESCRIPTION'),
                saveButton: document.querySelector('[data-id="save-button"]'),
                cancelButton: document.querySelector('[data-id="cancel-button"]'),
            };

            this.bindEvents();
        },
        bindEvents: function () {
            BX.bind(this.DOM.saveButton, 'click', () => {
                this.saveIndicator();
            });
            BX.bind(this.DOM.cancelButton, 'click', () => {
                this.getSlider().close();
            });
            BX.bind(this.DOM.name, 'input', () => {
                if (BX.hasClass(this.DOM.name, 'error') && this.DOM.name.value) {
                    BX.removeClass(this.DOM.name, 'error');
                }
            });
        },
        getCompetencyIds: function () {
            const nodeList = document.querySelectorAll('[name="competenceList[]"].managers-user-checkbox:checked');

            return Array.apply(null, nodeList).map((node) => node.value);
        },
        getData: function () {
            const data = {
                name: this.DOM.name.value,
                description: this.DOM.description.value,
                competencyIds: this.getCompetencyIds(),
            };

            if (this.DOM.id && this.DOM.id.value) {
                data.id = this.DOM.id.value;
            }

            return data;
        },
        validate: function () {
            let isValid = true;
            if (!this.DOM.name.value) {
                BX.addClass(this.DOM.name, 'error');
                isValid = false;
            }

            return isValid;
        },
        saveIndicator: function () {
            if (BX.hasClass(this.DOM.saveButton, 'ui-btn-wait')) {
                return;
            }

            if (!this.validate()) {
                return;
            }

            BX.addClass(this.DOM.saveButton, 'ui-btn-wait');

            const data = this.getData();

            const ajaxConfig = {
                method: 'post',
                mode: 'class',
                data: {
                    params: data,
                },
            };

            BX.ajax.runComponentAction('ithive:ipr.indicator.edit', 'saveIndicator', ajaxConfig)
                .then((response) => {
                    BX.removeClass(this.DOM.saveButton, 'ui-btn-wait');
                    const slider = this.getSlider();

                    slider.data.set('indicator', {
                        id: parseInt(response.data),
                        name: data.name,
                        isNew: data.id === undefined,
                    });
                    slider.fireEvent('onSaveIndicator');

                    slider.close();
                })
                .catch((response) => {
                    BX.removeClass(this.DOM.saveButton, 'ui-btn-wait');
                    BX.UI.Notification.Center.notify({
                        content: response.errors.map((error) => error.message).join("<br>"),
                    });
                });
        },
        getSlider: function () {
            return BX.SidePanel.Instance.getCurrentPage();
        },
    };
})();