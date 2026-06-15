<?php session_start(); if(!isset($_SESSION["admin_id"])){ echo"<script>alert('Please Login First');</script>"; echo"<script>window.location.href='../public/login.php';</script>"; exit(); } ?>
<html>
<head>
<title>Hotel Booking - Check In / Out</title>
<link rel="stylesheet" href="../css/admin.css">
</head>
<body>

<nav class="navbar">
	<a href="admin_dashboard.php" class="navbar-brand">&#127970; HotelMS <span>Admin</span></a>
	<div class="navbar-right">
		<span class="admin-name">&#128737; <?php echo $_SESSION["admin_name"]; ?></span>
		<a href="admin_dashboard.php" class="nav-link">Dashboard</a>
		<a href="room.php"            class="nav-link">Manage Rooms</a>
		<a href="bookings.php"        class="nav-link">Bookings</a>
		<a href="../public/logout.php" class="nav-link-danger">Logout</a>
	</div>
</nav>

<div class="page-wrapper">

	<p class="page-title">Check In &amp; Check Out</p>

	<div class="card">
		<p class="card-title">Enter Room Number</p>
		<form method="POST" action="">
			<div class="form-row">
				<div class="form-group">
					<label>Room Number</label>
					<input type="text" name="rid" placeholder="e.g. 101">
				</div>
				<div class="form-group">
					<label>&nbsp;</label>
					<button type="submit" name="checkin"  class="btn btn-green">CHECK-IN</button>
					&nbsp;
					<button type="submit" name="checkout" class="btn btn-orange">CHECK-OUT</button>
				</div>
			</div>
		</form>
	</div>

	<div class="card">
		<p class="card-title">Room Status</p>
		<?php require"roomDisplay.php"; ?>
	</div>

</div>

</body>
</html>

<?php

	function exist($rid)
	{
		$cn  = @mysqli_connect("localhost","root","","hotel");
		$qry = "select * from room where rid=".$rid."";
		$rs  = mysqli_query($cn,$qry);
		$rc  = mysqli_num_rows($rs);
		if($rc != 0)
		{
			return 1;
		}
		else
		{
			return 0;
		}
	}


	if(isset($_POST["checkin"]))
	{
		$rid = trim($_POST["rid"]);

		if(empty($rid))
		{
			echo"<script>alert('Room Number Required');</script>";
			echo"<script>window.location.href='check.php';</script>";
		}
		else
		{
			if(exist($rid))
			{
				$cn  = @mysqli_connect("localhost","root","","hotel");
				$qry = "select * from room where rid=".$rid." and status='available'";
				$rs  = mysqli_query($cn,$qry);
				$rc  = mysqli_num_rows($rs);
				if($rc != 0)
				{
					$upqry = "update room set status='booked' where rid=".$rid."";
					$uprs  = mysqli_query($cn,$upqry);
					if($uprs)
					{
						echo"<script>alert('Room Booked Successfully!!');</script>";
						echo"<script>window.location.href='check.php';</script>";
					}
				}
				else
				{
					echo"<script>alert('Room Already Booked');</script>";
					echo"<script>window.location.href='check.php';</script>";
				}
			}
			else
			{
				echo"<script>alert('Room Number Does Not Exist');</script>";
				echo"<script>window.location.href='check.php';</script>";
			}
		}
	}
	elseif(isset($_POST["checkout"]))
	{
		$rid = trim($_POST["rid"]);

		if(empty($rid))
		{
			echo"<script>alert('Room Number Required');</script>";
			echo"<script>window.location.href='check.php';</script>";
		}
		else
		{
			if(exist($rid))
			{
				$cn  = @mysqli_connect("localhost","root","","hotel");
				$qry = "select * from room where rid=".$rid." and status='booked'";
				$rs  = mysqli_query($cn,$qry);
				$rc  = mysqli_num_rows($rs);
				if($rc != 0)
				{
					$upqry = "update room set status='available' where rid=".$rid."";
					$uprs  = mysqli_query($cn,$upqry);
					if($uprs)
					{
						$bqry = "update bookings set status='completed', checkout=CURDATE() where rid=".$rid." and status='active'";
						mysqli_query($cn,$bqry);

						echo"<script>alert('Room Checked Out - Now Available');</script>";
						echo"<script>window.location.href='check.php';</script>";
					}
				}
				else
				{
					echo"<script>alert('Room Is Not Currently Booked');</script>";
					echo"<script>window.location.href='check.php';</script>";
				}
			}
			else
			{
				echo"<script>alert('Room Number Does Not Exist');</script>";
				echo"<script>window.location.href='check.php';</script>";
			}
		}
	}

?>
