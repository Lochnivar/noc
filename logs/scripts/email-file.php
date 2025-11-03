<?php
// Import PHPMailer classes into the global namespace
// These must be at the top of your script, not inside a function
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// Load Composer's autoloader
require 'vendor/autoload.php';

date_default_timezone_set('America/New_York');

//$year = date("Y");
//$month = date("md");


$CallFile = $_POST["file"];
$EmailAddress = $_POST["email"];
$Password  = $_POST["password"];

if($Password == 'spokaneMail'){
//system("/usr/bin/mail -r keans-alert@aspen-keans.com -s 'Aspen KEANS Alert ${CallFile}' -a  ${CallFile}  ${EmailAddress}   <<<  'Keans Alert Recording'");

//$CallFile = $fileStripped;
// Instantiation and passing `true` enables exceptions
$mail = new PHPMailer;

try {
    //Server settings
    //$mail->SMTPDebug = SMTP::DEBUG_SERVER;                      // Enable verbose debug output
    $mail->isSMTP();                                            // Send using SMTP
    $mail->Host       = 'smtp-relay.gmail.com';                    // Set the SMTP server to send through
    $mail->Port       = 25;                                    // TCP port to connect to, use 465 for `PHPMailer::ENCRYPTION_SMTPS` above

    //Recipients
    $mail->setFrom('keans-alert@spokaneairport.com', 'Mailer');
    $mail->addAddress(${EmailAddress});               // Name is optional
    //$mail->addAddress('lcroce@kovacorp.com');               // Name is optional

    // Attachments
    $mail->addAttachment(${CallFile});         // Add attachments

    // Content
    $mail->isHTML(true);                                  // Set email format to HTML
    $mail->Subject = 'Spokane KEANS '.${CallType}.'  Alert '.${CallFile};
    $mail->Body    = 'Keans Alert Recording';

    $mail->send();
    //echo 'Message has been sent';
	echo "<br>";
        echo "<br>";
        echo "<hr>";
        echo "<center><h1>Sent the Recording to ".$EmailAddress.", Now returning to Logs Page.</h1></center>";
        echo "<hr>";
header("Refresh:5; url=./../index.php", true, 303);

} catch (Exception $e) {
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}

} else {


	echo "<br>";
	echo "<br>";
	echo "<hr>";
	echo "<center><h1>Sorry, That is the wrong Password. Please Try Again or contact your System Administrator.</h1></center>";
	echo "<hr>";
	header("Refresh:5; url=./../index.php", true, 303);
}
?>
