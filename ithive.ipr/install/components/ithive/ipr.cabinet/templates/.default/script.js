;(function () {
    var namespace = BX.namespace('BX.IPR.User');
    if (namespace.Manager) {
        return;
    }
    namespace.Manager = function (params, needBind = true) {
        this.init(params, needBind);
    };

    namespace.Manager.prototype = {

        init: function (params, needBind = true) {
            this.options = params;
            this.ajaxId = this.options.ajaxId || '';
            this.container = document.querySelector('[data-entity="' + this.options.container + '"]');

            if (this.options.navParams) {
                this.navParams = {
                    NavNum: this.options.navParams.NavNum || 1,
                    NavPageNomer: parseInt(this.options.navParams.NavPageNomer) || 1,
                    NavPageCount: parseInt(this.options.navParams.NavPageCount) || 1
                };
            }

            if (needBind)
                this.bindNodes();
        },
        bindNodes: function () {
            this.container.querySelectorAll('div[data-filterstatus]').forEach((node) => {
                BX.bind(node, 'click', function () {
                    this.changeTab(node.getAttribute('data-filterstatus'), node);
                }.bind(this));
            });
            this.container.querySelectorAll('.ithive_ipr_add2ipr').forEach((node) => {
                BX.bind(node, 'click', function () {
                    let typeXml = node.getAttribute('data-type-xml');
                    let id = node.getAttribute('data-id');
                    let title = BX.findParent(node, {className: 'ithive_ipr_card'}, this.container);
                    this.add2IprClick(typeXml, id, title.querySelector('.ithive_ipr_title').innerHTML);
                }.bind(this));
            });
            this.container.querySelectorAll('div[data-filterDate]').forEach((node) => {
                BX.bind(node, 'click', function () {
                    this.sendRequest({
                        'action': "getActionsList",
                        'filter': {
                            'date': node.getAttribute('data-filterDate')
                        }
                    });
                }.bind(this));
            });
            this.container.querySelectorAll('.ipr-action-filter-item').forEach((node) => {
                BX.bind(node, 'click', function () {
                    this.prepeaRequest(node);
                }.bind(this));
            })
        },
        showHideActionsList: function (type, event) {
            this.container.querySelectorAll('.main-buttons-item').forEach((node) => {
                BX.removeClass(node, 'main-buttons-item-active');
            });
            if(event.target.closest(".main-buttons-item")) {
                BX.addClass(event.target.closest(".main-buttons-item"), 'main-buttons-item-active');
            }else{
                BX.addClass(event.target.closest(".main-buttons-submenu-item"), 'main-buttons-item-active');
            }
            this.container.querySelectorAll('.ipr-actions-list .ithive_ipr_card').forEach((node) => {
                if (node.getAttribute('data-type-code') != type && type != "action-ALL")
                    BX.hide(node);
                else if (node.getAttribute('data-type-code') == type || type == "action-ALL")
                    BX.show(node);
            });
        },
        changeTab: function (id, target) {
            this.container.querySelectorAll('.program-item').forEach((node) => {
                BX.removeClass(node, "active");
            });
            this.container.querySelectorAll('.ipr-finished-counter').forEach((node) => {
                BX.removeClass(node, "active");
            });
            BX.addClass(id, "active");
            BX.addClass(target, "active");
        },
        showAction: function (result, data) {
            if (!data)
                return;

            this.processItems(result.items);
            this.processFilters(result.filters);
            this.processFiltersDate(result.filtersDate);
            this.processPagination(result.pagination);
            this.processEpilogue(result.epilogue);
            BX.unbindAll(this.container);
            this.bindNodes();
        },
        processEpilogue: function (epilogueHtml) {
            if (!epilogueHtml)
                return;

            var processed = BX.processHTML(epilogueHtml, false);
            BX.ajax.processScripts(processed.SCRIPT);
        },
        processFiltersDate: function (itemsHtml, position) {
            if (!itemsHtml)
                return;

            var processed = BX.processHTML(itemsHtml, false);
            var node = this.container.querySelector('.ipr-actions-date-filter');
            node.innerHTML = processed.HTML;
            BX.ajax.processScripts(processed.SCRIPT);
        },
        processFilters: function (itemsHtml, position) {
            if (!itemsHtml)
                return;

            var processed = BX.processHTML(itemsHtml, false);
            var node = this.container.querySelector('.ipr-actions-filter');
            node.innerHTML = processed.HTML;
            BX.ajax.processScripts(processed.SCRIPT);
        },
        processItems: function (itemsHtml, position) {
            if (!itemsHtml)
                return;

            var processed = BX.processHTML(itemsHtml, false);

            var node = this.container.querySelector('.ipr-actions-list');

            node.innerHTML = processed.HTML;

            BX.ajax.processScripts(processed.SCRIPT);
        },
        processPagination: function (paginationHtml) {
            if (!paginationHtml)
                return;

            var pagination = document.querySelectorAll('[data-pagination-num="' + this.navParams.NavNum + '"]');
            for (var k in pagination) {
                if (pagination.hasOwnProperty(k)) {
                    pagination[k].innerHTML = paginationHtml;
                }
            }
        },
        prepeaRequest: function (node, typeID, typeXML, recomented, event) {
            let requered,
                date;

            if (!this.options) {
                namespace.Manager.prototype.init(event.view.jsIPRUserManager.options, false);
            }

            if (recomented != "Y") {
                requered = this.container.querySelector("div[data-filterrequered].active");
                date = this.container.querySelector("div[data-filterDate].active");
                this.sendRequest({
                    'action': "getActionsList",
                    'filter': {
                        'date': (date) ? date.getAttribute('data-filterDate') : '',
                        'requered': (requered && typeID) ? requered.getAttribute('data-filterrequered') : (node)?node.getAttribute('data-filterrequered'):'',
                        'recommend': (node)?node.getAttribute('data-filterrecomend'):'',
                        'type': typeID
                    }
                });
            }else{
                this.showHideActionsList('action-' + typeXML, event);
            }
        },
        sendRequest: function (data) {
            BX.showWait("ipr-actions-list-wrap");
            var defaultData = {
                siteId: this.options.siteId,
                template: this.options.template,
                parameters: this.options.parameters
            };

            if (this.ajaxId) {
                defaultData.AJAX_ID = this.ajaxId;
            }

            BX.ajax({
                url: this.options.AJAX_URL + (document.location.href.indexOf('clear_cache=Y') !== -1 ? '?clear_cache=Y' : ''),
                method: 'POST',
                dataType: 'json',
                timeout: 60,
                data: BX.merge(defaultData, data),
                onsuccess: BX.delegate(function (result) {
                    if (!result || !result.JS)
                        return;

                    BX.ajax.processScripts(
                        BX.processHTML(result.JS).SCRIPT,
                        false,
                        BX.delegate(function () {
                            this.showAction(result, data);
                        }, this)
                    );
                    BX.closeWait();
                }, this),
                onfailure: function () {
                    BX.closeWait();
                }
            });
        },
        add2Ipr: function (typeXml, id) {

            $this = this;

            BX.ajax.runComponentAction(
                'ithive:ipr.cabinet',
                'addActioninIpr',
                {
                    mode: 'class',
                    signedParameters: this.options.signedParameters,
                    data: {
                        DATA: {
                            typeXml: typeXml,
                            id: id
                        }
                    },
                }
            ).then(function (data) {
                let node = BX(typeXml + "-" + id);
                if (node) {
                    BX.unbindAll(node);
                    node.innerHTML = BX.message('MY_EDUCATION_ACTION_ADD_TO_IPR_ADDED');
                    BX.addClass(node, "action_added");
                }
                BX.SidePanel.Instance.open('/company/personal/user/' + $this.options.userId + '/ipr/edit/' + data.data + '/', {width: 1600});
            });
        },
        add2IprClick: function (typeXml, id, title) {

            if (BX.PopupWindowManager.isPopupExists('ipr_add')) {
                iprAdd.destroy();
            }
            $this = this;

            var iprAdd = new BX.PopupWindow("add_ipr-confirm", null, {
                content: '<div id="mainshadow"></div>' + BX.message('MY_EDUCATION_ACTION_ADD_TO_IPR_IS_IPR'),
                closeIcon: {right: "20px", top: "10px"},
                zIndex: 0,
                titleBar: {
                    content: BX.create("span", {
                        html: BX.message('MY_EDUCATION_ACTION_ADD_TO_IPR_TITLE') + BX.message('MY_EDUCATION_ACTION_' + typeXml).toLowerCase() + ": " + title,
                        'props': {'className': 'access-title-bar'}
                    })
                },
                offsetLeft: 0,
                offsetTop: 0,
                width: 740,
                draggable: {restrict: false},
                overlay: {backgroundColor: 'black', opacity: '80'},  /* затемнение фона */
                buttons: [
                    new BX.PopupWindowButton({
                        text: BX.message('MY_EDUCATION_ACTION_ADD_TO_IPR_ADD_BUTTON'),
                        className: "popup-window-button-accept",
                        events: {
                            click: function () {
                                $this.add2Ipr(typeXml, id);
                                this.popupWindow.close();
                            }
                        }
                    }),
                    new BX.PopupWindowButton({
                        text: BX.message('MY_EDUCATION_ACTION_ADD_TO_IPR_ADD_CANCEL'),
                        className: "webform-button-link-cancel",
                        events: {
                            click: function () {
                                this.popupWindow.close();
                            }
                        }
                    })
                ]
            });

            iprAdd.show();
        }
    };
})();