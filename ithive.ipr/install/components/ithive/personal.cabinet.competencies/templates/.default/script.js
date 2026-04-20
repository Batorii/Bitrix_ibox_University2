class PersonalCabinetCompetencies {

    static stateVariables = ['existing-competencies', 'provides-support']

    constructor(params) {
        this.container = BX(params.container);
        this.userId = params.userId
        this.competenciesList = document.querySelectorAll('.ipr-col')


        if (this.container) {
            this.init().then();
        }
    }

    async init() {
        await this.bindCompetenciesSections();
        await this.checkFilterStatesForCompetencies()
        PersonalCabinetCompetencies.applyFilter('existing-competencies')
        PersonalCabinetCompetencies.checkCompetenciesCount()
    }

    bindCompetenciesSections() {
        let nodeLi = this.container.querySelectorAll('.competenties-section'),
            i;

        for (i in nodeLi) {
            if (nodeLi.hasOwnProperty(i)) {
                let ulNode = nodeLi[i].nextSibling.nextSibling;
                if (ulNode) {
                    BX.addClass(nodeLi[i].parentNode, 'subsection');
                    if (nodeLi[i].parentNode.querySelector('.ipr-col.opener')) {
                        BX.addClass(nodeLi[i].parentNode, 'active');
                    }

                    BX.bind(nodeLi[i], 'click', BX.proxy(this.showByClick, this));
                }
            }
        }
    }

    checkFilterStatesForCompetencies() {

        this.competenciesList.forEach((competence) => {

            let statesNames = []
            if (competence.hasAttribute('existing-competencies')) {
                statesNames.push('existing-competencies')
            }

            if (competence.hasAttribute('provides-support')) {
                statesNames.push('provides-support')
            }

            if (statesNames.length > 0) {
                this.initFilterStatesForSections(competence, statesNames)
            }
        });
    }

    initFilterStatesForSections(competence, statesNames) {
        let parentSubsection = competence.closest('.subsection')

        while (parentSubsection) {
            statesNames.forEach((stateName) => {
                if (!parentSubsection.getAttribute(stateName)) {
                    parentSubsection.setAttribute(stateName, 'true')
                }
            })

            parentSubsection = parentSubsection.parentNode
            parentSubsection = parentSubsection.closest('.subsection')
        }
    }

    static applyFilter(stateName){
        if(stateName === 'all-competencies'){
            document.querySelectorAll('[data-section-filter]').forEach((sectionBlock) => {
                sectionBlock.style.display = 'block'
            })
            document.querySelectorAll('.ipr-col').forEach((competence) => {
                competence.style.display = 'block'
            })
        } else {
            document.querySelectorAll('[data-section-filter]').forEach((sectionBlock) => {
                if (sectionBlock.getAttribute(stateName) !== 'true'){
                    sectionBlock.style.display = 'none'
                } else {
                    sectionBlock.style.display = 'block'
                }
            })
            document.querySelectorAll('.ipr-col').forEach((competence) => {
                if (competence.getAttribute(stateName) !== 'true'){
                    competence.style.display = 'none'
                } else {
                    competence.style.display = 'block'
                }
            })
        }

        let blockFilter = BX('competencies-filter')

        blockFilter.querySelectorAll('[filter-state]').forEach((button) => {
            if (button.getAttribute('filter-state') !== stateName){
                button.classList.remove('ui-btn-active')
            } else {
                button.classList.add('ui-btn-active')
            }
        })

        PersonalCabinetCompetencies.checkStateSectionsCompetenciesCount(stateName)
    }

    static checkCompetenciesCount(){

        let countItem = 0

        /**
         * compute count all competencies
         */
        countItem = document.querySelectorAll('.ipr-col').length
        document.querySelector(`#competencies-filter > button[filter-state='all-competencies'] > div.count-indicator`).innerHTML = countItem

        this.stateVariables.forEach((stateName) => {
            countItem = 0
            document.querySelectorAll(`li.ipr-col[${stateName}]`).forEach((liItem) => {
                countItem++
            })

            let blockFilter = BX('competencies-filter')
            document.querySelector(`#competencies-filter > button[filter-state=${stateName}] > div.count-indicator`).innerHTML = countItem
        })
    }

    static checkStateSectionsCompetenciesCount(stateName){
        let competenciesBlock = BX('competenties-list')

        if (stateName === 'all-competencies') {
            competenciesBlock.querySelectorAll('.count-indicator').forEach((counterItem) => {
                counterItem.innerHTML = counterItem.parentNode.parentNode.querySelectorAll(`.ipr-col`).length
            })
        } else {
            competenciesBlock.querySelectorAll('.count-indicator').forEach((counterItem) => {
                counterItem.innerHTML = counterItem.parentNode.parentNode.querySelectorAll(`.ipr-col[${stateName}]`).length
            })
        }
    }

    showByClick() {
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
    }
}