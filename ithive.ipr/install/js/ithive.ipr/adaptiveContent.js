'use strict';

BX.namespace('Ithive.IPR.AdaptiveContent');

BX.Ithive.IPR.AdaptiveContent = {

    init: function (parameters) {
        this.isMobile = parameters.isMobile;
        this.rootNode = this.getRootNode();
        this.controlNodeTagList = [
            `table`,
            `iframe`
        ];
        this.childNodesForControl = this.getNodeListForControl();
        this.doAdaptiveContent();
    },

    getRootNode: function () {
        let rootNode = document.querySelector('td.learn-right-data');
        if (rootNode === undefined || rootNode === null) {
            rootNode = document.querySelector('div.learn-right-data');
        }
        return rootNode;
    },

    getNodeListForControl: function () {
        let nodeListForControl = {};
        this.controlNodeTagList.forEach((tagName) => {
            nodeListForControl[tagName] = [];
            if (this.rootNode) {
                let nodeList = this.rootNode.querySelectorAll(`${tagName}`);
                nodeList.forEach((node) => {
                    nodeListForControl[tagName].push(node);
                });
            }
        });
        return nodeListForControl;
    },

    doAdaptiveContent: function () {
        for (let nodeType in this.childNodesForControl)
        {
            this.childNodesForControl[nodeType].forEach((node) => {
                if (this.isMobile) {
                    switch (node.tagName)
                    {
                        case 'TABLE':
                            this.makeMobile_TABLE(node);
                            break;
                        case 'IFRAME':
                            this.makeMobile_IFRAME(node);
                            break;
                    }
                } else {
                    switch (node.tagName)
                    {
                        case 'TABLE':
                            //this.makeDesktop_TABLE(node)
                            break;
                        case 'IFRAME':
                            //this.makeDesktop_IFRAME(node)
                            break;
                    }
                }
            });
        }
    },

    makeMobile_TABLE: function (node) {
        node.insertAdjacentHTML(
            `beforebegin`,
            `<div class="adaptive_content__table"></div>`
        );
        let createdAdaptiveNode = node.previousElementSibling;
        createdAdaptiveNode.appendChild(node);
    },

    makeMobile_IFRAME: function (node) {
        node.height = `200`;
    },

}