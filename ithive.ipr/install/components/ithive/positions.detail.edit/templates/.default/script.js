BX.namespace('BX.Ithive.IPR.Positions.Detail.Edit');

BX['Ithive'].IPR.Positions.Detail.Edit = {

    /* region Common */
    /**
     * Object initialization
     *
     * @param params
     */
    init: function (params) {
        this.componentName = params.componentName;
        this.additionalModules = params.additionalModules;
        this.container = params.container;
        BX.UI.Hint.init(this.container);
        this.form = params.form;
        this.competenceListContainer = params.competenceListContainer;
        this.saveButton = params.saveButton;
        this.errorsNode = params.errorsNode;
        this.maxIndicatorPoint = params.maxIndicatorPoint;
        this.positionIblockId = params.positionIblockId;
        this.positionSectionListSelected = params.positionSectionListSelected || [];
        this.positionGrowPathsListSelected = params.positionGrowPathsListSelected || [];
        this.positionHorGrowPathsListSelected = params.positionHorGrowPathsListSelected || [];
        this.positionLevels = params.positionLevels || [];
        this.positionsSelectedLevel = params.positionsSelectedLevel || [];
        this.entitySelectorsParams = {
            IBLOCK_SECTION: {
                multiple: 'Y',
                dialogOptions: {
                    id: 'IBLOCK_SECTION',
                    context: 'IBLOCK_SECTION',
                    recentTabOptions: {
                        visible: false
                    },
                    selectedItems: this.positionSectionListSelected,
                    entities: [
                        {
                            id: 'ithive_iblock_tree',
                            dynamicLoad: true,
                            options: {
                                mode: 'sections',
                                iblockId: this.positionIblockId
                            }
                        },
                    ],
                }
            },
            PROPERTY_LEVELUP: {
                multiple: 'Y',
                dialogOptions: {
                    id: 'PROPERTY_LEVELUP',
                    context: 'PROPERTY_LEVELUP',
                    recentTabOptions: {
                        visible: false
                    },
                    selectedItems: this.positionGrowPathsListSelected,
                    entities: [
                        {
                            id: 'ithive_iblock_tree',
                            dynamicLoad: true,
                            options: {
                                mode: 'elements',
                                iblockId: this.positionIblockId,
                            }
                        },
                    ],
                }
            },
            PROPERTY_LEVEL: {
                multiple: false,
                dialogOptions: {
                    id: 'PROPERTY_LEVEL',
                    context: 'PROPERTY_LEVEL',
                    recentTabOptions: {
                        visible: false
                    },
                    selectedItems: this.positionsSelectedLevel ,
                    entities: [
                        {
                            id: `custom-prop`,
                        },
                    ],
                    tabs: [
                        { id: 'custom-prop', title: '', itemOrder: { id: 'asc' } },
                    ],
                    items: this.positionLevels
                }
            },
            PROPERTY_LEVELUP_HOR: {
                multiple: 'Y',
                dialogOptions: {
                    id: 'PROPERTY_LEVELUP_HOR',
                    context: 'PROPERTY_LEVELUP_HOR',
                    recentTabOptions: {
                        visible: false
                    },
                    selectedItems: this.positionHorGrowPathsListSelected,
                    entities: [
                        {
                            id: 'ithive_iblock_tree',
                            dynamicLoad: true,
                            options: {
                                mode: 'elements',
                                iblockId: this.positionIblockId,
                            }
                        },
                    ],
                }
            }
        }
        this.entitySelectorList = {}
        this.addEntitySelectorList();
    },

    /**
     *  Get form data
     */
    getFormData: function () {
        let data = {};
        let processedCompetenceList = [];
        // Left block
        data.ID = this.form.querySelector('input[name="ID"]').value;
        data.IBLOCK_ID = this.form.querySelector('input[name="IBLOCK_ID"]').value;
        data.NAME = this.form.querySelector('input[name="NAME"]').value;
        data.DETAIL_TEXT = this.form.querySelector('textarea[name="DETAIL_TEXT"]').value;
        if (this.form.querySelector('input[name="DETAIL_PICTURE"]')) {
            data.DETAIL_PICTURE = this.form.querySelector('input[name="DETAIL_PICTURE"]').value;
        }
        if (this.form.querySelector('input[name="DETAIL_PICTURE_del"]')) {
            data.DETAIL_PICTURE_del = this.form.querySelector('input[name="DETAIL_PICTURE_del"]').value;
        }
        if (this.form.querySelector('input[name="DETAIL_PICTURE[name]"]')) {
            data.DETAIL_PICTURE = {
                name: this.form.querySelector('input[name="DETAIL_PICTURE[name]"]').value,
                type: this.form.querySelector('input[name="DETAIL_PICTURE[type]"]').value,
                tpm_name: this.form.querySelector('input[name="DETAIL_PICTURE[tmp_name]"]').value,
                size: this.form.querySelector('input[name="DETAIL_PICTURE[size]"]').value,
            }
        }
        for (let id in this.entitySelectorList) {
            data[id] = this.getSelectedItems(id);
        }
        // Right block
        data.PROPERTY_COMP_REQ = [];
        data.PROPERTY_COMP_RECOM = [];
        data.PROPERTY_COMPETENCE_LEVELS = [];
        let selectedCompetenceNodeList = this.competenceListContainer.querySelectorAll('input.competence_checkbox[type="checkbox"]:checked');
        selectedCompetenceNodeList.forEach((node) => {
            if (!processedCompetenceList.includes(node.value)) {
                // Add data "COMP_REQ" and "COMP_RECOM"
                let selectStatusNode = this.competenceListContainer.querySelector(`select[data-competence-select-id="${node.value}"]`);
                if (selectStatusNode !== null && selectStatusNode !== undefined) {
                    if (selectStatusNode.value === 'REQUIRED') {
                        data.PROPERTY_COMP_REQ.push(selectStatusNode.dataset.competenceSelectId);
                    }
                    if (selectStatusNode.value === 'RECOMMENDED') {
                        data.PROPERTY_COMP_RECOM.push(selectStatusNode.dataset.competenceSelectId);
                    }
                }
                // Add data "COMPETENCE_LEVELS"
                if (this.additionalModules['ithive.assessment360']) {
                    let generalValue;
                    let indicatorListNode = node.parentElement.parentElement.nextElementSibling;
                    let indicatorGeneralNode = this.competenceListContainer.querySelector(`[data-id="indicator_general_${node.value}"]`);
                    let competenceLevels = {
                        COMPETENCE_ID: node.value,
                    };
                    if (node.dataset.indicatorIsPoint) {
                        if (indicatorGeneralNode.tagName === 'INPUT') {
                            generalValue = Number(indicatorGeneralNode.value);
                        }
                        if (indicatorGeneralNode.tagName === 'DIV') {
                            generalValue = Number(indicatorGeneralNode.innerText);
                        }
                        if (generalValue > 0) {
                            competenceLevels.LEVEL = generalValue;
                            competenceLevels.INDICATORS = {};
                            if (indicatorListNode !== null && indicatorListNode !== undefined) {
                                let competenceIndicatorList = indicatorListNode.querySelectorAll(`input[data-competence-id="${node.value}"]`);
                                competenceIndicatorList.forEach((indicatorNode) => {
                                    if (Number(indicatorNode.value) > 0) {
                                        competenceLevels.INDICATORS[indicatorNode.dataset.indicatorId] = Number(indicatorNode.value);
                                    }
                                });
                            }
                        }
                    } else {
                        generalValue = Number((indicatorGeneralNode.value + '').replace(',', '.'));
                        if (generalValue) {
                            competenceLevels.LEVEL = generalValue;
                        }
                    }
                    data.PROPERTY_COMPETENCE_LEVELS.push(competenceLevels);
                }
                processedCompetenceList.push(node.value);
            }
        });
        return data;
    },

    /**
     * Validate form data before send to server
     *
     * errors:
     * 1 - INDICATOR_MORE_MAX_VALUE - indicator value more max available value
     *
     * @param formData
     * @returns {{errorList: *[], status: boolean}}
     */
    validateFormData: function (formData) {
        let validateData = {
            errorList: [],
            status: true
        };
        // Check title
        if (formData.NAME === '') {
            validateData.status = false;
            validateData.errorList.push('RF_NAME');
        }
        // Check section
        if (formData.IBLOCK_SECTION.length === 0) {
            validateData.status = false;
            validateData.errorList.push('RF_IBLOCK_SECTION');
        }
        // Check indicator values
        if (formData.PROPERTY_COMPETENCE_LEVELS.length) {
            formData.PROPERTY_COMPETENCE_LEVELS.forEach((competenceLevel) => {
                let generalIndicatorNodeList = this.competenceListContainer.querySelectorAll(`input[data-id="indicator_general_${competenceLevel.COMPETENCE_ID}"]`);
                generalIndicatorNodeList.forEach((node) => {
                    if (Number(node.value) > this.maxIndicatorPoint) {
                        if (validateData.status === true && !validateData.errorList.includes('INDICATOR_MORE_MAX_VALUE')) {
                            validateData.status = false;
                            validateData.errorList.push('INDICATOR_MORE_MAX_VALUE');
                        }
                        this.synchronizeInputError(node, 'add');
                    } else {
                        this.synchronizeInputError(node, 'remove');
                    }
                });
                if (competenceLevel.hasOwnProperty('INDICATORS')) {
                    for (let indicatorId in competenceLevel.INDICATORS) {
                        let indicatorInputNodeList = this.competenceListContainer.querySelectorAll(`input[data-indicator-id="${indicatorId}"]`);
                        if (competenceLevel.INDICATORS[indicatorId] > this.maxIndicatorPoint) {
                            if (validateData.status === true && !validateData.errorList.includes('INDICATOR_MORE_MAX_VALUE')) {
                                validateData.status = false;
                                validateData.errorList.push('INDICATOR_MORE_MAX_VALUE');
                            }
                            indicatorInputNodeList.forEach((node) => {
                                this.synchronizeInputError(node, 'add');
                            });
                        } else {
                            indicatorInputNodeList.forEach((node) => {
                                this.synchronizeInputError(node, 'remove');
                            });
                        }
                    }
                }
            });
        }
        this.synchronizeBottomErrors(validateData.errorList)
        return validateData;
    },

    /**
     * Synchronize error input layout
     *
     * @param node
     * @param logic
     */
    synchronizeInputError: function (node, logic) {
        if (logic === 'remove') {
            if (node.classList.contains('border_color_red')) {
                node.classList.remove('border_color_red');
            }
        }
        if (logic === 'add') {
            if (!node.classList.contains('border_color_red')) {
                node.classList.add('border_color_red');
            }
        }
    },

    /**
     * Show bottom error info
     *
     * @param errorList
     */
    synchronizeBottomErrors: function (errorList) {
        let requiredFiledNotSetList = [];
        this.errorsNode.innerHTML = '';
        if (errorList.length === 0) {
            if (!this.errorsNode.classList.contains('display_none')) {
                this.errorsNode.classList.add('display_none');
            }
        } else {
            errorList.forEach((errorId) => {
                switch (errorId) {
                    case 'INDICATOR_MORE_MAX_VALUE':
                        this.errorsNode.insertAdjacentHTML(
                            `afterbegin`,
                            `
                            ${BX.message(errorId).replace('#MAX#', this.maxIndicatorPoint)}
                            <br>
                            `
                        );
                        break;
                }
                if (errorId.includes('RF')) {
                    requiredFiledNotSetList.push(errorId)
                }
            });
            if (this.errorsNode.classList.contains('display_none')) {
                this.errorsNode.classList.remove('display_none');
            }
        }
        this.showRequiredFieldListNotSetError(requiredFiledNotSetList);
    },

    /**
     * Add OR remove error css class for input block
     *
     * @param requiredFieldListNotSet
     */
    synchronizeInputBlockError: function (requiredFieldListNotSet) {
        let allInputBlockErrorNodeList = this.form.querySelectorAll(`[data-error-id]`);
        allInputBlockErrorNodeList.forEach((node) => {
            if (node.classList.contains('error_field')) {
                node.classList.remove('error_field');
            }
        });
        requiredFieldListNotSet.forEach((errorId, index) => {
            let inputBlockNode = this.form.querySelector(`[data-error-id=${errorId.slice(3)}]`);
            if (!inputBlockNode.classList.contains('error_field')) {
                inputBlockNode.classList.add('error_field');
            }
        });
    },

    /**
     * Show error message about required fields
     *
     * @param requiredFieldListNotSet
     */
    showRequiredFieldListNotSetError: function (requiredFieldListNotSet = []) {
        if (requiredFieldListNotSet.length === 1) {
            this.errorsNode.insertAdjacentHTML(
                `afterbegin`,
                `
                ${BX.message('SET_REQUIRED_FIELD') + BX.message(requiredFieldListNotSet[0])}
                <br>
                `
            );
        } else {
            let errorFieldsString = '';
            requiredFieldListNotSet.forEach((errorId, index) => {
                errorFieldsString += BX.message(errorId);
                if ((index + 1) !== requiredFieldListNotSet.length) {
                    errorFieldsString += BX.message('AND');
                }
            });
            this.errorsNode.insertAdjacentHTML(
                `afterbegin`,
                `
                ${BX.message('SET_REQUIRED_FIELDS') + errorFieldsString}
                <br>
                `
            );
        }
        this.synchronizeInputBlockError(requiredFieldListNotSet);
    },

    /**
     * Disable save button
     */
    disableSaveButton: function () {
        if (this.saveButton.disabled !== true) {
            this.saveButton.disabled = true;
        }
    },

    /**
     * Enable save button
     */
    enableSaveButton: function () {
        if (this.saveButton.disabled !== false) {
            this.saveButton.disabled = false;
        }
    },

    /* endregion */

    /* region TagSelector */
    /**
     * Add entity selector list
     */
    addEntitySelectorList: function () {
        for (let id in this.entitySelectorsParams) {
            let tagSelector = new BX.UI.EntitySelector.TagSelector({
                id: id,
                multiple: this.entitySelectorsParams[id].multiple,
                dialogOptions: this.entitySelectorsParams[id].dialogOptions
            });
            tagSelector.renderTo(document.getElementById(id));
            this.entitySelectorList[id] = tagSelector;
        }
    },

    /**
     * Get selected id list from tagSelector
     *
     * @param tagSelectorId
     * @returns {*}
     */
    getSelectedItems: function (tagSelectorId) {
        if (this.entitySelectorList[tagSelectorId] && typeof this.entitySelectorList[tagSelectorId] === 'object') {
            let selectedItems = this.entitySelectorList[tagSelectorId].getTags();
            return selectedItems.map(function (item) {
                return item.id;
            });
        }
    },
    /* endregion */

    /* region Actions */

    /**
     * Update position data
     */
    savePosition: function () {
        let $this = this;
        let formData = $this.getFormData();
        let formDataValidate = this.validateFormData(formData);
        if (formDataValidate.status === false) {
            return;
        }
        this.disableSaveButton();
        BX.ajax.runComponentAction(
            $this.componentName,
            'savePosition',
            {
                mode: 'class',
                data: {
                    formData: formData
                }
            },
        ).then(function (response) {
            $this.enableSaveButton();
            if (response.status === 'success') {
                BX.addCustomEvent("SidePanel.Slider:onClose", function(event) {
                    window.location.href = '/university/positions/';
                });
                BX.SidePanel.Instance.close();
            }
        });
    }
    /* endregion */

}
