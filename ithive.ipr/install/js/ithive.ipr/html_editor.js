IthiveCustomEditor = {
    cssFilesPaths:[
        '/bitrix/css/ithive.ipr/snippets.css',
        '/bitrix/templates/.default/components/bitrix/learning.course.detail/.default/style.css'
    ],
    // —юда добавл€ем новые стили, об€зательно строкой.
    styles: [
        ".left-border-blue { padding-left: 20px; border-left: 3px solid #6ed5f7; max-width: 960px; }",
        ".left-border-gray { padding-left: 20px; border-left: 3px solid #c4c4c4; max-width: 960px; }",
        ".padding-10 { padding: 10px; }",
        ".padding-20 { padding: 20px; }",
        ".padding-top10-bot10 { padding-top: 10px 0; }",
        ".margin-5-0 { margin: 5px 0; }",
        ".background-gray { background-color: #f4f4f4; }",
        ".color-gray { color: #c4c4c4; }",
        ".font-rem-0-85 { font-size: 0.85rem; }",
        ".font-rem-0-9 { font-size: 0.9rem; }",
        ".font-rem-0-95 { font-size: 0.95rem; }",
        ".font-rem-1-03 { font-size: 1.03rem; }",
        ".font-rem-1-05 { font-size: 1.05rem; }",
        ".monospace { font-family: monospace; }",
        ".uppercase { text-transform: uppercase; }",
    ],
    // —юда добавл€ем описани€ дл€ элементов выпадающего списка стилей. ƒл€ новых стилей мен€ем только html и title на соответствующие.
    styleTitle: {
        'left-border-blue': {
            html: "<span style='padding-left: 20px; border-left: 3px solid #6ed5f7; max-width: 960px;'>"+BX.message('ITHIVE_HTML_EDITOR_BLUE_BORDER_LEFT')+"</span>",
            title: BX.message('ITHIVE_HTML_EDITOR_BLUE_BORDER_LEFT'),
            tag: 'p'
        },
        'left-border-gray': {
            html: "<span style='padding-left: 20px; border-left: 3px solid #c4c4c4; max-width: 960px;'>"+BX.message('ITHIVE_HTML_EDITOR_GRAY_BORDER_LEFT')+"</span>",
            title: BX.message('ITHIVE_HTML_EDITOR_GRAY_BORDER_LEFT'),
            tag: 'p'
        },
        'padding-10': {
            html: "<span style='padding-10'>"+BX.message('ITHIVE_HTML_EDITOR_PADDING_10')+"</span>",
            title: BX.message('ITHIVE_HTML_EDITOR_PADDING_10'),
            tag: 'p'
        },
        'padding-20': {
            html: "<span style='padding-20'>"+BX.message('ITHIVE_HTML_EDITOR_PADDING_20')+"</span>",
            title: BX.message('ITHIVE_HTML_EDITOR_PADDING_20'),
            tag: 'p'
        },
        'padding-top10-bot10': {
            html: "<span style='padding-top: 10px; padding-bottom: 10px;'>"+BX.message('ITHIVE_HTML_EDITOR_PADDING_UP_DOWN_10')+"</span>",
            title: BX.message('ITHIVE_HTML_EDITOR_PADDING_UP_DOWN_10'),
            tag: 'p'
        },
        'margin-5-0': {
            html: "<span style='margin: 5px 0;'>"+BX.message('ITHIVE_HTML_EDITOR_MARGIN_UP_DOWN_5')+"</span>",
            title: BX.message('ITHIVE_HTML_EDITOR_MARGIN_UP_DOWN_5'),
            tag: 'p'
        },
        'background-gray': {
            html: "<span style='background-color: #f4f4f4;'>"+BX.message('ITHIVE_HTML_EDITOR_BACKGROUND_GRAY')+"</span>",
            title: BX.message('ITHIVE_HTML_EDITOR_BACKGROUND_GRAY'),
            tag: 'p'
        },
        'color-gray': {
            html: "<span style='color: #c4c4c4;'>"+BX.message('ITHIVE_HTML_EDITOR_BACKGROUND_FONT')+"</span>",
            title: +BX.message('ITHIVE_HTML_EDITOR_BACKGROUND_FONT'),
            tag: 'p'
        },
        'font-rem-0-85': {
            html: "<span style='font-size: 0.85rem;'>"+BX.message('ITHIVE_HTML_EDITOR_FONT_SIZE_REM_085')+"</span>",
            title: BX.message('ITHIVE_HTML_EDITOR_FONT_SIZE_REM_085'),
            tag: 'p'
        },
        'font-rem-0-9': {
            html: "<span style='font-size: 0.9rem;'>"+BX.message('ITHIVE_HTML_EDITOR_FONT_SIZE_REM_09')+"</span>",
            title: BX.message('ITHIVE_HTML_EDITOR_FONT_SIZE_REM_09'),
            tag: 'p'
        },
        'font-rem-0-95': {
            html: "<span style='font-size: 0.95rem;'>"+BX.message('ITHIVE_HTML_EDITOR_FONT_SIZE_REM_095')+"</span>",
            title: BX.message('ITHIVE_HTML_EDITOR_FONT_SIZE_REM_095'),
            tag: 'p'
        },
        'font-rem-1-03': {
            html: "<span style='font-size: 1.03rem;'>"+BX.message('ITHIVE_HTML_EDITOR_FONT_SIZE_REM_103')+"</span>",
            title: BX.message('ITHIVE_HTML_EDITOR_FONT_SIZE_REM_103'),
            tag: 'p'
        },
        'font-rem-1-05': {
            html: "<span style='font-size: 1.05rem;'>"+BX.message('ITHIVE_HTML_EDITOR_FONT_SIZE_REM_105')+"</span>",
            title: BX.message('ITHIVE_HTML_EDITOR_FONT_SIZE_REM_105'),
            tag: 'p'
        },
        'monospace': {
            html: "<span style='font-family: monospace;'>"+BX.message('ITHIVE_HTML_EDITOR_FONT_MONOSPACE')+"</span>",
            title: BX.message('ITHIVE_HTML_EDITOR_FONT_MONOSPACE'),
            section: 'text',
            tag: 'p'
        },
        'uppercase': {
            html: "<span style='text-transform: uppercase;'>"+BX.message('ITHIVE_HTML_EDITOR_FONT_UPPERCASE')+"</span>",
            title: BX.message('ITHIVE_HTML_EDITOR_FONT_UPPERCASE'),
            tag: 'p'
        }
    },
    AddCustomStyles: function (editor) {
        if (editor.templateId === '.default' && typeof editor.templates['.default']  !=='undefined' ) {
            var editorStyles = editor.templates['.default'].STYLES;
            let strStyles = IthiveCustomEditor.styles.join(' ');
            editor.templates['.default'].STYLES = editorStyles + strStyles;
        }
    },
    AddCustomStylesTitles: function (editor) {
        if (editor.templateId === '.default') {
            let stylesTitles = editor.templates['.default'].STYLES_TITLE;
            stylesTitles = Object.assign(stylesTitles, IthiveCustomEditor.styleTitle)
        }
    },
    AddCSSFiles: function (editor) {
        let iframeHead = editor.dom.iframeCont.querySelector('iframe').contentWindow.document.querySelector('head');
        IthiveCustomEditor.cssFilesPaths.forEach((path) => {
            let link = document.createElement('link');
            link.rel = 'stylesheet';
            link.href = path;
            iframeHead.appendChild(link);
        })
    },
    AddCustomTagBlocks: function (editor) {
        let styleSelector = editor.toolbar.controls.StyleSelector;
    }
}
BX.addCustomEvent('OnEditorInitedBefore', function (editor) {
    IthiveCustomEditor.AddCustomStyles(this);
    IthiveCustomEditor.AddCustomStylesTitles(this);
});

BX.addCustomEvent('OnIframeInit', function () {
    IthiveCustomEditor.AddCSSFiles(this);
});