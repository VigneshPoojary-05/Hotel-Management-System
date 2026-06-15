<?php session_start(); ?>
<?php
	if(isset($_SESSION["user_id"])) { header("Location: ../user/user_dashboard.php"); exit(); }
?>
<html>
<head>
<title>Hotel Booking - Register</title>
<link rel="stylesheet" href="../css/landing.css">
</head>
<body>

<nav class="navbar">
	<a href="index.php" class="navbar-brand">&#127970; HotelMS</a>
	<div class="navbar-links">
		<a href="login.php">Login</a>
	</div>
</nav>

<div class="auth-wrapper">
	<div class="auth-card">

		<h2>Create Account</h2>
		<p class="subtitle">Register to book rooms</p>

		<form method="POST" action="">

			<div class="form-group">
				<label>Full Name</label>
				<input type="text" name="name" placeholder="John Doe">
			</div>

			<div class="form-group">
				<label>Email</label>
				<input type="email" name="email" placeholder="john@example.com">
			</div>

			<div class="form-group">
				<label>Password</label>
				<input type="password" name="password" placeholder="Choose a password">
			</div>

			<div class="form-group">
				<label>Phone <small>(optional)</small></label>
				<input type="text" name="phone" placeholder="9876543210">
			</div>

			<button type="submit" name="btn_register" class="btn-primary">Register</button>
		</form>

		<div class="auth-footer">
			Already have an account? <a href="login.php">Login here</a>
		</div>

	</div>
</div>

<footer>
	&copy; <?php echo date('Y'); ?> HotelMS &mdash; BCA Mini Project
</footer>

</body>
</html>

<?php

	if(isset($_POST["btn_register"]))
	{
		$name     = trim($_POST["name"]);
		$email    = trim($_POST["email"]);
		$password = trim($_POST["password"]);
		$phone    = trim($_POST["phone"]);

		$errors = array();

		if(empty($name))
		{
			$errors[] = "Name is Required";
		}
		if(empty($email))
		{
			$errors[] = "Email is Required";
		}
		if(empty($password))
		{
			$errors[] = "Password is Required";
		}

		if(empty($errors))
		{
			$cn  = @mysqli_connect("localhost","root","","hotel");
			$chk = "select * from users where email='".$email."'";
			$rs  = mysqli_query($cn,$chk);
			$rc  = mysqli_num_rows($rs);
			if($rc != 0)
			{
				echo"<script>alert('Email Already Registered');</script>";
				echo"<script>window.location.href='register.php';</script>";
			}
			else
			{
				$qry = "insert into users(name,email,password,phone) values('".$name."','".$email."','".$password."','".$phone."')";
				$rs  = mysqli_query($cn,$qry);
				if($rs)
				{
					echo"<script>alert('Registration Successful!! Please Login.');</script>";
					echo"<script>window.location.href='login.php';</script>";
				}
			}
		}
		else
		{
			$msg = "";
			foreach($errors as $er)
				$msg = $msg."\n".$er;
			echo"<script>alert('$msg');</script>";
			echo"<script>window.location.href='register.php';</script>";
		}
	}

?>
