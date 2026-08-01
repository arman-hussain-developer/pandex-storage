<?php require('db.php');?>
<?php
$query=$pdo->prepare("select * from seo  where cat='client'");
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


$query=$pdo->prepare("select * from bread  where cat='client'");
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
.center {
    margin: 0 auto;
    display: table;
    background: #fff;
    width: 56%;
}
 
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
<li><a href=""><?php echo $bd1['heading'];?></a></li>
</ul>
</div>

</div>

</div>
</div>
 
 
 
  
		
		
<div class="content client-logo ab">
<div class="container-fluid">

 
<div class="row">
<h3>Government Sector</h3>

<?php
$query=$pdo->prepare("select * from client  where cat='Government Sector'");
$query->execute();
$i=0;
while($logo1=$query->fetch())
{
	$i++;
?>
<div class="col-sm-2 client-box">
<img src="admin/assets/images/pandex/client/<?php echo $logo1['image'];?>" class="img-responsive center">
</div>



<?php } ?>




</div>



 
<div class="row">
<h3>Petro Chemical Co.</h3>

 
<?php
$query=$pdo->prepare("select * from client  where cat='Petro Chemical Co.'");
$query->execute();
$i=0;
while($logo2=$query->fetch())
{
	$i++;
?>
<div class="col-sm-2 client-box">
<img src="admin/assets/images/pandex/client/<?php echo $logo2['image'];?>" class="img-responsive center">
</div>



<?php } ?>



</div>





 
<div class="row">
<h3>Auto Mobile Industries</h3>


<?php
$query=$pdo->prepare("select * from client  where cat='Auto Mobile Industries'");
$query->execute();
$i=0;
while($logo3=$query->fetch())
{
	$i++;
?>
<div class="col-sm-2 client-box">
<img src="admin/assets/images/pandex/client/<?php echo $logo3['image'];?>" class="img-responsive center">
</div>



<?php } ?>

 
</div>
 




<div class="row">
<h3>Pharma Industries</h3>

 <?php
$query=$pdo->prepare("select * from client  where cat='Pharma Industries'");
$query->execute();
$i=0;
while($logo4=$query->fetch())
{
	$i++;
?>
<div class="col-sm-2 client-box">
<img src="admin/assets/images/pandex/client/<?php echo $logo4['image'];?>" class="img-responsive center">
</div>



<?php } ?>


</div>



 
<div class="row">
<h3>Hotel/Hospitality Industries</h3>


<?php
$query=$pdo->prepare("select * from client  where cat='Hotel/Hospitality Industries'");
$query->execute();
$i=0;
while($logo5=$query->fetch())
{
	$i++;
?>
<div class="col-sm-2 client-box">
<img src="admin/assets/images/pandex/client/<?php echo $logo5['image'];?>" class="img-responsive center">
</div>



<?php } ?>




</div>

 




 
<div class="row">
<h3>Telecom Industries</h3>
 <?php
$query=$pdo->prepare("select * from client  where cat='Telecom Industries'");
$query->execute();
$i=0;
while($logo6=$query->fetch())
{
	$i++;
?>
<div class="col-sm-2 client-box">
<img src="admin/assets/images/pandex/client/<?php echo $logo6['image'];?>" class="img-responsive center">
</div>



<?php } ?>

</div>
 

 
<div class="row">
<h3>Shoe Industries</h3>

 <?php
$query=$pdo->prepare("select * from client  where cat='Shoe Industries'");
$query->execute();
$i=0;
while($logo7=$query->fetch())
{
	$i++;
?>
<div class="col-sm-2 client-box">
<img src="admin/assets/images/pandex/client/<?php echo $logo7['image'];?>" class="img-responsive center">
</div>



<?php } ?>

</div>







<div class="row">
<h3>Consumer Goods</h3>

 <?php
$query=$pdo->prepare("select * from client  where cat='Consumer Goods'");
$query->execute();
$i=0;
while($logo8=$query->fetch())
{
	$i++;
?>
<div class="col-sm-2 client-box">
<img src="admin/assets/images/pandex/client/<?php echo $logo8['image'];?>" class="img-responsive center">
</div>



<?php } ?>

