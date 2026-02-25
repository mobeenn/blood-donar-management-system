<?php
session_start(); 

unset($_SESSION['logged_in_user_id']);
session_destroy(); // destroy session
header("location:index.php"); 
?>

