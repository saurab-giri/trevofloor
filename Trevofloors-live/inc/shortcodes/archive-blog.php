<?php
function posts_shortcode() {
    ob_start();

    // Get current category from URL
    $current_category = isset($_GET['category']) ? sanitize_text_field($_GET['category']) : '';

    $category_id = 0;

    if ($current_category) {
        $term = get_term_by('slug', $current_category, 'category');
        if ($term && !is_wp_error($term)) {
            $category_id = $term->term_id;
        }
    }

    // Get all hierarchical categories
    $categories = get_terms(array(
        'taxonomy'     => 'category',
        'hide_empty'   => true,
        'hierarchical' => true,
    ));

    // Count total posts (based on category)
    $query_args = array(
        'post_type' => 'post',
        'posts_per_page' => -1,
    );

    if ($category_id) {
        $query_args['cat'] = $category_id;
    }

    $total_query = new WP_Query($query_args);
    $total_posts = $total_query->found_posts;
    wp_reset_postdata();

    $initial_limit = 9;
    ?>
    <div class="post-category-section">
        <div class="post-title-section">
            <h4><?php _e('Categorias', 'trevofloors'); ?></h4>
        </div>
        <div class="post-categories">
            <ul>
                <?php if (!empty($categories) && !is_wp_error($categories)) : ?>
                    <?php foreach ($categories as $category) : ?>
                        <?php if ($category->parent == 0) : ?>
                            <li class="category-button" data-category-id="<?php echo esc_attr($category->term_id); ?>">
                                <a class="category-filter <?php echo ($category->slug === $current_category) ? 'active' : ''; ?>" 
                                   data-category="<?php echo esc_attr($category->term_id); ?>" 
                                   data-name="<?php echo esc_attr($category->name); ?>"
                                   data-slug="<?php echo esc_attr($category->slug); ?>">
                                    <?php echo esc_html($category->name); ?>
                                </a>
                                <?php
                                $children = get_term_children($category->term_id, 'category');
                                if (!empty($children)) :
                                    ?>
                                    <ul class="sub-menu">
                                        <?php foreach ($children as $child_id) :
                                            $child = get_term($child_id, 'category'); ?>
                                            <li>
                                                <a href="#" class="category-filter <?php echo ($child->slug === $current_category) ? 'active' : ''; ?>" 
                                                   data-category="<?php echo esc_attr($child->term_id); ?>" 
                                                   data-name="<?php echo esc_attr($child->name); ?>"
                                                   data-slug="<?php echo esc_attr($child->slug); ?>">
                                                    <?php echo esc_html($child->name); ?>
                                                </a>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php endif; ?>
                            </li>
                        <?php endif; ?>
                    <?php endforeach; ?>
                <?php else : ?>
                    <li><?php _e('Nenhuma categoria encontrada.', 'trevofloors'); ?></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>

    <!-- Posts List -->
    <div id="posts-list" class="three-posts-grid">
        <?php get_more_posts($initial_limit, 0, $category_id); ?>
    </div>

    <!-- Load More Button -->
    <?php if ($total_posts > $initial_limit) : ?>
        <div class="load-more-wrapper">
            <button id="load-more-posts" data-page="1" data-total="<?php echo esc_attr($total_posts); ?>">
                <?php _e('Carregar mais', 'trevofloors'); ?>
            </button>
        </div>
    <?php endif; ?>

    <?php return ob_get_clean();
}
add_shortcode('posts_list', 'posts_shortcode');

// Helper function to display initial posts
function get_more_posts($limit, $offset, $category = 0) {
    $args = array(
        'post_type'      => 'post',
        'posts_per_page' => $limit,
        'offset'         => $offset,
    );

    if ($category) {
        $args['cat'] = $category;
    }

    $query = new WP_Query($args);

    if ($query->have_posts()) :
        while ($query->have_posts()) : $query->the_post(); ?>
            <div class="post-item" data-aos="fade-up">
                <div class="post-image">
                    <a href="<?php the_permalink(); ?>" title="post-link">
                        <?php the_post_thumbnail('medium'); ?>
                    </a>
                </div>
                <h4>
                    <a href="<?php the_permalink(); ?>" title="post-link">
                        <?php the_title(); ?>
                    </a>
                </h4>
                <a href="<?php the_permalink(); ?>" class="button-link elementor-button"><?php _e('Ver mais', 'trevofloors'); ?></a>
            </div>
        <?php endwhile;
    else : ?>
        <p><?php _e('Nenhum post encontrado.', 'trevofloors'); ?></p>
    <?php endif;

    wp_reset_postdata();
}

// AJAX Handler for Loading More Posts
function load_more_posts() {
    $page = isset($_POST['page']) ? intval($_POST['page']) : 0;
    $cat_id = isset($_POST['category']) ? intval($_POST['category']) : 0;

    $args = array(
        'post_type'      => 'post',
        'posts_per_page' => 9,
        'offset'         => $page * 9,
    );

    if ($cat_id) {
        $args['cat'] = $cat_id;
    }

    $query = new WP_Query($args);

    if ($query->have_posts()) :
        while ($query->have_posts()) : $query->the_post(); ?>
            <div class="post-item" data-aos="fade-up">
                <div class="post-image">
                    <a href="<?php the_permalink(); ?>" title="post-link">
                        <?php the_post_thumbnail('medium'); ?>
                    </a>
                </div>
                <h4>
                    <a href="<?php the_permalink(); ?>" title="post-link">
                        <?php the_title(); ?>
                    </a>
                </h4>
                <a href="<?php the_permalink(); ?>" class="button-link elementor-button"><?php _e('Ver mais', 'trevofloors'); ?></a>
            </div>
        <?php endwhile;
    else : ?>
        <p><?php _e('Nenhum post encontrado.', 'trevofloors'); ?></p>
    <?php endif;

    wp_reset_postdata();
    $response = array(
        'html'       => ob_get_clean(),
        'total'      => $query->found_posts,
        'max_pages'  => $query->max_num_pages,
        'current_page' => $page + 1
    );

    echo json_encode($response);
    wp_die();
}
add_action('wp_ajax_load_more_posts', 'load_more_posts');
add_action('wp_ajax_nopriv_load_more_posts', 'load_more_posts');
