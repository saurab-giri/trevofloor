<?php
function display_three_posts_shortcode() {
    // Query arguments for the latest 3 posts
    $args = array(
        'post_type' => 'post', 
        'posts_per_page' => 3,
        'orderby' => 'date',
        'order' => 'DESC'
    );

    // Get the posts
    $query = new WP_Query($args);

    // Check if there are posts
    if ($query->have_posts()) :
        ob_start(); 

        echo '<div class="three-posts-grid">';

        while ($query->have_posts()) : $query->the_post();
            $featured_image_url = get_the_post_thumbnail_url(get_the_ID(), 'large');
            // Display each post in a grid item
            echo '<div class="post-item">';
                echo '<a href="' . esc_url(get_permalink()) . '" class="post-image">';
                    echo '<img src="' . esc_url($featured_image_url) . '" alt="' . esc_attr(get_the_title()) . '" />';
                echo '</a>';
                echo '<h4 class="post-title"><a href="' . esc_url(get_permalink()) . '">' . get_the_title() . '</a></h4>';
                echo '<a href="' . esc_url(get_permalink()) . '" class="read-more-button elementor-button">Ver mais</a>';
            echo '</div>';

        endwhile;

        echo '</div>';

        wp_reset_postdata(); 

        return ob_get_clean(); 
    else :
        return '<p>Nenhum post encontrado.</p>'; 
    endif;
}
add_shortcode('display_three_posts', 'display_three_posts_shortcode');



// shortcode to display related post in single page
function display_related_posts_shortcode() {
    global $post;

    // Get categories of the current post
    $categories = get_the_category($post->ID);
    if (empty($categories)) return '<p>' . esc_html__('Nenhuma categoria encontrada.', 'trevofloors') . '</p>';

    $category_ids = array();
    foreach ($categories as $category) {
        $category_ids[] = $category->term_id;
    }

    // Query arguments for related posts
    $args = array(
        'category__in'       => $category_ids,
        'post__not_in'       => array($post->ID),
        'posts_per_page'     => 3,
        'ignore_sticky_posts' => 1,
        'orderby'            => 'rand'
    );

    $related_query = new WP_Query($args);

    if ($related_query->have_posts()) :
        ob_start(); ?>

        <div class="three-posts-grid">
            <?php while ($related_query->have_posts()) : $related_query->the_post(); ?>
                <div class="related-post-item post-item">
                    <a href="<?php the_permalink(); ?>" class="related-post-image post-image">
                        <?php
                        if (has_post_thumbnail()) {
                            the_post_thumbnail('medium', array('alt' => get_the_title()));
                        } else {
                            echo '<img src="' . esc_url(get_template_directory_uri() . '/assets/images/placeholder-img.jpg') . '" alt="Placeholder">';
                        }
                        ?>
                    </a>
                    <h4 class="related-post-title post-title">
                        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                    </h4>
                    <a href="<?php the_permalink(); ?>" class="related-post-readmore elementor-button"><?php esc_html_e('Ver mais', 'trevofloors'); ?></a>
                </div>
            <?php endwhile; ?>
        </div>

        <?php
        wp_reset_postdata();
        return ob_get_clean();
    else:
        return '<p>' . esc_html__('Nenhum post relacionado encontrado.', 'trevofloors') . '</p>';
    endif;
}
add_shortcode('related_posts', 'display_related_posts_shortcode');


/*shortcode to display footer menu*/
function display_footer_menu_shortcode() {
    ob_start();
    wp_nav_menu( array(
        'menu' => 'Menu de rodapé',
        'theme_location' => 'footer-menu', // Optional, if registered
        'container' => false,
        'menu_class' => 'footer-menu',
    ) );
    return ob_get_clean();
}
add_shortcode( 'footer_menu', 'display_footer_menu_shortcode' );


function display_related_products_shortcode() {
    global $post;

    // Check if we're on a single 'products' post
    if (!is_singular('products')) {
        return;
    }

    // Get the product categories for the current product
    $terms = get_the_terms($post->ID, 'product_category');
    if (empty($terms) || is_wp_error($terms)) {
        return '<p>' . esc_html__('Nenhuma categoria encontrada.', 'trevofloors') . '</p>';
    }

    $term_ids = wp_list_pluck($terms, 'term_id');

    // Query related products
    $args = array(
        'post_type'           => 'products',
        'post__not_in'        => array($post->ID),
        'posts_per_page'      => 3,
        'tax_query'           => array(
            array(
                'taxonomy' => 'product_category',
                'field'    => 'term_id',
                'terms'    => $term_ids
            )
        ),
        'orderby'             => 'rand'
    );

    $related_query = new WP_Query($args);

    if ($related_query->have_posts()) :
        ob_start(); ?>

        <div class="related-products-grid three-posts-grid">
            <?php while ($related_query->have_posts()) : 
                $related_query->the_post(); 
                $product_code = get_field('product_code');
                ?>
                <div class="related-product-item post-item">
                    <a href="<?php the_permalink(); ?>" class="related-product-image post-image">
                        <?php
                        if (has_post_thumbnail()) {
                            the_post_thumbnail('medium', array('alt' => get_the_title()));
                        } else {
                            echo '<img src="' . esc_url(get_template_directory_uri() . '/assets/images/placeholder-img.jpg') . '" alt="Placeholder">';
                        }
                        ?>
                    </a>
                    <?php if ($product_code) {
                        ?>
                        <h5 class="post-title">
                            <a href="<?php the_permalink(); ?>"><?php echo $product_code; ?></a>
                        </h5>
                        <?php
                    }?> 
                    <h5 class="related-product-title post-title">
                        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                    </h5>
                    <a href="<?php the_permalink(); ?>" class="related-product-readmore elementor-button">
                        <?php esc_html_e('Ver mais', 'trevofloors'); ?>
                    </a>
                </div>
            <?php endwhile; ?>
        </div>

        <?php
        wp_reset_postdata();
        return ob_get_clean();
    else:
        return '<p>' . esc_html__('Nenhum produto relacionado encontrado.', 'trevofloors') . '</p>';
    endif;
}
add_shortcode('related_products', 'display_related_products_shortcode');