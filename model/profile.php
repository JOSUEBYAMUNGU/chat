<?php
session_start();
include("config.php");

@$id=$_SESSION["id"];

if (!isset($_SESSION["id"])) {
 header("location:index.php?route=home");
}else{
$profile=$pdo->prepare("SELECT * FROM users WHERE id=?");
$profile->execute([$id]);
$utilisateur=$profile->fetch();



if(
  isset($_POST["submit"])
){
$name=$_FILES["profil"]["name"];
$tmp=$_FILES["profil"]["tmp_name"];    
$dossier="./view/upload/".$name;
if (move_uploaded_file($tmp,$dossier)) {
  chmod($dossier,0600);
  
  $envoi=$pdo->prepare("UPDATE  users SET photo_profile = ? where id=?  ");
    $envoi->execute([$dossier,$id]);
    header("location:index.php?route=profile");
}
}
// Modification des informations du profil
if(isset($_POST['modifier'])){
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $phone = $_POST['phone'];
    $bio = $_POST['bio'];
$adresse=$_POST["adresse"];
    $update_profile = $pdo -> prepare("UPDATE users SET nom=?, prenom=?, numero_telephone=?, description=?,adresse=? WHERE id=?");
    $update_profile -> execute([$nom, $prenom, $phone, $bio,$adresse, $id]);
    header("location: index.php?route=profile");
}

$publication = $pdo -> prepare("SELECT * FROM publications WHERE userid=?");
$publication -> execute([$id]);
$publications = $publication -> fetchAll();

// Récupérer tous les utilisateurs (amis)
$amis = $pdo -> prepare("SELECT id, nom, prenom, photo_profile,email FROM users WHERE id != ?");
$amis -> execute([$id]);
$list_amis = $amis -> fetchAll();
 }
?>