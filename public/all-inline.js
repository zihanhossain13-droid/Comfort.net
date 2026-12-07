
        // Start Preloader ... 
            $(window).on('load', function (event) {
                setTimeout(() => {
                    $("#preloader").fadeOut();
                    $("body").css({ "overflow": "visible" });
                }, 200);
            });
        // End Preloader ...

        // Category/Brand/All products wise products left sidebar size accrodion ... 
        $(document).ready(function() {
            $(window).resize(function(){
                // console.log('resize called');
                var width = $(window).width();
                if(width <= 767){
                    $('#collapseOne').removeClass('show').addClass('hide');
                    $(".categorieses a").addClass('collapsed');
                    $('#collapsetwo').removeClass('show').addClass('hide');
                    $(".brander a").addClass('collapsed');
                    
                    $('.card-body').removeClass('card-body-content');
                }
                else{
                    $('#collapseOne').removeClass('hide').addClass('show');
                    $(".categorieses a").removeClass('collapsed');
                    $('#collapsetwo').removeClass('hide').addClass('show');
                    $(".brander a").removeClass('collapsed');
                    $('.card-body').addClass('card-body-content');
                }
            })
            .resize();
        });
        $(document).ready(function() {
            let dataToggle = $(".sizer a").attr("data-toggle");
            let sizerHasShowClass = $( ".filters-card-header a" ).hasClass("show")
            if(!sizerHasShowClass)
            {
                $(".sizer a").addClass('collapsed');
            } else {
                $(".sizer a").removeClass('collapsed');
            }
        });
        // Category/Brand/All products wise products left sidebar size accrodion ... 

        $(document).ready(function() {
        // Autocomplete Search functionality...
        $(document).ready(function() {
            var search_url = "#";
            $('input#search-navbar-txt').on('keyup', function() {
                var search_name = $(this).val();
                if ($(this).val().length == 0) {
                    // $('#auto_search_list').hide();
                    $('#auto_navbar_search_list .search-navbar-lists').html("");
                    $("#auto_navbar_search_list .search-navbar-lists").slideUp();
                } else {
                    // $('#auto_search_list').show();
                    $("#auto_navbar_search_list .search-navbar-lists").fadeIn();
                    $.ajax({
                        url: search_url,
                        type: 'GET',
                        data: {'_token': "I9Z3jdxsPFAKUNJfRHlwggrHP7h9j66GT976jNv7", 'search_title': search_name},
                        success: function(response) {
                            $('.slider-bg').css({'position': 'relative', 'z-index': '-9'});
                            $('.search-navbar-lists').css({'position': 'absolute', 'z-index': '999', 'cursor': 'pointer'});
                            $('#auto_navbar_search_list').html(response.data).fadeIn();
                        }
                    });
                }
            }).keyup();
            $(document).on('click', '.search-navbar-list', function() {
                var pro_navbar_title_txt = $(this).text();
                // console.log(pro_navbar_title_txt)
                $('#search-navbar-txt').val(pro_navbar_title_txt);
                $('#auto_navbar_search_list').fadeOut('');
            });
            // $(document).on('click', function() {
            //     $('#auto_search_list').html('');
            // });
        });
        function navbar_search_result_show() 
        {
            $('.slider-bg').css({'position': 'relative', 'z-index': '-1'});
            $('#auto_navbar_search_list').fadeIn();
        }
        function navbar_search_result_hide() 
        {
            $('.slider-bg').css({'z-index': '9'});
            $('#auto_navbar_search_list').fadeOut();
            // $('#auto_search_list').html('').fadeOut();
        }
        $(document).ready(function() {
            var search_url = "#";
            $('input#search-txt').on('keyup', function() {
                var search_name = $(this).val();
                if ($(this).val().length == 0) {
                    $("#auto_search_list .search-lists").html("");
                    $("#auto_search_list .search-lists").slideUp();
                } else {
                    // $('#custom-search-input').css('border', '1px solid red')
                    // $('#auto_search_list').show();
                    $("#auto_search_list .search-lists").fadeIn();
                    $.ajax({
                        url: search_url,
                        type: 'GET',
                        data: {'_token': "I9Z3jdxsPFAKUNJfRHlwggrHP7h9j66GT976jNv7", 'search_title': search_name},
                        success: function(response) {
                            // $('#brand-items').css({'position': 'relative', 'z-index': '-99'});
                            // $('.search-lists').css({'position': 'absolute', 'z-index': '999', 'cursor': 'pointer'});
                            $('#auto_search_list').html(response.data).fadeIn();
                            // $('#custom-search-input').css('border', '1px solid #red')
                        }
                    });
                }
            }).keyup();
            $(document).on('click', '.search-list', function() {
                var pro_title_txt = $(this).text();
                $('#search-txt').val(pro_title_txt);
                $('#auto_search_list').fadeOut('');
                $('#brand-items').css({'position': 'relative'});
            });
            // $(document).on('click', '.search-list', function() {
            //     $('#auto_search_list').html('');
            // });
        });
        function search_result_show() 
        {
            $('#auto_search_list').fadeIn();
        }
        function search_result_hide() 
        {
            $('#auto_search_list').fadeOut();
            // $('#auto_search_list').html('').fadeOut();
            // $('#custom-search-input').css('border', '1px solid #E4E4E4')
        }
        // Autocomplete Search functionality...

        $(document).ready(function() {
            $(window).resize(function(){
                // console.log('resize called');
                var width = $(window).width();
                if(width <= 991){
                    $('#scrollUp').css('display', 'none');
                }
                else {
                    // Start ScrollUp ... 
                    $.scrollUp({
                        scrollName: 'scrollUp',
                        topDistance: '100',
                        topSpeed: 1000,
                        animation: 'fade',
                        animationInSpeed: 500,
                        animationOutSpeed: 500,
                        scrollText: '<i class="fas fa-angle-up fa-beat-fade"></i>',
                        activeOverlay: false,
                    });
                    // End ScrollUp ... 
                    // $('#scrollUp').css({'display': 'inline'});
                }
            })
            .resize();
        });

        (function ($) {
            // $('.js-fillcolor').fillColor();

            // WOW js initialize ... 
            new WOW().init(); 
            // WOW js initialize ... 

            // Start Navbar menu Top fixed ... 
            // document.addEventListener("DOMContentLoaded", function () {
                window.addEventListener('scroll', function () {
                    if (window.scrollY > 100) {
                        document.getElementById('navbarTop').classList.add('fixed-top');
                        // add padding top to show content behind navbar
                        navbar_height = document.querySelector('.navbar').offsetHeight;
                        document.body.style.paddingTop = navbar_height + 'px';
                        $("#scrollUp i").addClass('animate__animated animate__flash animate__infinite animate__slower animate_scrollup');
                        $(".contact-page").removeClass('d-lg-none');
                        $(".contact-page").addClass('d-lg-block');
                        $(".whatsapp-chat").removeClass('d-lg-none');
                        $(".whatsapp-chat").addClass('d-lg-block');
                        $(".whatsapp-chat").removeClass('d-lg-none');
                        $(".blantershow-chat").addClass('d-lg-block');
                        $(".facebook-web").removeClass('d-lg-none');
                        $(".facebook-web").addClass('d-lg-block');
                    } else {
                        document.getElementById('navbarTop').classList.remove('fixed-top');
                        // remove padding top from body
                        document.body.style.paddingTop = '0';
                        $("#scrollUp i").removeClass('animate__animated animate__flash animate__infinite animate__slower animate_scrollup');
                        $(".contact-page").removeClass('d-lg-block');
                        $(".contact-page").addClass('d-lg-none');
                        $(".whatsapp-chat").removeClass('d-lg-block');
                        $(".whatsapp-chat").addClass('d-lg-none');
                        $(".blantershow-chat").removeClass('d-lg-block');
                        $(".blantershow-chat").addClass('d-lg-none');
                        $(".facebook-web").removeClass('d-lg-block');
                        $(".facebook-web").addClass('d-lg-none');
                    }

                    // if (window.scrollY > 350) {
                    //     document.getElementById('social-icon').classList.add('d-block');
                    // } else {
                    //     document.getElementById('social-icon').classList.remove('d-block');
                    // }

                });

            // });
            // End Navbar menu Top fixed ... 

            $("#mobile-scrollup").on("click", function() {
                $("body").scrollTop(0);
            });

            // Footer Update Year ... 
            const nDate = new Date();
            let year = nDate.getFullYear();
            let time = nDate.toLocaleTimeString();
            document.getElementById("footerDate").innerHTML = year;
            // document.getElementById("whatsapp-time").innerHTML = time;
            // Footer Update Year ... 

            var $main_nav = $('#main-nav');
            var $toggle = $('.toggle');

            var defaultOptions = {
                disableAt: false,
                customToggle: $toggle,
                levelSpacing: 40,
                navTitle: 'All Categories',
                levelTitles: true,
                levelTitleAsBack: true,
                pushContent: '#container',
                insertClose: 2
            };

            // Call our plugin ...
            var Nav = $main_nav.hcOffcanvasNav(defaultOptions);

            // Add new items to original nav ...
            $main_nav.find('li.add').children('a').on('click', function () {
            var $this = $(this);
            var $li = $this.parent();
            var items = eval('(' + $this.attr('data-add') + ')');

            $li.before('<li class="new"><a href="#">' + items[0] + '</a></li>');

            items.shift();

            if (!items.length) {
                $li.remove();
            }
            else {
                $this.attr('data-add', JSON.stringify(items));
            }

            Nav.update(true);
            });

            // Demo settings update ...
            const update = (settings) => {
                if (Nav.isOpen()) {
                    Nav.on('close.once', function () {
                    Nav.update(settings);
                    Nav.open();
                    });

                    Nav.close();
                }
                else {
                    Nav.update(settings);
                }
            };

            $('.actions').find('a').on('click', function (e) {
                e.preventDefault();

                var $this = $(this).addClass('active');
                var $siblings = $this.parent().siblings().children('a').removeClass('active');
                var settings = eval('(' + $this.data('demo') + ')');

                update(settings);
                });

                $('.actions').find('input').on('change', function () {
                var $this = $(this);
                var settings = eval('(' + $this.data('demo') + ')');

                if ($this.is(':checked')) {
                    update(settings);
                }
                else {
                    var removeData = {};
                    $.each(settings, function (index, value) {
                        removeData[index] = false;
                    });

                    update(removeData);
                }
            });

            // var swiper = new Swiper(".mySwiper", {
            //   effect: "coverflow",
            //   centeredSlides: true,
            //   autoplay: {
            //     delay: 3000,
            //     disableOnInteraction: false
            //   },
            //   loop: true,
            //   slidesPerView: "2",
            //   coverflowEffect: {
            //     rotate: 0,
            //     stretch: 30,
            //     depth: 100,
            //     modifier: 5,
            //     slideShadows: true
            //   },
            //   navigation: {
            //     prevEl: ".swiper-button-prev",
            //     nextEl: ".swiper-button-next"
            //   },
            //   pagination: {
            //     el: ".swiper-pagination",
            //     clickable: false
            //   }
            // });

            var swiper = new Swiper(".mySwiper", {
                effect: "coverflow",
                centeredSlides: true,
                autoplay: {
                    delay: 2000,
                    disableOnInteraction: false
                },
                grabCursor: true,
                centeredSlides: true,
                // slidesPerView: "auto",
                loop: true,
                slidesPerView: "4",
                coverflowEffect: {
                    rotate: 10,
                    stretch: 0,
                    depth: 350,
                    modifier: 1,
                    slideShadows: true,
                },
                // pagination: {
                //     el: ".swiper-pagination",
                // },
                // Responsive breakpoints
                breakpoints: {
                    320: {
                        slidesPerView: 2.5,
                        spaceBetween: 10
                    },
                    640: {
                        slidesPerView: 3.5,
                        spaceBetween: 10
                    },
                    1024: {
                        slidesPerView: 3.5,
                        spaceBetween: 10
                    },
                    1200: {
                        slidesPerView: 3.9,
                        spaceBetween: 20
                    }
                }
            });

        })(jQuery);

        // Start Testimonial Swipper js ...
        function initParadoxWay() {
            "use strict";
            if($(".testimonals-carousel").length > 0) {
                var j2 = new Swiper(".testimonals-carousel .swiper-container", {
                    // effect: 'coverflow',
                    // coverflowEffect: {
                    //     rotate: 10,
                    //     slideShadows: false,
                    // },
                    // autoplay: {
                    //     delay: 5000,
                    // },
                    preloadImages: true,
                    slidesPerView: "auto",
                    slidesPerView: 2,
                    // spaceBetween: 30,
                    loop: true,
                    autoplay: true,
                    grabCursor: true,
                    mousewheel: false,
                    // centeredSlides: true,
                    pagination: {
                        el: ".testimonial-pagination",
                        clickable: true,
                        dynamicBullets: true,
                    },
                    navigation: {
                        nextEl: ".listing-carousel-button-next",
                        prevEl: ".listing-carousel-button-prev",
                    },
                    breakpoints: {
                        360: {
                            slidesPerView: 1,
                            // spaceBetween: 20,
                        },
                        575: {
                            slidesPerView: 1,
                            // spaceBetween: 20,
                        },
                        640: {
                            slidesPerView: 2,
                            // spaceBetween: 20,
                        },
                        768: {
                            slidesPerView: 2,
                            // spaceBetween: 30,
                        },
                        1024: {
                            slidesPerView: 2
                        },

                    }
                });
            }
        };
        $(document).ready(function() {
            // Testimonial swiper js function call ... 
            initParadoxWay();
        });
        // End Testimonial Swipper js ...

        $(document).ready(function () {
            // Search items using navbar/header search box input fields ... 
            function search_navbar_on_items(search_url) {
                // $('.search_items').html('<div class="loading"><div id="loading"></div></div>');

                var search_items = $("#search_navbar_input").val();
                var _token = $('#navbar_search_csrf_token').val();

                if (search_items.length > 0) {
                    $.ajax({
                        url: search_url,
                        type: 'post',
                        data: {search_items: search_items, _token: _token},
                        success: function (data) {
                            $('.search_navbar_items').html(data);
                        },
                        error: function (errors) {
                            var errorRes = errors.responseJSON.errors;
                            $(".search_navbar_items").html('Write Something');
                        }
                    });
                } else {
                    let pathname = $(location).attr('pathname');
                    // window.history.replaceState(null, '', pathname);
                    window.location.replace(pathname);
                    // window.location.replace("/");
                    // $(".search_items").html('Write Something');
                }

            }
            // Search items using navbar/header search box input fields ... 

            // Navbar Search input box ...
            if ($("#search_navbar_input").length > 0) {
                var search_url_1 = '#';

                $("#search_navbar_btn").on('click', function(e) {
                    e.preventDefault();
                    search_navbar_on_items(search_url_1);
                });
                $("#search_navbar_input").on("keyup", function () {
                    search_navbar_on_items(search_url_1);
                });
                $("#search_navbar_input").on("change", function () {
                    search_navbar_on_items(search_url_1);
                });
            }
            // Navbar Search input box ...

            function search_on_items(search_url) {
                // $('.search_items').html('<div class="loading"><div id="loading"></div></div>');

                var search_items = $("#search_input").val();
                var _token = $('#search_csrf_token').val();

                if (search_items.length > 0) {
                    $.ajax({
                        url: search_url,
                        type: 'post',
                        data: {search_items: search_items, _token: _token},
                        success: function (data) {
                            $('.search_items').html(data);
                        },
                        error: function (errors) {
                            var errorRes = errors.responseJSON.errors;
                            $(".search_items").html('Write Something');
                        }
                    });
                } else {
                    let pathname = $(location).attr('pathname');
                    // window.history.replaceState(null, '', pathname);
                    window.location.replace(pathname);
                    // window.location.replace("/");
                    // $(".search_items").html('Write Something');
                }

            }

            if ($("#search_input").length > 0) {
                var search_url_1 = '#';

                $("#search_btn").on('click', function(e) {
                    e.preventDefault();
                    search_on_items(search_url_1);
                });
                $("#search_input").on("keyup", function () {
                    search_on_items(search_url_1);
                });
                $("#search_input").on("change", function () {
                    search_on_items(search_url_1);
                });
            }

            // $('body').on('click', '.search_paginations ul.pagination li a', function (e) {
            //     e.preventDefault();
            //     var pagination_link = $(this).attr('href');
            //     search_on_items(pagination_link);
            // });

            // Search items using search modal box input fields ... 
            function modal_search_on_items(modal_search_url) {
                // $('.search_items').html('<div class="loading"><div id="loading"></div></div>');

                var search_items = $("#search_inputs").val();
                var _token = $('#search_csrf_token').val();

                if (search_items.length > 0) {
                    $.ajax({
                        url: modal_search_url,
                        type: 'post',
                        data: {search_items: search_items, _token: _token},
                        success: function (data) {
                            $('.search_items').html(data);
                        },
                        error: function (errors) {
                            var errorRes = errors.responseJSON.errors;
                            // console.log(errorRes);
                            $(".search_items").html('Write Something');
                        }
                    });
                } else {
                    let pathname = $(location).attr('pathname');
                    // var pathname = window.location.pathname;
                    window.location.replace(pathname);
                    // window.location.replace("/");
                    // $(".search_items").html('Write Something');
                }

            }
            // Search items using search modal box input fields ... 

            // Modal box Search input box ...
            if ($("#search_inputs").length > 0) {
                search_url_2 = '#';

                $("#search_btns").on('click', function(e) {
                    e.preventDefault();
                    modal_search_on_items(search_url_2);
                });
                $("#search_inputs").on("keyup", function () {
                    modal_search_on_items(search_url_2);
                });
                $("#search_inputs").on("change", function () {
                    modal_search_on_items(search_url_2);
                });
            }
             // Modal box Search input box ...

            // $('body').on('click', '.search_paginations ul.pagination li a', function (e) {
            //     e.preventDefault();
            //     var pagination_link_1 = $(this).attr('href');
            //     modal_search_on_items(pagination_link_1);
            // });

        });

        // Slider background effect js ...

        // $(function () {
        //     $('.js-fillcolor').fillColor();
        // });

        // $(function () {
        //     $('img').primaryColor(function (color, colors) {
        //         $(this)
        //         .parents('.wrapper')
        //         .css('background-color', 'rgb(' + color + ')')
        //     });
        // })


        // $(".owl-carousel").on('changed.owl.carousel', function(e) {
        //     console.log("sdfsdf");
        // });

        // $(document).ready(function() {
        //     $(".owl-wrapper").on('change', '.owl-item', function(e) {
        //         var rgb = getAverageRGB(document.getElementById('slider-img-1'));
        //         document.getElementById('slider-bg').style.backgroundColor = 'rgb('+rgb.r+','+rgb.g+','+rgb.b+')';
        //         var rgb2 = getAverageRGB(document.getElementById('slider-img-2'));
        //         var rgb3 = getAverageRGB(document.getElementById('slider-img-3'));
        //         var rgb4 = getAverageRGB(document.getElementById('slider-img-4'));
        //         document.getElementById('slider-bg').style.backgroundColor = 'rgb('+rgb4.r+','+rgb4.g+','+rgb4.b+')';
        //         var rgb5 = getAverageRGB(document.getElementById('slider-img-5'));
        //         if(rgb) {

        //         } else if(rgb2) {
        //             document.getElementById('slider-bg').style.backgroundColor = 'rgb('+rgb2.r+','+rgb2.g+','+rgb2.b+')';
        //             // document.getElementById('slider-bg').style.backgroundColor = '';
        //         } else if(rgb3) {
        //             document.getElementById('slider-bg').style.backgroundColor = 'rgb('+rgb3.r+','+rgb3.g+','+rgb3.b+')';
        //         } else if(rgb4) {
        //             document.getElementById('slider-bg').style.backgroundColor = 'rgb('+rgb4.r+','+rgb4.g+','+rgb4.b+')';
        //         } else {
        //             document.getElementById('slider-bg').style.backgroundColor = 'rgb('+rgb5.r+','+rgb5.g+','+rgb5.b+')';
        //         }
        //     });
        // });

        function getAverageRGB(imgEl) {
        
            var blockSize = 5, // only visit every 5 pixels
                defaultRGB = {r:0,g:0,b:0}, // for non-supporting envs
                canvas = document.createElement('canvas'),
                context = canvas.getContext && canvas.getContext('2d'),
                data, width, height,
                i = -4,
                length,
                rgb = {r:0,g:0,b:0},
                count = 0;
                
            if (!context) {
                return defaultRGB;
            }
            
            height = canvas.height = imgEl.naturalHeight || imgEl.offsetHeight || imgEl.height;
            width = canvas.width = imgEl.naturalWidth || imgEl.offsetWidth || imgEl.width;
            
            context.drawImage(imgEl, 0, 0);
            
            try {
                data = context.getImageData(0, 0, width, height);
            } catch(e) {
                alert('x'); /* security error, img on diff domain */
                return defaultRGB;
            }
            
            length = data.data.length;
            
            while ( (i += blockSize * 4) < length ) {
                ++count;
                rgb.r += data.data[i];
                rgb.g += data.data[i+1];
                rgb.b += data.data[i+2];
            }
            
            // ~~ used to floor values
            rgb.r = ~~(rgb.r/count);
            rgb.g = ~~(rgb.g/count);
            rgb.b = ~~(rgb.b/count);
            
            return rgb;
            
        }

        // $(document).ready(function() {
        //     $('#owl-carousel-one').on('change.owl.carousel', function(e) {
        //         console.log(e.relatedTarget.id);
        //         if(e.relatedTarget.id == 'slide_img_1'){
        //                 $("#slider_bg").css('background-color', 'orange');
        //         } else if(e.relatedTarget.id == 'slide_img_2'){
        //             $("#slider_bg").css('background-color', 'green');
        //         }

        //     });
        // });

        // Slider background effect js ...

        // magnifing plugin js ... 
        $(function() {
            $('.imgZoom').extm({
                position: 'right',
                rightPad: 30,
                squareOverlay: true,
                imageSrc: $(this).attr('src'),
                lazy: true,
                zoomLevel: 1,
                zoomSize: 1600,
            });
        });
        // magnifing plugin js ... 

        // Homepage newsletter button click Newsletter modal popup ...
        $(".pp-plane").on('click', function() {
            document.querySelector(".modal-box").style.visibility = "visible";
            document.querySelector(".fa-times").addEventListener("click", function() {
                document.querySelector(".modal-box").style.visibility = "hidden";
            });
        });
        // Homepage newsletter button click Newsletter modal popup ...


        /* Whatsapp Chat Widget by www.bloggermix.com */
        // $(document).on("click", "#send-it", function() {
        //     var a = document.getElementById("chat-input");
        //     if ("" != a.value) {
        //         var b = $("#get-number").text(),
        //         c = document.getElementById("chat-input").value,
        //         d = "https://web.whatsapp.com/send",
        //         e = b;
        //         f = "&text=" + c;
        //         if (/Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent))
        //         var d = "whatsapp://send";
        //         var g = d + "?phone=" + (window.CMFT_WHATSAPP || "+8801613615646") + e + f;
        //         var g = d + "?phone=" + (window.CMFT_WHATSAPP || "+8801613615646");
        //         window.open(g, "_blank");
        //     }
        // });
        $(document).on("click", ".informasi", function() {
            (document.getElementById("get-number").innerHTML = $(this).children(".my-number").text()),
            $(".start-chat,.get-new").addClass("show").removeClass("hide"),
            $(".home-chat,.head-home").addClass("hide").removeClass("show"),
            (document.getElementById("get-nama").innerHTML = $(this).children(".info-chat").children(".chat-nama").text()),
            (document.getElementById("get-label").innerHTML = $(this).children(".info-chat").children(".chat-label").text());
        });
        // $(document).on("click", ".close-chat", function() {
        //     $("#whatsapp-chat").addClass("hide").removeClass("show");
        // });
        // $(document).on("click", ".blantershow-chat", function() {
        //     $("#whatsapp-chat").addClass("show").removeClass("hide");
        // });

        // Web Version Whatsapp chat box with function ... 
        $(document).ready(function() {
            function Confirm(title, msg, $true, $false, action) {
                var $content =  "<div class='dialog-ovelay fadeIn'>" +
                                "<div class='dialog zoomIn'><header>" +
                                " <h3> " + title + " </h3> " +
                                "<i class='fa fa-close'></i>" +
                            "</header>" +
                            "<div class='dialog-msg'>" +
                                " <p> " + msg + " </p> " +
                            "</div>" +
                            "<footer>" +
                                "<div class='controls'>" +
                                    " <button class='button button-primary-flat doAction' id='send-it'>" + $true + "</button> " +
                                    " <button class='button button-default-flat cancelAction'>" + $false + "</button> " +
                                "</div>" +
                            "</footer>" +
                        "</div>" +
                        "</div>";
                
                $('body').prepend($content);
                
                $('body').off('click', '.doAction');
                $('body').on('click', '.doAction', function () {
                    $(this).parents('.dialog-ovelay').find('.dialog').removeClass('zoomIn').addClass('zoomOut');
                    $(this).parents('.dialog-ovelay').fadeOut(function () {
                        $(this).remove();
                    });
                    action();
                });
                
                $('.cancelAction, .fa-close').click(function () {
                    $(this).parents('.dialog-ovelay').find('.dialog').removeClass('zoomIn').addClass('zoomOut');
                    $(this).parents('.dialog-ovelay').fadeOut(function () {
                        $(this).remove();
                    });
                });
            }
            /*End Confirm Box*/
            
            $('.blantershow-chat').click(function () {
                window.open("./pages/contact-us.html", "_blank");
                // Confirm('Whatsapp Chat', ' Are you sure you want to WhatsApp chat with  Comfort?', '<<', 'Cancel', function () {
                //     window.open("./pages/contact-us.html", "_blank");
                //     // window.location.href="pages/contact-us.html";
                // });
            });
        });
        // Web Version Whatsapp chat box with function ...
        
        // Mobile Version Whatsapp chat box with function ... 
        $(document).ready(function() {
            function Confirm(title, msg, $true, $false, action) {
                var $content =  "<div class='mob-dialog-ovelay fadeIn'>" +
                                "<div class='mob-dialog zoomIn'><header>" +
                                " <h3> " + title + " </h3> " +
                                "<i class='fa fa-close'></i>" +
                            "</header>" +
                            "<div class='mob-dialog-msg'>" +
                                " <p> " + msg + " </p> " +
                            "</div>" +
                            "<footer>" +
                                "<div class='controls'>" +
                                    " <button class='button button-primary-flat doAction' id='send-it'>" + $true + "</button> " +
                                    " <button class='button button-default-flat cancelAction'>" + $false + "</button> " +
                                "</div>" +
                            "</footer>" +
                        "</div>" +
                        "</div>";
                
                $('body').prepend($content);
                
                $('body').off('click', '.doAction');
                $('body').on('click', '.doAction', function () {
                    $(this).parents('.mob-dialog-ovelay').find('.dialog').removeClass('zoomIn').addClass('zoomOut');
                    $(this).parents('.mob-dialog-ovelay').fadeOut(function () {
                        $(this).remove();
                    });
                    action();
                });
                
                $('.cancelAction, .fa-close').click(function () {
                    $(this).parents('.mob-dialog-ovelay').find('.mob-dialog').removeClass('zoomIn').addClass('zoomOut');
                    $(this).parents('.mob-dialog-ovelay').fadeOut(function () {
                        $(this).remove();
                    });
                });
            }
            /*End Confirm Box*/
            
            $('.whatsapp-chat').click(function () {
                d = "https://web.whatsapp.com/send";
                // e = b;
                // f = "&text=" + c;
                if (/Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent))
                var d = "whatsapp://send";
                // var g = d + "?phone=" + (window.CMFT_WHATSAPP || "+8801613615646") + e + f;
                var g = d + "?phone=" + (window.CMFT_WHATSAPP || "+8801613615646");
                window.open(g, "_blank");
            });
            
            // $('.mobile-blantershow-chat').click(function () {
            //     Confirm('Go to Whatsapp Chat', ' Are you sure you want to WhatsApp chat with Comfort?', '<<', 'Cancel', function () {
            //         // window.open('https://web.whatsapp.com/send');
            //         $(document).on("click", "#send-it", function() {
            //             // var a = document.getElementById("chat-input");
            //             // if ("" != a.value) {
            //                 // var b = $("#get-number").text(),
            //                 // c = document.getElementById("chat-input").value,
            //                 d = "https://web.whatsapp.com/send";
            //                 // e = b;
            //                 // f = "&text=" + c;
            //                 if (/Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent))
            //                 var d = "whatsapp://send";
            //                 // var g = d + "?phone=" + (window.CMFT_WHATSAPP || "+8801613615646") + e + f;
            //                 var g = d + "?phone=" + (window.CMFT_WHATSAPP || "+8801613615646");
            //                 window.open(g, "_blank");
            //             // }
            //         });
            //     });
            // });
            
            $('.mobile-blantershow-chat').click(function () {
                d = "https://web.whatsapp.com/send";
                // e = b;
                // f = "&text=" + c;
                if (/Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent))
                var d = "whatsapp://send";
                // var g = d + "?phone=" + (window.CMFT_WHATSAPP || "+8801613615646") + e + f;
                var g = d + "?phone=" + (window.CMFT_WHATSAPP || "+8801613615646");
                window.open(g, "_blank");
            });
            
        });
        // Mobile Version Whatsapp chat box with function ...
        
        // Mobile navbar whatsapp chat ... 
        // $(document).on("click", ".mobile-blantershow-chat", function() {
        //     $("#whatsapp-chat").addClass("show").removeClass("hide");
        // });
        // Mobile navbar whatsapp chat ... 
        // Video Image popup lightbox ... 
        $(document).ready(function () {
            // $(document).delegate('*[data-toggle="lightbox"]', 'click', function(event) {
            //     event.preventDefault();
            //     $(this).ekkoLightbox();
            // });
            $('.popup-youtube').magnificPopup({
                type: 'iframe'
            });
        });
       // Video Image popup lightbox ...

