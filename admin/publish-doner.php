<?php
include("includes/connection.php");
session_start();

$id=$_GET['id'];


$query="UPDATE doners set status='1'  where doner_id='$id'";


$result=mysqli_query($connection,$query); // to run the above query

if($result){
	// if query runs
	$_SESSION['message']="success-publish";
	header("Location: donor-list.php");

}else{
	// if query error
	$_SESSION['message']="error";
	header("Location: donor-list.php");
}


?>