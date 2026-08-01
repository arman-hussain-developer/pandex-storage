<?php require('db.php');

$query=$pdo->prepare("select * from seo  where cat='thank'");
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

  

$query=$pdo->prepare("select * from bread  where cat='thank'");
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
 
 
  
 	
	 
<div class="thanks">  
<div class="container">	
<div class="row">	

 <div class="col-lg-2"> </div>
<div class="col-lg-8">
		<h1>Thanks you very much for Contacting Us</h1>	
 </div>
 <div class="col-lg-2"> </div>
 
 
 
</div>

<a href="index.php" class="go"> Go back </a>
<p>Redirecting On Home page</p>
 


</div>
</div>
 

<script>
function today_meeting_refresh_data() {
window.location.href='index.php';
    }
     t = setInterval(today_meeting_refresh_data,3000);
    </script>

   
 

 
<?php require('footer.php');?>
</body>
</html>