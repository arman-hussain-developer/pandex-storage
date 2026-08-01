
<?php require('db.php');?>
<?php




$query=$pdo->prepare("select * from seo  where cat='contact'");
$query->bindParam(':id',$id,PDO::PARAM_STR);
$query->execute();
$seo=$query->fetch();

$query=$pdo->prepare("select * from info  where id='1'");
$query->bindParam(':id',$id,PDO::PARAM_STR);
$query->execute();
$info=$query->fetch();

$query=$pdo->prepare("select * from contact  where id='1'");
$query->bindParam(':id',$id,PDO::PARAM_STR);
$query->execute();
$con=$query->fetch();
 
 $query=$pdo->prepare("select * from bread  where cat='contact'");
$query->bindParam(':id',$id,PDO::PARAM_STR);
$query->execute();
$bd1=$query->fetch();
?>



<!DOCTYPE html>
<html lang="en">
<head>
<meta name="keywords" content="">
<meta charset="utf-8">
<meta name="robots" content="index,follow" /> 
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php echo $seo['title'];?></title>
<meta name="description" content="<?php echo $seo['des'];?>">
<meta name="keywords" content="<?php echo $seo['word'];?>">
<?php require('links.php');?>
<link rel="stylesheet" href="css/javascript-plugins-bundle.css">
<style>
.pagehding-sec {
    background-image: url(admin/assets/images/pandex/<?php echo $bd1['image'];?>);


</style>
</head>
<body class="home-v1">
 <?php require('header.php');?>

<div class="pagehding-sec"> 
<div class="page-hd-overlay"></div>
<div class="container"> 
<div class="col-md-12">
<div class="page-heading">
<h1><?php echo $bd1['heading'];?></h1>
</div>
<div class="breadcrumb-list">
<ul>
<li><a href="index.php">Home</a></li> 
<li><a href=""><?php echo $bd1['heading'];?></a></li>
</ul>
</div>

</div>

</div>
</div>
 
 



<div class="contact-section">
 



<div class="contact-footer bg-light">
<div class="container p-0">
<div class="row">
<div class="col-lg-5 col-md-5">
<div class="content pt-100 pb-70 ">
<div class="info-content">
<h3 class="sub-title">Contact Info</h3>
<div class="content-list">
<i class="bx bx-map"></i>
<h6><span>Address</span><br> <?php echo $con['address'];?> </h6>
</div>

<div class="content-list">
<i class="bx bx-at"></i>
<h6><span>Email</span> <br>  <a href="mailto:<?php echo $con['email'];?>"><?php echo $con['email'];?></a></h6>
</div>

<div class="content-list">
<i class="bx bx-phone"></i>
<h6><span><?php echo $con['con1'];?></span> <br>  <a href="tel:<?php echo $con['phone'];?>"> <?php echo $con['phone'];?></a> | <a href="tel:<?php echo $con['phone1'];?>"> <?php echo $con['phone1'];?></a></h6>
</div>
 

<div class="content-list">
<i class="bx bx-phone"></i>
<h6><span><?php echo $con['con2'];?></span> <br>  <a href="tel:<?php echo $con['phone2'];?>"> <?php echo $con['phone2'];?></a> | <a href="tel:<?php echo $con['phone3'];?>"> <?php echo $con['phone3'];?></a></h6>
</div>
 
 

<div class="content-list">
<i class="bx bx-mobile"></i>
<h6><span>Phone No.:</span> <br>  <a href="tel:<?php echo $con['phone4'];?>"> <?php echo $con['phone4'];?></a> | <a href="tel:<?php echo $con['phone5'];?>"> <?php echo $con['phone5'];?></a></h6>
</div>


<div class="content-list">
<i class="bx bx-lock-open"></i>
<h6><span>CIN</span> <br>  	<?php echo $con['cin'];?></h6>
</div>

<div class="content-list">
<i class="bx bx-rupee"></i>
<h6><span>	GSTIN</span> <br>  	<?php echo $con['gst'];?></h6>
</div>

</div>
 
</div>
</div>
<div class="col-lg-7 col-md-7">
 <div class="main-form ptb-100">
     <h3 class="sub-title">Get In Touch</h3>
<form id="contactForm" action="inquiry.php" method="post" class="basic-form">

<div class="row">
<div class="col-md-6">
<div class="form-group">
<div class="input-icon"><i class="bx bx-user"></i></div>
<input type="text" name="name" class="form-control" id="name" required="" pattern="[a-zA-Z\s]+" autocomplete="off" oncopy="return false" onpaste="return false" onkeypress="return (event.charCode > 64 &amp;&amp; event.charCode < 91) || (event.charCode > 96 &amp;&amp; event.charCode < 123) || (event.charCode==32)" data-error="Please enter your name" placeholder="Name">

</div>
</div>
<div class="col-md-6">
<div class="form-group">
<div class="input-icon"><i class="bx bx-at"></i></div>
<input type="email" name="email" class="form-control" id="email" required=""   autocomplete="off" oncopy="return false" onpaste="return false"   data-error="Please enter your email" placeholder="Email">

</div>
</div>
</div>



<div class="row">
<div class="col-md-6">
<div class="form-group">
<div class="input-icon"><i class="bx bx-mobile"></i></div>
<input type="text" name="phone" class="form-control" id="phone" required="" autocomplete="off" oncopy="return false" onpaste="return false"  placeholder="phone">

</div>
</div>
<div class="col-md-6">
<div class="form-group">
<div class="input-icon"><i class="fas fa-cart-arrow-down"></i></div>
<input type="text" minlength="5" maxlength="200" name="message" class="form-control"  autocomplete="off" placeholder="message*" >
</div>
</div>
<div class="col-md-6">
<div class="form-group">
      <?php $captchaNum=rand(9999,1000); ?>
  <p style="background: yellow;
    padding: 10px;
    width: 110px;
    font-size: 17px;"><?= $captchaNum?></p>
<input type="hidden" class="form-control" name="captchanum" value="<?= $captchaNum?>" required="">
<input type="text" class="form-control" name="captcha" placeholder="Enter Captcha"  required="">

<!--<input type="text" name="message" class="form-control"  autocomplete="off" placeholder="message*" >-->
</div>
</div>
</div>

<div class="row">



 
 
<div class="col-lg-12">
<button type="submit" class="btn-primary disabled" style="pointer-events: all; cursor: pointer;"name="submit">Send Message</button>
<div id="msgSubmit" class="h5 text-center hidden"></div>
</div>
<div class="row">
</form>
</div>
 
</div>
</div>
</div>
</div>
</div>

 


<iframe src="<?php echo $info['map'];?>" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>

<?php require('footer.php');?>
</body>
</html>