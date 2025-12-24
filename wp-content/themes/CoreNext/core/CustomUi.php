<?php

namespace core_next;

class CustomUi
{
    static function loadPostList($data)
    {
        echo '<div class="c-post-list-warp">';
        foreach ($data['list'] as $item) {
            $_data['title'] = $item['title'];
            $_data['sub_title'] = $item['sub_title'];
            $cate_id = $item['cate_id'];
            $_data['url'] = get_category_link($cate_id);
            $_data['hide_more'] = 'false';
            if ($item['more'] == false) {
                $_data['hide_more'] = 'true';
            }
            $count = $data['count'];
            if (!isset($data['style'])) {
                $data['style'] = 'text_list';
            }
            if ($data['style'] == 'img_text_list') {
                $need = ['title', 'url', 'date', 'thumbnail', 'author_avatar', 'author_name', 'date'];
                $post_list = WordPress::getPostListCustom($cate_id, 1, $count, false, $need);
                if (!isset($data['show_avatar'])) {
                    $data['show_avatar'] = false;
                }
                $_data['list_html'] = '';
                foreach ($post_list as $post) {
                    $post['hide_avatar'] = $data['show_avatar'] ? 'false' : 'true';
                    $html = Template::getTemplateHtmlByDOMDocument('custom-ui/object/post-list-img-text-item', $post);
                    $_data['list_html'] .= $html;
                }
                echo Template::getTemplateHtmlByDOMDocument('custom-ui/post-list-img-text', $_data);
            } else {
                $post_list = WordPress::getPostListLite($cate_id, $count);
                $_data['list_html'] = '';
                foreach ($post_list as $post) {
                    $html = '<div class="item">
                    <a href="' . $post['url'] . '" target="_blank">' . $post['title'] . '</a>
                    <div class="item-right">' . $post['date'] . '</div>
                    </div>';
                    $_data['list_html'] .= $html;
                }
                echo Template::getTemplateHtmlByDOMDocument('custom-ui/post-list-list', $_data);
            }
        }
        echo '</div>';
    }

    static function loadMainList($data)
    {
        $need = ['cate','post_like', 'views', 'comment_number', 'title', 'url', 'date', 'sub_title', 'post_excerpt', 'thumbnail', 'author_name', 'sub_title', 'hide_new', 'author_avatar'];
        global $core_next_set;
        $post_list_html = '';
        $_data['title_tab'] = '';
        if (!isset($data['style'])) {
            $data['style'] = 'img_list';
        }
        if (!isset($data['list_row_count'])) {
            $data['list_row_count'] = 3;
        }
        $post_list_style = '';
        $template_name = 'custom-ui/main-post-list-item';
        if ($data['style'] == 'card_list') {
            $_data['style'] = 'c-main-post-list-card';
            $post_list_style = 'grid-template-columns: repeat(' . $data['list_row_count'] . ', 1fr);';
            $template_name = 'custom-ui/main-post-list-card-item';
        }

        if ($data['new_post']) {
            $post_list = WordPress::getPostListCustom(0, 1, $data['count'], true, $need, $core_next_set['home_post_exclude_id']);

            $_data['title_tab'] = '<div class="tab-item active">最新文章</div>';
            foreach ($post_list as $post) {
                $post_list_html .= Template::getTemplateHtmlByDOMDocument($template_name, $post);
            }
            $_data['tab_main'] = '<div class="tab-content-item" cate-id="0"><div class="post-list" style="' . $post_list_style . '">' . $post_list_html . '</div><div class="c-list-end"><div class="load-more"><i class="el-icon-refresh-right"></i>加载更多</div></div></div>';
            $_data['page_size'] = $data['count'];
            $_data['item_style'] = $data['style'];
            $cate_info_list = WordPress::getCatInfoList($data['cate_ids']);
            foreach ($cate_info_list as $cate_item) {
                $_data['title_tab'] .= '<div class="tab-item">' . $cate_item['name'] . '</div>';
                $_data['tab_main'] .= '<div class="tab-content-item hide" cate-id="' . $cate_item['id'] . '"><div class="post-list" style="' . $post_list_style . '"></div><div class="c-list-end"><div class="load-more"><i class="el-icon-refresh-right"></i>加载更多</div></div></div>';
            }
            echo Template::getTemplateHtml('custom-ui/main-post-list', $_data);
        } else {
            $cate_info_list = WordPress::getCatInfoList($data['cate_ids']);
            if (count($cate_info_list) <= 0) {
                return;
            }
            $first_item = $cate_info_list[0];
            $post_list = WordPress::getPostListCustom($first_item['id'], 1, $data['count'], true, $need, $core_next_set['home_post_exclude_id']);
            $_data['title_tab'] = '<div class="tab-item active">' . $first_item['name'] . '</div>';
            foreach ($post_list as $post) {
                $post_list_html .= Template::getTemplateHtmlByDOMDocument($template_name, $post);
            }
            $_data['tab_main'] = '<div class="tab-content-item" cate-id="0"><div class="post-list" style="' . $post_list_style . '">' . $post_list_html . '</div><div class="c-list-end"><div class="load-more"><i class="el-icon-refresh-right"></i>加载更多</div></div></div>';
            $_data['page_size'] = $data['count'];
            $_data['item_style'] = $data['style'];

            //移除$cate_info_list 第一个item
            array_shift($cate_info_list);
            foreach ($cate_info_list as $cate_item) {
                $_data['title_tab'] .= '<div class="tab-item">' . $cate_item['name'] . '</div>';
                $_data['tab_main'] .= '<div class="tab-content-item hide" cate-id="' . $cate_item['id'] . '"><div class="post-list" style="' . $post_list_style . '"></div><div class="c-list-end"><div class="load-more"><i class="el-icon-refresh-right"></i>加载更多</div></div></div>';
            }
            echo Template::getTemplateHtml('custom-ui/main-post-list', $_data);
        }
    }

