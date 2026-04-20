<?php if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();
use Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;
use Bitrix\UI\Toolbar\Facade\Toolbar;
use Bitrix\UI\Buttons\Color;
use Bitrix\UI\Buttons\Button;
Loc::loadMessages(__FILE__);
CJSCore::init("sidepanel");
CJSCore::Init(array("jquery"));
define("SITE_TEMPLATE_ID", "");
$isBitrix24Template = (SITE_TEMPLATE_ID === "bitrix24");
if ($isBitrix24Template) {
    $buttonPositionDevelopmentWays = new Button([
        'color' => Color::PRIMARY,
        'text' => Loc::getMessage('IPR_LIST_SELECT')
    ]);
    $buttonPositionDevelopmentWays->addAttribute('id', 'ipr-positions-selector');
    $toolbar = Toolbar::addButton($buttonPositionDevelopmentWays);
}
global $USER;
$userID = $USER->GetID();
?>
<script>
    var ajaxURL = '<?=$this->GetFolder();?>/ajax.php';
    var allCompetites = <?=CUtil::PhpToJSObject($arResult["USER_PROSPECT_POSITIONS"], true);?>;

    var menu = [];

    function openPosition(id) {

    }

    BX.ready(function() {
        let sliderWidth = 0;
        <?php foreach ($arResult["USER_PROSPECT_POSITIONS"] as $key => $arPosition): ?>
        <?php if(intval($key) > 1):?>
        sliderWidth = 600;
        <?php else:?>
        sliderWidth = 1600;
        <?php endif;?>
        menu.push({
            text: "<?=$arPosition['NAME'];?>",
            title: "<?=$arPosition['NAME'];?>",
            data: {
                sliderWidth: sliderWidth
            },
            onclick: function (event, item) {
                item.menuWindow.close();
                BX.SidePanel.Instance.open(
                    '<?=$this->GetFolder();?>/ajax.php?position=<?=$arPosition['ID'];?>&ajax=y',
                    {
                        width: item.data.sliderWidth,
                        allowChangeHistory: false
                    }
                );
            }
        });
        <?php endforeach;?>
        var params = {
            offsetLeft: 20,
            closeByEsc: true,
            angle: {
                position: 'bottom'
            },
            events: {
                onPopupClose: function () {

                }
            }
        }
        var popupMenu = new BX.PopupMenuWindow(
            "positionsMenu",
            BX("ipr-positions-selector"),
            menu,
            params
        );

        $("#ipr-positions-selector").on("click", function () {
            popupMenu.popupWindow.show();
        });
    });
</script>