// Product search filter ...
// $(document).ready(function () {
//     var selected_cat_id = $('.common_selector.category:checked').val();
//     var search_url = 'https://#/product_search_data';
//     filter_data(search_url);

//     $('body').on('click', '.pagination a', function (e) {
//         e.preventDefault();
//         var url_1 = $(this).attr('href');
//         filter_data(url_1);
//     });

//     function filter_data(url) {
//         $('.row .paginations').html('<div id="loading"></div>');
//         var action = 'fetch_data';
//         var minimum_price = $('#hidden_minimum_price').val();
//         var maximum_price = $('#hidden_maximum_price').val();
//         var brand = get_filter('brand');
//         var category = get_filter('category');
//         var size = get_filter('size');
//         var color = get_filter('color');
//         var onChangeProductFilter = $('.orderByPrice').val();
//         var limitProduct = $('.limitProduct').val();
//         $.ajax({
//             url: url,
//             method: "get",
//             data: {
//                 action: action,
//                 minimum_price: minimum_price,
//                 maximum_price: maximum_price,
//                 brand: brand,
//                 category: category,
//                 size: size,
//                 color: color,
//                 onChangeProductFilter: onChangeProductFilter,
//                 limitProduct: limitProduct,
//             },
//             success: function (data) {
//                 $('#ajax_view_product_list').html(data);
//                 // $("html, body").animate({ scrollTop: $('.shop-head').offset().top }, 200);
//             }
//         });
//     }

