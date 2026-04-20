<?php

use Bitrix\Main\UI\FileInput;
use Bitrix\Main\Web\Json;
use \Bitrix\Main\Localization\Loc;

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
            <?= $for ? 'for="' . $for . '"' : '' ?>
                class="<?= $class ?: 'main-ui-label' ?>"
        ><?= $text ?></label>
        <?php
    }
}
if (!function_exists('render_hint')) {
    function render_hint($text)
    {
        if (!$text) {
            return;
        }
        ?><span data-hint="<?= htmlspecialcharsbx($text) ?>"></span><?php
    }
}
if (!function_exists('render_hidden')) {
    function render_hidden($name, $value)
    {
        ?>
        <input
                type="hidden"
                name="<?= $name ?>"
                value="<?= $value ?>"
        >
        <?php
    }
}
if (!function_exists('render_checkbox')) {
    function render_checkbox($name, $placeholder, $isChecked = false, $hintText = '')
    {
        $id = $name . rand(1, 1000000);

        ?>
        <div class="field">
            <div class="main-ui-item-row main-ui-checkbox-container">
                <input
                        id="<?= $id ?>"
                        type="checkbox"
                        class="main-ui-custom-checkbox"
                        name="<?= $name ?>"
                        value="Y"
                    <?= $isChecked ? 'checked' : '' ?>
                        style="display: none"
                >
                <div class="label-title">
                    <?php
                    render_label($placeholder, $id, 'main-ui-checkbox');
                    if ($hintText) {
                        render_hint($hintText);
                    }
                    ?>
                </div>
            </div>
        </div>
        <?php
    }
}
if (!function_exists('render_input')) {
    function render_input($name, $placeholder, $hintText = '', $value = '', $disabled = false, $type = 'text')
    {
        $id = $name . rand(1, 1000000);
        ?>
        <div class="field">
            <div class="label-title"><?php render_label($placeholder, $id);
                if ($hintText) {
                    render_hint($hintText);
                }
                ?></div>
            <div class="ui-ctl ui-ctl-textbox" style="width: 100%; display: block;">
                <input
                        id="<?= $id ?>"
                        type="<?=$type?>"
                        class="ui-ctl-element"
                        name="<?= $name ?>"
                        value="<?= $value // htmlspecialchars?    ?>"
                    <?= $disabled ? 'disabled="disabled"' : '' ?>
                >
            </div>
        </div>
        <?php
    }
}
if (!function_exists('render_text')) {
    function render_text($name, $placeholder, $hintText, $value = '', $showNotice = false)
    {
        $id = $name . rand(1, 1000000);
        ?>
        <div class="field">
            <div class="main-ui-item-row main-ui-text-container">
                <div class="label-title"><?php render_label($placeholder, $id);
                    render_hint($hintText); ?></div>
                <div class="ui-ctl ui-ctl-textarea" style="width: 100%; display: block;">
                    <textarea
                            id="<?= $id ?>"
                            class="ui-ctl-element"
                            name="<?= $name ?>"
                    ><?= $value // htmlspecialchars?    ?></textarea>
                </div>
            </div>
            <?if($showNotice){?>
                <div class="ipr_alert" style="border-color: #FF3434">
                    <div class="ipr_alert_icon">
                        <svg width="23" height="23" viewBox="0 0 23 23" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M11.5 20.5C13.8869 20.5 16.1761 19.5518 17.864 17.864C19.5518 16.1761 20.5 13.8869 20.5 11.5C20.5 9.11305 19.5518 6.82387 17.864 5.13604C16.1761 3.44821 13.8869 2.5 11.5 2.5C9.11305 2.5 6.82387 3.44821 5.13604 5.13604C3.44821 6.82387 2.5 9.11305 2.5 11.5C2.5 13.8869 3.44821 16.1761 5.13604 17.864C6.82387 19.5518 9.11305 20.5 11.5 20.5ZM11.5 22.75C5.28663 22.75 0.25 17.7134 0.25 11.5C0.25 5.28663 5.28663 0.25 11.5 0.25C17.7134 0.25 22.75 5.28663 22.75 11.5C22.75 17.7134 17.7134 22.75 11.5 22.75ZM10.375 16H12.625V18.25H10.375V16ZM10.375 4.75H12.625V13.75H10.375V4.75Z" fill="#FF3434"></path>
                        </svg>
                    </div>
                    <div class="ipr_alert_content">
                        <span class="ipr_alert_content_description"><?=Loc::getMessage("ERROR_HTML_DITOR")?></span>
                    </div>
                </div>
            <?}?>
        </div>
        <?php
    }
}
if (!function_exists('render_entity')) {
    /**
     * Specified params are available
     *
     *      ['placeholder']
     *      ['jsGlobalName']
     *      ['selectorOptions']
     *          ['multiple']
     *          ['dialogOptions']
     *              ['showAddButton']
     *              ['showTextBox']
     *              ['recentTabOptions']
     *                  ['visible']
     *              ['context']
     *              ['entities']
     *                  []['id']
     *                  []['dynamicLoad']
     *                  []['searchable']
     *                  []['dynamicSearch']
     *      ['fieldId']
     *      ['selectedItems']
     *          []['ID']
     *          []['NAME']
     *      ['addParams']
     *          ['enable']
     *          ['addButtonPlaceholder']
     *          ['name']
     *          ['inputPlaceholder']
     *
     *
     * @param array $params
     * @return void
     */
    function render_entity($params = [])
    {
        $hintText = $params['hintText'];
        $placeholder = $params['placeholder'];
        $jsGlobalName = $params['jsGlobalName'];
        $selectorOptions = Json::encode($params['selectorOptions']);
        $fieldId = $params['fieldId'];
        $selectedItems = Json::encode($params['selectedItems']);
        $allItems = Json::encode($params['allItems']);
        $addParams = $params['addParams'];
        $id = $fieldId . rand(1, 1000000);

        $jsParams = Json::encode([
            'id' => $id,
            'name' => $addParams['name'],
            'placeholder' => $addParams['inputPlaceholder'],
        ]);
        ?>
        <div class="field">
            <div class="label-title">  <?php render_label($placeholder); ?>
                <?php render_hint($hintText); ?>
            </div>
            <div class="main-ui-item-row main-ui-entity-container">
                <div class="main-ui-entity-wrapper">
                    <div id="<?= $id ?>" class="main-ui-entity-item"></div>
                    <?php if ($addParams['enable']) : ?>
                        <div class="main-ui-link-container">
                        <span
                                class="main-ui-link"
                                data-id="<?= $id ?>"
                        ><?= $addParams['addButtonPlaceholder'] ?></span>
                        </div>
                    <?php endif; ?>
                </div>

                <?php if ($addParams['enable']) : ?>
                    <div class="main-ui-new-items-container" data-id="<?= $id ?>"></div>

                    <script>window.mytest = new window.JNewItems(<?=$jsParams?>)</script>
                <?php endif; ?>

                <script>
                    var selector = new BX.UI.EntitySelector.TagSelector(<?=$selectorOptions?>),
                        i, s;
                    selector.fieldId = '<?=$fieldId?>';
                    selector.renderTo(BX('<?=$id?>'));
                    for (s in <?=$selectedItems?>)
                    {
                        for (i in <?=$allItems?>)
                        {
                            if( <?=$selectedItems?>[s] == i) {
                                selector.addTag({
                                    id: parseInt(i),
                                    entityId: 'row',
                                    entityType: 'default',
                                    title: <?=$allItems?>[i],
                                });
                            }
                        }
                    }
                    window.<?=$jsGlobalName?> = selector;
                </script>
            </div>
        </div>
        <?php
    }
}
if (!function_exists('render_files')) {
    /**
     * Specified parameters are available
     *
     *      ['name']
     *      ['isMultiple']
     *      ['hint']
     *      ['placeholder']
     *      ['value']
     *
     * @param array $params
     * @return void
     */
    function render_files($params = [])
    {
        $settings = [
            'id' => $params['name'],
            'name' => $params['isMultiple'] ? "{$params['name']}[n#IND#]" : $params['name'],
            'maxCount' => $params['isMultiple'] ? false : 1,

            'allowUpload' => 'A',
            'upload' => true,
            'medialib' => false,
            'fileDialog' => false,
            'cloud' => false,
            'delete' => true,
            'description' => false,
        ];
        ?>
        <div class="field">
            <div class="main-ui-item-row">
                <div class="label-title"><?php render_label($params['placeholder']); ?></div>
                <div class="main-ui-custom-file-input">
                    <?= FileInput::createInstance($settings)->show($params['value']); ?>
                </div>
                <?php if ($params['hint']) : ?>
                    <div class="main-ui-file-hint">
                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" clip-rule="evenodd"
                                  d="M7.00001 0.818535C5.36058 0.818535 3.7883 1.46979 2.62905 2.62904C1.4698 3.78829 0.818542 5.36057 0.818542 7C0.818542 8.63943 1.4698 10.2117 2.62905 11.371C3.7883 12.5302 5.36058 13.1815 7.00001 13.1815C8.63944 13.1815 10.2117 12.5302 11.371 11.371C12.5302 10.2117 13.1815 8.63943 13.1815 7C13.1815 5.36057 12.5302 3.78829 11.371 2.62904C10.2117 1.46979 8.63944 0.818535 7.00001 0.818535ZM1.70521 7C1.70521 5.59573 2.26305 4.24898 3.25602 3.25601C4.24899 2.26304 5.59574 1.7052 7.00001 1.7052C8.40428 1.7052 9.75103 2.26304 10.744 3.25601C11.737 4.24898 12.2948 5.59573 12.2948 7C12.2948 8.40427 11.737 9.75102 10.744 10.744C9.75103 11.737 8.40428 12.2948 7.00001 12.2948C5.59574 12.2948 4.24899 11.737 3.25602 10.744C2.26305 9.75102 1.70521 8.40427 1.70521 7ZM7.70001 4.2C7.70001 4.38565 7.62626 4.5637 7.49498 4.69498C7.36371 4.82625 7.18566 4.9 7.00001 4.9C6.81436 4.9 6.63631 4.82625 6.50503 4.69498C6.37376 4.5637 6.30001 4.38565 6.30001 4.2C6.30001 4.01435 6.37376 3.8363 6.50503 3.70503C6.63631 3.57375 6.81436 3.5 7.00001 3.5C7.18566 3.5 7.36371 3.57375 7.49498 3.70503C7.62626 3.8363 7.70001 4.01435 7.70001 4.2ZM5.60001 5.6H7.00001C7.12378 5.6 7.24248 5.64917 7.32999 5.73668C7.41751 5.8242 7.46668 5.9429 7.46668 6.06667V9.33333H8.40001V10.2667H5.60001V9.33333H6.53334V6.53333H5.60001V5.6Z"
                                  fill="#A5ADB3"/>
                        </svg><?= $params['hint'] ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <?php
    }
}
if (!function_exists('render_select')) {
    function render_select($name, $placeholder, $hintText, $valueName = '', $valueID = '')
    {
        ?>
        <div class="field">
            <div class="label-title">
                <?php render_label($placeholder); ?>
            </div>
            <div style="display: flex;">
                <div style="width:calc(100% - 36px);">
                    <div class="ui-ctl ui-ctl-textbox ui-ctl-w100">
                        <div class="ui-ctl-after ui-ctl-icon-angle"></div>
                        <input type="text" class="ui-ctl-element"
                               oninput="BX.Ithive.Course.Add.processSearch(event)"
                               onfocus="BX.Ithive.Course.Add.processSearch(event)"
                               onblur="BX.Ithive.Course.Add.blurSearch(event)"
                               name="<?= $name ?>_search"
                               value="<?= $valueName ?>"/>
                        <input type="hidden" name="<?= $name ?>"
                               value="<?= $valueID ?>"/>
                    </div>
                    <div data-logic="option_content"></div>
                </div>
                <div>
                    <div class="ui-ctl ui-ctl-icon-clear"
                         style="cursor:pointer;width: 36px;background-repeat: no-repeat;background-position: center;"
                         onclick="BX.Ithive.Course.Add.clearSearch('<?= $name ?>')"></div>
                </div>
            </div>
        </div>
        <?php
    }
}

