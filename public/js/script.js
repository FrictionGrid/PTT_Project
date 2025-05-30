
// menu sticky
var previousScroll = 0;
$(window).scroll(function() {
    if ($(this).scrollTop() > 25){  
        $('.wrap_menu').addClass("sticky");
    }
    else{
        $('.wrap_menu').removeClass("sticky");
    }
});

$(document).ready(function(){
    if (window.location.href.indexOf("#") > -1) {
        var pageurl = $(location).attr("href");
        var idsection = pageurl.substring(pageurl.indexOf('#'));
        var mmH = $('.wrap_menu').outerHeight(true) + 20;
        if ($(idsection).length) {
            $("html, body").animate({
                scrollTop: $(idsection).offset().top - mmH
            }, 1000);
        }
    }
    
    var mmH = $('.wrap_menu').outerHeight(true)
    // $('.container-fluid').eq(0).css('margin-top', mmH);

    $( '.wrap_btn_menu' ).click(function (event) {
        if (  $( ".mainmenu" ).is( ":hidden" ) ) {
              $(this).addClass("active");
              $( ".mainmenu" ).effect('slide', { direction: 'right', mode: 'show' }, 500);
              $('.mm_overlay').fadeIn();
        } else {
            $(this).removeClass("active");
            $( ".mainmenu" ).effect('slide', { direction: 'right', mode: 'hide' }, 500);
            $( ".wrap_btn_menu" ).removeClass('active');
            $('.mm_overlay').fadeOut();
        }
        event.stopPropagation();
      });

      $('.mm_overlay, .close_menu').click(function(event) {
        $( ".mainmenu" ).effect('slide', { direction: 'right', mode: 'hide' }, 500);
        $('.wrap_btn_menu').removeClass("active");
        $('.mm_overlay').fadeOut();
    });
    
    
  var previousScroll = 0;
      $(window).scroll(function(event){
        var scroll = $(this).scrollTop();
        if (scroll > previousScroll){
            $('.wrap_menu').addClass('hide');
        } else {
            $('.wrap_menu').removeClass('hide');
        }
        previousScroll = scroll;
      });
      $('.wrap_menu').removeClass('hide');

     $( '.hassub' ).click(function (event) {
	  if (  $(this).children( ".submenu" ).is( ":hidden" ) ) {
		  	$('.submenu').hide();
            $(this).children('.submenu').slideDown();
	  } else {
          $('.submenu').slideUp();
	  }
	  //event.stopPropagation();
	});

  $( '.submenu_white.submenu > ul > li' ).click(function (event) {
    $('.submenu_white.submenu').removeClass('loading');
	    if (  $(this).children( "ul" ).is( ":hidden" ) ) {
		  	$(this).siblings('li').find('ul').hide();
           
            $('.submenu_white.submenu > ul > li').removeClass('active');
            $(this).addClass('active');
            $(this).children('ul').fadeIn();
	  } else {
      if (Modernizr.mq('(max-width: 991px)')) {
        $(this).children('ul').hide();
      }
	  }
	  event.stopPropagation();
	});

  $( '.btn_maccount' ).click(function (event) {
	  if (  $(this).next( ".submenu_maccount" ).is( ":hidden" ) ) {
		  	$('.submenu_maccount').slideUp();
            $(this).next('.submenu_maccount').slideDown();
	  } else {
          $('.submenu_maccount').slideUp();
	  }
	  //event.stopPropagation();
	});


  if (Modernizr.mq('(max-width: 991px)')) {
    $('.mainmenu ul li > .submenu_white.submenu > ul > li').removeClass('active');
  }
    
     $( ".submenu" )
      .mouseenter(function() {
        $('.submenu').clearQueue();
        event.stopPropagation();
      })
      .mouseleave(function() {
        $('.submenu').delay( 2000 ).hide('fade', 1000);
      });
    
      $('.submenu_white.submenu').removeClass('loading');
    
    //menu
});

