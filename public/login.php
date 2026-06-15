<?php session_start(); ?>
<?php
	if(isset($_SESSION["admin_id"])) { header("Location: ../admin/admin_dashboard.php"); exit(); }
	if(isset($_SESSION["user_id"]))  { header("Location: ../user/user_dashboard.php");  exit(); }
?>
<html>
<head>
<title>Hotel Booking - Login</title>
<link rel="stylesheet" href="../css/landing.css">
</head>
<body>

<nav class="navbar">
	<a href="index.php" class="navbar-brand">&#127970; HotelMS</a>
	<div class="navbar-links">
		<a href="register.php">Register</a>
	</div>
</nav>

<div class="auth-wrapper">
	<div class="auth-card">

		<h2>Welcome Back</h2>
		<p class="subtitle">Sign in to your account</p>

		<div class="tab-row">
			<button class="tab-btn active" onclick="switchTab('user',  this)">&#128100; User</button>
			<button class="tab-btn"        onclick="switchTab('admin', this)">&#128737; Admin</button>
		</div>

		<form method="POST" action="">
			<input type="hidden" name="role" id="roleField" value="user">

			<div class="form-group">
				<label id="lblUsername">Email</label>
				<input type="text" name="username" id="inputUsername" placeholder="Enter your email">
			</div>

			<div class="form-group">
				<label>Password</label>
				<input type="password" name="password" placeholder="Enter your password">
			</div>

			<button type="submit" name="btn_login" class="btn-primary">Login</button>
		</form>

		<div class="auth-footer">
			No account? <a href="register.php">Register here</a>
		</div>

	</div>
</div>

<footer>
	&copy; <?php echo date('Y'); ?> HotelMS &mdash; BCA Mini Project
</footer>

<script>
function switchTab(role, el)
{
	document.getElementById('roleField').value = role;
	document.querySelectorAll('.tab-btn').forEach(function(b){ b.classList.remove('active'); });
	el.classList.add('active');
	if(role == 'admin')
	{
		document.getElementById('lblUsername').textContent    = 'Username';
		document.getElementById('inputUsername').placeholder  = 'Enter admin username';
		document.getElementById('inputUsername').type         = 'text';
	}
	else
	{
		document.getElementById('lblUsername').textContent    = 'Email';
		document.getElementById('inputUsername').placeholder  = 'Enter your email';
		document.getElementById('inputUsername').type         = 'email';
	}
}
</script>
</body>
</html>

<?php

	if(isset($_POST["btn_login"]))
	{
		$role     = $_POST["role"];
		$username = trim($_POST["username"]);
		$password = trim($_POST["password"]);

		if(empty($username) || empty($password))
		{
			echo"<script>alert('Please fill all fields');</script>";
			echo"<script>window.location.href='login.php';</script>";
		}
		else
		{
			$cn = @mysqli_connect("localhost","root","","hotel");

			if($role == "admin")
			{
				$qry = "select * from admin where username='".$username."' and password='".$password."'";
				$rs  = mysqli_query($cn,$qry);
				$rc  = mysqli_num_rows($rs);
				if($rc != 0)
				{
					$row = mysqli_fetch_array($rs);
					$_SESSION["admin_id"]   = $row[0];
					$_SESSION["admin_name"] = $row[1];
					echo"<script>window.location.href='../admin/admin_dashboard.php';</script>";
				}
				else
				{
					echo"<script>alert('Invalid Admin Credentials');</script>";
					echo"<script>window.location.href='login.php';</script>";
				}
			}
			else
			{
				$qry = "select * from users where email='".$username."' and password='".$password."'";
				$rs  = mysqli_query($cn,$qry);
				$rc  = mysqli_num_rows($rs);
				if($rc != 0)
				{
					$row = mysqli_fetch_array($rs);
					$_SESSION["user_id"]   = $row[0];
					$_SESSION["user_name"] = $row[1];
					echo"<script>window.location.href='../user/user_dashboard.php';</script>";
				}
				else
				{
					echo"<script>alert('Invalid Email or Password');</script>";
					echo"<script>window.location.href='login.php';</script>";
				}
			}
		}
	}

?>
