<?php


function sendConfirmMail($to, $from, $from_name, $subject, $body, $horizonMail, $passwordMail)
    {
        $mail = new PHPMailer();
        $mail->IsSMTP();
        $mail->SMTPAuth = true; 
 
        $mail->SMTPSecure = 'ssl';  // ssl ou tls
        $mail->Host = 'smtp.gmail.com';
        $mail->Port = 465;  
        $mail->Username = $horizonMail;
        $mail->Password = $passwordMail;   
   

   
        $mail->IsHTML(true);
        $mail->From= $horizonMail;
        $mail->FromName=$from_name;
        $mail->Sender=$from;
        $mail->AddReplyTo($from, $from_name);
        $mail->Subject = $subject;
        $mail->Body = $body;
        $mail->AddAddress($to);

        $mail->send();
    }

    ?>