<?php
include("config.php");
session_start();

@$id = $_SESSION['id'];
@$receiver_id = $_GET['id'];
if (isset($_SESSION['id'])) {
    

$select_user = $pdo -> prepare("SELECT * FROM users WHERE id = ?");
$select_user -> execute([$id]);
$select_users = $select_user -> fetch();

$affiche=$pdo->prepare("SELECT * FROM users WHERE id= ?" );
$affiche->execute([$id]);
$affiches=$affiche->fetch();

$contact = $pdo -> prepare("SELECT * FROM users where id!=$id");
$contact-> execute();
$contacts = $contact -> fetchAll();


$receivers = $pdo -> prepare("SELECT * FROM users where id=?");
$receivers -> execute([$receiver_id]);
$receiver = $receivers -> fetch();


$select_chat = $pdo -> prepare("SELECT * FROM message WHERE (user_id = ? AND receiver_id = ?) OR (user_id = ? AND receiver_id = ?) ORDER BY sms_date ASC");
$select_chat -> execute([$id, $receiver_id, $receiver_id, $id]);
$select_chats = $select_chat -> fetchAll();

if (isset($_POST['envoyer'])) {
    $message = $_POST['message'];
// $date=date('Y-M-D');
$temps=date('H:i:s');
    $insert_chat = $pdo -> prepare("INSERT INTO message(user_id,receiver_id,contents,time) VALUES (?,?,?,?)");
    $insert_chat->execute([$id,$receiver_id,$message,$temps]);

    $show_id = $pdo -> prepare("SELECT * FROM notification");
    $show_id -> execute();
    $show = $show_id -> fetchAll();

    @$user_id = $show['user_id'];


  // 
$notif=$receiver ["nom"];
  
    $insert_notif = $pdo -> prepare("INSERT INTO notification(user_id,notif_title,notif_content) VALUES(?,'Message',?)");
    $insert_notif -> execute([$id,"Vous avez recu un message de $notif"]);
    
    header("location: index.php?route=message&id=$receiver_id");
    
}



}else{
    header("location:index.php?route=home");
}


?>