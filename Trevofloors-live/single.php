<?php

get_header();

?>

    <section class=" single-post-section section-padding bottom">
    
        <?php 
        if(have_posts()):

            while(have_posts()){
                the_post();
                
                // Get the featured image URL
                $thumbnail_url = get_the_post_thumbnail_url(get_the_ID(), 'full'); // 'full' size ensures original resolution
                ?>
                <div class="container-fluid">
                    <div class="feature-image-section" style="background-image: url('<?php echo esc_url($thumbnail_url); ?>');">
                        <?php
                        $categories = get_the_terms($product_id, 'category');

                        if ($categories && !is_wp_error($categories)) {
                            $category_names = array();
                            foreach ($categories as $category) {
                                $category_link = get_term_link($category);
                                // Translatable label
                                $category_names[] = '<span>' . esc_html($category->name) . '</span>';
                            }
                            ?>
                            <div class="post-categories"> 
                                <?php echo implode(', ', $category_names); ?>
                            </div>
                            <?php
                        }
                        ?>
                        <h1 class="entry-title"><?php the_title(); ?></h1>
                    </div>
                </div>
                <div class="container">
                    <div class="post-content-wrapper">
                        <?php the_content(); ?>
                    </div>
                </div>
                <?php
            }

        endif;
        ?>
    </section>
    <?php echo do_shortcode('[custom_posts_slider]'); ?>
    <section class="related-post-section section-padding">
        <div class="container">
        	<h2><?php echo _e('Continue a explorar', 'trevofloors'); ?></h2>
        	<?php echo do_shortcode('[related_posts]');?>
        </div>
    </section>

<?php 

get_footer();
?>