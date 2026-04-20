BX.namespace("BX.Ithive.Landing.DesignBlock");

BX.Ithive.Landing.DesignBlock = {
    init: function(params) {
        this.object = params;
        this.sum = 0;

        let btnSave = document.querySelector("#landing-design-block-save"),
            feedback = document.querySelector('[onclick*="feedback"]');

        if (btnSave) {
            btnSave.setAttribute("onclick", "BX.Ithive.Landing.DesignBlock.save();");
            btnSave.setAttribute("id", "landing-design-block-save-ithive");
        }

        if (feedback) {
            feedback.remove();
        }
    },

    save: function() {
        let iframe = document.querySelector("#landing-view-frame"),
            iframeDoc = iframe.contentWindow.document;

        let content = iframeDoc.querySelector(`#block${this.object.blockId}`).innerHTML;
        let paramsUpdate = {
                lid: this.object.landingId,
                block: this.object.blockId,
                content: content,
                designed: true
            },
            paramsClear = {
                blockId: this.object.blockId,
            };

        this.action("Block::updateContent", paramsUpdate);
        this.action("History::clearDesignerBlock", paramsClear);
    },

    action: function(action, params) {
        this.sum++;

        BX.Landing.Backend.getInstance()
            .action(action, params)
            .then(response => {
                if (this.sum === 2) {
                    BX.SidePanel.Instance.getTopSlider().close();
                }
            })
            .catch(function(response) {
                alert(response);
            }.bind(this));
    }
};
