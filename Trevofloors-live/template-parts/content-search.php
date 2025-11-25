<article class="search-result post-item">
    <?php if (has_post_thumbnail()) : ?>
        <a href="<?php the_permalink(); ?>" class="post-image">
            <?php the_post_thumbnail('full', array('class' => 'result-image')); ?>
        </a>
    <?php else : ?>
        <a href="<?php the_permalink(); ?>" class="post-image"></a>
    <?php endif; ?>
    <?php if (get_post_type() === 'products') : ?>
        <?php echo do_shortcode('[favorite_button post_id=""]'); ?>
    <?php endif; ?>
    <h4><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h4>
    <p class="result-excerpt"><?php echo wp_trim_words(get_the_excerpt(), 10); ?></p>
    <a href="<?php the_permalink(); ?>" class="read-more elementor-button"><?php _e('Ver mais', 'trevofloors'); ?></a>

</article>