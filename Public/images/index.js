var proshowCount = 4;
var badelay = 7000;

$(document).ready(function () {
	$('.inner-l .sf-menu li').each(function () {
		if ($(this).find($('ul')).length > 0)
			$(this).addClass('nav-list').prepend('<i></i>')
	})
	$('.inner-l .sf-menu li.nav-list i').click(function () {
		$(this).parent().find('ul:eq(0)').slideToggle()
		$(this).parent().toggleClass('active1')
	})

	var _w = $(window).width();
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
			new WOW().init();
			var mySwiper1 = new Swiper('#banner', {
				autoplay: {
					delay: badelay,
					stopOnLastSlide: false,
					disableOnInteraction: true,
				},
				speed: 1000,
				loop: true,
				paginationClickable: true,
				autoplayDisableOnInteraction: false,
				touchMoveStopPropagation: false,
				pagination: {
					el: '#banner .swiper-pagination',
					clickable: true,
				},
				navigation: {
					nextEl: '#banner .swiper-button-next',
					prevEl: '#banner .swiper-button-prev',
				},
			});
			window.mySwiper1 = mySwiper1;
			var mySwiper2 = new Swiper('#recommended-products-list', {
				slidesPerView: proshowCount,
				spaceBetween: 25,
				slidesPerGroup: 1,
				slidesPerColumn: 1,
				slidesPerColumnFill: 'row',
				speed: 1000,
				loop: true,
				navigation: {
					nextEl: '.recommended-list-btn .swiper-button-next',
					prevEl: '.recommended-list-btn .swiper-button-prev',
				},
				breakpoints: {
					1200: {
						slidesPerView: 3,
						spaceBetween: 10
					},
					767: {
						slidesPerView: 2,
					},
					480: {
						slidesPerView: 1,
					}
				},
			});
			$('.recommended-img').height($('.recommended-img').outerWidth());
		},
	};
	$(function () {
		jsFun = $("#js").attr('page');
		xlx.init();
		$(window).scrollTop(2);
	});
	$(window).on('scroll', function () {
		var moduleHeight = $('.top').height();
		var navHeight = $('.header-nav').height();
		if ($(document).scrollTop() > moduleHeight) {
			$("header").addClass("down");
			$('.body').css('margin-top', navHeight);
		} else {
			$("header").removeClass("down");
			$('.body').css('margin-top', 0);
		}
	});
	$('.top-btn').click(function () {
		scrollTop(0);
	});
	$(".sendInquiry").on('click', function () {
		var top = $('.pro-inquiry').offset().top - 120;
		scrollTop(top);
	});
	$('.search').click(function () {
		$('.search-from').toggleClass('active');
	});
	$('.searchOff').click(function () {
		$('.search-from').removeClass('active');
	});

	function scrollTop(top) {
		$("html,body").animate({
			scrollTop: top,
			easing: "swing",
		}, 500);
	}
	var txt = $('.bPosition a:last-child').text();
	// $('.proCon .nav-list a').each(function () {
	//     if ($(this).text() == txt) {
	//         $(this).addClass('currentProType')
	//     }
	// });
	// $('.sf-menu .currentProType').closest('.nav-list').addClass('active').find('.sub-menu').stop().slideDown();

	if (_w < 992) {
		$('.nav .submenu').parent().prepend('<i class="icon-right"></i>');
		$('.search').on('click', function () {
			$('.mask').addClass('mask-block');
			$('.nav-btn').removeClass('toggle-animate');
			$('#nav').removeClass('actived');
			if (!$('.search-from').hasClass('active'))
				$('.mask').removeClass('mask-block');
		});
		$('.nav-btn').on("click", function () {
			$(this).toggleClass('toggle-animate');
			$('#nav').toggleClass('actived');
			$('.search-from').removeClass('active');
			$('.mask').addClass('mask-block');
			if (!$('#nav').hasClass('actived'))
				$('.mask').removeClass('mask-block');
		});

		$("#nav .nav-list").on('click', function () {
			$(this).toggleClass('actived');
			$(this).find('.submenu').slideToggle('slow');
		});
		$('.mask').click(function () {
			$('.mask').toggleClass('mask-block');
			$('.nav-btn').removeClass('toggle-animate');
			$('#nav').removeClass('actived');
			$('.search-from').removeClass('active');
		});
	}
})

function langEvent() {
	if ($(".lang").length) {
		if ($(".lang-wrap li").length > 10) {
			$(".lang-drop").addClass("lang-flex")
		}
		$(".lang-icon").on("click", function (e) {
			e.stopPropagation();
			$(".lang-drop").css({
				transform: ""
			});
			$(".lang-arrow").css({
				left: ""
			});
			var dropLeft = Math.ceil($(".lang-drop").offset().left);
			var langLeft = Math.ceil($(".lang").offset().left);
			var dropTranslateX = Math.ceil($(".lang-drop").css("transform").replace(/[^0-9\-,.]/g, "").split(
				",")[4]);
			var dropWidth = Math.ceil($(".lang-drop").width());
			var docWidth = Math.ceil($(window).width());
			if (dropLeft < 0) {
				$(".lang-drop").css({
					transform: "translateX(" + (dropTranslateX - dropLeft + 8) + "px)"
				});
				$(".lang-arrow").css({
					left: langLeft + 9
				})
			}
			if (docWidth - dropWidth < dropLeft) {
				var beyond = dropLeft - (docWidth - dropWidth);
				$(".lang-drop").css({
					transform: "translateX(" + (dropTranslateX - beyond - 8) + "px)"
				});
				var newDropLeft = Math.ceil($(".lang-drop").offset().left);
				$(".lang-arrow").css({
					left: langLeft - newDropLeft + 9
				})
			}
			$(".lang-drop").toggleClass("active")
		});
		document.addEventListener("click", function (e) {
			var e = e || window.event;
			var elem = e.target || e.srcElement;
			while (elem) {
				if (elem.className && elem.className == "lang") {
					return
				}
				elem = elem.parentNode
			}
			$(".lang-drop").removeClass("active")
		})
	}
}
langEvent();