
$(document).ready(function () {
    "use strict"; // Start of use strict

    // Offset for Main Navigation
    $('#mainNav').affix({
        offset: {
            top: 50
        }
    });

    $('.price strong').each(function(){
        var x = $(this).html();
        var y=x.charAt(0);

        var res = y.replace("$", "₹ 300");

        $(this).html(res);
        
       
    });
    var io=100;
    // $('.hotel-person .color-blue').each(function(){
    //     var x = $(this).html();
    //     var y=x.charAt(0);

    //     var res = y.replace("$", ""+"₹"+io+"");


    //     $(this).html(res);

    //     io+=io++;
        
       
    // });


    //back to top
    $('body').append('<div id="toTop" class="btn btn-top "><span class="glyphicon glyphicon-chevron-up"></span></div>');
    $(window).scroll(function () {
        if ($(this).scrollTop() !== 0) {
            $('#toTop').fadeIn();
        } else {
            $('#toTop').fadeOut();
        }
    });
    $('#toTop').on("click", function () {
        $("html, body").animate({scrollTop: 0}, 600);
        return false;
    });


    //load function
    $(window).on("load", function () {
        $('.slider').fractionSlider({
            'fullWidth': true,
            'controls': true,
            'pager': true,
            'responsive': true,
            'dimensions': "1000,400",
            'increase': false,
            'pauseOnHover': true
        });
    });

    

    //popular slide
    $("#popular-slide").owlCarousel({
        //  autoPlay: 5000,
        items: 4,
        itemsDesktop: [1199, 3],
        itemsDesktopSmall: [980, 3],
        itemsTablet: [768, 3],
        itemsTabletSmall: false,
        itemsMobile: [479, 1],
        lazyLoad: true,
        pagination: false,
        navigation: true,
        navigationText: [
            "<i class='fa fa-arrow-left'></i>",
            "<i class='fa fa-arrow-right'></i>"
        ]
    });

    //hotel details slide
    var sync1 = $("#sync1");
    var sync2 = $("#sync2");
    sync1.owlCarousel({
        singleItem: true,
        slideSpeed: 1000,
        navigation: false,
        pagination: false,
        afterAction: syncPosition,
        responsiveRefreshRate: 200
    });
    sync2.owlCarousel({
        items: 5,
        itemsDesktop: [1199, 10],
        itemsDesktopSmall: [979, 10],
        itemsTablet: [768, 8],
        itemsMobile: [479, 4],
        pagination: false,
        responsiveRefreshRate: 100,
        afterInit: function (el) {
            el.find(".owl-item").eq(0).addClass("synced");
        }
    });
    function syncPosition(el) {
        var current = this.currentItem;
        $("#sync2")
                .find(".owl-item")
                .removeClass("synced")
                .eq(current)
                .addClass("synced");
        if ($("#sync2").data("owlCarousel") !== undefined) {
            center(current);
        }
    }

    $("#sync2").on("click", ".owl-item", function (e) {
        e.preventDefault();
        var number = $(this).data("owlItem");
        sync1.trigger("owl.goTo", number);
    });
    function center(number) {
        var sync2visible = sync2.data("owlCarousel").owl.visibleItems;
        var num = number;
        var found = false;
        for (var i in sync2visible) {
            if (num === sync2visible[i]) {
                var found = true;
            }
        }

        if (found === false) {
            if (num > sync2visible[sync2visible.length - 1]) {
                sync2.trigger("owl.goTo", num - sync2visible.length + 2);
            } else {
                if (num - 1 === -1) {
                    num = 0;
                }
                sync2.trigger("owl.goTo", num);
            }
        } else if (num === sync2visible[sync2visible.length - 1]) {
            sync2.trigger("owl.goTo", sync2visible[1]);
        } else if (num === sync2visible[0]) {
            sync2.trigger("owl.goTo", num - 1);
        }

    }

    //blog slide
    $("#blog-slide").owlCarousel({
        autoPlay: 5000,
        items: 4,
        itemsDesktop: [1199, 3],
        itemsDesktopSmall: [980, 3],
        itemsTablet: [768, 2],
        itemsTabletSmall: false,
        itemsMobile: [479, 1],
        lazyLoad: true,
        pagination: false,
        navigation: false
    });

    //tour slide
    $("#tour-slide").owlCarousel({
        items:2,
        itemsDesktop: [1199, 2],
        itemsDesktopSmall: [980, 2],
        itemsTablet: [768, 2],
        //itemsTabletSmall: false,
        itemsMobile: [479, 1],
        pagination: true,
        // navigation: true, // Show next and prev buttons
        navigationText:["<",">"],
        // nav:true,
        //slideSpeed: 300,
        paginationSpeed: 400,
        //singleItem: true
    });

    // tooltip
    // $('[data-toggle="tooltip"]').tooltip();
    //counter
    // $('.count-number').counterUp({
        // delay: 10,
        // time: 5000
    // });
    //gallery
    $('.zoom-gallery').magnificPopup({
        delegate: 'a',
        type: 'image',
        closeOnContentClick: false,
        closeBtnInside: false,
        mainClass: 'mfp-with-zoom mfp-img-mobile',
        image: {
            verticalFit: true,
            titleSrc: function (item) {
                return item.el.attr('title') + ' &middot; <a class="image-source-link" href="' + item.el.attr('data-source') + '" target="_blank">image source</a>';
            }
        },
        gallery: {
            enabled: true
        },
        zoom: {
            enabled: true,
            duration: 300, // don't foget to change the duration also in CSS
            opener: function (element) {
                return element.find('img');
            }
        }

    });
    //spinner
    $(document).on("click", '.number-spinner a', function () {
        var btn = $(this),
                oldValue = btn.closest('.number-spinner').find('input').val().trim(),
                newVal = 0;
        if (btn.attr('data-dir') === 'up') {
            newVal = parseInt(oldValue,10) + 1;
        } else {
            if (oldValue > 1) {
                newVal = parseInt(oldValue,10) - 1;
            } else {
                newVal = 1;
            }
        }
        btn.closest('.number-spinner').find('input').val(newVal);
    });


    // jQuery for page scrolling feature - requires jQuery Easing plugin
    $('a.page-scroll').bind('click', function (event) {
        var $anchor = $(this);
        $('html, body').stop().animate({
            scrollTop: ($($anchor.attr('href')).offset().top - 50)
        }, 1250, 'easeInOutExpo');
        event.preventDefault();
    });

    // Highlight the top nav as scrolling occurs
    $('body').scrollspy({
        target: '.tour-nav',
        offset: 100
    });


    // Animate loader off screen
    $(".se-pre-con").fadeOut("slow");

    $('.locationAutoComplete').autocomplete({
        method : 'POST',
        source: site.base_url+"ajax/searchLocationOrHotel",
        //clearButton: true,
        select: function (event, ui) {
            // console.log(ui);
            var form = $(this).closest('form');
            form.find('input[name=hotel_id]').val(ui.item.detail.hotelId);
            form.find('input[name=city]').val(ui.item.detail.cityId);
            form.find('input[name=state]').val(ui.item.detail.stateId);
        },
        change: function( event, ui ) {
            var form = $(this).closest('form');
            if(ui.item !=null)
            {
                form.find('input[name=hotel_id]').val(ui.item.detail.hotelId);
                form.find('input[name=city]').val(ui.item.detail.cityId);
                form.find('input[name=state]').val(ui.item.detail.stateId);
            }
            else{
                form.find('input[name=hotel_id]').val(getCookie("mcs_hotel_id"));
                form.find('input[name=city]').val(getCookie("mcs_city"));
                form.find('input[name=state]').val(getCookie("mcs_state"));
            }
        }
        
    });

    var startDate = $(".daterange-startdate");
    var endDate = $(".daterange-enddate");
    if(startDate && startDate.length !=0)
    {
        if(startDate.val() == undefined || startDate.val() == "")
        {
            startDate.val(moment().format("YYYY-MM-DD"));
            endDate.val(moment().add('days', 1).format("YYYY-MM-DD"));
            $('.daterange').val(moment().format("ddd, DD MMM") + " - " + moment().add('days', 1).format("ddd, DD MMM"));
        }
    }
    $('.daterange').daterangepicker({
        "autoApply": true,
        "minDate":moment().format("ddd, DD MMM"),
        "locale": {
            "format": "ddd, DD MMM"
        },
        // "startDate": moment().format("ddd, DD MMM"),
        // "endDate": moment().add('days', 1).format("ddd, DD MMM")
    }, function(start, end, label) {
        //console.log("hello");
        var form = $(this.element).closest('form');
        startDate = form.find(".daterange-startdate");
        endDate = form.find(".daterange-enddate");
        if(startDate && startDate.length !=0)
        {
            startDate.val(start.format('YYYY-MM-DD'));
            endDate.val(end.format('YYYY-MM-DD'));
        }
    });

    $("#daterange-opener").click(function(){
        $("#collapse-search-form").collapse('show');
        $("#daterange-sm").click();
    });

    $('#searchString-opener').click(function(){
        $("#collapse-search-form").collapse('show');
        $("#searchString-sm").focus();
    });
    
    

    $("#collapse-daterange-box").on("shown.bs.collapse",function(e){
        console.log(e);
        $("#daterange-sm").click();
    });

    $(".showLongDesc").click(function(){
        $(this).slideDown('slow',function(){
            $(this).closest(".description").find("#long-desc").collapse('show');
            $(this).hide();
        });
        
    });
    $(".hideLongDesc").click(function(){
        var desc = $(this).closest(".description");

        desc.find("#long-desc").collapse('hide');
        desc.find(".showLongDesc").show();
    });

    $(".toggle-input").click(function(){
        var form = $(this).closest('form');
        form.find('button:not([type=button]),input[type=submit]').toggleClass('visibile-hidden');
        form.find('.form-control').toggleClass('non-editable',!form.hasClass('readonly')).prop('readonly',!form.hasClass('readonly')).prop('placeholder',form.hasClass('readonly')?"":"Not available");
        form.toggleClass('readonly');
    });
});

$( document ).ready ( function($) {

var hash= window.location.hash

if ( hash == '' || hash == '#' || hash == undefined ) return false;

        
      var target = $(hash);
    
      headerHeight = 120;
      
      target = target.length ? target : $('[name=' + this.hash.slice(1) +']');
      
      if (target.length) {
        $('html,body').stop().animate({
          scrollTop: target.offset().top - 125 //offsets for fixed header
        }, 'linear');
        
      }

} );


function getCookie(cname) {
  var name = cname + "=";
  var decodedCookie = decodeURIComponent(document.cookie);
  var ca = decodedCookie.split(';');
  for(var i = 0; i <ca.length; i++) {
    var c = ca[i];
    while (c.charAt(0) == ' ') {
      c = c.substring(1);
    }
    if (c.indexOf(name) == 0) {
      return c.substring(name.length, c.length);
    }
  }
  return "";
}

