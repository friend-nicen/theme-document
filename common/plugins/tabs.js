(function () {

    /*
     * 文章页签（[tabs] 短代码）
     * 点击按钮弹出配置窗口，按填写的标题快速插入页签结构
     * */
    tinymce.create('tinymce.plugins.tabs', {
        init: function (ed, url) {

            /*
             * 页签区域的换行与 <br /> 互转
             * 原因：TinyMCE 在可视化模式下会把纯文本换行折叠成空格，
             * 所以编辑时用 <br /> 显示换行，取内容（保存）时再还原成真实换行，
             * 这样数据库里存的是多行文本，源码模式看到的是规范换行结构
             * */

            /*
             * 换行 → <br />（内容载入编辑器时）
             * @param {String} content
             * @return {String}
             * */
            function nlToBr(content) {
                return content.replace(/\[tabs\]([\s\S]*?)\[\/tabs\]/gi, function (all, inner) {
                    return '[tabs]' + inner.replace(/\r?\n/g, '<br />') + '[/tabs]';
                });
            }

            /*
             * <br /> → 换行（从编辑器取内容时）
             * 顺带剥掉 TinyMCE 自动包在短代码外面的 <p>，让源码更干净
             * @param {String} content
             * @return {String}
             * */
            function brToNl(content) {
                return content.replace(/\[tabs\]([\s\S]*?)\[\/tabs\]/gi, function (all, inner) {
                    return '[tabs]' + inner.replace(/<br\s*\/?>/gi, '\n') + '[/tabs]';
                }).replace(/<p>\s*(\[tabs\][\s\S]*?\[\/tabs\])\s*<\/p>/gi, '$1');
            }

            /* 载入内容前：把页签区域的换行换成 <br />，让可视化编辑时能看到分行 */
            ed.on('BeforeSetContent', function (e) {
                if (e.content && e.content.indexOf('[tabs') !== -1) {
                    e.content = nlToBr(e.content);
                }
            });

            /* 取内容时：把 <br /> 还原为换行，保存到数据库的是多行文本 */
            ed.on('PostProcess', function (e) {
                if (e.content && e.content.indexOf('[tabs') !== -1) {
                    e.content = brToNl(e.content);
                }
            });

            /*
             * 生成弹窗里的表单结构
             * 使用 container + 自定义 HTML，避免 TinyMCE 固定宽度的表单布局在窄窗口下错位
             * @return {String}
             * */
            function buildForm() {

                var defaults = ['标签一', '标签二', '标签三', '', ''];

                var html = '<div class="theme-tabs-dialog">'
                    + '<div class="theme-tabs-tip">填写要生成的页签标题，留空的会跳过（最多 5 个）。'
                    + '编辑器中有选中文字时，会自动放进第一个页签。</div>';

                for (var i = 0; i < defaults.length; i++) {
                    html += '<label class="theme-tabs-field">'
                        + '<span>页签 ' + (i + 1) + '</span>'
                        + '<input class="theme-tabs-input" type="text" data-index="' + (i + 1) + '"'
                        + ' value="' + defaults[i] + '"'
                        + ' placeholder="' + (i < 3 ? '页签标题' : '留空则跳过') + '">'
                        + '</label>';
                }

                return html + '</div>';
            }

            /*
             * 读取弹窗里填写了标题的页签
             * @return {Array} 标题数组
             * */
            function getTitles() {

                var titles = [];
                var dialog = document.querySelector('.mce-window .theme-tabs-dialog');

                if (!dialog) {
                    return titles;
                }

                var inputs = dialog.querySelectorAll('input[data-index]');

                for (var i = 0; i < inputs.length; i++) {

                    /* 英文双引号会破坏短代码属性，直接去掉 */
                    var title = (inputs[i].value || '').trim().replace(/"/g, '');

                    if (title) {
                        titles.push(title);
                    }
                }

                return titles;
            }

            /*
             * 生成并插入短代码
             * @return {Boolean} 是否插入成功，false 时保持弹窗打开
             * */
            function insert() {

                var titles = getTitles();

                /* 一个标题都没有时给出提示 */
                if (!titles.length) {
                    ed.windowManager.alert('请至少填写一个页签标题');
                    return false;
                }

                /* 编辑器中有选中内容时，放进第一个页签，方便直接改写 */
                var selected = ed.selection.getContent();

                /*
                 * 按行拼接，页签之间保留空行，方便直接往里写内容
                 * 生成结构：
                 * [tabs]
                 *
                 * [tab title="标签一"]
                 *
                 * [/tab]
                 *
                 * [tab title="标签二"]
                 *
                 * [/tab]
                 *
                 * [/tabs]
                 * */
                var lines = ['[tabs]', ''];

                for (var j = 0; j < titles.length; j++) {

                    lines.push('[tab title="' + titles[j] + '"]');
                    lines.push('');

                    /* 第一个页签放入选中的内容 */
                    if (j === 0 && selected) {
                        lines.push(selected);
                        lines.push('');
                    }

                    lines.push('[/tab]');
                    lines.push('');
                }

                lines.push('[/tabs]');

                /* 用 <br /> 连接，可视化编辑时能看到分行；取内容时会还原成真实换行 */
                var html = lines.join('<br />');

                /*
                 * 用 mceInsertRawHTML 原样插入，避免 TinyMCE 把换行折叠成空格
                 * 老版本不支持该命令时，回退到普通插入
                 * */
                var done = false;

                try {
                    done = ed.execCommand('mceInsertRawHTML', false, html) === true;
                } catch (err) {
                    done = false;
                }

                if (!done) {
                    ed.selection.setContent(html);
                }

                return true;
            }

            /*
             * 快捷插入页签
             * */
            ed.addButton('tabs', {
                title: '插入页签',
                image: url + '/icon/tabs.svg',
                onclick: function () {

                    var win = ed.windowManager.open({
                        title: '插入页签',
                        width: 320,
                        height: 380,
                        body: [
                            {
                                type: 'container',
                                html: buildForm(),
                                width: 284
                            }
                        ],
                        /* 自定义按钮，把默认的 Ok / Cancel 换成中文 */
                        buttons: [
                            {
                                text: '取消',
                                onclick: function () {
                                    win.close();
                                }
                            },
                            {
                                text: '插入页签',
                                subtype: 'primary',
                                onclick: function () {
                                    if (insert()) {
                                        win.close();
                                    }
                                }
                            }
                        ]
                    });
                }
            });
        },
        createControl: function (n, cm) {
            return null;
        },
    });

    tinymce.PluginManager.add('tabs', tinymce.plugins.tabs);
})();
