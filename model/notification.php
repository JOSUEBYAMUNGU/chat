<?php 
session_start();
include("config.php");
@$id = $_SESSION['id'];

if (isset($_SESSION['id'])) {
  
$profile = $pdo->prepare("SELECT * FROM users WHERE id=?");
$profile->execute([$id]);
$utilisateur = $profile->fetch();



$show_id = $pdo -> prepare("SELECT * FROM notification");
$show_id -> execute();
$show = $show_id -> fetchAll();

$show['user_id'] = [''];
@$user_id = $show['user_id'];

$select_notif = $pdo -> prepare("SELECT  * FROM notification WHERE user_id=?");
$select_notif -> execute([$id]);
$select_notifs = $select_notif -> fetchAll();
}else {
  header("location:index.php?route=home");
}



?>