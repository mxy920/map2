$(function () {
    $(document).ready(function () {
        var xlx = {
            init: function () {
                switch (jsFun) {
                    case 'home':
                        xlx.homePage();
                        break;
                    case 'product-info':
                        xlx.productsInfo();
                        break;
                }
            },
            homePage: function () {
                var mySwiper = new Swiper ('.ca-list', {
                    slidesPerView: 2,
                    spaceBetween: 10,
                    slidesPerGroup: 1,
                    slidesPerColumn : 1,
                    speed:1000,
                    paginationClickable: true,
                    autoplayDisableOnInteraction:false,
                    touchMoveStopPropagation:false ,
                    navigation: {
                        nextEl: '.ca-btn .swiper-button-next',
                        prevEl: '.ca-btn .swiper-button-prev',
                    },
                    pagination: {
                        el: '.ca-btn .swiper-pagination',
                        clickable: true,
                      },
                    breakpoints: {
                        380: {
                            slidesPerView:1,
                        }
                    },
                });
            },
            productsInfo: function () {
                $('table').wrap('<div class="table-responsive"> </div>');
                $(".page-all").text($('#gallery-main .swiper-slide').length);
                var gallerySwiper = new Swiper('#gallery-main', {
                    pagination: {
                        el: '#gallery-main .swiper-pagination',
                        clickable: true,
                    },
                    on: {
                        slideChangeTransitionStart: function () {
                            var i = this.activeIndex + 1;
                            $(" .page-now").html(i);
                        },
                    },
                });
            }
        };
        $(function () {
            jsFun = $("#js").attr('page');
            xlx.init();
        });
        $('.nav-btn').on('click',function () {
            $(this).toggleClass('toggle-animate');
            $('nav').toggleClass('active')
        });
        $(window).on('scroll', function () {
            var moduleHeight = $('#top').height();
            var navHeight = $('#nav').height();
            if ($(document).scrollTop() > moduleHeight) {
                $("#nav").addClass("down");
                $('.body').css('margin-top', navHeight);
            }else {
                $("#nav").removeClass("down");
                $('.body').css('margin-top', 0);
            }
            var canScroll = true;
            var scrollTop_num = 0;
            if ($(".nav-r-btn").hasClass("toggle-animate") || $('.form-mask').hasClass('active')) {
                canScroll = false;
            }
            if (canScroll == false) {
                $(window).scrollTop(scrollTop_num);
            } else {
                scrollTop_num = $(window).scrollTop();
            }
        });
        $('.nav .submenu').parent().prepend('<i class="icon-right"></i>');
        // 分组导航
        $(".nav .icon-right").on('click', function () {
            $(this).parent().toggleClass('active');
            $(this).parent().find('.submenu').slideToggle('slow');
        });
        $('.top-btn').click(function(){
            scrollTop(0);
        });
        $(".sendInquiry").on('click', function () {
            var top = $('.form-m').offset().top - 110;
            scrollTop(top);
        });
        function  scrollTop(top) {
            $("html,body").animate({
                scrollTop:top,
                easing: "swing"
            }, 500);
        }
         var moduleHeight = $('.module-fixed').height();
             if($(document.body).height() < $(window).height()+moduleHeight){
                  $(".module-fixed").addClass("b_bar");
                  $('footer').css('padding-bottom',moduleHeight);
             }
        $(window).on('scroll', function () {
            if($(document.body).height() > $(window).height()+moduleHeight){
             if ($(document).scrollTop() > moduleHeight){
                 $(".module-fixed").addClass("b_bar");
                 $('footer').css('padding-bottom',moduleHeight);
              } else{
               $(".module-fixed").removeClass("b_bar");
              }
            }
            var canScroll = true;
            var scrollTop_num = 0;
            if ($(".nav-r-btn").hasClass("toggle-animate") || $('.form-mask').hasClass('active')) {
                canScroll = false;
            }
            if (canScroll == false) {
                $(window).scrollTop(scrollTop_num);
            } else {
                scrollTop_num = $(window).scrollTop();
            }
        });
    })
    setTimeout(function(){if($("#liproducts .submenu").length){$("#liproducts").addClass("active");$("#liproducts .submenu").slideDown()};},200)
});
