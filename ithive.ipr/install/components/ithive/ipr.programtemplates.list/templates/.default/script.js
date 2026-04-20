BX.namespace("BX.IPRProgramTemplates");

(function () {
    BX.IPRProgramTemplates = {
        init: function () {
            BX.ready(function () {
                BX.bind(BX('create-template'), 'click', function () {
                    BX.SidePanel.Instance.open("/bitrix/components/ithive/ipr.programtemplates.list/templates/.default/editTemplate.php", {
                        width: 1570,
                        requestMethod: "post",
                        requestParams: {
                            action: "create",
                        },
                        events: {
                            onDestroy: function (event) {
                                const grid = BX.Main.gridManager.getInstanceById('list_templates');
                                if (grid) {
                                    grid.reloadTable();
                                }
                            },
                            onCloseComplete: function (event) {
                                BX.SidePanel.Instance.destroy("/bitrix/components/ithive/ipr.programtemplates.list/templates/.default/editTemplate.php");
                                const grid = BX.Main.gridManager.getInstanceById('list_templates');
                                if (grid) {
                                    grid.reloadTable();
                                }
                            }
                        }
                    });
                })
            })
        },

        editTemplate: function (templateId) {
            BX.SidePanel.Instance.open("/bitrix/components/ithive/ipr.programtemplates.list/templates/.default/editTemplate.php", {
                width: 1570,
                requestMethod: "post",
                requestParams: {
                    action: "edit",
                    template_id: templateId
                },
                events: {
                    onDestroy: function (event) {
                        const grid = BX.Main.gridManager.getInstanceById('list_templates');
                        if (grid) {
                            grid.reloadTable();
                        }
                    },
                    onCloseComplete: function (event) {
                        BX.SidePanel.Instance.destroy("/bitrix/components/ithive/ipr.programtemplates.list/templates/.default/editTemplate.php");
                        const grid = BX.Main.gridManager.getInstanceById('list_templates');
                        if (grid) {
                            grid.reloadTable();
                        }
                    }
                }
            });
        },

        deleteTemplate: function (templateId) {
            let isDelete = confirm(BX.message('WARNING_DELETE_TEMPLATE'));
            if(isDelete){
                BX.ajax.post(
                    '/bitrix/components/ithive/ipr.programtemplates.list/templates/.default/deleteTemplate.php',
                    {
                        template_id: templateId
                    },
                    function (data) {
                        const grid = BX.Main.gridManager.getInstanceById('list_templates');
                        if (grid) {
                            grid.reloadTable();
                        }
                    }
                );
            }
        }
    };

})();