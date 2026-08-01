jQuery(function($) {
    $('.mean-menu').meanmenu({
        meanScreenWidth: '1199',
    });
    $(window).on('scroll', function() {
        $(window).scrollTop() >= 200 ? $('.main-navbar-area').addClass('stickyadd') : $('.main-navbar-area').removeClass('stickyadd');
    });
   
	 
 
 
	
	
	
	}(jQuery));
	
	
	
	 $(".category-list").owlCarousel({
            autoplay: true,
            pagination: false,
            nav: false,
            dots: true,
            items: 4,
            navText: ["<i class='fa fa-angle-left'></i>", "<i class='fa fa-angle-right'></i>"],
            responsive: {
                0: {
                    items: 2
                },
                600: {
                    items: 3
                },
                768: {
                    items: 3
                },
                992: {
                    items: 4
                },
                1000: {
                    items: 4
                }
            }
        });
        
        
        
        $(".category-list1").owlCarousel({
            autoplay: true,
            pagination: false,
            nav: false,
            dots: true,
            items: 4,
            navText: ["<i class='fa fa-angle-left'></i>", "<i class='fa fa-angle-right'></i>"],
            responsive: {
                0: {
                    items: 2
                },
                600: {
                    items: 3
                },
                768: {
                    items: 3
                },
                992: {
                    items: 4
                },
                1000: {
                    items: 4
                }
            }
        });
        
        
        
        
        
        
        
   
  $(".webpulse-main-wrapper").on("click", ".popupEnqBtn", function () {
    $('.productImage').attr({'src': $(this).attr('data-imageSrc'), 'alt': $(this).attr('data-productName')});
    $('#proId').val($(this).attr('data-prodId'));
    $('#enqType').val($(this).attr('data-type'));
    $('.productPopContent').html($(this).attr('data-details'));
    $('.productPopName').html($(this).attr('data-productName'));
  });
  
  
  
  
       $(document).ready(function() {
  $(".basic-form").validate();
});


$(document).ready(function() {
  $(".basic-form1").validate();
});


$(document).ready(function() {
  $(".basic-form2").validate();
});


$(document).ready(function() {
  $(".basic-form3").validate();
});

$(document).ready(function() {
  $(".basic-form4").validate();
});

$(document).ready(function() {
  $(".basic-form5").validate();
});
