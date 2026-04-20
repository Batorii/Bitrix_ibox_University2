BX.namespace("BX.IPR.CompetenciesList");

(function () {

    BX.IPR.CompetenciesList = {
        getUserCompetencies: function (userId) {
            let userCompetenciesBlock = BX('my-competencies');

            if (userId > 0) {
                BX.ajax({
                    url: "/bitrix/tools/ithive.ipr/include_user_competenties.php",
                    data: {
                        user_id: userId,
                    },
                    method: 'POST',
                    dataType: 'html',
                    onsuccess: function (html) {
                        //replace phrases
                        let changeHtml = html.replace(BX.message('T_IBLOCK_COMPETENTIES_LIST_REPLACE_TEXT1'), BX.message('T_IBLOCK_COMPETENTIES_LIST_REPLACE_TEXT2'));
                        changeHtml = changeHtml.replace(BX.message('T_IBLOCK_COMPETENTIES_LIST_REPLACE_TEXT3'), BX.message('T_IBLOCK_COMPETENTIES_LIST_REPLACE_TEXT4'));

                        userCompetenciesBlock.innerHTML += changeHtml;
                    }
                });
            }
        },
        init: function (iblockId, allowControl, allowEdit) {

            BX.ready(function () {

                BX.bindDelegate(
                    document, 'click', {tagID: 'body'},
                    function () {
                        if (BX.hasClass(this, 'competence-menu')) {
                            let currentActions = this.querySelector('.competence-actions');
                            if (currentActions !== null && currentActions !== undefined) {
                                BX.toggleClass(currentActions, 'active');
                                this.closest('.competencies-block').querySelectorAll('.competence-actions').forEach(function(item) {
                                    if (item !== currentActions) {
                                        BX.removeClass(item, 'active');
                                    }
                                });
                            }
                        } else {
                            document.querySelectorAll('.competence-actions').forEach(function(item) {
                                BX.removeClass(item, 'active')
                            });
                        }
                    });

                BX.bindDelegate(
                    document.body, 'click', {className: 'competencies-section-header'},
                    function () {
                        BX.toggleClass(this, 'opened');
                        this.closest('.competencies-section').childNodes.forEach(function (item) {
                            if (BX.hasClass(item, 'subsection')) {
                                $(item).slideToggle('fast');
                            }
                        });
                    });

                BX.bindDelegate(
                    document.body, 'click', {className: 'btn-competencies-control'},
                    function () {

                        let menu = [];



                        if(allowControl){
                            menu.push({
                                text: BX.message('T_IBLOCK_COMPETENTIES_LIST_COMPETENCIES_CONTROL'),
                                href: '/bitrix/admin/iblock_list_admin.php?IBLOCK_ID=' + iblockId + '&type=ku&lang=ru&SECTION_ID=0&apply_filter=Y'
                            });
                        }
                        if(allowEdit){
                            menu.push({
                                text: BX.message('T_IBLOCK_COMPETENTIES_LIST_COMPETENCIES_ADD'),
                                //href: BX.ithive_competence_edit_url,
                                onclick: function ()
                                {
                                    BX.SidePanel.Instance.open('/university/competenties/edit/0/');
                                    BX.PopupWindowManager._popups[0].close();
                                }.bind(this)
                            });
                        }

                        let params = {
                            offsetLeft: 20,
                            closeByEsc: true,
                            angle: {
                                position: 'bottom'
                            }
                        }

                        let popupMenu = new BX.PopupMenuWindow(
                            "competencies-control",
                            this,
                            menu,
                            params
                        );
                        popupMenu.popupWindow.show();
                    });

                BX.bindDelegate(
                    document.body, 'click', {className: 'competenties-group-name'},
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
        }
    };

})();
