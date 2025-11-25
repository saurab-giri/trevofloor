<footer id="trevo-footer" class="trevo-site-footer">
    <?php
    function trevo_render_elementor_footer_template() {
        $template_id = 20;
        if ( class_exists( 'Elementor\Plugin' ) ) {
            echo '<div class="trevo-custom-footer">';
            echo \Elementor\Plugin::$instance->frontend->get_builder_content_for_display( absint( $template_id ) );
            echo '</div>';
        }
    }
    trevo_render_elementor_footer_template();
    ?>
</footer>
<?php wp_footer(); ?>
</body>
</html>
