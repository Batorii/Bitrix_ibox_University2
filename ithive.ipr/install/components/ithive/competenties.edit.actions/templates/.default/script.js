BX.namespace('Ithive.CompetenceEditActions');
BX.Ithive.CompetenceEditActions = {
    selectElement : function(selector, id, name)
    {
        BX.SidePanel.Instance.postMessage(window, "ithive-action-select", { id: id, name:name, selector:selector, operation:'select' });
        BX.SidePanel.Instance.close();
    },
    cancelActionGrid:function(action_type)
    {
        var gridObject = BX.Main.gridManager.getInstanceById('competence_edit_actions_'+action_type);
        gridObject.getRows().unselectAll();
        BX.SidePanel.Instance.close();
    },
    saveAllActionGrid : function(selector, action_type)
    {
        var gridObject = BX.Main.gridManager.getInstanceById('competence_edit_actions_'+action_type);
        var items = gridObject.getRows().getSelected();
        var rows = [];

        items.forEach(item=>{
            var id = item.getId();
            var name = item.getCellById("NAME").children[0].children[0].innerText;
            rows.push({id:id, name:name});

        });
        gridObject.getRows().unselectAll();

        BX.SidePanel.Instance.postMessage(window, "ithive-action-select-multiple", { selector:selector, items:rows });
        //BX.SidePanel.Instance.postMessageTop(window, "ithive-action-select-multiple", { selector:selector, items:rows });
        BX.SidePanel.Instance.close();
    }
}