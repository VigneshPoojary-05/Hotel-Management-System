<?php session_start(); ?>
<?php
	if(isset($_SESSION["admin_id"])) { header("Location: ../admin/admin_dashboard.php"); exit(); }
	if(isset($_SESSION["user_id"]))  { header("Location: ../user/user_dashboard.php");  exit(); }

	$cn     = @mysqli_connect("localhost","root","","hotel");
	$total  = mysqli_num_rows(mysqli_query($cn,"select * from room"));
	$avail  = mysqli_num_rows(mysqli_query($cn,"select * from room where status='available'"));
	$booked = mysqli_num_rows(mysqli_query($cn,"select * from room where status='booked'"));

	$qry = "select * from room where status='available' limit 4";
	$rs  = mysqli_query($cn,$qry);
	$rc  = mysqli_num_rows($rs);
?>
<html>
<head>
<title>Hotel Booking System</title>
<link rel="stylesheet" href="../css/landing.css">
</head>
<body>

<!-- Navbar -->
<nav class="navbar">
	<a href="index.php" class="navbar-brand">&#127970; HotelMS</a>
	<div class="navbar-links">
		<a href="login.php">Login</a>
		<a href="register.php">Register</a>
	</div>
</nav>

<!-- Hero -->
<div class="hero">
	<h1>Your Stay, Simplified</h1>
	<p>Easy room booking and hotel management — all in one place.</p>
	<div class="hero-buttons">
		<a href="register.php" class="btn-white">Get Started</a>
		<a href="login.php"    class="btn-outline-white">Login</a>
	</div>
</div>

<!-- Stats Strip -->
<div class="stats-strip">
	<div class="stat-item">
		<h3><?php echo $total; ?></h3>
		<p>Total Rooms</p>
	</div>
	<div class="stat-item">
		<h3><?php echo $avail; ?></h3>
		<p>Available Now</p>
	</div>
	<div class="stat-item">
		<h3><?php echo $booked; ?></h3>
		<p>Occupied</p>
	</div>
</div>

<!-- Room Preview -->
<div class="section">
	<h2 class="section-title">Available Rooms</h2>
	<p class="section-sub">Browse our rooms and find the perfect fit for your stay.</p>

	<?php if($rc != 0) { ?>
	<div class="room-grid">
	<?php
		while($r = mysqli_fetch_array($rs))
		{
			$price = ($r[3] > 0) ? "Rs.".$r[3]."/night" : "";
			echo"<div class='room-card'>";
			echo"<div class='room-icon'>&#127968;</div>";
			echo"<h4>Room ".$r[0]."</h4>";
			echo"<p>".$r[1]."</p>";
			echo"<p>Capacity: ".$r[2]."</p>";
			if($price) echo"<p><strong>".$price."</strong></p>";
			echo"<span class='status-available'>Available</span>";
			echo"</div>";
		}
	?>
	</div>
	<?php } else { ?>
	<p style="text-align:center;color:#888;">No rooms available at the moment.</p>
	<?php } ?>
</div>

<!-- About -->
<div class="section about-section">
	<h2 class="section-title">Why HotelMS?</h2>
	<p class="section-sub">Built for simplicity, designed for everyone.</p>
	<div class="about-inner">
		<p>Our hotel management system makes it easy to track room availability and manage bookings in real time. Guests can browse and book rooms online while admins manage everything from a clean dashboard.</p>
		<ul class="feature-list">
			<li>Real-time Availability</li>
			<li>Easy Check-in &amp; Check-out</li>
			<li>Admin &amp; User Portals</li>
			<li>Booking History</li>
			<li>Room Management</li>
		</ul>
	</div>
</div>

<!-- CTA -->
<div class="cta-strip">
	<h2>Ready to Book Your Room?</h2>
	<p>Create a free account and start booking in minutes.</p>
	<a href="register.php" class="btn-white">Register Now</a>
</div>

<!-- Footer -->
<footer>
	&copy; <?php echo date('Y'); ?> HotelMS &mdash; BCA Mini Project
</footer>

</body>
</html>
