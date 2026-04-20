<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Engine\CurrentUser;
use IPR\Helpers\User;
use IPR\Helpers\Url;

$userId = CurrentUser::get()->getId();
$isEdit = User::canEditEventsElements($userId) ? 1 : "null";
$offerUrl = str_replace("#ID#", 0, Url::eventsOffersEdit());
$addUrl = str_replace("#ID#", 0, Url::eventsEdit());
?>
<div class="ui-toolbar-right-buttons" id="ithive-event-toolbar"></div>
<script>
    let ithiveEvToolbar = document.getElementById("ithive-event-toolbar"),
        button = new BX.UI.Button({
            text: "<?= Loc::getMessage("OFFER_EVENT_TITLE") ?>",
            color: BX.UI.Button.Color.PRIMARY,
            onclick: function(event, item) {
                BX.SidePanel.Instance.open("<?= $offerUrl ?>", {cacheable: false, width: 1570});
            }
        });

        button.renderTo(ithiveEvToolbar);

        if (<?= $isEdit ?>) {
            let settings = new BX.UI.Button({
                color: BX.UI.Button.Color.LIGHT_BORDER,
                icon: BX.UI.Button.Icon.SETTING,
                dropdown: false,
                className: "ui-btn-themes ithive-custom-setting",
                menu: {
                    items: [
                        {
                            text: '<?= Loc::getMessage("NS_ADD_EVENT") ?>',
                            onclick: function(event, item) {
                                BX.SidePanel.Instance.open("<?= $addUrl ?>", {cacheable: false, width: 1570});
                            }
                        }
                    ],
                    autoHide: true,
                    closeByEsc: true,
                    offsetTop: 5,
                    offsetLeft: 0,
                    className: "ithive-custom-popupmenu",
                    events: {
                        onPopupShow: function() {
                            let btn = document.querySelector(".ithive-custom-setting"),
                                id = this.getId();

                            if (btn && id) {
                                let left = btn.getBoundingClientRect().right - document.getElementById(`${id}`).offsetWidth;
                                setTimeout(() => {
                                    document.getElementById(`${id}`).style.left = left + "px";
                                }, 10);
                            }
                        }
                    }
                },
            });

            settings.renderTo(ithiveEvToolbar);
        }
</script>
