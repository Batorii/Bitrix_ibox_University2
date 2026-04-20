function init(params, ajaxUrl, canEdit, signedParamsString, isAdmin) {

    var $ = go.GraphObject.make;  // for conciseness in defining templates
    myDiagram =
        $(go.Diagram, "PositionsList", // must be the ID or reference to div
            {
                initialContentAlignment: go.Spot.Center,
                scale: (parseFloat(params.scale) > 0) ? parseFloat(params.scale) : 1,
                layout:
                    $(go.TreeLayout,
                        {
                            treeStyle: go.TreeLayout.StyleLastParents,
                            arrangement: go.TreeLayout.ArrangementHorizontal ,
                            // properties for most of the tree:
                            angle: 90,
                            isOngoing: false,
                            layerSpacing: 55,
                            // properties for the "last parents":
                            alternateAngle: 0,
                            alternateAlignment: go.TreeLayout.AlignmentStart,
                            alternateNodeIndent: 50,
                            alternateNodeIndentPastParent: 1.0,
                            alternateNodeSpacing: 10,
                            alternateLayerSpacing: 30,
                            alternateLayerSpacingParentOverlap: 1.0,
                            alternatePortSpot: new go.Spot(0.01, 1, 10, 0),
                            alternateChildPortSpot: go.Spot.Left,

                        }),
                "ChangedSelection": onSelectionChanged,
                "ModelChanged": linkedElements,
                "AnimationStarting":function (e) {

                },
                // enable undo & redo
                //"undoManager.isEnabled": false
            });

    var graygrad = $(go.Brush, "Linear",
        { 0: "rgb(250, 250, 250)", 0.5: "rgb(250, 250, 250)", 1: "rgb(250, 250, 250)" });

    // when a node is double-clicked, add a child to it
    function nodeClick(e, obj) {
    }

    //linked and remove linked elements
    function linkedElements(e) {
        var post = {};


        if (e.change.name == "Insert" && Object.keys(e.newValue).length > 0) {

            post['action'] = e.change.name;
            post['data'] = e.newValue;
            post["params"] = params;

        }else if(e.change.name == "Remove" && Object.keys(e.oldValue).length > 0){

            post['action'] = e.change.name;
            post['data'] = {};
            post['data']['from'] = e.oldValue.to;
            post['data']['to'] = e.oldValue.from;
            post['data']['category'] = e.oldValue.category;
            post["params"] = params;
        }


        if(Object.keys(post).length > 0 && ajaxUrl) {
            BX.ajax.post(
                ajaxUrl,
                post,
                function (data) {
                    window.location = window.location;
                }
            );
        }
    }

    // This function provides a common style for most of the TextBlocks.
    // Some of these values may be overridden in a particular TextBlock.
    function textStyle() {
        return { font: "9pt sans-serif", stroke: "black" };
    }
    function textStyle2() {
        return { font: "10pt sans-serif", stroke: "green" };
    }
    var myContextMenu = $(go.HTMLInfo, {
        show: showContextMenu,
        hide: hideContextMenu
    });
    // define the Node template
    myDiagram.nodeTemplate =
        $(go.Node, "Auto",
            { contextMenu: myContextMenu },
            // for sorting, have the Node.text be the data.name
            new go.Binding("text", "name"),

            // define the node's outer shape
            $(go.Shape, "RoundedRectangle",
                {
                    name: "SHAPE",
                    fill: graygrad, stroke: "black",
                    portId: "", fromLinkable: true, toLinkable: true, cursor: "pointer",
                }),
            // define the panel where the text will appear
            $(go.Panel, "Table",
                {
                    maxSize: new go.Size(150, 999),
                    margin: new go.Margin(3, 3, 0, 3),
                    defaultAlignment: go.Spot.Left,
                },

                $(go.TextBlock, textStyle2(),
                    {
                        row: 1, column: 1, columnSpan: 4,
                        editable: true, isMultiline: false,
                        minSize: new go.Size(10, 14),
                        margin: new go.Margin(0, 0, 0, 0),
                        textAlign: "center"
                    },
                    new go.Binding("text", "title").makeTwoWay()),
                $(go.TextBlock, textStyle(),
                    { row: 2, column: 4, },
                    new go.Binding("text", "parent")),
                $(go.TextBlock,  // the comments
                    {
                        row: 3, column: 0, columnSpan: 5,
                        font: "italic 9pt sans-serif",
                        wrap: go.TextBlock.WrapFit,
                        editable: true,  // by default newlines are allowed
                        stroke: "white",
                        minSize: new go.Size(10, 14),
                        textAlign: "center"
                    },
                    new go.Binding("text", "comments").makeTwoWay()),
                $('HyperlinkText',
                    (node) => node.data.url,
                    (node) => node.data.name,
                    {
                        row: 0, column: 0, columnSpan: 5,
                        font: "bold 9pt sans-serif",
                        editable: false, isMultiline: false,
                        stroke: "black", minSize: new go.Size(10, 14),
                        textAlign: "center",
                    })
            )  // end Table Panel
        );  // end Node

    function showContextMenu(obj, diagram, tool) {
        let key = obj.data.key

        let hint = BX('positions-list-hints')
        if (!!hint) {
            let x = (BX('PositionsList').getBoundingClientRect().x + diagram.lastInput.viewPoint.x + 10 + window.scrollX)
            let y = (BX('PositionsList').getBoundingClientRect().y + diagram.lastInput.viewPoint.y + 10 + window.scrollY)
            hint.dataset.position_id = key
            hint.style.left = x + "px";
            hint.style.top = y + "px";
            BX.addClass(hint, 'active')
        }
    }

    function hideContextMenu() {
        let hint = BX('positions-list-hints')
        if (!!hint) {
            BX.removeClass(hint, 'active')
        }
    }
    // define the Link template
    myDiagram.linkTemplate =
        $(go.Link, go.Link.Orthogonal,
            { corner: 5, relinkableFrom: false, relinkableTo: false },
            $(go.Shape, { strokeWidth: 2 }),
            $(go.Shape,
                { fromArrow: "Fork", stroke: "black", strokeWidth: 2 }));  // the link shape


    myDiagram.linkTemplateMap.add("Support",
        $(go.Link, go.Link.Bezier,
            { isLayoutPositioned: false, isTreeLink: false, curviness: -50 },
            { relinkableFrom: false, relinkableTo: false },
            $(go.Shape,
                { stroke: "black", strokeWidth: 2 }),
            $(go.Shape,
                { fromArrow: "Fork", stroke: "black", strokeWidth: 2 }),
        ));

    myDiagram.linkTemplateMap.add("Nonext",
        $(go.Link, go.Link.Bezier,
            { isLayoutPositioned: true, isTreeLink: false, curviness: -50 },
            { relinkableFrom: false, relinkableTo: false },
            $(go.Shape,
                { stroke: "black", strokeWidth: 2 }),
            $(go.Shape,
                { fromArrow: "Fork", stroke: "black", strokeWidth: 2 }),
        ));

    myDiagram.linkTemplateMap.add("Current",
        $(go.Link, go.Link.Bezier,
            { isLayoutPositioned: true, isTreeLink: false, curviness: -50 },
            { relinkableFrom: false, relinkableTo: false },
            $(go.Shape,
                { stroke: "#16d100", strokeWidth: 3 }),
            $(go.Shape,
                { fromArrow: "Fork", stroke: "#16d100", strokeWidth: 3 }),
        ));
    myDiagram.linkTemplateMap.add("CurrentSupport",
        $(go.Link, go.Link.Bezier,
            { isLayoutPositioned: false, isTreeLink: false, curviness: -50 },
            { relinkableFrom: false, relinkableTo: false },
            $(go.Shape,
                { stroke: "#16d100", strokeWidth: 3 }),
            $(go.Shape,
                { fromArrow: "Fork", stroke: "#16d100", strokeWidth: 3 }),
        ));

    // read in the JSON-format data from the "mySavedModel" element
    load();

    if (!isAdmin){
        myDiagram.allowMove = false
    }

    var model = myDiagram.model;

    if(!isAdmin)
        model.isReadOnly = true;
}

