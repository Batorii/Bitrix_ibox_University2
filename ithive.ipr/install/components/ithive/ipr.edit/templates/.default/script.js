document.addEventListener('DOMContentLoaded', function() {
    function fixed() {
        let wrap = document.querySelector('.pagetitle-wrap'),
            filter = document.querySelector('.ipr-filter'),
            header = document.querySelector('.ipr-content__header'),
            middleBlock = document.querySelector('.ipr-content__middle'),
            sidebar = document.querySelector('.ipr-sidebar'),
            sidebarTable = document.querySelector('.ipr-sidebar__table'),
            bottomBlock = document.querySelector('.ipr-content__bottom'),
            footer = document.querySelector('#footer'),
            maxHeight = wrap.scrollHeight + 15,
            heightFilter = filter.scrollHeight,
            heightHeader = header.scrollHeight,
            bottomBlockPosition = {
                top: window.pageYOffset + bottomBlock.getBoundingClientRect().top,
                bottom: window.pageYOffset + bottomBlock.getBoundingClientRect().bottom
            },
            windowPosition = {
                top: window.pageYOffset,
                bottom: window.pageYOffset + document.documentElement.clientHeight
            };

        filter.style.width = document.querySelector('.ipr-content').scrollWidth + 'px';
        if (sidebar.closest('.task-iframe-popup')) {
            filter.style.width = getComputedStyle(document.querySelector('.task-iframe-content .ipr-content')).width;
            document.querySelector('.ipr-content').style.width = getComputedStyle(document.querySelector('.task-iframe-content .ipr-content')).width;
            document.querySelector('.task-iframe-popup .pagetitle-wrap').style.width = getComputedStyle(document.querySelector('.task-iframe-popup .ipr-content')).width;
        }
        bottomBlock.firstElementChild.style.width = getComputedStyle(document.querySelector('.ipr-content')).width;
        sidebarTable.style.width = sidebar.clientWidth + 'px';
        sidebar.style.height = sidebar.scrollHeight + 'px';
        middleBlock.style.minHeight = sidebar.scrollHeight + 80 + 'px';
        bottomBlock.style.height = bottomBlock.firstElementChild.offsetHeight + 'px';

        function sidebarFixed() {
            let winHeight = document.documentElement.clientHeight;

            function topFixed() {
                sidebarTable.style.top = (heightFilter + heightHeader + 15) + 'px';
                if (bottomBlock.getBoundingClientRect().top >= 0) {
                    bottomHeight = winHeight - bottomBlock.getBoundingClientRect().top + 20;
                }
                sidebarTable.style.bottom = 'auto';
            }

            function bottomFixed() {
                bottomHeight = winHeight + 20;
                if (bottomBlock.getBoundingClientRect().top >= 0) {
                    bottomHeight = winHeight - bottomBlock.getBoundingClientRect().top + 20;
                }
                sidebarTable.style.top = 'auto';
                sidebarTable.style.bottom = bottomHeight + 'px';
            }

            if (wrap.getBoundingClientRect().top <= -maxHeight) {
                if (winHeight >= (sidebarTable.scrollHeight + heightFilter + heightHeader + 80)) {
                    sidebarTable.classList.add('fixed');
                    sidebarTable.style.zIndex = '990';

                    let bottomBody = (document.body.scrollHeight - ((document.all) ? document.body.scrollTop : window.pageYOffset + window.innerHeight)),
                        bottomHeight = 0;

                    if (bottomBlock.getBoundingClientRect().top >= 0 && (middleBlock.getBoundingClientRect().bottom - header.getBoundingClientRect().bottom - 10) >= sidebarTable.clientHeight) {
                        topFixed();
                    } else {
                        bottomFixed();
                    }
                } else {
                    sidebarTable.classList.remove('fixed');
                    sidebarTable.style.top = 'auto';
                    sidebarTable.style.bottom = 'auto';
                }
            }
        }

        if (bottomBlockPosition.bottom > windowPosition.top && bottomBlockPosition.top < windowPosition.bottom) {
            bottomBlock.firstElementChild.classList.remove('fixed');
        } else {
            if (!bottomBlock.classList.contains('fixed')) {
                bottomBlock.firstElementChild.classList.add('fixed');
            }
        }

        if (wrap.getBoundingClientRect().top <= -maxHeight) {
            if (!filter.classList.contains('fixed')) {
                filter.classList.add('fixed');
                header.classList.add('fixed');
                header.style.top = heightFilter + 'px';
                sidebarFixed();
            }
        } else {
            filter.classList.remove('fixed');
            header.classList.remove('fixed');
            header.style.top = 'auto';
            sidebarTable.classList.remove('fixed');
            sidebarTable.style.top = 'auto';
        }

        window.addEventListener('resize', function() {
            sidebarFixed();
            filter.style.width = document.querySelector('.ipr-content').scrollWidth + 'px';
            if (sidebar.closest('.task-iframe-popup')) {
                filter.style.width = document.querySelector('body.task-iframe-popup .ipr-content').scrollWidth + 'px';
            }
            bottomBlock.firstElementChild.style.width = getComputedStyle(document.querySelector('.ipr-content')).width;
            sidebarTable.style.width = sidebar.clientWidth + 'px';
        })

        window.addEventListener('scroll', function() {
            sidebarFixed();
        })
    }

    function tabs() {
        if (document.querySelector('.ipr-slider__item')) {
            let firstSlide = document.querySelectorAll('.ipr-slider__item')[0],
                firstElem = document.querySelectorAll('.ipr-competencies__item')[0];

            setTimeout(tabsFirst, 200);

            function tabItem(selector, child, comp = true) { // пїЅпїЅпїЅпїЅ пїЅпїЅпїЅпїЅпїЅпїЅпїЅпїЅпїЅ пїЅпїЅпїЅпїЅпїЅпїЅпїЅпїЅ пїЅпїЅпїЅпїЅпїЅпїЅпїЅ
                document.addEventListener('click', function(event) {
                    if (event.target.classList.contains(child.replace('.', '')) || event.target.closest(child) != null) {
                        let $this = event.target;
                        let parent = $this.closest(selector);
                        if (!parent.classList.contains('opened')) {
                            if (comp) {
                                let compId = parent.getAttribute('data-comp-id') ? parent.getAttribute('data-comp-id') : '';

                                if (compId == '') {
                                    return;
                                }

                                if (document.querySelector(`[data-comp="${compId}"]`)) {
                                    document.querySelector(`[data-comp="${compId}"]`).click();
                                }
                            } else {
                                parent.classList.add('opened');
                                parent.lastElementChild.style.maxHeight = `${parent.lastElementChild.scrollHeight}px`;
                            }
                            return;
                        }

                        parent.classList.remove('opened');
                        parent.lastElementChild.style.maxHeight = '';
                    }
                })
            }

            function tabsFirst() {
                firstSlide.classList.add('opened');
                firstSlide.classList.add('fadeIn');

                firstElem.classList.add('opened');
                firstElem.lastElementChild.style.maxHeight = `${firstElem.lastElementChild.scrollHeight}px`;
            }

            document.addEventListener('click', function(e) {
                if(e.target.classList.contains('ipr-slider__item') || e.target.closest('.ipr-slider__item')) {
                    let currentItem = e.target.classList.contains('ipr-slider__item') ? e.target : e.target.closest('.ipr-slider__item');
                    document.activeElement.blur();

                    let compId = currentItem.getAttribute('data-comp') ? currentItem.getAttribute('data-comp') : '',
                        compIdOld = document.querySelector('.ipr-slider__item.opened').getAttribute('data-comp'),
                        slideOld = document.querySelector(`[data-comp="${compIdOld}"]`);

                    slideOld.classList.remove('fadeIn');
                    slideOld.classList.remove('opened');

                    currentItem.classList.remove('fadeOut');
                    currentItem.classList.add('opened');
                    currentItem.classList.add('fadeIn');

                    if (compId !== '') {
                        if (document.querySelector(`[data-comp-id="${compId}"]`)) {
                            let blockComp = document.querySelector(`[data-comp-id="${compId}"]`);

                            blockComp.classList.add('opened');
                            blockComp.lastElementChild.style.maxHeight = `${blockComp.lastElementChild.scrollHeight}px`;

                            function scrollBy() {
                                if (compId == document.querySelectorAll('.ipr-slider__item')[0].getAttribute('data-comp')) {
                                    window.scrollTo({
                                        top: 0,
                                        behavior: 'smooth'
                                    });
                                } else {
                                    window.scrollBy({
                                        top: document.querySelector('.ipr-filter').offsetHeight,
                                        behavior: 'smooth'
                                    });

                                    let topOffset = document.querySelector('.ipr-filter').offsetHeight + document.querySelector('.ipr-content__header').offsetHeight,
                                        offsetPosition = blockComp.getBoundingClientRect().top + window.pageYOffset - topOffset - blockComp.firstElementChild.offsetHeight;

                                    window.scrollTo({
                                        top: offsetPosition,
                                        left: 0,
                                        behavior: 'smooth'
                                    });
                                }

                                blockComp.firstElementChild.classList.add('hover');

                                function cleanHover() {
                                    blockComp.firstElementChild.classList.remove('hover');
                                }

                                setTimeout(cleanHover, 800);
                            }

                            setTimeout(scrollBy, 300);
                        }
                    }

                    let thisPosition = {
                            right: currentItem.getBoundingClientRect().right,
                            left: currentItem.getBoundingClientRect().left,
                        },
                        btnPrev = document.querySelector('.ipr-slider__prev'),
                        btnNext = document.querySelector('.ipr-slider__next'),
                        btnPosition = {
                            right: btnPrev.getBoundingClientRect().right,
                            left: btnNext.getBoundingClientRect().left,
                        };

                    if (thisPosition.left < btnPosition.right || thisPosition.left > btnPosition.left || thisPosition.right > btnPosition.left) {
                        if (thisPosition.left < btnPosition.right) {
                            btnPrev.click();
                        } else {
                            btnNext.click();
                        }
                    }
                }
            })

            tabItem('.ipr-competencies__item', '.ipr-competencies__block');
        }
    }

    function slider(params) {
        let parameters = new Map(params),
            selectorBox = parameters.get('slideBox'),
            selectorList = parameters.get('slideList'),
            selectorSlide = parameters.get('slide'),
            prevBtn = parameters.has('prevBtn') ? parameters.get('prevBtn') : '',
            nextBtn = parameters.has('nextBtn') ? parameters.get('nextBtn') : '';

        if (document.querySelector(selectorBox) && document.querySelector(selectorList) && document.querySelector(selectorSlide)) {
            let slideBox = document.querySelector(parameters.get('slideBox')),
                slideList = document.querySelector(parameters.get('slideList')),
                slide = parameters.get('slide'),
                slideArr = document.querySelectorAll(slide),
                btnYes = false,
                hiddenBtn = parameters.has('hiddenBtn') ? parameters.get('hiddenBtn') : false,
                slideListLength = slideList.children.length,
                slideNow = 0,
                slideVal = 5,
                slideIndex = [],
                translateWidth = 0,
                translatePrevOld = 0,
                translateNextOld = 0,
                xStart = null,
                yStart = null;

            if (slideBox.closest('.task-iframe-popup')) {
                slideBox.style.width = (slideBox.closest('.task-iframe-popup').offsetWidth - 30) + 'px';
            } else {
                slideBox.style.width = document.querySelector('.ipr-content').offsetWidth + 'px';
            }

            function stop() {
                prevBtn.classList.add('fadeOut');
                nextBtn.classList.add('fadeOut');
                prevBtn.classList.remove('fedeIn');
                nextBtn.classList.remove('fedeIn');
                slideList.style.cssText = `
                    transform: translate(0px, 0);
                    -webkit-transform: translate(0px, 0);
                    -ms-transform: translate(0px, 0);
                `;
                return;
            }

            if (Number(slideBox.offsetWidth) < Number(slideList.offsetWidth)) {
                if (prevBtn != '' && nextBtn != '') {
                    if (document.querySelector(prevBtn) && document.querySelector(nextBtn)) {
                        prevBtn = document.querySelector(prevBtn);
                        nextBtn = document.querySelector(nextBtn);
                        btnYes = true;
                    }
                }

                if (btnYes === true) {
                    prevBtn.setAttribute('aria-label', BX.message('SLIDER_DESCRIPTION_BACK'));
                    nextBtn.setAttribute('aria-label', BX.message('SLIDER_DESCRIPTION_NEXT'));
                    prevBtn.classList.add('fadeOut');
                    nextBtn.classList.remove('fadeOut');
                    nextBtn.classList.add('fadeIn');
                }

                function slideValActive() {
                    let style = slideList.getAttribute('style') ? slideList.getAttribute('style') : '',
                        maxTranslate = 0;

                    if (style !== '') {
                        maxTranslate = style.split('(')[1].split('px')[0];
                    }

                    if (maxTranslate < (slideBox.offsetWidth - slideList.offsetWidth)) {
                        translateWidth = slideBox.offsetWidth - slideList.offsetWidth;
                        slideList.style.cssText = `
                            transform: translate(${translateWidth}px, 0);
                            -webkit-transform: translate(${translateWidth}px, 0);
                            -ms-transform: translate(${translateWidth}px, 0);
                        `;
                    }

                    slideIndex = [];

                    slideArr.forEach(function(val, key) {
                        val.classList.remove('active');
                        let elPosition = {
                                right: val.getBoundingClientRect().right,
                                left: val.getBoundingClientRect().left,
                            },
                            btnPosition = {
                                right: prevBtn.getBoundingClientRect().right,
                                left: slideBox.getBoundingClientRect().left + slideBox.getBoundingClientRect().width - (nextBtn ? nextBtn.getBoundingClientRect().width : 30), // 30 - button width
                            };
                        if (elPosition.left >= btnPosition.right && elPosition.left <= btnPosition.left && elPosition.right <= btnPosition.left) {
                            slideIndex.push(key);
                            val.classList.add('active');
                        }
                    })

                    if (slideIndex.length < slideVal) {
                        slideVal = slideIndex.length;
                    }

                    if (btnYes === true) {
                        btnActive();
                    }

                    if (slideBox.offsetWidth >= slideList.offsetWidth || slideIndex.length === slideArr.length) {
                        stop();
                    }
                }

                function btnActive() {
                    function prevIn() {
                        prevBtn.classList.remove('fadeOut');
                        prevBtn.classList.add('fadeIn');
                    }

                    function nextIn() {
                        nextBtn.classList.remove('fadeOut');
                        nextBtn.classList.add('fadeIn');
                    }

                    if (hiddenBtn === true) {
                        if (!slideArr[0].classList.contains('active')) {
                            prevIn();
                        } else {
                            prevBtn.classList.remove('fadeIn');
                            prevBtn.classList.add('fadeOut');
                        }
                        if (!slideArr[slideArr.length - 1].classList.contains('active')) {
                            nextIn();
                        } else {
                            nextBtn.classList.remove('fadeIn');
                            nextBtn.classList.add('fadeOut');
                        }
                    } else {
                        prevIn();
                        nextIn();
                    }
                }

                slideValActive();

                if (btnYes === true) {
                    nextBtn.addEventListener('click', function() {
                        this.blur();
                        slideActive('next');
                    })
                    prevBtn.addEventListener('click', function() {
                        this.blur();
                        slideActive('prev');
                    })
                }

                slideList.addEventListener('touchstart', function(e) {
                    let firstTouch = e.touches[0];
                    xStart = firstTouch.clientX;
                    yStart = firstTouch.clientY;
                })

                slideList.addEventListener('touchmove', function(e) {
                    if (!xStart || !yStart) {
                        return false;
                    }
                    let xEnd = e.touches[0].clientX,
                        yEnd = e.touches[0].clientY;
                    if (Math.abs(xEnd - xStart) > Math.abs(yEnd - yStart)) {
                        if ((xEnd - xStart) > 0) {
                            slideActive('prev');
                        } else {
                            slideActive('next');
                        }
                    }
                    xStart = null;
                    yStart = null;
                })

                document.addEventListener('keyup', function(e) {
                    let scrollTop = slideList.scrollTop;
                    if (scrollTop >= document.documentElement.scrollTop && (scrollTop + slideList.offsetHeight) <= document.documentElement.offsetHeight + document.documentElement.scrollTop) {
                        if (e.key === 'ArrowRight' || e.keyCode === 39) {
                            slideActive('next');
                        }
                        if (e.key === 'ArrowLeft' || e.keyCode === 37) {
                            slideActive('prev');
                        }
                    }
                })

                window.addEventListener('resize', function() {
                    if (slideBox.closest('.task-iframe-popup')) {
                        slideBox.style.width = (slideBox.closest('.task-iframe-popup').offsetWidth - 30) + 'px';
                    }

                    slideValActive();
                })

                function slideActive(arrow) {
                    let widthEnd = -slideList.offsetWidth + slideBox.offsetWidth,
                        slideArrActive = document.querySelectorAll(`${slide}.active`),
                        translateNext = slideArrActive[slideVal].getBoundingClientRect().left - nextBtn.offsetWidth,
                        translatePrev;

                    function slideDeleteActive() {
                        slideArrActive.forEach(function(val, key) {
                            val.classList.remove('active');
                        });
                    }

                    if (arrow === 'next') {
                        slideNow++;
                        translateWidth = -(translateNextOld + translateNext);
                        slideDeleteActive();
                        if (translateWidth < widthEnd) {
                            Array.from(slideArr).slice(-slideIndex.length).forEach(function(val, key) {
                                val.classList.add('active');
                            })

                            translateWidth = widthEnd;
                            slideIndex = [];

                            slideArr.forEach(function(val, key) {
                                if (val.classList.contains('active')) {
                                    slideIndex.push(key);
                                }
                            })
                        } else {
                            slideIndex.forEach(function(val, key) {
                                val = val + slideVal;
                                slideIndex[key] = val;
                                if (slideArr[val]) {
                                    slideArr[val].classList.add('active');
                                }
                            })
                        }

                        translateNextOld = translateNextOld + translateNext;
                        translatePrevOld = translateWidth;
                    } else {
                        slideNow--;
                        slideDeleteActive();

                        if (slideNow > 0) {
                            slideIndex.forEach(function(val, key) {
                                val = val - slideVal;
                                slideIndex[key] = val;
                                if (slideArr[val]) {
                                    slideArr[val].classList.add('active');
                                }
                            })
                            translateWidth = translatePrevOld + slideArrActive[slideArrActive.length - 1].getBoundingClientRect().right - slideArrActive[slideArrActive.length - slideVal].getBoundingClientRect().right;
                            if (slideArr[0].classList.contains('active')) {
                                translateWidth = 0;
                            }
                        } else {
                            translateWidth = 0;
                            slideIndex.forEach(function(val, key) {
                                val = key;
                                slideIndex[key] = val;
                                if (slideArr[val]) {
                                    slideArr[val].classList.add('active');
                                }
                            })
                        }
                        translatePrevOld = translateWidth;
                    }

                    slideList.style.cssText = `
                        transform: translate(${translateWidth}px, 0);
                        -webkit-transform: translate(${translateWidth}px, 0);
                        -ms-transform: translate(${translateWidth}px, 0);
                    `;

                    if (btnYes === true) {
                        btnActive();
                    }
                }
            } else {
                document.querySelector(prevBtn).classList.add('fadeOut');
                document.querySelector(nextBtn).classList.add('fadeOut');
                document.querySelector(prevBtn).classList.remove('fedeIn');
                document.querySelector(nextBtn).classList.remove('fedeIn');
                slideList.style.cssText = `
                    transform: translate(0px, 0);
                    -webkit-transform: translate(0px, 0);
                    -ms-transform: translate(0px, 0);
                `;
            }
        }
    }

    function textareaHeight() {
        let textareaAll = document.querySelectorAll('.ipr-competencies__textarea');
        textareaAll.forEach(function(elem) {
            if (elem.textContent !== '') {
                elem.style.height = (elem.scrollHeight + 10) + 'px';
            }
        })
    }

    function promt() {
        if (document.querySelector('[compid]')) {
            document.querySelectorAll('[compid]').forEach(function(elem) {
                elem.addEventListener('click', function() {
                    let left = this.previousElementSibling.offsetWidth - 8;
                    this.nextElementSibling.classList.toggle('fadeOut');
                    this.nextElementSibling.classList.toggle('fadeIn');
                    this.nextElementSibling.style.left = `${left}px`;
                })


                document.addEventListener('click', function(e) {
                    if (!e.composedPath().includes(elem) && !e.composedPath().includes(elem.nextElementSibling)) {
                        if (elem.nextElementSibling.classList.contains('fadeIn')) {
                            elem.nextElementSibling.classList.remove('fadeIn');
                            elem.nextElementSibling.classList.add('fadeOut');
                        }
                    }
                })
            })
        }
    }


    function blockOpened() {
        let items = document.querySelectorAll('.ipr-competencies__block');

        window.addEventListener('scroll', function() {
            function scrolling() {
                for (let i = 0; i < items.length; i++) {
                    let box = items[i].getBoundingClientRect(),
                        pageY = window.pageYOffset,
                        targetPosition = {
                            top: box.top,
                            right: pageY + box.right,
                            bottom: pageY + box.bottom,
                            left: pageY + box.left
                        },
                        winPosition = {
                            top: pageY,
                            bottom: pageY + document.documentElement.clientHeight
                        };

                    if (document.querySelector('.ipr-content__header').classList.contains('fixed')) {
                        winPosition.top = document.querySelector('.ipr-content__header').offsetHeight + document.querySelector('.ipr-filter').offsetHeight;
                    }

                    if ((winPosition.top - 20) <= targetPosition.top &&  targetPosition.top <= (winPosition.top + 20)) {
                        let compId = items[i].parentNode.getAttribute('data-comp-id'),
                            slideOpen = document.querySelector(`[data-comp="${compId}"]`),
                            slidePosition = {
                                right: slideOpen.getBoundingClientRect().right,
                                left: slideOpen.getBoundingClientRect().left
                            },
                            btnPrev = document.querySelector('.ipr-slider__prev'),
                            btnNext = document.querySelector('.ipr-slider__next'),
                            btnPosition = {
                                right: btnPrev.getBoundingClientRect().right,
                                left: btnNext.getBoundingClientRect().left
                            };

                        if (!slideOpen.classList.contains('opened')) {
                            document.querySelector('.ipr-slider__item.opened').classList.remove('opened');
                            slideOpen.classList.add('opened');

                            if (winPosition.pageY == 0 || winPosition.pageY <= 30) {
                                btnPrev.click();
                            }

                            if (slidePosition.right >= btnPosition.left) {
                                btnNext.click();
                            }

                            if (slidePosition.left <= btnPosition.right) {
                                btnPrev.click();
                            }

                            break;
                        }

                        break;
                    }
                }
            }

            setTimeout(scrolling, 80);
        })
    }

    function initCountFilterIndicators() {
        let countNotMarked = document.querySelectorAll('[data-not-marked]').length
        let filterIndicatorNotMarked = document.querySelector('.ipr-filter__num-not')
        filterIndicatorNotMarked.innerHTML = countNotMarked

        let countOverdue = document.querySelectorAll('[data-overdue]').length
        let filterIndicatorOverdue = document.querySelector('.ipr-filter__num-overdue')
        if (countOverdue > 0) {
            filterIndicatorOverdue.classList.add('unchecked')
        }
        filterIndicatorOverdue.innerHTML = countOverdue

        let countWithoutDateTo = document.querySelectorAll('[data-without-date-to]').length
        let filterIndicatorWithoutDateTo = document.querySelector('.ipr-filter__num-undated')
        if (countWithoutDateTo > 0) {
            filterIndicatorWithoutDateTo.classList.add('unchecked')
        }
        filterIndicatorWithoutDateTo.innerHTML = countWithoutDateTo

        let countOnWeek = document.querySelectorAll('[data-on-week]').length
        let filterIndicatorOnWeek = document.querySelector('.ipr-filter__num-week')
        if (countOnWeek > 0) {
            filterIndicatorOnWeek.classList.add('success')
        }
        filterIndicatorOnWeek.innerHTML = countOnWeek

        let countNextFourWeeks = document.querySelectorAll('[data-next-four-weeks]').length
        let filterIndicatorNextFourWeeks = document.querySelector('.ipr-filter__num-month')
        if (countNextFourWeeks > 0) {
            filterIndicatorNextFourWeeks.classList.add('success')
        }
        filterIndicatorNextFourWeeks.innerHTML = countNextFourWeeks
    }

    initCountFilterIndicators();

    tabs();
    slider([['slideBox', '.ipr-slider'], ['slideList', '.ipr-slider__list'], ['slide', '.ipr-slider__item'], ['prevBtn', '.ipr-slider__prev'], ['nextBtn', '.ipr-slider__next'], ['hiddenBtn', true]]);
    fixed();
    textareaHeight();
    promt();
    blockOpened();

    window.addEventListener('resize', function() {
        if (document.querySelector('.ipr-slider').offsetWidth < document.querySelector('.ipr-slider__list').offsetWidth) {
            slider([['slideBox', '.ipr-slider'], ['slideList', '.ipr-slider__list'], ['slide', '.ipr-slider__item'], ['prevBtn', '.ipr-slider__prev'], ['nextBtn', '.ipr-slider__next'], ['hiddenBtn', true]]);
        }

        BX.IPR.compMaxHeight();
    })

    window.addEventListener('scroll', function() {
        fixed();
    })
})