</div>
 

<div class="row">
<h3>Print/Electronic Media</h3>

 <?php
$query=$pdo->prepare("select * from client  where cat='Print/Electronic Media'");
$query->execute();
$i=0;
while($logo9=$query->fetch())
{
	$i++;
?>
<div class="col-sm-2 client-box">
<img src="admin/assets/images/pandex/client/<?php echo $logo9['image'];?>" class="img-responsive center">
</div>



<?php } ?>

</div>


<div class="row">
<h3>Electric Industries</h3>

<?php
$query=$pdo->prepare("select * from client  where cat='Electric Industries'");
$query->execute();
$i=0;
while($logo10=$query->fetch())
{
	$i++;
?>
<div class="col-sm-2 client-box">
<img src="admin/assets/images/pandex/client/<?php echo $logo10['image'];?>" class="img-responsive center">
</div>



<?php } ?>


</div>
 



<div class="row">
<h3>Aviation Industries</h3>


<?php
$query=$pdo->prepare("select * from client  where cat='Aviation Industries'");
$query->execute();
$i=0;
while($logo11=$query->fetch())
{
	$i++;
?>
<div class="col-sm-2 client-box">
<img src="admin/assets/images/pandex/client/<?php echo $logo11['image'];?>" class="img-responsive center">
</div>



<?php } ?>



</div>



<div class="row">
<h3>Cement Industries</h3>

<?php
$query=$pdo->prepare("select * from client  where cat='Cement Industries'");
$query->execute();
$i=0;
while($logo12=$query->fetch())
{
	$i++;
?>
<div class="col-sm-2 client-box">
<img src="admin/assets/images/pandex/client/<?php echo $logo12['image'];?>" class="img-responsive center">
</div>



<?php } ?>



</div>



<div class="row">
<h3>Banks</h3>

<?php
$query=$pdo->prepare("select * from client  where cat='banks'");
$query->execute();
$i=0;
while($logo13=$query->fetch())
{
	$i++;
?>
<div class="col-sm-2 client-box">
<img src="admin/assets/images/pandex/client/<?php echo $logo13['image'];?>" class="img-responsive center">
</div>



<?php } ?>



</div>




<div class="row">
<h3>Retail Industries</h3>
 
 
 <?php
$query=$pdo->prepare("select * from client  where cat='Retail Industries'");
$query->execute();
$i=0;
while($logo14=$query->fetch())
{
	$i++;
?>
<div class="col-sm-2 client-box">
<img src="admin/assets/images/pandex/client/<?php echo $logo14['image'];?>" class="img-responsive center">
</div>



<?php } ?>


</div>





<div class="row">
<h3>Logistic Industries</h3>

<?php
$query=$pdo->prepare("select * from client  where cat='Logistic Industries'");
$query->execute();
$i=0;
while($logo15=$query->fetch())
{
	$i++;
?>
<div class="col-sm-2 client-box">
<img src="admin/assets/images/pandex/client/<?php echo $logo15['image'];?>" class="img-responsive center">
</div>



<?php } ?>




</div>
 


<div class="row">
<h3>Insurance</h3>

 <?php
$query=$pdo->prepare("select * from client  where cat='Insurance'");
$query->execute();
$i=0;
while($logo17=$query->fetch())
{
	$i++;
?>
<div class="col-sm-2 client-box">
<img src="admin/assets/images/pandex/client/<?php echo $logo17['image'];?>" class="img-responsive center">
</div>



<?php } ?>


</div>



<div class="row">
<h3>Other Industries</h3>

<?php
$query=$pdo->prepare("select * from client  where cat=' Other Industries'");
$query->execute();
$i=0;
while($logo16=$query->fetch())
{
	$i++;
?>
<div class="col-sm-2 client-box">
<img src="admin/assets/images/pandex/client/<?php echo $logo16['image'];?>" class="img-responsive center">
</div>



<?php } ?>

</div>
 

</div>
</div>		
		
<?php require('footer.php');?>
</body>
</html>