
 <section class="category-area">

<div class="category-bg1">
 <div class="container">

<div class="section-title clearfix">
<h2 class="title">Our <strong> Clients</strong></h2>

<div class="heading-seperator"><span></span></div>
 
 
</div>

<div class="category-list">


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