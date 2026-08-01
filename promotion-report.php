<?php 
$curdate=$_POST['date'];
?>
<html>  
  
<head>  
    <title>Enquiries</title>  
<style>


table {
    margin: auto; text-align: center;
}



h1 {
width:100%;
float:left;
text-align: center;

font-size:40px;

} 
</style>
</head>  
  
<body>
<h1>Enquiries from www.pandexstorage.com of <?php echo $curdate ; ?></h2>
<a href="Daily_promotion_Export.php?date=<?php echo $curdate;?>" style="font-size:20px;margin-left:600px;"> Export To Excel </a><br/><br/><button onclick="goBack()" style="margin-left:620px;">Go Back</button><br/>

<?php
$conn = new mysqli('localhost', 'pandexsto_product1', 'Co0PL3ix@Fk9');   
mysqli_select_db($conn, 'pandexsto_product');   

?>

<br />


<table border="1" cellspacing="0" cellpadding="2">  
    <tr>  
        <th>S.NO.</th>  
        <th width="120">Date</th>  
        <th width="120">Name</th> 
        <th width="180">Email</th>
        <th width="120">Phone</th>    
        <th width="120">Location</th>    
        <th width="120">Quantity</th>    
        <th width="150">Message</th> 
        <th width="200">Url</th> 
        
          
    </tr>  
<?php  
    
     $sql = mysqli_query($conn,"SELECT `id`,`inserttime`,`name`, `phone`, `email`, `loc`, `qtn`, `message`, `url`  FROM `Myguest` where inserttime='$curdate'"); 



while($data = mysqli_fetch_row($sql))  
{  
    echo '  
    <tr>  
    <td>'.$data[0].'</td>  
    <td>'.$data[1].'</td>  
    <td>'.$data[2].'</td>
   <td>'.$data[3].'</td>
   <td>'.$data[4].'</td>
   <td>'.$data[5].'</td>
   <td>'.$data[6].'</td>  
   <td>'.$data[7].'</td>  
   <td>'.$data[8].'</td>  
   
    </tr>  
    ';  
} 


?> 



</table> <br/>
<a href="Daily_promotion_Export.php?date=<?php echo $curdate;?>" style="font-size:20px;margin-left:600px;"> Export To Excel </a>
<script>
function goBack() {
    window.history.back();
}
</script>
</body>  
  
</html> 