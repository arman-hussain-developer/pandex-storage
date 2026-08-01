<?php require('db.php');

$query=$pdo->prepare("select * from info  where id='1'");
$query->bindParam(':id',$id,PDO::PARAM_STR);
$query->execute();
$info=$query->fetch();

$query=$pdo->prepare("select * from contact  where id='1'");
$query->bindParam(':id',$id,PDO::PARAM_STR);
$query->execute();
$con=$query->fetch();
 
$query=$pdo->prepare("select * from about_section  where cat='home'");
$query->bindParam(':id',$id,PDO::PARAM_STR);
$query->execute();
$abt=$query->fetch();

$query=$pdo->prepare("select * from seo  where cat='home'");
$query->bindParam(':id',$id,PDO::PARAM_STR);
$query->execute();
$seo=$query->fetch();


 
$query=$pdo->prepare("select * from about_section  where cat='about'");
$query->bindParam(':id',$id,PDO::PARAM_STR);
$query->execute();
$abt1=$query->fetch();
 
$query=$pdo->prepare("select * from why  where cat='team'");
$query->bindParam(':id',$id,PDO::PARAM_STR);
$query->execute();
$why1=$query->fetch();

$query=$pdo->prepare("select * from why  where cat='des'");
$query->bindParam(':id',$id,PDO::PARAM_STR);
$query->execute();
$why2=$query->fetch();




$query=$pdo->prepare("select * from product where cat='Fifo Racks'");
$query->bindParam(':id',$id,PDO::PARAM_STR);
$query->execute();
$best=$query->fetch();

$query=$pdo->prepare("select * from product where cat='Cantilever Racks'");
$query->bindParam(':id',$id,PDO::PARAM_STR);
$query->execute();
$best1=$query->fetch();

$query=$pdo->prepare("select * from product where cat='Display Racks'");
$query->bindParam(':id',$id,PDO::PARAM_STR);
$query->execute();
$best2=$query->fetch();


$query=$pdo->prepare("select * from product where cat='Drive In Rack'");
$query->bindParam(':id',$id,PDO::PARAM_STR);
$query->execute();
$best3=$query->fetch();



$query=$pdo->prepare("select * from product where cat='Plastic Bins'");
$query->bindParam(':id',$id,PDO::PARAM_STR);
$query->execute();
$best4=$query->fetch();

$query=$pdo->prepare("select * from product where cat='Bins Fifo Rack'");
$query->bindParam(':id',$id,PDO::PARAM_STR);
$query->execute();
$best5=$query->fetch();

$query=$pdo->prepare("select * from product where cat='Cable Tray'");
$query->bindParam(':id',$id,PDO::PARAM_STR);
$query->execute();
$best6=$query->fetch();

$query=$pdo->prepare("select * from product where cat='Mobile Compactor'");
$query->bindParam(':id',$id,PDO::PARAM_STR);
$query->execute();
$best7=$query->fetch();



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
<style>
    .ttm-wrapper-bg {
    background-image: url(admin/assets/images/pandex/<?php echo $why2['image'];?>) !important;
}
</style>
</head>
<body class="home-v1">
 <?php require('header.php');?>

  
 <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">
  
  <div class="carousel-inner">
      
	<?php
$query=$pdo->prepare("select * from revolution_slider where id='1'");
$query->execute();
$i=0;
while($slide=$query->fetch())
{
	$i++;
?>

    <div class="carousel-item active">
 <img class="d-block w-100" src="admin/assets/images/pandex/<?php echo $slide['image'];?>" alt="<?php echo $slide['heading'];?>">
    </div>
    <?php } ?>
    
    
			<?php
$query1=$pdo->prepare("select * from revolution_slider where id!='1'");
$query1->execute();
$i=0;
while($slide1=$query1->fetch())
{
	$i++;
?>
    <div class="carousel-item">
      <img class="d-block w-100" src="admin/assets/images/pandex/<?php echo $slide1['image'];?>" alt="<?php echo $slide1['heading'];?>">
    </div>
    <?php } ?>
   
  </div>
 <a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="sr-only">Previous</span>
  </a>
  <a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="sr-only">Next</span>
  </a>
