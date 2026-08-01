<?php require('db.php');

$query=$pdo->prepare("select * from seo  where cat='about'");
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

$query=$pdo->prepare("select * from bread  where cat='about'");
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
<style>
    
    .category-bg1 .section-title   {
    text-align: center;
    margin: 90px 0 0;
}
.pagehding-sec {
    background-image: url(admin/assets/images/pandex/<?php echo $bd1['image'];?>); 
}


 
 .ttm-wrapper-bg {
    background-image: url(admin/assets/images/pandex/<?php echo $why2['image'];?>) !important;
}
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
 
 
  
 	
			
			
<section class="welcome-section ab p1">
<div class="container-fluid">
<div class="row">
<div class="col-md-5 col-xl-5 col-lg-5">
<!-- about-img -->
<div class="about-img about-2 mb-10">
<img class="img-fluid" src="admin/assets/images/pandex/<?php echo $abt1['image'];?>" alt="about-img">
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
<h2 class="title"><?php echo $abt1['heading'];?></h2>

<div class="heading-seperator"><span></span></div>
 
 </div><!-- section title end -->
                            <!-- row-->
                
     <?php echo $abt1['content'];?>                     
 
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

 



 

<?php require('logo.php');?>
<?php require('footer.php');?>
</body>
</html>