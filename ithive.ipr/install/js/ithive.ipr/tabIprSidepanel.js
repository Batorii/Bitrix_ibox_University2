class TabIprSidepanel {

    constructor() {
        let currentPage = document.location.href;
        let pageProfile = /\/company\/personal\/user\/(\d+)\//;
        let userId = 0;
        window.tabMenu = '';
        if (pageProfile.test(currentPage)) {

            let resURL = pageProfile.exec(currentPage);
            userId = resURL[1];

            if (userId > 0) {
                this.checkIncludeTab(userId)
            }
        }
    }

    checkIncludeTab(userId){
        let canIncludeTab = false

        BX.ajax({
            url: '/bitrix/tools/ithive.ipr/personal_show_tab_ku.php',
            data: {'user_id': userId},
            method: 'POST',
            dataType: 'json',
            async: false,
            onsuccess:  (data) => {
                if (data.canDisplay){
                    this.insertButton(userId, data.html)
                }
            },
        });

        return canIncludeTab
    }

    insertButton(userId, html) {
        let tabMenu = document.querySelector('#socialnetwork_profile_menu_user_' + userId)
        let menuMoreButton = BX('socialnetwork_profile_menu_user_' + userId + '_more_button')
        if (tabMenu) {
            window.tabMenu = tabMenu;
            BX.onCustomEvent(window, 'ITHive.IPR.Menu:ku_item_add', [tabMenu]);
            window.tabMenu.insertAdjacentHTML(
                'beforeend',
                html
            )
        }

        if (BX('socialnetwork_profile_menu_user_' + userId + '_ku')?.offsetTop > 0){
            if (menuMoreButton){
                menuMoreButton.style.display = ''
            }
        }
    }
}

BX.ready(function () {
    new TabIprSidepanel()
});