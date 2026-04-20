'use strict'
BX.namespace('Ithive.IPR.Course.Review.Add');
BX.Ithive.IPR.Course.Review.Add = {
    /* region Common */
    init: function (parameters) {
        this.common = parameters.common;
        this.data = parameters.data;
        this.nodeList = parameters.nodeList;
        this.addEventListeners();
        if (this.data.existReview === false) {
            BX.fireEvent(this.nodeList.showInfo, 'click');
            BX.fireEvent(this.nodeList.showResult, 'click');
        } else {
            this.synchronizeForm();
        }
    },
    addEventListeners: function () {
        if (this.nodeList.showInfo){
            this.nodeList.showInfo.addEventListener('change', () => {this.change__nodeList_showInfo()});
        }
        if (this.nodeList.showResult) {
            this.nodeList.showResult.addEventListener('change', () => {this.change__nodeList_showResult()});
        }
        this.nodeList.submit.addEventListener('click', () => {this.click__nodeList_submit()});
    },
    synchronizeForm: function () {
        if (this.data.showInfo) {
            BX.fireEvent(this.nodeList.showInfo, 'click');
        }
        if (this.data.showResult) {
            BX.fireEvent(this.nodeList.showResult, 'click');
        }
    },
    /* endregion */

    /* region Events */
    change__nodeList_showInfo: function () {
        if (this.nodeList.showInfo.checked) {
            if (this.nodeList.showResult?.nextElementSibling.classList.contains('hidden')) {
                this.nodeList.showResult?.nextElementSibling.classList.remove('hidden');
            } else {
                this.nodeList.showResult?.nextElementSibling.classList.add('hidden');
            }
            if (this.nodeList.quote.classList.contains('hidden')) {
                this.nodeList.quote.classList.remove('hidden')
            } else {
                this.nodeList.quote.classList.add('hidden')
            }
        } else {
            this.nodeList.showResult?.nextElementSibling.classList.add('hidden');
            this.nodeList.quote.classList.add('hidden');
            this.nodeList.quoteTest.classList.add('hidden');
            if (this.nodeList.showResult) {
                this.nodeList.showResult.checked = false;
            }
        }
    },
    change__nodeList_showResult: function () {
        if (this.nodeList.showResult && this.nodeList.showResult.checked) {
            this.nodeList.quoteTest.classList.remove('hidden');
        } else {
            this.nodeList.quoteTest.classList.add('hidden');
        }
    },
    click__nodeList_submit: function () {
        BX.unbindAll(this.nodeList.submit);
        this.submit();
    },
    /* endregion */

    /* region Submit */
    submit: function () {
        if (this.validate() === false) {
            return;
        }
        let $this = this;
        let formData = this.getFormData();
        formData.quoteMessage = this.getQuoteData(formData.showInfo, formData.showResult);
        BX.ajax.runComponentAction(
            $this.common.componentName,
            'addReview',
            {
                mode: 'class',
                data: {
                    formData: formData
                }
            },
        ).then(function (response) {
            if (response.status === 'success') {
                if ($this.common.isSlider) {
                    BX.SidePanel.Instance.postMessageTop(window, "Ithive.Ipr.CourseReviewAdd", {});
                    BX.SidePanel.Instance.getTopSlider().close();
                } else if (!window.BXMobileApp) {
                    if($this.nodeList.islanding){
                        window.location.href = `/university/learning/course/${$this.nodeList.course.value}/?INDEX=Y`
                    }else {
                        window.location.href = `/university/learning/course.php?COURSE_ID=${$this.nodeList.course.value}&INDEX=Y`
                    }
                } else {
                    window.location.href = `/mobile/university/learning/course.php?COURSE_ID=${$this.nodeList.course.value}&INDEX=Y`
                }
            } else {
                console.error('error has been occurred!');
            }
        });
    },
    validate: function () {
        let status = true;
        let rattingGeneralNode = this.nodeList.rating.previousElementSibling.previousElementSibling.parentElement;
        if (this.nodeList.rating.value === '0' || this.nodeList.rating.value === '') {
            this.showError_notSetRatting(rattingGeneralNode);
            status = false;
        } else {
            this.hideError_notSetRatting(rattingGeneralNode);
        }
        if (this.nodeList.submit.classList.contains('ui-btn-wait')) {
            this.nodeList.submit.classList.remove('ui-btn-wait');
        }
        return status;
    },
    getFormData: function () {
        let data = {};
        data.rating = this.nodeList.rating.value;
        data.review = this.nodeList.review.value;
        if (this.nodeList.showInfo) {
            data.showInfo = this.nodeList.showInfo.checked === true;
        }
        if (this.nodeList.showResult) {
            data.showResult = this.nodeList.showResult.checked === true;
        }

        data.islanding = this.nodeList.islanding.value;
        data.course = this.nodeList.course.value;
        data.forum = this.nodeList.forum.value;
        data.topic = this.nodeList.topic.value;
        data.hash = this.nodeList.hash.value;
        return data;
    },
    getQuoteData: function (showInfo, showResult) {
        let quoteMessage = '';
        if (showInfo) {
            let courseInfo = this.nodeList.quote.firstElementChild.nextElementSibling.innerText;
            quoteMessage = '[QUOTE]' + quoteMessage + courseInfo;
        }
        if (showResult) {
            let itemListNode = this.nodeList.quote.lastElementChild.querySelectorAll('span.js_test_item');
            itemListNode.forEach(function (node, index){
                quoteMessage = quoteMessage + node.innerText;
            });
            quoteMessage = quoteMessage + '[/QUOTE]';
        } else {
            if (showInfo) {
                quoteMessage = quoteMessage + '[/QUOTE]';
            }
        }
        return quoteMessage;
    },
    /* endregion */

    /* region Errors */
    showError_notSetRatting: function (rattingGeneralNode) {
        rattingGeneralNode.insertAdjacentHTML(
            `afterend`,
            `
            <div class="ithive__error_note warning ${this.common.isSlider ? 'slider' : ''}">
                ${BX.message(`ERROR_NOT_SET_RATTING`)}
            </div>
            `
        )
    },
    hideError_notSetRatting: function (rattingGeneralNode) {
        rattingGeneralNode.nextElementSibling.remove();
    }
    /* endregion */
}
