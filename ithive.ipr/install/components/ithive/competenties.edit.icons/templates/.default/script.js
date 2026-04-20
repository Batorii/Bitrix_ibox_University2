BX.namespace('Ithive.CompetenceEditIcons');
BX.Ithive.CompetenceEditIcons = {

    selectedIcon : '',

    changeIcon : function(obj)
    {
        var old = document.querySelector(".icon_col.selected");
        BX.removeClass(old, "selected");
        BX.addClass(obj, "selected");
        this.selectedIcon = obj.dataset.id;

    },
    submitSlider:function()
    {
        BX.SidePanel.Instance.postMessage(window, "ithive-icon-change", { id: this.selectedIcon });
        BX.SidePanel.Instance.close();
    },
    closeSlider: function()
    {
        BX.SidePanel.Instance.close();
    }
}

BX.ready(function()
{

    BX.addCustomEvent('BX.Main.Filter:apply', function(filterId , dumpObject, filterObj)
    {
        if(filterId=="competence_edit_icons_filter")
        {
            var filterValue = filterObj.getFilterFieldsValues();
            var search = filterValue.FIND;
            if(filterValue.NAME) search = filterValue.NAME;
            var grid = BX('icons_grid');
            if(grid)
            {
                var icons = grid.children;
                for (let icon of icons)
                {
                    BX.show(icon);
                    if(search!="")
                    {
                        if (!icon.dataset.id.includes(search)) BX.hide(icon);
                    }
                }
            }
        }

    });
});