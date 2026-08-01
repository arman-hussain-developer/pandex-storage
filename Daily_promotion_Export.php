<?php  

$conn = new mysqli('localhost', 'pandexsto_product1', 'Co0PL3ix@Fk9');   
mysqli_select_db($conn, 'pandexsto_product');   

  

  $curdate=$_GET['date'];
$setSql = "SELECT `id`,`inserttime`,`name`, `phone`, `email`, `loc`, `qtn`, `message`, `url`  FROM `Myguest` where inserttime='$curdate' ";  
$setRec = mysqli_query($conn,$setSql); 

 




$columnHeader = '';  
$columnHeader = "S.NO" . "\t" . "Date" . "\t". "Name" . "\t" . "Phone" . "\t". "Email" ."\t". "Location" ."\t". "Quantity"  . "\t".  "Message"  . "\t"."Url" . "\t";  
  
$setData = '';  
  
while ($rec = mysqli_fetch_row($setRec)) {  
    $rowData = '';  
    foreach ($rec as $value) {  
        $value = '"' . $value . '"' . "\t";  
        $rowData .= $value;  
    }  
    $setData .= trim($rowData) . "\n";  
}  
  
  
header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=User_Detail_Reoprt.xls");  
header("Pragma: no-cache");  
header("Expires: 0");  
  
echo ucwords($columnHeader) . "\n" . $setData . "\n";  



?> 