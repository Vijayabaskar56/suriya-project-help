; (function ($) {
    'use strict';

    /*=================================
     JS Index Here
    ==================================*/

    $(window).on('elementor/frontend/init', function () {


       
        /*---------- Global Js ----------*/
        elementorFrontend.hooks.addAction('frontend/element_ready/global', function ($scope) {
            // Function For Custom Arrow Btn
            $("[data-slick-next]").each(function () {
                $(this).on("click", function (e) {
                    e.preventDefault();
                    $($(this).data("slick-next")).slick("slickNext");
                });
            });

            $("[data-slick-prev]").each(function () {
                $(this).on("click", function (e) {
                    e.preventDefault();
                    $($(this).data("slick-prev")).slick("slickPrev");
                });
            });

        });



        elementorFrontend.hooks.addAction('frontend/element_ready/construzcounterbox.default', function ($scope) {
            /*----------- 10. Counter Box ----------*/
            $.fn.countdown = function () {
                $(this).each(function () {
                    var $counter = $(this),
                        countDownDate = new Date($counter.data('end-date')).getTime(), // Set the date we're counting down toz
                        exprireCls = 'expired';

                    // Finding Function
                    function s$(element) {
                        return $counter.find(element);
                    }

                    // Update the count down every 1 second
                    var counter = setInterval(function () {
                        // Get today's date and time
                        var now = new Date().getTime();

                        // Find the distance between now and the count down date
                        var distance = countDownDate - now;

                        // Time calculations for days, hours, minutes and seconds
                        var days = Math.floor(distance / (1000 * 60 * 60 * 24));
                        var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                        var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                        var seconds = Math.floor((distance % (1000 * 60)) / 1000);

                        // if low than 10 add zero
                        function addZero(element) {
                            return element < 10 ? '0' + element : element;
                        }

                        // If the count down is over, write some text 
                        if (distance < 0) {
                            clearInterval(counter);
                            $counter.addClass(exprireCls);
                            $counter.find('.message').css('display', 'block');
                        } else {
                            // Output the result in elements
                            s$('.day').html(addZero(days))
                            s$('.hour').html(addZero(hours))
                            s$('.minute').html(addZero(minutes))
                            s$('.seconds').html(addZero(seconds))
                        }
                    }, 1000);
                })
            }

            if ($('.countdown-active').length) {
                $('.countdown-active').countdown();
            }

            console.log("hellworld");

        });


        /*----------- 11. Image Popup ----------*/
        elementorFrontend.hooks.addAction('frontend/element_ready/construzmasonrygallery.default', function ($scope) {
            $(".popup-image").magnificPopup({
                type: "image",
                gallery: {
                    enabled: true,
                },
            });

        });

        /*----------- 12. Gallery Tab Slider ----------*/
        elementorFrontend.hooks.addAction('frontend/element_ready/construzsalidergallerytab.default', function ($scope) {

            /* magnificPopup video view */
            $(".popup-video").magnificPopup({
                type: "iframe",
            });

            let $gallery_big = $scope.find('.gallery-big');
            let $gallery_small = $scope.find('.gallery-small');


            $gallery_big.not('.slick-initialized').slick({
                loop: true,
                dots: false,
                infinite: true,
                arrows: false,
                autoplay: true,
                autoplaySpeed: 6000,
                fade: true,
                speed: 1000,
                centerMode: false,
                centerPadding: '0px',
                slidesToShow: 1,
                asNavFor: '#gallery2',
                focusOnSelect: true,
                slidesToScroll: 1,
                responsive: [{
                    breakpoint: 1600,
                    settings: {
                        centerPadding: '0px',

                    }
                }, {
                    breakpoint: 1400,
                    settings: {
                        centerPadding: '0px',
                    }
                }, {
                    breakpoint: 1200,
                    settings: {
                        centerPadding: '0px',
                    }
                }, {
                    breakpoint: 992,
                    settings: {
                        centerPadding: '0px',
                    }
                }, {
                    breakpoint: 767,
                    settings: {
                        centerPadding: '0px',
                    }
                },

                ]
            });

            $gallery_small.not('.slick-initialized').slick({
                dots: false,
                infinite: true,
                arrows: false,
                autoplay: false,
                autoplaySpeed: 6000,
                fade: false,
                centerMode: false,
                centerPadding: '0px',
                speed: 1000,
                slidesToShow: 6,
                centerMode: true,
                asNavFor: '#gallery1',
                focusOnSelect: true,
                slidesToScroll: 1,
                responsive: [{
                    breakpoint: 1600,
                    settings: {
                        slidesToShow: 6,
                        centerPadding: '0px',

                    }
                }, {
                    breakpoint: 1400,
                    settings: {
                        slidesToShow: 5,
                    }
                }, {
                    breakpoint: 1200,
                    settings: {
                        slidesToShow: 4,
                        centerPadding: '0px',
                    }
                }, {
                    breakpoint: 992,
                    settings: {
                        slidesToShow: 3,
                    }
                }, {
                    breakpoint: 767,
                    settings: {
                        slidesToShow: 2,
                    }
                },
                ]
            });

        });
        // Use Js End


        /*----------- Team Slider ----------*/
        elementorFrontend.hooks.addAction('frontend/element_ready/construzteammember.default', function ($scope) {
            let $slickcarousels = $scope.find('.team-carousel');


            $slickcarousels.not('.slick-initialized').slick({
                dots: false,
                infinite: true,
                arrows: $slickcarousels.data('slick-arrows'),
                prevArrow: '<button type="button" class="slick-prev"><i class="fas fa-chevron-left"></i></button>',
                nextArrow: '<button type="button" class="slick-next"><i class="fas fa-chevron-right"></i></button>',
                autoplay: $slickcarousels.data('slick-autoplay'),
                autoplaySpeed: 6000,
                fade: false,
                speed: 1000,
                slidesToShow: $slickcarousels.data('slide-to-show'),
                slidesToScroll: 1,
                responsive: [{
                    breakpoint: 1500,
                    settings: {
                        arrows: false,
                        slidesToShow: 4,
                    }
                }, {
                    breakpoint: 1200,
                    settings: {
                        arrows: false,
                        slidesToShow: 3,
                    }
                }, {
                    breakpoint: 992,
                    arrows: false,
                    settings: {
                        slidesToShow: 2,
                    }
                },
                {
                    breakpoint: 767,
                    arrows: false,
                    settings: {
                        slidesToShow: 1,
                    }
                }
                ]
            });

        });


        /*----------- Counter Up ----------*/
        elementorFrontend.hooks.addAction('frontend/element_ready/construz_imagebox.default', function ($scope) {
            $(".counter-number").each(function() {
                // Parse the number and set it back without modifying decimal places
                let number = parseFloat($(this).text()); 
                $(this).text(number); // Ensure the original format is retained
            });
            $(".counter-number").counterUp({
                delay: 5,
                time: 500,
            });        
        });
        


        /* Project Slider One */
        elementorFrontend.hooks.addAction('frontend/element_ready/project_slider_one.default', function ($scope) {
            $(".p-slider1").each(function () {
                var carouselSlide = $(this);
        
                // Collect Data
                var sliderSettings = carouselSlide.data("settings");
        
                carouselSlide.slick({
                    infinite: true,
                    slidesToScroll: 1,
                    autoplay: sliderSettings.autoplay,
                    autoplaySpeed: sliderSettings.autoplaytimeout,
                    arrows: false,
                    draggable: sliderSettings.drag,
                    dots: sliderSettings.dots,
                    centerMode: true,
                    centerPadding: sliderSettings.centerpadding,
                    responsive: [
                        {
                            breakpoint: 1200,
                            settings: {
                                centerPadding: '250px', 
                            },
                        },
                        {
                            breakpoint: 1025,
                            settings: {
                                centerPadding: '0', 
                            },
                        },
                        
                    ],
                });
            });
        });     


        /* Testimonial Slider One */
        elementorFrontend.hooks.addAction('frontend/element_ready/testimonial_slider_one.default', function ($scope) {
            $(".testi-slider1").each(function() {
                var carouselSlide = $(this);
        
                carouselSlide.slick({
                    slidesToShow: 1,
                    infinite: true,
                    slidesToScroll: 1,
                    autoplay: true,
                    autoplaySpeed: 5000,
                    autoplaytimeout: 5000,
                    arrows: true,
                    draggable: true,
                    dots: false,
                    prevArrow: $('button[data-slick-prev=".testi-slider1"]'),
                    nextArrow: $('button[data-slick-next=".testi-slider1"]'),
                });
            });
        });


        /* Image Slider */
        function initializeSlider(selector) {
            $(selector).each(function () {
                var carouselSlide = $(this);
        
                // Collect Data
                var sliderSettings = carouselSlide.data("settings");
        
                carouselSlide.slick({
                    infinite: true,
                    slidesToShow: 5,
                    slidesToScroll: 1,
                    autoplay: true,
                    autoplaySpeed: 8000,
                    arrows: false,
                    draggable: true,
                    dots: false,
                    responsive: [
                        {
                            breakpoint: 1200,
                            settings: {
                                slidesToShow: 4,
                            },
                        },
                        {
                            breakpoint: 992,
                            settings: {
                                slidesToShow: 3,
                            },
                        },
                        {
                            breakpoint: 768,
                            settings: {
                                slidesToShow: 2,
                            },
                        },
                        {
                            breakpoint: 576,
                            settings: {
                                slidesToShow: 1,
                            },
                        },
                    ],
                });
            });
        }
        
        elementorFrontend.hooks.addAction('frontend/element_ready/construz_image_slider.default', function ($scope) {
            initializeSlider(".client-slider1");
            initializeSlider(".client-slider2");
        });

        /*----------- Blog Slider ----------*/
        elementorFrontend.hooks.addAction('frontend/element_ready/construz_blog_post.default', function ($scope) {

            var posts = $scope.find(".blog-slider");
            if (posts.length === 0)
                return;

            var settings = posts.data('settings');

            posts.slick({
                infinite: true,
                slidesToShow: settings['per_coulmn'],
                slidesToScroll: 1,
                autoplay: settings['autoplay'],
                autoplaySpeed: settings['autoplaytimeout'],
                arrows: false,
                draggable: settings['drag'],
                dots: settings['dots'],
                responsive: [{
                    breakpoint: 1600,
                    settings: {
                        slidesToShow: settings['per_coulmn'],
                        slidesToScroll: 1,
                    },
                },
                {
                    breakpoint: 1024,
                    settings: {
                        slidesToShow: settings['per_coulmn_tablet'],
                        slidesToScroll: 1,
                    },
                },
                {
                    breakpoint: 767,
                    settings: {
                        slidesToShow: settings['per_coulmn_mobile'],
                        slidesToScroll: 1,
                        arrows: false,
                        vertical: false,
                    },
                },
                ],
            });
        });


        /* Testimonial Slider Two */
        elementorFrontend.hooks.addAction('frontend/element_ready/testimonial_slider_two.default', function ($scope) {
            $(".testi-slider3").each(function() {
                var carouselSlide = $(this);
        
                carouselSlide.slick({
                    slidesToShow: 3,
                    infinite: true,
                    slidesToScroll: 1,
                    autoplay: true,
                    autoplaySpeed: 5000,
                    arrows: false,
                    draggable: true,
                    centerMode: true,
                    dots: true,
                    responsive: [
                        {
                            breakpoint: 1025,
                            settings: {
                                slidesToShow: 2,
                            },
                        },
                        {
                            breakpoint: 768,
                            settings: {
                                slidesToShow: 1,
                            },
                        },
                    ],
                });
            });
        });


        /* Progress bar js */
        elementorFrontend.hooks.addAction('frontend/element_ready/construz_progress_bar.default', function ($scope) {
            $('.progress-bar').waypoint(function() {
                $('.progress-bar').css({
                animation: "animate-positive 1.8s",
                opacity: "1"
                });
            }, { offset: '90%' });
        });


        /* magnificPopup video view */
        function initMagnificPopup($scope) {
            $scope.find(".popup-video").magnificPopup({
                type: "iframe",
                mainClass: 'mfp-zoom-in', 
                removalDelay: 260,
            });
        }
        elementorFrontend.hooks.addAction('frontend/element_ready/construz_video_box.default', initMagnificPopup);
        elementorFrontend.hooks.addAction('frontend/element_ready/construz_video_popup.default', initMagnificPopup);
        

        /* Accordion JS */
        elementorFrontend.hooks.addAction('frontend/element_ready/construz_accordion.default', function ($scope) {
            $(".accordion").each(function () {
                var $accordion = $(this);
                var accrodionName = $accordion.data("grp-name");
                
                $accordion.addClass(accrodionName);
                $accordion.find(".accordion-body").hide();
                $accordion.find(".accordion-card.active .accordion-body").show();
                
                $accordion.find(".accordion-button").on("click", function () {
                    var $card = $(this).closest(".accordion-card");
                    if (!$card.hasClass("active")) {
                        $(".accordion." + accrodionName).find(".accordion-card").removeClass("active");
                        $(".accordion." + accrodionName).find(".accordion-body").slideUp();
                        $card.addClass("active");
                        $card.find(".accordion-body").slideDown();
                    }
                });
            });
        });


        /* Project Slider Two */
        elementorFrontend.hooks.addAction('frontend/element_ready/project_slider_two.default', function ($scope) {
            $(".project2-slider").each(function () {
                var carouselSlide = $(this);
        
                // Collect Data
                var sliderSettings = carouselSlide.data("settings");
        
                carouselSlide.slick({
                    infinite: true,
                    slidesToShow: sliderSettings.per_coulmn,
                    slidesToScroll: 1,
                    autoplay: sliderSettings.autoplay,
                    autoplaySpeed: sliderSettings.autoplaytimeout,
                    arrows: false,
                    draggable: sliderSettings.drag,
                    dots: sliderSettings.dots,
                    responsive: [{
                        breakpoint: 1600,
                        settings: {
                            slidesToShow: sliderSettings.per_coulmn,
                        },
                    },
                    {
                        breakpoint: 1024,
                        settings: {
                            slidesToShow: sliderSettings.per_coulmn_tablet,
                        },
                    },
                    {
                        breakpoint: 767,
                        settings: {
                            slidesToShow: sliderSettings.per_coulmn_mobile,
                        },
                    },
                    ],
                });
            });
        });


        /* Hero Slider One */
        elementorFrontend.hooks.addAction('frontend/element_ready/hero_slider_one.default', function ($scope) {
            var helpers = {
                addZeros: function (n) {
                    return (n < 10) ? '0' + n : '' + n;
                }
            };
            
            function sliderInit() {
                var $slider = $('.hero-slider1');
                
                $slider.each(function() {
                    var $sliderParent = $(this).parent();
                    $(this).slick({
                        slidesToShow: 1,
                        slidesToScroll: 1,
                        dots: false,
                        infinite: true,
                        fade: true,
                        arrows: false,
                        responsive: [
                            {
                                breakpoint: 767,
                                settings: {
                                    adaptiveHeight: true
                                }
                            }
                        ]
                    });
            
                    if ($(this).find('.hero-slide').length > 1) {
                        $(this).siblings('.slides-numbers').show();
                    }
            
                    $(this).on('afterChange', function(event, slick, currentSlide){
                        $sliderParent.find('.slides-numbers .active').html(helpers.addZeros(currentSlide + 1));
                    });
            
                    var sliderItemsNum = $(this).find('.slick-slide').not('.slick-cloned').length;
                    $sliderParent.find('.slides-numbers .total').html(helpers.addZeros(sliderItemsNum));
            
                });
            };    
            sliderInit();
        });        
                       
        
        

        /* Testimonial Slider Three */
        elementorFrontend.hooks.addAction('frontend/element_ready/testimonial_slider_three.default', function ($scope) {
            $(".testi-slider2").each(function() {
                var carouselSlide = $(this);
        
                carouselSlide.slick({
                    slidesToShow: 1,
                    infinite: true,
                    slidesToScroll: 1,
                    autoplay: true,
                    autoplaySpeed: 5000,
                    autoplaytimeout: 5000,
                    arrows: false,
                    draggable: true,
                    dots: true,
                });
            });
        });


        /*----------- Tab Filter ----------*/
        elementorFrontend.hooks.addAction('frontend/element_ready/construz_tab_builder.default', function ($scope) {
            $(".filter-active-cat1").imagesLoaded(function () {
                var $filter = ".filter-active-cat1",
                    $filterItem = ".filter-item",
                    $filterMenu = ".filter-menu-active";
        
                if ($($filter).length > 0) {
                    var $grid = $($filter).isotope({
                        itemSelector: $filterItem,
                        filter: ".cat1", // Default filter
                    });
        
                    // Filter items on button click
                    $($filterMenu).on("click", "button", function () {
                        var filterValue = $(this).attr("data-filter");
                        $grid.isotope({
                            filter: filterValue,
                        });
                    });
        
                    // Menu Active Class
                    $($filterMenu).on("click", "button", function (event) {
                        event.preventDefault();
                        $(this).addClass("active");
                        $(this).siblings(".active").removeClass("active");
                    });
                }
            });
        });      
        
        /* Slider Slider */
        elementorFrontend.hooks.addAction('frontend/element_ready/construz_service_slider.default', function ($scope) {
            $(".service-slider6").each(function() {
                var carouselSlide = $(this);
        
                carouselSlide.slick({
                    slidesToShow: 3,
                    infinite: true,
                    slidesToScroll: 1,
                    autoplay: true,
                    autoplaySpeed: 5000,
                    autoplaytimeout: 5000,
                    arrows: false,
                    draggable: true,
                    dots: true,
                    responsive: [
                    {
                        breakpoint: 1025,
                        settings: {
                            slidesToShow: 2,
                        },
                    },
                    {
                        breakpoint: 768,
                        settings: {
                            slidesToShow: 1,
                        },
                    },
                    ],
                });
            });
        });

        /* Testimonial Slider Four */
        elementorFrontend.hooks.addAction('frontend/element_ready/testimonial_slider_four.default', function ($scope) {
            $(".testi-slider5").each(function() {
                var carouselSlide = $(this);
        
                carouselSlide.slick({
                    slidesToShow: 1,
                    infinite: true,
                    slidesToScroll: 1,
                    autoplay: true,
                    autoplaySpeed: 5000,
                    autoplaytimeout: 5000,
                    arrows: false,
                    draggable: true,
                    dots: true,
                });
            });
        });


        /*---------- Mobile Menu Active ----------*/
        elementorFrontend.hooks.addAction('frontend/element_ready/construz_header.default', function ($scope) {

            // Mobile Menu JS Start
            $.fn.mobilemenu = function (options) {
                var opt = $.extend(
                    {
                        menuToggleBtn: ".menu-toggles",
                        bodyToggleClass: "body-visible",
                        subMenuClass: "submenu-class",
                        subMenuParent: "submenu-item-has-children",
                        subMenuParentToggle: "active-class",
                        meanExpandClass: "mean-expand-class",
                        appendElement: '<span class="mean-expand-class"></span>',
                        subMenuToggleClass: "menu-open",
                        toggleSpeed: 400,
                    },
                    options
                );
        
                return this.each(function () {
                    var menu = $(this); // Select menu
        
                    // Menu Show & Hide
                    function menuToggle() {
                        menu.toggleClass(opt.bodyToggleClass);
        
                        // Collapse submenu on menu hide or show
                        var subMenu = "." + opt.subMenuClass;
                        $(subMenu).each(function () {
                            if ($(this).hasClass(opt.subMenuToggleClass)) {
                                $(this).removeClass(opt.subMenuToggleClass);
                                $(this).css("display", "none");
                                $(this).parent().removeClass(opt.subMenuParentToggle);
                            }
                        });
                    }
        
                    // Class Set Up for every submenu
                    menu.find("li").each(function () {
                        var submenu = $(this).find("ul");
                        submenu.addClass(opt.subMenuClass);
                        submenu.css("display", "none");
                        submenu.parent().addClass(opt.subMenuParent);
                        submenu.prev("a").append(opt.appendElement);
                        submenu.next("a").append(opt.appendElement);
                    });
        
                    // Toggle Submenu
                    function toggleDropDown($element) {
                        if ($($element).next("ul").length > 0) {
                            $($element).parent().toggleClass(opt.subMenuParentToggle);
                            $($element).next("ul").slideToggle(opt.toggleSpeed);
                            $($element).next("ul").toggleClass(opt.subMenuToggleClass);
                        } else if ($($element).prev("ul").length > 0) {
                            $($element).parent().toggleClass(opt.subMenuParentToggle);
                            $($element).prev("ul").slideToggle(opt.toggleSpeed);
                            $($element).prev("ul").toggleClass(opt.subMenuToggleClass);
                        }
                    }
        
                    // Submenu toggle Button
                    var expandToggler = "." + opt.meanExpandClass;
                    $(expandToggler).each(function () {
                        $(this).on("click", function (e) {
                            e.preventDefault();
                            toggleDropDown($(this).parent());
                        });
                    });
        
                    // Menu Show & Hide On Toggle Btn click
                    $(opt.menuToggleBtn).each(function () {
                        $(this).on("click", function (e) {
                            e.preventDefault();
                            e.stopPropagation(); // Prevent triggering the document click listener
                            menuToggle();
                        });
                    });
        
                    // Hide Menu On outside click
                    $(document).on("click", function (e) {
                        if (!menu.is(e.target) && menu.has(e.target).length === 0) {
                            if (menu.hasClass(opt.bodyToggleClass)) {
                                menuToggle();
                            }
                        }
                    });
        
                    // Stop Hide full menu on menu click
                    menu.on("click", function (e) {
                        e.stopPropagation();
                    });
                });
            };
            $(".mobile-menu-wrapper").mobilemenu();
            // Mobile Menu JS END
        
            // Search Popup
            function popupSarchBox($searchBox, $searchOpen, $searchCls, $toggleCls) {
                $($searchOpen).on("click", function (e) {
                    e.preventDefault();
                    $($searchBox).addClass($toggleCls);
                });
                $($searchBox).on("click", function (e) {
                    e.stopPropagation();
                    $($searchBox).removeClass($toggleCls);
                });
                $($searchBox)
                    .find("form")
                    .on("click", function (e) {
                        e.stopPropagation();
                        $($searchBox).addClass($toggleCls);
                    });
                $($searchCls).on("click", function (e) {
                    e.preventDefault();
                    e.stopPropagation();
                    $($searchBox).removeClass($toggleCls);
                });
            }
            popupSarchBox(
                ".popup-search-box",
                ".searchBoxToggler",
                ".searchClose",
                "show"
            );

            /*---------- Popup Sidemenu ----------*/
            function popupSideMenu($sideMenu, $sideMunuOpen, $sideMenuCls, $toggleCls) {
                // Sidebar Popup
                $($sideMunuOpen).on('click', function (e) {
                e.preventDefault();
                $($sideMenu).addClass($toggleCls);
                });
                $($sideMenu).on('click', function (e) {
                e.stopPropagation();
                $($sideMenu).removeClass($toggleCls)
                });
                var sideMenuChild = $sideMenu + ' > div';
                $(sideMenuChild).on('click', function (e) {
                e.stopPropagation();
                $($sideMenu).addClass($toggleCls)
                });
                $($sideMenuCls).on('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                $($sideMenu).removeClass($toggleCls);
                });
            };
            popupSideMenu('.sidemenu-wrapper', '.sideMenuToggler', '.sideMenuCls', 'show');
        
        });
        
        


        /* Hero Slider Two */
        elementorFrontend.hooks.addAction('frontend/element_ready/hero_slider_two.default', function ($scope) {
            var $heroSlider = $(".hero-slider2");
            var $heroNav = $(".hero-number-slider2");
        
            $heroSlider.slick({
                slidesToShow: 1,
                infinite: true,
                slidesToScroll: 1,
                autoplaySpeed: 8000,
                autoplay: true,
                arrows: false,
                fade: true,
                dots: true,
                asNavFor: $heroNav,
            });
        
            $heroNav.slick({
                slidesToShow: 1,
                infinite: true,
                slidesToScroll: 1,
                autoplaySpeed: 8000,
                autoplay: true,
                arrows: false,
                fade: true,
                dots: false,
                asNavFor: $heroSlider,
            });
        
            /*----------- Custom Animation For Slider ----------*/
            $('[data-ani-duration]').each(function () {
                var durationTime = $(this).data('ani-duration');
                $(this).css('animation-duration', durationTime);
            });
            
            $('[data-ani-delay]').each(function () {
                var delayTime = $(this).data('ani-delay');
                $(this).css('animation-delay', delayTime);
            });
            
            $('[data-ani]').each(function () {
                var animationName = $(this).data('ani');
                $(this).addClass(animationName);
            });
        
            // Ensure initial slide has animation
            $heroSlider.find('.slick-current [data-ani]').addClass('slider-animated');
        
            // Handle animation on slide change
            $heroSlider.on('afterChange', function (event, slick, currentSlide) {
                $(slick.$slides).find('[data-ani]').removeClass('slider-animated');
                $(slick.$slides[currentSlide]).find('[data-ani]').addClass('slider-animated');
            });

            // Apply Lettering JS
            $.fn.lettering = function() {
                return this.each(function() {
                    const $this = $(this);
                    const text = $this.text();
                    const wrappedText = [...text].map((char, i) => `<span class="char${i+1}">${char}</span>`).join('');
                    $this.html(wrappedText);
                });
            };
            
            // Initialize lettering
            $(function() {
                $('.hero-title-anime').lettering();
            });            
                                                        
            
        });
        

        /* Hero Slider Five */
        elementorFrontend.hooks.addAction('frontend/element_ready/hero_slider_five.default', function ($scope) {
            $(".hero-slider5").each(function() {
                var carouselSlide = $(this);
                
                // Initialize Slick slider
                carouselSlide.slick({
                    slidesToShow: 1,
                    infinite: true,
                    slidesToScroll: 1,
                    autoplay: true,
                    autoplaySpeed: 5000,  // Autoplay timeout is not needed
                    arrows: false,
                    fade: true,
                    draggable: true,
                    dots: true,
                });
        
                /*----------- Custom Animation For Slider ----------*/
                $('[data-ani-duration]').each(function () {
                    var durationTime = $(this).data('ani-duration');
                    $(this).css('animation-duration', durationTime);
                });
                
                $('[data-ani-delay]').each(function () {
                    var delayTime = $(this).data('ani-delay');
                    $(this).css('animation-delay', delayTime);
                });
                
                $('[data-ani]').each(function () {
                    var animationName = $(this).data('ani');
                    $(this).addClass(animationName);
                });
        
                // Ensure initial slide has animation
                carouselSlide.find('.slick-current [data-ani]').addClass('slider-animated');
        
                // Handle animation on slide change
                carouselSlide.on('afterChange', function (event, slick, currentSlide) {
                    $(slick.$slides).find('[data-ani]').removeClass('slider-animated');
                    $(slick.$slides[currentSlide]).find('[data-ani]').addClass('slider-animated');
                });
            });
        });
        


        /* Project Slider Three */
        elementorFrontend.hooks.addAction('frontend/element_ready/project_slider_three.default', function ($scope) {
            $(".portfolio-slider4").each(function () {
                var carouselSlide = $(this);
        
                carouselSlide.slick({
                    slidesToShow: 3,
                    infinite: true,
                    slidesToScroll: 1,
                    arrows: false,
                    draggable: true,
                    dots: false,
                    responsive: [
                        {
                            breakpoint: 1400,
                            settings: {
                                slidesToShow: 2,
                            },
                        },
                        {
                            breakpoint: 768,
                            settings: {
                                slidesToShow: 1,
                            },
                        },
                    ],
                });
            });
        });  
        
        /* Hero Slider Four */
        elementorFrontend.hooks.addAction('frontend/element_ready/hero_slider_four.default', function ($scope) {
            var $heroSlider = $(".hero-slider4");
            var $heroNav = $(".hero-4-number-tab");

            $heroSlider.slick({
                slidesToShow: 1,
                slidesToScroll: 1,
                autoplaySpeed: 8000,
                autoplay: true,
                arrows: false,
                fade: true,
                dots: false,
            });

            $heroNav.slick({
                arrows: false,
                asNavFor: $heroSlider,
            });
        
            /*----------- Custom Animation For Slider ----------*/
            $('[data-ani-delay]').each(function () {
                var delayTime = $(this).data('ani-delay');
                $(this).css('animation-delay', delayTime);
            });
            
            $('[data-ani]').each(function () {
                var animationName = $(this).data('ani');
                $(this).addClass(animationName);
            });
        
            // Ensure initial slide has animation
            $heroSlider.find('.slick-current [data-ani]').addClass('slider-animated');
        
            // Handle animation on slide change
            $heroSlider.on('afterChange', function (event, slick, currentSlide) {
                $(slick.$slides).find('[data-ani]').removeClass('slider-animated');
                $(slick.$slides[currentSlide]).find('[data-ani]').addClass('slider-animated');
            });

        });

        // End All Js

    });
}(jQuery));
