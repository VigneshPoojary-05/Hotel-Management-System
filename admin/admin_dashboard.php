<?php session_start(); if(!isset($_SESSION["admin_id"])){ echo"<script>alert('Please Login First');</script>"; echo"<script>window.location.href='../public/login.php';</script>"; exit(); } ?>
<html>
<head>
<title>Hotel Booking - Admin Dashboard</title>
<link rel="stylesheet" href="../css/admin.css">
</head>
<body>

<nav class="navbar">
	<a href="admin_dashboard.php" class="navbar-brand">&#127970; HotelMS <span>Admin</span></a>
	<div class="navbar-right">
		<span class="admin-name">&#128737; <?php echo $_SESSION["admin_name"]; ?></span>
		<a href="room.php"     class="nav-link">Rooms</a>
		<a href="check.php"    class="nav-link">Check In/Out</a>
		<a href="bookings.php" class="nav-link">Bookings</a>
		<a href="../public/logout.php" class="nav-link-danger">Logout</a>
	</div>
</nav>

<div class="page-wrapper">

	<p class="page-title">Dashboard</p>

	<?php
		$cn     = @mysqli_connect("localhost","root","","hotel");
		$total  = mysqli_num_rows(mysqli_query($cn,"select * from room"));
		$avail  = mysqli_num_rows(mysqli_query($cn,"select * from room where status='available'"));
		$booked = mysqli_num_rows(mysqli_query($cn,"select * from room where status='booked'"));
		$users  = mysqli_num_rows(mysqli_query($cn,"select * from users"));
	?>
	<div class="stat-row">
		<div class="stat-card">
			<p class="stat-label">Total Rooms</p>
			<p class="stat-number"><?php echo $total; ?></p>
		</div>
		<div class="stat-card green">
			<p class="stat-label">Available</p>
			<p class="stat-number"><?php echo $avail; ?></p>
		</div>
		<div class="stat-card red">
			<p class="stat-label">Occupied</p>
			<p class="stat-number"><?php echo $booked; ?></p>
		</div>
		<div class="stat-card yellow">
			<p class="stat-label">Registered Users</p>
			<p class="stat-number"><?php echo $users; ?></p>
		</div>
	</div>

	<div class="card">
		<div class="card-header-row">
			<p class="card-title" style="margin-bottom:0;border:none;padding:0;">Recent Bookings</p>
			<a href="bookings.php" class="btn btn-blue">View All</a>
		</div>

		<?php
			$qry = "select b.bid, u.name, u.email, b.rid, b.checkin, b.status
			        from bookings b join users u on b.uid=u.uid
			        order by b.bid desc limit 5";
			$rs  = mysqli_query($cn,$qry);
			$rc  = mysqli_num_rows($rs);

			if($rc != 0)
			{
				echo"<div class='table-wrapper'>";
				echo"<table>";
				echo"<tr>";
				echo"<th>#</th>";
				echo"<th>Guest Name</th>";
				echo"<th>Email</th>";
				echo"<th>Room</th>";
				echo"<th>Check-In</th>";
				echo"<th>Status</th>";
				echo"</tr>";

				while($r = mysqli_fetch_array($rs))
				{
					$status = ($r[5] == 'active') ? "Active" : "Completed";
					$cls    = ($r[5] == 'active') ? "status-active" : "status-completed";

					echo"<tr>";
					echo"<td>".$r[0]."</td>";
					echo"<td>".$r[1]."</td>";
					echo"<td>".$r[2]."</td>";
					echo"<td>Room ".$r[3]."</td>";
					echo"<td>".$r[4]."</td>";
					echo"<td class='".$cls."'>".$status."</td>";
					echo"</tr>";
				}

				echo"</table>";
				echo"</div>";
			}
			else
			{
				echo"<p class='no-records'>No bookings yet.</p>";
			}
		?>
	</div>

</div>

</body>
</html>
