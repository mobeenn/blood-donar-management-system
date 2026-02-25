<?php
include('admin/includes/connection.php');
?>
<!DOCTYPE html>
<html lang="zxx">
<head>
	<title>Blood Bank Donar Management System | Blood Donor List </title>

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

	<div class="agileits-contact py-5">
		<div class="py-xl-5 py-lg-3">
			<div class="w3ls-titles text-center mb-5">
				<h3 class="title">Blood Donors</h3>
				<span>
					<i class="fas fa-user-md"></i>
				</span>
				<p class="text-success mt-2">Looking for a doner? Get the information of doners and conatct them directly.</p>
			</div>
			<div class="container">
				<div class="row mt-5">
					<?php
						$query = "SELECT * from doners where status=1  order by doner_id DESC";
						$doners_list=mysqli_query($connection,$query);
						while($doner=mysqli_fetch_assoc($doners_list)){
					?>
					<div class="col-md-4">
						<div class="card mt-3 mb-3">
						  <div class="card-body">
						    <h5 class="card-title"><?php echo $doner['doner_name']; ?></h5>
						    <div class="row mb-2">
						    	<h6 class="col-md-6">Gender: <?php echo $doner['doner_gender']; ?></h6>
						    	<h6 class="col-md-6">Age: <?php echo $doner['doner_age']; ?></h6>
						    </div>
						    <a class="btn btn-primary" style="color:#fff" href="doner-details.php?doner=<?php echo $doner['doner_id'];?>">Request</a>
						  </div>
						</div>
					</div>
					<?php } ?>
				</div>
			</div>
		</div>
	</div>
	<?php include('includes/footer.php');?>
	<script src="js/jquery-2.2.3.min.js"></script>
	<script src="js/responsiveslides.min.js"></script>
	<script src="js/bootstrap.js"></script>
</body>
</html>