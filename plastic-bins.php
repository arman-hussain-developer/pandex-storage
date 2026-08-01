<?php require('db.php');
$query=$pdo->prepare("select * from seo  where cat='Plastic Bins'");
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

$query=$pdo->prepare("select * from bread  where cat='Plastic Bins'");
$query->bindParam(':id',$id,PDO::PARAM_STR);
$query->execute();
$bd1=$query->fetch();

$query=$pdo->prepare("select * from product  where cat='Plastic Bins'");
$query->bindParam(':id',$id,PDO::PARAM_STR);
$query->execute();
$pr=$query->fetch();

 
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
  <link href="css/javascript-plugins-bundle.css" rel="stylesheet"/>
<style>
 
.pagehding-sec {
    background-image: url(admin/assets/images/pandex/<?php echo $bd1['image'];?>); 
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
<li><a><?php echo $bd1['heading'];?></a></li>
</ul>
</div>

</div>

</div>
</div>
 
 



<section class="product-section ab">
<div class="container-fluid">
<div class="row flex-row-reverse">




<div class="col-md-8 col-xl-9 col-lg-9 float-xl-right">
<div class="single-innerbox">
    
<div class="row">
<div class="col-lg-7">
<img class="img-fluid" src="admin/assets/images/product/<?php echo $pr['image'];?>" alt="">
</div>

<div class="col-lg-5">
<div class="single-detail-box">
<?php require('form.php');?>

</div>
</div>

</div>
<h1><?php echo $pr['heading'];?> </h1> 
<?php echo $pr['content'];?>  




<div class="lightgallery-lightbox"> 
 
<div class="row">
<?php
$query=$pdo->prepare("select * from mobile_slides  where cat='Plastic Bins'");
$query->execute();
$i=0;
while($gal=$query->fetch())
{
	$i++;
?>
<div class="col-md-6 col-lg-4 col-xs-12 inner gt">
<div class="single-service-inner">
<div class="service-thumb">
<img src="admin/assets/images/gallery/<?php echo $gal['image'];?>" alt="">
<div class="readmore-button">
<a href="admin/assets/images/gallery/<?php echo $gal['image'];?>" class="lightgallery-trigger" data-exthumbimage="admin/assets/images/gallery/<?php echo $gal['image'];?>"><i class="fa fa-eye"></i></a>
</div>
</div> 
</div>
</div>
 
 <?php } ?>
 
</div>
</div>






</div>

 


 <div id="product_header" class="product_header" style="display:none;">
<div class="container">
<p><strong>Selected Products</strong></p>
 
<div  id="dynamicProductIds"></div>
<a class="btn send_btn" href="javascript:void()" data-toggle="modal" data-target="#selected_ID">Get A Quote</a>
 
</div>
</div>



<div id="prodListingContainer">  
<?php
$query=$pdo->prepare("select * from range1  where cat='Plastic Bins'");
$query->execute();
$i=0;
while($row55=$query->fetch())
{
	$i++;
?>


 
<div class="single-innerbox1 listpager">
<div class="row">    
 
<div class="col-md-4 col-xl-4 col-lg-4 lt">


<img class="img-fluid" src="admin/assets/images/pandex/range/<?php echo $row55['image'];?>" alt="<?php echo $row55['heading'];?>">
</div>

<div class="col-md-8 col-xl-8 col-lg-8 rt">
<h3><?php echo $row55['heading'];?></h3>
<?php echo $row55['content'];?>

<div class="webpulse-main-wrapper">
<a href="#" class="btn popupEnqBtn" data-toggle="modal" data-target="#productID" data-prodId="<?php echo $row55['id'];?>" data-imageSrc="admin/assets/images/pandex/range/<?php echo $row55['image'];?>"> Get A Quote <i class="bx bx-right-arrow-alt"></i></a>

</div>
 
</div>

</div>
</div>
<?php } ?>


 
</div> <!-- prodListingContainer --> 
 
  
 
 
    
</div><!-- col-lg-9 -->
<div class="col-md-4 col-xl-3 col-lg-3 sidebar sidebar-left float-xl-left">
<?php require('left.php');?>
</div>
</div><!-- row end -->

</div>
</section>
        
        
        
        
	 

<?php require('logo.php');?>
<?php require('footer.php');?> 
</body>
</html>