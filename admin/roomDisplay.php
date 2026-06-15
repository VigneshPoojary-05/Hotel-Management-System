<?php

	// roomDisplay.php
	// Shows all rooms in a simple table
	// Included in: room.php, check.php

	$cn  = @mysqli_connect("localhost","root","","hotel");
	$qry = "select * from room";
	$rs  = mysqli_query($cn,$qry);
	$rc  = mysqli_num_rows($rs);

	if($rc != 0)
	{
		echo"<div class='table-wrapper'>";
		echo"<table>";
		echo"<tr>";
		echo"<th>Room Number</th>";
		echo"<th>Room Type</th>";
		echo"<th>Capacity</th>";
		echo"<th>Price / Night</th>";
		echo"<th>Status</th>";
		echo"</tr>";

		while($r = mysqli_fetch_array($rs))
		{
			$price  = ($r[3] > 0) ? "Rs.".$r[3] : "-";
			$status = ($r[4] == 'available') ? "Available" : "Booked";
			$cls    = ($r[4] == 'available') ? "status-available" : "status-booked";

			echo"<tr>";
			echo"<td>".$r[0]."</td>";
			echo"<td>".$r[1]."</td>";
			echo"<td>".$r[2]."</td>";
			echo"<td>".$price."</td>";
			echo"<td class='".$cls."'>".$status."</td>";
			echo"</tr>";
		}

		echo"</table>";
		echo"</div>";
	}
	else
	{
		echo"<p class='no-records'>No rooms found.</p>";
	}

?>