    static function loadSwiper($data)
    {
        ?>
        <c-swiper :data='<?php echo json_encode($data); ?>'></c-swiper>
        <?php
    }

    static function loadImgCard($data)
    {
        ?>
        <c-img-card :data='<?php echo json_encode($data); ?>'></c-img-card>
        <?php
    }

    static function loadImgAd($data)
    {
        $target = 'self';
        $style = '';
        if ($data['new_window']) {
            $target = '_blank';
        }
        if ($data['full']) {
            $style = 'width:100%';
        }
        if (!isset($data['img'])) {
            return;
        }
        echo '<a href="' . $data['url'] . '" target="' . $target . '"><img src="' . $data['img'] . '" style="max-width: 100%;border-radius: var(--box-border-radius);margin-bottom: 5px;' . $style . '"></a>';
    }

    static function loadLoopCard($data)
    {
        $cate_id = $data['cate_id'];

        $count = $data['total'];
        $row_count = $data['row_count'];
        $post_list = WordPress::getPostListCustom($cate_id, 1, $count, false, ['title', 'url', 'thumbnail']);
        $html = '';
        foreach ($post_list as $post) {
            $post['target'] = '_self';
            if ($data['new_window']) {
                $post['target'] = '_blank';
            }
            $html .= Template::getTemplateHtmlByDOMDocument('custom-ui/loop-card-item', $post);
        }
        $_data = $data;
        $_data['html'] = $html;
        $_data['title'] = $data['title'];
        $_data['row_count'] = $row_count;
        echo Template::getTemplateHtmlByDOMDocument('custom-ui/loop-card', $_data);
    }

    static function loadNavCard($data)
    {
        ?>

        <?php
    }

    static function loadObject($item)
    {
        global $core_next_set;
        if ($item['type'] == 'post_list') {
            //文章列表
            self::loadPostList($item['data']);
        }
        if ($item['type'] == 'main_list') {
            self::loadMainList($item['data']);
        }
        if ($item['type'] == 'swiper') {
            self::loadSwiper($item['data']);
        }
        if ($item['type'] == 'img_card') {
            self::loadImgCard($item['data']);
        }
        if ($item['type'] == 'friends') {
            if ($core_next_set['friends_open']) {
                get_template_part('template/module/friends');
            }
        }
        if ($item['type'] == 'partners') {
            echo '<app-partners></app-partners>';
        }
        if ($item['type'] == 'img_ad') {
            self::loadImgAd($item['data']);
        }

        if ($item['type'] == 'loop_card') {
            self::loadLoopCard($item['data']);
        }
    }
}