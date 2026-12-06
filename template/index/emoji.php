<?php
/*
* @author 友人a丶
* @date 2022/10/17
* 表情模板
*
* 优化点：
* 1. 表情清单集中在 $emojis 中维护，渲染前统一检查图片文件是否存在，
*    缺失的文件直接跳过，避免向服务器发出 404 请求、显示破图
* 2. 图片补充 alt、宽高与 decoding 属性，避免加载时布局跳动，也方便无障碍阅读
* 3. 去掉 loading="lazy"：单张表情只有 1~2KB，且面板默认隐藏，
*    懒加载会让首次展开时出现空白，直接加载更稳妥
*/
$url = get_template_directory_uri();
$dir = get_template_directory() . '/assets/smilies/';

/* 表情清单：表情代码（即图片文件名） => 中文说明 */
$emojis = array(
    'hehe' => '呵呵',
    'haha' => '哈哈',
    'tushe' => '吐舌',
    'a' => '啊',
    'ku' => '酷',
    'nu' => '怒',
    'kaixin' => '开心',
    'han' => '汗',
    'lei' => '泪',
    'heixian' => '黑线',
    'bishi' => '鄙视',
    'bugaoxing' => '不高兴',
    'zhenbang' => '真棒',
    'qian' => '钱',
    'yiwen' => '疑问',
    'yinxian' => '阴险',
    'tu' => '吐',
    'yi' => '咦',
    'weiqv' => '委屈',
    'huaxin' => '花心',
    'hu' => '呼~~',
    'xiaoyan' => '笑眼',
    'leng' => '冷',
    'taikaixin' => '太开心',
    'huaji2' => '右滑稽',
    'huaji' => '左滑稽',
    'mianqiang' => '勉强',
    'kuanghan' => '狂汗',
    'guai' => '乖',
    'shuijiao' => '睡觉',
    'jingku' => '惊哭',
    'shengqi' => '生气',
    'jingya' => '惊讶',
    'pen' => '喷',
    'aixin' => '爱心',
    'xinsui' => '心碎',
    'meigui' => '玫瑰',
    'liwu' => '礼物',
    'caihong' => '彩虹',
    'xxyl' => '星星月亮',
    'sun' => '太阳',
    'money' => '钱币',
    'bulb' => '灯泡',
    'cup' => '茶杯',
    'cake' => '蛋糕',
    'music' => '音乐',
    'haha2' => 'haha',
    'win' => '胜利',
    'good' => '大拇指',
    'bad' => '弱',
    'ok' => 'OK',
);

/*
 * 一次性读取目录内实际存在的图片文件名
 * 后面按清单渲染时直接查表，避免逐张调用 file_exists
 * */
$files = array();

foreach ((array)glob($dir . '*.png') as $file) {
    $files[basename($file, '.png')] = true;
}
?>

<ul class="emoji-list">
    <?php foreach ($emojis as $code => $title): ?>
        <?php
        /* 图片缺失时跳过，避免请求不存在的文件导致 404 */
        if (!isset($files[$code])) {
            continue;
        }
        ?>
        <li class="smilees" title="<?php echo esc_attr($title); ?>"
            data-emoji="<?php echo esc_attr($code); ?>">
            <img src="<?php echo esc_url($url . '/assets/smilies/' . $code . '.png'); ?>"
                 alt="<?php echo esc_attr($title); ?>"
                 width="25" height="25" decoding="async">
        </li>
    <?php endforeach; ?>
</ul>
