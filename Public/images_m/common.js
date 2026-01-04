//Product search
function PSearch(){
    var vSearchVal = $.trim($("#txtSearch").val());
    if (vSearchVal == ""){
        alert("Please enter product name!");
        return false;
    }
    if (vSearchVal.length <= 1){
        return false;
    }
    if (vSearchVal.indexOf("<") > -1 || vSearchVal.indexOf(">") > -1){
        return false;
    }
    location.href = "http://" + document.domain + "/search/" + encodeURIComponent(vSearchVal.replace(/\+/g, "((()))")) + ".html"
}

function IsMobile(){
    var a = navigator.userAgent;
    var b = ["Android", "iPhone", "SymbianOS", "Windows Phone", "iPad", "iPod"];
    var d = false;
    for (var c = 0; c < b.length; c++){
        if (a.indexOf(b[c]) > 0){
            d = true;
            break
        }
    }
    return d
}

//Determine if it is a PC
function IsPC(){ for (var n = navigator.userAgent, i = new Array("Android", "iPhone", "SymbianOS", "Windows Phone", "iPad", "iPod"), r = !0, e = 0; e < i.length; e++)if (0 < n.indexOf(i[e])){ r = !1; break } return r }

//Jump if it is pc
function IfPCTurn(){
    var hrefa = window.location.href.split(".")[0];if (IsPC() && hrefa.charAt(hrefa.length - 1) == "m") this.window.location.href = this.window.location.href.replace("http://m.", "http://www.")
}

