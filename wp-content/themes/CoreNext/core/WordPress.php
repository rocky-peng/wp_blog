<?php

namespace core_next;

class WordPress
{

    static function echoJson($name, $data)
    {
        $json = json_encode($data, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
        echo "<script>let {$name} = {$json};</script>";
    }

    static function loadJS($name, $file_name, $local = true, $need = [], $footer = false)
    {
        if ($local === true) {
            $file_path = Config::$js_url . "/$file_name";
        } else {
            $file_path = $file_name;
        }
        wp_enqueue_script($name, $file_path, $need, Config::$theme_version, $footer);
    }

    static function echoJS($name, $type = 1)
    {
        $js_url = Config::$js_url . "/$name?v=" . Config::$theme_version;
        if ($type === 1) {
            echo '<script type="module" src="' . $js_url . '"></script>';
        } else {
            echo '<script type="text/javascript" src="' . $js_url . '"></script>';
        }
    }

    static function loadCss($name, $file_name, $local = true)
    {
        if ($local === true) {
            $file_path = Config::$css_url . "/$file_name";
        } else {
            $file_path = $file_name;
        }
        wp_enqueue_style($name, $file_path, [], Config::$theme_version);
    }

    static function loadElementUI()
    {
        global $core_next_set, $core_next_expand_set;
        if ($core_next_expand_set['resource_localization']) {
            $js_url = Config::$lib_url . '/element-ui/index.min.js';
            $css_url = Config::$lib_url . '/element-ui/index.min.css';
        } else {
            $cdn_name = $core_next_set['theme_cdn'];
            if ($cdn_name === 'bytedance') {
                $js_url = 'https://s2.pstatp.com/cdn/element-ui/2.15.7/index.min.js';
                $css_url = 'https://s2.pstatp.com/cdn/element-ui/2.15.7/theme-chalk/index.min.css';
            } elseif ($cdn_name === 'qiniu') {
                $js_url = 'https://cdn.staticfile.org/element-ui/2.15.12/index.min.js';
                $css_url = 'https://cdn.staticfile.org/element-ui/2.15.12/theme-chalk/index.min.css';
            } else {
                $js_url = 'https://cdn.bootcdn.net/ajax/libs/element-ui/2.15.14/index.min.js';
                $css_url = 'https://cdn.bootcdn.net/ajax/libs/element-ui/2.15.14/theme-chalk/index.min.css';
            }
        }
        wp_enqueue_script('element-ui', $js_url, [], Config::$theme_version);
        wp_enqueue_style('element-ui', $css_url, [], Config::$theme_version);
    }

    static function loadHighlight($style = 'light')
    {
        wp_enqueue_script('highlight', Config::$lib_url . "/highlight/highlight.min.js", [], Config::$theme_version);
        if ($style === 'light') {

            wp_enqueue_style('highlight', Config::$lib_url . "/highlight/style/corepress.css", [], Config::$theme_version);
        } else {
            wp_enqueue_style('highlight', Config::$lib_url . "/highlight/style/corepress-dark.css", [], Config::$theme_version);
        }
    }

    static function loadStrawberryIcon()
    {
        wp_enqueue_style('strawberry', Config::$static_url . '/lib/strawberry/style.css', [], Config::$theme_version);
    }

    static function loadJQuery()
    {
        global $core_next_set, $core_next_expand_set;
        if ($core_next_expand_set['resource_localization']) {
            $js_url = Config::$lib_url . '/jquery/jquery.min.js';
        } else {
            $cdn_name = $core_next_set['theme_cdn'];
            if ($cdn_name === 'bytedance') {
                $js_url = 'https://s2.pstatp.com/cdn/jquery/3.6.0/jquery.min.js';

            } elseif ($cdn_name === 'qiniu') {
                $js_url = 'https://cdn.staticfile.org/jquery/3.7.0/jquery.min.js';
            } else {
                $js_url = 'https://cdn.bootcdn.net/ajax/libs/jquery/3.7.1/jquery.min.js';
            }
        }
        wp_enqueue_script('core-next-jquery', $js_url, [], Config::$theme_version);
    }

    static function loadVue($ver = 2)
    {
        global $core_next_set, $core_next_expand_set;
        if ($core_next_expand_set['resource_localization']) {
            $js_url = Config::$lib_url . '/vue-lib/vue.min.js';
        } else {
            $cdn_name = $core_next_set['theme_cdn'];
            if ($cdn_name === 'bytedance') {
                $js_url = 'https://s2.pstatp.com/cdn/vue/2.6.14/vue.min.js';

            } elseif ($cdn_name === 'qiniu') {
                $js_url = 'https://cdn.staticfile.org/vue/2.7.0/vue.min.js';

            } else {
                $js_url = 'https://cdn.bootcdn.net/ajax/libs/vue/2.7.0/vue.min.js';
            }
        }

        wp_enqueue_script('vue2', $js_url, [], Config::$theme_version);
    }

    static function loadVueRouter($ver = 3)
    {
        global $core_next_set, $core_next_expand_set;
        if ($core_next_expand_set['resource_localization']) {
            $js_url = Config::$lib_url . '/vue-lib/vue-router.min.js';
        } else {
            $cdn_name = $core_next_set['theme_cdn'];
            if ($cdn_name === 'bytedance') {
                $js_url = 'https://s2.pstatp.com/cdn/vue-router/3.5.3/vue-router.min.js';

            } elseif ($cdn_name === 'qiniu') {
                $js_url = 'https://cdn.staticfile.net/vue-router/3.5.3/vue-router.min.js';

            } else {
                $js_url = 'https://cdn.bootcdn.net/ajax/libs/vue-router/3.5.3/vue-router.min.js';
            }
        }
        wp_enqueue_script('vue-router3', $js_url, [], Config::$theme_version);
    }

    static function isAdmin($user_id = 0)
    {
        if ($user_id === 0) {
            $user_id = get_current_user_id();
        }

        if (user_can($user_id, 'manage_options')) {
            return true;
        }
        return false;
    }

    static function isLogin()
    {
        global $current_user;
        if ($current_user->ID == 0) {
            return false;
        }

        return true;
    }

    static function getLoopPostList()
    {
        $post_list = [];
        if (have_posts()) {
            while (have_posts()) {
                the_post();
                $post = get_post();
                $post_list[] = self::getPostMetaData($post, false);
            }
        }

        return self::handelPostList($post_list);
    }

    static function handelPostList($post_list)
    {

        global $core_next_set;
        foreach ($post_list as &$item) {
            if ($core_next_set['post_list_url_new_window']) {
                $item['target'] = '_blank';
            } else {
                $item['target'] = '_self';
            }

            if ($core_next_set['loading_open']) {
                if ($core_next_set['loading_img'] !== 'custom') {
                    $loading_img = 'data:image/svg+xml;base64,' . base64_encode(file_get_contents(Config::$theme_dir . "/static/img/loading/" . $core_next_set['loading_img']));
                } else {
                    $loading_img = $core_next_set['loading_img_url'];
                }
                $item['loading_img'] = $loading_img;
                $item['hide_note_loading_img'] = 'true';
            } else {
                $item['hide_loading_img'] = 'true';
            }

            if ($core_next_set['close_thumbnail']) {
                $item['hide_thumbnail'] = 'true';
            }
        }

        return $post_list;
    }

    static function getPostList($paged = 1, $cat_id = 0)
    {
        $post_list = [];
        $per_page = get_option('posts_per_page');
        $sticky = get_option('sticky_posts');
        global $core_next_set;
        if ($paged === 1 && $cat_id === 0) {
            if (count($sticky) > 0) {
                $args = [
                    'post__in' => $sticky,
                    'post_type' => 'post',
                    'post_status' => array('publish'),
                ];
                $query = new \WP_Query($args);
                self::postQueryToList($query, $post_list);
            }
        }

        $args = array(
            'posts_per_page' => $per_page,
            'cat' => $cat_id,
            'paged' => $paged,
            'post_type' => 'post',
            'post_status' => array('publish'),
            'post__not_in' => $sticky,
            'category__not_in' => $core_next_set['home_post_exclude_id']
        );
        $query = new \WP_Query($args);
        self::postQueryToList($query, $post_list);

        return self::handelPostList($post_list);
    }

    static private function postQueryToList($query, &$post_list)
    {
        if ($query->have_posts()) {
            while ($query->have_posts()) {
                $query->the_post();
                $post = get_post();
                $post_list[] = self::getPostMetaData($post);
            }
        }
        wp_reset_postdata();
    }

    static function getPostMetaData($post, $show_sticky = true, $need = 'all')
    {

        if ($need === 'all') {
            $data['title'] = $post->post_title;
            $data['post_excerpt'] = self::getPostExcerpt($post);
            $data['url'] = get_the_permalink($post);
            $data['date'] = get_the_date('Y-m-d', $post);
            date_default_timezone_set('Asia/Shanghai');
            $current_date = date('Y-m-d');
            if ($data['date'] !== $current_date) {
                $data['hide_new'] = 'true';
            }
            $data['thumbnail'] = self::getThumbnail($post);
            $category_array = get_the_category($post->ID);
            $data['cat_name'] = '';

            $stickies = get_option('sticky_posts');
            $data['sticky_html'] = '';
            $data['hide_sticky'] = 'true';
            if (is_array($stickies) && $show_sticky === true) {
                $stickies = array_map('intval', $stickies);
                $is_sticky = in_array($post->ID, $stickies, true);
                if ($is_sticky) {
                    $data['hide_sticky'] = 'false';
                }
            }

            $data['views'] = '';
            if (function_exists('the_views')) {
                $data['views'] = Tools::viewsConvert(intval(get_post_meta($post->ID, 'views', true)));
            }

            foreach ($category_array as $item) {
                $data['cat_name'] = $item->name;
                $data['cat_url'] = get_category_link($item);
                break;
            }
            $author_id = get_post_field('post_author', $post);
            $author_name = get_the_author_meta('display_name', $author_id);
            $data['author_name'] = $author_name;
            $data['comment_number'] = get_comments_number($post);
            $data['post_like'] = (int)get_post_meta($post->ID, 'cp_like', true);

            $meta = Options::getPostMetaBoxOptions($post->ID);
            $data['sub_title'] = $meta['sub_title'];
            $data['sub_title_color'] = $meta['sub_title_color'];
            $data['open_sub_title_color'] = $meta['open_sub_title_color'];
            $data['hide_sub_title'] = 'true';
            $data['hide_title_color'] = 'true';
            $data['hide_title_default'] = 'true';
            if ($data['open_sub_title_color']) {
                $data['hide_title_color'] = 'false';
            } else {
                $data['hide_title_default'] = 'false';
            }
            if (strlen($data['sub_title']) > 0) {
                $data['hide_sub_title'] = 'false';
            }

        } else {
            $data['title'] = $post->post_title;
            $data['url'] = get_the_permalink($post);
            $data['date'] = get_the_date('Y-m-d', $post);
            if (in_array('post_excerpt', $need)) {
                $data['post_excerpt'] = self::getPostExcerpt($post);
            }
            if (in_array('thumbnail', $need)) {
                $data['thumbnail'] = self::getThumbnail($post);
            }
            if (in_array('views', $need)) {
                if (function_exists('the_views')) {
                    $data['views'] = Tools::viewsConvert(intval(get_post_meta($post->ID, 'views', true)));
                }
            }
        }

        return $data;
    }

    static function getWidgetPostMetaData($post)
    {
        $data['title'] = $post->post_title;
        $data['url'] = get_the_permalink($post);
        $data['thumbnail'] = self::getThumbnail($post);
        $category_array = get_the_category($post->ID);
        foreach ($category_array as $item) {
            $data['cat_name'] = $item->name;
            $data['cat_url'] = get_category_link($item);
            break;
        }

        return $data;
    }

    static function getThumbnail($post)
    {
        global $core_next_set, $core_next_expand_set;
        $thumbnail = $core_next_set['default_thumbnail'];
        //设置URL地址为最高优先级
        $meta_box = Options::getPostMetaBoxOptions($post->ID);
        if ($meta_box['custom_thumbnail'] !== '') {
            if ($core_next_expand_set['custom_thumbnail_replace_enabled']) {
                $meta_box['custom_thumbnail'] = str_replace(
                    $core_next_expand_set['custom_thumbnail_search'],
                    $core_next_expand_set['custom_thumbnail_replace'],
                    $meta_box['custom_thumbnail']
                );
            }
            return Theme::handleRandomThumbnailOne($meta_box['custom_thumbnail']);
        }
        if (has_post_thumbnail($post)) {
            $set_thumbnail = get_the_post_thumbnail_url($post, 'full');
            if ($set_thumbnail !== false) {
                return Theme::handleRandomThumbnailOne($set_thumbnail);
            }
        }
        $preg = '/<img[^>]+src="([^"]+)"/i';
        preg_match($preg, $post->post_content, $imgArr);
        if (count($imgArr) != 0) {
            $thumbnail = $imgArr[1];

            return Theme::handleRandomThumbnailOne($thumbnail);
        }

        return Theme::handleRandomThumbnailOne($thumbnail);
    }

    static function getPostExcerpt($post)
    {
        global $core_next_set;
        if ($core_next_set['post_excerpt_len'] == 0) {
            return '';
        }
        $len = $core_next_set['post_excerpt_len'];
        $post_excerpt = $post->post_excerpt;
        if (strlen($post_excerpt) == 0) {
            $content = do_shortcode($post->post_content);
            $re_text = mb_strimwidth(strip_tags(apply_filters('the_content', $content)), 0, $len, "……");
            if (has_shortcode($content, 'pwdshow')) {
                $re_text = '内容已加密';
            }
            if (post_password_required($post)) {
                $re_text = '内容已加密，请输入密码以后查看';
            }

            return $re_text;
        } else {
            return $post_excerpt;
        }
    }

    static function handleExcerpt($post)
    {
        global $set;
        $postitem['post_meta'] = json_decode(get_post_meta($post->ID, 'corepress_post_meta', true), true);
        if ($postitem['post_meta']['closesummary'] == 1) {
            $postitem['content'] == '';
        } else {
            if (has_excerpt($post)) {
                $postitem['content'] = get_the_excerpt($post);
                if (strlen(preg_replace("/[\s]{2,}/", "", $postitem['content'])) == 0) {
                    $postitem['content'] = mb_strimwidth(strip_tags(apply_filters('the_content', $post->post_content)), 0, $set['routine']['summary_lenth'], "……");
                }
            } else {
                $postitem['content'] = mb_strimwidth(strip_tags(apply_filters('the_content', $post->post_content)), 0, $set['routine']['summary_lenth'], "……");
            }
        }

        if (has_shortcode($postitem['content'], 'pwdshow')) {
            $postitem['content'] = '内容已加密';
        }
        if (post_password_required()) {
            $postitem['content'] = '内容已加密，请输入密码以后查看';
        }

        return $postitem['content'];
    }


    static function getSideBarHtml($name)
    {
        ob_start(); // 开始输出缓存
        dynamic_sidebar($name); // 显示小工具

        return ob_get_clean(); // 将小工具存入变量$sidebar中
    }

    static function hasMenu($menu_name)
    {
        $locations = get_nav_menu_locations();
        if (!isset($locations[$menu_name])) {
            return false;
        }
        $menu = wp_get_nav_menu_object($locations[$menu_name]);

        return $menu !== false;
    }

    static function getMenuArray($menu_name)
    {
        $locations = get_nav_menu_locations();
        $menu = wp_get_nav_menu_object($locations[$menu_name]);
        $menu_list = wp_get_nav_menu_items($menu->term_id);
        $menu = [];
        if (!is_array($menu_list)) {
            return [];
        }
        foreach ($menu_list as $menu_item) {
            $_item['id'] = $menu_item->ID;
            $_item['title'] = $menu_item->title;
            $_item['url'] = $menu_item->url;
            $_item['parent_id'] = (int)$menu_item->menu_item_parent;
            $menu[] = $_item;
        }

        return $menu;
    }

    static function menuArrayToHtml($menu_name)
    {
        $menu_array = self::getMenuArray($menu_name);
        $html_str = '';
        foreach ($menu_array as $item) {
            if ($item['parent_id'] === 0) {
                $html_str .= '<div><a href="' . $item['url'] . '" target="_blank">' . $item['title'] . '</a></div>';
            }
        }

        return $html_str;
    }

    function getBreadcrumb()
    {
        echo '<span class="corepress-crumbs-ul">';
        if (!is_home()) {
            echo '<li><a href="';
            echo get_option('home');
            echo '">';
            echo '<i class="fas fa-home"></i> 主页';
            echo "</a></li>";
            if (is_category() || is_single()) {
                echo '<li>';
                the_category(' </li><li> ');
                if (is_single()) {
                    echo "</li>";
                }
            } elseif (is_page()) {
                echo '<li>';
                echo the_title();
                echo '</li>';
            }
        } elseif (is_tag()) {
            single_tag_title();
        } elseif (is_day()) {
            echo "<li>Archive for ";
            the_time('F jS, Y');
            echo '</li>';
        } elseif (is_month()) {
            echo "<li>Archive for ";
            the_time('F, Y');
            echo '</li>';
        } elseif (is_year()) {
            echo "<li>Archive for ";
            the_time('Y');
            echo '</li>';
        } elseif (is_author()) {
            echo "<li>Author Archive";
            echo '</li>';
        } elseif (isset($_GET['paged']) && !empty($_GET['paged'])) {
            echo "<li>Blog Archives";
            echo '</li>';
        } elseif (is_search()) {
            echo "<li>Search Results";
            echo '</li>';
        }
        echo '</span>';
    }

    static function getCrumbsList()
    {
        $list = [];
        //home
        $item['name'] = '主页';
        $item['url'] = get_home_url();
        $list[] = $item;
        //二级
        $post_type = get_post_type();

        if (is_singular('post')) {
            $category_array = get_the_category();
            foreach ($category_array as $_item) {
                $item['name'] = $_item->name;
                $item['url'] = get_category_link($_item);
                break;
            }
            $list[] = $item;
        } else
            if (is_singular()) {
                // 获取当前文章的分类法
                $taxonomies = get_object_taxonomies($post_type, 'objects');

                if (!empty($taxonomies)) {
                    foreach ($taxonomies as $taxonomy) {
                        // 获取当前文章的分类
                        $terms = get_the_terms(get_the_ID(), $taxonomy->name);
                        if (!empty($terms) && !is_wp_error($terms)) {
                            // 获取第一个分类
                            $term = $terms[0];

                            // 添加自定义分类的面包屑
                            $item['name'] = $term->name;
                            $item['url'] = get_term_link($term);
                            $list[] = $item;
                            // 只需要第一个分类，跳出循环
                            break;
                        }
                    }
                }
            }

        return $list;
    }

    static function getCommentsList($post_id, $page = 1, $comments_per_page = 10, $mail = '')
    {
        if (!is_numeric($post_id) || !is_numeric($page)) {
            return '参数错误';
        }
        // 设置评论参数

        // 获取所有评论
        $all_comments = get_comments(
            [
                'post_id' => $post_id,
                'status' => 'approve',
            ]
        );
        //获取顶级评论
        $top_comments = [];
        foreach ($all_comments as $comment) {
            if ($comment->comment_parent == 0) {
                $top_comments[] = $comment;
            }
        }
        //分页
        $start_number = ($page - 1) * $comments_per_page;
        $i = 0;
        $need_top_comments = [];
        foreach ($top_comments as $comment) {
            if ($i >= $start_number && $i < $start_number + $comments_per_page) {
                $need_top_comments[] = self::getCommentMeta($comment);
            }
            $i++;
        }
        foreach ($need_top_comments as &$comment) {
            $children = self::handleCommentList($all_comments, $comment['id']);
            $comment['children'] = $children;
        }


        $data['list'] = $need_top_comments;
        $data['page_count'] = ceil(count($top_comments) / $comments_per_page);


        if ($mail !== '') {
            //获取当前用户未审核评论
            $user_comments = get_comments(
                [
                    'post_id' => $post_id,
                    'status' => 'hold'
                ]
            );
            foreach ($user_comments as $_comment) {
                if ($_comment->comment_author_email == $mail) {
                    $item_comment = self::getCommentMeta($_comment);
                    $item_comment['content'] = '<b>您的评论审核中</b>(如果您是回复的评论，也展示在评论顶部。审核后会出现在正确的位置)';
                    array_unshift($data['list'], $item_comment);
                }
            }
        }

        return $data;
    }

    static private function handleCommentList($all_comment, $comment_id)
    {
        $list = [];
        foreach ($all_comment as $comment) {
            if ($comment->comment_parent == $comment_id) {
                $list[] = self::getCommentMeta($comment);
                $list = array_merge($list, self::handleCommentList($all_comment, $comment->comment_ID));
            }
        }

        return $list;
    }


    static function getCommentMeta($comment, $need_ua = true)
    {
        global $core_next_set;
        $_item['id'] = $comment->comment_ID;
        $_item['author'] = $comment->comment_author;
        $_item['content'] = apply_filters('comment_text', $comment->comment_content);
        if ($core_next_set['open_ua_parser'] && $need_ua === true) {
            $_item['content'] = '<div class="core-next-ua">' . $comment->comment_agent . '</div>' . $_item['content'];
        }
        $_item['date'] = $comment->comment_date;
        $_item['avatar'] = Theme::getUserAvatar($comment->comment_author_email);
        $_item['admin'] = 0;
        $user_id = $comment->user_id;
        $mail = $comment->comment_author_email;
        if ($user_id != 0) {
            if (user_can($user_id, 'administrator')) {
                $_item['admin'] = 1;
            }
            $_item['author_url'] = get_author_posts_url($user_id);
        } else {
            $_item['author_url'] = '';
        }
        $_item['mail'] = $mail;
        $_item['ip_data'] = [];
        if ($core_next_set['comment_location_open'] && $core_next_set['comment_location_show']) {
            $ip_info = get_comment_meta($_item['id'], 'core_ip_place', true);
            if (!empty($ip_info)) {
                if (in_array('国家', $core_next_set['comment_location_show_type'])) {
                    $_item['ip_data']['country'] = $ip_info['country'];
                }
                if (in_array('省份', $core_next_set['comment_location_show_type'])) {
                    $_item['ip_data']['province'] = $ip_info['province'];
                }
                if (in_array('城市', $core_next_set['comment_location_show_type'])) {
                    $_item['ip_data']['city'] = $ip_info['city'];
                }
                if (in_array('运营商', $core_next_set['comment_location_show_type'])) {
                    $_item['ip_data']['operator'] = $ip_info['operator'];
                }
            }
        }
        if ($core_next_set['open_user_website_url']) {
            if ($user_id != 0) {
                $_item['website_url'] = get_user_meta($user_id, 'author_url', true);
            } else {
                $_item['website_url'] = $comment->comment_author_url;
            }
        }

        return $_item;
    }

    static function getCatList()
    {
        $categories = get_categories();
        $cat_list = [];
        foreach ($categories as $category) {
            $_data['name'] = $category->name;
            $_data['id'] = $category->term_id;
            $_data['count'] = $category->count;
            $cat_list[] = $_data;
        }

        return $cat_list;
    }

    static function getCatInfoList($ids = [])
    {
        $cat_list = self::getCatList();
        $list = [];
        foreach ($ids as $item) {
            foreach ($cat_list as $cat_info_item) {
                if ($cat_info_item['id'] === $item) {
                    $cat_info_item['paged'] = 0;
                    $list[] = $cat_info_item;
                    break;
                }
            }
        }

        return $list;
    }

    static function getShortcodeCount($shortcode, $post_content)
    {
        $pattern = get_shortcode_regex(array($shortcode));
        preg_match_all('/' . $pattern . '/', $post_content, $matches);

        return count($matches[0]);
    }

    static function getShortcodeContent($name, $index, $post_content)
    {
        preg_match_all('/\[' . $name . '(.*?)\](.*?)\[\/' . $name . '\]/s', $post_content, $matches);

        // 获取第二个 my_shortcode 短代码里面包裹的内容

        return $matches[2][$index];
    }

    static function parseShortcodebak($shortcode_name, $shortcode_content)
    {
        // 定义正则表达式匹配模式
        $pattern = '/\[' . $shortcode_name . '\s+(.*?)\](.*?)\[\/' . $shortcode_name . '\]/s';

        // 匹配短代码，获取属性和内容
        preg_match($pattern, $shortcode_content, $matches);

        // 获取属性和内容
        $attrs = $matches[1];
        $content = $matches[2];

        // 解析属性，将属性和属性值存储到关联数组中
        $attr_pairs = explode(' ', $attrs);
        $attr_array = array();

        foreach ($attr_pairs as $pair) {
            $parts = explode('=', $pair);
            if (count($parts) == 2) {
                $attr_array[$parts[0]] = str_replace('"', '', $parts[1]);
            }
        }

        // 返回属性和内容
        return array(
            'attrs' => $attr_array,
            'content' => $content
        );
    }

    static function parseShortcode($shortcode_name, $content, $index)
    {
        // 定义正则表达式匹配模式
        $pattern = '/\[' . $shortcode_name . '\s+(.*?)\](.*?)\[\/' . $shortcode_name . '\]/s';

        // 匹配所有短代码，获取属性和内容
        preg_match_all($pattern, $content, $matches);

        // 获取指定序号的短代码内容
        $shortcode_content = $matches[0][$index];

        // 获取属性和内容
        preg_match($pattern, $shortcode_content, $matches);
        $attrs = $matches[1];
        $content = $matches[2];

        // 解析属性，将属性和属性值存储到关联数组中
        $attr_pairs = explode(' ', $attrs);
        $attr_array = array();

        foreach ($attr_pairs as $pair) {
            $parts = explode('=', $pair);
            if (count($parts) == 2) {
                $attr_array[$parts[0]] = str_replace('"', '', $parts[1]);
            }
        }

        // 返回属性和内容
        return array(
            'attrs' => $attr_array,
            'content' => $content
        );
    }

    static function getArchiveTitle()
    {
        $title = get_the_archive_title();
        $title = str_replace('<span class="page-title-archive">', '', $title);
        $title = str_replace('<span class="page-title-category">', '', $title);
        $title = str_replace('<span class="page-title-tag">', '', $title);
        $title = str_replace('<span>', '', $title);

        return str_replace('</span>', '', $title);
    }

    static function commentKeyWordApprove($content)
    {
        global $core_next_set;
        $word = $core_next_set['comment_approve_word'];
        if ($word == '') {
            return false;

        }
        if (strpos($word, "\n") !== false) {
            $key_arr = explode("\n", $word);
        } else {
            $key_arr[] = $word;
        }

        foreach ($key_arr as $keyword) {
            if (stripos($content, $keyword) !== false) {
                return true;
            }
        }

        return false;
    }

    static function commentKeyWordBan($content)
    {
        global $core_next_set;
        $word = $core_next_set['comment_blacklist'];
        if ($word == '') {
            return false;

        }
        if (strpos($word, "\n") !== false) {
            $key_arr = explode("\n", $word);
        } else {
            $key_arr[] = $word;
        }
        foreach ($key_arr as $keyword) {
            if (stripos($content, $keyword) !== false) {
                return true;
            }
        }

        return false;
    }

    static function getUserLatestPosts($user_id, $post_count = 5)
    {
        $args = array(
            'author' => $user_id,
            'posts_per_page' => $post_count,
            'order' => 'DESC',
            'orderby' => 'date'
        );

        return get_posts($args);
    }

    static function getCommentCount($user_id)
    {
        return get_comments(array(
            'user_id' => $user_id,
            'count' => true // 只获取评论数
        ));
    }

    static function getUserDisplayName($user_id = null)
    {
        if ($user_id === null) {
            $user_id = get_post_field('post_author', get_the_ID());
        }
        $user = get_user_by('ID', $user_id);

        return $user->display_name;
    }

    static function getUserMail($id = null)
    {
        if ($id === null) {
            $user_id = get_current_user_id();
        } else {
            $user_id = $id;
        }
        $user = get_user_by('ID', $user_id);

        return $user->user_email;
    }

    static function postCommentHaveMail($mail, $post_id)
    {
        global $wpdb;
        $query = "SELECT `comment_ID` FROM {$wpdb->comments} WHERE `comment_post_ID`={$post_id} and `comment_approved`='1' and `comment_author_email`='{$mail}' LIMIT 1";

        return $wpdb->get_results($query) !== [];
    }

    static function handleTitle($site_name, $sub_title)
    {
        global $core_next_set;
        $delimiter = $core_next_set['seo_title_delimiter'];
        $del_space = $core_next_set['seo_title_delimiter_del_space'];
        if ($del_space) {
            return "$site_name$delimiter$sub_title";
        } else {
            return "$site_name $delimiter $sub_title";
        }
    }

    static function getPostListByCatID($cat_id, $count, $need = 'all')
    {
        $args = array(
            'category' => $cat_id,
            'posts_per_page' => $count,
        );
        $posts = get_posts($args);
        $post_list = [];
        foreach ($posts as $item) {
            $post_list[] = self::getPostMetaData($item, true, $need);
        }
        $post_list = Theme::handleRandomThumbnail($post_list);
        wp_reset_postdata();

        return $post_list;
    }

    static function getUserPostMeta($post)
    {
        $data['title'] = $post->post_title;
        $data['url'] = get_the_permalink($post);

        return $data;
    }

    static function getUserCommentMeta($comment)
    {
        $data['content'] = apply_filters('comment_text', $comment->comment_content);
        $data['post_id'] = $comment->comment_post_ID;

        return $data;
    }

    static function getAuthorActivity($number, $user_id)
    {
        $need_number = ceil($number / 2);
        $comments_query = new \WP_Comment_Query;
        $latest_comments = $comments_query->query(array(
            'number' => $need_number,
            'status' => 'approve',
            'user_id' => $user_id
        ));

        $comments_data = [];
        foreach ($latest_comments as $comment) {
            $post_id = $comment->comment_post_ID;
            $comments_data[] = array(
                'type' => 'comment',
                'date' => strtotime(get_comment_date('Y-m-d H:i:s', $comment->comment_ID)),
                'content' => wp_kses_post($comment->comment_content),
                'post_title' => get_the_title($post_id),
                'post_url' => get_permalink($post_id)
            );
        }

        $latest_posts_args = array(
            'posts_per_page' => $need_number,
            'post_status' => 'publish',
            'orderby' => 'date',
            'author' => $user_id,
        );

        $latest_posts = new \WP_Query($latest_posts_args);
        $post_data = array();
        while ($latest_posts->have_posts()) : $latest_posts->the_post();
            $post_data[] = array(
                'type' => 'post',
                'date' => get_the_time('U'),
                'post_title' => get_the_title(),
                'post_url' => get_permalink(),
            );
        endwhile;
        wp_reset_postdata();
        $all_data = array_merge($comments_data, $post_data);
        usort($all_data, function ($a, $b) {
            $date1 = \DateTime::createFromFormat('U', $a['date']);
            $date2 = \DateTime::createFromFormat('U', $b['date']);
            // 比较日期时间对象并返回结果
            if ($date1 < $date2) {
                return 1;
            } elseif ($date1 > $date2) {
                return -1;
            } else {
                return 0;
            }
        });

        return $all_data;
    }

    static function getPostListLite($cate_id, $count)
    {
        $args = array(
            'category' => $cate_id,
            'posts_per_page' => $count,
        );
        $posts = get_posts($args);
        $post_list = [];
        foreach ($posts as $post) {
            $data['title'] = $post->post_title;
            $data['url'] = get_the_permalink($post);
            $data['date'] = get_the_date('Y-m-d', $post);
            $post_list[] = $data;
        }
        wp_reset_postdata();

        return $post_list;
    }

    static function getPostListCustom(
        $cate_id, $paged, $page_size, $show_sticky = false, $need = [
        'title',
        'url'
    ],  $exclude_id = []
    )
    {
        $post_list = [];
        $sticky = get_option('sticky_posts');
        if ($show_sticky && $paged === 1 && $cate_id === 0) {
            if (count($sticky) > 0) {
                $args = [
                    'post__in' => $sticky,
                    'post_type' => 'post',
                    'post_status' => 'publish',
                ];
                $query = new \WP_Query($args);
                while ($query->have_posts()) : $query->the_post();
                    $_item = self::getPostMetaDataCustom(get_post(), $need);
                    $post_list[] = $_item;
                endwhile;
                wp_reset_postdata();
            }
        }

        $args = array(
            'cat' => $cate_id,
            'posts_per_page' => $page_size,
            'paged' => $paged,
            'post_status' => 'publish',
            'post__not_in' => $sticky,
            'category__not_in' => $exclude_id
        );

        $query = new \WP_Query($args);
        while ($query->have_posts()) : $query->the_post();
            $_item = self::getPostMetaDataCustom(get_post(), $need);
            $_item['hide_sticky'] = 'true';
            $post_list[] = $_item;
        endwhile;
        wp_reset_postdata();

        return $post_list;
    }

    static function getPostMetaDataCustom($post, $need = ['title', 'url', 'date'])
    {
        $data = [];
        if (in_array('title', $need)) {
            $data['title'] = $post->post_title;
        }
        if (in_array('url', $need)) {
            $data['url'] = get_the_permalink($post);
        }
        if (in_array('date', $need)) {
            $data['date'] = get_the_date('Y-m-d', $post);
        }
        if (in_array('post_excerpt', $need)) {
            $data['post_excerpt'] = self::getPostExcerpt($post);
        }
        if (in_array('thumbnail', $need)) {
            $data['thumbnail'] = self::getThumbnail($post);
        }

        if (in_array('cate', $need)) {
            $category_array = get_the_category($post->ID);
            foreach ($category_array as $item) {
                $data['cate_name'] = $item->name;
                $data['cate_url'] = get_category_link($item);
                break;
            }
        }

        if (in_array('author_name', $need)) {
            $author_id = $post->post_author;
            $author_name = get_the_author_meta('display_name', $author_id);
            $data['author_name'] = $author_name;
        }
        if (in_array('author_avatar', $need)) {
            $author_id = $post->post_author;
            $user_info = get_userdata($author_id);
            $data['author_avatar'] = Theme::getUserAvatar($user_info->user_email);
        }
        if (in_array('views', $need)) {
            $data['views'] = 0;
            if (function_exists('the_views')) {
                $data['views'] = Tools::viewsConvert(intval(get_post_meta($post->ID, 'views', true)));
            }
        }
        if (in_array('hide_new', $need)) {
            $current_date = date('Y-m-d');
            $date = get_the_date('Y-m-d', $post);
            if ($date !== $current_date) {
                $data['hide_new'] = 'true';
            }
        }

        if (in_array('post_like', $need)) {
            $data['post_like'] = (int)get_post_meta($post->ID, 'cp_like', true);
        }
        if (in_array('comment_number', $need)) {
            $data['comment_number'] = get_comments_number($post);
        }
        if (in_array('sub_title', $need)) {
            $meta = Options::getPostMetaBoxOptions($post->ID);
            $data['sub_title'] = $meta['sub_title'];
            $data['sub_title_color'] = $meta['sub_title_color'];
            $data['open_sub_title_color'] = $meta['open_sub_title_color'];
            $data['hide_sub_title'] = 'true';
            $data['hide_title_color'] = 'true';
            $data['hide_title_default'] = 'true';
            if ($data['open_sub_title_color']) {
                $data['hide_title_color'] = 'false';
            } else {
                $data['hide_title_default'] = 'false';
            }
            if (strlen($data['sub_title']) > 0) {
                $data['hide_sub_title'] = 'false';
            }
        }

        return $data;
    }

    static function getArchivePostListDefaultPageCount($page_size = 20)
    {
        // 设置查询参数
        $args = array(
            'post_type' => 'post',  // 查询文章类型
            'posts_per_page' => $page_size,  // 每页显示的文章数
            'post_status' => 'publish',  // 只查询已发布的文章
        );
        // 执行查询
        $query = new \WP_Query($args);
        // 获取总页数
        $total_pages = $query->max_num_pages;

        return $total_pages;  // 返回总页数
    }

    static function getArchivePostListDefault($page = 1, $page_size = 20)
    {
        // 设置查询参数
        $args = array(
            'post_type' => 'post',  // 查询文章类型
            'posts_per_page' => $page_size,  // 每页显示的文章数
            'paged' => $page,  // 当前页
            'post_status' => 'publish',  // 只查询已发布的文章
        );

        // 执行查询
        $query = new \WP_Query($args);

        // 检查是否有文章
        if ($query->have_posts()) {
            $posts_data = array();

            // 遍历文章
            while ($query->have_posts()) {
                $query->the_post();

                // 获取文章标题、URL
                $post_title = get_the_title();
                $post_url = get_permalink();

                // 获取第一个分类
                $categories = get_the_category();
                $category_name = '';
                $category_url = '';
                $date = get_the_date('Y-m-d');
                $comment_count = get_comment_count(get_the_ID())['approved'];
                // 确保至少有一个分类
                if (!empty($categories)) {
                    $category_name = $categories[0]->name;
                    $category_url = get_category_link($categories[0]->term_id);
                }

                // 将文章数据存入数组
                $posts_data[] = [
                    'title' => $post_title,
                    'url' => $post_url,
                    'cate' => $category_name,
                    'cate_url' => $category_url,
                    'date' => $date,
                    'comment' => $comment_count,
                ];
            }
            // 重置文章数据
            wp_reset_postdata();

            return $posts_data;  // 返回查询结果
        } else {
            return [];  // 没有找到文章，返回空数组
        }
    }

    static function getArchivePostList($page)
    {
        $current_page = $page;
        $posts_per_page = 6; // 每页显示3个月

        // 获取所有文章
        $args = array(
            'post_type' => 'post',
            'posts_per_page' => -1, // 获取所有文章
            'orderby' => 'date',
            'order' => 'DESC',
        );

        $query = new \WP_Query($args);

        $posts_by_year_month = array();

        if ($query->have_posts()) {
            while ($query->have_posts()) {
                $query->the_post();

                $post_date = get_the_date('Y-m-d');
                $post_year = get_the_date('Y');
                $post_month = get_the_date('m');
                $post_title = get_the_title();
                $post_url = get_permalink();
                $post_author = get_the_author_meta('display_name');

                $year_month_key = $post_year . '-' . $post_month;
                $date_key = $post_date;

                if (!isset($posts_by_year_month[$year_month_key])) {
                    $posts_by_year_month[$year_month_key] = array(
                        'year' => $post_year,
                        'date' => $post_month,
                        'list' => array(),
                    );
                }

                if (!isset($posts_by_year_month[$year_month_key]['list'][$date_key])) {
                    $posts_by_year_month[$year_month_key]['list'][$date_key] = array(
                        'time' => $date_key,
                        'post_list' => array(),
                    );
                }

                $posts_by_year_month[$year_month_key]['list'][$date_key]['post_list'][] = array(
                    'title' => $post_title,
                    'url' => $post_url,
                    'post_author' => $post_author
                );
            }
        }

        wp_reset_postdata();

// 获取所有年份和月份的键
        $all_year_month_keys = array_keys($posts_by_year_month);
        $total_year_months = count($all_year_month_keys);
        $total_pages = ceil($total_year_months / $posts_per_page);

// 计算当前页的起始和结束年份和月份
        $start_year_month_index = ($current_page - 1) * $posts_per_page;
        $end_year_month_index = $start_year_month_index + $posts_per_page - 1;

// 获取当前页的年份和月份
        $current_page_year_months = array_slice($all_year_month_keys, $start_year_month_index, $posts_per_page);

// 构建当前页的JSON结构
        $current_page_data = array();
        foreach ($current_page_year_months as $year_month_key) {
            $year_month_data = $posts_by_year_month[$year_month_key];
            $year_month_data['list'] = array_values($year_month_data['list']); // 重新索引日期数组
            $current_page_data[] = $year_month_data;
        }

// 构建最终的JSON结构
        $result = array(
            'total' => $total_year_months,
            'total_pages' => $total_pages,
            'current_page' => $current_page,
            'list' => $current_page_data,
        );

        wp_reset_postdata();

        return $result;
    }

    static function getSitePostCount($type)
    {
        global $wpdb;
        if ($type === 'month') {
            $month_count = $wpdb->get_var($wpdb->prepare(
                "SELECT COUNT(*) FROM $wpdb->posts WHERE post_type = 'post' AND post_status = 'publish' AND MONTH(post_date) = %d AND YEAR(post_date) = %d",
                date('m'),  // 当前月份
                date('Y')   // 当前年份
            ));

            return $month_count;
        } elseif ($type === 'year') {
            $year_count = $wpdb->get_var($wpdb->prepare(
                "SELECT COUNT(*) FROM $wpdb->posts WHERE post_type = 'post' AND post_status = 'publish' AND YEAR(post_date) = %d", date('Y')   // 当前年份
            ));

            return $year_count;
        } elseif ($type == 'all') {
            $total_count = $wpdb->get_var(
                "SELECT COUNT(*) FROM $wpdb->posts WHERE post_type = 'post' AND post_status = 'publish'"
            );

            return $total_count;
        }

        return 0;
    }

    static function getTotalViewCount()
    {
        global $wpdb;
        if (!function_exists('the_views')) {
            return false;
        } else {
            $sql = "
    SELECT SUM(pm.meta_value)
    FROM $wpdb->postmeta pm
    INNER JOIN $wpdb->posts p ON p.ID = pm.post_id
    WHERE pm.meta_key = 'views'
    AND p.post_type = 'post'
";

            return $wpdb->get_var($sql);
        }
    }

    static function getTotalCommentCount()
    {
        global $wpdb;
        $total_comments = $wpdb->get_var("
    SELECT COUNT(*)
    FROM $wpdb->comments c
    INNER JOIN $wpdb->posts p ON p.ID = c.comment_post_ID
    WHERE c.comment_approved = 1  
");

        return $total_comments;
    }

    static function get1YearPostCount()
    {
        global $wpdb;

        // 获取当前日期和一年前的日期
        $current_date = date('Y-m-d'); // 当前日期
        $last_year_date = date('Y-01-01', strtotime('-1 year')); // 一年前的第一天（按年）

        // 查询近一年每个月的文章发布数量
        $results = $wpdb->get_results("
        SELECT DATE_FORMAT(post_date, '%Y-%m') AS month, COUNT(ID) AS post_count
        FROM $wpdb->posts
        WHERE post_type = 'post'
        AND post_status = 'publish'
        AND post_date >= '$last_year_date'
        AND post_date <= '$current_date'
        GROUP BY month
        ORDER BY month ASC
    ");

        // 将查询结果存储到数组中
        $post_counts = [];
        foreach ($results as $result) {
            $post_counts[$result->month] = (int)$result->post_count;
        }

        // 如果某个月没有文章，补充为 0
        $start_date = new \DateTime($last_year_date);
        $end_date = new \DateTime($current_date);

        // 确保是从过去一年到现在的每个月都有数据
        while ($start_date <= $end_date) {
            $month = $start_date->format('Y-m');
            if (!isset($post_counts[$month])) {
                $post_counts[$month] = 0;
            }
            $start_date->modify('+1 month');
        }

        // 按照月份从小到大排序，确保输出顺序正确
        ksort($post_counts);

        return $post_counts;
    }

    static function getTopCategoriesByPostCount($count = 6)
    {
        global $wpdb;
        $results = $wpdb->get_results("
    SELECT t.term_id, t.name, COUNT(p.ID) AS post_count
    FROM $wpdb->terms t
    INNER JOIN $wpdb->term_taxonomy tt ON tt.term_id = t.term_id
    INNER JOIN $wpdb->term_relationships tr ON tr.term_taxonomy_id = tt.term_taxonomy_id
    INNER JOIN $wpdb->posts p ON p.ID = tr.object_id
    WHERE tt.taxonomy = 'category'
    AND p.post_type = 'post'
    AND p.post_status = 'publish'
    GROUP BY t.term_id
    ORDER BY post_count DESC
    LIMIT $count
");
        $category_data = [];

        if ($results) {
            foreach ($results as $result) {
                $category_link = get_category_link($result->term_id);
                $category_data[] = [
                    'name' => $result->name,
                    'category_link' => $category_link,
                    'post_count' => (int)$result->post_count
                ];
            }
        } else {
            $category_data = []; // 如果没有查询到结果，返回空数组
        }

        return $category_data;
    }


    static function downloadAndUploadImage($external_image_url, $file_name) {
        // 使用 wp_remote_get 下载外部图片
        $response = wp_remote_get($external_image_url);
        if (is_wp_error($response)) {
            return false;
        }

        // 可选：检查 HTTP 状态码
        $response_code = wp_remote_retrieve_response_code($response);
        if ($response_code !== 200) {
            return false;
        }

        $image_content = wp_remote_retrieve_body($response);
        // 先创建临时文件（扩展名暂时保留，但不影响类型判断）
        $temp_original = tempnam(sys_get_temp_dir(), 'wp') . '.' . pathinfo($file_name, PATHINFO_EXTENSION);
        file_put_contents($temp_original, $image_content);

        // ✅ 使用 getimagesize() 判断真实图像类型（无需 exif 扩展）
        $image_info = getimagesize($temp_original);
        if ($image_info === false) {
            unlink($temp_original);
            return false; // 无效图像
        }

        $type = $image_info[2]; // IMAGETYPE_PNG, IMAGETYPE_JPEG 等
        if ($type === IMAGETYPE_PNG) {
            $original_ext = 'png';
        } elseif ($type === IMAGETYPE_JPEG) {
            $original_ext = 'jpg';
        } else {
            unlink($temp_original);
            return false; // 不支持的格式
        }

        // 检查 WebP 支持
        if (!function_exists('imagewebp')) {
            unlink($temp_original);
            return false;
        }

        // 创建图像资源
        $source = null;
        if ($original_ext === 'png') {
            $source = @imagecreatefrompng($temp_original);
            if ($source) {
                imagealphablending($source, true);
                imagesavealpha($source, true);
            }
        } elseif ($original_ext === 'jpg') {
            $source = @imagecreatefromjpeg($temp_original);
        }

        if (!$source) {
            unlink($temp_original);
            return false;
        }

        // 获取原始尺寸
        $original_width = imagesx($source);
        $original_height = imagesy($source);
        $target_width = 960;
        $target_height = 600;

        // 计算缩放比例
        $ratio = min($target_width / $original_width, $target_height / $original_height);
        $new_width = ceil($original_width * $ratio);
        $new_height = ceil($original_height * $ratio);

        // 创建缩放图像
        $resized = imagecreatetruecolor($new_width, $new_height);
        if ($original_ext === 'png') {
            imagealphablending($resized, false);
            imagesavealpha($resized, true);
        }
        imagecopyresampled($resized, $source, 0, 0, 0, 0, $new_width, $new_height, $original_width, $original_height);
        imagedestroy($source);

        // 保存为 WebP
        $webp_file = tempnam(sys_get_temp_dir(), 'wp') . '.webp';
        $success = imagewebp($resized, $webp_file, 90);
        imagedestroy($resized);
        unlink($temp_original);

        if (!$success || !file_exists($webp_file)) {
            if (file_exists($webp_file)) {
                unlink($webp_file);
            }
            return false;
        }

        // 上传到 WordPress 媒体库
        $webp_content = file_get_contents($webp_file);
        $upload = wp_upload_bits(basename($webp_file), null, $webp_content);

        if (!empty($upload['error'])) {
            unlink($webp_file);
            return false;
        }

        // 插入附件
        $attachment = array(
            'guid'           => $upload['url'],
            'post_mime_type' => 'image/webp',
            'post_title'     => sanitize_title(pathinfo($file_name, PATHINFO_FILENAME)),
            'post_content'   => '',
            'post_status'    => 'inherit'
        );

        $attach_id = wp_insert_attachment($attachment, $upload['file']);
        if (!$attach_id || is_wp_error($attach_id)) {
            unlink($webp_file);
            return false;
        }

        // 生成附件元数据
        require_once(ABSPATH . 'wp-admin/includes/image.php');
        $attach_data = wp_generate_attachment_metadata($attach_id, $upload['file']);
        wp_update_attachment_metadata($attach_id, $attach_data);

        unlink($webp_file);
        return $attach_id;
    }
}