</div>
 
 
 
 
 
 
 
 <section class="category-area">

<div class="category-bg">
 <div class="container">

<h2>Our Clients</h2>
<div class="category-list ">



<?php
$query=$pdo->prepare("select * from client  where cat='home'");
$query->execute();
$i=0;
while($logo=$query->fetch())
{
	$i++;
?>
<div class="single-patner1">
<img src="admin/assets/images/pandex/client/<?php echo $logo['image'];?>" class="img-responsive center">
</div>



<?php } ?>
 

</div>
</div>
</div>
</section>
			
	

<section class="welcome-section ab p1">
<div class="container-fluid">
<div class="row">
<div class="col-md-5 col-xl-5 col-lg-5">
<!-- about-img -->
<div class="about-img about-2 mb-10">
<img class="img-fluid" src="admin/assets/images/pandex/<?php echo $abt['image'];?>" alt="about-img">
                            <!-- image-overlay-content -->
<div class="image-overlay-content">
<div class="circle-shape">
<span class="fas fa-globe"></span>
<p> <?php echo $abt['punch'];?></p>
</div>
</div><!-- image-overlay-content end -->
</div><!-- about-img end -->
</div>



<div class="col-md-7 col-xl-7 col-lg-7">
<div class="about-info  pr-10 res-1199-plr-0">
                            <!-- section title -->
<div class="section-title clearfix">
<h2 class="title"><?php echo $abt['heading'];?></h2>

<div class="heading-seperator"><span></span></div>
 
 </div><!-- section title end -->
                            <!-- row-->
                
     <?php echo $abt['content'];?>                     
 
                                    <div class="featured-box style10 left-icon">
                                        <div class="featured-icon icon-shape-square ttm-bgcolor-skincolor"> 
                                            <i class="fas fa-headphones"></i>
                                        </div>
                                        <div class="featured-content ttm-bgcolor-darkgrey">
                                            <div class="featured-desc">
                                                <p>Let's Call Us to get a Free Estimate</p>
                                                <h3><a href="tel:+91<?php echo $con['phone'];?>">+91<?php echo $con['phone'];?></a></h3>
                                          
                                        
                                    </div>
                                </div>
                            </div><!-- row end-->
                        </div>
                    </div>
                </div><!-- row end -->
            </div>
        </section>	
 
 
 
 
 
 
 
 
 
<section class="about-section">
<div class="container">
<!-- row -->
<div class="row">
<div class="col-xl-7 col-lg-7   col-md-12">
<!-- about-content -->
<div class="about-content">
<div class="ttm-bg-layer"></div>
<div class="layer-content">
<!-- section title -->
<div class="section-title">
<h5>Why Choose Us</h5>
<h2 class="title"> <?php echo $why2['heading'];?></h2>
<div class="heading-seperator"><span></span></div>
<p> <?php echo $why2['para'];?>  </p>
</div><!-- section title end -->
<div class="separator mb-20">
<div class="sep-line"></div>
</div>

<!-- row-->
<div class="row">
    
    
 <?php
$query=$pdo->prepare("select * from why where cat='about-page'");
$query->execute();
$i=0;
while($why=$query->fetch())
{
	$i++;
?>   
<div class="col-md-6">
<!--featured-box-->
<div class="featured-box left-icon">
<div class="featured-icon">   <i class="<?php echo $why['class'];?>"></i></div>
<div class="featured-content">
<div class="featured-title">
<h5><?php echo $why['heading'];?></h5>
</div>
<div class="featured-desc">
<p><?php echo $why['para'];?></p>
</div>
</div>
</div><!-- featured-box end-->
</div>
<?php } ?>
 
                         
						 </div><!-- row end-->
 
 


 </div>
</div><!-- about-content end-->
</div>

<div class="col-lg-5  col-md-12  mtb_40 res-991-mtb-0">
                        <!-- col-bg-img-one -->
