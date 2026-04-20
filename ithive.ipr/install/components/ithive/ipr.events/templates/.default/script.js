BX.namespace("BX.IPREventsTemplates");

BX.IPREventsTemplates = {
    eventOpen() {
        new IprCalendarEvents({
            selector: "[data-event-id]",
            dataId: "event-id",
            dataFrom: "event-from",
        });
    },

    openTemplate: function() {
        let nodes = document.querySelectorAll(".ipr-events-show");
        
        if (nodes.length > 0) {
            nodes.forEach(node => {
                node.addEventListener("click", (e) => {
                    e.preventDefault();

                    let url = node.getAttribute("href"),
                        width = url.includes("/edit") ? 1570 : 725,
                        cache = url.includes("/edit") ? true : false;

                    if (url) {
                        BX.SidePanel.Instance.open(url, {
                            cacheable: cache,
                            width: width,
                        });
                    }
                });
            });
        }
    },

    gridReload: function() {
        if (BX.Main.gridManager) {
            let gridList = BX.Main.gridManager.data;

            if (gridList.length > 0) {
                let id = gridList[0].id,
                    grid = BX.Main.gridManager.getById(id),
                    reloadParams = {apply_filter: "Y", clear_nav: "N"};
                
                if (grid && grid.hasOwnProperty("instance")) {
                    // We leave the user on the same page
                    let pageActive = window.parent.document.querySelector(".main-ui-pagination-active"),
                        curPage = {};
                    curPage[grid.id] = "page-" + (pageActive ? Number(pageActive.textContent) : 1);
                    grid.instance.baseUrl = BX.Grid.Utils.addUrlParams(grid.instance.baseUrl, curPage);
                    grid.instance.reloadTable("POST", reloadParams);
                }
            }
        }
    }
};

document.addEventListener("DOMContentLoaded", () => {
    "use strict";

    BX.IPREventsTemplates.openTemplate();
    BX.IPREventsTemplates.eventOpen();
});

BX.addCustomEvent("BX.Main.grid:paramsUpdated", BX.delegate((e) => {
    BX.IPREventsTemplates.openTemplate();
    BX.IPREventsTemplates.eventOpen();
}));

BX.addCustomEvent("SidePanel.Slider:onMessage", BX.delegate((e) => {
    BX.IPREventsTemplates.gridReload();
    BX.IPREventsTemplates.eventOpen();
}));