//     function get_filter(class_name) {
//         var filter = [];
//         $('.' + class_name + ':checked').each(function () {
//             filter.push($(this).val()); 
//         });
//         return filter;

//     }

//     $('.common_selector').click(function () {
//         url = 'https://#/product_search_data';
//         filter_data(url);
//     });
    
//     $('.orderByPrice').on('change', function () {
//         url = 'https://#/product_search_data';
//         filter_data(url);
//     });
    
// //    $('.common_selector').on('change', function () {
// //        var orderByPrice = $('.orderByPrice').val();
// //        var limitProduct = $('.limitProduct').val();
// //        url = 'https://#/product_search_data';
// //        filter_data(url);
// //    });

//     $('.slider-range-price').slider({
//         range: true,
//         min: 0,
//         max: 10,
//         values: [0,10],
//         step: 100,
//         stop: function (event, ui) {
//             $('.amount-range-price').html(ui.values[0] + ' - ' + ui.values[1]);
//             $('#hidden_minimum_price').val(ui.values[0]);
//             $('#hidden_maximum_price').val(ui.values[1]);
//             url = 'https://#/product_search_data';
//             filter_data(url);
//         }
//     });

// });
        // Product search filter ...

        // Scrolling left side facebook icon ...
        $(document).ready(function() {
            window.addEventListener('scroll', function () {
                if (window.scrollY > 350) {
                    document.getElementById('social-icon').classList.add('d-block');
                } else {
                    document.getElementById('social-icon').classList.remove('d-block');
                }          
            });
        });
        // Scrolling left side facebook icon ...

               $(document).ready(function() {
            $('.media-icons a').on('click', function() {
                $('.top-search').css('z-index', '9')
            });

            $('.cart-close').on('click', function() {
                $('.top-search').css('z-index', '99')
            });
        });

    }); 

 
    function handleSearchProductByButtomClick() 
    {
      var input_search_val = $('#search-txt').val();
      // console.log(input_search_val)
      toastr.options = {
        "closeButton": true,
        "newestOnTop": true,
        "positionClass": "toast-top-right"
      };
      if(input_search_val.length > 0)
      {
        $.ajax({
          url: "./product/product-search.html",
          method: "POST",
          data: {
            _token: "#",
            search_products: input_search_val,
          },
          datatype: 'html',
          beforeSend: function() {
          },
          success: function (response) {
            if(response.success == true)
            {
              $("#search_products").html(response.html);
            }
          }
        });
      } else {
        $('#search_msg').text("Search field are required")
        setTimeout(function () {
            $('#search_msg').text('');
        }, 1000);
        // toastr.warning("Search field are required):");
      }
      
    }
    $(document).ready(function() {
      $(document).on('click', 'li.search-list', function() { 
        let list_search_val = $(this).text();
        $.ajax({
         url: "./product/product-search.html",
          method: "POST",
          data: {
            _token: "#",
            search_product: list_search_val,
          },
          datatype: 'html',
          beforeSend: function() {
          },
          success: function (response) {
            if(response.success == true)
            {
              $("#search_products").html(response.html);
            }
          }
        });
      });
      // Newsletter popup message ... 
        // window.addEventListener("load", function(){
        //     setTimeout(function open(event){
        //         document.querySelector(".modal-box").style.visibility = "visible";
        //     }, 2000)
        // });
        // document.querySelector(".fa-times").addEventListener("click", function(){
        //     document.querySelector(".modal-box").style.visibility = "hidden";
        // });

        // window.addEventListener("load", function(){
        //     setTimeout(function open(event){
        //         document.querySelector(".popup-newsletter").style.display = "block";
        //     }, 1200)
        // });
        // document.querySelector("#close").addEventListener("click", function(){
        //     document.querySelector(".popup-newsletter").style.display = "none";
        // });
      // Newsletter popup message ... 
    });


  

        window.setTimeout(function () {
            $(".s_w_message").fadeTo(500, 0).slideUp(500, function () {
                $(this).remove();
            });
        }, 4000);
    
 
    function handleSearchProductByNavbarButtomClick() 
    {
      var input_search_val = $('#search-navbar-txt').val();
      // console.log(input_search_val)
      toastr.options = {
        "closeButton": true,
        "newestOnTop": true,
        "positionClass": "toast-top-right"
      };
      if(input_search_val.length > 0)
      {
        $.ajax({
         url: "./product/product-search.html",
          method: "POST",
          data: {
            _token: "#",
            search_products: input_search_val,
          },
          datatype: 'html',
          beforeSend: function() {
          },
          success: function (response) {
            if(response.success == true)
            {
              $("#search_products").html(response.html);
            }
          }
        });
      } else {
        // $('#search_navbar_msg').text("Search field are required")
        // setTimeout(function () {
        //     $('#search_navbar_msg').text('');
        // }, 1000);
        toastr.warning("Search field are required! :(");
      }
      
    }
    $(document).ready(function() {
      $(document).on('click', 'li.search-navbar-list', function() { 
        let list_search_val = $(this).text();
        $.ajax({
          url: "https://#/product-search",
          method: "POST",
          data: {
            _token: "#",
            search_product: list_search_val,
          },
          datatype: 'html',
          beforeSend: function() {
          },
          success: function (response) {
            if(response.success == true)
            {
              $("#search_products").html(response.html);
            }
          }
        });
      });
      
    });


  

