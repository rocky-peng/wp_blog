<?php

namespace core_next;
class postDirectory extends \WP_Widget
{
    function __construct()
    {
        $img_html = Theme::getWidgetIcon();
        parent::__construct(
            'core_next_post_directory',
            $img_html . 'CoreNext文章目录',
            array(
                'description' => '文章目录'
            )
        );

    }

    function form($instance)
    {
        $num = absint($instance['number'] ?? 5);
        $title = $instance['title'] ?? '文章目录';
        $on_top = !empty($instance['on_top']) ? 'checked' : '';

        ?>
        <div class="widget-item">
            <div>工具标题</div>
            <input class="widefat" name="<?php echo esc_attr($this->get_field_name('title')); ?>"
                   type="text" value="<?php echo esc_attr($title); ?>"/>
        </div>

        <div class="widget-item">
            <span>跟随页面展示   <input class="widefat" type="checkbox"
                                        name="<?php echo $this->get_field_name('on_top'); ?>"
                <?php echo $on_top; ?>></span>
        </div>
        <div>启用本小工具，页面侧边栏的目录就可以不要了。主题设置->文章设置->文章内容设置，关闭：（开启文章目录）</div>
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

    static function updateCache($id, $instance)
    {

    }

    function widget($args, $instance)
    {
        $this->widget_start($args, $instance);
        global $core_next_set;
        ?>
        <widget-post-directory class="core-next-post-directory"></widget-post-directory>
        <?php
        $this->widget_end($args);
    }
}
