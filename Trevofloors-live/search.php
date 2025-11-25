<?php get_header(); ?>

<!-- Search Form -->
<div class="search-form-container section-padding bottom ">
    <div class="container">
        <form role="search" method="get" class="search-form" action="<?php echo esc_url(home_url('/')); ?>">
            <label>
                <span class="screen-reader-text"><?php _e('Search for:', 'trevofloors'); ?></span>
                <input type="search" class="search-field" placeholder="<?php echo esc_attr_x('Search...', 'placeholder', 'trevofloors'); ?>" value="<?php echo get_search_query(); ?>" name="s" />
            </label>
            <button type="submit" class="search-submit">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14" fill="none">
                    <path d="M6.18848 0.0078125C9.29857 0.164371 11.7715 2.72071 11.7715 5.85156L11.7646 6.15234C11.7019 7.38424 11.2541 8.51427 10.541 9.42969L12.876 11.751L12.9277 11.8076C13.1686 12.1013 13.1513 12.5349 12.876 12.8086C12.6006 13.0822 12.1645 13.0988 11.8691 12.8594L11.8115 12.8086L9.47656 10.4863C8.48261 11.2484 7.23792 11.7031 5.88574 11.7031L5.58301 11.6953C2.57328 11.5436 0.160189 9.14458 0.0078125 6.15234L0 5.85156C2.15142e-05 2.61989 2.63513 0.000100686 5.88574 0L6.18848 0.0078125ZM5.88574 1.5C3.45528 1.5001 1.50002 3.45658 1.5 5.85156C1.5 8.24656 3.45526 10.203 5.88574 10.2031C8.31631 10.2031 10.2715 8.24663 10.2715 5.85156C10.2715 3.45652 8.31629 1.5 5.88574 1.5Z" fill="white"/>
                </svg>
            </button>
        </form>
        <div class="search-clear">
            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 12 12" fill="none">
                <path d="M10.8501 1.05027L0.950643 10.9498M0.950643 1.05027L10.8501 10.9498" stroke="#183254" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>
    </div>
</div>
<div class="search-result-wrapper section-padding">
    <div class="container">
        <!-- Search Results Header -->
        <div class="search-results-header">
            <h1><?php _e('Resultados da pesquisa', 'trevofloors'); ?></h1>
            <p><?php printf(_n('%d resultado para %s', '%d resultados para %s', $wp_query->found_posts, 'trevofloors'), $wp_query->found_posts, '<span>' . get_search_query() . '</span>'); ?></p>
        </div>

        <!-- Search Results Grid -->
        <div class="search-results three-posts-grid" id="search-results">
            <?php
            // Load first 9 posts
            $query = new WP_Query(array(
                's' => get_search_query(),
                'posts_per_page' => 9,
            ));

            if ($query->have_posts()) :
                while ($query->have_posts()) : $query->the_post();
                    get_template_part('template-parts/content', 'search');
                endwhile;
            else :
                echo '<p>' . _e('Nenhum resultado encontrado.', 'trevofloors') . '</p>';
            endif;
            wp_reset_postdata();
            ?>
        </div>

        <!-- Load More Button -->
        <?php if ($query->max_num_pages > 1) : ?>
            <div class="load-more-container">
                <button id="load-more" data-current-page="1" data-max-pages="<?php echo $query->max_num_pages; ?>" class="load-more-button">
                    <?php _e('Carregar mais', 'trevofloors'); ?>
                </button>
            </div>
        <?php endif; ?>
    </div>
</div>


<?php get_footer(); ?>