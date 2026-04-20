BX.namespace('BX.Ithive.IPR.Competence.List');

BX['Ithive'].IPR.Competence.List = {

    /* region Common */

    /**
     * Object initialization
     *
     * @param {Object} params
     * @param {HTMLElement} params.container
     */
    init: function (params) {
        this.container = params.container;
        BX.UI.Hint.init(this.container);
        this.bindCompetencies();
        this.container.querySelectorAll("[data-issection]").forEach((node) => {
            this.checkSectionCheckbox(node.dataset.id)
        });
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
                        /* do something when competence checked OFF */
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
                    } else {
                        /* do something when competence checked OFF */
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
            document.querySelectorAll("[data-id='" + competenceNode.dataset.id + "']").forEach((node) => {
                node.checked = competenceNode.checked;
                this.checkSectionCheckbox(node.dataset.sectionid);
                if (node.checked === true) {
                    /* do something when competence checked ON */
                } else {
                    /* do something when competence checked OFF */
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
        /* include other methods for */
    },
    /* endregion */
};