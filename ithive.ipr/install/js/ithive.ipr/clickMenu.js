BX.ready(function () {
    document.querySelectorAll('.main-buttons-item.--has-menu').forEach(function (item) {
        item.addEventListener('click', function () {
            const name = item.textContent.trim().toLowerCase();
            let link = '';
            switch (name) {
                case BX.message('ONLINE_COURSES'):
                    link = '/university/learning/';
                    break;
                case BX.message('LIBRARY'):
                    link = '/library/';
                    break;
                default:
                    break;
            }
            if (link) {
                window.location.href = link;
            }
        });
    })
});