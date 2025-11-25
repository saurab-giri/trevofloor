jQuery(document).ready(function($) {

    $(window).on('scroll', function() {
        if ($(this).scrollTop() >= 50) {
          $('header').addClass('sticky');
        } else {
          $('header').removeClass('sticky');
        }
    });

    //mobile menu
    $('.mobile-menu-toggle').on('click', function() {
        $(this).toggleClass('active');
        $('.main-nav').toggleClass('active');
    });

    $('.nav-menu a').on('click', function() {
        $('.mobile-menu-toggle').removeClass('active');
        $('.main-nav').removeClass('active');
    });


    var searchToggle = $('#search-toggle');
    var searchBar = $('#search-bar');
    var searchClose = $('#search-close');
    var searchInput = $('.search-field');

    // Toggle search bar and switch icon
    searchToggle.on('click', function(e) {
        e.preventDefault();
        
        if (searchBar.hasClass('active')) {
            // If already open, close it
            searchBar.removeClass('active');
            searchToggle.removeClass('active');
        } else {
            // If closed, open it
            searchBar.addClass('active');
            searchToggle.addClass('active');
        }
    });

    // Close button: clear input
    searchClose.on('click', function() {
        searchInput.val('');
        // searchInput.trigger('focus'); // Optional: keep focus after clearing
    });

    // Show/hide close button based on input focus and value
    searchInput.on('input focus', function() {
        if ($(this).val().length > 0) {
            searchClose.addClass('visible');
        } else {
            searchClose.removeClass('visible');
        }
    });

    searchInput.on('blur', function() {
        setTimeout(function() {
            searchClose.removeClass('visible');
        }, 150); // Small delay to allow click on close icon
    });

    const searchClear = $('.search-clear');
    const searchField = $('.search-field');

    // Clear input and hide button
    searchClear.on('click', function () {
        searchField.val('').trigger('input'); // Clear + trigger input handler
        searchField.focus();
    });

    // Show/hide clear button based on input value
    searchField.on('input', function () {
        if ($(this).val().length > 0) {
            searchClear.show();
        } else {
            searchClear.hide();
        }
    });

    // Initial check on page load
    $(document).ready(function () {
        if (searchField.val().length === 0) {
            searchClear.hide();
        }
    });

    // Handle category filter click
    $('.category-filter').on('click', function(e) {
        e.preventDefault();

        var catId = $(this).data('category');
        var catName = $(this).data('name');

        $('.category-filter').removeClass('active');
        $(this).addClass('active');

        var newUrl = new URL(window.location.href);
        newUrl.searchParams.set('category', catName);
        history.pushState(null, '', newUrl.toString());

        $('#load-more-posts').remove();

        $.ajax({
            url: ajax_object.ajax_url,
            type: 'POST',
            data: {
                action: 'load_more_posts',
                page: 0,
                category: catId
            },
            // beforeSend: function() {
            //     $('#posts-list').html('<p>Carregando...</p>');
            // },
            success: function(response) {
                $('#posts-list').html(response);
                var totalPosts = $('#load-more-posts').data('total');
                if (totalPosts > 9) {
                    var resetButton = '<div class="load-more-wrapper"><button id="load-more-posts" data-page="1" data-total="'+totalPosts+'">Carregar mais</button></div>';
                    $('#posts-list').after(resetButton);
                }
            }
        });
    });

    // Load more posts
    $('#load-more-posts').on('click', function() {
        var button = $(this);
        var page = button.data('page');
        var total = button.data('total');

        $.ajax({
            url: ajax_object.ajax_url,
            type: 'POST',
            data: {
                action: 'load_more_posts',
                page: page
            },
            beforeSend: function() {
                button.text(trevofloorsL10n.loading_text);
            },
            success: function(response) {
                if ($.trim(response).length === 0) {
                    button.remove();
                } else {
                    $('#posts-list').append(response);
                    button.data('page', page + 1);
                    button.text('Carregar mais');
                    if ((page + 1) * 9 >= total) {
                        button.remove();
                    }
                }
            }
        });
    });
    
    //product archive js
    // Handle category filter click
    $('.product-category-filter').on('click', function(e) {
        e.preventDefault();

        var catId = $(this).data('category');
        var catNames = $(this).data('name');

        $('.product-category-filter').removeClass('active');
        $(this).addClass('active');

        var newUrl = new URL(window.location.href);
        newUrl.searchParams.set('category', catNames);
        history.pushState(null, '', newUrl.toString());

        $('#load-more-products').remove();

        $.ajax({
            url: ajax_object.ajax_url,
            type: 'POST',
            data: {
                action: 'load_more_products',
                page: 0,
                category: catId
            },
            // beforeSend: function() {
            //     $('#products-list').html(trevofloorsL10n.loading_text);
            // },
            success: function(response) {
                $('#products-list').html(response);
                var totalProducts = $('#load-more-products').data('total');
                if (totalProducts > 9) {
                    var resetButton = '<div class="load-more-wrapper"><button id="load-more-products" data-page="1" data-total="'+totalProducts+'">Carregar mais</button></div>';
                    $('#products-list').after(resetButton);
                }
            }
        });
    });

    // Load more products
    $(document).on('click', '#load-more-products', function() {
        var button = $(this);
        var page = button.data('page');
        var total = button.data('total');

        $.ajax({
            url: ajax_object.ajax_url,
            type: 'POST',
            data: {
                action: 'load_more_products',
                page: page
            },
            beforeSend: function() {
                button.text(trevofloorsL10n.loading_text);
            },
            success: function(response) {
                if ($.trim(response).length === 0) {
                    button.remove();
                } else {
                    $('#products-list').append(response);
                    button.data('page', page + 1);
                    button.text(trevofloorsL10n.load_more_tex);
                    if ((page + 1) * 9 >= total) {
                        button.remove();
                    }
                }
            }
        });
    });

    //search page js
    //handle load more on search page
    $('#load-more').on('click', function(e) {
        e.preventDefault();

        var button = $(this);
        var page = parseInt(button.data('current-page'));
        var maxPages = parseInt(button.data('max-pages'));
        var searchQuery = $('.search-field').val();

        if (page >= maxPages) {
            button.remove(); // Remove button when no more pages
            return;
        }

        $.ajax({
            url: ajax_object.ajax_url,
            type: 'POST',
            data: {
                action: 'load_more_search',
                page: page,
                query: searchQuery
            },
            beforeSend: function() {
                button.text(trevofloorsL10n.loading_text);
            },
            success: function(response) {
                $('#search-results').append(response);
                button.data('current-page', page + 1);
                button.text(trevofloorsL10n.load_more_text);

                // Hide button if all pages are loaded
                if (page + 1 >= maxPages) {
                    button.remove();
                }
            }
        });
    });

    //Document page js
    // Handle collection filter click
    // $('.collection-filter').on('click', function(e) {
    //     e.preventDefault();

    //     var collectionId = $(this).data('collection');
    //     var collectionName = $(this).data('name');

    //     $('.collection-filter').removeClass('active');
    //     $(this).addClass('active');

    //     var newUrl = new URL(window.location.href);
    //     newUrl.searchParams.set('collection', collectionName);
    //     history.pushState(null, '', newUrl.toString());

    //     $('#load-more-documents').remove();

    //     $.ajax({
    //         url: ajax_object.ajax_url,
    //         type: 'POST',
    //         data: {
    //             action: 'load_more_documents',
    //             page: 0,
    //             collection: collectionId
    //         },
    //         // beforeSend: function() {
    //         //     $('#documents-list').html('<p>Carregando...</p>');
    //         // },
    //         success: function(response) {
    //             $('#documents-list').html(response);
    //             var totalDocuments = $('#load-more-documents').data('total');
    //             if (totalDocuments > 12) {
    //                 var resetButton = '<div class="load-more-wrapper"><button id="load-more-documents" data-page="1" data-total="'+totalDocuments+'">Carregar mais</button></div>';
    //                 $('#documents-list').after(resetButton);
    //             }
    //         }
    //     });
    // });

    // Handle collection filter click
    $(document).on('click', '.collection-filter', function(e) {
        e.preventDefault();

        var collectionId = $(this).data('collection');
        var collectionName = $(this).data('name');

        // Check if the clicked button is already active
        if ($(this).hasClass('active')) {
            // Remove the active class
            $('.collection-filter').removeClass('active');

            // Remove the collection parameter from the URL
            var newUrl = new URL(window.location.href);
            newUrl.searchParams.delete('name');
            history.pushState(null, '', newUrl.toString());

            // Reset the AJAX request to load all documents
            $.ajax({
                url: ajax_object.ajax_url,
                type: 'POST',
                data: {
                    action: 'load_more_documents',
                    page: 0
                },
                // beforeSend: function() {
                //     $('#documents-list').html('<p>Carregando...</p>');
                // },
                success: function(response) {
                    $('#documents-list').html(response);
                    var totalDocuments = $('#load-more-documents').data('total');
                    if (totalDocuments > 9) {
                        var resetButton = '<div class="load-more-wrapper"><button id="load-more-documents" data-page="1" data-total="'+totalDocuments+'">Carregar mais</button></div>';
                        $('#documents-list').after(resetButton);
                    }
                }
            });

            return; // Exit early since we're resetting the filter
        }

        // If not already active, proceed with filtering
        $('.collection-filter').removeClass('active');
        $(this).addClass('active');

        var newUrl = new URL(window.location.href);
        newUrl.searchParams.set('name', collectionName);
        history.pushState(null, '', newUrl.toString());

        $('#load-more-documents').remove();

        $.ajax({
            url: ajax_object.ajax_url,
            type: 'POST',
            data: {
                action: 'load_more_documents',
                page: 0,
                collection: collectionId
            },
            // beforeSend: function() {
            //     $('#documents-list').html('<p>Carregando...</p>');
            // },
            success: function(response) {
                $('#documents-list').html(response);
                var totalDocuments = $('#load-more-documents').data('total');
                if (totalDocuments > 9) {
                    var resetButton = '<div class="load-more-wrapper"><button id="load-more-documents" data-page="1" data-total="'+totalDocuments+'">Carregar mais</button></div>';
                    $('#documents-list').after(resetButton);
                }
            }
        });
    });


    // // Handle type filter click
    // $('.type-filter').on('click', function(e) {
    //     e.preventDefault();

    //     var typeId = $(this).data('type');
    //     var typeName = $(this).data('name');

    //     $('.type-filter').removeClass('active');
    //     $(this).addClass('active');

    //     var newUrl = new URL(window.location.href);
    //     newUrl.searchParams.set('type', typeName);
    //     history.pushState(null, '', newUrl.toString());

    //     $('#load-more-documents').remove();

    //     $.ajax({
    //         url: ajax_object.ajax_url,
    //         type: 'POST',
    //         data: {
    //             action: 'load_more_documents',
    //             page: 0,
    //             type: typeId
    //         },
    //         // beforeSend: function() {
    //         //     $('#documents-list').html('<p>Carregando...</p>');
    //         // },
    //         success: function(response) {
    //             $('#documents-list').html(response);
    //             var totalDocuments = $('#load-more-documents').data('total');
    //             if (totalDocuments > 12) {
    //                 var resetButton = '<div class="load-more-wrapper"><button id="load-more-documents" data-page="1" data-total="'+totalDocuments+'">Carregar mais</button></div>';
    //                 $('#documents-list').after(resetButton);
    //             }
    //         }
    //     });
    // });

    // Handle type filter click
    $(document).on('click', '.type-filter', function(e) {
        e.preventDefault();

        var typeId = $(this).data('type');
        var typeName = $(this).data('name');

        // Check if the clicked button is already active
        if ($(this).hasClass('active')) {
            // Remove the active class
            $('.type-filter').removeClass('active');

            // Remove the type parameter from the URL
            var newUrl = new URL(window.location.href);
            newUrl.searchParams.delete('type');
            history.pushState(null, '', newUrl.toString());

            // Reset the AJAX request to load all documents
            $.ajax({
                url: ajax_object.ajax_url,
                type: 'POST',
                data: {
                    action: 'load_more_documents',
                    page: 0
                },
                // beforeSend: function() {
                //     $('#documents-list').html('<p>Carregando...</p>');
                // },
                success: function(response) {
                    $('#documents-list').html(response);
                    var totalDocuments = $('#load-more-documents').data('total');
                    if (totalDocuments > 9) {
                        var resetButton = '<div class="load-more-wrapper"><button id="load-more-documents" data-page="1" data-total="'+totalDocuments+'">Carregar mais</button></div>';
                        $('#documents-list').after(resetButton);
                    }
                }
            });

            return; // Exit early since we're resetting the filter
        }

        // If not already active, proceed with filtering
        $('.type-filter').removeClass('active');
        $(this).addClass('active');

        var newUrl = new URL(window.location.href);
        newUrl.searchParams.set('type', typeName);
        history.pushState(null, '', newUrl.toString());

        $('#load-more-documents').remove();

        $.ajax({
            url: ajax_object.ajax_url,
            type: 'POST',
            data: {
                action: 'load_more_documents',
                page: 0,
                type: typeId
            },
            // beforeSend: function() {
            //     $('#documents-list').html('<p>Carregando...</p>');
            // },
            success: function(response) {
                $('#documents-list').html(response);
                var totalDocuments = $('#load-more-documents').data('total');
                if (totalDocuments > 9) {
                    var resetButton = '<div class="load-more-wrapper"><button id="load-more-documents" data-page="1" data-total="'+totalDocuments+'">Carregar mais</button></div>';
                    $('#documents-list').after(resetButton);
                }
            }
        });
    });

    // Load more documents
    
    $('#load-more-documents').on('click', function(e) {
        var button = $(this);
        var page = button.data('page');
        var total = button.data('total');

        $.ajax({
            url: ajax_object.ajax_url,
            type: 'POST',
            data: {
                action: 'load_more_documents',
                page: page
            },
            beforeSend: function() {
                button.text(trevofloorsL10n.loading_text);
            },
            success: function(response) {
                if ($.trim(response).length === 0) {
                    button.remove();
                } else {
                    $('#documents-list').append(response);
                    button.data('page', page + 1);
                    button.text(trevofloorsL10n.load_more_tex);
                    if ((page + 1) * 12 >= total) {
                        button.remove();
                    }
                }
            }
        });
    });

    $('.gallery_slider .elementor-widget-container .swiper .swiper-slide').css('width', '330px');
    $('.product-slider .swiper-wrapper .swiper-slide').css('width', '330px');

    //make height adjustable on hove on homepage 
    $('.hover_box').hover(
        function() {
            // On hover: Get the natural height of the description
            var $description = $(this).find('.elementor-widget-image-box .elementor-image-box-wrapper .elementor-image-box-description');
            var autoHeight = $description.css('height', 'auto').height();
            $description.css('height', ''); // Reset height to original
            $description.animate({ height: autoHeight }, 300); // Animate to auto height
        },
        function() {
            // On hover out: Animate back to initial height (or 0 if collapsed)
            $(this).find('.elementor-widget-image-box .elementor-image-box-wrapper .elementor-image-box-description').animate({ height: '' }, 300);
        }
    );

    if ($('.favorites-list>div').hasClass('no-favorites')) {
        $('simplefavorites-clear').remove();
    }
    
});