


<!-- Product Popup -->
<div class="modal fade" id="selected_ID" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h4 class="modal-title">Get A Quote for Selected Products</h4>
      </div>
      <div class="modal-body">
       
        
        
        <div class="row">
          <form action="inquiry.php" role="form" name="contact-form" class="basic-form4" method="post" id="product_pop_form_1">
            <div class="row">
            <div class="col-lg-6 col-md-6 bgg">
              <div class="selected_products">
                <h4>Get A Quote for Selected Products</h4>
                <div class="tips">Tips on getting accurate quotes. Please include product name, order quantity, usage, special requests if any in your inquiry.</div>
                <div class="row">
                  <div class="selectedProductsdiv">
                      
                      
                      
                  </div>
                </div>
              </div>
            </div>
            <div class="col-lg-6 col-md-6">
           <input type="text" name="name" autocomplete="off" placeholder="Name" required="">
<input type="tel" minlength="10" maxlength="10" autocomplete="off" name="phone" placeholder="Mobile" required="" onkeydown="return ( event.ctrlKey || event.altKey  || (47<event.keyCode &amp;&amp; event.keyCode<58 &amp;&amp; event.shiftKey==false) || (95<event.keyCode &amp;&amp; event.keyCode<106) || (event.keyCode==8) || (event.keyCode==9) || (event.keyCode>34 &amp;&amp; event.keyCode<40)  || (event.keyCode==46))">
                           
<input type="email" autocomplete="off" name="email" required="" placeholder="Email Address">

<input type="text" name="qtn" autocomplete="off" placeholder="Quantity*" required="">
<textarea placeholder="Message" autocomplete="off" required="" name="message"></textarea>

 <button type="submit" class="btn"name="submit"> Submit Now </button>
 <br><br>
            </div>
                </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>






<script>
         
     var page = 1;
  var triggeredPaging = 0;
  $(window).scroll(function () {
    var scrollTop = $(window).scrollTop();
    var scrollBottom = (scrollTop + $(window).height());
    var containerTop = $('#prodListingContainer').offset().top;
    var containerHeight = $('#prodListingContainer').height();
    var containerBottom = Math.floor(containerTop + containerHeight);
    var scrollBuffer = 0;
    if ((containerBottom - scrollBuffer) <= scrollBottom) {
      page = $('.listpager').length;
      var queryString = '?stOffSet=' + page;
          queryString += "&category_id=1879";
          var actual_count = 3;
      if (!triggeredPaging && page < actual_count) {
        triggeredPaging = 1;
        $.ajax({
          type: "POST",
          
          error: function (res) {
            triggeredPaging = 0;
          },
          beforeSend: function (jqXHR, settings) {
          },
          success: function (res) {
            $('#loadingdiv').css({"display":"block", "text-align":"center"});
            setTimeout(function () {
              $('#loadingdiv').hide();
              $("#prodListingContainer").append(res);
              triggeredPaging = 0;
            }, 1000);
          }
        });
      }
    }
  });    
        
        
        
        
        

  //select product for enquiry
  $("#prodListingContainer").on("click", ".check_product", function () {
    $('#dynamicProductIds').append('<div class="col-lg-2 col-md-2 col-sm-2 col-xs-3"><div class="image"><a class="select_close removeItem" href="javascript:void()" data-proId="' + $(this).attr('data-productId') + '"><i class="fa fa-times"></i></a><img src="' + $(this).attr('data-img') + '" alt="' + $(this).attr('data-proname') + '"></div><input type="hidden" name="multiproducts[]" value="' + $(this).attr('data-productId') + '"></div>');
    $(this).hide();
    $('#product_header').show();

  });
  //Remove selected Product for enquiry
  $("#dynamicProductIds").on("click", ".removeItem", function () {
    var pId = $(this).attr('data-proId');
    $('a[data-productId="' + pId + '"]').show();
    $(this).parent().parent().remove();
    setTimeout(function () {
      var len = $(".removeItem").length;
      if (len <= 0)
        $('#product_header').hide();
    }, 100);
  });
  //Clink on Send button to open Modal
  $('.send_btn').click(function (e) {
    var str = $("#dynamicProductIds").html();
    var res = str.replace(/\<div class="col-lg-2 col-md-2 col-sm-2 col-xs-3">/g, '<div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">');
    $('.selectedProductsdiv').html(res);
  });
        
        
        

 function stickyDiv() {
    if ($('#product_header').length) {
      var strickyScrollPos = 970;
      if ($(window).scrollTop() > strickyScrollPos) {
        $('#product_header').addClass('stricky');
      } else if ($(this).scrollTop() <= strickyScrollPos) {
        $('#product_header').removeClass('stricky');
      }
    }
    ;
  }
  /*mobile*/
  if (document.documentElement.clientWidth < 650) {
    function stickyDiv() {
      if ($('#product_header').length) {
        var strickyScrollPos = 1400;
        if ($(window).scrollTop() > strickyScrollPos) {
          $('#product_header').addClass('stricky');
        } else if ($(this).scrollTop() <= strickyScrollPos) {
          $('#product_header').removeClass('stricky');
        }
      }
      ;
    }
  }
  /*mobile*/

  jQuery(window).on('scroll', function () {
    (function ($) {
      stickyDiv();
    })(jQuery);
  });
  
  
        
        
        
        
        
        
        
        
        
</script>




 <script type="text/javascript">
  
 

  $(".webpulse-main-wrapper").on("click", ".popupEnqBtn", function () {
    $('.productImage').attr({'src': $(this).attr('data-imageSrc'), 'alt': $(this).attr('data-productName')});
    $('#proId').val($(this).attr('data-prodId'));
    $('#enqType').val($(this).attr('data-type'));
    $('.productPopContent').html($(this).attr('data-details'));
    $('.productPopName').html($(this).attr('data-productName'));
  });
  


 
</script>






