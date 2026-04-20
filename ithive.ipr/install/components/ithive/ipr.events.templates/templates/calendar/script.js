class IprEventsCalendar {
    constructor(params) {
        this.step = Number(params.step);
        this.iblockId = params.iblockId ?? 0;

        if (this.step === 1) {
            this.sections = params.sections ?? [];
            this.elements = params.elements ?? [];
            this.selectList = {};
            this.selectedSection = 0;

            this.init();
        } else {
            this.inputEvents = ["input", "cut", "copy", "paste"];
            this.calendarUrl = params.calendarUrl ?? "";
            this.description = params.data.DESCRIPTION ?? "";
            this.defaultDate = params.data.DATE;
            this.defaultStart = params.data.TIME_START;
            this.defaultEnd = params.data.TIME_END;
            this.duration = params.data.DURATION ?? 0;
            this.eventId = params.id ?? 0;
            this.locationList = params.locationList ?? [];
            this.plannerData = params.plannerData;
            this.remindList = params.remindList ?? [];
            this.roomBusy = {};
            this.entitySelectorList = {};
            this.entitySelectorsParams = {
                HOST: {
                    multiple: false,
                    dialogOptions: {
                        id: "HOST",
                        context: "HOST",
                        enableSearch: true,
                        selectedItems: params.hostSelected ?? {},
                        entities: [
                            {
                                id: "user",
                                option: {
                                    inviteEmployeeLink: false,
                                    intranetUsersOnly: true,
                                }
                            },
                            {
                                id: "department"
                            }
                        ]
                    }
                },
                REMIND: {
                    multiple: true,
                    dialogOptions: {
                        id: "REMIND",
                        context: "REMIND",
                        enableSearch: true,
                        recentTabOptions: {visible: false},
                        selectedItems: params.remindSelected ?? {},
                        entities: [{id: "remind"}],
                        tabs: [{
                            id: "remind",
                            title: "",
                            itemOrder: {id: "asc"}
                        }],
                        items: this.remindList
                    }
                }
            };
            this.templateTimes = "";

            if (document.createElement("template").content) {
                this.templateTimes = document.getElementById("ipr-events-calendar-template-times");
            }

            this.add();

        }

        this.save();
    }

    /**
     * Initialization function for the first step
     */
    init() {
        this.selectInit();
    }

    /**
     * Initialization function for the two step
     */
    add() {
        this.tagSelectorInit();
        this.customSelect();
        this.checkFieldDate();
        this.plannerInit();
    }

    /**
     * Preparing data for BX.Ui.Select for the first step
     */
    selectInit() {
        this.sectionSelect = document.getElementById("SECTION");
        this.eventSelect = document.getElementById("EVENT_ID");
        this.arSelect = {
            SECTIONS: [],
            ELEMENTS: {
                ALL: []
            }
        };

        if (this.sectionSelect && this.sections) {
            for (let i in this.sections) {
                this.arSelect.SECTIONS.push({
                    value: Number(this.sections[i].ID),
                    label: this.sections[i].NAME
                });

                this.arSelect.ELEMENTS[i] = [];
            }

            this.selectList.SECTIONS = this.renderTo(this.arSelect.SECTIONS, this.sectionSelect);
            this.subscribe("SECTIONS");
        }

        if (this.eventSelect && this.elements) {
            Object.entries(this.elements).forEach(([key, arList]) => {
                for (let i in arList) {
                    let id = Number(arList[i].ID);

                    this.arSelect.ELEMENTS[key].push({
                        value: id,
                        label: arList[i].NAME
                    });
                    this.arSelect.ELEMENTS.ALL.push({
                        value: id,
                        label: arList[i].NAME,
                        section: Number(key)
                    });
                }
            });

            this.selectList.ELEMENTS = this.renderTo(this.arSelect.ELEMENTS.ALL, this.eventSelect);
            this.subscribe("ELEMENTS");
        }
    }

    /**
     * Rendering BX.Ui.Select
     *
     * @param {Object} options
     * @param {DocumentElement} node
     * @param {String / Number} value
     * @returns {BX.Ui.Select}
     */
    renderTo(options, node, value = "") {
        let select = new BX.Ui.Select({
            options: options,
            value: value,
            isSearchable: true,
        });

        select.renderTo(node);

        return select;
    }

    /**
     * Events for BX.Ui.Select
     *
     * @param {Number} id
     */
    subscribe(id) {
        if (id === "SECTIONS") {
            this.selectList.SECTIONS.subscribe("update", (e) => {
                let id = this.selectList.SECTIONS.getValue();

                if (this.selectList["ELEMENTS"] && this.arSelect.ELEMENTS[id]) {
                    if (Number(this.selectedSection) !== Number(id)) {
                        this.selectedSection = id;
                        this.selectList.ELEMENTS = this.renderTo(this.arSelect.ELEMENTS[id], this.eventSelect);
                        this.subscribe("ELEMENTS");
                    }
                }
            });
        } else if (id === "ELEMENTS") {
            this.selectList.ELEMENTS.subscribe("update", (e) => {
                let id = this.selectList.ELEMENTS.getValue();

                if (this.selectList["SECTIONS"]) {
                    let element = this.arSelect.ELEMENTS.ALL.find((item) => {
                        return Number(item.value) === Number(id);
                    });

                    if (Number(this.selectedSection) !== Number(element.section)) {
                        this.selectedSection = element.section;
                        this.selectList.SECTIONS.setValue(element.section);
                        this.selectList.ELEMENTS = this.renderTo(this.arSelect.ELEMENTS[element.section], this.eventSelect, id);
                        this.subscribe("ELEMENTS");
                    }
                }
            });
        }
    }

    /**
     * Failed to initialize tagselector
     */
    tagSelectorInit() {
        let $this = this;

        for (let id in this.entitySelectorsParams) {
            let tagSelector = new BX.UI.EntitySelector.TagSelector({
                id: id,
                multiple: this.entitySelectorsParams[id].multiple,
                dialogOptions: this.entitySelectorsParams[id].dialogOptions,
                events: {
                    onAfterTagAdd: function (event) {
                        if (id === "HOST") {
                            $this.updatePlanner("HOST");
                            document.getElementById("HOST").classList.remove("ipr-events-calendar__warning");
                        }
                    }
                }
            });

            tagSelector.renderTo(document.getElementById(id));
            this.entitySelectorList[id] = tagSelector;
        }
    }

    /**
     * Get selected id list from tagSelector
     *
     * @param tagSelectorId
     * @returns {*}
     */
    getSelectedItems(tagSelectorId) {
        if (this.entitySelectorList[tagSelectorId] && typeof this.entitySelectorList[tagSelectorId] === "object") {
            let selectedItems = this.entitySelectorList[tagSelectorId].getTags();
            return selectedItems.map(function (item) {
                return item.id;
            });
        }
    }

    /**
     * Events for the "Venue", "Time start", "Time end" field
     */
    customSelect() {
        // place
        this.locationSelector = document.querySelector(".ipr-events-calendar__place");
        this.dialogLocation = document.querySelector(".ipr-events-rooms");
        this.dialogLocTop = 0;
        // time start & time end
        this.timeStartSelector = document.getElementById("TIME_START");
        this.timeEndSelector = document.getElementById("TIME_END");
        this.dialogTimes = document.querySelector(".ipr-events-times");
        this.openTimes = "";
        this.timeStartTop = 0;
        this.timeEndTop = 0;

        let $this = this;

        // place
        if (Object.keys(this.locationList).length > 0 && this.locationSelector && this.dialogLocation) {
            this.locationSelector.addEventListener("click", () => {
                if (this.dialogLocation.open) {
                    this.dialogLocTop = this.dialogLocation.scrollTop;
                    this.dialogLocation.close();
                } else {
                    this.dialogPostion(this.locationSelector, this.dialogLocation);
                    this.dialogLocation.show();
                    this.dialogLocation.scrollTop = this.dialogLocTop;
                    this.dialogLocation.querySelectorAll(".ipr-events-rooms__btn")[0].blur();
                }
            });

            this.inputEvents.forEach(ev => {
                this.locationSelector.addEventListener(ev, () => {
                    if (this.locationSelector.dataset.room !== "") {
                        this.locationSelector.dataset.room = "";
                        this.updatePlanner("PLACE");
                    }
                });
            });

            document.querySelectorAll(".ipr-events-rooms__btn").forEach(elem => {
                elem.addEventListener("click", () => {
                    this.locationSelector.value = elem.textContent.trim();
                    this.locationSelector.dataset.room = elem.dataset.id;
                    this.updatePlanner("PLACE");

                    if (this.dialogLocation.querySelector(".ipr-events-rooms__btn_selected")) {
                        this.dialogLocation.querySelector(".ipr-events-rooms__btn_selected").classList.remove("ipr-events-rooms__btn_selected");
                    }

                    elem.classList.add("ipr-events-rooms__btn_selected");
                    this.dialogLocTop = this.dialogLocation.scrollTop;
                    this.dialogLocation.close();
                });
            });
        }

        // time start & time end
        if (this.timeStartSelector && this.timeEndSelector) {
            this.getLocale();

            let nodes = [this.timeStartSelector, this.timeEndSelector];

            this.inputEvents.forEach(ev => {
                if (ev === "input") {
                    ev = "change";
                }

                nodes.forEach(node => {
                    node.addEventListener(ev, () => {
                        let id = node.getAttribute("id");

                        if (node.value !== "") {
                            node.value = this.formatTime(node.value);
                        } else {
                            if (id === "TIME_START") {
                                node.value = this.defaultStart;
                            } else {
                                node.value = this.defaultEnd;
                            }
                        }

                        this.checkDate(id);
                    });
                });
            });

            nodes.forEach(node => {
                node.addEventListener("click", () => {
                    if (this.openTimes !== node.getAttribute("id")) {
                        this.openTimes = node.getAttribute("id");
                        this.dialogTimes.close();

                        if (!this.dialogTimes.open) {
                            this.dialogPostion(node, this.dialogTimes);
                            this.createContentDialog(this.openTimes);
                            this.dialogTimes.show();

                            if (this.openTimes === "TIME_START") {
                                this.dialogTimes.scrollTop = this.timeStartTop;
                            } else {
                                this.dialogTimes.scrollTop = this.timeEndTop;
                            }
                        } else {
                            if (this.openTimes === "TIME_START") {
                                this.timeStartTop = this.dialogTimes.scrollTop;
                            } else {
                                this.timeEndTop = this.dialogTimes.scrollTop;
                            }

                            this.dialogTimes.close();
                        }
                    } else {
                        if (this.dialogTimes.open) {
                            this.dialogTimes.close();
                        } else {
                            this.createContentDialog(this.openTimes);
                            this.dialogTimes.show();
                        }
                    }
                });
            });
        }

        // all: place, time start, time end
        ["resize", "scroll"].forEach(ev => {
            window.addEventListener(ev, () => {
                if (this.dialogLocation && this.dialogLocation.open) {
                    this.dialogPostion(this.locationSelector, this.dialogLocation);
                }

                if (this.dialogTimes && this.dialogTimes.open) {
                    this.dialogPostion(document.getElementById(this.openTimes), this.dialogTimes);
                }
            });
        });

        BX.addCustomEvent("SidePanel.Slider:onCloseByEsc", BX.delegate(function (e) {
            if ($this.dialogLocation && $this.dialogLocation.open) {
                e.denyAction();
                $this.dialogLocation.close();
            }

            if ($this.dialogTimes && $this.dialogTimes.open) {
                e.denyAction();
                $this.dialogTimes.close();
            }
        }));

        document.addEventListener("click", (e) => {
            if (
                $this.dialogLocation && $this.dialogLocation.open && e.target !== $this.locationSelector &&
                e.target !== $this.dialogLocation && !e.target.classList.contains("ipr-events-rooms__btn")
            ) {
                $this.dialogLocation.close();
            }

            if (
                $this.dialogTimes && $this.dialogTimes.open && e.target !== document.getElementById(this.openTimes) &&
                e.target !== $this.dialogTimes && !e.target.classList.contains("ipr-events-times__btn")
            ) {
                $this.dialogTimes.close();
            }
        });
    }

    /**
     * Positioning the drop-down list for the "Venue" field
     */
    dialogPostion(node, dialog) {
        let positions = node.getBoundingClientRect(),
            bottom = Number(positions.bottom) + 2;

        dialog.style.cssText = `
            top: ${bottom}px;
            left: ${positions.left}px;
            width: ${node.offsetWidth}px;
        `;
    }

    /**
     * Generates time options
     *
     * @param {string} startTime
     * @returns {array}
     */
    generateAvailableTimes(startTime = "00:00") {
        let availableTimes = [],
            split = startTime.split(":");

        if (split[1] !== "00" && split[1] !== "30") {
            availableTimes.push(startTime);

            if (Number(split[1]) < 30) {
                startTime = `${split[0]}:30`;
            } else {
                let hour = Number(split[0]) + 1;

                if (Number(hour) > 9) {
                    startTime = `${hour}:00`;
                } else {
                    startTime = `0${hour}:00`;
                }
            }
        }

        let start = new Date(`2000-01-01 ${startTime}`);

        for (let i = 0; i <= 48; i++) {
            let endTime = new Date(start);
            endTime.setMinutes(start.getMinutes() + i * 30);

            let formattedTime = endTime.toLocaleTimeString(this.locale, {hour: "2-digit", minute: "2-digit"});
            availableTimes.push(formattedTime);

            if (
                (formattedTime === "23:30" && startTime === "00:00") ||
                (formattedTime === "00:00" && startTime !== "00:00" && availableTimes.length > 0)
            ) {
                break;
            }
        }

        return availableTimes;
    }

    /**
     * Gets the user's locale
     */
    getLocale() {
        let userLocale = navigator.language || navigator.userLanguage,
            localeParts = userLocale.split("-");
        this.locale = userLocale;

        if (localeParts.length > 1) {
            this.locale = localeParts[0] + "-" + localeParts[1];
        }
    }

    /**
     * Generates the content of the time selection dialog box
     *
     * @param {string} id
     */
    createContentDialog(id) {
        if (this.templateTimes !== "") {
            let times = this.generateAvailableTimes(),
                selected = this.timeStartSelector.value;

            if (id === "TIME_END") {
                let val = this.timeStartSelector.value ?? "00:00";
                times = this.generateAvailableTimes(val);
                selected = this.timeEndSelector.value;
            }

            if (this.dialogTimes.querySelectorAll("button")) {
                this.dialogTimes.querySelectorAll("button").forEach(btn => {
                    btn.remove();
                });
            }

            if (times.length > 0) {
                times.forEach(time => {
                    let item = this.templateTimes.content.cloneNode(true);
                    item.querySelector("button").textContent = time;

                    if (time === selected) {
                        item.querySelector("button").classList.add("ipr-events-times__btn_selected");
                    }

                    item.querySelector("button").addEventListener("click", event => this.saveTime(time));

                    this.dialogTimes.append(item);
                });
            }
        }
    }

    /**
     * Saves the selected time
     * @param {string} time
     */
    saveTime(time) {
        document.getElementById(this.openTimes).value = time;
        this.dialogTimes.close();
        this.checkDate(this.openTimes);
    }

    /**
     * Formats the time entered by the user
     *
     * @param {string} value
     * @returns {string}
     */
    formatTime(value) {
        let cleanedValue = value.replace(/[^0-9]/g, "");

        if (cleanedValue.length === 1) {
            cleanedValue = `0${cleanedValue}00`;
        } else if (cleanedValue.length === 2) {
            cleanedValue = `${cleanedValue}00`;
        } else if (cleanedValue.length === 3) {
            cleanedValue = `0${cleanedValue}`;
        } else if (cleanedValue.length > 4) {
            cleanedValue = cleanedValue.slice(0, 4);
        }

        let hours = parseInt(cleanedValue.slice(0, 2), 10);
        let minutes = parseInt(cleanedValue.slice(2, 4), 10);

        if (hours < 0) {
            hours = 0;
        } else if (hours > 23) {
            hours = 23;
        }

        if (minutes < 0 || minutes > 59) {
            minutes = 0;
        }

        let formattedTime = `${hours.toString().padStart(2, "0")}:${minutes.toString().padStart(2, "0")}`;

        return formattedTime;
    }

    /**
     * Formats the date entered by the user
     *
     * @param {string} value
     * @returns {string}
     */
    formatDate(value) {
        if (Date.parse(value) !== NaN) {
            if (!BX.parseDate(value)) {
                let cleanedValue = value.replace(/[^0-9]/g, ""),
                    separator = this.dateFormat.includes(".") ? "." : "/";

                if (cleanedValue.length === 8) {
                    value = cleanedValue.substring(0, 2) + separator + cleanedValue.substring(2, 4) + separator + cleanedValue.substring(4);
                } else if (cleanedValue.length === 7) {
                    value = cleanedValue.substring(0, 2) + separator + cleanedValue.substring(2, 3) + separator + cleanedValue.substring(3);
                } else if (cleanedValue.length === 6) {
                    value = cleanedValue.substring(0, 1) + separator + cleanedValue.substring(1, 2) + separator + cleanedValue.substring(2);
                } else if (cleanedValue.length === 4) {
                    value = cleanedValue.substring(0, 2) + separator + cleanedValue.substring(2) + separator + new Date().getFullYear();
                } else {
                    value = (new Date().getMonth() + 1) + "/" + new Date().getDate() + "/" + +new Date().getFullYear();
                }
            }

            let newDate = BX.parseDate(value),
                date = `${newDate.getDate()}`,
                month = `${Number(newDate.getMonth()) + 1}`,
                year = newDate.getFullYear();

            if (date.length === 1) {
                date = "0" + date;
            }

            if (month.length === 1) {
                month = "0" + month;
            }

            value = this.dateFormat.replace(/d/g, date);
            value = value.replace(/m/g, month);
            value = value.replace(/Y/g, year);
            value = value.replace(/y/g, year);

            return value;
        } else {
            return BX.date.format(this.dateFormat, new Date());
        }
    }

    /**
     * Checks the time range and adjusts if necessary
     *
     * @param {string} id
     */
    checkDate(id) {
        let start = this.timeStartSelector.value ?? "00:00",
            end = this.timeEndSelector.value ?? "23:30";
        let dateStart = new Date(`2000-01-01 ${start}`),
            dateEnd = new Date(`2000-01-01 ${end}`);

        if (dateStart > dateEnd) {
            let newDate = new Date(new Date(`2000-01-01 ${start}`).getTime() + Number(this.duration) * 60000),
                isSameDay = (new Date(`2000-01-01 ${start}`).setHours(0, 0, 0, 0) === newDate.setHours(0, 0, 0, 0));

            if (id === "TIME_END") {
                newDate = new Date(new Date(`2000-01-01 ${end}`).getTime() - Number(this.duration) * 60000);
                isSameDay = (new Date(`2000-01-01 ${end}`).setHours(0, 0, 0, 0) === newDate.setHours(0, 0, 0, 0));
            }

            if (isSameDay) {
                newDate = new Date(new Date(`2000-01-01 ${start}`).getTime() + Number(this.duration) * 60000);

                if (id === "TIME_END") {
                    newDate = new Date(new Date(`2000-01-01 ${end}`).getTime() - Number(this.duration) * 60000);
                }

                let hours = newDate.getHours(),
                    minutesResult = newDate.getMinutes();

                if (hours.length === 1) {
                    hours = `0${hours}`;
                }

                if (id === "TIME_END") {
                    this.timeStartSelector.value = `${hours}:${minutesResult.toString().padStart(2, "0")}`;
                } else {
                    this.timeEndSelector.value = `${hours}:${minutesResult.toString().padStart(2, "0")}`;
                }
            } else {
                if (id === "TIME_END") {
                    this.timeStartSelector.value = "00:00";
                } else {
                    this.timeEndSelector.value = "00:00";
                }
            }
        }

        this.updatePlanner(id);
    }

    /**
     * Checks and formats the date when manually changed
     */
    checkFieldDate() {
        let node = document.getElementById("DATE");

        this.inputEvents.forEach(ev => {
            if (ev === "input") {
                ev = "change";
            }

            node.addEventListener(ev, () => {
                if (node.value !== "") {
                    node.value = this.formatDate(node.value);
                } else {
                    node.value = BX.date.format(this.dateFormat, new Date());
                }

                this.updatePlanner("DATE");
            });
        });
    }

    /**
     * Initializing the planner
     */
    plannerInit() {
        let $this = this;
        this.plannerData.CONFIG["id"] = "ipr-planner";
        this.planner = new CalendarPlanner(this.plannerData.CONFIG, this.plannerData.PARAMS);
        this.roomBusy = this.plannerData.PARAMS.data.accessibility[2] ?? [];
        this.dateFormat = this.planner.DATE_FORMAT;
        this.timeFormat = this.planner.TIME_FORMAT_SHORT;

        this.planner.Show();

        setTimeout(function () {
            document.querySelector(".calendar-planner-timeline-selector").style.display = "block";
        }, 300);

        this.plannerWidth();

        window.addEventListener("resize", () => {
            this.plannerWidth();
        });
        BX.addCustomEvent("OnCalendarPlannerSelectorChanged", BX.delegate((e) => {
            document.getElementById("DATE").value = BX.date.format($this.dateFormat, e.dateFrom);
            document.getElementById("TIME_START").value = BX.date.format($this.timeFormat, e.dateFrom);
            document.getElementById("TIME_END").value = BX.date.format($this.timeFormat, e.dateTo);
        }));
    }

    /**
     * Updates the planner
     *
     * @param {string} type
     */
    updatePlanner(type = "HOST") {
        let $this = this,
            host = 0,
            room = document.querySelector(`[name="PLACE"]`).dataset.room ?? 0,
            roomName = (Number(room) > 0) ? document.querySelector(`[name="PLACE"]`).value : "",
            date = document.querySelector(`[name="DATE"]`).value,
            timeStart = document.querySelector(`[name="TIME_START"]`).value,
            timeEnd = document.querySelector(`[name="TIME_END"]`).value;

        let selected = this.getSelectedItems("HOST");

        if (selected.length > 0) {
            host = selected[0];
        }

        if (type === "DATE" || type === "TIME_START" || type === "TIME_END") {
            let data = {
                from: `${date} ${timeStart}`,
                to: `${date} ${timeEnd}`,
                updateScaleType: false,
                animation: false,
                updateScaleLimits: true,
                focus: true,
                fullDay: false,
            };


            let dateFormated = BX.date.format("m/d/Y", date),
                startLimit = new Date(new Date(`${dateFormated} ${timeStart}`).getTime() - 7 * 24 * 60 * 60000),
                endLimit = new Date(new Date(`${dateFormated} ${timeEnd}`).getTime() + 13 * 7 * 24 * 60 * 60000),
                startFormated = BX.date.format(this.planner.DATETIME_FORMAT, startLimit),
                endFormated = BX.date.format(this.planner.DATETIME_FORMAT, endLimit);

            if (
                Date.parse(`${dateFormated} ${timeStart}`) >= Date.parse(this.plannerData.CONFIG.scaleDateFrom) &&
                Date.parse(`${dateFormated} ${timeEnd}`) <= Date.parse(this.plannerData.CONFIG.scaleDateTo)
            ) {
                this.planner.UpdateSelector(data);
            } else {
                delete this.planner;
                document.querySelector(".calendar-planner-main-container").remove();

                this.plannerData.CONFIG.scaleDateFrom = startFormated;
                this.plannerData.CONFIG.scaleDateTo = endFormated;
                this.plannerData.PARAMS.selector.from = data.from;
                this.plannerData.PARAMS.selector.to = data.to;

                this.plannerInit();
                let height = (Number(host) > 0 && Number(room) > 0) ? 139 : 110;
                this.planner.ResizePlannerHeight(height, true);
            }
        }

        BX.ajax.runComponentAction(
            "ithive:ipr.events.templates",
            "entries",
            {
                mode: "class",
                data: {
                    data: {
                        USER_ID: Number(host),
                        PLACE_ID: Number(room),
                        PLACE_NAME: roomName,
                        DATETIME_START: `${date} ${timeStart}`,
                        DATETIME_END: `${date} ${timeEnd}`,
                    }
                },
            }
        ).then(function (response) {
            if (response.data) {
                $this.planner.ClearAccessibilityData();
                $this.roomBusy = response.data.ACCESSIBILITY[2] ?? [];
                $this.planner.UpdateData({accessibility: response.data.ACCESSIBILITY, entries: response.data.ENTRIES});
                $this.planner.CheckSelectorStatus();
            }
        });

    }

    /**
     * Checks for the employment of the meeting room
     */
    busy() {
        let some = false;

        if (!this.planner.selectorIsFree) {
            if (this.roomBusy.length > 0) {
                let date = document.getElementById("DATE").value,
                    timeStart = document.getElementById("TIME_START").value,
                    timeEnd = document.getElementById("TIME_END").value;

                let start = Date.parse(`${this.convertDate(date)}T${timeStart}`),
                    end = Date.parse(`${this.convertDate(date)}T${timeEnd}`);

                some = this.roomBusy.some((obj) => {
                    let s = Date.parse(this.convertDateTime(obj.dateFrom)),
                        e = Date.parse(this.convertDateTime(obj.dateTo));
                    if (
                        (start < e && end > s) ||
                        (s < end && e > start)
                    ) {
                        return true;
                    } else {
                    }
                });
            }
        }
        return some;
    }

    /**
     * Function to convert date to YYYY-MM-DD format
     */
    convertDate(date) {
        let [day, month, year] = date.split(".");
        return `${year}-${month}-${day}`;
    }

    /**
     * Function to convert string to YYYY-MM-DDTHH:MM:SS format
     */
    convertDateTime(dateTime) {
        let [date, time] = dateTime.split(" ");
        return `${this.convertDate(date)}T${time}`;
    }

    /**
     * Adjusts the width of the glider
     */
    plannerWidth() {
        let classes = ["calendar-planner-wrapper", "calendar-planner-main-container"],
            wrap = document.querySelector(".ui-page-slider-wrapper");

        classes.forEach(cl => {
            if (document.querySelector(`.${cl}`)) {
                document.querySelector(`.${cl}`).style.width = Number(wrap.offsetWidth) - 80 + "px";
            }
        });
    }

    /**
     * Sending the form
     */
    save() {
        this.form = document.getElementById("form-calendar");

        if (this.form) {
            this.form.addEventListener("submit", (e) => {
                if (this.step === 1) {
                    if (!this.checkStepOne()) {
                        e.preventDefault();
                    } else {
                        this.form.submit();
                    }
                } else {
                    e.preventDefault();

                    if (this.checkStepTwo()) {
                        let data = {
                            ID: document.getElementById("ID").value,
                            IBLOCK_ID: this.iblockId,
                            SECTION_ID: document.getElementById("SECTION_ID").value,
                            NAME: document.getElementById("NAME").value,
                            DESCRIPTION: this.description,
                            HOST: this.getSelectedItems("HOST")[0],
                            PLACE_ID: document.querySelector('[name="PLACE"]').dataset.room ?? 0,
                            PLACE_NAME: document.querySelector('[name="PLACE"]').value ?? "",
                            REMIND: this.getSelectedItems("REMIND"),
                            DATE: document.getElementById("DATE").value ?? BX.date.format(this.dateFormat, new Date()),
                            TIME_START: document.getElementById("TIME_START").value ?? BX.date.format(this.timeFormat, new Date()),
                            TIME_END: document.getElementById("TIME_END").value ?? BX.date.format(this.timeFormat, new Date(new Date().getTime() + Number(this.duration) * 60000)),
                        };

                        BX.ajax.runComponentAction(
                            "ithive:ipr.events.templates",
                            "addEvent",
                            {
                                mode: "class",
                                data: {
                                    data: data
                                },
                            }
                        ).then(function (response) {
                            if (response.data) {
                                if (response.data.room) {
                                    document.querySelector(".ipr-events-calendar__alert_danger").classList.remove("ipr-events-calendar__alert_hidden");
                                } else {
                                    BX.SidePanel.Instance.postMessageAll(window, "new-events", response.data);
                                    BX.SidePanel.Instance.getTopSlider().destroy();
                                }
                            }
                        });
                    }
                }
            })
        }
    }

    /**
     * Checking the form data for step 1
     *
     * @returns {bool}
     */
    checkStepOne() {
        let s = this.selectList.SECTIONS.getValue(),
            e = this.selectList.ELEMENTS.getValue();

        if (!s) {
            this.sectionSelect.querySelector(".ui-select").classList.add("ui-ctl-warning");
        }

        if (!e) {
            this.eventSelect.querySelector(".ui-select").classList.add("ui-ctl-warning");
        }

        if (!s || !e) {
            return false;
        }

        document.querySelector(`[name="SECTION"]`).value = s;
        document.querySelector(`[name="EVENT_ID"]`).value = e;

        return true;
    }

    /**
     * Checking the form data for step 2
     *
     * @returns {bool}
     */
    checkStepTwo() {
        let selected = this.getSelectedItems("HOST"),
            check = true;

        if (selected.length === 0) {
            document.getElementById("HOST").classList.add("ipr-events-calendar__warning");
            check = false;
        }

        if (this.busy()) {
            document.querySelector(".ipr-events-calendar__alert_danger").classList.remove("ipr-events-calendar__alert_hidden");
            check = false;
        } else {
            document.querySelector(".ipr-events-calendar__alert_danger").classList.add("ipr-events-calendar__alert_hidden");
        }

        return check;
    }
}