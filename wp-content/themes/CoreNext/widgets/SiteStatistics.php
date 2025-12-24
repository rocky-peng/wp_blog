<?php
namespace core_next;

class SiteStatistics  extends \WP_Widget{
    function __construct()
    {
        $img_html = Theme::getWidgetIcon();
        parent::__construct(
            'core_next_site_statistics',
            $img_html . 'CoreNext站点统计',
            array(
                'description' => '站点信息统计'
            )
        );
    }
}