<div class="bg-img-one">
<div class="ttm-wrapper-bg"></div>
                            <div class="layer-content">
                                <!-- image-overlay-content -->
                                <div class="image-overlay-content">
                                    <div class="rectangle-shape ttm-bottom-view-overlay ttm-bgcolor-skincolor">
                                        <span><?php echo $why1['heading'];?></span>
                                        <p>  <?php echo $why1['para'];?></p>
                                    </div>
                                </div><!-- image-overlay-content end -->
                            </div>
                        </div><!-- col-bg-img-one end-->
                        <img src="admin/assets/images/pandex/<?php echo $why2['image'];?>" class="ttm-equal-height-image" alt="bg-image">
                    </div>
                </div><!-- row end -->
            </div>
        </section>

 
 
 
 
 
 
 <div class="service-sec ab pt-100 pb-70">
<div class="service-sec-overlay"></div>
<div class="container-fluid">
<div class="section-title clearfix">
<h2 class="title"> Featured  <strong>Products</strong></h2>

<div class="heading-seperator"><span></span></div>
 
 
</div>
 
<div class="row">


 <?php
$query=$pdo->prepare("select * from feature");
$query->execute();
$i=0;
while($feat=$query->fetch())
{
	$i++;
?>
<div class="col-md-6 col-sm-6 col-xl-3 inner">
<div class="single-service-inner">
<div class="service-thumb">
<img src="admin/assets/images/pandex/<?php echo $feat['image'];?>" alt="">
<div class="service-thumb-shape"></div>
<div class="service-thumb-shape-left"></div>
<div class="readmore-button">
<a href="<?php echo $feat['url'];?>">Read More</a>
</div>
</div>
<div class="service-title-inner">
<div class="service-title">
<h2><a href="<?php echo $feat['url'];?>"><?php echo $feat['heading'];?></a></h2>
 </div>
 
</div>
</div>
</div>


 


<?php } ?> 

 


</div>
</div>
</div>








 
<section class="special">
<div class="container">
<div class="section-title clearfix">
<h2 class="title">Bestseller  <strong>Products</strong></h2>

<div class="heading-seperator"><span></span></div>
 
 
</div>
 
  
				 

<div class="row">

<div class="col-md-12 col-lg-8">
 
<!------------------>
<div class="card m20">
<div class="card-image">
<div class="webpulse-main-wrapper">
<a href="#"  class="popupEnqBtn" data-toggle="modal" data-target="#productID" data-prodId="<?php echo $best['id'];?>" data-imageSrc="admin/assets/images/product/<?php echo $best['image'];?>"><span class="bk">Enquiry <br>Now</span> </a>
</div>
<a href="<?php echo $best['url'];?>"><img class="img-fluid" src="admin/assets/images/product/<?php echo $best['image'];?>" alt=""></a>
</div>
<div class="card-body ">
<h3><a href="<?php echo $best['url'];?>"><?php echo $best['heading'];?></a></h3>


</div>


</div>
<!--------------->
			<br>						 
					 
<div class="row">

<div class="col-md-6">
<div class="card  m20">
<div class="card-image">
<div class="webpulse-main-wrapper">
<a href="#"  class="popupEnqBtn" data-toggle="modal" data-target="#productID" data-prodId="<?php echo $best1['id'];?>" data-imageSrc="admin/assets/images/product/<?php echo $best1['image'];?>"><span class="bk">Enquiry <br>Now</span> </a>
</div>
<a href="<?php echo $best1['url'];?>"><img class="img-fluid" src="admin/assets/images/product/<?php echo $best1['image'];?>" alt=""></a>
</div>
<div class="card-body ">
<h3><a href="<?php echo $best1['url'];?>"><?php echo $best1['heading'];?></a></h3>

</div>
</div>
</div>									 
<!--------------->
								
<div class="col-md-6">
<div class="card  m20">
<div class="card-image">
<div class="webpulse-main-wrapper">
<a href="#"  class="popupEnqBtn" data-toggle="modal" data-target="#productID" data-prodId="<?php echo $best2['id'];?>" data-imageSrc="admin/assets/images/product/<?php echo $best2['image'];?>"><span class="bk">Enquiry <br>Now</span> </a>
</div>
<a href="<?php echo $best2['url'];?>"><img class="img-fluid" src="admin/assets/images/product/<?php echo $best2['image'];?>" alt=""></a>
</div>
<div class="card-body ">
<h3><a href="<?php echo $best2['url'];?>"><?php echo $best2['heading'];?></a></h3>

