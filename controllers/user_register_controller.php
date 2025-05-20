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
    require_once __DIR__ . '/../views/user_register_view.php'; 
} else {
    
    $done = createUser($prenom, $nom, $email, $password,$token);
    
    

    $to   = $email;
    $from = $horizonMail;
    $from_name = 'Horizon';
    $subject = 'Email de confirmation de compte';
    $msg = 'http://localhost/horizon/models/verif.php?id='.$email.'&token='.$token;
    $body = "Cliquez sur le lien ci-dessous pour confirmer votre adresse";

    sendConfirmMail($to, $from, $from_name, $subject, $body, $horizonMail, $passwordMail);
    

    if ($done) {
        $success = 'Inscription réussie ! Veuillez confimer votre addresse email.';
    } else {
        $error = "Erreur lors de l\'inscription.";
    }
    require_once __DIR__ . '/../views/user_connection_view.php';
};



