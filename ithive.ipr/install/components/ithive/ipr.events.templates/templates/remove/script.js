class IprEventsRemove {
    constructor(params) {
        this.eventId = params.eventId ?? false;
        this.iblockId = params.iblockId ?? false;

        this.iprOpen();

        if (this.eventId && this.iblockId) {
            this.remove();
        }
    }

    /**
     * Opens the development card in the slider
     */
    iprOpen() {
        let nodes = document.querySelectorAll(".ipr-events-delete__ipr");

        if (nodes.length > 0) {
            nodes.forEach(node => {
                node.addEventListener("click", (e) => {
                    e.preventDefault();

                    let url = node.getAttribute("href");

                    if (url) {
                        BX.SidePanel.Instance.open(url, {
                            cacheable: false,
                            width: 1600,
                        });
                    }
                });
            });
        }
    }

    /**
     * Ajax support for deleting an element
     */
    remove() {
        let $this = this,
            btn = document.getElementById("ipr-events-delete-confirm");

        if (btn) {
            btn.addEventListener("click", () => {
                BX.ajax.runComponentAction(
                    "ithive:ipr.events.templates",
                    "remove",
                    {
                        mode: "class",
                        data:  {
                            id: $this.eventId,
                            iblockId: $this.iblockId,
                        },
                    }
                ).then(function(response) {
                    let close = true,
                        reload = false,
                        sliderTop = BX.SidePanel.Instance.getTopSlider();

                    if (response.data) {
                        if (
                            (response.data.hasOwnProperty("access") && !response.data.access) ||
                            (response.data.hasOwnProperty("parameters") && !response.data.parameters)
                        ) {
                            if (!response.data.access) {
                                reload = true;
                                close = false;
                            }
                        }
                    }

                    if (reload) {
                        if (sliderTop) {
                            sliderTop.reload();
                        }
                    }

                    if (close) {
                        BX.SidePanel.Instance.postMessageTop(window, "remove", {});

                        if (sliderTop) {
                            sliderTop.destroy();
                        }
                    }
                });
            });
        }
    }
}
