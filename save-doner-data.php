<?php

include("admin/includes/connection.php");
session_start();
$donername=$_POST['donername'];
$bloodgroup=$_POST['bloodgroup'];
$donerage=$_POST['donerage'];
$donergender=$_POST['donergender'];
$doneremail=$_POST['doneremail'];
$donerphone=$_POST['donerphone'];
$doneraddress=$_POST['doneraddress'];


$query="INSERT into doners (doner_name,doner_blood_group,doner_age,doner_gender,doner_email,doner_phone,doner_address) values ('$donername','$bloodgroup','$donerage','$donergender','$doneremail','$donerphone','$doneraddress')";
$result=mysqli_query($connection,$query); // to run the above query

if($result){
	$_SESSION['message']="success-doner";
	header("Location: donate.php");
}else{
	$_SESSION['message']="error-doner";
	header("Location: donate.php");
}
?>