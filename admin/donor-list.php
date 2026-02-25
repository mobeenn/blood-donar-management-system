<?php
session_start();
if(isset($_SESSION['logged_in_user_id']) and $_SESSION['logged_in_user_id']!=''){
	include("includes/connection.php");
?>
<!doctype html>
<html lang="en" class="no-js">
<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1">
	<meta name="description" content="">
	<meta name="author" content="">
	<meta name="theme-color" content="#3e454c">
	<title>BBDMS | Donor List  </title>

	<!-- Font awesome -->
	<link rel="stylesheet" href="css/font-awesome.min.css">
	<!-- Sandstone Bootstrap CSS -->
	<link rel="stylesheet" href="css/bootstrap.min.css">
	<!-- Bootstrap Datatables -->
	<link rel="stylesheet" href="css/dataTables.bootstrap.min.css">
	<!-- Bootstrap social button library -->
	<link rel="stylesheet" href="css/bootstrap-social.css">
	<!-- Bootstrap select -->
	<link rel="stylesheet" href="css/bootstrap-select.css">
	<!-- Bootstrap file input -->
	<link rel="stylesheet" href="css/fileinput.min.css">
	<!-- Awesome Bootstrap checkbox -->
	<link rel="stylesheet" href="css/awesome-bootstrap-checkbox.css">
	<!-- Admin Stye -->
	<link rel="stylesheet" href="css/style.css">

</head>

<body>
	<?php include('includes/header.php');?>

	<div class="ts-main-content">
		<?php include('includes/leftbar.php');?>
		<div class="content-wrapper">
			<div class="container-fluid">
				<div class="row">
					<div class="col-md-12">
						<?php
						if(isset($_SESSION['message']) and $_SESSION['message']=='success-publish')
							echo "<div class='alert alert-success'>Doner has been published successfully.</div>";
						else if(isset($_SESSION['message']) and $_SESSION['message']=='success-delete')
							echo "<div class='alert alert-success'>Doner has been deleted successfully.</div>";
						else if(isset($_SESSION['message']) and $_SESSION['message']=='error')
							echo "<div class='alert alert-danger'>There is some error. Please try again.</div>";
						$_SESSION['message']='';
						?>
						<h2 class="page-title">Donors List</h2>
						<!-- Zero Configuration Table -->
						<div class="panel panel-default">
							<div class="panel-heading">Donors Info</div>
							<div class="panel-body">
								<table class="display table table-striped table-bordered table-hover" cellspacing="0" width="100%">
									<thead>
										<tr>
											<th>Doner Name</th>
											<th>Mobile No</th>
											<th>Email</th>
											<th>Age</th>
											<th>Gender</th>
											<th>Blood Group</th>
											<th>address</th>
											<th>Status</th>
											<th>action </th>
										</tr>
									</thead>
									<tbody>
									<?php
									$query = "SELECT * from doners order by doner_id DESC";
									$doners_list=mysqli_query($connection,$query);
									while($doner=mysqli_fetch_assoc($doners_list)){
									?>
									<tr>
										<td><?php echo $doner['doner_name']; ?></td>
										<td><?php echo $doner['doner_phone']; ?></td>
										<td><?php echo $doner['doner_email']; ?></td>
										<td><?php echo $doner['doner_age']; ?></td>
										<td><?php echo $doner['doner_gender']; ?></td>
										<td><?php echo $doner['doner_blood_group']; ?></td>
										<td><?php echo $doner['doner_address']; ?></td>
										<td><?php
											if($doner['status']=='0')
												echo "Pending";
											else echo "Active";
										 ?></td>
										<td>
											<a href="publish-doner.php?id=<?php echo $doner['doner_id']; ?>" onclick="return confirm('Do you really want to Public this donor?')" class="btn btn-primary"> Publish</a>

											<a href="delete-doner.php?id=<?php echo $doner['doner_id']; ?>" onclick="return confirm('Do you really want to delete this record')" class="btn btn-danger" style="margin-top:1%;"> Delete</a>
										</td>
									</tr>
										<?php } ?>
									</tbody>
								</table>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

	<!-- Loading Scripts -->
	<script src="js/jquery.min.js"></script>
	<script src="js/bootstrap.min.js"></script>
	<script src="js/main.js"></script>
</body>
</html>
<?php } ?>
