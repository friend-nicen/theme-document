(function () {

    /*
     * 字体大小调整（加大 / 减小）
     * 每次点击对选中文字（或光标所在文字）的字号做 0.5px 的增减
     * */
    tinymce.create('tinymce.plugins.fontsize', {
        init: function (ed, url) {

            /*
             * 调整字号
             *
             * formatter 放在点击时再注册：插件初始化阶段部分 TinyMCE 版本还取不到
             * ed.formatter，直接访问会抛出异常，导致 "Failed to initialize plugin"
             *
             * @param {Number} delta 增量，正数为加大，负数为减小
             * */
            function changeSize(delta) {

                if (!ed.formatter) {
                    return;
                }

                /* 注册字体大小的格式化规则：span + 行内 font-size，可叠加、可撤销 */
                if (!ed.formatter.get('theme-font-size')) {
                    ed.formatter.register('theme-font-size', {
                        inline: 'span',
                        styles: {fontSize: '%value'}
                    });
                }

                var node = ed.selection.getNode();

                /* 用节点自己所在的 window 计算样式，避免跨 iframe 取不到值 */
                var view = node.ownerDocument.defaultView || window;

                /* 取当前节点的实际字号，没有取到就按 16px 处理 */
                var current = parseFloat(view.getComputedStyle(node).fontSize) || 16;

                /* 保留两位小数，避免浮点误差 */
                var next = Math.round((current + delta) * 100) / 100;

                /* 限制在 8 ~ 48px，防止误操作把文字调到不可见 */
                if (next < 8) {
                    next = 8;
                }

                if (next > 48) {
                    next = 48;
                }

                ed.formatter.apply('theme-font-size', {value: next + 'px'});
            }

            /* 加大字体 */
            ed.addButton('fontincrease', {
                title: '加大字体 0.5px',
                image: url + '/icon/font-plus.svg',
                onclick: function () {
                    changeSize(0.5);
                }
            });

            /* 减小字体 */
            ed.addButton('fontdecrease', {
                title: '减小字体 0.5px',
                image: url + '/icon/font-minus.svg',
                onclick: function () {
                    changeSize(-0.5);
                }
            });
        },
        createControl: function (n, cm) {
            return null;
        },
    });

    tinymce.PluginManager.add('fontsize', tinymce.plugins.fontsize);
})();