function onSelectionChanged(e) {
    /* var node = e.diagram.selection.first();
     if (node instanceof go.Node) {
         window.location = node.data.url;
     }*/


}

function load() {
    myDiagram.model = go.Model.fromJson(positions);
}

BX.IPRPositionsList = function (isAdminRight) {
    this.initBinds()
    this.initEventHandlers()
    this.isAdminRight = isAdminRight
    if (this.isAdminRight) {
        this.changeInfoBLock()
    }
};

//init
BX.IPRPositionsList.prototype = {
    changeInfoBLock: function () {
        let infoBlock = BX('positions-list-information')
        if (!!infoBlock) {
            setTimeout(function () {
                infoBlock.querySelector('.text-version').style.display = 'none'
                infoBlock.querySelector('.icon-version').style.display = 'inline'
            }, 5 * 1000)
        }
    },
    initBinds: function () {
        BX.bindDelegate(
            BX('positions-list-information'), 'mouseover', {className: 'icon-version'},
            function () {
                let infoBlock = BX('positions-list-information')
                infoBlock.querySelector('.text-version').style.display = 'inline'
            });

        BX.bindDelegate(
            BX('positions-list-information'), 'mouseout', {className: 'icon-version'},
            function () {
                let infoBlock = BX('positions-list-information')
                infoBlock.querySelector('.text-version').style.display = 'none'
            });
    },

    initEventHandlers: function () {
        BX.addCustomEvent("BX.Main.Filter:apply", BX.delegate(function (command, params) {
            document.location.replace('/university/positions/');
        }));
    }
}

