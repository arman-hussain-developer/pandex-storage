
<?php require('db.php');

$query=$pdo->prepare("select * from seo  where cat='quality'");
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


$query=$pdo->prepare("select * from bread  where cat='quality'");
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
.category-bg1 .section-title {
    text-align: center;
    margin: 50px 0 0;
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
 
 
  
			
			
			
<section class="welcome-section1 ab text-center">
<div class="container-fluid">

 <?php
$query=$pdo->prepare("select * from quality  where cat='des'");
$query->execute();
$i=0;
while($quality=$query->fetch())
{
	$i++;
?> 
<div class="section-title clearfix">
<h2 class="title"><?php echo $quality['heading'];?></h2>
<div class="heading-seperator"><span></span></div>
</div> 
  
  
<p>
<?php echo $quality['para'];?>
</p> 

<?php } ?>

<div class="category-list2">
<ul>
    
<?php
$query=$pdo->prepare("select * from quality  where cat='q1'");
$query->execute();
$i=0;
while($quality=$query->fetch())
{
	$i++;
?>
 
<li>
<a>

<h5><?php echo $quality['heading'];?></h5>
<p><?php echo $quality['para'];?> </p>
</a>
</li>


<?php } ?>

   

</ul>
</div>



                                   
                                
                         
                         

 
</div>
</section>	









 
 

<?php require('logo.php');?>
<?php require('footer.php');?>
</body>
</html>