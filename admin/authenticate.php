<?php
$u_name=$_POST['username'];
$u_password=$_POST['password'];
include("includes/connection.php");

$query="SELECT * from tbladmin where UserName='$u_name' and Password='$u_password'";


$result=mysqli_query($connection,$query); // to run the above query

if($result){
	// agr query thek run ho gei to check krain k query ny record return kea ya nhe
	$rows=mysqli_num_rows($result);
	if($rows>0){
		// user info is correct and let's login to dashboard
		$user_data=mysqli_fetch_assoc($result); // return data from your query in array format
		session_start();
		$_SESSION['logged_in_user_id']=$user_data['ID'];

		header("Location: dashboard.php");
	}else{
		// user info is wrong, go back to login page
		header("Location: index.php");
	}
}else{
	// agr query ma issue ha or query run nh hoi
	echo "query issue";
}

?>