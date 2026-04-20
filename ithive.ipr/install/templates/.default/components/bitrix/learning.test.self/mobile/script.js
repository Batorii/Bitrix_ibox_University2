'use strict';

BX.namespace('Ithive.Learning.Test.Self.Mobile');

BX.Ithive.Learning.Test.Self.Mobile = {

	init: function (options) {
		this.testID = options.testID;
		this.activeTab = options.activeTab;
		this.questionsCount = options.questionsCount;
		this.questionPrefix = 'learn_question_' + this.testID + '_';
		this.tabPrefix = 'learn_tab_' + this.testID + '_';
		this.formPrefix = 'form_self_' + this.testID + '_';
		this.selectTab(this.activeTab);
	},

	disableTab: function (tabIndex) {
		let question = document.getElementById(this.questionPrefix+tabIndex);
		let tab = document.getElementById(this.tabPrefix+tabIndex);
		if (question && tab)
		{
			question.style.display = 'none';
			tab.className = 'question_icon';
		}
	},

	selectTab: function (tabIndex) {
		let question = document.getElementById(this.questionPrefix+tabIndex);
		let tab = document.getElementById(this.tabPrefix+tabIndex);
		if (question && tab)
		{
			this.disableTab(this.activeTab);
			this.activeTab = tabIndex;
			question.style.display = 'block';
			tab.className = 'question_icon_selected';
		}
		this.synchronizeNavigationButtons();
	},

	changeAnswer: function (questionId) {
		let form = document.forms[this.formPrefix+this.activeTab];
		if (!form) {
			return;
		}
		let j = 0;
		for(let i = 0; i < form.elements.length; i++)
		{
			let el = form.elements[i];
			let type = el.type.toLowerCase();
			let tag = el.tagName.toLowerCase();
			if (type === 'radio' || type === 'checkbox')
			{
				if (el.checked === true)
				{
					form.submit.disabled = false;
					return;
				}
				j++;
			}
			else if (tag === 'select')
			{
				if (el.selectedIndex === 0)
				{
					form.submit.disabled = true;
					return;
				}
			}
		}

		let questionType = 'question_type';
		if ((questionId !== true) && (questionId !== null)) {
			questionType = questionType + '_' + questionId.toString();
		}
		form.submit.disabled = document.getElementById(questionType).value !== 'R';
	},

	checkAnswer: function (incorrectMessageBlockId) {
		let form = document.forms[this.formPrefix + this.activeTab];

		if (!form) {
			return;
		}

		let bWasError = false;

		let j = 0;
		for (let i = 0; i < form.elements.length; i++)
		{
			let el = form.elements[i];
			let type = el.type.toLowerCase();
			let tag = el.tagName.toLowerCase();
			if (type === 'radio' || type === 'checkbox')
			{
				if (form.elements['right_'+j].value === 'Y')
				{
					el.parentElement.className = 'correct'
					if (el.checked !== true)
						bWasError = true;
				}
				else
				{
					el.parentElement.className = 'incorrect'
					if (el.checked === true)
						bWasError = true;
				}
				el.disabled = true;
				form.submit.disabled = true;
				j++;
			}
			else if (tag === 'select')
			{
				if (el.name === 'answer['+el.options[el.selectedIndex].value+']') {
					el.className = 'correct'
					if (el.previousElementSibling.classList.contains('icon_choice')) {
						el.previousElementSibling.classList.add('correct');
					}
				} else {
					el.className = 'incorrect'
					if (el.previousElementSibling.classList.contains('icon_choice')) {
						el.previousElementSibling.classList.add('incorrect');
					}
					bWasError = true;
				}
				el.disabled = true;
				form.submit.disabled = true;
				j++;
			}
		}

		if (bWasError && (incorrectMessageBlockId !== null)) {
			document.getElementById(incorrectMessageBlockId).style.display = '';
		}
	},

	synchronizeNavigationButtons: function () {
		let form = document.forms[this.formPrefix + this.activeTab];
		let nextButton = form.querySelector('input[name="next"]');
		let backButton = form.querySelector('input[name="back"]');
		if (this.activeTab === 1) {
			backButton.type = 'hidden';
			nextButton.type = 'button';
		} else if (this.activeTab === 5){
			backButton.type = 'button';
			nextButton.type = 'hidden';
		} else {
			backButton.type = 'button';
			nextButton.type = 'button';
		}
	},

	goToQuestion: function (direction) {
		this.selectTab(direction === 'next' ? this.activeTab + 1 : this.activeTab - 1);
	},

}