</div>
</div>
</div>									 
<!--------------->

</div>							
						<br>					 
<div class="row">

<div class="col-md-6">
<div class="card  m20">
<div class="card-image">
<div class="webpulse-main-wrapper">
<a href="#"  class="popupEnqBtn" data-toggle="modal" data-target="#productID" data-prodId="<?php echo $best3['id'];?>" data-imageSrc="admin/assets/images/product/<?php echo $best3['image'];?>"><span class="bk">Enquiry <br>Now</span> </a>
</div>
<a href="<?php echo $best3['url'];?>"><img class="img-fluid" src="admin/assets/images/product/<?php echo $best3['image'];?>" alt=""></a>
</div>
<div class="card-body ">
<h3><a href="<?php echo $best3['url'];?>"><?php echo $best3['heading'];?></a></h3>

</div>
</div>
</div>									 
<!--------------->
								
<div class="col-md-6">
<div class="card  m20">
<div class="card-image">
<div class="webpulse-main-wrapper">
<a href="#"  class="popupEnqBtn" data-toggle="modal" data-target="#productID" data-prodId="<?php echo $best4['id'];?>" data-imageSrc="admin/assets/images/product/<?php echo $best4['image'];?>"><span class="bk">Enquiry <br>Now</span> </a>
</div>
<a href="<?php echo $best4['url'];?>"><img class="img-fluid" src="admin/assets/images/product/<?php echo $best4['image'];?>" alt=""></a>
</div>
<div class="card-body ">
<h3><a href="<?php echo $best4['url'];?>"><?php echo $best4['heading'];?></a></h3>

</div>
</div>
</div>									 
<!--------------->

</div>							


</div>



<div class="col-md-12 col-lg-4">

<!------------------>
<div class="card spt1  m10">
<div class="card-image">
<div class="webpulse-main-wrapper">
<a href="#"  class="popupEnqBtn" data-toggle="modal" data-target="#productID" data-prodId="<?php echo $best5['id'];?>" data-imageSrc="admin/assets/images/product/<?php echo $best5['image'];?>"><span class="bk">Enquiry <br>Now</span> </a>
</div>
<a href="<?php echo $best5['url'];?>"><img class="img-fluid hp" src="admin/assets/images/product/<?php echo $best5['image'];?>" alt=""></a>
</div>
<div class="card-body ">
<h3><a href="<?php echo $best5['url'];?>"><?php echo $best5['heading'];?></a></h3>

</div>
</div>
<!--------------->
							 
			<br>		 
<!------------------>
<div class="card spt2 ">
<div class="card-image">
<div class="webpulse-main-wrapper">
<a href="#"  class="popupEnqBtn" data-toggle="modal" data-target="#productID" data-prodId="<?php echo $best6['id'];?>" data-imageSrc="admin/assets/images/product/<?php echo $best6['image'];?>"><span class="bk">Enquiry <br>Now</span> </a>
</div>
<a href="<?php echo $best6['url'];?>"><img class="img-fluid hp" src="admin/assets/images/product/<?php echo $best6['image'];?>" alt=""></a>
</div>
<div class="card-body ">
<h3><a href="<?php echo $best6['url'];?>"><?php echo $best6['heading'];?></a></h3>

</div>
</div>

			<br>		 
<!------------------>
<div class="card spt2 ">
<div class="card-image">
<div class="webpulse-main-wrapper">
<a href="#"  class="popupEnqBtn" data-toggle="modal" data-target="#productID" data-prodId="<?php echo $best7['id'];?>" data-imageSrc="admin/assets/images/product/<?php echo $best7['image'];?>"><span class="bk">Enquiry <br>Now</span> </a>
</div>
<a href="<?php echo $best7['url'];?>"><img class="img-fluid hp" src="admin/assets/images/product/<?php echo $best7['image'];?>" alt=""></a>
</div>
<div class="card-body ">
<h3><a href="<?php echo $best7['url'];?>"><?php echo $best7['heading'];?></a></h3>

</div>
</div>



</div>									<!--------------->
							
</div>							
		 		
</div>
</section>      
        
<?php require('footer.php');?>
</body>
</html>