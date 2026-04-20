BX.namespace('BX.IPR');
BX.IPR = {
    chooseDate: function (date) {
        const timestamp = +new Date(date);
        const day = date.getDay().toString();
        let dateDay = date.getDate().toString().length > 1 ? date.getDate() : '0' + date.getDate();
        let month = date.getMonth() + 1;
        month = month.toString().length > 1 ? month : '0' + month;
        let message = '';
        if (timestamp < newDateTimestamp) {
            message = BX.message('DEADLINE_DATE_EARLY_ERROR') + newDate;
        }
        if (weekends.indexOf(day) != -1 || holidays.indexOf(`${dateDay}.${month}`) != -1) {
            message = BX.message('DEADLINE_DATE_ERROR');
        }
        if (timestamp < newDateTimestamp || weekends.indexOf(day) != -1 || holidays.indexOf(`${dateDay}.${month}`) != -1) {
            var popup = new BX.PopupWindow("add_ipr-confirm", null, {
                content: '<div id="mainshadow"></div>' + message,
                closeIcon: {right: "20px", top: "10px"},
                width: 320,
                zIndex: 0,
                titleBar: {
                    content: BX.create("span", {
                        html: '',
                        'props': {'className': 'access-title-bar'}
                    })
                },
                offsetLeft: 0,
                offsetTop: 0,
                draggable: {restrict: false},
                overlay: {backgroundColor: 'black', opacity: '80'},  /* затемнение фона */
                buttons: [
                    new BX.PopupWindowButton({
                        text: BX.message('CLOSE'),
                        className: "webform-button-link-cancel",
                        events: {
                            click: function () {
                                this.popupWindow.close(); // закрытие окна
                            }
                        }
                    })
                ]
            });

            popup.show();
            return false;
        }
        return true;
    },
    afterChooseDate: function (elem, date) {
        let day = date.getDate().toString().length > 1 ? date.getDate() : '0' + date.getDate();
        let month = date.getMonth() + 1;
        month = month.toString().length > 1 ? month : '0' + month;
        let year = date.getFullYear();
        const endDate = `${day}.${month}.${year}`;
        elem.querySelector('span').textContent = endDate;
    }
}