//font size
$(document).ready(function() {
    //Font-size
    const switchFont = document.querySelectorAll('.text-size-btn');
    const currentSize = localStorage.getItem('fontSize');

    if (currentSize) {
        document.documentElement.setAttribute('data-size', currentSize);
    
        if (currentSize === 'small') {
            document.documentElement.setAttribute('data-size', 'font-s');
        } else if (currentSize === 'large') {
            document.documentElement.setAttribute('data-size', 'font-l');
        } else {
            document.documentElement.setAttribute('data-size', 'font-m');
        }
    }

    function toggleFont(e) {
        if (e.target.classList.contains('text-size-s')) {
            document.documentElement.setAttribute('data-size', 'font-s');
            localStorage.setItem('fontSize', 'small');
        } else if (e.target.classList.contains('text-size-l')) {
            document.documentElement.setAttribute('data-size', 'font-l');
            localStorage.setItem('fontSize', 'large');
        } else {
            document.documentElement.setAttribute('data-size', 'font-m');
            localStorage.setItem('fontSize', 'medium');
        }
    }
    switchFont.forEach(function(elem) {
        elem.addEventListener('click', toggleFont);
    });

});


//wow
$( document ).ready(function() {

    wow = new WOW(
        {
    animateClass: 'animated',
    offset: 100
        }
    );
        wow.init();
       
    });


// owl
$(document).ready(function() {
    $('.owl-bannerslide').owlCarousel({
        loop: true,
        rewind: true,
        margin: 0,
        autoplay: true,
        autoplayTimeout: 8000,
        autoplayHoverPause: false,
        smartSpeed: 2000,
        nav: false,
        dots: true,
        navText: ['&nbsp;', '&nbsp;'],
        responsive: {
            0: {
                items: 1
            },
            768: {
                items: 1
            },
            1000: {
                items: 1
            }
        }
    });
    $('.owl-news').owlCarousel({
        loop: false,
        rewind: true,
        margin: 40,
        autoplay: true,
        autoplayTimeout: 8000,
        autoplayHoverPause: false,
        smartSpeed: 2000,
        nav: false,
        dots: false,
        navText: ['&nbsp;', '&nbsp;'],
        responsive: {
            0: {
                items: 1
            },
            768: {
                items: 2,
                margin: 25,
            },
            1000: {
                items: 3
            }
        }
    });
    $('.owl-history').owlCarousel({
        loop: false,
        rewind: true,
        margin: 0,
        autoplay: true,
        autoplayTimeout: 8000,
        autoplayHoverPause: false,
        smartSpeed: 2000,
        nav: true,
        dots: false,
        navText: ['&nbsp;', '&nbsp;'],
        responsive: {
            0: {
                items: 1
            },
            768: {
                items: 3
            },
            1200: {
                items: 4
            }
        }
    });
    
});

//svg
$(document).ready(function(){
    $(function(){
        jQuery('img.svg').each(function(){
            var $img = jQuery(this);
            var imgID = $img.attr('id');
            var imgClass = $img.attr('class');
            var imgURL = $img.attr('src');

            jQuery.get(imgURL, function(data) {
                var $svg = jQuery(data).find('svg');

                if(typeof imgID !== 'undefined') {
                    $svg = $svg.attr('id', imgID);
                }
                if(typeof imgClass !== 'undefined') {
                    $svg = $svg.attr('class', imgClass+' replaced-svg');
                }

                $svg = $svg.removeAttr('xmlns:a');

                if(!$svg.attr('viewBox') && $svg.attr('height') && $svg.attr('width')) {
                    $svg.attr('viewBox', '0 0 ' + $svg.attr('height') + ' ' + $svg.attr('width'))
                }

                $img.replaceWith($svg);
                
                $( '.mapoceania .svg path' ).click(function (event) {
                    var pathnation = $(this).attr('id');
                });

            }, 'xml');

        });
    });
    
}); 

//language
$('.swlang_btn').click(function(){
    $(this).siblings('ul').slideToggle();    
});
$('.swlang ul li').click(function(){
    var imglang = $(this).children('img').clone();
    var textlang = $(this).text().substr(0, 2);
    $('.swlang_btn').empty().append(imglang).append(textlang);
    $(this).parent('ul').slideUp();    
    $(this).addClass('selected').siblings('li').removeClass('selected');
});









