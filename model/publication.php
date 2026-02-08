<?php
session_start();
include("config.php");

@$id=$_SESSION["id"];

if (!isset($_SESSION["id"])) {
 header("location:index.php?route=home");
}else{

$affiche=$pdo->prepare("SELECT * FROM users WHERE id= ?" );
$affiche->execute([$id]);
$affiches=$affiche->fetch();
//affichage publication
$public=$pdo->prepare("SELECT publications.titre AS pb_titre, publications.contenu AS pb_contenu, publications.image AS pb_image, publications.time AS pb_time,users.nom AS user_name, users.prenom AS user_prenom from publications INNER JOIN users where publications.userid = users.id order by pb_time desc");
$public->execute();

$publi=$public->fetchAll(PDO::FETCH_ASSOC);

// publication


if (isset($_POST["submit"])) {
$titre=htmlspecialchars($_POST["titre"]) ;
$contenu= htmlspecialchars($_POST["contenu"]);
@$pic= $_FILES["pic"]["name"];
@$pictmp= $_FILES["pic"]["tmp_name"];
$dossier="./view/upload/".$pic;


if (!empty($titre) || !empty($contenu)) {
 
  if (move_uploaded_file("$pictmp","$dossier") ) {
    chmod("$dossier",0600);

    $pub=$pdo->prepare("INSERT INTO publications (titre,contenu,image,userid) values (?,?,?,?)");
$pub->execute([$titre,$contenu,$dossier,$id]);



header("location:index.php?route=publication");
    
  }

}else {
  $erreur="veiller remplir le champs titre et contenu de votre publication";
}

}

 }

?>