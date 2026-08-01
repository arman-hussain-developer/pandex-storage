<?php require('db.php');?>
<?php

$query=$pdo->prepare("select * from seo  where cat='certi'");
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


$query=$pdo->prepare("select * from bread  where cat='certi'");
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
}
 .service-title h2 {
    font-size: 15px;
    text-transform: capitalize;
    margin-bottom: 5px;
    font-weight: 500;
}
.readmore-button a::before { display:none; }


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
 
 
  
			
			
			
 <div class="service-sec ab pt-100 pb-70 ctr lightgallery-lightbox">
<div class="service-sec-overlay"></div>
<div class="container-fluid">

 
<div class="row">

  
 		<?php
$query=$pdo->prepare("select * from certi");
$query->execute();
$i=0;
while($certi=$query->fetch())
{
	$i++;
?>

<div class="col-md-4 col-xl-3 col-xs-12 inner">
<div class="single-service-inner">
<div class="service-thumb">
<img src="admin/assets/images/pandex/<?php echo $certi['image'];?>" alt="">
<div class="service-thumb-shape"></div>
<div class="service-thumb-shape-left"></div>
<div class="readmore-button">
<a href="admin/assets/images/pandex/<?php echo $certi['image'];?>" class="lightgallery-trigger" data-exthumbimage="admin/assets/images/certi/<?php echo $certi['image'];?>"><i class="fa fa-eye"></i></a>
</div>
</div>
<div class="service-title-inner">
<div class="service-title">
<h2><a><?php echo $certi['heading'];?></a></h2>
 </div>
</div>
</div>
</div>
 	 <?php } ?>

  

 



</div>
</div>
</div>

 

<?php require('logo.php');?>
<?php require('footer.php');?>

<script src="js/javascript-plugins-bundle.js"></script>

<script>
jQuery('.gallery-container').imagesLoaded(function() {
            $(".gallery-container").isotope({
                itemSelector: '.filtr-item',
                layoutMode: 'fitRows',
            });
            $("ul.simplefilter li").on("click", function() {
                $("ul.simplefilter li").removeClass("active");
                $(this).addClass("active");
                var selector = $(this).attr('data-filter');
                $(".gallery-container").isotope({
                    filter: selector,
                    animationOptions: {
                        duration: 750,
                        easing: 'linear',
                        queue: false,
                    }
                });
                return false;
            });
        });
		
	</script>
	
	
</body>
</html>