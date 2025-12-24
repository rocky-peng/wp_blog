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
    <div class="custom-warp container">
        <div id="custom-home-top">
            <?php
            foreach ($core_next_set['custom_home_top'] as $item) {
                CustomUi::loadObject($item);
            }
            ?>
        </div>
        <div id="custom-home-main">
            <div class="custom-home-main-left"
                 style="<?php echo $core_next_set['custom_home_aside_open'] ? 'max-width: calc(100% - 300px);' : 'max-width:100%;'; ?>">
                <?php
                foreach ($core_next_set['custom_home_main'] as $item) {
                    CustomUi::loadObject($item);
                }
                ?>
            </div>
            <?php
            if ($core_next_set['custom_home_aside_open']) {
                ?>
                <aside>
                    <?php dynamic_sidebar('index_sidebar'); ?>
                </aside>
                <?php
            }
            ?>

        </div>
        <div id="custom-home-bottom">
            <?php
            foreach ($core_next_set['custom_home_bottom'] as $item) {
                CustomUi::loadObject($item);
            }
            ?>
        </div>
    </div>
    <div>
        <?php get_template_part('template/module/footer'); ?>
    </div>
    <?php
    if ($core_next_set['phone_nav_open']) {
        get_template_part('template/module/phone-nav');
    }
    ?>
</div>
</body>
<?php wp_footer(); ?>
</html>
