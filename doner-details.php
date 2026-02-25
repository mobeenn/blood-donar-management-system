<?php
include('admin/includes/connection.php');
$id=$_GET['doner'];
?>
<!DOCTYPE html>
<html lang="zxx">
<head>
	<title>Blood Bank Donar Management System | Doner Details</title>
	<!-- Custom-Files -->
	<link rel="stylesheet" href="css/bootstrap.css">
	<!-- Bootstrap-Core-CSS -->
	<link rel="stylesheet" href="css/style.css" type="text/css" media="all" />
	<!-- Style-CSS -->
	<link rel="stylesheet" href="css/fontawesome-all.css">
	<!-- Font-Awesome-Icons-CSS -->
	<!-- //Custom-Files -->

	<!-- Web-Fonts -->
	<link href="//fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i,800,800i&amp;subset=cyrillic,cyrillic-ext,greek,greek-ext,latin-ext,vietnamese"
	    rel="stylesheet">
	<link href="//fonts.googleapis.com/css?family=Roboto+Condensed:300,300i,400,400i,700,700i&amp;subset=cyrillic,cyrillic-ext,greek,greek-ext,latin-ext,vietnamese"
	    rel="stylesheet">
	<!-- //Web-Fonts -->

</head>

<body>
	<?php include('includes/header.php');?>
	<div class="container">
		<div class="row mt-5 mb-5">
			<div class="col-md-3"></div>
			<div class="col-md-6">
				<?php
					$query = "SELECT * from doners where doner_id='$id'";
					$doner_details=mysqli_query($connection,$query);
					$doner=mysqli_fetch_assoc($doner_details);
				?>
				<div class="card">
				  <div class="card-body">
				    <h5 class="card-title text-center">Doner Details</h5>
				    <table class="table">
				    	<tr>
						    <td><i class="fa fa-user pr-2 site-icon"></i><?php echo $doner['doner_name']; ?></td>
						    <td><i class="fa fa-check-circle pr-2 site-icon"></i><?php echo $doner['doner_gender']; ?></td>
						</tr>
						<tr>
						    <td><i class="fa fa-clock pr-2 site-icon"></i><?php echo $doner['doner_age']; ?> Years</td>
						    <td><i class="fa fa-raindrops pr-2 site-icon"></i><?php echo $doner['doner_blood_group']; ?></td>
						</tr>
						<tr>
						    <td><i class="fa fa-envelope pr-2 site-icon"></i><?php echo $doner['doner_email']; ?></td>
						    <td><i class="fa fa-phone pr-2 site-icon"></i><?php echo $doner['doner_phone']; ?></td>
						</tr>
						<tr>
						    <td colspan="2"><i class="fa fa-address-card pr-2 site-icon"></i><?php echo $doner['doner_address']; ?></td>
						</tr>
					</table>
					<p class="text-info">Call or email this doner to cotact for blood donation.</p>
				  </div>
				</div>
			</div>
			<div class="col-md-3"></div>
		</div>
	</div>

	<!-- footer -->
	<?php include('includes/footer.php');?>


	<!-- Js files -->
	<!-- JavaScript -->
	<script src="js/jquery-2.2.3.min.js"></script>
	<!-- Default-JavaScript-File -->

	<script src="js/bootstrap.js"></script>
	<!-- Necessary-JavaScript-File-For-Bootstrap -->

	<!-- //Js files -->

</body>

</html>