$(function (){
    $("#txtSearch").keydown(function (e){
        var curKey = e.which;
        if (curKey == 13){
            PSearch();
        }
    });
    //IfPCTurn()
});
var browser = {
    versions: function (){
        var u = navigator.userAgent, app = navigator.appVersion;
        return {
            trident: u.indexOf('Trident') > -1,
            presto: u.indexOf('Presto') > -1,
            webKit: u.indexOf('AppleWebKit') > -1,
            gecko: u.indexOf('Gecko') > -1 && u.indexOf('KHTML') == -1,
            //mobile: !!u.match(/AppleWebKit.*Mobile.*/),
            mobile: u.indexOf('Mobile') > -1,
            ios: !!u.match(/\(i[^;]+;( U;)? CPU.+Mac OS X/),
            android: u.indexOf('Android') > -1 || u.indexOf('Linux') > -1,
            iPhone: u.indexOf('iPhone') > -1,
            iPad: u.indexOf('iPad') > -1,
            webApp: u.indexOf('Safari') == -1,
            weixinApp: u.indexOf('Version') > -1
        };
    }(),
    language: (navigator.browserLanguage || navigator.language).toLowerCase()
};

function getQueryStringByName(name){
    var result = location.search.match(new RegExp("[\?\&]" + name + "=([^\&]+)", "i"));
    if (result == null || result.length < 1){
        return "";
    }
    return result[1];
}

$(function (){
    $("a[href^='tel']").click(function (){
        if (browser.versions.mobile){
            if (browser.versions.weixinApp){
                var tel = $(this).attr('href').substring(4);
            }
        } else {
            alert('Please use your mobile phone to visit!');
            return false;
        }
    });

    $(".header a.links").toggle(function (){
        $(".sidebar").stop(true).css({ "display": "block", "z-index": "99999" });
        $(".sidebar").stop(true).animate({ "right": "0%" });
        function show(){
            $(".bj").stop(true).css({ "z-index": "2", "display": "block" });
            $(".bj").stop(true).animate({ "opacity": "0.6" });
        }
        setTimeout(show, 300);
    }, function (){
        $(".sidebar").stop(true).animate({ "right": "-50%" });
        function show(){
            $(".bj").stop(true).animate({ "opacity": "0" });
            $(".sidebar").stop(true).css({ "display": "none" });
            $(".sidebar").stop(true).css({ "z-index": "999" });
        }
        setTimeout(show, 300);
        $(".bj").stop(true).css({ "display": "none" });
    }
    );

    $(".header a.contect").toggle(function (){
        $(".touch").stop(true).show(300);
        function show(){
            $(".bj").stop(true).css({ "z-index": "8", "display": "block" });
            $(".bj").stop(true, false).animate({ "opacity": "0.6" });
            $(".touch").stop(true).css({ "opacity": "1" });
        }
        setTimeout(show, 300);

    }, function (){
        $(".touch").stop(true).hide(300);
        function show(){
            $(".bj").stop(true, false).animate({ "opacity": "0" });
        }
        setTimeout(show, 300);
        $(".bj").stop(true).css({ "display": "none" });
    });

    $(".bj").click(function (){
        if ($(".touch").is(":visible")){
            $(".touch").stop(true).hide(300);
            function show(){
                $(".bj").stop(true, false).animate({ "opacity": "0" });

            }
            setTimeout(show, 300);
            $(".bj").stop(true).css({ "display": "none" });
        }
        else if ($(".sidebar").is(":visible")){
            $(".sidebar").stop(true).animate({ "right": "-50%" });
            function a(){
                $(".bj").stop(true).animate({ "opacity": "0" });
                $(".bj").stop(true).css({ "display": "none" });
            }
            setTimeout(a, 300);
            $(".bj").stop(true).css({ "display": "none" });
        }
    });

    $("a.back").click(function (){
        if (window.history.length <= 1){
            window.location.href = '/';
        } else {
            window.history.back();
        }
    });
});

//Email,whatsapp,skype
$(function (){
	$(document).on("click","#A_1,#A_2,#A_3,#A_4,#A_6,#A_9,#A_16,#T9,#M9,#F9" ,function (){
        $.ajax({
            type: "POST",
            url: "/OutOpen/AddEmailRecord",
            data: {
                fromEmail: $(this).attr("href").replace("mailto:", ""),
                pathPage: document.URL,
                typeid: $(this).attr('id')
            },
            dataType: "jsonp",
            jsonp: "callback",
            crossDomain: !0,
            jsonpCallback: "result",
            error: function (){},
            success: function (e){},
            async: !1
        })
    });
	$(document).on("click","#A_8,#T8,#M8,#F8" ,function (){
		let indexvalue = $(this).attr("href").indexOf("whatsapp");
        if (indexvalue>=0) 
		{
			 let tel = $(this).attr("href").replace("https://api.whatsapp.com/send?l=en&phone=", "");
			if (tel != null && tel != undefined)
			{
				$.ajax({
					type: "POST",
					url: "/OutOpen/AddWhatsAppRecord",
					data: {
						fromtel: tel,
						pathPage: document.URL,
                        typeid: $(this).attr('id')
					},
					dataType: "jsonp",
					jsonp: "callback",
					crossDomain: true,
					jsonpCallback: "result",
					error: function (){ },
					success: function (a){ },
					async: false
				});
			}
		}
	});
	$(document).on("click","#A_7,#T7,#M7,#F7" ,function (){
		let indexvalue = $(this).attr("href").indexOf("skype");
        if (indexvalue >= 0) 
		{
			let tel = $(this).attr("href").replace("skype:", "").replace("?chat", "");
			if (tel != null && tel != undefined){
				$.ajax({
					type: "POST",
					url: "/OutOpen/AddSkypeRecord",
					data: {
						fromtel: tel,
						pathPage: document.URL,
                        typeid: $(this).attr('id')
					},
					dataType: "jsonp",
					jsonp: "callback",
					crossDomain: true,
					jsonpCallback: "result",
					error: function (){ },
					success: function (a){ },
					async: false
				});
			}
		}
	});
});

//Video delay 3 seconds display
$(function(){
    setTimeout(function(){
        $("iframe[youtube-src]").each(function(){
            var youtubeurl = $(this).attr("youtube-src");
            $(this).attr("src", youtubeurl);
        })
    },3000)
});

$('.wmkc-template-55 .wmkc-faq-item:not(:first-of-type) .wmkc-faq-tit').removeClass('active').next('.wmkc-faq-box').hide();
$('.wmkc-template-55').on('click', '.wmkc-faq-tit', function () {
  $(this).parent().siblings().children('.wmkc-faq-tit').removeClass('active').next('.wmkc-faq-box').slideUp();
  $(this).toggleClass('active').next('.wmkc-faq-box').stop().slideToggle();
});