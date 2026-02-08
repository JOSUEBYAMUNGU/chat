<?php
session_start();
$session["id"]='';
session_destroy();
header("location:index.php?route=home")


?>
