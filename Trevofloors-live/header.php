<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php bloginfo('name'); ?> | <?php is_front_page() ? bloginfo('description') : wp_title(''); ?></title>
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
    <header class="site-header">
        <div class="header-content">
            <!-- Logo -->
            <div class="logo">
                <a href="<?php echo esc_url(home_url('/')); ?>" title="trevofloors">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/logo.svg" alt="Trevo Floors Logo" width="215" height="50">
                </a>
            </div>

            <!-- Navigation Menu -->
            <nav class="main-nav">
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'primary',
                    'menu_class' => 'nav-menu',
                    'container' => false,
                ));
                ?>
                <span class="menu-close">
                    <svg xmlns="http://www.w3.org/2000/svg" width="800px" height="800px" viewBox="-0.5 0 25 25" fill="none">
                        <path d="M3 21.32L21 3.32001" stroke="#000000" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M3 3.32001L21 21.32" stroke="#000000" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
            </nav>

            <!-- Simulador Button -->
            <div class="header-actions">
                <a href="https://trevofloors.pt/?roomvoStartVisualizer=true" class="simulator-button elementor-button button-filled" title="Simulador"><?php _e('Simulador', 'trevofloors'); ?></a>
                <!-- Search Icon -->
                <div class="header-icons">
                    <?php
                    $count = intval(get_user_favorites_count());
                    $class = $count === 0 ? 'active' : '';
                    ?>
                    <a href="https://clients.responsive-pixel.com/trevo-floors/favoritos/" class="icon favorite <?php echo esc_attr($class); ?>" data-count="<?php echo esc_attr($count); ?>">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="18" viewBox="0 0 20 18" fill="none">
                            <path d="M18.1908 6.6654C18.3204 6.7649 18.4179 6.89931 18.4715 7.05235C18.5128 7.20535 18.5092 7.36675 18.4611 7.51781C18.413 7.66887 18.3224 7.80338 18.1999 7.90572L14.6941 11.2523L15.543 16.0044C15.5733 16.1612 15.5574 16.3234 15.4972 16.4716C15.4371 16.6199 15.3351 16.7481 15.2034 16.841C15.0578 16.945 14.8824 17.0006 14.7026 17C14.5658 17.0004 14.4313 16.9658 14.3121 16.8996L9.98304 14.6574L5.63696 16.8912C5.49755 16.9641 5.3403 16.9972 5.18286 16.9868C5.02542 16.9765 4.87403 16.9231 4.74567 16.8327C4.61397 16.7397 4.51202 16.6115 4.45186 16.4633C4.39169 16.315 4.37583 16.1529 4.40613 15.996L5.25497 11.2439L1.74925 7.89735C1.64013 7.79003 1.56273 7.65545 1.52534 7.50806C1.48796 7.36066 1.492 7.20602 1.53703 7.06071C1.58623 6.91202 1.67673 6.7799 1.79827 6.67934C1.9198 6.57878 2.0675 6.51381 2.2246 6.4918L7.05453 5.78902L9.21908 1.47196C9.28859 1.33051 9.39711 1.21121 9.53223 1.12774C9.66734 1.04427 9.82358 1 9.98304 1C10.1425 1 10.2987 1.04427 10.4339 1.12774C10.569 1.21121 10.6775 1.33051 10.747 1.47196L12.9116 5.79739L17.7415 6.4918C17.9051 6.5056 18.0612 6.5659 18.1908 6.6654Z" stroke="#183254" stroke-width="1.2"/>
                        </svg>
                        <span class="user-fav-count"><?php echo do_shortcode('[user_favorite_count]'); ?></span>
                    </a>

                    <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        var favLink = document.querySelector('.icon.favorite');
                        var countSpan = favLink.querySelector('.user-fav-count');
                        var count = parseInt(favLink.getAttribute('data-count'));

                        // Initial class update
                        updateActiveClass(count);

                        // Listen for changes in favorite count
                        document.addEventListener('favoriteCountUpdated', function(e) {
                            var newCount = parseInt(e.detail.count);
                            countSpan.textContent = newCount; // Update displayed count
                            favLink.setAttribute('data-count', newCount); // Update data attribute
                            updateActiveClass(newCount);
                        });

                        function updateActiveClass(count) {
                            if (count === 0) {
                                favLink.classList.add('active');
                            } else if (count === 1) {
                                favLink.classList.remove('active');
                            }
                        }
                    });
                    </script>

                    <div class="favorites-container popup-favorites " id="popup-bar">
                        <div class="popup-wrapper">
                            <h4><?php _e('Favoritos', 'trevofloors'); ?></h4>
                            <?php echo do_shortcode('[user_favorites include_thumbnails="true" include_buttons="true" include_excerpts="true"]'); ?>
                        </div>
                    </div>

                    <a href="#" class="icon search" id="search-toggle"><span class="screen-reader-text"><?php _e('Procurar', 'trevofloors'); ?></span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 17 17" fill="none">
                            <path d="M8.08887 0.00976562C11.9021 0.201993 14.9343 3.3361 14.9346 7.1748L14.9258 7.54492C14.8426 9.17545 14.2101 10.661 13.2109 11.8262L16.1689 14.7676L16.2217 14.8252C16.462 15.1189 16.4441 15.5516 16.1689 15.8252C15.8936 16.0986 15.4584 16.1162 15.1631 15.877L15.1055 15.8252L12.1211 12.8574C10.9023 13.7923 9.37612 14.3505 7.71777 14.3506L7.3457 14.3408C3.65555 14.1547 0.697037 11.2135 0.509766 7.54492L0.5 7.1748C0.500255 3.21223 3.73189 0 7.71777 0L8.08887 0.00976562ZM7.71777 1.5C4.55203 1.5 2.00025 4.04891 2 7.1748C2 10.3009 4.55188 12.8506 7.71777 12.8506C9.09082 12.8505 10.3472 12.3696 11.3311 11.5713C11.3619 11.4401 11.4274 11.3152 11.5303 11.2129C11.6443 11.0995 11.7859 11.0312 11.9336 11.0059C12.8658 9.99487 13.4346 8.64947 13.4346 7.1748C13.4343 4.04905 10.8833 1.50022 7.71777 1.5Z" fill="#183254"/>
                        </svg>
                        <span class="close-search">
                            <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 17 17" fill="none">
                                <path d="M1 1L16 16M16 1L1 16" stroke="#183254" stroke-width="2"/>
                            </svg>
                        </span>
                    </a>
                </div>
                
                <!-- Hamburger Menu Button -->
                <div class="mobile-menu-toggle" aria-label="Toggle mobile menu">
                    <svg xmlns="http://www.w3.org/2000/svg" width="800px" height="800px" viewBox="0 0 24 24" fill="none">
                        <rect width="24" height="24" fill="white"/>
                        <path d="M6 12H18" stroke="#000000" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M6 15.5H18" stroke="#000000" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M6 8.5H18" stroke="#000000" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <span></span>
                </div>
           
            </div>
        </div>
        <!-- Search Bar -->
        <!-- <div class="search-bar" id="search-bar">
            <form role="search" method="get" class="search-form" action="<?php echo esc_url(home_url('/')); ?>">
                <label>
                    <span class="screen-reader-text"><?php _e('Search for:', 'trevofloors'); ?></span>
                    <input type="search" class="search-field" placeholder="TRD006" value="<?php echo get_search_query(); ?>" name="s" />
                </label>
                <button type="submit" class="search-submit"><span class="screen-reader-text"><?php _e('Search', 'trevofloors'); ?></span>🔍</button>
                <button type="button" class="search-close" id="search-close">✖</button>
            </form>
        </div> -->
        <div class="search-form-container popup-search " id="search-bar">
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


    </header>

    <?php wp_body_open(); ?>