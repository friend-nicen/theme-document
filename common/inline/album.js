/*
 * 相册短代码（[album]）
 * 一行展示多张图片，可左右滑动切换；点击图片用主题已引入的 Viewer 打开灯箱
 * 依赖：Swiper（按需加载）、Viewer（文章页已加载）
 */
(function () {
    'use strict';

    /**
     * 初始化单个相册
     * @param {HTMLElement} box 相册容器
     */
    function initAlbum(box) {
        if (box.getAttribute('data-album-ready')) {
            return;
        }

        box.setAttribute('data-album-ready', '1');

        var mainEl = box.querySelector('.theme-album-swiper');
        var single = box.classList.contains('is-single');

        /* 多张图片：初始化横向轮播，一屏展示多张 */
        if (!single && mainEl && window.Swiper) {
            new Swiper(mainEl, {
                slidesPerView: 2,
                spaceBetween: 10,
                keyboard: {enabled: true},
                navigation: {
                    prevEl: box.querySelector('.swiper-button-prev'),
                    nextEl: box.querySelector('.swiper-button-next')
                },
                /* 不同宽度下每屏展示的张数 */
                breakpoints: {
                    480: {slidesPerView: 2},
                    768: {slidesPerView: 3},
                    1024: {slidesPerView: 4},
                    1580: {slidesPerView: 5}
                }
            });
        }

        /*
         * 点击图片打开主题已有的图片灯箱
         * 以整个相册容器初始化 Viewer，灯箱内可左右切换查看相册全部图片
         * */
        if (window.Viewer && mainEl) {
            new Viewer(mainEl, {
                navbar: false,
                title: false,
                toolbar: true
            });
        }
    }

    function initAll() {
        var albums = document.querySelectorAll('.theme-album');

        for (var i = 0; i < albums.length; i++) {
            initAlbum(albums[i]);
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initAll);
    } else {
        initAll();
    }
})();
