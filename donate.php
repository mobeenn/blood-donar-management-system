<?php
include('admin/includes/connection.php');
?>
<!DOCTYPE html>
<html lang="zxx">
<head>
	<title>Blood Donar Management System | Donate</title>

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

<body style="background-image: url('./images/bg-1.jpg') ;">
	<?php include('includes/header.php');?>
<div class="container" >
	<div class="containter mt-4 mb-4">
		<div class="w3ls-titles text-center mt-5">
				<h3 class="title">Doner Information</h3>
				<span>
					<i class="fas fa-user"></i>
				</span>
			</div>
		<div class="row">
			<div class="col-md-3"></div>
			<div class="col-md-6">
				<?php
				if(isset($_SESSION['message']) and $_SESSION['message']=='success-doner')
					echo "<div class='alert alert-success'>You'll be added as doner with us after admin approval. 
				Thank you for your contribution to save lives.</div>";
				else if(isset($_SESSION['message']) and $_SESSION['message']=='error-doner')
					echo "<div class='alert alert-danger'>There is some error. Please try again.</div>";
				$_SESSION['message']='';
				?>
				<form method="post" action="save-doner-data.php" class="form">
					<label  class="text-uppercase text-sm">Full Name</label>
					<input type="text" name="donername" class="form-control mb" required>
					<label class="text-uppercase text-sm">Blood Group</label>
					<select name="bloodgroup" class="form-control" required>
						<option value="">Choose your blood group</option>
						<option value="A">A</option>
						<option value="A-">A-</option>
						<option value="B+">B+</option>
						<option value="B">B</option>
						<option value="O+">O</option>
						<option value="O-">O-</option>
					</select>
					<label class="text-uppercase text-sm">Gender</label>
					<select name="donergender" class="form-control" required>
						<option value="Male" selected>Male</option>
						<option value="Female">Female</option>
					</select>
					<label class="text-uppercase text-sm">Age</label>
					<input type="number" name="donerage" class="form-control mb" required>
					<label class="text-uppercase text-sm">Email</label>
					<input type="email" name="doneremail" class="form-control mb" required>
					<label class="text-uppercase text-sm">Phone</label>
					<input type="text" name="donerphone" class="form-control mb" required>
					<label class="text-uppercase text-sm">Address</label>
					<textarea name="doneraddress" class="form-control" required></textarea>
					<button class="btn btn-primary btn-block" name="login" type="submit">Ready to Donate</button>
				</form>
			</div>
			<div class="col-md-3"></div>
		</div>
	</div>
</div>
	<?php include('includes/footer.php');?>

	<script src="js/jquery-2.2.3.min.js"></script>
	<script src="js/bootstrap.js"></script>
</body>
</html>