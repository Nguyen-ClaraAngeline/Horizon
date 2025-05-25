<?php
//Import PHPMailer classes into the global namespace
//These must be at the top of your script, not inside a function
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;


require __DIR__.'/../phpmailer/src/Exception.php';
require __DIR__.'/../phpmailer/src/PHPMailer.php';
require __DIR__.'/../phpmailer/src/SMTP.php';
require __DIR__.'/../dev.php';
$token = 100;
$email = "p8a3sotpk6@jkotypc.com";

function sendConfirmMail( $email, $token){
//Create an instance; passing `true` enables exceptions
$mail = new PHPMailer(true);

try {
    //Server settings
    $mail->SMTPDebug = SMTP::DEBUG_SERVER;                      //Enable verbose debug output
    $mail->isSMTP();                                            //Send using SMTP
    $mail->Host = 'smtp.gmail.com';                     //Set the SMTP server to send through
    $mail->SMTPAuth = true;                                   //Enable SMTP authentication
    $mail->Username = "horizonesiea@gmail.com";                     //SMTP username
    $mail->Password = "njciqshjxwmmxyir";                               //SMTP password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;            //Enable implicit TLS encryption
    $mail->Port = 587;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

    //Recipients
    $mail->setFrom("horizonesiea@gmail.com", 'Horizon');
    $mail->addAddress("p8a3sotpk6@jkotypc.com");

    //Attachments
   // $mail->addAttachment('/var/tmp/file.tar.gz');         //Add attachments
   // $mail->addAttachment('/tmp/image.jpg', 'new.jpg');    //Optional name

    //Content
    $mail->isHTML(true);                                  //Set email format to HTML
    $mail->Subject = 'Bienvenue chez Horizon !';
    $mail->Body = '<a href="http://localhost/horizon/controller/mail_confirm_controller.php?email='.$email.'&token='.$token.'">Cliquez ici pour confirmer votre compte</a>';

    $mail->Debugoutput = 'html';
    
    $mail->send();
    
    echo 'Message has been sent';
} catch (Exception $e) {
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}
}

sendConfirmMail($myEmail, $myEmailPwd, $email, $token);


?>