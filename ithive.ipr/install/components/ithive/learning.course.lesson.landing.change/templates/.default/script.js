BX.namespace('BX.Ithive.Course.Lesson.Landing.Change');

BX.Ithive.Course.Lesson.Landing.Change = {

	init: function (params)
	{
		this.data = params;
		this.saveButton = BX(params.saveButtonId);
		this.containerId = BX(params.containerId);
		this.codeField = BX(params.codeField);
		this.codeFieldOldValue = this.codeField.value;
		this.nameField = BX(params.nameField);
		this.getWrapperCodeField = BX.findParent(this.codeField, {className: "ui-ctl ui-ctl-textbox"});
		this.getWrapperNameField = BX.findParent(this.nameField, {className: "ui-ctl ui-ctl-textbox"});
		this.danger = BX(params.containerDanger);
		this.changeFlafCodeField = false;
		this.activeLinked = false;
		this.sendForm = true;
		this.action = params.action;

		this.bindEvents();
        this.actionLink();
	},

	bindEvents: function() {
		var _this = this;

		this.codeField.addEventListener(
			'input',
			function (event){
				var target = event.target || event.srcElement;

				if(_this.codeFieldOldValue != target.value){
					_this.changeFlafCodeField = true;
				}else{
					_this.changeFlafCodeField = false;
				}

				_this.checkFields();
				_this.showDanger();
			}
		);

		this.nameField.addEventListener(
			'input',
			function (event){
				var target = event.target || event.srcElement;

				if(_this.activeLinked) {
					_this.transliterate(target.value, _this.codeField);
				}

				_this.checkFields();
			}
		);

		BX.bind(this.saveButton, 'click', BX.delegate(function(event){
			event.preventDefault();
			_this.onSave(event);
		}));
	},

    actionLink: function() {
        if (this.action === "add") {
            this.setLinked("setLinked");
            this.saveButton.setAttribute("disabled", "disabled");
        }
    },

	onSave: function (event) {
        if (this.getWrapperCodeField) {
            if (this.activeLinked) {
                this.getWrapperCodeField.firstElementChild.removeAttribute("disabled");
            }
        }
        
		var form = BX('landing-site-set-form'),
			prepared = BX.ajax.prepareForm(form),
			i;

		for (i in prepared.data)
		{
			if (prepared.data.hasOwnProperty(i) && i == '')
			{
				delete prepared.data[i];
			}
		}
        
        if (prepared.data.fields.CODE !== undefined && prepared.data.fields.CODE !== "" && prepared.data.fields.NAME !== "") {
            if (this.action === "add") {
                BX.ajax.runAction(
                    'ithive:ipr.LearningLanding.createLandingLesson',
                    {
                        data: {
                            'siteId': prepared.data.fields.SITE_ID,
                            'courseId': prepared.data.fields.LANDING_ID,
                            'parentLessonId': prepared.data.fields.LESSON_ID,
                            'code': prepared.data.fields.CODE,
                            'title': prepared.data.fields.NAME,
                        }
                    },
                ).then(function (response) {
                    if (response.status === 'success') {
                        let sliderTop = BX.SidePanel.Instance.getTopSlider();

                        BX.SidePanel.Instance.open(response.data.landingView, {
                            cacheable: false,
                            customLeftBoundary: 60,
                            allowChangeHistory: true,
                            events: {
                                onClose: function onClose() {
                                    sliderTop.close();
                                }
                            }
                        });

                        BX.SidePanel.Instance.open(response.data.landingEdit, {
                            cacheable: false,
                            customLeftBoundary: 60,
                            allowChangeHistory: false,
                            events: {
                                onClose: function onClose() {
                                    BX.SidePanel.Instance.getOpenSliders().forEach((slider) => {
                                        slider.url = BX.Uri.addParam(slider.getUrl(), {IFRAME: "Y"});
                                        slider.requestMethod = 'post';
                                        slider.setFrameSrc();
                                        slider.reload();
                                    })
                                }
                            }
                        });
                    }
                })
            } else {
                BX.ajax.runComponentAction(
                    'ithive:learning.course.lesson.landing.change',
                    'save',
                    {
                        mode: 'class',
                        data:  {DATA:prepared.data.fields},
                    }
                ).then(function (res) {
                    let sliderTop = BX.SidePanel.Instance.getTopSlider();
                    BX.SidePanel.Instance.getOpenSliders().forEach((slider) => {
                        if(res.data) {
                            slider.url = res.data;
                            slider.setFrameSrc();
                            if(slider.url.indexOf("settings")){
                                slider.close();
                            }
                        }else{
                            slider.reload();
                        }
                    })
                    sliderTop.close();
                    sliderTop.destroy();
                });
            }
        } else {
            BX.removeClass(this.saveButton, "ui-btn-wait");
            BX.UI.Dialogs.MessageBox.show({
                message: BX.message("TEXT_ERROR"),
                buttons: BX.UI.Dialogs.MessageBoxButtons.OK,
                modal: true,
                onOk: function(messageBox) {
                    messageBox.close();
                },
            });
        }
	},

	checkFields:function () {
		if(!this.nameField.value && !BX.hasClass(this.getWrapperNameField, 'ui-ctl-warning')){
			BX.addClass(this.getWrapperNameField, 'ui-ctl-warning');
			this.sendForm = false;
		}else if(this.nameField.value){
			BX.removeClass(this.getWrapperNameField, 'ui-ctl-warning');
			this.sendForm = true;
		}
		if(!this.codeField.value && !BX.hasClass(this.getWrapperCodeField, 'ui-ctl-warning')){
			BX.addClass(this.getWrapperCodeField, 'ui-ctl-warning');
			this.sendForm = false;
		}else if(this.codeField.value){
			BX.removeClass(this.getWrapperCodeField, 'ui-ctl-warning');
			this.sendForm = true;
		}

        if (!this.sendForm) {
            this.saveButton.setAttribute("disabled", "disabled");
        } else {
            this.saveButton.removeAttribute("disabled");
        }
	},

	setLinked: function(event) {
		let getLinkedIcons = this.containerId.querySelectorAll('.ui-ctl-icon-link');

		getLinkedIcons.forEach((node) => {
			if (!BX.hasClass(node, 'active')) {
				BX.addClass(node, 'active');
				this.activeLinked = true;
			} else {
				BX.removeClass(node, 'active');
				this.activeLinked = false;
			}
		});

		if(this.getWrapperCodeField) {
			if (this.activeLinked) {
				if (!BX.hasClass(this.getWrapperCodeField, 'ui-ctl-disabled')) {
					BX.addClass(this.getWrapperCodeField, 'ui-ctl-disabled');
					this.getWrapperCodeField.firstElementChild.setAttribute("disabled", "disabled");
				}
				this.transliterate(this.nameField.value, this.codeField);
			} else {
				BX.removeClass(this.getWrapperCodeField, 'ui-ctl-disabled');
                this.getWrapperCodeField.firstElementChild.removeAttribute("disabled");
			}
		}
	},

	transliterate: function (from, to) {
		var _this = this;
		if (from && to) {
			BX.translit(from, {
				'max_len': '100',
				'change_case': 'L',
				'replace_space': '-',
				'replace_other': '-',
				'delete_repeat_replace': 'true',
				'use_google': 'true',
				'callback': function (result) {
					to.value = result;
					if(_this.codeFieldOldValue != to.value){
						_this.changeFlafCodeField = true;
						_this.showDanger();
					}
					_this.checkFields();
				}
			});
		} else {
            to.value = "";
        }
	},

	showDanger: function () {
		if(this.changeFlafCodeField) {
			if (!BX.hasClass(this.danger, 'active')) {
				BX.addClass(this.danger, 'active');
			}
		}else{
			BX.removeClass(this.danger, 'active');
		}
	}
}