if (!function_exists('render_select2')) {
    function render_select2($id, $placeholder, $arOptions = [], $value = '')
    {
        ?>
        <div class="field">
            <div class="label-title">
                <?php render_label($placeholder); ?>
            </div>
            <div class="ui-block-field-container">
                <div class="ui-block-field-editor">
                    <div class="ui-ctl ui-ctl-after-icon ui-ctl-dropdown ui-ctl-w100">
                        <div class="ui-ctl-after ui-ctl-icon-angle"></div>
                        <select class="ui-ctl-element" id="<?=$id?>" name="<?=$id?>">
                            <option ><?=Loc::getMessage("FIELD_OPTION_EMPTE_LABEL")?></option>
                            <? foreach ($arOptions as $ID => $name) {
                                ?><option value="<?=$ID?>" <?=(($value == $ID)?"selected":"")?>><?=$name?></option><?
                            }?>
                        </select>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }
}
if (!function_exists('render_html_redactor')) {
    function render_html_redactor($name, $placeholder, $hintText)
    {
        ?>
        <div class="field">
            <div class="label-title"> <?php render_label($placeholder);
                if ($hintText) {
                    render_hint($hintText);
                }
                ?>
            </div>
            <div class="block_input">
                <?
                $Editor = new \CHTMLEditor;
                $Editor->Show(array(
                    'name' => $name,
                    'id' => 'course_post_form',
                    'width' => '780',
                    'height' => '435',
                    'content' => (!empty($arResult['COURSE']['DETAIL_TEXT']) ? $arResult['COURSE']['DETAIL_TEXT'] : ''),
                    'showTaskbars' => false,
                    'bAllowPhp' => false,
                    "limitPhpAccess" => false,
                    "relPath" => ''
                ));
                \CUtil::InitJSCore(array('translit'));
                ?>
            </div>
        </div>
        <?php
    }
}
if (!function_exists('render_bb_redactor')) {
    function render_bb_redactor($params = [])
    {
        global $APPLICATION;
        $id = $params['name'];
        $hintText = $params['hintText'];
        $placeholder = $params['placeholder'];
        ?>
        <div class="field">
            <div class="label-title"> <?php render_label($placeholder);
                if ($hintText) {
                    render_hint($hintText);
                }
                ?>
            </div>
            <div class="block_input">
                <? $APPLICATION->IncludeComponent(
                    'bitrix:main.post.form',
                    '',
                    [
                        "FORM_ID" => 'COURSE_FORM',
                        "SHOW_MORE" => "Y",
                        "PARSER" => array(
                            "Translit", "Bold", "Italic", "Underline", "Strike", "ForeColor",
                            "FontList", "FontSizeList", "RemoveFormat", "Quote",
                            "Code", "CreateLink",
                              "UploadFile",
                            "Table", "Justify", "InsertOrderedList",
                            "InsertUnorderedList",
                            "Source", "MentionUser", "Spoiler", "SmileList", "DeleteLink"),
                        "TEXT" => array(
                            "INPUT_NAME" => $id,
                            "VALUE" => !empty($params['DETAIL_TEXT']) ? $params['DETAIL_TEXT'] : '',
                            "HEIGHT" => "300px"
                        ),
                        "NAME_TEMPLATE" => '#NAME# #LAST_NAME#',
                        "LHE" => array(
                            "id" => 'LHE_course_post_form',
                            "iframeCss" => "
                body { padding-left: 10px !important; }
                body pre {background: #eaeaea!important; color: #000080!important;}",
                            "fontFamily" => "'Helvetica Neue', Helvetica, Arial, sans-serif",
                            "fontSize" => "13px",
                            "bInitByJS" => false,
                            "height" => 150,
                            "lazyLoad" => 'N',
                            "bbCode" => true,
                            "setFocusAfterShow" => false, // when creating task, we should not
                        ),
                        "UPLOAD_FILE" => false,
                        "PIN_EDITOR_PANEL" => "Y",
                    ],
                    false,
                    array()
                ); ?>
            </div>
            <?if($params['showNotice']){?>
                <div class="ipr_alert" style="border-color: #FF3434">
                    <div class="ipr_alert_icon">
                        <svg width="23" height="23" viewBox="0 0 23 23" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M11.5 20.5C13.8869 20.5 16.1761 19.5518 17.864 17.864C19.5518 16.1761 20.5 13.8869 20.5 11.5C20.5 9.11305 19.5518 6.82387 17.864 5.13604C16.1761 3.44821 13.8869 2.5 11.5 2.5C9.11305 2.5 6.82387 3.44821 5.13604 5.13604C3.44821 6.82387 2.5 9.11305 2.5 11.5C2.5 13.8869 3.44821 16.1761 5.13604 17.864C6.82387 19.5518 9.11305 20.5 11.5 20.5ZM11.5 22.75C5.28663 22.75 0.25 17.7134 0.25 11.5C0.25 5.28663 5.28663 0.25 11.5 0.25C17.7134 0.25 22.75 5.28663 22.75 11.5C22.75 17.7134 17.7134 22.75 11.5 22.75ZM10.375 16H12.625V18.25H10.375V16ZM10.375 4.75H12.625V13.75H10.375V4.75Z" fill="#FF3434"></path>
                        </svg>
                    </div>
                    <div class="ipr_alert_content">
                        <span class="ipr_alert_content_description"><?=Loc::getMessage("ERROR_HTML_DITOR")?></span>
                    </div>
                </div>
            <?}?>
        </div>
        <?php
    }
}
if (!function_exists('render_date')) {
	/**
     * Use supported Date Formats for @value
	 * @throws Exception
	 */
	function render_date($name, $placeholder, $hintText = '', $value = '', $disabled = false, $type = 'date')
	{
		define("dateFormat", 'Y-m-d');
		$id = $name . rand(1, 1000000);
        if ($value === ''){
	        $value = date(dateFormat);
        } else {
	        $date = new DateTime($value);
	        $value = $date->format(dateFormat);
        }

		?>
        <div class="field">
            <div class="label-title"><?php render_label($placeholder, $id);
				if ($hintText) {
					render_hint($hintText);
				}
				?></div>
            <div class="ui-ctl ui-ctl-textbox " style="width: 100%; display: block;">
                <input
                        id="<?= $id ?>"
                        type="<?=$type?>"
                        class="ui-ctl-element ithive-reverse"
                        name="<?= $name ?>"
                        value="<?= $value // htmlspecialchars?    ?>"
					<?= $disabled ? 'disabled="disabled"' : '' ?>
                >
            </div>
        </div>
		<?php
	}
}