class PersonalCabinetCompetencies {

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
        PersonalCabinetCompetencies.showCompetencies()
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

    static showCompetencies(){

        document.querySelectorAll('[data-section-filter]').forEach((sectionBlock) => {
            if (sectionBlock.getAttribute('existing-competencies') == 'true' || sectionBlock.getAttribute('provides-support') == 'true') {
                sectionBlock.style.display = 'block'
            } else {
                sectionBlock.style.display = 'none'
            }
        })
        document.querySelectorAll('.ipr-col').forEach((competence) => {
            if (competence.getAttribute('existing-competencies') == 'true' || competence.getAttribute('provides-support') == 'true') {
                competence.style.display = 'flex'
            } else {
                competence.style.display = 'none'
            }
        })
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