BX.namespace("BX.IPR");
BX.IPR = (function () {
    var firstButtonInModalWindow = null;
    var windowsWithoutManager = {};

    BX.addCustomEvent("tasksTaskEvent", BX.delegate(function(event, data){
        if (event === 'ADD') {
            let taskData = data.taskUgly;
            let deadLine = '';

            if (taskData.dateDeadline !== null) {
                deadLine = taskData.dateDeadline.toLocaleString("ru-RU").replace(',','').replace(':00', '');
            }

            let compTasksButton = BX.SidePanel.Instance.getTopSlider().options.comp_task_node;
            let programCompetenceId = compTasksButton.dataset.element;
            let compTasksNode = BX('comp-'+programCompetenceId+'-tasks-block');

            compTasksNode.insertAdjacentHTML(
                'beforeend',
                `
                                            <div class="ipr-action-element-area comp-task" id="comp-${programCompetenceId}-task-new-${taskData.id}" data-origin-task-id="${taskData.id}">
                                                <div class="ipr-action-element">
                                                    <div class="ipr-action-element-title">
                                                        <span class="ipr-icon-mini ipr-icon-min-del task-remove" data-task_del_comp="${programCompetenceId}" data-task_del="new-${taskData.id}"></span>
                                                        <span class="ipr-action-element-title-name">${BX.message('TASK')}:&nbsp;&nbsp;</span>
                                                        <a target="_blank" href="/company/personal/user/${taskData.directorId}/tasks/task/view/${taskData.id}/">${taskData.name}</a>
                                                        <input type="hidden" class="comp-${programCompetenceId}-tasks-selected" name="comp[${programCompetenceId}][tasks][selected][n0][]" value="${taskData.id}">
                                                    </div>
                                                    <div class="ipr-action-element-check ipr-action-element-check-task ipr-action-no-date">
                                                        <div class="ipr-action-element-check-date">
                                                            <span style="vertical-align: text-top;" class="ipr-icon-mini icon-mini-date-check"></span>
                                                            <p class="ipr-action-element-check-text" title="${BX.message('DEADLINE')}">${BX.message('DEADLINE_CUT')}:&nbsp;<br><span class="action-label-date view">
                                                                ${deadLine}
                                                            </span></p>
                                                        </div>
                                                        <div class="ipr-action-element-check-completed">
                                                            <span class="action-status-detailed">${BX.message('TASK_NOT_CLOSED')}</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="ipr-action-element-note">
                                                    <span class="icon-note-line"></span>
                                                    <textarea style="display: none; placeholder="${BX.message('NOTATION')}" class="textarea-note form-control" rows="2" name="comp[${programCompetenceId}][tasks][COMMENT][n0][]"></textarea>
                                                    <a class="add-note">${BX.message('ADD_NOTE')}</a>
                                                    <a class="edit-note" style="display: none;">${BX.message('EDIT_NOTE')}</a>
                                                    <button style="display: none; margin-top: 10px;" type="button" class="save-note ui-btn ui-btn-primary">${BX.message('SAVE_NOTE')}</button>
                                                </div>
                                            </div>
                                        </div>
                                        `
            )

            BX.IPR.compMaxHeight();
        }

    }, this));

    return {
        currentUserId: 0,
        compMaxHeight: function() {
            document.querySelectorAll('.ipr-competencies__item.opened .ipr-competencies__wrap').forEach(function(elem) {
                elem.style.maxHeight = `${elem.scrollHeight}px`;
            })
        },
        modalWindow: function (params) {
            params = params || {};
            params.title = params.title || false;
            params.bindElement = params.bindElement || null;
            params.overlay = typeof params.overlay === "undefined" ? true : params.overlay;
            params.autoHide = params.autoHide || false;
            params.closeIcon = typeof params.closeIcon === "undefined" ? {
                right: "20px",
                top: "10px"
            } : params.closeIcon;
            params.modalId = params.modalId || 'lists_modal_window_' + (Math.random() * (200000 - 100) + 100);
            params.withoutContentWrap = typeof params.withoutContentWrap === "undefined" ?
                false : params.withoutContentWrap;
            params.contentClassName = params.contentClassName || '';
            params.contentStyle = params.contentStyle || {};
            params.content = params.content || [];
            params.buttons = params.buttons || false;
            params.events = params.events || {};
            params.draggable = params.draggable || false;
            params.withoutWindowManager = !!params.withoutWindowManager || false;

            params.events.onBeforeShow = function(e) {
                if (params.overlay) {
                    document.body.style.overflow = 'hidden';
                    e.target.resizeOverlay();
                }
            };
            params.events.onClose = function(e) {
                if (params.overlay) {
                    document.body.style.overflow = '';
                    e.target.resizeOverlay();
                }
            };
            params.events.onFirstShow = function(e) {
                var popup = e.target;
                if (params.zIndex) {
                    popup.popupContainer.style.zIndex = params.zIndex;
                    popup.overlay.element.style.zIndex = params.zIndex - 5;
                }
            };

            var contentDialogChildren = [];
            if (params.withoutContentWrap) {
                contentDialogChildren = contentDialogChildren.concat(params.content);
            } else {
                contentDialogChildren.push(BX.create('div', {
                    props: {
                        className: 'bx-lists-popup-content ' + params.contentClassName
                    },
                    style: params.contentStyle,
                    children: params.content
                }));
            }
            var buttons = [];
            if (params.buttons) {
                for (var i in params.buttons) {
                    if (!params.buttons.hasOwnProperty(i)) {
                        continue;
                    }
                    if (i > 0) {
                        buttons.push(BX.create('SPAN', {html: '&nbsp;'}));
                    }
                    buttons.push(params.buttons[i]);
                }

                contentDialogChildren.push(BX.create('div', {
                    props: {
                        className: 'bx-lists-popup-buttons'
                    },
                    children: buttons
                }));
            }

            var contentDialog = BX.create('div', {
                props: {
                    className: 'bx-lists-popup-container'
                },
                children: contentDialogChildren
            });

            params.events.onPopupShow = BX.delegate(function () {
                if (buttons.length) {
                    firstButtonInModalWindow = buttons[0];
                    BX.bind(document, 'keydown', BX.proxy(this._keyPress, this));
                }

                if (params.events.onPopupShow)
                    BX.delegate(params.events.onPopupShow, BX.proxy_context);
            }, this);
            var closePopup = params.events.onPopupClose;
            params.events.onPopupClose = BX.delegate(function () {

                firstButtonInModalWindow = null;
                try {
                    BX.unbind(document, 'keydown', BX.proxy(this._keypress, this));
                } catch (e) {
                }

                if (closePopup) {
                    BX.delegate(closePopup, BX.proxy_context)();
                }

                if (params.withoutWindowManager) {
                    delete windowsWithoutManager[params.modalId];
                }

                BX.proxy_context.destroy();
            }, this);

            var modalWindow;
            if (params.withoutWindowManager) {
                if (!!windowsWithoutManager[params.modalId]) {
                    return windowsWithoutManager[params.modalId]
                }
                modalWindow = new BX.PopupWindow(params.modalId, params.bindElement, {
                    titleBar: params.title,
                    draggable: params.draggable,
                    content: contentDialog,
                    closeByEsc: true,
                    closeIcon: params.closeIcon,
                    autoHide: params.autoHide,
                    overlay: params.overlay,
                    events: params.events,
                    buttons: [],
                    zIndex: isNaN(params["zIndex"]) ? 0 : params.zIndex
                });
                windowsWithoutManager[params.modalId] = modalWindow;
            } else {
                modalWindow = BX.PopupWindowManager.create(params.modalId, params.bindElement, {
                    titleBar: params.title,
                    draggable: params.draggable,
                    content: contentDialog,
                    closeByEsc: true,
                    closeIcon: params.closeIcon,
                    autoHide: params.autoHide,
                    overlay: params.overlay,
                    events: params.events,
                    buttons: [],
                    zIndex: isNaN(params["zIndex"]) ? 0 : params.zIndex
                });

            }

            modalWindow.show();

            return modalWindow;
        },
        comp_remove: function (id) {
            BX.IPR.modalWindow({
                modalId: 'ipr-comp-remove-window',
                title: BX.message('IPR_DELETE_POPUP_TITLE'),
                contentClassName: '',
                zIndex: 2000,
                contentStyle: {
                    width: '400px',
                    padding: '20px 20px 20px 20px'
                },
                events: {
                    onPopupClose : function() {
                        this.destroy();
                    },
                    onAfterPopupShow: function (popup) {
                        var title = BX.findChild(popup.contentContainer, {className: 'bx-lists-popup-title'}, true);
                        if (title) {
                            title.style.cursor = 'move';
                            BX.bind(title, 'mousedown', BX.proxy(popup._startDrag, popup));
                        }
                    }
                },
                content: BX.message('IPR_COMP_ELEMENT_DELETE_WARNING'),
                buttons: [
                    BX.create('span', {
                        text: BX.message("IPR_DELETE_POPUP_ACCEPT_BUTTON"),
                        props: {
                            className: 'webform-small-button webform-small-button-accept'
                        },
                        events: {
                            click: BX.delegate(function () {
                                var cur_comp_count = $("#compcount").val();
                                cur_comp_count = cur_comp_count - 1;

                                $("#compcount").val(cur_comp_count);

                                $("#ipr_edit_form").append('<input type="hidden" name="COMP_DEL[]" id="ipr_comp_del-' + id + '" value="' + id + '">');
                                $("#ipr-comp-" + id).find('.task-options').slideUp("fast");
                                $("#ipr-comp-" + id).addClass("removed");
                                $("#ipr-comp-" + id).find(".comp-remove").removeClass("task-table-remove").hide();
                                $("#ipr-comp-" + id).find(".task-additional-alt-promo").append('<a href="#" class="undo" data-comp="' + id + '">' + BX.message("IPR_UNDO") + '</a>');
                                BX.PopupWindowManager.getCurrentPopup().close();
                            }, this)
                        }
                    }),
                    BX.create('span', {
                        text: BX.message("IPR_DELETE_POPUP_CANCEL_BUTTON"),
                        props: {
                            className: 'popup-window-button popup-window-button-link popup-window-button-link-cancel'
                        },
                        events: {
                            click: BX.delegate(function () {
                                BX.PopupWindowManager.getCurrentPopup().close();
                            }, this)
                        }
                    })
                ]
            });
        },
        event_remove: function (id) {
            BX.IPR.modalWindow({
                modalId: 'ipr-event-remove-window',
                title: BX.message('IPR_EVENT_DELETE_POPUP_TITLE'),
                contentClassName: '',
                zIndex: 2000,
                contentStyle: {
                    width: '465px'
                },
                events: {
                    onPopupClose: function () {
                        this.destroy();
                    },
                    onAfterPopupShow: function (popup) {
                        var title = BX.findChild(popup.contentContainer, {className: 'bx-lists-popup-title'}, true);
                        if (title) {
                            title.style.cursor = 'move';
                            BX.bind(title, 'mousedown', BX.proxy(popup._startDrag, popup));
                        }
                    }
                },
                content: BX.message('IPR_EVENT_ELEMENT_DELETE_WARNING'),
                buttons: [
                    BX.create('span', {
                        text: BX.message("IPR_DELETE_POPUP_ACCEPT_BUTTON"),
                        props: {
                            className: 'webform-small-button webform-small-button-accept'
                        },
                        events: {
                            click: BX.delegate(function () {
                                $("#ipr_edit_form").append('<input type="hidden" name="ACTIONDEL[]" id="ipr_event_del-' + id + '" value="' + id + '">');
                                $("#" + id + "-container").slideToggle("fast").delay('500').remove();
                                BX.PopupWindowManager.getCurrentPopup().close();
                            }, this)
                        }
                    }),
                    BX.create('span', {
                        text: BX.message("IPR_DELETE_POPUP_CANCEL_BUTTON"),
                        props: {
                            className: 'popup-window-button popup-window-button-link popup-window-button-link-cancel'
                        },
                        events: {
                            click: BX.delegate(function () {
                                BX.PopupWindowManager.getCurrentPopup().close();
                            }, this)
                        }
                    })
                ]
            });
        },
        expert_remove: function (id, comp_id) {
            BX.IPR.modalWindow({
                modalId: 'ipr-expert-remove-window',
                title: BX.message('IPR_EXPERT_DELETE_POPUP_TITLE'),
                contentClassName: '',
                zIndex: 2000,
                contentStyle: {
                    width: '465px'
                },
                events: {
                    onPopupClose: function () {
                        this.destroy();
                    },
                    onAfterPopupShow: function (popup) {
                        var title = BX.findChild(popup.contentContainer, {className: 'bx-lists-popup-title'}, true);
                        if (title) {
                            title.style.cursor = 'move';
                            BX.bind(title, 'mousedown', BX.proxy(popup._startDrag, popup));
                        }
                    }
                },
                content: BX.message('IPR_EXPERT_ELEMENT_DELETE_WARNING'),
                buttons: [
                    BX.create('span', {
                        text: BX.message("IPR_DELETE_POPUP_ACCEPT_BUTTON"),
                        props: {
                            className: 'webform-small-button webform-small-button-accept'
                        },
                        events: {
                            click: BX.delegate(function () {
                                $("#ipr_edit_form").append('<input type="hidden"name="ACTIONDEL[]" id="ipr_expert_del-' + id + '" value="' + id + '">');
                                $("#comp-" + comp_id + "-expert-" + id).slideToggle("fast").delay('500').remove();
                                BX.PopupWindowManager.getCurrentPopup().close();
                            }, this)
                        }
                    }),
                    BX.create('span', {
                        text: BX.message("IPR_DELETE_POPUP_CANCEL_BUTTON"),
                        props: {
                            className: 'popup-window-button popup-window-button-link popup-window-button-link-cancel'
                        },
                        events: {
                            click: BX.delegate(function () {
                                BX.PopupWindowManager.getCurrentPopup().close();
                            }, this)
                        }
                    })
                ]
            });
        },
        book_remove: function (id, comp_id) {
            BX.IPR.modalWindow({
                modalId: 'ipr-expert-remove-window',
                title: BX.message('IPR_BOOK_DELETE_POPUP_TITLE'),
                contentClassName: '',
                zIndex: 2000,
                contentStyle: {
                    width: '465px'
                },
                events: {
                    onPopupClose: function () {
                        this.destroy();
                    },
                    onAfterPopupShow: function (popup) {
                        var title = BX.findChild(popup.contentContainer, {className: 'bx-lists-popup-title'}, true);
                        if (title) {
                            title.style.cursor = 'move';
                            BX.bind(title, 'mousedown', BX.proxy(popup._startDrag, popup));
                        }
                    }
                },
                content: BX.message('IPR_BOOK_ELEMENT_DELETE_WARNING'),
                buttons: [
                    BX.create('span', {
                        text: BX.message("IPR_DELETE_POPUP_ACCEPT_BUTTON"),
                        props: {
                            className: 'webform-small-button webform-small-button-accept'
                        },
                        events: {
                            click: BX.delegate(function () {
                                $("#ipr_edit_form").append('<input type="hidden" name="ACTIONDEL[]" id="ipr_expert_del-' + id + '" value="' + id + '">');
                                $("#comp-" + comp_id + "-book-" + id).slideToggle("fast").delay('500').remove();
                                BX.PopupWindowManager.getCurrentPopup().close();
                            }, this)
                        }
                    }),
                    BX.create('span', {
                        text: BX.message("IPR_DELETE_POPUP_CANCEL_BUTTON"),
                        props: {
                            className: 'popup-window-button popup-window-button-link popup-window-button-link-cancel'
                        },
                        events: {
                            click: BX.delegate(function () {
                                BX.PopupWindowManager.getCurrentPopup().close();
                            }, this)
                        }
                    })
                ]
            });
        },
        course_remove: function (id, comp_id, courseNode) {
            BX.IPR.modalWindow({
                modalId: 'ipr-expert-remove-window',
                title: BX.message('IPR_COURSE_DELETE_POPUP_TITLE'),
                contentClassName: '',
                zIndex: 2000,
                contentStyle: {
                    width: '465px'
                },
                events: {
                    onPopupClose: function () {
                        this.destroy();
                    },
                    onAfterPopupShow: function (popup) {
                        var title = BX.findChild(popup.contentContainer, {className: 'bx-lists-popup-title'}, true);
                        if (title) {
                            title.style.cursor = 'move';
                            BX.bind(title, 'mousedown', BX.proxy(popup._startDrag, popup));
                        }
                    }
                },
                content: BX.message('IPR_COURSE_ELEMENT_DELETE_WARNING'),
                buttons: [
                    BX.create('span', {
                        text: BX.message("IPR_DELETE_POPUP_ACCEPT_BUTTON"),
                        props: {
                            className: 'webform-small-button webform-small-button-accept'
                        },
                        events: {
                            click: BX.delegate(function () {
                                BX('ipr_edit_form').insertAdjacentHTML('beforeend', '<input type="hidden" name="ACTIONDEL[]" id="ipr_course_del-' + id + '" value="' + id + '">')
                                BX("comp-" + comp_id + "-course-" + id).remove()
                                BX.PopupWindowManager.getCurrentPopup().close();
                            }, this)
                        }
                    }),
                    BX.create('span', {
                        text: BX.message("IPR_DELETE_POPUP_CANCEL_BUTTON"),
                        props: {
                            className: 'popup-window-button popup-window-button-link popup-window-button-link-cancel'
                        },
                        events: {
                            click: BX.delegate(function () {
                                BX.PopupWindowManager.getCurrentPopup().close();
                            }, this)
                        }
                    })
                ]
            });
        },
        rmaction_remove: function (id, comp_id) {
            BX.IPR.modalWindow({
                modalId: 'ipr-expert-remove-window',
                title: BX.message('IPR_RMACTION_DELETE_POPUP_TITLE'),
                contentClassName: '',
                zIndex: 2000,
                contentStyle: {
                    width: '400px',
                    padding: '20px 20px 20px 20px'
                },
                events: {
                    onPopupClose: function () {
                        this.destroy();
                    },
                    onAfterPopupShow: function (popup) {
                        var title = BX.findChild(popup.contentContainer, {className: 'bx-lists-popup-title'}, true);
                        if (title) {
                            title.style.cursor = 'move';
                            BX.bind(title, 'mousedown', BX.proxy(popup._startDrag, popup));
                        }
                    }
                },
                content: BX.message('IPR_RMACTION_ELEMENT_DELETE_WARNING'),
                buttons: [
                    BX.create('span', {
                        text: BX.message("IPR_DELETE_POPUP_ACCEPT_BUTTON"),
                        props: {
                            className: 'webform-small-button webform-small-button-accept'
                        },
                        events: {
                            click: BX.delegate(function () {
                                $("#ipr_edit_form").append('<input type="hidden" name="ACTIONDEL[]" id="ipr_rmaction_del-' + id + '" value="' + id + '">');
                                $("#comp-" + comp_id + "-rmaction-" + id).slideToggle("fast").delay('500').remove();
                                BX.PopupWindowManager.getCurrentPopup().close();
                            }, this)
                        }
                    }),
                    BX.create('span', {
                        text: BX.message("IPR_DELETE_POPUP_CANCEL_BUTTON"),
                        props: {
                            className: 'popup-window-button popup-window-button-link popup-window-button-link-cancel'
                        },
                        events: {
                            click: BX.delegate(function () {
                                BX.PopupWindowManager.getCurrentPopup().close();
                            }, this)
                        }
                    })
                ]
            });
        },
        showNewActions: function (ipr) {
            var newActions = new BX.PopupWindow('new_actions', BX('new-actions-link-' + ipr), {
                autoHide: true,
                offsetTop: 1,
                offsetLeft: 0,
                lightShadow: true,
                closeIcon: false,
                closeByEsc: true,
                angle: {"position": "top", "offset": 0},
            });
            newActions.setContent(BX('new-actions-content-' + ipr));
            newActions.show();
        },
        showCompetence: function (compId) {

            let compElement = document.querySelector("[data-comp-id=" + `'${compId}'` + "]");

            if (!BX.hasClass(compElement, 'opened')) {
                BX.addClass(compElement, 'opened');
                $(compElement).parent('.task-additional-block').find('.task-options').slideToggle("fast");
            }

            let heightTextareaNote = BX.findChild(document, {
                    "tag": "textarea",
                    "class": "textarea-note"
                },
                true,
                true
            );
            heightTextareaNote.forEach(function(item, i, arr) {
                item.style.height = item.scrollHeight + 'px';
            });


            compElement.scrollIntoView();

            if ($(compElement).data("comp-id") !== undefined) {
                var comps = $('.comp-block .comp-title');

                var textShow = BX.message('IPR_ALL_SHOW');
                var textHide = BX.message('IPR_ALL_HIDE');

                var showFlag = false;

                for (var i = 0; i < comps.length; i++) {
                    if (!$(comps[i]).hasClass('opened')) {
                        showFlag = true;
                        break;
                    }
                }

                if (showFlag) {
                    $('.show-hide-link').text(textShow);
                } else {
                    $('.show-hide-link').text(textHide);
                }
            }
        },
        selectManager: function (button, currentUser) {
            const dialog = new BX.UI.EntitySelector.Dialog({
                targetNode: button,
                enableSearch: true,
                context: 'ithive.ipr',
                multiple: false,
                entities: [
                    {
                        id: 'user', // пїЅпїЅпїЅпїЅпїЅпїЅпїЅпїЅпїЅпїЅпїЅпїЅ
                    },
                    {
                        id: 'department', // пїЅпїЅпїЅпїЅпїЅпїЅпїЅпїЅпїЅ пїЅпїЅпїЅпїЅпїЅпїЅпїЅпїЅ: пїЅпїЅпїЅпїЅпїЅ пїЅпїЅпїЅпїЅпїЅпїЅ пїЅпїЅпїЅпїЅпїЅпїЅпїЅпїЅпїЅпїЅпїЅпїЅпїЅ
                    },
                ],
                events: {
                    'Item:onSelect': (event) => {
                        let inputManager = BX('selector-manager');
                        if (currentUser == event['data']['item']['id']) {
                            alert(BX.message('SELECTED_NOT_CORRECT_MANAGER'));
                        } else {
                            inputManager.value = event['data']['item']['id'];

                            let nodeNameManager = BX('label-selector-manager');
                            nodeNameManager.innerHTML = event['data']['item']['title']
                            nodeNameManager.setAttribute('href', '/company/personal/user/' + event['data']['item']['id'] + '/')
                        }
                    }
                }
            });
            dialog.show();
        },

        selectObservers: function () {
            let selectedObservers = []
            if (BX('selector-observers').getAttribute('value') !== ''){
                selectedObservers = JSON.parse(BX('selector-observers').getAttribute('value'));
            }
            let ajaxUrl = BX.message("IPR_AJAX_URL");
            console.log(ajaxUrl);
            const dialog = new BX.UI.EntitySelector.Dialog({
                id:'observers',
                targetNode: BX('button-select-observers'),
                enableSearch: true,
                preselectedItems: selectedObservers,
                context: 'ithive.ipr',
                multiple: true,
                entities: [
                    {
                        id: 'user',
                        options: {
                            inviteEmployeeLink: false
                        }
                    },
                    {
                        id: 'department',
                        options: {
                            inviteEmployeeLink: false
                        }
                    },
                ],
                footer: null,
                events: {
                    'Item:onSelect': () => {
                        let items = dialog.getSelectedItems();
                        let observersId = [];
                        items.forEach(function (item) {
                            observersId.push(item['id']);
                        })
                        let post = {
                            observersId: observersId,
                            action: 'selectObserver',
                            programId: BX.IPR.programId
                        }

                        BX.ajax({
                            url: ajaxUrl,
                            method: 'POST',
                            data: post,
                            async: true,
                        })
                        this.rewriteObserversLabel(dialog);
                    },
                    'Item:onDeselect': () => {
                        let items = dialog.getSelectedItems();
                        let observersId = [];
                        items.forEach(function (item) {
                            observersId.push(item['id']);
                        })
                        let post = {
                            observersId: observersId,
                            action: 'selectObserver',
                            programId: BX.IPR.programId
                        }

                        BX.ajax({
                            url: ajaxUrl,
                            method: 'POST',
                            data: post,
                            async: true,
                        })
                        this.rewriteObserversLabel(dialog);
                    }
                }
            })
            if (BX('button-select-observers')){
                BX('button-select-observers').addEventListener('click', function () {
                    dialog.show();
                });
            }
        },

        renderPreselectedObservers: function (observers) {
            observers.forEach(function (observer){
                let label = document.querySelector("a[observerid='" + observer['ID'] + "']");
                if (observer['ID'] && !label) {
                    let dialog = BX.UI.EntitySelector.Dialog.getById('observers');
                    let nodeNameObservers = BX('label-selector-observers');
                    let element = document.createElement('a');
                    element.setAttribute('class', 'observer-employee');
                    element.setAttribute('observerid', observer['ID']);
                    element.innerHTML = '<a href="/company/personal/user/' + observer['ID'] + '/">' + observer['NAME'] + ' ' + observer['LAST_NAME'] + ' ' + '</a><div class="delete-icon" id="delete-observer-icon-' + observer['ID'] + '"></div>' + '<br>';
                    nodeNameObservers.appendChild(element);
                    BX.IPR.deleteOnClick(observer['ID'], dialog)
                } else if (label) {
                    label.remove();
                }
            })
            if (!BX('button-select-observers')){
                document.querySelectorAll('.delete-icon').forEach(icon => icon.remove());
            }
        },

        rewriteObserversLabel: function (dialog) {
            let tags = dialog.tagSelector.getTags();
            BX('label-selector-observers').innerHTML = '';
            tags.forEach(function (tag) {
                let label = document.querySelector("a[observerid='" + tag['id'] + "']");
                if (tag['title'] && !label) {
                    let nodeNameObservers = BX('label-selector-observers');
                    let element = document.createElement('a');
                    element.setAttribute('class', 'observer-employee');
                    element.setAttribute('observerid', tag['id']);
                    element.innerHTML = '<a href="/company/personal/user/' + tag['id'] + '/">' + tag['title'] + ' ' + '</a><div class="delete-icon" id="delete-observer-icon-' + tag['id'] + '"></div>' + '<br>';
                    nodeNameObservers.appendChild(element);
                    BX.IPR.deleteOnClick(tag['id'], dialog);
                } else if (label) {
                    label.remove();
                }
            })
        },

        deleteOnClick: function (observerId, dialog) {
            BX('delete-observer-icon-' + observerId).addEventListener('click', function () {
                let item = {
                    id: observerId,
                    entityId: 'user',
                };
                dialog.getItem(item).deselect();
            })
        },

        chooseDate: function (inputNode) {
            let labelTextEl = inputNode.parentNode.querySelector('div')
            labelTextEl.innerHTML = inputNode.value.substring(0, 16)
        },

        init: function (curUserId, programId) {
            BX.IPR.currentUserId = curUserId
            BX.IPR.programId = programId
            BX.IPR.initFilterBtnEventHandler()
            BX.IPR.checkLocalFilterState()
            BX.IPR.initEventHandlers()

            var children = BX.findChildren(document.body, {className: 'textarea-note'}, true, true);
            Array.apply(null, children).forEach(function(node) {
                this.autosize(node);
            }.bind(this));
        },

        autosize: function (node) {
            if (window.autosize) {
                window.autosize(node);
            }
        },

        initEventHandlers: function () {
            BX.bindDelegate(document.body, 'input', {tagName: 'textarea'}, function(e) {
                if (BX.hasClass(e.target.parentNode, 'ipr-action-element-note')) {
                    this.autosize(e.target);
                }
            });

            BX.addCustomEvent('onSaveNote', function(e) {
                this.autosize(e.data.target);
            }.bind(this));
            BX.addCustomEvent('onShowNote', function(e) {
                this.autosize(e.data.target);
            }.bind(this));

            if (BX('change-next-program-template')) {
                BX.bind(BX('change-next-program-template'), 'click', function () {
                    BX.SidePanel.Instance.open(
                        `/company/personal/user/${BX.IPR.currentUserId}/ipr/${BX.IPR.programId}/edit-next-template/`,
                        {
                            width: 800,
                            events: {
                                onClose: function(event) {
                                    const slider = event.getSlider();
                                    slider.destroy()
                                },

                                afterSaveNextDevelopmentTemplate: function(event) {
                                    const slider = event.getSlider();
                                    const data = slider.data.get('selectedNextDevelopmentTemplate')
                                    slider.destroy()
                                    BX('next-development-template-text').innerHTML = data.templateName
                                }
                            }
                        }
                    )
                })
            }

            if (BX('ipr-period')) {
                BX.bindDelegate(
                    document.body, 'change', {id: 'ipr-period'},
                    function () {
                        let programDateCreated = document.querySelector('#program_date_created')
                        let arrayDateCreated = programDateCreated.value.split('.')

                        if (this.options !== undefined) {
                            let selectedPeriod = Array.from(this.options)
                                .filter(option => option.selected)
                                .map(option => option.dataset.period)[0];

                            let finishDate = new Date(arrayDateCreated[2], arrayDateCreated[1] - 1, arrayDateCreated[0]);

                            if (selectedPeriod !== undefined) {
                                finishDate.setMonth(Number(finishDate.getMonth()) + Number(selectedPeriod));

                                let finishDateTextNode = document.querySelector('#finish_date')
                                finishDateTextNode.innerHTML = finishDate.toLocaleDateString()

                                let iprFinishDateNode = document.querySelector('#ipr_finish_date')
                                iprFinishDateNode.value = finishDate.toLocaleDateString()
                            }
                        }
                    })
            }

            //пїЅпїЅпїЅпїЅпїЅ пїЅпїЅпїЅпїЅпїЅпїЅпїЅпїЅпїЅпїЅпїЅ
            BX.bindDelegate(
                document.body, 'click', {className: 'add_comp'},
                () => {
                    const selectedCompetencies = []
                    let curIprEditUrl = new URL(window.location.href)
                    let competenciesList = BX('ipr-competencies__list').querySelectorAll('li.ipr-competencies__item')

                    competenciesList.forEach(competence => {
                        selectedCompetencies.push(competence.dataset.compId)
                    })

                    BX.SidePanel.Instance.open(
                        curIprEditUrl.pathname + 'add_competencies/',
                        {
                            data: {
                                selectedCompetencies: selectedCompetencies
                            },
                            width: 800,
                            events: {
                                onAddCompetencies: function (event) {
                                    BX.IPR.addCompetenciesToIpr(event.slider)
                                }
                            }
                        }
                    )
                }
            )

            // Choose event
            BX.bindDelegate(
                document.body, 'click', {className: 'choose-event'},
                (event) => {
                    let curIprEditUrl = new URL(window.location.href)
                    let usedEventsId = []
                    let programEventsNodeList = document.querySelectorAll('.ipr-action-element-area.comp-event')
                    programEventsNodeList.forEach(el => {
                        usedEventsId.push(el.dataset.originEventId)
                    })
                    BX.SidePanel.Instance.open(
                        curIprEditUrl.pathname + `add_action/events/${event.target.dataset.comp}/`,
                        {
                            data: {
                                programCompetenceId: event.target.dataset.element,
                            },
                            requestMethod: 'POST',
                            requestParams: {
                                usedResourcesId: usedEventsId,
                            },
                            width: 850,
                            events: {
                                onSelectEventDate: function (event) {
                                    const slider = event.getSlider()
                                    const sliderData = slider.getData().data
                                    let compEventsNode = BX('comp-' + sliderData.programCompetenceId + '-events')

                                    compEventsNode.insertAdjacentHTML(
                                        'beforeend',
                                        `
                                            <div class="ipr-action-element-area comp-event" data-origin-event-id="${sliderData.eventId}" id="new-${sliderData.eventId}-container">
                                                <div class="ipr-action-element">
                                                    <div class="ipr-action-element-title">
                                                        <span class="ipr-icon-mini ipr-icon-min-del event-remove" data-event_del="new-${sliderData.eventId}"></span>
                                                        <span class="ipr-action-element-title-name">${sliderData.eventName}</span>
                                                    </div>
                
                                                    <div class="ipr-action-element-check ipr-action-element-check-event ipr-action-no-date">
                                                        <div class="ipr-action-element-check-date">
                                                            <span style="vertical-align: text-top;" class="ipr-icon-mini icon-mini-date-check"></span>
                                                            <label class="action-label-date required editable event-find-date" data-event="${sliderData.eventId}" data-calevent="0" id="${sliderData.competenceId}-new-${sliderData.eventId}" >
                                                                ${sliderData.calEventDate}
                                                                <input type="hidden" id="${sliderData.competenceId}-new-${sliderData.eventId}-calID" value="${sliderData.calEventId}" name="comp[${sliderData.programCompetenceId}][event][n0][${sliderData.eventId}]">
                                                            </label>
                                                            <input type="hidden" class="comp-${sliderData.programCompetenceId}-events-selected" name="comp[${sliderData.programCompetenceId}][events][selected][n0][${sliderData.eventId}][EVENT_ID]" value="${sliderData.eventId}">
                                                        </div>
                                                        <div class="ipr-action-element-check-completed keep">
                                                             <label class="action-label">
                                                                <input action-date-to="" type="checkbox" class="action-done" data-id="${sliderData.eventId}" hidden>
                                                                <span></span>
                                                             </label>
                                                             <p class="action-status-detailed">${BX.message('COMPLETED')}</p>
                                                        </div>
                                                    </div>
                                                </div>
                
                                                <div class="ipr-action-element-note">
                                                    <span class="icon-note-line"></span>
                                                    <textarea style="display:none;" placeholder="${BX.message('NOTATION')}" class="textarea-note form-control" rows="2" name="comp[${sliderData.programCompetenceId}][events][selected][n0][${sliderData.eventId}][COMMENT]"></textarea>
                                                    <a class="add-note">${BX.message('ADD_NOTE')}</a>
                                                    <a class="edit-note" style="display: none;">${BX.message('EDIT_NOTE')}</a>
                                                    <button style="display: none; margin-top: 10px;" type="button" class="save-note ui-btn ui-btn-primary">${BX.message('SAVE_NOTE')}</button>
                                                </div>
                                            </div>
                                        `
                                    )

                                    BX.SidePanel.Instance.getOpenSliders().forEach(sl => {
                                        if (sl.url !== null && sl.url !== undefined) {
                                            if (sl.url.indexOf('/ipr/edit/') === -1) {
                                                sl.destroy();
                                            }
                                        }
                                    })
                                    BX.IPR.compMaxHeight();
                                }
                            }
                        }
                    )
                }
            )

            //Choose event date
            BX.bindDelegate(
                document.body,
                'click',
                {className: 'event-find-date' },
                (event) => {
                    let eventNode = event.target
                    let eventId = eventNode.dataset.event

                    BX.SidePanel.Instance.open(
                        BX.message("IPR_AJAX_URL"),
                        {
                            width: 850,
                            requestMethod: 'POST',
                            requestParams: {
                                action: 'event_dates',
                                event_id: eventId,
                                programId: BX.IPR.programId
                            },
                            data: {
                                editMode: true
                            },
                            events: {
                                onClose: function (event) {
                                    const slider = event.getSlider();
                                    slider.destroy()
                                },
                                onEditEventDate: dataEditDate => {
                                    const slider = dataEditDate.getSlider()
                                    const sliderData = slider.getData().data
                                    eventNode.firstChild.nodeValue = sliderData.calEventDate
                                    eventNode.querySelector('input').value = sliderData.calEventId
                                    slider.destroy()
                                }
                            }
                        }
                    )
                }
            )

            // propose event
            BX.bindDelegate(document.body, 'click', {className: 'propose-event'}, function() {
                BX.SidePanel.Instance.open(
                    BX.message("IPR_AJAX_URL"),
                    {
                        width: 850,
                        requestMethod: 'POST',
                        requestParams: {
                            action: 'propose_event',
                        },
                        events: {
                            onClose: function (event) {
                                const slider = event.getSlider();
                                slider.destroy()
                            }
                        }
                    }
                )
            })

            // Choosing consultant
            BX.bindDelegate(
                document.body, 'click', {className: 'addexpert'},
                (event) => {
                    let curIprEditUrl = new URL(window.location.href)
                    let usedConsultantsId = []
                    let programConsultantsNodeList = event.target.closest('.ipr-action-content')
                    programConsultantsNodeList.querySelectorAll('input.expert-selected').forEach(el => {
                        usedConsultantsId.push(el.value)
                    })

                    BX.SidePanel.Instance.open(
                        curIprEditUrl.pathname + `add_action/others/${event.target.dataset.comp}/`,
                        {
                            data: {
                                compId: event.target.dataset.comp,
                                programCompetenceId: event.target.dataset.element,
                            },
                            requestMethod: 'POST',
                            requestParams: {
                                usedResourcesId: usedConsultantsId,
                                competenceId: event.target.dataset.comp,
                            },
                            width: 850,
                            events: {
                                onClose: function (event) {
                                    const slider = event.getSlider();
                                    slider.destroy()
                                },
                                onAddConsultant: (event) => {
                                    const slider = event.getSlider()
                                    const sliderData = slider.getData().data
                                    let compConsultantsNode = BX('comp-' + sliderData.programCompetenceId + '-consult')

                                    compConsultantsNode.insertAdjacentHTML(
                                        'beforeend',
                                        `
                    <div class="ipr-action-element-area" id="comp-${sliderData.programCompetenceId}-expert-${sliderData.consultantId}">
                        <div class="ipr-action-element ipr-action-element-consult">
                            <div class="ipr-action-element-title">
                                <input type="hidden" class="expert-selected comp-${sliderData.programCompetenceId}-expert-selected" name="comp[${sliderData.programCompetenceId}][expert][selected][n0][] "value="${sliderData.consultantId}">
                                <span class="ipr-icon-mini ipr-icon-min-del expert-remove" data-consult_del_comp="${sliderData.programCompetenceId}" data-consult_del="${sliderData.consultantId}"></span>
                                <span class="ipr-action-element-title-name">${BX.message('CONSULT')}:</span>
                                <div class="expert-user">
                                    <div>
                                        <div class="expert-avatar" style="width: 30px; height: 30px;">
                                            ${sliderData.consultantAvatar}
                                        </div>
                                        <div class="ipr-action-element-title-name">
                                            ${sliderData.consultantName}
                                        </div>
                                    </div>
                                
                                    <div>
                                        <span style="vertical-align: text-top;" class="ipr-icon-mini icon-mini-expert-calendar"></span>
                                        <a target="_blank" href="/company/personal/user/${sliderData.consultantId}/calendar/">${BX.message('CALENDAR_EXPERT')}</a>
                                    </div>
                                </div>
                            </div>
                    
                            <div class="${BX.message('ADD_MEETING')}">
                                <div style="max-width: none;" class="ipr-action-element-check ipr-action-element-check-expert">
                                    <div class="ipr-action-element-check-date">
                                        <span style="vertical-align: text-top;" class="ipr-icon-mini icon-mini-date-check icon-event"></span>
                                        <label class="action-label-date">
                                            <a class="addmeeting" id="comp-${sliderData.programCompetenceId}-expert-${sliderData.consultantId}-meeting-selector" data-comp="${sliderData.compId}" data-element="${sliderData.programCompetenceId}" data-expert="${sliderData.consultantId}">
                                                ${BX.message('ADD_MEETING')}
                                            </a>
                                        </label>
                                    </div>
                                    <div class="ipr-action-element-check-completed keep">
                                        <label class="action-label">
                                            <input action-date-to="" style="vertical-align: text-top; margin-left: 20px;" type="checkbox" class="action-done" data-id="comp-${sliderData.programCompetenceId}-expert-${sliderData.consultantId}-meeting-selector">
                                            <span></span>
                                        </label>
                                        <p class="action-status-detailed">${BX.message('COMPLETED')}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="ipr-action-element-note">
                            <span class="icon-note-line"></span>
                            <textarea style="display:none;" placeholder="${BX.message('NOTATION')}" class="textarea-note form-control" rows="2" name="comp[${sliderData.programCompetenceId}][consult][COMMENT][n0][${sliderData.consultantId}]"></textarea>
                            <a class="add-note">${BX.message('ADD_NOTE')}</a>
                            <a class="edit-note" style="display: none;">${BX.message('EDIT_NOTE')}</a>
                            <button style="display: none; margin-top: 10px;" type="button" class="save-note ui-btn ui-btn-primary">${BX.message('SAVE_NOTE')}</button>
                        </div>
                    </div>
                    `
                                    )

                                    slider.destroy()
                                    BX.IPR.compMaxHeight();
                                }
                            }
                        }
                    )
                }
            )

            // Choosing books
            BX.bindDelegate(
                document.body, 'click', {className: 'addbook'},
                (event) => {
                    let curIprEditUrl = new URL(window.location.href)
                    let usedBooksId = []
                    let addBookBtnNode = event.target

                    let programBooksNodeList = document.querySelectorAll('.ipr-action-element-area.comp-book')
                    programBooksNodeList.forEach(el => {
                        usedBooksId.push(el.dataset.originBookId)
                    })
                    BX.SidePanel.Instance.open(
                        curIprEditUrl.pathname + `add_action/library/${addBookBtnNode.dataset.comp}/`,
                        {
                            data: {
                                compId: addBookBtnNode.dataset.comp,
                                programCompetenceId: addBookBtnNode.dataset.element,
                            },
                            requestMethod: 'POST',
                            requestParams: {
                                usedResourcesId: usedBooksId,
                                competenceId: event.target.dataset.comp,
                            },
                            width: 850,
                            events: {
                                onClose: function (event) {
                                    const slider = event.getSlider();
                                    slider.destroy()
                                },
                                onAddBooks: (eventSlider) => {
                                    const slider = eventSlider.getSlider()
                                    const sliderData = slider.getData().data
                                    let compBooksNode = BX('comp-' + sliderData.programCompetenceId + '-books-block')

                                    sliderData.selectedBooksData.forEach(book => {
                                        compBooksNode.insertAdjacentHTML(
                                            'beforeend',
                                            `
                                            <div class="ipr-action-element-area comp-book" id="comp-${sliderData.programCompetenceId}-book-new-${book.id}" data-origin-book-id="${book.id}">
                                                <div class="ipr-action-element">
                                                    <div class="ipr-action-element-title">
                                                        <span class="ipr-icon-mini ipr-icon-min-del book-remove" data-book_del_comp="${sliderData.programCompetenceId}" data-book_del="new-${book.id}"></span>
                                                        <span class="ipr-action-element-title-name">${BX.message('IPR_BOOK')}&nbsp;&nbsp;</span>
                                                        <a target="_blank" href="/library/${book.id}/">${book.name}</a>
                                                        <input type="hidden" class="comp-${sliderData.programCompetenceId}-books-selected" name="comp[${sliderData.programCompetenceId}][books][selected][n0][]" value="${book.id}">
                                                    </div>
                                                    <div class="ipr-action-element-check ipr-action-element-check-library ipr-action-no-date">
                                                        <div class="ipr-action-element-check-date">
                                                            <span style="vertical-align: text-top;" class="ipr-icon-mini icon-mini-date-check"></span>
                                                            <label class="action-label-date">
                                                                <div>${BX.message('CHOOSE_EVENT_DATE')}</div>
                                                                <input class="choose-date short-date" type="text" onclick="BX.calendar({node: this.parentElement, field: this, callback_after: date => {BX.IPR.chooseDate(this)}, bTime: false, bHideTime: false});" name="comp[${sliderData.programCompetenceId}][book][n0][${book.id}]" value="" hidden>
                                                            </label>
                                                        </div>
                                                        <div class="ipr-action-element-check-completed keep">
                                                            <label class="action-label">
                                                                <input action-date-to="" style="margin-left: 20px;" type="checkbox" class="action-done" data-id="1235">
                                                                <span></span>
                                                            </label>
                                                            <p class="action-status-detailed">${BX.message('COMPLETED')}</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="ipr-action-element-note">
                                                    <span class="icon-note-line"></span>
                                                    <textarea style="display: none; placeholder="${BX.message('NOTATION')}" class="textarea-note form-control" rows="2" name="comp[${sliderData.programCompetenceId}][books][COMMENT][n0][]"></textarea>
                                                    <a class="add-note">${BX.message('ADD_NOTE')}</a>
                                                    <a class="edit-note" style="display: none;">${BX.message('EDIT_NOTE')}</a>
                                                    <button style="display: none; margin-top: 10px;" type="button" class="save-note ui-btn ui-btn-primary">${BX.message('SAVE_NOTE')}</button>
                                                </div>
                                            </div>
                                            `
                                        )

                                        slider.destroy()
                                        BX.IPR.compMaxHeight();
                                    })
                                }
                            }
                        }
                    )
                }
            )

            // propose book
            BX.bindDelegate(document.body, 'click', {className: 'propose-book'}, function() {
                BX.SidePanel.Instance.open(
                    BX.message("IPR_AJAX_URL"),
                    {
                        width: 850,
                        requestMethod: 'POST',
                        requestParams: {
                            action: 'propose_book',
                        },
                        events: {
                            onClose: function (event) {
                                const slider = event.getSlider();
                                slider.destroy()
                            }
                        }
                    }
                )
            })

            // Choosing tasks
            BX.bindDelegate(
                document.body, 'click', {className: 'addtask'},
                (event) => {
                    let curIprEditUrl = new URL(window.location.href)
                    let usedTasksId = []
                    let addTaskBtnNode = event.target

                    let programTasksNodeList = document.querySelectorAll('.ipr-action-element-area.comp-task')
                    programTasksNodeList.forEach(el => {
                        usedTasksId.push(el.dataset.originTaskId)
                    })

                    BX.SidePanel.Instance.open(
                        curIprEditUrl.pathname + `add_action/task/${addTaskBtnNode.dataset.comp}/`,
                        {
                            data: {
                                compId: addTaskBtnNode.dataset.comp,
                                programCompetenceId: addTaskBtnNode.dataset.element,
                            },
                            requestMethod: 'POST',
                            requestParams: {
                                usedResourcesId: usedTasksId,
                                competenceId: addTaskBtnNode.dataset.comp,
                            },
                            width: 850,
                            events: {
                                onClose: function (event) {
                                    const slider = event.getSlider();
                                    slider.destroy()
                                },
                                onAddTasks: (eventSlider) => {
                                    const slider = eventSlider.getSlider()
                                    const sliderData = slider.getData().data
                                    let compTasksNode = BX('comp-' + sliderData.programCompetenceId + '-tasks-block')

                                    sliderData.selectedTasksData.forEach(task => {
                                        compTasksNode.insertAdjacentHTML(
                                            'beforeend',
                                            `
                                            <div class="ipr-action-element-area comp-task" id="comp-${sliderData.programCompetenceId}-task-new-${task.id}" data-origin-task-id="${task.id}">
                                                <div class="ipr-action-element">
                                                    <div class="ipr-action-element-title">
                                                        <span class="ipr-icon-mini ipr-icon-min-del task-remove" data-task_del_comp="${sliderData.programCompetenceId}" data-task_del="new-${task.id}"></span>
                                                        <span class="ipr-action-element-title-name">${BX.message('TASK')}:&nbsp;&nbsp;</span>
                                                        <a target="_blank" href="/company/personal/user/${task.userId}/tasks/task/view/${task.id}/">${task.name}</a>
                                                        <input type="hidden" class="comp-${sliderData.programCompetenceId}-tasks-selected" name="comp[${sliderData.programCompetenceId}][tasks][selected][n0][]" value="${task.id}">
                                                    </div>
                                                    <div class="ipr-action-element-check ipr-action-element-check-task ipr-action-no-date">
                                                        <div class="ipr-action-element-check-date">
                                                            <span style="vertical-align: text-top;" class="ipr-icon-mini icon-mini-date-check"></span>
                                                            <p class="ipr-action-element-check-text" title="${BX.message('DEADLINE')}">${BX.message('DEADLINE_CUT')}:&nbsp;<br><span class="action-label-date view">
                                                                ${task.deadline}
                                                            </span></p>
                                                        </div>
                                                        <div class="ipr-action-element-check-completed">
                                                            <span class="action-status-detailed">${BX.message('TASK_NOT_CLOSED')}</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="ipr-action-element-note">
                                                    <span class="icon-note-line"></span>
                                                    <textarea style="display: none; placeholder="${BX.message('NOTATION')}" class="textarea-note form-control" rows="2" name="comp[${sliderData.programCompetenceId}][tasks][COMMENT][n0][]"></textarea>
                                                    <a class="add-note">${BX.message('ADD_NOTE')}</a>
                                                    <a class="edit-note" style="display: none;">${BX.message('EDIT_NOTE')}</a>
                                                    <button style="display: none; margin-top: 10px;" type="button" class="save-note ui-btn ui-btn-primary">${BX.message('SAVE_NOTE')}</button>
                                                </div>
                                            </div>
                                        </div>
                                        `
                                        )
                                    })

                                    slider.destroy()
                                    BX.IPR.compMaxHeight();
                                }
                            }
                        }
                    )
                }
            )

            // Choosing rmaction
            BX.bindDelegate(
                document.body, 'click', {className: 'addrmaction'},
                (event) => {
                    let curIprEditUrl = new URL(window.location.href)
                    let usedRmactionsId = []
                    let addRmactionBtnNode = event.target

                    let programRmactionsNodeList = document.querySelectorAll('.ipr-action-element-area.comp-rmaction')
                    programRmactionsNodeList.forEach(el => {
                        usedRmactionsId.push(el.dataset.originRmactionId)
                    })

                    BX.SidePanel.Instance.open(
                        curIprEditUrl.pathname + `add_action/rmactions/${addRmactionBtnNode.dataset.comp}/`,
                        {
                            data: {
                                compId: addRmactionBtnNode.dataset.comp,
                                programCompetenceId: addRmactionBtnNode.dataset.element,
                            },
                            requestMethod: 'POST',
                            requestParams: {
                                usedResourcesId: usedRmactionsId,
                                competenceId: addRmactionBtnNode.dataset.comp,
                            },
                            width: 850,
                            events: {
                                onClose: function (event) {
                                    const slider = event.getSlider();
                                    slider.destroy()
                                },
                                onAddRmactions: (eventSlider) => {
                                    const slider = eventSlider.getSlider()
                                    const sliderData = slider.getData().data
                                    let compusedRmactionsNode = BX('comp-' + sliderData.programCompetenceId + '-rmactions-block')
                                    sliderData.selectedRmactionsData.forEach(rmact => {
                                        compusedRmactionsNode.insertAdjacentHTML(
                                            'beforeend',
                                            `
                                            <div class="ipr-action-element-area comp-rmaction" id="comp-${sliderData.programCompetenceId}-rmaction-new-${rmact.id}" data-origin-rmaction-id="${rmact.id}">
                                                <div class="ipr-action-element">
                                                    <div class="ipr-action-element-title">
                                                        <span class="ipr-icon-mini ipr-icon-min-del rmaction-remove" data-rmaction_del_comp="${sliderData.programCompetenceId}" data-rmaction_del="new-${rmact.id}"></span>
                                                        <span class="ipr-action-element-title-name">${rmact.name}</span>
                                                    </div>
                                                    <div class="ipr-action-element-check ipr-action-element-check-rmaction ipr-action-no-date">
                                                        <div class="ipr-action-element-check-date">
                                                            <span style="vertical-align: text-top;" class="ipr-icon-mini icon-mini-date-check"></span>
                                                            <label class="action-label-date"><div>${BX.message('CHOOSE_EVENT_DATE')}</div>
                                                                <input class="choose-date short-date" type="text" onclick="BX.calendar({node: this.parentElement, field: this, callback_after: date => {BX.IPR.chooseDate(this)}, bTime: false, bHideTime: false});" name="comp[${sliderData.programCompetenceId}][rmaction][n0][${rmact.id}]" value="" hidden>
                                                                <input  type="hidden" class="comp-${sliderData.programCompetenceId}-rmactions-selected" name="comp[${sliderData.programCompetenceId}][rmactions][selected][n0][]" value="${rmact.id}">
                                                        </div>
                                                        <div class="ipr-action-element-check-completed keep">
                                                            <label class="action-label keep">
                                                                <input action-date-to="" style="margin-left: 20px;" type="checkbox" class="action-done" data-id=""><span></span>
                                                            </label>
                                                            <p class="action-status-detailed keep">${BX.message('COMPLETED')}</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="ipr-action-element-note">
                                                    <span class="icon-note-line"></span>
                                                    <textarea style="display: none; placeholder="${BX.message('NOTATION')}" class="textarea-note form-control" rows="2" name="comp[${sliderData.programCompetenceId}][rmactions][COMMENT][n0][]"></textarea>
                                                    <a class="add-note">${BX.message('ADD_NOTE')}</a>
                                                    <a class="edit-note" style="display: none;">${BX.message('EDIT_NOTE')}</a>
                                                    <button style="display: none; margin-top: 10px;" type="button" class="save-note ui-btn ui-btn-primary">${BX.message('SAVE_NOTE')}</button>
                                                </div>
                                            </div>
                                            `
                                        )
                                    })
                                    slider.destroy()
                                    BX.IPR.compMaxHeight();
                                }
                            }
                        }
                    )
                })

            // Choosing course
            BX.bindDelegate(
                document.body, 'click', {className: 'addcourse' },
                (event) => {
                    let curIprEditUrl = new URL(window.location.href)
                    let usedCoursesId = []
                    let addCourseBtnNode = event.target

                    let programCoursesNodeList = document.querySelectorAll('.ipr-action-element-area.comp-course')
                    programCoursesNodeList.forEach(el => {
                        usedCoursesId.push(el.dataset.originCourseId)
                    })

                    BX.SidePanel.Instance.open(
                        curIprEditUrl.pathname + `add_action/course/${addCourseBtnNode.dataset.comp}/`,
                        {
                            data: {
                                compId: addCourseBtnNode.dataset.comp,
                                programCompetenceId: addCourseBtnNode.dataset.element,
                            },
                            requestMethod: 'POST',
                            requestParams: {
                                usedResourcesId: usedCoursesId,
                                competenceId: addCourseBtnNode.dataset.comp,
                            },
                            width: 850,
                            events: {
                                onClose: function (event) {
                                    const slider = event.getSlider();
                                    slider.destroy()
                                },
                                onAddCourses: (eventSlider) => {
                                    const slider = eventSlider.getSlider()
                                    const sliderData = slider.getData().data
                                    let compCoursesNode = BX('comp-' + sliderData.programCompetenceId + '-courses-block')

                                    sliderData.selectedCoursesData.forEach(course => {
                                        BX.ajax({
                                            url: BX.message('IPR_SHOW_TESTS_URL'),
                                            data: {
                                                show_tests: 1,
                                                course_id: course.id,
                                                comp_in_ipr: sliderData.programCompetenceId,
                                                user_id: course.userId,
                                                date_create: BX('program_date_created')
                                            },
                                            method: 'POST',
                                            dataType: 'html',
                                            timeout: 30,
                                            async: true,
                                            processData: true,
                                            scriptsRunFirst: true,
                                            emulateOnload: true,
                                            start: true,
                                            cache: false,
                                            onsuccess:  (data) => {
                                                compCoursesNode.insertAdjacentHTML(
                                                    'beforeend',
                                                    `
                                                    <div class="ipr-action-element-area comp-course" id="comp-${sliderData.programCompetenceId}-course-new-${course.id}" data-origin-course-id="${course.id}">
                                                        <div class="ipr-action-element">
                                                            <div class="ipr-action-element-title">
                                                                <span class="ipr-icon-mini ipr-icon-min-del course-remove"data-course_del_comp="${sliderData.programCompetenceId}" data-course_del="new-${course.id}"></span>
                                                                <span class="ipr-action-element-title-name">${BX.message('COURSE')}</span>
                                                                <a target="_blank" href="/university/learning/course.php?COURSE_ID=${course.id}&INDEX=Y">${course.name}</a>
                                                                <input type="hidden" class="comp-${sliderData.programCompetenceId}-courses-selected" name="comp[${sliderData.programCompetenceId}][courses][selected][n0][]" value="${course.id}">
                                                            </div>
                                                            <div class="ipr-action-element-check  ipr-action-element-check-course ipr-action-no-date">
                                                                <div class="ipr-action-element-check-date">
                                                                    <span style="vertical-align: text-top;" class="ipr-icon-mini icon-mini-date-check"></span>
                                                                    <label class="action-label-date"><div>${BX.message('CHOOSE_EVENT_DATE')}</div>
                                                                        <input class="choose-date short-date" type="text" onclick="BX.calendar({node: this.parentElement, field: this, callback_after: date => {BX.IPR.chooseDate(this)}, bTime: false, bHideTime: false});" name="comp[${sliderData.programCompetenceId}][course][n0][${course.id}]" value="" hidden>
                                                                    </label>
                                                                </div>
                                                                <div class="ipr-action-element-check-completed keep">
                                                                    <label class="action-label">
                                                                        <input style="margin-left: 20px;" type="checkbox" class="action-done"><span></span>
                                                                    </label>
                                                                <p class="action-status-detailed">${BX.message('COMPLETED')}</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="ipr-action-element-note">
                                                        <span class="icon-note-line"></span>
                                                        <textarea style="display: none; placeholder="${BX.message('NOTATION')}" class="textarea-note form-control" rows="2" name="comp[${sliderData.programCompetenceId}][courses][COMMENT][n0][]"></textarea>
                                                        <a class="add-note">${BX.message('ADD_NOTE')}</a>
                                                        <a class="edit-note" style="display: none;">${BX.message('EDIT_NOTE')}</a>
                                                        <button style="display: none; margin-top: 10px;" type="button" class="save-note ui-btn ui-btn-primary">${BX.message('SAVE_NOTE')}</button>
                                                    </div>${data}
                                                </div>
                                                    `
                                                )
                                                slider.destroy()
                                                BX.IPR.compMaxHeight();
                                            }
                                        })
                                    })
                                }
                            }
                        }
                    )
                })

            // propose rmaction
            BX.bindDelegate(document.body, 'click', {className: 'propose-rmaction'}, function(eventClick) {
                const programCompetenceId = eventClick.target.dataset.element
                console.log(programCompetenceId)
                BX.SidePanel.Instance.open(
                    BX.message("IPR_AJAX_URL"),
                    {
                        width: 850,
                        requestMethod: 'POST',
                        requestParams: {
                            action: 'propose_rmaction',
                        },
                        events: {
                            onClose: function (event) {
                                const slider = event.getSlider();
                                slider.destroy()
                            },
                            onPropose: (eventSlider) => {
                                const slider = eventSlider.getSlider()
                                const sliderData = slider.getData().data
                                let compusedRmactionsNode = BX('comp-' + programCompetenceId + '-rmactions-block')
                                sliderData.proposedRmactionData.forEach(rmact => {
                                    compusedRmactionsNode.insertAdjacentHTML(
                                        'beforeend',
                                        `
                                        <div class="ipr-action-element-area comp-rmaction" id="comp-${programCompetenceId}-rmaction-new-${rmact.id}" data-origin-rmaction-id="${rmact.id}">
                                                <div class="ipr-action-element">
                                                    <div class="ipr-action-element-title">
                                                        <span class="ipr-icon-mini ipr-icon-min-del rmaction-remove" data-rmaction_del_comp="${programCompetenceId}" data-rmaction_del="new-${rmact.id}"></span>
                                                        <span class="ipr-action-element-title-name">${rmact.name}</span>
                                                    </div>
                                                    <div class="ipr-action-element-check ipr-action-element-check-rmaction ipr-action-no-date">
                                                        <div class="ipr-action-element-check-date">
                                                            <span style="vertical-align: text-top;" class="ipr-icon-mini icon-mini-date-check"></span>
                                                            <label class="action-label-date"><div>${BX.message('CHOOSE_EVENT_DATE')}</div>
                                                                <input class="choose-date short-date" type="text" onclick="BX.calendar({node: this.parentElement, field: this, callback_after: date => {BX.IPR.chooseDate(this)}, bTime: false, bHideTime: false});" name="comp[${programCompetenceId}][rmaction][n0][${rmact.id}]" value="" hidden>
                                                                <input  type="hidden" class="comp-${programCompetenceId}-rmactions-selected" name="comp[${programCompetenceId}][rmactions][selected][n0][]" value="${rmact.id}">
                                                        </div>
                                                        <div class="ipr-action-element-check-completed keep">
                                                            <label class="action-label keep">
                                                                <input action-date-to="" style="margin-left: 20px;" type="checkbox" class="action-done" data-id=""><span></span>
                                                            </label>
                                                            <p class="action-status-detailed keep">${BX.message('COMPLETED')}</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="ipr-action-element-note">
                                                    <span class="icon-note-line"></span>
                                                    <textarea readonly placeholder="${BX.message('NOTATION')}" class="textarea-note textarea-note-show-text form-control" rows="2" name="comp[${programCompetenceId}][rmactions][COMMENT][n0][]">${rmact.description}</textarea>
                                                    <a class="add-note" style="display: none;">${BX.message('ADD_NOTE')}</a>
                                                    <a class="edit-note" >${BX.message('EDIT_NOTE')}</a>
                                                    <button style="display: none; margin-top: 10px;" type="button" class="save-note ui-btn ui-btn-primary">${BX.message('SAVE_NOTE')}</button>
                                                </div>
                                        </div>
                                        `
                                    )
                                })
                                BX.IPR.compMaxHeight()
                                slider.destroy()
                            }
                        }
                    }
                )
            })
        },

        addCompetenciesToIpr: function (selectCompetenciesSlider) {
            let competenciesData = selectCompetenciesSlider.data.get('selectedCompetencies')
            if (competenciesData.compitenties.length > 0) {
                selectCompetenciesSlider.showLoader()

                const ajaxURL = BX.message("IPR_AJAX_URL");

                const post = {
                    action: 'show_comp',
                    ipr_id: BX.IPR.programId,
                    user_id: BX.IPR.currentUserId,
                    comp_id: competenciesData.compitenties,
                    competence_deadline: competenciesData.competence_deadline
                }

                BX.ajax({
                    url: ajaxURL,
                    data: post,
                    method: 'POST',
                    dataType: 'html',
                    async: true,
                    onsuccess: (data) => {
                        BX('compcount').value = ++BX('compcount').value

                        let compListNode = BX('ipr-competencies__list')
                        let sliderListNode = BX('ipr-slider__list')

                        let compBlockElement = new DOMParser().parseFromString(data, "text/html")
                            .querySelectorAll('.ipr-competencies__item')

                        compBlockElement.forEach(el => {
                            compListNode
                                .insertAdjacentHTML('beforeend', el.outerHTML)
                        })

                        let compBlockMapElementList = new DOMParser()
                            .parseFromString(data, "text/html")
                            .querySelectorAll('.ipr-slider__item')


                        compBlockMapElementList.forEach(el => {
                            sliderListNode.insertAdjacentHTML('beforeend', el.outerHTML)
                        })

                        selectCompetenciesSlider.closeLoader()
                        selectCompetenciesSlider.destroy()
                    }
                })
            }
            BX.IPR.compMaxHeight()
        },

        initFilterBtnEventHandler: function () {
            let filterButtons = document.querySelectorAll('.ipr-filter__btn')

            filterButtons.forEach(btn => {
                btn.addEventListener("click", function () {
                    BX.IPR.selectFilterState(this)
                })
            })
        },

        resetFilter: function () {
            document.querySelectorAll('li.ipr-slider__item').forEach(el => {
                el.style.display = 'flex'
            })

            document.querySelectorAll('li.ipr-competencies__item').forEach(el => {
                el.style.display = 'block'
            })

            document.querySelectorAll('.ipr-action-element-area').forEach(el => {
                el.style.display = 'block'
            })
        },

        selectFilterState: function (btn) {
            let filterType = btn.dataset.filterType
            if (btn.classList.contains('selected')) {
                btn.classList.remove('selected')
                BX.IPR.resetFilter()
                BX.IPR.removeLocalFilterState()
            } else {

                document.querySelectorAll('.ipr-filter__btn.selected').forEach(el => {
                    el.classList.remove('selected')
                })
                btn.classList.add('selected')
                BX.IPR.resetFilter()

                document.querySelectorAll('li.ipr-competencies__item').forEach(compBlock => {
                    let filterActionCounter = 0

                    compBlock.querySelectorAll('.ipr-action-element-area').forEach(act => {
                        if (act.hasAttribute('data-' + filterType)) {
                            act.style.display = 'block'
                            filterActionCounter++
                        } else {
                            act.style.display = 'none'
                        }
                    })

                    if (filterActionCounter === 0) {
                        compBlock.style.display = 'none'
                        let compTab = document.querySelector('[data-comp="' + compBlock.dataset.compId + '"]')
                        compTab.style.display = 'none'
                    }
                })
                BX.IPR.saveLocalFilterState(filterType)
            }

            BX.IPR.compMaxHeight();
        },

        checkLocalFilterState: function () {
            let currentUserId = BX.IPR.currentUserId

            if (currentUserId > 0) {
                let curState = JSON.parse(localStorage.getItem('ithiveIprDetailProgramCardFilter'))
                if (curState === null) {
                    return
                } else if (typeof curState === 'object' && curState[currentUserId] != '' && curState[currentUserId] != null) {
                    let btnFilterState = document.querySelector('[data-filter-type="' + curState[currentUserId] + '"]')
                    if (btnFilterState) {
                        BX.IPR.selectFilterState(btnFilterState)
                    }
                }
            }
        },

        removeLocalFilterState: function () {
            let currentUserId = BX.IPR.currentUserId
            if (currentUserId > 0) {
                let curState = JSON.parse(localStorage.getItem('ithiveIprDetailProgramCardFilter'))
                if (typeof curState === 'object') {
                    delete curState[currentUserId]
                    localStorage.setItem('ithiveIprDetailProgramCardFilter', JSON.stringify(curState));
                }
            }
        },

        saveLocalFilterState: function (newFilterState) {
            let currentUserId = BX.IPR.currentUserId
            if (currentUserId > 0) {
                let curState = JSON.parse(localStorage.getItem('ithiveIprDetailProgramCardFilter'))
                if (curState == null || curState == '') {
                    curState = {}
                    curState[currentUserId] = newFilterState
                } else {
                    curState[currentUserId] = newFilterState
                }
                localStorage.setItem('ithiveIprDetailProgramCardFilter', JSON.stringify(curState));
            }
        },


        rewriteTestsCounter: function (courseId, checkbox){
            let counter = document.querySelector('[courseid="'+courseId+'"]')
            if (checkbox.checked){
                counter.innerHTML++;
            } else {
                counter.innerHTML--
            }
        }
    }
})();
