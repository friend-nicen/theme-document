/*
 * 操作流程步骤条（[steps] 短代码）
 * 每个步骤的标题可点击，单独展开 / 收起自己的说明（互不影响）
 * 默认只展开第一步，其余可在需要时逐个点开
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

        item.classList.toggle('is-open', open);
        head.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
})();
