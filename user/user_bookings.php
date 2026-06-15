<?php session_start(); if(!isset($_SESSION["user_id"])){ echo"<script>alert('Please Login First');</script>"; echo"<script>window.location.href='../public/login.php';</script>"; exit(); } ?>
<html>
<head>
<title>Hotel Booking - My Bookings</title>
<link rel="stylesheet" href="../css/user.css">
</head>
<body>

<nav class="navbar">
	<a href="user_dashboard.php" class="navbar-brand">&#127970; HotelMS</a>
	<div class="navbar-right">
		<span class="user-name">&#128100; <?php echo $_SESSION["user_name"]; ?></span>
		<a href="user_dashboard.php" class="nav-link">Dashboard</a>
		<a href="user_rooms.php"     class="nav-link">Available Rooms</a>
		<a href="../public/logout.php" class="nav-link-danger">Logout</a>
	</div>
</nav>

<div class="page-wrapper">

	<div class="card-header-row">
		<p class="page-title" style="margin-bottom:0;">My Bookings</p>
		<a href="user_rooms.php" class="btn btn-green">+ Book a Room</a>
	</div>

	<div class="card" style="margin-top:18px;">
		<?php
			$cn  = @mysqli_connect("localhost","root","","hotel");
			$uid = $_SESSION["user_id"];
			$qry = "select b.bid, b.rid, r.rtype, r.cap, r.price, b.checkin, b.checkout, b.status
			        from bookings b join room r on b.rid=r.rid
			        where b.uid=".$uid." order by b.bid desc";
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
				echo"<th>Capacity</th>";
				echo"<th>Price / Night</th>";
				echo"<th>Check-In</th>";
				echo"<th>Check-Out</th>";
				echo"<th>Status</th>";
				echo"</tr>";

				while($r = mysqli_fetch_array($rs))
				{
					$status   = ($r[7] == 'active') ? "Active" : "Completed";
					$cls      = ($r[7] == 'active') ? "status-active" : "status-completed";
					$checkout = ($r[6]) ? $r[6] : "-";
					$price    = ($r[4] > 0) ? "Rs.".$r[4] : "-";

					echo"<tr>";
					echo"<td>".$r[0]."</td>";
					echo"<td>Room ".$r[1]."</td>";
					echo"<td>".$r[2]."</td>";
					echo"<td>".$r[3]."</td>";
					echo"<td>".$price."</td>";
					echo"<td>".$r[5]."</td>";
					echo"<td>".$checkout."</td>";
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
