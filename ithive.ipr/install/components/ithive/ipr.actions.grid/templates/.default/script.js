'use strict';

BX.namespace('BX.Ithive.IPR.Actions.Grid');

BX['Ithive'].IPR.Actions.Grid = {

    // region Common

    /**
     * Object initialization
     *
     * @param parameters
     */
    init: function (parameters) {
        this.parameters = parameters;
        this.eventList = {
            slider: {
                onClose: null
            }
        };
        this.initFilterItems();
        this.synchronizeGridByFilter();
        this.synchronizeNavigationByFilter();
    },

    // endregion

    // region Filter
    initFilterItems: function () {
        var hasReqCourses = this.parameters.hasReqCourses;
        var hasReqBooks = this.parameters.hasReqBooks;
        var hasReqOthers = this.parameters.hasReqOthers;
        var hasReqAll = hasReqCourses || hasReqBooks || hasReqOthers;

        var hasRecCourses = this.parameters.hasRecCourses;
        var hasRecBooks = this.parameters.hasRecBooks;
        var hasRecOthers = this.parameters.hasRecOthers;
        var hasRecAll = hasRecCourses || hasRecBooks || hasRecOthers;

        if (!hasReqAll && !hasRecAll) {
            var rootNode = BX('ithive__ipr_actions_grid__default');
            BX.hide(rootNode);

            return;
        }

        var initMode = this.parameters.filter.mode;
        var requiredNode = document.querySelector('.button[data-logic="mode"][data-value="required"]');
        var recommendedNode = document.querySelector('.button[data-logic="mode"][data-value="recommended"]');

        if (!hasReqAll) {
            BX.hide(requiredNode);
            BX.addClass(recommendedNode, 'active');

            initMode = 'recommended';
        }

        if (!hasRecAll) {
            BX.hide(recommendedNode);
        }

        if (!hasRecAll || hasReqAll) {
            BX.addClass(requiredNode, 'active');
        }

        this.parameters.filter.mode = initMode;
        this.syncronizeFilterItems();
    },

    syncronizeFilterItems: function () {
        var mode = this.parameters.filter.mode;
        var prefix = mode === 'required' ? 'hasReq' : 'hasRec';

        var hasCourses = this.parameters[prefix + 'Courses'];
        var hasBooks = this.parameters[prefix + 'Books'];
        var hasOthers = this.parameters[prefix + 'Others'];
        var hasAll = hasCourses || hasBooks || hasOthers;

        var all = document.querySelector('.button[data-logic="type"][data-value="all"]');
        var course = document.querySelector('.button[data-logic="type"][data-value="course"]');
        var library = document.querySelector('.button[data-logic="type"][data-value="library"]');
        var others = document.querySelector('.button[data-logic="type"][data-value="others"]');

        if (hasAll) {
            BX.show(all);
        }
        else {
            BX.hide(all);
        }

        if (hasCourses) {
            BX.show(course);
        }
        else {
            BX.hide(course);
        }

        if (hasOthers) {
            BX.show(others);
        }
        else {
            BX.hide(others);
        }

        if (hasBooks) {
            BX.show(library);
        }
        else {
            BX.hide(library);
        }
    },

    /**
     * Update grid filter
     *
     * @param node
     */
    updateFilter: function (node) {
        if (this.needUpdateFilter(node)) {
            switch (node.dataset.logic) {
                case 'mode':
                    this.parameters.filter.mode = node.dataset.value;
                    break;
                case 'type':
                    this.parameters.filter.type = node.dataset.value;
                    break;
            }
            this.updateFilterLayout(node);
            this.synchronizeGridByFilter();
            this.syncronizeFilterItems();
            this.synchronizeNavigationByFilter();
            this.showPageCardListByPageButton(1);
        }
    },

    /**
     * Checking - need update grid data and filter or not
     *
     * @param node
     * @returns {boolean}
     */
    needUpdateFilter: function (node) {
        return node.dataset.value !== this.parameters.filter[node.dataset.logic];
    },

    /**
     * Update filter buttons layout
     *
     * @param node
     */
    updateFilterLayout: function (node) {
        this.parameters.nodeList.filterContainer.querySelector(`button.active[data-logic=${node.dataset.logic}]`).classList.remove('active');
        node.classList.add('active');
    },

    // endregion

    // region Grid

    /**
     * Synchronize grid layout by filter
     */
    synchronizeGridByFilter: function () {
        this.parameters.nodeList.cardContainerList.forEach((node) => {
            if (this.parameters.filter.type === 'all') {
                if (node.dataset.mode !== this.parameters.filter.mode) {
                    node.classList.add('hidden');
                } else {
                    node.classList.remove('hidden');
                }
            } else {
                if (node.dataset.mode !== this.parameters.filter.mode || node.dataset.type !== this.parameters.filter.type) {
                    node.classList.add('hidden');
                } else {
                    node.classList.remove('hidden');
                }
            }
        });
    },

    // endregion

    // region Navigation

    /**
     * Synchronize navigation layout by filter
     */
    synchronizeNavigationByFilter: function () {
        if (this.parameters.isMobile) {
            return;
        }
        let cardTotal = 0;
        let cardCount = 0;
        let pageCount = 1;
        this.parameters.nodeList.cardContainerList.forEach((node) => {
            node.dataset.page = 0;
            if (!node.classList.contains('hidden')) {
                if (cardCount === this.parameters.navigation.pageLength) {
                    pageCount++;
                    cardCount = 0;
                }
                node.dataset.page = pageCount;
                cardTotal++;
                cardCount++;
            }
        });
        let pageTotal = Math.ceil(cardTotal / this.parameters.navigation.pageLength);
        this.parameters.nodeList.navigationItemsContainer.innerHTML = '';
        for (let i = 1; i <= pageTotal; i++) {
            this.parameters.nodeList.navigationItemsContainer.insertAdjacentHTML(
                'beforeend',
                `
                <div 
                    data-page="${i}"
                    class="pagination__item ${i === 1 ? 'active' : ''}"
                    onclick="BX['Ithive'].IPR.Actions.Grid.showPageCardListByPageButton( ${i} )"
                >
                    ${i}
                </div>
                `
            )
        }
    },

    /**
     *
     * Go to page by page button
     *
     * @param page
     */
    showPageCardListByPageButton: function (page) {
        if (this.needPagination()) {
            this.parameters.nodeList.navigationItemsContainer.querySelector('div.active').classList.remove('active');
            this.parameters.nodeList.navigationItemsContainer.querySelector(`div[data-page="${page}"]`).classList.add('active');
            this.parameters.nodeList.cardContainerList.forEach((node) => {
                if (Number(node.dataset.page) === page) {
                    node.classList.remove('hidden');
                } else {
                    node.classList.add('hidden');
                }
            });
            this.parameters.navigation.pageNum = page;
        }
    },

    /**
     * Go to page by navigation buttons
     *
     * @param direction
     */
    showPageCardListByNavigationButton: function (direction) {
        let currentPage = this.parameters.navigation.pageNum;
        let neededPage = this.parameters.nodeList.navigationItemsContainer.querySelector(`
            div[data-page="${direction === 'next' ? currentPage + 1 : currentPage - 1}"]
        `);
        if (neededPage) {
            this.showPageCardListByPageButton(Number(neededPage.dataset.page));
        }
    },

    /**
     * Checking - need show pagination container or not
     *
     * @returns {boolean}
     */
    needPagination: function () {
        if (this.parameters.isMobile) {
            return false;
        }
        return !!this.parameters.nodeList.navigationItemsContainer.querySelector('div.pagination__item');
    },

    // endregion

    // region Actions

    /**
     * Open slider component ithive:ipr.action.detail
     *
     * @param actionId
     * @param templateId
     * @param competenceId
     */
    openSliderIprDetailAction: function (actionId, templateId, competenceId) {
        if (this.parameters.isMobile === true) {
            /* this need for mobile APP - to save opportunity go back to competence detail page */
            let link = document.createElement(`a`);
            link.href = `/mobile/university/ipr_action_detail.php?ACTION_ID=${actionId}&TEMPLATE_ID=${templateId}&COMPETENCE_ID=${competenceId}&IS_MOBILE=Y`;;
            link.target = `_self`;
            document.body.appendChild(link);
            link.click();
        } else {
            BX.SidePanel.Instance.open(
                `/mobile/university/ipr_action_detail.php?ACTION_ID=${actionId}&TEMPLATE_ID=${templateId}&COMPETENCE_ID=${competenceId}`,
                {
                    width: 720,
                    cacheable: false
                }
            );
        }
    },

    /**
     * Open IPR in slider after adding recommended action
     *
     * @param iprId
     */
    openSliderIprAfterAddRecommendedAction: function (iprId) {
        let $this = this;
        BX.SidePanel.Instance.open(
            `/company/personal/user/${BX.message('USER_ID')}/ipr/show/${iprId}/`,
            {
                width: 1615,
                cacheable: false,
            }
        );
        if (this.eventList.slider.onClose === null) {
            this.eventList.slider.onClose = BX.addCustomEvent("SidePanel.Slider:onClose", function(event) {
                let url = event.getSlider().getUrl();
                if (url.includes('/ipr/show/') || url.includes('/ipr/edit/')) {
                    window.location.href = `/university/competenties/${$this.parameters.componentParams.COMPETENCE_ID}/`;
                }
            });
        }
    },

    /**
     * Show popup addToIprAction
     *
     * @param actionId
     * @param actionType
     * @param actionTitle
     */
    showPopupAddToIprAction: function (actionId, actionType, actionTitle) {
        let $this = this;
        let content = '';
        BX.ajax.runAction(
            'ithive:ipr.general.getComponent',
            {
                data: {
                    componentName: 'ithive:ipr.alert',
                    componentTemplate: '',
                    componentParams: {
                        TITLE: '',
                        DESCRIPTION: BX.message('ADD_TO_IPR_ACTION_INFO'),
                        IN_HTML: 'Y'
                    },
                }
            },
        ).then(function (response) {
            if (response.status === 'success') {
                content = response.data.html;
                let popup = BX.PopupWindowManager.create('addToIprAction', null, {
                    content: content,
                    closeIcon: {
                        right: "30px",
                        top: "10px"
                    },
                    titleBar: {
                        content: BX.create('div', {
                          text: `${BX.message('ADD')} ${BX.message('ADD_' + actionType.toUpperCase())}: ${actionTitle}`,
                          props: {
                            className: 'popup_title'
                          }
                        })
                    },
                    draggable: {
                        restrict: false
                    },
                    zIndex: 100,
                    resizable: false,
                    width: 740,
                    lightShadow: true,
                    angle: false,
                    overlay: {
                        backgroundColor: 'black',
                        opacity: 70
                    },
                    buttons: [
                        new BX.PopupWindowButton({
                            text: BX.message('ADD'),
                            className: 'ui-btn ui-btn-primary',
                            events: {
                                click: function () {
                                    BX.ajax.runAction(
                                        'ithive:ipr.ipr.addActionToIprForSelfEducation',
                                        {
                                            data: {
                                                actionId: actionId,
                                                actionType: actionType
                                            }
                                        },
                                    ).then(function (response) {
                                        if (response.status === 'success') {
                                            popup.destroy();
                                            if ($this.parameters.componentMode === 'COMPETENCE') {
                                                $this.openSliderIprAfterAddRecommendedAction(response.data.IPR_ID);
                                            }
                                        }
                                    });
                                }
                            }
                        }),
                        new BX.PopupWindowButton({
                            text: BX.message('CANCEL'),
                            className: 'ui-btn ui-btn-light-border',
                            events: {
                                click: function () {
                                    popup.destroy();
                                }
                            }
                        })
                    ],
                    events: {
                        onPopupShow: function () {
                        },
                        onPopupClose: function () {
                            popup.destroy();
                        }
                    }
                });
                popup.show();
            }
        });
    },

    // endregion
}