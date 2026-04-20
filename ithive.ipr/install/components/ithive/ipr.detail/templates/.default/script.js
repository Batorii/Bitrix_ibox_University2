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
            filter.style.width = document.querySelector('body.task-iframe-popup .ipr-content').scrollWidth + 'px';
        }
        sidebarTable.style.width = sidebar.scrollWidth + 'px';
        sidebar.style.height = sidebar.scrollHeight + 'px';

        function sidebarFixed() {
            let winHeight = document.documentElement.clientHeight;

            function topFixed() {
                sidebarTable.style.top = (heightFilter + heightHeader + 15) + 'px';
                sidebarTable.style.bottom = 'auto';
            }

            function bottomFixed() {
                bottomHeight = winHeight + 20;
                if (bottomBlock.getBoundingClientRect().top >= 0) {
                    bottomHeight = winHeight - bottomBlock.getBoundingClientRect().top + 20;
                }
                sidebarTable.style.top = 'auto';
                sidebarTable.style.bottom = bottomHeight + 'px';
                sidebarTable.style.zIndex = 5;
            }

            if (wrap.getBoundingClientRect().top <= -maxHeight) {
                if (winHeight >= (sidebarTable.scrollHeight + heightFilter + heightHeader + 40)) {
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
            if (!document.querySelector('.ipr-content__btn.opened')) {
                let id = document.querySelector('.ipr-content__block.fadeIn').getAttribute('id');
                document.querySelector(`[data-id=${id}]`).classList.add('opened');
            }
        } else {
            bottomBlock.firstElementChild.classList.add('fixed');
            if (document.querySelector('.ipr-content__btn.opened')) {
                document.querySelector('.ipr-content__btn.opened').classList.remove('opened');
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
            if (filter.classList.contains('fixed')) {
                filter.classList.remove('fixed');
                header.classList.remove('fixed');
                header.style.top = 'auto';
                if (sidebarTable.classList.contains('fixed')) {
                    sidebarTable.classList.remove('fixed');
                    sidebarTable.style.top = 'auto';
                }
            }
        }

        window.addEventListener('resize', function() {
            sidebarFixed();
            filter.style.width = document.querySelector('.ipr-content').scrollWidth + 'px';
            if (sidebar.closest('.task-iframe-popup')) {
                filter.style.width = document.querySelector('body.task-iframe-popup .ipr-content').scrollWidth + 'px';
            }
            sidebarTable.style.width = sidebar.scrollWidth + 'px';
        })

        window.addEventListener('scroll', function() {
            sidebarFixed();
        })
    }

    function settings() {
        if (document.querySelector('.settings')) {
            document.querySelectorAll('.settings').forEach(function(elem) {
                elem.addEventListener('click', function() {
                    elem.firstElementChild.classList.toggle('fadeIn');
                })

                document.addEventListener('click', function(e) {
                    if (!e.composedPath().includes(elem) && !e.composedPath().includes(elem.firstElementChild)) {
                        if (elem.firstElementChild.classList.contains('fadeIn')) {
                            elem.firstElementChild.classList.remove('fadeIn');
                        }
                    }
                })

                document.addEventListener('keydown', function(e) {
                    if (e.keyCode == 27 && elem.firstElementChild.classList.contains('fadeIn')) {
                        elem.firstElementChild.classList.remove('fadeIn');
                    }
                })
            })
        }
    }

    function tabs() {
        if (document.querySelector('.ipr-slider__item')) {
            let firstSlide = document.querySelectorAll('.ipr-slider__item')[0],
                firstElem = document.querySelectorAll('.ipr-competencies__item')[0];

            setTimeout(tabsFirst, 200);

            function tabItem(selector, child, comp = true) {
                document.querySelectorAll(selector).forEach(function(elem) {
                    elem.addEventListener('click', function(event) {
                        if (event.target == event.currentTarget) {
                            if (!this.classList.contains('opened')) {
                                if (comp) {
                                    let compId = this.getAttribute('data-comp-id') ? this.getAttribute('data-comp-id') : '';

                                    if (compId == '') {
                                        return;
                                    }

                                    if (document.querySelector(`[data-comp="${compId}"]`)) {
                                        document.querySelector(`[data-comp="${compId}"]`).click();
                                    }
                                } else {
                                    this.classList.add('opened');
                                    this.lastElementChild.style.maxHeight = `${this.lastElementChild.scrollHeight}px`;
                                }
                                return;
                            }

                            this.classList.remove('opened');
                            this.lastElementChild.style.maxHeight = '';
                        }
                    })
                })

                document.querySelectorAll(child).forEach(function(elem) {
                    elem.addEventListener('click', function() {
                        this.closest(selector).click();
                    })
                })
            }

            function tabsFirst() {
                firstSlide.classList.add('opened');
                firstSlide.classList.add('fadeIn');

                firstElem.classList.add('opened');
                firstElem.lastElementChild.style.maxHeight = `${firstElem.lastElementChild.scrollHeight}px`;
            }

            document.querySelectorAll('.ipr-slider__item').forEach(function(elem) {
                elem.addEventListener('click', function() {
                    document.activeElement.blur();

                    let compId = this.getAttribute('data-comp') ? this.getAttribute('data-comp') : '',
                        compIdOld = document.querySelector('.ipr-slider__item.opened').getAttribute('data-comp'),
                        slideOld = document.querySelector(`[data-comp="${compIdOld}"]`);

                    slideOld.classList.remove('fadeIn');
                    slideOld.classList.remove('opened');

                    this.classList.remove('fadeOut');
                    this.classList.add('opened');
                    this.classList.add('fadeIn');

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
                            right: this.getBoundingClientRect().right,
                            left: this.getBoundingClientRect().left,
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
                })
            })

            tabItem('.ipr-competencies__item', '.ipr-competencies__block');
        }

        if (document.querySelector('.ipr-content__btn')) {
            document.querySelectorAll('.ipr-content__btn').forEach(function(elem) {
                elem.addEventListener('click', function() {
                    function classBtn(dataId) {
                        document.querySelector('.ipr-content__block.fadeIn').classList.add('fadeOut');
                        document.querySelector('.ipr-content__block.fadeIn').classList.remove('fadeIn');
                        document.querySelector(`[data-id=${dataId}]`).classList.add('opened');
                        document.querySelector(`[id=${dataId}]`).classList.remove('fadeOut');
                        document.querySelector(`[id=${dataId}]`).classList.add('fadeIn');
                    }

                    function scrollByBtn() {
                        let bottomPosition = document.querySelector('.ipr-content__bottom').getBoundingClientRect().top - 150;

                        window.scrollBy({
                            top: bottomPosition,
                            behavior: 'smooth'
                        });
                    }

                    let dataId = this.getAttribute('data-id');

                    if (this.parentElement.classList.contains('fixed')) {
                        classBtn(dataId);
                        scrollByBtn();
                    } else {
                        if (!this.classList.contains('opened')) {
                            document.querySelector('.ipr-content__btn.opened').classList.remove('opened');
                            classBtn(dataId);
                        }
                    }
                })
            })
        }

        if (document.querySelector('.ipr-grades__block')) {
            tabItem('.ipr-grades__item', '.ipr-grades__block', false);

            window.addEventListener('resize', function() {
                if (document.querySelector('.ipr-grades__item.opened')) {
                    BX.IPR.Detail.compMaxHeight('.ipr-grades__item.opened .ipr-grades__wrap');
                }
            })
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
            }
            else {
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
            if (elem.textContent != '') {
                elem.style.height = (elem.scrollHeight) + 'px';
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
    settings();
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

        BX.IPR.Detail.compMaxHeight()
    })

    window.addEventListener('scroll', function() {
        fixed();
    })
})




BX.namespace("BX.IPR.Detail");

(function() {

    BX.IPR.Detail = {
        currentUserId: 0,
        programId: 0,

        selectManager: function (button, currentUser){
            const dialog = new BX.UI.EntitySelector.Dialog({
                targetNode: button,
                enableSearch: true,
                context: 'ithive.ipr',
                multiple: false,
                entities: [
                    {
                        id: 'user',
                    },
                    {
                        id: 'department',
                    },
                ],
                events: {
                    'Item:onSelect': (event) => {
                        let inputManager = BX('selector-manager');
                        if (currentUser == event['data']['item']['id']){
                            alert(BX.message('SELECTED_NOT_CORRECT_MANAGER'));
                        } else {
                            let post = {
                                userId: event['data']['item']['id'],
                                action: 'selectManager',
                                programId: BX.IPR.Detail.programId
                            }

                            BX.ajax({
                                url: BX.IPR.Detail.ajaxURL,
                                method: 'POST',
                                data: post,
                                async: true,
                            })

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
                            programId: BX.IPR.Detail.programId
                        }

                        BX.ajax({
                            url: BX.IPR.Detail.ajaxURL,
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
                            programId: BX.IPR.Detail.programId
                        }

                        BX.ajax({
                            url: BX.IPR.Detail.ajaxURL,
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
                    BX.IPR.Detail.deleteOnClick(observer['ID'], dialog)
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
                    BX.IPR.Detail.deleteOnClick(tag['id'], dialog);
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

        showNewActions: function (ipr) {
            var newActions = new BX.PopupWindow('new_actions', BX('new-actions-link-'+ipr), {
                autoHide : true,
                offsetTop : 1,
                offsetLeft : 0,
                lightShadow : true,
                closeIcon : false,
                closeByEsc : true,
                angle: { "position": "top", "offset": 0 },
            });
            newActions.setContent(BX('new-actions-content-'+ipr));
            newActions.show();
        },

        showActions: function (week) {
            var lastActions = new BX.PopupWindow('last_actions', BX('week-center-'+week), {
                autoHide : true,
                offsetTop : 1,
                offsetLeft : 0,
                lightShadow : true,
                closeIcon : false,
                closeByEsc : true,
                angle: { "position": "top", "offset": 10 },
            });
            lastActions.setContent(BX('week-'+week));
            lastActions.show();
        },

        showCompetence: function (compId){

            let compElement = document.querySelector("[data-comp-id="+`'${compId}'`+"]");

            if (!BX.hasClass(compElement, 'opened')) {
                BX.addClass(compElement, 'opened');
                $(compElement).parent('.task-additional-block').find('.task-options').slideToggle("fast");
            }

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

        noreqs: function () {
            iprFinder = new BX.PopupWindow('ipr_confirm', '', {
                autoHide : true,
                titleBar: {content: BX.create("span", {html: BX.message('IPR_ERROR'), 'props': {'className': 'popup-window-titlebar-text'}})},
                offsetTop : 1,
                lightShadow : true,
                closeIcon : false,
                closeByEsc : true,
                overlay: true,
                buttons: [
                    new BX.PopupWindowButton({
                        text: BX.message('IPR_OK'),
                        className: "webform-button-link-cancel",
                        events: {click: function(){
                                this.popupWindow.destroy();
                            }}
                    })
                ]
            });

            iprFinder.setContent(BX.message('IPR_NOTIFY') + "<br>"+BX.message('REQ_FIELDS'));
            iprFinder.show();


            iprPoint.setContent(content);
            iprPoint.show();
        },

        confirmaction: function (action_text, action_name) {
            iprFinder = new BX.PopupWindow('ipr_confirm', '', {
                autoHide : true,
                titleBar: {content: BX.create("span", {html: BX.message('IPR_CONFIRM_ACTION'), 'props': {'className': 'popup-window-titlebar-text'}})},
                offsetTop : 1,
                lightShadow : true,
                closeIcon : false,
                closeByEsc : true,
                overlay: true,
                buttons: [
                    new BX.PopupWindowButton({
                        text: BX.message('IPR_YES'),
                        className: "popup-window-button-blue",
                        events: {click: function() {
                                $('#bp-action-'+action_name).submit();
                            }}
                    }),
                    new BX.PopupWindowButton({
                        text: BX.message('IPR_NO'),
                        className: "ipr_confirm-cancel",
                        events: {click: function() {
                                this.popupWindow.destroy();
                            }}
                    })
                ]
            });

            let popupTextContent = action_text
            action_text = action_text.substring(0, action_text.length - 1)

            if (action_text === BX.message('ACTION_COMPLETION')) {
                const targetPosition = BX('input_target_position').value
                const targetFunction = BX('input_target_function').value
                const nextTemplateDevelopment = BX('input_next_template_development').value

                if ((targetPosition !== '' && parseInt(targetPosition, 10) !== 0) || targetFunction !== '' || nextTemplateDevelopment !== '') {
                    popupTextContent = '<div class="ipr_confirm-block">' +  BX.message('ACTION_COMPLETION_DESC_1')

                    if (nextTemplateDevelopment !== '') {
                        popupTextContent += '<br><br>' + BX.message('ACTION_COMPLETION_DESC_2')
                    }
                    if ((targetPosition !== '' && parseInt(targetPosition, 10) !== 0) || targetFunction !== '') {
                        popupTextContent += '<br><br>' + BX.message('ACTION_COMPLETION_DESC_3')

                        if (targetPosition !== '' && parseInt(targetPosition, 10) !== 0) {
                            popupTextContent += BX.message('ACTION_COMPLETION_DESC_6')
                        }

                        if (targetFunction !== '') {
                            popupTextContent += BX.message('ACTION_COMPLETION_DESC_5')
                        }
                    }

                    popupTextContent += '</div><br>' + BX.message('ACTION_COMPLETION_DESC_4')
                } else {
                    popupTextContent =  BX.message('ACTION_COMPLETION_DESC_4')
                }

            }
            iprFinder.setContent(popupTextContent);
            iprFinder.show();
        },

        completeaction: function() {
            BX.SidePanel.Instance.open(
                `/company/personal/user/${BX.IPR.Detail.currentUserId}/ipr/${BX.IPR.Detail.programId}/complete/`,
                {
                    data: {
                        elementId: BX.IPR.Detail.programId,
                        userId: BX.IPR.Detail.currentUserId,
                    },
                    requestMethod: "POST",
                    requestParams: {
                        elementId: BX.IPR.Detail.programId,
                        userId: BX.IPR.Detail.currentUserId,
                    },
                    width: 750,
                    cacheable: false,
                    allowChangeHistory: false,
                    events: {
                        onClose: function (event) {
                            event.getSlider().destroy();
                        },
                        onReload: function (event) {
                            event.getSlider().destroy();
                            window.location.replace(`/company/personal/user/${BX.IPR.Detail.currentUserId}/ipr/show/${BX.IPR.Detail.programId}/`);
                        },
                    }
                }
            );
        },

        setPoint: function (comp_id, point_id, comp_name, ajaxURL, arPoints){
            var iprPoint = new BX.PopupWindow('ipr_point', '', {
                autoHide : true,
                titleBar: {content: BX.create("span", {html: BX.message('IPR_COMP_RATE') +'"'+comp_name+'"', 'props': {'className': 'popup-window-titlebar-text'}})},
                offsetTop : 1,
                lightShadow : true,
                closeIcon : false,
                closeByEsc : true,
                overlay: true,
                width: 650,
                buttons: [
                    new BX.PopupWindowButton({
                        text: BX.message('IPR_SEND'),
                        className: "popup-window-button-blue",
                        events: {click: function(){
                                var error = false;
                                var closewindow = this;
                                if ($("#COMMENT").val() == "") {
                                    error = true;
                                    $("#COMMENT").addClass('requried-field');
                                }
                                if ($("#POINT").val() == "") {
                                    error = true;
                                    $("#POINT").addClass('requried-field');
                                }

                                if (!error) {
                                    var post = {};

                                    var POINT = $("#POINT option:selected").text();
                                    var COMMENT = $("#COMMENT").val();

                                    post['POINT'] = $("#POINT option:selected").val();
                                    post['COMMENT'] = COMMENT;
                                    post['COMP'] = comp_id;
                                    post['POINT_ID'] = point_id;
                                    post['action'] = 'set_user_point';
                                    BX.ajax.post(
                                        ajaxURL,
                                        post,
                                        function (data) {
                                            if (data == "success") {
                                                if (point_id) {
                                                    const tr = BX('ipr-sotrud-point-' + point_id);
                                                    BX.cleanNode(tr);
                                                    tr.insertAdjacentHTML('beforeend', '<td class="ipr-grades__log ipr-grades__log-date">' + BX.message('IPR_NOW') + '</td><td class="ipr-grades__log ipr-grades__log-level">' + POINT + '</td><td class="ipr-grades__log ipr-grades__log-com">' + COMMENT + '</td>')
                                                }
                                                else {
                                                    let userPointsTable = BX('points-list-user-'+comp_id+'-table')
                                                    let emptyTrPoints = userPointsTable.querySelector('.empty-tr-grades')
                                                    if (emptyTrPoints) {
                                                        emptyTrPoints.remove()
                                                    }
                                                    userPointsTable.insertAdjacentHTML('beforeend', '<tr><td class="ipr-grades__log ipr-grades__log-date">' + BX.message('IPR_NOW') + '</td><td class="ipr-grades__log ipr-grades__log-level">' + POINT + '</td><td class="ipr-grades__log ipr-grades__log-com">' + COMMENT + '</td></tr>')
                                                }
                                                closewindow.popupWindow.destroy();
                                                BX.IPR.Detail.compMaxHeight()
                                            } else { alert (data); }
                                        }
                                    );
                                }

                            }}
                    }),
                    new BX.PopupWindowButton({
                        text: BX.message('IPR_CANCEL'),
                        className: "webform-button-link-cancel",
                        events: {click: function(){
                                this.popupWindow.destroy();
                            }}
                    })
                ]
            });

            let options = '';
            for (point in arPoints){
                options = options + '<option value="' + arPoints[point].ID + '">' + arPoints[point].VALUE + '</option>';
            }

            var content = '<form id="ipr_point_form"><input type="hidden" name="COMP" value="'+comp_id+'"><div class="form-group"><label for="POINT">' + BX.message('IPR_RATE') + '</label><select name="POINT" id="POINT" class="form-control">' + options + '</select></div><div class="form-group"><label for="COMMENT">' + BX.message('IPR_POINTS_COMMENT') + ':</label><textarea class="form-control item-form-field" id="COMMENT" name="COMMENT" rows="3"></textarea></div></form>';
            iprPoint.setContent(content);
            iprPoint.show();
        },

        setRukPoint: function (comp_id, point_id, comp_name, ajaxURL, arPoints){
            var iprPoint = new BX.PopupWindow('ipr_point', '', {
                autoHide : true,
                titleBar: {content: BX.create("span", {html: BX.message('IPR_COMP_RATE')+comp_name+'"', 'props': {'className': 'popup-window-titlebar-text'}})},
                offsetTop : 1,
                lightShadow : true,
                closeIcon : false,
                closeByEsc : true,
                overlay: true,
                buttons: [
                    new BX.PopupWindowButton({
                        text: BX.message('IPR_SEND'),
                        className: "popup-window-button-blue",
                        events: {click: function(){
                                var error = false;
                                var closewindow = this;
                                if ($("#COMMENT").val() == "") {
                                    error = true;
                                    $("#COMMENT").addClass('requried-field');
                                }
                                if ($("#POINT").val() == "") {
                                    error = true;
                                    $("#POINT").addClass('requried-field');
                                }

                                if (!error) {
                                    var post = {};

                                    var POINT = $("#POINT option:selected").text();
                                    var COMMENT = $("#COMMENT").val();

                                    post['POINT'] = $("#POINT option:selected").val();
                                    post['COMMENT'] = COMMENT;
                                    post['COMP'] = comp_id;
                                    post['POINT_ID'] = point_id;
                                    post['action'] = 'set_ruk_point';

                                    BX.ajax.post(
                                        ajaxURL,
                                        post,
                                        function (data) {
                                            if (data == "success") {
                                                if (point_id) {
                                                    $("#rukpoint-"+point_id).remove();
                                                    let managerPointsTr = BX('ipr-manager-point-'+point_id)
                                                    managerPointsTr.insertAdjacentHTML('beforeend', '<td class="ipr-grades__log ipr-grades__log-date">' + BX.message('IPR_NOW') + '</td><td class="ipr-grades__log ipr-grades__log-level">' + POINT + '</td><td class="ipr-grades__log ipr-grades__log-com">' + COMMENT + '</td>')
                                                }
                                                else {
                                                    let headPointsTable = BX('points-list-head-'+comp_id+'-table')
                                                    headPointsTable.insertAdjacentHTML('beforeend', '<tr><td class="ipr-grades__log ipr-grades__log-date">' + BX.message('IPR_NOW') + '</td><td class="ipr-grades__log ipr-grades__log-level">' + POINT + '</td><td class="ipr-grades__log ipr-grades__log-com">' + COMMENT + '</td></tr>')
                                                }

                                                closewindow.popupWindow.destroy();
                                                BX.IPR.Detail.compMaxHeight();
                                            } else { alert (data); }
                                        });
                                }

                            }}
                    }),
                    new BX.PopupWindowButton({
                        text: BX.message('IPR_CANCEL'),
                        className: "webform-button-link-cancel",
                        events: {click: function(){
                                this.popupWindow.destroy();
                            }}
                    })
                ]
            });

            let options = '';
            for (point in arPoints){
                options = options + '<option value="' + arPoints[point].ID + '">' + arPoints[point].VALUE + '</option>';
            }

            var content = '<form id="ipr_point_form"><input type="hidden" name="COMP" value="'+comp_id+'"><div class="form-group"><label for="POINT">'+BX.message('IPR_RATE')+'</label><select name="POINT" id="POINT" class="form-control">' + options + '</select></div><div class="form-group"><label for="COMMENT">' + BX.message('IPR_POINTS_COMMENT') + ':</label><textarea class="form-control item-form-field" id="COMMENT" name="COMMENT" rows="3"></textarea></div></form>';

            iprPoint.setContent(content);
            iprPoint.show();
        },

        init: function (user_id, ajaxURL, eventURL, eventDateFrom, pointsTab, historyTab, currentUser, programId){
            BX.IPR.Detail.currentUserId = currentUser
            BX.IPR.Detail.programId = programId
            BX.IPR.Detail.ajaxURL = ajaxURL
            BX.IPR.Detail.user_id = user_id

            BX.ready(function () {

                BX.SidePanel.Instance.bindAnchors({
                    rules:
                        [
                            {
                                condition: [
                                    '/company/personal/user/(\\d+)/calendar/',
                                ],
                                loader: "tasks:view-loader",

                                options: {
                                    width: 800,
                                }
                            }
                        ]
                });

                if (pointsTab > 0) {

                    $(".task-switcher-block").hide();
                    $("#points-block").show();
                    $(".task-switcher").removeClass("task-switcher-selected");
                    $("#task-points-switcher").addClass("task-switcher-selected");
                }

                if (historyTab > 0) {

                    $(".task-switcher-block").hide();
                    $("#log-block").show();
                    $(".task-switcher").removeClass("task-switcher-selected");
                    $("#task-log-switcher").addClass("task-switcher-selected");
                }

                $('.ipr-action-element-note a').attr('target','_blank');

                // Displaying the scale of passing the IPR as a percentage
                $('.percent-line').each(function () {
                    $(this).animate({num: parseInt($(this).attr('percent')) - 3}, {
                        duration: 2500,
                        step: function (num) {
                            $(this).parent(".percent-container").find('.percent-span').text((num + 3).toFixed(0));
                            $(this).css({
                                width: (num + 3).toFixed(0) + '%'
                            });
                        }
                    });
                });

                // Changing the color of the competence in the list of the left panel on hover
                let comBlockMapElements = document.querySelectorAll('.comp-block-map-element');
                for (var i = 0; i < comBlockMapElements.length; i++) {
                    let color = comBlockMapElements[i].getAttribute('data-color')
                    comBlockMapElements[i].onmouseover = function(event) {
                        this.querySelector('.comp-block-map-element-arrow').style.background = `${color}`;
                    }
                    comBlockMapElements[i].onmouseout = function(event) {
                        this.querySelector('.comp-block-map-element-arrow').style.background = '#FFFFFF';
                    }
                }

                BX.IPR.Detail.initFilterBtnEventHandler();
                BX.IPR.Detail.checkLocalFilterState();
                BX.IPR.Detail.initEventHandlers();
                BX.IPR.Detail.getComplete();
            });
        },

        initEventHandlers: function () {
            if (BX('ipr-period')) {
                BX.bindDelegate(
                    document.body, 'change', {id: 'ipr-period'},
                    function () {
                        let programDateCreated = document.querySelector('#program_date_created')
                        let arrayDateCreated = programDateCreated.value.split('.')

                        let selectedPeriod = Array.from(this.options)
                            .filter(option => option.selected)
                            .map(option => option.dataset.period)[0];

                        let periodId = this.value
                        let finishDate = new Date(arrayDateCreated[2], arrayDateCreated[1] - 1, arrayDateCreated[0]);

                        if (selectedPeriod !== undefined) {
                            finishDate.setMonth(Number(finishDate.getMonth()) + Number(selectedPeriod))

                            let finishDateTextNode = document.querySelector('#finish_date')
                            finishDateTextNode.innerHTML = finishDate.toLocaleDateString()

                            let iprFinishDateNode = document.querySelector('#ipr_finish_date')
                            iprFinishDateNode.value = finishDate.toLocaleDateString()

                            let newFinishDateValue = document.querySelector('#ipr_finish_date').value

                            let post = {
                                action: 'selectProgramPeriod',
                                programId: BX.IPR.Detail.programId,
                                programPeriodId: periodId,
                                finishDate: newFinishDateValue
                            }

                            BX.ajax({
                                url: BX.IPR.Detail.ajaxURL,
                                method: 'POST',
                                data: post,
                                async: true,
                            })
                        }
                    });
            }

            if (BX('change-next-program-template')) {

                BX.bind(BX('change-next-program-template'), 'click', function() {
                    BX.SidePanel.Instance.open(
                        `/company/personal/user/${BX.IPR.Detail.currentUserId}/ipr/${BX.IPR.Detail.programId}/edit-next-template/`,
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

            BX.bindDelegate(
                document.body, 'click', {className: 'event-canceled'},
                function () {

                    var eventCanceled = new BX.PopupWindow('warning-event-canceled', this, {
                        autoHide: true,
                        width: 300,
                        offsetTop: 1,
                        offsetLeft: 0,
                        lightShadow: true,
                        closeIcon: false,
                        closeByEsc: true,
                        angle: {"position": "top", "offset": 0},
                    });
                    eventCanceled.setContent('<span>' + BX.message("WARNING_EVENT_CANCELED") + '</span>');
                    eventCanceled.show();
                });

            BX.bindDelegate(
                document.body, 'click', {className: 'action-done'},
                function () {
                    var nodeInput = this;
                    var value;
                    if ($(this).is(':checked')) {
                        value = "Y";
                    } else {
                        value = "N";
                    }
                    var post = {};
                    post['userid'] =  BX.IPR.Detail.user_id;
                    post['ajax'] = "y";
                    post['action'] = "action_done";
                    post['action_id'] = $(this).data("id");
                    post['value'] = value;
                    post['date_to'] = this.getAttribute('action-date-to');

                    BX.ajax.post(BX.IPR.Detail.ajaxURL, post, data => {
                        data = JSON.parse(data);
                        let actionBlock = BX.findParent(nodeInput, {className: 'ipr-action-element'});
                        let notMarkedText = BX.findChild(actionBlock, {
                                "class": "not-marked-text"
                            },
                            true
                        );
                        let markedText = BX.findChild(actionBlock, {
                                "class": "marked-text"
                            },
                            true
                        );
                        let statusDetail = this.parentElement.parentElement.querySelector('.action-status-detailed')

                        if ("status" in data) {
                            BX.remove(notMarkedText);
                            BX.remove(markedText);
                            BX.removeClass(actionBlock, 'completed');
                            BX.removeClass(actionBlock, 'not-completed');
                            BX.addClass(actionBlock, data.status);
                            if (data.status == 'completed'){
                                let content = '<div class=\'marked-text\'>' + data['complited-date'].substring(0, 16) + '</div>';
                                statusDetail.insertAdjacentHTML('beforeend', content)
                            }
                        } else {
                            BX.removeClass(actionBlock, 'completed');
                            BX.removeClass(actionBlock, 'not-completed');
                            BX.remove(markedText);
                        }
                    });
                });

            BX.bindDelegate(
                document.body, 'click', {className: 'task-additional-alt'},
                function () {
                    $(this).toggleClass('opened');
                    $(this).parent('.task-additional-block').find('.task-options').slideToggle("fast");
                    $(this).parent('.task-additional-block').parent('.task-options-item-open-inner').find('.task-options').slideToggle("fast");

                    if ($(this).data("comp-id") !== undefined) {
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

                        var post = {};
                        post['userid'] =  BX.IPR.Detail.user_id;
                        post['ajax'] = "y";
                        post['action'] = "remember_comps";
                        post['comp_id'] = [];
                        post['comp_value'] = [];
                        post['comp_id'].push($(this).data("comp-id"));
                        post['comp_value'].push($(this).hasClass('opened'));

                        BX.ajax.post(BX.IPR.Detail.ajaxURL, post, function (data) {
                        });
                    }
                });

            BX.bindDelegate(
                document.body, 'click', {className: 'show-hide-link' },
                function() {
                    var comps = $('.comp-block .comp-title');

                    var textShow = BX.message('IPR_ALL_SHOW');
                    var textHide = BX.message('IPR_ALL_HIDE');

                    var post = {};
                    post['userid'] =  BX.IPR.Detail.user_id;
                    post['ajax'] = "y";
                    post['action'] = "remember_comps";
                    post['comp_id'] = [];
                    post['comp_value'] = [];

                    if ($(this).text() === textShow) {
                        $('.show-hide-link').text(textHide);
                        comps.addClass('opened');
                        $('.comp-block .task-openable-block').css('overflow', 'hidden').css('display', 'block');
                    } else {
                        $('.show-hide-link').text(textShow);
                        comps.removeClass('opened');
                        $('.comp-block .task-openable-block').css('overflow', 'hidden').css('display', 'none');
                    }

                    for (var i = 0; i < comps.length; i++) {
                        post['comp_id'].push($(comps[i]).data("comp-id"));
                        post['comp_value'].push($(comps[i]).hasClass('opened'));
                    }

                    BX.ajax.post(BX.IPR.Detail.ajaxURL, post, function (data) {});
                }
            );

            BX.bindDelegate(
                document.body, 'click', {className: 'points-comp-alt' },
                function() {
                    var comp_id = $(this).data("comp");

                    $("#points-list-"+comp_id).slideToggle("fast");
                    $(this).toggleClass('qwe');
                });

            BX.bindDelegate(
                document.body, 'click', {className: 'task-switcher'},
                function () {
                    var tab_id = $(this).data("id") + '-block';

                    $('.task-switcher').removeClass('task-switcher-selected');
                    $(this).addClass('task-switcher-selected');
                    $('.task-switcher-block').hide();
                    $('#' + tab_id).show();
                });

            BX.bindDelegate(
                document.body, 'click', {className: 'ipr_delete' },
                function() {
                    iprDelete = new BX.PopupWindow('ipr_delete_popup', '', {
                        autoHide : true,
                        titleBar: {content: BX.create("span", {html: BX.message('IPR_CONFIRM_ACTION'), 'props': {'className': 'popup-window-titlebar-text'}})},
                        offsetTop : 1,
                        lightShadow : true,
                        closeIcon : false,
                        closeByEsc : true,
                        overlay: true,
                        content: BX.message('IPR_DELETE_CONFIRM'),
                        buttons: [
                            new BX.PopupWindowButton({
                                text: BX.message('IPR_YES'),
                                className: "popup-window-button-blue",
                                events: {
                                    click: function(){
                                        let deleteForm = BX('ipr_delete_form');

                                        BX.ajax({
                                            url: deleteForm.getAttribute('action'),
                                            data: {
                                                'action': deleteForm.querySelector('input[name=action]').value,
                                                'ipr_id': deleteForm.querySelector('input[name=ipr_id]').value,
                                            },
                                            method: 'POST',
                                            async: true,
                                            onsuccess: function(data){}
                                        });

                                        BX.IPR.Detail.redirectToProgramList();
                                    }
                                }
                            }),
                            new BX.PopupWindowButton({
                                text: BX.message('IPR_NO'),
                                className: "webform-button-link-cancel",
                                events: {click: function(){
                                        this.popupWindow.destroy();
                                    }}
                            })
                        ]
                    });
                    iprDelete.show();
                });

            BX.bindDelegate(
                document.body, 'click', {className: 'event_link' },
                function() {
                    var event_id = $(this).data("event");
                    BX.SidePanel.Instance.open(eventURL + "?EVENT_ID="+event_id+"&date_from=" + eventDateFrom);
                });

            BX.bindDelegate(
                document.body,
                'click',
                {className: 'event-find-date' },
                function (event) {
                    const eventNode = event.target
                    const inputNode = eventNode.querySelector('input')
                    const eventId = eventNode.dataset.event

                    BX.SidePanel.Instance.open(
                        BX.IPR.Detail.ajaxURL,
                        {
                            width: 850,
                            requestMethod: 'POST',
                            requestParams: {
                                action: 'event_dates',
                                event_id: eventId,
                                programId: BX.IPR.Detail.programId,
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
                                    inputNode.value = sliderData.calEventDate
                                    inputNode.dataset.calevent = sliderData.calEventId

                                    BX.IPR.Detail.editActionDate(inputNode, 'event');

                                    slider.destroy()
                                }
                            }
                        }
                    )
                }
            )
        },

        initFilterBtnEventHandler: function () {
            let filterButtons = document.querySelectorAll('.ipr-filter__btn')

            filterButtons.forEach(btn => {
                btn.addEventListener("click", function () {
                    BX.IPR.Detail.selectFilterState(this)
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

            document.querySelectorAll('.ipr-action-element').forEach(el => {
                el.style.display = 'flex'
            })

            document.querySelectorAll('.ipr-action-subelement').forEach(el => {
                el.style.display = 'block'
            })
        },

        selectFilterState: function (btn) {
            let filterType = btn.dataset.filterType
            if (btn.classList.contains('selected')){
                btn.classList.remove('selected')

                BX.IPR.Detail.resetFilter()
                BX.IPR.Detail.removeLocalFilterState()

            } else {
                document.querySelectorAll('.ipr-filter__btn.selected').forEach(el => {
                    el.classList.remove('selected')
                })
                btn.classList.add('selected')

                BX.IPR.Detail.resetFilter()

                document.querySelectorAll('li.ipr-competencies__item').forEach(compBlock => {
                    let filterActionCounter = 0

                    compBlock.querySelectorAll('.ipr-action-element').forEach(act => {
                        if (act.hasAttribute('data-' + filterType)) {
                            act.style.display = 'flex'
                            filterActionCounter++
                        } else {
                            act.style.display = 'none'
                        }
                    })

                    compBlock.querySelectorAll('.ipr-action-subelement').forEach(act => {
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

                BX.IPR.Detail.saveLocalFilterState(filterType)
            }

            BX.IPR.Detail.compMaxHeight()
        },

        checkLocalFilterState: function () {
            let currentUserId = BX.IPR.Detail.currentUserId

            if (currentUserId > 0) {
                let curState = JSON.parse(localStorage.getItem('ithiveIprDetailProgramCardFilter'))
                if (curState === null) {
                    return
                }
                else if(typeof curState === 'object' && curState[currentUserId] != '' && curState[currentUserId] != null) {
                    let btnFilterState = document.querySelector('[data-filter-type="' + curState[currentUserId] + '"]')
                    if (btnFilterState) {
                        BX.IPR.Detail.selectFilterState(btnFilterState)
                    }
                }
            }
        },

        removeLocalFilterState: function () {
            let currentUserId = BX.IPR.Detail.currentUserId
            if (currentUserId > 0) {
                let curState = JSON.parse(localStorage.getItem('ithiveIprDetailProgramCardFilter'))
                if (typeof curState === 'object') {
                    delete curState[currentUserId]
                    localStorage.setItem('ithiveIprDetailProgramCardFilter', JSON.stringify(curState));
                }
            }
        },

        saveLocalFilterState: function (newFilterState) {
            let currentUserId = BX.IPR.Detail.currentUserId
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

        redirectToProgramList: function () {
            BX.SidePanel.Instance.getOpenSliders().forEach(slider => {
                slider.close();
            });
            window.location.href = '/university/dashboard/';
        },

        compMaxHeight: function() {
            document.querySelectorAll('.ipr-competencies__item.opened .ipr-competencies__wrap, .ipr-grades__item.opened .ipr-grades__wrap').forEach(function(elem) {
                elem.style.maxHeight = `${elem.scrollHeight}px`;
            })
        },

        editActionDate: function (inputNode, actionType) {
            const post = {
                action: 'editActionDate',
                actionType: actionType,
                dateValue: inputNode.value,
                actionId: inputNode.dataset.actionId
            }
            if (actionType === 'event') {
                post.calevent = inputNode.dataset.calevent
            }
            BX.ajax({
                url: BX.IPR.Detail.ajaxURL,
                data: post,
                method: 'POST',
                dataType: 'json',
                async: true,
                onsuccess: function(data){
                    let actionLabelDate = inputNode.parentNode
                    let actionElementCheck = actionLabelDate.closest('.ipr-action-element-check');
                    let labelTextEl = actionLabelDate.querySelector('div')
                    let labelTextElContent = ''

                    if (actionType === 'test') {
                        let actionNode = inputNode.closest('.ipr-action-content')
                        let courseInputDate = actionNode.querySelector('.ipr-action-element .choose-date')
                        if (courseInputDate.value !== '') {
                            let arCourseDateValues = courseInputDate.value.split('.')
                            let arTestDateValues = inputNode.value.split('.')
                            let currentCourseDate = new Date(arCourseDateValues[2], arCourseDateValues[1] - 1, arCourseDateValues[0]);
                            let currentTestDate = new Date(arTestDateValues[2], arTestDateValues[1] - 1, arTestDateValues[0]);

                            courseInputDate.value = inputNode.value
                            if (currentTestDate.getTime() > currentCourseDate.getTime()) {
                                BX.IPR.Detail.editActionDate(courseInputDate, 'course')
                            }
                        } else {
                            courseInputDate.value = inputNode.value
                            BX.IPR.Detail.editActionDate(courseInputDate, 'course')
                        }
                        labelTextElContent = inputNode.value.substring(0, 16)
                    } else if (actionType === 'event') {
                        if (!labelTextEl) {
                            BX.removeClass(actionLabelDate, 'event-find-date');
                            labelTextEl = actionLabelDate;
                        }

                        actionElementCheck.querySelector('.ipr-action-element-check-completed').classList.remove('keep')
                        labelTextElContent = '<a class="ipr-action-element-link action-label-date" target="_blank" href="/calendar/?EVENT_ID=' + inputNode.dataset.calevent + '">' + inputNode.value.substring(0, 16) + '</a>'
                        actionElementCheck.querySelector('.ipr-icon-mini.icon-mini-date-check.icon-event').classList.remove('icon-event')
                    } else {
                        actionLabelDate.classList.add('view')
                        actionElementCheck.querySelector('.ipr-action-element-check-completed').classList.remove('keep')
                        labelTextElContent = inputNode.value.substring(0, 16)
                    }

                    labelTextEl.innerHTML = labelTextElContent
                }
            });

        },

        editCourseDate: function (inputNode, courseDate) {
            let actionNode = inputNode.closest('.ipr-action-content')
            if (actionNode.querySelector('.ipr-action-subelement-area .ipr-action-subelement')) {
                alert(BX.message('WARNING_SELECT_DATE_FOR_COURSE'))
                return
            } else {
                BX.calendar({
                    node: inputNode.parentElement,
                    field: inputNode,
                    callback_after: () => {BX.IPR.Detail.editActionDate(inputNode, 'course')},
                    bTime: false,
                    bHideTime: false,
                    currentTime: courseDate
                })
            }
        },

        selectEventDate: function (eventInput) {
            let eventId = eventInput.dataset.event
            let id = eventInput.closest('label').id

            BX.IPR.Detail.findEventDates(eventId, id);
        },

        findEventDates: function (eventId, elementId, selected = '') {
            const post = {
                action: 'event_dates',
                event_id: eventId,
                element_id: elementId,
                selected: selected
            }

            if (BX.PopupWindowManager.isPopupExists('ipr_finder') ) {
                iprFinder.destroy();
            }

            BX.ajax.post(
                '/bitrix/components/ithive/ipr.edit/templates/.default/ajax.php',
                post,
                function (data) {
                    BX.IPR.Detail.showEventDateFinder(data, elementId);
                }
            );
        },

        showEventDateFinder: function (content, elementId) {
            let bindElement = document.getElementById(elementId);

            iprFinder = new BX.PopupWindow('ipr_finder', bindElement, {
                autoHide : true,
                offsetTop : 1,
                lightShadow : true,
                closeIcon : false,
                closeByEsc : true,
                overlay: false,
                angle: { "position": "top", "offset": 0 },
                buttons: [
                    new BX.PopupWindowButton({
                        text: BX.message("BTN_SELECT"),
                        className: "popup-window-button-accept",
                        events: {
                            click: function() {
                                let inputEventDate = bindElement.querySelector('.choose-date')
                                inputEventDate.dataset.calevent = BX('selected-event-id').value
                                inputEventDate.value = BX('selected-event-date').value.substring(0, 16)
                                BX.IPR.Detail.editActionDate(inputEventDate, 'event')

                                this.popupWindow.destroy()
                            }
                        }
                    }),
                    new BX.PopupWindowButton({
                        text: BX.message("BTN_CLOSE"),
                        className: "webform-button-link-cancel",
                        events: {
                            click: function() {
                                this.popupWindow.destroy()
                            }
                        }
                    })
                ]
            });

            iprFinder.setContent(content);
            iprFinder.show();
        },

        checkOpenSliders: function() {
            BX.SidePanel.Instance.openSliders.forEach(function(slider) {
                if (slider.url !== null && slider.url !== undefined) {
                    if (slider.url.indexOf('/ipr/show/') !== -1) {
                        slider.close();
                    }

                    if (slider.url.indexOf('/ipr/edit/') !== -1) {
                        let frame = slider.iframe;
                        let node = frame.parentNode.parentNode;
                        BX.style(node, 'width', parseInt(BX.style(node, 'width')) + 64 + 'px' );
                    }
                }
            })
        },

        getComplete: function() {
            let href = window.location.href;
            if (href.includes("?complete") && document.querySelector(".ipr-right__complete.finish")) {
                document.querySelector(".ipr-right__complete.finish").click();
            }
        }
    };

})();

