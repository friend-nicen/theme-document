/*
 * 文章页签区块（[tabs] 短代码）
 * 点击页签切换内容，同时支持键盘左右方向键、Home、End 键操作
 */
(function () {
    'use strict';

    /**
     * 激活指定序号的页签
     * @param {HTMLElement} box 页签组容器
     * @param {number} index 需要激活的序号
     * @param {boolean} focus 是否把焦点移动到对应的页签按钮
     */
    function activate(box, index, focus) {
        var tabs = box.querySelectorAll('.theme-tabs-tab');
        var panels = box.querySelectorAll('.theme-tabs-panel');

        /* 序号越界时不做任何处理 */
        if (!tabs.length || index < 0 || index >= tabs.length) {
            return;
        }

        for (var i = 0; i < tabs.length; i++) {
            var active = i === index;

            /* 页签样式与可访问性状态 */
            tabs[i].classList.toggle('is-active', active);
            tabs[i].setAttribute('aria-selected', active ? 'true' : 'false');

            /* 面板显示状态 */
            if (panels[i]) {
                panels[i].classList.toggle('is-active', active);
            }
        }

        if (focus) {
            tabs[index].focus();
        }
    }

    /* 查找页签按钮所在的页签组 */
    function getBox(element) {
        if (!element || !element.closest) {
            return null;
        }

        return element.closest('.theme-tabs');
    }

    /* 鼠标点击切换 */
    document.addEventListener('click', function (event) {
        var tab = event.target.closest ? event.target.closest('.theme-tabs-tab') : null;

        if (!tab) {
            return;
        }

        var box = getBox(tab);

        if (!box) {
            return;
        }

        var index = Array.prototype.indexOf.call(box.querySelectorAll('.theme-tabs-tab'), tab);

        activate(box, index, false);
    });

    /* 键盘切换：左右上下方向键、Home、End */
    document.addEventListener('keydown', function (event) {
        var tab = event.target;

        if (!tab || !tab.classList || !tab.classList.contains('theme-tabs-tab')) {
            return;
        }

        var box = getBox(tab);

        if (!box) {
            return;
        }

        var tabs = box.querySelectorAll('.theme-tabs-tab');
        var index = Array.prototype.indexOf.call(tabs, tab);
        var next = -1;

        if (event.key === 'ArrowRight' || event.key === 'ArrowDown') {
            next = (index + 1) % tabs.length;
        } else if (event.key === 'ArrowLeft' || event.key === 'ArrowUp') {
            next = (index - 1 + tabs.length) % tabs.length;
        } else if (event.key === 'Home') {
            next = 0;
        } else if (event.key === 'End') {
            next = tabs.length - 1;
        }

        if (next > -1) {
            event.preventDefault();
            activate(box, next, true);
        }
    });
})();
