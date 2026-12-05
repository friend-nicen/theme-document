(function () {

    /*
     * 操作流程步骤条（[steps] 短代码）
     * 点击按钮弹出配置窗口，按填写的标题快速插入步骤结构
     * 弹窗样式复用 tabs 插件的 theme-tabs-* 类（tabs.css 已在编辑页加载）
     * */
    tinymce.create('tinymce.plugins.steps', {
        init: function (ed, url) {

            /*
             * 说明：TinyMCE 在可视化模式下会把纯文本换行折叠成空格，
             * 所以插入时统一用 <br /> 表示换行，保证可视化里能看到分行。
             * 不做「换行 ↔ <br />」的双向转换，避免来回切换模式时不断累积换行。
             * */

            /*
             * 生成弹窗里的表单结构
             * @return {String}
             * */
            function buildForm() {

                var defaults = ['步骤一', '步骤二', '步骤三', '', ''];

                var html = '<div class="theme-tabs-dialog">'
                    + '<div class="theme-tabs-tip">填写流程的每个步骤标题，留空的会跳过（最多 5 个）。'
                    + '编辑器中有选中文字时，会自动放进第一步。</div>';

                for (var i = 0; i < defaults.length; i++) {
                    html += '<label class="theme-tabs-field">'
                        + '<span>步骤 ' + (i + 1) + '</span>'
                        + '<input class="theme-tabs-input" type="text" data-index="' + (i + 1) + '"'
                        + ' value="' + defaults[i] + '"'
                        + ' placeholder="' + (i < 3 ? '步骤标题' : '留空则跳过') + '">'
                        + '</label>';
                }

                return html + '</div>';
            }

            /*
             * 读取弹窗里填写了标题的步骤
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
                    ed.windowManager.alert('请至少填写一个步骤标题');
                    return false;
                }

                /* 编辑器中有选中内容时，放进第一步，方便直接改写 */
                var selected = ed.selection.getContent();

                /*
                 * 按行拼接，步骤之间保留空行，方便直接往里写说明
                 * 生成结构：
                 * [steps]
                 *
                 * [step title="步骤一"]
                 *
                 * [/step]
                 *
                 * [step title="步骤二"]
                 *
                 * [/step]
                 *
                 * [/steps]
                 * */
                var lines = ['[steps]', ''];

                for (var j = 0; j < titles.length; j++) {

                    lines.push('[step title="' + titles[j] + '"]');
                    lines.push('');

                    /* 第一步放入选中的内容 */
                    if (j === 0 && selected) {
                        lines.push(selected);
                        lines.push('');
                    }

                    lines.push('[/step]');
                    lines.push('');
                }

                lines.push('[/steps]');

                /* 用 <br /> 连接，可视化编辑时能看到分行 */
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
             * 快捷插入操作步骤
             * */
            ed.addButton('steps', {
                title: '插入操作步骤',
                image: url + '/icon/steps.svg',
                onclick: function () {

                    var win = ed.windowManager.open({
                        title: '插入操作步骤',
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
                                text: '插入步骤',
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

    tinymce.PluginManager.add('steps', tinymce.plugins.steps);
})();
