<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
GLOBAL $USER;
CJSCore::init("sidepanel");

$this->setFrameMode(true);

//Здесь будет компонент списка ИПРов
?>
<a href="/company/personal/user/<?=$USER->GetID();?>/ipr/edit/0/"><?= \Bitrix\Main\Localization\Loc::getMessage('CREATE_IPR') ?></a>

<script>
BX.SidePanel.Instance.bindAnchors({
   rules:
   [
        {
            condition: [
                "/company/personal/user/(\\d+)/ipr/edit/(\\d+)/",
            ],
            loader: "tasks:view-loader",

        },
	]
});
</script>