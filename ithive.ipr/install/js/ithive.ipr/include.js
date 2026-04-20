function getContent() {

    let currentPage = document.location.href;
    let pageProfile = /\/company\/personal\/user\/(\d+)\//;
    let userId = 0;

    if (pageProfile.test(currentPage)) {

        resURL = pageProfile.exec(currentPage);
        userId = resURL[1];

        if (userId > 0) {

            BX.ajax({
                url: '/bitrix/tools/ithive.ipr/include_component_ithive_ipr.php',
                data: {'user_id': userId},
                method: 'POST',
                dataType: 'html',

                onsuccess: function (html) {
                    const programCardsBlock = document.createElement("div")
                    programCardsBlock.classList.add('intranet-user-profile-container', 'intranet-user-profile-container-empty')
                    programCardsBlock.setAttribute("id", "user-developments-programs-cards")
                    programCardsBlock.innerHTML = html

                    let commonUserDataNode = BX('intranet-user-profile_container');
                    if (commonUserDataNode) {
                        commonUserDataNode.after(programCardsBlock)
                    }

                    BX.ajax.loadScriptAjax("/bitrix/components/ithive/personal.cabinet.program.info/templates/.default/script.js")
                    BX.ajax.load({
                        url: '/bitrix/components/ithive/personal.cabinet.program.info/templates/.default/style.css',
                        type: 'css'
                    })
                    BX.ajax.load({
                        url: '/bitrix/components/ithive/personal.cabinet.program.info.competencies/templates/.default/style.css',
                        type: 'css'
                    })
                }
            });

            BX.ajax({
                url: '/bitrix/tools/ithive.ipr/include_left_block_user_competencies.php',
                data: {'user_id': userId},
                method: 'POST',
                dataType: 'html',
                onsuccess: function (html) {
                    BX.ajax.loadScriptAjax("/bitrix/components/ithive/personal.cabinet.competencies/templates/left_block/script.js")
                    BX.ajax.load({
                        url: '/bitrix/components/ithive/personal.cabinet.competencies/templates/left_block/style.css',
                        type: 'css'
                    })
                    $('#intranet-user-profile-wrap').find('.intranet-user-profile-column-block:last').after(html);
                }
            });
        }
    }
}

BX.ready(function () {
    window.tabMenu = '';
    getContent();

    BX.bindDelegate(
        document.body,
        'click',
        {
            class: 'competenties-group-name',
        },
        function (e) {

            var target = e.target || e.srcElement;

            let nodeIcon = BX.findChild(this, {"class": "right-icon-for-competenties"}, true);

            if (!BX.hasClass(nodeIcon, 'opener')) {
                BX.addClass(nodeIcon, 'opener');
            } else {
                BX.removeClass(nodeIcon, 'opener');
            }

            var nodeCompetentiesGroup = BX.findParent(nodeIcon, {className: 'competenties-group-name'});
            var getGroupID = nodeCompetentiesGroup.getAttribute('id');
            var node = BX.findParent(nodeIcon, {className: 'wrap-ipr'});

            if (node) {
                var getItems = node.querySelectorAll('a[data-section-id=' + getGroupID + ']');

                if (getItems.length > 0) {
                    for (var l = 0; l < getItems.length; l++) {
                        if (BX.hasClass(getItems[l], 'hide')) {
                            BX.removeClass(getItems[l], 'hide');
                        } else {
                            BX.addClass(getItems[l], 'hide');
                        }
                    }
                }
            }
        });
});