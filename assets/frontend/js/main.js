(function($) {
    "use strict";
    // Each library is loaded only on pages with a widget that needs it, and possibly after this
    // file, so wait for the page and check before using one.
    $(function() {

    // Popup Video
    if ($.fn.magnificPopup) {
        $('.uta-popup-video,.uta-popup-url').magnificPopup({
            disableOn: 700,
            type: 'iframe',
            mainClass: 'mfp-fade',
            removalDelay: 160,
            preloader: false,
            fixedContentPos: false
        });
    }

    });

    // Elementor frontend support for Testimonial.
    $(window).on('elementor/frontend/init', function() {
        elementorFrontend.hooks.addAction('frontend/element_ready/uta-testimonial.default', function($scope, $) {
            $scope.find(".uta-testimonials").not('.slick-initialized').slick({
                autoplay: true,
                infinite: true,
                speed: 300,
                slidesToShow: 1,
                slidesToScroll: 1,
            });
        });
    });

    // Elementor frontend support for Client Logo.
    $(window).on('elementor/frontend/init', function() {
        elementorFrontend.hooks.addAction('frontend/element_ready/uta-company-logo.default', function($scope, $) {
            $scope.find(".uta-company-logo").not('.slick-initialized').slick();
        });
    });


    // Elementor frontend support for Image Comparison.
    $(window).on('elementor/frontend/init', function() {
        elementorFrontend.hooks.addAction('frontend/element_ready/uta-twentytwenty.default', function($scope, $) {
            $scope.find('.uta-twentytwenty').each(function() {
                if ($(this).find('.twentytwenty-overlay').length) {
                    return;
                }
                var vertical = 'vertical' === $(this).attr('data-orientation');
                $(this).twentytwenty({
                    'before_label': $scope.find('.before_text').first().text(),
                    'after_label': $scope.find('.after_text').first().text(),
                    'orientation': vertical ? 'vertical' : 'horizontal'
                });
            });
        });
    });


 // Jquery Counter Up.

  var utaCounterHandler = function ($scope, $) {
      
     $(".odometer").appear(function(e) {
        $(".odometer").each(function() {
            var e = $(this).attr("data-count");
            $(this).html(e)
        })
     });
   

    };

    // Accordion.
    var utaAccordion = function ($scope, $) {

        $(".uta-accordion li.active .accordion-body").slideDown(100);
        $('.uta-accordion li').click(function(e) {
            // Links, videos and forms inside an open item must keep working.
            if ($(e.target).closest('.accordion-body').length) {
                return;
            }
            e.preventDefault();

           let dataID = $(this).parent().attr('id');

            let toggleSpeed = $(this).data('speed');

            if ($(this).hasClass("active")) {

                $("#"+dataID+" li").removeClass("active").find(".accordion-body").slideUp(toggleSpeed);

            } else {
                $("#"+dataID+" li.active .accordion-body").slideUp(toggleSpeed);
                $("#"+dataID+" li.active").removeClass("active");
                $(this).addClass("active").find(".accordion-body").slideDown(toggleSpeed);

            }

         e.stopImmediatePropagation();

        });

    };


  $(window).on('elementor/frontend/init', function () {

        elementorFrontend.hooks.addAction('frontend/element_ready/uta-counter-up.default', utaCounterHandler);

        elementorFrontend.hooks.addAction('frontend/element_ready/uta-accordion.default', utaAccordion);
      
    });




})(jQuery);


