<?php require('db.php');  

$query=$pdo->prepare("select * from seo  where cat='product'");
$query->bindParam(':id',$id,PDO::PARAM_STR);
$query->execute();
$seo=$query->fetch();

$query=$pdo->prepare("select * from contact  where id='1'");
$query->bindParam(':id',$id,PDO::PARAM_STR);
$query->execute();
$con=$query->fetch();
 
 $query=$pdo->prepare("select * from info  where id='1'");
$query->bindParam(':id',$id,PDO::PARAM_STR);
$query->execute();
$info=$query->fetch();

$query=$pdo->prepare("select * from bread  where cat='product'");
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
    
  
.pagehding-sec {
    background-image: url(admin/assets/images/pandex/<?php echo $bd1['image'];?>); 
}

.single-innerbox1 img {
    transition: all 0.4s ease-in-out;
    width: 100%;
    height: 300px;
    margin: 18px 0 10px;
}

 .category-bg1 .section-title {
    text-align: center;
    margin: 40px 0 0!important;
}



#pro2.col-xl-4  {
    display: none!important;
}
.single-innerbox1 {
    
    padding: 10px 25px 30px;
    margin: 30px 0;
}

.single-innerbox1 h3 {
    color: #fff;
    background: #04305f;
    text-align: center;
    padding: 8px 0;
    margin: 10px 0 10px;
}
    
 .single-innerbox1 p   {
    text-align: justify;
    font-size: 16px;
    padding: 0 10px;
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
 
 
  
  
  
  		
 <div class="service-sec ab pt-100 pb-70">
<div class="service-sec-overlay"></div>
<div class="container-fluid">
<div class="section-title clearfix">
<h2 class="title">All   <strong>Products</strong></h2>

<div class="heading-seperator"><span></span></div>
 
 
</div>
 
<div class="row">




 
<?php
$query=$pdo->prepare("select * from product");
$query->execute();
$i=0;
while($prd=$query->fetch())
{
	$i++;
?>


 

 
 
<div class="col-md-4 col-xl-4 col-lg-4">
<div class="single-innerbox1">
<a href="<?php echo $prd['url'];?>">    <img class="img-fluid" src="admin/assets/images/product/<?php echo $prd['image'];?>" alt="<?php echo $prd['heading'];?>"></a>
 
<h3><?php echo $prd['heading'];?></h3>

<p><?php echo substr(strip_tags($prd['content']),0,200) . "..."; ?></p>

<div class="webpulse-main-wrapper">
<a href="#" class="btn popupEnqBtn" data-toggle="modal" data-target="#productID" data-prodId="<?php echo $prd['id'];?>" data-imageSrc="admin/assets/images/product/<?php echo $prd['image'];?>"> Get A Quote <i class="bx bx-right-arrow-alt"></i></a>
</div>
<a href="<?php echo $prd['url'];?>" class="btn" > Read more <i class="bx bx-right-arrow-alt"></i></a>

</div>

</div>

<?php } ?>
 


</div>
</div>
</div>


  
  
  
  
 

<?php require('logo.php');?>
<?php require('footer.php');?>
</body>
</html>