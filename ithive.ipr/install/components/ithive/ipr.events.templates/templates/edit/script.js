class IprEventsEdit {
    constructor(params) {
        this.inputEvents = ["input", "cut", "copy", "paste"];
        this.timer = false;
        this.calendarUrl = params.calendarUrl ?? "";
        this.events = params.events ?? [];
        this.eventId = params.id ?? 0;
        this.iblockId = params.iblockId ?? 0;
        this.offer = params.offer;
        this.remindList = params.remindList ?? [];
        this.locationList = params.locationList ?? [];
        this.sections = params.sections ?? false;
        this.sectionSelected = params.sectionSelected ?? "";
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
        this.template = "";

        if (document.createElement("template").content) {
            this.template = document.getElementById("ipr-events-edit-template");
        }

        this.tagSelectorInit();
        this.sectionInit();
        this.getEvents();
        this.locationEvents();
        this.numEvents();
        this.removeDialog();
        this.submit();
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
                    onAfterTagAdd: (event) => {
                        $this.error(document.getElementById(id), false);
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
     * Initializing select with partitions. Processing field changes
     */
    sectionInit() {
        this.domSectionId = document.getElementById("SECTION_ID");

        if (this.sections && this.domSectionId) {
            let options = [];

            for (let i in this.sections) {
                options.push({
                    value: Number(this.sections[i].ID),
                    label: this.sections[i].NAME
                });
            }

            this.select = new BX.Ui.Select({
                options,
                value: this.sectionSelected,
                isSearchable: true
            });

            this.select.subscribe("update", (e) => {
                this.sectionSelected = this.select.getValue();
            });

            this.select.renderTo(this.domSectionId);
        }
    }

    /**
     * Primary processing of linked events
     */
    getEvents() {
        this.linkEvent = document.getElementById("LINK_EVENT");

        if (Object.keys(this.events).length > 0 && this.linkEvent) {
            for (let id in this.events) {
                this.beforeEvent(id, this.events[id]);
            }
        }

        this.addEvent();
    }

    /**
     * Inserts an event into a custom tagselector
     *
     * @param {Number} id
     * @param {Object} event
     * {
     *  DATE_FROM => ...,
     *  DATE_FROM_LINK => {d.m.Y},
     *  FUTURE => true|false,
     *  URL => ...
     * }
     */
    beforeEvent(id, event = {}) {
        if (Object.values(event).length > 0 && this.template !== "") {
            let btn = this.linkEvent.querySelector(".ui-tag-selector-add-button"),
                item = this.template.content.cloneNode(true);

            item.querySelector(".ui-tag-selector-item").setAttribute("id", `re${id}`);

            item.querySelector(".ui-tag-selector-tag-title").textContent = event.DATE_FROM;
            item.querySelector(".ui-tag-selector-tag-title").setAttribute("href", event.URL);

            if (!event.FUTURE) {
                item.querySelector(".ui-tag-selector-item").classList.add("ipr-events-edit__tag-past");
            }

            let data = {id: id, from: event.DATE_FROM_LINK};
            item.querySelector(".ui-tag-selector-tag-content").addEventListener("click", e => {
                e.preventDefault();
                this.openEvent(data);
            });
            item.querySelector(".ui-tag-selector-tag-remove").addEventListener("click", e => this.removeEvent(id));

            btn.before(item);
        }
    }

    /**
     * The event of a click on remove in a custom tagselector
     *
     * @param {Number} id
     */
    removeEvent(id, modal = true) {
        let $this = this;

        if (modal) {
            this.delEvent = id;
            this.dialogRemove.showModal();
        } else {
            this.delEvent = 0;

            delete this.events[id];

            BX.ajax.runComponentAction(
                "ithive:ipr.events.templates",
                "removeEvent",
                {
                    mode: "class",
                    data:  {
                        id: document.querySelector(`[name="ID"]`).value,
                        eventId: id,
                        iblockId: $this.iblockId,
                        events: $this.events
                    },
                }
            ).then(function(response) {
                let remove = true;

                if (response.data) {
                    if (
                        (response.data.hasOwnProperty("access") && !response.data.access) ||
                        (response.data.hasOwnProperty("parameters") && !response.data.parameters)
                    ) {
                        if (!response.data.access) {
                            remove = false;
                        }
                    }
                }

                $this.dialogRemove.close();

                if (remove) {
                    BX.SidePanel.Instance.postMessageTop(window, "remove", {});
                    document.getElementById(`re${id}`).remove();
                }
            });
        }
    }

    /**
     * Opens the slider for adding a new event date
     */
    addEvent() {
        let $this = this,
            btn = document.querySelector(".ipr-events-edit__event-add");

        if (btn && this.calendarUrl !== "") {
            btn.addEventListener("click", () => {
                if (document.querySelector('[name="NAME"]').value === "") {
                    this.error(document.querySelector('[name="NAME"]'));
                } else {
                    this.error(document.querySelector('[name="NAME"]'), false);

                    BX.SidePanel.Instance.open(this.calendarUrl, {
                        requestMethod: "post",
                        requestParams: {
                            EVENT_ID: document.querySelector(`[name="ID"]`).value,
                            SECTION: this.sectionSelected,
                            NAME: document.querySelector(`[name="NAME"]`).value,
                            DESCRIPTION: document.querySelector(`[name="DETAIL_TEXT"]`).value,
                            HOST_ID: this.getSelectedItems("HOST"),
                            DURATION: document.querySelector(`[name="DURATION"]`).value,
                            REMIND: this.getSelectedItems("REMIND"),
                            PLACE_ID: document.querySelector(`[name="PLACE"]`).dataset.room ?? 0,
                            PLACE_NAME: document.querySelector(`[name="PLACE"]`).value ?? "",
                        },
                        allowChangeHistory: false,
                        cacheable: false,
                        width: 725
                    });
                }
            });
        }

        BX.addCustomEvent("SidePanel.Slider:onMessage", BX.delegate((e) => {
            if (e.eventId === "new-events") {
                if (e.data) {
                    let newEv = {
                        DATE_FROM: e.data.DATE_FROM,
                        DATE_FROM_LINK: e.data.DATE_FROM_LINK,
                        FUTURE: e.data.FUTURE,
                        URL: e.data.URL,
                    };
                    $this.events[e.data.EVENT_ID] = newEv;
                    $this.beforeEvent(e.data.EVENT_ID, newEv);
                }
            }
        }));
    }

    /**
     * Opens a calendar event in the slider
     *
     * @param {Object} params
     * {
     *  id: 1,
     *  from: {DATE_FROM_LINK = d.m.Y}
     * }
     */
    openEvent(params) {
        new window.parent.BX.Calendar.SliderLoader(params.id, {
            entryDateFrom: params.sfrom
        }).show();
    }

    /**
     * Events for the "Venue" field
     */
    locationEvents() {
        this.locationSelector = document.querySelector(".ipr-events-edit__place");
        this.dialogLocation = document.querySelector(".ipr-events-edit-rooms");
        this.dialogLocTop = 0;

        let $this = this;

        if (Object.keys(this.locationList).length > 0 && this.locationSelector && this.dialogLocation) {
            this.locationSelector.addEventListener("click", () => {
                if (this.dialogLocation.open) {
                    this.dialogLocTop = this.dialogLocation.scrollTop;
                    this.dialogLocation.close();
                } else {
                    this.dialogLocPostion();
                    this.dialogLocation.show();
                    this.dialogLocation.scrollTop = this.dialogLocTop;
                    this.dialogLocation.querySelectorAll(".ipr-events-edit-rooms__btn")[0].blur();
                }
            });

            this.inputEvents.forEach(ev => {
                this.locationSelector.addEventListener(ev, () => {
                    if (this.locationSelector.dataset.room !== "") {
                        this.locationSelector.dataset.room = "";
                    }
                });
            });

            document.querySelectorAll(".ipr-events-edit-rooms__btn").forEach(elem => {
                elem.addEventListener("click", () => {
                    this.locationSelector.value = elem.textContent.trim();
                    this.locationSelector.dataset.room = elem.dataset.id;

                    if (this.dialogLocation.querySelector(".ipr-events-edit-rooms__btn_selected")) {
                        this.dialogLocation.querySelector(".ipr-events-edit-rooms__btn_selected").classList.remove("ipr-events-edit-rooms__btn_selected");
                    }

                    elem.classList.add("ipr-events-edit-rooms__btn_selected");
                    this.dialogLocation.close();
                });
            });

            ["resize", "scroll"].forEach(ev => {
                window.addEventListener(ev, () => {
                    if (this.dialogLocation.open) {
                        this.dialogLocPostion();
                    }
                });
            });

            BX.addCustomEvent("SidePanel.Slider:onCloseByEsc", BX.delegate((e) => {
                if (document.querySelector("dialog[open]")) {
                    e.denyAction();
                    document.querySelector("dialog[open]").close();
                } else if (window.parent.document.querySelector("dialog[open]")) {
                    e.denyAction();
                    window.parent.document.querySelector("dialog[open]").close();
                }
            }));

            document.addEventListener("click", (e) => {
                if (
                    $this.dialogLocation.open && e.target !== $this.locationSelector &&
                    e.target !== $this.dialogLocation && !e.target.classList.contains("ipr-events-edit-rooms__btn")
                ) {
                    $this.dialogLocation.close();
                }
            });

        }
    }

    /**
     * Positioning the drop-down list for the "Venue" field
     */
    dialogLocPostion() {
        let positions = this.locationSelector.getBoundingClientRect(),
            bottom = Number(positions.bottom) + 2;

        this.dialogLocation.style.cssText = `
            top: ${bottom}px;
            left: ${positions.left}px;
            width: ${this.locationSelector.offsetWidth}px;
        `;
    }

    /**
     * Processing integer fields
     */
    numEvents() {
        let inputs = document.querySelectorAll(".ithive-events-edit-num");

        if (inputs.length > 0) {
            inputs.forEach(input => {
                this.inputEvents.forEach(ev => {
                    input.addEventListener(ev, () => {
                        clearInterval(this.timer);

                        this.timer = setInterval(() => {
                            input.value = this.validate(input.value);
                        }, 300);
                    });
                });
            });
        }
    }

    /**
     * Validation of integer fields
     *
     * @param {string} val
     * @return {Number / string}
     */
    validate(val) {
        clearInterval(this.timer);

        val = val.toString().replace(/[^0-9]/g, "");
        val = val.toString().replace(/\B(?=(\d{3})+(?!\d))/g, "");
        val = val ? Number(val) : "";

        return val;
    }

    /**
     * Processing a dialog confirming the deletion of an event
     */
    removeDialog() {
        let dialogRemove = document.querySelector(".ipr-events-edit__remove");
        this.dialogRemove = "";

        if (dialogRemove) {
            window.parent.document.querySelector(".side-panel-overlay").append(dialogRemove);
            this.dialogRemove = window.parent.document.querySelector(".ipr-events-edit__remove");

            window.parent.document.querySelector(".ipr-events-edit-remove__close").addEventListener("click", () => {
                this.dialogRemove.close();
            });

            window.parent.document.querySelector(".ipr-events-edit-remove__confirm").addEventListener("click", () => {
                this.removeEvent(this.delEvent, false);
            });
        }
    }

    /**
     * Checking and submitting the form
     */
    submit() {
        let $this = this;

        this.form = document.getElementById("form-events");

        if (this.form) {
            this.form.addEventListener("submit", (e) => {
                e.preventDefault();
                let error = false;

                if (document.querySelector(`[name="ACTIVE"]`)) {
                    let check = document.querySelector(`[name="ACTIVE"]`).checked,
                        host = this.getSelectedItems("HOST");

                    if (check && host.length <= 0) {
                        error = true;
                        this.error(document.getElementById("HOST"));
                    }
                }

                if (!this.sectionSelected) {
                    error = true;
                    this.error(document.getElementById("SECTION_ID"));
                } else if (document.querySelector('[name="NAME"]').value === "") {
                    error = true;
                    this.error(document.querySelector('[name="NAME"]'));
                }

                if (!error) {
                    let data = this.serializeForm(this.form);

                    BX.ajax.runComponentAction(
                        "ithive:ipr.events.templates",
                        "edit",
                        {
                            mode: "class",
                            data:  {
                                data: data,
                                iblockId: $this.iblockId,
                            },
                        }
                    ).then(function(response) {
                        let close = true,
                            sliderTop = BX.SidePanel.Instance.getTopSlider();

                        if (response.data) {
                            if (
                                (response.data.hasOwnProperty("access") && !response.data.access) ||
                                (response.data.hasOwnProperty("parameters") && !response.data.parameters)
                            ) {
                                if (!response.data.access) {
                                    close = false;
                                }
                            }
                        }

                        if (close) {
                            BX.SidePanel.Instance.postMessageTop(window, "remove", {});

                            if (sliderTop) {
                                sliderTop.destroy();
                            }
                        }
                    });
                }
            });
        }
    }

    /**
     * Form data enhancement
     *
     * @param {DocumentElement} formNode
     * @return {array}
     */
    serializeForm(formNode) {
        let { elements } = formNode,
            data = [];

        Array.from(elements).forEach((element) => {
            let { name, value } = element;

            if (name !== "" && !name.includes("competenceList") && !name.includes("competency")) {
                if (name === "ACTIVE") {
                    value = document.querySelector(`[name="ACTIVE"]`).checked ? "Y" : "N";
                } else if (name === "PLACE") {
                    if (document.querySelector(`[name="PLACE"]`).dataset.room !== "") {
                        value = "calendar_" + document.querySelector(`[name="PLACE"]`).dataset.room;
                    }
                }

                data[name] = value;
            }
        });

        let keys = Object.keys(this.entitySelectorList);

        if (keys.length > 0) {
            keys.forEach(key => {
                data[key] = this.getSelectedItems(key);
            });
        }

        data["LINK_EVENT"] = this.events;
        data["SECTION_ID"] = this.sectionSelected;

        let competencies = [],
            nodes = document.querySelectorAll('[name="competenceList[]"]');

        if (nodes) {
            nodes.forEach(node => {
                if (node.checked) {
                    let id = node.value,
                        select = document.querySelector(`[name="competency[${id}]"]`),
                        value = select.options[select.selectedIndex].value;
                    competencies.push({id: id, value: value});
                }
            });
        }

        data["COMPETENCIES"] = competencies;
        data["OFFER"] = this.offer;

        return data;
    }

    /**
     * Adding/removing an error class
     *
     * @param {DocumentElement} formNode
     * @param {bool} show
     */
    error(node, show = true) {
        if (node) {
            if (show) {
                node.classList.add("ipr-events-edit__warning");
            } else {
                node.classList.remove("ipr-events-edit__warning");
            }
        }
    }
}