(function () {
    BX.namespace('Ipr.Ontheplace');

    BX.Ipr.Ontheplace = {
        menu: null,
        openSlider: function (url, width) {
            BX.SidePanel.Instance.open(url, {
                cacheable: false,
                width: width,
            });
        },
        openAddSlider: function () {
            BX.SidePanel.Instance.open('/university/ontheplace/0/edit/', {cacheable: false});
            this.menu.popupWindow.close();
        },
    };
})();