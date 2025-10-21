$(document).ready(function () {
  //---------------------------------
  // SP時横スクロール UI
  //---------------------------------

  new ScrollHint('.scroll', {
    i18n: {
      scrollable: '横スクロールできます'
    }
  });


  //---------------------------------
  // Smooth Scrolling
  //---------------------------------

  // $('a[href^="#"]').click(function(){

  //   var the_id = $(this).attr("href");

  //   $('html, body').animate({
  //     scrollTop:$(the_id).offset().top-50
  //   }, 'slow');

  //   return false;
  // });

});


//--------------------------------------
//　header　演出
//--------------------------------------

$(function () {
  var pos = 0;
  var header = $('header');

  $(window).on('scroll', function () {
    if ($(this).scrollTop() < pos || $(this).scrollTop() < 400) {
      header.removeClass('hide');
    } else {
      header.addClass('hide');
    }
    pos = $(this).scrollTop();
  });
});


//--------------------------------------
//　アコーディオンメニュー
//--------------------------------------

(function ($) {
  $(function () {
    $('#nav-toggle').on('click', function () {
      $('header').toggleClass('open');
      $('#gloval-nav').slideToggle();
    });
  });
})(jQuery);


//--------------------------------------
//　アニメーション　ふわっと演出
//--------------------------------------
window.onload = function () {
  scroll_effect();

  $(window).scroll(function () {
    scroll_effect();
  });

  function scroll_effect() {
    $('.fadein').each(function () {
      var elemPos = $(this).offset().top;
      var scroll = $(window).scrollTop();
      var windowHeight = $(window).height();
      if (scroll > elemPos - windowHeight) {
        $(this).addClass('scrollin');
      }
    });
  }
};


//--------------------------------------
//　loop-slick トップhero
//--------------------------------------
$(function(){
  if(window.matchMedia("(max-width: 780px)").matches){
    $('#slider-hero-left').infiniteslide({
      'speed': 20,
      'direction': 'left',
      'pauseonhover': false,
      'responsive': false,
      'clone': 2
    });
  } else {
    $('#slider-hero-left').infiniteslide({
      'speed': 20,
      'direction': 'down',
      'pauseonhover': false,
      'responsive': false,
      'clone': 1
    })
  }
});

$(function(){
  if(window.matchMedia("(max-width: 780px)").matches){
    $('#slider-hero-right').infiniteslide({
      'speed': 30,
      'direction': 'left',
      'pauseonhover': false,
      'responsive': false,
      'clone': 2
    });
  } else {
    $('#slider-hero-right').infiniteslide({
      'speed': 30,
      'direction': 'down',
      'pauseonhover': false,
      'responsive': false,
      'clone': 1
    });
  }
});


//--------------------------------------
//　wp-slick
//--------------------------------------

$(document).ready(function () {
  $('#wp-slick').slick({
    arrows: true,
    autoplay: true,
    slidesToShow: 1,
    slidesToScroll: 1,
  });
});


//--------------------------------------
//　実績・事例詳細ページ slick
//--------------------------------------

$(document).ready(function () {
  var $slider  = $("#thumbnail-case-detail-sp");
  var $slide   = $slider.children();
  var slideLen = $slide.length;

  $("#slick-case-detail-sp").slick({
    fade: true,
    autoplay: false,
    arrows: false,
    asNavFor: "#thumbnail-case-detail-sp",
  });

  $("#thumbnail-case-detail-sp").slick({
    autoplay: true,
    arrows: false,
    pauseOnHover: false,
    slidesToShow: 4.5,
    asNavFor: "#slick-case-detail-sp",
    waitForAnimate: false,
    focusOnSelect: true,
  })
});


$(document).ready(function () {
  var $slider  = $("#thumbnail-case-detail");
  var $slide   = $slider.children();
  var slideLen = $slide.length;

  $("#slick-case-detail").slick({
    fade: true,
    autoplay: false,
    arrows: false,
    asNavFor: "#thumbnail-case-detail",
  });

  $("#thumbnail-case-detail").slick({
    autoplay: false,
    arrows: false,
    pauseOnHover: false,
    slidesToShow: 7,
    asNavFor: "#slick-case-detail",
    waitForAnimate: false,
    focusOnSelect: true,
  });
});



//--------------------------------------
//　faq　プルダウン
//--------------------------------------

$(document).ready(function () {
  $(".question").on("click", function () {
    $(this).toggleClass('open');
    $(this).next().slideToggle(400);
  });
});


