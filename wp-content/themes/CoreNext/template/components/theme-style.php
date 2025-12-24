<style>
    :root {
        --box-border-radius: {box_border_radius}px;
        --theme-color: {theme_main_color};
        --a-hover-color: {theme_main_color};
    }
    .el-pagination.is-background .el-pager li:not(.disabled).active {
        background-color: {theme_main_color};
    }
    .el-pagination.is-background .el-pager li:not(.disabled):hover {
        color:{theme_main_color};
    }
    ::selection {
        background-color: {text_select_color};
    }
    .el-button--primary{
        background-color: {theme_main_color};
        border-color: {theme_main_color};
    }
    .el-button--primary:focus, .el-button--primary:hover{
    background-color: {theme_main_color};
    border-color: {theme_main_color};
    opacity: .8;
    }
    .el-button:focus, .el-button:hover{
    opacity: .8;
    }
</style>