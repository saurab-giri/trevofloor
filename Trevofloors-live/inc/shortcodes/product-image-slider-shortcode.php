<?php
/*function product_gallery_slider_shortcode() {
    ob_start(); // Start output buffering

    // Get the gallery field
    $gallery = get_field('product_gallery');

    if ($gallery) {
        ?>
        <div class="custom-swiper-container">
            <div class="swiper-wrapper">
                <?php
                foreach ($gallery as $image) {
                    ?>
                    <div class="swiper-slide">
                        <img src="<?php echo esc_url($image); ?>" alt="Gallery Image" />
                    </div>
                    <?php
                }
                ?>
                <?php
                $first_slide = true; // Flag to mark the first slide
                foreach ($gallery as $image) {
                
                    ?>
                    <div class="swiper-slide <?php echo $first_slide ? 'swiper-slide-active' : ''; ?>">
                        <img src="<?php echo esc_url($image); ?>" alt="Gallery Image" />
                    </div>
                    <?php
                    $first_slide = false; // Reset flag after first slide
                }
                ?>
            </div>
            <!-- Add navigation -->
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>

            <!-- Add pagination -->
            <!-- <div class="swiper-pagination"></div> -->
        </div>
        <?php
    } else {
        echo esc_html_e('Nenhuma imagem encontrada na galeria.', 'trevofloors');

    }

    // Initialize Swiper (inline script)
    ?>
    <?php
    return ob_get_clean(); // Return the buffered output
}
add_shortcode('product_gallery_slider', 'product_gallery_slider_shortcode');*/

function slick_slider_shortcode() {
  ob_start();
  ?>
  <!-- Swiper CSS -->
  
      <div class="product-slider swiper">
        <div class="swiper-wrapper">
          <?php
          $images = get_field('product_gallery');
          if ($images) :
            foreach ($images as $index => $image) : ?>
              <div class="swiper-slide">  
                <img src="<?php echo esc_url($image); ?>" alt="Gallery Image" style="width: 100%; height: auto;" />
              </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </div>
      <!-- Custom Navigation -->
      <div class="custom-navigation-arrow">
        <div class="custom-next">
          <svg xmlns="http://www.w3.org/2000/svg" width="5" height="8" viewBox="0 0 5 8" fill="none">
            <path d="M4.46484 7.53564L0.92931 4.00011L4.46484 0.464577" stroke="#183254" stroke-width="1.3" stroke-linejoin="round"/>
          </svg>
        </div>
        <div class="custom-prev">
          <svg xmlns="http://www.w3.org/2000/svg" width="5" height="8" viewBox="0 0 5 8" fill="none">
            <path d="M0.535156 7.53564L4.07069 4.00011L0.535157 0.464577" stroke="#183254" stroke-width="1.3" stroke-linejoin="round"/>
          </svg>
        </div>
        
      </div>
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const swiper = new Swiper('.product-slider', {
        loop: true,
        slidesPerView: 'auto',
        slidesPerGroup: 'auto',
        speed: 500,
        delay: 5000,
        slidesPerGroup: 1,
        navigation: {
          nextEl: '.custom-prev',
          prevEl: '.custom-next',
        },
        spaceBetween: 20,
      });
    });
  </script>
  <?php
  return ob_get_clean();
}
add_shortcode('slick_slider', 'slick_slider_shortcode');
?>