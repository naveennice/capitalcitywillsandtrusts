function stickyNav() {
    if (window.scrollY > 10) {
        document.querySelector('#header').classList.add("f-nav");
    } else {
        document.querySelector('#header').classList.remove("f-nav");
    }
};

jQuery(document).ready(function () {
    stickyNav();
    jQuery(window).scroll(function () { stickyNav(); });
});



jQuery(document).ready(function ($) {
    $('.testi-blk').owlCarousel({
        loop: true,
        touchDrag: true,
        mouseDrag: true,
        nav: true,
        dots: false,
        margin: 20,
        autoplay: true,
        responsive: {
            0: {
                items: 1,
                margin: 20
            },
            1025: {
                items: 1,
                margin: 20
            }
        }
    });
});

jQuery(document).ready(function ($) {
    function handleMenuToggle() {
        if ($(window).width() <= 1024) {
            // Add toggle icons if not already added
            $('#primary-menu .menu-item-has-children').each(function () {
                if (!$(this).children('.submenu-toggle').length) {
                    $(this).append('<span class="submenu-toggle" role="button" aria-label="Toggle submenu"></span>');
                }
            });

            // Handle toggle icon click ONLY
            $('.submenu-toggle').off('click').on('click', function (e) {
                e.preventDefault();
                const $parent = $(this).closest('.menu-item-has-children');
                const $submenu = $parent.children('.sub-menu');

                $submenu.slideToggle();
                $parent.toggleClass('submenu-open');
                $(this).toggleClass('open');
            });
        } else {
            // Clean up on wider screens
            $('#primary-menu .submenu-toggle').remove();
            $('#primary-menu .sub-menu').removeAttr('style');
            $('#primary-menu .menu-item-has-children').removeClass('submenu-open');
        }
    }

    handleMenuToggle();
    $(window).on('resize', function () {
        handleMenuToggle();
    });
});


