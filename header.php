<?php
$query=$pdo->prepare("select * from about_section  where cat='home'");
$query->bindParam(':id',$id,PDO::PARAM_STR);
$query->execute();
$abt=$query->fetch();




?>


<header>
<div class="header-top-wrap">
<div class="container-fluid">
<div class="row">
<div class="col-xl-6 col-lg-7 col-md-7">
<div class="header-contact">
<ul>
<li><i class="fas fa-headphones"></i><b>Call us</b> <a href="tel:<?php echo $con['phone'];?>"><?php echo $con['phone'];?></a></li>
<li><i class="fas fa-envelope"></i> <a href="mailto:<?php echo $con['email'];?>"><?php echo $con['email'];?></a></li>
</ul>
</div>
</div>

<div class="col-xl-6 col-lg-5 col-md-5">
<div class="header-top-right">
<div class="header-social">
<ul>
<li>Follow us :</li>
<li><a href="<?php echo $info['fb'];?>"><i class="fab fa-facebook-f"></i></a></li>
<li><a href="<?php echo $info['tw'];?>"><i class="fab fa-twitter"></i></a></li>
<li><a href="<?php echo $info['ins'];?>"><i class="fab fa-instagram"></i></a></li>
<li><a href="<?php echo $info['lin'];?>"><i class="fab fa-linkedin-in"></i></a></li>
</ul>
</div>
</div>
</div>
</div>
</div>
</div>
      




<div class="header-center">
<div class="container-fluid">
<div class="row">

<div class="col-xl-7 col-lg-7 col-md-7">
<a class="navbar-brand" href="index.php"><img src="admin/assets/images/pandex/<?php echo $info['image'];?>" alt="Logo"></a>
</div>
          


<div class="col-xl-5 col-lg-5 col-md-5">
<img src="admin/assets/images/pandex/<?php echo $info['image1'];?>" class="img-responsive iso">
</div>
</div>
</div>
</div>
      	  


		  
		  
<div class="main-navbar-area">
<div class="main-responsive-nav">
<div class="container-fluid">
<div class="main-responsive-menu"><a class="logo" href="index.php"><img src="admin/assets/images/pandex/<?php echo $info['image'];?>" alt="Logo"></a></div>
<div class="header-btn">
<a href="#" class="btn" data-toggle="modal" data-target="#myModal" title="Send Enquiry">  Get Quote <i class="bx bx-right-arrow-alt"></i></a>
</div>
<div class="header-search">
<a href="#" data-toggle="modal" data-target="#search-modal"><i class="fas fa-search"></i></a>
</div>
</div>
</div>


<div class="main-nav">
<div class="container-fluid">
<nav class="navbar navbar-expand-md navbar-light">
<a class="logo" href="index.php"><img src="admin/assets/images/pandex/<?php echo $info['image'];?>" alt="Logo"></a>

<div class="collapse navbar-collapse mean-menu">
<ul class="navbar-nav">
<li class="nav-item"><a href="index.php" class="nav-link active toggle">Home</a></li>
<li class="nav-item"><a href="about.php" class="nav-link">About Us</a></li>
 
<li class="nav-item"><a href="product.php" class="nav-link">Products<i class='bx bxs-chevron-down'></i></a>
<ul class="dropdown-menu">
<li class="nav-item"><a  href="racks.php" class="nav-link "  >Racks <i class='bx bxs-chevron-down'></i></a>
<ul class="dropdown-menu">
<li class="nav-item"><a class="nav-link"  href="multilevel-racking.php">Multilevel Racking</a></li>
<li class="nav-item"><a class="nav-link"  href="pallet-rack.php">Pallet Rack</a></li>
<li class="nav-item"><a class="nav-link"  href="heavy-duty-pallet-rack.php">Heavy Duty Pallet Rack</a></li>
<li class="nav-item"><a class="nav-link"  href="long-span-racking-system.php">Long Span Racking System</a></li>
<li class="nav-item"><a class="nav-link"  href="warehouse-racks.php">Warehouse Racks</a></li>
<li class="nav-item"><a class="nav-link"  href="slotted-angle-racks.php">Slotted Angle Racks</a></li>
<li class="nav-item"><a class="nav-link"  href="fifo-racks.php">Fifo Racks</a></li>
<li class="nav-item"><a class="nav-link"  href="cantilever-racks.php">Cantilever Racks</a></li>
<li class="nav-item"><a class="nav-link"  href="mould-storage-racks.php">Mould Storage Racks</a></li>
<li class="nav-item"><a class="nav-link"  href="display-racks.php">Display Racks</a></li>
<li class="nav-item"><a class="nav-link"  href="shuttle-racking-system.php">Shuttle Racking System</a></li>
<li class="nav-item"><a class="nav-link"  href="drive-in-rack.php">Drive in Rack</a></li>
<li class="nav-item"><a class="nav-link"  href="pallet-fifo-rack.php">Pallet Fifo Rack</a></li>
<li class="nav-item"><a class="nav-link"  href="bins-fifo-rack.php">Bins Fifo Rack</a></li>
</ul>
</li>
<li class="nav-item"><a  class="nav-link"  href="mezzanine-floor.php">Mezzanine Floor</a></li> 
<li class="nav-item"><a  href="bins.php" class="nav-link"> Bins <i class='bx bxs-chevron-down'></i></a>
<ul class="dropdown-menu">
<li class="nav-item"><a class="nav-link"  href="plastic-bins.php">Plastic Bins</a></li>
<li class="nav-item"><a class="nav-link"  href="metal-bins.php">Metal Bins</a></li>
</ul>
</li>


<li class="nav-item"><a  href="pallets.php" class="nav-link">Pallets <i class='bx bxs-chevron-down'></i></a>
<ul class="dropdown-menu">
<li class="nav-item"><a class="nav-link"  href="plastic-pallets.php">Plastic Pallets</a></li>
<li class="nav-item"><a class="nav-link"  href="metal-pallet.php">Metal Pallet</a></li>
</ul>
</li>
<li class="nav-item"><a  class="nav-link"  href="cable-tray.php">Cable Tray</a></li>

 

<li class="nav-item"><a  class="nav-link"  href="mobile-compactor.php">Mobile Compactor</a></li>


 
</ul>
</li>
<li class="nav-item"><a href="client.php"  class="nav-link">Clients</a></li>	
<li class="nav-item"><a href="certificates.php" class="nav-link">Certificates</a></li>
<li class="nav-item"><a href="quality.php" class="nav-link">Quality</a></li>
<li class="nav-item"><a href="contact.php" class="nav-link">Contact</a></li>
</ul>


</div>
</nav>

<div class="header-btn">
<a href="#" class="btn" data-toggle="modal" data-target="#myModal">  Get Quote <i class="bx bx-right-arrow-alt"></i></a>
</div>
<div class="header-search">
<a href="#" data-toggle="modal" data-target="#search-modal"><i class="fas fa-search"></i></a>
</div>

</div>
</div>
</div>
</header>