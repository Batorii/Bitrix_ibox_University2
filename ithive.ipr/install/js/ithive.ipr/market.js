class checkRegisterModule {
    constructor() {
        let registerBtn = document.getElementById("id_register_btn");
        if (registerBtn) {
            BX.bind(registerBtn, 'click', function () {
                setTimeout(function (){
                    BX.ajax.runAction(
                        'ithive:ipr.general.activateMarketCupounHandler',
                        {},
                    ).then(function (response) {})
                }, 3000);
            });
        }
    }
}

BX.ready(function () {
    new checkRegisterModule()
});