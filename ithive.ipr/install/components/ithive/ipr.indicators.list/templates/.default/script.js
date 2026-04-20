(function () {
    const h = function (tagName, config = {}) {
        if (!config.attrs) {
            config.attrs = {};
        }

        if (config.className) {
            config.attrs.className = config.className;
        }

        return BX.create(tagName, config);
    };

    window.openIndicatorEditSlider = function (indicatorId, competenceId) {
        BX.onCustomEvent(window, 'BX.Ithive.Ipr.Indicator.List::openIndicatorEditSlider', [indicatorId, competenceId]);
    };

    BX.namespace('Ithive.Ipr.Indicator.List');

    BX.Ithive.Ipr.Indicator.List = function ({chosenContainerSelector, chosenItems, indicators, gridId, competenceId}) {
        this.indicatorsMap = indicators;
        this.gridId = gridId;
        this.competenceId = competenceId;

        this.chosen = new BX.Ithive.Ipr.Indicator.List.Chosen({
            containerSelector: chosenContainerSelector,
            items: chosenItems,
        });

        this.DOM = {
            saveButton: document.querySelector('[data-id="save-button"]'),
            cancelButton: document.querySelector('[data-id="cancel-button"]'),
            addIndicatorButton: document.querySelector('[data-id="add-indicator-button"]'),
        };

        this.chosen.render();

        const grid = BX.Main.gridManager.getInstanceById(gridId);
        if (grid) {
            this.onGridUpdated(grid);
        }

        this.bindEvents();
    };
    BX.Ithive.Ipr.Indicator.List.prototype = {
        bindEvents: function () {
            BX.addCustomEvent('BX.Ithive.Ipr.Indicator.List.Chosen.Row::removeRow', (e) => {
                const row = BX.Main.gridManager.getInstanceById(this.gridId).getRows().getBodyChild().find((row) => row.getId() == e.id);
                if (row) {
                    row.unselect();
                }
            });

            BX.addCustomEvent(window, 'BX.Ithive.Ipr.Indicator.List::openIndicatorEditSlider', (indicatorId, competenceId) => {
                this.openIndicatorEditSlider(indicatorId, competenceId);
            });

            BX.bind(this.DOM.addIndicatorButton, 'click', this.onAddIndicatorButtonClick.bind(this));
            BX.bind(this.DOM.saveButton, 'click', this.onSaveButtonClick.bind(this));
            BX.bind(this.DOM.cancelButton, 'click', this.onCancelButtonClick.bind(this));

            this.bindGridEvents();
        },
        bindGridEvents: function () {
            BX.addCustomEvent(window, 'Grid::selectRow', this.onSelectRow.bind(this));
            BX.addCustomEvent(window, 'Grid::unselectRow', this.onUnselectRow.bind(this));
            BX.addCustomEvent(window, 'Grid::selectRows', this.onSelectRows.bind(this));
            BX.addCustomEvent(window, 'Grid::unselectRows', this.onUnselectRows.bind(this));
            BX.addCustomEvent(window, 'Grid::allRowsSelected', this.onAllRowsSelected.bind(this));
            BX.addCustomEvent(window, 'Grid::allRowsUnselected', this.onAllRowsUnselected.bind(this));

            BX.addCustomEvent(window, 'Grid::updated', this.onGridUpdated.bind(this));
            BX.addCustomEvent(window, 'Grid::ready', this.onGridUpdated.bind(this));
        },
        onSelectRow: function (row) {
            let countSelected = this.chosen.items.length;
            let selectedCounter  =  document.querySelector('.main-grid-panel-content-text.custom-counter');
            if (selectedCounter) {
                selectedCounter.innerText = countSelected;
            }
            this.chosen.addRow({
                id: row.getId(),
                name: this.indicatorsMap[row.getId()],
            });
        },
        onUnselectRow: function (row) {
            this.chosen.removeRow(row.getId());
        },
        onSelectRows: function (rows) {
            rows.forEach((row) => {
                this.onSelectRow(row);
            });
        },
        onUnselectRows: function (rows) {
            rows.forEach((row) => {
                this.onUnselectRow(row);
            });
        },
        onAllRowsSelected: function (grid) {
            this.onSelectRows(grid.getRows().getSelected());
        },
        onAllRowsUnselected: function (grid) {
            this.onUnselectRows(grid.getRows().getBodyChild());
        },
        onGridUpdated: function (grid) {
            let countSelected = this.chosen.items.length;
            let selectedCounter  =  document.querySelectorAll('.main-grid-panel-content-text');
            selectedCounter.forEach(e => {
                if (e.querySelector('.main-grid-counter-displayed')) {
                    e.innerText = countSelected;
                    e.classList.add('custom-counter')
                }
            })
            grid.getRows().getBodyChild().forEach((row) => {
                if (this.chosen.isSelected(row.getId())) {
                    row.select();
                }
            });
        },
        closeSlider: function () {
            BX.SidePanel.Instance.getCurrentPage().close();
        },
        openIndicatorEditSlider: function (indicatorId, competenceId) {
            BX.SidePanel.Instance.open('/university/competenties/indicators/edit.php', {
                allowChangeHistory: false,
                cacheable: false,
                requestMethod: 'post',
                width: 805,
                requestParams: {
                    INDICATOR_ID: indicatorId,
                    COMPETENCE_ID: competenceId,
                },
                events: {
                    onSaveIndicator: (eventSlider) => {
                        const slider = eventSlider.getSlider();
                        const data = slider.getData().data;
                        const indicator = data.indicator;

                        this.indicatorsMap[indicator.id] = indicator.name;
                        if (indicator.isNew) {
                            this.chosen.addRow(indicator);
                        }
                        else {
                            this.chosen.rename(indicator);
                        }

                        const grid = BX.Main.gridManager.getInstanceById(this.gridId);
                        grid.reloadTable();
                    },
                },
            });
        },
        onAddIndicatorButtonClick: function () {
            this.openIndicatorEditSlider(0, this.competenceId);
        },
        onSaveButtonClick: function () {
            const slider = BX.SidePanel.Instance.getCurrentPage();
            slider.data.set('selectedIndicators', this.chosen.getSelected());
            slider.fireEvent('onSaveIndicators');

            this.closeSlider();
        },
        onCancelButtonClick: function () {
            this.closeSlider();
        },
    };

    BX.Ithive.Ipr.Indicator.List.Chosen = function ({containerSelector, items}) {
        this.items = items;
        this.itemIdToRowMap = {};
        this.containerSelector = containerSelector;
        this.DOM = {
            container: null,
            list: null,
            emptyBlock: null,
        };
        this.bindEvents();
    };
    BX.Ithive.Ipr.Indicator.List.Chosen.prototype = {
        bindEvents: function () {
            BX.addCustomEvent('BX.Ithive.Ipr.Indicator.List.Chosen.Row::removeRow', (e) => {
                this.removeRow(e.id);
            });
        },
        render: function () {
            if (!this.DOM.container) {
                this.DOM.container = document.querySelector(this.containerSelector);

                this.DOM.list = h('div', {
                    className: 'ipr-indicators-table',
                    children: [
                        h('div', {
                            className: 'ipr-indicator-row',
                            text: BX.message('NAME'),
                        }),
                    ],
                });

                this.DOM.emptyBlock = h('div', {
                    className: 'ipr-notify-warning',
                    text: BX.message('NOTIFY_WARNING'),
                });

                this.showEmptyBlockIfEmpty();

                this.items.forEach((item) => {
                    this.appendRow(item);
                });

                BX.append(h('div', {
                    className: 'ipr-table-title',
                    text: BX.message('CHOSEN_INDICATORS'),
                }), this.DOM.container);

                BX.append(this.DOM.list, this.DOM.container);
                BX.append(this.DOM.emptyBlock, this.DOM.container);
            }
        },
        addRow: function (item) {
            if (!this.itemIdToRowMap[item.id]) {
                this.items.push(item);
                this.appendRow(item);
                let selectedCounter  =  document.querySelector('.main-grid-panel-content-text');
                if (selectedCounter) {
                    selectedCounter.innerHTML = this.items.length
                }
            }
        },
        appendRow: function ({id, name}) {
            const row = new BX.Ithive.Ipr.Indicator.List.Chosen.Row({id, name});
            BX.append(row.render(), this.DOM.list);

            this.itemIdToRowMap[id] = row;
            this.showEmptyBlockIfEmpty();
        },
        rename: function ({id, name}) {
            if (this.isSelected(id)) {
                const item = this.items.find((item) => item.id == id);
                item.name = name;

                const row = this.itemIdToRowMap[id];
                row.rename(item.name);
            }
        },
        removeRow: function (id) {
            let countSelected = this.items.length;
            let selectedCounter  =  document.querySelector('.main-grid-panel-content-text.custom-counter');
            if (selectedCounter) {
                selectedCounter.innerText = countSelected;
            }
            const row = this.itemIdToRowMap[id];
            if (!row) {
                return;
            }
            delete this.itemIdToRowMap[id];
            const index = this.items.findIndex((item) => item.id == id);
            if (index > -1) {
                this.items.splice(index, 1);
            }

            row.removeRow();

            this.showEmptyBlockIfEmpty();
        },
        isSelected: function (id) {
            return !!this.itemIdToRowMap[id];
        },
        showEmptyBlockIfEmpty: function () {
            if (this.items.length === 0) {
                BX.hide(this.DOM.list);
                BX.show(this.DOM.emptyBlock);
            }
            else {
                BX.show(this.DOM.list);
                BX.hide(this.DOM.emptyBlock);
            }
        },
        getSelected: function () {
            return this.items;
        },
        getSelectedIds: function () {
            return this.items.map((item) => item.id);
        },
    };

    BX.Ithive.Ipr.Indicator.List.Chosen.Row = function ({id, name}) {
        this.id = id;
        this.name = name;

        this.DOM = {
            row: null,
        };
    };
    BX.Ithive.Ipr.Indicator.List.Chosen.Row.prototype = {
        render: function () {
            this.DOM.row = h('div', {
                className: 'ipr-indicator-row',
                dataset: {
                    id: this.id,
                },
                children: [
                    h('div', {
                        className: 'ipr-indicator-row__name',
                        attrs: {
                            title: this.name,
                        },
                        text: this.name,
                    }),
                    h('span', {
                        className: 'ipr-indicator-row__remove',
                        events: {
                            click: this.removeRow.bind(this),
                        },
                    }),
                ],
            });

            return this.DOM.row;
        },
        removeRow: function () {
            if (this.DOM.row) {
                this.DOM.row.remove();
                BX.onCustomEvent(window, 'BX.Ithive.Ipr.Indicator.List.Chosen.Row::removeRow', [{id: this.id}]);

                this.DOM.row = null;
            }
        },
        rename: function (name) {
            if (this.DOM.row && this.name !== name) {
                this.name = name;
                const rowName = this.DOM.row.querySelector('.ipr-indicator-row__name');
                rowName.innerText = this.name;
            }
        },
    };
})();