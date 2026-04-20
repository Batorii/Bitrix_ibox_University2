BX.namespace('ITHive');

ITHive = {
    IPR: {
        Positions: {
            Detail: {
                init: function () {
                    this.adoptImage();
                    this.competenciesList = document.querySelector('.competencies-list');
                    this.competencies = document.querySelectorAll('.competency-block');
                    if (this.competencies) {
                        this.competencies.forEach(competency => this.competenciesActions(competency));
                        this.competencies.forEach(competency => this.competencyLook(competency));
                    }
                    this.userMarks();
                    if (window.matchMedia("(min-width: 1200px)").matches) {
                        this.competenciesBlocksHeight();
                        window.addEventListener('resize', () => this.competenciesBlocksHeight());
                    }
                    ITHive.IPR.Positions.Detail.Filters.init(this.competencies);
                },
                competencyLook: function (competency) {
                    let header = competency.querySelector('div.competency-header');
                    let defaultIcon = competency.querySelector('div.competency-icon');
                    let successIcon = document.createElement('div');
                    successIcon.classList.add('_competency-success-icon');
                    let unSuccessIcon = document.createElement('div');
                    unSuccessIcon.classList.add('_competency-unsuccess-icon');
                    if (header && defaultIcon) {
                        let userMark = header.querySelector('div.user-marks');
                        let requiredMark = header.querySelector('div.required-marks')
                        if (userMark && requiredMark) {
                            let uMark = userMark.dataset.userMark;
                            let rMark = requiredMark.dataset.requiredMark;
                            if (uMark && rMark && uMark > 0) {
                                if (uMark >= rMark) {
                                    header.classList.add('_competency-success-border');
                                    userMark.style.color = '#2066B0';
                                    defaultIcon.parentElement.prepend(successIcon);
                                    defaultIcon.remove();
                                } else if (uMark < rMark) {
                                    defaultIcon.parentElement.prepend(unSuccessIcon);
                                    defaultIcon.remove();
                                }
                            }

                        }
                    }
                },
                competenciesActions: function (competency) {
                    if (competency) {
                        let indicators = competency.querySelector('.competency-indicators');
                        let arrow = competency.querySelector('.competency-arrow');
                        BX.bind(arrow, 'click', function () {
                            indicators.classList.toggle("_indicators-opened");
                            if (indicators.style.maxHeight) {
                                indicators.style.maxHeight = null;
                            } else {
                                indicators.style.maxHeight = indicators.scrollHeight + "px";
                            }
                            arrow.classList.toggle("_turn-arrow");
                        });
                    }
                },
                userMarks: function () {
                    let marksBlocks = document.querySelectorAll('.competency-indicator-mark');
                    if (marksBlocks) {
                        marksBlocks.forEach(function (marksBlock) {
                            if (marksBlock) {
                                let indicatorIcon = marksBlock.querySelector('.competency-indicator-icon');
                                if (indicatorIcon) {
                                    let userMark = marksBlock.querySelector('.indicator-user');
                                    let requiredMark = marksBlock.querySelector('.indicator-assessment');
                                    if (userMark && requiredMark) {
                                        if (requiredMark.dataset.requiredMark != 0 && userMark.dataset.userMark != 0 && userMark.dataset.userMark >= requiredMark.dataset.requiredMark) {
                                            indicatorIcon.classList.add('indicator-success');
                                            indicatorIcon.classList.remove('competency-indicator-icon');
                                            indicatorIcon.classList.remove('competency-indicator-icon:before');
                                            userMark.style.color = '#2066B0';
                                        }
                                    }
                                }
                            }
                        })
                    }
                },
                competenciesBlocksHeight: function () {
                    let list = document.querySelector('#competencies-list');
                    if (list)
                        var items = list.querySelectorAll('div.competency-block');
                    if (items) {
                        for (let i = 0; i < items.length; i++) {
                            if (i % 2 === 0) {
                                let left = items[i].querySelector('div.competency-header');
                                let right;
                                if (i < items.length - 1)
                                    right = items[i + 1].querySelector('div.competency-header');
                                if (left && right) {
                                    if (left.offsetHeight > right.offsetHeight) {
                                        right.style.height = left.offsetHeight + 'px';
                                    } else if (left.offsetHeight < right.offsetHeight) {
                                        left.style.height = right.offsetHeight + 'px';

                                    }
                                }
                            }
                        }
                    }
                },
                adoptImage: function () {
                    let images = document.querySelectorAll('img');
                    if (images) {
                        images.forEach((image)=> {
                            if (image.offsetWidth < image.parentNode.offsetWidth) {
                                image.style.borderRadius = '0';
                            }
                        })
                    }
                },
                Filters: {
                    baloonFilters: {},
                    sectionFilters: {},
                    init: function () {
                        this.baloonFilters = document.querySelectorAll('.filter-baloon');
                        this.sectionFilters = document.querySelectorAll('.competencies-filter');

                        if (this.baloonFilters) {
                            this.baloonFilters.forEach((baloon) => {
                                baloon.addEventListener('click', () => this.filterBaloon(baloon))
                            })
                        }
                        if (this.sectionFilters) {
                            this.sectionFilters.forEach(sectionFilter => {
                                sectionFilter.addEventListener('click', () => this.filterCompetencySections(sectionFilter))
                            })
                        }
                    },
                    filterBaloon: function (baloon) {
                        let parent = document.getElementById(baloon.dataset.parent);
                        let dataType = baloon.dataset.type;
                        if (!dataType)
                            dataType = baloon.dataset.need;
                        if (parent && dataType) {
                            let children;
                            if (baloon.dataset.parent === 'position-competencies')
                                children = parent.querySelectorAll("div.competency-block");
                            else if (baloon.dataset.parent === 'developing-actions')
                                children = parent.querySelectorAll("div.developing-action-block");
                            if (children) {
                                children.forEach((child) => {
                                    if (dataType === 'required') {
                                        if (baloon.classList.contains('_active_baloon')) {
                                            if (child.dataset.typeRequired === 'Y') {
                                                this.hide(child, '_hidden_by_need');
                                            }
                                        } else {
                                            if (child.dataset.typeRequired === 'Y') {
                                                this.show(child, '_hidden_by_need');
                                            }
                                        }
                                    } else if (dataType === 'recommended') {
                                        if (baloon.classList.contains('_active_baloon')) {
                                            if (child.dataset.typeRecommended === 'Y') {
                                                this.hide(child, '_hidden_by_need');
                                            }
                                        } else {
                                            if (child.dataset.typeRecommended === 'Y') {
                                                this.show(child, '_hidden_by_need');
                                            }
                                        }
                                    } else if (dataType === 'all'){
                                        if (baloon.classList.contains('_active_baloon')) {
                                            if (child.dataset.typeRecommended === 'Y') {
                                                this.hide(child, '_hidden_by_type');
                                            } else {
                                                this.show(child,'_hidden_by_type')
                                            }
                                        }
                                    }else {
                                        if (baloon.classList.contains('_active_baloon')) {
                                            if (child.dataset.type === dataType) {
                                                this.hide(child, '_hidden_by_type');
                                            }
                                        } else {
                                            if (child.dataset.type === dataType) {
                                                this.show(child, '_hidden_by_type');
                                            }
                                        }
                                    }
                                });
                            }
                            if (dataType != 'all')
                                baloon.classList.toggle('_active_baloon');
                            else {
                                let neighbors = baloon.parentElement.children;
                                Array.from(neighbors).forEach((neighbor) => {
                                    if (!neighbor.classList.contains('_active_baloon'))
                                        neighbor.classList.add('_active_baloon')
                                });
                            }
                        }
                    },
                    filterCompetencySections: function (sectionFilter) {
                        let parent = document.getElementById('position-competencies');
                        let dataType = sectionFilter.dataset.competenceFilter;
                        if (parent && dataType) {
                            let children = parent.querySelectorAll("div.competency-block");
                            if (children) {
                                if (dataType === 'all') {
                                    children.forEach((child) => {
                                        this.show(child, '_hidden_by_section');
                                    });
                                } else {
                                    children.forEach((child) => {
                                        if (child.dataset.typeSection === dataType) {
                                            this.show(child, '_hidden_by_section');
                                        } else {
                                            this.hide(child, '_hidden_by_section');
                                        }
                                    });
                                }

                                this.sectionFilters.forEach((filter) => {
                                    if (filter.classList.contains('_chosen-filter')) {
                                        filter.classList.remove('_chosen-filter');
                                    }
                                    let count = filter.querySelector('span.sections-count');
                                    if (count && count.classList.contains('_active-section-count')) {
                                        count.classList.remove('_active-section-count');
                                    }
                                });
                                sectionFilter.classList.add('_chosen-filter');
                                let count = sectionFilter.querySelector('span.sections-count');
                                if (count) {
                                    count.classList.add('_active-section-count');
                                }
                                ITHive.IPR.Positions.Detail.competenciesBlocksHeight();
                            }
                        }
                    },
                    show: function (element, hiddenClass) {
                        if (element.classList.contains(hiddenClass)) {
                            element.classList.remove(hiddenClass);
                        }
                    },
                    hide: function (element, hiddenClass) {
                        if (!element.classList.contains(hiddenClass)) {
                            element.classList.add(hiddenClass);
                        }
                    }
                }
            }
        }
    }
}
BX.ready(function () {
    ITHive.IPR.Positions.Detail.init();
});

