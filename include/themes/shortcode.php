<?php

/*
 * 短标签
 * */

/*
 * 短标签处理
 * */
function nicen_theme_init_shortcode()
{


	static $h1_count = 0;
	static $h2_count = 0;
	static $h3_count = 0;

	function h1($atts, $content = null, $code = "")
	{

		global $h1_count;
		$h1_count++;

		return '<h2 id="h2' . $h1_count . '">' . $content . '</h2>';
	}

	add_shortcode('h1', 'h1');

	function h2($atts, $content = null, $code = "")
	{

		global $h2_count;
		$h2_count++;

		return '<h3 id="h3' . $h2_count . '">' . $content . '</h3>';
	}

	add_shortcode('h2', 'h2');

	function h3($atts, $content = null, $code = "")
	{

		global $h3_count;
		$h3_count++;

		return '<h4 id="h4' . $h3_count . '">' . $content . '</h4>';
	}

	add_shortcode('h3', 'h3');

	function success($atts, $content = null, $code = "")
	{

		$content = do_shortcode($content);

		if (isset($atts['title'])) {
			$title = '<div class="title">'
			         . do_shortcode($atts['title']) .
			         '</div>';
		} else {
			$title = '';
		}

		return '<div class="custom-container success">
  ' . $title . '
    <div class="content">
      ' . $content . '
    </div>
</div>';
	}

	add_shortcode('success', 'success');

	function error($atts, $content = null, $code = "")
	{

		$content = do_shortcode($content);

		if (isset($atts['title'])) {
			$title = '<div class="title">'
			         . do_shortcode($atts['title']) .
			         '</div>';
		} else {
			$title = '';
		}


		return '<div class="custom-container error">
  ' . $title . '
    <div class="content">
      ' . $content . '
    </div>
</div>';
	}

	add_shortcode('error', 'error');

	function alerts($atts, $content = null, $code = "")
	{

		$content = do_shortcode($content);

		if (isset($atts['title'])) {
			$title = '<div class="title">'
			         . do_shortcode($atts['title']) .
			         '</div>';
		} else {
			$title = '';
		}

		return '<div class="custom-container alert">
  ' . $title . '
    <div class="content">
      ' . $content . '
    </div>
</div>';
	}

	add_shortcode('alert', 'alerts');

	function lightbox($atts, $content = null, $code = "")
	{
		$title = do_shortcode($atts['title']);

		if (strpos($content, 'class') === false) {
			$content = str_replace("<img", '<img loading="lazy" class="viewerLightBox"', $content);
		} else {
			$content = preg_replace("/class=\"(.*?)\"/", "loading=\"lazy\" class=\"$1 viewerLightBox\"", $content);
		}

		return '<div class="container-image">
   		' . $content . '
    <div class="image-info"> ' . $title . '</div>
</div>';
	}

	add_shortcode('lightbox', 'lightbox');


	function mark($atts, $content = null, $code = "")
	{
		return '<code class="code">' . $content . '</code>';
	}

	add_shortcode('mark', 'mark');


	/*
	 * 页签区块
	 * 用法：
	 * [tabs]
	 * [tab title="标签一"]内容一[/tab]
	 * [tab title="标签二"]内容二[/tab]
	 * [/tabs]
	 * */
	function nicen_theme_shortcode_tabs($atts, $content = '')
	{

		/* 页签组序号，用于生成唯一 id，保证同一篇文章内多个页签组互不影响 */
		static $group = 0;

		if (empty($content)) {
			return '';
		}

		/*
		 * 解析内部的 [tab] 标签
		 * WordPress 会先匹配外层 [tabs]，内层标签保留在 $content 中，需要自行处理
		 * */
		preg_match_all('/\[tab\b([^\]]*)\]([\s\S]*?)\[\/tab\]/i', $content, $matches, PREG_SET_ORDER);

		/* 没有匹配到子项时，先清掉残留的 [tab] 标签再输出内容，避免前台出现短代码原文 */
		if (empty($matches)) {
			$content = preg_replace('/\[\/?tab\b[^\]]*\]/i', '', $content);

			return do_shortcode($content);
		}

		$group++;
		$id = 'theme-tabs-' . $group;

		$nav = '';
		$panel = '';

		foreach ($matches as $index => $match) {

			$number = $index + 1;

			/* 解析 title 属性，未设置时使用默认标题 */
			$attr = shortcode_parse_atts($match[1]);
			$title = isset($attr['title']) && $attr['title'] !== '' ? $attr['title'] : '标签' . $number;

			/* 默认选中第一个页签 */
			$active = $index === 0 ? ' is-active' : '';
			$selected = $index === 0 ? 'true' : 'false';

			$tab_id = $id . '-tab-' . $number;
			$panel_id = $id . '-panel-' . $number;

			/* 页签按钮 */
			$nav .= '<button type="button" class="theme-tabs-tab' . $active . '" id="' . esc_attr($tab_id) . '"'
			        . ' role="tab" aria-controls="' . esc_attr($panel_id) . '" aria-selected="' . $selected . '">'
			        . esc_html($title) . '</button>';

			/*
			 * 页签内容，内部允许继续使用其它短代码
			 * trim 去掉编辑器自动补的换行；再清掉首尾的 <br />，避免 wpautop 在面板内留下空行
			 * */
			$body = do_shortcode(trim($match[2]));
			$body = preg_replace('/^(?:\s*<br\s*\/?>\s*)+|(?:\s*<br\s*\/?>\s*)+$/i', '', $body);

			$panel .= '<div class="theme-tabs-panel' . $active . '" id="' . esc_attr($panel_id) . '"'
			          . ' role="tabpanel" aria-labelledby="' . esc_attr($tab_id) . '">'
			          . $body . '</div>';
		}

		return '<div class="theme-tabs" id="' . esc_attr($id) . '">'
		       . '<div class="theme-tabs-nav" role="tablist">' . $nav . '</div>'
		       . '<div class="theme-tabs-body">' . $panel . '</div>'
		       . '</div>';
	}

	add_shortcode('tabs', 'nicen_theme_shortcode_tabs');

	/*
	 * 单独的 [tab] 标签
	 * 正常情况由 [tabs] 统一解析，这里只做兜底，避免短代码原样输出
	 * */
	function nicen_theme_shortcode_tab($atts, $content = '')
	{
		return do_shortcode($content);
	}

	add_shortcode('tab', 'nicen_theme_shortcode_tab');

	/*
	 * 操作流程（步骤条）
	 * 用法：
	 * [steps]
	 * [step title="第一步"]第一步的说明[/step]
	 * [step title="第二步"]第二步的说明[/step]
	 * [/steps]
	 * */
	function nicen_theme_shortcode_steps($atts, $content = '')
	{

		/* 步骤组序号，保证同一篇文章内多个步骤组 id 不冲突 */
		static $group = 0;

		if (empty($content)) {
			return '';
		}

		/*
		 * 解析内部的 [step] 标签
		 * WordPress 会先匹配外层 [steps]，内层标签保留在 $content 中，需要自行处理
		 * */
		preg_match_all('/\[step\b([^\]]*)\]([\s\S]*?)\[\/step\]/i', $content, $matches, PREG_SET_ORDER);

		/* 没有子项时先清掉残留标签，避免前台出现短代码原文 */
		if (empty($matches)) {
			$content = preg_replace('/\[\/?step\b[^\]]*\]/i', '', $content);

			return do_shortcode($content);
		}

		$group++;
		$id = 'theme-steps-' . $group;

		$items = '';

		foreach ($matches as $index => $match) {

			$number = $index + 1;

			/* 解析 title 属性，未设置时使用默认标题 */
			$attr = shortcode_parse_atts($match[1]);
			$title = isset($attr['title']) && $attr['title'] !== '' ? $attr['title'] : '步骤' . $number;

			/*
			 * 步骤说明，内部允许继续使用其它短代码
			 * */
			$body = do_shortcode(trim($match[2]));

			/*
			 * 清理 wpautop 在短代码边界留下的残留
			 *
			 * wpautop 在 do_shortcode 之前执行，[step] 标签单独成行时，
			 * 内容开头会残留一个 </p>，结尾会残留一个未闭合的 <p>；
			 * 此外还可能出现空段落 <p></p> / <p>&nbsp;</p> 与 <br />
			 * 这些残留会让步骤内容上下多出空白，这里统一清掉
			 * */
			$emptyBlock = '(?:\s|<br\s*\/?>|<p[^>]*>(?:\s|&nbsp;|&#160;|<br\s*\/?>)*<\/p>)*';

			for ($i = 0; $i < 3; $i++) {
				$before = $body;

				/* 开头残留的 </p> */
				$body = preg_replace('/^\s*<\/p>\s*/i', '', $body);

				/* 结尾未闭合的 <p> */
				$body = preg_replace('/\s*<p[^>]*>\s*$/i', '', $body);

				/* 首尾的空段落、<br />、空白 */
				$body = preg_replace('/^' . $emptyBlock . '/i', '', $body);
				$body = preg_replace('/' . $emptyBlock . '$/i', '', $body);

				if ($body === $before) {
					break;
				}
			}

			$head_id = $id . '-head-' . $number;
			$panel_id = $id . '-panel-' . $number;

			/* 默认展开第一步，其余收起 */
			$open_class = $index === 0 ? ' is-open' : '';
			$expanded = $index === 0 ? 'true' : 'false';

			/*
			 * 纵向编号步骤：默认展开第一步，同时只展开一个步骤
			 * 标题是可点击按钮，点开某一步时会自动收起其他步骤
			 * 标题用 button 而不是 h3，避免混进文章右侧的目录
			 * */
			$items .= '<li class="theme-step' . $open_class . '">'
			          . '<span class="theme-step-index" aria-hidden="true">' . $number . '</span>'
			          . '<div class="theme-step-main">'
			          . '<button type="button" class="theme-step-title" id="' . esc_attr($head_id) . '"'
			          . ' aria-expanded="' . $expanded . '" aria-controls="' . esc_attr($panel_id) . '">'
			          . '<span class="theme-step-title-text">' . esc_html($title) . '</span>'
			          . '<span class="theme-step-arrow" aria-hidden="true"></span>'
			          . '</button>'
			          . '<div class="theme-step-content" id="' . esc_attr($panel_id) . '" role="region"'
			          . ' aria-labelledby="' . esc_attr($head_id) . '">'
			          . '<div class="theme-step-content-inner">' . $body . '</div>'
			          . '</div>'
			          . '</div>'
			          . '</li>';
		}

		return '<div class="theme-steps" id="' . esc_attr($id) . '">'
		       . '<ol class="theme-steps-list">' . $items . '</ol>'
		       . '</div>';
	}

	add_shortcode('steps', 'nicen_theme_shortcode_steps');

	/*
	 * 单独的 [step] 标签
	 * 正常情况由 [steps] 统一解析，这里只做兜底，避免短代码原样输出
	 * */
	function nicen_theme_shortcode_step($atts, $content = '')
	{
		return do_shortcode($content);
	}

	add_shortcode('step', 'nicen_theme_shortcode_step');

}

add_action('after_setup_theme', 'nicen_theme_init_shortcode'); //新增短标签处理
