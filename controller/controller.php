<?php 
function signup(){
    include("./model/signup.php");
    include("./view/signup.php");
}

function publication(){
    include("./model/publication.php");
    include("./view/publication.php");
}
function home(){
    include("view/home.php");
}

function login(){
    include("./model/login.php");
    include("./view/login.php");
}

function profile(){
    include("./model/profile.php");
    include("./view/profile.php");
}

function chat(){
    include("./model/message.php");
    include("./view/message.php");
}

function notification(){
    include("./model/notification.php");
    include("./view/notification.php");
}

function deconnexion(){
    include("./model/deconnexion.php");
}

function parametre(){
    include("./model/parametre.php");
    include("./view/setting.php");
}
?>