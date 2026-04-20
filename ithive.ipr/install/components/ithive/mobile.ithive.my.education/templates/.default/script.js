"use strict";
BX.namespace('Ithive.IPR.Mobile.MyEducation');
BX.Ithive.IPR.Mobile.MyEducation = {
    // region Common
    init: function (parameters) {
        this.pageNavigationOptions = parameters.pageNavigationOptions;
        this.addEventListeners();
    },
    addEventListeners: function () {
        this.controlPageNavigation();
    },
    // endregion
    // region Events
    controlPageNavigation: function () {
        let $this = this;
        BX.bind(document, 'click', function(e) {
            if(e.target.closest('.ithive_mobile_pagination') !== null && e.target.hasAttribute('data-link')) {
                e.preventDefault();
                e.stopPropagation();
                const link = e.target.dataset.link;
                const pageNum = link.split(`${$this.pageNavigationOptions.id}=page-`)[1]?.split('-')[0] ? link.split(`${$this.pageNavigationOptions.id}=page-`)[1]?.split('-')[0] : link.split(`${$this.pageNavigationOptions.id}/page-`)[1]?.split('/')[0] ? link.split(`${$this.pageNavigationOptions.id}/page-`)[1]?.split('/')[0] : 1;
                const pageSize = link.split(`${$this.pageNavigationOptions.id}=page-`)[1]?.split('-size-')[1] ? link.split(`${$this.pageNavigationOptions.id}=page-`)[1]?.split('-size-')[1] : link.split(`${$this.pageNavigationOptions.id}/page-`)[1]?.split('/size-')[1].split('/')[0] ? link.split(`${$this.pageNavigationOptions.id}/page-`)[1]?.split('/size-')[1].split('/')[0] : 0;
                BX.ajax({
                    url: window.location.href,
                    method: 'POST',
                    dataType: 'html',
                    processData: false,
                    data: {
                        'PAGE_NUM': pageNum ? pageNum : 1,
                        'PAGE_SIZE': pageSize ? pageSize : 0
                    },
                    onsuccess: function (data) {
                        const command = 'ithive';
                        const workarea = BX(command);
                        let nodeData = document.createElement('div');
                        nodeData.innerHTML = data;
                        workarea.innerHTML = nodeData.querySelector("#" + command).innerHTML;
                    }
                });
            }
        });
    }
    // endregion
}