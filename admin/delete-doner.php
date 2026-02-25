<?php
include("includes/connection.php");
session_start();

$id=$_GET['id'];


$query="DELETE from doners  where doner_id='$id'";


$result=mysqli_query($connection,$query); // to run the above query

if($result){

	$_SESSION['message']="success-delete";
	header("Location: donor-list.php");

}else{
	
	$_SESSION['message']="error";
	header("Location: donor-list.php");
}


?>