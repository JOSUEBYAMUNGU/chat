<?php
session_start();
include("config.php");


if (isset($_POST["submit"])) {

  $email = htmlspecialchars($_POST["email"]);
  $password =sha1(htmlspecialchars($_POST["password"])) ;
  
  $erreur="";
if (empty($email) || empty($password)) {
    $erreur = "Veuillez remplir tous les champs.";
  
}else{
  $select = $pdo -> prepare("SELECT * FROM users WHERE email=? AND password=?");
$select -> execute([$email,$password]);
$verifie = $select -> fetch();

if (isset($verifie["email"])) {
  if( $email == $verifie["email"]){ 
    $_SESSION["id"]=$verifie["id"];
    header("location:index.php?route=publication");
   }
   
}else {
 $erreur="email incorrect ou password incorrect";
}

} }
?>