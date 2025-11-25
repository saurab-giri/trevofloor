<?php

get_header();

?>
   
        <?php 
        if(have_posts()):

            while(have_posts()){
                the_post();
                $product_id = get_the_ID();
                $product_code = get_field('product_code');
                ?>
            
                <section class="single-banner-section section-padding bottom">
                    <div class="container">
                        <div class="banner-left">
                            <h1><?php the_title(); ?></h1>
                            <h2><?php echo esc_html($product_code); ?></h2>
                            <?php
                            $categories = get_the_terms($product_id, 'product_category');

                            if ($categories && !is_wp_error($categories)) {
                                $category_names = array();
                                foreach ($categories as $category) {
                                    $category_link = get_term_link($category);
                                    // Translatable label
                                    $category_names[] = '<span>' . esc_html($category->name) . '</span>';
                                }
                                ?>
                                <div class="product-categories"> 
                                    <?php echo _e('GAMA', 'trevofloors'); ?>: <?php echo implode(', ', $category_names); ?>
                                </div>
                                <?php
                            }
                            ?>
                            <?php
                            $icon_repeater = get_field('banner_icon', $product_id);
                            if ($icon_repeater) {
                            ?>
                            <div class="icon-image-wrapper">
                                <?php
                                
                                    foreach ($icon_repeater as $row) {
                                        $image_url = $row['icon_image'];
                                        if ($image_url) {
                                            echo '<div class="icon-wrapper">';
                                            echo '<img src="' . esc_url($image_url) . '" alt="' . __('Icon Image', 'trevofloors') . '" />';
                                            echo '</div>';
                                        }
                                    }
                                ?>
                            </div>
                            <?php } ?>
                            <div class="enquiry-button-section">
                                <a class="enquiry-button elementor-button" 
                                    href="https://clients.responsive-pixel.com/trevo-floors/form-amostra/?product=<?php echo urlencode(the_title('', '', false)); ?>';">
                                    <?php _e('Pedir amostra', 'trevofloors'); ?>
                                </a>
                                <a class="contact-button elementor-button button-filled" 
                                    href="https://clients.responsive-pixel.com/trevo-floors/form-cotacao/?product=<?php echo urlencode(the_title('', '', false)); ?>';">
                                    <?php _e('Pedir cotação', 'trevofloors'); ?>
                                </a>
                            </div>
                        </div>
                        <div class="banner-right">
                            <?php
                            if (has_post_thumbnail()) {
                                echo '<div class="product-featured-image">';
                                the_post_thumbnail('full', ['alt' => get_the_title(), 'class' => 'featured-image']);
                                echo '</div>';
                            } else {
                                echo '<div class="product-featured-image">' . __('No featured image set.', 'trevofloors') . '</div>';
                            }
                            ?>
                            <?php echo do_shortcode('[favorite_button post_id=""]'); ?>
                        </div>
                    </div>
                </section>

                <?php 
                $specific_repeater = get_field('specifications', $product_id);
                if ($specific_repeater) {
                    ?>
                    <section class="specification-section section-padding bottom">
                        <div class="container">
                            <h3><?php _e('Especificações', 'trevofloors'); ?></h3>
                            <div class="specification-list">
                                <?php  
                                foreach ($specific_repeater as $specific) {
                                    $specification_title = $specific['specification_title'];
                                    $specification_value = $specific['specification_value'];
                                    ?>
                                    
                                    <div class="specification-content">
                                        <span><?php echo esc_html($specification_title); ?></span>
                                        <span><?php echo esc_html($specification_value); ?></span>
                                    </div>
                                    
                                    <?php
                                }
                                ?>
                            </div>
                        </div>
                    </section>
                    <?php    
                }
                ?>
                <?php 
                $features = get_field('features', $product_id);
                if ($features) { ?>

                <section class="feature-doc-section section-padding">
                    <div class="container">
                        <div class="feature-left character-section">       
                            <h3><?php _e('Características', 'trevofloors'); ?></h3>
                            <?php  
                            foreach ($features as $feat) {
                                $feature_title = $feat['feature_title'];
                                ?>
                                <div class="specification-content">
                                    <span><?php echo esc_html($feature_title); ?></span>
                                </div>
                                <?php
                            }
                            ?>        
                        </div>
                        <?php    
                            }
                        ?>
                        <?php
                        // Get the related documents from the ACF relationship field
                        $related_documents = get_field('documents');

                        // Check if there are any related documents
                        if ($related_documents) { ?>
                            <div class="document-right">
                                <h3><?php _e('Documentos', 'trevofloors'); ?></h3>
                                <ul>
                                    <?php
                                    // Loop through the related documents
                                    foreach ($related_documents as $document) :
                                        // $document is a post object of the Document post type
                                        $document_title = get_the_title($document->ID);
                                        $document_permalink = get_permalink($document->ID);
                                        $document_file = get_field('document_upload', $document->ID);
                                        ?>
                                        <li>
                                            
                                            <span class="download-link" data-file="<?php echo esc_url($document_file); ?>">
                                                <span class="download-icon">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="14" viewBox="0 0 13 14" fill="none">
                                                        <path d="M11.4326 8.83154C11.8467 8.83174 12.1826 9.16745 12.1826 9.58154V11.5679L12.1748 11.6772L12.1504 11.7856C12.0209 12.2121 11.8069 12.6172 11.3789 12.8647C10.9989 13.0844 10.5604 13.1064 10.2119 13.1118H1.98242C1.96993 13.1118 1.95681 13.1115 1.94434 13.1108C1.54358 13.0905 1.12355 13.0313 0.763672 12.7993C0.380711 12.5523 0.183324 12.1882 0.0488281 11.8335C0.0167453 11.7488 9.3662e-05 11.6584 0 11.5679V9.58154C0 9.16733 0.335786 8.83154 0.75 8.83154C1.16405 8.83174 1.5 9.16745 1.5 9.58154V11.4165C1.52021 11.4595 1.53694 11.4886 1.5498 11.5073C1.56751 11.533 1.57573 11.5377 1.57715 11.5386C1.59363 11.549 1.68023 11.5942 2.00879 11.6118H10.1885C10.352 11.6093 10.4607 11.6012 10.5381 11.5884C10.5867 11.5803 10.6118 11.571 10.6221 11.5669C10.6338 11.5513 10.6545 11.5141 10.6826 11.438V9.58154C10.6826 9.16733 11.0184 8.83154 11.4326 8.83154ZM6.08984 0.888184C6.50406 0.888184 6.83984 1.22397 6.83984 1.63818V8.41162L8.08496 7.40869C8.40746 7.14899 8.87979 7.19962 9.13965 7.52197C9.39936 7.8444 9.34855 8.31675 9.02637 8.57666L6.56055 10.563C6.28603 10.7837 5.89456 10.7838 5.62012 10.563L3.1543 8.57666L3.09766 8.52588C2.82716 8.25885 2.7977 7.82444 3.04102 7.52197C3.28461 7.2199 3.71472 7.15667 4.0332 7.36377L4.0957 7.40869L5.33984 8.41064V1.63818C5.33984 1.22422 5.67598 0.888596 6.08984 0.888184Z" fill="#183254"/>
                                                    </svg>
                                                </span>
                                                <?php echo esc_html($document_title); ?>
                                            </span>
                                            
                                        </li>
                                    <?php endforeach; ?>
                                    <script>
                                        document.querySelectorAll('.download-link').forEach(link => {
                                            link.style.cursor = 'pointer';
                                            link.addEventListener('click', function() {
                                                const fileUrl = this.getAttribute('data-file');
                                                const a = document.createElement('a');
                                                a.href = fileUrl;
                                                a.download = '';
                                                document.body.appendChild(a);
                                                a.click();
                                                document.body.removeChild(a);
                                            });
                                        });
                                    </script>
                                </ul>   
                            </div>
                        <?php } ?>
                    </div>
                </section>
                <?php
                $cta_image = get_field('cta_image', $product_id);
                $cta_image2 = get_field('cta_image2', $product_id); 
                if ($cta_image || $cta_image2 ) { 
                ?>
                    <section class="cta-section section-padding bottom">
                        <div class="container">
                            <?php 
                                $cta_title = get_field('cta_title', $product_id);
                                $cta_subtitle = get_field('cta_subtitle', $product_id);
                                if ($cta_title || $cta_subtitle) { ?>
                                    <div class="cta-title-wrapper">
                                        <h2><?php echo esc_html($cta_title); ?></h2>
                                        <p><?php echo esc_html($cta_subtitle); ?></p>
                                    </div>
                                <?php } ?>
                            
                            <?php 
                                
                            if ($cta_image || $cta_image2 ) { ?>
                                <div class="cta-image-wrapper"> <?php
                             
                                    echo '<img src="' . esc_url($cta_image) . '" alt="' . __('CTA Image', 'trevofloors') . '" class="primary-image"/>';
                                    echo '<img src="' . esc_url($cta_image2) . '" alt="' . __('CTA Image 2', 'trevofloors') . '" class="secondary-image" />';
                                echo '</div>';
                            }
                            ?>

                            <?php 
                            $cta_button_text = get_field('cta_button_text', $product_id);
                            $cta_button_link = get_field('cta_button_link', $product_id);

                            // Set default values if ACF fields are empty
                            if (empty($cta_button_text)) {
                                $cta_button_text = __('Experimentar', 'trevofloors'); // Translatable default text
                            }
                            if (empty($cta_button_link)) {
                                $cta_button_link = 'https://trevofloors.pt/?roomvoStartVisualizer=true'; // Default button link
                            }

                            echo '<a href="' . esc_url($cta_button_link) . '" class="elementor-button button-filled">' . esc_html($cta_button_text) . '</a>';
                            ?>
                        </div>
                    </section>
                <?php } ?>
                <?php 
                $images = get_field('products_gallery');
                if ($images) { ?>
                ?>
                <section class="image-slider-section section-padding bottom">
                    <div class="container">
                        <?php echo do_shortcode('[slick_slider]');?>
                    </div>
                </section>
                <?php } ?>

                <section class="about-section section-padding bottom">
                    <div class="container">
                        <?php 
                            $about_image = get_field('about_image', $product_id);
                            if ($about_image) {
                                ?>
                                <div class="about-left">
                                    <?php     
                                    echo '<img src="' . esc_url($about_image) . '" alt="' . __('About Image', 'trevofloors') . '" />';
                                    ?>  
                                </div>
                            <?php 
                                }
                            ?>
                        <div class="about-right">
                            <?php 
                            $about_title = get_field('about_title', $product_id);
                            if ($about_title) {
                                ?>
                                <h2><?php echo esc_html($about_title); ?></h2>
                            <?php } ?>

                            <?php
                            $about_description = get_field('about_description', $product_id);

                            if ($about_description) {
                                echo '<div class="product-description">';
                                echo wp_kses_post($about_description);
                                echo '</div>';
                            }

                            $about_button_text = get_field('about_button_text', $product_id);
                            $about_button_link = get_field('about_button_link', $product_id);
                            if ($about_button_text && $about_button_link) {
                                echo '<a href="' . esc_url($about_button_link) . '" class="elementor-button">' . esc_html($about_button_text) . '</a>';
                            }
                            ?>
                        </div>
                    </div>
                </section>
                <?php
            }

        endif;
        ?>

        <section class="related-product-section section-padding bottom">
            <div class="container">
                <h2><?php _e('Produtos semelhantes', 'trevofloors'); ?></h2>
                <?php echo do_shortcode('[related_products]');?>
            </div>
        </section>
        <section id="trevo-cta" class="trevo-cta-section">
            <?php
            function trevo_render_elementor_cta_template() {
                $template_id = 1181;
                if ( class_exists( 'Elementor\Plugin' ) ) {
                    echo '<div class="trevo-custom-cta">';
                    echo \Elementor\Plugin::$instance->frontend->get_builder_content_for_display( absint( $template_id ) );
                    echo '</div>';
                }
            }
            trevo_render_elementor_cta_template();
            ?>
        </footer>

<?php 

get_footer();
?>