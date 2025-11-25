<?php

get_header(); 
?>

<section class="error-area section-padding">
    <div class="container">
        <div class="bg-shape">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/error-icon.svg"  alt="error-icon">
        </div>
        <h1><?php _e('Ups.. Página não encontrada.', 'trevofloors'); ?></h1>
        <p class="error-sub-text"><?php _e('Pode continuar a navegação pelas nossas gamas ou contactar a equipa Trevo.', 'trevofloors'); ?></p>
        <div class="button-section">
            <a class="button elementor-button" href="<?php echo esc_url(home_url('/')); ?>" target="_self" title="back-button">
                <span class="btn-text"><?php _e('Voltar ao início', 'trevofloors'); ?></span>
            </a>
            <a class="button elementor-button" href="#" target="_self" title="contact">
                <span class="btn-text"><?php _e('Contactar a equipa', 'trevofloors'); ?></span>
            </a>
        </div>
    </div>
</section>
<?php get_footer(); ?>