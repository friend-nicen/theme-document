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
			 * */
			$body = do_shortcode(trim($match[2]));

			/*
			 * 清理 wpautop 在短代码边界留下的残留
			 *
			 * wpautop 在 do_shortcode 之前执行，会出现几种情况：
			 * 1. [tab] 标签单独成行：内容开头残留一个 </p>，结尾残留一个未闭合的 <p>
			 * 2. 内容与 [tab] 写在同一行：残留的 </p> 跟在第一段文字后面
			 * 3. 内容里嵌套了输出 div 等块级元素的短代码：wpautop 会把块级元素包进 <p>
			 * 这些残留会让页签内容上下多出空白，并在浏览器解析时拆出空 <p>，这里统一清掉
			 * */

			/* 第一个 <p 之前出现的 </p> 都是孤立的闭合标签（它的 <p> 被留在了短代码外） */
			$firstP = stripos($body, '<p');

			if ($firstP === false) {

				/* 整个内容没有任何 <p 起始标签，直接去掉所有孤立闭合标签 */
				$body = str_ireplace('</p>', '', $body);
			} else {

				$prefix = substr($body, 0, $firstP);

				if (stripos($prefix, '</p>') !== false) {
					$body = str_ireplace('</p>', '', $prefix) . substr($body, $firstP);
				}
			}

			/*
			 * 去掉包住块级元素的 <p>
			 * <p><div>...</div></p> 这种嵌套不合法，浏览器会把它拆成多个空 <p>，
			 * 去掉包裹的 <p> 后块级元素才能正常渲染
			 * */
			$blocks = 'div|table|ul|ol|dl|blockquote|pre|h[1-6]|figure|section|article|aside|header|footer|nav|hr|form|iframe';

			$body = preg_replace('#<p[^>]*>\s*(<(?:' . $blocks . ')\b[^>]*>)#i', '$1', $body);
			$body = preg_replace('#(</(?:' . $blocks . ')>)\s*</p>#i', '$1', $body);

			/* 首尾的空段落、<br />、空白与未闭合标签统一循环清理，直到不再变化 */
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
	 *
	 * 可选属性：
	 * open="none|all|1,3"  默认展开设置，不写时展开第一步
	 * single="true"        开启后同一组步骤同时只允许展开一个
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

		/*
		 * 解析默认展开设置 open
		 * open="none"  全部不展开
		 * open="all"   全部展开
		 * open="2"     展开第 2 步，支持逗号分隔多个，如 open="1,3"
		 * 不写时保持原有行为：只展开第一步
		 * */
		$total = count($matches);
		$open_arg = is_array($atts) && isset($atts['open']) ? strtolower(trim($atts['open'])) : '';

		if ($open_arg === 'all') {
			$open_indexes = range(1, $total);
		} elseif ($open_arg === 'none') {
			$open_indexes = [];
		} elseif ($open_arg !== '') {

			/* 指定序号：只接受 1 ~ 总数 之间的值，无效值忽略 */
			$open_indexes = [];

			foreach (explode(',', $open_arg) as $open_number) {
				$open_number = (int)trim($open_number);

				if ($open_number >= 1 && $open_number <= $total) {
					$open_indexes[] = $open_number;
				}
			}
		} else {
			$open_indexes = [1];
		}

		/*
		 * 解析单步展开设置 single
		 * single="true"（兼容 1 / yes / on）时，同一组步骤同时只允许展开一个
		 * 开启后若默认展开多个步骤（例如 open="all"），只保留第一个，保证初始状态一致
		 * */
		$single_arg = is_array($atts) && isset($atts['single']) ? strtolower(trim($atts['single'])) : '';
		$single = in_array($single_arg, array('true', '1', 'yes', 'on'), true);

		if ($single && count($open_indexes) > 1) {
			$open_indexes = array($open_indexes[0]);
		}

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

			/* 按 open 参数判断当前步骤是否默认展开 */
			$is_open = in_array($number, $open_indexes, true);
			$open_class = $is_open ? ' is-open' : '';
			$expanded = $is_open ? 'true' : 'false';

			/*
			 * 纵向编号步骤：默认展开状态由 open 参数控制
			 * 标题是可点击按钮，各步骤独立展开 / 收起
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

		/* 开启单步展开时，给容器加上标记，由前端脚本负责收起其它步骤 */
		$single_attr = $single ? ' data-single="1"' : '';

		return '<div class="theme-steps" id="' . esc_attr($id) . '"' . $single_attr . '>'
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

	/*
	 * 相册（[album] 短代码）
	 * 用法：
	 * [album]
	 * [photo src="图片地址" alt="说明"]
	 * [photo src="图片地址"]
	 * [/album]
	 * 也兼容直接按行写图片地址的写法
	 * */
	function nicen_theme_shortcode_album($atts, $content = '')
	{

		/* 相册序号，保证同一篇文章内多个相册 id 不冲突 */
		static $group = 0;

		if (empty($content)) {
			return '';
		}

		$images = [];

		/* 优先解析 [photo] 子标签 */
		preg_match_all('/\[photo\b([^\]]*)\]/i', $content, $matches, PREG_SET_ORDER);

		if (!empty($matches)) {
			foreach ($matches as $match) {
				$attr = shortcode_parse_atts($match[1]);
				$src = isset($attr['src']) ? trim($attr['src']) : '';

				if ($src === '') {
					continue;
				}

				$images[] = [
					'src' => $src,
					'alt' => isset($attr['alt']) ? $attr['alt'] : '',
				];
			}
		} else {
			/* 容错：没有 [photo] 时，把内容按行当作图片地址 */
			$lines = preg_split('/\r\n|\r|\n/', wp_strip_all_tags($content));

			foreach ($lines as $line) {
				$line = trim($line);

				if ($line !== '' && filter_var($line, FILTER_VALIDATE_URL)) {
					$images[] = ['src' => $line, 'alt' => ''];
				}
			}
		}

		/* 没有任何有效图片时不输出 */
		if (empty($images)) {
			return '';
		}

		$group++;
		$id = 'theme-album-' . $group;

		$slides = '';

		foreach ($images as $index => $image) {
			$src = esc_url($image['src']);
			$alt = $image['alt'] !== '' ? $image['alt'] : '相册图片 ' . ($index + 1);

			$slides .= '<div class="swiper-slide">'
			           . '<img class="theme-album-image" src="' . $src . '" alt="' . esc_attr($alt) . '" loading="lazy" decoding="async">'
			           . '</div>';
		}

		/* 只有一张图时不需要滑动和切换按钮 */
		$single = count($images) === 1 ? ' is-single' : '';

		/*
		 * 一行展示多张、可左右滑动切换的相册
		 * 切换按钮放在图片下方独立一排，不遮挡图片
		 * 点击图片由 album.js 用主题已引入的 Viewer 打开灯箱
		 * */
		return '<div class="theme-album' . $single . '" id="' . esc_attr($id) . '">'
		       . '<div class="swiper theme-album-swiper">'
		       . '<div class="swiper-wrapper">' . $slides . '</div>'
		       . '</div>'
		       . '<div class="theme-album-nav">'
		       . '<div class="swiper-button-prev" aria-label="上一张"></div>'
		       . '<div class="swiper-button-next" aria-label="下一张"></div>'
		       . '</div>'
		       . '</div>';
	}

	add_shortcode('album', 'nicen_theme_shortcode_album');

	/*
	 * 单独的 [photo] 标签
	 * 正常情况由 [album] 统一解析，这里只做兜底，避免短代码原样输出
	 * */
	function nicen_theme_shortcode_photo($atts, $content = '')
	{
		return '';
	}

	add_shortcode('photo', 'nicen_theme_shortcode_photo');

}

add_action('after_setup_theme', 'nicen_theme_init_shortcode'); //新增短标签处理