(function(){
 function openAuth(){var m=document.getElementById('login');if(!m)return;m.classList.add('cmft-auth-open');m.setAttribute('aria-hidden','false');document.body.style.overflow='hidden';}
 function closeAuth(){var m=document.getElementById('login');if(!m)return;m.classList.remove('cmft-auth-open');m.setAttribute('aria-hidden','true');document.body.style.overflow='';}
 document.addEventListener('click',function(e){
  var trigger=e.target.closest('[data-target="#login"],a[href="#login"],a[href$="#login"]');
  if(trigger){e.preventDefault();openAuth();return;}
  var close=e.target.closest('#login .close,[data-dismiss="modal"]');
  if(close){e.preventDefault();closeAuth();return;}
  if(e.target.id==='login')closeAuth();
 });
 document.addEventListener('keydown',function(e){if(e.key==='Escape')closeAuth();});
 document.addEventListener('DOMContentLoaded',function(){
  var m=document.getElementById('login');if(!m)return;
  m.classList.remove('fade');m.setAttribute('aria-hidden','true');
  var tabs=m.querySelectorAll('.nav-link-login');
  tabs.forEach(function(tab){tab.addEventListener('click',function(e){e.preventDefault();tabs.forEach(t=>t.classList.remove('active'));tab.classList.add('active');var target=tab.getAttribute('href');m.querySelectorAll('.tab-pane').forEach(p=>p.classList.toggle('active','#'+p.id===target));});});
 });
})();


