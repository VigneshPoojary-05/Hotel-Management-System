<?php session_start(); if(!isset($_SESSION["admin_id"])){ echo"<script>alert('Please Login First');</script>"; echo"<script>window.location.href='../public/login.php';</script>"; exit(); } ?>
<html>
<head>
<title>Hotel Booking - All Bookings</title>
<link rel="stylesheet" href="../css/admin.css">
</head>
<body>

<nav class="navbar">
	<a href="admin_dashboard.php" class="navbar-brand">&#127970; HotelMS <span>Admin</span></a>
	<div class="navbar-right">
		<span class="admin-name">&#128737; <?php echo $_SESSION["admin_name"]; ?></span>
		<a href="admin_dashboard.php" class="nav-link">Dashboard</a>
		<a href="room.php"            class="nav-link">Rooms</a>
		<a href="check.php"           class="nav-link">Check In/Out</a>
		<a href="../public/logout.php" class="nav-link-danger">Logout</a>
	</div>
</nav>

<div class="page-wrapper">

	<p class="page-title">All Bookings</p>

	<div class="card">
		<?php
			$cn  = @mysqli_connect("localhost","root","","hotel");
			$qry = "select b.bid, u.name, u.email, u.phone, b.rid, b.checkin, b.checkout, b.status
			        from bookings b join users u on b.uid=u.uid
			        order by b.bid desc";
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
				echo"<th>Phone</th>";
				echo"<th>Room</th>";
				echo"<th>Check-In</th>";
				echo"<th>Check-Out</th>";
				echo"<th>Status</th>";
				echo"<th>Action</th>";
				echo"</tr>";

				while($r = mysqli_fetch_array($rs))
				{
					$status   = ($r[7] == 'active') ? "Active" : "Completed";
					$cls      = ($r[7] == 'active') ? "status-active" : "status-completed";
					$checkout = ($r[6]) ? $r[6] : "-";
					$phone    = ($r[3]) ? $r[3] : "-";

					if($r[7] == 'active')
						$action = "<a href='bookings.php?complete=".$r[0]."' class='btn btn-orange btn-sm' onclick=\"return confirm('Confirm checkout for Booking #".$r[0]."?')\">Check Out</a>";
					else
						$action = "-";

					echo"<tr>";
					echo"<td>".$r[0]."</td>";
					echo"<td>".$r[1]."</td>";
					echo"<td>".$r[2]."</td>";
					echo"<td>".$phone."</td>";
					echo"<td>Room ".$r[4]."</td>";
					echo"<td>".$r[5]."</td>";
					echo"<td>".$checkout."</td>";
					echo"<td class='".$cls."'>".$status."</td>";
					echo"<td>".$action."</td>";
					echo"</tr>";
				}

				echo"</table>";
				echo"</div>";
			}
			else
			{
				echo"<p class='no-records'>No bookings found.</p>";
			}
		?>
	</div>

</div>

</body>
</html>

<?php

	if(isset($_GET["complete"]))
	{
		$bid = (int)$_GET["complete"];
		$cn  = @mysqli_connect("localhost","root","","hotel");

		$qry = "select * from bookings where bid=".$bid." and status='active'";
		$rs  = mysqli_query($cn,$qry);
		$rc  = mysqli_num_rows($rs);
		if($rc != 0)
		{
			$row = mysqli_fetch_array($rs);
			$rid = $row[2];

			$uqry  = "update bookings set status='completed', checkout=CURDATE() where bid=".$bid."";
			mysqli_query($cn,$uqry);

			$uqry2 = "update room set status='available' where rid=".$rid."";
			mysqli_query($cn,$uqry2);

			echo"<script>alert('Checkout Successful!!');</script>";
			echo"<script>window.location.href='bookings.php';</script>";
		}
		else
		{
			echo"<script>alert('Booking Not Found or Already Completed');</script>";
			echo"<script>window.location.href='bookings.php';</script>";
		}
	}

?>
