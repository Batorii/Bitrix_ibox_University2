BX.namespace('BX.Ithive.Course.Lesson.Link.Selector');

BX.Ithive.Course.Lesson.Link.Selector = {

    init: function (params)
    {
        this.lessonSelector = BX('lessons-selector');
        this.lessonData = BX('lessons-data');
        this.footer = BX('ui-selector-footer');
        this.overlayElement = '';
        this.overlayShown = false;
        _this = this;

        if(this.lessonSelector && this.lessonData){
            BX.bind(this.lessonSelector, 'click', function (event){
                if(BX.hasClass(_this.lessonSelector, 'landing-selector-active')){
                    _this.hideSelector();
                }else{
                    _this.showSelector();
                }
            });
            BX.addCustomEvent('BX.Controll.Learning:updateRelationLesson', function (response) {
                _this.hideSelector();
            });
        }

    },
    showSelector: function ()
    {
        if (this.overlayShown === false) {
            BX.addClass(this.lessonData, 'ui-selector-tab-content-active');
            BX.addClass(this.footer, 'ui-selector-footer--show');
            this.showOverlay();
            BX.addClass(this.lessonSelector, 'landing-selector-active');
        }
    },

    hideSelector: function()
    {
        if (this.overlayShown === true)
        {
            BX.removeClass(this.footer, 'ui-selector-footer--show');
            BX.removeClass(this.lessonData, 'ui-selector-tab-content-active');
            BX.addClass(this.overlayElement, 'landing-selector-overlay-hiding');

            setTimeout(() => {
                BX.removeClass(this.overlayElement, 'landing-selector-overlay-hiding');
                BX.remove(this.overlayElement);
            }, 100);

            this.overlayShown = false;
            BX.removeClass(this.lessonSelector, 'landing-selector-active');
        }

    },

    showOverlay: function()
    {
        if (!this.overlayElement)
        {
            this.overlayElement = BX.create('div', {
                props: {className: 'landing-selector-overlay'}
            });
        }

        if (this.overlayShown !== true)
        {
            document.querySelector('.landing-ui-panel.landing-ui-panel-top').appendChild(this.overlayElement);
            BX.bind(document.querySelector('.landing-selector-overlay'), 'click', function(e) {
                _this.hideSelector();
            });
            this.overlayShown = true
        }
    }
}
