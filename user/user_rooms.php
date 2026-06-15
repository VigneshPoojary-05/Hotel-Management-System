<?php session_start(); if(!isset($_SESSION["user_id"])){ echo"<script>alert('Please Login First');</script>"; echo"<script>window.location.href='../public/login.php';</script>"; exit(); } ?>
<html>
<head>
<title>Hotel Booking - Available Rooms</title>
<link rel="stylesheet" href="../css/user.css">
</head>
<body>

<nav class="navbar">
	<a href="user_dashboard.php" class="navbar-brand">&#127970; HotelMS</a>
	<div class="navbar-right">
		<span class="user-name">&#128100; <?php echo $_SESSION["user_name"]; ?></span>
		<a href="user_dashboard.php" class="nav-link">Dashboard</a>
		<a href="user_bookings.php"  class="nav-link">My Bookings</a>
		<a href="../public/logout.php" class="nav-link-danger">Logout</a>
	</div>
</nav>

<div class="page-wrapper">

	<p class="page-title">Available Rooms</p>

	<div class="room-grid">
	<?php
		$cn  = @mysqli_connect("localhost","root","","hotel");
		$qry = "select * from room order by status asc, rid asc";
		$rs  = mysqli_query($cn,$qry);
		$rc  = mysqli_num_rows($rs);

		if($rc != 0)
		{
			while($r = mysqli_fetch_array($rs))
			{
				$price = ($r[3] > 0) ? "Rs.".$r[3]."/night" : "";

				if($r[4] == 'available')
				{
					echo"<div class='room-card'>";
					echo"<div class='room-icon'>&#127968;</div>";
					echo"<h4>Room ".$r[0]."</h4>";
					echo"<p>".$r[1]."</p>";
					echo"<p>Capacity: ".$r[2]."</p>";
					if($price) echo"<p class='price'>".$price."</p>";
					echo"<a href='user_rooms.php?book=".$r[0]."'
					        class='btn btn-green btn-sm'
					        onclick=\"return confirm('Book Room ".$r[0]." starting today?')\">Book Now</a>";
					echo"</div>";
				}
				else
				{
					echo"<div class='room-card occupied'>";
					echo"<div class='room-icon'>&#128682;</div>";
					echo"<h4>Room ".$r[0]."</h4>";
					echo"<p>".$r[1]."</p>";
					echo"<p>Capacity: ".$r[2]."</p>";
					if($price) echo"<p class='price'>".$price."</p>";
					echo"<p style='color:#d63031;font-weight:600;font-size:.85rem;'>Occupied</p>";
					echo"</div>";
				}
			}
		}
		else
		{
			echo"<p class='no-records'>No rooms found.</p>";
		}
	?>
	</div>

</div>

</body>
</html>

<?php

	if(isset($_GET["book"]))
	{
		$rid = (int)$_GET["book"];
		$uid = $_SESSION["user_id"];

		$cn  = @mysqli_connect("localhost","root","","hotel");

		$qry = "select * from room where rid=".$rid." and status='available'";
		$rs  = mysqli_query($cn,$qry);
		$rc  = mysqli_num_rows($rs);
		if($rc != 0)
		{
			$dup = "select * from bookings where uid=".$uid." and rid=".$rid." and status='active'";
			$drs = mysqli_query($cn,$dup);
			$drc = mysqli_num_rows($drs);
			if($drc == 0)
			{
				$bqry = "insert into bookings(uid,rid,checkin) values(".$uid.",".$rid.",CURDATE())";
				$brs  = mysqli_query($cn,$bqry);
				if($brs)
				{
					$uqry = "update room set status='booked' where rid=".$rid."";
					mysqli_query($cn,$uqry);

					echo"<script>alert('Room ".$rid." Booked Successfully!!');</script>";
					echo"<script>window.location.href='user_bookings.php';</script>";
				}
			}
			else
			{
				echo"<script>alert('You Already Have An Active Booking For This Room');</script>";
				echo"<script>window.location.href='user_rooms.php';</script>";
			}
		}
		else
		{
			echo"<script>alert('Room No Longer Available');</script>";
			echo"<script>window.location.href='user_rooms.php';</script>";
		}
	}

?>