//--------------------------------------
//　バナー　追従
//--------------------------------------

// $(function () {
//   var scrollStart = $('.show').offset().top;
//   var scrollEnd = $('.hide').offset().top;
//   var distance = 0;

//   $(document).scroll(function () {
//     distance = $(this).scrollTop();

//     if (scrollStart <= distance) {
//       $('.floating').addClass('fixed');
//     } else if (scrollStart >= distance) {
//       $('.floating').removeClass('fixed');
//     }

//     if (scrollEnd <= distance) {
//       $('.floating').fadeOut();
//     } else {
//       $('.floating').fadeIn();
//     }
//   });
// });


$(window).on('load', function () {
  //---------------------------------
  // AOS
  //---------------------------------
  AOS.init({
    offset: 120, //初期値
    delay: 0, //初期値
    anchor: 'top-bottom', //初期値
    duration: 1000, //初期値　400
    easing: 'ease', //初期値
    once: true, //初期値　false
  });
});



$(function () {
  $('.fadein-txt-w2').each(function () {
    $(this).addClass('active');
  });
  $('.fadein-line2').each(function () {
    $(this).addClass('active');
  });
  $('.fadein-up-zoom').each(function () {
    $(this).addClass('active');
  });

  $('.fadein-up-zoom02').each(function () {
    $(this).addClass('active');
  });
});

$(function () {
  $(window).scroll(function () {
    $('.fadein-up-zoom,.fadein-up-zoom02,.fadein-zoom,.fadein-txt-w,.fadein-line').each(function () {
      var position = $(this).offset().top;
      var scroll = $(window).scrollTop();
      var windowHeight = $(window).height();
      if (scroll > position - windowHeight + 50) {
        $(this).addClass('active');
      }
    });
  });
});




function BgFadeAnime() {


  $('.bgRLextendTrigger').each(function () {
    var elemPos = $(this).offset().top - 50;
    var scroll = $(window).scrollTop();
    var windowHeight = $(window).height();
    if (scroll >= elemPos - windowHeight) {
      $(this).addClass('bgRLextend');
    } else {
      $(this).removeClass('bgRLextend');
    }
  });

  $('.bgappearTrigger').each(function () {
    var elemPos = $(this).offset().top - 50;
    var scroll = $(window).scrollTop();
    var windowHeight = $(window).height();
    if (scroll >= elemPos - windowHeight) {
      $(this).addClass('bgappear');
    } else {
      $(this).removeClass('bgappear');
    }
  });
}


$(window).scroll(function () {
  BgFadeAnime();
});


$(window).on('load', function () {
  BgFadeAnime();
});


//--------------------------------------
//　実績・事例一覧 タブ
//--------------------------------------
var $nav = $("#navigation"),
    $slideLine = $("#slide-line"),
    $currentItem = $(".current-item");

$(function () {
  if ($currentItem[0]) {
    $slideLine.css({
      "width": $currentItem.width(),
      "left": $currentItem.position().left
    });
  }

  $($nav).find("li").hover(
    function () {
      $slideLine.css({
        "width": $(this).width(),
        "left": $(this).position().left
      });
    },

    function () {
      if ($currentItem[0]) {
        $slideLine.css({
          "width": $currentItem.width(),
          "left": $currentItem.position().left
        });
      } else {
        $slideLine.width(0);
      }
    }
  );
});


//--------------------------------------
//　contact　追従
//--------------------------------------

// $(document).ready(function() {
//   var $sticky = $('.sticky');
//   var $toContact = $('.stop');
//   var stickyOffset = $sticky.offset().top;
//   var toContactOffset = $toContact.offset().top;
//   var stopPoint = toContactOffset - 600; // to-contact要素の100px手前の位置

//   $(window).scroll(function() {
//     var scrollTop = $(window).scrollTop();

//     if (scrollTop > stickyOffset && scrollTop < stopPoint) {
//       $sticky.addClass('sticky-follow');
//       $sticky.removeClass('sticky-stop');
//       $sticky.css('top', '0');
//     } else if (scrollTop >= stopPoint) {
//       $sticky.removeClass('sticky-follow');
//       $sticky.addClass('sticky-stop');
//       $sticky.css('top', (stopPoint - stickyOffset) + 'px');
//     } else {
//       $sticky.removeClass('sticky-follow sticky-stop');
//       $sticky.css('position', '');
//       $sticky.css('top', '');
//     }
//   });
// });

