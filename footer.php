
<footer class="footer widget-footer">
<div class="ttm-bg">
<div class="ttm-bg-layer"></div>

<div class="container">
<div class="row">
<div class="col-xs-12 col-sm-12 col-md-4 widget-area">  
<div class="widget widget-out-link">
<i class="fas fa-phone"></i>
<h3 class="widget-title">Have a question?</h3>
<p><a href="tel:+91-<?php echo $con['phone'];?>">+91-<?php echo $con['phone'];?></a><br> <a href="tel:+91-<?php echo $con['phone1'];?>">+91-<?php echo $con['phone1'];?></a></p>

</div>
</div>

<div class="col-xs-12 col-sm-12 col-md-4 widget-area">  
<div class="widget widget-out-link clearfix">
<i class="fas fa-envelope"></i>
<h3 class="widget-title">Drop us an email</h3>
<p><a href="mailto:<?php echo $con['email'];?>"><?php echo $con['email'];?></a></p> 
</div>
</div> 
                    
<div class="col-xs-12 col-sm-12 col-md-4 widget-area">
<div class="widget widget-out-link">
<i class="bx bx-current-location"></i>
<h3 class="widget-title">Address</h3>
<p><?php echo $con['address'];?> </p>

</div>
</div>
</div><!-- row end -->
  
</div>
</div>
		
		
		
		
<div class="second-footer">
<div class="container-fluid">
<div class="row">
<div class="col-xs-12 col-lg-4 col-md-12 widget-area">
<div class="widget style2 widget-out-link ">

<div class="footer-logo">
<img class="img-center" src="admin/assets/images/pandex/<?php echo $info['image'];?>" alt="">
</div>

<p>
 <?php echo $info['about'];?></p>

 
</div>
</div>

<div class="col-xs-12 col-lg-4 col-md-6 widget-area">

<div class="widget style2 widget-out-link clearfix">
<h3 class="widget-title">Our Products</h3>
<ul id="menu-footer-services">
    
 		<?php
$query=$pdo->prepare("select * from ft_menu");
$query->execute();
$i=0;
while($row1=$query->fetch())
{
	$i++;
?>
   
<li><a href="<?php echo $row1['link'];?>"><?php echo $row1['tt'];?></a></li>
 	 <?php } ?>

 
                            </ul>
                        </div>
                  
				  
                    </div>

					
<div class="col-xs-12 col-lg-4 col-md-6 widget-area">
                        <div class="widget style2 widget-out-link clearfix">
                           <h3 class="widget-title">Enquiry Now</h3>
                        
<div class="footer-contact-form">
<form class="basic-form2" method="post" action="inquiry.php">
<input type="text" name="name" autocomplete="off" placeholder="Name" required="">
<input type="email" autocomplete="off" name="email" required="" placeholder="Email Address">
<input type="tel" minlength="10" maxlength="10" autocomplete="off" name="phone" placeholder="Mobile" required="" onkeydown="return ( event.ctrlKey || event.altKey  || (47<event.keyCode &amp;&amp; event.keyCode<58 &amp;&amp; event.shiftKey==false) || (95<event.keyCode &amp;&amp; event.keyCode<106) || (event.keyCode==8) || (event.keyCode==9) || (event.keyCode>34 &amp;&amp; event.keyCode<40)  || (event.keyCode==46))">

<textarea minlength="5" maxlength="200" placeholder="Message" autocomplete="off" required="" name="message"></textarea>

<div class="">
      <?php $captchaNum=rand(9999,1000); ?>
  <p style="background: yellow;
    padding: 10px;
    width: 110px;
    font-size: 17px;"><?= $captchaNum?></p>
<input type="hidden" class="form-control" name="captchanum" value="<?= $captchaNum?>" required="">
<input type="text" class="form-control" name="captcha" placeholder="Enter Captcha"  required="">

<!--<input type="text" name="message" class="form-control"  autocomplete="off" placeholder="message*" >-->
</div>


 <button type="submit" class="btn"name="submit" > Submit Now </button>
 

</form>
</div>

				 </div>
                    </div>
                </div>
            </div>
        </div>
       

<div class="bottom-footer">
<div class="container"> 
                 
<span><?php echo $info['copy'];?></span></div>
</div>
</div>
    
    </footer>






<div id="catalog">
  <img src="img/catalog-link.png" alt="catalog" class="img-responsive ctt1">
  <div id="catalog_inner">
   <a href="admin/assets/images/pandex/<?php echo $info['image3'];?>" target="_blank"><img src="img/catalog.jpg" class="img-responsive"></a>
  </div>
</div>



<div id="catalog1">
  <img src="img/catalog-link1.png" alt="catalog" class="img-responsive ctt">
  <div id="catalog_inner1">
   <a href="admin/assets/images/pandex/<?php echo $info['image2'];?>" target="_blank"><img src="img/pdf.png" class="img-responsive"></a>
  </div>
</div>

