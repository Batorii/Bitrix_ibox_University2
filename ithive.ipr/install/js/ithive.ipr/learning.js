BX.namespace('BX.Controll.Learning');

BX.Controll.Learning = {

    init: function (params) {
        this.params = params;
        this.menuContainer = '';
        this.menuHeader = '';
        this.menuHeaderBurger = '';
        this.IthivelandingMenuOpen = false;
        var _this = this;

        if (BX('landing-menu-settings'))
        {
            this.headerBurgerMenu();
            BX('landing-menu-settings').addEventListener(
                'click',
                function (event){
                    _this.createSettingLandingViewMenu(event);
                }
            );
        }

        if(BX("landing-input-lesson-name")){
            BX('landing-input-lesson-name').addEventListener(
                'input',
                function (event){
                    _this.updateLessonName(event, _this.params);
                }
            );
        }
    },
    headerBurgerMenu: function () {
        this.mainTable = document.querySelector(".landing-mode-preview");
        this.slidingModeTimeoutId = 0;
        this.IthivelandingMenuOpen = BX.getCookie('IthivelandingMenuOpen');
        this.menuContainer = document.querySelector(".landing-mode-preview");

        if(this.menuContainer) {
            this.menuHeader = this.menuContainer.querySelector(".menu-items-header"),
                this.menuHeaderBurger = this.menuHeader.querySelector(".menu-switcher");
            if (this.IthivelandingMenuOpen === 'false' && this.mainTable) {
                BX.addClass(this.mainTable, "menu-collapsed-mode");
            }
            this.menuHeaderBurger
                .addEventListener('click', this.handleBurgerClick.bind(this));
        }
    },
    handleBurgerClick(open)
    {
        this.menuHeaderBurger.classList.add("menu-switcher-hover");

        this.toggle(open, function() {

            this.blockSliding();

            setTimeout(function() {
                this.menuHeaderBurger.classList.remove("menu-switcher-hover");

            }.bind(this), 100);

        }.bind(this));
    },
    blockSliding()
    {
        this.stopSliding()
    },

    stopSliding()
    {
        clearTimeout(this.slidingModeTimeoutId);
        this.slidingModeTimeoutId = 0;
    },

    toggle(flag, fn)
    {
        let leftColumn = BX("layout-left-column");

        if (!leftColumn)
        {
            return;
        }
        const isOpen = !this.mainTable.classList.contains('menu-collapsed-mode');

        if (flag === isOpen || this.mainTable.classList.contains('menu-animation-mode'))
        {
            return;
        }

        this.blockSliding();
        this.switchToSlidingMode(false, true);

        leftColumn.style.overflow = "hidden";
        this.mainTable.classList.add("menu-animation-mode", (isOpen ? "menu-animation-closing-mode" : "menu-animation-opening-mode"));

        (new BX.easing({
            duration: 300,
            start: {
                translateIcon: isOpen ? -100 : 0,
                translateText: isOpen ? 0 : -100,
                translateMoreBtn: isOpen ? 0 : -84,
                translateLicenseBtn: isOpen ? 0 : -100,
                heightLicenseBtn: 40,
                burgerMenuWidth: isOpen ? 33 : 0,
                sidebarWidth: isOpen ? 240 : 0, /* these values are duplicated in style.css as well */
                opacity: isOpen ? 100 : 0,
                opacityRevert: isOpen ? 0 : 100
            },
            finish: {
                translateIcon: isOpen ? 0 : -100,
                translateText: isOpen ? -100 : -18,
                translateMoreBtn: isOpen ? -84 : 0,
                translateLicenseBtn: isOpen ? -100 : 0,
                heightLicenseBtn: 0,
                burgerMenuWidth: isOpen ? 0 : 33,
                sidebarWidth: isOpen ? 0 : 240,
                opacity: isOpen ? 0 : 100,
                opacityRevert: isOpen ? 100 : 0
            },
            transition: BX.easing.makeEaseOut(BX.easing.transitions.quart),
            step: function (state)
            {
                leftColumn.style.width = state.sidebarWidth + "px";
                // this.menuContainer.style.width = state.sidebarWidth + "px";
                //this.menuHeaderBurger.style.width = state.burgerMenuWidth + "px";
                //  this.headerBurger.style.width = state.burgerMenuWidth + "px";

                var event = document.createEvent("Event");
                event.initEvent("resize", true, true);
                window.dispatchEvent(event);

            }.bind(this),
            complete: function ()
            {
                if (isOpen)
                {
                    this.isCollapsedMode = true;
                    BX.addClass(this.mainTable, "menu-collapsed-mode");
                    BX.setCookie('IthivelandingMenuOpen', false, {expires: 86400, path:"/"});
                }
                else
                {
                    this.isCollapsedMode = false;
                    BX.removeClass(this.mainTable, "menu-collapsed-mode");
                    BX.setCookie('IthivelandingMenuOpen', true, {expires: 86400, path:"/"});
                }

                BX.removeClass(
                    this.mainTable,
                    "menu-animation-mode menu-animation-opening-mode menu-animation-closing-mode"
                );

                var containers = [
                    this.menuHeaderBurger,
                    // this.headerBurger,
                    this.menuContainer
                ];

                containers.forEach(function(container) {
                    if (container)
                    {
                        container.style.cssText = "";
                    }
                });

                if (BX.type.isFunction(fn))
                {
                    fn();
                }

                var event = document.createEvent("Event");
                event.initEvent("resize", true, true);
                window.dispatchEvent(event);

            }.bind(this)
        })).animate();
    },
    switchToSlidingMode(enable, immediately)
    {
        if (enable === false)
        {
            this.stopSliding();

            if (BX.hasClass(this.mainTable, "menu-sliding-mode"))
            {
                if (immediately !== true)
                {
                    BX.addClass(this.mainTable, "menu-sliding-closing-mode");
                }

                BX.removeClass(this.mainTable, "menu-sliding-mode menu-sliding-opening-mode");
            }
        }
        else if (this.isCollapsedMode && !BX.hasClass(this.mainTable, "menu-sliding-mode"))
        {
            BX.removeClass(this.mainTable, "menu-sliding-closing-mode");

            if (immediately !== true)
            {
                BX.addClass(this.mainTable, "menu-sliding-opening-mode");
            }

            BX.addClass(this.mainTable, "menu-sliding-mode");
        }
    },
    deleteLesson: function (lessonId, courseId = 0) {

        BX.ajax.runAction(
            'ithive:ipr.LearningLanding.checkChildrenLessons',
            {
                data: {
                    'lessonId': lessonId,
                    'courseId': courseId,
                }
            },
        ).then(function (response) {

            BX.UI.Dialogs.MessageBox.show(
                {
                    message: (response.data == true)?BX.message('ITHIVE_LEARNING_LANDING_CONFIRM_MENU_ITEM_2'):BX.message('ITHIVE_LEARNING_LANDING_CONFIRM_MENU_ITEM_1'),
                    title: BX.message("ITHIVE_LEARNING_LANDING_CONFIRM_TITLE_MENU_ITEM_1"),
                    modal: true,
                    buttons: BX.UI.Dialogs.MessageBoxButtons.OK_CANCEL,
                    onOk: function(messageBox)
                    {
                        messageBox.close();
                        BX.ajax.runAction(
                            'ithive:ipr.LearningLanding.deleteLandingLesson',
                            {
                                data: {
                                    'lessonId': lessonId
                                }
                            },
                        ).then(function (response) {

                        });
                        BX.Controll.Learning.closeSlider();
                    },
                    onCancel: function(messageBox)
                    {
                        messageBox.close();
                    },
                }
            );
        });
    },
    createLesson: function (siteId, courseId = 0, lessonId = 0, REQUEST_URL) {
        let pageLesson = `/university/learning/lesson/${lessonId}/settings/${courseId}/?siteId=${siteId}&landingId=${courseId}&lessonId=${lessonId}&action=add`,
            getCurrentMenu =  BX.PopupMenu.getMenuById('popupMenuOptions');

        if (getCurrentMenu) {
            getCurrentMenu.close();
        }
        
        BX.SidePanel.Instance.open(pageLesson, {
            width: 610,
            cacheable: false,
            customLeftBoundary: 60,
            allowChangeHistory: false,
            events: {
                onClose: function onClose() {
                    window.location.href = REQUEST_URL;
                }
            }
        });
    },
    openSlider: function (URL, sef, event) {
        event.preventDefault();
        BX.SidePanel.Instance.open(URL, {
            cacheable: false,
            customLeftBoundary: 60,
            allowChangeHistory: true,
            events: {
                onClose: function onClose(event) {
                    const slider = event.getSlider();
                    if(slider && slider.url != window.location.pathname) {
                        window.location.href = slider.url;
                    }else if(sef){
                        window.location.href = sef;
                    }
                }
            }
        });
    },
    closeSlider: function (sef, event) {
        if(event) {
            event.preventDefault();
        }
        let slider = BX.SidePanel.Instance.getTopSlider();
        if (slider)
        {
            if(sef) {
                slider.url = BX.Uri.addParam(sef);
                slider.requestMethod = 'post';
                slider.setFrameSrc();
            }
            slider.close();
        }
    },
    createSettingLandingViewMenu: function (event) {
        event.preventDefault();
        var target = event.target || event.srcElement;
        let courseId = target.getAttribute('data-courseId');

        BX.ajax.runAction(
            'ithive:ipr.LearningLanding.getCurrentCourseDataByUrl',
            {
                data: {
                    'requestedPage': window.location.pathname
                }
            },
        ).then(function (response) {
            let landingSettingsButtons = [{
                onclick: function() {BX.Controll.Learning.createLesson(response.data.SITE_ID, courseId, response.data.LESSON_ID, response.data.REQUEST_URL)},
                text: BX.message('ITHIVE_LEARNING_LANDING_MENU_ITEM_2')
            },{
                onclick: function() {
                    BX.Controll.Learning.deleteLesson(response.data.LESSON_ID, courseId);
                },
                text: BX.message('ITHIVE_LEARNING_LANDING_MENU_ITEM_1')
            }];
            var menu = (
                BX.PopupMenu.getMenuById('landing-menu-settings') ||
                BX.Main.MenuManager.create({
                    id: 'landing-menu-settings',
                    bindElement: BX('landing-menu-settings'),
                    autoHide: true,
                    zIndex: 1200,
                    angle: true,
                    closeByEsc: true,
                    items: landingSettingsButtons
                })
            );
            menu.show();

        });
    },
    updateLessonName: function (event, data) {
        var target = event.target || event.srcElement;
        console.log(data);
        if(target) {
            BX.ajax.runAction(
                'ithive:ipr.LearningLanding.updateLesson',
                {
                    data: {
                        'lessonId': data.LESSON_ID,
                        'landingId': data.LANDING_ID,
                        'arData':  {
                            "NAME" : target.value
                        }
                    }
                },
            ).then(function (response) {

            });
        }
    },
    updateRelationLesson: function (lessonId, parentId = '', courseId = '') {
        BX.ajax.runAction(
            'ithive:ipr.LearningLanding.updateRelationLesson',
            {
                data: {
                    'checked_lesson_id':parentId,
                    'current_lesson_id':lessonId,
                    'courseId':courseId
                }
            },
        ).then(function (response) {
            BX.onCustomEvent(window, 'BX.Controll.Learning:updateRelationLesson', [response]);
            BX.SidePanel.Instance.reload();
        });

    }
};
