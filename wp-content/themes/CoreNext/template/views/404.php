<?php
namespace core_next;
global $core_next_set;
?>
<!doctype html>
<html lang="zh">
<?php get_template_part('template/views/header'); ?>
<body>
<div id="core-next-app">
    <app-header id="app-header"></app-header>
    <div class="body-warp">
        <main class="container">
            <div class="main-warp" style="text-align: center">
                <img src="<?php echo Config::$img_url . "/404.svg"; ?>" width="100%" style="max-width: 800px">
                <div>
                    <a href="<?php echo home_url(); ?>">返回首页</a>
                </div>
            </div>
        </main>
        <?php
        get_template_part('template/module/footer');
        ?>
    </div>
</div>
<?php get_template_part('template/module/body-end'); ?>
</body>
<?php wp_footer(); ?>
</html>