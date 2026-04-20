BX.namespace('Ithive.IPR.Program.AddPIS');

BX.Ithive.Competence = {

    init: function (params) {
        this.firstLoad = true;
        this.data = params.data;
    },
    blurSearch: function (event) {

        let targetNode = event.target;
        let optionContentNode = targetNode.parentElement.nextElementSibling;
        let optionNodeList = optionContentNode.querySelectorAll('div.ipe__option');
        optionNodeList.forEach(function (node, index) {
            node.style.display = 'none';
        });
    },

    clearSearch: function (name) {

        document.getElementsByName(name + "_search")[0].value = "";
        document.getElementsByName(name)[0].value = "";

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
            case 'LEVEL':
                data = this.data.LEVEL;
                break;
            case 'PREV_LEVEL':
            case 'NEXT_LEVEL':
                data = this.data.COMPETENCES;
                break;
            case 'ICON_CODE':
                data = this.data.ICON_CODES;
                break;
            case 'ICON_COLOR':
                data = this.data.ICON_COLORS;
                break;
            case 'INDICATOR_VALUE[]':
                data = this.data.INDICATORS;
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
                            BX.Ithive.Competence.setValueFromSearch(event)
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

    //tagSelectors
    clearTagSelector: function (id) {
        var selector = window.ithiveCompetenceActionSelector[id];
        selector.removeTags();
    },

    buildActionTagSelectors: function (data, urlPath) {

        window.ithiveCompetenceActionSelector = {};
        data.forEach(element => {
            var selector = new BX.UI.EntitySelector.TagSelector({
                multiple: 'Y',
                showAddButton: true,
                showTextBox: false,
                events: {
                    onContainerClick: function (event) {
                        BX.SidePanel.Instance.open(urlPath + '/slider_actions.php?action_type=' + element.action_type + '&selector=' + element.id, {width: 1000});
                        event.target.showAddButton();
                        event.target.hideTextBox();
                    }
                }
            });
            selector.fieldId = element.fieldId;
            selector.renderTo(document.getElementById(element.id));
            //fill values
            element.values.forEach(value => {
                selector.addTag({
                        id: parseInt(value.ID),
                        entityId: 'row',
                        entityType: 'default',
                        title: value.NAME
                    }
                );
            });
            window.ithiveCompetenceActionSelector[element.id] = selector;
        });

        BX.addCustomEvent(window, "SidePanel.Slider:onMessage", function (event) {
            if (event.eventId == "ithive-action-select") {
                var selector = window.ithiveCompetenceActionSelector[event.data.selector];
                selector.addTag({
                        id: parseInt(event.data.id),
                        entityId: 'row',
                        entityType: 'default',
                        title: event.data.name
                    }
                );
            }
            if (event.eventId == "ithive-action-select-multiple") {

                var selector = window.ithiveCompetenceActionSelector[event.data.selector];
                event.data.items.forEach(item => {
                    selector.addTag({
                            id: parseInt(item.id),
                            entityId: 'row',
                            entityType: 'default',
                            title: item.name
                        }
                    );
                });

            }
        });
    },


    buildSectionTagSelector: function (data) {
        var selector = new BX.UI.EntitySelector.TagSelector({
            multiple: 'Y',
            dialogOptions: {
                showAddButton: true,
                showTextBox: false,
                recentTabOptions: {visible: false}, //hide recent tab by default...
                context: 'ithive-competences',
                entities: [
                    {
                        id: 'ithive_iblock_tree',
                        dynamicLoad: true,
                        options: {
                            mode: 'sections',
                            iblockId: data.iblockId,
                            skipCheckCountElements: true,
                        }
                    },
                ],
            }
        });
        selector.fieldId = data.fieldId;
        selector.renderTo(document.getElementById(data.id));
        //fill values
        data.values.forEach(value => {
            selector.addTag({
                    id: parseInt(value.ID),
                    entityId: 'row',
                    entityType: 'default',
                    title: value.NAME
                }
            );
        });
        window.ithiveCompetenceSectionsSelector = selector;
    },

    getTagSelectorValues: function (selector) {
        var tags = selector.getTags();
        var values = [];
        tags.forEach(tag => {
            values.push(tag.id);
        });
        return values;
    },
    pushTagSelectorValuesToForm: function (form, selector) {
        var values = this.getTagSelectorValues(selector);
        values.forEach(value => {
                if (parseInt(value) > 0) BX.append(BX.create('input', {
                    'attrs': {
                        'type': 'hidden',
                        'name': selector.fieldId + '[]',
                        'value': parseInt(value)
                    }
                }), form);
            }
        );
    },

    toggleContent: function (obj, first, second)
    {
        let scoringMethods = this.GetScoringMethods();
        if (scoringMethods.byWeight) {
            obj.innerHTML = first;
        } else {
            obj.innerHTML = second
        }
    },
    toggleIndicatorHint: function (obj, first, second) {
        obj.removeAttribute('data-hint-init');
        BX.UI.Hint.initNode(obj);
        let multiSelect = BX('INDICATORS_MULTIPLE_SELECT');
        multiSelect.disabled = !this.GetScoringMethods().byPoints;
        if (multiSelect.disabled && !multiSelect.classList.contains('disabled')) {
            BX.addClass(multiSelect, "disabled");
            multiSelect.checked = false;
        } else if (!multiSelect.disabled && multiSelect.classList.contains('disabled')) {
            BX.removeClass(multiSelect, "disabled");
        }
    },

    toggleElement: function (id) {
        if (BX.isNodeHidden(BX(id))) BX.show(BX(id));
        else BX.hide(BX(id));
    },

    changeIconColor: function (obj) {
        BX('ICON_COLOR').value = obj.dataset.id;
        BX('sampleIcon').setAttribute("style", "background: " + obj.dataset.color);
    },
    SubmitForm: function () {
        var form = BX('COMPETENCE_FORM');
        if (this.data.INDICATORS !== false) {
            this.PrepareIndicatorsForm();

            var scoringMethods = this.GetScoringMethods();
            let scaleScore = form.querySelector('input[name="INDICATORS_SCALE_SCORE"]');
            let enablePoints = form.querySelector('input[name="INDICATORS_ENABLE_POINTS"]');
            let enableMultiple = form.querySelector('input[name="INDICATORS_MULTIPLE_SELECT"]');

            (scoringMethods.byWeight) ? scaleScore.setAttribute('value', 'on') : scaleScore.setAttribute('value', 'off');
            (scoringMethods.byPoints) ? enablePoints.setAttribute('value', 'on') : enablePoints.setAttribute('value', 'off');
            (scoringMethods.byPoints && scoringMethods.enableMultiple) ? enableMultiple.setAttribute('value', 'on') : enableMultiple.setAttribute('value', 'off');
        }

        //submitTagSelectors
        BX.Ithive.Competence.pushTagSelectorValuesToForm(form, window.ithiveCompetenceSectionsSelector);

        var selectors = window.ithiveCompetenceActionSelector;
        selectors = Object.entries(selectors);
        selectors.forEach(selector => {
            BX.Ithive.Competence.pushTagSelectorValuesToForm(form, selector[1]);
        });

        let url = form.getAttribute("action"),
            data = new FormData(form);

        BX.ajax({
            url: url,
            data: data,
            method: 'POST',
            dataType: 'json',
            processData: true,
            preparePost: false,
            onsuccess: function(data) {
                BX.Ithive.Competence.clearError();

                if(!data.isSuccess) {
                    data.fields.forEach(function(fieldName, i) {
                        BX.Ithive.Competence.showError(fieldName, data.text[i]);
                    });
                } else {
                    BX.SidePanel.Instance.close();

                    if(data.redirectUrn !== undefined) {
                        window.location.href = data.redirectUrn;
                    }
                }
            },
        });
    },

    showError: function (fieldName, errorMessage)
    {
        var fieldNode;
        switch (fieldName) {
            case 'NAME':
                fieldNode = BX(fieldName).closest('.ui-ctl-textbox');
                break;
            case 'IBLOCK_SECTION':
                fieldNode = BX('field-SECTION-container').querySelector('.ui-tag-selector-outer-container');
                break;
        }

        if(fieldNode !== null) {
            fieldNode.classList.add('ui-ctl-warning');
        }

        if(errorMessage !== undefined) {
            this.showErrorsFromResponse(errorMessage);
        }
    },

    clearError: function () {
        let warningList = BX('COMPETENCE_FORM').querySelectorAll('.ui-ctl-warning');
        warningList.forEach(function(elem){
            elem.classList.remove('ui-ctl-warning');
        });
    },

    showErrorsFromResponse: function (errorMessage) {
        var baloonId = 'ithive-error' + Date.now();
        BX.UI.Notification.Center.notify({
            data: {type:'danger', icon:'warning', size:'xs'},
            position: 'top-center',
            autoHideDelay: 2000,
            id: baloonId,
            content: errorMessage,
        });
        BX.UI.Notification.Center.getBalloonById(baloonId).container.classList.add("ithive-error");
    },

    CancelForm: function()
    {
        BX.SidePanel.Instance.close();
    },

    EmptyIndicators: function()
    {
        var indicators = document.querySelectorAll('[name="INDICATOR_VALUE[]"]');
        var indicatorEmpty = document.querySelector('#INDICATOR_VALUE_EMPTY');

        if (indicators.length < 1 && indicatorEmpty === null) {
            var node = BX.create('div', {
                'attrs': {'class': 'readonly'}, html: `  
                <input id="INDICATOR_VALUE_EMPTY" type="hidden" name="INDICATOR_VALUE[]"/>            `
            });
            BX.append(node, BX('INDICATOR_TABLE_BODY'));
        } else {
            if (indicatorEmpty) {
                indicatorEmpty.parentElement.remove();
            }
        }
    },
    CheckEmptyIndicators: function () {
        let indicators = document.querySelectorAll("input[name='INDICATOR_search']");
        let isEmpty = true;
        indicators.forEach((indicator)=>{
            if (indicator.value === 0 || indicator.value === '') {
                isEmpty = false;
            }
        });
        return isEmpty;
    },
    GetInputs: function () {
        let tableBody = document.getElementById('INDICATOR_TABLE_BODY');
        return {
            'indicators': Array.apply(null, tableBody.querySelectorAll('[name="INDICATOR_VALUE[]"]')).filter(function (node) {
                return node.id !== 'INDICATOR_VALUE_EMPTY';
            }),
            'indicatorsSearch': document.querySelectorAll('[name="INDICATOR_search"]'),
            'indicatorsInputs': document.querySelectorAll('[name="INDICATOR_DESCRIPTION[]"]'),
            'inputsPercentLabels': document.querySelectorAll('.indicator_percent_label')
        }
    },
    PrepareIndicatorsForm: function () {
        let inputs = this.GetInputs();
        let scoringMethods = this.GetScoringMethods();

        BX.adjust(BX('INDICATOR_TOTAL_WEIGHT'), {html: ''});
        BX.adjust(BX('INDICATOR_ERROR_MESSAGE'), {html: ''});
        if (BX('INDICATOR_TOTAL_PERCENT')) {
            BX.adjust(BX('INDICATOR_TOTAL_PERCENT'), {html: ''});
        }
        if (scoringMethods.byPoints && BX('INDICATOR_TABLE_HEADER').querySelector("div.view-indicator-grid-row-3")) {
            BX('INDICATOR_TABLE_HEADER').querySelector("div.view-indicator-grid-row-3").remove();
            BX('INDICATOR_TABLE_HEADER').querySelector("div.view-indicator-grid-row").style.gridTemplateColumns = '1fr 60px 20px';
            BX('INDICATOR_TABLE_FOOTER').querySelector("div.view-indicator-grid-row-3").remove();
            BX('INDICATOR_TABLE_FOOTER').querySelector("div.view-indicator-grid-row").style.gridTemplateColumns = '1fr 60px 20px';
        }
        let allEmpty = true;
        let indicatorInputsArr  = Array.from(inputs.indicatorsInputs);
        let notEmptyInput = indicatorInputsArr.find(e => e.value !== '');
        if (notEmptyInput) {
            allEmpty = false
        }
        for (let i = 0; i < inputs.indicators.length; i++) {
            BX.removeClass(inputs.indicatorsSearch[i], "error");
            BX.removeClass(inputs.indicatorsInputs[i], "error");
            if (this.firstLoad) {
                inputs.indicatorsInputs[i].value = inputs.indicatorsInputs[i].dataset.scaleScore;
            } else {
                inputs.indicatorsInputs[i].dataset.scaleScore = inputs.indicatorsInputs[i].value;
            }
            if (scoringMethods.byWeight) {
                BX.adjust(inputs.inputsPercentLabels[i], {html: ''});
            }
            if (scoringMethods.byPoints) {
                let parentRow = inputs.indicators[i].closest('div.view-indicator-grid-row');
                parentRow.style.gridTemplateColumns = '1fr 60px 20px';
                if (parentRow.querySelector('div.view-indicator-grid-row-3')) {
                    parentRow.querySelector('div.view-indicator-grid-row-3').remove();
                }
            }
            if (scoringMethods.byPoints && inputs.indicatorsInputs[i].value !== '') {
                inputs.indicatorsInputs[i].dataset.scaleScore = inputs.indicatorsInputs[i].value;
            }

            if (inputs.indicatorsInputs[i].placeholder === '1' && inputs.indicatorsInputs[i].value == '' && allEmpty) {
                inputs.indicatorsInputs[i].value = inputs.indicatorsInputs[i].dataset.scaleScore;
            }

            if (scoringMethods.byWeight && inputs.indicatorsInputs[i].value === '' && allEmpty) {
                inputs.indicatorsInputs[i].dataset.scaleScore = 1;
                inputs.indicatorsInputs[i].placeholder = inputs.indicatorsInputs[i].dataset.scaleScore;
            }
            inputs.indicatorsInputs[i].dataset.scaleScore = inputs.indicatorsInputs[i].dataset.scaleScore.replace(',', '.');
        }
        this.firstLoad = false;
    },
    GetScoringMethods: function () {
        let scoringMethodsBlock = document.querySelector('.score-methods-block');
        let scoringMethods = scoringMethodsBlock.querySelectorAll('input[type="radio"]');
        let enableMultiple = scoringMethodsBlock.querySelector('input[type="checkbox"]');
        return {
            'byWeight': scoringMethods[0].checked,
            'byPoints': scoringMethods[1].checked,
            'enableMultiple': enableMultiple.checked
        };
    },
    RecalcIndicatorPoints: function () {
        //CLEAR
        let inputs = this.GetInputs();
        if (inputs.indicators.length === 0) return;

        let scoringMethods = this.GetScoringMethods();
        if (scoringMethods.byWeight) {
            this.InsertPercentBlocks();
        }
        let totalPoints = 0.0;

        this.PrepareIndicatorsForm();

        let validationErrors = this.GetIndicatorsValidationErrors();

        if (Object.keys(validationErrors).length > 0) {
            if (BX('INDICATOR_ERROR_MESSAGE').innerHTML === '')
                BX('INDICATOR_ERROR_MESSAGE').innerHTML = validationErrors.text;
            if (validationErrors.input === 'total') {
                inputs.indicatorsInputs.forEach((input) => {
                    if (!input.classList.contains('error')) {
                        input.classList.add('error');
                    }
                })
            } else if (!validationErrors.input.classList.contains('error')) {
                validationErrors.input.classList.add('error');
            }

            BX("saveCompetenceButton").disabled = true;
            BX.addClass(BX("saveCompetenceButton"), "ui-btn-disabled");
            return;
        }
        for (let i = 0; i < inputs.indicatorsInputs.length; i++) {
            totalPoints += parseFloat(inputs.indicatorsInputs[i].dataset.scaleScore);
        }
        //calc row percents
        if (scoringMethods.byPoints) {
            BX.adjust(BX('INDICATOR_TOTAL_WEIGHT'), {html: totalPoints});
        } else {
            if (totalPoints !== 0 && !isNaN(totalPoints)) {
                BX.adjust(BX('INDICATOR_TOTAL_WEIGHT'), {html: totalPoints.toFixed(1)});
                BX.adjust(BX('INDICATOR_TOTAL_PERCENT'), {html: '100%'});
                for (i = 0; i < inputs.indicatorsInputs.length; i++) {
                    let percent = (inputs.indicatorsInputs[i].dataset.scaleScore / totalPoints) * 100;
                    if (!isNaN(percent) && inputs.inputsPercentLabels[i])
                        BX.adjust(inputs.inputsPercentLabels[i], {html: percent.toFixed(1) + '%'});
                }
            }
        }
        BX("saveCompetenceButton").disabled = false;
        BX.removeClass(BX("saveCompetenceButton"), "ui-btn-disabled");
        if (!this.CheckEmptyIndicators()) {
            BX("saveCompetenceButton").disabled = true;
        }
    },
    GetIndicatorsValidationErrors: function () {
        let scoringMethods = this.GetScoringMethods();
        if (Object.keys(this.IndicatorsNotUniqueErrors()).length > 0) {
            return this.IndicatorsNotUniqueErrors();
        }
        if (Object.keys(this.ValueConditionErrors()).length > 0) {
            return this.ValueConditionErrors();
        }
        if (scoringMethods.byWeight) {
            return this.ValidationByWeight();
        } else if (scoringMethods.enableMultiple) {
            return this.ValidationForMultiple();
        } else {
            return this.ValidationByPoints();
        }
    },
    IndicatorsNotUniqueErrors: function () {
        let checkedInputs = [];
        let inputs = this.GetInputs();

        for (let i = 0; i < inputs.indicators.length; i++) {
            let value = inputs.indicators[i].value;
            if (!checkedInputs.includes(value))
                checkedInputs.push(value);
            else
                return {
                    'text': BX.message('ERROR_INDICATOR_NOT_UNIQUE'),
                    'input': inputs.indicators[i].previousElementSibling
                };
        }
        return {};
    },
    ValueConditionErrors: function () {
        let inputs = this.GetInputs();
        for (let i = 0; i < inputs.indicatorsInputs.length; i++) {
            let scaleScore = Number(inputs.indicatorsInputs[i].dataset.scaleScore);
            if (isNaN(scaleScore)) {
                return {
                    'text': BX.message('ERROR_VALUE_NOT_INT'),
                    'input': inputs.indicatorsInputs[i]
                };
            }
            if (scaleScore === 0) {
                return {
                    'text': BX.message('ERROR_VALUE_NOT_SET'),
                    'input': inputs.indicatorsInputs[i]
                };
            }
        }
        return {};
    },
    ValidationByWeight: function () {
        let inputs = this.GetInputs();
        let sumOfPositive = 0;
        let sumOfNegative = 0;
        for (let i = 0; i < inputs.indicatorsInputs.length; i++) {
            let scaleScore = Number(inputs.indicatorsInputs[i].dataset.scaleScore);
            if (scaleScore > 0) sumOfPositive += scaleScore;
            if (scaleScore < 0) sumOfNegative += Math.abs(scaleScore);
        }
        if (sumOfPositive <= sumOfNegative) {
            return {
                'text': BX.message('ERROR_INDICATOR_NEGATIVE_GREATER_POSITIVE'),
                'input': 'total'
            }
        }
        return {};
    },
    ValidationForMultiple: function () {
        let inputs = this.GetInputs();
        let total = 0.0;
        for (let i = 0; i < inputs.indicatorsInputs.length; i++) {
            let scaleScore = Number(inputs.indicatorsInputs[i].dataset.scaleScore);
            total += scaleScore;
        }
        if (total !== Number(this.data.ASSESSMENT_SCALE.MAX))
            return {
                'text': BX.message('ERROR_SUM_OF_POINTS')+this.data.ASSESSMENT_SCALE.MAX,
                'input': 'total'
            }
        return {};
    },
    ValidationByPoints: function () {
        let inputs = this.GetInputs();
        let positiveSum = 0;
        let negativeSum = 0;
        for (let i = 0; i < inputs.indicatorsInputs.length; i++) {
            let scaleScore = Number(inputs.indicatorsInputs[i].dataset.scaleScore);
            if (!Number.isInteger(scaleScore)||
                scaleScore > parseInt(this.data.ASSESSMENT_SCALE.MAX) ||
                scaleScore < parseInt(this.data.ASSESSMENT_SCALE.MIN)
            ) {
                return {
                    'text': BX.message('ERROR_VALUE_NOT_POSITIVE'),
                    'input': inputs.indicatorsInputs[i]
                };
            }
            if (inputs.indicatorsInputs[i].dataset.scaleScore > 0) positiveSum += parseInt(inputs.indicatorsInputs[i].dataset.scaleScore);
            if (inputs.indicatorsInputs[i].dataset.scaleScore < 0) negativeSum += parseInt(inputs.indicatorsInputs[i].dataset.scaleScore);
            if (Math.abs(negativeSum) > Math.abs(positiveSum))
                return {
                    'text': BX.message('ERROR_INDICATOR_NEGATIVE_GREATER_POSITIVE'),
                    'input': inputs.indicatorsInputs[i]
                };
        }
        return {};
    },
    AddIndicator: function(item) {
        const node = BX.create('div', {'attrs':{'class':'readonly'}, html:`
            <div class="view-indicator-grid-row view-indicator-grid-row-inputs" data-indicator-id="${item['id']}">
                <div class="view-indicator-grid-row-1">
                    <div class="view-indicator-name">${item['name']}</div>
                    <input
                        type="hidden"
                        name="INDICATOR_VALUE[]"
                        value="${item['id']}"
                    />
                </div>
                <div class="view-indicator-grid-row-2">
                    <div class="ui-ctl ui-ctl-textbox" style="width: 100%; display: block;">
                        <input type="text" name="INDICATOR_DESCRIPTION[]" style="text-align: center;" value="" onchange="BX.Ithive.Competence.RecalcIndicatorPoints()"
                        data-scale-score="" class="ui-ctl-element" autocomplete="off"/>
                    </div>
                </div>
                <div class="view-indicator-grid-row-3">
                    <div class="label-title">
                        <label class="indicator_percent_label" style="text-align: center;"></label>
                    </div>
                </div>
                <div class="view-indicator-grid-row-4" onclick="BX.Ithive.Competence.DeleteIndicator(this);">x</div>
            </div>
        `});
        BX.append(node, BX('INDICATOR_TABLE_BODY'));
        BX.Ithive.Competence.RecalcIndicatorPoints();
        BX.Ithive.Competence.EmptyIndicators();
    },

    ChangeIndicators: function () {
        const form = BX('COMPETENCE_FORM');
        const input = form.querySelector('[name="ID"]');
        const competenceId = input ? input.value : 0;

        const selectedIndicatorNodes = Array.apply(null, document.querySelectorAll('[name="INDICATOR_VALUE[]"]'));
        const selectedIndicatorIds = selectedIndicatorNodes.map((node) => node.value);

        BX.SidePanel.Instance.open('/university/competenties/indicators/', {
            cacheable: false,
            allowChangeHistory: false,
            requestMethod: 'post',
            requestParams: {
                COMPETENCE_ID: competenceId,
                SELECTED_INDICATOR_IDS: selectedIndicatorIds,
            },
            events: {
                onSaveIndicators: (eventSlider) => {
                    const slider = eventSlider.getSlider();
                    const selectedIndicators = slider.getData().data.selectedIndicators;

                    const oldSelectedIndicatorIds = selectedIndicatorIds;
                    const curSelectedIndicatorIds = selectedIndicators.map((item) => item.id);


                    const toAdd = selectedIndicators.filter((item) => !oldSelectedIndicatorIds.includes(item.id));

                    const toDel = oldSelectedIndicatorIds.filter((id) => !curSelectedIndicatorIds.includes(id));

                    toDel.forEach((id) => {
                        this.DeleteIndicatorById(id);
                    });

                    toAdd.forEach((item) => {
                        this.AddIndicator(item);
                    });

                    selectedIndicators.forEach((item) => {
                        const indicatorNameNode = document.querySelector('[data-indicator-id="' + item.id + '"] .view-indicator-name');
                        if (indicatorNameNode) {
                            indicatorNameNode.innerText = item.name;
                        }
                    });
                },
            },
        });
    },
    DeleteIndicator: function (obj) {
        var parent = obj.parentElement;
        parent.remove();
        BX.Ithive.Competence.RecalcIndicatorPoints();
        BX.Ithive.Competence.EmptyIndicators();
    },

    DeleteIndicatorById: function (id) {
        const containerNode = document.querySelector('[data-indicator-id="' + id + '"]');

        if (containerNode) {
            containerNode.remove();
            BX.Ithive.Competence.RecalcIndicatorPoints();
            BX.Ithive.Competence.EmptyIndicators();
        }
    },

    InsertPercentBlocks: function () {
        let gridRows3 = document.querySelectorAll('div.view-indicator-grid-row-3');
        let body = document.getElementById('INDICATOR_TABLE_BODY');
        let bodyRows = body.querySelectorAll('div.view-indicator-grid-row');
        if (gridRows3.length > 0 && gridRows3.length === bodyRows.length)
            return;
        let header = document.getElementById('INDICATOR_TABLE_HEADER');
        let footer = document.getElementById('INDICATOR_TABLE_FOOTER');

        let headerRow = header.querySelector('div.view-indicator-grid-row');
        let headerBlock = BX.create('div', {
            'attrs': {'class':'view-indicator-grid-row-3'}, html: ``
        });

        if (!headerRow.querySelector('div.view-indicator-grid-row-3')) {
            headerRow.insertBefore(headerBlock, headerRow.lastElementChild);
        }
        headerRow.style.gridTemplateColumns = '';

        bodyRows.forEach((row) => {
            if (!row.querySelector('div.view-indicator-grid-row-3')) {
                let bodyBlock = BX.create('div', {
                    'attrs': {'class': 'view-indicator-grid-row-3'}, html: `  
                        <div class="label-title">
                            <label class="indicator_percent_label"></label>
                        </div>
                    `
                });
                row.insertBefore(Object.assign(bodyBlock), row.lastElementChild);
                row.style.gridTemplateColumns = '';
            }
        });

        let footerRow = footer.querySelector('div.view-indicator-grid-row');
        let footerBlock = BX.create('div', {
            'attrs': {'class':'view-indicator-grid-row-3'}, html: `
                <label id="INDICATOR_TOTAL_PERCENT"></label>
            `
        });
        if (!footerRow.querySelector('div.view-indicator-grid-row-3')) {
            footerRow.insertBefore(footerBlock, footerRow.lastElementChild);
        }
        footerRow.style.gridTemplateColumns = '';
    }
}