BX.namespace('Ithive.IPR.Learning.Chapter.Detail');

BX.Ithive.IPR.Learning.Chapter.Detail = {

    init: function (options) {
        this.chapterName = options.chapterName;
        this.courseName = options.courseName;
        if (BX.browser.IsMobile()) {
            this.changeMobileHeader();
        }
        this.upPageNavigationContainer();
    },

    upPageNavigationContainer: function () {
        let attemptCount = 0;
        let attemptLimit = 100;
        let interval = setInterval(function(){
            let realPageNavigationContainer = document.getElementById('ithive_mobile_navigation_container');
            attemptCount = attemptCount + 1;
            if (attemptLimit < attemptCount) {
                clearInterval(interval);
            } else {
                if (realPageNavigationContainer) {
                    realPageNavigationContainer.classList.add('above');
                    clearInterval(interval);
                } else {
                    attemptCount = attemptCount + 1;
                    console.log(attemptCount);
                }
            }
        }, 10);
    },

    changeMobileHeader: function () {
        BXMobileApp.UI.Page.TopBar.title.setText(this.chapterName);
        BXMobileApp.UI.Page.TopBar.title.setDetailText(this.courseName);
        BXMobileApp.UI.Page.TopBar.title.show();
    }

}