(function(){
const modal=document.getElementById('login'); if(!modal||modal.dataset.cmftReady==='1')return;
modal.dataset.cmftReady='1';
const $=(s)=>modal.querySelector(s);
const loginPane=modal.querySelector('#login-form'), registerPane=modal.querySelector('#register');
function show(open){modal.classList.toggle('cmft-auth-open',open);document.body.style.overflow=open?'hidden':'';}
document.addEventListener('click',function(e){
 const trigger=e.target.closest('[data-toggle="modal"][data-target="#login"],a[href="#login"],[href="#login"]');
 if(trigger){e.preventDefault();show(true);}
 if(e.target.closest('#login .close,[data-dismiss="modal"]')){e.preventDefault();show(false);}
 if(e.target===modal)show(false);
 const tab=e.target.closest('#login .nav-link-login'); if(tab){e.preventDefault();modal.querySelectorAll('.nav-link-login').forEach(x=>x.classList.remove('active'));tab.classList.add('active');const id=tab.getAttribute('href');modal.querySelectorAll('.tab-pane').forEach(x=>x.classList.toggle('active','#'+x.id===id));}
});
document.addEventListener('keydown',e=>{if(e.key==='Escape')show(false)});
function error(pane,msg){let box=pane.querySelector('.cmft-auth-error');if(!box){box=document.createElement('div');box.className='cmft-auth-error';pane.prepend(box)}box.textContent=msg;box.style.display='block'}
function field(pane,type){return [...pane.querySelectorAll('input')].find(x=>x.type===type||x.name===type)}
function ensureNames(){
 const lp=loginPane,rp=registerPane;
 let li=lp.querySelectorAll('input'); if(li[0])li[0].name='email'; if(li[1])li[1].name='password';
 let ri=rp.querySelectorAll('input'); if(ri[0])ri[0].name='email'; if(ri[1])ri[1].name='password'; if(ri[2])ri[2].name='password_confirmation';
 if(ri[0]){let f=document.createElement('input');f.type='text';f.name='name';f.placeholder='Full name';f.className=ri[0].className;f.style.marginBottom='12px';ri[0].parentNode.parentNode.insertBefore(f,ri[0].parentNode)}
}
ensureNames();
async function send(url,data,pane,button){try{button.disabled=true;let r=await fetch(url,{method:'POST',headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]')?.content||''},credentials:'same-origin',body:JSON.stringify(data)});let j=await r.json();if(!r.ok)throw new Error(j.message||'Request failed');show(false);location.reload()}catch(err){error(pane,err.message)}finally{button.disabled=false}}
const forms=modal.querySelectorAll('form'); if(forms[0])forms[0].addEventListener('submit',e=>{e.preventDefault();let p=loginPane,b=e.submitter;send('/auth/login',{email:field(p,'email')?.value,password:field(p,'password')?.value,remember:!!p.querySelector('#customCheck1:checked')},p,b)});
if(forms[0]){const reg=registerPane;reg.closest('form').addEventListener('submit',e=>{if(!reg.classList.contains('active'))return;e.preventDefault();let b=e.submitter;send('/auth/register',{name:reg.querySelector('[name=name]')?.value,email:field(reg,'email')?.value,password:field(reg,'password')?.value,password_confirmation:reg.querySelector('[name=password_confirmation]')?.value},reg,b)})}
})();

