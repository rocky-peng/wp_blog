<?php
namespace core_next;
?>
<!doctype html>
<html lang="zh">
<?php get_template_part('template/views/header');

if (method_exists('\core_ai_power\Plugin', 'getSeoInfo')) {
    $seo_info = \core_ai_power\Plugin::getSeoInfo(get_the_ID());
}
?>
<body>
<div id="single-word_1">
    <div class="header">

    </div>
</div>
<?php get_template_part('template/module/body-end'); ?>
</body>
<?php wp_footer(); ?>
</html>