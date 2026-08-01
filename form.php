<form class="basic-form3" method="post" action="inquiry.php">
<h6> Get In Touch</h6>
<input type="text" name="name" autocomplete="off" placeholder="Name" required="">
<input type="email" autocomplete="off" name="email" required="" placeholder="Email Address">
<input type="tel" minlength="10" maxlength="10" autocomplete="off" name="phone" placeholder="Mobile" required="" onkeydown="return ( event.ctrlKey || event.altKey  || (47<event.keyCode &amp;&amp; event.keyCode<58 &amp;&amp; event.shiftKey==false) || (95<event.keyCode &amp;&amp; event.keyCode<106) || (event.keyCode==8) || (event.keyCode==9) || (event.keyCode>34 &amp;&amp; event.keyCode<40)  || (event.keyCode==46))">
   

<textarea placeholder="Message" autocomplete="off" required="" name="message"></textarea>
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

 <button type="submit" class="btn"name="submit">Submit Now <i class="bx bx-right-arrow-alt"></i></button>
 

</form>