<?php

use Bitrix\Main\Config\Option;
use Bitrix\Main\Web\Json;

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

if (!function_exists('render_label')) {
    function render_label($text, $for = '', $class = '')
    {
        if (!$text) {
            return;
        }
        ?>
        <label
            <?=$for ? 'for="' . $for . '"' : ''?>
            class="<?=$class ? : 'main-ui-label'?>"
        ><?=$text?></label>
        <?php
    }
}
if (!function_exists('render_input')) {
    function render_input($name, $placeholder, $value = '', $disabled = false)
    {
        $id = $name . rand(1, 1000000);
        ?>
        <div class="main-ui-item-row main-ui-input-container">
            <?php render_label($placeholder, $id); ?>
            <input
                id="<?=$id?>"
                type="text"
                class="main-ui-custom-input"
                name="<?=$name?>"
                value="<?=$value // htmlspecialchars? ?>"
                <?=$disabled ? 'disabled="disabled"' : ''?>
            >
        </div>
        <?php
    }
}
if (!function_exists('render_text')) {
    function render_text($name, $placeholder, $value = '')
    {
        $id = $name . rand(1, 1000000);
        ?>
        <div class="main-ui-item-row main-ui-text-container">
            <?php render_label($placeholder, $id); ?>
            <textarea
                id="<?=$id?>"
                class="main-ui-custom-textarea"
                name="<?=$name?>"
            ><?=$value // htmlspecialchars? ?></textarea>
        </div>
        <?php
    }
}
if (!function_exists('render_hint')) {
    function render_hint($text)
    {
        if (!$text) {
            return;
        }
        ?><span data-hint="<?=htmlspecialcharsbx($text)?>"></span><?php
    }
}
if (!function_exists('render_user_entity_selector')) {
    /**
     * Specified parameters are available:
     *
     *      ['ID']
     *      ['DATA']
     *      ['PLACEHOLDER']
     *      ['HINT']
     *
     * @param array $params
     * @return void
     */
    function render_user_entity_selector($params)
    {
        $items = array_map(function ($item) {
            return [
                'id' => $item['id'],
                'entityId' => 'user',
                'title' => [
                    'text' => $item['name'],
                ],
                'avatar' => $item['icon'],
            ];
        }, $params['DATA'] ?: []);

        $items = Json::encode($items);
        ?>
        <div class="main-ui-item-row main-ui-text-container">
            <label for="<?=$params['ID']?>" class="main-ui-label">
                <?=$params['PLACEHOLDER']?>
                <?php render_hint($params['HINT']); ?>
            </label>
            <div id="<?=$params['ID']?>"></div>
        </div>
        <script>
            var tagSelector = new BX.UI.EntitySelector.TagSelector({
                dialogOptions: {
                    context: 'ithive-user-selector',
                    entities: [
                        {
                            id: 'user',
                        },
                    ],
                },
                multiple: false,
                items: <?=$items?>,
            });
            tagSelector.renderTo(document.getElementById('<?=$params['ID']?>'));

            window.tagSelector_<?=$params['ID']?> = tagSelector;
        </script>
        <?php
    }
}