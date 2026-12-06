/*
 * 操作流程步骤条（[steps] 短代码）
 * 每个步骤的标题可点击，单独展开 / 收起自己的说明（互不影响）
 * 默认只展开第一步，其余可在需要时逐个点开
 * 容器带 data-single="1"（短代码 single="true"）时，同组内同时只允许展开一个
 */
(function () {
    'use strict';

    /* 点击标题：切换当前步骤的展开状态 */
    document.addEventListener('click', function (event) {
        var head = event.target.closest ? event.target.closest('.theme-step-title') : null;

        if (!head) {
            return;
        }

        var item = head.closest('.theme-step');

        if (!item) {
            return;
        }

        var open = !item.classList.contains('is-open');
        var group = item.closest('.theme-steps');

        /*
         * 单步展开模式：展开当前步骤前，先收起同组内其它已展开的步骤
         * 关闭当前步骤时不需要处理其它步骤
         * */
        if (open && group && group.getAttribute('data-single') === '1') {

            var opened = group.querySelectorAll('.theme-step.is-open');

            for (var i = 0; i < opened.length; i++) {

                if (opened[i] === item) {
                    continue;
                }

                opened[i].classList.remove('is-open');

                /* 同步按钮的无障碍状态 */
                var openedHead = opened[i].querySelector('.theme-step-title');

                if (openedHead) {
                    openedHead.setAttribute('aria-expanded', 'false');
                }
            }
        }

        item.classList.toggle('is-open', open);
        head.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
})();
