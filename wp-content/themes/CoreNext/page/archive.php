<?php
namespace core_next;
the_post();
global $core_next_set;
?>
<!doctype html>
<html lang="zh">
<?php get_template_part( 'template/views/header' ); ?>
<body>
<div id="core-next-app">
    <app-header ref="app_header" id="app-header"></app-header>
    <div class="main-warp" style="z-index: 20;">
        <main class="container post-warp page-archive">
            <div class="site-data container">
                <div class="site-title">
                    网站文章归档
                </div>
                <div class="site-title-sub">
	                <?php the_content(); ?>
                </div>
            </div>

        </main>
        <site-archive id="site-archive"></site-archive>
    </div>
	<?php get_template_part( 'template/module/footer' ); ?>
</div>
<?php get_template_part( 'template/module/body-end' ); ?>
</body>
<?php wp_footer(); ?>
</html>