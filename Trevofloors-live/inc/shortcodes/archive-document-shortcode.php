<?php
function documents_shortcode() {
    ob_start();

    // Get all collections (parent categories)
    $collections = get_terms(array(
        'taxonomy'   => 'coleções_category',
        'hide_empty' => true,
        'hierarchical' => true,
    ));

    // Count total published documents
    $total_documents = wp_count_posts('documentos')->publish;

    $initial_limit = 12;
    ?>
    <div class="post-category-section document-category-section">
        <div class="post-title-section">
            <h4><?php echo _e('Coleções', 'trevofloors'); ?></h4>
        </div>
        <!-- Collection Buttons -->
        <div class="collection-buttons post-categories">
            <ul>
                <?php if (!empty($collections) && !is_wp_error($collections)) : ?>
                    <?php foreach ($collections as $collection) : ?>
                        <?php if ($collection->parent == 0) : // Only show top-level collections ?>
                            <li class="collection-button" data-collection-id="<?php echo esc_attr($collection->term_id); ?>">
                                <a href="#" class="collection-filter" data-collection="<?php echo esc_attr($collection->term_id); ?>" data-name="<?php echo esc_attr($collection->name); ?>"><?php echo esc_html($collection->name); ?></a>
                                <?php
                                // Check if this collection has child collections
                                $children = get_term_children($collection->term_id, 'coleções_category');
                                if (!empty($children)) :
                                    ?>
                                    <ul class="sub-menu">
                                        <?php foreach ($children as $child_id) {
                                            $child = get_term($child_id, 'coleções_category');
                                            ?>
                                            <li>
                                                <a href="#" class="collection-filter" data-collection="<?php echo esc_attr($child->term_id); ?>" data-name="<?php echo esc_attr($child->name); ?>">
                                                    <?php echo esc_html($child->name); ?>
                                                </a>
                                            </li>
                                            <?php
                                        }
                                        ?>
                                    </ul>
                                    <?php
                                endif;
                                ?>
                            </li>
                            <?php
                        endif;
                    endforeach; ?>
                <?php else : ?>
            
                <p><?php _e('No collections found.', 'trevofloors'); ?></p>
                <?php endif; ?>
            </ul>
        </div>
    </div>
    <div class="post-category-section document-sub-category-section">
        <!-- Types Buttons -->
        <div class="post-title-section">
            <h4><?php echo _e('Documentos', 'trevofloors'); ?></h4>
        </div>

        <div class="type-buttons post-categories">
            <ul>
                <?php
                $types = get_terms(array(
                    'taxonomy'   => 'tipos_category',
                    'hide_empty' => true,
                    'hierarchical' => true,
                ));

                if (!empty($types) && !is_wp_error($types)) :
                    foreach ($types as $type) :
                        if ($type->parent == 0) : // Only show top-level types
                            ?>
                            <li class="type-button category-button" data-type-id="<?php echo esc_attr($type->term_id); ?>">
                                <a href="#" class="type-filter" data-type="<?php echo esc_attr($type->term_id); ?>" data-name="<?php echo esc_attr($type->name); ?>"><?php echo esc_html($type->name); ?></a>
                                <?php
                                // Check if this type has child types
                                $children = get_term_children($type->term_id, 'tipos_category');
                                if (!empty($children)) :
                                    ?>
                                    <ul class="sub-menu">
                                        <?php foreach ($children as $child_id) {
                                            $child = get_term($child_id, 'tipos_category');
                                            ?>
                                            <li>
                                                <a href="#" class="type-filter" data-type="<?php echo esc_attr($child->term_id); ?>" data-name="<?php echo esc_attr($child->name); ?>">
                                                    <?php echo esc_html($child->name); ?>
                                                </a>
                                            </li>
                                            <?php
                                        }
                                        ?>
                                    </ul>
                                    <?php
                                endif;
                                ?>
                            </li>
                            <?php
                        endif;
                    endforeach;
                else :
                    ?>
                    <p><?php _e('No types found.', 'trevofloors'); ?></p>
                    <?php
                endif;
                ?>
            </ul>
        </div>
    </div>
    
    <!-- Documents List -->
    <div id="documents-list" class="three-posts-grid">
        <?php get_more_documents($initial_limit, 0); // Load the first 9 documents ?>
    </div>

    <?php if ($total_documents > $initial_limit) : ?>
        <div class="load-more-wrapper">
            <button id="load-more-documents" data-page="1" data-total="<?php echo esc_attr($total_documents); ?>"><?php _e('Carregar mais', 'trevofloors'); ?></button>
        </div>
    <?php endif; ?>

    <?php return ob_get_clean();
}
add_shortcode('documents_list', 'documents_shortcode');


