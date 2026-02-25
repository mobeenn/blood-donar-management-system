<?php
include('admin/includes/connection.php');
?>
<!DOCTYPE html>
<html lang="zxx">

<head>
	<title>Blood Bank Donar Management System | Home Page</title>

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

	<div class="container-fluid banner-top1">
		<div class="banner-info_agile_w3ls">
			<div class="container text-center">
				<h3>Let's Donate Our Blood
					<span> To Save Lives</span>
				</h3>
			</div>
		</div>

		

	</div>

<div class="container">
	<div class="mt-5">
		<h4 class="doner-head">Our Doners</h4>
		<p class="doner-para">Need blood urgently? contact our doners.</p>
	</div>
	<div class="row mt-5">
		<?php
			$query = "SELECT * from doners where status=1 order by rand() limit 9";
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

	<!-- banner bottom -->
	<div class="banner-bottom py-5">
		<div class="d-flex container py-xl-3 py-lg-3">
			<div class="banner-left-bottom-w3ls offset-lg-2 offset-md-1">
				<h3 class="text-danger my-3">Become a Doner?</h3>
				<b class="text-warning">Register with us and save lives. Your single drop is important for someone in this world.</b>
			</div>
			<div class="button">
				<a href="donate.php" class="bg-danger w3ls-button-agile">Donate Now
					<i class="fas fa-hand-point-right"></i>
				</a>
			</div>
		</div>
	</div>
	<!-- //banner bottom -->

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