BX.namespace('BX.Ithive.IPR.Competence.List');

BX['Ithive'].IPR.Competence.List = {

    /* region Common */

    /**
     * Object initialization
     *
     * @param params
     */
    init: function (params) {
        this.firstLoad = true;
        this.container = params.container;
        this.competenceLevels = params.competenceLevels;
        this.maxIndicatorPoint = params.maxIndicatorPoint;
        BX.UI.Hint.init(this.container);
        this.bindCompetencies();
        this.container.querySelectorAll("[data-issection]").forEach((node) => {
            this.checkSectionCheckbox(node.dataset.id)
        });
        this.firstLoad = false;
    },
    /* endregion */

    /* region Logic */

    /**
     * Bind competence list
     */
    bindCompetencies: function () {
        let nodeLi = this.container.querySelectorAll('.competence_section'),
            i;

        for (i in nodeLi) {
            if (nodeLi.hasOwnProperty(i)) {
                var ulNode = nodeLi[i].nextSibling.nextSibling;
                if (ulNode) {

                    BX.addClass(nodeLi[i].parentNode, 'subsection');

                    if (nodeLi[i].parentNode.querySelector('.ipr-col.opener'))
                        BX.addClass(nodeLi[i].parentNode, 'active');

                    BX.bind(nodeLi[i], 'click', BX.proxy(this.showByClick, this));
                }
            }
        }
    },

    /**
     * Show by click for sections
     *
     * @param event
     */
    showByClick: function (event) {
        let target = event.target || event.srcElement,
            parentNode = target.parentNode,
            nodeNext = target.nextSibling.nextSibling,
            getActive = parentNode.querySelector('active');
        if (BX.hasClass(parentNode, 'subsection')) {
            new BX.easing({
                duration: 500,
                start: {opacity: 0},
                finish: {opacity: 100},
                transition: BX.easing.transitions.linear,
                step: function (state) {
                    nodeNext.style.opacity = state.opacity / 100;
                },
                complete: function () {
                    nodeNext.removeAttribute('style');
                }
            }).animate();

            if (getActive)
                BX.removeClass(getActive, 'active');

            if (BX.hasClass(parentNode, 'active')) {
                BX.removeClass(parentNode, 'active');
            } else {
                BX.addClass(parentNode, 'active');
            }
        }
    },

    /**
     * Check selected competence list
     *
     * @param sectionNode
     * @param userCompetenceList
     */
    checkSelectedCompetencies: function (sectionNode, userCompetenceList = []) {
        let $this = this;
        let sectionId = sectionNode.dataset.id;
        if (!!sectionId) {
            if (sectionNode.classList.contains('partial')) {
                sectionNode.classList.remove('partial');
                sectionNode.checked = true;
                document.querySelectorAll("[data-sectionid='" + sectionId + "']").forEach((node) => {
                    node.checked = true;
                    this.checkCompetenceDuplicates(node)
                })
            } else {
                let checked = sectionNode.checked;
                document.querySelectorAll("[data-sectionid='" + sectionId + "']").forEach((node) => {
                    node.checked = checked;
                    this.checkCompetenceDuplicates(node);
                    if (!!node.dataset.issection) {
                        this.checkSelectedCompetencies(node, userCompetenceList)
                    }
                    if (node.checked === false) {
                        this.processCompetenceCheckboxInput(node);
                    }
                })
            }
            this.checkSectionCheckbox(sectionId)
        }
    },

    /**
     * Check section checkbox
     *
     * @param sectionId
     */
    checkSectionCheckbox: function (sectionId) {
        let $this = this;
        if (!!sectionId) {
            let sectionNode = BX('competence_section_' + sectionId);
            if (!!sectionNode) {
                let allCount = 0;
                let checkedCount = 0;
                document.querySelectorAll("[data-sectionid='" + sectionId + "']").forEach((node) => {
                    if (node.checked) {
                        checkedCount++;
                        this.syncIndicatorListNodeVisability(node);
                        this.addIndicatorValuesForCompetence(node);
                    } else {
                        this.processCompetenceCheckboxInput(node);
                    }
                    allCount++;
                })
                sectionNode.checked = false
                if (sectionNode.classList.contains('partial')) {
                    sectionNode.classList.remove('partial')
                }
                if (checkedCount > 0) {
                    if (checkedCount === allCount) {
                        sectionNode.checked = true
                    } else {
                        sectionNode.classList.add('partial')
                    }
                }
                if (!!sectionNode.dataset.sectionid) {
                    this.checkSectionCheckbox(sectionNode.dataset.sectionid)
                }
            }
        }
    },

    /**
     * Check competence list duplicates
     *
     * @param competenceNode
     */
    checkCompetenceDuplicates: function (competenceNode = false) {
        let $this = this;
        if (!!competenceNode) {
            document.querySelectorAll("input.competence_checkbox[data-id='" + competenceNode.dataset.id + "']").forEach((node) => {
                node.checked = competenceNode.checked;
                this.checkSectionCheckbox(node.dataset.sectionid);
                if (node.checked === true) {
                    this.processCompetenceCheckboxInput(node);
                } else {
                    this.processCompetenceCheckboxInput(node);
                }
            })
        }
    },

    /**
     * Entrypoint when we check OR uncheck competence checkbox
     *
     * @param target
     */
    processCompetenceCheckboxInput: function (target) {
        this.syncReceivedCompetenceStatusNodeVisability(target);
        this.syncIndicatorListNodeVisability(target);
    },
    /* endregion */

    /* region Template - Position */

    /**
     * Synchronize layout for status competence nodes
     *
     * @param target
     */
    syncReceivedCompetenceStatusNodeVisability: function (target) {
        let receivedCompetenceStatusNode = target?.parentElement?.nextElementSibling?.firstElementChild;
        let competenceIndicatorGeneralNode = target?.parentElement?.nextElementSibling?.lastElementChild;
        if (receivedCompetenceStatusNode) {
            if (target.checked) {
                if (receivedCompetenceStatusNode.classList.contains('display_none')) {
                    receivedCompetenceStatusNode.classList.remove('display_none');
                    competenceIndicatorGeneralNode.classList.remove('display_none');
                }
                if (!receivedCompetenceStatusNode.classList.contains('display_flex')) {
                    receivedCompetenceStatusNode.classList.add('display_flex');
                    competenceIndicatorGeneralNode.classList.add('display_flex');
                }
            } else {
                if (receivedCompetenceStatusNode.classList.contains('display_flex')) {
                    receivedCompetenceStatusNode.classList.remove('display_flex');
                    competenceIndicatorGeneralNode.classList.remove('display_flex');
                }
                if (!receivedCompetenceStatusNode.classList.contains('display_none')) {
                    receivedCompetenceStatusNode.classList.add('display_none');
                    competenceIndicatorGeneralNode.classList.add('display_none');
                }
            }
        }
    },

    /**
     * Synchronize indicator list visability
     *
     * @param target
     */
    syncIndicatorListNodeVisability: function (target) {
        let indicatorListNode = target.parentElement.parentElement.nextElementSibling;
        if (target?.dataset?.id === indicatorListNode?.dataset?.indicatorListId) {
            if (target.checked) {
                let easing = new BX.easing({
                    duration: 500,
                    start: {
                        opacity: 0,
                    },
                    finish : {
                        opacity: 100,
                    },
                    step : (state) => {
                        if (indicatorListNode.classList.contains('display_none')) {
                            indicatorListNode.classList.remove('display_none');
                        }
                        indicatorListNode.style.opacity = state.opacity / 100;
                    },
                });
                easing.animate();
            } else {
                indicatorListNode.classList.add('display_none');
            }
        }
    },

    /**
     * Process competence status select
     *
     * @param target
     */
    processCompetenceStatusInput: function (target) {
        let competenceStatusSelectNodeList = this.container.querySelectorAll(`select[data-competence-select-id="${target.dataset.competenceSelectId}"]`);
        competenceStatusSelectNodeList.forEach((node)=>{
            node.value = target.value;
        });
    },

    /**
     * Process indicator input
     *
     * @param target
     */
    processIndicatorValueInput: function (target) {
        // 1. Check available symbols
        let input = target.value;
        target.value = input.replace('.', ',');
        let parsedValue = parseFloat(input.replace('.', ','));
        if (isNaN(parsedValue)) {
            target.value = '';
        }
        /* check on frontend max value */
        // else if (parsedValue < 0 || parsedValue > this.maxIndicatorPoint || !/^[0-9.,]+$/.test(input)) {
        //     target.value = input.slice(0, -1);
        // }
        let value = target.value;
        // 2. Set current value for some competence indicator
        let indicatorInputNodeList = this.container.querySelectorAll(`input[data-id="${target.dataset.id}"]`);
        indicatorInputNodeList.forEach((node) => {
            node.value = value;
        });
        // 3. Get weight average indicator value
        let indicatorNodeList = this.container.querySelectorAll(`input.indicator_value[data-complex-id="${target.dataset.complexId}"]`);
        let indicatorCount = 0;
        let totalValue = 0;
        let averageWeight = 0;
        let totalAverageCount = 0;
        indicatorNodeList.forEach((input) => {
            if (input.value) {
                input.value = input.value.replace(',', '.');
            } else {
                input.value = '';
            }
            let parsedValue = parseFloat(input.value);

            if (parsedValue) {
                indicatorCount++;
                totalValue = totalValue + parsedValue;
                averageWeight = averageWeight + (parseFloat(input.value) * parseFloat(input.dataset.indicatorValue));
                totalAverageCount = totalAverageCount + parseFloat(input.dataset.indicatorValue);
            }
        });
        let generalCompetenceIndicatorValue = (averageWeight / totalAverageCount).toFixed(1) + '';
        if (generalCompetenceIndicatorValue.charAt(generalCompetenceIndicatorValue.length - 1) === '0') {
            generalCompetenceIndicatorValue = generalCompetenceIndicatorValue.slice(0, -2);
        }
        let generalCompetenceIndicatorMiddleNodeList = this.container.querySelectorAll(`div[data-id="indicator_general_${target.dataset.competenceId}"]`);
        generalCompetenceIndicatorMiddleNodeList.forEach((node) => {
            if (generalCompetenceIndicatorValue === 'NaN') {
                node.innerHTML = '';
            } else {
                node.innerHTML = generalCompetenceIndicatorValue;
            }
        });
    },


    addIndicatorValuesForCompetence: function (competenceCheckboxInput) {
        let competenceProcessedList = [];
        if (this.competenceLevels) {
            this.competenceLevels.forEach((competenceLevels) => {
                if (
                    competenceLevels.COMPETENCE_ID === competenceCheckboxInput.dataset.id
                    &&
                    !competenceProcessedList.includes(competenceLevels.COMPETENCE_ID)
                ) {
                    let compId = competenceLevels.COMPETENCE_ID;
                    if (competenceLevels.hasOwnProperty('INDICATORS')) {
                        // Indicator is points mode
                        let indicatorListNodeList = this.container.querySelectorAll(`[data-indicator-list-id="${compId}"]`);
                        indicatorListNodeList.forEach((indicatorListNode) => {
                            let indicatorList = indicatorListNode.querySelectorAll(`[data-competence-id="${compId}"]`);
                            indicatorList.forEach((indicatorInput) => {
                                if (competenceLevels.INDICATORS.hasOwnProperty(indicatorInput.dataset.indicatorId)) {
                                    if (this.firstLoad) {
                                        indicatorInput.value = competenceLevels.INDICATORS[indicatorInput.dataset.indicatorId];
                                    } else {
                                        competenceLevels.INDICATORS[indicatorInput.dataset.indicatorId] = indicatorInput.value;
                                    }
                                    this.processIndicatorValueInput(indicatorInput);
                                }
                            });
                        })
                    } else {
                        // Indicator is weight mode or not exist
                        let generalIndicatorNodeList = this.container.querySelectorAll(`[data-id="indicator_general_${compId}"]`);
                        generalIndicatorNodeList.forEach((generalIndicatorInput) => {
                            if (competenceLevels.hasOwnProperty('LEVEL')) {
                                generalIndicatorInput.value = competenceLevels.LEVEL;
                            } else {
                                generalIndicatorInput.value = '';
                            }
                        });
                    }
                    competenceProcessedList.push(compId);
                }
            });

        }
    }

    /* endregion */

};
