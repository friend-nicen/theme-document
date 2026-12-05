(function () {

    /*
     * 加粗（样式版）
     *
     * 不使用 <strong> / <b> 标签，而是给选中文字包一层 span 并写入 font-weight: bold
     * 这样不会和主题对 strong 的样式（颜色 / 字号继承）相互影响，也可以随时取消
     * */
    tinymce.create('tinymce.plugins.fontbold', {
        init: function (ed, url) {

            /*
             * 惰性注册格式化规则
             *
             * formatter 放在使用时才注册：插件初始化阶段部分 TinyMCE 版本
             * 还取不到 ed.formatter，直接访问会让插件初始化失败
             * */
            function ensureFormatter() {

                if (!ed.formatter) {
                    return false;
                }

                /* span + 行内 font-weight，可叠加、可撤销 */
                if (!ed.formatter.get('theme-font-bold')) {
                    ed.formatter.register('theme-font-bold', {
                        inline: 'span',
                        styles: {fontWeight: 'bold'}
                    });
                }

                return true;
            }

            /*
             * 切换加粗状态
             * 光标落在已加粗的文字里时再点一次会取消加粗
             * */
            function toggleBold() {

                if (!ensureFormatter()) {
                    return;
                }

                ed.formatter.toggle('theme-font-bold');
            }

            ed.addButton('fontbold', {
                title: '加粗（font-weight: bold）',
                image: url + '/icon/bold.svg',
                onclick: toggleBold,
                onPostRender: function () {

                    var btn = this;

                    /* 光标移动时同步按钮的按下状态，便于判断当前文字是否已加粗 */
                    ed.on('NodeChange', function () {

                        var active = false;

                        if (ensureFormatter()) {
                            try {
                                active = ed.formatter.match('theme-font-bold');
                            } catch (e) {
                                active = false;
                            }
                        }

                        btn.active(active);
                    });
                }
            });
        },
        createControl: function (n, cm) {
            return null;
        },
    });

    tinymce.PluginManager.add('fontbold', tinymce.plugins.fontbold);
})();
