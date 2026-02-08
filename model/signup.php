<?php
session_start(); 
include("config.php");

if(isset($_POST['submit'])){
    $name = htmlspecialchars($_POST['name']);
    $prenom = htmlspecialchars($_POST['prenom']);
    $email = htmlspecialchars($_POST['email']);
    $phone = htmlspecialchars($_POST['phone']);
    $genre = htmlspecialchars($_POST['genre']);
    $description = htmlspecialchars($_POST['description']);
    $password = sha1(htmlspecialchars($_POST['password']));
    $confirmpass = sha1(htmlspecialchars($_POST['confirmpass']));


    if(empty($name)){
        $error["name"] = "Remplissez le champ nom";
        
    }elseif(strlen($name) > 50){
        $error["name"] = "Pas superieur a 50 caracteres";
    }

     if(empty($prenom)){
        $error["prenom"] = "Remplissez le champ prenom";
    }elseif(strlen($prenom) > 50){
        $error["prenom"] = "Pas superieur a 50 caracteres";
    }

     if(empty($email)){
         $error["email"] = "Remplissez le champ email";
     }
    elseif($email != filter_var($email, FILTER_VALIDATE_EMAIL)){
        $error["email"] = "Adresse email non valide";
    }

    $verifier =  $pdo -> prepare("SELECT * FROM users WHERE email = ?");
    $verifier -> execute([$email]);
    $verif_email = $verifier -> rowCount();
    
    if($verif_email > 0){
        $error["email"] = "Adresse email deja utilisee";
    }

     if(empty($phone)){
        $error["phone"] = "Remplissez le champ phone";
     }
    // elseif($phone != filter_var($phone, FILTER_VALIDATE_INT)){
    //     $error["phone"] = "Numero de telephone non valide";
    // }

    if(empty($genre)){
        $error["genre"] = "Choisissez le genre";
    }

    if(empty($password)){
        $error["password"] = "Remplissez le champ mot de passe";
    }elseif($password != $confirmpass){
        $error["password"] = "Les mots de passe ne correspondent pas";
    }

    if(empty($error)) {
        $insert = $pdo -> prepare("INSERT INTO users(nom, prenom, email, description, numero_telephone, password) VALUE (?,?,?,?,?,?)");
        $insert -> execute(["$name","$prenom","$email","$description","$phone","$password"]);

        $_SESSION['id'] = $pdo -> lastInsertId();

        header('Location: index.php?route=publication');
        exit();

//         $select = $pdo -> prepare("SELECT * FROM users WHERE email=?");
//  $select->execute([$email]);
// $verifi=$select->fetch();
//   $_SESSION["id"]=$verifi["id"];
//    header("location:index.php?route=publication");
//    //   $_SESSION["id"]= $conn -> lastInsertId();
//    //   header("location:index.php?route=publication");

     
   
}
}

?>