BX(function() {
    "use strict";

    //get option
    BX.IPRCompetentiesEdit = function (params) {

        this.container = BX(params.container);
        this.assessingBtn = BX(params.assessingBtn) || '';
        this.userId = params.userId
        this.formNode = BX(params.formNode) || '';
        this.componentName = params.componentName;
        this.signedParameters = params.signedParameters;
        if (this.container && this.formNode)
            this.init();
    };

    //init
    BX.IPRCompetentiesEdit.prototype = {
        init: function () {

            BX.UI.Hint.init(this.container);

            var $this = this;

            if(this.assessingBtn)
                BX.bind(this.assessingBtn, 'click', BX.delegate(function(event){
                    event.preventDefault();
                    $this.bindForm();
                }));

            this.bindCompitentions();
        },
        bindForm: function(){
            var getFormData = this.getAllFormData();
            let $this = this
            BX.ajax.runComponentAction(
                this.componentName,
                'saveCompetenties',
                {
                    mode: 'class',
                    signedParameters: this.signedParameters,
                    data:  {DATA:getFormData},
                }
            ).then(function () {
                BX.SidePanel.Instance.getOpenSliders().forEach((slider)=>{
                    if(slider.getUrl()==='/company/personal/user/'+$this.userId+'/')
                        slider.reload()
                })
                BX.SidePanel.Instance.close();
            }.bind(this))
                .catch(function (response) {
                    let errorText = ''
                    response.errors.forEach(function(error){
                        errorText +=error.message
                    });
                    alert(errorText);
                }.bind(this));

        },
        getAllFormData: function()
        {
            var form = BX(this.formNode),
                prepared = BX.ajax.prepareForm(form),
                i;

            for (i in prepared.data)
            {
                if (prepared.data.hasOwnProperty(i) && i == '')
                {
                    delete prepared.data[i];
                }
            }

            return !!prepared && prepared.data ? prepared.data : {};
        },
        bindCompitentions: function () {
            var nodeLi = this.container.querySelectorAll('.competenties-section'),
                i;

            for (i in nodeLi)
            {
                if (nodeLi.hasOwnProperty(i))
                {
                    var ulNode = nodeLi[i].nextSibling.nextSibling;
                    if(ulNode) {

                        BX.addClass(nodeLi[i].parentNode, 'subsection');

                        if(nodeLi[i].parentNode.querySelector('.ipr-col.opener'))
                            BX.addClass(nodeLi[i].parentNode,'active');

                        BX.bind(nodeLi[i], 'click', BX.proxy(this.showByClick, this));
                    }
                }
            }
        },
        showByClick: function (event) {

            var target = event.target || event.srcElement,
                parentNode =  target.parentNode,
                nodeNext = target.nextSibling.nextSibling,
                getActive = parentNode.querySelector('active');

            if(BX.hasClass(parentNode,'subsection')){

                new BX.easing({
                    duration: 500,
                    start: {opacity: 0},
                    finish: {opacity: 100},
                    transition: BX.easing.transitions.linear,
                    step: function(state){
                        nodeNext.style.opacity = state.opacity / 100;
                    },
                    complete: function(){
                        nodeNext.removeAttribute('style');
                    }
                }).animate();

                if(getActive)
                    BX.removeClass(getActive,'active');

                if(BX.hasClass(parentNode,'active')) {
                    BX.removeClass(parentNode, 'active');
                }
                else {
                    BX.addClass(parentNode, 'active');
                }
            }
        }
    }
});