<a class="whatapp_btn" href="<?php echo $info['wt'];?>"><i class="bx bxl-whatsapp"></i></a>
<a class="enquiry" data-toggle="modal" data-target="#myModal" title="Send Enquiry">
  <i class="bx bx-envelope"></i>
  <strong>Get A Quote</strong>
</a>
 
<script src="js/mix.js"></script>
 
 
 
 
<!-- Modal -->
<div class="modal fade pandex" id="productID" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" data-backdrop="false" aria-hidden="false" data-keyboard="false">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Get A Quote</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
    
    
    <div class="row">
          <div class="col-lg-6 col-md-6">
            <div class="product_popup">
              <div class="product_popup_image">
                  <img class="productImage" src="" alt="" />
              </div>
         
         
            </div>
          </div>

<div class="col-lg-6 col-md-6">
            
 <form class="basic-form1" method="post" action="inquiry.php">
<input type="text" class="form-control" pattern="[a-zA-Z\s]+" autocomplete="off" oncopy="return false" onpaste="return false" onkeypress="return (event.charCode > 64 &amp;&amp; event.charCode < 91) || (event.charCode > 96 &amp;&amp; event.charCode < 123) || (event.charCode==32)"  placeholder="Enter your name" name="name" required>

<input type="email" autocomplete="off" name="email" required="" placeholder="Your Email ID*">
<input type="tel" minlength="10" maxlength="10" autocomplete="off" name="phone" placeholder="Your Phone No*" required="" onkeydown="return ( event.ctrlKey || event.altKey  || (47<event.keyCode &amp;&amp; event.keyCode<58 &amp;&amp; event.shiftKey==false) || (95<event.keyCode &amp;&amp; event.keyCode<106) || (event.keyCode==8) || (event.keyCode==9) || (event.keyCode>34 &amp;&amp; event.keyCode<40)  || (event.keyCode==46))">
                           






<textarea placeholder="Message" autocomplete="off" required="" name="message*"></textarea>

 <button type="submit" class="btn"name="submit"> Submit Now </button>
 

</form>           
             
               
                       
                       
</div>
</div>
    
    
    
      </div>
   

    </div>
  </div>
</div>









<!-- Modal -->
<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" data-backdrop="false" aria-hidden="false" data-keyboard="false">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
       
       
    
      <div class="modal-body">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
     
       
      <div class="modal_enquiry_form">
           
 
<div class="modal-right">
<h1>If you have a Urgent Requirement Please Fill the Form</h1>
<form method="post" action="inquiry.php" class="pop-form basic-form">

<div class="input_box">
<label>Name</label>
<input type="text" class="form-control" pattern="[a-zA-Z\s]+" autocomplete="off" oncopy="return false" onpaste="return false" onkeypress="return (event.charCode > 64 &amp;&amp; event.charCode < 91) || (event.charCode > 96 &amp;&amp; event.charCode < 123) || (event.charCode==32)"  placeholder="Enter your name" name="name" required>
</div>


<div class="input_box">
<label>Email</label>
<input type="text"  class="form-control"  placeholder="Your Email ID" pattern="[a-zA-Z\s]+" autocomplete="off" oncopy="return false" onpaste="return false"  name="email" required>
</div>

<div class="input_box">
<label>Mobile No </label>
<input type="text" autocomplete="off" oncopy="return false" onpaste="return false" class="form-control"  placeholder="Mobile Number" name="phone" required>
</div>
        

        
 
        
                   
<div class="input_box">
<label>Query</label>
<textarea  class="form-control"  placeholder="Message" autocomplete="off" required="" name="message"></textarea>
</div>
<div class="col-md-2"> 
  <?php $captchaNum=rand(9999,1000); ?>
  <p style="background: yellow;
    padding: 10px;
    width: 110px;
    font-size: 17px;"><?= $captchaNum?></p>
<input type="hidden" class="form-control" name="captchanum" value="<?= $captchaNum?>" required="">
</div>
<div class="col-md-10">
<input type="text" class="form-control" name="captcha" placeholder="Enter Captcha"  required="">
</div>
 
 
<div class=" qenqiry">
<button class="btn rounded" type="submit"name="submit" >Submit</button>
</div>
</form>

 
                
               
                
                
</div>
<div class="modal-left">
<h1 class="hdd"><?php echo $abt['heading'];?></h1>
 <?php
$query=$pdo->prepare("select * from why where cat='about-page'");
$query->execute();
$i=0;
while($why=$query->fetch())
{
	$i++;
?>   
 
<!--featured-box-->
<div class="left-icon">
<i class="<?php echo $why['class'];?>"></i>
<h5><?php echo $why['heading'];?></h5>
</div><!-- featured-box end-->
 
<?php } ?>
 
 
 


 

<p class="calls">Call us For Details <span><a href="tel:+91<?php echo $con['phone'];?>">+91<?php echo $con['phone'];?></a></span></p>
<p class="emails"><a href="mailto:<?php echo $con['email'];?>"><?php echo $con['email'];?></a> </p>

 
</div>



</div>
     
            
      </div>
     
    </div>
  </div>
</div>











