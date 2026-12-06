(function () {

    /*
     * 相册（[album] 短代码）
     * 点击按钮优先打开 WordPress 媒体库多选图片，自动生成 [photo] 列表
     * 媒体库不可用时，回退到手动粘贴图片地址的弹窗
     * */
    tinymce.create('tinymce.plugins.album', {
        init: function (ed, url) {

            /*
             * 根据选中的附件生成短代码文本
             * @return {String}
             * */
            function buildShortcode(images) {

                var lines = ['[album]'];

                for (var i = 0; i < images.length; i++) {

                    /* 英文双引号会破坏属性，直接去掉 */
                    var alt = (images[i].alt || '').replace(/"/g, '');

                    lines.push('[photo src="' + images[i].src + '" alt="' + alt + '"]');
                }

                lines.push('[/album]');

                return lines.join('<br />');
            }

            /*
             * 插入文本：用 mceInsertRawHTML 保证可视化模式能看到分行
             * @param {String} html
             * */
            function insert(html) {

                var done = false;

                try {
                    done = ed.execCommand('mceInsertRawHTML', false, html) === true;
                } catch (e) {
                    done = false;
                }

                if (!done) {
                    ed.selection.setContent(html);
                }
            }

            /*
             * 手动输入图片地址（媒体库不可用时的兜底）
             * */
            function openManualDialog() {

                var win = ed.windowManager.open({
                    title: '插入相册',
                    width: 360,
                    height: 300,
                    body: [
                        {
                            type: 'container',
                            html: '<div class="theme-tabs-dialog">'
                                + '<div class="theme-tabs-tip">每行一个图片地址（http / https 开头），'
                                + '按顺序生成相册。</div>'
                                + '<textarea class="theme-tabs-input" rows="8"'
                                + ' style="height: 160px; resize: vertical;"'
                                + ' placeholder="https://站点/1.jpg"></textarea>'
                                + '</div>',
                            width: 324
                        }
                    ],
                    buttons: [
                        {
                            text: '取消',
                            onclick: function () {
                                win.close();
                            }
                        },
                        {
                            text: '插入相册',
                            subtype: 'primary',
                            onclick: function () {

                                var textarea = document.querySelector('.mce-window .theme-tabs-input');

                                if (!textarea) {
                                    return;
                                }

                                var lines = textarea.value.split(/\r\n|\r|\n/);
                                var images = [];

                                for (var i = 0; i < lines.length; i++) {

                                    var src = lines[i].trim();

                                    if (/^https?:\/\//i.test(src)) {
                                        images.push({src: src, alt: ''});
                                    }
                                }

                                if (!images.length) {
                                    ed.windowManager.alert('请至少填写一个图片地址');
                                    return;
                                }

                                insert(buildShortcode(images));
                                win.close();
                            }
                        }
                    ]
                });
            }

            /*
             * 打开 WordPress 媒体库多选图片
             * */
            function openMediaLibrary() {

                if (!window.wp || !wp.media) {
                    openManualDialog();
                    return;
                }

                var frame = wp.media({
                    title: '选择相册图片（点击多张即可累加选择）',
                    button: {text: '插入相册'},
                    library: {type: 'image'},
                    /*
                     * WP 媒体库默认「点击即替换选择」，只能选一张
                     * 传 'add' 后点击图片会累加到已选列表，可连续点选多张
                     * */
                    multiple: 'add'
                });

                frame.on('select', function () {

                    var selection = frame.state().get('selection');
                    var images = [];

                    selection.each(function (attachment) {

                        var data = attachment.toJSON();

                        /* 优先用 large 尺寸，减小文章图片体积 */
                        var src = data.sizes && data.sizes.large ? data.sizes.large.url : data.url;

                        images.push({
                            src: src,
                            alt: data.alt || ''
                        });
                    });

                    if (!images.length) {
                        return;
                    }

                    insert(buildShortcode(images));
                });

                frame.open();
            }

            /*
             * 快捷插入相册
             * */
            ed.addButton('album', {
                title: '插入相册',
                image: url + '/icon/album.svg',
                onclick: openMediaLibrary
            });
        },
        createControl: function (n, cm) {
            return null;
        },
    });

    tinymce.PluginManager.add('album', tinymce.plugins.album);
})();