function get_more_documents($limit, $offset, $collection = 0, $type = 0) {
    $args = array(
        'post_type'      => 'documentos',
        'posts_per_page' => $limit,
        'offset'         => $offset,
    );

    if ($collection) {
        $args['tax_query'][] = array(
            'taxonomy' => 'coleções_category',
            'field'    => 'term_id',
            'terms'    => $collection
        );
    }

    if ($type) {
        $args['tax_query'][] = array(
            'taxonomy' => 'tipos_category',
            'field'    => 'term_id',
            'terms'    => $type
        );
    }

    $query = new WP_Query($args);

    if ($query->have_posts()) :
        while ($query->have_posts()) : $query->the_post(); 
            $pdf_file = get_field('document_upload'); 
            $post_title = get_the_title();
            $featured_image = get_the_post_thumbnail_url(get_the_ID(), 'medium');
            $default_image = get_template_directory_uri() . '/assets/img/pdf.webp'; // Path to default image
            $image_url = $featured_image ? $featured_image : $default_image;
            ?>

            <div class="document-item download-trigger" data-file="<?php echo esc_url($pdf_file); ?>">
                <div class="document-image">
                    <?php
                    if (has_post_thumbnail()) {
                        the_post_thumbnail('medium');
                    } else {
                        echo '<img src="' . get_template_directory_uri() . '/assets/img/pdf.webp" class="default-image" alt="Document">';
                    }
                    ?>
                </div>
                <div class="document-content">
                    <span><?php echo esc_html($post_title); ?></span>
                    <span class="download-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14" fill="none">
                            <path d="M12.9844 9.20654C13.3983 9.20677 13.7342 9.5426 13.7344 9.95654V12.231L13.7266 12.3413L13.7021 12.4487C13.5577 12.9248 13.3246 13.3586 12.8682 13.6226C12.46 13.8585 11.9846 13.8849 11.585 13.8911H2.16211C2.14969 13.8911 2.13644 13.8908 2.12402 13.8901C1.66923 13.8671 1.21245 13.7999 0.825195 13.5503C0.465872 13.3185 0.256084 12.9897 0.108398 12.645L0.0488281 12.4966C0.0167056 12.4117 0 12.3217 0 12.231V9.95654C0.000159301 9.54247 0.335885 9.20654 0.75 9.20654C1.16392 9.20677 1.49984 9.5426 1.5 9.95654V12.0786C1.57531 12.2469 1.62237 12.279 1.63867 12.2896C1.68143 12.3169 1.80317 12.3706 2.1875 12.3911H11.5615C11.7507 12.3882 11.8819 12.3788 11.9785 12.3628C12.0707 12.3475 12.1068 12.3297 12.1172 12.3237C12.1214 12.3213 12.1326 12.3148 12.1533 12.2837C12.1739 12.2525 12.201 12.1966 12.2344 12.103V9.95654C12.2345 9.54253 12.5703 9.20665 12.9844 9.20654ZM6.86523 0.108887C7.27939 0.108887 7.61514 0.444753 7.61523 0.858887V8.84326L9.21777 7.55322L9.28027 7.5083C9.59874 7.3009 10.0287 7.36442 10.2725 7.6665C10.5161 7.96892 10.4872 8.40325 10.2168 8.67041L10.1592 8.72119L7.33594 10.9956C7.06129 11.2168 6.66916 11.2168 6.39453 10.9956L3.57129 8.72119L3.51465 8.67041C3.24407 8.40327 3.21436 7.96898 3.45801 7.6665C3.70158 7.36426 4.13164 7.30115 4.4502 7.5083L4.5127 7.55322L6.11523 8.84326V0.858887C6.11533 0.444882 6.45126 0.109095 6.86523 0.108887Z" fill="#E6DDD2"/>
                        </svg>
                    </span>
                </div>
            </div>

        <?php endwhile;?>
            <script>
                document.querySelectorAll('.download-trigger').forEach(item => {
                    item.style.cursor = 'pointer';
                    item.addEventListener('click', function (e) {
                        e.preventDefault();
                        e.stopPropagation(); // Prevents bubbling issues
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
        <?php
    else : ?>
        <p><?php _e('Nenhum documento encontrado.', 'trevofloors'); ?></p>
    <?php endif;

    wp_reset_postdata();
}

function load_more_documents() {
    $page = isset($_POST['page']) ? intval($_POST['page']) : 0;
    $collection_id = isset($_POST['collection']) ? intval($_POST['collection']) : 0;
    $type_id = isset($_POST['type']) ? intval($_POST['type']) : 0;

    $args = array(
        'post_type'      => 'documentos',
        'posts_per_page' => 12,
        'offset'         => $page * 12,
    );

    if ($collection_id) {
        $args['tax_query'][] = array(
            'taxonomy' => 'coleções_category',
            'field'    => 'term_id',
            'terms'    => $collection_id
        );
    }

    if ($type_id) {
        $args['tax_query'][] = array(
            'taxonomy' => 'tipos_category',
            'field'    => 'term_id',
            'terms'    => $type_id
        );
    }
    if (!empty($tax_query)) {
        $tax_query['relation'] = 'AND'; // Apply both filters together
        $args['tax_query'] = $tax_query;
    }

    $query = new WP_Query($args);

    if ($query->have_posts()) :
        while ($query->have_posts()) : $query->the_post();
            $pdf_file = get_field('document_upload'); 
            $post_title = get_the_title();
            $featured_image = get_the_post_thumbnail_url(get_the_ID(), 'medium');
            $default_image = get_template_directory_uri() . '/assets/img/pdf.webp'; // Path to default image
            $image_url = $featured_image ? $featured_image : $default_image;
        ?>

        <div class="document-item download-trigger" data-file="<?php echo esc_url($pdf_file); ?>">
            <div class="document-image">
                <?php
                if (has_post_thumbnail()) {
                    the_post_thumbnail('medium');
                } else {
                    echo '<img src="' . get_template_directory_uri() . '/assets/img/pdf.webp" class="default-image" alt="Document">';
                }
                ?>
            </div>
            <div class="document-content">
                <span><?php echo esc_html($post_title); ?></span>
                <span class="download-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14" fill="none">
                        <path d="M12.9844 9.20654C13.3983 9.20677 13.7342 9.5426 13.7344 9.95654V12.231L13.7266 12.3413L13.7021 12.4487C13.5577 12.9248 13.3246 13.3586 12.8682 13.6226C12.46 13.8585 11.9846 13.8849 11.585 13.8911H2.16211C2.14969 13.8911 2.13644 13.8908 2.12402 13.8901C1.66923 13.8671 1.21245 13.7999 0.825195 13.5503C0.465872 13.3185 0.256084 12.9897 0.108398 12.645L0.0488281 12.4966C0.0167056 12.4117 0 12.3217 0 12.231V9.95654C0.000159301 9.54247 0.335885 9.20654 0.75 9.20654C1.16392 9.20677 1.49984 9.5426 1.5 9.95654V12.0786C1.57531 12.2469 1.62237 12.279 1.63867 12.2896C1.68143 12.3169 1.80317 12.3706 2.1875 12.3911H11.5615C11.7507 12.3882 11.8819 12.3788 11.9785 12.3628C12.0707 12.3475 12.1068 12.3297 12.1172 12.3237C12.1214 12.3213 12.1326 12.3148 12.1533 12.2837C12.1739 12.2525 12.201 12.1966 12.2344 12.103V9.95654C12.2345 9.54253 12.5703 9.20665 12.9844 9.20654ZM6.86523 0.108887C7.27939 0.108887 7.61514 0.444753 7.61523 0.858887V8.84326L9.21777 7.55322L9.28027 7.5083C9.59874 7.3009 10.0287 7.36442 10.2725 7.6665C10.5161 7.96892 10.4872 8.40325 10.2168 8.67041L10.1592 8.72119L7.33594 10.9956C7.06129 11.2168 6.66916 11.2168 6.39453 10.9956L3.57129 8.72119L3.51465 8.67041C3.24407 8.40327 3.21436 7.96898 3.45801 7.6665C3.70158 7.36426 4.13164 7.30115 4.4502 7.5083L4.5127 7.55322L6.11523 8.84326V0.858887C6.11533 0.444882 6.45126 0.109095 6.86523 0.108887Z" fill="#E6DDD2"/>
                    </svg>
                </span>
            </div>
        </div>

        <script>
        document.querySelectorAll('.download-trigger').forEach(item => {
            item.style.cursor = 'pointer';
            item.addEventListener('click', function () {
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

        <?php endwhile;
    else : ?>
        <p><?php _e('Nenhum documento encontrado.', 'trevofloors'); ?></p>
    <?php endif;

    wp_reset_postdata();
    wp_die();
}
add_action('wp_ajax_load_more_documents', 'load_more_documents');
add_action('wp_ajax_nopriv_load_more_documents', 'load_more_documents');