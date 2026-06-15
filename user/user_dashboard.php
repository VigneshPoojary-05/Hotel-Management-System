<?php session_start(); if(!isset($_SESSION["user_id"])){ echo"<script>alert('Please Login First');</script>"; echo"<script>window.location.href='../public/login.php';</script>"; exit(); } ?>
<html>
<head>
<title>Hotel Booking - User Dashboard</title>
<link rel="stylesheet" href="../css/user.css">
</head>
<body>

<nav class="navbar">
	<a href="user_dashboard.php" class="navbar-brand">&#127970; HotelMS</a>
	<div class="navbar-right">
		<span class="user-name">&#128100; <?php echo $_SESSION["user_name"]; ?></span>
		<a href="user_rooms.php"    class="nav-link">Available Rooms</a>
		<a href="user_bookings.php" class="nav-link">My Bookings</a>
		<a href="../public/logout.php" class="nav-link-danger">Logout</a>
	</div>
</nav>

<div class="page-wrapper">

	<p class="page-title">Welcome, <?php echo $_SESSION["user_name"]; ?>!</p>

	<?php
		$cn   = @mysqli_connect("localhost","root","","hotel");
		$uid  = $_SESSION["user_id"];

		$active = mysqli_num_rows(mysqli_query($cn,"select * from bookings where uid=".$uid." and status='active'"));
		$past   = mysqli_num_rows(mysqli_query($cn,"select * from bookings where uid=".$uid." and status='completed'"));
		$avail  = mysqli_num_rows(mysqli_query($cn,"select * from room where status='available'"));
	?>
	<div class="stat-row">
		<div class="stat-card">
			<p class="stat-label">Active Bookings</p>
			<p class="stat-number"><?php echo $active; ?></p>
		</div>
		<div class="stat-card green">
			<p class="stat-label">Past Stays</p>
			<p class="stat-number"><?php echo $past; ?></p>
		</div>
		<div class="stat-card yellow">
			<p class="stat-label">Rooms Available</p>
			<p class="stat-number"><?php echo $avail; ?></p>
		</div>
	</div>

	<div class="card">
		<div class="card-header-row">
			<p class="card-title" style="margin-bottom:0;border:none;padding:0;">My Recent Bookings</p>
			<a href="user_bookings.php" class="btn btn-blue btn-sm">View All</a>
		</div>

		<?php
			$qry = "select b.bid, b.rid, r.rtype, b.checkin, b.status
			        from bookings b join room r on b.rid=r.rid
			        where b.uid=".$uid." order by b.bid desc limit 5";
			$rs  = mysqli_query($cn,$qry);
			$rc  = mysqli_num_rows($rs);

			if($rc != 0)
			{
				echo"<div class='table-wrapper'>";
				echo"<table>";
				echo"<tr>";
				echo"<th>Booking #</th>";
				echo"<th>Room</th>";
				echo"<th>Room Type</th>";
				echo"<th>Check-In Date</th>";
				echo"<th>Status</th>";
				echo"</tr>";

				while($r = mysqli_fetch_array($rs))
				{
					$status = ($r[4] == 'active') ? "Active" : "Completed";
					$cls    = ($r[4] == 'active') ? "status-active" : "status-completed";

					echo"<tr>";
					echo"<td>".$r[0]."</td>";
					echo"<td>Room ".$r[1]."</td>";
					echo"<td>".$r[2]."</td>";
					echo"<td>".$r[3]."</td>";
					echo"<td class='".$cls."'>".$status."</td>";
					echo"</tr>";
				}

				echo"</table>";
				echo"</div>";
			}
			else
			{
				echo"<p class='no-records'>No bookings yet. <a href='user_rooms.php'>Book a room</a></p>";
			}
		?>
	</div>

</div>

</body>
</html>
