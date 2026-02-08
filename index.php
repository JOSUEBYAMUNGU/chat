<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="./view/css/style.css"> 
</head>
<body>
 <?php
include("./controller/controller.php");

if(isset($_GET['route'])){
    if($_GET['route'] == 'signup'){
        signup();
    }

    elseif($_GET['route'] == 'home'){
        home();
    }

    elseif($_GET['route'] == 'publication'){
        publication();
    }
    elseif($_GET['route'] == 'login'){
        login();
    }
    elseif($_GET['route'] == 'profile'){
        profile();
    }
    elseif($_GET['route'] == 'message'){
        chat();
    }
    elseif($_GET['route'] == 'notification'){
        notification();
    }
    elseif($_GET['route'] == 'deconnexion'){
        deconnexion();
    }

}else{
    home();
}


?>   
<script src="./view/js/script.js"></script>
</body>
</html>


