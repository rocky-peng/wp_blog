<?php

namespace core_next;

class tagCloud extends \WP_Widget
{
    function __construct()
    {
        $img_html = Theme::getWidgetIcon();
        parent::__construct(
            'core_next_tag_cloud',
             'CoreNext标签云',
            array(
                'description' => '标签云，你懂得'
            )
        );
    }

    function form($instance)
    {
        $num = absint($instance['number'] ?? 20);
        $title = $instance['title'] ?? '标签云';
        $on_top = !empty($instance['on_top']) ? 'checked' : '';
        ?>
        <div class="widget-item">
            <div>工具标题</div>
            <input class="widefat" name="<?php echo esc_attr($this->get_field_name('title')); ?>"
                   type="text" value="<?php echo esc_attr($title); ?>"/>
        </div>
        <div class="widget-item">
            <div>显示标签数量</div>
            <input class="widefat" name="<?php echo esc_attr($this->get_field_name('number')); ?>"
                   type="text" value="<?php echo esc_attr($num); ?>"/>
        </div>
        <div class="widget-item">
            <span>跟随页面展示   <input class="widefat" type="checkbox"
                                        name="<?php echo $this->get_field_name('on_top'); ?>"
                <?php echo $on_top; ?>></span>
        </div>
        <?php
    }

    public function widget_start($args, $instance)
    {
        $on_top = !empty($instance['on_top']) ? 'checked' : '';
        $html = $args['before_widget'];
        if ($on_top !== '') {
            $html = str_replace('<div', Theme::getWidgetStickyStyle(), $html);
        }
        echo $html;
        $title = apply_filters('widget_title', $instance['title']);
        echo $args['before_title'] . $title . $args['after_title'];
    }

    public function widget_end($args)
    {
        echo $args['after_widget'];
    }

    // 截断过长的标签名
    private function truncate_tag_name($tag_name, $max_length = 8) {
        if (mb_strlen($tag_name, 'UTF-8') > $max_length) {
            return mb_substr($tag_name, 0, $max_length, 'UTF-8') . '...';
        }
        return $tag_name;
    }

    function widget($args, $instance)
    {
        $num = absint($instance['number'] ?? 20);
        $this->widget_start($args, $instance);
        $tags = get_terms(array(
            'taxonomy' => 'post_tag',
            'order' => 'DESC',
            'number' => $num,
        ));

        // 使用莫兰迪色系 - 稳定不变
        $color_candidates = array(
            '#FDD835','#FFB300','#43A047','#7CB342','#C0CA33','#1E88E5','#039BE5','#00ACC1','#00897B','#FB8C00','#F4511E','#558B2F','#FF8F00','#EF6C00'
        );

        echo '<div class="corenext-tag-listx" style="display: flex; flex-wrap: wrap; gap: 8px; margin: -4px;">';
        if (!empty($tags) && !is_wp_error($tags)) {
            $count = 0;
            foreach ($tags as $tag) {
                // 使用标签ID来确保颜色稳定，而不是用名称（名称可能被过滤）
                $color_index = ($tag->term_id % count($color_candidates));
                $bg_color = $color_candidates[$color_index];
                $truncated_name = $this->truncate_tag_name($tag->name);

                echo '<a class="tag-item" href="' . esc_url(get_term_link($tag)) . '" 
                     style="flex: 0 0 calc(33.333% - 8px); 
                            min-width: 0;
                            background-color: ' . esc_attr($bg_color) . '; 
                            color: white; 
                            text-decoration: none; 
                            padding: 8px 4px; 
                            text-align: center; 
                            border-radius: 4px; 
                            font-size: 12px;
                            white-space: nowrap;
                            overflow: hidden;
                            text-overflow: ellipsis;
                            box-sizing: border-box;"
                     title="' . esc_attr($tag->name) . '"
                     onmouseover="this.style.textOverflow=\'clip\'; this.style.whiteSpace=\'normal\'; this.style.overflow=\'visible\'; this.style.zIndex=\'100\'; this.style.position=\'relative\';" 
                     onmouseout="this.style.textOverflow=\'ellipsis\'; this.style.whiteSpace=\'nowrap\'; this.style.overflow=\'hidden\'; this.style.zIndex=\'auto\'; this.style.position=\'static\';">' .
                    esc_html($truncated_name) .
                    '</a>';

                $count++;
            }
        }
        echo '</div>';
        $this->widget_end($args);
    }

// 可以删除之前的 get_hash_code 和 get_tag_background_color 方法，因为现在直接使用标签ID
}
