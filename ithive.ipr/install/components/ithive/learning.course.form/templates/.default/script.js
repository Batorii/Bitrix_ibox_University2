BX.namespace('BX.Ithive.Course.Add');

BX.Ithive.Course.Add = {

    init: function (params)
    {
        this.data = params.data;
        this.saveButton = BX(params.saveButton);
        this.cancelButton = BX(params.cancelButton);
        this.formID = BX(params.formID);
        this.container = BX(params.container);
        this.SEF_URL_DETAIL_COURSE = params.SEF_URL_DETAIL_COURSE;
        this.bindEvents();
    },

    bindEvents: function() {
        BX.bind(this.saveButton, 'click', this.saveCourse.bind(this));
        BX.bind(this.cancelButton, 'click', this.CancelForm.bind(this));
    },

    blurSearch: function(event)
    {
        let targetNode = event.target;
        let optionContentNode = targetNode.parentElement.nextElementSibling;
        let optionNodeList = optionContentNode.querySelectorAll('div.ipe__option');
        optionNodeList.forEach(function (node, index) {
            node.style.display = 'none';
        });
    },

    clearSearch: function(name)
    {
        document.getElementsByName(name+"_search")[0].value="";
        document.getElementsByName(name)[0].value="";
    },

    processSearch: function (event) {
        event.preventDefault();
        let targetNode = event.target;
        let val = targetNode.value;
        let optionContentNode = targetNode.parentElement.nextElementSibling;
        optionContentNode.style.width = getComputedStyle(targetNode).width;
        BX.addClass(optionContentNode, 'border_button');
        let logic = targetNode.nextElementSibling.name;
        let data = {};
        switch (logic) {
            case 'UF_IPR_DIVISION_EXT':
                data = this.data.UF_IPR_DIVISION_EXT;
                break;
            case 'UF_ITHIVE_POSITIONS_GROUPS_EXT':
                data = this.data.UF_ITHIVE_POSITIONS_GROUPS_EXT;
                break;
        }
        if (!optionContentNode.hasChildNodes()) {
            for (let key in data) {
                let searchItem = BX.create('div', {
                    attrs: {
                        className: 'ipe__option'
                    },
                    dataset: {
                        id: `${key}`,
                        text: `${data[key]}`
                    },
                    text: `${data[key]}`,
                    events: {
                        mousedown: function (event) {
                            BX.Ithive.Course.Add.setValueFromSearch(event)
                        }
                    }
                })
                BX.prepend(searchItem, optionContentNode)
            }
        }
        let optionNodeList = optionContentNode.querySelectorAll('div.ipe__option');
        if (val.length >= 3) {
            optionNodeList.forEach(function (node, index) {
                let option = node.dataset.id;
                if (data[option].toUpperCase().includes(val.toUpperCase())) {
                    node.style.display = 'block';
                } else {
                    node.style.display = 'none';
                }
            });
        } else {
            optionNodeList.forEach(function (node, index) {
                node.style.display = 'block';
            });
        }
    },

    setValueFromSearch: function (event) {
        event.preventDefault();
        let targetNode = event.target;
        let contentOptionNode = targetNode.parentElement;
        let realInputNode = targetNode.parentElement.previousElementSibling.lastElementChild;
        let searchInputNode = realInputNode.previousElementSibling;
        realInputNode.value = targetNode.dataset.id;

        if (realInputNode.name == 'development_template') {
            this.bindSelectTemplate(targetNode.dataset.id)
        }

        searchInputNode.value = targetNode.dataset.text;
        contentOptionNode.innerHTML = '';
    },


    clearSelector: function(id)
    {
        const select = BX(id).getElementsByTagName('option');

        for (let i = 0; i < select.length; i++) {
            select[i].selected = false;
        }

    },
    //tagSelectors
    clearTagSelector: function(id)
    {
        var selector = window.ithiveCompetenceActionSelector[id];
        selector.removeTags();
    },

    getTagSelectorValues: function(selector)
    {
        var tags = selector.getTags();
        var values = [];
        tags.forEach(tag=>
        {
            values.push(tag.id);
        });
        return values;
    },
    pushTagSelectorValuesToForm: function(form, selector)
    {
        var values = this.getTagSelectorValues(selector);
        values.forEach(value=>
            {
                if(parseInt(value)>0) BX.append(BX.create('input', {'attrs':{'type':'hidden', 'name':selector.fieldId+'[]', 'value':parseInt(value)}}), form);
            }
        );
    },

    toggleContent: function (obj, first, second)
    {

        if(obj.innerText == first)
        {
            obj.innerHTML = second;
        }
        else
        {
            obj.innerHTML = first;
        }
    },
    showErrorsFromResponse: function (response) {
        var baloonId = 'ithive-error' + Date.now();
        BX.UI.Notification.Center.notify({
            data: {type:'danger', icon:'warning', size:'xs'},
            position: 'top-center',
            autoHideDelay: 2000,
            id: baloonId,
            content: response.errors.map(function(item) {
                return item.message;
            }).join(' '),
        });
        BX.UI.Notification.Center.getBalloonById(baloonId).container.classList.add("ithive-error");
    },
    getImage: function () {
        var image = this.container.querySelector('[name="PREVIEW_PICTURE"]');
        var name = this.container.querySelector('[name="PREVIEW_PICTURE[name]"]');
        var type = this.container.querySelector('[name="PREVIEW_PICTURE[type]"]');
        var tmp_name = this.container.querySelector('[name="PREVIEW_PICTURE[tmp_name]"]');
        var size = this.container.querySelector('[name="PREVIEW_PICTURE[size]"]');
        var error = this.container.querySelector('[name="PREVIEW_PICTURE[error]"]');
        var imageDel = this.container.querySelector('[name="PREVIEW_PICTURE_del"]');

        if (name) {
            return {
                name: name.value,
                type: type.value,
                tmp_name: tmp_name.value,
                size: size.value,
                error: error.value,
            };
        }

        if (imageDel && !imageDel.disabled || !image) {
            return null;
        }

        return image.value;
    },

    toggleElement: function (id)
    {
        if(BX.isNodeHidden(BX(id))) BX.show(BX(id));
        else BX.hide(BX(id));
    },

    getData: function () {
        var form = this.formID,
            prepared = BX.ajax.prepareForm(form),
            i;

        for (i in prepared.data)
        {
            if (prepared.data.hasOwnProperty(i) && i == '')
            {
                delete prepared.data[i];
            }
        }

        if (window.UF_CATEGORY) {
            prepared.data["UF_CATEGORY"] = window.UF_CATEGORY.getTags().map(function (item) {return item.id;});
        }
        if (window.UF_IPR_DIVISION_EXT) {
            prepared.data["UF_IPR_DIVISION_EXT"] = window.UF_IPR_DIVISION_EXT.getTags().map(function (item) {return item.id;});
        }
        if (window.UF_ITHIVE_POSITIONS_GROUPS_EXT) {
            prepared.data["UF_ITHIVE_POSITIONS_GROUPS_EXT"] = window.UF_ITHIVE_POSITIONS_GROUPS_EXT.getTags().map(function (item) {return item.id;});
        }
        prepared.data["SEF_URL_DETAIL_COURSE"] = this.SEF_URL_DETAIL_COURSE;
        prepared.data["PREVIEW_PICTURE"] = this.getImage();

        return !!prepared && prepared.data ? prepared.data : {};
    },

    saveCourse: function (event) {
        let editorTextArea = document.querySelector('.bxhtmled-textarea')
        let detailTextInput = document.querySelector("input[name='DETAIL_TEXT']");
        if(editorTextArea !== undefined && editorTextArea !== null) {
            detailTextInput.value = editorTextArea.value
        }

        let getCurrentMenu =  BX.PopupMenu.getMenuById('popupMenuOptions');
        if (getCurrentMenu)
        {
            getCurrentMenu.close();
        }

        if(event) {
            event.preventDefault();
        }
        let slider = BX.SidePanel.Instance.getTopSlider();

        BX.addClass(this.saveButton, 'ui-btn-wait');

        return BX.ajax.runComponentAction('ithive:learning.course.form', 'saveCourse', {
            mode: 'class',
            data: {
                fields: this.getData(),
            },
        }).then(function (res) {
            BX.removeClass(this.saveButton, 'ui-btn-wait');
            this.CancelForm();
            window.onbeforeunload = null;
            window.location.href = res.data;
        }.bind(this))
            .catch(function (response) {
                BX.removeClass(this.saveButton, 'ui-btn-wait');
                this.showErrorsFromResponse(response);
            }.bind(this));
    },

    CancelForm: function()
    {
        BX.SidePanel.Instance.close();
    },

}