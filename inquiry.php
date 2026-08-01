<?php 
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;


require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

$name=isset($_POST['name'])?$_POST['name']:''; 
$email=isset($_POST['email'])?$_POST['email']:'';
 $phone=isset($_POST['phone'])?$_POST['phone']:'';
 $message=isset($_POST['message'])?$_POST['message']:'';



  $captchanum=$_POST['captchanum'];
    $captcha=$_POST['captcha'];
    
    if( $captchanum == $captcha){

if(!empty($phone) && !empty($name) )
{ 
$to = "neerajpandex@gmail.com";
// $to = "designer.adkeymedia@gmail.com";
$subject = "Enquiry From  " . $name . " https://pandexstorage.com/";
$txt='Hi Enquiry From http://pandexstorage.com/<br /><br />'.ucfirst($name ).' has sent you a message via contact form on your website! <br /><br />
Name: '.ucfirst($name ).'<br />
Phone: '.ucfirst( $phone ).'<br />
Email: '.ucfirst( $email ).'<br />
message: '.ucfirst( $message ).'<br />';


$mail = new PHPMailer;
    // Server settings
    // $mail->SMTPDebug = 2;                      // Enable verbose debug output
    $mail->isSMTP();                                            // Send using SMTP
    $mail->Host = getenv("SMTP_HOST") ?: "smtp.gmail.com";
    $mail->SMTPAuth   = true;                                   // Enable SMTP authentication
    $mail->Username = getenv("SMTP_USERNAME") ?: "";
    $mail->Password = getenv("SMTP_PASSWORD") ?: "";
    $mail->SMTPSecure = 'tls';         // Enable TLS encryption; `PHPMailer::ENCRYPTION_SMTPS` encouraged
    $mail->Port = (int) (getenv("SMTP_PORT") ?: 587);

    // Recipients
    $mail->setFrom(getenv("MAIL_FROM_ADDRESS") ?: "noreply.com", "Enquiry");
    // $mail->addAddress('joe@example.net', 'Joe User');     // Add a recipient
    $mail->addAddress($to);
    
     
;
    
    // Content
    $mail->isHTML(true);                                  // Set email format to HTML
    $mail->Subject =  $subject;
    $mail->Body    =   $txt;
    $mail->AltBody =  $txt;

   if($mail->send()){  
   

echo "<script>window.location.href='thanks.html';</script>";
 exit;

} else {
  printf ("<b>errormessage</b>");
}
}
}

else {
    echo "<script>	alert('Not Submit Form. Please Fill Captcha Correctly');	window.location.href='index.php';	</script>";
}







?>
