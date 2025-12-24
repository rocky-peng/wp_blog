<?php
namespace core_next;
$iframe_url = admin_url( 'admin-ajax.php' ) . '?action=' . Config::$theme_name . '&fun=expandSet';
?>
<iframe id="core-app-iframe"></iframe>
<script>
    function changeIframeSize(iframe) {
        const wpbody = document.getElementById('wpbody');
        if (wpbody) {
            const contentWidth = wpbody.offsetWidth;
            const contentHeight = wpbody.offsetHeight;
            iframe.style.width = `${contentWidth}px`;
            iframe.style.height = `${contentHeight}px`;
        }
    }

    const iframe = document.getElementById('core-app-iframe');
    iframe.addEventListener('load', () => {
        //changeIframeSize(iframe);
        console.log('over');
        //window.addEventListener('resize', changeIframeSize(iframe));
    });
    if (iframe) {
        iframe.src = '<?php echo $iframe_url; ?>';
    }
</script>