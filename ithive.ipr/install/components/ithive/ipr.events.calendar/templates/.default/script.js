class IprCalendarCustom {
    constructor(params) {
        this.dates = params.dates;
        this.eventIds = params.eventIds.length > 0 ? params.eventIds.map(Number) : [];
        this.isEdit = params.isEdit;
        this.sectionIds = params.sectionIds.length > 0 ? params.sectionIds.map(Number) : [];
        this.calendarUrl = params.calendarUrl ?? "";
        this.loaderInterval = false;

        this.customEvents();
        this.observer();
    }

    /**
     * Tracks DOM changes
     */
    observer() {
        let $this = this;

        const mutObs = new MutationObserver(mutation => {
            let clones = mutation.reduce((acc, item) => {
                    if (
                        item.addedNodes.length > 0 && 
                        item.addedNodes[0].classList !== undefined && 
                        item.addedNodes[0].classList.contains("calendar-event-line-clone")
                    ) {
                        acc.push(item.addedNodes[0]);
                    }
                    return acc;
                }, []);

            if (clones.length > 0) {
                setTimeout(() => {
                    let popup = document.querySelector(".calendar-simple-view-popup"),
                        datetime = {};

                    if (popup) {
                        datetime = {
                            date: popup.querySelector(".calendar-field-datetime").value,
                            timeStart: popup.querySelector(".calendar-field-block-left .calendar-field-time").value,
                            timeEnd: popup.querySelector(".calendar-field-block-right .calendar-field-time").value,
                        };
                        popup.querySelector(".popup-window-close-icon").click();
                    }

                    if ($this.isEdit && $this.calendarUrl) {
                        BX.SidePanel.Instance.open($this.calendarUrl, {
                            cacheable: false,
                            width: 725,
                            requestMethod: "POST",
                            requestParams: {
                                DATE: datetime.date,
                                TIME_START: datetime.timeStart,
                                TIME_END: datetime.timeEnd
                            }
                        });
                    }
                }, 200);
            } else {
                $this.preloader();
                setTimeout(() => {
                    $this.deleteEv();
                }, 200);
                $this.preloader(true);
            }
        });

        mutObs.observe(document.querySelector(".calendar-main-container"), {childList: true, subtree: true});
    }

    /**
     * Custom calendar events
     */
    customEvents() {
        let $this = this;

        BX.addCustomEvent("onCalendarBeforeBuildViews", (event) => {
            event.forEach((e) => {
                if (
                    e.hasOwnProperty("entryController") &&
                    e.entryController.hasOwnProperty("calendar") &&
                    e.entryController.calendar.hasOwnProperty("sectionManager")
                ) {
                    let sectionManager = e.entryController.calendar.sectionManager;
                    sectionManager.hiddenSections = [];

                    if (sectionManager.sections.length > 0) {
                        if ($this.sectionIds.length > 0) {
                            sectionManager.hiddenSections = sectionManager.sections.reduce((acc, item) => {
                                if (!$this.sectionIds.includes(item.id)) {
                                    acc.push(item.id);
                                }
                                return acc;
                            }, []);
                        } else {
                            sectionManager.hiddenSections = sectionManager.sections.map(item => item.id);
                        }
                    }
                }
            });
        });

        BX.addCustomEvent("SidePanel.Slider:onDestroyComplete", (event) => {
            location.reload();
        });
    }

    /**
     * Removes unnecessary events (those that are not in the events)
     */
    deleteEv() {
        let entries = document.querySelectorAll(`[data-bx-calendar-entry]`);

        if (entries.length > 0) {
            entries.forEach((entry) => {
                let id = entry.dataset.bxCalendarEntry;

                if (id.includes("|")) {
                    let arrData = id.split("|", 2);
                    id = arrData[0];
                }
                
                if (!this.eventIds.includes(Number(id))) {
                    entry.remove();
                }
            });

            this.monthUpdate();
        }
    }

    /**
     * Adjusts the location of events in the calendar for the month
     */
    monthUpdate() {
        if (Object.keys(this.dates).length > 0) {
            for (const [month, values] of Object.entries(this.dates)) {
                for (const [day, items] of Object.entries(this.dates)) {
                    Object.entries(items).forEach(([key, arr]) => {
                        let i = 0,
                            top = 21 * i;

                        arr.forEach(id => {
                            let entry = document.querySelector(`.calendar-month-view [data-bx-calendar-entry="${id}"]`);
    
                            if (entry === null || entry === undefined) {
                                entry = document.querySelector(`.calendar-month-view [data-bx-calendar-entry^="${id}|"]`);
                            }
                            
                            if (entry) {
                                top = 21 * i;
                                entry.style.top = top + "px";
                                i++;
                            }
                        });
                    });
                }
            }
        }
    }

    /**
     * Preloader 
     * 
     * @param {boolean} hide 
     */
    preloader(hide = false) {
        clearInterval(this.loaderInterval);

        this.nodePreloader = document.getElementById("ithive-calendar-preloader");

        if (this.nodePreloader) {
            if (hide) {
                this.loaderInterval = setInterval(() => {
                    this.nodePreloader.style.display = "none";

                    if (document.querySelector(".calendar-main-container")) {
                        document.querySelector(".calendar-main-container").style.opacity = 1;
                    }
                }, 500);
            } else {
                if (document.querySelector(".calendar-main-container")) {
                    document.querySelector(".calendar-main-container").style.opacity = 1;
                }

                this.nodePreloader.style.display = "block";
            }
        }
    }
}