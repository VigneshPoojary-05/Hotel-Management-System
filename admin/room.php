<?php session_start(); if(!isset($_SESSION["admin_id"])){ echo"<script>alert('Please Login First');</script>"; echo"<script>window.location.href='../public/login.php';</script>"; exit(); } ?>
<html>
<head>
<title>Hotel Booking - Manage Rooms</title>
<link rel="stylesheet" href="../css/admin.css">
</head>
<body>

<nav class="navbar">
	<a href="admin_dashboard.php" class="navbar-brand">&#127970; HotelMS <span>Admin</span></a>
	<div class="navbar-right">
		<span class="admin-name">&#128737; <?php echo $_SESSION["admin_name"]; ?></span>
		<a href="admin_dashboard.php" class="nav-link">Dashboard</a>
		<a href="check.php"           class="nav-link">Check In/Out</a>
		<a href="bookings.php"        class="nav-link">Bookings</a>
		<a href="../public/logout.php" class="nav-link-danger">Logout</a>
	</div>
</nav>

<div class="page-wrapper">

	<p class="page-title">Manage Rooms</p>

	<!-- Add Room Form -->
	<div class="card">
		<p class="card-title">Add New Room</p>
		<form method="POST" action="">
			<div class="form-row">
				<div class="form-group">
					<label>Room Number</label>
					<input type="number" name="rid" placeholder="e.g. 101">
				</div>
				<div class="form-group">
					<label>Room Type</label>
					<select name="rtype">
						<option value="">-- Select --</option>
						<option value="Single Semi">Single Semi</option>
						<option value="Single Deluxe">Single Deluxe</option>
						<option value="Double Semi">Double Semi</option>
						<option value="Double Deluxe">Double Deluxe</option>
					</select>
				</div>
				<div class="form-group">
					<label>Capacity</label>
					<input type="number" name="cap" placeholder="e.g. 2">
				</div>
				<div class="form-group">
					<label>Price / Night (Rs.)</label>
					<input type="number" name="price" placeholder="e.g. 1200" value="0">
				</div>
				<div class="form-group">
					<label>&nbsp;</label>
					<button type="submit" name="btn_add" class="btn btn-blue">Add Room</button>
				</div>
			</div>
		</form>
	</div>

	<!-- All Rooms Table -->
	<div class="card">
		<div class="card-header-row">
			<p class="card-title" style="margin-bottom:0;border:none;padding:0;">All Rooms</p>
			<a href="check.php" class="btn btn-green">Check In / Out</a>
		</div>
		<?php require"roomDisplay.php"; ?>
	</div>

</div>

</body>
</html>

<?php

	if(isset($_POST["btn_add"]))
	{
		$rid   = trim($_POST["rid"]);
		$rtype = trim($_POST["rtype"]);
		$cap   = trim($_POST["cap"]);
		$price = trim($_POST["price"]);

		$errors = array();

		if(empty($rid))
		{
			$errors[] = "Room Number Required";
		}
		if(empty($rtype))
		{
			$errors[] = "Room Type Required";
		}
		if(empty($cap))
		{
			$errors[] = "Room Capacity Required";
		}

		if(empty($errors))
		{
			$cn  = @mysqli_connect("localhost","root","","hotel");
			$chk = "select * from room where rid=".$rid."";
			$ers = mysqli_query($cn,$chk);
			$rc  = mysqli_num_rows($ers);
			if($rc == 0)
			{
				$qry = "insert into room(rid,rtype,cap,price) values(".$rid.",'".$rtype."',".$cap.",".$price.")";
				$rs  = mysqli_query($cn,$qry);
				if($rs)
				{
					echo"<script>alert('Room Added Successfully!!');</script>";
					echo"<script>window.location.href='room.php';</script>";
				}
			}
			else
			{
				echo"<script>alert('Room Number Already Exists');</script>";
				echo"<script>window.location.href='room.php';</script>";
			}
		}
		else
		{
			$msg = "";
			foreach($errors as $er)
				$msg = $msg."\n".$er;
			echo"<script>alert('$msg');</script>";
			echo"<script>window.location.href='room.php';</script>";
		}
	}

?>
