<html>  
  
<head>  
    <title>Enquiries</title>  
<style>

h1 {
width:100%;
float:left;
text-align: center;

font-size:60px;

} 
</style>
</head>  
  
<body>
<h1>View Enquiries from pandexstorage.com</h2>
<form action="promotion-report.php" method="POST" enctype="multipart/form-data">
<select name="date" style="margin-left:600px;">
<option value="">Select Date</option>
<?php

$conn = new mysqli('localhost', 'pandexsto_product1', 'Co0PL3ix@Fk9');   
mysqli_select_db($conn, 'pandexsto_product'); 



$sql = "SELECT inserttime FROM Myguest GROUP BY inserttime order by inserttime desc";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // output data of each row
    while($row = $result->fetch_assoc()) {
    $date1=substr($row['inserttime'],0,10);
?>
  <option value="<?php echo $date1; ?>"><?php echo $date1; ?></option>
<?php
       
   }
} else {
    echo "0 results";
}
//$conn->close();

?>

  
</select>
<button  type="submit"  class="btn btn-success" onClick="return submitForm();">View</button>
</form>

<a href="allpromotionenquiry.php"><button  type="submit" style="margin-left:600px;" class="btn btn-success" onClick="return submitForm();">Download All Enquiries</button></a>

<br />
<br />


</body>  
  
</html> 