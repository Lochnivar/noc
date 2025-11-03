<?php


namespace Kovacorp\Noc\Bones\scripts;

//Import PHPMailer classes into the global namespace
//These must be at the top of your script, not inside a function
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

class emailMuteOps
{
    public function __construct()
    {
    }


    public function sendMuteEmail($site = null, $muteDate = null)
    {

        date_default_timezone_set('America/New_York');
        $epoch = time();
        $readable_time = date("Y-m-d h:i:s a", $epoch);


        //Load Composer's autoloader
        require '/usr/KAMS/vendor/autoload.php';



        //Create an instance; passing `true` enables exceptions
        $mail = new PHPMailer(true);
        $mail->SMTPOptions = array(
            'ssl' => array(
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true
            )
        );


        try {
            //Server settings
            $mail->isSMTP();                                            //Send using SMTP


            //Recipients
            $mail->setFrom('KAMS-SITE-ALERTS@Kovacorp.com', 'KAMS Alerts');

            $mail->addAddress('MLockwood@kovacorp.com');     //Add a recipient
            $mail->addAddress('lcroce@kovacorp.com');
            $mail->addAddress('techsupport@kovacorp.com');

            //Content
            $mail->isHTML(true);                                  //Set email format to HTML
            $mail->Subject = ' KAMS Site Mute : ' . $site;
            $mail->Body    = $site .' Serial Phone Calls has been manually muted until 1200 (Noon)' . "<br />";
            $mail->Body    .= 'Mute Time - ' . date('Y-m-d H:i:s', $muteDate) . '</b></p>';

            $mail->send();
         
        } catch (Exception $e) {
            echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
        }


        return;
    }
}
