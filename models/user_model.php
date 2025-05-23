<?php

require_once __DIR__ . "/connection_db_model.php";


//Add user into db
function createUser($prenom, $nom, $email, $password, $token)
{
    global $db;

    $sql = "INSERT INTO users (id, prenom, nom, email, password,token, confirm)
    VALUES (:id, :prenom, :nom, :email, :password, :token, :confirm);";

    

    $query = $db->prepare($sql);
    try {
        $query->execute(params: array(
        ':id' => NULL,
        ':prenom' => $prenom,
        ':nom' => $nom,
        ':email' => $email,
        ':password' => password_hash($password, PASSWORD_DEFAULT),
        ':token' => $token,
        ':confirm' => 0,
    ));
    } catch (\Throwable $th) {
        return false;
    }

return true;

};


// Check if user email and password are correct


function checkUser($email, $password) {
    global $db;

    $sql = "SELECT * FROM users WHERE email = :email";
    $query = $db->prepare($sql);
    $query->execute([':email' => $email]);

    //Resultat de ma requete 
    //Stock dans le tableau 

    $user = $query->fetch(PDO::FETCH_ASSOC);

    //    


    if (!$user) {
        $error = "L'email ou le mot de passe est incorrect";
        return $error ;
    }

    if (!password_verify($password, $user['password'])) {
        $error = "L'email ou le mot de passe est incorrect";
        return $error ;
    }

    if ($user['confirm'] == 0) {
        $error = "L'email ou le mot de passe est incorrect";
        return $error ;
    }

    return $user;

}



?>
