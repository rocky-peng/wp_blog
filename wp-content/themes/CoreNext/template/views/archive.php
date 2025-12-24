<!doctype html>
<html lang="zh">
<?php get_template_part('template/views/header'); ?>
<body>
<div id="core-next-app">
    <app-header></app-header>
    <div class="body-warp">
        <main class="container">
            <div class="main-warp">
                <?php get_template_part('template/module/post-list-archive'); ?>
            </div>
            <aside>
                <?php dynamic_sidebar('index_sidebar'); ?>
            </aside>
        </main>
        <?php get_template_part('template/module/footer'); ?>
    </div>
</div>
<?php get_template_part('template/module/body-end'); ?>
</body>
<?php wp_footer(); ?>
</html>