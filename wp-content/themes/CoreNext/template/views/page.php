<?php
namespace core_next;
the_post();
?>
<!doctype html>
<html lang="zh">
<?php get_template_part('template/views/header'); ?>
<body>
<div id="core-next-app">
    <app-header ref="app_header" id="app-header"></app-header>
    <main class="container">
        <div class="main-warp">
            <?php get_template_part('template/module/page-default'); ?>
            <app-comment id="app-comment"></app-comment>
        </div>
        <aside>
            <?php dynamic_sidebar('page_sidebar'); ?>
        </aside>
    </main>
    <?php get_template_part('template/module/footer'); ?>
</div>
<?php get_template_part('template/module/body-end'); ?>
</body>
<?php wp_footer(); ?>
</html>