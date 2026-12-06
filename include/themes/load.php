<?php


/*
 * 外部文件加载
 * */
function nicen_theme_load_source() {


	$root = get_template_directory(); //主题路径
	$url  = get_template_directory_uri();//主题url

	/* 底部推荐区域 */
	if ( is_active_sidebar( 'content_down' ) ) {
		wp_enqueue_script( 'swiper', $url . '/assets/theme/swiper-bundle.js', false );
		wp_enqueue_style( 'swiper-styles', $url . '/assets/theme/swiper-bundle.css' );
	}


	/*主题的JS*/
	wp_enqueue_script( 'jquery' );

	/* 内联的js */
	wp_add_inline_script( "jquery", 'window.$ = jQuery;', 'after' );

	wp_enqueue_script( 'enquire', $url . '/assets/theme/enquire.js', false );


	wp_enqueue_script( 'main-sub', $url . '/common/inline/main.js', array(), filemtime( $root . '/common/inline/main.js' ), false );

	wp_enqueue_script( 'main', $url . '/common/main.js', array(), filemtime( $root . '/common/main.js' ), false );


	/*主题的style.css*/
	wp_enqueue_style( 'main-styles', get_stylesheet_uri(), array(), filemtime( $root . '/style.css' ) );

	/*
	 * 去除无用的css
	 * */
	wp_dequeue_style( 'wp-block-library' );


	/*
	 * 是否显示文章目录
	 * */
	if ( is_single() ) {
		if ( nicen_theme_config( "document_single_show_catalog", false ) ) {
			wp_enqueue_script( 'main-monitor', $url . '/common/inline/monitor.js', array(), filemtime( $root . '/common/inline/monitor.js' ), false );
		}
		if ( is_active_sidebar( 'content_down' ) ) {
			wp_enqueue_script( 'page-swiper', $url . '/common/inline/swiper.js', array(), filemtime( $root . '/common/inline/swiper.js' ), false );
		}
	}


	if ( is_home() ) {
		if ( nicen_theme_config( "document_show_left_nav", false ) ) {
			wp_enqueue_script( 'main-monitor', $url . '/common/inline/monitor.js', array(), filemtime( $root . '/common/inline/monitor.js' ), false );
		}
	}
	if ( is_category() || is_tag() || is_search() ) {
		if ( nicen_theme_config( "document_show_else_left_nav", false ) ) {
			wp_enqueue_script( 'main-monitor', $url . '/common/inline/monitor.js', array(), filemtime( $root . '/common/inline/monitor.js' ), false );
		}
	}
	/*
	 * 文章和页面加载的资源
	 * */
	if ( is_single() || is_page() ) {

		wp_enqueue_script( 'viewerjs', $url . '/common/viewer/viewer.min.js', array(), filemtime( $root . '/common/viewer/viewer.min.js' ), false );
		wp_enqueue_script( 'prism', $url . '/common/prism/prism.js', array(), filemtime( $root . '/common/prism/prism.js' ), false );
		wp_enqueue_style( 'prism', $url . '/common/prism/prism.css', array(), filemtime( $root . '/common/prism/prism.css' ) );
		wp_enqueue_style( 'viewercss', $url . '/common/viewer/viewer.min.css', array(), filemtime( $root . '/common/viewer/viewer.min.css' ) );

		/* 文章页签短代码（[tabs]）的切换逻辑 */
		wp_enqueue_script( 'theme-tabs', $url . '/common/inline/tabs.js', array(), filemtime( $root . '/common/inline/tabs.js' ), false );

		/* 文章操作流程步骤条（[steps]）的展开 / 收起逻辑 */
		wp_enqueue_script( 'theme-steps', $url . '/common/inline/steps.js', array(), filemtime( $root . '/common/inline/steps.js' ), false );

		/*
		 * 相册短代码（[album]）依赖 Swiper
		 * 只在文章内容确实包含相册时加载，避免全站引入轮播库
		 * */
		global $post;

		if ( $post && has_shortcode( $post->post_content, 'album' ) ) {
			wp_enqueue_style( 'album-swiper', $url . '/assets/theme/swiper-bundle.css', array(), filemtime( $root . '/assets/theme/swiper-bundle.css' ) );
			wp_enqueue_script( 'album-swiper', $url . '/assets/theme/swiper-bundle.js', array(), filemtime( $root . '/assets/theme/swiper-bundle.js' ), true );
			wp_enqueue_script( 'theme-album', $url . '/common/inline/album.js', array( 'album-swiper', 'viewerjs' ), filemtime( $root . '/common/inline/album.js' ), true );
		}

	}


	/*
	 * 主页轮播相关资源加载
	 * */
	if ( is_home() ) {
		wp_enqueue_style( 'swiper_self', $url . '/common/swiper/swiper.css', array(), filemtime( $root . '/common/swiper/swiper.css' ) );
		wp_enqueue_script( 'swiper_self', $url . '/common/swiper/swiper.js', array(), filemtime( $root . '/common/swiper/swiper.js' ), true );
		wp_enqueue_script( 'swiper', $url . '/assets/theme/swiper-bundle.js', false );
		wp_enqueue_style( 'swiper-styles', $url . '/assets/theme/swiper-bundle.css' );
		/*
		 * 内联的js代码
		 * */
		wp_add_inline_script( "main", vsprintf( 'const DYNAMIC=%s;const IN_HOME=true;', [ nicen_theme_config( 'document_dynamic', false ) ] ), 'before' );

	} else {
		wp_add_inline_script( "main", 'const DYNAMIC=false;const IN_HOME=false;', 'before' );
	}


	/*
	 * 文章ID
	 * */
	if ( is_singular() ) {

		wp_enqueue_script( 'main-emoji', $url . '/common/inline/emoji.js', array(), filemtime( $root . '/common/inline/emoji.js' ), false );

		/*
		 * 内联的js
		 * */
		wp_add_inline_script( "main-sub", preg_replace( '/\s/', '', vsprintf( '
			window._ts = %d;
			window.Current = "%s";'
			, [ time(), get_the_ID() ] ) ), 'before' );

		/* 阅读数同步和提交 */
		wp_enqueue_script( 'single-view', $url . '/common/inline/view.js', [ 'main-sub' ], filemtime( $root . '/common/inline/view.js' ), false );


	} else {
		wp_enqueue_script( 'main-index', $url . '/common/inline/index.js', array( 'main' ), filemtime( $root . '/common/inline/index.js' ), false );
		/*
		 * 内联的js代码
		 * */
		wp_add_inline_script( "main-index", vsprintf( 'const Auto_load_index=%s;const Auto_load_else=%s;', [
			nicen_theme_config( 'document_paginate_auto_load_index', false ),
			nicen_theme_config( 'document_paginate_auto_load_else', false )
		] ), 'before' );

	}

	/*
	 * 内联的js
	 * */
	wp_add_inline_script( "main-sub", preg_replace( '/\s/', '', vsprintf( '
			window.ROOT = "%s";
			window.HOME = "%s";'
		, [ $url, home_url() ] ) ), 'before' );

	/*
	 * 内联的css
	 * */
	wp_add_inline_style( "main-styles", vsprintf( '.personal{--theme-color:%s;--theme-header-bg-color:%s;--theme-header-font-color:%s;--theme-sub-menu-bg-color:%s;--theme-sub-menu-font-color:%s;--theme-header-border-color:%s;--theme-header-shadow-color:%s;--theme-footer-bg-color: %s;--theme-footer-font-color: %s;--theme-bg-color: %s;}',
		[
			nicen_theme_config( 'document_theme_color', false ),
			nicen_theme_config( 'document_header_bg_color', false ),
			nicen_theme_config( 'document_header_font_color', false ),
			nicen_theme_config( 'document_sub_menu_bg_color', false ),
			nicen_theme_config( 'document_sub_menu_font_color', false ),
			nicen_theme_config( 'document_header_border_color', false ),
			nicen_theme_config( 'document_header_shadow_color', false ),
			nicen_theme_config( 'document_footer_bg_color', false ),
			nicen_theme_config( 'document_footer_font_color', false ),
			nicen_theme_config( 'document_theme_bg_color', false )
		] ) );


	/*
	 * 动态加载页面资源
	 *
	 */

	$template = get_page_template_slug( get_queried_object_id() );
	foreach ( PAGES as $key => $value ) {

		/*
		 * 判断当前页面是不是指定的模板
		 * */
		if ( strpos( $template, $value['template'] ) === false ) {
			continue;
		}

		/*
		 * 是否有样式依赖
		 * */
		if ( isset( $value['dependent']['styles'] ) ) {

			foreach ( $value['dependent']['styles'] as $style ) {

				/*
				 * 如果不是外部文件
				 * */
				if ( strpos( $style, 'http' ) === false ) {
					$ver = filemtime( $root . $style );
					wp_enqueue_style( $key, $url . $style, array(), $ver );
				} else {
					wp_enqueue_style( $key, $style, array() );
				}
			}
		}

		/*
		 * 是否有脚本依赖
		 * */
		if ( isset( $value['dependent']['scripts'] ) ) {
			foreach ( $value['dependent']['scripts'] as $script ) {

				/*
				 * 如果不是外部文件
				 * */
				if ( strpos( $script, 'http' ) === false ) {
					$ver = filemtime( $root . $script );
					wp_enqueue_script( $key, $url . $script, array(), $ver );
				} else {
					wp_enqueue_script( $key, $script, array() );
				}
			}
		}
	}

}

/*
 * 前台加载样式和脚本
 * */
add_action( 'wp_enqueue_scripts', 'nicen_theme_load_source' ); //加载前台资源文件


