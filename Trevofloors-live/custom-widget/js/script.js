(function($) {
    'use strict';

    var TrevoLiveSlider = function($scope, $) {
        var trevoliveSlider = $scope.find('.live-on-slider');

        // Make sure .live-on-slider exists before initializing
        if (trevoliveSlider.length) {
            trevoliveSlider.slick({
                slidesToShow: 1,
                slidesToScroll: 1,
                vertical: true,
                verticalSwiping: true,
                arrows: false,
                swipeToSlide: true,
                focusOnSelect: true,
                infinite: false,
                dots: false, // Default: hide dots
                // Responsive settings
                responsive: [{
                    breakpoint: 768, // Adjust this value as needed (e.g., mobile < 768px)
                    settings: {
                        dots: true // Show dots on screens smaller than 768px
                    }
                }]
            });

            // Initialize progress bar
            var $progressBar = $scope.find('.progress');
            var $progressBarLabel = $scope.find('.slider__label');

            // Update progress bar on slide change
            trevoliveSlider.on('beforeChange', function(event, slick, currentSlide, nextSlide) {
                var calc = (nextSlide / (slick.slideCount - 1)) * 100; // Calculate percentage
                $progressBar
                    .css('background-size', '100% ' + calc + '%') // Vertical progress
                    .attr('aria-valuenow', calc);
                $progressBarLabel.text(calc + '% completed');
            });

            // Set initial progress bar state
            $progressBar
                .css('background-size', '100% 0%')
                .attr('aria-valuenow', 0);
            $progressBarLabel.text('0% completed');

            // Add mouse wheel event listener
            trevoliveSlider.on('wheel', function(e) {
                var slickObj = $(this).slick('getSlick');
                var currentSlide = slickObj.currentSlide;
                var slideCount = slickObj.slideCount;

                if (e.originalEvent.deltaY > 0) {
                    // Scroll down
                    if (currentSlide < slideCount - 1) {
                        // Not at the last slide, go to next slide
                        e.preventDefault(); // Prevent page scrolling
                        $(this).slick('slickNext');
                    }
                    // At the last slide, allow default page scrolling (do nothing)
                } else {
                    // Scroll up
                    if (currentSlide > 0) {
                        // Not at the first slide, go to previous slide
                        e.preventDefault(); // Prevent page scrolling
                        $(this).slick('slickPrev');
                    }
                    // At the first slide, allow default page scrolling (do nothing)
                }
            });
        }
    };

    var TrevoSlider = function($scope, $) {
        var trevoSlider = $scope.find('.trevo-slick-slider');
        trevoSlider.slick({
            slidesToShow: 1,
            slidesToScroll: 1,
            autoplay: true,
            arrows: false,
            dots: false,
            autoplaySpeed: 6000,
            fade: true,
            prevArrow: $scope.find('.trevo-prev'),
            nextArrow: $scope.find('.trevo-next'),
            // responsive: [
            //     {
            //         breakpoint: 881,
            //         settings: {
            //             slidesToShow: 1,
            //             slidesToScroll: 1
            //         }
            //     },
            //     {
            //         breakpoint: 768,
            //         settings: {
            //             slidesToShow: 1,
            //             slidesToScroll: 1
            //         }
            //     }
            // ]
        });

        // Custom arrow click handlers
        var prev = $scope.find('.trevo-prev');
        var next = $scope.find('.trevo-next');
        prev.click(function () {
            trevoSlider.slick('slickPrev');
        });

        next.click(function () {
            trevoSlider.slick('slickNext');
        });

        // // Flip card effect for only the clicked slide
        // $scope.find('.flip-platform-card').on("click", function (event) {
        //     event.stopPropagation(); // Prevent click from bubbling to the window
        //     $scope.find('.hover-content').removeClass("active");
        //     $(this).closest('.slide-item').find(".hover-content").addClass("active");
        // });

        // $scope.find('.platform-flip-image').on("click", function (event) {
        //     event.stopPropagation(); // Prevent click from bubbling to the window
        //     $(this).closest('.slide-item').find(".hover-content").removeClass("active");
        // });

        // // Click outside to remove 'active' class
        // $(window).on('click', function () {
        //     $scope.find('.hover-content').removeClass('active');
        // });

        // // Prevent window click event when clicking inside slide-item
        // $scope.find('.slide-item').on("click", function (event) {
        //     event.stopPropagation(); // Prevents closing when clicking inside the slide item
        // });
    }


    var isEditMode = false;

    $(window).on('elementor/frontend/init', function() {
        if (elementorFrontend.isEditMode()) {
            isEditMode = true;
        }
        elementorFrontend.hooks.addAction('frontend/element_ready/trevo_slider.default', TrevoSlider);
        elementorFrontend.hooks.addAction('frontend/element_ready/trevo_live_on_slider.default', TrevoLiveSlider);
    });

})(jQuery);