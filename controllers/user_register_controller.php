<?php
require_once __DIR__ . '/../models/user_model.php';
require_once __DIR__ . '/../models/mail_model.php';
require_once __DIR__ . '/../dev.php';


//declare error variables to display error later
$error = '';
$success = '';

$token = rand(100000,999999);


$prenom = $_POST['prénom'];
$nom = $_POST['nom'];
$email = $_POST['email'];
$password = $_POST['password'];
$confirmpwd = $_POST['confirmpwd'];


if ($password !== $confirmpwd) {
    $error = 'Les mots de passe ne correspondent pas';
    header ('Location: http://localhost/horizon/views/user_register_view.php?error=1'); 
} else {
   
    try{
    $done = createUser($prenom, $nom, $email, $password,$token);    
    
    
    


    sendConfirmMail($to, $from, $from_name, $subject, $body, $horizonMail, $passwordMail); 
    
    header('Location: http://localhost/horizon/views/user_register_view.php?success=1');
    }catch(Exception $e){
        echo $e;
    }

    

};



